# 00 — Executive summary: GLS 4-language SEO (2026-12-14)

Site: https://gls-sprachzentrum.ma (FR, EN, DE, AR).
Branch: `seo/multilingual-2026-12`. **Not committed, not pushed, not deployed.**

Data sources:
- a live crawl on 2026-12-14;
- Semrush `ma` on 2026-12-14, plus French data from phase 08 (2026-11-03);
- a local render of the changed code.

No search volume, KD or ranking in this folder is estimated by hand. Every figure comes from a file in `raw/`.

## In one paragraph

French carries most of the demand, about 42,000 measured searches a month on kept keywords. It is where GLS already ranks: ÖSD #2–#13 and "centre allemand" #3, up from #10. German has a real exam niche (ÖSD/Goethe prüfung, 6,490/month), and GLS ranks on 5 ÖSD terms. English (2,820/month) and Arabic (2,530/month) are small, and GLS ranked for none of their keywords.

The EN/DE/AR pages had the structure but not the SEO. 35–40 pages per language used one default description, the Studienkolleg page was in English on /de and /ar, the level-page H1s repeated themselves, and a French blog post was indexed as German and Arabic. All of that is fixed on the branch. The biggest uncovered demand is Ausbildung (6,600 FR + 720 EN + 280 AR). It needs a new guide, and a French draft already exists.

## Answers to the 15 questions

**1. How many pages does GLS have in each language?**
63 public pages return 200 in each language (FR, EN, DE, AR). The same templates serve all four.

**2. How many pages were actually inspected?**
270 URLs were crawled live (FR 68, EN 66, DE 66, AR 66, including redirects and 404s). After the changes, 116 URLs (29 paths × 4 languages) were rendered locally and checked one by one.

**3. How many indexable pages exist per language?**
Before: 60 in every language (the 3 /lp landing pages are noindex). After: FR 60, EN 60, DE 59, AR 59. The French-only blog post is now noindex on /de and /ar, which is intended. 51 URLs per language are in the sitemap.

**4. How many valuable keywords did we research per language?**

| | Researched | Valuable (volume > 0, kept) | No data | Rejected | Measured volume kept |
|---|---|---|---|---|---|
| FR | 207 | 102 | 56 | 39 | 42,430 |
| EN | 53 | 27 | 22 | 1 | 2,820 |
| DE | 59 | 36 | 20 | 2 | 6,490 |
| AR | 46 | 18 | 19 | 8 | 2,530 |

