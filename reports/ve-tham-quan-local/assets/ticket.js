/* Rooty Trip · Vé tham quan (bản local 12/2026)
   Không phụ thuộc jQuery; chỉ chạy trong .rt-ticket-catalog / .rt-ticket-detail. */
(function () {
  'use strict';

  // Chữ theo ngôn ngữ: trang tiếng Việt không có bảng dịch → giữ nguyên chữ gốc.
  // Bảng dịch (window.RT_VTQ_T) do WPCode in ra cho trang EN…; khoá = chữ tiếng Việt, {x} = chỗ điền.
  var T = function (s, v) {
    var t = (window.RT_VTQ_T && window.RT_VTQ_T[s]) || s;
    for (var k in v || {}) t = t.split('{' + k + '}').join(v[k]);
    return t;
  };
  var money = new Intl.NumberFormat(T('_locale') === '_locale' ? 'vi-VN' : T('_locale'));
  var dong = function (n) { return money.format(n) + (T('_donvi') === '_donvi' ? ' đ' : T('_donvi')); };

  /* ---------- Trang danh mục: tìm, lọc, sắp xếp ---------- */
  var catalog = document.querySelector('.rt-ticket-catalog');
  if (catalog) {
    // Banner nhiều ảnh: tự chuyển 5 giây/ảnh, bấm chấm để chọn; dừng khi rê chuột hoặc tab ẩn
    var slides = catalog.querySelectorAll('.rt-hero-bg');
    var dots = catalog.querySelectorAll('.rt-hero-dot');
    if (slides.length > 1) {
      var cur = 0;
      var show = function (n) {
        cur = (n + slides.length) % slides.length;
        Array.prototype.forEach.call(slides, function (s, j) { s.classList.toggle('is-on', j === cur); if (j === cur) s.loading = 'eager'; });
        Array.prototype.forEach.call(dots, function (d, j) { if (j === cur) d.setAttribute('aria-current', 'true'); else d.removeAttribute('aria-current'); });
      };
      Array.prototype.forEach.call(dots, function (d, j) { d.addEventListener('click', function () { show(j); }); });
      var hero = catalog.querySelector('.rt-hero');
      var hover = false;
      hero.addEventListener('mouseenter', function () { hover = true; });
      hero.addEventListener('mouseleave', function () { hover = false; });
      if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        setInterval(function () { if (!hover && !document.hidden) show(cur + 1); }, 5000);
      }
    }
    var grid = catalog.querySelector('.rt-grid');
    var items = Array.prototype.slice.call(grid.children);
    // Thanh tìm 3 ô (Khu vực · Loại hình · Từ khóa) + nút viên thuốc Tất cả / Nam Đảo / Bắc Đảo — theo mẫu netlify (chị Hân 19/12/2026)
    var search = catalog.querySelector('#rt-search');
    var oKhu = catalog.querySelector('#rt-o-khu');
    var oLoai = catalog.querySelector('#rt-o-loai');
    var pills = catalog.querySelectorAll('.rt-pill-dm a[data-khu]');
    var nut = catalog.querySelector('.rt-usb-nut');
    var count = catalog.querySelector('.rt-count');
    var empty = catalog.querySelector('.rt-empty');

    var plain = function (s) {
      return s.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '').replace(/đ/g, 'd');
    };

    var render = function () {
      var q = plain(search.value.trim()), khu = oKhu ? oKhu.value : 'all', loai = oLoai ? oLoai.value : 'all';
      var shown = items.filter(function (li) {
        var ok = (khu === 'all' || li.dataset.tags.split(' ').indexOf(khu) !== -1)
          && (loai === 'all' || li.dataset.loai === loai)
          && (!q || plain(li.dataset.name).indexOf(q) !== -1);
        li.hidden = !ok;
        return ok;
      });
      count.textContent = T('Hiển thị {a} / {b} vé', { a: shown.length, b: items.length });
      empty.hidden = shown.length > 0;
      Array.prototype.forEach.call(pills, function (a) {
        var on = a.dataset.khu === khu;
        a.classList.toggle('on', on);
        if (on) a.setAttribute('aria-current', 'true'); else a.removeAttribute('aria-current');
      });
    };
    var xuong = function () { grid.style.scrollMarginTop = '96px'; grid.scrollIntoView({ behavior: 'smooth', block: 'start' }); };

    Array.prototype.forEach.call(pills, function (a) {
      a.addEventListener('click', function (e) {
        e.preventDefault();
        if (oKhu) oKhu.value = a.dataset.khu;
        render();
      });
    });
    if (oKhu) oKhu.addEventListener('change', render);
    if (oLoai) oLoai.addEventListener('change', render);
    search.addEventListener('input', render);
    search.addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); render(); xuong(); } });
    if (nut) nut.addEventListener('click', function () { render(); xuong(); });
    render();
  }

  /* ---------- Trang chi tiết vé ---------- */
  /* ---------- Tô màu cụm từ trong tiêu đề (mẫu chị Hân 09/12/2026) ----------
     Tên vé → xanh ngọc; phần sau dấu «–» trong H1 → vàng. Chỉ bọc <span>, chữ giữ nguyên (không ảnh hưởng SEO). */
  var to = function (el, cum, lop) {
    if (!el || !cum) return false;
    var i = el.textContent.toLowerCase().indexOf(cum.toLowerCase());
    if (i < 0 || el.querySelector('.' + lop)) return false;
    var w = document.createTreeWalker(el, NodeFilter.SHOW_TEXT), n, vt = 0;
    while ((n = w.nextNode())) {
      if (i >= vt && i + cum.length <= vt + n.length) {
        var r = document.createRange();
        r.setStart(n, i - vt);
        r.setEnd(n, i - vt + cum.length);
        var sp = document.createElement('span');
        sp.className = 'rt-to ' + lop;
        r.surroundContents(sp);
        return true;
      }
      vt += n.length;
    }
    return false;
  };
  // Cụm chung dài nhất (theo từ) giữa hai câu — tìm tên vé nằm trong H1
  var chung = function (a, b) {
    var x = a.split(/\s+/), y = b.toLowerCase().split(/\s+/), tot = '';
    for (var i = 0; i < x.length; i++) {
      for (var j = i + 1; j <= x.length; j++) {
        var c = x.slice(i, j).join(' ');
        if (c.length > tot.length && (' ' + y.join(' ') + ' ').indexOf(' ' + c.toLowerCase() + ' ') >= 0) tot = c;
      }
    }
    return tot;
  };
  var cat = document.querySelector('.rt-ticket-catalog');
  if (cat) {
    var h = cat.querySelector('.rt-hero h1');
    var tu = h && h.textContent.trim().split(/\s+/);
    if (tu && tu.length > 2) to(h, tu.slice(-2).join(' '), 'rt-to-ngoc');
  }
  var dt = document.querySelector('.rt-ticket-detail');
  if (dt) {
    var detail = dt, ten = (detail.querySelector('.rt-crumb [aria-current]') || {}).textContent || '';
    var h1 = detail.querySelector('.rt-summary h1');
    if (h1) {
      var phan = h1.textContent.split(/\s[–—-]\s|\s?[|｜]\s?|：/);
      var c = chung(phan[0].trim(), ten);
      if (c.split(' ').length >= 1 && c.length >= 3) to(h1, c, 'rt-to-ngoc');
      if (phan.length > 1 && phan[phan.length - 1].trim().length > 1) to(h1, phan[phan.length - 1].trim(), 'rt-to-vang');
    }
    ['#rt-packs-h', '#rt-faq-h'].forEach(function (s) { to(detail.querySelector(s), ten.trim(), 'rt-to-ngoc'); });
  }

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

  // Xem ảnh toàn màn hình: bấm ảnh lớn (cả bộ ảnh) hoặc ảnh của gói (1 ảnh)
  var box = document.createElement('dialog');
  box.className = 'rt-lightbox';
  box.setAttribute('aria-label', T('Xem ảnh'));
  box.innerHTML = '<button type="button" class="rt-lb-close" aria-label="' + T('Đóng ảnh') + '">×</button>' +
    '<button type="button" class="rt-lb-nav rt-lb-prev" aria-label="' + T('Ảnh trước') + '">‹</button>' +
    '<figure><img alt=""><figcaption aria-live="polite"></figcaption></figure>' +
    '<button type="button" class="rt-lb-nav rt-lb-next" aria-label="' + T('Ảnh sau') + '">›</button>';
  detail.appendChild(box);
  var lbImg = box.querySelector('img');
  var lbCap = box.querySelector('figcaption');
  var lbList = [];
  var lbAt = 0;
  var lbShow = function (i) {
    lbAt = (i + lbList.length) % lbList.length;
    lbImg.src = lbList[lbAt].src;
    lbImg.alt = lbList[lbAt].alt;
    lbCap.textContent = lbList[lbAt].alt + (lbList.length > 1 ? ' · ' + (lbAt + 1) + ' / ' + lbList.length : '');
  };
  var lbOpen = function (list, i) {
    lbList = list;
    box.classList.toggle('is-single', list.length < 2);
    lbShow(i);
    box.showModal();
  };
  box.querySelector('.rt-lb-close').addEventListener('click', function () { box.close(); });
  box.querySelector('.rt-lb-prev').addEventListener('click', function () { lbShow(lbAt - 1); });
  box.querySelector('.rt-lb-next').addEventListener('click', function () { lbShow(lbAt + 1); });
  box.addEventListener('click', function (e) { if (e.target === box) box.close(); });
  box.addEventListener('keydown', function (e) {
    if (e.key === 'ArrowLeft') lbShow(lbAt - 1);
    if (e.key === 'ArrowRight') lbShow(lbAt + 1);
  });
  var galleryList = thumbs.map(function (t) { return { src: t.dataset.full, alt: t.querySelector('img').alt }; });
  mainImg.tabIndex = 0;
  mainImg.addEventListener('click', function () { lbOpen(galleryList, current); });
  mainImg.addEventListener('keydown', function (e) { if (e.key === 'Enter') lbOpen(galleryList, current); });
  Array.prototype.forEach.call(detail.querySelectorAll('.rt-pack-img img'), function (img) {
    img.addEventListener('click', function (e) {
      e.stopPropagation();
      lbOpen([{ src: img.currentSrc || img.src, alt: img.alt }], 0);
    });
  });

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
    return T(['Chủ nhật', 'Thứ 2', 'Thứ 3', 'Thứ 4', 'Thứ 5', 'Thứ 6', 'Thứ 7'][new Date(iso + 'T00:00:00Z').getUTCDay()]);
  };

  var packs = Array.prototype.slice.call(detail.querySelectorAll('.rt-pack'));
  var productId = detail.dataset.productId;
  // Chữ nút sửa được trong CMS (trang Vé tham quan › «Chữ trên trang vé»)
  var tChon = detail.dataset.tChon || T('Chọn gói');
  var tDang = detail.dataset.tDang || T('Đang chọn ✓');
  // Hạn đặt trước (bật/tắt theo từng vé trong CMS): ngày sớm nhất khách được chọn
  var earliest = today;
  var hanDat = '';
  if (detail.dataset.datTruoc !== undefined) {
    var nTruoc = Number(detail.dataset.datTruoc) || 0;
    var gio = detail.dataset.datGio;
    var bayGio = new Intl.DateTimeFormat('en-GB', { timeZone: 'Asia/Ho_Chi_Minh', hour: '2-digit', minute: '2-digit', hourCycle: 'h23' }).format(new Date());
    if (gio && bayGio >= gio) nTruoc += 1;
    earliest = addDays(today, nTruoc);
    hanDat = T('Vé này cần đặt trước') + (Number(detail.dataset.datTruoc) ? T(' {n} ngày', { n: detail.dataset.datTruoc }) : '')
      + (gio ? T(', chốt {g} hằng ngày', { g: gio }) : '') + T('. Ngày sớm nhất: {d}.', { d: vnDate(earliest) });
  }

  packs.forEach(function (pack) {
    var more = pack.querySelector('.rt-more');
    var info = pack.querySelector('.rt-pack-detail');
    more.addEventListener('click', function () {
      var open = info.hidden;
      info.hidden = !open;
      more.setAttribute('aria-expanded', open ? 'true' : 'false');
      more.textContent = open ? T('Thu gọn ▴') : T('Chi tiết gói ▾');
    });

    var book = pack.querySelector('.rt-book');
    var choose = pack.querySelector('.rt-choose');
    // Bấm vào hàng gói (ngoài nút) = mở / thu gói
    pack.querySelector('.rt-pack-row').addEventListener('click', function (e) {
      if (!e.target.closest('button, a, input, img')) choose.click();
    });
    choose.addEventListener('click', function () {
      var opening = book.hidden;
      packs.forEach(function (p) {
        p.classList.remove('is-active');
        if (p !== pack || !opening) {
          p.querySelector('.rt-pack-detail').hidden = true;
          p.querySelector('.rt-more').setAttribute('aria-expanded', 'false');
          p.querySelector('.rt-more').textContent = T('Chi tiết gói ▾');
        }
        p.querySelector('.rt-book').hidden = true;
        p.querySelector('.rt-choose').setAttribute('aria-expanded', 'false');
        p.querySelector('.rt-choose').textContent = tChon;
      });
      if (opening) {
        pack.classList.add('is-active');
        book.hidden = false;
        choose.setAttribute('aria-expanded', 'true');
        choose.textContent = tDang;
        if (!date) setDate(earliest, false);
        book.querySelector('.rt-date-pill:not([hidden])').focus({ preventScroll: true });
        book.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      }
    });

    // Ngày sử dụng
    var date = null;
    var pills = book.querySelectorAll('.rt-date-pill');
    var input = book.querySelector('.rt-date-input');
    var dateNote = book.querySelector('.rt-date-note');
    input.min = earliest;
    input.max = addDays(today, 180);
    pills[0].dataset.date = today;
    pills[1].dataset.date = addDays(today, 1);
    // Hôm nay / Ngày mai trước ngày sớm nhất → ẩn, thêm nút ngày sớm nhất
    Array.prototype.forEach.call(pills, function (p) { if (p.dataset.date < earliest) p.hidden = true; });
    if (earliest > pills[1].dataset.date) {
      var nutSom = pills[1].cloneNode(false);
      nutSom.hidden = false;
      nutSom.dataset.date = earliest;
      nutSom.textContent = T('Sớm nhất {d}', { d: vnDate(earliest).slice(0, 5) });
      pills[1].after(nutSom);
    }
    pills = book.querySelectorAll('.rt-date-pill:not([hidden])');
    // Giá theo lịch + ngày bán trong tuần (nhập trong CMS, từng gói)
    var lich = pack.dataset.lich ? JSON.parse(pack.dataset.lich) : [];
    var thu = pack.dataset.thu ? pack.dataset.thu.split(',').map(Number) : null;
    var blocked = false;
    var applyPrices = function (iso) {
      var ky = null;
      if (iso) {
        for (var i = 0; i < lich.length; i++) {
          if (lich[i].tu <= iso && iso <= lich[i].den) { ky = lich[i]; break; }
        }
      }
      var khoa = { adult: 'nl', child: 'te', senior: 'ct' };
      rows.forEach(function (row) {
        if (row.dataset.price === '') return;
        var gia = (ky && ky[khoa[row.dataset.type]]) || Number(row.dataset.base);
        row.dataset.price = gia;
        var span = row.querySelector('.rt-qty-info span');
        var cu = span.dataset.goc;
        span.textContent = dong(gia) + (span.dataset.sau !== undefined ? span.dataset.sau : cu.slice(cu.indexOf(' / vé')));
      });
      return ky;
    };
    var setDate = function (iso, fromInput, giuO) {
      date = iso;
      Array.prototype.forEach.call(pills, function (p) { p.setAttribute('aria-pressed', !fromInput && p.dataset.date === iso ? 'true' : 'false'); });
      input.classList.toggle('is-on', !!iso);
      if (!giuO) input.value = iso || ''; // đang gõ tay ngày chưa hợp lệ: giữ chữ khách đang gõ
      blocked = !!(iso && thu && thu.indexOf(new Date(iso + 'T00:00:00Z').getUTCDay()) < 0);
      var ky = applyPrices(iso);
      dateNote.classList.toggle('is-err', blocked);
      dateNote.textContent = !iso ? (giuO ? T('Chọn ngày từ {a} đến {b}.', { a: vnDate(earliest), b: vnDate(input.max) }) : hanDat || T('Chưa chọn ngày sử dụng.'))
        : blocked ? T('{w} gói này không bán (chỉ bán {t}). Vui lòng chọn ngày khác.', { w: weekday(iso), t: pack.dataset.thuChu })
        : T('Ngày sử dụng: {w}, {d}', { w: weekday(iso), d: vnDate(iso) })
          + (ky ? T(' · giá áp dụng {k}', { k: ky.den === '9999-12-31' ? T('từ {d}', { d: vnDate(ky.tu) }) : vnDate(ky.tu) + '–' + vnDate(ky.den) }) + (ky.ghi ? ' (' + ky.ghi + ')' : '') : '');
      update();
    };
    Array.prototype.forEach.call(pills, function (p) {
      p.addEventListener('click', function () { setDate(p.dataset.date, false); });
    });
    // Gõ tay: trình duyệt báo «đổi» cả lúc năm còn gõ dở (0002…) → trước đây ô bị xoá trắng, không gõ được ngày (chị Hân 31/12/2026)
    input.addEventListener('change', function () {
      if (input.value && input.value >= earliest && input.value <= input.max) setDate(input.value, true);
      // ngày / tháng gõ dở (gõ «0» của «05») trình duyệt báo rỗng → không ghi đè ô, giữ chữ khách đang gõ (chị Hân 02/01/2027)
      else setDate(null, true, true);
    });
    input.addEventListener('blur', function () { if (!date && input.value) input.value = ''; });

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
      if (!row.dataset.base) row.dataset.base = row.dataset.price;
      var span = row.querySelector('.rt-qty-info span');
      span.dataset.goc = span.textContent;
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
    // Tóm tắt đơn hàng dưới ô email: ngày sử dụng + từng loại khách × giá (chị Hân 19/12/2026)
    var tom = document.createElement('div');
    tom.className = 'rt-tom';
    tom.setAttribute('aria-live', 'polite');
    total.parentNode.parentNode.insertBefore(tom, total.parentNode);
    var TEN_KHACH = { adult: T('Người lớn'), child: T('Trẻ em'), senior: T('Người cao tuổi') };
    var pay = book.querySelector('.rt-pay');
    var preview = book.querySelector('.rt-preview');
    var sum = function () {
      return rows.reduce(function (s, row) {
        return row.dataset.price === '' ? s : s + qty[row.dataset.type] * Number(row.dataset.price);
      }, 0);
    };
    function update() {
      var people = rows.reduce(function (s, row) { return s + qty[row.dataset.type]; }, 0);
      // Chọn cách thanh toán (chị Hân 31/12/2026): OnePay cộng 3% phí vào tóm tắt + tổng; trang thanh toán của đơn tự chọn đúng cách (#89528)
      var op = book.elements.cach_tt && book.elements.cach_tt.value === 'onepay', phi = op ? Math.round(sum() * 0.03) : 0;
      total.textContent = dong(sum() + phi);
      var dong_tom = rows.filter(function (row) { return row.dataset.price !== '' && qty[row.dataset.type] > 0; }).map(function (row) {
        var k = row.dataset.type, n = qty[k];
        return '<p><span>' + n + 'x ' + (TEN_KHACH[k] || k) + '</span><strong>' + dong(n * Number(row.dataset.price)) + '</strong></p>';
      });
      tom.innerHTML = '<div class="rt-tom-dau"><span>' + T('Tóm tắt đơn hàng') + '</span><span class="rt-tom-ngay">'
        + (date ? T('Ngày: {d}', { d: vnDate(date) }) : T('Chưa chọn ngày')) + '</span></div>' + dong_tom.join('')
        + (phi ? '<p class="rt-tom-phi"><span>' + T('Phí thanh toán OnePay (3%)') + '</span><strong>+' + dong(phi) + '</strong></p>' : '');
      tom.hidden = !dong_tom.length;
      pay.disabled = !date || blocked || people < 1;
      pay.title = !date ? T('Chọn ngày sử dụng trước') : blocked ? T('Gói không bán vào ngày đã chọn') : '';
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
      // Trên web: đoạn nối checkout (WPCode) bắt sự kiện này và gọi luồng thanh toán của theme.
      // Bản local: không ai bắt → hiện dữ liệu sẽ gửi đi.
      var handled = !book.dispatchEvent(new CustomEvent('rt:checkout', { detail: data, bubbles: true, cancelable: true }));
      if (handled) return;
      preview.querySelector('code').textContent = Object.keys(data).map(function (k) { return k + '=' + data[k]; }).join(' · ');
      preview.hidden = false;
    });

    [].forEach.call(book.querySelectorAll('input[name="cach_tt"]'), function (o) { o.addEventListener('change', update); });
    update();
  });

})();

