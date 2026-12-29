/* Điện thoại: lưới thẻ to → vuốt ngang + chấm vị trí; bộ lọc khách sạn (Dịch vụ) thu gọn (chị Hân 29/12/2026). */
(function () {
  var lam = function () {
    if (window.innerWidth > 767) return;
    [].forEach.call(document.querySelectorAll('.rt-v2 .grid'), function (g) {
      if (g.classList.contains('rt-keo') || !g.offsetParent || g.closest('.rt-keo, #rt-ks-ds, form, header, nav')) return;
      var con = [].slice.call(g.children);
      if (con.length < 3 || con.length > 8) return;
      var cao = con.filter(function (c) { return c.getBoundingClientRect().height > 250; }).length;
      if (cao < 2 || cao < con.length - 1) return;
      g.classList.add('rt-keo');
      var ch = document.createElement('div');
      ch.className = 'rt-keo-cham';
      ch.innerHTML = con.map(function (c, i) { return '<i' + (i ? '' : ' class="on"') + '></i>'; }).join('');
      g.after(ch);
      var dots = [].slice.call(ch.children);
      g.addEventListener('scroll', function () {
        var mid = g.scrollLeft + g.clientWidth / 2, on = 0, gan = 1e9;
        con.forEach(function (c, i) { var d = Math.abs(c.offsetLeft + c.offsetWidth / 2 - mid); if (d < gan) { gan = d; on = i; } });
        dots.forEach(function (d, i) { d.classList.toggle('on', i === on); });
      }, { passive: true });
    });
    // Bộ lọc khách sạn ở Dịch vụ: thu gọn, bấm tiêu đề để mở
    var ds = document.getElementById('rt-ks-ds');
    var aside = ds && ds.parentElement.querySelector('aside');
    var hop = aside && aside.firstElementChild;
    if (hop && !hop.dataset.rtGon && hop.children.length > 1) {
      hop.dataset.rtGon = '1';
      hop.classList.add('rt-loc-gon');
      var dau = hop.firstElementChild;
      var tieu = [].filter.call(dau.querySelectorAll('*'), function (e) { return !e.children.length && /Bộ Lọc/i.test(e.textContent); })[0] || dau;
      tieu.classList.add('rt-loc-nut');
      tieu.addEventListener('click', function () { hop.classList.toggle('rt-loc-gon'); hop.classList.toggle('rt-loc-mo'); });
    }
  };
  document.addEventListener('DOMContentLoaded', function () { setTimeout(lam, 300); setTimeout(lam, 1500); });
  window.addEventListener('hashchange', function () { setTimeout(lam, 300); });
})();
