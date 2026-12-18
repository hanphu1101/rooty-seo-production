<?php
/**
 * Rooty · Giao diện bài viết mới (bố cục fittour) — ĐANG CHẠY CHO MỌI BÀI (bật 02/12/2026, chị Hân duyệt).
 *
 * Xem lại giao diện cũ của một bài: thêm ?giao_dien=cu vào link.
 * Giữ header, menu, chân trang và wp_head/wp_footer của theme (Rank Math, GTM, WPML, WP Rocket…),
 * chỉ thay phần thân bài. Bài dựng bằng Elementor giữ giao diện cũ.
 * Bản mẫu chạy trên máy: reports/blog-mau-fittour/build.py · chị Hân duyệt xong mới bật cho mọi bài.
 * Đọc ô nhập «Bố cục bài viết» (ACF, snippet wpcode-o-nhap-bo-cuc.php); ô trống → hiển thị tự động như cũ.
 *
 * WPCode: PHP Snippet · Run Everywhere.
 */
function rooty_gd_bat() {
	return ! ( isset( $_GET['giao_dien'] ) && 'cu' === $_GET['giao_dien'] );
}

function rooty_gd_luot_xem( $id ) {
	foreach ( array( 'post_views_count', 'views', 'post_views', '_post_views', 'wpb_post_views_count', 'view', 'luot_xem' ) as $k ) {
		$v = get_post_meta( $id, $k, true );
		if ( '' !== $v && is_numeric( $v ) ) {
			return (int) $v;
		}
	}
	return null;
}

function rooty_gd_tat( $s, $n = 220 ) {
	$s = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( html_entity_decode( (string) $s, ENT_QUOTES, 'UTF-8' ) ) ) );
	$s = trim( str_replace( array( '[…]', '[&hellip;]', '[...]' ), '', $s ) );
	if ( mb_strlen( $s ) <= $n ) {
		return $s;
	}
	$cut = mb_substr( $s, 0, $n );
	$dot = mb_strrpos( $cut, '. ' );
	return ( false !== $dot && $dot > 60 ) ? mb_substr( $cut, 0, $dot + 1 ) : rtrim( mb_substr( $cut, 0, mb_strrpos( $cut, ' ' ) ) ) . '…';
}

