<?php
/**
 * Rooty · Sửa giá vé 15/12/2026 (TẠM — tắt sau khi xong). WPCode #87945 · PHP Snippet · Run Everywhere.
 * Bản dịch WPML không hiện khung ACF trong trang sửa → đọc / sửa ô meta trực tiếp, chỉ quản trị viên.
 *   /wp-admin/?rooty_gia1512=xem   liệt kê ô có giá / combo ở 15 sản phẩm (không ghi)
 *   /wp-admin/?rooty_gia1512=thu   chạy thử: in từng chỗ sẽ đổi (trước → sau), KHÔNG lưu
 *   /wp-admin/?rooty_gia1512=ghi   lưu (lưu bản cũ từng ô vào meta _rooty_g15_cu_<ô> để trả lại khi cần)
 * Chị Hân chốt 15/12/2026:
 *   - VinWonders: 1.150.000 người lớn, 900.000 trẻ em 1m–1m4 và cao tuổi; tặng voucher 100.000 đổi quà đến 05/02/2027;
 *     không còn tặng vé Bảo Tàng Gấu. Bỏ các combo kèm set menu 500K.
 *   - Show Tinh Hoa Việt Nam: 450.000 / 340.000 từ 12/12/2026, tặng voucher ẩm thực 50.000.
 *   - Grand World: bỏ Combo Tinh Hoa + Bảo Tàng Gấu, Combo Venice + Tinh Hoa, Combo Venice + Tinh Hoa + Bảo Tàng Gấu,
 *     Daily Tour Grand World Hết Ý. Các vé, combo khác giữ nguyên.
 */

function rooty_g15_nhom( $id ) {
	$n = array(
		'gw' => array( 58845 => 'vi', 58846 => 'en', 58847 => 'ko', 66498 => 'zh', 66516 => 'ru', 82071 => 'ja' ),
		'th' => array( 2487 => 'vi', 24351 => 'en', 58902 => 'ko' ),
		'vw' => array( 1524 => 'vi', 24348 => 'en', 58836 => 'ko', 66437 => 'zh', 66493 => 'ru', 82076 => 'ja' ),
	);
	foreach ( $n as $nhom => $ids ) {
		if ( isset( $ids[ $id ] ) ) {
			return array( $nhom, $ids[ $id ] );
		}
	}
	return array( '', '' );
}

/** Thay số tiền ở mọi kiểu viết (300.000 / 300,000 / 300 000 / 300000), không đụng số dài hơn (1.300.000). */
function rooty_g15_so( $s, $cu, $moi ) {
	foreach ( array( '.', ',', ' ', "\xC2\xA0", '' ) as $ng ) {
		$a = number_format( $cu, 0, '', $ng );
		$b = number_format( $moi, 0, '', $ng );
		$s = preg_replace( '/(?<!\d)(?<!\d[.,\x{00A0} ])' . preg_quote( $a, '/' ) . '(?!\d)(?![.,\x{00A0} ]\d)/u', $b, $s );
	}
	return $s;
}

function rooty_g15_voucher( $ngu ) {
	$v = array(
		'vi' => 'Tặng voucher 100.000đ đổi quà (đến 05/02/2027)',
		'en' => 'Free 100,000 VND gift voucher (until 05/02/2027)',
		'ko' => '100,000동 기념품 교환 바우처 증정 (2027년 2월 5일까지)',
		'zh' => '赠送 100,000 越南盾礼品兑换券（至 2027年2月5日）',
		'ru' => 'Подарочный ваучер 100 000 VND (до 05.02.2027)',
		'ja' => '100,000ドンのギフト引換券付き（2027年2月5日まで）',
	);
	return $v[ $ngu ];
}

/** Dòng bảng / gói phải bỏ. */
function rooty_g15_bo( $nhom, $txt ) {
	if ( 'gw' === $nhom ) {
		return (bool) preg_match( '/(Quintessence|Tinh Hoa)[^|]*\+|\+[^|]*(Quintessence|Tinh Hoa)|H[eế]t [YÝ]/iu', $txt );
	}
	if ( 'vw' === $nhom ) {
		return (bool) preg_match( '/500\s?K/iu', $txt );
	}
	return false;
}

