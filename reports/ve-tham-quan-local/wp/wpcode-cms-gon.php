<?php
/**
 * Rooty · CMS gọn cho «Vé tham quan» và «Cùng đọc» (chỉ đổi màn hình quản trị, không đổi trang ngoài web).
 *
 * - Trang sửa sản phẩm thuộc danh mục «Vé tham quan»: khung «Rooty · Trang vé tham quan» (snippet #87722) gọn theo 4 tab,
 *   thẻ gói vé đóng/mở có ảnh + giá NL/TE (đọc từ «Loại gói dịch vụ») + giá cao tuổi. Áp dụng cho mọi người.
 * - Soạn bài «Cùng đọc» (bài viết): bố cục 2 cột 70/30, thanh bên dính, khung soạn rộng tối đa 780 px, dòng 1,7,
 *   tiêu đề H2/H3/H4, nút «+ Vé / Tour» chèn hộp đặt vé (productBox) vào bài. Danh sách bài gọn cột.
 *   CHẾ ĐỘ THỬ: chỉ tài khoản trong ROOTY_CMS_NGUOI (chị Hân, ID 7).
 * CSS: reports/ve-tham-quan-local/wp/admin-cms-clean.css · dựng bằng wp/build.py, KHÔNG sửa tay file này.
 * WPCode: PHP Snippet · Admin Only.
 */
const ROOTY_CMS_NGUOI = array( 7 );

function rooty_cms_bai_moi() {
	return in_array( get_current_user_id(), ROOTY_CMS_NGUOI, true );
}

function rooty_cms_la_ve( $post ) {
	return $post && 'product' === $post->post_type && has_term( 've-tham-quan', 'product_cat', $post );
}

/** Màn hình hiện tại thuộc loại nào: 've' | 'bai' | 'ds' | '' */
function rooty_cms_man_hinh() {
	$s = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $s ) {
		return '';
	}
	global $post;
	if ( 'post' === $s->base && rooty_cms_la_ve( $post ) ) {
		return 've';
	}
	if ( 'post' === $s->post_type && rooty_cms_bai_moi() ) {
		if ( 'post' === $s->base ) {
			return 'bai';
		}
		if ( 'edit' === $s->base ) {
			return 'ds';
		}
	}
	return '';
}

add_filter( 'admin_body_class', function ( $c ) {
	$m = rooty_cms_man_hinh();
	return $m ? $c . ' rt-cms rt-cms-' . $m : $c;
} );

add_action( 'admin_enqueue_scripts', function () {
	$m = rooty_cms_man_hinh();
	if ( ! $m ) {
		return;
	}
	wp_register_style( 'rooty-cms', false, array(), '1' );
	wp_enqueue_style( 'rooty-cms' );
	wp_add_inline_style( 'rooty-cms', <<<'RTCMS'
/* Rooty · CMS gọn — chỉ nạp ở: trang sửa sản phẩm «Vé tham quan» (body.rt-cms-ve),
   trang soạn bài «Cùng đọc» và danh sách bài (body.rt-cms-bai / .rt-cms-ds, chỉ tài khoản đang thử).
   Mọi quy tắc bắt đầu bằng body.rt-cms… nên không đụng màn hình / plugin khác. */

body.rt-cms {
  --rc-dk: #1B4D3E;
  --rc-dk-2: #153b30;
  --rc-soft: #eaf3ef;
  --rc-o: #F59E0B;
  --rc-o-soft: #fff6e5;
  --rc-ink: #18211e;
  --rc-mut: #5f6d68;
  --rc-line: #e3e9e6;
  --rc-bg: #f6f8f7;
  --rc-r: 12px;
}

/* ================= Trang sửa vé tham quan ================= */

body.rt-cms-ve #acf-group_rtvtq_sanpham {
  border: 1px solid var(--rc-line);
  border-radius: var(--rc-r);
  box-shadow: 0 2px 10px rgba(24, 33, 30, .05);
  overflow: hidden;
  margin-top: 16px;
}

body.rt-cms-ve #acf-group_rtvtq_sanpham > .postbox-header {
  background: var(--rc-dk);
  border-bottom: 0;
}

body.rt-cms-ve #acf-group_rtvtq_sanpham > .postbox-header h2 { color: #fff; font-size: 14px; }

body.rt-cms-ve #acf-group_rtvtq_sanpham > .postbox-header .handle-actions button { color: #fff; }

body.rt-cms-ve #acf-group_rtvtq_sanpham .inside { padding: 0; margin: 0; background: #fff; }

/* 4 tab ngang dạng thanh nút */
body.rt-cms-ve #acf-group_rtvtq_sanpham .acf-tab-wrap {
  background: var(--rc-bg);
  border-bottom: 1px solid var(--rc-line);
  padding: 10px 14px 0;
  position: sticky;
  top: 32px;
  z-index: 5;
}

body.rt-cms-ve #acf-group_rtvtq_sanpham .acf-tab-group { border: 0; padding: 0; display: flex; gap: 4px; flex-wrap: wrap; }

body.rt-cms-ve #acf-group_rtvtq_sanpham .acf-tab-group li a {
  border: 1px solid transparent;
  border-bottom: 0;
  border-radius: 10px 10px 0 0;
  background: transparent;
  color: var(--rc-mut);
  font-size: 13.5px;
  font-weight: 600;
  padding: 10px 16px;
}

body.rt-cms-ve #acf-group_rtvtq_sanpham .acf-tab-group li a:hover { color: var(--rc-dk); background: #fff; }

body.rt-cms-ve #acf-group_rtvtq_sanpham .acf-tab-group li.active a {
  background: #fff;
  color: var(--rc-dk);
  border-color: var(--rc-line);
  box-shadow: inset 0 3px 0 var(--rc-o);
}

body.rt-cms-ve #acf-group_rtvtq_sanpham .acf-fields > .acf-field { padding: 14px 18px; border-top-color: #f0f3f2; }

body.rt-cms-ve #acf-group_rtvtq_sanpham .acf-label label { font-weight: 600; color: var(--rc-ink); font-size: 13px; }

body.rt-cms-ve #acf-group_rtvtq_sanpham .acf-label .description { color: var(--rc-mut); font-size: 12px; }

body.rt-cms-ve #acf-group_rtvtq_sanpham input[type=text],
body.rt-cms-ve #acf-group_rtvtq_sanpham input[type=number],
body.rt-cms-ve #acf-group_rtvtq_sanpham textarea {
  border: 1px solid #d5ddd9;
  border-radius: 8px;
  padding: 6px 10px;
  box-shadow: none;
}

body.rt-cms-ve #acf-group_rtvtq_sanpham input:focus,
body.rt-cms-ve #acf-group_rtvtq_sanpham textarea:focus {
  border-color: var(--rc-dk);
  box-shadow: 0 0 0 2px rgba(27, 77, 62, .15);
}

/* Ô ghi chú (message) */
body.rt-cms-ve #acf-group_rtvtq_sanpham .acf-field-message .acf-input {
  background: var(--rc-o-soft);
  border: 1px solid #fde3b0;
  border-radius: 10px;
  padding: 10px 14px;
  color: #6b4a00;
}

/* Khối thẻ danh mục (accordion) */
body.rt-cms-ve #acf-group_rtvtq_sanpham .acf-field-accordion > .acf-label.acf-accordion-title {
  background: var(--rc-bg);
  border-radius: 10px;
  padding: 10px 14px;
}

/* Thẻ gói vé dạng accordion */
body.rt-cms-ve [data-key="field_rtvtq_goi"] .acf-repeater > table,
body.rt-cms-ve [data-key="field_rtvtq_goi"] .acf-repeater .acf-table { border: 0; background: transparent; }

body.rt-cms-ve [data-key="field_rtvtq_goi"] .acf-repeater,
body.rt-cms-ve [data-key="field_rtvtq_goi"] .acf-repeater .acf-table,
body.rt-cms-ve [data-key="field_rtvtq_goi"] .acf-repeater tbody { display: block; width: 100%; max-width: 100%; box-sizing: border-box; }

body.rt-cms-ve [data-key="field_rtvtq_goi"] .acf-row {
  display: flex;
  width: 100%;
  max-width: 100%;
  box-sizing: border-box;
  background: #fff;
  border: 1px solid var(--rc-line);
  border-radius: var(--rc-r);
  margin-bottom: 10px;
  overflow: visible;
}

body.rt-cms-ve [data-key="field_rtvtq_goi"] .acf-row > td { border: 0; }

body.rt-cms-ve [data-key="field_rtvtq_goi"] .acf-row > td.acf-row-handle { flex: 0 0 28px; }

/* Lưới 12 cột co giãn trong mỗi gói: hàng 1 định danh · hàng 2 ba ô giá · hàng 3 ảnh + mô tả · hàng 4 ô soạn thảo */
body.rt-cms-ve [data-key="field_rtvtq_goi"] .acf-row > td.acf-fields {
  flex: 1 1 auto;
  min-width: 0;
  display: grid !important;
  grid-template-columns: repeat(12, minmax(0, 1fr));
  column-gap: 14px;
  box-sizing: border-box;
}

body.rt-cms-ve [data-key="field_rtvtq_goi"] .acf-row > td.acf-fields > .acf-field {
  grid-column: span 12;
  width: auto !important;
  float: none !important;
  min-width: 0;
  border-left: 0 !important;
  box-sizing: border-box;
}

body.rt-cms-ve [data-key="field_rtvtq_goi"] .acf-row > td.acf-fields > .acf-field.acf-hidden,
body.rt-cms-ve [data-key="field_rtvtq_goi"] .acf-row.-collapsed > td.acf-fields > .acf-field:not(.-collapsed-target) { display: none; }

body.rt-cms-ve [data-key="field_rtvtq_g_ten"] { grid-column: span 5 !important; }
body.rt-cms-ve [data-key="field_rtvtq_g_td"] { grid-column: span 4 !important; }
body.rt-cms-ve [data-key="field_rtvtq_g_nhan"] { grid-column: span 3 !important; }
body.rt-cms-ve [data-key="field_rtvtq_g_nl"],
body.rt-cms-ve [data-key="field_rtvtq_g_te"],
body.rt-cms-ve [data-key="field_rtvtq_g_ct"] { grid-column: span 4 !important; background: var(--rc-bg); }
body.rt-cms-ve [data-key="field_rtvtq_g_anh"] { grid-column: span 3 !important; }
body.rt-cms-ve [data-key="field_rtvtq_g_mota"] { grid-column: span 9 !important; }
body.rt-cms-ve .acf-row.-collapsed [data-key="field_rtvtq_g_td"] { grid-column: span 12 !important; }

