# 02 — Complete website inventory (live crawl 2026-12-14)

Full data: **`01-complete-page-inventory.xlsx`** (sheets *Inventory*, *Language matrix*, *Counts per language*). Raw crawl: `raw/2026-12-14-live-crawl.json`. The crawl ran before any change on branch `seo/multilingual-2026-12`.

## Method

- Seeds: the live `sitemap.xml` (204 URLs = 51 paths × 4 languages), plus the routes in `routes/frontoffice.php` that are not in the sitemap (registration, quiz, attestation, feedback, translation tracking, 3 ad landing pages, legacy redirects), plus every internal link found on the crawled pages.
- Server-rendered Blade: plain HTTP + HTML parsing captures the full content, so no JavaScript rendering was needed.
- For each URL the sheet records: status, redirect, language, sitemap presence, page type, title (and length), meta description (and whether it is the default from `config/seo.php`), H1 (and count), first 8 H2s, canonical (and self-check), hreflang codes, robots, indexability, `html lang/dir`, word count, internal links, schema types, images and alt text, the target keyword from earlier research, issues and the change made on 2026-12-14.
- Word counts include the mega-menu text (≈ 120 words), so read them as relative values.

## Answers

| | FR | EN | DE | AR |
|---|---|---|---|---|
| URLs crawled for the language | 68 | 66 | 66 | 66 |
| Pages returning 200 (no redirect) | 63 | 63 | 63 | 63 |
| Indexable (before) | 60 | 60 | 60 | 60 |
| Indexable (after this branch) | 60 | 60 | **59** | **59** |
| `noindex` | 3 (`/lp/*`) | 3 | 3 (+1 after) | 3 (+1 after) |
| In sitemap | 51 | 51 | 51 | 51 |
| Using the default meta description (before) | 12 | 35 | 39 | 40 |

**270 URLs were inspected in total.** That breaks down into 252 pages returning 200, 12 locale redirects (`/online-registration`, `/sites/online`, `/sites/gls-online`), 4 host/root redirects and 2 errors (`http://…/fr` → 404 and `/courses` → 404).

The 60 indexable URLs per language are made of:
- 51 sitemap paths: homepage, 17 static pages, 6 centres, 21 Studienkolleg detail pages, 1 blog post, and the Studienkolleg and blog indexes;
- 5 indexable pages outside the sitemap: registration, quiz, attestation request, feedback, translation tracking;
- 4 pagination variants (`?page=1/2` of the blog and the Studienkolleg directory).

After this branch, the DE and AR versions of the only blog post are `noindex` (they show the French text).

## Language-to-URL mapping

Every page exists at the same path in all four languages (`/{fr|en|de|ar}/…`). hreflang covers fr/en/de/ar + `x-default` → fr, reciprocal on every crawled page. Canonical is self-referencing on every page (query strings removed since November). `html lang` and `dir` are correct (`ar` = `rtl`).

| Path group | FR | EN | DE | AR | Language check (before) |
|---|---|---|---|---|---|
| Homepage, about, contact, FAQ, courses, pricing, levels, exams, test, legal | ✓ | ✓ | ✓ | ✓ | Own language. EN/DE/AR quote **genuine French Google reviews** (homepage + centre pages): legitimate mixed-language block |
| 6 centre pages `/sites/gls-*` | ✓ | ✓ | ✓ | ✓ | Own language; EN/DE/AR titles were generic ("GLS Sprachenzentrum – Casablanca Center") |
| Studienkolleg directory | ✓ | ✓ | **English title + H1** | **English title + H1** | Fixed |
| 21 Studienkolleg detail pages | ✓ | ✓ | ✓ | ✓ | Title from the English DB field `meta_title` in every language (CMS issue, open) |
| Blog index | ✓ | ✓ | ✓ | ✓ | Post titles shown in French on DE/AR |
| Blog post (1) | FR | EN | **French text** | **French text** | `BlogPost` has `title_fr/en` + `content_fr/en` only. Fixed: `noindex,follow` on DE/AR and removed from hreflang and the sitemap |
| `/lp/meta|google|tiktok` | noindex | noindex | noindex | noindex | Correct (ad pages) |

No page is missing in any language, and no language URL points to the wrong equivalent. The only "missing translation" is the blog content in DE/AR.

## Issues found (before the changes)

| # | Issue | Pages | Severity |
|---|---|---|---|
| 1 | Default meta description shared by many pages | EN 35, DE 39, AR 40, FR 12 (legal/utility) | High (EN/DE/AR) |
| 2 | Untranslated blog post declared as `de`/`ar` in hreflang and the sitemap | 2 | High |
| 3 | DE/AR Studienkolleg directory titled in English | 2 (+4 pagination) | High |
| 4 | EN/DE/AR level pages: the H1 says the same thing twice ("Learn German Level A1 Learn German at Level A1") | 15 | Medium |
| 5 | Level pages link to `/courses` (404) | 20 | Medium |
| 6 | Generic EN/DE/AR centre titles and H1, no course keyword | 18 | Medium |
| 7 | DE registration page used the homepage title (duplicate); AR used the site default title | 2 | Medium |
| 8 | `?page=1` canonicalised to itself; paginated pages share titles | 16 | Low |
| 9 | `http://` → 404 (no https redirect) | host | High (server setting) |
| 10 | Studienkolleg detail pages: English DB `meta_title` in all languages | 84 | Medium (CMS data) |

No accidental `noindex`, no robots.txt blocking (only `/admin`, `/backoffice`, `/api`), no redirect loop, no cross-language canonical, and no page with 0 or 2+ H1s.

## Business facts checked on the site (unchanged since phase 08)

6 centres (Casablanca, Rabat, Marrakech, Kénitra, Salé, Agadir) plus online. Courses A1–C1, Monday–Friday, groups from morning to evening. Prices on the pricing page: 1,400 DH/month in Casablanca and Rabat, 1,300 in Marrakech, Kénitra, Salé and Agadir, 1,000 online, and a 500 DH registration fee paid once. Exams: preparation for ÖSD and Goethe plus registration for the official exam; the exam-centre status is unconfirmed (see `01-…` §5). No telc offer.
