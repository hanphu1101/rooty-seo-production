"""Dựng snippet WPCode «Vé tham quan · giao diện mới (chế độ thử)».

Chạy: python -X utf8 reports/ve-tham-quan-local/wp/build.py
Ra:   reports/ve-tham-quan-local/wp/wpcode-ve-tham-quan-thu.php  (dán vào WPCode #87722 · PHP Snippet · Run Everywhere)
      reports/ve-tham-quan-local/wp/wpcode-cms-gon.php        (dán vào WPCode #87825 · PHP Snippet · Admin Only)

- wp/snippet-template.php: phần PHP (ô nhập ACF, dựng trang từ ô nhập, nối thanh toán, nạp nội dung mẫu).
- assets/ticket.css, assets/ticket.js: dùng chung với bản local.
- wp/popup-theme.html: khung popup đặt vé của theme monatheme (form CF7 in bằng shortcode).
- Nội dung mẫu để nạp vào ô nhập (/wp-admin/?rooty_vtq_nap=1) lấy thẳng từ HTML bản local.
"""
import html as H
import json
import re
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
OUT = ROOT / 'wp' / 'wpcode-ve-tham-quan-thu.php'

TRANG = 286
# Ảnh local → ID ảnh trên Media Library (tải lên 05/12/2026, alt đã điền).
# Dùng ID, không dùng tên file: «toan-canh-vinwonders-phu-quoc» trùng một ảnh cũ (ID 81160).
IMG = {
    'hon-thom/cau-hon': 87650, 'hon-thom/aquatopia': 87656, 'hon-thom/truot-nuoc': 87662,
    'hon-thom/exotica': 87668, 'hon-thom/cap-treo': 87674, 'hon-thom/bai-bien': 87680,
    'hon-thom/buffet': 87686, 'the/vinwonders': 87692, 'the/safari': 87698,
    'the/symphony': 87704, 'the/grand-world': 87710, 'the/seawalker': 87716,
}
# Thẻ danh mục (thứ tự trong index.html) → ID sản phẩm
SAN_PHAM = [558, 1524, 1525, 64149, 58845, 18337]
K = lambda n: 'field_rtvtq_' + n  # noqa: E731


def txt(s):
    """HTML ngắn → chữ thường, giữ <strong> thành **…**."""
    s = re.sub(r'<strong>(.*?)</strong>', r'**\1**', s)
    s = re.sub(r'<[^>]+>', '', s)
    return H.unescape(re.sub(r'\s+', ' ', s)).strip()


def img_id(src):
    m = re.search(r'photos/(.+?)\.webp', src)
    return IMG[m.group(1)]


def lis(block):
    return '\n'.join(txt(x) for x in re.findall(r'<li>(.*?)</li>', block, flags=re.S))


cat = (ROOT / 'index.html').read_text(encoding='utf-8')
det = (ROOT / 'san-pham' / 've-cap-treo-hon-thom' / 'index.html').read_text(encoding='utf-8')

# ---- Thẻ danh mục: mỗi sản phẩm ----
seed = []
cards = re.findall(r'<li data-order="\d+" data-name="([^"]*)" data-tags="([^"]*)" data-price="(\d+)">(.*?)</a>\n      </li>', cat, flags=re.S)
assert len(cards) == 6
for pid, (name, tags, price, body) in zip(SAN_PHAM, cards):
    badge = txt(re.search(r'<span class="rt-badge"><span aria-hidden="true">📍</span>(.*?)</span>', body).group(1))
    nhan = [txt(re.search(r'<span class="rt-tag">(.*?)</span>', body).group(1))]
    more = re.search(r'rt-tag-more" title="([^"]*)"', body)
    if more:
        nhan += [x.strip() for x in H.unescape(more.group(1)).split(' · ')]
    seed.append({'id': pid, 'fields': {
        K('the_tieu_de'): txt(re.search(r'<h2>(.*?)</h2>', body).group(1)),
        K('the_anh'): img_id(re.search(r'<img src="([^"]+)"', body).group(1)),
        K('khu_vuc'): tags.split(),
        K('thoi_gian'): badge.split('·')[-1].strip(),
        K('the_loai'): txt(re.search(r'<p class="rt-cat">(.*?)</p>', body).group(1)),
        K('the_goc'): txt(re.search(r'<span class="rt-hot">(.*?)</span>', body).group(1)),
        K('the_nhan'): '\n'.join(nhan),
        K('the_tick'): txt(re.search(r'<p class="rt-perk">✓ (.*?)</p>', body).group(1)),
        K('gia_tu'): int(price),
        K('tim'): H.unescape(name),
    }})

