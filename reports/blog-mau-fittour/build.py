"""Dựng trang bài viết Rooty Trip theo bố cục blog fittour.vn (bản mẫu chạy trên máy).

Chạy:  python build.py
→ lấy mọi bài tiếng Việt qua WordPress REST của rootytrip.com, ghi bai/<slug>.html,
  index.html (danh sách blog, tìm + lọc chuyên mục) và tac-gia-lam-thanh-nguyen.html (trang tác giả kiểu fittour.vn/tran-quoc-thinh).

Bố cục (theo fittour.vn/thap-vang-moc-nha): ảnh hero toàn khung (breadcrumb · H1 · sapo · tác giả · ngày · phút đọc)
→ hàng thẻ thông tin nhanh → 3 cột: mục lục dính | nội dung | thông số + hộp tour + bài liên quan
→ câu hỏi thường gặp → nguồn → thẻ tác giả.
Phần riêng từng bài nằm ở BAI[slug]; mọi dữ kiện trong đó phải lấy từ chính bài hoặc trang sản phẩm (ghi nguồn ở NGUON).
"""
import html
import json
import re
import sys
import urllib.request
from pathlib import Path

SITE = "https://rootytrip.com"
LOGO = SITE + "/wp-content/uploads/2026/03/logo-cong-ty-rooty-trip-phu-quoc-trang.png"
TAC_GIA = {"Lâm Thành Nguyên": {"url": SITE + "/huong-dan-vien-lam-thanh-nguyen/", "vai": "Hướng dẫn viên Rooty Trip",
                                 "nhan": "10 NĂM DẪN TOUR PHÚ QUỐC",
                                 "gioi_thieu": "Hướng dẫn viên bản địa của Rooty Trip, 10 năm dẫn tour Nam đảo, tour 4 đảo và cáp treo Hòn Thơm."}}

BAI = {
    "kinh-nghiem-di-tour-4-dao-phu-quoc": {
        "sapo": "Đi cano qua Hòn Mây Rút, Hòn Móng Tay, Hòn Gầm Ghì và kết hợp cáp treo Hòn Thơm trong một ngày — lịch trình, mùa đẹp và ghi nhận thực tế của Rooty Trip.",
        "nhanh": [("📍", "Khu vực", "Quần đảo An Thới, Nam đảo"), ("🕗", "Giờ tour Rooty", "8:00 – 18:00"),
                  ("☀️", "Mùa đẹp", "Tháng 11 – tháng 4"), ("🚤", "Cano ra đảo đầu", "Khoảng 20 phút")],
        "thong_so_ten": "Thông số tour 4 đảo",
        "thong_so": [("Điểm đến", "Hòn Mây Rút, Hòn Móng Tay, Hòn Gầm Ghì (Dăm Ngang)."),
                     ("Kết hợp", "Cáp treo Hòn Thơm, công viên nước Aquatopia."),
                     ("Phương tiện", "Cano — khoảng 20 phút ra đảo đầu tiên, tàu gỗ hơn 1 tiếng."),
                     ("Thời gian", "Rooty Trip đón 8:00, kết thúc khoảng 18:00."),
                     ("Mùa đẹp", "Mùa khô, tháng 11 đến tháng 4 năm sau."),
                     ("Hoạt động", "Tắm biển, lặn ngắm san hô, chụp ảnh trên đảo.")],
        "tour": {"ten": "Tour 4 đảo Phú Quốc và cáp treo Hòn Thơm 1 ngày", "gia": "1.450.000đ/người",
                 "url": SITE + "/san-pham/tour-cano-4-dao-cap-treo-1-ngay/",
                 "mo_ta": "Cano đi đảo phía Nam, công viên san hô, cáp treo Hòn Thơm và buffet trưa.",
                 "y": ["Vé cáp treo Hòn Thơm", "Đưa đón, ăn trưa, lặn ngắm san hô", "Huỷ miễn phí vì thời tiết"]},
        "lien_quan": [("35 địa điểm du lịch Phú Quốc nổi bật", SITE + "/dia-diem-du-lich-phu-quoc/"),
                      ("Cẩm nang du lịch Nam đảo Phú Quốc", SITE + "/kinh-nghiem-di-nam-dao-phu-quoc/"),
                      ("Các bãi biển đẹp Phú Quốc", SITE + "/bien-phu-quoc/")],
        "hoi": [("Tour 4 đảo Phú Quốc gồm những đảo nào?",
                 "Tour 4 đảo Phú Quốc đi Hòn Mây Rút, Hòn Thơm, Hòn Móng Tay và Hòn Gầm Ghì (Dăm Ngang) ở quần đảo An Thới phía Nam đảo, đi trong ngày bằng cano."),
                ("Đi tour 4 đảo Phú Quốc tháng nào đẹp nhất?",
                 "Mùa khô từ tháng 11 đến tháng 4 năm sau là thời điểm đẹp nhất: trời nắng, biển êm. Tháng 8–9 là cao điểm mưa, sóng lớn ở bờ Tây."),
                ("Tour 4 đảo của Rooty Trip bắt đầu và kết thúc lúc mấy giờ?",
                 "Tour 4 đảo của Rooty Trip đón khách lúc 8:00 sáng và kết thúc khoảng 18:00 cùng ngày."),
                ("Đi cano ra đảo mất bao lâu?",
                 "Cano chạy khoảng 20 phút từ cảng ra đảo đầu tiên, nhanh hơn tàu gỗ (hơn 1 tiếng), nên có thêm thời gian tắm biển và lặn ngắm san hô.")],
        "nguon": ["Trang sản phẩm Rooty Trip — giá tour 4 đảo và cáp treo Hòn Thơm, tháng 11/2026.",
                  "Ảnh thực tế đội Rooty Trip chụp tại Hòn Mây Rút Ngoài ngày 23/10/2026."],
    },
}


