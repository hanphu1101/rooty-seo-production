<?php
/**
 * Rooty · Lịch chọn ngày chung toàn web (chị Hân duyệt 30/12/2026).
 * Mọi ô ngày (input type=date) trên trang khách: thay lịch mặc định của trình duyệt bằng lịch cùng kiểu web, 6 ngôn ngữ (theo <html lang>).
 * Trang đã có lịch riêng (lich-dep.js trong snippet trang chủ / dịch vụ / tour trọn gói / combo) → nhường lịch đó. Điện thoại giữ lịch của máy.
 * Nguồn: reports/mau-chung/lich-chung.js + lich-chung.css (build_lich_chung trong lệnh dựng). WPCode: PHP Snippet · Run Everywhere.
 */
add_action( 'wp_footer', function () {
	if ( is_admin() ) {
		return;
	}
	?>
<style id="rt-lich-chung-css">
/* Lịch chọn ngày chung (chị Hân 30/12/2026) — cùng kiểu lịch trang mới */
.rt-lich-chung { position: fixed; z-index: 2147483000; background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; box-shadow: 0 18px 44px rgba(15, 23, 42, .18);
  width: 300px; padding: 12px; font-family: 'Be Vietnam Pro', system-ui, sans-serif; box-sizing: border-box; }
.rt-lich-chung .rt-lich-dau { display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px; }
.rt-lich-chung .rt-lich-dau strong { font-size: 14px; font-weight: 800; color: #0f172a; }
.rt-lich-chung .rt-lich-dau button { width: 32px; height: 32px; padding: 0; border-radius: 10px; border: 1px solid #e2e8f0; background: #fff; color: #31827b; font-size: 18px; line-height: 1; cursor: pointer; }
.rt-lich-chung .rt-lich-dau button:hover:not(:disabled) { background: #eef6f5; }
.rt-lich-chung .rt-lich-dau button:disabled { color: #cbd5e1; cursor: default; }
.rt-lich-chung .rt-lich-luoi { display: grid; grid-template-columns: repeat(7, 1fr); gap: 3px; }
.rt-lich-chung .rt-lich-thu { text-align: center; font-size: 11px; font-weight: 800; color: #94a3b8; padding: 4px 0; }
.rt-lich-chung .rt-lich-thu.cuoi { color: #DC143C; opacity: .75; }
.rt-lich-chung .rt-lich-ngay { height: 36px; padding: 0; border: 0; border-radius: 10px; background: none; font: 600 13px/1 'Be Vietnam Pro', system-ui, sans-serif; color: #1e293b; cursor: pointer; }
.rt-lich-chung .rt-lich-ngay:hover:not(:disabled) { background: #eef6f5; color: #266862; }
.rt-lich-chung .rt-lich-ngay.nay { box-shadow: inset 0 0 0 1.5px #c9e1de; }
.rt-lich-chung .rt-lich-ngay.on { background: #31827b !important; color: #fff !important; }
.rt-lich-chung .rt-lich-ngay:disabled { color: #cbd5e1; cursor: not-allowed; }
.rt-lich-chung .rt-lich-chan { display: flex; justify-content: space-between; margin-top: 8px; padding-top: 8px; border-top: 1px solid #f1f5f9; }
.rt-lich-chung .rt-lich-chan button { border: 0; background: none; color: #31827b; font: 700 12.5px 'Be Vietnam Pro', system-ui, sans-serif; cursor: pointer; padding: 4px 6px; border-radius: 8px; }
.rt-lich-chung .rt-lich-chan button:hover { background: #eef6f5; }
</style>
<script id="rt-lich-chung-js">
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
</script>
	<?php
}, 100 );
