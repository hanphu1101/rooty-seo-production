/* Bản thử local (chị Hân 30/12/2026): giữ nguyên popup «Xác nhận đặt tour» đang có trên web.
 * Trên web: bấm «Xác nhận & thanh toán» → sang thẳng trang thanh toán; gửi lỗi → popup báo lỗi kèm hotline (không mở khung cũ).
 * Trên máy: chặn gửi thật (không tạo đơn, không gửi mail) và hiện đúng câu báo lỗi mới để chị xem. */
(function () {
  var pm = document.querySelector('.rtt-pm');
  if (!pm) return;
  var f = pm.querySelector('form'), msg = f.querySelector('.rtt-msg');
  document.addEventListener('submit', function (e) {
    if (e.target !== f) return;
    e.preventDefault();
    e.stopImmediatePropagation();
    var bad = [].filter.call(f.querySelectorAll('[required]'), function (i) { return !i.checkValidity(); })[0];
    msg.hidden = false;
    msg.textContent = bad ? 'Vui lòng điền đủ và đúng các ô có dấu *.'
      : 'Chưa chuyển được sang trang thanh toán. Vui lòng bấm lại «Xác nhận & thanh toán» hoặc gọi / Zalo 088.606.8886 để Rooty Trip giữ chỗ.';
    if (bad) bad.focus();
  }, true);
})();