def lay(url):
    return urllib.request.urlopen(urllib.request.Request(url, headers={"User-Agent": "Mozilla/5.0"}), timeout=60).read().decode("utf-8", "replace")


def slugify(s):
    s = html.unescape(re.sub(r"<[^>]+>", "", s)).lower().replace("đ", "d")
    import unicodedata
    s = unicodedata.normalize("NFD", s)
    s = "".join(c for c in s if unicodedata.category(c) != "Mn")
    return re.sub(r"[^a-z0-9]+", "-", s).strip("-")


def lam_sach(c):
    """Bỏ mục lục Easy TOC (đã có mục lục riêng), gắn id cho H2, gom về một mảng H2 cho mục lục."""
    c = re.sub(r'<div id="ez-toc-container".*?</nav>\s*</div>', "", c, flags=re.S)
    c = re.sub(r'<span class="ez-toc-section[^"]*"[^>]*></span>', "", c)
    muc = []

    def h2(m):
        t = html.unescape(re.sub(r"<[^>]+>", "", m.group(2))).strip()
        i = slugify(t)
        muc.append((i, t))
        return f'<h2 id="{i}"{m.group(1)}>{m.group(2)}</h2>'
    c = re.sub(r"<h2([^>]*)>(.*?)</h2>", h2, c, flags=re.S)
    return c, muc


def tat(s, n=220):
    s = re.sub(r"\s+", " ", html.unescape(re.sub(r"<[^>]+>", " ", s or ""))).replace("[…]", "").strip()
    if len(s) <= n:
        return s
    cut = s[:n]
    return (cut[:cut.rfind(". ") + 1] if ". " in cut[60:] else cut.rsplit(" ", 1)[0] + "…").strip()


def tour_trong_bai(c):
    """Hộp tour đầu tiên có sẵn trong bài (productBox) → thẻ tour cột phải. Không có thì bỏ thẻ."""
    i = c.find('class="productBox"')
    if i < 0:
        return None
    k = c[i:i + 3000]
    m = re.search(r'productBox_content_title[^>]*>(.*?)</', k, re.S)
    if not m:
        return None
    gia = re.search(r'productBox_content_info_price[^>]*>(.*?)</', k, re.S)
    url = re.search(r'href="([^"]+)"', k)
    return {"ten": tat(m.group(1)), "gia": tat(gia.group(1)) if gia else "", "url": url.group(1) if url else SITE, "mo_ta": "", "y": []}


def lay_het():
    """Mọi bài tiếng Việt (WPML: mặc định là VI) kèm tác giả, ảnh, chuyên mục."""
    out, trang = [], 1
    while True:
        r = urllib.request.urlopen(urllib.request.Request(f"{SITE}/wp-json/wp/v2/posts?per_page=50&page={trang}&_embed=1",
                                                          headers={"User-Agent": "Mozilla/5.0"}), timeout=120)
        out += json.loads(r.read().decode("utf-8"))
        if trang >= int(r.headers.get("X-WP-TotalPages", 1)):
            return out
        trang += 1


def thong_tin(p):
    em = p.get("_embedded") or {}
    return {"slug": p["slug"], "tieu_de": html.unescape(p["title"]["rendered"]),
            "tg": (em.get("author") or [{}])[0].get("name", "Rooty Trip"),
            "anh": (em.get("wp:featuredmedia") or [{}])[0].get("source_url", ""),
            "cm": ([t["name"] for g in em.get("wp:term", []) for t in g if t.get("taxonomy") == "category"] or ["Blog"])[0],
            "ngay": "/".join(reversed(p["modified"][:10].split("-"))), "sapo": tat(p["excerpt"]["rendered"]), "link": p["link"]}


def link_tg(tg, tang=""):
    return tang + "huong-dan-vien-lam-thanh-nguyen/" if tg == "Lâm Thành Nguyên" else TAC_GIA.get(tg, {}).get("url", SITE)


