/* Điện thoại — thanh mục dính ở trang chi tiết Tour trọn gói / Combo (như Tour trong ngày, chị Hân 29/12/2026); đánh dấu trang có thanh đặt dưới đáy để nâng nút chat. */
(function () {
  var TEN = [[/hạng gói/i, 'Hạng gói'], [/thời lượng|nhận phòng/i, 'Ngày & đêm'], [/bảng giá|khởi hành/i, 'Giá & ngày'], [/vé máy bay|tàu cao tốc|phà/i, 'Vé đi lại'], [/khách sạn|lưu trú/i, 'Khách sạn'], [/điểm nhấn|nổi bật/i, 'Điểm nhấn'],
    [/lịch trình/i, 'Lịch trình'], [/bao gồm/i, 'Bao gồm'], [/chính sách|lưu ý|quy định|điều khoản/i, 'Chính sách'], [/câu hỏi/i, 'Hỏi đáp']];
  var cao = function () {
    var h = document.querySelector('header.header, header');
    var p = h ? getComputedStyle(h).position : '';
    return h && (p === 'sticky' || p === 'fixed') ? h.offsetHeight : 0;
  };
  var lam = function () {
    var mb = document.getElementById('mobileStickyBar');
    document.documentElement.classList.toggle('rt-co-mbar', !!(mb && mb.offsetParent));
    if (window.innerWidth > 767) return;
    var trang = [].filter.call(document.querySelectorAll('#page-tour-detail, #page-combo-detail'), function (t) { return t.offsetParent; })[0];
    if (!trang || trang.querySelector('.rt-mnav')) return;
    var muc = [];
    [].forEach.call(trang.querySelectorAll('section h2'), function (h, i) {
      if (!h.offsetParent) return;
      var m = TEN.filter(function (x) { return x[0].test(h.textContent); })[0];
      if (!m || muc.some(function (x) { return x.t === m[1]; })) return;
      var s = h.closest('section');
      if (!s.id) s.id = 'rt-muc-' + i;
      muc.push({ t: m[1], s: s });
    });
    if (muc.length < 3) return;
    var hd = cao();
    document.documentElement.style.setProperty('--rt-hdr', hd + 'px');
    var nav = document.createElement('nav');
    nav.className = 'rt-mnav';
    nav.setAttribute('aria-label', 'Mục trong trang');
    nav.innerHTML = muc.map(function (x) { return '<a href="#' + x.s.id + '">' + x.t + '</a>'; }).join('');
    muc.forEach(function (x) { x.s.style.scrollMarginTop = (hd + 60) + 'px'; });
    // đặt ở đầu cột nội dung (trước mục đầu tiên cùng cột với «Vé đi lại» / mục đầu)
    var dau = (muc.filter(function (x) { return x.t === 'Vé đi lại'; })[0] || muc[0]).s;
    var cot = dau.parentElement, truoc = [].filter.call(cot.children, function (c) { return c.tagName === 'SECTION'; })[0] || dau;
    truoc.before(nav);
    var a = [].slice.call(nav.querySelectorAll('a'));
    var danh = function () {
      var y = hd + 70, on = 0;
      muc.forEach(function (x, i) { if (x.s.getBoundingClientRect().top <= y) on = i; });
      a.forEach(function (l, i) {
        if (l.classList.contains('on') !== (i === on)) {
          l.classList.toggle('on', i === on);
          if (i === on) nav.scrollTo({ left: l.offsetLeft - 12, behavior: 'smooth' });
        }
      });
    };
    window.addEventListener('scroll', danh, { passive: true });
    danh();
  };
  document.addEventListener('DOMContentLoaded', function () { lam(); setTimeout(lam, 1500); });
  window.addEventListener('resize', function () { lam(); });
})();