/** Sửa giá trong một dòng bảng / một gói (chữ đã bỏ thẻ dùng để nhận dạng). */
function rooty_g15_gia( $nhom, $ngu, $txt, $s ) {
	if ( 'th' === $nhom || ( 'gw' === $nhom && preg_match( '/Quintessence|Tinh Hoa|Essence|진수|精华/iu', $txt ) && false === strpos( $txt, '+' ) ) ) {
		return rooty_g15_so( rooty_g15_so( $s, 300000, 450000 ), 230000, 340000 );
	}
	if ( 'vw' === $nhom && preg_match( '/VinWonders|빈원더스/iu', $txt )
		&& ! preg_match( '/\+|Combo|combo|콤보|套|组合|コンボ|Комбо|комбо|Buggy|1일|2일/u', $txt )
		&& ! preg_match( '/1[.,\x{00A0} ]?150[.,\x{00A0} ]?000/u', $txt ) ) {
		if ( preg_match( '/1[.,\x{00A0} ]?050[.,\x{00A0} ]?000/u', $txt ) ) {
			$s = rooty_g15_so( rooty_g15_so( $s, 1050000, 1150000 ), 800000, 900000 );
		} else {
			$s = rooty_g15_so( rooty_g15_so( $s, 950000, 1150000 ), 710000, 900000 );
		}
		$tang = array( 'Tặng vé Bảo Tàng Gấu', 'Free Teddy Bear Museum ticket', '01 Teddy Bear Museum ticket', 'Teddy Bear Museum 입장권 1매 증정',
			'赠送1张 Teddy Bear Museum 门票', '赠送 Teddy Bear Museum 门票', 'Бесплатный билет в Teddy Bear Museum', '1 билет в Teddy Bear Museum',
			'Teddy Bear Museum 入場券付き' );
		$s = str_replace( $tang, rooty_g15_voucher( $ngu ), $s );
	}
	return $s;
}

/** Bảng HTML trong một ô chữ. */
function rooty_g15_bang( $nhom, $ngu, $v ) {
	if ( false === stripos( $v, '<tr' ) ) {
		return $v;
	}
	return preg_replace_callback( '#<tr\b[^>]*>.*?</tr>#is', function ( $m ) use ( $nhom, $ngu ) {
		$txt = html_entity_decode( wp_strip_all_tags( str_replace( '</td>', ' | ', $m[0] ) ), ENT_QUOTES, 'UTF-8' );
		if ( rooty_g15_bo( $nhom, $txt ) ) {
			return '';
		}
		return rooty_g15_gia( $nhom, $ngu, $txt, $m[0] );
	}, $v );
}

