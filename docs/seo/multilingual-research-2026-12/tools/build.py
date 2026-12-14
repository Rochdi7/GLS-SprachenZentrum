"""Build the Excel deliverables of the 2026-12 multilingual SEO project.

Inputs (all inside the repo):
  raw/2026-12-14-live-crawl.json         live crawl (before the 2026-12-14 changes)
  raw/2026-12-14-local-render-after.json local kernel render (after the changes)
  raw/*.json                             Semrush outputs of 2026-12-14
  ../french/08-*.csv, ../french/raw/08-serp-ma.json   French research (preserved, reused)
  tools/decisions.py                     EN/DE/AR keyword and page decisions

Run from the repo root:  python -I docs/seo/multilingual-research-2026-12/tools/build.py
No network call, no Semrush call.
"""
import csv, json, os, re, sys, collections
from openpyxl import Workbook
from openpyxl.styles import Alignment, Font, PatternFill
from openpyxl.utils import get_column_letter

HERE = os.path.dirname(os.path.abspath(__file__))
BASE = os.path.dirname(HERE)
RAW = os.path.join(BASE, "raw")
XL = os.path.join(BASE, "excel")
FR_DIR = os.path.join(BASE, "..", "french")
sys.path.insert(0, HERE)
import decisions as DEC  # noqa: E402

SITE = "https://gls-sprachzentrum.ma"
TODAY = "2026-12-14"
INTENT = {"0": "commercial", "1": "informational", "2": "navigational", "3": "transactional"}
LANG_NAME = {"fr": "French", "en": "English", "de": "German", "ar": "Arabic"}

def load(name):
    return json.load(open(os.path.join(RAW, name), encoding="utf-8"))

def intent_label(code):
    if not code:
        return ""
    return " + ".join(INTENT.get(c.strip(), c) for c in str(code).split(","))

# ───────────────────────── Semrush data ─────────────────────────
ORG = load("gls-organic-ma.json")
gls_pos = {}
for r in ORG["rows"]:
    k = r["Keyword"]
    p = int(r["Position"])
    if k not in gls_pos or p < gls_pos[k][0]:
        gls_pos[k] = (p, r["Url"].replace(SITE, ""), r.get("Previous Position"))
SERPS = {}
for i in range(5):
    d = load(f"serp-{i}.json")
    SERPS[d["params"]["phrase"]] = d
fr_serp = json.load(open(os.path.join(FR_DIR, "raw", "08-serp-ma.json"), encoding="utf-8"))

def serp_domains(kw):
    d = SERPS.get(kw)
    if d and d["rows"]:
        return ", ".join(f'{r["Position"]}. {r["Domain"]}' for r in d["rows"][:6])
    if d and d["no_data"]:
        return "Semrush no_data (2026-12-14)"
    if kw == "centre allemand":
        return ", ".join(f'{i+1}. {r["Domain"]}' for i, r in enumerate(fr_serp["serps"]["centre allemand"][:6])) + " (2026-11-03)"
    return ""

def validate_rows(files):
    rows, requested = {}, []
    for f in files:
        d = load(f)
        requested += d["params"]["phrase"].split(";")
        for r in d["rows"]:
            rows[r["Keyword"]] = (r, d["retrieved_at"][:10])
    return rows, requested

VAL = {"en": validate_rows(["validate-en-ma.json"]),
       "de": validate_rows(["validate-de-ma.json"]),
       "ar": validate_rows(["validate-ar-ma-1.json", "validate-ar-ma-2.json"])}

# ───────────────────────── styling helpers ─────────────────────────
HEAD_FILL = PatternFill("solid", fgColor="1F3864")
PRIO_FILL = {"Critical": "C00000", "High": "ED7D31", "Medium": "FFD966", "Low": "D9E1F2", "—": "EDEDED"}

def sheet(wb, title, headers, rows, widths=None, rtl_cols=(), rtl=False, first=False, note=None):
    ws = wb.active if first else wb.create_sheet()
    ws.title = title[:31]
    start = 1
    if note:
        ws.cell(row=1, column=1, value=note).font = Font(italic=True, color="555555")
        start = 2
    for c, h in enumerate(headers, 1):
        cell = ws.cell(row=start, column=c, value=h)
        cell.font = Font(bold=True, color="FFFFFF")
        cell.fill = HEAD_FILL
        cell.alignment = Alignment(wrap_text=True, vertical="center")
    for r_i, row in enumerate(rows, start + 1):
        for c, v in enumerate(row, 1):
            cell = ws.cell(row=r_i, column=c, value=v)
            cell.alignment = Alignment(vertical="top", wrap_text=isinstance(v, str) and len(v) > 40,
                                       horizontal="right" if headers[c - 1] in rtl_cols else None,
                                       readingOrder=2 if headers[c - 1] in rtl_cols else 0)
            if isinstance(v, int):
                cell.number_format = "#,##0"
            elif isinstance(v, float):
                cell.number_format = "0.00"
            if headers[c - 1] == "Priority" and v in PRIO_FILL:
                cell.fill = PatternFill("solid", fgColor=PRIO_FILL[v])
                if v in ("Critical",):
                    cell.font = Font(color="FFFFFF", bold=True)
    for c, h in enumerate(headers, 1):
        w = (widths or {}).get(h)
        if not w:
            longest = max([len(str(h))] + [min(len(str(r[c - 1])), 60) for r in rows if c - 1 < len(r) and r[c - 1] is not None] or [10])
            w = max(10, min(60, longest + 2))
        ws.column_dimensions[get_column_letter(c)].width = w
    ws.freeze_panes = ws.cell(row=start + 1, column=2)
    ws.auto_filter.ref = f"A{start}:{get_column_letter(len(headers))}{start + max(len(rows), 1)}"
    if rtl:
        ws.sheet_view.rightToLeft = True
    return ws

