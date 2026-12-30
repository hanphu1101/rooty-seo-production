"""Dựng snippet WPCode «Rooty · Trang chủ giao diện mới» (riêng) từ bản local đã duyệt
(reports/trang-moi-local/trang-chu/index.html = mẫu rootyphuquoc.netlify.app).

Chạy: python -X utf8 reports/trang-chu-moi/build.py
Ra:   reports/trang-chu-moi/wpcode-trang-chu.php (WPCode · PHP Snippet · Run Everywhere)

Lấy từ bản local:
- CSS «rt-v2» + phần CSS trang mới trong <style id="rt-hdr-css"> (từ khung tìm đè mép banner trở đi; bỏ CSS header của bản local).
- Script phụ: bộ màu chữ, bảng xổ ô chọn + lịch chọn ngày (bỏ menu ngăn kéo header local, thanh tìm kiếm của trang danh mục, chọn tiền tệ).
- Thân trang .rt-v2, bỏ header / menu điện thoại / footer riêng của mẫu (dùng get_header / get_footer của theme).
- JS «rt-v2-js»: dữ liệu D lấy từ PHP (window.RT_TC_D — khung «Home Field new» của trang chủ cũ, xem tc.php) thay cho JSON chụp sẵn;
  form «Tư vấn» gửi qua Contact Form 7.
"""
import json
import re
from pathlib import Path

D = Path(__file__).resolve().parent
L = D.parent / 'trang-moi-local'
h = (L / 'trang-chu' / 'index.html').read_text(encoding='utf-8')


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
css_trang = hdr[hdr.index('.rt-banner-1.rt-b1-ngoai {'):]

# ---------- Script phụ ----------
b0 = h.index('<body')
phu_goc = re.search(r'<script>(function rtHdrDrawer.*?)</script>', h[b0:], re.S).group(1)


def doan(a, b=None):
    i = phu_goc.index(a)
    j = phu_goc.index(b, i) if b else len(phu_goc)
    return phu_goc[i:j]


phu = '\n'.join(x.rstrip() for x in (doan('/* Bộ màu 11/12/2026', '/* Chọn ngôn ngữ + tiền tệ'), doan('/* Bảng xổ của mọi ô chọn')))

# ---------- Thân trang ----------
v2 = khoi(h, '<div class="rt-v2">')
for mo, the in (('<header class="site-header">', 'header'), ('<div id="mobile-drawer"', 'div'), ('<footer class="rt-site-footer', 'footer')):
    if mo in v2:
        v2 = v2.replace(khoi(v2, mo, the), '', 1)
assert '<header' not in v2 and 'rt-site-footer' not in v2
# H1 giữ chữ của trang chủ đang chạy (khoá SEO): «ROOTY TRIP» là chữ trang trí, dòng đậm dưới là H1
v2 = thay(v2, '<h1 class="hero-brand-display">ROOTY TRIP</h1>', '<div class="hero-brand-display">ROOTY TRIP</div>')
v2 = re.sub(r'<div class="hero-subtitle-bold">HÀNH TRÌNH PHÚ QUỐC CHUẨN THỔ ĐỊA</div>',
            '<h1 class="hero-subtitle-bold">Du lịch Phú Quốc cùng Rooty Trip</h1>', v2, count=1)
assert v2.count('<h1') == 1 and 'Du lịch Phú Quốc cùng Rooty Trip</h1>' in v2
# Không hứa «5 phút»
v2 = v2.replace('Tư vấn viên thổ địa xác nhận sau 5 phút.', 'Rooty Trip gọi hoặc nhắn Zalo để tư vấn, báo giá.')
assert 'xác nhận sau 5 phút' not in v2
body = v2

# ---------- JS ----------
js = re.search(r'<script id="rt-v2-js">\n?(.*?)</script>', h, re.S).group(1)
i = js.index('var D = {')
_, n = json.JSONDecoder().raw_decode(js[i + len('var D = '):])
js = js[:i] + 'var D = window.RT_TC_D || {};' + js[i + len('var D = ') + n:].lstrip(';')
for k in ('day', 'package', 'combo', 'tickets', 'press_logos', 'partners', 'blog'):
    js = thay(js, 'var D = window.RT_TC_D || {};', 'var D = window.RT_TC_D || {};\n  D.%s = D.%s || [];' % (k, k)) if k == 'day' else js.replace(
        '  D.day = D.day || [];', '  D.day = D.day || [];\n  D.%s = D.%s || [];' % (k, k), 1)