/** Câu chữ sửa tay theo từng bài: id => ô => [cũ => mới]. */
function rooty_g15_cau() {
	$vw_vi = array( 'giá 1.050.000 đ người lớn, 800.000 đ trẻ em' => 'giá 1.150.000 đ người lớn, 900.000 đ trẻ em' );
	$vw_en = array( '1,050,000 VND for adults and 800,000 VND' => '1,150,000 VND for adults and 900,000 VND' );
	$vw_ko = array( '성인 1,050,000동' => '성인 1,150,000동', '경로 800,000동' => '경로 900,000동' );
	$vw_zh = array( '成人 1,050,000 越南盾' => '成人 1,150,000 越南盾', '老人 800,000 越南盾' => '老人 900,000 越南盾' );
	$vw_ja = array( '大人1,050,000ドン' => '大人1,150,000ドン', 'シニアは800,000ドン' => 'シニアは900,000ドン' );
	return array(
		58846 => array(
			'rt_vtq_tra_loi'   => array( 'costs 300,000 VND for adults and 230,000 VND' => 'costs 450,000 VND for adults and 340,000 VND',
				'combos of 2–3 services cost 300,000–500,000 VND' => 'the Venice boat ride + Teddy Bear Museum combo costs 300,000 VND' ),
			'rt_vtq_faq_0_dap' => array( 'the Essence of Vietnam show costs 300,000 VND' => 'the Essence of Vietnam show costs 450,000 VND',
				'The 3-service combo costs 500,000 VND for adults.' => 'The Venice boat ride + Teddy Bear Museum combo costs 300,000 VND for adults.' ),
		),
		58847 => array(
			'rt_vtq_tra_loi'   => array( '쇼 티켓은 성인 300,000동' => '쇼 티켓은 성인 450,000동', '경로 230,000동' => '경로 340,000동',
				'2–3개 서비스 콤보는 300,000–500,000동입니다' => 'Venice 보트 + Teddy Bear Museum 콤보는 300,000동입니다' ),
			'rt_vtq_faq_0_dap' => array( 'The Quintessence of Vietnam 쇼 300,000동' => 'The Quintessence of Vietnam 쇼 450,000동',
				'3개 서비스 콤보는 성인 500,000동입니다.' => 'Venice 보트 + Teddy Bear Museum 콤보는 성인 300,000동입니다.' ),
		),
		66498 => array(
			'rt_vtq_tra_loi'   => array( '演出门票成人 300,000 越南盾' => '演出门票成人 450,000 越南盾', '老人 230,000 越南盾' => '老人 340,000 越南盾',
				'2–3 项服务套票 300,000–500,000 越南盾' => 'Venice River 游船 + Teddy Bear Museum 套票 300,000 越南盾' ),
			'rt_vtq_faq_0_dap' => array( '演出 300,000 越南盾' => '演出 450,000 越南盾',
				'3 项服务套票成人 500,000 越南盾。' => 'Venice River 游船 + Teddy Bear Museum 套票成人 300,000 越南盾。' ),
		),
		66516 => array(
			'rt_vtq_tra_loi'   => array( 'стоит 300 000 VND для взрослых и 230 000 VND' => 'стоит 450 000 VND для взрослых и 340 000 VND',
				'комбо из 2–3 услуг — 300 000–500 000 VND' => 'комбо Venice River + Teddy Bear Museum — 300 000 VND' ),
			'rt_vtq_faq_0_dap' => array( 'шоу The Quintessence of Vietnam — 300 000 VND' => 'шоу The Quintessence of Vietnam — 450 000 VND',
				'Комбо из 3 услуг стоит 500 000 VND для взрослых.' => 'Комбо Venice River + Teddy Bear Museum стоит 300 000 VND для взрослых.' ),
		),
		82071 => array(
			'rt_vtq_tra_loi'   => array( 'チケットは大人300,000ドン' => 'チケットは大人450,000ドン', 'シニアは230,000ドン' => 'シニアは340,000ドン',
				'2〜3種類のコンボは300,000〜500,000ドンです' => 'Venice River ボート + Teddy Bear Museum コンボは300,000ドンです' ),
			'rt_vtq_faq_0_dap' => array( 'ショー「The Quintessence of Vietnam」300,000ドン' => 'ショー「The Quintessence of Vietnam」450,000ドン',
				'3種類のコンボは大人500,000ドンです。' => 'Venice River ボート + Teddy Bear Museum コンボは大人300,000ドンです。' ),
		),
		24351 => array( 'list_desc_single_product_0_normal_list_desc_single_product' => array( 'Ticket price list 2024' => 'Ticket price list from 12/12/2026' ) ),
		58902 => array( 'list_desc_single_product_0_normal_list_desc_single_product' => array( '(2024년 기준' => '(2026년 12월 12일부터' ) ),
		1524  => array(
			'rt_vtq_the_nhan'       => array( 'Tặng vé Bảo Tàng Gấu' => 'Tặng voucher 100.000 đ đổi quà' ),
			'rt_vtq_noi_bat'        => array( 'Tặng vé Bảo Tàng Gấu' => 'Tặng voucher 100.000 đ đổi quà', ' ở Grand World khi mua vé VinWonders lẻ.' => ' khi mua vé VinWonders lẻ, áp dụng đến 05/02/2027.' ),
			'rt_vtq_tra_loi'        => $vw_vi + array( ', tặng vé Bảo Tàng Gấu ở Grand World.' => ', tặng voucher 100.000 đ đổi quà (đến 05/02/2027).' ),
			'rt_vtq_goi_0_bao_gom'  => array( 'Tặng 1 vé Bảo Tàng Gấu ở Grand World' => 'Tặng voucher 100.000 đ đổi quà (đến 05/02/2027)' ),
			'rt_vtq_faq_0_dap'      => $vw_vi,
		),
		24348 => array(
			'rt_vtq_the_nhan'       => array( 'Free Teddy Bear Museum ticket' => 'Free 100,000 VND gift voucher' ),
			'rt_vtq_noi_bat'        => array( 'Free Teddy Bear Museum ticket' => 'Free 100,000 VND gift voucher', ' at Grand World with a single VinWonders ticket.' => ' with a single VinWonders ticket, until 05/02/2027.' ),
			'rt_vtq_tra_loi'        => $vw_en + array( ', plus a free Teddy Bear Museum ticket at Grand World.' => ', plus a free 100,000 VND gift voucher (until 05/02/2027).' ),
			'rt_vtq_goi_0_nhan'     => array( 'Free Teddy Bear Museum ticket' => 'Free 100,000 VND gift voucher' ),
			'rt_vtq_goi_0_bao_gom'  => array( '1 free Teddy Bear Museum ticket at Grand World' => '100,000 VND gift voucher (until 05/02/2027)' ),
			'rt_vtq_faq_0_dap'      => $vw_en,
		),
		58836 => array(
			'rt_vtq_the_nhan'       => array( 'Teddy Bear Museum 티켓 증정' => '100,000동 기념품 교환 바우처 증정' ),
			'rt_vtq_noi_bat'        => array( '그랜드월드의 Teddy Bear Museum 티켓 증정' => '100,000동 기념품 교환 바우처 증정(2027년 2월 5일까지)' ),
			'rt_vtq_tra_loi'        => $vw_ko + array( '포함되고 그랜드월드의 Teddy Bear Museum 티켓이 증정됩니다.' => '포함되며 100,000동 기념품 교환 바우처가 증정됩니다(2027년 2월 5일까지).' ),
			'rt_vtq_goi_0_nhan'     => array( 'Teddy Bear Museum 티켓 증정' => '100,000동 기념품 교환 바우처 증정' ),
			'rt_vtq_goi_0_bao_gom'  => array( '그랜드월드 Teddy Bear Museum 티켓 1매 증정' => '100,000동 기념품 교환 바우처 증정(2027년 2월 5일까지)' ),
			'rt_vtq_faq_0_dap'      => $vw_ko,
			'rank_math_description' => array( '성인 950,000 VND / 어린이 710,000 VND' => '성인 1,150,000 VND / 어린이 900,000 VND' ),
		),
		66437 => array(
			'rt_vtq_the_nhan'       => array( '赠送 Teddy Bear Museum 泰迪熊博物馆门票' => '赠送 100,000 越南盾礼品兑换券' ),
			'rt_vtq_noi_bat'        => array( 'Grand World 的 **Teddy Bear Museum 泰迪熊博物馆门票**' => '**100,000 越南盾礼品兑换券**（至 2027年2月5日）' ),
			'rt_vtq_tra_loi'        => $vw_zh + array( '并赠送 Grand World 的 Teddy Bear Museum 泰迪熊博物馆门票。' => '并赠送 100,000 越南盾礼品兑换券（至 2027年2月5日）。' ),
			'rt_vtq_goi_0_nhan'     => array( '赠送泰迪熊博物馆门票' => '赠送 100,000 越南盾礼品兑换券' ),
			'rt_vtq_goi_0_bao_gom'  => array( '赠送 1 张 Grand World 的 Teddy Bear Museum 泰迪熊博物馆门票' => '赠送 100,000 越南盾礼品兑换券（至 2027年2月5日）' ),
			'rt_vtq_faq_0_dap'      => $vw_zh,
		),
		66493 => array(
			'rt_vtq_the_nhan'       => array( 'Билет в Teddy Bear Museum в подарок' => 'Подарочный ваучер 100 000 VND' ),
			'rt_vtq_noi_bat'        => array( 'Билет в Teddy Bear Museum' => 'Подарочный ваучер 100 000 VND', ' в Grand World в подарок при покупке отдельного билета VinWonders.' => ' при покупке отдельного билета VinWonders (до 05.02.2027).' ),
			'rt_vtq_tra_loi'        => array( '1 050 000 VND для взрослых и 800 000 VND' => '1 150 000 VND для взрослых и 900 000 VND',
				', а также билет в Teddy Bear Museum в Grand World в подарок.' => ', а также подарочный ваучер 100 000 VND (до 05.02.2027).' ),
			'rt_vtq_goi_0_nhan'     => array( 'Teddy Bear Museum в подарок' => 'Подарочный ваучер 100 000 VND' ),
			'rt_vtq_goi_0_bao_gom'  => array( '1 билет в Teddy Bear Museum в Grand World в подарок' => 'Подарочный ваучер 100 000 VND (до 05.02.2027)' ),
		),
		82076 => array(
			'rt_vtq_the_nhan'       => array( 'Teddy Bear Museum 入場券付き' => '100,000ドンのギフト引換券付き' ),
			'rt_vtq_noi_bat'        => array( 'Teddy Bear Museum 入場券付き' => '100,000ドンのギフト引換券付き',
				'VinWonders 単品チケット購入で Grand World の Teddy Bear Museum に入場できます。' => 'VinWonders 単品チケット購入で100,000ドンのギフト引換券がもらえます（2027年2月5日まで）。' ),
			'rt_vtq_tra_loi'        => $vw_ja + array( '、Grand World の Teddy Bear Museum 入場券が付きます。' => '、100,000ドンのギフト引換券が付きます（2027年2月5日まで）。' ),
			'rt_vtq_goi_0_nhan'     => array( 'Teddy Bear Museum 入場券付き' => '100,000ドンのギフト引換券付き' ),
			'rt_vtq_goi_0_bao_gom'  => array( 'Grand World の Teddy Bear Museum 入場券1枚' => '100,000ドンのギフト引換券（2027年2月5日まで）' ),
			'rt_vtq_faq_0_dap'      => $vw_ja,
		),
	);
}

