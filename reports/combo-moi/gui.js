/* Combo · hộp «Giữ chỗ miễn phí / Tư vấn báo giá»: gửi thật qua Contact Form 7 (form ẩn .rt-cb-cf7, Turnstile) rồi mới hiện màn hình «đã gửi».
 * Bản local chỉ hiện thông báo kèm mã tiếp nhận giả (RT-HOLD-2026 / RT-TV-2026) — bỏ mã; yêu cầu chưa phải xác nhận, Rooty gọi / Zalo kiểm tra và báo giá. */
(function () {
  var $ = function (id) { return document.getElementById(id); };
  var cf = document.querySelector('.rt-cb-cf7 form.wpcf7-form');
  var sitekey = cf && cf.querySelector('[data-sitekey]') ? cf.querySelector('[data-sitekey]').getAttribute('data-sitekey') : '';
  var esc = function (s) { return String(s).replace(/[&<>"']/g, function (c) { return '&#' + c.charCodeAt(0) + ';'; }); };
  var tuVan = function () { return typeof currentModalMode !== 'undefined' && currentModalMode === 'consult'; };
  var hang = function () { var n = $('modalSubmitBtn'); return n ? n.parentNode : null; };
  var loi = function (t) {
    var p = $('rt-cb-loi');
    if (!p && hang()) { p = document.createElement('p'); p.id = 'rt-cb-loi'; p.className = 'rt-cb-loi'; hang().before(p); }
    if (p) { p.textContent = t; p.hidden = !t; }
  };
  var nut = function (ban) { var n = $('modalSubmitBtn'); if (n) n.disabled = ban; };
  var xong = function (ten, sdt, ghi) {
    var tv = tuVan();
    $('successHeading').textContent = tv ? 'Đã Gửi Yêu Cầu Tư Vấn Báo Giá Thực Tế!' : 'Đã Gửi Yêu Cầu Giữ Chỗ (Chưa Thanh Toán)';
    $('successMessage').textContent = 'Yêu cầu này chưa phải xác nhận đặt combo. Rooty Trip kiểm tra phòng khách sạn và vé, gọi hoặc nhắn Zalo báo giá chính xác. Yêu cầu chỉ được giữ khi Rooty đã xác nhận; khi chốt, đặt cọc theo chính sách (tour trọn gói, combo: tối thiểu 70%).';
    $('successReceiptBox').innerHTML =
      '<div class="flex justify-between gap-2 pb-1.5 border-b border-slate-200"><span class="text-slate-500">Khách hàng:</span><strong class="text-slate-900">' + esc(ten) + ' · ' + esc(sdt) + '</strong></div>' +
      (ghi ? '<div class="pb-1.5 border-b border-slate-200 text-slate-600"><strong>Ghi chú:</strong> ' + esc(ghi) + '</div>' : '') +
      $('modalSummaryRows').innerHTML;
    $('modalFormStep').classList.add('hidden');
    $('modalSuccessStep').classList.remove('hidden');
  };

  window.submitBookingDemo = function () {
    var ten = $('modalCustName').value.trim(), sdt = $('modalCustPhone').value.trim(), ghi = $('modalCustNote').value.trim();
    if (!ten || sdt.replace(/\D/g, '').length < 9) { loi('⚠️ Vui lòng nhập Họ tên và Số điện thoại / Zalo để nhân viên liên hệ!'); return; }
    if (!cf) { loi('Chưa gửi được. Anh/chị vui lòng gọi hotline 088.606.8886.'); return; }
    var combo = typeof activeCombo !== 'undefined' && activeCombo ? activeCombo.title : '';
    var tom = String($('modalSummaryRows').innerText || '').replace(/[ \t]+/g, ' ').replace(/ ?\n ?/g, '\n').replace(/\n{2,}/g, '\n').trim();
    var them = [].map.call(document.querySelectorAll('.cd-addon-chk:checked'), function (k) { return k.dataset.name; });
    var set = function (n, v) { var el = cf.querySelector('[name="' + n + '"]'); if (el) el.value = v; };
    set('ho-ten', ten); set('dien-thoai', sdt);
    var tong = $('cd-sb-total') ? 'Tổng dự kiến trên web: ' + $('cd-sb-total').textContent.trim() : '';
    set('noi-dung', ['[Combo] ' + (tuVan() ? 'Tư vấn' : 'Giữ chỗ') + ' – ' + combo, '(' + location.href.split(/[?#]/)[0] + ')', tom,
      them.length ? 'Mua kèm (Rooty báo giá): ' + them.join(', ') : '', tong,
      ghi ? 'Ghi chú của khách: ' + ghi : '', 'Họ tên: ' + ten, 'Điện thoại / Zalo: ' + sdt].filter(Boolean).join('\n'));
    var tok = cf.querySelector('[name="cf-turnstile-response"]');
    var di = function () {
      loi(''); nut(true);
      var w = cf.closest('.wpcf7') || cf.parentNode, ds = ['wpcf7mailsent', 'wpcf7invalid', 'wpcf7spam', 'wpcf7mailfailed'];
      var nghe = function (ev) {
        ds.forEach(function (k) { w.removeEventListener(k, nghe); });
        nut(false);
        if (ev.type === 'wpcf7mailsent') { xong(ten, sdt, ghi); return; }
        var m = (cf.querySelector('.wpcf7-response-output') || {}).textContent || '';
        loi((m.trim() || 'Chưa gửi được yêu cầu.') + ' Anh/chị thử lại hoặc gọi hotline 088.606.8886.');
        var o = document.querySelector('#bookingModalOverlay .rt-ts');
        if (window.turnstile && o) try { turnstile.reset(o); } catch (e) {}
      };
      ds.forEach(function (k) { w.addEventListener(k, nghe); });
      if (cf.requestSubmit) cf.requestSubmit(); else cf.dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }));
    };
    if ((tok && tok.value) || !sitekey || !window.turnstile) { di(); return; }
    // chưa có mã chống spam → hiện ô xác minh ngay trong hộp đặt, xác minh xong tự gửi
    var o = document.querySelector('#bookingModalOverlay .rt-ts');
    if (!o && hang()) {
      o = document.createElement('div'); o.className = 'rt-ts'; hang().before(o);
      turnstile.render(o, { sitekey: sitekey, callback: function (t) {
        if (!tok) { tok = document.createElement('input'); tok.type = 'hidden'; tok.name = 'cf-turnstile-response'; cf.appendChild(tok); }
        tok.value = t; di();
      } });
    }
    loi('Vui lòng xác minh chống spam bên trên — xác minh xong yêu cầu tự gửi.');
  };
})();
