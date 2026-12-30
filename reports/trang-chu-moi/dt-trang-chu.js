/* Trang chủ — điện thoại (chị Hân 30/12/2026): dải vé tự chạy qua lại (mỗi 3 giây trượt 1 thẻ, tới cuối thì chạy ngược về).
 * Khách chạm / kéo dải vé thì dừng, 6 giây sau chạy tiếp. Máy tính giữ nguyên. */
(function () {
  if (!matchMedia('(max-width: 767px)').matches) return;
  var dai = document.querySelector('.rt-v2 #sec-tickets .tickets-grid');
  if (!dai || dai.children.length < 2) return;
  var chieu = 1, nghiDen = 0;
  var buoc = function () {
    var the = dai.children[0];
    return the.getBoundingClientRect().width + (parseFloat(getComputedStyle(dai).columnGap) || 12);
  };
  var dung = function () { nghiDen = Date.now() + 6000; };
  ['touchstart', 'pointerdown', 'wheel'].forEach(function (ev) { dai.addEventListener(ev, dung, { passive: true }); });
  setInterval(function () {
    if (Date.now() < nghiDen || document.hidden) return;
    var r = dai.getBoundingClientRect();
    if (r.bottom < 0 || r.top > innerHeight) return; // chỉ chạy khi đang thấy dải vé
    var cuoi = dai.scrollWidth - dai.clientWidth - 2;
    if (chieu > 0 && dai.scrollLeft >= cuoi) chieu = -1;
    else if (chieu < 0 && dai.scrollLeft <= 2) chieu = 1;
    dai.scrollBy({ left: chieu * buoc(), behavior: 'smooth' });
  }, 3000);
})();
