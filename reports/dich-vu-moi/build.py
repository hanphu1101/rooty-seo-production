"""Dựng snippet WPCode «Rooty · Trang Dịch vụ giao diện mới» (riêng) từ bản local đã duyệt (reports/trang-moi-local/dich-vu/).

Chạy: python -X utf8 reports/dich-vu-moi/build.py
Ra:   reports/dich-vu-moi/wpcode-dich-vu.php (WPCode · PHP Snippet · Run Everywhere)

Lấy từ bản local (đã áp chốt 09/12/2026: không giá mẫu, không PNR giả, khách sạn từ wiki, đặt = gửi yêu cầu):
- CSS «rt-v2» (đã gói trong .rt-v2), thân trang, JS trang (danh sách khách sạn đổi sang dữ liệu CMS: window.RT_DV_KS).
- chu-toi.js (bộ màu), chon-dep.js (bảng xổ), lich-dep.js (lịch), unified-search.css + phần «Trang Dịch vụ» của unified-search.js.
Header / footer là của theme (get_header / get_footer), không dùng thanh menu của bản local.
"""
import re
from pathlib import Path

D = Path(__file__).resolve().parent
L = D.parent / 'trang-moi-local'
N = L / '_nguon'
h = (L / 'dich-vu' / 'index.html').read_text(encoding='utf-8')

css = re.search(r'<style id="rt-v2-css">\n?(.*?)</style>', h, re.S).group(1)
js = re.search(r'<script id="rt-v2-js">\n?(.*?)</script>', h, re.S).group(1)
lucide = re.search(r'<script src="https://unpkg\.com/lucide@[^"]+"></script>', h).group(0)
i = h.index('<div class="rt-v2">')
d, pos = 0, i
for m in re.finditer(r'<(/?)div\b[^>]*>', h[i:]):
    d += -1 if m.group(1) else 1
    if not d:
        pos = i + m.end()
        break
body = h[i:pos]
# Phần mẫu đang ẩn bằng CSS nhưng vẫn nằm trong mã (Google đọc được) → bỏ hẳn: thanh menu riêng của mẫu («Đại lý cấp 1…»),
# khối combo giảm 25% (chốt 09/12: ẩn), nút «Tùy chỉnh ảnh Banner» (công cụ của mẫu)
# Thanh mục «Tổng quan / Khách sạn / Vé máy bay / Thuê xe» của mẫu: giữ (chị Hân 26/12/2026 «làm giống mẫu»; header web chưa có menu xổ Dịch vụ),
# bỏ dải trên cùng «Đại lý cấp 1 … · Tiền tệ hiển thị» (chốt 09/12: gỡ «đại lý cấp 1», chỉ VND)
body, n = re.subn(r'<div class="bg-brand-green text-white text-xs py-1\.5 px-4">.*?(?=<!-- Main Navigation Bar -->)', '', body, count=1, flags=re.S)
assert n == 1
body = re.sub(r'<section(?:(?!<section).)*?openComboBookingModal.*?</section>', '', body, flags=re.S)
body = re.sub(r'<button[^>]*openBannerMediaModal[^>]*>.*?</button>', '', body, flags=re.S)
# Nội dung trang Tổng quan chụp sẵn trong mã là chữ gốc của mẫu (quỹ sỉ, giá «Từ 1.150.000₫»…) — JS dựng lại bản đã sửa khi tải trang → để trống khung #appContent
i_ = body.index('id="appContent"')
i_ = body.index('>', i_) + 1
d_, j_ = 1, i_
for m_ in re.finditer(r'<(/?)(div|main|section)\b[^>]*>', body[i_:]):
    d_ += -1 if m_.group(1) else 1
    if not d_:
        j_ = i_ + m_.start()
        break
body = body[:i_] + body[j_:]
assert 'cấp 1' not in body and 'openComboBookingModal' not in body and 'quỹ sỉ' not in body and '1.150.000' not in body
for a, b in (('Tất cả khu vực Phú Quốc (8 Resort tiêu biểu)', 'Tất cả khu vực Phú Quốc'),):
    body, js = body.replace(a, b), js.replace(a, b)

