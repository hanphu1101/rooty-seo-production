<?php
/**
 * Rooty · SEO trang blog (/cung-doc/ và bản dịch) + bớt CSS/JS thừa ở giao diện mới.
 *
 * 1. Trang blog (template news-template) là trang tổng hợp: og:type website, bỏ article:* và nhãn «Time to read»,
 *    schema thêm CollectionPage (không có breadcrumb lồng trong — BreadcrumbList của Rank Math giữ ở gốc).
 *    og:image: Rank Math tự lấy «Ảnh đại diện» của trang /cung-doc/ (đặt ảnh 1200×630 cho trang là có).
 * 2. Giao diện mới (bài viết + trang blog, trừ khi ?giao_dien=cu): bỏ CSS vòng quay (không có trên trang) và CSS/JS giỏ hàng WooCommerce.
 *    Giữ Popup Maker (popup #55001 chạy trên bài), sourcebuster/order-attribution (nguồn khách) và WCML (đổi tiền).
 *
 * WPCode: PHP Snippet · Run Everywhere.
 */
function rooty_seo_la_trang_blog() {
	return is_page_template( 'page-template/news-template.php' );
}

add_filter( 'rank_math/opengraph/type', function ( $type ) {
	return rooty_seo_la_trang_blog() ? 'website' : $type;
} );

add_filter( 'rank_math/opengraph/slack_enhanced_data', function ( $data ) {
	return rooty_seo_la_trang_blog() ? array() : $data;
} );

add_filter( 'rank_math/json_ld', function ( $data ) {
	if ( ! rooty_seo_la_trang_blog() ) {
		return $data;
	}
	foreach ( $data as $k => $node ) {
		if ( is_array( $node ) && isset( $node['@type'] ) && in_array( $node['@type'], array( 'Article', 'BlogPosting', 'NewsArticle' ), true ) ) {
			unset( $data[ $k ] ); // trang tổng hợp không phải bài viết
		}
	}
	$url              = get_permalink();
	$data['rooty_cp'] = array(
		'@type'       => 'CollectionPage',
		'@id'         => $url . '#webpage',
		'url'         => $url,
		'name'        => wp_strip_all_tags( get_the_title() ),
		'description' => wp_strip_all_tags( (string) get_post_meta( get_the_ID(), 'rank_math_description', true ) ),
		'inLanguage'  => get_bloginfo( 'language' ),
		'isPartOf'    => array( '@id' => home_url( '/#website' ) ),
	);
	return $data;
}, 99 );

// Rank Math in article:author / article:published_time cho trang có og:type article — trang blog không cần
add_action( 'template_redirect', function () {
	if ( rooty_seo_la_trang_blog() ) {
		ob_start( function ( $html ) {
			return preg_replace( '#<meta property="article:[^"]+" content="[^"]*" />\s*#', '', $html );
		} );
	}
}, 1 );

add_action( 'wp_enqueue_scripts', function () {
	if ( ( isset( $_GET['giao_dien'] ) && 'cu' === $_GET['giao_dien'] ) || ! ( is_singular( 'post' ) || rooty_seo_la_trang_blog() || is_category() || is_author() ) ) {
		return;
	}
	foreach ( array( 'mabel-wheel-of-fortune', 'woocommerce-layout', 'woocommerce-smallscreen', 'woocommerce-general', 'wc-blocks-style' ) as $h ) {
		wp_dequeue_style( $h );
	}
	foreach ( array( 'wc-add-to-cart', 'woocommerce', 'jquery-blockui', 'wc-jquery-blockui' ) as $h ) {
		wp_dequeue_script( $h );
	}
}, 999 );

// Blog tiếng Nhật chưa có bài: noindex, follow cho trang blog JA và bỏ hreflang="ja" trỏ tới nó (tự mở lại khi có bài JA đăng)
function rooty_seo_ja_trong() {
	$v = get_transient( 'rooty_so_bai_ja' );
	if ( false === $v ) {
		global $wpdb;
		$v = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}icl_translations t JOIN {$wpdb->posts} p ON p.ID = t.element_id WHERE t.element_type = 'post_post' AND t.language_code = 'ja' AND p.post_status = 'publish'" );
		set_transient( 'rooty_so_bai_ja', $v, 6 * HOUR_IN_SECONDS );
	}
	return 0 === (int) $v;
}

add_filter( 'rank_math/frontend/robots', function ( $r ) {
	if ( rooty_seo_la_trang_blog() && defined( 'ICL_LANGUAGE_CODE' ) && 'ja' === ICL_LANGUAGE_CODE && rooty_seo_ja_trong() ) {
		$r['index']  = 'noindex';
		$r['follow'] = 'follow';
	}
	return $r;
}, 99 );

add_filter( 'wpml_hreflangs', function ( $h ) {
	if ( rooty_seo_la_trang_blog() && rooty_seo_ja_trong() ) {
		unset( $h['ja'] );
	}
	return $h;
} );

add_filter( 'rank_math/sitemap/entry', function ( $url, $type, $obj ) {
	if ( 'post' === $type && isset( $obj->ID ) && 'page-template/news-template.php' === get_page_template_slug( $obj->ID ) && rooty_seo_ja_trong() ) {
		$l = apply_filters( 'wpml_post_language_details', null, $obj->ID );
		if ( is_array( $l ) && 'ja' === $l['language_code'] ) {
			return false;
		}
	}
	return $url;
}, 10, 3 );

// Trang blog / trang chuyên mục lọc theo từ khoá hoặc #thẻ (?tu_khoa=): noindex, follow — không để Google index trang kết quả tìm kiếm (chị Hân 02/12/2026)
add_filter( 'rank_math/frontend/robots', function ( $r ) {
	if ( ( rooty_seo_la_trang_blog() || is_category() || is_author() ) && isset( $_GET['tu_khoa'] ) && '' !== $_GET['tu_khoa'] ) {
		$r['index']  = 'noindex';
		$r['follow'] = 'follow';
	}
	return $r;
}, 99 );