/** Gói (ô lặp ACF) — bỏ gói theo tên, sửa giá gói. Trả về [meta mới cần ghi, meta cần xoá, ghi chú]. */
function rooty_g15_lap( $id, $nhom, $ngu, $all ) {
	$ghi = array();
	$xoa = array();
	$note = array();
	foreach ( array( 'type_product_ticket' => 'title_type_product_ticket', 'rt_vtq_goi' => 'ten_goi' ) as $lap => $o_ten ) {
		$n = isset( $all[ $lap ][0] ) ? (int) $all[ $lap ][0] : 0;
		if ( ! $n ) {
			continue;
		}
		$dong = array();
		foreach ( $all as $k => $vs ) {
			if ( preg_match( '/^(_?)' . $lap . '_(\d+)_(.+)$/', $k, $m ) && (int) $m[2] < $n ) {
				$dong[ (int) $m[2] ][ $m[1] . '|' . $m[3] ] = $vs[0];
			}
		}
		ksort( $dong );
		$moi = 0;
		$doi = false;
		foreach ( $dong as $i => $o ) {
			$ten = (string) ( $o[ '|' . $o_ten ] ?? '' );
			if ( rooty_g15_bo( $nhom, $ten ) ) {
				$note[] = "bỏ gói $lap #$i «{$ten}»";
				$doi = true;
				continue;
			}
			foreach ( $o as $pk => $v ) {
				list( $gach, $sub ) = explode( '|', $pk, 2 );
				$v2 = ( '' === $gach && is_string( $v ) && preg_match( '/^\d+$/', $v ) ) ? rooty_g15_gia( $nhom, $ngu, $ten, $v ) : $v;
				if ( $v2 !== $v ) {
					$note[] = "giá gói $lap #$i «{$ten}» $sub: $v → $v2";
					$doi = true;
				}
				$o[ $pk ] = $v2;
			}
			$dong[ $i ] = $o;
			$dong[ $i ]['_moi'] = $moi++;
		}
		if ( ! $doi ) {
			continue;
		}
		foreach ( $dong as $i => $o ) {
			foreach ( $o as $pk => $v ) {
				if ( '_moi' === $pk ) {
					continue;
				}
				list( $gach, $sub ) = explode( '|', $pk, 2 );
				$xoa[] = $gach . $lap . '_' . $i . '_' . $sub;
				if ( isset( $o['_moi'] ) ) {
					$ghi[ $gach . $lap . '_' . $o['_moi'] . '_' . $sub ] = $v;
				}
			}
		}
		$ghi[ $lap ] = (string) $moi;
		$note[] = "$lap: $n → $moi gói";
	}
	return array( $ghi, $xoa, $note );
}