body.rt-cms-ve [data-key="field_rtvtq_g_mota"] textarea { min-height: 96px; resize: vertical; line-height: 1.5; }
body.rt-cms-ve [data-key="field_rtvtq_g_thu"],
body.rt-cms-ve [data-key="field_rtvtq_g_lich"] { background: #FFFBEB; border-top: 1px dashed var(--rc-o) !important; }
body.rt-cms-ve [data-key="field_rtvtq_g_lich"] .acf-input input { min-width: 0; }

@media (max-width: 1280px) {
  body.rt-cms-ve [data-key="field_rtvtq_g_ten"] { grid-column: span 12 !important; }
  body.rt-cms-ve [data-key="field_rtvtq_g_td"],
  body.rt-cms-ve [data-key="field_rtvtq_g_nhan"] { grid-column: span 6 !important; }
  body.rt-cms-ve [data-key="field_rtvtq_g_anh"] { grid-column: span 4 !important; }
  body.rt-cms-ve [data-key="field_rtvtq_g_mota"] { grid-column: span 8 !important; }
}

@media (max-width: 900px) {
  body.rt-cms-ve [data-key="field_rtvtq_goi"] .acf-row > td.acf-fields > .acf-field { grid-column: span 12 !important; }
}

body.rt-cms-ve [data-key="field_rtvtq_goi"] .acf-row > .acf-row-handle.order {
  background: var(--rc-soft);
  color: var(--rc-dk);
  width: 28px;
}

body.rt-cms-ve [data-key="field_rtvtq_goi"] .acf-row.-collapsed { background: var(--rc-bg); }

body.rt-cms-ve [data-key="field_rtvtq_goi"] .acf-row.-collapsed .acf-field.-collapsed-target { padding: 10px 14px; }

body.rt-cms-ve .rtvtq-goi-head {
  display: flex;
  align-items: center;
  gap: 10px;
  flex-wrap: wrap;
  margin-bottom: 6px;
  cursor: pointer;
}

body.rt-cms-ve .rtvtq-goi-head img { width: 54px; height: 40px; object-fit: cover; border-radius: 6px; background: var(--rc-soft); }

body.rt-cms-ve .rtvtq-gia {
  display: inline-flex;
  gap: 4px;
  align-items: center;
  font-size: 12px;
  font-weight: 600;
  padding: 2px 8px;
  border-radius: 999px;
  background: var(--rc-soft);
  color: var(--rc-dk);
}

body.rt-cms-ve .rtvtq-gia.ct { background: var(--rc-o-soft); color: #8a5a00; }

body.rt-cms-ve .rtvtq-gia.lech { background: #fde8e8; color: #a32020; }

body.rt-cms-ve .rtvtq-mo { margin-left: auto; color: var(--rc-dk); font-weight: 700; font-size: 12px; }

/* Khung cũ của theme: thu gọn, ghi chú, ô giá khoá */
body.rt-cms .postbox.rt-cu > .postbox-header { background: #f3f4f4; }

body.rt-cms .rt-cu-nhan {
  display: inline-block; margin-left: 8px; padding: 1px 8px; border-radius: 999px;
  background: #eceff0; color: #5f6d68; font-size: 11px; font-weight: 600;
}

body.rt-cms .rt-cu-ghi {
  margin: 10px 12px; padding: 8px 12px; border-left: 4px solid var(--rc-o);
  background: var(--rc-o-soft); color: #6b4a00; border-radius: 6px;
}

body.rt-cms-ve input.rt-khoa { background: #f1f3f2 !important; color: #5f6d68; cursor: not-allowed; }

/* Ô soạn thảo trong vé */
body.rt-cms-ve #acf-group_rtvtq_sanpham .acf-field-wysiwyg .wp-editor-container { border-color: #d5ddd9; border-radius: 8px; overflow: hidden; }

body.rt-cms-ve #acf-group_rtvtq_sanpham .acf-field-wysiwyg .acf-editor-wrap.delay .wp-editor-area { min-height: 90px; }

/* Kiểm tra nhanh SEO */
body.rt-cms-ve .rtvtq-check { list-style: none; margin: 0 0 10px; padding: 0; display: grid; gap: 6px; }

body.rt-cms-ve .rtvtq-check li { background: #fff; border: 1px solid var(--rc-line); border-radius: 8px; padding: 7px 10px; color: var(--rc-ink); }

body.rt-cms-ve .rtvtq-check li b {
  display: inline-grid; place-items: center; width: 18px; height: 18px; border-radius: 50%;
  font-size: 11px; color: #fff; background: #1f9d55; margin-right: 4px;
}

body.rt-cms-ve .rtvtq-check li.warn b { background: var(--rc-o); }

/* Nút WordPress trong khung vé */
body.rt-cms-ve #acf-group_rtvtq_sanpham .acf-button.button-primary,
body.rt-cms-ve #acf-group_rtvtq_sanpham .acf-repeater-add-row {
  background: var(--rc-dk);
  border-color: var(--rc-dk);
  color: #fff;
  border-radius: 8px;
}

/* ================= Soạn bài «Cùng đọc» ================= */

body.rt-cms-bai #poststuff #post-body.columns-2 {
  margin-right: 0;
  display: grid;
  grid-template-columns: minmax(0, 7fr) minmax(280px, 3fr);
  grid-template-areas: "content side" "normal side";
  column-gap: 24px;
  align-items: start;
}

body.rt-cms-bai #post-body.columns-2 #post-body-content { grid-area: content; float: none; width: auto; margin: 0; }

body.rt-cms-bai #post-body.columns-2 #postbox-container-2 { grid-area: normal; float: none; width: auto; }

body.rt-cms-bai #post-body.columns-2 #postbox-container-1 {
  grid-area: side;
  float: none;
  width: auto;
  margin: 0;
  position: sticky;
  top: 46px;
  max-height: calc(100vh - 60px);
  overflow-y: auto;
  scrollbar-width: thin;
}

body.rt-cms-bai #titlediv #title {
  font-size: 26px;
  font-weight: 700;
  border: 0;
  border-bottom: 2px solid var(--rc-line);
  border-radius: 0;
  padding: 10px 2px;
  background: transparent;
  box-shadow: none;
}

body.rt-cms-bai #titlediv #title:focus { border-bottom-color: var(--rc-dk); }

body.rt-cms-bai #postdivrich { border-radius: var(--rc-r); }

body.rt-cms-bai #wp-content-editor-container { border: 1px solid var(--rc-line); border-radius: 0 0 var(--rc-r) var(--rc-r); overflow: hidden; }

body.rt-cms-bai .mce-toolbar-grp { background: var(--rc-bg); border-bottom: 1px solid var(--rc-line); }

body.rt-cms-bai .mce-btn[aria-label^="Chèn thẻ Vé"],
body.rt-cms-bai .quicktags-toolbar .ed_button.rt-qt-ve {
  background: var(--rc-o);
  color: #fff;
  border-radius: 6px;
  font-weight: 700;
}

body.rt-cms-bai .mce-btn[aria-label^="Chèn thẻ Vé"] button,
body.rt-cms-bai .mce-btn[aria-label^="Chèn thẻ Vé"] .mce-txt { color: #fff; font-weight: 700; }

body.rt-cms-bai .postbox {
  border: 1px solid var(--rc-line);
  border-radius: var(--rc-r);
  box-shadow: none;
  overflow: hidden;
  margin-bottom: 14px;
}

body.rt-cms-bai .postbox .postbox-header { border-bottom-color: var(--rc-line); background: var(--rc-bg); }

body.rt-cms-bai .postbox .postbox-header h2 { font-size: 13px; color: var(--rc-ink); }

body.rt-cms-bai .postbox.rt-phu { opacity: .8; }

body.rt-cms-bai #publish {
  background: var(--rc-dk);
  border-color: var(--rc-dk);
  border-radius: 8px;
}

@media (max-width: 1100px) {
  body.rt-cms-bai #poststuff #post-body.columns-2 { grid-template-columns: minmax(0, 1fr); grid-template-areas: "content" "side" "normal"; }
  body.rt-cms-bai #post-body.columns-2 #postbox-container-1 { position: static; max-height: none; }
}

/* Meta box «Bố cục bài viết (giao diện mới)» */
body.rt-cms-bai #acf-group_rooty_bocuc { border-color: var(--rc-dk); }

body.rt-cms-bai #acf-group_rooty_bocuc > .postbox-header { background: var(--rc-dk); }

body.rt-cms-bai #acf-group_rooty_bocuc > .postbox-header h2,
body.rt-cms-bai #acf-group_rooty_bocuc > .postbox-header .handle-actions button { color: #fff; }

body.rt-cms-bai #acf-group_rooty_bocuc .acf-fields > .acf-field { padding: 20px; }

body.rt-cms-bai #acf-group_rooty_bocuc .acf-tab-wrap { background: var(--rc-bg); padding: 10px 14px 0; }

body.rt-cms-bai #acf-group_rooty_bocuc .acf-tab-group { border: 0; padding: 0; display: flex; gap: 6px; flex-wrap: wrap; }

body.rt-cms-bai #acf-group_rooty_bocuc .acf-tab-group li a {
  border-radius: 999px; border: 1px solid var(--rc-line); background: #fff; color: var(--rc-mut);
  font-weight: 600; padding: 6px 14px; margin-bottom: 10px;
}

body.rt-cms-bai #acf-group_rooty_bocuc .acf-tab-group li.active a { background: var(--rc-dk); border-color: var(--rc-dk); color: #fff; }

body.rt-cms-bai #acf-group_rooty_bocuc .acf-label label {
  display: inline-block; font-size: 12px; font-weight: 700; color: var(--rc-dk);
  background: var(--rc-soft); padding: 3px 10px; border-radius: 6px;
}

/* Radio → thẻ chọn bo góc */
body.rt-cms-bai #acf-group_rooty_bocuc .acf-radio-list { display: flex; flex-wrap: wrap; gap: 10px; }

body.rt-cms-bai #acf-group_rooty_bocuc .acf-radio-list li { margin: 0; }

body.rt-cms-bai #acf-group_rooty_bocuc .acf-radio-list label {
  position: relative;
  display: inline-flex;
  align-items: center;
  padding: 8px 16px;
  border: 1px solid #d5ddd9;
  border-radius: 999px;
  background: #fff;
  color: var(--rc-ink);
  cursor: pointer;
  transition: background .15s, border-color .15s;
}

body.rt-cms-bai #acf-group_rooty_bocuc .acf-radio-list label:hover { border-color: var(--rc-dk); }

body.rt-cms-bai #acf-group_rooty_bocuc .acf-radio-list input[type=radio] {
  position: absolute; opacity: 0; width: 1px; height: 1px; margin: 0;
}

body.rt-cms-bai #acf-group_rooty_bocuc .acf-radio-list label.selected {
  background: #ECFDF5; border-color: #1B4D3E; color: #1B4D3E; font-weight: 700; box-shadow: inset 0 0 0 1px #1B4D3E;
}

body.rt-cms-bai #acf-group_rooty_bocuc .acf-radio-list label:focus-within { outline: 2px solid #1B4D3E; outline-offset: 2px; }

/* Sapo vàng */
body.rt-cms-bai #acf-group_rooty_bocuc [data-name="bc_sapo"] input {
  border: 1px solid #fcd58a; border-left: 4px solid #F59E0B; background: #fffaf0; border-radius: 8px; padding: 8px 12px; font-style: italic;
}

/* Hộp chọn vé / tour để chèn vào bài */
.rt-cms-pick { position: fixed; inset: 0; z-index: 100100; background: rgba(15, 25, 22, .45); display: grid; place-items: center; }

