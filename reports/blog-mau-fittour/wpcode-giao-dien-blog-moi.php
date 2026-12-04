<?php
/**
 * Rooty · Giao diện trang blog mới (bố cục fittour.vn/blog) — ĐANG CHẠY (bật 02/12/2026, chị Hân duyệt).
 *
 * Chạy trên trang dùng template «news-template» (/cung-doc/ và bản dịch) VÀ trang chuyên mục gốc (/vui-choi-phu-quoc/…, từ 02/12/2026);
 * thêm ?giao_dien=cu để xem giao diện cũ. Giữ header, menu, chân trang của theme; chỉ thay phần thân trang.
 * /cung-doc/: truy vấn riêng 12 bài, tìm (?tu_khoa=), phân trang (?trang=). Trang chuyên mục: dùng truy vấn chính (12 bài/trang qua
 * pre_get_posts → khớp phân trang /page/N/, trang vượt quá do WordPress trả 404), tìm trong chuyên mục (?tu_khoa=, noindex ở #87611).
 * Nút chuyên mục trỏ thẳng URL chuyên mục gốc; H1 duy nhất, tiêu đề bài H2.
 *
 * WPCode: PHP Snippet · Run Everywhere.
 */
// Trang chuyên mục gốc: 12 bài/trang cho truy vấn chính = số thẻ trên giao diện; ?tu_khoa= tìm trong chuyên mục
add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() || ! $q->is_main_query() || ! ( $q->is_category() || $q->is_author() ) || ( isset( $_GET['giao_dien'] ) && 'cu' === $_GET['giao_dien'] ) ) {
		return;
	}
	$q->set( 'posts_per_page', 12 );
	if ( ! empty( $_GET['tu_khoa'] ) ) {
		$q->set( 's', sanitize_text_field( wp_unslash( $_GET['tu_khoa'] ) ) );
	}
} );