add_action( 'admin_init', function () {
	if ( empty( $_GET['rooty_gia1512'] ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$ids = array( 58845, 58846, 58847, 66498, 66516, 82071, 2487, 24351, 58902, 1524, 24348, 58836, 66437, 66493, 82076 );
	$pat = '/(300|230|340|450|400|500|950|1[.,]050|800|900|1[.,]150|1[.,]300|1[.,]700|1[.,]900)[.,]000|Teddy|Bear|Gấu|곰|熊|Медв|テディ|500K|set menu|Quintessence|Essence|Tinh Hoa/iu';
	$mode = sanitize_key( $_GET['rooty_gia1512'] );
	header( 'Content-Type: text/plain; charset=utf-8' );
	$cau = rooty_g15_cau();
	foreach ( $ids as $id ) {
		echo "=== $id " . get_post_field( 'post_name', $id ) . "\n";
		$all = get_post_meta( $id );
		if ( 'xem' !== $mode ) {
			list( $nhom, $ngu ) = rooty_g15_nhom( $id );
			$sua = array();
			$o_all = $all;
			$o_all['post_content'] = array( get_post_field( 'post_content', $id ) );
			foreach ( $o_all as $k => $vs ) {
				if ( '_' === $k[0] || ! is_string( $vs[0] ) || is_serialized( $vs[0] ) ) {
					continue;
				}
				$v  = $vs[0];
				$v2 = rooty_g15_bang( $nhom, $ngu, $v );
				foreach ( (array) ( $cau[ $id ][ $k ] ?? array() ) as $tim => $thay ) {
					if ( false === strpos( $v2, $tim ) ) {
						echo "  ! [$k] KHÔNG THẤY: $tim\n";
					}
					$v2 = str_replace( $tim, $thay, $v2 );
				}
				if ( $v2 !== $v ) {
					$sua[ $k ] = $v2;
					$a = preg_replace( '/\s+/u', ' ', wp_strip_all_tags( str_replace( array( '</td>', '</tr>', '</li>' ), array( ' | ', ' // ', ' ; ' ), $v ) ) );
					$b = preg_replace( '/\s+/u', ' ', wp_strip_all_tags( str_replace( array( '</td>', '</tr>', '</li>' ), array( ' | ', ' // ', ' ; ' ), $v2 ) ) );
					$i = 0;
					while ( $i < min( strlen( $a ), strlen( $b ) ) && $a[ $i ] === $b[ $i ] ) {
						$i++;
					}
					echo "  [$k] TRƯỚC: …" . mb_strcut( $a, max( 0, $i - 120 ), 700 ) . "\n";
					echo "  [$k] SAU:   …" . mb_strcut( $b, max( 0, $i - 120 ), 700 ) . "\n";
				}
			}
			list( $ghi, $xoa, $note ) = rooty_g15_lap( $id, $nhom, $ngu, $all );
			foreach ( $note as $t ) {
				echo "  * $t\n";
			}
			if ( 'ghi' === $mode ) {
				foreach ( $sua as $k => $v2 ) {
					if ( 'post_content' === $k ) {
						add_post_meta( $id, '_rooty_g15_cu_post_content', get_post_field( 'post_content', $id ), true );
						wp_update_post( array( 'ID' => $id, 'post_content' => wp_slash( $v2 ) ) );
					} else {
						add_post_meta( $id, '_rooty_g15_cu_' . $k, get_post_meta( $id, $k, true ), true );
						update_post_meta( $id, $k, wp_slash( $v2 ) );
					}
				}
				if ( $ghi ) {
					$cu = array();
					foreach ( $all as $k => $vs ) {
						if ( preg_match( '/^_?(type_product_ticket|rt_vtq_goi)(_|$)/', $k ) ) {
							$cu[ $k ] = $vs[0];
						}
					}
					add_post_meta( $id, '_rooty_g15_cu_goi', wp_json_encode( $cu ), true );
					foreach ( array_unique( $xoa ) as $k ) {
						delete_post_meta( $id, $k );
					}
					foreach ( $ghi as $k => $v ) {
						update_post_meta( $id, $k, wp_slash( $v ) );
					}
				}
				clean_post_cache( $id );
				echo "  → ĐÃ GHI\n";
			}
			continue;
		}
		$all['post_content'] = array( get_post_field( 'post_content', $id ) );
		foreach ( $all as $k => $vs ) {
			if ( '_' === $k[0] ) {
				continue;
			}
			foreach ( $vs as $v ) {
				if ( is_string( $v ) && preg_match( $pat, $v ) ) {
					$t = preg_replace( '/https?:\S+/', '', preg_replace( '/\s+/u', ' ', wp_strip_all_tags( str_replace( array( '</td>', '</tr>', '</li>' ), array( ' | ', ' // ', ' ; ' ), $v ) ) ) );
					echo '[' . $k . '] ' . mb_substr( $t, 0, 8000 ) . "\n";
				}
			}
		}
	}
	exit;
} );
