"""Bản local 2 trang mới theo demo webrootytripcom.netlify.app: Tour đoàn (/tour-doan-phu-quoc/) và Dịch vụ (/dich-vu/).

Nguồn (_nguon/): thân trang demo đã dựng xong (DOM sau khi JS chạy), CSS do Tailwind CDN sinh ra, JS của trang,
và khung header/footer thật của rootytrip.com (shell.html = /tour-doan-phu-quoc/ đang chạy).
Ghép: thân demo bọc trong <div class="rt-v2">, CSS demo chỉ áp trong .rt-v2 (không đụng header/footer theme),
đổi màu demo sang bộ màu mới (xanh ngọc · vàng · hồng cam) và chỉ dùng chữ Be Vietnam Pro.
Chạy: python -X utf8 reports/trang-moi-local/build_local.py → reports/trang-moi-local/<trang>/index.html
"""
import re
from pathlib import Path

ROOT = Path(__file__).parent
SRC = ROOT / '_nguon'
SCOPE = '.rt-v2'

# Màu demo → bộ màu mới (chị Hân chốt 09/12/2026)
MAU = {
    '#32685b': '#0d9488', '#254f45': '#0f766e', '#1e6b5d': '#0d9488', '#165247': '#0f766e',
    '#edf5f3': '#e6f6f4', '#c2ddd6': '#bfe6e0', '#e8f3f1': '#e6f6f4',
    '#ea580c': '#f97316', '#e16516': '#f97316', '#e65c00': '#ea580c', '#fff3eb': '#fff1e6',
}


# Liên hệ chuẩn + gỡ cam kết không có nguồn (CLAUDE.md 30/11 & 08/12/2026)
SUA_CHU = [
    ('Suối Mây, Dương Tơ, TP. Phú Quốc, Kiên Giang', '191 Trần Hưng Đạo, KP Cửa Lấp, Đặc khu Phú Quốc, An Giang'),
    ('0983.267.889', '088.606.8886'), ('0983267889', '0886068886'), ('0983xxxxxx', '09xxxxxxxx'),
    ('0339062222', '0886068886'), ('0339 062 222', '088.606.8886'), ('0933555222', '0886068886'),
    ('0933 555 222', '088.606.8886'), ('0936828328', '0886068886'), ('0936 828 328', '088.606.8886'),
    (' (24/7)', ''), ('Hotline / Zalo 24/7', 'Hotline / Zalo'), ('Xử Lý Sự Cố 24/7', 'Xử Lý Sự Cố Tại Chỗ'),
    ('Hỗ trợ bản địa 24/7', 'Hỗ trợ bản địa'), ('Rooty Trip 24/7.', 'Rooty Trip.'), ('Phú Quốc 24/7', 'Phú Quốc'),
    ('đổi giờ bay 24/7', 'đổi giờ bay'), ('Xe điện nội khu 24/7', 'Xe điện nội khu'),
    ('MICE Số 1 Tại Phú Quốc', 'MICE Tại Phú Quốc'), ('Lựa chọn số 1 Gia đình', 'Hợp gia đình'),
    ('Giá tốt nhất phân khúc 5*', 'Phân khúc 5*'),
    # Đặt xe phải chờ Rooty xác nhận (chị Hân 09/12/2026): demo báo «đã lên lịch điều xe» + mã ngẫu nhiên → đổi thành gửi yêu cầu
    ('Xác Nhận Đặt Xe Ngay', 'Gửi Yêu Cầu Đặt Xe'),
    ('Xác Nhận Đặt Xe / Cano', 'Yêu Cầu Đặt Xe / Cano'),
    ('Hoàn Tất Đặt Xe Ngay', 'Gửi Yêu Cầu – Chờ Rooty Xác Nhận'),
    ('Tổng cước trọn gói:', 'Cước tạm tính:'),
    ('Đã Lên Lịch Điều Xe Thành Công!', 'Đã Gửi Yêu Cầu Đặt Xe'),
    ('<p class="text-xs text-slate-600">Mã điều xe: <strong class="text-brand-green">${code}</strong> &bull; Khách hàng: <strong>${guestName}</strong></p>',
     '<p class="text-xs text-slate-600">Khách hàng: <strong>${guestName}</strong></p>'),
    ('Đội điều hành xe Rooty Trip tại Phú Quốc sẽ gửi thông tin biển số xe và số điện thoại tài xế qua Zalo trước giờ đón.',
     'Yêu cầu này <strong>chưa phải xác nhận đặt xe</strong>. Rooty Trip sẽ kiểm tra xe trống, gọi hoặc nhắn Zalo '
     'xác nhận giá và giờ đón; chuyến xe chỉ được giữ khi Rooty đã xác nhận. Thông tin tài xế gửi sau khi xác nhận.'),
]


