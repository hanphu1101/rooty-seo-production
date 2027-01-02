<?php
/**
 * Rooty · Đối chiếu tiền đơn «Thanh toán ngay» (created_order_fake) — chị Hân duyệt 02/01/2027 (mục 2–3).
 *
 * Sau khi theme + các snippet giá (#87722 giá theo ngày đi, #87044 ưu đãi nhóm, #88097 tour trong ngày) làm xong đơn,
 * máy chủ tính lại tiền tour bằng chính các hàm giá đó rồi so với dòng tour trên đơn:
 * - Tour trong ngày có «Bảng giá đặt tour» → rooty_tnd_tinh() (cả gói ghép lẫn gói riêng).
 * - Sản phẩm còn lại đi đường theme → giá gói theme × số khách + phụ thu gói, giá theo ngày đi, trừ ưu đãi nhóm.
 * - Vé giao diện mới (#87722 tự tạo đơn từ giá CMS) → bỏ qua.
 * Lệch ≤ 1.000đ: bỏ qua. Đơn thấp hơn giá tính lại quá 10% (hoặc ≤ 0đ) → khoá thanh toán + ghi chú cho CSKH.
 * Lệch khác → chỉ ghi chú. Không gửi mail, không đổi trạng thái đơn. Gỡ: tắt snippet.
 */
if ( ! defined( 'ABSPATH' ) ) {
	return;
}

add_action( 'woocommerce_new_order', function ( $oid ) {
	if ( wp_doing_ajax() && 'created_order_fake' === ( $_POST['action'] ?? '' ) ) {
		$GLOBALS['rooty_dct_order'] = (int) $oid;
	}
} );

/** «yyyy/mm/dd» hoặc «dd/mm/yyyy» → Y-m-d. */
function rooty_dct_ngay( $s ) {
	$s = trim( (string) $s );
	if ( preg_match( '#^(\d{4})/(\d{2})/(\d{2})$#', $s, $x ) ) {
		return "$x[1]-$x[2]-$x[3]";
	}
	return preg_match( '#^(\d{2})/(\d{2})/(\d{4})$#', $s, $x ) ? "$x[3]-$x[2]-$x[1]" : '';
}

/** Tiền tour tính lại ở máy chủ; null = không tính được / không áp dụng. */
function rooty_dct_tinh( $pid, $combo, $ngay, $nl, $te ) {
	if ( function_exists( 'rooty_vtq_goi' ) && rooty_vtq_goi( $pid ) ) {
		return null; // vé giao diện mới: đơn đã tạo từ giá CMS
	}
	if ( function_exists( 'rooty_tnd_la' ) && rooty_tnd_la( $pid ) && rooty_tnd_cfg( $pid ) ) {
		$kq = rooty_tnd_tinh( $pid, $combo, $ngay, $nl, $te, rooty_tnd_chon_cookie( $pid ) ?: array() );
		return $kq['ok'] ? (int) $kq['tour'] : null;
	}
	if ( ! function_exists( 'get_field' ) || ! function_exists( 'rooty_vtq_chuan' ) ) {
		return null;
	}
	$loai = (string) get_field( 'type_single_product', $pid );
	$k    = 'type_product_' . $loai;
	$so   = function ( $v ) { return (int) preg_replace( '/\D/', '', (string) $v ); };
	$i    = null;
	$rows = array_values( array_filter( (array) ( $loai ? get_field( $k, $pid ) : array() ), 'is_array' ) );
	foreach ( $rows as $j => $r ) {
		if ( rooty_vtq_chuan( $r[ 'title_' . $k ] ?? '' ) === rooty_vtq_chuan( $combo ) ) {
			$i = $j;
			break;
		}
	}
	if ( null === $i ) {
		return null;
	}
	$g_nl = $so( $rows[ $i ][ 'price_' . $k ] ?? 0 );
	$g_te = $so( $rows[ $i ][ 'price_child_' . $k ] ?? 0 );
	$theo = function_exists( 'rooty_gnd_theo_goi' ) ? rooty_gnd_theo_goi( $pid ) : array();
	foreach ( $theo[ $i ] ?? array() as $r ) {
		if ( $ngay && ! $r['khoa'] && $r['tu'] <= $ngay && $ngay <= $r['den'] ) {
			$g_nl = $r['nl'] ?: $g_nl;
			$g_te = $r['te'] ?: $g_te;
			break;
		}
	}
	$tong = $nl * $g_nl + $te * $g_te + $so( $rows[ $i ][ 'price_surcharge_' . $k ] ?? 0 );
	if ( function_exists( 'rooty_udn_bat' ) && rooty_udn_bat() && rooty_udn_la_tour_ghep( $combo ) ) {
		$vi  = rooty_udn_id_vi( $pid );
		$den = rooty_udn_den( $vi );
		if ( in_array( $vi, rooty_udn_tours(), true ) && ! ( $den && $ngay && $ngay > $den ) ) {
			$tong -= rooty_udn_giam_them( $nl, $te );
		}
	}
	return $tong;
}

add_action( 'shutdown', function () {
	if ( empty( $GLOBALS['rooty_dct_order'] ) || ! function_exists( 'wc_get_order' ) ) {
		return;
	}
	$order = wc_get_order( $GLOBALS['rooty_dct_order'] );
	if ( ! $order || $order->get_meta( '_rooty_dct' ) ) {
		return;
	}
	$d = array();
	parse_str( wp_unslash( (string) ( $_POST['formData'] ?? '' ) ), $d );
	$item = null;
	foreach ( $order->get_items() as $it ) {
		$item = $it;
		break; // đơn tour 1 dòng
	}
	$tinh = $item ? rooty_dct_tinh( (int) ( $d['proId'] ?? 0 ), (string) ( $d['typeCombo'] ?? '' ), rooty_dct_ngay( $d['dateStart'] ?? '' ), max( 0, (int) ( $d['qtyAdult'] ?? 0 ) ), max( 0, (int) ( $d['qtyChild'] ?? 0 ) ) ) : null;
	if ( null === $tinh ) {
		return;
	}
	$don = (int) round( (float) $item->get_total() );
	$f   = function ( $n ) { return number_format( $n, 0, ',', '.' ) . 'đ'; };
	$order->update_meta_data( '_rooty_dct', wp_json_encode( array( 'don' => $don, 'tinh' => $tinh ) ) );
	if ( abs( $don - $tinh ) > 1000 ) {
		$chan = $don <= 0 || $don < $tinh * 0.9;
		if ( $chan ) {
			$order->update_meta_data( '_rooty_dct_chan', 1 );
		}
		$order->add_order_note( 'ĐỐI CHIẾU TIỀN: tiền tour trên đơn ' . $f( $don ) . ', máy chủ tính lại ' . $f( $tinh ) . '.' . ( $chan ? ' Đã KHOÁ thanh toán online – CSKH kiểm và báo giá lại cho khách.' : ' CSKH kiểm lại trước khi xác nhận.' ) );
	}
	$order->save();
}, 99 );

// Đơn bị khoá vì lệch tiền: không cho thanh toán online (trang thanh toán của đơn báo không thanh toán được)
add_filter( 'woocommerce_order_needs_payment', function ( $can, $order ) {
	return $order && $order->get_meta( '_rooty_dct_chan' ) ? false : $can;
}, 10, 2 );
