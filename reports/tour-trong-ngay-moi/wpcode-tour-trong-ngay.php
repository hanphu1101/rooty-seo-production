<?php
/**
 * Rooty · Tour trong ngày giao diện mới (snippet RIÊNG, tách khỏi snippet vé #87722 — chị Hân 19/12/2026).
 *
 * - Thiết kế theo mẫu https://rootyphuquoc.netlify.app/chi-tiet-tour/ ; dữ liệu lấy thẳng từ các ô theme của tour
 *   (tên, ảnh, «Loại gói dịch vụ», thông tin nhanh, ưu đãi, bài viết, các mục nội dung, hỏi đáp) — không nhập lại.
 * - Chỉ tour thuộc danh mục «Tour trong ngày», bản tiếng Việt, xem thử bằng ?giao_dien=moi (noindex).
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

/** Hai thẻ Bao gồm ✓ / Không bao gồm ✕ như mẫu. */
function rooty_tnd_the_doi( $ok, $no, $t_ok = '', $t_no = '' ) {
	$dem  = function ( $h ) {
		$n = preg_match_all( '/<li[\s>]/i', $h );
		return $n ? ' (' . $n . ' hạng mục)' : '';
	};
	$t_ok = $t_ok ?: '<p class="rtt-card-t"><span aria-hidden="true">✓</span> Dịch vụ bao gồm' . $dem( $ok ) . '</p>';
	$t_no = $t_no ?: '<p class="rtt-card-t"><span aria-hidden="true">✕</span> Dịch vụ không bao gồm' . $dem( $no ) . '</p>';
	return '<div class="rtt-cards"><div class="rtt-card rtt-card-ok">' . $t_ok . '<div class="rtt-rich">' . $ok . '</div></div>'
		. '<div class="rtt-card rtt-card-no">' . $t_no . '<div class="rtt-rich">' . $no . '</div></div></div>';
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

/** Trang chi tiết tour mới. */
function rooty_tnd_trang( $pid ) {
	$ten  = get_the_title( $pid );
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
			$faq .= $ds ? ( $td ? '<h2>' . esc_html( $td ) . '</h2>' : '' ) . $ds : '';
			continue;
		}
		if ( 'gal' === $loai || '' === $td ) {
			continue;
		}
		if ( 'journeys' === $loai ) {
			$khoi = array( 'itinerary' => array(), 'included' => array(), 'policy' => array() );
			foreach ( (array) ( $m['faqs_list_desc_single_product'] ?? array() ) as $b ) {
				$tieu = trim( (string) ( $b['title_faqs_list_desc_single_product'] ?? '' ) );
				$noi  = rooty_tnd_html( $b['desc_faqs_list_desc_single_product'] ?? '' );
				if ( ! trim( wp_strip_all_tags( $noi, true ) ) && ! preg_match( '/<(img|iframe)/', $noi ) ) {
					continue;
				}
				$vao = rooty_tnd_vao( $tieu ?: $td );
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
				} else {
					$noi = '<div class="rtt-rich">' . $noi . '</div>';
				}
				$khoi[ $vao ][] = array( rooty_tnd_thu_tu( $tieu ), count( $khoi[ $vao ] ), '<div class="rtt-lt' . ( 'policy' === $vao ? ' rtt-card' : '' ) . '">' . $h3 . $noi . '</div>' );
			}
			$h2 = '<h2 id="muc-' . (int) $i . '">' . esc_html( $td ) . '</h2>';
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
		if ( 'itinerary' === $vao && false === strpos( rooty_tnd_moc( $noi ), 'rtt-moc' ) ) {
			$them[] = array( $td, '<div class="rtt-muc" id="muc-' . (int) $i . '"><h2>' . esc_html( $td ) . '</h2><div class="rtt-rich">' . $noi . '</div></div>' );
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
		$the[ $vao ][] = '<div class="rtt-muc' . ( 'policy' === $vao ? ' rtt-card' : '' ) . '" id="muc-' . (int) $i . '"><h2>' . esc_html( $td ) . '</h2>' . $noi . '</div>';
	}
	// «Bao gồm» và «Không bao gồm» là 2 mục riêng → 2 thẻ cạnh nhau, mỗi thẻ giữ H2 của mục
	if ( 2 === count( $bg ) && 2 === count( $the['included'] ) && preg_match( '/không|chưa/iu', $bg[1][1] ) ) {
		$the['included'] = array( rooty_tnd_the_doi( $bg[0][2], $bg[1][2], '<h2 id="muc-' . (int) $bg[0][0] . '">' . esc_html( $bg[0][1] ) . '</h2>', '<h2 id="muc-' . (int) $bg[1][0] . '">' . esc_html( $bg[1][1] ) . '</h2>' ) );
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
	$dm  = url_to_postid( home_url( '/tour-phu-quoc-trong-ngay/' ) );
	$img = function ( $id, $size, $attr = '' ) {
		$src = wp_get_attachment_image_src( $id, $size );
		$big = wp_get_attachment_image_src( $id, 'full' );
		$alt = trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) );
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
      <button type="button" class="rtt-gal-i rtt-gal-<?php echo (int) $k; ?>" data-i="<?php echo (int) $k; ?>"><?php echo $img( $a, $k ? 'large' : 'full', $k ? ' loading="lazy"' : ' fetchpriority="high"' ); // phpcs:ignore ?><?php if ( ! $k ) : ?><span class="rtt-gal-zoom">🔍 Bấm vào ảnh để phóng to</span><?php elseif ( trim( (string) get_post_meta( $a, '_wp_attachment_image_alt', true ) ) ) : ?><span class="rtt-gal-cap"><?php echo esc_html( get_post_meta( $a, '_wp_attachment_image_alt', true ) ); ?></span><?php endif; ?><?php if ( 3 === $k && count( $anh ) > 4 ) : ?><span class="rtt-gal-more">+<?php echo count( $anh ) - 4; ?> ảnh</span><?php endif; ?></button>
      <?php endforeach; ?>
      <div class="rtt-gal-all" hidden><?php foreach ( $anh as $a ) { $s = wp_get_attachment_image_src( $a, 'full' ); if ( $s ) { echo '<i data-src="' . esc_url( $s[0] ) . '" data-alt="' . esc_attr( get_post_meta( $a, '_wp_attachment_image_alt', true ) ) . '"></i>'; } } ?></div>
    </div>
    <?php endif; ?>
    <div class="rtt-grid">
      <div class="rtt-main">
        <nav class="rtt-tabs" aria-label="Mục lục tour"><?php foreach ( $tab as $k => $t ) : if ( 'overview' !== $k && ! $phan[ $k ] ) { continue; } ?><a href="#sec-<?php echo esc_attr( $k ); ?>"><?php echo esc_html( $t[0] ); ?></a><?php endforeach; ?></nav>
        <section id="sec-overview" class="rtt-sec">
          <span class="rtt-part"><?php echo esc_html( $tab['overview'][1] ); ?></span>
          <h2><?php echo esc_html( $ten ); ?></h2>
          <?php if ( trim( wp_strip_all_tags( $bai ) ) ) : ?><div class="rtt-rich rtt-bai"><?php echo $bai; // phpcs:ignore ?></div><?php endif; ?>
          <?php if ( $hl && ! $co_hl ) : ?><div class="rtt-hl"><p class="rtt-hl-t">★ Điểm nổi bật của tour</p><ul><?php foreach ( $hl as $b ) : ?><li><?php echo esc_html( $b ); ?></li><?php endforeach; ?></ul></div><?php endif; ?>
        </section>
        <?php foreach ( array( 'itinerary', 'included', 'policy' ) as $k ) : if ( ! $phan[ $k ] ) { continue; } ?>
        <section id="sec-<?php echo esc_attr( $k ); ?>" class="rtt-sec">
          <span class="rtt-part"><?php echo esc_html( $tab[ $k ][1] ); ?></span>
          <?php echo $phan[ $k ]; // phpcs:ignore ?>
        </section>
        <?php endforeach; ?>
      </div>
      <aside class="rtt-book" id="dat-tour" aria-label="Đặt tour">
        <form class="rtt-form" novalidate data-goi="<?php echo esc_attr( wp_json_encode( $goi ) ); ?>" data-chon="<?php echo (int) $chon; ?>" data-ten="<?php echo esc_attr( $ten ); ?>">
          <div class="rtt-price-box">
            <p class="rtt-lbl">Đơn giá / người lớn</p>
            <div class="rtt-price"><strong data-gia><?php echo $g0['nl'] ? esc_html( rooty_tnd_tien( $g0['nl'] ) ) : 'Liên hệ'; ?></strong><s data-goc hidden></s><span class="rtt-giam-tag" data-giam-tag hidden></span></div>
            <p class="rtt-ngay-ghi" data-ngay-ghi hidden></p>
          </div>
          <div class="rtt-step"><label class="rtt-step-t" for="rtt-ngay">1. Ngày khởi hành</label>
            <input type="date" id="rtt-ngay" name="ngay" min="<?php echo esc_attr( wp_date( 'Y-m-d' ) ); ?>" required></div>
          <div class="rtt-step"><p class="rtt-step-t">2. Chọn loại tour</p>
            <div class="rtt-goi"><?php foreach ( $goi as $j => $g ) : ?><button type="button" data-i="<?php echo (int) $j; ?>" aria-pressed="<?php echo $j === $chon ? 'true' : 'false'; ?>"><?php echo esc_html( $g['ten'] ); ?></button><?php endforeach; ?></div>
            <p class="rtt-goi-ghi" data-goi-ghi hidden></p></div>
          <div class="rtt-dat" data-dat>
            <div class="rtt-step"><p class="rtt-step-t">3. Số lượng hành khách</p>
              <div class="rtt-sl<?php echo $cao['free'] ? ' rtt-sl-3' : ''; ?>">
                <div class="rtt-sl-i" data-loai="nl"><p>Người lớn</p><small><?php echo esc_html( $cao['nl'] ); ?></small><div class="rtt-cnt"><button type="button" data-b="-1" aria-label="Bớt người lớn">−</button><output>1</output><button type="button" data-b="1" aria-label="Thêm người lớn">+</button></div></div>
                <div class="rtt-sl-i" data-loai="te"><p>Trẻ em</p><small><?php echo esc_html( $cao['te'] ); ?></small><div class="rtt-cnt"><button type="button" data-b="-1" aria-label="Bớt trẻ em">−</button><output>0</output><button type="button" data-b="1" aria-label="Thêm trẻ em">+</button></div></div>
                <?php if ( $cao['free'] ) : ?><div class="rtt-sl-i" data-loai="eb"><p>Em bé</p><small><?php echo esc_html( $cao['free'] ); ?> (miễn phí)</small><div class="rtt-cnt"><button type="button" data-b="-1" aria-label="Bớt em bé">−</button><output>0</output><button type="button" data-b="1" aria-label="Thêm em bé">+</button></div></div><?php endif; ?>
              </div></div>
            <div class="rtt-step rtt-box"><label class="rtt-step-t" for="rtt-don">4. Điểm đón / trả khách</label>
              <input type="text" id="rtt-don" name="address" placeholder="Nhập tên khách sạn / resort / địa chỉ đón *" autocomplete="street-address" required></div>
            <div class="rtt-step rtt-box"><label class="rtt-step-t" for="rtt-ghi">5. Ghi chú cho Rooty Trip</label>
              <textarea id="rtt-ghi" name="note" rows="3" placeholder="Ví dụ: 1 suất ăn chay, có người lớn tuổi, cần xuất hóa đơn, giờ đón mong muốn…"></textarea></div>
            <div class="rtt-step rtt-box rtt-tam"><p class="rtt-step-t">6. Tạm tính giá tour <span class="rtt-tk" data-tk hidden></span></p><div data-dong></div>
              <div class="rtt-tong"><span>Tổng thanh toán</span><strong data-tong></strong></div></div>
            <div class="rtt-nut"><button type="submit" class="rtt-pay">Thanh toán ngay →</button><a class="rtt-tv" href="https://zalo.me/0886068886" target="_blank" rel="noopener">Tư vấn</a></div>
            <p class="rtt-msg" role="status" aria-live="polite" hidden></p>
          </div>
          <div class="rtt-lh" data-lh hidden><p>Gói này chưa có giá đặt online. Vui lòng liên hệ Rooty Trip để được báo giá.</p>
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
        <label>Họ và tên trưởng đoàn *<input type="text" name="name" autocomplete="name" required></label>
        <label>Số điện thoại / Zalo *<input type="tel" name="phone" autocomplete="tel" inputmode="tel" pattern="[0-9 +.()-]{9,}" required></label>
      </div>
      <label>Email nhận xác nhận *<input type="email" name="email" autocomplete="email" required></label>
      <button type="submit" class="rtt-pay">Xác nhận &amp; thanh toán →</button>
      <div class="rtt-human" hidden></div><p class="rtt-msg" role="status" aria-live="polite" hidden></p>
    </form>
  </div>
  <div class="rtt-mbar"><p><small>Giá từ</small><strong data-mgia><?php echo $g0['nl'] ? esc_html( rooty_tnd_tien( $g0['nl'] ) ) : 'Liên hệ'; ?></strong></p><a href="#dat-tour">Đặt tour ngay</a></div>
  <div class="rtt-lb" hidden><button type="button" class="rtt-lb-x" aria-label="Đóng">×</button><button type="button" class="rtt-lb-p" aria-label="Ảnh trước">‹</button><figure><img alt=""><figcaption></figcaption></figure><button type="button" class="rtt-lb-n" aria-label="Ảnh sau">›</button></div>
</main>
	<?php
	return ob_get_clean();
}

