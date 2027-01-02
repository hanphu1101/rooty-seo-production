"""Dựng snippet WPCode «Rooty · Combo du lịch Phú Quốc giao diện mới» (riêng) từ bản local đã duyệt
(reports/trang-moi-local/combo-du-lich-phu-quoc/index.html), bố cục theo mẫu webrootytripcom.netlify.app/combo-du-lich-phu-quoc/
(#combo-catalog, #combo-detail/cb2). Cùng cách làm với reports/tour-tron-goi-moi/build.py.

Chạy: python -X utf8 reports/combo-moi/build.py
Ra:   reports/combo-moi/wpcode-combo.php (WPCode · PHP Snippet · Run Everywhere)

Lấy từ bản local:
- CSS «rt-v2» + phần CSS trang mới trong <style id="rt-hdr-css"> (từ khung tìm đè mép banner trở đi; bỏ CSS header của bản local).
- Script trang mới trong <body> trước «rt-v2»: dời khung tìm ra ngoài banner, thanh tìm dùng chung, breadcrumb, nút viên thuốc
  Tất cả / 3N2Đ / 4N3Đ, bộ màu chữ, bảng xổ ô chọn, lịch chọn ngày.
- Thân trang: danh mục = section#page-combo-catalog; chi tiết = section#page-combo-detail + thanh đặt dưới đáy điện thoại + hộp đặt + khung xem ảnh.
  Bỏ hẳn: header riêng + thanh 4 tab của mẫu, danh mục / chi tiết tour trọn gói, footer riêng (dùng get_header / get_footer của theme).
- JS «rt-v2-js» (có khối dữ liệu thật D), sửa: ghi đè tên/giá/link/ảnh theo sản phẩm WooCommerce (window.RT_CB_SP) trước khi dựng COMBOS;
  thẻ combo mở trang sản phẩm thật; trang chi tiết mở đúng combo (window.RT_CB_CHI_TIET), không đổi hash; gửi đặt combo qua CF7 (gui.js).
- Dữ liệu tự đặt của mẫu được bỏ / đổi «Rooty báo giá»: 2 gói hạng «View biển +450.000đ», «Kèm cano +1.250.000đ»; giá vé vui chơi mua kèm;
  ngày chọn nhanh cố định (đã qua); danh sách «Bao gồm» chung (buffet sáng, xe riêng, quà Cầu Hôn…) → lấy từ Single Product của combo;
  lịch trình «gợi ý» chung → lịch trình của chính combo; chính sách giữ chỗ 24 giờ / đổi ngày 7 ngày / bảo lưu 6 tháng → trang chính sách hoàn huỷ;
  mã combo tự đặt «RT-CB…» → ẩn; bảng so sánh: khách sạn + giá «từ» tính theo dữ liệu thật.
"""
import json
import re
from pathlib import Path

D = Path(__file__).resolve().parent
L = D.parent / 'trang-moi-local'
h = (L / 'combo-du-lich-phu-quoc' / 'index.html').read_text(encoding='utf-8')


def thay(s, a, b, n=1):
    assert s.count(a) == n, (s.count(a), a[:80])
    return s.replace(a, b)


# Bỏ nút «In / Lưu PDF tóm tắt» trong cửa sổ xác nhận, nút gửi chiếm cả hàng (chị Hân 30/12/2026)
h = thay(h, """        <div class="grid grid-cols-2 gap-2.5 pt-1">
          <button type="button" onclick="window.print()" class="py-2.5 px-3 rounded-xl border-2 border-slate-300 text-slate-700 font-extrabold text-xs hover:bg-slate-50 transition">
            🖨️ In / Lưu PDF tóm tắt
          </button>
""", """        <div class="grid grid-cols-1 gap-2.5 pt-1">
""")
# Bỏ nút «In / Lưu PDF phiếu» ở màn hình sau khi gửi, nút «Hoàn tất» chiếm cả hàng (chị Hân 30/12/2026)
h = thay(h, """        <div class="grid grid-cols-2 gap-2.5 pt-1">
          <button type="button" onclick="window.print()" class="py-2.5 px-3 rounded-xl border-2 border-brand text-brand font-extrabold text-xs hover:bg-brand-light transition">
            🖨️ In / Lưu PDF phiếu
          </button>
""", """        <div class="grid grid-cols-1 gap-2.5 pt-1">
""")
# Ngày khởi hành trong khung đặt: tính thứ từ ngày (trước đây cắt «Thứ 5» thành «Thứ», chị Hân 30/12/2026)
h = thay(h, "`${tourDateObj.label}/${tourMonth.slice(0, 4)} (${tourDateObj.weekday.split(' ')[0]})`",
         "`${tourDateObj.iso.slice(8, 10)}/${tourDateObj.iso.slice(5, 7)}/${tourDateObj.iso.slice(0, 4)} (${['Chủ nhật', 'Thứ 2', 'Thứ 3', 'Thứ 4', 'Thứ 5', 'Thứ 6', 'Thứ 7'][new Date(tourDateObj.iso + 'T00:00:00').getDay()]})`")


def khoi(s, mo, dong_the='div'):
    """Cắt một phần tử từ vị trí chuỗi mở đến thẻ đóng cùng cấp."""
    i = s.index(mo)
    d = 0
    for m in re.finditer(r'<(/?)' + dong_the + r'\b[^>]*>', s[i:]):
        d += -1 if m.group(1) else 1
        if not d:
            return s[i:i + m.end()]
    raise AssertionError(mo)


# ---------- CSS ----------
css = re.search(r'<style id="rt-v2-css">\n?(.*?)</style>', h, re.S).group(1)
hdr = re.search(r'<style id="rt-hdr-css">\n?(.*?)</style>', h, re.S).group(1)
moc = (L / '_nguon' / 'unified-search.css').read_text(encoding='utf-8').strip()[:200]
assert hdr.count(moc) == 1
dau = hdr.index('.rt-banner-1.rt-b1-ngoai {')
assert dau < hdr.index(moc)
css_trang = hdr[dau:]

# ---------- Script phụ (trước rt-v2 trong bản local) ----------
b0 = h.index('<body')
phu_goc = re.search(r'<script>(function rtHdrDrawer.*?)</script>', h[b0:], re.S).group(1)


def doan(a, b=None):
    i = phu_goc.index(a)
    j = phu_goc.index(b, i) if b else len(phu_goc)
    return phu_goc[i:j]


p_ngoai = doan("document.addEventListener('DOMContentLoaded', function () {\n  var chinh", '/* Rooty · Thanh tìm kiếm dùng chung')
p_tim = doan('/* Rooty · Thanh tìm kiếm dùng chung', '/* Trang Dịch vụ: khung tìm')
p_bc = doan('/* Breadcrumb «Trang chủ › …»', '/* Vé tham quan: nút viên thuốc')
p_mau = doan('/* Bộ màu 11/12/2026', '/* Chọn ngôn ngữ + tiền tệ')
p_chon = doan('/* Bảng xổ của mọi ô chọn')
assert '/* Lịch chọn ngày của mọi ô ngày' in p_chon
# Trang sản phẩm combo (/san-pham/…/): breadcrumb «Trang chủ › Combo Phú Quốc › <combo>»
p_bc = thay(p_bc, "} else if (/^\\/(combo-du-lich-phu-quoc|tour-phu-quoc-tron-goi)\\//.test(p) && v2) {",
            "} else if ((/^\\/(combo-du-lich-phu-quoc|tour-phu-quoc-tron-goi)\\//.test(p) || window.RT_CB_CHI_TIET) && v2) {")
p_bc = thay(p_bc, "var m = (location.hash.slice(1).split('/')[0]) ||",
            "var m = window.RT_CB_CHI_TIET ? 'combo-detail' : (location.hash.slice(1).split('/')[0]) ||")
