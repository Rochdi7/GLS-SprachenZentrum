@php
    use App\Models\BlogPost;

    $post = $post ?? null;
    $languages = [
        'fr' => ['name' => 'Français', 'flag' => 'FR', 'title' => 'Titre en français', 'dir' => 'ltr'],
        'ar' => ['name' => 'العربية', 'flag' => 'AR', 'title' => 'العنوان بالعربية', 'dir' => 'rtl'],
        'de' => ['name' => 'Deutsch', 'flag' => 'DE', 'title' => 'Titel auf Deutsch', 'dir' => 'ltr'],
        'en' => ['name' => 'English', 'flag' => 'EN', 'title' => 'Title in English', 'dir' => 'ltr'],
    ];
    // After a validation error, open the first language that has one.
    $activeLang = collect(array_keys($languages))->first(fn ($l) => $errors->hasAny(["title_$l", "content_$l", BlogPost::SLUG_COLUMNS[$l], "image_alt_$l", "image_caption_$l", "image_description_$l"])) ?? 'fr';
@endphp

<div class="row">

    {{-- CATEGORY --}}
    <div class="col-md-4 mb-3">
        <label class="form-label fw-bold" for="blog_category_id">Catégorie <span class="text-danger">*</span></label>
        <select name="category_id" id="blog_category_id" class="form-select @error('category_id') is-invalid @enderror" required>
            <option value="">Sélectionner une catégorie</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" {{ old('category_id', $post->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                    {{ $cat->name_fr }}
                </option>
            @endforeach
        </select>
        @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    {{-- STATUS --}}
    <div class="col-md-3 mb-3">
        <label class="form-label fw-bold" for="blog_status">Statut <span class="text-danger">*</span></label>
        <select name="status" id="blog_status" class="form-select @error('status') is-invalid @enderror" required>
            <option value="draft" {{ old('status', $post->status ?? '') === 'draft' ? 'selected' : '' }}>Brouillon (non visible)</option>
            <option value="published" {{ old('status', $post->status ?? '') === 'published' ? 'selected' : '' }}>Publié (en ligne)</option>
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    {{-- FEATURED --}}
    <div class="col-md-3 mb-3">
        <label class="form-label fw-bold" for="blog_featured">À la une ?</label>
        <select name="featured" id="blog_featured" class="form-select">
            <option value="0" {{ old('featured', $post->featured ?? 0) == 0 ? 'selected' : '' }}>Non</option>
            <option value="1" {{ old('featured', $post->featured ?? 0) == 1 ? 'selected' : '' }}>Oui</option>
        </select>
    </div>

    {{-- READING TIME --}}
    <div class="col-md-2 mb-3">
        <label class="form-label fw-bold" for="blog_reading_time">Lecture (min)</label>
        <input type="number" name="reading_time" id="blog_reading_time" min="1" max="60"
            class="form-control @error('reading_time') is-invalid @enderror"
            value="{{ old('reading_time', $post->reading_time ?? 3) }}">
        @error('reading_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    {{-- IMAGE --}}
    <div class="col-md-7 mb-3">
        <label class="form-label fw-bold" for="blog_image">Image principale @unless ($post)<span class="text-danger">*</span>@endunless</label>
        <input type="file" name="image" id="blog_image" accept=".jpg,.jpeg,.png,.webp" class="form-control @error('image') is-invalid @enderror" @required(! $post)>
        <div class="form-text">JPG, PNG ou WebP, 4 Mo maximum. La même image sert pour toutes les langues ; son texte alternatif, sa légende et sa description se remplissent dans chaque onglet.</div>
        @error('image') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
        @php $media = $post?->getFirstMedia('blog_images'); @endphp
        @if ($media)
            <div class="mt-2">
                <img src="{{ $media->getFullUrl() }}" alt="" class="rounded shadow" style="width:120px;height:90px;object-fit:cover;">
            </div>
        @endif
    </div>

</div>

{{-- ===============================
     ONE TAB PER LANGUAGE
     public/assets/js/backoffice/blog-editor.js
=============================== --}}
<style>#blog-editor .ck-editor__editable { min-height: 380px; }</style>
<ul class="nav nav-tabs mb-3" role="tablist" id="blog-lang-tabs">
    @foreach ($languages as $l => $lang)
        <li class="nav-item" role="presentation">
            <button type="button" class="nav-link {{ $l === $activeLang ? 'active' : '' }}" id="blog-tab-{{ $l }}"
                data-bs-toggle="tab" data-bs-target="#blog-pane-{{ $l }}" role="tab"
                aria-controls="blog-pane-{{ $l }}" aria-selected="{{ $l === $activeLang ? 'true' : 'false' }}">
                <strong>{{ $lang['flag'] }}</strong> {{ $lang['name'] }}
                <span class="badge ms-1" data-lang-state="{{ $l }}"></span>
            </button>
        </li>
    @endforeach
</ul>

<div class="tab-content" id="blog-editor" data-preview-url="{{ route('backoffice.blog.posts.preview') }}" data-is-new="{{ $post ? '0' : '1' }}">
    @foreach ($languages as $l => $lang)
        @php
            $slugColumn = BlogPost::SLUG_COLUMNS[$l];
            $locked = (bool) $post?->isSlugLocked($slugColumn);
            $slugValue = $locked ? $post->{$slugColumn} : old($slugColumn, $post->{$slugColumn} ?? '');
        @endphp

        <div class="tab-pane fade {{ $l === $activeLang ? 'show active' : '' }}" id="blog-pane-{{ $l }}"
            role="tabpanel" aria-labelledby="blog-tab-{{ $l }}" tabindex="0" data-lang="{{ $l }}">

            @if ($l !== 'fr')
                <p class="text-muted small">
                    Langue facultative. Si le titre ou le contenu est vide, la page affiche la partie manquante en français
                    et Google ne l’indexe pas dans cette langue.
                </p>
            @endif

            {{-- TITLE --}}
            <div class="mb-3">
                <label class="form-label fw-bold" for="title_{{ $l }}">Titre ({{ $lang['flag'] }}) @if ($l === 'fr')<span class="text-danger">*</span>@endif</label>
                <input type="text" name="title_{{ $l }}" id="title_{{ $l }}" dir="{{ $lang['dir'] }}" maxlength="255"
                    class="form-control @error("title_$l") is-invalid @enderror"
                    value="{{ old("title_$l", $post->{"title_$l"} ?? '') }}" placeholder="{{ $lang['title'] }}" @required($l === 'fr')>
                @error("title_$l") <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            {{-- SLUG --}}
            <div class="mb-3">
                <label class="form-label fw-bold" for="{{ $slugColumn }}">Slug / adresse de la page ({{ $lang['flag'] }})</label>
                <div class="input-group" dir="ltr">
                    <span class="input-group-text">/{{ $l }}/blog/</span>
                    <input type="text" name="{{ $slugColumn }}" id="{{ $slugColumn }}" maxlength="190" autocomplete="off" spellcheck="false"
                        class="form-control @error($slugColumn) is-invalid @enderror" value="{{ $slugValue }}"
                        placeholder="{{ $l === 'fr' ? 'créé à partir du titre' : ($post->slug ?? 'vide = slug français') }}" @readonly($locked)>
                    @error($slugColumn) <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="form-text">
                    @if ($locked)
                        Slug verrouillé : l’article est en ligne, changer l’adresse casserait les liens existants.
                    @elseif ($l === 'fr')
                        Créé à partir du titre, modifiable jusqu’à la publication.
                    @elseif ($l === 'ar')
                        Lettres arabes ou latines. Vide = slug français.
                    @else
                        Vide = slug français. Modifiable jusqu’à la publication.
                    @endif
                </div>
            </div>

            {{-- MAIN IMAGE TEXTS --}}
            <fieldset class="border rounded p-3 mb-3">
                <legend class="form-label fw-bold fs-6 float-none w-auto px-2 mb-0">Image principale : textes ({{ $lang['flag'] }})</legend>
                <div class="row">
                    @foreach ([
                        'alt' => ['Texte alternatif (alt)', 200, 'Décrit l’image pour Google et les lecteurs d’écran. Vide = titre de l’article.'],
                        'caption' => ['Légende', 300, 'Affichée sous l’image. Vide = pas de légende.'],
                        'description' => ['Description', 1000, 'Pour Google (données structurées), non affichée sur la page.'],
                    ] as $key => [$label, $max, $help])
                        @php $field = "image_{$key}_{$l}"; $value = old($field, $post?->imageText($key, $l) ?? ''); @endphp
                        <div class="{{ $key === 'description' ? 'col-12' : 'col-md-6' }} mb-2">
                            <label class="form-label" for="{{ $field }}">{{ $label }}</label>
                            @if ($key === 'description')
                                <textarea name="{{ $field }}" id="{{ $field }}" dir="{{ $lang['dir'] }}" rows="2" maxlength="{{ $max }}" class="form-control @error($field) is-invalid @enderror">{{ $value }}</textarea>
                            @else
                                <input type="text" name="{{ $field }}" id="{{ $field }}" dir="{{ $lang['dir'] }}" maxlength="{{ $max }}" class="form-control @error($field) is-invalid @enderror" value="{{ $value }}">
                            @endif
                            @error($field) <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div class="form-text">{{ $help }}</div>
                        </div>
                    @endforeach
                </div>
            </fieldset>

            {{-- CONTENT --}}
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <label class="form-label fw-bold mb-0 me-auto" for="editor-{{ $l }}">Contenu ({{ $lang['flag'] }}) @if ($l === 'fr')<span class="text-danger">*</span>@endif</label>

                <div class="btn-group btn-group-sm" role="group" aria-label="Mode d’édition ({{ $lang['flag'] }})">
                    <button type="button" class="btn btn-outline-primary" data-mode="visual">Éditeur</button>
                    <button type="button" class="btn btn-outline-primary" data-mode="html">Code HTML</button>
                    <button type="button" class="btn btn-outline-primary" data-mode="preview">Aperçu</button>
                </div>

                <button type="button" class="btn btn-sm btn-primary" data-upload>
                    <i class="ti ti-upload"></i> Importer un fichier HTML
                </button>
                {{-- No name: the file is read in the browser and never sent as a file. --}}
                <input type="file" accept=".html,.htm,text/html" class="d-none" data-upload-input aria-label="Fichier HTML ({{ $lang['flag'] }})">
            </div>

            <div class="alert alert-info py-2 d-none" data-notice role="status"></div>

            <div data-editor-area>
                <textarea name="content_{{ $l }}" id="editor-{{ $l }}" dir="{{ $lang['dir'] }}" rows="20" spellcheck="false"
                    class="form-control font-monospace @error("content_$l") is-invalid @enderror">{{ old("content_$l", $post->{"content_$l"} ?? '') }}</textarea>
            </div>
            <iframe class="d-none w-100 border rounded bg-white" style="height:600px" sandbox="allow-popups" title="Aperçu ({{ $lang['flag'] }})" data-preview></iframe>
            @error("content_$l") <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
        </div>
    @endforeach
</div>
