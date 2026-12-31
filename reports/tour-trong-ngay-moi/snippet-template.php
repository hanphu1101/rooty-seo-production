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

/* ---- Bản dịch (chị Hân 22/12/2026): EN · RU · ZH · KO · JA ----
   Chữ khung giao diện dịch theo bảng i18n.json (dựng vào đây bằng build.py); nội dung tour lấy từ bản dịch của sản phẩm. */
function rooty_tnd_ng() {
	$l = defined( 'ICL_LANGUAGE_CODE' ) ? (string) ICL_LANGUAGE_CODE : 'vi';
	return 'zh-hans' === $l ? 'zh' : $l;
}

function rooty_tnd_tu_dien() {
	static $d = null;
	if ( null === $d ) {
		$d = (array) json_decode( <<<'RTTI18N'
/*I18N*/
RTTI18N
		, true );
	}
	return $d;
}

/** «Không bao gồm» các thứ tiếng (tách 2 thẻ bao gồm / không bao gồm). */
function rooty_tnd_re_khong() {
	return '/(chưa|không)\s+bao\s+gồm|not\s+includ|exclu|не\s+входит|не\s+включ|不包含|不包括|不含|费用不含|불포함|포함되지\s*않|含まれない|含まれません/iu';
}

/** Dịch chữ khung giao diện trong HTML trang (chữ giữa thẻ + placeholder / aria-label / title / label). Bỏ qua <script>, <style>. */
function rooty_tnd_dich_html( $html ) {
	$ng = rooty_tnd_ng();
	$d  = rooty_tnd_tu_dien()[ $ng ] ?? null;
	if ( 'vi' === $ng || ! $d ) {
		return $html;
	}
	$re  = array();
	$cum = array();
	foreach ( $d as $vi => $tr ) {
		if ( '~' === substr( $vi, 0, 1 ) ) {
			$re[ '#' . str_replace( '#', '\#', substr( $vi, 1 ) ) . '#u' ] = $tr; // mẫu có «/» (vd «1/2 vé») → dùng dấu # bao mẫu
		} elseif ( mb_strlen( $vi ) >= 6 ) {
			$cum[ $vi ] = $tr;
		}
	}
	uksort( $cum, function ( $a, $b ) { return mb_strlen( $b ) <=> mb_strlen( $a ); } );
	$dich = function ( $t ) use ( $d, $re, $cum ) {
		$x = trim( html_entity_decode( $t, ENT_QUOTES, 'UTF-8' ) );
		if ( '' === $x || ! preg_match( '/[^\x00-\x7F]/', $x ) ) {
			return $t;
		}
		if ( isset( $d[ $x ] ) ) {
			return str_replace( $x, esc_html( $d[ $x ] ), html_entity_decode( $t, ENT_QUOTES, 'UTF-8' ) );
		}
		$y = $x;
		foreach ( $re as $p => $r ) {
			$z = @preg_replace( $p, $r, $y ); // mẫu lỗi → bỏ qua, không xoá chữ
			$y = null === $z ? $y : $z;
		}
		$y = strtr( $y, $cum );
		return $y === $x ? $t : str_replace( $x, esc_html( $y ), html_entity_decode( $t, ENT_QUOTES, 'UTF-8' ) );
	};
	$phan = preg_split( '#(<script\b.*?</script>|<style\b.*?</style>)#is', $html, -1, PREG_SPLIT_DELIM_CAPTURE );
	foreach ( $phan as $i => $p ) {
		if ( $i % 2 ) {
			continue;
		}
		$p          = preg_replace_callback( '/>([^<>]+)</u', function ( $m ) use ( $dich ) { return '>' . $dich( $m[1] ) . '<'; }, $p );
		$phan[ $i ] = preg_replace_callback( '/\s(placeholder|aria-label|title|label|data-no-price|data-submit-button)="([^"]*)"/u', function ( $m ) use ( $dich ) { return ' ' . $m[1] . '="' . esc_attr( html_entity_decode( $dich( $m[2] ), ENT_QUOTES, 'UTF-8' ) ) . '"'; }, $p );
	}
	return implode( '', $phan );
}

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
	$k  = 'type_product_tour';
	$vi = function_exists( 'rooty_tnd_vi' ) ? rooty_tnd_vi( $pid ) : (int) $pid;
	if ( $vi !== (int) $pid ) { // bản dịch: giá, giá theo ngày, ưu đãi theo bản tiếng Việt; tên gói theo dòng cùng vị trí của bản dịch
		$dich = array_values( array_filter( (array) get_field( $k, $pid ), function ( $r ) use ( $k ) { return is_array( $r ) && '' !== trim( (string) ( $r[ 'title_' . $k ] ?? '' ) ); } ) );
		$out  = rooty_tnd_goi( $vi );
		foreach ( $out as $j => $g ) {
			if ( isset( $dich[ $j ] ) ) {
				$out[ $j ]['ten'] = trim( (string) $dich[ $j ][ 'title_' . $k ] );
				$out[ $j ]['ghi'] = trim( wp_strip_all_tags( (string) ( $dich[ $j ][ 'note_' . $k ] ?? '' ) ) ) ?: $g['ghi']; // ghi chú gói của bản dịch
			}
		}
		return $out;
	}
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
		$khoa = array(); // dòng «Khoá ngày» (chị Hân 31/12/2026): không vào lịch giá, chỉ để trang chặn đặt online
		foreach ( (array) ( $gnd[ $j ] ?? array() ) as $l ) {
			if ( ! empty( $l['khoa'] ) ) {
				$khoa[] = array( 'tu' => $l['tu'], 'den' => $l['den'] );
				continue;
			}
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
			'khoa' => $khoa,
			'ghep' => rooty_tnd_la_ghep( $ten ),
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
	// chị Hân 24/12/2026: nhận thêm các kiểu viết giờ của theme (trước đây cả khối rơi vào «Xem thêm»):
	// «13h», «13h45», «8h – 8h45» · «<strong>15:00 – 15:30:</strong> nội dung» cùng một đoạn · giờ trong danh sách «• <strong>08:00</strong> …»
	$gio  = function ( $h, $m ) {
		return sprintf( '%02d:%02d', (int) $h, (int) $m );
	};
	$mo   = '(?:<(?:strong|b|span)[^>]*>\s*)';
	$time = '\d{1,2}:\d{2}(?:\s*[–-]\s*\d{1,2}:\d{2})?';
	$html = preg_replace_callback( '#>(\s*)(\d{1,2})h(\d{2})?(?=\s*(?:[–-]|:|<|\s))#u', function ( $x ) use ( $gio ) {
		return '>' . $x[1] . $gio( $x[2], $x[3] ?? 0 );
	}, $html );
	$html = preg_replace_callback( '#(\d{1,2}:\d{2}\s*[–-]\s*(?:<[^>]+>\s*)*)(\d{1,2})h(\d{2})?\b#u', function ( $x ) use ( $gio ) {
		return $x[1] . $gio( $x[2], $x[3] ?? 0 );
	}, $html );
	$html = preg_replace( '#<li([^>]*)>\s*(?=' . $mo . '*\d{1,2}:\d{2})(.*?)</li>#us', '<li$1><p>$2</p></li>', $html );
	$html = preg_replace_callback( '#<p([^>]*)>\s*(' . $mo . '*)(' . $time . ')((?:\s*:?\s*</(?:strong|b|span)>)*)\s*:?\s*(.*?)</p>#us', function ( $x ) {
		$rest = trim( $x[5] );
		$chu  = trim( wp_strip_all_tags( $rest ) );
		if ( '' === $chu ) {
			return $x[0];
		}
		if ( preg_match_all( '#<(?:strong|b|span)\b#', $x[2] ) === preg_match_all( '#</(?:strong|b|span)>#', $x[4] ) ) {
			return '<p' . $x[1] . '>' . $x[2] . $x[3] . str_replace( ':', '', $x[4] ) . '</p><p>' . $rest . '</p>'; // «giờ: nội dung» → dòng giờ + đoạn nội dung
		}
		if ( preg_match( '#^[|–·-]#u', $chu ) ) { // «giờ | tiêu đề» / «giờ – tiêu đề» / «giờ · tiêu đề» trong cùng thẻ đậm → một mốc có tiêu đề
			return '<p' . $x[1] . '><strong>' . $x[3] . ' | ' . esc_html( trim( preg_replace( '#^[|–·-]\s*#u', '', $chu ) ) ) . '</strong></p>';
		}
		return '<p' . $x[1] . '><strong>' . $x[3] . '</strong></p><p>' . esc_html( preg_replace( '#^:\s*#u', '', $chu ) ) . '</p>';
	}, $html );
	$html = preg_replace_callback( '#<p[^>]*>\s*(?:<(?:span|strong|b)[^>]*>\s*)*(' . $time . ')\s*(?:(?:\||–|-)\s*([^<]+?))?\s*(?:</(?:span|strong|b)>\s*)*(?=</p>|<br)#u', function ( $x ) {
		return '<p class="rtt-moc"><strong>' . $x[1] . ( isset( $x[2] ) && '' !== trim( $x[2] ) ? ' · ' . trim( $x[2] ) : '' ) . '</strong>';
	}, $html );
	// danh sách mà mọi dòng là mốc giờ → bỏ khung danh sách để thành dòng thời gian
	return preg_replace_callback( '#<ul[^>]*>(.*?)</ul>#us', function ( $x ) {
		$n = preg_match_all( '#<li\b#', $x[1] );
		return $n && substr_count( $x[1], 'rtt-moc' ) === $n ? preg_replace( '#</?li[^>]*>#', '', $x[1] ) : $x[0];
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
	if ( preg_match( '/bao gồm|includ|exclud|входит|включ|包含|包括|不含|포함|含まれ|料金に含/u', $t ) ) {
		return 'included';
	}
	// bản dịch (chị Hân 22/12/2026): từ khoá EN / RU / ZH / KO / JA; tên có «chính sách / lưu ý» các thứ tiếng (vd «行程政策») → chính sách trước
	if ( preg_match( '/polic|note|правил|политик|примечан|政策|须知|注意|정책|유의|規定|注意事項/u', $t ) ) {
		return 'policy';
	}
	return preg_match( '/lịch trình|menu|thực đơn|điểm đến|điểm tham quan|vui chơi|video|itinerar|initerar|itinery|schedule|program|route|destination|attraction|назначени|目的地|여행지|программ|маршрут|меню|достопримечат|видео|行程|路线|菜单|景点|视频|일정|동선|메뉴|명소|관광지|영상|スケジュール|行程|ルート|メニュー|観光|スポット|動画/u', $t ) ? 'itinerary' : 'policy';
}

/** Thứ tự khối trong phần lịch trình: lịch trình chi tiết trước, rồi tuyến cano, thực đơn, điểm đến, video. */
function rooty_tnd_thu_tu( $ten ) {
	$t = mb_strtolower( $ten );
	foreach ( array( 'lịch trình chi tiết|detailed itinerary|подробная программа|详细行程|상세 일정', 'lịch trình|itinerar|initerar|itinery|schedule|программ|行程|일정|スケジュール', 'menu|thực đơn|меню|菜单|메뉴|メニュー', 'điểm đến|destination|attraction|достопримечат|назначени|目的地|여행지|景点|명소|관광지|観光', 'video|видео|视频|영상|動画' ) as $k => $p ) {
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
		// tiêu đề ngắn «❌ Chú ý» + danh sách ngay sau → lấy cả danh sách (chị Hân 24/12/2026: trước đây các dòng chú ý rơi vào «không bao gồm»)
		$h = preg_replace_callback( '#<p[^>]*>((?:(?!</p>).)*?(?:chú ý|lưu ý|❌)(?:(?!</p>).)*)</p>\s*(<(ul|ol)\b.*?</\3>)#isu', function ( $m ) use ( &$le ) {
			if ( mb_strlen( trim( wp_strip_all_tags( $m[1] ) ) ) > 40 ) {
				return $m[0];
			}
			$le .= str_replace( array( '❌', '✖' ), '', '<p>' . $m[1] . '</p>' ) . $m[2];
			return '';
		}, $h );
		return preg_replace_callback( '#<p[^>]*>(?:(?!</p>).)*?(?:chú ý|lễ,? tết|❌)(?:(?!</p>).)*</p>#isu', function ( $m ) use ( &$le ) {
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
	// đoạn gạch đầu dòng bằng biểu tượng («✅ Transfer…», «✔ …») liền nhau → danh sách thật (bản dịch hay viết kiểu này)
	$bieu = function ( $h ) {
		return preg_replace_callback( '#(?:<p[^>]*>\s*(?:✅|✔️?|☑️?|✓)\s*(?:(?!</p>).)*</p>\s*){2,}#isu', function ( $m ) {
			preg_match_all( '#<p[^>]*>\s*(?:✅|✔️?|☑️?|✓)\s*((?:(?!</p>).)*)</p>#isu', $m[0], $x );
			return '<ul><li>' . implode( '</li><li>', array_map( 'trim', $x[1] ) ) . '</li></ul>';
		}, $h );
	};
	$ok  = $bieu( $ok );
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
	$html = preg_replace( '#</?(div|section|article)\b[^>]*>#i', '', $html ); // khung bọc thừa (nội dung dán từ nơi khác) → tách được từng đoạn
	if ( ! preg_match( rooty_tnd_re_khong(), wp_strip_all_tags( $html ) ) || ! class_exists( 'DOMDocument' ) ) {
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
		if ( ! $k && preg_match( rooty_tnd_re_khong(), $n->textContent ) ) {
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
		$k   = preg_match( '/miễn phí|free|бесплатн|免费|무료|無料/u', $sau ) ? 'free' : ( preg_match( '/trẻ em|child|детск|儿童|아동|어린이|子供|小人/u', $sau ) ? 'te' : ( preg_match( '/100\s*%|người lớn|adult|взросл|成人|성인|大人/u', $sau ) ? 'nl' : '' ) );
		if ( $k && '' === $cao[ $k ] ) {
			$v         = trim( preg_replace( '/^bé\s+cao\s+/iu', '', trim( $p[1] ) ) );
			$cao[ $k ] = mb_strtoupper( mb_substr( $v, 0, 1 ) ) . mb_substr( $v, 1 );
		}
	}
	return $cao;
}

/*BANGGIA*/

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
		if ( 'gal' === $loai || ( '' === $td && 'journeys' !== $loai ) ) { // khối «Chi tiết tour» không đặt tên (bản dịch hay để trống) vẫn lấy các khối con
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
					$menu = preg_match( '/menu|thực đơn|меню|菜单|메뉴|メニュー/iu', $tieu ) ? rooty_tnd_menu( $tieu, $noi ) : null;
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
					if ( preg_match( '/không|chưa|not|exclu|не входит|не включ|不含|不包|불포함|포함되지|含まれない|含まれません/iu', $x[0] ) ) {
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
			$h2 = '' === $td || preg_match( '/^(chi tiết tour|tour details?|trip information|tour information|детали тура|行程详情|투어 상세|ツアー詳細)$/iu', $td ) ? '' : '<h3 id="muc-' . (int) $i . '">' . esc_html( $td ) . '</h3>';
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
	// chị Hân 22/12/2026: trang chỉ một H1 (tên tour ở đầu trang) — bỏ dòng in đậm mở đầu bài (trông như H1 thứ hai), H1 trong bài hạ thành H2
	$bai = preg_replace( '#^\s*<p[^>]*>\s*<(strong|b)>[^<]{1,160}</\1>\s*</p>#iu', '', $bai, 1 );
	$bai = preg_replace( '#<(/?)h1\b#i', '<$1h2', $bai );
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
	$ng    = rooty_tnd_ng();
	$tn    = 'vi' === $ng ? trim( (string) get_field( 'rt_bt_h2_ten', $vi_id ) ) : ''; // tên ngắn / H2 nhập ở CMS là tiếng Việt
	if ( '' === $tn ) {
		$tn = trim( (string) preg_split( '/\s+[–—-]\s+|:/u', html_entity_decode( wp_strip_all_tags( $ten ), ENT_QUOTES, 'UTF-8' ) )[0] );
	}
	$tn_giua = mb_strtolower( mb_substr( $tn, 0, 1 ) ) . mb_substr( $tn, 1 );
	$tn_dau  = mb_strtoupper( mb_substr( $tn, 0, 1 ) ) . mb_substr( $tn, 1 );
	$h2_mac  = array( 1 => $tn_dau . ' có gì nổi bật?', 2 => 'Lịch trình ' . $tn_giua, 3 => $tn_dau . ' bao gồm những gì?', 4 => 'Chính sách & lưu ý khi đi ' . $tn_giua );
	$mau_h2  = array(
		'en' => array( 1 => 'What are the highlights of the %s?', 2 => '%s itinerary', 3 => 'What does the %s include?', 4 => 'Policies & notes for the %s' ),
		'ru' => array( 1 => 'Чем интересен тур «%s»?', 2 => 'Программа тура «%s»', 3 => 'Что входит в тур «%s»?', 4 => 'Правила и советы для тура «%s»' ),
		'zh' => array( 1 => '%s有什么亮点？', 2 => '%s行程', 3 => '%s包含哪些内容？', 4 => '%s须知与政策' ),
		'ko' => array( 1 => '%s의 하이라이트는?', 2 => '%s 일정', 3 => '%s에는 무엇이 포함되나요?', 4 => '%s 정책 및 유의사항' ),
		'ja' => array( 1 => '%sの見どころは？', 2 => '%sのスケジュール', 3 => '%sには何が含まれますか？', 4 => '%sの規定と注意事項' ),
	);
	if ( isset( $mau_h2[ $ng ] ) ) {
		foreach ( $mau_h2[ $ng ] as $n => $m ) {
			$h2_mac[ $n ] = sprintf( $m, $tn );
		}
	}
	// Phần 1: ô «H2 Phần 1» (CMS) hoặc tự ghép. Phần 2–4 (chị Hân 22/12/2026): H2 = tên khối đầu tiên của phần (sửa thẳng ô «Tên khối»),
	// khối đó không lặp lại tiêu đề H3; khối đầu nằm trong 2 thẻ cạnh nhau (vd «Lưu ý» / «Chính sách») thì giữ tên thẻ, H2 tự ghép.
	$tab['overview'][1] = 'Phần 1 · ' . ( ( 'vi' === $ng ? trim( (string) get_field( 'rt_bt_h2_1', $vi_id ) ) : '' ) ?: $h2_mac[1] );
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
	do_action( 'wpml_switch_language', 'vi' ); // trang danh mục «Tour Phú Quốc trong ngày» (bản tiếng Việt) → bản cùng ngôn ngữ với trang đang xem
	$dm = url_to_postid( home_url( '/tour-phu-quoc-trong-ngay/' ) );
	do_action( 'wpml_switch_language', null );
	$dm = $dm ? (int) apply_filters( 'wpml_object_id', $dm, 'page', true ) : 0;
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
        <form class="rtt-form" novalidate<?php echo function_exists( 'rooty_tnd_vi' ) && get_field( 'rt_bt_ngung', rooty_tnd_vi( $pid ) ) ? ' data-ngung="1"' : ''; ?> data-goi="<?php echo esc_attr( wp_json_encode( $goi ) ); ?>" data-chon="<?php echo (int) $chon; ?>" data-ten="<?php echo esc_attr( $ten ); ?>" data-pid="<?php echo (int) $pid; ?>" data-cfg="<?php echo esc_attr( wp_json_encode( $bt ) ); ?>">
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
              <?php if ( 'vi' === rooty_tnd_ng() ) : // khách cũ đặt lại (−10%, CSKH xác nhận): chỉ trang tiếng Việt — chị Hân 22/12/2026 ?>
              <div class="rtt-cu"><p><span>Khách cũ đặt lại tour (−10%):</span><a href="https://zalo.me/0886068886" target="_blank" rel="noopener">Chat Zalo CSKH</a></p>
                <input type="tel" name="khach_cu" inputmode="tel" placeholder="SĐT đã đi tour với Rooty Trip" aria-label="SĐT khách cũ">
                <small>Giảm 10% trên giá tour sau ưu đãi · CSKH xác nhận sau khi đặt, chưa trừ trong tạm tính</small></div>
              <?php endif; ?></div>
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
      <div class="rtt-tt"><p class="rtt-tt-t">Chọn cách thanh toán</p>
        <label class="rtt-tt-o"><input type="radio" name="cach_tt" value="onepay" checked><span class="rtt-tt-ten">Thẻ qua OnePay<small>+3% phí thanh toán</small></span>
          <span class="rtt-tt-the"><span class="visa">VISA</span><span class="mc"><i></i><i></i></span><span class="jcb">JCB</span><span class="amex">AMEX</span><span class="atm">ATM nội địa</span></span></label>
        <label class="rtt-tt-o"><input type="radio" name="cach_tt" value="bacs"><span class="rtt-tt-ten">Chuyển khoản ngân hàng</span><span class="rtt-tt-phu">Quét VietQR. Xác nhận khi Rooty Trip nhận được tiền.</span></label></div>
      <div class="rtt-human" hidden></div><p class="rtt-msg" role="status" aria-live="polite" hidden></p>
      <div class="rtt-pm-chot"><span class="rtt-pm-chot-t"><small>Tổng thanh toán</small><strong data-pm-chot></strong></span><button type="submit" class="rtt-pay">Xác nhận &amp; thanh toán</button></div>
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

/*DANHMUC*/

// Trang danh mục «Tour Phú Quốc trong ngày» (trang 41 + bản dịch) — giao diện mới khi bật ở «Cài đặt tour trong ngày» (chị Hân 22/12/2026);
// chưa bật thì xem thử ?giao_dien=moi (noindex). Đã bật: URL / title / canonical / robots / schema theo Rank Math như cũ
add_action( 'template_redirect', function () {
	if ( is_admin() || ! is_page() || ! function_exists( 'rooty_tnd_opt' ) ) {
		return;
	}
	$id = get_queried_object_id();
	if ( ROOTY_TND_DM_TRANG !== (int) apply_filters( 'wpml_object_id', $id, 'page', true, 'vi' ) ) {
		return;
	}
	$o   = rooty_tnd_opt();
	$bat = $o['dm_bat'] && ( 'vi' === rooty_tnd_ng() || $o['dm_bat_ngoai'] );
	$xem = isset( $_GET['giao_dien'] ) && 'moi' === $_GET['giao_dien'];
	if ( isset( $_GET['giao_dien'] ) && 'cu' === $_GET['giao_dien'] ) {
		return; // ?giao_dien=cu: xem lại giao diện cũ để đối chiếu
	}
	if ( ! $bat && ! $xem ) {
		return;
	}
	if ( ! $bat ) {
		add_filter( 'rank_math/frontend/robots', function ( $r ) {
			$r['index'] = 'noindex';
			return $r;
		} );
	}
	get_header();
	echo rooty_tnd_dich_html( rooty_tnd_dm_trang( $id ) ); // phpcs:ignore — bản dịch: chữ khung dịch theo bảng
	?>
<link rel="stylesheet" id="rt-dm-font" href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap"><!-- font giao diện: trang danh mục chưa nạp, tên tour hiện font dự phòng (chị Hân 31/12/2026) -->
<style id="rt-dm-css">
<?php echo <<<'RTTND'
/*DMCSS*/
RTTND;
?>
</style>
<script id="rt-dm-js">
<?php echo <<<'RTTND'
/*DMJS*/
RTTND;
?>
</script>
	<?php
	get_footer();
	exit;
}, 9 );

add_action( 'template_redirect', function () {
	if ( is_admin() || ! is_singular( 'product' ) ) {
		return;
	}
	$xem = isset( $_GET['giao_dien'] ) && 'moi' === $_GET['giao_dien'];
	$id  = get_queried_object_id();
	if ( ! $xem && ! rooty_tnd_hien_moi( $id ) ) { // chưa bật cho khách: chỉ xem thử bằng ?giao_dien=moi
		return;
	}
	if ( ! isset( rooty_tnd_tu_dien()[ rooty_tnd_ng() ] ) && 'vi' !== rooty_tnd_ng() ) { // ngôn ngữ chưa có bảng dịch giao diện
		return;
	}
	if ( ! rooty_tnd_la( $id ) || ! rooty_tnd_goi( $id ) ) {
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
	ob_start(); // bản dịch: chữ khung giao diện dịch theo bảng (nội dung tour lấy từ bản dịch của sản phẩm)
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
/*POPUP*/
RTTND;
	echo strtr( $popup, array(
		'{{CF7}}'   => do_shortcode( '[contact-form-7 id="' . ROOTY_TND_CF7 . '"]' ),
		'{{TITLE}}' => esc_html( get_the_title( $id ) ),
		'{{THUMB}}' => get_the_post_thumbnail( $id, 'medium', array( 'class' => 'thumbnail-type-hotel-form', 'alt' => '' ) ),
	) );
	echo rooty_tnd_dich_html( ob_get_clean() ); // phpcs:ignore
	?>
<script>window.RTT_T = <?php echo wp_json_encode( (object) ( rooty_tnd_tu_dien()[ rooty_tnd_ng() ] ?? array() ), JSON_UNESCAPED_UNICODE ); ?>;</script>
<style id="rt-tour-css">
<?php echo <<<'RTTND'
/*CSS*/
RTTND;
?>
</style>
<script id="rt-tour-js">
<?php echo <<<'RTTND'
/*JS*/
RTTND;
?>
</script>
	<?php
	get_footer();
	exit;
}, 9 );
