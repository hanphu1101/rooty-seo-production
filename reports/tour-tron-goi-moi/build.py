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
css_trang = hdr[hdr.index(moc):]  # thanh tìm dùng chung, banner, breadcrumb, thẻ tour, lịch trình, 4 ô nổi bật, bảng xổ, lịch…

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
      if (c.noi_bat && c.noi_bat.length) p.items = c.noi_bat;
      var q = {};
      [['q_luu_tru', 'luu_tru'], ['q_trai_nghiem', 'trai_nghiem'], ['q_dac_quyen', 'dac_quyen'], ['q_dua_don', 'dua_don']].forEach(function (k) { if (c[k[0]]) q[k[1]] = c[k[0]]; });
      p.quick = q;
    });
  })();
''')
js = thay(js, "TOURS.push({ id: 't' + (i + 1), code:", "TOURS.push({ id: 't' + (i + 1), slug: p.slug, ct: p.ct || {}, code:")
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
      if (ct && document.getElementById('page-tour-detail')) { openTourDetail(ct.id, false); if (typeof rtCT === 'function') rtCT(ct); }
    });""")
js = thay(js, """  if (typeof renderTourCatalog === 'function') renderTourCatalog();
  if (typeof renderComboCatalog === 'function') renderComboCatalog();""",
          """  if (typeof renderTourCatalog === 'function' && document.getElementById('tourCatalogGrid')) renderTourCatalog();""")

# Chị Hân 28/12/2026: chi tiết tour trọn gói hiện lại mục «Phân bổ khách sạn theo từng đêm» (combo vẫn ẩn)
js = thay(js, "  ['#page-tour-detail', '#page-combo-detail'].forEach(function (trang) {\n    var bo = [].filter.call(document.querySelectorAll(trang + ' section h2'), function (h) { return /Phân Bổ Khách Sạn/i.test(h.textContent); })[0];",
          "  ['#page-combo-detail'].forEach(function (trang) {\n    var bo = [].filter.call(document.querySelectorAll(trang + ' section h2'), function (h) { return /Phân Bổ Khách Sạn/i.test(h.textContent); })[0];")
# Lịch trình kiểu tour trong ngày (chị Hân 28/12/2026 «làm kiểu này»): mốc «giờ/buổi · tiêu đề» chữ xanh đậm + chấm,
# các dòng không giờ nằm dưới mốc trước đó (đoạn văn; dòng có danh sách = tiêu đề phụ đậm + gạch đầu dòng). Không tự đặt giờ.
js = thay(js, """              ${d.slots.map(s => `
                <div class="relative">
                  <span class="w-2.5 h-2.5 rounded-full bg-brand-accent ring-4 ring-white absolute -left-[21px] top-1"></span>
                  <div class="text-xs font-extrabold text-brand">${s.time}</div>
                  <div class="text-xs sm:text-sm text-slate-600 mt-0.5 leading-relaxed">${s.desc}</div>
                </div>
              `).join('')}""", """              ${d.html || (typeof rtMoc === 'function' ? rtMoc(d.slots) : '')}""")
# Lịch trình nhập tay trong CMS (ô «Lịch trình (giao diện mới)» của sản phẩm) thay cho lịch trình tự đọc
js = thay(js, "te = t.tiers && t.tiers.length ? Math.round(t.price * 0.75) : 0;",
          "pt = rtPT(t), te = pt ? Math.round(t.price * pt / 100) : 0;")
js = thay(js, "te ? fmtVND(te) + ' / bé (75%)'", "te ? fmtVND(te) + ' / bé (' + pt + '%)'")
js = thay(js, "g('td-sb-infant-sub', 'Dưới 1m: miễn phí tour')", "g('td-sb-infant-sub', 'Miễn phí tour')")
js = thay(js, "g('td-sb-breakdown-mini', 'Giá tour đã gồm VAT 8%'", "g('td-sb-breakdown-mini', (t.ct && t.ct.gia_ghi_chu) || 'Giá tour đã gồm VAT 8%'")
js = thay(js, "document.getElementById('td-itinerary-list').innerHTML = activeTour.itinerary.map(d => `",
          "document.getElementById('td-itinerary-list').innerHTML = ((typeof rtLT === 'function' && rtLT(activeTour)) || activeTour.itinerary).map(d => `")
js += r"""
/* % giá trẻ em: ô «Giá trẻ em (%)» của sản phẩm; trống = tour có giá theo số khách (CT7–CT10) 75%, tour khác Rooty báo giá */
function rtPT(t) {
  var c = (t && t.ct) || {};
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
    var luoi = sec.querySelector('.grid');
    if (luoi) { var bg = document.createElement('div'); bg.className = 'rt-bg'; bg.innerHTML = c.bao_gom; luoi.replaceWith(bg); }
  }
  if (sec && c.tre_em) {
    var qd = sec.querySelector('.bg-slate-50 > div');
    if (qd) qd.innerHTML = '<strong class="text-slate-900 block mb-1">👶 Chính sách trẻ em:</strong><div class="rt-bg">' + c.tre_em + '</div>';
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
  if (!x || !/^\s*##(?!#)/m.test(x)) return null;
  var e = function (s) { return String(s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); };
  var ngay = [], d = null, m = null, ds = null;
  var moc = function (t, ti) { m = { t: t, ti: ti, h: '' }; d.moc.push(m); ds = null; };
  x.split(/\r?\n/).forEach(function (l) {
    l = l.trim();
    if (!l) return;
    var k;
    if ((k = l.match(/^##(?!#)\s*(.*)$/))) {
      var p = k[1].split('|').map(function (s) { return s.trim(); });
      d = { day: e((p[0] || 'Ngày ' + (ngay.length + 1)).toUpperCase()), title: e(p[1] || ''), meals: e(p[2] || 'Theo chương trình'), moc: [] };
      ngay.push(d); m = null; ds = null; return;
    }
    if (!d) return;
    if ((k = l.match(/^@\s*(.*)$/))) {
      var q = k[1].split(/\s+·\s+/);
      moc(e(q[0] || ''), e(q.slice(1).join(' · '))); return;
    }
    if (!m) moc('', '');
    if ((k = l.match(/^###\s*(.*)$/))) { m.h += '<div class="rt-moc-phu">' + e(k[1]) + '</div>'; ds = null; return; }
    if ((k = l.match(/^[-•]\s*(.*)$/))) {
      if (!ds) { m.h += '<ul class="rt-it-sub"></ul>'; ds = true; }
      m.h = m.h.replace(/<\/ul>$/, '<li>' + e(k[1]) + '</li></ul>'); return;
    }
    m.h += '<p>' + e(l) + '</p>'; ds = null;
  });
  if (!ngay.length) return null;
  return ngay.map(function (d) {
    return { day: d.day, title: d.title, meals: d.meals, slots: [], html: d.moc.map(function (m) {
      var tieu = [m.t, m.ti].filter(Boolean).join(' · ');
      return '<div class="rt-moc">' + (tieu ? '<span class="rt-moc-cham"></span><div class="rt-moc-tieu">' + tieu + '</div>' : '') + (m.h ? '<div class="rt-moc-noi">' + m.h + '</div>' : '') + '</div>';
    }).join('') };
  });
}
"""
js += r"""
function rtMoc(slots) {
  var out = [], cur = null;
  (slots || []).forEach(function (s) {
    if (s.time) { cur = { t: s.time, d: s.desc, body: [] }; out.push(cur); }
    else if (cur) cur.body.push(s.desc);
    else out.push({ t: '', d: s.desc, body: [] });
  });
  var tron = function (h) { return String(h || '').replace(/<[^>]+>/g, ''); };
  var muc = function (h) {
    var i = String(h).indexOf('<ul');
    if (i > 0) return '<div class="rt-moc-phu">' + h.slice(0, i).replace(/:\s*$/, '') + '</div>' + h.slice(i);
    return '<p>' + h + '</p>';
  };
  return out.map(function (m) {
    var body = m.body.slice(), tieu = '';
    if (m.t) {
      var ngan = tron(m.d).length <= 70 && String(m.d).indexOf('<ul') < 0;
      tieu = m.t + (ngan ? ' · ' + tron(m.d).replace(/\.\s*$/, '') : '');
      if (!ngan) body.unshift(m.d);
    } else body.unshift(m.d);
    return '<div class="rt-moc">' + (tieu ? '<span class="rt-moc-cham"></span><div class="rt-moc-tieu">' + tieu + '</div>' : '') +
      (body.length ? '<div class="rt-moc-noi">' + body.map(muc).join('') + '</div>' : '') + '</div>';
  }).join('');
}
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
             '/*CSS*/': css.rstrip() + '\n' + css_trang.rstrip() + '\n' + (D / 'tg.css').read_text(encoding='utf-8').rstrip(),
             '/*PHU*/': phu, '/*BODY_DS*/': body_ds, '/*BODY_CT*/': body_ct, '/*JS*/': js.strip(),
             '/*GUI*/': (D / 'gui.js').read_text(encoding='utf-8').rstrip()}.items():
    assert s.count(k) == 1 and 'RTTG' not in v, k
    s = s.replace(k, v)
assert '\r' not in s
s = s.replace('<?php\n', '', 1)
out = D / 'wpcode-tour-tron-goi.php'
out.write_text(s, encoding='utf-8', newline='\n')
print(out.name, len(s.encode('utf-8')), 'byte · body ds', len(body_ds), '· body ct', len(body_ct), '· js', len(js), '· slug', slugs)
