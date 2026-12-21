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

  /* ---- Khung đặt tour (theo mẫu netlify) · giá theo «Bảng giá đặt tour» trong CMS — máy chủ tính lại khi tạo đơn ---- */
  var form = main.querySelector('.rtt-form');
  var goi = JSON.parse(form.dataset.goi || '[]');
  var BT = JSON.parse(form.dataset.cfg || 'null');
  var C = BT ? BT.cfg : null, O = BT ? BT.opt : { ty_gia: [], xe: [], seawalker: [] };
  var st = { i: Number(form.dataset.chon || 0), ngay: '', nl: 1, te: 0, eb: 0, hl: 0, don: -1, tra: -9, lat: null, lng: null, tlat: null, tlng: null, tay: false, an: false, ve: false, hdv: -1, sw: {}, tt: 'VND' };
  var VUNG = O.vung || [], BD = VUNG.length > 0;
  var $ = function (s) { return form.querySelector(s); };
  // Ưu đãi B2C + ưu đãi nhóm chỉ áp cho ngày đi đến hết mốc CMS (trống = luôn áp)
  var b2cCon = function () { return !(C && C.b2c_den) || !st.ngay || st.ngay <= C.b2c_den; };
  var ngay = $('[name="ngay"]'), msg = $('.rtt-msg');
  var pm = main.querySelector('.rtt-pm'), pmf = pm.querySelector('form'), pmMsg = pm.querySelector('.rtt-msg'), pay = pm.querySelector('.rtt-pay');
  var bao = function (t, el) { el = el || msg; el.textContent = t; el.hidden = !t; };
  var laGhep = function (t) { return /gh[eé]p|join|shared|group/i.test(t || ''); };
  var rieng = function () { return !laGhep((goi[st.i] || {}).ten); };
  var esc = function (s) { return String(s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); };

  // Tiền tệ: chỉ quy đổi để xem, thanh toán vẫn VNĐ (tỷ giá nhập ở «Sản phẩm › Cài đặt tour trong ngày»)
  var tt = function (n) {
    if (st.tt === 'VND') return tien(n);
    var r = (O.ty_gia || []).filter(function (x) { return x.ma === st.tt; })[0];
    if (!r) return tien(n);
    var v = n / r.vnd;
    return (Math.abs(v) >= 100 ? Math.round(v).toLocaleString('vi-VN') : v.toFixed(2)) + ' ' + st.tt;
  };
  var xe = function () {
    var n = st.nl + st.te + st.eb;
    return (O.xe || []).filter(function (x) { return n <= x.den; })[0] || null;
  };
  var theoBac = function (s, n) {
    var kq = null;
    String(s || '').split(',').forEach(function (p) {
      var m = p.match(/^\s*(\d+)\s*-\s*(\d+)\s*:\s*(\d+)/);
      if (m && n >= +m[1] && n <= +m[2]) kq = +m[3];
    });
    return kq;
  };
  // Giá gói tour ghép theo ngày đi: dòng «Giá theo ngày đi» khớp sau cùng; không có thì giá gói
  var giaGhep = function () {
    var g = goi[st.i] || { nl: 0, te: 0, lich: [] }, out = { nl: g.nl, te: g.te, ghi: '' };
    if (st.ngay) {
      (g.lich || []).forEach(function (l) {
        if (st.ngay >= l.tu && st.ngay <= (l.den || '9999-12-31')) out = { nl: l.nl, te: l.te, ghi: l.ghi || ('Giá áp dụng từ ' + vnDate(l.tu)) };
      });
    }
    return out;
  };

  // Cùng công thức với rooty_tnd_tinh() ở máy chủ
  var tinh = function () {
    if (BD && !st.tay) {
      st.don = st.lat === null ? -1 : diemKhu(khu(st.lat, st.lng));
      st.tra = rieng() && st.tlat !== null ? diemKhu(khu(st.tlat, st.tlng)) : -9;
    }
    var g = goi[st.i] || {}, nl = st.nl, te = st.te, kq = { ok: false, loi: '', lh: false, vh: false, tour: 0, dong: [], phi: [], tk: 0, don_nl: 0, don_te: 0, ghi: '' };
    if (rieng()) {
      if (!C || !C.rieng_bat) { kq.lh = true; return kq; }
      var ve = nl + te / 2, bv = Math.max(Math.floor(ve), C.rieng_min), b = null;
      C.rieng_bac.forEach(function (x) { if (bv >= x.tu && (x.den === '' || x.den === 0 || bv <= x.den)) b = x; });
      if (!b || !b.nl) { kq.lh = true; kq.loi = 'Đoàn ' + bv + ' khách cần điều hành báo giá. Vui lòng liên hệ Rooty Trip.'; return kq; }
      var gn = b.nl, gt = b.te !== '' ? b.te : Math.round(gn / 2);
      var tour = ve < C.rieng_min ? gn * C.rieng_min : nl * gn + te * gt;
      kq.don_nl = gn; kq.don_te = gt;
      kq.dong.push([ve < C.rieng_min ? 'Tour riêng ' + C.ma_rieng + ' · mức tối thiểu ' + C.rieng_min + ' khách × ' + tt(gn) : nl + ' người lớn × ' + tt(gn) + (te ? ' + ' + te + ' trẻ em × ' + tt(gt) : ''), tour]);
      if (C.rieng_giam_pt > 0 && (C.rieng_giam === 'luon' || (C.rieng_giam === 'tu10' && ve >= 10))) {
        var gg = Math.round(tour * C.rieng_giam_pt / 100 / 1000) * 1000;
        tour -= gg; kq.tk += gg;
        kq.dong.push(['Ưu đãi tour riêng −' + C.rieng_giam_pt + '%', -gg]);
      }
      if (C.ve_nl && (!C.ve_tu_chon || st.ve)) {
        var tv = nl * C.ve_nl + te * C.ve_te;
        tour += tv;
        kq.dong.push([C.ve_ten + ' (' + nl + ' × ' + tt(C.ve_nl) + (te ? ' + ' + te + ' × ' + tt(C.ve_te) : '') + ')', tv]);
      }
      kq.tour = tour;
      var x = xe();
      // mức phụ thu theo xe của một điểm: 0 = không phụ thu, null = Vận hành xác nhận; đón + trả 2 điểm → lấy mức cao hơn
      var mv = function (k) {
        if (k === -1 || k === -9) return 0;
        var d = k >= 0 ? C.don_rieng[k] : null, m = d && x ? d['x' + x.cho] : -1;
        return m === '' || m < 0 || m === undefined ? null : m;
      };
      if (st.don === -2) {
        if (C.khong_xe && x && x.giam) kq.phi.push(['Không dùng xe đưa đón (xe ' + x.cho + ' chỗ)', -x.giam]);
      } else {
        var m1 = mv(st.don), m2 = mv(st.tra);
        if (m1 === null || m2 === null) kq.vh = true;
        var mm = Math.max(m1 || 0, m2 || 0);
        if (mm > 0) kq.phi.push(['Phụ thu đón / trả ' + C.don_rieng[(m1 || 0) >= (m2 || 0) ? st.don : st.tra].ten + ' (xe ' + x.cho + ' chỗ)', mm]);
      }
      if (st.hdv >= 0 && C.hdv[st.hdv]) kq.phi.push(['HDV ' + C.hdv[st.hdv].ten, C.hdv[st.hdv].muc]);
      else if (st.hdv === -2 && C.khong_hdv) kq.phi.push(['Không dùng hướng dẫn viên', -C.khong_hdv]);
      var anN = C.an_rieng !== '' ? C.an_rieng : C.an_nl;
    } else {
      var p = giaGhep();
      if (!p.nl) { kq.lh = true; return kq; }
      kq.don_nl = p.nl; kq.don_te = p.te; kq.ghi = p.ghi;
      var vq = nl + te / 2, nhom = g.giam && vq > 4 && b2cCon() ? Math.round((vq - 4) * g.giam) : 0;
      kq.tour = nl * p.nl + te * p.te - nhom;
      kq.dong.push([nl + ' người lớn × ' + tt(p.nl), nl * p.nl]);
      if (te) kq.dong.push([te + ' trẻ em × ' + tt(p.te), te * p.te]);
      if (nhom) kq.dong.push(['Ưu đãi nhóm từ vé thứ 5', -nhom]);
      kq.tk += nhom + (C && C.b2c ? (b2cCon() ? C.b2c * nl : 0) : (g.goc > p.nl ? (g.goc - p.nl) * nl : 0));
      var z = C && st.don >= 0 ? C.don[st.don] : null;
      if (C && !C.don_mien_phi && (st.don === -3 || (st.don >= 0 && (!z || z.muc < 0)))) {
        kq.vh = true;
      } else if (C && st.don >= 0 && !C.don_mien_phi) {
        if (z.bac) {
          var mk = theoBac(z.bac, nl + te);
          if (mk === null) { kq.loi = 'Nhóm đông, vui lòng liên hệ để báo phụ thu đón.'; return kq; }
          if (mk) kq.phi.push(['Phụ thu đón ' + z.ten + ' (' + (nl + te) + ' khách × ' + tt(mk) + ')', mk * (nl + te)]);
        } else if (z.muc > 0) kq.phi.push(['Phụ thu đón ' + z.ten + ' (theo nhóm)', z.muc]);
      } else if (C && st.don === -2 && C.tu_tuc) {
        kq.phi.push(['Tự túc đến điểm tập trung (' + (nl + te) + ' khách)', -C.tu_tuc * (nl + te)]);
      }
      if (C && st.hl && C.hanh_ly) kq.phi.push(['Hành lý chiếm ghế xe (' + st.hl + ' ghế)', st.hl * C.hanh_ly]);
      var anN = C ? C.an_nl : '';
    }
    if (C && st.an && anN !== '') {
      var anT = C.an_te !== '' ? C.an_te : anN, ga = nl * anN + te * anT;
      if (ga) kq.phi.push(['Không dùng ' + (C.an_ten || 'bữa ăn') + ' (' + (nl + te) + ' khách)', -ga]);
    }
    if (C && C.seawalker) {
      (O.seawalker || []).forEach(function (s, k) {
        var q = st.sw[k] || 0;
        if (q) kq.phi.push([s.ten + ' (' + q + ' ' + (s.dv || 'khách') + ' × ' + tt(s.gia) + ')', q * s.gia]);
      });
    }
    kq.tong = Math.max(0, kq.tour + kq.phi.reduce(function (a, x) { return a + x[1]; }, 0));
    kq.ok = kq.tour > 0;
    return kq;
  };

  // Ô chọn điểm đón theo loại tour (Nhóm A miễn phí · Nhóm B phụ thu · Nhóm C tự túc / tour riêng theo loại xe)
  var veDon = function () {
    var sel = $('[data-don-chon]'), o = '';
    if (!C || (!rieng() && C.don_mien_phi)) { sel.hidden = true; st.don = -1; return; }
    var op = function (v, chu, tat) { return '<option value="' + v + '"' + (st.don === v ? ' selected' : '') + (tat ? ' disabled' : '') + '>' + esc(chu) + '</option>'; };
    if (rieng()) {
      var x = xe();
      o += '<optgroup label="Không phụ thu">' + op(-1, 'Khu vực trung tâm') + '</optgroup>';
      if (C.don_rieng.length && x) {
        o += '<optgroup label="Điểm đón / ghé thêm · theo xe ' + x.cho + ' chỗ">';
        C.don_rieng.forEach(function (d, k) {
          var m = d['x' + x.cho];
          o += op(k, d.ten + ' · ' + (m === '' || m < 0 ? 'liên hệ vận hành' : (m ? '+' + tt(m) : 'không phụ thu')), m === '' || m < 0);
        });
        o += '</optgroup>';
      }
      if (C.khong_xe && x && x.giam) o += '<optgroup label="Tự túc">' + op(-2, 'Không dùng xe đưa đón (−' + tt(x.giam) + ')') + '</optgroup>';
    } else {
      var a = op(-1, 'Khu vực trung tâm'), b = '';
      C.don.forEach(function (z, k) {
        if (z.muc < 0) return;
        var mien = !z.bac && !z.muc || (z.bac && !/[1-9]/.test(z.bac.replace(/\d+-\d+:/g, '')));
        if (mien) a += op(k, z.ten);
        else b += op(k, z.ten + ' · ' + (z.bac ? 'phụ thu theo khách' : '+' + tt(z.muc) + '/nhóm'));
      });
      o += '<optgroup label="Nhóm A · Miễn phí đưa đón">' + a + '</optgroup>';
      if (b) o += '<optgroup label="Nhóm B · Phụ thu đón ngoài khu vực">' + b + '</optgroup>';
      if (C.tu_tuc) o += '<optgroup label="Nhóm C · Tự túc">' + op(-2, 'Tự túc đến điểm tập trung (−' + tt(C.tu_tuc) + '/khách)') + '</optgroup>';
    }
    sel.innerHTML = o;
    sel.hidden = BD && !st.tay;
    sel.value = String(st.don);
    if (sel.value !== String(st.don)) { st.don = -1; sel.value = '-1'; }
  };
  $('[data-don-chon]').addEventListener('change', function () { st.don = Number(this.value); if (st.don === -2) st.hl = 0; ve(); });

  /* ---- Điểm đón trên bản đồ (OpenStreetMap · Leaflet): gõ địa chỉ / bấm / kéo ghim → tự nhận vùng → phụ thu theo bảng của tour.
     Máy chủ tự xác định lại vùng từ toạ độ khi tạo đơn. ---- */
  function trongVung(lat, lng, p) {
    var c = false;
    for (var i = 0, j = p.length - 1; i < p.length; j = i++) {
      if ((p[i][0] > lat) !== (p[j][0] > lat) && lng < (p[j][1] - p[i][1]) * (lat - p[i][0]) / (p[j][0] - p[i][0]) + p[i][1]) c = !c;
    }
    return c;
  }
  function khu(lat, lng) { for (var k = 0; k < VUNG.length; k++) if (trongVung(lat, lng, VUNG[k].poly)) return k; return -1; }
  function diemKhu(z) {
    if (z < 0 || !C) return -3;
    if (VUNG[z].mp) return -1;
    var ds = rieng() ? C.don_rieng : C.don;
    for (var k = 0; k < ds.length; k++) {
      var t = String(ds[k].ten).toLowerCase();
      if (VUNG[z].khop.some(function (w) { return t.indexOf(String(w).toLowerCase()) >= 0; })) return !rieng() && ds[k].muc < 0 ? -3 : k;
    }
    return -3;
  }
  var bdHop = $('[data-bd]'), map = null, ghim = {}, choMap = [];
  function boTra() {
    st.tlat = st.tlng = null;
    if (ghim.t && map) { map.removeLayer(ghim.t); ghim.t = null; }
    var c = $('[data-bd-tra-chk]'); if (c) c.checked = false;
    $('[data-bd-tra-o]').hidden = true;
  }
  if (bdHop) {
    var moMap = function (xong) {
      if (map) { if (xong) xong(); return; }
      if (xong) choMap.push(xong);
      if (moMap.dang) return;
      moMap.dang = true;
      var chay = function () {
        var el = bdHop.querySelector('[data-bd-map]');
        el.innerHTML = '';
        map = L.map(el, { scrollWheelZoom: false }).setView([10.22, 103.96], 11);
        L.tileLayer('https://{s}.tile.openstreetmap.fr/osmfr/{z}/{x}/{y}.png', { subdomains: 'abc', maxZoom: 19, attribution: '© OpenStreetMap contributors · OSM France' }).addTo(map);
        map.on('click', function (e) { datDiem('d', e.latlng.lat, e.latlng.lng); });
        choMap.splice(0).forEach(function (f) { f(); });
      };
      if (window.L) return chay();
      var css = document.createElement('link'); css.rel = 'stylesheet'; css.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css'; document.head.appendChild(css);
      var js = document.createElement('script'); js.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js'; js.onload = chay; document.head.appendChild(js);
    };
    var datDiem = function (p, lat, lng, gan) {
      if (!ghim[p]) {
        ghim[p] = L.marker([lat, lng], { draggable: true, icon: L.divIcon({ className: '', html: '<span class="rtt-pin' + (p === 't' ? ' rtt-pin-t' : '') + '">' + (p === 't' ? 'Trả' : 'Đón') + '</span>', iconSize: [46, 28], iconAnchor: [23, 28] }) }).addTo(map);
        ghim[p].on('dragend', function () { var q = ghim[p].getLatLng(); luuDiem(p, q.lat, q.lng); });
      } else ghim[p].setLatLng([lat, lng]);
      if (gan) map.setView([lat, lng], 15);
      luuDiem(p, lat, lng);
    };
    var luuDiem = function (p, lat, lng) {
      if (p === 't') { st.tlat = lat; st.tlng = lng; } else { st.lat = lat; st.lng = lng; }
      bao(''); ve();
    };
    // Gợi ý địa chỉ: Photon (dữ liệu OpenStreetMap), giới hạn trong khung đảo Phú Quốc
    var goiY = function (inp, ul, p) {
      var hen, lan = 0;
      inp.addEventListener('input', function () {
        clearTimeout(hen);
        var q = inp.value.trim();
        if (q.length < 3) { ul.hidden = true; return; }
        hen = setTimeout(function () {
          var so = ++lan;
          fetch('https://photon.komoot.io/api/?limit=6&lat=10.22&lon=103.96&bbox=103.82,9.85,104.12,10.47&q=' + encodeURIComponent(q))
            .then(function (r) { return r.json(); })
            .then(function (j) {
              if (so !== lan) return;
              var ds = (j.features || []).filter(function (f) { var c = f.geometry && f.geometry.coordinates; return c && c[1] > 9.85 && c[1] < 10.47 && c[0] > 103.82 && c[0] < 104.12; });
              ul.innerHTML = ds.map(function (f) {
                var a = f.properties || {}, chu = [a.name, [a.housenumber, a.street].filter(Boolean).join(' '), a.district || a.locality || a.city].filter(Boolean).join(', ');
                return '<li data-lat="' + f.geometry.coordinates[1] + '" data-lng="' + f.geometry.coordinates[0] + '" data-chu="' + esc(chu) + '">' + esc(chu) + '</li>';
              }).join('') || '<li class="rtt-goiy-0">Không thấy gợi ý – bấm lên bản đồ để đặt ghim, hoặc chọn «Không tìm thấy địa chỉ trên bản đồ».</li>';
              ul.hidden = false;
            })
            .catch(function () { ul.hidden = true; });
        }, 350);
      });
      ul.addEventListener('click', function (e) {
        var li = e.target.closest('li[data-lat]');
        if (!li) return;
        inp.value = li.dataset.chu;
        ul.hidden = true;
        moMap(function () { datDiem(p, Number(li.dataset.lat), Number(li.dataset.lng), true); });
      });
      inp.addEventListener('focus', function () { moMap(); });
      document.addEventListener('click', function (e) { if (!ul.contains(e.target) && e.target !== inp) ul.hidden = true; });
    };
    goiY(form.elements.address, $('[data-goiy]'), 'd');
    goiY(form.elements.address_tra, $('[data-goiy-tra]'), 't');
    $('[data-bd-tra-chk]').addEventListener('change', function () {
      if (this.checked) { $('[data-bd-tra-o]').hidden = false; form.elements.address_tra.focus(); } else { boTra(); ve(); }
    });
    // Không tìm thấy địa chỉ: chọn khu vực thủ công (hoặc tự túc), quay lại bản đồ khi cần
    $('[data-bd-tay]').addEventListener('click', function () {
      st.tay = !st.tay;
      bdHop.querySelector('[data-bd-map]').hidden = st.tay;
      bdHop.querySelector('.rtt-bd-ghi').hidden = st.tay;
      this.textContent = st.tay ? '← Chọn điểm đón trên bản đồ' : 'Không tìm thấy địa chỉ trên bản đồ';
      if (st.tay) { st.lat = st.lng = null; boTra(); if (ghim.d && map) { map.removeLayer(ghim.d); ghim.d = null; } st.don = -1; } else { st.don = -1; moMap(function () { map.invalidateSize(); }); }
      ve();
    });
    if ('IntersectionObserver' in window) {
      var io2 = new IntersectionObserver(function (es) { if (es.some(function (x) { return x.isIntersecting; })) { io2.disconnect(); moMap(); } }, { rootMargin: '200px' });
      io2.observe(bdHop);
    } else moMap();
  }

  var veDv = function () {
    var vip = rieng(), co = function (s, b) { var e = $(s); if (e) e.hidden = !b; };
    var anN = C ? (vip && C.an_rieng !== '' ? C.an_rieng : C.an_nl) : '';
    co('[data-an]', C && anN !== '' && anN > 0);
    if (C && anN !== '') $('[data-an-chu]').textContent = 'Không dùng ' + (C.an_ten || 'bữa ăn') + ' (−' + tt(anN) + '/khách có suất ăn)';
    co('[data-ve]', vip && C && C.ve_nl && C.ve_tu_chon);
    if (C && C.ve_nl) $('[data-ve-chu]').textContent = 'Thêm ' + C.ve_ten + ' (' + tt(C.ve_nl) + '/khách)';
    var coHdv = vip && C && (C.hdv.length || C.khong_hdv);
    co('[data-hdv]', coHdv);
    if (coHdv) {
      var h = '<option value="-1">Tiếng Việt (đã gồm)</option>';
      C.hdv.forEach(function (x, k) { h += '<option value="' + k + '">' + esc(x.ten) + ' (+' + tt(x.muc) + '/ngày)</option>'; });
      if (C.khong_hdv) h += '<option value="-2">Không dùng hướng dẫn viên (−' + tt(C.khong_hdv) + '/đoàn)</option>';
      $('[data-hdv-chon]').innerHTML = h;
      $('[data-hdv-chon]').value = String(st.hdv);
    } else st.hdv = -1;
    var sw = C && C.seawalker && (O.seawalker || []).length;
    co('[data-sw]', sw);
    $('[data-so-ghi]').textContent = sw ? 7 : 6;
    $('[data-so-tam]').textContent = sw ? 8 : 7;
    if (sw && !$('[data-sw-ds]').childElementCount) {
      // Danh sách theo nhóm (Lặn biển / Thể thao biển…), mỗi dòng: tên, mô tả, giá / khách hoặc / lượt
      var nhomTr = null;
      $('[data-sw-ds]').innerHTML = O.seawalker.map(function (s, k) {
        var dau = s.nhom && s.nhom !== nhomTr ? '<p class="rtt-sw-nhom">' + esc(s.nhom) + '</p>' : '';
        nhomTr = s.nhom;
        return dau + '<div class="rtt-sw-i" data-k="' + k + '"><div><p>' + esc(s.ten) + '</p>' + (s.mo_ta ? '<span class="rtt-sw-mt">' + esc(s.mo_ta) + '</span>' : '') + '<small><b>' + tt(s.gia) + '/' + esc(s.dv || 'khách') + '</b>' + (s.goc > s.gia ? ' <s>' + tt(s.goc) + '</s>' : '') + '</small></div>'
          + '<div class="rtt-cnt"><button type="button" data-b="-1" aria-label="Bớt">−</button><output>0</output><button type="button" data-b="1" aria-label="Thêm">+</button></div></div>';
      }).join('');
      Array.prototype.forEach.call($('[data-sw-ds]').querySelectorAll('.rtt-sw-i'), function (row) {
        var k = Number(row.dataset.k);
        Array.prototype.forEach.call(row.querySelectorAll('[data-b]'), function (b) {
          b.addEventListener('click', function () { st.sw[k] = Math.max(0, Math.min(50, (st.sw[k] || 0) + Number(b.dataset.b))); row.querySelector('output').textContent = st.sw[k]; ve(); });
        });
      });
    }
  };

  var ve = function () {
    var g = goi[st.i] || {}, vip = rieng();
    Array.prototype.forEach.call(form.querySelectorAll('.rtt-goi button'), function (b) {
      b.setAttribute('aria-pressed', Number(b.dataset.i) === st.i ? 'true' : 'false');
    });
    veDon();
    veDv();
    var r = tinh();
    $('[data-dat]').hidden = r.lh;
    $('[data-lh]').hidden = !r.lh;
    $('[data-lh-chu]').textContent = r.loi && r.lh ? r.loi : 'Gói này chưa có giá đặt online. Vui lòng liên hệ Rooty Trip để được báo giá.';
    var dg = r.don_nl;
    $('.rtt-lbl').textContent = vip && dg ? 'Đơn giá / khách · tour riêng' : 'Đơn giá / người lớn';
    $('[data-gia]').textContent = dg ? tt(dg) : 'Liên hệ';
    main.querySelector('[data-mgia]').textContent = dg ? tt(dg) : 'Liên hệ';
    // Giá gạch = giá niêm yết: giá bán + ưu đãi B2C (CMS); tour chưa có mức B2C thì dùng giá gốc của gói theme
    var gocGia = !vip && dg ? (C && C.b2c ? (b2cCon() ? dg + C.b2c : 0) : (g.goc > dg ? g.goc : 0)) : 0;
    var co = gocGia > dg, goc = $('[data-goc]'), tag = $('[data-giam-tag]');
    goc.hidden = !co; goc.textContent = co ? tt(gocGia) : '';
    tag.hidden = !co; tag.textContent = co ? 'Giảm ' + Math.round((gocGia - dg) / 1000) + 'k/khách' : '';
    var ng = $('[data-ngay-ghi]');
    ng.textContent = r.ghi || ''; ng.hidden = !r.ghi;
    $('[data-tt-ghi]').hidden = st.tt === 'VND';
    var gg = $('[data-goi-ghi]'), ma = vip ? (C && C.ma_rieng) : (C && C.ma_ghep), ud = '';
    if (vip && C && C.rieng_bat) ud = 'Giá theo số khách trong đoàn' + (C.rieng_giam_pt > 0 && C.rieng_giam === 'luon' ? ' · giảm ' + C.rieng_giam_pt + '%' : C.rieng_giam_pt > 0 && C.rieng_giam === 'tu10' ? ' · từ 10 vé giảm ' + C.rieng_giam_pt + '%' : '') + '.';
    else if (!vip && C && C.uu_dai && b2cCon()) ud = C.uu_dai + '.';
    var txt = ud ? '✓ ' + (ma ? ma + ': ' : '') + ud : (g.ghi ? '✓ ' + g.ghi : '');
    gg.textContent = txt; gg.hidden = !txt;
    if (!r.lh && !(r.don_te || vip)) st.te = 0;
    form.querySelector('[data-loai="te"]').hidden = !vip && !r.don_te && !r.lh;
    Array.prototype.forEach.call(form.querySelectorAll('.rtt-sl-i'), function (row) {
      var k = row.dataset.loai;
      row.querySelector('output').textContent = st[k];
      row.querySelector('[data-b="-1"]').disabled = st[k] <= (k === 'nl' ? 1 : 0);
    });
    // Nhãn điểm đón + hành lý
    var nhan = $('[data-don-nhan]'), dp = r.phi.filter(function (x) { return /^Phụ thu đón|^Tự túc|^Không dùng xe/.test(x[0]); })[0];
    nhan.hidden = !C;
    nhan.textContent = C && !vip && C.don_mien_phi ? 'Miễn phí đưa đón' : dp ? (dp[1] > 0 ? 'Phụ thu +' : 'Giảm ') + tt(Math.abs(dp[1])) : 'Không phụ thu (0đ)';
    nhan.classList.toggle('rtt-don-phu', !!(dp && dp[1] > 0));
    var dgh = $('[data-don-ghi]');
    dgh.textContent = r.loi && !r.lh ? r.loi : st.don === -2 ? (vip ? 'Đoàn tự đi đến điểm bắt đầu tour, không dùng xe đưa đón.' : 'Khách tự đến điểm tập trung của tour, không dùng xe đưa đón.') : '';
    if (!dgh.textContent && BD && !st.tay && st.lat !== null) {
      var kd = khu(st.lat, st.lng), kt = st.tlat !== null ? khu(st.tlat, st.tlng) : -2;
      dgh.textContent = 'Khu vực đón: ' + (kd >= 0 ? VUNG[kd].ten : 'ngoài các vùng đã có') + (kt > -2 ? ' · trả: ' + (kt >= 0 ? VUNG[kt].ten : 'ngoài các vùng đã có') : '');
    }
    dgh.classList.toggle('rtt-don-ghi-vung', !r.loi && BD && !st.tay && st.lat !== null);
    dgh.hidden = !dgh.textContent;
    $('[data-bd-vh]').hidden = !r.vh;
    if (r.vh) { nhan.textContent = 'Phụ thu: Vận hành xác nhận'; nhan.classList.add('rtt-don-phu'); }
    else if (BD && !st.tay && st.lat === null && C) { nhan.textContent = 'Chọn điểm đón trên bản đồ'; nhan.classList.remove('rtt-don-phu'); }
    var trO = $('[data-bd-tra]');
    if (trO) { trO.hidden = !rieng() || st.tay; if (trO.hidden && st.tlat !== null) boTra(); }
    var hlOn = C && !vip && C.hanh_ly && st.don !== -2;
    if (!hlOn) st.hl = 0;
    $('[data-hl]').hidden = !hlOn;
    if (hlOn) {
      $('[data-hl-gia]').textContent = tt(C.hanh_ly);
      $('[data-hl-cnt] output').textContent = st.hl;
      $('[data-hl-cnt] [data-b="-1"]').disabled = st.hl <= 0;
    }
    // Tạm tính
    var dong = '<p class="rtt-tam-goi"><span>' + esc((g.ten || '') + (ma ? ' (' + ma + ')' : '')) + '</span><span>' + (st.ngay ? vnDate(st.ngay) : 'Chưa chọn ngày') + '</span></p>'
      + r.dong.concat(r.phi).map(function (x, k) { return '<p' + (x[1] < 0 ? ' class="rtt-giam"' : '') + '><span>' + (k + 1) + '. ' + esc(x[0]) + '</span><strong>' + (x[1] < 0 ? '−' + tt(-x[1]) : tt(x[1])) + '</strong></p>'; }).join('')
      + (st.eb ? '<p><span>' + st.eb + ' em bé</span><strong>Miễn phí</strong></p>' : '');
    $('[data-dong]').innerHTML = dong;
    var tk = $('[data-tk]');
    tk.hidden = !r.tk; tk.textContent = r.tk ? 'Tiết kiệm ' + tt(r.tk) : '';
    $('[data-tong]').textContent = tt(r.tong);
    window.__rttKq = r;
    return r;
  };

  Array.prototype.forEach.call(form.querySelectorAll('.rtt-goi button'), function (b) {
    b.addEventListener('click', function () { st.i = Number(b.dataset.i); st.don = -1; st.hdv = -1; bao(''); ve(); });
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
  Array.prototype.forEach.call(form.querySelectorAll('[data-hl-cnt] [data-b]'), function (b) {
    b.addEventListener('click', function () { st.hl = Math.max(0, Math.min(20, st.hl + Number(b.dataset.b))); ve(); });
  });
  form.elements.khong_an.addEventListener('change', function () { st.an = this.checked; ve(); });
  form.elements.them_ve.addEventListener('change', function () { st.ve = this.checked; ve(); });
  $('[data-hdv-chon]').addEventListener('change', function () { st.hdv = Number(this.value); ve(); });
  var swMo = $('[data-sw-mo]');
  if (swMo) swMo.addEventListener('click', function () {
    var ds = $('[data-sw-ds]'); ds.hidden = !ds.hidden;
    swMo.textContent = ds.hidden ? 'Mở chọn' : 'Thu gọn';
    swMo.setAttribute('aria-expanded', ds.hidden ? 'false' : 'true');
  });
  Array.prototype.forEach.call(form.querySelectorAll('[data-tt]'), function (b) {
    b.addEventListener('click', function () {
      st.tt = b.dataset.tt;
      Array.prototype.forEach.call(form.querySelectorAll('[data-tt]'), function (x) { x.setAttribute('aria-pressed', x === b ? 'true' : 'false'); });
      $('[data-sw-ds]').innerHTML = '';
      ve();
    });
  });
  var bgHop = main.querySelector('.rtt-bg');
  if (bgHop) {
    $('[data-bg-mo]').addEventListener('click', function () { bgHop.hidden = false; });
    bgHop.querySelector('[data-bg-x]').addEventListener('click', function () { bgHop.hidden = true; });
    bgHop.addEventListener('click', function (e) { if (e.target === bgHop) bgHop.hidden = true; });
    // «Chọn đặt tour riêng →»: chọn gói tour riêng trong khung đặt rồi đóng bảng giá
    bgHop.querySelector('[data-bg-chon]').addEventListener('click', function () {
      var k = goi.findIndex(function (g) { return !laGhep(g.ten); });
      var b = k >= 0 ? form.querySelector('.rtt-goi button[data-i="' + k + '"]') : null;
      if (b) b.click();
      bgHop.hidden = true;
      form.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  }
  ngay.addEventListener('change', function () { st.ngay = ngay.value; bao(''); ve(); });
  ve();

  // «Thanh toán ngay» → cửa sổ xác nhận (như mẫu): tóm tắt + họ tên, SĐT, email
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    bao('');
    if (!st.ngay || (ngay.min && st.ngay < ngay.min)) { bao('Vui lòng chọn ngày khởi hành.'); ngay.focus(); return; }
    var r = ve();
    if (!r.ok || r.loi) { bao(r.loi || 'Gói này cần liên hệ Rooty Trip để báo giá.'); return; }
    var don = form.elements.address;
    if (!don.value.trim() && st.don !== -2) { bao('Vui lòng nhập điểm đón.'); don.focus(); return; }
    if (BD && !st.tay && st.lat === null) { bao('Vui lòng chọn điểm đón trên bản đồ: gõ địa chỉ rồi chọn gợi ý, hoặc bấm lên bản đồ (không tìm thấy thì bấm «Không tìm thấy địa chỉ trên bản đồ»).'); don.focus(); return; }
    pm.querySelector('[data-pm-tom]').innerHTML = $('[data-dong]').innerHTML + '<p class="rtt-pm-tong"><span>Tổng thanh toán</span><strong>' + tt(r.tong) + '</strong></p>'
      + (st.tt !== 'VND' ? '<p class="rtt-pm-don">Thanh toán bằng VNĐ: ' + tien(r.tong) + '</p>' : '')
      + '<p class="rtt-pm-don">Điểm đón: ' + esc(don.value.trim() || 'Tự túc') + '</p>';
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
    var r = ve();
    var cu = (form.elements.khach_cu.value || '').trim();
    var sel = $('[data-don-chon]');
    var khuVuc = sel.hidden ? '' : (sel.options[sel.selectedIndex] || {}).text || '';
    if (BD && !st.tay && st.lat !== null) {
      var tv = function (la, ln) { var k = khu(la, ln); return (k >= 0 ? VUNG[k].ten : 'ngoài các vùng – Vận hành xác nhận phụ thu') + ' (' + la.toFixed(5) + ', ' + ln.toFixed(5) + ')'; };
      khuVuc = tv(st.lat, st.lng) + (st.tlat !== null ? ' · Điểm trả: ' + (form.elements.address_tra.value.trim() || '') + ' – ' + tv(st.tlat, st.tlng) : '');
    }
    var note = [st.eb ? 'Em bé dưới 1m (miễn phí): ' + st.eb : '', khuVuc ? 'Khu vực đón: ' + khuVuc : '', cu ? 'Khách cũ (SĐT đã đi): ' + cu + ' – CSKH xác nhận giảm 10%' : '', form.elements.note.value.trim()].filter(Boolean).join(' · ');
    // Lựa chọn gửi kèm (cookie) để máy chủ tính lại phụ thu / giảm trừ — không gửi số tiền
    document.cookie = 'rtt_chon=' + encodeURIComponent(JSON.stringify({ pid: Number(form.dataset.pid), don: st.don, hl: st.hl, an: st.an, hdv: st.hdv, ve: st.ve, eb: st.eb, sw: st.sw, cu: cu, tra: st.tra, dlat: st.lat, dlng: st.lng, tlat: st.tlat, tlng: st.tlng })) + ';path=/;max-age=900;SameSite=Lax';
    var d = {
      typeCombo: goi[st.i].ten, dateStart: vnDate(st.ngay), qtyAdult: st.nl, qtyChild: rieng() ? st.te : st.te,
      priceAdult: rieng() ? Math.round(r.tour / Math.max(1, st.nl)) : r.don_nl, priceChild: rieng() ? 0 : r.don_te, total: r.tong,
      name: pmf.elements.name.value.trim(), phone: pmf.elements.phone.value.trim(), email: pmf.elements.email.value.trim(),
      address: form.elements.address.value.trim() || 'Tự túc', note: note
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