# Nút viên thuốc Tất cả / 3N2Đ / 4N3Đ: trang chỉ còn danh mục combo
p_bc = thay(p_bc, "    if (!document.getElementById('tourCatalogCount')) return;",
            "    if (!document.getElementById('comboCatalogCount')) return;")
p_bc = thay(p_bc, "      var hang = document.getElementById(d.dem).parentElement.parentElement;",
            "      if (!document.getElementById(d.dem)) return;\n      var hang = document.getElementById(d.dem).parentElement.parentElement;")
phu = '\n'.join(x.rstrip() for x in (p_ngoai, p_tim, p_bc, p_mau, p_chon))

# ---------- Thân trang ----------
v2 = khoi(h, '<div class="rt-v2">')
ds = khoi(v2, '<section id="page-combo-catalog"', 'section')
ct = khoi(v2, '<section id="page-combo-detail"', 'section')
mob = khoi(v2, '<div id="mobileStickyBar"')
hop = khoi(v2, '<div id="bookingModalOverlay"')
xem = khoi(v2, '<div id="lightboxModal"')
toast = khoi(v2, '<div id="toastBox"')
ds = thay(ds, '<section id="page-combo-catalog" class="page-view hidden">', '<section id="page-combo-catalog" class="page-view">')
# Bảng so sánh: giá «từ» + khách sạn theo dữ liệu thật (JS điền lại)
ds = thay(ds, '<tbody class="divide-y divide-slate-100 text-slate-700">', '<tbody id="rt-cb-ss" class="divide-y divide-slate-100 text-slate-700">')
# Dòng hướng dẫn «Trang 4: …» của mẫu (bản local thay bằng nút viên thuốc 3N2Đ / 4N3Đ)
ct = thay(ct, '<section id="page-combo-detail" class="page-view hidden">', '<section id="page-combo-detail" class="page-view">')
# Như tour trọn gói (chị Hân 29/12/2026): bỏ thanh «← Combo / tên combo» (giữ phần tử ẩn vì JS còn ghi #cd-breadcrumb); breadcrumb chung ở trên
ct = thay(ct, '<!-- Breadcrumb Bar -->\n    <div class="bg-white border-b border-slate-200 py-3">', '<!-- Breadcrumb Bar (ẩn) -->\n    <div class="bg-white border-b border-slate-200 py-3" style="display:none">')
# Mục 1: bỏ 2 gói hạng có tiền cộng thêm tự đặt (+450.000đ, +1.250.000đ) — không có trong bảng giá
ct, n = re.subn(r'\s*<button type="button" id="cd-tier-(view|island)".*?</button>', '', ct, flags=re.S)
assert n == 2
ct = thay(ct, '<div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">\n              <button type="button" id="cd-tier-std"',
          '<div class="grid grid-cols-1 gap-3 text-xs">\n              <button type="button" id="cd-tier-std"')
# Mục 2: bỏ «Chọn nhanh ngày» cố định (12/12, 18/12 đã qua); ô ngày nhận phòng mở từ ngày mai (JS)
a = ct.index('<!-- Chọn nhanh ngày mẫu')
b = ct.index('</section>', a)
ct = ct[:a] + ct[b:]
# Mục 4: vé vui chơi mua kèm — giá tự đặt → «Rooty báo giá», không cộng vào tổng
for g in ('850000', '1050000', '700000'):
    ct = ct.replace('data-price="' + g + '"', 'data-price="0"')
ct, n = re.subn(r'<span class="font-extrabold text-rose-600">\+[\d.]+đ</span>', '<span class="font-extrabold text-amber-700">Rooty báo giá</span>', ct)
assert n == 4
ct = thay(ct, 'data-name="Tour Cano 3 Đảo & Flycam"', 'data-name="Tour Cano 3 Đảo"')
ct = thay(ct, '<span class="font-bold text-slate-800">Tour Cano 3 Đảo &amp; Flycam</span>', '<span class="font-bold text-slate-800">Tour Cano 3 Đảo</span>')
# Mục 5: lịch trình của chính combo (JS điền), thay lịch trình gợi ý chung
ct = thay(ct, '<h2 class="text-lg font-extrabold text-slate-900">🗺️ 5. Gợi ý lịch trình Combo 3N2Đ linh hoạt &amp; Quyền lợi</h2>\n            <div class="grid grid-cols-1 md:grid-cols-3 gap-3 text-xs">',
          '<h2 id="cd-lt-h2" class="text-lg font-extrabold text-slate-900">🗺️ 5. Lịch trình combo</h2>\n            <div id="cd-lich-trinh" class="grid grid-cols-1 md:grid-cols-3 gap-3 text-xs">')
# Mục 6.1: danh sách chung (buffet sáng, xe riêng, quà Cầu Hôn, VAT…) không đúng mọi combo → mặc định trung tính; JS lấy «bao gồm» từ Single Product
a = ct.index('<h3 class="font-extrabold text-brand mb-2">✅ Combo đã bao gồm:</h3>')
a = ct.index('<ul', a)
b = ct.index('</ul>', a) + 5
ct = ct[:a] + '''<ul id="cd-bao-gom" class="space-y-1.5 text-slate-700 text-xs leading-relaxed">
                  <li>• Dịch vụ theo chương trình combo (khách sạn, vé tham quan, đưa đón) như mô tả trên trang này — Rooty xác nhận chi tiết khi báo giá.</li>
                </ul>''' + ct[b:]
a = ct.index('<h3 class="font-extrabold text-rose-800 mb-2">❌ Combo chưa bao gồm:</h3>')
a = ct.index('<ul', a)
b = ct.index('</ul>', a) + 5
ct = ct[:a] + '''<ul id="cd-chua-gom" class="space-y-1.5 text-slate-700 text-xs leading-relaxed">
                  <li>• Vé máy bay, vé tàu cao tốc Rạch Giá hoặc phà Hà Tiên (Rooty báo giá nếu chọn tại Mục 4).</li>
                  <li>• Chi phí cá nhân và dịch vụ ngoài chương trình combo.</li>
                  <li>• Phụ thu phòng đơn, nâng hạng phòng, giai đoạn Lễ/Tết (nếu có): Rooty báo theo khách sạn.</li>
                </ul>''' + ct[b:]
# Mục 6.4: chính sách tự đặt (giữ quỹ phòng 24 giờ, đổi ngày 7 ngày, bảo lưu 6 tháng) → chính sách hoàn huỷ chính thức của Rooty
a = ct.index('<h3 class="font-extrabold text-slate-900 text-sm mb-1">🔄 Chính sách Giữ chỗ miễn phí')
a = ct.index('<div>', a)
b = ct.index('</section>', a)
b = ct.rindex('</div>', a, b)  # thẻ đóng khối 6.4
ct = ct[:a] + '''<div>• <strong>Giữ chỗ miễn phí (chưa thanh toán):</strong> gửi yêu cầu không phải là xác nhận đặt combo. Rooty Trip kiểm tra phòng khách sạn và vé, gọi / nhắn Zalo báo giá; yêu cầu chỉ được giữ khi Rooty đã xác nhận, khi chốt đặt cọc theo chính sách (combo: tối thiểu 70%).</div>
              <div>• <strong>Đổi ngày, hoàn / huỷ:</strong> theo <a href="/chinh-sach-thanh-toan-hoan-huy/" class="text-brand font-bold underline">Chính sách thanh toán &amp; hoàn huỷ</a> của Rooty Trip và điều kiện của khách sạn, hãng bay / tàu trong combo — Rooty báo rõ khi xác nhận.</div>
            ''' + ct[b:]