# Ô «Ngưng bán» của sản phẩm (chị Hân 29/12/2026)
js = thay(js, "    return '<div>' + (p.old && p.old > p.price ?", "    if (p.ngung) return '<div><span class=\"price-now\"><span style=\"color:#b42318\">Ngưng bán</span></span></div>';\n    return '<div>' + (p.old && p.old > p.price ?")
js = thay(js, "'<span class=\"price-now\"><span>' + vnd(v.price) + '</span></span></div>", "'<span class=\"price-now\"><span' + (v.ngung ? ' style=\"color:#b42318\">Ngưng bán' : '>' + vnd(v.price)) + '</span></span></div>")
# Đơn vị giá trên thẻ trang chủ (chị Hân 30/12/2026): tour trong ngày /khách, vé /vé (trước đây tour trong ngày và vé không ghi)
js = thay(js, "giaHtml(p, loai === 'day' ? '' : '/khách')", "giaHtml(p, '/khách')")
js = thay(js, "'>' + vnd(v.price)) + '</span></span></div>", "'>' + vnd(v.price)) + '</span>' + (v.ngung ? '' : ' <span class=\"price-unit\">/vé</span>') + '</span></div>")
js = thay(js, "esc(v.region.replace('📍 ', ''))", "esc((v.region || '').replace('📍 ', ''))")
# Tên khối theo «Product Tour Home»
js = thay(js, "var nut = { 'tab-btn-all': 'Tất cả (' + (D.day.length + D.package.length) + ')', 'tab-btn-day': 'Tour trong ngày (' + D.day.length + ')', 'tab-btn-package': 'Tour trọn gói (' + D.package.length + ')' };",
          "var TB = D.tab || {};\n  var nut = { 'tab-btn-all': 'Tất cả (' + (D.day.length + D.package.length) + ')', 'tab-btn-day': (TB.day || 'Tour trong ngày') + ' (' + D.day.length + ')', 'tab-btn-package': (TB.package || 'Tour trọn gói') + ' (' + D.package.length + ')' };")
# Banner: khung «Slide banner» (ô trống giữ chữ mẫu; ảnh trống = ảnh vé Rooty như bản local)
a = js.index('  var anhHero = [')
b = js.index('  /* Tiêu đề khối tour theo trang chủ web')
js = js[:a] + r"""  var anhHero = [D.tickets[0] && D.tickets[0].img, D.tickets[5] && D.tickets[5].img, D.tickets[3] && D.tickets[3].img];
  var HR = D.hero || [];
  document.querySelectorAll('.hero-slide').forEach(function (s, i) {
    s.querySelectorAll('video').forEach(function (v) { v.remove(); });
    var r = HR[i] || {}, im = s.querySelector('img.hero-media'), anh = r.img || anhHero[i];
    if (im && anh) { im.src = anh; im.style.display = ''; }
    var dat = function (sel, v) { var e = s.querySelector(sel); if (e && v) e.textContent = v; };
    if (r.nhan) { var k = s.querySelector('.hero-kicker'); if (k) k.innerHTML = '<span>' + esc(r.nhan) + '</span>'; }
    dat(i ? '.hero-brand-display' : 'div.hero-brand-display', r.tieu_de);
    if (i) dat('.hero-subtitle-bold', r.phu_de);
    dat('.hero-italic-tagline', r.nghieng);
    dat('.hero-desc', r.mo_ta);
    var nt = s.querySelector('.btn-hero-primary');
    if (nt && r.nut) { var c = nt.querySelector('span'); if (c) c.textContent = r.nut; }
    if (nt && r.link) { nt.setAttribute('href', r.link); nt.removeAttribute('onclick'); }
  });

""" + js[b:]
js = thay(js, "  if (tt) tt.textContent = 'Khám Phá Phú Quốc Cuối Năm';\n  if (tm) tm.textContent = 'Đặt tour sớm – ưu đãi tốt, tận hưởng biển đảo Phú Quốc dịp cuối năm!';",
          "  if (tt && D.tieu_de && D.tieu_de.title) tt.textContent = D.tieu_de.title;\n  if (tm && D.tieu_de && D.tieu_de.desc) tm.textContent = D.tieu_de.desc;")
