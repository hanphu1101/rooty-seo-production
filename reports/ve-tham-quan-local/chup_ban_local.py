"""Chụp bản xem thử giao diện vé mới (?giao_dien=moi) của 55 trang về máy → ve-tham-quan-local/ban-chup/.

Chỉ để xem trên máy: link giữa các trang vé trỏ sang file local, ảnh / CSS / JS của theme vẫn tải từ rootytrip.com.
Nút thanh toán không chạy ở bản local (cần máy chủ web). Chạy: python -X utf8 reports/ve-tham-quan-local/chup_ban_local.py
"""
import re
import urllib.request
from pathlib import Path

GOC = 'https://rootytrip.com'
UA = {'User-Agent': 'Mozilla/5.0'}
OUT = Path(__file__).parent / 'ban-chup'
VN = ['/ve-tham-quan/', '/san-pham/ve-cap-treo-hon-thom/', '/san-pham/ve-vinwonders-phu-quoc/', '/san-pham/ve-vinpearl-safari-phu-quoc/',
      '/san-pham/ve-symphony-of-the-sea/', '/san-pham/ve-grand-world-phu-quoc/', '/san-pham/ve-di-bo-duoi-day-bien-seawalker/',
      '/san-pham/ve-kiss-of-the-sea/', '/san-pham/ve-cau-hon-phu-quoc/', '/san-pham/ve-sunset-sanato-beach-club/']


def get(u):
    return urllib.request.urlopen(urllib.request.Request(u, headers=UA), timeout=90).read().decode('utf-8', 'replace')


def ten_file(path):
    """/en/product/x/ → en/x.html ; /san-pham/x/ → vi/x.html ; /ve-tham-quan/ → vi/index.html"""
    p = path.strip('/').split('/')
    ngu = p[0] if p[0] in ('en', 'ko', 'zh-hans', 'ru', 'ja') else 'vi'
    if ngu != 'vi':
        p = p[1:]
    return f'{ngu}/index.html' if len(p) == 1 and p[0] not in ('san-pham', 'product') and ngu == 'vi' or len(p) == 1 and ngu != 'vi' \
        else f'{ngu}/{p[-1]}.html'


def dung_css_local(h):
    """Thay CSS + JS giao diện vé in sẵn trong trang (snippet #87722) bằng assets/ticket.css, assets/ticket.js trong máy
    → bản local phản ánh giao diện đang sửa."""
    css = (Path(__file__).parent / 'assets' / 'ticket.css').read_text(encoding='utf-8')
    js = (Path(__file__).parent / 'assets' / 'ticket.js').read_text(encoding='utf-8')
    h = re.sub(r'(<style id="rt-ticket-css">).*?(</style>)', lambda m: m.group(1) + '\n' + css + '\n' + m.group(2), h, count=1, flags=re.S)
    return re.sub(r'(<script id="rt-ticket-js">).*?(</script>)', lambda m: m.group(1) + '\n' + js + '\n' + m.group(2), h, count=1, flags=re.S)


if __name__ == '__main__' and len(__import__('sys').argv) > 1 and __import__('sys').argv[1] == '--chi-css':
    # Chỉ áp lại CSS local cho các trang đã chụp (không tải lại từ web)
    n = 0
    for f in OUT.rglob('*.html'):
        t = f.read_text(encoding='utf-8')
        m = dung_css_local(t)
        if m != t:
            f.write_text(m, encoding='utf-8')
            n += 1
    print(n, 'trang đã áp CSS local')
    raise SystemExit


# 1. Danh sách 55 trang (bản Việt + bản dịch theo hreflang)
trang = []
for path in VN:
    h = get(GOC + path + '?giao_dien=moi')
    trang.append(path)
    trang += [re.sub(r'^https://rootytrip\.com', '', u) for u in re.findall(r'hreflang="(?:en|ko|zh|ru|ja)" href="([^"]+)"', h)]
ban_do = {p: ten_file(p) for p in trang}

# 2. Tải từng trang, đổi link nội bộ sang file local
for path, f in ban_do.items():
    h = get(GOC + path + '?giao_dien=moi')
    ra = OUT / f
    ra.parent.mkdir(parents=True, exist_ok=True)
    sau = '../' if '/' in f else ''

    def doi(m):
        url = m.group(2)
        p = re.sub(r'^https://rootytrip\.com', '', url).split('?')[0].split('#')[0]
        if p in ban_do:
            return m.group(1) + sau + ban_do[p] + m.group(3)
        if url.startswith('/') and not url.startswith('//'):
            return m.group(1) + GOC + url + m.group(3)
        return m.group(0)

    h = re.sub(r'(href=")([^"]+)(")', doi, h)
    h = re.sub(r'((?:src|srcset|data-src)=")(/(?!/)[^"]*)(")', lambda m: m.group(1) + GOC + m.group(2) + m.group(3), h)
    h = dung_css_local(h)
    ra.write_text(h, encoding='utf-8')
    print(f, len(h))

# 3. Trang mục lục
nhom = {}
for path, f in ban_do.items():
    nhom.setdefault(f.split('/')[0], []).append((path, f))
li = ''.join(f'<h2>{n.upper()}</h2><ul>' + ''.join(f'<li><a href="{f}">{p}</a></li>' for p, f in ds) + '</ul>' for n, ds in nhom.items())
(OUT / 'index.html').write_text('<!doctype html><meta charset="utf-8"><title>Vé tham quan — bản local</title>'
                                '<style>body{font:15px system-ui;max-width:860px;margin:24px auto;padding:0 16px}a{color:#1B4D3E}</style>'
                                f'<h1>Vé tham quan — giao diện mới (bản local, {len(ban_do)} trang)</h1>'
                                '<p>Chụp từ link xem thử ?giao_dien=moi. Ảnh, CSS, JS của theme tải từ rootytrip.com; nút thanh toán không chạy ở bản local.</p>'
                                + li, encoding='utf-8')
print(len(ban_do), 'trang →', OUT)