def dung_bai(p, tt, cung_cm):
    b = BAI.get(tt["slug"], {})
    e = lambda s: html.escape(s, quote=True)
    noi_dung, muc = lam_sach(p["content"]["rendered"])
    tu = len(re.sub(r"<[^>]+>", " ", noi_dung).split())
    phut = max(1, round(tu / 220))
    tac = TAC_GIA.get(tt["tg"], {"url": SITE, "vai": "Tác giả Rooty Trip", "nhan": "TÁC GIẢ ROOTY TRIP",
                                 "gioi_thieu": "Bài viết của đội Rooty Trip Phú Quốc."})
    nhanh = "".join(f'<div class="qi"><span class="qi-ic">{ic}</span><div><small>{e(k)}</small><b>{e(v)}</b></div></div>'
                    for ic, k, v in b.get("nhanh", []))
    muc_luc = "".join(f'<li><a href="#{i}">{e(t)}</a></li>' for i, t in muc + ([("cau-hoi", "Câu hỏi thường gặp")] if b.get("hoi") else []))
    thong_so = "".join(f"<li><b>{e(k)}:</b> {e(v)}</li>" for k, v in b.get("thong_so", []))
    t = b.get("tour") or tour_trong_bai(noi_dung)
    tour = (f'<div class="card tour"><small class="eyebrow">Tour Rooty Trip</small><h4>{e(t["ten"])}</h4>'
            + (f'<p>{e(t["mo_ta"])}</p>' if t["mo_ta"] else "")
            + "".join(f"<div class=ok>✓ {e(x)}</div>" for x in t["y"])
            + (f'<div class="gia">{e(t["gia"])}</div>' if t["gia"] else "")
            + f'<a class="btn" href="{t["url"]}">Xem lịch trình chi tiết</a></div>') if t else ""
    lq = b.get("lien_quan") or [(x["tieu_de"], x["slug"] + ".html") for x in cung_cm[:4]]
    lq = "".join(f'<a href="{u}">{e(x)}</a>' for x, u in lq)
    hoi = "".join(f'<details{" open" if n == 0 else ""}><summary><span>{n + 1}</span>{e(q)}</summary><p>{e(a)}</p></details>'
                  for n, (q, a) in enumerate(b.get("hoi", [])))
    nguon = "".join(f"<li>{e(x)}</li>" for x in b.get("nguon") or [f"Bài gốc trên rootytrip.com, cập nhật {tt['ngay']}."])
    out = TEMPLATE
    for k, v in {"TITLE": e(tt["tieu_de"]), "ANH": tt["anh"], "LOGO": LOGO, "CM": e(tt["cm"]), "H1": e(tt["tieu_de"]),
                 "SAPO": e(b.get("sapo") or tt["sapo"]), "TG": e(tt["tg"]), "TGURL": link_tg(tt["tg"], "../"), "NGAY": tt["ngay"],
                 "PHUT": str(phut), "NHANH": nhanh, "MUC": muc_luc, "NOIDUNG": noi_dung,
                 "TSTEN": e(b.get("thong_so_ten", "Thông tin nhanh")), "THONGSO": thong_so, "TOUR": tour, "LQ": lq, "HOI": hoi,
                 "NGUON": nguon, "GOC": tt["link"], "TGNHAN": e(tac["nhan"]), "TGVAI": e(tac["vai"]), "TGGT": e(tac["gioi_thieu"])}.items():
        out = out.replace("{{" + k + "}}", v)
    for cond, tag in ((b.get("hoi"), "HOI"), (nhanh, "QK"), (thong_so, "TS")):
        if not cond:
            out = re.sub(rf"<!--{tag}-->.*?<!--/{tag}-->", "", out, flags=re.S)
    return out


def the_bai(x, tang=""):
    e = lambda s: html.escape(s, quote=True)
    return (f'<a class="pc" href="{tang}bai/{x["slug"]}.html" data-cm="{e(x["cm"])}" data-q="{e((x["tieu_de"] + " " + x["sapo"]).lower())}">'
            f'<div class="pi" style="background-image:url(&quot;{x["anh"]}&quot;)"><span>{e(x["cm"])}</span></div>'
            f'<div class="pb"><h3>{e(x["tieu_de"])}</h3><p>{e(x["sapo"])}</p><small>{e(x["tg"])} · {x["ngay"]}</small></div></a>')


def dung_het():
    goc = Path(__file__).parent
    (goc / "bai").mkdir(exist_ok=True)
    ds = lay_het()
    tts = [thong_tin(p) for p in ds]
    for p, tt in zip(ds, tts):
        cung = [x for x in tts if x["cm"] == tt["cm"] and x["slug"] != tt["slug"]]
        (goc / "bai" / f"{tt['slug']}.html").write_text(dung_bai(p, tt, cung), encoding="utf-8")
    e = lambda s: html.escape(s, quote=True)
    cms = sorted({x["cm"] for x in tts}, key=lambda c: -sum(1 for x in tts if x["cm"] == c))
    nut = '<button class="on" data-cm="">Tất cả</button>' + "".join(f'<button data-cm="{e(c)}">{e(c)}</button>' for c in cms)
    (goc / "index.html").write_text(DS_TEMPLATE.replace("{{LOGO}}", LOGO).replace("{{N}}", str(len(tts)))
                                    .replace("{{NUT}}", nut).replace("{{THE}}", "".join(the_bai(x) for x in tts)), encoding="utf-8")
    cua = [x for x in tts if x["tg"] == "Lâm Thành Nguyên"]
    bia = "".join(f'<div style="background-image:url(&quot;{x["anh"]}&quot;)"></div>' for x in [x for x in cua if x["anh"]][:4])
    (goc / "huong-dan-vien-lam-thanh-nguyen").mkdir(exist_ok=True)
    (goc / "huong-dan-vien-lam-thanh-nguyen" / "index.html").write_text(TG_TEMPLATE.replace("{{LOGO}}", LOGO).replace("{{BIA}}", bia)
                                                       .replace("{{N}}", str(len(cua))).replace("{{THE}}", "".join(the_bai(x, "../") for x in cua)),
                                                       encoding="utf-8")
    print(f"Đã dựng {len(tts)} bài · trang danh sách · trang tác giả ({len(cua)} bài của anh Nguyên)")


