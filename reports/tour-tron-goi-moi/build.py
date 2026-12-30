"""Dựng snippet WPCode «Rooty · Tour Phú Quốc trọn gói giao diện mới» (riêng) từ bản local đã duyệt
(reports/trang-moi-local/tour-phu-quoc-tron-goi/index.html, theo mẫu rootyphuquoc.netlify.app/tour-phu-quoc-tron-goi/).

Chạy: python -X utf8 reports/tour-tron-goi-moi/build.py
Ra:   reports/tour-tron-goi-moi/wpcode-tour-tron-goi.php (WPCode · PHP Snippet · Run Everywhere)

Lấy từ bản local:
- CSS «rt-v2» + phần CSS trang mới trong <style id="rt-hdr-css"> (từ thanh tìm kiếm dùng chung trở đi; bỏ CSS header của bản local).
- Script trang mới trong <body> trước «rt-v2»: dời khung tìm ra ngoài banner, thanh tìm kiếm dùng chung, breadcrumb, nút viên thuốc
  3N2Đ/4N3Đ, bộ màu chữ, bảng xổ ô chọn, lịch chọn ngày (bỏ: menu ngăn kéo header local, phần riêng Dịch vụ / Vé tham quan, chọn tiền tệ trên menu).
- Thân trang: danh sách = section#page-tour-catalog; chi tiết = section#page-tour-detail + thanh đặt dưới đáy điện thoại + hộp đặt + khung xem ảnh.
  Bỏ hẳn: header riêng + thanh 4 tab của mẫu, danh mục combo, chi tiết combo, footer riêng (dùng get_header / get_footer của theme).
- JS «rt-v2-js» (có khối dữ liệu thật D), sửa: ghi đè tên/giá/link/ảnh theo sản phẩm WooCommerce (window.RT_TG_SP) trước khi dựng TOURS;
  thẻ tour mở trang sản phẩm thật; trang chi tiết mở đúng tour (window.RT_TG_CHI_TIET), không đổi hash; gửi đặt tour qua CF7 (gui.js).
"""
import json
import re
from pathlib import Path

D = Path(__file__).resolve().parent
L = D.parent / 'trang-moi-local'
h = (L / 'tour-phu-quoc-tron-goi' / 'index.html').read_text(encoding='utf-8')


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
css_trang = hdr[dau:]  # khung tìm đè mép banner + thanh tìm dùng chung, banner, breadcrumb, thẻ tour, lịch trình, 4 ô nổi bật, bảng xổ, lịch…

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
p_chon = doan('/* Bảng xổ của mọi ô chọn')  # gồm cả lịch chọn ngày (đoạn cuối)
assert '/* Lịch chọn ngày của mọi ô ngày' in p_chon
# Trang chi tiết sản phẩm (/san-pham/…/): breadcrumb «Trang chủ › Tour trọn gói › <tour>» như mục chi tiết của bản local
p_bc = thay(p_bc, "} else if (/^\\/(combo-du-lich-phu-quoc|tour-phu-quoc-tron-goi)\\//.test(p) && v2) {",
            "} else if ((/^\\/(combo-du-lich-phu-quoc|tour-phu-quoc-tron-goi)\\//.test(p) || window.RT_TG_CHI_TIET) && v2) {")
p_bc = thay(p_bc, "var m = (location.hash.slice(1).split('/')[0]) ||",
            "var m = window.RT_TG_CHI_TIET ? 'tour-detail' : (location.hash.slice(1).split('/')[0]) ||")
# Nút viên thuốc: trang không còn danh mục combo → bỏ qua mục combo (tránh lỗi)
p_bc = thay(p_bc, "      var hang = document.getElementById(d.dem).parentElement.parentElement;",
            "      if (!document.getElementById(d.dem)) return;\n      var hang = document.getElementById(d.dem).parentElement.parentElement;")
phu = '\n'.join(x.rstrip() for x in (p_ngoai, p_tim, p_bc, p_mau, p_chon))

# ---------- Thân trang ----------
v2 = khoi(h, '<div class="rt-v2">')
ds = khoi(v2, '<section id="page-tour-catalog"', 'section')
ct = khoi(v2, '<section id="page-tour-detail"', 'section')
mob = khoi(v2, '<div id="mobileStickyBar"')
hop = khoi(v2, '<div id="bookingModalOverlay"')
xem = khoi(v2, '<div id="lightboxModal"')
toast = khoi(v2, '<div id="toastBox"')
ct = thay(ct, '<section id="page-tour-detail" class="page-view hidden">', '<section id="page-tour-detail" class="page-view">')
ct = thay(ct, """<button type="button" onclick="switchPage('tour-catalog')" class="font-bold text-brand hover:underline">← Tour Phú Quốc trọn gói</button>""",
          """<a href="/tour-phu-quoc-tron-goi/" class="font-bold text-brand hover:underline">← Tour Phú Quốc trọn gói</a>""")
# Chị Hân 29/12/2026: tách «Điểm nhấn trải nghiệm» và «Lịch trình chi tiết từng ngày» thành 2 mục riêng (đánh lại số mục sau)
ct = thay(ct, """              <span>✨</span> 4. Điểm nhấn trải nghiệm &amp; Lịch trình chi tiết từng ngày
            </h2>
            <div id="td-highlights-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5 mb-6"></div>

            <div class="flex items-center justify-between gap-2 mb-3 pt-4 border-t border-slate-100">
              <h3 class="text-base font-extrabold text-slate-900">🗺️ Chương trình tham quan chi tiết (Accordion)</h3>
              <button""", """              <span>✨</span> 4. Điểm nhấn trải nghiệm
            </h2>
            <div id="td-highlights-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5"></div>
          </section>

          <section class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-sm">
            <div class="flex items-center justify-between gap-2 mb-4">
              <h2 class="text-lg font-extrabold text-slate-900 flex items-center gap-2"><span>🗺️</span> 5. Lịch trình chi tiết từng ngày</h2>
              <button""")
ct = thay(ct, "📋 5. Dịch vụ Bao gồm", "📋 6. Dịch vụ Bao gồm")
# Chị Hân 29/12/2026: bỏ thanh «← Tour Phú Quốc trọn gói / tên tour · ✓ Rooty xác nhận lịch khởi hành» (giữ phần tử ẩn vì JS còn ghi #td-breadcrumb)
ct = thay(ct, '<!-- Breadcrumb Bar -->\n    <div class="bg-white border-b border-slate-200 py-3">', '<!-- Breadcrumb Bar (ẩn) -->\n    <div class="bg-white border-b border-slate-200 py-3" style="display:none">')
# Mã tiếp nhận giả «RT-HOLD-2026» → bỏ
hop = re.sub(r'\s*<span id="successCodeBadge"[^>]*>.*?</span>', '', hop, count=1, flags=re.S)
assert 'successCodeBadge' not in hop and 'RT-HOLD' not in hop
body_ds = '<div class="rt-v2">\n  ' + ds + '\n  ' + toast + '\n</div>'
body_ct = '<div class="rt-v2">\n  ' + ct + '\n  ' + mob + '\n  ' + hop + '\n  ' + xem + '\n  ' + toast + '\n</div>'
for b in (body_ds, body_ct):
    assert 'nav-pill' not in b and 'page-combo' not in b and 'rt-site-footer' not in b and '<header' not in b

