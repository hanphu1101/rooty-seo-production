<?php
/**
 * Rooty · Tour trong ngày giao diện mới (snippet RIÊNG, tách khỏi snippet vé #87722 — chị Hân 19/12/2026).
 *
 * - Thiết kế theo mẫu https://rootyphuquoc.netlify.app/chi-tiet-tour/ ; dữ liệu lấy thẳng từ các ô theme của tour
 *   (tên, ảnh, «Loại gói dịch vụ», thông tin nhanh, ưu đãi, bài viết, các mục nội dung, hỏi đáp) — không nhập lại.
 * - Chỉ tour thuộc danh mục «Tour trong ngày», bản tiếng Việt, xem thử bằng ?giao_dien=moi (noindex);
 *   tour bật ô «Bật giao diện mới cho khách» (tab ①) thì khách thấy giao diện mới ở URL thường.
 *   Khách vẫn thấy giao diện theme cho tới khi chị duyệt bật.
 * - Giá: gói theme + «Giá theo ngày đi» (rooty_gnd_theo_goi, nếu có) + ưu đãi nhóm (#87044). Không có người cao tuổi.
 * - Đặt tour đi luồng theme (created_order_fake): máy chủ tính lại giá theo gói theme, sửa theo ngày đi, trừ ưu đãi nhóm.
 *
 * Dựng bằng build.py → wpcode-tour-trong-ngay.php (WPCode · PHP Snippet · Run Everywhere).
 */
if ( ! defined( 'ABSPATH' ) ) {
	return;
}

const ROOTY_TND_CF7 = 66867; // form đặt tour tiếng Việt của theme (có ô your-address, your-message)

/** Tour trong ngày (bản tiếng Việt). */
function rooty_tnd_la( $id ) {
	$id = (int) $id;
	if ( ! $id || 'product' !== get_post_type( $id ) || ! function_exists( 'get_field' ) ) {
		return false;
	}
	$vi = (int) apply_filters( 'wpml_object_id', $id, 'product', true, 'vi' );
	return 'tour' === get_field( 'type_single_product', $id ) && has_term( 'tour-trong-ngay', 'product_cat', $vi ?: $id );
}

function rooty_tnd_tien( $n ) {
	return number_format( (float) $n, 0, ',', '.' ) . 'đ';
}

function rooty_tnd_anh_id( $x ) {
	return is_array( $x ) ? (int) ( $x['ID'] ?? $x['id'] ?? 0 ) : (int) $x;
}

/** Các mục nội dung của theme (list_desc_single_product): loại gal / nor / journeys / faqs. */
function rooty_tnd_muc( $id ) {
	return array_values( array_filter( (array) get_field( 'list_desc_single_product', $id ), 'is_array' ) );
}

/** Gói = các dòng «Loại gói dịch vụ» của theme; giá theo ngày đi + ưu đãi nhóm tour ghép. */
function rooty_tnd_goi( $pid ) {
	$k   = 'type_product_tour';
	$gnd = function_exists( 'rooty_gnd_theo_goi' ) ? rooty_gnd_theo_goi( $pid ) : array();
	$udn = function_exists( 'rooty_udn_tours' ) && function_exists( 'rooty_udn_id_vi' ) && function_exists( 'rooty_udn_la_tour_ghep' )
		&& in_array( rooty_udn_id_vi( $pid ), rooty_udn_tours(), true );
	$out = array();
	foreach ( (array) get_field( $k, $pid ) as $j => $r ) {
		$ten = is_array( $r ) ? trim( (string) ( $r[ 'title_' . $k ] ?? '' ) ) : '';
		if ( '' === $ten ) {
			continue;
		}
		$lich = array();
		foreach ( (array) ( $gnd[ $j ] ?? array() ) as $l ) {
			$lich[] = array( 'tu' => $l['tu'], 'den' => $l['den'], 'nl' => (int) $l['nl'], 'te' => (int) $l['te'], 'ghi' => (string) $l['ghi'] );
		}
		$out[] = array(
			'ten'  => $ten,
			'nl'   => (int) ( $r[ 'price_' . $k ] ?? 0 ),
			'te'   => (int) ( $r[ 'price_child_' . $k ] ?? 0 ),
			'goc'  => (int) ( $r[ 'price_old_' . $k ] ?? 0 ),
			'ghi'  => trim( wp_strip_all_tags( (string) ( $r[ 'note_' . $k ] ?? '' ) ) ),
			'giam' => $udn && rooty_udn_la_tour_ghep( $ten ) ? 50000 : 0,
			'lich' => $lich,
		);
	}
	return $out;
}

/** Nội dung theme → HTML an toàn (giữ khung video YouTube nếu bài có). */
function rooty_tnd_html( $s ) {
	$s = (string) $s;
	if ( isset( $GLOBALS['wp_embed'] ) ) {
		$s = $GLOBALS['wp_embed']->autoembed( $s );
	}
	$al           = wp_kses_allowed_html( 'post' );
	$al['iframe'] = array( 'src' => true, 'width' => true, 'height' => true, 'frameborder' => true, 'allow' => true, 'allowfullscreen' => true, 'title' => true, 'loading' => true );
	return wp_kses( wpautop( do_shortcode( $s ) ), $al );
}

/**
 * Mốc giờ trong lịch trình → «07:30 – 08:00 · Đón khách» chữ xanh đậm, chấm tròn như mẫu.
 * Nhận các kiểu theme đang có: «07:30 – 08:00 | Đón khách», «14:00 | …», «08:30 – Đón khách», dòng chỉ có giờ «13:00 – 14:00».
 */
function rooty_tnd_moc( $html ) {
	$html = str_replace( array( '&#8211;', '&ndash;', '&#8212;', '&mdash;', '&nbsp;', "\xC2\xA0" ), array( '–', '–', '–', '–', ' ', ' ' ), $html );
	return preg_replace_callback( '#<p[^>]*>\s*(?:<span[^>]*>\s*)?(?:<strong[^>]*>\s*)?(?:<span[^>]*>\s*)?(\d{1,2}:\d{2}(?:\s*[–-]\s*\d{1,2}:\d{2})?)\s*(?:(?:\||–|-)\s*([^<]+?))?\s*(?:</span>\s*)?(?:</strong>\s*)?(?:</span>\s*)?(?=</p>|<br)#u', function ( $x ) {
		return '<p class="rtt-moc"><strong>' . $x[1] . ( isset( $x[2] ) && '' !== trim( $x[2] ) ? ' · ' . trim( $x[2] ) : '' ) . '</strong>';
	}, $html );
}

/** Mục / khối nội dung vào phần nào của trang (theo tên do theme đặt). */
function rooty_tnd_vao( $ten ) {
	$t = mb_strtolower( $ten );
	// chọn tay trong CMS (ô «Hiện ở phần» của khối) được ưu tiên hơn quy tắc theo tên
	$tay = $GLOBALS['rooty_tnd_phan'][ trim( $t ) ] ?? '';
	if ( isset( array( 'p2' => 1, 'p3' => 1, 'p4' => 1, 'an' => 1 )[ $tay ] ) ) {
		return array( 'p2' => 'itinerary', 'p3' => 'included', 'p4' => 'policy', 'an' => 'an' )[ $tay ];
	}
	if ( false !== mb_strpos( $t, 'bao gồm' ) ) {
		return 'included';
	}
	return preg_match( '/lịch trình|menu|thực đơn|điểm đến|điểm tham quan|vui chơi|video/u', $t ) ? 'itinerary' : 'policy';
}

/** Thứ tự khối trong phần lịch trình: lịch trình chi tiết trước, rồi tuyến cano, thực đơn, điểm đến, video. */
function rooty_tnd_thu_tu( $ten ) {
	$t = mb_strtolower( $ten );
	foreach ( array( 'lịch trình chi tiết', 'lịch trình', 'menu|thực đơn', 'điểm đến', 'video' ) as $k => $p ) {
		if ( preg_match( '/' . $p . '/u', $t ) ) {
			return $k;
		}
	}
	return 9;
}

/** Khối thực đơn (Menu ăn trưa) → lưới ô đánh số như mẫu; giữ tiêu đề H3 và câu dẫn của theme. Không có danh sách món → null. */
function rooty_tnd_menu( $tieu, $html ) {
	if ( ! preg_match_all( '/<li[^>]*>(.*?)<\/li>/is', $html, $li ) ) {
		return null;
	}
	$dan = preg_match( '/<p[^>]*>(.*?)<\/p>/is', $html, $p ) ? trim( wp_strip_all_tags( $p[1] ) ) : '';
	$o   = '';
	$ghi = '';
	$k   = 0;
	foreach ( $li[1] as $x ) {
		$x = trim( html_entity_decode( wp_strip_all_tags( $x ), ENT_QUOTES, 'UTF-8' ) );
		if ( mb_strlen( $x ) > 45 ) { // câu dài = ghi chú («Thực đơn có thể thay đổi…»), như mẫu để dưới lưới
			$ghi .= '<p class="rtt-menu-ghi">' . esc_html( $x ) . '</p>';
			continue;
		}
		$o .= '<li><span>' . ( ++$k ) . '</span>' . esc_html( $x ) . '</li>';
	}
	return $o ? '<div class="rtt-lt rtt-menu">' . ( $tieu ? '<h3>' . esc_html( $tieu ) . '</h3>' : '' ) . ( $dan ? '<p class="rtt-menu-dan">' . esc_html( $dan ) . '</p>' : '' ) . '<ol class="rtt-menu-o">' . $o . '</ol>' . $ghi . '</div>' : null;
}

/** Giờ đi – về = mốc giờ đầu và cuối của lịch trình (như mẫu «07:30 – 18:30»). */
function rooty_tnd_gio_html( $html ) {
	preg_match_all( '#class="rtt-moc"><strong>(\d{1,2}:\d{2})(?:\s*[–-]\s*(\d{1,2}:\d{2}))?#u', $html, $g, PREG_SET_ORDER );
	if ( count( $g ) < 2 ) {
		return '';
	}
	$cuoi = end( $g );
	return $g[0][1] . ' – ' . ( ! empty( $cuoi[2] ) ? $cuoi[2] : $cuoi[1] );
}

/** Hai thẻ Bao gồm ✓ / Không bao gồm ✕ (chị Hân 22/12/2026: gọn lại cho mọi tour).
 *  - Thẻ Bao gồm: danh sách đầu = các hạng mục (đếm, xếp 2 cột); phần sau danh sách (ưu đãi, lưu ý, nơi dùng coupon…) vào ô phụ,
 *    danh sách ngắn trong ô phụ hiện dạng thẻ nhỏ.
 *  - Đoạn «Chú ý … Lễ, Tết» không phải hạng mục loại trừ → dải ghi chú dưới 2 thẻ.
 *  - 2 thẻ xếp chồng toàn chiều ngang, thẻ Không bao gồm thấp gọn. */
function rooty_tnd_the_doi( $ok, $no, $t_ok = '', $t_no = '' ) {
	$le  = '';
	$lay = function ( $h ) use ( &$le ) {
		return preg_replace_callback( '#<p[^>]*>(?:(?!</p>).)*?(?:chú ý|lễ,? tết)(?:(?!</p>).)*</p>#isu', function ( $m ) use ( &$le ) {
			$le .= str_replace( array( '❌', '✖' ), '', $m[0] );
			return '';
		}, $h );
	};
	// đoạn viết tay «– Xe, cano<br>– HDV…» (gạch đầu dòng bằng chữ) → danh sách thật để đếm và xếp cột
	$gach = function ( $h ) {
		return preg_replace_callback( '#<p[^>]*>((?:(?!</p>).)*<br\s*/?>(?:(?!</p>).)*)</p>#isu', function ( $m ) {
			$dong = array_values( array_filter( array_map( 'trim', preg_split( '#<br\s*/?>#i', $m[1] ) ), 'strlen' ) );
			$dau  = '';
			if ( $dong && ! preg_match( '/^[-–—•+*]/u', wp_strip_all_tags( $dong[0] ) ) ) {
				$dau = '<p>' . array_shift( $dong ) . '</p>';
			}
			if ( count( $dong ) < 2 ) {
				return $m[0];
			}
			foreach ( $dong as $k => $x ) {
				if ( ! preg_match( '/^[-–—•+*]\s*/u', wp_strip_all_tags( $x ) ) ) {
					return $m[0];
				}
				$dong[ $k ] = '<li>' . preg_replace( '/^((?:<[^>]+>)*)\s*[-–—•+*]\s*/u', '$1', $x ) . '</li>';
			}
			return $dau . '<ul>' . implode( '', $dong ) . '</ul>';
		}, $h );
	};
	$ok  = $gach( $lay( $ok ) );
	$no  = $gach( $lay( $no ) );
	$dem = 0;
	if ( preg_match( '#<ul[^>]*>.*?</ul>#is', $ok, $u, PREG_OFFSET_CAPTURE ) ) {
		$dem   = preg_match_all( '/<li[\s>]/i', $u[0][0] );
		$dau   = substr( $ok, 0, $u[0][1] ) . preg_replace( '#^<ul[^>]*>#i', '<ul class="rtt-ds2">', $u[0][0] );
		$sau   = substr( $ok, $u[0][1] + strlen( $u[0][0] ) );
		$sau   = preg_replace_callback( '#<ul[^>]*>(.*?)</ul>#is', function ( $m ) {
			preg_match_all( '#<li[^>]*>(.*?)</li>#is', $m[1], $li );
			foreach ( $li[1] as $x ) {
				if ( mb_strlen( trim( wp_strip_all_tags( $x ) ) ) > 30 ) {
					return $m[0];
				}
			}
			return '<ul class="rtt-chip">' . $m[1] . '</ul>';
		}, $sau );
		$ok    = $dau . ( trim( wp_strip_all_tags( $sau ) ) ? '<div class="rtt-bg-phu">' . $sau . '</div>' : '' );
	}
	$t_ok = $t_ok ?: '<p class="rtt-card-t"><span aria-hidden="true">✓</span> Dịch vụ bao gồm' . ( $dem ? ' <small class="rtt-dem">' . $dem . ' hạng mục</small>' : '' ) . '</p>';
	$t_no = $t_no ?: '<p class="rtt-card-t"><span aria-hidden="true">✕</span> Dịch vụ không bao gồm</p>';
	$co_no = '' !== trim( wp_strip_all_tags( $no ) );
	return '<div class="rtt-cards rtt-cards-bg"><div class="rtt-card rtt-card-ok">' . $t_ok . '<div class="rtt-rich">' . $ok . '</div></div>'
		. ( $co_no ? '<div class="rtt-card rtt-card-no">' . $t_no . '<div class="rtt-rich">' . $no . '</div></div>' : '' ) . '</div>'
		. ( $le ? '<div class="rtt-le">' . $le . '</div>' : '' );
}

/**
 * Mục «bao gồm» của theme → 2 thẻ như mẫu: phần trước khối đầu tiên có chữ «chưa / không bao gồm» = Bao gồm, từ khối đó trở đi = Không bao gồm.
 * Không thấy chữ đó → giữ một khối như cũ.
 */
function rooty_tnd_tach_bao_gom( $html ) {
	if ( ! preg_match( '/(chưa|không)\s+bao\s+gồm/iu', wp_strip_all_tags( $html ) ) || ! class_exists( 'DOMDocument' ) ) {
		return null;
	}
	$doc = new DOMDocument();
	libxml_use_internal_errors( true );
	$doc->loadHTML( '<?xml encoding="utf-8"?><div id="rtt-goc">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD );
	libxml_clear_errors();
	$goc = $doc->getElementById( 'rtt-goc' );
	if ( ! $goc ) {
		return null;
	}
	$hai = array( '', '' );
	$k   = 0;
	foreach ( iterator_to_array( $goc->childNodes ) as $n ) {
		if ( ! $k && preg_match( '/(chưa|không)\s+bao\s+gồm/iu', $n->textContent ) ) {
			$k = 1;
		}
		$hai[ $k ] .= $doc->saveHTML( $n );
	}
	return trim( wp_strip_all_tags( $hai[0] ) ) && trim( wp_strip_all_tags( $hai[1] ) ) ? $hai : null;
}

/**
 * Chiều cao theo chính sách trẻ em của tour (các dòng «Dưới 1m: Miễn phí», «Bé cao từ 1m đến 1.39m: Tính vé trẻ em», «Từ 1m4 trở lên: Tính 100% vé»
 * ở mục thường hoặc khối con của theme). Lấy nguyên chữ phần trước dấu «:» (bỏ «Bé cao» ở đầu), không tự đặt số. Không thấy → để trống.
 */
function rooty_tnd_chieu_cao( $muc ) {
	$cao = array( 'nl' => '', 'te' => '', 'free' => '' );
	$chu = '';
	foreach ( $muc as $m ) {
		$chu .= (string) ( $m['normal_list_desc_single_product'] ?? '' );
		foreach ( (array) ( $m['faqs_list_desc_single_product'] ?? array() ) as $b ) {
			$chu .= is_array( $b ) ? (string) ( $b['desc_faqs_list_desc_single_product'] ?? '' ) : '';
		}
	}
	preg_match_all( '/<li[^>]*>(.*?)<\/li>/is', $chu, $li );
	foreach ( $li[1] as $x ) {
		$x = trim( html_entity_decode( wp_strip_all_tags( $x ), ENT_QUOTES, 'UTF-8' ) );
		$x = preg_replace( '/^[^\d:]{2,40}:\s*(?=[^:]*\d\s*m[^:]*:)/u', '', $x ); // «Chính sách trẻ em: Bé cao dưới 1m: …»
		if ( ! preg_match( '/^(.{2,30}?\d\s*m.{0,20}?):\s*(.+)$/u', $x, $p ) ) {
			continue;
		}
		$sau = mb_strtolower( $p[2] );
		$k   = false !== mb_strpos( $sau, 'miễn phí' ) ? 'free' : ( false !== mb_strpos( $sau, 'trẻ em' ) ? 'te' : ( preg_match( '/100\s*%|người lớn/u', $sau ) ? 'nl' : '' ) );
		if ( $k && '' === $cao[ $k ] ) {
			$v         = trim( preg_replace( '/^bé\s+cao\s+/iu', '', trim( $p[1] ) ) );
			$cao[ $k ] = mb_strtoupper( mb_substr( $v, 0, 1 ) ) . mb_substr( $v, 1 );
		}
	}
	return $cao;
}

/* ===================================================================================================
 * Bảng giá đặt tour trong ngày (chị Hân 21/12/2026) — khung CMS + bộ tính giá dùng chung cho trang và máy chủ.
 * Số liệu: wiki KHU 01 · 02.1–02.8 (giá bán, đọc 21/12/2026), nạp bằng nút ở «Sản phẩm › Cài đặt tour trong ngày».
 * - Tour ghép: giá gói theme (+ «Giá theo ngày đi», − ưu đãi nhóm #87044) + phụ thu đón / hành lý / Seawalker − tự túc / bữa ăn.
 * - Tour riêng: giá theo bậc số vé (trẻ em = 1/2 vé), tối thiểu N khách, giảm % theo wiki, + vé đi kèm, phụ thu đón theo loại xe, HDV.
 * - Khách cũ: chỉ ghi nhận SĐT vào đơn để CSKH xác nhận (chị chốt 21/12/2026), không trừ tiền online.
 * Máy chủ tính lại từ CMS sau khi theme tạo đơn; không dùng số tiền trình duyệt gửi.
 * =================================================================================================== */

/** Tour đã bật giao diện mới cho khách (ô «Bật giao diện mới cho khách», tab ①) — chị Hân 22/12/2026 bật trước 2 tour. */
function rooty_tnd_bat( $id ) {
	return function_exists( 'get_field' ) && (bool) get_field( 'rt_bt_bat', rooty_tnd_vi( $id ) );
}

function rooty_tnd_vi( $id ) {
	$vi = (int) apply_filters( 'wpml_object_id', (int) $id, 'product', true, 'vi' );
	return $vi ?: (int) $id;
}

add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	$f   = function ( $n, $l, $t, $x = array() ) {
		return array_merge( array( 'key' => 'field_rtbt_' . $n, 'name' => 'rt_bt_' . $n, 'label' => $l, 'type' => $t ), $x );
	};
	$s   = function ( $p, $n, $l, $t, $x = array() ) {
		return array_merge( array( 'key' => 'field_rtbt_' . $p . '_' . $n, 'name' => $n, 'label' => $l, 'type' => $t ), $x );
	};
	$w   = function ( $x ) {
		return array( 'wrapper' => array( 'width' => (string) $x ) );
	};
	$tab = function ( $n, $l ) {
		return array( 'key' => 'field_rtbt_tab_' . $n, 'label' => $l, 'name' => '', 'type' => 'tab', 'placement' => 'top' );
	};
	acf_add_local_field_group( array(
		'key'        => 'group_rtbt',
		'title'      => 'Rooty · Tour trong ngày (giao diện mới)',
		'menu_order' => 0,
		'position'   => 'acf_after_title',
		'location'   => array( array( array( 'param' => 'post_taxonomy', 'operator' => '==', 'value' => 'product_cat:tour-trong-ngay' ) ) ),
		'fields'     => array(
			$tab( 'chung', '① Gói & bảng giá' ),
			$f( 'bat', 'Bật giao diện mới cho khách', 'true_false', array( 'ui' => 1, 'instructions' => 'Bật: khách mở trang tour thấy giao diện mới (đặt + thanh toán trên giao diện mới). Tắt: khách thấy giao diện cũ; xem thử giao diện mới bằng nút «Xem thử» (?giao_dien=moi). Chỉ bản tiếng Việt.' ) ),
			array( 'key' => 'field_rtbt_goi_o', 'label' => '', 'name' => '', 'type' => 'message', 'esc_html' => 0, 'message' => '<div class="rtt-cms-ghi">Gói dịch vụ (tên + giá thường) và giá theo ngày / tháng / mùa của tour ghép nhập ở đây — trang đang bán (giao diện cũ) và giao diện mới cùng dùng. Đợt lễ Tết cho nhiều tour cùng lúc: «Sản phẩm › Phụ thu lễ Tết (vé + tour)». Giờ chốt đặt, loại xe, trải nghiệm, vùng đón: «Sản phẩm › Cài đặt tour trong ngày». <a id="rtt-cms-xem" target="_blank" rel="noopener">Xem thử giao diện mới ↗</a></div><div id="rtt-cms-goi"></div><div id="rtt-cms-gnd"></div>' ),
			$f( 'ma_ghep', 'Mã tour ghép (nội bộ, không hiện trên trang)', 'text', $w( 25 ) + array( 'placeholder' => 'G4' ) ),
			$f( 'ma_rieng', 'Mã tour riêng (nội bộ, không hiện trên trang)', 'text', $w( 25 ) + array( 'placeholder' => 'V4' ) ),
			$f( 'vat', 'Ghi chú VAT (hiện ở bảng giá tour riêng)', 'text', $w( 50 ) + array( 'placeholder' => 'Đã gồm VAT 8%' ) ),
			$f( 'uu_dai', 'Dòng ưu đãi tour ghép (hiện dưới nút chọn gói)', 'text', $w( 50 ) + array( 'placeholder' => 'Vé 1–4 giảm 100k/vé · Từ vé thứ 5 giảm 150k/vé' ) ),
			$f( 'huy', 'Dòng huỷ dưới nút thanh toán', 'text', $w( 50 ) + array( 'placeholder' => 'Hủy miễn phí trước 22h00 ngày trước ngày đi' ) ),
			$f( 'b2c', 'Ưu đãi B2C / khách · giá gạch = giá bán tour ghép + mức này (0 = không gạch)', 'number', $w( 25 ) + array( 'instructions' => 'Theo 01.1 mục 4.' ) ),
			$f( 'b2c_den', 'Ưu đãi B2C + ưu đãi nhóm áp đến hết ngày đi', 'date_picker', $w( 25 ) + array( 'display_format' => 'd/m/Y', 'return_format' => 'Y-m-d', 'instructions' => 'Trống = luôn áp. Ngày đi sau mốc này bán đúng giá niêm yết (vd G4 / G2: 01/01/2027 → từ 02/01/2027 bán 900.000 / 1.650.000, không gạch giá, không giảm nhóm).' ) ),
			$tab( 'rieng', '② Tour riêng (VIP)' ),
			$f( 'rieng_bat', 'Cho đặt + thanh toán tour riêng online', 'true_false', $w( 25 ) + array( 'ui' => 1 ) ),
			$f( 'rieng_min', 'Số khách tối thiểu', 'number', $w( 25 ) + array( 'instructions' => 'Đoàn ít hơn trả bằng tổng tiền mức tối thiểu.' ) ),
			$f( 'rieng_giam', 'Giảm % tour riêng', 'select', $w( 25 ) + array( 'choices' => array( 'khong' => 'Không giảm', 'tu10' => 'Giảm từ 10 vé', 'luon' => 'Luôn giảm' ) ) ),
			$f( 'rieng_giam_pt', 'Mức giảm (%)', 'number', $w( 25 ) ),
			$f( 'rieng_bac', 'Bậc giá tour riêng theo số vé (trẻ em 1m–1m4 = 1/2 vé)', 'repeater', array(
				'layout'     => 'table',
				'sub_fields' => array(
					$s( 'rieng_bac', 'tu', 'Từ (vé)', 'number' ),
					$s( 'rieng_bac', 'den', 'Đến (vé) · trống = trở lên', 'number' ),
					$s( 'rieng_bac', 'nl', 'Giá / khách (0 = điều hành báo giá)', 'number' ),
					$s( 'rieng_bac', 'te', 'Giá trẻ em / khách · trống = 1/2', 'number' ),
				),
			) ),
			$f( 've_ten', 'Vé đi kèm tour riêng (tên)', 'text', $w( 40 ) ),
			$f( 've_nl', 'Vé đi kèm · người lớn', 'number', $w( 20 ) ),
			$f( 've_te', 'Vé đi kèm · trẻ em', 'number', $w( 20 ) ),
			$f( 've_tu_chon', 'Vé đi kèm do khách chọn', 'true_false', $w( 20 ) + array( 'ui' => 1 ) ),
			$f( 'gia_ngay', 'Giá tour riêng theo ngày / mùa / lễ (cộng / trừ trên bảng giá theo số khách)', 'repeater', array(
				'layout'       => 'table',
				'button_label' => 'Thêm khoảng ngày',
				'instructions' => 'Tour riêng tính giá theo số khách nên theo ngày chỉ cộng / trừ: % hoặc số tiền mỗi khách (số âm = giảm). Dòng trên được ưu tiên. Đợt lễ Tết áp hàng loạt ở «Sản phẩm › Phụ thu lễ Tết (vé + tour)» tự ghi vào đây.',
				'sub_fields'   => array(
					$s( 'gia_ngay', 'tu', 'Từ ngày', 'date_picker', array( 'display_format' => 'd/m/Y', 'return_format' => 'Y-m-d' ) ),
					$s( 'gia_ngay', 'den', 'Đến ngày (trống = 1 ngày)', 'date_picker', array( 'display_format' => 'd/m/Y', 'return_format' => 'Y-m-d' ) ),
					$s( 'gia_ngay', 'kieu', 'Kiểu', 'select', array( 'choices' => array( 'pt' => 'Cộng / trừ %', 'cong' => 'Cộng / trừ tiền mỗi khách' ) ) ),
					$s( 'gia_ngay', 'nl', 'Mức (% hoặc đ / người lớn)', 'number' ),
					$s( 'gia_ngay', 'te', 'Trẻ em (đ, chỉ kiểu tiền · trống = 0)', 'number' ),
					$s( 'gia_ngay', 'ghi', 'Ghi chú hiện cho khách', 'text' ),
				),
			) ),
			$tab( 'don', '③ Điểm đón & dịch vụ' ),
			$f( 'don_mien_phi', 'Tour ghép miễn phí đưa đón mọi khu vực', 'true_false', $w( 33 ) + array( 'ui' => 1 ) ),
			$f( 'tu_tuc', 'Tour ghép · khách tự túc giảm (đ / khách) · 0 = không cho chọn', 'number', $w( 33 ) ),
			$f( 'hanh_ly', 'Tour ghép · hành lý chiếm ghế (đ / ghế)', 'number', $w( 33 ) ),
			$f( 'don', 'Phụ thu đón ngoài khu vực · tour ghép', 'repeater', array(
				'layout'       => 'table',
				'instructions' => 'Mức theo nhóm khách; -1 = tour ghép không đón ở khu vực này. «Theo khách» (nếu có) thay mức nhóm, dạng 1-2:100000,3-4:50000 (đ / khách theo cỡ nhóm). Khu vực trung tâm luôn miễn phí.',
				'sub_fields'   => array(
					$s( 'don', 'ten', 'Khu vực', 'text' ),
					$s( 'don', 'muc', 'Mức / nhóm', 'number' ),
					$s( 'don', 'bac', 'Theo khách', 'text' ),
				),
			) ),
			$f( 'don_rieng', 'Phụ thu đón / điểm ngoài lịch trình · tour riêng (đ / xe; -1 = liên hệ vận hành)', 'repeater', array(
				'layout'     => 'table',
				'sub_fields' => array(
					$s( 'don_rieng', 'ten', 'Khu vực / điểm', 'text' ),
					$s( 'don_rieng', 'x7', 'Xe 7', 'number' ),
					$s( 'don_rieng', 'x16', 'Xe 16', 'number' ),
					$s( 'don_rieng', 'x29', 'Xe 29', 'number' ),
					$s( 'don_rieng', 'x34', 'Xe 34', 'number' ),
					$s( 'don_rieng', 'x45', 'Xe 45', 'number' ),
				),
			) ),
			$f( 'khong_xe', 'Tour riêng · cho chọn «không dùng xe» (giảm theo loại xe ở Cài đặt)', 'true_false', $w( 50 ) + array( 'ui' => 1 ) ),
			array( 'key' => 'field_rtbt_dv_ghi', 'label' => 'Dịch vụ', 'name' => '', 'type' => 'message', 'message' => 'Bữa ăn, hướng dẫn viên, trải nghiệm mở rộng.' ),
			$f( 'an_ten', 'Bữa ăn được giảm khi không dùng (tên)', 'text', $w( 25 ) + array( 'placeholder' => 'bữa trưa' ) ),
			$f( 'an_nl', 'Giảm · người lớn (đ / khách) · trống = không có mục này', 'number', $w( 25 ) ),
			$f( 'an_te', 'Giảm · trẻ em · trống = như người lớn', 'number', $w( 25 ) ),
			$f( 'an_rieng', 'Giảm · tour riêng (nếu khác)', 'number', $w( 25 ) ),
			$f( 'hdv', 'Phụ thu HDV ngoại ngữ · tour riêng (đ / ngày)', 'repeater', array(
				'layout'     => 'table',
				'sub_fields' => array( $s( 'hdv', 'ten', 'Ngôn ngữ', 'text' ), $s( 'hdv', 'muc', 'Phụ thu', 'number' ) ),
			) ),
			$f( 'khong_hdv', 'Tour riêng · không dùng HDV giảm (đ / đoàn) · 0 = không cho chọn', 'number', $w( 50 ) ),
			$f( 'seawalker', 'Bán kèm trải nghiệm mở rộng (danh sách ở «Cài đặt tour trong ngày»)', 'true_false', $w( 50 ) + array( 'ui' => 1 ) ),
			$tab( 'noidung', '④ Nội dung trang tour' ),
			$f( 'phan', 'Khối nào hiện ở phần nào (máy tự ghi từ ô «Hiện ở phần» của từng khối)', 'textarea', array( 'rows' => 2 ) ),
			$f( 'h2_ten', 'Tên ngắn của tour dùng trong tiêu đề H2 các phần', 'text', $w( 40 ) + array( 'placeholder' => 'vd: tour 3 đảo Phú Quốc', 'instructions' => 'Trống = tự lấy phần đầu tên tour (trước dấu «–»). Viết thường như giữa câu.' ) ),
			$f( 'h2_1', 'Tiêu đề H2 Phần 1 · Giới thiệu', 'text', $w( 60 ) + array( 'placeholder' => '[Tên ngắn] có gì nổi bật? (trống = tự ghép)' ) ),
			array( 'key' => 'field_rtbt_nd_o', 'label' => '', 'name' => '', 'type' => 'message', 'esc_html' => 0, 'message' => '<div class="rtt-cms-ghi">Sắp theo đúng Phần 1 – 4 trên trang tour. Giao diện cũ và mới cùng đọc các ô này.</div><div id="rtt-cms-nd"></div>' ),
		),
	) );
	if ( function_exists( 'acf_add_options_sub_page' ) ) {
		acf_add_options_sub_page( array(
			'page_title'  => 'Cài đặt đặt tour trong ngày',
			'menu_title'  => 'Cài đặt tour trong ngày',
			'menu_slug'   => 'rooty-tnd-cai-dat',
			'parent_slug' => 'edit.php?post_type=product',
			'capability'  => 'manage_woocommerce',
		) );
	}
	$o = function ( $n, $l, $t, $x = array() ) {
		return array_merge( array( 'key' => 'field_rttnd_' . $n, 'name' => 'rt_tnd_' . $n, 'label' => $l, 'type' => $t ), $x );
	};
	$q = function ( $p, $n, $l, $t ) {
		return array( 'key' => 'field_rttnd_' . $p . '_' . $n, 'name' => $n, 'label' => $l, 'type' => $t );
	};
	acf_add_local_field_group( array(
		'key'      => 'group_rttnd',
		'title'    => 'Khung thanh toán tour trong ngày',
		'location' => array( array( array( 'param' => 'options_page', 'operator' => '==', 'value' => 'rooty-tnd-cai-dat' ) ) ),
		'fields'   => array(
			$o( 'xe', 'Loại xe tour riêng theo số khách (phụ thu đón theo xe, giảm khi không dùng xe)', 'repeater', array(
				'layout'     => 'table',
				'sub_fields' => array( $q( 'xe', 'cho', 'Xe (chỗ)', 'number' ), $q( 'xe', 'den', 'Đến (khách)', 'number' ), $q( 'xe', 'giam', 'Không dùng xe giảm (đ / tour)', 'number' ) ),
			) ),
			$o( 'chot_gio', 'Giờ chốt đặt online (giờ Việt Nam, 0–23)', 'number', array( 'default_value' => 15, 'min' => 0, 'max' => 23, 'wrapper' => array( 'width' => '50' ), 'instructions' => 'Vd 15 = phải đặt trước 15:00. Chỉ dùng để khoá ngày, không hiện giờ chốt ra ngoài.' ) ),
			$o( 'chot_ngay', 'Số ngày phải đặt trước ngày đi', 'number', array( 'default_value' => 1, 'min' => 0, 'max' => 30, 'wrapper' => array( 'width' => '50' ), 'instructions' => 'Vd 1 + 15 giờ: đi ngày 22 phải đặt trước 15:00 ngày 21. Ngày bị khoá: khách thấy «không còn nhận đặt online, chọn ngày khác hoặc gọi hotline».' ) ),
			$o( 'vung', 'Vùng đón trên bản đồ (khách gõ địa chỉ / kéo ghim → tự nhận vùng → phụ thu theo bảng «Điểm đón» của từng tour)', 'repeater', array(
				'layout'       => 'table',
				'instructions' => 'Vẽ / sửa vùng trên bản đồ bên dưới. «Khớp tên điểm đón»: chữ có trong tên dòng điểm đón của tour (cách nhau dấu ;), vd «Cửa Cạn». Chỉ các vùng khớp dòng điểm đón có tiền trong bảng của tour mới phụ thu; điểm ngoài mọi vùng = không phụ thu (0đ). Dòng «liên hệ» → khách thấy «Vận hành sẽ xác nhận phụ thu qua Zalo».',
				'sub_fields'   => array(
					$q( 'vung', 'ten', 'Tên vùng', 'text' ), $q( 'vung', 'khop', 'Khớp tên điểm đón (;)', 'text' ), $q( 'vung', 'mien_phi', 'Miễn phụ thu (1 = có)', 'number' ),
					$q( 'vung', 'poly', 'Toạ độ vùng (JSON [[vĩ độ, kinh độ], …] – vẽ trên bản đồ)', 'textarea' ),
				),
			) ),
			$o( 'seawalker', 'Trải nghiệm mở rộng bán kèm tour (wiki 04.3 · OCEAN, giá niêm yết)', 'repeater', array(
				'layout'     => 'table',
				'sub_fields' => array(
					$q( 'seawalker', 'nhom', 'Nhóm (vd Lặn biển / Thể thao biển)', 'text' ), $q( 'seawalker', 'ten', 'Dịch vụ', 'text' ), $q( 'seawalker', 'mo_ta', 'Mô tả ngắn', 'text' ),
					$q( 'seawalker', 'gia', 'Giá', 'number' ), $q( 'seawalker', 'dv', 'Tính theo (khách / lượt)', 'text' ), $q( 'seawalker', 'goc', 'Giá gạch (nếu có)', 'number' ),
				),
			) ),
		),
	) );
} );

