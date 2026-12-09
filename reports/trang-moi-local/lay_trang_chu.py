"""Dữ liệu thật cho trang chủ mới (bản local theo demo netlify) → _nguon/trang-chu.json.

Nguồn (không bịa giá / lời khách / số liệu):
- Tour trong ngày, tour trọn gói, combo, báo chí, đối tác: trang chủ rootytrip.com đang chạy (_nguon/shell-home.html,
  tải lại bằng --tai). Tên, giá, ảnh, link, giờ tour, điểm nổi bật lấy đúng như trang sản phẩm đang bán.
- Vé tham quan: bản chụp giao diện vé mới (ve-tham-quan-local/ban-chup/vi/index.html) — giá «chỉ từ» theo bảng giá Sun World /
  Vinpearl, cập nhật 12/2026.
Chạy: python -X utf8 reports/trang-moi-local/lay_trang_chu.py [--tai]
"""
import html
import json
import re
import sys
import urllib.request
from pathlib import Path

ROOT = Path(__file__).parent
SRC = ROOT / '_nguon'
GOC = 'https://rootytrip.com'

if '--tai' in sys.argv:
    req = urllib.request.Request(GOC + '/', headers={'User-Agent': 'Mozilla/5.0'})
    (SRC / 'shell-home.html').write_bytes(urllib.request.urlopen(req, timeout=90).read())
h = (SRC / 'shell-home.html').read_text(encoding='utf-8')


def sach(s):
    return re.sub(r'\s+', ' ', html.unescape(re.sub(r'<[^>]+>', ' ', s))).strip()


def vung(tieu_de, sau=''):
    """Đoạn HTML từ tiêu đề H2 chứa `tieu_de` đến H2 kế tiếp."""
    i = h.index('</h2>', h.index(tieu_de, h.index('</header>')))
    n = h.find('<h2', i)
    return h[i: n if n > 0 else len(h)]


def gia(s):
    return int(s.replace(',', '').replace('.', ''))


def san_pham(doan):
    ra = []
    ten = list(re.finditer(r'<h3 class="pro-name[^"]*">\s*<a href="([^"]+)">(.*?)</a>', doan, re.S))
    for i, m in enumerate(ten):
        dau = ten[i - 1].end() if i else 0
        cuoi = ten[i + 1].start() if i + 1 < len(ten) else len(doan)
        truoc, sau = doan[dau:m.start()], doan[m.end():cuoi]
        anh = re.findall(r'data-lazy-src="(https://rootytrip\.com/wp-content/uploads/[^"]+)"', truoc)
        gias = re.findall(r'<p class="price\s*(old)?\s*">.*?&nbsp;([\d,]+)', sau, re.S)
        cu = [gia(g) for o, g in gias if o]
        moi = [gia(g) for o, g in gias if not o]
        gio = re.search(r'\d{1,2}:\d{2}\s*[AP]M\s*-\s*\d{1,2}:\d{2}\s*[AP]M', sau)
        # Nhãn góc (Best Seller, CT7…) và các dòng nổi bật nằm sau khối giá
        than = re.sub(r'<!--.*?-->', '', sau, flags=re.S)
        dong = [sach(x) for x in re.findall(r'<(?:li|p)[^>]*>(.*?)</(?:li|p)>', than, re.S)]
        dong = [x for x in dong if x and not re.match(r'^(đ|\d|[\d,]+$)', x) and 'đánh giá' not in x and not re.search(r'[AP]M', x)]
        ra.append({
            'name': sach(m.group(2)), 'url': m.group(1), 'img': anh[-1] if anh else '',
            'old': cu[0] if cu else 0, 'price': moi[0] if moi else (cu[0] if cu else 0),
            'time': gio.group().replace(' ', '') if gio else '', 'items': dong[:6],
        })
    return ra


def bao_chi():
    """Bài báo thật (tiêu đề, mô tả, link bài gốc) + logo các báo trong mục «Báo chí viết về Rooty Trip»."""
    doan = vung('Báo chí viết về')
    bai = []
    for the in re.split(r'(?=<div class="paper-wrap">)', doan)[1:]:
        tieu = re.search(r'<h3 class="paper-name">(.*?)</h3>', the, re.S)
        mo = re.search(r'<p class="paper-des">(.*?)</p>', the, re.S)
        link = re.search(r'class="btn-show[^"]*"', the) and re.search(r'href="(https?://[^"]+)"[^>]*class="btn-show', the)
        anh = re.findall(r'data-lazy-src="([^"]+)"', the)
        if tieu and link:
            bai.append({'title': sach(tieu.group(1)), 'desc': sach(mo.group(1)) if mo else '', 'url': link.group(1), 'img': anh[0] if anh else ''})
    logo = [{'img': s, 'alt': html.unescape(a)} for a, s in
            re.findall(r'<div class="paper-logo">\s*<img[^>]*alt="([^"]*)"[^>]*data-lazy-src="([^"]+)"', doan)]
    return bai, logo