# ---- Trang vé Hòn Thơm (558) ----
hon = seed[0]['fields']
hon[K('gallery')] = [img_id(x) for x in re.findall(r'class="rt-thumb"[^>]*data-full="([^"]+)"', det)]
hon[K('noi_bat')] = lis(re.search(r'<ul class="rt-hl">(.*?)</ul>', det, flags=re.S).group(1))
meta = re.search(r'<div class="rt-meta">(.*?)</div>', det, flags=re.S).group(1)
hon[K('diem')] = txt(re.search(r'rt-rating"[^>]*>★ (.*?)</span>', meta).group(1))
hon[K('diem_chu')] = txt(re.search(r'rt-muted">(.*?)</span>', meta).group(1))
hon[K('dia_diem')] = txt(re.search(r'rt-place">(.*?)</span>', meta).group(1))
hon[K('tra_loi')] = txt(re.search(r'<p class="rt-answer">(.*?)</p>', det, flags=re.S).group(1))
hon[K('thong_so')] = [{'icon': a, 'nhan': txt(b), 'gia_tri': txt(c)} for a, b, c in re.findall(
    r'<li><span class="rt-spec-ic" aria-hidden="true">(.*?)</span><span><small>(.*?)</small><strong>(.*?)</strong></span></li>', det)]
goi = []
for combo, body in re.findall(r'<article class="rt-pack" data-combo="([^"]+)"(.*?)</article>', det, flags=re.S):
    cols = dict((h4, ul) for h4, ul in re.findall(r'<h4>(.*?)</h4><ul>(.*?)</ul>', body, flags=re.S))
    senior = re.search(r'data-type="senior" data-price="(\d+)"', body)
    goi.append({
        'ten_goi': H.unescape(combo),
        'tieu_de': txt(re.search(r'<h3 id="pk\d-h">(.*?)</h3>', body).group(1)),
        'nhan': txt(re.search(r'<span class="rt-pack-tag">(.*?)</span>', body).group(1)),
        'mo_ta': txt(re.search(r'<p class="rt-pack-sum">(.*?)</p>', body, flags=re.S).group(1)),
        'anh': img_id(re.search(r'<div class="rt-pack-img"><img src="([^"]+)"', body).group(1)),
        'gia_cao_tuoi': int(senior.group(1)) if senior else '',
        'bao_gom': lis(cols.get('Bao gồm', '')),
        'khong_bao_gom': lis(cols.get('Không bao gồm', '')),
        'cach_dung': lis(cols.get('Cách sử dụng vé', '')),
        'van_hanh': lis(cols.get('Thông tin vận hành &amp; quy định', '')),
    })
assert len(goi) == 4 and all(g['van_hanh'] for g in goi)
hon[K('goi')] = goi
hon[K('goi_nguon')] = txt(re.search(r'<p class="rt-src">(Giá niêm yết.*?)</p>', det, flags=re.S).group(1))


def faq(src):
    return [{'hoi': txt(q), 'dap': txt(a)} for q, a in re.findall(
        r'<summary><h3>(.*?)</h3></summary>\s*<div class="rt-acc-body"><p>(.*?)</p></div>', src, flags=re.S)]


hon[K('faq')] = faq(re.search(r'<section class="rt-faq".*?</section>', det, flags=re.S).group(0))