# Ghi chú phụ thu phòng đơn tự đặt (+450.000đ/đêm; JS đã ẩn) → chữ trung tính
ct = thay(ct, 'ℹ️ Đã tự động cộng phụ thu phòng đơn (+450.000đ/đêm) do đi 1 người lớn lẻ phòng.', 'ℹ️ Đi 1 người lớn: Rooty báo phụ thu phòng đơn (nếu có).')
# Mã tiếp nhận giả «RT-HOLD-2026» → bỏ
hop = re.sub(r'\s*<span id="successCodeBadge"[^>]*>.*?</span>', '', hop, count=1, flags=re.S)
assert 'successCodeBadge' not in hop and 'RT-HOLD' not in hop
body_ds = '<div class="rt-v2">\n  ' + ds + '\n  ' + toast + '\n</div>'
body_ct = '<div class="rt-v2">\n  ' + ct + '\n  ' + mob + '\n  ' + hop + '\n  ' + xem + '\n  ' + toast + '\n</div>'
for b in (body_ds, body_ct):
    assert 'nav-pill' not in b and 'page-tour' not in b and 'rt-site-footer' not in b and '<header' not in b
for x in ('+450.000', '+1.250.000', 'data-price="8', 'data-price="1', 'data-price="7', "setComboQuickDate('2026-12-12')", 'Xe riêng đón tiễn sân bay', '24 giờ', 'RT-HOLD'):
    assert x not in body_ct, x

# ---------- JS ----------
js = re.search(r'<script id="rt-v2-js">\n?(.*?)</script>', h, re.S).group(1)
# 1) dữ liệu sản phẩm WooCommerce ghi đè bản local (theo slug) trước khi dựng COMBOS
js = thay(js, '  var TG = D.tron_goi;\n', '''  var TG = D.tron_goi;
  /* Tên, giá, link, ảnh lấy từ sản phẩm WooCommerce đang bán (window.RT_CB_SP, theo slug); nội dung «bao gồm» / trẻ em từ Single Product */
  (function () {
    var S = window.RT_CB_SP || {};
    /* Combo thêm sau trong quản trị (ô «Thuộc trang Combo giao diện mới», chị Hân 30/12/2026): thêm vào cuối danh sách, dữ liệu lấy từ sản phẩm */
    Object.keys(S).forEach(function (k) {
      if (!S[k].moi || TG.combos.some(function (p) { return p.slug === k; })) return;
      TG.combos.push({ url: S[k].url, slug: k, name: S[k].name, price: S[k].price, old: '0', tag: S[k].xem ? 'Xem thử · khách chưa thấy' : '', items: [], imgs: (S[k].imgs || []).slice(), days: [] });
    });
    TG.combos.forEach(function (p) {
      var s = S[p.slug];
      if (!s) return;
      if (Array.isArray(s.lt)) p.days = s.lt; /* lịch trình ở khung «Chi tiết combo» (chưa nhập = lịch trình bản mẫu; xoá hết = Rooty gửi khi báo giá) */
      if (s.name) p.name = s.name;
      p.price = s.price > 0 ? s.price : 0;
      if (s.url) p.url = s.url;
      if (s.imgs && s.imgs.length) p.imgs = s.imgs;
      p.ct = s.ct || {};
      if (p.ct.the && p.ct.the.length) p.items = p.ct.the;
    });
  })();
''')
js = thay(js, '<article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-200 flex flex-col h-full">\n          <div class="relative aspect-[16/10] bg-slate-900 ',
          '<article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-200 flex flex-col h-full"${((window.RT_CB_SP || {})[c.slug] || {}).them ? \' data-rt-them="1"\' : \'\'}>\n          <div class="relative aspect-[16/10] bg-slate-900 ')
js = thay(js, "COMBOS.push({ id: 'cb' + (i + 1), code: 'RT-CB' + (i + 1), url: p.url,",
          "COMBOS.push({ id: 'cb' + (i + 1), slug: p.slug, ct: p.ct || {}, ngung: !!((window.RT_CB_SP || {})[p.slug] || {}).ngung, days: p.days || [], ksThat: !!ks, code: 'RT-CB' + (i + 1), url: p.url,")
# Ô «Ngưng bán» (chị Hân 29/12/2026): thẻ danh mục ghi «Ngưng bán» thay giá; trang chi tiết khoá giữ chỗ / tư vấn
js = thay(js, "<strong class=\"text-lg sm:text-xl font-extrabold text-rose-600\">${fmtVND(c.price)}</strong>",
          "<strong class=\"text-lg sm:text-xl font-extrabold text-rose-600${c.ngung ? ' rt-ngung-gia' : ''}\">${c.ngung ? 'Ngưng bán' : fmtVND(c.price)}</strong>")
js += r"""
/* Ô «Ngưng bán» của sản phẩm (chị Hân 29/12/2026): khoá giữ chỗ / tư vấn, hiện thông báo */
window.addEventListener('DOMContentLoaded', function () {
  var s = (window.RT_CB_SP || {})[window.RT_CB_CHI_TIET];
  if (!s || !s.ngung) return;
  document.documentElement.classList.add('rt-sp-ngung');
  window.openBookingModal = function () {};
  var tin = '<p class="rt-ngung-tin">Combo này hiện ngưng bán. Vui lòng chọn combo khác hoặc liên hệ Rooty Trip (088.606.8886) để được tư vấn.</p><a class="rt-ngung-goi" href="tel:0886068886">📞 Liên hệ Rooty Trip</a>';
  ['td-btn-hold', 'cd-btn-hold'].forEach(function (id) {
    var b = document.getElementById(id);
    if (b && !b.parentNode.querySelector('.rt-ngung-tin')) b.insertAdjacentHTML('beforebegin', tin);
  });
  var m = document.getElementById('mob-btn-hold');
  if (m && !m.parentNode.querySelector('.rt-ngung-goi')) m.insertAdjacentHTML('afterend', '<a class="rt-ngung-goi" href="tel:0886068886">📞 Ngưng bán · Gọi Rooty</a>');
});
"""
# 2) thẻ combo → trang sản phẩm thật (giữ kiểu nút / khung ảnh của bản local; tên combo là link thật)
js = thay(js, """<div class="relative aspect-[16/10] bg-slate-900 overflow-hidden cursor-pointer group" onclick="openComboDetail('${c.id}')">""",
          """<div class="relative aspect-[16/10] bg-slate-900 overflow-hidden cursor-pointer group" data-href="${c.url}" onclick="location.href=this.dataset.href">""")
js = thay(js, """<h3 onclick="openComboDetail('${c.id}')" class=""", """<h3 class=""")
js = thay(js, """              ${c.title}\n            </h3>""", """              <a href="${c.url}">${c.title}</a>\n            </h3>""")
js = thay(js, """<button type="button" onclick="openComboDetail('${c.id}')" class=""",
          """<button type="button" data-href="${c.url}" onclick="location.href=this.dataset.href" class=""")