.rt-cms-pick[hidden] { display: none; }

.rt-cms-pick-box {
  width: min(620px, calc(100vw - 32px));
  max-height: calc(100vh - 80px);
  display: flex;
  flex-direction: column;
  background: #fff;
  border-radius: 14px;
  box-shadow: 0 20px 50px rgba(0, 0, 0, .25);
  overflow: hidden;
}

.rt-cms-pick-head { display: flex; align-items: center; gap: 10px; padding: 14px 16px; background: #1B4D3E; color: #fff; }

.rt-cms-pick-head h2 { color: #fff; margin: 0; font-size: 15px; flex: 1; }

.rt-cms-pick-head button { background: none; border: 0; color: #fff; font-size: 22px; cursor: pointer; }

.rt-cms-pick-box input[type=search] { margin: 12px 16px; padding: 8px 12px; border-radius: 8px; border: 1px solid #d5ddd9; }

.rt-cms-pick-list { list-style: none; margin: 0; padding: 0 8px 12px; overflow-y: auto; }

.rt-cms-pick-list li button {
  width: 100%;
  display: flex;
  gap: 12px;
  align-items: center;
  text-align: left;
  padding: 8px;
  border: 1px solid transparent;
  border-radius: 10px;
  background: none;
  cursor: pointer;
}

.rt-cms-pick-list li button:hover { background: #f6f8f7; border-color: #e3e9e6; }

.rt-cms-pick-list img { width: 64px; height: 46px; object-fit: cover; border-radius: 6px; background: #eaf3ef; }

.rt-cms-pick-list b { display: block; color: #18211e; }

.rt-cms-pick-list small { color: #5f6d68; }

/* ================= Danh sách bài «Cùng đọc» ================= */

body.rt-cms-ds .wp-list-table .column-rt_anh { width: 64px; }

body.rt-cms-ds .wp-list-table .column-rt_anh img { width: 56px; height: 40px; object-fit: cover; border-radius: 6px; }

body.rt-cms-ds .wp-list-table .column-title { width: 38%; }

body.rt-cms-ds .wp-list-table .column-rt_ve { width: 20%; font-size: 12.5px; }

body.rt-cms-ds .wp-list-table .column-rt_ve span {
  display: inline-block; margin: 0 4px 4px 0; padding: 1px 8px; border-radius: 999px; background: #eaf3ef; color: #1B4D3E;
}

body.rt-cms-ds .wp-list-table td, body.rt-cms-ds .wp-list-table th { vertical-align: middle; }

/* Lịch giá theo ngày / tháng trong từng gói (chị Hân 19/12/2026) */
body.rt-cms-ve .rtlg { border: 1px solid #d5e6e3; border-radius: 12px; background: #fff; padding: 12px 14px; margin: 0 0 12px; max-width: 760px; }
body.rt-cms-ve .rtlg-dau { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; margin-bottom: 10px; }
body.rt-cms-ve .rtlg-thang { min-width: 120px; text-align: center; font-size: 15px; color: #266862; }
body.rt-cms-ve .rtlg-nhanh { display: flex; flex-wrap: wrap; gap: 6px; margin-left: auto; align-items: center; }
body.rt-cms-ve .rtlg-thu, body.rt-cms-ve .rtlg-luoi { display: grid; grid-template-columns: repeat(7, 1fr); gap: 4px; }
body.rt-cms-ve .rtlg-thu span { text-align: center; font-size: 11px; font-weight: 700; color: #64716d; padding: 2px 0; }
body.rt-cms-ve .rtlg-o { display: flex; flex-direction: column; align-items: center; gap: 1px; min-height: 46px; padding: 4px 2px; border: 1px solid #e2e8f0; border-radius: 8px; background: #fff; cursor: pointer; font: inherit; line-height: 1.2; }
body.rt-cms-ve .rtlg-o b { font-size: 13px; color: #14221f; }
body.rt-cms-ve .rtlg-o small { font-size: 11px; color: #64716d; }
body.rt-cms-ve .rtlg-trong { border: 0; background: none; cursor: default; }
body.rt-cms-ve .rtlg-o.rtlg-rieng, body.rt-cms-ve .rtlg-mau.rtlg-rieng { background: #fdf3d0; border-color: #fcd34d; }
body.rt-cms-ve .rtlg-o.rtlg-rieng small { color: #4a3800; font-weight: 700; }
body.rt-cms-ve .rtlg-o.rtlg-pt, body.rt-cms-ve .rtlg-mau.rtlg-pt { background: #eaf2fd; border-color: #a9c7f3; }
body.rt-cms-ve .rtlg-o.rtlg-qua { opacity: .45; }
body.rt-cms-ve .rtlg-o:hover { border-color: #31827b; }
body.rt-cms-ve .rtlg-o.rtlg-chon { outline: 2px solid #31827b; outline-offset: -1px; background: #eef6f5; }
body.rt-cms-ve .rtlg-chu { font-size: 12px; color: #64716d; margin: 8px 0 0; }
body.rt-cms-ve .rtlg-mau { display: inline-block; width: 12px; height: 12px; border: 1px solid #e2e8f0; border-radius: 3px; vertical-align: -2px; margin: 0 4px 0 8px; }
body.rt-cms-ve .rtlg-mau:first-child { margin-left: 0; }
body.rt-cms-ve .rtlg-nhap { display: flex; flex-wrap: wrap; align-items: flex-end; gap: 8px 10px; margin-top: 10px; padding-top: 10px; border-top: 1px dashed #d5e6e3; }
body.rt-cms-ve .rtlg-dem { flex: 1 0 100%; color: #266862; font-size: 13px; }
body.rt-cms-ve .rtlg-nhap label { display: flex; flex-direction: column; gap: 3px; font-size: 12px; color: #3a4744; width: 120px; }
body.rt-cms-ve .rtlg-nhap label.rtlg-rong { width: 180px; }
body.rt-cms-ve .rtlg-nhap input { width: 100%; }
body.rt-cms-ve .rtlg-nhap label.rtlg-pt-o { width: 150px; }
body.rt-cms-ve .rtlg-nhap label.rtlg-moi { flex: 1 0 100%; flex-direction: row; align-items: center; gap: 6px; width: auto; }
body.rt-cms-ve .rtlg-nhap label.rtlg-moi input { width: auto; margin: 0; }
body.rt-cms-ve .rtlg-xem { flex: 1 0 100%; font-size: 12px; color: #266862; font-weight: 600; }
body.rt-cms-ve .rtlg-xem:empty { display: none; }
body.rt-cms-ve .rtlg-bang { display: block; margin: 0 0 8px; }
body.rt-cms-ve .rtlg-bang-an, body.rt-cms-ve .rtlg-an { display: none !important; }
RTCMS
	);
	wp_enqueue_script( 'jquery' );
	if ( 've' === $m ) {
		global $post;
		$gia = function_exists( 'rooty_vtq_gia_theme' ) ? rooty_vtq_gia_theme( $post->ID ) : array();
		wp_add_inline_script( 'jquery', 'window.rootyCmsGia=' . wp_json_encode( $gia ) . ';' . <<<'RTCMS'
jQuery(function ($) {
	/* Thẻ gói vé: đầu thẻ có ảnh, giá NL/TE (ô «Loại gói dịch vụ») và giá cao tuổi; mặc định thu gọn */
	var tien = function (n) { return Number(n).toLocaleString('vi-VN') + ' đ'; };
	function dau(row) {
		var $r = $(row), ten = $.trim($r.find('[data-key="field_rtvtq_g_ten"] input').val() || ''),
			nl = $r.find('[data-key="field_rtvtq_g_nl"] input').val(),
			te = $r.find('[data-key="field_rtvtq_g_te"] input').val(),
			ct = $r.find('[data-key="field_rtvtq_g_ct"] input').val(),
			img = $r.find('[data-key="field_rtvtq_g_anh"] img').attr('src'),
			khop = ten in (window.rootyCmsGia || {}), $h = $r.find('.rtvtq-goi-head');
		if (!$h.length) {
			$h = $('<div class="rtvtq-goi-head" title="Bấm để mở / thu gói"></div>');
			$r.find('[data-key="field_rtvtq_g_td"] > .acf-label').prepend($h);
		}
		$h.html((img ? '<img src="' + img + '" alt="">' : '')
			+ (nl ? '<span class="rtvtq-gia">NL ' + tien(nl) + '</span>' : '')
			+ (te ? '<span class="rtvtq-gia">TE ' + tien(te) + '</span>' : '')
			+ (khop ? '' : '<span class="rtvtq-gia lech">Chưa khớp tên gói trong «Loại gói dịch vụ»</span>')
			+ (ct ? '<span class="rtvtq-gia ct">Cao tuổi ' + tien(ct) + '</span>' : '')
			+ '<span class="rtvtq-mo">' + ($r.hasClass('-collapsed') ? 'Mở ▾' : 'Thu ▴') + '</span>');
	}
	var $rows = $('[data-key="field_rtvtq_goi"] .acf-row:not(.acf-clone)');
	$rows.addClass('-collapsed').each(function () { dau(this); });
	$(document).on('click', '.rtvtq-goi-head', function (e) {
		e.preventDefault();
		var $r = $(this).closest('.acf-row');
		$r.toggleClass('-collapsed');
		dau($r);
	});
	$(document).on('change', '[data-key="field_rtvtq_goi"] input', function () { dau($(this).closest('.acf-row')); });
	if (window.acf) { acf.addAction('append', function ($el) { if ($el.is('.acf-row')) dau($el); }); }

	/* Khung cũ của theme: thu gọn sẵn, ghi rõ vai trò; khoá ô tên gói + giá gói (đã nhập ở khung mới) */
	var cu = {
		'acf-group_62f0caa71b6a2': 'Trang đang bán (giao diện cũ) vẫn dùng khung này. Giá gói NL/TE nhập ở khung «Rooty · Trang vé tham quan» → tab ②, tự lưu về đây; ô giá ở đây đã khoá.',
		'acf-group_672450d7d6396': 'Chỉ giao diện cũ dùng. Giao diện mới: bài liên quan chọn ở tab ④.',
		'acf-group_64631ce3da417': 'Chỉ giao diện cũ dùng.',
		'woocommerce-product-images': 'Chỉ giao diện cũ dùng. Giao diện mới: thư viện ảnh ở tab ①.'
	};
	$.each(cu, function (id, ghi) {
		var $b = $('#' + id);
		if (!$b.length) return;
		$b.addClass('closed rt-cu').find('.postbox-header h2').append(' <span class="rt-cu-nhan">Dữ liệu giao diện cũ · bấm để mở</span>');
		$b.find('.inside').first().prepend($('<div class="rt-cu-ghi"></div>').text(ghi));
	});
	$('#acf-group_62f0caa71b6a2 .acf-field-repeater').each(function () {
		var ten = $(this).data('name') || '';
		if (!/^type_product_(ticket|tour|combo)$/.test(ten)) return;
		$(this).find('.acf-field[data-name^="title_type_product"] input, .acf-field[data-name^="price_type_product"] input, .acf-field[data-name^="price_by_type_product"] input, .acf-field[data-name^="price_child_type_product"] input')
			.prop('readonly', true).addClass('rt-khoa').attr('title', 'Sửa ở khung mới (tab ② Bảng giá & Gói vé)');
	});
	var phu = /WP Rocket|Cookiebanner|Insert Script|Content AI|Link Suggestions|Brands|Hạng Sao|Loại hình nơi ở|Loại hình Tour|Loại hình du lịch|WPCode Page Scripts|Reviews/i;
	$('#poststuff .postbox').each(function () {
		if (phu.test($(this).find('.postbox-header h2').text())) $(this).addClass('closed');
	});
	/* Lịch giá theo ngày / tháng (chị Hân 19/12/2026): mỗi gói có bảng tháng — chọn ngày, cả tháng hoặc T7–CN rồi nhập giá.
	   Lịch chỉ là cách nhập: kết quả ghi vào bảng «Giá theo lịch» (khoảng ngày) ngay bên dưới, trang ngoài đọc bảng đó như cũ. */
	var lgPad = function (n) { return (n < 10 ? '0' : '') + n; },
		lgIso = function (d) { return d.getFullYear() + '-' + lgPad(d.getMonth() + 1) + '-' + lgPad(d.getDate()); },
		lgNgay = function (s) { var p = s.split('-'); return new Date(+p[0], +p[1] - 1, +p[2]); },
		lgSau = function (s) { var d = lgNgay(s); d.setDate(d.getDate() + 1); return lgIso(d); },
		lgK = function (n) { n = +n || 0; return n ? (n % 1000 ? tien(n) : Number(n / 1000).toLocaleString('vi-VN') + 'k') : ''; },
		lgSo = function ($i) { var v = $.trim($i.val() || ''); return v === '' ? '' : +v; };
	function lgDong($lich) {
		var out = [];
		$lich.find('> .acf-input > .acf-repeater > table > tbody > .acf-row:not(.acf-clone)').each(function () {
			var $r = $(this), tu = $r.find('[data-key="field_rtvtq_l_tu"] input[type=hidden]').val() || '',
				den = $r.find('[data-key="field_rtvtq_l_den"] input[type=hidden]').val() || '',
				f = function (v) { return v.length === 8 ? v.slice(0, 4) + '-' + v.slice(4, 6) + '-' + v.slice(6) : ''; };
			if (!tu) return;
			out.push({ $r: $r, tu: f(tu), den: f(den), nl: lgSo($r.find('[data-key="field_rtvtq_l_nl"] input')),
				te: lgSo($r.find('[data-key="field_rtvtq_l_te"] input')), ct: lgSo($r.find('[data-key="field_rtvtq_l_ct"] input')),
				ghi: $.trim($r.find('[data-key="field_rtvtq_l_ghi"] input').val() || '') });
		});
		return out;
	}
	function lgPt() {
		var out = [];
		$('[data-key="field_rtvtq_pt_lich"] .acf-row:not(.acf-clone)').each(function () {
			var $r = $(this), tu = $r.find('[data-key="field_rtvtq_p_tu"] input[type=hidden]').val() || '',
				den = $r.find('[data-key="field_rtvtq_p_den"] input[type=hidden]').val() || '',
				pt = +($r.find('[data-key="field_rtvtq_p_pt"] input').val() || 0),
				f = function (v) { return v.length === 8 ? v.slice(0, 4) + '-' + v.slice(4, 6) + '-' + v.slice(6) : ''; };
			if (tu && pt) out.push({ tu: f(tu), den: f(den) || '9999-12-31', pt: pt });
		});
		return out;
	}
	function lgThuong($g) {
		return { nl: lgSo($g.find('> .acf-fields > [data-key="field_rtvtq_g_nl"] input')), te: lgSo($g.find('> .acf-fields > [data-key="field_rtvtq_g_te"] input')),
			ct: lgSo($g.find('> .acf-fields > [data-key="field_rtvtq_g_ct"] input')) };
	}
	function lgGia(iso, rows, pt, thuong) {
		for (var i = 0; i < rows.length; i++) {
			var r = rows[i];
			if (r.tu <= iso && iso <= (r.den || '9999-12-31')) {
				return { loai: 'rieng', nl: r.nl === '' ? thuong.nl : r.nl, ghi: r.ghi };
			}
		}
		for (var j = 0; j < pt.length; j++) {
			if (pt[j].tu <= iso && iso <= pt[j].den) {
				return { loai: 'pt', nl: thuong.nl ? Math.round(thuong.nl * (100 + pt[j].pt) / 100 / 1000) * 1000 : '', ghi: (pt[j].pt > 0 ? '+' : '') + pt[j].pt + '%' };
			}
		}
		return { loai: '', nl: thuong.nl, ghi: '' };
	}
	function lgVe($cal) {
		var $lich = $cal.closest('[data-key="field_rtvtq_g_lich"]'), $g = $cal.closest('.acf-row'),
			st = $cal.data('st'), rows = lgDong($lich), pt = lgPt(), thuong = lgThuong($g),
			d0 = new Date(st.y, st.m, 1), hom = lgIso(new Date()), h = '', lech = (d0.getDay() + 6) % 7, so = new Date(st.y, st.m + 1, 0).getDate();
		$cal.find('.rtlg-thang').text('Tháng ' + (st.m + 1) + '/' + st.y);
		for (var k = 0; k < lech; k++) h += '<span class="rtlg-o rtlg-trong"></span>';
		for (var n = 1; n <= so; n++) {
			var iso = st.y + '-' + lgPad(st.m + 1) + '-' + lgPad(n), g = lgGia(iso, rows, pt, thuong),
				cls = 'rtlg-o' + (g.loai ? ' rtlg-' + g.loai : '') + (st.chon[iso] ? ' rtlg-chon' : '') + (iso < hom ? ' rtlg-qua' : '');
			h += '<button type="button" class="' + cls + '" data-d="' + iso + '" title="' + (g.ghi ? g.ghi.replace(/"/g, '') : '') + '"><b>' + n + '</b><small>' + (lgK(g.nl) || '—') + '</small></button>';
		}
		$cal.find('.rtlg-luoi').html(h);
		var c = Object.keys(st.chon).length;
		$cal.find('.rtlg-dem').text(c ? 'Đã chọn ' + c + ' ngày' : 'Chưa chọn ngày nào');
		$cal.find('.rtlg-ap, .rtlg-xoa').prop('disabled', !c);
	}
	function lgGhi($cal, gia, chon) {
		var $lich = $cal.closest('[data-key="field_rtvtq_g_lich"]'), field = acf.getField($lich), rows = lgDong($lich),
			st = $cal.data('st'), map = {}, mo = [];
		$.each(rows, function (i, r) {
			if (!r.den) { mo.push(r.$r); return; }
			for (var d = r.tu; d <= r.den; d = lgSau(d)) {
				if (!map[d]) map[d] = { nl: r.nl, te: r.te, ct: r.ct, ghi: r.ghi };
			}
		});
		chon = chon || st.chon;
		if (typeof gia === 'function') gia = gia(lgThuong($cal.closest('.acf-row')));
		$.each(chon, function (d) { if (gia) map[d] = gia; else delete map[d]; });
		var ngay = Object.keys(map).sort(), khoang = [], cung = function (a, b) { return a.nl === b.nl && a.te === b.te && a.ct === b.ct && a.ghi === b.ghi; };
		$.each(ngay, function (i, d) {
			var cu = khoang[khoang.length - 1];
			if (cu && lgSau(cu.den) === d && cung(cu, map[d])) cu.den = d;
			else khoang.push($.extend({ tu: d, den: d }, map[d]));
		});
		$.each(rows, function (i, r) { if (r.den) r.$r.remove(); });
		var dat = function ($r, key, v) { $r.find('[data-key="' + key + '"] input').not('[type=hidden]').val(v); };
		$.each(khoang, function (i, k) {
			var $r = field.add();
			$.each([['field_rtvtq_l_tu', k.tu], ['field_rtvtq_l_den', k.den]], function (j, x) {
				var p = x[1].split('-');
				$r.find('[data-key="' + x[0] + '"] input[type=hidden]').val(p.join(''));
				$r.find('[data-key="' + x[0] + '"] input.input').val(p[2] + '/' + p[1] + '/' + p[0]);
			});
			dat($r, 'field_rtvtq_l_nl', k.nl); dat($r, 'field_rtvtq_l_te', k.te); dat($r, 'field_rtvtq_l_ct', k.ct); dat($r, 'field_rtvtq_l_ghi', k.ghi);
		});
		$.each(mo, function (i, $r) { $r.appendTo($r.parent()); });
		field.render && field.render();
		st.chon = {};
		lgVe($cal);
	}
	function lgDung($lich) {
		if ($lich.find('.rtlg').length) return;
		var now = new Date(), $cal = $('<div class="rtlg">'
			+ '<div class="rtlg-dau"><button type="button" class="button rtlg-lui" aria-label="Tháng trước">‹</button><strong class="rtlg-thang"></strong><button type="button" class="button rtlg-toi" aria-label="Tháng sau">›</button>'
			+ '<span class="rtlg-nhanh"><button type="button" class="button rtlg-ca">Chọn cả tháng</button><button type="button" class="button rtlg-cn">Chọn T7 – CN</button><button type="button" class="button rtlg-tt">Chọn T2 – T6</button><button type="button" class="button-link rtlg-bo">Bỏ chọn</button></span></div>'
			+ '<div class="rtlg-thu"><span>T2</span><span>T3</span><span>T4</span><span>T5</span><span>T6</span><span>T7</span><span>CN</span></div>'
			+ '<div class="rtlg-luoi"></div>'
			+ '<p class="rtlg-chu"><span class="rtlg-mau rtlg-rieng"></span>Giá riêng của gói <span class="rtlg-mau rtlg-pt"></span>Tăng / giảm % cũ của vé <span class="rtlg-mau"></span>Giá thường · Bấm ngày để chọn, giữ Shift để chọn liền một khoảng.</p>'
			+ '<div class="rtlg-nhap"><strong class="rtlg-dem"></strong>'
			+ '<label>Người lớn (đ)<input type="number" min="0" step="1000" class="rtlg-nl"></label><label>Trẻ em (đ)<input type="number" min="0" step="1000" class="rtlg-te"></label>'
			+ '<label>Cao tuổi (đ)<input type="number" min="0" step="1000" class="rtlg-ct"></label><label class="rtlg-rong">Ghi chú<input type="text" class="rtlg-ghi" placeholder="vd: Tết Dương lịch"></label>'
			+ '<label class="rtlg-pt-o">Hoặc tăng / giảm (%)<input type="number" step="1" min="-90" max="300" class="rtlg-pt-so" placeholder="vd: 20 hoặc -10"></label>'
			+ '<label class="rtlg-moi"><input type="checkbox" class="rtlg-tat-ca"> Áp cho mọi gói của vé (mỗi gói tính % theo giá thường của gói đó)</label>'
			+ '<span class="rtlg-xem"></span>'
			+ '<button type="button" class="button button-primary rtlg-ap">Áp giá cho ngày đã chọn</button><button type="button" class="button rtlg-xoa">Về giá thường</button></div>'
			+ '<p class="rtlg-chu">Ô giá để trống = dùng giá thường của gói. Lịch tự ghi thành các dòng «khoảng ngày» trong bảng dưới; bấm «Cập nhật» của sản phẩm để lưu.</p></div>');
		$cal.data('st', { y: now.getFullYear(), m: now.getMonth(), chon: {}, cuoi: '' });
		$lich.find('> .acf-input').prepend($cal);
		lgVe($cal);
	}
	$('[data-key="field_rtvtq_goi"] [data-key="field_rtvtq_g_lich"]').each(function () {
		if (!$(this).closest('.acf-clone').length) lgDung($(this));
	});
	if (window.acf) {
		acf.addAction('append', function ($el) {
			$el.find('[data-key="field_rtvtq_g_lich"]').addBack('[data-key="field_rtvtq_g_lich"]').each(function () {
				if (!$(this).closest('.acf-clone').length) lgDung($(this));
			});
		});
	}
	$(document).on('click', '.rtlg-lui, .rtlg-toi', function () {
		var $c = $(this).closest('.rtlg'), st = $c.data('st'), d = new Date(st.y, st.m + ($(this).hasClass('rtlg-toi') ? 1 : -1), 1);
		st.y = d.getFullYear(); st.m = d.getMonth(); lgVe($c);
	});
	$(document).on('click', '.rtlg-luoi .rtlg-o[data-d]', function (e) {
		var $c = $(this).closest('.rtlg'), st = $c.data('st'), d = $(this).data('d');
		if (e.shiftKey && st.cuoi) {
			var a = st.cuoi < d ? st.cuoi : d, b = st.cuoi < d ? d : st.cuoi;
			for (var x = a; x <= b; x = lgSau(x)) st.chon[x] = 1;
		} else if (st.chon[d]) delete st.chon[d];
		else st.chon[d] = 1;
		st.cuoi = d; lgVe($c);
	});
	$(document).on('click', '.rtlg-ca, .rtlg-cn, .rtlg-tt, .rtlg-bo', function () {
		var $c = $(this).closest('.rtlg'), st = $c.data('st'), so = new Date(st.y, st.m + 1, 0).getDate(), loai = this.className;
		if (/rtlg-bo/.test(loai)) st.chon = {};
		else for (var n = 1; n <= so; n++) {
			var t = new Date(st.y, st.m, n).getDay(), cuoi = t === 0 || t === 6;
			if (/rtlg-ca/.test(loai) || (/rtlg-cn/.test(loai) && cuoi) || (/rtlg-tt/.test(loai) && !cuoi)) st.chon[st.y + '-' + lgPad(st.m + 1) + '-' + lgPad(n)] = 1;
		}
		lgVe($c);
	});
	/* % tăng / giảm: tự tính giá NL / TE / CT từ giá thường của gói, làm tròn đến 1.000 đ */
	var lgTinh = function (gia, pt) { return gia === '' || !gia ? '' : Math.round(gia * (100 + pt) / 100 / 1000) * 1000; },
		lgPtGia = function (pt, ghi) {
			var nhan = (pt > 0 ? '+' : '') + pt + '%';
			return function (th) { return { nl: lgTinh(th.nl, pt), te: lgTinh(th.te, pt), ct: lgTinh(th.ct, pt), ghi: ghi ? ghi + ', ' + nhan : nhan }; };
		};
	$(document).on('input change', '.rtlg-pt-so', function () {
		var $c = $(this).closest('.rtlg'), v = $.trim(this.value), th = lgThuong($c.closest('.acf-row'));
		if (v === '' || isNaN(+v)) { $c.find('.rtlg-xem').text(''); return; }
		var g = lgPtGia(+v, '')(th);
		$c.find('.rtlg-nl').val(g.nl); $c.find('.rtlg-te').val(g.te); $c.find('.rtlg-ct').val(g.ct);
		$c.find('.rtlg-xem').text('Giá thường ' + (th.nl ? tien(th.nl) : '—') + ' → ' + (g.nl ? tien(g.nl) : '—') + ' (người lớn)');
	});
	$(document).on('input', '.rtlg-nl, .rtlg-te, .rtlg-ct', function () {
		var $c = $(this).closest('.rtlg');
		$c.find('.rtlg-pt-so').val(''); $c.find('.rtlg-xem').text('');
	});
	$(document).on('click', '.rtlg-ap', function () {
		var $c = $(this).closest('.rtlg'), pt = $.trim($c.find('.rtlg-pt-so').val() || ''), ghi = $.trim($c.find('.rtlg-ghi').val() || ''),
			g = { nl: lgSo($c.find('.rtlg-nl')), te: lgSo($c.find('.rtlg-te')), ct: lgSo($c.find('.rtlg-ct')), ghi: ghi };
		if (pt !== '' && !isNaN(+pt) && +pt !== 0) g = lgPtGia(+pt, ghi);
		else if (g.nl === '' && g.te === '' && g.ct === '') { alert('Nhập giá (người lớn, trẻ em hoặc cao tuổi) hoặc nhập % tăng / giảm.'); return; }
		if ($c.find('.rtlg-tat-ca').prop('checked')) {
			if (typeof g !== 'function') { alert('«Áp cho mọi gói» dùng với ô %: mỗi gói có giá thường khác nhau nên cần tính theo %.'); return; }
			var chon = $.extend({}, $c.data('st').chon);
			$('.rtlg').each(function () { lgGhi($(this), g, chon); });
		} else lgGhi($c, g);
		$c.find('.rtlg-pt-so').val(''); $c.find('.rtlg-xem').text('');
	});
	$(document).on('click', '.rtlg-xoa', function () {
		var $c = $(this).closest('.rtlg');
		var chon = $.extend({}, $c.data('st').chon), moi = $c.find('.rtlg-tat-ca').prop('checked');
		if (!confirm('Bỏ giá riêng của ' + Object.keys(chon).length + ' ngày đã chọn' + (moi ? ' ở mọi gói' : '') + ', về giá thường?')) return;
		if (moi) $('.rtlg').each(function () { lgGhi($(this), null, chon); });
		else lgGhi($c, null);
	});
	$(document).on('change input', '[data-key="field_rtvtq_goi"] input, [data-key="field_rtvtq_pt_lich"] input', function () {
		if ($(this).closest('.rtlg').length) return;
		$('.rtlg').each(function () { lgVe($(this)); });
	});
	$(document).on('change', '.acf-date-picker input.input', function () {
		setTimeout(function () { $('.rtlg').each(function () { lgVe($(this)); }); }, 50);
	});

	$('[data-key="field_rtvtq_pt_lich"]').each(function () {
		if (!$(this).find('.acf-row:not(.acf-clone)').length) $(this).addClass('rtlg-an');
	});
	/* Bảng khoảng ngày dưới lịch: thu gọn, bấm để xem / sửa tay */
	$('.rtlg').each(function () {
		var $t = $(this).siblings('.acf-repeater');
		$t.addClass('rtlg-bang-an');
		$('<button type="button" class="button-link rtlg-bang">Xem / sửa dạng bảng khoảng ngày ▾</button>').insertAfter(this);
	});
	$(document).on('click', '.rtlg-bang', function () {
		var $t = $(this).siblings('.acf-repeater').toggleClass('rtlg-bang-an');
		$(this).text($t.hasClass('rtlg-bang-an') ? 'Xem / sửa dạng bảng khoảng ngày ▾' : 'Thu bảng khoảng ngày ▴');
	});
});
RTCMS
		);
	}
	if ( 'bai' === $m ) {
		wp_add_inline_script( 'jquery', 'window.rootyCms=' . wp_json_encode( array( 'ajax' => admin_url( 'admin-ajax.php' ), 'n' => wp_create_nonce( 'rooty_cms' ) ) ) . ';' . <<<'RTCMS'
jQuery(function ($) {
	/* Hộp phụ ít dùng: thu gọn sẵn (bấm tiêu đề để mở) */
	var phu = /WP Rocket|Cookiebanner|Insert Script|Content AI|Link Suggestions|Post Attributes|Send Trackbacks|Custom Fields|Discussion|WPCode Page Scripts/i;
	$('#postbox-container-2 .postbox, #postbox-container-1 .postbox').each(function () {
		if (phu.test($(this).find('.postbox-header h2').text())) $(this).addClass('closed rt-phu');
	});
	/* Khung bố cục cũ: giao diện bài mới không dùng → thu gọn, ghi rõ chỗ nhập đúng */
	var cu = {
		'acf-group_65f7c09b6bab5': 'Chỉ giao diện bài cũ (?giao_dien=cu, bài Elementor) dùng. Giao diện mới: chọn bài liên quan ở «Bố cục bài viết» → tab «Tour & bài liên quan».',
		'acf-group_636ccc9bea3eb': 'Chỉ giao diện bài cũ dùng. Giao diện mới: «Bố cục bài viết» → tab «Tour & bài liên quan».',
		'acf-group_6355fc5d26ebe': 'Chỉ giao diện cũ dùng.'
	};
	$.each(cu, function (id, ghi) {
		var $b = $('#' + id);
		if (!$b.length) return;
		$b.addClass('closed rt-cu').find('.postbox-header h2').append(' <span class="rt-cu-nhan">Dữ liệu giao diện cũ · bấm để mở</span>');
		$b.find('.inside').first().prepend($('<div class="rt-cu-ghi"></div>').text(ghi));
	});
	/* Cột phải: Xuất bản (điểm SEO Rank Math) → Ảnh đại diện → Chuyên mục → Thẻ → Mục lục (chỉ đổi chỗ hiển thị) */
	var $side = $('#side-sortables'), dau = ['#submitdiv', '#postimagediv', '#categorydiv', '#tagsdiv-post'];
	$('#postbox-container-1 .postbox, #postbox-container-2 .postbox').each(function () {
		if (/Table of Contents|Mục lục/i.test($(this).find('.postbox-header h2').text())) dau.push('#' + this.id);
	});
	$.each(dau.slice().reverse(), function (i, s) { $(s).prependTo($side); });
	/* Hộp chọn vé / tour */
	var $p = $('<div class="rt-cms-pick" hidden><div class="rt-cms-pick-box" role="dialog" aria-label="Chèn thẻ vé / tour">'
		+ '<div class="rt-cms-pick-head"><h2>+ Chèn thẻ Vé tham quan / Tour</h2><button type="button" aria-label="Đóng">×</button></div>'
		+ '<input type="search" placeholder="Gõ tên vé hoặc tour…"><ul class="rt-cms-pick-list"></ul></div></div>').appendTo('body');
	var chen = null, t = null;
	function tim(q) {
		$.getJSON(rootyCms.ajax, { action: 'rooty_cms_tim_ve', n: rootyCms.n, q: q }, function (r) {
			var $l = $p.find('ul').empty();
			$.each(r.data || [], function (i, v) {
				$('<li><button type="button"><img alt=""><span><b></b><small></small></span></button></li>')
					.find('img').attr('src', v.anh || '').end().find('b').text(v.ten).end()
					.find('small').text(v.gia + (v.tg ? ' · ' + v.tg : '')).end()
					.find('button').on('click', function () { if (chen) chen(hop(v)); $p.prop('hidden', true); }).end()
					.appendTo($l);
			});
			if (!(r.data || []).length) $l.append('<li style="padding:10px">Không thấy sản phẩm.</li>');
		});
	}
	function hop(v) {
		var e = function (s) { return $('<div>').text(s).html(); };
		return '<div class="productBox">\n<img src="' + e(v.anh) + '" alt="' + e(v.ten) + '" />\n<div class="productBox_content">\n'
			+ '<div class="productBox_content_title">' + e(v.ten) + '</div>\n<div class="productBox_content_info">\n'
			+ '<div class="productBox_content_info_price">' + e(v.gia) + '</div>\n'
			+ '<div class="productBox_content_info_day">' + e(v.tg || v.ten) + '</div>\n'
			+ '<div class="productBox_content_info_button"><a style="color: #fff !important;" href="' + e(v.link) + '" target="_blank" rel="noopener">Xem thêm!</a></div>\n'
			+ '</div>\n</div>\n</div>\n<p>&nbsp;</p>';
	}
	window.rootyCmsMo = function (fn) { chen = fn; $p.prop('hidden', false); $p.find('input').val('').trigger('focus'); tim(''); };
	$p.on('click', function (e) { if (e.target === this) $p.prop('hidden', true); });
	$p.find('.rt-cms-pick-head button').on('click', function () { $p.prop('hidden', true); });
	$p.find('input').on('input', function () { clearTimeout(t); var q = this.value; t = setTimeout(function () { tim(q); }, 250); });
	$(document).on('keydown', function (e) { if (e.key === 'Escape') $p.prop('hidden', true); });
	/* Nút ở tab «Văn bản» */
	if (window.QTags) {
		QTags.addButton('rt_qt_ve', '+ Vé / Tour', function (el, canvas) {
			rootyCmsMo(function (h) { QTags.insertContent(h); });
		}, '', '', 'Chèn thẻ vé / tour', 1, '', { ariaLabel: 'Chèn thẻ vé / tour' });
	}
});
RTCMS
		);
	}
} );

/* ---------- Trình soạn bài «Cùng đọc» (TinyMCE) ---------- */
function rooty_cms_dung_mce() {
	$s = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	return $s && 'post' === $s->base && 'post' === $s->post_type && rooty_cms_bai_moi();
}

add_filter( 'tiny_mce_before_init', function ( $init, $editor_id ) {
	if ( 'content' !== $editor_id || ! rooty_cms_dung_mce() ) {
		return $init;
	}
	$init['block_formats'] = 'Đoạn văn=p;Tiêu đề 2 (H2)=h2;Tiêu đề 3 (H3)=h3;Tiêu đề 4 (H4)=h4;Trích dẫn=blockquote';
	$css = 'body.mce-content-body{max-width:780px;margin:24px auto;padding:0 16px;font-family:-apple-system,Segoe UI,Roboto,Arial,sans-serif;font-size:17px;line-height:1.7;color:#18211e}'
		. 'h2{font-size:26px;line-height:1.3;margin:1.4em 0 .5em}h3{font-size:21px;margin:1.2em 0 .4em}h4{font-size:18px}'
		. 'blockquote{border-left:4px solid #F59E0B;margin:1em 0;padding:.2em 1em;background:#fff8ea}'
		. 'table{border-collapse:collapse;width:100%}td,th{border:1px solid #d5ddd9;padding:6px 8px}'
		. '.productBox{display:flex;gap:12px;align-items:center;border:1px dashed #1B4D3E;border-radius:12px;padding:10px;margin:16px 0;background:#f4faf7}'
		. '.productBox img{width:110px;height:74px;object-fit:cover;border-radius:8px}.productBox_content_title{font-weight:700}';
	$init['content_style'] = ( isset( $init['content_style'] ) ? $init['content_style'] . ' ' : '' ) . $css;
	return $init;
}, 10, 2 );

add_filter( 'mce_external_plugins', function ( $p ) {
	if ( rooty_cms_dung_mce() ) {
		$p['rootyve'] = admin_url( 'admin-ajax.php?action=rooty_cms_mce_js' );
	}
	return $p;
} );

add_filter( 'mce_buttons', function ( $b, $editor_id ) {
	if ( 'content' === $editor_id && rooty_cms_dung_mce() && ! in_array( 'rootyve', $b, true ) ) {
		$b[] = 'rootyve';
	}
	return $b;
}, 99999, 2 );

add_action( 'wp_ajax_rooty_cms_mce_js', function () {
	header( 'Content-Type: application/javascript; charset=utf-8' );
	echo "tinymce.PluginManager.add('rootyve',function(ed){ed.addButton('rootyve',{text:'+ Vé / Tour',tooltip:'Chèn thẻ Vé tham quan / Tour liên quan',onclick:function(){if(window.rootyCmsMo){rootyCmsMo(function(h){ed.insertContent(h);});}}});});";
	exit;
} );

/* Tìm vé / tour để chèn */
add_action( 'wp_ajax_rooty_cms_tim_ve', function () {
	check_ajax_referer( 'rooty_cms', 'n' );
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_send_json_error();
	}
	$q   = sanitize_text_field( wp_unslash( $_GET['q'] ?? '' ) );
	$ds  = get_posts( array( 'post_type' => 'product', 'post_status' => 'publish', 's' => $q, 'posts_per_page' => 15, 'suppress_filters' => false, 'orderby' => $q ? 'relevance' : 'modified' ) );
	$out = array();
	foreach ( $ds as $p ) {
		$gia = function_exists( 'rooty_vtq_gia_tu' ) ? rooty_vtq_gia_tu( $p->ID ) : 0;
		if ( ! $gia ) {
			$gia = (int) get_post_meta( $p->ID, '_regular_price', true );
		}
		$tg = function_exists( 'get_field' ) ? ( get_field( 'rt_vtq_thoi_gian', $p->ID ) ?: get_field( 'time_single_product', $p->ID ) ) : '';
		$out[] = array(
			'ten'  => html_entity_decode( get_the_title( $p ), ENT_QUOTES, 'UTF-8' ),
			'link' => get_permalink( $p ),
			'anh'  => (string) get_the_post_thumbnail_url( $p, 'medium' ),
			'gia'  => $gia ? 'Từ ' . number_format( $gia, 0, ',', '.' ) . ' đ' : 'Liên hệ',
			'tg'   => is_string( $tg ) ? $tg : '',
		);
	}
	wp_send_json_success( $out );
} );

/* ---------- Danh sách bài «Cùng đọc»: cột gọn ---------- */
add_filter( 'manage_post_posts_columns', function ( $cols ) {
	if ( ! rooty_cms_bai_moi() ) {
		return $cols;
	}
	$seo = '';
	foreach ( array_keys( $cols ) as $k ) {
		if ( false !== strpos( $k, 'rank_math' ) && false !== strpos( $k, 'seo' ) ) {
			$seo = $k;
			break;
		}
	}
	$moi = array(
		'cb'         => $cols['cb'] ?? '<input type="checkbox" />',
		'rt_anh'     => 'Ảnh',
		'title'      => 'Tiêu đề bài',
		'categories' => 'Chuyên mục',
		'rt_ve'      => 'Vé / Tour đang gắn',
	);
	if ( $seo ) {
		$moi[ $seo ] = 'SEO';
	}
	$moi['date'] = 'Ngày';
	return $moi;
}, 99999 );

add_action( 'manage_post_posts_custom_column', function ( $col, $id ) {
	if ( 'rt_anh' === $col ) {
		echo get_the_post_thumbnail( $id, 'thumbnail' );
	}
	if ( 'rt_ve' === $col ) {
		$c = (string) get_post_field( 'post_content', $id );
		if ( preg_match_all( '#productBox_content_title">([^<]+)<#u', $c, $m ) ) {
			foreach ( array_unique( array_slice( $m[1], 0, 4 ) ) as $t ) {
				echo '<span>' . esc_html( wp_strip_all_tags( $t ) ) . '</span>';
			}
		} else {
			echo '—';
		}
	}
}, 10, 2 );

/* Ngày trong danh sách: ngày cập nhật */
add_filter( 'post_date_column_status', function ( $status, $post ) {
	if ( rooty_cms_bai_moi() && 'post' === $post->post_type ) {
		return 'Cập nhật ' . get_the_modified_date( 'd/m/Y', $post ) . '<br>';
	}
	return $status;
}, 10, 2 );

/* ---------- Phụ thu lễ Tết cho nhiều vé (chị Hân 19/12/2026, Rulebook mục 22 / 26) ----------
   Sản phẩm › «Phụ thu lễ Tết (vé)»: chọn vé + khoảng ngày + % (hoặc số tiền / khách) → xem trước giá trước / sau từng gói → áp.
   Ghi vào «Giá theo lịch» của từng gói (đứng đầu nên được ưu tiên) — cùng chỗ lịch giá trong trang sửa vé dùng; trang ngoài
   và máy chủ tính giá đọc đúng chỗ này. Hết khoảng ngày thì giá tự về giá thường. Mỗi lần áp / gỡ ghi vào nhật ký. */
function rooty_ptl_ve() {
	$ds  = get_posts( array( 'post_type' => 'product', 'post_status' => 'publish', 'posts_per_page' => 100, 'suppress_filters' => false, 'lang' => 'vi',
		'tax_query' => array( array( 'taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => 've-tham-quan' ) ) ) );
	$out = array();
	foreach ( $ds as $p ) {
		if ( function_exists( 'rooty_vtq_goi' ) && function_exists( 'rooty_vtq_goc' ) && rooty_vtq_goc( $p->ID ) === (int) $p->ID && rooty_vtq_goi( $p->ID ) ) {
			$out[ $p->ID ] = html_entity_decode( get_the_title( $p ), ENT_QUOTES, 'UTF-8' );
		}
	}
	return $out;
}

/** Giá mới: % hoặc cộng số tiền mỗi khách; làm tròn 1.000 đ. Không có giá loại khách đó → 0 (dùng giá thường). */
function rooty_ptl_tinh( $gia, $kieu, $muc ) {
	$gia = (int) $gia;
	if ( $gia <= 0 ) {
		return 0;
	}
	$moi = 'pt' === $kieu ? $gia * ( 100 + $muc ) / 100 : $gia + $muc;
	return max( 0, (int) ( round( $moi / 1000 ) * 1000 ) );
}

/** Các dòng «Giá theo lịch» hợp lệ của một gói (bỏ giá trị rỗng ACF lưu khi gói chưa có dòng nào). */
function rooty_ptl_lich( $r ) {
	return array_values( array_filter( (array) ( $r['field_rtvtq_g_lich'] ?? array() ), function ( $x ) {
		return is_array( $x ) && ! empty( $x['field_rtvtq_l_tu'] );
	} ) );
}

function rooty_ptl_ymd( $s ) {
	return 8 === strlen( (string) $s ) ? substr( $s, 0, 4 ) . '-' . substr( $s, 4, 2 ) . '-' . substr( $s, 6, 2 ) : '';
}

function rooty_ptl_ghi_nk( $lam, $ghi, $tu, $den, $ve, $so ) {
	$nk   = (array) get_option( 'rooty_ptl_nhat_ky', array() );
	$u    = wp_get_current_user();
	$nk[] = array( 'luc' => wp_date( 'd/m/Y H:i' ), 'ai' => $u ? $u->display_name : '', 'lam' => $lam, 'ghi' => $ghi, 'tu' => $tu, 'den' => $den, 've' => $ve, 'so' => (int) $so );
	update_option( 'rooty_ptl_nhat_ky', array_slice( $nk, -200 ), false );
}

add_action( 'admin_menu', function () {
	add_submenu_page( 'edit.php?post_type=product', 'Phụ thu lễ Tết (vé + tour)', 'Phụ thu lễ Tết (vé + tour)', 'edit_products', 'rooty-phu-thu-le', 'rooty_ptl_trang' );
} );

function rooty_ptl_trang() {
	if ( ! current_user_can( 'edit_products' ) || ! function_exists( 'get_field' ) || ! function_exists( 'rooty_vtq_goi' ) ) {
		echo '<div class="wrap"><p>Thiếu snippet vé tham quan (#87722) hoặc ACF.</p></div>';
		return;
	}
	$ve   = rooty_ptl_ve();
	$f    = array( 've' => array_keys( $ve ), 'tu' => '', 'den' => '', 'kieu' => 'pt', 'muc' => 20, 'ghi' => '' );
	$bao  = '';
	$xem  = '';
	$lam  = isset( $_POST['lam'] ) ? sanitize_key( $_POST['lam'] ) : '';
	$tien = function ( $n ) {
		return $n ? number_format( (int) $n, 0, ',', '.' ) : '—';
	};
	$sua       = isset( $_POST['sua'] ) ? sanitize_text_field( wp_unslash( $_POST['sua'] ) ) : ''; // đợt đang sửa (khoá từ|đến|ghi chú)
	$chon_tour = $lam ? wp_unslash( $_POST ) : null;
	// Xoá một đợt: xoá dòng có đúng từ ngày / đến ngày / ghi chú ở mọi gói của mọi vé (+ tour trong ngày qua chỗ nối)
	$xoa_dot = function ( $k ) use ( $ve ) {
			$p   = array_pad( explode( '|', $k, 3 ), 3, '' );
			$so  = 0;
			$ten = array();
			foreach ( array_keys( $ve ) as $pid ) {
				$rows = get_field( 'field_rtvtq_goi', $pid, false );
				if ( ! is_array( $rows ) ) {
					continue;
				}
				$doi = false;
				foreach ( $rows as $j => $r ) {
					$l   = rooty_ptl_lich( $r );
					$con = array_values( array_filter( $l, function ( $x ) use ( $p ) {
						return ! ( (string) ( $x['field_rtvtq_l_tu'] ?? '' ) === $p[0] && (string) ( $x['field_rtvtq_l_den'] ?? '' ) === $p[1] && (string) ( $x['field_rtvtq_l_ghi'] ?? '' ) === $p[2] );
					} ) );
					if ( count( $con ) !== count( $l ) ) {
						$so += count( $l ) - count( $con );
						$rows[ $j ]['field_rtvtq_g_lich'] = $con;
						$doi = true;
					}
				}
				if ( $doi ) {
					update_field( 'field_rtvtq_goi', $rows, $pid );
					$ten[] = $ve[ $pid ];
					if ( function_exists( 'rocket_clean_post' ) ) {
						rocket_clean_post( $pid );
					}
				}
			}
			$them = apply_filters( 'rooty_ptl_go', array( 'so' => 0, 'ten' => array() ), $p ); // tour trong ngày (snippet tour #88097)
			$so  += $them['so'];
			$ten  = array_merge( $ten, $them['ten'] );
			return array( $so, $ten, $p );
	};
	if ( $lam && check_admin_referer( 'rooty_ptl' ) ) {
		$v = wp_unslash( $_POST );
		if ( 'go' === $lam ) {
			list( $so, $ten, $p ) = $xoa_dot( sanitize_text_field( $v['dot'] ?? '' ) );
			rooty_ptl_ghi_nk( 'Xoá', $p[2], $p[0], $p[1], implode( ', ', $ten ), $so );
			$bao = '<div class="notice notice-success"><p>Đã xoá đợt «' . esc_html( $p[2] ) . '»: ' . (int) $so . ' dòng giá ở ' . count( $ten ) . ' vé / tour. Các ngày đó về giá thường, đã xoá cache trang.</p></div>';
			$sua = '';
		} elseif ( 'sua_mo' === $lam ) {
			// Sửa đợt: nạp đợt vào form (ngày, mức, tên, các vé / tour đang có đợt); bấm Xem trước → Áp để thay đợt cũ
			$sua = sanitize_text_field( $v['dot'] ?? '' );
			$p   = array_pad( explode( '|', $sua, 3 ), 3, '' );
			$ymd = function ( $s ) { return 8 === strlen( $s ) ? substr( $s, 0, 4 ) . '-' . substr( $s, 4, 2 ) . '-' . substr( $s, 6, 2 ) : ''; };
			preg_match( '/^(?:(.*), )?([+-]?)([\d.]+)(%| đ\/khách)$/u', $p[2], $m );
			$co   = array();
			foreach ( array_keys( $ve ) as $pid ) {
				foreach ( (array) get_field( 'field_rtvtq_goi', $pid, false ) as $r ) {
					foreach ( rooty_ptl_lich( $r ) as $x ) {
						if ( ( $x['field_rtvtq_l_tu'] ?? '' ) . '|' . ( $x['field_rtvtq_l_den'] ?? '' ) . '|' . ( $x['field_rtvtq_l_ghi'] ?? '' ) === $sua ) {
							$co[ $pid ] = true;
						}
					}
				}
			}
			$ds_dot    = apply_filters( 'rooty_ptl_dot', array() );
			$ten_tour  = array_keys( $ds_dot[ $sua ] ?? array() );
			$chon_tour = array( 'tour' => array_keys( array_intersect( (array) apply_filters( 'rooty_ptl_ds_tour', array() ), $ten_tour ) ) );
			$f = array(
				've'   => array_keys( $co ),
				'tu'   => $ymd( $p[0] ),
				'den'  => $ymd( $p[1] ) ?: $ymd( $p[0] ),
				'kieu' => isset( $m[4] ) && '%' === $m[4] ? 'pt' : 'tien',
				'muc'  => isset( $m[3] ) ? (int) ( ( '-' === $m[2] ? -1 : 1 ) * (int) str_replace( '.', '', $m[3] ) ) : 0,
				'ghi'  => $m[1] ?? $p[2],
			);
			$bao = '<div class="notice notice-info"><p>Đang sửa đợt «' . esc_html( $p[2] ) . '». Đổi ngày / mức / tên / vé, bấm «Xem trước giá» rồi «Áp» — đợt cũ được thay bằng đợt mới.</p></div>';
		} else {
			$f = array(
				've'   => array_values( array_intersect( array_map( 'intval', (array) ( $v['ve'] ?? array() ) ), array_keys( $ve ) ) ),
				'tu'   => preg_match( '/^\d{4}-\d{2}-\d{2}$/', $v['tu'] ?? '' ) ? $v['tu'] : '',
				'den'  => preg_match( '/^\d{4}-\d{2}-\d{2}$/', $v['den'] ?? '' ) ? $v['den'] : '',
				'kieu' => 'tien' === ( $v['kieu'] ?? '' ) ? 'tien' : 'pt',
				'muc'  => (int) ( $v['muc'] ?? 0 ),
				'ghi'  => sanitize_text_field( $v['ghi'] ?? '' ),
			);
			if ( $f['tu'] && $f['den'] && $f['den'] < $f['tu'] ) {
				list( $f['tu'], $f['den'] ) = array( $f['den'], $f['tu'] );
			}
			$co_tour = (bool) apply_filters( 'rooty_ptl_co_chon', false, $v );
			if ( ( ! $f['ve'] && ! $co_tour ) || ! $f['tu'] || ! $f['den'] || ! $f['muc'] ) {
				$bao = '<div class="notice notice-error"><p>Chọn ít nhất 1 vé hoặc tour, nhập từ ngày, đến ngày và mức điều chỉnh (khác 0).</p></div>';
			} elseif ( 'pt' === $f['kieu'] && ( $f['muc'] < -90 || $f['muc'] > 300 ) ) {
				$bao = '<div class="notice notice-error"><p>Mức % phải trong khoảng -90 đến 300.</p></div>';
			} else {
				if ( 'ap' === $lam && $sua ) {
					$xoa_dot( $sua ); // sửa đợt = thay đợt cũ bằng đợt mới
				}
				$nhan    = ( $f['muc'] > 0 ? '+' : '' ) . ( 'pt' === $f['kieu'] ? $f['muc'] . '%' : number_format( $f['muc'], 0, ',', '.' ) . ' đ/khách' );
				$ghi     = '' !== trim( $f['ghi'] ) ? trim( $f['ghi'] ) . ', ' . $nhan : $nhan;
				$so_ngay = (int) round( ( strtotime( $f['den'] ) - strtotime( $f['tu'] ) ) / DAY_IN_SECONDS ) + 1;
				$bang    = '';
				$so_goi  = 0;
				$trung   = array();
				foreach ( $f['ve'] as $pid ) {
					$goi  = rooty_vtq_goi( $pid );
					$rows = get_field( 'field_rtvtq_goi', $pid, false );
					$i    = 0;
					foreach ( (array) $rows as $j => $r ) {
						if ( '' === trim( (string) ( $r['field_rtvtq_g_ten'] ?? '' ) ) ) {
							continue;
						}
						$g = $goi[ $i++ ] ?? null;
						if ( ! $g ) {
							continue;
						}
						$so_goi++;
						$nl = rooty_ptl_tinh( $g['nl'], $f['kieu'], $f['muc'] );
						$te = rooty_ptl_tinh( $g['te'], $f['kieu'], $f['muc'] );
						$ct = empty( $g['ct_theo_nl'] ) ? rooty_ptl_tinh( $g['ct'], $f['kieu'], $f['muc'] ) : 0;
						foreach ( rooty_ptl_lich( $r ) as $x ) {
							$a = rooty_ptl_ymd( $x['field_rtvtq_l_tu'] ?? '' );
							$b = rooty_ptl_ymd( $x['field_rtvtq_l_den'] ?? '' ) ?: '9999-12-31';
							if ( $a && $a <= $f['den'] && $f['tu'] <= $b ) {
								$trung[ $ve[ $pid ] ] = true;
							}
						}
						$bang .= '<tr><td>' . esc_html( $ve[ $pid ] ) . '</td><td>' . esc_html( $g['ten_goi'] ) . '</td>'
							. '<td>' . $tien( $g['nl'] ) . ' → <b>' . $tien( $nl ) . '</b></td><td>' . $tien( $g['te'] ) . ' → <b>' . $tien( $te ) . '</b></td>'
							. '<td>' . ( empty( $g['ct_theo_nl'] ) ? $tien( $g['ct'] ) . ' → <b>' . $tien( $ct ) . '</b>' : 'theo người lớn' ) . '</td></tr>';
						if ( 'ap' === $lam ) {
							$dong = array( 'field_rtvtq_l_tu' => str_replace( '-', '', $f['tu'] ), 'field_rtvtq_l_den' => str_replace( '-', '', $f['den'] ),
								'field_rtvtq_l_nl' => $nl ? $nl : '', 'field_rtvtq_l_te' => $te ? $te : '', 'field_rtvtq_l_ct' => $ct ? $ct : '', 'field_rtvtq_l_ghi' => $ghi );
							$rows[ $j ]['field_rtvtq_g_lich'] = array_merge( array( $dong ), rooty_ptl_lich( $r ) );
						}
					}
					if ( 'ap' === $lam && is_array( $rows ) ) {
						update_field( 'field_rtvtq_goi', $rows, $pid );
						if ( function_exists( 'rocket_clean_post' ) ) {
							rocket_clean_post( $pid );
						}
					}
				}
				// tour trong ngày (snippet tour #88097): thêm dòng xem trước / áp vào cùng bảng
				$them    = apply_filters( 'rooty_ptl_bang', array( 'html' => '', 'so' => 0, 'ten' => array(), 'trung' => array() ), $lam, $f, $ghi, $v );
				$bang   .= $them['html'];
				$so_goi += $them['so'];
				$trung  += $them['trung'];
				$dau  = '<table class="widefat striped"><thead><tr><th>Vé / tour</th><th>Gói</th><th>Người lớn</th><th>Trẻ em</th><th>Cao tuổi</th></tr></thead><tbody>';
				$tom  = '<p><b>' . count( $f['ve'] ) . ' vé · ' . ( $them['ten'] ? count( $them['ten'] ) . ' tour · ' : '' ) . $so_goi . ' gói · ' . $so_ngay . ' ngày</b> (' . esc_html( wp_date( 'd/m/Y', strtotime( $f['tu'] . ' 12:00' ) ) . ' – ' . wp_date( 'd/m/Y', strtotime( $f['den'] . ' 12:00' ) ) ) . ') · ' . esc_html( $ghi ) . '</p>';
				$canh = $trung ? '<p class="rtptl-canh">⚠ Đã có giá riêng trùng khoảng ngày này ở: ' . esc_html( implode( ', ', array_keys( $trung ) ) ) . '. Giá mới sẽ được ưu tiên trong những ngày trùng.</p>' : '';
				if ( 'ap' === $lam ) {
					rooty_ptl_ghi_nk( $sua ? 'Sửa' : 'Áp', $ghi, str_replace( '-', '', $f['tu'] ), str_replace( '-', '', $f['den'] ), implode( ', ', array_merge( array_map( function ( $id ) use ( $ve ) { return $ve[ $id ]; }, $f['ve'] ), $them['ten'] ) ), $so_goi );
					$da_sua = (bool) $sua;
					$sua    = '';
					$bao    = '<div class="notice notice-success"><p>Đã ' . ( $da_sua ? 'sửa đợt và áp' : 'áp' ) . ' giá cho ' . (int) $so_goi . ' gói, đã xoá cache trang vé / tour. Bản dịch tự lấy giá theo bản tiếng Việt.</p></div>';
					$xem = '<h2>Đã áp</h2>' . $tom . $dau . $bang . '</tbody></table>';
				} else {
					$xem = '<h2>Xem trước — chưa lưu</h2>' . $tom . ( $sua ? '<p class="rtptl-canh">Áp sẽ thay đợt cũ «' . esc_html( explode( '|', $sua . '||' )[2] ) . '».</p>' : '' ) . $canh . $dau . $bang . '</tbody></table>'
						. '<p><button class="button button-primary" name="lam" value="ap">' . ( $sua ? 'Lưu sửa đợt' : 'Áp giá này' ) . ' cho ' . (int) $so_goi . ' gói</button></p>';
				}
			}
		}
	}
	// Các đợt đang có (gom theo từ ngày / đến ngày / ghi chú)
	$dot = array();
	foreach ( array_keys( $ve ) as $pid ) {
		foreach ( (array) get_field( 'field_rtvtq_goi', $pid, false ) as $r ) {
			foreach ( rooty_ptl_lich( $r ) as $x ) {
				$k = ( $x['field_rtvtq_l_tu'] ?? '' ) . '|' . ( $x['field_rtvtq_l_den'] ?? '' ) . '|' . ( $x['field_rtvtq_l_ghi'] ?? '' );
				$dot[ $k ][ $ve[ $pid ] ] = true;
			}
		}
	}
	$dot  = apply_filters( 'rooty_ptl_dot', $dot ); // đợt của tour trong ngày (snippet tour #88097)
	$ngay = function ( $s ) {
		return 8 === strlen( (string) $s ) ? substr( $s, 6, 2 ) . '/' . substr( $s, 4, 2 ) . '/' . substr( $s, 0, 4 ) : 'trở đi';
	};
	$nk = array_reverse( (array) get_option( 'rooty_ptl_nhat_ky', array() ) );
	?>
<div class="wrap rtptl">
	<h1>Phụ thu lễ Tết — vé tham quan + tour trong ngày</h1>
	<p>Tăng / giảm giá cho nhiều vé trong một khoảng ngày (Giáng sinh, Tết…). Giá ghi vào «Giá theo lịch» của từng gói: khách chọn ngày đó thấy và thanh toán đúng giá mới; hết khoảng ngày giá tự về giá thường. Chỉ nhập bản tiếng Việt, bản dịch tự lấy theo.</p>
	<?php echo $bao; // phpcs:ignore ?>
	<form method="post">
		<?php wp_nonce_field( 'rooty_ptl' ); ?>
		<table class="form-table"><tbody>
			<tr><th>Vé áp dụng</th><td>
				<label><input type="checkbox" class="rtptl-all" <?php checked( count( $f['ve'] ) === count( $ve ) ); ?>> <b>Chọn tất cả</b></label><br>
				<?php foreach ( $ve as $id => $ten ) : ?>
				<label class="rtptl-ve"><input type="checkbox" name="ve[]" value="<?php echo (int) $id; ?>" <?php checked( in_array( $id, $f['ve'], true ) ); ?>> <?php echo esc_html( $ten ); ?></label>
				<?php endforeach; ?>
				<?php do_action( 'rooty_ptl_chon', $chon_tour ); // tour trong ngày (snippet tour #88097) ?>
			</td></tr>
			<tr><th>Khoảng ngày</th><td>Từ <input type="date" name="tu" value="<?php echo esc_attr( $f['tu'] ); ?>" required> đến <input type="date" name="den" value="<?php echo esc_attr( $f['den'] ); ?>" required> <span class="description">tính cả ngày đầu và ngày cuối</span></td></tr>
			<tr><th>Mức điều chỉnh</th><td>
				<select name="kieu"><option value="pt" <?php selected( $f['kieu'], 'pt' ); ?>>Theo %</option><option value="tien" <?php selected( $f['kieu'], 'tien' ); ?>>Cộng / trừ số tiền mỗi khách (đ)</option></select>
				<input type="number" name="muc" value="<?php echo (int) $f['muc']; ?>" step="1" style="width:130px" required>
				<p class="description">vd 20 = tăng 20% · -10 = giảm 10% · 100000 = cộng 100.000 đ/khách. Làm tròn đến 1.000 đ.</p></td></tr>
			<tr><th>Tên đợt / ghi chú</th><td><input type="text" name="ghi" value="<?php echo esc_attr( $f['ghi'] ); ?>" class="regular-text" placeholder="vd: Tết Âm lịch 2027"></td></tr>
		</tbody></table>
		<?php if ( $sua ) : ?><input type="hidden" name="sua" value="<?php echo esc_attr( $sua ); ?>"><?php endif; ?>
		<p><button class="button" name="lam" value="xem">Xem trước giá</button><?php if ( $sua ) : ?> <a class="button-link" href="<?php echo esc_url( admin_url( 'edit.php?post_type=product&page=rooty-phu-thu-le' ) ); ?>">Huỷ sửa</a><?php endif; ?></p>
		<?php echo $xem; // phpcs:ignore ?>
	</form>
	<h2>Các đợt giá đang có</h2>
	<?php if ( ! $dot ) : ?><p>Chưa có đợt nào.</p><?php else : ?>
	<table class="widefat striped"><thead><tr><th>Khoảng ngày</th><th>Ghi chú</th><th>Vé / tour</th><th></th></tr></thead><tbody>
		<?php foreach ( $dot as $k => $ds ) : $p = array_pad( explode( '|', $k, 3 ), 3, '' ); ?>
		<tr><td><?php echo esc_html( $ngay( $p[0] ) . ' – ' . $ngay( $p[1] ) ); ?></td><td><?php echo esc_html( $p[2] ); ?></td><td><?php echo esc_html( implode( ', ', array_keys( $ds ) ) ); ?></td>
			<td style="white-space:nowrap"><form method="post" style="display:inline"><?php wp_nonce_field( 'rooty_ptl' ); ?><input type="hidden" name="dot" value="<?php echo esc_attr( $k ); ?>"><button class="button-link" name="lam" value="sua_mo">Sửa</button></form>
				· <form method="post" style="display:inline" onsubmit="return confirm('Xoá đợt này ở mọi vé / tour? Các ngày đó về giá thường.');"><?php wp_nonce_field( 'rooty_ptl' ); ?><input type="hidden" name="dot" value="<?php echo esc_attr( $k ); ?>"><button class="button-link-delete" name="lam" value="go">Xoá</button></form></td></tr>
		<?php endforeach; ?>
	</tbody></table>
	<?php endif; ?>
	<h2>Nhật ký</h2>
	<?php if ( ! $nk ) : ?><p>Chưa có thao tác.</p><?php else : ?>
	<table class="widefat striped"><thead><tr><th>Lúc</th><th>Người</th><th>Thao tác</th><th>Đợt</th><th>Khoảng ngày</th><th>Vé</th><th>Số gói / dòng</th></tr></thead><tbody>
		<?php foreach ( array_slice( $nk, 0, 50 ) as $x ) : ?>
		<tr><td><?php echo esc_html( $x['luc'] ); ?></td><td><?php echo esc_html( $x['ai'] ); ?></td><td><?php echo esc_html( $x['lam'] ); ?></td><td><?php echo esc_html( $x['ghi'] ); ?></td>
			<td><?php echo esc_html( $ngay( $x['tu'] ) . ' – ' . $ngay( $x['den'] ) ); ?></td><td><?php echo esc_html( $x['ve'] ); ?></td><td><?php echo (int) $x['so']; ?></td></tr>
		<?php endforeach; ?>
	</tbody></table>
	<?php endif; ?>
</div>
<style>.rtptl .rtptl-ve{display:inline-block;min-width:320px;margin:4px 12px 4px 0}.rtptl .rtptl-canh{background:#fdf8e7;border-left:4px solid #fcd34d;padding:8px 12px}.rtptl td b{color:#266862}</style>
<script>(function(){var a=document.querySelector('.rtptl-all');if(a)a.addEventListener('change',function(){var c=this.checked;document.querySelectorAll('.rtptl-ve input').forEach(function(i){i.checked=c;});});})();</script>
	<?php
}
