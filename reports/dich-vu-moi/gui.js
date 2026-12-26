/* Trang Dịch vụ: 4 form (đặt phòng, vé máy bay, đặt xe, gọi lại) gửi thật qua Contact Form 7 (form ẩn .rt-dv-cf7) rồi mới hiện lời «đã gửi yêu cầu» của trang.
 * Bản local chỉ hiện thông báo, không gửi đi đâu. Chống spam: Turnstile của form CF7; cần bấm xác minh thì hiện ô xác minh ngay trong form đang gửi. */
(function () {
  var cf = document.querySelector('.rt-dv-cf7 form.wpcf7-form');
  var LOAI = { confirmHotelBooking: 'Đặt phòng khách sạn', confirmFlightHold: 'Vé máy bay', confirmVehicleBooking: 'Đặt xe đưa đón', submitQuickCallback: 'Gọi lại tư vấn' };
  var sitekey = cf && cf.querySelector('[data-sitekey]') ? cf.querySelector('[data-sitekey]').getAttribute('data-sitekey') : '';

  function nhanCua(el, form) {
    var l = el.id && form.querySelector('label[for="' + el.id + '"]');
    for (var p = el.parentElement; !l && p && p !== form; p = p.parentElement) l = p.querySelector(':scope > label');
    return ((l && l.textContent) || el.placeholder || el.name || '').replace(/\s+/g, ' ').replace(/\*/g, '').trim();
  }
  function thu(form) {
    var x = { ten: '', sdt: '', dong: [] };
    form.querySelectorAll('input, select, textarea').forEach(function (el) {
      if (/^(hidden|submit|button)$/.test(el.type) || el.closest('.rt-ts')) return;
      if (/^(checkbox|radio)$/.test(el.type) && !el.checked) return;
      var v = String(el.value || '').trim(), t = nhanCua(el, form);
      if (!v) return;
      if (!x.ten && /họ tên|tên người|họ và tên/i.test(t)) x.ten = v;
      if (!x.sdt && (el.type === 'tel' || /điện thoại|zalo/i.test(t))) x.sdt = v;
      x.dong.push((t || 'Thông tin') + ': ' + v);
    });
    return x;
  }
  /* tóm tắt trong hộp đặt (tuyến, xe, cước tạm tính…) nằm ngoài form → gửi kèm */
  function tomTat(form) {
    var m = form.closest('#modalContainer');
    if (!m) return [];
    return [].slice.call(m.querySelectorAll('p')).filter(function (p) { return !form.contains(p) && p.textContent.trim(); }).map(function (p) { return p.textContent.replace(/\s+/g, ' ').trim(); });
  }
  function loi(form, t) {
    var p = form.querySelector('.rt-dv-loi');
    if (!p) { p = document.createElement('p'); p.className = 'rt-dv-loi'; var n = form.querySelector('button[type="submit"]'); n ? n.before(p) : form.appendChild(p); }
    p.textContent = t; p.hidden = !t;
  }
  function nut(form, ban) { var n = form.querySelector('button[type="submit"]'); if (n) n.disabled = ban; }

  function gui(form, loai, x, xong) {
    if (!cf) { loi(form, 'Chưa gửi được. Anh/chị vui lòng gọi hotline 088.606.8886.'); return; }
    var tieu = ((form.closest('#modalContainer, #globalModal') || document).querySelector('h3, h1') || {}).textContent || '';
    var set = function (n, v) { var el = cf.querySelector('[name="' + n + '"]'); if (el) el.value = v; };
    set('ho-ten', x.ten); set('dien-thoai', x.sdt);
    set('noi-dung', ['[Dịch vụ] ' + loai + (tieu ? ' – ' + tieu.trim() : ''), '(trang /dich-vu/ – giao diện mới)'].concat(tomTat(form), x.dong).join('\n'));
    var tok = cf.querySelector('[name="cf-turnstile-response"]');
    var di = function () {
      loi(form, ''); nut(form, true);
      var w = cf.closest('.wpcf7') || cf.parentNode;
      var bo = function () { ['wpcf7mailsent', 'wpcf7invalid', 'wpcf7spam', 'wpcf7mailfailed'].forEach(function (k) { w.removeEventListener(k, nghe); }); nut(form, false); };
      var nghe = function (ev) {
        bo();
        if (ev.type === 'wpcf7mailsent') { xong(); return; }
        var m = (cf.querySelector('.wpcf7-response-output') || {}).textContent || '';
        loi(form, (m.trim() || 'Chưa gửi được yêu cầu.') + ' Anh/chị thử lại hoặc gọi hotline 088.606.8886.');
        if (window.turnstile && form.querySelector('.rt-ts')) try { turnstile.reset(form.querySelector('.rt-ts')); } catch (e) {}
      };
      ['wpcf7mailsent', 'wpcf7invalid', 'wpcf7spam', 'wpcf7mailfailed'].forEach(function (k) { w.addEventListener(k, nghe); });
      if (cf.requestSubmit) cf.requestSubmit(); else cf.dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }));
    };
    if ((tok && tok.value) || !sitekey || !window.turnstile) { di(); return; }
    // chưa có mã chống spam → hiện ô xác minh ngay trong form, xác minh xong tự gửi
    var o = form.querySelector('.rt-ts');
    if (!o) {
      o = document.createElement('div'); o.className = 'rt-ts';
      var n = form.querySelector('button[type="submit"]'); n ? n.before(o) : form.appendChild(o);
      turnstile.render(o, { sitekey: sitekey, callback: function (t) {
        if (!tok) { tok = document.createElement('input'); tok.type = 'hidden'; tok.name = 'cf-turnstile-response'; cf.appendChild(tok); }
        tok.value = t; di();
      } });
    }
    loi(form, 'Vui lòng xác minh chống spam bên trên — xác minh xong yêu cầu tự gửi.');
  }

  Object.keys(LOAI).forEach(function (fn) {
    var goc = window[fn];
    if (typeof goc !== 'function') return;
    window[fn] = function (e) {
      if (e && e.preventDefault) e.preventDefault();
      var form = e && e.target && e.target.closest ? e.target.closest('form') : null;
      if (!form) return goc.apply(window, arguments);
      var x = thu(form), args = arguments;
      if (!x.ten || !x.sdt) { loi(form, 'Vui lòng nhập họ tên và số điện thoại / Zalo.'); return; }
      gui(form, LOAI[fn], x, function () { goc.apply(window, args); });
    };
  });
})();
