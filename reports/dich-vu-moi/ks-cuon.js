/* Khách sạn (chị Hân 26/12/2026: «hiển thị 3 cái đầy màn hình, khách kéo xuống tự xổ ra, chứ kéo xuống nhiều lắm» — «kéo quá trời vẫn chưa hết»):
 * danh sách nằm trong 1 khung cao vừa màn hình (thấy ~3 khách sạn), kéo TRONG khung thì sổ thêm 3; trang không dài thêm.
 * Áp lại mỗi lần danh sách vẽ lại (đổi khu vực, hạng sao, tiện ích, gõ tên). */
(function () {
  var DAU = 4, BUOC = 3; // 4 thẻ đầu để khung có chỗ kéo, mỗi lần kéo gần đáy sổ thêm 3
  function ap() {
    var ds = document.getElementById('rt-ks-ds');
    if (!ds || ds.getAttribute('data-cuon') === String(ds.children.length)) return;
    var the = [].slice.call(ds.querySelectorAll(':scope > article'));
    var cu = ds.querySelector('.rt-ks-them');
    if (cu) cu.remove();
    ds.classList.toggle('rt-ks-khung', the.length > 3);
    ds.scrollTop = 0;
    ds.setAttribute('data-cuon', String(ds.children.length));
    if (the.length <= DAU) return;
    var hien = DAU;
    the.forEach(function (a, i) { a.style.display = i < hien ? '' : 'none'; });
    var ch = document.createElement('div');
    ch.className = 'rt-ks-them';
    ch.innerHTML = '<p>Đang hiện <b>' + hien + '</b> / ' + the.length + ' khách sạn · cuộn chuột để xem thêm</p>';
    ds.appendChild(ch);
    ds.setAttribute('data-cuon', String(ds.children.length));
    var so = function () {
      if (hien >= the.length) return;
      hien = Math.min(the.length, hien + BUOC);
      the.forEach(function (a, i) { if (i < hien) a.style.display = ''; });
      if (hien >= the.length) ch.querySelector('p').textContent = 'Đã hiện đủ ' + the.length + ' khách sạn';
      else ch.querySelector('b').textContent = hien;
    };
    ds.onscroll = function () { if (ds.scrollTop + ds.clientHeight > ds.scrollHeight - 350) so(); };
  }
  var app = document.getElementById('appContent');
  if (app) new MutationObserver(function () { setTimeout(ap, 0); }).observe(app, { childList: true, subtree: true });
  ap();
})();
