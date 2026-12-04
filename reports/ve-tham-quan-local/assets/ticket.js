/* Rooty Trip · Vé tham quan (bản local 12/2026)
   Không phụ thuộc jQuery; chỉ chạy trong .rt-ticket-catalog / .rt-ticket-detail. */
(function () {
  'use strict';

  var money = new Intl.NumberFormat('vi-VN');
  var dong = function (n) { return money.format(n) + ' đ'; };

  /* ---------- Trang danh mục: tìm, lọc, sắp xếp ---------- */
  var catalog = document.querySelector('.rt-ticket-catalog');
  if (catalog) {
    var grid = catalog.querySelector('.rt-grid');
    var items = Array.prototype.slice.call(grid.children);
    var search = catalog.querySelector('#rt-search');
    var sort = catalog.querySelector('#rt-sort');
    var chips = catalog.querySelectorAll('.rt-chip');
    var count = catalog.querySelector('.rt-count');
    var empty = catalog.querySelector('.rt-empty');
    var filter = 'all';

    var plain = function (s) {
      return s.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '').replace(/đ/g, 'd');
    };

    var render = function () {
      var q = plain(search.value.trim());
      var shown = items.filter(function (li) {
        var okFilter = filter === 'all' || li.dataset.tags.split(' ').indexOf(filter) !== -1;
        var okText = !q || plain(li.dataset.name).indexOf(q) !== -1;
        li.hidden = !(okFilter && okText);
        return !li.hidden;
      });
      var ordered = items.slice();
      if (sort.value === 'asc' || sort.value === 'desc') {
        var dir = sort.value === 'asc' ? 1 : -1;
        ordered.sort(function (a, b) { return (a.dataset.price - b.dataset.price) * dir; });
      } else {
        ordered.sort(function (a, b) { return a.dataset.order - b.dataset.order; });
      }
      ordered.forEach(function (li) { grid.appendChild(li); });
      count.textContent = 'Hiển thị ' + shown.length + ' / ' + items.length + ' vé';
      empty.hidden = shown.length > 0;
    };

    Array.prototype.forEach.call(chips, function (chip) {
      chip.addEventListener('click', function () {
        filter = chip.dataset.filter;
        Array.prototype.forEach.call(chips, function (c) { c.setAttribute('aria-pressed', c === chip ? 'true' : 'false'); });
        render();
      });
    });
    search.addEventListener('input', render);
    sort.addEventListener('change', render);
    render();
  }

  /* ---------- Trang chi tiết vé ---------- */
  var detail = document.querySelector('.rt-ticket-detail');
  if (!detail) return;

  // Gallery ảnh lớn + thumbnail
  var mainImg = detail.querySelector('#rt-gal-img');
  var mainCap = detail.querySelector('#rt-gal-cap');
  var galCount = detail.querySelector('.rt-gal-count');
  var thumbs = Array.prototype.slice.call(detail.querySelectorAll('.rt-thumb'));
  var current = 0;
  var show = function (i) {
    current = (i + thumbs.length) % thumbs.length;
    var img = thumbs[current].querySelector('img');
    mainImg.src = thumbs[current].dataset.full;
    mainImg.alt = img.alt;
    mainCap.textContent = img.alt;
    galCount.textContent = (current + 1) + ' / ' + thumbs.length;
    thumbs.forEach(function (t, k) { t.setAttribute('aria-current', k === current ? 'true' : 'false'); });
  };
  thumbs.forEach(function (t, k) { t.addEventListener('click', function () { show(k); }); });
  detail.querySelector('.rt-gal-prev').addEventListener('click', function () { show(current - 1); });
  detail.querySelector('.rt-gal-next').addEventListener('click', function () { show(current + 1); });

  // Ngày theo giờ Việt Nam
  var ymd = new Intl.DateTimeFormat('sv-SE', { timeZone: 'Asia/Ho_Chi_Minh', year: 'numeric', month: '2-digit', day: '2-digit' });
  var today = ymd.format(new Date());
  var addDays = function (iso, n) {
    var d = new Date(iso + 'T00:00:00Z');
    d.setUTCDate(d.getUTCDate() + n);
    return d.toISOString().slice(0, 10);
  };
  var vnDate = function (iso) { return iso.split('-').reverse().join('/'); };
  var weekday = function (iso) {
    return ['Chủ nhật', 'Thứ 2', 'Thứ 3', 'Thứ 4', 'Thứ 5', 'Thứ 6', 'Thứ 7'][new Date(iso + 'T00:00:00Z').getUTCDay()];
  };

  var packs = Array.prototype.slice.call(detail.querySelectorAll('.rt-pack'));
  var productId = detail.dataset.productId;

  packs.forEach(function (pack) {
    var more = pack.querySelector('.rt-more');
    var info = pack.querySelector('.rt-pack-detail');
    more.addEventListener('click', function () {
      var open = info.hidden;
      info.hidden = !open;
      more.setAttribute('aria-expanded', open ? 'true' : 'false');
      more.textContent = open ? 'Thu gọn ▴' : 'Chi tiết gói ▾';
    });

    var book = pack.querySelector('.rt-book');
    var choose = pack.querySelector('.rt-choose');
    choose.addEventListener('click', function () {
      var opening = book.hidden;
      packs.forEach(function (p) {
        p.classList.remove('is-active');
        p.querySelector('.rt-book').hidden = true;
        p.querySelector('.rt-choose').setAttribute('aria-expanded', 'false');
        p.querySelector('.rt-choose').textContent = 'Chọn gói';
      });
      if (opening) {
        pack.classList.add('is-active');
        book.hidden = false;
        choose.setAttribute('aria-expanded', 'true');
        choose.textContent = 'Đang chọn ✓';
        if (!date) setDate(today, false);
        book.querySelector('.rt-date-pill').focus({ preventScroll: true });
        book.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      }
    });

    // Ngày sử dụng
    var date = null;
    var pills = book.querySelectorAll('.rt-date-pill');
    var input = book.querySelector('.rt-date-input');
    var dateNote = book.querySelector('.rt-date-note');
    input.min = today;
    input.max = addDays(today, 180);
    pills[0].dataset.date = today;
    pills[1].dataset.date = addDays(today, 1);
    var setDate = function (iso, fromInput) {
      date = iso;
      Array.prototype.forEach.call(pills, function (p) { p.setAttribute('aria-pressed', !fromInput && p.dataset.date === iso ? 'true' : 'false'); });
      input.classList.toggle('is-on', !!iso);
      input.value = iso || '';
      dateNote.textContent = iso ? 'Ngày sử dụng: ' + weekday(iso) + ', ' + vnDate(iso) : 'Chưa chọn ngày sử dụng.';
      update();
    };
    Array.prototype.forEach.call(pills, function (p) {
      p.addEventListener('click', function () { setDate(p.dataset.date, false); });
    });
    input.addEventListener('change', function () {
      if (input.value && input.value >= today) setDate(input.value, true);
      else setDate(null, false);
    });

    // Bộ tăng giảm số lượng
    var rows = Array.prototype.slice.call(book.querySelectorAll('.rt-qty'));
    var qty = {};
    rows.forEach(function (row) {
      var key = row.dataset.type;
      var min = Number(row.dataset.min);
      var max = Number(row.dataset.max);
      var out = row.querySelector('output');
      var minus = row.querySelector('[data-step="-1"]');
      var plus = row.querySelector('[data-step="1"]');
      var enabled = row.dataset.price !== '';
      qty[key] = enabled ? min : 0;
      var paint = function () {
        out.textContent = qty[key];
        minus.disabled = !enabled || qty[key] <= min;
        plus.disabled = !enabled || qty[key] >= max;
      };
      [minus, plus].forEach(function (b) {
        b.addEventListener('click', function () {
          qty[key] = Math.min(max, Math.max(min, qty[key] + Number(b.dataset.step)));
          paint();
          update();
        });
      });
      paint();
    });

    var total = book.querySelector('.rt-total output');
    var pay = book.querySelector('.rt-pay');
    var preview = book.querySelector('.rt-preview');
    var sum = function () {
      return rows.reduce(function (s, row) {
        return row.dataset.price === '' ? s : s + qty[row.dataset.type] * Number(row.dataset.price);
      }, 0);
    };
    function update() {
      var people = rows.reduce(function (s, row) { return s + qty[row.dataset.type]; }, 0);
      total.textContent = dong(sum());
      pay.disabled = !date || people < 1;
      pay.title = !date ? 'Chọn ngày sử dụng trước' : '';
      preview.hidden = true;
    }

    // Bản local: chưa gửi đi đâu, chỉ hiện dữ liệu sẽ truyền cho checkout thật
    book.addEventListener('submit', function (e) {
      e.preventDefault();
      if (!book.checkValidity()) { book.reportValidity(); return; }
      var price = function (type) {
        var row = book.querySelector('.rt-qty[data-type="' + type + '"]');
        return row && row.dataset.price !== '' ? row.dataset.price : '';
      };
      var data = {
        proId: productId,
        typeCombo: pack.dataset.combo,
        dateStart: vnDate(date),
        qtyAdult: qty.adult || 0,
        priceAdult: price('adult'),
        qtyChild: qty.child || 0,
        priceChild: price('child'),
        total: sum(),
        name: book.elements.name.value.trim(),
        phone: book.elements.phone.value.trim(),
        email: book.elements.email.value.trim()
      };
      if (qty.senior !== undefined) {
        data.qtySenior = qty.senior;
        data.priceSenior = price('senior');
      }
      preview.querySelector('code').textContent = Object.keys(data).map(function (k) { return k + '=' + data[k]; }).join(' · ');
      preview.hidden = false;
    });

    update();
  });
})();