def readme(wb, lines):
    ws = wb.create_sheet("About & sources")
    for i, l in enumerate(lines, 1):
        ws.cell(row=i, column=1, value=l).alignment = Alignment(wrap_text=True, vertical="top")
        if i == 1:
            ws.cell(row=i, column=1).font = Font(bold=True, size=13)
    ws.column_dimensions["A"].width = 140

# ───────────────────────── crawl (before) & render (after) ─────────────────────────
CRAWL = load("2026-12-14-live-crawl.json")["records"]
AFTER = load("2026-12-14-local-render-after.json")

def path_of(url):
    m = re.match(r"https?://(?:www\.)?gls-sprachzentrum\.ma/(fr|en|de|ar)(/[^#]*)?$", url)
    if not m:
        return None, None
    return m.group(1), (m.group(2) or "/")

BEFORE = {}
for r in CRAWL:
    L, p = path_of(r["url"])
    if L and r.get("status") == 200 and not r.get("redirects"):
        BEFORE[(L, p)] = r

def after(L, p):
    key = f"/{L}" + ("/" if p == "/" else p)
    return AFTER.get(key) or AFTER.get(key.rstrip("/"))

# ───────────────────────── keyword rows per language ─────────────────────────
MASTER_HEAD = ["Keyword", "Language", "Script", "Country / database", "Search volume", "KD", "KD note", "Search intent",
               "Intent source", "CPC (USD)", "Paid competition", "GLS position (ma, 2026-12-14)", "GLS ranking URL",
               "SERP competitors (top results)", "Category", "Target URL", "Role", "Priority", "Business relevance",
               "Data status", "Source report", "Retrieved", "Notes"]

def script_of(k):
    if re.search(r"[؀-ۿ]", k):
        return "Arabic"
    return "Latin"

def classify_fr_intent(k):
    return ""

def lang_rows(L):
    rows_by_kw, requested = VAL[L]
    dec = getattr(DEC, L.upper())
    out = []
    seen = set()
    kws = list(dict.fromkeys(requested + [k for k in dec if k not in requested]))
    # DE: reuse the 4 German keywords from the French phase-08 research (GLS rankings)
    if L == "de":
        for k in ["ösd prüfung", "ösd prüfung b1", "ösd b1 prüfung", "ösd prüfung b2"]:
            if k not in kws:
                kws.append(k)
    for k in kws:
        if k in seen:
            continue
        seen.add(k)
        if L == "ar" and k in DEC.LATIN_FROM_AR_TO_FR:
            continue  # reported in the FR workbook
        cat, target, role, prio, rel, note = dec.get(k, ("other", "—", "relevance-only", "Low", "Low", "No decision recorded."))
        r = rows_by_kw.get(k)
        pos = gls_pos.get(k)
        if r:
            row, ret = r
            vol = int(row["Search Volume"])
            kd = int(float(row.get("Keyword Difficulty Index") or 0))
            kd_note = "computed" if kd > 0 else "0 = not computed by Semrush (low volume) — not 'easy'"
            intent = intent_label(row.get("Intent"))
            isrc = "Semrush" if intent else "analysis (wording)"
            status = "MEASURED" if vol > 0 else "VERIFIED_ZERO"
            src = "phrase_these (+intent, KD)"
            cpc, comp = float(row.get("CPC") or 0), float(row.get("Competition") or 0)
        elif pos:
            o = next(x for x in ORG["rows"] if x["Keyword"] == k)
            vol, kd, kd_note = int(o["Search Volume"]), int(float(o["Keyword Difficulty"])), "computed"
            intent, isrc, status, src, ret = intent_label(o["Intents"]), "Semrush", "MEASURED", "resource_organic (GLS ranking)", TODAY
            cpc = comp = None
        else:
            vol = kd = cpc = comp = None
            kd_note, intent, isrc, status, src, ret = "", "", "", "NO_DATA", "phrase_these: not returned (no data, not billed)", TODAY
        if not intent:
            intent = {"course": "commercial", "location": "commercial", "online": "commercial", "level": "commercial",
                      "school": "commercial", "exam": "commercial / informational", "test": "transactional",
                      "study": "informational", "ausbildung": "informational", "generic": "informational",
                      "brand": "navigational", "price": "commercial", "other": "informational"}[cat]
            isrc = "analysis (wording)"
        if role == "reject":
            prio = "—"
            status = status + " / REJECTED"
        out.append([k, LANG_NAME[L], script_of(k), "Morocco (ma)", vol, kd, kd_note, intent, isrc, cpc, comp,
                    pos[0] if pos else None, pos[1] if pos else "", serp_domains(k), cat, target, role, prio, rel,
                    status, src, ret, note])
    order = {"Critical": 0, "High": 1, "Medium": 2, "Low": 3, "—": 9}
    out.sort(key=lambda r: (order.get(r[17], 5), -(r[4] or 0), r[0]))
    return out

