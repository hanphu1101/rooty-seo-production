/* Rooty · Tour trong ngày giao diện mới (snippet riêng, chị Hân 19/12/2026) */
(function () {
  var main = document.querySelector('.rt-tour-v2');
  if (!main) return;
  var tien = function (n) { return Number(n).toLocaleString('vi-VN') + 'đ'; };
  var vnDate = function (iso) { return iso.split('-').reverse().join('/'); };

  /* ---- Ảnh: bấm để phóng to, chuyển ảnh ---- */
  var all = Array.prototype.map.call(main.querySelectorAll('.rtt-gal-all i'), function (i) {
    return { src: i.getAttribute('data-src'), alt: i.getAttribute('data-alt') || '' };
  });
  var lb = main.querySelector('.rtt-lb'), cur = 0;
  var show = function (k) {
    if (!all.length) return;
    cur = (k + all.length) % all.length;
    lb.querySelector('img').src = all[cur].src;
    lb.querySelector('img').alt = all[cur].alt;
    lb.querySelector('figcaption').textContent = (cur + 1) + ' / ' + all.length + (all[cur].alt ? ' · ' + all[cur].alt : '');
    lb.hidden = false;
  };
  Array.prototype.forEach.call(main.querySelectorAll('.rtt-gal-i'), function (b) {
    b.addEventListener('click', function () { show(Number(b.dataset.i)); });
  });
  lb.querySelector('.rtt-lb-x').addEventListener('click', function () { lb.hidden = true; });
  lb.querySelector('.rtt-lb-p').addEventListener('click', function () { show(cur - 1); });
  lb.querySelector('.rtt-lb-n').addEventListener('click', function () { show(cur + 1); });
  lb.addEventListener('click', function (e) { if (e.target === lb) lb.hidden = true; });
  document.addEventListener('keydown', function (e) {
    if (lb.hidden) return;
    if (e.key === 'Escape') lb.hidden = true;
    if (e.key === 'ArrowLeft') show(cur - 1);
    if (e.key === 'ArrowRight') show(cur + 1);
  });

  /* ---- «Tải lịch trình» (như mẫu): tệp chữ từ nội dung lịch trình trên trang ---- */
  var tai = main.querySelector('[data-tai]');
  if (tai) tai.addEventListener('click', function () {
    var lt = main.querySelector('#sec-itinerary'), h1 = main.querySelector('h1');
    var meta = main.querySelector('.rtt-meta');
    var chu = ['ROOTY TRIP PHÚ QUỐC – ' + h1.textContent.trim().toUpperCase(), (meta ? meta.innerText.replace(/\s*\n\s*/g, ' · ') : ''),
      'Hotline / Zalo: 088.606.8886 · cskh@rootytrip.com', '', lt.innerText.replace(/^PHẦN 2[^\n]*\n/i, '').trim(), '', location.href.split('?')[0]].join('\n');
    var a = document.createElement('a');
    a.href = URL.createObjectURL(new Blob([chu], { type: 'text/plain;charset=utf-8' }));
    a.download = 'lich-trinh-' + (location.pathname.split('/').filter(Boolean).pop() || 'tour') + '.txt';
    document.body.appendChild(a);
    a.click();
    setTimeout(function () { URL.revokeObjectURL(a.href); a.remove(); }, 500);
  });

  /* ---- Thanh mục: tô mục đang xem ---- */
  var tabs = Array.prototype.slice.call(main.querySelectorAll('.rtt-tabs a'));
  if ('IntersectionObserver' in window && tabs.length) {
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (e) {
        if (!e.isIntersecting) return;
        tabs.forEach(function (a) { a.classList.toggle('on', a.getAttribute('href') === '#' + e.target.id); });
      });
    }, { rootMargin: '-30% 0px -60% 0px' });
    tabs.forEach(function (a) { var s = main.querySelector(a.getAttribute('href')); if (s) io.observe(s); });
  }

  /* ---- Khung đặt tour (theo mẫu netlify) ---- */
  var form = main.querySelector('.rtt-form');
  var goi = JSON.parse(form.dataset.goi || '[]');
  var st = { i: Number(form.dataset.chon || 0), ngay: '', nl: 1, te: 0, eb: 0 };
  var $ = function (s) { return form.querySelector(s); };
  var ngay = $('[name="ngay"]'), msg = $('.rtt-msg');
  var pm = main.querySelector('.rtt-pm'), pmf = pm.querySelector('form'), pmMsg = pm.querySelector('.rtt-msg'), pay = pm.querySelector('.rtt-pay');
  var bao = function (t, el) { el = el || msg; el.textContent = t; el.hidden = !t; };

  // Giá theo ngày đi: dòng «Giá theo ngày đi» khớp sau cùng; không có thì giá gói
  var gia = function () {
    var g = goi[st.i] || { nl: 0, te: 0, lich: [] }, out = { nl: g.nl, te: g.te, ghi: '' };
    if (st.ngay) {
      (g.lich || []).forEach(function (l) {
        if (st.ngay >= l.tu && st.ngay <= (l.den || '9999-12-31')) out = { nl: l.nl, te: l.te, ghi: l.ghi || ('Giá áp dụng từ ' + vnDate(l.tu)) };
      });
    }
    return out;
  };
  var giam = function () {
    var g = goi[st.i] || {}, ve = st.nl + st.te / 2;
    return g.giam && ve > 4 ? Math.round((ve - 4) * g.giam) : 0;
  };
  var tong = function () { var p = gia(); return st.nl * p.nl + st.te * p.te - giam(); };
  var dongTom = function () {
    var g = goi[st.i] || {}, p = gia();
    return '<p class="rtt-tam-goi"><span>' + (g.ten || '') + '</span><span>' + (st.ngay ? vnDate(st.ngay) : 'Chưa chọn ngày') + '</span></p>'
      + '<p><span>' + st.nl + ' người lớn × ' + tien(p.nl) + '</span><strong>' + tien(st.nl * p.nl) + '</strong></p>'
      + (st.te ? '<p><span>' + st.te + ' trẻ em × ' + tien(p.te) + '</span><strong>' + tien(st.te * p.te) + '</strong></p>' : '')
      + (st.eb ? '<p><span>' + st.eb + ' em bé</span><strong>Miễn phí</strong></p>' : '')
      + (giam() ? '<p class="rtt-giam"><span>Ưu đãi nhóm từ vé thứ 5</span><strong>−' + tien(giam()) + '</strong></p>' : '');
  };

  var ve = function () {
    var g = goi[st.i] || {}, p = gia(), lh = !p.nl;
    Array.prototype.forEach.call(form.querySelectorAll('.rtt-goi button'), function (b) {
      b.setAttribute('aria-pressed', Number(b.dataset.i) === st.i ? 'true' : 'false');
    });
    $('[data-gia]').textContent = lh ? 'Liên hệ' : tien(p.nl);
    main.querySelector('[data-mgia]').textContent = lh ? 'Liên hệ' : tien(p.nl);
    var co = g.goc && g.goc > p.nl && !lh, goc = $('[data-goc]'), tag = $('[data-giam-tag]');
    goc.hidden = !co;
    goc.textContent = co ? tien(g.goc) : '';
    tag.hidden = !co;
    tag.textContent = co ? 'Giảm ' + Math.round((g.goc - p.nl) / 1000) + 'k/khách' : '';
    var ng = $('[data-ngay-ghi]');
    ng.textContent = p.ghi;
    ng.hidden = !p.ghi;
    var gg = $('[data-goi-ghi]');
    gg.textContent = g.ghi ? '✓ ' + g.ghi : '';
    gg.hidden = !g.ghi;
    $('[data-dat]').hidden = lh;
    $('[data-lh]').hidden = !lh;
    if (!p.te) st.te = 0;
    form.querySelector('[data-loai="te"]').hidden = !p.te;
    Array.prototype.forEach.call(form.querySelectorAll('.rtt-sl-i'), function (row) {
      var k = row.dataset.loai;
      row.querySelector('output').textContent = st[k];
      row.querySelector('[data-b="-1"]').disabled = st[k] <= (k === 'nl' ? 1 : 0);
    });
    $('[data-dong]').innerHTML = dongTom();
    var tk = (co ? (g.goc - p.nl) * st.nl : 0) + giam(), tkEl = $('[data-tk]');
    tkEl.hidden = !tk;
    tkEl.textContent = tk ? 'Tiết kiệm ' + tien(tk) : '';
    $('[data-tong]').textContent = tien(tong());
  };

  Array.prototype.forEach.call(form.querySelectorAll('.rtt-goi button'), function (b) {
    b.addEventListener('click', function () { st.i = Number(b.dataset.i); bao(''); ve(); });
  });
  Array.prototype.forEach.call(form.querySelectorAll('.rtt-sl-i'), function (row) {
    Array.prototype.forEach.call(row.querySelectorAll('[data-b]'), function (b) {
      b.addEventListener('click', function () {
        var k = row.dataset.loai;
        st[k] = Math.max(k === 'nl' ? 1 : 0, Math.min(50, st[k] + Number(b.dataset.b)));
        ve();
      });
    });
  });
  ngay.addEventListener('change', function () { st.ngay = ngay.value; bao(''); ve(); });
  ve();

  // «Thanh toán ngay» → cửa sổ xác nhận (như mẫu): tóm tắt + họ tên, SĐT, email
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    bao('');
    if (!st.ngay || (ngay.min && st.ngay < ngay.min)) { bao('Vui lòng chọn ngày khởi hành.'); ngay.focus(); return; }
    var don = form.elements.address;
    if (!don.value.trim()) { bao('Vui lòng nhập điểm đón.'); don.focus(); return; }
    pm.querySelector('[data-pm-tom]').innerHTML = dongTom() + '<p class="rtt-pm-tong"><span>Tổng thanh toán</span><strong>' + tien(tong()) + '</strong></p>'
      + '<p class="rtt-pm-don">Điểm đón: ' + don.value.trim().replace(/</g, '&lt;') + '</p>';
    bao('', pmMsg);
    pay.disabled = false;
    pm.hidden = false;
    pmf.elements.name.focus();
  });
  pm.querySelector('.rtt-pm-x').addEventListener('click', function () { pm.hidden = true; });
  pm.addEventListener('click', function (e) { if (e.target === pm) pm.hidden = true; });

  /* ---- Xác nhận: nối vào luồng đặt tour của theme (default.js · .m-contact-product) ---- */
  pmf.addEventListener('submit', function (e) {
    e.preventDefault();
    var bad = Array.prototype.filter.call(pmf.querySelectorAll('[required]'), function (i) { return !i.checkValidity(); })[0];
    if (bad) { bao('Vui lòng điền đủ và đúng các ô có dấu *.', pmMsg); bad.focus(); return; }
    var p = gia();
    var note = form.elements.note.value.trim();
    if (st.eb) note = 'Em bé dưới 1m (miễn phí): ' + st.eb + (note ? ' · ' + note : '');
    var d = {
      typeCombo: goi[st.i].ten, dateStart: vnDate(st.ngay), qtyAdult: st.nl, qtyChild: st.te,
      priceAdult: p.nl, priceChild: p.te, total: tong(),
      name: pmf.elements.name.value.trim(), phone: pmf.elements.phone.value.trim(), email: pmf.elements.email.value.trim(),
      address: form.elements.address.value.trim(), note: note
    };
    var bridge = document.querySelector('.rt-theme-bridge .m-contact-product');
    var popup = document.querySelector('.m-buy-product-popup');
    var cf = popup && popup.querySelector('form.wpcf7-form');
    var human = pm.querySelector('.rtt-human'), lan = 0;
    var mo_khung = function () { pay.disabled = false; pm.hidden = true; bao('Chưa gửi được thông tin đặt tour. Vui lòng kiểm tra lại các ô trong khung vừa mở.'); popup.classList.add('open'); };
    var gui = function () {
      var nghe = function (ev) {
        if (!cf.contains(ev.target)) return;
        ['wpcf7invalid', 'wpcf7spam', 'wpcf7mailfailed'].forEach(function (t) { document.removeEventListener(t, nghe); });
        mo_khung();
      };
      ['wpcf7invalid', 'wpcf7spam', 'wpcf7mailfailed'].forEach(function (t) { document.addEventListener(t, nghe); });
      if (cf.requestSubmit) cf.requestSubmit(); else window.jQuery(cf).trigger('submit');
    };
    // Cloudflare Turnstile: dùng mã sẵn có của form; hết hạn → hiện ô xác minh ngay trong cửa sổ xác nhận
    var xac_minh = function () {
      var o = cf.querySelector('[name="cf-turnstile-response"]'), w = cf.querySelector('.cf-turnstile'), ts = window.turnstile;
      if (!o || !w || !ts) { gui(); return; }
      var het = false;
      try { het = ts.isExpired('#' + w.id); } catch (x) { het = false; }
      if (o.value && !het) { gui(); return; }
      bao('Vui lòng bấm xác minh bên dưới, hệ thống sẽ tự chuyển sang thanh toán.', pmMsg);
      human.hidden = false;
      human.innerHTML = '';
      ts.render(human, { sitekey: w.getAttribute('data-sitekey'), action: w.getAttribute('data-action') || 'contact-form-7',
        language: w.getAttribute('data-language') || 'auto',
        callback: function (tok) { o.value = tok; human.hidden = true; bao('Đang chuyển sang trang thanh toán…', pmMsg); gui(); } });
    };
    // WP Rocket tải jQuery / script theme trễ → chờ tới khi nút của theme đã gắn sự kiện
    var go = function () {
      var jq = window.jQuery;
      var san = jq && jq._data && (jq._data(bridge, 'events') || {}).click;
      if (!san) {
        if (++lan < 40) setTimeout(go, 250); else bao('Trang chưa tải xong, vui lòng thử lại sau vài giây.', pmMsg);
        return;
      }
      var box = jq('.rt-theme-bridge');
      box.find('.m-date-start').val(d.dateStart.split('/').reverse().join('/')); // dd/mm/yyyy → yyyy/mm/dd như datepicker theme
      box.find('.m-quantity-people').val(d.qtyAdult);
      box.find('.m-quantity-child').val(d.qtyChild);
      box.find('p.m-tour').text(d.typeCombo).data('price', Number(d.priceAdult)).data('price-child', Number(d.priceChild || 0)).data('price-surcharge', '');
      box.find('.price-main-combo').attr('data-price_total', d.total);
      box.find('.m-tour-class').attr('data-purchased', 'true');
      jq("[data-name='your-name'] input").val(d.name);
      jq("[data-name='your-tel'] input").val(d.phone);
      jq("[data-name='your-email'] input").val(d.email);
      jq("[data-name='your-address'] input").val(d.address);
      jq("[data-name='your-message'] textarea").val(d.note);
      pay.disabled = true;
      bao('Đang chuyển sang trang thanh toán…', pmMsg);
      popup.classList.remove('open');
      jq(bridge).trigger('click');
      // Theme tạo đơn tạm (created_order_fake) xong thì mở khung → đóng ngay, tự gửi form
      var cho = 0;
      var doi = setInterval(function () {
        if (popup.classList.contains('open') || ++cho > 75) {
          clearInterval(doi);
          popup.classList.remove('open');
          if (!cf || !document.querySelector('.m-tour-class').getAttribute('data-payment-url')) { mo_khung(); return; }
          xac_minh();
        }
      }, 200);
    };
    if (!bridge || !popup) { bao('Chưa mở được khung đặt tour, vui lòng gọi 088.606.8886.', pmMsg); return; }
    go();
  });
})();
