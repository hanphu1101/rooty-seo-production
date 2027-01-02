// Luật thay câu «3 trò Exotica tính phí» → «Công viên chủ đề Exotica: miễn phí toàn bộ trò chơi đến hết 30/06/2027»
// (Sun Group miễn phí trò chơi Exotica 02/01–30/06/2027, chị Hân chuyển 02/01/2027). Chạy trong trang quản trị rootytrip.com.
// Bước: (1) câu chỉ nói giá 3 trò → thay hẳn bằng câu mới; (2) bỏ phần giá trò trong ngoặc; (3) bỏ tên 3 trò khỏi câu
// «Aquatopia và 3 trò không gồm / tự túc» (Aquatopia vẫn tự túc) rồi thêm câu mới ngay sau câu đó.
window.ROOTY_EXO = (function () {
	var EXO = {
		vi: 'Công viên chủ đề Exotica: miễn phí toàn bộ trò chơi đến hết 30/06/2027',
		en: 'Exotica theme park: all rides are free until 30/06/2027',
		ko: 'Exotica 테마파크: 2027년 6월 30일까지 모든 놀이기구 무료',
		'zh-hans': 'Exotica 主题乐园：至 2027 年 6 月 30 日所有游乐项目免费',
		ru: 'Тематический парк Exotica: все аттракционы бесплатно до 30.06.2027',
		ja: 'Exotica テーマパーク：2027年6月30日まで全アトラクション無料'
	};
	var CJK = { 'zh-hans': 1, ja: 1 };
	var D = '(?:–|&#8211;|&ndash;|—|&#8212;|&mdash;|-)';
	var X = '⟦X⟧';
	// (1) câu chỉ nói giá 3 trò
	var F = {
		vi: [
			/(?:Ngày đi từ|Từ) 01\/01\/2027: các trò Mộc Xà(?: Thịnh Nộ)?, Vòng Xoay Thần Long, Cánh Cam Đại Chiến \S+ khách tự trả 50\.000 ?đ\/khách\/trò\.?/g,
			/Ba trò Mộc Xà(?: Thịnh Nộ)?, Vòng Xoay Thần Long, Cánh Cam Đại Chiến tính phí 50\.000 đ\/lượt hoặc 100\.000 đ\/3 lượt, mua tại quầy\.?/g
		],
		en: [/Departures from 01\/01\/2027: Mộc Xà, Vòng Xoay Thần Long and Cánh Cam Đại Chiến rides \S+ 50,000đ per guest per ride, paid by guests\.?/g],
		ko: [/2027년 1월 1일 출발분부터: 목싸\(Mộc Xà\), 용 회전 놀이기구\(Vòng Xoay Thần Long\), 깐깜 대전\(Cánh Cam Đại Chiến\)은 1인 1회 50,000đ 별도 지불\.?/g],
		'zh-hans': [/2027 年 1 月 1 日起出发：Mộc Xà、Vòng Xoay Thần Long、Cánh Cam Đại Chiến 每人每项 50\.000đ，由游客自付。?/g],
		ru: [/Для поездок с 01\.01\.2027: аттракционы Mộc Xà, Vòng Xoay Thần Long и Cánh Cam Đại Chiến \S+ 50(?: |&nbsp;| )000đ с человека за аттракцион, оплачивают гости\.?/g],
		ja: [/2027年1月1日以降の出発：Mộc Xà、Vòng Xoay Thần Long、Cánh Cam Đại Chiếnは1名1回50,000đ（お客様負担）。?/g]
	};
	// (2) phần giá trò trong ngoặc
	var P = {
		vi: [/; mỗi trò 50\.000 ?đ\/khách/g],
		en: [/; rides 50,000đ per guest per ride/g],
		ko: [/; 놀이기구 1인 1회 50,000đ(?: 별도)?/g],
		'zh-hans': [/；游乐项目每人每项 50\.000đ/g],
		ru: [/; аттракционы 50(?: |&nbsp;| )000đ с человека за аттракцион/g],
		ja: [/／アトラクション 1名1回50,000đ/g]
	};
	// (3) bỏ tên 3 trò, giữ Aquatopia
	var R = {
		vi: [
			[/ và (?:các trò |3 trò tính phí ở công viên chủ đề: )Mộc Xà(?: Thịnh Nộ)?, Vòng Xoay Thần Long, Cánh Cam Đại Chiến(?: \(50\.000 đ\/lượt, 100\.000 đ\/3 lượt, mua tại quầy\))?/g, X],
			// lượt 2 (trang tour trọn gói): «… Aquatopia và công viên chủ đề (3 trò tính phí), …» · «Mộc Xà Thịnh Nộ (từ 01/01/2027 tính phí, mua tại quầy)»
			[/ và công viên chủ đề \(3 trò tính phí\)/g, X],
			[/ \(từ 01\/01\/2027 tính phí, mua tại quầy\)/gi, X]
		],
		en: [
			[/ and the Mộc Xà, Vòng Xoay Thần Long and Cánh Cam Đại Chiến rides are /g, ' is ' + X],
			[/ and the Mộc Xà, Vòng Xoay Thần Long and Cánh Cam Đại Chiến rides/g, X],
			[/guests who wish to play pay/gi, function (m) { return m.replace(/play pay/, 'use it pay'); }],
			[/pay on site if you wish to play/g, 'pay on site if you wish to use it']
		],
		ko: [[/(?:와|및) 목싸\(Mộc Xà\), 용 회전 놀이기구\(Vòng Xoay Thần Long\), 깐깜 대전\(Cánh Cam Đại Chiến\)/g, X]],
		'zh-hans': [[/及 ?Mộc Xà、Vòng Xoay Thần Long、Cánh Cam Đại Chiến ?(?:游乐项目)?/g, X]],
		ru: [
			[/ и аттракционы Mộc Xà, Vòng Xoay Thần Long(?:,| и) Cánh Cam Đại Chiến/g, X],
			[new RegExp(X + ' не входят'), X + ' не входит'],
			[/(Aquatopia\S* не входит[^<]{0,80}?)оплачивают их/g, '$1оплачивают его']
		],
		ja: [[/(?:と|および)Mộc Xà、Vòng Xoay Thần Long、Cánh Cam Đại Chiến/g, X]]
	};
	function chen(s, l) {
		var exo = EXO[l], cjk = CJK[l];
		var i;
		while ((i = s.indexOf(X)) >= 0) {
			s = s.slice(0, i) + s.slice(i + X.length);
			// câu mới đặt ở cuối đoạn (trước thẻ đóng / xuống dòng) để không chen giữa hai câu liền ý
			var j = i, the;
			while (j < s.length && s[j] !== '\n') {
				if (s[j] === '<') { // bỏ qua thẻ trong dòng (strong, span, a…), dừng ở thẻ khối
					the = /^<\/?([a-z0-9]+)/i.exec(s.slice(j, j + 12));
					if (!the || !/^(strong|b|em|i|span|a|u|mark|small|sup|sub)$/i.test(the[1])) { break; }
				}
				j++;
			}
			var khoi = s.slice(Math.max(0, i - 400), j); // đã có câu mới ngay gần đó → không thêm lần nữa
			if (khoi.indexOf(exo) >= 0) { continue; }
			var truoc = s.slice(0, j).replace(/(\s|&nbsp;)+$/, '');
			var het = /[.。!?！？…]$/.test(truoc.replace(/(<[^>]+>|\s|&nbsp;)+$/, ''));
			s = truoc + (cjk ? (het ? '' : '。') : (het ? ' ' : '. ')) + exo + (cjk ? '。' : '.') + s.slice(j);
		}
		return s;
	}
	// Lượt 3 (thông báo 02/01/2027 11:43): trang vé cáp treo 558 + bản dịch ghi tên trò không dấu «Moc Xa Thinh No, Vong Xoay Than Long, Canh Cam Dai Chien»
	var F2 = {
		en: [/The rides Moc Xa Thinh No, Vong Xoay Than Long and Canh Cam Dai Chien cost 50,000 VND per ride or 100,000 VND for 3 rides, bought at the counter\./g],
		ko: [/Moc Xa Thinh No, Vong Xoay Than Long, Canh Cam Dai Chien은 유료로 1회 50,000동 또는 3회 100,000동이며 현장 카운터에서 구매합니다\./g],
		'zh-hans': [/Moc Xa Thinh No、Vong Xoay Than Long、Canh Cam Dai Chien 三个项目收费，每次 50,000 越南盾或 3 次 100,000 越南盾，现场柜台购买。/g],
		ru: [/Аттракционы Moc Xa Thinh No, Vong Xoay Than Long и Canh Cam Dai Chien платные: 50 000 донгов за катание или 100 000 донгов за 3, покупка на кассе\./g],
		ja: [/[^。>]*Moc Xa Thinh No・Vong Xoay Than Long・Canh Cam Dai Chien[^。<]*。/g]
	};
	var R2 = {
		en: [/ and 3 paid rides at the theme park: Moc Xa Thinh No, Vong Xoay Than Long, Canh Cam Dai Chien \(50,000 VND per ride, 100,000 VND for 3 rides, bought at the counter\)/g],
		ko: [/, 테마파크 유료 놀이기구 3종 Moc Xa Thinh No, Vong Xoay Than Long, Canh Cam Dai Chien\(1회 50,000동, 3회 100,000동, 현장 카운터 구매\)/g],
		'zh-hans': [/，以及主题乐园 3 个收费项目 Moc Xa Thinh No、Vong Xoay Than Long、Canh Cam Dai Chien（每次 50,000 越南盾，3 次 100,000 越南盾，现场柜台购买）/g],
		ru: [/ и 3 платных аттракциона тематического парка: Moc Xa Thinh No, Vong Xoay Than Long, Canh Cam Dai Chien \(50 000 донгов за 1 катание, 100 000 донгов за 3, покупка на кассе\)/g],
		ja: [/、テーマパークの有料アトラクション3種 Moc Xa Thinh No・Vong Xoay Than Long・Canh Cam Dai Chien（1回 50,000 ドン、3回 100,000 ドン、窓口で購入）/g]
	};
	// Giá bán vé Aquatopia từ 02/01/2027: 300.000 / 250.000 → 240.000 / 200.000 (chỉ số đứng sau chữ Aquatopia ≤ 250 ký tự)
	var AQ = /Aquatopia|アクアトピア|아쿠아토피아|аквапарк|水上乐园/i;
	function aq(s) {
		return s.replace(/(?<!\d[.,  ]|\d)(300|250)((?:[.,  ]|&nbsp;)000)(?![.,]?\d)/g, function (m, a, b, o) {
			var truoc = s.slice(Math.max(0, o - 250), o).replace(/<[^>]+>/g, '');
			return AQ.test(truoc) ? (a === '300' ? '240' : '200') + b : m;
		});
	}
	function sua(s, l) {
		var exo = EXO[l], cjk = CJK[l];
		(F[l] || []).forEach(function (re) {
			s = s.replace(new RegExp('(❌\\s*)?' + re.source, 'g'), function (m, x) { return (x ? '✅ ' : '') + exo + (cjk ? '。' : '.'); });
		});
		(P[l] || []).forEach(function (re) { s = s.replace(re, ''); });
		(R[l] || []).forEach(function (r) { s = s.replace(r[0], r[1]); });
		(F2[l] || []).forEach(function (re) { s = s.replace(re, exo + (cjk ? '。' : '.')); });
		(R2[l] || []).forEach(function (re) { s = s.replace(re, X); });
		return aq(chen(s, l));
	}
	return { sua: sua, EXO: EXO };
})();