# Khách sạn: dữ liệu CMS thay mảng dựng sẵn
a = js.index('var KS = [')
b = js.index('];', a) + 2
js = js[:a] + 'var KS = window.RT_DV_KS || [];' + js[b:]
assert 'var KS = window.RT_DV_KS' in js
# Ảnh khách sạn từ CMS (ô «Ảnh»): có ảnh thì phủ khung, không có giữ khung màu như bản local
a = "'<div class=\"text-center px-4\"><i data-lucide=\"building-2\""
b = "Ảnh khách sạn: đang cập nhật</div></div>' +"
assert js.count(a) == 1 and js.count(b) == 1
js = js.replace(a, "(h.img ? '<img src=\"' + esc(h.img) + '\" alt=\"' + esc(h.name) + '\" loading=\"lazy\" style=\"position:absolute;inset:0;width:100%;height:100%;object-fit:cover\">' : " + a)
js = js.replace(b, "Ảnh khách sạn: đang cập nhật</div></div>') +")
# Nối trang chi tiết khách sạn (chị Hân 28/12/2026): «Giá từ» của trang chi tiết, tên + nút mở trang chi tiết (h.url); chưa có trang chi tiết thì giữ như cũ
for a, b in (
    (r"""'<h3 class="text-lg sm:text-xl font-extrabold text-slate-900 mt-2">' + esc(h.name) + '</h3>' +""",
     r"""'<h3 class="text-lg sm:text-xl font-extrabold text-slate-900 mt-2">' + (h.url ? '<a href="' + esc(h.url) + '" class="hover:text-brand-green">' + esc(h.name) + '</a>' : esc(h.name)) + (h.nhap ? ' <span class="text-[10px] font-bold text-slate-400 align-middle">(trang nháp — chỉ quản trị thấy)</span>' : '') + '</h3>' +"""),
    (r"""'<div><span class="text-xs text-slate-400">Giá phòng theo ngày & hạng phòng</span><div class="text-lg font-black text-brand-orange">Liên hệ báo giá</div></div>' +""",
     r"""(h.gia ? '<div><span class="text-xs text-slate-400">Giá phòng từ</span><div class="text-lg font-black text-brand-orange">' + Number(h.gia).toLocaleString('vi-VN') + 'đ<span class="text-xs font-semibold text-slate-500">/đêm</span></div></div>' : '<div><span class="text-xs text-slate-400">Giá phòng theo ngày & hạng phòng</span><div class="text-lg font-black text-brand-orange">Liên hệ báo giá</div></div>') +"""),
    (r"""'<button onclick="openHotelBookingModal(\'' + h.id + '\')" class="px-5 py-2.5 rounded-xl bg-brand-orange hover:bg-brand-orangeHover text-white font-bold text-xs sm:text-sm shadow-sm transition inline-flex items-center gap-2">' +
          '<i data-lucide="send" class="w-4 h-4"></i> Gửi yêu cầu đặt phòng</button>' +""",
     r"""(h.url ? '<a href="' + esc(h.url) + '" class="px-5 py-2.5 rounded-xl bg-brand-orange hover:bg-brand-orangeHover text-white font-bold text-xs sm:text-sm shadow-sm transition inline-flex items-center gap-2"><i data-lucide="bed-double" class="w-4 h-4"></i> Xem phòng & đặt</a>'
          : '<button onclick="openHotelBookingModal(\'' + h.id + '\')" class="px-5 py-2.5 rounded-xl bg-brand-orange hover:bg-brand-orangeHover text-white font-bold text-xs sm:text-sm shadow-sm transition inline-flex items-center gap-2">' +
          '<i data-lucide="send" class="w-4 h-4"></i> Gửi yêu cầu đặt phòng</button>') +"""),
):
    assert js.count(a) == 1, a[:60]
    js = js.replace(a, b)
# Khách sạn đã có trang chi tiết đủ ảnh + giá lên đầu, rồi mới tới «ưu tiên» và hạng sao
a = "}).sort(function (a, b) { return (b.top - a.top) || (b.stars - a.stars); });"
assert js.count(a) == 1
js = js.replace(a, "}).sort(function (a, b) { var d = function (h) { return (h.img ? 2 : 0) + (h.gia ? 2 : 0) + (h.url ? 1 : 0); }; return (d(b) - d(a)) || (b.top - a.top) || (b.stars - a.stars); });")

