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