def fr_rows():
    rows = list(csv.DictReader(open(os.path.join(FR_DIR, "08-page-keyword-research.csv"), encoding="utf-8-sig"), delimiter=";"))
    rej = list(csv.DictReader(open(os.path.join(FR_DIR, "08-rejected-keywords.csv"), encoding="utf-8-sig"), delimiter=";"))
    out = []

    def prio_fr(x):
        vol = int(x["search_volume"]) if x["search_volume"].isdigit() else 0
        role = x["keyword_role"]
        if x["keyword"] in ("centre allemand", "ösd", "osd", "ösd maroc", "osd ma", "studienkolleg"):
            return "Critical"
        if role == "primary" or vol >= 200:
            return "High"
        if role == "secondary" or vol >= 30:
            return "Medium"
        return "Low"

    def cat_fr(x):
        k, page = x["keyword"], x["assigned_page"]
        if "/sites/" in page: return "location"
        if "/exams/" in page: return "exam"
        if "/niveaux/" in page: return "level"
        if "online" in page: return "online"
        if "studienkolleg" in page: return "study"
        if "ausbildung" in page.lower(): return "ausbildung"
        if "discover" in page: return "test"
        if "pricing" in page: return "price"
        if page in ("/fr", "/fr/about"): return "school"
        if "intensive" in page: return "course"
        return "other"

    for x in rows:
        vol = int(x["search_volume"]) if x["search_volume"].isdigit() else None
        kd = int(float(x["keyword_difficulty"])) if re.match(r"^\d+(\.\d+)?$", x["keyword_difficulty"] or "") else None
        pos = gls_pos.get(x["keyword"])
        lang = "German" if x["assigned_page"].startswith("/de/") else "French"
        note = x["notes"]
        if pos and str(pos[0]) != (x["gls_current_position"] or "").strip():
            note = f"GLS position {x['gls_current_position'] or '—'} (2026-11-03) → {pos[0]} (2026-12-14). " + note
        out.append([x["keyword"], lang, script_of(x["keyword"]), "Morocco (ma)", vol, kd, x["kd_source"],
                    x["search_intent"], x["intent_source"], float(x["cpc_usd"]) if re.match(r"^[\d.]+$", x["cpc_usd"] or "") else None,
                    float(x["paid_competition"]) if re.match(r"^[\d.]+$", x["paid_competition"] or "") else None,
                    pos[0] if pos else (int(x["gls_current_position"]) if (x["gls_current_position"] or "").isdigit() else None),
                    pos[1] if pos else (x["gls_ranking_url"] if x["gls_ranking_url"] not in ("—", "") else ""),
                    serp_domains(x["keyword"]) or x["serp_relevance"], cat_fr(x), x["assigned_page"], x["keyword_role"],
                    prio_fr(x), x["confidence"], x["status"], x["source_report"], x["retrieved_at"], note])
    for x in rej:
        vol = int(x["search_volume"]) if x["search_volume"].isdigit() else None
        pos = gls_pos.get(x["keyword"])
        out.append([x["keyword"], "French", script_of(x["keyword"]), "Morocco (ma)", vol,
                    int(float(x["keyword_difficulty"])) if re.match(r"^\d+(\.\d+)?$", x["keyword_difficulty"] or "") else None,
                    "", x["search_intent"], "phase 08", None, None, pos[0] if pos else None, pos[1] if pos else "", "",
                    "brand/other", "—", "reject", "—", "None", "REJECTED", x["source_report"], x["retrieved_at"], x["rejection_reason"]])
    # New FR-language finds of 2026-12-14
    known = {r[0] for r in out}
    ar_rows, _ = VAL["ar"]
    for k in sorted(DEC.LATIN_FROM_AR_TO_FR):
        row, ret = ar_rows[k]
        out.append([k, "French", "Latin", "Morocco (ma)", int(row["Search Volume"]), None, "0 = not computed",
                    "informational", "analysis (wording)", float(row["CPC"]), float(row["Competition"]), None, "", "",
                    "ausbildung", "NEW: /fr/ausbildung-travailler-en-allemagne (guide) — not created", "supporting", "Low", "medium",
                    "MEASURED", "phrase_these (AR batch, Latin script)", ret, DEC.AR[k][5]])
    extra = {"ösd fes": ("exam", "/fr/exams/osd", "supporting", "Low", "low",
                         "GLS #12 with the FR ÖSD page. GLS has no Fès centre: do not create a Fès page; the ÖSD page already answers 'ÖSD au Maroc'."),
             "germarok": ("brand", "—", "reject", "—", "None", "Competitor brand (GLS #19 by accident)."),
             "institut goethe": ("brand", "—", "reject", "—", "None", "Goethe-Institut navigational (GLS #32)."),
             "goethe prüfung b2": ("exam", "/de/exams/goethe", "primary", "High", "high", "German keyword: see the DE workbook.")}
    for k, (cat, target, role, prio, rel, note) in extra.items():
        if k in known:
            continue
        o = next((x for x in ORG["rows"] if x["Keyword"] == k), None)
        out.append([k, "German" if "prüfung" in k else "French", "Latin", "Morocco (ma)", int(o["Search Volume"]) if o else None,
                    int(float(o["Keyword Difficulty"])) if o else None, "computed", intent_label(o["Intents"]) if o else "",
                    "Semrush", None, None, gls_pos[k][0] if k in gls_pos else None, gls_pos[k][1] if k in gls_pos else "",
                    "", cat, target, role, prio, rel, "MEASURED" + (" / REJECTED" if role == "reject" else ""),
                    "resource_organic (GLS ranking)", TODAY, note])
    order = {"Critical": 0, "High": 1, "Medium": 2, "Low": 3, "—": 9}
    out.sort(key=lambda r: (order.get(r[17], 5), -(r[4] or 0), r[0]))
    return out

KW = {"fr": fr_rows(), "en": lang_rows("en"), "de": lang_rows("de"), "ar": lang_rows("ar")}
COMMERCIAL_CATS = {"course", "level", "location", "exam", "online", "test", "school", "price"}

# ───────────────────────── page mapping rows ─────────────────────────
MAP_HEAD = ["Page URL", "Language", "Primary keyword", "Secondary keywords", "Current title (live 2026-12-14)",
            "New / proposed title", "Current H1 (live)", "New / proposed H1", "Meta description (after)", "Recommended action / status"]