# ---------- JS ----------
js = re.search(r'<script id="rt-v2-js">\n?(.*?)</script>', h, re.S).group(1)
# 1) dữ liệu sản phẩm WooCommerce ghi đè bản local (theo slug) trước khi dựng TOURS
js = thay(js, '  var TG = D.tron_goi;\n', '''  var TG = D.tron_goi;
  /* Tên, giá, link, ảnh lấy từ sản phẩm WooCommerce đang bán (window.RT_TG_SP, theo slug); giá CT7–CT10 theo số khách giữ như bản local (wiki 03.2) */
  (function () {
    var S = window.RT_TG_SP || {};
    /* Tour thêm sau trong quản trị (ô «Thuộc trang Tour trọn gói giao diện mới», chị Hân 30/12/2026): thêm vào cuối danh sách, dữ liệu lấy từ sản phẩm */
    Object.keys(S).forEach(function (k) {
      if (!S[k].moi || TG.tours.some(function (p) { return p.slug === k; })) return;
      TG.tours.push({ url: S[k].url, slug: k, name: S[k].name, price: S[k].price, old: '0', tag: '', items: [], imgs: (S[k].imgs || []).slice(), days: [], code: '', tiers: [] });
    });
    TG.tours.forEach(function (p) {
      var s = S[p.slug];
      if (!s) return;
      if (s.name) p.name = s.name;
      if (s.price > 0) p.price = s.price;
      if (s.url) p.url = s.url;
      if (s.imgs && s.imgs.length) p.imgs = s.imgs;
      /* Chi tiết tour từ khung Single Product + ô bổ sung (s.ct, chị Hân 28/12/2026) */
      var c = s.ct || {};
      p.ct = c;
      if (c.nhan) { p.tag = c.nhan; if (/^CT\d+$/i.test(c.nhan)) p.code = c.nhan; }
      if (c.ma) p.code = c.ma;
      if (c.the && c.the.length) p.items = c.the;
      if (c.noi_bat && c.noi_bat.length) p.noi_bat = c.noi_bat;
      var q = {};
      [['q_luu_tru', 'luu_tru'], ['q_trai_nghiem', 'trai_nghiem'], ['q_dac_quyen', 'dac_quyen'], ['q_dua_don', 'dua_don']].forEach(function (k) { if (c[k[0]]) q[k[1]] = c[k[0]]; });
      p.quick = q;
    });
  })();
''')
js = thay(js, '<article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-200 flex flex-col h-full">\n          <div class="relative aspect-[16/10] bg-brand ',
          '<article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-200 flex flex-col h-full"${((window.RT_TG_SP || {})[t.slug] || {}).them ? \' data-rt-them="1"\' : \'\'}>\n          <div class="relative aspect-[16/10] bg-brand ')
js = thay(js, '<span class="absolute top-3 left-3 ${t.badgeColor} text-white text-[11px] font-extrabold px-2.5 py-1 rounded-lg shadow">${t.badge}</span>',
          '<span class="absolute top-3 left-3 ${t.badgeColor} text-white text-[11px] font-extrabold px-2.5 py-1 rounded-lg shadow">${((window.RT_TG_SP || {})[t.slug] || {}).xem ? \'Xem thử · khách chưa thấy\' : t.badge}</span>')
js += r'''
/* Nút «Xem thêm tour» (chị Hân 30/12/2026): tour còn lại trong danh mục «Tour trọn gói» ẩn sau nút, bấm mới hiện */
(function () {
  var cu = window.renderTourCatalog;
  if (typeof cu !== 'function') return;
  var mo = false;
  window.renderTourCatalog = function () {
    cu.apply(this, arguments);
    var g = document.getElementById('tourCatalogGrid');
    if (!g) return;
    var an = g.querySelectorAll('[data-rt-them]'), nut = document.getElementById('rt-tg-xem-them');
    if (!an.length) { if (nut) nut.remove(); return; }
    if (!nut) {
      nut = document.createElement('div'); nut.id = 'rt-tg-xem-them'; nut.className = 'rt-tg-xem-them';
      g.insertAdjacentElement('afterend', nut);
      nut.addEventListener('click', function (e) {
        if (!e.target.closest('button')) return;
        mo = !mo; window.renderTourCatalog();
        if (!mo) g.scrollIntoView({ block: 'start' });
      });
    }
    [].forEach.call(an, function (a) { a.style.display = mo ? '' : 'none'; });
    nut.innerHTML = '<button type="button">' + (mo ? 'Thu gọn ▲' : 'Xem thêm ' + an.length + ' tour ▼') + '</button>';
  };
})();
'''
# Nhãn trái ảnh thẻ tour: «Nhóm khách phù hợp» (ô rt_tg_nhom_khach, chị Hân 30/12/2026) thay «Mã CT…»
js = thay(js, "badge: p.tag && p.tag !== p.code ? p.tag : (p.code ? 'Mã ' + p.code : 'Tour trọn gói')",
          "badge: (p.ct && p.ct.nhom_khach) || (p.tag && p.tag !== p.code ? p.tag : 'Tour trọn gói')")
js = thay(js, "TOURS.push({ id: 't' + (i + 1), code:", "TOURS.push({ id: 't' + (i + 1), slug: p.slug, ct: p.ct || {}, ngung: !!((window.RT_TG_SP || {})[p.slug] || {}).ngung, code:")
# Ô «Ngưng bán» (chị Hân 29/12/2026): thẻ danh mục ghi «Ngưng bán» thay giá; trang chi tiết khoá giữ chỗ / tư vấn
js = thay(js, "<strong class=\"text-lg sm:text-xl font-extrabold text-rose-600\">${fmtVND(t.price)}</strong>",
          "<strong class=\"text-lg sm:text-xl font-extrabold text-rose-600${t.ngung ? ' rt-ngung-gia' : ''}\">${t.ngung ? 'Ngưng bán' : fmtVND(t.price)}</strong>")
js += r"""
/* Ô «Ngưng bán» của sản phẩm (chị Hân 29/12/2026): khoá giữ chỗ / tư vấn, hiện thông báo */
window.addEventListener('DOMContentLoaded', function () {
  var s = (window.RT_TG_SP || {})[window.RT_TG_CHI_TIET];
  if (!s || !s.ngung) return;
  document.documentElement.classList.add('rt-sp-ngung');
  window.openBookingModal = function () {};
  var tin = '<p class="rt-ngung-tin">Tour này hiện ngưng bán. Vui lòng chọn tour khác hoặc liên hệ Rooty Trip (088.606.8886) để được tư vấn.</p><a class="rt-ngung-goi" href="tel:0886068886">📞 Liên hệ Rooty Trip</a>';
  ['td-btn-hold', 'cd-btn-hold'].forEach(function (id) {
    var b = document.getElementById(id);
    if (b && !b.parentNode.querySelector('.rt-ngung-tin')) b.insertAdjacentHTML('beforebegin', tin);
  });
  var m = document.getElementById('mob-btn-hold');
  if (m && !m.parentNode.querySelector('.rt-ngung-goi')) m.insertAdjacentHTML('afterend', '<a class="rt-ngung-goi" href="tel:0886068886">📞 Ngưng bán · Gọi Rooty</a>');
});
"""
js = thay(js, "highlights6: p.items.slice(0, 6)", "highlights6: (p.noi_bat || p.items).slice(0, 6)")
# 2) thẻ tour → trang sản phẩm thật (giữ kiểu nút / khung ảnh của bản local; tên tour là link thật)
js = thay(js, """<div class="relative aspect-[16/10] bg-brand overflow-hidden cursor-pointer group" onclick="openTourDetail('${t.id}')">""",
          """<div class="relative aspect-[16/10] bg-brand overflow-hidden cursor-pointer group" data-href="${t.url}" onclick="location.href=this.dataset.href">""")