def doi_tac():
    doan = vung('Đối tác')
    anh = re.findall(r'<img[^>]*?(?:data-lazy-src|src)="(https://rootytrip\.com/wp-content/uploads/[^"]+)"[^>]*?alt="([^"]*)"', doan)
    anh += [(s, a) for a, s in re.findall(r'<img[^>]*?alt="([^"]*)"[^>]*?(?:data-lazy-src|src)="(https://rootytrip\.com/wp-content/uploads/[^"]+)"', doan)]
    thay, ra = set(), []
    for s, a in anh:
        # chỉ logo đối tác trong carousel (bỏ logo Rooty, ảnh footer: thẻ thanh toán, mã QR, Bộ Công Thương, popup)
        if s not in thay and re.search(r'/logo-(?!cong-ty-rooty|bo-cong-thuong)', s):
            thay.add(s)
            ra.append({'img': s, 'alt': html.unescape(a)})
    return ra


def ve():
    f = ROOT.parent / 've-tham-quan-local' / 'ban-chup' / 'vi' / 'index.html'
    t = f.read_text(encoding='utf-8')
    ra = []
    for li in re.findall(r'<li data-order[^>]*>(.*?)</li>', t, re.S)[:6]:
        href = re.search(r'href="\.\./vi/([^"]+)\.html"', li).group(1)
        ra.append({
            'name': sach(re.search(r'<h2>(.*?)</h2>', li, re.S).group(1)),
            'url': f'{GOC}/san-pham/{href}/',
            'img': re.search(r'<img[^>]*src="([^"]+)"', li).group(1),
            'region': sach(re.search(r'<span class="rt-badge">(.*?)</span>(?=<span|</div>)', li, re.S).group(1)),
            'cat': sach(re.search(r'<p class="rt-cat">(.*?)</p>', li, re.S).group(1)),
            'perk': sach(re.search(r'<p class="rt-perk">(.*?)</p>', li, re.S).group(1)).lstrip('✓ '),
            'price': gia(re.search(r'<strong>([\d.]+) đ</strong>', li).group(1)),
        })
    return ra


def bai_viet():
    """Bài «Kinh nghiệm du lịch Phú Quốc» (Cùng đọc) đang hiện trên trang chủ."""
    doan = vung('Kinh nghiệm du lịch Phú Quốc')
    ra = []
    for the in re.split(r'(?=<div class="rev-wrap">)', doan)[1:]:
        ten = re.search(r'<h3 class="rev-name">\s*<a href="([^"]+)">(.*?)</a>', the, re.S)
        mo = re.search(r'<p class="rev-des">(.*?)</p>', the, re.S)
        anh = re.findall(r'data-lazy-src="([^"]+)"', the)
        if ten:
            ra.append({'title': sach(ten.group(2)), 'url': ten.group(1), 'img': anh[0] if anh else '',
                       'desc': re.sub(r'\s*\[…\]$', '…', sach(mo.group(1))) if mo else ''})
    return ra


def banner():
    """5 banner trang chủ: ảnh máy tính + điện thoại + link (banner đã có chữ thiết kế sẵn)."""
    a = h.index('class="home-banner')
    doan = re.sub(r'<style.*?</style>', '', h[a:h.index('Hoàn hủy miễn phí', a)], flags=re.S)
    ra = []
    for sl in re.split(r'<div class="swiper-slide', doan)[1:]:
        anh = list(dict.fromkeys(re.findall(r'https://rootytrip\.com/wp-content/uploads/[^"\' ,)]+', sl)))
        mob = [u for u in anh if 'mobile' in u or u.endswith('banner-cuoi-nam.png')]
        desk = [u for u in anh if u not in mob and '/as-icon' not in u]
        link = re.findall(r'href="(https://rootytrip\.com/[^"]+)"', sl)
        ra.append({'desk': desk[0] if desk else '', 'mob': mob[0] if mob else (desk[0] if desk else ''), 'url': link[0] if link else ''})
    return ra


def cam_ket():
    """4 cam kết dưới banner (icon + tiêu đề + dòng phụ)."""
    a = h.index('Hoàn hủy miễn phí')
    doan = h[h.rfind('as-icon-1', 0, a) - 600: h.index('Khám Phá Phú Quốc Cuối Năm', a)]
    ra = []
    for the in re.split(r'(?=<img[^>]+(?:as-icon|icon-uu-dai))', doan)[1:]:
        anh = re.search(r'(?:data-lazy-src|src)="(https://rootytrip\.com/wp-content/uploads/[^"]+)"', the)
        chu = [x for x in (sach(t) for t in re.split(r'<br\s*/?>|</p>|</h\d>|</span>', the)) if x]
        if anh and chu:
            tieu, phu = chu[0], ' '.join(chu[1:])
            if '(' in tieu:  # «Quà tặng trải nghiệm (những khoảnh khắc…» nằm chung một dòng
                tieu, them = tieu.split('(', 1)
                phu = them + ' ' + phu
            ra.append({'icon': anh.group(1), 'title': tieu.strip(), 'sub': phu.strip('() ')})
    return ra[:4]


