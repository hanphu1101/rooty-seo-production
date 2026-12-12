/* Bảng xổ của mọi ô chọn (select) trên trang mới (chị Hân 12/12/2026): thay bảng xổ mặc định của trình duyệt (khung xanh,
 * chữ hệ thống) bằng bảng xổ cùng kiểu trang — bo góc, đổ bóng, dòng đang chọn có ✓ xanh. Ô chọn giữ nguyên hình dạng và giá trị;
 * chọn trong bảng = đặt giá trị cho ô + phát sự kiện change (mọi bộ lọc / tính giá chạy như cũ).
 * Chỉ áp cho chuột / bàn di (pointer: fine); điện thoại giữ bảng chọn của máy. Bàn phím: Enter / Space / Alt+↓ mở, ↑↓ chọn, Esc đóng. */
(function () {
  if (!window.matchMedia || !matchMedia('(pointer: fine)').matches) return;
  var bang = null, oChon = null, dangChon = -1;

  function dong() {
    if (bang) { bang.remove(); bang = null; }
    if (oChon) { oChon.removeAttribute('data-rt-dd-mo'); oChon = null; }
  }
  function chon(s, i) {
    if (s.selectedIndex !== i) {
      s.selectedIndex = i;
      s.dispatchEvent(new Event('input', { bubbles: true }));
      s.dispatchEvent(new Event('change', { bubbles: true }));
    }
    dong();
    s.focus();
  }
  function danhDau(i) {
    if (!bang) return;
    var ds = bang.querySelectorAll('.rt-dd-o');
    ds.forEach(function (o) { o.classList.toggle('dang', +o.dataset.i === i); });
    var o = bang.querySelector('.rt-dd-o[data-i="' + i + '"]');
    if (o) o.scrollIntoView({ block: 'nearest' });
    dangChon = i;
  }
  function mo(s) {
    dong();
    oChon = s;
    s.setAttribute('data-rt-dd-mo', '1');
    var r = s.getBoundingClientRect();
    bang = document.createElement('div');
    bang.className = 'rt-dd';
    bang.setAttribute('role', 'listbox');
    var html = '', nhom = null;
    [].forEach.call(s.options, function (o, i) {
      if (o.hidden) return;
      var g = o.parentElement.tagName === 'OPTGROUP' ? o.parentElement.label : null;
      if (g !== nhom) { nhom = g; if (g) html += '<div class="rt-dd-nhom">' + g.replace(/</g, '&lt;') + '</div>'; }
      html += '<div class="rt-dd-o' + (i === s.selectedIndex ? ' on' : '') + (o.disabled ? ' tat' : '') + '" role="option" data-i="' + i + '"' +
        ' aria-selected="' + (i === s.selectedIndex) + '">' + o.textContent.replace(/</g, '&lt;') + '</div>';
    });
    bang.innerHTML = html;
    document.body.appendChild(bang);
    var cao = Math.min(bang.scrollHeight, 320), duoi = innerHeight - r.bottom - 8;
    bang.style.minWidth = Math.max(r.width, 160) + 'px';
    bang.style.maxHeight = '320px';
    bang.style.left = Math.max(8, Math.min(r.left, innerWidth - Math.max(r.width, 160) - 8)) + 'px';
    if (duoi < cao && r.top > duoi) bang.style.top = Math.max(8, r.top - cao - 6) + 'px';
    else bang.style.top = (r.bottom + 6) + 'px';
    danhDau(s.selectedIndex);
    bang.addEventListener('mousedown', function (e) { e.preventDefault(); });
    bang.addEventListener('click', function (e) {
      var o = e.target.closest('.rt-dd-o');
      if (o && !o.classList.contains('tat')) chon(s, +o.dataset.i);
    });
    bang.addEventListener('mousemove', function (e) {
      var o = e.target.closest('.rt-dd-o');
      if (o && !o.classList.contains('tat') && +o.dataset.i !== dangChon) danhDau(+o.dataset.i);
    });
  }

  document.addEventListener('mousedown', function (e) {
    var s = e.target.closest && e.target.closest('select');
    if (bang && !e.target.closest('.rt-dd')) { var cu = oChon; dong(); if (s && s === cu) { e.preventDefault(); return; } }
    if (!s || s.multiple || s.disabled || s.size > 1) return;
    e.preventDefault();
    s.focus();
    mo(s);
  }, true);

  document.addEventListener('keydown', function (e) {
    var s = document.activeElement;
    if (bang && oChon) {
      var ds = [].filter.call(bang.querySelectorAll('.rt-dd-o'), function (o) { return !o.classList.contains('tat'); }).map(function (o) { return +o.dataset.i; });
      var k = ds.indexOf(dangChon);
      if (e.key === 'ArrowDown') { e.preventDefault(); danhDau(ds[Math.min(ds.length - 1, k + 1)]); }
      else if (e.key === 'ArrowUp') { e.preventDefault(); danhDau(ds[Math.max(0, k - 1)]); }
      else if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); chon(oChon, dangChon); }
      else if (e.key === 'Escape' || e.key === 'Tab') { dong(); }
      return;
    }
    if (s && s.tagName === 'SELECT' && !s.multiple && (e.key === 'Enter' || e.key === ' ' || (e.altKey && e.key === 'ArrowDown'))) {
      e.preventDefault();
      mo(s);
    }
  }, true);

  window.addEventListener('scroll', function (e) { if (bang && !(e.target.closest && e.target.closest('.rt-dd'))) dong(); }, true);
  window.addEventListener('resize', dong);
})();