js = thay(js, """<h3 onclick="openTourDetail('${t.id}')" class=""", """<h3 class=""")
js = thay(js, """              ${t.title}\n            </h3>""", """              <a href="${t.url}">${t.title}</a>\n            </h3>""")
js = thay(js, """<button type="button" onclick="openTourDetail('${t.id}')" class=""",
          """<button type="button" data-href="${t.url}" onclick="location.href=this.dataset.href" class=""")
# 3) gửi đặt tour: bỏ bản demo (mã tiếp nhận giả) — gui.js thay bằng gửi Contact Form 7
a = js.index('    function submitBookingDemo() {')
b = js.index('    function showLinkedPage() {')
assert 'RT-HOLD-2026' in js[a:b]
js = js[:a] + js[b:]
a = js.index('  /* ---- Gửi yêu cầu: không hứa «15 phút», không mã tiếp nhận ---- */')
b = js.index('  /* Số đếm trong nút lọc: theo dữ liệu thật */')
assert 'successCodeBadge' in js[a:b]
js = js[:a] + js[b:]
assert 'RT-HOLD' not in js and 'RT-TV-2026' not in js and 'successCodeBadge' not in js and 'submitBookingDemo' not in js
# 4) khởi động: danh sách vẽ thẻ tour; trang sản phẩm mở chi tiết đúng tour, không đổi hash (bỏ điều hướng #… giữa 4 trang của mẫu)
js = thay(js, """    window.addEventListener('hashchange', showLinkedPage);

    // INIT ON LOAD
    window.addEventListener('DOMContentLoaded', () => {
      renderTourCatalog();
      renderComboCatalog();
      renderTourDetail();
      renderComboDetail();
      showLinkedPage();
    });""", """    // INIT ON LOAD — trang danh sách: thẻ tour; trang sản phẩm: chi tiết tour đó (window.RT_TG_CHI_TIET = slug)
    window.addEventListener('DOMContentLoaded', () => {
      if (document.getElementById('tourCatalogGrid')) renderTourCatalog();
      const ct = window.RT_TG_CHI_TIET && TOURS.find(t => t.slug === window.RT_TG_CHI_TIET);
      if (ct && document.getElementById('page-tour-detail')) { openTourDetail(ct.id, false); if (typeof rtCT === 'function') rtCT(ct); if (typeof window.rtKsMacDinh === 'function') window.rtKsMacDinh(); }
    });""")
js = thay(js, """  if (typeof renderTourCatalog === 'function') renderTourCatalog();
  if (typeof renderComboCatalog === 'function') renderComboCatalog();""",
          """  if (typeof renderTourCatalog === 'function' && document.getElementById('tourCatalogGrid')) renderTourCatalog();""")

# Chị Hân 28/12/2026: chi tiết tour trọn gói hiện lại mục «Phân bổ khách sạn theo từng đêm» (combo vẫn ẩn)
js = thay(js, "  ['#page-tour-detail', '#page-combo-detail'].forEach(function (trang) {\n    var bo = [].filter.call(document.querySelectorAll(trang + ' section h2'), function (h) { return /Phân Bổ Khách Sạn/i.test(h.textContent); })[0];",
          "  ['#page-combo-detail'].forEach(function (trang) {\n    var bo = [].filter.call(document.querySelectorAll(trang + ' section h2'), function (h) { return /Phân Bổ Khách Sạn/i.test(h.textContent); })[0];")
# Lịch trình nhập tay trong CMS (ô «Lịch trình (giao diện mới)» của sản phẩm) thay cho lịch trình tự đọc
js = thay(js, "te = t.tiers && t.tiers.length ? Math.round(t.price * 0.75) : 0;",
          "pt = rtPT(t), te = pt ? Math.round(t.price * pt / 100) : 0;")
js = thay(js, "te ? fmtVND(te) + ' / bé (75%)'", "te ? fmtVND(te) + ' / bé (' + pt + '%)'")
js = thay(js, "g('td-sb-infant-sub', 'Dưới 1m: miễn phí tour')", "g('td-sb-infant-sub', 'Miễn phí tour')")
js = thay(js, "g('td-sb-breakdown-mini', 'Giá tour đã gồm VAT 8%'", "g('td-sb-breakdown-mini', (t.ct && t.ct.gia_ghi_chu) || 'Giá tour đã gồm VAT 8%'")
js = thay(js, "document.getElementById('td-itinerary-list').innerHTML = activeTour.itinerary.map(d => `",
          "document.getElementById('td-itinerary-list').innerHTML = ((typeof rtLT === 'function' && rtLT(activeTour)) || activeTour.itinerary).map(d => `")
# Lịch ẩn của mẫu chỉ có dữ liệu vài tháng: ngày đi ngoài các tháng đó thì không vẽ lịch (tránh lỗi)
js = thay(js, "  var lichCu = renderTourCalendar;", "  var lichGoc = renderTourCalendar, lichCu = function () { if (TOUR_CALENDAR[tourMonth]) lichGoc(); };")
# Trang danh mục: banner / số liệu / ảnh / Cẩm nang / Câu hỏi thường gặp lấy từ CMS page 2496 (window.RT_TG_DS)
js = thay(js, """  banner1(document.querySelector('#page-tour-catalog .rt-banner-2'),
    [[TOURS.length, 'Chương trình tour'], [thoiLuong(TOURS), 'Lịch trình'], ['2025', 'Đời xe công ty']],
    [V[0], V[3], V[1]],""", """  rtDsChu(document.querySelector('#page-tour-catalog .rt-banner-2'));
  banner1(document.querySelector('#page-tour-catalog .rt-banner-2'),
    rtDsSo([[TOURS.length, 'Chương trình tour'], [thoiLuong(TOURS), 'Lịch trình'], ['2025', 'Đời xe công ty']]),
    rtDsAnh([V[0], V[3], V[1]]),""")
js = thay(js, "      if (document.getElementById('tourCatalogGrid')) renderTourCatalog();",
          "      if (document.getElementById('tourCatalogGrid')) { renderTourCatalog(); rtDsCuoi(); }")