# nhãn ảnh thẻ «Đón tiễn sân bay» không đúng mọi combo → chỉ thời lượng
js = thay(js, "🏨 ${c.duration} · Đón tiễn sân bay</span>", "🏨 ${c.duration}</span>")
# 3) gửi đặt combo: bỏ bản demo (mã tiếp nhận giả) — gui.js thay bằng gửi Contact Form 7
a = js.index('    function submitBookingDemo() {')
b = js.index('    function showLinkedPage() {')
assert 'RT-HOLD-2026' in js[a:b]
js = js[:a] + js[b:]
a = js.index('  /* ---- Gửi yêu cầu: không hứa «15 phút», không mã tiếp nhận ---- */')
b = js.index('  /* Số đếm trong nút lọc: theo dữ liệu thật */')
assert 'successCodeBadge' in js[a:b]
js = js[:a] + js[b:]
assert 'RT-HOLD' not in js and 'RT-TV-2026' not in js and 'successCodeBadge' not in js and 'submitBookingDemo' not in js
# 4) khởi động: danh mục vẽ thẻ combo (lọc sẵn theo /3n2d/, /4n3d/); trang sản phẩm mở chi tiết đúng combo, không đổi hash
js = thay(js, """    window.addEventListener('hashchange', showLinkedPage);

    // INIT ON LOAD
    window.addEventListener('DOMContentLoaded', () => {
      renderTourCatalog();
      renderComboCatalog();
      renderTourDetail();
      renderComboDetail();
      showLinkedPage();
    });""", """    // INIT ON LOAD — trang danh mục: thẻ combo; trang sản phẩm: chi tiết combo đó (window.RT_CB_CHI_TIET = slug)
    window.addEventListener('DOMContentLoaded', () => {
      rtCbCms();
      if (document.getElementById('comboCatalogGrid')) { rtCbDsCuoi(); renderComboCatalog(); }
      const ct = window.RT_CB_CHI_TIET && COMBOS.find(c => c.slug === window.RT_CB_CHI_TIET);
      if (ct && document.getElementById('page-combo-detail')) { openComboDetail(ct.id, false); rtCbMo(ct); }
    });""")
js = thay(js, """  if (typeof renderTourCatalog === 'function') renderTourCatalog();
  if (typeof renderComboCatalog === 'function') renderComboCatalog();""",
          """  if (typeof renderComboCatalog === 'function' && document.getElementById('comboCatalogGrid')) renderComboCatalog();""")
# 5) Mục 3 «Phân bổ khách sạn theo từng đêm» của combo: GIỮ HIỆN (chị Hân 29/12/2026, như tour trọn gói)
js = thay(js, "  ['#page-tour-detail', '#page-combo-detail'].forEach(function (trang) {\n    var bo = [].filter.call(document.querySelectorAll(trang + ' section h2'), function (h) { return /Phân Bổ Khách Sạn/i.test(h.textContent); })[0];",
          "  ['#page-tour-detail'].forEach(function (trang) {\n    var bo = [].filter.call(document.querySelectorAll(trang + ' section h2'), function (h) { return /Phân Bổ Khách Sạn/i.test(h.textContent); })[0];")
# 6) Bỏ «Tùy chọn gửi kèm phương tiện qua Phà Hà Tiên» (như tour) — giá xe qua phà tự đặt
js = thay(js, "      const hatienVehicleHtml = comboRouteKey === 'hatien' ? `", "      const hatienVehicleHtml = false ? `")
js = thay(js, "(2h30p · Hỗ trợ chở xe máy & ô tô)", "(khoảng 2h30p)")
js = thay(js, "<span>Giờ chạy: <strong>${f.dep} → ${f.arr}</strong></span>", "<span>Giờ chạy: <strong>${f.arr && f.arr !== '—' ? f.dep + ' → ' + f.arr : f.dep}</strong></span>", 4)
# 7) Banner danh mục: nhãn / H1 / mô tả theo URL + CMS (H1 mặc định = H1 đang chạy của từng URL, khoá SEO)
js = thay(js, "  banner1(document.querySelector('#page-combo-catalog .rt-banner-3'),",
          "  rtCbDsChu(document.querySelector('#page-combo-catalog .rt-banner-3'));\n  banner1(document.querySelector('#page-combo-catalog .rt-banner-3'),")

