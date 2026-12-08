<?php
/**
 * Rooty · Nạp nội dung vé tham quan (WPCode PHP · Admin Only). Dựng bằng wp/build.py.
 */
/* ---------- Nạp nội dung mẫu vào ô nhập (1 lần) ---------- */
add_action( 'admin_init', function () {
	if ( empty( $_GET['rooty_vtq_nap'] ) || ! current_user_can( 'manage_options' ) || ! function_exists( 'update_field' ) ) {
		return;
	}
	$ghi_de = ! empty( $_GET['ghi_de'] );
	$chi    = empty( $_GET['chi'] ) ? array() : array_map( 'trim', explode( ',', sanitize_text_field( wp_unslash( $_GET['chi'] ) ) ) ); // vd &chi=558:noi_bat,1524
	$data   = json_decode( <<<'RTVTQ'
[
 {
  "id": 558,
  "fields": {
   "field_rtvtq_the_tieu_de": "Cáp treo Hòn Thơm khứ hồi",
   "field_rtvtq_the_anh": 87656,
   "field_rtvtq_khu_vuc": [
    "nam"
   ],
   "field_rtvtq_thoi_gian": "1/2 ngày",
   "field_rtvtq_the_loai": "Cáp treo & công viên nước",
   "field_rtvtq_the_goc": "Bán chạy",
   "field_rtvtq_the_nhan": "Tặng vé Cầu Hôn\nGồm Aquatopia và Exotica Park\nTặng 1 đồ uống",
   "field_rtvtq_the_tick": "Cáp treo 3 chuyến mỗi ngày, 15–30 phút mỗi chiều",
   "field_rtvtq_gia_tu": 850000,
   "field_rtvtq_tim": "Vé cáp treo Hòn Thơm Sun World Aquatopia Exotica",
   "field_rtvtq_gallery": [
    87650,
    87656,
    87662,
    87668,
    87674,
    87680,
    87686
   ],
   "field_rtvtq_noi_bat": "**Ngắm biển An Thới từ cabin cáp treo** chạy giữa Ga Ánh Dương và đảo Hòn Thơm, mỗi chiều khoảng 15–30 phút.\n**Vui chơi công viên nước Aquatopia và Exotica Park** trên đảo Hòn Thơm, đã gồm trong vé.\n**Tặng vé Cầu Hôn** ở Sunset Town và **1 phần bia Sun KraftBeer** hoặc 1 đồ uống khác.\n**Nhận mã QR qua email** sau khi thanh toán, quét mã tại cổng Ga Ánh Dương, không cần in vé.",
   "field_rtvtq_diem": "4,9/5",
   "field_rtvtq_diem_chu": "610 đánh giá Tripadvisor",
   "field_rtvtq_dia_diem": "Ga Ánh Dương, An Thới, Phú Quốc",
   "field_rtvtq_tra_loi": "<p>Vé cáp treo Hòn Thơm 2 chiều giá 850.000 đ người lớn và 700.000 đ trẻ em (cao 1 m đến dưới 1,4 m), trẻ dưới 1 m miễn phí. Vé gồm cáp treo từ Ga Ánh Dương (An Thới) ra đảo Hòn Thơm và về, vé vào công viên nước Aquatopia, Exotica Park, tặng vé Cầu Hôn và 1 đồ uống.</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "⏱️",
     "nhan": "Thời gian",
     "gia_tri": "1/2 ngày"
    },
    {
     "icon": "🎫",
     "nhan": "Vé QR",
     "gia_tri": "Nhận qua email, quét tại cổng"
    },
    {
     "icon": "📏",
     "nhan": "Quy định trẻ em",
     "gia_tri": "Dưới 1 m miễn phí · 1 m – dưới 1,4 m vé trẻ em"
    },
    {
     "icon": "🚡",
     "nhan": "Lịch cáp treo",
     "gia_tri": "3 chuyến/ngày, 15–30 phút mỗi chiều"
    }
   ],
   "field_rtvtq_goi": [
    {
     "ten_goi": "Vé cáp treo 2 chiều",
     "tieu_de": "Vé cáp treo Hòn Thơm 2 chiều",
     "nhan": "Chọn nhiều nhất",
     "mo_ta": "Cáp treo khứ hồi + Aquatopia + Exotica Park + tặng vé Cầu Hôn và 1 đồ uống.",
     "anh": 87650,
     "gia_cao_tuoi": "",
     "bao_gom": "<ul>\n<li>Cáp treo 2 chiều Ga Ánh Dương – Hòn Thơm</li>\n<li>Vé vào công viên nước Aquatopia và Exotica Park</li>\n<li>Tặng vé Cầu Hôn và 1 phần bia Sun KraftBeer hoặc 1 đồ uống khác</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Buffet trưa nhà hàng Mango</li>\n<li>Xe đến Ga Ánh Dương và di chuyển trên đảo</li>\n<li>Ăn uống, chi phí cá nhân khác</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Quét mã tại cổng Ga Ánh Dương, chọn chuyến 09:30–11:30 hoặc 13:30–14:00</li>\n<li>Giữ mã để quét ở lượt về từ ga Hòn Thơm</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Vé cáp treo 2 chiều và Buffet trưa",
     "tieu_de": "Combo cáp treo Hòn Thơm 2 chiều + buffet Mango",
     "nhan": "Rẻ hơn mua lẻ 90.000 đ",
     "mo_ta": "Cáp treo khứ hồi + Aquatopia + Exotica Park + buffet trưa Mango 11:00–14:30 + tặng vé Cầu Hôn.",
     "anh": 87686,
     "gia_cao_tuoi": "",
     "bao_gom": "<ul>\n<li>Cáp treo 2 chiều Ga Ánh Dương – Hòn Thơm</li>\n<li>Vé vào Aquatopia và Exotica Park</li>\n<li>Buffet trưa nhà hàng Mango (11:00–14:30)</li>\n<li>Tặng vé Cầu Hôn và 1 phần bia Sun KraftBeer hoặc 1 đồ uống khác</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Xe đến Ga Ánh Dương và di chuyển trên đảo</li>\n<li>Đồ uống gọi thêm, chi phí cá nhân khác</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Quét mã tại cổng Ga Ánh Dương; nên đi chuyến sáng 09:30–11:30 để kịp buffet</li>\n<li>Đưa mã tại nhà hàng Mango, giữ mã để quét lượt về</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Combo vé Hòn Thơm 1 chiều + Buffet Mango",
     "tieu_de": "Combo cáp treo Hòn Thơm 1 chiều + buffet Mango",
     "nhan": "Cho khách đi tour cano",
     "mo_ta": "Cáp treo 1 chiều + Aquatopia + Exotica Park + buffet trưa Mango + tặng vé Cầu Hôn.",
     "anh": 87680,
     "gia_cao_tuoi": "",
     "bao_gom": "<ul>\n<li>Cáp treo 1 chiều từ đảo Hòn Thơm về Ga Ánh Dương</li>\n<li>Vé vào Aquatopia và Exotica Park</li>\n<li>Buffet trưa nhà hàng Mango (11:00–14:30)</li>\n<li>Tặng vé Cầu Hôn và 1 phần bia Sun KraftBeer hoặc 1 đồ uống khác</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Cano hoặc phương tiện ra đảo Hòn Thơm</li>\n<li>Đồ uống gọi thêm, chi phí cá nhân khác</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Đưa mã tại nhà hàng Mango trên đảo (11:00–14:30)</li>\n<li>Quét mã tại ga Hòn Thơm, về đất liền chuyến 15:30–17:30</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Vé Buffet trưa nhà hàng Mango (Hòn Thơm, 11:00–14:30)",
     "tieu_de": "Vé buffet trưa nhà hàng Mango (Hòn Thơm)",
     "nhan": "Chỉ buffet",
     "mo_ta": "Buffet trưa trên đảo Hòn Thơm, phục vụ 11:00–14:30. Không gồm cáp treo và vé vui chơi.",
     "anh": 87662,
     "gia_cao_tuoi": "",
     "bao_gom": "<ul>\n<li>1 suất buffet trưa nhà hàng Mango (11:00–14:30)</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Cáp treo Hòn Thơm</li>\n<li>Vé vào Aquatopia và Exotica Park</li>\n<li>Đồ uống gọi thêm</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Dành cho khách đã có vé cáp treo hoặc đã ra đảo bằng cano</li>\n<li>Đưa mã QR tại nhà hàng Mango trong giờ 11:00–14:30</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "Giá niêm yết theo bảng giá Sun World: cáp treo áp dụng từ 01/01/2026, buffet Mango lẻ từ 13/11/2026. Giờ vận hành và quy định theo trang sản phẩm rootytrip.com, đối chiếu 04/12/2026.",
   "field_rtvtq_faq": [
    {
     "hoi": "Vé cáp treo Hòn Thơm bao nhiêu tiền?",
     "dap": "Vé cáp treo Hòn Thơm 2 chiều giá 850.000 đ người lớn và 700.000 đ trẻ em cao 1 m đến dưới 1,4 m (bảng giá Sun World áp dụng từ 01/01/2026). Combo 2 chiều kèm buffet trưa Mango giá 1.150.000 đ người lớn, 900.000 đ trẻ em."
    },
    {
     "hoi": "Vé cáp treo Hòn Thơm có gồm công viên nước Aquatopia không?",
     "dap": "Có. Cả 3 gói có cáp treo đều gồm vé vào công viên nước Aquatopia và Exotica Park trên đảo Hòn Thơm. Riêng vé buffet Mango lẻ chỉ có bữa trưa, không gồm cáp treo hay vé vui chơi."
    },
    {
     "hoi": "Cáp treo Hòn Thơm chạy mấy chuyến mỗi ngày?",
     "dap": "Cáp treo Hòn Thơm chạy 3 chuyến mỗi ngày giữa Ga Ánh Dương (An Thới) và đảo Hòn Thơm: chuyến sáng 09:30–11:30, chuyến trưa 13:30–14:00 và chuyến chiều 15:30–17:30. Mỗi chiều đi khoảng 15–30 phút."
    },
    {
     "hoi": "Vé cáp treo Hòn Thơm có hoàn, huỷ hoặc đổi ngày được không?",
     "dap": "Không. Sau khi thanh toán, vé cáp treo Hòn Thơm không đổi loại vé hay ngày sử dụng và huỷ tính phí 100%. Nếu Sun World huỷ vì bất khả kháng như thời tiết hoặc sự cố, bạn được chọn ngày khác hoặc yêu cầu hoàn tiền."
    },
    {
     "hoi": "Nên đi chuyến cáp treo Hòn Thơm nào?",
     "dap": "Đi chuyến sáng (09:30–11:30) để có đủ thời gian chơi Aquatopia, Exotica Park và ăn trưa, rồi về chuyến chiều (15:30–17:30). Vé Cầu Hôn tặng kèm dùng được trước 17:30 hoặc sau 20:15, nên muốn lên cầu trong ngày thì về chuyến chiều sớm."
    },
    {
     "hoi": "Ga cáp treo Hòn Thơm ở đâu?",
     "dap": "Ga đi của cáp treo Hòn Thơm là Ga Ánh Dương ở An Thới, Nam đảo Phú Quốc, thuộc khu Sunset Town. Vé không gồm xe đưa đón đến ga."
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>Cáp treo</strong> 3 chuyến mỗi ngày: sáng 09:30–11:30, trưa 13:30–14:00, chiều 15:30–17:30; mỗi chiều khoảng 15–30 phút.</li>\n<li><strong>Trên đảo:</strong> Aquatopia 10:00–16:45, Exotica Park 09:30–16:45, bãi biển 09:30–16:00, buffet Mango 11:00–14:30.</li>\n<li><strong>Vé Cầu Hôn</strong> (Sunset Town) vào từ 07:00 đến trước 17:30 hoặc sau 20:15.</li>\n<li><strong>Không mang lên cabin:</strong> hành lý dài hơn 80 cm hoặc nặng hơn 30 kg, động vật, hàng cấm, vũ khí, thực phẩm nặng mùi hoặc đông lạnh, hoá chất, chất dễ cháy nổ.</li>\n<li><strong>Buffet Mango</strong> phục vụ 11:00–14:30 trên đảo Hòn Thơm.</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>Trẻ em:</strong> dưới 1 m miễn phí; 1 m – dưới 1,4 m vé trẻ em; từ 1,4 m vé người lớn.</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>Hoàn, huỷ, đổi ngày:</strong> thanh toán 100% khi đặt; sau khi thanh toán không đổi loại vé hay ngày; huỷ tính phí 100%; thanh toán lỗi hoàn 100%. Nếu Sun World huỷ vì bất khả kháng (thời tiết, sự cố), bạn được chọn ngày khác hoặc yêu cầu hoàn tiền.</li>\n</ul>"
  }
 },
 {
  "id": 1524,
  "fields": {
   "field_rtvtq_the_tieu_de": "VinWonders Phú Quốc",
   "field_rtvtq_the_anh": 87692,
   "field_rtvtq_khu_vuc": [
    "bac"
   ],
   "field_rtvtq_thoi_gian": "1 ngày",
   "field_rtvtq_the_loai": "Công viên chủ đề",
   "field_rtvtq_the_goc": "Hợp gia đình",
   "field_rtvtq_the_nhan": "Tặng vé Bảo Tàng Gấu\nCó combo VinWonders + Safari 1 ngày",
   "field_rtvtq_the_tick": "Mở cửa 09:00–21:00, nhận khách đến 19:00",
   "field_rtvtq_gia_tu": 1050000,
   "field_rtvtq_tim": "Vé VinWonders Phú Quốc công viên chủ đề",
   "field_rtvtq_gallery": [
    87692,
    87723,
    87729,
    87735
   ],
   "field_rtvtq_noi_bat": "**Hơn 100 trò chơi** từ nhẹ nhàng đến cảm giác mạnh, chia trong 6 phân khu.\n**Cung điện Hải Vương**: thủy cung hình rùa, có màn nàng tiên cá lúc 11:00 và 14:00.\n**Công viên nước** nhiều đường trượt ống, đã gồm trong vé.\n**Show thực cảnh Once** lúc 19:00–19:20 mỗi tối.\n**Tặng vé Bảo Tàng Gấu** ở Grand World khi mua vé VinWonders lẻ.",
   "field_rtvtq_diem": "4,9/5",
   "field_rtvtq_diem_chu": "610 đánh giá Tripadvisor",
   "field_rtvtq_dia_diem": "Bãi Dài, Gành Dầu, Bắc đảo Phú Quốc",
   "field_rtvtq_tra_loi": "<p>Vé VinWonders Phú Quốc giá 1.050.000 đ người lớn, 800.000 đ trẻ em cao 1 m đến dưới 1,4 m và người cao tuổi từ 60 tuổi; trẻ dưới 1 m miễn phí. Vé gồm vào cổng các phân khu trò chơi, công viên nước và show Once, tặng vé Bảo Tàng Gấu ở Grand World. VinWonders mở 09:00–21:00, nhận khách đến 19:00.</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "⏱️",
     "nhan": "Giờ mở cửa",
     "gia_tri": "09:00–21:00, nhận khách đến 19:00"
    },
    {
     "icon": "🎫",
     "nhan": "Vé QR",
     "gia_tri": "Nhận qua email, quét tại cổng"
    },
    {
     "icon": "📏",
     "nhan": "Trẻ em, cao tuổi",
     "gia_tri": "Dưới 1 m miễn phí · từ 60 tuổi vé cao tuổi"
    },
    {
     "icon": "🎭",
     "nhan": "Show Once",
     "gia_tri": "19:00–19:20 mỗi tối"
    }
   ],
   "field_rtvtq_nhan_ct": "Người cao tuổi (từ 60 tuổi)",
   "field_rtvtq_goi": [
    {
     "ten_goi": "Vé VinWonders Phú Quốc",
     "tieu_de": "Vé VinWonders Phú Quốc 1 ngày",
     "nhan": "Tặng vé Bảo Tàng Gấu",
     "mo_ta": "Vào cổng VinWonders: các phân khu trò chơi, công viên nước, thủy cung và show Once.",
     "anh": 87729,
     "gia_cao_tuoi": 800000,
     "bao_gom": "<ul>\n<li>Vé vào cổng VinWonders Phú Quốc trong ngày đã chọn</li>\n<li>Trò chơi trong các phân khu và công viên nước</li>\n<li>Xem show thực cảnh Once (19:00–19:20)</li>\n<li>Tặng 1 vé Bảo Tàng Gấu ở Grand World</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Di chuyển đến VinWonders</li>\n<li>Ăn uống</li>\n<li>Xe điện nội khu (80.000–100.000 đ/khách), thuê xe đẩy, dù và chi phí cá nhân khác</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Quét mã tại cổng VinWonders trong ngày đã chọn, trước 19:00</li>\n<li>Khách cao tuổi mang CCCD hoặc hộ chiếu</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Combo VinWonders + Safari 1 ngày",
     "tieu_de": "Combo VinWonders + Vinpearl Safari 1 ngày",
     "nhan": "Hai công viên trong 1 ngày",
     "mo_ta": "Vinpearl Safari buổi sáng và VinWonders buổi chiều, dùng trong cùng một ngày.",
     "anh": 87723,
     "gia_cao_tuoi": 1100000,
     "bao_gom": "<ul>\n<li>Vé vào cổng Vinpearl Safari</li>\n<li>Vé vào cổng VinWonders cùng ngày, gồm công viên nước và show Once</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Di chuyển đến hai công viên</li>\n<li>Ăn uống</li>\n<li>Xe điện nội khu, cho thú ăn, chụp ảnh cùng động vật</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Dùng cả hai công viên trong đúng ngày đã chọn</li>\n<li>Nên vào Safari buổi sáng (mở 09:00–16:00), sang VinWonders buổi chiều</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "Giá theo bảng giá VinWonders – Safari áp dụng từ 01/10/2026.",
   "field_rtvtq_faq": [
    {
     "hoi": "Vé VinWonders Phú Quốc bao nhiêu tiền?",
     "dap": "Vé VinWonders Phú Quốc giá 1.050.000 đ người lớn, 800.000 đ trẻ em cao 1 m đến dưới 1,4 m và người cao tuổi từ 60 tuổi, áp dụng từ 01/10/2026; trẻ dưới 1 m miễn phí. Combo VinWonders + Safari 1 ngày giá 1.500.000 đ người lớn, 1.100.000 đ trẻ em và người cao tuổi."
    },
    {
     "hoi": "VinWonders Phú Quốc mở cửa mấy giờ?",
     "dap": "VinWonders Phú Quốc mở cửa 09:00–21:00 hằng ngày và ngừng nhận khách sau 19:00. Show Once diễn 19:00–19:20, nên vào trước 19:00 nếu muốn xem."
    },
    {
     "hoi": "Vé VinWonders có gồm công viên nước không?",
     "dap": "Có. Vé VinWonders gồm các trò chơi trong phân khu, công viên nước và show Once; ăn uống, xe điện nội khu và thuê đồ tính riêng."
    },
    {
     "hoi": "Đi VinWonders và Safari trong 1 ngày có kịp không?",
     "dap": "Kịp nếu vào Vinpearl Safari buổi sáng (mở 09:00–16:00) rồi sang VinWonders buổi chiều. Combo 1 ngày dùng cả hai công viên trong đúng ngày đã chọn."
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>Giờ mở cửa VinWonders:</strong> 09:00–21:00, ngừng nhận khách sau 19:00.</li>\n<li><strong>Show Once:</strong> 19:00–19:20 tại Lâu đài Huyền bí; nàng tiên cá ở Cung điện Hải Vương 11:00 và 14:00.</li>\n<li><strong>Giờ mở cửa Safari:</strong> 09:00–16:00.</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>Trẻ em:</strong> dưới 1 m miễn phí; 1 m – dưới 1,4 m vé trẻ em; từ 1,4 m vé người lớn.</li>\n<li><strong>Người cao tuổi:</strong> từ 60 tuổi, mang CCCD hoặc hộ chiếu để xuất trình tại cổng.</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>Hoàn, huỷ, đổi ngày:</strong> không hoàn, huỷ hay đổi sau khi mua; nếu nhà điều hành huỷ vì bất khả kháng, bạn được chọn ngày khác hoặc yêu cầu hoàn tiền.</li>\n</ul>"
  }
 },
 {
  "id": 1525,
  "fields": {
   "field_rtvtq_the_tieu_de": "Vinpearl Safari Phú Quốc",
   "field_rtvtq_the_anh": 87698,
   "field_rtvtq_khu_vuc": [
    "bac"
   ],
   "field_rtvtq_thoi_gian": "1/2 ngày",
   "field_rtvtq_the_loai": "Vườn thú bán hoang dã",
   "field_rtvtq_the_goc": "Gia đình yêu thích",
   "field_rtvtq_the_nhan": "Tặng vé Bảo Tàng Gấu",
   "field_rtvtq_the_tick": "Hơn 150 loài động vật, đi xe bus vào khu thú",
   "field_rtvtq_gia_tu": 950000,
   "field_rtvtq_tim": "Vé Vinpearl Safari Phú Quốc vườn thú",
   "field_rtvtq_gallery": [
    87698,
    87741,
    87747
   ],
   "field_rtvtq_noi_bat": "**Người trong xe, thú thả tự do**: đi xe chuyên dụng vào khu bán hoang dã.\n**Show động vật và nhảy Zulu** lúc 09:20, 11:20 và 15:30.\n**Cho hươu cao cổ, voi ăn** tại chỗ (30.000 đ/phần).\n**Kid Zoo** cho bé thử làm người chăm sóc thú.\n**Tặng vé Bảo Tàng Gấu** ở Grand World khi mua vé Safari lẻ.",
   "field_rtvtq_diem": "4,9/5",
   "field_rtvtq_diem_chu": "610 đánh giá Tripadvisor",
   "field_rtvtq_dia_diem": "Gành Dầu, Bắc đảo Phú Quốc",
   "field_rtvtq_tra_loi": "<p>Vé Vinpearl Safari Phú Quốc giá 950.000 đ người lớn, 710.000 đ trẻ em cao 1 m đến dưới 1,4 m và người cao tuổi; trẻ dưới 1 m miễn phí. Vé vào cửa các điểm tham quan trong công viên và tặng vé Bảo Tàng Gấu ở Grand World. Vinpearl Safari mở cửa 09:00–16:00, nên đi buổi sáng khi trời mát.</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "⏱️",
     "nhan": "Giờ mở cửa",
     "gia_tri": "09:00–16:00"
    },
    {
     "icon": "🎫",
     "nhan": "Vé QR",
     "gia_tri": "Nhận qua email, quét tại cổng"
    },
    {
     "icon": "📏",
     "nhan": "Trẻ em, cao tuổi",
     "gia_tri": "Dưới 1 m miễn phí · từ 60 tuổi vé cao tuổi"
    },
    {
     "icon": "🦒",
     "nhan": "Show động vật",
     "gia_tri": "09:20 · 11:20 · 15:30"
    }
   ],
   "field_rtvtq_nhan_ct": "Người cao tuổi (từ 60 tuổi)",
   "field_rtvtq_goi": [
    {
     "ten_goi": "Vé Safari",
     "tieu_de": "Vé Vinpearl Safari Phú Quốc",
     "nhan": "Tặng vé Bảo Tàng Gấu",
     "mo_ta": "Vào cửa các điểm tham quan của Vinpearl Safari, gồm khu thú bán hoang dã.",
     "anh": 87741,
     "gia_cao_tuoi": 710000,
     "bao_gom": "<ul>\n<li>Vé vào cửa các điểm tham quan Vinpearl Safari</li>\n<li>Tặng 1 vé Bảo Tàng Gấu ở Grand World</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Di chuyển đến Safari</li>\n<li>Cho voi hoặc hươu cao cổ ăn (30.000 đ/phần)</li>\n<li>Chụp ảnh cùng động vật (50.000 đ/lượt), xe điện (100.000 đ/khách)</li>\n<li>Ăn uống, chi phí cá nhân khác</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Quét mã tại cổng Safari, trong giờ 09:00–16:00</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Combo Safari + VinWonders 1 ngày",
     "tieu_de": "Combo Vinpearl Safari + VinWonders 1 ngày",
     "nhan": "Hai công viên trong 1 ngày",
     "mo_ta": "Safari buổi sáng, VinWonders buổi chiều trong cùng một ngày.",
     "anh": 87723,
     "gia_cao_tuoi": 1100000,
     "bao_gom": "<ul>\n<li>Vé vào cổng Vinpearl Safari</li>\n<li>Vé vào cổng VinWonders cùng ngày, gồm công viên nước và show Once</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Di chuyển đến hai công viên</li>\n<li>Ăn uống, xe điện nội khu, cho thú ăn</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Dùng cả hai công viên trong đúng ngày đã chọn</li>\n<li>Vào Safari trước 16:00, VinWonders nhận khách đến 19:00</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Vé Safari Phú Quốc + Xe Zoo Trạm + Lối vào cổng ưu tiên tại Safari",
     "tieu_de": "Vé Safari + xe Zoo Tram + lối vào cổng ưu tiên",
     "nhan": "Đỡ đi bộ",
     "mo_ta": "Vé Safari kèm xe Zoo Tram trong công viên và lối vào cổng ưu tiên, tặng vé Bảo Tàng Gấu.",
     "anh": 87747,
     "gia_cao_tuoi": 960000,
     "bao_gom": "<ul>\n<li>Vé vào cửa các điểm tham quan Vinpearl Safari</li>\n<li>Xe Zoo Tram trong công viên</li>\n<li>Lối vào cổng ưu tiên tại Safari</li>\n<li>Tặng 1 vé Bảo Tàng Gấu ở Grand World</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Di chuyển đến Safari</li>\n<li>Cho thú ăn, chụp ảnh cùng động vật</li>\n<li>Ăn uống, chi phí cá nhân khác</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Quét mã tại lối vào ưu tiên của cổng Safari</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Vé Night Safari Phú Quốc",
     "tieu_de": "Vé Night Safari Phú Quốc",
     "nhan": "Buổi tối",
     "mo_ta": "Tham quan Vinpearl Safari vào buổi tối.",
     "anh": 87741,
     "gia_cao_tuoi": 710000,
     "bao_gom": "<ul>\n<li>Vé tham quan Night Safari Phú Quốc trong ngày đã chọn</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Di chuyển đến Safari</li>\n<li>Ăn uống, chi phí cá nhân khác</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Giờ vào Night Safari: [CẦN KIỂM CHỨNG]</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "Giá theo bảng giá VinWonders – Safari áp dụng từ 01/10/2026.",
   "field_rtvtq_faq": [
    {
     "hoi": "Vé Vinpearl Safari Phú Quốc bao nhiêu tiền?",
     "dap": "Vé Vinpearl Safari giá 950.000 đ người lớn, 710.000 đ trẻ em cao 1 m đến dưới 1,4 m và người cao tuổi, áp dụng từ 01/10/2026; trẻ dưới 1 m miễn phí. Vé kèm xe Zoo Tram và lối vào ưu tiên giá 1.200.000 đ người lớn."
    },
    {
     "hoi": "Vinpearl Safari mở cửa mấy giờ?",
     "dap": "Vinpearl Safari mở cửa 09:00–16:00 hằng ngày. Show động vật và nhảy Zulu diễn lúc 09:20, 11:20 và 15:30."
    },
    {
     "hoi": "Nên đi Vinpearl Safari buổi sáng hay buổi chiều?",
     "dap": "Nên đi buổi sáng khi trời mát. Gần trưa trời nắng, nhiều loài thú đi nghỉ nên khó thấy hơn."
    },
    {
     "hoi": "Có được mang đồ ăn vào Vinpearl Safari không?",
     "dap": "Vinpearl Safari không cho mang đồ ăn vào. Gia đình có em bé nhỏ có thể mang theo một ít đồ ăn cho bé."
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>Giờ mở cửa Safari:</strong> 09:00–16:00.</li>\n<li><strong>Show động vật và nhảy Zulu:</strong> 09:20, 11:20 và 15:30 ở khu cổng chính.</li>\n<li><strong>Giờ mở cửa VinWonders:</strong> 09:00–21:00, ngừng nhận khách sau 19:00.</li>\n<li><strong>Giờ Night Safari:</strong> [CẦN KIỂM CHỨNG]</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>Trẻ em:</strong> dưới 1 m miễn phí; 1 m – dưới 1,4 m vé trẻ em; từ 1,4 m vé người lớn.</li>\n<li><strong>Người cao tuổi:</strong> từ 60 tuổi, mang CCCD hoặc hộ chiếu để xuất trình tại cổng.</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>Hoàn, huỷ, đổi ngày:</strong> không hoàn, huỷ hay đổi sau khi mua; nếu nhà điều hành huỷ vì bất khả kháng, bạn được chọn ngày khác hoặc yêu cầu hoàn tiền.</li>\n</ul>"
  }
 },
 {
  "id": 64149,
  "fields": {
   "field_rtvtq_the_tieu_de": "Show Symphony of the Sea",
   "field_rtvtq_the_anh": 87704,
   "field_rtvtq_khu_vuc": [
    "nam",
    "show"
   ],
   "field_rtvtq_thoi_gian": "Buổi tối",
   "field_rtvtq_the_loai": "Show pháo hoa trên biển",
   "field_rtvtq_the_goc": "Show tối",
   "field_rtvtq_the_nhan": "Tặng vé Cầu Hôn\nTặng đồ uống và bỏng ngô",
   "field_rtvtq_the_tick": "Show chính 19:30–20:05 tại Sunset Town",
   "field_rtvtq_gia_tu": 700000,
   "field_rtvtq_tim": "Vé Symphony of the Sea show pháo hoa Sunset Town",
   "field_rtvtq_gallery": [
    87704,
    87753,
    87759,
    87765,
    87771
   ],
   "field_rtvtq_noi_bat": "**Sân khấu 3.000 m²**, dài 200 m trên mặt biển Sunset Town.\n**14 jetski và 8 flyboard** biểu diễn cùng pháo hoa, âm nhạc và ánh sáng.\n**Show chính 19:30–20:05**, pháo hoa tầm cao 21:30–21:35.\n**Vé khán đài tặng vé Cầu Hôn**, 1 phần đồ uống và bỏng ngô.",
   "field_rtvtq_diem": "4,9/5",
   "field_rtvtq_diem_chu": "610 đánh giá Tripadvisor",
   "field_rtvtq_dia_diem": "Sunset Town, An Thới, Nam đảo Phú Quốc",
   "field_rtvtq_tra_loi": "<p>Vé Symphony of the Sea xem ở khán đài giá 700.000 đ, người lớn và trẻ em cùng giá; trẻ dưới 1 m miễn phí. Show chính diễn 19:30–20:05 trên biển Sunset Town (An Thới). Vé khán đài tặng vé Cầu Hôn, 1 phần đồ uống và bỏng ngô; có thêm gói xem show kèm buffet tối hoặc kèm Kiss of the Sea.</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "🎆",
     "nhan": "Show chính",
     "gia_tri": "19:30–20:05 mỗi tối"
    },
    {
     "icon": "🏟️",
     "nhan": "Khán đài mở cửa",
     "gia_tri": "Từ 18:00, nên đến sớm 30 phút"
    },
    {
     "icon": "📏",
     "nhan": "Trẻ em",
     "gia_tri": "Dưới 1 m miễn phí"
    },
    {
     "icon": "🎁",
     "nhan": "Quà vé khán đài",
     "gia_tri": "Vé Cầu Hôn + đồ uống + bỏng ngô"
    }
   ],
   "field_rtvtq_goi": [
    {
     "ten_goi": "Symphony of the Sea",
     "tieu_de": "Vé Symphony of the Sea – xem tại khán đài",
     "nhan": "Tặng vé Cầu Hôn",
     "mo_ta": "Ghế khán đài, tặng vé Cầu Hôn, 1 phần đồ uống và bỏng ngô.",
     "anh": 87753,
     "bao_gom": "<ul>\n<li>Vé xem show Symphony of the Sea tại khán đài</li>\n<li>Vé tham quan Cầu Hôn</li>\n<li>1 phần đồ uống và bỏng ngô</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Đưa đón</li>\n<li>Ăn uống, chi tiêu cá nhân ngoài gói</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Có mặt ở khán đài từ 18:00, nên đến sớm 30 phút</li>\n<li>Vé Cầu Hôn vào từ 07:00 đến trước 17:30 hoặc sau 20:15</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Combo Kiss of The Sea (2 vé)",
     "thu": [
      "1",
      "3",
      "4",
      "5",
      "6",
      "0"
     ],
     "tieu_de": "Combo Kiss of the Sea (2 vé)",
     "nhan": "800.000 đ/khách, mua theo cặp",
     "mo_ta": "Giá combo 1.600.000 đ cho 2 khách, tặng vé Cầu Hôn.",
     "anh": 87771,
     "bao_gom": "<ul>\n<li>2 vé xem show Kiss of the Sea</li>\n<li>Vé tham quan Cầu Hôn</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Đưa đón</li>\n<li>Ăn uống, chi tiêu cá nhân ngoài gói</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Combo tính theo cặp: đặt số khách chẵn (2, 4, 6…)</li>\n<li>Vé Cầu Hôn vào từ 07:00 đến trước 17:30 hoặc sau 20:15</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Combo 2 Show",
     "thu": [
      "1",
      "3",
      "4",
      "5",
      "6",
      "0"
     ],
     "tieu_de": "Combo 2 show: Symphony of the Sea + Kiss of the Sea",
     "nhan": "2 show trong 1 tối",
     "mo_ta": "Xem Symphony of the Sea lúc 19:30 và Kiss of the Sea lúc 21:00, tặng vé Cầu Hôn.",
     "anh": 87759,
     "bao_gom": "<ul>\n<li>Vé Symphony of the Sea</li>\n<li>Vé Kiss of the Sea</li>\n<li>Vé tham quan Cầu Hôn</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Đưa đón</li>\n<li>Ăn uống, chi tiêu cá nhân ngoài gói</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Vé Cầu Hôn vào từ 07:00 đến trước 17:30 hoặc sau 20:15</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Chill Show Bãi Biển",
     "tieu_de": "Chill Show – xem trên bãi biển Vịnh Hoàng Hôn",
     "nhan": "Kèm đồ ăn",
     "mo_ta": "Xem Symphony of the Sea trên bãi biển kèm đồ ăn, uống (F&B).",
     "anh": 87777,
     "bao_gom": "<ul>\n<li>Chỗ xem Symphony of the Sea ở bãi biển Vịnh Hoàng Hôn</li>\n<li>Đồ ăn, uống (F&amp;B) theo gói</li>\n<li>Vé tham quan Cầu Hôn</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Đưa đón</li>\n<li>Ăn uống, chi tiêu cá nhân ngoài gói</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Khu bãi biển mở cửa từ 18:00</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Dinner Show – CN đến T5",
     "thu": [
      "0",
      "1",
      "2",
      "3",
      "4"
     ],
     "tieu_de": "Dinner Show (Chủ nhật – thứ 5)",
     "nhan": "Buffet tối",
     "mo_ta": "Symphony of the Sea + buffet tối + đồ uống không giới hạn tại Sun Bavaria.",
     "anh": 87765,
     "bao_gom": "<ul>\n<li>Xem Symphony of the Sea tại nhà hàng Sun Bavaria</li>\n<li>Buffet tối và đồ uống không giới hạn</li>\n<li>Vé tham quan Cầu Hôn</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Phụ thu bàn VIP sát biển: 800.000 đ bàn 4 chỗ, 1.600.000 đ bàn 8 chỗ, 3.200.000 đ bàn 16 chỗ</li>\n<li>Đưa đón</li>\n<li>Ăn uống, chi tiêu cá nhân ngoài gói</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Chỉ dùng cho ngày Chủ nhật đến thứ 5</li>\n<li>Buffet phục vụ 18:00–21:00</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Dinner Show – T6 & T7",
     "thu": [
      "5",
      "6"
     ],
     "tieu_de": "Dinner Show (thứ 6, thứ 7)",
     "nhan": "Buffet tối cuối tuần",
     "mo_ta": "Symphony of the Sea + buffet tối + đồ uống không giới hạn tại Sun Bavaria.",
     "anh": 87765,
     "bao_gom": "<ul>\n<li>Xem Symphony of the Sea tại nhà hàng Sun Bavaria</li>\n<li>Buffet tối và đồ uống không giới hạn</li>\n<li>Vé tham quan Cầu Hôn</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Phụ thu bàn VIP sát biển: 800.000 đ bàn 4 chỗ, 1.600.000 đ bàn 8 chỗ, 3.200.000 đ bàn 16 chỗ</li>\n<li>Đưa đón</li>\n<li>Ăn uống, chi tiêu cá nhân ngoài gói</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Chỉ dùng cho thứ 6 và thứ 7</li>\n<li>Buffet phục vụ 18:00–21:00</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Night Paradise",
     "thu": [
      "1",
      "3",
      "4",
      "5",
      "6",
      "0"
     ],
     "tieu_de": "Night Paradise: Kiss of the Sea + buffet tối + Symphony of the Sea",
     "nhan": "Trọn buổi tối",
     "mo_ta": "Buffet tối, đồ uống không giới hạn, xem cả Symphony of the Sea và Kiss of the Sea.",
     "anh": 87771,
     "bao_gom": "<ul>\n<li>Xem Symphony of the Sea</li>\n<li>Vé Kiss of the Sea</li>\n<li>Buffet tối và đồ uống không giới hạn</li>\n<li>Vé tham quan Cầu Hôn</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Đưa đón</li>\n<li>Ăn uống, chi tiêu cá nhân ngoài gói</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Buffet phục vụ 18:00–21:00</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Sun Paradise 2 ngày",
     "tieu_de": "Sun Paradise 2 ngày",
     "nhan": "Gói 2 ngày",
     "mo_ta": "Cáp treo Hòn Thơm khứ hồi + buffet Mango + Kiss of the Sea + Symphony of the Sea + buffet tối.",
     "anh": 87759,
     "bao_gom": "<ul>\n<li>Vé cáp treo Hòn Thơm khứ hồi và buffet trưa Mango</li>\n<li>Vé Kiss of the Sea</li>\n<li>Xem Symphony of the Sea kèm buffet tối và đồ uống không giới hạn</li>\n<li>Vé tham quan Cầu Hôn</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Đưa đón</li>\n<li>Ăn uống, chi tiêu cá nhân ngoài gói</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Lịch dùng dịch vụ trong 2 ngày: [CẦN KIỂM CHỨNG]</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "Giá theo bảng giá Sun World – Sunset Town và nhà hàng Bavaria áp dụng từ 08/11/2026.",
   "field_rtvtq_faq": [
    {
     "hoi": "Vé Symphony of the Sea bao nhiêu tiền?",
     "dap": "Vé Symphony of the Sea xem ở khán đài giá 700.000 đ, người lớn và trẻ em cùng giá, trẻ dưới 1 m miễn phí (bảng giá Sun World từ 08/11/2026). Chill Show trên bãi biển giá 800.000 đ, Dinner Show 1.200.000 đ (Chủ nhật – thứ 5) và 1.300.000 đ (thứ 6, thứ 7)."
    },
    {
     "hoi": "Show Symphony of the Sea diễn mấy giờ?",
     "dap": "Show chính Symphony of the Sea diễn 19:30–20:05 trên biển Sunset Town, pháo hoa tầm cao 21:30–21:35. Khán đài mở cửa từ 18:00."
    },
    {
     "hoi": "Vé Symphony of the Sea có tặng vé Cầu Hôn không?",
     "dap": "Có. Vé khán đài tặng vé Cầu Hôn, 1 phần đồ uống và bỏng ngô. Vé Cầu Hôn vào từ 07:00 đến trước 17:30 hoặc sau 20:15, nên có thể lên cầu sau khi xem show."
    },
    {
     "hoi": "Huỷ vé Symphony of the Sea có được hoàn tiền không?",
     "dap": "Huỷ trước 24 giờ được hoàn 80%; huỷ trong 24 giờ trước giờ diễn, đến muộn hoặc không đến thì không hoàn. Nếu show hoãn vì thời tiết, vé được đổi ngày hoặc hoàn 100%."
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>Show chính:</strong> 19:30–20:05; pháo hoa tầm cao 21:30–21:35.</li>\n<li><strong>Khán đài và bãi biển</strong> mở cửa từ 18:00; nhà hàng Sun Bavaria 17:00–23:00, buffet 18:00–21:00.</li>\n<li><strong>Kiss of the Sea:</strong> 21:00–21:30, nghỉ thứ 3.</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>Trẻ em:</strong> dưới 1 m miễn phí; từ 1 m tính như người lớn (riêng Sun Paradise có giá trẻ em 1 m – dưới 1,4 m).</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>Huỷ vé:</strong> huỷ trước 24 giờ hoàn 80%; huỷ trong 24 giờ trước giờ diễn, đến muộn hoặc không đến thì không hoàn.</li>\n<li><strong>Thời tiết xấu:</strong> show có thể tạm hoãn; vé được đổi ngày xem hoặc hoàn 100% nếu không sắp xếp lại được.</li>\n</ul>"
  }
 },
 {
  "id": 58845,
  "fields": {
   "field_rtvtq_the_tieu_de": "Grand World Phú Quốc",
   "field_rtvtq_the_anh": 87710,
   "field_rtvtq_khu_vuc": [
    "bac",
    "show"
   ],
   "field_rtvtq_thoi_gian": "1/2 ngày",
   "field_rtvtq_the_loai": "Phố đêm & show thực cảnh",
   "field_rtvtq_the_goc": "Show tối",
   "field_rtvtq_the_nhan": "Chèo thuyền sông Venice\nBảo Tàng Gấu",
   "field_rtvtq_the_tick": "Big show buổi tối 20:15–21:00",
   "field_rtvtq_gia_tu": 300000,
   "field_rtvtq_tim": "Vé Grand World Phú Quốc Tinh Hoa Việt Nam Bảo Tàng Gấu Venice",
   "field_rtvtq_gallery": [
    87710,
    87783,
    87789,
    87795,
    87801,
    87807
   ],
   "field_rtvtq_noi_bat": "**Show Tinh Hoa Việt Nam**: big show buổi tối 20:15–21:00.\n**Chèo thuyền gondola trên kênh Venice** 09:00–12:30 và 14:00–22:00.\n**Bảo tàng Gấu Teddy** mở 08:00–22:00.\n**Khuôn viên mở 06:00–23:59**, nhiều show đường phố từ 15:30.",
   "field_rtvtq_diem": "4,9/5",
   "field_rtvtq_diem_chu": "610 đánh giá Tripadvisor",
   "field_rtvtq_dia_diem": "Bãi Dài, Gành Dầu, Bắc đảo Phú Quốc",
   "field_rtvtq_tra_loi": "<p>Vé show Tinh Hoa Việt Nam ở Grand World Phú Quốc giá 300.000 đ người lớn, 230.000 đ trẻ em cao 1 m đến dưới 1,4 m và người cao tuổi; vé Bảo tàng Gấu Teddy hoặc chèo thuyền gondola 200.000 đ, combo 2–3 dịch vụ 300.000–500.000 đ. Khuôn viên Grand World mở 06:00–23:59, big show Tinh Hoa Việt Nam diễn 20:15–21:00.</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "🕕",
     "nhan": "Khuôn viên",
     "gia_tri": "06:00–23:59 hằng ngày"
    },
    {
     "icon": "🎭",
     "nhan": "Tinh Hoa Việt Nam",
     "gia_tri": "Big show 20:15–21:00"
    },
    {
     "icon": "🛶",
     "nhan": "Thuyền gondola",
     "gia_tri": "09:00–12:30 · 14:00–22:00"
    },
    {
     "icon": "🧸",
     "nhan": "Bảo tàng Gấu",
     "gia_tri": "08:00–22:00"
    }
   ],
   "field_rtvtq_goi": [
    {
     "ten_goi": "Vé show Tinh Hoa Việt Nam",
     "tieu_de": "Vé show Tinh Hoa Việt Nam",
     "nhan": "Show tối",
     "mo_ta": "Big show thực cảnh 20:15–21:00 tại Grand World.",
     "anh": 87783,
     "gia_cao_tuoi": 230000,
     "bao_gom": "<ul>\n<li>Show Tinh Hoa Việt Nam (big show 20:15–21:00)</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Di chuyển đến Grand World</li>\n<li>Xe điện nội khu (100.000 đ/khách)</li>\n<li>Ăn uống, chi phí cá nhân khác</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Có mặt trước giờ diễn 20:15</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Vé đi thuyền Gondola",
     "tieu_de": "Vé chèo thuyền gondola trên kênh Venice",
     "nhan": "",
     "mo_ta": "Đi thuyền gondola trên kênh Venice.",
     "anh": 87807,
     "gia_cao_tuoi": 150000,
     "bao_gom": "<ul>\n<li>Chèo thuyền gondola trên kênh Venice</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Di chuyển đến Grand World</li>\n<li>Xe điện nội khu (100.000 đ/khách)</li>\n<li>Ăn uống, chi phí cá nhân khác</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Lên thuyền trong khung 09:00–12:30 hoặc 14:00–22:00</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Vé bảo tàng Gấu Teddy",
     "tieu_de": "Vé Bảo tàng Gấu Teddy",
     "nhan": "",
     "mo_ta": "Tham quan Bảo tàng Gấu Teddy, mở 08:00–22:00.",
     "anh": 87801,
     "gia_cao_tuoi": 150000,
     "bao_gom": "<ul>\n<li>Bảo tàng Gấu Teddy</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Di chuyển đến Grand World</li>\n<li>Xe điện nội khu (100.000 đ/khách)</li>\n<li>Ăn uống, chi phí cá nhân khác</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Vào bảo tàng trong giờ 08:00–22:00</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Tinh Hoa Việt Nam + Bảo Tàng Gấu",
     "tieu_de": "Combo Tinh Hoa Việt Nam + Bảo tàng Gấu",
     "nhan": "Combo 2 dịch vụ",
     "mo_ta": "Xem big show Tinh Hoa Việt Nam và tham quan Bảo tàng Gấu Teddy.",
     "anh": 87801,
     "gia_cao_tuoi": 340000,
     "bao_gom": "<ul>\n<li>Show Tinh Hoa Việt Nam (big show 20:15–21:00)</li>\n<li>Bảo tàng Gấu Teddy</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Di chuyển đến Grand World</li>\n<li>Xe điện nội khu (100.000 đ/khách)</li>\n<li>Ăn uống, chi phí cá nhân khác</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Dùng cả hai dịch vụ trong ngày đã chọn</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Chèo thuyền Venice + Bảo Tàng Gấu",
     "tieu_de": "Combo chèo thuyền Venice + Bảo tàng Gấu",
     "nhan": "Combo 2 dịch vụ",
     "mo_ta": "Đi thuyền gondola trên kênh Venice và tham quan Bảo tàng Gấu Teddy.",
     "anh": 87789,
     "gia_cao_tuoi": 225000,
     "bao_gom": "<ul>\n<li>Chèo thuyền gondola trên kênh Venice</li>\n<li>Bảo tàng Gấu Teddy</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Di chuyển đến Grand World</li>\n<li>Xe điện nội khu (100.000 đ/khách)</li>\n<li>Ăn uống, chi phí cá nhân khác</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Dùng cả hai dịch vụ trong ngày đã chọn</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Chèo thuyền Venice + Tinh Hoa Việt Nam",
     "tieu_de": "Combo chèo thuyền Venice + Tinh Hoa Việt Nam",
     "nhan": "Combo 2 dịch vụ",
     "mo_ta": "Đi thuyền gondola buổi chiều rồi xem big show Tinh Hoa Việt Nam.",
     "anh": 87807,
     "gia_cao_tuoi": 300000,
     "bao_gom": "<ul>\n<li>Chèo thuyền gondola trên kênh Venice</li>\n<li>Show Tinh Hoa Việt Nam (big show 20:15–21:00)</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Di chuyển đến Grand World</li>\n<li>Xe điện nội khu (100.000 đ/khách)</li>\n<li>Ăn uống, chi phí cá nhân khác</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Đi thuyền 14:00–22:00, xem show 20:15</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Chèo thuyền Venice + Tinh Hoa Việt Nam + Bảo Tàng Gấu",
     "tieu_de": "Combo 3 dịch vụ: thuyền Venice + Tinh Hoa Việt Nam + Bảo tàng Gấu",
     "nhan": "Trọn Grand World",
     "mo_ta": "Đi thuyền gondola, tham quan Bảo tàng Gấu và xem big show Tinh Hoa Việt Nam.",
     "anh": 87789,
     "gia_cao_tuoi": 380000,
     "bao_gom": "<ul>\n<li>Chèo thuyền gondola trên kênh Venice</li>\n<li>Bảo tàng Gấu Teddy</li>\n<li>Show Tinh Hoa Việt Nam (big show 20:15–21:00)</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Di chuyển đến Grand World</li>\n<li>Xe điện nội khu (100.000 đ/khách)</li>\n<li>Ăn uống, chi phí cá nhân khác</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Dùng cả ba dịch vụ trong ngày đã chọn</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Daily Tour Grand World – Phú Quốc Trọn Vị",
     "tieu_de": "Daily tour Grand World – Phú Quốc Trọn Vị",
     "nhan": "Tour ngày",
     "mo_ta": "Gói tour ngày Grand World «Phú Quốc Trọn Vị».",
     "anh": 87795,
     "gia_cao_tuoi": 350000,
     "bao_gom": "<ul>\n<li>Lịch trình và dịch vụ gồm trong tour: [CẦN KIỂM CHỨNG]</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Di chuyển đến Grand World</li>\n<li>Xe điện nội khu (100.000 đ/khách)</li>\n<li>Ăn uống, chi phí cá nhân khác</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Rooty Trip liên hệ xác nhận giờ đón: [CẦN KIỂM CHỨNG]</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Daily Tour Grand World – Phú Quốc Hết Ý",
     "tieu_de": "Daily tour Grand World – Phú Quốc Hết Ý",
     "nhan": "Tour ngày",
     "mo_ta": "Gói tour ngày Grand World «Phú Quốc Hết Ý».",
     "anh": 87795,
     "gia_cao_tuoi": 350000,
     "bao_gom": "<ul>\n<li>Lịch trình và dịch vụ gồm trong tour: [CẦN KIỂM CHỨNG]</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Di chuyển đến Grand World</li>\n<li>Xe điện nội khu (100.000 đ/khách)</li>\n<li>Ăn uống, chi phí cá nhân khác</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Rooty Trip liên hệ xác nhận giờ đón: [CẦN KIỂM CHỨNG]</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "Giá theo bảng giá Grand World Phú Quốc áp dụng từ 01/10/2026.",
   "field_rtvtq_faq": [
    {
     "hoi": "Vé Grand World Phú Quốc bao nhiêu tiền?",
     "dap": "Ở Grand World, mỗi dịch vụ bán vé riêng: show Tinh Hoa Việt Nam 300.000 đ, Bảo tàng Gấu Teddy và chèo thuyền gondola 200.000 đ mỗi vé (giá người lớn, từ 01/10/2026). Combo 3 dịch vụ giá 500.000 đ người lớn."
    },
    {
     "hoi": "Show Tinh Hoa Việt Nam diễn mấy giờ?",
     "dap": "Big show Tinh Hoa Việt Nam diễn buổi tối 20:15–21:00; buổi sáng có mini show 08:00–12:00. Lịch có thể đổi theo thời tiết."
    },
    {
     "hoi": "Chèo thuyền gondola ở Grand World mấy giờ?",
     "dap": "Thuyền gondola trên kênh Venice chạy 09:00–12:30 và 14:00–22:00. Đi chuyến chiều rồi ở lại xem Tinh Hoa Việt Nam lúc 20:15 là hợp lý."
    },
    {
     "hoi": "Vé Grand World có hoàn, huỷ được không?",
     "dap": "Vé đã mua không hoàn, huỷ hay đổi. Trường hợp bất khả kháng, bạn được đổi ngày hoặc yêu cầu hoàn tiền."
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>Khuôn viên Grand World:</strong> 06:00–23:59 hằng ngày.</li>\n<li><strong>Show Tinh Hoa Việt Nam:</strong> big show 20:15–21:00, mini show buổi sáng 08:00–12:00.</li>\n<li><strong>Thuyền gondola kênh Venice:</strong> 09:00–12:30 và 14:00–22:00 (khung giờ mở rộng 16/08–30/12/2026).</li>\n<li><strong>Bảo tàng Gấu Teddy:</strong> 08:00–22:00.</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>Trẻ em:</strong> dưới 1 m miễn phí; 1 m – dưới 1,4 m vé trẻ em; trẻ dưới 14 tuổi đi cùng người lớn.</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>Hoàn, huỷ, đổi ngày:</strong> vé đã mua không hoàn, huỷ, đổi; trường hợp bất khả kháng được đổi ngày hoặc yêu cầu hoàn tiền.</li>\n</ul>"
  }
 },
 {
  "id": 18337,
  "fields": {
   "field_rtvtq_the_tieu_de": "Đi bộ dưới đáy biển Seawalker",
   "field_rtvtq_the_anh": 87716,
   "field_rtvtq_khu_vuc": [
    "nam"
   ],
   "field_rtvtq_thoi_gian": "1/2 ngày",
   "field_rtvtq_the_loai": "Đi bộ dưới đáy biển",
   "field_rtvtq_the_goc": "Trải nghiệm biển",
   "field_rtvtq_the_nhan": "Không cần biết bơi\nKhách từ 4 đến 65 tuổi",
   "field_rtvtq_the_tick": "Đi bộ dưới biển 10–20 phút tuỳ gói",
   "field_rtvtq_gia_tu": 1250000,
   "field_rtvtq_tim": "Vé đi bộ dưới đáy biển Seawalker lặn san hô",
   "field_rtvtq_gallery": [
    87716,
    87813,
    87819
   ],
   "field_rtvtq_noi_bat": "**Không cần biết bơi**: đội mũ chuyên dụng, thở bình thường, không ướt tóc.\n**Đi bộ dưới đáy biển 10–20 phút** tuỳ gói, ngắm san hô và cho cá ăn.\n**Thợ lặn đi kèm** dưới nước.\n**Gói Tiêu chuẩn và VIP** có chụp hình, quay phim dưới nước.",
   "field_rtvtq_diem": "4,9/5",
   "field_rtvtq_diem_chu": "610 đánh giá Tripadvisor",
   "field_rtvtq_dia_diem": "Công viên san hô, đi kèm tour cano đảo Phú Quốc",
   "field_rtvtq_tra_loi": "<p>Vé đi bộ dưới đáy biển Seawalker giá 1.250.000 đ gói Trải nghiệm (10 phút), 1.550.000 đ gói Tiêu chuẩn (15 phút, có chụp hình, quay phim) và 2.150.000 đ gói VIP (20 phút); mọi khách cùng giá. Không cần biết bơi, nhận khách từ 4 đến 65 tuổi có sức khoẻ tốt.</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "🤿",
     "nhan": "Không cần biết bơi",
     "gia_tri": "Đội mũ chuyên dụng"
    },
    {
     "icon": "👨‍👩‍👧",
     "nhan": "Độ tuổi",
     "gia_tri": "Từ 4 đến 65 tuổi"
    },
    {
     "icon": "⏱️",
     "nhan": "Dưới nước",
     "gia_tri": "10–20 phút tuỳ gói"
    },
    {
     "icon": "🚤",
     "nhan": "Đi kèm",
     "gia_tri": "Tour cano đảo"
    }
   ],
   "field_rtvtq_mot_gia": 1,
   "field_rtvtq_nhan_nl": "Mỗi khách (từ 4 đến 65 tuổi)",
   "field_rtvtq_ghi_chu_gia": "Một giá cho mọi khách",
   "field_rtvtq_goi": [
    {
     "ten_goi": "Gói Trải nghiệm",
     "tieu_de": "Gói Trải nghiệm – 10 phút",
     "nhan": "Lần đầu thử",
     "mo_ta": "Đi bộ dưới đáy biển, khám phá công viên san hô 10 phút, cho cá ăn.",
     "anh": 87813,
     "bao_gom": "<ul>\n<li>Đi bộ dưới đáy biển 10 phút</li>\n<li>Cho cá ăn dưới biển</li>\n<li>Mũ lặn chuyên dụng, thợ lặn đi kèm</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Chụp hình, quay phim dưới nước</li>\n<li>Di chuyển ra điểm lặn (đi kèm tour cano đảo)</li>\n<li>Chi phí cá nhân khác</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Không tham gia nếu có bệnh tim mạch, hô hấp</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Gói Tiêu chuẩn",
     "tieu_de": "Gói Tiêu chuẩn – 15 phút, có chụp hình",
     "nhan": "Có ảnh và video",
     "mo_ta": "Đi bộ dưới đáy biển 15 phút, cho cá ăn, combo chụp hình và quay phim.",
     "anh": 87819,
     "bao_gom": "<ul>\n<li>Đi bộ dưới đáy biển 15 phút</li>\n<li>Cho cá ăn dưới biển</li>\n<li>Combo chụp hình và quay phim dưới nước</li>\n<li>Mũ lặn chuyên dụng, thợ lặn đi kèm</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Di chuyển ra điểm lặn (đi kèm tour cano đảo)</li>\n<li>Chi phí cá nhân khác</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Không tham gia nếu có bệnh tim mạch, hô hấp</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Gói VIP",
     "tieu_de": "Gói VIP – 20 phút",
     "nhan": "Lâu nhất",
     "mo_ta": "Đi bộ dưới đáy biển 20 phút, cho cá ăn, vũ điệu bong bóng, chụp hình và quay phim.",
     "anh": 87716,
     "bao_gom": "<ul>\n<li>Đi bộ dưới đáy biển 20 phút</li>\n<li>Cho cá ăn dưới biển</li>\n<li>Vũ điệu bong bóng dưới nước</li>\n<li>Combo chụp hình và quay phim dưới nước</li>\n<li>Mũ lặn chuyên dụng, thợ lặn đi kèm</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Di chuyển ra điểm lặn (đi kèm tour cano đảo)</li>\n<li>Chi phí cá nhân khác</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Không tham gia nếu có bệnh tim mạch, hô hấp</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "Giá theo bảng giá dịch vụ đi bộ dưới đáy biển Seawalker (wiki 04.3), đối chiếu trang sản phẩm 05/12/2026.",
   "field_rtvtq_faq": [
    {
     "hoi": "Vé đi bộ dưới đáy biển Seawalker bao nhiêu tiền?",
     "dap": "Vé Seawalker giá 1.250.000 đ gói Trải nghiệm (10 phút), 1.550.000 đ gói Tiêu chuẩn (15 phút, có chụp hình, quay phim) và 2.150.000 đ gói VIP (20 phút). Mọi khách cùng giá."
    },
    {
     "hoi": "Không biết bơi có đi bộ dưới đáy biển được không?",
     "dap": "Được. Khách đội mũ chuyên dụng và thở bình thường dưới nước, có thợ lặn đi kèm, không cần biết bơi."
    },
    {
     "hoi": "Trẻ em mấy tuổi được đi Seawalker?",
     "dap": "Seawalker nhận khách từ 4 đến 65 tuổi có sức khoẻ tốt. Người có bệnh tim mạch, hô hấp không nên tham gia."
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>Giờ và điểm lặn:</strong> theo lịch tour cano đảo [CẦN KIỂM CHỨNG].</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>Độ tuổi:</strong> từ 4 đến 65 tuổi, sức khoẻ tốt.</li>\n<li><strong>Sức khoẻ:</strong> không tham gia nếu có bệnh tim mạch, hô hấp vì áp suất thay đổi khi xuống nước.</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>Hoàn, huỷ:</strong> theo chính sách thanh toán và hoàn huỷ của Rooty Trip.</li>\n</ul>"
  }
 },
 {
  "id": 286,
  "fields": {
   "field_rtvtq_dm_h1": "Vé tham quan Phú Quốc",
   "field_rtvtq_dm_banner": 87650,
   "field_rtvtq_dm_mo_dau": "Rooty Trip bán 6 vé tham quan chính ở Phú Quốc: cáp treo Hòn Thơm (từ 850.000 đ), Symphony of the Sea (từ 700.000 đ) và Seawalker (từ 1.250.000 đ) ở Nam đảo; VinWonders (từ 1.050.000 đ), Vinpearl Safari (từ 950.000 đ) và Grand World (từ 300.000 đ) ở Bắc đảo. Giá trên là giá người lớn theo bảng giá Sun World và Vinpearl, cập nhật 12/2026. Bạn chọn ngày, chọn gói và số khách ngay trên trang vé, thanh toán online và nhận mã QR qua email để quét tại cổng.",
   "field_rtvtq_dm_ve": [
    558,
    1524,
    1525,
    64149,
    58845,
    18337,
    68718,
    34829,
    2448
   ],
   "field_rtvtq_dm_seo": "<h2>Giá vé tham quan Phú Quốc tháng 12/2026 là bao nhiêu?</h2>\n<p>Giá vé người lớn ở Phú Quốc tháng 12/2026 dao động từ 300.000 đ (show Tinh Hoa Việt Nam ở Grand World) đến 1.250.000 đ (Seawalker, gói trải nghiệm). Trẻ em cao 1 m đến dưới 1,4 m mua vé trẻ em, trẻ dưới 1 m được miễn phí ở các điểm của Sun World và Vinpearl.</p>\n<div class=\"rt-table-scroll\">\n<table>\n<thead><tr><th scope=\"col\">Vé</th><th scope=\"col\">Khu vực</th><th scope=\"col\">Người lớn</th><th scope=\"col\">Trẻ em 1 m – dưới 1,4 m</th></tr></thead>\n<tbody>\n<tr><td>Cáp treo Hòn Thơm 2 chiều</td><td>Nam đảo</td><td>850.000 đ</td><td>700.000 đ</td></tr>\n<tr><td>Symphony of the Sea (khán đài)</td><td>Nam đảo</td><td>700.000 đ</td><td>700.000 đ</td></tr>\n<tr><td>Seawalker, gói trải nghiệm</td><td>Nam đảo</td><td>1.250.000 đ</td><td>1.250.000 đ (từ 4 tuổi)</td></tr>\n<tr><td>VinWonders Phú Quốc</td><td>Bắc đảo</td><td>1.050.000 đ</td><td>800.000 đ</td></tr>\n<tr><td>Vinpearl Safari</td><td>Bắc đảo</td><td>950.000 đ</td><td>710.000 đ</td></tr>\n<tr><td>Grand World: show Tinh Hoa Việt Nam</td><td>Bắc đảo</td><td>300.000 đ</td><td>230.000 đ</td></tr>\n</tbody>\n</table>\n</div>\n<p class=\"rt-src\">Nguồn: bảng giá Rooty Trip (Sun World áp dụng từ 01/01/2026 và 08/11/2026; Vinpearl, Grand World từ 01/10/2026; Seawalker theo bảng giá nhà cung cấp), đối chiếu trang sản phẩm ngày 04/12/2026.</p>\n<h3>Một ngày ở Nam đảo nên đi vé gì?</h3>\n<p>Một ngày ở Nam đảo hợp nhất là đi cáp treo Hòn Thơm buổi sáng, về Ga Ánh Dương bằng chuyến chiều 15:30–17:30, rồi xem Symphony of the Sea lúc 19:30 ở Sunset Town. Vé cáp treo và vé Symphony đều tặng vé Cầu Hôn; vé thường vào Cầu Hôn từ 07:00 đến trước 17:30 hoặc sau 20:15, nên muốn ngắm hoàng hôn thì đứng ở bãi biển Sunset Town.</p>\n<h3>Một ngày ở Bắc đảo nên đi vé gì?</h3>\n<p>Ở Bắc đảo, gia đình có trẻ nhỏ thường đi Vinpearl Safari buổi sáng (mở cửa 09:00–16:00) rồi sang VinWonders buổi chiều bằng combo VinWonders + Safari 1 ngày, giá 1.500.000 đ người lớn. Buổi tối có thể ghé Grand World cùng khu Gành Dầu để xem Tinh Hoa Việt Nam hoặc chèo thuyền sông Venice.</p>",
   "field_rtvtq_dm_faq": [
    {
     "hoi": "Đặt vé tham quan ở Rooty Trip nhận vé bằng cách nào?",
     "dap": "Sau khi thanh toán, Rooty Trip gửi mã QR qua email; bạn đưa mã QR trên điện thoại để quét tại cổng, không cần in vé giấy. Nếu chưa nhận được mã, gọi hoặc nhắn Zalo 088.606.8886 (08:00–22:00 hằng ngày)."
    },
    {
     "hoi": "Trẻ em bao nhiêu cm thì phải mua vé?",
     "dap": "Ở các điểm của Sun World và Vinpearl, trẻ dưới 1 m được miễn phí, trẻ cao 1 m đến dưới 1,4 m mua vé trẻ em, từ 1,4 m mua vé người lớn. Seawalker tính một giá cho mọi khách và chỉ nhận trẻ từ 4 tuổi."
    },
    {
     "hoi": "Vé đã mua có đổi ngày hoặc hoàn tiền được không?",
     "dap": "Vé cáp treo Hòn Thơm không hoàn, huỷ hay đổi sau khi mua; nếu Sun World tạm ngưng vì thời tiết hoặc sự cố bất khả kháng, bạn được chọn ngày khác hoặc yêu cầu hoàn tiền. Điều kiện từng vé ghi trong mục «Thông tin vận hành & Quy định» trên trang vé đó."
    },
    {
     "hoi": "Người cao tuổi có giá vé riêng không?",
     "dap": "VinWonders, Vinpearl Safari và Grand World có giá vé người cao tuổi (từ 60 tuổi, xuất trình CCCD hoặc hộ chiếu tại cổng); với vé vào cổng, giá cao tuổi bằng giá trẻ em. Bảng giá Sun World hiện không có giá cao tuổi riêng cho cáp treo Hòn Thơm và Symphony of the Sea."
    }
   ],
   "field_rtvtq_dm_ck": [
    {
     "tieu_de": "Giá theo bảng giá nhà cung cấp",
     "mo_ta": "Giá vé lấy từ bảng giá Sun World, Vinpearl và nhà cung cấp Seawalker, ghi rõ ngày áp dụng."
    },
    {
     "tieu_de": "Mã QR qua email",
     "mo_ta": "Thanh toán online, nhận mã QR qua email và quét tại cổng, không cần in vé."
    },
    {
     "tieu_de": "Hỗ trợ 08:00–22:00 hằng ngày",
     "mo_ta": "Hotline, Zalo, WhatsApp 088.606.8886 · email cskh@rootytrip.com · 191 Trần Hưng Đạo, Phú Quốc."
    }
   ]
  }
 },
 {
  "id": 68718,
  "fields": {
   "field_rtvtq_the_tieu_de": "Show Kiss of the Sea",
   "field_rtvtq_the_anh": 68724,
   "field_rtvtq_khu_vuc": [
    "nam",
    "show"
   ],
   "field_rtvtq_thoi_gian": "Buổi tối",
   "field_rtvtq_the_loai": "Show nhạc nước, laser và pháo hoa",
   "field_rtvtq_the_goc": "Show tối",
   "field_rtvtq_the_nhan": "Pháo hoa kết màn khoảng 4 phút\nCombo 2 vé tặng vé Cầu Hôn",
   "field_rtvtq_the_tick": "Diễn 21:00–21:30 tại Sunset Town, nghỉ thứ 3",
   "field_rtvtq_tim": "Vé Kiss of the Sea Kiss The Stars show nhạc nước pháo hoa Sunset Town",
   "field_rtvtq_gallery": [
    68724,
    68729,
    68734,
    68739,
    68759,
    68769
   ],
   "field_rtvtq_noi_bat": "**Nhạc nước, laser, lửa và trình chiếu** trên nền biển đêm Sunset Town.\n**Pháo hoa kết màn** khoảng 4 phút, triển khai lại từ 21/06/2026.\n**Câu chuyện về tình yêu và biển cả** trên sân khấu ngoài trời cạnh Cầu Hôn.\n**Diễn 21:00–21:30 mỗi tối, nghỉ thứ 3**; nên có mặt trước 20:30.\n**Combo 2 vé tặng vé Cầu Hôn**.",
   "field_rtvtq_diem": "4,9/5",
   "field_rtvtq_diem_chu": "610 đánh giá Tripadvisor",
   "field_rtvtq_dia_diem": "Sunset Town, An Thới, Nam đảo Phú Quốc",
   "field_rtvtq_tra_loi": "<p>Vé Kiss of the Sea giá 800.000 đ một khách, trẻ em từ 1 m cùng giá người lớn, trẻ dưới 1 m miễn phí. Show diễn 21:00–21:30 mỗi tối trừ thứ 3 tại Sunset Town (Nam đảo Phú Quốc), kết hợp nhạc nước, laser, lửa, trình chiếu và kết màn bằng pháo hoa khoảng 4 phút. Combo 2 vé giá 1.600.000 đ, tặng vé Cầu Hôn.</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "⏰",
     "nhan": "Giờ diễn",
     "gia_tri": "21:00–21:30, nghỉ thứ 3"
    },
    {
     "icon": "🎆",
     "nhan": "Pháo hoa",
     "gia_tri": "Khoảng 4 phút cuối show"
    },
    {
     "icon": "📏",
     "nhan": "Trẻ em",
     "gia_tri": "Dưới 1 m miễn phí"
    },
    {
     "icon": "🎫",
     "nhan": "Vé QR",
     "gia_tri": "Nhận qua email, quét tại cổng"
    }
   ],
   "field_rtvtq_goi": [
    {
     "ten_goi": "Kiss of the sea",
     "thu": [
      "1",
      "3",
      "4",
      "5",
      "6",
      "0"
     ],
     "tieu_de": "Vé Kiss of the Sea",
     "nhan": "Vé lẻ",
     "mo_ta": "Vé xem show Kiss of the Sea 21:00–21:30 tại Sunset Town, mua theo từng khách.",
     "anh": 68729,
     "bao_gom": "<ul>\n<li>Vé xem show Kiss of the Sea trong ngày đã chọn</li>\n<li>Nhân viên tại khu vực show hướng dẫn cổng soát vé và khu ghế ngồi</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Đưa đón</li>\n<li>Ăn uống, chi tiêu cá nhân ngoài chương trình</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Có mặt trước 20:30 để soát vé và ổn định chỗ ngồi</li>\n<li>Show nghỉ thứ 3: chọn ngày khác</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Vé Combo Kiss Of The Sea (2 vé)",
     "thu": [
      "1",
      "3",
      "4",
      "5",
      "6",
      "0"
     ],
     "tieu_de": "Combo Kiss of the Sea (2 vé)",
     "nhan": "800.000 đ/khách, tặng vé Cầu Hôn",
     "mo_ta": "Giá 1.600.000 đ cho combo 2 vé xem Kiss of the Sea, tặng vé tham quan Cầu Hôn.",
     "anh": 68734,
     "bao_gom": "<ul>\n<li>2 vé xem show Kiss of the Sea</li>\n<li>Vé tham quan Cầu Hôn</li>\n<li>Nhân viên tại khu vực show hướng dẫn cổng soát vé và khu ghế ngồi</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Đưa đón</li>\n<li>Ăn uống, chi tiêu cá nhân ngoài chương trình</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Có mặt trước 20:30 để soát vé và ổn định chỗ ngồi</li>\n<li>Vé Cầu Hôn vào từ 07:00 đến trước 17:30 hoặc sau 20:15</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "Giá theo bảng giá Sun World – Sunset Town áp dụng từ 08/11/2026.",
   "field_rtvtq_faq": [
    {
     "hoi": "Vé Kiss of the Sea bao nhiêu tiền?",
     "dap": "Vé Kiss of the Sea giá 800.000 đ một khách, trẻ em từ 1 m cùng giá người lớn, trẻ dưới 1 m miễn phí (bảng giá Sun World từ 08/11/2026). Combo 2 vé giá 1.600.000 đ và tặng vé tham quan Cầu Hôn."
    },
    {
     "hoi": "Show Kiss of the Sea diễn mấy giờ?",
     "dap": "Kiss of the Sea diễn 21:00–21:30 mỗi tối, nghỉ thứ 3. Nên có mặt trước 20:30 để soát vé, ổn định chỗ ngồi và chọn góc nhìn đẹp."
    },
    {
     "hoi": "Kiss of the Sea có bắn pháo hoa không?",
     "dap": "Có. Từ 21/06/2026, show Kiss of the Sea kết màn bằng pháo hoa khoảng 4 phút, áp dụng đến khi Sun World có thông báo mới."
    },
    {
     "hoi": "Xem show Kiss of the Sea ở đâu?",
     "dap": "Kiss of the Sea diễn ở Sunset Town (Thị trấn Hoàng Hôn), Nam đảo Phú Quốc. Khách soát vé tại cổng khán đài ở Quảng trường Nụ Hôn; nhân viên hướng dẫn đúng cổng và khu ghế theo loại vé."
    },
    {
     "hoi": "Có xem được cả Symphony of the Sea và Kiss of the Sea trong một tối không?",
     "dap": "Được. Symphony of the Sea diễn 19:30–20:05, Kiss of the Sea diễn 21:00–21:30, cùng ở Sunset Town. Rooty Trip có gói Combo 2 Show cho cả hai show, đặt ở trang vé Symphony of the Sea."
    },
    {
     "hoi": "Huỷ vé Kiss of the Sea có được hoàn tiền không?",
     "dap": "Huỷ trước 24 giờ được hoàn 80%; huỷ trong 24 giờ trước giờ diễn, đến muộn hoặc không đến thì không hoàn. Nếu show hoãn vì thời tiết xấu, vé được đổi ngày xem hoặc hoàn 100%."
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>Kiss of the Sea:</strong> 21:00–21:30, nghỉ thứ 3.</li>\n<li><strong>Pháo hoa:</strong> từ 21/06/2026, show kết màn bằng pháo hoa khoảng 4 phút (đến khi có thông báo mới).</li>\n<li><strong>Soát vé:</strong> có mặt trước 20:30 ở cổng khán đài, Quảng trường Nụ Hôn (Sunset Town).</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>Trẻ em:</strong> dưới 1 m miễn phí; từ 1 m tính như người lớn.</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>Huỷ vé:</strong> huỷ trước 24 giờ hoàn 80%; huỷ trong 24 giờ trước giờ diễn, đến muộn hoặc không đến thì không hoàn.</li>\n<li><strong>Thời tiết xấu:</strong> show có thể tạm hoãn; vé được đổi ngày xem hoặc hoàn 100% nếu không sắp xếp lại được.</li>\n</ul>"
  }
 },
 {
  "id": 34829,
  "fields": {
   "field_rtvtq_the_tieu_de": "Cầu Hôn Phú Quốc (Kiss Bridge)",
   "field_rtvtq_the_anh": 34840,
   "field_rtvtq_khu_vuc": [
    "nam"
   ],
   "field_rtvtq_thoi_gian": "07:00–17:30 · sau 20:15",
   "field_rtvtq_the_loai": "Cầu check-in trên biển",
   "field_rtvtq_the_goc": "Biểu tượng Sunset Town",
   "field_rtvtq_the_nhan": "Trẻ dưới 1 m miễn phí\nVé show Symphony đã kèm vé Cầu Hôn",
   "field_rtvtq_the_tick": "Giờ đẹp trên cầu 16:00–17:30",
   "field_rtvtq_tim": "Vé Cầu Hôn Phú Quốc Kiss Bridge Sunset Town",
   "field_rtvtq_gallery": [
    34840,
    34850,
    34848,
    34846,
    34844,
    34842,
    34834
   ],
   "field_rtvtq_noi_bat": "**Hai nhánh cầu chạm gần mà không nối liền**, cách nhau 50 cm, do kiến trúc sư Marco Casamonti (Ý) thiết kế theo tích Ngưu Lang – Chức Nữ.\n**Giờ đẹp để chụp ảnh trên cầu: 16:00–17:30.**\n**Ngắm hoàng hôn từ bãi biển Sunset Town**: vé thường được mời ra khỏi cầu lúc 17:30.\n**Buổi tối mở lại từ 20:15**; từ 21:45 đến 23:00 đi được từ cả hai đầu cầu.\n**Vé show Symphony of the Sea đã kèm vé Cầu Hôn**, không cần mua thêm.",
   "field_rtvtq_diem": "4,9/5",
   "field_rtvtq_diem_chu": "610 đánh giá Tripadvisor",
   "field_rtvtq_dia_diem": "Sunset Town (Thị trấn Hoàng Hôn), An Thới, Nam đảo Phú Quốc",
   "field_rtvtq_tra_loi": "<p>Vé tham quan Cầu Hôn Phú Quốc giá 100.000 đ một khách, người lớn và trẻ em cùng giá, trẻ dưới 1 m miễn phí (bảng giá Sun World từ 08/11/2026). Vé vào cầu từ 07:00 đến trước 17:30 hoặc sau 20:15. Khách vé thường được mời ra lúc 17:30, nên giờ đẹp trên cầu là 16:00–17:30 và ngắm hoàng hôn từ bãi biển Sunset Town.</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "🕖",
     "nhan": "Giờ vào cầu",
     "gia_tri": "07:00–17:30 · sau 20:15"
    },
    {
     "icon": "📸",
     "nhan": "Giờ đẹp trên cầu",
     "gia_tri": "16:00–17:30"
    },
    {
     "icon": "📏",
     "nhan": "Trẻ em",
     "gia_tri": "Dưới 1 m miễn phí"
    },
    {
     "icon": "🎁",
     "nhan": "Kèm vé show",
     "gia_tri": "Vé Symphony of the Sea đã gồm vé Cầu Hôn"
    }
   ],
   "field_rtvtq_mot_gia": 1,
   "field_rtvtq_nhan_nl": "Mỗi khách (từ 1 m)",
   "field_rtvtq_ghi_chu_gia": "Một giá cho người lớn và trẻ em từ 1 m; dưới 1 m miễn phí",
   "field_rtvtq_goi": [
    {
     "ten_goi": "Tham quan từ 07:00 đến trước 17:30 hoặc sau 20:15",
     "tieu_de": "Vé tham quan Cầu Hôn Phú Quốc",
     "nhan": "Một giá 100.000 đ",
     "mo_ta": "Vé lên Cầu Hôn ở Sunset Town, vào từ 07:00 đến trước 17:30 hoặc sau 20:15.",
     "anh": 34848,
     "bao_gom": "<ul>\n<li>Vé tham quan Cầu Hôn (Kiss Bridge) trong ngày đã chọn</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Di chuyển đến Sunset Town</li>\n<li>Ăn uống, chi phí cá nhân khác</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Nhận mã QR qua email sau khi thanh toán</li>\n<li>Vào cầu từ 07:00 đến trước 17:30, hoặc từ 20:15 ở cổng phía Bắc</li>\n<li>Vé thường được mời ra lúc 17:30: lên cầu khoảng 16:00, xem hoàng hôn từ bãi biển Sunset Town</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "Giá theo bảng giá Sun World – Sunset Town áp dụng từ 08/11/2026.",
   "field_rtvtq_faq": [
    {
     "hoi": "Vé Cầu Hôn Phú Quốc bao nhiêu tiền?",
     "dap": "Vé tham quan Cầu Hôn giá 100.000 đ một khách, người lớn và trẻ em cùng giá, trẻ dưới 1 m miễn phí (bảng giá Sun World từ 08/11/2026)."
    },
    {
     "hoi": "Cầu Hôn Phú Quốc mở cửa mấy giờ?",
     "dap": "Cầu Hôn đón khách từ 07:00 đến trước 17:30, tạm ngưng 17:30–20:15 và mở lại từ 20:15 ở cổng phía Bắc. Từ 21:45 đến 23:00, khách đi được từ cả hai đầu cầu."
    },
    {
     "hoi": "Có đứng trên Cầu Hôn ngắm hoàng hôn được không?",
     "dap": "Với vé thường thì không: khách được mời ra khỏi cầu lúc 17:30. Nên lên cầu khoảng 16:00–17:30 để chụp ảnh, rồi ra bãi biển Sunset Town ngắm hoàng hôn."
    },
    {
     "hoi": "Mua vé Symphony of the Sea có cần mua thêm vé Cầu Hôn không?",
     "dap": "Không. Vé show Symphony of the Sea đã kèm vé Cầu Hôn; combo 2 vé Kiss of the Sea cũng tặng vé Cầu Hôn."
    },
    {
     "hoi": "Đi Cầu Hôn Phú Quốc bằng cách nào?",
     "dap": "Từ Dương Đông đi xe máy theo đường Bào (ĐT 975) hướng Nam khoảng 22 km đến Sunset Town. Xe bus Sun World miễn phí đón ở đường Trần Hưng Đạo (Dương Đông) và khu Novotel (đường Bào); taxi hoặc Grab từ Dương Đông khoảng 300.000–500.000 đ/lượt."
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>Giờ tham quan:</strong> 07:00 đến trước 17:30; tạm ngưng đón khách 17:30–20:15; từ 20:15 mở lại ở cổng phía Bắc Cầu Hôn.</li>\n<li><strong>Từ 21:45 đến 23:00</strong> khách đi được từ cả hai đầu cầu.</li>\n<li><strong>Giờ đẹp trên cầu:</strong> 16:00–17:30; vé thường được mời ra lúc 17:30, ngắm hoàng hôn từ bãi biển Sunset Town.</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>Trẻ em:</strong> dưới 1 m miễn phí; từ 1 m giá như người lớn.</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": ""
  }
 },
 {
  "id": 2448,
  "fields": {
   "field_rtvtq_the_tieu_de": "Sunset Sanato Beach Club",
   "field_rtvtq_the_anh": 62115,
   "field_rtvtq_khu_vuc": [
    "nam"
   ],
   "field_rtvtq_thoi_gian": "1/2 ngày",
   "field_rtvtq_the_loai": "Beach club ngắm hoàng hôn",
   "field_rtvtq_the_goc": "Ngắm hoàng hôn",
   "field_rtvtq_the_nhan": "Hồ bơi miễn phí\nTrẻ từ 130 cm trở xuống miễn phí",
   "field_rtvtq_the_tick": "Hoàng hôn trên biển Bãi Trường, nhiều tượng nghệ thuật check-in",
   "field_rtvtq_tim": "Vé Sunset Sanato Beach Club Bãi Trường hoàng hôn check-in",
   "field_rtvtq_gallery": [
    62115,
    62109,
    62106,
    62112,
    62118,
    62121,
    34411,
    34429,
    34407
   ],
   "field_rtvtq_noi_bat": "**Ngắm hoàng hôn trên biển Bãi Trường**, mặt trời lặn thẳng xuống biển phía Tây.\n**Tượng nghệ thuật trên bãi biển**: đàn voi khổng lồ đi trên biển, cổng trời tách từ khuôn mặt người khổng lồ, nón lá treo lơ lửng, tượng thiên thần.\n**Nhà gỗ trên cây** với 2 buồng gỗ treo lơ lửng, ngồi hóng gió biển.\n**Hồ bơi miễn phí**: mang theo đồ bơi nếu muốn bơi.\n**Beach bar, ẩm thực và sự kiện âm nhạc** theo lịch tổ chức; ăn uống tính riêng.",
   "field_rtvtq_diem": "4,9/5",
   "field_rtvtq_diem_chu": "610 đánh giá Tripadvisor",
   "field_rtvtq_dia_diem": "Phía Bắc Bãi Trường, Đường Bào, Phú Quốc",
   "field_rtvtq_tra_loi": "<p>Vé Sunset Sanato Beach Club giá 100.000 đ một khách; trẻ cao từ 130 cm trở xuống vào miễn phí. Vé gồm vào cổng khu beach club ở phía Bắc Bãi Trường, chụp ảnh với các tượng nghệ thuật trên bãi biển, ngắm hoàng hôn và tham gia sự kiện theo lịch tổ chức; ăn uống và di chuyển tính riêng.</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "🌅",
     "nhan": "Ngắm hoàng hôn",
     "gia_tri": "Biển Bãi Trường"
    },
    {
     "icon": "📏",
     "nhan": "Trẻ em",
     "gia_tri": "Từ 130 cm trở xuống miễn phí"
    },
    {
     "icon": "🏊",
     "nhan": "Hồ bơi",
     "gia_tri": "Miễn phí"
    },
    {
     "icon": "🍹",
     "nhan": "Ăn uống",
     "gia_tri": "Tính riêng"
    }
   ],
   "field_rtvtq_mot_gia": 1,
   "field_rtvtq_nhan_nl": "Mỗi khách (cao trên 130 cm)",
   "field_rtvtq_ghi_chu_gia": "Trẻ cao từ 130 cm trở xuống vào miễn phí",
   "field_rtvtq_goi": [
    {
     "ten_goi": "Vé Sunset Sanato",
     "tieu_de": "Vé vào cổng Sunset Sanato Beach Club",
     "nhan": "Ngắm hoàng hôn",
     "mo_ta": "Vào cổng Sunset Sanato Beach Club: chụp ảnh với tượng nghệ thuật, ngắm hoàng hôn, dùng hồ bơi miễn phí.",
     "anh": 62112,
     "bao_gom": "<ul>\n<li>Vé vào cổng Sunset Sanato Beach Club</li>\n<li>Tham quan, chụp ảnh với các công trình nghệ thuật trên bãi biển</li>\n<li>Ngắm hoàng hôn trên Bãi Trường</li>\n<li>Tham gia sự kiện, hoạt động giải trí theo lịch tổ chức</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Di chuyển</li>\n<li>Ăn uống</li>\n<li>Dịch vụ thể thao trên biển</li>\n<li>Chi phí cá nhân khác</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Xuất trình vé tại cổng Sunset Sanato trong ngày đã chọn</li>\n<li>Muốn chơi thể thao biển (tự trả phí) thì đến sớm, trước hoàng hôn</li>\n<li>Mang đồ bơi, máy ảnh sạc đầy pin và sạc dự phòng</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "Giá theo trang sản phẩm Rooty Trip, đối chiếu 05/12/2026.",
   "field_rtvtq_faq": [
    {
     "hoi": "Vé Sunset Sanato bao nhiêu tiền?",
     "dap": "Vé vào cổng Sunset Sanato Beach Club giá 100.000 đ một khách (giá trên trang Rooty Trip, 12/2026). Trẻ cao từ 130 cm trở xuống vào miễn phí."
    },
    {
     "hoi": "Vé Sunset Sanato gồm những gì?",
     "dap": "Vé Sunset Sanato gồm vào cổng khu beach club, chụp ảnh với các tượng nghệ thuật trên bãi biển, ngắm hoàng hôn trên Bãi Trường và tham gia sự kiện theo lịch tổ chức. Ăn uống, di chuyển và thể thao biển tính riêng."
    },
    {
     "hoi": "Sunset Sanato Beach Club ở đâu?",
     "dap": "Sunset Sanato Beach Club nằm ở phía Bắc Bãi Trường, khu Đường Bào, bờ Tây đảo Phú Quốc, nơi mặt trời lặn thẳng xuống biển."
    },
    {
     "hoi": "Đi Sunset Sanato nên mang gì?",
     "dap": "Sunset Sanato có hồ bơi miễn phí nên mang theo đồ bơi; thêm máy ảnh sạc đầy pin, sạc dự phòng và vài bộ trang phục để chụp ảnh với các tượng nghệ thuật trên bãi biển."
    },
    {
     "hoi": "Vé Sunset Sanato có hoàn, huỷ được không?",
     "dap": "Vé Sunset Sanato không hoàn, huỷ hay đổi sau khi mua. Nếu nhà điều hành huỷ vì bất khả kháng, bạn được chọn ngày khác hoặc yêu cầu hoàn tiền."
    }
   ],
   "field_rtvtq_vh_gio": "",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>Trẻ em:</strong> cao từ 130 cm trở xuống vào miễn phí; cao hơn 130 cm tính như người lớn.</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>Hoàn, huỷ, đổi ngày:</strong> không hoàn, huỷ hay đổi sau khi mua; nếu nhà điều hành huỷ vì bất khả kháng, bạn được chọn ngày khác hoặc yêu cầu hoàn tiền.</li>\n</ul>"
  }
 },
 {
  "id": 30620,
  "fields": {
   "field_rtvtq_the_tieu_de": "Hon Thom round-trip cable car",
   "field_rtvtq_thoi_gian": "Half day",
   "field_rtvtq_the_loai": "Cable car & water park",
   "field_rtvtq_the_goc": "Best seller",
   "field_rtvtq_the_nhan": "Free Kiss Bridge ticket\nIncludes Aquatopia and Exotica Park\nFree drink",
   "field_rtvtq_the_tick": "3 cable car runs a day, 15–30 minutes each way",
   "field_rtvtq_tim": "Hon Thom cable car ticket Sun World Aquatopia Exotica",
   "field_rtvtq_noi_bat": "**See the An Thoi sea from the cable car cabin** running between Anh Duong station and Hon Thom island, about 15–30 minutes each way.\n**Play at Aquatopia water park and Exotica Park** on Hon Thom island, included in the ticket.\n**Free Kiss Bridge ticket** at Sunset Town plus **1 Sun KraftBeer** or another drink.\n**Get your QR code by email** after payment and scan it at the Anh Duong station gate, no printing needed.",
   "field_rtvtq_diem_chu": "610 Tripadvisor reviews",
   "field_rtvtq_dia_diem": "Anh Duong station, An Thoi, Phu Quoc",
   "field_rtvtq_tra_loi": "<p>The Hon Thom round-trip cable car ticket costs 850,000 VND for adults and 700,000 VND for children (1 m to under 1.4 m tall); children under 1 m go free. The ticket covers the cable car from Anh Duong station (An Thoi) to Hon Thom island and back, entry to Aquatopia water park and Exotica Park, a free Kiss Bridge ticket and 1 drink.</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "⏱️",
     "nhan": "Duration",
     "gia_tri": "Half day"
    },
    {
     "icon": "🎫",
     "nhan": "QR ticket",
     "gia_tri": "Sent by email, scan at the gate"
    },
    {
     "icon": "📏",
     "nhan": "Children",
     "gia_tri": "Under 1 m free · 1 m – under 1.4 m child ticket"
    },
    {
     "icon": "🚡",
     "nhan": "Cable car schedule",
     "gia_tri": "3 runs a day, 15–30 minutes each way"
    }
   ],
   "field_rtvtq_nhan_nl": "Adult (1.4 m and taller)",
   "field_rtvtq_nhan_te": "Child (1 m – under 1.4 m)",
   "field_rtvtq_goi": [
    {
     "ten_goi": "Round-trip Cable Car",
     "goc": "Vé cáp treo 2 chiều",
     "tieu_de": "Hon Thom round-trip cable car ticket",
     "nhan": "Most popular",
     "mo_ta": "Round-trip cable car + Aquatopia + Exotica Park + free Kiss Bridge ticket and 1 drink.",
     "bao_gom": "<ul>\n<li>Round-trip cable car Anh Duong station – Hon Thom</li>\n<li>Entry to Aquatopia water park and Exotica Park</li>\n<li>Free Kiss Bridge ticket and 1 Sun KraftBeer or another drink</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Lunch buffet at Mango restaurant</li>\n<li>Transfer to Anh Duong station and transport on the island</li>\n<li>Food, drinks and other personal expenses</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Get your QR code by email after payment</li>\n<li>Scan it at the Anh Duong station gate and take the 09:30–11:30 or 13:30–14:00 run</li>\n<li>Keep the code to scan for the return trip from Hon Thom station</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Round-trip Cable Car + Lunch buffet",
     "goc": "Vé cáp treo 2 chiều và Buffet trưa",
     "tieu_de": "Hon Thom round-trip cable car + Mango lunch buffet combo",
     "nhan": "90,000 VND cheaper than buying separately",
     "mo_ta": "Round-trip cable car + Aquatopia + Exotica Park + Mango lunch buffet 11:00–14:30 + free Kiss Bridge ticket.",
     "bao_gom": "<ul>\n<li>Round-trip cable car Anh Duong station – Hon Thom</li>\n<li>Entry to Aquatopia and Exotica Park</li>\n<li>Lunch buffet at Mango restaurant (11:00–14:30)</li>\n<li>Free Kiss Bridge ticket and 1 Sun KraftBeer or another drink</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Transfer to Anh Duong station and transport on the island</li>\n<li>Extra drinks and other personal expenses</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Get your QR code by email after payment</li>\n<li>Scan it at the Anh Duong station gate; take the morning run 09:30–11:30 to be in time for the buffet</li>\n<li>Show the code at Mango restaurant and keep it to scan for the return trip</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "Listed prices follow the Sun World price list: cable car from 01/01/2026, Mango buffet from 13/11/2026. Operating hours and rules follow the rootytrip.com product page, checked on 04/12/2026.",
   "field_rtvtq_faq": [
    {
     "hoi": "How much is the Hon Thom cable car ticket?",
     "dap": "The Hon Thom round-trip cable car ticket costs 850,000 VND for adults and 700,000 VND for children 1 m to under 1.4 m tall (Sun World price list from 01/01/2026). The round-trip combo with the Mango lunch buffet costs 1,150,000 VND for adults and 900,000 VND for children."
    },
    {
     "hoi": "Does the Hon Thom cable car ticket include Aquatopia water park?",
     "dap": "Yes. Both cable car packages include entry to Aquatopia water park and Exotica Park on Hon Thom island."
    },
    {
     "hoi": "How many cable car runs are there each day?",
     "dap": "The Hon Thom cable car runs 3 times a day between Anh Duong station (An Thoi) and Hon Thom island: morning 09:30–11:30, midday 13:30–14:00 and afternoon 15:30–17:30. Each way takes about 15–30 minutes."
    },
    {
     "hoi": "Can I cancel, get a refund or change the date of a Hon Thom cable car ticket?",
     "dap": "No. After payment the Hon Thom cable car ticket cannot be changed to another ticket type or date, and cancellation is charged 100%. If Sun World cancels for force majeure such as weather or a breakdown, you can choose another date or ask for a refund."
    },
    {
     "hoi": "Which cable car run should I take?",
     "dap": "Take the morning run (09:30–11:30) to have enough time for Aquatopia, Exotica Park and lunch, then come back on the afternoon run (15:30–17:30). The free Kiss Bridge ticket is valid before 17:30 or after 20:15, so take an early afternoon run back if you want to walk on the bridge the same day."
    },
    {
     "hoi": "Where is the Hon Thom cable car station?",
     "dap": "The departure station of the Hon Thom cable car is Anh Duong station in An Thoi, in the south of Phu Quoc, in the Sunset Town area. The ticket does not include transfers to the station."
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>Cable car:</strong> 3 runs a day: morning 09:30–11:30, midday 13:30–14:00, afternoon 15:30–17:30; about 15–30 minutes each way.</li>\n<li><strong>On the island:</strong> Aquatopia 10:00–16:45, Exotica Park 09:30–16:45, beach 09:30–16:00, Mango buffet 11:00–14:30.</li>\n<li><strong>Kiss Bridge ticket</strong> (Sunset Town): entry from 07:00 to before 17:30, or after 20:15.</li>\n<li><strong>Not allowed in the cabin:</strong> luggage longer than 80 cm or heavier than 30 kg, animals, prohibited goods, weapons, strong-smelling or frozen food, chemicals, flammable or explosive items.</li>\n<li><strong>Mango buffet</strong> is served 11:00–14:30 on Hon Thom island.</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>Children:</strong> under 1 m free; 1 m – under 1.4 m child ticket; 1.4 m and taller adult ticket.</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>Refunds, cancellations, date changes:</strong> full payment when booking; after payment the ticket type and date cannot be changed; cancellation is charged 100%; failed payments are refunded 100%. If Sun World cancels for force majeure (weather, breakdown), you can choose another date or ask for a refund.</li>\n</ul>"
  }
 },
 {
  "id": 24136,
  "fields": {
   "field_rtvtq_dm_h1": "Phu Quoc attraction tickets",
   "field_rtvtq_dm_mo_dau": "Rooty Trip sells 6 main attraction tickets in Phu Quoc: the Hon Thom cable car (from 850,000 VND), Symphony of the Sea (from 700,000 VND) and Seawalker (from 1,250,000 VND) in the south of the island; VinWonders (from 1,050,000 VND), Vinpearl Safari (from 950,000 VND) and Grand World (from 300,000 VND) in the north. These are adult prices from the Sun World and Vinpearl price lists, updated 12/2026. Choose your date, package and number of guests on the ticket page, pay online and get a QR code by email to scan at the gate.",
   "field_rtvtq_dm_seo": "<h2>How much do Phu Quoc attraction tickets cost in December 2026?</h2>\n<p>Adult tickets in Phu Quoc in December 2026 range from 300,000 VND (Essence of Vietnam show at Grand World) to 1,250,000 VND (Seawalker, experience package). Children 1 m to under 1.4 m tall buy a child ticket, and children under 1 m go free at Sun World and Vinpearl attractions.</p>\n<div class=\"rt-table-scroll\">\n<table>\n<thead><tr><th scope=\"col\">Ticket</th><th scope=\"col\">Area</th><th scope=\"col\">Adult</th><th scope=\"col\">Child 1 m – under 1.4 m</th></tr></thead>\n<tbody>\n<tr><td>Hon Thom round-trip cable car</td><td>South island</td><td>850,000 VND</td><td>700,000 VND</td></tr>\n<tr><td>Symphony of the Sea (grandstand)</td><td>South island</td><td>700,000 VND</td><td>700,000 VND</td></tr>\n<tr><td>Seawalker, experience package</td><td>South island</td><td>1,250,000 VND</td><td>1,250,000 VND (from age 4)</td></tr>\n<tr><td>VinWonders Phu Quoc</td><td>North island</td><td>1,050,000 VND</td><td>800,000 VND</td></tr>\n<tr><td>Vinpearl Safari</td><td>North island</td><td>950,000 VND</td><td>710,000 VND</td></tr>\n<tr><td>Grand World: Essence of Vietnam show</td><td>North island</td><td>300,000 VND</td><td>230,000 VND</td></tr>\n</tbody>\n</table>\n</div>\n<p class=\"rt-src\">Source: Rooty Trip price list (Sun World from 01/01/2026 and 08/11/2026; Vinpearl, Grand World from 01/10/2026; Seawalker per supplier price list), checked against the product pages on 04/12/2026.</p>\n<h3>Which tickets suit a day in the south of Phu Quoc?</h3>\n<p>The best day in the south is the Hon Thom cable car in the morning, back to Anh Duong station on the 15:30–17:30 run, then Symphony of the Sea at 19:30 in Sunset Town. Both the cable car and Symphony tickets come with a free Kiss Bridge ticket; a regular ticket enters the Kiss Bridge from 07:00 to before 17:30 or after 20:15, so watch the sunset from Sunset Town beach.</p>\n<h3>Which tickets suit a day in the north of Phu Quoc?</h3>\n<p>In the north, families with young children usually visit Vinpearl Safari in the morning (open 09:00–16:00) and VinWonders in the afternoon with the VinWonders + Safari 1-day combo, 1,500,000 VND per adult. In the evening you can stop at Grand World in the same Ganh Dau area for the Essence of Vietnam show or a gondola ride on the Venice river.</p>",
   "field_rtvtq_dm_faq": [
    {
     "hoi": "How do I receive tickets booked with Rooty Trip?",
     "dap": "After payment, Rooty Trip sends a QR code by email; show the QR code on your phone to scan at the gate, no paper ticket needed. If you have not received the code, call or message WhatsApp / Zalo 088.606.8886 (08:00–22:00 daily)."
    },
    {
     "hoi": "From what height do children need a ticket?",
     "dap": "At Sun World and Vinpearl attractions, children under 1 m go free, children 1 m to under 1.4 m buy a child ticket, and from 1.4 m an adult ticket. Seawalker has one price for all guests and only accepts children from age 4."
    },
    {
     "hoi": "Can I change the date or get a refund after buying?",
     "dap": "Hon Thom cable car tickets cannot be refunded, cancelled or changed after purchase; if Sun World suspends operations because of weather or force majeure, you can choose another date or ask for a refund. The conditions for each ticket are listed under “Operating information & rules” on its page."
    },
    {
     "hoi": "Are there senior prices?",
     "dap": "VinWonders, Vinpearl Safari and Grand World have senior prices (60 and over, show your ID card or passport at the gate); for entry tickets the senior price equals the child price. The Sun World price list currently has no separate senior price for the Hon Thom cable car or Symphony of the Sea."
    }
   ],
   "field_rtvtq_dm_ck": [
    {
     "tieu_de": "Prices from supplier price lists",
     "mo_ta": "Ticket prices come from the Sun World, Vinpearl and Seawalker price lists, with the date they apply from."
    },
    {
     "tieu_de": "QR code by email",
     "mo_ta": "Pay online, get a QR code by email and scan it at the gate, no printing needed."
    },
    {
     "tieu_de": "Support 08:00–22:00 daily",
     "mo_ta": "Hotline, Zalo, WhatsApp 088.606.8886 · email cskh@rootytrip.com · 191 Tran Hung Dao, Phu Quoc."
    }
   ]
  }
 },
 {
  "id": 24348,
  "fields": {
   "field_rtvtq_the_tieu_de": "VinWonders Phu Quoc",
   "field_rtvtq_thoi_gian": "Full day",
   "field_rtvtq_the_loai": "Theme park",
   "field_rtvtq_the_goc": "Family favourite",
   "field_rtvtq_the_nhan": "Free Teddy Bear Museum ticket\nVinWonders + Safari 1-day combo available",
   "field_rtvtq_the_tick": "Open 09:00–21:00, last entry 19:00",
   "field_rtvtq_tim": "VinWonders Phu Quoc theme park ticket",
   "field_rtvtq_noi_bat": "**Over 100 rides and games**, from gentle to thrilling, across 6 zones.\n**Sea Kingdom Palace**: a turtle-shaped aquarium with a mermaid show at 11:00 and 14:00.\n**Water park** with many tube slides, included in the ticket.\n**Once live show** at 19:00–19:20 every evening.\n**Free Teddy Bear Museum ticket** at Grand World with a single VinWonders ticket.",
   "field_rtvtq_diem_chu": "610 Tripadvisor reviews",
   "field_rtvtq_dia_diem": "Bai Dai, Ganh Dau, north of Phu Quoc island",
   "field_rtvtq_tra_loi": "<p>The VinWonders Phu Quoc ticket costs 1,050,000 VND for adults and 800,000 VND for children 1 m to under 1.4 m tall and seniors aged 60 and over; children under 1 m go free. The ticket covers entry to the ride zones, the water park and the Once show, plus a free Teddy Bear Museum ticket at Grand World. VinWonders is open 09:00–21:00, with last entry at 19:00.</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "⏱️",
     "nhan": "Opening hours",
     "gia_tri": "09:00–21:00, last entry 19:00"
    },
    {
     "icon": "🎫",
     "nhan": "QR ticket",
     "gia_tri": "Sent by email, scan at the gate"
    },
    {
     "icon": "📏",
     "nhan": "Children, seniors",
     "gia_tri": "Under 1 m free · 60 and over senior ticket"
    },
    {
     "icon": "🎭",
     "nhan": "Once show",
     "gia_tri": "19:00–19:20 every evening"
    }
   ],
   "field_rtvtq_nhan_ct": "Senior (60 and over)",
   "field_rtvtq_goi": [
    {
     "ten_goi": "VinWonders Phu Quoc ticket",
     "goc": "Vé VinWonders Phú Quốc",
     "tieu_de": "VinWonders Phu Quoc 1-day ticket",
     "nhan": "Free Teddy Bear Museum ticket",
     "mo_ta": "Entry to VinWonders: the ride zones, water park, aquarium and the Once show.",
     "bao_gom": "<ul>\n<li>Entry to VinWonders Phu Quoc on the chosen date</li>\n<li>Rides in the zones and the water park</li>\n<li>The Once live show (19:00–19:20)</li>\n<li>1 free Teddy Bear Museum ticket at Grand World</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Transfer to VinWonders</li>\n<li>Food and drinks</li>\n<li>Electric buggy inside the park (80,000–100,000 VND per guest), stroller and umbrella rental, other personal expenses</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Get your QR code by email after payment</li>\n<li>Scan it at the VinWonders gate on the chosen date, before 19:00</li>\n<li>Seniors bring an ID card or passport</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Combo VinWonders + Safari 1 day",
     "goc": "Combo VinWonders + Safari 1 ngày",
     "tieu_de": "VinWonders + Vinpearl Safari 1-day combo",
     "nhan": "Two parks in 1 day",
     "mo_ta": "Vinpearl Safari in the morning and VinWonders in the afternoon, used on the same day.",
     "bao_gom": "<ul>\n<li>Entry to Vinpearl Safari</li>\n<li>Entry to VinWonders on the same day, including the water park and the Once show</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Transfer to the two parks</li>\n<li>Food and drinks</li>\n<li>Electric buggy inside the parks, animal feeding, photos with animals</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Get your QR code by email after payment</li>\n<li>Use both parks on the chosen date only</li>\n<li>Visit Safari in the morning (open 09:00–16:00), then VinWonders in the afternoon</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "Prices follow the VinWonders – Safari price list from 01/10/2026.",
   "field_rtvtq_faq": [
    {
     "hoi": "How much is a VinWonders Phu Quoc ticket?",
     "dap": "The VinWonders Phu Quoc ticket costs 1,050,000 VND for adults and 800,000 VND for children 1 m to under 1.4 m tall and seniors aged 60 and over, from 01/10/2026; children under 1 m go free. The VinWonders + Safari 1-day combo costs 1,500,000 VND for adults and 1,100,000 VND for children and seniors."
    },
    {
     "hoi": "What time does VinWonders Phu Quoc open?",
     "dap": "VinWonders Phu Quoc is open 09:00–21:00 every day and stops admitting guests after 19:00. The Once show runs 19:00–19:20, so enter before 19:00 if you want to see it."
    },
    {
     "hoi": "Does the VinWonders ticket include the water park?",
     "dap": "Yes. The VinWonders ticket includes the rides in the zones, the water park and the Once show; food, drinks, the electric buggy and rentals are paid separately."
    },
    {
     "hoi": "Can I visit VinWonders and Safari in 1 day?",
     "dap": "Yes, if you visit Vinpearl Safari in the morning (open 09:00–16:00) and VinWonders in the afternoon. The 1-day combo covers both parks on the chosen date only."
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>VinWonders opening hours:</strong> 09:00–21:00, no entry after 19:00.</li>\n<li><strong>Once show:</strong> 19:00–19:20 at the Mystic Castle; mermaid show at Sea Kingdom Palace at 11:00 and 14:00.</li>\n<li><strong>Safari opening hours:</strong> 09:00–16:00.</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>Children:</strong> under 1 m free; 1 m – under 1.4 m child ticket; 1.4 m and taller adult ticket.</li>\n<li><strong>Seniors:</strong> 60 and over, bring an ID card or passport to show at the gate.</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>Refunds, cancellations, date changes:</strong> no refund, cancellation or date change after purchase; if the operator cancels for force majeure, you can choose another date or ask for a refund.</li>\n</ul>"
  }
 },
 {
  "id": 24349,
  "fields": {
   "field_rtvtq_the_tieu_de": "Vinpearl Safari Phu Quoc",
   "field_rtvtq_thoi_gian": "Half day",
   "field_rtvtq_the_loai": "Open-range safari park",
   "field_rtvtq_the_goc": "Family favourite",
   "field_rtvtq_the_nhan": "Free Teddy Bear Museum ticket",
   "field_rtvtq_the_tick": "Over 150 animal species, bus ride through the open zone",
   "field_rtvtq_tim": "Vinpearl Safari Phu Quoc zoo ticket",
   "field_rtvtq_noi_bat": "**People in the vehicle, animals roaming free**: ride a special vehicle through the open-range zone.\n**Animal show and Zulu dance** at 09:20, 11:20 and 15:30.\n**Feed giraffes and elephants** on site (30,000 VND per portion).\n**Kid Zoo** lets children try being animal keepers.\n**Free Teddy Bear Museum ticket** at Grand World with a single Safari ticket.",
   "field_rtvtq_diem_chu": "610 Tripadvisor reviews",
   "field_rtvtq_dia_diem": "Ganh Dau, north of Phu Quoc island",
   "field_rtvtq_tra_loi": "<p>The Vinpearl Safari Phu Quoc ticket costs 950,000 VND for adults and 710,000 VND for children 1 m to under 1.4 m tall and seniors; children under 1 m go free. The ticket covers entry to the attractions in the park and comes with a free Teddy Bear Museum ticket at Grand World. Vinpearl Safari is open 09:00–16:00; go in the morning when it is cooler.</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "⏱️",
     "nhan": "Opening hours",
     "gia_tri": "09:00–16:00"
    },
    {
     "icon": "🎫",
     "nhan": "QR ticket",
     "gia_tri": "Sent by email, scan at the gate"
    },
    {
     "icon": "📏",
     "nhan": "Children, seniors",
     "gia_tri": "Under 1 m free · 60 and over senior ticket"
    },
    {
     "icon": "🦒",
     "nhan": "Animal show",
     "gia_tri": "09:20 · 11:20 · 15:30"
    }
   ],
   "field_rtvtq_nhan_ct": "Senior (60 and over)",
   "field_rtvtq_goi": [
    {
     "ten_goi": "Safari Ticket",
     "goc": "Vé Safari",
     "tieu_de": "Vinpearl Safari Phu Quoc ticket",
     "nhan": "Free Teddy Bear Museum ticket",
     "mo_ta": "Entry to the Vinpearl Safari attractions, including the open-range zone.",
     "bao_gom": "<ul>\n<li>Entry to the Vinpearl Safari attractions</li>\n<li>1 free Teddy Bear Museum ticket at Grand World</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Transfer to Safari</li>\n<li>Feeding elephants or giraffes (30,000 VND per portion)</li>\n<li>Photos with animals (50,000 VND per photo), electric buggy (100,000 VND per guest)</li>\n<li>Food, drinks and other personal expenses</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Get your QR code by email after payment</li>\n<li>Scan it at the Safari gate between 09:00 and 16:00</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Safari + VinWonders 1-Day Combo Ticket",
     "goc": "Combo Safari + VinWonders 1 ngày",
     "tieu_de": "Vinpearl Safari + VinWonders 1-day combo",
     "nhan": "Two parks in 1 day",
     "mo_ta": "Safari in the morning, VinWonders in the afternoon, on the same day.",
     "bao_gom": "<ul>\n<li>Entry to Vinpearl Safari</li>\n<li>Entry to VinWonders on the same day, including the water park and the Once show</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Transfer to the two parks</li>\n<li>Food, drinks, electric buggy inside the parks, animal feeding</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Get your QR code by email after payment</li>\n<li>Use both parks on the chosen date only</li>\n<li>Enter Safari before 16:00; VinWonders admits guests until 19:00</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Phu Quoc Safari Ticket + Zoo Tram Ride + Priority Entrance",
     "goc": "Vé Safari Phú Quốc + Xe Zoo Trạm + Lối vào cổng ưu tiên tại Safari",
     "tieu_de": "Safari ticket + Zoo Tram + priority entrance",
     "nhan": "Less walking",
     "mo_ta": "Safari ticket with the Zoo Tram inside the park and priority entrance, plus a free Teddy Bear Museum ticket.",
     "bao_gom": "<ul>\n<li>Entry to the Vinpearl Safari attractions</li>\n<li>Zoo Tram inside the park</li>\n<li>Priority entrance at the Safari gate</li>\n<li>1 free Teddy Bear Museum ticket at Grand World</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Transfer to Safari</li>\n<li>Animal feeding, photos with animals</li>\n<li>Food, drinks and other personal expenses</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Get your QR code by email after payment</li>\n<li>Scan it at the priority entrance of the Safari gate</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Phu Quoc Night Safari Ticket",
     "goc": "Vé Night Safari Phú Quốc",
     "tieu_de": "Phu Quoc Night Safari ticket",
     "nhan": "Evening",
     "mo_ta": "Visit Vinpearl Safari in the evening.",
     "bao_gom": "<ul>\n<li>Night Safari Phu Quoc ticket on the chosen date</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Transfer to Safari</li>\n<li>Food, drinks and other personal expenses</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Get your QR code by email after payment</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "Prices follow the VinWonders – Safari price list from 01/10/2026.",
   "field_rtvtq_faq": [
    {
     "hoi": "How much is a Vinpearl Safari Phu Quoc ticket?",
     "dap": "The Vinpearl Safari ticket costs 950,000 VND for adults and 710,000 VND for children 1 m to under 1.4 m tall and seniors, from 01/10/2026; children under 1 m go free. The ticket with the Zoo Tram and priority entrance costs 1,200,000 VND for adults."
    },
    {
     "hoi": "What time does Vinpearl Safari open?",
     "dap": "Vinpearl Safari is open 09:00–16:00 every day. The animal show and Zulu dance take place at 09:20, 11:20 and 15:30."
    },
    {
     "hoi": "Is it better to visit Vinpearl Safari in the morning or the afternoon?",
     "dap": "Go in the morning when it is cooler. Around noon it gets hot and many animals rest, so they are harder to see."
    },
    {
     "hoi": "Can I bring food into Vinpearl Safari?",
     "dap": "Vinpearl Safari does not allow outside food. Families with small babies can bring a little food for the baby."
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>Safari opening hours:</strong> 09:00–16:00.</li>\n<li><strong>Animal show and Zulu dance:</strong> 09:20, 11:20 and 15:30 at the main gate area.</li>\n<li><strong>VinWonders opening hours:</strong> 09:00–21:00, no entry after 19:00.</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>Children:</strong> under 1 m free; 1 m – under 1.4 m child ticket; 1.4 m and taller adult ticket.</li>\n<li><strong>Seniors:</strong> 60 and over, bring an ID card or passport to show at the gate.</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>Refunds, cancellations, date changes:</strong> no refund, cancellation or date change after purchase; if the operator cancels for force majeure, you can choose another date or ask for a refund.</li>\n</ul>"
  }
 },
 {
  "id": 64150,
  "fields": {
   "field_rtvtq_the_tieu_de": "Symphony of the Sea show",
   "field_rtvtq_thoi_gian": "Evening",
   "field_rtvtq_the_loai": "Fireworks show on the sea",
   "field_rtvtq_the_goc": "Night show",
   "field_rtvtq_the_nhan": "Free Kiss Bridge ticket\nFree drink and popcorn",
   "field_rtvtq_the_tick": "Main show 19:30–20:05 at Sunset Town",
   "field_rtvtq_tim": "Symphony of the Sea fireworks show Sunset Town ticket",
   "field_rtvtq_noi_bat": "**A 3,000 m² stage**, 200 m long, on the sea at Sunset Town.\n**14 jet skis and 8 flyboards** perform with fireworks, music and lights.\n**Main show 19:30–20:05**, high-altitude fireworks 21:30–21:35.\n**Grandstand tickets include a free Kiss Bridge ticket**, 1 drink and popcorn.",
   "field_rtvtq_diem_chu": "610 Tripadvisor reviews",
   "field_rtvtq_dia_diem": "Sunset Town, An Thoi, south of Phu Quoc island",
   "field_rtvtq_tra_loi": "<p>The Symphony of the Sea grandstand ticket costs 700,000 VND, the same price for adults and children; children under 1 m go free. The main show runs 19:30–20:05 on the sea at Sunset Town (An Thoi). The grandstand ticket comes with a free Kiss Bridge ticket, 1 drink and popcorn; there are also packages with a dinner buffet or with Kiss of the Sea.</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "🎆",
     "nhan": "Main show",
     "gia_tri": "19:30–20:05 every evening"
    },
    {
     "icon": "🏟️",
     "nhan": "Grandstand opens",
     "gia_tri": "From 18:00, arrive 30 minutes early"
    },
    {
     "icon": "📏",
     "nhan": "Children",
     "gia_tri": "Under 1 m free"
    },
    {
     "icon": "🎁",
     "nhan": "Grandstand ticket gifts",
     "gia_tri": "Kiss Bridge ticket + drink + popcorn"
    }
   ],
   "field_rtvtq_goi": [
    {
     "ten_goi": "Symphony of the Sea Show Ticket",
     "goc": "Symphony of the Sea",
     "tieu_de": "Symphony of the Sea ticket – grandstand seat",
     "nhan": "Free Kiss Bridge ticket",
     "mo_ta": "Grandstand seat, free Kiss Bridge ticket, 1 drink and popcorn.",
     "bao_gom": "<ul>\n<li>Symphony of the Sea show ticket in the grandstand</li>\n<li>Kiss Bridge entry ticket</li>\n<li>1 drink and popcorn</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Transfers</li>\n<li>Food, drinks and personal expenses outside the package</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Get your QR code by email after payment</li>\n<li>The grandstand opens at 18:00; arrive 30 minutes early</li>\n<li>The Kiss Bridge ticket is valid from 07:00 to before 17:30, or after 20:15</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Kiss of The Sea 2-Ticket Combo",
     "goc": "Combo Kiss of The Sea (2 vé)",
     "tieu_de": "Kiss of the Sea combo (2 tickets)",
     "nhan": "800,000 VND per guest, sold in pairs",
     "mo_ta": "Combo price 1,600,000 VND for 2 guests, with a free Kiss Bridge ticket.",
     "bao_gom": "<ul>\n<li>2 Kiss of the Sea show tickets</li>\n<li>Kiss Bridge entry ticket</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Transfers</li>\n<li>Food, drinks and personal expenses outside the package</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Get your QR code by email after payment</li>\n<li>The combo is sold in pairs: book an even number of guests (2, 4, 6…)</li>\n<li>The Kiss Bridge ticket is valid from 07:00 to before 17:30, or after 20:15</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "2-Show Combo",
     "goc": "Combo 2 Show",
     "tieu_de": "2-show combo: Symphony of the Sea + Kiss of the Sea",
     "nhan": "2 shows in 1 evening",
     "mo_ta": "Watch Symphony of the Sea at 19:30 and Kiss of the Sea at 21:00, with a free Kiss Bridge ticket.",
     "bao_gom": "<ul>\n<li>Symphony of the Sea ticket</li>\n<li>Kiss of the Sea ticket</li>\n<li>Kiss Bridge entry ticket</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Transfers</li>\n<li>Food, drinks and personal expenses outside the package</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Get your QR code by email after payment</li>\n<li>The Kiss Bridge ticket is valid from 07:00 to before 17:30, or after 20:15</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Chill Show",
     "goc": "Chill Show Bãi Biển",
     "tieu_de": "Chill Show – watch from Sunset Bay beach",
     "nhan": "With food",
     "mo_ta": "Watch Symphony of the Sea from the beach with food and drinks (F&B).",
     "bao_gom": "<ul>\n<li>A spot to watch Symphony of the Sea on Sunset Bay beach</li>\n<li>Food and drinks (F&amp;B) as per the package</li>\n<li>Kiss Bridge entry ticket</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Transfers</li>\n<li>Food, drinks and personal expenses outside the package</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Get your QR code by email after payment</li>\n<li>The beach area opens at 18:00</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Dinner Show – Sunday to Thursday",
     "goc": "Dinner Show – CN đến T5",
     "tieu_de": "Dinner Show (Sunday – Thursday)",
     "nhan": "Dinner buffet",
     "mo_ta": "Symphony of the Sea + dinner buffet + free-flow drinks at Sun Bavaria.",
     "bao_gom": "<ul>\n<li>Watch Symphony of the Sea from Sun Bavaria restaurant</li>\n<li>Dinner buffet and free-flow drinks</li>\n<li>Kiss Bridge entry ticket</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Surcharge for a VIP seafront table: 800,000 VND for 4 seats, 1,600,000 VND for 8 seats, 3,200,000 VND for 16 seats</li>\n<li>Transfers</li>\n<li>Food, drinks and personal expenses outside the package</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Get your QR code by email after payment</li>\n<li>Valid Sunday to Thursday only</li>\n<li>Buffet served 18:00–21:00</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Dinner Show – Friday & Saturday",
     "goc": "Dinner Show – T6 & T7",
     "tieu_de": "Dinner Show (Friday, Saturday)",
     "nhan": "Weekend dinner buffet",
     "mo_ta": "Symphony of the Sea + dinner buffet + free-flow drinks at Sun Bavaria.",
     "bao_gom": "<ul>\n<li>Watch Symphony of the Sea from Sun Bavaria restaurant</li>\n<li>Dinner buffet and free-flow drinks</li>\n<li>Kiss Bridge entry ticket</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Surcharge for a VIP seafront table: 800,000 VND for 4 seats, 1,600,000 VND for 8 seats, 3,200,000 VND for 16 seats</li>\n<li>Transfers</li>\n<li>Food, drinks and personal expenses outside the package</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Get your QR code by email after payment</li>\n<li>Valid Friday and Saturday only</li>\n<li>Buffet served 18:00–21:00</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Night Paradise",
     "goc": "Night Paradise",
     "tieu_de": "Night Paradise: Kiss of the Sea + dinner buffet + Symphony of the Sea",
     "nhan": "The whole evening",
     "mo_ta": "Dinner buffet, free-flow drinks, and both Symphony of the Sea and Kiss of the Sea.",
     "bao_gom": "<ul>\n<li>Watch Symphony of the Sea</li>\n<li>Kiss of the Sea ticket</li>\n<li>Dinner buffet and free-flow drinks</li>\n<li>Kiss Bridge entry ticket</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Transfers</li>\n<li>Food, drinks and personal expenses outside the package</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Get your QR code by email after payment</li>\n<li>Buffet served 18:00–21:00</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Sun Paradise 2-Day Package",
     "goc": "Sun Paradise 2 ngày",
     "tieu_de": "Sun Paradise 2-day package",
     "nhan": "2-day package",
     "mo_ta": "Hon Thom round-trip cable car + Mango buffet + Kiss of the Sea + Symphony of the Sea + dinner buffet.",
     "bao_gom": "<ul>\n<li>Hon Thom round-trip cable car ticket and Mango lunch buffet</li>\n<li>Kiss of the Sea ticket</li>\n<li>Symphony of the Sea with dinner buffet and free-flow drinks</li>\n<li>Kiss Bridge entry ticket</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Transfers</li>\n<li>Food, drinks and personal expenses outside the package</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Get your QR code by email after payment</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "Prices follow the Sun World – Sunset Town and Bavaria restaurant price list from 08/11/2026.",
   "field_rtvtq_faq": [
    {
     "hoi": "How much is a Symphony of the Sea ticket?",
     "dap": "The Symphony of the Sea grandstand ticket costs 700,000 VND, the same price for adults and children; children under 1 m go free (Sun World price list from 08/11/2026). The Chill Show on the beach costs 800,000 VND, and the Dinner Show costs 1,200,000 VND (Sunday – Thursday) and 1,300,000 VND (Friday, Saturday)."
    },
    {
     "hoi": "What time is the Symphony of the Sea show?",
     "dap": "The main Symphony of the Sea show runs 19:30–20:05 on the sea at Sunset Town, with high-altitude fireworks at 21:30–21:35. The grandstand opens at 18:00."
    },
    {
     "hoi": "Does the Symphony of the Sea ticket include a Kiss Bridge ticket?",
     "dap": "Yes. The grandstand ticket comes with a free Kiss Bridge ticket, 1 drink and popcorn. The Kiss Bridge ticket is valid from 07:00 to before 17:30, or after 20:15, so you can walk on the bridge after the show."
    },
    {
     "hoi": "Can I get a refund if I cancel a Symphony of the Sea ticket?",
     "dap": "Cancel more than 24 hours ahead for an 80% refund; cancellations within 24 hours of the show, late arrivals and no-shows are not refunded. If the show is postponed because of weather, you can change the date or get a 100% refund."
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>Main show:</strong> 19:30–20:05; high-altitude fireworks 21:30–21:35.</li>\n<li><strong>The grandstand and beach</strong> open from 18:00; Sun Bavaria restaurant 17:00–23:00, buffet 18:00–21:00.</li>\n<li><strong>Kiss of the Sea:</strong> 21:00–21:30, no show on Tuesdays.</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>Children:</strong> under 1 m free; from 1 m charged as adults (only Sun Paradise has a child price for 1 m – under 1.4 m).</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>Cancellation:</strong> cancel more than 24 hours ahead for an 80% refund; cancellations within 24 hours of the show, late arrivals and no-shows are not refunded.</li>\n<li><strong>Bad weather:</strong> the show may be postponed; you can change the date or get a 100% refund if it cannot be rescheduled.</li>\n</ul>"
  }
 },
 {
  "id": 58846,
  "fields": {
   "field_rtvtq_the_tieu_de": "Grand World Phu Quoc",
   "field_rtvtq_thoi_gian": "Half day",
   "field_rtvtq_the_loai": "Night town & live show",
   "field_rtvtq_the_goc": "Night show",
   "field_rtvtq_the_nhan": "Venice river gondola\nTeddy Bear Museum",
   "field_rtvtq_the_tick": "Big evening show 20:15–21:00",
   "field_rtvtq_tim": "Grand World Phu Quoc Essence of Vietnam Teddy Bear Museum Venice ticket",
   "field_rtvtq_noi_bat": "**Essence of Vietnam show**: the big evening show at 20:15–21:00.\n**Gondola ride on the Venice canal** 09:00–12:30 and 14:00–22:00.\n**Teddy Bear Museum** open 08:00–22:00.\n**Grounds open 06:00–23:59**, with many street shows from 15:30.",
   "field_rtvtq_diem_chu": "610 Tripadvisor reviews",
   "field_rtvtq_dia_diem": "Bai Dai, Ganh Dau, north of Phu Quoc island",
   "field_rtvtq_tra_loi": "<p>The Essence of Vietnam show ticket at Grand World Phu Quoc costs 300,000 VND for adults and 230,000 VND for children 1 m to under 1.4 m tall and seniors; a Teddy Bear Museum or gondola ride ticket costs 200,000 VND, and combos of 2–3 services cost 300,000–500,000 VND. The Grand World grounds are open 06:00–23:59, and the big Essence of Vietnam show runs 20:15–21:00.</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "🕕",
     "nhan": "Grounds",
     "gia_tri": "06:00–23:59 daily"
    },
    {
     "icon": "🎭",
     "nhan": "Essence of Vietnam",
     "gia_tri": "Big show 20:15–21:00"
    },
    {
     "icon": "🛶",
     "nhan": "Gondola ride",
     "gia_tri": "09:00–12:30 · 14:00–22:00"
    },
    {
     "icon": "🧸",
     "nhan": "Teddy Bear Museum",
     "gia_tri": "08:00–22:00"
    }
   ],
   "field_rtvtq_goi": [
    {
     "ten_goi": "The Quintessence of Vietnam Show Ticket",
     "goc": "Vé show Tinh Hoa Việt Nam",
     "tieu_de": "Essence of Vietnam show ticket",
     "nhan": "Evening show",
     "mo_ta": "Big live show 20:15–21:00 at Grand World.",
     "bao_gom": "<ul>\n<li>Essence of Vietnam show (big show 20:15–21:00)</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Transfer to Grand World</li>\n<li>Electric buggy inside the grounds (100,000 VND per guest)</li>\n<li>Food, drinks and other personal expenses</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Get your QR code by email after payment</li>\n<li>Arrive before the 20:15 show time</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Teddy Bear Museum Ticket",
     "goc": "Vé bảo tàng Gấu Teddy",
     "tieu_de": "Teddy Bear Museum ticket",
     "nhan": "",
     "mo_ta": "Visit the Teddy Bear Museum, open 08:00–22:00.",
     "bao_gom": "<ul>\n<li>Teddy Bear Museum</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Transfer to Grand World</li>\n<li>Electric buggy inside the grounds (100,000 VND per guest)</li>\n<li>Food, drinks and other personal expenses</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Get your QR code by email after payment</li>\n<li>Enter the museum between 08:00 and 22:00</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Venice River Boat Ride",
     "goc": "Vé đi thuyền Gondola",
     "tieu_de": "Gondola ride on the Venice canal",
     "nhan": "",
     "mo_ta": "Ride a gondola on the Venice canal.",
     "bao_gom": "<ul>\n<li>Gondola ride on the Venice canal</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Transfer to Grand World</li>\n<li>Electric buggy inside the grounds (100,000 VND per guest)</li>\n<li>Food, drinks and other personal expenses</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Get your QR code by email after payment</li>\n<li>Board the boat between 09:00–12:30 or 14:00–22:00</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "The Quintessence of Vietnam + Teddy Bear Museum Combo",
     "goc": "Tinh Hoa Việt Nam + Bảo Tàng Gấu",
     "tieu_de": "Essence of Vietnam + Teddy Bear Museum combo",
     "nhan": "2-service combo",
     "mo_ta": "Watch the big Essence of Vietnam show and visit the Teddy Bear Museum.",
     "bao_gom": "<ul>\n<li>Essence of Vietnam show (big show 20:15–21:00)</li>\n<li>Teddy Bear Museum</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Transfer to Grand World</li>\n<li>Electric buggy inside the grounds (100,000 VND per guest)</li>\n<li>Food, drinks and other personal expenses</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Get your QR code by email after payment</li>\n<li>Use both services on the chosen date</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Venice River Boat Ride + Teddy Bear Museum Combo",
     "goc": "Chèo thuyền Venice + Bảo Tàng Gấu",
     "tieu_de": "Venice gondola ride + Teddy Bear Museum combo",
     "nhan": "2-service combo",
     "mo_ta": "Ride a gondola on the Venice canal and visit the Teddy Bear Museum.",
     "bao_gom": "<ul>\n<li>Gondola ride on the Venice canal</li>\n<li>Teddy Bear Museum</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Transfer to Grand World</li>\n<li>Electric buggy inside the grounds (100,000 VND per guest)</li>\n<li>Food, drinks and other personal expenses</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Get your QR code by email after payment</li>\n<li>Use both services on the chosen date</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Venice River Boat Ride + The Quintessence of Vietnam Combo",
     "goc": "Chèo thuyền Venice + Tinh Hoa Việt Nam",
     "tieu_de": "Venice gondola ride + Essence of Vietnam combo",
     "nhan": "2-service combo",
     "mo_ta": "Take an afternoon gondola ride, then watch the big Essence of Vietnam show.",
     "bao_gom": "<ul>\n<li>Gondola ride on the Venice canal</li>\n<li>Essence of Vietnam show (big show 20:15–21:00)</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Transfer to Grand World</li>\n<li>Electric buggy inside the grounds (100,000 VND per guest)</li>\n<li>Food, drinks and other personal expenses</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Get your QR code by email after payment</li>\n<li>Gondola ride 14:00–22:00, show at 20:15</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Venice River Boat Ride + The Quintessence of Vietnam + Teddy Bear Museum Combo",
     "goc": "Chèo thuyền Venice + Tinh Hoa Việt Nam + Bảo Tàng Gấu",
     "tieu_de": "3-service combo: Venice gondola + Essence of Vietnam + Teddy Bear Museum",
     "nhan": "All of Grand World",
     "mo_ta": "Ride a gondola, visit the Teddy Bear Museum and watch the big Essence of Vietnam show.",
     "bao_gom": "<ul>\n<li>Gondola ride on the Venice canal</li>\n<li>Teddy Bear Museum</li>\n<li>Essence of Vietnam show (big show 20:15–21:00)</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Transfer to Grand World</li>\n<li>Electric buggy inside the grounds (100,000 VND per guest)</li>\n<li>Food, drinks and other personal expenses</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Get your QR code by email after payment</li>\n<li>Use all three services on the chosen date</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Grand World Daily Tour – Phu Quoc Tron Vi",
     "goc": "Daily Tour Grand World – Phú Quốc Trọn Vị",
     "tieu_de": "Grand World daily tour – Phu Quoc Tron Vi",
     "nhan": "Day tour",
     "mo_ta": "Grand World day tour package “Phu Quoc Tron Vi”.",
     "bao_gom": "",
     "khong_bao_gom": "<ul>\n<li>Transfer to Grand World</li>\n<li>Electric buggy inside the grounds (100,000 VND per guest)</li>\n<li>Food, drinks and other personal expenses</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Get your QR code by email after payment</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Grand World Daily Tour – Phu Quoc Het Y",
     "goc": "Daily Tour Grand World – Phú Quốc Hết Ý",
     "tieu_de": "Grand World daily tour – Phu Quoc Het Y",
     "nhan": "Day tour",
     "mo_ta": "Grand World day tour package “Phu Quoc Het Y”.",
     "bao_gom": "",
     "khong_bao_gom": "<ul>\n<li>Transfer to Grand World</li>\n<li>Electric buggy inside the grounds (100,000 VND per guest)</li>\n<li>Food, drinks and other personal expenses</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Get your QR code by email after payment</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "Prices follow the Grand World Phu Quoc price list from 01/10/2026.",
   "field_rtvtq_faq": [
    {
     "hoi": "How much are Grand World Phu Quoc tickets?",
     "dap": "At Grand World, each service has its own ticket: the Essence of Vietnam show costs 300,000 VND, the Teddy Bear Museum and the gondola ride cost 200,000 VND each (adult prices, from 01/10/2026). The 3-service combo costs 500,000 VND for adults."
    },
    {
     "hoi": "What time is the Essence of Vietnam show?",
     "dap": "The big Essence of Vietnam show runs in the evening, 20:15–21:00; in the morning there is a mini show 08:00–12:00. The schedule may change with the weather."
    },
    {
     "hoi": "What time are the gondola rides at Grand World?",
     "dap": "Gondolas on the Venice canal run 09:00–12:30 and 14:00–22:00. Taking an afternoon ride and staying for the Essence of Vietnam show at 20:15 works well."
    },
    {
     "hoi": "Can I cancel or get a refund on Grand World tickets?",
     "dap": "Tickets cannot be refunded, cancelled or changed after purchase. In case of force majeure, you can change the date or ask for a refund."
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>Grand World grounds:</strong> 06:00–23:59 daily.</li>\n<li><strong>Essence of Vietnam show:</strong> big show 20:15–21:00, morning mini show 08:00–12:00.</li>\n<li><strong>Venice canal gondolas:</strong> 09:00–12:30 and 14:00–22:00.</li>\n<li><strong>Teddy Bear Museum:</strong> 08:00–22:00.</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>Children:</strong> under 1 m free; 1 m – under 1.4 m child ticket; children under 14 must be accompanied by an adult.</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>Refunds, cancellations, date changes:</strong> tickets cannot be refunded, cancelled or changed after purchase; in case of force majeure, you can change the date or ask for a refund.</li>\n</ul>"
  }
 },
 {
  "id": 30479,
  "fields": {
   "field_rtvtq_the_tieu_de": "Seawalker underwater walk",
   "field_rtvtq_thoi_gian": "Half day",
   "field_rtvtq_the_loai": "Underwater sea walk",
   "field_rtvtq_the_goc": "Sea experience",
   "field_rtvtq_the_nhan": "No swimming needed\nAges 4 to 65",
   "field_rtvtq_the_tick": "10–20 minutes on the seabed, depending on package",
   "field_rtvtq_tim": "Seawalker underwater walk coral ticket",
   "field_rtvtq_noi_bat": "**No swimming needed**: wear a special helmet, breathe normally, and your hair stays dry.\n**Walk on the seabed for 10–20 minutes** depending on the package, see the coral and feed the fish.\n**A diver goes with you** under water.\n**Standard and VIP packages** include underwater photos and video.",
   "field_rtvtq_diem_chu": "610 Tripadvisor reviews",
   "field_rtvtq_dia_diem": "Coral park, combined with a Phu Quoc island speedboat tour",
   "field_rtvtq_tra_loi": "<p>The Seawalker underwater walk ticket costs 1,250,000 VND for the Experience package (10 minutes), 1,550,000 VND for the Standard package (15 minutes, with photos and video) and 2,150,000 VND for the VIP package (20 minutes); all guests pay the same price. No swimming is needed; guests aged 4 to 65 in good health are accepted.</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "🤿",
     "nhan": "No swimming needed",
     "gia_tri": "Special diving helmet"
    },
    {
     "icon": "👨‍👩‍👧",
     "nhan": "Ages",
     "gia_tri": "4 to 65"
    },
    {
     "icon": "⏱️",
     "nhan": "Under water",
     "gia_tri": "10–20 minutes depending on package"
    },
    {
     "icon": "🚤",
     "nhan": "Combined with",
     "gia_tri": "Island speedboat tour"
    }
   ],
   "field_rtvtq_nhan_nl": "Per guest (ages 4 to 65)",
   "field_rtvtq_ghi_chu_gia": "One price for all guests",
   "field_rtvtq_goi": [
    {
     "ten_goi": "Experience Package",
     "goc": "Gói Trải nghiệm",
     "tieu_de": "Experience package – 10 minutes",
     "nhan": "First try",
     "mo_ta": "Walk on the seabed and explore the coral park for 10 minutes, and feed the fish.",
     "bao_gom": "<ul>\n<li>10-minute walk on the seabed</li>\n<li>Feeding fish under the sea</li>\n<li>Special diving helmet, diver alongside</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Underwater photos and video</li>\n<li>Transfer to the dive site (combined with the island speedboat tour)</li>\n<li>Other personal expenses</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Get your QR code by email after payment</li>\n<li>Do not take part if you have heart or respiratory conditions</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Standard Package",
     "goc": "Gói Tiêu chuẩn",
     "tieu_de": "Standard package – 15 minutes, with photos",
     "nhan": "Photos and video",
     "mo_ta": "Walk on the seabed for 15 minutes, feed the fish, with a photo and video combo.",
     "bao_gom": "<ul>\n<li>15-minute walk on the seabed</li>\n<li>Feeding fish under the sea</li>\n<li>Underwater photo and video combo</li>\n<li>Special diving helmet, diver alongside</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Transfer to the dive site (combined with the island speedboat tour)</li>\n<li>Other personal expenses</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Get your QR code by email after payment</li>\n<li>Do not take part if you have heart or respiratory conditions</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "VIP Package",
     "goc": "Gói VIP",
     "tieu_de": "VIP package – 20 minutes",
     "nhan": "Longest",
     "mo_ta": "Walk on the seabed for 20 minutes, feed the fish, bubble dance, photos and video.",
     "bao_gom": "<ul>\n<li>20-minute walk on the seabed</li>\n<li>Feeding fish under the sea</li>\n<li>Underwater bubble dance</li>\n<li>Underwater photo and video combo</li>\n<li>Special diving helmet, diver alongside</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Transfer to the dive site (combined with the island speedboat tour)</li>\n<li>Other personal expenses</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Get your QR code by email after payment</li>\n<li>Do not take part if you have heart or respiratory conditions</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "Prices follow the Seawalker underwater walk price list (wiki 04.3), checked against the product page on 05/12/2026.",
   "field_rtvtq_faq": [
    {
     "hoi": "How much is a Seawalker underwater walk ticket?",
     "dap": "The Seawalker ticket costs 1,250,000 VND for the Experience package (10 minutes), 1,550,000 VND for the Standard package (15 minutes, with photos and video) and 2,150,000 VND for the VIP package (20 minutes). All guests pay the same price."
    },
    {
     "hoi": "Can I walk on the seabed if I cannot swim?",
     "dap": "Yes. You wear a special helmet and breathe normally under water, with a diver alongside, so you do not need to swim."
    },
    {
     "hoi": "How old do children need to be for Seawalker?",
     "dap": "Seawalker accepts guests aged 4 to 65 in good health. People with heart or respiratory conditions should not take part."
    }
   ],
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>Ages:</strong> 4 to 65, in good health.</li>\n<li><strong>Health:</strong> do not take part if you have heart or respiratory conditions, because the pressure changes under water.</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>Refunds, cancellations:</strong> according to the Rooty Trip payment and refund/cancellation policy.</li>\n</ul>"
  }
 },
 {
  "id": 58833,
  "fields": {
   "field_rtvtq_the_tieu_de": "혼텀 케이블카 왕복",
   "field_rtvtq_thoi_gian": "반나절",
   "field_rtvtq_the_loai": "케이블카 & 워터파크",
   "field_rtvtq_the_goc": "인기 상품",
   "field_rtvtq_the_nhan": "키스 브리지(Kiss Bridge) 티켓 증정\nAquatopia, Exotica Park 포함\n음료 1잔 증정",
   "field_rtvtq_the_tick": "케이블카 하루 3회 운행, 편도 15–30분",
   "field_rtvtq_tim": "혼텀 케이블카 티켓 Hon Thom cable car Sun World Aquatopia Exotica",
   "field_rtvtq_noi_bat": "**케이블카 캐빈에서 안터이(An Thoi) 바다 감상**: Anh Duong 역과 혼텀 섬 사이를 운행하며, 편도 약 15–30분 걸립니다.\n**Aquatopia 워터파크와 Exotica Park**를 혼텀 섬에서 즐길 수 있으며, 티켓에 포함되어 있습니다.\n**Sunset Town의 키스 브리지(Kiss Bridge) 티켓 증정**, **Sun KraftBeer 1잔** 또는 다른 음료 1잔 증정.\n**결제 후 이메일로 QR 코드 수령**, Anh Duong 역 게이트에서 스캔하면 되며 티켓 출력은 필요 없습니다.",
   "field_rtvtq_diem_chu": "Tripadvisor 리뷰 610개",
   "field_rtvtq_dia_diem": "Anh Duong 역, An Thoi, 푸꾸옥",
   "field_rtvtq_tra_loi": "<p>혼텀 케이블카 왕복권은 성인 850,000동, 어린이(키 1 m 이상 1.4 m 미만) 700,000동이며, 키 1 m 미만 어린이는 무료입니다. 티켓에는 Anh Duong 역(An Thoi)에서 혼텀 섬까지 왕복 케이블카, Aquatopia 워터파크와 Exotica Park 입장, 키스 브리지(Kiss Bridge) 티켓과 음료 1잔 증정이 포함됩니다.</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "⏱️",
     "nhan": "소요 시간",
     "gia_tri": "반나절"
    },
    {
     "icon": "🎫",
     "nhan": "QR 티켓",
     "gia_tri": "이메일로 수령, 게이트에서 스캔"
    },
    {
     "icon": "📏",
     "nhan": "어린이 기준",
     "gia_tri": "1 m 미만 무료 · 1 m – 1.4 m 미만 어린이 요금"
    },
    {
     "icon": "🚡",
     "nhan": "케이블카 운행",
     "gia_tri": "하루 3회, 편도 15–30분"
    }
   ],
   "field_rtvtq_goi": [
    {
     "ten_goi": "혼텀 케이블카 왕복권",
     "goc": "Vé cáp treo 2 chiều",
     "tieu_de": "혼텀 케이블카 왕복권",
     "nhan": "가장 많이 선택",
     "mo_ta": "왕복 케이블카 + Aquatopia + Exotica Park + 키스 브리지(Kiss Bridge) 티켓과 음료 1잔 증정.",
     "bao_gom": "<ul>\n<li>Anh Duong 역 – 혼텀 왕복 케이블카</li>\n<li>Aquatopia 워터파크와 Exotica Park 입장</li>\n<li>키스 브리지(Kiss Bridge) 티켓과 Sun KraftBeer 1잔 또는 다른 음료 1잔 증정</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>망고(Mango) 레스토랑 점심 뷔페</li>\n<li>Anh Duong 역까지의 이동 및 섬 안 이동</li>\n<li>식사, 기타 개인 비용</li>\n</ul>",
     "cach_dung": "<ul>\n<li>결제 후 이메일로 QR 코드 수령</li>\n<li>Anh Duong 역 게이트에서 코드를 스캔하고 09:30–11:30 또는 13:30–14:00 회차 탑승</li>\n<li>혼텀 역에서 돌아올 때 다시 스캔하도록 코드 보관</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "혼텀 케이블카 왕복권 + 점심 뷔페 포함",
     "goc": "Vé cáp treo 2 chiều và Buffet trưa",
     "tieu_de": "혼텀 케이블카 왕복 + 망고(Mango) 뷔페 콤보",
     "nhan": "따로 사는 것보다 90,000동 저렴",
     "mo_ta": "왕복 케이블카 + Aquatopia + Exotica Park + 망고 점심 뷔페 11:00–14:30 + 키스 브리지(Kiss Bridge) 티켓 증정.",
     "bao_gom": "<ul>\n<li>Anh Duong 역 – 혼텀 왕복 케이블카</li>\n<li>Aquatopia와 Exotica Park 입장</li>\n<li>망고(Mango) 레스토랑 점심 뷔페(11:00–14:30)</li>\n<li>키스 브리지(Kiss Bridge) 티켓과 Sun KraftBeer 1잔 또는 다른 음료 1잔 증정</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Anh Duong 역까지의 이동 및 섬 안 이동</li>\n<li>추가 주문 음료, 기타 개인 비용</li>\n</ul>",
     "cach_dung": "<ul>\n<li>결제 후 이메일로 QR 코드 수령</li>\n<li>Anh Duong 역 게이트에서 스캔; 뷔페 시간에 맞추려면 오전 09:30–11:30 회차 추천</li>\n<li>망고 레스토랑에서 코드를 보여 주고, 돌아올 때 스캔하도록 코드 보관</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "표시 가격은 Sun World 요금표 기준입니다: 케이블카 01/01/2026부터, 망고 뷔페 단품 13/11/2026부터 적용. 운영 시간과 규정은 rootytrip.com 상품 페이지 기준이며 04/12/2026에 확인했습니다.",
   "field_rtvtq_faq": [
    {
     "hoi": "혼텀 케이블카 티켓은 얼마인가요?",
     "dap": "혼텀 케이블카 왕복권은 성인 850,000동, 키 1 m 이상 1.4 m 미만 어린이 700,000동입니다(Sun World 요금표, 01/01/2026부터 적용). 망고 점심 뷔페가 포함된 왕복 콤보는 성인 1,150,000동, 어린이 900,000동입니다."
    },
    {
     "hoi": "혼텀 케이블카 티켓에 Aquatopia 워터파크가 포함되나요?",
     "dap": "네. 케이블카가 포함된 패키지는 모두 혼텀 섬의 Aquatopia 워터파크와 Exotica Park 입장이 포함됩니다."
    },
    {
     "hoi": "혼텀 케이블카는 하루에 몇 번 운행하나요?",
     "dap": "혼텀 케이블카는 Anh Duong 역(An Thoi)과 혼텀 섬 사이를 하루 3회 운행합니다: 오전 09:30–11:30, 낮 13:30–14:00, 오후 15:30–17:30. 편도 약 15–30분 걸립니다."
    },
    {
     "hoi": "혼텀 케이블카 티켓은 환불, 취소, 날짜 변경이 되나요?",
     "dap": "안 됩니다. 결제 후에는 티켓 종류와 이용일을 바꿀 수 없고, 취소 시 100% 수수료가 부과됩니다. 날씨나 고장 같은 불가항력으로 Sun World가 운행을 취소하면 다른 날짜를 선택하거나 환불을 요청할 수 있습니다."
    },
    {
     "hoi": "혼텀 케이블카는 어느 회차를 타는 게 좋나요?",
     "dap": "오전 회차(09:30–11:30)를 타면 Aquatopia, Exotica Park, 점심까지 여유 있게 즐기고 오후 회차(15:30–17:30)로 돌아올 수 있습니다. 증정 키스 브리지(Kiss Bridge) 티켓은 17:30 전 또는 20:15 이후에 입장할 수 있으니, 같은 날 다리에 가려면 오후 이른 회차로 돌아오세요."
    },
    {
     "hoi": "혼텀 케이블카 역은 어디에 있나요?",
     "dap": "혼텀 케이블카 출발역은 푸꾸옥 남부 An Thoi의 Anh Duong 역으로, Sunset Town 구역에 있습니다. 티켓에는 역까지의 픽업이 포함되지 않습니다."
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>케이블카</strong> 하루 3회: 오전 09:30–11:30, 낮 13:30–14:00, 오후 15:30–17:30; 편도 약 15–30분.</li>\n<li><strong>섬 안:</strong> Aquatopia 10:00–16:45, Exotica Park 09:30–16:45, 해변 09:30–16:00, 망고 뷔페 11:00–14:30.</li>\n<li><strong>키스 브리지(Kiss Bridge) 티켓</strong>(Sunset Town): 07:00부터 17:30 전까지 또는 20:15 이후 입장.</li>\n<li><strong>캐빈 반입 금지:</strong> 길이 80 cm 초과 또는 무게 30 kg 초과 짐, 동물, 금지 물품, 무기, 냄새가 강하거나 냉동된 음식, 화학 물질, 인화성·폭발성 물질.</li>\n<li><strong>망고 뷔페</strong>는 혼텀 섬에서 11:00–14:30에 운영합니다.</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>어린이:</strong> 1 m 미만 무료; 1 m – 1.4 m 미만 어린이 요금; 1.4 m 이상 성인 요금.</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>환불, 취소, 날짜 변경:</strong> 예약 시 100% 결제; 결제 후 티켓 종류와 날짜 변경 불가; 취소 시 100% 수수료; 결제 오류는 100% 환불. Sun World가 불가항력(날씨, 고장)으로 취소하면 다른 날짜를 선택하거나 환불을 요청할 수 있습니다.</li>\n</ul>"
  }
 },
 {
  "id": 58836,
  "fields": {
   "field_rtvtq_the_tieu_de": "빈원더스 푸꾸옥",
   "field_rtvtq_thoi_gian": "1일",
   "field_rtvtq_the_loai": "테마파크",
   "field_rtvtq_the_goc": "가족 여행 추천",
   "field_rtvtq_the_nhan": "Teddy Bear Museum 티켓 증정\n빈원더스 + 사파리 1일 콤보 있음",
   "field_rtvtq_the_tick": "운영 09:00–21:00, 입장 마감 19:00",
   "field_rtvtq_tim": "빈원더스 푸꾸옥 테마파크 입장권 VinWonders Phu Quoc",
   "field_rtvtq_noi_bat": "**100개 이상의 놀이기구**: 가벼운 것부터 스릴 있는 것까지 6개 구역으로 나뉘어 있습니다.\n**해왕 궁전(Cung điện Hải Vương)**: 거북이 모양 아쿠아리움으로, 11:00와 14:00에 인어 공연이 있습니다.\n**워터파크**: 다양한 튜브 슬라이드가 있으며 티켓에 포함되어 있습니다.\n**Once 실경 쇼**: 매일 저녁 19:00–19:20.\n**빈원더스 단품 티켓 구매 시 그랜드월드의 Teddy Bear Museum 티켓 증정**.",
   "field_rtvtq_diem_chu": "Tripadvisor 리뷰 610개",
   "field_rtvtq_dia_diem": "Bai Dai, Ganh Dau, 푸꾸옥 북부",
   "field_rtvtq_tra_loi": "<p>빈원더스 푸꾸옥 입장권은 성인 1,050,000동, 키 1 m 이상 1.4 m 미만 어린이와 60세 이상 경로 800,000동이며, 키 1 m 미만 어린이는 무료입니다. 티켓에는 놀이기구 구역, 워터파크, Once 쇼 입장이 포함되고 그랜드월드의 Teddy Bear Museum 티켓이 증정됩니다. 빈원더스는 09:00–21:00에 운영하며 입장은 19:00까지입니다.</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "⏱️",
     "nhan": "운영 시간",
     "gia_tri": "09:00–21:00, 입장 마감 19:00"
    },
    {
     "icon": "🎫",
     "nhan": "QR 티켓",
     "gia_tri": "이메일로 수령, 게이트에서 스캔"
    },
    {
     "icon": "📏",
     "nhan": "어린이, 경로",
     "gia_tri": "1 m 미만 무료 · 60세 이상 경로 요금"
    },
    {
     "icon": "🎭",
     "nhan": "Once 쇼",
     "gia_tri": "매일 저녁 19:00–19:20"
    }
   ],
   "field_rtvtq_nhan_ct": "경로(60세 이상)",
   "field_rtvtq_goi": [
    {
     "ten_goi": "빈원더스 푸꾸옥 입장권",
     "goc": "Vé VinWonders Phú Quốc",
     "tieu_de": "빈원더스 푸꾸옥 1일 입장권",
     "nhan": "Teddy Bear Museum 티켓 증정",
     "mo_ta": "빈원더스 입장: 놀이기구 구역, 워터파크, 아쿠아리움, Once 쇼.",
     "bao_gom": "<ul>\n<li>선택한 날짜의 빈원더스 푸꾸옥 입장권</li>\n<li>각 구역의 놀이기구와 워터파크</li>\n<li>Once 실경 쇼 관람(19:00–19:20)</li>\n<li>그랜드월드 Teddy Bear Museum 티켓 1매 증정</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>빈원더스까지의 이동</li>\n<li>식사</li>\n<li>단지 내 전동카(1인 80,000–100,000동), 유모차·파라솔 대여 및 기타 개인 비용</li>\n</ul>",
     "cach_dung": "<ul>\n<li>결제 후 이메일로 QR 코드 수령</li>\n<li>선택한 날짜 19:00 전에 빈원더스 게이트에서 코드 스캔</li>\n<li>경로 고객은 신분증 또는 여권 지참</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "빈원더스 + 사파리 1일 콤보",
     "goc": "Combo VinWonders + Safari 1 ngày",
     "tieu_de": "빈원더스 + 빈펄 사파리 1일 콤보",
     "nhan": "하루에 두 공원",
     "mo_ta": "오전에는 빈펄 사파리, 오후에는 빈원더스를 같은 날 이용합니다.",
     "bao_gom": "<ul>\n<li>빈펄 사파리 입장권</li>\n<li>같은 날 빈원더스 입장권(워터파크와 Once 쇼 포함)</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>두 공원까지의 이동</li>\n<li>식사</li>\n<li>단지 내 전동카, 동물 먹이 주기, 동물과 사진 촬영</li>\n</ul>",
     "cach_dung": "<ul>\n<li>결제 후 이메일로 QR 코드 수령</li>\n<li>선택한 날짜에 두 공원 모두 이용</li>\n<li>오전에 사파리(운영 09:00–16:00), 오후에 빈원더스 추천</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "가격은 빈원더스 – 사파리 요금표 기준이며 01/10/2026부터 적용됩니다.",
   "field_rtvtq_faq": [
    {
     "hoi": "빈원더스 푸꾸옥 입장권은 얼마인가요?",
     "dap": "빈원더스 푸꾸옥 입장권은 성인 1,050,000동, 키 1 m 이상 1.4 m 미만 어린이와 60세 이상 경로 800,000동이며 01/10/2026부터 적용됩니다. 키 1 m 미만은 무료입니다. 빈원더스 + 사파리 1일 콤보는 성인 1,500,000동, 어린이와 경로 1,100,000동입니다."
    },
    {
     "hoi": "빈원더스 푸꾸옥은 몇 시에 문을 여나요?",
     "dap": "빈원더스 푸꾸옥은 매일 09:00–21:00에 운영하며 19:00 이후에는 입장할 수 없습니다. Once 쇼는 19:00–19:20이니 쇼를 보려면 19:00 전에 입장하세요."
    },
    {
     "hoi": "빈원더스 입장권에 워터파크가 포함되나요?",
     "dap": "네. 빈원더스 입장권에는 각 구역 놀이기구, 워터파크, Once 쇼가 포함됩니다. 식사, 단지 내 전동카, 대여 물품은 별도입니다."
    },
    {
     "hoi": "빈원더스와 사파리를 하루에 다 볼 수 있나요?",
     "dap": "오전에 빈펄 사파리(운영 09:00–16:00)를 보고 오후에 빈원더스로 가면 가능합니다. 1일 콤보는 선택한 날짜에 두 공원을 모두 이용하는 티켓입니다."
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>빈원더스 운영 시간:</strong> 09:00–21:00, 19:00 이후 입장 불가.</li>\n<li><strong>Once 쇼:</strong> 19:00–19:20 신비의 성(Lâu đài Huyền bí); 해왕 궁전 인어 공연 11:00, 14:00.</li>\n<li><strong>사파리 운영 시간:</strong> 09:00–16:00.</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>어린이:</strong> 1 m 미만 무료; 1 m – 1.4 m 미만 어린이 요금; 1.4 m 이상 성인 요금.</li>\n<li><strong>경로:</strong> 60세 이상, 게이트에서 신분증 또는 여권 제시.</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>환불, 취소, 날짜 변경:</strong> 구매 후 환불, 취소, 변경 불가; 운영사가 불가항력으로 취소하면 다른 날짜를 선택하거나 환불을 요청할 수 있습니다.</li>\n</ul>"
  }
 },
 {
  "id": 58839,
  "fields": {
   "field_rtvtq_the_tieu_de": "빈펄 사파리 푸꾸옥",
   "field_rtvtq_thoi_gian": "반나절",
   "field_rtvtq_the_loai": "반야생 사파리 동물원",
   "field_rtvtq_the_goc": "가족 인기",
   "field_rtvtq_the_nhan": "Teddy Bear Museum 티켓 증정",
   "field_rtvtq_the_tick": "150종 이상의 동물, 버스를 타고 동물 구역 관람",
   "field_rtvtq_tim": "빈펄 사파리 푸꾸옥 동물원 입장권 Vinpearl Safari Phu Quoc",
   "field_rtvtq_noi_bat": "**사람은 차 안에, 동물은 자유롭게**: 전용 차량을 타고 반야생 구역을 둘러봅니다.\n**동물 쇼와 줄루 댄스**: 09:20, 11:20, 15:30.\n**기린, 코끼리 먹이 주기**: 현장 구매(1회분 30,000동).\n**Kid Zoo**: 아이가 사육사 체험을 할 수 있습니다.\n**사파리 단품 티켓 구매 시 그랜드월드의 Teddy Bear Museum 티켓 증정**.",
   "field_rtvtq_diem_chu": "Tripadvisor 리뷰 610개",
   "field_rtvtq_dia_diem": "Ganh Dau, 푸꾸옥 북부",
   "field_rtvtq_tra_loi": "<p>빈펄 사파리 푸꾸옥 입장권은 성인 950,000동, 키 1 m 이상 1.4 m 미만 어린이와 경로 710,000동이며, 키 1 m 미만 어린이는 무료입니다. 티켓에는 공원 내 관람 시설 입장이 포함되고 그랜드월드의 Teddy Bear Museum 티켓이 증정됩니다. 빈펄 사파리는 09:00–16:00에 운영하며, 시원한 오전에 가는 것을 추천합니다.</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "⏱️",
     "nhan": "운영 시간",
     "gia_tri": "09:00–16:00"
    },
    {
     "icon": "🎫",
     "nhan": "QR 티켓",
     "gia_tri": "이메일로 수령, 게이트에서 스캔"
    },
    {
     "icon": "📏",
     "nhan": "어린이, 경로",
     "gia_tri": "1 m 미만 무료 · 60세 이상 경로 요금"
    },
    {
     "icon": "🦒",
     "nhan": "동물 쇼",
     "gia_tri": "09:20 · 11:20 · 15:30"
    }
   ],
   "field_rtvtq_nhan_ct": "경로(60세 이상)",
   "field_rtvtq_goi": [
    {
     "ten_goi": "사파리 입장권",
     "goc": "Vé Safari",
     "tieu_de": "빈펄 사파리 푸꾸옥 입장권",
     "nhan": "Teddy Bear Museum 티켓 증정",
     "mo_ta": "반야생 동물 구역을 포함한 빈펄 사파리 관람 시설 입장.",
     "bao_gom": "<ul>\n<li>빈펄 사파리 관람 시설 입장권</li>\n<li>그랜드월드 Teddy Bear Museum 티켓 1매 증정</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>사파리까지의 이동</li>\n<li>코끼리 또는 기린 먹이 주기(1회분 30,000동)</li>\n<li>동물과 사진 촬영(1회 50,000동), 전동카(1인 100,000동)</li>\n<li>식사, 기타 개인 비용</li>\n</ul>",
     "cach_dung": "<ul>\n<li>결제 후 이메일로 QR 코드 수령</li>\n<li>운영 시간 09:00–16:00에 사파리 게이트에서 코드 스캔</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "사파리 + 빈원더스 1일 콤보 티켓",
     "goc": "Combo Safari + VinWonders 1 ngày",
     "tieu_de": "빈펄 사파리 + 빈원더스 1일 콤보",
     "nhan": "하루에 두 공원",
     "mo_ta": "같은 날 오전에는 사파리, 오후에는 빈원더스.",
     "bao_gom": "<ul>\n<li>빈펄 사파리 입장권</li>\n<li>같은 날 빈원더스 입장권(워터파크와 Once 쇼 포함)</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>두 공원까지의 이동</li>\n<li>식사, 단지 내 전동카, 동물 먹이 주기</li>\n</ul>",
     "cach_dung": "<ul>\n<li>결제 후 이메일로 QR 코드 수령</li>\n<li>선택한 날짜에 두 공원 모두 이용</li>\n<li>사파리는 16:00 전에 입장, 빈원더스는 19:00까지 입장 가능</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "푸꾸옥 사파리 입장권 + 주 트램 탑승 + 우선 입장",
     "goc": "Vé Safari Phú Quốc + Xe Zoo Trạm + Lối vào cổng ưu tiên tại Safari",
     "tieu_de": "사파리 입장권 + Zoo Tram 탑승 + 우선 입장",
     "nhan": "덜 걷는 코스",
     "mo_ta": "사파리 입장권에 공원 내 Zoo Tram 탑승과 우선 입장 게이트 포함, Teddy Bear Museum 티켓 증정.",
     "bao_gom": "<ul>\n<li>빈펄 사파리 관람 시설 입장권</li>\n<li>공원 내 Zoo Tram 탑승</li>\n<li>사파리 우선 입장 게이트</li>\n<li>그랜드월드 Teddy Bear Museum 티켓 1매 증정</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>사파리까지의 이동</li>\n<li>동물 먹이 주기, 동물과 사진 촬영</li>\n<li>식사, 기타 개인 비용</li>\n</ul>",
     "cach_dung": "<ul>\n<li>결제 후 이메일로 QR 코드 수령</li>\n<li>사파리 게이트의 우선 입장 통로에서 코드 스캔</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "푸꾸옥 나이트 사파리 입장권",
     "goc": "Vé Night Safari Phú Quốc",
     "tieu_de": "푸꾸옥 나이트 사파리 입장권",
     "nhan": "저녁 관람",
     "mo_ta": "저녁 시간에 빈펄 사파리를 관람합니다.",
     "bao_gom": "<ul>\n<li>선택한 날짜의 푸꾸옥 나이트 사파리 입장권</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>사파리까지의 이동</li>\n<li>식사, 기타 개인 비용</li>\n</ul>",
     "cach_dung": "<ul>\n<li>결제 후 이메일로 QR 코드 수령</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "가격은 빈원더스 – 사파리 요금표 기준이며 01/10/2026부터 적용됩니다.",
   "field_rtvtq_faq": [
    {
     "hoi": "빈펄 사파리 푸꾸옥 입장권은 얼마인가요?",
     "dap": "빈펄 사파리 입장권은 성인 950,000동, 키 1 m 이상 1.4 m 미만 어린이와 경로 710,000동이며 01/10/2026부터 적용됩니다. 키 1 m 미만은 무료입니다. Zoo Tram 탑승과 우선 입장이 포함된 티켓은 성인 1,200,000동입니다."
    },
    {
     "hoi": "빈펄 사파리는 몇 시에 문을 여나요?",
     "dap": "빈펄 사파리는 매일 09:00–16:00에 운영합니다. 동물 쇼와 줄루 댄스는 09:20, 11:20, 15:30에 열립니다."
    },
    {
     "hoi": "빈펄 사파리는 오전과 오후 중 언제 가는 게 좋나요?",
     "dap": "시원한 오전에 가는 것이 좋습니다. 정오 무렵에는 햇볕이 강해 많은 동물이 쉬러 들어가 보기 어려워집니다."
    },
    {
     "hoi": "빈펄 사파리에 음식을 가지고 들어갈 수 있나요?",
     "dap": "빈펄 사파리는 음식 반입이 안 됩니다. 어린 아기와 함께하는 가족은 아기용 음식을 조금 가져갈 수 있습니다."
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>사파리 운영 시간:</strong> 09:00–16:00.</li>\n<li><strong>동물 쇼와 줄루 댄스:</strong> 09:20, 11:20, 15:30, 정문 구역.</li>\n<li><strong>빈원더스 운영 시간:</strong> 09:00–21:00, 19:00 이후 입장 불가.</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>어린이:</strong> 1 m 미만 무료; 1 m – 1.4 m 미만 어린이 요금; 1.4 m 이상 성인 요금.</li>\n<li><strong>경로:</strong> 60세 이상, 게이트에서 신분증 또는 여권 제시.</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>환불, 취소, 날짜 변경:</strong> 구매 후 환불, 취소, 변경 불가; 운영사가 불가항력으로 취소하면 다른 날짜를 선택하거나 환불을 요청할 수 있습니다.</li>\n</ul>"
  }
 },
 {
  "id": 66639,
  "fields": {
   "field_rtvtq_the_tieu_de": "Symphony of the Sea 쇼",
   "field_rtvtq_thoi_gian": "저녁",
   "field_rtvtq_the_loai": "바다 위 불꽃 쇼",
   "field_rtvtq_the_goc": "야간 쇼",
   "field_rtvtq_the_nhan": "키스 브리지(Kiss Bridge) 티켓 증정\n음료와 팝콘 증정",
   "field_rtvtq_the_tick": "Sunset Town 메인 쇼 19:30–20:05",
   "field_rtvtq_tim": "Symphony of the Sea 불꽃 쇼 티켓 Sunset Town 선셋타운",
   "field_rtvtq_noi_bat": "**3,000 m² 무대**: Sunset Town 바다 위에 200 m 길이로 펼쳐집니다.\n**제트스키 14대와 플라이보드 8대**가 불꽃, 음악, 조명과 함께 공연합니다.\n**메인 쇼 19:30–20:05**, 고공 불꽃 21:30–21:35.\n**관람석 티켓에 키스 브리지(Kiss Bridge) 티켓**, 음료 1잔과 팝콘 증정.",
   "field_rtvtq_diem_chu": "Tripadvisor 리뷰 610개",
   "field_rtvtq_dia_diem": "Sunset Town, An Thoi, 푸꾸옥 남부",
   "field_rtvtq_tra_loi": "<p>Symphony of the Sea 관람석 티켓은 700,000동으로 성인과 어린이 같은 가격이며, 키 1 m 미만 어린이는 무료입니다. 메인 쇼는 Sunset Town(An Thoi) 바다 위에서 19:30–20:05에 열립니다. 관람석 티켓에는 키스 브리지(Kiss Bridge) 티켓, 음료 1잔과 팝콘이 증정되며, 저녁 뷔페 포함 패키지나 Kiss of the Sea 포함 패키지도 있습니다.</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "🎆",
     "nhan": "메인 쇼",
     "gia_tri": "매일 저녁 19:30–20:05"
    },
    {
     "icon": "🏟️",
     "nhan": "관람석 오픈",
     "gia_tri": "18:00부터, 30분 일찍 도착 추천"
    },
    {
     "icon": "📏",
     "nhan": "어린이",
     "gia_tri": "1 m 미만 무료"
    },
    {
     "icon": "🎁",
     "nhan": "관람석 티켓 혜택",
     "gia_tri": "키스 브리지(Kiss Bridge) 티켓 + 음료 + 팝콘"
    }
   ],
   "field_rtvtq_goi": [
    {
     "ten_goi": "Symphony of The Sea 공연 티켓",
     "goc": "Symphony of the Sea",
     "tieu_de": "Symphony of the Sea 티켓 – 관람석",
     "nhan": "키스 브리지(Kiss Bridge) 티켓 증정",
     "mo_ta": "관람석 좌석, 키스 브리지(Kiss Bridge) 티켓, 음료 1잔과 팝콘 증정.",
     "bao_gom": "<ul>\n<li>관람석에서 Symphony of the Sea 쇼 관람</li>\n<li>키스 브리지(Kiss Bridge) 입장권</li>\n<li>음료 1잔과 팝콘</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>픽업</li>\n<li>패키지 외 식사와 개인 비용</li>\n</ul>",
     "cach_dung": "<ul>\n<li>결제 후 이메일로 QR 코드 수령</li>\n<li>관람석은 18:00부터 입장, 30분 일찍 도착 추천</li>\n<li>키스 브리지(Kiss Bridge) 티켓은 07:00부터 17:30 전까지 또는 20:15 이후 입장</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Kiss of The Sea 2인 콤보",
     "goc": "Combo Kiss of The Sea (2 vé)",
     "tieu_de": "Kiss of the Sea 콤보(2매)",
     "nhan": "1인 800,000동, 2인 단위 구매",
     "mo_ta": "2인 콤보 가격 1,600,000동, 키스 브리지(Kiss Bridge) 티켓 증정.",
     "bao_gom": "<ul>\n<li>Kiss of the Sea 쇼 관람권 2매</li>\n<li>키스 브리지(Kiss Bridge) 입장권</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>픽업</li>\n<li>패키지 외 식사와 개인 비용</li>\n</ul>",
     "cach_dung": "<ul>\n<li>결제 후 이메일로 QR 코드 수령</li>\n<li>2인 단위 콤보: 인원을 짝수(2, 4, 6…)로 예약</li>\n<li>키스 브리지(Kiss Bridge) 티켓은 07:00부터 17:30 전까지 또는 20:15 이후 입장</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "2개 공연 콤보",
     "goc": "Combo 2 Show",
     "tieu_de": "2개 쇼 콤보: Symphony of the Sea + Kiss of the Sea",
     "nhan": "하룻밤에 쇼 2개",
     "mo_ta": "19:30 Symphony of the Sea와 21:00 Kiss of the Sea 관람, 키스 브리지(Kiss Bridge) 티켓 증정.",
     "bao_gom": "<ul>\n<li>Symphony of the Sea 티켓</li>\n<li>Kiss of the Sea 티켓</li>\n<li>키스 브리지(Kiss Bridge) 입장권</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>픽업</li>\n<li>패키지 외 식사와 개인 비용</li>\n</ul>",
     "cach_dung": "<ul>\n<li>결제 후 이메일로 QR 코드 수령</li>\n<li>키스 브리지(Kiss Bridge) 티켓은 07:00부터 17:30 전까지 또는 20:15 이후 입장</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Chill Show",
     "goc": "Chill Show Bãi Biển",
     "tieu_de": "Chill Show – 선셋 베이(Vinh Hoang Hon) 해변에서 관람",
     "nhan": "음식 포함",
     "mo_ta": "해변에서 음식과 음료(F&B)와 함께 Symphony of the Sea 관람.",
     "bao_gom": "<ul>\n<li>선셋 베이 해변의 Symphony of the Sea 관람 자리</li>\n<li>패키지별 음식과 음료(F&amp;B)</li>\n<li>키스 브리지(Kiss Bridge) 입장권</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>픽업</li>\n<li>패키지 외 식사와 개인 비용</li>\n</ul>",
     "cach_dung": "<ul>\n<li>결제 후 이메일로 QR 코드 수령</li>\n<li>해변 구역은 18:00부터 오픈</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Dinner Show (일요일~목요일)",
     "goc": "Dinner Show – CN đến T5",
     "tieu_de": "Dinner Show(일요일 – 목요일)",
     "nhan": "저녁 뷔페",
     "mo_ta": "Sun Bavaria에서 Symphony of the Sea + 저녁 뷔페 + 무제한 음료.",
     "bao_gom": "<ul>\n<li>Sun Bavaria 레스토랑에서 Symphony of the Sea 관람</li>\n<li>저녁 뷔페와 무제한 음료</li>\n<li>키스 브리지(Kiss Bridge) 입장권</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>바다 앞 VIP 테이블 추가 요금: 4인석 800,000동, 8인석 1,600,000동, 16인석 3,200,000동</li>\n<li>픽업</li>\n<li>패키지 외 식사와 개인 비용</li>\n</ul>",
     "cach_dung": "<ul>\n<li>결제 후 이메일로 QR 코드 수령</li>\n<li>일요일부터 목요일까지만 이용 가능</li>\n<li>뷔페 운영 18:00–21:00</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Dinner Show (금요일~토요일)",
     "goc": "Dinner Show – T6 & T7",
     "tieu_de": "Dinner Show(금요일, 토요일)",
     "nhan": "주말 저녁 뷔페",
     "mo_ta": "Sun Bavaria에서 Symphony of the Sea + 저녁 뷔페 + 무제한 음료.",
     "bao_gom": "<ul>\n<li>Sun Bavaria 레스토랑에서 Symphony of the Sea 관람</li>\n<li>저녁 뷔페와 무제한 음료</li>\n<li>키스 브리지(Kiss Bridge) 입장권</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>바다 앞 VIP 테이블 추가 요금: 4인석 800,000동, 8인석 1,600,000동, 16인석 3,200,000동</li>\n<li>픽업</li>\n<li>패키지 외 식사와 개인 비용</li>\n</ul>",
     "cach_dung": "<ul>\n<li>결제 후 이메일로 QR 코드 수령</li>\n<li>금요일과 토요일에만 이용 가능</li>\n<li>뷔페 운영 18:00–21:00</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Night Paradise",
     "goc": "Night Paradise",
     "tieu_de": "Night Paradise: Kiss of the Sea + 저녁 뷔페 + Symphony of the Sea",
     "nhan": "저녁 풀코스",
     "mo_ta": "저녁 뷔페, 무제한 음료, Symphony of the Sea와 Kiss of the Sea 모두 관람.",
     "bao_gom": "<ul>\n<li>Symphony of the Sea 관람</li>\n<li>Kiss of the Sea 티켓</li>\n<li>저녁 뷔페와 무제한 음료</li>\n<li>키스 브리지(Kiss Bridge) 입장권</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>픽업</li>\n<li>패키지 외 식사와 개인 비용</li>\n</ul>",
     "cach_dung": "<ul>\n<li>결제 후 이메일로 QR 코드 수령</li>\n<li>뷔페 운영 18:00–21:00</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Sun Paradise 2일 패키지",
     "goc": "Sun Paradise 2 ngày",
     "tieu_de": "Sun Paradise 2일",
     "nhan": "2일 패키지",
     "mo_ta": "혼텀 케이블카 왕복 + 망고 뷔페 + Kiss of the Sea + Symphony of the Sea + 저녁 뷔페.",
     "bao_gom": "<ul>\n<li>혼텀 케이블카 왕복권과 망고(Mango) 점심 뷔페</li>\n<li>Kiss of the Sea 티켓</li>\n<li>저녁 뷔페와 무제한 음료를 곁들인 Symphony of the Sea 관람</li>\n<li>키스 브리지(Kiss Bridge) 입장권</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>픽업</li>\n<li>패키지 외 식사와 개인 비용</li>\n</ul>",
     "cach_dung": "<ul>\n<li>결제 후 이메일로 QR 코드 수령</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "가격은 Sun World – Sunset Town 및 Bavaria 레스토랑 요금표 기준이며 08/11/2026부터 적용됩니다.",
   "field_rtvtq_faq": [
    {
     "hoi": "Symphony of the Sea 티켓은 얼마인가요?",
     "dap": "Symphony of the Sea 관람석 티켓은 700,000동으로 성인과 어린이 같은 가격이며, 키 1 m 미만은 무료입니다(Sun World 요금표, 08/11/2026부터). 해변의 Chill Show는 800,000동, Dinner Show는 1,200,000동(일요일 – 목요일), 1,300,000동(금요일, 토요일)입니다."
    },
    {
     "hoi": "Symphony of the Sea 쇼는 몇 시에 하나요?",
     "dap": "Symphony of the Sea 메인 쇼는 Sunset Town 바다 위에서 19:30–20:05에 열리고, 고공 불꽃은 21:30–21:35입니다. 관람석은 18:00부터 입장할 수 있습니다."
    },
    {
     "hoi": "Symphony of the Sea 티켓에 키스 브리지(Kiss Bridge) 티켓이 포함되나요?",
     "dap": "네. 관람석 티켓에는 키스 브리지(Kiss Bridge) 티켓, 음료 1잔과 팝콘이 증정됩니다. 키스 브리지(Kiss Bridge)는 07:00부터 17:30 전까지 또는 20:15 이후에 입장할 수 있어, 쇼를 본 뒤 다리에 올라갈 수 있습니다."
    },
    {
     "hoi": "Symphony of the Sea 티켓을 취소하면 환불되나요?",
     "dap": "24시간 전에 취소하면 80% 환불됩니다. 공연 24시간 이내 취소, 지각, 불참은 환불되지 않습니다. 날씨로 쇼가 연기되면 날짜를 변경하거나 100% 환불받을 수 있습니다."
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>메인 쇼:</strong> 19:30–20:05; 고공 불꽃 21:30–21:35.</li>\n<li><strong>관람석과 해변</strong>은 18:00부터 오픈; Sun Bavaria 레스토랑 17:00–23:00, 뷔페 18:00–21:00.</li>\n<li><strong>Kiss of the Sea:</strong> 21:00–21:30, 화요일 휴무.</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>어린이:</strong> 1 m 미만 무료; 1 m 이상은 성인과 같은 요금(Sun Paradise만 1 m – 1.4 m 미만 어린이 요금 있음).</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>티켓 취소:</strong> 24시간 전 취소 시 80% 환불; 공연 24시간 이내 취소, 지각, 불참은 환불 불가.</li>\n<li><strong>악천후:</strong> 쇼가 임시 연기될 수 있으며, 일정을 다시 잡을 수 없으면 관람일 변경 또는 100% 환불.</li>\n</ul>"
  }
 },
 {
  "id": 58847,
  "fields": {
   "field_rtvtq_the_tieu_de": "그랜드월드 푸꾸옥",
   "field_rtvtq_thoi_gian": "반나절",
   "field_rtvtq_the_loai": "야간 거리 & 실경 쇼",
   "field_rtvtq_the_goc": "야간 쇼",
   "field_rtvtq_the_nhan": "Venice River 곤돌라 보트\nTeddy Bear Museum",
   "field_rtvtq_the_tick": "저녁 빅쇼 20:15–21:00",
   "field_rtvtq_tim": "그랜드월드 푸꾸옥 입장권 Grand World The Quintessence of Vietnam Teddy Bear Museum Venice",
   "field_rtvtq_noi_bat": "**The Quintessence of Vietnam 쇼**: 저녁 빅쇼 20:15–21:00.\n**Venice 운하 곤돌라 보트** 09:00–12:30, 14:00–22:00.\n**Teddy Bear Museum** 운영 08:00–22:00.\n**단지 운영 06:00–23:59**, 15:30부터 다양한 거리 공연.",
   "field_rtvtq_diem_chu": "Tripadvisor 리뷰 610개",
   "field_rtvtq_dia_diem": "Bai Dai, Ganh Dau, 푸꾸옥 북부",
   "field_rtvtq_tra_loi": "<p>그랜드월드 푸꾸옥의 The Quintessence of Vietnam 쇼 티켓은 성인 300,000동, 키 1 m 이상 1.4 m 미만 어린이와 경로 230,000동입니다. Teddy Bear Museum 또는 곤돌라 보트 티켓은 200,000동, 2–3개 서비스 콤보는 300,000–500,000동입니다. 그랜드월드 단지는 06:00–23:59에 운영하며, The Quintessence of Vietnam 빅쇼는 20:15–21:00에 열립니다.</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "🕕",
     "nhan": "단지 운영",
     "gia_tri": "매일 06:00–23:59"
    },
    {
     "icon": "🎭",
     "nhan": "The Quintessence of Vietnam",
     "gia_tri": "빅쇼 20:15–21:00"
    },
    {
     "icon": "🛶",
     "nhan": "곤돌라 보트",
     "gia_tri": "09:00–12:30 · 14:00–22:00"
    },
    {
     "icon": "🧸",
     "nhan": "Teddy Bear Museum",
     "gia_tri": "08:00–22:00"
    }
   ],
   "field_rtvtq_goi": [
    {
     "ten_goi": "The Quintessence of Vietnam 공연 티켓",
     "goc": "Vé show Tinh Hoa Việt Nam",
     "tieu_de": "The Quintessence of Vietnam 쇼 티켓",
     "nhan": "야간 쇼",
     "mo_ta": "그랜드월드 실경 빅쇼 20:15–21:00.",
     "bao_gom": "<ul>\n<li>The Quintessence of Vietnam 쇼(빅쇼 20:15–21:00)</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>그랜드월드까지의 이동</li>\n<li>단지 내 전동카(1인 100,000동)</li>\n<li>식사, 기타 개인 비용</li>\n</ul>",
     "cach_dung": "<ul>\n<li>결제 후 이메일로 QR 코드 수령</li>\n<li>공연 시작 20:15 전에 도착</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Teddy Bear Museum 입장권",
     "goc": "Vé bảo tàng Gấu Teddy",
     "tieu_de": "Teddy Bear Museum 입장권",
     "nhan": "",
     "mo_ta": "Teddy Bear Museum 관람, 운영 08:00–22:00.",
     "bao_gom": "<ul>\n<li>Teddy Bear Museum</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>그랜드월드까지의 이동</li>\n<li>단지 내 전동카(1인 100,000동)</li>\n<li>식사, 기타 개인 비용</li>\n</ul>",
     "cach_dung": "<ul>\n<li>결제 후 이메일로 QR 코드 수령</li>\n<li>운영 시간 08:00–22:00에 입장</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Venice River 보트 체험",
     "goc": "Vé đi thuyền Gondola",
     "tieu_de": "Venice 운하 곤돌라 보트 티켓",
     "nhan": "",
     "mo_ta": "Venice 운하에서 곤돌라 보트 타기.",
     "bao_gom": "<ul>\n<li>Venice 운하 곤돌라 보트</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>그랜드월드까지의 이동</li>\n<li>단지 내 전동카(1인 100,000동)</li>\n<li>식사, 기타 개인 비용</li>\n</ul>",
     "cach_dung": "<ul>\n<li>결제 후 이메일로 QR 코드 수령</li>\n<li>09:00–12:30 또는 14:00–22:00에 탑승</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "The Quintessence of Vietnam + Teddy Bear Museum 콤보",
     "goc": "Tinh Hoa Việt Nam + Bảo Tàng Gấu",
     "tieu_de": "The Quintessence of Vietnam + Teddy Bear Museum 콤보",
     "nhan": "2개 서비스 콤보",
     "mo_ta": "The Quintessence of Vietnam 빅쇼 관람과 Teddy Bear Museum 관람.",
     "bao_gom": "<ul>\n<li>The Quintessence of Vietnam 쇼(빅쇼 20:15–21:00)</li>\n<li>Teddy Bear Museum</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>그랜드월드까지의 이동</li>\n<li>단지 내 전동카(1인 100,000동)</li>\n<li>식사, 기타 개인 비용</li>\n</ul>",
     "cach_dung": "<ul>\n<li>결제 후 이메일로 QR 코드 수령</li>\n<li>선택한 날짜에 두 서비스 모두 이용</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Venice River 보트 + Teddy Bear Museum 콤보",
     "goc": "Chèo thuyền Venice + Bảo Tàng Gấu",
     "tieu_de": "Venice 곤돌라 보트 + Teddy Bear Museum 콤보",
     "nhan": "2개 서비스 콤보",
     "mo_ta": "Venice 운하 곤돌라 보트와 Teddy Bear Museum 관람.",
     "bao_gom": "<ul>\n<li>Venice 운하 곤돌라 보트</li>\n<li>Teddy Bear Museum</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>그랜드월드까지의 이동</li>\n<li>단지 내 전동카(1인 100,000동)</li>\n<li>식사, 기타 개인 비용</li>\n</ul>",
     "cach_dung": "<ul>\n<li>결제 후 이메일로 QR 코드 수령</li>\n<li>선택한 날짜에 두 서비스 모두 이용</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Venice River 보트 + The Quintessence of Vietnam 콤보",
     "goc": "Chèo thuyền Venice + Tinh Hoa Việt Nam",
     "tieu_de": "Venice 곤돌라 보트 + The Quintessence of Vietnam 콤보",
     "nhan": "2개 서비스 콤보",
     "mo_ta": "오후에 곤돌라 보트를 타고 The Quintessence of Vietnam 빅쇼 관람.",
     "bao_gom": "<ul>\n<li>Venice 운하 곤돌라 보트</li>\n<li>The Quintessence of Vietnam 쇼(빅쇼 20:15–21:00)</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>그랜드월드까지의 이동</li>\n<li>단지 내 전동카(1인 100,000동)</li>\n<li>식사, 기타 개인 비용</li>\n</ul>",
     "cach_dung": "<ul>\n<li>결제 후 이메일로 QR 코드 수령</li>\n<li>14:00–22:00에 보트 탑승, 20:15 쇼 관람</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Venice River 보트 + The Quintessence of Vietnam + Teddy Bear Museum 콤보",
     "goc": "Chèo thuyền Venice + Tinh Hoa Việt Nam + Bảo Tàng Gấu",
     "tieu_de": "3개 서비스 콤보: Venice 보트 + The Quintessence of Vietnam + Teddy Bear Museum",
     "nhan": "그랜드월드 풀코스",
     "mo_ta": "곤돌라 보트, Teddy Bear Museum 관람, The Quintessence of Vietnam 빅쇼 관람.",
     "bao_gom": "<ul>\n<li>Venice 운하 곤돌라 보트</li>\n<li>Teddy Bear Museum</li>\n<li>The Quintessence of Vietnam 쇼(빅쇼 20:15–21:00)</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>그랜드월드까지의 이동</li>\n<li>단지 내 전동카(1인 100,000동)</li>\n<li>식사, 기타 개인 비용</li>\n</ul>",
     "cach_dung": "<ul>\n<li>결제 후 이메일로 QR 코드 수령</li>\n<li>선택한 날짜에 세 서비스 모두 이용</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Grand World Daily Tour – Phu Quoc Tron Vi",
     "goc": "Daily Tour Grand World – Phú Quốc Trọn Vị",
     "tieu_de": "그랜드월드 데일리 투어 – Phu Quoc Tron Vi",
     "nhan": "1일 투어",
     "mo_ta": "그랜드월드 1일 투어 패키지 «Phu Quoc Tron Vi».",
     "khong_bao_gom": "<ul>\n<li>그랜드월드까지의 이동</li>\n<li>단지 내 전동카(1인 100,000동)</li>\n<li>식사, 기타 개인 비용</li>\n</ul>",
     "cach_dung": "<ul>\n<li>결제 후 이메일로 QR 코드 수령</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Grand World Daily Tour – Phu Quoc Het Y",
     "goc": "Daily Tour Grand World – Phú Quốc Hết Ý",
     "tieu_de": "그랜드월드 데일리 투어 – Phu Quoc Het Y",
     "nhan": "1일 투어",
     "mo_ta": "그랜드월드 1일 투어 패키지 «Phu Quoc Het Y».",
     "khong_bao_gom": "<ul>\n<li>그랜드월드까지의 이동</li>\n<li>단지 내 전동카(1인 100,000동)</li>\n<li>식사, 기타 개인 비용</li>\n</ul>",
     "cach_dung": "<ul>\n<li>결제 후 이메일로 QR 코드 수령</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "가격은 그랜드월드 푸꾸옥 요금표 기준이며 01/10/2026부터 적용됩니다.",
   "field_rtvtq_faq": [
    {
     "hoi": "그랜드월드 푸꾸옥 입장권은 얼마인가요?",
     "dap": "그랜드월드는 서비스별로 티켓을 따로 판매합니다: The Quintessence of Vietnam 쇼 300,000동, Teddy Bear Museum과 곤돌라 보트는 각 200,000동입니다(성인 가격, 01/10/2026부터). 3개 서비스 콤보는 성인 500,000동입니다."
    },
    {
     "hoi": "The Quintessence of Vietnam 쇼는 몇 시에 하나요?",
     "dap": "The Quintessence of Vietnam 빅쇼는 저녁 20:15–21:00에 열리고, 오전에는 08:00–12:00에 미니 쇼가 있습니다. 일정은 날씨에 따라 바뀔 수 있습니다."
    },
    {
     "hoi": "그랜드월드 곤돌라 보트는 몇 시에 타나요?",
     "dap": "Venice 운하 곤돌라 보트는 09:00–12:30, 14:00–22:00에 운행합니다. 오후에 보트를 타고 20:15 The Quintessence of Vietnam 쇼까지 보는 일정이 좋습니다."
    },
    {
     "hoi": "그랜드월드 티켓은 환불이나 취소가 되나요?",
     "dap": "구매한 티켓은 환불, 취소, 변경이 안 됩니다. 불가항력인 경우에는 날짜를 변경하거나 환불을 요청할 수 있습니다."
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>그랜드월드 단지:</strong> 매일 06:00–23:59.</li>\n<li><strong>The Quintessence of Vietnam 쇼:</strong> 빅쇼 20:15–21:00, 오전 미니 쇼 08:00–12:00.</li>\n<li><strong>Venice 운하 곤돌라 보트:</strong> 09:00–12:30, 14:00–22:00.</li>\n<li><strong>Teddy Bear Museum:</strong> 08:00–22:00.</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>어린이:</strong> 1 m 미만 무료; 1 m – 1.4 m 미만 어린이 요금; 14세 미만은 성인 동반 필수.</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>환불, 취소, 날짜 변경:</strong> 구매한 티켓은 환불, 취소, 변경 불가; 불가항력인 경우 날짜 변경 또는 환불 요청 가능.</li>\n</ul>"
  }
 },
 {
  "id": 58818,
  "fields": {
   "field_rtvtq_the_tieu_de": "바닷속 씨워킹 Seawalker",
   "field_rtvtq_thoi_gian": "반나절",
   "field_rtvtq_the_loai": "바닷속 걷기 체험",
   "field_rtvtq_the_goc": "바다 체험",
   "field_rtvtq_the_nhan": "수영 못해도 가능\n4세부터 65세까지",
   "field_rtvtq_the_tick": "패키지에 따라 바닷속 10–20분 걷기",
   "field_rtvtq_tim": "씨워킹 바닷속 걷기 산호 티켓 Seawalker Phu Quoc",
   "field_rtvtq_noi_bat": "**수영 못해도 가능**: 전용 헬멧을 쓰고 평소처럼 숨 쉬며, 머리도 젖지 않습니다.\n**패키지에 따라 바닷속 10–20분 걷기**, 산호를 보고 물고기 먹이 주기.\n**다이버가 물속에서 동행**합니다.\n**스탠다드와 VIP 패키지**는 수중 사진과 영상 촬영 포함.",
   "field_rtvtq_diem_chu": "Tripadvisor 리뷰 610개",
   "field_rtvtq_dia_diem": "산호 공원, 푸꾸옥 섬 스피드보트 투어와 함께 진행",
   "field_rtvtq_tra_loi": "<p>씨워킹 Seawalker 티켓은 체험 패키지(10분) 1,250,000동, 스탠다드 패키지(15분, 사진·영상 촬영 포함) 1,550,000동, VIP 패키지(20분) 2,150,000동이며 모든 고객 같은 가격입니다. 수영을 못해도 되며, 건강한 4세부터 65세까지 참여할 수 있습니다.</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "🤿",
     "nhan": "수영 못해도 가능",
     "gia_tri": "전용 헬멧 착용"
    },
    {
     "icon": "👨‍👩‍👧",
     "nhan": "나이",
     "gia_tri": "4세부터 65세까지"
    },
    {
     "icon": "⏱️",
     "nhan": "물속 시간",
     "gia_tri": "패키지에 따라 10–20분"
    },
    {
     "icon": "🚤",
     "nhan": "함께 진행",
     "gia_tri": "섬 스피드보트 투어"
    }
   ],
   "field_rtvtq_nhan_nl": "1인(4세부터 65세까지)",
   "field_rtvtq_ghi_chu_gia": "모든 고객 같은 가격",
   "field_rtvtq_goi": [
    {
     "ten_goi": "체험",
     "goc": "Gói Trải nghiệm",
     "tieu_de": "체험 패키지 – 10분",
     "nhan": "처음 해 보는 분께",
     "mo_ta": "바닷속을 걸으며 산호 공원 10분 탐험, 물고기 먹이 주기.",
     "bao_gom": "<ul>\n<li>바닷속 걷기 10분</li>\n<li>바닷속 물고기 먹이 주기</li>\n<li>전용 헬멧, 다이버 동행</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>수중 사진·영상 촬영</li>\n<li>다이빙 지점까지의 이동(섬 스피드보트 투어와 함께 진행)</li>\n<li>기타 개인 비용</li>\n</ul>",
     "cach_dung": "<ul>\n<li>결제 후 이메일로 QR 코드 수령</li>\n<li>심혈관 질환이나 호흡기 질환이 있으면 참여 불가</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "스탠다드",
     "goc": "Gói Tiêu chuẩn",
     "tieu_de": "스탠다드 패키지 – 15분, 사진 촬영 포함",
     "nhan": "사진과 영상 포함",
     "mo_ta": "바닷속 걷기 15분, 물고기 먹이 주기, 사진·영상 촬영 콤보.",
     "bao_gom": "<ul>\n<li>바닷속 걷기 15분</li>\n<li>바닷속 물고기 먹이 주기</li>\n<li>수중 사진·영상 촬영 콤보</li>\n<li>전용 헬멧, 다이버 동행</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>다이빙 지점까지의 이동(섬 스피드보트 투어와 함께 진행)</li>\n<li>기타 개인 비용</li>\n</ul>",
     "cach_dung": "<ul>\n<li>결제 후 이메일로 QR 코드 수령</li>\n<li>심혈관 질환이나 호흡기 질환이 있으면 참여 불가</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "VIP",
     "goc": "Gói VIP",
     "tieu_de": "VIP 패키지 – 20분",
     "nhan": "가장 긴 시간",
     "mo_ta": "바닷속 걷기 20분, 물고기 먹이 주기, 버블 댄스, 사진·영상 촬영.",
     "bao_gom": "<ul>\n<li>바닷속 걷기 20분</li>\n<li>바닷속 물고기 먹이 주기</li>\n<li>수중 버블 댄스</li>\n<li>수중 사진·영상 촬영 콤보</li>\n<li>전용 헬멧, 다이버 동행</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>다이빙 지점까지의 이동(섬 스피드보트 투어와 함께 진행)</li>\n<li>기타 개인 비용</li>\n</ul>",
     "cach_dung": "<ul>\n<li>결제 후 이메일로 QR 코드 수령</li>\n<li>심혈관 질환이나 호흡기 질환이 있으면 참여 불가</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "가격은 씨워킹 Seawalker 서비스 요금표(wiki 04.3) 기준이며 05/12/2026에 상품 페이지와 대조했습니다.",
   "field_rtvtq_faq": [
    {
     "hoi": "씨워킹 Seawalker 티켓은 얼마인가요?",
     "dap": "Seawalker 티켓은 체험 패키지(10분) 1,250,000동, 스탠다드 패키지(15분, 사진·영상 촬영 포함) 1,550,000동, VIP 패키지(20분) 2,150,000동입니다. 모든 고객 같은 가격입니다."
    },
    {
     "hoi": "수영을 못해도 바닷속 걷기를 할 수 있나요?",
     "dap": "네. 전용 헬멧을 쓰고 물속에서 평소처럼 숨을 쉬며, 다이버가 동행하므로 수영을 못해도 됩니다."
    },
    {
     "hoi": "아이는 몇 살부터 Seawalker를 할 수 있나요?",
     "dap": "Seawalker는 건강한 4세부터 65세까지 참여할 수 있습니다. 심혈관 질환이나 호흡기 질환이 있는 분은 참여하지 않는 것이 좋습니다."
    }
   ],
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>나이:</strong> 4세부터 65세까지, 건강한 분.</li>\n<li><strong>건강:</strong> 물속에 들어가면 압력이 변하므로 심혈관 질환이나 호흡기 질환이 있으면 참여 불가.</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>환불, 취소:</strong> Rooty Trip 결제 및 환불·취소 정책에 따릅니다.</li>\n</ul>"
  }
 },
 {
  "id": 45037,
  "fields": {
   "field_rtvtq_dm_h1": "푸꾸옥 입장권",
   "field_rtvtq_dm_mo_dau": "Rooty Trip은 푸꾸옥의 주요 입장권 6가지를 판매합니다: 남부의 혼텀 케이블카(850,000동부터), Symphony of the Sea(700,000동부터), 씨워킹 Seawalker(1,250,000동부터), 북부의 빈원더스(1,050,000동부터), 빈펄 사파리(950,000동부터), 그랜드월드(300,000동부터). 위 가격은 Sun World와 빈펄 요금표 기준 성인 가격이며 12/2026에 업데이트했습니다. 티켓 페이지에서 날짜, 패키지, 인원을 바로 선택하고 온라인으로 결제하면 이메일로 QR 코드를 받아 게이트에서 스캔하면 됩니다.",
   "field_rtvtq_dm_seo": "<h2>2026년 12월 푸꾸옥 입장권 가격은 얼마인가요?</h2>\n<p>2026년 12월 푸꾸옥 성인 입장권 가격은 300,000동(그랜드월드 The Quintessence of Vietnam 쇼)부터 1,250,000동(씨워킹 Seawalker 체험 패키지)까지입니다. 키 1 m 이상 1.4 m 미만 어린이는 어린이 요금이고, Sun World와 빈펄 시설에서는 키 1 m 미만 어린이가 무료입니다.</p>\n<div class=\"rt-table-scroll\">\n<table>\n<thead><tr><th scope=\"col\">티켓</th><th scope=\"col\">지역</th><th scope=\"col\">성인</th><th scope=\"col\">어린이 1 m – 1.4 m 미만</th></tr></thead>\n<tbody>\n<tr><td>혼텀 케이블카 왕복</td><td>남부</td><td>850,000동</td><td>700,000동</td></tr>\n<tr><td>Symphony of the Sea(관람석)</td><td>남부</td><td>700,000동</td><td>700,000동</td></tr>\n<tr><td>씨워킹 Seawalker 체험 패키지</td><td>남부</td><td>1,250,000동</td><td>1,250,000동(4세부터)</td></tr>\n<tr><td>빈원더스 푸꾸옥</td><td>북부</td><td>1,050,000동</td><td>800,000동</td></tr>\n<tr><td>빈펄 사파리</td><td>북부</td><td>950,000동</td><td>710,000동</td></tr>\n<tr><td>그랜드월드: The Quintessence of Vietnam 쇼</td><td>북부</td><td>300,000동</td><td>230,000동</td></tr>\n</tbody>\n</table>\n</div>\n<p class=\"rt-src\">출처: Rooty Trip 요금표(Sun World 01/01/2026 및 08/11/2026부터 적용; 빈펄, 그랜드월드 01/10/2026부터; Seawalker는 공급사 요금표 기준), 04/12/2026 상품 페이지와 대조.</p>\n<h3>푸꾸옥 남부에서 하루를 보낸다면 어떤 티켓이 좋나요?</h3>\n<p>푸꾸옥 남부에서 가장 좋은 하루 일정은 오전에 혼텀 케이블카를 타고, 15:30–17:30 회차로 Anh Duong 역에 돌아와 19:30에 Sunset Town에서 Symphony of the Sea를 보는 것입니다. 케이블카 티켓과 Symphony 티켓 모두 키스 브리지(Kiss Bridge) 티켓이 증정됩니다. 일반 티켓은 키스 브리지(Kiss Bridge)에 07:00부터 17:30 전까지 또는 20:15 이후에 입장할 수 있으므로, 일몰은 Sunset Town 해변에서 보세요.</p>\n<h3>푸꾸옥 북부에서 하루를 보낸다면 어떤 티켓이 좋나요?</h3>\n<p>푸꾸옥 북부에서는 어린아이가 있는 가족이 보통 오전에 빈펄 사파리(운영 09:00–16:00), 오후에 빈원더스를 빈원더스 + 사파리 1일 콤보(성인 1,500,000동)로 함께 이용합니다. 저녁에는 같은 Ganh Dau 지역의 그랜드월드에 들러 The Quintessence of Vietnam 쇼를 보거나 Venice 운하에서 곤돌라 보트를 탈 수 있습니다.</p>",
   "field_rtvtq_dm_faq": [
    {
     "hoi": "Rooty Trip에서 예약한 입장권은 어떻게 받나요?",
     "dap": "결제 후 Rooty Trip이 이메일로 QR 코드를 보내 드립니다. 휴대폰의 QR 코드를 게이트에서 스캔하면 되며 종이 티켓은 필요 없습니다. 코드를 받지 못했다면 전화 또는 WhatsApp / Zalo 088.606.8886으로 연락하세요(매일 08:00–22:00)."
    },
    {
     "hoi": "아이는 키가 몇 cm부터 티켓을 사야 하나요?",
     "dap": "Sun World와 빈펄 시설에서는 키 1 m 미만 어린이는 무료, 1 m 이상 1.4 m 미만은 어린이 요금, 1.4 m 이상은 성인 요금입니다. Seawalker는 모든 고객 같은 가격이며 4세 이상만 참여할 수 있습니다."
    },
    {
     "hoi": "구매한 티켓은 날짜 변경이나 환불이 되나요?",
     "dap": "혼텀 케이블카 티켓은 구매 후 환불, 취소, 변경이 안 됩니다. 날씨나 불가항력으로 Sun World가 운행을 중단하면 다른 날짜를 선택하거나 환불을 요청할 수 있습니다. 티켓별 조건은 각 티켓 페이지의 «운영 정보 & 규정» 항목에 나와 있습니다."
    },
    {
     "hoi": "경로 요금이 따로 있나요?",
     "dap": "빈원더스, 빈펄 사파리, 그랜드월드는 경로 요금이 있습니다(60세 이상, 게이트에서 신분증 또는 여권 제시). 입장권의 경로 요금은 어린이 요금과 같습니다. 현재 Sun World 요금표에는 혼텀 케이블카와 Symphony of the Sea의 별도 경로 요금이 없습니다."
    }
   ],
   "field_rtvtq_dm_ck": [
    {
     "tieu_de": "공급사 요금표 기준 가격",
     "mo_ta": "티켓 가격은 Sun World, 빈펄, Seawalker 공급사 요금표에서 가져오며 적용 날짜를 함께 표시합니다."
    },
    {
     "tieu_de": "이메일로 QR 코드 발송",
     "mo_ta": "온라인으로 결제하고 이메일로 QR 코드를 받아 게이트에서 스캔하세요. 티켓 출력은 필요 없습니다."
    },
    {
     "tieu_de": "매일 08:00–22:00 고객 지원",
     "mo_ta": "Hotline, Zalo, WhatsApp 088.606.8886 · 이메일 cskh@rootytrip.com · 191 Tran Hung Dao, Phu Quoc."
    }
   ]
  }
 },
 {
  "id": 66216,
  "fields": {
   "field_rtvtq_the_tieu_de": "Hon Thom 往返缆车",
   "field_rtvtq_thoi_gian": "半天",
   "field_rtvtq_the_loai": "缆车与水上乐园",
   "field_rtvtq_the_goc": "热销",
   "field_rtvtq_the_nhan": "赠送亲吻桥（Kiss Bridge）门票\n含 Aquatopia 与 Exotica Park\n赠送 1 份饮品",
   "field_rtvtq_the_tick": "缆车每天 3 个班次，单程 15–30 分钟",
   "field_rtvtq_tim": "富国岛 Hon Thom 缆车票 Sun World Aquatopia Exotica",
   "field_rtvtq_noi_bat": "**在缆车车厢里欣赏 An Thoi 海景**，缆车往返于 Anh Duong 站与 Hon Thom 岛之间，单程约 15–30 分钟。\n**畅玩 Hon Thom 岛上的 Aquatopia 水上乐园和 Exotica Park**，已含在门票内。\n**赠送 Sunset Town 亲吻桥（Kiss Bridge）门票**，以及 **1 份 Sun KraftBeer 啤酒**或其他饮品 1 份。\n**付款后通过电子邮件接收二维码**，在 Anh Duong 站闸口扫码即可，无需打印门票。",
   "field_rtvtq_diem_chu": "Tripadvisor 610 条评价",
   "field_rtvtq_dia_diem": "富国岛 An Thoi，Anh Duong 站",
   "field_rtvtq_tra_loi": "<p>Hon Thom 往返缆车票成人 850,000 越南盾，儿童（身高 1 米至 1.4 米以下）700,000 越南盾，身高 1 米以下儿童免费。门票包含从 Anh Duong 站（An Thoi）往返 Hon Thom 岛的缆车、Aquatopia 水上乐园和 Exotica Park 门票，并赠送亲吻桥（Kiss Bridge）门票和 1 份饮品。</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "⏱️",
     "nhan": "游玩时长",
     "gia_tri": "半天"
    },
    {
     "icon": "🎫",
     "nhan": "二维码门票",
     "gia_tri": "通过电子邮件接收，闸口扫码"
    },
    {
     "icon": "📏",
     "nhan": "儿童规定",
     "gia_tri": "1 米以下免费 · 1 米至 1.4 米以下购买儿童票"
    },
    {
     "icon": "🚡",
     "nhan": "缆车时刻",
     "gia_tri": "每天 3 个班次，单程 15–30 分钟"
    }
   ],
   "field_rtvtq_goi": [
    {
     "ten_goi": "往返缆车票",
     "goc": "Vé cáp treo 2 chiều",
     "tieu_de": "Hon Thom 往返缆车票",
     "nhan": "最多人选择",
     "mo_ta": "往返缆车 + Aquatopia + Exotica Park + 赠送亲吻桥（Kiss Bridge）门票和 1 份饮品。",
     "bao_gom": "<ul>\n<li>Anh Duong 站 – Hon Thom 往返缆车</li>\n<li>Aquatopia 水上乐园和 Exotica Park 门票</li>\n<li>赠送亲吻桥（Kiss Bridge）门票，以及 1 份 Sun KraftBeer 啤酒或其他饮品 1 份</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Mango 餐厅午餐自助餐</li>\n<li>前往 Anh Duong 站的交通及岛上交通</li>\n<li>餐饮及其他个人消费</li>\n</ul>",
     "cach_dung": "<ul>\n<li>付款后通过电子邮件接收二维码</li>\n<li>在 Anh Duong 站闸口扫码，乘坐 09:30–11:30 或 13:30–14:00 班次</li>\n<li>保留二维码，返程时在 Hon Thom 站扫码</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "往返缆车票 + 自助午餐",
     "goc": "Vé cáp treo 2 chiều và Buffet trưa",
     "tieu_de": "Hon Thom 往返缆车 + Mango 自助午餐套票",
     "nhan": "比单独购买便宜 90,000 越南盾",
     "mo_ta": "往返缆车 + Aquatopia + Exotica Park + Mango 自助午餐（11:00–14:30）+ 赠送亲吻桥（Kiss Bridge）门票。",
     "bao_gom": "<ul>\n<li>Anh Duong 站 – Hon Thom 往返缆车</li>\n<li>Aquatopia 和 Exotica Park 门票</li>\n<li>Mango 餐厅自助午餐（11:00–14:30）</li>\n<li>赠送亲吻桥（Kiss Bridge）门票，以及 1 份 Sun KraftBeer 啤酒或其他饮品 1 份</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>前往 Anh Duong 站的交通及岛上交通</li>\n<li>额外点的饮品及其他个人消费</li>\n</ul>",
     "cach_dung": "<ul>\n<li>付款后通过电子邮件接收二维码</li>\n<li>在 Anh Duong 站闸口扫码；建议乘坐上午 09:30–11:30 班次，以便赶上自助餐</li>\n<li>在 Mango 餐厅出示二维码，并保留二维码用于返程扫码</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "标价依据 Sun World 价目表：缆车自 01/01/2026 起适用，Mango 自助餐单买自 13/11/2026 起适用。运营时间和规定依据 rootytrip.com 产品页面，核对日期 04/12/2026。",
   "field_rtvtq_faq": [
    {
     "hoi": "Hon Thom 缆车票多少钱？",
     "dap": "Hon Thom 往返缆车票成人 850,000 越南盾，身高 1 米至 1.4 米以下儿童 700,000 越南盾（Sun World 价目表，自 01/01/2026 起适用）。往返缆车含 Mango 自助午餐的套票成人 1,150,000 越南盾，儿童 900,000 越南盾。"
    },
    {
     "hoi": "Hon Thom 缆车票包含 Aquatopia 水上乐园吗？",
     "dap": "包含。两种缆车套餐都包含 Hon Thom 岛上 Aquatopia 水上乐园和 Exotica Park 的门票。"
    },
    {
     "hoi": "Hon Thom 缆车每天有几个班次？",
     "dap": "Hon Thom 缆车每天在 Anh Duong 站（An Thoi）与 Hon Thom 岛之间运行 3 个班次：上午 09:30–11:30、中午 13:30–14:00 和下午 15:30–17:30。单程约 15–30 分钟。"
    },
    {
     "hoi": "Hon Thom 缆车票可以退票、取消或改期吗？",
     "dap": "不可以。付款后，Hon Thom 缆车票不能更换票种或使用日期，取消收取 100% 费用。如果 Sun World 因天气或故障等不可抗力取消运营，您可以改选其他日期或申请退款。"
    },
    {
     "hoi": "Hon Thom 缆车应该坐哪个班次？",
     "dap": "建议乘坐上午班次（09:30–11:30），这样有足够时间玩 Aquatopia、Exotica Park 和吃午餐，再乘下午班次（15:30–17:30）返回。赠送的亲吻桥（Kiss Bridge）门票可在 17:30 前或 20:15 后使用，若想当天上桥，请乘下午较早的班次返回。"
    },
    {
     "hoi": "Hon Thom 缆车站在哪里？",
     "dap": "Hon Thom 缆车的出发站是 Anh Duong 站，位于富国岛南部 An Thoi 的 Sunset Town 区域。门票不含前往缆车站的接送。"
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>缆车</strong>每天 3 个班次：上午 09:30–11:30，中午 13:30–14:00，下午 15:30–17:30；单程约 15–30 分钟。</li>\n<li><strong>岛上：</strong>Aquatopia 10:00–16:45，Exotica Park 09:30–16:45，海滩 09:30–16:00，Mango 自助餐 11:00–14:30。</li>\n<li><strong>亲吻桥（Kiss Bridge）门票</strong>（Sunset Town）：07:00 至 17:30 前入场，或 20:15 后入场。</li>\n<li><strong>禁止带入车厢：</strong>长度超过 80 厘米或重量超过 30 公斤的行李、动物、违禁品、武器、气味浓烈或冷冻的食品、化学品、易燃易爆物品。</li>\n<li><strong>Mango 自助餐</strong>在 Hon Thom 岛上供应，时间 11:00–14:30。</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>儿童：</strong>身高 1 米以下免费；1 米至 1.4 米以下购买儿童票；1.4 米及以上购买成人票。</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>退票、取消、改期：</strong>预订时全额付款；付款后不能更换票种或日期；取消收取 100% 费用；付款失败全额退款。如果 Sun World 因不可抗力（天气、故障）取消运营，您可以改选其他日期或申请退款。</li>\n</ul>"
  }
 },
 {
  "id": 66437,
  "fields": {
   "field_rtvtq_the_tieu_de": "VinWonders 富国岛",
   "field_rtvtq_thoi_gian": "1 天",
   "field_rtvtq_the_loai": "主题乐园",
   "field_rtvtq_the_goc": "适合家庭",
   "field_rtvtq_the_nhan": "赠送 Teddy Bear Museum 泰迪熊博物馆门票\n有 VinWonders + Safari 一日联票",
   "field_rtvtq_the_tick": "开放时间 09:00–21:00，19:00 停止入园",
   "field_rtvtq_tim": "富国岛 VinWonders 主题乐园门票 VinWonders Phu Quoc",
   "field_rtvtq_noi_bat": "**100 多项游乐设施**，从轻松项目到刺激项目，分布在 6 个园区。\n**海王宫**：海龟造型水族馆，11:00 和 14:00 有美人鱼表演。\n**水上乐园**有多条管道滑梯，已含在门票内。\n**Once 实景秀**每晚 19:00–19:20 上演。\n**单买 VinWonders 门票赠送** Grand World 的 **Teddy Bear Museum 泰迪熊博物馆门票**。",
   "field_rtvtq_diem_chu": "Tripadvisor 610 条评价",
   "field_rtvtq_dia_diem": "富国岛北部 Ganh Dau，Bai Dai",
   "field_rtvtq_tra_loi": "<p>VinWonders 富国岛门票成人 1,050,000 越南盾，身高 1 米至 1.4 米以下儿童及 60 岁以上老人 800,000 越南盾；身高 1 米以下儿童免费。门票包含各游乐园区、水上乐园和 Once 实景秀，并赠送 Grand World 的 Teddy Bear Museum 泰迪熊博物馆门票。VinWonders 开放时间 09:00–21:00，19:00 停止入园。</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "⏱️",
     "nhan": "开放时间",
     "gia_tri": "09:00–21:00，19:00 停止入园"
    },
    {
     "icon": "🎫",
     "nhan": "二维码门票",
     "gia_tri": "通过电子邮件接收，闸口扫码"
    },
    {
     "icon": "📏",
     "nhan": "儿童、老人",
     "gia_tri": "1 米以下免费 · 60 岁以上购买老人票"
    },
    {
     "icon": "🎭",
     "nhan": "Once 实景秀",
     "gia_tri": "每晚 19:00–19:20"
    }
   ],
   "field_rtvtq_nhan_ct": "老年人（60 岁及以上）",
   "field_rtvtq_goi": [
    {
     "ten_goi": "VinWonders 富国岛门票",
     "goc": "Vé VinWonders Phú Quốc",
     "tieu_de": "VinWonders 富国岛一日门票",
     "nhan": "赠送泰迪熊博物馆门票",
     "mo_ta": "VinWonders 入园：各游乐园区、水上乐园、水族馆和 Once 实景秀。",
     "bao_gom": "<ul>\n<li>所选日期的 VinWonders 富国岛入园门票</li>\n<li>各园区游乐设施和水上乐园</li>\n<li>观看 Once 实景秀（19:00–19:20）</li>\n<li>赠送 1 张 Grand World 的 Teddy Bear Museum 泰迪熊博物馆门票</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>前往 VinWonders 的交通</li>\n<li>餐饮</li>\n<li>园区电瓶车（每人 80,000–100,000 越南盾）、婴儿车和遮阳伞租赁及其他个人消费</li>\n</ul>",
     "cach_dung": "<ul>\n<li>付款后通过电子邮件接收二维码</li>\n<li>在所选日期 19:00 前到 VinWonders 闸口扫码</li>\n<li>老年游客请携带身份证或护照</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "VinWonders + Safari 一日联票",
     "goc": "Combo VinWonders + Safari 1 ngày",
     "tieu_de": "VinWonders + Vinpearl Safari 一日联票",
     "nhan": "一天玩两个乐园",
     "mo_ta": "上午游 Vinpearl Safari，下午玩 VinWonders，须在同一天使用。",
     "bao_gom": "<ul>\n<li>Vinpearl Safari 入园门票</li>\n<li>同日 VinWonders 入园门票，含水上乐园和 Once 实景秀</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>前往两个乐园的交通</li>\n<li>餐饮</li>\n<li>园区电瓶车、喂食动物、与动物合影</li>\n</ul>",
     "cach_dung": "<ul>\n<li>付款后通过电子邮件接收二维码</li>\n<li>两个乐园须在所选日期当天使用</li>\n<li>建议上午去 Safari（开放 09:00–16:00），下午去 VinWonders</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "价格依据 VinWonders – Safari 价目表，自 01/10/2026 起适用。",
   "field_rtvtq_faq": [
    {
     "hoi": "VinWonders 富国岛门票多少钱？",
     "dap": "VinWonders 富国岛门票成人 1,050,000 越南盾，身高 1 米至 1.4 米以下儿童及 60 岁以上老人 800,000 越南盾，自 01/10/2026 起适用；身高 1 米以下儿童免费。VinWonders + Safari 一日联票成人 1,500,000 越南盾，儿童及老人 1,100,000 越南盾。"
    },
    {
     "hoi": "VinWonders 富国岛几点开门？",
     "dap": "VinWonders 富国岛每天 09:00–21:00 开放，19:00 后停止入园。Once 实景秀 19:00–19:20 上演，想看的话请在 19:00 前入园。"
    },
    {
     "hoi": "VinWonders 门票包含水上乐园吗？",
     "dap": "包含。VinWonders 门票包含各园区游乐设施、水上乐园和 Once 实景秀；餐饮、园区电瓶车和物品租赁另行收费。"
    },
    {
     "hoi": "一天能玩完 VinWonders 和 Safari 吗？",
     "dap": "可以，上午去 Vinpearl Safari（开放 09:00–16:00），下午再去 VinWonders。一日联票须在所选日期当天使用两个乐园。"
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>VinWonders 开放时间：</strong>09:00–21:00，19:00 后停止入园。</li>\n<li><strong>Once 实景秀：</strong>19:00–19:20，在神秘城堡上演；海王宫美人鱼表演 11:00 和 14:00。</li>\n<li><strong>Safari 开放时间：</strong>09:00–16:00。</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>儿童：</strong>身高 1 米以下免费；1 米至 1.4 米以下购买儿童票；1.4 米及以上购买成人票。</li>\n<li><strong>老年人：</strong>60 岁及以上，请携带身份证或护照在闸口出示。</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>退票、取消、改期：</strong>购买后不可退票、取消或改期；如运营方因不可抗力取消，您可以改选其他日期或申请退款。</li>\n</ul>"
  }
 },
 {
  "id": 66370,
  "fields": {
   "field_rtvtq_the_tieu_de": "Vinpearl Safari 富国岛",
   "field_rtvtq_thoi_gian": "半天",
   "field_rtvtq_the_loai": "半开放式野生动物园",
   "field_rtvtq_the_goc": "家庭最爱",
   "field_rtvtq_the_nhan": "赠送 Teddy Bear Museum 泰迪熊博物馆门票",
   "field_rtvtq_the_tick": "150 多种动物，乘巴士进入动物放养区",
   "field_rtvtq_tim": "富国岛野生动物园门票 Vinpearl Safari Phu Quoc",
   "field_rtvtq_noi_bat": "**人在车中，动物自由放养**：乘专用车辆进入半开放式野生区。\n**动物表演和祖鲁舞**在 09:20、11:20 和 15:30 上演。\n**现场喂长颈鹿、大象**（每份 30,000 越南盾）。\n**Kid Zoo** 让孩子体验当一回动物饲养员。\n**单买 Safari 门票赠送** Grand World 的 **Teddy Bear Museum 泰迪熊博物馆门票**。",
   "field_rtvtq_diem_chu": "Tripadvisor 610 条评价",
   "field_rtvtq_dia_diem": "富国岛北部 Ganh Dau",
   "field_rtvtq_tra_loi": "<p>Vinpearl Safari 富国岛门票成人 950,000 越南盾，身高 1 米至 1.4 米以下儿童及老人 710,000 越南盾；身高 1 米以下儿童免费。门票包含园内各参观点，并赠送 Grand World 的 Teddy Bear Museum 泰迪熊博物馆门票。Vinpearl Safari 开放时间 09:00–16:00，建议上午天气凉爽时前往。</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "⏱️",
     "nhan": "开放时间",
     "gia_tri": "09:00–16:00"
    },
    {
     "icon": "🎫",
     "nhan": "二维码门票",
     "gia_tri": "通过电子邮件接收，闸口扫码"
    },
    {
     "icon": "📏",
     "nhan": "儿童、老人",
     "gia_tri": "1 米以下免费 · 60 岁以上购买老人票"
    },
    {
     "icon": "🦒",
     "nhan": "动物表演",
     "gia_tri": "09:20 · 11:20 · 15:30"
    }
   ],
   "field_rtvtq_nhan_ct": "老年人（60 岁及以上）",
   "field_rtvtq_goi": [
    {
     "ten_goi": "野生动物园门票",
     "goc": "Vé Safari",
     "tieu_de": "Vinpearl Safari 富国岛门票",
     "nhan": "赠送泰迪熊博物馆门票",
     "mo_ta": "Vinpearl Safari 各参观点门票，包括半开放式野生动物区。",
     "bao_gom": "<ul>\n<li>Vinpearl Safari 各参观点门票</li>\n<li>赠送 1 张 Grand World 的 Teddy Bear Museum 泰迪熊博物馆门票</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>前往 Safari 的交通</li>\n<li>喂大象或长颈鹿（每份 30,000 越南盾）</li>\n<li>与动物合影（每次 50,000 越南盾）、电瓶车（每人 100,000 越南盾）</li>\n<li>餐饮及其他个人消费</li>\n</ul>",
     "cach_dung": "<ul>\n<li>付款后通过电子邮件接收二维码</li>\n<li>在 09:00–16:00 期间到 Safari 闸口扫码</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "野生动物园 + VinWonders 一日套票",
     "goc": "Combo Safari + VinWonders 1 ngày",
     "tieu_de": "Vinpearl Safari + VinWonders 一日联票",
     "nhan": "一天玩两个乐园",
     "mo_ta": "上午游 Safari，下午玩 VinWonders，须在同一天使用。",
     "bao_gom": "<ul>\n<li>Vinpearl Safari 入园门票</li>\n<li>同日 VinWonders 入园门票，含水上乐园和 Once 实景秀</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>前往两个乐园的交通</li>\n<li>餐饮、园区电瓶车、喂食动物</li>\n</ul>",
     "cach_dung": "<ul>\n<li>付款后通过电子邮件接收二维码</li>\n<li>两个乐园须在所选日期当天使用</li>\n<li>16:00 前进入 Safari，VinWonders 19:00 停止入园</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "富国岛野生动物园门票 + 园区电车 + 优先通道入园",
     "goc": "Vé Safari Phú Quốc + Xe Zoo Trạm + Lối vào cổng ưu tiên tại Safari",
     "tieu_de": "Safari 门票 + Zoo Tram 园区电车 + 优先通道入园",
     "nhan": "少走路",
     "mo_ta": "Safari 门票含园内 Zoo Tram 电车和优先入园通道，并赠送泰迪熊博物馆门票。",
     "bao_gom": "<ul>\n<li>Vinpearl Safari 各参观点门票</li>\n<li>园内 Zoo Tram 电车</li>\n<li>Safari 优先入园通道</li>\n<li>赠送 1 张 Grand World 的 Teddy Bear Museum 泰迪熊博物馆门票</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>前往 Safari 的交通</li>\n<li>喂食动物、与动物合影</li>\n<li>餐饮及其他个人消费</li>\n</ul>",
     "cach_dung": "<ul>\n<li>付款后通过电子邮件接收二维码</li>\n<li>在 Safari 闸口的优先通道扫码</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "富国岛夜间野生动物园门票",
     "goc": "Vé Night Safari Phú Quốc",
     "tieu_de": "富国岛夜间野生动物园（Night Safari）门票",
     "nhan": "夜间",
     "mo_ta": "晚上游览 Vinpearl Safari。",
     "bao_gom": "<ul>\n<li>所选日期的富国岛夜间野生动物园（Night Safari）门票</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>前往 Safari 的交通</li>\n<li>餐饮及其他个人消费</li>\n</ul>",
     "cach_dung": "<ul>\n<li>付款后通过电子邮件接收二维码</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "价格依据 VinWonders – Safari 价目表，自 01/10/2026 起适用。",
   "field_rtvtq_faq": [
    {
     "hoi": "Vinpearl Safari 富国岛门票多少钱？",
     "dap": "Vinpearl Safari 门票成人 950,000 越南盾，身高 1 米至 1.4 米以下儿童及老人 710,000 越南盾，自 01/10/2026 起适用；身高 1 米以下儿童免费。含 Zoo Tram 电车和优先入园通道的门票成人 1,200,000 越南盾。"
    },
    {
     "hoi": "Vinpearl Safari 几点开门？",
     "dap": "Vinpearl Safari 每天 09:00–16:00 开放。动物表演和祖鲁舞在 09:20、11:20 和 15:30 上演。"
    },
    {
     "hoi": "Vinpearl Safari 上午去还是下午去好？",
     "dap": "建议上午天气凉爽时去。临近中午阳光强烈，很多动物去休息，比较难看到。"
    },
    {
     "hoi": "可以带食物进 Vinpearl Safari 吗？",
     "dap": "Vinpearl Safari 不允许携带食物入园。带小宝宝的家庭可以给宝宝带少量食物。"
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>Safari 开放时间：</strong>09:00–16:00。</li>\n<li><strong>动物表演和祖鲁舞：</strong>09:20、11:20 和 15:30，在正门区域。</li>\n<li><strong>VinWonders 开放时间：</strong>09:00–21:00，19:00 后停止入园。</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>儿童：</strong>身高 1 米以下免费；1 米至 1.4 米以下购买儿童票；1.4 米及以上购买成人票。</li>\n<li><strong>老年人：</strong>60 岁及以上，请携带身份证或护照在闸口出示。</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>退票、取消、改期：</strong>购买后不可退票、取消或改期；如运营方因不可抗力取消，您可以改选其他日期或申请退款。</li>\n</ul>"
  }
 },
 {
  "id": 66337,
  "fields": {
   "field_rtvtq_the_tieu_de": "Symphony of the Sea 演出",
   "field_rtvtq_thoi_gian": "晚上",
   "field_rtvtq_the_loai": "海上烟花秀",
   "field_rtvtq_the_goc": "夜间演出",
   "field_rtvtq_the_nhan": "赠送亲吻桥（Kiss Bridge）门票\n赠送饮品和爆米花",
   "field_rtvtq_the_tick": "主秀 19:30–20:05，在 Sunset Town 上演",
   "field_rtvtq_tim": "富国岛 Symphony of the Sea 烟花秀门票 Sunset Town",
   "field_rtvtq_noi_bat": "**3,000 平方米舞台**，在 Sunset Town 海面上绵延 200 米。\n**14 台水上摩托和 8 台飞行踏板**与烟花、音乐和灯光同台表演。\n**主秀 19:30–20:05**，高空烟花 21:30–21:35。\n**看台票赠送亲吻桥（Kiss Bridge）门票**、1 份饮品和爆米花。",
   "field_rtvtq_diem_chu": "Tripadvisor 610 条评价",
   "field_rtvtq_dia_diem": "富国岛南部 An Thoi，Sunset Town",
   "field_rtvtq_tra_loi": "<p>Symphony of the Sea 看台票 700,000 越南盾，成人与儿童同价；身高 1 米以下儿童免费。主秀 19:30–20:05 在 Sunset Town（An Thoi）海面上演。看台票赠送亲吻桥（Kiss Bridge）门票、1 份饮品和爆米花；另有含自助晚餐或含 Kiss of the Sea 的观演套餐。</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "🎆",
     "nhan": "主秀",
     "gia_tri": "每晚 19:30–20:05"
    },
    {
     "icon": "🏟️",
     "nhan": "看台开放",
     "gia_tri": "18:00 起，建议提前 30 分钟到场"
    },
    {
     "icon": "📏",
     "nhan": "儿童",
     "gia_tri": "1 米以下免费"
    },
    {
     "icon": "🎁",
     "nhan": "看台票赠品",
     "gia_tri": "亲吻桥（Kiss Bridge）门票 + 饮品 + 爆米花"
    }
   ],
   "field_rtvtq_goi": [
    {
     "ten_goi": "Symphony of The Sea 演出门票",
     "goc": "Symphony of the Sea",
     "tieu_de": "Symphony of the Sea 门票 – 看台观演",
     "nhan": "赠送亲吻桥门票",
     "mo_ta": "看台座位，赠送亲吻桥（Kiss Bridge）门票、1 份饮品和爆米花。",
     "bao_gom": "<ul>\n<li>Symphony of the Sea 看台观演门票</li>\n<li>亲吻桥（Kiss Bridge）门票</li>\n<li>1 份饮品和爆米花</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>接送</li>\n<li>套餐以外的餐饮和个人消费</li>\n</ul>",
     "cach_dung": "<ul>\n<li>付款后通过电子邮件接收二维码</li>\n<li>看台 18:00 开放，建议提前 30 分钟到场</li>\n<li>亲吻桥门票可在 07:00 至 17:30 前或 20:15 后入场</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Kiss of The Sea 双人套票",
     "goc": "Combo Kiss of The Sea (2 vé)",
     "tieu_de": "Kiss of the Sea 双人套票（2 张）",
     "nhan": "每人 800,000 越南盾，按两人购买",
     "mo_ta": "套票价格 1,600,000 越南盾 / 2 人，赠送亲吻桥（Kiss Bridge）门票。",
     "bao_gom": "<ul>\n<li>2 张 Kiss of the Sea 演出门票</li>\n<li>亲吻桥（Kiss Bridge）门票</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>接送</li>\n<li>套餐以外的餐饮和个人消费</li>\n</ul>",
     "cach_dung": "<ul>\n<li>付款后通过电子邮件接收二维码</li>\n<li>套票按两人计算：请预订双数人数（2、4、6…）</li>\n<li>亲吻桥门票可在 07:00 至 17:30 前或 20:15 后入场</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "双演出套餐",
     "goc": "Combo 2 Show",
     "tieu_de": "双演出套餐：Symphony of the Sea + Kiss of the Sea",
     "nhan": "一晚看两场演出",
     "mo_ta": "19:30 观看 Symphony of the Sea，21:00 观看 Kiss of the Sea，赠送亲吻桥（Kiss Bridge）门票。",
     "bao_gom": "<ul>\n<li>Symphony of the Sea 门票</li>\n<li>Kiss of the Sea 门票</li>\n<li>亲吻桥（Kiss Bridge）门票</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>接送</li>\n<li>套餐以外的餐饮和个人消费</li>\n</ul>",
     "cach_dung": "<ul>\n<li>付款后通过电子邮件接收二维码</li>\n<li>亲吻桥门票可在 07:00 至 17:30 前或 20:15 后入场</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Chill Show",
     "goc": "Chill Show Bãi Biển",
     "tieu_de": "Chill Show – 在日落湾海滩观演",
     "nhan": "含餐饮",
     "mo_ta": "在海滩上观看 Symphony of the Sea，含餐饮（F&amp;B）。",
     "bao_gom": "<ul>\n<li>日落湾海滩的 Symphony of the Sea 观演位</li>\n<li>套餐内的餐饮（F&amp;B）</li>\n<li>亲吻桥（Kiss Bridge）门票</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>接送</li>\n<li>套餐以外的餐饮和个人消费</li>\n</ul>",
     "cach_dung": "<ul>\n<li>付款后通过电子邮件接收二维码</li>\n<li>海滩区域 18:00 开放</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "晚餐秀（周日至周四）",
     "goc": "Dinner Show – CN đến T5",
     "tieu_de": "晚餐秀（周日至周四）",
     "nhan": "自助晚餐",
     "mo_ta": "Symphony of the Sea + 自助晚餐 + Sun Bavaria 无限畅饮。",
     "bao_gom": "<ul>\n<li>在 Sun Bavaria 餐厅观看 Symphony of the Sea</li>\n<li>自助晚餐和无限畅饮</li>\n<li>亲吻桥（Kiss Bridge）门票</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>海边 VIP 桌附加费：4 人桌 800,000 越南盾，8 人桌 1,600,000 越南盾，16 人桌 3,200,000 越南盾</li>\n<li>接送</li>\n<li>套餐以外的餐饮和个人消费</li>\n</ul>",
     "cach_dung": "<ul>\n<li>付款后通过电子邮件接收二维码</li>\n<li>仅限周日至周四使用</li>\n<li>自助餐供应时间 18:00–21:00</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "晚餐秀（周五及周六）",
     "goc": "Dinner Show – T6 & T7",
     "tieu_de": "晚餐秀（周五、周六）",
     "nhan": "周末自助晚餐",
     "mo_ta": "Symphony of the Sea + 自助晚餐 + Sun Bavaria 无限畅饮。",
     "bao_gom": "<ul>\n<li>在 Sun Bavaria 餐厅观看 Symphony of the Sea</li>\n<li>自助晚餐和无限畅饮</li>\n<li>亲吻桥（Kiss Bridge）门票</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>海边 VIP 桌附加费：4 人桌 800,000 越南盾，8 人桌 1,600,000 越南盾，16 人桌 3,200,000 越南盾</li>\n<li>接送</li>\n<li>套餐以外的餐饮和个人消费</li>\n</ul>",
     "cach_dung": "<ul>\n<li>付款后通过电子邮件接收二维码</li>\n<li>仅限周五和周六使用</li>\n<li>自助餐供应时间 18:00–21:00</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Night Paradise",
     "goc": "Night Paradise",
     "tieu_de": "Night Paradise：Kiss of the Sea + 自助晚餐 + Symphony of the Sea",
     "nhan": "完整夜晚",
     "mo_ta": "自助晚餐、无限畅饮，同时观看 Symphony of the Sea 和 Kiss of the Sea。",
     "bao_gom": "<ul>\n<li>观看 Symphony of the Sea</li>\n<li>Kiss of the Sea 门票</li>\n<li>自助晚餐和无限畅饮</li>\n<li>亲吻桥（Kiss Bridge）门票</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>接送</li>\n<li>套餐以外的餐饮和个人消费</li>\n</ul>",
     "cach_dung": "<ul>\n<li>付款后通过电子邮件接收二维码</li>\n<li>自助餐供应时间 18:00–21:00</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Sun Paradise 两日套餐",
     "goc": "Sun Paradise 2 ngày",
     "tieu_de": "Sun Paradise 两日套餐",
     "nhan": "两日套餐",
     "mo_ta": "Hon Thom 往返缆车 + Mango 自助餐 + Kiss of the Sea + Symphony of the Sea + 自助晚餐。",
     "bao_gom": "<ul>\n<li>Hon Thom 往返缆车票和 Mango 自助午餐</li>\n<li>Kiss of the Sea 门票</li>\n<li>观看 Symphony of the Sea，含自助晚餐和无限畅饮</li>\n<li>亲吻桥（Kiss Bridge）门票</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>接送</li>\n<li>套餐以外的餐饮和个人消费</li>\n</ul>",
     "cach_dung": "<ul>\n<li>付款后通过电子邮件接收二维码</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "价格依据 Sun World – Sunset Town 及 Bavaria 餐厅价目表，自 08/11/2026 起适用。",
   "field_rtvtq_faq": [
    {
     "hoi": "Symphony of the Sea 门票多少钱？",
     "dap": "Symphony of the Sea 看台票 700,000 越南盾，成人与儿童同价，身高 1 米以下儿童免费（Sun World 价目表，自 08/11/2026 起）。海滩 Chill Show 800,000 越南盾，晚餐秀 1,200,000 越南盾（周日至周四）和 1,300,000 越南盾（周五、周六）。"
    },
    {
     "hoi": "Symphony of the Sea 几点开演？",
     "dap": "Symphony of the Sea 主秀 19:30–20:05 在 Sunset Town 海面上演，高空烟花 21:30–21:35。看台 18:00 开放。"
    },
    {
     "hoi": "Symphony of the Sea 门票送亲吻桥门票吗？",
     "dap": "送。看台票赠送亲吻桥（Kiss Bridge）门票、1 份饮品和爆米花。亲吻桥门票可在 07:00 至 17:30 前或 20:15 后入场，所以看完演出后可以上桥。"
    },
    {
     "hoi": "Symphony of the Sea 门票取消可以退款吗？",
     "dap": "提前 24 小时以上取消退还 80%；演出前 24 小时内取消、迟到或未到场不退款。如演出因天气延期，可改期或全额退款。"
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>主秀：</strong>19:30–20:05；高空烟花 21:30–21:35。</li>\n<li><strong>看台和海滩</strong> 18:00 开放；Sun Bavaria 餐厅 17:00–23:00，自助餐 18:00–21:00。</li>\n<li><strong>Kiss of the Sea：</strong>21:00–21:30，周二停演。</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>儿童：</strong>身高 1 米以下免费；1 米及以上按成人计价（Sun Paradise 另有 1 米至 1.4 米以下儿童价）。</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>取消：</strong>提前 24 小时以上取消退还 80%；演出前 24 小时内取消、迟到或未到场不退款。</li>\n<li><strong>恶劣天气：</strong>演出可能暂时延期；可改期观看，如无法重新安排则全额退款。</li>\n</ul>"
  }
 },
 {
  "id": 66498,
  "fields": {
   "field_rtvtq_the_tieu_de": "Grand World 富国岛",
   "field_rtvtq_thoi_gian": "半天",
   "field_rtvtq_the_loai": "夜市小镇与实景演出",
   "field_rtvtq_the_goc": "夜间演出",
   "field_rtvtq_the_nhan": "Venice River 威尼斯河游船\nTeddy Bear Museum 泰迪熊博物馆",
   "field_rtvtq_the_tick": "晚间大型演出 20:15–21:00",
   "field_rtvtq_tim": "富国岛 Grand World 门票 The Quintessence of Vietnam Teddy Bear Museum Venice",
   "field_rtvtq_noi_bat": "**《The Quintessence of Vietnam》演出**：晚间大型演出 20:15–21:00。\n**威尼斯运河贡多拉游船** 09:00–12:30 和 14:00–22:00。\n**Teddy Bear Museum 泰迪熊博物馆**开放时间 08:00–22:00。\n**园区开放 06:00–23:59**，15:30 起有多场街头表演。",
   "field_rtvtq_diem_chu": "Tripadvisor 610 条评价",
   "field_rtvtq_dia_diem": "富国岛北部 Ganh Dau，Bai Dai",
   "field_rtvtq_tra_loi": "<p>Grand World 富国岛《The Quintessence of Vietnam》演出门票成人 300,000 越南盾，身高 1 米至 1.4 米以下儿童及老人 230,000 越南盾；Teddy Bear Museum 泰迪熊博物馆或贡多拉游船门票 200,000 越南盾，2–3 项服务套票 300,000–500,000 越南盾。Grand World 园区开放时间 06:00–23:59，《The Quintessence of Vietnam》大型演出 20:15–21:00。</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "🕕",
     "nhan": "园区",
     "gia_tri": "每天 06:00–23:59"
    },
    {
     "icon": "🎭",
     "nhan": "The Quintessence of Vietnam",
     "gia_tri": "大型演出 20:15–21:00"
    },
    {
     "icon": "🛶",
     "nhan": "贡多拉游船",
     "gia_tri": "09:00–12:30 · 14:00–22:00"
    },
    {
     "icon": "🧸",
     "nhan": "泰迪熊博物馆",
     "gia_tri": "08:00–22:00"
    }
   ],
   "field_rtvtq_goi": [
    {
     "ten_goi": "《The Quintessence of Vietnam》演出门票",
     "goc": "Vé show Tinh Hoa Việt Nam",
     "tieu_de": "《The Quintessence of Vietnam》演出门票",
     "nhan": "夜间演出",
     "mo_ta": "Grand World 大型实景演出，20:15–21:00。",
     "bao_gom": "<ul>\n<li>《The Quintessence of Vietnam》演出（大型演出 20:15–21:00）</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>前往 Grand World 的交通</li>\n<li>园区电瓶车（每人 100,000 越南盾）</li>\n<li>餐饮及其他个人消费</li>\n</ul>",
     "cach_dung": "<ul>\n<li>付款后通过电子邮件接收二维码</li>\n<li>请在 20:15 开演前到场</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Teddy Bear Museum 泰迪熊博物馆门票",
     "goc": "Vé bảo tàng Gấu Teddy",
     "tieu_de": "Teddy Bear Museum 泰迪熊博物馆门票",
     "nhan": "",
     "mo_ta": "参观 Teddy Bear Museum 泰迪熊博物馆，开放时间 08:00–22:00。",
     "bao_gom": "<ul>\n<li>Teddy Bear Museum 泰迪熊博物馆</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>前往 Grand World 的交通</li>\n<li>园区电瓶车（每人 100,000 越南盾）</li>\n<li>餐饮及其他个人消费</li>\n</ul>",
     "cach_dung": "<ul>\n<li>付款后通过电子邮件接收二维码</li>\n<li>在 08:00–22:00 期间入馆</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Venice River 威尼斯河游船",
     "goc": "Vé đi thuyền Gondola",
     "tieu_de": "威尼斯运河贡多拉游船票",
     "nhan": "",
     "mo_ta": "乘贡多拉游览威尼斯运河。",
     "bao_gom": "<ul>\n<li>威尼斯运河贡多拉游船</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>前往 Grand World 的交通</li>\n<li>园区电瓶车（每人 100,000 越南盾）</li>\n<li>餐饮及其他个人消费</li>\n</ul>",
     "cach_dung": "<ul>\n<li>付款后通过电子邮件接收二维码</li>\n<li>在 09:00–12:30 或 14:00–22:00 时段上船</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "The Quintessence of Vietnam + Teddy Bear Museum 套票",
     "goc": "Tinh Hoa Việt Nam + Bảo Tàng Gấu",
     "tieu_de": "The Quintessence of Vietnam + 泰迪熊博物馆套票",
     "nhan": "2 项服务套票",
     "mo_ta": "观看《The Quintessence of Vietnam》大型演出并参观 Teddy Bear Museum 泰迪熊博物馆。",
     "bao_gom": "<ul>\n<li>《The Quintessence of Vietnam》演出（大型演出 20:15–21:00）</li>\n<li>Teddy Bear Museum 泰迪熊博物馆</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>前往 Grand World 的交通</li>\n<li>园区电瓶车（每人 100,000 越南盾）</li>\n<li>餐饮及其他个人消费</li>\n</ul>",
     "cach_dung": "<ul>\n<li>付款后通过电子邮件接收二维码</li>\n<li>两项服务须在所选日期当天使用</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Venice River 游船 + Teddy Bear Museum 套票",
     "goc": "Chèo thuyền Venice + Bảo Tàng Gấu",
     "tieu_de": "威尼斯河游船 + 泰迪熊博物馆套票",
     "nhan": "2 项服务套票",
     "mo_ta": "乘贡多拉游览威尼斯运河并参观 Teddy Bear Museum 泰迪熊博物馆。",
     "bao_gom": "<ul>\n<li>威尼斯运河贡多拉游船</li>\n<li>Teddy Bear Museum 泰迪熊博物馆</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>前往 Grand World 的交通</li>\n<li>园区电瓶车（每人 100,000 越南盾）</li>\n<li>餐饮及其他个人消费</li>\n</ul>",
     "cach_dung": "<ul>\n<li>付款后通过电子邮件接收二维码</li>\n<li>两项服务须在所选日期当天使用</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Venice River 游船 + The Quintessence of Vietnam 套票",
     "goc": "Chèo thuyền Venice + Tinh Hoa Việt Nam",
     "tieu_de": "威尼斯河游船 + The Quintessence of Vietnam 套票",
     "nhan": "2 项服务套票",
     "mo_ta": "下午乘贡多拉游船，晚上观看《The Quintessence of Vietnam》大型演出。",
     "bao_gom": "<ul>\n<li>威尼斯运河贡多拉游船</li>\n<li>《The Quintessence of Vietnam》演出（大型演出 20:15–21:00）</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>前往 Grand World 的交通</li>\n<li>园区电瓶车（每人 100,000 越南盾）</li>\n<li>餐饮及其他个人消费</li>\n</ul>",
     "cach_dung": "<ul>\n<li>付款后通过电子邮件接收二维码</li>\n<li>14:00–22:00 乘船，20:15 观看演出</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Venice River + The Quintessence of Vietnam + Teddy Bear Museum 套票",
     "goc": "Chèo thuyền Venice + Tinh Hoa Việt Nam + Bảo Tàng Gấu",
     "tieu_de": "3 项服务套票：威尼斯河游船 + The Quintessence of Vietnam + 泰迪熊博物馆",
     "nhan": "畅游 Grand World",
     "mo_ta": "乘贡多拉游船、参观泰迪熊博物馆并观看《The Quintessence of Vietnam》大型演出。",
     "bao_gom": "<ul>\n<li>威尼斯运河贡多拉游船</li>\n<li>Teddy Bear Museum 泰迪熊博物馆</li>\n<li>《The Quintessence of Vietnam》演出（大型演出 20:15–21:00）</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>前往 Grand World 的交通</li>\n<li>园区电瓶车（每人 100,000 越南盾）</li>\n<li>餐饮及其他个人消费</li>\n</ul>",
     "cach_dung": "<ul>\n<li>付款后通过电子邮件接收二维码</li>\n<li>三项服务须在所选日期当天使用</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Grand World 每日游 – Phu Quoc Tron Vi",
     "goc": "Daily Tour Grand World – Phú Quốc Trọn Vị",
     "tieu_de": "Grand World 一日游 – Phu Quoc Tron Vi",
     "nhan": "一日游",
     "mo_ta": "Grand World 一日游套餐「Phu Quoc Tron Vi」。",
     "bao_gom": "",
     "khong_bao_gom": "<ul>\n<li>前往 Grand World 的交通</li>\n<li>园区电瓶车（每人 100,000 越南盾）</li>\n<li>餐饮及其他个人消费</li>\n</ul>",
     "cach_dung": "<ul>\n<li>付款后通过电子邮件接收二维码</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Grand World 每日游 – Phu Quoc Het Y",
     "goc": "Daily Tour Grand World – Phú Quốc Hết Ý",
     "tieu_de": "Grand World 一日游 – Phu Quoc Het Y",
     "nhan": "一日游",
     "mo_ta": "Grand World 一日游套餐「Phu Quoc Het Y」。",
     "bao_gom": "",
     "khong_bao_gom": "<ul>\n<li>前往 Grand World 的交通</li>\n<li>园区电瓶车（每人 100,000 越南盾）</li>\n<li>餐饮及其他个人消费</li>\n</ul>",
     "cach_dung": "<ul>\n<li>付款后通过电子邮件接收二维码</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "价格依据 Grand World 富国岛价目表，自 01/10/2026 起适用。",
   "field_rtvtq_faq": [
    {
     "hoi": "Grand World 富国岛门票多少钱？",
     "dap": "Grand World 的每项服务单独售票：《The Quintessence of Vietnam》演出 300,000 越南盾，Teddy Bear Museum 泰迪熊博物馆和贡多拉游船每张 200,000 越南盾（成人价，自 01/10/2026 起）。3 项服务套票成人 500,000 越南盾。"
    },
    {
     "hoi": "《The Quintessence of Vietnam》演出几点开始？",
     "dap": "《The Quintessence of Vietnam》大型演出在晚上 20:15–21:00 上演；上午 08:00–12:00 有小型演出。演出时间可能因天气调整。"
    },
    {
     "hoi": "Grand World 贡多拉游船几点开放？",
     "dap": "威尼斯运河贡多拉游船开放时间为 09:00–12:30 和 14:00–22:00。下午乘船后留下来观看 20:15 的《The Quintessence of Vietnam》比较合适。"
    },
    {
     "hoi": "Grand World 门票可以退票或取消吗？",
     "dap": "已购门票不可退票、取消或改期。遇不可抗力时，可以改期或申请退款。"
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>Grand World 园区：</strong>每天 06:00–23:59。</li>\n<li><strong>《The Quintessence of Vietnam》演出：</strong>大型演出 20:15–21:00，上午小型演出 08:00–12:00。</li>\n<li><strong>威尼斯运河贡多拉游船：</strong>09:00–12:30 和 14:00–22:00。</li>\n<li><strong>Teddy Bear Museum 泰迪熊博物馆：</strong>08:00–22:00。</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>儿童：</strong>身高 1 米以下免费；1 米至 1.4 米以下购买儿童票；14 岁以下儿童须由成人陪同。</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>退票、取消、改期：</strong>已购门票不可退票、取消或改期；遇不可抗力时可改期或申请退款。</li>\n</ul>"
  }
 },
 {
  "id": 66531,
  "fields": {
   "field_rtvtq_the_tieu_de": "Seawalker 海底漫步",
   "field_rtvtq_thoi_gian": "半天",
   "field_rtvtq_the_loai": "海底漫步",
   "field_rtvtq_the_goc": "海上体验",
   "field_rtvtq_the_nhan": "不会游泳也可以\n适合 4 至 65 岁游客",
   "field_rtvtq_the_tick": "海底漫步 10–20 分钟，视套餐而定",
   "field_rtvtq_tim": "富国岛海底漫步门票 Seawalker 珊瑚 Sea Walker",
   "field_rtvtq_noi_bat": "**不会游泳也可以**：戴专用头盔，正常呼吸，头发不会湿。\n**海底漫步 10–20 分钟**，视套餐而定，欣赏珊瑚、喂鱼。\n**潜水员**在水下全程陪同。\n**标准套餐和 VIP 套餐**含水下拍照和摄像。",
   "field_rtvtq_diem_chu": "Tripadvisor 610 条评价",
   "field_rtvtq_dia_diem": "珊瑚公园，搭配富国岛快艇跳岛游",
   "field_rtvtq_tra_loi": "<p>Seawalker 海底漫步门票：体验套餐（10 分钟）1,250,000 越南盾，标准套餐（15 分钟，含拍照、摄像）1,550,000 越南盾，VIP 套餐（20 分钟）2,150,000 越南盾；所有游客同价。不会游泳也可以参加，接待 4 至 65 岁、身体健康的游客。</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "🤿",
     "nhan": "不会游泳也可以",
     "gia_tri": "佩戴专用头盔"
    },
    {
     "icon": "👨‍👩‍👧",
     "nhan": "年龄",
     "gia_tri": "4 至 65 岁"
    },
    {
     "icon": "⏱️",
     "nhan": "水下时间",
     "gia_tri": "10–20 分钟，视套餐而定"
    },
    {
     "icon": "🚤",
     "nhan": "搭配",
     "gia_tri": "快艇跳岛游"
    }
   ],
   "field_rtvtq_nhan_nl": "每位游客（4 至 65 岁）",
   "field_rtvtq_ghi_chu_gia": "所有游客同价",
   "field_rtvtq_goi": [
    {
     "ten_goi": "体验套餐（Gói Trải nghiệm）",
     "goc": "Gói Trải nghiệm",
     "tieu_de": "体验套餐 – 10 分钟",
     "nhan": "初次尝试",
     "mo_ta": "海底漫步，探索珊瑚公园 10 分钟，喂鱼。",
     "bao_gom": "<ul>\n<li>海底漫步 10 分钟</li>\n<li>水下喂鱼</li>\n<li>专用潜水头盔，潜水员陪同</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>水下拍照、摄像</li>\n<li>前往潜水点的交通（搭配快艇跳岛游）</li>\n<li>其他个人消费</li>\n</ul>",
     "cach_dung": "<ul>\n<li>付款后通过电子邮件接收二维码</li>\n<li>有心血管或呼吸系统疾病者请勿参加</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "标准套餐（Gói Tiêu chuẩn）",
     "goc": "Gói Tiêu chuẩn",
     "tieu_de": "标准套餐 – 15 分钟，含拍照",
     "nhan": "含照片和视频",
     "mo_ta": "海底漫步 15 分钟，喂鱼，含拍照和摄像套餐。",
     "bao_gom": "<ul>\n<li>海底漫步 15 分钟</li>\n<li>水下喂鱼</li>\n<li>水下拍照和摄像套餐</li>\n<li>专用潜水头盔，潜水员陪同</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>前往潜水点的交通（搭配快艇跳岛游）</li>\n<li>其他个人消费</li>\n</ul>",
     "cach_dung": "<ul>\n<li>付款后通过电子邮件接收二维码</li>\n<li>有心血管或呼吸系统疾病者请勿参加</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "VIP 套餐（Gói VIP）",
     "goc": "Gói VIP",
     "tieu_de": "VIP 套餐 – 20 分钟",
     "nhan": "时间最长",
     "mo_ta": "海底漫步 20 分钟，喂鱼，水下泡泡舞，拍照和摄像。",
     "bao_gom": "<ul>\n<li>海底漫步 20 分钟</li>\n<li>水下喂鱼</li>\n<li>水下泡泡舞</li>\n<li>水下拍照和摄像套餐</li>\n<li>专用潜水头盔，潜水员陪同</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>前往潜水点的交通（搭配快艇跳岛游）</li>\n<li>其他个人消费</li>\n</ul>",
     "cach_dung": "<ul>\n<li>付款后通过电子邮件接收二维码</li>\n<li>有心血管或呼吸系统疾病者请勿参加</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "价格依据 Seawalker 海底漫步服务价目表（wiki 04.3），核对产品页面日期 05/12/2026。",
   "field_rtvtq_faq": [
    {
     "hoi": "Seawalker 海底漫步门票多少钱？",
     "dap": "Seawalker 门票：体验套餐（10 分钟）1,250,000 越南盾，标准套餐（15 分钟，含拍照、摄像）1,550,000 越南盾，VIP 套餐（20 分钟）2,150,000 越南盾。所有游客同价。"
    },
    {
     "hoi": "不会游泳可以参加海底漫步吗？",
     "dap": "可以。游客佩戴专用头盔，在水下正常呼吸，有潜水员陪同，不需要会游泳。"
    },
    {
     "hoi": "几岁的孩子可以参加 Seawalker？",
     "dap": "Seawalker 接待 4 至 65 岁、身体健康的游客。有心血管或呼吸系统疾病的人不建议参加。"
    }
   ],
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>年龄：</strong>4 至 65 岁，身体健康。</li>\n<li><strong>健康：</strong>有心血管或呼吸系统疾病者请勿参加，因为下水时压力会变化。</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>退票、取消：</strong>依照 Rooty Trip 的付款及退改政策。</li>\n</ul>"
  }
 },
 {
  "id": 64814,
  "fields": {
   "field_rtvtq_dm_h1": "富国岛景点门票",
   "field_rtvtq_dm_mo_dau": "Rooty Trip 销售富国岛 6 大主要景点门票：岛南部的 Hon Thom 缆车（850,000 越南盾起）、Symphony of the Sea（700,000 越南盾起）和 Seawalker（1,250,000 越南盾起）；岛北部的 VinWonders（1,050,000 越南盾起）、Vinpearl Safari（950,000 越南盾起）和 Grand World（300,000 越南盾起）。以上为 Sun World 和 Vinpearl 价目表的成人价，更新于 12/2026。您可以直接在门票页面选择日期、套餐和人数，在线付款后通过电子邮件接收二维码，在闸口扫码入场。",
   "field_rtvtq_dm_seo": "<h2>2026 年 12 月富国岛景点门票多少钱？</h2>\n<p>2026 年 12 月富国岛成人门票价格从 300,000 越南盾（Grand World 的《The Quintessence of Vietnam》演出）到 1,250,000 越南盾（Seawalker 体验套餐）不等。在 Sun World 和 Vinpearl 的景点，身高 1 米至 1.4 米以下儿童购买儿童票，身高 1 米以下儿童免费。</p>\n<div class=\"rt-table-scroll\">\n<table>\n<thead><tr><th scope=\"col\">门票</th><th scope=\"col\">区域</th><th scope=\"col\">成人</th><th scope=\"col\">儿童 1 米 – 1.4 米以下</th></tr></thead>\n<tbody>\n<tr><td>Hon Thom 往返缆车</td><td>岛南部</td><td>850,000 越南盾</td><td>700,000 越南盾</td></tr>\n<tr><td>Symphony of the Sea（看台）</td><td>岛南部</td><td>700,000 越南盾</td><td>700,000 越南盾</td></tr>\n<tr><td>Seawalker 体验套餐</td><td>岛南部</td><td>1,250,000 越南盾</td><td>1,250,000 越南盾（4 岁起）</td></tr>\n<tr><td>VinWonders 富国岛</td><td>岛北部</td><td>1,050,000 越南盾</td><td>800,000 越南盾</td></tr>\n<tr><td>Vinpearl Safari</td><td>岛北部</td><td>950,000 越南盾</td><td>710,000 越南盾</td></tr>\n<tr><td>Grand World：《The Quintessence of Vietnam》演出</td><td>岛北部</td><td>300,000 越南盾</td><td>230,000 越南盾</td></tr>\n</tbody>\n</table>\n</div>\n<p class=\"rt-src\">来源：Rooty Trip 价目表（Sun World 自 01/01/2026 和 08/11/2026 起适用；Vinpearl、Grand World 自 01/10/2026 起；Seawalker 依据供应商价目表），核对产品页面日期 04/12/2026。</p>\n<h3>在富国岛南部玩一天，买哪些门票？</h3>\n<p>在岛南部玩一天，最合适的安排是上午乘 Hon Thom 缆车，乘下午 15:30–17:30 班次返回 Anh Duong 站，晚上 19:30 在 Sunset Town 观看 Symphony of the Sea。缆车票和 Symphony 门票都赠送亲吻桥（Kiss Bridge）门票；普通门票可在 07:00 至 17:30 前或 20:15 后进入亲吻桥，所以想看日落请到 Sunset Town 海滩。</p>\n<h3>在富国岛北部玩一天，买哪些门票？</h3>\n<p>在岛北部，带小孩的家庭通常上午去 Vinpearl Safari（开放 09:00–16:00），下午用 VinWonders + Safari 一日联票去 VinWonders，成人票价 1,500,000 越南盾。晚上可以去同在 Ganh Dau 区域的 Grand World，观看《The Quintessence of Vietnam》或乘船游览威尼斯河。</p>",
   "field_rtvtq_dm_faq": [
    {
     "hoi": "在 Rooty Trip 订景点门票，怎么收到门票？",
     "dap": "付款后，Rooty Trip 会通过电子邮件发送二维码；入场时在手机上出示二维码扫码即可，无需纸质门票。如果还没收到二维码，请拨打电话或通过 WhatsApp / Zalo 联系 088.606.8886（每天 08:00–22:00）。"
    },
    {
     "hoi": "儿童身高多少需要买票？",
     "dap": "在 Sun World 和 Vinpearl 的景点，身高 1 米以下儿童免费，1 米至 1.4 米以下购买儿童票，1.4 米及以上购买成人票。Seawalker 所有游客同价，仅接待 4 岁及以上儿童。"
    },
    {
     "hoi": "已购门票可以改期或退款吗？",
     "dap": "Hon Thom 缆车票购买后不可退票、取消或改期；如 Sun World 因天气或不可抗力暂停运营，您可以改选其他日期或申请退款。每种门票的条件写在该门票页面的「运营信息与规定」部分。"
    },
    {
     "hoi": "老年人有专门的票价吗？",
     "dap": "VinWonders、Vinpearl Safari 和 Grand World 有老年人票价（60 岁及以上，在闸口出示身份证或护照）；入园门票的老年人价与儿童价相同。目前 Sun World 价目表中，Hon Thom 缆车和 Symphony of the Sea 没有单独的老年人票价。"
    }
   ],
   "field_rtvtq_dm_ck": [
    {
     "tieu_de": "价格依据供应商价目表",
     "mo_ta": "门票价格来自 Sun World、Vinpearl 和 Seawalker 供应商价目表，并注明适用日期。"
    },
    {
     "tieu_de": "电子邮件二维码",
     "mo_ta": "在线付款，通过电子邮件接收二维码，在闸口扫码，无需打印门票。"
    },
    {
     "tieu_de": "每天 08:00–22:00 提供支持",
     "mo_ta": "电话、Zalo、WhatsApp 088.606.8886 · 邮箱 cskh@rootytrip.com · 富国岛 191 Tran Hung Dao。"
    }
   ]
  }
 },
 {
  "id": 66282,
  "fields": {
   "field_rtvtq_the_tieu_de": "Канатная дорога на Хон Тхом туда-обратно",
   "field_rtvtq_thoi_gian": "Полдня",
   "field_rtvtq_the_loai": "Канатная дорога и аквапарк",
   "field_rtvtq_the_goc": "Хит продаж",
   "field_rtvtq_the_nhan": "Билет на Мост Поцелуев (Kiss Bridge) в подарок\nAquatopia и Exotica Park включены\n1 напиток в подарок",
   "field_rtvtq_the_tick": "3 рейса в день, 15–30 минут в одну сторону",
   "field_rtvtq_tim": "билет канатная дорога Хон Тхом Hon Thom cable car Sun World Aquatopia Exotica",
   "field_rtvtq_noi_bat": "**Море у An Thoi из кабины канатной дороги** между станцией Anh Duong и островом Хон Тхом, около 15–30 минут в одну сторону.\n**Аквапарк Aquatopia и Exotica Park** на острове Хон Тхом уже входят в билет.\n**Билет на Мост Поцелуев (Kiss Bridge)** в Sunset Town в подарок и **1 пиво Sun KraftBeer** или другой напиток.\n**QR-код приходит на e-mail** после оплаты: сканируйте его на входе станции Anh Duong, печатать билет не нужно.",
   "field_rtvtq_diem_chu": "610 отзывов на Tripadvisor",
   "field_rtvtq_dia_diem": "Станция Anh Duong, An Thoi, Фукуок",
   "field_rtvtq_tra_loi": "<p>Билет на канатную дорогу Хон Тхом туда-обратно стоит 850 000 VND для взрослых и 700 000 VND для детей ростом от 1 м, но ниже 1,4 м; дети ниже 1 м — бесплатно. В билет входят канатная дорога от станции Anh Duong (An Thoi) до острова Хон Тхом и обратно, вход в аквапарк Aquatopia и Exotica Park, билет на Мост Поцелуев (Kiss Bridge) и 1 напиток в подарок.</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "⏱️",
     "nhan": "Продолжительность",
     "gia_tri": "Полдня"
    },
    {
     "icon": "🎫",
     "nhan": "QR-билет",
     "gia_tri": "Приходит на e-mail, сканируется на входе"
    },
    {
     "icon": "📏",
     "nhan": "Дети",
     "gia_tri": "Ниже 1 м бесплатно · 1 м – ниже 1,4 м детский билет"
    },
    {
     "icon": "🚡",
     "nhan": "Расписание канатной дороги",
     "gia_tri": "3 рейса в день, 15–30 минут в одну сторону"
    }
   ],
   "field_rtvtq_goi": [
    {
     "ten_goi": "Билет на канатную дорогу туда-обратно",
     "goc": "Vé cáp treo 2 chiều",
     "tieu_de": "Билет на канатную дорогу Хон Тхом туда-обратно",
     "nhan": "Выбирают чаще всего",
     "mo_ta": "Канатная дорога туда-обратно + Aquatopia + Exotica Park + билет на Мост Поцелуев (Kiss Bridge) и 1 напиток в подарок.",
     "bao_gom": "<ul>\n<li>Канатная дорога туда-обратно: станция Anh Duong – Хон Тхом</li>\n<li>Вход в аквапарк Aquatopia и Exotica Park</li>\n<li>Билет на Мост Поцелуев (Kiss Bridge) и 1 пиво Sun KraftBeer или другой напиток в подарок</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Обед-буфет в ресторане Mango</li>\n<li>Дорога до станции Anh Duong и передвижение по острову</li>\n<li>Еда, напитки и другие личные расходы</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Получите QR-код на e-mail после оплаты</li>\n<li>Отсканируйте его на входе станции Anh Duong и выберите рейс 09:30–11:30 или 13:30–14:00</li>\n<li>Сохраните код: его сканируют на обратном пути со станции Хон Тхом</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Билет на канатную дорогу туда-обратно + обед-буфет",
     "goc": "Vé cáp treo 2 chiều và Buffet trưa",
     "tieu_de": "Комбо: канатная дорога Хон Тхом туда-обратно + буфет Mango",
     "nhan": "На 90 000 VND дешевле, чем по отдельности",
     "mo_ta": "Канатная дорога туда-обратно + Aquatopia + Exotica Park + обед-буфет Mango 11:00–14:30 + билет на Мост Поцелуев (Kiss Bridge) в подарок.",
     "bao_gom": "<ul>\n<li>Канатная дорога туда-обратно: станция Anh Duong – Хон Тхом</li>\n<li>Вход в Aquatopia и Exotica Park</li>\n<li>Обед-буфет в ресторане Mango (11:00–14:30)</li>\n<li>Билет на Мост Поцелуев (Kiss Bridge) и 1 пиво Sun KraftBeer или другой напиток в подарок</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Дорога до станции Anh Duong и передвижение по острову</li>\n<li>Дополнительные напитки и другие личные расходы</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Получите QR-код на e-mail после оплаты</li>\n<li>Отсканируйте его на входе станции Anh Duong; лучше ехать утренним рейсом 09:30–11:30, чтобы успеть на буфет</li>\n<li>Покажите код в ресторане Mango и сохраните его для обратного рейса</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "Цены по прайс-листу Sun World: канатная дорога — с 01/01/2026, буфет Mango — с 13/11/2026. Часы работы и правила — по странице продукта на rootytrip.com, сверено 04/12/2026.",
   "field_rtvtq_faq": [
    {
     "hoi": "Сколько стоит билет на канатную дорогу Хон Тхом?",
     "dap": "Билет на канатную дорогу Хон Тхом туда-обратно стоит 850 000 VND для взрослых и 700 000 VND для детей ростом от 1 м, но ниже 1,4 м (прайс-лист Sun World с 01/01/2026). Комбо туда-обратно с обедом-буфетом Mango стоит 1 150 000 VND для взрослых и 900 000 VND для детей."
    },
    {
     "hoi": "Входит ли аквапарк Aquatopia в билет на канатную дорогу Хон Тхом?",
     "dap": "Да. Оба пакета с канатной дорогой включают вход в аквапарк Aquatopia и Exotica Park на острове Хон Тхом."
    },
    {
     "hoi": "Сколько рейсов в день делает канатная дорога Хон Тхом?",
     "dap": "Канатная дорога Хон Тхом работает 3 рейса в день между станцией Anh Duong (An Thoi) и островом Хон Тхом: утром 09:30–11:30, днём 13:30–14:00 и после обеда 15:30–17:30. В одну сторону — около 15–30 минут."
    },
    {
     "hoi": "Можно ли вернуть, отменить или перенести билет на канатную дорогу Хон Тхом?",
     "dap": "Нет. После оплаты билет на канатную дорогу Хон Тхом нельзя поменять на другой тип или другую дату, при отмене удерживается 100%. Если Sun World отменяет рейсы из-за форс-мажора, например погоды или поломки, вы можете выбрать другую дату или запросить возврат денег."
    },
    {
     "hoi": "Каким рейсом канатной дороги Хон Тхом лучше ехать?",
     "dap": "Поезжайте утренним рейсом (09:30–11:30), чтобы хватило времени на Aquatopia, Exotica Park и обед, и возвращайтесь рейсом 15:30–17:30. Подарочный билет на Мост Поцелуев (Kiss Bridge) действует до 17:30 или после 20:15, поэтому, если хотите пройти по мосту в тот же день, возвращайтесь ранним дневным рейсом."
    },
    {
     "hoi": "Где находится станция канатной дороги Хон Тхом?",
     "dap": "Станция отправления канатной дороги Хон Тхом — станция Anh Duong в An Thoi, на юге Фукуока, в районе Sunset Town. Трансфер до станции в билет не входит."
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>Канатная дорога:</strong> 3 рейса в день — утром 09:30–11:30, днём 13:30–14:00, после обеда 15:30–17:30; около 15–30 минут в одну сторону.</li>\n<li><strong>На острове:</strong> Aquatopia 10:00–16:45, Exotica Park 09:30–16:45, пляж 09:30–16:00, буфет Mango 11:00–14:30.</li>\n<li><strong>Билет на Мост Поцелуев (Kiss Bridge)</strong> (Sunset Town): вход с 07:00 до 17:30 или после 20:15.</li>\n<li><strong>Нельзя брать в кабину:</strong> багаж длиннее 80 см или тяжелее 30 кг, животных, запрещённые товары, оружие, продукты с сильным запахом или замороженные, химикаты, легковоспламеняющиеся и взрывоопасные предметы.</li>\n<li><strong>Буфет Mango</strong> работает 11:00–14:30 на острове Хон Тхом.</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>Дети:</strong> ниже 1 м — бесплатно; 1 м – ниже 1,4 м — детский билет; от 1,4 м — взрослый билет.</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>Возврат, отмена, перенос даты:</strong> при бронировании оплачивается 100%; после оплаты нельзя поменять тип билета или дату; при отмене удерживается 100%; при ошибке оплаты деньги возвращаются полностью. Если Sun World отменяет рейсы из-за форс-мажора (погода, поломка), вы можете выбрать другую дату или запросить возврат денег.</li>\n</ul>"
  }
 },
 {
  "id": 66493,
  "fields": {
   "field_rtvtq_the_tieu_de": "VinWonders Фукуок",
   "field_rtvtq_thoi_gian": "1 день",
   "field_rtvtq_the_loai": "Тематический парк",
   "field_rtvtq_the_goc": "Для всей семьи",
   "field_rtvtq_the_nhan": "Билет в Teddy Bear Museum в подарок\nЕсть комбо VinWonders + Safari на 1 день",
   "field_rtvtq_the_tick": "Открыт 09:00–21:00, вход до 19:00",
   "field_rtvtq_tim": "билет VinWonders Фукуок Phu Quoc тематический парк аквапарк",
   "field_rtvtq_noi_bat": "**Более 100 аттракционов** — от спокойных до экстремальных, в 6 тематических зонах.\n**Дворец Морского царя**: океанариум в форме черепахи, шоу русалок в 11:00 и 14:00.\n**Аквапарк** с множеством водных горок, уже входит в билет.\n**Шоу Once** каждый вечер 19:00–19:20.\n**Билет в Teddy Bear Museum** в Grand World в подарок при покупке отдельного билета VinWonders.",
   "field_rtvtq_diem_chu": "610 отзывов на Tripadvisor",
   "field_rtvtq_dia_diem": "Bai Dai, Ganh Dau, север Фукуока",
   "field_rtvtq_tra_loi": "<p>Билет VinWonders Фукуок стоит 1 050 000 VND для взрослых и 800 000 VND для детей ростом от 1 м, но ниже 1,4 м, и гостей от 60 лет; дети ниже 1 м — бесплатно. Билет включает вход в игровые зоны, аквапарк и шоу Once, а также билет в Teddy Bear Museum в Grand World в подарок. VinWonders открыт 09:00–21:00, вход до 19:00.</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "⏱️",
     "nhan": "Часы работы",
     "gia_tri": "09:00–21:00, вход до 19:00"
    },
    {
     "icon": "🎫",
     "nhan": "QR-билет",
     "gia_tri": "Приходит на e-mail, сканируется на входе"
    },
    {
     "icon": "📏",
     "nhan": "Дети, пожилые",
     "gia_tri": "Ниже 1 м бесплатно · от 60 лет льготный билет"
    },
    {
     "icon": "🎭",
     "nhan": "Шоу Once",
     "gia_tri": "Каждый вечер 19:00–19:20"
    }
   ],
   "field_rtvtq_nhan_ct": "Пожилые (от 60 лет)",
   "field_rtvtq_goi": [
    {
     "ten_goi": "Билет VinWonders Фукуок",
     "goc": "Vé VinWonders Phú Quốc",
     "tieu_de": "Билет VinWonders Фукуок на 1 день",
     "nhan": "Teddy Bear Museum в подарок",
     "mo_ta": "Вход в VinWonders: игровые зоны, аквапарк, океанариум и шоу Once.",
     "bao_gom": "<ul>\n<li>Вход в VinWonders Фукуок в выбранный день</li>\n<li>Аттракционы в игровых зонах и аквапарк</li>\n<li>Шоу Once (19:00–19:20)</li>\n<li>1 билет в Teddy Bear Museum в Grand World в подарок</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Дорога до VinWonders</li>\n<li>Еда и напитки</li>\n<li>Электрокар по парку (80 000–100 000 VND с человека), аренда коляски, зонта и другие личные расходы</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Получите QR-код на e-mail после оплаты</li>\n<li>Отсканируйте его на входе VinWonders в выбранный день, до 19:00</li>\n<li>Гостям от 60 лет нужно взять паспорт или удостоверение личности</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Комбо VinWonders + Safari на 1 день",
     "goc": "Combo VinWonders + Safari 1 ngày",
     "tieu_de": "Комбо VinWonders + Vinpearl Safari на 1 день",
     "nhan": "Два парка за 1 день",
     "mo_ta": "Vinpearl Safari утром и VinWonders после обеда, в один и тот же день.",
     "bao_gom": "<ul>\n<li>Вход в Vinpearl Safari</li>\n<li>Вход в VinWonders в тот же день, включая аквапарк и шоу Once</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Дорога до обоих парков</li>\n<li>Еда и напитки</li>\n<li>Электрокар по парку, кормление животных, фото с животными</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Получите QR-код на e-mail после оплаты</li>\n<li>Оба парка посещаются строго в выбранный день</li>\n<li>Лучше начать с Safari утром (открыт 09:00–16:00), а после обеда перейти в VinWonders</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "Цены по прайс-листу VinWonders – Safari, действующему с 01/10/2026.",
   "field_rtvtq_faq": [
    {
     "hoi": "Сколько стоит билет в VinWonders Фукуок?",
     "dap": "Билет VinWonders Фукуок стоит 1 050 000 VND для взрослых и 800 000 VND для детей ростом от 1 м, но ниже 1,4 м, и гостей от 60 лет (цены с 01/10/2026); дети ниже 1 м — бесплатно. Комбо VinWonders + Safari на 1 день стоит 1 500 000 VND для взрослых и 1 100 000 VND для детей и пожилых гостей."
    },
    {
     "hoi": "Во сколько открывается VinWonders Фукуок?",
     "dap": "VinWonders Фукуок работает ежедневно 09:00–21:00, вход прекращается после 19:00. Шоу Once идёт 19:00–19:20, поэтому, чтобы его увидеть, приходите до 19:00."
    },
    {
     "hoi": "Входит ли аквапарк в билет VinWonders?",
     "dap": "Да. Билет VinWonders включает аттракционы в игровых зонах, аквапарк и шоу Once; еда, электрокар по парку и аренда оплачиваются отдельно."
    },
    {
     "hoi": "Можно ли успеть в VinWonders и Safari за 1 день?",
     "dap": "Да, если пойти в Vinpearl Safari утром (открыт 09:00–16:00), а после обеда перейти в VinWonders. Комбо на 1 день действует в оба парка строго в выбранный день."
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>Часы работы VinWonders:</strong> 09:00–21:00, вход прекращается после 19:00.</li>\n<li><strong>Шоу Once:</strong> 19:00–19:20 у Таинственного замка; шоу русалок во Дворце Морского царя — в 11:00 и 14:00.</li>\n<li><strong>Часы работы Safari:</strong> 09:00–16:00.</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>Дети:</strong> ниже 1 м — бесплатно; 1 м – ниже 1,4 м — детский билет; от 1,4 м — взрослый билет.</li>\n<li><strong>Пожилые гости:</strong> от 60 лет, на входе нужно показать паспорт или удостоверение личности.</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>Возврат, отмена, перенос даты:</strong> после покупки билет не возвращается, не отменяется и не переносится; если оператор отменяет работу из-за форс-мажора, вы можете выбрать другую дату или запросить возврат денег.</li>\n</ul>"
  }
 },
 {
  "id": 66436,
  "fields": {
   "field_rtvtq_the_tieu_de": "Vinpearl Safari Фукуок",
   "field_rtvtq_thoi_gian": "Полдня",
   "field_rtvtq_the_loai": "Сафари-парк",
   "field_rtvtq_the_goc": "Любят семьи",
   "field_rtvtq_the_nhan": "Билет в Teddy Bear Museum в подарок",
   "field_rtvtq_the_tick": "Более 150 видов животных, поездка на автобусе в зону сафари",
   "field_rtvtq_tim": "билет Vinpearl Safari Фукуок Phu Quoc сафари-парк зоопарк",
   "field_rtvtq_noi_bat": "**Люди в автобусе, животные на свободе**: поездка на специальном транспорте по зоне сафари.\n**Шоу животных и танец зулу** в 09:20, 11:20 и 15:30.\n**Можно покормить жирафов и слонов** на месте (30 000 VND за порцию).\n**Kid Zoo**: дети пробуют себя в роли смотрителя животных.\n**Билет в Teddy Bear Museum** в Grand World в подарок при покупке отдельного билета Safari.",
   "field_rtvtq_diem_chu": "610 отзывов на Tripadvisor",
   "field_rtvtq_dia_diem": "Ganh Dau, север Фукуока",
   "field_rtvtq_tra_loi": "<p>Билет в Vinpearl Safari Фукуок стоит 950 000 VND для взрослых и 710 000 VND для детей ростом от 1 м, но ниже 1,4 м, и пожилых гостей; дети ниже 1 м — бесплатно. Билет даёт вход во все зоны парка, а билет в Teddy Bear Museum в Grand World — в подарок. Vinpearl Safari открыт 09:00–16:00, лучше приходить утром, пока не жарко.</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "⏱️",
     "nhan": "Часы работы",
     "gia_tri": "09:00–16:00"
    },
    {
     "icon": "🎫",
     "nhan": "QR-билет",
     "gia_tri": "Приходит на e-mail, сканируется на входе"
    },
    {
     "icon": "📏",
     "nhan": "Дети, пожилые",
     "gia_tri": "Ниже 1 м бесплатно · от 60 лет льготный билет"
    },
    {
     "icon": "🦒",
     "nhan": "Шоу животных",
     "gia_tri": "09:20 · 11:20 · 15:30"
    }
   ],
   "field_rtvtq_nhan_ct": "Пожилые (от 60 лет)",
   "field_rtvtq_goi": [
    {
     "ten_goi": "Билет в сафари-парк",
     "goc": "Vé Safari",
     "tieu_de": "Билет в Vinpearl Safari Фукуок",
     "nhan": "Teddy Bear Museum в подарок",
     "mo_ta": "Вход во все зоны Vinpearl Safari, включая зону сафари со свободно гуляющими животными.",
     "bao_gom": "<ul>\n<li>Вход во все зоны Vinpearl Safari</li>\n<li>1 билет в Teddy Bear Museum в Grand World в подарок</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Дорога до Safari</li>\n<li>Кормление слонов или жирафов (30 000 VND за порцию)</li>\n<li>Фото с животными (50 000 VND), электрокар (100 000 VND с человека)</li>\n<li>Еда, напитки и другие личные расходы</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Получите QR-код на e-mail после оплаты</li>\n<li>Отсканируйте его на входе Safari в часы работы 09:00–16:00</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Комбо-билет: Сафари + VinWonders на 1 день",
     "goc": "Combo Safari + VinWonders 1 ngày",
     "tieu_de": "Комбо Vinpearl Safari + VinWonders на 1 день",
     "nhan": "Два парка за 1 день",
     "mo_ta": "Safari утром, VinWonders после обеда, в один и тот же день.",
     "bao_gom": "<ul>\n<li>Вход в Vinpearl Safari</li>\n<li>Вход в VinWonders в тот же день, включая аквапарк и шоу Once</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Дорога до обоих парков</li>\n<li>Еда, напитки, электрокар по парку, кормление животных</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Получите QR-код на e-mail после оплаты</li>\n<li>Оба парка посещаются строго в выбранный день</li>\n<li>В Safari нужно войти до 16:00, в VinWonders вход до 19:00</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Билет в сафари-парк Фукуока + зоотрамвай + приоритетный вход",
     "goc": "Vé Safari Phú Quốc + Xe Zoo Trạm + Lối vào cổng ưu tiên tại Safari",
     "tieu_de": "Билет Safari + зоотрамвай Zoo Tram + приоритетный вход",
     "nhan": "Меньше ходить пешком",
     "mo_ta": "Билет Safari с поездкой на зоотрамвае Zoo Tram по парку и приоритетным входом, билет в Teddy Bear Museum в подарок.",
     "bao_gom": "<ul>\n<li>Вход во все зоны Vinpearl Safari</li>\n<li>Зоотрамвай Zoo Tram по парку</li>\n<li>Приоритетный вход в Safari</li>\n<li>1 билет в Teddy Bear Museum в Grand World в подарок</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Дорога до Safari</li>\n<li>Кормление животных, фото с животными</li>\n<li>Еда, напитки и другие личные расходы</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Получите QR-код на e-mail после оплаты</li>\n<li>Отсканируйте его у приоритетного входа Safari</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Билет на ночное сафари в Фукуоке",
     "goc": "Vé Night Safari Phú Quốc",
     "tieu_de": "Билет на ночное сафари Night Safari Фукуок",
     "nhan": "Вечером",
     "mo_ta": "Посещение Vinpearl Safari вечером.",
     "bao_gom": "<ul>\n<li>Билет на Night Safari Фукуок в выбранный день</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Дорога до Safari</li>\n<li>Еда, напитки и другие личные расходы</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Получите QR-код на e-mail после оплаты</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "Цены по прайс-листу VinWonders – Safari, действующему с 01/10/2026.",
   "field_rtvtq_faq": [
    {
     "hoi": "Сколько стоит билет в Vinpearl Safari Фукуок?",
     "dap": "Билет в Vinpearl Safari стоит 950 000 VND для взрослых и 710 000 VND для детей ростом от 1 м, но ниже 1,4 м, и пожилых гостей (цены с 01/10/2026); дети ниже 1 м — бесплатно. Билет с зоотрамваем Zoo Tram и приоритетным входом стоит 1 200 000 VND для взрослых."
    },
    {
     "hoi": "Во сколько открывается Vinpearl Safari?",
     "dap": "Vinpearl Safari работает ежедневно 09:00–16:00. Шоу животных и танец зулу проходят в 09:20, 11:20 и 15:30."
    },
    {
     "hoi": "Когда лучше идти в Vinpearl Safari — утром или после обеда?",
     "dap": "Лучше утром, пока не жарко. Ближе к полудню становится жарко, многие животные уходят отдыхать, и увидеть их сложнее."
    },
    {
     "hoi": "Можно ли пронести еду в Vinpearl Safari?",
     "dap": "В Vinpearl Safari нельзя проносить еду. Семьи с маленькими детьми могут взять с собой немного еды для ребёнка."
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>Часы работы Safari:</strong> 09:00–16:00.</li>\n<li><strong>Шоу животных и танец зулу:</strong> 09:20, 11:20 и 15:30 у главного входа.</li>\n<li><strong>Часы работы VinWonders:</strong> 09:00–21:00, вход прекращается после 19:00.</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>Дети:</strong> ниже 1 м — бесплатно; 1 м – ниже 1,4 м — детский билет; от 1,4 м — взрослый билет.</li>\n<li><strong>Пожилые гости:</strong> от 60 лет, на входе нужно показать паспорт или удостоверение личности.</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>Возврат, отмена, перенос даты:</strong> после покупки билет не возвращается, не отменяется и не переносится; если оператор отменяет работу из-за форс-мажора, вы можете выбрать другую дату или запросить возврат денег.</li>\n</ul>"
  }
 },
 {
  "id": 66354,
  "fields": {
   "field_rtvtq_the_tieu_de": "Шоу Symphony of the Sea",
   "field_rtvtq_thoi_gian": "Вечер",
   "field_rtvtq_the_loai": "Шоу фейерверков на море",
   "field_rtvtq_the_goc": "Вечернее шоу",
   "field_rtvtq_the_nhan": "Билет на Мост Поцелуев (Kiss Bridge) в подарок\nНапиток и попкорн в подарок",
   "field_rtvtq_the_tick": "Основное шоу 19:30–20:05 в Sunset Town",
   "field_rtvtq_tim": "билет шоу Symphony of the Sea фейерверк Sunset Town Фукуок",
   "field_rtvtq_noi_bat": "**Сцена 3 000 м²** длиной 200 м прямо на воде у Sunset Town.\n**14 гидроциклов и 8 флайбордов** выступают вместе с фейерверками, музыкой и светом.\n**Основное шоу 19:30–20:05**, высотный фейерверк 21:30–21:35.\n**С билетом на трибуну — билет на Мост Поцелуев (Kiss Bridge)**, напиток и попкорн в подарок.",
   "field_rtvtq_diem_chu": "610 отзывов на Tripadvisor",
   "field_rtvtq_dia_diem": "Sunset Town, An Thoi, юг Фукуока",
   "field_rtvtq_tra_loi": "<p>Билет на Symphony of the Sea с местом на трибуне стоит 700 000 VND, цена для взрослых и детей одинаковая; дети ниже 1 м — бесплатно. Основное шоу идёт 19:30–20:05 на море у Sunset Town (An Thoi). С билетом на трибуну вы получаете в подарок билет на Мост Поцелуев (Kiss Bridge), напиток и попкорн; есть также пакеты с просмотром шоу и ужином-буфетом.</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "🎆",
     "nhan": "Основное шоу",
     "gia_tri": "Каждый вечер 19:30–20:05"
    },
    {
     "icon": "🏟️",
     "nhan": "Трибуна открывается",
     "gia_tri": "С 18:00, лучше прийти за 30 минут"
    },
    {
     "icon": "📏",
     "nhan": "Дети",
     "gia_tri": "Ниже 1 м бесплатно"
    },
    {
     "icon": "🎁",
     "nhan": "Подарки к билету на трибуну",
     "gia_tri": "Мост Поцелуев (Kiss Bridge) + напиток + попкорн"
    }
   ],
   "field_rtvtq_goi": [
    {
     "ten_goi": "Symphony of the Sea – Стандартный билет",
     "goc": "Symphony of the Sea",
     "tieu_de": "Билет Symphony of the Sea — место на трибуне",
     "nhan": "Kiss Bridge в подарок",
     "mo_ta": "Место на трибуне, билет на Мост Поцелуев (Kiss Bridge), напиток и попкорн в подарок.",
     "bao_gom": "<ul>\n<li>Билет на шоу Symphony of the Sea, место на трибуне</li>\n<li>Билет на Мост Поцелуев (Kiss Bridge)</li>\n<li>Напиток и попкорн</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Трансфер</li>\n<li>Еда, напитки и личные расходы сверх пакета</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Получите QR-код на e-mail после оплаты</li>\n<li>Трибуна открывается в 18:00, лучше прийти за 30 минут до шоу</li>\n<li>Билет на Мост Поцелуев (Kiss Bridge) действует с 07:00 до 17:30 или после 20:15</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Beach Chill Show – Пляжная зона",
     "goc": "Chill Show Bãi Biển",
     "tieu_de": "Chill Show — просмотр на пляже Vinh Hoang Hon",
     "nhan": "С едой",
     "mo_ta": "Просмотр Symphony of the Sea на пляже с едой и напитками (F&B).",
     "bao_gom": "<ul>\n<li>Место для просмотра Symphony of the Sea на пляже Vinh Hoang Hon</li>\n<li>Еда и напитки (F&amp;B) по пакету</li>\n<li>Билет на Мост Поцелуев (Kiss Bridge)</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Трансфер</li>\n<li>Еда, напитки и личные расходы сверх пакета</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Получите QR-код на e-mail после оплаты</li>\n<li>Пляжная зона открывается в 18:00</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Dinner Show – Воскресенье–четверг",
     "goc": "Dinner Show – CN đến T5",
     "tieu_de": "Dinner Show (воскресенье – четверг)",
     "nhan": "Ужин-буфет",
     "mo_ta": "Symphony of the Sea + ужин-буфет + напитки без ограничений в ресторане Sun Bavaria.",
     "bao_gom": "<ul>\n<li>Просмотр Symphony of the Sea из ресторана Sun Bavaria</li>\n<li>Ужин-буфет и напитки без ограничений</li>\n<li>Билет на Мост Поцелуев (Kiss Bridge)</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Доплата за VIP-стол у моря: 800 000 VND за стол на 4 места, 1 600 000 VND на 8 мест, 3 200 000 VND на 16 мест</li>\n<li>Трансфер</li>\n<li>Еда, напитки и личные расходы сверх пакета</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Получите QR-код на e-mail после оплаты</li>\n<li>Действует только с воскресенья по четверг</li>\n<li>Буфет работает 18:00–21:00</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Dinner Show – Пятница и суббота",
     "goc": "Dinner Show – T6 & T7",
     "tieu_de": "Dinner Show (пятница, суббота)",
     "nhan": "Ужин-буфет в выходные",
     "mo_ta": "Symphony of the Sea + ужин-буфет + напитки без ограничений в ресторане Sun Bavaria.",
     "bao_gom": "<ul>\n<li>Просмотр Symphony of the Sea из ресторана Sun Bavaria</li>\n<li>Ужин-буфет и напитки без ограничений</li>\n<li>Билет на Мост Поцелуев (Kiss Bridge)</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Доплата за VIP-стол у моря: 800 000 VND за стол на 4 места, 1 600 000 VND на 8 мест, 3 200 000 VND на 16 мест</li>\n<li>Трансфер</li>\n<li>Еда, напитки и личные расходы сверх пакета</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Получите QR-код на e-mail после оплаты</li>\n<li>Действует только в пятницу и субботу</li>\n<li>Буфет работает 18:00–21:00</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "Цены по прайс-листу Sun World – Sunset Town и ресторана Bavaria, действующему с 08/11/2026.",
   "field_rtvtq_faq": [
    {
     "hoi": "Сколько стоит билет на Symphony of the Sea?",
     "dap": "Билет на Symphony of the Sea с местом на трибуне стоит 700 000 VND, цена для взрослых и детей одинаковая, дети ниже 1 м — бесплатно (прайс-лист Sun World с 08/11/2026). Chill Show на пляже стоит 800 000 VND, Dinner Show — 1 200 000 VND (воскресенье – четверг) и 1 300 000 VND (пятница, суббота)."
    },
    {
     "hoi": "Во сколько начинается шоу Symphony of the Sea?",
     "dap": "Основное шоу Symphony of the Sea идёт 19:30–20:05 на море у Sunset Town, высотный фейерверк — 21:30–21:35. Трибуна открывается в 18:00."
    },
    {
     "hoi": "Входит ли билет на Мост Поцелуев (Kiss Bridge) в билет Symphony of the Sea?",
     "dap": "Да. С билетом на трибуну вы получаете в подарок билет на Мост Поцелуев (Kiss Bridge), напиток и попкорн. Билет на мост действует с 07:00 до 17:30 или после 20:15, поэтому подняться на мост можно после шоу."
    },
    {
     "hoi": "Можно ли вернуть деньги за билет Symphony of the Sea при отмене?",
     "dap": "При отмене более чем за 24 часа возвращается 80%; при отмене менее чем за 24 часа до начала шоу, опоздании или неявке деньги не возвращаются. Если шоу переносят из-за погоды, билет можно перенести на другую дату или вернуть 100%."
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>Основное шоу:</strong> 19:30–20:05; высотный фейерверк 21:30–21:35.</li>\n<li><strong>Трибуна и пляжная зона</strong> открываются в 18:00; ресторан Sun Bavaria работает 17:00–23:00, буфет — 18:00–21:00.</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>Дети:</strong> ниже 1 м — бесплатно; от 1 м — по цене взрослого билета.</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>Отмена:</strong> более чем за 24 часа — возврат 80%; менее чем за 24 часа до начала шоу, при опоздании или неявке — без возврата.</li>\n<li><strong>Плохая погода:</strong> шоу могут перенести; билет можно перенести на другую дату или вернуть 100%, если перенос невозможен.</li>\n</ul>"
  }
 },
 {
  "id": 66516,
  "fields": {
   "field_rtvtq_the_tieu_de": "Grand World Фукуок",
   "field_rtvtq_thoi_gian": "Полдня",
   "field_rtvtq_the_loai": "Ночной город и шоу",
   "field_rtvtq_the_goc": "Вечернее шоу",
   "field_rtvtq_the_nhan": "Прогулка на гондоле по Venice River\nTeddy Bear Museum",
   "field_rtvtq_the_tick": "Большое вечернее шоу 20:15–21:00",
   "field_rtvtq_tim": "билет Grand World Фукуок Phu Quoc The Quintessence of Vietnam Teddy Bear Museum Venice River гондола",
   "field_rtvtq_noi_bat": "**Шоу The Quintessence of Vietnam**: большое вечернее шоу 20:15–21:00.\n**Прогулка на гондоле по каналу Venice River** 09:00–12:30 и 14:00–22:00.\n**Teddy Bear Museum** открыт 08:00–22:00.\n**Территория открыта 06:00–23:59**, много уличных шоу с 15:30.",
   "field_rtvtq_diem_chu": "610 отзывов на Tripadvisor",
   "field_rtvtq_dia_diem": "Bai Dai, Ganh Dau, север Фукуока",
   "field_rtvtq_tra_loi": "<p>Билет на шоу The Quintessence of Vietnam в Grand World Фукуок стоит 300 000 VND для взрослых и 230 000 VND для детей ростом от 1 м, но ниже 1,4 м, и пожилых гостей; билет в Teddy Bear Museum или на прогулку на гондоле — 200 000 VND, комбо из 2–3 услуг — 300 000–500 000 VND. Территория Grand World открыта 06:00–23:59, большое шоу The Quintessence of Vietnam идёт 20:15–21:00.</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "🕕",
     "nhan": "Территория",
     "gia_tri": "Ежедневно 06:00–23:59"
    },
    {
     "icon": "🎭",
     "nhan": "The Quintessence of Vietnam",
     "gia_tri": "Большое шоу 20:15–21:00"
    },
    {
     "icon": "🛶",
     "nhan": "Гондолы",
     "gia_tri": "09:00–12:30 · 14:00–22:00"
    },
    {
     "icon": "🧸",
     "nhan": "Teddy Bear Museum",
     "gia_tri": "08:00–22:00"
    }
   ],
   "field_rtvtq_goi": [
    {
     "ten_goi": "Шоу The Quintessence of Vietnam",
     "goc": "Vé show Tinh Hoa Việt Nam",
     "tieu_de": "Билет на шоу The Quintessence of Vietnam",
     "nhan": "Вечернее шоу",
     "mo_ta": "Большое шоу 20:15–21:00 в Grand World.",
     "bao_gom": "<ul>\n<li>Шоу The Quintessence of Vietnam (большое шоу 20:15–21:00)</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Дорога до Grand World</li>\n<li>Электрокар по территории (100 000 VND с человека)</li>\n<li>Еда, напитки и другие личные расходы</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Получите QR-код на e-mail после оплаты</li>\n<li>Приходите до начала шоу в 20:15</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Teddy Bear Museum",
     "goc": "Vé bảo tàng Gấu Teddy",
     "tieu_de": "Билет в Teddy Bear Museum",
     "nhan": "",
     "mo_ta": "Посещение Teddy Bear Museum, открыт 08:00–22:00.",
     "bao_gom": "<ul>\n<li>Teddy Bear Museum</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Дорога до Grand World</li>\n<li>Электрокар по территории (100 000 VND с человека)</li>\n<li>Еда, напитки и другие личные расходы</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Получите QR-код на e-mail после оплаты</li>\n<li>Вход в музей в часы работы 08:00–22:00</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Прогулка на лодке по Venice River",
     "goc": "Vé đi thuyền Gondola",
     "tieu_de": "Билет на прогулку на гондоле по каналу Venice River",
     "nhan": "",
     "mo_ta": "Прогулка на гондоле по каналу Venice River.",
     "bao_gom": "<ul>\n<li>Прогулка на гондоле по каналу Venice River</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Дорога до Grand World</li>\n<li>Электрокар по территории (100 000 VND с человека)</li>\n<li>Еда, напитки и другие личные расходы</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Получите QR-код на e-mail после оплаты</li>\n<li>Посадка на гондолу в 09:00–12:30 или 14:00–22:00</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "The Quintessence of Vietnam + Teddy Bear Museum",
     "goc": "Tinh Hoa Việt Nam + Bảo Tàng Gấu",
     "tieu_de": "Комбо The Quintessence of Vietnam + Teddy Bear Museum",
     "nhan": "Комбо из 2 услуг",
     "mo_ta": "Большое шоу The Quintessence of Vietnam и посещение Teddy Bear Museum.",
     "bao_gom": "<ul>\n<li>Шоу The Quintessence of Vietnam (большое шоу 20:15–21:00)</li>\n<li>Teddy Bear Museum</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Дорога до Grand World</li>\n<li>Электрокар по территории (100 000 VND с человека)</li>\n<li>Еда, напитки и другие личные расходы</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Получите QR-код на e-mail после оплаты</li>\n<li>Обе услуги используются в выбранный день</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Venice River + Teddy Bear Museum",
     "goc": "Chèo thuyền Venice + Bảo Tàng Gấu",
     "tieu_de": "Комбо: гондола Venice River + Teddy Bear Museum",
     "nhan": "Комбо из 2 услуг",
     "mo_ta": "Прогулка на гондоле по каналу Venice River и посещение Teddy Bear Museum.",
     "bao_gom": "<ul>\n<li>Прогулка на гондоле по каналу Venice River</li>\n<li>Teddy Bear Museum</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Дорога до Grand World</li>\n<li>Электрокар по территории (100 000 VND с человека)</li>\n<li>Еда, напитки и другие личные расходы</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Получите QR-код на e-mail после оплаты</li>\n<li>Обе услуги используются в выбранный день</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Venice River + The Quintessence of Vietnam",
     "goc": "Chèo thuyền Venice + Tinh Hoa Việt Nam",
     "tieu_de": "Комбо: гондола Venice River + The Quintessence of Vietnam",
     "nhan": "Комбо из 2 услуг",
     "mo_ta": "Прогулка на гондоле после обеда, затем большое шоу The Quintessence of Vietnam.",
     "bao_gom": "<ul>\n<li>Прогулка на гондоле по каналу Venice River</li>\n<li>Шоу The Quintessence of Vietnam (большое шоу 20:15–21:00)</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Дорога до Grand World</li>\n<li>Электрокар по территории (100 000 VND с человека)</li>\n<li>Еда, напитки и другие личные расходы</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Получите QR-код на e-mail после оплаты</li>\n<li>Гондола 14:00–22:00, шоу в 20:15</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Venice River + The Quintessence of Vietnam + Teddy Bear Museum",
     "goc": "Chèo thuyền Venice + Tinh Hoa Việt Nam + Bảo Tàng Gấu",
     "tieu_de": "Комбо из 3 услуг: гондола Venice River + The Quintessence of Vietnam + Teddy Bear Museum",
     "nhan": "Весь Grand World",
     "mo_ta": "Прогулка на гондоле, Teddy Bear Museum и большое шоу The Quintessence of Vietnam.",
     "bao_gom": "<ul>\n<li>Прогулка на гондоле по каналу Venice River</li>\n<li>Teddy Bear Museum</li>\n<li>Шоу The Quintessence of Vietnam (большое шоу 20:15–21:00)</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Дорога до Grand World</li>\n<li>Электрокар по территории (100 000 VND с человека)</li>\n<li>Еда, напитки и другие личные расходы</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Получите QR-код на e-mail после оплаты</li>\n<li>Все три услуги используются в выбранный день</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Daily Tour Grand World – Phu Quoc Tron Vi",
     "goc": "Daily Tour Grand World – Phú Quốc Trọn Vị",
     "tieu_de": "Дневной тур Grand World – Phu Quoc Tron Vi",
     "nhan": "Дневной тур",
     "mo_ta": "Пакет дневного тура Grand World «Phu Quoc Tron Vi».",
     "bao_gom": "",
     "khong_bao_gom": "<ul>\n<li>Дорога до Grand World</li>\n<li>Электрокар по территории (100 000 VND с человека)</li>\n<li>Еда, напитки и другие личные расходы</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Получите QR-код на e-mail после оплаты</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Daily Tour Grand World – Phu Quoc Het Y",
     "goc": "Daily Tour Grand World – Phú Quốc Hết Ý",
     "tieu_de": "Дневной тур Grand World – Phu Quoc Het Y",
     "nhan": "Дневной тур",
     "mo_ta": "Пакет дневного тура Grand World «Phu Quoc Het Y».",
     "bao_gom": "",
     "khong_bao_gom": "<ul>\n<li>Дорога до Grand World</li>\n<li>Электрокар по территории (100 000 VND с человека)</li>\n<li>Еда, напитки и другие личные расходы</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Получите QR-код на e-mail после оплаты</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "Цены по прайс-листу Grand World Фукуок, действующему с 01/10/2026.",
   "field_rtvtq_faq": [
    {
     "hoi": "Сколько стоят билеты в Grand World Фукуок?",
     "dap": "В Grand World на каждую услугу продаётся отдельный билет: шоу The Quintessence of Vietnam — 300 000 VND, Teddy Bear Museum и прогулка на гондоле — по 200 000 VND (цены для взрослых с 01/10/2026). Комбо из 3 услуг стоит 500 000 VND для взрослых."
    },
    {
     "hoi": "Во сколько идёт шоу The Quintessence of Vietnam?",
     "dap": "Большое шоу The Quintessence of Vietnam идёт вечером 20:15–21:00; утром проходит мини-шоу 08:00–12:00. Расписание может меняться из-за погоды."
    },
    {
     "hoi": "Во сколько можно покататься на гондоле в Grand World?",
     "dap": "Гондолы по каналу Venice River ходят 09:00–12:30 и 14:00–22:00. Удобно покататься после обеда и остаться на шоу The Quintessence of Vietnam в 20:15."
    },
    {
     "hoi": "Можно ли вернуть или отменить билет в Grand World?",
     "dap": "Купленный билет не возвращается, не отменяется и не переносится. При форс-мажоре можно перенести дату или запросить возврат денег."
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>Территория Grand World:</strong> ежедневно 06:00–23:59.</li>\n<li><strong>Шоу The Quintessence of Vietnam:</strong> большое шоу 20:15–21:00, утреннее мини-шоу 08:00–12:00.</li>\n<li><strong>Гондолы по каналу Venice River:</strong> 09:00–12:30 и 14:00–22:00.</li>\n<li><strong>Teddy Bear Museum:</strong> 08:00–22:00.</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>Дети:</strong> ниже 1 м — бесплатно; 1 м – ниже 1,4 м — детский билет; дети до 14 лет — только в сопровождении взрослых.</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>Возврат, отмена, перенос даты:</strong> купленный билет не возвращается, не отменяется и не переносится; при форс-мажоре можно перенести дату или запросить возврат денег.</li>\n</ul>"
  }
 },
 {
  "id": 66608,
  "fields": {
   "field_rtvtq_the_tieu_de": "Прогулка по морскому дну Seawalker",
   "field_rtvtq_thoi_gian": "Полдня",
   "field_rtvtq_the_loai": "Прогулка по морскому дну",
   "field_rtvtq_the_goc": "Морское приключение",
   "field_rtvtq_the_nhan": "Уметь плавать не нужно\nГости от 4 до 65 лет",
   "field_rtvtq_the_tick": "Под водой 10–20 минут в зависимости от пакета",
   "field_rtvtq_tim": "билет Seawalker прогулка по морскому дну кораллы Фукуок sea walker",
   "field_rtvtq_noi_bat": "**Уметь плавать не нужно**: специальный шлем, дышите как обычно, волосы остаются сухими.\n**Прогулка по морскому дну 10–20 минут** в зависимости от пакета: кораллы и кормление рыб.\n**Дайвер-инструктор** рядом с вами под водой.\n**В пакетах «Стандарт» и «VIP»** есть подводная фото- и видеосъёмка.",
   "field_rtvtq_diem_chu": "610 отзывов на Tripadvisor",
   "field_rtvtq_dia_diem": "Коралловый парк, в составе морского тура на катере по островам Фукуока",
   "field_rtvtq_tra_loi": "<p>Билет на прогулку по морскому дну Seawalker стоит 1 250 000 VND за пакет «Экспириенс» (10 минут), 1 550 000 VND за пакет «Стандарт» (15 минут, с фото- и видеосъёмкой) и 2 150 000 VND за пакет «VIP» (20 минут); цена для всех гостей одинаковая. Уметь плавать не нужно, принимают гостей от 4 до 65 лет с хорошим здоровьем.</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "🤿",
     "nhan": "Уметь плавать не нужно",
     "gia_tri": "Специальный шлем"
    },
    {
     "icon": "👨‍👩‍👧",
     "nhan": "Возраст",
     "gia_tri": "От 4 до 65 лет"
    },
    {
     "icon": "⏱️",
     "nhan": "Под водой",
     "gia_tri": "10–20 минут в зависимости от пакета"
    },
    {
     "icon": "🚤",
     "nhan": "В составе",
     "gia_tri": "Морского тура на катере"
    }
   ],
   "field_rtvtq_nhan_nl": "Каждый гость (от 4 до 65 лет)",
   "field_rtvtq_ghi_chu_gia": "Одна цена для всех гостей",
   "field_rtvtq_goi": [
    {
     "ten_goi": "Пакет «Экспириенс»",
     "goc": "Gói Trải nghiệm",
     "tieu_de": "Пакет «Экспириенс» — 10 минут",
     "nhan": "Для первого раза",
     "mo_ta": "Прогулка по морскому дну, 10 минут в коралловом парке, кормление рыб.",
     "bao_gom": "<ul>\n<li>Прогулка по морскому дну 10 минут</li>\n<li>Кормление рыб под водой</li>\n<li>Специальный шлем, дайвер-инструктор рядом</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Подводная фото- и видеосъёмка</li>\n<li>Дорога до места погружения (в составе морского тура на катере)</li>\n<li>Другие личные расходы</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Получите QR-код на e-mail после оплаты</li>\n<li>Не участвуйте, если у вас болезни сердца или органов дыхания</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Пакет «Стандарт»",
     "goc": "Gói Tiêu chuẩn",
     "tieu_de": "Пакет «Стандарт» — 15 минут, с фотосъёмкой",
     "nhan": "С фото и видео",
     "mo_ta": "Прогулка по морскому дну 15 минут, кормление рыб, фото- и видеосъёмка.",
     "bao_gom": "<ul>\n<li>Прогулка по морскому дну 15 минут</li>\n<li>Кормление рыб под водой</li>\n<li>Подводная фото- и видеосъёмка</li>\n<li>Специальный шлем, дайвер-инструктор рядом</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Дорога до места погружения (в составе морского тура на катере)</li>\n<li>Другие личные расходы</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Получите QR-код на e-mail после оплаты</li>\n<li>Не участвуйте, если у вас болезни сердца или органов дыхания</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Пакет «VIP»",
     "goc": "Gói VIP",
     "tieu_de": "Пакет «VIP» — 20 минут",
     "nhan": "Дольше всего",
     "mo_ta": "Прогулка по морскому дну 20 минут, кормление рыб, танец пузырей, фото- и видеосъёмка.",
     "bao_gom": "<ul>\n<li>Прогулка по морскому дну 20 минут</li>\n<li>Кормление рыб под водой</li>\n<li>Подводный танец пузырей</li>\n<li>Подводная фото- и видеосъёмка</li>\n<li>Специальный шлем, дайвер-инструктор рядом</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Дорога до места погружения (в составе морского тура на катере)</li>\n<li>Другие личные расходы</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Получите QR-код на e-mail после оплаты</li>\n<li>Не участвуйте, если у вас болезни сердца или органов дыхания</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "Цены по прайс-листу услуги прогулки по морскому дну Seawalker, сверено со страницей продукта 05/12/2026.",
   "field_rtvtq_faq": [
    {
     "hoi": "Сколько стоит прогулка по морскому дну Seawalker?",
     "dap": "Билет Seawalker стоит 1 250 000 VND за пакет «Экспириенс» (10 минут), 1 550 000 VND за пакет «Стандарт» (15 минут, с фото- и видеосъёмкой) и 2 150 000 VND за пакет «VIP» (20 минут). Цена для всех гостей одинаковая."
    },
    {
     "hoi": "Можно ли гулять по морскому дну, если не умеешь плавать?",
     "dap": "Да. Вы надеваете специальный шлем и дышите под водой как обычно, рядом дайвер-инструктор, уметь плавать не нужно."
    },
    {
     "hoi": "С какого возраста детям можно на Seawalker?",
     "dap": "Seawalker принимает гостей от 4 до 65 лет с хорошим здоровьем. Людям с болезнями сердца или органов дыхания участвовать не стоит."
    }
   ],
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>Возраст:</strong> от 4 до 65 лет, хорошее здоровье.</li>\n<li><strong>Здоровье:</strong> не участвуйте при болезнях сердца или органов дыхания — под водой меняется давление.</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>Возврат, отмена:</strong> по правилам оплаты, возврата и отмены Rooty Trip.</li>\n</ul>"
  }
 },
 {
  "id": 65443,
  "fields": {
   "field_rtvtq_dm_h1": "Билеты на достопримечательности Фукуока",
   "field_rtvtq_dm_mo_dau": "Rooty Trip продаёт 6 основных билетов на достопримечательности Фукуока: канатная дорога Хон Тхом (от 850 000 VND), Symphony of the Sea (от 700 000 VND) и Seawalker (от 1 250 000 VND) на юге острова; VinWonders (от 1 050 000 VND), Vinpearl Safari (от 950 000 VND) и Grand World (от 300 000 VND) на севере. Это цены для взрослых по прайс-листам Sun World и Vinpearl, обновлено 12/2026. Выберите дату, пакет и число гостей прямо на странице билета, оплатите онлайн и получите QR-код на e-mail для сканирования на входе.",
   "field_rtvtq_dm_seo": "<h2>Сколько стоят билеты на достопримечательности Фукуока в декабре 2026?</h2>\n<p>Взрослые билеты на Фукуоке в декабре 2026 стоят от 300 000 VND (шоу The Quintessence of Vietnam в Grand World) до 1 250 000 VND (Seawalker, пакет «Экспириенс»). Дети ростом от 1 м, но ниже 1,4 м покупают детский билет, дети ниже 1 м проходят бесплатно на объекты Sun World и Vinpearl.</p>\n<div class=\"rt-table-scroll\">\n<table>\n<thead><tr><th scope=\"col\">Билет</th><th scope=\"col\">Район</th><th scope=\"col\">Взрослый</th><th scope=\"col\">Ребёнок 1 м – ниже 1,4 м</th></tr></thead>\n<tbody>\n<tr><td>Канатная дорога Хон Тхом туда-обратно</td><td>Юг острова</td><td>850 000 VND</td><td>700 000 VND</td></tr>\n<tr><td>Symphony of the Sea (трибуна)</td><td>Юг острова</td><td>700 000 VND</td><td>700 000 VND</td></tr>\n<tr><td>Seawalker, пакет «Экспириенс»</td><td>Юг острова</td><td>1 250 000 VND</td><td>1 250 000 VND (с 4 лет)</td></tr>\n<tr><td>VinWonders Фукуок</td><td>Север острова</td><td>1 050 000 VND</td><td>800 000 VND</td></tr>\n<tr><td>Vinpearl Safari</td><td>Север острова</td><td>950 000 VND</td><td>710 000 VND</td></tr>\n<tr><td>Grand World: шоу The Quintessence of Vietnam</td><td>Север острова</td><td>300 000 VND</td><td>230 000 VND</td></tr>\n</tbody>\n</table>\n</div>\n<p class=\"rt-src\">Источник: прайс-лист Rooty Trip (Sun World — с 01/01/2026 и 08/11/2026; Vinpearl, Grand World — с 01/10/2026; Seawalker — по прайс-листу поставщика), сверено со страницами продуктов 04/12/2026.</p>\n<h3>Какие билеты взять на день на юге Фукуока?</h3>\n<p>Лучший день на юге острова: утром канатная дорога Хон Тхом, возвращение на станцию Anh Duong рейсом 15:30–17:30, затем Symphony of the Sea в 19:30 в Sunset Town. К билетам на канатную дорогу и на Symphony прилагается билет на Мост Поцелуев (Kiss Bridge); по обычному билету на мост можно пройти с 07:00 до 17:30 или после 20:15, поэтому закат лучше смотреть с пляжа Sunset Town.</p>\n<h3>Какие билеты взять на день на севере Фукуока?</h3>\n<p>На севере острова семьи с маленькими детьми обычно идут утром в Vinpearl Safari (открыт 09:00–16:00), а после обеда — в VinWonders по комбо VinWonders + Safari на 1 день за 1 500 000 VND для взрослого. Вечером можно заехать в Grand World в том же районе Ganh Dau на шоу The Quintessence of Vietnam или прогулку на гондоле по Venice River.</p>",
   "field_rtvtq_dm_faq": [
    {
     "hoi": "Как я получу билеты, купленные в Rooty Trip?",
     "dap": "После оплаты Rooty Trip присылает QR-код на e-mail; покажите QR-код на телефоне для сканирования на входе, бумажный билет не нужен. Если код не пришёл, позвоните или напишите в WhatsApp / Zalo 088.606.8886 (ежедневно 08:00–22:00)."
    },
    {
     "hoi": "С какого роста ребёнку нужен билет?",
     "dap": "На объектах Sun World и Vinpearl дети ниже 1 м проходят бесплатно, дети ростом от 1 м, но ниже 1,4 м покупают детский билет, от 1,4 м — взрослый. На Seawalker одна цена для всех гостей, детей принимают с 4 лет."
    },
    {
     "hoi": "Можно ли перенести дату или вернуть деньги после покупки?",
     "dap": "Билет на канатную дорогу Хон Тхом после покупки нельзя вернуть, отменить или перенести; если Sun World приостанавливает работу из-за погоды или форс-мажора, вы можете выбрать другую дату или запросить возврат денег. Условия по каждому билету указаны в разделе «Информация о работе и правила» на его странице."
    },
    {
     "hoi": "Есть ли льготные цены для пожилых?",
     "dap": "В VinWonders, Vinpearl Safari и Grand World есть цены для пожилых гостей (от 60 лет, на входе нужно показать паспорт или удостоверение личности); для входных билетов она равна детской цене. В прайс-листе Sun World пока нет отдельной цены для пожилых на канатную дорогу Хон Тхом и Symphony of the Sea."
    }
   ],
   "field_rtvtq_dm_ck": [
    {
     "tieu_de": "Цены по прайс-листам поставщиков",
     "mo_ta": "Цены берём из прайс-листов Sun World, Vinpearl и поставщика Seawalker с указанием даты, с которой они действуют."
    },
    {
     "tieu_de": "QR-код на e-mail",
     "mo_ta": "Оплатите онлайн, получите QR-код на e-mail и отсканируйте его на входе, печатать билет не нужно."
    },
    {
     "tieu_de": "Поддержка ежедневно 08:00–22:00",
     "mo_ta": "Hotline, Zalo, WhatsApp 088.606.8886 · e-mail cskh@rootytrip.com · 191 Tran Hung Dao, Фукуок."
    }
   ]
  }
 },
 {
  "id": 82072,
  "fields": {
   "field_rtvtq_the_tieu_de": "ホントム島ケーブルカー往復",
   "field_rtvtq_thoi_gian": "半日",
   "field_rtvtq_the_loai": "ケーブルカー＆ウォーターパーク",
   "field_rtvtq_the_goc": "売れ筋",
   "field_rtvtq_the_nhan": "キスブリッジ（Kiss Bridge）入場券付き\nAquatopia・Exotica Park 入場込み\nドリンク1杯付き",
   "field_rtvtq_the_tick": "ケーブルカーは1日3便、片道15〜30分",
   "field_rtvtq_tim": "ホントム島 ケーブルカー チケット Hon Thom cable car Sun World Aquatopia Exotica",
   "field_rtvtq_noi_bat": "**ケーブルカーのキャビンから An Thoi の海を一望**：Anh Duong 駅とホントム島の間を片道約15〜30分で結びます。\n**ウォーターパーク Aquatopia と Exotica Park で遊べます**：ホントム島内の施設で、チケットに含まれています。\n**キスブリッジ（Kiss Bridge）入場券付き**（Sunset Town）、さらに **Sun KraftBeer 1杯** またはその他のドリンク1杯。\n**QRコードをメールで受け取り**：お支払い後に届き、Anh Duong 駅のゲートでスキャンします。印刷は不要です。",
   "field_rtvtq_diem_chu": "Tripadvisor 口コミ610件",
   "field_rtvtq_dia_diem": "Anh Duong 駅（An Thoi・フーコック）",
   "field_rtvtq_tra_loi": "<p>ホントム島ケーブルカー往復チケットは大人850,000ドン、子ども（身長1 m以上1.4 m未満）700,000ドンで、身長1 m未満の子どもは無料です。Anh Duong 駅（An Thoi）からホントム島までのケーブルカー往復、ウォーターパーク Aquatopia と Exotica Park の入場、キスブリッジ（Kiss Bridge）入場券とドリンク1杯が含まれます。</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "⏱️",
     "nhan": "所要時間",
     "gia_tri": "半日"
    },
    {
     "icon": "🎫",
     "nhan": "QRチケット",
     "gia_tri": "メールで受け取り、ゲートでスキャン"
    },
    {
     "icon": "📏",
     "nhan": "子ども料金",
     "gia_tri": "1 m未満無料 · 1 m〜1.4 m未満は子ども料金"
    },
    {
     "icon": "🚡",
     "nhan": "ケーブルカー運行",
     "gia_tri": "1日3便、片道15〜30分"
    }
   ],
   "field_rtvtq_goi": [
    {
     "ten_goi": "ケーブルカー往復チケット",
     "goc": "Vé cáp treo 2 chiều",
     "tieu_de": "ホントム島ケーブルカー往復チケット",
     "nhan": "一番人気",
     "mo_ta": "ケーブルカー往復 + Aquatopia + Exotica Park + キスブリッジ（Kiss Bridge）入場券とドリンク1杯付き。",
     "bao_gom": "<ul>\n<li>ケーブルカー往復（Anh Duong 駅 – ホントム島）</li>\n<li>ウォーターパーク Aquatopia と Exotica Park の入場</li>\n<li>キスブリッジ（Kiss Bridge）入場券と Sun KraftBeer 1杯またはその他のドリンク1杯</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Mango レストランのランチビュッフェ</li>\n<li>Anh Duong 駅までの送迎と島内の移動</li>\n<li>飲食、その他の個人的な費用</li>\n</ul>",
     "cach_dung": "<ul>\n<li>お支払い後、QRコードをメールで受け取ります</li>\n<li>Anh Duong 駅のゲートでスキャンし、09:30〜11:30 または 13:30〜14:00 の便に乗ります</li>\n<li>帰りにホントム島駅でスキャンするため、コードを保管してください</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "ケーブルカー往復チケット＋ランチビュッフェ",
     "goc": "Vé cáp treo 2 chiều và Buffet trưa",
     "tieu_de": "ホントム島ケーブルカー往復 + Mango ランチビュッフェ コンボ",
     "nhan": "個別購入より90,000ドンお得",
     "mo_ta": "ケーブルカー往復 + Aquatopia + Exotica Park + Mango ランチビュッフェ（11:00〜14:30）+ キスブリッジ（Kiss Bridge）入場券付き。",
     "bao_gom": "<ul>\n<li>ケーブルカー往復（Anh Duong 駅 – ホントム島）</li>\n<li>Aquatopia と Exotica Park の入場</li>\n<li>Mango レストランのランチビュッフェ（11:00〜14:30）</li>\n<li>キスブリッジ（Kiss Bridge）入場券と Sun KraftBeer 1杯またはその他のドリンク1杯</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Anh Duong 駅までの送迎と島内の移動</li>\n<li>追加注文のドリンク、その他の個人的な費用</li>\n</ul>",
     "cach_dung": "<ul>\n<li>お支払い後、QRコードをメールで受け取ります</li>\n<li>Anh Duong 駅のゲートでスキャンします。ビュッフェに間に合うよう朝の便（09:30〜11:30）がおすすめです</li>\n<li>Mango レストランでコードを提示し、帰りの便でスキャンするため保管してください</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "掲載料金は Sun World の料金表によります（ケーブルカーは01/01/2026から、Mango ビュッフェ単品は13/11/2026から適用）。運行時間と規定は rootytrip.com の商品ページによります（04/12/2026に確認）。",
   "field_rtvtq_faq": [
    {
     "hoi": "ホントム島ケーブルカーのチケットはいくらですか？",
     "dap": "ホントム島ケーブルカー往復チケットは大人850,000ドン、身長1 m以上1.4 m未満の子ども700,000ドンです（Sun World 料金表、01/01/2026から適用）。Mango ランチビュッフェ付きの往復コンボは大人1,150,000ドン、子ども900,000ドンです。"
    },
    {
     "hoi": "ホントム島ケーブルカーのチケットにウォーターパーク Aquatopia は含まれますか？",
     "dap": "はい。どちらのケーブルカープランにも、ホントム島のウォーターパーク Aquatopia と Exotica Park の入場が含まれます。"
    },
    {
     "hoi": "ホントム島ケーブルカーは1日何便ありますか？",
     "dap": "ホントム島ケーブルカーは Anh Duong 駅（An Thoi）とホントム島の間を1日3便運行しています。朝 09:30〜11:30、昼 13:30〜14:00、午後 15:30〜17:30 の便で、片道約15〜30分です。"
    },
    {
     "hoi": "ホントム島ケーブルカーのチケットはキャンセル・返金・日付変更できますか？",
     "dap": "できません。お支払い後はチケットの種類や利用日を変更できず、キャンセル料は100%です。天候や故障などの不可抗力で Sun World が運休した場合は、別の日を選ぶか返金を申し込めます。"
    },
    {
     "hoi": "ホントム島ケーブルカーはどの便に乗るのがおすすめですか？",
     "dap": "朝の便（09:30〜11:30）で行けば Aquatopia、Exotica Park、昼食の時間を十分に取れ、午後の便（15:30〜17:30）で戻れます。付属のキスブリッジ（Kiss Bridge）入場券は17:30前または20:15以降に使えるため、当日に橋へ行きたい場合は午後の早めの便で戻ってください。"
    },
    {
     "hoi": "ホントム島ケーブルカーの乗り場はどこですか？",
     "dap": "ホントム島ケーブルカーの出発駅は、フーコック島南部 An Thoi の Sunset Town エリアにある Anh Duong 駅です。チケットに駅までの送迎は含まれません。"
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>ケーブルカー：</strong>1日3便（朝 09:30〜11:30、昼 13:30〜14:00、午後 15:30〜17:30）、片道約15〜30分。</li>\n<li><strong>島内：</strong>Aquatopia 10:00〜16:45、Exotica Park 09:30〜16:45、ビーチ 09:30〜16:00、Mango ビュッフェ 11:00〜14:30。</li>\n<li><strong>キスブリッジ（Kiss Bridge）入場券</strong>（Sunset Town）：07:00から17:30前まで、または20:15以降に入場できます。</li>\n<li><strong>キャビンへの持ち込み禁止：</strong>長さ80 cm超または重さ30 kg超の荷物、動物、禁制品、武器、においの強い食品・冷凍食品、化学薬品、可燃物・爆発物。</li>\n<li><strong>Mango ビュッフェ</strong>はホントム島で11:00〜14:30に提供されます。</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>子ども：</strong>身長1 m未満は無料、1 m以上1.4 m未満は子ども料金、1.4 m以上は大人料金。</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>返金・キャンセル・日付変更：</strong>予約時に全額お支払い。お支払い後はチケットの種類と日付を変更できず、キャンセル料は100%。決済エラーの場合は100%返金。天候や故障などの不可抗力で Sun World が運休した場合は、別の日を選ぶか返金を申し込めます。</li>\n</ul>"
  }
 },
 {
  "id": 82076,
  "fields": {
   "field_rtvtq_the_tieu_de": "VinWonders フーコック",
   "field_rtvtq_thoi_gian": "1日",
   "field_rtvtq_the_loai": "テーマパーク",
   "field_rtvtq_the_goc": "ファミリー向け",
   "field_rtvtq_the_nhan": "Teddy Bear Museum 入場券付き\nVinWonders + Safari 1日コンボあり",
   "field_rtvtq_the_tick": "営業 09:00〜21:00、入場受付は19:00まで",
   "field_rtvtq_tim": "ヴィンワンダーズ フーコック テーマパーク チケット VinWonders Phu Quoc",
   "field_rtvtq_noi_bat": "**100以上のアトラクション**：やさしい乗り物から絶叫系まで、6つのエリアに分かれています。\n**Hai Vuong Palace（海王宮）**：亀の形をした水族館で、11:00と14:00に人魚ショーがあります。\n**ウォーターパーク**：チューブスライダーが多数あり、チケットに含まれています。\n**実景ショー「Once」**：毎晩19:00〜19:20。\n**Teddy Bear Museum 入場券付き**：VinWonders 単品チケット購入で Grand World の Teddy Bear Museum に入場できます。",
   "field_rtvtq_diem_chu": "Tripadvisor 口コミ610件",
   "field_rtvtq_dia_diem": "Bai Dai, Ganh Dau（フーコック島北部）",
   "field_rtvtq_tra_loi": "<p>VinWonders フーコックのチケットは大人1,050,000ドン、身長1 m以上1.4 m未満の子どもと60歳以上のシニアは800,000ドンで、身長1 m未満の子どもは無料です。各エリアのアトラクション、ウォーターパーク、ショー「Once」の入場が含まれ、Grand World の Teddy Bear Museum 入場券が付きます。VinWonders の営業時間は09:00〜21:00、入場受付は19:00までです。</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "⏱️",
     "nhan": "営業時間",
     "gia_tri": "09:00〜21:00、入場受付は19:00まで"
    },
    {
     "icon": "🎫",
     "nhan": "QRチケット",
     "gia_tri": "メールで受け取り、ゲートでスキャン"
    },
    {
     "icon": "📏",
     "nhan": "子ども・シニア",
     "gia_tri": "1 m未満無料 · 60歳以上はシニア料金"
    },
    {
     "icon": "🎭",
     "nhan": "ショー「Once」",
     "gia_tri": "毎晩19:00〜19:20"
    }
   ],
   "field_rtvtq_nhan_ct": "シニア（60歳以上）",
   "field_rtvtq_goi": [
    {
     "ten_goi": "VinWonders フーコック チケット",
     "goc": "Vé VinWonders Phú Quốc",
     "tieu_de": "VinWonders フーコック 1日チケット",
     "nhan": "Teddy Bear Museum 入場券付き",
     "mo_ta": "VinWonders の入場：各エリアのアトラクション、ウォーターパーク、水族館、ショー「Once」。",
     "bao_gom": "<ul>\n<li>選んだ日の VinWonders フーコック入場</li>\n<li>各エリアのアトラクションとウォーターパーク</li>\n<li>実景ショー「Once」の観覧（19:00〜19:20）</li>\n<li>Grand World の Teddy Bear Museum 入場券1枚</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>VinWonders までの移動</li>\n<li>飲食</li>\n<li>園内電動カート（1人80,000〜100,000ドン）、ベビーカー・パラソルのレンタル、その他の個人的な費用</li>\n</ul>",
     "cach_dung": "<ul>\n<li>お支払い後、QRコードをメールで受け取ります</li>\n<li>選んだ日の19:00までに VinWonders のゲートでスキャンします</li>\n<li>シニアの方は身分証明書またはパスポートをお持ちください</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Safari + VinWonders 1日コンボ",
     "goc": "Combo VinWonders + Safari 1 ngày",
     "tieu_de": "VinWonders + Vinpearl Safari 1日コンボ",
     "nhan": "1日で2つのパーク",
     "mo_ta": "午前は Vinpearl Safari、午後は VinWonders。同じ日に利用します。",
     "bao_gom": "<ul>\n<li>Vinpearl Safari の入場</li>\n<li>同日の VinWonders 入場（ウォーターパークとショー「Once」を含む）</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>2つのパークまでの移動</li>\n<li>飲食</li>\n<li>園内電動カート、動物へのエサやり、動物との記念撮影</li>\n</ul>",
     "cach_dung": "<ul>\n<li>お支払い後、QRコードをメールで受け取ります</li>\n<li>選んだ日に2つのパークを利用します</li>\n<li>午前に Safari（営業 09:00〜16:00）、午後に VinWonders へ行くのがおすすめです</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "料金は VinWonders – Safari 料金表（01/10/2026から適用）によります。",
   "field_rtvtq_faq": [
    {
     "hoi": "VinWonders フーコックのチケットはいくらですか？",
     "dap": "VinWonders フーコックのチケットは大人1,050,000ドン、身長1 m以上1.4 m未満の子どもと60歳以上のシニアは800,000ドンです（01/10/2026から適用）。身長1 m未満の子どもは無料です。VinWonders + Safari 1日コンボは大人1,500,000ドン、子どもとシニアは1,100,000ドンです。"
    },
    {
     "hoi": "VinWonders フーコックの営業時間は？",
     "dap": "VinWonders フーコックは毎日09:00〜21:00に営業し、19:00以降は入場を受け付けません。ショー「Once」は19:00〜19:20に上演されるため、観たい場合は19:00前に入場してください。"
    },
    {
     "hoi": "VinWonders のチケットにウォーターパークは含まれますか？",
     "dap": "はい。VinWonders のチケットには各エリアのアトラクション、ウォーターパーク、ショー「Once」が含まれます。飲食、園内電動カート、レンタル品は別料金です。"
    },
    {
     "hoi": "VinWonders と Safari を1日で回れますか？",
     "dap": "回れます。午前に Vinpearl Safari（営業 09:00〜16:00）、午後に VinWonders へ行けば間に合います。1日コンボは選んだ日に2つのパークを利用できます。"
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>VinWonders 営業時間：</strong>09:00〜21:00、19:00以降は入場不可。</li>\n<li><strong>ショー「Once」：</strong>19:00〜19:20、神秘の城（Lau dai Huyen Bi）にて。人魚ショーは Hai Vuong Palace（海王宮）で11:00と14:00。</li>\n<li><strong>Safari 営業時間：</strong>09:00〜16:00。</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>子ども：</strong>身長1 m未満は無料、1 m以上1.4 m未満は子ども料金、1.4 m以上は大人料金。</li>\n<li><strong>シニア：</strong>60歳以上。ゲートで身分証明書またはパスポートを提示してください。</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>返金・キャンセル・日付変更：</strong>購入後の返金・キャンセル・変更はできません。運営会社が不可抗力で休業した場合は、別の日を選ぶか返金を申し込めます。</li>\n</ul>"
  }
 },
 {
  "id": 82073,
  "fields": {
   "field_rtvtq_the_tieu_de": "Vinpearl Safari フーコック",
   "field_rtvtq_thoi_gian": "半日",
   "field_rtvtq_the_loai": "半野生のサファリパーク",
   "field_rtvtq_the_goc": "ファミリーに人気",
   "field_rtvtq_the_nhan": "Teddy Bear Museum 入場券付き",
   "field_rtvtq_the_tick": "150種以上の動物、専用バスで動物エリアへ",
   "field_rtvtq_tim": "フーコック サファリ 動物園 チケット Vinpearl Safari Phu Quoc",
   "field_rtvtq_noi_bat": "**人は車内、動物は放し飼い**：専用車で半野生エリアを巡ります。\n**動物ショーとズールーダンス**：09:20、11:20、15:30。\n**キリンやゾウにエサやり**ができます（1回30,000ドン）。\n**Kid Zoo**：子どもが飼育員体験をできます。\n**Teddy Bear Museum 入場券付き**：Safari 単品チケット購入で Grand World の Teddy Bear Museum に入場できます。",
   "field_rtvtq_diem_chu": "Tripadvisor 口コミ610件",
   "field_rtvtq_dia_diem": "Ganh Dau（フーコック島北部）",
   "field_rtvtq_tra_loi": "<p>Vinpearl Safari フーコックのチケットは大人950,000ドン、身長1 m以上1.4 m未満の子どもとシニアは710,000ドンで、身長1 m未満の子どもは無料です。園内の見どころへの入場が含まれ、Grand World の Teddy Bear Museum 入場券が付きます。Vinpearl Safari の営業時間は09:00〜16:00で、涼しい午前中の訪問がおすすめです。</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "⏱️",
     "nhan": "営業時間",
     "gia_tri": "09:00〜16:00"
    },
    {
     "icon": "🎫",
     "nhan": "QRチケット",
     "gia_tri": "メールで受け取り、ゲートでスキャン"
    },
    {
     "icon": "📏",
     "nhan": "子ども・シニア",
     "gia_tri": "1 m未満無料 · 60歳以上はシニア料金"
    },
    {
     "icon": "🦒",
     "nhan": "動物ショー",
     "gia_tri": "09:20 · 11:20 · 15:30"
    }
   ],
   "field_rtvtq_nhan_ct": "シニア（60歳以上）",
   "field_rtvtq_goi": [
    {
     "ten_goi": "Safari チケット",
     "goc": "Vé Safari",
     "tieu_de": "Vinpearl Safari フーコック チケット",
     "nhan": "Teddy Bear Museum 入場券付き",
     "mo_ta": "半野生エリアを含む Vinpearl Safari の見どころへの入場。",
     "bao_gom": "<ul>\n<li>Vinpearl Safari の見どころへの入場</li>\n<li>Grand World の Teddy Bear Museum 入場券1枚</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Safari までの移動</li>\n<li>ゾウやキリンへのエサやり（1回30,000ドン）</li>\n<li>動物との記念撮影（1回50,000ドン）、電動カート（1人100,000ドン）</li>\n<li>飲食、その他の個人的な費用</li>\n</ul>",
     "cach_dung": "<ul>\n<li>お支払い後、QRコードをメールで受け取ります</li>\n<li>09:00〜16:00の間に Safari のゲートでスキャンします</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Safari + VinWonders 1日コンボ",
     "goc": "Combo Safari + VinWonders 1 ngày",
     "tieu_de": "Vinpearl Safari + VinWonders 1日コンボ",
     "nhan": "1日で2つのパーク",
     "mo_ta": "午前は Safari、午後は VinWonders。同じ日に利用します。",
     "bao_gom": "<ul>\n<li>Vinpearl Safari の入場</li>\n<li>同日の VinWonders 入場（ウォーターパークとショー「Once」を含む）</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>2つのパークまでの移動</li>\n<li>飲食、園内電動カート、動物へのエサやり</li>\n</ul>",
     "cach_dung": "<ul>\n<li>お支払い後、QRコードをメールで受け取ります</li>\n<li>選んだ日に2つのパークを利用します</li>\n<li>Safari は16:00までに入場、VinWonders の入場受付は19:00まで</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Safari フーコック + Zoo Tram + Safari優先入場",
     "goc": "Vé Safari Phú Quốc + Xe Zoo Trạm + Lối vào cổng ưu tiên tại Safari",
     "tieu_de": "Safari チケット + Zoo Tram + 優先入場",
     "nhan": "歩く距離が少なめ",
     "mo_ta": "Safari チケットに園内の Zoo Tram と優先入場レーンが付き、Teddy Bear Museum 入場券付き。",
     "bao_gom": "<ul>\n<li>Vinpearl Safari の見どころへの入場</li>\n<li>園内の Zoo Tram</li>\n<li>Safari の優先入場レーン</li>\n<li>Grand World の Teddy Bear Museum 入場券1枚</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Safari までの移動</li>\n<li>動物へのエサやり、動物との記念撮影</li>\n<li>飲食、その他の個人的な費用</li>\n</ul>",
     "cach_dung": "<ul>\n<li>お支払い後、QRコードをメールで受け取ります</li>\n<li>Safari ゲートの優先入場レーンでスキャンします</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Night Safari フーコック チケット",
     "goc": "Vé Night Safari Phú Quốc",
     "tieu_de": "Night Safari フーコック チケット",
     "nhan": "夜",
     "mo_ta": "夜の Vinpearl Safari を見学します。",
     "bao_gom": "<ul>\n<li>選んだ日の Night Safari フーコック見学チケット</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Safari までの移動</li>\n<li>飲食、その他の個人的な費用</li>\n</ul>",
     "cach_dung": "<ul>\n<li>お支払い後、QRコードをメールで受け取ります</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "料金は VinWonders – Safari 料金表（01/10/2026から適用）によります。",
   "field_rtvtq_faq": [
    {
     "hoi": "Vinpearl Safari フーコックのチケットはいくらですか？",
     "dap": "Vinpearl Safari のチケットは大人950,000ドン、身長1 m以上1.4 m未満の子どもとシニアは710,000ドンです（01/10/2026から適用）。身長1 m未満の子どもは無料です。Zoo Tram と優先入場付きのチケットは大人1,200,000ドンです。"
    },
    {
     "hoi": "Vinpearl Safari の営業時間は？",
     "dap": "Vinpearl Safari は毎日09:00〜16:00に営業しています。動物ショーとズールーダンスは09:20、11:20、15:30に行われます。"
    },
    {
     "hoi": "Vinpearl Safari は午前と午後どちらに行くのがいいですか？",
     "dap": "涼しい午前中がおすすめです。昼近くになると日差しが強くなり、多くの動物が休むため見つけにくくなります。"
    },
    {
     "hoi": "Vinpearl Safari に食べ物を持ち込めますか？",
     "dap": "Vinpearl Safari は食べ物の持ち込みができません。小さな赤ちゃん連れの家族は、赤ちゃん用の食べ物を少量持ち込めます。"
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>Safari 営業時間：</strong>09:00〜16:00。</li>\n<li><strong>動物ショーとズールーダンス：</strong>09:20、11:20、15:30、メインゲートエリアにて。</li>\n<li><strong>VinWonders 営業時間：</strong>09:00〜21:00、19:00以降は入場不可。</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>子ども：</strong>身長1 m未満は無料、1 m以上1.4 m未満は子ども料金、1.4 m以上は大人料金。</li>\n<li><strong>シニア：</strong>60歳以上。ゲートで身分証明書またはパスポートを提示してください。</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>返金・キャンセル・日付変更：</strong>購入後の返金・キャンセル・変更はできません。運営会社が不可抗力で休業した場合は、別の日を選ぶか返金を申し込めます。</li>\n</ul>"
  }
 },
 {
  "id": 82068,
  "fields": {
   "field_rtvtq_the_tieu_de": "Symphony of the Sea ショー",
   "field_rtvtq_thoi_gian": "夜",
   "field_rtvtq_the_loai": "海上の花火ショー",
   "field_rtvtq_the_goc": "ナイトショー",
   "field_rtvtq_the_nhan": "キスブリッジ（Kiss Bridge）入場券付き\nドリンクとポップコーン付き",
   "field_rtvtq_the_tick": "メインショー 19:30〜20:05（Sunset Town）",
   "field_rtvtq_tim": "シンフォニー・オブ・ザ・シー 花火ショー チケット Symphony of the Sea Sunset Town",
   "field_rtvtq_noi_bat": "**3,000 m²のステージ**：Sunset Town の海上に長さ200 mで設けられています。\n**ジェットスキー14台とフライボード8台**が花火、音楽、光とともにパフォーマンス。\n**メインショー 19:30〜20:05**、高空花火は21:30〜21:35。\n**観覧席チケットにはキスブリッジ（Kiss Bridge）入場券**、ドリンクとポップコーンが付きます。",
   "field_rtvtq_diem_chu": "Tripadvisor 口コミ610件",
   "field_rtvtq_dia_diem": "Sunset Town（An Thoi・フーコック島南部）",
   "field_rtvtq_tra_loi": "<p>Symphony of the Sea の観覧席チケットは700,000ドンで、大人と子どもは同料金、身長1 m未満の子どもは無料です。メインショーは Sunset Town（An Thoi）の海上で19:30〜20:05に上演されます。観覧席チケットにはキスブリッジ（Kiss Bridge）入場券、ドリンクとポップコーンが付きます。ディナービュッフェ付きのプランもあります。</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "🎆",
     "nhan": "メインショー",
     "gia_tri": "毎晩19:30〜20:05"
    },
    {
     "icon": "🏟️",
     "nhan": "観覧席の開場",
     "gia_tri": "18:00から、30分前の到着がおすすめ"
    },
    {
     "icon": "📏",
     "nhan": "子ども",
     "gia_tri": "身長1 m未満は無料"
    },
    {
     "icon": "🎁",
     "nhan": "観覧席チケットの特典",
     "gia_tri": "キスブリッジ入場券 + ドリンク + ポップコーン"
    }
   ],
   "field_rtvtq_goi": [
    {
     "ten_goi": "Symphony of the Sea 通常チケット",
     "goc": "Symphony of the Sea",
     "tieu_de": "Symphony of the Sea チケット（観覧席）",
     "nhan": "キスブリッジ入場券付き",
     "mo_ta": "観覧席、キスブリッジ（Kiss Bridge）入場券、ドリンクとポップコーン付き。",
     "bao_gom": "<ul>\n<li>観覧席での Symphony of the Sea 観覧チケット</li>\n<li>キスブリッジ（Kiss Bridge）入場券</li>\n<li>ドリンクとポップコーン</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>送迎</li>\n<li>プラン外の飲食、個人的な費用</li>\n</ul>",
     "cach_dung": "<ul>\n<li>お支払い後、QRコードをメールで受け取ります</li>\n<li>観覧席は18:00から入場でき、30分前の到着がおすすめです</li>\n<li>キスブリッジ入場券は07:00から17:30前まで、または20:15以降に使えます</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "ビーチ・チルショー",
     "goc": "Chill Show Bãi Biển",
     "tieu_de": "チルショー：Sunset Bay（Vinh Hoang Hon）のビーチで観覧",
     "nhan": "フード付き",
     "mo_ta": "ビーチで飲食（F&B）付きで Symphony of the Sea を観覧します。",
     "bao_gom": "<ul>\n<li>Sunset Bay（Vinh Hoang Hon）のビーチでの Symphony of the Sea 観覧席</li>\n<li>プランに応じた飲食（F&amp;B）</li>\n<li>キスブリッジ（Kiss Bridge）入場券</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>送迎</li>\n<li>プラン外の飲食、個人的な費用</li>\n</ul>",
     "cach_dung": "<ul>\n<li>お支払い後、QRコードをメールで受け取ります</li>\n<li>ビーチエリアは18:00から開場します</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "ディナーショー（日曜～木曜）",
     "goc": "Dinner Show – CN đến T5",
     "tieu_de": "ディナーショー（日曜〜木曜）",
     "nhan": "ディナービュッフェ",
     "mo_ta": "Symphony of the Sea + ディナービュッフェ + Sun Bavaria でのドリンク飲み放題。",
     "bao_gom": "<ul>\n<li>Sun Bavaria レストランから Symphony of the Sea を観覧</li>\n<li>ディナービュッフェとドリンク飲み放題</li>\n<li>キスブリッジ（Kiss Bridge）入場券</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>海辺の VIP テーブル追加料金：4人席800,000ドン、8人席1,600,000ドン、16人席3,200,000ドン</li>\n<li>送迎</li>\n<li>プラン外の飲食、個人的な費用</li>\n</ul>",
     "cach_dung": "<ul>\n<li>お支払い後、QRコードをメールで受け取ります</li>\n<li>日曜〜木曜のみ利用可能</li>\n<li>ビュッフェは18:00〜21:00</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "ディナーショー（金曜・土曜）",
     "goc": "Dinner Show – T6 & T7",
     "tieu_de": "ディナーショー（金曜・土曜）",
     "nhan": "週末のディナービュッフェ",
     "mo_ta": "Symphony of the Sea + ディナービュッフェ + Sun Bavaria でのドリンク飲み放題。",
     "bao_gom": "<ul>\n<li>Sun Bavaria レストランから Symphony of the Sea を観覧</li>\n<li>ディナービュッフェとドリンク飲み放題</li>\n<li>キスブリッジ（Kiss Bridge）入場券</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>海辺の VIP テーブル追加料金：4人席800,000ドン、8人席1,600,000ドン、16人席3,200,000ドン</li>\n<li>送迎</li>\n<li>プラン外の飲食、個人的な費用</li>\n</ul>",
     "cach_dung": "<ul>\n<li>お支払い後、QRコードをメールで受け取ります</li>\n<li>金曜・土曜のみ利用可能</li>\n<li>ビュッフェは18:00〜21:00</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "料金は Sun World – Sunset Town と Bavaria レストランの料金表（08/11/2026から適用）によります。",
   "field_rtvtq_faq": [
    {
     "hoi": "Symphony of the Sea のチケットはいくらですか？",
     "dap": "Symphony of the Sea の観覧席チケットは700,000ドンで、大人と子どもは同料金、身長1 m未満の子どもは無料です（Sun World 料金表、08/11/2026から）。ビーチのチルショーは800,000ドン、ディナーショーは1,200,000ドン（日曜〜木曜）と1,300,000ドン（金曜・土曜）です。"
    },
    {
     "hoi": "Symphony of the Sea は何時に上演されますか？",
     "dap": "Symphony of the Sea のメインショーは Sunset Town の海上で19:30〜20:05、高空花火は21:30〜21:35です。観覧席は18:00に開場します。"
    },
    {
     "hoi": "Symphony of the Sea のチケットにキスブリッジ（Kiss Bridge）入場券は付きますか？",
     "dap": "はい。観覧席チケットにはキスブリッジ入場券、ドリンクとポップコーンが付きます。キスブリッジ入場券は07:00から17:30前まで、または20:15以降に使えるため、ショーの後に橋へ行けます。"
    },
    {
     "hoi": "Symphony of the Sea のチケットをキャンセルすると返金されますか？",
     "dap": "24時間前までのキャンセルは80%返金されます。上演24時間前を切ってからのキャンセル、遅刻、不参加は返金されません。天候でショーが延期された場合は、日付変更または100%返金となります。"
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>メインショー：</strong>19:30〜20:05、高空花火 21:30〜21:35。</li>\n<li><strong>観覧席とビーチ</strong>は18:00に開場。Sun Bavaria レストランは17:00〜23:00、ビュッフェは18:00〜21:00。</li>\n<li><strong>Kiss of the Sea：</strong>21:00〜21:30、火曜休演。</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>子ども：</strong>身長1 m未満は無料、1 m以上は大人と同料金。</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>キャンセル：</strong>24時間前までのキャンセルは80%返金。上演24時間前を切ってからのキャンセル、遅刻、不参加は返金なし。</li>\n<li><strong>悪天候：</strong>ショーが延期になる場合があります。観覧日の変更、または振替できない場合は100%返金。</li>\n</ul>"
  }
 },
 {
  "id": 82071,
  "fields": {
   "field_rtvtq_the_tieu_de": "グランドワールド・フーコック",
   "field_rtvtq_thoi_gian": "半日",
   "field_rtvtq_the_loai": "ナイトタウン＆実景ショー",
   "field_rtvtq_the_goc": "ナイトショー",
   "field_rtvtq_the_nhan": "Venice River ボート\nTeddy Bear Museum",
   "field_rtvtq_the_tick": "夜のビッグショー 20:15〜21:00",
   "field_rtvtq_tim": "グランドワールド フーコック チケット Grand World Phu Quoc The Quintessence of Vietnam Teddy Bear Museum Venice",
   "field_rtvtq_noi_bat": "**ショー「The Quintessence of Vietnam」**：夜のビッグショー 20:15〜21:00。\n**Venice River でゴンドラ**：09:00〜12:30 と 14:00〜22:00。\n**Teddy Bear Museum**：営業 08:00〜22:00。\n**敷地は06:00〜23:59に開放**、15:30からストリートショーが多数あります。",
   "field_rtvtq_diem_chu": "Tripadvisor 口コミ610件",
   "field_rtvtq_dia_diem": "Bai Dai, Ganh Dau（フーコック島北部）",
   "field_rtvtq_tra_loi": "<p>グランドワールド・フーコックのショー「The Quintessence of Vietnam」のチケットは大人300,000ドン、身長1 m以上1.4 m未満の子どもとシニアは230,000ドンです。Teddy Bear Museum またはゴンドラのチケットは200,000ドン、2〜3種類のコンボは300,000〜500,000ドンです。Grand World の敷地は06:00〜23:59に開放され、ビッグショー「The Quintessence of Vietnam」は20:15〜21:00に上演されます。</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "🕕",
     "nhan": "敷地",
     "gia_tri": "毎日06:00〜23:59"
    },
    {
     "icon": "🎭",
     "nhan": "The Quintessence of Vietnam",
     "gia_tri": "ビッグショー 20:15〜21:00"
    },
    {
     "icon": "🛶",
     "nhan": "ゴンドラ",
     "gia_tri": "09:00〜12:30 · 14:00〜22:00"
    },
    {
     "icon": "🧸",
     "nhan": "Teddy Bear Museum",
     "gia_tri": "08:00〜22:00"
    }
   ],
   "field_rtvtq_goi": [
    {
     "ten_goi": "The Quintessence of Vietnam ショーチケット",
     "goc": "Vé show Tinh Hoa Việt Nam",
     "tieu_de": "ショー「The Quintessence of Vietnam」チケット",
     "nhan": "ナイトショー",
     "mo_ta": "Grand World で20:15〜21:00に上演される実景ビッグショー。",
     "bao_gom": "<ul>\n<li>ショー「The Quintessence of Vietnam」（ビッグショー 20:15〜21:00）</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Grand World までの移動</li>\n<li>園内電動カート（1人100,000ドン）</li>\n<li>飲食、その他の個人的な費用</li>\n</ul>",
     "cach_dung": "<ul>\n<li>お支払い後、QRコードをメールで受け取ります</li>\n<li>開演20:15までに会場へお越しください</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Teddy Bear Museum 入場券",
     "goc": "Vé bảo tàng Gấu Teddy",
     "tieu_de": "Teddy Bear Museum 入場券",
     "nhan": "",
     "mo_ta": "Teddy Bear Museum の見学（営業 08:00〜22:00）。",
     "bao_gom": "<ul>\n<li>Teddy Bear Museum</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Grand World までの移動</li>\n<li>園内電動カート（1人100,000ドン）</li>\n<li>飲食、その他の個人的な費用</li>\n</ul>",
     "cach_dung": "<ul>\n<li>お支払い後、QRコードをメールで受け取ります</li>\n<li>08:00〜22:00の間に入館します</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Venice River ボート体験",
     "goc": "Vé đi thuyền Gondola",
     "tieu_de": "Venice River ゴンドラ乗船チケット",
     "nhan": "",
     "mo_ta": "Venice River でゴンドラに乗ります。",
     "bao_gom": "<ul>\n<li>Venice River のゴンドラ乗船</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Grand World までの移動</li>\n<li>園内電動カート（1人100,000ドン）</li>\n<li>飲食、その他の個人的な費用</li>\n</ul>",
     "cach_dung": "<ul>\n<li>お支払い後、QRコードをメールで受け取ります</li>\n<li>09:00〜12:30 または 14:00〜22:00 の時間帯に乗船します</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "The Quintessence of Vietnam + Teddy Bear Museum コンボ",
     "goc": "Tinh Hoa Việt Nam + Bảo Tàng Gấu",
     "tieu_de": "The Quintessence of Vietnam + Teddy Bear Museum コンボ",
     "nhan": "2種類のコンボ",
     "mo_ta": "ビッグショー「The Quintessence of Vietnam」の観覧と Teddy Bear Museum の見学。",
     "bao_gom": "<ul>\n<li>ショー「The Quintessence of Vietnam」（ビッグショー 20:15〜21:00）</li>\n<li>Teddy Bear Museum</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Grand World までの移動</li>\n<li>園内電動カート（1人100,000ドン）</li>\n<li>飲食、その他の個人的な費用</li>\n</ul>",
     "cach_dung": "<ul>\n<li>お支払い後、QRコードをメールで受け取ります</li>\n<li>選んだ日に2つとも利用します</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Venice River ボート + Teddy Bear Museum コンボ",
     "goc": "Chèo thuyền Venice + Bảo Tàng Gấu",
     "tieu_de": "Venice River ボート + Teddy Bear Museum コンボ",
     "nhan": "2種類のコンボ",
     "mo_ta": "Venice River でのゴンドラ乗船と Teddy Bear Museum の見学。",
     "bao_gom": "<ul>\n<li>Venice River のゴンドラ乗船</li>\n<li>Teddy Bear Museum</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Grand World までの移動</li>\n<li>園内電動カート（1人100,000ドン）</li>\n<li>飲食、その他の個人的な費用</li>\n</ul>",
     "cach_dung": "<ul>\n<li>お支払い後、QRコードをメールで受け取ります</li>\n<li>選んだ日に2つとも利用します</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Venice River ボート + The Quintessence of Vietnam コンボ",
     "goc": "Chèo thuyền Venice + Tinh Hoa Việt Nam",
     "tieu_de": "Venice River ボート + The Quintessence of Vietnam コンボ",
     "nhan": "2種類のコンボ",
     "mo_ta": "午後にゴンドラに乗り、その後ビッグショー「The Quintessence of Vietnam」を観覧します。",
     "bao_gom": "<ul>\n<li>Venice River のゴンドラ乗船</li>\n<li>ショー「The Quintessence of Vietnam」（ビッグショー 20:15〜21:00）</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Grand World までの移動</li>\n<li>園内電動カート（1人100,000ドン）</li>\n<li>飲食、その他の個人的な費用</li>\n</ul>",
     "cach_dung": "<ul>\n<li>お支払い後、QRコードをメールで受け取ります</li>\n<li>ゴンドラは14:00〜22:00、ショーは20:15から</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Venice River + The Quintessence of Vietnam + Teddy Bear Museum コンボ",
     "goc": "Chèo thuyền Venice + Tinh Hoa Việt Nam + Bảo Tàng Gấu",
     "tieu_de": "3種類のコンボ：Venice River ボート + The Quintessence of Vietnam + Teddy Bear Museum",
     "nhan": "Grand World を満喫",
     "mo_ta": "ゴンドラ乗船、Teddy Bear Museum の見学、ビッグショー「The Quintessence of Vietnam」の観覧。",
     "bao_gom": "<ul>\n<li>Venice River のゴンドラ乗船</li>\n<li>Teddy Bear Museum</li>\n<li>ショー「The Quintessence of Vietnam」（ビッグショー 20:15〜21:00）</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Grand World までの移動</li>\n<li>園内電動カート（1人100,000ドン）</li>\n<li>飲食、その他の個人的な費用</li>\n</ul>",
     "cach_dung": "<ul>\n<li>お支払い後、QRコードをメールで受け取ります</li>\n<li>選んだ日に3つとも利用します</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Grand World デイリーツアー – Phu Quoc Tron Vi",
     "goc": "Daily Tour Grand World – Phú Quốc Trọn Vị",
     "tieu_de": "Grand World デイリーツアー – Phu Quoc Tron Vi",
     "nhan": "日帰りツアー",
     "mo_ta": "Grand World 日帰りツアー「Phu Quoc Tron Vi」。",
     "bao_gom": "",
     "khong_bao_gom": "<ul>\n<li>Grand World までの移動</li>\n<li>園内電動カート（1人100,000ドン）</li>\n<li>飲食、その他の個人的な費用</li>\n</ul>",
     "cach_dung": "<ul>\n<li>お支払い後、QRコードをメールで受け取ります</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Grand World デイリーツアー – Phu Quoc Het Y",
     "goc": "Daily Tour Grand World – Phú Quốc Hết Ý",
     "tieu_de": "Grand World デイリーツアー – Phu Quoc Het Y",
     "nhan": "日帰りツアー",
     "mo_ta": "Grand World 日帰りツアー「Phu Quoc Het Y」。",
     "bao_gom": "",
     "khong_bao_gom": "<ul>\n<li>Grand World までの移動</li>\n<li>園内電動カート（1人100,000ドン）</li>\n<li>飲食、その他の個人的な費用</li>\n</ul>",
     "cach_dung": "<ul>\n<li>お支払い後、QRコードをメールで受け取ります</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "料金はグランドワールド・フーコック料金表（01/10/2026から適用）によります。",
   "field_rtvtq_faq": [
    {
     "hoi": "グランドワールド・フーコックのチケットはいくらですか？",
     "dap": "Grand World ではサービスごとにチケットを販売しています。ショー「The Quintessence of Vietnam」300,000ドン、Teddy Bear Museum とゴンドラは各200,000ドンです（大人料金、01/10/2026から）。3種類のコンボは大人500,000ドンです。"
    },
    {
     "hoi": "ショー「The Quintessence of Vietnam」は何時に上演されますか？",
     "dap": "ビッグショー「The Quintessence of Vietnam」は夜20:15〜21:00に上演され、午前は08:00〜12:00にミニショーがあります。スケジュールは天候により変わる場合があります。"
    },
    {
     "hoi": "Grand World のゴンドラは何時に乗れますか？",
     "dap": "Venice River のゴンドラは09:00〜12:30 と 14:00〜22:00 に運航しています。午後に乗ってから、20:15の「The Quintessence of Vietnam」を観るのがおすすめです。"
    },
    {
     "hoi": "Grand World のチケットはキャンセル・返金できますか？",
     "dap": "購入後のチケットは返金・キャンセル・変更できません。不可抗力の場合は、日付変更または返金を申し込めます。"
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>Grand World の敷地：</strong>毎日06:00〜23:59。</li>\n<li><strong>ショー「The Quintessence of Vietnam」：</strong>ビッグショー 20:15〜21:00、午前のミニショー 08:00〜12:00。</li>\n<li><strong>Venice River のゴンドラ：</strong>09:00〜12:30 と 14:00〜22:00。</li>\n<li><strong>Teddy Bear Museum：</strong>08:00〜22:00。</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>子ども：</strong>身長1 m未満は無料、1 m以上1.4 m未満は子ども料金。14歳未満は大人の同伴が必要です。</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>返金・キャンセル・日付変更：</strong>購入後のチケットは返金・キャンセル・変更不可。不可抗力の場合は日付変更または返金を申し込めます。</li>\n</ul>"
  }
 },
 {
  "id": 81657,
  "fields": {
   "field_rtvtq_dm_h1": "フーコック島観光チケット",
   "field_rtvtq_dm_mo_dau": "Rooty Trip ではフーコック島の主要観光チケット6種類を販売しています。南部のホントム島ケーブルカー（850,000ドンから）、Symphony of the Sea（700,000ドンから）、Seawalker（1,250,000ドンから）、北部の VinWonders（1,050,000ドンから）、Vinpearl Safari（950,000ドンから）、Grand World（300,000ドンから）です。料金は Sun World と Vinpearl の料金表による大人料金で、12/2026に更新しました。チケットページで日付・プラン・人数を選び、オンラインで支払うと、ゲートでスキャンする QRコードがメールで届きます。",
   "field_rtvtq_dm_seo": "<h2>2026年12月のフーコック島観光チケットの料金はいくら？</h2>\n<p>2026年12月のフーコック島の大人チケットは300,000ドン（Grand World のショー「The Quintessence of Vietnam」）から1,250,000ドン（Seawalker 体験プラン）までです。身長1 m以上1.4 m未満の子どもは子ども料金で、Sun World と Vinpearl の施設では身長1 m未満の子どもは無料です。</p>\n<div class=\"rt-table-scroll\">\n<table>\n<thead><tr><th scope=\"col\">チケット</th><th scope=\"col\">エリア</th><th scope=\"col\">大人</th><th scope=\"col\">子ども 1 m〜1.4 m未満</th></tr></thead>\n<tbody>\n<tr><td>ホントム島ケーブルカー往復</td><td>南部</td><td>850,000ドン</td><td>700,000ドン</td></tr>\n<tr><td>Symphony of the Sea（観覧席）</td><td>南部</td><td>700,000ドン</td><td>700,000ドン</td></tr>\n<tr><td>Seawalker 体験プラン</td><td>南部</td><td>1,250,000ドン</td><td>1,250,000ドン（4歳から）</td></tr>\n<tr><td>VinWonders フーコック</td><td>北部</td><td>1,050,000ドン</td><td>800,000ドン</td></tr>\n<tr><td>Vinpearl Safari</td><td>北部</td><td>950,000ドン</td><td>710,000ドン</td></tr>\n<tr><td>Grand World：ショー「The Quintessence of Vietnam」</td><td>北部</td><td>300,000ドン</td><td>230,000ドン</td></tr>\n</tbody>\n</table>\n</div>\n<p class=\"rt-src\">出典：Rooty Trip 料金表（Sun World は01/01/2026と08/11/2026から適用、Vinpearl・Grand World は01/10/2026から、Seawalker は提供会社の料金表）、04/12/2026に商品ページと照合。</p>\n<h3>フーコック島南部で1日過ごすならどのチケット？</h3>\n<p>南部で過ごす1日なら、午前にホントム島ケーブルカーに乗り、午後の便（15:30〜17:30）で Anh Duong 駅に戻り、19:30から Sunset Town で Symphony of the Sea を観るのが一番です。ケーブルカーと Symphony のチケットにはどちらもキスブリッジ（Kiss Bridge）入場券が付きます。通常チケットでキスブリッジに入れるのは07:00から17:30前まで、または20:15以降なので、夕日は Sunset Town のビーチで眺めてください。</p>\n<h3>フーコック島北部で1日過ごすならどのチケット？</h3>\n<p>北部では、小さな子ども連れの家族は午前に Vinpearl Safari（営業 09:00〜16:00）、午後に VinWonders へ行くことが多く、VinWonders + Safari 1日コンボは大人1,500,000ドンです。夜は同じ Ganh Dau エリアの Grand World に立ち寄り、ショー「The Quintessence of Vietnam」や Venice River のゴンドラを楽しめます。</p>",
   "field_rtvtq_dm_faq": [
    {
     "hoi": "Rooty Trip で予約した観光チケットはどうやって受け取りますか？",
     "dap": "お支払い後、Rooty Trip から QRコードがメールで届きます。スマートフォンで QRコードを提示してゲートでスキャンするだけで、紙のチケットは不要です。コードが届かない場合は、電話または Zalo・WhatsApp 088.606.8886（毎日08:00〜22:00）までご連絡ください。"
    },
    {
     "hoi": "子どもは身長何センチからチケットが必要ですか？",
     "dap": "Sun World と Vinpearl の施設では、身長1 m未満の子どもは無料、1 m以上1.4 m未満は子ども料金、1.4 m以上は大人料金です。Seawalker は全員同一料金で、4歳以上の子どものみ参加できます。"
    },
    {
     "hoi": "購入したチケットは日付変更や返金ができますか？",
     "dap": "ホントム島ケーブルカーのチケットは購入後の返金・キャンセル・変更ができません。天候や不可抗力で Sun World が運休した場合は、別の日を選ぶか返金を申し込めます。各チケットの条件は、そのチケットページの「運営情報と規定」に記載しています。"
    },
    {
     "hoi": "シニア料金はありますか？",
     "dap": "VinWonders、Vinpearl Safari、Grand World にはシニア料金があります（60歳以上、ゲートで身分証明書またはパスポートを提示）。入場チケットのシニア料金は子ども料金と同じです。現在の Sun World 料金表には、ホントム島ケーブルカーと Symphony of the Sea のシニア料金はありません。"
    }
   ],
   "field_rtvtq_dm_ck": [
    {
     "tieu_de": "提供会社の料金表どおりの料金",
     "mo_ta": "チケット料金は Sun World、Vinpearl、Seawalker 提供会社の料金表に基づき、適用開始日を明記しています。"
    },
    {
     "tieu_de": "QRコードをメールでお届け",
     "mo_ta": "オンラインで支払い、メールで届く QRコードをゲートでスキャン。印刷は不要です。"
    },
    {
     "tieu_de": "毎日08:00〜22:00サポート",
     "mo_ta": "ホットライン・Zalo・WhatsApp 088.606.8886 · メール cskh@rootytrip.com · 191 Tran Hung Dao, Phu Quoc"
    }
   ]
  }
 },
 {
  "id": 68719,
  "fields": {
   "field_rtvtq_the_tieu_de": "Kiss of the Sea show",
   "field_rtvtq_thoi_gian": "Evening",
   "field_rtvtq_the_loai": "Water, laser and fireworks show",
   "field_rtvtq_the_goc": "Night show",
   "field_rtvtq_the_nhan": "About 4 minutes of closing fireworks\nFree Kiss Bridge ticket with the 2-ticket combo",
   "field_rtvtq_the_tick": "Shows 21:00–21:30 at Sunset Town, no show on Tuesdays",
   "field_rtvtq_tim": "Kiss of the Sea Kiss The Stars water show fireworks Sunset Town ticket",
   "field_rtvtq_noi_bat": "**Water music, lasers, fire and projections** against the night sea at Sunset Town.\n**Closing fireworks** of about 4 minutes, back since 21/06/2026.\n**A story of love and the sea** on an outdoor stage next to the Kiss Bridge.\n**Shows 21:00–21:30 every evening, no show on Tuesdays**; arrive before 20:30.\n**The 2-ticket combo includes a free Kiss Bridge ticket**.",
   "field_rtvtq_diem_chu": "610 Tripadvisor reviews",
   "field_rtvtq_dia_diem": "Sunset Town, An Thoi, south of Phu Quoc island",
   "field_rtvtq_tra_loi": "<p>The Kiss of the Sea ticket costs 800,000 VND per guest; children from 1 m pay the adult price, and children under 1 m go free. The show runs 21:00–21:30 every evening except Tuesday at Sunset Town (south of Phu Quoc), combining water music, lasers, fire and projections, and ends with about 4 minutes of fireworks. The 2-ticket combo costs 1,600,000 VND and includes a free Kiss Bridge ticket.</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "⏰",
     "nhan": "Show time",
     "gia_tri": "21:00–21:30, no show on Tuesdays"
    },
    {
     "icon": "🎆",
     "nhan": "Fireworks",
     "gia_tri": "About 4 minutes at the end of the show"
    },
    {
     "icon": "📏",
     "nhan": "Children",
     "gia_tri": "Under 1 m free"
    },
    {
     "icon": "🎫",
     "nhan": "QR ticket",
     "gia_tri": "Sent by email, scan at the gate"
    }
   ],
   "field_rtvtq_goi": [
    {
     "ten_goi": "Kiss of the sea",
     "goc": "Kiss of the sea",
     "tieu_de": "Kiss of the Sea ticket",
     "nhan": "Single ticket",
     "mo_ta": "Ticket for the Kiss of the Sea show 21:00–21:30 at Sunset Town, sold per guest.",
     "bao_gom": "<ul>\n<li>Kiss of the Sea show ticket on the chosen date</li>\n<li>Staff at the show area guide you to the ticket gate and seating area</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Transfers</li>\n<li>Food, drinks and personal expenses outside the programme</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Get your QR code by email after payment</li>\n<li>Arrive before 20:30 for ticket check and seating</li>\n<li>No show on Tuesdays: choose another date</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Kiss of the Sea Combo Ticket (2 Tickets)",
     "goc": "Vé Combo Kiss Of The Sea (2 vé)",
     "tieu_de": "Kiss of the Sea combo (2 tickets)",
     "nhan": "800,000 VND per guest, free Kiss Bridge ticket",
     "mo_ta": "1,600,000 VND for a combo of 2 Kiss of the Sea tickets, with a free Kiss Bridge entry ticket.",
     "bao_gom": "<ul>\n<li>2 Kiss of the Sea show tickets</li>\n<li>Kiss Bridge entry ticket</li>\n<li>Staff at the show area guide you to the ticket gate and seating area</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Transfers</li>\n<li>Food, drinks and personal expenses outside the programme</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Get your QR code by email after payment</li>\n<li>Arrive before 20:30 for ticket check and seating</li>\n<li>The Kiss Bridge ticket is valid from 07:00 to before 17:30, or after 20:15</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "Prices follow the Sun World – Sunset Town price list from 08/11/2026.",
   "field_rtvtq_faq": [
    {
     "hoi": "How much is a Kiss of the Sea ticket?",
     "dap": "The Kiss of the Sea ticket costs 800,000 VND per guest; children from 1 m pay the adult price, and children under 1 m go free (Sun World price list from 08/11/2026). The 2-ticket combo costs 1,600,000 VND and includes a free Kiss Bridge entry ticket."
    },
    {
     "hoi": "What time is the Kiss of the Sea show?",
     "dap": "Kiss of the Sea runs 21:00–21:30 every evening, with no show on Tuesdays. Arrive before 20:30 for ticket check, seating and a good viewing spot."
    },
    {
     "hoi": "Does Kiss of the Sea have fireworks?",
     "dap": "Yes. Since 21/06/2026, the Kiss of the Sea show ends with about 4 minutes of fireworks, until Sun World announces otherwise."
    },
    {
     "hoi": "Where do I watch the Kiss of the Sea show?",
     "dap": "Kiss of the Sea takes place at Sunset Town, in the south of Phu Quoc. Tickets are checked at the grandstand gate on Kiss Square; staff guide you to the right gate and seating area for your ticket type."
    },
    {
     "hoi": "Can I watch both Symphony of the Sea and Kiss of the Sea in one evening?",
     "dap": "Yes. Symphony of the Sea runs 19:30–20:05 and Kiss of the Sea runs 21:00–21:30, both at Sunset Town. Rooty Trip has a 2-Show Combo for both shows, booked on the Symphony of the Sea ticket page."
    },
    {
     "hoi": "Can I get a refund if I cancel a Kiss of the Sea ticket?",
     "dap": "Cancel more than 24 hours ahead for an 80% refund; cancellations within 24 hours of the show, late arrivals and no-shows are not refunded. If the show is postponed because of bad weather, you can change the date or get a 100% refund."
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>Kiss of the Sea:</strong> 21:00–21:30, no show on Tuesdays.</li>\n<li><strong>Fireworks:</strong> since 21/06/2026, the show ends with about 4 minutes of fireworks (until further notice).</li>\n<li><strong>Ticket check:</strong> arrive before 20:30 at the grandstand gate, Kiss Square (Sunset Town).</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>Children:</strong> under 1 m free; from 1 m charged as adults.</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>Cancellation:</strong> cancel more than 24 hours ahead for an 80% refund; cancellations within 24 hours of the show, late arrivals and no-shows are not refunded.</li>\n<li><strong>Bad weather:</strong> the show may be postponed; you can change the date or get a 100% refund if it cannot be rescheduled.</li>\n</ul>"
  }
 },
 {
  "id": 58896,
  "fields": {
   "field_rtvtq_the_tieu_de": "Kiss Bridge Phu Quoc",
   "field_rtvtq_thoi_gian": "07:00–17:30 · after 20:15",
   "field_rtvtq_the_loai": "Photo-spot bridge over the sea",
   "field_rtvtq_the_goc": "Sunset Town icon",
   "field_rtvtq_the_nhan": "Children under 1 m free\nSymphony show tickets include a Kiss Bridge ticket",
   "field_rtvtq_the_tick": "Best time on the bridge 16:00–17:30",
   "field_rtvtq_tim": "Kiss Bridge Phu Quoc ticket Sunset Town",
   "field_rtvtq_noi_bat": "**Two bridge arms that almost touch but never join**, 50 cm apart, designed by Italian architect Marco Casamonti after the legend of the Cowherd and the Weaver Girl.\n**Best time for photos on the bridge: 16:00–17:30.**\n**Watch the sunset from Sunset Town beach**: regular ticket holders are asked to leave the bridge at 17:30.\n**Reopens in the evening from 20:15**; from 21:45 to 23:00 you can walk on from both ends.\n**Symphony of the Sea show tickets already include a Kiss Bridge ticket**, no need to buy one separately.",
   "field_rtvtq_diem_chu": "610 Tripadvisor reviews",
   "field_rtvtq_dia_diem": "Sunset Town, An Thoi, south of Phu Quoc island",
   "field_rtvtq_tra_loi": "<p>The Kiss Bridge Phu Quoc ticket costs 100,000 VND per guest, the same price for adults and children; children under 1 m go free (Sun World price list from 08/11/2026). The ticket gives entry from 07:00 to before 17:30, or after 20:15. Regular ticket holders are asked to leave at 17:30, so the best time on the bridge is 16:00–17:30, and the sunset is best watched from Sunset Town beach.</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "🕖",
     "nhan": "Bridge entry",
     "gia_tri": "07:00–17:30 · after 20:15"
    },
    {
     "icon": "📸",
     "nhan": "Best time on the bridge",
     "gia_tri": "16:00–17:30"
    },
    {
     "icon": "📏",
     "nhan": "Children",
     "gia_tri": "Under 1 m free"
    },
    {
     "icon": "🎁",
     "nhan": "With show tickets",
     "gia_tri": "Symphony of the Sea tickets include the Kiss Bridge"
    }
   ],
   "field_rtvtq_nhan_nl": "Per guest (from 1 m)",
   "field_rtvtq_ghi_chu_gia": "One price for adults and children from 1 m; under 1 m free",
   "field_rtvtq_goi": [
    {
     "ten_goi": "Entry from 07:00 until before 17:30, or after 20:15",
     "goc": "Tham quan từ 07:00 đến trước 17:30 hoặc sau 20:15",
     "tieu_de": "Kiss Bridge Phu Quoc entry ticket",
     "nhan": "One price, 100,000 VND",
     "mo_ta": "Entry to the Kiss Bridge at Sunset Town, from 07:00 to before 17:30, or after 20:15.",
     "bao_gom": "<ul>\n<li>Kiss Bridge entry ticket on the chosen date</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Transfer to Sunset Town</li>\n<li>Food, drinks and other personal expenses</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Get your QR code by email after payment</li>\n<li>Enter the bridge from 07:00 to before 17:30, or from 20:15 at the north gate</li>\n<li>Regular ticket holders are asked to leave at 17:30: go up around 16:00 and watch the sunset from Sunset Town beach</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "Prices follow the Sun World – Sunset Town price list from 08/11/2026.",
   "field_rtvtq_faq": [
    {
     "hoi": "How much is a Kiss Bridge Phu Quoc ticket?",
     "dap": "The Kiss Bridge entry ticket costs 100,000 VND per guest, the same price for adults and children; children under 1 m go free (Sun World price list from 08/11/2026)."
    },
    {
     "hoi": "What are the Kiss Bridge Phu Quoc opening hours?",
     "dap": "The Kiss Bridge welcomes guests from 07:00 to before 17:30, closes 17:30–20:15 and reopens from 20:15 at the north gate. From 21:45 to 23:00, you can walk on from both ends of the bridge."
    },
    {
     "hoi": "Can I watch the sunset from the Kiss Bridge?",
     "dap": "Not with a regular ticket: guests are asked to leave the bridge at 17:30. Go up around 16:00–17:30 for photos, then head to Sunset Town beach to watch the sunset."
    },
    {
     "hoi": "Do I need a separate Kiss Bridge ticket if I buy a Symphony of the Sea ticket?",
     "dap": "No. The Symphony of the Sea show ticket already includes a Kiss Bridge ticket; the 2-ticket Kiss of the Sea combo also comes with a free Kiss Bridge ticket."
    },
    {
     "hoi": "How do I get to the Kiss Bridge Phu Quoc?",
     "dap": "From Duong Dong, ride a motorbike south along Bao road (DT 975) for about 22 km to Sunset Town. The free Sun World bus picks up on Tran Hung Dao street (Duong Dong) and at the Novotel area (Bao road); a taxi or Grab from Duong Dong costs about 300,000–500,000 VND per trip."
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>Visiting hours:</strong> 07:00 to before 17:30; no entry 17:30–20:15; from 20:15 the bridge reopens at the north gate.</li>\n<li><strong>From 21:45 to 23:00</strong> you can walk on from both ends of the bridge.</li>\n<li><strong>Best time on the bridge:</strong> 16:00–17:30; regular ticket holders are asked to leave at 17:30, so watch the sunset from Sunset Town beach.</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>Children:</strong> under 1 m free; from 1 m same price as adults.</li>\n</ul>"
  }
 },
 {
  "id": 24353,
  "fields": {
   "field_rtvtq_the_tieu_de": "Sunset Sanato Beach Club",
   "field_rtvtq_thoi_gian": "Half day",
   "field_rtvtq_the_loai": "Sunset beach club",
   "field_rtvtq_the_goc": "Sunset spot",
   "field_rtvtq_the_nhan": "Free swimming pool\nChildren 130 cm and under go free",
   "field_rtvtq_the_tick": "Sunset over Bai Truong beach, many art sculptures for photos",
   "field_rtvtq_tim": "Sunset Sanato Beach Club ticket Bai Truong sunset photo spot",
   "field_rtvtq_noi_bat": "**Watch the sunset over Bai Truong beach**, where the sun sets straight into the sea to the west.\n**Art sculptures on the beach**: a herd of giant elephants walking into the sea, a heaven gate split from a giant face, floating conical hats, angel statues.\n**Tree house** with 2 hanging wooden pods to sit in the sea breeze.\n**Free swimming pool**: bring swimwear if you want to swim.\n**Beach bar, food and music events** according to the event schedule; food and drinks are paid separately.",
   "field_rtvtq_diem_chu": "610 Tripadvisor reviews",
   "field_rtvtq_dia_diem": "North of Bai Truong beach, Bao road, Phu Quoc",
   "field_rtvtq_tra_loi": "<p>The Sunset Sanato Beach Club ticket costs 100,000 VND per guest; children 130 cm tall and under enter free. The ticket covers entry to the beach club in the north of Bai Truong beach, photos with the art sculptures on the beach, the sunset, and events according to the schedule; food, drinks and transport are paid separately.</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "🌅",
     "nhan": "Sunset view",
     "gia_tri": "Bai Truong beach"
    },
    {
     "icon": "📏",
     "nhan": "Children",
     "gia_tri": "130 cm and under free"
    },
    {
     "icon": "🏊",
     "nhan": "Swimming pool",
     "gia_tri": "Free"
    },
    {
     "icon": "🍹",
     "nhan": "Food and drinks",
     "gia_tri": "Paid separately"
    }
   ],
   "field_rtvtq_nhan_nl": "Per guest (over 130 cm)",
   "field_rtvtq_ghi_chu_gia": "Children 130 cm and under enter free",
   "field_rtvtq_goi": [
    {
     "ten_goi": "Sunset Sanato Ticket",
     "goc": "Vé Sunset Sanato",
     "tieu_de": "Sunset Sanato Beach Club entry ticket",
     "nhan": "Sunset view",
     "mo_ta": "Entry to Sunset Sanato Beach Club: photos with the art sculptures, sunset views and the free swimming pool.",
     "bao_gom": "<ul>\n<li>Sunset Sanato Beach Club entry ticket</li>\n<li>Visiting and taking photos with the art installations on the beach</li>\n<li>Watching the sunset over Bai Truong beach</li>\n<li>Events and entertainment according to the schedule</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Transport</li>\n<li>Food and drinks</li>\n<li>Water sports</li>\n<li>Other personal expenses</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Show your ticket at the Sunset Sanato gate on the chosen date</li>\n<li>For water sports (paid separately), arrive early, before sunset</li>\n<li>Bring swimwear, a fully charged camera and a power bank</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "Prices follow the Rooty Trip product page, checked on 05/12/2026.",
   "field_rtvtq_faq": [
    {
     "hoi": "How much is a Sunset Sanato ticket?",
     "dap": "The Sunset Sanato Beach Club entry ticket costs 100,000 VND per guest (price on the Rooty Trip page, 12/2026). Children 130 cm tall and under enter free."
    },
    {
     "hoi": "What does the Sunset Sanato ticket include?",
     "dap": "The Sunset Sanato ticket includes entry to the beach club, photos with the art sculptures on the beach, the sunset over Bai Truong beach and events according to the schedule. Food, drinks, transport and water sports are paid separately."
    },
    {
     "hoi": "Where is Sunset Sanato Beach Club?",
     "dap": "Sunset Sanato Beach Club is in the north of Bai Truong beach, in the Bao road area on the west coast of Phu Quoc island, where the sun sets straight into the sea."
    },
    {
     "hoi": "What should I bring to Sunset Sanato?",
     "dap": "Sunset Sanato has a free swimming pool, so bring swimwear; also bring a fully charged camera, a power bank and a few outfits for photos with the art sculptures on the beach."
    },
    {
     "hoi": "Can I cancel or get a refund on a Sunset Sanato ticket?",
     "dap": "Sunset Sanato tickets cannot be refunded, cancelled or changed after purchase. If the operator cancels for force majeure, you can choose another date or ask for a refund."
    }
   ],
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>Children:</strong> 130 cm tall and under enter free; taller than 130 cm charged as adults.</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>Refunds, cancellations, date changes:</strong> no refund, cancellation or date change after purchase; if the operator cancels for force majeure, you can choose another date or ask for a refund.</li>\n</ul>"
  }
 },
 {
  "id": 68722,
  "fields": {
   "field_rtvtq_the_tieu_de": "Kiss of the Sea 쇼",
   "field_rtvtq_thoi_gian": "저녁",
   "field_rtvtq_the_loai": "분수·레이저·불꽃 쇼",
   "field_rtvtq_the_goc": "야간 쇼",
   "field_rtvtq_the_nhan": "피날레 불꽃 약 4분\n2매 콤보에 키스 브리지(Kiss Bridge) 티켓 증정",
   "field_rtvtq_the_tick": "Sunset Town에서 21:00–21:30 공연, 화요일 휴무",
   "field_rtvtq_tim": "Kiss of the Sea 티켓 바다의 키스 Kiss The Stars 분수 불꽃 쇼 Sunset Town 선셋 타운",
   "field_rtvtq_noi_bat": "**분수, 레이저, 불, 영상 연출**이 Sunset Town의 밤바다를 배경으로 펼쳐집니다.\n**피날레 불꽃** 약 4분, 21/06/2026부터 다시 진행.\n**사랑과 바다에 관한 이야기**를 키스 브리지(Kiss Bridge) 옆 야외 무대에서 공연합니다.\n**매일 저녁 21:00–21:30 공연, 화요일 휴무**; 20:30 전에 도착하세요.\n**2매 콤보에 키스 브리지(Kiss Bridge) 티켓 증정**.",
   "field_rtvtq_diem_chu": "Tripadvisor 리뷰 610개",
   "field_rtvtq_dia_diem": "Sunset Town, An Thoi, 푸꾸옥 남부",
   "field_rtvtq_tra_loi": "<p>Kiss of the Sea 티켓은 1인 800,000동이며, 키 1 m 이상 어린이는 성인과 같은 가격, 1 m 미만은 무료입니다. 쇼는 화요일을 제외한 매일 저녁 21:00–21:30에 Sunset Town(푸꾸옥 남부)에서 열리며, 분수, 레이저, 불, 영상 연출에 약 4분간의 불꽃으로 마무리됩니다. 2매 콤보는 1,600,000동이며 키스 브리지(Kiss Bridge) 티켓이 증정됩니다.</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "⏰",
     "nhan": "공연 시간",
     "gia_tri": "21:00–21:30, 화요일 휴무"
    },
    {
     "icon": "🎆",
     "nhan": "불꽃",
     "gia_tri": "쇼 마지막 약 4분"
    },
    {
     "icon": "📏",
     "nhan": "어린이",
     "gia_tri": "1 m 미만 무료"
    },
    {
     "icon": "🎫",
     "nhan": "QR 티켓",
     "gia_tri": "이메일로 수령, 게이트에서 스캔"
    }
   ],
   "field_rtvtq_goi": [
    {
     "ten_goi": "Kiss of the Sea",
     "goc": "Kiss of the sea",
     "tieu_de": "Kiss of the Sea 티켓",
     "nhan": "1인 티켓",
     "mo_ta": "Sunset Town에서 21:00–21:30에 열리는 Kiss of the Sea 쇼 관람권, 1인 단위 구매.",
     "bao_gom": "<ul>\n<li>선택한 날짜의 Kiss of the Sea 쇼 관람권</li>\n<li>쇼 구역 직원이 검표 게이트와 좌석 구역 안내</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>픽업</li>\n<li>프로그램 외 식사와 개인 비용</li>\n</ul>",
     "cach_dung": "<ul>\n<li>결제 후 이메일로 QR 코드 수령</li>\n<li>검표와 착석을 위해 20:30 전에 도착</li>\n<li>화요일은 휴무이니 다른 날짜 선택</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Kiss of the Sea 콤보 티켓 (2매)",
     "goc": "Vé Combo Kiss Of The Sea (2 vé)",
     "tieu_de": "Kiss of the Sea 콤보(2매)",
     "nhan": "1인 800,000동, 키스 브리지(Kiss Bridge) 티켓 증정",
     "mo_ta": "Kiss of the Sea 관람권 2매 콤보 1,600,000동, 키스 브리지(Kiss Bridge) 입장권 증정.",
     "bao_gom": "<ul>\n<li>Kiss of the Sea 쇼 관람권 2매</li>\n<li>키스 브리지(Kiss Bridge) 입장권</li>\n<li>쇼 구역 직원이 검표 게이트와 좌석 구역 안내</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>픽업</li>\n<li>프로그램 외 식사와 개인 비용</li>\n</ul>",
     "cach_dung": "<ul>\n<li>결제 후 이메일로 QR 코드 수령</li>\n<li>검표와 착석을 위해 20:30 전에 도착</li>\n<li>키스 브리지(Kiss Bridge) 티켓은 07:00부터 17:30 전까지 또는 20:15 이후 입장</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "가격은 Sun World – Sunset Town 요금표 기준이며 08/11/2026부터 적용됩니다.",
   "field_rtvtq_faq": [
    {
     "hoi": "Kiss of the Sea 티켓은 얼마인가요?",
     "dap": "Kiss of the Sea 티켓은 1인 800,000동이며, 키 1 m 이상 어린이는 성인과 같은 가격, 1 m 미만은 무료입니다(Sun World 요금표, 08/11/2026부터). 2매 콤보는 1,600,000동이며 키스 브리지(Kiss Bridge) 입장권이 증정됩니다."
    },
    {
     "hoi": "Kiss of the Sea 쇼는 몇 시에 하나요?",
     "dap": "Kiss of the Sea는 매일 저녁 21:00–21:30에 공연하며 화요일은 휴무입니다. 검표, 착석, 좋은 자리 확보를 위해 20:30 전에 도착하세요."
    },
    {
     "hoi": "Kiss of the Sea에서 불꽃놀이를 하나요?",
     "dap": "네. 21/06/2026부터 Kiss of the Sea 쇼는 약 4분간의 불꽃으로 마무리되며, Sun World의 새 공지가 있을 때까지 적용됩니다."
    },
    {
     "hoi": "Kiss of the Sea 쇼는 어디에서 보나요?",
     "dap": "Kiss of the Sea는 푸꾸옥 남부 Sunset Town(선셋 타운)에서 열립니다. 키스 광장(Quang truong Nu Hon)의 관람석 게이트에서 검표하며, 직원이 티켓 종류에 맞는 게이트와 좌석 구역을 안내합니다."
    },
    {
     "hoi": "Symphony of the Sea와 Kiss of the Sea를 하룻밤에 모두 볼 수 있나요?",
     "dap": "네. Symphony of the Sea는 19:30–20:05, Kiss of the Sea는 21:00–21:30에 같은 Sunset Town에서 열립니다. Rooty Trip에는 두 쇼를 함께 보는 2개 쇼 콤보가 있으며, Symphony of the Sea 티켓 페이지에서 예약할 수 있습니다."
    },
    {
     "hoi": "Kiss of the Sea 티켓을 취소하면 환불되나요?",
     "dap": "24시간 전에 취소하면 80% 환불됩니다. 공연 24시간 이내 취소, 지각, 불참은 환불되지 않습니다. 악천후로 쇼가 연기되면 관람일을 변경하거나 100% 환불받을 수 있습니다."
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>Kiss of the Sea:</strong> 21:00–21:30, 화요일 휴무.</li>\n<li><strong>불꽃:</strong> 21/06/2026부터 쇼 마지막에 약 4분간 불꽃(새 공지가 있을 때까지).</li>\n<li><strong>검표:</strong> 20:30 전에 키스 광장(Quang truong Nu Hon, Sunset Town) 관람석 게이트 도착.</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>어린이:</strong> 1 m 미만 무료; 1 m 이상은 성인과 같은 요금.</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>티켓 취소:</strong> 24시간 전 취소 시 80% 환불; 공연 24시간 이내 취소, 지각, 불참은 환불 불가.</li>\n<li><strong>악천후:</strong> 쇼가 임시 연기될 수 있으며, 일정을 다시 잡을 수 없으면 관람일 변경 또는 100% 환불.</li>\n</ul>"
  }
 },
 {
  "id": 58897,
  "fields": {
   "field_rtvtq_the_tieu_de": "푸꾸옥 키스 브리지(Kiss Bridge)",
   "field_rtvtq_thoi_gian": "07:00–17:30 · 20:15 이후",
   "field_rtvtq_the_loai": "바다 위 포토 스폿 다리",
   "field_rtvtq_the_goc": "Sunset Town의 상징",
   "field_rtvtq_the_nhan": "키 1 m 미만 무료\nSymphony 쇼 티켓에 키스 브리지(Kiss Bridge) 티켓 포함",
   "field_rtvtq_the_tick": "다리 위 사진 찍기 좋은 시간 16:00–17:30",
   "field_rtvtq_tim": "키스 브리지 키스 브릿지 입장권 Kiss Bridge Phu Quoc Sunset Town 선셋 타운",
   "field_rtvtq_noi_bat": "**두 갈래 다리가 닿을 듯 이어지지 않는 구조**: 50 cm 간격을 두고 있으며, 이탈리아 건축가 Marco Casamonti가 견우와 직녀 이야기를 모티브로 설계했습니다.\n**다리 위 사진 찍기 좋은 시간: 16:00–17:30.**\n**일몰은 Sunset Town 해변에서 감상**: 일반 티켓은 17:30에 다리에서 퇴장해야 합니다.\n**저녁에는 20:15부터 다시 개방**; 21:45부터 23:00까지는 다리 양쪽 끝에서 모두 입장할 수 있습니다.\n**Symphony of the Sea 쇼 티켓에 키스 브리지(Kiss Bridge) 티켓이 포함**되어 있어 따로 살 필요가 없습니다.",
   "field_rtvtq_diem_chu": "Tripadvisor 리뷰 610개",
   "field_rtvtq_dia_diem": "Sunset Town(선셋 타운), An Thoi, 푸꾸옥 남부",
   "field_rtvtq_tra_loi": "<p>푸꾸옥 키스 브리지(Kiss Bridge) 입장권은 1인 100,000동으로 성인과 어린이 같은 가격이며, 키 1 m 미만은 무료입니다(Sun World 요금표, 08/11/2026부터). 07:00부터 17:30 전까지 또는 20:15 이후에 입장할 수 있습니다. 일반 티켓은 17:30에 퇴장해야 하므로 다리 위 좋은 시간은 16:00–17:30이고, 일몰은 Sunset Town 해변에서 보세요.</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "🕖",
     "nhan": "입장 시간",
     "gia_tri": "07:00–17:30 · 20:15 이후"
    },
    {
     "icon": "📸",
     "nhan": "다리 위 좋은 시간",
     "gia_tri": "16:00–17:30"
    },
    {
     "icon": "📏",
     "nhan": "어린이",
     "gia_tri": "1 m 미만 무료"
    },
    {
     "icon": "🎁",
     "nhan": "쇼 티켓 포함",
     "gia_tri": "Symphony of the Sea 티켓에 키스 브리지(Kiss Bridge) 티켓 포함"
    }
   ],
   "field_rtvtq_nhan_nl": "1인(키 1 m 이상)",
   "field_rtvtq_ghi_chu_gia": "성인과 키 1 m 이상 어린이 같은 가격; 1 m 미만 무료",
   "field_rtvtq_goi": [
    {
     "ten_goi": "07:00~17:30 이전 또는 20:15 이후 입장",
     "goc": "Tham quan từ 07:00 đến trước 17:30 hoặc sau 20:15",
     "tieu_de": "푸꾸옥 키스 브리지(Kiss Bridge) 입장권",
     "nhan": "단일 가격 100,000동",
     "mo_ta": "Sunset Town의 키스 브리지(Kiss Bridge) 입장권, 07:00부터 17:30 전까지 또는 20:15 이후 입장.",
     "bao_gom": "<ul>\n<li>선택한 날짜의 키스 브리지(Kiss Bridge) 입장권</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Sunset Town까지의 이동</li>\n<li>식사, 기타 개인 비용</li>\n</ul>",
     "cach_dung": "<ul>\n<li>결제 후 이메일로 QR 코드 수령</li>\n<li>07:00부터 17:30 전까지, 또는 20:15부터 북쪽 게이트로 입장</li>\n<li>일반 티켓은 17:30에 퇴장: 16:00쯤 다리에 올라가고, 일몰은 Sunset Town 해변에서 감상</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "가격은 Sun World – Sunset Town 요금표 기준이며 08/11/2026부터 적용됩니다.",
   "field_rtvtq_faq": [
    {
     "hoi": "푸꾸옥 키스 브리지 입장권은 얼마인가요?",
     "dap": "키스 브리지(Kiss Bridge) 입장권은 1인 100,000동으로 성인과 어린이 같은 가격이며, 키 1 m 미만은 무료입니다(Sun World 요금표, 08/11/2026부터)."
    },
    {
     "hoi": "푸꾸옥 키스 브리지는 몇 시에 여나요?",
     "dap": "키스 브리지(Kiss Bridge)는 07:00부터 17:30 전까지 입장할 수 있고, 17:30–20:15에는 입장을 중단했다가 20:15부터 북쪽 게이트로 다시 개방합니다. 21:45부터 23:00까지는 다리 양쪽 끝에서 모두 입장할 수 있습니다."
    },
    {
     "hoi": "키스 브리지 위에서 일몰을 볼 수 있나요?",
     "dap": "일반 티켓으로는 볼 수 없습니다. 17:30에 다리에서 퇴장해야 하므로 16:00–17:30에 올라가 사진을 찍고, 일몰은 Sunset Town 해변에서 보세요."
    },
    {
     "hoi": "Symphony of the Sea 티켓이 있으면 키스 브리지 티켓을 따로 사야 하나요?",
     "dap": "아니요. Symphony of the Sea 쇼 티켓에 키스 브리지(Kiss Bridge) 티켓이 포함되어 있고, Kiss of the Sea 2매 콤보에도 키스 브리지(Kiss Bridge) 티켓이 증정됩니다."
    },
    {
     "hoi": "푸꾸옥 키스 브리지는 어떻게 가나요?",
     "dap": "즈엉동(Duong Dong)에서 오토바이로 Bao 도로(DT 975)를 따라 남쪽으로 약 22 km 가면 Sunset Town입니다. Sun World 무료 버스가 Tran Hung Dao 거리(Duong Dong)와 Novotel 구역(Bao 도로)에서 출발하며, 즈엉동에서 택시나 Grab은 편도 약 300,000–500,000동입니다."
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>관람 시간:</strong> 07:00부터 17:30 전까지; 17:30–20:15 입장 중단; 20:15부터 키스 브리지(Kiss Bridge) 북쪽 게이트로 재개방.</li>\n<li><strong>21:45부터 23:00까지</strong>는 다리 양쪽 끝에서 모두 입장 가능.</li>\n<li><strong>다리 위 좋은 시간:</strong> 16:00–17:30; 일반 티켓은 17:30에 퇴장, 일몰은 Sunset Town 해변에서 감상.</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>어린이:</strong> 1 m 미만 무료; 1 m 이상은 성인과 같은 요금.</li>\n</ul>"
  }
 },
 {
  "id": 58906,
  "fields": {
   "field_rtvtq_the_tieu_de": "선셋 사나토 비치 클럽(Sunset Sanato Beach Club)",
   "field_rtvtq_thoi_gian": "반나절",
   "field_rtvtq_the_loai": "일몰 감상 비치 클럽",
   "field_rtvtq_the_goc": "일몰 감상",
   "field_rtvtq_the_nhan": "수영장 무료\n키 130 cm 이하 어린이 무료",
   "field_rtvtq_the_tick": "Bai Truong 바다의 일몰, 다양한 예술 조형물 포토 스폿",
   "field_rtvtq_tim": "선셋 사나토 비치 클럽 입장권 Sunset Sanato Beach Club Bai Truong 일몰 포토 스폿",
   "field_rtvtq_noi_bat": "**Bai Truong 바다에서 일몰 감상**: 해가 서쪽 바다로 곧장 떨어집니다.\n**해변의 예술 조형물**: 바다 위를 걷는 거대한 코끼리 떼, 거인 얼굴에서 갈라져 나온 하늘의 문, 공중에 매달린 논(non la), 천사 조각상.\n**나무 위 목조 집**: 공중에 매달린 나무 캐빈 2개에 앉아 바닷바람을 즐길 수 있습니다.\n**수영장 무료**: 수영하려면 수영복을 챙기세요.\n**비치 바, 식음료, 음악 이벤트**는 운영 일정에 따라 진행되며, 식음료는 별도입니다.",
   "field_rtvtq_diem_chu": "Tripadvisor 리뷰 610개",
   "field_rtvtq_dia_diem": "Bai Truong 북쪽, Duong Bao, 푸꾸옥",
   "field_rtvtq_tra_loi": "<p>선셋 사나토 비치 클럽 입장권은 1인 100,000동이며, 키 130 cm 이하 어린이는 무료입니다. 티켓에는 Bai Truong 북쪽 비치 클럽 입장, 해변 예술 조형물과 사진 촬영, 일몰 감상, 일정에 따른 이벤트 참여가 포함되며, 식음료와 이동은 별도입니다.</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "🌅",
     "nhan": "일몰 감상",
     "gia_tri": "Bai Truong 바다"
    },
    {
     "icon": "📏",
     "nhan": "어린이",
     "gia_tri": "키 130 cm 이하 무료"
    },
    {
     "icon": "🏊",
     "nhan": "수영장",
     "gia_tri": "무료"
    },
    {
     "icon": "🍹",
     "nhan": "식음료",
     "gia_tri": "별도"
    }
   ],
   "field_rtvtq_nhan_nl": "1인(키 130 cm 초과)",
   "field_rtvtq_ghi_chu_gia": "키 130 cm 이하 어린이는 무료 입장",
   "field_rtvtq_goi": [
    {
     "ten_goi": "선셋 사나토 입장권",
     "goc": "Vé Sunset Sanato",
     "tieu_de": "선셋 사나토 비치 클럽 입장권",
     "nhan": "일몰 감상",
     "mo_ta": "선셋 사나토 비치 클럽 입장: 예술 조형물과 사진 촬영, 일몰 감상, 무료 수영장 이용.",
     "bao_gom": "<ul>\n<li>선셋 사나토 비치 클럽 입장권</li>\n<li>해변 예술 조형물 관람 및 사진 촬영</li>\n<li>Bai Truong에서 일몰 감상</li>\n<li>운영 일정에 따른 이벤트, 엔터테인먼트 참여</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>이동</li>\n<li>식음료</li>\n<li>해양 스포츠</li>\n<li>기타 개인 비용</li>\n</ul>",
     "cach_dung": "<ul>\n<li>선택한 날짜에 선셋 사나토 게이트에서 티켓 제시</li>\n<li>해양 스포츠(유료)를 하려면 일몰 전에 일찍 도착</li>\n<li>수영복, 완전히 충전한 카메라, 보조 배터리 지참</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "가격은 Rooty Trip 상품 페이지 기준이며 05/12/2026에 확인했습니다.",
   "field_rtvtq_faq": [
    {
     "hoi": "선셋 사나토 입장권은 얼마인가요?",
     "dap": "선셋 사나토 비치 클럽 입장권은 1인 100,000동입니다(Rooty Trip 페이지 가격, 12/2026). 키 130 cm 이하 어린이는 무료입니다."
    },
    {
     "hoi": "선셋 사나토 입장권에는 무엇이 포함되나요?",
     "dap": "선셋 사나토 입장권에는 비치 클럽 입장, 해변 예술 조형물과 사진 촬영, Bai Truong 일몰 감상, 일정에 따른 이벤트 참여가 포함됩니다. 식음료, 이동, 해양 스포츠는 별도입니다."
    },
    {
     "hoi": "선셋 사나토 비치 클럽은 어디에 있나요?",
     "dap": "선셋 사나토 비치 클럽은 푸꾸옥 섬 서쪽 해안, Duong Bao 지역의 Bai Truong 북쪽에 있으며, 해가 바다로 곧장 지는 곳입니다."
    },
    {
     "hoi": "선셋 사나토에 갈 때 무엇을 챙겨야 하나요?",
     "dap": "선셋 사나토에는 무료 수영장이 있으니 수영복을 챙기세요. 완전히 충전한 카메라, 보조 배터리, 예술 조형물과 사진을 찍을 옷 몇 벌도 챙기면 좋습니다."
    },
    {
     "hoi": "선셋 사나토 입장권은 환불이나 취소가 되나요?",
     "dap": "선셋 사나토 입장권은 구매 후 환불, 취소, 변경이 안 됩니다. 운영사가 불가항력으로 취소하면 다른 날짜를 선택하거나 환불을 요청할 수 있습니다."
    }
   ],
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>어린이:</strong> 키 130 cm 이하 무료 입장; 130 cm 초과는 성인과 같은 요금.</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>환불, 취소, 날짜 변경:</strong> 구매 후 환불, 취소, 변경 불가; 운영사가 불가항력으로 취소하면 다른 날짜를 선택하거나 환불을 요청할 수 있습니다.</li>\n</ul>"
  }
 },
 {
  "id": 68720,
  "fields": {
   "field_rtvtq_the_tieu_de": "Kiss of the Sea（海之吻）演出",
   "field_rtvtq_thoi_gian": "晚上",
   "field_rtvtq_the_loai": "音乐喷泉、激光与烟花秀",
   "field_rtvtq_the_goc": "夜间演出",
   "field_rtvtq_the_nhan": "约 4 分钟烟花压轴\n双人套票赠送接吻桥（Kiss Bridge）门票",
   "field_rtvtq_the_tick": "21:00–21:30 在 Sunset Town 上演，周二停演",
   "field_rtvtq_tim": "富国岛 Kiss of the Sea 海之吻 门票 Kiss The Stars 音乐喷泉 烟花 Sunset Town",
   "field_rtvtq_noi_bat": "**音乐喷泉、激光、火焰和投影**，以 Sunset Town 夜海为背景。\n**烟花压轴**约 4 分钟，自 21/06/2026 起恢复。\n**讲述爱情与大海的故事**，在接吻桥（Kiss Bridge）旁的露天舞台上演。\n**每晚 21:00–21:30 上演，周二停演**；建议 20:30 前到场。\n**双人套票赠送接吻桥（Kiss Bridge）门票**。",
   "field_rtvtq_diem_chu": "Tripadvisor 610 条评价",
   "field_rtvtq_dia_diem": "富国岛南部 An Thoi，日落小镇（Sunset Town）",
   "field_rtvtq_tra_loi": "<p>Kiss of the Sea 门票每人 800,000 越南盾，身高 1 米及以上儿童与成人同价，身高 1 米以下儿童免费。演出每晚 21:00–21:30 在 Sunset Town（富国岛南部）上演，周二除外，结合音乐喷泉、激光、火焰和投影，并以约 4 分钟的烟花压轴。双人套票 1,600,000 越南盾，赠送接吻桥（Kiss Bridge）门票。</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "⏰",
     "nhan": "演出时间",
     "gia_tri": "21:00–21:30，周二停演"
    },
    {
     "icon": "🎆",
     "nhan": "烟花",
     "gia_tri": "演出最后约 4 分钟"
    },
    {
     "icon": "📏",
     "nhan": "儿童",
     "gia_tri": "1 米以下免费"
    },
    {
     "icon": "🎫",
     "nhan": "二维码门票",
     "gia_tri": "通过电子邮件接收，闸口扫码"
    }
   ],
   "field_rtvtq_goi": [
    {
     "ten_goi": "Kiss of the Sea 演出门票",
     "goc": "Kiss of the sea",
     "tieu_de": "Kiss of the Sea 门票",
     "nhan": "单人票",
     "mo_ta": "Kiss of the Sea 演出门票，21:00–21:30 在 Sunset Town 上演，按人购买。",
     "bao_gom": "<ul>\n<li>所选日期的 Kiss of the Sea 演出门票</li>\n<li>演出区工作人员指引检票口和座位区</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>接送</li>\n<li>活动以外的餐饮和个人消费</li>\n</ul>",
     "cach_dung": "<ul>\n<li>付款后通过电子邮件接收二维码</li>\n<li>请在 20:30 前到场检票并就座</li>\n<li>周二停演：请选择其他日期</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Kiss of the Sea 双人套票（2 张门票）",
     "goc": "Vé Combo Kiss Of The Sea (2 vé)",
     "tieu_de": "Kiss of the Sea 双人套票（2 张）",
     "nhan": "每人 800,000 越南盾，赠送接吻桥门票",
     "mo_ta": "2 张 Kiss of the Sea 演出门票套票价格 1,600,000 越南盾，赠送接吻桥（Kiss Bridge）门票。",
     "bao_gom": "<ul>\n<li>2 张 Kiss of the Sea 演出门票</li>\n<li>接吻桥（Kiss Bridge）门票</li>\n<li>演出区工作人员指引检票口和座位区</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>接送</li>\n<li>活动以外的餐饮和个人消费</li>\n</ul>",
     "cach_dung": "<ul>\n<li>付款后通过电子邮件接收二维码</li>\n<li>请在 20:30 前到场检票并就座</li>\n<li>接吻桥门票可在 07:00 至 17:30 前或 20:15 后入场</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "价格依据 Sun World – Sunset Town 价目表，自 08/11/2026 起适用。",
   "field_rtvtq_faq": [
    {
     "hoi": "Kiss of the Sea 门票多少钱？",
     "dap": "Kiss of the Sea 门票每人 800,000 越南盾，身高 1 米及以上儿童与成人同价，身高 1 米以下儿童免费（Sun World 价目表，自 08/11/2026 起）。双人套票 1,600,000 越南盾，并赠送接吻桥（Kiss Bridge）门票。"
    },
    {
     "hoi": "Kiss of the Sea 几点开演？",
     "dap": "Kiss of the Sea 每晚 21:00–21:30 上演，周二停演。建议 20:30 前到场，以便检票、就座并选个好视角。"
    },
    {
     "hoi": "Kiss of the Sea 有烟花吗？",
     "dap": "有。自 21/06/2026 起，Kiss of the Sea 以约 4 分钟的烟花压轴，直至 Sun World 发布新通知。"
    },
    {
     "hoi": "在哪里看 Kiss of the Sea？",
     "dap": "Kiss of the Sea 在富国岛南部的日落小镇（Sunset Town）上演。游客在亲吻广场（Quang truong Nu Hon）的看台入口检票；工作人员会按票种指引正确的入口和座位区。"
    },
    {
     "hoi": "一个晚上能同时看 Symphony of the Sea 和 Kiss of the Sea 吗？",
     "dap": "可以。Symphony of the Sea 19:30–20:05 上演，Kiss of the Sea 21:00–21:30 上演，都在 Sunset Town。Rooty Trip 有包含两场演出的双演出套餐，可在 Symphony of the Sea 门票页面预订。"
    },
    {
     "hoi": "Kiss of the Sea 门票取消可以退款吗？",
     "dap": "提前 24 小时以上取消退还 80%；演出前 24 小时内取消、迟到或未到场不退款。如演出因恶劣天气延期，可改期观看或全额退款。"
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>Kiss of the Sea：</strong>21:00–21:30，周二停演。</li>\n<li><strong>烟花：</strong>自 21/06/2026 起，演出以约 4 分钟的烟花压轴（直至有新通知）。</li>\n<li><strong>检票：</strong>请在 20:30 前到达 Sunset Town 亲吻广场（Quang truong Nu Hon）的看台入口。</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>儿童：</strong>身高 1 米以下免费；1 米及以上按成人计价。</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>取消：</strong>提前 24 小时以上取消退还 80%；演出前 24 小时内取消、迟到或未到场不退款。</li>\n<li><strong>恶劣天气：</strong>演出可能暂时延期；可改期观看，如无法重新安排则全额退款。</li>\n</ul>"
  }
 },
 {
  "id": 70460,
  "fields": {
   "field_rtvtq_the_tieu_de": "富国岛接吻桥（Kiss Bridge）",
   "field_rtvtq_thoi_gian": "07:00–17:30 · 20:15 后",
   "field_rtvtq_the_loai": "海上打卡桥",
   "field_rtvtq_the_goc": "Sunset Town 地标",
   "field_rtvtq_the_nhan": "身高 1 米以下儿童免费\nSymphony 演出门票已含接吻桥门票",
   "field_rtvtq_the_tick": "桥上最佳时段 16:00–17:30",
   "field_rtvtq_tim": "富国岛接吻桥门票 Kiss Bridge Sunset Town 日落小镇",
   "field_rtvtq_noi_bat": "**两段桥身相近却不相连**，相距 50 厘米，由意大利建筑师 Marco Casamonti 根据牛郎织女的传说设计。\n**桥上拍照最佳时段：16:00–17:30。**\n**在 Sunset Town 海滩看日落**：普通门票游客 17:30 会被请离桥面。\n**晚上 20:15 重新开放**；21:45 至 23:00 可从桥的两端上桥。\n**Symphony of the Sea 演出门票已含接吻桥门票**，无需另买。",
   "field_rtvtq_diem_chu": "Tripadvisor 610 条评价",
   "field_rtvtq_dia_diem": "富国岛南部 An Thoi，日落小镇（Sunset Town）",
   "field_rtvtq_tra_loi": "<p>富国岛接吻桥（Kiss Bridge）门票每人 100,000 越南盾，成人与儿童同价，身高 1 米以下儿童免费（Sun World 价目表，自 08/11/2026 起）。门票可在 07:00 至 17:30 前或 20:15 后上桥。普通门票游客 17:30 会被请离桥面，所以桥上最佳时段是 16:00–17:30，日落请在 Sunset Town 海滩观赏。</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "🕖",
     "nhan": "上桥时间",
     "gia_tri": "07:00–17:30 · 20:15 后"
    },
    {
     "icon": "📸",
     "nhan": "桥上最佳时段",
     "gia_tri": "16:00–17:30"
    },
    {
     "icon": "📏",
     "nhan": "儿童",
     "gia_tri": "1 米以下免费"
    },
    {
     "icon": "🎁",
     "nhan": "演出门票附赠",
     "gia_tri": "Symphony of the Sea 门票已含接吻桥门票"
    }
   ],
   "field_rtvtq_nhan_nl": "每位游客（身高 1 米及以上）",
   "field_rtvtq_ghi_chu_gia": "成人与 1 米及以上儿童同价；1 米以下免费",
   "field_rtvtq_goi": [
    {
     "ten_goi": "07:00至17:30前，或20:15后入场",
     "goc": "Tham quan từ 07:00 đến trước 17:30 hoặc sau 20:15",
     "tieu_de": "富国岛接吻桥（Kiss Bridge）门票",
     "nhan": "统一价 100,000 越南盾",
     "mo_ta": "Sunset Town 接吻桥门票，07:00 至 17:30 前或 20:15 后入场。",
     "bao_gom": "<ul>\n<li>所选日期的接吻桥（Kiss Bridge）门票</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>前往 Sunset Town 的交通</li>\n<li>餐饮及其他个人消费</li>\n</ul>",
     "cach_dung": "<ul>\n<li>付款后通过电子邮件接收二维码</li>\n<li>07:00 至 17:30 前上桥，或 20:15 起从北侧入口上桥</li>\n<li>普通门票游客 17:30 会被请离桥面：建议 16:00 左右上桥，在 Sunset Town 海滩看日落</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "价格依据 Sun World – Sunset Town 价目表，自 08/11/2026 起适用。",
   "field_rtvtq_faq": [
    {
     "hoi": "富国岛接吻桥门票多少钱？",
     "dap": "接吻桥（Kiss Bridge）门票每人 100,000 越南盾，成人与儿童同价，身高 1 米以下儿童免费（Sun World 价目表，自 08/11/2026 起）。"
    },
    {
     "hoi": "富国岛接吻桥几点开放？",
     "dap": "接吻桥 07:00 至 17:30 前接待游客，17:30–20:15 暂停，20:15 起从北侧入口重新开放。21:45 至 23:00 可从桥的两端上桥。"
    },
    {
     "hoi": "可以站在接吻桥上看日落吗？",
     "dap": "普通门票不行：游客 17:30 会被请离桥面。建议 16:00–17:30 上桥拍照，然后到 Sunset Town 海滩看日落。"
    },
    {
     "hoi": "买了 Symphony of the Sea 门票还需要另买接吻桥门票吗？",
     "dap": "不需要。Symphony of the Sea 演出门票已含接吻桥门票；Kiss of the Sea 双人套票也赠送接吻桥门票。"
    },
    {
     "hoi": "怎么去富国岛接吻桥？",
     "dap": "从 Duong Dong 骑摩托车沿 Bao 路（DT 975）向南行驶约 22 公里到 Sunset Town。Sun World 免费巴士在 Tran Hung Dao 路（Duong Dong）和 Novotel 区域（Bao 路）接客；从 Duong Dong 乘出租车或 Grab 单程约 300,000–500,000 越南盾。"
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>参观时间：</strong>07:00 至 17:30 前；17:30–20:15 暂停接待；20:15 起从接吻桥北侧入口重新开放。</li>\n<li><strong>21:45 至 23:00</strong>可从桥的两端上桥。</li>\n<li><strong>桥上最佳时段：</strong>16:00–17:30；普通门票游客 17:30 会被请离桥面，请在 Sunset Town 海滩看日落。</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>儿童：</strong>身高 1 米以下免费；1 米及以上与成人同价。</li>\n</ul>"
  }
 },
 {
  "id": 68721,
  "fields": {
   "field_rtvtq_the_tieu_de": "Шоу Kiss of the Sea («Поцелуй моря»)",
   "field_rtvtq_thoi_gian": "Вечер",
   "field_rtvtq_the_loai": "Шоу поющих фонтанов, лазеров и фейерверков",
   "field_rtvtq_the_goc": "Вечернее шоу",
   "field_rtvtq_the_nhan": "Финальный фейерверк около 4 минут\nКомбо из 2 билетов — Мост Поцелуев (Kiss Bridge) в подарок",
   "field_rtvtq_the_tick": "21:00–21:30 в Sunset Town, по вторникам выходной",
   "field_rtvtq_tim": "билет шоу Kiss of the Sea Поцелуй моря Kiss The Stars поющие фонтаны фейерверк Sunset Town Фукуок",
   "field_rtvtq_noi_bat": "**Поющие фонтаны, лазеры, огонь и проекции** на фоне ночного моря у Sunset Town.\n**Финальный фейерверк** около 4 минут, снова проводится с 21/06/2026.\n**История о любви и море** на открытой сцене рядом с Мостом Поцелуев (Kiss Bridge).\n**Каждый вечер 21:00–21:30, по вторникам выходной**; лучше прийти до 20:30.\n**Комбо из 2 билетов — билет на Мост Поцелуев (Kiss Bridge) в подарок**.",
   "field_rtvtq_diem_chu": "610 отзывов на Tripadvisor",
   "field_rtvtq_dia_diem": "Sunset Town, An Thoi, юг Фукуока",
   "field_rtvtq_tra_loi": "<p>Билет на Kiss of the Sea («Поцелуй моря») стоит 800 000 VND с человека, дети от 1 м — по цене взрослого, дети ниже 1 м — бесплатно. Шоу идёт каждый вечер, кроме вторника, 21:00–21:30 в Sunset Town (юг Фукуока): поющие фонтаны, лазеры, огонь, проекции и финальный фейерверк около 4 минут. Комбо из 2 билетов стоит 1 600 000 VND, билет на Мост Поцелуев (Kiss Bridge) — в подарок.</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "⏰",
     "nhan": "Время шоу",
     "gia_tri": "21:00–21:30, по вторникам выходной"
    },
    {
     "icon": "🎆",
     "nhan": "Фейерверк",
     "gia_tri": "Около 4 минут в конце шоу"
    },
    {
     "icon": "📏",
     "nhan": "Дети",
     "gia_tri": "Ниже 1 м бесплатно"
    },
    {
     "icon": "🎫",
     "nhan": "QR-билет",
     "gia_tri": "Приходит на e-mail, сканируется на входе"
    }
   ],
   "field_rtvtq_goi": [
    {
     "ten_goi": "Шоу «Поцелуй моря» (Kiss of the Sea)",
     "goc": "Kiss of the sea",
     "tieu_de": "Билет на Kiss of the Sea («Поцелуй моря»)",
     "nhan": "Одиночный билет",
     "mo_ta": "Билет на шоу Kiss of the Sea 21:00–21:30 в Sunset Town, покупается на каждого гостя.",
     "bao_gom": "<ul>\n<li>Билет на шоу Kiss of the Sea в выбранный день</li>\n<li>Сотрудники в зоне шоу подскажут вход для проверки билетов и зону мест</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Трансфер</li>\n<li>Еда, напитки и личные расходы вне программы</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Получите QR-код на e-mail после оплаты</li>\n<li>Приходите до 20:30, чтобы пройти проверку билетов и занять места</li>\n<li>По вторникам шоу нет: выберите другой день</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "Комбо-билет на шоу «Поцелуй моря» (2 билета)",
     "goc": "Vé Combo Kiss Of The Sea (2 vé)",
     "tieu_de": "Комбо Kiss of the Sea («Поцелуй моря») (2 билета)",
     "nhan": "800 000 VND с человека, Мост Поцелуев (Kiss Bridge) в подарок",
     "mo_ta": "Комбо из 2 билетов на Kiss of the Sea за 1 600 000 VND, билет на Мост Поцелуев (Kiss Bridge) в подарок.",
     "bao_gom": "<ul>\n<li>2 билета на шоу Kiss of the Sea</li>\n<li>Билет на Мост Поцелуев (Kiss Bridge)</li>\n<li>Сотрудники в зоне шоу подскажут вход для проверки билетов и зону мест</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Трансфер</li>\n<li>Еда, напитки и личные расходы вне программы</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Получите QR-код на e-mail после оплаты</li>\n<li>Приходите до 20:30, чтобы пройти проверку билетов и занять места</li>\n<li>Билет на Мост Поцелуев (Kiss Bridge) действует с 07:00 до 17:30 или после 20:15</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "Цены по прайс-листу Sun World – Sunset Town, действующему с 08/11/2026.",
   "field_rtvtq_faq": [
    {
     "hoi": "Сколько стоит билет на Kiss of the Sea?",
     "dap": "Билет на Kiss of the Sea («Поцелуй моря») стоит 800 000 VND с человека, дети от 1 м — по цене взрослого, дети ниже 1 м — бесплатно (прайс-лист Sun World с 08/11/2026). Комбо из 2 билетов стоит 1 600 000 VND, билет на Мост Поцелуев (Kiss Bridge) — в подарок."
    },
    {
     "hoi": "Во сколько начинается шоу Kiss of the Sea?",
     "dap": "Kiss of the Sea идёт каждый вечер 21:00–21:30, по вторникам выходной. Приходите до 20:30, чтобы пройти проверку билетов, занять места и выбрать хороший обзор."
    },
    {
     "hoi": "Есть ли фейерверк на шоу Kiss of the Sea?",
     "dap": "Да. С 21/06/2026 шоу Kiss of the Sea заканчивается фейерверком около 4 минут — до нового объявления Sun World."
    },
    {
     "hoi": "Где смотреть шоу Kiss of the Sea?",
     "dap": "Kiss of the Sea проходит в Sunset Town (Thi tran Hoang Hon), на юге Фукуока. Билеты проверяют у входа на трибуну на площади Quang truong Nu Hon; сотрудники подскажут нужный вход и зону мест по типу билета."
    },
    {
     "hoi": "Можно ли посмотреть Symphony of the Sea и Kiss of the Sea в один вечер?",
     "dap": "Да. Symphony of the Sea идёт 19:30–20:05, Kiss of the Sea — 21:00–21:30, оба шоу проходят в Sunset Town."
    },
    {
     "hoi": "Можно ли вернуть деньги за билет Kiss of the Sea при отмене?",
     "dap": "При отмене более чем за 24 часа возвращается 80%; при отмене менее чем за 24 часа до начала шоу, опоздании или неявке деньги не возвращаются. Если шоу переносят из-за плохой погоды, билет можно перенести на другую дату или вернуть 100%."
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>Kiss of the Sea:</strong> 21:00–21:30, по вторникам выходной.</li>\n<li><strong>Фейерверк:</strong> с 21/06/2026 шоу заканчивается фейерверком около 4 минут (до нового объявления).</li>\n<li><strong>Проверка билетов:</strong> приходите до 20:30 ко входу на трибуну, площадь Quang truong Nu Hon (Sunset Town).</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>Дети:</strong> ниже 1 м — бесплатно; от 1 м — по цене взрослого билета.</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>Отмена:</strong> более чем за 24 часа — возврат 80%; менее чем за 24 часа до начала шоу, при опоздании или неявке — без возврата.</li>\n<li><strong>Плохая погода:</strong> шоу могут перенести; билет можно перенести на другую дату или вернуть 100%, если перенос невозможен.</li>\n</ul>"
  }
 },
 {
  "id": 70479,
  "fields": {
   "field_rtvtq_the_tieu_de": "Мост Поцелуев Фукуок (Kiss Bridge)",
   "field_rtvtq_thoi_gian": "07:00–17:30 · после 20:15",
   "field_rtvtq_the_loai": "Мост над морем для фото",
   "field_rtvtq_the_goc": "Символ Sunset Town",
   "field_rtvtq_the_nhan": "Дети ниже 1 м бесплатно\nБилет на шоу Symphony уже включает Мост Поцелуев (Kiss Bridge)",
   "field_rtvtq_the_tick": "Лучшее время на мосту 16:00–17:30",
   "field_rtvtq_tim": "билет Мост Поцелуев Фукуок Kiss Bridge Phu Quoc Sunset Town",
   "field_rtvtq_noi_bat": "**Две половины моста почти касаются, но не соединяются**: между ними 50 см. Мост спроектировал итальянский архитектор Marco Casamonti по мотивам легенды о Пастухе и Ткачихе (Ngưu Lang – Chức Nữ).\n**Лучшее время для фото на мосту: 16:00–17:30.**\n**Закат смотрите с пляжа Sunset Town**: с обычным билетом гостей просят покинуть мост в 17:30.\n**Вечером мост снова открыт с 20:15**; с 21:45 до 23:00 можно зайти с обоих концов моста.\n**Билет на шоу Symphony of the Sea уже включает Мост Поцелуев (Kiss Bridge)**, покупать отдельно не нужно.",
   "field_rtvtq_diem_chu": "610 отзывов на Tripadvisor",
   "field_rtvtq_dia_diem": "Sunset Town (Thi tran Hoang Hon), An Thoi, юг Фукуока",
   "field_rtvtq_tra_loi": "<p>Билет на Мост Поцелуев (Kiss Bridge) на Фукуоке стоит 100 000 VND с человека, цена для взрослых и детей одинаковая, дети ниже 1 м — бесплатно (прайс-лист Sun World с 08/11/2026). Вход на мост — с 07:00 до 17:30 или после 20:15. С обычным билетом гостей просят покинуть мост в 17:30, поэтому лучшее время на мосту — 16:00–17:30, а закат лучше смотреть с пляжа Sunset Town.</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "🕖",
     "nhan": "Вход на мост",
     "gia_tri": "07:00–17:30 · после 20:15"
    },
    {
     "icon": "📸",
     "nhan": "Лучшее время на мосту",
     "gia_tri": "16:00–17:30"
    },
    {
     "icon": "📏",
     "nhan": "Дети",
     "gia_tri": "Ниже 1 м бесплатно"
    },
    {
     "icon": "🎁",
     "nhan": "С билетом на шоу",
     "gia_tri": "Билет Symphony of the Sea уже включает Kiss Bridge"
    }
   ],
   "field_rtvtq_nhan_nl": "Каждый гость (от 1 м)",
   "field_rtvtq_ghi_chu_gia": "Одна цена для взрослых и детей от 1 м; ниже 1 м — бесплатно",
   "field_rtvtq_goi": [
    {
     "ten_goi": "посещение с 07:00 до 17:30 или после 20:15",
     "goc": "Tham quan từ 07:00 đến trước 17:30 hoặc sau 20:15",
     "tieu_de": "Билет на Мост Поцелуев (Kiss Bridge) Фукуок",
     "nhan": "Одна цена 100 000 VND",
     "mo_ta": "Билет на Мост Поцелуев (Kiss Bridge) в Sunset Town, вход с 07:00 до 17:30 или после 20:15.",
     "bao_gom": "<ul>\n<li>Билет на Мост Поцелуев (Kiss Bridge) в выбранный день</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>Дорога до Sunset Town</li>\n<li>Еда, напитки и другие личные расходы</li>\n</ul>",
     "cach_dung": "<ul>\n<li>Получите QR-код на e-mail после оплаты</li>\n<li>Вход на мост с 07:00 до 17:30 или с 20:15 через северный вход</li>\n<li>С обычным билетом гостей просят покинуть мост в 17:30: поднимайтесь около 16:00, а закат смотрите с пляжа Sunset Town</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "Цены по прайс-листу Sun World – Sunset Town, действующему с 08/11/2026.",
   "field_rtvtq_faq": [
    {
     "hoi": "Сколько стоит билет на Мост Поцелуев на Фукуоке?",
     "dap": "Билет на Мост Поцелуев (Kiss Bridge) стоит 100 000 VND с человека, цена для взрослых и детей одинаковая, дети ниже 1 м — бесплатно (прайс-лист Sun World с 08/11/2026)."
    },
    {
     "hoi": "Во сколько открывается Мост Поцелуев на Фукуоке?",
     "dap": "Мост Поцелуев (Kiss Bridge) принимает гостей с 07:00 до 17:30, с 17:30 до 20:15 вход закрыт, с 20:15 мост снова открыт через северный вход. С 21:45 до 23:00 на мост можно зайти с обоих концов."
    },
    {
     "hoi": "Можно ли смотреть закат с Моста Поцелуев?",
     "dap": "С обычным билетом нет: в 17:30 гостей просят покинуть мост. Поднимитесь на мост около 16:00–17:30, чтобы сделать фото, а закат смотрите с пляжа Sunset Town."
    },
    {
     "hoi": "Нужно ли покупать билет на Мост Поцелуев, если есть билет на Symphony of the Sea?",
     "dap": "Нет. Билет на шоу Symphony of the Sea уже включает Мост Поцелуев (Kiss Bridge); комбо из 2 билетов на Kiss of the Sea тоже даёт билет на мост в подарок."
    },
    {
     "hoi": "Как добраться до Моста Поцелуев на Фукуоке?",
     "dap": "Из Duong Dong на мотобайке — по дороге Bao (DT 975) на юг около 22 км до Sunset Town. Бесплатный автобус Sun World забирает гостей на улице Tran Hung Dao (Duong Dong) и у Novotel (дорога Bao); такси или Grab из Duong Dong — около 300 000–500 000 VND за поездку."
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>Часы посещения:</strong> с 07:00 до 17:30; с 17:30 до 20:15 вход закрыт; с 20:15 мост снова открыт через северный вход.</li>\n<li><strong>С 21:45 до 23:00</strong> на мост можно зайти с обоих концов.</li>\n<li><strong>Лучшее время на мосту:</strong> 16:00–17:30; с обычным билетом гостей просят покинуть мост в 17:30, закат смотрите с пляжа Sunset Town.</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>Дети:</strong> ниже 1 м — бесплатно; от 1 м — по цене взрослого билета.</li>\n</ul>"
  }
 },
 {
  "id": 82067,
  "fields": {
   "field_rtvtq_the_tieu_de": "Kiss of the Sea ショー",
   "field_rtvtq_thoi_gian": "夜",
   "field_rtvtq_the_loai": "噴水・レーザー・花火ショー",
   "field_rtvtq_the_goc": "ナイトショー",
   "field_rtvtq_the_nhan": "フィナーレに約4分間の花火\n2名分コンボはキスブリッジ（Kiss Bridge）入場券付き",
   "field_rtvtq_the_tick": "21:00〜21:30 上演（Sunset Town）、火曜休演",
   "field_rtvtq_tim": "キス・オブ・ザ・シー 噴水ショー 花火 チケット Kiss of the Sea Kiss The Stars Sunset Town",
   "field_rtvtq_noi_bat": "**噴水、レーザー、炎、プロジェクション**：Sunset Town の夜の海を背景に繰り広げられます。\n**フィナーレの花火**は約4分間。21/06/2026から再開されました。\n**愛と海の物語**：キスブリッジ（Kiss Bridge）のそばの屋外ステージで上演されます。\n**毎晩21:00〜21:30、火曜休演**：20:30前の到着がおすすめです。\n**2名分コンボはキスブリッジ入場券付き**。",
   "field_rtvtq_diem_chu": "Tripadvisor 口コミ610件",
   "field_rtvtq_dia_diem": "Sunset Town（An Thoi・フーコック島南部）",
   "field_rtvtq_tra_loi": "<p>Kiss of the Sea のチケットは1人800,000ドンで、身長1 m以上の子どもは大人と同料金、身長1 m未満の子どもは無料です。ショーは火曜を除く毎晩21:00〜21:30に Sunset Town（フーコック島南部）で上演され、噴水、レーザー、炎、プロジェクションを組み合わせ、最後は約4分間の花火で締めくくります。2名分コンボは1,600,000ドンで、キスブリッジ（Kiss Bridge）入場券が付きます。</p>",
   "field_rtvtq_thong_so": [
    {
     "icon": "⏰",
     "nhan": "上演時間",
     "gia_tri": "21:00〜21:30、火曜休演"
    },
    {
     "icon": "🎆",
     "nhan": "花火",
     "gia_tri": "ショーの最後の約4分間"
    },
    {
     "icon": "📏",
     "nhan": "子ども",
     "gia_tri": "身長1 m未満は無料"
    },
    {
     "icon": "🎫",
     "nhan": "QRチケット",
     "gia_tri": "メールで受け取り、ゲートでスキャン"
    }
   ],
   "field_rtvtq_goi": [
    {
     "ten_goi": "キス・オブ・ザ・シー",
     "goc": "Kiss of the sea",
     "tieu_de": "Kiss of the Sea チケット",
     "nhan": "1名分",
     "mo_ta": "Sunset Town で21:00〜21:30に上演される Kiss of the Sea の観覧チケット。1人ずつ購入できます。",
     "bao_gom": "<ul>\n<li>選んだ日の Kiss of the Sea 観覧チケット</li>\n<li>ショー会場のスタッフによる入場ゲートと座席エリアの案内</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>送迎</li>\n<li>プログラム外の飲食、個人的な費用</li>\n</ul>",
     "cach_dung": "<ul>\n<li>お支払い後、QRコードをメールで受け取ります</li>\n<li>チケット確認と着席のため20:30前にお越しください</li>\n<li>火曜は休演のため、別の日を選んでください</li>\n</ul>",
     "van_hanh": ""
    },
    {
     "ten_goi": "キス・オブ・ザ・シー コンボチケット（2名分）",
     "goc": "Vé Combo Kiss Of The Sea (2 vé)",
     "tieu_de": "Kiss of the Sea コンボ（2名分）",
     "nhan": "1人800,000ドン、キスブリッジ入場券付き",
     "mo_ta": "Kiss of the Sea 観覧チケット2枚のコンボで1,600,000ドン。キスブリッジ（Kiss Bridge）入場券付き。",
     "bao_gom": "<ul>\n<li>Kiss of the Sea 観覧チケット2枚</li>\n<li>キスブリッジ（Kiss Bridge）入場券</li>\n<li>ショー会場のスタッフによる入場ゲートと座席エリアの案内</li>\n</ul>",
     "khong_bao_gom": "<ul>\n<li>送迎</li>\n<li>プログラム外の飲食、個人的な費用</li>\n</ul>",
     "cach_dung": "<ul>\n<li>お支払い後、QRコードをメールで受け取ります</li>\n<li>チケット確認と着席のため20:30前にお越しください</li>\n<li>キスブリッジ入場券は07:00から17:30前まで、または20:15以降に使えます</li>\n</ul>",
     "van_hanh": ""
    }
   ],
   "field_rtvtq_goi_nguon": "料金は Sun World – Sunset Town 料金表（08/11/2026から適用）によります。",
   "field_rtvtq_faq": [
    {
     "hoi": "Kiss of the Sea のチケットはいくらですか？",
     "dap": "Kiss of the Sea のチケットは1人800,000ドンで、身長1 m以上の子どもは大人と同料金、身長1 m未満の子どもは無料です（Sun World 料金表、08/11/2026から）。2名分コンボは1,600,000ドンで、キスブリッジ（Kiss Bridge）入場券が付きます。"
    },
    {
     "hoi": "Kiss of the Sea は何時に上演されますか？",
     "dap": "Kiss of the Sea は毎晩21:00〜21:30に上演され、火曜は休演です。チケット確認、着席、良い席選びのため20:30前の到着がおすすめです。"
    },
    {
     "hoi": "Kiss of the Sea で花火は上がりますか？",
     "dap": "はい。21/06/2026から、Kiss of the Sea は約4分間の花火でフィナーレを迎えます。Sun World から新たな告知があるまで適用されます。"
    },
    {
     "hoi": "Kiss of the Sea はどこで観られますか？",
     "dap": "Kiss of the Sea はフーコック島南部の Sunset Town で上演されます。チケット確認は Kiss Square（Quang truong Nu Hon）の観覧席ゲートで行い、スタッフがチケットの種類に応じたゲートと座席エリアを案内します。"
    },
    {
     "hoi": "Symphony of the Sea と Kiss of the Sea を同じ夜に両方観られますか？",
     "dap": "観られます。Symphony of the Sea は19:30〜20:05、Kiss of the Sea は21:00〜21:30に、どちらも Sunset Town で上演されます。"
    },
    {
     "hoi": "Kiss of the Sea のチケットをキャンセルすると返金されますか？",
     "dap": "24時間前までのキャンセルは80%返金されます。上演24時間前を切ってからのキャンセル、遅刻、不参加は返金されません。悪天候でショーが延期された場合は、観覧日の変更または100%返金となります。"
    }
   ],
   "field_rtvtq_vh_gio": "<ul>\n<li><strong>Kiss of the Sea：</strong>21:00〜21:30、火曜休演。</li>\n<li><strong>花火：</strong>21/06/2026から、ショーのフィナーレに約4分間の花火（新たな告知があるまで）。</li>\n<li><strong>チケット確認：</strong>20:30前に Kiss Square（Quang truong Nu Hon、Sunset Town）の観覧席ゲートへお越しください。</li>\n</ul>",
   "field_rtvtq_vh_tre_em": "<ul>\n<li><strong>子ども：</strong>身長1 m未満は無料、1 m以上は大人と同料金。</li>\n</ul>",
   "field_rtvtq_vh_hoan_huy": "<ul>\n<li><strong>キャンセル：</strong>24時間前までのキャンセルは80%返金。上演24時間前を切ってからのキャンセル、遅刻、不参加は返金なし。</li>\n<li><strong>悪天候：</strong>ショーが延期になる場合があります。観覧日の変更、または振替できない場合は100%返金。</li>\n</ul>"
  }
 }
]
RTVTQ
	, true );
	$log    = array();
	foreach ( $data as $muc ) {
		$pid = (int) $muc['id'];
		if ( ! get_post( $pid ) ) {
			$log[] = 'KHÔNG THẤY bài ' . $pid;
			continue;
		}
		foreach ( $muc['fields'] as $key => $val ) {
			$ngan = str_replace( 'field_rtvtq_', '', $key );
			if ( $chi && ! in_array( (string) $pid, $chi, true ) && ! in_array( $pid . ':' . $ngan, $chi, true ) ) {
				continue;
			}
			$cu = get_field( $key, $pid, false );
			if ( ! $ghi_de && ! empty( $cu ) ) {
				$log[] = $pid . ' · ' . $key . ': giữ nguyên (đã có)';
				continue;
			}
			update_field( $key, $val, $pid );
			$log[] = $pid . ' · ' . $key . ': đã ghi';
		}
	}
	wp_die( '<h1>Nạp nội dung vé tham quan</h1><pre>' . esc_html( implode( "\n", $log ) ) . '</pre>', 'Rooty · Nạp nội dung vé', array( 'response' => 200 ) );
} );

/* ---------- Bật / tắt giao diện mới hàng loạt (quản trị viên) ----------
 * /wp-admin/?rooty_vtq_bat=558,30620,286 → bật «Dùng giao diện vé mới» + xoá cache WP Rocket từng trang; thêm &tat=1 để tắt. */
add_action( 'admin_init', function () {
	if ( empty( $_GET['rooty_vtq_bat'] ) || ! current_user_can( 'manage_options' ) || ! function_exists( 'update_field' ) ) {
		return;
	}
	$bat = empty( $_GET['tat'] ) ? 1 : 0;
	$log = array();
	foreach ( array_filter( array_map( 'intval', explode( ',', sanitize_text_field( wp_unslash( $_GET['rooty_vtq_bat'] ) ) ) ) ) as $id ) {
		$loai = get_post_type( $id );
		if ( ! in_array( $loai, array( 'product', 'page' ), true ) ) {
			$log[] = $id . ': không phải sản phẩm / trang';
			continue;
		}
		update_field( 'product' === $loai ? 'field_rtvtq_bat_moi' : 'field_rtvtq_dm_bat_moi', $bat, $id );
		if ( function_exists( 'rocket_clean_post' ) ) {
			rocket_clean_post( $id );
		}
		$log[] = $id . ' · ' . get_the_title( $id ) . ': ' . ( $bat ? 'đã BẬT' : 'đã TẮT' ) . ' + xoá cache';
	}
	wp_die( '<h1>Giao diện vé mới</h1><pre>' . esc_html( implode( "\n", $log ) ) . '</pre>', 'Rooty · Bật giao diện vé', array( 'response' => 200 ) );
} );