add_action( 'template_redirect', function () {
	$la_cm = is_category() || is_author(); // trang tác giả (/author/…/) dùng chung giao diện từ 04/12/2026 — template cũ của theme bị vỡ
	if ( ( isset( $_GET['giao_dien'] ) && 'cu' === $_GET['giao_dien'] ) || ! ( $la_cm || is_page_template( 'page-template/news-template.php' ) ) ) {
		return;
	}
	$lang = defined( 'ICL_LANGUAGE_CODE' ) ? ICL_LANGUAGE_CODE : 'vi';
	$vi   = ( 'vi' === $lang );
	$T    = $vi ? array( 'home' => 'Trang chủ', 'h1' => 'Cẩm nang du lịch Phú Quốc', 'sub' => 'Kinh nghiệm thực tế, điểm đến, ăn uống và mẹo đi tour Phú Quốc do hướng dẫn viên Rooty Trip chia sẻ.',
		'tim' => 'Tìm bài viết, điểm đến, cẩm nang...', 'nut' => 'Tìm', 'tatca' => 'Tất cả', 'trong' => 'Chưa có bài phù hợp. Thử từ khoá khác hoặc chọn «Tất cả».', 'kq' => 'Kết quả cho', 'them' => 'Xem thêm bài' )
		: array( 'home' => 'Home', 'h1' => 'Phu Quoc travel guide', 'sub' => 'First-hand tips on places, food and tours in Phu Quoc from Rooty Trip guides.',
		'tim' => 'Search articles, places, guides...', 'nut' => 'Search', 'tatca' => 'All', 'trong' => 'No matching articles. Try another keyword or choose «All».', 'kq' => 'Results for', 'them' => 'More articles' );
	// nhãn tiếng Hàn / Trung / Nhật / Nga
	$TL = array(
		'ko'      => array( 'home' => '홈', 'h1' => '푸꾸옥 여행 가이드', 'sub' => '푸꾸옥 명소, 맛집, 투어 팁을 Rooty Trip 현지 가이드가 직접 전해 드립니다.',
			'tim' => '글, 여행지, 가이드 검색...', 'nut' => '검색', 'tatca' => '전체', 'trong' => '맞는 글이 없습니다. 다른 검색어를 입력하거나 «전체»를 선택해 주세요.', 'kq' => '검색 결과', 'them' => '글 더 보기' ),
		'zh-hans' => array( 'home' => '首页', 'h1' => '富国岛旅游攻略', 'sub' => '富国岛景点、美食与行程贴士，由 Rooty Trip 当地导游亲身分享。',
			'tim' => '搜索文章、目的地、攻略...', 'nut' => '搜索', 'tatca' => '全部', 'trong' => '没有找到相关文章。请换个关键词或选择「全部」。', 'kq' => '搜索结果', 'them' => '查看更多' ),
		'ja'      => array( 'home' => 'ホーム', 'h1' => 'フーコック旅行ガイド', 'sub' => 'フーコックの見どころ、グルメ、ツアーのヒントを Rooty Trip の現地ガイドがお届けします。',
			'tim' => '記事・観光地・ガイドを検索...', 'nut' => '検索', 'tatca' => 'すべて', 'trong' => '該当する記事がありません。別のキーワードを試すか「すべて」を選んでください。', 'kq' => '検索結果', 'them' => 'もっと見る' ),
		'ru'      => array( 'home' => 'Главная', 'h1' => 'Путеводитель по Фукуоку', 'sub' => 'Места, еда и советы по турам на Фукуоке от местных гидов Rooty Trip.',
			'tim' => 'Поиск статей, мест, советов...', 'nut' => 'Найти', 'tatca' => 'Все', 'trong' => 'Ничего не найдено. Попробуйте другой запрос или выберите «Все».', 'kq' => 'Результаты по запросу', 'them' => 'Показать ещё' ),
	);
	if ( isset( $TL[ $lang ] ) ) {
		$T = array_merge( $T, $TL[ $lang ] );
	}

	$tu    = isset( $_GET['tu_khoa'] ) ? sanitize_text_field( wp_unslash( $_GET['tu_khoa'] ) ) : '';
	$cm    = ( ! $la_cm && isset( $_GET['cm'] ) ) ? sanitize_title( wp_unslash( $_GET['cm'] ) ) : '';
	$trang = $la_cm ? max( 1, (int) get_query_var( 'paged' ) ) : ( isset( $_GET['trang'] ) ? max( 1, (int) $_GET['trang'] ) : 1 );
	$blog  = get_permalink( (int) apply_filters( 'wpml_object_id', 12568, 'page', true ) );
	$cur   = $la_cm ? get_queried_object() : null;
	$goc   = $la_cm ? ( is_author() ? get_author_posts_url( $cur->ID ) : get_category_link( $cur ) ) : get_permalink();
	if ( $la_cm ) {
		$T['h1']  = is_author() ? $cur->display_name : $cur->name;
		$T['sub'] = trim( wp_strip_all_tags( is_author() ? get_the_author_meta( 'description', $cur->ID ) : category_description( $cur ) ) ) ?: $T['sub'];
	}
	$url   = function ( $them ) use ( $goc, $tu, $cm ) {
		return add_query_arg( array_filter( array_merge( array( 'tu_khoa' => $tu, 'cm' => $cm ), $them ), 'strlen' ), $goc );
	};

	$cats = get_categories( array( 'parent' => 0, 'hide_empty' => true ) );
	usort( $cats, function ( $a, $b ) {
		return $b->count - $a->count;
	} );
	$q = $la_cm ? $GLOBALS['wp_query'] : new WP_Query( array(
		'post_type'        => 'post',
		'post_status'      => 'publish',
		'posts_per_page'   => 12,
		'paged'            => $trang,
		's'                => $tu,
		'category_name'    => $cm,
		'suppress_filters' => false,
	) );

	if ( ! $la_cm && $trang > 1 && $trang > $q->max_num_pages ) { // /cung-doc/?trang= vượt số trang thật: 404 + noindex (trang chuyên mục: WordPress tự 404)
		status_header( 404 );
		add_filter( 'rank_math/frontend/robots', function ( $r ) {
			$r['index'] = 'noindex';
			return $r;
		} );
	}
	get_header();
	?>
<div class="rtl">
<section class="rtl-hero"><div class="rtl-in">
<div class="rtl-crumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( $T['home'] ); ?></a> › <?php echo esc_html( $T['h1'] ); ?></div><?php // trùng BreadcrumbList Rank Math: Trang chủ › trang hiện tại ?>
<h1><?php echo esc_html( $T['h1'] ); ?></h1>
<p class="rtl-sub"><?php echo esc_html( $T['sub'] ); ?></p>
<form class="rtl-tim" method="get" action="<?php echo esc_url( $goc ); ?>"><?php if ( $cm ) : ?><input type="hidden" name="cm" value="<?php echo esc_attr( $cm ); ?>"><?php endif; ?>
<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
<input type="search" name="tu_khoa" value="<?php echo esc_attr( $tu ); ?>" placeholder="<?php echo esc_attr( $T['tim'] ); ?>"><button type="submit"><?php echo esc_html( $T['nut'] ); ?></button></form>
<nav class="rtl-cm"><a class="<?php echo ( $cm || $la_cm ) ? '' : 'on'; ?>" href="<?php echo esc_url( $blog ); ?>"><?php echo esc_html( $T['tatca'] ); ?></a>
<?php foreach ( $cats as $c ) : ?><a class="<?php echo ( $cm === $c->slug || ( $la_cm && isset( $cur->term_id ) && (int) $cur->term_id === (int) $c->term_id ) ) ? 'on' : ''; ?>" href="<?php echo esc_url( get_category_link( $c ) ); ?>"><?php echo esc_html( $c->name ); ?> <span><?php echo (int) $c->count; ?></span></a><?php endforeach; ?></nav>
</div></section>
<div class="rtl-wrap">
<?php if ( $tu ) : ?><p class="rtl-kq"><?php echo esc_html( $T['kq'] ); ?> «<?php echo esc_html( $tu ); ?>»: <?php echo (int) $q->found_posts; ?></p><?php endif; ?>
<?php if ( $q->have_posts() ) : ?><div class="rtl-grid">
<?php while ( $q->have_posts() ) : $q->the_post(); $th = get_the_post_thumbnail_url( null, 'medium_large' ); $link = get_permalink(); ?>
<a class="rtl-card" href="<?php echo esc_url( $link ); ?>"><span class="rtl-img"<?php echo $th ? ' style="background-image:url(' . esc_url( $th ) . ')"' : ''; ?>></span>
<h2><?php the_title(); ?></h2><p><?php echo esc_html( wp_trim_words( wp_strip_all_tags( has_excerpt() ? get_the_excerpt() : get_the_content() ), 30, '…' ) ); ?></p></a>
<?php endwhile; wp_reset_postdata(); ?></div>
<?php if ( $trang < $q->max_num_pages ) : ?><a class="rtl-more" rel="next" href="<?php echo esc_url( $la_cm ? get_pagenum_link( $trang + 1 ) : $url( array( 'trang' => $trang + 1 ) ) ); ?>"><?php echo esc_html( $T['them'] ); ?></a><?php endif; ?>
<?php else : ?><p class="rtl-trong"><?php echo esc_html( $T['trong'] ); ?></p><?php endif; ?>
</div></div>
<style>
header.header{z-index:9999}
.rtl{--dk:#1e6b5d;--o:#e65c00;--ink:#0f172a;--txt:#475569;--mut:#64748b;--line:#e2e8f0;font-family:Inter,system-ui,sans-serif;background:#f8fafc;color:var(--ink)}
.rtl *{box-sizing:border-box}.rtl a{text-decoration:none}
.rtl-hero{text-align:center;padding:48px 16px 0}.rtl-in{max-width:1180px;margin:0 auto}
.rtl-crumb{font-size:13px;color:var(--mut);margin-bottom:14px}.rtl-crumb a{color:var(--mut)}
.rtl h1{font-size:44px;line-height:1.15;font-weight:800;margin:0 0 14px;color:var(--dk)}
.rtl-sub{max-width:680px;margin:0 auto 28px;font-size:17px;line-height:1.6;color:var(--txt)}
.rtl-tim{display:flex;align-items:center;gap:10px;max-width:560px;margin:0 auto 26px;background:#fff;border:1px solid #cbd5e1;border-radius:999px;padding:6px 6px 6px 18px;color:var(--mut);box-shadow:0 1px 2px rgba(15,23,42,.05)}
.rtl-tim input{flex:1;min-width:0;border:0!important;outline:0;background:none!important;font:inherit;font-size:15px;color:var(--ink);padding:8px 0!important;box-shadow:none!important}
.rtl-tim button{flex:none;border:0;background:var(--dk);color:#fff;font:inherit;font-weight:700;font-size:14px;padding:10px 18px;border-radius:999px;cursor:pointer}
.rtl-cm{display:flex;gap:10px;overflow-x:auto;padding:4px 2px 18px;border-bottom:1px solid var(--line);scrollbar-width:none;justify-content:flex-start}.rtl-cm::-webkit-scrollbar{display:none}
.rtl-cm a{flex:none;display:flex;align-items:center;gap:8px;background:#fff;border:1px solid var(--line);border-radius:999px;padding:9px 16px;font-size:14.5px;font-weight:500;color:#334155;white-space:nowrap}
.rtl-cm a span{font-size:11.5px;font-weight:700;background:#f1f5f9;color:var(--mut);border-radius:999px;padding:2px 7px}
.rtl-cm a.on{background:var(--dk);border-color:var(--dk);color:#fff;font-weight:700}.rtl-cm a.on span{background:rgba(255,255,255,.18);color:#fff}
.rtl-wrap{max-width:1180px;margin:0 auto;padding:36px 16px 70px}
.rtl-kq{color:var(--mut);margin:0 0 20px}
.rtl-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:40px 32px}
.rtl-card{display:block;color:var(--ink)}
.rtl-img{display:block;aspect-ratio:16/9;border-radius:16px;background:#dfe7e4 center/cover no-repeat;margin-bottom:18px;transition:transform .25s}
.rtl-card:hover .rtl-img{transform:translateY(-3px)}
.rtl-card h2{font-size:20px;line-height:1.3;font-weight:800;margin:0 0 10px;color:var(--dk)}.rtl-card:hover h2{color:var(--o)}
.rtl-card p{font-size:15px;line-height:1.6;color:var(--txt);margin:0;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden}
.rtl-more{display:block;width:max-content;margin:44px auto 0;border:1px solid var(--line);background:#fff;border-radius:999px;padding:10px 22px;color:#334155;font-weight:600;font-size:14px}.rtl-more.dang{opacity:.6;pointer-events:none}
.rtl-trong{text-align:center;color:var(--mut);padding:40px 0}
@media(max-width:1000px){.rtl-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:32px 22px}}
@media(max-width:640px){.rtl h1{font-size:30px}.rtl-sub{font-size:15.5px}.rtl-grid{grid-template-columns:1fr}.rtl-hero{padding-top:32px}.rtl-tim button{padding:9px 14px}}
</style>
<script>/* hiện 12 bài, không tự tải khi cuộn (chị Hân 02/12); bấm «Xem thêm bài» để tải tiếp, link vẫn là trang kế để Google đọc được */
(function(){var g=document.querySelector('.rtl-grid'),m=document.querySelector('.rtl-more');if(!g||!m||!('IntersectionObserver' in window))return;var busy=false,o,tu=0;
function gan(){return m.isConnected&&m.getBoundingClientRect().top<innerHeight+600;}
function load(){if(busy||!m.isConnected)return;busy=true;m.classList.add('dang');fetch(m.href).then(function(r){return r.text();}).then(function(h){var d=new DOMParser().parseFromString(h,'text/html');d.querySelectorAll('.rtl-grid .rtl-card').forEach(function(c){g.appendChild(c);});var n=d.querySelector('.rtl-more');busy=false;m.classList.remove('dang');if(n){m.href=n.getAttribute('href');if(gan()&&tu<0){tu++;load();}}else{o.disconnect();m.remove();}}).catch(function(){busy=false;m.classList.remove('dang');});}
o=new IntersectionObserver(function(e){if(e[0].isIntersecting&&tu<0){tu++;load();}},{rootMargin:'600px'});o.observe(m);m.addEventListener('click',function(ev){ev.preventDefault();load();});})();
</script>
	<?php
	get_footer();
	exit;
}, 99 );
