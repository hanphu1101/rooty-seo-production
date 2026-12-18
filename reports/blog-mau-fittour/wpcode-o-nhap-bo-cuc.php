<?php
/**
 * Rooty · Ô nhập «Bố cục bài viết» (ACF PRO) dưới khung soạn bài.
 *
 * Chỉ thêm ô nhập trong admin, không đổi giao diện bài. Giao diện mới (WPCode #87605, chế độ thử ?giao_dien=moi)
 * đọc các ô này; bài để trống thì giữ cách hiển thị tự động như cũ.
 * Bản mẫu nhập chạy trên máy: reports/blog-mau-fittour/cau-truc-nhap/index.html.
 *
 * WPCode: PHP Snippet · Run Everywhere.
 */
add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	$dong = function ( $k, $nhan_ic = 'Biểu tượng' ) {
		return array(
			array( 'key' => $k . '_ic', 'name' => 'ic', 'label' => $nhan_ic, 'type' => 'text', 'wrapper' => array( 'width' => 12 ), 'placeholder' => '📍' ),
			array( 'key' => $k . '_nhan', 'name' => 'nhan', 'label' => 'Nhãn (có thể trống)', 'type' => 'text', 'wrapper' => array( 'width' => 30 ) ),
			array( 'key' => $k . '_nd', 'name' => 'nd', 'label' => 'Nội dung', 'type' => 'text', 'wrapper' => array( 'width' => 58 ) ),
		);
	};
	$khi = function ( $field, $value ) {
		return array( array( array( 'field' => $field, 'operator' => '==', 'value' => $value ) ) );
	};
	acf_add_local_field_group( array(
		'key'      => 'group_rooty_bocuc',
		'title'    => 'Bố cục bài viết (giao diện mới)',
		'location' => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'post' ) ) ),
		'position' => 'normal',
		'style'    => 'default',
		'menu_order' => 0,
		'fields'   => array(
			array( 'key' => 'field_rbc_t1', 'label' => 'Dạng bài & đầu bài', 'type' => 'tab', 'placement' => 'top' ),
			array( 'key' => 'field_rbc_dang', 'name' => 'bc_dang', 'label' => 'Dạng bài', 'type' => 'radio', 'layout' => 'horizontal', 'default_value' => 'tudong',
				'instructions' => 'Chọn dạng là các tab sau tự điền khối mặc định (đổi lại được). «Tự động» = hiển thị như hiện giờ.',
				'choices' => array( 'tudong' => 'Tự động', 'diadiem' => 'Địa điểm / tour', 'camnang' => 'Cẩm nang', 'lichtrinh' => 'Lịch trình', 'amthuc' => 'Ẩm thực', 'tintuc' => 'Tin tức', 'thuong' => 'Bài thường' ) ),
			array( 'key' => 'field_rbc_dau', 'name' => 'bc_dau', 'label' => 'Kiểu đầu bài', 'type' => 'radio', 'layout' => 'horizontal', 'default_value' => 'anh',
				'choices' => array( 'anh' => 'Ảnh nền lớn, chữ trắng đè lên', 'gon' => 'Gọn: chữ trên nền trắng, ảnh đại diện nằm dưới' ) ),
			array( 'key' => 'field_rbc_sapo', 'name' => 'bc_sapo', 'label' => 'Sapo vàng', 'type' => 'text', 'instructions' => '1 câu ngắn dưới tiêu đề. Để trống thì ẩn.' ),
			array( 'key' => 'field_rbc_ghichu1', 'label' => 'Lấy tự động', 'type' => 'message',
				'message' => 'Đoạn mở đầu = ô <b>Tóm tắt (Excerpt)</b> · ảnh đầu bài = <b>Ảnh đại diện</b> · dòng #thẻ cuối bài = ô <b>Thẻ (Tags)</b> · tác giả, ngày, lượt xem, mục lục: tự lấy từ bài.' ),

			array( 'key' => 'field_rbc_t2', 'label' => 'Thẻ nhanh', 'type' => 'tab' ),
			array( 'key' => 'field_rbc_nhanh', 'name' => 'bc_nhanh', 'label' => 'Thẻ nhanh dưới đầu bài (0–4)', 'type' => 'repeater', 'max' => 4, 'layout' => 'table', 'button_label' => 'Thêm thẻ',
				'instructions' => 'VD: 📍 | Khu vực | Quần đảo An Thới. Số liệu phải có nguồn trong bài.', 'sub_fields' => $dong( 'field_rbc_nh' ) ),

			array( 'key' => 'field_rbc_t3', 'label' => 'Cột phải', 'type' => 'tab' ),
			array( 'key' => 'field_rbc_kp_tieude', 'name' => 'bc_kp_tieude', 'label' => 'Tiêu đề khối đầu cột phải', 'type' => 'text', 'placeholder' => 'VD: Thông số tour 4 đảo · Thông tin hữu ích' ),
			array( 'key' => 'field_rbc_kp_kieu', 'name' => 'bc_kp_kieu', 'label' => 'Kiểu hiển thị', 'type' => 'radio', 'layout' => 'horizontal', 'default_value' => 'thongso',
				'choices' => array( 'thongso' => 'Danh sách ✓ «Nhãn: nội dung»', 'huuich' => 'Thẻ biểu tượng + nhãn + giá trị' ) ),
			array( 'key' => 'field_rbc_kp', 'name' => 'bc_kp', 'label' => 'Các dòng', 'type' => 'repeater', 'layout' => 'table', 'button_label' => 'Thêm dòng',
				'instructions' => 'Để trống thì không hiện khối này.', 'sub_fields' => $dong( 'field_rbc_kpd' ) ),
			array( 'key' => 'field_rbc_tgnho', 'name' => 'bc_tgnho', 'label' => 'Thẻ tác giả nhỏ ở cột phải', 'type' => 'true_false', 'ui' => 1, 'default_value' => 0 ),

			array( 'key' => 'field_rbc_t4', 'label' => 'Tour & bài liên quan', 'type' => 'tab' ),
			array( 'key' => 'field_rbc_tour', 'name' => 'bc_tour', 'label' => 'Thẻ tour cột phải', 'type' => 'radio', 'layout' => 'horizontal', 'default_value' => 'tudong',
				'choices' => array( 'tudong' => 'Tự lấy hộp tour đầu tiên trong bài', 'chon' => 'Chọn tour', 'an' => 'Không hiện' ) ),
			array( 'key' => 'field_rbc_tour_sp', 'name' => 'bc_tour_sp', 'label' => 'Tour', 'type' => 'post_object', 'post_type' => array( 'product' ), 'return_format' => 'id', 'allow_null' => 1, 'ui' => 1,
				'instructions' => 'Tên, giá, link lấy từ trang sản phẩm — không gõ tay.', 'conditional_logic' => $khi( 'field_rbc_tour', 'chon' ) ),
			array( 'key' => 'field_rbc_lq', 'name' => 'bc_lq', 'label' => 'Bài liên quan', 'type' => 'radio', 'layout' => 'horizontal', 'default_value' => 'cungcm',
				'choices' => array( 'cungcm' => 'Tự động: 4 bài cùng chuyên mục', 'chon' => 'Chọn tay' ) ),
			array( 'key' => 'field_rbc_lq_ds', 'name' => 'bc_lq_ds', 'label' => 'Chọn bài (tối đa 4)', 'type' => 'relationship', 'post_type' => array( 'post' ), 'filters' => array( 'search', 'taxonomy' ), 'max' => 4, 'return_format' => 'id',
				'conditional_logic' => $khi( 'field_rbc_lq', 'chon' ) ),
			array( 'key' => 'field_rbc_lq_tieude', 'name' => 'bc_lq_tieude', 'label' => 'Tiêu đề khối bài liên quan', 'type' => 'text', 'placeholder' => 'Để trống = «Cùng chuyên mục». VD: Cẩm nang Nam đảo liên quan' ),

			array( 'key' => 'field_rbc_t5', 'label' => 'Hỏi đáp & nguồn', 'type' => 'tab' ),
			array( 'key' => 'field_rbc_hoi', 'name' => 'bc_hoi', 'label' => 'Câu hỏi thường gặp', 'type' => 'repeater', 'layout' => 'block', 'button_label' => 'Thêm câu hỏi',
				'instructions' => 'Để trống thì ẩn. Trả lời chỉ dùng thông tin đã có trong bài hoặc có nguồn. Hiện ở cuối bài và trong mục lục.',
				'sub_fields' => array(
					array( 'key' => 'field_rbc_hoi_q', 'name' => 'q', 'label' => 'Câu hỏi', 'type' => 'text' ),
					array( 'key' => 'field_rbc_hoi_a', 'name' => 'a', 'label' => 'Trả lời', 'type' => 'textarea', 'rows' => 2, 'new_lines' => '' ),
				) ),
			// Nguồn có link + nhóm (chị Hân 18/12/2026): mỗi dòng = tên nguồn (+ tháng/năm) · link (không bắt buộc) · nhóm (không bắt buộc).
			// Các dòng liền nhau cùng «Nhóm» hiện dưới một tiêu đề nhỏ; dòng có link thì tên nguồn thành chữ bấm được. Dòng cũ chỉ có tên vẫn hiện như trước.
			array( 'key' => 'field_rbc_nguon', 'name' => 'bc_nguon', 'label' => 'Nguồn & thời điểm số liệu', 'type' => 'repeater', 'layout' => 'table', 'button_label' => 'Thêm nguồn',
				'instructions' => 'Mỗi dòng một nguồn. VD: Tên «Trang sản phẩm Rooty Trip — giá tour 4 đảo, tháng 11/2026», Link «https://rootytrip.com/san-pham/…». Nhóm để trống nếu không cần chia mục (VD nhóm: «Cơ quan quản lý», «Thông tin cập nhật chính sách»).',
				'sub_fields' => array(
					array( 'key' => 'field_rbc_nguon_t', 'name' => 't', 'label' => 'Nguồn + tháng/năm', 'type' => 'text', 'wrapper' => array( 'width' => '45' ) ),
					array( 'key' => 'field_rbc_nguon_url', 'name' => 'url', 'label' => 'Link (không bắt buộc)', 'type' => 'url', 'placeholder' => 'https://…', 'wrapper' => array( 'width' => '35' ) ),
					array( 'key' => 'field_rbc_nguon_nhom', 'name' => 'nhom', 'label' => 'Nhóm (không bắt buộc)', 'type' => 'text', 'placeholder' => 'VD: Cơ quan quản lý', 'wrapper' => array( 'width' => '20' ) ),
				) ),
			array( 'key' => 'field_rbc_nguon_pham_vi', 'name' => 'bc_nguon_pham_vi', 'label' => 'Phạm vi áp dụng (không bắt buộc)', 'type' => 'textarea', 'rows' => 2, 'new_lines' => '',
				'instructions' => 'Hiện chữ nghiêng cuối mục nguồn, VD: «Bài viết hướng đến khách đi tour trong ngày. Ngày rà soát: 17/12/2026. Giá có thể thay đổi…». Để trống thì ẩn.' ),

			array( 'key' => 'field_rbc_t6', 'label' => 'Cuối bài', 'type' => 'tab' ),
			array( 'key' => 'field_rbc_chuoi', 'name' => 'bc_chuoi', 'label' => 'Hộp chuỗi cẩm nang cuối bài', 'type' => 'radio', 'layout' => 'horizontal', 'default_value' => 'cungcm',
				'instructions' => 'Tự lấy tên + link chuyên mục chính của bài.', 'choices' => array( 'cungcm' => 'Tự động theo chuyên mục', 'an' => 'Không hiện' ) ),
		),
	) );
} );

