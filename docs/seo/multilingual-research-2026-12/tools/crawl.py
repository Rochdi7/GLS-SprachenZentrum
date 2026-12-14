"""Crawl GLS live site: sitemap URLs + known non-sitemap routes + discovered internal links.
Saves raw HTML and a JSON record per URL. Usage: python crawl.py <outdir>"""
import json, re, sys, time, hashlib, os
from urllib.parse import urljoin, urlparse
import requests
from bs4 import BeautifulSoup

OUT = sys.argv[1]
os.makedirs(os.path.join(OUT, "html"), exist_ok=True)
BASE = "https://gls-sprachzentrum.ma"
UA = {"User-Agent": "Mozilla/5.0 (compatible; site-audit/1.0)"}
LOCALES = ["fr", "en", "de", "ar"]

seeds = [l.strip() for l in open(os.path.join(OUT, "sitemap_urls.txt"), encoding="utf-8") if l.strip()]
sitemap_set = set(seeds)
extra_paths = ["/gls-inscription", "/lp/meta", "/lp/google", "/lp/tiktok", "/discover-your-level/quiz",
               "/demande-attestation", "/feedback", "/traductions/suivi", "/online-registration",
               "/sites/online", "/sites/gls-online", "/blog?page=2"]
for loc in LOCALES:
    for p in extra_paths:
        seeds.append(f"{BASE}/{loc}{p}")
seeds += [BASE + "/", "http://gls-sprachzentrum.ma/fr", "https://www.gls-sprachzentrum.ma/fr"]

STOP = {
    "fr": set("le la les des une est pour avec vous votre nous dans sur cours allemand allemande et du au aux en".split()),
    "en": set("the and for with you your our in on is are to of german course courses learn".split()),
    "de": set("der die das und für mit sie ihr wir ist sind zu von deutsch kurs kurse lernen ein eine".split()),
}

def lang_profile(text):
    words = re.findall(r"[a-zA-Zàâçéèêëîïôûùüÿœäöß']+", text.lower())
    arabic = len(re.findall(r"[؀-ۿ]", text))
    latin = sum(len(w) for w in words)
    counts = {k: sum(1 for w in words if w in v) for k, v in STOP.items()}
    total = sum(counts.values()) or 1
    prof = {k: round(v / total, 2) for k, v in counts.items()}
    prof["ar_char_share"] = round(arabic / ((arabic + latin) or 1), 2)
    return prof

def parse(url, r):
    rec = {"url": url, "status": r.status_code, "final_url": r.url,
           "redirects": [h.status_code for h in r.history], "in_sitemap": url in sitemap_set}
    if "text/html" not in r.headers.get("content-type", ""):
        return rec, []
    s = BeautifulSoup(r.text, "html.parser")
    html = s.find("html")
    rec["html_lang"] = html.get("lang") if html else None
    rec["html_dir"] = html.get("dir") if html else None
    rec["title"] = s.title.get_text(strip=True) if s.title else None
    md = s.find("meta", attrs={"name": "description"})
    rec["meta_description"] = md.get("content") if md else None
    rb = s.find("meta", attrs={"name": "robots"})
    rec["robots"] = rb.get("content") if rb else None
    rec["x_robots"] = r.headers.get("x-robots-tag")
    can = s.find("link", rel="canonical")
    rec["canonical"] = can.get("href") if can else None
    rec["hreflang"] = {l.get("hreflang"): l.get("href") for l in s.find_all("link", rel="alternate") if l.get("hreflang")}
    rec["h1"] = [re.sub(r"\s+", " ", h.get_text(" ", strip=True)) for h in s.find_all("h1")]
    rec["h1_hidden_parent"] = [bool(h.find_parent(class_=re.compile(r"\bhide\b|d-none"))) for h in s.find_all("h1")]
    rec["h2"] = [re.sub(r"\s+", " ", h.get_text(" ", strip=True)) for h in s.find_all("h2")][:40]
    rec["h3"] = [re.sub(r"\s+", " ", h.get_text(" ", strip=True)) for h in s.find_all("h3")][:60]
    schema_types = []
    for sc in s.find_all("script", type="application/ld+json"):
        try:
            data = json.loads(sc.string or "")
        except Exception:
            schema_types.append("INVALID_JSON"); continue
        def walk(d):
            if isinstance(d, dict):
                t = d.get("@type")
                if t: schema_types.extend(t if isinstance(t, list) else [t])
                for v in d.values(): walk(v)
            elif isinstance(d, list):
                for v in d: walk(v)
        walk(data)
    rec["schema_types"] = sorted(set(schema_types))
    imgs = s.find_all("img")
    rec["img_count"] = len(imgs)
    rec["img_missing_alt"] = sum(1 for i in imgs if i.get("alt") is None)
    rec["img_empty_alt"] = sum(1 for i in imgs if i.get("alt") is not None and not i.get("alt").strip())
    links = []
    for a in s.find_all("a", href=True):
        h = urljoin(r.url, a["href"].strip())
        p = urlparse(h)
        if p.netloc in ("gls-sprachzentrum.ma", "www.gls-sprachzentrum.ma") and p.scheme in ("http", "https"):
            links.append(h.split("#")[0])
    rec["internal_links_out"] = len(set(links))
    # visible main text
    for t in s(["script", "style", "noscript", "svg", "header", "footer", "nav"]):
        t.decompose()
    text = re.sub(r"\s+", " ", s.get_text(" ", strip=True))
    rec["word_count"] = len(re.findall(r"\w+", text))
    rec["lang_profile"] = lang_profile(text)
    rec["text_sample"] = text[:600]
    return rec, sorted(set(links))

seen, queue, records = set(), list(dict.fromkeys(seeds)), []
link_graph = {}
sess = requests.Session()
while queue:
    url = queue.pop(0)
    if url in seen: continue
    seen.add(url)
    try:
        r = sess.get(url, headers=UA, timeout=30, allow_redirects=True)
    except Exception as e:
        records.append({"url": url, "status": "ERR", "error": str(e)}); continue
    rec, links = parse(url, r)
    if rec.get("status") == 200 and "text/html" in r.headers.get("content-type", ""):
        fn = hashlib.md5(url.encode()).hexdigest()[:12] + ".html"
        open(os.path.join(OUT, "html", fn), "w", encoding="utf-8").write(r.text)
        rec["html_file"] = fn
    records.append(rec)
    link_graph[url] = links
    for l in links:
        p = urlparse(l)
        path = p.path
        if any(path.startswith(x) for x in ("/admin", "/backoffice", "/api", "/storage", "/build", "/assets", "/login", "/register", "/password", "/certificates/")):
            continue
        if re.search(r"\.(pdf|jpg|jpeg|png|webp|avif|svg|zip|xml|mp4)$", path, re.I):
            continue
        norm = l.replace("www.gls-sprachzentrum.ma", "gls-sprachzentrum.ma").replace("http://", "https://")
        if p.query and "page=" not in p.query:
            continue
        if norm not in seen and norm not in queue and len(seen) + len(queue) < 900:
            queue.append(norm)
    time.sleep(0.25)
    if len(seen) % 50 == 0:
        print(len(seen), "done,", len(queue), "queued", flush=True)

json.dump(records, open(os.path.join(OUT, "crawl.json"), "w", encoding="utf-8"), ensure_ascii=False, indent=1)
json.dump(link_graph, open(os.path.join(OUT, "links.json"), "w", encoding="utf-8"), ensure_ascii=False)
print("TOTAL", len(records))