def fr_mapping():
    prim = {}
    sec = collections.defaultdict(list)
    for x in csv.DictReader(open(os.path.join(FR_DIR, "08-keyword-page-mapping.csv"), encoding="utf-8-sig"), delimiter=";"):
        if x["keyword_role"] == "primary":
            prim[x["primary_owner_url"]] = x["keyword"]
        elif x["keyword_role"] == "secondary":
            sec[x["primary_owner_url"]].append(x["keyword"])
    changed = {"/exams/gls": "Implemented 2026-12-14: own meta description",
               "/certificate-check": "Implemented 2026-12-14: own meta description",
               "/partners/fc-marokko": "Implemented 2026-12-14: own meta description",
               "/blog": "Implemented 2026-12-14: '– page N' title suffix on paginated pages",
               "/studienkollegs": "Preserved (phase 11); '– page N' suffix on page 2+",
               "/niveaux/a1": "Preserved; dead '/courses' link fixed", "/niveaux/a2": "Preserved; dead '/courses' link fixed",
               "/niveaux/b1": "Preserved; dead '/courses' link fixed", "/niveaux/b2": "Preserved; dead '/courses' link fixed",
               "/niveaux/c1": "Preserved; dead '/courses' link fixed"}
    rows = []
    for (L, p), b in sorted(BEFORE.items()):
        if L != "fr" or "/studienkollegs/" in p or "?" in p or "/lp/" in p:
            continue
        a = after("fr", p) or {}
        url = "/fr" + ("" if p == "/" else p)
        rows.append([url, "French", prim.get(url, "—"), ", ".join(sec.get(url, [])[:6]), b.get("title"), a.get("title", b.get("title")),
                     " ".join(b.get("h1", [])), " ".join(a.get("h1", [])) if a else " ".join(b.get("h1", [])),
                     a.get("description", b.get("meta_description")),
                     changed.get(p, "Preserved (phases 07–11: already optimised)" if url in prim else "Preserved (no target keyword)")])
    return rows

def lang_mapping(L):
    rows = []
    for p, (prim, sec, action) in DEC.PAGES[L].items():
        b = BEFORE.get((L, p), {})
        a = after(L, p) or {}
        if "/sites/gls-" in p and not a:
            a = {}
        rows.append([f"/{L}" + ("" if p == "/" else p), LANG_NAME[L], prim, ", ".join(sec), b.get("title"),
                     a.get("title") or "(rendered from lang file — see implementation report)",
                     " ".join(b.get("h1", [])), " ".join(a.get("h1", [])) if a else "(see implementation report)",
                     a.get("description", ""), action])
    return rows

MAPS = {"fr": fr_mapping(), "en": lang_mapping("en"), "de": lang_mapping("de"), "ar": lang_mapping("ar")}

# The homepage H1 is split into one <span> per character (animation): read the two H1 lines from the
# lang file instead (HEAD = before, working tree = after).
def home_h1(L, rev):
    import subprocess
    root = os.path.join(BASE, "..", "..", "..")
    src = subprocess.run(["git", "show", f"HEAD:resources/lang/{L}/home.php"], capture_output=True, cwd=root).stdout if rev == "HEAD" \
        else open(os.path.join(root, "resources", "lang", L, "home.php"), "rb").read()
    php = '$a = eval("?>" . stream_get_contents(STDIN)); echo json_encode(trim(($a["hero"]["title"] ?? "") . " " . ($a["hero"]["title2"] ?? "")), JSON_UNESCAPED_UNICODE);'
    res = subprocess.run(["php", "-r", php], input=src, capture_output=True, cwd=root)
    return json.loads(res.stdout.decode("utf-8"))

HOME_H1 = {L: (home_h1(L, "HEAD"), home_h1(L, "WT")) for L in ("fr", "en", "de", "ar")}
for L, rows in MAPS.items():
    for row in rows:
        if row[0] in (f"/{L}", f"/{L}/"):
            row[6], row[7] = HOME_H1[L]

# Centre pages: the local DB holds only 'marrakech', so the other 5 are read from the lang files.
def centre_from_lang(L, slug):
    import subprocess
    php = ("$a = include 'resources/lang/%s/sites/%s.php'; echo json_encode([$a['meta']['title'] ?? null, $a['hero']['title'] ?? null, "
           "$a['meta']['description'] ?? null], JSON_UNESCAPED_UNICODE);" % (L, slug))
    try:
        res = subprocess.run(["php", "-r", php], capture_output=True, text=True, encoding="utf-8", cwd=os.path.join(BASE, "..", "..", ".."))
        return json.loads(res.stdout)
    except Exception:
        return [None, None, None]

for L in ("en", "de", "ar"):
    for row in MAPS[L]:
        m = re.match(rf"/{L}/sites/gls-(\w+)$", row[0])
        if m:
            t, h, d = centre_from_lang(L, m.group(1))
            row[5], row[7], row[8] = t, h, d

# ───────────────────────── competitors ─────────────────────────
COMP_HEAD = ["Competitor domain", "Ranking keyword", "Keyword language", "Ranking URL", "Position", "Search volume", "KD",
             "Intent", "Est. traffic", "Database", "Retrieved", "Opportunity notes"]
COMP = []
for f in ["comp-academieallemande.json", "comp-germarok.json", "comp-bremencenter.json", "comp-centreallemand-hamra.json"]:
    d = load(f)
    for r in d["rows"]:
        COMP.append((d["params"]["target"], r, d["retrieved_at"][:10]))

def kw_lang(k, url=""):
    if re.search(r"[؀-ۿ]", k): return "ar"
    if re.search(r"prüfung|deutsch", k): return "de"
    return "fr"

def comp_note(k):
    if k.startswith("telc"): return "GLS does not offer telc: do not compete."
    if k in ("academie allemand", "academy allemand", "academie", "germarok casablanca", "al hamra"): return "Competitor brand demand: do not target."
    if "goethe" in k: return "Goethe-Institut navigational: do not target."
    if "ösd" in k or "osd" in k: return "ÖSD cluster: GLS already ranks higher (see GLS position) — defend with the ÖSD B1/B2 sections."
    if k == "centre allemand": return "GLS #3 on 2026-12-14 (was #10 on 2026-11-03)."
    if k == "allemand": return "Too broad (KD 62)."
    return "Not relevant to GLS (weather query on an Arabic page)."