# Thuê xe: tuyến / nút / ô chọn lấy theo bảng giá xe công ty (xe.js dựng VEHICLE_PRICING từ CMS) thay cho 2 nhóm viết cứng của mẫu
X = [
    (re.compile(r"const tabs = \[\s*\{ id: 'airport'.*?\];", re.S),
     "const tabs = Object.keys(VEHICLE_PRICING).map(function (k) { return { id: k, label: VEHICLE_PRICING[k].tab || VEHICLE_PRICING[k].label, icon: VEHICLE_PRICING[k].icon || 'car-front' }; });"),
    (re.compile(r"""<option value="airport" \$\{calc\.category === 'airport' \? 'selected' : ''\}>[^<]*</option>\s*<option value="driver" \$\{calc\.category === 'driver' \? 'selected' : ''\}>[^<]*</option>"""),
     "${Object.keys(VEHICLE_PRICING).map(k => `<option value=\"${k}\" ${calc.category === k ? 'selected' : ''}>${VEHICLE_PRICING[k].label}</option>`).join('')}"),
    (re.compile(re.escape("const unitFare = activeRoute.prices[calc.seatType] || Object.values(activeRoute.prices)[0];")),
     "const unitFare = calc.seatType in activeRoute.prices ? activeRoute.prices[calc.seatType] : 0;"),  # ô «Chưa có» = 0 → «Liên hệ báo giá», không lấy giá xe khác
    (re.compile(re.escape("Báo giá trọn gói chính xác không phát sinh")), "Cước tạm tính theo bảng giá xe công ty"),
    (re.compile(re.escape("Chọn tuyến này →")), "Chọn khu đón này →"),
]
X += [(re.compile(re.escape(a_)), b_) for a_, b_ in (("'Khách sạn & Resort (/dich-vu/khach-san)'", "'Khách sạn & Resort'"),
       ("'Vé máy bay (/dich-vu/ve-may-bay)'", "'Vé máy bay'"), ("'Thuê xe (/dich-vu/thue-xe)'", "'Thuê xe'"))]  # breadcrumb «Trang chủ › Dịch vụ › Thuê xe» như bản local
# Khối combo của mẫu (giá 4.290.000đ «giảm 25%» tự đặt) → combo đang bán trên web (combo.js · window.RT_DV_COMBO)
X += [(re.compile(r'<!-- FEATURED COMBO.*?</section>', re.S), '${typeof rtComboHtml === "function" ? rtComboHtml() : ""}')]
for r_, b_ in X:
    js, n = r_.subn(b_, js)
    assert n == 1, r_.pattern[:60]
us = (N / 'unified-search.js').read_text(encoding='utf-8')
dv = us[us.index('/* Trang Dịch vụ: khung tìm'): us.index('/* Breadcrumb «Trang chủ › …»')]
them_js = '\n'.join((N / f).read_text(encoding='utf-8') for f in ('chu-toi.js', 'chon-dep.js', 'lich-dep.js')) + '\n' + dv
them_css = (N / 'unified-search.css').read_text(encoding='utf-8')

s = (D / 'dich-vu.php').read_text(encoding='utf-8')
for k, v in {'/*CSS*/': css.rstrip() + '\n' + them_css.rstrip() + '\n' + (D / 'dich-vu.css').read_text(encoding='utf-8').rstrip() + '\n' + (D.parent / 'mobile-chung' / 'keo.css').read_text(encoding='utf-8').rstrip(),
             '/*BODY*/': body, '/*JS*/': js.rstrip() + '\n' + them_js.rstrip() + '\n' + (D / 've-may-bay.js').read_text(encoding='utf-8').rstrip() + '\n' + (D / 'xe.js').read_text(encoding='utf-8').rstrip() + '\n' + (D / 'combo.js').read_text(encoding='utf-8').rstrip() + chr(10) + (D / 'ks-cuon.js').read_text(encoding='utf-8').rstrip() + chr(10) + (D.parent / 'mobile-chung' / 'keo.js').read_text(encoding='utf-8').rstrip(), '/*GUI*/': (D / 'gui.js').read_text(encoding='utf-8').rstrip(),
             '/*LUCIDE*/': lucide, '/*KSMAU*/': (N / 'khach-san.json').read_text(encoding='utf-8').strip(), '/*XEMAU*/': (D / 'gia-xe-cty-2027.json').read_text(encoding='utf-8').strip()}.items():
    assert s.count(k) == 1 and 'RTDV' not in v, k
    s = s.replace(k, v)
s = s.replace('<?php\n', '', 1)
out = D / 'wpcode-dich-vu.php'
# Bộ màu chung giao diện mới (chị Hân 30/12/2026): giá đỏ hồng, cam → vàng nghệ — reports/mau-chung/mau.py
import sys as _sys, pathlib as _pl
_sys.path.insert(0, str(_pl.Path(__file__).resolve().parents[1] / 'mau-chung'))
from mau import doi_mau
s = doi_mau(s)
out.write_text(s, encoding='utf-8', newline='\n')
print(out.name, len(s), 'ký tự · body', len(body), '· js', len(js))
