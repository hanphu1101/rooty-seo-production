/* Lịch chọn ngày của mọi ô ngày (input type=date) trên trang mới (chị Hân 12/12/2026): thay lịch mặc định của trình duyệt bằng lịch
 * cùng kiểu bảng xổ (chon-dep.js) — tháng tiếng Việt, tuần bắt đầu Thứ 2, ngày ngoài khoảng min/max mờ đi, ngày đang chọn nền xanh.
 * Chọn ngày = đặt giá trị yyyy-mm-dd cho ô + phát input/change (khóa ngày, tính giá… chạy như cũ). Ô vẫn gõ tay được.
 * Chỉ áp cho chuột / bàn di; điện thoại giữ lịch của máy. */
(function () {
  if (!window.matchMedia || !matchMedia('(pointer: fine)').matches) return;
  var THU = ['T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'CN'];
  var lich = null, oNgay = null, thang = null;
  function iso(d) { return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0'); }
  function doc(v) { var m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(v || ''); return m ? new Date(+m[1], m[2] - 1, +m[3]) : null; }
  function dong() {
    if (lich) { lich.remove(); lich = null; }
    if (oNgay) { oNgay.removeAttribute('data-rt-dd-mo'); oNgay = null; }
  }
  function ve() {
    var o = oNgay, chon = o.value, min = o.min, max = o.max, homNay = iso(new Date());
    var dau = new Date(thang.getFullYear(), thang.getMonth(), 1), lech = (dau.getDay() + 6) % 7;
    var so = new Date(thang.getFullYear(), thang.getMonth() + 1, 0).getDate();
    var h = '<div class="rt-lich-dau"><button type="button" data-di="-1" aria-label="Tháng trước">‹</button>' +
      '<strong>Tháng ' + (thang.getMonth() + 1) + ', ' + thang.getFullYear() + '</strong>' +
      '<button type="button" data-di="1" aria-label="Tháng sau">›</button></div><div class="rt-lich-luoi">' +
      THU.map(function (t) { return '<span class="rt-lich-thu">' + t + '</span>'; }).join('');
    for (var i = 0; i < lech; i++) h += '<span></span>';
    for (var d = 1; d <= so; d++) {
      var v = iso(new Date(thang.getFullYear(), thang.getMonth(), d));
      var tat = (min && v < min) || (max && v > max);
      h += '<button type="button" class="rt-lich-ngay' + (v === chon ? ' on' : '') + (v === homNay ? ' nay' : '') + '"' +
        (tat ? ' disabled' : '') + ' data-v="' + v + '">' + d + '</button>';
    }
    lich.innerHTML = h + '</div><div class="rt-lich-chan"><button type="button" data-v="xoa">Xóa</button>' +
      (((!min || homNay >= min) && (!max || homNay <= max)) ? '<button type="button" data-v="' + homNay + '">Hôm nay</button>' : '') + '</div>';
  }
  function mo(o) {
    dong();
    oNgay = o;
    o.setAttribute('data-rt-dd-mo', '1');
    thang = doc(o.value) || doc(o.min) || new Date();
    thang = new Date(thang.getFullYear(), thang.getMonth(), 1);
    lich = document.createElement('div');
    lich.className = 'rt-dd rt-lich';
    lich.setAttribute('role', 'dialog');
    lich.setAttribute('aria-label', 'Chọn ngày');
    document.body.appendChild(lich);
    ve();
    var r = o.getBoundingClientRect(), cao = lich.offsetHeight, rong = lich.offsetWidth;
    lich.style.left = Math.max(8, Math.min(r.left, innerWidth - rong - 8)) + 'px';
    lich.style.top = (innerHeight - r.bottom - 8 < cao && r.top > cao + 8 ? r.top - cao - 6 : r.bottom + 6) + 'px';
    lich.addEventListener('mousedown', function (e) { e.preventDefault(); });
    lich.addEventListener('click', function (e) {
      var b = e.target.closest('button');
      if (!b || b.disabled) return;
      if (b.dataset.di) { thang = new Date(thang.getFullYear(), thang.getMonth() + +b.dataset.di, 1); ve(); return; }
      var v = b.dataset.v === 'xoa' ? '' : b.dataset.v, oo = oNgay;
      if (oo.value !== v) {
        oo.value = v;
        oo.dispatchEvent(new Event('input', { bubbles: true }));
        oo.dispatchEvent(new Event('change', { bubbles: true }));
      }
      dong();
    });
  }
  function laNgay(t) { return t && t.tagName === 'INPUT' && t.type === 'date' && !t.disabled && !t.readOnly; }
  document.addEventListener('mousedown', function (e) {
    if (lich && !e.target.closest('.rt-lich')) { var cu = oNgay; dong(); if (e.target === cu) { e.preventDefault(); return; } }
    if (!laNgay(e.target)) return;
    e.preventDefault();  // không mở lịch của trình duyệt
    e.target.focus();
    mo(e.target);
  }, true);
  document.addEventListener('click', function (e) { if (laNgay(e.target)) e.preventDefault(); }, true);
  document.addEventListener('keydown', function (e) {
    if (lich && e.key === 'Escape') { dong(); return; }
    if (laNgay(document.activeElement) && (e.key === 'Enter' || (e.altKey && e.key === 'ArrowDown'))) { e.preventDefault(); mo(document.activeElement); }
  }, true);
  window.addEventListener('scroll', function (e) { if (lich && !(e.target.closest && e.target.closest('.rt-lich'))) dong(); }, true);
  window.addEventListener('resize', dong);
})();
