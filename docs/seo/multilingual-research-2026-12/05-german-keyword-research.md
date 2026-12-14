# 05 — German keyword research (DE, Morocco)

Data: Semrush `ma`, `phrase_these` with intent and KD, 2026-12-14, 55 keywords in one call (350 units). 4 German exam keywords were reused from phase 08. Raw output: `raw/validate-de-ma.json`. Workbook: `excel/GLS_Keyword_Research_DE.xlsx`.

German searches from Morocco come mostly from learners who already study German and look up their exam: ÖSD, Goethe or telc, with the level. Course and "deutsch lernen" queries are much smaller.

## Numbers

| Metric | Value |
|---|---|
| Keywords researched | 59 (55 new + 4 reused) |
| With volume > 0, not rejected | 36 |
| No data | 20 |
| Rejected | 2 (telc b2 590, telc b1 320: GLS does not offer telc) |
| Sum of measured volume (kept) | 6,490 / month |
| GLS ranks for | 5 German keywords |

## GLS rankings (2026-12-14)

| Keyword | Volume | KD | Position | Page |
|---|---|---|---|---|
| ösd prüfung | 720 | 19 | 6 | /de/exams/osd |
| ösd b1 prüfung | 390 | 0* | 8 | /de/exams/osd |
| ösd prüfung b2 | 480 | 16 | 11 | /de/exams/osd |
| ösd prüfung b1 | 880 | 12 | 12 | /de/exams/osd |
| goethe prüfung b2 | 880 | 25 | 33 | /de/exams/goethe |

\* KD 0 means "not computed", not "easy".

## Keywords by cluster

| Cluster | Keywords (volume) | Target |
|---|---|---|
| ÖSD | ösd prüfung b1 880 · ösd prüfung 720 · ösd prüfung b2 480 · ösd b1 prüfung 390 · ösd b2 prüfung 210 · ösd marokko 90 · ösd prüfung a1 90 · ösd zertifikat b1/b2 20 | /de/exams/osd |
| Goethe | goethe prüfung b2 880 · goethe prüfung b1 480 · goethe prüfung 110 · goethe zertifikat b2 110 · goethe zertifikat b1 90 | /de/exams/goethe |
| Levels | deutsch a1 110 · deutsch b2 70 · deutsch b1 50 · deutsch a2 30 · deutsch für anfänger 20 · deutschkurs a1/b1/b2 10–20 | /de/niveaux/* |
| Courses | deutschkurs 20 · deutschkurs online 20 · deutsch lernen online 10 · sprachkurs deutsch 10 | /de/intensive-courses, /de/online-courses |
| Level test | deutsch test 90 · einstufungstest deutsch 10 | /de/discover-your-level |
| Studienkolleg | studienkolleg marokko 20 · studienkolleg deutschland 20 · studieren in deutschland 10 | /de/studienkollegs |
| Ausbildung | ausbildung in deutschland 590 (KD 68) · ausbildung deutschland 40 | no page (FR/EN/AR guide first) |
| Broad | deutsch lernen 720 (KD 69) | /de, secondary only |

## Goethe SERP (goethe prüfung b2)

goethe.de holds positions 1–4, 6 and 10. The others are prepmyfuture.com (5), scribd (7), DW (8) and a Goethe-Institut Facebook post (9). GLS is at 33. The searcher wants exam information from the exam body. GLS's angle is preparation, so the DE Goethe page now says "Vorbereitung auf die Goethe-Prüfung in Marokko". The page does not claim to be an exam centre.

## What was done

- /de/exams/osd: title "ÖSD-Prüfung B1 & B2 in Marokko – Vorbereitung | GLS", H1 "ÖSD-Prüfung in Marokko – Vorbereitung und Zertifikat", and two new H2 sections (ÖSD-Prüfung B1 / B2, facts from osd.at).
- /de/exams/goethe: preparation title, H1 and meta.
- Level pages: "Deutschkurs A1 für Anfänger in Marokko | GLS" and so on, with one H1 each.
- Centre pages: "Deutschkurs in {Stadt} – A1 bis C1 | GLS Sprachenzentrum".
- Studienkollegs: the title and H1 were in English on /de. They now use a German title, intro and guide (new file `resources/lang/de/studienkollegs.php`).
- /de/gls-inscription had the homepage title. It now has its own.
- The homepage title and meta were kept, because they were already German and keyword-aligned. Only the H1 and the centre-card labels changed.
