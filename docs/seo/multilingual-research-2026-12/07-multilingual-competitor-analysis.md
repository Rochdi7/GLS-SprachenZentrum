# 07 — Multilingual competitor analysis

Data: Semrush `ma`, 2026-12-14.
- `resource_organic` (each domain's ranking keywords) for 4 Moroccan German schools.
- `phrase_organic` (top-10 SERP) for 5 keywords, one or more per language.

Raw output: `raw/comp-*.json` and `raw/serp-*.json`. The workbooks hold the full rows in their "Competitors" sheets.

Nothing below copies competitor content. Competitors are used only to judge which queries are winnable and which belong to brands or exam bodies.

## Moroccan German schools (organic, `ma`)

| Domain | Rows returned | What it ranks for | Overlap with GLS |
|---|---|---|---|
| academieallemande.ma | 20 | its brand (academie allemand 2,900 #1, academy allemand 720 #1), **telc** (telc casablanca #1, telc rabat #2, telc meknes #3, telc b2 #2, telc #8), centre allemand **#1** | centre allemand (GLS #3). telc is not GLS's offer. |
| germarok.ma | 8 | brand (germarok casablanca 880 #1), centre allemand #7, weak spots on goethe casablanca (#23–27) and centre ösd marokko #26 | centre allemand, centre ösd marokko (GLS #9) |
| bremencenter.com | 7 | centre allemand #4, ÖSD dates page (osd ma #15, centre ösd marokko #14, ösd b1 #23, ösd fes #26) | ÖSD cluster: GLS is ahead on every shared term |
| centreallemand-hamra.com | 4 | brand (al hamra #1), centre allemand #2 | centre allemand |

Findings:
1. **"centre allemand" (590, KD 44)** is the one generic French commercial query that every school fights for: academieallemande #1, hamra #2, GLS #3, bremencenter #4, germarok #7. GLS moved from #10 to #3 since 2026-11-03.
2. **ÖSD is GLS's moat.** The only other school ranking on ÖSD terms is bremencenter, from position 14 down, with a dates page. GLS is #2–#13 on the same terms.
3. **telc is academieallemande's moat.** Its demand is large (telc meknes 2,400, telc rabat 1,300, telc 1,900), but GLS does not offer telc. Do not target it, and do not create telc pages.
4. No competitor ranks for English, German or Arabic commercial queries. Their visible rankings are French or brand terms. bremencenter has an /ar/ section, but it ranks only for an unrelated weather query.

## SERPs by language

| Keyword (language) | Volume | Top results | GLS |
|---|---|---|---|
| osd (FR/neutral) | 9,900 | osd.ma #1, **GLS #2**, ils-stgallen.ch #3, osd.at #4, Facebook "Centre ÖSD Marokko" #5/#7, lenovo/wikipedia (OSD acronym) | #2 |
| goethe prüfung b2 (DE) | 880 | goethe.de ×7 (1–4, 6, 10), prepmyfuture.com #5, scribd #7, DW #8 | #33 (not in top 10) |
| تعلم اللغة الالمانية (AR) | 720 | DW #1, deutsch.info #2, Play Store app #3, goethe.de #4, YouTube #5, lingohut, deutschakademie, islamweb, ef.com | not in top 10 |
| osd exam (EN) | 260 | no SERP snapshot in `ma` (no_data, not billed) | — |
| مركز تعليم اللغة الالمانية (AR) | 140 | no SERP snapshot in `ma` (no_data, not billed) | — |

Reading the SERPs:
- **Exam queries** (osd, goethe prüfung b2) are owned by the exam bodies: osd.ma, osd.at and goethe.de. GLS wins where the searcher wants preparation, or a local place to sit the exam. That is why the EN/DE/AR exam pages now say "preparation". They make no exam-centre or accreditation claim.
- **Arabic "learn German"** is a free-resources SERP (apps, DW, YouTube). The realistic target is the commercial phrase مركز تعليم اللغة الالمانية (140) and the "in Morocco" variants, served by /ar and the centre pages.

## Opportunities per language

| Language | Opportunity | Why it is winnable |
|---|---|---|
| FR | centre allemand #3 → #1–2; "centre allemand {city}" (90–260 each) | Competitors rank with their homepage only. GLS has one page per city. Needs Google Business Profiles and reviews per centre. |
| FR | ösd / ösd b1 / ösd b2 back into the top 5 | B1/B2 sections are live. Only bremencenter competes, and from far behind. |
| FR/EN/AR | Ausbildung guide (ausbildung 6,600; ausbildung in germany 720; اوسبيلدونغ 140 + التكوين المهني في المانيا 140) | No Moroccan school ranked in the checked data. It is informational, but tied to GLS's real B1/B2 offer. |
| DE | ösd prüfung b1/b2 (#11–12) into the top 10 | The B1/B2 H2 sections were added on /de. |
| DE | goethe prüfung b1/b2: preparation angle | goethe.de will keep 1–4. Positions 5–10 hold prep sites (prepmyfuture, DW). |
| EN | osd exam / german a1 | Tiny volume and no local competitor. The new titles are enough. |
| AR | مركز تعليم اللغة الالمانية (140) | No competitor school has an Arabic page targeting it. |
