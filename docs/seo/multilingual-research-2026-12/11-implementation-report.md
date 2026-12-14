# 11 — Implementation report

Branch `seo/multilingual-2026-12` (from `seo/content-osd-studienkolleg` @ 67cd111). **Nothing is committed, pushed or deployed.**

Scope: titles, meta descriptions, H1s and short supporting copy on existing pages, plus technical hreflang/sitemap/canonical fixes.

What did not change:
- URLs: none changed, so no redirects are needed.
- Routes and controllers: none changed.
- Content: nothing was removed.
- The French copy from phase 08 is preserved.

Every fact in the new copy comes from the existing lang files or the pricing page:
- the 6 cities;
- levels A1–C1;
- morning-to-evening groups;
- online classes;
- ÖSD and Goethe **preparation**;
- 1,300–1,400 DH/month in centres, 1,000 DH online, +500 DH registration.

ÖSD B1/B2 facts come from osd.at, as in the French page. No new exam-centre, accreditation, partnership or guarantee claim was added.

## Code changes (124 modified + 3 new files: 100 lang files, 23 Blade views, 1 command; new: 2 lang files, 1 test)

| Area | Files | Change |
|---|---|---|
| Lang files EN/DE/AR | 78 files under `resources/lang/{en,de,ar}/` | titles, metas, H1s (applied by a script that asserts each anchor occurs exactly once: 159 replacements) |
| New lang files | `resources/lang/de/studienkollegs.php`, `resources/lang/ar/studienkollegs.php` | German/Arabic Studienkolleg index (was falling back to English) |
| EN Studienkollegs | `resources/lang/en/studienkollegs.php` | intro + 2-section guide |
| EN/DE ÖSD | `resources/lang/{en,de}/osd.php` | `b1b2` block (2 H2 sections, mirrors FR) |
| FR utility metas | `resources/lang/fr/{certificate,gls-exam,partners/fc_marokko}.php` | own meta description |
| hreflang control | `resources/views/frontoffice/partials/seo-head.blade.php` | optional `@section('seo_locales')` limits hreflang + og:locale:alternate; `?page=1` canonical → list URL |
| Blog post | `resources/views/frontoffice/blog/blog-details.blade.php` | hreflang only for existing translations; `noindex,follow` on the others |
| Sitemap | `app/Console/Commands/GenerateSitemapCommand.php` | blog posts listed only in their real languages |
| Pagination titles | `blog/blog.blade.php`, `studienkollegs/index.blade.php` | "– page N" suffix |
| Utility metas | `certificates/check`, `exams/gls`, `partners/fc-marokko` views | `@section('meta_description', seo_trans(...))` |
| Image alt | `sites/marrakech.blade.php`, `sites/sale.blade.php`, `online-courses.blade.php` | 8 content images had `alt=""`. Centre photos → "GLS Sprachenzentrum {City}"; online images → the localised H1 / section title |
| Dead link | `niveaux/a1…c1.blade.php` | `/courses` (404) → localised intensive-courses route |
| Test | `tests/Unit/SeoHeadTest.php` (new) | 3 tests |

## Per-page changes (77 rows)

The same data is in the "Implementation log" sheet of `excel/GLS_4_Languages_SEO_Master.xlsx`.
- Keyword volumes: see the language workbooks.
- "relevance": Semrush has no data for the phrase. It was chosen because it describes the page exactly.
- On the homepage, the H1 is two lang lines (`title` + `title2`). Both are shown.

