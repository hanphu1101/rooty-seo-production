"""Dữ liệu trang Chi tiết tour trong ngày (bản local theo demo) → _nguon/tour-ngay.json.

Nguồn (chị Hân 09/12/2026):
- Nội dung, ảnh, lịch trình, thực đơn, bao gồm, đánh giá: trang tour trên rootytrip.com (_nguon/sp/<slug>.html).
- Giá người lớn tour ghép = giá đang bán trên web (5 tour kèm vé lệch wiki → chị chốt «theo web»).
- Trẻ em, tour riêng theo số khách, ưu đãi, vé đi kèm, phụ thu đón, giảm trừ, cọc/hủy: wiki 02.1–02.8 (bảng giá bán, KHÔNG lấy giá Net).
  Bản xuất wiki (sheet → txt) để ngoài repo vì có cột giá Net; truyền thư mục bằng --wiki <thư mục>.
- Tàu gỗ (wiki không có giá ghép) và Kiss of the Sea (không có trong wiki): giá web, «Rooty xác nhận».
Chạy: python -X utf8 reports/trang-moi-local/lay_tour_ngay.py --wiki <thư mục txt wiki>
"""
import html
import json
import re
import sys
from pathlib import Path

ROOT = Path(__file__).parent
SRC = ROOT / '_nguon'
WIKI = Path(sys.argv[sys.argv.index('--wiki') + 1])

# slug → (file txt wiki, cấu hình theo bảng wiki). ghep_te: giá ghép trẻ em 1m–dưới 1m4 SAU ưu đãi, đã cộng vé trẻ em đi kèm.
# ve: vé đi kèm cộng thêm mỗi khách khi đi tour riêng (giá niêm yết người lớn / trẻ em). vip10: 'tu10' (từ 10 vé) | 'luon' | ''.
CAU_HINH = {
    'tour-cano-3-dao-phu-quoc': ('g4.txt', dict(ma='G4 · V4', g1=100000, g5=150000, ghep_te=350000, ve=[0, 0], vip10='tu10', an=200000, cano=True)),
    'tour-cano-4-dao-cap-treo-1-ngay': ('w_OtTqsHidEhbc8gt3ZytlQ78Cg4d.txt', dict(ma='G2 · V2', g1=100000, g5=150000, ghep_te=325000 - 100000 + 800000, ve=[1070000, 800000], vip10='tu10', an=0, cano=True)),
    'tour-nam-dao-symphony-of-the-sea': ('w_Cg22srYkQhrb3Ltxgn4lxTmGgDf.txt', dict(ma='GLAND5 · VLAND5', g1=50000, g5=50000, ghep_te=400000 - 50000 + 700000, ve=[700000, 700000], vip10='luon', an=240000, an_ten='bữa tối set menu')),
    'tour-rach-vem-kham-pha-bac-dao-phu-quoc': ('w_SgXgsbihUhynWKt0JCnlpwDbgTe.txt', dict(ma='GLAND_RV · VLAND_RV', g1=50000, g5=50000, ghep_te=550000 - 50000, ve=[0, 0], vip10='luon', an=225000)),
    'tour-vinwonders-phu-quoc': ('w_WrlSsQ79hhv9dLt2X2mlfAt9gpf.txt', dict(ma='GLAND_VIN · VLAND_VIN', g1=50000, g5=50000, ghep_te=290000 - 50000 + 930000, ve=[1330000, 930000], vip10='luon', an=0, vip_te_cot=True)),
    'tour-safari-vinwonders-phu-quoc': ('w_WrlSsQ79hhv9dLt2X2mlfAt9gpf.txt', dict(ma='GLAND_VIN_SAF · VLAND_VIN_SAF', g1=50000, g5=50000, ghep_te=290000 - 50000 + 1210000, ve=[1760000, 1210000], vip10='luon', an=0, vip_te_cot=True)),
    'tour-cap-treo-hon-thom-phu-quoc': ('w_TfrLsyAP0hmp6CtmlFjlYh1jgMg.txt', dict(ma='G2CHONTHOM · V2CHONTHOM', g1=100000, g5=150000, ghep_te=225000 - 100000 + 900000, ve=[1150000, 900000], vip10='luon', an=0,
                                         huy=['Hủy tour', 'Miễn phí nếu hủy trước 16h30 ngày trước ngày đi; hủy sau mốc này thu 30% giá trị tour'])),
    'tour-tau-go-phu-quoc-1-ngay': ('w_NLWPsAmuchRPv2tOu9ClVGtigp4.txt', dict(ma='GTAUGO · VTAUGO', g1=0, g5=0, ghep_te=0, ve=[0, 0], vip10='', an=200000, xac_nhan=True, cano=True)),
    'tour-nam-dao-phu-quoc-1-ngay': ('w_U2fFsPi0chFqaOtffqSlQj8Vg8d.txt', dict(ma='GLAND1 · VLAND1', g1=50000, g5=50000, ghep_te=510000 - 50000, ve=[0, 0], vip10='luon', an=140000)),
    'tour-kiss-of-the-sea': ('', dict(ma='Kiss of the Sea', g1=0, g5=0, ghep_te=0, ve=[0, 0], vip10='', an=0, xac_nhan=True)),
}