js += r"""
/* ---- Nội dung trang danh mục từ CMS (window.RT_TG_DS); ô trống giữ mặc định của mẫu ---- */
function rtDsE(s) { return String(s == null ? '' : s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); }
function rtDsChu(b) {
  var d = window.RT_TG_DS || {};
  if (!b) return;
  var nhan = b.querySelector('[class$="-badge"]'), h1 = b.querySelector('h1'), mo = b.querySelector('[class$="-desc"]');
  if (nhan && d.nhan) nhan.textContent = d.nhan;
  if (h1 && (d.tieu_de || d.tieu_de_mau)) {
    var sp = h1.querySelector('span');
    h1.innerHTML = rtDsE(d.tieu_de || h1.firstChild.textContent.trim()) + ' <span>' + rtDsE(d.tieu_de_mau || (sp ? sp.textContent : '')) + '</span>';
  }
  if (mo && d.mo_ta) mo.textContent = d.mo_ta;
}
function rtDsSo(mac) { var d = window.RT_TG_DS || {}; return d.so && d.so.length ? d.so.map(function (x) { return [rtDsE(x[0]), rtDsE(x[1])]; }) : mac; }
function rtDsAnh(mac) { var d = window.RT_TG_DS || {}; return d.anh && d.anh.length ? d.anh : mac; }
function rtDsCuoi() {
  var d = window.RT_TG_DS, cn = [].filter.call(document.querySelectorAll('#page-tour-catalog h3'), function (h) { return /Cẩm nang/.test(h.textContent); })[0];
  var hoi = [].filter.call(document.querySelectorAll('#page-tour-catalog h3'), function (h) { return /Câu hỏi thường gặp/.test(h.textContent); })[0];
  if (!d) return;
  var khoiCn = cn && cn.closest('[class~="lg:col-span-2"]'), khoiHoi = hoi && hoi.parentElement;
  if (khoiCn) {
    if (!d.bai || !d.bai.length) khoiCn.style.display = 'none';
    else {
      if (d.cn_tieu_de) cn.textContent = d.cn_tieu_de;
      var g = khoiCn.querySelector('span'); if (g && d.cn_nhan) g.textContent = d.cn_nhan;
      khoiCn.querySelector('.grid').innerHTML = d.bai.map(function (b) {
        return '<a href="' + rtDsE(b.url) + '" class="block rounded-xl border border-slate-100 bg-slate-50 overflow-hidden hover:border-brand/30 transition">' +
          (b.img ? '<img src="' + rtDsE(b.img) + '" alt="' + rtDsE(b.ten) + '" class="w-full h-36 object-cover" loading="lazy">' : '') +
          '<div class="p-4">' + (b.cat ? '<span class="text-[11px] font-extrabold text-brand uppercase">Cùng đọc · ' + rtDsE(b.cat) + '</span>' : '') +
          '<h4 class="font-bold text-sm text-slate-900 mt-1 line-clamp-2">' + rtDsE(b.ten) + '</h4>' +
          (b.tom ? '<p class="text-xs text-slate-500 mt-1.5 line-clamp-2">' + rtDsE(b.tom) + '</p>' : '') + '</div></a>';
      }).join('');
    }
  }
  if (khoiHoi) {
    if (!d.faq || !d.faq.length) khoiHoi.style.display = 'none';
    else khoiHoi.querySelector('[class~="space-y-2.5"]').innerHTML = d.faq.map(function (f, i) {
      return '<div class="border border-slate-200 rounded-xl overflow-hidden"><button type="button" onclick="this.nextElementSibling.classList.toggle(&quot;hidden&quot;)" class="w-full px-4 py-3 text-left font-bold text-slate-800 bg-slate-50 flex justify-between items-center"><span>' + rtDsE(f.h) + '</span><span>▾</span></button>' +
        '<div class="' + (i ? 'hidden ' : '') + 'px-4 py-3 text-slate-600 bg-white border-t border-slate-100 text-xs leading-relaxed">' + f.d + '</div></div>';
    }).join('');
  }
  if (khoiCn && khoiHoi && khoiCn.style.display === 'none' && khoiHoi.style.display === 'none') khoiCn.parentElement.style.display = 'none';
}
"""
# Giá theo ngày đi (chị Hân 28/12/2026): giá người lớn theo dòng «Giá theo ngày đi» khớp ngày khách chọn; ô ngày mở 12 tháng tới
js = thay(js, """  function giaTheoKhach() {
    activeTour.price = activeTour.basePrice;
  }""", """  function giaTheoKhach() {
    activeTour.price = typeof rtGiaNguoiLon === 'function' ? rtGiaNguoiLon(activeTour) : activeTour.basePrice;
  }""")
js = thay(js, """min="' +
      tatCa[0].iso + '" max="' + tatCa[tatCa.length - 1].iso + '" value""", """min="' +
      rtNgayIso(1) + '" max="' + rtNgayIso(365) + '" value""")
js = thay(js, "      if (!d) { this.value = tourDateObj.iso; return; }",
          "      if (!d && v >= rtNgayIso(1) && v <= rtNgayIso(365)) d = { iso: v, label: v.slice(8, 10) + '/' + v.slice(5, 7), weekday: '', surcharge: 0, seats: 'Rooty xác nhận', hot: false, consultOnly: false };\n      if (!d) { this.value = tourDateObj.iso; return; }")