TEMPLATE = """<!doctype html>
<html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>{{TITLE}} | Rooty Trip</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root{--g:#1e6b5d;--g2:#389683;--g3:#065749;--o:#ff6600;--ink:#1f2a27;--mut:#5f6b67;--line:#e3ebe8;--bg:#f5f8f7;--card:#fff}
*{box-sizing:border-box}body{margin:0;font-family:Inter,system-ui,sans-serif;color:var(--ink);background:var(--bg);line-height:1.7}
a{color:var(--g)}img{max-width:100%;height:auto;border-radius:12px}
.top{position:absolute;inset:0 0 auto 0;z-index:5;display:flex;align-items:center;justify-content:space-between;padding:14px 32px}
.top img{height:40px;border-radius:0}.top nav a{color:#fff;text-decoration:none;margin-left:22px;font-weight:600;font-size:14px}
.hero{position:relative;min-height:560px;display:flex;align-items:flex-end;background:#0b2a24 center/cover no-repeat}
.hero:before{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(0,0,0,.35) 0%,rgba(0,0,0,.15) 35%,rgba(6,40,33,.92) 100%)}
.hero .in{position:relative;max-width:1200px;margin:0 auto;width:100%;padding:120px 32px 48px;color:#fff}
.crumb{font-size:13px;opacity:.9}.crumb a{color:#fff;text-decoration:none}.crumb b{color:#ffd27a}
.hero h1{font-size:44px;line-height:1.18;margin:14px 0 12px;max-width:880px;font-weight:800}
.sapo{font-style:italic;color:#ffd27a;font-size:19px;max-width:780px;margin:0 0 22px}
.meta{display:flex;flex-wrap:wrap;gap:10px;align-items:center;font-size:14px}
.meta .pill{background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.25);border-radius:999px;padding:6px 14px}
.meta a{color:#fff;font-weight:700;text-decoration:none}
.wrap{max-width:1200px;margin:0 auto;padding:0 32px}
.quick{display:grid;grid-template-columns:repeat(4,1fr);gap:0;background:var(--card);border-radius:16px;box-shadow:0 10px 30px rgba(6,40,33,.12);margin:-34px auto 0;position:relative;z-index:3}
.qi{display:flex;gap:12px;align-items:center;padding:18px 20px;border-right:1px solid var(--line)}.qi:last-child{border:0}
.qi-ic{font-size:22px;width:42px;height:42px;display:grid;place-items:center;background:#e9f4f1;border-radius:12px}
.qi small{display:block;font-size:11px;text-transform:uppercase;letter-spacing:.06em;color:var(--mut)}.qi b{font-size:15px}
.grid{display:grid;grid-template-columns:240px minmax(0,1fr) 300px;gap:32px;align-items:start}
.toc,.side{position:sticky;top:20px}
.card{background:var(--card);border:1px solid var(--line);border-radius:16px;padding:18px 20px;margin-bottom:18px}
.eyebrow{display:block;font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--g2);margin-bottom:8px}
.toc ol{list-style:none;margin:0;padding:0;font-size:14px}.toc li{margin:0}.toc a{display:block;padding:7px 10px;border-left:2px solid var(--line);text-decoration:none;color:var(--mut)}
.toc a:before{content:"✦ ";color:var(--g2)}.toc a.on{border-color:var(--o);color:var(--ink);font-weight:600;background:#fff7f0}
main{min-width:0}article{overflow-wrap:break-word;background:var(--card);border-radius:16px;padding:32px 40px;border:1px solid var(--line);font-size:17px}
article h2{font-size:27px;line-height:1.3;margin:40px 0 14px;scroll-margin-top:20px;color:var(--g3)}article h2:first-of-type{margin-top:8px}
article h3{font-size:21px;color:var(--g)}article .wp-caption{width:auto!important;max-width:100%}article figure{margin:20px 0}article figcaption,.wp-caption-text{font-size:14px;color:var(--mut);text-align:center}
article table{width:100%;border-collapse:collapse;font-size:15px}article td,article th{border:1px solid var(--line);padding:10px}
article blockquote{border-left:4px solid var(--o);background:#fff7f0;margin:20px 0;padding:14px 18px;border-radius:0 12px 12px 0}
.productBox{display:flex;gap:16px;align-items:center;border:1px solid var(--line);border-radius:14px;padding:12px;margin:22px 0;background:#f2faf7}
.productBox img{width:150px;height:105px;object-fit:cover;margin:0}.productBox a{text-decoration:none}
.productBox_content_title{font-weight:700;font-size:17px;color:var(--ink)}.productBox_content_info{display:flex;gap:14px;align-items:center;flex-wrap:wrap;margin-top:6px;font-size:14px}
.productBox_content_info_price{color:var(--o);font-weight:800;font-size:17px}.productBox_content_info_button{background:var(--o);color:#fff!important;padding:6px 14px;border-radius:999px;font-weight:700}
.side ul{list-style:none;margin:0;padding:0;font-size:14px}.side li{padding:6px 0 6px 22px;position:relative;border-bottom:1px dashed var(--line)}
.side li:before{content:"✔";position:absolute;left:0;color:var(--g2)}.side li:last-child{border:0}
.tour{background:linear-gradient(160deg,#0f4a40,#1e6b5d);color:#fff;border:0}.tour .eyebrow{color:#ffd27a}.tour h4{margin:0 0 8px;font-size:18px}.tour p{font-size:14px;opacity:.9;margin:0 0 10px}
.tour .ok{font-size:14px;margin:3px 0}.tour .gia{font-size:22px;font-weight:800;color:#ffd27a;margin:12px 0}
.btn{display:block;text-align:center;background:var(--o);color:#fff;text-decoration:none;font-weight:700;padding:11px;border-radius:12px}
.lq a{display:block;padding:9px 0;border-bottom:1px solid var(--line);text-decoration:none;font-weight:600;font-size:14px}.lq a:last-child{border:0}
.faq{margin-top:40px}.faq details{background:var(--card);border:1px solid var(--line);border-radius:14px;margin-bottom:10px;padding:0 18px}
.faq summary{cursor:pointer;list-style:none;padding:15px 0;font-weight:700;display:flex;gap:12px;align-items:center}.faq summary::-webkit-details-marker{display:none}
.faq summary span{flex:none;width:28px;height:28px;border-radius:50%;background:var(--g);color:#fff;display:grid;place-items:center;font-size:13px}
.faq details p{margin:0 0 16px 40px;color:var(--mut)}
.src{margin-top:36px;padding-top:20px;border-top:1px solid var(--line);font-size:14px;color:var(--mut)}
.author{display:flex;gap:18px;align-items:center;margin:36px 0 10px;padding:22px;border-radius:16px;background:#e9f4f1;border:1px solid #cfe6df}
.author .av{flex:none;width:64px;height:64px;border-radius:50%;background:var(--g);color:#fff;display:grid;place-items:center;font-size:26px;font-weight:800}
.author small{font-size:11px;letter-spacing:.08em;color:var(--g2);font-weight:700}.author h4{margin:2px 0 4px;font-size:19px}.author p{margin:0;font-size:14px;color:var(--mut)}
.author a.ho{margin-left:auto;flex:none;border:1px solid var(--g);padding:8px 14px;border-radius:999px;text-decoration:none;font-weight:700;font-size:13px}
.demo{position:fixed;left:0;right:0;bottom:0;z-index:9;background:#fff3cd;color:#664d03;font-size:13px;text-align:center;padding:8px}
@media(max-width:1100px){.grid{grid-template-columns:minmax(0,1fr) 300px}.toc{display:none}}
@media(max-width:760px){article table{display:block;overflow-x:auto}.grid{grid-template-columns:1fr}.side{position:static}.quick{grid-template-columns:1fr 1fr;margin:-24px 16px 24px}.qi:nth-child(2){border-right:0}
.hero h1{font-size:30px}.hero .in,.wrap{padding-left:16px;padding-right:16px}article{padding:22px 18px;font-size:16px}.top nav{display:none}.productBox{flex-direction:column;align-items:flex-start}.author{flex-wrap:wrap}.author a.ho{margin-left:0}}
</style></head><body>
<div class="demo">Bản mẫu bố cục (chạy trên máy) — nội dung lấy từ <a href="{{GOC}}">bài thật trên rootytrip.com</a>, chưa đăng.</div>
<header class="top"><img src="{{LOGO}}" alt="Rooty Trip"><nav><a href="https://rootytrip.com/">Trang chủ</a><a href="https://rootytrip.com/tour-phu-quoc-trong-ngay/">Tour</a><a href="../index.html">Blog</a></nav></header>
<section class="hero" style="background-image:url('{{ANH}}')"><div class="in">
<div class="crumb"><a href="https://rootytrip.com/">Trang chủ</a> › <a href="../index.html">Blog</a> › <b>{{CM}}</b></div>
<h1>{{H1}}</h1><p class="sapo">{{SAPO}}</p>
<div class="meta"><span class="pill">👤 <a href="{{TGURL}}">{{TG}}</a></span><span class="pill">🗓 Cập nhật: {{NGAY}}</span><span class="pill">⏱ {{PHUT}} phút đọc</span></div>
</div></section>
<div class="wrap"><!--QK--><div class="quick">{{NHANH}}</div><!--/QK--><div style="height:32px"></div>
<div class="grid">
<aside class="toc"><div class="card"><span class="eyebrow">Mục lục bài viết</span><ol>{{MUC}}</ol></div></aside>
<main><article>{{NOIDUNG}}
<!--HOI--><section class="faq" id="cau-hoi"><h2>Câu hỏi thường gặp</h2>{{HOI}}</section><!--/HOI-->
<div class="src"><b>Nguồn và thời điểm số liệu</b><ul>{{NGUON}}</ul></div>
<div class="author"><div class="av">{{TG}}</div><div><small>{{TGNHAN}}</small><h4>{{TG}}</h4><p>{{TGGT}}</p></div><a class="ho" href="{{TGURL}}">Xem hồ sơ</a></div>
</article></main>
<aside class="side"><!--TS--><div class="card"><span class="eyebrow">{{TSTEN}}</span><ul>{{THONGSO}}</ul></div><!--/TS-->{{TOUR}}
<div class="card lq"><span class="eyebrow">Cùng chuyên mục</span>{{LQ}}</div></aside>
</div></div>
<script>
// tô mục lục theo đoạn đang đọc
const L=[...document.querySelectorAll('.toc a')],H=L.map(a=>document.querySelector(a.getAttribute('href'))).filter(Boolean);
addEventListener('scroll',()=>{let k=0;H.forEach((h,i)=>{if(h.getBoundingClientRect().top<120)k=i});L.forEach((a,i)=>a.classList.toggle('on',i===k))},{passive:true});
document.querySelectorAll('.author .av').forEach(a=>a.textContent=a.textContent.trim().split(' ').pop()[0]);
</script></body></html>"""

