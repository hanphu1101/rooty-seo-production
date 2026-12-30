/* Bản thử local (chị Hân 30/12/2026): popup «Xác nhận đặt tour» thêm khối «Chọn cách thanh toán» như trang Routine
 * (Thẻ qua OnePay · Chuyển khoản ngân hàng / VietQR). Trên web: bấm «Xác nhận & thanh toán» → OnePay: sang cổng thẻ;
 * chuyển khoản: sang trang mã QR của đơn. Trên máy: chặn gửi thật (không tạo đơn, không gửi mail), chỉ báo bước tiếp theo. */
(function () {
  var pm = document.querySelector('.rtt-pm');
  if (!pm) return;
  var f = pm.querySelector('form'), msg = f.querySelector('.rtt-msg'), nut = f.querySelector('button.rtt-pay');
  nut.insertAdjacentHTML('beforebegin',
    '<div class="rtt-tt"><p class="rtt-tt-t">Chọn cách thanh toán</p>' +
    '<label class="rtt-tt-o"><input type="radio" name="cach_tt" value="onepay" checked>' +
    '<span class="rtt-tt-ten">Thẻ qua OnePay<small>+3% phí thanh toán</small></span>' +
    '<span class="rtt-tt-the"><span class="visa">VISA</span><span class="mc"><i></i><i></i></span><span class="jcb">JCB</span><span class="amex">AMEX</span><span class="atm">ATM nội địa</span></span></label>' +
    '<label class="rtt-tt-o"><input type="radio" name="cach_tt" value="bacs">' +
    '<span class="rtt-tt-ten">Chuyển khoản ngân hàng</span>' +
    '<span class="rtt-tt-phu">Quét VietQR. Xác nhận khi Rooty Trip nhận được tiền.</span></label></div>');
  var chot = document.createElement('div');
  chot.className = 'rtt-pm-chot';
  chot.innerHTML = '<span class="rtt-pm-chot-t"><small>Tổng thanh toán</small><strong></strong></span>';
  nut.insertAdjacentElement('beforebegin', chot);
  chot.appendChild(nut);
  chot.insertAdjacentElement('beforebegin', msg); // báo lỗi nằm trên thanh chốt, không bị thanh che
  // Tóm tắt phía trên đổi theo cách thanh toán: OnePay thêm dòng phí 3% và tổng đã cộng phí
  var vnd = function (n) { return Math.round(n).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.') + 'đ'; };
  var tom = function () {
    var box = pm.querySelector('[data-pm-tom]'), tong = box.querySelector('.rtt-pm-tong strong');
    if (!tong) return;
    if (!tong.dataset.goc) tong.dataset.goc = tong.textContent.replace(/\D/g, '');
    var goc = +tong.dataset.goc, op = f.elements.cach_tt.value === 'onepay', phi = box.querySelector('.rtt-pm-phi');
    if (op && !phi) {
      phi = document.createElement('p');
      phi.className = 'rtt-pm-phi';
      tong.closest('p').insertAdjacentElement('beforebegin', phi);
    }
    if (phi) { phi.hidden = !op; phi.innerHTML = '<span>Phí thanh toán OnePay (3%)</span><strong>+' + vnd(goc * 0.03) + '</strong>'; }
    tong.textContent = vnd(op ? goc * 1.03 : goc);
    // Bỏ dòng «Điểm đón» lặp dưới tổng tiền (đã có trong phần tóm tắt phía trên)
    if (box.querySelector('.rtt-tam-chon') && /Điểm đón/.test(box.querySelector('.rtt-tam-chon').textContent)) {
      [].forEach.call(box.querySelectorAll('.rtt-pm-don'), function (d) { if (/^\s*Điểm đón/.test(d.textContent)) d.hidden = true; });
    }
    // Điện thoại: tóm tắt thu gọn 1 dòng (ngày · loại tour · số khách), bấm «Xem chi tiết» để mở
    if (!box.querySelector('.rtt-pm-gon')) {
      var gt = [].map.call(box.querySelectorAll('.rtt-tam-chon strong'), function (s) { return s.textContent.trim(); }).slice(0, 3);
      var g = document.createElement('button');
      g.type = 'button';
      g.className = 'rtt-pm-gon';
      g.innerHTML = '<span>' + gt.join(' · ') + '</span><em>Xem chi tiết ▾</em>';
      g.addEventListener('click', function () {
        var mo = box.classList.toggle('mo');
        g.querySelector('em').textContent = mo ? 'Thu gọn ▴' : 'Xem chi tiết ▾';
      });
      box.insertBefore(g, box.firstChild);
      box.classList.remove('mo');
    }
    chot.querySelector('strong').textContent = tong.textContent;
  };
  [].forEach.call(f.elements.cach_tt, function (r) { r.addEventListener('change', function () { msg.hidden = true; tom(); }); });
  new MutationObserver(function () { document.documentElement.classList.toggle('rtt-pm-mo', !pm.hidden); if (!pm.hidden) tom(); }).observe(pm, { attributes: true, attributeFilter: ['hidden'] });
  document.addEventListener('submit', function (e) {
    if (e.target !== f) return;
    e.preventDefault();
    e.stopImmediatePropagation();
    var bad = [].filter.call(f.querySelectorAll('[required]'), function (i) { return !i.checkValidity(); })[0];
    if (!bad) {
      var goc = nut.textContent;
      nut.disabled = true;
      nut.classList.add('dang');
      nut.textContent = matchMedia('(max-width: 819px)').matches ? 'Đang chuyển…' : 'Đang chuyển sang thanh toán…';
      setTimeout(function () { nut.disabled = false; nut.classList.remove('dang'); nut.textContent = goc; }, 2000);
    }
    msg.hidden = false;
    msg.textContent = bad ? 'Vui lòng điền đủ và đúng các ô có dấu *.'
      : 'Bản xem thử trên máy: trên web, bấm nút này ' + (f.elements.cach_tt.value === 'onepay'
        ? 'chuyển thẳng sang cổng thẻ OnePay (tổng đã cộng 3% phí).' : 'chuyển thẳng sang trang mã VietQR của đơn (đúng số tiền + nội dung «Rootytrip DH…»).');
    if (bad) bad.focus();
  }, true);
})();