# ---- Trang danh mục (286) ----
seo = re.search(r'<section class="rt-seo" aria-labelledby="rt-seo-h">(.*?)</section>', cat, flags=re.S).group(1)
seo = re.sub(r' id="rt-seo-h"', '', seo)
seo = re.sub(r'\n\s*', '\n', seo).strip()
seed.append({'id': TRANG, 'fields': {
    K('dm_h1'): txt(re.search(r'<h1>(.*?)</h1>', cat).group(1)),
    K('dm_banner'): img_id(re.search(r'<img class="rt-hero-bg[^"]*" src="([^"]+)"', cat).group(1)),
    K('dm_mo_dau'): txt(re.search(r'<p class="rt-lead">(.*?)</p>', cat, flags=re.S).group(1)),
    K('dm_ve'): SAN_PHAM,
    K('dm_seo'): seo,
    K('dm_faq'): faq(re.search(r'<section class="rt-faq".*?</section>', cat, flags=re.S).group(0)),
    K('dm_ck'): [{'tieu_de': txt(a), 'mo_ta': txt(b)} for a, b in re.findall(
        r'<div class="rt-trust-card">.*?<h3>(.*?)</h3><p>(.*?)</p>', cat, flags=re.S)],
}})

# ---- 5 vé còn lại: nội dung trang vé (wp/ve_khac.py) ----
import sys  # noqa: E402
sys.path.insert(0, str(ROOT / 'wp'))
from ve_khac import VE_KHAC  # noqa: E402
# 3 vé thêm theo phương án tinh giản (chị Hân 05/12/2026): Kiss of the Sea, Cầu Hôn, Sunset Sanato (wp/ve_khac2.py)
if (ROOT / 'wp' / 've_khac2.py').exists():
    from ve_khac2 import VE_KHAC2  # noqa: E402
    VE_KHAC.update(VE_KHAC2)
    for pid in VE_KHAC2:
        seed.append({'id': pid, 'fields': {}})
    seed[[m['id'] for m in seed].index(TRANG)]['fields'][K('dm_ve')] = SAN_PHAM + list(VE_KHAC2)
for muc in seed:
    if muc['id'] in VE_KHAC:
        muc['fields'].update({K(k): v for k, v in VE_KHAC[muc['id']].items()})

# ---- Ô soạn thảo: danh sách → HTML; vận hành của các gói → 3 ô chung của vé (tab ③) ----
NL = '\n'


def html_ds(text):
    dong = [d.strip() for d in str(text).split(NL) if d.strip()]
    if not dong:
        return ''
    li = [re.sub(r'\*\*(.+?)\*\*', r'<strong>\1</strong>', H.escape(d, quote=False)) for d in dong]
    return '<ul>' + NL + NL.join('<li>' + d + '</li>' for d in li) + NL + '</ul>'


def nhom(dong):
    if re.match(r'\*\*(Trẻ em|Người cao tuổi|Cao tuổi|Độ tuổi|Sức khoẻ)', dong):
        return 'vh_tre_em'
    if re.match(r'\*\*(Hoàn|Huỷ|Thời tiết)', dong):
        return 'vh_hoan_huy'
    return 'vh_gio'


for muc in seed:
    f = muc['fields']
    if K('goi') not in f:
        continue
    gom = {'vh_gio': [], 'vh_tre_em': [], 'vh_hoan_huy': []}
    for g in f[K('goi')]:
        for d in [x.strip() for x in g['van_hanh'].split(NL) if x.strip()]:
            if d not in gom[nhom(d)]:
                gom[nhom(d)].append(d)
        g['van_hanh'] = ''
        for key in ('bao_gom', 'khong_bao_gom', 'cach_dung'):
            g[key] = html_ds(g[key])
    for key, dong in gom.items():
        f[K(key)] = html_ds(NL.join(dong))
    f[K('tra_loi')] = '<p>' + H.escape(f[K('tra_loi')], quote=False) + '</p>'

