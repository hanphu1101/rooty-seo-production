/* Rooty · Tour trong ngày giao diện mới (snippet riêng, chị Hân 19/12/2026) */
(function () {
  var main = document.querySelector('.rt-tour-v2');
  if (!main) return;
  var tien = function (n) { return Number(n).toLocaleString('vi-VN') + 'đ'; };
  var vnDate = function (iso) { return iso.split('-').reverse().join('/'); };
  // bản dịch (chị Hân 22/12/2026): chữ khách nhìn thấy dịch theo bảng window.RTT_T (trang tiếng Việt: bảng rỗng → giữ nguyên)
  var T = function (s) { var d = window.RTT_T || {}; return Object.prototype.hasOwnProperty.call(d, s) ? d[s] : s; };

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

  // Khung đặt tour cố định khi cuộn trang mà không cuộn trong khung: cao hơn màn hình thì dính theo đáy khung
  var book = main.querySelector('.rtt-book');
  if (book) {
    // chị Hân 22/12/2026: đầu khung ngang đầu phần Giới thiệu (dưới hàng tab), chỉ khi 2 cột
    var dauGt = main.querySelector('#sec-overview') || main.querySelector('.rtt-main .rtt-sec'), cot = main.querySelector('.rtt-main');
    var dinh = function () {
      var hai = cot && book.getBoundingClientRect().left >= cot.getBoundingClientRect().right;
      book.style.marginTop = hai && dauGt ? Math.max(0, Math.round(dauGt.getBoundingClientRect().top - cot.getBoundingClientRect().top)) + 'px' : '';
      book.style.top = Math.min(76, window.innerHeight - book.offsetHeight - 16) + 'px';
    };
    dinh();
    window.addEventListener('resize', dinh);
    if ('ResizeObserver' in window) new ResizeObserver(dinh).observe(book);
  }

  /* ---- Khung đặt tour (theo mẫu netlify) · giá theo «Bảng giá đặt tour» trong CMS — máy chủ tính lại khi tạo đơn ---- */
  var form = main.querySelector('.rtt-form');
  var goi = JSON.parse(form.dataset.goi || '[]');
  var BT = JSON.parse(form.dataset.cfg || 'null');
  var C = BT ? BT.cfg : null, O = BT ? BT.opt : { ty_gia: [], xe: [], seawalker: [] };
  var st = { i: Number(form.dataset.chon || 0), ngay: '', nl: 1, te: 0, eb: 0, hl: 0, don: -1, tra: -9, lat: null, lng: null, tlat: null, tlng: null, tutuc: false, an: false, ve: false, hdv: -1, sw: {}, tt: 'VND' };
  var VUNG = O.vung || [], BD = VUNG.length > 0; // vùng đón (vẽ trong quản trị)
  var $ = function (s) { return form.querySelector(s); };
  // Ưu đãi B2C + ưu đãi nhóm chỉ áp cho ngày đi đến hết mốc CMS (trống = luôn áp)
  var b2cCon = function () { return !(C && C.b2c_den) || !st.ngay || st.ngay <= C.b2c_den; };
  var ngay = $('[name="ngay"]'), msg = $('.rtt-msg');
  // Ngày đi sớm nhất còn nhận đặt online theo giờ Việt Nam (giờ chốt + số ngày trong CMS; trang có thể bị cache nên tính lại ở trình duyệt)
  var ngaySom = function () {
    var vn = new Date(Date.now() + 7 * 3600 * 1000), gio = O.chot_gio === undefined ? 15 : O.chot_gio, n = O.chot_ngay === undefined ? 1 : O.chot_ngay;
    var d = new Date(Date.UTC(vn.getUTCFullYear(), vn.getUTCMonth(), vn.getUTCDate() + n + (vn.getUTCHours() >= gio ? 1 : 0)));
    return d.toISOString().slice(0, 10);
  };
  if (BT) ngay.min = ngaySom();
  var KHOA = T('Ngày này không còn nhận đặt online. Vui lòng chọn ngày khác hoặc gọi hotline 088.606.8886.');
  // Ngày khoá của gói đang chọn (dòng «Khoá ngày» trong «Giá theo ngày đi», chị Hân 31/12/2026) — máy chủ cũng không tạo đơn
  var KHOA_NGAY = T('Ngày này không nhận đặt online, vui lòng chọn ngày khác hoặc gọi hotline 088.606.8886.');
  var khoaNgay = function () { return !!st.ngay && ((goi[st.i] || {}).khoa || []).some(function (l) { return st.ngay >= l.tu && st.ngay <= l.den; }); };
  var pm = main.querySelector('.rtt-pm'), pmf = pm.querySelector('form'), pmMsg = pm.querySelector('.rtt-msg'), pay = pm.querySelector('.rtt-pay');
  var bao = function (t, el) { el = el || msg; el.textContent = t; el.hidden = !t; };
  var laGhep = function (t) { return /gh[eé]p|join|shared|group/i.test(t || ''); };
  var laRieng = function (t) { return /riêng|rieng|private|vip|私人|包团|프라이빗|プライベート|貸切|индивидуал|частн/i.test(t || ''); };
  // tour chưa có «Bảng giá đặt tour»: gói có giá tính như tour ghép (giá gói × số khách); gói riêng / VIP / chưa giá → liên hệ (chị Hân 24/12/2026)
  var rieng = function () { var g = goi[st.i] || {}; if (!C) return !(g.nl > 0) || laRieng(g.ten); return 'ghep' in g ? !g.ghep : !laGhep(g.ten); }; // bản dịch: cờ ghép theo gói tiếng Việt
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
        // dòng trên được ưu tiên, ô trống = giữ giá gói (giống máy chủ / #87722)
        if (!out.ghi && st.ngay >= l.tu && st.ngay <= (l.den || '9999-12-31')) out = { nl: l.nl || g.nl, te: l.te || g.te, ghi: l.ghi || (T('Giá áp dụng từ ') + vnDate(l.tu)) };
      });
    }
    return out;
  };
  // Giá tour riêng theo ngày (tab Tour riêng): dòng trên cùng khớp ngày — cùng quy tắc với rooty_tnd_quy_tac() ở máy chủ
  var quyTac = function () {
    if (!C || !st.ngay) return null;
    return (C.gia_ngay || []).filter(function (r) { return r.kieu !== 'gia' && st.ngay >= r.tu && st.ngay <= r.den; })[0] || null;
  };
  var dieuChinh = function (gia, q, muc) {
    if (q.kieu === 'pt') return gia > 0 ? Math.max(0, Math.round(gia * (100 + q.nl) / 100 / 1000) * 1000) : 0;
    return Math.max(0, gia + (+muc || 0));
  };

  // Cùng công thức với rooty_tnd_tinh() ở máy chủ
  var tinh = function () {
    if (BD) {
      st.don = st.tutuc ? -2 : st.lat === null ? -1 : diemKhu(khu(st.lat, st.lng));
      st.tra = !st.tutuc && rieng() && st.tlat !== null ? diemKhu(khu(st.tlat, st.tlng)) : -9;
    }
    var g = goi[st.i] || {}, nl = st.nl, te = st.te, kq = { ok: false, loi: '', lh: false, vh: false, tour: 0, dong: [], phi: [], tk: 0, don_nl: 0, don_te: 0, ghi: '' };
    if (rieng()) {
      if (!C || !C.rieng_bat) { kq.lh = true; return kq; }
      var ve = nl + te / 2, bv = Math.max(Math.floor(ve), C.rieng_min), b = null;
      C.rieng_bac.forEach(function (x) { if (bv >= x.tu && (x.den === '' || x.den === 0 || bv <= x.den)) b = x; });
      if (!b || !b.nl) { kq.lh = true; kq.loi = T('Đoàn ') + bv + T(' khách cần điều hành báo giá. Vui lòng liên hệ Rooty Trip.'); return kq; }
      var gn = b.nl, gt = b.te !== '' ? b.te : Math.round(gn / 2), qv = quyTac();
      if (qv) { gn = dieuChinh(gn, qv, qv.nl); gt = dieuChinh(gt, qv, qv.te); kq.ghi = qv.ghi || (T('Giá theo ngày đi ') + vnDate(st.ngay)); }
      var tour = ve < C.rieng_min ? gn * C.rieng_min : nl * gn + te * gt;
      kq.don_nl = gn; kq.don_te = gt;
      kq.dong.push([ve < C.rieng_min ? T('Tour riêng · mức tối thiểu ') + C.rieng_min + T(' khách × ') + tt(gn) : nl + T(' người lớn × ') + tt(gn) + (te ? ' + ' + te + T(' trẻ em × ') + tt(gt) : ''), tour]);
      if (C.rieng_giam_pt > 0 && (C.rieng_giam === 'luon' || (C.rieng_giam === 'tu10' && ve >= 10))) {
        var gg = Math.round(tour * C.rieng_giam_pt / 100 / 1000) * 1000;
        tour -= gg; kq.tk += gg;
        kq.dong.push([T('Ưu đãi tour riêng −') + C.rieng_giam_pt + '%', -gg]);
      }
      if (C.ve_nl && (!C.ve_tu_chon || st.ve)) {
        var tv = nl * C.ve_nl + te * C.ve_te;
        tour += tv;
        kq.dong.push([T(C.ve_ten) + ' (' + nl + ' × ' + tt(C.ve_nl) + (te ? ' + ' + te + ' × ' + tt(C.ve_te) : '') + ')', tv]);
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
        if (C.khong_xe && x && x.giam) kq.phi.push([T('Không dùng xe đưa đón (xe ') + x.cho + T(' chỗ)'), -x.giam]);
      } else {
        var m1 = mv(st.don), m2 = mv(st.tra);
        if (m1 === null || m2 === null) kq.vh = true;
        var mm = Math.max(m1 || 0, m2 || 0);
        if (mm > 0) kq.phi.push([T('Phụ thu đón / trả ') + C.don_rieng[(m1 || 0) >= (m2 || 0) ? st.don : st.tra].ten + ' (xe ' + x.cho + T(' chỗ)'), mm]);
      }
      if (st.hdv >= 0 && C.hdv[st.hdv]) kq.phi.push([T('HDV ') + T(C.hdv[st.hdv].ten), C.hdv[st.hdv].muc]);
      else if (st.hdv === -2 && C.khong_hdv) kq.phi.push([T('Không dùng hướng dẫn viên'), -C.khong_hdv]);
      var anN = C.an_rieng !== '' ? C.an_rieng : C.an_nl;
    } else {
      var p = giaGhep();
      if (!p.nl) { kq.lh = true; return kq; }
      kq.don_nl = p.nl; kq.don_te = p.te; kq.ghi = p.ghi;
      var vq = nl + te / 2, nhom = g.giam && vq > 4 && b2cCon() ? Math.round((vq - 4) * g.giam) : 0;
      kq.tour = nl * p.nl + te * p.te - nhom;
      kq.dong.push([nl + T(' người lớn × ') + tt(p.nl), nl * p.nl]);
      if (te) kq.dong.push([te + T(' trẻ em × ') + tt(p.te), te * p.te]);
      if (nhom) kq.dong.push([T('Ưu đãi nhóm từ vé thứ 5'), -nhom]);
      kq.tk += nhom + (C && C.b2c ? (b2cCon() ? C.b2c * nl : 0) : (g.goc > p.nl ? (g.goc - p.nl) * nl : 0));
      var z = C && st.don >= 0 ? C.don[st.don] : null;
      if (C && !C.don_mien_phi && (st.don === -3 || (st.don >= 0 && (!z || z.muc < 0)))) {
        kq.vh = true;
      } else if (C && st.don >= 0 && !C.don_mien_phi) {
        if (z.bac) {
          var mk = theoBac(z.bac, nl + te);
          if (mk === null) { kq.loi = T('Nhóm đông, vui lòng liên hệ để báo phụ thu đón.'); return kq; }
          if (mk) kq.phi.push([T('Phụ thu đón ') + z.ten + ' (' + (nl + te) + T(' khách × ') + tt(mk) + ')', mk * (nl + te)]);
        } else if (z.muc > 0) kq.phi.push([T('Phụ thu đón ') + z.ten + T(' (theo nhóm)'), z.muc]);
      } else if (C && st.don === -2 && C.tu_tuc) {
        kq.phi.push([T('Tự túc đến điểm tập trung (') + (nl + te) + T(' khách)'), -C.tu_tuc * (nl + te)]);
      }
      if (C && st.hl && C.hanh_ly) kq.phi.push([T('Hành lý chiếm ghế xe (') + st.hl + T(' ghế)'), st.hl * C.hanh_ly]);
      var anN = C ? C.an_nl : '';
    }
    if (C && st.an && anN !== '') {
      var anT = C.an_te !== '' ? C.an_te : anN, ga = nl * anN + te * anT;
      if (ga) kq.phi.push([T('Không dùng ') + T(C.an_ten || 'bữa ăn') + ' (' + (nl + te) + T(' khách)'), -ga]);
    }
    if (C && C.seawalker) {
      (O.seawalker || []).forEach(function (s, k) {
        var q = st.sw[k] || 0;
        if (q) kq.phi.push([T(s.ten) + ' (' + q + ' ' + T(s.dv || 'khách') + ' × ' + tt(s.gia) + ')', q * s.gia]);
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
      o += T('<optgroup label="Không phụ thu">') + op(-1, T('Khu vực trung tâm')) + '</optgroup>';
      if (C.don_rieng.length && x) {
        o += T('<optgroup label="Điểm đón / ghé thêm · theo xe ') + x.cho + T(' chỗ">');
        C.don_rieng.forEach(function (d, k) {
          var m = d['x' + x.cho];
          o += op(k, d.ten + ' · ' + (m === '' || m < 0 ? T('liên hệ vận hành') : (m ? '+' + tt(m) : T('không phụ thu'))), m === '' || m < 0);
        });
        o += '</optgroup>';
      }
      if (C.khong_xe && x && x.giam) o += T('<optgroup label="Tự túc">') + op(-2, T('Không dùng xe đưa đón (−') + tt(x.giam) + ')') + '</optgroup>';
    } else {
      var a = op(-1, T('Khu vực trung tâm')), b = '';
      C.don.forEach(function (z, k) {
        if (z.muc < 0) return;
        var mien = !z.bac && !z.muc || (z.bac && !/[1-9]/.test(z.bac.replace(/\d+-\d+:/g, '')));
        if (mien) a += op(k, z.ten);
        else b += op(k, z.ten + ' · ' + (z.bac ? T('phụ thu theo khách') : '+' + tt(z.muc) + T('/nhóm')));
      });
      o += T('<optgroup label="Nhóm A · Miễn phí đưa đón">') + a + '</optgroup>';
      if (b) o += T('<optgroup label="Nhóm B · Phụ thu đón ngoài khu vực">') + b + '</optgroup>';
      if (C.tu_tuc) o += T('<optgroup label="Nhóm C · Tự túc">') + op(-2, T('Tự túc đến điểm tập trung (−') + tt(C.tu_tuc) + T('/khách)')) + '</optgroup>';
    }
    sel.innerHTML = o;
    sel.hidden = BD;
    sel.value = String(st.don);
    if (sel.value !== String(st.don)) { st.don = -1; sel.value = '-1'; }
  };
  $('[data-don-chon]').addEventListener('change', function () { st.don = Number(this.value); if (st.don === -2) st.hl = 0; ve(); });

  /* ---- Điểm đón theo địa chỉ (chị Hân 21/12/2026: bản đồ chỉ dùng trong quản trị để vẽ vùng, ngoài trang không hiện bản đồ).
     Khách gõ địa chỉ → chọn gợi ý (toạ độ OpenStreetMap) → tự nhận vùng → phụ thu theo bảng của tour. Máy chủ tự xác định lại vùng từ toạ độ. ---- */
  function trongVung(lat, lng, p) {
    var c = false;
    for (var i = 0, j = p.length - 1; i < p.length; j = i++) {
      if ((p[i][0] > lat) !== (p[j][0] > lat) && lng < (p[j][1] - p[i][1]) * (lat - p[i][0]) / (p[j][0] - p[i][0]) + p[i][1]) c = !c;
    }
    return c;
  }
  function khu(lat, lng) { for (var k = 0; k < VUNG.length; k++) if (trongVung(lat, lng, VUNG[k].poly)) return k; return -1; }
  // -1 = không phụ thu (ngoài mọi vùng / vùng không khớp dòng nào), k = dòng điểm đón có tiền, -3 = dòng «liên hệ»
  function diemKhu(z) {
    if (z < 0 || !C) return -1;
    if (VUNG[z].mp) return -1;
    var ds = rieng() ? C.don_rieng : C.don;
    for (var k = 0; k < ds.length; k++) {
      var t = String(ds[k].ten).toLowerCase();
      if (VUNG[z].khop.some(function (w) { return t.indexOf(String(w).toLowerCase()) >= 0; })) return !rieng() && ds[k].muc < 0 ? -3 : k;
    }
    return -1;
  }
  var bdHop = $('[data-bd]');
  function boTra() {
    st.tlat = st.tlng = null;
    var c = $('[data-bd-tra-chk]'); if (c) c.checked = false;
    var o = $('[data-bd-tra-o]'); if (o) o.hidden = true;
  }
  if (bdHop) {
    var datDiem = function (p, lat, lng) {
      if (p === 't') { st.tlat = lat; st.tlng = lng; } else { st.lat = lat; st.lng = lng; }
      bao(''); ve();
    };
    // Gợi ý địa chỉ: Photon (dữ liệu OpenStreetMap), giới hạn trong khung đảo Phú Quốc
    var tim = function (q, xong) {
      fetch('https://photon.komoot.io/api/?limit=6&lat=10.22&lon=103.96&bbox=103.82,9.85,104.12,10.47&q=' + encodeURIComponent(q))
        .then(function (r) { return r.json(); })
        .then(function (j) { xong((j.features || []).filter(function (f) { var c = f.geometry && f.geometry.coordinates; return c && c[1] > 9.85 && c[1] < 10.47 && c[0] > 103.82 && c[0] < 104.12; })); })
        .catch(function () { xong(null); });
    };
    var goiY = function (inp, ul, p) {
      var hen, lan = 0;
      inp.addEventListener('input', function () {
        clearTimeout(hen);
        // sửa chữ sau khi đã chọn gợi ý → bỏ toạ độ cũ, chọn lại
        if (p === 't' ? st.tlat !== null : st.lat !== null) datDiem(p, null, null);
        var q = inp.value.trim();
        if (q.length < 3) { ul.hidden = true; return; }
        hen = setTimeout(function () {
          var so = ++lan;
          tim(q, function (ds) {
              if (so !== lan) return;
              if (!ds || document.activeElement !== inp) { ul.hidden = true; return; }
              ul.innerHTML = ds.map(function (f) {
                var a = f.properties || {}, chu = [a.name, [a.housenumber, a.street].filter(Boolean).join(' '), a.district || a.locality || a.city].filter(Boolean).join(', ');
                return '<li data-lat="' + f.geometry.coordinates[1] + '" data-lng="' + f.geometry.coordinates[0] + '" data-chu="' + esc(chu) + '">' + esc(chu) + '</li>';
              }).join('') || T('<li class="rtt-goiy-0">Không thấy gợi ý – thử tên khác, hoặc bấm «Không tìm thấy địa chỉ trong gợi ý».</li>');
              ul.hidden = false;
          });
        }, 350);
      });
      ul.addEventListener('mousedown', function (e) { e.preventDefault(); }); // giữ con trỏ trong ô khi bấm gợi ý
      // Rời ô mà chưa chọn gợi ý: tự lấy kết quả đầu tiên của chữ đã gõ để vẫn tính được phụ thu
      inp.addEventListener('blur', function () {
        setTimeout(function () {
          var q = inp.value.trim();
          ul.hidden = true;
          if (q.length < 3 || (p === 't' ? st.tlat !== null : st.lat !== null)) return;
          tim(q, function (ds) {
            if (ds && ds[0] && (p === 't' ? st.tlat === null : st.lat === null) && inp.value.trim() === q) datDiem(p, ds[0].geometry.coordinates[1], ds[0].geometry.coordinates[0]);
          });
        }, 250);
      });
      ul.addEventListener('click', function (e) {
        var li = e.target.closest('li[data-lat]');
        if (!li) return;
        inp.value = li.dataset.chu;
        ul.hidden = true;
        datDiem(p, Number(li.dataset.lat), Number(li.dataset.lng));
      });
      document.addEventListener('click', function (e) { if (!ul.contains(e.target) && e.target !== inp) ul.hidden = true; });
    };
    goiY(form.elements.address, $('[data-goiy]'), 'd');
    goiY(form.elements.address_tra, $('[data-goiy-tra]'), 't');
    $('[data-bd-tra-chk]').addEventListener('change', function () {
      if (this.checked) { $('[data-bd-tra-o]').hidden = false; form.elements.address_tra.focus(); } else { boTra(); ve(); }
    });
    // Tự túc đến điểm tập trung / không dùng xe (mức giảm trong CMS)
    // Tự túc: không cần nhập khách sạn / địa chỉ đón → ẩn ô địa chỉ
    var hienTuTuc = function () {
      form.elements.address.closest('.rtt-o-dc').hidden = st.tutuc;
      form.elements.address.required = !st.tutuc;
      bdHop.querySelector('.rtt-bd-ghi').hidden = st.tutuc;
    };
    $('[data-tu-tuc-chk]').addEventListener('change', function () { st.tutuc = this.checked; if (st.tutuc) { st.hl = 0; boTra(); } hienTuTuc(); ve(); });
  }

  // Tạm tính: thông tin khách đã chọn (ngày, loại tour, số khách, điểm đón / trả, khách cũ, ghi chú) — chị Hân 22/12/2026
  var veChon = function () {
    var o = $('[data-chon-tom]');
    if (!o) return;
    var f = form.elements, kh = [st.nl + T(' người lớn')];
    if (st.te) kh.push(st.te + T(' trẻ em'));
    if (st.eb) kh.push(st.eb + T(' em bé'));
    var don = st.tutuc ? T('Tự túc đến điểm tập trung') : (f.address && f.address.value.trim()) || '',
      tra = !st.tutuc && f.address_tra && f.address_tra.value.trim(),
      cu = f.khach_cu && f.khach_cu.value.trim(), gh = f.note && f.note.value.trim(),
      d = [
        [T('Ngày đi'), st.ngay ? vnDate(st.ngay) : '', T('Chưa chọn ngày')],
        [T('Loại tour'), (goi[st.i] || {}).ten || ''],
        [T('Số khách'), kh.join(' · ')],
        [T('Điểm đón'), don, T('Chưa nhập điểm đón')],
        tra ? [T('Trả khách'), tra] : null,
        cu ? [T('Khách cũ'), T('Có (CSKH xác nhận giảm 10%)')] : null,
        gh ? [T('Ghi chú'), gh.length > 80 ? gh.slice(0, 80) + '…' : gh] : null
      ];
    o.innerHTML = d.filter(Boolean).map(function (x) {
      return '<p><span>' + esc(x[0]) + '</span><strong' + (x[1] ? '' : ' class="rtt-tam-thieu"') + '>' + esc(x[1] || x[2] || '') + '</strong></p>';
    }).join('');
  };
  form.addEventListener('input', function (e) { if (/^(address|address_tra|khach_cu|note)$/.test(e.target.name || '')) veChon(); });

  var veDv = function () {
    var vip = rieng(), co = function (s, b) { var e = $(s); if (e) e.hidden = !b; };
    var anN = C ? (vip && C.an_rieng !== '' ? C.an_rieng : C.an_nl) : '';
    co('[data-an]', C && anN !== '' && anN > 0);
    if (C && anN !== '') $('[data-an-chu]').textContent = T('Không dùng ') + T(C.an_ten || 'bữa ăn') + ' (−' + tt(anN) + T('/khách có suất ăn)');
    co('[data-ve]', vip && C && C.ve_nl && C.ve_tu_chon);
    if (C && C.ve_nl) $('[data-ve-chu]').textContent = T('Thêm ') + T(C.ve_ten) + ' (' + tt(C.ve_nl) + T('/khách)');
    var coHdv = vip && C && (C.hdv.length || C.khong_hdv);
    co('[data-hdv]', coHdv);
    if (coHdv) {
      var h = T('<option value="-1">Tiếng Việt (đã gồm)</option>');
      C.hdv.forEach(function (x, k) { h += '<option value="' + k + '">' + esc(T(x.ten)) + ' (+' + tt(x.muc) + T('/ngày)</option>'); });
      if (C.khong_hdv) h += T('<option value="-2">Không dùng hướng dẫn viên (−') + tt(C.khong_hdv) + T('/đoàn)</option>');
      $('[data-hdv-chon]').innerHTML = h;
      $('[data-hdv-chon]').value = String(st.hdv);
    } else st.hdv = -1;
    // bản dịch không có ô khách cũ: tour ghép không có tuỳ chọn nào thì ẩn luôn khung bước 5
    co('[data-dv]', !!form.querySelector('.rtt-cu') || ['[data-an]', '[data-ve]', '[data-hdv]'].some(function (s) { var e = $(s); return e && !e.hidden; }));
    var sw = C && C.seawalker && (O.seawalker || []).length;
    co('[data-sw]', sw);
    $('[data-so-ghi]').textContent = sw ? 7 : 6;
    $('[data-so-tam]').textContent = sw ? 8 : 7;
    if (sw && !$('[data-sw-ds]').childElementCount) {
      // Danh sách theo nhóm (Lặn biển / Thể thao biển…), mỗi dòng: tên, mô tả, giá / khách hoặc / lượt
      var nhomTr = null;
      $('[data-sw-ds]').innerHTML = O.seawalker.map(function (s, k) {
        var dau = s.nhom && s.nhom !== nhomTr ? '<p class="rtt-sw-nhom">' + esc(T(s.nhom)) + '</p>' : '';
        nhomTr = s.nhom;
        return dau + '<div class="rtt-sw-i" data-k="' + k + '"><div><p title="' + esc(T(s.ten)) + '">' + esc(T(s.ten)) + '</p><small><b>' + tt(s.gia) + '/' + esc(T(s.dv || 'khách')) + '</b>' + (s.goc > s.gia ? ' <s>' + tt(s.goc) + '</s>' : '') + (s.mo_ta ? '<span class="rtt-sw-mt"> · ' + esc(T(s.mo_ta)) + '</span>' : '') + '</small></div>'
          + T('<div class="rtt-cnt"><button type="button" data-b="-1" aria-label="Bớt">−</button><output>0</output><button type="button" data-b="1" aria-label="Thêm">+</button></div></div>');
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
    var NGUNG = form.dataset.ngung === '1'; // ô «Ngưng bán» của tour (chị Hân 24/12/2026)
    $('[data-lh-chu]').textContent = NGUNG ? T('Tour này hiện ngưng bán. Vui lòng chọn tour khác hoặc liên hệ Rooty Trip để được tư vấn.') : r.loi && r.lh ? r.loi : T('Gói này chưa có giá đặt online. Vui lòng liên hệ Rooty Trip để được báo giá.');
    var dg = r.don_nl;
    // tour riêng: bỏ nhãn, giá ghi liền «…đ/khách» (chị Hân 22/12/2026)
    $('.rtt-lbl-hang').hidden = !!(vip && dg);
    $('[data-gia]').textContent = dg ? tt(dg) + (vip ? T('/khách') : '') : T(NGUNG ? 'Ngưng bán' : 'Liên hệ');
    main.querySelector('[data-mgia]').textContent = dg ? tt(dg) : T(NGUNG ? 'Ngưng bán' : 'Liên hệ');
    // Giá gạch = giá niêm yết: giá bán + ưu đãi B2C (CMS); tour chưa có mức B2C thì dùng giá gốc của gói theme
    var gocGia = !vip && dg ? (C && C.b2c ? (b2cCon() ? dg + C.b2c : 0) : (g.goc > dg ? g.goc : 0)) : 0;
    var co = gocGia > dg, goc = $('[data-goc]');
    goc.hidden = !co; goc.textContent = co ? tt(gocGia) : '';
    var ng = $('[data-ngay-ghi]');
    ng.textContent = T(r.ghi || ''); ng.hidden = !r.ghi;
    var gg = $('[data-goi-ghi]'), ud = '';
    if (vip && C && C.rieng_bat) ud = T('Giá theo số khách trong đoàn') + (C.rieng_giam_pt > 0 && C.rieng_giam === 'luon' ? T(' · giảm ') + C.rieng_giam_pt + '%' : C.rieng_giam_pt > 0 && C.rieng_giam === 'tu10' ? T(' · từ 10 vé giảm ') + C.rieng_giam_pt + '%' : '') + '.';
    else if (!vip && C && C.uu_dai && b2cCon()) ud = T(C.uu_dai) + '.';
    var txt = ud ? '✓ ' + ud : (g.ghi ? '✓ ' + T(g.ghi) : '');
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
    nhan.textContent = C && !vip && C.don_mien_phi ? T('Miễn phí đưa đón') : dp ? (dp[1] > 0 ? T('Phụ thu +') : T('Giảm ')) + tt(Math.abs(dp[1])) : T('Không phụ thu (0đ)');
    nhan.classList.toggle('rtt-don-phu', !!(dp && dp[1] > 0));
    var dgh = $('[data-don-ghi]');
    dgh.textContent = r.loi && !r.lh ? r.loi : st.don === -2 ? (vip ? T('Đoàn tự đi đến điểm bắt đầu tour, không dùng xe đưa đón.') : T('Khách tự đến điểm tập trung của tour, không dùng xe đưa đón.')) : '';
    if (!dgh.textContent && BD && !st.tutuc && st.lat !== null) {
      var kd = khu(st.lat, st.lng), kt = st.tlat !== null ? khu(st.tlat, st.tlng) : -2;
      dgh.textContent = T('Khu vực đón: ') + (kd >= 0 ? VUNG[kd].ten : T('ngoài các vùng đã có')) + (kt > -2 ? T(' · trả: ') + (kt >= 0 ? VUNG[kt].ten : T('ngoài các vùng đã có')) : '')
        + ' · ' + (r.vh ? T('phụ thu: Vận hành xác nhận qua Zalo') : dp && dp[1] > 0 ? T('phụ thu +') + tt(dp[1]) : T('không phụ thu (0đ)'));
    }
    dgh.classList.toggle('rtt-don-ghi-vung', !r.loi && BD && !st.tutuc && st.lat !== null);
    dgh.hidden = !dgh.textContent;
    $('[data-bd-vh]').hidden = !r.vh;
    if (r.vh) { nhan.textContent = T('Phụ thu: Vận hành xác nhận'); nhan.classList.add('rtt-don-phu'); }
    else if (BD && !st.tutuc && st.lat === null && C && !form.elements.address.value.trim()) { nhan.textContent = T('Nhập địa chỉ đón'); nhan.classList.remove('rtt-don-phu'); }
    var tuO = $('[data-tu-tuc]'), xx = xe(), tuTien = C ? (vip ? (C.khong_xe && xx && xx.giam ? xx.giam : 0) : (!C.don_mien_phi && C.tu_tuc ? C.tu_tuc : 0)) : 0;
    if (tuO) {
      tuO.hidden = !tuTien;
      if (tuTien) $('[data-tu-tuc-chu]').textContent = vip ? T('Đoàn tự đi, không dùng xe đưa đón (−') + tt(tuTien) + ')' : T('Tự túc đến điểm tập trung (−') + tt(tuTien) + T('/khách)');
      else if (st.tutuc) { st.tutuc = false; $('[data-tu-tuc-chk]').checked = false; hienTuTuc(); }
    }
    var trO = $('[data-bd-tra]');
    if (trO) { trO.hidden = !rieng() || st.tutuc; if (trO.hidden && st.tlat !== null) boTra(); }
    var hlOn = C && !vip && C.hanh_ly && st.don !== -2;
    if (!hlOn) st.hl = 0;
    $('[data-hl]').hidden = !hlOn;
    if (hlOn) {
      $('[data-hl-gia]').textContent = tt(C.hanh_ly);
      $('[data-hl-cnt] output').textContent = st.hl;
      $('[data-hl-cnt] [data-b="-1"]').disabled = st.hl <= 0;
    }
    // Tạm tính
    veChon();
    var dong = r.dong.concat(r.phi).map(function (x, k) { return '<p' + (x[1] < 0 ? ' class="rtt-giam"' : '') + '><span>' + (k + 1) + '. ' + esc(x[0]) + '</span><strong>' + (x[1] < 0 ? '−' + tt(-x[1]) : tt(x[1])) + '</strong></p>'; }).join('')
      + (st.eb ? '<p><span>' + st.eb + T(' em bé</span><strong>Miễn phí</strong></p>') : '');
    $('[data-dong]').innerHTML = dong;
    var tk = $('[data-tk]');
    tk.hidden = !r.tk; tk.textContent = r.tk ? T('Tiết kiệm ') + tt(r.tk) : '';
    $('[data-tong]').textContent = tt(r.tong);
    window.__rttKq = r;
    return r;
  };

  Array.prototype.forEach.call(form.querySelectorAll('.rtt-goi button'), function (b) {
    b.addEventListener('click', function () { st.i = Number(b.dataset.i); st.don = -1; st.hdv = -1; bao(khoaNgay() ? KHOA_NGAY : ''); ve(); });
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
    swMo.textContent = ds.hidden ? T('Mở chọn') : T('Thu gọn');
    swMo.setAttribute('aria-expanded', ds.hidden ? 'false' : 'true');
  });
  var bgHop = main.querySelector('.rtt-bg');
  if (bgHop) {
    $('[data-bg-mo]').addEventListener('click', function () { bgHop.hidden = false; });
    bgHop.querySelector('[data-bg-x]').addEventListener('click', function () { bgHop.hidden = true; });
    bgHop.addEventListener('click', function (e) { if (e.target === bgHop) bgHop.hidden = true; });
  }
  // «+ Thêm tuỳ chọn»: dòng tóm tắt những gì khách đã chọn bên trong (mục đóng sẵn)
  var tc = form.querySelector('[data-tc]');
  if (tc) {
    var tcTom = function () {
      var c = [];
      Array.prototype.forEach.call(tc.querySelectorAll('input[type=checkbox]'), function (k) { if (k.checked && !k.closest('[hidden]')) c.push((k.closest('label') || {}).textContent.trim().split(/[(:]/)[0].trim()); });
      var cu = tc.querySelector('[name="khach_cu"]');
      if (cu && cu.value.trim()) c.push(T('khách cũ'));
      var sl = 0;
      Array.prototype.forEach.call(tc.querySelectorAll('[data-sw-ds] output'), function (o) { sl += Number(o.textContent) || 0; });
      if (sl) c.push(sl + T(' trải nghiệm'));
      var gh = tc.querySelector('#rtt-ghi');
      if (gh && gh.value.trim()) c.push(T('có ghi chú'));
      tc.querySelector('[data-tc-tom]').textContent = c.length ? T('Đã chọn: ') + c.join(' · ') : T('Dịch vụ, khách cũ, lặn biển, ghi chú');
    };
    tc.addEventListener('input', tcTom);
    tc.addEventListener('change', tcTom);
    tc.addEventListener('click', function () { setTimeout(tcTom, 50); });
  }
  ngay.addEventListener('change', function () {
    if (BT) ngay.min = ngaySom();
    if (ngay.value && ngay.value < ngay.min) { st.ngay = ''; ngay.value = ''; bao(KHOA); ve(); return; }
    st.ngay = ngay.value; bao(khoaNgay() ? KHOA_NGAY : ''); ve();
  });
  ve();

  // «Thanh toán ngay» → cửa sổ xác nhận (như mẫu): tóm tắt + họ tên, SĐT, email
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    bao('');
    if (BT) ngay.min = ngaySom();
    if (st.ngay && st.ngay < ngay.min) { bao(KHOA); ngay.focus(); return; }
    if (khoaNgay()) { bao(KHOA_NGAY); ngay.focus(); return; }
    if (!st.ngay) { bao(T('Vui lòng chọn ngày khởi hành.')); ngay.focus(); return; }
    var r = ve();
    if (!r.ok || r.loi) { bao(r.loi || T('Gói này cần liên hệ Rooty Trip để báo giá.')); return; }
    var don = form.elements.address;
    if (!don.value.trim() && st.don !== -2) { bao(T('Vui lòng nhập điểm đón.')); don.focus(); return; }
    var chon = $('[data-chon-tom]'), gt = [].map.call(chon.querySelectorAll('strong'), function (x) { return x.textContent.trim(); }).slice(0, 3);
    pm.querySelector('[data-pm-tom]').innerHTML = '<button type="button" class="rtt-pm-gon"><span>' + esc(gt.join(' · ')) + '</span><em>' + T('Xem chi tiết ▾') + '</em></button>'
      + '<div class="rtt-tam-chon">' + chon.innerHTML + '</div>' + $('[data-dong]').innerHTML
      + '<p class="rtt-pm-phi" hidden><span>' + T('Phí thanh toán OnePay (3%)') + '</span><strong></strong></p>'
      + T('<p class="rtt-pm-tong"><span>Tổng thanh toán</span><strong>') + tt(r.tong) + '</strong></p>'
      + (st.tt !== 'VND' ? T('<p class="rtt-pm-don">Thanh toán bằng VNĐ: ') + '<span data-pm-vnd>' + tien(r.tong) + '</span></p>' : '')
      // điểm đón đã có trong tóm tắt phía trên → không ghi lại lần nữa
      + (/Điểm đón|Pick-?up|Место|接送|픽업|送迎/i.test(chon.textContent) ? '' : T('<p class="rtt-pm-don">Điểm đón: ') + esc(st.don === -2 ? T('Tự túc đến điểm tập trung') : don.value.trim() || T('Tự túc')) + '</p>');
    pm.dataset.tong = r.tong;
    pmTong();
    bao('', pmMsg);
    pay.disabled = false;
    pm.hidden = false;
    pmf.elements.name.focus();
  });
  pm.querySelector('.rtt-pm-x').addEventListener('click', function () { pm.hidden = true; });
  /* Popup xác nhận (chị Hân duyệt 30/12/2026): chọn cách thanh toán như trang Routine — OnePay cộng 3% phí vào tóm tắt + thanh đáy;
   * điện thoại: tóm tắt thu gọn 1 dòng (Xem chi tiết), tổng tiền + nút ghim đáy; popup mở thì ẩn chat / nút nổi. */
  /* Trang ngôn ngữ khác (chị Hân duyệt 30/12/2026): ô «Phone / WhatsApp» + bảng chọn mã quốc gia tự vẽ (cờ flag-icons cdnjs, ô tìm,
   * tên nước theo ngôn ngữ trang; mặc định theo ngôn ngữ trang / máy khách). Số gửi đi «+<mã> <số>» (bỏ số 0 đầu); khách gõ «+…» thì giữ nguyên.
   * Trang tiếng Việt giữ «Số điện thoại / Zalo», không có bảng chọn. */
  var soDienThoai = function () { return pmf.elements.phone.value.trim(); };
  if (!/^vi/i.test(document.documentElement.lang || 'vi')) (function () {
    var QG = [
      ['VN', 'Vietnam', '84'], ['KR', 'South Korea', '82'], ['CN', 'China', '86'], ['RU', 'Russia', '7'], ['JP', 'Japan', '81'], ['US', 'United States', '1'],
      ['AU', 'Australia', '61'], ['BY', 'Belarus', '375'], ['CA', 'Canada', '1'], ['CZ', 'Czechia', '420'], ['FR', 'France', '33'], ['DE', 'Germany', '49'],
      ['HK', 'Hong Kong', '852'], ['IN', 'India', '91'], ['ID', 'Indonesia', '62'], ['IL', 'Israel', '972'], ['IT', 'Italy', '39'], ['KZ', 'Kazakhstan', '7'],
      ['MY', 'Malaysia', '60'], ['NL', 'Netherlands', '31'], ['NZ', 'New Zealand', '64'], ['PH', 'Philippines', '63'], ['PL', 'Poland', '48'], ['SG', 'Singapore', '65'],
      ['ES', 'Spain', '34'], ['SE', 'Sweden', '46'], ['CH', 'Switzerland', '41'], ['TW', 'Taiwan', '886'], ['TH', 'Thailand', '66'], ['UA', 'Ukraine', '380'],
      ['AE', 'United Arab Emirates', '971'], ['GB', 'United Kingdom', '44']
    ];
    var lang = (document.documentElement.lang || 'en').slice(0, 2).toLowerCase();
    var CHU = {
      en: ['Search country or code', 'Popular', 'All countries', 'No match'], ru: ['Поиск страны или кода', 'Популярные', 'Все страны', 'Не найдено'],
      zh: ['搜索国家或区号', '常用', '全部国家', '无结果'], ko: ['국가 또는 번호 검색', '자주 찾는 국가', '전체 국가', '결과 없음'], ja: ['国名・番号で検索', 'よく使う国', 'すべての国', '該当なし']
    }[lang] || ['Search country or code', 'Popular', 'All countries', 'No match'];
    var ten;
    try { var dn = new Intl.DisplayNames([lang], { type: 'region' }); ten = function (q) { return dn.of(q[0]) || q[1]; }; } catch (e) { ten = function (q) { return q[1]; }; }
    var macDinh = { ru: 'RU', zh: 'CN', ko: 'KR', ja: 'JP' }[lang];
    if (!macDinh) { var r = ((navigator.language || '').split('-')[1] || '').toUpperCase(); macDinh = QG.some(function (q) { return q[0] === r; }) ? r : 'VN'; }

    if (!document.querySelector('link[href*="flag-icons"]')) {
      var l = document.createElement('link'); l.rel = 'stylesheet'; l.href = 'https://cdnjs.cloudflare.com/ajax/libs/flag-icons/7.2.3/css/flag-icons.min.css'; document.head.appendChild(l);
    }
    var tel = pmf.elements.phone, lb = tel.closest('label');
    lb.classList.add('rtt-sdt-o');
    var chon = QG.filter(function (q) { return q[0] === macDinh; })[0];
    var co = function (q) { return '<span class="fi fi-' + q[0].toLowerCase() + '"></span>'; };

    var hop = document.createElement('div');
    hop.className = 'rtt-sdt';
    hop.innerHTML = '<button type="button" class="rtt-qg-nut" aria-haspopup="listbox" aria-expanded="false"></button>'
      + '<div class="rtt-qg-ds" hidden><input type="search" class="rtt-qg-tim" placeholder="' + CHU[0] + '" autocomplete="off"><ul role="listbox"></ul></div>';
    tel.parentNode.insertBefore(hop, tel);
    hop.appendChild(tel);
    tel.placeholder = '912 345 678';
    var nut = hop.querySelector('.rtt-qg-nut'), ds = hop.querySelector('.rtt-qg-ds'), tim = hop.querySelector('.rtt-qg-tim'), ul = hop.querySelector('ul');
    var veNut = function () { nut.innerHTML = co(chon) + '<b>+' + chon[2] + '</b><i></i>'; nut.setAttribute('aria-label', ten(chon) + ' +' + chon[2]); };
    var dong = function (q) {
      return '<li role="option" data-qg="' + q[0] + '"' + (q === chon ? ' aria-selected="true"' : '') + '>' + co(q) + '<span>' + ten(q) + '</span><em>+' + q[2] + '</em></li>';
    };
    var veDs = function () {
      var k = tim.value.trim().toLowerCase().replace(/^\+/, '');
      var hop1 = function (q) { return !k || ten(q).toLowerCase().indexOf(k) >= 0 || q[1].toLowerCase().indexOf(k) >= 0 || q[2].indexOf(k) === 0; };
      var kq = QG.filter(hop1);
      if (!k) ul.innerHTML = '<li class="nhom">' + CHU[1] + '</li>' + QG.slice(0, 6).map(dong).join('') + '<li class="nhom">' + CHU[2] + '</li>'
        + QG.slice(6).sort(function (a, b) { return ten(a).localeCompare(ten(b), lang); }).map(dong).join('');
      else ul.innerHTML = kq.length ? kq.map(dong).join('') : '<li class="trong">' + CHU[3] + '</li>';
    };
    // điện thoại: không tự focus ô tìm để bàn phím không che danh sách
    var mo = function (on) {
      ds.hidden = !on; nut.setAttribute('aria-expanded', on ? 'true' : 'false');
      if (on) { tim.value = ''; veDs(); if (!matchMedia('(pointer: coarse)').matches) tim.focus(); var s = ul.querySelector('[aria-selected]'); if (s) s.scrollIntoView({ block: 'nearest' }); }
    };
    nut.addEventListener('click', function () { mo(ds.hidden); });
    tim.addEventListener('input', veDs);
    tim.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') { mo(false); nut.focus(); }
      if (e.key === 'Enter') { e.preventDefault(); var a = ul.querySelector('li[data-qg]'); if (a) a.click(); }
    });
    ul.addEventListener('click', function (e) {
      var li = e.target.closest('li[data-qg]');
      if (!li) return;
      chon = QG.filter(function (q) { return q[0] === li.dataset.qg; })[0];
      veNut(); mo(false); tel.focus();
    });
    document.addEventListener('click', function (e) { if (!hop.contains(e.target)) mo(false); });
    veNut();
    soDienThoai = function () { var v = tel.value.trim(); return /^\+/.test(v) ? v : '+' + chon[2] + ' ' + v.replace(/^0+/, ''); };
  })();
  var pmChot = pm.querySelector('[data-pm-chot]'), payChu = pay.textContent;
  var pmTong = function () {
    var box = pm.querySelector('[data-pm-tom]'), goc = Number(pm.dataset.tong || 0), op = (pmf.elements.cach_tt || {}).value === 'onepay';
    var phi = op ? Math.round(goc * 0.03) : 0, p = box.querySelector('.rtt-pm-phi'), s = box.querySelector('.rtt-pm-tong strong'), v = box.querySelector('[data-pm-vnd]');
    if (p) { p.hidden = !op; p.querySelector('strong').textContent = '+' + tt(phi); }
    if (s) s.textContent = tt(goc + phi);
    if (v) v.textContent = tien(goc + phi);
    pmChot.textContent = tt(goc + phi);
  };
  [].forEach.call(pmf.elements.cach_tt, function (o) { o.addEventListener('change', function () { bao('', pmMsg); pmTong(); }); });
  pm.querySelector('[data-pm-tom]').addEventListener('click', function (e) {
    var g = e.target.closest('.rtt-pm-gon');
    if (!g) return;
    var mo = this.classList.toggle('mo');
    g.querySelector('em').textContent = mo ? T('Thu gọn ▴') : T('Xem chi tiết ▾');
  });
  if ('MutationObserver' in window) new MutationObserver(function () {
    document.documentElement.classList.toggle('rtt-pm-mo', !pm.hidden);
    if (!pm.hidden) pm.querySelector('[data-pm-tom]').classList.remove('mo');
  }).observe(pm, { attributes: true, attributeFilter: ['hidden'] });
  pm.addEventListener('click', function (e) { if (e.target === pm) pm.hidden = true; });

  /* ---- Xác nhận: nối vào luồng đặt tour của theme (default.js · .m-contact-product) ---- */
  pmf.addEventListener('submit', function (e) {
    e.preventDefault();
    var bad = Array.prototype.filter.call(pmf.querySelectorAll('[required]'), function (i) { return !i.checkValidity(); })[0];
    if (bad) { bao(T('Vui lòng điền đủ và đúng các ô có dấu *.'), pmMsg); bad.focus(); return; }
    var r = ve();
    var cu = ((form.elements.khach_cu || {}).value || '').trim(); // bản dịch không có ô khách cũ
    var sel = $('[data-don-chon]');
    var khuVuc = sel.hidden ? '' : (sel.options[sel.selectedIndex] || {}).text || '';
    if (BD && !st.tutuc && st.lat !== null) {
      var tv = function (la, ln) { var k = khu(la, ln); return (k >= 0 ? VUNG[k].ten : 'ngoài các vùng – Vận hành xác nhận phụ thu') + ' (' + la.toFixed(5) + ', ' + ln.toFixed(5) + ')'; };
      khuVuc = tv(st.lat, st.lng) + (st.tlat !== null ? ' · Điểm trả: ' + (form.elements.address_tra.value.trim() || '') + ' – ' + tv(st.tlat, st.tlng) : '');
    }
    var note = [st.eb ? 'Em bé dưới 1m (miễn phí): ' + st.eb : '', khuVuc ? 'Khu vực đón: ' + khuVuc : '', cu ? 'Khách cũ (SĐT đã đi): ' + cu + ' – CSKH xác nhận giảm 10%' : '', form.elements.note.value.trim()].filter(Boolean).join(' · ');
    // Lựa chọn gửi kèm (cookie) để máy chủ tính lại phụ thu / giảm trừ — không gửi số tiền
    document.cookie = 'rtt_chon=' + encodeURIComponent(JSON.stringify({ pid: Number(form.dataset.pid), don: st.don, hl: st.hl, an: st.an, hdv: st.hdv, ve: st.ve, eb: st.eb, sw: st.sw, cu: cu, tra: st.tra, dlat: st.lat, dlng: st.lng, tlat: st.tlat, tlng: st.tlng })) + ';path=/;max-age=900;SameSite=Lax';
    var d = {
      typeCombo: goi[st.i].ten, dateStart: vnDate(st.ngay), qtyAdult: st.nl, qtyChild: rieng() ? st.te : st.te,
      priceAdult: rieng() ? Math.round(r.tour / Math.max(1, st.nl)) : r.don_nl, priceChild: rieng() ? 0 : r.don_te, total: r.tong,
      name: pmf.elements.name.value.trim(), phone: soDienThoai(), email: pmf.elements.email.value.trim(),
      address: st.don === -2 ? 'Tự túc đến điểm tập trung' : form.elements.address.value.trim() || 'Tự túc', note: note
    };
    var bridge = document.querySelector('.rt-theme-bridge .m-contact-product');
    var popup = document.querySelector('.m-buy-product-popup');
    var cf = popup && popup.querySelector('form.wpcf7-form');
    var human = pm.querySelector('.rtt-human'), lan = 0;
    // Gửi lỗi: giữ popup, báo lỗi kèm hotline — không mở khung cũ của theme (chị Hân 30/12/2026)
    var mo_khung = function () { pay.disabled = false; pay.classList.remove('dang'); pay.textContent = payChu; popup.classList.remove('open'); human.hidden = true; bao(T('Chưa chuyển được sang trang thanh toán. Vui lòng bấm lại «Xác nhận & thanh toán» hoặc gọi / Zalo 088.606.8886 để Rooty Trip giữ chỗ.'), pmMsg); };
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
      bao(T('Vui lòng bấm xác minh bên dưới, hệ thống sẽ tự chuyển sang thanh toán.'), pmMsg);
      human.hidden = false;
      human.innerHTML = '';
      ts.render(human, { sitekey: w.getAttribute('data-sitekey'), action: w.getAttribute('data-action') || 'contact-form-7',
        language: w.getAttribute('data-language') || 'auto',
        callback: function (tok) { o.value = tok; human.hidden = true; bao(T('Đang chuyển sang trang thanh toán…'), pmMsg); gui(); } });
    };
    // WP Rocket tải jQuery / script theme trễ → chờ tới khi nút của theme đã gắn sự kiện
    var go = function () {
      var jq = window.jQuery;
      var san = jq && jq._data && (jq._data(bridge, 'events') || {}).click;
      if (!san) {
        if (++lan < 40) setTimeout(go, 250); else bao(T('Trang chưa tải xong, vui lòng thử lại sau vài giây.'), pmMsg);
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
      pay.classList.add('dang');
      pay.textContent = matchMedia('(max-width: 819px)').matches ? T('Đang chuyển…') : T('Đang chuyển sang trang thanh toán…');
      // Cách thanh toán khách chọn → trang thanh toán của đơn tự chọn đúng cách và chuyển tiếp (WPCode #89528), giữ 10 phút
      document.cookie = 'rtt_tt=' + pmf.elements.cach_tt.value + ';path=/;max-age=600;SameSite=Lax'; // cookie: dùng được cả khi theme mở trang thanh toán ở thẻ khác
      bao(T('Đang chuyển sang trang thanh toán…'), pmMsg);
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
    if (!bridge || !popup) { bao(T('Chưa mở được khung đặt tour, vui lòng gọi 088.606.8886.'), pmMsg); return; }
    go();
  });

  /* ---- Điện thoại: khung đặt tour trượt từ dưới lên (kiểu Klook, chị Hân 22/12/2026) ----
   * Thanh dưới «Đặt tour» mở khung; khi khung mở, thanh hiện tổng tiền + nút «Thanh toán» (gửi đúng form đặt tour → cửa sổ xác nhận như trên máy tính). */
  var mbar = main.querySelector('.rtt-mbar'), mq = window.matchMedia('(max-width: 767px)');
  if (book && mbar) {
    var mNut = mbar.querySelector('a'), mNhan = mbar.querySelector('small'), mGia = mbar.querySelector('[data-mgia]');
    // Tư vấn đứng sau Thanh toán ở thanh dưới (chỉ hiện khi khung mở)
    var mCum = document.createElement('div');
    mCum.className = 'rtt-mbar-nut';
    mCum.innerHTML = '<a class="rtt-mbar-tv" href="https://zalo.me/0886068886" target="_blank" rel="noopener">' + T('Tư vấn') + '</a>';
    mbar.insertBefore(mCum, mNut);
    mCum.insertBefore(mNut, mCum.firstChild); // chị Hân 22/12/2026: «Thanh toán» đứng trước «Tư vấn»
    var dau = document.createElement('div');
    dau.className = 'rtt-sh-dau';
    dau.innerHTML = '<strong>' + T('Chọn ngày & số khách') + '</strong><button type="button" class="rtt-sh-x" aria-label="' + T('Đóng') + '">×</button>';
    book.insertBefore(dau, book.firstChild);
    var nen = document.createElement('div');
    nen.className = 'rtt-sh-nen';
    main.appendChild(nen);
    var moSh = false, giaTu = mGia.textContent, nutGoc = mNut.textContent;
    var thanh = function () {
      var tong = $('[data-tong]').textContent.trim(), lh = !$('[data-lh]').hidden;
      if (!moSh) { mNhan.textContent = T('Giá từ'); mNut.textContent = nutGoc; return; }
      mNhan.textContent = lh ? T('Liên hệ báo giá') : T('Tổng thanh toán');
      mGia.textContent = lh ? T('Liên hệ') : (tong || mGia.textContent);
      mNut.textContent = lh ? T('Gọi 088.606.8886') : T('Thanh toán');
    };
    var mo = function (on) {
      moSh = on;
      document.documentElement.classList.toggle('rtt-sh-mo', on);
      if (on) book.scrollTop = 0;
      else { var r = ve(); mGia.textContent = r && r.don_nl ? tt(r.don_nl) : giaTu; }
      thanh();
    };
    if ('MutationObserver' in window) new MutationObserver(thanh).observe($('[data-tong]'), { childList: true, characterData: true, subtree: true });
    mNut.addEventListener('click', function (e) {
      if (!mq.matches) return; // máy tính: giữ nhảy tới khung đặt
      e.preventDefault();
      if (!moSh) { mo(true); return; }
      if (!$('[data-lh]').hidden) { location.href = 'tel:0886068886'; return; }
      if (form.requestSubmit) form.requestSubmit(); else form.dispatchEvent(new Event('submit', { cancelable: true }));
      if (!msg.hidden) msg.scrollIntoView({ block: 'center', behavior: 'smooth' });
    });
    dau.querySelector('.rtt-sh-x').addEventListener('click', function () { mo(false); });
    nen.addEventListener('click', function () { mo(false); });
    mq.addEventListener && mq.addEventListener('change', function () { if (!mq.matches && moSh) mo(false); });
  }
})();