def sua_chu(s):
    for a, b in SUA_CHU:
        s = s.replace(a, b)
    return s


def hex_rgb(h):
    h = h.lstrip('#')
    return tuple(int(h[i:i + 2], 16) for i in (0, 2, 4))


def doi_mau(s):
    for a, b in MAU.items():
        s = re.sub(re.escape(a) + r'(?![0-9a-f])', b, s, flags=re.I)
        ra, rb = hex_rgb(a), hex_rgb(b)
        s = s.replace('rgb(%d %d %d' % ra, 'rgb(%d %d %d' % rb).replace('rgba(%d,%d,%d' % ra, 'rgba(%d,%d,%d' % rb)
        s = s.replace('rgb(%d, %d, %d' % ra, 'rgb(%d, %d, %d' % rb)
    return s


def scope_sel(sel):
    out = []
    for s in sel.split(','):
        s = s.strip()
        if not s:
            continue
        if re.match(r'^(html|body|:root|:host)\b', s):
            s = re.sub(r'^(html|body|:root|:host)', SCOPE, s)
            out.append(s)
        elif s.startswith(SCOPE):
            out.append(s)
        else:
            out.append(f'{SCOPE} {s}')
    return ', '.join(out)


def scope_css(css):
    css = re.sub(r'/\*.*?\*/', '', css, flags=re.S)
    out, i, n = [], 0, len(css)

    def doc(i, chua_keyframes=False):
        buf = []
        while i < n:
            j, k = css.find('{', i), css.find('}', i)
            if k != -1 and (j == -1 or k < j):
                return ''.join(buf), k + 1
            if j == -1:
                break
            sel = css[i:j].strip()
            if sel.startswith('@'):
                kf = bool(re.match(r'@(-webkit-)?keyframes', sel))
                if re.match(r'@(media|supports|layer|container)', sel) or kf:
                    inner, i = doc(j + 1, kf)
                    buf.append(f'{sel}{{{inner}}}')
                    continue
                # @font-face, @property…: giữ nguyên
                d, p = 1, j + 1
                while p < n and d:
                    d += {'{': 1, '}': -1}.get(css[p], 0)
                    p += 1
                buf.append(css[i:p])
                i = p
                continue
            k = css.find('}', j)
            body = css[j + 1:k]
            buf.append(f'{sel if chua_keyframes else scope_sel(sel)}{{{body}}}')
            i = k + 1
        return ''.join(buf), n

    res, _ = doc(0)
    # Theme đặt html{font-size:10px} → rem của Tailwind (gốc 16px) bị thu nhỏ: đổi rem → px
    res = re.sub(r'(?<![\w.-])(-?\d*\.?\d+)rem', lambda m: f'{float(m.group(1)) * 16:g}px', res)
    return res