def doi_tac_chu():
    """Đoạn giới thiệu đối tác (bỏ cụm so sánh «uy tín và lớn nhất» — không có cách chấm công khai)."""
    m = re.search(r'<p>(Không chỉ là đơn vị tổ chức tour[^<]+)</p>', h)
    if not m:
        return ''
    t = sach(m.group(1))
    return re.sub(r'^Không chỉ là đơn vị tổ chức tour uy tín và lớn nhất Phú Quốc\.\s*Rooty Trip còn là top những công ty bán phòng khách sạn lớn nhất tại Phú Quốc\.\s*', '', t)


def gioi_thieu():
    m = re.search(r'(Qua hơn 8 năm hoạt động[^<]+)', h)
    return sach(m.group(1)) if m else ''


def danh_gia():
    """Ảnh chụp đánh giá thật của khách (mục «Cảm nhận của khách hàng về Rooty Trip»)."""
    return list(dict.fromkeys(re.findall(r'https://rootytrip\.com/wp-content/uploads/[^"\' ]*danh-gia-khach-hang-\d+\.webp', vung('Cảm nhận của khách hàng'))))


def dia_diem():
    """«Du lịch Phú Quốc cùng Rooty Trip» — ảnh + tên địa điểm trong tour."""
    i = h.index('Những địa điểm tham quan')
    doan = h[i: h.index('<h2', i)]
    ra = []
    for anh, ten in re.findall(r'data-lazy-src="(https://rootytrip\.com/wp-content/uploads/[^"]+)".*?<(?:h3|p|span)[^>]*>\s*([^<]{3,80}?)\s*</', doan, re.S):
        if not any(x['img'] == anh for x in ra):
            ra.append({'img': re.sub(r'-\d+x\d+(\.\w+)$', r'\1', anh), 'title': sach(ten).replace('Sunset Tow ', 'Sunset Town ')})
    return ra


def doi_ngu():
    i = h.index('cùng HDV bản địa')
    doan = h[i: h.index('<h2', i)]
    ra = []
    for anh, ten, mo in re.findall(r'data-lazy-src="(https://rootytrip\.com/wp-content/uploads/[^"]+)".*?<h3[^>]*>(.*?)</h3>\s*<p[^>]*>(.*?)</p>', doan, re.S):
        ra.append({'img': anh, 'title': sach(ten), 'desc': sach(mo)})
    return ra


def tour_ngay_tat_ca():
    """Toàn bộ tour trên trang danh mục /tour-phu-quoc-trong-ngay/ (tải lại bằng --tai)."""
    f = SRC / 'shell-tour-ngay.html'
    if '--tai' in sys.argv:
        req = urllib.request.Request(GOC + '/tour-phu-quoc-trong-ngay/', headers={'User-Agent': 'Mozilla/5.0'})
        f.write_bytes(urllib.request.urlopen(req, timeout=90).read())
    t = f.read_text(encoding='utf-8')
    ds = san_pham(t[t.index('</header>'): t.index('<footer class="RT o3c">')])
    thay, ra = set(), []
    for p in ds:
        if p['url'] not in thay:
            thay.add(p['url'])
            ra.append(p)
    return ra


bai_bao, logo_bao = bao_chi()
du_lieu = {
    'nguon': 'rootytrip.com (trang chủ đang chạy) + giao diện vé mới (12/2026)',
    'day': san_pham(vung('Tour trong ngày')),
    'package': san_pham(vung('Tour trọn gói')),
    'combo': san_pham(vung('Combo nghỉ dưỡng')),
    'tickets': ve(),
    'press': bai_bao,
    'press_logos': logo_bao,
    'partners': doi_tac(),
    'blog': bai_viet(),
    'banners': banner(),
    'usp': cam_ket(),
    'intro': gioi_thieu(),
    'reviews': danh_gia(),
    'places': dia_diem(),
    'team': doi_ngu(),
    'partners_text': doi_tac_chu(),
    # Đánh giá Google Maps (chép tay từ Google Maps, có ngày lấy) — chị Hân 09/12/2026: «phần đánh giá lấy trên Google Map»
    'day_all': tour_ngay_tat_ca(),
    # Tour trọn gói & combo (lay_tron_goi.py): tên, giá, ảnh, lịch trình từ web; giá ghép CT7–CT10 theo wiki 03.2
    'tron_goi': json.loads((SRC / 'tron-goi.json').read_text(encoding='utf-8')),
    # Chi tiết tour mẫu: tour 3 đảo (mã G4) — nội dung trang tour + giá/chính sách wiki 02.1 (chép tay, có nguồn trong file)
    'tour_g4': json.loads((SRC / 'tour-g4.json').read_text(encoding='utf-8')),
    'google': json.loads((SRC / 'danh-gia-google.json').read_text(encoding='utf-8')),
}
(SRC / 'trang-chu.json').write_text(json.dumps(du_lieu, ensure_ascii=False, indent=1), encoding='utf-8')
print({k: len(v) for k, v in du_lieu.items() if isinstance(v, list)})