# ---- Bản dịch: chỉ chữ, đã ở dạng HTML (wp/ve_en.py, ve_en2.py, ve_ko.py, ve_zh.py, ve_ru.py, ve_ja.py) ----
import importlib  # noqa: E402
from ve_en import VE_EN  # noqa: E402
BAN_DICH = dict(VE_EN)
UI = {}
for ma, mod in (('en', 've_en2'), ('ko', 've_ko'), ('zh-hans', 've_zh'), ('ru', 've_ru'), ('ja', 've_ja'), ('en', 've_en3'),
                ('ko', 've_ko2'), ('zh-hans', 've_zh2'), ('ru', 've_ru2'), ('ja', 've_ja2')):
    if not (ROOT / 'wp' / (mod + '.py')).exists():
        continue
    m = importlib.import_module(mod)
    for eid, fields in m.VE.items():
        BAN_DICH.setdefault(eid, {}).update(fields)
    if getattr(m, 'UI', None):
        UI.setdefault(ma, {}).update({k: v for k, v in m.UI.items() if not k.startswith('_')})
for eid, fields in BAN_DICH.items():
    seed.append({'id': eid, 'fields': {K(k): v for k, v in fields.items()}})

seed_json = json.dumps(seed, ensure_ascii=False, indent=1)
(ROOT / 'wp' / 'noi-dung-nap.json').write_text(seed_json + '\n', encoding='utf-8')

tpl = (ROOT / 'wp' / 'snippet-template.php').read_text(encoding='utf-8')
parts = {
    '/*POPUP*/': (ROOT / 'wp' / 'popup-theme.html').read_text(encoding='utf-8').rstrip('\n'),
    '/*CSS*/': (ROOT / 'assets' / 'ticket.css').read_text(encoding='utf-8').rstrip('\n'),
    '/*JS*/': (ROOT / 'assets' / 'ticket.js').read_text(encoding='utf-8').rstrip('\n'),
    '/*SEED*/': seed_json,
    '/*UI*/': json.dumps(UI, ensure_ascii=False),
}
for key, val in parts.items():
    assert '\nRTVTQ' not in val, key
    assert tpl.count('\n' + key + '\n') == 1, key
    tpl = tpl.replace('\n' + key + '\n', '\n' + val + '\n')

# Phần nạp nội dung (dữ liệu lớn) tách sang snippet riêng «Admin Only» để trang khách không phải đọc
MOC = '/* ---------- Nạp nội dung mẫu vào ô nhập (1 lần) ---------- */'
assert tpl.count(MOC) == 1
tpl, nap = tpl.split(MOC)
OUT2 = ROOT / 'wp' / 'wpcode-ve-tham-quan-nap.php'
OUT2.write_text('<?php\n/**\n * Rooty · Nạp nội dung vé tham quan (WPCode PHP · Admin Only). Dựng bằng wp/build.py.\n */\n' + MOC + nap,
                encoding='utf-8', newline='\n')
print(OUT2.name, len(nap), 'ký tự')
# Bộ màu chung giao diện mới (chị Hân 30/12/2026): giá đỏ hồng, cam → vàng nghệ — reports/mau-chung/mau.py
import sys as _sys, pathlib as _pl
_sys.path.insert(0, str(_pl.Path(__file__).resolve().parents[2] / 'mau-chung'))
from mau import doi_mau
tpl = doi_mau(tpl)
OUT.write_text(tpl, encoding='utf-8', newline='\n')
print(OUT.name, len(tpl), 'ký tự ·', len(goi), 'gói Hòn Thơm ·', len(seed), 'bài nạp nội dung')

# ---- Snippet 2: CMS gọn (admin) ----
cms = (ROOT / 'wp' / 'cms-template.php').read_text(encoding='utf-8')
css_admin = (ROOT / 'wp' / 'admin-cms-clean.css').read_text(encoding='utf-8').rstrip('\n')
assert '\nRTCMS' not in css_admin and cms.count('\n/*CSS*/\n') == 1
cms = cms.replace('\n/*CSS*/\n', '\n' + css_admin + '\n')
(ROOT / 'wp' / 'wpcode-cms-gon.php').write_text(cms, encoding='utf-8', newline='\n')
print('wpcode-cms-gon.php', len(cms), 'ký tự')