/** Số nguyên từ ô CMS; '' giữ nguyên rỗng khi $rong. */
function rooty_tnd_so( $v, $rong = false ) {
	if ( $rong && ( null === $v || '' === $v ) ) {
		return '';
	}
	return (int) round( (float) $v );
}

/** Cấu hình bảng giá của tour (đọc từ bản tiếng Việt). null = tour chưa có bảng giá. */
function rooty_tnd_cfg( $pid ) {
	static $c = array();
	$vi = rooty_tnd_vi( $pid );
	if ( isset( $c[ $vi ] ) ) {
		return $c[ $vi ];
	}
	$g = function ( $k ) use ( $vi ) {
		return get_field( 'rt_bt_' . $k, $vi );
	};
	$bac = array();
	foreach ( (array) $g( 'rieng_bac' ) as $r ) {
		if ( is_array( $r ) && (int) ( $r['tu'] ?? 0 ) > 0 ) {
			$bac[] = array( 'tu' => (int) $r['tu'], 'den' => rooty_tnd_so( $r['den'] ?? '', true ), 'nl' => rooty_tnd_so( $r['nl'] ?? 0 ), 'te' => rooty_tnd_so( $r['te'] ?? '', true ) );
		}
	}
	usort( $bac, function ( $a, $b ) { return $a['tu'] <=> $b['tu']; } );
	$don = array();
	foreach ( (array) $g( 'don' ) as $r ) {
		if ( is_array( $r ) && '' !== trim( (string) ( $r['ten'] ?? '' ) ) ) {
			$don[] = array( 'ten' => trim( $r['ten'] ), 'muc' => rooty_tnd_so( $r['muc'] ?? 0 ), 'bac' => trim( (string) ( $r['bac'] ?? '' ) ) );
		}
	}
	$dr = array();
	foreach ( (array) $g( 'don_rieng' ) as $r ) {
		if ( is_array( $r ) && '' !== trim( (string) ( $r['ten'] ?? '' ) ) ) {
			$x = array( 'ten' => trim( $r['ten'] ) );
			foreach ( array( 7, 16, 29, 34, 45 ) as $ch ) {
				$x[ 'x' . $ch ] = rooty_tnd_so( $r[ 'x' . $ch ] ?? -1, true );
			}
			$dr[] = $x;
		}
	}
	$hdv = array();
	foreach ( (array) $g( 'hdv' ) as $r ) {
		if ( is_array( $r ) && '' !== trim( (string) ( $r['ten'] ?? '' ) ) ) {
			$hdv[] = array( 'ten' => trim( $r['ten'] ), 'muc' => rooty_tnd_so( $r['muc'] ?? 0 ) );
		}
	}
	$cfg = array(
		'ma_ghep' => trim( (string) $g( 'ma_ghep' ) ), 'ma_rieng' => trim( (string) $g( 'ma_rieng' ) ), 'vat' => trim( (string) $g( 'vat' ) ),
		'uu_dai' => trim( (string) $g( 'uu_dai' ) ), 'huy' => trim( (string) $g( 'huy' ) ), 'b2c' => rooty_tnd_so( $g( 'b2c' ) ), 'b2c_den' => (string) $g( 'b2c_den' ),
		'rieng_bat' => (bool) $g( 'rieng_bat' ) && $bac, 'rieng_min' => max( 1, (int) $g( 'rieng_min' ) ), 'rieng_giam' => (string) ( $g( 'rieng_giam' ) ?: 'khong' ),
		'rieng_giam_pt' => (float) $g( 'rieng_giam_pt' ), 'rieng_bac' => $bac,
		've_ten' => trim( (string) $g( 've_ten' ) ), 've_nl' => rooty_tnd_so( $g( 've_nl' ) ), 've_te' => rooty_tnd_so( $g( 've_te' ) ), 've_tu_chon' => (bool) $g( 've_tu_chon' ),
		'don_mien_phi' => (bool) $g( 'don_mien_phi' ), 'tu_tuc' => rooty_tnd_so( $g( 'tu_tuc' ) ), 'hanh_ly' => rooty_tnd_so( $g( 'hanh_ly' ) ),
		'don' => $don, 'don_rieng' => $dr, 'khong_xe' => (bool) $g( 'khong_xe' ),
		'an_ten' => trim( (string) $g( 'an_ten' ) ), 'an_nl' => rooty_tnd_so( $g( 'an_nl' ), true ), 'an_te' => rooty_tnd_so( $g( 'an_te' ), true ), 'an_rieng' => rooty_tnd_so( $g( 'an_rieng' ), true ),
		'hdv' => $hdv, 'khong_hdv' => rooty_tnd_so( $g( 'khong_hdv' ) ), 'seawalker' => (bool) $g( 'seawalker' ),
		'gia_ngay' => rooty_tnd_doc_gia( $g( 'gia_ngay' ), false ),
	);
	$co = $cfg['ma_ghep'] || $bac || $don || $cfg['hanh_ly'] || '' !== $cfg['an_nl'];
	return $c[ $vi ] = $co ? $cfg : null;
}

/** Cài đặt chung: tỷ giá, loại xe, Seawalker. */
function rooty_tnd_opt() {
	static $o = null;
	if ( null !== $o ) {
		return $o;
	}
	$o = array( 'ty_gia' => array(), 'xe' => array(), 'seawalker' => array(), 'vung' => array() );
	foreach ( (array) get_field( 'rt_tnd_vung', 'option' ) as $r ) {
		$p = is_array( $r ) ? json_decode( (string) ( $r['poly'] ?? '' ), true ) : null;
		if ( is_array( $p ) && count( $p ) >= 3 && trim( (string) ( $r['ten'] ?? '' ) ) ) {
			$o['vung'][] = array(
				'ten'  => trim( $r['ten'] ),
				'khop' => array_values( array_filter( array_map( 'trim', explode( ';', (string) ( $r['khop'] ?? '' ) ) ) ) ),
				'mp'   => (bool) (int) ( $r['mien_phi'] ?? 0 ),
				'poly' => array_values( array_map( function ( $x ) { return array( round( (float) $x[0], 6 ), round( (float) $x[1], 6 ) ); }, array_filter( $p, function ( $x ) { return is_array( $x ) && 2 === count( $x ); } ) ) ),
			);
		}
	}
	if ( ! function_exists( 'get_field' ) ) {
		return $o;
	}
	// Tỷ giá: dùng chung trang «Cài đặt tiền tệ» của theme (ACF g_curr_list: 1 VNĐ = x ngoại tệ), không nhập lại
	foreach ( (array) get_field( 'g_curr_list', 'option' ) as $ma => $x ) {
		if ( is_string( $ma ) && (float) $x > 0 ) {
			$o['ty_gia'][] = array( 'ma' => strtoupper( $ma ), 'vnd' => 1 / (float) $x );
		}
	}
	foreach ( (array) get_field( 'rt_tnd_xe', 'option' ) as $r ) {
		if ( is_array( $r ) && (int) ( $r['cho'] ?? 0 ) > 0 ) {
			$o['xe'][] = array( 'cho' => (int) $r['cho'], 'den' => (int) ( $r['den'] ?? 0 ) ?: 999, 'giam' => rooty_tnd_so( $r['giam'] ?? 0 ) );
		}
	}
	usort( $o['xe'], function ( $a, $b ) { return $a['den'] <=> $b['den']; } );
	foreach ( (array) get_field( 'rt_tnd_seawalker', 'option' ) as $r ) {
		if ( is_array( $r ) && trim( (string) ( $r['ten'] ?? '' ) ) && (int) ( $r['gia'] ?? 0 ) > 0 ) {
			$o['seawalker'][] = array(
				'nhom' => trim( (string) ( $r['nhom'] ?? '' ) ), 'ten' => trim( $r['ten'] ), 'mo_ta' => trim( (string) ( $r['mo_ta'] ?? '' ) ),
				'gia' => rooty_tnd_so( $r['gia'] ), 'dv' => trim( (string) ( $r['dv'] ?? '' ) ) ?: 'khách', 'goc' => rooty_tnd_so( $r['goc'] ?? 0 ),
			);
		}
	}
	$g             = get_field( 'rt_tnd_chot_gio', 'option' );
	$n             = get_field( 'rt_tnd_chot_ngay', 'option' );
	$o['chot_gio']  = '' === (string) $g || null === $g ? 15 : max( 0, min( 23, (int) $g ) );
	$o['chot_ngay'] = '' === (string) $n || null === $n ? 1 : max( 0, min( 30, (int) $n ) );
	return $o;
}

/** Dòng giá theo ngày / tháng từ CMS → mảng gọn (bỏ dòng thiếu dữ liệu). */
function rooty_tnd_doc_gia( $rows, $thang ) {
	$out = array();
	foreach ( (array) $rows as $r ) {
		if ( ! is_array( $r ) || '' === (string) ( $r['nl'] ?? '' ) || ( $thang ? empty( $r['thang'] ) : empty( $r['tu'] ) ) ) {
			continue;
		}
		$x = array( 'kieu' => (string) ( ( $r['kieu'] ?? '' ) ?: 'pt' ), 'nl' => (int) $r['nl'], 'te' => '' === (string) ( $r['te'] ?? '' ) ? '' : (int) $r['te'], 'ghi' => trim( (string) ( $r['ghi'] ?? '' ) ) );
		if ( $thang ) {
			$x['thang'] = (int) $r['thang'];
			$x['nam']   = (int) ( $r['nam'] ?? 0 );
		} else {
			$x['tu']  = (string) $r['tu'];
			$x['den'] = (string) ( ( $r['den'] ?? '' ) ?: $r['tu'] );
		}
		$out[] = $x;
	}
	return $out;
}

/** «Cộng / trừ tiền» (ô trẻ em trống = 0) hoặc «%» (ô người lớn là %, áp cả trẻ em), làm tròn 1.000 đ. */
function rooty_tnd_dieu_chinh( $gia, $qt, $muc ) {
	if ( 'pt' === $qt['kieu'] ) {
		return $gia > 0 ? max( 0, (int) ( round( $gia * ( 100 + $qt['nl'] ) / 100 / 1000 ) * 1000 ) ) : 0;
	}
	return max( 0, $gia + (int) $muc );
}

/** Giá tour riêng theo ngày (tab Tour riêng): dòng trên cùng khớp ngày đi; null = không có. Tour ghép theo ngày dùng «Giá theo ngày đi». */
function rooty_tnd_quy_tac( $cfg, $ngay ) {
	foreach ( $ngay ? $cfg['gia_ngay'] : array() as $r ) {
		if ( 'gia' !== $r['kieu'] && $ngay >= $r['tu'] && $ngay <= $r['den'] ) {
			return $r;
		}
	}
	return null;
}

/** Ngày đi sớm nhất còn nhận đặt online (giờ Việt Nam): đi ngày D phải đặt trước «giờ chốt» của ngày D − «số ngày». */
function rooty_tnd_ngay_som() {
	$o   = rooty_tnd_opt();
	$now = new DateTime( 'now', new DateTimeZone( 'Asia/Ho_Chi_Minh' ) );
	$som = ( clone $now )->setTime( 0, 0 )->modify( '+' . ( $o['chot_ngay'] + ( (int) $now->format( 'G' ) >= $o['chot_gio'] ? 1 : 0 ) ) . ' day' );
	return $som->format( 'Y-m-d' );
}

function rooty_tnd_la_ghep( $ten ) {
	return (bool) preg_match( '/gh[eé]p|join|shared|group/iu', wp_strip_all_tags( (string) $ten ) );
}

/** Loại xe theo tổng số người trên xe. */
function rooty_tnd_xe( $nguoi ) {
	foreach ( rooty_tnd_opt()['xe'] as $x ) {
		if ( $nguoi <= $x['den'] ) {
			return $x;
		}
	}
	return null;
}

/** «1-2:100000,3-4:50000» → mức theo cỡ nhóm. */
function rooty_tnd_theo_bac( $s, $n ) {
	foreach ( explode( ',', (string) $s ) as $p ) {
		if ( preg_match( '/^\s*(\d+)\s*-\s*(\d+)\s*:\s*(\d+)/', $p, $m ) && $n >= (int) $m[1] && $n <= (int) $m[2] ) {
			return (int) $m[3];
		}
	}
	return null;
}

/** Lựa chọn của khách (cookie rtt_chon do trang tour mới đặt ngay trước khi tạo đơn) — chỉ nhận số / chuỗi ngắn. */
function rooty_tnd_chon_cookie( $pid ) {
	$c = json_decode( wp_unslash( (string) ( $_COOKIE['rtt_chon'] ?? '' ) ), true );
	if ( ! is_array( $c ) || rooty_tnd_vi( (int) ( $c['pid'] ?? 0 ) ) !== rooty_tnd_vi( $pid ) ) {
		return null;
	}
	$sw = array();
	foreach ( (array) ( $c['sw'] ?? array() ) as $k => $v ) {
		$sw[ (int) $k ] = max( 0, min( 50, (int) $v ) );
	}
	return array(
		'don' => (int) ( $c['don'] ?? -1 ), 'hl' => max( 0, min( 20, (int) ( $c['hl'] ?? 0 ) ) ), 'an' => ! empty( $c['an'] ), 'hdv' => (int) ( $c['hdv'] ?? -1 ),
		've' => ! empty( $c['ve'] ), 'eb' => max( 0, min( 50, (int) ( $c['eb'] ?? 0 ) ) ), 'sw' => $sw,
		'cu' => substr( preg_replace( '/[^0-9+ .()-]/', '', (string) ( $c['cu'] ?? '' ) ), 0, 20 ),
		'tra' => (int) ( $c['tra'] ?? -9 ), 'dlat' => rooty_tnd_toa( $c['dlat'] ?? null, 9.8, 10.5 ), 'dlng' => rooty_tnd_toa( $c['dlng'] ?? null, 103.8, 104.15 ),
		'tlat' => rooty_tnd_toa( $c['tlat'] ?? null, 9.8, 10.5 ), 'tlng' => rooty_tnd_toa( $c['tlng'] ?? null, 103.8, 104.15 ),
	);
}

/** Toạ độ hợp lệ trong khung đảo Phú Quốc, ngoài khung → null. */
function rooty_tnd_toa( $v, $min, $max ) {
	return is_numeric( $v ) && (float) $v >= $min && (float) $v <= $max ? (float) $v : null;
}

/** Điểm (vĩ độ, kinh độ) nằm trong đa giác [[lat, lng], …] (tia cắt). */
function rooty_tnd_trong( $lat, $lng, $p ) {
	$c = false;
	for ( $i = 0, $j = count( $p ) - 1; $i < count( $p ); $j = $i++ ) {
		if ( ( $p[ $i ][0] > $lat ) !== ( $p[ $j ][0] > $lat ) && $lng < ( $p[ $j ][1] - $p[ $i ][1] ) * ( $lat - $p[ $i ][0] ) / ( $p[ $j ][0] - $p[ $i ][0] ) + $p[ $i ][1] ) {
			$c = ! $c;
		}
	}
	return $c;
}

/**
 * Máy chủ tự xác định điểm đón từ toạ độ (không tin lựa chọn trình duyệt khi có toạ độ):
 * -1 = không phụ thu (vùng miễn phụ thu, ngoài mọi vùng, vùng không khớp dòng nào – chị Hân 21/12/2026: chỉ các khu có tiền trong bảng mới phụ thu)
 * · k = dòng điểm đón thứ k của tour · -3 = dòng «liên hệ» → Vận hành xác nhận qua Zalo · -2 = tự túc (giữ nguyên).
 */
function rooty_tnd_diem( $cfg, $rieng, $c, $p, $mac ) {
	if ( -2 === $mac || null === ( $c[ $p . 'lat' ] ?? null ) || null === ( $c[ $p . 'lng' ] ?? null ) ) {
		return $mac;
	}
	foreach ( rooty_tnd_opt()['vung'] as $v ) {
		if ( ! rooty_tnd_trong( $c[ $p . 'lat' ], $c[ $p . 'lng' ], $v['poly'] ) ) {
			continue;
		}
		if ( $v['mp'] ) {
			return -1;
		}
		foreach ( $rieng ? $cfg['don_rieng'] : $cfg['don'] as $k => $d ) {
			foreach ( $v['khop'] as $w ) {
				if ( false !== mb_stripos( $d['ten'], $w ) ) {
					return ( ! $rieng && $d['muc'] < 0 ) ? -3 : $k;
				}
			}
		}
		return -1;
	}
	return -1;
}

/** Tên vùng chứa toạ độ (ghi vào đơn). */
function rooty_tnd_ten_vung( $lat, $lng ) {
	foreach ( rooty_tnd_opt()['vung'] as $v ) {
		if ( rooty_tnd_trong( $lat, $lng, $v['poly'] ) ) {
			return $v['ten'];
		}
	}
	return 'ngoài các vùng đã vẽ';
}

/**
 * Tính giá một lựa chọn (máy chủ). Trả về:
 * ok · loi · rieng · tour (tiền dòng tour) · phi [[tên, tiền]] · tong · ghi [ghi chú cho đơn] · don_gia_nl / don_gia_te (đơn giá tour để ghi đơn)
 */
function rooty_tnd_tinh( $pid, $ten_goi, $ngay, $nl, $te, $c ) {
	$cfg = rooty_tnd_cfg( $pid );
	$kq  = array( 'ok' => false, 'loi' => '', 'rieng' => false, 'tour' => 0, 'phi' => array(), 'tong' => 0, 'ghi' => array(), 'don_gia_nl' => 0, 'don_gia_te' => 0, 'dc' => false );
	if ( ! $cfg ) {
		$kq['loi'] = 'Tour chưa có bảng giá';
		return $kq;
	}
	$nl   = max( 0, (int) $nl );
	$te   = max( 0, (int) $te );
	$eb   = (int) ( $c['eb'] ?? 0 );
	$tien = function ( $n ) {
		return number_format( (float) $n, 0, ',', '.' ) . 'đ';
	};
	$kq['rieng'] = ! rooty_tnd_la_ghep( $ten_goi );
	if ( $kq['rieng'] ) {
		if ( ! $cfg['rieng_bat'] ) {
			$kq['loi'] = 'Tour riêng chưa mở đặt online';
			return $kq;
		}
		$ve  = $nl + $te / 2;
		$bv  = max( (int) floor( $ve ), $cfg['rieng_min'] ); // bậc theo số vé quy đổi, làm tròn xuống (NEED VERIFICATION); dưới mức tối thiểu dùng bậc tối thiểu
		$bac = null;
		foreach ( $cfg['rieng_bac'] as $b ) {
			if ( $bv >= $b['tu'] && ( '' === $b['den'] || 0 === $b['den'] || $bv <= $b['den'] ) ) {
				$bac = $b;
			}
		}
		if ( ! $bac || ! $bac['nl'] ) {
			$kq['loi'] = 'Số khách này cần điều hành báo giá';
			return $kq;
		}
		$g_nl = $bac['nl'];
		$g_te = '' !== $bac['te'] ? $bac['te'] : (int) round( $g_nl / 2 );
		$qt   = rooty_tnd_quy_tac( $cfg, $ngay );
		if ( $qt ) { // tour riêng: cộng / trừ % hoặc tiền mỗi khách theo ngày đi
			$g_nl = rooty_tnd_dieu_chinh( $g_nl, $qt, $qt['nl'] );
			$g_te = rooty_tnd_dieu_chinh( $g_te, $qt, $qt['te'] );
			$kq['ghi'][] = 'Giá theo ngày đi: ' . ( $qt['ghi'] ?: ( $qt['nl'] >= 0 ? '+' : '' ) . ( 'pt' === $qt['kieu'] ? $qt['nl'] . '%' : $tien( $qt['nl'] ) . '/khách' ) );
		}
		$tour = $ve < $cfg['rieng_min'] ? $g_nl * $cfg['rieng_min'] : $nl * $g_nl + $te * $g_te;
		$kq['ghi'][] = 'Tour riêng ' . $cfg['ma_rieng'] . ': bậc ' . $bv . ' vé · ' . $tien( $g_nl ) . '/khách' . ( $te ? ' · trẻ em ' . $tien( $g_te ) : '' ) . ( $ve < $cfg['rieng_min'] ? ' · tính mức tối thiểu ' . $cfg['rieng_min'] . ' khách' : '' );
		if ( $cfg['rieng_giam_pt'] > 0 && ( 'luon' === $cfg['rieng_giam'] || ( 'tu10' === $cfg['rieng_giam'] && $ve >= 10 ) ) ) {
			$gg    = (int) ( round( $tour * $cfg['rieng_giam_pt'] / 100 / 1000 ) * 1000 );
			$tour -= $gg;
			$kq['ghi'][] = 'Ưu đãi tour riêng −' . rtrim( rtrim( number_format( $cfg['rieng_giam_pt'], 1, ',', '' ), '0' ), ',' ) . '%: −' . $tien( $gg );
		}
		if ( $cfg['ve_nl'] && ( ! $cfg['ve_tu_chon'] || ! empty( $c['ve'] ) ) ) {
			$tv    = $nl * $cfg['ve_nl'] + $te * $cfg['ve_te'];
			$tour += $tv;
			$kq['ghi'][] = $cfg['ve_ten'] . ': ' . $nl . ' × ' . $tien( $cfg['ve_nl'] ) . ( $te ? ' + ' . $te . ' × ' . $tien( $cfg['ve_te'] ) : '' );
		}
		$kq['tour']       = $tour;
		$kq['don_gia_nl'] = $g_nl;
		$kq['don_gia_te'] = $g_te;
		$xe   = rooty_tnd_xe( $nl + $te + $eb );
		$don  = rooty_tnd_diem( $cfg, true, $c, 'd', (int) ( $c['don'] ?? -1 ) );
		$tra  = rooty_tnd_diem( $cfg, true, $c, 't', (int) ( $c['tra'] ?? -9 ) );
		// mức phụ thu theo xe của một điểm: 0 = không phụ thu, null = cần Vận hành xác nhận
		$mv   = function ( $k ) use ( $cfg, $xe ) {
			if ( -1 === $k || -9 === $k ) {
				return 0;
			}
			$d = $k >= 0 ? ( $cfg['don_rieng'][ $k ] ?? null ) : null;
			$m = ( $d && $xe ) ? ( $d[ 'x' . $xe['cho'] ] ?? -1 ) : -1;
			return ( '' === $m || $m < 0 ) ? null : (int) $m;
		};
		if ( -2 === $don ) {
			if ( $cfg['khong_xe'] && $xe && $xe['giam'] ) {
				$kq['phi'][] = array( 'Không dùng xe đưa đón (xe ' . $xe['cho'] . ' chỗ)', -$xe['giam'] );
			}
		} else {
			$m1 = $mv( $don );
			$m2 = $mv( $tra );
			if ( null === $m1 || null === $m2 ) {
				$kq['ghi'][] = 'Phụ thu đón / trả: Vận hành xác nhận qua Zalo (điểm ngoài bảng phụ thu)';
			}
			$m = max( (int) $m1, (int) $m2 ); // đón và trả 2 điểm khác nhau: chỉ tính mức cao hơn
			if ( $m > 0 ) {
				$kk = (int) $m1 >= (int) $m2 ? $don : $tra;
				$kq['phi'][] = array( 'Phụ thu đón / trả ' . $cfg['don_rieng'][ $kk ]['ten'] . ' (xe ' . $xe['cho'] . ' chỗ)', $m );
			}
		}
		$h = (int) ( $c['hdv'] ?? -1 );
		if ( $h >= 0 && isset( $cfg['hdv'][ $h ] ) ) {
			$kq['phi'][] = array( 'HDV ' . $cfg['hdv'][ $h ]['ten'], $cfg['hdv'][ $h ]['muc'] );
		} elseif ( -2 === $h && $cfg['khong_hdv'] ) {
			$kq['phi'][] = array( 'Không dùng hướng dẫn viên', -$cfg['khong_hdv'] );
		}
		$an_n = '' !== $cfg['an_rieng'] ? $cfg['an_rieng'] : $cfg['an_nl'];
	} else {
		$goi = null;
		foreach ( rooty_tnd_goi( $pid ) as $g ) {
			if ( rooty_vtq_chuan_tnd( $g['ten'] ) === rooty_vtq_chuan_tnd( $ten_goi ) ) {
				$goi = $g;
			}
		}
		if ( ! $goi ) {
			$kq['loi'] = 'Gói không khớp';
			return $kq;
		}
		$p_nl = $goi['nl'];
		$p_te = $goi['te'];
		foreach ( $goi['lich'] as $l ) { // dòng trên được ưu tiên, ô trống = giữ giá gói (giống #87722)
			if ( $ngay && $ngay >= $l['tu'] && $ngay <= ( $l['den'] ?: '9999-12-31' ) ) {
				$p_nl = $l['nl'] ?: $p_nl;
				$p_te = $l['te'] ?: $p_te;
				break;
			}
		}
		$vq   = $nl + $te / 2;
		$b2c  = ! $cfg['b2c_den'] || ! $ngay || $ngay <= $cfg['b2c_den']; // sau mốc «áp đến» bán giá niêm yết, không giảm nhóm
		$tour = $nl * $p_nl + $te * $p_te - ( $b2c && $goi['giam'] && $vq > 4 ? (int) round( ( $vq - 4 ) * $goi['giam'] ) : 0 );
		$kq['tour']       = $tour;
		$kq['don_gia_nl'] = $p_nl;
		$kq['don_gia_te'] = $p_te;
		$don = rooty_tnd_diem( $cfg, false, $c, 'd', (int) ( $c['don'] ?? -1 ) );
		$d   = $don >= 0 ? ( $cfg['don'][ $don ] ?? null ) : null;
		if ( ( -3 === $don || ( $don >= 0 && ( ! $d || $d['muc'] < 0 ) ) ) && ! $cfg['don_mien_phi'] ) {
			$kq['ghi'][] = 'Phụ thu đón: Vận hành xác nhận qua Zalo (điểm ngoài bảng phụ thu)';
		} elseif ( $don >= 0 && ! $cfg['don_mien_phi'] ) {
			if ( $d['bac'] ) {
				$m = rooty_tnd_theo_bac( $d['bac'], $nl + $te );
				if ( null === $m ) {
					$kq['loi'] = 'Nhóm đông, cần liên hệ để báo phụ thu đón';
					return $kq;
				}
				if ( $m ) {
					$kq['phi'][] = array( 'Phụ thu đón ' . $d['ten'] . ' (' . ( $nl + $te ) . ' khách × ' . $tien( $m ) . ')', $m * ( $nl + $te ) );
				}
			} elseif ( $d['muc'] > 0 ) {
				$kq['phi'][] = array( 'Phụ thu đón ' . $d['ten'] . ' (theo nhóm)', $d['muc'] );
			}
		} elseif ( -2 === $don && $cfg['tu_tuc'] ) {
			$kq['phi'][] = array( 'Tự túc đến điểm tập trung (' . ( $nl + $te ) . ' khách)', -$cfg['tu_tuc'] * ( $nl + $te ) );
		}
		$hl = (int) ( $c['hl'] ?? 0 );
		if ( $hl && $cfg['hanh_ly'] ) {
			$kq['phi'][] = array( 'Hành lý chiếm ghế xe (' . $hl . ' ghế)', $hl * $cfg['hanh_ly'] );
		}
		$an_n = $cfg['an_nl'];
	}
	if ( ! empty( $c['an'] ) && '' !== $an_n ) {
		$an_t = '' !== $cfg['an_te'] ? $cfg['an_te'] : $an_n;
		$ga   = $nl * $an_n + $te * $an_t;
		if ( $ga ) {
			$kq['phi'][] = array( 'Không dùng ' . ( $cfg['an_ten'] ?: 'bữa ăn' ) . ' (' . ( $nl + $te ) . ' khách)', -$ga );
		}
	}
	if ( $cfg['seawalker'] ) {
		foreach ( rooty_tnd_opt()['seawalker'] as $k => $s ) {
			$q = (int) ( $c['sw'][ $k ] ?? 0 );
			if ( $q ) {
				$kq['phi'][] = array( $s['ten'] . ' (' . $q . ' ' . $s['dv'] . ' × ' . $tien( $s['gia'] ) . ')', $q * $s['gia'] );
			}
		}
	}
	foreach ( array( 'd' => 'đón', 't' => 'trả' ) as $p => $chu ) {
		if ( null !== ( $c[ $p . 'lat' ] ?? null ) && null !== ( $c[ $p . 'lng' ] ?? null ) ) {
			$kq['ghi'][] = 'Điểm ' . $chu . ' trên bản đồ: ' . rooty_tnd_ten_vung( $c[ $p . 'lat' ], $c[ $p . 'lng' ] ) . ' · ' . round( $c[ $p . 'lat' ], 6 ) . ', ' . round( $c[ $p . 'lng' ], 6 ) . ' · https://www.google.com/maps?q=' . round( $c[ $p . 'lat' ], 6 ) . ',' . round( $c[ $p . 'lng' ], 6 );
		}
	}
	if ( $eb ) {
		$kq['ghi'][] = 'Em bé dưới 1m (miễn phí): ' . $eb;
	}
	if ( ! empty( $c['cu'] ) ) {
		$kq['ghi'][] = 'KHÁCH CŨ đặt lại (SĐT đã đi: ' . $c['cu'] . ') – CSKH xác nhận rồi giảm 10% trên giá sau ưu đãi (chưa trừ online)';
	}
	$kq['tong'] = max( 0, $kq['tour'] + array_sum( array_column( $kq['phi'], 1 ) ) );
	$kq['ok']   = $kq['tour'] > 0;
	return $kq;
}