add_action( 'template_redirect', function () {
	if ( is_admin() || ! is_singular( 'product' ) || ! isset( $_GET['giao_dien'] ) || 'moi' !== $_GET['giao_dien'] ) {
		return;
	}
	$id = get_queried_object_id();
	if ( ( defined( 'ICL_LANGUAGE_CODE' ) && 'vi' !== ICL_LANGUAGE_CODE ) || ! rooty_tnd_la( $id ) || ! rooty_tnd_goi( $id ) ) {
		return;
	}
	// Bản xem thử: noindex; URL / title / canonical / schema của Rank Math giữ nguyên
	add_filter( 'rank_math/frontend/robots', function ( $r ) {
		$r['index'] = 'noindex';
		return $r;
	} );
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
.rtt-part { display: inline-block; font-size: 11.5px; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; color: var(--t-dk-2); background: var(--t-soft); border: 1px solid var(--t-line); padding: 4px 10px; border-radius: 999px; margin-bottom: 12px; }
.rtt-sec h2 { margin: 6px 0 12px; font-size: 22px; line-height: 1.3; font-weight: 800; color: var(--t-dk); }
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
.rtt-hl li { padding-left: 22px; position: relative; font-size: 14.5px; }
.rtt-hl li::before { content: "✓"; position: absolute; left: 0; color: var(--t-dk); font-weight: 800; }

/* Lịch trình dạng mốc giờ */
.rtt-tl { position: relative; padding-left: 24px; border-left: 2px solid #c9e1de; margin-left: 7px; }
/* Thẻ đôi như mẫu: Bao gồm ✓ / Không bao gồm ✕ · Chính sách & lưu ý */
.rtt-cards { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; align-items: start; }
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
.rtt-cards .rtt-card > h2 { font-size: 17px; margin: 0 0 10px; }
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
.rtt-book { position: sticky; top: 76px; max-height: calc(100vh - 92px); overflow-y: auto; border-radius: 16px; } /* header theme cố định cao 60px; khung dài hơn màn hình thì cuộn trong khung */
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
.rtt-form input[type="date"], .rtt-form input[type="text"], .rtt-form textarea, .rtt-pm input {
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
RTTND;
?>
</script>
	<?php
	get_footer();
	exit;
}, 9 );