def comp_rows(L):
    rows = []
    for dom, r, ret in COMP:
        if kw_lang(r["Keyword"]) == L or (L == "fr" and kw_lang(r["Keyword"]) == "fr"):
            rows.append([dom, r["Keyword"], LANG_NAME[kw_lang(r["Keyword"])], r["Url"], int(r["Position"]), int(r["Search Volume"]),
                         int(float(r["Keyword Difficulty"])), intent_label(r["Intents"]), int(r["Traffic"]), "ma", ret,
                         comp_note(r["Keyword"]) + (f" GLS position: {gls_pos[r['Keyword']][0]}" if r["Keyword"] in gls_pos else "")])
    serp_lang = {"osd": "fr", "تعلم اللغة الالمانية": "ar", "goethe prüfung b2": "de", "مركز تعليم اللغة الالمانية": "ar", "osd exam": "en"}
    vol_of = {}
    for Lx in KW:
        for r in KW[Lx]:
            if r[4] is not None:
                vol_of.setdefault(r[0], r[4])
    for kw, d in SERPS.items():
        if serp_lang[kw] != L and not (L == "en" and kw == "osd"):
            continue
        if d["no_data"]:
            rows.append(["(SERP)", kw, LANG_NAME[serp_lang[kw]], "", None, vol_of.get(kw), None, "", None, "ma", d["retrieved_at"][:10],
                         "Semrush has no SERP snapshot for this keyword in `ma` (no_data, not billed)."])
            continue
        for r in d["rows"]:
            dom = r["Domain"]
            note = "GLS" if "gls-sprachzentrum" in dom else (
                "Official exam body / institute: not a competitor for preparation intent" if dom in ("osd.ma", "osd.at", "www.goethe.de") else
                "Informational learning resource (apps, media)" if serp_lang[kw] == "ar" else "")
            rows.append([dom, kw, LANG_NAME[serp_lang[kw]] + (" (language-neutral exam query)" if kw == "osd" else ""), r["Url"],
                         int(r["Position"]), vol_of.get(kw) or (9900 if kw == "osd" else None), None, "", None, "ma", d["retrieved_at"][:10], note])
    if L == "fr":
        for i, r in enumerate(fr_serp["serps"]["centre allemand"]):
            rows.append([r["Domain"], "centre allemand", "French", r["Url"], i + 1, 590, 44, "commercial", None, "ma", "2026-11-03",
                         "Phase 08 SERP snapshot (reused, not re-queried). GLS was #10 then, #3 on 2026-12-14."])
    return rows

# ───────────────────────── opportunities ─────────────────────────
OPP_HEAD = ["Keyword", "Search volume", "GLS position (2026-12-14)", "Gap", "Recommended page", "Priority", "Business value", "Status"]

def opp_rows(L):
    rows = []
    for r in KW[L]:
        k, vol, pos, target, role, prio, rel = r[0], r[4], r[11], r[15], r[16], r[17], r[18]
        if role == "reject" or prio not in ("Critical", "High", "Medium") or (vol or 0) < 10 and role != "primary":
            continue
        if pos and pos <= 3:
            gap = "Defend top 3"
        elif pos and pos <= 20:
            gap = f"Ranks #{pos}: push to top 3"
        elif pos:
            gap = f"Ranks #{pos}: not visible"
        elif target.startswith("NEW"):
            gap = "No page answers this intent"
        else:
            gap = "Not ranking (top 100)"
        status = "Roadmap (new page)" if target.startswith("NEW") else (
            "Implemented 2026-12-14" if L != "fr" else "Implemented in phases 07–11; monitor")
        rows.append([k, vol, pos, gap, target, prio, rel, status])
    return rows

# ───────────────────────── write the 4 language workbooks ─────────────────────────
os.makedirs(XL, exist_ok=True)
WIDTHS = {"Keyword": 34, "Notes": 70, "SERP competitors (top results)": 48, "Target URL": 34, "Opportunity notes": 60,
          "Current title (live 2026-12-14)": 48, "New / proposed title": 48, "Current H1 (live)": 44, "New / proposed H1": 44,
          "Meta description (after)": 70, "Recommended action / status": 52, "Secondary keywords": 44, "Primary keyword": 32,
          "Ranking URL": 50, "Gap": 32, "Recommended page": 36}