function rooty_vtq_chuan_tnd( $s ) {
	return function_exists( 'rooty_vtq_chuan' ) ? rooty_vtq_chuan( $s ) : mb_strtolower( trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( (string) $s ) ) ) );
}

/** Ngày đi trong formData của theme («yyyy/mm/dd» hoặc «dd/mm/yyyy») → Y-m-d. */
function rooty_tnd_ngay( $s ) {
	$s = trim( (string) $s );
	if ( preg_match( '#^(\d{4})/(\d{2})/(\d{2})$#', $s, $x ) ) {
		return "$x[1]-$x[2]-$x[3]";
	}
	return preg_match( '#^(\d{2})/(\d{2})/(\d{4})$#', $s, $x ) ? "$x[3]-$x[2]-$x[1]" : '';
}

function rooty_tnd_form() {
	$d = array();
	if ( wp_doing_ajax() && 'created_order_fake' === ( $_POST['action'] ?? '' ) ) {
		parse_str( wp_unslash( (string) ( $_POST['formData'] ?? '' ) ), $d );
	}
	return $d;
}

/* Tour riêng: theme tạo đơn theo giá ô «Loại gói dịch vụ» (gói riêng để trống = 0đ, bị chốt chặn đơn 0đ) →
   trong lúc tạo đơn, gói riêng mang đơn giá tạm theo bảng giá; shutdown sửa lại số tiền chính xác. */
add_filter( 'acf/format_value/name=type_product_tour', function ( $v, $post_id ) {
	$d = rooty_tnd_form();
	if ( ! $d || ! is_array( $v ) || (int) ( $d['proId'] ?? 0 ) !== (int) $post_id || ! rooty_tnd_la( $post_id ) ) {
		return $v;
	}
	$k = 'type_product_tour';
	foreach ( $v as $i => $r ) {
		if ( ! is_array( $r ) || rooty_tnd_la_ghep( $r[ 'title_' . $k ] ?? '' ) || rooty_vtq_chuan_tnd( $r[ 'title_' . $k ] ?? '' ) !== rooty_vtq_chuan_tnd( $d['typeCombo'] ?? '' ) ) {
			continue;
		}
		$c  = rooty_tnd_chon_cookie( $post_id ) ?: array();
		$kq = rooty_tnd_tinh( $post_id, $r[ 'title_' . $k ], rooty_tnd_ngay( $d['dateStart'] ?? '' ), (int) ( $d['qtyAdult'] ?? 0 ), (int) ( $d['qtyChild'] ?? 0 ), $c );
		if ( $kq['ok'] ) {
			$v[ $i ][ 'price_' . $k ]           = (int) round( $kq['tour'] / max( 1, (int) ( $d['qtyAdult'] ?? 1 ) ) );
			$v[ $i ][ 'price_child_' . $k ]     = 0;
			$v[ $i ][ 'price_surcharge_' . $k ] = 0;
		}
	}
	return $v;
}, 20, 2 );

add_action( 'woocommerce_new_order', function ( $oid ) {
	if ( wp_doing_ajax() && 'created_order_fake' === ( $_POST['action'] ?? '' ) ) {
		$GLOBALS['rooty_tnd_order'] = (int) $oid;
	}
} );
// Sau «Giá theo ngày đi» (ưu tiên 5) và ưu đãi nhóm #87044 (10): sửa tiền tour riêng + thêm dòng phụ thu / giảm trừ
add_action( 'shutdown', function () {
	if ( empty( $GLOBALS['rooty_tnd_order'] ) || ! function_exists( 'wc_get_order' ) ) {
		return;
	}
	$d   = rooty_tnd_form();
	$pid = (int) ( $d['proId'] ?? 0 );
	if ( ! $pid || ! rooty_tnd_la( $pid ) || ! rooty_tnd_cfg( $pid ) ) {
		return;
	}
	$c     = rooty_tnd_chon_cookie( $pid );
	$order = wc_get_order( $GLOBALS['rooty_tnd_order'] );
	if ( ! $order || $order->get_meta( '_rooty_tnd' ) ) {
		return;
	}
	$nd = rooty_tnd_ngay( $d['dateStart'] ?? '' );
	if ( $nd && $nd < rooty_tnd_ngay_som() ) {
		$order->add_order_note( 'ĐẶT SAU GIỜ CHỐT ONLINE: ngày đi ' . $nd . ', ngày sớm nhất còn nhận đặt online là ' . rooty_tnd_ngay_som() . ' – CSKH kiểm tra chỗ với điều hành trước khi xác nhận.' );
	}
	if ( null === $c ) {
		$order->add_order_note( 'Khung thanh toán mới: không đọc được lựa chọn của khách (điểm đón, dịch vụ) – CSKH kiểm tra lại với khách.' );
		$order->update_meta_data( '_rooty_tnd', 'khong-co-lua-chon' );
		$order->save();
		return;
	}
	$kq = rooty_tnd_tinh( $pid, $d['typeCombo'] ?? '', rooty_tnd_ngay( $d['dateStart'] ?? '' ), (int) ( $d['qtyAdult'] ?? 0 ), (int) ( $d['qtyChild'] ?? 0 ), $c );
	if ( ! $kq['ok'] ) {
		$order->add_order_note( 'Khung thanh toán mới: chưa tính được giá (' . $kq['loi'] . ') – CSKH liên hệ khách.' );
		$order->update_meta_data( '_rooty_tnd', 'loi' );
		$order->save();
		return;
	}
	foreach ( $order->get_items() as $item ) {
		if ( $kq['rieng'] || $kq['dc'] ) {
			$item->set_subtotal( $kq['tour'] );
			$item->set_total( $kq['tour'] );
			$item->update_meta_data( 'm-price-people', number_format( $kq['don_gia_nl'], 0, ',', '.' ) );
			if ( (int) ( $d['qtyChild'] ?? 0 ) ) {
				$item->update_meta_data( 'm-price-child', number_format( $kq['don_gia_te'], 0, ',', '.' ) );
			}
		}
		foreach ( $kq['ghi'] as $g ) {
			$item->add_meta_data( 'Ghi chú đặt tour', $g );
		}
		$item->save();
		break; // đơn tour 1 dòng
	}
	foreach ( $kq['phi'] as $p ) {
		$fee = new WC_Order_Item_Fee();
		$fee->set_name( $p[0] );
		$fee->set_amount( $p[1] );
		$fee->set_total( $p[1] );
		$fee->set_tax_status( 'none' );
		$order->add_item( $fee );
	}
	$order->calculate_totals( false );
	$order->update_meta_data( '_rooty_tnd', wp_json_encode( array( 'chon' => $c, 'tour' => $kq['tour'], 'phi' => $kq['phi'], 'tong' => $kq['tong'] ), JSON_UNESCAPED_UNICODE ) );
	$order->add_order_note( 'Khung thanh toán tour mới · tiền tour ' . number_format( $kq['tour'], 0, ',', '.' ) . 'đ' . ( $kq['phi'] ? ' · ' . implode( ' · ', array_map( function ( $p ) { return $p[0] . ': ' . ( $p[1] > 0 ? '+' : '' ) . number_format( $p[1], 0, ',', '.' ) . 'đ'; }, $kq['phi'] ) ) : '' ) . ( $kq['ghi'] ? ' · ' . implode( ' · ', $kq['ghi'] ) : '' ) );
	$order->save();
}, 15 );

/* ---------- Nạp bảng giá từ wiki (nút ở «Sản phẩm › Cài đặt tour trong ngày») ---------- */
function rooty_tnd_du_lieu_nap() {
	return json_decode( <<<'RTTNAP'
{"_ngay": "21/12/2026", "tour": {"514": {"tu_tuc": 50000, "khong_hdv": 500000, "khong_xe": true, "huy": "Hủy miễn phí trước 22h00 ngày trước ngày đi", "vat": "Đã gồm VAT 8%", "rieng_bat": true, "rieng_giam_pt": 10, "ve_ten": "", "ve_nl": "", "ve_te": "", "ve_tu_chon": false, "an_ten": "bữa trưa", "an_nl": 200000, "an_te": "", "an_rieng": "", "seawalker": true, "ma_ghep": "G4", "ma_rieng": "V4", "uu_dai": "Vé 1–4 giảm 100k/vé · Từ vé thứ 5 giảm 150k/vé", "rieng_min": 2, "rieng_giam": "tu10", "rieng_bac": [{"tu": 2, "den": 2, "nl": 3500000, "te": ""}, {"tu": 3, "den": 3, "nl": 2600000, "te": ""}, {"tu": 4, "den": 4, "nl": 2100000, "te": ""}, {"tu": 5, "den": 5, "nl": 1700000, "te": ""}, {"tu": 6, "den": 6, "nl": 1500000, "te": ""}, {"tu": 7, "den": 7, "nl": 1300000, "te": ""}, {"tu": 8, "den": 8, "nl": 1200000, "te": ""}, {"tu": 9, "den": 9, "nl": 1100000, "te": ""}, {"tu": 10, "den": 10, "nl": 1100000, "te": ""}, {"tu": 11, "den": 11, "nl": 990000, "te": ""}, {"tu": 12, "den": 12, "nl": 900000, "te": ""}, {"tu": 13, "den": 13, "nl": 900000, "te": ""}, {"tu": 14, "den": 14, "nl": 850000, "te": ""}, {"tu": 15, "den": 15, "nl": 850000, "te": ""}, {"tu": 16, "den": 16, "nl": 850000, "te": ""}, {"tu": 17, "den": 17, "nl": 800000, "te": ""}, {"tu": 18, "den": 18, "nl": 800000, "te": ""}, {"tu": 19, "den": 19, "nl": 750000, "te": ""}, {"tu": 20, "den": 20, "nl": 750000, "te": ""}, {"tu": 21, "den": 21, "nl": 750000, "te": ""}, {"tu": 22, "den": 22, "nl": 700000, "te": ""}, {"tu": 23, "den": 23, "nl": 700000, "te": ""}, {"tu": 24, "den": 0, "nl": 700000, "te": ""}], "don_mien_phi": false, "don": [{"ten": "Khu vực UBND xã Cửa Dương / Bến Tràm / Suối Đá Bàn", "muc": 200000, "bac": ""}, {"ten": "Bánh Xèo Đại Đức", "muc": 100000, "bac": ""}, {"ten": "Hàm Ninh (Cây Sao)", "muc": 200000, "bac": ""}, {"ten": "Sân bay", "muc": 0, "bac": ""}, {"ten": "Suối Đá Bàn", "muc": 0, "bac": ""}, {"ten": "Premier Village", "muc": 0, "bac": ""}, {"ten": "Khu vực Suối Đá", "muc": 0, "bac": ""}, {"ten": "Ông Lang", "muc": 0, "bac": ""}, {"ten": "Cửa Cạn", "muc": 0, "bac": ""}, {"ten": "Vũng Bầu → Vinpearl", "muc": 0, "bac": ""}], "don_rieng": [{"ten": "Ăn bún quậy", "x7": 0, "x16": 0, "x29": 0, "x34": 0, "x45": 0}, {"ten": "Bánh Xèo Đại Đức (điểm đón)", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Hàm Ninh (Cây Sao)", "x7": 150000, "x16": 200000, "x29": 350000, "x34": 350000, "x45": 500000}, {"ten": "Sân bay", "x7": 100000, "x16": 100000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Premier Village", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Bãi Sao / Chùa Hộ Quốc", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Ông Lang", "x7": 100000, "x16": 200000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Cửa Cạn", "x7": 200000, "x16": 300000, "x29": 500000, "x34": 500000, "x45": -1}, {"ten": "Vũng Bầu → Vinpearl", "x7": 300000, "x16": 400000, "x29": 900000, "x34": 900000, "x45": -1}, {"ten": "Khu vực UBND xã Cửa Dương / Bến Tràm / Suối Đá Bàn / Bến tàu", "x7": 100000, "x16": 200000, "x29": 400000, "x34": 400000, "x45": 600000}, {"ten": "Khu vực tuyến tránh", "x7": 0, "x16": 100000, "x29": 200000, "x34": 200000, "x45": 200000}], "hdv": [{"ten": "Tiếng Anh", "muc": 500000}, {"ten": "Tiếng Trung", "muc": 1000000}, {"ten": "Tiếng Hàn", "muc": 1200000}], "hanh_ly": 100000, "b2c": 100000}, "30393": {"tu_tuc": 50000, "khong_hdv": 500000, "khong_xe": true, "huy": "Hủy miễn phí trước 22h00 ngày trước ngày đi", "vat": "Đã gồm VAT 8%", "rieng_bat": true, "rieng_giam_pt": 10, "ve_ten": "Combo vé cáp treo Hòn Thơm 1 chiều + Buffet Mango", "ve_nl": 1070000, "ve_te": 800000, "ve_tu_chon": false, "an_ten": "", "an_nl": "", "an_te": "", "an_rieng": "", "seawalker": true, "ma_ghep": "G2", "ma_rieng": "V2", "uu_dai": "Vé 1–4 giảm 100k/vé · Từ vé thứ 5 giảm 150k/vé", "rieng_min": 2, "rieng_giam": "tu10", "rieng_bac": [{"tu": 2, "den": 2, "nl": 3500000, "te": ""}, {"tu": 3, "den": 3, "nl": 2500000, "te": ""}, {"tu": 4, "den": 4, "nl": 1800000, "te": ""}, {"tu": 5, "den": 5, "nl": 1500000, "te": ""}, {"tu": 6, "den": 6, "nl": 1200000, "te": ""}, {"tu": 7, "den": 7, "nl": 1100000, "te": ""}, {"tu": 8, "den": 8, "nl": 1050000, "te": ""}, {"tu": 9, "den": 9, "nl": 900000, "te": ""}, {"tu": 10, "den": 10, "nl": 900000, "te": ""}, {"tu": 11, "den": 11, "nl": 800000, "te": ""}, {"tu": 12, "den": 12, "nl": 800000, "te": ""}, {"tu": 13, "den": 13, "nl": 700000, "te": ""}, {"tu": 14, "den": 14, "nl": 700000, "te": ""}, {"tu": 15, "den": 15, "nl": 650000, "te": ""}, {"tu": 16, "den": 16, "nl": 650000, "te": ""}, {"tu": 17, "den": 17, "nl": 650000, "te": ""}, {"tu": 18, "den": 18, "nl": 550000, "te": ""}, {"tu": 19, "den": 19, "nl": 550000, "te": ""}, {"tu": 20, "den": 20, "nl": 550000, "te": ""}, {"tu": 21, "den": 21, "nl": 500000, "te": ""}, {"tu": 22, "den": 22, "nl": 500000, "te": ""}, {"tu": 23, "den": 23, "nl": 500000, "te": ""}, {"tu": 24, "den": 0, "nl": 450000, "te": ""}], "don_mien_phi": false, "don": [{"ten": "Khu vực UBND xã Cửa Dương / Bến Tràm / Suối Đá Bàn", "muc": 200000, "bac": ""}, {"ten": "Bánh Xèo Đại Đức", "muc": 100000, "bac": ""}, {"ten": "Hàm Ninh (Cây Sao)", "muc": 200000, "bac": ""}, {"ten": "Sân bay", "muc": 0, "bac": ""}, {"ten": "Suối Đá Bàn", "muc": 0, "bac": ""}, {"ten": "Premier Village", "muc": 0, "bac": ""}, {"ten": "Khu vực Suối Đá", "muc": 0, "bac": ""}, {"ten": "Ông Lang", "muc": 0, "bac": ""}, {"ten": "Cửa Cạn", "muc": 0, "bac": ""}, {"ten": "Vũng Bầu → Vinpearl", "muc": 0, "bac": ""}], "don_rieng": [{"ten": "Ăn bún quậy", "x7": 0, "x16": 0, "x29": 0, "x34": 0, "x45": 0}, {"ten": "Bánh Xèo Đại Đức (điểm đón)", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Hàm Ninh (Cây Sao)", "x7": 150000, "x16": 200000, "x29": 350000, "x34": 350000, "x45": 500000}, {"ten": "Sân bay", "x7": 100000, "x16": 100000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Premier Village", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Bãi Sao / Chùa Hộ Quốc", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Ông Lang", "x7": 100000, "x16": 200000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Cửa Cạn", "x7": 200000, "x16": 300000, "x29": 500000, "x34": 500000, "x45": -1}, {"ten": "Vũng Bầu → Vinpearl", "x7": 300000, "x16": 400000, "x29": 900000, "x34": 900000, "x45": -1}, {"ten": "Khu vực UBND xã Cửa Dương / Bến Tràm / Suối Đá Bàn / Bến tàu", "x7": 100000, "x16": 200000, "x29": 400000, "x34": 400000, "x45": 600000}, {"ten": "Khu vực tuyến tránh", "x7": 0, "x16": 100000, "x29": 200000, "x34": 200000, "x45": 200000}], "hdv": [{"ten": "Tiếng Anh", "muc": 500000}, {"ten": "Tiếng Trung", "muc": 1000000}, {"ten": "Tiếng Hàn", "muc": 1200000}], "hanh_ly": 100000, "b2c": 100000}, "64237": {"tu_tuc": 50000, "khong_hdv": 500000, "khong_xe": true, "huy": "Hủy miễn phí trước 22h00 ngày trước ngày đi", "vat": "Đã gồm VAT 8%", "rieng_bat": true, "rieng_giam_pt": 10, "ve_ten": "Vé Show Symphony of The Sea", "ve_nl": 700000, "ve_te": 700000, "ve_tu_chon": true, "an_ten": "bữa tối set menu", "an_nl": 240000, "an_te": "", "an_rieng": "", "seawalker": false, "ma_ghep": "GLAND5", "ma_rieng": "VLAND5", "uu_dai": "Giảm 50.000đ/vé", "rieng_min": 2, "rieng_giam": "luon", "rieng_bac": [{"tu": 2, "den": 2, "nl": 1900000, "te": ""}, {"tu": 3, "den": 3, "nl": 1500000, "te": ""}, {"tu": 4, "den": 5, "nl": 1200000, "te": ""}, {"tu": 6, "den": 7, "nl": 1100000, "te": ""}, {"tu": 8, "den": 9, "nl": 990000, "te": ""}, {"tu": 10, "den": 11, "nl": 890000, "te": ""}, {"tu": 12, "den": 13, "nl": 790000, "te": ""}, {"tu": 14, "den": 17, "nl": 690000, "te": ""}, {"tu": 18, "den": 20, "nl": 590000, "te": ""}, {"tu": 21, "den": 0, "nl": 0, "te": ""}], "don_mien_phi": true, "don": [], "don_rieng": [{"ten": "Ăn bún quậy", "x7": 0, "x16": 0, "x29": 0, "x34": 0, "x45": 0}, {"ten": "Bánh Xèo Đại Đức (điểm đón)", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Hàm Ninh (Cây Sao)", "x7": 150000, "x16": 200000, "x29": 350000, "x34": 350000, "x45": 500000}, {"ten": "Sân bay", "x7": 100000, "x16": 100000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Premier Village", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Bãi Sao / Chùa Hộ Quốc", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Ông Lang", "x7": 100000, "x16": 200000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Cửa Cạn", "x7": 200000, "x16": 300000, "x29": 500000, "x34": 500000, "x45": -1}, {"ten": "Vũng Bầu → Vinpearl", "x7": 300000, "x16": 400000, "x29": 900000, "x34": 900000, "x45": -1}, {"ten": "Khu vực UBND xã Cửa Dương / Bến Tràm / Suối Đá Bàn / Bến tàu", "x7": 100000, "x16": 200000, "x29": 400000, "x34": 400000, "x45": 600000}, {"ten": "Khu vực tuyến tránh", "x7": 0, "x16": 100000, "x29": 200000, "x34": 200000, "x45": 200000}], "hdv": [{"ten": "Tiếng Anh", "muc": 500000}, {"ten": "Tiếng Trung", "muc": 1000000}, {"ten": "Tiếng Hàn", "muc": 1200000}], "hanh_ly": 100000, "b2c": 0}, "12496": {"tu_tuc": 50000, "khong_hdv": 500000, "khong_xe": true, "huy": "Hủy miễn phí trước 22h00 ngày trước ngày đi", "vat": "Đã gồm VAT 8%", "rieng_bat": true, "rieng_giam_pt": 10, "ve_ten": "", "ve_nl": "", "ve_te": "", "ve_tu_chon": false, "an_ten": "bữa trưa", "an_nl": 225000, "an_te": "", "an_rieng": "", "seawalker": false, "ma_ghep": "GLAND_RV", "ma_rieng": "VLAND_RV", "uu_dai": "Giảm 50.000đ/vé", "rieng_min": 2, "rieng_giam": "luon", "rieng_bac": [{"tu": 2, "den": 2, "nl": 2600000, "te": ""}, {"tu": 3, "den": 3, "nl": 2100000, "te": ""}, {"tu": 4, "den": 4, "nl": 1600000, "te": ""}, {"tu": 5, "den": 5, "nl": 1400000, "te": ""}, {"tu": 6, "den": 6, "nl": 1300000, "te": ""}, {"tu": 7, "den": 9, "nl": 1200000, "te": ""}, {"tu": 10, "den": 12, "nl": 1090000, "te": ""}, {"tu": 13, "den": 14, "nl": 990000, "te": ""}, {"tu": 15, "den": 18, "nl": 890000, "te": ""}, {"tu": 19, "den": 24, "nl": 790000, "te": ""}, {"tu": 25, "den": 0, "nl": 750000, "te": ""}], "don_mien_phi": true, "don": [], "don_rieng": [{"ten": "Ăn bún quậy", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Bánh xèo Đại Đức", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Hàm Ninh (Cây Sao)", "x7": 150000, "x16": 200000, "x29": 350000, "x34": 350000, "x45": 500000}, {"ten": "Sân bay", "x7": 0, "x16": 0, "x29": 0, "x34": 0, "x45": 0}, {"ten": "Suối Đá Bàn", "x7": 200000, "x16": 200000, "x29": 400000, "x34": 400000, "x45": 600000}, {"ten": "Premier Village", "x7": 300000, "x16": 300000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Bãi Sao / Chùa Hộ Quốc", "x7": 300000, "x16": 400000, "x29": 400000, "x34": 400000, "x45": 500000}, {"ten": "Ông Lang", "x7": 0, "x16": 0, "x29": 0, "x34": 0, "x45": 0}, {"ten": "Cửa Cạn", "x7": 0, "x16": 0, "x29": 0, "x34": 0, "x45": -1}, {"ten": "Vũng Bầu → Vinpearl", "x7": 0, "x16": 0, "x29": 0, "x34": 0, "x45": -1}], "hdv": [{"ten": "Tiếng Anh", "muc": 500000}, {"ten": "Tiếng Trung", "muc": 1000000}, {"ten": "Tiếng Hàn", "muc": 1200000}], "hanh_ly": 100000, "b2c": 0}, "31893": {"tu_tuc": 0, "khong_hdv": 500000, "khong_xe": false, "huy": "Hủy miễn phí trước 22h00 ngày trước ngày đi", "vat": "Đã gồm VAT 8%", "rieng_bat": true, "rieng_giam_pt": 10, "ve_ten": "Vé VinWonders + Buffet 350K", "ve_nl": 1330000, "ve_te": 930000, "ve_tu_chon": false, "an_ten": "bữa trưa (đổi vé VinWonders không ăn)", "an_nl": 150000, "an_te": 0, "an_rieng": "", "seawalker": false, "ma_ghep": "GLAND_VIN", "ma_rieng": "VLAND_VIN", "uu_dai": "Giảm 50.000đ/vé", "rieng_min": 2, "rieng_giam": "luon", "rieng_bac": [{"tu": 2, "den": 2, "nl": 1650000, "te": 825000}, {"tu": 3, "den": 3, "nl": 1150000, "te": 575000}, {"tu": 4, "den": 4, "nl": 1050000, "te": 525000}, {"tu": 5, "den": 5, "nl": 950000, "te": 475000}, {"tu": 6, "den": 6, "nl": 840000, "te": 420000}, {"tu": 7, "den": 7, "nl": 740000, "te": 370000}, {"tu": 8, "den": 9, "nl": 640000, "te": 320000}, {"tu": 10, "den": 11, "nl": 550000, "te": 275000}, {"tu": 12, "den": 13, "nl": 500000, "te": 250000}, {"tu": 14, "den": 16, "nl": 450000, "te": 225000}, {"tu": 17, "den": 19, "nl": 400000, "te": 200000}, {"tu": 20, "den": 24, "nl": 350000, "te": 175000}, {"tu": 25, "den": 0, "nl": 300000, "te": 150000}], "don_mien_phi": false, "don": [{"ten": "Khu vực UBND xã Cửa Dương / Bến Tràm / Suối Đá Bàn", "muc": 200000, "bac": ""}, {"ten": "Bánh Xèo Đại Đức", "muc": 100000, "bac": ""}, {"ten": "Hàm Ninh (Cây Sao)", "muc": 200000, "bac": ""}, {"ten": "Sân bay", "muc": 0, "bac": ""}, {"ten": "Suối Đá Bàn", "muc": 0, "bac": ""}, {"ten": "Premier Village", "muc": 0, "bac": ""}, {"ten": "Khu vực Suối Đá", "muc": 0, "bac": ""}, {"ten": "Ông Lang", "muc": 0, "bac": ""}, {"ten": "Cửa Cạn", "muc": 0, "bac": ""}, {"ten": "Vũng Bầu → Vinpearl", "muc": 0, "bac": ""}], "don_rieng": [{"ten": "Ăn bún quậy", "x7": 0, "x16": 0, "x29": 0, "x34": 0, "x45": 0}, {"ten": "Bánh Xèo Đại Đức (điểm đón)", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Hàm Ninh (Cây Sao)", "x7": 150000, "x16": 200000, "x29": 350000, "x34": 350000, "x45": 500000}, {"ten": "Sân bay", "x7": 100000, "x16": 100000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Premier Village", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Bãi Sao / Chùa Hộ Quốc", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Ông Lang", "x7": 0, "x16": 0, "x29": 0, "x34": 0, "x45": 0}, {"ten": "Cửa Cạn", "x7": 0, "x16": 0, "x29": 0, "x34": 0, "x45": -1}, {"ten": "Vũng Bầu → Vinpearl", "x7": 0, "x16": 0, "x29": 0, "x34": 0, "x45": -1}, {"ten": "Khu vực UBND xã Cửa Dương / Bến Tràm / Suối Đá Bàn / Bến tàu", "x7": 100000, "x16": 200000, "x29": 400000, "x34": 400000, "x45": 600000}, {"ten": "Khu vực tuyến tránh", "x7": 0, "x16": 100000, "x29": 200000, "x34": 200000, "x45": 200000}], "hdv": [{"ten": "Tiếng Anh", "muc": 500000}, {"ten": "Tiếng Trung", "muc": 1000000}, {"ten": "Tiếng Hàn", "muc": 1200000}], "hanh_ly": 100000, "b2c": 0}, "85570": {"tu_tuc": 0, "khong_hdv": 500000, "khong_xe": false, "huy": "Hủy miễn phí trước 22h00 ngày trước ngày đi", "vat": "Đã gồm VAT 8%", "rieng_bat": true, "rieng_giam_pt": 10, "ve_ten": "Combo vé VinWonders & Safari 1 ngày + set menu / buffet 350K", "ve_nl": 1760000, "ve_te": 1210000, "ve_tu_chon": false, "an_ten": "bữa trưa (đổi vé combo không ăn)", "an_nl": 240000, "an_te": 101200, "an_rieng": "", "seawalker": false, "ma_ghep": "GLAND_VIN_SAF", "ma_rieng": "VLAND_VIN_SAF", "uu_dai": "Giảm 50.000đ/vé", "rieng_min": 2, "rieng_giam": "luon", "rieng_bac": [{"tu": 2, "den": 2, "nl": 1650000, "te": 825000}, {"tu": 3, "den": 3, "nl": 1150000, "te": 575000}, {"tu": 4, "den": 4, "nl": 1050000, "te": 525000}, {"tu": 5, "den": 5, "nl": 950000, "te": 475000}, {"tu": 6, "den": 6, "nl": 840000, "te": 420000}, {"tu": 7, "den": 7, "nl": 740000, "te": 370000}, {"tu": 8, "den": 9, "nl": 640000, "te": 320000}, {"tu": 10, "den": 11, "nl": 550000, "te": 275000}, {"tu": 12, "den": 13, "nl": 500000, "te": 250000}, {"tu": 14, "den": 16, "nl": 450000, "te": 225000}, {"tu": 17, "den": 19, "nl": 400000, "te": 200000}, {"tu": 20, "den": 24, "nl": 350000, "te": 175000}, {"tu": 25, "den": 0, "nl": 300000, "te": 150000}], "don_mien_phi": false, "don": [{"ten": "Khu vực UBND xã Cửa Dương / Bến Tràm / Suối Đá Bàn", "muc": 200000, "bac": ""}, {"ten": "Bánh Xèo Đại Đức", "muc": 100000, "bac": ""}, {"ten": "Hàm Ninh (Cây Sao)", "muc": 200000, "bac": ""}, {"ten": "Sân bay", "muc": 0, "bac": ""}, {"ten": "Suối Đá Bàn", "muc": 0, "bac": ""}, {"ten": "Premier Village", "muc": 0, "bac": ""}, {"ten": "Khu vực Suối Đá", "muc": 0, "bac": ""}, {"ten": "Ông Lang", "muc": 0, "bac": ""}, {"ten": "Cửa Cạn", "muc": 0, "bac": ""}, {"ten": "Vũng Bầu → Vinpearl", "muc": 0, "bac": ""}], "don_rieng": [{"ten": "Ăn bún quậy", "x7": 0, "x16": 0, "x29": 0, "x34": 0, "x45": 0}, {"ten": "Bánh Xèo Đại Đức (điểm đón)", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Hàm Ninh (Cây Sao)", "x7": 150000, "x16": 200000, "x29": 350000, "x34": 350000, "x45": 500000}, {"ten": "Sân bay", "x7": 100000, "x16": 100000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Premier Village", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Bãi Sao / Chùa Hộ Quốc", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Ông Lang", "x7": 0, "x16": 0, "x29": 0, "x34": 0, "x45": 0}, {"ten": "Cửa Cạn", "x7": 0, "x16": 0, "x29": 0, "x34": 0, "x45": -1}, {"ten": "Vũng Bầu → Vinpearl", "x7": 0, "x16": 0, "x29": 0, "x34": 0, "x45": -1}, {"ten": "Khu vực UBND xã Cửa Dương / Bến Tràm / Suối Đá Bàn / Bến tàu", "x7": 100000, "x16": 200000, "x29": 400000, "x34": 400000, "x45": 600000}, {"ten": "Khu vực tuyến tránh", "x7": 0, "x16": 100000, "x29": 200000, "x34": 200000, "x45": 200000}], "hdv": [{"ten": "Tiếng Anh", "muc": 500000}, {"ten": "Tiếng Trung", "muc": 1000000}, {"ten": "Tiếng Hàn", "muc": 1200000}], "hanh_ly": 100000, "b2c": 0}, "31814": {"tu_tuc": 50000, "khong_hdv": 500000, "khong_xe": true, "huy": "Hủy miễn phí trước 16h30 ngày trước ngày đi", "vat": "Đã gồm VAT 8%", "rieng_bat": true, "rieng_giam_pt": 10, "ve_ten": "Combo vé cáp treo Hòn Thơm 2 chiều + Buffet Mango", "ve_nl": 1150000, "ve_te": 900000, "ve_tu_chon": false, "an_ten": "", "an_nl": "", "an_te": "", "an_rieng": "", "seawalker": false, "ma_ghep": "G2CHONTHOM", "ma_rieng": "V2CHONTHOM", "uu_dai": "Vé 1–4 giảm 100k/vé · Từ vé thứ 5 giảm 150k/vé", "rieng_min": 2, "rieng_giam": "luon", "rieng_bac": [{"tu": 2, "den": 2, "nl": 1500000, "te": ""}, {"tu": 3, "den": 3, "nl": 990000, "te": ""}, {"tu": 4, "den": 4, "nl": 890000, "te": ""}, {"tu": 5, "den": 5, "nl": 790000, "te": ""}, {"tu": 6, "den": 6, "nl": 690000, "te": ""}, {"tu": 7, "den": 7, "nl": 590000, "te": ""}, {"tu": 8, "den": 8, "nl": 490000, "te": ""}, {"tu": 9, "den": 12, "nl": 390000, "te": ""}, {"tu": 13, "den": 17, "nl": 350000, "te": ""}, {"tu": 18, "den": 23, "nl": 290000, "te": ""}, {"tu": 24, "den": 0, "nl": 250000, "te": ""}], "don_mien_phi": false, "don": [{"ten": "Khu vực UBND xã Cửa Dương / Bến Tràm / Suối Đá Bàn", "muc": 200000, "bac": ""}, {"ten": "Bánh Xèo Đại Đức", "muc": 100000, "bac": ""}, {"ten": "Hàm Ninh (Cây Sao)", "muc": 200000, "bac": ""}, {"ten": "Sân bay", "muc": 0, "bac": ""}, {"ten": "Suối Đá Bàn", "muc": 200000, "bac": ""}, {"ten": "Premier Village", "muc": -1, "bac": ""}, {"ten": "Khu vực Suối Đá", "muc": 100000, "bac": ""}, {"ten": "Ông Lang", "muc": -1, "bac": ""}, {"ten": "Cửa Cạn", "muc": -1, "bac": ""}, {"ten": "Vũng Bầu → Vinpearl", "muc": -1, "bac": ""}], "don_rieng": [{"ten": "Ăn bún quậy", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Bánh Xèo Đại Đức", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Hàm Ninh (Cây Sao)", "x7": 150000, "x16": 200000, "x29": 350000, "x34": 350000, "x45": 500000}, {"ten": "Sân bay", "x7": 100000, "x16": 100000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Premier Village", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Bãi Sao / Chùa Hộ Quốc", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Ông Lang", "x7": 100000, "x16": 200000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Cửa Cạn", "x7": 200000, "x16": 300000, "x29": 500000, "x34": 500000, "x45": -1}, {"ten": "Vũng Bầu → Vinpearl", "x7": 300000, "x16": 400000, "x29": 900000, "x34": 900000, "x45": -1}, {"ten": "Khu vực UBND xã Cửa Dương / Bến Tràm / Suối Đá Bàn", "x7": 100000, "x16": 200000, "x29": 400000, "x34": 400000, "x45": 600000}, {"ten": "Khu vực tuyến tránh", "x7": 0, "x16": 100000, "x29": 200000, "x34": 200000, "x45": 200000}], "hdv": [{"ten": "Tiếng Anh", "muc": 500000}, {"ten": "Tiếng Trung", "muc": 1000000}, {"ten": "Tiếng Hàn", "muc": 1200000}], "hanh_ly": 100000, "b2c": 100000}, "79728": {"tu_tuc": 100000, "khong_hdv": 500000, "khong_xe": true, "huy": "Hủy miễn phí trước 22h00 ngày trước ngày đi", "vat": "Đã gồm VAT 8%", "rieng_bat": true, "rieng_giam_pt": 10, "ve_ten": "", "ve_nl": "", "ve_te": "", "ve_tu_chon": false, "an_ten": "bữa trưa", "an_nl": 80000, "an_te": "", "an_rieng": 200000, "seawalker": false, "ma_ghep": "GTAUGO", "ma_rieng": "VTAUGO", "uu_dai": "", "rieng_min": 4, "rieng_giam": "khong", "rieng_bac": [{"tu": 4, "den": 4, "nl": 1450000, "te": ""}, {"tu": 5, "den": 5, "nl": 1300000, "te": ""}, {"tu": 6, "den": 6, "nl": 1230000, "te": ""}, {"tu": 7, "den": 7, "nl": 980000, "te": ""}, {"tu": 8, "den": 8, "nl": 910000, "te": ""}, {"tu": 9, "den": 9, "nl": 850000, "te": ""}, {"tu": 10, "den": 10, "nl": 810000, "te": ""}, {"tu": 11, "den": 11, "nl": 770000, "te": ""}, {"tu": 12, "den": 12, "nl": 750000, "te": ""}, {"tu": 13, "den": 13, "nl": 720000, "te": ""}, {"tu": 14, "den": 14, "nl": 770000, "te": ""}, {"tu": 15, "den": 15, "nl": 740000, "te": ""}, {"tu": 16, "den": 16, "nl": 720000, "te": ""}, {"tu": 17, "den": 17, "nl": 700000, "te": ""}, {"tu": 18, "den": 18, "nl": 680000, "te": ""}, {"tu": 19, "den": 19, "nl": 670000, "te": ""}, {"tu": 20, "den": 20, "nl": 660000, "te": ""}, {"tu": 21, "den": 21, "nl": 650000, "te": ""}, {"tu": 22, "den": 22, "nl": 640000, "te": ""}, {"tu": 23, "den": 23, "nl": 630000, "te": ""}, {"tu": 24, "den": 24, "nl": 620000, "te": ""}, {"tu": 25, "den": 25, "nl": 620000, "te": ""}, {"tu": 26, "den": 26, "nl": 610000, "te": ""}, {"tu": 27, "den": 27, "nl": 610000, "te": ""}, {"tu": 28, "den": 28, "nl": 630000, "te": ""}, {"tu": 29, "den": 29, "nl": 620000, "te": ""}, {"tu": 30, "den": 30, "nl": 610000, "te": ""}, {"tu": 31, "den": 0, "nl": 600000, "te": ""}], "don_mien_phi": false, "don": [{"ten": "Bánh Xèo Đại Đức", "muc": 0, "bac": "1-2:100000,3-4:50000,5-7:40000,8-10:30000"}, {"ten": "Hàm Ninh (Cây Sao)", "muc": 0, "bac": "1-2:200000,3-4:150000,5-7:100000,8-10:50000"}, {"ten": "Sân bay", "muc": 0, "bac": "1-2:0,3-4:0,5-7:0,8-10:0"}, {"ten": "Suối Đá Bàn", "muc": -1, "bac": ""}, {"ten": "Premier Village", "muc": 0, "bac": "1-2:0,3-4:0,5-7:0,8-10:0"}, {"ten": "Khu vực Suối Đá", "muc": -1, "bac": ""}, {"ten": "Ông Lang", "muc": 0, "bac": "1-2:100000,3-4:70000,5-7:50000,8-10:20000"}, {"ten": "Cửa Cạn", "muc": 0, "bac": "1-2:150000,3-4:100000,5-7:50000,8-10:30000"}, {"ten": "Vũng Bầu → Vinpearl", "muc": 0, "bac": "1-2:200000,3-4:150000,5-7:100000,8-10:50000"}], "don_rieng": [{"ten": "Ăn bún quậy", "x7": 0, "x16": 0, "x29": 0, "x34": 0, "x45": 0}, {"ten": "Bánh Xèo Đại Đức (điểm đón)", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Hàm Ninh (Cây Sao)", "x7": 150000, "x16": 200000, "x29": 350000, "x34": 350000, "x45": 500000}, {"ten": "Sân bay", "x7": 100000, "x16": 100000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Premier Village", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Bãi Sao / Chùa Hộ Quốc", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Ông Lang", "x7": 100000, "x16": 200000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Cửa Cạn", "x7": 200000, "x16": 300000, "x29": 500000, "x34": 500000, "x45": -1}, {"ten": "Vũng Bầu → Vinpearl", "x7": 300000, "x16": 400000, "x29": 900000, "x34": 900000, "x45": -1}, {"ten": "Khu vực UBND xã Cửa Dương / Bến Tràm / Suối Đá Bàn / Bến tàu", "x7": 100000, "x16": 200000, "x29": 400000, "x34": 400000, "x45": 600000}, {"ten": "Khu vực tuyến tránh", "x7": 0, "x16": 100000, "x29": 200000, "x34": 200000, "x45": 200000}], "hdv": [{"ten": "Tiếng Anh", "muc": 500000}, {"ten": "Tiếng Trung", "muc": 1000000}, {"ten": "Tiếng Hàn", "muc": 1200000}], "hanh_ly": 100000, "b2c": 0}, "509": {"tu_tuc": 50000, "khong_hdv": 500000, "khong_xe": true, "huy": "Hủy miễn phí trước 22h00 ngày trước ngày đi", "vat": "Đã gồm VAT 8%", "rieng_bat": true, "rieng_giam_pt": 10, "ve_ten": "", "ve_nl": "", "ve_te": "", "ve_tu_chon": false, "an_ten": "bữa trưa", "an_nl": 140000, "an_te": "", "an_rieng": "", "seawalker": false, "ma_ghep": "GLAND1", "ma_rieng": "VLAND1", "uu_dai": "Giảm 50.000đ/vé", "rieng_min": 2, "rieng_giam": "luon", "rieng_bac": [{"tu": 2, "den": 2, "nl": 1900000, "te": ""}, {"tu": 3, "den": 3, "nl": 1500000, "te": ""}, {"tu": 4, "den": 4, "nl": 1200000, "te": ""}, {"tu": 5, "den": 5, "nl": 1100000, "te": ""}, {"tu": 6, "den": 7, "nl": 990000, "te": ""}, {"tu": 8, "den": 9, "nl": 890000, "te": ""}, {"tu": 10, "den": 11, "nl": 790000, "te": ""}, {"tu": 12, "den": 13, "nl": 690000, "te": ""}, {"tu": 14, "den": 20, "nl": 590000, "te": ""}, {"tu": 21, "den": 0, "nl": 550000, "te": ""}], "don_mien_phi": false, "don": [{"ten": "Khu vực UBND xã Cửa Dương / Bến Tràm / Suối Đá Bàn", "muc": 200000, "bac": ""}, {"ten": "Bánh Xèo Đại Đức", "muc": 100000, "bac": ""}, {"ten": "Hàm Ninh (Cây Sao)", "muc": 200000, "bac": ""}, {"ten": "Sân bay", "muc": 0, "bac": ""}, {"ten": "Suối Đá Bàn", "muc": 0, "bac": ""}, {"ten": "Khu vực Suối Đá", "muc": 0, "bac": ""}, {"ten": "Ông Lang", "muc": 0, "bac": ""}, {"ten": "Cửa Cạn", "muc": 0, "bac": ""}, {"ten": "Vũng Bầu → Vinpearl", "muc": 0, "bac": ""}], "don_rieng": [{"ten": "Ăn bún quậy", "x7": 0, "x16": 0, "x29": 0, "x34": 0, "x45": 0}, {"ten": "Bánh Xèo Đại Đức (điểm đón)", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Hàm Ninh (Cây Sao)", "x7": 150000, "x16": 200000, "x29": 350000, "x34": 350000, "x45": 500000}, {"ten": "Sân bay", "x7": 100000, "x16": 100000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Premier Village", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Bãi Sao / Chùa Hộ Quốc", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Ông Lang", "x7": 100000, "x16": 200000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Cửa Cạn", "x7": 200000, "x16": 300000, "x29": 500000, "x34": 500000, "x45": -1}, {"ten": "Vũng Bầu → Vinpearl", "x7": 300000, "x16": 400000, "x29": 900000, "x34": 900000, "x45": -1}, {"ten": "Khu vực UBND xã Cửa Dương / Bến Tràm / Suối Đá Bàn / Bến tàu", "x7": 100000, "x16": 200000, "x29": 400000, "x34": 400000, "x45": 600000}, {"ten": "Khu vực tuyến tránh", "x7": 0, "x16": 100000, "x29": 200000, "x34": 200000, "x45": 200000}], "hdv": [{"ten": "Tiếng Anh", "muc": 500000}, {"ten": "Tiếng Trung", "muc": 1000000}, {"ten": "Tiếng Hàn", "muc": 1200000}], "hanh_ly": 100000, "b2c": 0}}, "xe": [{"cho": 7, "den": 6, "giam": 700000}, {"cho": 16, "den": 14, "giam": 1000000}, {"cho": 29, "den": 26, "giam": 1200000}, {"cho": 34, "den": 31, "giam": 1500000}, {"cho": 45, "den": 999, "giam": 2200000}], "vung": [{"ten": "Trung tâm Dương Đông – đến khu 67ha (nháp)", "khop": "", "mien_phi": 1, "poly": "[[10.243, 103.945], [10.243, 103.975], [10.215, 103.982], [10.186, 103.981], [10.178, 103.97], [10.178, 103.955], [10.2, 103.948], [10.225, 103.94]]"}, {"ten": "Sân bay Phú Quốc (nháp)", "khop": "Sân bay", "mien_phi": 0, "poly": "[[10.186, 103.981], [10.186, 104.005], [10.158, 104.005], [10.158, 103.975], [10.178, 103.97]]"}, {"ten": "Ông Lang – 67ha đến Ocean Bay / Mango Bay (nháp)", "khop": "Ông Lang", "mien_phi": 0, "poly": "[[10.243, 103.935], [10.243, 103.962], [10.265, 103.962], [10.265, 103.92], [10.25, 103.92]]"}, {"ten": "Cửa Cạn – Movenpick đến Fusion (nháp)", "khop": "Cửa Cạn", "mien_phi": 0, "poly": "[[10.286, 103.9], [10.286, 103.962], [10.312, 103.962], [10.312, 103.872], [10.298, 103.872]]"}, {"ten": "Vũng Bầu → Vinpearl / Gành Dầu – sau Fusion (nháp)", "khop": "Vinpearl;Vũng Bầu", "mien_phi": 0, "poly": "[[10.298, 103.872], [10.312, 103.872], [10.312, 103.94], [10.41, 103.94], [10.41, 103.82], [10.3, 103.82]]"}, {"ten": "Cửa Dương / Bến Tràm / Suối Đá Bàn / Nguyễn Trung Trực nối dài (nháp)", "khop": "Cửa Dương;Bến Tràm", "mien_phi": 0, "poly": "[[10.243, 103.962], [10.243, 103.975], [10.215, 103.982], [10.2, 103.99], [10.2, 104.042], [10.28, 104.042], [10.28, 103.962]]"}, {"ten": "Bánh Xèo Đại Đức – Hàm Ninh (nháp)", "khop": "Đại Đức", "mien_phi": 0, "poly": "[[10.19, 104.005], [10.19, 104.035], [10.16, 104.035], [10.16, 104.005]]"}, {"ten": "Hàm Ninh (Cây Sao) – bờ Đông (nháp)", "khop": "Hàm Ninh", "mien_phi": 0, "poly": "[[10.19, 104.035], [10.2, 104.042], [10.3, 104.042], [10.3, 104.095], [10.16, 104.095], [10.16, 104.035]]"}, {"ten": "Bãi Sao / Chùa Hộ Quốc (nháp)", "khop": "Bãi Sao", "mien_phi": 0, "poly": "[[10.125, 104.0], [10.125, 104.075], [10.035, 104.075], [10.035, 104.0]]"}, {"ten": "Premier Village / Mũi Ông Đội (nháp)", "khop": "Premier", "mien_phi": 0, "poly": "[[10.025, 104.03], [10.025, 104.065], [9.995, 104.065], [9.995, 104.03]]"}], "seawalker": [{"nhom": "Lặn biển (giá / khách, giá người lớn)", "ten": "Lặn bình khí 3–4 m", "mo_ta": "Có media · 20 phút", "gia": 2100000, "dv": "khách"}, {"nhom": "Lặn biển (giá / khách, giá người lớn)", "ten": "Lặn bình khí 5–7 m", "mo_ta": "Có media · 20 phút", "gia": 2500000, "dv": "khách"}, {"nhom": "Lặn biển (giá / khách, giá người lớn)", "ten": "Đi bộ dưới biển · mũ VIP", "mo_ta": "Có media · 20 phút", "gia": 1950000, "dv": "khách"}, {"nhom": "Lặn biển (giá / khách, giá người lớn)", "ten": "Đi bộ dưới biển · mũ tiêu chuẩn", "mo_ta": "Có media · 15 phút", "gia": 1550000, "dv": "khách"}, {"nhom": "Lặn biển (giá / khách, giá người lớn)", "ten": "Đi bộ dưới biển · mũ trải nghiệm", "mo_ta": "Không gồm media · 10 phút", "gia": 1250000, "dv": "khách"}, {"nhom": "Thể thao biển (giá / lượt)", "ten": "Dù bay 2 người", "mo_ta": "", "gia": 1400000, "dv": "lượt"}, {"nhom": "Thể thao biển (giá / lượt)", "ten": "Dù bay 1 người", "mo_ta": "", "gia": 900000, "dv": "lượt"}, {"nhom": "Thể thao biển (giá / lượt)", "ten": "Phao bay", "mo_ta": "", "gia": 1400000, "dv": "lượt"}, {"nhom": "Thể thao biển (giá / lượt)", "ten": "Phao chuối 8 người", "mo_ta": "", "gia": 1900000, "dv": "lượt"}, {"nhom": "Thể thao biển (giá / lượt)", "ten": "Phao chuối 5 người", "mo_ta": "", "gia": 1200000, "dv": "lượt"}, {"nhom": "Thể thao biển (giá / lượt)", "ten": "Sofa bay", "mo_ta": "", "gia": 900000, "dv": "lượt"}, {"nhom": "Thể thao biển (giá / lượt)", "ten": "Mô tô nước", "mo_ta": "", "gia": 800000, "dv": "lượt"}, {"nhom": "Thể thao biển (giá / lượt)", "ten": "Flycam", "mo_ta": "", "gia": 500000, "dv": "lượt"}]}
RTTNAP
	, true );
}