add_action( 'template_redirect', function () {
	if ( ! rooty_gd_bat() || ! is_singular( 'post' ) ) {
		return;
	}
	$id = get_queried_object_id();
	if ( 'builder' === get_post_meta( $id, '_elementor_edit_mode', true ) ) {
		return; // bài Elementor: giữ giao diện cũ
	}
	$p    = get_post( $id );
	$lang = defined( 'ICL_LANGUAGE_CODE' ) ? ICL_LANGUAGE_CODE : 'vi';
	$vi   = ( 'vi' === $lang );
	$T    = $vi ? array( 'home' => 'Trang chủ', 'blog' => 'Blog', 'dang' => 'Ngày đăng', 'cn' => 'Cập nhật', 'xem' => 'lượt xem', 'muc' => 'Mục lục bài viết',
		'tour' => 'Tour Rooty Trip', 'chitiet' => 'Xem lịch trình chi tiết', 'cung' => 'Cùng chuyên mục', 'tv' => 'Tư vấn lịch trình Phú Quốc',
		'tvp' => 'Liên hệ Rooty Trip để được gợi ý lịch trình và báo giá theo ngày đi.', 'share' => 'Chia sẻ cẩm nang', 'copy' => 'Sao chép',
		'nguon' => 'Nguồn và thời điểm số liệu', 'goc' => 'Nội dung bài viết của Rooty Trip, cập nhật ', 'ghichu' => 'Giá và lịch trình có thể thay đổi theo mùa và điều kiện thời tiết; kiểm tra lại với Rooty Trip trước khi đặt.',
		'hoso' => 'Xem hồ sơ' )
		: array( 'home' => 'Home', 'blog' => 'Blog', 'dang' => 'Published', 'cn' => 'Updated', 'xem' => 'views', 'muc' => 'Table of contents',
		'tour' => 'Rooty Trip tour', 'chitiet' => 'See full itinerary', 'cung' => 'More in this category', 'tv' => 'Plan your Phu Quoc trip',
		'tvp' => 'Contact Rooty Trip for an itinerary and a quote for your dates.', 'share' => 'Share this guide', 'copy' => 'Copy link',
		'nguon' => 'Sources and data date', 'goc' => 'Rooty Trip article, updated ', 'ghichu' => 'Prices and itineraries may change by season and weather; please check with Rooty Trip before booking.',
		'hoso' => 'View profile' );
	$T  += $vi ? array( 'hoi' => 'Câu hỏi thường gặp', 'hash' => 'Từ khoá nổi bật', 'all' => 'Xem toàn bộ cẩm nang →', 'chuoi' => 'Điểm đến, kinh nghiệm và mẹo đi tour do hướng dẫn viên Rooty Trip chia sẻ.', 'nguoi' => '/người', 'tu' => 'Từ ' )
		: array( 'hoi' => 'FAQ', 'hash' => 'Tags', 'all' => 'See all guides →', 'chuoi' => 'Places, tips and tour advice from Rooty Trip guides.', 'nguoi' => '/person', 'tu' => 'From ' );
	$T['qf'] = $vi ? 'Thông tin nhanh' : 'Quick facts';
	// nhãn giao diện tiếng Hàn / Trung / Nhật / Nga (chỉ chữ trên nút và tiêu đề khối, không đụng nội dung bài)
	$TL = array(
		'ko'      => array( 'home' => '홈', 'blog' => '블로그', 'dang' => '게시일', 'cn' => '업데이트', 'xem' => '조회', 'muc' => '목차',
			'tour' => 'Rooty Trip 투어', 'chitiet' => '상세 일정 보기', 'cung' => '같은 카테고리 글', 'tv' => '푸꾸옥 여행 상담',
			'tvp' => '여행 날짜에 맞춘 일정 추천과 견적은 Rooty Trip에 문의하세요.', 'share' => '가이드 공유하기', 'copy' => '링크 복사',
			'nguon' => '출처 및 정보 기준일', 'goc' => 'Rooty Trip 글, 업데이트 ', 'ghichu' => '요금과 일정은 계절과 날씨에 따라 달라질 수 있습니다. 예약 전에 Rooty Trip에 한 번 더 확인해 주세요.',
			'hoso' => '프로필 보기', 'hoi' => '자주 묻는 질문', 'hash' => '태그', 'all' => '가이드 전체 보기 →', 'chuoi' => '푸꾸옥 명소와 여행 팁, 투어 정보를 Rooty Trip 가이드가 전해 드립니다.',
			'nguoi' => '/1인', 'tu' => '최저 ', 'qf' => '한눈에 보기' ),
		'zh-hans' => array( 'home' => '首页', 'blog' => '博客', 'dang' => '发布日期', 'cn' => '更新', 'xem' => '次浏览', 'muc' => '目录',
			'tour' => 'Rooty Trip 行程', 'chitiet' => '查看详细行程', 'cung' => '同类文章', 'tv' => '富国岛行程咨询',
			'tvp' => '联系 Rooty Trip，按出行日期为您推荐行程并报价。', 'share' => '分享攻略', 'copy' => '复制链接',
			'nguon' => '资料来源与更新时间', 'goc' => 'Rooty Trip 文章，更新于 ', 'ghichu' => '价格和行程可能因季节和天气而调整，预订前请与 Rooty Trip 确认。',
			'hoso' => '查看简介', 'hoi' => '常见问题', 'hash' => '标签', 'all' => '查看全部攻略 →', 'chuoi' => '富国岛景点、旅行贴士与行程建议，由 Rooty Trip 导游分享。',
			'nguoi' => '/人', 'tu' => '起价 ', 'qf' => '速览' ),
		'ja'      => array( 'home' => 'ホーム', 'blog' => 'ブログ', 'dang' => '公開日', 'cn' => '更新日', 'xem' => '回閲覧', 'muc' => '目次',
			'tour' => 'Rooty Trip ツアー', 'chitiet' => '詳しい日程を見る', 'cung' => '同じカテゴリーの記事', 'tv' => 'フーコック旅行のご相談',
			'tvp' => 'ご旅行の日程に合わせたプランとお見積りは Rooty Trip へお問い合わせください。', 'share' => 'ガイドをシェア', 'copy' => 'リンクをコピー',
			'nguon' => '出典・情報の更新時期', 'goc' => 'Rooty Trip の記事、更新日 ', 'ghichu' => '料金と日程は季節や天候により変わる場合があります。ご予約前に Rooty Trip へご確認ください。',
			'hoso' => 'プロフィールを見る', 'hoi' => 'よくある質問', 'hash' => 'タグ', 'all' => 'ガイドをすべて見る →', 'chuoi' => 'フーコックの見どころ、旅のヒント、ツアー情報を Rooty Trip のガイドがお届けします。',
			'nguoi' => '/人', 'tu' => '', 'qf' => 'ひと目でわかる' ),
		'ru'      => array( 'home' => 'Главная', 'blog' => 'Блог', 'dang' => 'Опубликовано', 'cn' => 'Обновлено', 'xem' => 'просмотров', 'muc' => 'Содержание',
			'tour' => 'Тур Rooty Trip', 'chitiet' => 'Подробная программа', 'cung' => 'Ещё в этой рубрике', 'tv' => 'Подбор маршрута по Фукуоку',
			'tvp' => 'Напишите Rooty Trip — подберём маршрут и рассчитаем стоимость на ваши даты.', 'share' => 'Поделиться', 'copy' => 'Скопировать ссылку',
			'nguon' => 'Источники и дата данных', 'goc' => 'Статья Rooty Trip, обновлено ', 'ghichu' => 'Цены и программы могут меняться в зависимости от сезона и погоды; уточняйте у Rooty Trip перед бронированием.',
			'hoso' => 'Профиль', 'hoi' => 'Частые вопросы', 'hash' => 'Теги', 'all' => 'Все статьи →', 'chuoi' => 'Места, советы и маршруты по Фукуоку от гидов Rooty Trip.',
			'nguoi' => '/чел.', 'tu' => 'от ', 'qf' => 'Коротко' ),
	);
	if ( isset( $TL[ $lang ] ) ) {
		$T = array_merge( $T, $TL[ $lang ] );
	}
	// ô nhập ACF «Bố cục bài viết»
	$f = function ( $k ) use ( $id ) {
		return function_exists( 'get_field' ) ? get_field( $k, $id ) : null;
	};
	$dong = function ( $k ) use ( $f ) {
		return array_values( array_filter( (array) $f( $k ), function ( $x ) {
			return is_array( $x ) && '' !== trim( (string) ( isset( $x['nd'] ) ? $x['nd'] : ( isset( $x['q'] ) ? $x['q'] : ( isset( $x['t'] ) ? $x['t'] : '' ) ) ) );
		} ) );
	};
	$gon   = ( 'gon' === $f( 'bc_dau' ) );
	$sapo  = trim( (string) $f( 'bc_sapo' ) );
	$nhanh = array_slice( $dong( 'bc_nhanh' ), 0, 4 );
	$kp    = $dong( 'bc_kp' );
	$hoi   = $dong( 'bc_hoi' );
	$nguon = $dong( 'bc_nguon' );

	// ---- nội dung: bỏ mục lục Easy TOC, gắn id H2, dựng mục lục đặt trước H2 đầu tiên
	$c = apply_filters( 'the_content', $p->post_content );
	$c = preg_replace( '#<div id="ez-toc-container".*?</nav>\s*</div>#s', '', $c );
	// sapo trên ảnh đầu bài: chỉ khi bài có ô Tóm tắt (Excerpt) riêng, khác câu mở đầu thân bài (chị Hân 02/12/2026).
	// Chưa nhập Tóm tắt, hoặc Tóm tắt trùng câu đầu đoạn 1 → ẩn, đầu bài chỉ còn H1 + khối meta; thân bài giữ nguyên đoạn mở đầu.
	$intro = has_excerpt( $id ) ? rooty_gd_tat( $p->post_excerpt, 170 ) : '';
	if ( '' !== $intro ) {
		$chu = function ( $s ) {
			return mb_substr( preg_replace( '/[^\p{L}\p{N}]+/u', '', mb_strtolower( wp_strip_all_tags( html_entity_decode( (string) $s, ENT_QUOTES, 'UTF-8' ) ) ) ), 0, 40 );
		};
		if ( preg_match( '#<p[^>]*>(.*?)</p>#s', $c, $m ) && $chu( $m[1] ) === $chu( $intro ) ) {
			$intro = '';
		}
	}
	if ( $hoi ) {
		$c .= '<h2>' . esc_html( $T['hoi'] ) . '</h2><div class="rt-faq">';
		foreach ( $hoi as $n => $x ) {
			$c .= '<details' . ( $n ? '' : ' open' ) . '><summary>' . esc_html( $x['q'] ) . '</summary><p>' . esc_html( $x['a'] ) . '</p></details>';
		}
		$c .= '</div>';
	}
	// mục lục đánh số: H2 → 1, 2…; H3 nằm dưới H2 nào → 1.1, 1.2…
	$muc = array();
	$so  = array( 0, 0 );
	$c   = preg_replace_callback( '#<h([23])([^>]*)>(.*?)</h\1>#s', function ( $m ) use ( &$muc, &$so ) {
		$t = trim( wp_strip_all_tags( $m[3] ) );
		if ( '3' === $m[1] && ! $so[0] ) {
			return $m[0]; // H3 trước H2 đầu tiên: không đưa vào mục lục
		}
		if ( '2' === $m[1] ) {
			$so = array( $so[0] + 1, 0 );
			$n  = (string) $so[0];
		} else {
			$so[1]++;
			$n = $so[0] . '.' . $so[1];
		}
		$i     = ( sanitize_title( remove_accents( $t ) ) ?: 'muc' ) . '-' . str_replace( '.', '-', $n );
		$muc[] = array( $i, $t, $n, $m[1] );
		$attr  = preg_replace( '/\sid="[^"]*"/', '', $m[2] );
		return '<h' . $m[1] . ' id="' . esc_attr( $i ) . '"' . $attr . '>' . $m[3] . '</h' . $m[1] . '>';
	}, $c );
	if ( $muc ) {
		$toc = '<details class="rt-toc" open><summary><span class="rt-ct">' . esc_html( $T['muc'] ) . '</span></summary><ol>';
		foreach ( $muc as $x ) {
			$toc .= '<li class="rt-l' . $x[3] . '"><a href="#' . esc_attr( $x[0] ) . '"><b>' . esc_html( $x[2] ) . '</b>' . esc_html( $x[1] ) . '</a></li>';
		}
		$toc .= '</ol></details>';
		$pos = strpos( $c, '<h2' );
		$c   = false === $pos ? $toc . $c : substr_replace( $c, $toc, $pos, 0 );
	}

	// ---- hộp tour đầu tiên trong bài → thẻ tour cột phải
	$tour = '';
	$che  = $f( 'bc_tour' ) ?: 'tudong';
	$sp   = (int) $f( 'bc_tour_sp' );
	$sp   = $sp ? (int) apply_filters( 'wpml_object_id', $sp, 'product', true ) : 0;
	if ( 'chon' === $che && $sp && function_exists( 'wc_get_product' ) && ( $pr = wc_get_product( $sp ) ) ) {
		$gia  = $pr->get_price() ? ( $pr->is_type( 'variable' ) ? $T['tu'] : '' ) . number_format( (float) $pr->get_price(), 0, ',', '.' ) . 'đ' . $T['nguoi'] : '';
		$tour = '<div class="rt-card rt-tour"><span class="rt-badge">' . esc_html( $T['tour'] ) . '</span><h4>' . esc_html( get_the_title( $sp ) ) . '</h4>'
			. ( $gia ? '<div class="rt-gia">' . esc_html( $gia ) . '</div>' : '' )
			. '<a class="rt-btn" href="' . esc_url( get_permalink( $sp ) ) . '">' . esc_html( $T['chitiet'] ) . '</a></div>';
	}
	$i = 'tudong' === $che ? strpos( $c, 'class="productBox"' ) : false;
	if ( false !== $i ) {
		$k = substr( $c, $i, 3000 );
		if ( preg_match( '#productBox_content_title[^>]*>(.*?)</#s', $k, $mt ) ) {
			$gia = preg_match( '#productBox_content_info_price[^>]*>(.*?)</#s', $k, $mg ) ? rooty_gd_tat( $mg[1] ) : '';
			$url = preg_match( '#href="([^"]+)"#', $k, $mu ) ? $mu[1] : home_url( '/' );
			$tour = '<div class="rt-card rt-tour"><span class="rt-badge">' . esc_html( $T['tour'] ) . '</span><h4>' . esc_html( rooty_gd_tat( $mt[1] ) ) . '</h4>'
				. ( $gia ? '<div class="rt-gia">' . esc_html( $gia ) . '</div>' : '' )
				. '<a class="rt-btn" href="' . esc_url( $url ) . '">' . esc_html( $T['chitiet'] ) . '</a></div>';
		}
	}

	// ---- bài cùng chuyên mục (có ảnh nhỏ)
	$cats = get_the_category( $id );
	$cat  = $cats ? $cats[0] : null;
	// chuyên mục → URL chuyên mục gốc (đã dùng giao diện mới, khớp BreadcrumbList Rank Math); #thẻ → tìm trên /cung-doc/ (noindex)
	$blog    = get_permalink( (int) apply_filters( 'wpml_object_id', 12568, 'page', true ) );
	$cat_url = $cat ? get_category_link( $cat ) : $blog;
	$lq   = '';
	$lqt  = trim( (string) $f( 'bc_lq_tieude' ) ) ?: $T['cung'];
	$lqds = 'chon' === $f( 'bc_lq' ) ? array_filter( array_map( 'intval', (array) $f( 'bc_lq_ds' ) ) ) : array();
	if ( $lqds || $cat ) {
		foreach ( ( $lqds ? array_filter( array_map( 'get_post', $lqds ) ) : get_posts( array( 'category' => $cat->term_id, 'numberposts' => 4, 'exclude' => array( $id ), 'suppress_filters' => false ) ) ) as $q ) {
			$th  = get_the_post_thumbnail_url( $q, 'thumbnail' );
			$lq .= '<a href="' . esc_url( get_permalink( $q ) ) . '">' . ( $th ? '<span class="rt-th" style="background-image:url(' . esc_url( $th ) . ')"></span>' : '' ) . esc_html( get_the_title( $q ) ) . '</a>';
		}
	}

	// ---- tác giả
	$aid  = (int) $p->post_author;
	$tg   = get_the_author_meta( 'display_name', $aid );
	$ng   = ( 88 === $aid ); // Lâm Thành Nguyên
	$tgurl = $ng ? home_url( '/huong-dan-vien-lam-thanh-nguyen/' ) : get_author_posts_url( $aid );
	$tganh = $ng ? home_url( '/wp-content/uploads/2023/06/327036649_699566078237754_6090751383859532415_n-600x800.jpg' ) : home_url( '/wp-content/uploads/2023/02/cropped-logo-tron-nho.jpg' );
	$the   = $ng ? array( 'Hướng dẫn viên du lịch quốc tế · Rooty Trip', '10 năm dẫn tour · Thẻ HDV quốc tế' ) : array( 'Rooty Trip Phú Quốc' );
	$doan  = $ng ? array(
		'Hướng dẫn viên du lịch quốc tế tại <strong>Rooty Trip Phú Quốc</strong> với <strong>10 năm dẫn tour</strong>, gắn bó với Rooty Trip từ năm 2018.',
		'Am hiểu <strong>các điểm tham quan, hoạt động biển đảo và khám phá thiên nhiên Phú Quốc</strong>. Không chỉ dẫn tour, anh còn chia sẻ kinh nghiệm, thông tin hữu ích và gợi ý lịch trình qua các bài viết trên website Rooty Trip.',
		'<strong>Kinh nghiệm thực địa:</strong> trực tiếp tổ chức và hướng dẫn các hoạt động biển đảo, khám phá thiên nhiên, đồng hành cùng du khách trong suốt hành trình.',
	) : array( esc_html( get_the_author_meta( 'description', $aid ) ?: 'Bài viết của đội Rooty Trip Phú Quốc.' ) );
	if ( $ng && 'vi' !== $lang ) { // thẻ tác giả theo ngôn ngữ bài (bản dịch chị Hân duyệt 02/12/2026: reports/blog-mau-fittour/the-tac-gia-ban-dich.md)
		$TG = array(
			'en'      => array( array( 'International tour guide · Rooty Trip', '10 years guiding · International guide licence' ), array(
				'International tour guide at <strong>Rooty Trip Phu Quoc</strong> with <strong>10 years of guiding tours</strong>, part of the Rooty Trip team since 2018.',
				'Knows <strong>Phu Quoc\'s sights, island and sea activities, and nature trips</strong> inside out. Besides leading tours, he shares travel tips, useful information and itinerary ideas through articles on the Rooty Trip website.',
				'<strong>Hands-on experience:</strong> he organises and leads island, sea and nature trips himself, staying with guests from start to finish.' ) ),
			'ko'      => array( array( '국제 관광 가이드 · Rooty Trip', '투어 경력 10년 · 국제 가이드 자격증' ), array(
				'<strong>Rooty Trip 푸꾸옥</strong>의 국제 관광 가이드로, <strong>10년 동안 투어를 이끌어 왔으며</strong> 2018년부터 Rooty Trip과 함께하고 있습니다.',
				'<strong>푸꾸옥의 명소, 섬·바다 액티비티, 자연 탐방</strong>에 정통합니다. 투어 안내뿐 아니라 Rooty Trip 웹사이트의 글을 통해 여행 팁과 유용한 정보, 일정 아이디어를 나누고 있습니다.',
				'<strong>현장 경험:</strong> 섬·바다 액티비티와 자연 탐방을 직접 기획하고 안내하며, 여행 내내 고객과 함께합니다.' ) ),
			'zh-hans' => array( array( '国际导游 · Rooty Trip', '10年带团经验 · 国际导游证' ), array(
				'<strong>Rooty Trip 富国岛</strong>国际导游，拥有<strong>10年带团经验</strong>，自2018年起加入 Rooty Trip。',
				'熟悉<strong>富国岛的景点、海岛与海上活动以及自然探索路线</strong>。除了带团，他还通过 Rooty Trip 网站上的文章分享旅行经验、实用信息和行程建议。',
				'<strong>实地经验：</strong>亲自策划并带领海岛、海上和自然探索活动，全程陪伴游客。' ) ),
			'ja'      => array( array( '国際ツアーガイド · Rooty Trip', 'ガイド歴10年 · 国際ガイド資格' ), array(
				'<strong>Rooty Trip フーコック</strong>の国際ツアーガイド。<strong>ガイド歴10年</strong>、2018年から Rooty Trip に在籍しています。',
				'<strong>フーコックの観光スポット、島や海のアクティビティ、自然散策</strong>に精通しています。ツアーの案内だけでなく、Rooty Trip のウェブサイトの記事で旅のヒントや役立つ情報、旅程のアイデアを紹介しています。',
				'<strong>現場での経験：</strong>島や海のアクティビティ、自然散策を自ら企画・案内し、旅の最初から最後までお客様に同行します。' ) ),
			'ru'      => array( array( 'Международный гид · Rooty Trip', '10 лет проводит туры · Удостоверение международного гида' ), array(
				'Международный гид <strong>Rooty Trip Фукуок</strong> с <strong>10-летним опытом проведения туров</strong>, в команде Rooty Trip с 2018 года.',
				'Хорошо знает <strong>достопримечательности Фукуока, островные и морские программы, природные маршруты</strong>. Помимо туров, делится советами, полезной информацией и идеями маршрутов в статьях на сайте Rooty Trip.',
				'<strong>Практический опыт:</strong> сам организует и проводит островные, морские и природные программы и сопровождает гостей на протяжении всей поездки.' ) ),
		);
		list( $the, $doan ) = $TG[ isset( $TG[ $lang ] ) ? $lang : 'en' ];
	}

	$xem  = rooty_gd_luot_xem( $id );
	$tags = get_the_tags( $id );
	$chuoi = ( 'an' !== $f( 'bc_chuoi' ) && $cat );
	$anh  = get_the_post_thumbnail_url( $id, 'full' );
	$link = get_permalink( $id );

	get_header();
	?>
<div class="rtb">
<section class="rt-hero<?php echo $gon ? ' rt-gon' : ''; ?>"<?php if ( ! $gon ) : ?> style="background-image:url('<?php echo esc_url( $anh ); ?>')"<?php endif; ?>><div class="rt-in"><div class="rt-box">
<div class="rt-crumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( $T['home'] ); ?></a> › <?php if ( $cat ) : ?><a href="<?php echo esc_url( $cat_url ); ?>"><?php echo esc_html( $cat->name ); ?></a><?php endif; ?></div>
<h1><?php echo esc_html( get_the_title( $id ) ); ?></h1>
<?php if ( $sapo ) : ?><p class="rt-sapo"><?php echo esc_html( $sapo ); ?></p><?php endif; ?>
<?php if ( '' !== $intro ) : ?><p class="rt-intro"><?php echo esc_html( $intro ); ?></p><?php endif; ?>
<div class="rt-meta"><img class="rt-av" src="<?php echo esc_url( $tganh ); ?>" alt=""><a href="<?php echo esc_url( $tgurl ); ?>"><?php echo esc_html( $tg ); ?></a><span class="rt-tick">✔</span>
<span class="rt-pill">🗓 <?php echo esc_html( $T['dang'] ); ?>: <?php echo esc_html( get_the_date( 'd/m/Y', $id ) ); ?></span>
<span class="rt-pill">↻ <?php echo esc_html( $T['cn'] ); ?>: <?php echo esc_html( get_the_modified_date( 'd/m/Y', $id ) ); ?></span>
<?php if ( null !== $xem ) : ?><span class="rt-rt">👁 <?php echo esc_html( number_format( $xem, 0, ',', '.' ) . ' ' . $T['xem'] ); ?></span><?php endif; ?></div>
</div><?php if ( $gon && $anh ) : ?><img class="rt-dd" src="<?php echo esc_url( $anh ); ?>" alt="<?php echo esc_attr( get_the_title( $id ) ); ?>"><?php endif; ?></div></section>
<div class="rt-wrap"><div class="rt-grid">
<main><article class="rt-art"><?php if ( $nhanh ) : ?><div class="rt-qk"><?php foreach ( $nhanh as $x ) : ?><div class="rt-qi"><span class="rt-ic"><?php echo esc_html( $x['ic'] ?: '•' ); ?></span><div><?php if ( $x['nhan'] ) : ?><small><?php echo esc_html( $x['nhan'] ); ?></small><?php endif; ?><b><?php echo esc_html( $x['nd'] ); ?></b></div></div><?php endforeach; ?></div><?php endif; ?>
<?php echo $c; // phpcs:ignore -- nội dung đã qua the_content ?>
<section class="rt-src"><h2><?php echo esc_html( $T['nguon'] ); ?></h2><?php
	// Nguồn có link + nhóm (chị Hân 18/12/2026): dòng liền nhau cùng «nhom» gom dưới một <h3>; có «url» thì tên nguồn thành link.
	// Link ngoài rootytrip.com mở tab mới, rel="noopener nofollow"; link trong web giữ bình thường.
	$nhom_cu = null;
	$mo      = false;
	foreach ( $nguon as $x ) {
		$n = trim( (string) ( isset( $x['nhom'] ) ? $x['nhom'] : '' ) );
		if ( '' !== $n && $n !== $nhom_cu ) {
			if ( $mo ) { echo '</ul>'; }
			echo '<h3>' . esc_html( $n ) . '</h3><ul>';
			$mo      = true;
			$nhom_cu = $n;
		} elseif ( ! $mo ) {
			echo '<ul>';
			$mo = true;
		}
		$u = trim( (string) ( isset( $x['url'] ) ? $x['url'] : '' ) );
		$t = esc_html( $x['t'] );
		if ( '' !== $u ) {
			$trong = false !== stripos( (string) wp_parse_url( $u, PHP_URL_HOST ), 'rootytrip.com' );
			$t     = '<a href="' . esc_url( $u ) . '"' . ( $trong ? '' : ' target="_blank" rel="noopener nofollow"' ) . '>' . $t . '</a>';
		}
		echo '<li>' . $t . '</li>';
	}
	if ( $mo && null !== $nhom_cu ) { echo '</ul><ul>'; } elseif ( ! $mo ) { echo '<ul>'; }
	echo '<li>' . esc_html( $T['goc'] . get_the_modified_date( 'd/m/Y', $id ) . '.' ) . '</li></ul>';
	// chị Hân 18/12/2026: bỏ dòng «Phạm vi áp dụng» và câu ghi chú cố định «Giá và lịch trình có thể thay đổi…» cuối mục nguồn
	?></section>
<?php if ( $chuoi ) : ?><div class="rt-chuoi"><div><b><?php echo esc_html( $cat->name ); ?></b><span><?php echo esc_html( rooty_gd_tat( category_description( $cat ), 140 ) ?: $T['chuoi'] ); ?></span></div><a href="<?php echo esc_url( $cat_url ); ?>"><?php echo esc_html( $T['all'] ); ?></a></div><?php endif; ?>
<?php if ( $tags ) : ?><div class="rt-hash"><span><?php echo esc_html( $T['hash'] ); ?></span><?php foreach ( $tags as $x ) { echo '<a href="' . esc_url( add_query_arg( 'tu_khoa', $x->name, $blog ) ) . '">#' . esc_html( $x->name ) . '</a>'; } ?></div><?php endif; ?>
<div class="rt-author"><div class="rt-ah"><img src="<?php echo esc_url( $tganh ); ?>" alt="<?php echo esc_attr( $tg ); ?>"><div class="rt-an"><div class="rt-tags"><?php foreach ( $the as $x ) { echo '<span>' . esc_html( $x ) . '</span>'; } ?></div>
<div class="rt-nm"><h4><?php echo esc_html( $tg ); ?></h4><a class="rt-ho" href="<?php echo esc_url( $tgurl ); ?>"><?php echo esc_html( $T['hoso'] ); ?></a></div></div></div>
<div class="rt-ab"><?php foreach ( $doan as $x ) { echo '<p>' . wp_kses( $x, array( 'strong' => array() ) ) . '</p>'; } ?></div></div>
</article></main>
<aside class="rt-side"><?php if ( $kp ) : ?><div class="rt-card <?php echo 'huuich' === $f( 'bc_kp_kieu' ) ? 'rt-hi' : 'rt-ts'; ?>"><span class="rt-ct"><?php echo esc_html( trim( (string) $f( 'bc_kp_tieude' ) ) ?: $T['qf'] ); ?></span>
<?php foreach ( $kp as $x ) : if ( 'huuich' === $f( 'bc_kp_kieu' ) ) : ?><div class="rt-it"><span class="rt-ic"><?php echo esc_html( $x['ic'] ?: '•' ); ?></span><div><?php if ( $x['nhan'] ) : ?><small><?php echo esc_html( $x['nhan'] ); ?></small><?php endif; ?><b><?php echo esc_html( $x['nd'] ); ?></b></div></div>
<?php else : ?><div class="rt-li"><?php if ( $x['nhan'] ) : ?><b><?php echo esc_html( $x['nhan'] ); ?>:</b> <?php endif; echo esc_html( $x['nd'] ); ?></div><?php endif; endforeach; ?></div><?php endif; ?>
<?php if ( $f( 'bc_tgnho' ) ) : ?><div class="rt-card rt-tgn"><img src="<?php echo esc_url( $tganh ); ?>" alt="<?php echo esc_attr( $tg ); ?>"><div><b><?php echo esc_html( $tg ); ?></b><small><?php echo esc_html( $the[0] ); ?></small><a href="<?php echo esc_url( $tgurl ); ?>"><?php echo esc_html( $T['hoso'] ); ?> →</a></div></div><?php endif; ?>
<?php echo $tour; // phpcs:ignore ?>
<?php if ( $lq ) : ?><div class="rt-card rt-lq"><span class="rt-ct"><?php echo esc_html( $lqt ); ?></span><?php echo $lq; // phpcs:ignore ?></div><?php endif; ?>
<div class="rt-card rt-tv"><span class="rt-ct"><?php echo esc_html( $T['tv'] ); ?></span><p><?php echo esc_html( $T['tvp'] ); ?></p><a class="rt-btn" href="tel:0886068886">Hotline: 0886 068 886</a></div>
<div class="rt-card"><span class="rt-ct"><?php echo esc_html( $T['share'] ); ?></span><div class="rt-share"><a class="rt-fb" href="https://www.facebook.com/rootytripphuquoc" target="_blank" rel="noopener">Facebook</a><a class="rt-tt" href="https://www.tiktok.com/@rootytrip.official" target="_blank" rel="noopener">TikTok</a></div></div>
</aside></div></div></div>
<style>
header.header{z-index:9999}
.rtb{--g:#1e6b5d;--dk:#1e6b5d;--o:#e65c00;--o2:#fff4ec;--ink:#14221f;--txt:#3a4744;--mut:#64716d;--line:#e2e8f0;font-family:Inter,system-ui,sans-serif;background:#f8fafc;color:var(--ink);line-height:1.65}
.rtb *{box-sizing:border-box}.rtb img,.rtb iframe,.rtb video{max-width:100%}.rtb img{height:auto}
.rtb .rt-hero{position:relative;min-height:0;display:flex;align-items:flex-end;background:#0b2a24 center/cover no-repeat}
.rtb .rt-hero:before{content:"";position:absolute;inset:0;background:linear-gradient(90deg,rgba(5,20,17,.92) 0%,rgba(5,20,17,.72) 45%,rgba(5,20,17,.15) 100%)}
.rtb .rt-in{position:relative;max-width:1180px;margin:0 auto;width:100%;padding:88px 24px 44px;color:#fff}.rtb .rt-box{max-width:720px}
.rtb .rt-crumb{font-size:12.5px;opacity:.85}.rtb .rt-crumb a{color:#fff;text-decoration:none}
.rtb .rt-hero h1{color:#fff;font-size:42px;line-height:1.15;margin:14px 0 12px;font-weight:800}
.rtb .rt-intro{font-size:16px;opacity:.95;margin:0 0 20px;color:#fff;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}@media(max-width:900px){.rtb .rt-intro{-webkit-line-clamp:3}}
.rtb .rt-meta{display:flex;flex-wrap:wrap;gap:10px;align-items:center;font-size:13.5px;border-top:1px solid rgba(255,255,255,.18);padding-top:16px}
.rtb .rt-av{width:34px;height:34px;border-radius:50%;object-fit:cover;border:2px solid #fff}.rtb .rt-meta a{color:#fff;font-weight:700;text-decoration:none}.rtb .rt-tick{color:#4cb5ff}
.rtb .rt-pill{background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.2);border-radius:999px;padding:5px 12px}.rtb .rt-rt{color:#ffc46b}
.rtb .rt-wrap{max-width:1180px;margin:0 auto;padding:36px 24px 60px}
.rtb .rt-grid{display:grid;grid-template-columns:minmax(0,1fr) 320px;gap:44px;align-items:start}.rtb .rt-grid>*{min-width:0}
.rtb .rt-side{position:sticky;top:90px}
.rtb .rt-card{background:#fff;border:1px solid var(--line);border-radius:16px;padding:18px;margin-bottom:20px}
.rtb .rt-ct{display:block;font-size:12.5px;font-weight:800;letter-spacing:.04em;text-transform:uppercase;color:var(--ink);border-left:3px solid var(--o);padding-left:9px;margin-bottom:12px}
.rtb .rt-toc{background:#fff;border:1px solid var(--line);border-radius:16px;padding:16px 18px;margin:0 0 30px}
.rtb .rt-toc summary{cursor:pointer;list-style:none;display:flex;align-items:center}.rtb .rt-toc summary::-webkit-details-marker{display:none}.rtb .rt-toc summary .rt-ct{margin:0}
.rtb .rt-toc summary:after{content:"⌄";margin-left:auto;color:var(--mut);font-size:18px}.rtb .rt-toc[open] summary:after{transform:rotate(180deg)}
.rtb .rt-art .rt-toc ol{list-style:none;margin:12px 0 0;padding:0;font-size:14px;columns:2;column-gap:24px;background:none;border:0}
.rtb .rt-toc li{break-inside:avoid;margin:0;padding:0}.rtb .rt-toc li:before{display:none}
.rtb .rt-art .rt-toc a{display:flex;gap:8px;padding:6px;text-decoration:none;color:var(--ink);border-radius:8px;line-height:1.4}.rtb .rt-art .rt-toc a:hover{background:var(--o2)}.rtb .rt-toc a b{flex:none;min-width:24px;color:var(--o);font-weight:800}.rtb .rt-toc .rt-l3 a{padding-left:30px;color:var(--mut);font-size:13.5px}.rtb .rt-toc .rt-l3 a b{min-width:30px;font-weight:700}
.rtb .rt-art{font-size:15.5px;color:var(--txt);overflow-wrap:break-word}.rtb .rt-art p{margin:0 0 16px}.rtb .rt-art a{color:var(--o);text-decoration:underline;text-underline-offset:3px;font-weight:600}.rtb .rt-art a:hover{color:#c2410c}
.rtb .rt-art h2{font-size:28px;line-height:1.25;color:var(--ink);font-weight:700;border-left:4px solid var(--o);padding-left:16px;margin:44px 0 18px;scroll-margin-top:100px}
.rtb .rt-art h3{font-size:20px;color:var(--ink);margin:26px 0 12px}
.rtb .rt-art ul,.rtb .rt-art ol{background:none;border:0;border-radius:0;padding:0 0 0 4px;margin:0 0 20px}
.rtb .rt-art ul{list-style:none}.rtb .rt-art ul li{position:relative;padding-left:20px;margin:6px 0}.rtb .rt-art ul li:before{content:"+";position:absolute;left:0;color:var(--o);font-weight:800}
.rtb .rt-art img{border-radius:16px}.rtb .rt-art .wp-caption{width:auto!important;max-width:100%;margin:22px 0}
.rtb .rt-art .wp-caption-text,.rtb .rt-art figcaption{font-size:12.5px;font-style:italic;color:var(--mut);text-align:center}
.rtb .rt-art table{width:100%;border-collapse:separate;border-spacing:0;font-size:14px;border:1px solid var(--line);border-radius:16px;overflow:hidden;background:#fff;margin:0 0 20px}
.rtb .rt-art th,.rtb .rt-art td{padding:11px 14px;border-bottom:1px solid var(--line);text-align:left;vertical-align:top}
.rtb .rt-art tr:first-child td,.rtb .rt-art th{background:#f1f5f9;font-weight:700;color:var(--ink)}
.rtb .rt-art blockquote{background:var(--o2);border:1px solid #ffd6b8;border-radius:16px;margin:20px 0;padding:16px 20px}
.rtb .rt-art .productBox{display:flex;gap:18px;align-items:center;border-radius:18px;padding:16px;margin:24px 0;background:linear-gradient(135deg,var(--dk),#155447)!important;color:#fff;border:0}
.rtb .rt-art .productBox img{flex:none;width:200px;height:130px;object-fit:cover;border-radius:12px;margin:0}.rtb .rt-art .productBox_content{flex:1;min-width:0;background:transparent!important;padding:0!important;border:0!important}.rtb .rt-art .productBox,.rtb .rt-art .productBox *{font-family:Inter,system-ui,sans-serif!important;text-align:left!important}
.rtb .rt-art .productBox_content_title{font-weight:800;font-size:18px;line-height:1.3;color:#fff!important;margin:0 0 10px}.rtb .rt-art .productBox_content_info{display:flex!important;flex-direction:row!important;flex-wrap:wrap;align-items:center!important;justify-content:flex-start!important;gap:8px 14px}.rtb .rt-art .productBox_content_info_price{color:#ffc46b!important;font-weight:800;font-size:20px}.rtb .rt-art .productBox_content_info_day{color:#cfe3dd!important;font-size:13px;background:rgba(255,255,255,.1);border-radius:999px;padding:3px 10px}
.rtb .rt-art .productBox_content_info_button{background:var(--o)!important;border-radius:999px;padding:0!important;margin-left:auto}.rtb .rt-art .productBox_content_info_button a{display:block;padding:9px 20px;color:#fff!important;text-decoration:none;font-weight:800;font-size:14px;text-transform:uppercase}
.rtb .rt-tour{background:linear-gradient(160deg,var(--dk),#155447);color:#fff;border:0}.rtb .rt-tour h4{color:#fff;margin:0 0 8px;font-size:18px}
.rtb .rt-badge{display:inline-block;background:#ffc46b;color:#3a2405;font-size:11px;font-weight:800;text-transform:uppercase;border-radius:6px;padding:4px 9px;margin-bottom:10px}
.rtb .rt-gia{font-size:22px;font-weight:800;color:#ffc46b;margin:10px 0}
.rtb .rt-btn{display:block;text-align:center;background:var(--o);color:#fff!important;text-decoration:none;font-weight:700;padding:11px;border-radius:12px;font-size:14px}
.rtb .rt-lq a{display:flex;gap:10px;align-items:center;padding:8px 0;border-top:1px solid var(--line);text-decoration:none;color:var(--ink);font-weight:600;font-size:13.5px;line-height:1.35}
.rtb .rt-lq a:first-of-type{border-top:0}.rtb .rt-th{flex:none;width:76px;height:56px;border-radius:10px;background:#dfe9e6 center/cover}
.rtb .rt-tv{background:var(--o2);border-color:#ffd6b8;text-align:center}.rtb .rt-tv .rt-ct{border:0;padding:0;color:var(--o)}.rtb .rt-tv p{font-size:13.5px;margin:0 0 12px}.rtb .rt-tv .rt-btn{background:var(--dk)}
.rtb .rt-share{display:flex;gap:8px}.rtb .rt-share a.rt-fb{background:#1877f2;color:#fff;border-color:#1877f2}.rtb .rt-share a.rt-tt{background:#111;color:#fff;border-color:#111}.rtb .rt-share a{flex:1;text-align:center;border:1px solid var(--line);border-radius:10px;padding:8px;font-size:13px;font-weight:600;text-decoration:none;color:var(--ink);background:#f8fafc}
.rtb .rt-src{margin-top:40px;padding-top:22px;border-top:1px solid var(--line)}.rtb .rt-src h2{font-size:22px}.rtb .rt-src ul{background:none;border:0;padding:0;font-size:13.5px}.rtb .rt-src h3{font-size:16px;margin:18px 0 6px}.rtb .rt-src a{color:#266862;text-decoration:underline;text-underline-offset:3px;font-weight:600}.rtb .rt-src a:hover{color:#31827b}
.rtb .rt-note{font-size:12.5px;font-style:italic;color:var(--mut)}
.rtb .rt-author{margin:36px 0 0;padding:22px 24px;border-radius:18px;background:#fffaf3;border:1.5px solid #f3c98b;display:flex;flex-direction:column;gap:14px}
.rtb .rt-ah{display:flex;align-items:center;gap:16px}.rtb .rt-an{flex:1;min-width:0}.rtb .rt-nm{display:flex;align-items:center;gap:12px;flex-wrap:wrap}
.rtb .rt-author img{flex:none;width:68px;height:68px;border-radius:50%;object-fit:cover;object-position:top;border:2px solid #fff;box-shadow:0 0 0 2px rgba(245,158,11,.25)}
.rtb .rt-tags span{display:inline-block;font-size:10.5px;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:#8a5a12;background:#fbe7c6;border-radius:6px;padding:3px 8px;margin:0 6px 6px 0}
.rtb .rt-author h4{font-family:Georgia,serif;margin:2px 0;font-size:22px;color:var(--ink)}
.rtb .rt-ho{border:1px solid #f3c98b;background:#fff;color:#8a5a12;padding:6px 12px;border-radius:999px;text-decoration:none;font-weight:700;font-size:12px}
.rtb .rt-art .rt-ho{text-decoration:none;color:#8a5a12;font-weight:700}.rtb .rt-ab p{margin:0 0 8px;font-size:14.5px}.rtb .rt-ab strong{color:#b45309}
/* mục lục: dấu + thay số; hộp đặt tour trong bài gọn 1 hàng (chị Hân 02/12) */.rtb .rt-toc a b{display:none}.rtb .rt-art .rt-toc a:before{content:"+";flex:none;color:var(--o);font-weight:800}.rtb .rt-art .productBox{gap:14px;padding:10px 14px;margin:18px 0;border-radius:14px;height:auto!important;justify-content:flex-start!important}.rtb .rt-art .productBox img{width:110px;height:74px;border-radius:10px}.rtb .rt-art .productBox_content{display:flex!important;flex-direction:row!important;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:6px 14px;height:auto!important}.rtb .rt-art .productBox_content_title{font-size:15px;margin:0;flex:1 1 180px;height:auto!important}.rtb .rt-art .productBox_content_info{gap:6px 10px}.rtb .rt-art .productBox_content_info_price{font-size:15px}.rtb .rt-art .productBox_content_info_day{font-size:11.5px;padding:2px 8px}.rtb .rt-art .productBox_content_info_button a{padding:7px 14px;font-size:12px}
@media(max-width:900px){.rtb .rt-grid{grid-template-columns:1fr}.rtb .rt-side{position:static}.rtb .rt-hero h1{font-size:30px}.rtb .rt-toc ol{columns:1}
.rtb .rt-hero:before{background:linear-gradient(180deg,rgba(5,20,17,.55),rgba(5,20,17,.92))}.rtb .rt-art table{display:block;overflow-x:auto}
.rtb .rt-art .productBox{flex-direction:column;align-items:stretch}.rtb .rt-art .productBox img{width:100%;height:170px}.rtb .rt-art .productBox_content_info_button{margin-left:0}.rtb .rt-wrap,.rtb .rt-in{padding-left:16px;padding-right:16px}.rtb .rt-art h2{font-size:23px}}
/* hộp tour trong bài kiểu mới (chị Hân 18/12/2026): nền #31827b, ảnh 92px, tên + thời lượng bên trái, giá vàng + nút cam bên phải; điện thoại: giá + nút xuống hàng dưới */
.rtb .rt-art .productBox{display:flex!important;flex-direction:row!important;align-items:center!important;gap:18px;padding:14px 24px 14px 16px;margin:20px 0;background:#31827b!important;border:1px solid rgba(255,255,255,.15);border-radius:16px;box-shadow:0 10px 25px rgba(49,130,123,.25)}.rtb .rt-art .productBox img{width:92px!important;height:92px!important;object-fit:cover;border-radius:12px;flex-shrink:0;box-shadow:0 4px 10px rgba(0,0,0,.15)}.rtb .rt-art .productBox_content{display:grid!important;grid-template-columns:1fr auto;align-items:center;gap:8px 20px;flex:1}.rtb .rt-art .productBox_content_info{display:contents!important}.rtb .rt-art .productBox_content_title{grid-column:1;grid-row:1;font-size:19px!important;font-weight:700;line-height:1.35;margin:0!important;color:#fff!important}.rtb .rt-art .productBox_content_info_day{grid-column:1;grid-row:2;justify-self:start;display:inline-flex!important;align-items:center;gap:5px;padding:4px 12px!important;background:rgba(255,255,255,.15)!important;border:1px solid rgba(255,255,255,.2);border-radius:20px;color:#f0fdfa!important;font-size:13px!important;font-weight:500}.rtb .rt-art .productBox_content_info_day:before{content:"";width:14px;height:14px;background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23f0fdfa' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='12' cy='12' r='10'/%3E%3Cpolyline points='12 6 12 12 16 14'/%3E%3C/svg%3E") center/contain no-repeat}.rtb .rt-art .productBox_content_info_price{grid-column:2;grid-row:1;justify-self:center;color:#fcd34d!important;font-size:20px!important;font-weight:800;white-space:nowrap}.rtb .rt-art .productBox_content_info_button{grid-column:2;grid-row:2;justify-self:center;margin:0!important;background:#f97316!important;border-radius:50px;box-shadow:0 4px 14px rgba(249,115,22,.45);transition:all .2s ease}.rtb .rt-art .productBox_content_info_button:hover{background:#ea580c!important;transform:translateY(-2px);box-shadow:0 6px 18px rgba(234,88,12,.55)}.rtb .rt-art .productBox_content_info_button a{display:inline-flex!important;align-items:center;gap:4px;padding:10px 26px!important;font-size:14px!important;font-weight:700;white-space:nowrap;color:#fff!important}.rtb .rt-art .productBox_content_info_button a:after{content:"\203A";font-size:20px;line-height:1}
@media(max-width:768px){.rtb .rt-art .productBox{display:grid!important;grid-template-columns:80px 1fr auto;align-items:center!important;gap:6px 0;padding:16px}.rtb .rt-art .productBox img{grid-column:1;grid-row:1/3;width:80px!important;height:80px!important}.rtb .rt-art .productBox_content{display:contents!important}.rtb .rt-art .productBox_content_title{grid-column:2/-1;grid-row:1;font-size:16px!important;padding-left:14px}.rtb .rt-art .productBox_content_info_day{grid-column:2/-1;grid-row:2;margin-left:14px}.rtb .rt-art .productBox_content_info_price,.rtb .rt-art .productBox_content_info_button{grid-row:3;margin-top:8px!important}.rtb .rt-art .productBox_content_info_price{grid-column:1/3;justify-self:start}.rtb .rt-art .productBox_content_info_button{grid-column:3;justify-self:end}.rtb .rt-art .productBox:after{content:"";grid-column:1/-1;grid-row:3;align-self:start;border-top:1px solid rgba(255,255,255,.15)}}
/* nút hộp tour nhỏ lại; hộp có giá → nút ghi «ĐẶT NGAY» (chị Hân 18/12/2026) */.rtb .rt-art .productBox_content_info_button a{padding:8px 18px!important;font-size:13px!important}.rtb .rt-art .productBox_content_info_button a:after{font-size:17px}.rtb .rt-art .productBox_content:has(.productBox_content_info_price:not(:empty)) .productBox_content_info_button a{font-size:0!important;gap:0}.rtb .rt-art .productBox_content:has(.productBox_content_info_price:not(:empty)) .productBox_content_info_button a:before{content:"Đặt ngay";font-size:13px;margin-right:4px}
/* ô nhập ACF: đầu bài gọn, sapo, thẻ nhanh, khối cột phải, hỏi đáp, chuỗi cẩm nang, #thẻ */
.rtb .rt-intro a{color:#ffc46b;text-decoration:underline}.rtb .rt-gon .rt-intro a{color:var(--o)}
.rtb .rt-sapo{font-style:italic;color:#ffc46b;font-size:17px;margin:0 0 10px}
.rtb .rt-gon{min-height:0;background:#fff;border-bottom:1px solid var(--line)}.rtb .rt-gon:before{display:none}.rtb .rt-gon .rt-in{color:var(--ink);padding-top:36px;padding-bottom:28px}
.rtb .rt-gon h1,.rtb .rt-gon .rt-crumb a,.rtb .rt-gon .rt-meta a{color:var(--ink)}.rtb .rt-gon .rt-intro{color:var(--txt)}.rtb .rt-gon .rt-sapo{color:#b45309}
.rtb .rt-gon .rt-meta{border-top-color:var(--line);color:var(--mut)}.rtb .rt-gon .rt-pill{background:#f4f7f6;border-color:var(--line)}.rtb .rt-gon .rt-rt{color:#b45309}
.rtb .rt-dd{display:block;width:100%;max-height:520px;object-fit:cover;border-radius:18px;margin-top:26px}
.rtb .rt-qk{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:10px;background:#fff;border:1px solid var(--line);border-radius:16px;padding:14px;margin:0 0 26px}
.rtb .rt-qi,.rtb .rt-it{display:flex;gap:10px;align-items:center}.rtb .rt-ic{flex:none;width:38px;height:38px;display:grid;place-items:center;background:var(--o2);border-radius:10px;font-size:18px}
.rtb .rt-qi small,.rtb .rt-it small{display:block;font-size:10.5px;text-transform:uppercase;color:var(--o);font-weight:700;letter-spacing:.04em}.rtb .rt-qi b,.rtb .rt-it b{display:block;font-size:13.5px;line-height:1.35;color:var(--ink)}
.rtb .rt-ts .rt-li{position:relative;padding:6px 0 6px 20px;font-size:13.5px;line-height:1.45}.rtb .rt-ts .rt-li:before{content:"✓";position:absolute;left:0;color:var(--o);font-weight:800}
.rtb .rt-hi .rt-it{padding:8px 0;border-top:1px dashed var(--line)}.rtb .rt-hi .rt-it:first-of-type{border-top:0}
.rtb .rt-tgn{display:flex;gap:12px;align-items:center}.rtb .rt-tgn img{flex:none;width:52px;height:52px;border-radius:50%;object-fit:cover;object-position:top}.rtb .rt-tgn b{display:block}.rtb .rt-tgn small{display:block;color:var(--mut);font-size:12px}.rtb .rt-tgn a{font-size:12.5px;color:var(--o);font-weight:700;text-decoration:none}
.rtb .rt-faq details{background:#fff;border:1px solid var(--line);border-radius:12px;margin:0 0 8px;padding:0 16px}.rtb .rt-faq summary{padding:12px 0;font-weight:700;cursor:pointer;color:var(--ink)}.rtb .rt-faq p{margin:0 0 14px}
.rtb .rt-chuoi{display:flex;flex-wrap:wrap;gap:14px;align-items:center;justify-content:space-between;background:var(--o2);border:1px solid #fcd9bd;border-radius:16px;padding:16px 20px;margin:28px 0 12px}
.rtb .rt-chuoi b{display:block;font-size:16px;color:var(--ink)}.rtb .rt-chuoi span{font-size:13.5px}.rtb .rt-art .rt-chuoi a{flex:none;background:var(--o);color:#fff;text-decoration:none;font-weight:700;font-size:13px;padding:9px 16px;border-radius:999px}
.rtb .rt-hash{display:flex;flex-wrap:wrap;gap:6px;align-items:center;margin:8px 0 0}.rtb .rt-hash span{font-size:11.5px;font-weight:800;text-transform:uppercase;color:var(--mut);margin-right:4px}
.rtb .rt-art .rt-hash a{background:#fff;border:1px solid var(--line);border-radius:999px;padding:3px 11px;font-size:13px;color:var(--g);text-decoration:none}
/* ảnh trong bài theo mẫu fittour: bỏ khung theme, bo góc, chú thích thẳng căn giữa (chị Hân 02/12) */
.rtb .rt-art .wp-caption,.rtb .rt-art figure{border:0!important;background:none!important;padding:0!important;margin:28px 0!important;width:auto!important;max-width:100%;box-shadow:none!important}.rtb .rt-art .wp-caption img,.rtb .rt-art figure img{display:block;width:100%;height:auto;border-radius:16px;margin:0 auto}
.rtb .rt-art .wp-caption-text,.rtb .rt-art figcaption{font-size:14px!important;font-style:normal!important;color:#475569!important;text-align:center;line-height:1.5;margin:12px 0 0!important;padding:0 8px!important}
/* giữ đúng định dạng soạn trong WordPress: in đậm, nghiêng, gạch chân, tiêu đề H3/H4 (theme đặt font-weight thường) */
.rtb .rt-art strong,.rtb .rt-art b{font-weight:700!important}.rtb .rt-art em,.rtb .rt-art i{font-style:italic}.rtb .rt-art u{text-decoration:underline}
.rtb .rt-art h3,.rtb .rt-art h4{font-weight:700}.rtb .rt-art h4{font-size:17px;color:var(--ink);margin:22px 0 10px}
</style>
	<?php
	get_footer();
	exit;
}, 99 );