js += r"""
/* Ngày (giờ máy khách) cách hôm nay n ngày, dạng YYYY-MM-DD */
function rtNgayIso(n) {
  var d = new Date(); d.setDate(d.getDate() + n);
  return d.getFullYear() + '-' + ('0' + (d.getMonth() + 1)).slice(-2) + '-' + ('0' + d.getDate()).slice(-2);
}
/* Dòng «Giá theo ngày đi» khớp ngày (dòng trên ưu tiên); null = giá sản phẩm */
function rtGiaNgay(t, iso) {
  var ds = (t && t.ct && t.ct.gnd) || [];
  for (var i = 0; i < ds.length; i++) if (iso && iso >= ds[i].tu && iso <= ds[i].den) return ds[i];
  return null;
}
/* Bậc giá theo số khách (chị Hân 29/12/2026, bảng giá 03.2): «Loại gói dịch vụ» của Single Product, số khách = người lớn + trẻ em */
function rtBacDs(t) { var c = (t && t.ct) || {}; return (c.ghep && c.ghep.length ? c.ghep : c.bac) || []; }
function rtBacTai(ds, n) {
  for (var i = 0; i < ds.length; i++) if (n >= ds[i].tu && (!ds[i].den || n <= ds[i].den)) return ds[i];
  return null;
}
function rtBac(t) {
  var c = (t && t.ct) || {}, n = (tourPax.adult || 0) + (c.luy ? 0 : (tourPax.child || 0));
  return rtBacTai(rtBacDs(t), n);
}
/* Lũy tiến (vd CT3): vé người lớn thứ i tính theo bậc chứa i → giá trung bình mỗi người lớn */
function rtLuy(t) {
  var ds = rtBacDs(t), a = Math.max(tourPax.adult || 0, 1), tong = 0, nhom = [];
  for (var i = 1; i <= a; i++) {
    var b = rtBacTai(ds, i) || ds[ds.length - 1];
    tong += b.gia;
    if (nhom.length && nhom[nhom.length - 1].gia === b.gia) nhom[nhom.length - 1].so++; else nhom.push({ gia: b.gia, so: 1 });
  }
  return { tb: tong / a, nhom: nhom };
}
/* Giá người lớn: bậc số khách (không có bậc = giá sản phẩm), rồi «Giá theo ngày đi»: giá cố định hoặc + % trên giá đó */
function rtGiaNguoiLon(t) {
  var r = rtGiaNgay(t, tourDateObj && tourDateObj.iso), g;
  if (window.rtLoai === 'rieng') { // tour riêng: giá mỗi khách theo số khách trong đoàn; ngày lễ chỉ cộng %
    var x = rtRieng(t);
    g = x.gia || t.basePrice;
    return r && r.kieu === 'pt' ? Math.round(g * (1 + r.gia / 100) / 1000) * 1000 : g;
  }
  var b = rtBac(t);
  g = t.ct && t.ct.luy && rtBacDs(t).length ? rtLuy(t).tb : (b ? b.gia : t.basePrice);
  if (!r) return g;
  return r.kieu === 'pt' ? Math.round(g * (1 + r.gia / 100) / 1000) * 1000 : r.gia;
}
/* Tour riêng (VIP, bảng giá 03.2): giá mỗi khách theo đúng số khách (người lớn + trẻ em); dưới mức thấp nhất trả bằng tổng tiền của mức thấp nhất; quá bảng = Rooty báo giá */
function rtRieng(t) {
  var c = (t && t.ct) || {}, ds = c.rieng || [], ve = typeof c.rieng_te_ve === 'number' ? c.rieng_te_ve : 1;
  var n = (tourPax.adult || 0) + ve * (tourPax.child || 0), g = null;
  if (!ds.length) return {};
  if (n < ds[0][0]) {
    if (c.rieng_duoi === 'khong_ban') return { khong: ds[0][0] };
    return { gia: ds[0][0] * ds[0][1] / Math.max(n, 1), it: ds[0][0], goc: ds[0][1] };
  }
  if (c.rieng_max && n > c.rieng_max) return { bao: true };
  for (var i = 0; i < ds.length; i++) if (ds[i][0] <= n) g = ds[i][1]; // dòng lớn nhất ≤ số khách (dòng «10–11 vé» nhập là 10)
  return { gia: g };
}
/* Ghi bậc số khách + «Giá ngày đi dd/mm/yyyy · ghi chú» trước dòng ghi chú dưới đơn giá */
(function () {
  var cu = window.updateTourStickyBox;
  if (typeof cu !== 'function') return;
  window.updateTourStickyBox = function () {
    cu.apply(this, arguments);
    var rieng = window.rtLoai === 'rieng', b = rieng ? null : rtBac(activeTour), r = rtGiaNgay(activeTour, tourDateObj && tourDateObj.iso), e = document.getElementById('td-sb-breakdown-mini'), dau = '';
    if (rieng) {
      var ve = activeTour.ct && typeof activeTour.ct.rieng_te_ve === 'number' ? activeTour.ct.rieng_te_ve : 1;
      var x = rtRieng(activeTour), n = (tourPax.adult || 0) + ve * (tourPax.child || 0), tg = function (id, v) { var o = document.getElementById(id); if (o) o.textContent = v; };
      dau += 'Tour riêng (VIP) · đoàn ' + n + (ve !== 1 ? ' vé (trẻ em tính ' + ve + ' vé)' : ' khách') + ' · ';
      if (x.it) {
        var tong = x.it * x.goc * (r && r.kieu === 'pt' ? 1 + r.gia / 100 : 1);
        tg('td-sb-total', fmtVND(Math.round(tong / 1000) * 1000)); tg('mob-bar-total', fmtVND(Math.round(tong / 1000) * 1000));
        tg('td-sb-unit', fmtVND(x.goc)); tg('td-sb-adult-sub', fmtVND(x.goc) + ' / khách (mức ' + x.it + ' khách)');
        dau += 'Đoàn dưới ' + x.it + ' khách tính bằng tổng tiền mức ' + x.it + ' khách · ';
      }
      if (x.bao) { tg('td-sb-unit', 'Liên hệ'); tg('td-sb-total', 'Rooty báo giá'); tg('mob-bar-total', 'Rooty báo giá'); dau += 'Đoàn đông: Rooty Trip báo giá · '; }
      if (x.khong) { tg('td-sb-unit', 'Từ ' + x.khong + ' khách'); tg('td-sb-total', 'Chưa đủ khách'); tg('mob-bar-total', 'Chưa đủ khách'); dau += 'Tour riêng nhận đoàn từ ' + x.khong + ' khách (trẻ em tính 1/2) · '; }
      if (r && r.kieu !== 'pt') r = null;
    }
    if (!rieng && activeTour.ct && activeTour.ct.luy && rtBacDs(activeTour).length) {
      dau += 'Giá lũy tiến: ' + rtLuy(activeTour).nhom.map(function (z) { return z.so + ' vé × ' + fmtVND(z.gia); }).join(' + ') + ' · ';
      b = null;
    }
    if (b) dau += 'Giá đoàn ' + b.ten + ' · ';
    if (r) dau += 'Giá ngày đi ' + tourDateObj.iso.split('-').reverse().join('/') + (r.kieu === 'pt' ? ' (+' + r.gia + '%)' : '') + (r.ghi ? ' · ' + r.ghi : '') + ' · ';
    if (e && dau) e.textContent = dau + e.textContent;
    // Chị Hân 29/12/2026: hiện khách sạn từng đêm trong hộp tóm tắt (giá phòng Rooty báo, không cộng vào tổng)
    var ks = document.getElementById('td-sb-nights-summary'), kh = ks && ks.parentElement;
    if (kh) {
      kh.classList.remove('hidden'); kh.style.display = 'block';
      if (!kh.querySelector('.rt-ks-ghi')) kh.insertAdjacentHTML('beforeend', '<div class="rt-ks-ghi text-[11px] text-slate-500 mt-1">Giá phòng: Rooty báo giá, chưa cộng vào tổng dự kiến.</div>');
    }
  };
})();
"""
js += r"""
/* % giá trẻ em: ô «Giá trẻ em (%)» của sản phẩm; trống = tour có giá theo số khách (CT7–CT10) 75%, tour khác Rooty báo giá */
function rtPT(t) {
  var c = (t && t.ct) || {};
  if (window.rtLoai === 'rieng' && typeof c.te_rieng_pt === 'number') return c.te_rieng_pt;
  if (typeof c.te_pt === 'number') return c.te_pt;
  return t && t.tiers && t.tiers.length ? 75 : 0;
}
/* Trang chi tiết: nhãn số khách, mục «Bao gồm» + «Chính sách trẻ em» lấy từ khung Single Product, ngày khởi hành lên đầu hộp đặt */
function rtCT(t) {
  var c = t.ct || {};
  var nhan = function (id, v) {
    var e = document.getElementById(id), o = e && e.parentElement && e.parentElement.firstElementChild;
    if (o && v) o.textContent = v;
  };
  nhan('td-sb-adult-sub', c.nhan_nl); nhan('td-sb-child-sub', c.nhan_te); nhan('td-sb-infant-sub', c.nhan_eb);
  var h2 = [].filter.call(document.querySelectorAll('#page-tour-detail section h2'), function (h) { return /Bao gồm/i.test(h.textContent); })[0];
  var sec = h2 && h2.closest('section');
  if (sec && c.bao_gom) {
    // tách nội dung «Tour bao gồm» của Single Product theo tiêu đề: bao gồm · không/chưa bao gồm · quà tặng · lưu ý
    var tam = document.createElement('div'); tam.innerHTML = c.bao_gom;
    // bảng (vd so sánh gói) giữ nguyên dạng bảng, đặt dưới 2 cột; câu dẫn ngay trước bảng làm tiêu đề bảng
    var bang = [].map.call(tam.querySelectorAll('table'), function (tb) {
      var truoc = tb.previousElementSibling, tieu = '';
      if (truoc && truoc.tagName === 'P' && truoc.textContent.trim().length <= 120) { tieu = truoc.textContent.trim(); truoc.remove(); }
      tb.remove();
      return '<div class="rt-bang">' + (tieu ? '<strong class="text-slate-900 block mb-2">' + tieu.replace(/</g, '&lt;') + '</strong>' : '') + '<div class="rt-bang-cuon">' + tb.outerHTML + '</div></div>';
    });
    var phan = { bao: [], chua: [], qua: [], luu: [] }, cur = 'bao';
    [].forEach.call(tam.querySelectorAll('li, p, h1, h2, h3, h4, h5'), function (n) {
      if (n.tagName !== 'LI' && n.closest('li')) return;
      var t = n.textContent.replace(/\s+/g, ' ').trim();
      if (!t) return;
      var tieu = /^H/.test(n.tagName) || (n.tagName === 'P' && t.length <= 70 && (/:$/.test(t) || (n.querySelector('strong,b') && n.querySelector('strong,b').textContent.trim() === t)));
      if (tieu) {
        if (/không bao gồm|chưa bao gồm/i.test(t)) { cur = 'chua'; return; }
        if (/quà tặng/i.test(t)) { cur = 'qua'; return; }
        if (/^lưu ý/i.test(t)) { cur = 'luu'; return; }
        if (/bao gồm/i.test(t)) { cur = 'bao'; return; }
        phan[cur].push({ nhom: t.replace(/:$/, '') }); return;
      }
      if (n.tagName === 'P' && !phan[cur].length && /bao gồm|dưới đây|các khoản/i.test(t)) return; // câu dẫn đầu mục
      phan[cur].push({ html: n.innerHTML.trim() });
    });
    var ve = function (ds) {
      return ds.map(function (x) {
        return x.nhom ? '<li class="font-extrabold text-slate-900 pt-1">' + x.nhom.replace(/</g, '&lt;') + '</li>' : '<li>• ' + x.html + '</li>';
      }).join('');
    };
    var cot = sec.querySelectorAll('.grid ul');
    if (cot[0]) cot[0].innerHTML = ve(phan.bao) + (phan.qua.length ? '<li class="font-extrabold text-amber-700 pt-1">🎁 Quà tặng</li>' + ve(phan.qua) : '');
    if (cot[1]) cot[1].innerHTML = phan.chua.length ? ve(phan.chua) : '<li>• Rooty tư vấn cụ thể khi báo giá.</li>';
    if (bang.length && cot[0]) cot[0].closest('.grid').insertAdjacentHTML('afterend', bang.join(''));
    if (phan.luu.length) {
      var hop = sec.querySelector('.bg-slate-50');
      if (hop) hop.insertAdjacentHTML('beforeend', '<div class="pt-2 border-t border-slate-200"><strong class="text-slate-900 block mb-1">📌 Lưu ý:</strong>' +
        phan.luu.map(function (x) { return x.nhom ? '<strong>' + x.nhom.replace(/</g, '&lt;') + '</strong><br>' : '• ' + x.html + '<br>'; }).join('') + '</div>');
    }
  }
  if (sec && c.tre_em) {
    var qd = sec.querySelector('.bg-slate-50 > div');
    if (qd) {
      var te = document.createElement('div'); te.innerHTML = c.tre_em;
      var dong = [].map.call(te.querySelectorAll('li'), function (li) { return '• ' + li.innerHTML.trim(); });
      if (!dong.length) dong = [te.innerHTML];
      qd.innerHTML = '<strong class="text-slate-900 block mb-1">👶 Chính sách trẻ em:</strong>' + dong.join('<br>');
    }
  }
  // Chị Hân 29/12/2026: «Bao gồm / Không bao gồm» trình bày như khung quy định trẻ em (khung xám, tiêu đề đậm, dòng «•»), thay 2 cột xanh/đỏ
  var luoi2 = sec && sec.querySelector('.grid'), cot2 = luoi2 ? luoi2.querySelectorAll('ul') : [];
  if (cot2.length >= 2) {
    var khoiBg = function (tieu, ul) {
      var dong = [].map.call(ul.children, function (li) {
        var t = li.innerHTML.replace(/^\s*•\s*/, '');
        return /font-extrabold/.test(li.className) ? '<strong class="text-slate-900 block mt-1">' + t + '</strong>' : '• ' + t + '<br>';
      }).join('');
      return '<div><strong class="text-slate-900 block mb-1">' + tieu + '</strong>' + dong + '</div>';
    };
    var hopBg = document.createElement('div');
    hopBg.className = 'rt-bg-hop bg-slate-50 border border-slate-200 rounded-xl p-4 text-xs sm:text-sm text-slate-600 leading-relaxed space-y-2';
    hopBg.innerHTML = khoiBg('✅ Giá tour bao gồm:', cot2[0]) + '<div class="pt-2 border-t border-slate-200">' + khoiBg('❌ Giá tour chưa bao gồm:', cot2[1]).replace(/^<div>|<\/div>$/g, '') + '</div>';
    luoi2.replaceWith(hopBg);
  }
  // Chị Hân 29/12/2026: chính sách (trẻ em, vé theo độ tuổi, lưu ý) thành mục riêng ngay sau mục «Bao gồm»
  var csHop = sec && [].filter.call(sec.querySelectorAll('.bg-slate-50'), function (x) { return !x.classList.contains('rt-bg-hop'); })[0];
  if (csHop && !document.getElementById('rt-chinh-sach')) {
    var h2bg = sec.querySelector('h2'), so = h2bg && (h2bg.textContent.match(/(\d+)\./) || [])[1];
    if (h2bg) h2bg.innerHTML = h2bg.innerHTML.replace(/Dịch vụ Bao gồm, Không bao gồm &amp; Quy định Trẻ em/, 'Dịch vụ bao gồm &amp; chưa bao gồm');
    var csSec = document.createElement('section');
    csSec.id = 'rt-chinh-sach';
    csSec.className = sec.className;
    csSec.innerHTML = '<h2 class="text-lg font-extrabold text-slate-900">📌 ' + (so ? (+so + 1) + '. ' : '') + 'Chính sách trẻ em, vé &amp; lưu ý</h2>';
    csSec.appendChild(csHop);
    sec.after(csSec);
  }
  // Chọn Tour ghép / Tour riêng (VIP) — chỉ tour có bảng giá tour riêng trong CMS
  var dem0 = document.getElementById('td-pax-adult'), khoi0 = dem0 && dem0.closest('[class~="space-y-2.5"]');
  if (c.rieng && c.rieng.length && khoi0 && !document.getElementById('rt-loai')) {
    window.rtLoai = 'ghep';
    var lo = document.createElement('div');
    lo.id = 'rt-loai'; lo.className = 'rt-loai';
    lo.innerHTML = '<button type="button" data-loai="ghep" class="on">Tour ghép</button><button type="button" data-loai="rieng">Tour riêng (VIP)</button>';
    khoi0.parentNode.insertBefore(lo, khoi0);
    lo.addEventListener('click', function (ev) {
      var bt = ev.target.closest('button'); if (!bt) return;
      window.rtLoai = bt.dataset.loai;
      [].forEach.call(lo.children, function (x) { x.classList.toggle('on', x === bt); });
      updateTourStickyBox();
    });
  }
  // ô chọn ngày được tạo sau khi trang dựng xong → chờ rồi dời lên đầu khối số khách
  var lan = 0;
  (function doi() {
    var ngay = document.getElementById('td-date-input'), hang = ngay && ngay.closest('.flex');
    var dem = document.getElementById('td-pax-adult'), khoi = dem && dem.closest('[class~="space-y-2.5"]');
    if (hang && khoi) {
      if (!hang.classList.contains('rt-ngay-dau')) { hang.classList.add('rt-ngay-dau'); khoi.insertBefore(hang, khoi.firstChild); }
    } else if (lan++ < 40) setTimeout(doi, 250);
  })();
}
function rtLT(t) {
  var x = ((window.RT_TG_SP || {})[t && t.slug] || {}).lt;
  if (!x || !x.length) return null;
  var e = function (s) { return String(s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); };
  var gio = /^(\d|Buổi|Sáng|Trưa|Chiều|Tối|Đêm)/i;
  return x.map(function (d, i) {
    return { day: 'NGÀY ' + (i + 1), title: e(d.ten || ''), meals: e(d.an || 'Theo chương trình'), slots: (d.moc || []).map(function (m) {
      var laGio = gio.test(m.gio), dau = laGio ? m.ten : [m.gio, m.ten].filter(Boolean).join(' – ');
      return { time: laGio ? e(m.gio) : '', desc: (dau ? '<div class="text-slate-800">' + e(dau) + '</div>' : '') + (m.nd ? '<div class="rt-lt-nd">' + m.nd + '</div>' : '') };
    }) };
  });
}
"""
js = thay(js, "<span>Giờ chạy: <strong>${f.dep} → ${f.arr}</strong></span>", "<span>Giờ chạy: <strong>${f.arr ? f.dep + ' → ' + f.arr : f.dep}</strong></span>", 4)
# Vé tàu (chị Hân 29/12/2026, giá + giờ Superdong): chuyến tàu nhập ở page 2496 tab «Vé tàu» (window.RT_TG_TAU) thay «Rooty báo giá»
js += r"""
(function () {
  var T = window.RT_TG_TAU || {}, ds = T.ds || [];
  if (typeof FLIGHT_OPTIONS === 'undefined') return;
  ['ferry', 'hatien'].forEach(function (k) {
    var r = FLIGHT_OPTIONS[k]; if (!r) return;
    var lay = function (chieu) {
      return ds.filter(function (x) { return x.tuyen === k && x.chieu === chieu; }).map(function (x, i) {
        var co = /\d{1,2}:\d{2}/.test(x.gio);
        return { id: k + '-' + chieu + i, airline: x.hang || 'Tàu cao tốc', code: co ? 'Khởi hành ' + x.gio : 'Rooty báo giờ khi đặt', dep: co ? x.gio : 'Rooty báo giờ khi đặt', arr: '',
          bag: x.te ? 'Trẻ em: ' + fmtVND(x.te) : 'Giá trẻ em: Rooty báo', price: x.nl, te: x.te, checkFare: !x.nl };
      });
    };
    var di = lay('di'), ve = lay('ve');
    if (di.length) r.outbound = di;
    if (ve.length) r.inbound = ve;
    if (k === 'hatien' && di.length) { r.label = 'Tàu Hà Tiên ⇄ Phú Quốc'; r.portNote = 'Tàu cao tốc Hà Tiên ⇄ Phú Quốc' + (T.ghi ? ' · ' + T.ghi : ''); }
    else if (di.length && T.ghi) r.portNote = (r.portNote || '') + ' · ' + T.ghi;
  });
  // tên tuyến Hà Tiên trong ô chọn (nút gốc ghi «Phà Hà Tiên»)
  if (ds.some(function (x) { return x.tuyen === 'hatien'; })) document.addEventListener('DOMContentLoaded', function () {
    setTimeout(function () {
      var o = document.querySelector('#td-route-sel option[value="hatien"]'); if (o) o.textContent = '🚢 Tàu Hà Tiên ⇄ Phú Quốc';
    }, 0);
  });
  // cộng tiền vé tàu khứ hồi vào tổng dự kiến (người lớn + trẻ em)
  var cu = window.updateTourStickyBox;
  if (typeof cu !== 'function') return;
  window.updateTourStickyBox = function () {
    cu.apply(this, arguments);
    if (tourRouteKey !== 'ferry' && tourRouteKey !== 'hatien') return;
    var r = FLIGHT_OPTIONS[tourRouteKey], o = r.outbound[selectedOutIdx] || r.outbound[0], v = r.inbound[selectedInIdx] || r.inbound[0];
    if (!o || !v || !o.price || !v.price) return;
    var them = (tourPax.adult || 0) * (o.price + v.price) + (tourPax.child || 0) * ((o.te || 0) + (v.te || 0));
    var g = function (id) { return document.getElementById(id); }, t = g('td-sb-total'), n = t ? parseInt(t.textContent.replace(/\D/g, ''), 10) : 0;
    if (n > 0) { t.textContent = fmtVND(n + them); if (g('mob-bar-total')) g('mob-bar-total').textContent = fmtVND(n + them); }
    if (g('td-sb-trans')) g('td-sb-trans').textContent = 'Vé tàu khứ hồi +' + fmtVND(them);
  };
})();
"""
# Khách sạn mục 2 nối «Khách sạn (trang chi tiết)» (chị Hân 29/12/2026): giá từ (giá bán công khai) + link xem phòng; thêm KS chỉ có trang chi tiết (khu Bắc / Nam Đảo)
js += r"""
(function () {
  var K = window.RT_TG_KS || [];
  if (!K.length || typeof PARTNER_HOTELS === 'undefined') return;
  var khuCua = function (k) { return /Bắc Đảo|Vinpearl|Gành Dầu|Bãi Dài|Grand World/i.test(k) ? 'Bắc Đảo' : (/An Thới|Địa Trung Hải|Sunset|Hòn Thơm|Bãi Khem|Bãi Sao/i.test(k) ? 'Nam Đảo' : ''); };
  var DL = window.RT_TG_DL || {}, co = {};
  if (DL.chi_cpt) PARTNER_HOTELS.length = 0; // chỉ khách sạn trong «Khách sạn (trang chi tiết)» (page 2496, tab «Đi lại & khách sạn»)
  PARTNER_HOTELS.forEach(function (h) {
    var x = K.filter(function (k) { return k.ma === h.name; })[0];
    if (x) { h.rtGia = x.gia; h.rtUrl = x.url; h.rtId = x.id; co[x.ma] = 1; }
  });
  K.forEach(function (x) {
    var khu = khuCua(x.khu + ' ' + x.dc);
    if (co[x.ma] || !khu) return;
    PARTNER_HOTELS.push({ id: 'ks' + x.id, rtId: x.id, name: x.ma, area: khu, location: x.dc || x.khu || khu, stars: x.sao ? x.sao + ' Sao' : 'Khách sạn', room: 'Theo khách sạn', perk: 'Rooty báo giá theo ngày',
      pricePerNight: 0, tourSurcharge: 0, img: '', rtGia: x.gia, rtUrl: x.url });
  });
  var tim = function (id) { return PARTNER_HOTELS.filter(function (h) { return h.id === id; })[0]; };
  // khách sạn chọn sẵn theo số đêm (CMS); mẫu chọn nhanh chỉ đặt khu → khách sạn chọn sẵn cùng khu được giữ
  var macDinh = function () {
    var ds = ((DL.mac || {})[tourNightsConfig.length] || []);
    tourNightsConfig.forEach(function (n, i) {
      var h = PARTNER_HOTELS.filter(function (x) { return x.rtId && x.rtId === ds[i]; })[0];
      if (h && h.area === n.area) n.hotelId = h.id;
      else if (!tim(n.hotelId) || tim(n.hotelId).area !== n.area) { var d = PARTNER_HOTELS.filter(function (x) { return x.area === n.area; })[0]; if (d) n.hotelId = d.id; }
    });
  };
  // gọi sau khi mở tour (rtCT): code gốc đặt lại khách sạn mặc định của bản mẫu
  window.rtKsMacDinh = function () {
    var ds = ((DL.mac || {})[tourNightsConfig.length] || []).filter(Boolean);
    var hs = ds.map(function (id) { return PARTNER_HOTELS.filter(function (x) { return x.rtId === id; })[0]; });
    if (ds.length === tourNightsConfig.length && hs.every(Boolean)) tourNightsConfig.forEach(function (n, i) { n.area = hs[i].area; n.hotelId = hs[i].id; });
    else macDinh();
    renderTourNightHotels(); updateTourStickyBox();
  };
  ['setTourNights', 'applyTourHotelPreset'].forEach(function (f) {
    var goc = window[f]; if (typeof goc !== 'function') return;
    window[f] = function () { goc.apply(this, arguments); macDinh(); renderTourNightHotels(); updateTourStickyBox(); };
  });
  // Chữ mục 1 từ CMS
  var doiChu = function () {
    var sec = document.getElementById('td-route-land'); sec = sec && sec.closest('section'); if (!sec) return;
    if (DL.m1_mo_ta) { var p = sec.querySelector('h2 + p, h2 ~ p'); if (p) p.textContent = DL.m1_mo_ta; }
    if (DL.m1_nhan) [].forEach.call(sec.querySelectorAll('span, div'), function (e) { if (e.children.length === 0 && /Rooty báo giá/.test(e.textContent) && /Vé máy bay/.test(e.textContent)) e.textContent = DL.m1_nhan; });
    var box = document.getElementById('td-flight-selector-box');
    if (box && (DL.land_ten || DL.land_mo_ta)) [].forEach.call(box.querySelectorAll('*'), function (e) {
      if (e.children.length) return;
      if (DL.land_ten && /^Gói Land Tour/.test(e.textContent.trim())) e.textContent = DL.land_ten;
      else if (DL.land_mo_ta && /^Xe du lịch & HDV Rooty Trip đón tiễn/.test(e.textContent.trim())) e.textContent = DL.land_mo_ta;
    });
  };
  if (typeof renderTourFlights === 'function') {
    var cuF = renderTourFlights;
    window.renderTourFlights = function () { cuF.apply(this, arguments); doiChu(); };
  }
  document.addEventListener('DOMContentLoaded', function () { setTimeout(doiChu, 0); });
  var dep = function (box) {
    if (!box) return;
    [].forEach.call(box.querySelectorAll('select'), function (s) {
      [].forEach.call(s.options, function (o) {
        var h = tim(o.value); if (!h) return;
        o.textContent = h.name + (h.rtGia ? ' · từ ' + fmtVND(h.rtGia) + '/đêm' : ' (Rooty báo giá)');
      });
      var h = tim(s.value), the = s.parentElement, l = the.querySelector('.rt-ks-xem');
      if (!l) { l = document.createElement('div'); l.className = 'rt-ks-xem'; the.appendChild(l); }
      l.innerHTML = h && h.rtUrl ? '<a href="' + h.rtUrl + '" target="_blank" rel="noopener">Xem phòng & giá →</a>' : '';
    });
  };
  if (typeof renderNightHotelCards === 'function') {
    var cuK = renderNightHotelCards;
    window.renderNightHotelCards = function (id) { cuK.apply(this, arguments); dep(document.getElementById(id)); };
  }
  var cu = window.updateTourStickyBox;
  if (typeof cu !== 'function') return;
  window.updateTourStickyBox = function () {
    cu.apply(this, arguments);
    var t = document.getElementById('td-sb-nights-summary');
    if (t && typeof tourNightsConfig !== 'undefined') t.innerHTML = tourNightsConfig.map(function (n, i) {
      var h = tim(n.hotelId) || {};
      return '<div class="flex justify-between gap-2"><span class="text-slate-500 font-semibold">Đêm ' + (i + 1) + ' (' + n.area + '):</span><span class="text-right">' + (h.name || '—') + (h.rtGia ? '<br><span class="text-[11px] text-brand">từ ' + fmtVND(h.rtGia) + '/đêm</span>' : '') + '</span></div>';
    }).join('');
  };
})();
"""
# Bỏ «Tùy chọn gửi kèm phương tiện qua Phà Hà Tiên» (xe máy / ô tô) ở chi tiết tour
js = thay(js, "      const hatienVehicleHtml = tourRouteKey === 'hatien' ? `", "      const hatienVehicleHtml = false ? `")
js = thay(js, "(2h30p · Hỗ trợ chở xe máy & ô tô)", "(khoảng 2h30p)")
# Chặng vé máy bay / tàu / phà: 5 nút → 1 ô chọn sổ xuống (chị Hân 28/12/2026: «để ra hết nhìn rối mắt»)
js += r"""
document.addEventListener('DOMContentLoaded', function () {
  var a = document.getElementById('td-route-land');
  if (!a || document.getElementById('td-route-sel')) return;
  var w = a.parentNode, s = document.createElement('select');
  s.id = 'td-route-sel'; s.className = 'rt-route-sel'; s.setAttribute('aria-label', 'Chọn cách đến Phú Quốc');
  [].forEach.call(w.querySelectorAll('button[id^="td-route-"]'), function (b) {
    var o = document.createElement('option');
    o.value = b.id.replace('td-route-', ''); o.textContent = b.textContent.trim().replace(/\s+/g, ' ');
    s.appendChild(o);
  });
  try { if (typeof tourRouteKey !== 'undefined') s.value = tourRouteKey; } catch (e) {}
  s.addEventListener('change', function () { setTourRoute(s.value); });
  var nhan = document.createElement('label'); nhan.className = 'rt-route-nhan'; nhan.htmlFor = 'td-route-sel'; nhan.textContent = 'Cách đến Phú Quốc';
  w.style.display = 'none'; w.after(nhan); nhan.after(s);
});
// «Chọn nhanh phân bổ» khách sạn: các nút → 1 ô chọn sổ xuống (chị Hân 28/12/2026); khung này vẽ lại mỗi lần đổi 3N2Đ/4N3Đ nên theo dõi và dựng lại
document.addEventListener('DOMContentLoaded', function () {
  var p = document.getElementById('td-hotel-presets');
  if (!p) return;
  var dung = function () {
    var nut = [].slice.call(p.querySelectorAll('button[onclick*="applyTourHotelPreset"]'));
    if (!nut.length || p.querySelector('select')) return;
    var s = document.createElement('select');
    s.className = 'rt-route-sel rt-preset-sel'; s.setAttribute('aria-label', 'Chọn nhanh phân bổ khách sạn');
    s.innerHTML = '<option value="">Chọn nhanh phân bổ Bắc / Nam Đảo…</option>' + nut.map(function (b) {
      var k = (b.getAttribute('onclick').match(/'([^']+)'/) || [])[1] || '';
      return '<option value="' + k + '">' + b.textContent.trim().replace(/\s+/g, ' ').replace(/</g, '&lt;') + '</option>';
    }).join('');
    s.addEventListener('change', function () { if (s.value) applyTourHotelPreset(s.value); });
    nut.forEach(function (b) { b.style.display = 'none'; });
    [].forEach.call(p.querySelectorAll('span'), function (x) { if (/Chọn nhanh/i.test(x.textContent)) x.style.display = 'none'; });
    p.appendChild(s);
  };
  dung();
  new MutationObserver(dung).observe(p, { childList: true });
});
"""

