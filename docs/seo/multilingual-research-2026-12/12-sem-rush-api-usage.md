# 12 — Semrush API usage

Calls were made through `app/Services/Seo/SemrushService.php`, which applies a budget guard, a cache and an append-only usage log at `storage/app/seo/semrush-usage.jsonl`. The scripted runner is `tools/semrush_run.php`. The API key was read from `.env` and was never printed or written to any file in this folder. All `raw/*.json` files were checked for the key.

## This run (2026-12-14, budget cap set to 2,500 units)

| # | Report | Database | Request | Rows | Units |
|---|---|---|---|---|---|
| 1 | resource_organic | ma | gls-sprachzentrum.ma (rankings re-check) | 27 | 270 |
| 2 | phrase_these (+intent, KD) | ma | 53 English keywords | 31 | 310 |
| 3 | phrase_these (+intent, KD) | ma | 55 German keywords | 35 | 350 |
| 4 | phrase_these (+intent, KD) | ma | Arabic keywords, batch 1 of 2 | 15 | 150 |
| 5 | phrase_these (+intent, KD) | ma | Arabic keywords, batch 2 of 2 | 15 | 150 |
| 6 | resource_organic | ma | academieallemande.ma | 20 | 200 |
| 7 | resource_organic | ma | germarok.ma | 8 | 80 |
| 8 | resource_organic | ma | bremencenter.com | 7 | 70 |
| 9 | resource_organic | ma | centreallemand-hamra.com | 4 | 40 |
| 10 | phrase_organic | ma | osd | 10 | 100 |
| 11 | phrase_organic | ma | تعلم اللغة الالمانية | 10 | 100 |
| 12 | phrase_organic | ma | مركز تعليم اللغة الالمانية | 0 | no_data (not billed) |
| 13 | phrase_organic | ma | goethe prüfung b2 | 10 | 100 |
| 14 | phrase_organic | ma | osd exam | 0 | no_data (not billed) |
| | **Total** | | | **192 rows** | **1,920 units** |

The first attempt to send all 49 Arabic keywords in one `phrase_these` call returned HTTP 414 (URI too long). It was not billed and not logged, and it was replaced by calls 4 and 5.

Pricing observed: `phrase_these` with intent and KD columns costs 10 units per returned keyword. `resource_organic` and `phrase_organic` cost 10 units per row. Keywords that come back with no data are not billed.

## Cumulative (usage log)

| Date | Calls | Units | Purpose |
|---|---|---|---|
| 2026-10-19 | 1 | 30 | first test |
| 2026-10-21 | 14 | 2,220 | initial French research |
| 2026-10-27 | 1 | 1,000 | French full-search |
| 2026-11-03 | 19 | 840 | phase-08 French validation |
| 2026-12-14 | 14 | 1,920 | this multilingual run |
| **Total** | **49** | **6,010** | |

Remaining balance: the API does not return the account balance with these reports, so it is not stated here. Check it in the Semrush dashboard (Subscription info → API units).

## How spending was kept low

- The 163 French keyword metrics from phase 08 (2026-11-03) were reused rather than re-bought. Only GLS rankings were refreshed (1 call, 270 units).
- Every EN/DE/AR candidate went through a single `phrase_these` validation. There were no `phrase_related` or `phrase_fullsearch` expansions, which cost 20–40 units per row.
- 4 competitor domains, each capped by display_limit. 5 SERP snapshots, one or two per language.

## Freshness

| Data | Retrieved | Treat as current until |
|---|---|---|
| EN/DE/AR volumes, KD, intent | 2026-12-14 | about 2027-06 (re-check high-priority keywords only) |
| FR volumes, KD | 2026-11-03 (phase 08) | about 2027-05 |
| GLS rankings | 2026-12-14 | re-check monthly (1 call, about 270 units) |
| Competitor rankings / SERPs | 2026-12-14 | re-check quarterly |

Semrush volumes are monthly averages over the last 12 months for the `ma` database. They are estimates, not Google Search Console figures. Once Search Console data is available, prefer it.