CHUNG = """:root{--g:#1e6b5d;--g2:#389683;--g3:#065749;--o:#ff6600;--ink:#1f2a27;--mut:#5f6b67;--line:#e3ebe8;--bg:#f5f8f7;--card:#fff}
*{box-sizing:border-box}body{margin:0;font-family:Inter,system-ui,sans-serif;color:var(--ink);background:var(--bg);line-height:1.6}a{color:var(--g)}
.bar{background:var(--g3);display:flex;align-items:center;justify-content:space-between;padding:12px 32px}.bar img{height:38px}
.bar nav a{color:#fff;text-decoration:none;margin-left:22px;font-weight:600;font-size:14px}
.wrap{max-width:1200px;margin:0 auto;padding:0 32px}
.grid3{display:grid;grid-template-columns:repeat(3,1fr);gap:22px}
.pc{display:flex;flex-direction:column;background:var(--card);border:1px solid var(--line);border-radius:16px;overflow:hidden;text-decoration:none;color:var(--ink);transition:.2s}
.pc:hover{transform:translateY(-3px);box-shadow:0 12px 28px rgba(6,40,33,.12)}
.pi{height:190px;background:#cfe6df center/cover;position:relative}.pi span{position:absolute;left:12px;top:12px;background:rgba(6,40,33,.85);color:#fff;font-size:12px;font-weight:600;padding:4px 10px;border-radius:999px}
.pb{padding:14px 16px 16px;display:flex;flex-direction:column;gap:6px;flex:1}.pb h3{margin:0;font-size:17px;line-height:1.35}
.pb p{margin:0;font-size:14px;color:var(--mut);display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden}.pb small{margin-top:auto;color:var(--g2);font-weight:600}
.demo{position:fixed;left:0;right:0;bottom:0;z-index:9;background:#fff3cd;color:#664d03;font-size:13px;text-align:center;padding:8px}
@media(max-width:900px){.grid3{grid-template-columns:1fr 1fr}}@media(max-width:600px){.grid3{grid-template-columns:1fr}.wrap,.bar{padding-left:16px;padding-right:16px}.bar nav{display:none}}"""