FILE = {"fr": "GLS_Keyword_Research_FR.xlsx", "en": "GLS_Keyword_Research_EN.xlsx", "de": "GLS_Keyword_Research_DE.xlsx", "ar": "GLS_Keyword_Research_AR.xlsx"}
SRC_NOTE = {
    "fr": "French research = phases 01–11 (Semrush `ma`, 2026-10-19 → 2026-11-03), reused without re-querying. GLS positions refreshed 2026-12-14 (resource_organic).",
    "en": "English queries, Semrush database Morocco (`ma`), phrase_these + intent + KD, retrieved 2026-12-14.",
    "de": "German queries, Semrush database Morocco (`ma`), retrieved 2026-12-14; 4 ÖSD keywords reused from phase 08 (2026-11-03).",
    "ar": "Arabic queries (MSA, both hamza spellings) + Latin-script Darija probes, Semrush database Morocco (`ma`), retrieved 2026-12-14.",
}
for L in ("fr", "en", "de", "ar"):
    wb = Workbook()
    rtl = ("Keyword",) if L == "ar" else ()
    note = f"GLS Sprachenzentrum — {LANG_NAME[L]} keyword research. {SRC_NOTE[L]} The exact update date of Semrush's underlying search volumes is not available."
    kw = KW[L]
    sheet(wb, "Master Keywords", MASTER_HEAD, kw, WIDTHS, rtl_cols=rtl, first=True, note=note)
    sheet(wb, "Commercial Keywords", MASTER_HEAD, [r for r in kw if r[14] in COMMERCIAL_CATS and r[16] != "reject"], WIDTHS, rtl_cols=rtl, note=note)
    sheet(wb, "Informational Keywords", MASTER_HEAD, [r for r in kw if r[14] not in COMMERCIAL_CATS and r[16] != "reject"], WIDTHS, rtl_cols=rtl, note=note)
    sheet(wb, "Keyword Mapping", MAP_HEAD, MAPS[L], WIDTHS,
          rtl_cols=("Primary keyword", "Secondary keywords", "Current title (live 2026-12-14)", "New / proposed title", "Current H1 (live)", "New / proposed H1", "Meta description (after)") if L == "ar" else (),
          note="Current = live crawl 2026-12-14 (before this branch). New = local render of branch seo/multilingual-2026-12 (centre pages: lang files).")
    sheet(wb, "Competitors", COMP_HEAD, comp_rows(L), WIDTHS, rtl_cols=("Ranking keyword",) if L == "ar" else (),
          note="Semrush `ma`, resource_organic (4 competitor domains) and phrase_organic (SERP top 10), 2026-12-14.")
    sheet(wb, "Keyword Opportunities", OPP_HEAD, opp_rows(L), WIDTHS, rtl_cols=("Keyword",) if L == "ar" else ())
    readme(wb, [
        f"GLS_Keyword_Research_{L.upper()} — {LANG_NAME[L]} ({TODAY})",
        SRC_NOTE[L],
        "Country/database: Morocco (`ma`) only. No volume from another country database is mixed into these sheets.",
        "Data status: MEASURED = returned by Semrush; VERIFIED_ZERO = Semrush returned 0; NO_DATA = Semrush returned nothing (not billed). KD 0 = not computed (Semrush computes KD only above ≈300 searches/month in `ma`), not 'easy'.",
        "Intent: 'Semrush' = Semrush's own label; 'analysis (wording)' = classification from the query wording.",
        "Priority: Critical / High / Medium / Low; '—' = rejected. Business relevance: High = course or registration intent GLS serves; Medium = study/exam research that leads to a course; Low = generic; None = rejected.",
        "Role: primary (one per page), secondary, supporting, relevance-only (no measurable volume, kept for wording), reject.",
        "Semrush report retrieved at the dates in column 'Retrieved'. The exact update date of the underlying search-volume data was not available.",
        "Raw files: docs/seo/multilingual-research-2026-12/raw/. Generator: tools/build.py (no network, no Semrush call).",
    ])
    if L == "ar":
        for ws in wb.worksheets[:3]:
            pass
    wb.save(os.path.join(XL, FILE[L]))
    print("wrote", FILE[L], {ws.title: ws.max_row for ws in wb.worksheets})

# ───────────────────────── inventory workbook ─────────────────────────
FR_PRIM = {}
for x in csv.DictReader(open(os.path.join(FR_DIR, "08-keyword-page-mapping.csv"), encoding="utf-8-sig"), delimiter=";"):
    if x["keyword_role"] == "primary":
        FR_PRIM[x["primary_owner_url"]] = x["keyword"]
DEFAULT_DESC = {L: v for L, v in {
    "fr": "Centre de langue allemande au Maroc : cours intensifs A1–C1",
    "en": "German language center in Morocco: intensive A1–C1",
    "de": "Deutschschule und Sprachzentrum in Marokko",
    "ar": "مركز تعليم اللغة الألمانية في المغرب: دورات مكثفة"}.items()}

def page_type(p):
    if p == "/": return "homepage"
    for pre, t in [("/sites/", "centre (location)"), ("/niveaux/", "level"), ("/exams/", "exam"), ("/studienkollegs/", "Studienkolleg detail"),
                   ("/studienkollegs", "Studienkolleg directory"), ("/blog/", "blog article"), ("/blog", "blog index"), ("/lp/", "ad landing page"),
                   ("/intensive-courses", "course"), ("/online-courses", "course"), ("/pricing", "pricing"), ("/discover-your-level", "level test"),
                   ("/gls-inscription", "registration"), ("/contact", "contact"), ("/about", "brand"), ("/faq", "FAQ"),
                   ("/student-stories", "testimonials"), ("/terms", "legal"), ("/privacy", "legal"), ("/partners", "partner"),
                   ("/certificate-check", "utility"), ("/demande-attestation", "utility"), ("/feedback", "utility"), ("/traductions", "utility")]:
        if p.startswith(pre):
            return t
    return "other"

INV_HEAD = ["URL", "HTTP status", "Redirect", "Language", "In sitemap", "Page type", "Title", "Title length", "Meta description",
            "Meta source", "H1", "H1 count", "H2 (first 8)", "Canonical", "Canonical self", "Hreflang codes", "Robots", "Indexability",
            "html lang / dir", "Word count (incl. menu)", "Internal links out", "Schema types", "Images / missing alt / empty alt",
            "Existing target keyword (before)", "SEO issues found (live)", "Optimisation status (before)", "Change on 2026-12-14"]
