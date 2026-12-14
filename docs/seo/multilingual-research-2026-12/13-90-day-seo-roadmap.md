# 13 — 90-day SEO roadmap (from 2026-12-14)

Owners: **Dev** = code/server, **GLS** = business owner or team, **Content** = writer with owner validation.

## Days 0–30: ship and fix the foundations

| # | Task | Owner | Done when |
|---|---|---|---|
| 1 | Review and approve branch `seo/multilingual-2026-12`, then merge | GLS + Dev | merged |
| 2 | Deploy: `php artisan view:clear && php artisan responsecache:clear && php artisan sitemap:generate`. **Never `route:cache`** | Dev | new titles visible on /en, /de, /ar |
| 3 | 301 http → https (Cloudflare "Always Use HTTPS" or nginx) | Dev | `curl -I http://gls-sprachzentrum.ma/fr` → 301 |
| 4 | Submit the sitemap in Google Search Console; request indexing for /en, /de, /ar home + exams/osd + one centre page per language | Dev | submitted |
| 5 | Studienkolleg detail pages: done in code (localised titles on /fr, /de, /ar). Optional: per-language DB meta | GLS | — |
| 6 | Google Business Profile: check that each of the 6 centres has its own verified profile with the correct name, address, hours and site link to `/fr/sites/gls-{city}` | GLS | 6 profiles linked |
| 7 | Confirm in writing what GLS is for ÖSD and Goethe (exam centre, partner, or preparation only). Until then, pages say "preparation" | GLS | written answer |

## Days 31–60: content where demand is proven

| # | Task | Owner | Target keywords |
|---|---|---|---|
| 8 | Publish the French Ausbildung guide (draft: `docs/seo/french/11-article-ausbildung.md`) after the owner checks every fact | Content + GLS | ausbildung 6,600 · travailler en allemagne 170 · ausbildung maroc 30 |
| 9 | Arabic Ausbildung guide (written in Arabic, not translated word for word) | Content | اوسبيلدونغ 140 · التكوين المهني في المانيا 140 · العمل في المانيا 20 |
| 10 | English Ausbildung guide | Content | ausbildung in germany 720 |
| 11 | Translate the blog post to English (title_en + content_en) so it gets EN hreflang automatically | Content | — |
| 12 | Goethe B1/B2 preparation sections on /fr and /de exams/goethe (format, skills, how GLS prepares; no exam-centre claim) | Content | goethe b2 390 · goethe prüfung b2 880 · goethe prüfung b1 480 |
| 13 | Ask for Google reviews per centre (after classes, QR code at reception) | GLS | supports "centre allemand {city}" |

## Days 61–90: measure and adjust

| # | Task | Owner | Note |
|---|---|---|---|
| 14 | Re-check GLS rankings: one `resource_organic` call (about 270 units) | Dev | compare with 2026-12-14 in the workbooks |
| 15 | Search Console: impressions and clicks by language folder (/en/, /de/, /ar/) and by page | Dev | first real EN/DE/AR baseline |
| 16 | If ösd is still below #5: review the /fr/exams/osd content order and internal links from the homepage and level pages | Dev + Content | — |
| 17 | If the EN/DE/AR folders show impressions without clicks: rewrite those titles and metas using the Search Console queries, not Semrush | Content | — |
| 18 | Decide on a German Ausbildung page from Search Console data (ausbildung in deutschland 590, KD 68) | GLS | optional |
| 19 | Optional: `lang="fr"` on the French Google reviews block on EN/DE/AR pages | Dev | small |

## KPIs (baseline 2026-12-14)

| KPI | Baseline | 90-day goal |
|---|---|---|
| centre allemand (FR) | #3 | #1–2 |
| ösd (FR) | #9 | top 5 |
| ösd prüfung (DE) | #6 | top 5 |
| ösd prüfung b1 / b2 (DE) | #12 / #11 | top 10 |
| Keywords ranking in `ma` (FR / EN / DE / AR) | 15 / 0 / 5 / 0 | growth in each, measured, not promised |
| Pages with a default meta description (EN / DE / AR) | 35 / 39 / 40 | 0 (done on the branch) |
| http → https | 404 | 301 |

These goals are targets, not guarantees. Rankings depend on Google, on competitors and on owner actions (profiles, reviews).

## Not on the roadmap, deliberately

- telc pages (GLS does not offer telc).
- Pages on visas or immigration.
- Pages targeting competitor brands.
- City pages for cities without a GLS centre.
- More EN/DE level or city pages: the measured volumes are too small to justify them.