def lam(ten, ma, duong_dan, tieu_de, them_link):
    css = (SRC / f'{ma}.css').read_text(encoding='utf-8')
    tw = SRC / f'{ma}.tw.css'
    if tw.exists():
        # CSS Tailwind sinh cho mọi lớp có trong thân + JS demo (cả các tab/modal chưa mở lúc chụp) — đặt trước để CSS riêng của demo thắng
        css = tw.read_text(encoding='utf-8') + '\n' + css
    css = css.replace('"Plus Jakarta Sans",', '').replace("'Plus Jakarta Sans',", '').replace('Plus Jakarta Sans', 'Be Vietnam Pro')
    css = doi_mau(scope_css(css))
    body = (SRC / f'{ma}.body.html').read_text(encoding='utf-8')
    body = sua_chu(doi_mau(body).replace('font-heading', 'font-sans'))
    js = (SRC / f'{ma}.js').read_text(encoding='utf-8')
    js = re.sub(r'tailwind\.config\s*=', 'window.__tailwindConfig =', js)
    js = sua_chu(doi_mau(js))
    if 'RootyLocale' in js:
        # Demo nạp /assets/locale-settings.js (đổi tiền tệ); bản local chỉ hiển thị VND
        js = ("window.RootyLocale = window.RootyLocale || { currency: 'VND', setCurrency: function () {},\n"
              "  label: function () { return 'VND (₫)'; },\n"
              "  money: function (v) { return Math.round(v).toLocaleString('vi-VN') + '₫'; } };\n") + js
    shell = (SRC / 'shell.html').read_text(encoding='utf-8')
    dau = shell.index('<header class="header ')
    dau = shell.index('</header>', dau) + len('</header>')
    cuoi = shell.index('<footer class="RT o3c">')
    an = (f'{SCOPE} > div.bg-rooty-ocean:first-child, {SCOPE} > div:first-child.text-xs, {SCOPE} #navbar, {SCOPE} .rt-site-footer,'
          f'{SCOPE} > .fixed.bottom-5.right-5, {SCOPE} > header > div:first-child.bg-brand-green,'
          f'{SCOPE} button[onclick^="openBannerMediaModal"] {{ display: none !important; }}\n'
          # Thanh mục Dịch vụ của demo: không dính đầu trang (header theme đã sticky) → nằm ngay dưới header theme
          f'{SCOPE} > header.sticky {{ position: relative; z-index: 5; }}\n'
          f'{SCOPE} {{ font-family: "Be Vietnam Pro", system-ui, sans-serif; }}\n'
          f'{SCOPE} :is(button, input, select, textarea) {{ font-family: inherit; }}\n')
    khoi = (f'\n<!-- ===== Trang mới (bản local, demo netlify) ===== -->\n'
            f'<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,400&display=swap" rel="stylesheet">\n'
            + them_link +
            f'<style id="rt-v2-css">\n{css}\n{an}</style>\n<div class="rt-v2">\n{body}\n</div>\n'
            f'<script id="rt-v2-js">\n{js}\n</script>\n')
    html = shell[:dau] + khoi + shell[cuoi:]
    html = re.sub(r'<title>.*?</title>', f'<title>{tieu_de} (bản local)</title>', html, count=1, flags=re.S)
    ra = ROOT / ten / 'index.html'
    ra.parent.mkdir(exist_ok=True)
    ra.write_text(html, encoding='utf-8')
    print(ra.relative_to(ROOT), len(html), 'ký tự · CSS', len(css))


lam('tour-doan-phu-quoc', 'doan', '/tour-doan-phu-quoc/', 'Tour Doanh Nghiệp Phú Quốc',
    '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">\n')
lam('dich-vu', 'dichvu', '/dich-vu/', 'Dịch Vụ Du Lịch Rooty Trip Phú Quốc',
    '<script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>\n')
(ROOT / 'index.html').write_text('<!doctype html><meta charset="utf-8"><title>Trang mới — bản local</title>'
                                 '<style>body{font:16px system-ui;margin:32px}a{color:#0d9488}</style>'
                                 '<h1>Trang mới theo demo — bản local</h1><ul>'
                                 '<li><a href="tour-doan-phu-quoc/">Tour đoàn (/tour-doan-phu-quoc/)</a></li>'
                                 '<li><a href="dich-vu/">Dịch vụ (/dich-vu/ — trang mới)</a></li></ul>', encoding='utf-8')