add_action( 'admin_notices', function () {
	$sc = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $sc || false === strpos( (string) $sc->id, 'rooty-tnd-cai-dat' ) || ! current_user_can( 'manage_woocommerce' ) ) {
		return;
	}
	$nap = rooty_tnd_du_lieu_nap();
	echo '<div class="notice notice-info"><p><strong>Nạp bảng giá từ wiki</strong> (giá bán 02.1–02.8 + 04.3, đọc ' . esc_html( $nap['_ngay'] ?? '' ) . ') vào khung «Bảng giá đặt tour» của ' . count( $nap['tour'] ?? array() ) . ' tour, kèm loại xe và Seawalker ở trang này. Chỉ ghi ô đang trống, trừ khi chọn ghi đè.</p>'
		. '<form method="post"><input type="hidden" name="rooty_tnd_nap" value="1">' . wp_nonce_field( 'rooty_tnd_nap', '_rtnap', true, false )
		. '<label><input type="checkbox" name="ghi_de" value="1"> Ghi đè số đang có</label> <button class="button button-primary">Nạp bảng giá</button></form></div>';
	if ( isset( $_GET['rooty_tnd_da_nap'] ) ) {
		echo '<div class="notice notice-success"><p>Đã nạp bảng giá cho ' . (int) $_GET['rooty_tnd_da_nap'] . ' tour.</p></div>';
	}
} );

add_action( 'admin_init', function () {
	if ( empty( $_POST['rooty_tnd_nap'] ) || ! current_user_can( 'manage_woocommerce' ) || ! check_admin_referer( 'rooty_tnd_nap', '_rtnap' ) || ! function_exists( 'update_field' ) ) {
		return;
	}
	$nap = rooty_tnd_du_lieu_nap();
	$de  = ! empty( $_POST['ghi_de'] );
	$rep = function ( $ten, $rows, $cols ) {
		$out = array();
		foreach ( (array) $rows as $r ) {
			$x = array();
			foreach ( $cols as $c ) {
				$x[ 'field_rtbt_' . $ten . '_' . $c ] = $r[ $c ] ?? '';
			}
			$out[] = $x;
		}
		return $out;
	};
	$n = 0;
	foreach ( (array) ( $nap['tour'] ?? array() ) as $pid => $t ) {
		$pid = (int) $pid;
		if ( 'product' !== get_post_type( $pid ) ) {
			continue;
		}
		$ghi = function ( $k, $v ) use ( $pid, $de ) {
			$cu = get_field( 'rt_bt_' . $k, $pid, false );
			if ( $de || null === $cu || '' === $cu || array() === $cu || false === $cu ) {
				update_field( 'field_rtbt_' . $k, $v, $pid );
			}
		};
		foreach ( array( 'ma_ghep', 'ma_rieng', 'vat', 'uu_dai', 'huy', 'b2c', 'rieng_min', 'rieng_giam', 'rieng_giam_pt', 've_ten', 've_nl', 've_te', 'tu_tuc', 'hanh_ly', 'an_ten', 'an_nl', 'an_te', 'an_rieng', 'khong_hdv' ) as $k ) {
			if ( isset( $t[ $k ] ) && '' !== $t[ $k ] ) {
				$ghi( $k, $t[ $k ] );
			}
		}
		foreach ( array( 'rieng_bat', 've_tu_chon', 'don_mien_phi', 'khong_xe', 'seawalker' ) as $k ) {
			if ( isset( $t[ $k ] ) && ( $de || ! get_field( 'rt_bt_' . $k, $pid, false ) ) ) {
				update_field( 'field_rtbt_' . $k, $t[ $k ] ? 1 : 0, $pid );
			}
		}
		$ghi( 'rieng_bac', $rep( 'rieng_bac', $t['rieng_bac'] ?? array(), array( 'tu', 'den', 'nl', 'te' ) ) );
		$ghi( 'don', $rep( 'don', $t['don'] ?? array(), array( 'ten', 'muc', 'bac' ) ) );
		$ghi( 'don_rieng', $rep( 'don_rieng', $t['don_rieng'] ?? array(), array( 'ten', 'x7', 'x16', 'x29', 'x34', 'x45' ) ) );
		$ghi( 'hdv', $rep( 'hdv', $t['hdv'] ?? array(), array( 'ten', 'muc' ) ) );
		$n++;
	}
	foreach ( array( 'xe' => array( 'cho', 'den', 'giam' ), 'seawalker' => array( 'nhom', 'ten', 'mo_ta', 'gia', 'dv', 'goc' ), 'vung' => array( 'ten', 'khop', 'mien_phi', 'poly' ) ) as $k => $cols ) {
		if ( ! empty( $nap[ $k ] ) && ( $de || ! get_field( 'rt_tnd_' . $k, 'option', false ) ) ) {
			$rows = array();
			foreach ( $nap[ $k ] as $r ) {
				$x = array();
				foreach ( $cols as $c ) {
					$x[ 'field_rttnd_' . $k . '_' . $c ] = $r[ $c ] ?? '';
				}
				$rows[] = $x;
			}
			update_field( 'field_rttnd_' . $k, $rows, 'option' );
		}
	}
	wp_safe_redirect( add_query_arg( 'rooty_tnd_da_nap', $n, wp_get_referer() ?: admin_url( 'edit.php?post_type=product&page=rooty-tnd-cai-dat' ) ) );
	exit;
} );

/* Trang tour giao diện theme (khách đang thấy): ô giá gạch = giá bán đang hiện (đã theo «Giá theo ngày đi») + ưu đãi B2C của tour ghép.
   Trước đây ô gạch lấy cứng giá cũ (vd 800.000) nên từ 02/01/2027 hiện «gạch 800.000 · bán 800.000». */
add_action( 'wp_footer', function () {
	if ( ! is_singular( 'product' ) || ( isset( $_GET['giao_dien'] ) && 'moi' === $_GET['giao_dien'] ) ) {
		return;
	}
	$id  = get_queried_object_id();
	if ( rooty_tnd_bat( $id ) && ( ! defined( 'ICL_LANGUAGE_CODE' ) || 'vi' === ICL_LANGUAGE_CODE ) ) { // trang đang hiện giao diện mới
		return;
	}
	$cfg = rooty_tnd_la( $id ) ? rooty_tnd_cfg( $id ) : null;
	if ( ! $cfg || ! $cfg['b2c'] ) {
		return;
	}
	?>
<script>
(function () {
	var B2C = <?php echo (int) $cfg['b2c']; ?>, DEN = <?php echo wp_json_encode( $cfg['b2c_den'] ); ?>;
	var ngayDi = function () {
		var v = (document.querySelector('.m-date-start') || {}).value || '', x;
		if ((x = v.match(/^(\d{4})\/(\d{2})\/(\d{2})$/))) return x[1] + '-' + x[2] + '-' + x[3];
		return (x = v.match(/^(\d{2})\/(\d{2})\/(\d{4})$/)) ? x[3] + '-' + x[2] + '-' + x[1] : '';
	};
	var hop = document.querySelector('.m-tour-class');
	if (!hop) return;
	var ghep = /gh[eé]p|join|shared|group|단체|조인|拼团|сборн|группов|混載/i;
	var dang = false;
	var sua = function () {
		if (dang) return;
		dang = true;
		var t = hop.querySelector('.spc-item.active .m-tour') || hop.querySelector('.m-tour');
		var old = hop.querySelector('.price-gr .price.old');
		var gia = t ? Number(t.getAttribute('data-price')) || 0 : 0;
		var nd = ngayDi(), so = function (s) { return Number((document.querySelector(s) || {}).value) || 0; };
		if (old && DEN && nd && nd > DEN) { // ngày đi sau mốc ưu đãi B2C: bán giá niêm yết, không gạch giá
			if (old.style.display !== 'none') old.style.display = 'none';
		} else if (old && t && gia > 0 && ghep.test(t.textContent)) {
			if (old.style.display === 'none') old.style.display = '';
			// ô gạch là TỔNG tiền như ô giá bán: (giá + B2C) × người lớn + (giá TE + B2C/2) × trẻ em + phụ thu
			var nl = so('.m-quantity-people') || 1, te = so('.m-quantity-child'), gte = Number(t.getAttribute('data-price-child')) || 0;
			var tong = nl * (gia + B2C) + (gte ? te * (gte + B2C / 2) : 0) + (Number(t.getAttribute('data-price-surcharge')) || 0);
			var cur = hop.getAttribute('data-currency') || 'đ', chu = cur + ' ' + tong.toLocaleString('en-US');
			if (old.textContent !== chu) old.textContent = chu; // chỉ ghi khi khác, tránh tự kích hoạt lại
		}
		dang = false;
	};
	// theme ghi lại ô gạch (chữ + style) mỗi lần đổi số khách → theo dõi cả chữ và style; ghi chỉ khi khác nên không lặp vô hạn
	new MutationObserver(function () { setTimeout(sua, 0); }).observe(hop, { subtree: true, childList: true, characterData: true, attributes: true, attributeFilter: ['data-price', 'class', 'style'] });
	hop.addEventListener('click', function () { setTimeout(sua, 50); });
	hop.addEventListener('change', function () { setTimeout(sua, 50); });
	document.addEventListener('change', function (e) { if (e.target && e.target.classList && e.target.classList.contains('m-date-start')) setTimeout(sua, 50); }, true);
	sua();
})();
</script>
	<?php
}, 120 );

/* «Sản phẩm › Cài đặt tour trong ngày»: bản đồ vẽ / sửa vùng đón. Mỗi vùng gắn với một dòng của bảng «Vùng đón»;
   kéo đỉnh / vẽ lại → toạ độ ghi vào ô JSON của dòng đó, bấm «Update» để lưu. */
add_action( 'admin_footer', function () {
	if ( ! function_exists( 'get_current_screen' ) || ! get_current_screen() || false === strpos( (string) get_current_screen()->id, 'rooty-tnd-cai-dat' ) ) {
		return;
	}
	?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<link rel="stylesheet" href="https://unpkg.com/@geoman-io/leaflet-geoman-free@2.17.0/dist/leaflet-geoman.css">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/@geoman-io/leaflet-geoman-free@2.17.0/dist/leaflet-geoman.js"></script>
<script>
(function () {
	var f = document.querySelector('[data-key="field_rttnd_vung"]');
	if (!f || !window.L) return;
	var hop = document.createElement('div');
	hop.innerHTML = '<p style="margin:8px 0;font-weight:600">Bản đồ vùng đón · bấm «Vẽ» ở một dòng để vẽ lại vùng của dòng đó; kéo đỉnh để sửa. Xong bấm «Update».</p><div id="rtt-vung-map" style="height:460px;border:1px solid #ccd0d4;border-radius:6px"></div>';
	f.querySelector('.acf-input').prepend(hop);
	var map = L.map('rtt-vung-map').setView([10.2, 103.97], 11);
	L.tileLayer('https://{s}.tile.openstreetmap.fr/osmfr/{z}/{x}/{y}.png', { subdomains: 'abc', maxZoom: 19, attribution: '© OpenStreetMap contributors · OSM France' }).addTo(map);
	var mau = ['#0d9488', '#d97706', '#2563eb', '#dc2626', '#7c3aed', '#16a34a', '#db2777', '#0891b2', '#ca8a04', '#4b5563'];
	var lop = new Map(), dangVe = null;
	var o = function (row) { return row.querySelector('[name$="[field_rttnd_vung_poly]"]'); };
	var ten = function (row) { return (row.querySelector('[name$="[field_rttnd_vung_ten]"]') || {}).value || ''; };
	var ghi = function (row, layer) { o(row).value = JSON.stringify(layer.getLatLngs()[0].map(function (p) { return [+p.lat.toFixed(6), +p.lng.toFixed(6)]; })); };
	var gan = function (row, layer, k) {
		layer.setStyle({ color: mau[k % mau.length], weight: 2, fillOpacity: .18 });
		layer.bindTooltip(ten(row), { sticky: true });
		layer.on('pm:edit pm:dragend', function () { ghi(row, layer); });
		lop.set(row, layer);
	};
	var ve = function () {
		Array.prototype.forEach.call(f.querySelectorAll('.acf-row:not(.acf-clone)'), function (row, k) {
			if (!row.querySelector('.rtt-ve')) {
				var b = document.createElement('button');
				b.type = 'button'; b.className = 'button rtt-ve'; b.textContent = 'Vẽ'; b.style.marginTop = '4px';
				b.addEventListener('click', function () { dangVe = row; map.pm.enableDraw('Polygon'); });
				o(row).after(b);
			}
			if (lop.has(row)) return;
			try {
				var p = JSON.parse(o(row).value || '[]');
				if (p.length >= 3) { var l = L.polygon(p).addTo(map); l.pm.enable({ allowSelfIntersection: false }); gan(row, l, k); }
			} catch (e) {}
		});
	};
	map.on('pm:create', function (e) {
		if (!dangVe) { map.removeLayer(e.layer); return; }
		var cu = lop.get(dangVe);
		if (cu) map.removeLayer(cu);
		e.layer.pm.enable({ allowSelfIntersection: false });
		gan(dangVe, e.layer, Array.prototype.indexOf.call(f.querySelectorAll('.acf-row:not(.acf-clone)'), dangVe));
		ghi(dangVe, e.layer);
		dangVe = null;
	});
	ve();
	if (window.acf) acf.addAction('append', function () { setTimeout(ve, 50); });
})();
</script>
	<?php
} );

/* ---------- Phụ thu lễ Tết hàng loạt cho tour trong ngày (chị Hân 21/12/2026: «để chung vào trang phụ thu của vé») ----------
   Trang «Sản phẩm › Phụ thu lễ Tết (vé + tour)» nằm ở snippet vé #87825, chỉ gọi các chỗ nối dưới đây; phần tour nằm ở đây.
   Tour ghép: ghi dòng «Giá theo ngày đi» (đứng đầu nên được ưu tiên) → giao diện cũ, giao diện mới và máy chủ cùng đọc.
   Tour riêng (giá theo số khách): ghi dòng «Giá theo ngày» kiểu % / cộng tiền, áp cho tour riêng. Gỡ đợt xoá đúng các dòng đó. */