js += r"""
/* Nút «Xem thêm combo» (chị Hân 30/12/2026, như tour trọn gói): combo còn lại trong danh mục ẩn sau nút, bấm mới hiện */
(function () {
  var cu = window.renderComboCatalog;
  if (typeof cu !== 'function') return;
  var mo = false;
  window.renderComboCatalog = function () {
    cu.apply(this, arguments);
    var g = document.getElementById('comboCatalogGrid');
    if (!g) return;
    var an = g.querySelectorAll('[data-rt-them]'), nut = document.getElementById('rt-cb-xem-them');
    if (!an.length) { if (nut) nut.remove(); return; }
    if (!nut) {
      nut = document.createElement('div'); nut.id = 'rt-cb-xem-them'; nut.className = 'rt-cb-xem-them';
      g.insertAdjacentElement('afterend', nut);
      nut.addEventListener('click', function (e) {
        if (!e.target.closest('button')) return;
        mo = !mo; window.renderComboCatalog();
        if (!mo) g.scrollIntoView({ block: 'start' });
      });
    }
    [].forEach.call(an, function (a) { a.style.display = mo ? '' : 'none'; });
    nut.innerHTML = '<button type="button">' + (mo ? 'Thu gọn ▲' : 'Xem thêm ' + an.length + ' combo ▼') + '</button>';
  };
})();

/* ================= Rooty · Combo giao diện mới trên rootytrip.com ================= */
function rtCbE(s) { return String(s == null ? '' : s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); }

/* ---- Khách sạn từ «Khách sạn (trang chi tiết)» (window.RT_CB_KS): giá từ (giá bán công khai) + link xem phòng; thêm KS chỉ có trang chi tiết (Bắc / Nam Đảo) ---- */
(function () {
  var K = window.RT_CB_KS || [];
  if (!K.length || typeof PARTNER_HOTELS === 'undefined') return;
  var khuCua = function (k) { return /Bắc Đảo|Vinpearl|Gành Dầu|Bãi Dài|Grand World/i.test(k) ? 'Bắc Đảo' : (/An Thới|Địa Trung Hải|Sunset|Hòn Thơm|Bãi Khem|Bãi Sao/i.test(k) ? 'Nam Đảo' : ''); };
  var co = {};
  PARTNER_HOTELS.forEach(function (h) {
    var x = K.filter(function (k) { return k.ma === h.name; })[0];
    if (x) { h.rtGia = x.gia; h.rtUrl = x.url; h.rtCpt = x.id; co[x.ma] = 1; }
  });
  K.forEach(function (x) {
    var khu = khuCua(x.khu + ' ' + x.dc);
    if (co[x.ma] || !khu) return;
    PARTNER_HOTELS.push({ id: 'ks' + x.id, name: x.ma, area: khu, location: x.dc || x.khu || khu, stars: x.sao ? x.sao + ' Sao' : 'Khách sạn', room: 'Theo khách sạn', perk: 'Rooty báo giá theo ngày',
      pricePerNight: 0, tourSurcharge: 0, img: '', rtGia: x.gia, rtUrl: x.url, rtCpt: x.id });
  });
})();
function rtCbKs(id) { return PARTNER_HOTELS.filter(function (h) { return h.id === id; })[0]; }
/* Ô «Số đêm» + «Khách sạn của combo» của khung «Chi tiết combo» (chị Hân 30/12/2026) — trống thì giữ cách nhận theo tên combo */
function rtCbCms() {
  var S = window.RT_CB_SP || {};
  COMBOS.forEach(function (c) {
    var s = S[c.slug]; if (!s) return;
    if (s.dem >= 1 && s.dem <= 3) { c.nights = s.dem; c.duration = (s.dem + 1) + 'N' + s.dem + 'Đ'; }
    if (s.ks) {
      var h = PARTNER_HOTELS.filter(function (x) { return x.rtCpt === s.ks; })[0];
      if (h) { c.defaultHotelId = h.id; c.area = h.area; c.ksThat = true; }
    }
  });
}
(function () {
  if (typeof renderNightHotelCards !== 'function') return;
  var cuK = renderNightHotelCards;
  window.renderNightHotelCards = function (id) {
    cuK.apply(this, arguments);
    var box = document.getElementById(id); if (!box) return;
    [].forEach.call(box.querySelectorAll('select'), function (s) {
      [].forEach.call(s.options, function (o) {
        var h = rtCbKs(o.value); if (!h) return;
        o.textContent = h.name + (h.rtGia ? ' · từ ' + fmtVND(h.rtGia) + '/đêm' : ' (Rooty báo giá)');
      });
      var h = rtCbKs(s.value), the = s.parentElement, l = the.querySelector('.rt-ks-xem');
      if (!l) { l = document.createElement('div'); l.className = 'rt-ks-xem'; the.appendChild(l); }
      l.innerHTML = h && h.rtUrl ? '<a href="' + rtCbE(h.rtUrl) + '" target="_blank" rel="noopener">Xem phòng & giá →</a>' : '';
    });
  };
})();

/* ---- Tính giá: giá combo trên web / người lớn; đổi khách sạn hoặc số đêm so với combo → Rooty báo giá lại ---- */
window.rtCbGoc = null; // cấu hình khách sạn mặc định của combo đang xem
function rtCbDoi() {
  var g = window.rtCbGoc;
  if (!g) return false;
  return comboNightsConfig.length !== g.length || comboNightsConfig.some(function (n, i) { return n.hotelId !== g[i]; });
}
(function () {
  var cu = window.updateComboCalculation;
  if (typeof cu !== 'function') return;
  window.updateComboCalculation = function () {
    cu.apply(this, arguments);
    var g = function (id, v) { var e = document.getElementById(id); if (e) e.textContent = v; };
    var doi = rtCbDoi(), c = activeCombo;
    if (!doi && !c.ksThat) g('cd-sb-tier', 'Khách sạn theo chương trình combo · Rooty xác nhận');
    var muaNl = 0; document.querySelectorAll('.cd-addon-chk:checked').forEach(function (k) { muaNl += parseInt(k.dataset.price, 10) || 0; });
    if (doi) {
      // Giá dự kiến khi đổi khách sạn / số đêm (chị Hân 29/12/2026): giá combo × người lớn + chênh «giá từ/đêm» (giá bán công khai) giữa
      // khách sạn khách chọn và khách sạn gốc của combo × số phòng (2 người lớn / phòng). Thiếu «giá từ» → Rooty báo giá.
      var goc = window.rtCbGoc || [], len = Math.max(goc.length, comboNightsConfig.length), chenh = 0, du = !!c.price;
      for (var i = 0; i < len && du; i++) {
        var moi = comboNightsConfig[i] ? rtCbKs(comboNightsConfig[i].hotelId) : null, cu0 = goc[i] ? rtCbKs(goc[i]) : null;
        if ((moi && !moi.rtGia) || (cu0 && !cu0.rtGia)) du = false;
        else chenh += (moi ? moi.rtGia : 0) - (cu0 ? cu0.rtGia : 0);
      }
      var phong = Math.max(1, Math.ceil((comboPax.adult || 1) / 2)), tong = du ? comboPax.adult * (c.price + muaNl) + chenh * phong : 0;
      if (du && tong > 0) {
        g('cd-sb-tier', 'Đổi khách sạn / số đêm: giá dự kiến theo giá phòng từ, Rooty xác nhận lại');
        g('cd-sb-unit', fmtVND(Math.round(tong / comboPax.adult)));
        g('cd-sb-total', fmtVND(tong) + (comboPax.child + comboPax.infant ? ' + trẻ em' : '')); g('mob-bar-total', fmtVND(tong));
      } else if (c.price) {
        // khách sạn chưa có «giá từ» công khai: vẫn hiện giá từ (giá combo × người lớn), chênh lệch phòng Rooty báo lại
        g('cd-sb-tier', 'Đổi khách sạn / số đêm: chưa gồm chênh lệch giá phòng, Rooty báo lại');
        g('cd-sb-unit', 'Từ ' + fmtVND(c.price + muaNl));
        g('cd-sb-total', 'Từ ' + fmtVND(comboPax.adult * (c.price + muaNl)) + (comboPax.child + comboPax.infant ? ' + trẻ em' : '')); g('mob-bar-total', 'Từ ' + fmtVND(comboPax.adult * (c.price + muaNl)));
      } else {
        g('cd-sb-tier', 'Đổi khách sạn / số đêm: Rooty báo giá lại');
        g('cd-sb-unit', 'Liên hệ');
        g('cd-sb-total', 'Rooty báo giá'); g('mob-bar-total', 'Rooty báo giá');
      }
    }
    var chua = [].filter.call(document.querySelectorAll('.cd-addon-chk:checked'), function (k) { return !(parseInt(k.dataset.price, 10) > 0); }).length;
    var tr = document.getElementById('cd-sb-flight');
    if (tr && muaNl) tr.textContent = tr.textContent + ' · Vé mua kèm +' + fmtVND(muaNl) + '/người lớn';
    if (tr && chua) tr.textContent = tr.textContent + ' · Vé mua kèm: Rooty báo giá';
    // Khách sạn từng đêm trong hộp tóm tắt kèm giá từ (giá bán công khai, không cộng vào tổng)
    var t = document.getElementById('cd-sb-nights-summary');
    if (t) t.innerHTML = comboNightsConfig.map(function (n, i) {
      var h = rtCbKs(n.hotelId) || {};
      return '<div class="flex justify-between gap-2 text-[11px]"><span class="text-slate-500">Đêm ' + (i + 1) + ' (' + n.area + '):</span><span class="text-slate-900 text-right">' + rtCbE(h.name || '—') +
        (h.rtGia ? '<br><span class="text-brand">từ ' + fmtVND(h.rtGia) + '/đêm</span>' : '') + '</span></div>';
    }).join('');
    var dt = document.getElementById('cd-checkout-display');
    if (dt) dt.textContent = dt.textContent.replace(' (12:00)', ' (trả phòng theo giờ khách sạn)');
  };
})();

/* ---- Mở trang sản phẩm combo: khách sạn đúng combo, ô ngày từ ngày mai, nội dung từ Single Product, lịch trình của combo ---- */
function rtCbNgay(n) {
  var d = new Date(); d.setDate(d.getDate() + n);
  return d.getFullYear() + '-' + ('0' + (d.getMonth() + 1)).slice(-2) + '-' + ('0' + d.getDate()).slice(-2);
}
function rtCbMo(c) {
  var $ = function (id) { return document.getElementById(id); };
  // khách sạn: mọi đêm ở khách sạn của combo (hoặc ?ks= từ dải «Chọn nhanh khách sạn» của trang danh mục)
  var ks = (location.search.match(/[?&]ks=([\w-]+)/) || [])[1], h = (ks && rtCbKs(ks)) || rtCbKs(c.defaultHotelId);
  if (h) comboNightsConfig = Array.from({ length: c.nights || 2 }, function () { return { area: h.area, hotelId: h.id }; });
  window.rtCbGoc = rtCbKs(c.defaultHotelId) ? Array.from({ length: c.nights || 2 }, function () { return c.defaultHotelId; }) : comboNightsConfig.map(function (n) { return n.hotelId; });
  // ô ngày nhận phòng: từ ngày mai
  var o = $('cd-checkin-input');
  if (o) { o.min = rtCbNgay(1); if (!o.value || o.value < o.min) o.value = rtCbNgay(7); }
  // mã combo tự đặt (RT-CB…) → ẩn; nhãn khu theo combo
  if ($('cd-code')) $('cd-code').style.display = 'none';
  if ($('cd-area-badge')) $('cd-area-badge').textContent = c.area === 'Bắc Đảo' ? '🎡 Bắc Đảo' : '🌅 Nam Đảo';
  // số khách sạn thật trong tiêu đề mục 3
  var nam = PARTNER_HOTELS.filter(function (x) { return x.area === 'Nam Đảo'; }).length, bac = PARTNER_HOTELS.filter(function (x) { return x.area === 'Bắc Đảo'; }).length;
  var h3 = [].filter.call(document.querySelectorAll('#page-combo-detail section h2'), function (x) { return /Phân Bổ Khách Sạn/i.test(x.textContent); })[0];
  var chu = window.RT_CB_CHU || {}; // chữ mục 3, 4 nhập ở trang Combo (tab «Chi tiết combo»), ô trống = giữ chữ mẫu
  if (h3) {
    h3.textContent = '3. Phân Bổ Khách Sạn Lưu Trú Theo Từng Đêm (' + (nam + bac) + ' KS)';
    var nh = h3.closest('section').querySelector('span[class*="bg-brand-light"]'), m3 = h3.parentElement.querySelector('p');
    if (nh) nh.textContent = chu.m3_nhan || ('Nam Đảo (' + nam + ' KS) · Bắc Đảo (' + bac + ' KS)');
    if (m3 && chu.m3_mo_ta) m3.textContent = chu.m3_mo_ta;
  }
  var h4 = [].filter.call(document.querySelectorAll('#page-combo-detail section h2'), function (x) { return /Vé Máy Bay/i.test(x.textContent); })[0];
  if (h4) {
    var m4 = h4.parentElement.querySelector('p'), n4 = h4.closest('section').querySelector('span[class*="bg-sky-50"]');
    if (m4 && chu.m4_mo_ta) m4.textContent = chu.m4_mo_ta;
    if (n4 && chu.m4_nhan) n4.textContent = chu.m4_nhan;
  }
  rtCbBaoGom(c);
  rtCbLichTrinh(c);
  renderComboNightHotels(); updateComboCalculation();
}
/* Mục 6.1 «Combo bao gồm / chưa bao gồm» + 6.3 trẻ em từ Single Product (ô «… bao gồm», «Chính sách trẻ em») */
function rtCbBaoGom(c) {
  var x = c.ct || {}, bg = document.getElementById('cd-bao-gom'), cg = document.getElementById('cd-chua-gom');
  if (x.bao_gom && bg) {
    var tam = document.createElement('div'); tam.innerHTML = x.bao_gom;
    var phan = { bao: [], chua: [] }, cur = 'bao';
    [].forEach.call(tam.querySelectorAll('li, p, h1, h2, h3, h4, h5'), function (n) {
      if (n.tagName !== 'LI' && n.closest('li')) return;
      var t = n.textContent.replace(/\s+/g, ' ').trim();
      if (!t) return;
      var tieu = /^H/.test(n.tagName) || (n.tagName === 'P' && t.length <= 70 && (/:$/.test(t) || (n.querySelector('strong,b') && n.querySelector('strong,b').textContent.trim() === t)));
      if (tieu) {
        if (/không bao gồm|chưa bao gồm/i.test(t)) { cur = 'chua'; return; }
        if (/bao gồm/i.test(t)) { cur = 'bao'; return; }
        phan[cur].push('<li class="font-extrabold text-slate-900 pt-1">' + rtCbE(t.replace(/:$/, '')) + '</li>'); return;
      }
      if (n.tagName === 'P' && !phan[cur].length && /bao gồm|dưới đây|các khoản/i.test(t)) return;
      phan[cur].push('<li>• ' + n.innerHTML.trim() + '</li>');
    });
    if (phan.bao.length) { bg.innerHTML = phan.bao.join(''); bg.classList.add('rt-cb-bg'); }
    if (phan.chua.length && cg) { cg.innerHTML = phan.chua.join(''); cg.classList.add('rt-cb-bg'); }
  }
  if (x.tre_em) {
    var te = [].filter.call(document.querySelectorAll('#page-combo-detail div'), function (d) { return /Chính sách Trẻ em/.test(d.textContent) && d.children.length === 0; })[0];
    var hop = te && te.nextElementSibling;
    if (hop) {
      var tam2 = document.createElement('div'); tam2.innerHTML = x.tre_em;
      var dong = [].map.call(tam2.querySelectorAll('li'), function (li) { return '• ' + li.innerHTML.trim(); });
      if (!dong.length) dong = [tam2.innerHTML];
      hop.innerHTML = '<div class="p-3.5 rt-cb-bg text-slate-700 leading-relaxed">' + dong.join('<br>') + '</div>' +
        '<div class="p-3.5 bg-sky-50/60 text-sky-950"><strong>Lưu ý vé phương tiện trẻ em:</strong> Giá vé máy bay, tàu, phà cho trẻ em và em bé theo quy định từng hãng — Rooty báo giá.</div>';
    }
  }
}
/* Mục 5: lịch trình theo ngày của chính combo (dữ liệu trang combo trên web); không có thì Rooty gửi lịch trình khi báo giá */
function rtCbLichTrinh(c) {
  var box = document.getElementById('cd-lich-trinh'), h2 = document.getElementById('cd-lt-h2');
  if (!box) return;
  if (h2) h2.textContent = '🗺️ 5. Lịch trình combo ' + c.duration;
  var ngay = (c.days || []).filter(function (x) { return /^Ngày\s*\d/i.test(x.title); });
  if (!ngay.length) {
    box.innerHTML = '<div class="bg-slate-50 border border-slate-200 rounded-xl p-3.5 md:col-span-3 text-slate-600">Rooty Trip gửi lịch trình chi tiết của combo khi báo giá — anh/chị bấm «Nhận tư vấn báo giá».</div>';
    return;
  }
  box.className = 'grid grid-cols-1 md:grid-cols-' + Math.min(ngay.length, 3) + ' gap-3 text-xs';
  box.innerHTML = ngay.map(function (d, i) {
    var ten = d.title.replace(/^Ngày\s*\d+\s*[:–-]?\s*/i, '').replace(/\s*\([^)]*\)\s*$/, '');
    var dong = (d.lines || []).map(function (l) { return l.replace(/^[–\-•]\s*/, '').trim(); }).filter(function (l) { return l && !/^Lịch trình chi tiết/i.test(l); });
    if (!ten && dong.length) ten = dong.shift();
    return '<div class="bg-slate-50 border border-slate-200 rounded-xl p-3.5"><span class="px-2 py-0.5 rounded bg-brand text-white font-extrabold">NGÀY ' + (i + 1) + '</span>' +
      '<div class="font-extrabold text-slate-900 mt-2">' + rtCbE(ten) + '</div>' +
      '<ul class="text-slate-600 mt-1 leading-relaxed space-y-0.5">' + dong.map(function (l) { return '<li>• ' + rtCbE(l) + '</li>'; }).join('') + '</ul></div>';
  }).join('');
}

/* ---- Trang danh mục: banner theo URL / CMS, lọc sẵn 3N2Đ / 4N3Đ, dải khách sạn thật, bảng so sánh, Cẩm nang từ CMS ---- */
function rtCbDsChu(b) {
  var d = window.RT_CB_DS || {};
  if (!b) return;
  var nhan = b.querySelector('[class$="-badge"]'), h1 = b.querySelector('h1'), mo = b.querySelector('[class$="-desc"], [class$="-sub"]');
  if (nhan && d.nhan) nhan.textContent = d.nhan;
  if (h1 && d.tieu_de) h1.innerHTML = rtCbE(d.tieu_de) + (d.tieu_de_mau ? ' <span>' + rtCbE(d.tieu_de_mau) + '</span>' : '');
  if (mo && d.mo_ta) mo.textContent = d.mo_ta;
}
function rtCbDsCuoi() {
  var d = window.RT_CB_DS || {};
  // /3n2d/, /4n3d/: lọc sẵn theo số đêm
  var loc = { '3n2d': '3N2Đ', '4n3d': '4N3Đ' }[d.loc];
  if (loc) {
    var nut = [].filter.call(document.querySelectorAll('.combo-pill'), function (b) { return (b.getAttribute('onclick') || '').indexOf("'" + loc + "'") >= 0; })[0];
    if (nut) { comboDurFilter = loc; nut.className = 'combo-pill px-3.5 py-1.5 rounded-full text-xs font-bold bg-brand text-white whitespace-nowrap';
      [].forEach.call(document.querySelectorAll('.combo-pill'), function (b) { if (b !== nut) b.className = 'combo-pill px-3.5 py-1.5 rounded-full text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 whitespace-nowrap'; }); }
  }
  // dải «Chọn nhanh khách sạn»: khách sạn thật (Nam Đảo rồi Bắc Đảo), mở combo có khách sạn đó (hoặc combo cùng khu) với ?ks=
  var dai = [].filter.call(document.querySelectorAll('#combo-catalog-filters span'), function (s) { return /^Chọn nhanh/.test(s.textContent.trim()); })[0];
  dai = dai && dai.parentElement;
  if (dai) {
    var nut2 = function (h) {
      var c = COMBOS.filter(function (x) { return x.defaultHotelId === h.id; })[0] || COMBOS.filter(function (x) { return x.area === h.area; })[0];
      if (!c || !c.url) return '';
      var nam = h.area === 'Nam Đảo';
      return '<a href="' + rtCbE(c.url + (c.url.indexOf('?') < 0 ? '?' : '&') + 'ks=' + h.id) + '" class="px-2.5 py-1 rounded-lg ' + (nam ? 'bg-amber-50 text-amber-900 border border-amber-200 hover:bg-amber-100' : 'bg-emerald-50 text-brand border border-emerald-200 hover:bg-emerald-100') + ' font-bold whitespace-nowrap">' + rtCbE(h.name) + '</a>';
    };
    var nam = PARTNER_HOTELS.filter(function (h) { return h.area === 'Nam Đảo'; }), bac = PARTNER_HOTELS.filter(function (h) { return h.area === 'Bắc Đảo'; });
    dai.innerHTML = '<span class="font-extrabold text-slate-500 whitespace-nowrap mr-1">Chọn nhanh khách sạn:</span>' + nam.map(nut2).join('') + '<span class="text-slate-300">|</span>' + bac.map(nut2).join('');
  }
  // bảng so sánh: khách sạn + giá «từ» theo dữ liệu thật (combo «Liên hệ» không tính)
  var ss = document.getElementById('rt-cb-ss');
  if (ss) {
    var tam = function (ds) { var g = ds.map(function (c) { return c.price; }).filter(function (x) { return x > 0; }); if (!g.length) return 'Liên hệ'; var a = Math.min.apply(null, g), b = Math.max.apply(null, g); return a === b ? fmtVND(a) : fmtVND(a) + ' – ' + fmtVND(b); };
    var ten = function (khu) { return PARTNER_HOTELS.filter(function (h) { return h.area === khu; }).map(function (h) { return rtCbE(h.name); }).join(', '); };
    var hang = ss.querySelectorAll('tr');
    if (hang[0]) { hang[0].children[1].innerHTML = ten('Nam Đảo'); hang[0].children[3].textContent = tam(COMBOS.filter(function (c) { return c.area === 'Nam Đảo'; })); }
    if (hang[1]) { hang[1].children[1].innerHTML = ten('Bắc Đảo'); hang[1].children[3].textContent = tam(COMBOS.filter(function (c) { return c.area === 'Bắc Đảo'; })); }
    if (hang[2]) { hang[2].children[1].textContent = 'Tự chọn khách sạn từng đêm (Bắc Đảo + Nam Đảo) trên trang chi tiết combo — Rooty báo giá theo khách sạn đã chọn'; hang[2].children[3].textContent = 'Rooty báo giá'; }
  }
  // Cẩm nang «Cùng đọc» từ CMS (page 293); chưa chọn bài = ẩn khối (bài mẫu của bản thiết kế không có thật)
  var cn = [].filter.call(document.querySelectorAll('#page-combo-catalog h3'), function (x) { return /Cùng đọc/.test(x.textContent); })[0];
  var khoiCn = cn && cn.parentElement.parentElement;
  if (khoiCn) {
    if (!d.bai || !d.bai.length) khoiCn.style.display = 'none';
    else {
      if (d.cn_tieu_de) cn.textContent = d.cn_tieu_de;
      var gn = khoiCn.querySelector('span'); if (gn && d.cn_nhan) gn.textContent = d.cn_nhan;
      khoiCn.querySelector('.grid').innerHTML = d.bai.map(function (b) {
        return '<a href="' + rtCbE(b.url) + '" class="block rounded-xl border border-slate-100 bg-slate-50 overflow-hidden hover:border-brand/30 transition">' +
          (b.img ? '<img src="' + rtCbE(b.img) + '" alt="' + rtCbE(b.ten) + '" class="w-full h-36 object-cover" loading="lazy">' : '') +
          '<div class="p-4">' + (b.cat ? '<span class="text-[11px] font-extrabold text-brand uppercase">Cùng đọc · ' + rtCbE(b.cat) + '</span>' : '') +
          '<h4 class="font-bold text-sm text-slate-900 mt-1 line-clamp-2">' + rtCbE(b.ten) + '</h4>' +
          (b.tom ? '<p class="text-xs text-slate-500 mt-1.5 line-clamp-2">' + rtCbE(b.tom) + '</p>' : '') + '</div></a>';
      }).join('');
    }
  }
}

/* ---- Chặng vé máy bay / tàu / phà: 5 nút → 1 ô chọn sổ xuống (như tour trọn gói, chị Hân 28/12/2026) ---- */
document.addEventListener('DOMContentLoaded', function () {
  var a = document.getElementById('cd-route-none');
  if (!a || document.getElementById('cd-route-sel')) return;
  var w = a.parentNode, s = document.createElement('select');
  s.id = 'cd-route-sel'; s.className = 'rt-route-sel'; s.setAttribute('aria-label', 'Chọn cách đến Phú Quốc');
  [].forEach.call(w.querySelectorAll('button[id^="cd-route-"]'), function (b) {
    var o = document.createElement('option');
    o.value = b.id.replace('cd-route-', ''); o.textContent = b.textContent.trim().replace(/\s+/g, ' ');
    s.appendChild(o);
  });
  try { if (typeof comboRouteKey !== 'undefined') s.value = comboRouteKey; } catch (e) {}
  s.addEventListener('change', function () { setComboRoute(s.value); });
  var nhan = document.createElement('label'); nhan.className = 'rt-route-nhan'; nhan.htmlFor = 'cd-route-sel'; nhan.textContent = 'Cách đến Phú Quốc';
  w.style.display = 'none'; w.after(nhan); nhan.after(s);
});
/* «Mẫu phân bổ nhanh» khách sạn: các nút → 1 ô chọn sổ xuống; khung này vẽ lại mỗi lần đổi khách sạn nên theo dõi và dựng lại */
document.addEventListener('DOMContentLoaded', function () {
  var p = document.getElementById('cd-hotel-presets');
  if (!p) return;
  var dung = function () {
    var nut = [].slice.call(p.querySelectorAll('button[onclick*="applyComboHotelPreset"]'));
    if (!nut.length || p.querySelector('select')) return;
    var s = document.createElement('select');
    s.className = 'rt-route-sel rt-preset-sel'; s.setAttribute('aria-label', 'Chọn nhanh phân bổ khách sạn');
    s.innerHTML = '<option value="">Chọn nhanh phân bổ Bắc / Nam Đảo…</option>' + nut.map(function (b) {
      var k = (b.getAttribute('onclick').match(/'([^']+)'/) || [])[1] || '';
      return '<option value="' + k + '">' + b.textContent.trim().replace(/\s+/g, ' ').replace(/</g, '&lt;') + '</option>';
    }).join('');
    s.addEventListener('change', function () { if (s.value) applyComboHotelPreset(s.value); });
    nut.forEach(function (b) { b.style.display = 'none'; });
    [].forEach.call(p.querySelectorAll('span'), function (x) { if (/phân bổ nhanh/i.test(x.textContent)) x.style.display = 'none'; });
    p.appendChild(s);
  };
  dung();
  new MutationObserver(dung).observe(p, { childList: true });
});
"""
# Mục 4 mua kèm vé / tour (chị Hân 29/12/2026): giá bán người lớn đang hiện trên web (window.RT_CB_MUA) → hiện giá, cộng vào tổng / người lớn
js += r"""
(function () {
  var M = window.RT_CB_MUA || {};
  [].forEach.call(document.querySelectorAll('.cd-addon-chk'), function (k) {
    var x = M[k.dataset.name]; if (!x || !x.gia) return;
    k.dataset.price = String(x.gia);
    var o = k.closest('label') && k.closest('label').querySelector('span.font-extrabold');
    if (o) { o.textContent = '+' + fmtVND(x.gia) + '/người lớn'; o.className = 'font-extrabold text-rose-600 text-right'; }
  });
})();
"""
# Vé tàu (chị Hân 29/12/2026): giá + giờ Superdong nhập ở page 2496 tab «Vé tàu» (window.RT_TG_TAU, như trang tour trọn gói) thay giá tự đặt của mẫu;
# cộng vé tàu khứ hồi (người lớn + giá vé trẻ em) vào tổng combo
js += r"""
(function () {
  var T = window.RT_TG_TAU || {}, ds = T.ds || [];
  if (!ds.length || typeof FLIGHT_OPTIONS === 'undefined') return;
  ['ferry', 'hatien'].forEach(function (k) {
    var r = FLIGHT_OPTIONS[k]; if (!r) return;
    var lay = function (chieu) {
      return ds.filter(function (x) { return x.tuyen === k && x.chieu === chieu; }).map(function (x, i) {
        var co = /\d{1,2}:\d{2}/.test(x.gio);
        return { id: k + '-' + chieu + i, airline: x.hang || 'Tàu cao tốc', code: co ? 'Khởi hành ' + x.gio : 'Rooty báo giờ khi đặt', dep: co ? x.gio : 'Rooty báo giờ khi đặt', arr: '',
          bag: x.te ? 'Trẻ em: ' + fmtVND(x.te) : 'Giá trẻ em: Rooty báo', price: x.nl || 0, te: x.te || 0, checkFare: !x.nl };
      });
    };
    var di = lay('di'), ve = lay('ve');
    if (di.length) r.outbound = di;
    if (ve.length) r.inbound = ve;
    if (k === 'hatien' && di.length) { r.label = 'Tàu Hà Tiên ⇄ Phú Quốc'; r.portNote = 'Tàu cao tốc Hà Tiên ⇄ Phú Quốc' + (T.ghi ? ' · ' + T.ghi : ''); }
    else if (k === 'ferry' && di.length) r.portNote = 'Cảng Rạch Giá ⇄ Cảng Bãi Vòng Phú Quốc' + (T.ghi ? ' · ' + T.ghi : '');
  });
  if (ds.some(function (x) { return x.tuyen === 'hatien'; })) document.addEventListener('DOMContentLoaded', function () {
    setTimeout(function () {
      var o = document.querySelector('#cd-route-sel option[value="hatien"]'); if (o) o.textContent = '🚢 Tàu Hà Tiên ⇄ Phú Quốc';
    }, 0);
  });
  var cu = window.updateComboCalculation;
  if (typeof cu !== 'function') return;
  window.updateComboCalculation = function () {
    cu.apply(this, arguments);
    if (comboRouteKey !== 'ferry' && comboRouteKey !== 'hatien') return;
    var r = FLIGHT_OPTIONS[comboRouteKey], o = r.outbound[comboOutIdx] || r.outbound[0], v = r.inbound[comboInIdx] || r.inbound[0];
    if (!o || !v || !o.price || !v.price) return;
    var g = function (id) { return document.getElementById(id); }, t = g('cd-sb-total'), n = t ? parseInt(t.textContent.replace(/\D/g, ''), 10) : 0;
    if (!(n > 0)) return; // «Rooty báo giá» (đổi khách sạn / số đêm)
    // tổng combo = giá combo × người lớn → cộng vé tàu khứ hồi người lớn + trẻ em (giá vé trẻ em của hãng)
    var them = (comboPax.adult || 0) * (o.price + v.price) + (comboPax.child || 0) * ((o.te || 0) + (v.te || 0));
    var duoi = /\+ trẻ em/.test(t.textContent) ? ' + trẻ em' : '', tu = /^Từ /.test(t.textContent) ? 'Từ ' : '';
    t.textContent = tu + fmtVND(n + them) + duoi;
    if (g('mob-bar-total')) g('mob-bar-total').textContent = tu + fmtVND(n + them);
    if (g('cd-sb-flight')) g('cd-sb-flight').textContent = o.dep + ' & ' + v.dep + ' · vé tàu khứ hồi +' + fmtVND(them);
  };
})();
"""