# ---------- Slug ----------
dl = re.search(r'var D = (\{.*?\}), KS = \[', js, re.S).group(1)
slugs = [t['slug'] for t in json.loads(dl)['tron_goi']['tours']]
assert len(slugs) == 9 and all(re.fullmatch(r'[a-z0-9-]+', s) for s in slugs)

# ---------- Ghép ----------
s = (D / 'tg.php').read_text(encoding='utf-8')
for k, v in {'/*SLUGS*/': ', '.join("'" + x + "'" for x in slugs),
             '/*CSS*/': css.rstrip() + '\n' + css_trang.rstrip() + '\n' + (D / 'tg.css').read_text(encoding='utf-8').rstrip() + '\n' + (D.parent / 'mobile-chung' / 'dt.css').read_text(encoding='utf-8').rstrip(),
             '/*PHU*/': phu, '/*BODY_DS*/': body_ds, '/*BODY_CT*/': body_ct, '/*JS*/': js.strip() + '\n' + (D.parent / 'mobile-chung' / 'dt.js').read_text(encoding='utf-8').rstrip(),
             '/*GUI*/': (D / 'gui.js').read_text(encoding='utf-8').rstrip()}.items():
    assert s.count(k) == 1 and 'RTTG' not in v, k
    s = s.replace(k, v)
assert '\r' not in s
s = s.replace('<?php\n', '', 1)
out = D / 'wpcode-tour-tron-goi.php'
# Bộ màu chung giao diện mới (chị Hân 30/12/2026): giá đỏ hồng, cam → vàng nghệ — reports/mau-chung/mau.py
import sys as _sys, pathlib as _pl
_sys.path.insert(0, str(_pl.Path(__file__).resolve().parents[1] / 'mau-chung'))
from mau import doi_mau
s = doi_mau(s)
out.write_text(s, encoding='utf-8', newline='\n')
print(out.name, len(s.encode('utf-8')), 'byte · body ds', len(body_ds), '· body ct', len(body_ct), '· js', len(js), '· slug', slugs)