def so(s):
    return int(re.sub(r'\D', '', s))


def khoi(t, dau):
    """Các dòng của khối bắt đầu bằng `dau` tới khối viết HOA kế tiếp."""
    i = t.find(dau)
    if i < 0:
        return []
    ra = []
    for d in t[i:].split('\n')[1:]:
        if re.match(r'^[A-ZÀ-Ỹ]{2,}(?: [A-ZÀ-Ỹ()]{1,}){1,}', d):
            break
        ra.append(d)
    return ra


def bang_vip(t, te_cot=False):
    """[[từ, đến, giá NL, giá TE|None], …] từ khối GIÁ TOUR/LAND RIÊNG (VIP)."""
    i = t.find('RIÊNG (VIP')
    doan = '\n'.join(khoi(t[i:], t[i:].split('\n')[0]))
    ra = []
    for m in re.finditer(r'(?:Từ )?(\d+)(?:[–-](\d+))? khách[^|]*\|\s*([\d.]+|Điều hành báo giá)(?:\s*\|\s*([\d.]+)(?=\s*\|\s*\d+(?:[–-]\d+)? khách|\s*$))?', doan, re.M):
            a, b, nl, te = m.group(1), m.group(2), m.group(3), m.group(4)
            if not nl[0].isdigit():
                continue
            tu = int(a)
            den = int(b) if b else (999 if m.group(0).startswith('Từ') else tu)
            ra.append([tu, den, so(nl), so(te) if (te and te_cot) else None])
    ra.sort()
    return ra


def phu_thu_don(t):
    ra = []
    for d in khoi(t, 'PHỤ THU ĐÓN NGOÀI KHU VỰC · TOUR GHÉP'):
        p = [x.strip() for x in d.split('|')]
        if p[0] == 'Tour ghép' and 'MIỄN PHÍ' in d:
            return 'mien_phi'
        # «200.000 | / nhóm» → số; «Không phụ thu / Không áp dụng» → 0; ô bỏ trống của bản cũ → bỏ (không đoán)
        if len(p) >= 2 and p[1][:1].isdigit():
            ra.append([p[0], so(p[1])])
        elif len(p) >= 2 and p[1].startswith('Không'):
            ra.append([p[0], 0])
    return ra


def sach(s):
    return re.sub(r'\s+', ' ', re.sub(r'[\x00-\x08\x0b-\x1f]', '', html.unescape(re.sub(r'<[^>]+>', ' ', s)))).strip()


