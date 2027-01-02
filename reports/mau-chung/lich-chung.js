/* Lịch chọn ngày chung cho mọi ô ngày (input type=date) trên toàn web (chị Hân 30/12/2026): thay lịch mặc định của trình duyệt
 * (khung xanh, chữ hệ thống «Clear / Today») bằng lịch cùng kiểu trang — bo góc, đổ bóng, tuần bắt đầu Thứ 2, ngày ngoài khoảng
 * min / max mờ đi, ngày đang chọn nền xanh. Tên tháng / thứ / nút theo ngôn ngữ trang (vi, en, ru, zh, ko, ja).
 * Chọn ngày = đặt giá trị yyyy-mm-dd + phát input / change (khóa ngày, tính giá… chạy như cũ). Ô vẫn gõ tay được.
 * Chỉ áp cho chuột / bàn di; điện thoại giữ lịch của máy. Trang đã có lịch riêng (lich-dep.js trong snippet trang) → nhường lịch đó. */
(function () {
  if (window.rtLichChung || !window.matchMedia || !matchMedia('(pointer: fine)').matches) return;
  window.rtLichChung = 1;
  var lang = (document.documentElement.lang || 'vi').slice(0, 2).toLowerCase();
  var CHU = { vi: ['Xóa', 'Hôm nay', 'Tháng trước', 'Tháng sau', 'Chọn ngày'], en: ['Clear', 'Today', 'Previous month', 'Next month', 'Choose a date'],
    ru: ['Очистить', 'Сегодня', 'Предыдущий месяц', 'Следующий месяц', 'Выберите дату'], zh: ['清除', '今天', '上个月', '下个月', '选择日期'],
    ko: ['지우기', '오늘', '이전 달', '다음 달', '날짜 선택'], ja: ['クリア', '今日', '前の月', '次の月', '日付を選択'] }[lang] || ['Clear', 'Today', 'Previous month', 'Next month', 'Choose a date'];
  var THU = lang === 'vi' ? ['T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'CN'] : (function () {
    try { var f = new Intl.DateTimeFormat(lang, { weekday: 'short' }); return [5, 6, 7, 8, 9, 10, 11].map(function (d) { return f.format(new Date(2027, 0, d - 1 + 0)); }); }
    catch (e) { return ['Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa', 'Su']; }
  })();
  var tenThang = function (d) {
    if (lang === 'vi') return 'Tháng ' + (d.getMonth() + 1) + ', ' + d.getFullYear();
    try { var s = new Intl.DateTimeFormat(lang, { month: 'long', year: 'numeric' }).format(d); return s.charAt(0).toUpperCase() + s.slice(1); } catch (e) { return (d.getMonth() + 1) + '/' + d.getFullYear(); }
  };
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
    var truoc = !min || iso(new Date(thang.getFullYear(), thang.getMonth(), 0)) >= min, sau = !max || iso(new Date(thang.getFullYear(), thang.getMonth() + 1, 1)) <= max;
    var h = '<div class="rt-lich-dau"><button type="button" data-di="-1" aria-label="' + CHU[2] + '"' + (truoc ? '' : ' disabled') + '>‹</button>' +
      '<strong>' + tenThang(thang) + '</strong>' +
      '<button type="button" data-di="1" aria-label="' + CHU[3] + '"' + (sau ? '' : ' disabled') + '>›</button></div><div class="rt-lich-luoi">' +
      THU.map(function (t, i) { return '<span class="rt-lich-thu' + (i > 4 ? ' cuoi' : '') + '">' + t + '</span>'; }).join('');
    for (var i = 0; i < lech; i++) h += '<span></span>';
    for (var d = 1; d <= so; d++) {
      var v = iso(new Date(thang.getFullYear(), thang.getMonth(), d));
      var tat = (min && v < min) || (max && v > max);
      h += '<button type="button" class="rt-lich-ngay' + (v === chon ? ' on' : '') + (v === homNay ? ' nay' : '') + '"' +
        (tat ? ' disabled' : '') + ' data-v="' + v + '">' + d + '</button>';
    }
    lich.innerHTML = h + '</div><div class="rt-lich-chan"><button type="button" data-v="xoa">' + CHU[0] + '</button>' +
      (((!min || homNay >= min) && (!max || homNay <= max)) ? '<button type="button" data-v="' + homNay + '">' + CHU[1] + '</button>' : '') + '</div>';
  }
  function mo(o) {
    dong();
    oNgay = o;
    o.setAttribute('data-rt-dd-mo', '1');
    thang = doc(o.value) || doc(o.min) || new Date();
    thang = new Date(thang.getFullYear(), thang.getMonth(), 1);
    lich = document.createElement('div');
    lich.className = 'rt-dd rt-lich rt-lich-chung';
    lich.setAttribute('role', 'dialog');
    lich.setAttribute('aria-label', CHU[4]);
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
  // lịch riêng của trang (lich-dep.js) đã mở cho lần bấm này → nhường
  // chỉ bảng lịch thật (div.rt-dd.rt-lich của lich-dep.js); chữ «Bán: T2…» ở thẻ gói vé cũng có class rt-lich (chị Hân 02/01/2027)
  function lichKhac() { return [].some.call(document.querySelectorAll('.rt-dd.rt-lich'), function (x) { return !x.classList.contains('rt-lich-chung'); }); }
  document.addEventListener('mousedown', function (e) {
    if (lich && !e.target.closest('.rt-lich-chung')) { var cu = oNgay; dong(); if (e.target === cu) { e.preventDefault(); return; } }
    if (!laNgay(e.target) || lichKhac()) return;
    e.preventDefault(); // không mở lịch của trình duyệt
    e.target.focus();
    mo(e.target);
  }, true);
  document.addEventListener('click', function (e) { if (laNgay(e.target)) e.preventDefault(); }, true);
  document.addEventListener('keydown', function (e) {
    if (lich && e.key === 'Escape') { dong(); return; }
    if (laNgay(document.activeElement) && !lichKhac() && (e.key === 'Enter' || (e.altKey && e.key === 'ArrowDown'))) { e.preventDefault(); mo(document.activeElement); }
  }, true);
  window.addEventListener('scroll', function (e) { if (lich && !(e.target.closest && e.target.closest('.rt-lich-chung'))) dong(); }, true);
  window.addEventListener('resize', dong);
})();
