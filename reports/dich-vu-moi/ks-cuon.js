/* Khách sạn (chị Hân 26/12/2026: «cho hiển thị full mà cuộn cuộn sổ ra, chứ 1 danh sách dài quá»):
 * hiện 5 khách sạn đầu, cuộn gần cuối danh sách thì tự sổ thêm 5, đến hết; có nút «Xem thêm» khi máy không tự cuộn được.
 * Áp lại mỗi lần danh sách vẽ lại (đổi khu vực, hạng sao, tiện ích, gõ tên). */
(function () {
  var LO = 5, quan = null; // chị Hân 26/12/2026: hiện 5, kéo xuống sổ thêm 5
  function ap() {
    var ds = document.getElementById('rt-ks-ds');
    if (!ds || ds.getAttribute('data-cuon') === String(ds.children.length)) return;
    var the = [].slice.call(ds.querySelectorAll(':scope > article'));
    var cu = ds.querySelector('.rt-ks-them');
    if (cu) cu.remove();
    ds.setAttribute('data-cuon', String(ds.children.length));
    if (the.length <= LO) return;
    var hien = LO;
    the.forEach(function (a, i) { a.style.display = i < hien ? '' : 'none'; });
    var ch = document.createElement('div');
    ch.className = 'rt-ks-them';
    ch.innerHTML = '<p>Đang hiện <b>' + hien + '</b> / ' + the.length + ' khách sạn</p><button type="button">Xem thêm khách sạn</button>';
    ds.appendChild(ch);
    ds.setAttribute('data-cuon', String(ds.children.length));
    var so = function () {
      hien = Math.min(the.length, hien + LO);
      the.forEach(function (a, i) { if (i < hien) a.style.display = ''; });
      if (hien >= the.length) { ch.remove(); if (quan) quan.disconnect(); return; }
      ch.querySelector('b').textContent = hien;
      if (window.lucide && lucide.createIcons) lucide.createIcons();
    };
    ch.querySelector('button').addEventListener('click', so);
    if (quan) quan.disconnect();
    if ('IntersectionObserver' in window) {
      quan = new IntersectionObserver(function (es) { if (es[0].isIntersecting) so(); }, { rootMargin: '150px 0px' });
      quan.observe(ch);
    }
  }
  var app = document.getElementById('appContent');
  if (app) new MutationObserver(function () { setTimeout(ap, 0); }).observe(app, { childList: true, subtree: true });
  ap();
})();
