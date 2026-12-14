# 01 — Previous SEO work: what already exists (recovered 2026-12-14)

Read before any new research. Nothing listed here was deleted, overwritten or re-queried. The French research is the base of `GLS_Keyword_Research_FR.xlsx`.

## 1. Sources read

| Source | Content |
|---|---|
| `CLAUDE.md` | Stack, routes, localisation, **never `route:cache`** (it returns 404 for the whole site) |
| Project memory (`MEMORY.md` + Semrush, route-cache and reCAPTCHA notes) | Semrush key usage, measured unit prices, deploy history, open items |
| `docs/seo-keyword-research.md` + `.claude/skills/semrush-keywords` | Cost-controlled Semrush workflow (budget guard, usage log, cache) |
| `docs/seo/french/01…11` (14 Markdown, 7 CSV, 2 XLSX, 22 per-page CSV, 17 raw files) | French research, phases 01–11 |
| `storage/app/seo/semrush-usage.jsonl` (35 calls before this project), `storage/app/seo/keywords/*` (14 snapshots) | Every past Semrush call, with units |
| Git history (798 commits) | SEO commits listed below |

No Ahrefs export and no Google Search Console export exist in the repository. The Ahrefs MCP server is configured but not authorised in this session. GSC was never connected. Ranking data therefore comes from Semrush only.

## 2. SEO commits

| Commit | Date | What it did |
|---|---|---|
| `441dc6c` | 2026-10-19 | Semrush tooling (`seo:keywords`, `SemrushService`, 23 tests) + first French research |
| `bd71606` | 2026-10-22 | FR titles, metas and H1 on 22 pages; `seo_trans()` (no French fallback on EN/DE/AR); footer centre slugs; sitemap + `/niveaux/c1` and 6 centres |
| `9a1efa4` | — | Maps / Ahrefs connection settings |
| `a6060c9` | 2026-11-03 | Phase 08: business map, 63-page audit, Morocco keyword clusters, `centre allemand` strategy |
| `1055d2c` | 2026-11-03 | `centre allemand` on the homepage and 6 centre pages; LocalBusiness JSON-LD; query-free canonicals; dead links; `/online-registration` 301 |
| `26b9dfb`, `8ceda58` | 2026-11 | Real Google reviews per centre instead of invented testimonials |
| `67cd111` | 2026-11-03 | ÖSD B1/B2 sections (FR), Studienkolleg intro + guide (FR), Ausbildung article draft |

## 3. Research that is still valid (reused as is)

| Item | File | Status |
|---|---|---|
| 163 relevant French keywords, one owner each | `french/08-page-keyword-research.csv`, `08-keyword-page-mapping.csv` | **Valid.** Imported into the FR workbook with the original retrieval dates. |
| 37 rejected keywords (dog breeds, GLS parcels, Mercedes GLS, Goethe-Institut navigational…) | `french/08-rejected-keywords.csv` | **Valid.** Imported as `REJECTED`. |
| Page strategy and cannibalisation rules | `french/08-page-keyword-strategy.md` | **Valid.** Applied unchanged to FR and extended to the other 3 languages (see `09-…`). |
| `centre allemand` position-1 plan | `french/09-…` | Actions 1, 2, 4 and 5 are done (`10-…`). Action 3 (Google Business Profiles) and action 6 (links) are still open. |
| Business facts and contradictions | `french/08-gls-business-understanding.md` | **Valid.** Re-checked against the live site on 2026-12-14. |
| Measured Semrush prices | memory + usage log | `phrase_these` with `intent` + `keyword_difficulty` = 10 units/keyword. Never use `phrase_kdi` (50). |

## 4. Data refreshed on 2026-12-14 (and why)

Only one French refresh was made: the list of GLS rankings (`resource_organic`, 270 units). It measures the result of the November work and does not repeat earlier keyword research.

| Keyword | 2026-11-03 | 2026-12-14 | Reading |
|---|---|---|---|
| **centre allemand** (590) | #10 | **#3** | The November on-page work (`1055d2c`) moved GLS up 7 places |
| osd (9,900) | #2 | #2 (SERP check) | Stable |
| ösd (12,100, was 9,900) | #5 | #9 | Dropped 4 places; volume up. Watch it. The ÖSD page is unchanged in FR |
| ösd maroc / osd ma (1,300 each) | #2 / #3 | #2 / #3 | Stable |
| centre ösd marokko (1,000) | #9 | #9 | Stable |
| ösd b1 (880) | #13 | #13 | Stable |
| studienkolleg (390) | #36 (Hamburg detail page) | #36 | Unchanged. The FR intro and guide went online in November; not ranking yet |
| academie allemand (2,900) | #13 | #42 | Competitor brand, not a target |
| New: ösd fes (1,000) | — | #12 | ÖSD intent; GLS has no Fès centre |
| New: goethe prüfung b2 (880) | — | #33 (`/de/exams/goethe`) | German-language opportunity (DE workbook) |

## 5. Completed, open and rejected recommendations

**Completed (earlier phases):** unique FR titles, metas and H1 · `seo_trans()` · footer slugs · sitemap entries · `centre allemand` on the homepage and 6 centres · LocalBusiness JSON-LD · query-free canonicals · `/online-registration` 301 · FR ÖSD B1/B2 sections · FR Studienkolleg guide · real reviews.

**Still open from earlier phases (not code, or waiting for the owner):**
1. Official exam-centre status. The FR ÖSD meta still says "sessions sur place dans nos centres, certificat reconnu…". A section subtitle on the ÖSD and Goethe pages says "Centre officiel d'examen ÖSD/Goethe" in FR, "Official ÖSD exam center" in EN and "Offizielles ÖSD-Prüfungszentrum" in DE (all pre-existing). The same pages also say GLS books the exam "with the ÖSD centre". This needs written confirmation. The existing wording was not touched, and none of the new titles, metas, H1s or sections written in this project claims exam-centre status. They say "preparation" and "registration for the official exam" only.
2. `http://` returns 404 (Cloudflare "Always Use HTTPS" or an nginx 301).
3. Google Business Profiles (6), NAP format, review source.
4. Ausbildung guide page (FR article draft ready in `french/11-article-ausbildung.md`, not published).
5. Studienkolleg detail pages show the English DB `meta_title` in all languages.
6. Semrush key rotation (the key was pasted in chat on 2026-10-19).

**Rejected earlier and still rejected:** Goethe-Institut navigational terms, competitor brands, cities without a centre (Tanger, Fès, Meknès…), private lessons, dog-breed and parcel homonyms.

## 6. What was missing before this project

- **No EN, DE or AR keyword research at all.** The only German keywords were 4 ÖSD terms found by accident in the FR ranking list.
- EN/DE/AR pages had translated titles (October), but 29 to 33 pages per language used one default meta description.
- No language-level review of hreflang targets (the blog post was declared in DE/AR while showing French text).