| URL | Lang | Previous title | New title | Previous H1 | New H1 | Target keyword | Secondary | Change / reason | Files (resources/…) |
|---|---|---|---|---|---|---|---|---|---|
| /en | EN | Learn German in Morocco \| German Courses at GLS | Learn German in Morocco \| German Courses at GLS | Your first step towards Germany | Learn German in Morocco Your first step towards Germany | german courses morocco (relevance) / learn german | learn german in morocco, german course(s) | Implemented: meta, H1, intro sentence with the 6 cities, centre-card labels | lang/en/home.php |
| /en/intensive-courses | EN | Intensive German Courses – A1 to C1 \| GLS Sprachenzentrum | Intensive German Courses in Morocco – A1 to C1 \| GLS | Intensive German Courses – GLS Sprachenzentrum | Intensive German Courses – GLS Sprachenzentrum | german course | german courses, intensive german course, german language course | Implemented: title, meta | lang/en/intensive.php |
| /en/online-courses | EN | Online German courses – GLS Sprachenzentrum | Online German Courses – Learn German Online (A1–C1) \| GLS | Learn German online | Learn German online | german course online | learn german online, online german course | Implemented: title, meta (H1 kept) | lang/en/online.php |
| /en/niveaux/a1 | EN | German Course A1 – GLS | German A1 Course for Beginners in Morocco \| GLS | Learn German Level A1 Learn German at Level A1 | German A1 course – beginner level | german a1 | german a1 course, german for beginners | Implemented: title, meta, H1 (duplicate H1 line removed) | lang/en/niveaux/a1.php |
| /en/niveaux/a2 | EN | German Course A2 – GLS | German A2 Course in Morocco \| GLS Sprachenzentrum | Advance to German Level A2 Learn German at Level A2 | German A2 course – build your foundations | relevance: german a2 course |  | Implemented: title, meta, H1 | lang/en/niveaux/a2.php |
| /en/niveaux/b1 | EN | German Course B1 – GLS | German B1 Course in Morocco \| GLS Sprachenzentrum | Reach German Level B1 Learn German at Level B1 | German B1 course – intermediate level | german b1 | german b1 course | Implemented: title, meta, H1 | lang/en/niveaux/b1.php |
| /en/niveaux/b2 | EN | German Course B2 – GLS | German B2 Course in Morocco \| GLS Sprachenzentrum | Reach German Level B2 Learn German at Level B2 | German B2 course – upper-intermediate level | german b2 |  | Implemented: title, meta, H1 | lang/en/niveaux/b2.php |
| /en/niveaux/c1 | EN | German Course C1 – GLS | German C1 Course in Morocco \| GLS Sprachenzentrum | Reach German Level C1 Learn German at Level C1 | German C1 course – advanced level | relevance: german c1 course |  | Implemented: title, meta, H1 | lang/en/niveaux/c1.php |
| /en/exams/osd | EN | ÖSD Exam – GLS Sprachenzentrum Morocco | ÖSD Exam in Morocco: B1 & B2 Preparation \| GLS | German ÖSD Certification at GLS | ÖSD exam in Morocco – preparation and certification | osd exam | ösd exam, german language certificate | Implemented: title, meta, H1, 2 new H2 sections (ÖSD B1 / B2) | lang/en/osd.php |
| /en/exams/goethe | EN | Goethe Exam – GLS Sprachenzentrum Morocco | Goethe Exam Preparation in Morocco (A1–C1) \| GLS | German Goethe Certification at GLS | Goethe exam preparation in Morocco | goethe exam | goethe exam preparation | Implemented: title, meta, H1 | lang/en/goethe.php |
| /en/sites/gls-casablanca | EN | GLS Sprachenzentrum – Casablanca Center | German School in Casablanca – German Courses \| GLS | GLS Sprachenzentrum – Casablanca Center | German courses in Casablanca – GLS Sprachenzentrum | german school casablanca | german courses casablanca | Implemented: title, meta, H1 | lang/en/sites/casablanca.php |
| /en/sites/gls-rabat | EN | GLS Sprachenzentrum – Rabat Center | German Courses in Rabat – GLS German Language School | GLS Sprachenzentrum – Rabat Center | German courses in Rabat – GLS Sprachenzentrum | relevance: german courses rabat |  | Implemented: title, meta, H1 | lang/en/sites/rabat.php |
| /en/sites/gls-marrakech | EN | GLS Sprachenzentrum – Marrakech Center | German Courses in Marrakech – GLS German Language School | GLS Sprachenzentrum – Marrakech Center | German courses in Marrakech – GLS Sprachenzentrum | relevance: german courses marrakech |  | Implemented: title, meta, H1 | lang/en/sites/marrakech.php |
| /en/sites/gls-kenitra | EN | GLS Sprachenzentrum – Kénitra Center | German Courses in Kénitra – GLS German Language School | GLS Sprachenzentrum – Kénitra Center | German courses in Kénitra – GLS Sprachenzentrum | relevance: german courses kenitra |  | Implemented: title, meta, H1 | lang/en/sites/kenitra.php |
| /en/sites/gls-sale | EN | GLS Sprachenzentrum – Salé Center | German Courses in Salé – GLS German Language School | GLS Sprachenzentrum – Salé Center | German courses in Salé – GLS Sprachenzentrum | relevance: german courses salé |  | Implemented: title, meta, H1 | lang/en/sites/sale.php |
| /en/sites/gls-agadir | EN | GLS Sprachenzentrum – Agadir Center | German Courses in Agadir – GLS German Language School | GLS Sprachenzentrum – Agadir Center | German courses in Agadir – GLS Sprachenzentrum | relevance: german courses agadir |  | Implemented: title, meta, H1 | lang/en/sites/agadir.php |
| /en/discover-your-level | EN | German Level Test \| GLS Sprachenzentrum | Free German Level Test Online (A1–C1) \| GLS | Discover your German level | Discover your German level | german level test | german placement test | Implemented: title, meta | lang/en/quiz/level_test.php |
| /en/studienkollegs | EN | Studienkollegs in Germany: list, admission and preparation \| GLS | Studienkollegs in Germany: list, admission and preparation \| GLS | Studienkollegs in Germany | Studienkollegs in Germany | studienkolleg in germany | study in germany from morocco, study in germany | Implemented: meta kept, intro + 2-section guide added | lang/en/studienkollegs.php |
| /en/pricing | EN | German Course Pricing – GLS Sprachenzentrum | German Course Prices in Morocco \| GLS Sprachenzentrum | Simple and affordable rates for all students | Simple and affordable rates for all students | relevance: german course prices |  | Implemented: title, meta with verified prices | lang/en/pricing.php |
| /en/about | EN | About \| GLS Sprachenzentrum | About GLS – German Language School in Morocco | GLS Sprachenzentrum – The German language school in Morocco | GLS Sprachenzentrum – The German language school in Morocco | relevance: german language school morocco |  | Implemented: title, meta | lang/en/about.php |
| /en/faq | EN | FAQ – Frequently Asked Questions | FAQ – German Courses at GLS in Morocco | Frequently Asked Questions | Frequently Asked Questions | — |  | Implemented: title, meta | lang/en/faq.php |
| /en/contact | EN | Contact \| GLS Sprachenzentrum | Contact \| GLS Sprachenzentrum | Contact us | Contact us | — |  | Implemented: meta | lang/en/contact.php |
| /de | DE | Deutsch lernen in Marokko \| Deutschkurs & Sprachzentrum GLS | Deutsch lernen in Marokko \| Deutschkurs & Sprachzentrum GLS | Ihr erster Schritt Richtung Deutschland | Deutsch lernen in Marokko Ihr erster Schritt Richtung Deutschland | deutsch lernen marokko (relevance) / deutsch lernen | deutschkurs marokko, sprachzentrum | Implemented: H1 + centre-card labels; title and meta preserved | lang/de/home.php |
| /de/exams/osd | DE | ÖSD-Prüfung – GLS Sprachenzentrum Marokko | ÖSD-Prüfung B1 & B2 in Marokko – Vorbereitung \| GLS | Deutsche ÖSD-Zertifizierung bei GLS | ÖSD-Prüfung in Marokko – Vorbereitung und Zertifikat | ösd prüfung | ösd prüfung b1, ösd b1 prüfung, ösd prüfung b2, ösd b2 prüfung, ösd marokko | Implemented: title, meta, H1, 2 new H2 sections (ÖSD-Prüfung B1 / B2) | lang/de/osd.php |
| /de/exams/goethe | DE | Goethe-Prüfung – GLS Sprachenzentrum Marokko | Goethe-Prüfung B1 & B2 – Vorbereitung in Marokko \| GLS | Deutsche Goethe-Zertifizierung bei GLS | Vorbereitung auf die Goethe-Prüfung in Marokko | goethe prüfung b2 | goethe prüfung b1, goethe prüfung, goethe zertifikat b1/b2 | Implemented: title, meta, H1 (preparation wording) | lang/de/goethe.php |
| /de/intensive-courses | DE | Intensive Deutschkurse – A1 bis C1 \| GLS Sprachenzentrum | Deutsch-Intensivkurse in Marokko – A1 bis C1 \| GLS | Intensive Deutschkurse – GLS Sprachenzentrum | Intensive Deutschkurse – GLS Sprachenzentrum | deutschkurs | sprachkurs deutsch, intensivkurs deutsch | Implemented: title, meta | lang/de/intensive.php |
| /de/online-courses | DE | Online-Deutschkurse – GLS Sprachenzentrum | Deutschkurs online – Deutsch online lernen (A1–C1) \| GLS | Deutsch online lernen | Deutsch online lernen | deutschkurs online | deutsch lernen online | Implemented: title, meta | lang/de/online.php |
| /de/niveaux/a1 | DE | Deutschkurs A1 – GLS | Deutschkurs A1 für Anfänger in Marokko \| GLS | Deutsch lernen Niveau A1 Deutsch lernen auf Niveau A1 | Deutschkurs A1 – Deutsch für Anfänger | deutsch a1 | deutschkurs a1, deutsch für anfänger | Implemented: title, meta, H1 | lang/de/niveaux/a1.php |
| /de/niveaux/a2 | DE | Deutschkurs A2 – GLS | Deutschkurs A2 in Marokko \| GLS Sprachenzentrum | Weiter zu Deutsch Niveau A2 Deutsch lernen auf Niveau A2 | Deutschkurs A2 – Grundlagen festigen | deutsch a2 |  | Implemented: title, meta, H1 | lang/de/niveaux/a2.php |
| /de/niveaux/b1 | DE | Deutschkurs B1 – GLS | Deutschkurs B1 in Marokko \| GLS Sprachenzentrum | Deutsch Niveau B1 erreichen Deutsch lernen auf Niveau B1 | Deutschkurs B1 – Mittelstufe | deutsch b1 | deutschkurs b1 | Implemented: title, meta, H1 | lang/de/niveaux/b1.php |
| /de/niveaux/b2 | DE | Deutschkurs B2 – GLS | Deutschkurs B2 in Marokko \| GLS Sprachenzentrum | Deutsch Niveau B2 erreichen Deutsch lernen auf Niveau B2 | Deutschkurs B2 – gute Mittelstufe | deutsch b2 | deutschkurs b2 | Implemented: title, meta, H1 | lang/de/niveaux/b2.php |
| /de/niveaux/c1 | DE | Deutschkurs C1 – GLS | Deutschkurs C1 in Marokko \| GLS Sprachenzentrum | Deutsch Niveau C1 erreichen Deutsch lernen auf Niveau C1 | Deutschkurs C1 – fortgeschrittene Sprachkenntnisse | relevance: deutsch c1 |  | Implemented: title, meta, H1 | lang/de/niveaux/c1.php |
| /de/sites/gls-casablanca | DE | GLS Sprachenzentrum – Zentrum Casablanca | Deutschkurs in Casablanca – A1 bis C1 \| GLS Sprachenzentrum | GLS Sprachenzentrum – Zentrum Casablanca | Deutschkurse in Casablanca – GLS Sprachenzentrum | relevance: deutschkurs casablanca |  | Implemented: title, meta, H1 | lang/de/sites/casablanca.php |
| /de/sites/gls-rabat | DE | GLS Sprachenzentrum – Zentrum Rabat | Deutschkurs in Rabat – A1 bis C1 \| GLS Sprachenzentrum | GLS Sprachenzentrum – Zentrum Rabat | Deutschkurse in Rabat – GLS Sprachenzentrum | relevance: deutschkurs rabat |  | Implemented: title, meta, H1 | lang/de/sites/rabat.php |
| /de/sites/gls-marrakech | DE | GLS Sprachenzentrum – Zentrum Marrakech | Deutschkurs in Marrakesch – A1 bis C1 \| GLS Sprachenzentrum | GLS Sprachenzentrum – Zentrum Marrakech | Deutschkurse in Marrakesch – GLS Sprachenzentrum | relevance: deutschkurs marrakesch |  | Implemented: title, meta, H1 | lang/de/sites/marrakech.php |
| /de/sites/gls-kenitra | DE | GLS Sprachenzentrum – Zentrum Kénitra | Deutschkurs in Kénitra – A1 bis C1 \| GLS Sprachenzentrum | GLS Sprachenzentrum – Zentrum Kénitra | Deutschkurse in Kénitra – GLS Sprachenzentrum | relevance: deutschkurs kénitra |  | Implemented: title, meta, H1 | lang/de/sites/kenitra.php |
| /de/sites/gls-sale | DE | GLS Sprachenzentrum – Zentrum Salé | Deutschkurs in Salé – A1 bis C1 \| GLS Sprachenzentrum | GLS Sprachenzentrum – Zentrum Salé | Deutschkurse in Salé – GLS Sprachenzentrum | relevance: deutschkurs salé |  | Implemented: title, meta, H1 | lang/de/sites/sale.php |
| /de/sites/gls-agadir | DE | GLS Sprachenzentrum – Zentrum Agadir | Deutschkurs in Agadir – A1 bis C1 \| GLS Sprachenzentrum | GLS Sprachenzentrum – Zentrum Agadir | Deutschkurse in Agadir – GLS Sprachenzentrum | relevance: deutschkurs agadir |  | Implemented: title, meta, H1 | lang/de/sites/agadir.php |
| /de/discover-your-level | DE | Deutsch-Einstufungstest \| GLS Sprachenzentrum | Kostenloser Deutsch-Einstufungstest online (A1–C1) \| GLS | Entdecken Sie Ihr Deutschniveau | Entdecken Sie Ihr Deutschniveau | deutsch test | einstufungstest deutsch | Implemented: title, meta | lang/de/quiz/level_test.php |
| /de/studienkollegs | DE | Studienkollegs in Germany | Studienkollegs in Deutschland: Liste & Zulassung \| GLS | Studienkollegs in Germany | Studienkollegs in Deutschland | studienkolleg marokko | studienkolleg deutschland, studieren in deutschland | Implemented: German title (was English), meta, H1, intro + guide | lang/de/studienkollegs.php |
| /de/pricing | DE | Deutschkurs-Preise – GLS Sprachenzentrum | Deutschkurs-Preise in Marokko \| GLS Sprachenzentrum | Einfache und erschwingliche Preise für alle Studierenden | Einfache und erschwingliche Preise für alle Studierenden | relevance: deutschkurs preise |  | Implemented: title, meta | lang/de/pricing.php |
| /de/about | DE | Über uns \| GLS Sprachenzentrum | Über GLS – Deutschschule in Marokko | GLS Sprachenzentrum – Die Deutschschule in Marokko | GLS Sprachenzentrum – Die Deutschschule in Marokko | relevance: sprachschule marokko |  | Implemented: title, meta | lang/de/about.php |
| /de/faq | DE | FAQ – Häufig gestellte Fragen | FAQ – Deutschkurse bei GLS in Marokko | Häufig gestellte Fragen | Häufig gestellte Fragen | — |  | Implemented: title, meta | lang/de/faq.php |
| /de/contact | DE | Kontakt \| GLS Sprachenzentrum | Kontakt \| GLS Sprachenzentrum | Kontaktieren Sie uns | Kontaktieren Sie uns | — |  | Implemented: meta | lang/de/contact.php |
| /de/gls-inscription | DE | Deutsch lernen in Marokko \| Deutschkurs & Sprachzentrum GLS | Anmeldung zum Deutschkurs \| GLS Sprachenzentrum | GLS-Anmeldung | GLS-Anmeldung | — |  | Implemented: own title (was the homepage title), meta | lang/de/templates/gls-form.php |
| /ar | AR | تعلم الألمانية في المغرب \| دورات ألمانية – GLS | مركز تعليم اللغة الألمانية في المغرب – تعلم الألمانية مع GLS | خطوتك الأولى نحو ألمانيا | تعلم اللغة الألمانية في المغرب خطوتك الأولى نحو ألمانيا | مركز تعليم اللغة الالمانية | تعلم اللغة الالمانية, تعلم اللغة الالمانية في المغرب, تعلم الالمانية | Implemented: title, meta, H1, intro sentence with the 6 cities, centre-card labels | lang/ar/home.php |
| /ar/intensive-courses | AR | دورات اللغة الألمانية المكثفة – A1 إلى C1 \| GLS Sprachenzentrum | دورات مكثفة في اللغة الألمانية بالمغرب – A1 إلى C1 \| GLS | دورات اللغة الألمانية المكثفة – GLS Sprachenzentrum | دورات اللغة الألمانية المكثفة – GLS Sprachenzentrum | كورسات اللغة الالمانية | دروس اللغة الالمانية, دورات اللغة الالمانية | Implemented: title, meta | lang/ar/intensive.php |
| /ar/online-courses | AR | دورات اللغة الألمانية عبر الإنترنت – GLS Sprachenzentrum | دورات اللغة الألمانية عبر الإنترنت – مجموعات مباشرة \| GLS | تعلّم الألمانية عبر الإنترنت | تعلّم الألمانية عبر الإنترنت | relevance: دورات اللغة الألمانية عبر الإنترنت |  | Implemented: title, meta | lang/ar/online.php |
| /ar/niveaux/a1 | AR | دورة اللغة الألمانية A1 – GLS | دورة اللغة الألمانية A1 للمبتدئين في المغرب \| GLS | تعلّم اللغة الألمانية المستوى A1 تعلّم اللغة الألمانية في المستوى A1 | دورة اللغة الألمانية A1 – للمبتدئين | تعلم الالمانية للمبتدئين |  | Implemented: title, meta, H1 | lang/ar/niveaux/a1.php |
| /ar/niveaux/a2 | AR | دورة اللغة الألمانية A2 – GLS | دورة اللغة الألمانية A2 في المغرب \| GLS | انتقل إلى المستوى A2 في اللغة الألمانية تعلّم اللغة الألمانية في المستوى A2 | دورة اللغة الألمانية A2 – تقوية الأساسيات | relevance |  | Implemented: title, meta, H1 | lang/ar/niveaux/a2.php |
| /ar/niveaux/b1 | AR | دورة اللغة الألمانية B1 – GLS | دورة اللغة الألمانية B1 في المغرب \| GLS | حقّق المستوى B1 في اللغة الألمانية تعلّم اللغة الألمانية في المستوى B1 | دورة اللغة الألمانية B1 – المستوى المتوسط | relevance |  | Implemented: title, meta, H1 | lang/ar/niveaux/b1.php |
| /ar/niveaux/b2 | AR | دورة اللغة الألمانية B2 – GLS | دورة اللغة الألمانية B2 في المغرب \| GLS | حقّق المستوى B2 في اللغة الألمانية تعلّم اللغة الألمانية في المستوى B2 | دورة اللغة الألمانية B2 – فوق المتوسط | relevance |  | Implemented: title, meta, H1 | lang/ar/niveaux/b2.php |
| /ar/niveaux/c1 | AR | دورة اللغة الألمانية C1 – GLS | دورة اللغة الألمانية C1 في المغرب \| GLS | حقّق المستوى C1 في اللغة الألمانية تعلّم اللغة الألمانية في المستوى C1 | دورة اللغة الألمانية C1 – المستوى المتقدم | relevance |  | Implemented: title, meta, H1 | lang/ar/niveaux/c1.php |
| /ar/exams/osd | AR | امتحان ÖSD – GLS Sprachenzentrum المغرب | امتحان ÖSD في المغرب: التحضير لمستويات B1 وB2 \| GLS | شهادة ÖSD الألمانية لدى GLS | امتحان ÖSD في المغرب – التحضير والشهادة | امتحان اللغة الالمانية | شهادة اللغة الالمانية | Implemented: title, meta, H1 | lang/ar/osd.php |
| /ar/exams/goethe | AR | امتحان Goethe – GLS Sprachenzentrum المغرب | التحضير لامتحان Goethe في المغرب \| GLS Sprachenzentrum | شهادة Goethe الألمانية لدى GLS | التحضير لامتحان Goethe في المغرب | relevance: امتحان غوته |  | Implemented: title, meta, H1 | lang/ar/goethe.php |
| /ar/sites/gls-casablanca | AR | GLS Sprachenzentrum – مركز الدار البيضاء | مركز تعليم اللغة الألمانية في الدار البيضاء – GLS | GLS Sprachenzentrum – مركز الدار البيضاء | مركز GLS لتعليم اللغة الألمانية في الدار البيضاء | relevance: تعلم الالمانية الدار البيضاء |  | Implemented: title, meta, H1 | lang/ar/sites/casablanca.php |
| /ar/sites/gls-rabat | AR | GLS Sprachenzentrum – مركز الرباط | مركز تعليم اللغة الألمانية في الرباط – GLS | GLS Sprachenzentrum – مركز الرباط | مركز GLS لتعليم اللغة الألمانية في الرباط | relevance: تعلم الالمانية الرباط |  | Implemented: title, meta, H1 | lang/ar/sites/rabat.php |
| /ar/sites/gls-marrakech | AR | GLS Sprachenzentrum – مركز مراكش | مركز تعليم اللغة الألمانية في مراكش – GLS | GLS Sprachenzentrum – مركز مراكش | مركز GLS لتعليم اللغة الألمانية في مراكش | relevance |  | Implemented: title, meta, H1 | lang/ar/sites/marrakech.php |
| /ar/sites/gls-kenitra | AR | GLS Sprachenzentrum – مركز القنيطرة | مركز تعليم اللغة الألمانية في القنيطرة – GLS | GLS Sprachenzentrum – مركز القنيطرة | مركز GLS لتعليم اللغة الألمانية في القنيطرة | relevance |  | Implemented: title, meta, H1 | lang/ar/sites/kenitra.php |
| /ar/sites/gls-sale | AR | GLS Sprachenzentrum – مركز سلا | مركز تعليم اللغة الألمانية في سلا – GLS | GLS Sprachenzentrum – مركز سلا | مركز GLS لتعليم اللغة الألمانية في سلا | relevance |  | Implemented: title, meta, H1 | lang/ar/sites/sale.php |
| /ar/sites/gls-agadir | AR | GLS Sprachenzentrum – مركز أكادير | مركز تعليم اللغة الألمانية في أكادير – GLS | GLS Sprachenzentrum – مركز أكادير | مركز GLS لتعليم اللغة الألمانية في أكادير | relevance |  | Implemented: title, meta, H1 | lang/ar/sites/agadir.php |
| /ar/studienkollegs | AR | Studienkollegs in Germany | Studienkolleg في ألمانيا: القائمة وشروط القبول والتحضير \| GLS | Studienkollegs in Germany | معاهد Studienkolleg في ألمانيا | الدراسة في المانيا | الدراسة في المانيا للمغاربة | Implemented: Arabic title (was English), meta, H1, intro + guide | lang/ar/studienkollegs.php |
| /ar/discover-your-level | AR | اختبار تحديد مستوى اللغة الألمانية \| GLS Sprachenzentrum | اختبار مجاني لتحديد مستوى اللغة الألمانية (A1–C1) \| GLS | اكتشفوا مستواكم في اللغة الألمانية | اكتشفوا مستواكم في اللغة الألمانية | relevance: اختبار تحديد مستوى اللغة الألمانية |  | Implemented: title, meta | lang/ar/quiz/level_test.php |
| /ar/pricing | AR | أسعار دورات اللغة الألمانية – GLS Sprachenzentrum | أسعار دورات اللغة الألمانية في المغرب \| GLS | أسعار بسيطة ومناسبة لجميع الطلاب | أسعار بسيطة ومناسبة لجميع الطلاب | relevance |  | Implemented: title, meta | lang/ar/pricing.php |
| /ar/about | AR | من نحن \| GLS Sprachenzentrum | من نحن – GLS مدرسة اللغة الألمانية في المغرب | GLS Sprachenzentrum – مدرسة اللغة الألمانية في المغرب | GLS Sprachenzentrum – مدرسة اللغة الألمانية في المغرب | معهد اللغة الالمانية |  | Implemented: title, meta | lang/ar/about.php |
| /ar/faq | AR | الأسئلة الشائعة | الأسئلة الشائعة حول دورات اللغة الألمانية \| GLS | الأسئلة الشائعة | الأسئلة الشائعة | — |  | Implemented: title, meta | lang/ar/faq.php |
| /ar/contact | AR | اتصل بنا \| GLS Sprachenzentrum | اتصل بنا \| GLS Sprachenzentrum | اتصل بنا | اتصل بنا | — |  | Implemented: meta | lang/ar/contact.php |
| /ar/gls-inscription | AR | GLS Sprachenzentrum – تعلم الألمانية في المغرب | التسجيل في دورة اللغة الألمانية \| GLS Sprachenzentrum | التسجيل في GLS | التسجيل في GLS | — |  | Implemented: own title (was the default title), meta | lang/ar/templates/gls-form.php |
| /fr/blog | FR | Blog GLS – Conseils & Ressources | Blog GLS – Conseils & Ressources | Conseils & Ressources GLS | Conseils & Ressources GLS | — |  | Implemented 2026-12-14: '– page N' title suffix on paginated pages | views/frontoffice/blog/blog.blade.php |
| /fr/certificate-check | FR | Vérification de Certificat | Vérification de Certificat | Vérifier un Certificat GLS | Vérifier un Certificat GLS | — |  | Implemented 2026-12-14: own meta description | lang/*/certificate.php + views/.../certificates/check.blade.php |
| /fr/exams/gls | FR | Examen GLS \| Bientôt Disponible | Examen GLS \| Bientôt Disponible | Un grand changement arrive. L’examen officiel GLS – bientôt au Maroc ! | Un grand changement arrive.L’examen officiel GLS – bientôt au Maroc ! | — |  | Implemented 2026-12-14: own meta description | lang/*/gls-exam.php + views/.../exams/gls.blade.php |
| /fr/niveaux/a1 | FR | Cours d’allemand A1 pour débutants au Maroc \| GLS | Cours d’allemand A1 pour débutants au Maroc \| GLS | Cours d’allemand A1 – niveau débutant | Cours d’allemand A1 – niveau débutant | cours a1 allemand | apprendre l allemand a1, apprendre allemand a1, allemand a1, cours allemand pour débutant, a1 allemand cours, cours allemand a1 | Preserved; dead '/courses' link fixed | lang/fr/niveaux/a1.php + views/.../niveaux/a1.blade.php |
| /fr/niveaux/a2 | FR | Cours d’allemand A2 au Maroc \| GLS Sprachenzentrum | Cours d’allemand A2 au Maroc \| GLS Sprachenzentrum | Cours d’allemand A2 – consolidez vos bases | Cours d’allemand A2 – consolidez vos bases | cours allemand a2 |  | Preserved; dead '/courses' link fixed | lang/fr/niveaux/a2.php + views/.../niveaux/a2.blade.php |
| /fr/niveaux/b1 | FR | Cours d’allemand B1 au Maroc \| GLS Sprachenzentrum | Cours d’allemand B1 au Maroc \| GLS Sprachenzentrum | Cours d’allemand B1 – niveau intermédiaire | Cours d’allemand B1 – niveau intermédiaire | allemand b1 |  | Preserved; dead '/courses' link fixed | lang/fr/niveaux/b1.php + views/.../niveaux/b1.blade.php |
| /fr/niveaux/b2 | FR | Cours d’allemand B2 au Maroc \| GLS Sprachenzentrum | Cours d’allemand B2 au Maroc \| GLS Sprachenzentrum | Cours d’allemand B2 – niveau avancé | Cours d’allemand B2 – niveau avancé | b2 allemand cours | cours allemand b2 | Preserved; dead '/courses' link fixed | lang/fr/niveaux/b2.php + views/.../niveaux/b2.blade.php |
| /fr/niveaux/c1 | FR | Cours d’allemand C1 au Maroc \| GLS Sprachenzentrum | Cours d’allemand C1 au Maroc \| GLS Sprachenzentrum | Cours d’allemand C1 – niveau supérieur | Cours d’allemand C1 – niveau supérieur | allemand c1 |  | Preserved; dead '/courses' link fixed | lang/fr/niveaux/c1.php + views/.../niveaux/c1.blade.php |
| /fr/partners/fc-marokko | FR | FC Marokko – Partenaire officiel \| GLS Sprachenzentrum | FC Marokko – Partenaire officiel \| GLS Sprachenzentrum | GLS x FC Marokko | GLS x FC Marokko | — |  | Implemented 2026-12-14: own meta description | lang/*/partners/fc_marokko.php + views/.../partners/fc-marokko.blade.php |

## Round 2: the other pages

These pages had no keyword target, but they still used the site's default description or a wrong-language title.

| URL (× fr/en/de/ar) | Previous title | New title (FR example) | Meta description | Files |
|---|---|---|---|---|
| /terms | "Conditions Générales" (no brand) | Conditions Générales \| GLS Sprachenzentrum | own (was default) | `lang/*/legal/terms.php`, `legal/terms.blade.php` |
| /privacy | "Politique de confidentialité" | Politique de confidentialité \| GLS Sprachenzentrum | own (the page's own intro sentence) | `lang/*/legal/privacy.php`, `legal/privacy.blade.php` |
| /discover-your-level/quiz | "Deutsch Einstufungstest A1" in all 4 languages | Test de niveau d'allemand A1 – questions \| GLS (level follows `?quiz=`) | own | `lang/*/quiz/level_test.php`, `quiz/index.blade.php` |
| /demande-attestation | kept | kept | own | `lang/*/attestation-request.php`, `attestation-request.blade.php` |
| /feedback | kept | kept | own | `lang/*/feedback.php`, `feedback.blade.php` |
| /traductions/suivi | kept | kept | own | `lang/*/track-translation.php`, `translations/track.blade.php` |
| /studienkollegs/{slug} (22) | English DB title in all languages, e.g. "Studienkolleg Hamburg – Admission & Deadlines" | FR "Studienkolleg Hamburg – admission et dates limites \| GLS" · DE "… – Zulassung & Fristen \| GLS" · AR "… – شروط القبول والمواعيد \| GLS" · EN keeps the DB title | localised pattern (EN keeps the DB description) | `studienkollegs/show.blade.php`, `lang/*/studienkollegs.php` |

The descriptions only restate what each page does (form, tracking by CIN, test A1–C1). They make no new claims.

## Validation

| Check | Result |
|---|---|
| Local render, 116 URLs (29 paths × 4 languages, one process per URL) | all 200; one H1 each; canonical correct; 5 hreflang (blog: only existing languages); 0 `/courses` links |
| Title length | ≤ 65 characters on the changed commercial pages; long ones were trimmed after the first render. Only paginated titles (with "– page N") and 2 pre-existing FR titles are 66–75 |
| Meta description length | ≤ 170 characters on every rendered page. AR/DE intensive and AR home were shortened after the first check. 5 changed pages are 161–169 (DE ÖSD 169, DE Goethe 167, EN A1 161, EN/DE Marrakech 161–162). Google truncates by pixel width (about 920 px), so the end of those may be cut. Same range as the phase-08 FR pages (164–172). |
| Duplicate titles/descriptions | after round 2: none, except Studienkolleg `?page=1` (canonicalised) |
| `php -l` | clean on all changed PHP |
| `php artisan view:cache` | OK |
| Image alt re-render (online-courses + sites/marrakech × 4 languages) | 0 empty alt, 200, one H1 |
| `./vendor/bin/phpunit --testsuite Unit` | OK, 34 tests, 69 assertions |
| SeoHeadTest mutation check | fails (2) with the old seo-head, passes with the new one |
| `php artisan sitemap:generate` | OK (200 local URLs) |
| Pint | new test clean; the sitemap command's single notice already exists on `main` |

## Not done (needs owner input or is outside the code)

- http → https 301 (server or Cloudflare).
- Studienkolleg detail pages: per-language DB meta titles.
- Ausbildung guide: the FR draft is in `docs/seo/french/11-*`. EN/AR are to be written after the owner validates the facts.
- Google Business Profile per centre and reviews per centre.
- An exam-centre statement on EN/DE/AR. The existing pre-change subtitles were left untouched (see 01). Any new claim needs written confirmation.