# ---------- Slug ----------
dl = re.search(r'var D = (\{.*?\}), KS = \[', js, re.S).group(1)
slugs = [c['slug'] for c in json.loads(dl)['tron_goi']['combos']]
assert len(slugs) == 12 and all(re.fullmatch(r'[a-z0-9-]+', s) for s in slugs)

# ---------- Ghép ----------
s = (D / 'cb.php').read_text(encoding='utf-8')
ngay = {c['slug']: c.get('days') or [] for c in json.loads(dl)['tron_goi']['combos']}
for k, v in {'/*SLUGS*/': ', '.join("'" + x + "'" for x in slugs),
             '/*NGAY*/': json.dumps(ngay, ensure_ascii=False),
             '/*CSS*/': css.rstrip() + '\n' + css_trang.rstrip() + '\n' + (D / 'cb.css').read_text(encoding='utf-8').rstrip() + '\n' + (D.parent / 'mobile-chung' / 'dt.css').read_text(encoding='utf-8').rstrip(),
             '/*PHU*/': phu, '/*BODY_DS*/': body_ds, '/*BODY_CT*/': body_ct, '/*JS*/': js.strip() + '\n' + (D.parent / 'mobile-chung' / 'dt.js').read_text(encoding='utf-8').rstrip(),
             '/*GUI*/': (D / 'gui.js').read_text(encoding='utf-8').rstrip()}.items():
    assert s.count(k) == 1 and 'RTCB' not in v, k
    s = s.replace(k, v)
assert '\r' not in s
s = s.replace('<?php\n', '', 1)
out = D / 'wpcode-combo.php'
# Bộ màu chung giao diện mới (chị Hân 30/12/2026): giá đỏ hồng, cam → vàng nghệ — reports/mau-chung/mau.py
import sys as _sys, pathlib as _pl
_sys.path.insert(0, str(_pl.Path(__file__).resolve().parents[1] / 'mau-chung'))
from mau import doi_mau
s = doi_mau(s)
out.write_text(s, encoding='utf-8', newline='\n')
print(out.name, len(s.encode('utf-8')), 'byte · body ds', len(body_ds), '· body ct', len(body_ct), '· js', len(js), '· slug', slugs)