// Chọn «Dạng bài» → điền khối mặc định (như bản mẫu nhập). Tiêu đề khối cột phải chỉ điền khi đang trống.
add_action( 'acf/input/admin_footer', function () {
	if ( 'post' !== get_post_type() ) {
		return;
	}
	?>
<script>
(function($){
	var M={diadiem:['anh','thongso','','chon'],camnang:['anh','huuich','Thông tin hữu ích','an'],lichtrinh:['anh','thongso','Thông tin lịch trình','chon'],
		amthuc:['anh','huuich','Thông tin hữu ích','an'],tintuc:['gon','thongso','Thông tin sự kiện','tudong'],thuong:['gon','thongso','','tudong']};
	function radio(k,v){$('.acf-field[data-key="'+k+'"] input[value="'+v+'"]').prop('checked',true).trigger('change');}
	$(document).on('change','.acf-field[data-key="field_rbc_dang"] input',function(){
		var m=M[this.value];if(!m)return;
		radio('field_rbc_dau',m[0]);radio('field_rbc_kp_kieu',m[1]);radio('field_rbc_tour',m[3]);
		var t=$('.acf-field[data-key="field_rbc_kp_tieude"] input');if(m[2]&&!t.val())t.val(m[2]).trigger('change');
	});
})(jQuery);
</script>
	<?php
} );
