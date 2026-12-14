# 03 — French keyword research (FR, Morocco)

Data: Semrush `ma` database. Most French metrics come from the phase-08 study (2026-11-03, see `docs/seo/french/08-*`). This run re-checked GLS rankings on 2026-12-14 with `resource_organic` and added 7 new keywords. Workbook: `excel/GLS_Keyword_Research_FR.xlsx`.

French is the main search language for German learning in Morocco. Its demand is about 15 times the English demand and 6 times the German demand (sum of measured volumes in the workbooks).

## Numbers

| Metric | Value |
|---|---|
| Keywords researched | 207 (163 from phase 08, 37 rejected in phase 08 and kept for history, 7 new) |
| With volume > 0, not rejected | 102 |
| Semrush no data | 56 |
| Rejected | 39 |
| Sum of measured volume (kept keywords) | 42,430 / month |
| GLS ranks in `ma` (2026-12-14) | 15 keywords |

## Where GLS stands (2026-12-14 against 2026-11-03)

| Keyword | Volume | KD | GLS position | Page |
|---|---|---|---|---|
| centre allemand | 590 | 44 | **3** (was 10) | /fr |
| ösd | 9,900 | 24 | 9 (was 5) | /fr/exams/osd |
| osd | 9,900 | 21 | 2 (SERP check) | /fr/exams/osd |
| ösd maroc | 1,300 | 26 | 2 | /fr/exams/osd |
| osd ma | 1,300 | 29 | 3 | /fr/exams/osd |
| centre ösd marokko | 1,000 | 30 | 9 | /fr/exams/osd |
| ösd fes | 1,000 | 33 | 12 (new) | /fr/exams/osd |
| ösd b1 | 880 | 13 | 13 | /fr/exams/osd |
| ösd b2 | 390 | 15 | 20 | /fr/exams/osd |
| studienkolleg | 390 | 30 | 36 | /fr/studienkollegs |
| academie allemand | 2,900 | 16 | 42 (was 13) | competitor brand, not a target |

The ÖSD cluster is GLS's strongest asset. The `ösd` drop from 5 to 9 happened while the B1/B2 sections were still in draft (they are now in the FR page, commit 67cd111). Watch it over the next 4 weeks before changing anything else.

## Clusters (kept keywords)

| Cluster | Main keywords (volume) | Target page |
|---|---|---|
| ÖSD exam | ösd / osd 9,900 · ösd maroc 1,300 · osd ma 1,300 · centre ösd marokko 1,000 · ösd b1 880 · osd b1 590 · ösd b2 390 · osd a1 140 | /fr/exams/osd |
| Goethe exam | goethe b2 390 · goethe b1 170 · goethe a1 70 · examen goethe 30 · certificat goethe 30 | /fr/exams/goethe |
| Brand-neutral "German centre" | centre allemand 590 · centre de langue allemand 260 · langue allemande 210 · apprendre l'allemand 170 | /fr |
| Local centres | centre allemand rabat 260 · casablanca 210 · agadir 170 · marrakech 140 · kenitra 90 · cours d'allemand casablanca/rabat 30 | /fr/sites/gls-{city} |
| Courses | cours en allemand 110 · cours allemand 70 · cours de langue allemande 30 · formation en allemand 30 | /fr/intensive-courses |
| Levels | cours a1 allemand 30 · apprendre l allemand a1 40 · allemand a1 30 · cours allemand pour débutant 30 | /fr/niveaux/a1 … c1 |
| Studienkolleg / study | studienkolleg 390 · etudier en allemagne 70 | /fr/studienkollegs |
| Ausbildung / work | ausbildung 6,600 (KD 64) · travailler en allemagne 170 · travail en allemagne 170 · ausbildung maroc 30 | **no page yet**: guide drafted in `docs/seo/french/11-*` |

## Rejected (examples)

- telc keywords (telc rabat 1,300, telc meknes 2,400, telc b2 590): GLS does not offer telc.
- Competitor brands (academie allemand 2,900, academy allemand 720).
- Generic "allemagne" and visa queries with no course intent.
- Three Latin-script keywords from the Arabic probe were moved here because they are French queries.

## On-page status

The French pages were optimised in phase 08 (titles, metas, H1s and level pages). This run changed nothing in the French copy except:
- level pages A1–C1: the dead `/courses` link now points to `/fr/intensive-courses`;
- own meta descriptions for `/fr/certificate-check`, `/fr/exams/gls` and `/fr/partners/fc-marokko`;
- a "– page N" suffix on the titles of paginated blog and Studienkolleg lists.

## What French still needs

1. The Ausbildung guide (6,600/month, the largest uncovered demand). A draft exists; it needs owner review of the facts before publishing.
2. Local centre pages: "centre allemand {city}" volumes are measured, but GLS has no position for them yet. Owner actions: Google Business Profile per centre and reviews per centre.
3. Goethe B1/B2 preparation content on /fr/exams/goethe (goethe b2 390, goethe b1 170).
