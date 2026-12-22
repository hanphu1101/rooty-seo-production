/* Trang danh mục «Tour trong ngày» giao diện mới: lọc khu vực / khung giờ / từ khoá trên các thẻ đã dựng sẵn, tab khối gợi ý */
(function () {
  var g = document.querySelector('.rt-dm');
  if (!g) return;
  var $$ = function (s) { return Array.prototype.slice.call(g.querySelectorAll(s)); };
  var bo = function (s) { return String(s || '').toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '').replace(/đ/g, 'd'); };
  var st = { kv: 'all', ca: 'all', q: '' };
  var loc = function () {
    var q = bo(st.q.trim()), n = 0;
    $$('[data-dm-luoi] .tour-card').forEach(function (c) {
      var ok = (st.kv === 'all' || c.dataset.kv === st.kv) && (st.ca === 'all' || c.dataset.ca === st.ca) && (!q || bo(c.dataset.chu).indexOf(q) >= 0);
      c.hidden = !ok;
      if (ok) n++;
    });
    var dem = g.querySelector('[data-dm-dem]');
    if (dem) dem.textContent = n;
    var tr = g.querySelector('[data-dm-trong]');
    if (tr) tr.classList.toggle('show', !n);
    $$('[data-kv-nut]').forEach(function (b) {
      var on = b.dataset.kvNut === st.kv;
      b.setAttribute('aria-pressed', on ? 'true' : 'false');
      b.classList.toggle('active', on);
    });
    $$('[data-dm-kv]').forEach(function (s) { s.value = st.kv; });
    $$('[data-dm-ca]').forEach(function (s) { s.value = st.ca; });
    $$('[data-dm-q]').forEach(function (s) { if (s.value !== st.q) s.value = st.q; });
  };
  $$('[data-kv-nut]').forEach(function (b) { b.addEventListener('click', function () { st.kv = b.dataset.kvNut; loc(); }); });
  $$('[data-dm-kv]').forEach(function (s) { s.addEventListener('change', function () { st.kv = s.value; loc(); }); });
  $$('[data-dm-ca]').forEach(function (s) { s.addEventListener('change', function () { st.ca = s.value; loc(); }); });
  $$('[data-dm-q]').forEach(function (s) { s.addEventListener('input', function () { st.q = s.value; loc(); }); });
  var xoa = g.querySelector('[data-dm-xoa]');
  if (xoa) xoa.addEventListener('click', function () { st = { kv: 'all', ca: 'all', q: '' }; loc(); });
  var tim = g.querySelector('[data-dm-tim]');
  if (tim) tim.addEventListener('submit', function (e) {
    e.preventDefault();
    loc();
    var c = g.querySelector('#sec-catalog');
    if (c) c.scrollIntoView({ behavior: 'smooth', block: 'start' });
  });
  // Khối gợi ý: mỗi tab = một nhóm «tour nổi bật» nhập ở trang
  $$('[data-sp-nut]').forEach(function (b) {
    b.addEventListener('click', function () {
      $$('[data-sp-nut]').forEach(function (x) { x.classList.toggle('active', x === b); });
      $$('[data-sp]').forEach(function (x) { x.hidden = x.dataset.sp !== b.dataset.spNut; });
    });
  });
})();
