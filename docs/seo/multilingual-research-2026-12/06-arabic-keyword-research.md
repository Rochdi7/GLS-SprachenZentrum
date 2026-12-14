# 06 — Arabic keyword research (AR, Morocco)

Data: Semrush `ma`, `phrase_these` with intent and KD, 2026-12-14, 49 keywords in 2 batches (the first single call returned 414, too long, and was not billed). 300 units in total. Raw output: `raw/validate-ar-ma-1.json` and `-2.json`. Workbook: `excel/GLS_Keyword_Research_AR.xlsx` (right-to-left sheets).

The list covers both spellings that Moroccans type: with and without hamza (الالمانية / الألمانية). It also includes Latin-script Darija probes ("t3alam almania", "almania"). Semrush groups many hamza variants under the same volume.

## Numbers

| Metric | Value |
|---|---|
| Keywords researched | 46 (49 checked; 3 Latin-script terms moved to the French workbook) |
| With volume > 0, not rejected | 18 |
| No data | 19 (including all Latin Darija probes except "almania") |
| Rejected | 8 |
| Sum of measured volume (kept) | 2,530 / month |
| GLS ranks for | 0 Arabic keywords |

## Kept keywords

| Keyword | Volume | KD | Intent | Target page | Role |
|---|---|---|---|---|---|
| مركز تعليم اللغة الالمانية | 140 | n/a | commercial | /ar | primary |
| تعلم اللغة الالمانية / الألمانية | 720 | 53 | informational | /ar | secondary |
| تعلم الالمانية | 260 | n/a | informational | /ar | secondary |
| تعلم اللغة الالمانية في المغرب | 30 | n/a | commercial | /ar | secondary |
| كورسات اللغة الالمانية | 30 | n/a | commercial | /ar/intensive-courses | primary |
| دروس اللغة الالمانية | 20 | n/a | commercial | /ar/intensive-courses | secondary |
| معهد اللغة الالمانية | 50 | n/a | commercial | /ar/about | secondary |
| تعلم الالمانية للمبتدئين | 20 | n/a | commercial | /ar/niveaux/a1 | primary |
| امتحان اللغة الالمانية | 20 | n/a | commercial/informational | /ar/exams/osd | primary |
| شهادة اللغة الالمانية | 10 | n/a | commercial/informational | /ar/exams/osd | secondary |
| الدراسة في المانيا | 140 | n/a | informational | /ar/studienkollegs | primary |
| الدراسة في المانيا للمغاربة | 20 | n/a | informational | /ar/studienkollegs | secondary |
| اوسبيلدونغ | 140 | n/a | informational | Ausbildung guide (not created) | primary |
| التكوين المهني في المانيا | 140 | n/a | informational | Ausbildung guide (not created) | secondary |
| العمل في المانيا | 20 | n/a | informational | Ausbildung guide (not created) | supporting |

## Rejected

| Keyword | Volume | Why |
|---|---|---|
| المانيا | 2,900 | country name, news/football/travel intent |
| almania | 1,900 | same, Latin script |
| اللغة الالمانية / الألمانية | 590 | dictionary/Wikipedia intent, KD 64 |
| الهجرة الى المانيا | 70 | immigration intent; GLS does not sell visas |
| معهد غوته / معهد جوته | 20 / 10 | Goethe-Institut brand (navigational) |

## SERP (تعلم اللغة الالمانية)

The top 10 are learning resources: DW (1), deutsch.info (2), a Play Store app (3), goethe.de Egypt (4), YouTube (5), lingohut, deutschakademie, islamweb and EF. No Moroccan language school appears. The query is mainly informational. GLS can only compete through the homepage with "in Morocco" wording plus the local signal. Semrush has no SERP snapshot for مركز تعليم اللغة الالمانية (no data, not billed).

## What was done

- /ar homepage: title "مركز تعليم اللغة الألمانية في المغرب – تعلم الألمانية مع GLS", H1 "تعلم اللغة الألمانية في المغرب – خطوتك الأولى نحو ألمانيا", and an intro naming the 6 cities.
- Centre pages: "مركز تعليم اللغة الألمانية في {city} – GLS" with H1 "مركز GLS لتعليم اللغة الألمانية في {city}".
- Level, exam, course, online, pricing, level-test, about, FAQ and contact pages: own titles and metas. Before, 40 AR pages shared one default description.
- Studienkollegs: the page was in English on /ar. It now has an Arabic title, H1, intro and guide (new `resources/lang/ar/studienkollegs.php`).
- The blog post exists only in French. It was served at /ar with French text and was in hreflang and the sitemap. It is now `noindex,follow` on /ar and /de, and it is removed from hreflang and the sitemap for those languages.

## Note on Darija

No Latin Darija phrase returned measurable volume. Arabic-script MSA phrasing is what Semrush measures. Darija belongs in ads and social copy, not in titles.
