# 09 — Keyword cannibalisation analysis

Checks used:
- the 2026-12-14 live crawl (titles, H1s and descriptions per URL);
- Semrush `resource_organic` for gls-sprachzentrum.ma (which URL ranks for which keyword);
- the local render of the changed pages (116 URLs).

## Found before the changes

| # | Conflict | Languages | Effect | Resolution |
|---|---|---|---|---|
| 1 | Homepage and /gls-inscription had the same title | DE (AR used the site default) | Two URLs competed for "Deutsch lernen in Marokko" | Registration pages got their own title and meta ("Anmeldung zum Deutschkurs", "التسجيل في دورة اللغة الألمانية") |
| 2 | 29–40 pages per language shared one default meta description | EN/DE/AR | Google sees near-duplicate snippets and picks its own text | Every commercial page now has its own description |
| 3 | Studienkolleg index used an English title on /de and /ar | DE/AR | The /en page and the /de and /ar pages had identical titles | German and Arabic titles, H1s and intros |
| 4 | The blog post served French text at /de and /ar with hreflang | DE/AR | Three near-identical URLs for one article | /de and /ar are `noindex,follow` and removed from hreflang and the sitemap. FR (and EN, when translated) stay |
| 5 | Paginated blog and Studienkolleg lists shared the title of page 1 | all | Duplicate titles | "– page N" suffix. `?page=1` canonicalises to the list URL |
| 6 | Level page H1 repeated itself ("Learn German Level A1 / Learn German at Level A1") | EN/DE/AR | Weak, duplicated heading signal | One H1: "German A1 course – beginner level" and the equivalents |

## Checked and not a conflict

| Pair | Why it is fine |
|---|---|
| /fr/exams/osd ↔ /fr/niveaux/b1, b2 | Exam page = "ösd b1 / ösd b2" (exam intent). Level pages = "cours allemand b1" (course intent). Semrush shows every ösd term ranking on /fr/exams/osd only. |
| /fr ↔ /fr/sites/gls-{city} | Homepage = "centre allemand" (no city). City pages = "centre allemand {city}". |
| /fr ↔ /fr/intensive-courses | "centre allemand / centre de langue" vs "cours allemand". Different heads. |
| /de/exams/goethe ↔ /de/exams/osd | Different exam brands. |
| Same page in 4 languages | Not cannibalisation: hreflang links them, and each targets its own-language query. |
| /lp/* landing pages | `noindex` (3 per language). They cannot compete. |

## Remaining risks to watch

1. **ösd (9,900) moved from #5 to #9** between 2026-11-03 and 2026-12-14. The only URL ranking is /fr/exams/osd, so this is not cannibalisation. Check again in 4 weeks, after Google recrawls the B1/B2 sections.
2. **Future Ausbildung guide vs /studienkollegs.** Keep Ausbildung (vocational training, work) and Studienkolleg (university preparation) as separate intents. Link between them, and never put "ausbildung" in a Studienkolleg title.
3. **Studienkolleg detail pages** use an English meta title stored in the database for every language. This is CMS data and was left open for the owner (see 10 and 00).
