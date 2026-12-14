# 10 — Technical multilingual SEO audit

Sources:
- the live crawl of https://gls-sprachzentrum.ma, 2026-12-14 (`tools/crawl.py` → `raw/2026-12-14-live-crawl.json`, 270 URLs);
- a local render of the changed branch (`tools/render_check.php` → `raw/2026-12-14-local-render-after.json`, 116 URLs = 29 paths × 4 languages, one PHP process per URL);
- the code: `seo-head.blade.php`, `config/laravellocalization.php` and `GenerateSitemapCommand`.

## Setup

| Item | State |
|---|---|
| URL structure | Subfolders `/fr` `/en` `/de` `/ar`. The default locale is also prefixed (`hideDefaultLocaleInURL=false`). |
| Root `/` | 302 to the locale in the session, otherwise Accept-Language, otherwise fr. Googlebot (no cookie) gets /fr. Correct. |
| `<html lang dir>` | fr/en/de = ltr, ar = `lang="ar" dir="rtl"`. Correct on all 4. |
| Canonical | Self-referencing, absolute, https. Tracking parameters (utm_*, ref, fbclid …) are removed. |
| hreflang | fr, en, de, ar + x-default (= fr), reciprocal, on every page. |
| og:locale / alternates | Per language. |
| Sitemap | `php artisan sitemap:generate`, one `<url>` per language with xhtml:link alternates. |
| robots.txt | `Allow: /`; disallows /admin, /backoffice and /api/; `Sitemap:` https://gls-sprachzentrum.ma/sitemap.xml. The `Host:` line is ignored by Google (harmless). |
| Structured data | LocalBusiness/EducationalOrganization on the 6 centre pages (all languages). FAQPage only on the /de homepage. |

## Live crawl results (before the changes)

| Check | FR | EN | DE | AR |
|---|---|---|---|---|
| URLs crawled | 68 | 66 | 66 | 66 |
| 200 | 63 | 63 | 63 | 63 |
| Indexable | 60 | 60 | 60 | 60 |
| noindex (/lp) | 3 | 3 | 3 | 3 |
| In the sitemap | 51 | 51 | 51 | 51 |
| Pages with the default meta description | 12 | 35 | 39 | 40 |
| Canonical errors | 0 | 0 | 0 | 0 |
| hreflang errors | 0 | 0 | 0 | 0 |

404s: `http://gls-sprachzentrum.ma/fr`, and `/courses` linked from the 20 level pages (5 levels × 4 languages).

## Issues and status

| # | Issue | Severity | Status |
|---|---|---|---|
| 1 | The blog post is French-only but was served at /de and /ar with French text, listed in hreflang and the sitemap | High | **Fixed.** `blog-details` declares `seo_locales` (fr + en if title_en/content_en are filled). `seo-head` only emits those hreflangs. Other locales get `noindex,follow`. The sitemap lists only those locales. |
| 2 | 35–40 EN/DE/AR pages share one default meta description | High | **Fixed on every page.** Commercial pages in round 1. Terms, privacy, level-test quiz, attestation request, feedback and translation tracking (6 pages × 4 languages) in round 2. The quiz title was German ("Deutsch Einstufungstest A1") in all 4 languages; it is now localised. |
| 3 | `http://` returns 404 instead of a 301 to https | High | **Open, server-side.** Cloudflare "Always Use HTTPS" or an nginx `return 301 https://$host$request_uri;`. This is not application code, and it has been open since 2026-11-03. |
| 4 | Studienkolleg index: English title/H1 on /de and /ar | High | **Fixed** (new de/ar lang files). |
| 5 | `/courses` link from the level pages returns 404 | Medium | **Fixed:** `LaravelLocalization::localizeUrl(route('front.intensive-courses'))`. |
| 6 | EN/DE/AR level H1 duplicated | Medium | **Fixed.** |
| 7 | /de and /ar registration pages reuse the homepage/default title | Medium | **Fixed.** |
| 8 | Studienkolleg detail pages: English `meta_title`/`meta_description` from the DB in every language (22 pages × 4) | Medium | **Fixed in code.** `studienkollegs/show.blade.php` uses the DB meta on /en only. FR/DE/AR use the localised lang pattern ":name – admission et dates limites \| GLS" (and DE/AR equivalents). Writing per-language DB meta later remains optional. |
| 9 | `?page=1` self-canonical; paginated lists share titles | Low | **Fixed.** `?page=1` → list URL; "– page N" title suffix. `?page=2+` keeps its own canonical (correct, because the lists are not infinite-scroll). |
| 10 | French Google reviews quoted on EN/DE/AR pages | Low | Kept (genuine reviews). Optional: `lang="fr"` on the review block. |
| 12 | 52 `<img alt="">` across 24 URLs (live crawl). Content photos on the Marrakech and Salé centre pages and 2 online-course images, in all 4 languages. 0 images with no alt at all | Low | **Fixed:** descriptive alt on the 8 content images. The remaining empty alts (quiz image placeholder, decorative phone mock-up) are decorative and correctly empty |
| 11 | FAQPage schema only on /de home | Low | Not changed. Since 2023 Google shows FAQ rich results only for government and health sites. No gain expected. |

## After the changes (local render, 116 URLs)

- 116 of 116 return 200.
- Canonical correct on all, with `?page=1` → base.
- 5 hreflang links on each (4 + x-default). The French-only blog post gets 2 (fr + x-default) and noindex on /de and /ar.
- Exactly one `<h1>` per page.
- 0 links to `/courses`.
- Duplicate titles/descriptions left: only Studienkolleg `?page=1`, which canonicalises to the base by design.
- Round 2 render (31 paths × 4 languages, including the utility and Studienkolleg detail pages): no page uses the default description, and no duplicate title or description remains. Pre-existing long descriptions (FR FAQ 171, FR C1 172, DE student stories 173) were left as they were.

Indexable pages per language after the change: FR 60, EN 60, DE 59, AR 59. The blog post on /de and /ar is now noindex.

## Tests

- `tests/Unit/SeoHeadTest.php` (new, 3 tests): default alternates; `seo_locales` restriction; `?page=1` and tracking-parameter canonical.
- Mutation check: against the old `seo-head.blade.php` the test fails twice; with the change it passes.
- `./vendor/bin/phpunit --testsuite Unit` → OK (34 tests, 69 assertions).
- `php -l` is clean on every changed PHP file. `php artisan view:cache` OK.
- `php artisan sitemap:generate` runs. Locally it outputs 200 URLs; the local DB has no blog posts, so production numbers differ.
- Pint: the new test is clean. `GenerateSitemapCommand.php` has one `binary_operator_spaces` notice that already exists on `main` and was not touched.

## Deploy notes

```
php artisan view:clear
php artisan responsecache:clear
php artisan sitemap:generate
# NEVER: php artisan route:cache  (locale-prefixed routes 404 the whole site; fix = route:clear)
```
Then submit the sitemap in Search Console. Use URL inspection on /en, /de and /ar for the homepage, exams/osd and one centre page.
