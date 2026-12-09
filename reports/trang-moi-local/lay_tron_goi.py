"""Dữ liệu thật cho trang Tour trọn gói & Combo (bản local theo demo netlify) → _nguon/tron-goi.json.

Nguồn:
- Danh mục /tour-phu-quoc-tron-goi/ và /combo-du-lich-phu-quoc/ đang chạy (_nguon/shell-*.html): tên, giá «từ», nhãn, điểm nổi bật, link.
- Trang từng sản phẩm (_nguon/sp/<slug>.html, tải lại bằng --tai): ảnh, lịch trình từng ngày.
- Giá tour ghép CT7–CT10 theo số khách: wiki 03.2 (01/10–31/12/2026, đã gồm VAT 8%, CHƯA gồm khách sạn); giá web «từ» = mức thấp nhất.
Chạy: python -X utf8 reports/trang-moi-local/lay_tron_goi.py [--tai]
"""
import html
import json
import re
import sys
import urllib.request
from pathlib import Path

ROOT = Path(__file__).parent
SRC = ROOT / '_nguon'
SP = SRC / 'sp'


def sach(s):
    return re.sub(r'\s+', ' ', html.unescape(re.sub(r'<[^>]+>', ' ', s))).strip()


def gia(s):
    return int(s.replace(',', '').replace('.', ''))


def danh_muc(file):
    t = (SRC / file).read_text(encoding='utf-8')
    doan = t[t.index('</header>'): t.index('<footer class="RT o3c">')]
    ten = list(re.finditer(r'<h3 class="pro-name[^"]*">\s*<a href="([^"]+)">(.*?)</a>', doan, re.S))
    ra, thay = [], set()
    for i, m in enumerate(ten):
        url = m.group(1)
        if url in thay or '/san-pham/' not in url:
            continue
        thay.add(url)
        sau = doan[m.end(): ten[i + 1].start() if i + 1 < len(ten) else len(doan)]
        gias = re.findall(r'<p class="price\s*(old)?\s*">.*?&nbsp;([\d,]+)', sau, re.S)
        cu = [gia(g) for o, g in gias if o]
        moi = [gia(g) for o, g in gias if not o]
        than = re.sub(r'<!--.*?-->', '', sau, flags=re.S)
        dong = [sach(x) for x in re.findall(r'<(?:li|p)[^>]*>(.*?)</(?:li|p)>', than, re.S)]
        dong = [x for x in dong if x and not re.match(r'^(đ|\d|[\d,]+$)', x) and 'đánh giá' not in x]
        ra.append({'url': url, 'slug': url.rstrip('/').split('/')[-1], 'name': sach(m.group(2)),
                   'price': moi[0] if moi else 0, 'old': cu[0] if cu else 0,
                   'tag': dong[0] if dong else '', 'items': dong[1:8]})
    return ra


def trang_sp(slug):
    f = SP / f'{slug}.html'
    if '--tai' in sys.argv or not f.exists():
        req = urllib.request.Request(f'https://rootytrip.com/san-pham/{slug}/', headers={'User-Agent': 'Mozilla/5.0'})
        f.write_bytes(urllib.request.urlopen(req, timeout=90).read())
    h = f.read_text(encoding='utf-8')
    m = h[h.index('</header>'): h.index('<footer class="RT o3c">')]
    dung = m.split('Đánh giá gần đây')[0]
    anh = []
    for u in re.findall(r'(?:data-lazy-src|src)="(https://rootytrip\.com/wp-content/uploads/[^"]+\.(?:jpe?g|png|webp))"', dung):
        u = re.sub(r'-\d+x\d+(\.\w+)$', r'\1', u)
        if u not in anh and not re.search(r'icon|logo|gallery-comment|danh-gia', u):
            anh.append(u)
    ngay = []
    for it in re.findall(r'<div class="htrinh-item[^"]*">(.*?)(?=<div class="htrinh-item|</div>\s*</div>\s*</div>\s*</div>)', m, re.S):
        tieu = re.search(r'<h4[^>]*>(.*?)</h4>', it, re.S)
        if not tieu:
            continue
        dong = [sach(x) for x in re.findall(r'<(?:p|li)[^>]*>(.*?)</(?:p|li)>', it, re.S)]
        ngay.append({'title': sach(tieu.group(1)), 'lines': [x for x in dong if x]})
    return anh[:8], ngay


# Giá ghép CT7–CT10 theo số khách trong 1 tour · 01/10–31/12/2026 (wiki 03.2) — [1–5, 6–10, 11–15, >15]
GHEP = {'CT7': [4050000, 3950000, 3850000, 3750000], 'CT8': [4530000, 4450000, 4400000, 4350000],
        'CT9': [3780000, 3700000, 3600000, 3500000], 'CT10': [5985000, 5915000, 5865000, 5815000]}

tours, combos = [], []
for p in danh_muc('shell-tour-phu-quoc-tron-goi.html'):
    if not re.search(r'\dN\dĐ|ngày', p['name'], re.I) or 'Tour 3 Đảo' in p['name'] or '1 ngày' in p['name'].lower():
        continue
    p['imgs'], p['days'] = trang_sp(p['slug'])
    ma = p['tag'] if p['tag'] in GHEP else ''
    p['code'] = ma
    p['tiers'] = GHEP.get(ma, [])
    tours.append(p)
for p in danh_muc('shell-combo-du-lich-phu-quoc.html'):
    p['imgs'], p['days'] = trang_sp(p['slug'])
    combos.append(p)

(SRC / 'tron-goi.json').write_text(json.dumps({'tours': tours, 'combos': combos}, ensure_ascii=False, indent=1), encoding='utf-8')
print(len(tours), 'tour ·', len(combos), 'combo')
for p in tours + combos:
    print(f"{p['price']:>9} {p.get('code',''):4} {len(p['imgs'])} ảnh {len(p['days'])} ngày | {p['name']}")