# Điện thoại: dải 5 lối tắt dưới banner bị cắt → tự chạy tới lui từng ô (chị Hân 29/12/2026); khách chạm / vuốt thì dừng 6 giây
js += r"""
(function () {
  var g = document.querySelector('.rt-v2 .quick-services-grid');
  if (!g) return;
  var dung = false, huong = 1, t;
  ['touchstart', 'pointerdown', 'wheel', 'mouseenter'].forEach(function (e) {
    g.addEventListener(e, function () { dung = true; clearTimeout(t); t = setTimeout(function () { dung = false; }, 6000); }, { passive: true });
  });
  setInterval(function () {
    if (dung || window.innerWidth >= 960 || g.scrollWidth <= g.clientWidth + 4 || document.hidden) return;
    var c = g.querySelector('.qs-card'), buoc = c ? c.offsetWidth + 10 : 180, max = g.scrollWidth - g.clientWidth;
    if (g.scrollLeft >= max - 4) huong = -1; else if (g.scrollLeft <= 4) huong = 1;
    g.scrollBy({ left: huong * buoc, behavior: 'smooth' });
  }, 2500);
})();
"""
# Form «Tư vấn» → Contact Form 7 #83196 (form ẩn, Turnstile); yêu cầu chưa phải xác nhận
js += r"""
(function () {
  var cf = document.querySelector('.rt-tg-cf7 form.wpcf7-form');
  var key = cf && cf.querySelector('[data-sitekey]') ? cf.querySelector('[data-sitekey]').getAttribute('data-sitekey') : '';
  var $ = function (id) { return document.getElementById(id); };
  var loi = function (t) {
    var p = $('qm-loi'), f = $('qm-form');
    if (!p && f) { p = document.createElement('p'); p.id = 'qm-loi'; p.style.cssText = 'color:#b42318;font-size:13px;font-weight:600;margin:0'; f.querySelector('button[type="submit"]').before(p); }
    if (p) { p.textContent = t; p.hidden = !t; }
  };
  window.submitQuickForm = function (e) {
    e.preventDefault();
    var ten = $('qm-name').value.trim(), sdt = $('qm-phone').value.trim();
    if (!ten || sdt.replace(/\D/g, '').length < 9) { loi('Vui lòng nhập họ tên và số điện thoại / Zalo.'); return; }
    if (!cf) { loi('Chưa gửi được. Anh/chị vui lòng gọi hotline 088.606.8886.'); return; }
    var tieu = $('qm-title').textContent.trim(), nl = $('qm-adults').value, te = parseInt($('qm-children').value || '0', 10);
    var ngay = $('qm-date').value, bay = $('qm-flight') && $('qm-flight').checked;
    var dat = function (n, v) { var el = cf.querySelector('[name="' + n + '"]'); if (el) el.value = v; };
    dat('ho-ten', ten); dat('dien-thoai', sdt);
    dat('noi-dung', ['[Trang chủ] Tư vấn – ' + tieu, 'Ngày đi dự kiến: ' + (ngay || 'chưa chọn'), 'Số khách: ' + nl + ' người lớn' + (te > 0 ? ', ' + te + ' trẻ em' : ''),
      bay ? 'Hỏi kèm vé máy bay khứ hồi' : '', 'Họ tên: ' + ten, 'Điện thoại / Zalo: ' + sdt].filter(Boolean).join('\n'));
    var nut = $('qm-form').querySelector('button[type="submit"]');
    var tok = cf.querySelector('[name="cf-turnstile-response"]');
    var di = function () {
      loi(''); nut.disabled = true;
      var w = cf.closest('.wpcf7') || cf.parentNode, ds = ['wpcf7mailsent', 'wpcf7invalid', 'wpcf7spam', 'wpcf7mailfailed'];
      var nghe = function (ev) {
        ds.forEach(function (k) { w.removeEventListener(k, nghe); });
        nut.disabled = false;
        if (ev.type === 'wpcf7mailsent') {
          $('qm-success-msg').innerHTML = 'Cảm ơn <strong>' + ten.replace(/[&<>"']/g, '') + '</strong>! Rooty Trip đã nhận yêu cầu <strong>' + tieu.replace(/[&<>"']/g, '') +
            '</strong>. Yêu cầu chưa phải xác nhận đặt chỗ — Rooty Trip sẽ gọi hoặc nhắn Zalo số <strong>' + sdt.replace(/[&<>"']/g, '') + '</strong> để tư vấn và báo giá.';
          $('qm-form').classList.add('hidden'); $('qm-success').classList.remove('hidden');
          return;
        }
        var m = (cf.querySelector('.wpcf7-response-output') || {}).textContent || '';
        loi((m.trim() || 'Chưa gửi được yêu cầu.') + ' Anh/chị thử lại hoặc gọi hotline 088.606.8886.');
        var o = document.querySelector('#quick-modal .rt-ts');
        if (window.turnstile && o) try { turnstile.reset(o); } catch (x) {}
      };
      ds.forEach(function (k) { w.addEventListener(k, nghe); });
      if (cf.requestSubmit) cf.requestSubmit(); else cf.dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }));
    };
    if ((tok && tok.value) || !key || !window.turnstile) { di(); return; }
    var o = document.querySelector('#quick-modal .rt-ts');
    if (!o) {
      o = document.createElement('div'); o.className = 'rt-ts'; nut.before(o);
      turnstile.render(o, { sitekey: key, callback: function (t) {
        if (!tok) { tok = document.createElement('input'); tok.type = 'hidden'; tok.name = 'cf-turnstile-response'; cf.appendChild(tok); }
        tok.value = t; di();
      } });
    }
    loi('Vui lòng xác minh chống spam bên trên — xác minh xong yêu cầu tự gửi.');
  };
})();
"""
assert '"nguon"' not in js