DS_TEMPLATE = """<!doctype html><html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Cẩm nang du lịch Phú Quốc | Rooty Trip</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet"><style>""" + CHUNG + """
.head{background:linear-gradient(160deg,#0f4a40,#1e6b5d);color:#fff;padding:44px 0 36px}.head h1{margin:0 0 6px;font-size:36px}.head p{margin:0;opacity:.9}
.tool{display:flex;flex-wrap:wrap;gap:8px;align-items:center;margin:22px 0}.tool input{flex:1 1 260px;padding:11px 14px;border:1px solid var(--line);border-radius:12px;font:inherit}
.tool button{border:1px solid var(--line);background:#fff;border-radius:999px;padding:7px 14px;font:inherit;font-size:14px;cursor:pointer}.tool button.on{background:var(--g);color:#fff;border-color:var(--g)}
.dem{color:var(--mut);font-size:14px;margin:0 0 12px}
</style></head><body>
<div class="demo">Bản mẫu chạy trên máy — {{N}} bài lấy từ rootytrip.com, chưa đăng.</div>
<header class="bar"><img src="{{LOGO}}" alt="Rooty Trip"><nav><a href="https://rootytrip.com/">Trang chủ</a><a href="index.html">Blog</a><a href="huong-dan-vien-lam-thanh-nguyen/">Tác giả</a></nav></header>
<section class="head"><div class="wrap"><h1>Cẩm nang du lịch Phú Quốc</h1><p>Kinh nghiệm, lịch trình, giá vé và điểm đến — viết bởi đội hướng dẫn viên Rooty Trip.</p></div></section>
<div class="wrap"><div class="tool"><input id="q" placeholder="Tìm bài viết… (VD: cáp treo, Bãi Sao, tour 4 đảo)">{{NUT}}</div>
<p class="dem" id="dem"></p><div class="grid3" id="ds">{{THE}}</div><div style="height:60px"></div></div>
<script>
const the=[...document.querySelectorAll('#ds .pc')],q=document.getElementById('q');let cm='';
function loc(){const s=q.value.trim().toLowerCase();let n=0;the.forEach(a=>{const ok=(!cm||a.dataset.cm===cm)&&(!s||a.dataset.q.includes(s));a.style.display=ok?'':'none';n+=ok});document.getElementById('dem').textContent=n+' bài viết';}
q.oninput=loc;document.querySelectorAll('.tool button').forEach(b=>b.onclick=()=>{document.querySelectorAll('.tool button').forEach(x=>x.classList.remove('on'));b.classList.add('on');cm=b.dataset.cm;loc()});loc();
</script></body></html>"""

