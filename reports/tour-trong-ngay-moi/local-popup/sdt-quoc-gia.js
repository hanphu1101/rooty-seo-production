/* Bản thử local (chị Hân 30/12/2026): trang ngôn ngữ khác — ô «Phone / WhatsApp» + bảng chọn mã quốc gia tự vẽ (cờ hình, ô tìm,
 * tên nước theo ngôn ngữ trang). Mặc định theo ngôn ngữ trang / máy khách. Gửi đi: «+<mã> <số>» (bỏ số 0 đầu); khách gõ «+…» thì giữ nguyên.
 * Cờ: thư viện flag-icons (cdnjs). Trên máy: chặn gửi thật. */
(function () {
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
  var pm = document.querySelector('.rtt-pm');
  if (!pm) return;
  var f = pm.querySelector('form'), tel = f.elements.phone, lb = tel.closest('label');
  [].forEach.call(lb.childNodes, function (n) { if (n.nodeType === 3 && /Zalo/.test(n.textContent)) n.textContent = n.textContent.replace(/Zalo/, 'WhatsApp'); });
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

  var soDayDu = function () { var v = tel.value.trim(); return /^\+/.test(v) ? v : '+' + chon[2] + ' ' + v.replace(/^0+/, ''); };
  document.addEventListener('submit', function (e) {
    if (e.target !== f) return;
    e.preventDefault(); e.stopImmediatePropagation();
    var m = f.querySelector('.rtt-msg'); m.hidden = false;
    m.textContent = 'Local preview — number sent to Rooty Trip: ' + soDayDu() + ' (WhatsApp). Payment: ' + f.elements.cach_tt.value;
  }, true);
})();