**5. Which 20 keywords are the best opportunities in each language?**
The full ranked lists are in the "Top 20 per language" sheet of `excel/GLS_4_Languages_SEO_Master.xlsx`. Arabic has only 18 keywords with measurable volume, so its list stops at 18. The top 5:
- FR: osd 9,900 (#2) · ösd 9,900 (#9) · osd ma 1,300 (#3) · ösd maroc 1,300 (#2) · centre allemand 590 (#3)
- EN: osd/ösd exam 260 · german a1 140 · goethe exam 90 · german course(s) 50
- DE: ösd prüfung b1 880 (#12) · ösd prüfung 720 (#6) · ösd prüfung b2 480 (#11) · ösd b1 prüfung 390 (#8) · goethe prüfung b2 880 (#33)
- AR: مركز تعليم اللغة الالمانية 140 · تعلم اللغة الالمانية 720 · التكوين المهني في المانيا 140 · الدراسة في المانيا 140 · اوسبيلدونغ 140

**6. Which existing pages should be optimised first?**
Done on the branch, in this order:
1. /exams/osd (EN/DE/AR)
2. the homepages (EN/AR H1, AR title)
3. the 6 centre pages × 3 languages
4. the level pages (EN/DE/AR)
5. /exams/goethe
6. /studienkollegs (DE/AR)

Next after deploy: /fr/exams/goethe and /de/exams/goethe (B1/B2 preparation sections), then /fr/exams/osd if ösd has not recovered its top 5.

**7. Which pages already have strong SEO and should be preserved?**
- /fr/exams/osd (#2 for osd, #2 for ösd maroc).
- /fr homepage (#3 centre allemand).
- All French pages optimised in phase 08: their titles, H1s and metas are unchanged.
- The /de homepage title and meta (already German and keyword-aligned; only its H1 changed).
- The hreflang, canonical and html lang/dir setup (0 errors in the crawl).
- LocalBusiness schema on the centre pages.

**8. Which pages have keyword cannibalisation?**
These were found and fixed:
- /de homepage and /de/gls-inscription had the same title;
- shared default meta descriptions on 35–40 pages per language;
- the Studienkolleg index had the English title in 3 languages;
- the French blog post was indexed under /de and /ar;
- paginated list titles;
- duplicated level-page H1s.

None remains on the commercial pages. See `09-keyword-cannibalization-analysis.md`.

**9. Which new pages are genuinely necessary?**
Only one: an **Ausbildung guide** in FR (ausbildung 6,600/month), EN (720) and AR (اوسبيلدونغ 140 + التكوين المهني في المانيا 140). A German version is optional (590, KD 68). The French draft is in `docs/seo/french/11-article-ausbildung.md`. No telc, visa, immigration or extra city/level pages: the data does not support them, or GLS does not offer the service.

**10. Which competitors are taking our potential organic traffic?**
- academieallemande.ma: #1 "centre allemand", plus its brand and all telc terms (GLS has no telc).
- centreallemand-hamra.com (#2), bremencenter.com (#4) and germarok.ma (#7) on "centre allemand".
- bremencenter also has a weak ÖSD dates page (#14–#26).
- On exam and "learn German" queries the traffic goes to exam bodies (osd.ma, osd.at, goethe.de) and free resources (DW, deutsch.info, apps, YouTube), not to schools.

**11. What technical problems affect multilingual SEO?**
Fixed:
- the French blog post was served and indexed as DE/AR;
- default meta descriptions;
- the English Studienkolleg page on /de and /ar;
- the dead /courses link on 20 pages;
- duplicated H1s;
- duplicate registration titles;
- ?page=1 canonical;
- 8 images with empty alt.

Also fixed in round 2: the default descriptions on the utility pages, the German quiz title shown in every language, and the English DB titles on the 22 Studienkolleg detail pages.

Open:
- http:// returns 404 instead of a 301 to https (server/Cloudflare).

**12. What changes were implemented?**
- Own titles and metas for every commercial EN/DE/AR page.
- Keyword H1s on the homepages, centre, level, exam and Studienkolleg pages.
- ÖSD B1/B2 sections in EN/DE.
- German and Arabic Studienkolleg pages.
- Blog hreflang/sitemap/noindex restricted to the languages that really exist.
- `?page=1` canonical and "page N" titles.
- The dead link fix.
- Image alts.
- 3 unit tests.

Per page: see `11-implementation-report.md` (77 rows) and the "Implementation log" sheet.

**13. How many files were modified?**
124 modified code files: 100 lang files, 23 Blade views and 1 artisan command. 3 new code files: the de/ar `studienkollegs.php` lang files and `tests/Unit/SeoHeadTest.php`. Plus this documentation folder: 14 Markdown reports, 6 workbooks, tools and raw data.

**14. How many Semrush API units were consumed?**
1,920 units in this run: 14 calls, 2 of them no_data and not billed. The total since 2026-10-19 is 6,010 units over 49 calls. The account balance is not exposed by the API, so check it in the Semrush dashboard. See `12-sem-rush-api-usage.md`.

**15. What should we prioritise over the next 30, 60 and 90 days?**
- **30 days:** review, merge and deploy (view:clear, responsecache:clear, sitemap:generate; never route:cache). Then:
  - add the http→https 301;
  - resubmit the sitemap in Search Console;
  - fill the Studienkolleg detail meta titles;
  - check the 6 Google Business Profiles;
  - confirm GLS's exact ÖSD/Goethe status in writing.
- **60 days:** publish the Ausbildung guide (FR, then AR and EN). Add Goethe B1/B2 preparation sections. Translate the blog post to EN. Collect reviews per centre.
- **90 days:** re-check rankings (about 270 units) and read the first Search Console data per language folder. Adjust the EN/DE/AR titles from real queries, and decide on a German Ausbildung page.

Details: `13-90-day-seo-roadmap.md`.

## Decisions needed from the owner

1. **ÖSD/Goethe status.** Is GLS an official exam centre, a partner, or preparation only? The new copy says "preparation". The existing FR/EN/DE subtitles that already mention an exam centre were left untouched.
2. **http → https 301** on the server or in Cloudflare.
3. **Google Business Profile** per centre: verified, correct, and linked to `/fr/sites/gls-{city}`.
4. **Studienkolleg detail pages:** fixed in code (localised titles on FR/DE/AR). Writing per-language DB meta later is optional.
5. **Ausbildung guide:** validate the facts in the FR draft before publishing.
6. **Salé:** confirm the price shown on the pricing page (1,300 DH) and the map pin.
7. **Review count** shown on the site: keep it in step with the Google profiles.
8. **Semrush API key:** it is stored in `.env` and was used in this run. Rotate it if `.env` has been shared.
9. Optional: `lang="fr"` on the French review block on EN/DE/AR pages.
10. Optional: `noindex` on the tracking, feedback and attestation form pages. They have no search value, but their indexing was left unchanged.

## Note on the working tree

While this report was being written, 5 files outside this work changed in the working tree:
- `public/assets/css/rtl.css`
- `public/assets/css/frontoffice/home/hero.css`
- `public/assets/css/frontoffice/style.bundle.css`
- `resources/views/frontoffice/home.blade.php`
- `resources/views/frontoffice/layouts/app.blade.php`

They change the Arabic hero font and size so the longer Arabic H1 fits between the side badges. They are not part of this report's changes or counts. Review them separately before committing.