function rooty_tnd_ptl_tour() {
	$out = array();
	foreach ( get_posts( array( 'post_type' => 'product', 'post_status' => 'publish', 'posts_per_page' => 100, 'suppress_filters' => false, 'lang' => 'vi',
		'tax_query' => array( array( 'taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => 'tour-trong-ngay' ) ) ) ) as $p ) {
		if ( rooty_tnd_vi( $p->ID ) === (int) $p->ID && rooty_tnd_goi( $p->ID ) ) {
			$out[ $p->ID ] = html_entity_decode( get_the_title( $p ), ENT_QUOTES, 'UTF-8' );
		}
	}
	return $out;
}

function rooty_tnd_ptl_chon_id( $v ) {
	return is_array( $v ) ? array_values( array_intersect( array_map( 'intval', (array) ( $v['tour'] ?? array() ) ), array_keys( rooty_tnd_ptl_tour() ) ) ) : array();
}

/** Dòng do trang phụ thu tạo: ghi chú kết thúc bằng «+20%» / «-10%» / «… đ/khách». */
function rooty_tnd_ptl_la_dot( $ghi ) {
	return (bool) preg_match( '/[+-]\d+%$|đ\/khách$/u', (string) $ghi );
}

add_action( 'rooty_ptl_chon', function ( $v ) {
	$chon = rooty_tnd_ptl_chon_id( $v );
	echo '<p style="margin:14px 0 4px"><b>Tour trong ngày</b> <label style="margin-left:10px"><input type="checkbox" class="rtptl-all-tour"> Chọn tất cả tour</label></p>';
	foreach ( rooty_tnd_ptl_tour() as $id => $ten ) {
		echo '<label class="rtptl-ve rtptl-tour"><input type="checkbox" name="tour[]" value="' . (int) $id . '"' . checked( in_array( $id, $chon, true ), true, false ) . '> ' . esc_html( $ten ) . '</label>';
	}
	echo '<p class="description">Tour ghép: giá ghi vào «Giá theo ngày đi» của tour (giao diện cũ và mới cùng dùng). Tour riêng: ghi vào «Giá tour riêng theo ngày» (tab Tour riêng) kiểu % / cộng tiền.</p>';
	echo "<script>(function(){var a=document.querySelector('.rtptl-all-tour');if(a)a.addEventListener('change',function(){var c=this.checked;document.querySelectorAll('.rtptl-tour input').forEach(function(i){i.checked=c;});});})();</script>";
} );

add_filter( 'rooty_ptl_ds_tour', function ( $ds ) {
	return $ds + rooty_tnd_ptl_tour();
} );

add_filter( 'rooty_ptl_co_chon', function ( $co, $v ) {
	return $co || (bool) rooty_tnd_ptl_chon_id( $v );
}, 10, 2 );

add_filter( 'rooty_ptl_bang', function ( $kq, $lam, $f, $ghi, $v ) {
	$ds   = rooty_tnd_ptl_tour();
	$tien = function ( $n ) {
		return $n ? number_format( (int) $n, 0, ',', '.' ) : '—';
	};
	$tu8  = str_replace( '-', '', $f['tu'] );
	$den8 = str_replace( '-', '', $f['den'] );
	$nhan = ( $f['muc'] > 0 ? '+' : '' ) . ( 'pt' === $f['kieu'] ? $f['muc'] . '%' : number_format( $f['muc'], 0, ',', '.' ) . ' đ/khách' );
	foreach ( rooty_tnd_ptl_chon_id( $v ) as $pid ) {
		$cfg  = rooty_tnd_cfg( $pid );
		$gnd  = get_field( 'field_rtgnd', $pid, false );
		$gnd  = is_array( $gnd ) ? array_values( $gnd ) : array();
		$moi  = array();
		$dem  = 0;
		foreach ( rooty_tnd_goi( $pid ) as $g ) {
			if ( ! rooty_tnd_la_ghep( $g['ten'] ) ) {
				if ( ! $cfg || ! $cfg['rieng_bat'] ) {
					continue;
				}
				$dem++;
				$kq['html'] .= '<tr><td>' . esc_html( $ds[ $pid ] ) . '</td><td>' . esc_html( $g['ten'] ) . '</td><td colspan="2">giá theo số khách → <b>' . esc_html( $nhan ) . '</b></td><td>—</td></tr>';
				if ( 'ap' === $lam ) {
					$gn   = get_field( 'field_rtbt_gia_ngay', $pid, false );
					$gn   = is_array( $gn ) ? array_values( $gn ) : array();
					$dong = array( 'field_rtbt_gia_ngay_tu' => $tu8, 'field_rtbt_gia_ngay_den' => $den8, 'field_rtbt_gia_ngay_kieu' => 'pt' === $f['kieu'] ? 'pt' : 'cong',
						'field_rtbt_gia_ngay_nl' => $f['muc'], 'field_rtbt_gia_ngay_te' => 'pt' === $f['kieu'] ? '' : $f['muc'], 'field_rtbt_gia_ngay_ghi' => $ghi );
					update_field( 'field_rtbt_gia_ngay', array_merge( array( $dong ), $gn ), $pid );
				}
				continue;
			}
			// giá thường từng ngày (dòng «Giá theo ngày đi» trên cùng khớp ngày, bỏ qua các đợt phụ thu cũ; ô trống = giá gói);
			// đợt kéo qua mốc đổi giá (vd Noel 24/12/2026 → 05/01/2027 qua giá mới 02/01/2027) → chia thành từng đoạn theo giá thường
			$goc  = function ( $ngay ) use ( $g ) {
				foreach ( $g['lich'] as $l ) {
					if ( ! rooty_tnd_ptl_la_dot( $l['ghi'] ) && $ngay >= $l['tu'] && $ngay <= ( $l['den'] ?: '9999-12-31' ) ) {
						return array( $l['nl'] ?: $g['nl'], $l['te'] ?: $g['te'] );
					}
				}
				return array( $g['nl'], $g['te'] );
			};
			$doan = array();
			for ( $d = $f['tu']; $d <= $f['den']; $d = ( new DateTime( $d ) )->modify( '+1 day' )->format( 'Y-m-d' ) ) {
				$b = $goc( $d );
				$n = count( $doan );
				if ( $n && $doan[ $n - 1 ]['b'] === $b ) {
					$doan[ $n - 1 ]['den'] = $d;
				} else {
					$doan[] = array( 'tu' => $d, 'den' => $d, 'b' => $b );
				}
			}
			foreach ( $g['lich'] as $l ) {
				if ( rooty_tnd_ptl_la_dot( $l['ghi'] ) && $l['ghi'] !== $ghi && $l['tu'] <= $f['den'] && $f['tu'] <= ( $l['den'] ?: '9999-12-31' ) ) { // trùng một đợt phụ thu khác
					$kq['trung'][ $ds[ $pid ] ] = true;
				}
			}
			foreach ( $doan as $o ) {
				$nl = rooty_ptl_tinh( $o['b'][0], $f['kieu'], $f['muc'] );
				$te = rooty_ptl_tinh( $o['b'][1], $f['kieu'], $f['muc'] );
				$ky = count( $doan ) > 1 ? ' (' . wp_date( 'd/m', strtotime( $o['tu'] . ' 12:00' ) ) . '–' . wp_date( 'd/m/Y', strtotime( $o['den'] . ' 12:00' ) ) . ')' : '';
				$kq['html'] .= '<tr><td>' . esc_html( $ds[ $pid ] ) . '</td><td>' . esc_html( $g['ten'] . $ky ) . '</td><td>' . $tien( $o['b'][0] ) . ' → <b>' . $tien( $nl ) . '</b></td><td>' . $tien( $o['b'][1] ) . ' → <b>' . $tien( $te ) . '</b></td><td>—</td></tr>';
				$moi[] = array( 'field_rtgnd_goi' => $g['ten'], 'field_rtgnd_tu' => str_replace( '-', '', $o['tu'] ), 'field_rtgnd_den' => str_replace( '-', '', $o['den'] ), 'field_rtgnd_nl' => $nl ? $nl : '', 'field_rtgnd_te' => $te ? $te : '', 'field_rtgnd_ghi' => $ghi );
			}
			$dem++;
		}
		if ( 'ap' === $lam && $moi ) {
			update_field( 'field_rtgnd', array_merge( $moi, $gnd ), $pid );
		}
		if ( 'ap' === $lam && function_exists( 'rocket_clean_post' ) ) {
			rocket_clean_post( $pid );
		}
		if ( $dem ) {
			$kq['so']   += $dem;
			$kq['ten'][] = $ds[ $pid ];
		}
	}
	return $kq;
}, 10, 5 );

add_filter( 'rooty_ptl_go', function ( $kq, $p ) {
	$khop = function ( $tu, $den, $ghi ) use ( $p ) { // cùng ghi chú, nằm trong khoảng đợt (đợt tour ghép có thể chia nhiều đoạn)
		return (string) $ghi === $p[2] && (string) $tu >= $p[0] && ( '' === $p[1] ? (string) $tu === $p[0] : (string) $den <= $p[1] && '' !== (string) $den );
	};
	foreach ( rooty_tnd_ptl_tour() as $pid => $ten ) {
		$so = 0;
		foreach ( array( 'field_rtgnd' => array( 'field_rtgnd_tu', 'field_rtgnd_den', 'field_rtgnd_ghi' ), 'field_rtbt_gia_ngay' => array( 'field_rtbt_gia_ngay_tu', 'field_rtbt_gia_ngay_den', 'field_rtbt_gia_ngay_ghi' ) ) as $fk => $c ) {
			$rows = get_field( $fk, $pid, false );
			if ( ! is_array( $rows ) || ! $rows ) {
				continue;
			}
			$con = array_values( array_filter( $rows, function ( $r ) use ( $khop, $c ) {
				return ! ( is_array( $r ) && $khop( $r[ $c[0] ] ?? '', $r[ $c[1] ] ?? '', $r[ $c[2] ] ?? '' ) );
			} ) );
			if ( count( $con ) !== count( $rows ) ) {
				$so += count( $rows ) - count( $con );
				update_field( $fk, $con, $pid );
			}
		}
		if ( $so ) {
			$kq['so']   += $so;
			$kq['ten'][] = $ten;
			if ( function_exists( 'rocket_clean_post' ) ) {
				rocket_clean_post( $pid );
			}
		}
	}
	return $kq;
}, 10, 2 );

add_filter( 'rooty_ptl_dot', function ( $dot ) {
	foreach ( rooty_tnd_ptl_tour() as $pid => $ten ) {
		$gop = array(); // ghi chú → [từ nhỏ nhất, đến lớn nhất]
		foreach ( array( 'field_rtgnd' => array( 'field_rtgnd_tu', 'field_rtgnd_den', 'field_rtgnd_ghi' ), 'field_rtbt_gia_ngay' => array( 'field_rtbt_gia_ngay_tu', 'field_rtbt_gia_ngay_den', 'field_rtbt_gia_ngay_ghi' ) ) as $fk => $c ) {
			foreach ( (array) get_field( $fk, $pid, false ) as $r ) {
				if ( is_array( $r ) && ! empty( $r[ $c[0] ] ) && rooty_tnd_ptl_la_dot( $r[ $c[2] ] ?? '' ) ) {
					$k = (string) $r[ $c[2] ];
					$a = (string) $r[ $c[0] ];
					$b = (string) ( $r[ $c[1] ] ?? '' );
					$gop[ $k ] = isset( $gop[ $k ] ) ? array( min( $gop[ $k ][0], $a ), max( $gop[ $k ][1], $b ) ) : array( $a, $b );
				}
			}
		}
		foreach ( $gop as $k => $ab ) {
			$dot[ $ab[0] . '|' . $ab[1] . '|' . $k ][ $ten ] = true;
		}
	}
	return $dot;
} );

/* ---------- Trang sửa tour trong ngày: CMS gọn như «Vé tham quan» (chị Hân 21/12/2026) ----------
   Khung «Rooty · Tour trong ngày (giao diện mới)» ngay dưới tiêu đề, 4 tab: ① gói + giá thường (ô theme) + giá theo ngày đi kèm lịch tháng,
   ② tour riêng, ③ điểm đón & dịch vụ, ④ nội dung trang (khung theme dời vào). Chỉ dời chỗ hiển thị trong form — tên ô, cách lưu không đổi. */
function rooty_tnd_cms_la() {
	$s = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	global $post;
	return $s && 'post' === $s->base && 'product' === $s->post_type && $post && rooty_tnd_la( $post->ID );
}
add_filter( 'admin_body_class', function ( $c ) {
	return rooty_tnd_cms_la() ? $c . ' rt-cms-tour' : $c;
} );
add_action( 'admin_footer', function () {
	if ( ! rooty_tnd_cms_la() ) {
		return;
	}
	?>
<style>
body.rt-cms-tour #acf-group_rtbt { border: 1px solid #1b4d3e; border-radius: 10px; overflow: hidden; }
body.rt-cms-tour #acf-group_rtbt > .postbox-header { background: #1b4d3e; }
body.rt-cms-tour #acf-group_rtbt > .postbox-header h2, body.rt-cms-tour #acf-group_rtbt > .postbox-header .handle-actions button { color: #fff; }
body.rt-cms-tour #acf-group_rtbt .acf-tab-wrap { background: #f6f8f7; padding: 10px 12px 0; }
body.rt-cms-tour #acf-group_rtbt .acf-tab-group li a { border-radius: 8px 8px 0 0; font-weight: 600; padding: 8px 14px; }
body.rt-cms-tour #acf-group_rtbt .acf-tab-group li.active a { background: #fff; color: #1b4d3e; }
body.rt-cms-tour .rtt-cms-ghi { background: #fff6e5; border-left: 4px solid #f59e0b; padding: 10px 14px; border-radius: 6px; font-size: 13px; line-height: 1.6; margin-bottom: 12px; }
body.rt-cms-tour .rtt-cms-ghi a { font-weight: 600; margin-left: 6px; }
body.rt-cms-tour #rtt-cms-goi > .acf-field, body.rt-cms-tour #rtt-cms-gnd > .acf-field { border: 1px solid #e3e9e6; border-radius: 8px; margin: 0 0 14px; padding: 12px 14px !important; }
body.rt-cms-tour #rtt-cms-nd .acf-fields { border: 0; }
body.rt-cms-tour .postbox.rt-cu > .postbox-header h2 .rt-cu-nhan { font-size: 11px; font-weight: 500; color: #8a6d1d; background: #fff6e5; border-radius: 4px; padding: 1px 6px; margin-left: 6px; }
body.rt-cms-tour .rt-tnd-an { display: none !important; }
body.rt-cms-tour .rtt-nd-phan { border: 1px solid #e3e9e6; border-radius: 10px; margin: 0 0 16px; overflow: hidden; }
body.rt-cms-tour .rtt-nd-phan > h3 { margin: 0; padding: 10px 14px; background: #eaf3ef; color: #1b4d3e; font-size: 14px; }
body.rt-cms-tour .rtt-nd-ghi { margin: 0; padding: 10px 14px; font-size: 12.5px; line-height: 1.6; color: #3d4a45; border-bottom: 1px solid #e3e9e6; }
body.rt-cms-tour .rtt-nd-o > .acf-field { border-top: 0 !important; }
body.rt-cms-tour .rtt-nd-khac { border: 1px dashed #cfd8d4; border-radius: 10px; padding: 8px 12px; }
body.rt-cms-tour .rtt-nd-khac summary { cursor: pointer; font-weight: 600; color: #5f6d68; }
body.rt-cms-tour .rtt-nd-nhan { display: inline-block; margin-left: 8px; font-size: 11px; font-weight: 700; border-radius: 999px; padding: 1px 9px; vertical-align: 1px; }
body.rt-cms-tour .rtt-nd-p2 { background: #e0f2fe; color: #075985; }
body.rt-cms-tour .rtt-nd-p3 { background: #dcfce7; color: #166534; }
body.rt-cms-tour .rtt-nd-p4 { background: #fef3c7; color: #92400e; }
body.rt-cms-tour .rtt-nd-anh { background: #ede9fe; color: #5b21b6; }
body.rt-cms-tour .rtt-nd-nhieu { background: #f1f5f9; color: #334155; }
body.rt-cms-tour .rtt-nd-an { background: #fee2e2; color: #991b1b; }
body.rt-cms-tour select.rtt-nd-chon { margin-left: 8px; font-size: 12px; font-weight: 700; border-radius: 999px; padding: 0 26px 0 10px; min-height: 26px; border: 1px solid #cfd8d4; vertical-align: middle; }
.rtgl { border: 1px solid #e3e9e6; border-radius: 8px; padding: 12px; margin: 0 0 12px; background: #fbfdfc; }
.rtgl-dau { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; margin-bottom: 8px; }
.rtgl-goi { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 10px; }
.rtgl-goi button { border: 1px solid #cfd8d4; background: #fff; border-radius: 999px; padding: 4px 12px; cursor: pointer; }
.rtgl-goi button.on { background: #1b4d3e; border-color: #1b4d3e; color: #fff; }
.rtgl-thang { font-weight: 700; min-width: 110px; text-align: center; }
.rtgl-thu, .rtgl-luoi { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); gap: 4px; }
.rtgl-thu span { text-align: center; font-size: 11px; color: #5f6d68; font-weight: 600; }
.rtgl-o { border: 1px solid #e3e9e6; background: #fff; border-radius: 6px; padding: 4px 2px; text-align: center; cursor: pointer; min-height: 44px; }
.rtgl-o b { display: block; font-size: 12px; }
.rtgl-o small { display: block; font-size: 10.5px; color: #5f6d68; }
.rtgl-o.rtgl-rieng { background: #eaf3ef; border-color: #9cc4b5; }
.rtgl-o.rtgl-le { background: #fff1e6; border-color: #f3b37a; }
.rtgl-o.rtgl-chon { outline: 2px solid #f59e0b; }
.rtgl-o.rtgl-qua { opacity: .45; }
.rtgl-trong { border: 0; background: none; cursor: default; }
.rtgl-nhap { display: flex; flex-wrap: wrap; gap: 8px; align-items: flex-end; margin-top: 10px; }
.rtgl-nhap label { display: flex; flex-direction: column; font-size: 12px; gap: 2px; }
.rtgl-nhap input[type=number] { width: 120px; }
.rtgl-nhap input[type=text] { width: 200px; }
.rtgl-chu { font-size: 12px; color: #5f6d68; margin: 6px 0 0; }
.rtgl-mau { display: inline-block; width: 12px; height: 12px; border-radius: 3px; border: 1px solid #cfd8d4; vertical-align: -2px; margin: 0 4px 0 10px; }
.rtgl-mau.rtgl-rieng { background: #eaf3ef; } .rtgl-mau.rtgl-le { background: #fff1e6; }
.rtgl-bang-an { display: none; }
</style>
<script>
jQuery(function ($) {
	var $goi = $('#rtt-cms-goi'), $gnd = $('#rtt-cms-gnd'), $nd = $('#rtt-cms-nd');
	if (!$goi.length) return;
	var sl = $('#sample-permalink a').attr('href') || '';
	if (sl) $('#rtt-cms-xem').attr('href', sl + (sl.indexOf('?') < 0 ? '?' : '&') + 'giao_dien=moi');
	else $('#rtt-cms-xem').remove();
	/* ① gói dịch vụ (ô theme «Loại gói dịch vụ» của tour) + «Giá theo ngày đi» dời vào tab ① */
	var $tg = $('#acf-group_62f0caa71b6a2 .acf-field[data-name="type_product_tour"]').first();
	$tg.appendTo($goi).find('> .acf-label label').first().text('Gói dịch vụ — tên gói + giá thường (người lớn / trẻ em)');
	var viet = { title: 'Tên gói (đúng tên khách thấy)', price: 'Giá người lớn (đ)', price_old: 'Giá gạch cũ (đ)', price_child: 'Giá trẻ em (đ)', price_surcharge: 'Phụ thu (đ)', note: 'Ghi chú gói' };
	$.each(viet, function (k, t) { $tg.find('[data-name="' + k + '_type_product_tour"] > .acf-label label, th[data-name="' + k + '_type_product_tour"]').each(function () { $(this).contents().filter(function () { return this.nodeType === 3; }).first().replaceWith(t); }); });
	var $l = $('#acf-group_rtgnd .acf-field[data-key="field_rtgnd"]').first();
	$l.appendTo($gnd);
	$('#acf-group_rtgnd').addClass('rt-tnd-an');
	/* ④ nội dung: khung theme dời vào tab ④ */
	/* ④ Nội dung: sắp theo đúng Phần 1–4 của trang tour (chị Hân 21/12/2026: nhập và hiển thị phải khớp nhau).
	   Ô theme vẫn là ô theme (tên ô, cách lưu không đổi) — chỉ dời vào đúng phần và gắn nhãn «hiện ở Phần …». */
	var $kho = $('<div></div>');
	$.each(['#acf-group_62f0caa71b6a2', '#acf-group_672450d7d6396', '#acf-group_64631ce3da417'], function (i, id) {
		var $b = $(id);
		if (!$b.length) return;
		$b.find('> .inside').children().appendTo($kho);
		$b.addClass('rt-tnd-an');
	});
	$kho.appendTo($nd).hide();
	var phan = function (tieu, ghi) {
		var $p = $('<div class="rtt-nd-phan"><h3></h3><p class="rtt-nd-ghi"></p><div class="rtt-nd-o"></div></div>').appendTo($nd);
		$p.find('h3').text(tieu); $p.find('.rtt-nd-ghi').html(ghi);
		return $p.find('.rtt-nd-o');
	};
	var o = function (ten) { return $kho.find('.acf-field[data-name="' + ten + '"]').first(); },
		nhan = function ($f, t) { $f.find('> .acf-label label').first().contents().filter(function () { return this.nodeType === 3; }).first().replaceWith(t); return $f; };
	var $p1 = phan('Phần 1 · Giới thiệu & điểm nhấn', 'Đoạn giới thiệu = <b>khung soạn thảo đầu trang</b> (bài viết chính). Trong bài, đoạn in đậm «Điểm nổi bật…» kèm danh sách gạch đầu dòng sẽ hiện thành ô ★ Điểm nổi bật. Không có đoạn đó thì dùng ô «Điểm nổi bật» dưới đây.');
	$('.acf-field[data-key="field_rtbt_h2_1"], .acf-field[data-key="field_rtbt_h2_ten"]').prependTo($p1);
	nhan(o('endow_single_product'), 'Điểm nổi bật (dùng khi bài không có đoạn «Điểm nổi bật»)').appendTo($p1);
	nhan(o('time_single_product'), 'Giờ tour (vd 07:30 – 16:00)').appendTo($p1);
	nhan(o('info_single_product'), 'Thông tin nhanh (thời gian, điểm xuất phát…) — hiện ở đầu trang, dòng «Xuất phát» dùng cho chữ điểm xuất phát').appendTo($p1);
	var $p24 = phan('Phần 2 · Lịch trình  —  Phần 3 · Bao gồm & không bao gồm  —  Phần 4 · Chính sách & lưu ý',
		'<b>Tiêu đề H2 của Phần 2, 3, 4 = tên khối đầu tiên của phần đó</b> — muốn đổi H2 thì sửa thẳng ô «Tên khối» (vd «Lịch trình tour 3 đảo Phú Quốc 1 ngày»). Khối đầu là 2 thẻ cạnh nhau (Lưu ý / Chính sách) thì H2 tự ghép theo tên ngắn.<br>Mỗi khối hiện ở phần nào: ô «Hiện ở phần» cạnh tên khối (mặc định tự động theo tên):<br>• tên có «Bao gồm» / «Không bao gồm» → <b>Phần 3</b> · • tên có «Lịch trình», «Menu / Thực đơn», «Điểm đến / tham quan», «Vui chơi», «Video» → <b>Phần 2</b> (mốc giờ dạng «07:30 – 08:00 · …» hiện thành dòng thời gian) · • tên khác → <b>Phần 4</b><br>• Kiểu «Hình ảnh» → ảnh đầu trang · • Kiểu hỏi đáp (FAQs) → cuối Phần 4 · • Kiểu «Chi tiết tour» (journeys): mỗi khối con tự vào phần theo tên khối con.');
	nhan(o('list_desc_single_product'), 'Các khối nội dung trang tour').appendTo($p24);
	var $khac = $('<details class="rtt-nd-khac"><summary>Ô khác — chỉ giao diện cũ dùng / ít dùng (tour liên quan, banner, ưu điểm, brochure…)</summary><div class="rtt-nd-o"></div></details>').appendTo($nd);
	$kho.find('> .acf-fields > .acf-field').appendTo($khac.find('.rtt-nd-o'));
	$kho.children().appendTo($khac.find('.rtt-nd-o')); // input ẩn của ACF (giữ trong form)
	$kho.remove();
	/* nhãn «hiện ở Phần …» cho từng khối (cùng quy tắc với rooty_tnd_vao ở trang ngoài) */
	var vao = function (t) {
		t = String(t || '').toLowerCase();
		if (t.indexOf('bao gồm') >= 0) return ['p3', 'Phần 3 · Bao gồm'];
		if (/lịch trình|menu|thực đơn|điểm đến|điểm tham quan|vui chơi|video/.test(t)) return ['p2', 'Phần 2 · Lịch trình'];
		return ['p4', 'Phần 4 · Chính sách & lưu ý'];
	};
	var vietNd = { title_list_desc_single_product: 'Tên khối (quyết định hiện ở phần nào)', select_type_list_desc_single_product: 'Kiểu khối',
		faqs_list_desc_single_product: 'Các khối con / câu hỏi (tên + nội dung)', title_faqs_list_desc_single_product: 'Tên khối con', desc_faqs_list_desc_single_product: 'Nội dung',
		normal_list_desc_single_product: 'Nội dung khối', gallery_list_desc_single_product: 'Ảnh của khối' };
	/* Ô «Hiện ở phần» cho từng khối / khối con (chị Hân 21/12/2026): mặc định tự động theo tên, chọn khác thì ghi vào ô ẩn rt_bt_phan (JSON tên khối → phần) */
	var $pm = $('.acf-field[data-key="field_rtbt_phan"]').addClass('rt-tnd-an').find('textarea'), pmap = {};
	try { pmap = JSON.parse($pm.val() || '{}') || {}; } catch (e) { pmap = {}; }
	function chon($dau, ten) {
		var k = String(ten).toLowerCase().trim(), tu = vao(ten), v = pmap[k] || '', $s = $dau.find('select.rtt-nd-chon');
		if (!$s.length) {
			$s = $('<select class="rtt-nd-chon" title="Hiện ở phần nào trên trang tour"></select>').appendTo($dau).on('change', function () {
				var kk = $(this).data('k');
				if (this.value) pmap[kk] = this.value; else delete pmap[kk];
				$pm.val(JSON.stringify(pmap));
			});
		}
		$s.data('k', k).html('<option value="">Tự động theo tên → ' + tu[1] + '</option><option value="p2">Phần 2 · Lịch trình</option><option value="p3">Phần 3 · Bao gồm & không bao gồm</option><option value="p4">Phần 4 · Chính sách & lưu ý</option><option value="an">Ẩn khỏi trang mới</option>').val(v)
			.attr('class', 'rtt-nd-chon rtt-nd-' + (v || tu[0]));
	}
	function gan() {
		var $l = $p24.find('[data-name="list_desc_single_product"]');
		$.each(vietNd, function (k, t) { $l.find('.acf-field[data-name="' + k + '"] > .acf-label label, th[data-name="' + k + '"]').each(function () { var n = $(this).contents().filter(function () { return this.nodeType === 3 && $.trim(this.nodeValue); }).first(); if (n.length && n[0].nodeValue !== t) n.replaceWith(t); }); });
		$l.find('> .acf-input > .acf-repeater > table > tbody > .acf-row:not(.acf-clone)').each(function () {
			var $r = $(this), loai = $r.find('[data-name="select_type_list_desc_single_product"] select').first().val() || '',
				td = $.trim($r.find('[data-name="title_list_desc_single_product"] input').first().val() || ''), n;
			if (loai === 'gal') n = ['anh', 'Ảnh đầu trang'];
			else if (loai === 'faqs') n = ['p4', 'Cuối Phần 4 · Hỏi đáp'];
			else if (loai === 'journeys') n = ['nhieu', 'Chia theo tên từng khối con ↓'];
			else n = td ? vao(td) : ['an', 'Chưa có tên khối → không hiện'];
			var $b = $r.find('> .acf-row-handle.order .rtt-nd-nhan, .rtt-nd-nhan-dau').first();
			var $dau = $r.find('[data-name="title_list_desc_single_product"] > .acf-label').first();
			$dau.find('.rtt-nd-nhan').remove();
			if (td && loai !== 'gal' && loai !== 'faqs' && loai !== 'journeys') chon($dau, td);
			else { $dau.find('select.rtt-nd-chon').remove(); $('<span class="rtt-nd-nhan"></span>').addClass('rtt-nd-' + n[0]).text(n[1]).appendTo($dau); }
			if (loai === 'journeys') {
				$r.find('[data-name="faqs_list_desc_single_product"] .acf-row:not(.acf-clone)').each(function () {
					var $c = $(this), tc = $.trim($c.find('[data-name="title_faqs_list_desc_single_product"] input').first().val() || '') || td, m = vao(tc),
						$d = $c.find('[data-name="title_faqs_list_desc_single_product"] > .acf-label').first();
					$d.find('.rtt-nd-nhan').remove();
					if (tc) chon($d, tc);
				});
			}
		});
	}
	gan();
	$(document).on('input change', '#rtt-cms-nd input, #rtt-cms-nd select:not(.rtt-nd-chon)', function () { clearTimeout(gan.t); gan.t = setTimeout(gan, 200); });
	if (window.acf) acf.addAction('append', function () { setTimeout(gan, 50); });
	/* Hộp phụ ít dùng: thu gọn sẵn */
	var phu = /WP Rocket|Cookiebanner|Insert Script|Content AI|Link Suggestions|Brands|Hạng Sao|Loại hình nơi ở|Loại hình vé|Loại hình du lịch|WPCode Page Scripts|Reviews|Product data/i;
	$('#poststuff .postbox').each(function () {
		if (phu.test($(this).find('.postbox-header h2').text())) $(this).addClass('closed');
	});

	/* Lịch giá tour ghép theo ngày / tháng: chọn gói → chọn ngày (cả tháng, T7–CN…) → nhập giá hoặc % → ghi thành các dòng «Giá theo ngày đi».
	   Dòng «đến ngày» trống (áp từ ngày đó trở đi) giữ nguyên, đứng sau các dòng có khoảng ngày (khoảng ngày được ưu tiên). */
	var pad = function (n) { return (n < 10 ? '0' : '') + n; }, iso = function (d) { return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()); },
		ngay = function (s) { var p = s.split('-'); return new Date(+p[0], +p[1] - 1, +p[2]); }, sau = function (s) { var d = ngay(s); d.setDate(d.getDate() + 1); return iso(d); },
		so = function ($i) { var v = $.trim($i.val() || ''); return v === '' ? '' : +v; }, k = function (n) { n = +n || 0; return n ? (n % 1000 ? n.toLocaleString('vi-VN') : (n / 1000).toLocaleString('vi-VN') + 'k') : '—'; },
		f8 = function (v) { return v && v.length === 8 ? v.slice(0, 4) + '-' + v.slice(4, 6) + '-' + v.slice(6) : ''; },
		tien = function (n) { return Number(n).toLocaleString('vi-VN') + ' đ'; };
	function dsGoi() {
		var out = [];
		$tg.find('.acf-row:not(.acf-clone)').each(function () {
			var t = $.trim($(this).find('[data-name="title_type_product_tour"] input').val() || '');
			if (t) out.push({ ten: t, nl: so($(this).find('[data-name="price_type_product_tour"] input')), te: so($(this).find('[data-name="price_child_type_product_tour"] input')) });
		});
		return out;
	}
	function dong() {
		var out = [];
		$l.find('.acf-row:not(.acf-clone)').each(function () {
			var $r = $(this), tu = f8($r.find('[data-key="field_rtgnd_tu"] input[type=hidden]').val());
			if (!tu) return;
			out.push({ $r: $r, goi: $.trim($r.find('[data-key="field_rtgnd_goi"] input').val() || ''), tu: tu, den: f8($r.find('[data-key="field_rtgnd_den"] input[type=hidden]').val()),
				nl: so($r.find('[data-key="field_rtgnd_nl"] input')), te: so($r.find('[data-key="field_rtgnd_te"] input')), ghi: $.trim($r.find('[data-key="field_rtgnd_ghi"] input').val() || '') });
		});
		return out;
	}
	var chuan = function (s) { return String(s).toLowerCase().replace(/\s+/g, ' ').trim(); };
	function giaNgay(d, g, rows) {
		for (var i = 0; i < rows.length; i++) {
			var r = rows[i];
			if (chuan(r.goi) === chuan(g.ten) && r.tu <= d && d <= (r.den || '9999-12-31')) return { nl: r.nl || g.nl, te: r.te || g.te, ghi: r.ghi, le: /[+-]\d+%$|đ\/khách$/.test(r.ghi) };
		}
		return { nl: g.nl, te: g.te, ghi: '' };
	}
	var $cal = $('<div class="rtgl"><div class="rtgl-goi"></div>'
		+ '<div class="rtgl-dau"><button type="button" class="button rtgl-lui">‹</button><span class="rtgl-thang"></span><button type="button" class="button rtgl-toi">›</button>'
		+ '<button type="button" class="button rtgl-ca">Chọn cả tháng</button><button type="button" class="button rtgl-cn">Chọn T7 – CN</button><button type="button" class="button rtgl-tt">Chọn T2 – T6</button><button type="button" class="button-link rtgl-bo">Bỏ chọn</button></div>'
		+ '<div class="rtgl-thu"><span>T2</span><span>T3</span><span>T4</span><span>T5</span><span>T6</span><span>T7</span><span>CN</span></div><div class="rtgl-luoi"></div>'
		+ '<p class="rtgl-chu"><span class="rtgl-mau rtgl-rieng"></span>Giá theo ngày <span class="rtgl-mau rtgl-le"></span>Đợt lễ Tết <span class="rtgl-mau"></span>Giá thường · Bấm ngày để chọn, giữ Shift để chọn liền một khoảng.</p>'
		+ '<div class="rtgl-nhap"><strong class="rtgl-dem"></strong><label>Người lớn (đ)<input type="number" min="0" step="1000" class="rtgl-nl"></label><label>Trẻ em (đ)<input type="number" min="0" step="1000" class="rtgl-te"></label>'
		+ '<label>Hoặc tăng / giảm (%)<input type="number" step="1" class="rtgl-pt" placeholder="vd 20 hoặc -10"></label><label>Ghi chú hiện cho khách<input type="text" class="rtgl-ghi" placeholder="vd: Giá mùa cao điểm"></label>'
		+ '<button type="button" class="button button-primary rtgl-ap">Áp giá cho ngày đã chọn</button><button type="button" class="button rtgl-xoa">Về giá thường</button></div>'
		+ '<p class="rtgl-chu">Ô giá trống = giữ giá thường của gói. Lịch tự ghi thành các dòng khoảng ngày trong bảng bên dưới; bấm «Update» của sản phẩm để lưu.</p></div>');
	$cal.insertBefore($l.find('> .acf-input'));
	$l.find('> .acf-input').addClass('rtgl-bang-an');
	$('<button type="button" class="button-link">Xem / sửa dạng bảng khoảng ngày ▾</button>').insertAfter($cal).on('click', function () {
		var $t = $l.find('> .acf-input').toggleClass('rtgl-bang-an');
		$(this).text($t.hasClass('rtgl-bang-an') ? 'Xem / sửa dạng bảng khoảng ngày ▾' : 'Thu bảng khoảng ngày ▴');
	});
	var now = new Date(), st = { y: now.getFullYear(), m: now.getMonth(), chon: {}, cuoi: '', g: 0 };
	function ve() {
		var gs = dsGoi(), g = gs[st.g] || gs[0], rows = dong(), hom = iso(new Date()), d0 = new Date(st.y, st.m, 1), lech = (d0.getDay() + 6) % 7, n = new Date(st.y, st.m + 1, 0).getDate(), h = '';
		$cal.find('.rtgl-goi').html($.map(gs, function (x, i) { return '<button type="button" data-g="' + i + '" class="' + (i === st.g ? 'on' : '') + '">' + $('<i>').text(x.ten).html() + ' · ' + k(x.nl) + '</button>'; }).join(''));
		$cal.find('.rtgl-thang').text('Tháng ' + (st.m + 1) + '/' + st.y);
		if (!g) { $cal.find('.rtgl-luoi').html('<p>Chưa có gói ở bảng «Gói dịch vụ».</p>'); return; }
		for (var i = 0; i < lech; i++) h += '<span class="rtgl-o rtgl-trong"></span>';
		for (var dd = 1; dd <= n; dd++) {
			var d = st.y + '-' + pad(st.m + 1) + '-' + pad(dd), x = giaNgay(d, g, rows);
			h += '<button type="button" data-d="' + d + '" title="' + (x.ghi || '').replace(/"/g, '') + '" class="rtgl-o' + (x.ghi ? (x.le ? ' rtgl-le' : ' rtgl-rieng') : '') + (st.chon[d] ? ' rtgl-chon' : '') + (d < hom ? ' rtgl-qua' : '') + '"><b>' + dd + '</b><small>' + k(x.nl) + '</small></button>';
		}
		$cal.find('.rtgl-luoi').html(h);
		var c = Object.keys(st.chon).length;
		$cal.find('.rtgl-dem').text(c ? 'Đã chọn ' + c + ' ngày' : 'Chưa chọn ngày nào');
	}
	function ghi(gia) {
		var gs = dsGoi(), g = gs[st.g], rows = dong(), field = acf.getField($l), map = {}, giu = [];
		if (!g) return;
		$.each(rows, function (i, r) {
			if (chuan(r.goi) !== chuan(g.ten) || !r.den) { giu.push(r); return; }
			for (var d = r.tu; d <= r.den; d = sau(d)) if (!map[d]) map[d] = { nl: r.nl, te: r.te, ghi: r.ghi };
		});
		$.each(st.chon, function (d) { if (gia) map[d] = typeof gia === 'function' ? gia(d) : gia; else delete map[d]; });
		var ds = Object.keys(map).sort(), kh = [], cung = function (a, b) { return a.nl === b.nl && a.te === b.te && a.ghi === b.ghi; };
		$.each(ds, function (i, d) { var cu = kh[kh.length - 1]; if (cu && sau(cu.den) === d && cung(cu, map[d])) cu.den = d; else kh.push($.extend({ tu: d, den: d }, map[d])); });
		$.each(rows, function (i, r) { if (giu.indexOf(r) < 0) r.$r.remove(); });
		var them = function (x) {
			var $r = field.add();
			$r.find('[data-key="field_rtgnd_goi"] input').val(g.ten);
			$.each([['field_rtgnd_tu', x.tu], ['field_rtgnd_den', x.den]], function (j, y) { var p = y[1].split('-'); $r.find('[data-key="' + y[0] + '"] input[type=hidden]').val(p.join('')); $r.find('[data-key="' + y[0] + '"] input.input').val(p[2] + '/' + p[1] + '/' + p[0]); });
			$r.find('[data-key="field_rtgnd_nl"] input').val(x.nl); $r.find('[data-key="field_rtgnd_te"] input').val(x.te); $r.find('[data-key="field_rtgnd_ghi"] input').val(x.ghi);
			return $r;
		};
		var moi = $.map(kh, them);
		// khoảng ngày của gói này lên đầu bảng (được ưu tiên hơn dòng «trở đi»)
		var $tb = $l.find('.acf-repeater > table > tbody');
		$.each(moi.reverse(), function (i, $r) { $r.prependTo($tb); });
		field.render && field.render();
		st.chon = {};
		ve();
	}
	$cal.on('click', '.rtgl-goi button', function () { st.g = +$(this).data('g'); st.chon = {}; ve(); });
	$cal.on('click', '.rtgl-lui, .rtgl-toi', function () { var d = new Date(st.y, st.m + ($(this).hasClass('rtgl-toi') ? 1 : -1), 1); st.y = d.getFullYear(); st.m = d.getMonth(); ve(); });
	$cal.on('click', '.rtgl-luoi .rtgl-o[data-d]', function (e) {
		var d = $(this).data('d');
		if (e.shiftKey && st.cuoi) { var a = st.cuoi < d ? st.cuoi : d, b = st.cuoi < d ? d : st.cuoi; for (var x = a; x <= b; x = sau(x)) st.chon[x] = 1; }
		else if (st.chon[d]) delete st.chon[d]; else st.chon[d] = 1;
		st.cuoi = d; ve();
	});
	$cal.on('click', '.rtgl-ca, .rtgl-cn, .rtgl-tt, .rtgl-bo', function () {
		var n = new Date(st.y, st.m + 1, 0).getDate(), c = this.className;
		if (/rtgl-bo/.test(c)) st.chon = {};
		else for (var i = 1; i <= n; i++) { var t = new Date(st.y, st.m, i).getDay(), cuoi = t === 0 || t === 6; if (/rtgl-ca/.test(c) || (/rtgl-cn/.test(c) && cuoi) || (/rtgl-tt/.test(c) && !cuoi)) st.chon[st.y + '-' + pad(st.m + 1) + '-' + pad(i)] = 1; }
		ve();
	});
	$cal.on('click', '.rtgl-ap', function () {
		if (!Object.keys(st.chon).length) { alert('Chọn ít nhất 1 ngày trên lịch.'); return; }
		var g = dsGoi()[st.g], pt = $.trim($cal.find('.rtgl-pt').val() || ''), gh = $.trim($cal.find('.rtgl-ghi').val() || ''), nl = so($cal.find('.rtgl-nl')), te = so($cal.find('.rtgl-te')), rows = dong();
		if (pt !== '' && +pt) {
			var p = +pt, tinh = function (v) { return v ? Math.round(v * (100 + p) / 100 / 1000) * 1000 : ''; };
			// % tính trên giá thường của từng ngày (bỏ qua các dòng đã nhập cho chính ngày đó bằng lịch)
			ghi(function (d) { var b = giaNgay(d, g, rows.filter(function (r) { return !r.den; })); return { nl: tinh(b.nl), te: tinh(b.te), ghi: (gh ? gh + ', ' : '') + (p > 0 ? '+' : '') + p + '%' }; });
		} else if (nl === '' && te === '') { alert('Nhập giá người lớn / trẻ em hoặc % tăng / giảm.'); return; }
		else ghi({ nl: nl, te: te, ghi: gh });
		$cal.find('.rtgl-nl, .rtgl-te, .rtgl-pt').val('');
	});
	$cal.on('click', '.rtgl-xoa', function () {
		var c = Object.keys(st.chon).length;
		if (!c) { alert('Chọn ngày cần trả về giá thường.'); return; }
		if (confirm('Bỏ giá theo ngày của ' + c + ' ngày đã chọn, về giá thường?')) ghi(null);
	});
	$(document).on('change input', '#rtt-cms-goi input, #rtt-cms-gnd .acf-repeater input', function () { ve(); });
	if (window.acf) acf.addAction('append', function () { setTimeout(ve, 30); });
	ve();
});
</script>
	<?php
}, 30 );

/** Trang chi tiết tour mới. */
function rooty_tnd_trang( $pid ) {
	$ten  = get_the_title( $pid );
	$GLOBALS['rooty_tnd_phan'] = (array) ( json_decode( (string) get_field( 'rt_bt_phan', rooty_tnd_vi( $pid ) ), true ) ?: array() );
	$goi  = rooty_tnd_goi( $pid );
	$p    = function_exists( 'wc_get_product' ) ? wc_get_product( $pid ) : null;
	$sao  = $p && $p->get_review_count() ? array( rtrim( rtrim( number_format( (float) $p->get_average_rating(), 1, ',', '' ), '0' ), ',' ), (int) $p->get_review_count() ) : null;
	$tg   = trim( (string) get_field( 'time_single_product', $pid ) );
	$info = array();
	foreach ( (array) get_field( 'info_single_product', $pid ) as $r ) {
		if ( is_array( $r ) && '' !== trim( (string) ( $r['desc_info_single_product'] ?? '' ) ) ) {
			$info[] = array( rtrim( trim( (string) $r['title_info_single_product'] ), ':' ), trim( (string) $r['desc_info_single_product'] ) );
		}
	}
	$xp = '';
	foreach ( $info as $r ) {
		if ( false !== mb_stripos( $r[0], 'xuất phát' ) ) {
			$xp = $r[1];
		}
	}
	// Ảnh: ảnh đại diện + ảnh mục «Hình ảnh»
	// Ảnh: ảnh mục «Hình ảnh» như mẫu; không có mới dùng ảnh đại diện (ảnh bìa có chữ)
	$anh = array();
	$muc = rooty_tnd_muc( $pid );
	foreach ( $muc as $m ) {
		if ( 'gal' === ( $m['select_type_list_desc_single_product'] ?? '' ) ) {
			foreach ( (array) ( $m['gallery_list_desc_single_product'] ?? array() ) as $a ) {
				$anh[] = rooty_tnd_anh_id( $a );
			}
		}
	}
	if ( ! array_filter( $anh ) && get_post_thumbnail_id( $pid ) ) {
		$anh[] = (int) get_post_thumbnail_id( $pid );
	}
	$anh = array_values( array_unique( array_filter( $anh ) ) );
	// Nội dung theme chia vào 4 phần như mẫu, giữ nguyên tiêu đề H2 của từng mục (mục «Chi tiết tour» gồm nhiều khối → chia khối theo tên, H2 giữ một lần)
	$phan = array( 'itinerary' => '', 'included' => '', 'policy' => '' );
	$the  = array( 'itinerary' => array(), 'included' => array(), 'policy' => array() );
	$bg   = array(); // mục thường «Bao gồm» / «Không bao gồm» tách riêng → ghép thành 2 thẻ
	$them = array(); // khối lịch trình mẫu không có (tuyến cano, điểm đến, video…) → «Xem thêm» (vẫn có trong trang cho SEO)
	$faq  = '';
	foreach ( $muc as $i => $m ) {
		$loai = $m['select_type_list_desc_single_product'] ?? '';
		$td   = trim( (string) ( $m['title_list_desc_single_product'] ?? '' ) );
		if ( 'faqs' === $loai ) {
			$ds = '';
			foreach ( (array) ( $m['faqs_list_desc_single_product'] ?? array() ) as $q ) {
				$hoi = trim( (string) ( $q['title_faqs_list_desc_single_product'] ?? '' ) );
				if ( $hoi ) {
					$ds .= '<details class="rtt-faq"><summary>' . esc_html( $hoi ) . '</summary><div class="rtt-rich">' . rooty_tnd_html( $q['desc_faqs_list_desc_single_product'] ?? '' ) . '</div></details>';
				}
			}
			$faq .= $ds ? ( $td ? '<h3>' . esc_html( $td ) . '</h3>' : '' ) . $ds : '';
			continue;
		}
		if ( 'gal' === $loai || '' === $td ) {
			continue;
		}
		if ( 'journeys' === $loai ) {
			$khoi = array( 'itinerary' => array(), 'included' => array(), 'policy' => array() );
			$bgj  = array();
			foreach ( (array) ( $m['faqs_list_desc_single_product'] ?? array() ) as $b ) {
				$tieu = trim( (string) ( $b['title_faqs_list_desc_single_product'] ?? '' ) );
				$noi  = rooty_tnd_html( $b['desc_faqs_list_desc_single_product'] ?? '' );
				if ( ! trim( wp_strip_all_tags( $noi, true ) ) && ! preg_match( '/<(img|iframe)/', $noi ) ) {
					continue;
				}
				$vao = rooty_tnd_vao( $tieu ?: $td );
				if ( 'an' === $vao ) {
					continue;
				}
				// bỏ tiêu đề «Lịch trình chi tiết» (dòng thời gian đứng ngay dưới nhãn «Phần 2 · Lịch trình»)
				$h3  = $tieu ? '<h3>' . esc_html( $tieu ) . '</h3>' : '';
				if ( 'itinerary' === $vao ) {
					$menu = preg_match( '/menu|thực đơn/iu', $tieu ) ? rooty_tnd_menu( $tieu, $noi ) : null;
					$moc  = rooty_tnd_moc( $noi );
					if ( $menu ) {
						$khoi[ $vao ][] = array( rooty_tnd_thu_tu( $tieu ), count( $khoi[ $vao ] ), $menu );
						continue;
					}
					if ( false === strpos( $moc, 'rtt-moc' ) ) {
						$them[] = array( $tieu, '<div class="rtt-lt">' . $h3 . '<div class="rtt-rich">' . $noi . '</div></div>' );
						continue;
					}
					$noi = '<div class="rtt-rich rtt-tl">' . $moc . '</div>';
				} elseif ( 'included' === $vao && ( $hai = rooty_tnd_tach_bao_gom( $noi ) ) ) {
					$noi = rooty_tnd_the_doi( $hai[0], $hai[1] );
				} elseif ( 'included' === $vao ) {
					$bgj[] = array( $tieu, $noi ); // khối con «Bao gồm» / «Không bao gồm» riêng → gộp thành 2 thẻ sau vòng lặp
					continue;
				} else {
					$noi = '<div class="rtt-rich">' . $noi . '</div>';
				}
				$khoi[ $vao ][] = array( rooty_tnd_thu_tu( $tieu ), count( $khoi[ $vao ] ), '<div class="rtt-lt' . ( 'policy' === $vao ? ' rtt-card' : '' ) . '">' . $h3 . $noi . '</div>' );
			}
			if ( $bgj ) { // chị Hân 22/12/2026: bao gồm / không bao gồm cùng kiểu thẻ gọn ở mọi tour; tên khối «bao gồm» đầu tiên giữ làm H3 (thành H2 Phần 3)
				$ok = '';
				$no = '';
				$t1 = '';
				foreach ( $bgj as $x ) {
					if ( preg_match( '/không|chưa/iu', $x[0] ) ) {
						$no .= $x[1];
					} else {
						$t1  = $t1 ?: $x[0];
						$ok .= $x[1];
					}
				}
				$khoi['included'][] = array( 9, count( $khoi['included'] ), ( $t1 ? '<h3>' . esc_html( $t1 ) . '</h3>' : '' ) . rooty_tnd_the_doi( $ok, $no ) );
				$bgj = array();
			}
			// chị Hân 21/12/2026: bỏ tiêu đề chung «Chi tiết tour» (phần đã có nhãn «Phần 2 · Lịch trình»)
			$h2 = preg_match( '/^chi tiết tour$/iu', $td ) ? '' : '<h3 id="muc-' . (int) $i . '">' . esc_html( $td ) . '</h3>';
			foreach ( $khoi as $vao => $ds ) {
				if ( ! $ds ) {
					continue;
				}
				if ( 'itinerary' === $vao ) {
					usort( $ds, function ( $a, $b ) { return $a[0] <=> $b[0] ?: $a[1] <=> $b[1]; } );
				}
				if ( $h2 ) {
					$the[ $vao ][] = $h2;
					$h2            = '';
				}
				foreach ( $ds as $x ) {
					$the[ $vao ][] = $x[2];
				}
			}
			continue;
		}
		$noi = rooty_tnd_html( $m['normal_list_desc_single_product'] ?? '' );
		if ( ! trim( wp_strip_all_tags( $noi, true ) ) && ! preg_match( '/<(img|iframe)/', $noi ) ) {
			continue;
		}
		$vao = rooty_tnd_vao( $td );
		if ( 'an' === $vao ) {
			continue;
		}
		if ( 'itinerary' === $vao && false === strpos( rooty_tnd_moc( $noi ), 'rtt-moc' ) ) {
			$them[] = array( $td, '<div class="rtt-muc" id="muc-' . (int) $i . '"><h3>' . esc_html( $td ) . '</h3><div class="rtt-rich">' . $noi . '</div></div>' );
			continue;
		}
		if ( 'itinerary' === $vao ) {
			$noi = '<div class="rtt-rich rtt-tl">' . rooty_tnd_moc( $noi ) . '</div>';
		} elseif ( 'included' === $vao && ( $hai = rooty_tnd_tach_bao_gom( $noi ) ) ) {
			$noi = rooty_tnd_the_doi( $hai[0], $hai[1] );
		} else {
			if ( 'included' === $vao ) {
				$bg[] = array( $i, $td, $noi, count( $the['included'] ) );
			}
			$noi = '<div class="rtt-rich">' . $noi . '</div>';
		}
		$the[ $vao ][] = '<div class="rtt-muc' . ( 'policy' === $vao ? ' rtt-card' : '' ) . '" id="muc-' . (int) $i . '"><h3>' . esc_html( $td ) . '</h3>' . $noi . '</div>';
	}
	// «Bao gồm» và «Không bao gồm» là 2 mục riêng → 2 thẻ cạnh nhau, mỗi thẻ giữ H2 của mục
	if ( 2 === count( $bg ) && 2 === count( $the['included'] ) && preg_match( '/không|chưa/iu', $bg[1][1] ) ) {
		$the['included'] = array( rooty_tnd_the_doi( $bg[0][2], $bg[1][2], '<h3 id="muc-' . (int) $bg[0][0] . '">' . esc_html( $bg[0][1] ) . '</h3>', '<h3 id="muc-' . (int) $bg[1][0] . '">' . esc_html( $bg[1][1] ) . '</h3>' ) );
	}
	// Chính sách & lưu ý: từ 2 thẻ trở lên → đặt cạnh nhau như mẫu (H2 của mục «Chi tiết tour» nếu có đứng trên)
	foreach ( $the as $vao => $ds ) {
		if ( 'policy' === $vao ) {
			$the_cs = array_filter( $ds, function ( $x ) { return false !== strpos( substr( $x, 0, 60 ), 'rtt-card' ); } );
			$con    = array_diff_key( $ds, $the_cs );
			$the_cs = array_values( $the_cs );
			$phan[ $vao ] = implode( '', $con ) . ( count( $the_cs ) > 1 ? '<div class="rtt-cards rtt-cards-cs">' . implode( '', $the_cs ) . '</div>' : str_replace( ' rtt-card"', '"', implode( '', $the_cs ) ) );
		} else {
			$phan[ $vao ] = implode( '', $ds );
		}
	}
	if ( $them ) {
		$phan['itinerary'] .= '<details class="rtt-them"><summary>Xem thêm: ' . esc_html( implode( ' · ', array_filter( array_column( $them, 0 ) ) ) ) . '</summary><div class="rtt-them-noi">' . implode( '', array_column( $them, 1 ) ) . '</div></details>';
	}
	$phan['policy'] .= $faq;
	$tg = rooty_tnd_gio_html( $phan['itinerary'] ) ?: $tg;
	$bai = apply_filters( 'the_content', (string) get_post_field( 'post_content', $pid ) );
	$co_hl = false;
	$bai   = preg_replace_callback( '#<p[^>]*>\s*<strong>\s*Điểm nổi bật[^<]*</strong>\s*</p>\s*<ul[^>]*>(.*?)</ul>#isu', function ( $x ) use ( &$co_hl ) {
		$co_hl = true;
		return '<div class="rtt-hl"><p class="rtt-hl-t">★ Điểm nổi bật của tour</p><ul>' . $x[1] . '</ul></div>';
	}, $bai, 1 );
	$hl  = array();
	foreach ( (array) get_field( 'endow_single_product', $pid ) as $r ) {
		if ( is_array( $r ) && '' !== trim( (string) ( $r['title_endow_single_product'] ?? '' ) ) ) {
			$hl[] = trim( $r['title_endow_single_product'] );
		}
	}
	$tab = array(
		'overview'  => array( 'Giới thiệu', 'Phần 1 · Giới thiệu & điểm nhấn' ),
		'itinerary' => array( 'Lịch trình', 'Phần 2 · Lịch trình' ),
		'included'  => array( 'Bao gồm & Không bao gồm', 'Phần 3 · Bao gồm & không bao gồm' ),
		'policy'    => array( 'Chính sách', 'Phần 4 · Chính sách & lưu ý' ),
	);
	// H2 từng phần dạng câu hỏi có tên tour (luật GEO: không dùng H2 rỗng nghĩa) — sửa ở CMS tab ④, trống thì tự ghép
	$vi_id = rooty_tnd_vi( $pid );
	$tn    = trim( (string) get_field( 'rt_bt_h2_ten', $vi_id ) );
	if ( '' === $tn ) {
		$tn = trim( (string) preg_split( '/\s+[–—-]\s+|:/u', html_entity_decode( wp_strip_all_tags( $ten ), ENT_QUOTES, 'UTF-8' ) )[0] );
	}
	$tn_giua = mb_strtolower( mb_substr( $tn, 0, 1 ) ) . mb_substr( $tn, 1 );
	$tn_dau  = mb_strtoupper( mb_substr( $tn, 0, 1 ) ) . mb_substr( $tn, 1 );
	$h2_mac  = array( 1 => $tn_dau . ' có gì nổi bật?', 2 => 'Lịch trình ' . $tn_giua, 3 => $tn_dau . ' bao gồm những gì?', 4 => 'Chính sách & lưu ý khi đi ' . $tn_giua );
	// Phần 1: ô «H2 Phần 1» (CMS) hoặc tự ghép. Phần 2–4 (chị Hân 22/12/2026): H2 = tên khối đầu tiên của phần (sửa thẳng ô «Tên khối»),
	// khối đó không lặp lại tiêu đề H3; khối đầu nằm trong 2 thẻ cạnh nhau (vd «Lưu ý» / «Chính sách») thì giữ tên thẻ, H2 tự ghép.
	$tab['overview'][1] = 'Phần 1 · ' . ( trim( (string) get_field( 'rt_bt_h2_1', $vi_id ) ) ?: $h2_mac[1] );
	foreach ( array( 'itinerary' => 2, 'included' => 3, 'policy' => 4 ) as $k => $n ) {
		$tieu = '';
		if ( preg_match( '#<h3[^>]*>(.*?)</h3>#su', $phan[ $k ], $x, PREG_OFFSET_CAPTURE ) && false === strpos( substr( $phan[ $k ], 0, $x[0][1] ), 'rtt-cards' ) ) {
			$tieu       = trim( html_entity_decode( wp_strip_all_tags( $x[1][0] ), ENT_QUOTES, 'UTF-8' ) );
			$phan[ $k ] = substr_replace( $phan[ $k ], '', $x[0][1], strlen( $x[0][0] ) );
		}
		$tab[ $k ][1] = 'Phần ' . $n . ' · ' . ( $tieu ?: $h2_mac[ $n ] );
	}
	// Gói mặc định: gói đầu tiên có giá
	$chon = 0;
	foreach ( $goi as $j => $g ) {
		if ( $g['nl'] ) {
			$chon = $j;
			break;
		}
	}
	$g0  = $goi[ $chon ] ?? array( 'nl' => 0, 'te' => 0, 'goc' => 0, 'ghi' => '' );
	$cao = rooty_tnd_chieu_cao( $muc );
	$cfg = rooty_tnd_cfg( $pid );
	$opt = rooty_tnd_opt();
	$bt  = $cfg ? array( 'cfg' => $cfg, 'opt' => array( 'ty_gia' => $opt['ty_gia'], 'xe' => $opt['xe'], 'seawalker' => $cfg['seawalker'] ? $opt['seawalker'] : array(), 'vung' => $opt['vung'], 'chot_gio' => $opt['chot_gio'], 'chot_ngay' => $opt['chot_ngay'] ) ) : null;
	$dm  = url_to_postid( home_url( '/tour-phu-quoc-trong-ngay/' ) );
	$img = function ( $id, $size, $attr = '' ) use ( $ten ) {
		$src = wp_get_attachment_image_src( $id, $size );
		$big = wp_get_attachment_image_src( $id, 'full' );
		$alt = trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) ) ?: wp_strip_all_tags( $ten ); // ảnh thiếu alt → tên tour
		return $src ? '<img src="' . esc_url( $src[0] ) . '" data-full="' . esc_url( $big ? $big[0] : $src[0] ) . '" alt="' . esc_attr( $alt ) . '" width="' . (int) $src[1] . '" height="' . (int) $src[2] . '"' . $attr . '>' : '';
	};
	ob_start();
	?>
<main class="rt-tour-v2" data-product-id="<?php echo (int) $pid; ?>">
  <div class="rtt-wrap">
    <nav class="rtt-crumb" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Trang chủ</a> › <a href="<?php echo esc_url( $dm ? get_permalink( $dm ) : home_url( '/tour-phu-quoc-trong-ngay/' ) ); ?>">Tour Phú Quốc trong ngày</a> › <span aria-current="page"><?php echo esc_html( $ten ); ?></span></nav>
    <div class="rtt-badges"><span class="rtt-badge rtt-badge-o">🚤 Tour trong ngày</span><?php foreach ( array_slice( $hl, 0, 2 ) as $b ) : ?><span class="rtt-badge"><?php echo esc_html( $b ); ?></span><?php endforeach; ?><?php if ( $phan['itinerary'] ) : ?><button type="button" class="rtt-tai" data-tai>⬇ Tải lịch trình</button><?php endif; ?></div>
    <div class="rtt-head">
      <h1><?php echo esc_html( $ten ); ?></h1>
      <div class="rtt-meta">
        <?php if ( $sao ) : ?><span class="rtt-star">★ <?php echo esc_html( $sao[0] ); ?>/5 <em>(<?php echo (int) $sao[1]; ?> đánh giá)</em></span><?php endif; ?>
        <?php if ( $xp ) : ?><span>📍 <?php echo esc_html( $xp ); ?></span><?php endif; ?>
        <?php if ( $tg ) : ?><span>🕒 <?php echo esc_html( $tg ); ?></span><?php endif; ?>
      </div>
    </div>
    <?php if ( $anh ) : ?>
    <div class="rtt-gal" data-n="<?php echo count( $anh ); ?>">
      <?php foreach ( array_slice( $anh, 0, 4 ) as $k => $a ) : ?>
      <button type="button" class="rtt-gal-i rtt-gal-<?php echo (int) $k; ?>" data-i="<?php echo (int) $k; ?>"><?php echo $img( $a, $k ? 'large' : 'full', $k ? ' loading="lazy"' : ' fetchpriority="high"' ); // phpcs:ignore ?><?php if ( ! $k ) : ?><span class="rtt-gal-zoom"></span><?php elseif ( trim( (string) get_post_meta( $a, '_wp_attachment_image_alt', true ) ) ) : ?><span class="rtt-gal-cap"><?php echo esc_html( get_post_meta( $a, '_wp_attachment_image_alt', true ) ); ?></span><?php endif; ?><?php if ( 3 === $k && count( $anh ) > 4 ) : ?><span class="rtt-gal-more">+<?php echo count( $anh ) - 4; ?> ảnh</span><?php endif; ?></button>
      <?php endforeach; ?>
      <div class="rtt-gal-all" hidden><?php foreach ( $anh as $a ) { $s = wp_get_attachment_image_src( $a, 'full' ); if ( $s ) { echo '<i data-src="' . esc_url( $s[0] ) . '" data-alt="' . esc_attr( get_post_meta( $a, '_wp_attachment_image_alt', true ) ) . '"></i>'; } } ?></div>
    </div>
    <?php endif; ?>
    <div class="rtt-grid">
      <div class="rtt-main">
        <nav class="rtt-tabs" aria-label="Mục lục tour"><?php foreach ( $tab as $k => $t ) : if ( 'overview' !== $k && ! $phan[ $k ] ) { continue; } ?><a href="#sec-<?php echo esc_attr( $k ); ?>"><?php echo esc_html( $t[0] ); ?></a><?php endforeach; ?></nav>
        <section id="sec-overview" class="rtt-sec">
          <h2 class="rtt-part" data-so="Phần 1 · "><?php echo esc_html( preg_replace( '/^Phần \d+ · /u', '', $tab['overview'][1] ) ); ?></h2>
          <?php if ( trim( wp_strip_all_tags( $bai ) ) ) : ?><div class="rtt-rich rtt-bai"><?php echo $bai; // phpcs:ignore ?></div><?php endif; ?>
          <?php if ( $hl && ! $co_hl ) : ?><div class="rtt-hl"><p class="rtt-hl-t">★ Điểm nổi bật của tour</p><ul><?php foreach ( $hl as $b ) : ?><li><?php echo esc_html( $b ); ?></li><?php endforeach; ?></ul></div><?php endif; ?>
        </section>
        <?php foreach ( array( 'itinerary', 'included', 'policy' ) as $k ) : if ( ! $phan[ $k ] ) { continue; } ?>
        <section id="sec-<?php echo esc_attr( $k ); ?>" class="rtt-sec">
          <h2 class="rtt-part" data-so="<?php echo esc_attr( preg_replace( '/^(Phần \d+ · ).*$/u', '$1', $tab[ $k ][1] ) ); ?>"><?php echo esc_html( preg_replace( '/^Phần \d+ · /u', '', $tab[ $k ][1] ) ); ?></h2>
          <?php echo $phan[ $k ]; // phpcs:ignore ?>
        </section>
        <?php endforeach; ?>
      </div>
      <aside class="rtt-book" id="dat-tour" aria-label="Đặt tour">
        <form class="rtt-form" novalidate data-goi="<?php echo esc_attr( wp_json_encode( $goi ) ); ?>" data-chon="<?php echo (int) $chon; ?>" data-ten="<?php echo esc_attr( $ten ); ?>" data-pid="<?php echo (int) $pid; ?>" data-cfg="<?php echo esc_attr( wp_json_encode( $bt ) ); ?>">
          <div class="rtt-price-box">
            <div class="rtt-lbl-hang"><p class="rtt-lbl">Đơn giá / người lớn</p></div>
            <div class="rtt-price"><strong data-gia><?php echo $g0['nl'] ? esc_html( rooty_tnd_tien( $g0['nl'] ) ) : 'Liên hệ'; ?></strong><s data-goc hidden></s></div>
            <p class="rtt-ngay-ghi" data-ngay-ghi hidden></p>
          </div>
          <div class="rtt-step"><label class="rtt-step-t" for="rtt-ngay">1. Ngày khởi hành</label>
            <input type="date" id="rtt-ngay" name="ngay" min="<?php echo esc_attr( function_exists( 'rooty_tnd_ngay_som' ) ? rooty_tnd_ngay_som() : wp_date( 'Y-m-d' ) ); ?>" required></div>
          <div class="rtt-step"><p class="rtt-step-t"><span>2. Chọn loại tour</span><?php if ( $bt && $bt['cfg']['rieng_bat'] ) : ?><button type="button" class="rtt-bg-mo" data-bg-mo>Bảng giá tour riêng →</button><?php endif; ?></p>
            <div class="rtt-goi"><?php foreach ( $goi as $j => $g ) : ?><button type="button" data-i="<?php echo (int) $j; ?>" aria-pressed="<?php echo $j === $chon ? 'true' : 'false'; ?>"><?php echo esc_html( $g['ten'] ); ?></button><?php endforeach; ?></div>
            <p class="rtt-goi-ghi" data-goi-ghi hidden></p></div>
          <div class="rtt-dat" data-dat>
            <div class="rtt-step"><p class="rtt-step-t">3. Số lượng hành khách</p>
              <div class="rtt-sl<?php echo $cao['free'] ? ' rtt-sl-3' : ''; ?>">
                <div class="rtt-sl-i" data-loai="nl"><p>Người lớn</p><small><?php echo esc_html( $cao['nl'] ); ?></small><div class="rtt-cnt"><button type="button" data-b="-1" aria-label="Bớt người lớn">−</button><output>1</output><button type="button" data-b="1" aria-label="Thêm người lớn">+</button></div></div>
                <div class="rtt-sl-i" data-loai="te"><p>Trẻ em</p><small><?php echo esc_html( $cao['te'] ); ?></small><div class="rtt-cnt"><button type="button" data-b="-1" aria-label="Bớt trẻ em">−</button><output>0</output><button type="button" data-b="1" aria-label="Thêm trẻ em">+</button></div></div>
                <?php if ( $cao['free'] ) : ?><div class="rtt-sl-i" data-loai="eb"><p>Em bé</p><small><?php echo esc_html( $cao['free'] ); ?> (miễn phí)</small><div class="rtt-cnt"><button type="button" data-b="-1" aria-label="Bớt em bé">−</button><output>0</output><button type="button" data-b="1" aria-label="Thêm em bé">+</button></div></div><?php endif; ?>
              </div></div>
            <div class="rtt-step rtt-box"><p class="rtt-step-t"><label for="rtt-don">4. Điểm đón / trả khách</label><span class="rtt-don-nhan" data-don-nhan hidden></span></p>
              <select class="rtt-don-chon" data-don-chon aria-label="Khu vực đón" hidden></select>
              <p class="rtt-don-ghi" data-don-ghi hidden></p>
              <div class="rtt-o-dc"><input type="text" id="rtt-don" name="address" placeholder="Nhập tên khách sạn / resort / địa chỉ đón *" autocomplete="off" required><ul class="rtt-goiy" data-goiy hidden></ul></div>
              <?php if ( $bt && $bt['opt']['vung'] ) : ?><div class="rtt-bd" data-bd>
                <p class="rtt-bd-ghi">(chỉ một số khu ngoài trung tâm có phụ thu).</p>
                <label class="rtt-chk rtt-bd-tra" data-bd-tra hidden><span>Trả khách ở điểm khác (chỉ tính phụ thu mức cao hơn)</span><input type="checkbox" data-bd-tra-chk></label>
                <div class="rtt-o-dc" data-bd-tra-o hidden><input type="text" name="address_tra" placeholder="Địa chỉ trả khách" autocomplete="off" aria-label="Địa chỉ trả khách"><ul class="rtt-goiy" data-goiy-tra hidden></ul></div>
                <label class="rtt-chk" data-tu-tuc hidden><span data-tu-tuc-chu></span><input type="checkbox" data-tu-tuc-chk></label>
              </div><?php endif; ?>
              <p class="rtt-bd-vh" data-bd-vh hidden>Vận hành sẽ xác nhận phụ thu qua Zalo</p>
              <div class="rtt-hl-hang" data-hl hidden><div><p>Hành lý chiếm ghế xe (+<span data-hl-gia></span>/ghế)</p><small>Chỉ tính khi dùng ghế xe ghép để hành lý</small></div><div class="rtt-cnt" data-hl-cnt><button type="button" data-b="-1" aria-label="Bớt ghế hành lý">−</button><output>0</output><button type="button" data-b="1" aria-label="Thêm ghế hành lý">+</button></div></div></div>
            <details class="rtt-tc" data-tc><summary><span>Thêm tuỳ chọn</span><small data-tc-tom>Dịch vụ, khách cũ, lặn biển, ghi chú</small></summary><div class="rtt-tc-noi"><?php // chị Hân 22/12/2026: bước 5–7 gộp dưới điểm đón, đóng sẵn ?>
            <div class="rtt-step rtt-box" data-dv><p class="rtt-step-t">5. Tùy chọn dịch vụ, HDV &amp; khách cũ</p>
              <label class="rtt-chk" data-an hidden><span data-an-chu></span><input type="checkbox" name="khong_an"></label>
              <label class="rtt-chk" data-ve hidden><span data-ve-chu></span><input type="checkbox" name="them_ve"></label>
              <div class="rtt-hdv" data-hdv hidden><label for="rtt-hdv">Hướng dẫn viên (tour riêng):</label><select id="rtt-hdv" data-hdv-chon></select></div>
              <div class="rtt-cu"><p><span>Khách cũ đặt lại tour (−10%):</span><a href="https://zalo.me/0886068886" target="_blank" rel="noopener">Chat Zalo CSKH</a></p>
                <input type="tel" name="khach_cu" inputmode="tel" placeholder="SĐT đã đi tour với Rooty Trip" aria-label="SĐT khách cũ">
                <small>Giảm 10% trên giá tour sau ưu đãi · CSKH xác nhận sau khi đặt, chưa trừ trong tạm tính</small></div></div>
            <div class="rtt-step rtt-box rtt-them-dv" data-sw hidden><p class="rtt-step-t"><span>🤿 6. Trải nghiệm lặn biển & thể thao biển</span><button type="button" class="rtt-sw-mo" data-sw-mo aria-expanded="false">Mở chọn</button></p>
              <small class="rtt-sw-phu">Chọn số lượng muốn thêm vào đơn</small><div class="rtt-sw-ds" data-sw-ds hidden></div></div>
            <div class="rtt-step rtt-box"><label class="rtt-step-t" for="rtt-ghi"><span><span data-so-ghi>7</span>. Ghi chú cho Rooty Trip</span></label>
              <textarea id="rtt-ghi" name="note" rows="3" placeholder="Ví dụ: 1 suất ăn chay, có người lớn tuổi, cần xuất hóa đơn, giờ đón mong muốn…"></textarea></div>
            </div></details>
            <div class="rtt-step rtt-box rtt-tam"><p class="rtt-step-t"><span><span data-so-tam>8</span>. Tạm tính giá tour</span><span class="rtt-tk" data-tk hidden></span></p><div class="rtt-tam-chon" data-chon-tom></div><div data-dong></div>
              <div class="rtt-tong"><div><span>Tổng thanh toán trọn gói</span><?php if ( $bt && $bt['cfg']['vat'] ) : ?><small><?php echo esc_html( $bt['cfg']['vat'] ); ?></small><?php endif; ?></div><strong data-tong></strong></div></div>
            <div class="rtt-nut"><button type="submit" class="rtt-pay">Thanh toán ngay</button><a class="rtt-tv" href="https://zalo.me/0886068886" target="_blank" rel="noopener">Tư vấn</a></div>
            <p class="rtt-msg" role="status" aria-live="polite" hidden></p>
            <?php if ( $bt && $bt['cfg']['huy'] ) : ?><p class="rtt-huy"><?php echo esc_html( $bt['cfg']['huy'] ); ?></p><?php endif; ?>
          </div>
          <div class="rtt-lh" data-lh hidden><p data-lh-chu>Gói này chưa có giá đặt online. Vui lòng liên hệ Rooty Trip để được báo giá.</p>
            <div class="rtt-nut"><a class="rtt-pay" href="tel:0886068886">Gọi 088.606.8886</a><a class="rtt-tv" href="https://zalo.me/0886068886" target="_blank" rel="noopener">Chat Zalo</a></div></div>
        </form>
      </aside>
    </div>
  </div>
  <div class="rtt-pm" hidden role="dialog" aria-modal="true" aria-labelledby="rtt-pm-t">
    <form class="rtt-pm-box" novalidate>
      <div class="rtt-pm-dau"><div><span class="rtt-pm-nho">Xác nhận đặt tour</span><p class="rtt-pm-t" id="rtt-pm-t"><?php echo esc_html( $ten ); ?></p></div><button type="button" class="rtt-pm-x" aria-label="Đóng">✕</button></div>
      <div class="rtt-pm-tom" data-pm-tom></div>
      <div class="rtt-pm-2">
        <label>Họ và tên *<input type="text" name="name" autocomplete="name" required></label>
        <label>Số điện thoại / Zalo *<input type="tel" name="phone" autocomplete="tel" inputmode="tel" pattern="[0-9 +.()-]{9,}" required></label>
      </div>
      <label>Email nhận xác nhận *<input type="email" name="email" autocomplete="email" required></label>
      <button type="submit" class="rtt-pay">Xác nhận &amp; thanh toán</button>
      <div class="rtt-human" hidden></div><p class="rtt-msg" role="status" aria-live="polite" hidden></p>
    </form>
  </div>
  <?php if ( $bt && $bt['cfg']['rieng_bat'] ) : $co_te = (bool) array_filter( array_column( $bt['cfg']['rieng_bac'], 'te' ), 'is_int' ); $pt = rtrim( rtrim( number_format( (float) $bt['cfg']['rieng_giam_pt'], 1, ',', '' ), '0' ), ',' ); ?>
  <?php
	// Bảng giá tour riêng như mẫu: mỗi số khách một dòng (từ mức tối thiểu đến bậc cuối), tổng đoàn = số khách × giá, cột ưu đãi theo % giảm CMS
	$bac_r = $bt['cfg']['rieng_bac'];
	$den_c = 0;
	foreach ( $bac_r as $b2 ) {
		$den_c = max( $den_c, (int) ( $b2['den'] ?: $b2['tu'] ) );
	}
	$giam_r = (float) $bt['cfg']['rieng_giam_pt'] > 0 ? $bt['cfg']['rieng_giam'] : 'khong';
	?>
  <div class="rtt-bg" hidden role="dialog" aria-modal="true" aria-labelledby="rtt-bg-t"><div class="rtt-bg-box">
    <div class="rtt-pm-dau rtt-bg-dau"><div><span class="rtt-pm-nho">Trọn gói<?php echo $bt['cfg']['vat'] ? ' · ' . esc_html( $bt['cfg']['vat'] ) : ''; ?></span><p class="rtt-pm-t" id="rtt-bg-t">Bảng giá tour riêng</p></div><button type="button" class="rtt-pm-x" data-bg-x aria-label="Đóng">✕</button></div>
    <div class="rtt-bg-mo-ta"><p>Tour riêng đi theo lịch trình tour, thời gian linh động tại từng điểm. Giá mỗi khách tính theo tổng số khách trong đoàn (tối thiểu <?php echo (int) $bt['cfg']['rieng_min']; ?> khách); trẻ em 1m – dưới 1m4 tính 1/2 vé<?php
		if ( 'luon' === $giam_r ) {
			echo '; giảm ' . esc_html( $pt ) . '%';
		} elseif ( 'tu10' === $giam_r ) {
			echo '; từ 10 vé giảm ' . esc_html( $pt ) . '%';
		}
		?>.</p></div>
    <div class="rtt-bg-cuon"><table class="rtt-bg-bang"><thead><tr><th>Số khách</th><th>Giá / khách</th><th>Tổng đoàn (người lớn)</th><th>Ưu đãi</th></tr></thead><tbody>
    <?php
	for ( $n = (int) $bt['cfg']['rieng_min']; $n <= $den_c; $n++ ) {
		$b3 = null;
		foreach ( $bac_r as $b2 ) {
			if ( $n >= $b2['tu'] && ( '' === $b2['den'] || 0 === $b2['den'] || $n <= $b2['den'] ) ) {
				$b3 = $b2;
			}
		}
		$mo  = $b3 && $n === $den_c && ( '' === $b3['den'] || 0 === $b3['den'] );
		$ud  = ( 'luon' === $giam_r || ( 'tu10' === $giam_r && $n >= 10 ) ) ? 'Giảm ' . $pt . '%' : '—';
		echo '<tr><td>' . $n . ( $mo ? '+' : '' ) . ' khách</td>';
		echo $b3 && $b3['nl'] ? '<td class="rtt-bg-gia">' . esc_html( rooty_tnd_tien( $b3['nl'] ) ) . '</td><td>' . esc_html( rooty_tnd_tien( $n * $b3['nl'] ) ) . '</td>' : '<td colspan="2">Điều hành báo giá</td>';
		echo '<td class="rtt-bg-ud">' . esc_html( $ud ) . '</td></tr>';
	}
	?>
    </tbody></table></div>
    <div class="rtt-bg-luu"><p class="rtt-bg-luu-t">Lưu ý tour riêng:</p>
      <p>• <strong>Trẻ em (1m00 – 1m39):</strong> tính 1/2 vé<?php echo $co_te ? ' theo cột giá trẻ em của bảng giá' : ''; ?>; <strong>em bé (&lt; 1m):</strong> miễn phí.</p>
      <p>• <strong>Đoàn dưới <?php echo (int) $bt['cfg']['rieng_min']; ?> khách:</strong> trả bằng tổng tiền mức <?php echo (int) $bt['cfg']['rieng_min']; ?> khách.</p>
      <?php if ( 'khong' !== $giam_r ) : ?><p>• <strong>Ưu đãi:</strong> giá trong bảng là giá trước ưu đãi; phần giảm <?php echo esc_html( $pt ); ?>% trừ khi đặt.</p><?php endif; ?>
      <?php if ( $bt['cfg']['ve_nl'] ) : ?><p>• <strong>Chưa gồm <?php echo esc_html( $bt['cfg']['ve_ten'] ); ?>:</strong> <?php echo esc_html( rooty_tnd_tien( $bt['cfg']['ve_nl'] ) ) . ' / người lớn' . ( $bt['cfg']['ve_te'] ? ', ' . esc_html( rooty_tnd_tien( $bt['cfg']['ve_te'] ) ) . ' / trẻ em' : '' ) . ( $bt['cfg']['ve_tu_chon'] ? ' (khách chọn thêm)' : '' ); ?>.</p><?php endif; ?>
    </div>
  </div></div>
  <?php endif; ?>
  <div class="rtt-mbar"><p><small>Giá từ</small><strong data-mgia><?php echo $g0['nl'] ? esc_html( rooty_tnd_tien( $g0['nl'] ) ) : 'Liên hệ'; ?></strong></p><a href="#dat-tour">Đặt tour ngay</a></div>
  <div class="rtt-lb" hidden><button type="button" class="rtt-lb-x" aria-label="Đóng">×</button><button type="button" class="rtt-lb-p" aria-label="Ảnh trước">‹</button><figure><img alt=""><figcaption></figcaption></figure><button type="button" class="rtt-lb-n" aria-label="Ảnh sau">›</button></div>
</main>
	<?php
	return ob_get_clean();
}

add_action( 'template_redirect', function () {
	if ( is_admin() || ! is_singular( 'product' ) ) {
		return;
	}
	$xem = isset( $_GET['giao_dien'] ) && 'moi' === $_GET['giao_dien'];
	$id  = get_queried_object_id();
	if ( ! $xem && ! rooty_tnd_bat( $id ) ) { // chưa bật cho khách: chỉ xem thử bằng ?giao_dien=moi
		return;
	}
	if ( ( defined( 'ICL_LANGUAGE_CODE' ) && 'vi' !== ICL_LANGUAGE_CODE ) || ! rooty_tnd_la( $id ) || ! rooty_tnd_goi( $id ) ) {
		return;
	}
	// Link xem thử ?giao_dien=moi: noindex. Trang đã bật cho khách: robots theo Rank Math. URL / title / canonical / schema giữ nguyên
	if ( $xem ) {
		add_filter( 'rank_math/frontend/robots', function ( $r ) {
			$r['index'] = 'noindex';
			return $r;
		} );
	}
	get_header();
	echo rooty_tnd_trang( $id ); // phpcs:ignore
	?>
<div class="rt-theme-bridge" hidden>
	<input type="hidden" class="m-product-id-default" value="<?php echo (int) $id; ?>">
	<div class="m-tour-class" data-no-price="Liên hệ" data-currency="đ" data-purchased="">
		<input type="text" class="m-date-start" value="">
		<input type="number" class="m-quantity-people" value="1">
		<input type="number" class="m-quantity-child" value="0">
		<span class="price-main-combo" data-price_total=""></span>
		<div class="spc-item active"><p class="text m-tour" data-price="" data-price-child="" data-price-surcharge="" data-note-type="" data-price-old=""></p></div>
		<a href="javascript:;" class="m-contact-product" data-action="checkout" data-submit-button="Xác nhận thông tin"></a>
	</div>
</div>
	<?php
	$popup = <<<'RTTND'
<div class="popup m-buy-product-popup" data-product-type="tour">
    <div class="container">
        <div class="popup-con">
            <div class="popup-wr">
                <div class="popup-w">
                    <div class="tour-wrapper">
                        <h2 class="t-title-four mb-24" data-aos="fade-down-cus">
                            Nhập thông tin để hoàn tất đặt tour                        </h2>

                        <div class="dnor side">
                            <div class="dnor-item side-nine">
                                <div class="tour-form">

{{CF7}}
                                </div>
                            </div>

                            <div class="dnor-item side-three">
                                <div class="side-fixed">
                                    <div class="side-fixed-wrap">
                                        <div class="sidebar">
                                            <div class="sidebar-block" data-aos="flip-right">
                                                <div class="sidebar-wrap sidebar-shadown">
                                                    <div class="all">
                                                        <h3 class="t-title-four mb-16 f-mid voucher-title">
                                                            Thông tin đặt tour                                                        </h3>

                                                        <div class="all-block">
                                                            <div class="cmini-item">
                                                                <div class="cmini-img">
                                                                    {{THUMB}}
                                                                </div>
                                                                <div class="cmini-content">
                                                                    <h3 class="cmini-name">{{TITLE}}</h3>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="all-block">
                                                            <div class="all-fl mb-8s quantity-people">
                                                                <p class="t14">
                                                                    Người lớn                                                                </p>
                                                                <p class="t14 fw-7 m-wrap-price-people"></p>
                                                            </div>

                                                            <div class="all-fl mb-8s m-quantity-child-1" style="display:none;">
                                                                <p class="t14">
                                                                    Trẻ em                                                                </p>
                                                                <p class="t14 fw-7 m-wrap-price-child"></p>
                                                            </div>
                                                        </div>

                                                        <div class="all-block m-surcharge-hotel" style="display:none;">
                                                            <div class="all-fl mb-8s">
                                                                <p class="t14">
                                                                    Tổng phụ thu                                                                </p>
                                                                <p class="t14 fw-7 price-sub surcharge-price-main"></p>
                                                            </div>
                                                        </div>

                                                        <div class="all-block date-hotel">
                                                            <div class="all-fl mb-8s">
                                                                <p class="t14">
                                                                    Ngày khởi hành                                                                </p>
                                                                <p class="t14 fw-7 m-start-date"></p>
                                                            </div>
                                                        </div>

                                                                                                                    <div class="all-block type-combo" style="display:none;">
                                                                <div class="all-fl mb-8s">
                                                                    <p class="t14">
                                                                        Loại tour                                                                    </p>
                                                                    <p class="t14 fw-7 m-type-combo"></p>
                                                                </div>
                                                            </div>

                                                        <div class="all-block total-order">
                                                            <p class="all-title fw-7 mb-8">
                                                                Tổng tiền                                                            </p>
                                                            <div class="all-fl mb-8s">
                                                                <p class="t14 all-price price m-total-price"></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="side-close">
                                        <i class="fas fa-times close icon"></i>
                                    </div>
                                </div>

                                <div class="side-open">
                                    <div class="side-open-wrap">
                                        <i class="fas fa-angle-left icon"></i>
                                    </div>
                                </div>

                                <div class="side-overlay"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="popup-close">
                    <i class="fas fa-times"></i>
                </div>
            </div>
        </div>
    </div>
</div>
RTTND;
	echo strtr( $popup, array(
		'{{CF7}}'   => do_shortcode( '[contact-form-7 id="' . ROOTY_TND_CF7 . '"]' ),
		'{{TITLE}}' => esc_html( get_the_title( $id ) ),
		'{{THUMB}}' => get_the_post_thumbnail( $id, 'medium', array( 'class' => 'thumbnail-type-hotel-form', 'alt' => '' ) ),
	) );
	?>
<style id="rt-tour-css">
<?php echo <<<'RTTND'
/* Rooty · Tour trong ngày giao diện mới (snippet riêng, chị Hân 19/12/2026) — theo mẫu rootyphuquoc.netlify.app/chi-tiet-tour/
   Mọi quy tắc bọc trong .rt-tour-v2 để không đụng header, footer của theme. */
@import url('https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap');

.rt-tour-v2 {
  --t-dk: #31827b; --t-dk-2: #266862; --t-ink: #122226; --t-muted: #5b6b70; --t-line: #dce9e6;
  --t-soft: #eef6f5; --t-bg: #ffffff; --t-gia: #e05a44; --t-o: #f97316; --t-r: 14px;
  font-family: 'Be Vietnam Pro', system-ui, -apple-system, 'Segoe UI', sans-serif;
  color: var(--t-ink); background: var(--t-bg); font-size: 15px; line-height: 1.65; padding: 0 0 56px;
}
.rt-tour-v2 * { box-sizing: border-box; }
.rt-tour-v2 [hidden] { display: none !important; } /* thuộc tính hidden thắng display:flex/grid của từng khối */
.rt-tour-v2 img { max-width: 100%; height: auto; display: block; }
.rt-tour-v2 button, .rt-tour-v2 input, .rt-tour-v2 textarea { font: inherit; color: inherit; }
.rtt-wrap { max-width: 1280px; margin: 0 auto; padding: 18px 24px 0; } /* khung 1280px như mẫu */
.rtt-crumb { font-size: 13px; color: var(--t-muted); margin-bottom: 14px; }
.rtt-crumb a { color: var(--t-muted); text-decoration: none; }
.rtt-crumb a:hover { color: var(--t-dk); }
.rtt-crumb span { color: var(--t-dk); font-weight: 600; }

.rtt-badges { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 10px; }
.rtt-badge { font-size: 12px; font-weight: 600; padding: 4px 10px; border-radius: 999px; background: var(--t-soft); color: var(--t-dk-2); border: 1px solid var(--t-line); }
.rtt-badge-o { background: #f97316; color: #fff; border-color: #f97316; text-transform: uppercase; letter-spacing: .02em; }
.rtt-tai { margin-left: auto; display: inline-flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 700; color: var(--t-ink); background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 5px 12px; cursor: pointer; }
.rtt-tai:hover { border-color: var(--t-dk); color: var(--t-dk); }
.rtt-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 10px 24px; margin-bottom: 16px; }
.rtt-head h1 { margin: 0; font-size: clamp(24px, 3.2vw, 34px); line-height: 1.25; font-weight: 800; color: var(--t-dk); max-width: 760px; }
.rtt-head h1 { flex: 1 1 520px; }
.rtt-meta { flex: 0 1 auto; justify-content: flex-end; display: flex; flex-wrap: wrap; gap: 8px 16px; font-size: 13px; color: var(--t-ink); align-items: center; }
.rtt-star { background: #fdf8e7; border: 1px solid #fcd34d; color: #b45309; padding: 3px 10px; border-radius: 999px; font-weight: 700; }
.rtt-star em { font-style: normal; font-weight: 500; color: var(--t-muted); }

/* Ảnh ghép như mẫu: 1 ảnh lớn + 3 ảnh nhỏ */
.rtt-gal { display: grid; grid-template-columns: 2fr 1fr 1fr; grid-template-rows: 186px 186px; gap: 8px; border-radius: 18px; overflow: hidden; margin-bottom: 22px; }
.rtt-gal-i { position: relative; padding: 0; border: 0; cursor: zoom-in; overflow: hidden; background: var(--t-soft); }
.rtt-gal-i img { width: 100%; height: 100%; object-fit: cover; transition: transform .4s; }
.rtt-gal-i:hover img { transform: scale(1.04); }
.rtt-gal-0 { grid-row: 1 / 3; }
.rtt-gal-3 { grid-column: 2 / 4; }
.rtt-gal[data-n="1"] { grid-template-columns: 1fr; grid-template-rows: 380px; }
.rtt-gal[data-n="2"] .rtt-gal-1, .rtt-gal[data-n="3"] .rtt-gal-2 { grid-column: 2 / 4; }
.rtt-gal[data-n="2"] .rtt-gal-1 { grid-row: 1 / 3; }
.rtt-gal-zoom, .rtt-gal-more { position: absolute; left: 12px; bottom: 12px; background: rgba(18, 34, 38, .72); color: #fff; font-size: 12px; font-weight: 600; padding: 5px 10px; border-radius: 999px; }
.rtt-gal-more { left: auto; right: 12px; }
.rtt-gal-cap { position: absolute; left: 0; right: 0; bottom: 0; padding: 24px 12px 10px; text-align: left; color: #fff; font-size: 12px; font-weight: 700; background: linear-gradient(transparent, rgba(0, 0, 0, .55)); }
.rtt-gal-3 .rtt-gal-more { bottom: 34px; }

.rtt-grid { display: grid; grid-template-columns: minmax(0, 1fr) 448px; gap: 32px; align-items: start; }
.rtt-tabs { position: sticky; top: 60px; z-index: 5; display: flex; gap: 4px; overflow-x: auto; background: #fff; border-bottom: 1px solid var(--t-line); padding: 8px 0; margin-bottom: 6px; }
.rtt-tabs a { white-space: nowrap; font-size: 13.5px; font-weight: 600; color: var(--t-ink); text-decoration: none; padding: 6px 12px; border-radius: 999px; }
.rtt-tabs a:hover, .rtt-tabs a.on { background: var(--t-soft); color: var(--t-dk); }
.rtt-sec { padding: 22px 0 8px; border-bottom: 1px solid var(--t-line); scroll-margin-top: 120px; }
.rtt-sec:last-child { border-bottom: 0; }
.rtt-part, h2.rtt-part { display: inline-block; font-size: 11.5px; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; color: var(--t-dk-2); background: var(--t-soft); border: 1px solid var(--t-line); padding: 4px 10px; border-radius: 999px; margin: 0 0 12px; line-height: 1.4; }
.rtt-sec h2 { margin: 6px 0 12px; font-size: 22px; line-height: 1.3; font-weight: 800; color: var(--t-dk); }
.rtt-sec h2.rtt-part { font-size: 13px; font-weight: 700; color: var(--t-dk-2); margin: 0 0 12px; line-height: 1.4; text-transform: none; letter-spacing: 0; }
.rtt-sec .rtt-muc > h3, .rtt-sec > h3[id^="muc-"] { margin: 6px 0 12px; font-size: 20px; line-height: 1.3; font-weight: 800; color: var(--t-dk); }
.rtt-sec h3 { margin: 16px 0 8px; font-size: 17px; font-weight: 700; color: var(--t-ink); }
.rtt-muc + .rtt-muc { margin-top: 22px; }
.rtt-rich { color: #33464c; }
.rtt-rich p { margin: 0 0 10px; }
.rtt-rich ul, .rtt-rich ol { margin: 0 0 12px; padding-left: 20px; }
.rtt-rich ul, .rtt-rich ul > li { list-style: disc; }
.rtt-rich ol, .rtt-rich ol > li { list-style: decimal; }
.rtt-rich strong, .rtt-rich b { font-weight: 700; color: var(--t-ink); }
/* đoạn chỉ có chữ đậm trong bài = tiêu đề nhỏ (chỉ đổi kiểu chữ, không đổi thẻ) */
.rtt-bai > p:first-child > strong:only-child { display: block; font-size: 22px; line-height: 1.35; font-weight: 800; color: var(--t-dk); margin: 4px 0 4px; }
.rtt-rich p > strong:only-child { font-size: 15.5px; }
.rtt-rich ol { list-style: decimal; }
.rtt-rich li { margin: 4px 0; }
.rtt-rich img { border-radius: 12px; margin: 8px 0; }
.rtt-rich a { color: var(--t-dk); }
.rtt-rich table { width: 100%; border-collapse: collapse; margin: 0 0 12px; font-size: 14px; }
.rtt-rich td, .rtt-rich th { border: 1px solid var(--t-line); padding: 6px 8px; }
.rtt-bai h2 { font-size: 21px; }

.rtt-main, .rtt-book { min-width: 0; }
.rtt-facts { display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 10px; margin: 0 0 18px; }
.rtt-facts div { background: #f6faf9; border: 1px solid var(--t-line); border-radius: 12px; padding: 10px 12px; }
.rtt-facts dt { font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .03em; color: var(--t-muted); }
.rtt-facts dd { margin: 2px 0 0; font-size: 14px; font-weight: 600; }
.rtt-hl { background: #f3fbf9; border: 1px solid var(--t-line); border-radius: var(--t-r); padding: 16px 18px; margin: 16px 0 10px; }
.rtt-hl-t { margin: 0 0 8px; font-weight: 800; }
.rtt-hl ul { list-style: none; margin: 0; padding: 0; display: grid; gap: 6px; }
.rtt-hl li { padding-left: 22px; position: relative; font-size: 14.5px; list-style: none !important; }
.rtt-hl li::before { content: "✓"; position: absolute; left: 0; color: var(--t-dk); font-weight: 800; }

/* Lịch trình dạng mốc giờ */
.rtt-tl { position: relative; padding-left: 24px; border-left: 2px solid #c9e1de; margin-left: 7px; }
/* Thẻ đôi như mẫu: Bao gồm ✓ / Không bao gồm ✕ · Chính sách & lưu ý */
.rtt-cards { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; align-items: stretch; } /* 2 thẻ cạnh nhau cao bằng nhau, đầu thẻ thẳng hàng */
.rtt-cards > .rtt-card { margin: 0 !important; }
.rtt-card { border-radius: var(--t-r); padding: 16px 18px; border: 1px solid var(--t-line); background: #f8fbfa; }
.rtt-muc.rtt-card + .rtt-muc.rtt-card { margin-top: 0; }
.rtt-card-ok { background: #f3fbf9; }
.rtt-card-no { background: #fff7ed; border-color: #fed7aa; }
.rtt-card-t { margin: 0 0 10px; font-weight: 800; font-size: 16px; display: flex; align-items: center; gap: 8px; }
.rtt-card-t span { display: inline-grid; place-items: center; width: 26px; height: 26px; border-radius: 8px; color: #fff; font-size: 14px; }
.rtt-card-ok .rtt-card-t span { background: var(--t-dk); }
.rtt-card-no .rtt-card-t span { background: #ea580c; }
.rtt-card .rtt-rich ul { list-style: none; padding-left: 0; }
.rtt-card .rtt-rich li { position: relative; padding-left: 22px; list-style: none; }
.rtt-card-ok .rtt-rich li::before { content: "✓"; position: absolute; left: 0; color: var(--t-dk); font-weight: 800; }
.rtt-card-no .rtt-rich li::before { content: "✕"; position: absolute; left: 0; color: #ea580c; font-weight: 800; }
.rtt-cards-cs .rtt-card h2, .rtt-cards-cs .rtt-card h3 { font-size: 18px; margin-top: 0; }
/* Bao gồm / Không bao gồm gọn (chị Hân 22/12/2026): 2 thẻ xếp chồng, danh sách 2 cột, ô phụ ưu đãi, dải ghi chú Lễ Tết */
.rtt-cards-bg { grid-template-columns: 1fr; gap: 12px; }
.rtt-cards-bg .rtt-card { padding: 18px 20px; }
.rtt-cards-bg .rtt-card-t { margin-bottom: 8px; }
.rtt-dem { margin-left: auto; font-size: 12px; font-weight: 700; color: var(--t-dk-2); background: #fff; border: 1px solid var(--t-line); border-radius: 999px; padding: 2px 10px; }
.rtt-cards-bg .rtt-rich > p:first-child { margin-top: 0; }
.rtt-card .rtt-rich ul.rtt-ds2 { display: grid; grid-template-columns: 1fr 1fr; gap: 6px 22px; margin: 0; }
.rtt-card .rtt-rich ul.rtt-ds2 li { margin: 0; line-height: 1.5; }
.rtt-bg-phu { margin-top: 14px; padding: 12px 14px; border-radius: 12px; background: #fff; border: 1px dashed #b9dcd6; font-size: 14px; }
.rtt-bg-phu p { margin: 0 0 6px; }
.rtt-bg-phu ul { margin: 0 0 10px; }
.rtt-bg-phu > :last-child { margin-bottom: 0; }
.rtt-bg-phu em { color: var(--t-muted); font-size: 13px; }
.rtt-card .rtt-rich ul.rtt-chip { display: flex; flex-wrap: wrap; gap: 6px; }
.rtt-card .rtt-rich ul.rtt-chip li { padding: 2px 10px; border-radius: 999px; background: var(--t-soft); font-size: 13px; margin: 0; }
.rtt-card .rtt-rich ul.rtt-chip li::before { content: none; }
.rtt-cards-bg .rtt-card-no { padding: 14px 20px; }
.rtt-cards-bg .rtt-card-no .rtt-card-t { margin-bottom: 4px; }
.rtt-cards-bg .rtt-card-no .rtt-rich > :last-child { margin-bottom: 0; }
.rtt-le { margin-top: 10px; padding: 10px 14px; border-radius: 10px; background: #fffbeb; border-left: 3px solid #f59e0b; font-size: 13.5px; color: #78350f; }
.rtt-le p { margin: 0; }
.rtt-le p + p { margin-top: 4px; }
.rtt-le em { font-style: normal; }
.rtt-cards .rtt-card > h2, .rtt-cards .rtt-card > h3 { font-size: 17px; margin: 0 0 10px; }
.rtt-lt + .rtt-lt { margin-top: 18px; }
.rtt-rich iframe { max-width: 100%; border-radius: 12px; }
.rtt-cards-cs .rtt-rich li::before { content: "•"; position: absolute; left: 6px; color: var(--t-dk); font-weight: 800; }
/* mốc giờ lịch trình như mẫu: chấm tròn + giờ · tên chặng chữ xanh đậm */
.rtt-tl p.rtt-moc { position: relative; margin: 16px 0 2px; }
.rtt-tl p.rtt-moc:first-child { margin-top: 0; }
.rtt-tl p.rtt-moc::before { content: ""; position: absolute; left: -32px; top: 5px; width: 12px; height: 12px; border-radius: 50%; background: var(--t-dk); box-shadow: 0 0 0 4px #eef6f5; }
.rtt-tl p.rtt-moc > strong { color: var(--t-dk); font-weight: 800; }
.rtt-menu-ghi { margin: 10px 0 0; font-size: 12.5px; color: var(--t-muted); }
/* Thực đơn dạng lưới ô đánh số như mẫu */
.rtt-menu { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 16px 18px; }
.rtt-menu h3 { margin: 0 0 6px; font-size: 17px; }
.rtt-menu h3::before { content: "🍽️ "; }
.rtt-menu-dan { margin: 0 0 12px; font-size: 13.5px; color: var(--t-muted); }
.rtt-menu-o { list-style: none !important; margin: 0; padding: 0; display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 8px; }
.rtt-menu-o li { list-style: none !important; display: flex; align-items: center; gap: 8px; background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 10px; font-size: 13px; font-weight: 600; color: var(--t-ink); line-height: 1.35; }
.rtt-menu-o li span { flex: none; width: 22px; height: 22px; border-radius: 6px; background: #eef6f5; color: var(--t-dk); font-size: 11px; font-weight: 800; display: grid; place-items: center; }
/* Khối mẫu không có → «Xem thêm» */
.rtt-them { margin-top: 18px; border: 1px solid #e2e8f0; border-radius: 12px; background: #fff; }
.rtt-them summary { cursor: pointer; padding: 12px 16px; font-weight: 700; font-size: 14px; color: var(--t-dk); list-style: none; }
.rtt-them summary::-webkit-details-marker { display: none; }
.rtt-them summary::after { content: " ▾"; }
.rtt-them[open] summary::after { content: " ▴"; }
.rtt-them-noi { padding: 0 16px 16px; }
.rtt-faq { border: 1px solid var(--t-line); border-radius: 12px; padding: 10px 14px; margin: 8px 0; }
.rtt-faq summary { cursor: pointer; font-weight: 700; }

/* Khung đặt tour — thông số theo mẫu netlify (viền 2px #c9e1de, bo 16px, đệm 24px; ô bước nền #f8fafc viền #e2e8f0 bo 12px) */
.rtt-book { position: sticky; top: 76px; align-self: start; border-radius: 16px; } /* chị Hân 21/12/2026: cố định khi cuộn, không thanh trượt trong khung; khung cao hơn màn hình thì JS đặt top âm để dừng ở đáy khung */
.rtt-form { background: #fff; border: 2px solid #c9e1de; border-radius: 16px; padding: 24px; }
.rtt-price-box { padding-bottom: 14px; border-bottom: 1px solid #e2e8f0; margin-bottom: 14px; }
.rtt-lbl { margin: 0; font-size: 11px; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; color: #64748b; }
.rtt-price { margin: 4px 0 0; display: flex; align-items: baseline; flex-wrap: wrap; gap: 8px; }
.rtt-price strong { font-size: 30px; font-weight: 800; color: #e05a44; line-height: 1.1; }
.rtt-price s { color: #94a3b8; font-size: 13px; font-weight: 600; }
.rtt-giam-tag { margin-left: auto; background: #fff7ed; border: 1px solid #fed7aa; color: #d97706; font-size: 10.5px; font-weight: 700; padding: 2px 10px; border-radius: 9999px; }
.rtt-ngay-ghi { margin: 6px 0 0; font-size: 12px; color: var(--t-dk-2); font-weight: 600; }
.rtt-step { margin: 0 0 16px; }
.rtt-step-t { display: flex; align-items: center; justify-content: space-between; gap: 8px; margin: 0 0 8px; font-size: 11px; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; color: #0f172a; }
.rtt-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px; }
/* «+ Thêm tuỳ chọn» dưới điểm đón: bước 5–7 đóng sẵn (chị Hân 22/12/2026) */
.rtt-tc { margin: 0 0 16px; border: 1px dashed #b9dcd6; border-radius: 12px; background: #fff; }
.rtt-tc > summary { cursor: pointer; list-style: none; display: flex; align-items: baseline; justify-content: space-between; gap: 8px; padding: 12px 14px; font-size: 11px; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; color: var(--t-dk); }
.rtt-tc > summary::-webkit-details-marker { display: none; }
.rtt-tc > summary span::before { content: "+ "; }
.rtt-tc[open] > summary span::before { content: "− "; }
.rtt-tc > summary small { font-size: 11px; font-weight: 500; letter-spacing: 0; text-transform: none; color: #64748b; text-align: right; }
.rtt-tc-noi { padding: 0 10px 2px; }
.rtt-tc-noi > .rtt-step { margin-bottom: 10px; }
.rtt-form input[type="date"], .rtt-form input[type="text"], .rtt-form input[type="tel"], .rtt-form textarea, .rtt-pm input {
  width: 100%; border: 1px solid #e2e8f0; border-radius: 12px; padding: 10px 12px; background: #f8fafc; margin: 0; font-size: 12px; font-weight: 700; color: #0f172a; }
.rtt-box input[type="text"], .rtt-box textarea { background: #fff; font-weight: 500; font-size: 13px; }
.rtt-form input:focus, .rtt-form textarea:focus, .rtt-pm input:focus { outline: 2px solid rgba(49, 130, 123, .3); border-color: var(--t-dk); }
.rtt-goi { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
.rtt-goi button { border: 1px solid #e2e8f0; background: #fff; border-radius: 12px; padding: 10px; font-weight: 600; font-size: 12px; color: #0f172a; cursor: pointer; }
.rtt-goi button[aria-pressed="true"] { border: 2px solid var(--t-dk); background: #eef6f5; font-weight: 700; padding: 9px; }
.rtt-goi-ghi { margin: 8px 0 0; font-size: 11px; color: #15803d; font-weight: 600; }
.rtt-sl { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
.rtt-sl-3 { grid-template-columns: repeat(3, 1fr); }
.rtt-sl-i { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 10px 6px; text-align: center; }
.rtt-sl-i[hidden] { display: none; }
.rtt-sl-i p { margin: 0; font-weight: 700; font-size: 12.5px; color: #0f172a; }
.rtt-sl-i small { display: block; font-size: 10px; color: #64748b; min-height: 14px; line-height: 1.3; }
.rtt-cnt { display: flex; align-items: center; justify-content: center; gap: 8px; margin-top: 6px; }
.rtt-cnt button { width: 22px; height: 22px; border-radius: 6px; border: 1px solid #e2e8f0; background: #fff; cursor: pointer; font-weight: 700; font-size: 12px; line-height: 1; padding: 0; }
.rtt-cnt button:disabled { opacity: .4; cursor: default; }
.rtt-cnt output { min-width: 14px; font-weight: 700; font-size: 13px; }
.rtt-tk { white-space: nowrap; background: #ea580c; color: #fff; font-size: 10.5px; padding: 2px 8px; border-radius: 9999px; letter-spacing: 0; text-transform: none; }
.rtt-tam p, .rtt-pm-tom p { display: flex; justify-content: space-between; gap: 8px; margin: 4px 0; font-size: 12.5px; color: #334155; }
.rtt-tam p strong, .rtt-pm-tom p strong { white-space: nowrap; color: #0f172a; }
.rtt-tam-goi { font-weight: 700; color: var(--t-dk-2) !important; }
.rtt-tam-chon { margin: 0 0 8px; padding: 0 0 8px; border-bottom: 1px dashed #e2e8f0; }
.rtt-tam-chon p { margin: 3px 0 !important; font-size: 12px !important; }
.rtt-tam-chon span { color: #64748b; white-space: nowrap; }
.rtt-tam-chon strong { white-space: normal !important; text-align: right; font-weight: 600; color: #0f172a; word-break: break-word; }
.rtt-tam-chon strong.rtt-tam-thieu { color: #b45309; font-weight: 500; }
.rtt-giam strong { color: var(--t-dk) !important; }
.rtt-tong { display: flex; justify-content: space-between; align-items: baseline; gap: 8px; border-top: 1px solid #e2e8f0; margin-top: 10px; padding-top: 10px; }
.rtt-tong span { font-weight: 800; font-size: 14px; color: #0f172a; }
.rtt-tong strong { font-size: 24px; font-weight: 800; color: #e05a44; }
.rtt-nut { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
.rtt-pay, .rtt-tv { display: flex; align-items: center; justify-content: center; border-radius: 12px; padding: 14px 12px; font-weight: 800; font-size: 14px; text-decoration: none; cursor: pointer; }
.rtt-pay { background: var(--t-dk); color: #fff !important; border: 0; }
.rtt-pay:hover { background: var(--t-dk-2); }
.rtt-pay:disabled { opacity: .6; cursor: wait; }
.rtt-tv { border: 2px solid var(--t-dk); color: var(--t-dk) !important; background: #fff; }
.rtt-msg { margin: 10px 0 0; font-size: 12.5px; color: #b45309; }
.rtt-human { margin-top: 10px; }
.rtt-lh p { margin: 0 0 12px; font-size: 14px; }

/* Cửa sổ xác nhận đặt tour (như mẫu) */
.rtt-pm { position: fixed; inset: 0; z-index: 99998; background: rgba(15, 23, 42, .55); display: flex; align-items: center; justify-content: center; padding: 16px; }
.rtt-pm[hidden] { display: none; }
.rtt-pm-box { background: #fff; border-radius: 18px; width: 100%; max-width: 460px; max-height: 92vh; overflow-y: auto; padding: 22px; display: grid; gap: 12px; font-family: 'Be Vietnam Pro', system-ui, sans-serif; }
.rtt-pm-dau { display: flex; justify-content: space-between; gap: 12px; align-items: flex-start; }
.rtt-pm-nho { font-size: 10.5px; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; color: var(--t-dk); background: #eef6f5; padding: 3px 10px; border-radius: 9999px; }
.rtt-pm-t { margin: 8px 0 0; font-size: 18px; font-weight: 800; color: #0f172a; line-height: 1.3; }
.rtt-pm-x { border: 0; background: #f1f5f9; width: 32px; height: 32px; border-radius: 50%; cursor: pointer; flex: none; }
.rtt-pm-tom { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 12px 14px; }
.rtt-pm-tong { border-top: 1px solid #e2e8f0; padding-top: 8px; margin-top: 8px !important; }
.rtt-pm-tong strong { color: #e05a44 !important; font-size: 18px; }
.rtt-pm-don { color: #64748b !important; font-size: 12px !important; }
.rtt-pm label { display: grid; gap: 5px; font-size: 11.5px; font-weight: 700; color: #0f172a; }
.rtt-pm-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
.rtt-pm input { background: #fff; font-weight: 500; font-size: 14px; }

.rtt-mbar { display: none; }
.rtt-lb { position: fixed; inset: 0; z-index: 99999; background: rgba(10, 18, 20, .9); display: flex; align-items: center; justify-content: center; }
.rtt-lb[hidden] { display: none; }
.rtt-lb figure { margin: 0; max-width: 92vw; }
.rtt-lb img { max-height: 82vh; width: auto; margin: 0 auto; border-radius: 10px; }
.rtt-lb figcaption { color: #fff; text-align: center; font-size: 13px; margin-top: 8px; }
.rtt-lb button { position: absolute; background: rgba(255, 255, 255, .14); color: #fff; border: 0; border-radius: 50%; width: 44px; height: 44px; font-size: 26px; cursor: pointer; }
.rtt-lb-x { top: 16px; right: 16px; }
.rtt-lb-p { left: 16px; }
.rtt-lb-n { right: 16px; }

@media (max-width: 1100px) {
  .rtt-grid { grid-template-columns: minmax(0, 1fr) 380px; gap: 24px; }
}
@media (max-width: 980px) {
  .rtt-wrap { padding: 18px 16px 0; }
  .rtt-grid { grid-template-columns: minmax(0, 1fr); }
  .rtt-cards { grid-template-columns: 1fr; }
  .rtt-card .rtt-rich ul.rtt-ds2 { grid-template-columns: 1fr; }
  .rtt-pm-2 { grid-template-columns: 1fr; }
  .rtt-menu-o { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  .rtt-book { position: static; max-height: none; overflow: visible; }
  .rtt-gal { grid-template-columns: 1fr 1fr; grid-template-rows: 220px 110px; }
  .rtt-gal-0 { grid-column: 1 / 3; grid-row: 1; }
  .rtt-gal-3 { display: none; }
  .rtt-mbar { display: flex; position: fixed; left: 0; right: 0; bottom: 0; z-index: 50; background: #fff; border-top: 1px solid var(--t-line); padding: 8px 16px; align-items: center; justify-content: space-between; gap: 12px; box-shadow: 0 -6px 18px rgba(0, 0, 0, .06); }
  .rtt-mbar p { margin: 0; display: grid; line-height: 1.2; }
  .rtt-mbar small { color: var(--t-muted); font-size: 11.5px; }
  .rtt-mbar strong { color: var(--t-gia); font-size: 18px; }
  .rtt-mbar a { background: var(--t-dk); color: #fff; font-weight: 700; padding: 10px 18px; border-radius: 12px; text-decoration: none; }
}

/* Khung thanh toán đủ mục như mẫu (chị Hân 21/12/2026) */
.rtt-lbl-hang { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
.rtt-tt { display: flex; gap: 2px; background: #f1f5f9; border-radius: 8px; padding: 2px; }
.rtt-tt button { border: 0; background: transparent; font-size: 10.5px; font-weight: 700; color: #64748b; padding: 3px 6px; border-radius: 6px; cursor: pointer; }
.rtt-tt button[aria-pressed="true"] { background: var(--t-dk); color: #fff; }
.rtt-tt-ghi { margin: 4px 0 0; font-size: 11px; color: #64748b; }
.rtt-step-t > span:first-child { flex: 1; }
.rtt-bg-mo { border: 0; background: none; padding: 0; font-size: 11px; font-weight: 700; color: #d97706; cursor: pointer; text-transform: none; letter-spacing: 0; white-space: nowrap; }
.rtt-bg-mo:hover { text-decoration: underline; }
.rtt-goi-ghi { color: #15803d; }
.rtt-don-nhan { font-size: 10.5px; font-weight: 700; color: var(--t-dk); background: #eef6f5; border: 1px solid #c9e1de; border-radius: 6px; padding: 2px 8px; text-transform: none; letter-spacing: 0; white-space: nowrap; }
.rtt-don-nhan.rtt-don-phu { color: #c2410c; background: #fff7ed; border-color: #fed7aa; }
.rtt-don-chon { width: 100%; border: 2px solid var(--t-dk); border-radius: 12px; padding: 10px 12px; background: #fff; font-size: 13px; font-weight: 700; color: #0f172a; margin: 0 0 8px; }
.rtt-don-ghi { margin: 0 0 8px; font-size: 11.5px; color: #c2410c; }
.rtt-don-ghi.rtt-don-ghi-vung { color: var(--t-dk); margin: 8px 0 0; font-weight: 600; }
.rtt-o-dc { position: relative; }
.rtt-goiy { position: absolute; left: 0; right: 0; top: 100%; z-index: 1001; margin: 4px 0 0; padding: 4px; list-style: none; background: #fff; border: 1px solid #cbd5e1; border-radius: 10px; box-shadow: 0 10px 25px -5px rgba(15, 23, 42, .2); max-height: 240px; overflow-y: auto; }
.rtt-goiy li { padding: 8px 10px; font-size: 12.5px; color: #0f172a; border-radius: 8px; cursor: pointer; line-height: 1.4; }
.rtt-goiy li:hover { background: #eef6f5; }
.rtt-goiy .rtt-goiy-0 { color: #64748b; cursor: default; }
.rtt-goiy .rtt-goiy-0:hover { background: none; }
.rtt-bd { margin-top: 8px; }
.rtt-bd-ghi { margin: 6px 0 4px; font-size: 11px; color: #64748b; }
.rtt-bd-tra { margin-top: 6px; }
.rtt-bd-tra + .rtt-o-dc input { margin-top: 6px; }
.rtt-bd-tay { border: 0; background: none; padding: 4px 0; font-size: 11.5px; font-weight: 700; color: #b45309; text-decoration: underline; cursor: pointer; }
.rtt-bd-vh { margin: 8px 0 0; padding: 7px 10px; border-radius: 10px; background: #fff7ed; border: 1px solid #fed7aa; color: #c2410c; font-size: 12px; font-weight: 700; }

.rtt-hl-hang { display: flex; align-items: center; justify-content: space-between; gap: 10px; border-top: 1px solid #e2e8f0; margin-top: 10px; padding-top: 10px; }
.rtt-hl-hang p { margin: 0; font-size: 12.5px; font-weight: 700; color: #0f172a; }
.rtt-hl-hang small { font-size: 10.5px; color: #64748b; }
.rtt-chk { display: flex; align-items: center; justify-content: space-between; gap: 10px; font-size: 13px; color: #334155; margin: 0 0 10px; cursor: pointer; }
.rtt-chk input { width: 18px; height: 18px; accent-color: var(--t-dk); }
.rtt-hdv { display: grid; gap: 6px; margin: 0 0 10px; font-size: 12.5px; font-weight: 700; color: #0f172a; }
.rtt-hdv select { border: 1px solid #e2e8f0; border-radius: 10px; padding: 8px 10px; background: #fff; font-size: 13px; }
.rtt-cu { border-top: 1px solid #e2e8f0; padding-top: 10px; }
.rtt-cu p { display: flex; justify-content: space-between; gap: 8px; margin: 0 0 6px; font-size: 12.5px; font-weight: 700; color: #d97706; }
.rtt-cu a { color: var(--t-dk); font-size: 11.5px; text-decoration: none; }
.rtt-cu small { display: block; margin-top: 6px; font-size: 10.5px; color: #64748b; }
.rtt-form .rtt-cu input { background: #fff; font-weight: 500; font-size: 13px; box-sizing: border-box; }
.rtt-them-dv { background: #fff; border-color: #fde68a; }
.rtt-them-dv .rtt-step-t { color: #b45309; }
.rtt-sw-mo { border: 0; background: none; font-size: 11px; font-weight: 700; color: #b45309; text-decoration: underline; cursor: pointer; text-transform: none; letter-spacing: 0; }
.rtt-sw-phu { font-size: 11px; color: #92400e; }
.rtt-sw-ds { margin-top: 6px; display: grid; gap: 2px; }
.rtt-sw-i { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 9px 0 9px 12px; }
.rtt-sw-i > div:first-child { min-width: 0; }
.rtt-sw-i p { margin: 0 0 2px; font-size: 13px; font-weight: 700; color: #0f172a; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.rtt-sw-i small { font-size: 11.5px; color: #d97706; }
.rtt-sw-i small b { font-weight: 800; }
.rtt-sw-i small s { color: #94a3b8; font-weight: 500; margin-left: 2px; }
.rtt-sw-nhom { margin: 12px 0 2px; font-size: 11.5px; font-weight: 800; letter-spacing: .04em; text-transform: uppercase; color: var(--t-dk); line-height: 1.45; }
.rtt-sw-mt { color: #64748b; font-weight: 500; }
.rtt-tong small { display: block; font-size: 11px; font-weight: 600; color: #15803d; }
.rtt-huy { margin: 10px 0 0; text-align: center; font-size: 11.5px; color: #64748b; }
.rtt-bg { position: fixed; inset: 0; z-index: 99998; background: rgba(15, 23, 42, .55); display: flex; align-items: center; justify-content: center; padding: 16px; }
.rtt-bg[hidden] { display: none; }
.rtt-bg-box { background: #fff; border-radius: 18px; width: 100%; max-width: 768px; max-height: 90vh; overflow-y: auto; padding: 20px 22px; font-family: 'Be Vietnam Pro', system-ui, sans-serif; box-shadow: 0 25px 50px -12px rgba(0,0,0,.25); }
.rtt-bg-dau { padding-bottom: 16px; border-bottom: 1px solid #e2e8f0; }
.rtt-bg-mo-ta { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; margin: 18px 0 14px; font-size: 13px; }
.rtt-bg-mo-ta p { margin: 0; flex: 1 1 320px; color: #334155; font-weight: 500; line-height: 1.55; }
.rtt-bg-cuon { overflow-x: auto; border: 1px solid #e2e8f0; border-radius: 12px; }
.rtt-bg-bang { width: 100%; border-collapse: collapse; font-size: 13px; }
.rtt-bg-bang th, .rtt-bg-bang td { padding: 10px 16px; text-align: left; white-space: nowrap; }
.rtt-bg-bang th { background: #eef6f5; color: var(--t-dk); font-weight: 700; border-bottom: 1px solid #cfe5e1; }
.rtt-bg-bang td { border-top: 1px solid #e2e8f0; color: #334155; }
.rtt-bg-bang td:first-child { font-weight: 700; color: #0f172a; }
.rtt-bg-bang .rtt-bg-gia { font-weight: 800; color: #e05a44; }
.rtt-bg-bang .rtt-bg-ud { color: #64748b; }
.rtt-bg-luu { margin-top: 14px; padding: 12px 14px; border-radius: 12px; background: #fffbeb; border: 1px solid #fde68a; font-size: 12px; color: #334155; line-height: 1.55; }
.rtt-bg-luu p { margin: 2px 0; }
.rtt-bg-luu .rtt-bg-luu-t { font-weight: 700; color: #b45309; margin-bottom: 4px; }
RTTND;
?>
</style>
<script id="rt-tour-js">
<?php echo <<<'RTTND'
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
  var KHOA = 'Ngày này không còn nhận đặt online. Vui lòng chọn ngày khác hoặc gọi hotline 088.606.8886.';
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
        // dòng trên được ưu tiên, ô trống = giữ giá gói (giống máy chủ / #87722)
        if (!out.ghi && st.ngay >= l.tu && st.ngay <= (l.den || '9999-12-31')) out = { nl: l.nl || g.nl, te: l.te || g.te, ghi: l.ghi || ('Giá áp dụng từ ' + vnDate(l.tu)) };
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
      if (!b || !b.nl) { kq.lh = true; kq.loi = 'Đoàn ' + bv + ' khách cần điều hành báo giá. Vui lòng liên hệ Rooty Trip.'; return kq; }
      var gn = b.nl, gt = b.te !== '' ? b.te : Math.round(gn / 2), qv = quyTac();
      if (qv) { gn = dieuChinh(gn, qv, qv.nl); gt = dieuChinh(gt, qv, qv.te); kq.ghi = qv.ghi || ('Giá theo ngày đi ' + vnDate(st.ngay)); }
      var tour = ve < C.rieng_min ? gn * C.rieng_min : nl * gn + te * gt;
      kq.don_nl = gn; kq.don_te = gt;
      kq.dong.push([ve < C.rieng_min ? 'Tour riêng · mức tối thiểu ' + C.rieng_min + ' khách × ' + tt(gn) : nl + ' người lớn × ' + tt(gn) + (te ? ' + ' + te + ' trẻ em × ' + tt(gt) : ''), tour]);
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
              }).join('') || '<li class="rtt-goiy-0">Không thấy gợi ý – thử tên khác, hoặc bấm «Không tìm thấy địa chỉ trong gợi ý».</li>';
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
    var f = form.elements, kh = [st.nl + ' người lớn'];
    if (st.te) kh.push(st.te + ' trẻ em');
    if (st.eb) kh.push(st.eb + ' em bé');
    var don = st.tutuc ? 'Tự túc đến điểm tập trung' : (f.address && f.address.value.trim()) || '',
      tra = !st.tutuc && f.address_tra && f.address_tra.value.trim(),
      cu = f.khach_cu && f.khach_cu.value.trim(), gh = f.note && f.note.value.trim(),
      d = [
        ['Ngày đi', st.ngay ? vnDate(st.ngay) : '', 'Chưa chọn ngày'],
        ['Loại tour', (goi[st.i] || {}).ten || ''],
        ['Số khách', kh.join(' · ')],
        ['Điểm đón', don, 'Chưa nhập điểm đón'],
        tra ? ['Trả khách', tra] : null,
        cu ? ['Khách cũ', 'Có (CSKH xác nhận giảm 10%)'] : null,
        gh ? ['Ghi chú', gh.length > 80 ? gh.slice(0, 80) + '…' : gh] : null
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
        return dau + '<div class="rtt-sw-i" data-k="' + k + '"><div><p title="' + esc(s.ten) + '">' + esc(s.ten) + '</p><small><b>' + tt(s.gia) + '/' + esc(s.dv || 'khách') + '</b>' + (s.goc > s.gia ? ' <s>' + tt(s.goc) + '</s>' : '') + (s.mo_ta ? '<span class="rtt-sw-mt"> · ' + esc(s.mo_ta) + '</span>' : '') + '</small></div>'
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
    // tour riêng: bỏ nhãn, giá ghi liền «…đ/khách» (chị Hân 22/12/2026)
    $('.rtt-lbl-hang').hidden = !!(vip && dg);
    $('[data-gia]').textContent = dg ? tt(dg) + (vip ? '/khách' : '') : 'Liên hệ';
    main.querySelector('[data-mgia]').textContent = dg ? tt(dg) : 'Liên hệ';
    // Giá gạch = giá niêm yết: giá bán + ưu đãi B2C (CMS); tour chưa có mức B2C thì dùng giá gốc của gói theme
    var gocGia = !vip && dg ? (C && C.b2c ? (b2cCon() ? dg + C.b2c : 0) : (g.goc > dg ? g.goc : 0)) : 0;
    var co = gocGia > dg, goc = $('[data-goc]');
    goc.hidden = !co; goc.textContent = co ? tt(gocGia) : '';
    var ng = $('[data-ngay-ghi]');
    ng.textContent = r.ghi || ''; ng.hidden = !r.ghi;
    var gg = $('[data-goi-ghi]'), ud = '';
    if (vip && C && C.rieng_bat) ud = 'Giá theo số khách trong đoàn' + (C.rieng_giam_pt > 0 && C.rieng_giam === 'luon' ? ' · giảm ' + C.rieng_giam_pt + '%' : C.rieng_giam_pt > 0 && C.rieng_giam === 'tu10' ? ' · từ 10 vé giảm ' + C.rieng_giam_pt + '%' : '') + '.';
    else if (!vip && C && C.uu_dai && b2cCon()) ud = C.uu_dai + '.';
    var txt = ud ? '✓ ' + ud : (g.ghi ? '✓ ' + g.ghi : '');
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
    if (!dgh.textContent && BD && !st.tutuc && st.lat !== null) {
      var kd = khu(st.lat, st.lng), kt = st.tlat !== null ? khu(st.tlat, st.tlng) : -2;
      dgh.textContent = 'Khu vực đón: ' + (kd >= 0 ? VUNG[kd].ten : 'ngoài các vùng đã có') + (kt > -2 ? ' · trả: ' + (kt >= 0 ? VUNG[kt].ten : 'ngoài các vùng đã có') : '')
        + ' · ' + (r.vh ? 'phụ thu: Vận hành xác nhận qua Zalo' : dp && dp[1] > 0 ? 'phụ thu +' + tt(dp[1]) : 'không phụ thu (0đ)');
    }
    dgh.classList.toggle('rtt-don-ghi-vung', !r.loi && BD && !st.tutuc && st.lat !== null);
    dgh.hidden = !dgh.textContent;
    $('[data-bd-vh]').hidden = !r.vh;
    if (r.vh) { nhan.textContent = 'Phụ thu: Vận hành xác nhận'; nhan.classList.add('rtt-don-phu'); }
    else if (BD && !st.tutuc && st.lat === null && C && !form.elements.address.value.trim()) { nhan.textContent = 'Nhập địa chỉ đón'; nhan.classList.remove('rtt-don-phu'); }
    var tuO = $('[data-tu-tuc]'), xx = xe(), tuTien = C ? (vip ? (C.khong_xe && xx && xx.giam ? xx.giam : 0) : (!C.don_mien_phi && C.tu_tuc ? C.tu_tuc : 0)) : 0;
    if (tuO) {
      tuO.hidden = !tuTien;
      if (tuTien) $('[data-tu-tuc-chu]').textContent = vip ? 'Đoàn tự đi, không dùng xe đưa đón (−' + tt(tuTien) + ')' : 'Tự túc đến điểm tập trung (−' + tt(tuTien) + '/khách)';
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
      if (cu && cu.value.trim()) c.push('khách cũ');
      var sl = 0;
      Array.prototype.forEach.call(tc.querySelectorAll('[data-sw-ds] output'), function (o) { sl += Number(o.textContent) || 0; });
      if (sl) c.push(sl + ' trải nghiệm');
      var gh = tc.querySelector('#rtt-ghi');
      if (gh && gh.value.trim()) c.push('có ghi chú');
      tc.querySelector('[data-tc-tom]').textContent = c.length ? 'Đã chọn: ' + c.join(' · ') : 'Dịch vụ, khách cũ, lặn biển, ghi chú';
    };
    tc.addEventListener('input', tcTom);
    tc.addEventListener('change', tcTom);
    tc.addEventListener('click', function () { setTimeout(tcTom, 50); });
  }
  ngay.addEventListener('change', function () {
    if (BT) ngay.min = ngaySom();
    if (ngay.value && ngay.value < ngay.min) { st.ngay = ''; ngay.value = ''; bao(KHOA); ve(); return; }
    st.ngay = ngay.value; bao(''); ve();
  });
  ve();

  // «Thanh toán ngay» → cửa sổ xác nhận (như mẫu): tóm tắt + họ tên, SĐT, email
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    bao('');
    if (BT) ngay.min = ngaySom();
    if (st.ngay && st.ngay < ngay.min) { bao(KHOA); ngay.focus(); return; }
    if (!st.ngay) { bao('Vui lòng chọn ngày khởi hành.'); ngay.focus(); return; }
    var r = ve();
    if (!r.ok || r.loi) { bao(r.loi || 'Gói này cần liên hệ Rooty Trip để báo giá.'); return; }
    var don = form.elements.address;
    if (!don.value.trim() && st.don !== -2) { bao('Vui lòng nhập điểm đón.'); don.focus(); return; }
    pm.querySelector('[data-pm-tom]').innerHTML = '<div class="rtt-tam-chon">' + $('[data-chon-tom]').innerHTML + '</div>' + $('[data-dong]').innerHTML + '<p class="rtt-pm-tong"><span>Tổng thanh toán</span><strong>' + tt(r.tong) + '</strong></p>'
      + (st.tt !== 'VND' ? '<p class="rtt-pm-don">Thanh toán bằng VNĐ: ' + tien(r.tong) + '</p>' : '')
      + '<p class="rtt-pm-don">Điểm đón: ' + esc(st.don === -2 ? 'Tự túc đến điểm tập trung' : don.value.trim() || 'Tự túc') + '</p>';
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
      name: pmf.elements.name.value.trim(), phone: pmf.elements.phone.value.trim(), email: pmf.elements.email.value.trim(),
      address: st.don === -2 ? 'Tự túc đến điểm tập trung' : form.elements.address.value.trim() || 'Tự túc', note: note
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
RTTND;
?>
</script>
	<?php
	get_footer();
	exit;
}, 9 );