def trang_tour(slug):
    """Trang tour web: chia theo tiêu đề mục (h2.t-title-third / h4.htrinh-title), đọc theo dòng chữ."""
    h = (SRC / 'sp' / f'{slug}.html').read_text(encoding='utf-8')
    m = h[h.index('</header>'): h.index('<footer class="RT o3c">')].split('Đánh giá gần đây')[0]
    m = re.sub(r'<(script|style|svg|noscript)[^>]*>.*?</\1>', '', m, flags=re.S)
    ten = sach(re.search(r'<h1[^>]*>(.*?)</h1>', m, re.S).group(1))

    def dong(x):
        x = re.sub(r'<br\s*/?>', '\n', x)
        x = re.sub(r'</(p|li|h\d|div|ul)>', '\n', x)
        x = re.sub(r'<(strong|b|em|span|a)\b[^>]*>|</(strong|b|em|span|a)>', '', x)
        return [re.sub(r'\s+', ' ', re.sub(r'[\x00-\x08\x0b-\x1f]', '', html.unescape(y))).strip() for y in re.sub(r'<[^>]+>', '\n', x).split('\n') if y.strip()]

    phan = re.split(r'<h[24] class="(?:t-title-third|htrinh-title)[^"]*">', m)
    muc = {}
    for ph in phan[1:]:
        t, _, than = ph.partition('</h')
        muc.setdefault(sach(t), than)
    toan = dong(m)
    dg = next(((toan[i - 1], re.match(r'(\d+) đánh giá$', x).group(1)) for i, x in enumerate(toan)
               if re.match(r'\d+ đánh giá$', x) and re.match(r'^\d(?:[.,]\d)?$', toan[i - 1])), ('', ''))

    def tim(*tu, tru=()):
        for k, v in muc.items():
            kl = k.lower()
            if any(t in kl for t in tu) and not any(t in kl for t in tru):
                return v
        return ''

    def li(u):
        return [sach(x) for x in re.findall(r'<li[^>]*>(.*?)</li>', u, re.S) if sach(x)]

    # Giới thiệu + điểm nổi bật: khối nội dung trước mục đầu tiên
    dau = phan[0]
    gt = re.findall(r'<div class="[^"]*mona-content[^"]*">(.*)', dau, re.S)
    gt = gt[-1] if gt else dau
    tach = re.split(r'(?i)điểm (?:nhấn )?nổi bật[^<]*', gt, maxsplit=1)
    intro = [x for x in dong(re.sub(r'<ul.*?</ul>', '', tach[0], flags=re.S)) if len(x) > 40][:3]
    noi_bat = li(re.search(r'<ul[^>]*>(.*?)</ul>', tach[1], re.S).group(1)) if len(tach) > 1 and '<ul' in tach[1] else []
    if not noi_bat and '<ul' in gt:
        # Trang không có mục «Điểm nổi bật»: danh sách đầu tiên của phần giới thiệu là các điểm nhấn
        noi_bat = li(re.search(r'<ul[^>]*>(.*?)</ul>', gt, re.S).group(1))
    intro = [x for x in intro if not x.startswith(('Cùng với đó', 'Chú ý'))]
    # Bao gồm / không bao gồm
    bg = tim('bao gồm', tru=('không', 'chưa'))
    kbg = tim('không bao gồm', 'chưa bao gồm')
    phan_bg = re.split(r'(?i)(?:tour )?(?:chưa|không) bao gồm', bg, maxsplit=1)
    uls = re.findall(r'<ul[^>]*>(.*?)</ul>', phan_bg[0], re.S)
    included = li(uls[0]) if uls else [x for x in dong(phan_bg[0]) if 4 < len(x) < 140 and not x.endswith(':')][:12]
    kb = kbg or (phan_bg[1] if len(phan_bg) > 1 else '')
    ul_kb = re.findall(r'<ul[^>]*>(.*?)</ul>', kb, re.S)
    excluded = li(ul_kb[0]) if ul_kb else [x for x in dong(kb) if 4 < len(x) < 140][:6]
    excluded = [x for x in excluded if not x.startswith('❌') and 'Giá không áp dụng' not in x][:8]
    menu_h = tim('menu', 'thực đơn')
    ul_mn = re.findall(r'<ul[^>]*>(.*?)</ul>', menu_h, re.S)
    menu = li(ul_mn[0]) if ul_mn else []
    # Lịch trình: dòng giờ → mốc mới; dòng sau là tên mốc; còn lại là mô tả
    lt = dong(tim('lịch trình chi tiết') or tim('lịch trình', tru=('cano',)))
    gio_re = re.compile(r'^(\d{1,2}[:h]\d{2}(?:\s*[–-]\s*\d{1,2}[:h]\d{2})?)\s*(?:[|–:-]\s*(.*))?$')
    buoc = []
    for x in lt:
        g = gio_re.match(x)
        if g:
            buoc.append({'time': g.group(1).replace('h', ':'), 'title': (g.group(2) or '').strip(), 'text': ''})
        elif buoc and not buoc[-1]['title']:
            buoc[-1]['title'] = x
        elif buoc:
            buoc[-1]['text'] = (buoc[-1]['text'] + ' ' + x).strip()
    anh = []
    for alt, u in re.findall(r'<img[^>]*?alt="([^"]*)"[^>]*?data-lazy-src="(https://rootytrip\.com/wp-content/uploads/[^"]+\.(?:jpe?g|png|webp))"', m):
        u = re.sub(r'-\d+x\d+(\.\w+)$', r'\1', u)
        if not re.search(r'icon|logo|gallery-comment|tuyen-duong|danh-gia', u) and u not in [a['img'] for a in anh]:
            anh.append({'img': u, 'cap': html.unescape(alt).strip() or ten})
    def gon(ds):
        ra = []
        for x in ds:
            x = re.sub(r'\s+([.,])', r'\1', re.sub(r'^[:–\-\s]+', '', x)).strip()
            ra.append(x[:1].upper() + x[1:])
        return ra
    included, excluded, menu, noi_bat = gon(included), gon(excluded), gon(menu), gon(noi_bat)
    return dict(name=ten, rating=dg[0], reviews=dg[1], intro=intro, highlights=noi_bat[:7], itinerary=buoc[:14], menu=menu,
                included=included, excluded=excluded, gallery=anh[:6])



du_lieu = {}
web = {p['url'].rstrip('/').split('/')[-1]: p for p in json.loads((SRC / 'trang-chu.json').read_text(encoding='utf-8'))['day_all']}
for slug, (f, ch) in CAU_HINH.items():
    t = (WIKI / f).read_text(encoding='utf-8') if f else ''
    w = web[slug]
    d = trang_tour(slug)
    d.update(ch)
    d.update(slug=slug, url=w['url'], time=w['time'], gia=w['price'], gia_cu=w['old'],
             vip=bang_vip(t, ch.get('vip_te_cot')) if t else [], don=phu_thu_don(t) if t else [])
    du_lieu[slug] = d
(SRC / 'tour-ngay.json').write_text(json.dumps(du_lieu, ensure_ascii=False, indent=1), encoding='utf-8')
for s, d in du_lieu.items():
    print(f"{s[:34]:34} {d['gia']:>8} TE {d['ghep_te']:>8} VIP {len(d['vip']):2} bậc {d['vip'][:1]} đón {len(d['don'])} | "
          f"{len(d['itinerary'])} mốc {len(d['menu'])} món {len(d['included'])}/{len(d['excluded'])} bao gồm {len(d['gallery'])} ảnh ★{d['rating']}({d['reviews']})")