/* Điện thoại: thanh «Giá từ · Chọn gói» dính dưới đáy trang vé (như Tour trong ngày, chị Hân 29/12/2026); ẩn khi đang ở khu chọn gói */
(function () {
  var main = document.querySelector('.rt-ticket-detail');
  var cta = main && main.querySelector('.rt-price-cta');
  if (!cta || main.classList.contains('rt-ve-ngung')) return;
  var gia = cta.querySelector('strong'), nho = cta.querySelector('small'), nut = cta.querySelector('a.rt-btn');
  var bar = document.createElement('div');
  bar.className = 'rt-ve-mbar';
  bar.innerHTML = '<div>' + (nho ? '<small>' + nho.textContent + '</small>' : '') + '<strong>' + (gia ? gia.textContent : '') + '</strong></div>' +
    '<a href="#chon-goi">' + (window.RT_VTQ_T && window.RT_VTQ_T['Chọn gói'] ? window.RT_VTQ_T['Chọn gói'] : (document.documentElement.lang || 'vi').indexOf('vi') === 0 ? 'Chọn gói' : 'Select') + '</a>';
  document.body.appendChild(bar);
  document.documentElement.classList.add('rt-co-mbar');
  var goi = document.getElementById('chon-goi');
  var xem = function () {
    var r = goi ? goi.getBoundingClientRect() : null, c = cta.getBoundingClientRect();
    var an = c.bottom > 0 && c.top < window.innerHeight; // nút giá ở đầu trang còn thấy
    if (r && r.top < window.innerHeight * 0.6 && r.bottom > 120) an = true; // đang ở khu chọn gói
    bar.classList.toggle('an', an);
  };
  window.addEventListener('scroll', xem, { passive: true });
  xem();
})();