inv = []
title_count = collections.Counter((path_of(r["url"])[0], r.get("title")) for r in CRAWL if r.get("title"))
for r in CRAWL:
    L, p = path_of(r["url"])
    issues = []
    desc = r.get("meta_description") or ""
    meta_src = "default (config/seo.php)" if L and desc.startswith(DEFAULT_DESC[L]) else ("own" if desc else "none")
    if r.get("status") == 200 and L:
        if meta_src.startswith("default"): issues.append("default meta description")
        if title_count[(L, r.get("title"))] > 1 and "?page" not in r["url"]: issues.append("duplicate title")
        if L in ("de", "ar") and p.startswith("/studienkollegs") and "Germany" in (r.get("title") or ""): issues.append("English title on a non-English page")
        if L in ("de", "ar") and p.startswith("/blog/"): issues.append("untranslated (French text) with hreflang " + L)
        if p.startswith("/niveaux/"): issues.append("links to /courses (404)")
        if p.startswith("/niveaux/") and L != "fr": issues.append("H1 repeats itself (title_main + title_secondary)")
        if "?page=1" in r["url"]: issues.append("?page=1 canonical to itself")
        if L != "fr" and p in ("/", "/sites/gls-casablanca", "/sites/gls-rabat", "/sites/gls-marrakech", "/sites/gls-kenitra", "/sites/gls-sale", "/sites/gls-agadir"):
            issues.append("French Google reviews quoted (genuine, mixed-language block)")
        if L != "fr" and p.startswith("/sites/gls-") and "Center" in (r.get("title") or "") + (r.get("title") or "").replace("Zentrum", "Center"):
            issues.append("generic title (no course keyword)")
    if r.get("status") == 404: issues.append("404")
    rob = (r.get("robots") or "")
    idx = "noindex" if "noindex" in rob else ("indexable" if r.get("status") == 200 and not r.get("redirects") else "n/a")
    url_key = f"/{L}" + ("" if p == "/" else p) if L else ""
    if L == "fr":
        before = FR_PRIM.get(url_key, "—")
        status = "optimised (phases 07–11)" if url_key in FR_PRIM else "not targeted"
    elif L:
        before = "— (no EN/DE/AR keyword research before 2026-12)"
        status = "titles only (2026-10 seo_trans), default meta" if meta_src.startswith("default") else "partly optimised"
        if L == "de" and p == "/exams/osd": before = "ösd prüfung (phase 08 note)"
    else:
        before, status = "", ""
    change = ""
    if L and r.get("status") == 200 and not r.get("redirects"):
        a = after(L, p)
        b_t, b_h = r.get("title"), " ".join(r.get("h1", []))
        if a:
            parts = []
            if a.get("title") != b_t: parts.append("title")
            if a.get("description") != desc and a.get("description"): parts.append("meta")
            if " ".join(a.get("h1", [])).replace(" ", "") != b_h.replace(" ", ""): parts.append("H1")
            change = ", ".join(parts)
        elif L != "fr" and p.startswith("/sites/gls-"):
            change = "title, meta, H1 (lang file)"
        if p.startswith("/niveaux/"): change = (change + ", " if change else "") + "dead link fixed"
        if p.startswith("/blog/") and L in ("de", "ar"): change = "noindex,follow + removed from hreflang set and sitemap"
        if p.startswith("/blog/") and L in ("fr", "en"): change = "hreflang limited to fr/en"
        if "?page=1" in r["url"]: change = "canonical → list without ?page=1"
        if L in ("en", "de", "ar") and p == "/exams/osd" or (L == "en" and p == "/studienkollegs") or (L in ("de", "ar") and p == "/studienkollegs"):
            change += ", new content sections"
    inv.append([r["url"], r.get("status"), (" → ".join(str(x) for x in r.get("redirects", [])) + " → " + r.get("final_url", "")) if r.get("redirects") else "",
                LANG_NAME.get(L, "—"), "yes" if r.get("in_sitemap") else "no", page_type(p) if L else "—", r.get("title"),
                len(r.get("title") or "") or None, desc, meta_src, " | ".join(r.get("h1", [])), len(r.get("h1", [])) if r.get("status") == 200 else None,
                " | ".join(r.get("h2", [])[:8]), r.get("canonical"), "yes" if r.get("canonical") == r["url"].split("?")[0] or (r.get("canonical") == r["url"]) else "no",
                ", ".join(r.get("hreflang", {}).keys()), rob or "(none → index,follow)", idx, f'{r.get("html_lang")} / {r.get("html_dir")}',
                r.get("word_count"), r.get("internal_links_out"), ", ".join(r.get("schema_types", [])),
                f'{r.get("img_count")}/{r.get("img_missing_alt")}/{r.get("img_empty_alt")}' if r.get("img_count") is not None else "",
                before, "; ".join(issues), status, change])
inv.sort(key=lambda x: (x[3], x[0]))
wb = Workbook()
sheet(wb, "Inventory", INV_HEAD, inv, {"URL": 60, "Title": 50, "Meta description": 60, "H1": 44, "H2 (first 8)": 60, "Canonical": 50,
      "SEO issues found (live)": 60, "Change on 2026-12-14": 40, "Existing target keyword (before)": 34}, first=True,
      note=f"Live crawl of {SITE} on {TODAY} (before branch seo/multilingual-2026-12). {len(inv)} URLs: sitemap (204) + known routes + internal links.")
# language matrix
paths = sorted({p for (L, p) in BEFORE if "/studienkollegs/" not in p and "?" not in p})
mat = []
for p in paths:
    row = [p, page_type(p)]
    for L in ("fr", "en", "de", "ar"):
        b = BEFORE.get((L, p))
        row.append(b.get("title") if b else "MISSING")
    lang_ok = "FR text on DE/AR (untranslated post)" if p.startswith("/blog/") else "own language"
    row.append(lang_ok)
    mat.append(row)
mat.append(["/studienkollegs/{21 slugs}", "Studienkolleg detail", "21 pages", "21 pages", "21 pages", "21 pages", "DB meta_title (English) where set"])
sheet(wb, "Language matrix", ["Path", "Page type", "FR title", "EN title", "DE title", "AR title", "Language check"], mat,
      {"FR title": 46, "EN title": 46, "DE title": 46, "AR title": 46, "Path": 40}, rtl_cols=("AR title",))
# counts
cnt = []
for L in ("fr", "en", "de", "ar"):
    rs = [r for r in inv if r[3] == LANG_NAME[L]]
    cnt.append([LANG_NAME[L], len(rs), sum(1 for r in rs if r[1] == 200 and not r[2]), sum(1 for r in rs if r[17] == "indexable"),
                sum(1 for r in rs if r[17] == "noindex"), sum(1 for r in rs if r[4] == "yes"), sum(1 for r in rs if r[2]),
                sum(1 for r in rs if r[9].startswith("default"))])
