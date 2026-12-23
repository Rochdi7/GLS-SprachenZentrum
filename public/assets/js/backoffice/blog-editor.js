/* Blog article form (backoffice/blog/posts/_form.blade.php).
 *
 * One tab per language. In each tab the <textarea> is the source of truth, with three modes:
 *   visual  = CKEditor on top of the textarea
 *   html    = the textarea itself (what an imported HTML file uses)
 *   preview = server-side render, cleaned like the public page
 *
 * CKEditor drops markup it does not know (table classes, link targets, div wrappers...). So content it
 * cannot keep opens in "html" mode, and an article that is opened but not edited is saved unchanged.
 */
(function () {
    'use strict';

    const root = document.getElementById('blog-editor');
    if (!root) return;

    const form = root.closest('form');
    const isNew = root.dataset.isNew === '1';
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const MAX_BYTES = 2 * 1024 * 1024;
    const SLUG_FIELD = { fr: 'slug', en: 'slug_en', de: 'slug_de', ar: 'slug_ar' };
    const panes = {};
    let submitting = false;

    // ---------- helpers ----------

    // Suggestion only: the server cleans the slug again (BlogPost::makeSlug).
    function slugify(text, lang) {
        text = text.toLowerCase().replace(/['’‘ʼ`]/g, ' ');
        if (lang === 'ar') {
            return text.replace(/[\u064B-\u065F\u0670\u0640]/g, '').replace(/[؟،؛]/g, ' ')
                .replace(/[^\p{Script=Arabic}a-z0-9]+/gu, '-').replace(/^-+|-+$/g, '');
        }
        if (lang === 'de') text = text.replace(/ä/g, 'ae').replace(/ö/g, 'oe').replace(/ü/g, 'ue');
        return text.replace(/ß/g, 'ss').replace(/œ/g, 'oe').replace(/æ/g, 'ae')
            .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
            .replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    }

    const parse = html => new DOMParser().parseFromString(html, 'text/html');

    // Is there real content (text or media), not just empty tags?
    function hasContent(html) {
        const body = parse(html).body;
        return body.textContent.trim() !== '' || !!body.querySelector('img,iframe,table');
    }

    // Counts tags and tag@attribute, to detect what CKEditor would drop.
    function markup(html) {
        const alias = { b: 'strong', i: 'em' };
        const counts = {};
        parse(html).body.querySelectorAll('*').forEach(el => {
            const tag = el.tagName.toLowerCase();
            const name = alias[tag] || tag;
            [name, ...Array.from(el.attributes, a => name + '@' + a.name)].forEach(k => { counts[k] = (counts[k] || 0) + 1; });
        });
        return counts;
    }

    function losesMarkup(before, after) {
        const a = markup(before), b = markup(after);
        return Object.keys(a).some(k => (b[k] || 0) < a[k]);
    }

    // UTF-8 first, then the charset the file declares (Word exports windows-1252 / windows-1256).
    function decode(buffer, lang) {
        try {
            return new TextDecoder('utf-8', { fatal: true }).decode(buffer);
        } catch (e) { /* not UTF-8 */ }
        const bytes = new Uint8Array(buffer);
        if ((bytes[0] === 0xFF && bytes[1] === 0xFE) || (bytes[0] === 0xFE && bytes[1] === 0xFF)) {
            return new TextDecoder(bytes[0] === 0xFF ? 'utf-16le' : 'utf-16be').decode(buffer);
        }
        const head = new TextDecoder('windows-1252').decode(buffer.slice(0, 4096));
        const declared = (head.match(/charset\s*=\s*["']?([\w-]+)/i) || [])[1];
        const fallback = lang === 'ar' ? 'windows-1256' : 'windows-1252';
        try {
            return new TextDecoder(declared && !/^utf-?8$/i.test(declared) ? declared : fallback).decode(buffer);
        } catch (e) {
            return new TextDecoder(fallback).decode(buffer);
        }
    }

    // Full page or fragment -> article title, article HTML, remarks.
    function readArticle(source) {
        const doc = parse(source);
        const notes = [];
        const articles = doc.querySelectorAll('article');
        const box = articles.length === 1 ? articles[0] : (doc.querySelector('main') || doc.body);

        const h1 = box.querySelector('h1') || doc.querySelector('h1');
        const title = ((h1 && h1.textContent) || doc.title || '').replace(/\s+/g, ' ').trim();
        if (h1) h1.remove(); // the public page already prints the title as H1

        const removed = box.querySelectorAll('script,style,link,meta,form,button,input,select,textarea,svg,object,embed');
        if (removed.length) notes.push('Scripts, styles et formulaires retirés : l’article prend le design du site.');
        removed.forEach(el => el.remove());

        const comments = document.createTreeWalker(box, NodeFilter.SHOW_COMMENT);
        const dead = [];
        while (comments.nextNode()) dead.push(comments.currentNode);
        dead.forEach(c => c.remove());

        const local = Array.from(box.querySelectorAll('img')).filter(img => !/^(https?:|data:|\/)/i.test(img.getAttribute('src') || ''));
        if (local.length) notes.push(local.length + ' image(s) avec un chemin local (« ' + (local[0].getAttribute('src') || 'vide') + ' ») ne s’afficheront pas : utilisez une adresse https://.');

        const noAlt = Array.from(box.querySelectorAll('img')).filter(img => !(img.getAttribute('alt') || '').trim()).length;
        if (noAlt) notes.push(noAlt + ' image(s) sans texte alternatif : ajoutez alt="…" dans « Code HTML ».');

        return {
            title: title.slice(0, 255),
            html: box.innerHTML.replace(/\n\s*\n+/g, '\n').trim(),
            lang: (doc.documentElement.lang || '').slice(0, 2).toLowerCase(),
            notes,
        };
    }

    // ---------- one pane per language ----------

    function createPane(el) {
        const lang = el.dataset.lang;
        const pane = {
            lang, el,
            mode: null,
            editor: null,
            dirty: false,
            busy: Promise.resolve(),
            area: el.querySelector('[data-editor-area]'),
            textarea: el.querySelector('#editor-' + lang),
            title: el.querySelector('#title_' + lang),
            slug: el.querySelector('#' + SLUG_FIELD[lang]),
            frame: el.querySelector('[data-preview]'),
            notice: el.querySelector('[data-notice]'),
            state: document.querySelector('[data-lang-state="' + lang + '"]'),
        };

        pane.html = () => (pane.editor && pane.dirty ? pane.editor.getData() : pane.textarea.value);

        pane.say = (lines, type) => {
            pane.notice.className = 'alert py-2 alert-' + (type || 'info') + (lines.length ? '' : ' d-none');
            pane.notice.replaceChildren(...lines.map(line => {
                const div = document.createElement('div');
                div.textContent = line;
                return div;
            }));
        };

        pane.refreshState = () => {
            const title = pane.title.value.trim() !== '';
            const content = hasContent(pane.html());
            const [text, css] = title && content ? ['Complet', 'bg-success'] : title || content ? ['Incomplet', 'bg-warning text-dark'] : ['Vide', 'bg-secondary'];
            pane.state.textContent = text;
            pane.state.className = 'badge ms-1 ' + css;
        };

        async function closeEditor() {
            if (!pane.editor) return;
            const html = pane.html(); // CKEditor rewrites the textarea when destroyed: put our value back
            const editor = pane.editor;
            pane.editor = null;
            await editor.destroy();
            pane.textarea.value = html;
            pane.dirty = false;
        }

        async function openEditor() {
            const original = pane.textarea.value;
            const editor = await ClassicEditor.create(pane.textarea, lang === 'ar' ? { language: { ui: 'en', content: 'ar' } } : {});
            pane.editor = editor;
            pane.dirty = false;
            const lossy = losesMarkup(original, editor.getData());
            editor.model.document.on('change:data', () => {
                pane.dirty = true;
                clearTimeout(pane.timer);
                pane.timer = setTimeout(pane.refreshState, 300);
            });
            return lossy;
        }

        function show(mode) {
            pane.mode = mode;
            pane.area.classList.toggle('d-none', mode === 'preview');
            pane.frame.classList.toggle('d-none', mode !== 'preview');
            el.querySelectorAll('[data-mode]').forEach(b => {
                b.classList.toggle('active', b.dataset.mode === mode);
                b.setAttribute('aria-pressed', b.dataset.mode === mode);
            });
        }

        async function change(mode, auto) {
            if (mode === 'preview') {
                const body = new FormData();
                body.append('locale', lang);
                body.append('title', pane.title.value);
                body.append('content', pane.html());
                try {
                    const response = await fetch(root.dataset.previewUrl, {
                        method: 'POST', body, credentials: 'same-origin',
                        headers: { 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest', Accept: 'text/html, application/json' },
                    });
                    if (!response.ok) throw new Error('HTTP ' + response.status);
                    pane.frame.srcdoc = await response.text();
                    show('preview');
                } catch (e) {
                    pane.say(['Aperçu impossible (' + e.message + '). Votre texte n’est pas perdu.'], 'danger');
                }
                return;
            }

            if (mode === 'html') {
                await closeEditor();
                show('html');
                return;
            }

            if (!pane.editor) {
                const original = pane.textarea.value;
                const lossy = await openEditor();
                if (lossy) {
                    const accepted = !auto && window.confirm('L’éditeur visuel ne garde pas toute la mise en forme de cet article (tableaux, blocs, liens…). Continuer quand même ?');
                    if (!accepted) {
                        await closeEditor();
                        pane.textarea.value = original;
                        show('html');
                        if (auto) pane.say(['Contenu ouvert en « Code HTML » pour garder toute sa mise en forme.']);
                        return;
                    }
                    pane.dirty = true;
                }
            }
            show('visual');
        }

        // Mode changes run one after the other (CKEditor starts and stops asynchronously).
        pane.setMode = (mode, auto) => {
            pane.busy = pane.busy.then(() => change(mode, auto)).catch(e => {
                console.error('Blog editor ' + lang, e);
                show('html'); // the textarea always works
            });
            return pane.busy;
        };

        pane.import = async file => {
            if (!/\.html?$/i.test(file.name)) return pane.say(['Choisissez un fichier .html ou .htm.'], 'danger');
            if (file.size > MAX_BYTES) return pane.say(['Fichier trop lourd (2 Mo maximum). Retirez les images intégrées dans le fichier.'], 'danger');

            const article = readArticle(decode(await file.arrayBuffer(), lang));
            if (!hasContent(article.html)) return pane.say(['Aucun texte trouvé dans « ' + file.name + ' ».'], 'danger');
            if (article.lang && SLUG_FIELD[article.lang] && article.lang !== lang
                && !window.confirm('Ce fichier est déclaré en « ' + article.lang.toUpperCase() + ' » mais vous êtes dans l’onglet ' + lang.toUpperCase() + '. L’importer ici ?')) return;
            if (hasContent(pane.html()) && !window.confirm('Remplacer le contenu actuel (' + lang.toUpperCase() + ') par « ' + file.name + ' » ?')) return;

            await pane.setMode('html');
            pane.textarea.value = article.html;

            const lines = ['« ' + file.name + ' » importé. Rien n’est enregistré avant de cliquer sur le bouton en bas.'];
            if (article.title && pane.title.value.trim() === '') {
                pane.title.value = article.title;
                pane.title.dispatchEvent(new Event('input'));
                lines.push('Titre repris du fichier.');
            }
            pane.say(lines.concat(article.notes), article.notes.length ? 'warning' : 'success');
            pane.refreshState();
            await pane.setMode('preview');
        };

        // ---------- events ----------

        el.querySelectorAll('[data-mode]').forEach(b => b.addEventListener('click', () => pane.setMode(b.dataset.mode)));

        const input = el.querySelector('[data-upload-input]');
        el.querySelector('[data-upload]').addEventListener('click', () => input.click());
        input.addEventListener('change', () => {
            const file = input.files[0];
            if (file) pane.import(file).catch(e => pane.say(['Import impossible : ' + e.message], 'danger'));
            input.value = ''; // the same file can be chosen again
        });

        pane.textarea.addEventListener('input', () => {
            clearTimeout(pane.timer);
            pane.timer = setTimeout(pane.refreshState, 300);
        });

        // Slug follows the title of a new article until it is typed by hand. Never on an existing one.
        // Arabic is left empty (= French slug): Arabic URLs become long %D8%A3 codes once shared.
        let slugAuto = isNew && lang !== 'ar' && pane.slug.value === '';
        pane.title.addEventListener('input', () => {
            if (slugAuto) pane.slug.value = slugify(pane.title.value, lang).slice(0, 180);
            pane.refreshState();
        });
        pane.slug.addEventListener('input', () => { slugAuto = false; });
        pane.slug.addEventListener('change', () => { pane.slug.value = slugify(pane.slug.value, lang); });

        pane.refreshState();
        return pane;
    }

    root.querySelectorAll('[data-lang]').forEach(el => { panes[el.dataset.lang] = createPane(el); });

    // ---------- tabs: the editor of a language starts when its tab is opened ----------

    const openTab = lang => { if (panes[lang].mode === null) panes[lang].setMode('visual', true); };
    Object.keys(panes).forEach(lang => {
        document.getElementById('blog-tab-' + lang).addEventListener('shown.bs.tab', () => openTab(lang));
    });
    openTab(root.querySelector('.tab-pane.active').dataset.lang);

    // ---------- submit ----------

    form.addEventListener('submit', event => {
        const stop = lang => {
            event.preventDefault();
            event.stopImmediatePropagation();
            if (lang) document.getElementById('blog-tab-' + lang).click();
        };

        if (!form.checkValidity()) {
            const field = form.querySelector('input:invalid, select:invalid, textarea:invalid');
            const pane = field && field.closest('[data-lang]');
            stop(pane && pane.dataset.lang);
            form.classList.add('was-validated');
            if (field) setTimeout(() => field.focus(), 200);
            return;
        }
        if (!hasContent(panes.fr.html())) {
            stop('fr');
            panes.fr.say(['Le contenu en français est obligatoire : il sert de base aux autres langues.'], 'danger');
            return;
        }
        submitting = true;
    });

    // Runs after CKEditor has rewritten its textarea: send our value instead.
    const values = {};
    form.addEventListener('submit', () => {
        Object.values(panes).forEach(p => { values[p.lang] = p.html(); });
    }, true);
    form.addEventListener('formdata', event => {
        Object.keys(values).forEach(lang => event.formData.set('content_' + lang, values[lang]));
    });

    // Unsaved changes
    let changed = false;
    form.addEventListener('input', () => { changed = true; });
    window.addEventListener('beforeunload', event => {
        if (!submitting && (changed || Object.values(panes).some(p => p.dirty))) event.preventDefault();
    });
})();