TG_TEMPLATE = """<!doctype html><html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Lâm Thành Nguyên – Hướng dẫn viên Rooty Trip</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet"><style>""" + CHUNG + """
.cover{max-width:1200px;margin:20px auto 0;padding:0 32px}.cv{height:300px;border-radius:18px;display:grid;grid-template-columns:repeat(4,1fr);gap:10px;padding:26px;background:linear-gradient(135deg,#0f4a40,#389683)}
.cv div{background:#cfe6df center/cover;border-radius:10px;border:6px solid #fff;box-shadow:0 8px 20px rgba(0,0,0,.25)}.cv div:nth-child(odd){transform:rotate(-3deg)}.cv div:nth-child(even){transform:rotate(2deg)}
.id{display:flex;align-items:flex-end;gap:20px;margin:-70px 0 0 40px;position:relative}.av{width:150px;height:150px;border-radius:50%;border:6px solid #fff;background:#cfe6df url('https://rootytrip.com/wp-content/uploads/2023/06/327036649_699566078237754_6090751383859532415_n-600x800.jpg') center 20%/cover;flex:none}
.id h1{margin:0 0 4px;font-size:30px}.id h1 b{color:#1d9bf0;font-size:22px;margin-left:6px}.id p{margin:0 0 10px;color:var(--mut)}
.cols{display:grid;grid-template-columns:360px minmax(0,1fr);gap:26px;margin:28px auto 70px}.card{background:#fff;border:1px solid var(--line);border-radius:16px;padding:20px;margin-bottom:18px}
.card h2{margin:0 0 10px;font-size:20px}.card p{margin:0 0 10px}.row{display:flex;gap:10px;padding:8px 0;border-top:1px dashed var(--line);font-size:15px}.row span{flex:none}
.chip{display:inline-block;background:#e9f4f1;color:var(--g3);border-radius:999px;padding:4px 12px;font-size:13px;font-weight:600;margin:0 6px 6px 0}
.q{font-style:italic;border-left:4px solid var(--o);padding:6px 14px;background:#fff7f0;border-radius:0 10px 10px 0}
.feed h2{margin:0 0 14px;font-size:22px}.crumb{font-size:13px;color:var(--mut);margin:0 0 10px}.crumb a{color:var(--mut);text-decoration:none}.cta{background:linear-gradient(160deg,#0f4a40,#1e6b5d);color:#fff;border:0}.cta h2{color:#fff}.cta p{opacity:.9}.btn{display:block;text-align:center;background:var(--o);color:#fff;text-decoration:none;font-weight:700;padding:11px;border-radius:12px}.demo a{color:#664d03}.feed .grid3{grid-template-columns:1fr 1fr}
@media(max-width:900px){.cols{grid-template-columns:1fr}.cv{height:200px;padding:14px}.id{margin:-60px 0 0 16px}.av{width:110px;height:110px}.cover{padding:0 16px}}
@media(max-width:600px){.feed .grid3{grid-template-columns:1fr}.id{flex-direction:column;align-items:flex-start}.cv{grid-template-columns:1fr 1fr;height:220px}}
</style></head><body>
<div class="demo">Bản mẫu chạy trên máy — giao diện mới cho trang <a href="https://rootytrip.com/huong-dan-vien-lam-thanh-nguyen/">rootytrip.com/huong-dan-vien-lam-thanh-nguyen/</a>, cùng nội dung, chưa đăng.</div>
<header class="bar"><img src="{{LOGO}}" alt="Rooty Trip"><nav><a href="https://rootytrip.com/">Trang chủ</a><a href="../index.html">Blog</a><a href="./">Tác giả</a></nav></header>
<div class="cover"><div class="crumb"><a href="https://rootytrip.com/">Trang chủ</a> › <a href="../index.html">Tác giả</a> › <b>Lâm Thành Nguyên</b></div><div class="cv">{{BIA}}</div>
<div class="id"><div class="av"></div><div><h1>Lâm Thành Nguyên<b title="Thẻ HDV quốc tế đã xác minh">✔</b></h1><p>Hướng dẫn viên du lịch quốc tế · 10 năm dẫn tour Phú Quốc</p></div></div></div>
<div class="wrap"><div class="cols">
<aside><div class="card"><h2>Giới thiệu</h2>
<p>Lâm Thành Nguyên là hướng dẫn viên du lịch tại Rooty Trip Phú Quốc, đồng hành cùng du khách trong các hành trình khám phá thiên nhiên, văn hóa và trải nghiệm địa phương tại đảo Ngọc.</p>
<p>Gắn bó với Rooty Trip từ năm 2018, anh không chỉ dẫn tour mà còn chia sẻ kinh nghiệm, thông tin hữu ích và gợi ý lịch trình qua các bài viết trên website Rooty Trip.</p>
<p class="q">“Mỗi hành trình không chỉ là chuyến đi, mà còn là cơ hội khám phá những câu chuyện, con người và vẻ đẹp riêng của đảo Ngọc.”</p>
<div class="row"><span>💼</span>Làm việc tại Rooty Trip Phú Quốc (từ 2018)</div><div class="row"><span>🧭</span>Kinh nghiệm: 10 năm dẫn tour</div>
<div class="row"><span>📍</span>Chuyên môn: Du lịch &amp; trải nghiệm Phú Quốc</div></div>
<div class="card"><h2>Chứng chỉ hành nghề</h2><div class="row"><span>🪪</span>Thẻ hướng dẫn viên du lịch quốc tế</div><div class="row"><span>#</span>Số thẻ 192260742 · hạn 29/09/2031</div>
<div class="row"><span>🗣️</span>Ngoại ngữ: Tiếng Anh</div><p style="margin:10px 0 0"><a href="https://huongdanvien.vn/index.php/guide/cat/05?sothe=192260742">Tra cứu: Xem thông tin chứng chỉ ↗</a></p></div>
<div class="card"><h2>Kinh nghiệm &amp; chuyên môn</h2><div class="row"><span>✔</span>Am hiểu các điểm tham quan, trải nghiệm tại Phú Quốc</div><div class="row"><span>✔</span>Tổ chức và hướng dẫn các hoạt động biển đảo, khám phá thiên nhiên</div><div class="row"><span>✔</span>Hỗ trợ và đồng hành cùng du khách trong suốt hành trình</div><div class="row"><span>✔</span>Chia sẻ kinh nghiệm du lịch và gợi ý lịch trình phù hợp</div></div><div class="card cta"><h2>Khám phá Phú Quốc cùng Rooty Trip</h2><p>Tham khảo các hành trình khám phá biển đảo, thiên nhiên và văn hóa địa phương.</p><a class="btn" href="https://rootytrip.com/tour-phu-quoc-tron-goi/3n2d/">Khám phá tour Phú Quốc →</a></div><div class="card"><h2>Liên hệ Rooty Trip</h2><div class="row"><span>📞</span><div>Đặt tour / Combo / Vé tham quan<br><a href="tel:0886068886">0886 068 886</a> Phú Quốc · <a href="tel:0933555222">0933 555 222</a> TP.HCM</div></div><div class="row"><span>💬</span><div>Trung tâm CSKH – Góp ý / phản ánh<br><a href="tel:0339062222">0339 06 2222</a> Zalo / WhatsApp</div></div><div class="row"><span>🤝</span><div>Đối tác lữ hành – Đại lý<br><a href="tel:0936828328">0936 828 328</a></div></div><div class="row"><span>✉️</span><div>Email công ty<br><a href="mailto:sales@rootytrip.com">sales@rootytrip.com</a></div></div><div class="row"><span>🏢</span><div>Trụ sở: 191 Trần Hưng Đạo, Khu phố Cửa Lấp, Đặc khu Phú Quốc, An Giang</div></div><div class="row"><span>🏙️</span><div>Chi nhánh TP.HCM: Tầng 5, Lite The Gateway, 132 Ngô Tất Tố, P. Thạnh Mỹ Tây, Hồ Chí Minh</div></div><div class="row"><span>🕗</span><div>Giờ hỗ trợ: 08:00 – 22:00 hàng ngày</div></div></div></aside>
<main class="feed"><h2>Bài viết của anh Nguyên ({{N}})</h2><div class="grid3">{{THE}}</div></main>
</div></div></body></html>"""


if __name__ == "__main__":
    dung_het()