# ---------- Dữ liệu tĩnh: đánh giá Google (nguyên văn), logo đối tác mặc định ----------
S = L / '_nguon'
tc = json.loads((S / 'trang-chu.json').read_text(encoding='utf-8'))
gg = tc['google']
them = json.loads((S / 'danh-gia-them.json').read_text(encoding='utf-8'))['reviews']
ten = {r['name'] for r in gg['reviews']}
gg['reviews'] += [r for r in them if r['name'] not in ten]
doi_tac = tc['partners']

# ---------- Ghép ----------
s = (D / 'tc.php').read_text(encoding='utf-8')
CSS_THEM = '.rt-tg-cf7 { position: absolute; left: -10000px; top: 0; width: 320px; height: 90px; overflow: hidden; }\n' \
           '.rt-v2 h1.hero-subtitle-bold { margin: 0; }\n'
for k, v in {'/*CSS*/': css.rstrip() + '\n' + css_trang.rstrip() + '\n' + CSS_THEM + '\n' + (D.parent / 'mobile-chung' / 'dt.css').read_text(encoding='utf-8').rstrip() + '\n' + (D / 'dt-trang-chu.css').read_text(encoding='utf-8').rstrip(),  # điện thoại trang chủ (chị Hân 30/12/2026)
             '/*PHU*/': phu, '/*BODY*/': body, '/*JS*/': js.strip() + '\n' + (D.parent / 'mobile-chung' / 'dt.js').read_text(encoding='utf-8').rstrip() + '\n' + (D / 'dt-trang-chu.js').read_text(encoding='utf-8').rstrip(),  # dải vé tự chạy (chị Hân 30/12/2026)
             '/*GOOGLE*/': json.dumps(gg, ensure_ascii=False), '/*DOITAC*/': json.dumps(doi_tac, ensure_ascii=False)}.items():
    assert s.count(k) == 1 and 'RTTC' not in v, k
    s = s.replace(k, v)
s = s.replace('\r\n', '\n').replace('<?php\n', '', 1)
out = D / 'wpcode-trang-chu.php'
# Bộ màu chung giao diện mới (chị Hân 30/12/2026): giá đỏ hồng, cam → vàng nghệ — reports/mau-chung/mau.py
import sys as _sys, pathlib as _pl
_sys.path.insert(0, str(_pl.Path(__file__).resolve().parents[1] / 'mau-chung'))
from mau import doi_mau
s = doi_mau(s)
out.write_text(s, encoding='utf-8', newline='\n')
print(out.name, len(s.encode('utf-8')), 'byte · body', len(body), '· js', len(js), '· đánh giá', len(gg['reviews']), '· đối tác', len(doi_tac))