sheet(wb, "Counts per language", ["Language", "URLs crawled", "200 (no redirect)", "Indexable", "noindex", "In sitemap", "Redirects", "Default meta description"], cnt)
wb.save(os.path.join(BASE, "01-complete-page-inventory.xlsx"))
print("wrote inventory", len(inv))

# ───────────────────────── master workbook ─────────────────────────
wb = Workbook()
summ = []
for L in ("fr", "en", "de", "ar"):
    k = KW[L]
    measured = [r for r in k if (r[4] or 0) > 0 and r[16] != "reject"]
    summ.append([LANG_NAME[L], FILE[L], len(k), len(measured), sum(1 for r in k if "NO_DATA" in str(r[19])),
                 sum(1 for r in k if r[16] == "reject"), sum(r[4] or 0 for r in measured),
                 sum(1 for r in k if r[11] and r[16] != "reject"), cnt[("fr", "en", "de", "ar").index(L)][3]])
sheet(wb, "Summary", ["Language", "Workbook", "Keywords researched", "Valuable keywords (volume > 0, not rejected)", "No data in `ma`",
                      "Rejected", "Sum of monthly volume (valuable, `ma`)", "Keywords where GLS ranks (top 100)", "Indexable pages"], summ, first=True,
      note="Volumes are Semrush Morocco (`ma`) per language and are not comparable to other databases. Do not add them across languages as 'total market'.")
top = []
order = {"Critical": 0, "High": 1, "Medium": 2, "Low": 3}
for L in ("fr", "en", "de", "ar"):
    cand = [r for r in KW[L] if r[16] != "reject" and r[17] in order and (r[4] or 0) > 0 and r[1] == LANG_NAME[L]]
    cand.sort(key=lambda r: (order[r[17]], -(r[4] or 0)))
    for i, r in enumerate(cand[:20], 1):
        top.append([LANG_NAME[L], i, r[0], r[4], r[5], r[7], r[11], r[15], r[17], r[22]])
sheet(wb, "Top 20 per language", ["Language", "Rank", "Keyword", "Volume (ma)", "KD", "Intent", "GLS position", "Target page", "Priority", "Notes"], top,
      {"Keyword": 34, "Notes": 70, "Target page": 40}, rtl_cols=("Keyword",))
imp = []
for L in ("en", "de", "ar"):
    for row in MAPS[L]:
        if row[9].startswith("Implemented"):
            imp.append([row[0], LANG_NAME[L], row[4], row[5], row[6], row[7], row[2], row[3], row[9]])
for row in MAPS["fr"]:
    if row[9].startswith("Implemented") or "fixed" in row[9]:
        imp.append([row[0], "French", row[4], row[5], row[6], row[7], row[2], row[3], row[9]])
sheet(wb, "Implementation log", ["URL", "Language", "Previous title", "New title", "Previous H1", "New H1", "Target keyword", "Secondary", "Change"], imp,
      {"Previous title": 44, "New title": 44, "Previous H1": 40, "New H1": 40, "Change": 50}, rtl_cols=())
usage = [json.loads(l) for l in open(os.path.join(BASE, "..", "..", "..", "storage", "app", "seo", "semrush-usage.jsonl"), encoding="utf-8")
         if l.startswith('{"at":"2026-12-14')]
sheet(wb, "Semrush usage", ["Time (UTC)", "Report", "Database", "Request", "Rows", "Units", "no_data"],
      [[u["at"], u["report"], u["database"], (u["phrase"] or "(domain)")[:80], u["rows"], u["units"], u["no_data"]] for u in usage], {"Request": 60})
tech = [
    ["Blog post served in DE/AR with French text, listed in hreflang + sitemap", "fr/en/de/ar", "Fixed: noindex,follow on DE/AR, hreflang + sitemap limited to existing translations", "High"],
    ["29–33 EN/DE/AR pages used one default meta description each", "en/de/ar", "Fixed for every commercial page; legal/utility pages keep the default", "High"],
    ["Studienkolleg index: English title/H1 on /de and /ar", "de/ar", "Fixed: German and Arabic lang files", "High"],
    ["Level pages EN/DE/AR: H1 repeated itself", "en/de/ar", "Fixed: one keyword H1", "Medium"],
    ["Level pages link to /courses (404), 20 URLs", "all", "Fixed: link to the localized intensive-courses page", "Medium"],
    ["/de and /ar registration page used the default (homepage-like) title", "de/ar", "Fixed: own title + meta", "Medium"],
    ["?page=1 canonical pointed to itself; paginated lists shared titles", "all", "Fixed: ?page=1 → list URL; '– page N' title suffix", "Low"],
    ["http:// → 404 instead of 301 to https://", "server", "Not code: Cloudflare 'Always Use HTTPS' or nginx 301 (open since 2026-11-03)", "High"],
    ["Root / redirect follows the session locale (Vary: Accept-Language)", "server", "Expected behaviour; first visit → /fr. No change", "Info"],
    ["French Google reviews quoted on EN/DE/AR pages", "en/de/ar", "Genuine reviews: keep; optional lang=\"fr\" on the review block", "Low"],
    ["Studienkolleg detail pages: English DB meta_title in every language", "all", "CMS data: fill per-language meta or clear meta_title (open)", "Medium"],
    ["Legal/utility pages (terms, privacy, feedback, attestation) share the default description", "all", "Low value; leave or write later", "Low"],
]
sheet(wb, "Technical issues", ["Issue", "Languages", "Status", "Severity"], tech, {"Issue": 70, "Status": 70})
wb.save(os.path.join(XL, "GLS_4_Languages_SEO_Master.xlsx"))
print("wrote master")
json.dump({"summary": summ, "counts": cnt, "top": top}, open(os.path.join(HERE, "_build_summary.json"), "w", encoding="utf-8"), ensure_ascii=False, indent=1)
