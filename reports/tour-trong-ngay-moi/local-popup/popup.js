/* Bản thử local (chị Hân 30/12/2026): popup «Xác nhận đặt tour» thêm Danh xưng, Liên hệ qua, Thời điểm liên lạc, Ghi chú
 * (các ô của khung cũ «Nhập thông tin để hoàn tất đặt tour») → bấm «Xác nhận & thanh toán» là sang trang thanh toán, không mở khung cũ.
 * Trên máy: chặn gửi thật (không tạo đơn, không gửi mail), chỉ báo bước tiếp theo. */
(function () {
  var pm = document.querySelector('.rtt-pm');
  if (!pm) return;
  var f = pm.querySelector('form');
  var chon = function (ten, ds, nhan, bb) {
    return '<fieldset class="rtt-pm-chon"><legend>' + nhan + (bb ? ' *' : '') + '</legend>' + ds.map(function (v, i) {
      return '<label><input type="radio" name="' + ten + '" value="' + v + '"' + (i ? '' : ' checked') + '> ' + v + '</label>';
    }).join('') + '</fieldset>';
  };
  f.querySelector('.rtt-pm-2').insertAdjacentHTML('beforebegin', chon('sex', ['Anh', 'Chị'], 'Danh xưng', true));
  var em = f.querySelector('input[name="email"]').closest('label');
  em.insertAdjacentHTML('afterend',
    chon('contact', ['Gọi điện', 'Zalo'], 'Rooty Trip liên hệ anh/chị qua') +
    chon('time', ['Càng sớm càng tốt', 'Trong giờ làm việc', 'Buổi tối', 'Khi nào cũng được'], 'Thời điểm thuận tiện để liên lạc') +
    '<label>Ghi chú cho Rooty Trip<textarea name="ghi" rows="2" placeholder="Ví dụ: 1 suất ăn chay, có người lớn tuổi, giờ đón mong muốn…"></textarea></label>');
  var nut = f.querySelector('button.rtt-pay');
  nut.insertAdjacentHTML('beforebegin', '<p class="rtt-pm-tt">Bấm xác nhận là sang trang thanh toán: thẻ ATM / Visa / Master qua OnePay hoặc chuyển khoản bằng mã QR.</p>');
  // Ghi chú ở bước 7 của khung đặt tour → điền sẵn vào popup khi mở
  new MutationObserver(function () {
    if (pm.hidden) return;
    var g = document.getElementById('rtt-ghi'), o = f.elements.ghi;
    if (g && !o.value) o.value = g.value;
  }).observe(pm, { attributes: true, attributeFilter: ['hidden'] });
  // Máy local: chặn luồng gửi thật
  document.addEventListener('submit', function (e) {
    if (e.target !== f) return;
    e.preventDefault();
    e.stopImmediatePropagation();
    var bad = [].filter.call(f.querySelectorAll('[required]'), function (i) { return !i.checkValidity(); })[0];
    var cu = f.querySelector('.rtt-pm-demo');
    if (cu) cu.remove();
    var p = document.createElement('p');
    p.className = 'rtt-pm-demo';
    p.textContent = bad ? 'Vui lòng điền đủ và đúng các ô có dấu *.'
      : 'Bản xem thử trên máy: trên web, bước này gửi thông tin (' + f.elements.sex.value + ' ' + f.elements.name.value.trim() + ' · ' + f.elements.contact.value + ' · ' + f.elements.time.value + ') và chuyển thẳng sang trang thanh toán. Nếu gửi lỗi, popup báo lỗi kèm hotline, không mở khung cũ.';
    nut.insertAdjacentElement('afterend', p);
    if (bad) bad.focus();
  }, true);
})();
