/* ===================================================================================================
 * Rooty · «Combo du lịch Phú Quốc» giao diện mới — snippet riêng (không dùng chung snippet tour trọn gói / tour trong ngày / vé / tour đoàn / dịch vụ).
 * - Giao diện: bản local đã duyệt (reports/trang-moi-local/combo-du-lich-phu-quoc/), bố cục theo mẫu webrootytripcom.netlify.app/combo-du-lich-phu-quoc/
 *   (#combo-catalog, #combo-detail). Header / footer của theme (get_header / get_footer); bỏ thanh 4 tab, phần tour trọn gói của mẫu.
 * - Trang danh mục: page 293 /combo-du-lich-phu-quoc/ và 2 trang con /3n2d/ (page 16205), /4n3d/ (page 16207) — giữ nguyên URL;
 *   chỉ phần «Danh mục combo»; trang con lọc sẵn theo số đêm. Bấm thẻ combo mở trang sản phẩm thật.
 * - Trang chi tiết: 12 combo có sẵn (so slug, rooty_cb_slugs) + sản phẩm bật ô «Thuộc trang Combo giao diện mới» (rt_cb_moi; combo mới tạo trong
 *   danh mục Combo tự bật, chị Hân 30/12/2026) — phần «Chi tiết combo» của mẫu với đúng combo đó.
 * - Lịch trình / khách sạn / số đêm của từng combo nhập ở khung «Rooty · Chi tiết combo (giao diện mới)» (rt_cb_lt, rt_cb_ks, rt_cb_dem);
 *   lịch trình trống → điền sẵn lịch trình đang hiện của bản mẫu (rooty_cb_ngay_mau).
 * - URL / title / canonical / schema giữ của Rank Math (snippet không chèn schema). H1 danh mục mặc định = H1 đang chạy của từng URL.
 * - Dữ liệu: bản local (tron-goi.json) làm mặc định; tên, giá, link, ảnh lấy từ sản phẩm WooCommerce đang bán (window.RT_CB_SP).
 *   Giá trẻ em, đổi khách sạn / số đêm, vé máy bay / tàu / phà, vé vui chơi mua kèm: Rooty báo giá (không cộng vào tổng).
 * - Đặt combo = gửi yêu cầu qua Contact Form 7 #83196 (form ẩn, cùng hộp thư + Turnstile), chưa phải xác nhận — Rooty gọi / Zalo báo giá.
 * - Bật cho khách: ô «Bật giao diện mới cho khách» (rt_cb_bat) ở page 293 (áp cho cả /3n2d/, /4n3d/) và ở từng sản phẩm combo.
 *   Chưa bật: người có quyền sửa xem thử ?giao_dien=moi (noindex). ?giao_dien=cu: giao diện cũ.
 * =================================================================================================== */

if ( ! defined( 'ROOTY_CB_TRANG' ) ) {
	define( 'ROOTY_CB_TRANG', 293 ); // /combo-du-lich-phu-quoc/ (kiểm 29/12/2026: body page-id-293, shortlink ?p=293)
}
if ( ! defined( 'ROOTY_CB_3N2D' ) ) {
	define( 'ROOTY_CB_3N2D', 16205 ); // /combo-du-lich-phu-quoc/3n2d/ (trang con của 293)
}
if ( ! defined( 'ROOTY_CB_4N3D' ) ) {
	define( 'ROOTY_CB_4N3D', 16207 ); // /combo-du-lich-phu-quoc/4n3d/ (trang con của 293)
}
if ( ! defined( 'ROOTY_CB_CF7' ) ) {
	define( 'ROOTY_CB_CF7', 83196 );
}

/** Slug 12 sản phẩm combo (D.tron_goi.combos của bản local). */
function rooty_cb_slugs() {
	return array( 'combo-phu-quoc-3n2d-4-sao-wyndham-graden', 'combo-phu-quoc-3n2d-tai-dia-trung-hai', 'combo-phu-quoc-4n3d-o-wyndham-garden', 'combo-vinpearl-phu-quoc-2n1d', 'du-lich-phu-quoc-2-ngay-1-dem', 'du-lich-phu-quoc-3-ngay-2-dem-tu-tuc-2025', 'can-ho-hillside-phu-quoc', 'combo-du-lich-phu-quoc-tu-tuc', 'combo-3n2d-vinpearl-resort-spa-buffet-3-bua', 'tour-phu-quoc-3-ngay-2-dem-o-vinpearl', 'combo-du-lich-phu-quoc-3n2d-tu-tuc-gia-tot', 'du-lich-phu-quoc-tu-tuc' );
}

/** Lịch trình đang hiện của 12 combo bản mẫu (theo slug) — điền sẵn ô «Lịch trình» khi còn trống. */
function rooty_cb_ngay_mau() {
	static $d = null;
	if ( null === $d ) {
		$d = json_decode( <<<'RTCBNGAY'
{"combo-phu-quoc-3n2d-4-sao-wyndham-graden": [], "combo-phu-quoc-3n2d-tai-dia-trung-hai": [{"title": "Ngày 1: ĐẾN PHÚ QUỐC – NHẬN PHÒNG KHÁCH SẠN – THƯỞNG THỨC BỮA TỐI & SHOW SYMPHONY OF THE SEA (Xe đón sân bay, bữa tối)", "lines": ["Sáng – Chiều: Đến Phú Quốc & nhận phòng khách sạn", "Quý khách bay đến Phú Quốc theo khung giờ đã đặt.", "Xe đón tại sân bay và đưa về khách sạn khu Địa Trung Hải (Sunset Town) – khu nghỉ dưỡng mang phong cách châu Âu rực rỡ sắc màu.", "Làm thủ tục nhận phòng khách sạn , nghỉ ngơi tự do và thư giãn sau chuyến bay.", "Tối: Dùng bữa & thưởng thức show nghệ thuật đặc sắc", "Quý khách di chuyển bằng xe điện nội khu đến nhà hàng Sun Bavaria , dùng bữa tối sang trọng trong không gian ấm cúng.", "Sau bữa tối, thưởng thức show “ Symphony Of The Sea ” – màn trình diễn ánh sáng, âm thanh và nước hoành tráng tái hiện vẻ đẹp của biển trời Phú Quốc.", "Kết thúc chương trình, quý khách tự do khám phá phố Địa Trung Hải về đêm hoặc quay về khách sạn nghỉ ngơi."]}, {"title": "Ngày 2: TOUR CANO 3 ĐẢO – KHÁM PHÁ NAM ĐẢO, LẶN NGẮM SAN HÔ & TẮM BIỂN (Xe đưa đón, ăn trưa)", "lines": ["Sáng: Khởi hành khám phá Nam Đảo", "Sau bữa sáng tại khách sạn, xe đón quý khách khởi hành đến Cảng An Thới .", "Bắt đầu hành trình tham quan 3 hòn đảo đẹp nhất phía Nam Phú Quốc bằng cano cao tốc hiện đại.", "Các điểm tham quan nổi bật (linh động theo thời tiết):", "Hòn Mây Rút Ngoài / Mây Rút Trong: check-in, tắm biển, chụp ảnh cùng flycam.", "Hòn Gầm Ghì: lặn ngắm san hô tự nhiên – tận hưởng làn nước trong xanh, được trang bị đầy đủ áo phao, kính và ống thở.", "Hòn Móng Tay: nghỉ ngơi, tắm biển và tận hưởng khung cảnh yên bình giữa biển trời bao la.", "Trưa: Thưởng thức bữa ăn trên đảo", "Dùng bữa trưa tươi ngon tại đảo.", "Thư giãn, nghỉ ngơi và tự do chụp ảnh check-in.", "Chiều: Trở về khách sạn nghỉ ngơi", "Cano đưa quý khách quay lại đất liền, xe đón về khách sạn.", "Tự do tắm biển, nghỉ ngơi hoặc khám phá khu Địa Trung Hải rực rỡ về đêm."]}, {"title": "Ngày 3: TRẢI NGHIỆM CÁP TREO HÒN THƠM – CÔNG VIÊN AQUATOPIA – TIỄN SÂN BAY (Ăn sáng, xe tiễn sân bay)", "lines": ["Sáng – Trưa: Khám phá Hòn Thơm", "Sau bữa sáng tại khách sạn, quý khách tự túc di chuyển bằng xe điện nội khu đến Ga An Thới để bắt đầu hành trình trải nghiệm cáp treo Hòn Thơm 2 chiều – tuyến cáp treo vượt biển dài nhất thế giới.", "Từ cabin, du khách sẽ chiêm ngưỡng toàn cảnh quần đảo An Thới với làn nước xanh ngọc và những hòn đảo nhỏ xinh giữa đại dương.", "Đến Hòn Thơm, quý khách có thể:", "Vui chơi tại công viên nước Aquatopia – khu giải trí hiện đại với hơn 20 trò chơi cảm giác mạnh hấp dẫn.", "Tắm biển, dạo chơi, check-in tại bãi biển Hòn Thơm tuyệt đẹp.", "Tự túc dùng bữa trưa tại các nhà hàng ven biển hoặc lựa chọn buffet trưa hải sản phong phú (chi phí riêng).", "Chiều: Tiễn sân bay – Kết thúc hành trình", "Sau khi kết thúc tham quan, quý khách di chuyển về lại khách sạn bằng xe điện nội khu, thu dọn hành lý và làm thủ tục trả phòng .", "Xe đưa ra sân bay Phú Quốc , làm thủ tục chuyến bay chiều.", "Kết thúc chương trình du lịch 3 ngày, Rooty Trip hẹn gặp lại quý khách trong những hành trình sắp tới!"]}], "combo-phu-quoc-4n3d-o-wyndham-garden": [{"title": "Ngày 1: ĐẾN PHÚ QUỐC – NHẬN PHÒNG KHÁCH SẠN WYNDHAM GARDEN GRAND WORLD (Xe đón sân bay, nghỉ đêm tại khách sạn 4★)", "lines": ["Sáng – Chiều: Đến Phú Quốc & nhận phòng khách sạn", "Quý khách đáp chuyến bay đến Phú Quốc, xe đưa đón tại sân bay và di chuyển về khu Grand World – trung tâm du lịch và giải trí sôi động nhất đảo ngọc.", "Làm thủ tục nhận phòng tại khách sạn Wyndham Garden Grand World 4★, nghỉ ngơi trong không gian hiện đại, tiện nghi và thư giãn.", "Tối: Khám phá Grand World – “Thành phố không ngủ”", "Tự do dạo chơi, check-in tại khu phố châu Âu rực rỡ sắc màu, hồ Tình Yêu lãng mạn, và công trình Tre biểu tượng – niềm tự hào của kiến trúc Việt.", "Thưởng thức ẩm thực địa phương đặc sắc tại các nhà hàng trong khu phố, hoặc xem show diễn thực cảnh “Tinh Hoa Việt Nam” (chi phí tự túc).", "Nghỉ đêm tại Wyndham Garden Grand World 4★."]}, {"title": "NGÀY 2: VINWONDERS PHÚ QUỐC – KHÁM PHÁ THẾ GIỚI GIẢI TRÍ ĐẲNG CẤP (Ăn sáng buffet, ăn trưa buffet tại VinWonders)", "lines": ["Sáng – Trưa: Trải nghiệm VinWonders Phú Quốc", "Dùng bữa sáng buffet tại khách sạn , thưởng thức thực đơn phong phú và nạp năng lượng cho một ngày tràn đầy hứng khởi.", "Xe bus điện nội khu miễn phí đón khách di chuyển đến VinWonders Phú Quốc – công viên chủ đề lớn nhất Việt Nam , nơi hội tụ hàng trăm trò chơi, show diễn và công trình giải trí đẳng cấp thế giới.", "Tại đây, quý khách sẽ được khám phá:", "Thế giới Phiêu Lưu: thử thách bản thân với các trò cảm giác mạnh hiện đại.", "Thế giới Lốc Xoáy: công viên nước sôi động, với những đường trượt xoắn cực đã.", "Cung điện Hải Vương: thủy cung lớn nhất Đông Nam Á, chiêm ngưỡng hàng nghìn loài sinh vật biển độc đáo.", "Dùng bữa trưa buffet tại VinWonders , thưởng thức ẩm thực đa dạng trong không gian sang trọng, tiện nghi.", "Chiều – Tối: Nghỉ dưỡng & Tự do khám phá Grand World", "Quay về khách sạn Wyndham Garden Grand World 4★, thư giãn tại hồ bơi siêu rộng hoặc công viên nước mini trong khuôn viên.", "Buổi tối: Tự do dạo chơi, chụp ảnh và mua sắm tại Grand World – “Thành phố không ngủ”, rực rỡ ánh đèn và nhịp sống sôi động.", "Nghỉ đêm tại Wyndham Garden Grand World 4★."]}, {"title": "NGÀY 3: TOUR CANO 3 ĐẢO – HÒN MÂY RÚT – HÒN GẦM GHÌ – HÒN MÓNG TAY (Ăn sáng, ăn trưa – tour ghép có xe đưa đón)", "lines": ["Sáng: Khám phá 3 đảo Nam Phú Quốc bằng cano", "Dùng bữa sáng tại khách sạn và chuẩn bị cho hành trình khám phá biển đảo Phú Quốc.", "Xe đón quý khách tại khách sạn hoặc điểm hẹn trung tâm Dương Đông, sau đó di chuyển đến cảng An Thới. Trên đường đi, đoàn có thể ghé tham quan và mua sắm đặc sản Ngọc Trai Phú Quốc.", "Đến cảng, quý khách lên cano cao tốc bắt đầu hành trình tham quan các điểm nổi bật:", "Công viên san hô: Trải nghiệm đi bộ dưới đáy biển (Sea Walker) để khám phá thế giới đại dương đầy màu sắc và những rạn san hô tuyệt đẹp. (Chi phí tự túc).", "Hòn Mây Rút Ngoài hoặc Hòn Móng Tay: (Tùy điều kiện thời tiết) Tự do tắm biển, thư giãn trên bãi cát trắng, chụp ảnh check-in, flycam và trải nghiệm chụp ảnh SUP giữa khung cảnh thiên nhiên hoang sơ.", "Trưa – Chiều: Dùng bữa trưa & lặn ngắm san hô", "Quý khách dùng bữa trưa tại nhà hàng trên đảo và nghỉ ngơi.", "Tiếp tục hành trình tham quan:", "Hòn Mây Rút Trong: Tự do tham quan, thư giãn và chụp ảnh tại một trong những hòn đảo đẹp nhất Nam Phú Quốc.", "Hòn Gầm Ghì (Hòn Rơi): Trải nghiệm lặn ngắm san hô tự nhiên với làn nước trong xanh cùng hệ sinh thái san hô đa dạng ở độ sâu từ 1m – 3m.", "Khoảng 15:00 , cano đưa đoàn trở về cảng An Thới. Xe đón quý khách về lại khách sạn, kết thúc chương trình khám phá 3 đảo Nam Phú Quốc đầy hấp dẫn."]}, {"title": "NGÀY 4: TRẢI NGHIỆM CÁP TREO HÒN THƠM – KẾT THÚC HÀNH TRÌNH (Ăn sáng, xe tiễn sân bay)", "lines": ["Sáng: Cáp treo Hòn Thơm – Thiên đường giải trí giữa biển xanh", "Dùng bữa sáng tại khách sạn, sau đó làm thủ tục trả phòng.", "Xe đón quý khách đến ga cáp treo An Thới, bắt đầu hành trình trên tuyến cáp treo vượt biển dài nhất thế giới, chiêm ngưỡng toàn cảnh quần đảo An Thới tuyệt đẹp từ trên cao.", "Tại đảo Hòn Thơm, quý khách có thể:", "Thỏa sức vui chơi tại công viên nước Aquatopia, trải nghiệm hàng chục trò chơi hiện đại, cảm giác mạnh hấp dẫn.", "Tắm biển, thư giãn và check-in tại các bãi tắm thiên đường với làn nước trong xanh và cát trắng mịn.", "Tự túc dùng bữa trưa buffet hoặc lựa chọn nhà hàng nội khu với menu hải sản phong phú.", "Chiều: Tiễn sân bay & kết thúc hành trình", "Xe đón quý khách trở lại trung tâm và di chuyển ra sân bay Phú Quốc.", "Kết thúc hành trình 4 ngày 3 đêm đáng nhớ, Rooty Trip chào tạm biệt và hẹn gặp lại quý khách trong những chuyến đi sắp tới!"]}], "combo-vinpearl-phu-quoc-2n1d": [{"title": "NGÀY 1: VUI CHƠI VINWONDER + THAM QUAN GRAND WORLD THÀNH PHỐ KHÔNG NGỦ (Bao gồm: ăn trưa + ăn tối)", "lines": ["🚐 Xe đón Quý khách tại sân bay hoặc bến tàu , bắt đầu hành trình khám phá những điểm đến nổi bật phía Bắc đảo Phú Quốc.", "Tham quan VinWonders Phú Quốc – công viên chủ đề quy mô hàng đầu Việt Nam. Hướng dẫn viên đón đoàn tại cổng và đồng hành suốt hành trình.", "🌟 Trải nghiệm các phân khu đặc sắc:", "Khu cảm giác mạnh dành cho tín đồ mạo hiểm", "Công viên nước sôi động , giải nhiệt giữa thiên nhiên", "Lâu đài trung tâm, khu cổ tích huyền bí, làng Viking độc đáo", "Cung điện Hải Vương – một trong những thủy cung lớn nhất thế giới, nơi chiêm ngưỡng nàng tiên cá biểu diễn dưới làn nước xanh", "Dùng bữa trưa tại nhà hàng trong khuôn viên VinWonders.", "🌆 Buổi chiều, di chuyển đến Grand World – Thành phố không ngủ, với kiến trúc lãng mạn mang phong cách Ý cổ điển.", "Chiêm ngưỡng show nhạc nước “ Sắc Màu Ánh Sáng “, kết hợp âm thanh, ánh sáng và công nghệ hiện đại, tạo nên màn trình diễn mãn nhãn giữa lòng Grand World.", "🍜 Thưởng thức bún quậy Kiến Xây – món đặc sản độc đáo không thể bỏ qua khi đến Phú Quốc.", "22h00: Về khách sạn, nhận phòng và nghỉ ngơi."]}, {"title": "NGÀY 2: TỰ TÚC LỊCH TRÌNH VÀ CHECK OUT Khách Sạn (ĂN SÁNG)", "lines": ["Quý khách dùng bữa sáng tại khách sạn và tận hưởng buổi sáng thư giãn giữa không gian yên bình. Sau đó, tự do khám phá Phú Quốc theo lịch trình riêng: dạo biển, mua sắm đặc sản, café ngắm cảnh hoặc ghé thăm các địa điểm gần khách sạn. 📌 Làm thủ tục check-out khách sạn trước giờ trả phòng ( thông thường 11h30 – 12h00 ). Kết thúc hành trình. Hẹn gặp lại Quý khách trong những chuyến đi tiếp theo!"]}], "du-lich-phu-quoc-2-ngay-1-dem": [], "du-lich-phu-quoc-3-ngay-2-dem-tu-tuc-2025": [], "can-ho-hillside-phu-quoc": [], "combo-du-lich-phu-quoc-tu-tuc": [{"title": "Ngày 1 – Khởi động hành trình, vui chơi VinWonders", "lines": ["🚌 Đến Phú Quốc – về khách sạn Vin sang trọng bằng xe buýt miễn phí Khám phá VinWonders – công viên giải trí lớn nhất Việt Nam Tối check-in Grand World – thành phố không ngủ lung linh"]}, {"title": "Ngày 2 – Tour Cano 3 đảo & sống ảo cực chất", "lines": ["Chinh phục Tour Cano 3 đảo : lặn ngắm san hô, tắm biển, check-in cực chill Thưởng thức bữa trưa hải sản tươi ngon 🎁 Tặng kèm chụp hình sống ảo & combo miễn phí : nước uống, áo phao, kính lặn, bảo hiểm du lịch"]}, {"title": "Ngày 3 – Vinpearl Safari & tạm biệt đảo ngọc", "lines": ["Ăn sáng , làm thủ tục check-out khách sạn Gặp gỡ muôn loài tại Vinpearl Safari – vườn thú bán hoang dã lớn nhất Việt Nam Xe đưa ra sân bay/ bến tàu – kết thúc hành trình tuyệt vời"]}], "combo-3n2d-vinpearl-resort-spa-buffet-3-bua": [{"title": "✈️ Ngày 1: Check-in & Khám phá VinWonders Phú Quốc", "lines": ["Xe VinBus đón tại sân bay/bến tàu, đưa về khách sạn gửi hành lý/nhận phòng.", "Ăn buffet trưa tại khách sạn.", "Buổi chiều: Di chuyển đến VinWonders – công viên giải trí lớn nhất Việt Nam với hàng trăm trò chơi đẳng cấp quốc tế. Trải nghiệm: Cung điện Hải Vương – top 5 thủy cung lớn nhất thế giới.", "Khu phiêu lưu – cảm giác mạnh với tàu lượn, tháp rơi tự do.", "Công viên nước, thế giới cổ tích, làng bí mật.", "Ăn buffet tối tại khách sạn.", "Buổi tối tự do dạo biển hoặc thưởng thức cocktail tại bar."]}, {"title": "🐯 Ngày 2: Gặp gỡ thiên nhiên tại Vinpearl Safari", "lines": ["Ăn buffet sáng tại khách sạn.", "Xe VinBus đưa đến Vinpearl Safari – công viên bán hoang dã đầu tiên tại Việt Nam: Trải nghiệm xe chuyên dụng “Safari bus” ngắm nhìn sư tử, hổ, tê giác, hươu cao cổ…", "Xem show diễn chim đặc sắc và show biểu diễn thú cưng.", "Tham gia hoạt động cho voi, hươu cao cổ ăn.", "Ăn buffet trưa tại khách sạn.", "Buổi chiều: Tự do nghỉ dưỡng tại resort, tắm biển, hồ bơi hoặc tận hưởng spa.", "Ăn buffet tối tại khách sạn."]}, {"title": "🌅 Ngày 3: Tự do & Tạm biệt đảo ngọc", "lines": ["Ăn buffet sáng tại khách sạn.", "Tự do vui chơi, chụp hình, mua sắm đặc sản hoặc đăng ký thêm tour cano 3 đảo (Hòn Móng Tay – Hòn Gầm Ghì – Hòn Mây Rút).", "Làm thủ tục trả phòng. Xe VinBus đưa ra sân bay/bến tàu.", "Kết thúc kỳ nghỉ 3N2Đ tại Vinpearl Phú Quốc."]}], "tour-phu-quoc-3-ngay-2-dem-o-vinpearl": [{"title": "TOUR PHÚ QUỐC 3N2D Ở VIN BAO GỒM", "lines": ["Tour Phú Quốc 3N2D ở Vin của Rooty Trip bao gồm:", "1 đêm nghỉ dưỡng tại khách sạn VinHolidays Fiesta và 1 đêm tại Thị Trấn Hoàng Hôn", "2 bữa sáng tại các khách sạn", "2 bữa trưa đi kèm trong tour", "1 ngày trải nghiệm tour cano 3 đảo và 1 ngày khám phá Nam đảo", "Xe đón và tiễn sân bay", "Tour Phú Quốc 3N2D ở Vinpearl của Rooty Trip tặng đến hơn 1.000.000đ bao gồm:", "Vé vui chơi không giới hạn VinWonders Phú Quốc trị giá 950.000đ (vào cổng 1 lần)", "Vé tham quan Cầu Hôn Kiss Bridge trị giá 100.000đ", "Tour không bao gồm:", "Vé máy bay, vé tàu cao tốc", "Vé xem show hay các phát sinh ngoài chương trình tour"]}, {"title": "LỊCH TRÌNH TOUR PHÚ QUỐC 3N2D Ở VIN", "lines": ["Lịch trình Tour Phú Quốc 3N2D ở Vinpearl của Rooty Trip như sau:", "– Xe đón bạn tại sân bay", "– Check-in nhận phòng khách sạn VinHolidays Fiesta . Thỏa sức sử dụng các tiện ích khách sạn miễn phí như hồ bơi ngoài trời, xe điện,…", "Khách sạn VinHolidays Fiesta được thiết kế trang nhã, sang trọng", "– Di chuyển bằng xe buýt điện của khách sạn sang VinWonders Phú Quốc . Tự do khám phá công viên chủ đề lớn nhất Việt Nam, hàng đầu Đông Nam Á với nhiều trải nghiệm thú vị như:", "Đại lộ châu Âu với vạn góc sống ảo và mini show vui nhộn.", "Cung Điện Hải Vương mô hình rùa lớn nhất thế giới. Chiêm ngưỡng mái nhà chung của hàng ngàn sinh vật biển đầy sắc màu với 5 thế giới đại dương đầy sống động:", "Thế giới lạnh giá của gia đình chim cánh cụt", "Thế giới cá sắc màu, khám phá gần 18.000 sinh vật biển, có cả những loài cá quý hiếm trong sách đỏ như cá Hải Tượng ở sông Amazon, cá Vồ Cờ ở sông Mekong.", "Thế giới cá khổng lồ, tận mắt ngắm nhìn đại dương kỳ vĩ qua tấm kính Acrylic trong suốt, khổng lồ rộng tới 200m2.", "Thế giới cá mập – địa bàn của những “hung thần biển cả”. Hứa hẹn thỏa mãn đam mê thám hiểm đại dương kỳ thú của bạn.", "Thế giới sứa huyền ảo lung linh với hơn 1400 “vũ công” sứa biểu diễn.", "Chinh phục các trò chơi cảm giác mạnh cực cuốn như Cơn Thịnh Nộ Của Zeus, Đỉnh Obelisk, Đĩa Quay Siêu Tốc, Chiến binh đại bàng, Núi lửa kinh hoàng,…", "Vui chơi không giới hạn tại công viên nước với những đường trượt đầy “thách thức” như Nọc độc mãng xà, Sóng Thần Oahu,…", "Vé vui chơi không giới hạn tại VinWonders Phú Quốc được tặng hoàn toàn trong Tour Phú Quốc 3N2D ở Vin của Rooty Trip .", "Thỏa sức khám phá công viên chủ đề hàng đầu Đông Nam Á VinWonders Phú Quốc", "Bạn có thể ăn trưa gọi món hoặc buffet tại các nhà hàng trong khu VinWonders. Một số nhà hàng được du khách ưa chuộng trong VinWonders Phú Quốc như: Nhà hàng Gateway, nhà hàng Beirut Aladin, hay nhà hàng Deep Sea nằm ngay trong thủy cung để bạn vừa thưởng thức bữa trưa vừa xem show Nàng Tiên Cá,…", "– Chiều tối bạn có thể tự do khám phá thành phố không ngủ Grand World . Di chuyển hết sức dễ dàng vì khách sạn VinHolidays Fiesta nằm ngay trong Grand World.", "– Lấy cảm hứng từ nước Ý xinh đẹp, Grand World được ví như thiên đường vui chơi về đêm của Phú Quốc, với nhiều trải nghiệm không thể bỏ lỡ như:", "Chèo thuyền trên sông Venice, dạo quanh ngắm toàn cảnh thành phố không ngủ thơ mộng.", "Chụp hình sống ảo và chiêm ngưỡng các tác phẩm nghệ thuật độc nhất vô nhị tại Việt Nam như: Huyền Thoại Tre, Công viên nghệ thuật đương đại Urban Park, Bảo Tàng Gấu,…", "Buổi tối bạn ăn uống tự do. Có thể lựa chọn Bún Quậy Kiến Xây – đặc sản Phú Quốc, hay các gian hàng ẩm thực đường phố trong Grand World. Hoặc ăn tối tại một số nhà hàng hải sản địa phương ở Gành Dầu cũng là một gợi ý cho bạn.", "Grand World như một nước Ý thu nhỏ giữa lòng đảo Phú Quốc", "– Kết thúc ngày đầu tiên, bạn về khách sạn nghỉ ngơi, chuẩn bị cho hành trình ngày thứ 2 khám phá Nam đảo cùng Rooty Trip Phú Quốc.", "– Sau khi dùng bữa sáng, bạn check-out khách sạn VinHolidays Fiesta. Xe của Rooty Trip sẽ đón bạn di chuyển xuống Nam đảo Phú Quốc để tham gia Tour cano 3 đảo – một tour “must-have” nhất định phải thử khi du lịch trải nghiệm tại Phú Quốc.", "– Với lịch trình tham quan 3 hòn đảo xinh đẹp nhất Nam đảo gồm: hòn Móng Tay, hòn Mây Rút Trong, hòn Gầm Ghì, bạn sẽ được:", "Chụp hình không giới hạn với máy cơ, quay video flycam, khoe dáng cực cháy với bikini bên ván sup.", "Tham gia các trò chơi thể thao nước như lái moto nước, dù lượn, phao chuối,… (Chi phí tự túc)", "Thưởng thức bữa trưa tại nhà hàng trên đảo với menu đa dạng hải sản, trái cây và nước uống. (Bữa ăn đã bao gồm trong tour)", "Khám phá đáy biển với trang thiết bị lặn đầy đủ như áo phao, kính lặn, ống thở.", "Chụp hình và lặn ngắm san hô thỏa thích trong Tour Cano 3 Đảo của Rooty Trip Phú Quốc", "– Tham quan công viên bảo tồn san hô, ngôi nhà của hơn 300 loài san hô, hải quỳ và sinh vật biển. Khám phá đại dương siêu thực với hoạt động Seawalker (hay còn gọi là Đi bộ dưới đáy biển). (Chi phí tự túc)", "– Buổi chiều, cano sẽ đưa bạn trở về Thị Trấn Hoàng Hôn và check-in tại khách sạn tại khu vực này.", "Nghỉ dưỡng tại các khách sạn ở Thị Trấn Hoàng Hôn để bạn dễ dàng khám phá trọn vẹn nơi này", "– Với vị trí đắc địa tại Thị Trấn Hoàng Hôn (Sunset Town), du khách có thể đễ dàng tham gia vào nhiều hoạt động thú vị và miễn phí như:", "Tham quan Cầu Hôn Phú Quốc Kiss Bridge, tận hưởng hoàng hôn và biển trời Nam đảo bất tận từ tọa độ trên cầu. Vé tham quan Cầu Hôn trị giá 100.000đ/người được tặng kèm trong Tour Phú Quốc 3N2D ở Vin của Rooty Trip.", "Xem màn trình diễn thể thao nước mạo hiểm, nơi các vận động viên chuyên nghiệp so tài điêu luyện trên Jetski và Flyboard. (Show diễn miễn phí hàng ngày)", "Xem show Múa Rối tại sân khấu thủy đình ngay trên bãi biển Sunset Town.", "Dạo chơi ở Chợ đêm sáng tạo VUIFest với nhiều món ăn đường phố đa dạng và các mini show sôi động như Hip Hop, Loảng Xoảng Show,…", "Xem show đa phương tiện đẳng cấp thế giới Nụ Hôn Của Biển Cả Kiss Of The Sea, với sự kết hợp hoàn hảo của âm thanh, ánh sáng và 3 mái vòm phun nước đầy ấn tượng.", "Thưởng thức màn bắn pháo hoa tầm cao kéo dài 7 phút hoàn toàn miễn phí ngay trên bãi biển.", "Chill đêm tại các quán cà phê bar thú vị hoặc quay về khách sạn nghỉ ngơi, thư giãn.", "Lưu ý: Các show diễn ở Thị Trấn Hoàng Hôn (Sunset Town) được vận hành theo chính sách của Sungroup và có thể thay đổi thời gian, giá vé tùy thời điểm. Liên hệ với Rooty Trip để được thông tin chi tiết và mới nhất.", "– Sáng hôm sau, sau khi dùng bữa sáng đã bao gồm trong tour tại khách sạn, bạn có thể tranh thủ đi chụp hình tại các điểm sống ảo thú vị trong Thị Trấn Hoàng Hôn như Tháp Bút Chì, Đấu Trường La Mã, Thang Rồng, Tháp Đồng Hồ,… Sau đó xe của Rooty Trip sẽ đón bạn đi tham quan một số điểm đến nổi tiếng nhất phía Nam đảo Phú Quốc như:", "Chùa Hộ Quốc: Ngôi chùa lớn nhất Phú Quốc với vị trí vô cùng đặc biệt khi tựa lưng vào núi, phía trước hướng ra biển lớn.", "Bãi Sao: Được mệnh danh là nàng thơ của Phú Quốc với bãi cát mịn, biển xanh, ít sóng và đá ngầm. Tắm biển, chụp hình hay tham gia các trò thể thao nước tại đây là vô cùng hấp dẫn. (Chi phí phát sinh tự túc).", "Ăn trưa tại nhà hàng trên bãi biển tại Bãi Sao với menu gia đình đa dạng, không gian thoáng mát, phục vụ chu đáo. (Bữa ăn đã bao gồm trong tour)", "– Buổi chiều, xe của Rooty Trip sẽ tiễn bạn ra sân bay. Kết thúc hành trình khám phá trọn vẹn Bắc và Nam đảo với Tour Phú Quốc 3N2D ở Vin của Rooty Trip.", "Nam đảo đẹp bình yên với nhiều điểm đến lý tưởng", "Lưu ý: Lịch trình có thể thay đổi nhằm đảm bảo trải nghiệm tối ưu cho du khách."]}, {"title": "CHÍNH SÁCH GIÁ", "lines": ["Tour Phú Quốc 3N2D ở Vinpearl của Rooty Trip với giá siêu ưu đãi:", "Người lớn: 3.500.000đ", "Trẻ em: Liên hệ (Tùy vào độ tuổi và chiều cao của bé)", "Giá lữ hành (áp dụng cho đoàn, công ty, gia đình lớn,…): Liên hệ để được giá tốt nhất", "Bảng so sánh giá nếu đặt lẻ dịch vụ và đặt tour trọn gói tại Rooty Trip Phú Quốc:", "Đặt Tour Phú Quốc 3N2D ở Vin của Rooty Trip giúp bạn tiết kiệm rất nhiều so với tự đi. Ngoài ra, khi đặt dịch vụ với Rooty Trip, đội ngũ tư vấn viên sẽ hỗ trợ nhiệt tình 24/7 các vấn đề trong suốt lịch trình của bạn. Đảm bảo cho bạn trải nghiệm trọn vẹn và hài lòng nhất.", "Đối với trẻ em, giá vé tùy thuộc vào chiều cao và độ tuổi của bé. Quý khách vui lòng để lại thông tin tại đây hoặc liên hệ với Rooty Trip để được tư vấn chi tiết nhất:", "Số điện thoại: +84 886 068 886 (hotline, Zalo, WhatsApp)", "Website: rootytrip.com", "Facebook: https://www.facebook.com/rootytripphuquoc"]}], "combo-du-lich-phu-quoc-3n2d-tu-tuc-gia-tot": [], "du-lich-phu-quoc-tu-tuc": []}
RTCBNGAY
		, true ) ?: array();
	}
	return $d;
}

/** ID sản phẩm combo giao diện mới (bản tiếng Việt): 12 combo có sẵn + sản phẩm bật ô rt_cb_moi. $lai = true: đọc lại (vừa đổi ô). */
function rooty_cb_ids( $lai = false ) {
	static $ds = null;
	if ( null !== $ds && ! $lai ) {
		return $ds;
	}
	global $wpdb;
	$ds = array();
	foreach ( rooty_cb_slugs() as $s ) {
		$p = get_page_by_path( $s, OBJECT, 'product' );
		if ( $p && 'trash' !== $p->post_status ) {
			$ds[] = (int) $p->ID;
		}
	}
	$moi = $wpdb->get_col( "SELECT p.ID FROM {$wpdb->posts} p JOIN {$wpdb->postmeta} m ON m.post_id = p.ID AND m.meta_key = 'rt_cb_moi' AND m.meta_value = '1' WHERE p.post_type = 'product' AND p.post_status NOT IN ( 'trash', 'inherit', 'auto-draft' ) ORDER BY p.post_date ASC" );
	foreach ( array_map( 'intval', $moi ) as $id ) {
		$ng = apply_filters( 'wpml_element_language_code', null, array( 'element_id' => $id, 'element_type' => 'product' ) );
		if ( ( ! $ng || 'vi' === $ng ) && ! in_array( $id, $ds, true ) ) {
			$ds[] = $id;
		}
	}
	return $ds;
}

/** «Xem thêm combo» (chị Hân 30/12/2026, như tour trọn gói): mọi combo đang đăng trong danh mục «Combo Phú Quốc» chưa thuộc giao diện mới — trang
 *  danh mục để sau nút «Xem thêm … combo», bấm mới hiện. Khách thấy khi bật ô «Hiện nút Xem thêm combo cho khách» (rt_cbds_xem_them, page 293);
 *  chưa bật: chỉ người có quyền sửa mở ?giao_dien=moi thấy. */
function rooty_cb_xem_them_khach() {
	return function_exists( 'get_field' ) && (bool) get_field( 'rt_cbds_xem_them', ROOTY_CB_TRANG );
}
function rooty_cb_xem_thu() {
	return ! is_admin() && 'moi' === ( $_GET['giao_dien'] ?? '' ) && current_user_can( 'edit_pages' );
}
function rooty_cb_xem_them() {
	static $ds = null;
	if ( null !== $ds ) {
		return $ds;
	}
	$ds = array();
	if ( is_admin() || ! ( rooty_cb_xem_thu() || rooty_cb_xem_them_khach() ) ) {
		return $ds;
	}
	$q = get_posts( array( 'post_type' => 'product', 'post_status' => 'publish', 'numberposts' => -1, 'fields' => 'ids', 'suppress_filters' => false, 'orderby' => 'date', 'order' => 'DESC',
		'tax_query' => array( array( 'taxonomy' => 'product_cat', 'field' => 'term_id', 'terms' => 56, 'include_children' => true ) ) ) );
	foreach ( array_map( 'intval', $q ) as $id ) {
		if ( ! in_array( $id, rooty_cb_ids(), true ) ) {
			$ds[] = $id;
		}
	}
	return $ds;
}

/** Sản phẩm có thuộc combo giao diện mới không. */
function rooty_cb_la_combo( $id ) {
	// bản nháp vừa tạo bằng nút «+ Thêm …» (chưa lưu lần nào) cũng tính, để trang «Thêm» mở ra là khung mới
	return in_array( (int) $id, rooty_cb_ids(), true ) || ( 'auto-draft' === get_post_status( $id ) && get_post_meta( (int) $id, 'rt_cb_moi', true ) )
		|| in_array( (int) $id, rooty_cb_xem_them(), true );
}

/** Khoá dữ liệu của combo trong window.RT_CB_SP: slug; bản nháp chưa có slug → «sp-ID». */
function rooty_cb_khoa( $id ) {
	$s = (string) get_post_field( 'post_name', $id );
	return '' !== $s ? $s : 'sp-' . (int) $id;
}

/** Lịch trình combo từ ô rt_cb_lt (đọc theo mã ô để ô chưa lưu lần nào vẫn lấy lịch trình điền sẵn): [{title: «Ngày N: …», lines: [...]}]. */
function rooty_cb_lt( $id ) {
	$out = array();
	foreach ( (array) ( function_exists( 'get_field' ) ? get_field( 'field_rtcb_ct_lt', $id ) : array() ) as $r ) {
		if ( ! is_array( $r ) ) {
			continue;
		}
		$t    = trim( (string) ( $r['tieu_de'] ?? '' ) );
		$dong = array_values( array_filter( array_map( 'trim', preg_split( '/\r?\n/', (string) ( $r['dong'] ?? '' ) ) ) ) );
		if ( '' === $t && ! $dong ) {
			continue;
		}
		$out[] = array( 'title' => preg_match( '/^Ngày\s*\d/iu', $t ) ? $t : 'Ngày ' . ( count( $out ) + 1 ) . ': ' . $t, 'lines' => $dong );
	}
	return $out;
}

/** Trang danh mục đang xem: '' = tất cả, '3n2d', '4n3d'; null = không phải trang danh mục combo. */
function rooty_cb_loc() {
	if ( is_page( ROOTY_CB_TRANG ) ) {
		return '';
	}
	if ( is_page( ROOTY_CB_3N2D ) ) {
		return '3n2d';
	}
	if ( is_page( ROOTY_CB_4N3D ) ) {
		return '4n3d';
	}
	return null;
}

/** false = giao diện cũ · 'bat' = đã bật cho khách · 'xem' = người có quyền sửa xem thử (?giao_dien=moi). $id = nơi đặt công tắc. */
function rooty_cb_che_do( $id ) {
	$g = isset( $_GET['giao_dien'] ) ? sanitize_key( wp_unslash( $_GET['giao_dien'] ) ) : '';
	if ( 'cu' === $g ) {
		return false;
	}
	if ( function_exists( 'get_field' ) && get_field( 'rt_cb_bat', $id ) ) {
		return 'bat';
	}
	return ( 'moi' === $g && current_user_can( 'edit_post', $id ) ) ? 'xem' : false;
}

/** Tên, giá, link, ảnh (đại diện + thư viện, cỡ large) + nội dung Single Product của các combo đang bán → ghi đè dữ liệu bản local theo slug. */
function rooty_cb_sp() {
	$out = array();
	if ( ! function_exists( 'wc_get_product' ) ) {
		return $out;
	}
	$xem = is_singular( 'product' ) ? (int) get_queried_object_id() : 0; // trang chi tiết đang xem (kể cả bản nháp xem thử)
	foreach ( array_merge( rooty_cb_ids(), rooty_cb_xem_them() ) as $pid ) {
		$p = get_post( $pid );
		if ( ! $p || ( 'publish' !== $p->post_status && $pid !== $xem ) ) {
			continue;
		}
		$slug = rooty_cb_khoa( $pid );
		$sp = wc_get_product( $p->ID );
		if ( ! $sp ) {
			continue;
		}
		$anh = array();
		foreach ( array_merge( array( $sp->get_image_id() ), (array) $sp->get_gallery_image_ids() ) as $a ) {
			$u = $a ? wp_get_attachment_image_url( $a, 'large' ) : '';
			if ( $u ) {
				$anh[] = $u;
			}
		}
		$gia          = (float) $sp->get_price();
		$out[ $slug ] = array(
			'name'  => html_entity_decode( get_the_title( $p ), ENT_QUOTES, 'UTF-8' ),
			'price' => $gia > 0 ? (int) round( $gia ) : 0,
			'url'   => in_array( $pid, rooty_cb_xem_them(), true ) && rooty_cb_xem_thu() ? add_query_arg( 'giao_dien', 'moi', get_permalink( $p ) ) : get_permalink( $p ),
			'imgs'  => array_values( array_unique( $anh ) ),
			'ngung' => function_exists( 'get_field' ) && (bool) get_field( 'rt_cb_ngung', $p->ID ),
			'them'  => in_array( $pid, rooty_cb_xem_them(), true ), // để sau nút «Xem thêm combo»
			'xem'   => in_array( $pid, rooty_cb_xem_them(), true ) && ! rooty_cb_xem_them_khach(), // khách chưa thấy (chỉ xem thử)
			'moi'   => ! in_array( $slug, rooty_cb_slugs(), true ), // combo thêm sau (không có trong bản mẫu)
			'lt'    => rooty_cb_lt( $p->ID ),
			'ks'    => function_exists( 'get_field' ) ? (int) get_field( 'rt_cb_ks', $p->ID ) : 0,
			'dem'   => function_exists( 'get_field' ) ? (int) get_field( 'rt_cb_dem', $p->ID ) : 0,
			'ct'    => rooty_cb_ct( $p->ID ),
		);
	}
	return $out;
}

/** Nội dung chi tiết combo từ khung «Single Product» có sẵn của sản phẩm (sửa ở đó là trang cũ lẫn trang mới cùng đổi). */
function rooty_cb_ct( $id ) {
	$out = array();
	if ( ! function_exists( 'get_field' ) ) {
		return (object) $out;
	}
	foreach ( (array) get_field( 'list_desc_single_product', $id ) as $r ) {
		if ( ! is_array( $r ) ) {
			continue;
		}
		$ten = (string) ( $r['title_list_desc_single_product'] ?? '' );
		$nd  = trim( (string) ( $r['normal_list_desc_single_product'] ?? '' ) );
		if ( empty( $out['bao_gom'] ) && preg_match( '/bao gồm/iu', $ten ) && '' !== $nd ) {
			$out['bao_gom'] = wp_kses_post( $nd );
		}
		if ( empty( $out['tre_em'] ) && preg_match( '/trẻ em/iu', $ten ) && '' !== $nd ) {
			$out['tre_em'] = wp_kses_post( $nd );
		}
		foreach ( (array) ( $r['faqs_list_desc_single_product'] ?? array() ) as $f ) {
			if ( empty( $out['tre_em'] ) && is_array( $f ) && preg_match( '/trẻ em/iu', (string) ( $f['title_faqs_list_desc_single_product'] ?? '' ) ) ) {
				$out['tre_em'] = wp_kses_post( (string) $f['desc_faqs_list_desc_single_product'] );
			}
		}
	}
	// Nhãn ngắn trên thẻ combo: các dòng «Ưu đãi» (endow) của Single Product
	foreach ( (array) get_field( 'endow_single_product', $id ) as $r ) {
		if ( is_array( $r ) && '' !== trim( (string) ( $r['title_endow_single_product'] ?? '' ) ) ) {
			$out['the'][] = trim( wp_strip_all_tags( $r['title_endow_single_product'] ) );
		}
	}
	return (object) $out;
}

/** Mục 4 «Mua kèm vé vui chơi & tour đảo» (chị Hân 29/12/2026): giá bán người lớn đang hiện trên web — vé: «giá từ» trang vé (snippet #87722), tour: giá sản phẩm.
 *  Khoá = data-name của ô chọn. Sản phẩm ngưng bán / chưa có giá → không có giá (trang ghi «Rooty báo giá»). */
function rooty_cb_mua() {
	$ds  = array(
		'Vé Cáp treo Hòn Thơm 2 chiều' => array( 've', 've-cap-treo-hon-thom' ),
		'Vé VinWonders & Thủy cung'    => array( 've', 've-vinwonders-phu-quoc' ),
		'Tour Cano 3 Đảo'              => array( 'tour', 'tour-cano-3-dao-phu-quoc' ),
		'Show Symphony of the Sea'     => array( 've', 've-symphony-of-the-sea' ),
	);
	$out = array();
	foreach ( $ds as $ten => $x ) {
		$p = get_page_by_path( $x[1], OBJECT, 'product' );
		if ( ! $p || 'publish' !== $p->post_status || ( function_exists( 'rooty_sp_ngung' ) && rooty_sp_ngung( $p->ID ) ) ) {
			continue;
		}
		$gia = 0;
		if ( 've' === $x[0] && function_exists( 'rooty_vtq_gia_tu' ) ) {
			$gia = (int) rooty_vtq_gia_tu( $p->ID );
		} elseif ( function_exists( 'wc_get_product' ) && ( $sp = wc_get_product( $p->ID ) ) ) {
			$gia = (int) round( (float) $sp->get_price() );
		}
		if ( $gia > 0 ) {
			$out[ $ten ] = array( 'gia' => $gia, 'url' => get_permalink( $p ) );
		}
	}
	return $out;
}

/** Khách sạn từ «Khách sạn (trang chi tiết)» (CPT khach_san, snippet #88156) cho mục phân bổ khách sạn: tên mã, khu, địa chỉ, sao, giá từ (giá bán công khai), link khi đã đăng. */
function rooty_cb_ks() {
	$out = array();
	if ( ! post_type_exists( 'khach_san' ) || ! function_exists( 'get_field' ) ) {
		return $out;
	}
	foreach ( get_posts( array( 'post_type' => 'khach_san', 'post_status' => array( 'publish', 'draft', 'pending' ), 'numberposts' => -1 ) ) as $p ) {
		$phong = array_filter( (array) get_field( 'ks_phong', $p->ID ), 'is_array' );
		$gia   = function_exists( 'rooty_ks_gia_tu' ) ? array_filter( array_map( 'rooty_ks_gia_tu', $phong ) ) : array();
		$ma    = (string) get_post_meta( $p->ID, 'ks_ma', true );
		$out[] = array(
			'id'  => $p->ID,
			'ma'  => '' !== $ma ? $ma : html_entity_decode( get_the_title( $p ), ENT_QUOTES, 'UTF-8' ),
			'khu' => trim( (string) get_field( 'ks_khu', $p->ID ) ),
			'dc'  => trim( (string) get_field( 'ks_dia_chi', $p->ID ) ),
			'sao' => (int) get_field( 'ks_sao', $p->ID ),
			'gia' => $gia ? (int) min( $gia ) : 0,
			'url' => 'publish' === $p->post_status ? get_permalink( $p ) : ( current_user_can( 'edit_post', $p->ID ) ? get_preview_post_link( $p ) : '' ),
		);
	}
	return $out;
}

/** Nội dung trang danh mục: H1 theo URL (giữ H1 đang chạy) + ô nhập ở page 293 (chỉ ô có nhập). */
function rooty_cb_ds_nd( $loc ) {
	$id  = ROOTY_CB_TRANG;
	$out = array( 'loc' => $loc );
	$h1  = array(
		''     => array( 'Combo nghỉ dưỡng & tour', 'tại Phú Quốc' ),
		'3n2d' => array( 'Combo du lịch Phú Quốc', '3 ngày 2 đêm' ),
		'4n3d' => array( 'Combo du lịch Phú Quốc', '4 ngày 3 đêm' ),
	);
	$out['tieu_de']     = $h1[ $loc ][0];
	$out['tieu_de_mau'] = $h1[ $loc ][1];
	if ( ! function_exists( 'get_field' ) ) {
		return (object) $out;
	}
	$k = array( 'nhan', 'mo_ta', 'cn_tieu_de', 'cn_nhan' );
	if ( '' === $loc ) {
		$k = array_merge( $k, array( 'tieu_de', 'tieu_de_mau' ) ); // H1 của 2 trang con giữ cố định
	}
	foreach ( $k as $x ) {
		$v = trim( (string) get_field( 'rt_cbds_' . $x, $id ) );
		if ( '' !== $v ) {
			$out[ $x ] = $v;
		}
	}
	$out['bai'] = array();
	foreach ( (array) get_field( 'rt_cbds_cn_bai', $id ) as $b ) {
		$b = (int) $b;
		if ( ! $b || 'publish' !== get_post_status( $b ) ) {
			continue;
		}
		$cat          = get_the_category( $b );
		$out['bai'][] = array(
			'url' => get_permalink( $b ),
			'img' => (string) get_the_post_thumbnail_url( $b, 'medium_large' ),
			'cat' => $cat ? $cat[0]->name : '',
			'ten' => html_entity_decode( get_the_title( $b ), ENT_QUOTES, 'UTF-8' ),
			'tom' => wp_trim_words( wp_strip_all_tags( get_the_excerpt( $b ) ), 24 ),
		);
	}
	return (object) $out;
}

/** Chữ mục 3, 4 trang chi tiết combo (ô nhập ở page 293, tab «Chi tiết combo»): chỉ ô có nhập, chỉ bản tiếng Việt. */
function rooty_cb_chu() {
	$out = array();
	if ( ! function_exists( 'get_field' ) || ( defined( 'ICL_LANGUAGE_CODE' ) && 'vi' !== ICL_LANGUAGE_CODE ) ) {
		return $out;
	}
	foreach ( array( 'm3_mo_ta', 'm3_nhan', 'm4_mo_ta', 'm4_nhan' ) as $x ) {
		$v = trim( (string) get_field( 'rt_cbds_' . $x, ROOTY_CB_TRANG ) );
		if ( '' !== $v ) {
			$out[ $x ] = $v;
		}
	}
	return $out;
}

/* ---------- Công tắc + nội dung danh mục trong trang quản trị ---------- */
add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	acf_add_local_field_group( array(
		'key'      => 'group_rtcb_ds',
		'title'    => 'Rooty · Combo (giao diện mới)',
		'position' => 'side',
		'location' => array( array( array( 'param' => 'page', 'operator' => '==', 'value' => (string) ROOTY_CB_TRANG ) ) ),
		'fields'   => array(
			array( 'key' => 'field_rtcb_bat', 'name' => 'rt_cb_bat', 'label' => 'Bật giao diện mới cho khách', 'type' => 'true_false', 'ui' => 1, 'default_value' => 0,
				'instructions' => 'Áp cho /combo-du-lich-phu-quoc/ và 2 trang con /3n2d/, /4n3d/. Tắt: khách thấy trang cũ. Xem thử (người có quyền sửa): thêm ?giao_dien=moi vào link trang. Bật xong nhớ xoá cache WP Rocket.' ),
			array( 'key' => 'field_rtcbds_xem_them', 'name' => 'rt_cbds_xem_them', 'label' => 'Hiện nút «Xem thêm combo» cho khách', 'type' => 'true_false', 'ui' => 1, 'default_value' => 0,
				'instructions' => 'Nút dưới danh sách combo: bấm mới hiện các combo còn lại trong danh mục «Combo Phú Quốc». Tắt: chỉ người có quyền sửa xem thử (?giao_dien=moi). Bật xong nhớ xoá cache WP Rocket.' ),
		),
	) );
	acf_add_local_field_group( array(
		'key'      => 'group_rtcb_sp',
		'title'    => 'Rooty · Combo (giao diện mới)',
		'position' => 'side',
		'location' => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'product' ) ) ),
		'fields'   => array(
			array( 'key' => 'field_rtcb_sp_bat', 'name' => 'rt_cb_bat', 'label' => 'Bật giao diện mới cho khách', 'type' => 'true_false', 'ui' => 1, 'default_value' => 0,
				'instructions' => 'Trang chi tiết combo theo mẫu mới. Tắt: khách thấy trang cũ. Xem thử (người có quyền sửa): thêm ?giao_dien=moi vào link sản phẩm. Bật xong nhớ xoá cache WP Rocket.' ),
			array( 'key' => 'field_rtcb_sp_moi', 'name' => 'rt_cb_moi', 'label' => 'Thuộc trang Combo giao diện mới', 'type' => 'true_false', 'ui' => 1, 'default_value' => 0,
				'instructions' => 'Bật: combo có thẻ ở trang /combo-du-lich-phu-quoc/ mới và trang chi tiết dùng khung nhập mới (lưu xong tải lại trang để thấy khung «Chi tiết combo»). Combo mới tạo trong danh mục «Combo Phú Quốc» tự bật. 12 combo có sẵn luôn thuộc giao diện mới.' ),
			array( 'key' => 'field_rtcb_sp_ngung', 'name' => 'rt_cb_ngung', 'label' => 'Ngưng bán', 'type' => 'true_false', 'ui' => 1, 'default_value' => 0, 'ui_on_text' => 'Ngưng bán', 'ui_off_text' => 'Đang bán',
				'instructions' => 'Bật: thẻ combo ở trang danh mục hiện «Ngưng bán», trang chi tiết ẩn nút giữ chỗ / tư vấn, hiện thông báo + nút gọi hotline (giao diện mới).' ),
		),
	) );
	acf_add_local_field_group( array(
		'key'        => 'group_rtcb_ct',
		'title'      => 'Rooty · Chi tiết combo (giao diện mới) — lịch trình, khách sạn, số đêm',
		'position'   => 'acf_after_title',
		'menu_order' => 1,
		'location'   => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'product' ) ) ),
		'fields'     => array(
			array( 'key' => 'field_rtcb_ct_ghi', 'name' => '', 'label' => 'Nhập ở đâu', 'type' => 'message', 'new_lines' => '',
				'message' => 'Tên, giá người lớn, ảnh: ô WooCommerce của sản phẩm. «Bao gồm / không bao gồm», chính sách trẻ em, nhãn trên thẻ: khung «Single Product». Vé tàu: trang Tour trọn gói (page 2496) tab «🚢 Vé tàu». Giá vé mua kèm (mục 4): tự lấy giá trang vé / tour. Danh sách khách sạn + «giá từ»: menu «Khách sạn (trang chi tiết)».' ),
			array( 'key' => 'field_rtcb_ct_ks', 'name' => 'rt_cb_ks', 'label' => 'Khách sạn của combo (chọn sẵn ở mục 3)', 'type' => 'post_object', 'post_type' => array( 'khach_san' ), 'post_status' => array( 'publish', 'draft' ), 'return_format' => 'id', 'allow_null' => 1, 'ui' => 1, 'wrapper' => array( 'width' => 60 ),
				'instructions' => 'Chọn trong danh sách «Khách sạn (trang chi tiết)». Trống = tự nhận theo tên khách sạn có trong tên combo.' ),
			array( 'key' => 'field_rtcb_ct_dem', 'name' => 'rt_cb_dem', 'label' => 'Số đêm', 'type' => 'select', 'allow_null' => 1, 'wrapper' => array( 'width' => 40 ),
				'choices' => array( '1' => '1 đêm (2N1Đ)', '2' => '2 đêm (3N2Đ)', '3' => '3 đêm (4N3Đ)' ),
				'instructions' => 'Trống = theo tên combo (vd «3N2Đ» → 2 đêm).' ),
			array( 'key' => 'field_rtcb_ct_lt', 'name' => 'rt_cb_lt', 'label' => 'Lịch trình (mục 5)', 'type' => 'repeater', 'layout' => 'block', 'button_label' => '+ Thêm ngày',
				'instructions' => 'Mỗi dòng một ngày. Ô chưa nhập lần nào → đã điền sẵn lịch trình đang hiện trên trang, sửa rồi bấm Cập nhật. Xoá hết các ngày = trang ghi «Rooty gửi lịch trình khi báo giá».',
				'sub_fields' => array(
					array( 'key' => 'field_rtcb_lt_t', 'name' => 'tieu_de', 'label' => 'Tiêu đề ngày', 'type' => 'text', 'placeholder' => 'Ngày 1: Đón sân bay – nhận phòng – tự do' ),
					array( 'key' => 'field_rtcb_lt_d', 'name' => 'dong', 'label' => 'Các ý trong ngày (mỗi dòng một ý)', 'type' => 'textarea', 'rows' => 4, 'new_lines' => '' ),
				) ),
		),
	) );
	acf_add_local_field_group( array(
		'key'      => 'group_rtcb_dsnd',
		'title'    => 'Rooty · Nội dung trang Combo (giao diện mới)',
		'position' => 'normal',
		'location' => array( array( array( 'param' => 'page', 'operator' => '==', 'value' => (string) ROOTY_CB_TRANG ) ) ),
		'fields'   => array(
			array( 'key' => 'field_rtcbds_tab1', 'label' => 'Banner', 'type' => 'tab' ),
			array( 'key' => 'field_rtcbds_nhan', 'name' => 'rt_cbds_nhan', 'label' => 'Nhãn nhỏ trên tiêu đề', 'type' => 'text', 'placeholder' => '🌊 CHỌN COMBO PHÚ QUỐC THEO SỞ THÍCH CỦA BẠN' ),
			array( 'key' => 'field_rtcbds_tieu', 'name' => 'rt_cbds_tieu_de', 'label' => 'Tiêu đề (H1) trang /combo-du-lich-phu-quoc/', 'type' => 'text', 'wrapper' => array( 'width' => 60 ), 'placeholder' => 'Combo nghỉ dưỡng & tour',
				'instructions' => 'Trống = giữ H1 đang chạy. 2 trang con /3n2d/, /4n3d/ giữ H1 «Combo du lịch Phú Quốc 3 ngày 2 đêm / 4 ngày 3 đêm».' ),
			array( 'key' => 'field_rtcbds_mau', 'name' => 'rt_cbds_tieu_de_mau', 'label' => 'Phần tiêu đề tô màu', 'type' => 'text', 'wrapper' => array( 'width' => 40 ), 'placeholder' => 'tại Phú Quốc' ),
			array( 'key' => 'field_rtcbds_mota', 'name' => 'rt_cbds_mo_ta', 'label' => 'Đoạn mô tả', 'type' => 'textarea', 'rows' => 3, 'new_lines' => '' ),
			array( 'key' => 'field_rtcbds_tab2', 'label' => 'Cẩm nang', 'type' => 'tab' ),
			array( 'key' => 'field_rtcbds_cn_tieu', 'name' => 'rt_cbds_cn_tieu_de', 'label' => 'Tiêu đề khối', 'type' => 'text', 'wrapper' => array( 'width' => 60 ), 'placeholder' => '📖 Kinh nghiệm đặt Combo Phú Quốc từ chuyên mục «Cùng đọc»' ),
			array( 'key' => 'field_rtcbds_cn_nhan', 'name' => 'rt_cbds_cn_nhan', 'label' => 'Nhãn góc phải', 'type' => 'text', 'wrapper' => array( 'width' => 40 ), 'placeholder' => 'Cẩm nang thực tế 2026' ),
			array( 'key' => 'field_rtcbds_cn_bai', 'name' => 'rt_cbds_cn_bai', 'label' => 'Bài viết (3 bài)', 'type' => 'relationship', 'post_type' => array( 'post' ), 'filters' => array( 'search' ), 'return_format' => 'id', 'max' => 3,
				'instructions' => 'Thẻ lấy ảnh đại diện, chuyên mục, tiêu đề, đoạn tóm tắt và link của bài. Không chọn bài nào = ẩn khối Cẩm nang.' ),
			array( 'key' => 'field_rtcbds_tab3', 'label' => 'Chi tiết combo · chữ mục 3, 4', 'type' => 'tab' ),
			array( 'key' => 'field_rtcbds_ct_ghi', 'label' => '', 'type' => 'message', 'message' => 'Chữ hiện ở trang chi tiết mọi combo giao diện mới (bản tiếng Việt). Ô trống = giữ chữ đang chạy (chữ mờ trong ô).' ),
			array( 'key' => 'field_rtcbds_m3_mota', 'name' => 'rt_cbds_m3_mo_ta', 'label' => 'Mục 3 (Phân bổ khách sạn) · dòng hướng dẫn', 'type' => 'textarea', 'rows' => 2, 'new_lines' => '', 'placeholder' => 'Chọn nhanh mẫu phân bổ (VD: 1 Bắc + 1 Nam, 2 Bắc + 2 Nam, 3 đêm Nam...) hoặc chọn riêng khách sạn cho từng đêm:' ),
			array( 'key' => 'field_rtcbds_m3_nhan', 'name' => 'rt_cbds_m3_nhan', 'label' => 'Mục 3 · nhãn góc phải', 'type' => 'text', 'placeholder' => 'Nam Đảo (23 KS) · Bắc Đảo (13 KS)', 'instructions' => 'Trống = trang tự đếm số khách sạn Nam Đảo / Bắc Đảo.' ),
			array( 'key' => 'field_rtcbds_m4_mota', 'name' => 'rt_cbds_m4_mo_ta', 'label' => 'Mục 4 (Vé máy bay / tàu / phà) · dòng hướng dẫn', 'type' => 'textarea', 'rows' => 2, 'new_lines' => '', 'placeholder' => 'Chọn trực tiếp chuyến bay (SGN/HAN), tàu cao tốc Rạch Giá hoặc phà Thạnh Thới Hà Tiên ⇄ Phú Quốc:' ),
			array( 'key' => 'field_rtcbds_m4_nhan', 'name' => 'rt_cbds_m4_nhan', 'label' => 'Mục 4 · nhãn góc phải', 'type' => 'text', 'placeholder' => 'Vé máy bay & tàu/phà · Rooty báo giá' ),
		),
	) );
} );

/* Khung «Chi tiết combo» chỉ hiện ở combo giao diện mới. */
foreach ( array( 'field_rtcb_ct_ghi', 'field_rtcb_ct_ks', 'field_rtcb_ct_dem', 'field_rtcb_ct_lt' ) as $rtcb_k ) {
	add_filter( 'acf/prepare_field/key=' . $rtcb_k, function ( $field ) {
		global $post;
		return ( $post && rooty_cb_la_combo( $post->ID ) ) ? $field : false;
	} );
}
foreach ( array( 'admin_head-post.php', 'admin_head-post-new.php' ) as $rtcb_k ) {
	add_action( $rtcb_k, function () {
		global $post;
		if ( $post && 'product' === $post->post_type && ! rooty_cb_la_combo( $post->ID ) ) {
			echo '<style>#acf-group_rtcb_ct{display:none!important}</style>';
		}
	} );
}
/* Lịch trình chưa nhập lần nào → điền sẵn lịch trình bản mẫu đang hiện (12 combo có sẵn) */
add_filter( 'acf/load_value/key=field_rtcb_ct_lt', function ( $v, $id ) {
	if ( ! empty( $v ) || ! is_numeric( $id ) || metadata_exists( 'post', (int) $id, 'rt_cb_lt' ) ) {
		return $v;
	}
	$mau = rooty_cb_ngay_mau()[ (string) get_post_field( 'post_name', (int) $id ) ] ?? array();
	$out = array();
	foreach ( $mau as $d ) {
		if ( preg_match( '/^Ngày\s*\d/iu', (string) ( $d['title'] ?? '' ) ) ) {
			$dong  = array_filter( array_map( function ( $l ) { return trim( preg_replace( '/^[–\-•]\s*/u', '', (string) $l ) ); }, (array) ( $d['lines'] ?? array() ) ), function ( $l ) { return '' !== $l && ! preg_match( '/^Lịch trình chi tiết/iu', $l ); } );
			$out[] = array( 'field_rtcb_lt_t' => preg_replace( '/\s*\([^)]*\)\s*$/u', '', trim( (string) $d['title'] ) ), 'field_rtcb_lt_d' => implode( "\n", $dong ) );
		}
	}
	return $out ?: $v;
}, 20, 2 );

/* ---------- Combo mới (chị Hân 30/12/2026: thêm combo mới là nhập khung mới luôn) ----------
 * - «Thêm combo» (post-new.php?post_type=product&rt_loai=cb, nút ở menu Sản phẩm / bảng «Giao diện mới»): bản nháp tạo sẵn danh mục
 *   «Combo Phú Quốc», loại «Combo», ô rt_cb_moi → mở ra là khung nhập mới.
 * - Thêm sản phẩm kiểu thường, tích danh mục «Combo Phú Quốc» rồi lưu lần đầu → tự bật rt_cb_moi (một lần; tắt tay sau đó thì giữ tắt). */
add_action( 'wp_insert_post', function ( $id, $p ) {
	if ( 'product' !== $p->post_type || 'auto-draft' !== $p->post_status || ! is_admin() || 'cb' !== ( $_GET['rt_loai'] ?? '' ) || ! current_user_can( 'edit_post', $id ) ) {
		return;
	}
	wp_set_object_terms( $id, array( 56 ), 'product_cat' );
	update_post_meta( $id, 'type_single_product', 'combo' );
	update_post_meta( $id, '_type_single_product', 'field_62f0cabddfcae' );
	update_post_meta( $id, 'rt_cb_moi', 1 );
	update_post_meta( $id, '_rt_cb_moi', 'field_rtcb_sp_moi' );
	update_post_meta( $id, '_rt_cb_moi_tu', 1 );
	rooty_cb_ids( true );
}, 10, 2 );
add_action( 'acf/save_post', function ( $id ) {
	if ( ! is_numeric( $id ) || 'product' !== get_post_type( $id ) || get_post_meta( $id, '_rt_cb_moi_tu', true ) || get_post_field( 'post_date', $id ) < '2026-12-30' ) {
		return;
	}
	$dm = get_term_children( 56, 'product_cat' );
	$dm = is_array( $dm ) ? array_merge( array( 56 ), $dm ) : array( 56 );
	if ( has_term( $dm, 'product_cat', $id ) ) {
		update_post_meta( $id, '_rt_cb_moi_tu', 1 );
		update_field( 'rt_cb_moi', 1, $id );
	}
}, 20 );

/* Ô «Thuộc trang … giao diện mới»: ẩn ở sản phẩm có sẵn trong bản mẫu (luôn thuộc giao diện mới). */
add_filter( 'acf/prepare_field/key=field_rtcb_sp_moi', function ( $field ) {
	global $post;
	if ( ! $post || ( in_array( (string) $post->post_name, rooty_cb_slugs(), true ) && '' !== (string) $post->post_name ) ) {
		return false;
	}
	// chỉ hiện ở sản phẩm đã thuộc giao diện mới hoặc nằm trong danh mục này (vé, tour trong ngày… không thấy ô này)
	$dm = get_term_children( 56, 'product_cat' );
	return ( rooty_cb_la_combo( $post->ID ) || has_term( array_merge( array( 56 ), is_array( $dm ) ? $dm : array() ), 'product_cat', $post ) ) ? $field : false;
} );
/* Khung bên «… (giao diện mới)» ở sản phẩm không liên quan: ẩn (các ô đều trống) */
foreach ( array( 'admin_head-post.php', 'admin_head-post-new.php' ) as $rt_h ) {
	add_action( $rt_h, function () {
		global $post;
		if ( ! $post || 'product' !== $post->post_type || rooty_cb_la_combo( $post->ID ) ) {
			return;
		}
		$dm = get_term_children( 56, 'product_cat' );
		if ( ! has_term( array_merge( array( 56 ), is_array( $dm ) ? $dm : array() ), 'product_cat', $post ) ) {
			echo '<style>#acf-group_rtcb_sp{display:none!important}</style>';
		}
	} );
}
/* Ô công tắc ở sản phẩm chỉ hiện với combo giao diện mới. */
add_filter( 'acf/prepare_field/key=field_rtcb_sp_ngung', function ( $field ) {
	global $post;
	return ( $post && rooty_cb_la_combo( $post->ID ) ) ? $field : false;
} );
add_filter( 'acf/prepare_field/key=field_rtcb_sp_bat', function ( $field ) {
	global $post;
	return ( $post && rooty_cb_la_combo( $post->ID ) ) ? $field : false;
} );

/* Ô «Combo này cần xem lại» + «Giá khách thấy» đầu trang sửa combo (chị Hân 30/12/2026: dùng quản trị không cần AI) — chỉ đọc. */
add_action( 'admin_notices', function () {
	global $pagenow;
	$id = isset( $_GET['post'] ) ? (int) $_GET['post'] : 0;
	if ( 'post.php' !== $pagenow || ! $id || ! rooty_cb_la_combo( $id ) || ! function_exists( 'get_field' ) ) {
		return;
	}
	$sp   = function_exists( 'wc_get_product' ) ? wc_get_product( $id ) : null;
	$gia  = $sp ? (int) round( (float) $sp->get_price() ) : 0;
	$t    = function ( $n ) { return number_format( (int) $n, 0, ',', '.' ) . 'đ'; };
	$ct   = (array) rooty_cb_ct( $id );
	$bat  = (bool) get_field( 'rt_cb_bat', $id );
	$ngung = (bool) get_field( 'rt_cb_ngung', $id );
	$link = get_permalink( $id );
	$canh = array();
	$bang = array();
	$bang[] = array( 'Giá combo / người lớn', $gia ? '<b>' . $t( $gia ) . '</b> (giá sản phẩm WooCommerce) · tổng = giá × số người lớn' : '—' );
	if ( ! $gia ) {
		$canh[] = 'Sản phẩm chưa có giá → khách thấy «Liên hệ».';
	}
	$bang[] = array( 'Trẻ em', '<b>Rooty báo giá</b> (khách chọn số trẻ em, tổng ghi «+ trẻ em»)' );
	$tau = function_exists( 'rooty_tg_tau' ) ? rooty_tg_tau() : array();
	$bang[] = array( 'Vé tàu (nếu khách chọn)', ! empty( $tau['ds'] ) ? count( $tau['ds'] ) . ' chuyến Superdong, giá + giờ nhập ở trang Tour trọn gói, tab «🚢 Vé tàu» — cộng vé khứ hồi người lớn + trẻ em vào tổng' : 'Chưa nhập vé tàu → giá mẫu không hiện, khách thấy «Rooty báo giá»' );
	$mua = rooty_cb_mua();
	$bang[] = array( 'Vé mua kèm (mục 4)', $mua ? implode( ' · ', array_map( function ( $k, $v ) use ( $t ) { return esc_html( $k ) . ': <b>+' . $t( $v['gia'] ) . '</b>'; }, array_keys( $mua ), $mua ) ) . ' / người lớn — giá lấy tự động từ trang vé / tour' : 'Rooty báo giá' );
	$bang[] = array( 'Đổi khách sạn / số đêm', 'Khách sạn có «giá từ» (Khách sạn trang chi tiết) → tính chênh lệch; chưa có → hiện «Từ giá combo», Rooty báo chênh lệch' );
	if ( empty( $ct['bao_gom'] ) ) {
		$canh[] = 'Chưa có khối «… bao gồm» trong Single Product → mục bao gồm dùng chữ mặc định.';
	}
	if ( empty( $ct['the'] ) ) {
		$canh[] = 'Chưa có dòng «Ưu đãi» (endow) trong Single Product → thẻ combo ở danh mục không có nhãn ngắn.';
	}
	$tt = ( $bat ? '<b style="color:#1f6f68">Khách đang thấy giao diện mới</b>' : '<b>Khách đang thấy trang cũ</b> (giao diện mới chỉ xem thử)' ) . ( $ngung ? ' · <b style="color:#d63638">Đang bật «Ngưng bán»</b>' : '' )
		. ' · <a target="_blank" href="' . esc_url( add_query_arg( 'giao_dien', 'moi', $link ) ) . '">Xem thử giao diện mới</a> · <a href="' . esc_url( admin_url( 'admin.php?page=rooty-giao-dien-moi' ) ) . '">Bảng điều khiển (bật / tắt)</a>';
	$hang = implode( '', array_map( function ( $b ) { return '<tr><th>' . esc_html( $b[0] ) . '</th><td>' . $b[1] . '</td></tr>'; }, $bang ) );
	echo '<div class="notice rt-tg-ghi' . ( $canh ? ' rt-canh' : '' ) . '"><p>' . $tt . '</p>'
		. '<p><strong>' . ( $canh ? 'Combo này cần xem lại (' . count( $canh ) . ')' : 'Combo này chưa thấy chỗ cần sửa' ) . '</strong> — ô tự kiểm khi mở trang, chỉ nhắc, không tự sửa. Nội dung (bao gồm, trẻ em, ưu đãi) sửa ở khung «Single Product» — trang cũ và trang mới cùng đổi.</p>'
		. ( $canh ? '<ul><li>' . implode( '</li><li>', $canh ) . '</li></ul>' : '' )
		. '<details open><summary><b>Giá khách sẽ thấy</b></summary><table class="rt-tg-bgia">' . $hang . '</table></details></div>';
	echo '<style>.rt-tg-ghi{border-left-color:#1f6f68}.rt-tg-ghi.rt-canh{border-left-color:#dba617}.rt-tg-ghi ul{list-style:disc;margin-left:20px}.rt-tg-bgia{border-collapse:collapse;margin:6px 0 10px}.rt-tg-bgia th,.rt-tg-bgia td{border:1px solid #dcdcde;padding:5px 8px;text-align:left;vertical-align:top;font-size:13px}.rt-tg-bgia th{background:#f6f7f7;width:220px}</style>';
} );

/* ---------- Dựng trang ---------- */
add_action( 'template_redirect', function () {
	if ( is_admin() ) {
		return;
	}
	$loc = rooty_cb_loc();
	if ( null !== $loc ) {
		$id   = ROOTY_CB_TRANG; // công tắc chung ở page 293
		$slug = '';
	} elseif ( is_singular( 'product' ) && rooty_cb_la_combo( get_queried_object_id() ) ) {
		$id   = get_queried_object_id();
		$slug = rooty_cb_khoa( $id );
	} else {
		return;
	}
	$che = rooty_cb_che_do( $id );
	if ( ! $che ) {
		return;
	}
	if ( 'xem' === $che ) { // link xem thử khi chưa bật: không cho Google lập chỉ mục
		add_filter( 'rank_math/frontend/robots', function ( $r ) {
			$r['index'] = 'noindex';
			return $r;
		} );
	}
	add_action( 'wp_head', function () {
		echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,400&display=swap">' . "\n";
	}, 20 );
	get_header();
	$j = JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;
	?>
<style id="rt-cb-css">
<?php echo <<<'RTCB'
.rt-v2 *, .rt-v2 ::before, .rt-v2 ::after{--tw-border-spacing-x:0;--tw-border-spacing-y:0;--tw-translate-x:0;--tw-translate-y:0;--tw-rotate:0;--tw-skew-x:0;--tw-skew-y:0;--tw-scale-x:1;--tw-scale-y:1;--tw-pan-x: ;--tw-pan-y: ;--tw-pinch-zoom: ;--tw-scroll-snap-strictness:proximity;--tw-gradient-from-position: ;--tw-gradient-via-position: ;--tw-gradient-to-position: ;--tw-ordinal: ;--tw-slashed-zero: ;--tw-numeric-figure: ;--tw-numeric-spacing: ;--tw-numeric-fraction: ;--tw-ring-inset: ;--tw-ring-offset-width:0px;--tw-ring-offset-color:#fff;--tw-ring-color:rgb(59 130 246 / 0.5);--tw-ring-offset-shadow:0 0 #0000;--tw-ring-shadow:0 0 #0000;--tw-shadow:0 0 #0000;--tw-shadow-colored:0 0 #0000;--tw-blur: ;--tw-brightness: ;--tw-contrast: ;--tw-grayscale: ;--tw-hue-rotate: ;--tw-invert: ;--tw-saturate: ;--tw-sepia: ;--tw-drop-shadow: ;--tw-backdrop-blur: ;--tw-backdrop-brightness: ;--tw-backdrop-contrast: ;--tw-backdrop-grayscale: ;--tw-backdrop-hue-rotate: ;--tw-backdrop-invert: ;--tw-backdrop-opacity: ;--tw-backdrop-saturate: ;--tw-backdrop-sepia: ;--tw-contain-size: ;--tw-contain-layout: ;--tw-contain-paint: ;--tw-contain-style: }.rt-v2 ::backdrop{--tw-border-spacing-x:0;--tw-border-spacing-y:0;--tw-translate-x:0;--tw-translate-y:0;--tw-rotate:0;--tw-skew-x:0;--tw-skew-y:0;--tw-scale-x:1;--tw-scale-y:1;--tw-pan-x: ;--tw-pan-y: ;--tw-pinch-zoom: ;--tw-scroll-snap-strictness:proximity;--tw-gradient-from-position: ;--tw-gradient-via-position: ;--tw-gradient-to-position: ;--tw-ordinal: ;--tw-slashed-zero: ;--tw-numeric-figure: ;--tw-numeric-spacing: ;--tw-numeric-fraction: ;--tw-ring-inset: ;--tw-ring-offset-width:0px;--tw-ring-offset-color:#fff;--tw-ring-color:rgb(59 130 246 / 0.5);--tw-ring-offset-shadow:0 0 #0000;--tw-ring-shadow:0 0 #0000;--tw-shadow:0 0 #0000;--tw-shadow-colored:0 0 #0000;--tw-blur: ;--tw-brightness: ;--tw-contrast: ;--tw-grayscale: ;--tw-hue-rotate: ;--tw-invert: ;--tw-saturate: ;--tw-sepia: ;--tw-drop-shadow: ;--tw-backdrop-blur: ;--tw-backdrop-brightness: ;--tw-backdrop-contrast: ;--tw-backdrop-grayscale: ;--tw-backdrop-hue-rotate: ;--tw-backdrop-invert: ;--tw-backdrop-opacity: ;--tw-backdrop-saturate: ;--tw-backdrop-sepia: ;--tw-contain-size: ;--tw-contain-layout: ;--tw-contain-paint: ;--tw-contain-style: }.rt-v2 *, .rt-v2 ::after, .rt-v2 ::before{box-sizing:border-box;border-width:0;border-style:solid;border-color:#e5e7eb}.rt-v2 ::after, .rt-v2 ::before{--tw-content:''}.rt-v2, .rt-v2{line-height:1.5;-webkit-text-size-adjust:100%;-moz-tab-size:4;tab-size:4;font-family:Be Vietnam Pro, sans-serif;font-feature-settings:normal;font-variation-settings:normal;-webkit-tap-highlight-color:transparent}.rt-v2{margin:0;line-height:inherit}.rt-v2 hr{height:0;color:inherit;border-top-width:1px}.rt-v2 abbr:where([title]){-webkit-text-decoration:underline dotted;text-decoration:underline dotted}.rt-v2 h1, .rt-v2 h2, .rt-v2 h3, .rt-v2 h4, .rt-v2 h5, .rt-v2 h6{font-size:inherit;font-weight:inherit}.rt-v2 a{color:inherit;text-decoration:inherit}.rt-v2 b, .rt-v2 strong{font-weight:bolder}.rt-v2 code, .rt-v2 kbd, .rt-v2 pre, .rt-v2 samp{font-family:ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;font-feature-settings:normal;font-variation-settings:normal;font-size:1em}.rt-v2 small{font-size:80%}.rt-v2 sub, .rt-v2 sup{font-size:75%;line-height:0;position:relative;vertical-align:baseline}.rt-v2 sub{bottom:-.25em}.rt-v2 sup{top:-.5em}.rt-v2 table{text-indent:0;border-color:inherit;border-collapse:collapse}.rt-v2 button, .rt-v2 input, .rt-v2 optgroup, .rt-v2 select, .rt-v2 textarea{font-family:inherit;font-feature-settings:inherit;font-variation-settings:inherit;font-size:100%;font-weight:inherit;line-height:inherit;letter-spacing:inherit;color:inherit;margin:0;padding:0}.rt-v2 button, .rt-v2 select{text-transform:none}.rt-v2 button, .rt-v2 input:where([type=button]), .rt-v2 input:where([type=reset]), .rt-v2 input:where([type=submit]){-webkit-appearance:button;background-color:transparent;background-image:none}.rt-v2 :-moz-focusring{outline:auto}.rt-v2 :-moz-ui-invalid{box-shadow:none}.rt-v2 progress{vertical-align:baseline}.rt-v2 ::-webkit-inner-spin-button, .rt-v2 ::-webkit-outer-spin-button{height:auto}.rt-v2 [type=search]{-webkit-appearance:textfield;outline-offset:-2px}.rt-v2 ::-webkit-search-decoration{-webkit-appearance:none}.rt-v2 ::-webkit-file-upload-button{-webkit-appearance:button;font:inherit}.rt-v2 summary{display:list-item}.rt-v2 blockquote, .rt-v2 dd, .rt-v2 dl, .rt-v2 figure, .rt-v2 h1, .rt-v2 h2, .rt-v2 h3, .rt-v2 h4, .rt-v2 h5, .rt-v2 h6, .rt-v2 hr, .rt-v2 p, .rt-v2 pre{margin:0}.rt-v2 fieldset{margin:0;padding:0}.rt-v2 legend{padding:0}.rt-v2 menu, .rt-v2 ol, .rt-v2 ul{list-style:none;margin:0;padding:0}.rt-v2 dialog{padding:0}.rt-v2 textarea{resize:vertical}.rt-v2 input::placeholder, .rt-v2 textarea::placeholder{opacity:1;color:#9ca3af}.rt-v2 [role=button], .rt-v2 button{cursor:pointer}.rt-v2 :disabled{cursor:default}.rt-v2 audio, .rt-v2 canvas, .rt-v2 embed, .rt-v2 iframe, .rt-v2 img, .rt-v2 object, .rt-v2 svg, .rt-v2 video{display:block;vertical-align:middle}.rt-v2 img, .rt-v2 video{max-width:100%;height:auto}.rt-v2 [hidden]:where(:not([hidden=until-found])){display:none}.rt-v2 .sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0, 0, 0, 0);white-space:nowrap;border-width:0}.rt-v2 .fixed{position:fixed}.rt-v2 .absolute{position:absolute}.rt-v2 .relative{position:relative}.rt-v2 .sticky{position:sticky}.rt-v2 .inset-0{inset:0px}.rt-v2 .inset-x-0{left:0px;right:0px}.rt-v2 .-left-\[21px\]{left:-21px}.rt-v2 .bottom-0{bottom:0px}.rt-v2 .bottom-3{bottom:12px}.rt-v2 .bottom-5{bottom:20px}.rt-v2 .left-3{left:12px}.rt-v2 .right-3{right:12px}.rt-v2 .right-5{right:20px}.rt-v2 .top-0{top:0px}.rt-v2 .top-1{top:4px}.rt-v2 .top-3{top:12px}.rt-v2 .top-\[61px\]{top:61px}.rt-v2 .top-\[76px\]{top:76px}.rt-v2 .z-10{z-index:10}.rt-v2 .z-40{z-index:40}.rt-v2 .z-50{z-index:50}.rt-v2 .col-span-full{grid-column:1 / -1}.rt-v2 .mx-auto{margin-left:auto;margin-right:auto}.rt-v2 .mb-1{margin-bottom:4px}.rt-v2 .mb-2{margin-bottom:8px}.rt-v2 .mb-2\.5{margin-bottom:10px}.rt-v2 .mb-3{margin-bottom:12px}.rt-v2 .mb-3\.5{margin-bottom:14px}.rt-v2 .mb-4{margin-bottom:16px}.rt-v2 .mb-5{margin-bottom:20px}.rt-v2 .mb-6{margin-bottom:24px}.rt-v2 .mb-7{margin-bottom:28px}.rt-v2 .ml-2{margin-left:8px}.rt-v2 .mr-1{margin-right:4px}.rt-v2 .mt-0\.5{margin-top:2px}.rt-v2 .mt-1{margin-top:4px}.rt-v2 .mt-1\.5{margin-top:6px}.rt-v2 .mt-10{margin-top:40px}.rt-v2 .mt-12{margin-top:48px}.rt-v2 .mt-2{margin-top:8px}.rt-v2 .mt-2\.5{margin-top:10px}.rt-v2 .mt-3{margin-top:12px}.rt-v2 .mt-8{margin-top:32px}.rt-v2 .mt-auto{margin-top:auto}.rt-v2 .line-clamp-2{overflow:hidden;display:-webkit-box;-webkit-box-orient:vertical;-webkit-line-clamp:2}.rt-v2 .block{display:block}.rt-v2 .inline-block{display:inline-block}.rt-v2 .flex{display:flex}.rt-v2 .grid{display:grid}.rt-v2 .hidden{display:none}.rt-v2 .aspect-\[16\/10\]{aspect-ratio:16/10}.rt-v2 .h-10{height:40px}.rt-v2 .h-14{height:56px}.rt-v2 .h-2{height:8px}.rt-v2 .h-2\.5{height:10px}.rt-v2 .h-36{height:144px}.rt-v2 .h-4{height:16px}.rt-v2 .h-44{height:176px}.rt-v2 .h-48{height:192px}.rt-v2 .h-64{height:256px}.rt-v2 .h-7{height:28px}.rt-v2 .h-8{height:32px}.rt-v2 .h-9{height:36px}.rt-v2 .h-full{height:100%}.rt-v2 .max-h-\[92vh\]{max-height:92vh}.rt-v2 .min-h-\[44px\]{min-height:44px}.rt-v2 .w-10{width:40px}.rt-v2 .w-14{width:56px}.rt-v2 .w-2{width:8px}.rt-v2 .w-2\.5{width:10px}.rt-v2 .w-4{width:16px}.rt-v2 .w-7{width:28px}.rt-v2 .w-8{width:32px}.rt-v2 .w-9{width:36px}.rt-v2 .w-full{width:100%}.rt-v2 .min-w-0{min-width:0px}.rt-v2 .min-w-\[680px\]{min-width:680px}.rt-v2 .max-w-7xl{max-width:1280px}.rt-v2 .max-w-\[260px\]{max-width:260px}.rt-v2 .max-w-full{max-width:100%}.rt-v2 .max-w-lg{max-width:512px}.rt-v2 .flex-1{flex:1 1 0%}.rt-v2 .shrink-0{flex-shrink:0}.rt-v2 .border-collapse{border-collapse:collapse}.rt-v2 .cursor-pointer{cursor:pointer}.rt-v2 .grid-cols-1{grid-template-columns:repeat(1, minmax(0, 1fr))}.rt-v2 .grid-cols-2{grid-template-columns:repeat(2, minmax(0, 1fr))}.rt-v2 .grid-rows-2{grid-template-rows:repeat(2, minmax(0, 1fr))}.rt-v2 .flex-col{flex-direction:column}.rt-v2 .flex-wrap{flex-wrap:wrap}.rt-v2 .items-start{align-items:flex-start}.rt-v2 .items-end{align-items:flex-end}.rt-v2 .items-center{align-items:center}.rt-v2 .items-baseline{align-items:baseline}.rt-v2 .justify-center{justify-content:center}.rt-v2 .justify-between{justify-content:space-between}.rt-v2 .gap-1{gap:4px}.rt-v2 .gap-1\.5{gap:6px}.rt-v2 .gap-2{gap:8px}.rt-v2 .gap-2\.5{gap:10px}.rt-v2 .gap-3{gap:12px}.rt-v2 .gap-3\.5{gap:14px}.rt-v2 .gap-4{gap:16px}.rt-v2 .gap-6{gap:24px}.rt-v2 .gap-7{gap:28px}.rt-v2 .space-y-1 > :not([hidden]) ~ :not([hidden]){--tw-space-y-reverse:0;margin-top:calc(4px * calc(1 - var(--tw-space-y-reverse)));margin-bottom:calc(4px * var(--tw-space-y-reverse))}.rt-v2 .space-y-1\.5 > :not([hidden]) ~ :not([hidden]){--tw-space-y-reverse:0;margin-top:calc(6px * calc(1 - var(--tw-space-y-reverse)));margin-bottom:calc(6px * var(--tw-space-y-reverse))}.rt-v2 .space-y-2 > :not([hidden]) ~ :not([hidden]){--tw-space-y-reverse:0;margin-top:calc(8px * calc(1 - var(--tw-space-y-reverse)));margin-bottom:calc(8px * var(--tw-space-y-reverse))}.rt-v2 .space-y-2\.5 > :not([hidden]) ~ :not([hidden]){--tw-space-y-reverse:0;margin-top:calc(10px * calc(1 - var(--tw-space-y-reverse)));margin-bottom:calc(10px * var(--tw-space-y-reverse))}.rt-v2 .space-y-3 > :not([hidden]) ~ :not([hidden]){--tw-space-y-reverse:0;margin-top:calc(12px * calc(1 - var(--tw-space-y-reverse)));margin-bottom:calc(12px * var(--tw-space-y-reverse))}.rt-v2 .space-y-4 > :not([hidden]) ~ :not([hidden]){--tw-space-y-reverse:0;margin-top:calc(16px * calc(1 - var(--tw-space-y-reverse)));margin-bottom:calc(16px * var(--tw-space-y-reverse))}.rt-v2 .space-y-5 > :not([hidden]) ~ :not([hidden]){--tw-space-y-reverse:0;margin-top:calc(20px * calc(1 - var(--tw-space-y-reverse)));margin-bottom:calc(20px * var(--tw-space-y-reverse))}.rt-v2 .space-y-6 > :not([hidden]) ~ :not([hidden]){--tw-space-y-reverse:0;margin-top:calc(24px * calc(1 - var(--tw-space-y-reverse)));margin-bottom:calc(24px * var(--tw-space-y-reverse))}.rt-v2 .divide-y > :not([hidden]) ~ :not([hidden]){--tw-divide-y-reverse:0;border-top-width:calc(1px * calc(1 - var(--tw-divide-y-reverse)));border-bottom-width:calc(1px * var(--tw-divide-y-reverse))}.rt-v2 .divide-slate-100 > :not([hidden]) ~ :not([hidden]){--tw-divide-opacity:1;border-color:rgb(241 245 249 / var(--tw-divide-opacity, 1))}.rt-v2 .overflow-hidden{overflow:hidden}.rt-v2 .overflow-x-auto{overflow-x:auto}.rt-v2 .overflow-y-auto{overflow-y:auto}.rt-v2 .truncate{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}.rt-v2 .whitespace-nowrap{white-space:nowrap}.rt-v2 .rounded{border-radius:4px}.rt-v2 .rounded-2xl{border-radius:16px}.rt-v2 .rounded-full{border-radius:9999px}.rt-v2 .rounded-lg{border-radius:8px}.rt-v2 .rounded-md{border-radius:6px}.rt-v2 .rounded-xl{border-radius:12px}.rt-v2 .border{border-width:1px}.rt-v2 .border-2{border-width:2px}.rt-v2 .border-b{border-bottom-width:1px}.rt-v2 .border-l-2{border-left-width:2px}.rt-v2 .border-t{border-top-width:1px}.rt-v2 .border-amber-200{--tw-border-opacity:1;border-color:rgb(253 248 231 / var(--tw-border-opacity, 1))}.rt-v2 .border-amber-200\/70{border-color:rgb(253 248 231 / 0.7)}.rt-v2 .border-amber-300{--tw-border-opacity:1;border-color:rgb(252 211 77 / var(--tw-border-opacity, 1))}.rt-v2 .border-brand{--tw-border-opacity:1;border-color:rgb(49 130 123 / var(--tw-border-opacity, 1))}.rt-v2 .border-brand\/25{border-color:rgb(49 130 123 / 0.25)}.rt-v2 .border-emerald-200{--tw-border-opacity:1;border-color:rgb(201 225 222 / var(--tw-border-opacity, 1))}.rt-v2 .border-rose-200{--tw-border-opacity:1;border-color:rgb(254 215 170 / var(--tw-border-opacity, 1))}.rt-v2 .border-sky-200{--tw-border-opacity:1;border-color:rgb(186 230 253 / var(--tw-border-opacity, 1))}.rt-v2 .border-slate-100{--tw-border-opacity:1;border-color:rgb(241 245 249 / var(--tw-border-opacity, 1))}.rt-v2 .border-slate-200{--tw-border-opacity:1;border-color:rgb(226 232 240 / var(--tw-border-opacity, 1))}.rt-v2 .border-slate-300{--tw-border-opacity:1;border-color:rgb(203 213 225 / var(--tw-border-opacity, 1))}.rt-v2 .border-teal-200{--tw-border-opacity:1;border-color:rgb(153 246 228 / var(--tw-border-opacity, 1))}.rt-v2 .bg-amber-100{--tw-bg-opacity:1;background-color:rgb(253 248 231 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-amber-50{--tw-bg-opacity:1;background-color:rgb(253 248 231 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-amber-50\/70{background-color:rgb(253 248 231 / 0.7)}.rt-v2 .bg-amber-500{--tw-bg-opacity:1;background-color:rgb(252 211 77 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-black\/85{background-color:rgb(0 0 0 / 0.85)}.rt-v2 .bg-brand{--tw-bg-opacity:1;background-color:rgb(49 130 123 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-brand-accent{--tw-bg-opacity:1;background-color:rgb(252 211 77 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-brand-dark{--tw-bg-opacity:1;background-color:rgb(38 104 98 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-brand-light{--tw-bg-opacity:1;background-color:rgb(238 246 245 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-brand-light\/60{background-color:rgb(238 246 245 / 0.6)}.rt-v2 .bg-brand-light\/70{background-color:rgb(238 246 245 / 0.7)}.rt-v2 .bg-emerald-100{--tw-bg-opacity:1;background-color:rgb(238 246 245 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-emerald-50{--tw-bg-opacity:1;background-color:rgb(238 246 245 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-emerald-50\/60{background-color:rgb(238 246 245 / 0.6)}.rt-v2 .bg-rose-100{--tw-bg-opacity:1;background-color:rgb(255 228 230 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-rose-50\/50{background-color:rgb(255 247 237 / 0.5)}.rt-v2 .bg-sky-50{--tw-bg-opacity:1;background-color:rgb(240 249 255 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-sky-50\/60{background-color:rgb(240 249 255 / 0.6)}.rt-v2 .bg-sky-600{--tw-bg-opacity:1;background-color:rgb(18 34 38 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-sky-900{--tw-bg-opacity:1;background-color:rgb(12 74 110 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-slate-100{--tw-bg-opacity:1;background-color:rgb(241 245 249 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-slate-50{--tw-bg-opacity:1;background-color:rgb(248 250 252 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-slate-900{--tw-bg-opacity:1;background-color:rgb(15 23 42 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-slate-900\/70{background-color:rgb(15 23 42 / 0.7)}.rt-v2 .bg-slate-900\/80{background-color:rgb(15 23 42 / 0.8)}.rt-v2 .bg-teal-50{--tw-bg-opacity:1;background-color:rgb(240 253 250 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-white{--tw-bg-opacity:1;background-color:rgb(255 255 255 / var(--tw-bg-opacity, 1))}.rt-v2 .bg-white\/15{background-color:rgb(255 255 255 / 0.15)}.rt-v2 .bg-white\/95{background-color:rgb(255 255 255 / 0.95)}.rt-v2 .bg-gradient-to-br{background-image:linear-gradient(to bottom right, var(--tw-gradient-stops))}.rt-v2 .bg-gradient-to-r{background-image:linear-gradient(to right, var(--tw-gradient-stops))}.rt-v2 .from-brand{--tw-gradient-from:#31827b var(--tw-gradient-from-position);--tw-gradient-to:rgb(49 130 123 / 0) var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), var(--tw-gradient-to)}.rt-v2 .from-brand-accent{--tw-gradient-from:#fcd34d var(--tw-gradient-from-position);--tw-gradient-to:rgb(252 211 77 / 0) var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), var(--tw-gradient-to)}.rt-v2 .to-amber-600{--tw-gradient-to:#e5b733 var(--tw-gradient-to-position)}.rt-v2 .to-emerald-700{--tw-gradient-to:#266862 var(--tw-gradient-to-position)}.rt-v2 .object-cover{object-fit:cover}.rt-v2 .p-0\.5{padding:2px}.rt-v2 .p-1{padding:4px}.rt-v2 .p-2\.5{padding:10px}.rt-v2 .p-3{padding:12px}.rt-v2 .p-3\.5{padding:14px}.rt-v2 .p-4{padding:16px}.rt-v2 .p-5{padding:20px}.rt-v2 .p-6{padding:24px}.rt-v2 .px-1\.5{padding-left:6px;padding-right:6px}.rt-v2 .px-2{padding-left:8px;padding-right:8px}.rt-v2 .px-2\.5{padding-left:10px;padding-right:10px}.rt-v2 .px-3{padding-left:12px;padding-right:12px}.rt-v2 .px-3\.5{padding-left:14px;padding-right:14px}.rt-v2 .px-4{padding-left:16px;padding-right:16px}.rt-v2 .px-5{padding-left:20px;padding-right:20px}.rt-v2 .py-0\.5{padding-top:2px;padding-bottom:2px}.rt-v2 .py-1{padding-top:4px;padding-bottom:4px}.rt-v2 .py-1\.5{padding-top:6px;padding-bottom:6px}.rt-v2 .py-2{padding-top:8px;padding-bottom:8px}.rt-v2 .py-2\.5{padding-top:10px;padding-bottom:10px}.rt-v2 .py-3{padding-top:12px;padding-bottom:12px}.rt-v2 .py-3\.5{padding-top:14px;padding-bottom:14px}.rt-v2 .py-4{padding-top:16px;padding-bottom:16px}.rt-v2 .py-6{padding-top:24px;padding-bottom:24px}.rt-v2 .py-8{padding-top:32px;padding-bottom:32px}.rt-v2 .pb-1\.5{padding-bottom:6px}.rt-v2 .pb-3{padding-bottom:12px}.rt-v2 .pb-3\.5{padding-bottom:14px}.rt-v2 .pl-4{padding-left:16px}.rt-v2 .pt-1{padding-top:4px}.rt-v2 .pt-1\.5{padding-top:6px}.rt-v2 .pt-2{padding-top:8px}.rt-v2 .pt-2\.5{padding-top:10px}.rt-v2 .pt-3{padding-top:12px}.rt-v2 .pt-3\.5{padding-top:14px}.rt-v2 .pt-4{padding-top:16px}.rt-v2 .text-left{text-align:left}.rt-v2 .text-center{text-align:center}.rt-v2 .text-right{text-align:right}.rt-v2 .font-display{font-family:Be Vietnam Pro, sans-serif}.rt-v2 .text-2xl{font-size:24px;line-height:32px}.rt-v2 .text-3xl{font-size:30px;line-height:36px}.rt-v2 .text-\[10\.5px\]{font-size:10.5px}.rt-v2 .text-\[10px\]{font-size:10px}.rt-v2 .text-\[11\.5px\]{font-size:11.5px}.rt-v2 .text-\[11px\]{font-size:11px}.rt-v2 .text-base{font-size:16px;line-height:24px}.rt-v2 .text-lg{font-size:18px;line-height:28px}.rt-v2 .text-sm{font-size:14px;line-height:20px}.rt-v2 .text-xl{font-size:20px;line-height:28px}.rt-v2 .text-xs{font-size:12px;line-height:16px}.rt-v2 .font-bold{font-weight:700}.rt-v2 .font-extrabold{font-weight:800}.rt-v2 .font-medium{font-weight:500}.rt-v2 .font-semibold{font-weight:600}.rt-v2 .uppercase{text-transform:uppercase}.rt-v2 .leading-none{line-height:1}.rt-v2 .leading-relaxed{line-height:1.625}.rt-v2 .leading-snug{line-height:1.375}.rt-v2 .leading-tight{line-height:1.25}.rt-v2 .tracking-tight{letter-spacing:-0.025em}.rt-v2 .text-amber-300{--tw-text-opacity:1;color:rgb(252 211 77 / var(--tw-text-opacity, 1))}.rt-v2 .text-amber-50{--tw-text-opacity:1;color:rgb(253 248 231 / var(--tw-text-opacity, 1))}.rt-v2 .text-amber-700{--tw-text-opacity:1;color:rgb(229 183 51 / var(--tw-text-opacity, 1))}.rt-v2 .text-amber-800{--tw-text-opacity:1;color:rgb(229 183 51 / var(--tw-text-opacity, 1))}.rt-v2 .text-amber-900{--tw-text-opacity:1;color:rgb(18 34 38 / var(--tw-text-opacity, 1))}.rt-v2 .text-amber-950{--tw-text-opacity:1;color:rgb(69 26 3 / var(--tw-text-opacity, 1))}.rt-v2 .text-brand{--tw-text-opacity:1;color:rgb(49 130 123 / var(--tw-text-opacity, 1))}.rt-v2 .text-emerald-100{--tw-text-opacity:1;color:rgb(238 246 245 / var(--tw-text-opacity, 1))}.rt-v2 .text-emerald-200{--tw-text-opacity:1;color:rgb(201 225 222 / var(--tw-text-opacity, 1))}.rt-v2 .text-emerald-700{--tw-text-opacity:1;color:rgb(38 104 98 / var(--tw-text-opacity, 1))}.rt-v2 .text-emerald-950{--tw-text-opacity:1;color:rgb(2 44 34 / var(--tw-text-opacity, 1))}.rt-v2 .text-rose-600{--tw-text-opacity:1;color:rgb(224 161 0 / var(--tw-text-opacity, 1))}.rt-v2 .text-rose-700{--tw-text-opacity:1;color:rgb(201 144 0 / var(--tw-text-opacity, 1))}.rt-v2 .text-rose-800{--tw-text-opacity:1;color:rgb(159 18 57 / var(--tw-text-opacity, 1))}.rt-v2 .text-sky-700{--tw-text-opacity:1;color:rgb(18 34 38 / var(--tw-text-opacity, 1))}.rt-v2 .text-sky-900{--tw-text-opacity:1;color:rgb(12 74 110 / var(--tw-text-opacity, 1))}.rt-v2 .text-sky-950{--tw-text-opacity:1;color:rgb(8 47 73 / var(--tw-text-opacity, 1))}.rt-v2 .text-slate-300{--tw-text-opacity:1;color:rgb(203 213 225 / var(--tw-text-opacity, 1))}.rt-v2 .text-slate-400{--tw-text-opacity:1;color:rgb(148 163 184 / var(--tw-text-opacity, 1))}.rt-v2 .text-slate-500{--tw-text-opacity:1;color:rgb(100 116 139 / var(--tw-text-opacity, 1))}.rt-v2 .text-slate-600{--tw-text-opacity:1;color:rgb(71 85 105 / var(--tw-text-opacity, 1))}.rt-v2 .text-slate-700{--tw-text-opacity:1;color:rgb(51 65 85 / var(--tw-text-opacity, 1))}.rt-v2 .text-slate-800{--tw-text-opacity:1;color:rgb(30 41 59 / var(--tw-text-opacity, 1))}.rt-v2 .text-slate-900{--tw-text-opacity:1;color:rgb(15 23 42 / var(--tw-text-opacity, 1))}.rt-v2 .text-teal-700{--tw-text-opacity:1;color:rgb(38 104 98 / var(--tw-text-opacity, 1))}.rt-v2 .text-teal-950{--tw-text-opacity:1;color:rgb(4 47 46 / var(--tw-text-opacity, 1))}.rt-v2 .text-white{--tw-text-opacity:1;color:rgb(255 255 255 / var(--tw-text-opacity, 1))}.rt-v2 .underline{-webkit-text-decoration-line:underline;text-decoration-line:underline}.rt-v2 .antialiased{-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale}.rt-v2 .accent-brand{accent-color:#31827b}.rt-v2 .shadow{--tw-shadow:0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);--tw-shadow-colored:0 1px 3px 0 var(--tw-shadow-color), 0 1px 2px -1px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.rt-v2 .shadow-2xl{--tw-shadow:0 25px 50px -12px rgb(0 0 0 / 0.25);--tw-shadow-colored:0 25px 50px -12px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.rt-v2 .shadow-\[0_-4px_20px_rgba\(0\2c 0\2c 0\2c 0\.08\)\]{--tw-shadow:0 -4px 20px rgba(0,0,0,0.08);--tw-shadow-colored:0 -4px 20px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.rt-v2 .shadow-lg{--tw-shadow:0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);--tw-shadow-colored:0 10px 15px -3px var(--tw-shadow-color), 0 4px 6px -4px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.rt-v2 .shadow-md{--tw-shadow:0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);--tw-shadow-colored:0 4px 6px -1px var(--tw-shadow-color), 0 2px 4px -2px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.rt-v2 .shadow-sm{--tw-shadow:0 1px 2px 0 rgb(0 0 0 / 0.05);--tw-shadow-colored:0 1px 2px 0 var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.rt-v2 .shadow-xl{--tw-shadow:0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);--tw-shadow-colored:0 20px 25px -5px var(--tw-shadow-color), 0 8px 10px -6px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.rt-v2 .shadow-amber-500\/25{--tw-shadow-color:rgb(252 211 77 / 0.25);--tw-shadow:var(--tw-shadow-colored)}.rt-v2 .shadow-brand\/20{--tw-shadow-color:rgb(49 130 123 / 0.2);--tw-shadow:var(--tw-shadow-colored)}.rt-v2 .shadow-brand\/25{--tw-shadow-color:rgb(49 130 123 / 0.25);--tw-shadow:var(--tw-shadow-colored)}.rt-v2 .ring-4{--tw-ring-offset-shadow:var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color);--tw-ring-shadow:var(--tw-ring-inset) 0 0 0 calc(4px + var(--tw-ring-offset-width)) var(--tw-ring-color);box-shadow:var(--tw-ring-offset-shadow), var(--tw-ring-shadow), var(--tw-shadow, 0 0 #0000)}.rt-v2 .ring-white{--tw-ring-opacity:1;--tw-ring-color:rgb(255 255 255 / var(--tw-ring-opacity, 1))}.rt-v2 .backdrop-blur-md{--tw-backdrop-blur:blur(12px);-webkit-backdrop-filter:var(--tw-backdrop-blur) var(--tw-backdrop-brightness) var(--tw-backdrop-contrast) var(--tw-backdrop-grayscale) var(--tw-backdrop-hue-rotate) var(--tw-backdrop-invert) var(--tw-backdrop-opacity) var(--tw-backdrop-saturate) var(--tw-backdrop-sepia);backdrop-filter:var(--tw-backdrop-blur) var(--tw-backdrop-brightness) var(--tw-backdrop-contrast) var(--tw-backdrop-grayscale) var(--tw-backdrop-hue-rotate) var(--tw-backdrop-invert) var(--tw-backdrop-opacity) var(--tw-backdrop-saturate) var(--tw-backdrop-sepia)}.rt-v2 .backdrop-blur-sm{--tw-backdrop-blur:blur(4px);-webkit-backdrop-filter:var(--tw-backdrop-blur) var(--tw-backdrop-brightness) var(--tw-backdrop-contrast) var(--tw-backdrop-grayscale) var(--tw-backdrop-hue-rotate) var(--tw-backdrop-invert) var(--tw-backdrop-opacity) var(--tw-backdrop-saturate) var(--tw-backdrop-sepia);backdrop-filter:var(--tw-backdrop-blur) var(--tw-backdrop-brightness) var(--tw-backdrop-contrast) var(--tw-backdrop-grayscale) var(--tw-backdrop-hue-rotate) var(--tw-backdrop-invert) var(--tw-backdrop-opacity) var(--tw-backdrop-saturate) var(--tw-backdrop-sepia)}.rt-v2 .transition{transition-property:color, background-color, border-color, fill, stroke, opacity, box-shadow, transform, filter, -webkit-text-decoration-color, -webkit-backdrop-filter;transition-property:color, background-color, border-color, text-decoration-color, fill, stroke, opacity, box-shadow, transform, filter, backdrop-filter;transition-property:color, background-color, border-color, text-decoration-color, fill, stroke, opacity, box-shadow, transform, filter, backdrop-filter, -webkit-text-decoration-color, -webkit-backdrop-filter;transition-timing-function:cubic-bezier(0.4, 0, 0.2, 1);transition-duration:150ms}.rt-v2 .duration-200{transition-duration:200ms}.rt-v2 .duration-300{transition-duration:300ms}.rt-v2 .duration-500{transition-duration:500ms}.rt-v2 .selection\:bg-brand-light *::selection{--tw-bg-opacity:1;background-color:rgb(238 246 245 / var(--tw-bg-opacity, 1))}.rt-v2 .selection\:text-brand *::selection{--tw-text-opacity:1;color:rgb(49 130 123 / var(--tw-text-opacity, 1))}.rt-v2 .selection\:bg-brand-light::selection{--tw-bg-opacity:1;background-color:rgb(238 246 245 / var(--tw-bg-opacity, 1))}.rt-v2 .selection\:text-brand::selection{--tw-text-opacity:1;color:rgb(49 130 123 / var(--tw-text-opacity, 1))}.rt-v2 .hover\:-translate-y-1:hover{--tw-translate-y:-4px;transform:translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}.rt-v2 .hover\:scale-105:hover{--tw-scale-x:1.05;--tw-scale-y:1.05;transform:translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}.rt-v2 .hover\:border-brand:hover{--tw-border-opacity:1;border-color:rgb(49 130 123 / var(--tw-border-opacity, 1))}.rt-v2 .hover\:border-brand\/30:hover{border-color:rgb(49 130 123 / 0.3)}.rt-v2 .hover\:bg-amber-100:hover{--tw-bg-opacity:1;background-color:rgb(253 248 231 / var(--tw-bg-opacity, 1))}.rt-v2 .hover\:bg-amber-50:hover{--tw-bg-opacity:1;background-color:rgb(253 248 231 / var(--tw-bg-opacity, 1))}.rt-v2 .hover\:bg-amber-600:hover{--tw-bg-opacity:1;background-color:rgb(229 183 51 / var(--tw-bg-opacity, 1))}.rt-v2 .hover\:bg-brand-dark:hover{--tw-bg-opacity:1;background-color:rgb(38 104 98 / var(--tw-bg-opacity, 1))}.rt-v2 .hover\:bg-brand-light:hover{--tw-bg-opacity:1;background-color:rgb(238 246 245 / var(--tw-bg-opacity, 1))}.rt-v2 .hover\:bg-emerald-100:hover{--tw-bg-opacity:1;background-color:rgb(238 246 245 / var(--tw-bg-opacity, 1))}.rt-v2 .hover\:bg-slate-200:hover{--tw-bg-opacity:1;background-color:rgb(226 232 240 / var(--tw-bg-opacity, 1))}.rt-v2 .hover\:bg-slate-50:hover{--tw-bg-opacity:1;background-color:rgb(248 250 252 / var(--tw-bg-opacity, 1))}.rt-v2 .hover\:bg-white\/25:hover{background-color:rgb(255 255 255 / 0.25)}.rt-v2 .hover\:text-amber-900:hover{--tw-text-opacity:1;color:rgb(18 34 38 / var(--tw-text-opacity, 1))}.rt-v2 .hover\:text-brand:hover{--tw-text-opacity:1;color:rgb(49 130 123 / var(--tw-text-opacity, 1))}.rt-v2 .hover\:text-slate-900:hover{--tw-text-opacity:1;color:rgb(15 23 42 / var(--tw-text-opacity, 1))}.rt-v2 .hover\:underline:hover{-webkit-text-decoration-line:underline;text-decoration-line:underline}.rt-v2 .hover\:opacity-90:hover{opacity:0.9}.rt-v2 .hover\:shadow-xl:hover{--tw-shadow:0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);--tw-shadow-colored:0 20px 25px -5px var(--tw-shadow-color), 0 8px 10px -6px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.rt-v2 .hover\:brightness-95:hover{--tw-brightness:brightness(.95);filter:var(--tw-blur) var(--tw-brightness) var(--tw-contrast) var(--tw-grayscale) var(--tw-hue-rotate) var(--tw-invert) var(--tw-saturate) var(--tw-sepia) var(--tw-drop-shadow)}.rt-v2 .focus\:border-brand:focus{--tw-border-opacity:1;border-color:rgb(49 130 123 / var(--tw-border-opacity, 1))}.rt-v2 .focus\:outline-none:focus{outline:2px solid transparent;outline-offset:2px}.rt-v2 .group:hover .group-hover\:scale-105{--tw-scale-x:1.05;--tw-scale-y:1.05;transform:translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}@media (min-width: 640px){.rt-v2 .sm\:inline{display:inline}.rt-v2 .sm\:h-80{height:320px}.rt-v2 .sm\:h-96{height:384px}.rt-v2 .sm\:w-48{width:192px}.rt-v2 .sm\:w-56{width:224px}.rt-v2 .sm\:w-auto{width:auto}.rt-v2 .sm\:max-w-lg{max-width:512px}.rt-v2 .sm\:grid-cols-2{grid-template-columns:repeat(2, minmax(0, 1fr))}.rt-v2 .sm\:grid-cols-3{grid-template-columns:repeat(3, minmax(0, 1fr))}.rt-v2 .sm\:grid-cols-4{grid-template-columns:repeat(4, minmax(0, 1fr))}.rt-v2 .sm\:flex-row{flex-direction:row}.rt-v2 .sm\:items-center{align-items:center}.rt-v2 .sm\:p-6{padding:24px}.rt-v2 .sm\:px-6{padding-left:24px;padding-right:24px}.rt-v2 .sm\:text-3xl{font-size:30px;line-height:36px}.rt-v2 .sm\:text-\[13px\]{font-size:13px}.rt-v2 .sm\:text-sm{font-size:14px;line-height:20px}.rt-v2 .sm\:text-xl{font-size:20px;line-height:28px}}@media (min-width: 768px){.rt-v2 .md\:grid-cols-2{grid-template-columns:repeat(2, minmax(0, 1fr))}.rt-v2 .md\:grid-cols-3{grid-template-columns:repeat(3, minmax(0, 1fr))}}@media (min-width: 1024px){.rt-v2 .lg\:col-span-2{grid-column:span 2 / span 2}.rt-v2 .lg\:col-span-4{grid-column:span 4 / span 4}.rt-v2 .lg\:col-span-5{grid-column:span 5 / span 5}.rt-v2 .lg\:col-span-7{grid-column:span 7 / span 7}.rt-v2 .lg\:col-span-8{grid-column:span 8 / span 8}.rt-v2 .lg\:hidden{display:none}.rt-v2 .lg\:grid-cols-12{grid-template-columns:repeat(12, minmax(0, 1fr))}.rt-v2 .lg\:grid-cols-3{grid-template-columns:repeat(3, minmax(0, 1fr))}.rt-v2 .lg\:grid-cols-4{grid-template-columns:repeat(4, minmax(0, 1fr))}}@media (min-width: 1280px){.rt-v2 .xl\:inline-flex{display:inline-flex}}.rt-v2{
      font-family: 'Be Vietnam Pro', sans-serif;
      background-color: #FAFAF8;
      color: #0F172A;
    }.rt-v2 h1, .rt-v2 h2, .rt-v2 h3, .rt-v2 h4, .rt-v2 .font-display{
      font-family: 'Be Vietnam Pro', 'sans-serif';
    }.rt-v2 .no-scrollbar::-webkit-scrollbar{ display: none; }.rt-v2 .no-scrollbar{ -ms-overflow-style: none; scrollbar-width: none; }@media print{.rt-v2 *{ visibility: hidden; }.rt-v2 #bookingModalPrintArea, .rt-v2 #bookingModalPrintArea *{ visibility: visible; }.rt-v2 #bookingModalPrintArea{
        position: fixed;
        left: 0;
        top: 0;
        width: 100%;
        background: #fff;
        box-shadow: none;
      }}.rt-v2 .rt-banner-2{
      position: relative;
      isolation: isolate;
      overflow: hidden;
      background: #122226;
      padding: 72px 20px;
      color: #fff;
    }.rt-v2 .rt-b2-photo, .rt-v2 .rt-banner-2::before{ position: absolute; inset: 0; }.rt-v2 .rt-b2-photo{ width: 100%; height: 100%; object-fit: cover; z-index: -2; }.rt-v2 .rt-banner-2::before{
      content: "";
      z-index: -1;
      background: linear-gradient(90deg, rgba(18, 68, 59, 0.94) 0%, rgba(30, 107, 93, 0.78) 48%, rgba(18, 68, 59, 0.18) 100%);
    }.rt-v2 .rt-b2-wrap{ max-width: 1200px; margin: 0 auto; }.rt-v2 .rt-b2-content{ max-width: 630px; }.rt-v2 .rt-b2-badge{
      display: inline-block; background: rgba(252,211,77,0.18); border: 1px solid rgba(252,211,77,0.45);
      color: #fcd34d; font-size: 12px; font-weight: 700; padding: 6px 14px; border-radius: 999px; margin-bottom: 16px;
    }.rt-v2 .rt-b2-title{ font-family: 'Be Vietnam Pro', sans-serif; font-size: 40px; line-height: 1.2; font-weight: 800; margin: 0 0 14px; }.rt-v2 .rt-b2-title span{ color: #fcd34d; }.rt-v2 .rt-b2-desc{ font-size: 15.5px; line-height: 1.65; color: rgba(255,255,255,0.9); margin: 0 0 22px; }.rt-v2 .rt-b2-pills{ display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 26px; }.rt-v2 .rt-b2-pill{ background: rgba(255,255,255,0.14); backdrop-filter: blur(6px); padding: 7px 14px; border-radius: 999px; font-size: 13px; font-weight: 600; }.rt-v2 .rt-b2-bar{
      display: flex; flex-wrap: wrap; gap: 10px; background: #fff; padding: 10px;
      border-radius: 16px; box-shadow: 0 16px 36px rgba(0,0,0,0.22);
    }.rt-v2 .rt-b2-bar :is(select, .rt-v2 input){
      flex: 1 1 170px; min-width: 0; height: 44px; border: 1px solid #e2e8f0;
      border-radius: 10px; padding: 0 14px; font-size: 13.5px; color: #0f172a; background: #fff;
    }.rt-v2 .rt-b2-bar button{
      height: 44px; padding: 0 20px; border-radius: 10px;
      background: #31827b; color: #fff; font-size: 14px; font-weight: 700; cursor: pointer;
    }.rt-v2 .rt-b2-bar button:hover{ background: #266862; }.rt-v2 .rt-b2-bar :is(button, .rt-v2 input, .rt-v2 select):focus-visible{ outline: 2px solid #31827b; outline-offset: 2px; }.rt-v2 #tour-catalog-filters{ scroll-margin-top: 110px; }@media (max-width: 768px){.rt-v2 .rt-banner-2{ padding: 48px 20px; }.rt-v2 .rt-banner-2::before{ background: rgba(18, 68, 59, 0.80); }.rt-v2 .rt-b2-title{ font-size: 28px; }}@media (max-width: 540px){.rt-v2 .rt-b2-bar{ flex-direction: column; }.rt-v2 .rt-b2-bar :is(select, .rt-v2 input){ flex: none; width: 100%; }}.rt-v2 .rt-banner-3{
      position: relative; isolation: isolate; overflow: hidden;
      background: #122226; padding: 68px 20px; color: #fff; text-align: center;
    }.rt-v2 .rt-b3-photo, .rt-v2 .rt-banner-3::before{ position: absolute; inset: 0; }.rt-v2 .rt-b3-photo{ width: 100%; height: 100%; object-fit: cover; z-index: -2; }.rt-v2 .rt-banner-3::before{
      content: ""; z-index: -1;
      background: linear-gradient(180deg, rgba(16, 62, 54, 0.86) 0%, rgba(24, 86, 74, 0.82) 100%);
    }.rt-v2 .rt-b3-wrap{ max-width: 960px; margin: 0 auto; }.rt-v2 .rt-b3-badge{
      display: inline-block; background: rgba(255,255,255,0.14); border: 1px solid rgba(255,255,255,0.25);
      color: #fcd34d; font-size: 12px; font-weight: 700; padding: 6px 16px; border-radius: 999px; margin-bottom: 14px;
    }.rt-v2 .rt-b3-title{ font-family: 'Be Vietnam Pro', sans-serif; font-size: 38px; line-height: 1.22; font-weight: 800; margin: 0 0 12px; }.rt-v2 .rt-b3-title span{ color: #fcd34d; }.rt-v2 .rt-b3-sub{ font-size: 15px; color: rgba(255,255,255,0.88); margin: 0 0 24px; }.rt-v2 .rt-b3-moods{ display: flex; flex-wrap: wrap; justify-content: center; gap: 10px; margin-bottom: 24px; }.rt-v2 .rt-b3-mood{
      background: rgba(255,255,255,0.13); border: 1px solid rgba(255,255,255,0.28);
      color: #fff; padding: 10px 18px; border-radius: 999px;
      font-size: 13.5px; font-weight: 600; cursor: pointer; transition: background 0.2s, color 0.2s;
    }.rt-v2 .rt-b3-mood:is(:hover, .rt-v2 [aria-pressed="true"]){ background: #fff; color: #31827b; border-color: #fff; }.rt-v2 .rt-b3-mood:focus-visible{ outline: 2px solid #fff; outline-offset: 2px; }.rt-v2 .rt-b3-search{
      display: flex; gap: 10px; max-width: 720px; margin: 0 auto; background: #fff;
      padding: 8px; border-radius: 999px; box-shadow: 0 16px 36px rgba(0,0,0,0.22);
    }.rt-v2 .rt-b3-search input{ flex: 1; min-width: 0; padding: 0 20px; font-size: 14px; color: #0f172a; border-radius: 999px; }.rt-v2 .rt-b3-search button{
      background: #31827b; color: #fff; padding: 12px 26px; border-radius: 999px;
      font-size: 14px; font-weight: 700; cursor: pointer; white-space: nowrap;
    }.rt-v2 .rt-b3-search button:hover{ background: #266862; }.rt-v2 .rt-b3-search :is(input, .rt-v2 button):focus-visible{ outline: 2px solid #31827b; outline-offset: 2px; }.rt-v2 #combo-catalog-filters{ scroll-margin-top: 110px; }@media (max-width: 640px){.rt-v2 .rt-banner-3{ padding: 48px 20px; }.rt-v2 .rt-b3-title{ font-size: 26px; }.rt-v2 .rt-b3-search{ flex-direction: column; border-radius: 16px; }.rt-v2 .rt-b3-search input{ flex: none; height: 44px; }}.rt-v2 .rt-banner-1{
      background: linear-gradient(135deg, #266862 0%, #31827b 55%, #31827b 100%);
      padding: 44px 20px 52px;
      color: #fff;
    }.rt-v2 .rt-banner-1 :is(h1, .rt-v2 button, .rt-v2 input, .rt-v2 select){ font-family: 'Be Vietnam Pro', sans-serif; }.rt-v2 .rt-b1-wrap{ max-width: 1200px; margin: 0 auto; }.rt-v2 .rt-b1-grid{ display: grid; grid-template-columns: minmax(0, 1.05fr) minmax(0, 1fr); gap: 32px; align-items: center; }.rt-v2 .rt-b1-badge{
      display: inline-flex; align-items: center; gap: 6px;
      background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.2);
      color: #fcd34d; font-size: 12px; font-weight: 700; letter-spacing: 0.5px;
      padding: 6px 14px; border-radius: 999px; margin-bottom: 16px;
    }.rt-v2 .rt-b1-title{ font-size: 38px; line-height: 1.22; font-weight: 800; margin: 0 0 14px; color: #fff; }.rt-v2 .rt-b1-title span{ color: #fcd34d; }.rt-v2 .rt-b1-desc{ font-size: 15px; line-height: 1.65; color: rgba(255,255,255,0.88); margin: 0 0 24px; }.rt-v2 .rt-b1-stats{ display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; }.rt-v2 .rt-b1-stat{ background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.16); border-radius: 14px; padding: 14px 16px; }.rt-v2 .rt-b1-stat strong{ display: block; font-size: 20px; font-weight: 800; color: #fcd34d; margin-bottom: 2px; }.rt-v2 .rt-b1-stat span{ font-size: 12.5px; color: rgba(255,255,255,0.85); }.rt-v2 .rt-b1-collage{
      display: grid; grid-template-columns: minmax(0, 1.15fr) minmax(0, 1fr);
      grid-template-rows: repeat(2, 165px); gap: 14px;
    }.rt-v2 .rt-banner-1 .rt-b1-card{
      position: relative; border-radius: 18px; overflow: hidden;
      border: 2px solid rgba(255,255,255,0.22); display: block;
      background: #266862; box-shadow: 0 14px 30px rgba(0,0,0,0.22);
    }.rt-v2 .rt-b1-card.large{ grid-row: 1 / 3; }.rt-v2 .rt-b1-card img{ width: 100%; height: 100%; object-fit: cover; display: block; transition: transform 0.45s ease; }.rt-v2 .rt-b1-card:hover img{ transform: scale(1.06); }.rt-v2 .rt-b1-hover-cta{
      position: absolute; bottom: 12px; right: 12px;
      background: #31827b; color: #fff;
      font-size: 12px; font-weight: 700; padding: 7px 14px; border-radius: 999px;
      opacity: 0; transform: translateY(6px); transition: opacity 0.25s ease, transform 0.25s ease;
    }.rt-v2 .rt-b1-card:is(:hover, .rt-v2 :focus-visible) .rt-b1-hover-cta{ opacity: 1; transform: translateY(0); }.rt-v2 .rt-b1-search{
      margin-top: 28px; background: #fff; border-radius: 20px; padding: 18px 22px;
      color: #1e293b; box-shadow: 0 18px 40px rgba(0,0,0,0.18);
    }.rt-v2 .rt-b1-tabs{ display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 14px; align-items: center; }.rt-v2 .rt-banner-1 .rt-b1-tab{
      background: #f1f5f9; color: #334155; padding: 8px 16px;
      border-radius: 999px; font-size: 13px; font-weight: 700;
    }.rt-v2 .rt-banner-1 .rt-b1-tab[aria-pressed="true"]{ background: #31827b; color: #fff; }.rt-v2 .rt-b1-note{ margin-left: auto; font-size: 12px; color: #64748b; }.rt-v2 .rt-b1-fields{ display: grid; grid-template-columns: minmax(0, 1.2fr) minmax(0, 1fr) minmax(0, 1.2fr) auto; gap: 12px; align-items: end; }.rt-v2 .rt-b1-field label{ display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 5px; }.rt-v2 .rt-b1-field :is(select, .rt-v2 input){
      width: 100%; height: 44px; border: 1px solid #cbd5e1; border-radius: 12px;
      padding: 0 14px; font-size: 13.5px; color: #0f172a; background: #fff;
    }.rt-v2 .rt-banner-1 .rt-b1-btn{
      height: 44px; padding: 0 24px; border-radius: 12px; background: #31827b;
      color: #fff; font-size: 14px; font-weight: 700; white-space: nowrap; transition: background 0.2s;
    }.rt-v2 .rt-banner-1 .rt-b1-btn:hover{ background: #266862; }.rt-v2 .rt-banner-1 :is(button, .rt-v2 input, .rt-v2 select):focus-visible{ outline: 2px solid #31827b; outline-offset: 2px; }.rt-v2 .rt-banner-1 .rt-b1-card:focus-visible{ outline-color: #fff; }@media (max-width: 900px){.rt-v2 .rt-b1-grid, .rt-v2 .rt-b1-fields{ grid-template-columns: minmax(0, 1fr); }.rt-v2 .rt-b1-title{ font-size: 28px; }.rt-v2 .rt-b1-collage{ grid-template-rows: repeat(2, 140px); }.rt-v2 .rt-b1-note{ display: none; }}@media (max-width: 480px){.rt-v2 .rt-b1-stats{ gap: 8px; }.rt-v2 .rt-b1-stat{ padding: 10px 8px; }.rt-v2 .rt-b1-search{ padding: 16px; }}.rt-v2 .rt-b1-search :is(.rt-b2-bar, .rt-v2 .rt-b3-search){ max-width: none; margin: 0; padding: 0; box-shadow: none; background: none; border-radius: 0; }.rt-v2 .rt-b1-search .rt-b3-search input{ height: 44px; border: 1px solid #cbd5e1; border-radius: 12px; padding: 0 14px; }.rt-v2 .rt-b1-search .rt-b3-search button{ border-radius: 12px; }
.rt-v2 > div.bg-rooty-ocean:first-child, .rt-v2 > div:first-child.text-xs, .rt-v2 #navbar, .rt-v2 .rt-site-footer,.rt-v2 > .fixed.bottom-5.right-5, .rt-v2 > header > div:first-child.bg-brand-green,.rt-v2 button[onclick^="openBannerMediaModal"], .rt-v2 .btn-hero-video, .rt-v2 .site-header, .rt-v2 #mobile-drawer { display: none !important; }
.rt-v2 > header.sticky { position: relative; z-index: 5; }
.rt-v2 { font-family: "Be Vietnam Pro", system-ui, sans-serif; }
.rt-v2 :is(button, input, select, textarea) { font-family: inherit; }
.rt-v2 #cd-tier-view, .rt-v2 #cd-tier-island { display: none !important; }
.rt-banner-1.rt-b1-ngoai { background: none !important; padding: 0 20px !important; margin: -34px auto 0 !important; max-width: 1240px; position: relative; z-index: 15; color: #1e293b !important; }
.rt-banner-1.rt-b1-ngoai .rt-b1-search { margin-top: 0; border: 1px solid #e2e8f0; border-radius: 24px; }
@media (max-width: 640px) { .rt-banner-1.rt-b1-ngoai { margin-top: -26px !important; padding: 0 12px !important; } }

/* Thanh tìm kiếm dùng chung (unified-search.js): 4 cột desktop · 2 cột tablet · 1 cột điện thoại */
.rt-usb-cu { display: none !important; }
.rt-usb {
  display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) minmax(0, 1.3fr) auto; gap: 10px; align-items: end;
  font-family: 'Be Vietnam Pro', system-ui, sans-serif; color: #0f172a; text-align: left;
}
.rt-usb-o { display: flex; flex-direction: column; gap: 4px; min-width: 0; }
.rt-usb-o label { font-size: 11.5px; font-weight: 700; color: #475569; letter-spacing: .01em; }
.rt-usb-o label span { color: #fcd34d; }
.rt-usb-o :is(select, input) {
  width: 100%; height: 40px; border: 1px solid #cbd5e1; border-radius: 10px; background: #fff; padding: 0 12px;
  font: 500 13px/1.2 'Be Vietnam Pro', system-ui, sans-serif; color: #0f172a; text-overflow: ellipsis; margin: 0; box-shadow: none;
}
.rt-usb-o select { appearance: none; -webkit-appearance: none; padding-right: 30px; cursor: pointer;
  background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 20 20' fill='none' stroke='%2332685b' stroke-width='2.4'%3E%3Cpath d='M5 7.5l5 5 5-5'/%3E%3C/svg%3E") no-repeat right 11px center; }
.rt-usb-o :is(select, input):focus { outline: none; border-color: #31827b; box-shadow: 0 0 0 3px rgba(50, 104, 91, .25); }
.rt-usb .rt-usb-nut {
  height: 40px; padding: 0 18px; border: 0; border-radius: 10px; background: var(--usb-nut, #31827b) !important; color: #fff !important; cursor: pointer;
  font: 800 13.5px/1 'Be Vietnam Pro', system-ui, sans-serif; white-space: nowrap; transition: filter .2s, transform .2s;
  box-shadow: 0 8px 18px -8px var(--usb-nut, #31827b);
}
.rt-usb-nut:hover { filter: brightness(.92); transform: translateY(-1px); }
.rt-usb-nut:focus-visible { outline: 3px solid #fcd34d; outline-offset: 2px; }
@media (max-width: 1023px) { .rt-usb { grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); } }
@media (max-width: 640px) {
  .rt-usb { grid-template-columns: minmax(0, 1fr); gap: 12px; }
  .rt-usb-nut { width: 100%; }
}
/* Bộ lọc của mẫu bên dưới trùng với thanh dùng chung → ẩn (thanh mới điều khiển chúng); Combo bỏ cả thanh «Chọn nhanh khách sạn» (chị Hân 11/12/2026) */
#tour-filters, #tour-catalog-filters, #combo-catalog-filters { display: none !important; }
/* khung trắng chứa thanh: gọn hơn */
.rt-banner-1.rt-b1-ngoai .rt-b1-search { padding: 12px 16px; border-radius: 18px; }
/* Menu xổ «Tour trọn gói» / «Combo Phú Quốc»: 3 Ngày 2 Đêm · 4 Ngày 3 Đêm (?thoi-luong=…, URL gốc giữ nguyên) */
.rt-hdr .rt-menu-xo { position: relative; display: flex; align-items: center; }
.rt-hdr .rt-menu-xo > a::after { content: ' ▾'; font-size: 10px; color: #64748b; }
.rt-hdr .rt-menu-con {
  position: absolute; top: 100%; left: -12px; min-width: 190px; padding: 8px; margin-top: 10px; background: #fff; border: 1px solid #e2e8f0;
  border-radius: 14px; box-shadow: 0 18px 36px -12px rgba(15, 23, 42, .22); display: none; flex-direction: column; z-index: 60;
}
.rt-hdr .rt-menu-con::before { content: ''; position: absolute; left: 0; right: 0; top: -12px; height: 12px; }
.rt-hdr .rt-menu-xo:is(:hover, :focus-within) .rt-menu-con { display: flex; }
.rt-hdr .desktop-menu .rt-menu-con a { padding: 9px 12px; border-radius: 10px; font-size: 13px; font-weight: 600; }
.rt-hdr .desktop-menu .rt-menu-con a:hover { background: #eef6f5; color: #31827b; }
.rt-hdr .mobile-nav-list a.rt-nav-con { padding-left: 34px; font-size: 13px; font-weight: 600; color: #475569; }
/* Banner danh mục (Tour trong ngày, Tour trọn gói, Combo, Vé, Dịch vụ): nền xanh #275b4f theo mẫu chị Hân gửi 11/12/2026 (thay nền tối #122226) */
.rt-banner-1:not(.rt-b1-ngoai) { background: linear-gradient(135deg, #285d51 0%, #275b4f 55%, #26584d 100%) !important; }
.rt-v2 section[class*="bg-gradient-to"][class*="from-brand-greenDark"] { background: linear-gradient(135deg, #285d51 0%, #275b4f 55%, #26584d 100%) !important; }
.rt-v2 section[class*="from-brand-greenDark"] > div.absolute[class*="from-brand-greenDark"] { background: linear-gradient(to right, rgba(39, 91, 79, .96), rgba(39, 91, 79, .88), rgba(40, 93, 81, .6)) !important; }
/* Dòng chữ tuyến điểm trên thẻ tour/combo (in hoa): luôn xanh ngọc trầm #31827b (bộ màu 11/12/2026) */
.rt-v2 .card-meta, .rt-v2 .card-meta.accent { color: #31827b !important; }
/* Trang Dịch vụ: khung tìm nằm đè mép dưới banner như các trang danh mục (unified-search.js) */
.rt-v2 .rt-dv-ngoai { position: relative; z-index: 15; max-width: 1280px; margin: -34px auto 0; padding: 0 16px; }
@media (min-width: 640px) { .rt-v2 .rt-dv-ngoai { padding: 0 24px; } }
@media (max-width: 640px) { .rt-v2 .rt-dv-ngoai { margin-top: -26px; padding: 0 12px; } }
/* Khung tìm Dịch vụ gọn lại (chị Hân 11/12/2026): bớt khoảng đệm, ô cao 40px, chữ 13px như thanh tìm các trang khác */
.rt-v2 .rt-dv-ngoai > div { padding: 12px 16px !important; border-radius: 18px !important; }
.rt-v2 .rt-dv-ngoai :is(input, select) { height: 40px !important; min-height: 0 !important; font-size: 13px !important; padding-top: 0 !important; padding-bottom: 0 !important; }
.rt-v2 .rt-dv-ngoai button { font-size: 13px !important; padding-top: 7px !important; padding-bottom: 7px !important; min-height: 0 !important; }
.rt-v2 .rt-dv-ngoai form button[type="submit"], .rt-v2 .rt-dv-ngoai button[class*="h-1"] { height: 40px !important; }
.rt-v2 .rt-dv-ngoai label { font-size: 11.5px !important; margin-bottom: 3px !important; }
.rt-v2 .rt-dv-ngoai [class*="mb-4"], .rt-v2 .rt-dv-ngoai [class*="mb-5"] { margin-bottom: 10px !important; }
.rt-v2 .rt-dv-ngoai [class*="gap-4"] { gap: 10px !important; }
/* Trang Combo / Tour trọn gói: bỏ thanh tab «1. Danh mục Tour · 2. Danh mục Combo · 3. Chi tiết Tour · 4. Chi tiết Combo» (chị Hân 11/12/2026);
   đi giữa các mục bằng menu chung + nút trên thẻ */
.rt-v2 header:has(.nav-pill) { display: none !important; }
/* Nút trên thẻ tour / combo / vé: nhạt (nền xanh nhạt, chữ xanh), rê chuột thì đậm xanh chữ trắng (chị Hân 11/12/2026) */
.rt-v2 :is(.btn-card, .btn-book), .rt-v2 :is(#tourCatalogGrid, #comboCatalogGrid) article button, .rt-ticket-catalog .rt-card-cta,
.rt-v2 button.px-4.rounded-xl.bg-brand-green.inline-flex.shadow-sm {
  background: #eef6f5 !important; color: #31827b !important; border: 1px solid #c9e1de !important; box-shadow: none !important;
  transition: background .2s, color .2s, border-color .2s;
}
.rt-v2 :is(.btn-card, .btn-book):hover, .rt-v2 :is(#tourCatalogGrid, #comboCatalogGrid) article button:hover,
.rt-ticket-catalog .rt-card:is(:hover, :focus-visible) .rt-card-cta, .rt-v2 button.px-4.rounded-xl.bg-brand-green.inline-flex.shadow-sm:hover {
  background: #31827b !important; color: #fff !important; border-color: #31827b !important;
}
/* Trang Dịch vụ: bỏ thanh tab «Tổng quan · Khách sạn & Resort · Vé máy bay · Thuê xe» (chị Hân 11/12/2026) — vào từng mục bằng menu xổ «Dịch vụ» */
.rt-v2 header:has(.nav-tab) { display: none !important; }
/* Breadcrumb các trang danh mục: cùng kiểu thanh breadcrumb trang Dịch vụ */
.rt-bc { background: #fff; border-bottom: 1px solid #e2e8f0; font-family: 'Be Vietnam Pro', system-ui, sans-serif; }
.rt-bc-wrap { max-width: 1280px; margin: 0 auto; padding: 10px 16px; display: flex; flex-wrap: wrap; align-items: center; gap: 6px; font-size: 12px; color: #64748b; line-height: 1.4; }
@media (min-width: 640px) { .rt-bc-wrap { padding: 10px 24px; } }
.rt-bc a { color: #64748b; font-weight: 500; text-decoration: none; }
.rt-bc a:hover { color: #31827b; }
.rt-bc-sep { color: #94a3b8; }
.rt-bc-nay { color: #31827b; font-weight: 600; }
/* Vé tham quan: breadcrumb đã ra thanh riêng → ẩn dòng breadcrumb trong banner */
.rt-co-bc .rt-ticket-catalog .rt-banner-1 .rt-crumb { display: none; }
/* Nút viên thuốc danh mục con (Tất cả · 3N2Đ · 4N3Đ) cạnh dòng «Hiển thị N …» — trỏ về URL danh mục con có sẵn */
.rt-pill-dm { display: flex; flex-wrap: wrap; gap: 8px; }
.rt-pill-dm a { padding: 6px 14px; border-radius: 999px; border: 1px solid #c9e1de; background: #fff; color: #31827b; font-size: 12.5px; font-weight: 700; text-decoration: none; white-space: nowrap; transition: background .2s, color .2s; }
.rt-pill-dm a:hover { background: #eef6f5; }
.rt-pill-dm a.on { background: #31827b; border-color: #31827b; color: #fff; }
/* Vé tham quan: dòng «Hiển thị N / N vé» cách thanh tìm kiếm 32px như các trang danh mục khác */
.rt-ticket-catalog .rt-count { margin-top: 30px !important; }
/* Vé tham quan: hàng nút Tất cả / Nam Đảo / Bắc Đảo + «Hiển thị N / N vé» */
.rt-ticket-catalog .rt-ve-hang { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; margin: 30px 0 18px; }
.rt-ticket-catalog .rt-ve-hang .rt-count { margin: 0 !important; }
/* Trang chủ: khung đánh giá kéo ngang */
.rt-v2 #sec-review .rt-rv-keo { display: flex !important; gap: 20px; overflow-x: auto; scroll-snap-type: x mandatory; scrollbar-width: none; padding-bottom: 6px; cursor: grab; }
.rt-v2 #sec-review .rt-rv-keo::-webkit-scrollbar { display: none; }
.rt-v2 #sec-review .rt-rv-keo.dang-keo { cursor: grabbing; scroll-snap-type: none; user-select: none; }
.rt-v2 #sec-review .rt-rv-keo > .review-card { flex: 0 0 calc((100% - 40px) / 3); scroll-snap-align: start; }
@media (max-width: 1023px) { .rt-v2 #sec-review .rt-rv-keo > .review-card { flex-basis: calc((100% - 20px) / 2); } }
@media (max-width: 640px) { .rt-v2 #sec-review .rt-rv-keo > .review-card { flex-basis: 86%; } }
.rt-v2 #sec-review .rt-rv-nut { display: flex; justify-content: center; gap: 10px; margin-top: 16px; }
.rt-v2 #sec-review .rt-rv-nut button { width: 40px; height: 40px; border-radius: 999px; border: 1px solid #c9e1de; background: #fff; color: #31827b; font-size: 22px; line-height: 1; cursor: pointer; }
.rt-v2 #sec-review .rt-rv-nut button:hover { background: #31827b; color: #fff; border-color: #31827b; }
/* Chọn ngôn ngữ + tiền tệ trên thanh menu (tien-te.js) */
.rt-hdr .rt-tt-cum { display: flex; gap: 6px; align-items: center; }
.rt-hdr .header-actions > .rt-tt-cum { margin-right: 4px; }
@media (max-width: 1023px) { .rt-hdr .header-actions > .rt-tt-cum { display: none; } }
.rt-hdr .rt-tt { position: relative; }
.rt-hdr .rt-tt-nut { display: inline-flex; align-items: center; gap: 4px; padding: 7px 11px; border-radius: 999px; border: 1px solid #e2e8f0; background: #fff; color: #334155; font-size: 12.5px; font-weight: 600; white-space: nowrap; }
.rt-hdr .rt-tt-nut i { font-style: normal; color: #31827b; }
.rt-hdr .rt-tt-nut span { font-size: 9px; color: #94a3b8; }
.rt-hdr .rt-tt-nut:hover, .rt-hdr .rt-tt.mo .rt-tt-nut { border-color: #31827b; }
.rt-hdr .rt-tt-menu { display: none; position: absolute; right: 0; top: calc(100% + 8px); min-width: 200px; background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; box-shadow: 0 18px 36px -12px rgba(15,23,42,.22); padding: 6px; z-index: 70; }
.rt-hdr .rt-tt.mo .rt-tt-menu { display: block; }
.rt-hdr .rt-tt-menu a { display: flex; align-items: baseline; gap: 6px; padding: 8px 10px; border-radius: 10px; font-size: 13px; color: #334155; }
.rt-hdr .rt-tt-menu a b { min-width: 34px; color: #0f172a; }
.rt-hdr .rt-tt-menu a small { margin-left: auto; font-size: 11px; color: #94a3b8; }
.rt-hdr .rt-tt-menu a:hover { background: #eef6f5; }
.rt-hdr .rt-tt-menu a.on { background: #eef6f5; color: #31827b; }
.rt-hdr .rt-tt-menu a.on b { color: #31827b; }
.rt-hdr .rt-tt-ghi { margin: 4px 6px 2px; padding-top: 6px; border-top: 1px solid #f1f5f9; font-size: 11px; line-height: 1.4; color: #64748b; }
.rt-hdr #rt-hdr-drawer .rt-tt-menu { left: 0; right: auto; top: auto; bottom: calc(100% + 8px); }
/* Thanh menu chật khi có thêm VI / VND: màn 1024–1399px chỉ hiện biểu tượng 📞 ở nút hotline (số vẫn đọc được qua aria / bấm gọi) */
@media (max-width: 1399px) { .rt-hdr .header-actions .btn-hotline span:last-child { display: none; } .rt-hdr .rt-tt-nut span { display: none; } .rt-hdr .rt-tt-nut { padding: 7px 9px; } }
/* Menu 9 mục (thêm Về Rooty Trip, Liên hệ): màn 1240–1499px chữ menu nhỏ lại, khoảng cách hẹp để không tràn */
@media (max-width: 1699px) {
  .rt-hdr .desktop-menu { gap: 11px !important; }
  .rt-hdr .desktop-menu a { font-size: 12.5px !important; }
  .rt-hdr .brand-sub { display: none; }
}
@media (max-width: 1339px) { .rt-hdr .desktop-menu { gap: 9px !important; } .rt-hdr .desktop-menu a { font-size: 12px !important; } .rt-hdr .header-actions .btn-hotline { display: none !important; } }
@media (max-width: 1599px) { .rt-hdr .header-actions .btn-hotline span:last-child { display: none; } }
/* Chi tiết tour trong ngày: bỏ thanh mục «Giới thiệu & Điểm nhấn · Lịch trình… · Đặt tour ngay» (chị Hân 11/12/2026) */
.rt-v2 header:has(nav[aria-label="Điều hướng chính"]) { display: none !important; }
/* Chi tiết Tour trọn gói / Combo: khung ảnh cao hơn */
@media (min-width: 640px) { .rt-v2 div:has(> #cd-main-img), .rt-v2 div:has(> #td-main-img) { height: 460px !important; } }
/* Lịch trình từng ngày (Tour trọn gói): thẻ NGÀY + nhãn bữa ăn + dòng thời gian (chị Hân 11/12/2026) */
.rt-v2 #td-itinerary-list { gap: 14px; }
.rt-v2 #td-itinerary-list .td-day-box { border: 1px solid #e2e8f0 !important; border-radius: 16px !important; background: #fff; }
.rt-v2 #td-itinerary-list .td-day-box > button { background: #fff !important; flex-direction: column; align-items: flex-start !important; gap: 8px !important; padding: 16px 18px 12px !important; }
.rt-v2 #td-itinerary-list .td-day-box > button > div > span:first-child { background: #275b4f !important; color: #fff !important; border-radius: 8px; padding: 5px 11px; font-size: 13px; letter-spacing: .02em; }
.rt-v2 #td-itinerary-list .td-day-box > button > div > span:last-child { font-size: 16px !important; font-weight: 800; color: #0f172a; }
.rt-v2 #td-itinerary-list .td-day-box > button > span { background: #fdf8e7 !important; color: #4a3800 !important; border: 1px solid #f3e1a6; }
.rt-v2 #td-itinerary-list .td-day-body { border-top: 1px solid #f1f5f9 !important; padding: 14px 18px 18px 22px !important; }
.rt-v2 #td-itinerary-list .td-day-body > div { border-left: 2px solid #e2e8f0 !important; padding-left: 20px !important; }
.rt-v2 #td-itinerary-list .td-day-body > div > div > span { background: #fcd34d !important; width: 11px !important; height: 11px !important; left: -26.5px !important; top: 5px !important; box-shadow: 0 0 0 4px #fff; }
.rt-v2 #td-itinerary-list .td-day-body > div > div > div:first-of-type { font-size: 13.5px !important; color: #31827b !important; }
.rt-v2 #td-itinerary-list .td-day-body > div > div > div:last-of-type { font-size: 15px !important; color: #334155 !important; line-height: 1.6 !important; }
.rt-v2 #td-itinerary-list .td-day-body > div > div > div:first-of-type:empty { display: none; }
.rt-v2 .rt-it-sub { margin: 6px 0 0; padding-left: 18px; list-style: disc; }
.rt-v2 .rt-it-sub li { margin: 3px 0; }
.rt-v2 .rt-it-sub li::marker { color: #31827b; }
/* 4 ô điểm nổi bật đầu trang chi tiết Tour trọn gói / Combo */
.rt-v2 .rt-q4 { display: grid !important; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px !important; font-family: 'Be Vietnam Pro', system-ui, sans-serif; }
@media (max-width: 1023px) { .rt-v2 .rt-q4 { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 480px) { .rt-v2 .rt-q4 { grid-template-columns: minmax(0, 1fr); } }
.rt-v2 .rt-q { border: 1px solid #c9e1de; background: #fff; border-radius: 14px; padding: 12px 14px; min-width: 0; }
.rt-v2 .rt-q-nhan { font-size: 11px; font-weight: 800; letter-spacing: .04em; color: #31827b; margin-bottom: 4px; }
.rt-v2 .rt-q-noi { font-size: 14px; font-weight: 700; color: #0f172a; line-height: 1.4; overflow-wrap: anywhere; }
.rt-v2 .rt-q-phu { font-size: 11.5px; font-style: italic; color: #64748b; margin-top: 3px; }
.rt-v2 .rt-q.vang { background: #fdf8e7; border-color: #fcd34d; }
.rt-v2 .rt-q.vang .rt-q-nhan { color: #8a6a00; }
.rt-v2 .rt-q.cam { background: #fdf1ee; border-color: #DC143C; }
.rt-v2 .rt-q.cam .rt-q-nhan { color: #c2503a; }
/* Chi tiết Tour trọn gói / Combo: bỏ phần khách sạn trong khung đặt (tóm tắt khách sạn từng đêm) */
.rt-v2 div:has(> #td-sb-nights-summary), .rt-v2 div:has(> #cd-sb-nights-summary) { display: none !important; }
/* Khung ảnh chi tiết Tour trọn gói / Combo / Tour trong ngày: nền trắng (không lộ dải xanh dưới ảnh), cột ảnh nhỏ cao bằng ảnh lớn */
.rt-v2 .grid:has(> div > #td-main-img), .rt-v2 .grid:has(> div > #cd-main-img), .rt-v2 .grid:has(> div [class*="phóng to"]) { background: #fff !important; }
.rt-v2 .grid:has(> div > #td-main-img) > div, .rt-v2 .grid:has(> div > #cd-main-img) > div { background-color: #fff; }
@media (min-width: 640px) { .rt-v2 .grid:has(> div > #td-main-img) > .grid, .rt-v2 .grid:has(> div > #cd-main-img) > .grid { height: 460px !important; } }
/* Chi tiết tour trong ngày: khung ảnh cao 460px như chi tiết Tour trọn gói / Combo (chị Hân 11/12/2026) */
@media (min-width: 768px) { .rt-v2 .grid:has(> div [class*="phóng to"]) > div, .rt-v2 .grid.shadow-card:has(.group.cursor-pointer) > div { height: 460px !important; } }
/* Bảng xổ của ô chọn (chon-dep.js) — thay bảng xổ mặc định của trình duyệt */
.rt-dd { position: fixed; z-index: 2147483000; overflow-y: auto; background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 6px;
  box-shadow: 0 20px 40px -14px rgba(15, 23, 42, .28), 0 2px 6px rgba(15, 23, 42, .06); font: 500 13.5px/1.35 'Be Vietnam Pro', system-ui, sans-serif; color: #1e293b;
  animation: rt-dd-vao .12s ease-out; scrollbar-width: thin; }
@keyframes rt-dd-vao { from { opacity: 0; transform: translateY(-4px); } to { opacity: 1; transform: none; } }
.rt-dd-o { position: relative; padding: 9px 34px 9px 12px; border-radius: 10px; cursor: pointer; white-space: nowrap; }
.rt-dd-o.dang { background: #eef6f5; color: #266862; }
.rt-dd-o.on { color: #31827b; font-weight: 700; }
.rt-dd-o.on::after { content: '✓'; position: absolute; right: 12px; top: 50%; transform: translateY(-50%); color: #31827b; font-weight: 800; }
.rt-dd-o.tat { color: #94a3b8; cursor: not-allowed; }
.rt-dd-nhom { padding: 8px 12px 4px; font-size: 11px; font-weight: 800; letter-spacing: .04em; text-transform: uppercase; color: #94a3b8; }
select[data-rt-dd-mo] { border-color: #31827b !important; box-shadow: 0 0 0 3px rgba(49, 130, 123, .18) !important; }
/* Lịch chọn ngày (lich-dep.js) — cùng kiểu bảng xổ */
.rt-lich { width: 300px; padding: 12px; overflow: visible; }
.rt-lich-dau { display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px; }
.rt-lich-dau strong { font-size: 14px; color: #0f172a; }
.rt-lich-dau button { width: 32px; height: 32px; border-radius: 10px; border: 1px solid #e2e8f0; background: #fff; color: #31827b; font-size: 18px; line-height: 1; cursor: pointer; }
.rt-lich-dau button:hover { background: #eef6f5; }
.rt-lich-luoi { display: grid; grid-template-columns: repeat(7, 1fr); gap: 3px; }
.rt-lich-thu { text-align: center; font-size: 11px; font-weight: 800; color: #94a3b8; padding: 4px 0; }
.rt-lich-ngay { height: 36px; border: 0; border-radius: 10px; background: none; font: 600 13px/1 'Be Vietnam Pro', system-ui, sans-serif; color: #1e293b; cursor: pointer; }
.rt-lich-ngay:hover:not(:disabled) { background: #eef6f5; color: #266862; }
.rt-lich-ngay.nay { box-shadow: inset 0 0 0 1.5px #c9e1de; }
.rt-lich-ngay.on { background: #31827b !important; color: #fff !important; }
.rt-lich-ngay:disabled { color: #cbd5e1; cursor: not-allowed; }
.rt-lich-chan { display: flex; justify-content: space-between; margin-top: 8px; padding-top: 8px; border-top: 1px solid #f1f5f9; }
.rt-lich-chan button { border: 0; background: none; color: #31827b; font: 700 12.5px 'Be Vietnam Pro', system-ui, sans-serif; cursor: pointer; padding: 4px 6px; border-radius: 8px; }
.rt-lich-chan button:hover { background: #eef6f5; }
input[type="date"][data-rt-dd-mo] { border-color: #31827b !important; box-shadow: 0 0 0 3px rgba(49, 130, 123, .18) !important; }
/* Ô tìm tên khách sạn (Dịch vụ): viền xanh khi gõ */
#rt-ks-ten:focus { border-color: #31827b !important; box-shadow: 0 0 0 3px rgba(49, 130, 123, .18); }
/* Form Contact Form 7 ẩn ngoài màn hình (không display:none — Turnstile / CF7 cần form hiển thị) */
.rt-cb-cf7 { position: absolute; left: -10000px; top: 0; width: 320px; height: 90px; overflow: hidden; }
.rt-v2 .rt-cb-loi { margin: 0; font-size: 12.5px; font-weight: 600; color: #DC143C; }
.rt-v2 .rt-cb-loi[hidden] { display: none; }
.rt-v2 .rt-ts { margin: 2px 0; min-height: 66px; }
.rt-v2 #modalSubmitBtn:disabled { opacity: .6; cursor: wait; }
.rt-v2 #comboCatalogGrid h3 a { color: inherit; text-decoration: none; }
/* Chặng vé máy bay / tàu / phà + chọn nhanh phân bổ khách sạn dạng ô chọn sổ xuống (như tour trọn gói) */
.rt-v2 .rt-route-nhan { display: block; font-size: 12px; font-weight: 700; color: #475569; margin: 4px 0 6px; }
.rt-v2 .rt-route-sel { width: 100%; max-width: 460px; padding: 10px 36px 10px 12px; border: 1.5px solid #cbd5e1; border-radius: 12px; background: #fff; font: 700 14px 'Be Vietnam Pro', sans-serif; color: #164e49; margin-bottom: 14px; cursor: pointer; }
.rt-v2 .rt-route-sel:focus { outline: none; border-color: #31827b; box-shadow: 0 0 0 3px rgba(49, 130, 123, .15); }
.rt-v2 .rt-preset-sel { max-width: 360px; margin: 2px 0 6px; }
/* Hộp tóm tắt combo: hiện khách sạn từng đêm (bản mẫu ẩn bằng .rt-v2 div:has(> #cd-sb-nights-summary)) */
.rt-v2 aside div:has(> #cd-sb-nights-summary) { display: block !important; }
/* Link «Xem phòng & giá» dưới ô chọn khách sạn */
.rt-v2 .rt-ks-xem a { display: inline-block; margin-top: 4px; font-size: 12px; font-weight: 700; color: #1f6f68; text-decoration: underline; }
/* Mục «Combo bao gồm» lấy từ Single Product */
.rt-v2 .rt-cb-bg p { margin: 0 0 4px; }
.rt-v2 .rt-cb-bg ul { list-style: none; padding: 0; margin: 0; }
.rt-v2 .rt-cb-bg a { color: #1f6f68; text-decoration: underline; }

/* Ngưng bán (ô trong khung «giao diện mới» của sản phẩm) */
.rt-sp-ngung #td-btn-hold,.rt-sp-ngung #td-btn-consult,.rt-sp-ngung #cd-btn-hold,.rt-sp-ngung #cd-btn-consult,.rt-sp-ngung #mob-btn-hold,.rt-sp-ngung #mob-btn-consult{display:none!important}
.rt-v2 .rt-ngung-tin{margin:0 0 8px;padding:10px 12px;border-radius:12px;background:#fef3f2;border:1px solid #fecdca;color:#b42318;font-size:13px;line-height:1.5;font-weight:600}
.rt-v2 .rt-ngung-goi{display:block;text-align:center;padding:10px 14px;border-radius:12px;background:#0f766e;color:#fff!important;font-weight:800;font-size:13px;text-decoration:none}
.rt-v2 .rt-ngung-gia{color:#b42318!important}
/* Nút «Xem thêm combo» dưới danh sách combo (chị Hân 30/12/2026) */
.rt-v2 .rt-cb-xem-them { text-align: center; margin: 22px 0 6px; }
.rt-v2 .rt-cb-xem-them button { padding: 11px 26px; border-radius: 999px; border: 2px solid #1B4D3E; background: #fff; color: #1B4D3E; font-weight: 800; font-size: 14px; cursor: pointer; }
.rt-v2 .rt-cb-xem-them button:hover { background: #1B4D3E; color: #fff; }
/* Điện thoại — gọn như trang Tour trong ngày (chị Hân 29/12/2026): thẻ 2 cột kiểu Klook, thanh mục dính ở trang chi tiết,
   nút chat nổi trên thanh đặt. Dùng chung: trang chủ, Tour trọn gói, Combo (reports/mobile-chung, các build.py chèn vào CSS trang). */
.rt-mnav { display: none; }
@media (max-width: 639px) {
  /* Danh mục Tour trọn gói / Combo: lưới 2 cột, thẻ gọn — ảnh vuông, tên 2 dòng, giá + nút */
  .rt-v2 :is(#tourCatalogGrid, #comboCatalogGrid) { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; gap: 10px !important; }
  .rt-v2 :is(#tourCatalogGrid, #comboCatalogGrid) > article { border-radius: 12px !important; box-shadow: none !important; min-width: 0 !important; }
  .rt-v2 :is(#tourCatalogGrid, #comboCatalogGrid) > article:hover { transform: none !important; }
  .rt-v2 :is(#tourCatalogGrid, #comboCatalogGrid) > article > div:first-child { aspect-ratio: 1 / 1 !important; }
  .rt-v2 :is(#tourCatalogGrid, #comboCatalogGrid) > article > div:first-child > span { font-size: 10px !important; padding: 2px 6px !important; border-radius: 6px !important; max-width: calc(100% - 12px); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .rt-v2 :is(#tourCatalogGrid, #comboCatalogGrid) > article > div:first-child > span:first-of-type { top: 6px !important; left: 6px !important; }
  .rt-v2 :is(#tourCatalogGrid, #comboCatalogGrid) > article > div:first-child > span:nth-of-type(2) { top: 6px !important; right: 6px !important; }
  .rt-v2 :is(#tourCatalogGrid, #comboCatalogGrid) > article > div:first-child > span:last-of-type { bottom: 6px !important; left: 6px !important; }
  .rt-v2 :is(#tourCatalogGrid, #comboCatalogGrid) > article > div:last-child { padding: 8px 10px 10px !important; }
  .rt-v2 :is(#tourCatalogGrid, #comboCatalogGrid) > article h3 { font-size: 13.5px !important; line-height: 1.35 !important; min-height: 36px !important; margin-bottom: 4px !important; }
  .rt-v2 :is(#tourCatalogGrid, #comboCatalogGrid) > article > div:last-child > div:not(:last-child) { display: none !important; }
  .rt-v2 :is(#tourCatalogGrid, #comboCatalogGrid) > article > div:last-child > div:last-child { border-top: 0 !important; padding-top: 2px !important; display: grid !important; grid-template-columns: minmax(0, 1fr) auto; align-items: center; gap: 6px; }
  .rt-v2 :is(#tourCatalogGrid, #comboCatalogGrid) > article > div:last-child > div:last-child > div > div { display: none !important; }
  .rt-v2 :is(#tourCatalogGrid, #comboCatalogGrid) > article > div:last-child > div:last-child strong { font-size: 15px !important; line-height: 1.2; }
  .rt-v2 :is(#tourCatalogGrid, #comboCatalogGrid) > article button { font-size: 0 !important; padding: 6px 10px !important; border-radius: 8px !important; line-height: 1.2 !important; }
  .rt-v2 :is(#tourCatalogGrid, #comboCatalogGrid) > article button::after { content: 'Xem'; font-size: 11.5px; }

  /* Trang chủ: khối tour / combo 2 cột, thẻ gọn */
  .rt-v2 :is(#sec-tours, #sec-combo) .cards-grid-3 { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; gap: 10px !important; }
  .rt-v2 :is(#sec-tours, #sec-combo) .product-card { border-radius: 12px; box-shadow: none; min-width: 0 !important; width: auto !important; }
  .rt-v2 :is(#sec-tours, #sec-combo) .product-card:hover { transform: none; }
  .rt-v2 :is(#sec-tours, #sec-combo) .card-thumb { aspect-ratio: 1 / 1 !important; height: auto !important; }
  .rt-v2 :is(#sec-tours, #sec-combo) .card-badge { top: 6px; left: 6px; font-size: 10px; padding: 2px 7px; max-width: calc(100% - 12px); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .rt-v2 :is(#sec-tours, #sec-combo) .card-time-pill { left: 6px; bottom: 6px; font-size: 10px; padding: 2px 6px; }
  .rt-v2 :is(#sec-tours, #sec-combo) .card-body { padding: 8px 10px 10px !important; gap: 4px; }
  .rt-v2 :is(#sec-tours, #sec-combo) :is(.card-meta, .card-text, .price-unit) { display: none !important; }
  .rt-v2 :is(#sec-tours, #sec-combo) .card-title { font-size: 13.5px !important; line-height: 1.35 !important; min-height: 36px; margin: 0 0 2px !important;
    display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
  .rt-v2 :is(#sec-tours, #sec-combo) .card-footer { border-top: 0 !important; padding-top: 0 !important; margin-top: auto; gap: 6px; flex-wrap: nowrap; align-items: flex-end; }
  .rt-v2 :is(#sec-tours, #sec-combo) .price-now { font-size: 15px !important; }
  .rt-v2 :is(#sec-tours, #sec-combo) .price-old { font-size: 11px !important; }
  .rt-v2 :is(#sec-tours, #sec-combo) .btn-card { padding: 6px 10px !important; font-size: 11.5px !important; border-radius: 8px !important; white-space: nowrap; }
}
@media (max-width: 767px) {
  /* Trang chi tiết: thanh mục dính dưới menu (như «Giới thiệu · Lịch trình · Bao gồm» của Tour trong ngày) */
  .rt-mnav { display: flex; position: sticky; top: var(--rt-hdr, 60px); z-index: 30; gap: 4px; overflow-x: auto; background: #fff; border-bottom: 1px solid #e2e8f0;
    padding: 8px 12px; margin: 0 -16px 12px; scrollbar-width: none; -webkit-overflow-scrolling: touch; }
  .rt-mnav::-webkit-scrollbar { display: none; }
  .rt-mnav a { flex: 0 0 auto; white-space: nowrap; font-size: 13px; font-weight: 600; color: #334155; padding: 6px 12px; border-radius: 999px; text-decoration: none; }
  .rt-mnav a.on { background: #e6f2f0; color: #1f6f68; }
  /* 4 ô đầu trang chi tiết: 2 × 2 */
  .rt-v2 .rt-q4 { display: grid !important; grid-template-columns: repeat(2, minmax(0, 1fr)) !important; gap: 8px !important; }
  .rt-v2 .rt-q4 .rt-q { padding: 10px !important; font-size: 12.5px !important; line-height: 1.4; min-width: 0; }
  .rt-v2 .rt-q4 .rt-q-nhan { font-size: 10px !important; }
  /* Điểm nhấn: danh sách gọn */
  .rt-v2 :is(#td-highlights-grid, #cd-highlights-grid) { gap: 6px !important; }
  .rt-v2 :is(#td-highlights-grid, #cd-highlights-grid) > div { padding: 8px 10px !important; gap: 10px !important; align-items: center !important; }
  .rt-v2 :is(#td-highlights-grid, #cd-highlights-grid) > div > div:first-child { width: 28px !important; height: 28px !important; font-size: 14px !important; border-radius: 8px !important; }
  .rt-v2 :is(#td-highlights-grid, #cd-highlights-grid) > div > div:last-child > div:first-child { display: none !important; }
  .rt-v2 :is(#td-highlights-grid, #cd-highlights-grid) > div > div:last-child > div:last-child { margin-top: 0 !important; font-size: 13px !important; font-weight: 700 !important; }
}
/* Nút chat / avatar / lên đầu trang nổi phía trên thanh đặt dưới đáy (trang có thanh đặt) */
@media (max-width: 980px) {
  html.rt-co-mbar :is(.gsb-buttons, #pancake-chat-plugin-root, .back-to-top) { bottom: 84px !important; }
  html.rt-co-mbar .pc-contact-bar { bottom: 150px !important; }
}
RTCB;
?>
</style>
<script>window.RT_CB_SP = <?php echo wp_json_encode( rooty_cb_sp(), $j ); ?>;
window.RT_CB_CHI_TIET = <?php echo wp_json_encode( $slug ); ?>;
window.RT_CB_CHU = <?php echo wp_json_encode( (object) rooty_cb_chu(), $j ); ?>;
<?php if ( '' !== $slug ) : ?>window.RT_CB_KS = <?php echo wp_json_encode( rooty_cb_ks(), $j ); ?>;
window.RT_CB_MUA = <?php echo wp_json_encode( rooty_cb_mua(), $j ); ?>;
<?php if ( function_exists( 'rooty_tg_tau' ) ) : // giá + giờ tàu nhập ở page 2496 tab «Vé tàu (dùng cho mọi tour)» — snippet tour trọn gói #89496 ?>window.RT_TG_TAU = <?php echo wp_json_encode( rooty_tg_tau(), $j ); ?>;<?php endif; ?><?php else : ?>window.RT_CB_DS = <?php echo wp_json_encode( rooty_cb_ds_nd( (string) $loc ), $j ); ?>;<?php endif; ?></script>
<script id="rt-cb-phu">
<?php echo <<<'RTCB'
document.addEventListener('DOMContentLoaded', function () {
  var chinh = document.querySelector('.rt-hdr .site-header');
  document.querySelectorAll('.rt-v2 header').forEach(function (h) {
    if (h.classList.contains('site-header') || getComputedStyle(h).display === 'none') return;
    var la = [].filter.call(h.querySelectorAll('*'), function (e) { return !e.children.length && /rooty trip/i.test(e.textContent); })[0];
    while (la && la !== h && !/^(A|BUTTON)$/.test(la.tagName)) la = la.parentElement;
    if (la && la !== h) la.style.display = 'none';
    h.querySelectorAll('a[href^="tel:"]').forEach(function (a) { a.style.display = 'none'; });
    [].forEach.call(h.querySelectorAll('*'), function (e) { if (!e.children.length && /^Hotline/i.test(e.textContent.trim())) { var o = e.closest('a, button, [class*="rounded"]'); if (o && o !== h) o.style.display = 'none'; } });
    if (chinh && getComputedStyle(h).position === 'sticky') h.style.top = chinh.offsetHeight + 'px';
  });
  document.querySelectorAll('.rt-banner-1').forEach(function (b) {
    var t = b.querySelector('.rt-b1-search');
    if (!t) return;
    var o = document.createElement('div');
    o.className = 'rt-b1-ngoai rt-banner-1';
    o.appendChild(t);
    b.after(o);
  });
});
/* Rooty · Thanh tìm kiếm dùng chung (UnifiedSearchBar) — 3 ô + 1 nút, nằm đè mép dưới banner 4 trang danh mục
 * (Tour trong ngày, Tour trọn gói, Combo, Vé tham quan). Mỗi trang đổi nhãn, danh sách lọc theo pageType; nút «Tìm … Ngay» màu cam #E0A100 ở mọi trang (chị Hân 11/12/2026).
 * Danh sách lọc + số đếm lấy từ dữ liệu thật của trang (không có tour/combo/vé nào thì không có mục lọc đó).
 * Bộ lọc cũ của mẫu (trong banner và thanh lọc bên dưới) ẩn đi, thanh mới điều khiển chúng → không lặp bộ lọc.
 * ?thoi-luong=3n2d|4n3d (menu xổ Tour trọn gói / Combo) → chọn sẵn Ô 2 và lọc ngay, URL gốc + canonical giữ nguyên.
 */
document.addEventListener('DOMContentLoaded', function () {
  var canon = document.querySelector('link[rel="canonical"]');
  if (canon && /[?#]/.test(canon.getAttribute('href'))) canon.setAttribute('href', canon.getAttribute('href').split(/[?#]/)[0]);

  var TL = { '2n1d': '2N1Đ', '3n2d': '3N2Đ', '4n3d': '4N3Đ' };
  var thamTL = TL[(new URLSearchParams(location.search).get('thoi-luong') || '').toLowerCase()] || '';
  function chuan(s) { return String(s || '').normalize('NFD').replace(/[̀-ͯ]/g, '').replace(/đ/gi, 'd').toLowerCase().trim(); }
  function dem(ds, f) { return ds.filter(f).length; }
  function gioDau(t) { return (String(t).match(/\d{2}:\d{2}/) || [''])[0]; }
  function khoang(ds) {  // giờ đón sớm nhất – muộn nhất của một nhóm tour
    var g = ds.map(function (t) { return gioDau(t.timeText); }).filter(Boolean).sort();
    return !g.length ? '' : (g[0] === g[g.length - 1] ? g[0] : g[0] + '–' + g[g.length - 1]);
  }
  function loaiVe(cat) {
    if (/cáp treo/i.test(cat)) return 'cap';
    if (/công viên chủ đề|vườn thú|safari/i.test(cat)) return 'park';
    if (/show/i.test(cat)) return 'show';
    return 'bien';
  }

  var TRANG = {
    'tour-ngay': function () {
      var ds = TOURS_DATA;
      var sang = ds.filter(function (t) { return t.timeCategory === 'morning'; }), chieu = ds.filter(function (t) { return t.timeCategory === 'afternoon'; });
      return {
        nut: 'Tìm Tour Ngay →', mau: '#E0A100', dich: '#tours-grid',
        o1: ['🧭', 'Tuyến khu vực', [['all', 'Tất cả (' + ds.length + ' tour)'],
          ['nam-dao', 'Nam Đảo – 4 đảo, Hòn Thơm (' + dem(ds, function (t) { return t.regionKey === 'nam-dao'; }) + ')'],
          ['bac-dao', 'Bắc Đảo – Rạch Vẹm, VinWonders (' + dem(ds, function (t) { return t.regionKey === 'bac-dao'; }) + ')']]],
        o2: ['🕒', 'Thời gian khởi hành', [['all', 'Mọi khung giờ'],
          ['morning', 'Sáng ' + khoang(sang) + ' (' + sang.length + ')'],
          ['afternoon', 'Chiều – tối ' + khoang(chieu) + ' (' + chieu.length + ')']]],
        o3: ['🔍', 'Từ khóa', 'VD: 4 đảo, Rạch Vẹm'],
        loc: function (a, b, kw) {
          currentRegion = a;
          currentTimeFilter = b;
          document.getElementById('tour-search-input').value = kw;
          handleFilterChange();
        }
      };
    },
    'tour-tron-goi': function () {
      var ds = TOURS;
      var TEN = { 'Phú Quốc': 'Đón tại Phú Quốc', 'Rạch Giá / Hà Tiên': 'Rạch Giá / Hà Tiên (vé tàu)' };
      var di = ds.map(function (t) { return t.origin; }).filter(function (x, i, a) { return a.indexOf(x) === i; });
      return {
        nut: 'Tìm Tour Ngay →', mau: '#E0A100', dich: '#tourCatalogGrid',
        o1: ['📍', 'Điểm khởi hành', [['all', 'Tất cả (' + ds.length + ' tour)']].concat(di.map(function (x) {
          return [x, (TEN[x] || x) + ' (' + dem(ds, function (t) { return t.origin === x; }) + ')'];
        }))],
        o2: ['🗓️', 'Thời lượng', [['all', 'Tất cả thời lượng'],
          ['3N2Đ', '3 Ngày 2 Đêm (' + dem(ds, function (t) { return t.duration === '3N2Đ'; }) + ')'],
          ['4N3Đ', '4 Ngày 3 Đêm (' + dem(ds, function (t) { return t.duration === '4N3Đ'; }) + ')']]],
        o3: ['🔍', 'Từ khóa', 'Tên hoặc mã tour, VD: CT7'],
        loc: function (a, b, kw) {
          document.getElementById('tourOriginSelect').value = a;
          document.getElementById('tourSearchInput').value = kw;
          setTourFilter(b);
        }
      };
    },
    'combo': function () {
      var ds = COMBOS;
      return {
        nut: 'Tìm Combo Ngay →', mau: '#E0A100', dich: '#comboCatalogGrid',
        o1: ['🏨', 'Khu vực ở', [['all', 'Tất cả (' + ds.length + ' combo)'],
          ['Nam Đảo', 'Nam Đảo – Địa Trung Hải (' + dem(ds, function (c) { return c.area === 'Nam Đảo'; }) + ')'],
          ['Bắc Đảo', 'Bắc Đảo – Grand World (' + dem(ds, function (c) { return c.area === 'Bắc Đảo'; }) + ')']]],
        o2: ['🌙', 'Số đêm lưu trú', [['all', 'Tất cả số đêm']].concat(['2N1Đ', '3N2Đ', '4N3Đ'].map(function (d) {
          return [d, d.charAt(0) + ' Ngày ' + d.charAt(2) + ' Đêm (' + dem(ds, function (c) { return c.duration === d; }) + ')'];
        }))],
        o3: ['🔍', 'Từ khóa', 'VD: Wyndham, Vinpearl'],
        loc: function (a, b, kw) {
          comboAreaFilter = a;
          comboDurFilter = b;
          comboMood = '';
          document.getElementById('comboSearchInput').value = kw;
          renderComboCatalog();
        }
      };
    },
    've-tham-quan': function () {
      var li = [].slice.call(document.querySelectorAll('.rt-ticket-catalog .rt-grid > li'));
      var ve = li.map(function (x) {
        var cat = (x.querySelector('.rt-cat') || {}).textContent || '';
        return { el: x, khu: (x.dataset.tags || '').split(/\s+/), loai: loaiVe(cat), ten: chuan((x.dataset.name || '') + ' ' + x.textContent) };
      });
      var demKhu = function (k) { return dem(ve, function (v) { return v.khu.indexOf(k) >= 0; }); };
      var demLoai = function (k) { return dem(ve, function (v) { return v.loai === k; }); };
      var o2 = [['all', 'Tất cả loại vé'], ['cap', 'Cáp treo Hòn Thơm (' + demLoai('cap') + ')'],
        ['park', 'Công viên chủ đề & Safari (' + demLoai('park') + ')'], ['show', 'Show & pháo hoa (' + demLoai('show') + ')'],
        ['bien', 'Biển & check-in (' + demLoai('bien') + ')']].filter(function (o) { return !/\(0\)$/.test(o[1]); });
      return {
        nut: 'Tìm Vé Ngay →', mau: '#E0A100', dich: '.rt-ticket-catalog .rt-grid',
        o1: ['📍', 'Khu vực', [['all', 'Tất cả (' + ve.length + ' vé)'], ['nam', 'Nam Đảo (' + demKhu('nam') + ')'],
          ['bac', 'Bắc Đảo (' + demKhu('bac') + ')'], ['show', 'Show buổi tối (' + demKhu('show') + ')']]],
        o2: ['🎟️', 'Loại hình', o2],
        o3: ['🔍', 'Từ khóa', 'VD: Hòn Thơm, Safari'],
        loc: function (a, b, kw) {
          var k = chuan(kw), n = 0;
          ve.forEach(function (v) {
            var ok = (a === 'all' || v.khu.indexOf(a) >= 0) && (b === 'all' || v.loai === b) && (!k || v.ten.indexOf(k) >= 0);
            v.el.style.display = ok ? '' : 'none';
            if (ok) n++;
          });
          var c = document.querySelector('.rt-ticket-catalog .rt-count');
          if (c) c.textContent = n ? 'Hiển thị ' + n + ' / ' + ve.length + ' vé' : 'Chưa có vé phù hợp — thử đổi khu vực, loại hình hoặc từ khóa.';
        }
      };
    }
  };

  function loaiTrang(khung) {
    if (khung.closest('.rt-ticket-catalog')) return 've-tham-quan';
    if (khung.closest('#page-tour-catalog')) return 'tour-tron-goi';
    if (khung.closest('#page-combo-catalog')) return 'combo';
    if (typeof TOURS_DATA !== 'undefined' && document.getElementById('tours-grid')) return 'tour-ngay';
    return '';
  }

  function o(id, x, chon) {
    return '<div class="rt-usb-o"><label for="' + id + '"><span aria-hidden="true">' + x[0] + '</span> ' + x[1] + '</label>' +
      '<select id="' + id + '">' + x[2].map(function (v) {
        return '<option value="' + v[0] + '"' + (v[0] === chon ? ' selected' : '') + '>' + v[1] + '</option>';
      }).join('') + '</select></div>';
  }

  var so = 0;
  document.querySelectorAll('.rt-b1-search').forEach(function (khung) {
    var p = loaiTrang(khung);
    if (!p) return;
    var cfg;
    try { cfg = TRANG[p](); } catch (e) { return; }  // trang thiếu dữ liệu → giữ khung tìm cũ
    var id = 'usb' + (++so);
    // URL danh mục con có sẵn trên web (/tour-phu-quoc-tron-goi/3n2d/, /combo-du-lich-phu-quoc/4n3d/…) → chọn sẵn thời lượng đúng loại trang
    var tlNay = thamTL, mp = location.pathname.match(/^\/(tour-phu-quoc-tron-goi|combo-du-lich-phu-quoc)\/(2n1d|3n2d|4n3d)\//);
    if (mp && (mp[1] === 'tour-phu-quoc-tron-goi') === (p === 'tour-tron-goi')) tlNay = TL[mp[2]];
    else if (mp) tlNay = '';
    var co2 = cfg.o2[2].some(function (v) { return v[0] === tlNay; });
    [].forEach.call(khung.children, function (c) { c.classList.add('rt-usb-cu'); });
    khung.insertAdjacentHTML('afterbegin', '<div class="rt-usb" data-page="' + p + '" role="search" style="--usb-nut:' + cfg.mau + '">' +
      o(id + '-1', cfg.o1, 'all') + o(id + '-2', cfg.o2, co2 ? tlNay : 'all') +
      '<div class="rt-usb-o"><label for="' + id + '-3"><span aria-hidden="true">' + cfg.o3[0] + '</span> ' + cfg.o3[1] + '</label>' +
      '<input id="' + id + '-3" type="search" autocomplete="off" placeholder="' + cfg.o3[2] + '"></div>' +
      '<button type="button" class="rt-usb-nut">' + cfg.nut + '</button></div>');
    var o1 = document.getElementById(id + '-1'), o2 = document.getElementById(id + '-2'), o3 = document.getElementById(id + '-3');
    function loc() { cfg.loc(o1.value, o2.value, o3.value.trim()); }
    function xuong() {
      var d = document.querySelector(cfg.dich);
      if (d) { d.style.scrollMarginTop = '96px'; d.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
    }
    o1.addEventListener('change', loc);
    o2.addEventListener('change', loc);
    o3.addEventListener('input', loc);
    o3.addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); loc(); xuong(); } });
    khung.querySelector('.rt-usb-nut').addEventListener('click', function () { loc(); xuong(); });
    if (p === 'tour-ngay' && typeof resetFilters === 'function') {
      // nút «Xoá bộ lọc» khi không có tour → đưa thanh về mặc định
      var cu = resetFilters;
      window.resetFilters = function () { o1.value = 'all'; o2.value = 'all'; o3.value = ''; cu(); };
    }
    if (co2) loc();  // vào từ menu xổ (?thoi-luong=…): lọc ngay, không tải lại trang
  });
});
/* Breadcrumb «Trang chủ › …» cho các trang danh mục, cùng kiểu thanh breadcrumb trang Dịch vụ (chị Hân 11/12/2026):
 * Tour trong ngày, Tour trọn gói, Combo (đổi theo mục đang mở, kể cả trang chi tiết), Vé tham quan, Tour đoàn, Cùng đọc. */
(function () {
  function the(ds) {
    return ds.map(function (x, i) {
      var cuoi = i === ds.length - 1;
      return (i ? '<span class="rt-bc-sep" aria-hidden="true">›</span>' : '') +
        (cuoi ? '<span class="rt-bc-nay" aria-current="page">' + x[0] + '</span>' : '<a href="' + x[1] + '">' + x[0] + '</a>');
    }).join('');
  }
  function dat(cho, ds) {
    var b = document.getElementById('rt-bc');
    if (!b) {
      b = document.createElement('nav');
      b.id = 'rt-bc';
      b.className = 'rt-bc';
      b.setAttribute('aria-label', 'Breadcrumb');
      cho.parentNode.insertBefore(b, cho);
    }
    b.innerHTML = '<div class="rt-bc-wrap">' + the(ds) + '</div>';
  }
  var CHU = ['Trang chủ', '/'];
  document.addEventListener('DOMContentLoaded', function () {
    var p = location.pathname, v2 = document.querySelector('.rt-v2');
    // Trang Dịch vụ: «Trang chủ» về trang chủ thật
    if (/^\/dich-vu\//.test(p) && v2) {
      // Dịch vụ: thanh breadcrumb chung thay thanh riêng của trang (bỏ «Tiền tệ tham khảo» — đã có chọn tiền trên menu); thêm mục đang mở
      var tc = [].filter.call(document.querySelectorAll('.rt-v2 button'), function (x) { return x.textContent.trim() === 'Trang chủ'; })[0];
      var cuDv = tc && tc.closest('.bg-white.border-b');
      if (cuDv) cuDv.style.display = 'none';
      var TEN = { hotels: ['Khách sạn & Resort', '#khach-san'], flights: ['Vé máy bay', '#ve-may-bay'], vehicles: ['Thuê xe', '#thue-xe'] };
      var dvMuc = function () {
        var v = typeof state !== 'undefined' && state.currentView, t = TEN[v];
        dat(v2, t ? [CHU, ['Dịch vụ', '/dich-vu/'], [t[0]]] : [CHU, ['Dịch vụ']]);
      };
      dvMuc();
      if (typeof navigateTo === 'function') {
        var cuNav = navigateTo;
        window.navigateTo = function () { var r = cuNav.apply(this, arguments); dvMuc(); return r; };
      }
      return;
    }
    if (/^\/tour-phu-quoc-trong-ngay\//.test(p) && v2) dat(v2, [CHU, ['Tour trong ngày']]);
    else if (/^\/tour-doan-phu-quoc\//.test(p) && v2) dat(v2, [CHU, ['Tour đoàn']]);
    else if (/^\/cung-doc\//.test(p) && document.querySelector('.rtl')) {
      // Cùng đọc: thanh breadcrumb chung thay dòng breadcrumb riêng của trang blog
      dat(document.querySelector('.rtl'), [CHU, ['Cùng đọc']]);
      var cu = document.querySelector('.rtl-crumb'); if (cu) cu.style.display = 'none';
    }
    else if (/^\/ve-tham-quan\/(index\.html)?$/.test(p)) {
      var ve = document.querySelector('.rt-ticket-catalog');
      if (ve) { dat(ve, [CHU, ['Vé tham quan']]); document.documentElement.classList.add('rt-co-bc'); }
    } else if ((/^\/(combo-du-lich-phu-quoc|tour-phu-quoc-tron-goi)\//.test(p) || window.RT_CB_CHI_TIET) && v2) {
      var theoMuc = function () {
        var m = window.RT_CB_CHI_TIET ? 'combo-detail' : (location.hash.slice(1).split('/')[0]) || (/^\/tour-phu-quoc-tron-goi\//.test(p) ? 'tour-catalog' : 'combo-catalog');
        var TG = ['Tour trọn gói', '/tour-phu-quoc-tron-goi/'], CB = ['Combo Phú Quốc', '/combo-du-lich-phu-quoc/'];
        var ds = m === 'combo-catalog' ? [CHU, [CB[0]]] : m === 'tour-detail' ? [CHU, TG, [(window.activeTour || {}).title || 'Chi tiết tour']]
          : m === 'combo-detail' ? [CHU, CB, [(window.activeCombo || {}).title || 'Chi tiết combo']] : [CHU, [TG[0]]];
        try { if (m === 'tour-detail' && typeof activeTour !== 'undefined') ds[2][0] = activeTour.title; } catch (e) {}
        try { if (m === 'combo-detail' && typeof activeCombo !== 'undefined') ds[2][0] = activeCombo.title; } catch (e) {}
        dat(v2, ds);
      };
      setTimeout(theoMuc, 50);
      window.addEventListener('hashchange', function () { setTimeout(theoMuc, 50); });
      window.addEventListener('popstate', function () { setTimeout(theoMuc, 50); });
      // switchPage đổi hash bằng pushState (không phát hashchange) → bọc lại
      if (typeof switchPage === 'function') {
        var cu = switchPage;
        window.switchPage = function () { var r = cu.apply(this, arguments); setTimeout(theoMuc, 50); return r; };
      }
    }
  });
})();

/* Tour trọn gói / Combo: giữ nguyên URL danh mục con có sẵn trên web (chị Hân 11/12/2026, bảo toàn thứ hạng SEO):
 * /tour-phu-quoc-tron-goi/ · /3n2d/ · /4n3d/ và /combo-du-lich-phu-quoc/ · /3n2d/ · /4n3d/ (combo không có /2n1d/).
 * Dòng «Hiển thị N …»: bỏ dòng hướng dẫn bên phải, thay bằng nút viên thuốc Tất cả · 3N2Đ · 4N3Đ trỏ thẳng về các URL đó;
 * vào URL nào thì nút đó sáng (#31827b). Vào URL không có #… thì mở đúng danh mục theo đường dẫn. */
(function () {
  var DM = [
    { goc: '/tour-phu-quoc-tron-goi/', ten: 'Tour Phú Quốc', dem: 'tourCatalogCount', trang: 'tour-catalog' },
    { goc: '/combo-du-lich-phu-quoc/', ten: 'Combo Phú Quốc', dem: 'comboCatalogCount', trang: 'combo-catalog' }
  ];
  document.addEventListener('DOMContentLoaded', function () {
    if (!document.getElementById('comboCatalogCount')) return;
    var path = location.pathname.replace(/index\.html$/, '');
    DM.forEach(function (d) {
      // combo.js mở trang theo #… (mặc định Tour trọn gói) ở DOMContentLoaded sau đoạn này → bọc showLinkedPage: không có # thì mở danh mục theo đường dẫn
      if (path.indexOf(d.goc) === 0 && typeof showLinkedPage === 'function') {
        var cu = showLinkedPage;
        window.showLinkedPage = function () { if (!location.hash) switchPage(d.trang, false); else cu(); };
      }
      if (!document.getElementById(d.dem)) return;
      var hang = document.getElementById(d.dem).parentElement.parentElement;
      var phai = hang.children[1];
      if (!phai) return;
      var con = [['Tất cả', d.goc], [d.ten + ' 3N2Đ', d.goc + '3n2d/'], [d.ten + ' 4N3Đ', d.goc + '4n3d/']];
      var nav = document.createElement('nav');
      nav.className = 'rt-pill-dm';
      nav.setAttribute('aria-label', 'Lọc theo thời lượng');
      nav.innerHTML = con.map(function (x) {
        return '<a href="' + x[1] + '"' + (path === x[1] ? ' class="on" aria-current="page"' : '') + '>' + x[0] + '</a>';
      }).join('');
      phai.remove();
      hang.insertBefore(nav, hang.firstChild);  // nút viên thuốc bên trái, «Hiển thị N …» bên phải (chị Hân 11/12/2026)
    });
  });
})();
/* Bộ màu 11/12/2026: nút / nhãn nền vàng #fcd34d là màu sáng → chữ trắng khó đọc (nút xanh #31827b, cam #E0A100 giữ chữ trắng).
 * Chữ trắng (hoặc gần trắng) nằm trên nền vàng → đổi sang chữ tối #122226 (chị Hân chọn «giữ đúng màu, chữ nút tối»).
 * Chạy lúc tải trang, khi trang vẽ thêm nội dung (thẻ tour, khung đặt, popup…) và khi tab/nút đổi trạng thái. */
(function () {
  var SANG = [[252, 211, 77], [229, 183, 51]];
  var CAM = [[249, 115, 22], [234, 88, 12]];  // chữ màu cam → vàng #fcd34d (chị Hân 11/12/2026)
  var GIA = /\d{1,3}([.,]\d{3})+\s*(đ|₫|VND)(?![a-zà-ỹ])/i;
  function so(s) { var m = String(s).match(/[\d.]+/g); return m ? m.map(Number) : null; }
  function gan(c, ds) {
    return (ds || SANG).some(function (x) { return Math.abs(x[0] - c[0]) + Math.abs(x[1] - c[1]) + Math.abs(x[2] - c[2]) < 45; });
  }
  function nen(el) {
    for (; el && el.nodeType === 1; el = el.parentElement) {
      var cs = getComputedStyle(el), b = so(cs.backgroundColor);
      if (b && (b.length < 4 || b[3] > 0.5)) return b;
      var g = /gradient/.test(cs.backgroundImage) && cs.backgroundImage.match(/rgba?\(([^)]+)\)/);  // màu đầu của nền chuyển sắc
      if (g) return so(g[1]).slice(0, 3);
    }
    return null;
  }
  function sua(goc) {
    if (!goc.querySelectorAll) return;
    [goc].concat([].slice.call(goc.querySelectorAll('*'))).forEach(function (el) {
      if (el.closest('svg')) return;
      if (el.dataset.rtChuToi) { el.style.removeProperty('color'); delete el.dataset.rtChuToi; }  // đổi trạng thái (tab, nút) → xét lại
      var c = so(getComputedStyle(el).color);
      // Giá tiền (chị Hân 11/12/2026): hồng cam đậm #DC143C (đậm hơn #DC143C, chị Hân 11/12) — mọi chữ giá đang có màu (không tính giá gạch xám, chữ trắng trên nút)
      if (c && !el.children.length && (GIA.test(el.textContent) || el.hasAttribute('data-rt-goc') || /^Liên hệ( báo giá)?$/i.test(el.textContent.trim())) && Math.max(c[0], c[1], c[2]) - Math.min(c[0], c[1], c[2]) > 60 &&
          !/line-through/.test(getComputedStyle(el).textDecorationLine)) { el.style.setProperty('color', '#DC143C', 'important'); el.dataset.rtChuToi = '1'; return; }
      // Chữ màu cam (không phải giá) → vàng #fcd34d
      if (c && gan(c, CAM) && el.textContent.trim()) { el.style.setProperty('color', '#fcd34d', 'important'); el.dataset.rtChuToi = '1'; return; }
      // Tiêu đề chính H1, H2 chữ tối trên nền sáng → xanh ngọc trầm #31827b (không áp tiêu đề trong thẻ tour/vé)
      if (c && /^H[12]$/.test(el.tagName) && c[0] + c[1] + c[2] < 200 && !el.closest('article, .rt-card, [class*="card"]')) {
        var nh = nen(el);
        if (!nh || nh[0] + nh[1] + nh[2] > 690) { el.style.setProperty('color', '#31827b', 'important'); el.dataset.rtChuToi = '1'; return; }
      }
      if (!c || c[0] + c[1] + c[2] < 690) return;
      var b = nen(el);
      if (b && gan(b)) { el.style.setProperty('color', '#4a3800', 'important'); el.dataset.rtChuToi = '1'; }
    });
  }
  var cho = [], hen = 0;
  function chay() { hen = 0; var ds = cho; cho = []; ds.forEach(sua); }
  document.addEventListener('DOMContentLoaded', function () {
    sua(document.body);
    new MutationObserver(function (ms) {
      ms.forEach(function (m) {
        if (m.type === 'attributes') cho.push(m.target);
        [].forEach.call(m.addedNodes, function (n) { cho.push(n.nodeType === 1 ? n : m.target); });  // đổi chữ (tổng tiền…) → xét lại phần tử cha
      });
      if (cho.length && !hen) hen = setTimeout(chay, 300);
    }).observe(document.body, { childList: true, subtree: true, characterData: false, attributes: true, attributeFilter: ['class', 'aria-pressed', 'aria-selected'] });
  });
})();
/* Bảng xổ của mọi ô chọn (select) trên trang mới (chị Hân 12/12/2026): thay bảng xổ mặc định của trình duyệt (khung xanh,
 * chữ hệ thống) bằng bảng xổ cùng kiểu trang — bo góc, đổ bóng, dòng đang chọn có ✓ xanh. Ô chọn giữ nguyên hình dạng và giá trị;
 * chọn trong bảng = đặt giá trị cho ô + phát sự kiện change (mọi bộ lọc / tính giá chạy như cũ).
 * Chỉ áp cho chuột / bàn di (pointer: fine); điện thoại giữ bảng chọn của máy. Bàn phím: Enter / Space / Alt+↓ mở, ↑↓ chọn, Esc đóng. */
(function () {
  if (!window.matchMedia || !matchMedia('(pointer: fine)').matches) return;
  var bang = null, oChon = null, dangChon = -1;

  function dong() {
    if (bang) { bang.remove(); bang = null; }
    if (oChon) { oChon.removeAttribute('data-rt-dd-mo'); oChon = null; }
  }
  function chon(s, i) {
    if (s.selectedIndex !== i) {
      s.selectedIndex = i;
      s.dispatchEvent(new Event('input', { bubbles: true }));
      s.dispatchEvent(new Event('change', { bubbles: true }));
    }
    dong();
    s.focus();
  }
  function danhDau(i) {
    if (!bang) return;
    var ds = bang.querySelectorAll('.rt-dd-o');
    ds.forEach(function (o) { o.classList.toggle('dang', +o.dataset.i === i); });
    var o = bang.querySelector('.rt-dd-o[data-i="' + i + '"]');
    if (o) o.scrollIntoView({ block: 'nearest' });
    dangChon = i;
  }
  function mo(s) {
    dong();
    oChon = s;
    s.setAttribute('data-rt-dd-mo', '1');
    var r = s.getBoundingClientRect();
    bang = document.createElement('div');
    bang.className = 'rt-dd';
    bang.setAttribute('role', 'listbox');
    var html = '', nhom = null;
    [].forEach.call(s.options, function (o, i) {
      if (o.hidden) return;
      var g = o.parentElement.tagName === 'OPTGROUP' ? o.parentElement.label : null;
      if (g !== nhom) { nhom = g; if (g) html += '<div class="rt-dd-nhom">' + g.replace(/</g, '&lt;') + '</div>'; }
      html += '<div class="rt-dd-o' + (i === s.selectedIndex ? ' on' : '') + (o.disabled ? ' tat' : '') + '" role="option" data-i="' + i + '"' +
        ' aria-selected="' + (i === s.selectedIndex) + '">' + o.textContent.replace(/</g, '&lt;') + '</div>';
    });
    bang.innerHTML = html;
    document.body.appendChild(bang);
    var cao = Math.min(bang.scrollHeight, 320), duoi = innerHeight - r.bottom - 8;
    bang.style.minWidth = Math.max(r.width, 160) + 'px';
    bang.style.maxHeight = '320px';
    bang.style.left = Math.max(8, Math.min(r.left, innerWidth - Math.max(r.width, 160) - 8)) + 'px';
    if (duoi < cao && r.top > duoi) bang.style.top = Math.max(8, r.top - cao - 6) + 'px';
    else bang.style.top = (r.bottom + 6) + 'px';
    danhDau(s.selectedIndex);
    bang.addEventListener('mousedown', function (e) { e.preventDefault(); });
    bang.addEventListener('click', function (e) {
      var o = e.target.closest('.rt-dd-o');
      if (o && !o.classList.contains('tat')) chon(s, +o.dataset.i);
    });
    bang.addEventListener('mousemove', function (e) {
      var o = e.target.closest('.rt-dd-o');
      if (o && !o.classList.contains('tat') && +o.dataset.i !== dangChon) danhDau(+o.dataset.i);
    });
  }

  document.addEventListener('mousedown', function (e) {
    var s = e.target.closest && e.target.closest('select');
    if (bang && !e.target.closest('.rt-dd')) { var cu = oChon; dong(); if (s && s === cu) { e.preventDefault(); return; } }
    if (!s || s.multiple || s.disabled || s.size > 1) return;
    e.preventDefault();
    s.focus();
    mo(s);
  }, true);

  document.addEventListener('keydown', function (e) {
    var s = document.activeElement;
    if (bang && oChon) {
      var ds = [].filter.call(bang.querySelectorAll('.rt-dd-o'), function (o) { return !o.classList.contains('tat'); }).map(function (o) { return +o.dataset.i; });
      var k = ds.indexOf(dangChon);
      if (e.key === 'ArrowDown') { e.preventDefault(); danhDau(ds[Math.min(ds.length - 1, k + 1)]); }
      else if (e.key === 'ArrowUp') { e.preventDefault(); danhDau(ds[Math.max(0, k - 1)]); }
      else if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); chon(oChon, dangChon); }
      else if (e.key === 'Escape' || e.key === 'Tab') { dong(); }
      return;
    }
    if (s && s.tagName === 'SELECT' && !s.multiple && (e.key === 'Enter' || e.key === ' ' || (e.altKey && e.key === 'ArrowDown'))) {
      e.preventDefault();
      mo(s);
    }
  }, true);

  window.addEventListener('scroll', function (e) { if (bang && !(e.target.closest && e.target.closest('.rt-dd'))) dong(); }, true);
  window.addEventListener('resize', dong);
})();
/* Lịch chọn ngày của mọi ô ngày (input type=date) trên trang mới (chị Hân 12/12/2026): thay lịch mặc định của trình duyệt bằng lịch
 * cùng kiểu bảng xổ (chon-dep.js) — tháng tiếng Việt, tuần bắt đầu Thứ 2, ngày ngoài khoảng min/max mờ đi, ngày đang chọn nền xanh.
 * Chọn ngày = đặt giá trị yyyy-mm-dd cho ô + phát input/change (khóa ngày, tính giá… chạy như cũ). Ô vẫn gõ tay được.
 * Chỉ áp cho chuột / bàn di; điện thoại giữ lịch của máy. */
(function () {
  if (!window.matchMedia || !matchMedia('(pointer: fine)').matches) return;
  var THU = ['T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'CN'];
  var lich = null, oNgay = null, thang = null;
  function iso(d) { return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0'); }
  function doc(v) { var m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(v || ''); return m ? new Date(+m[1], m[2] - 1, +m[3]) : null; }
  function dong() {
    if (lich) { lich.remove(); lich = null; }
    if (oNgay) { oNgay.removeAttribute('data-rt-dd-mo'); oNgay = null; }
  }
  function ve() {
    var o = oNgay, chon = o.value, min = o.min, max = o.max, homNay = iso(new Date());
    var dau = new Date(thang.getFullYear(), thang.getMonth(), 1), lech = (dau.getDay() + 6) % 7;
    var so = new Date(thang.getFullYear(), thang.getMonth() + 1, 0).getDate();
    var h = '<div class="rt-lich-dau"><button type="button" data-di="-1" aria-label="Tháng trước">‹</button>' +
      '<strong>Tháng ' + (thang.getMonth() + 1) + ', ' + thang.getFullYear() + '</strong>' +
      '<button type="button" data-di="1" aria-label="Tháng sau">›</button></div><div class="rt-lich-luoi">' +
      THU.map(function (t) { return '<span class="rt-lich-thu">' + t + '</span>'; }).join('');
    for (var i = 0; i < lech; i++) h += '<span></span>';
    for (var d = 1; d <= so; d++) {
      var v = iso(new Date(thang.getFullYear(), thang.getMonth(), d));
      var tat = (min && v < min) || (max && v > max);
      h += '<button type="button" class="rt-lich-ngay' + (v === chon ? ' on' : '') + (v === homNay ? ' nay' : '') + '"' +
        (tat ? ' disabled' : '') + ' data-v="' + v + '">' + d + '</button>';
    }
    lich.innerHTML = h + '</div><div class="rt-lich-chan"><button type="button" data-v="xoa">Xóa</button>' +
      (((!min || homNay >= min) && (!max || homNay <= max)) ? '<button type="button" data-v="' + homNay + '">Hôm nay</button>' : '') + '</div>';
  }
  function mo(o) {
    dong();
    oNgay = o;
    o.setAttribute('data-rt-dd-mo', '1');
    thang = doc(o.value) || doc(o.min) || new Date();
    thang = new Date(thang.getFullYear(), thang.getMonth(), 1);
    lich = document.createElement('div');
    lich.className = 'rt-dd rt-lich';
    lich.setAttribute('role', 'dialog');
    lich.setAttribute('aria-label', 'Chọn ngày');
    document.body.appendChild(lich);
    ve();
    var r = o.getBoundingClientRect(), cao = lich.offsetHeight, rong = lich.offsetWidth;
    lich.style.left = Math.max(8, Math.min(r.left, innerWidth - rong - 8)) + 'px';
    lich.style.top = (innerHeight - r.bottom - 8 < cao && r.top > cao + 8 ? r.top - cao - 6 : r.bottom + 6) + 'px';
    lich.addEventListener('mousedown', function (e) { e.preventDefault(); });
    lich.addEventListener('click', function (e) {
      var b = e.target.closest('button');
      if (!b || b.disabled) return;
      if (b.dataset.di) { thang = new Date(thang.getFullYear(), thang.getMonth() + +b.dataset.di, 1); ve(); return; }
      var v = b.dataset.v === 'xoa' ? '' : b.dataset.v, oo = oNgay;
      if (oo.value !== v) {
        oo.value = v;
        oo.dispatchEvent(new Event('input', { bubbles: true }));
        oo.dispatchEvent(new Event('change', { bubbles: true }));
      }
      dong();
    });
  }
  function laNgay(t) { return t && t.tagName === 'INPUT' && t.type === 'date' && !t.disabled && !t.readOnly; }
  document.addEventListener('mousedown', function (e) {
    if (lich && !e.target.closest('.rt-lich')) { var cu = oNgay; dong(); if (e.target === cu) { e.preventDefault(); return; } }
    if (!laNgay(e.target)) return;
    e.preventDefault();  // không mở lịch của trình duyệt
    e.target.focus();
    mo(e.target);
  }, true);
  document.addEventListener('click', function (e) { if (laNgay(e.target)) e.preventDefault(); }, true);
  document.addEventListener('keydown', function (e) {
    if (lich && e.key === 'Escape') { dong(); return; }
    if (laNgay(document.activeElement) && (e.key === 'Enter' || (e.altKey && e.key === 'ArrowDown'))) { e.preventDefault(); mo(document.activeElement); }
  }, true);
  window.addEventListener('scroll', function (e) { if (lich && !(e.target.closest && e.target.closest('.rt-lich'))) dong(); }, true);
  window.addEventListener('resize', dong);
})();
RTCB;
?>
</script>
<?php if ( '' === $slug ) : ?>
<?php echo <<<'RTCB'
<div class="rt-v2">
  <section id="page-combo-catalog" class="page-view">
    <div class="rt-banner-3">
      <img class="rt-b3-photo" src="https://images.unsplash.com/photo-1506929562872-bb421503ef21?auto=format&amp;fit=crop&amp;w=1800&amp;q=85" alt="">
      <div class="rt-b3-wrap">
        <span class="rt-b3-badge">🌊 CHỌN COMBO PHÚ QUỐC THEO SỞ THÍCH CỦA BẠN</span>
        <h1 class="rt-b3-title">Combo Du Lịch Phú Quốc <span>Chuẩn Gu Thổ Địa</span></h1>
        <p class="rt-b3-sub">Chọn nhanh trải nghiệm bạn thích để xem các gói nghỉ dưỡng và vui chơi phù hợp tại Phú Quốc.</p>
        <div class="rt-b3-moods" aria-label="Gu trải nghiệm">
          <button type="button" class="rt-b3-mood" data-combo-mood="islands" aria-pressed="false" onclick="setComboMood(this.dataset.comboMood)">🤿 Biển Đảo &amp; Cano</button>
          <button type="button" class="rt-b3-mood" data-combo-mood="cable-car" aria-pressed="false" onclick="setComboMood(this.dataset.comboMood)">🚡 Check-in &amp; Cáp Treo Hòn Thơm</button>
          <button type="button" class="rt-b3-mood" data-combo-mood="family" aria-pressed="false" onclick="setComboMood(this.dataset.comboMood)">👨‍👩‍👧‍👦 Gia Đình Có Trẻ Nhỏ</button>
          <button type="button" class="rt-b3-mood" data-combo-mood="sunset" aria-pressed="false" onclick="setComboMood(this.dataset.comboMood)">🌅 Hoàng Hôn &amp; Pháo Hoa</button>
        </div>
        <form class="rt-b3-search" aria-label="Tìm combo" onsubmit="submitComboBannerSearch(event)">
          <label class="sr-only" for="comboBannerSearch">Tên combo hoặc khách sạn</label>
          <input id="comboBannerSearch" type="search" placeholder="Tìm nhanh: Cano 3 đảo, Hòn Thơm, VinWonders...">
          <button type="submit">Tìm Combo Ngay →</button>
        </form>
      </div>
    </div>

    <!-- Sticky Filter & 14 Partner Hotels Quick Bar -->
    <div id="combo-catalog-filters" class="sticky top-[61px] z-40 bg-white/95 backdrop-blur-md border-b border-slate-200 shadow-sm py-3">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 space-y-2.5">
        <div class="flex flex-wrap items-center justify-between gap-2.5">
          <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar">
            <button type="button" onclick="setComboFilter('all', this)" class="combo-pill px-3.5 py-1.5 rounded-full text-xs font-bold bg-brand text-white whitespace-nowrap">
              <span data-dem="Tất cả Combo">Tất cả Combo</span>
            </button>
            <button type="button" onclick="setComboFilter('2N1Đ', this)" class="combo-pill px-3.5 py-1.5 rounded-full text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 whitespace-nowrap">
              <span data-dem="Combo 2N1Đ">Combo 2N1Đ</span>
            </button>
            <button type="button" onclick="setComboFilter('3N2Đ', this)" class="combo-pill px-3.5 py-1.5 rounded-full text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 whitespace-nowrap">
              <span data-dem="Combo 3N2Đ">Combo 3N2Đ</span>
            </button>
            <button type="button" onclick="setComboFilter('4N3Đ', this)" class="combo-pill px-3.5 py-1.5 rounded-full text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 whitespace-nowrap">
              <span data-dem="Combo 4N3Đ">Combo 4N3Đ</span>
            </button>
            <span class="text-slate-300">|</span>
            <button type="button" onclick="setComboArea('Nam Đảo')" class="px-3.5 py-1.5 rounded-full text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200 hover:bg-amber-100 whitespace-nowrap">
              🌅 Cụm Nam Đảo
            </button>
            <button type="button" onclick="setComboArea('Bắc Đảo')" class="px-3.5 py-1.5 rounded-full text-xs font-bold bg-emerald-50 text-brand border border-emerald-200 hover:bg-emerald-100 whitespace-nowrap">
              🎡 Cụm Bắc Đảo
            </button>
          </div>

          <input type="text" id="comboSearchInput" oninput="renderComboCatalog()" placeholder="Tìm Combo hoặc tên khách sạn..."
            class="px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-medium text-slate-800 bg-white focus:outline-none focus:border-brand w-full sm:w-56" />
        </div>

        <!-- Quick Partner Hotels Strip (14 Khách sạn Nam Đảo & Bắc Đảo) -->
        <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar pt-1 border-t border-slate-100 text-[11.5px]">
          <span class="font-extrabold text-slate-500 whitespace-nowrap mr-1">Chọn nhanh khách sạn:</span>
          <button type="button" onclick="openComboWithHotel('amalfi')" class="px-2.5 py-1 rounded-lg bg-amber-50 text-amber-900 border border-amber-200 font-bold whitespace-nowrap hover:bg-amber-100">Time Corner Amalfi (ĐTH)</button>
          <button type="button" onclick="openComboWithHotel('venice')" class="px-2.5 py-1 rounded-lg bg-amber-50 text-amber-900 border border-amber-200 font-bold whitespace-nowrap hover:bg-amber-100">Venice Hotel (ĐTH)</button>
          <button type="button" onclick="openComboWithHotel('routine')" class="px-2.5 py-1 rounded-lg bg-amber-50 text-amber-900 border border-amber-200 font-bold whitespace-nowrap hover:bg-amber-100">Routine (Hòn Thơm)</button>
          <button type="button" onclick="openComboWithHotel('pito')" class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-semibold whitespace-nowrap hover:bg-slate-200">Pito Hotel</button>
          <button type="button" onclick="openComboWithHotel('calista')" class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-semibold whitespace-nowrap hover:bg-slate-200">Calista</button>
          <button type="button" onclick="openComboWithHotel('sorrento')" class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-semibold whitespace-nowrap hover:bg-slate-200">Time Corner Sorrento</button>
          <button type="button" onclick="openComboWithHotel('season')" class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-semibold whitespace-nowrap hover:bg-slate-200">Season Hotel</button>
          <button type="button" onclick="openComboWithHotel('lyn2')" class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-semibold whitespace-nowrap hover:bg-slate-200">Lyn 2 Hotel</button>
          <button type="button" onclick="openComboWithHotel('casepia')" class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-semibold whitespace-nowrap hover:bg-slate-200">Casepia Hotel</button>
          <button type="button" onclick="openComboWithHotel('juliet')" class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-semibold whitespace-nowrap hover:bg-slate-200">Juliet Hotel</button>
          <span class="text-slate-300">|</span>
          <button type="button" onclick="openComboWithHotel('aurora')" class="px-2.5 py-1 rounded-lg bg-emerald-50 text-brand border border-emerald-200 font-bold whitespace-nowrap hover:bg-emerald-100">Aurora Grand World</button>
          <button type="button" onclick="openComboWithHotel('laracine')" class="px-2.5 py-1 rounded-lg bg-emerald-50 text-brand border border-emerald-200 font-bold whitespace-nowrap hover:bg-emerald-100">La Racine (Bắc Đảo)</button>
          <button type="button" onclick="openComboWithHotel('boss')" class="px-2.5 py-1 rounded-lg bg-emerald-50 text-brand border border-emerald-200 font-bold whitespace-nowrap hover:bg-emerald-100">Boss Hotel</button>
          <button type="button" onclick="openComboWithHotel('grandbay')" class="px-2.5 py-1 rounded-lg bg-emerald-50 text-brand border border-emerald-200 font-bold whitespace-nowrap hover:bg-emerald-100">Grand Bay Hotel</button>
        </div>
      </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
      <div class="flex flex-wrap items-center justify-between gap-2 mb-5 text-xs sm:text-sm text-slate-500">
        <span>Hiển thị <strong id="comboCatalogCount" aria-live="polite" class="text-slate-900">9</strong> gói Combo Phú Quốc 2026</span>
        <span>Bấm vào gói Combo hoặc tên khách sạn để mở <strong class="text-brand">Trang 4: Chi tiết Combo chuẩn Rooty Trip</strong></span>
      </div>

      <div id="comboCatalogGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"></div>

      <!-- Bảng so sánh 3 dòng Combo phổ biến -->
      <div class="mt-10 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <h3 class="text-lg font-extrabold text-slate-900 mb-1">📊 So sánh nhanh 3 nhóm Combo Phú Quốc 2026</h3>
        <p class="text-xs text-slate-500 mb-4">Giúp quý khách dễ chọn đúng cụm khách sạn Nam Đảo (Sunset Town / Hòn Thơm) hay Bắc Đảo (Grand World / VinWonders):</p>
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse text-xs sm:text-sm min-w-[680px]">
            <thead>
              <tr class="bg-brand-light text-brand border-b border-emerald-200">
                <th class="py-3 px-4 font-extrabold">Nhóm Combo</th>
                <th class="py-3 px-4 font-extrabold">Khách sạn đối tác tiêu biểu</th>
                <th class="py-3 px-4 font-extrabold">Điểm nhấn trải nghiệm</th>
                <th class="py-3 px-4 font-extrabold">Giá từ / khách</th>
              </tr>
            </thead>
            <tbody id="rt-cb-ss" class="divide-y divide-slate-100 text-slate-700">
              <tr>
                <td class="py-3 px-4 font-extrabold text-slate-900">1. Cụm Nam Đảo &amp; Pháo Hoa</td>
                <td class="py-3 px-4">Time Corner Amalfi, Venice, Routine (Hòn Thơm), Calista, Sorrento, Pito, Season, Lyn 2, Casepia, Juliet</td>
                <td class="py-3 px-4">Ngắm hoàng hôn &amp; pháo hoa Cầu Hôn, Cáp treo Hòn Thơm, Cano 3 Đảo</td>
                <td class="py-3 px-4 font-extrabold text-rose-600">1.799.000đ – 3.999.000đ</td>
              </tr>
              <tr>
                <td class="py-3 px-4 font-extrabold text-slate-900">2. Cụm Bắc Đảo &amp; Grand World</td>
                <td class="py-3 px-4">Aurora Grand World, La Racine Hotel, Boss Hotel, Grand Bay Hotel</td>
                <td class="py-3 px-4">Sát thành phố không ngủ Grand World, VinWonders, Safari, VinBus miễn phí</td>
                <td class="py-3 px-4 font-extrabold text-rose-600">2.499.000đ – 5.900.000đ</td>
              </tr>
              <tr>
                <td class="py-3 px-4 font-extrabold text-slate-900">3. Combo Kết Hợp 2 Đầu Đảo</td>
                <td class="py-3 px-4">Tự chọn 1 đêm Bắc Đảo + 1 đêm Nam Đảo (hoặc 2 Bắc + 2 Nam) ngay trong Trang 4</td>
                <td class="py-3 px-4">Không mất nhiều thời gian di chuyển Bắc – Nam, chơi trọn vẹn cả 2 khu</td>
                <td class="py-3 px-4 font-extrabold text-rose-600">2.700.000đ – 5.900.000đ</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Khối bài viết liên kết chuyên mục Cùng đọc -->
      <div class="mt-8 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-lg font-extrabold text-slate-900">📖 Kinh nghiệm đặt Combo Phú Quốc từ chuyên mục «Cùng đọc»</h3>
          <span class="text-xs font-bold text-brand bg-brand-light px-2.5 py-1 rounded-lg">Cẩm nang thực tế 2026</span>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <article class="rounded-xl border border-slate-100 bg-slate-50 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=600&q=80" alt="Time Corner Amalfi" class="w-full h-36 object-cover" />
            <div class="p-4">
              <span class="text-[11px] font-extrabold text-brand uppercase">Cùng đọc · Nam Đảo</span>
              <h4 class="font-bold text-sm text-slate-900 mt-1 line-clamp-2">Review Time Corner Amalfi &amp; Venice Hotel: Chọn khách sạn nào ngắm trọn pháo hoa Cầu Hôn?</h4>
              <p class="text-xs text-slate-500 mt-1.5 line-clamp-2">So sánh vị trí ban công hướng biển, khoảng cách đi bộ ra chợ đêm VuiFest Bazaar.</p>
            </div>
          </article>
          <article class="rounded-xl border border-slate-100 bg-slate-50 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1513889961551-628c1e5e2ee9?auto=format&fit=crop&w=600&q=80" alt="Aurora Grand World" class="w-full h-36 object-cover" />
            <div class="p-4">
              <span class="text-[11px] font-extrabold text-brand uppercase">Cùng đọc · Bắc Đảo</span>
              <h4 class="font-bold text-sm text-slate-900 mt-1 line-clamp-2">Ở Aurora Grand World hay La Racine Hotel tiện đi VinWonders &amp; Safari hơn?</h4>
              <p class="text-xs text-slate-500 mt-1.5 line-clamp-2">Kinh nghiệm bắt xe điện VinBus miễn phí từ sân bay PQC thẳng lên khu tổ hợp Bắc Đảo.</p>
            </div>
          </article>
          <article class="rounded-xl border border-slate-100 bg-slate-50 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1590523277543-a94d2e4eb00b?auto=format&fit=crop&w=600&q=80" alt="Routine Hòn Thơm" class="w-full h-36 object-cover" />
            <div class="p-4">
              <span class="text-[11px] font-extrabold text-brand uppercase">Cùng đọc · Đảo Hòn Thơm</span>
              <h4 class="font-bold text-sm text-slate-900 mt-1 line-clamp-2">Trải nghiệm lưu trú tại Routine Hotel (Hòn Thơm) &amp; vui chơi Aquatopia không giới hạn</h4>
              <p class="text-xs text-slate-500 mt-1.5 line-clamp-2">Gợi ý lịch trình 3N2Đ kết hợp 1 đêm đảo Hòn Thơm + 1 đêm Địa Trung Hải.</p>
            </div>
          </article>
        </div>
      </div>
    </div>
  </section>
  <div id="toastBox" class="fixed bottom-5 right-5 z-50 bg-brand text-white px-4 py-3 rounded-xl text-xs sm:text-sm font-bold shadow-xl hidden"></div>
</div>
RTCB;
?>
<?php else : ?>
<?php echo <<<'RTCB'
<div class="rt-v2">
  <section id="page-combo-detail" class="page-view">
    <!-- Breadcrumb Bar (ẩn) -->
    <div class="bg-white border-b border-slate-200 py-3" style="display:none">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-wrap items-center justify-between gap-2 text-xs sm:text-sm">
        <div class="flex items-center gap-2 text-slate-500">
          <button type="button" onclick="switchPage('combo-catalog')" class="font-bold text-brand hover:underline">← Combo Du Lịch Phú Quốc</button>
          <span>/</span>
          <span id="cd-breadcrumb" class="font-semibold text-slate-800 truncate max-w-[260px] sm:max-w-lg">Combo 3N2Đ Địa Trung Hải Ngắm Hoàng Hôn &amp; Pháo Hoa</span>
        </div>
        <span class="text-xs font-bold text-amber-800 bg-amber-50 px-2.5 py-1 rounded-lg border border-amber-200">🏨 Khách sạn Nam &amp; Bắc Đảo · Rooty báo giá phòng</span>
      </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-6">
      <div class="flex flex-wrap items-center gap-2 mb-2">
        <span id="cd-code" class="px-2.5 py-1 rounded-lg bg-brand-light text-brand border border-emerald-200 text-xs font-extrabold">Mã Combo: CB-DTH-3N2D</span>
        <span id="cd-area-badge" class="px-2.5 py-1 rounded-lg bg-amber-100 text-amber-900 text-xs font-extrabold">🌅 Nam Đảo – Sunset Town &amp; Hòn Thơm</span>
        <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-bold"></span>
      </div>
      <h1 id="cd-title" class="text-2xl sm:text-3xl font-extrabold text-slate-900 leading-snug mb-3">
        Combo 3N2Đ Địa Trung Hải Ngắm Hoàng Hôn &amp; Pháo Hoa
      </h1>

      <!-- 4 Quick Meta Specs Bar -->
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-5">
        <div class="bg-white border border-slate-200 rounded-xl p-3 flex items-center gap-2.5">
          <span class="text-xl">⏱️</span>
          <div>
            <div class="text-[11px] text-slate-400 font-semibold">Thời gian</div>
            <div id="cd-spec-dur" class="text-xs sm:text-sm font-extrabold text-slate-900">3 Ngày 2 Đêm</div>
          </div>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-3 flex items-center gap-2.5">
          <span class="text-xl">🏨</span>
          <div>
            <div class="text-[11px] text-slate-400 font-semibold">Lưu trú</div>
            <div class="text-xs sm:text-sm font-extrabold text-slate-900">Khách sạn Nam &amp; Bắc Đảo</div>
          </div>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-3 flex items-center gap-2.5">
          <span class="text-xl">🚐</span>
          <div>
            <div class="text-[11px] text-slate-400 font-semibold">Đưa đón</div>
            <div class="text-xs sm:text-sm font-extrabold text-slate-900">Theo chương trình combo</div>
          </div>
        </div>
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 flex items-center gap-2.5">
          <span class="text-xl">🎁</span>
          <div>
            <div class="text-[11px] text-amber-800 font-semibold">Trong chương trình</div><div class="text-xs sm:text-sm font-extrabold text-amber-900" id="cd-qua">Theo chương trình combo</div>
          </div>
        </div>
      </div>

      <!-- Combo Gallery -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-2.5 rounded-2xl overflow-hidden mb-7 bg-slate-900">
        <div class="lg:col-span-7 relative h-64 sm:h-80 overflow-hidden cursor-pointer" onclick="openLightbox(document.getElementById('cd-main-img').src)">
          <img id="cd-main-img" src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=1100&q=80" alt="Combo chính"
            class="w-full h-full object-cover hover:scale-105 transition duration-500" onerror="this.src='https://placehold.co/1100x700/1B4D3E/FFFFFF?text=Combo+Phu+Quoc'" />
          <div id="cd-img-caption" class="absolute bottom-3 left-3 bg-slate-900/80 backdrop-blur-sm text-white text-xs font-bold px-3 py-1.5 rounded-xl">
            Time Corner Amalfi – Sunset Town Địa Trung Hải
          </div>
        </div>
        <div class="lg:col-span-5 grid grid-cols-2 grid-rows-2 gap-2.5 h-44 sm:h-80">
          <img src="https://images.unsplash.com/photo-1590523277543-a94d2e4eb00b?auto=format&fit=crop&w=500&q=80" onclick="document.getElementById('cd-main-img').src=this.src" class="w-full h-full object-cover cursor-pointer hover:opacity-90" />
          <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=500&q=80" onclick="document.getElementById('cd-main-img').src=this.src" class="w-full h-full object-cover cursor-pointer hover:opacity-90" />
          <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=500&q=80" onclick="document.getElementById('cd-main-img').src=this.src" class="w-full h-full object-cover cursor-pointer hover:opacity-90" />
          <img src="https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=500&q=80" onclick="document.getElementById('cd-main-img').src=this.src" class="w-full h-full object-cover cursor-pointer hover:opacity-90" />
        </div>
      </div>

      <!-- MAIN 68% LEFT / 32% STICKY RIGHT -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
        <!-- LEFT COLUMN (8/12) -->
        <div class="lg:col-span-8 space-y-6">

          <!-- 1. CHỌN GÓI COMBO -->
          <section class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-sm">
            <h2 class="text-lg font-extrabold text-slate-900 mb-3">1. Chọn Hạng Gói Combo Trải Nghiệm</h2>
            <div class="grid grid-cols-1 gap-3 text-xs">
              <button type="button" id="cd-tier-std" onclick="setComboTier('std')" class="p-3.5 rounded-xl border-2 border-brand bg-brand-light text-left transition">
                <div class="font-extrabold text-brand text-sm">Theo chương trình combo</div>
                <div class="text-slate-600 mt-1">Dịch vụ trong combo như trang combo trên web</div>
                <div class="font-extrabold text-slate-900 mt-2">Giá combo trên web</div>
              </button>
            </div>
          </section>

          <!-- 2. CHỌN NGÀY CHECK-IN / CHECK-OUT & SỐ ĐÊM -->
          <section class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
              <h2 class="text-lg font-extrabold text-slate-900">2. Chọn Thời Lượng &amp; Ngày Nhận Phòng (Check-in)</h2>
              <span id="cd-date-status-badge" class="text-[11px] font-extrabold px-2.5 py-1 rounded-lg bg-emerald-50 text-brand border border-emerald-200">✓ Sẵn quỹ phòng giữ chỗ</span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
              <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Thời lượng Combo</label>
                <select id="cd-nights-select" onchange="onComboNightsChange()" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm font-bold text-slate-800 bg-white focus:outline-none focus:border-brand">
                  <option value="1">2 Ngày 1 Đêm (1 đêm KS)</option>
                  <option value="2" selected>3 Ngày 2 Đêm (2 đêm KS)</option>
                  <option value="3">4 Ngày 3 Đêm (3 đêm KS)</option>
                  <option value="4">5 Ngày 4 Đêm (4 đêm KS)</option>
                </select>
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Ngày nhận phòng (Check-in)</label>
                <input type="date" id="cd-checkin-input" value="2026-12-12" onchange="updateComboCalculation()"
                  class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs sm:text-sm font-bold text-slate-800 bg-white focus:outline-none focus:border-brand" />
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Ngày trả phòng (Tự động)</label>
                <div id="cd-checkout-display" class="w-full px-3 py-2.5 rounded-xl border border-emerald-200 bg-brand-light text-brand text-xs sm:text-sm font-extrabold">
                  14/12/2026 (12:00)
                </div>
              </div>
            </div>
            </section>

          <!-- 3. PHÂN BỔ KHÁCH SẠN LƯU TRÚ LINH HOẠT THEO TỪNG ĐÊM (14 KS NAM/BẮC ĐẢO) -->
          <section class="bg-white rounded-2xl border-2 border-brand/25 p-5 sm:p-6 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
              <div>
                <h2 class="text-lg font-extrabold text-slate-900">3. Phân Bổ Khách Sạn Lưu Trú Theo Từng Đêm (khách sạn Nam &amp; Bắc Đảo)</h2>
                <p class="text-xs text-slate-500 mt-0.5">Chọn nhanh mẫu phân bổ (VD: 1 Bắc + 1 Nam, 2 Bắc + 2 Nam, 3 đêm Nam...) hoặc chọn riêng khách sạn cho từng đêm:</p>
              </div>
              <span class="text-[11px] font-bold text-brand bg-brand-light px-2.5 py-1 rounded-lg border border-emerald-200">Nam Đảo · Bắc Đảo</span>
            </div>

            <!-- Preset Pills for Combo Nights -->
            <div id="cd-hotel-presets" class="flex flex-wrap items-center gap-2 mb-4 pb-3 border-b border-slate-100"></div>

            <!-- Dynamic Night-by-Night Hotel Cards -->
            <div id="cd-nights-hotel-list" class="grid grid-cols-1 md:grid-cols-2 gap-3.5"></div>
          </section>

          <!-- 4. VÉ MÁY BAY 2 CHIỀU API AIRGATE & VÉ TÀU/PHÀ -->
          <section class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-sm space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
              <div>
                <h2 class="text-lg font-extrabold text-slate-900">4. Vé Máy Bay / Tàu Cao Tốc / Phà Hà Tiên &amp; Vé Vui Chơi</h2>
                <p class="text-xs text-slate-500 mt-0.5">Chọn trực tiếp chuyến bay (SGN/HAN), tàu cao tốc Rạch Giá hoặc phà Thạnh Thới Hà Tiên ⇄ Phú Quốc:</p>
              </div>
              <span class="text-[11px] font-bold text-sky-700 bg-sky-50 border border-sky-200 px-2.5 py-1 rounded-lg">Vé máy bay &amp; tàu/phà · Rooty báo giá</span>
            </div>

            <div class="flex flex-wrap gap-2">
              <button type="button" id="cd-route-none" onclick="setComboRoute('none')" class="px-3.5 py-2 rounded-xl text-xs font-extrabold bg-brand text-white border border-brand transition">
                Tự túc vé (+0đ)
              </button>
              <button type="button" id="cd-route-sgn" onclick="setComboRoute('sgn')" class="px-3.5 py-2 rounded-xl text-xs font-extrabold bg-slate-100 text-slate-700 border border-slate-200 hover:bg-slate-200 transition">
                ✈️ Bay TP.HCM (SGN ⇄ PQC) · Rooty báo giá
              </button>
              <button type="button" id="cd-route-han" onclick="setComboRoute('han')" class="px-3.5 py-2 rounded-xl text-xs font-extrabold bg-slate-100 text-slate-700 border border-slate-200 hover:bg-slate-200 transition">
                ✈️ Bay Hà Nội (HAN ⇄ PQC) · Rooty báo giá
              </button>
              <button type="button" id="cd-route-ferry" onclick="setComboRoute('ferry')" class="px-3.5 py-2 rounded-xl text-xs font-extrabold bg-slate-100 text-slate-700 border border-slate-200 hover:bg-slate-200 transition">
                ⛴️ Tàu Rạch Giá ⇄ PQC · Rooty báo giá
              </button>
              <button type="button" id="cd-route-hatien" onclick="setComboRoute('hatien')" class="px-3.5 py-2 rounded-xl text-xs font-extrabold bg-slate-100 text-slate-700 border border-slate-200 hover:bg-slate-200 transition">
                🚢 Phà Hà Tiên ⇄ Phú Quốc · Rooty báo giá
              </button>
            </div>

            <div id="cd-flight-selector-box"></div>

            <div class="pt-3 border-t border-slate-100">
              <div class="text-xs font-extrabold text-slate-700 mb-2">🎟️ Mua kèm Vé vui chơi &amp; Tour đảo ưu đãi Rooty Trip:</div>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs">
                <label class="flex items-center justify-between p-3 rounded-xl border border-slate-200 hover:border-brand cursor-pointer">
                  <div class="flex items-center gap-2.5">
                    <input type="checkbox" class="cd-addon-chk accent-brand w-4 h-4" data-price="0" data-name="Vé Cáp treo Hòn Thơm 2 chiều" onchange="updateComboCalculation()" />
                    <span class="font-bold text-slate-800">Vé Cáp treo Hòn Thơm 2 chiều</span>
                  </div>
                  <span class="font-extrabold text-amber-700">Rooty báo giá</span>
                </label>
                <label class="flex items-center justify-between p-3 rounded-xl border border-slate-200 hover:border-brand cursor-pointer">
                  <div class="flex items-center gap-2.5">
                    <input type="checkbox" class="cd-addon-chk accent-brand w-4 h-4" data-price="0" data-name="Vé VinWonders & Thủy cung" onchange="updateComboCalculation()" />
                    <span class="font-bold text-slate-800">Vé VinWonders &amp; Thủy cung</span>
                  </div>
                  <span class="font-extrabold text-amber-700">Rooty báo giá</span>
                </label>
                <label class="flex items-center justify-between p-3 rounded-xl border border-slate-200 hover:border-brand cursor-pointer">
                  <div class="flex items-center gap-2.5">
                    <input type="checkbox" class="cd-addon-chk accent-brand w-4 h-4" data-price="0" data-name="Tour Cano 3 Đảo" onchange="updateComboCalculation()" />
                    <span class="font-bold text-slate-800">Tour Cano 3 Đảo</span>
                  </div>
                  <span class="font-extrabold text-amber-700">Rooty báo giá</span>
                </label>
                <label class="flex items-center justify-between p-3 rounded-xl border border-slate-200 hover:border-brand cursor-pointer">
                  <div class="flex items-center gap-2.5">
                    <input type="checkbox" class="cd-addon-chk accent-brand w-4 h-4" data-price="0" data-name="Show Symphony of the Sea" onchange="updateComboCalculation()" />
                    <span class="font-bold text-slate-800">Vé Show Symphony of the Sea</span>
                  </div>
                  <span class="font-extrabold text-amber-700">Rooty báo giá</span>
                </label>
              </div>
            </div>
          </section>

          <!-- 5. Gợi ý lịch trình Combo 3N2Đ linh hoạt -->
          <section class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-sm space-y-4">
            <h2 id="cd-lt-h2" class="text-lg font-extrabold text-slate-900">🗺️ 5. Lịch trình combo</h2>
            <div id="cd-lich-trinh" class="grid grid-cols-1 md:grid-cols-3 gap-3 text-xs">
              <div class="bg-slate-50 border border-slate-200 rounded-xl p-3.5">
                <span class="px-2 py-0.5 rounded bg-brand text-white font-extrabold">NGÀY 1</span>
                <div class="font-extrabold text-slate-900 mt-2">Đón Sân Bay / Cảng – Check-in Khách Sạn</div>
                <p class="text-slate-600 mt-1 leading-relaxed">Xe đón tại sân bay PQC / cảng tàu đưa về nhận phòng khách sạn. Chiều tự do tắm biển, ngắm hoàng hôn Cầu Hôn &amp; dạo chợ đêm VuiFest.</p>
              </div>
              <div class="bg-slate-50 border border-slate-200 rounded-xl p-3.5">
                <span class="px-2 py-0.5 rounded bg-brand text-white font-extrabold">NGÀY 2</span>
                <div class="font-extrabold text-slate-900 mt-2">Khám Phá Đảo Ngọc Tự Do</div>
                <p class="text-slate-600 mt-1 leading-relaxed">Dùng Buffet sáng tại khách sạn. Tự do đi Cáp treo Hòn Thơm, Cano 3 Đảo hoặc vui chơi VinWonders / Grand World.</p>
              </div>
              <div class="bg-slate-50 border border-slate-200 rounded-xl p-3.5">
                <span class="px-2 py-0.5 rounded bg-brand text-white font-extrabold">NGÀY 3</span>
                <div class="font-extrabold text-slate-900 mt-2">Thư Giãn – Mua Đặc Sản – Tiễn Khách</div>
                <p class="text-slate-600 mt-1 leading-relaxed">Ăn sáng, check-out lúc 12:00. Xe riêng đưa đoàn mua đặc sản địa phương và tiễn ra sân bay PQC / cảng tàu đúng giờ khởi hành.</p>
              </div>
            </div>
          </section>

          <!-- 6. QUY ĐỊNH & ĐIỀU KHOẢN COMBO PHÚ QUỐC (MỚI BỔ SUNG SAU LỊCH TRÌNH) -->
          <section class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-sm space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-2">
              <h2 class="text-lg font-extrabold text-slate-900">📋 6. Quy định &amp; Điều khoản Combo Phú Quốc</h2>
              <span class="text-[11px] font-bold text-brand bg-brand-light px-2.5 py-1 rounded-lg border border-emerald-200">Khách sạn Nam &amp; Bắc Đảo · Rooty báo giá phòng</span>
            </div>

            <!-- 6.1 Bao gồm & Không bao gồm -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs sm:text-sm">
              <div class="bg-emerald-50/60 border border-emerald-200 rounded-xl p-4">
                <h3 class="font-extrabold text-brand mb-2">✅ Combo đã bao gồm:</h3>
                <ul id="cd-bao-gom" class="space-y-1.5 text-slate-700 text-xs leading-relaxed">
                  <li>• Dịch vụ theo chương trình combo (khách sạn, vé tham quan, đưa đón) như mô tả trên trang này — Rooty xác nhận chi tiết khi báo giá.</li>
                </ul>
              </div>
              <div class="bg-rose-50/50 border border-rose-200 rounded-xl p-4">
                <h3 class="font-extrabold text-rose-800 mb-2">❌ Combo chưa bao gồm:</h3>
                <ul id="cd-chua-gom" class="space-y-1.5 text-slate-700 text-xs leading-relaxed">
                  <li>• Vé máy bay, vé tàu cao tốc Rạch Giá hoặc phà Hà Tiên (Rooty báo giá nếu chọn tại Mục 4).</li>
                  <li>• Chi phí cá nhân và dịch vụ ngoài chương trình combo.</li>
                  <li>• Phụ thu phòng đơn, nâng hạng phòng, giai đoạn Lễ/Tết (nếu có): Rooty báo theo khách sạn.</li>
                </ul>
              </div>
            </div>

            <!-- 6.2 Giờ nhận phòng, trả phòng & Thủ tục -->
            <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-2 text-xs text-slate-700 leading-relaxed">
              <h3 class="font-extrabold text-slate-900 text-sm">🕒 Quy định Nhận phòng (Check-in), Trả phòng (Check-out) &amp; Giấy tờ tùy thân</h3>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                <div class="bg-white p-3 rounded-lg border border-slate-200">
                  <div class="font-extrabold text-brand">• Giờ nhận phòng (Check-in): Từ 14:00</div>
                  <p class="text-slate-600 mt-1">Hỗ trợ nhận phòng sớm miễn phí nếu khách sạn có sẵn phòng trống. Trường hợp bay chuyến sáng sớm, quý khách có thể gửi hành lý miễn phí tại quầy lễ tân để đi tham quan ngay.</p>
                </div>
                <div class="bg-white p-3 rounded-lg border border-slate-200">
                  <div class="font-extrabold text-rose-700">• Giờ trả phòng (Check-out): Trước 12:00 trưa</div>
                  <p class="text-slate-600 mt-1">Trả phòng muộn: theo quy định khách sạn, Rooty báo phụ thu (nếu có).</p>
                </div>
              </div>
              <p class="pt-1 text-slate-600">
                <strong>Giấy tờ bắt buộc:</strong> Người lớn mang theo CCCD gắn chip hoặc Hộ chiếu còn hạn; Trẻ em dưới 14 tuổi mang theo Giấy khai sinh bản gốc hoặc bản sao trích lục có dấu đỏ khi làm thủ tục nhận phòng và lên máy bay/tàu/phà.
              </p>
            </div>

            <!-- 6.3 Chính sách trẻ em & Giường phụ -->
            <div class="border border-slate-200 rounded-xl overflow-hidden text-xs">
              <div class="bg-amber-50 px-4 py-2.5 border-b border-amber-200 font-extrabold text-amber-950 text-sm">
                👶 Chính sách Trẻ em &amp; Phụ thu Giường phụ (Extra Bed)
              </div>
              <div class="divide-y divide-slate-100 bg-white"><div class="p-3.5"><strong class="text-slate-900">• Trẻ em, giường phụ:</strong> <span class="text-slate-600">theo quy định của khách sạn trong combo — Rooty báo giá khi đặt.</span></div><div class="p-3.5 bg-sky-50/60 text-sky-950">
                  <strong>Lưu ý vé phương tiện trẻ em:</strong> Giá vé máy bay, tàu, phà cho trẻ em và em bé theo quy định từng hãng — Rooty báo giá.</div>
              </div>
            </div>

            <!-- 6.4 Chính sách giữ chỗ, đổi ngày & hoàn/hủy Combo -->
            <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 text-xs text-slate-700 leading-relaxed space-y-1.5">
              <h3 class="font-extrabold text-slate-900 text-sm mb-1">🔄 Chính sách Giữ chỗ miễn phí, Đổi ngày &amp; Hoàn/Hủy Combo</h3>
              <div>• <strong>Giữ chỗ miễn phí (chưa thanh toán):</strong> gửi yêu cầu không phải là xác nhận đặt combo. Rooty Trip kiểm tra phòng khách sạn và vé, gọi / nhắn Zalo báo giá; yêu cầu chỉ được giữ khi Rooty đã xác nhận, khi chốt đặt cọc theo chính sách (combo: tối thiểu 70%).</div>
              <div>• <strong>Đổi ngày, hoàn / huỷ:</strong> theo <a href="/chinh-sach-thanh-toan-hoan-huy/" class="text-brand font-bold underline">Chính sách thanh toán &amp; hoàn huỷ</a> của Rooty Trip và điều kiện của khách sạn, hãng bay / tàu trong combo — Rooty báo rõ khi xác nhận.</div>
            </div>
          </section>
        </div>

        <!-- RIGHT STICKY BOOKING BOX COMBO (4/12 - 32%) -->
        <aside class="lg:col-span-4 sticky top-[76px] bg-white rounded-2xl border-2 border-slate-200 p-5 shadow-lg">
          <div class="pb-3.5 border-b border-slate-100 mb-3.5">
            <div class="text-xs font-semibold text-slate-500">Đơn giá Combo / người lớn:</div>
            <div class="flex items-baseline gap-1.5 mt-0.5">
              <strong id="cd-sb-unit" class="text-2xl sm:text-3xl font-extrabold text-rose-600">2.790.000đ</strong>
              <span class="text-xs text-slate-500">/ khách</span>
            </div>
          </div>

          <!-- Steppers -->
          <div class="space-y-2.5 mb-3">
            <div class="flex items-center justify-between p-2.5 rounded-xl border border-slate-200">
              <div>
                <div class="text-xs sm:text-sm font-extrabold text-slate-900">Người lớn</div>
                <div id="cd-sb-adult-sub" class="text-[11px] text-slate-500">Ngủ ghép 2 khách/phòng</div>
              </div>
              <div class="flex items-center gap-2.5">
                <button type="button" onclick="updateComboPax('adult', -1)" class="w-7 h-7 rounded-full border border-slate-300 font-bold hover:border-brand hover:text-brand">−</button>
                <span id="cd-pax-adult" class="font-extrabold text-sm w-4 text-center">2</span>
                <button type="button" onclick="updateComboPax('adult', 1)" class="w-7 h-7 rounded-full border border-slate-300 font-bold hover:border-brand hover:text-brand">+</button>
              </div>
            </div>

            <div class="flex items-center justify-between p-2.5 rounded-xl border border-slate-200">
              <div>
                <div class="text-xs sm:text-sm font-extrabold text-slate-900">Trẻ em</div>
                <div id="cd-sb-child-sub" class="text-[11px] text-slate-500">Rooty báo giá theo khách sạn</div>
              </div>
              <div class="flex items-center gap-2.5">
                <button type="button" onclick="updateComboPax('child', -1)" class="w-7 h-7 rounded-full border border-slate-300 font-bold hover:border-brand hover:text-brand">−</button>
                <span id="cd-pax-child" class="font-extrabold text-sm w-4 text-center">0</span>
                <button type="button" onclick="updateComboPax('child', 1)" class="w-7 h-7 rounded-full border border-slate-300 font-bold hover:border-brand hover:text-brand">+</button>
              </div>
            </div>

            <div class="flex items-center justify-between p-2.5 rounded-xl border border-slate-200">
              <div>
                <div class="text-xs sm:text-sm font-extrabold text-slate-900">Em bé</div>
                <div id="cd-sb-infant-sub" class="text-[11px] text-slate-500">Theo quy định khách sạn</div>
              </div>
              <div class="flex items-center gap-2.5">
                <button type="button" onclick="updateComboPax('infant', -1)" class="w-7 h-7 rounded-full border border-slate-300 font-bold hover:border-brand hover:text-brand">−</button>
                <span id="cd-pax-infant" class="font-extrabold text-sm w-4 text-center">0</span>
                <button type="button" onclick="updateComboPax('infant', 1)" class="w-7 h-7 rounded-full border border-slate-300 font-bold hover:border-brand hover:text-brand">+</button>
              </div>
            </div>
          </div>

          <div class="bg-slate-50 rounded-xl border border-slate-100 p-3.5 space-y-2 text-xs mb-4">
            <div class="flex justify-between gap-2"><span class="text-slate-500">Hạng gói Combo:</span><strong id="cd-sb-tier" class="text-slate-900 text-right">Gói Tiêu Chuẩn</strong></div>
            <div class="flex justify-between gap-2"><span class="text-slate-500">Nhận – Trả phòng:</span><strong id="cd-sb-dates" class="text-slate-900">12/12 → 14/12 (2 đêm)</strong></div>
            <div class="pt-1.5 border-t border-slate-200">
              <div class="text-slate-500 mb-1">Khách sạn từng đêm:</div>
              <div id="cd-sb-nights-summary" class="space-y-1 font-bold text-brand"></div>
            </div>
            <div class="flex justify-between gap-2 pt-1.5 border-t border-slate-200"><span class="text-slate-500">Vé bay / Tàu / Phà:</span><strong id="cd-sb-flight" class="text-slate-900 text-right">Tự túc vé (+0đ)</strong></div>
          </div>

          <div id="cd-single-note" class="hidden mb-3 px-3 py-2 rounded-lg bg-amber-50 border border-amber-200 text-[11px] text-amber-900 font-semibold">
            ℹ️ Đi 1 người lớn: Rooty báo phụ thu phòng đơn (nếu có).
          </div>

          <!-- Cảnh báo khi chọn ngày cao điểm / vé cần check giá thực tế ở Combo -->
          <div id="cd-consult-notice" class="hidden mb-3 p-3 rounded-xl bg-amber-50 border border-amber-300 text-xs text-amber-950 space-y-1">
            <div class="font-extrabold flex items-center gap-1.5 text-amber-900">
              <span>⚠️</span> Ngày lễ cao điểm — Cần kiểm tra giá thực tế
            </div>
            <p id="cd-consult-reason" class="text-[11px] text-amber-800 leading-relaxed">
              Quỹ phòng khách sạn &amp; giá vé máy bay hãng bay ngày này biến động theo giờ, nhân viên cần kiểm tra trực tiếp trước khi chốt giữ chỗ.
            </p>
          </div>

          <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 flex items-center justify-between mb-3.5">
            <div>
              <span class="text-xs font-extrabold text-amber-900 block">Tổng giá dự kiến:</span>
              <span class="text-[10.5px] text-amber-700 font-medium">Chưa cần thanh toán ngay</span>
            </div>
            <strong id="cd-sb-total" class="text-xl font-extrabold text-rose-600">5.580.000đ</strong>
          </div>

          <!-- 2 Nút hành động Combo: Đặt giữ chỗ miễn phí & Nhận tư vấn báo giá -->
          <div class="space-y-2">
            <button type="button" id="cd-btn-hold" onclick="openBookingModal('combo', 'hold')"
              class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-brand to-emerald-700 text-white shadow-md shadow-brand/25 hover:brightness-95 transition text-center">
              <div class="font-extrabold text-sm leading-tight">Đặt giữ chỗ miễn phí</div>
              <div class="text-[10.5px] font-medium text-emerald-100 mt-0.5">Chưa thanh toán • Nhân viên kiểm tra giá thực tế &amp; liên hệ</div>
            </button>

            <button type="button" id="cd-btn-consult" onclick="openBookingModal('combo', 'consult')"
              class="w-full py-2.5 px-4 rounded-xl border-2 border-brand bg-brand-light/60 text-brand font-extrabold text-xs sm:text-sm hover:bg-brand-light transition flex items-center justify-center gap-2">
              <span>💬</span>
              <span>Nhận tư vấn báo giá</span>
            </button>
          </div>
        </aside>
      </div>
    </div>
  </section>
  <div id="mobileStickyBar" class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur-md border-t border-slate-200 px-3 py-2.5 shadow-[0_-4px_20px_rgba(0,0,0,0.08)] hidden">
    <div class="max-w-7xl mx-auto flex items-center justify-between gap-2">
      <div class="min-w-0">
        <div class="text-[10px] text-slate-500 font-semibold">Tổng dự kiến (chưa thanh toán)</div>
        <div id="mob-bar-total" class="text-base font-extrabold text-rose-600 truncate">11.900.000đ</div>
      </div>
      <div class="flex items-center gap-1.5 shrink-0">
        <button type="button" id="mob-btn-consult" onclick="triggerMobileAction('consult')"
          class="px-3 py-2.5 rounded-xl border-2 border-brand bg-brand-light text-brand font-extrabold text-xs">
          💬 Tư vấn
        </button>
        <button type="button" id="mob-btn-hold" onclick="triggerMobileAction('hold')"
          class="px-3.5 py-2.5 rounded-xl bg-brand-accent text-white font-extrabold text-xs shadow">
          Giữ chỗ miễn phí
        </button>
      </div>
    </div>
  </div>
  <div id="bookingModalOverlay" class="fixed inset-0 z-50 bg-slate-900/70 backdrop-blur-sm hidden items-center justify-center p-4" onclick="if(event.target===this) closeBookingModal()">
    <div id="bookingModalPrintArea" class="bg-white rounded-2xl max-w-lg w-full max-h-[92vh] overflow-y-auto shadow-2xl border border-slate-200">
      <div id="modalHeaderBar" class="bg-brand text-white px-5 py-4 flex items-center justify-between sticky top-0 z-10">
        <div>
          <h3 id="modalTitle" class="font-extrabold text-base">Đặt Giữ Chỗ Miễn Phí (Chưa Thanh Toán)</h3>
          <div id="modalSubtitle" class="text-[11px] text-emerald-200">Nhân viên Rooty Trip kiểm tra giá vé &amp; phòng thực tế trước khi chốt</div>
        </div>
        <button type="button" onclick="closeBookingModal()" class="w-8 h-8 rounded-full bg-white/15 hover:bg-white/25 font-bold text-sm">✕</button>
      </div>

      <!-- Form nhập thông tin giữ chỗ / tư vấn -->
      <div id="modalFormStep" class="p-5 space-y-4">
        <div id="modalNoticeBanner" class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-950 leading-relaxed">
          ✓ <strong>Chưa cần thanh toán ngay:</strong> Hệ thống ghi nhận cấu hình Tour/Combo, chuyến bay hãng bay / tàu phà và khách sạn từng đêm của quý khách. Chuyên viên Rooty Trip sẽ kiểm tra quỹ phòng &amp; giá vé thực tế rồi liên hệ qua Zalo/SĐT.
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
          <div>
            <label class="block text-[11px] font-bold text-slate-600 mb-1">Họ và tên trưởng đoàn *</label>
            <input type="text" id="modalCustName" placeholder="VD: Nguyễn Minh Anh" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs sm:text-sm font-medium focus:outline-none focus:border-brand" />
          </div>
          <div>
            <label class="block text-[11px] font-bold text-slate-600 mb-1">Số điện thoại / Zalo *</label>
            <input type="tel" id="modalCustPhone" placeholder="VD: 0909 123 456" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs sm:text-sm font-medium focus:outline-none focus:border-brand" />
          </div>
        </div>

        <div>
          <label class="block text-[11px] font-bold text-slate-600 mb-1">Ghi chú yêu cầu riêng (nếu có)</label>
          <textarea id="modalCustNote" rows="2" placeholder="VD: Cần check giá vé máy bay giờ sáng sớm, vé phà chở xe máy hoặc phòng tầng cao..."
            class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-medium focus:outline-none focus:border-brand"></textarea>
        </div>

        <div id="modalSummaryRows" class="bg-slate-50 rounded-xl border border-slate-200 p-4 space-y-2 text-xs"></div>

        <div class="grid grid-cols-1 gap-2.5 pt-1">
          <button type="button" id="modalSubmitBtn" onclick="submitBookingDemo()" class="py-2.5 px-3 rounded-xl bg-brand-accent text-white font-extrabold text-xs shadow-md hover:bg-amber-600 transition">
            ✓ Gửi giữ chỗ miễn phí
          </button>
        </div>
      </div>

      <!-- Màn hình xác nhận thành công sau khi gửi -->
      <div id="modalSuccessStep" class="hidden p-6 space-y-4 text-center">
        <div class="w-14 h-14 rounded-2xl bg-emerald-100 text-brand text-3xl flex items-center justify-center mx-auto font-extrabold">
          ✓
        </div>
        <div>
          <h4 id="successHeading" class="text-lg font-extrabold text-slate-900">Đã Tiếp Nhận Yêu Cầu Giữ Chỗ Tạm Thời!</h4>
          <p id="successMessage" class="text-xs sm:text-sm text-slate-600 mt-1.5 leading-relaxed">
            Nhân viên tư vấn Rooty Trip đang kiểm tra quỹ phòng &amp; vé bay/tàu/phà thực tế, sẽ liên hệ qua Zalo/SĐT để chốt giá và hướng dẫn thanh toán.
          </p>
        </div>

        <div id="successReceiptBox" class="bg-slate-50 border border-slate-200 rounded-xl p-4 text-left text-xs space-y-1.5"></div>

        <div class="grid grid-cols-1 gap-2.5 pt-1">
          <button type="button" onclick="closeBookingModal()" class="py-2.5 px-3 rounded-xl bg-brand text-white font-extrabold text-xs hover:bg-brand-dark transition">
            Hoàn tất &amp; Quay lại
          </button>
        </div>
      </div>
    </div>
  </div>
  <div id="lightboxModal" class="fixed inset-0 z-50 bg-black/85 hidden items-center justify-center p-4" onclick="this.classList.add('hidden'); this.classList.remove('flex')">
    <img id="lightboxImg" src="" alt="Phóng to" class="max-w-full max-h-[88vh] rounded-2xl shadow-2xl object-contain" />
  </div>
  <div id="toastBox" class="fixed bottom-5 right-5 z-50 bg-brand text-white px-4 py-3 rounded-xl text-xs sm:text-sm font-bold shadow-xl hidden"></div>
</div>
RTCB;
?>
<div class="rt-cb-cf7" aria-hidden="true"><?php echo do_shortcode( '[contact-form-7 id="' . (int) ROOTY_CB_CF7 . '"]' ); ?></div>
<?php endif; ?>
<script id="rt-cb-js">
<?php echo <<<'RTCB'
window.__tailwindConfig = {
      theme: {
        extend: {
          colors: {
            brand: {
              DEFAULT: '#31827b',
              dark: '#266862',
              light: '#eef6f5',
              accent: '#fcd34d',
              accentDark: '#e5b733',
              sand: '#FAFAF8'
            }
          },
          fontFamily: {
            sans: ['Be Vietnam Pro', 'sans-serif'],
            display: ['Plus Jakarta Sans', 'sans-serif'],
          }
        }
      }
    }
  

    // 1. DỮ LIỆU 9 TOUR PHÚ QUỐC TRỌN GÓI CHUẨN WEB ROOTY TRIP
    const TOURS = [
      {
        id: 'fam01',
        code: 'RT-PQ3N2D-FAM01',
        title: 'Tour Phú Quốc 3N2Đ Cho Gia Đình Thích Vui Chơi',
        badge: 'Best Seller 2026',
        badgeColor: 'bg-brand-accent',
        duration: '3N2Đ',
        transport: 'Land Tour',
        origin: 'Phú Quốc',
        hotel: '1đ Bắc Đảo + 1đ Nam Đảo',
        price: 5700000,
        tags: ['VinWonders 6 phân khu', 'Cáp treo Hòn Thơm & Buffet 70 món', 'Cano 3 Đảo & Tặng vé Cầu Hôn'],
        img: 'https://images.unsplash.com/photo-1513889961551-628c1e5e2ee9?auto=format&fit=crop&w=800&q=80',
        subImgs: [
          'https://images.unsplash.com/photo-1590523277543-a94d2e4eb00b?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=500&q=80'
        ],
        highlights6: [
          { icon: '🎡', label: 'Vui chơi Bắc Đảo', val: 'VinWonders 6 phân khu & Cung điện Hải Vương' },
          { icon: '🚡', label: 'Vui chơi Nam Đảo', val: 'Cáp treo Hòn Thơm 2 chiều & Công viên Aquatopia' },
          { icon: '🚤', label: 'Biển đảo', val: 'Cano 3 Đảo Hòn Mây Rút – Móng Tay – Gầm Ghì' },
          { icon: '🍽️', label: 'Ẩm thực trọn gói', val: '07 bữa (gồm Buffet 70 món & Hải sản 8 món)' },
          { icon: '🏨', label: 'Lưu trú 2 đầu đảo', val: '1 đêm Bắc Đảo + 1 đêm Thị Trấn Hoàng Hôn' },
          { icon: '🎁', label: 'Quà tặng độc quyền', val: 'Tặng vé Cầu Hôn (Kiss Bridge) & chụp Flycam' }
        ],
        itinerary: [
          {
            day: 'NGÀY 1',
            title: 'Đón Sân Bay – VinWonders 6 Phân Khu – Grand World & Show Sắc Màu Venice',
            meals: 'Buffet trưa · Ăn tối',
            slots: [
              { time: '08:30 – 11:30', desc: 'Xe du lịch & HDV Rooty Trip đón đoàn tại sân bay Phú Quốc (PQC), di chuyển lên Bắc Đảo, dùng bữa trưa Buffet và nhận phòng khách sạn khu vực Grand World.' },
              { time: '13:30 – 17:30', desc: 'Vui chơi trọn vẹn 6 phân khu tại VinWonders Phú Quốc: Đại lộ Châu Âu, Thế giới Lốc Xoáy, Cung điện Hải Vương (Thủy cung lớn top 5 thế giới) & xem Show Once.' },
              { time: '18:30 – 21:30', desc: 'Ăn tối đặc sản, tự do dạo phố không ngủ Grand World, check-in Nhà Tre, kênh đào Venice và xem show thực cảnh Sắc Màu Venice.' }
            ]
          },
          {
            day: 'NGÀY 2',
            title: 'Tour Cano 3 Đảo Lặn San Hô – Thị Trấn Hoàng Hôn & Tặng Vé Cầu Hôn',
            meals: 'Ăn sáng · Trưa hải sản 8 món · Ăn tối',
            slots: [
              { time: '08:30 – 12:00', desc: 'Trả phòng Bắc Đảo, xuống cảng An Thới lên Cano cao tốc khám phá 3 đảo: Hòn Mây Rút (chụp ảnh máy cơ & quay Flycam miễn phí), Hòn Gầm Ghì (lặn ngắm san hô tự nhiên) & Hòn Móng Tay.' },
              { time: '12:30 – 15:30', desc: 'Thưởng thức thực đơn trưa 8 món hải sản tươi sống trên đảo, sau đó về nhận phòng khách sạn tại Thị Trấn Hoàng Hôn – Địa Trung Hải.' },
              { time: '16:30 – 21:00', desc: 'Dạo bước ngắm hoàng hôn trên Cầu Hôn (Kiss Bridge – đã tặng kèm vé vào cổng), khám phá chợ đêm bên biển VUIFest Bazaar & ngắm pháo hoa.' }
            ]
          },
          {
            day: 'NGÀY 3',
            title: 'Cáp Treo Hòn Thơm 2 Chiều – Công Viên Nước Aquatopia – Buffet 70 Món – Tiễn Bay',
            meals: 'Ăn sáng · Buffet trưa 70 món',
            slots: [
              { time: '08:30 – 11:45', desc: 'Trả phòng, di chuyển ra Ga Ánh Dương trải nghiệm Cáp treo 3 dây vượt biển dài nhất thế giới sang đảo Hòn Thơm, vui chơi Công viên nước Aquatopia & làng Exotica.' },
              { time: '12:00 – 14:00', desc: 'Dùng bữa Buffet trưa tự chọn hơn 70 món Á – Âu & hải sản tại nhà hàng Mango trên đảo Hòn Thơm.' },
              { time: '14:30 – 17:30', desc: 'Đi cáp treo trở về đất liền, ghé mua sắm đặc sản (nước mắm, tiêu, ngọc trai) và xe đưa đoàn ra sân bay PQC làm thủ tục bay về.' }
            ]
          }
        ]
      },
      {
        id: 'ct7',
        code: 'RT-PQ3N2D-CT7',
        title: 'Tour Phú Quốc 3N2Đ Nam & Bắc Đảo (Mã CT7)',
        badge: 'Tiết kiệm nhất',
        badgeColor: 'bg-brand',
        duration: '3N2Đ',
        transport: 'Land Tour',
        origin: 'Phú Quốc',
        hotel: 'Khách sạn 3★ – 4★ Trung tâm',
        price: 3750000,
        tags: ['Cano 3 Đảo Nam', 'Grand World Bắc đảo', 'Tặng vé Cầu Hôn'],
        img: 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=800&q=80',
        subImgs: [
          'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1513889961551-628c1e5e2ee9?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1590523277543-a94d2e4eb00b?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=500&q=80'
        ],
        highlights6: [
          { icon: '🚤', label: 'Biển đảo', val: 'Cano 3 Đảo, Sunset Town & Grand World' },
          { icon: '🦞', label: 'Ẩm thực', val: '05 bữa ăn đặc sản hải sản Phú Quốc' },
          { icon: '🏨', label: 'Khách sạn', val: '02 đêm khách sạn 3★–4★ Nam/Bắc Đảo' },
          { icon: '👫', label: 'Đối tượng', val: 'Cặp đôi, nhóm bạn thích khám phá' },
          { icon: '📅', label: 'Thời gian', val: 'Khởi hành hằng ngày' },
          { icon: '📸', label: 'Ưu đãi 2026', val: 'Tặng vé Cầu Hôn & chụp ảnh Flycam' }
        ],
        itinerary: [
          { day: 'NGÀY 1', title: 'Đón Đoàn – Check-in Thị Trấn Hoàng Hôn – Cầu Hôn', meals: 'Trưa · Tối', slots: [{ time: '09:00 – 20:30', desc: 'Đón sân bay, ăn trưa gỏi cá trích và tham quan Thị trấn Địa Trung Hải, Cầu Hôn.' }] },
          { day: 'NGÀY 2', title: 'Tour Cano 3 Đảo Lặn San Hô – Hòn Móng Tay – Hòn Mây Rút', meals: 'Sáng · Trưa · Tối', slots: [{ time: '08:30 – 15:30', desc: 'Khám phá quần đảo An Thới bằng cano cao tốc, tắm biển và lặn san hô.' }] },
          { day: 'NGÀY 3', title: 'Bắc Đảo Grand World – Dinh Cậu – Tiễn Sân Bay', meals: 'Sáng · Trưa', slots: [{ time: '08:30 – 16:30', desc: 'Tham quan Grand World, viếng Dinh Cậu và xe tiễn sân bay PQC.' }] }
        ]
      },
      {
        id: 'ct8',
        code: 'RT-PQ3N2D-CT8',
        title: 'Tour Phú Quốc 3N2Đ Trải Nghiệm Đảo Ngọc (Mã CT8)',
        badge: 'Kèm Vé Máy Bay',
        badgeColor: 'bg-sky-600',
        duration: '3N2Đ',
        transport: 'Vé Máy Bay',
        origin: 'TP.HCM',
        hotel: 'Resort 4★ Gần Biển',
        price: 4350000,
        tags: ['Cáp treo Hòn Thơm', 'Cano 3 Đảo', 'Sunset Town'],
        img: 'https://images.unsplash.com/photo-1590523277543-a94d2e4eb00b?auto=format&fit=crop&w=800&q=80',
        subImgs: [
          'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1513889961551-628c1e5e2ee9?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=500&q=80'
        ],
        highlights6: [
          { icon: '🚡', label: 'Điểm tham quan', val: 'Cáp treo Hòn Thơm & Cano 3 Đảo' },
          { icon: '🍽️', label: 'Ẩm thực', val: 'Buffet 70 món Hòn Thơm + Hải sản' },
          { icon: '🏖️', label: 'Lưu trú', val: '02 đêm khách sạn Nam & Bắc Đảo' },
          { icon: '✈️', label: 'Vé máy bay', val: 'Chọn chuyến bay trực tiếp có giá niêm yết' },
          { icon: '📅', label: 'Khởi hành', val: 'Hằng ngày' },
          { icon: '🎁', label: 'Ưu đãi 2026', val: 'Tặng vé Cầu Hôn & ảnh Flycam' }
        ],
        itinerary: [
          { day: 'NGÀY 1', title: 'Bay TP.HCM – Phú Quốc – Sunset Town & Cầu Hôn', meals: 'Trưa · Tối', slots: [{ time: '09:30 – 20:30', desc: 'Đón đoàn tại sân bay PQC, nhận phòng và ngắm hoàng hôn Cầu Hôn.' }] },
          { day: 'NGÀY 2', title: 'Cano 3 Đảo & Cáp Treo Hòn Thơm – Buffet 70 Món', meals: 'Sáng · Buffet trưa · Tối', slots: [{ time: '08:30 – 16:30', desc: 'Lên cano khám phá 3 đảo và đi cáp treo Hòn Thơm.' }] },
          { day: 'NGÀY 3', title: 'Tắm Biển – Mua Đặc Sản – Bay Về TP.HCM', meals: 'Sáng · Trưa', slots: [{ time: '08:00 – 16:45', desc: 'Tắm biển, ăn trưa và xe tiễn ra sân bay PQC.' }] }
        ]
      },
      {
        id: 'ct9',
        code: 'RT-PQ3N2D-CT9',
        title: 'Tour Phú Quốc 3N2Đ Biển Xanh & VinWonders (Mã CT9)',
        badge: 'Giá tốt 2026',
        badgeColor: 'bg-brand',
        duration: '3N2Đ',
        transport: 'Land Tour',
        origin: 'Phú Quốc',
        hotel: 'Aurora Grand World / VinHolidays',
        price: 3500000,
        tags: ['VinWonders Phú Quốc', 'Grand World', 'Tắm biển Bãi Dài'],
        img: 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80',
        subImgs: [
          'https://images.unsplash.com/photo-1513889961551-628c1e5e2ee9?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1590523277543-a94d2e4eb00b?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=500&q=80'
        ],
        highlights6: [
          { icon: '🎢', label: 'Điểm tham quan', val: 'VinWonders & Thành phố Grand World' },
          { icon: '🍜', label: 'Ẩm thực', val: '05 bữa ăn đặc sản Phú Quốc' },
          { icon: '🏨', label: 'Lưu trú', val: '02 đêm khách sạn Bắc Đảo' },
          { icon: '👨‍👩‍👧', label: 'Đối tượng', val: 'Gia đình trẻ, nhóm bạn' },
          { icon: '📅', label: 'Khởi hành', val: 'Hằng ngày' },
          { icon: '🚌', label: 'Di chuyển', val: 'Xe đưa đón sân bay & VinBus miễn phí' }
        ],
        itinerary: [
          { day: 'NGÀY 1', title: 'Đón Sân Bay – Nhận Phòng – Grand World', meals: 'Trưa · Tối', slots: [{ time: '09:00 – 21:00', desc: 'Nhận phòng và khám phá Grand World về đêm.' }] },
          { day: 'NGÀY 2', title: 'Trọn Ngày Vui Chơi Tại VinWonders & Thủy Cung', meals: 'Sáng · Trưa · Tối', slots: [{ time: '09:00 – 19:30', desc: 'Vui chơi toàn bộ phân khu tại VinWonders và xem show Once.' }] },
          { day: 'NGÀY 3', title: 'Tắm Biển Bãi Dài – Mua Đặc Sản – Tiễn Sân Bay', meals: 'Sáng · Trưa', slots: [{ time: '08:30 – 15:00', desc: 'Tắm biển Bãi Dài và xe tiễn sân bay PQC.' }] }
        ]
      },
      {
        id: 'ct10',
        code: 'RT-PQ4N3D-CT10',
        title: 'Tour Phú Quốc 4N3Đ Hòn Thơm, VinWonders & Safari (Mã CT10)',
        badge: 'Trọn vẹn 4N3Đ',
        badgeColor: 'bg-brand-accent',
        duration: '4N3Đ',
        transport: 'Vé Máy Bay',
        origin: 'Hà Nội',
        hotel: '2đ Bắc Đảo + 1đ Nam Đảo',
        price: 5815000,
        tags: ['Vinpearl Safari', 'VinWonders', 'Cáp treo Hòn Thơm & Cano 3 Đảo'],
        img: 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=800&q=80',
        subImgs: [
          'https://images.unsplash.com/photo-1513889961551-628c1e5e2ee9?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1590523277543-a94d2e4eb00b?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=500&q=80'
        ],
        highlights6: [
          { icon: '🦁', label: 'Điểm tham quan', val: 'Full VinWonders, Safari & Hòn Thơm' },
          { icon: '🍽️', label: 'Ẩm thực', val: '09 bữa ăn (gồm Buffet Hòn Thơm)' },
          { icon: '🏨', label: 'Lưu trú', val: '2đ Bắc Đảo + 1đ Địa Trung Hải' },
          { icon: '✈️', label: 'Phù hợp bay xa', val: 'Lý tưởng cho khách bay từ Hà Nội' },
          { icon: '📅', label: 'Thời lượng', val: '4 Ngày 3 Đêm thong thả' },
          { icon: '🎁', label: 'Ưu đãi 2026', val: 'Tặng vé Cầu Hôn & chụp ảnh Flycam' }
        ],
        itinerary: [
          { day: 'NGÀY 1', title: 'Bay Hà Nội – Phú Quốc – Grand World', meals: 'Trưa · Tối', slots: [{ time: '10:00 – 21:00', desc: 'Đón đoàn tại PQC, nhận phòng Bắc Đảo và dạo Grand World.' }] },
          { day: 'NGÀY 2', title: 'Vinpearl Safari – VinWonders & Thủy Cung', meals: 'Sáng · Trưa · Tối', slots: [{ time: '08:30 – 19:30', desc: 'Sáng tham quan vườn thú Safari; chiều vui chơi VinWonders.' }] },
          { day: 'NGÀY 3', title: 'Cano 3 Đảo Nam Phú Quốc – Cầu Hôn Sunset Town', meals: 'Sáng · Trưa · Tối', slots: [{ time: '08:30 – 20:00', desc: 'Lặn san hô 3 đảo, nhận phòng Địa Trung Hải và ngắm hoàng hôn Cầu Hôn.' }] },
          { day: 'NGÀY 4', title: 'Cáp Treo Hòn Thơm – Buffet 70 Món – Bay Về Hà Nội', meals: 'Sáng · Buffet trưa', slots: [{ time: '08:30 – 16:30', desc: 'Đi cáp treo Hòn Thơm, ăn Buffet 70 món và ra sân bay PQC.' }] }
        ]
      },
      {
        id: 'vinpearl',
        code: 'RT-PQ3N2D-VP06',
        title: 'Tour Phú Quốc 3N2Đ Nghỉ Dưỡng Tại Vinpearl (Family)',
        badge: 'Nghỉ dưỡng 5★',
        badgeColor: 'bg-brand-accent',
        duration: '3N2Đ',
        transport: 'Land Tour',
        origin: 'Phú Quốc',
        hotel: 'Vinpearl Resort & Spa 5★',
        price: 5600000,
        tags: ['Vinpearl Resort 5★', 'VinWonders & Safari', 'Buffet sáng 5★'],
        img: 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=800&q=80',
        subImgs: [
          'https://images.unsplash.com/photo-1513889961551-628c1e5e2ee9?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1590523277543-a94d2e4eb00b?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=500&q=80'
        ],
        highlights6: [
          { icon: '🏰', label: 'Lưu trú 5★', val: '02 đêm Vinpearl Resort 5★ Bãi Dài' },
          { icon: '🦁', label: 'Vui chơi', val: 'VinWonders + Vinpearl Safari không giới hạn' },
          { icon: '🥐', label: 'Ẩm thực', val: 'Buffet sáng 5★ + 04 bữa chính đặc sản' },
          { icon: '👨‍👩‍👧‍👦', label: 'Đối tượng', val: 'Gia đình nghỉ dưỡng cao cấp' },
          { icon: '🚐', label: 'Đón tiễn', val: 'Xe riêng đón tiễn sân bay PQC' },
          { icon: '✨', label: 'Tiện ích', val: 'Hồ bơi vô cực, bãi biển riêng Vinpearl' }
        ],
        itinerary: [
          { day: 'NGÀY 1', title: 'Đón Sân Bay – Check-in Vinpearl 5★ – Grand World', meals: 'Trưa · Tối', slots: [{ time: '09:30 – 21:00', desc: 'Nhận phòng Vinpearl Resort 5★ và khám phá Grand World.' }] },
          { day: 'NGÀY 2', title: 'Vinpearl Safari & VinWonders Phú Quốc', meals: 'Sáng · Trưa · Tối', slots: [{ time: '08:30 – 19:30', desc: 'Trọn ngày trải nghiệm Safari và VinWonders.' }] },
          { day: 'NGÀY 3', title: 'Tắm Biển Bãi Dài – Spa & Nghỉ Dưỡng – Tiễn Bay', meals: 'Sáng · Trưa', slots: [{ time: '08:00 – 15:00', desc: 'Thư giãn tại bãi biển riêng Vinpearl và ra sân bay PQC.' }] }
        ]
      },
      {
        id: 'firsttime',
        code: 'RT-PQ3N2D-FT07',
        title: 'Tour Phú Quốc 3N2Đ Dành Cho Khách Lần Đầu Đến Đảo',
        badge: 'Lịch trình chuẩn',
        badgeColor: 'bg-brand',
        duration: '3N2Đ',
        transport: 'Land Tour',
        origin: 'Phú Quốc',
        hotel: 'Khách sạn 3★–4★ Nam & Bắc Đảo',
        price: 3699000,
        tags: ['Đủ điểm check-in hot', 'Cano 3 Đảo', 'Grand World & Cầu Hôn'],
        img: 'https://images.unsplash.com/photo-1519046904884-53103b34b206?auto=format&fit=crop&w=800&q=80',
        subImgs: [
          'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1590523277543-a94d2e4eb00b?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1513889961551-628c1e5e2ee9?auto=format&fit=crop&w=500&q=80'
        ],
        highlights6: [
          { icon: '🧭', label: 'Thiết kế tối ưu', val: 'Đi trọn Bắc – Trung – Nam đảo trong 3N2Đ' },
          { icon: '🚤', label: 'Biển đảo', val: 'Cano 3 Đảo lặn san hô + chụp Flycam' },
          { icon: '🏨', label: 'Lưu trú', val: '02 đêm khách sạn tiện đi chợ đêm' },
          { icon: '🍽️', label: 'Ẩm thực', val: '05 bữa ăn đặc sản địa phương' },
          { icon: '🎁', label: 'Ưu đãi 2026', val: 'Tặng vé tham quan Cầu Hôn' },
          { icon: '📅', label: 'Khởi hành', val: 'Hằng ngày từ 2 khách' }
        ],
        itinerary: [
          { day: 'NGÀY 1', title: 'Đón Đoàn – Dinh Cậu – Grand World Bắc Đảo', meals: 'Trưa · Tối', slots: [{ time: '09:00 – 21:00', desc: 'Tham quan Dinh Cậu và vui chơi Grand World.' }] },
          { day: 'NGÀY 2', title: 'Tour Cano 3 Đảo – Cầu Hôn Sunset Town', meals: 'Sáng · Trưa · Tối', slots: [{ time: '08:30 – 20:00', desc: 'Lặn san hô 3 đảo và ngắm hoàng hôn trên Cầu Hôn.' }] },
          { day: 'NGÀY 3', title: 'Chợ Dương Đông – Cơ Sở Nước Mắm & Ngọc Trai – Tiễn Bay', meals: 'Sáng · Trưa', slots: [{ time: '08:30 – 15:00', desc: 'Tham quan làng nghề truyền thống và ra sân bay PQC.' }] }
        ]
      },
      {
        id: 'family08',
        code: 'RT-PQ3N2D-FM08',
        title: 'Tour Du Lịch Phú Quốc 3N2Đ Dành Cho Gia Đình Thong Thả',
        badge: 'Xe & HDV Riêng',
        badgeColor: 'bg-sky-600',
        duration: '3N2Đ',
        transport: 'Vé Máy Bay',
        origin: 'TP.HCM',
        hotel: 'Resort 4★ Gia Đình',
        price: 5999000,
        tags: ['Xe & HDV riêng gia đình', 'Cáp treo Hòn Thơm', 'VinWonders'],
        img: 'https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=800&q=80',
        subImgs: [
          'https://images.unsplash.com/photo-1513889961551-628c1e5e2ee9?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1590523277543-a94d2e4eb00b?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=500&q=80'
        ],
        highlights6: [
          { icon: '🚐', label: 'Đặc quyền', val: 'Xe du lịch riêng & HDV riêng không ghép đoàn' },
          { icon: '🎡', label: 'Điểm tham quan', val: 'VinWonders, Cáp treo Hòn Thơm & Cầu Hôn' },
          { icon: '🏨', label: 'Lưu trú', val: '02 đêm khách sạn Family Nam & Bắc Đảo' },
          { icon: '🍽️', label: 'Ẩm thực', val: '06 bữa ăn thực đơn riêng cho gia đình' },
          { icon: '⏰', label: 'Linh hoạt', val: 'Chủ động giờ khởi hành phù hợp trẻ nhỏ' },
          { icon: '🎁', label: 'Ưu đãi 2026', val: 'Tặng vé Cầu Hôn & chụp ảnh gia đình' }
        ],
        itinerary: [
          { day: 'NGÀY 1', title: 'Xe Riêng Đón Sân Bay – VinWonders & Thủy Cung', meals: 'Trưa · Tối', slots: [{ time: '09:30 – 20:00', desc: 'Xe riêng đón gia đình tại PQC, đi VinWonders và ăn tối.' }] },
          { day: 'NGÀY 2', title: 'Cáp Treo Hòn Thơm – Buffet 70 Món – Cầu Hôn', meals: 'Sáng · Buffet trưa · Tối', slots: [{ time: '09:00 – 20:00', desc: 'Trải nghiệm cáp treo Hòn Thơm, ăn Buffet và ngắm hoàng hôn Cầu Hôn.' }] },
          { day: 'NGÀY 3', title: 'Nghỉ Ngơi Tại Khách Sạn – Mua Đặc Sản – Tiễn Sân Bay', meals: 'Sáng · Trưa', slots: [{ time: '08:30 – 15:30', desc: 'Tự do nghỉ ngơi và xe riêng đưa ra sân bay.' }] }
        ]
      },
      {
        id: 'ferry09',
        code: 'RT-PQ3N2D-TAU09',
        title: 'Tour Phú Quốc 3N2Đ Vé Tàu / Phà Hà Tiên – Rạch Giá Trọn Gói',
        badge: 'Trọn gói Vé Tàu & Phà',
        badgeColor: 'bg-sky-600',
        duration: '3N2Đ',
        transport: 'Vé Tàu',
        origin: 'Rạch Giá / Hà Tiên',
        hotel: 'Khách sạn 3★–4★ Nam & Bắc Đảo',
        price: 5590000,
        tags: ['Vé tàu cao tốc / Phà Thạnh Thới', 'Cano 3 Đảo & Hòn Thơm', 'Đón Rạch Giá / Hà Tiên'],
        img: 'https://images.unsplash.com/photo-1500375592092-40eb2168fd21?auto=format&fit=crop&w=800&q=80',
        subImgs: [
          'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1590523277543-a94d2e4eb00b?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=500&q=80',
          'https://images.unsplash.com/photo-1513889961551-628c1e5e2ee9?auto=format&fit=crop&w=500&q=80'
        ],
        highlights6: [
          { icon: '🚢', label: 'Vé tàu / phà trọn gói', val: 'Chọn Tàu cao tốc Rạch Giá hoặc Phà Hà Tiên ⇄ Phú Quốc' },
          { icon: '🚤', label: 'Tham quan', val: 'Cano 3 Đảo, Cáp treo Hòn Thơm & Grand World' },
          { icon: '🏨', label: 'Lưu trú', val: '02 đêm khách sạn 3★–4★ Nam & Bắc Đảo' },
          { icon: '🍽️', label: 'Ẩm thực', val: '06 bữa ăn đặc sản Phú Quốc' },
          { icon: '🚐', label: 'Đón tiễn', val: 'Xe đón tận Cảng Bãi Vòng / Cảng Đá Chồng Phú Quốc' },
          { icon: '🎁', label: 'Ưu đãi 2026', val: 'Tặng vé Cầu Hôn & chụp ảnh Flycam' }
        ],
        itinerary: [
          { day: 'NGÀY 1', title: 'Tàu / Phà Ra Phú Quốc – Đón Cảng Đá Chồng / Bãi Vòng – Grand World', meals: 'Trưa · Tối', slots: [{ time: '07:30 – 21:00', desc: 'Khởi hành từ bến tàu Rạch Giá hoặc cảng Thạnh Thới (Hà Tiên) ra Phú Quốc, xe đón nhận phòng và tham quan Grand World.' }] },
          { day: 'NGÀY 2', title: 'Cano 3 Đảo & Cáp Treo Hòn Thơm – Cầu Hôn', meals: 'Sáng · Trưa · Tối', slots: [{ time: '08:30 – 20:00', desc: 'Lặn san hô 3 đảo, đi cáp treo Hòn Thơm và check-in Cầu Hôn.' }] },
          { day: 'NGÀY 3', title: 'Dinh Cậu – Chợ Dương Đông – Tàu / Phà Về Đất Liền', meals: 'Sáng · Trưa', slots: [{ time: '08:30 – 15:30', desc: 'Mua sắm đặc sản và xe đưa ra cảng làm thủ tục về Hà Tiên / Rạch Giá.' }] }
        ]
      }
    ];

    // 2. DỮ LIỆU 14 KHÁCH SẠN ĐỐI TÁC NAM ĐẢO (10) & BẮC ĐẢO (4)
    const PARTNER_HOTELS = [
      { id: 'amalfi', name: 'Time Corner Amalfi Hotel', area: 'Nam Đảo', location: 'Sunset Town – Địa Trung Hải', stars: '4★ Boutique', room: 'Deluxe Sea View Balcony', perk: 'View Cầu Hôn & Pháo hoa trực diện', pricePerNight: 1150000, tourSurcharge: 125000, img: 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=800&q=80' },
      { id: 'venice', name: 'Venice Hotel Phú Quốc', area: 'Nam Đảo', location: 'Sunset Town – Địa Trung Hải', stars: '4★ Boutique', room: 'Superior Venetian Style', perk: 'Sát Quảng trường Con Sò & Chợ đêm VuiFest', pricePerNight: 1050000, tourSurcharge: 0, img: 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=800&q=80' },
      { id: 'routine', name: 'Routine Hotel (Hòn Thơm)', area: 'Nam Đảo', location: 'Đảo Hòn Thơm – An Thới', stars: '4★ Resort Style', room: 'Ocean Breeze Room', perk: 'Gần ga Cáp treo & Công viên nước Aquatopia', pricePerNight: 1100000, tourSurcharge: 150000, img: 'https://images.unsplash.com/photo-1590523277543-a94d2e4eb00b?auto=format&fit=crop&w=800&q=80' },
      { id: 'calista', name: 'Calista Hotel Phú Quốc', area: 'Nam Đảo', location: 'Sunset Town – Địa Trung Hải', stars: '3.5★ Boutique', room: 'Deluxe City & Sea View', perk: 'Thiết kế Địa Trung Hải trẻ trung, đi bộ ra Cầu Hôn', pricePerNight: 950000, tourSurcharge: 75000, img: 'https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=800&q=80' },
      { id: 'sorrento', name: 'Time Corner Sorrento', area: 'Nam Đảo', location: 'Sunset Town – Địa Trung Hải', stars: '4★ Boutique', room: 'Premier Sunset Room', perk: 'Sân thượng ngắm hoàng hôn & pháo hoa cực đẹp', pricePerNight: 1080000, tourSurcharge: 100000, img: 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80' },
      { id: 'pito', name: 'Pito Hotel Phú Quốc', area: 'Nam Đảo', location: 'An Thới – Nam Đảo', stars: '3★ Tiêu chuẩn', room: 'Standard Double / Twin', perk: 'Giá siêu tiết kiệm, sát cảng Cano 3 Đảo', pricePerNight: 780000, tourSurcharge: 0, img: 'https://images.unsplash.com/photo-1519046904884-53103b34b206?auto=format&fit=crop&w=800&q=80' },
      { id: 'season', name: 'Season Hotel Phú Quốc', area: 'Nam Đảo', location: 'Sunset Town – Nam Đảo', stars: '3.5★', room: 'Deluxe Balcony', perk: 'Phòng mới 2025–2026, bữa sáng phong phú', pricePerNight: 890000, tourSurcharge: 60000, img: 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=800&q=80' },
      { id: 'lyn2', name: 'Lyn 2 Hotel Phú Quốc', area: 'Nam Đảo', location: 'An Thới – Sunset Town', stars: '3★', room: 'Superior Double', perk: 'Gần chợ đêm VuiFest Bazaar & nhà hàng hải sản', pricePerNight: 820000, tourSurcharge: 0, img: 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=800&q=80' },
      { id: 'casepia', name: 'Casepia Hotel Phú Quốc', area: 'Nam Đảo', location: 'Sunset Town – Địa Trung Hải', stars: '3.5★ Boutique', room: 'Classic Mediterranean', perk: 'Ban công ngắm toàn cảnh phố Địa Trung Hải', pricePerNight: 920000, tourSurcharge: 0, img: 'https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=800&q=80' },
      { id: 'juliet', name: 'Juliet Hotel Phú Quốc', area: 'Nam Đảo', location: 'Sunset Town – Địa Trung Hải', stars: '3.5★ Boutique', room: 'Romantic Balcony Room', perk: 'Phong cách lãng mạn, lý tưởng cho cặp đôi', pricePerNight: 940000, tourSurcharge: 90000, img: 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80' },
      { id: 'aurora', name: 'Aurora Grand World Hotel', area: 'Bắc Đảo', location: 'Grand World – Bắc Đảo', stars: '4★ Boutique', room: 'Deluxe Venice Canal View', perk: 'Nằm ngay trung tâm Grand World, sát sông Venice', pricePerNight: 980000, tourSurcharge: 0, img: 'https://images.unsplash.com/photo-1513889961551-628c1e5e2ee9?auto=format&fit=crop&w=800&q=80' },
      { id: 'laracine', name: 'La Racine Hotel Phú Quốc', area: 'Bắc Đảo', location: 'Gành Dầu – Bắc Đảo', stars: '4★', room: 'Deluxe Garden & Pool View', perk: 'Không gian xanh yên tĩnh, gần VinWonders & Safari', pricePerNight: 950000, tourSurcharge: 75000, img: 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=800&q=80' },
      { id: 'boss', name: 'Boss Hotel Grand World', area: 'Bắc Đảo', location: 'Grand World – Bắc Đảo', stars: '3.5★', room: 'Superior Grand World', perk: 'Đi bộ 2 phút ra quảng trường Nhạc nước & Teddy Bear', pricePerNight: 850000, tourSurcharge: 50000, img: 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=800&q=80' },
      { id: 'grandbay', name: 'Grand Bay Hotel Phú Quốc', area: 'Bắc Đảo', location: 'Bãi Dài – Bắc Đảo', stars: '4★', room: 'Premier Bay View', perk: 'Gần biển Bãi Dài & trạm xe điện VinBus miễn phí', pricePerNight: 1020000, tourSurcharge: 100000, img: 'https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=800&q=80' }
    ];

    // 3. DỮ LIỆU 9 COMBO THỰC TẾ 2026
    const COMBOS = [
      { id: 'cb1', code: 'CB-WG-3N2D', title: 'Combo 3N2Đ Wyndham Garden Grand World 4★', duration: '3N2Đ', nights: 2, area: 'Bắc Đảo', defaultHotelId: 'aurora', badge: 'Bán chạy Bắc Đảo', price: 2700000, tags: ['02 đêm KS 4★ Bắc Đảo', 'Buffet sáng & Đón sân bay', 'Tặng vé Cầu Hôn'], img: 'https://images.unsplash.com/photo-1513889961551-628c1e5e2ee9?auto=format&fit=crop&w=800&q=80' },
      { id: 'cb2', code: 'CB-DTH-3N2D', title: 'Combo 3N2Đ Địa Trung Hải Ngắm Hoàng Hôn & Pháo Hoa', duration: '3N2Đ', nights: 2, area: 'Nam Đảo', defaultHotelId: 'amalfi', badge: 'Hot Sunset Town', price: 3999000, tags: ['Time Corner Amalfi / Venice', 'Tặng vé Cầu Hôn', 'Đón tiễn sân bay PQC'], img: 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=800&q=80' },
      { id: 'cb3', code: 'CB-WG-4N3D', title: 'Combo 4N3Đ Nghỉ Dưỡng Bắc Đảo & Vui Chơi VinWonders', duration: '4N3Đ', nights: 3, area: 'Bắc Đảo', defaultHotelId: 'laracine', badge: 'Trọn vẹn 4N3Đ', price: 5900000, tags: ['03 đêm KS Bắc Đảo', 'Vé VinWonders & Safari', 'Xe đưa đón sân bay'], img: 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=800&q=80' },
      { id: 'cb4', code: 'CB-VP-2N1D', title: 'Combo Vinpearl 2N1Đ 5★ Ăn 3 Bữa Buffet', duration: '2N1Đ', nights: 1, area: 'Bắc Đảo', defaultHotelId: 'grandbay', badge: 'Full Board 5★', price: 2499000, tags: ['01 đêm Resort 5★ Bãi Dài', 'Ăn 3 bữa Buffet sang trọng', 'Đón tiễn sân bay'], img: 'https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=800&q=80' },
      { id: 'cb5', code: 'CB-TT-2N1D', title: 'Combo Du Lịch Phú Quốc 2N1Đ Tự Túc Tiết Kiệm', duration: '2N1Đ', nights: 1, area: 'Nam Đảo', defaultHotelId: 'pito', badge: 'Siêu tiết kiệm', price: 1799000, tags: ['Pito / Lyn 2 Hotel', 'Buffet sáng hằng ngày', 'Tặng vé Cầu Hôn'], img: 'https://images.unsplash.com/photo-1519046904884-53103b34b206?auto=format&fit=crop&w=800&q=80' },
      { id: 'cb6', code: 'CB-TT-3N2D', title: 'Combo Du Lịch Phú Quốc 3N2Đ Nửa Tour Nửa Tự Túc', duration: '3N2Đ', nights: 2, area: 'Nam Đảo', defaultHotelId: 'calista', badge: 'Linh hoạt nhất', price: 2800000, tags: ['Calista / Season Hotel', 'Kèm Tour Cano 3 Đảo', 'Đón tiễn sân bay PQC'], img: 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=800&q=80' },
      { id: 'cb7', code: 'CB-HS-2N1D', title: 'Combo Hillside 2N1Đ Ngắm Pháo Hoa Từ Ban Công', duration: '2N1Đ', nights: 1, area: 'Nam Đảo', defaultHotelId: 'sorrento', badge: 'View Pháo Hoa', price: 1799000, tags: ['Time Corner Sorrento / Juliet', 'Ban công ngắm pháo hoa', 'Tặng vé Cầu Hôn'], img: 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80' },
      { id: 'cb8', code: 'CB-VP-3N2D-VUI', title: 'Combo 3N2Đ Tự Túc Bắc Đảo Chơi Trọn Vũ Trụ Vin', duration: '3N2Đ', nights: 2, area: 'Bắc Đảo', defaultHotelId: 'boss', badge: 'Vui chơi VinWonders', price: 3300000, tags: ['Boss Hotel Grand World', 'Vé VinWonders Phú Quốc', 'Xe VinBus & đón sân bay'], img: 'https://images.unsplash.com/photo-1590523277543-a94d2e4eb00b?auto=format&fit=crop&w=800&q=80' },
      { id: 'cb9', code: 'CB-HT-3N2D', title: 'Combo 3N2Đ Nghỉ Dưỡng Hòn Thơm & Cáp Treo Vượt Biển', duration: '3N2Đ', nights: 2, area: 'Nam Đảo', defaultHotelId: 'routine', badge: 'Đảo Hòn Thơm', price: 3200000, tags: ['Routine Hotel (Hòn Thơm)', 'Vé Cáp treo Hòn Thơm', 'Công viên nước Aquatopia'], img: 'https://images.unsplash.com/photo-1500375592092-40eb2168fd21?auto=format&fit=crop&w=800&q=80' }
    ];

    // 4. LỊCH KHỞI HÀNH & CHUYẾN BAY AIRGATE / TÀU / PHÀ HÀ TIÊN
    const TOUR_CALENDAR = {
      '2026-12': [
        { iso: '2026-12-10', label: '10/12', weekday: 'Thứ 5 (Ngày thường)', surcharge: 0, seats: 'Còn 8 chỗ', hot: false, consultOnly: false },
        { iso: '2026-12-12', label: '12/12', weekday: 'Thứ 7 (Cuối tuần)', surcharge: 250000, seats: 'Còn 6 chỗ', hot: true, consultOnly: false },
        { iso: '2026-12-15', label: '15/12', weekday: 'Thứ 3 (Ngày thường)', surcharge: 0, seats: 'Còn 9 chỗ', hot: false, consultOnly: false },
        { iso: '2026-12-19', label: '19/12', weekday: 'Thứ 7 (Cuối tuần)', surcharge: 250000, seats: 'Còn 5 chỗ', hot: true, consultOnly: false },
        { iso: '2026-12-22', label: '22/12', weekday: 'Thứ 3 (Ngày thường)', surcharge: 0, seats: 'Còn 7 chỗ', hot: false, consultOnly: false },
        { iso: '2026-12-24', label: '24/12', weekday: 'Lễ Noel', surcharge: 450000, seats: 'Báo giá thực tế', hot: true, consultOnly: true, reason: 'Dịp Lễ Noel (24/12) quỹ phòng Địa Trung Hải & giá vé máy bay thay đổi theo từng giờ.' },
        { iso: '2026-12-27', label: '27/12', weekday: 'Chủ nhật', surcharge: 250000, seats: 'Còn 6 chỗ', hot: false, consultOnly: false },
        { iso: '2026-12-31', label: '31/12', weekday: 'Tết Dương Lịch', surcharge: 750000, seats: 'Báo giá thực tế', hot: true, consultOnly: true, reason: 'Cao điểm Tết Dương Lịch (31/12) — cần kiểm tra trực tiếp quỹ phòng & vé bay hãng bay thực tế.' }
      ],
      '2027-01': [
        { iso: '2027-01-01', label: '01/01', weekday: 'Tết Dương Lịch', surcharge: 750000, seats: 'Báo giá thực tế', hot: true, consultOnly: true, reason: 'Ngày Lễ 01/01 — giá vé máy bay & khách sạn cần nhân viên xác nhận thực tế trước khi giữ chỗ.' },
        { iso: '2027-01-05', label: '05/01', weekday: 'Thứ 3 (Ngày thường)', surcharge: 0, seats: 'Còn 9 chỗ', hot: false, consultOnly: false },
        { iso: '2027-01-09', label: '09/01', weekday: 'Thứ 7 (Cuối tuần)', surcharge: 250000, seats: 'Còn 6 chỗ', hot: true, consultOnly: false },
        { iso: '2027-01-14', label: '14/01', weekday: 'Thứ 5 (Ngày thường)', surcharge: 0, seats: 'Còn 8 chỗ', hot: false, consultOnly: false }
      ]
    };

    const FLIGHT_OPTIONS = {
      sgn: {
        label: 'TP.HCM (SGN ⇄ PQC)',
        outbound: [
          { id: 'vj-out', airline: 'Vietjet Air', code: 'VJ321', dep: '07:15', arr: '08:20', bag: '7kg xách tay + 20kg ký gửi', price: 1190000, checkFare: false },
          { id: 'qh-out', airline: 'Bamboo Airways', code: 'QH1521', dep: '08:00', arr: '09:05', bag: '7kg xách tay + 20kg ký gửi', price: 1390000, checkFare: false },
          { id: 'vn-out', airline: 'Vietnam Airlines', code: 'VN1825', dep: '08:30', arr: '09:35', bag: '10kg xách tay + 23kg ký gửi', price: 1590000, checkFare: true }
        ],
        inbound: [
          { id: 'vj-in', airline: 'Vietjet Air', code: 'VJ332', dep: '17:10', arr: '18:15', bag: '7kg xách tay + 20kg ký gửi', price: 1190000, checkFare: false },
          { id: 'qh-in', airline: 'Bamboo Airways', code: 'QH1524', dep: '16:50', arr: '17:55', bag: '7kg xách tay + 20kg ký gửi', price: 1390000, checkFare: false },
          { id: 'vn-in', airline: 'Vietnam Airlines', code: 'VN1828', dep: '16:45', arr: '17:50', bag: '10kg xách tay + 23kg ký gửi', price: 1590000, checkFare: true }
        ]
      },
      han: {
        label: 'Hà Nội (HAN ⇄ PQC)',
        outbound: [
          { id: 'vj-han-out', airline: 'Vietjet Air', code: 'VJ457', dep: '07:05', arr: '09:15', bag: '7kg xách tay + 20kg ký gửi', price: 1690000, checkFare: false },
          { id: 'qh-han-out', airline: 'Bamboo Airways', code: 'QH1621', dep: '07:45', arr: '09:55', bag: '7kg xách tay + 20kg ký gửi', price: 1890000, checkFare: false },
          { id: 'vn-han-out', airline: 'Vietnam Airlines', code: 'VN1235', dep: '08:00', arr: '10:10', bag: '10kg xách tay + 23kg ký gửi', price: 2150000, checkFare: true }
        ],
        inbound: [
          { id: 'vj-han-in', airline: 'Vietjet Air', code: 'VJ462', dep: '16:40', arr: '18:50', bag: '7kg xách tay + 20kg ký gửi', price: 1690000, checkFare: false },
          { id: 'qh-han-in', airline: 'Bamboo Airways', code: 'QH1624', dep: '16:25', arr: '18:35', bag: '7kg xách tay + 20kg ký gửi', price: 1890000, checkFare: false },
          { id: 'vn-han-in', airline: 'Vietnam Airlines', code: 'VN1238', dep: '16:15', arr: '18:25', bag: '10kg xách tay + 23kg ký gửi', price: 2150000, checkFare: true }
        ]
      },
      ferry: {
        label: 'Tàu cao tốc Rạch Giá ⇄ PQC',
        portNote: 'Cảng Rạch Giá ⇄ Cảng Bãi Vòng Phú Quốc (2h15p · Đã gồm trung chuyển cảng)',
        outbound: [
          { id: 'sd-out', airline: 'Tàu Superdong / Phú Quốc Express', code: 'RG-PQ 08:00', dep: '08:00', arr: '10:15', bag: '15kg hành lý miễn cước · Cập cảng Bãi Vòng', price: 340000, checkFare: false },
          { id: 'pqe-out', airline: 'Phú Quốc Express (Tàu 2 thân)', code: 'RG-PQ 10:30', dep: '10:30', arr: '12:45', bag: '15kg hành lý miễn cước · Cập cảng Bãi Vòng', price: 340000, checkFare: false }
        ],
        inbound: [
          { id: 'sd-in', airline: 'Tàu Superdong / Phú Quốc Express', code: 'PQ-RG 13:30', dep: '13:30', arr: '15:45', bag: '15kg hành lý miễn cước · Rời cảng Bãi Vòng', price: 340000, checkFare: false },
          { id: 'pqe-in', airline: 'Phú Quốc Express (Tàu 2 thân)', code: 'PQ-RG 16:00', dep: '16:00', arr: '18:15', bag: '15kg hành lý miễn cước · Rời cảng Bãi Vòng', price: 340000, checkFare: false }
        ]
      },
      hatien: {
        label: 'Phà Hà Tiên ⇄ Phú Quốc (Thạnh Thới)',
        portNote: 'Cảng Thạnh Thới (Hà Tiên) ⇄ Cảng Đá Chồng / Bãi Thơm Phú Quốc (khoảng 2h30p)',
        outbound: [
          { id: 'tt-out-1', airline: 'Phà Thạnh Thới (Chuyến sáng)', code: 'HT-PQ 07:30', dep: '07:30', arr: '10:00', bag: 'Ghế ngồi điều hòa · Cập cảng Đá Chồng PQ', price: 185000, checkFare: false },
          { id: 'tt-out-2', airline: 'Phà Thạnh Thới (Chuyến trưa)', code: 'HT-PQ 10:15', dep: '10:15', arr: '12:45', bag: 'Ghế ngồi điều hòa · Cập cảng Đá Chồng PQ', price: 185000, checkFare: false },
          { id: 'tt-out-3', airline: 'Phà Thạnh Thới (Chuyến chiều)', code: 'HT-PQ 13:30', dep: '13:30', arr: '16:00', bag: 'Ghế ngồi điều hòa · Cập cảng Đá Chồng PQ', price: 185000, checkFare: false }
        ],
        inbound: [
          { id: 'tt-in-1', airline: 'Phà Thạnh Thới (Chuyến sáng)', code: 'PQ-HT 09:45', dep: '09:45', arr: '12:15', bag: 'Ghế ngồi điều hòa · Rời cảng Đá Chồng PQ', price: 185000, checkFare: false },
          { id: 'tt-in-2', airline: 'Phà Thạnh Thới (Chuyến chiều)', code: 'PQ-HT 13:00', dep: '13:00', arr: '15:30', bag: 'Ghế ngồi điều hòa · Rời cảng Đá Chồng PQ', price: 185000, checkFare: false },
          { id: 'tt-in-3', airline: 'Phà Thạnh Thới (Chuyến muộn)', code: 'PQ-HT 16:00', dep: '16:00', arr: '18:30', bag: 'Ghế ngồi điều hòa · Rời cảng Đá Chồng PQ', price: 185000, checkFare: false }
        ]
      }
    };

    const FERRY_VEHICLES = {
      none: { label: 'Chỉ hành khách (Không mang xe)', price: 0, requireCheck: false },
      motorbike: { label: 'Gửi kèm Xe máy khứ hồi (+160.000đ)', price: 160000, requireCheck: false },
      car: { label: 'Gửi kèm Ô tô 4–7 chỗ khứ hồi (+1.400.000đ)', price: 1400000, requireCheck: true }
    };

    // STATE VARIABLES
    let currentPageId = 'tour-catalog';
    let currentModalType = 'tour';
    let currentModalMode = 'hold';
    let tourCatFilter = 'all';
    let comboDurFilter = 'all';
    const COMBO_MOODS = {
      islands: ['cb6'],
      'cable-car': ['cb9'],
      family: ['cb3', 'cb8'],
      sunset: ['cb2', 'cb7']
    };

    let comboMood = '';
    let comboAreaFilter = 'all';

    let activeTour = TOURS[0];
    let tourMonth = '2026-12';
    let tourDateObj = TOUR_CALENDAR['2026-12'][1];
    let tourRouteKey = 'land';
    let selectedOutIdx = 0;
    let selectedInIdx = 0;
    let tourFerryVehicle = 'none';
    let tourPax = { adult: 2, child: 0, infant: 0 };
    let allTourDaysOpen = true;
    let tourNightsConfig = [
      { area: 'Bắc Đảo', hotelId: 'aurora' },
      { area: 'Nam Đảo', hotelId: 'venice' }
    ];

    let activeCombo = COMBOS[1];
    let comboTierKey = 'std';
    let comboRouteKey = 'none';
    let comboOutIdx = 0;
    let comboInIdx = 0;
    let comboFerryVehicle = 'none';
    let comboPax = { adult: 2, child: 0, infant: 0 };
    let comboNightsConfig = [
      { area: 'Bắc Đảo', hotelId: 'aurora' },
      { area: 'Nam Đảo', hotelId: 'amalfi' }
    ];

    function fmtVND(n) {
      return Math.round(n).toLocaleString('vi-VN') + 'đ';
    }

    function showToast(msg) {
      const box = document.getElementById('toastBox');
      box.textContent = msg;
      box.classList.remove('hidden');
      clearTimeout(window._toastTimer);
      window._toastTimer = setTimeout(() => box.classList.add('hidden'), 3200);
    }

    function openLightbox(src) {
      document.getElementById('lightboxImg').src = src;
      const modal = document.getElementById('lightboxModal');
      modal.classList.remove('hidden');
      modal.classList.add('flex');
    }

    // NAVIGATION SWITCHER
    function switchPage(pageId, syncUrl = true, detailKey = '') {
      if (syncUrl) {
        const itemKey = detailKey || (pageId === 'tour-detail' ? activeTour.id : pageId === 'combo-detail' ? activeCombo.id : '');
        const hash = '#' + pageId + (itemKey ? '/' + itemKey : '');
        if (window.location.hash !== hash) history.pushState(null, '', hash);
      }

      currentPageId = pageId;
      document.querySelectorAll('.page-view').forEach(el => el.classList.add('hidden'));
      document.getElementById('page-' + pageId).classList.remove('hidden');

      document.querySelectorAll('.nav-pill').forEach(btn => {
        btn.className = 'nav-pill px-3.5 py-2 rounded-xl text-xs sm:text-[13px] font-bold whitespace-nowrap transition text-slate-600 hover:text-slate-900';
      });

      const activeTab = document.getElementById('tab-' + pageId);
      if (activeTab) {
        activeTab.className = 'nav-pill px-3.5 py-2 rounded-xl text-xs sm:text-[13px] font-bold whitespace-nowrap transition bg-brand text-white shadow-sm';
      }

      const mobBar = document.getElementById('mobileStickyBar');
      if (pageId === 'tour-detail' || pageId === 'combo-detail') {
        mobBar.classList.remove('hidden');
      } else {
        mobBar.classList.add('hidden');
      }

      if (pageId === 'tour-detail') renderTourDetail();
      if (pageId === 'combo-detail') renderComboDetail();
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function triggerMobileAction(mode) {
      const target = currentPageId === 'combo-detail' ? 'combo' : 'tour';
      openBookingModal(target, mode);
    }

    // ================= PAGE 1: TOUR CATALOG =================
    function setTourFilter(value) {
      tourCatFilter = value;
      document.querySelectorAll('.tour-pill').forEach(pill => {
        const active = pill.dataset.tourFilter === value;
        pill.className = 'tour-pill px-3.5 py-1.5 rounded-full text-xs font-bold whitespace-nowrap ' +
          (active ? 'bg-brand text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200');
        pill.setAttribute('aria-pressed', String(active));
      });
      document.getElementById('tourBannerDuration').value =
        value === '3N2Đ' || value === '4N3Đ' ? value : 'all';
      renderTourCatalog();
    }

    function submitTourBannerSearch(event) {
      event.preventDefault();
      document.getElementById('tourSearchInput').value = document.getElementById('tourBannerSearch').value;
      setTourFilter(document.getElementById('tourBannerDuration').value);
      document.getElementById('tour-catalog-filters').scrollIntoView();
    }

    function renderTourCatalog() {
      const origin = document.getElementById('tourOriginSelect').value;
      const search = document.getElementById('tourSearchInput').value;
      document.getElementById('tourBannerSearch').value = search;
      const kw = search.trim().toLowerCase();
      const sort = document.getElementById('tourSortSelect').value;

      let list = TOURS.filter(t => {
        if (tourCatFilter === '3N2Đ' || tourCatFilter === '4N3Đ') {
          if (t.duration !== tourCatFilter) return false;
        } else if (tourCatFilter !== 'all') {
          if (t.transport !== tourCatFilter) return false;
        }
        if (origin !== 'all' && t.origin !== origin) return false;
        if (kw && !t.title.toLowerCase().includes(kw) && !t.code.toLowerCase().includes(kw)) return false;
        return true;
      });

      if (sort === 'asc') list.sort((a, b) => a.price - b.price);
      if (sort === 'desc') list.sort((a, b) => b.price - a.price);

      document.getElementById('tourCatalogCount').textContent = list.length;
      document.getElementById('tourCatalogGrid').innerHTML = list.map(t => `
        <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-200 flex flex-col h-full">
          <div class="relative aspect-[16/10] bg-brand overflow-hidden cursor-pointer group" onclick="openTourDetail('${t.id}')">
            <img src="${t.img}" alt="${t.title}" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" onerror="this.src='https://placehold.co/800x500/1B4D3E/FFFFFF?text=Rooty+Trip'" />
            <span class="absolute top-3 left-3 ${t.badgeColor} text-white text-[11px] font-extrabold px-2.5 py-1 rounded-lg shadow">${t.badge}</span>
            <span class="absolute top-3 right-3 bg-white/95 text-brand text-[11px] font-extrabold px-2 py-0.5 rounded-md">${t.code.split('-').pop()}</span>
            <span class="absolute bottom-3 left-3 bg-slate-900/80 backdrop-blur-sm text-white text-[11px] font-bold px-2.5 py-1 rounded-lg">⏱️ ${t.duration} · ${t.transport}</span>
          </div>
          <div class="p-5 flex flex-col flex-1">
            <h3 onclick="openTourDetail('${t.id}')" class="font-extrabold text-base text-slate-900 leading-snug line-clamp-2 min-h-[44px] mb-2 cursor-pointer hover:text-brand transition">
              ${t.title}
            </h3>
            <div class="text-xs text-slate-500 space-y-1 mb-3">
              <div>📍 Khởi hành: <strong class="text-slate-700">${t.origin}</strong> (Hằng ngày)</div>
              <div>🏨 Lưu trú: <strong class="text-slate-700">${t.hotel}</strong></div>
            </div>
            <div class="flex flex-wrap gap-1.5 mb-4">
              ${t.tags.map(tag => `<span class="px-2 py-0.5 rounded-md bg-brand-light text-brand text-[11px] font-bold">✓ ${tag}</span>`).join('')}
            </div>
            <div class="mt-auto pt-3.5 border-t border-slate-100 flex items-end justify-between gap-2">
              <div>
                <div class="text-[11px] text-slate-400 font-medium">Giá Land Tour từ</div>
                <strong class="text-lg sm:text-xl font-extrabold text-rose-600">${fmtVND(t.price)}</strong>
              </div>
              <button type="button" onclick="openTourDetail('${t.id}')" class="px-3.5 py-2 rounded-xl bg-brand text-white text-xs font-extrabold hover:bg-brand-dark transition whitespace-nowrap">
                Xem lịch trình →
              </button>
            </div>
          </div>
        </article>
      `).join('');
    }

    function openTourDetail(id, syncUrl = true) {
      activeTour = TOURS.find(t => t.id === id) || TOURS[0];
      if (activeTour.transport === 'Vé Tàu') tourRouteKey = 'hatien';
      else if (activeTour.transport === 'Vé Máy Bay') tourRouteKey = activeTour.origin === 'Hà Nội' ? 'han' : 'sgn';
      else tourRouteKey = 'land';
      selectedOutIdx = 0;
      selectedInIdx = 0;
      tourFerryVehicle = 'none';
      if (activeTour.duration === '4N3Đ') {
        tourNightsConfig = [
          { area: 'Bắc Đảo', hotelId: 'aurora' },
          { area: 'Nam Đảo', hotelId: 'venice' },
          { area: 'Nam Đảo', hotelId: 'amalfi' }
        ];
      } else {
        tourNightsConfig = [
          { area: 'Bắc Đảo', hotelId: 'aurora' },
          { area: 'Nam Đảo', hotelId: 'venice' }
        ];
      }
      switchPage('tour-detail', syncUrl);
    }

    // ================= PAGE 2: COMBO CATALOG =================
    function setComboFilter(val, btn) {
      comboDurFilter = val;
      comboAreaFilter = 'all';
      document.querySelectorAll('.combo-pill').forEach(p => {
        p.className = 'combo-pill px-3.5 py-1.5 rounded-full text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 whitespace-nowrap';
      });
      btn.className = 'combo-pill px-3.5 py-1.5 rounded-full text-xs font-bold bg-brand text-white whitespace-nowrap';
      renderComboCatalog();
    }

    function setComboArea(area) {
      comboAreaFilter = comboAreaFilter === area ? 'all' : area;
      renderComboCatalog();
    }

    function setComboMood(mood) {
      comboMood = comboMood === mood ? '' : mood;
      document.querySelectorAll('[data-combo-mood]').forEach(button => {
        button.setAttribute('aria-pressed', String(button.dataset.comboMood === comboMood));
      });
      document.getElementById('comboSearchInput').value = document.getElementById('comboBannerSearch').value;
      renderComboCatalog();
    }

    function submitComboBannerSearch(event) {
      event.preventDefault();
      document.getElementById('comboSearchInput').value = document.getElementById('comboBannerSearch').value;
      renderComboCatalog();
      document.getElementById('combo-catalog-filters').scrollIntoView();
    }

    function renderComboCatalog() {
      const search = document.getElementById('comboSearchInput').value;
      document.getElementById('comboBannerSearch').value = search;
      const kw = search.trim().toLowerCase();
      const moodCombos = COMBO_MOODS[comboMood];
      const list = COMBOS.filter(c => {
        if (moodCombos && !moodCombos.includes(c.id)) return false;
        if (comboDurFilter !== 'all' && c.duration !== comboDurFilter) return false;
        if (comboAreaFilter !== 'all' && c.area !== comboAreaFilter) return false;
        if (kw && !c.title.toLowerCase().includes(kw) && !c.tags.join(' ').toLowerCase().includes(kw)) return false;
        return true;
      });

      document.getElementById('comboCatalogCount').textContent = list.length;
      const grid = document.getElementById('comboCatalogGrid');
      if (!list.length) {
        grid.innerHTML = '<p class="col-span-full rounded-2xl border border-slate-200 bg-white p-5 text-sm text-slate-700">Chưa tìm thấy combo phù hợp. Hãy thử đổi từ khóa hoặc bộ lọc.</p>';
        return;
      }
      grid.innerHTML = list.map(c => `
        <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-200 flex flex-col h-full"${((window.RT_CB_SP || {})[c.slug] || {}).them ? ' data-rt-them="1"' : ''}>
          <div class="relative aspect-[16/10] bg-slate-900 overflow-hidden cursor-pointer group" data-href="${c.url}" onclick="location.href=this.dataset.href">
            <img src="${c.img}" alt="${c.title}" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" onerror="this.src='https://placehold.co/800x500/1B4D3E/FFFFFF?text=Combo+Phu+Quoc'" />
            <span class="absolute top-3 left-3 bg-brand-accent text-white text-[11px] font-extrabold px-2.5 py-1 rounded-lg shadow">${c.badge}</span>
            <span class="absolute top-3 right-3 bg-white/95 text-slate-800 text-[11px] font-extrabold px-2 py-0.5 rounded-md">${c.area}</span>
            <span class="absolute bottom-3 left-3 bg-slate-900/80 backdrop-blur-sm text-white text-[11px] font-bold px-2.5 py-1 rounded-lg">🏨 ${c.duration}</span>
          </div>
          <div class="p-5 flex flex-col flex-1">
            <h3 class="font-extrabold text-base text-slate-900 leading-snug line-clamp-2 min-h-[44px] mb-2.5 cursor-pointer hover:text-brand transition">
              <a href="${c.url}">${c.title}</a>
            </h3>
            <div class="flex flex-wrap gap-1.5 mb-4">
              ${c.tags.map(tag => `<span class="px-2 py-0.5 rounded-md bg-amber-50 text-amber-900 border border-amber-200/70 text-[11px] font-bold">✓ ${tag}</span>`).join('')}
            </div>
            <div class="mt-auto pt-3.5 border-t border-slate-100 flex items-end justify-between gap-2">
              <div>
                <div class="text-[11px] text-slate-400 font-medium">Giá Combo từ</div>
                <strong class="text-lg sm:text-xl font-extrabold text-rose-600${c.ngung ? ' rt-ngung-gia' : ''}">${c.ngung ? 'Ngưng bán' : fmtVND(c.price)}</strong>
              </div>
              <button type="button" data-href="${c.url}" onclick="location.href=this.dataset.href" class="px-3.5 py-2 rounded-xl bg-brand text-white text-xs font-extrabold hover:bg-brand-dark transition whitespace-nowrap">
                Chọn KS &amp; Đặt →
              </button>
            </div>
          </div>
        </article>
      `).join('');
    }

    function openComboDetail(comboId, syncUrl = true) {
      activeCombo = COMBOS.find(c => c.id === comboId) || COMBOS[1];
      const defHotel = PARTNER_HOTELS.find(h => h.id === activeCombo.defaultHotelId) || PARTNER_HOTELS[0];
      const nights = activeCombo.nights || 2;
      document.getElementById('cd-nights-select').value = String(nights);
      if (nights === 2) {
        comboNightsConfig = [
          { area: 'Bắc Đảo', hotelId: 'aurora' },
          { area: defHotel.area, hotelId: defHotel.id }
        ];
      } else {
        comboNightsConfig = Array.from({ length: nights }, () => ({ area: defHotel.area, hotelId: defHotel.id }));
      }
      switchPage('combo-detail', syncUrl);
    }

    function openComboWithHotel(hotelId, syncUrl = true) {
      const h = PARTNER_HOTELS.find(x => x.id === hotelId) || PARTNER_HOTELS[0];
      activeCombo = COMBOS.find(c => c.area === h.area) || COMBOS[1];
      document.getElementById('cd-nights-select').value = '2';
      comboNightsConfig = [
        { area: h.area, hotelId: h.id },
        { area: h.area, hotelId: h.id }
      ];
      switchPage('combo-detail', syncUrl, 'hotel/' + h.id);
    }

    // ================= HELPER RENDER NIGHT-BY-NIGHT HOTEL CARDS =================
    function renderNightHotelCards(containerId, configArr, mode) {
      const container = document.getElementById(containerId);
      container.innerHTML = configArr.map((item, idx) => {
        const hotelsInArea = PARTNER_HOTELS.filter(h => h.area === item.area);
        const curHotel = PARTNER_HOTELS.find(h => h.id === item.hotelId) || hotelsInArea[0];
        const isNam = item.area === 'Nam Đảo';
        return `
          <div class="rounded-xl border ${isNam ? 'border-amber-200 bg-amber-50/40' : 'border-emerald-200 bg-emerald-50/40'} p-3.5">
            <div class="flex items-center justify-between gap-2 mb-2">
              <span class="px-2.5 py-0.5 rounded-lg ${isNam ? 'bg-amber-500 text-white' : 'bg-brand text-white'} text-[11px] font-extrabold">
                🌙 Đêm ${idx + 1}
              </span>
              <div class="flex bg-white p-0.5 rounded-lg border border-slate-200 text-[11px]">
                <button type="button" onclick="changeNightArea('${mode}', ${idx}, 'Nam Đảo')"
                  class="px-2 py-0.5 rounded-md font-extrabold transition ${isNam ? 'bg-amber-500 text-white' : 'text-slate-600 hover:text-slate-900'}">
                  Nam Đảo (${PARTNER_HOTELS.filter(x => x.area === 'Nam Đảo').length})
                </button>
                <button type="button" onclick="changeNightArea('${mode}', ${idx}, 'Bắc Đảo')"
                  class="px-2 py-0.5 rounded-md font-extrabold transition ${!isNam ? 'bg-brand text-white' : 'text-slate-600 hover:text-slate-900'}">
                  Bắc Đảo (${PARTNER_HOTELS.filter(x => x.area === 'Bắc Đảo').length})
                </button>
              </div>
            </div>

            <select onchange="changeNightHotel('${mode}', ${idx}, this.value)"
              class="w-full px-2.5 py-2 rounded-xl border border-slate-300 bg-white text-xs font-extrabold text-slate-900 focus:outline-none focus:border-brand">
              ${hotelsInArea.map(h => {
                const priceTag = 'Rooty báo giá';
                return `<option value="${h.id}" ${h.id === curHotel.id ? 'selected' : ''}>${h.name} (${priceTag})</option>`;
              }).join('')}
            </select>

            <div class="text-[11px] text-slate-600 mt-1.5 flex items-center justify-between gap-2">
              <span class="truncate">📍 ${curHotel.location}</span>
              <span class="font-bold text-amber-800 shrink-0">${curHotel.stars}</span>
            </div>
          </div>
        `;
      }).join('');
    }

    function changeNightArea(mode, idx, newArea) {
      const firstHotel = PARTNER_HOTELS.find(h => h.area === newArea) || PARTNER_HOTELS[0];
      if (mode === 'tour') {
        tourNightsConfig[idx] = { area: newArea, hotelId: firstHotel.id };
        renderTourNightHotels();
        updateTourStickyBox();
      } else {
        comboNightsConfig[idx] = { area: newArea, hotelId: firstHotel.id };
        renderComboNightHotels();
        updateComboCalculation();
      }
    }

    function changeNightHotel(mode, idx, hotelId) {
      if (mode === 'tour') {
        tourNightsConfig[idx].hotelId = hotelId;
        renderTourNightHotels();
        updateTourStickyBox();
      } else {
        comboNightsConfig[idx].hotelId = hotelId;
        renderComboNightHotels();
        updateComboCalculation();
      }
    }

    // ================= PAGE 3: TOUR DETAIL LOGIC =================
    function getSelectedFlightTotal() {
      if (tourRouteKey === 'land') return 0;
      const r = FLIGHT_OPTIONS[tourRouteKey];
      const outF = r.outbound[selectedOutIdx] || r.outbound[0];
      const inF = r.inbound[selectedInIdx] || r.inbound[0];
      return outF.price + inF.price;
    }

    function setTourNights(n) {
      document.getElementById('td-nights-2').className = n === 2
        ? 'px-3 py-1.5 rounded-lg text-xs font-extrabold bg-brand text-white transition'
        : 'px-3 py-1.5 rounded-lg text-xs font-extrabold text-slate-600 hover:text-slate-900 transition';
      document.getElementById('td-nights-3').className = n === 3
        ? 'px-3 py-1.5 rounded-lg text-xs font-extrabold bg-brand text-white transition'
        : 'px-3 py-1.5 rounded-lg text-xs font-extrabold text-slate-600 hover:text-slate-900 transition';

      document.getElementById('td-spec-dur').textContent = n === 3 ? '4 Ngày 3 Đêm' : '3 Ngày 2 Đêm';
      if (n === 2) {
        tourNightsConfig = [
          { area: 'Bắc Đảo', hotelId: 'aurora' },
          { area: 'Nam Đảo', hotelId: 'venice' }
        ];
      } else {
        tourNightsConfig = [
          { area: 'Bắc Đảo', hotelId: 'aurora' },
          { area: 'Nam Đảo', hotelId: 'venice' },
          { area: 'Nam Đảo', hotelId: 'amalfi' }
        ];
      }
      renderTourNightHotels();
      updateTourStickyBox();
    }

    function applyTourHotelPreset(preset) {
      if (preset === '1b1n') {
        setTourNights(2);
        tourNightsConfig = [
          { area: 'Bắc Đảo', hotelId: 'aurora' },
          { area: 'Nam Đảo', hotelId: 'venice' }
        ];
      } else if (preset === '2n0b') {
        setTourNights(2);
        tourNightsConfig = [
          { area: 'Nam Đảo', hotelId: 'venice' },
          { area: 'Nam Đảo', hotelId: 'amalfi' }
        ];
      } else if (preset === '1b2n') {
        setTourNights(3);
        tourNightsConfig = [
          { area: 'Bắc Đảo', hotelId: 'aurora' },
          { area: 'Nam Đảo', hotelId: 'venice' },
          { area: 'Nam Đảo', hotelId: 'amalfi' }
        ];
      } else if (preset === '2b1n') {
        setTourNights(3);
        tourNightsConfig = [
          { area: 'Bắc Đảo', hotelId: 'aurora' },
          { area: 'Bắc Đảo', hotelId: 'laracine' },
          { area: 'Nam Đảo', hotelId: 'amalfi' }
        ];
      } else if (preset === '3n0b') {
        setTourNights(3);
        tourNightsConfig = [
          { area: 'Nam Đảo', hotelId: 'venice' },
          { area: 'Nam Đảo', hotelId: 'amalfi' },
          { area: 'Nam Đảo', hotelId: 'routine' }
        ];
      }
      renderTourNightHotels();
      updateTourStickyBox();
    }

    function renderTourNightHotels() {
      const n = tourNightsConfig.length;
      document.getElementById('td-nights-2').className = n === 2
        ? 'px-3 py-1.5 rounded-lg text-xs font-extrabold bg-brand text-white transition'
        : 'px-3 py-1.5 rounded-lg text-xs font-extrabold text-slate-600 hover:text-slate-900 transition';
      document.getElementById('td-nights-3').className = n === 3
        ? 'px-3 py-1.5 rounded-lg text-xs font-extrabold bg-brand text-white transition'
        : 'px-3 py-1.5 rounded-lg text-xs font-extrabold text-slate-600 hover:text-slate-900 transition';

      document.getElementById('td-hotel-presets').innerHTML = `
        <span class="text-[11px] font-extrabold text-slate-500">Chọn nhanh phân bổ:</span>
        <button type="button" onclick="applyTourHotelPreset('1b1n')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-brand-light hover:text-brand text-[11px] font-bold text-slate-700 transition">1 Bắc + 1 Nam (3N2Đ)</button>
        <button type="button" onclick="applyTourHotelPreset('2n0b')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-amber-50 hover:text-amber-900 text-[11px] font-bold text-slate-700 transition">2 Đêm Nam – Không Bắc (3N2Đ)</button>
        <button type="button" onclick="applyTourHotelPreset('1b2n')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-brand-light hover:text-brand text-[11px] font-bold text-slate-700 transition">1 Bắc + 2 Nam (4N3Đ)</button>
        <button type="button" onclick="applyTourHotelPreset('2b1n')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-brand-light hover:text-brand text-[11px] font-bold text-slate-700 transition">2 Bắc + 1 Nam (4N3Đ)</button>
        <button type="button" onclick="applyTourHotelPreset('3n0b')" class="px-2.5 py-1 rounded-lg bg-amber-50 border border-amber-200 hover:bg-amber-100 text-[11px] font-extrabold text-amber-900 transition">3 Đêm Nam Đảo – Không Bắc (4N3Đ)</button>
      `;

      renderNightHotelCards('td-nights-hotel-list', tourNightsConfig, 'tour');
    }

    function renderTourDetail() {
      document.getElementById('td-breadcrumb').textContent = activeTour.title;
      document.getElementById('td-code').textContent = 'Mã tour: ' + activeTour.code;
      document.getElementById('td-badge').textContent = activeTour.badge;
      document.getElementById('td-title').textContent = activeTour.title;
      document.getElementById('td-spec-dur').textContent = tourNightsConfig.length === 3 ? '4 Ngày 3 Đêm' : '3 Ngày 2 Đêm';
      document.getElementById('td-main-img').src = activeTour.img;

      document.getElementById('td-sub-gallery').innerHTML = activeTour.subImgs.map(u => `
        <div class="overflow-hidden cursor-pointer group" onclick="document.getElementById('td-main-img').src='${u}'">
          <img src="${u}" alt="Ảnh tour" class="w-full h-full object-cover group-hover:scale-105 transition duration-300" onerror="this.src='https://placehold.co/500x350/1B4D3E/FFFFFF?text=Rooty+Trip'" />
        </div>
      `).join('');

      document.getElementById('td-highlights-grid').innerHTML = activeTour.highlights6.map(h => `
        <div class="bg-slate-50 border border-slate-100 rounded-xl p-3.5 flex items-start gap-3">
          <div class="w-9 h-9 rounded-xl bg-brand-light text-brand flex items-center justify-center text-lg shrink-0">${h.icon}</div>
          <div>
            <div class="text-[11px] font-bold text-slate-400">${h.label}</div>
            <div class="text-xs font-extrabold text-slate-900 mt-0.5 leading-snug">${h.val}</div>
          </div>
        </div>
      `).join('');

      allTourDaysOpen = true;
      document.getElementById('td-toggle-days-btn').textContent = 'Thu gọn tất cả';
      document.getElementById('td-itinerary-list').innerHTML = activeTour.itinerary.map(d => `
        <div class="td-day-box border border-slate-200 rounded-xl overflow-hidden">
          <button type="button" onclick="this.nextElementSibling.classList.toggle('hidden')" class="w-full px-4 py-3.5 bg-slate-50 flex flex-wrap items-center justify-between gap-2 text-left">
            <div class="flex items-center gap-2.5 flex-wrap">
              <span class="px-2.5 py-1 rounded-lg bg-brand text-white text-xs font-extrabold">${d.day}</span>
              <span class="font-extrabold text-xs sm:text-sm text-slate-900">${d.title}</span>
            </div>
            <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[11px] font-bold">🍽️ ${d.meals}</span>
          </button>
          <div class="td-day-body p-4 bg-white border-t border-slate-100">
            <div class="border-l-2 border-slate-200 ml-2 pl-4 space-y-3">
              ${d.slots.map(s => `
                <div class="relative">
                  <span class="w-2.5 h-2.5 rounded-full bg-brand-accent ring-4 ring-white absolute -left-[21px] top-1"></span>
                  <div class="text-xs font-extrabold text-brand">${s.time}</div>
                  <div class="text-xs sm:text-sm text-slate-600 mt-0.5 leading-relaxed">${s.desc}</div>
                </div>
              `).join('')}
            </div>
          </div>
        </div>
      `).join('');

      renderTourCalendar();
      renderTourFlights();
      renderTourNightHotels();
      updateTourStickyBox();
    }

    function toggleAllTourDays() {
      allTourDaysOpen = !allTourDaysOpen;
      document.querySelectorAll('.td-day-body').forEach(el => {
        el.classList.toggle('hidden', !allTourDaysOpen);
      });
      document.getElementById('td-toggle-days-btn').textContent = allTourDaysOpen ? 'Thu gọn tất cả' : 'Mở tất cả';
    }

    function switchTourMonth(m) {
      tourMonth = m;
      document.getElementById('td-m-12').className = m === '2026-12' ? 'px-3 py-1.5 rounded-lg text-xs font-extrabold bg-brand text-white transition' : 'px-3 py-1.5 rounded-lg text-xs font-extrabold text-slate-600 hover:text-slate-900 transition';
      document.getElementById('td-m-01').className = m === '2027-01' ? 'px-3 py-1.5 rounded-lg text-xs font-extrabold bg-brand text-white transition' : 'px-3 py-1.5 rounded-lg text-xs font-extrabold text-slate-600 hover:text-slate-900 transition';
      tourDateObj = TOUR_CALENDAR[m][0];
      renderTourCalendar();
      renderTourFlights();
      updateTourStickyBox();
    }

    function selectTourDate(iso) {
      tourDateObj = TOUR_CALENDAR[tourMonth].find(d => d.iso === iso) || TOUR_CALENDAR[tourMonth][0];
      renderTourCalendar();
      renderTourFlights();
      updateTourStickyBox();
    }

    function renderTourCalendar() {
      document.getElementById('td-calendar-grid').innerHTML = TOUR_CALENDAR[tourMonth].map(d => {
        const isSel = d.iso === tourDateObj.iso;
        const landUnit = activeTour.price + d.surcharge;
        const badgeCls = d.consultOnly
          ? 'bg-amber-100 text-amber-800 border border-amber-300'
          : (d.hot ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700');
        return `
          <button type="button" onclick="selectTourDate('${d.iso}')"
            class="p-3 rounded-xl border-2 text-left transition ${isSel ? (d.consultOnly ? 'border-amber-500 bg-amber-50/70 shadow-sm' : 'border-brand bg-brand-light shadow-sm') : 'border-slate-200 bg-white hover:border-brand/50'}">
            <div class="flex items-center justify-between gap-1 text-[11px] font-bold text-slate-500 mb-1">
              <span class="truncate">${d.weekday}</span>
              <span class="px-1.5 py-0.5 rounded text-[10px] font-extrabold shrink-0 ${badgeCls}">${d.seats}</span>
            </div>
            <div class="text-sm font-extrabold text-slate-900">${d.label}/${tourMonth.slice(0, 4)}</div>
            <div class="text-xs font-extrabold ${d.consultOnly ? 'text-amber-800' : 'text-rose-600'} mt-0.5">
              ${d.consultOnly ? 'Từ ' + fmtVND(landUnit) : fmtVND(landUnit)}
            </div>
          </button>
        `;
      }).join('');
    }

    function setTourRoute(rKey) {
      tourRouteKey = rKey;
      selectedOutIdx = 0;
      selectedInIdx = 0;
      if (rKey !== 'hatien') tourFerryVehicle = 'none';
      renderTourFlights();
      updateTourStickyBox();
    }

    function setTourFerryVehicle(vKey) {
      tourFerryVehicle = vKey;
      renderTourFlights();
      updateTourStickyBox();
    }

    function selectTourFlight(dir, idx) {
      if (dir === 'out') selectedOutIdx = idx;
      if (dir === 'in') selectedInIdx = idx;
      renderTourFlights();
      updateTourStickyBox();
    }

    function renderTourFlights() {
      ['land', 'sgn', 'han', 'ferry', 'hatien'].forEach(k => {
        const btn = document.getElementById('td-route-' + k);
        if (!btn) return;
        btn.className = k === tourRouteKey
          ? 'px-3.5 py-2 rounded-xl text-xs font-extrabold bg-brand text-white border border-brand transition'
          : 'px-3.5 py-2 rounded-xl text-xs font-extrabold bg-slate-100 text-slate-700 border border-slate-200 hover:bg-slate-200 transition';
      });

      const box = document.getElementById('td-flight-selector-box');
      if (tourRouteKey === 'land') {
        box.innerHTML = `
          <div class="bg-brand-light/70 border border-emerald-200 rounded-xl p-4 flex items-center justify-between gap-3 text-xs sm:text-sm">
            <div class="flex items-start gap-3">
              <span class="text-2xl">🚐</span>
              <div>
                <strong class="text-slate-900 block">Gói Land Tour (Tự túc vé bay / vé tàu / vé phà)</strong>
                <p class="text-slate-600 mt-0.5">Xe du lịch &amp; HDV Rooty Trip đón tiễn tận sảnh sân bay PQC / cảng Bãi Vòng / cảng Đá Chồng theo giờ đến thực tế.</p>
              </div>
            </div>
            <strong class="text-brand font-extrabold whitespace-nowrap">+0đ</strong>
          </div>
        `;
        return;
      }

      const r = FLIGHT_OPTIONS[tourRouteKey];
      const outF = r.outbound[selectedOutIdx] || r.outbound[0];
      const inF = r.inbound[selectedInIdx] || r.inbound[0];
      const roundTripTotal = outF.price + inF.price;
      const isSea = tourRouteKey === 'ferry' || tourRouteKey === 'hatien';
      const legUnitLabel = isSea ? 'Giá vé / khách' : 'Giá / khách';

      const portNoticeHtml = r.portNote ? `
        <div class="mb-3 px-3.5 py-2.5 rounded-xl bg-teal-50 border border-teal-200 text-xs text-teal-950 flex flex-wrap items-center justify-between gap-2">
          <span>⚓ <strong>Tuyến bến cảng:</strong> ${r.portNote}</span>
          <span class="text-[11px] font-bold text-teal-700">Trẻ &lt; 6 tuổi miễn phí vé phà/tàu</span>
        </div>
      ` : '';

      const hatienVehicleHtml = tourRouteKey === 'hatien' ? `
        <div class="mt-3 p-3.5 rounded-xl bg-amber-50/70 border border-amber-200">
          <div class="text-xs font-extrabold text-amber-950 mb-2">🛵 Tùy chọn gửi kèm phương tiện qua Phà Hà Tiên ⇄ Phú Quốc (Tính theo xe khứ hồi):</div>
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
            ${Object.keys(FERRY_VEHICLES).map(vk => {
              const v = FERRY_VEHICLES[vk];
              const active = tourFerryVehicle === vk;
              return `
                <button type="button" onclick="setTourFerryVehicle('${vk}')"
                  class="p-2.5 rounded-xl border-2 text-left text-xs transition ${active ? 'border-brand bg-white shadow-sm' : 'border-slate-200 bg-white/80 hover:border-amber-400'}">
                  <div class="font-extrabold text-slate-900">${v.label.split(' (')[0]}</div>
                  <div class="font-bold mt-0.5 ${v.price > 0 ? 'text-rose-600' : 'text-brand'}">${v.price === 0 ? '+0đ' : '+' + fmtVND(v.price) + ' / xe'}</div>
                </button>
              `;
            }).join('')}
          </div>
        </div>
      ` : '';

      box.innerHTML = `
        ${portNoticeHtml}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div class="bg-sky-50/60 border border-sky-200 rounded-xl p-3.5 space-y-2.5">
            <div class="text-xs font-extrabold text-sky-900 flex justify-between">
              <span>${isSea ? '🚢 CHỌN CHUYẾN CHIỀU ĐI' : '🛫 CHỌN CHUYẾN CHIỀU ĐI'} (${tourDateObj.label})</span>
              <span>${legUnitLabel}</span>
            </div>
            ${r.outbound.map((f, idx) => `
              <button type="button" onclick="selectTourFlight('out', ${idx})"
                class="w-full p-3 rounded-xl border-2 text-left transition ${idx === selectedOutIdx ? 'border-brand bg-white shadow-sm' : 'border-slate-200 bg-white/80 hover:border-sky-400'}">
                <div class="flex items-center justify-between text-xs font-extrabold text-slate-900">
                  <span>${f.airline} (${f.code})</span>
                  <span class="text-rose-600 text-sm">${fmtVND(f.price)}</span>
                </div>
                <div class="flex items-center justify-between text-xs text-slate-600 mt-1">
                  <span>Giờ chạy: <strong>${f.arr && f.arr !== '—' ? f.dep + ' → ' + f.arr : f.dep}</strong></span>
                  <span class="text-[11px] font-bold ${f.checkFare ? 'text-amber-700' : 'text-brand'}">${f.checkFare ? 'Cần check giá thực tế' : (idx === selectedOutIdx ? '✓ Đang chọn' : 'Bấm chọn')}</span>
                </div>
                <div class="text-[11px] text-slate-500 mt-0.5">🧳 ${f.bag}</div>
              </button>
            `).join('')}
          </div>

          <div class="bg-sky-50/60 border border-sky-200 rounded-xl p-3.5 space-y-2.5">
            <div class="text-xs font-extrabold text-sky-900 flex justify-between">
              <span>${isSea ? '🚢 CHỌN CHUYẾN CHIỀU VỀ' : '🛬 CHỌN CHUYẾN CHIỀU VỀ'} (NGÀY CUỐI)</span>
              <span>${legUnitLabel}</span>
            </div>
            ${r.inbound.map((f, idx) => `
              <button type="button" onclick="selectTourFlight('in', ${idx})"
                class="w-full p-3 rounded-xl border-2 text-left transition ${idx === selectedInIdx ? 'border-brand bg-white shadow-sm' : 'border-slate-200 bg-white/80 hover:border-sky-400'}">
                <div class="flex items-center justify-between text-xs font-extrabold text-slate-900">
                  <span>${f.airline} (${f.code})</span>
                  <span class="text-rose-600 text-sm">${fmtVND(f.price)}</span>
                </div>
                <div class="flex items-center justify-between text-xs text-slate-600 mt-1">
                  <span>Giờ chạy: <strong>${f.arr && f.arr !== '—' ? f.dep + ' → ' + f.arr : f.dep}</strong></span>
                  <span class="text-[11px] font-bold ${f.checkFare ? 'text-amber-700' : 'text-brand'}">${f.checkFare ? 'Cần check giá thực tế' : (idx === selectedInIdx ? '✓ Đang chọn' : 'Bấm chọn')}</span>
                </div>
                <div class="text-[11px] text-slate-500 mt-0.5">🧳 ${f.bag}</div>
              </button>
            `).join('')}
          </div>
        </div>
        ${hatienVehicleHtml}
        <div class="mt-3 bg-sky-900 text-white rounded-xl px-4 py-2.5 flex flex-wrap items-center justify-between gap-2 text-xs">
          <span>Tổng vé khứ hồi đã chọn: <strong>${outF.code} (${fmtVND(outF.price)})</strong> + <strong>${inF.code} (${fmtVND(inF.price)})</strong></span>
          <strong class="text-sm text-amber-300">= ${fmtVND(roundTripTotal)} / khách</strong>
        </div>
      `;
    }

    function updateTourPax(type, delta) {
      tourPax[type] = Math.max(0, tourPax[type] + delta);
      if (tourPax.adult === 0 && tourPax.child === 0) tourPax.adult = 1;
      document.getElementById('td-pax-adult').textContent = tourPax.adult;
      document.getElementById('td-pax-child').textContent = tourPax.child;
      document.getElementById('td-pax-infant').textContent = tourPax.infant;
      updateTourStickyBox();
    }

    function updateTourStickyBox() {
      const nightsCount = tourNightsConfig.length;
      const extraNightLand = nightsCount === 3 && activeTour.duration !== '4N3Đ' ? 1150000 : 0;
      const landUnit = activeTour.price + tourDateObj.surcharge + extraNightLand;
      const flightUnit = getSelectedFlightTotal();

      let hotelAdd = 0;
      const summaryLines = tourNightsConfig.map((item, idx) => {
        const h = PARTNER_HOTELS.find(x => x.id === item.hotelId) || PARTNER_HOTELS[0];
        hotelAdd += h.tourSurcharge;
        return `<div class="flex justify-between gap-2 text-[11px]">
          <span class="text-slate-500">Đêm ${idx + 1} (${h.area}):</span>
          <span class="text-slate-900 text-right">${h.name}</span>
        </div>`;
      });

      const adultUnit = landUnit + flightUnit + hotelAdd;
      const childTransportFactor = (tourRouteKey === 'ferry' || tourRouteKey === 'hatien') ? 0.70 : 0.85;
      const childUnit = Math.round(landUnit * 0.7) + Math.round(flightUnit * childTransportFactor) + Math.round(hotelAdd * 0.5);
      const infantUnit = (tourRouteKey === 'sgn' || tourRouteKey === 'han') ? 350000 : 0;

      const vehicleFee = tourRouteKey === 'hatien' ? (FERRY_VEHICLES[tourFerryVehicle]?.price || 0) : 0;
      const singleSurcharge = (tourPax.adult === 1 && tourPax.child === 0) ? (450000 * nightsCount) : 0;
      const total = (tourPax.adult * adultUnit) + (tourPax.child * childUnit) + (tourPax.infant * infantUnit) + singleSurcharge + vehicleFee;

      document.getElementById('td-sb-unit').textContent = fmtVND(adultUnit);
      document.getElementById('td-sb-breakdown-mini').textContent = `Land Tour: ${fmtVND(landUnit)} + Vé bay/tàu/phà: ${fmtVND(flightUnit)} + Phụ thu KS: ${fmtVND(hotelAdd)}`;
      document.getElementById('td-sb-date').textContent = `${tourDateObj.iso.slice(8, 10)}/${tourDateObj.iso.slice(5, 7)}/${tourDateObj.iso.slice(0, 4)} (${['Chủ nhật', 'Thứ 2', 'Thứ 3', 'Thứ 4', 'Thứ 5', 'Thứ 6', 'Thứ 7'][new Date(tourDateObj.iso + 'T00:00:00').getDay()]})`;
      document.getElementById('td-sb-dur-label').textContent = `${nightsCount + 1}N${nightsCount}Đ (${nightsCount} đêm KS)`;

      if (tourRouteKey === 'land') {
        document.getElementById('td-sb-trans').textContent = 'Tự túc vé (+0đ)';
      } else {
        const r = FLIGHT_OPTIONS[tourRouteKey];
        const outF = r.outbound[selectedOutIdx] || r.outbound[0];
        const inF = r.inbound[selectedInIdx] || r.inbound[0];
        const vehText = vehicleFee > 0 ? ` + ${FERRY_VEHICLES[tourFerryVehicle].label.split(' (')[0]} (${fmtVND(vehicleFee)})` : '';
        document.getElementById('td-sb-trans').textContent = `${outF.code} & ${inF.code} (${fmtVND(flightUnit)})${vehText}`;
      }

      document.getElementById('td-sb-nights-summary').innerHTML = summaryLines.join('');
      document.getElementById('td-sb-seats').textContent = tourDateObj.seats;

      document.getElementById('td-sb-adult-sub').textContent = fmtVND(adultUnit) + ' / khách';
      document.getElementById('td-sb-child-sub').textContent = fmtVND(childUnit) + ' / bé';
      document.getElementById('td-sb-infant-sub').textContent = infantUnit > 0 ? `${fmtVND(infantUnit)} (phí vé bay em bé)` : 'Miễn phí vé & Land Tour (0đ)';

      document.getElementById('td-single-note').classList.toggle('hidden', singleSurcharge === 0);
      document.getElementById('td-sb-total').textContent = fmtVND(total);

      // Kiểm tra trạng thái consultOnly (ngày cao điểm, chuyến bay cần check giá, hoặc chở ô tô qua phà)
      let isFlightCheckFare = false;
      if (tourRouteKey !== 'land') {
        const r = FLIGHT_OPTIONS[tourRouteKey];
        const outF = r.outbound[selectedOutIdx] || r.outbound[0];
        const inF = r.inbound[selectedInIdx] || r.inbound[0];
        isFlightCheckFare = !!(outF.checkFare || inF.checkFare);
      }
      const isFerryCarCheck = tourRouteKey === 'hatien' && !!(FERRY_VEHICLES[tourFerryVehicle]?.requireCheck);

      const requireConsultOnly = !!(tourDateObj.consultOnly || isFlightCheckFare || isFerryCarCheck);
      const consultNotice = document.getElementById('td-consult-notice');
      const consultReason = document.getElementById('td-consult-reason');
      const holdBtn = document.getElementById('td-btn-hold');
      const consultBtn = document.getElementById('td-btn-consult');

      if (requireConsultOnly) {
        consultNotice.classList.remove('hidden');
        consultReason.textContent = tourDateObj.consultOnly
          ? tourDateObj.reason
          : (isFerryCarCheck
            ? 'Vé chở ô tô 4–7 chỗ qua Phà Thạnh Thới Hà Tiên ⇄ Phú Quốc cần kiểm tra sàn xe thực tế theo chuyến trước khi chốt giữ chỗ.'
            : 'Hạng vé Vietnam Airlines đang chọn có giá biến động theo giờ trên hãng bay — nhân viên cần kiểm tra giá thực tế trước khi giữ chỗ.');
        holdBtn.classList.add('hidden');
        consultBtn.className = 'w-full py-3.5 px-4 rounded-xl bg-gradient-to-r from-brand-accent to-amber-600 text-white font-extrabold text-sm shadow-md shadow-amber-500/25 hover:brightness-95 transition flex items-center justify-center gap-2';
        consultBtn.innerHTML = '<span>💬</span><span>Yêu cầu tư vấn &amp; Kiểm tra chỗ thực tế</span>';
      } else {
        consultNotice.classList.add('hidden');
        holdBtn.classList.remove('hidden');
        consultBtn.className = 'w-full py-2.5 px-4 rounded-xl border-2 border-brand bg-brand-light/60 text-brand font-extrabold text-xs sm:text-sm hover:bg-brand-light transition flex items-center justify-center gap-2';
        consultBtn.innerHTML = '<span>💬</span><span>Nhận tư vấn báo giá</span>';
      }

      if (currentPageId === 'tour-detail') {
        document.getElementById('mob-bar-total').textContent = fmtVND(total);
        document.getElementById('mob-btn-hold').classList.toggle('hidden', requireConsultOnly);
        document.getElementById('mob-btn-consult').className = requireConsultOnly
          ? 'px-3.5 py-2.5 rounded-xl bg-brand-accent text-white font-extrabold text-xs shadow'
          : 'px-3 py-2.5 rounded-xl border-2 border-brand bg-brand-light text-brand font-extrabold text-xs';
        document.getElementById('mob-btn-consult').textContent = requireConsultOnly ? '💬 Kiểm tra giá thực tế' : '💬 Tư vấn';
      }
    }

    // ================= PAGE 4: COMBO DETAIL LOGIC =================
    function setComboQuickDate(isoStr) {
      document.getElementById('cd-checkin-input').value = isoStr;
      updateComboCalculation();
    }

    function setComboTier(tier) {
      comboTierKey = tier;
      const styles = {
        std: document.getElementById('cd-tier-std'),
        view: document.getElementById('cd-tier-view'),
        island: document.getElementById('cd-tier-island')
      };
      Object.keys(styles).forEach(k => {
        styles[k].className = k === tier
          ? 'p-3.5 rounded-xl border-2 border-brand bg-brand-light text-left transition'
          : 'p-3.5 rounded-xl border border-slate-200 bg-slate-50 text-left hover:border-brand transition';
      });
      updateComboCalculation();
    }

    function onComboNightsChange() {
      const n = parseInt(document.getElementById('cd-nights-select').value, 10) || 2;
      while (comboNightsConfig.length < n) {
        comboNightsConfig.push({ area: 'Nam Đảo', hotelId: 'amalfi' });
      }
      if (comboNightsConfig.length > n) {
        comboNightsConfig = comboNightsConfig.slice(0, n);
      }
      renderComboNightHotels();
      updateComboCalculation();
    }

    function applyComboHotelPreset(preset) {
      if (preset === '1b1n') {
        document.getElementById('cd-nights-select').value = '2';
        comboNightsConfig = [
          { area: 'Bắc Đảo', hotelId: 'aurora' },
          { area: 'Nam Đảo', hotelId: 'amalfi' }
        ];
      } else if (preset === '2b2n') {
        document.getElementById('cd-nights-select').value = '4';
        comboNightsConfig = [
          { area: 'Bắc Đảo', hotelId: 'aurora' },
          { area: 'Bắc Đảo', hotelId: 'laracine' },
          { area: 'Nam Đảo', hotelId: 'venice' },
          { area: 'Nam Đảo', hotelId: 'amalfi' }
        ];
      } else if (preset === '2n') {
        document.getElementById('cd-nights-select').value = '2';
        comboNightsConfig = [
          { area: 'Nam Đảo', hotelId: 'venice' },
          { area: 'Nam Đảo', hotelId: 'amalfi' }
        ];
      } else if (preset === '3n') {
        document.getElementById('cd-nights-select').value = '3';
        comboNightsConfig = [
          { area: 'Nam Đảo', hotelId: 'venice' },
          { area: 'Nam Đảo', hotelId: 'amalfi' },
          { area: 'Nam Đảo', hotelId: 'routine' }
        ];
      }
      renderComboNightHotels();
      updateComboCalculation();
    }

    function renderComboNightHotels() {
      document.getElementById('cd-hotel-presets').innerHTML = `
        <span class="text-[11px] font-extrabold text-slate-500">Mẫu phân bổ nhanh:</span>
        <button type="button" onclick="applyComboHotelPreset('1b1n')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-brand-light hover:text-brand text-[11px] font-bold text-slate-700 transition">1 Đêm Bắc + 1 Đêm Nam (3N2Đ)</button>
        <button type="button" onclick="applyComboHotelPreset('2b2n')" class="px-2.5 py-1 rounded-lg bg-emerald-50 border border-emerald-200 hover:bg-emerald-100 text-[11px] font-extrabold text-brand transition">2 Đêm Bắc + 2 Đêm Nam (5N4Đ)</button>
        <button type="button" onclick="applyComboHotelPreset('2n')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-amber-50 hover:text-amber-900 text-[11px] font-bold text-slate-700 transition">2 Đêm Nam Đảo (3N2Đ)</button>
        <button type="button" onclick="applyComboHotelPreset('3n')" class="px-2.5 py-1 rounded-lg bg-amber-50 border border-amber-200 hover:bg-amber-100 text-[11px] font-extrabold text-amber-900 transition">3 Đêm Nam Đảo (4N3Đ)</button>
      `;
      renderNightHotelCards('cd-nights-hotel-list', comboNightsConfig, 'combo');
    }

    function setComboRoute(rKey) {
      comboRouteKey = rKey;
      comboOutIdx = 0;
      comboInIdx = 0;
      if (rKey !== 'hatien') comboFerryVehicle = 'none';
      renderComboFlights();
      updateComboCalculation();
    }

    function setComboFerryVehicle(vKey) {
      comboFerryVehicle = vKey;
      renderComboFlights();
      updateComboCalculation();
    }

    function selectComboFlight(dir, idx) {
      if (dir === 'out') comboOutIdx = idx;
      if (dir === 'in') comboInIdx = idx;
      renderComboFlights();
      updateComboCalculation();
    }

    function getComboFlightTotal() {
      if (comboRouteKey === 'none') return 0;
      const r = FLIGHT_OPTIONS[comboRouteKey];
      const outF = r.outbound[comboOutIdx] || r.outbound[0];
      const inF = r.inbound[comboInIdx] || r.inbound[0];
      return outF.price + inF.price;
    }

    function renderComboFlights() {
      ['none', 'sgn', 'han', 'ferry', 'hatien'].forEach(k => {
        const btn = document.getElementById('cd-route-' + k);
        if (!btn) return;
        btn.className = k === comboRouteKey
          ? 'px-3.5 py-2 rounded-xl text-xs font-extrabold bg-brand text-white border border-brand transition'
          : 'px-3.5 py-2 rounded-xl text-xs font-extrabold bg-slate-100 text-slate-700 border border-slate-200 hover:bg-slate-200 transition';
      });

      const box = document.getElementById('cd-flight-selector-box');
      if (comboRouteKey === 'none') {
        box.innerHTML = `
          <div class="bg-slate-50 border border-slate-200 rounded-xl p-3.5 flex items-center justify-between text-xs">
            <span class="text-slate-600 font-semibold">Quý khách tự túc phương tiện ra Phú Quốc (Xe Rooty Trip vẫn đón tiễn sân bay PQC / cảng tàu 2 chiều).</span>
            <strong class="text-brand font-extrabold">+0đ</strong>
          </div>
        `;
        return;
      }

      const r = FLIGHT_OPTIONS[comboRouteKey];
      const outF = r.outbound[comboOutIdx] || r.outbound[0];
      const inF = r.inbound[comboInIdx] || r.inbound[0];
      const roundTripTotal = outF.price + inF.price;
      const isSea = comboRouteKey === 'ferry' || comboRouteKey === 'hatien';
      const legUnitLabel = isSea ? 'Giá vé / khách' : 'Giá / khách';

      const portNoticeHtml = r.portNote ? `
        <div class="mb-3 px-3.5 py-2.5 rounded-xl bg-teal-50 border border-teal-200 text-xs text-teal-950 flex flex-wrap items-center justify-between gap-2">
          <span>⚓ <strong>Tuyến bến cảng:</strong> ${r.portNote}</span>
          <span class="text-[11px] font-bold text-teal-700">Trẻ &lt; 6 tuổi miễn phí vé phà/tàu</span>
        </div>
      ` : '';

      const hatienVehicleHtml = false ? `
        <div class="mt-3 p-3.5 rounded-xl bg-amber-50/70 border border-amber-200">
          <div class="text-xs font-extrabold text-amber-950 mb-2">🛵 Tùy chọn gửi kèm phương tiện qua Phà Hà Tiên ⇄ Phú Quốc (Tính theo xe khứ hồi):</div>
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
            ${Object.keys(FERRY_VEHICLES).map(vk => {
              const v = FERRY_VEHICLES[vk];
              const active = comboFerryVehicle === vk;
              return `
                <button type="button" onclick="setComboFerryVehicle('${vk}')"
                  class="p-2.5 rounded-xl border-2 text-left text-xs transition ${active ? 'border-brand bg-white shadow-sm' : 'border-slate-200 bg-white/80 hover:border-amber-400'}">
                  <div class="font-extrabold text-slate-900">${v.label.split(' (')[0]}</div>
                  <div class="font-bold mt-0.5 ${v.price > 0 ? 'text-rose-600' : 'text-brand'}">${v.price === 0 ? '+0đ' : '+' + fmtVND(v.price) + ' / xe'}</div>
                </button>
              `;
            }).join('')}
          </div>
        </div>
      ` : '';

      box.innerHTML = `
        ${portNoticeHtml}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div class="bg-sky-50/60 border border-sky-200 rounded-xl p-3.5 space-y-2.5">
            <div class="text-xs font-extrabold text-sky-900 flex justify-between">
              <span>${isSea ? '🚢 CHỌN CHUYẾN CHIỀU ĐI' : '🛫 CHỌN CHUYẾN CHIỀU ĐI'} (NGÀY CHECK-IN)</span>
              <span>${legUnitLabel}</span>
            </div>
            ${r.outbound.map((f, idx) => `
              <button type="button" onclick="selectComboFlight('out', ${idx})"
                class="w-full p-3 rounded-xl border-2 text-left transition ${idx === comboOutIdx ? 'border-brand bg-white shadow-sm' : 'border-slate-200 bg-white/80 hover:border-sky-400'}">
                <div class="flex items-center justify-between text-xs font-extrabold text-slate-900">
                  <span>${f.airline} (${f.code})</span>
                  <span class="text-rose-600 text-sm">${fmtVND(f.price)}</span>
                </div>
                <div class="flex items-center justify-between text-xs text-slate-600 mt-1">
                  <span>Giờ chạy: <strong>${f.arr && f.arr !== '—' ? f.dep + ' → ' + f.arr : f.dep}</strong></span>
                  <span class="text-[11px] font-bold ${f.checkFare ? 'text-amber-700' : 'text-brand'}">${f.checkFare ? 'Cần check giá thực tế' : (idx === comboOutIdx ? '✓ Đang chọn' : 'Bấm chọn')}</span>
                </div>
                <div class="text-[11px] text-slate-500 mt-0.5">🧳 ${f.bag}</div>
              </button>
            `).join('')}
          </div>

          <div class="bg-sky-50/60 border border-sky-200 rounded-xl p-3.5 space-y-2.5">
            <div class="text-xs font-extrabold text-sky-900 flex justify-between">
              <span>${isSea ? '🚢 CHỌN CHUYẾN CHIỀU VỀ' : '🛬 CHỌN CHUYẾN CHIỀU VỀ'} (NGÀY CHECK-OUT)</span>
              <span>${legUnitLabel}</span>
            </div>
            ${r.inbound.map((f, idx) => `
              <button type="button" onclick="selectComboFlight('in', ${idx})"
                class="w-full p-3 rounded-xl border-2 text-left transition ${idx === comboInIdx ? 'border-brand bg-white shadow-sm' : 'border-slate-200 bg-white/80 hover:border-sky-400'}">
                <div class="flex items-center justify-between text-xs font-extrabold text-slate-900">
                  <span>${f.airline} (${f.code})</span>
                  <span class="text-rose-600 text-sm">${fmtVND(f.price)}</span>
                </div>
                <div class="flex items-center justify-between text-xs text-slate-600 mt-1">
                  <span>Giờ chạy: <strong>${f.arr && f.arr !== '—' ? f.dep + ' → ' + f.arr : f.dep}</strong></span>
                  <span class="text-[11px] font-bold ${f.checkFare ? 'text-amber-700' : 'text-brand'}">${f.checkFare ? 'Cần check giá thực tế' : (idx === comboInIdx ? '✓ Đang chọn' : 'Bấm chọn')}</span>
                </div>
                <div class="text-[11px] text-slate-500 mt-0.5">🧳 ${f.bag}</div>
              </button>
            `).join('')}
          </div>
        </div>
        ${hatienVehicleHtml}
        <div class="mt-3 bg-sky-900 text-white rounded-xl px-4 py-2.5 flex flex-wrap items-center justify-between gap-2 text-xs">
          <span>Tổng vé khứ hồi đã chọn: <strong>${outF.code} (${fmtVND(outF.price)})</strong> + <strong>${inF.code} (${fmtVND(inF.price)})</strong></span>
          <strong class="text-sm text-amber-300">= ${fmtVND(roundTripTotal)} / khách</strong>
        </div>
      `;
    }

    function renderComboDetail() {
      document.getElementById('cd-breadcrumb').textContent = activeCombo.title;
      document.getElementById('cd-code').textContent = 'Mã Combo: ' + activeCombo.code;
      document.getElementById('cd-title').textContent = activeCombo.title;
      renderComboNightHotels();
      renderComboFlights();
      updateComboCalculation();
    }

    function updateComboPax(type, delta) {
      comboPax[type] = Math.max(0, comboPax[type] + delta);
      if (comboPax.adult === 0 && comboPax.child === 0) comboPax.adult = 1;
      document.getElementById('cd-pax-adult').textContent = comboPax.adult;
      document.getElementById('cd-pax-child').textContent = comboPax.child;
      document.getElementById('cd-pax-infant').textContent = comboPax.infant;
      updateComboCalculation();
    }

    function updateComboCalculation() {
      const nights = comboNightsConfig.length;
      const checkinStr = document.getElementById('cd-checkin-input').value || '2026-12-12';
      const dt = new Date(checkinStr + 'T00:00:00');
      const outDt = new Date(dt);
      outDt.setDate(dt.getDate() + nights);

      const fmtShort = d => String(d.getDate()).padStart(2, '0') + '/' + String(d.getMonth() + 1).padStart(2, '0');
      const checkoutStr = fmtShort(outDt) + '/' + outDt.getFullYear() + ' (12:00)';
      document.getElementById('cd-checkout-display').textContent = checkoutStr;
      document.getElementById('cd-spec-dur').textContent = `${nights + 1} Ngày ${nights} Đêm`;

      let totalRoomCostPerAdult = 0;
      const summaryLines = comboNightsConfig.map((item, idx) => {
        const h = PARTNER_HOTELS.find(x => x.id === item.hotelId) || PARTNER_HOTELS[0];
        totalRoomCostPerAdult += h.pricePerNight;
        return `<div class="flex justify-between gap-2 text-[11px]">
          <span class="text-slate-500">Đêm ${idx + 1} (${h.area}):</span>
          <span class="text-slate-900 text-right">${h.name}</span>
        </div>`;
      });

      const lastNightHotel = PARTNER_HOTELS.find(x => x.id === comboNightsConfig[nights - 1].hotelId) || PARTNER_HOTELS[0];
      document.getElementById('cd-main-img').src = lastNightHotel.img;
      document.getElementById('cd-img-caption').textContent = `${lastNightHotel.name} – ${lastNightHotel.location}`;

      const tierAdd = comboTierKey === 'view' ? 450000 : (comboTierKey === 'island' ? 1250000 : 0);
      const tierNames = { std: 'Gói Tiêu Chuẩn', view: 'Gói View Biển & Pháo Hoa', island: 'Gói Kèm Cano 3 Đảo & Hòn Thơm' };

      const flightAdd = getComboFlightTotal();
      const comboVehicleFee = comboRouteKey === 'hatien' ? (FERRY_VEHICLES[comboFerryVehicle]?.price || 0) : 0;
      let flightLabel = 'Tự túc vé (+0đ)';
      if (comboRouteKey !== 'none') {
        const r = FLIGHT_OPTIONS[comboRouteKey];
        const outF = r.outbound[comboOutIdx] || r.outbound[0];
        const inF = r.inbound[comboInIdx] || r.inbound[0];
        const vehText = comboVehicleFee > 0 ? ` + ${FERRY_VEHICLES[comboFerryVehicle].label.split(' (')[0]} (${fmtVND(comboVehicleFee)})` : '';
        flightLabel = `${outF.code} & ${inF.code} (${fmtVND(flightAdd)})${vehText}`;
      }

      let addonPerPax = 0;
      document.querySelectorAll('.cd-addon-chk:checked').forEach(chk => {
        addonPerPax += parseInt(chk.dataset.price, 10) || 0;
      });

      const baseComboPerAdult = totalRoomCostPerAdult + 490000 + tierAdd + flightAdd + addonPerPax;
      const childTransportFactor = (comboRouteKey === 'ferry' || comboRouteKey === 'hatien') ? 0.70 : 0.85;
      const childUnit = Math.round((totalRoomCostPerAdult + 490000) * 0.5) + Math.round(flightAdd * childTransportFactor) + addonPerPax;
      const infantUnit = (comboRouteKey === 'sgn' || comboRouteKey === 'han') ? 350000 : 0;
      const singleSurcharge = (comboPax.adult === 1 && comboPax.child === 0) ? (450000 * nights) : 0;

      const total = (comboPax.adult * baseComboPerAdult) + (comboPax.child * childUnit) + (comboPax.infant * infantUnit) + singleSurcharge + comboVehicleFee;

      document.getElementById('cd-sb-unit').textContent = fmtVND(baseComboPerAdult);
      document.getElementById('cd-sb-tier').textContent = tierNames[comboTierKey];
      document.getElementById('cd-sb-dates').textContent = `${fmtShort(dt)} → ${fmtShort(outDt)} (${nights} đêm)`;
      document.getElementById('cd-sb-nights-summary').innerHTML = summaryLines.join('');
      document.getElementById('cd-sb-flight').textContent = flightLabel;

      document.getElementById('cd-sb-adult-sub').textContent = `${fmtVND(baseComboPerAdult)} / khách`;
      document.getElementById('cd-sb-child-sub').textContent = `${fmtVND(childUnit)} / bé`;
      document.getElementById('cd-sb-infant-sub').textContent = infantUnit > 0 ? `${fmtVND(infantUnit)} (phí vé bay em bé)` : 'Miễn phí vé & phòng (0đ)';

      document.getElementById('cd-single-note').classList.toggle('hidden', singleSurcharge === 0);
      document.getElementById('cd-sb-total').textContent = fmtVND(total);

      // Kiểm tra ngày cao điểm lễ Tết, chuyến bay cần check giá thực tế, hoặc chở ô tô qua phà Hà Tiên
      const peakComboDates = ['2027-01-01', '2027-02-05', '2027-02-06', '2027-02-07', '2027-02-08', '2027-02-09', '2027-02-10'];
      const isPeakDate = peakComboDates.includes(checkinStr);
      let isComboFlightCheckFare = false;
      if (comboRouteKey !== 'none') {
        const r = FLIGHT_OPTIONS[comboRouteKey];
        const outF = r.outbound[comboOutIdx] || r.outbound[0];
        const inF = r.inbound[comboInIdx] || r.inbound[0];
        isComboFlightCheckFare = !!(outF.checkFare || inF.checkFare);
      }
      const isComboFerryCarCheck = comboRouteKey === 'hatien' && !!(FERRY_VEHICLES[comboFerryVehicle]?.requireCheck);

      const requireComboConsultOnly = isPeakDate || isComboFlightCheckFare || isComboFerryCarCheck;
      const dateBadge = document.getElementById('cd-date-status-badge');
      const consultNotice = document.getElementById('cd-consult-notice');
      const consultReason = document.getElementById('cd-consult-reason');
      const holdBtn = document.getElementById('cd-btn-hold');
      const consultBtn = document.getElementById('cd-btn-consult');

      if (requireComboConsultOnly) {
        dateBadge.className = 'text-[11px] font-extrabold px-2.5 py-1 rounded-lg bg-amber-100 text-amber-900 border border-amber-300';
        dateBadge.textContent = '⚠️ Báo giá thực tế';
        consultNotice.classList.remove('hidden');
        consultReason.textContent = isPeakDate
          ? 'Giai đoạn Lễ Noel / Tết Dương Lịch quỹ phòng khách sạn & giá vé máy bay biến động liên tục, nhân viên cần kiểm tra trực tiếp trước khi chốt chỗ.'
          : (isComboFerryCarCheck
            ? 'Vé chở ô tô 4–7 chỗ qua Phà Thạnh Thới Hà Tiên ⇄ Phú Quốc cần kiểm tra sàn xe thực tế theo chuyến trước khi chốt giữ chỗ.'
            : 'Hạng vé Vietnam Airlines đang chọn có giá biến động theo giờ trên hãng bay — nhân viên cần kiểm tra giá thực tế trước khi giữ chỗ.');
        holdBtn.classList.add('hidden');
        consultBtn.className = 'w-full py-3.5 px-4 rounded-xl bg-gradient-to-r from-brand-accent to-amber-600 text-white font-extrabold text-sm shadow-md shadow-amber-500/25 hover:brightness-95 transition flex items-center justify-center gap-2';
        consultBtn.innerHTML = '<span>💬</span><span>Yêu cầu tư vấn &amp; Kiểm tra giá thực tế</span>';
      } else {
        dateBadge.className = 'text-[11px] font-extrabold px-2.5 py-1 rounded-lg bg-emerald-50 text-brand border border-emerald-200';
        dateBadge.textContent = '✓ Sẵn quỹ phòng giữ chỗ';
        consultNotice.classList.add('hidden');
        holdBtn.classList.remove('hidden');
        consultBtn.className = 'w-full py-2.5 px-4 rounded-xl border-2 border-brand bg-brand-light/60 text-brand font-extrabold text-xs sm:text-sm hover:bg-brand-light transition flex items-center justify-center gap-2';
        consultBtn.innerHTML = '<span>💬</span><span>Nhận tư vấn báo giá</span>';
      }

      if (currentPageId === 'combo-detail') {
        document.getElementById('mob-bar-total').textContent = fmtVND(total);
        document.getElementById('mob-btn-hold').classList.toggle('hidden', requireComboConsultOnly);
        document.getElementById('mob-btn-consult').className = requireComboConsultOnly
          ? 'px-3.5 py-2.5 rounded-xl bg-brand-accent text-white font-extrabold text-xs shadow'
          : 'px-3 py-2.5 rounded-xl border-2 border-brand bg-brand-light text-brand font-extrabold text-xs';
        document.getElementById('mob-btn-consult').textContent = requireComboConsultOnly ? '💬 Kiểm tra giá thực tế' : '💬 Tư vấn';
      }
    }

    // ================= BOOKING & CONSULT MODAL =================
    function openBookingModal(type, mode = 'hold') {
      currentModalType = type;
      currentModalMode = mode;

      document.getElementById('modalFormStep').classList.remove('hidden');
      document.getElementById('modalSuccessStep').classList.add('hidden');

      const overlay = document.getElementById('bookingModalOverlay');
      const rows = document.getElementById('modalSummaryRows');
      const headerBar = document.getElementById('modalHeaderBar');
      const noticeBanner = document.getElementById('modalNoticeBanner');
      const submitBtn = document.getElementById('modalSubmitBtn');

      if (mode === 'consult') {
        headerBar.className = 'bg-slate-900 text-white px-5 py-4 flex items-center justify-between sticky top-0 z-10';
        document.getElementById('modalTitle').textContent = 'Yêu Cầu Tư Vấn & Kiểm Tra Giá Thực Tế';
        document.getElementById('modalSubtitle').textContent = 'Hệ thống tự động đính kèm toàn bộ cấu hình Tour/Combo bạn đã chọn';
        noticeBanner.className = 'p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-950 leading-relaxed';
        noticeBanner.innerHTML = '💬 <strong>Tư vấn báo giá chính xác:</strong> Chuyên viên Rooty Trip sẽ kiểm tra giá vé thực tế trên hãng bay / cảng tàu phà và quỹ phòng khách sạn theo đúng cấu hình bên dưới, sau đó gọi lại / nhắn Zalo báo giá chốt.';
        submitBtn.className = 'py-2.5 px-3 rounded-xl bg-brand text-white font-extrabold text-xs shadow-md hover:bg-brand-dark transition';
        submitBtn.textContent = '💬 Gửi yêu cầu tư vấn ngay';
      } else {
        headerBar.className = 'bg-brand text-white px-5 py-4 flex items-center justify-between sticky top-0 z-10';
        document.getElementById('modalTitle').textContent = 'Đặt Giữ Chỗ Miễn Phí (Chưa Thanh Toán)';
        document.getElementById('modalSubtitle').textContent = 'Nhân viên kiểm tra giá vé & phòng thực tế trước khi liên hệ chốt đơn';
        noticeBanner.className = 'p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-950 leading-relaxed';
        noticeBanner.innerHTML = '✓ <strong>Chưa cần thanh toán ngay:</strong> Đơn giữ chỗ tạm thời hoàn toàn miễn phí. Nhân viên Rooty Trip sẽ kiểm tra quỹ phòng &amp; vé thực tế, liên hệ qua Zalo/SĐT để xác nhận giá cuối cùng và hướng dẫn thanh toán.';
        submitBtn.className = 'py-2.5 px-3 rounded-xl bg-brand-accent text-white font-extrabold text-xs shadow-md hover:bg-amber-600 transition';
        submitBtn.textContent = '✓ Xác nhận giữ chỗ miễn phí';
      }

      if (type === 'tour') {
        const nightsHtml = tourNightsConfig.map((item, idx) => {
          const h = PARTNER_HOTELS.find(x => x.id === item.hotelId) || PARTNER_HOTELS[0];
          return `<div>• Đêm ${idx + 1} (${h.area}): <strong>${h.name}</strong></div>`;
        }).join('');
        rows.innerHTML = `
          <div class="flex justify-between gap-2"><span class="text-slate-500">Chương trình:</span><strong class="text-slate-900 text-right">${activeTour.title}</strong></div>
          <div class="flex justify-between gap-2"><span class="text-slate-500">Ngày khởi hành:</span><strong class="text-brand">${document.getElementById('td-sb-date').textContent}</strong></div>
          <div class="flex justify-between gap-2"><span class="text-slate-500">Vé bay / Tàu / Phà:</span><strong class="text-slate-900 text-right">${document.getElementById('td-sb-trans').textContent}</strong></div>
          <div class="pt-1.5 border-t border-slate-200"><span class="text-slate-500 block mb-1">Phân bổ lưu trú:</span>${nightsHtml}</div>
          <div class="flex justify-between gap-2 pt-1.5 border-t border-slate-200"><span class="text-slate-500">Số lượng khách:</span><strong>${tourPax.adult} Người lớn · ${tourPax.child} Trẻ em · ${tourPax.infant} Em bé</strong></div>
          <div class="pt-2 border-t border-slate-200 flex justify-between items-center">
            <span class="font-extrabold text-slate-900">Tổng dự kiến:</span>
            <strong class="text-lg font-extrabold text-rose-600">${document.getElementById('td-sb-total').textContent}</strong>
          </div>
        `;
      } else {
        const nightsHtml = comboNightsConfig.map((item, idx) => {
          const h = PARTNER_HOTELS.find(x => x.id === item.hotelId) || PARTNER_HOTELS[0];
          return `<div>• Đêm ${idx + 1} (${h.area}): <strong>${h.name}</strong></div>`;
        }).join('');
        rows.innerHTML = `
          <div class="flex justify-between gap-2"><span class="text-slate-500">Gói Combo:</span><strong class="text-slate-900 text-right">${activeCombo.title} (${document.getElementById('cd-sb-tier').textContent})</strong></div>
          <div class="flex justify-between gap-2"><span class="text-slate-500">Lưu trú:</span><strong>${document.getElementById('cd-sb-dates').textContent}</strong></div>
          <div class="pt-1.5 border-t border-slate-200"><span class="text-slate-500 block mb-1">Phân bổ lưu trú:</span>${nightsHtml}</div>
          <div class="flex justify-between gap-2 pt-1.5 border-t border-slate-200"><span class="text-slate-500">Vé bay / Tàu / Phà:</span><strong class="text-slate-900 text-right">${document.getElementById('cd-sb-flight').textContent}</strong></div>
          <div class="flex justify-between gap-2"><span class="text-slate-500">Số lượng khách:</span><strong>${comboPax.adult} Người lớn · ${comboPax.child} Trẻ em · ${comboPax.infant} Em bé</strong></div>
          <div class="pt-2 border-t border-slate-200 flex justify-between items-center">
            <span class="font-extrabold text-slate-900">Tổng dự kiến:</span>
            <strong class="text-lg font-extrabold text-rose-600">${document.getElementById('cd-sb-total').textContent}</strong>
          </div>
        `;
      }

      overlay.classList.remove('hidden');
      overlay.classList.add('flex');
    }

    function closeBookingModal() {
      const overlay = document.getElementById('bookingModalOverlay');
      overlay.classList.add('hidden');
      overlay.classList.remove('flex');
    }

    function showLinkedPage() {
      const [page, itemKey, hotelId] = window.location.hash.slice(1).split('/');
      switch (page) {
        case 'tour-detail':
          openTourDetail(itemKey, false);
          break;
        case 'combo-detail':
          if (itemKey === 'hotel') openComboWithHotel(hotelId, false);
          else openComboDetail(itemKey, false);
          break;
        case 'combo-catalog':
          switchPage('combo-catalog', false);
          break;
        default:
          switchPage('tour-catalog', false);
      }
    }

    // INIT ON LOAD — trang danh mục: thẻ combo; trang sản phẩm: chi tiết combo đó (window.RT_CB_CHI_TIET = slug)
    window.addEventListener('DOMContentLoaded', () => {
      rtCbCms();
      if (document.getElementById('comboCatalogGrid')) { rtCbDsCuoi(); renderComboCatalog(); }
      const ct = window.RT_CB_CHI_TIET && COMBOS.find(c => c.slug === window.RT_CB_CHI_TIET);
      if (ct && document.getElementById('page-combo-detail')) { openComboDetail(ct.id, false); rtCbMo(ct); }
    });
  
/* Rooty · Tour trọn gói & Combo mới — đúng bố cục mẫu demo /combo-du-lich-phu-quoc/, dữ liệu thật (chị Hân 09/12/2026 duyệt cách làm):
 * - 9 tour trọn gói + 12 combo: tên, giá «từ», nhãn, điểm nổi bật, ảnh, lịch trình theo ngày lấy từ web (lay_tron_goi.py → tron-goi.json).
 * - Tour CT7–CT10: giá ghép theo số khách theo wiki 03.2 (01/10–31/12/2026, đã gồm VAT 8%, CHƯA gồm khách sạn); trẻ 1m–dưới 1m4 = 75%; cọc 70%.
 * - Khách sạn: danh sách thật (wiki KHÁCH SẠN), không hiện giá đêm (giá Net) → Rooty báo giá phòng.
 * - Vé máy bay / tàu / phà: chưa có API → Rooty báo giá theo ngày; lịch: ngày lễ +20% & Tết → báo giá; bỏ «còn X chỗ», phụ thu cuối tuần.
 * - Đặt = gửi yêu cầu giữ chỗ (chưa thanh toán), Rooty xác nhận rồi hướng dẫn cọc.
 */
(function () {
  var D = {"nguon": "rootytrip.com (trang chủ đang chạy) + giao diện vé mới (12/2026)", "day": [{"name": "Tour 3 Đảo Phú Quốc – Khám Phá Đảo Đẹp Như Maldives", "url": "https://rootytrip.com/san-pham/tour-cano-3-dao-phu-quoc/", "img": "https://rootytrip.com/wp-content/uploads/2026/07/tour-3-dao-optimized.webp", "old": 800000, "price": 700000, "time": "07:30AM-04:00PM", "items": ["Hòn Mây Rút Ngoài/Hòn Mây Rút Trong", "Hòn Móng Tay", "Hòn Gầm Ghì/Hòn Rỏi", "Công viên san hô", "Miễn phí chụp hình & Flycam", "Ăn trưa 8 món trên đảo"]}, {"name": "Tour 4 đảo Phú Quốc và cáp treo Hòn Thơm 1 ngày", "url": "https://rootytrip.com/san-pham/tour-cano-4-dao-cap-treo-1-ngay/", "img": "https://rootytrip.com/wp-content/uploads/2026/04/tour-dao-cap-treo-hon-thom.jpg", "old": 1550000, "price": 1450000, "time": "7:30AM-06:30PM", "items": ["Cano 3 đảo đẹp nhất", "Lặn san hô siêu đẹp", "Aquatopia không giới hạn", "Buffet Hòn Thơm", "Cáp treo vượt biển", "Check-in Cầu Hôn"]}, {"name": "Tour Symphony of the Sea Phú Quốc – Trải Nghiệm Chiều Tối", "url": "https://rootytrip.com/san-pham/tour-nam-dao-symphony-of-the-sea/", "img": "https://rootytrip.com/wp-content/uploads/2026/07/tour-nam-dao-symphony-of-the-sea-1-optimized.webp", "old": 0, "price": 1310000, "time": "02:00PM-10:30PM", "items": ["Symphony Of The Sea", "Bãi Khem", "Cầu Hôn", "Ngắm pháo hoa tại Sunset Town", "Chợ đêm VuiFest", "Ăn tối nhà hàng địa phương"]}, {"name": "Tour Rạch Vẹm khám phá Bắc đảo Phú Quốc 1 ngày", "url": "https://rootytrip.com/san-pham/tour-rach-vem-kham-pha-bac-dao-phu-quoc/", "img": "https://rootytrip.com/wp-content/uploads/2023/03/tour-rach-vem-phu-quoc-tour-trong-ngay.jpg", "old": 1000000, "price": 950000, "time": "8:40AM-06:30PM", "items": ["Làng chài Rạch Vẹm", "Mũi Hàm Rồng - Vương Quốc Sao Biển", "Tắm biển & chụp hình vs sao biển", "Ăn trưa nhà bè giữa biển", "Chèo thuyền Kayak/ Thuyền thúng Cửa Cạn", "Tham quan Grand World"]}, {"name": "Tour VinWonders Phú Quốc 1 Ngày Trọn Gói", "url": "https://rootytrip.com/san-pham/tour-vinwonders-phu-quoc/", "img": "https://rootytrip.com/wp-content/uploads/2024/08/tour-vinwonders-phu-quoc.jpg", "old": 1800000, "price": 1760000, "time": "8:00AM-6:45PM", "items": ["VinWonders", "Xe đưa đón & HDV", "Show tiên cá", "Thủy cung & công viên nước"]}, {"name": "Tour Safari – VinWonders Phú Quốc 1 Ngày", "url": "https://rootytrip.com/san-pham/tour-safari-vinwonders-phu-quoc/", "img": "https://rootytrip.com/wp-content/uploads/2023/03/tour-vinwonder-phu-quoc-tour-trong-ngay.jpg", "old": 2200000, "price": 2150000, "time": "8:00AM-6:45PM", "items": ["VinWonders", "Safari", "Bữa trưa Buffet tại Vinwonders", "Xe đưa đón & HDV", "Show tiên cá", "Show xiếc chim"]}], "package": [{"name": "Tour Phú Quốc 3N2Đ Cho Gia Đình Thích Vui Chơi", "url": "https://rootytrip.com/san-pham/tour-phu-quoc-3n2d-vinwonders-cap-treo/", "img": "https://rootytrip.com/wp-content/uploads/2024/07/chuong-trinh-3-tour-3n2d.jpg", "old": 0, "price": 5700000, "time": "", "items": ["Best Seller", "VinWonders", "Thủy cung Vinwonders", "Cáp treo Hòn Thơm & Buffet 70 món", "Tour Cano 3 Đảo", "Chụp hình SUP miễn phí"]}, {"name": "Tour Phú Quốc 3 Ngày 2 Đêm Nam & Bắc Đảo", "url": "https://rootytrip.com/san-pham/tour-phu-quoc-3n2d-nam-bac-dao/", "img": "https://rootytrip.com/wp-content/uploads/2026/08/sunset-town-tour-phu-quoc-3n2d-nam-bac-dao.jpg", "old": 0, "price": 3750000, "time": "", "items": ["CT7", "Nam Đảo – Bãi Sao/Bãi Khem", "Cáp treo Hòn Thơm", "Aquatopia & Exotica", "VinWonders Phú Quốc & Grand World", "Sunset Town"]}, {"name": "Tour Phú Quốc 3 Ngày 2 Đêm Trải Nghiệm Đảo Ngọc", "url": "https://rootytrip.com/san-pham/tour-phu-quoc-3n2d-trai-nghiem-dao-ngoc/", "img": "https://rootytrip.com/wp-content/uploads/2026/08/tour-phu-quoc-3n2d-trai-nghiem-dao-ngoc.jpg", "old": 0, "price": 4350000, "time": "", "items": ["CT8", "Nam Đảo – Bãi Sao/Bãi Khem", "Cano đảo – Lặn ngắm san hô", "Cáp treo Hòn Thơm – Aquatopia", "VinWonders & Grand World", "Sunset Town – Cầu Hôn"]}, {"name": "Tour Phú Quốc 3 Ngày 2 Đêm Biển Xanh & VinWonders", "url": "https://rootytrip.com/san-pham/tour-phu-quoc-3n2d-bien-xanh-vinwonders/", "img": "https://rootytrip.com/wp-content/uploads/2026/08/bai-khem-tour-phu-quoc-3n2d-bien-xanh-vinwonders.jpg", "old": 0, "price": 3500000, "time": "", "items": ["CT9", "Nam Đảo – Bãi Sao/Bãi Khem", "Cano đảo – Lặn ngắm san hô", "VinWonders & Grand World", "Sunset Town – VuiFest & Pháo hoa"]}, {"name": "Tour Phú Quốc 4N3Đ Hòn Thơm, VinWonders & Safari", "url": "https://rootytrip.com/san-pham/tour-phu-quoc-4n3d-hon-thom-vinwonders-safari/", "img": "https://rootytrip.com/wp-content/uploads/2026/08/khu-open-zoo-tour-phu-quoc-4n3d-hon-thom-vinwonders-safari.jpg", "old": 0, "price": 5815000, "time": "", "items": ["CT10", "Nam Đảo – Bãi Sao/Bãi Khem", "Cáp treo Hòn Thơm – Aquatopia", "VinWonders – Grand World", "Vinpearl Safari", "Sunset Town – VuiFest & Pháo hoa"]}, {"name": "Tour Phú Quốc 3N2Đ Cho Khách Nghỉ Dưỡng Tại Vinpearl", "url": "https://rootytrip.com/san-pham/tour-phu-quoc-3n2d-tron-goi-o-vin/", "img": "https://rootytrip.com/wp-content/uploads/2025/10/sac-mau-venice.jpg", "old": 0, "price": 5600000, "time": "", "items": ["Family", "VinWonders Phú Quốc", "Thủy cung hình rùa", "Safari vườn thú hoang dã", "Tour Cano 3 Đảo", "Grand World & Bảo tàng gấu"]}], "combo": [{"name": "Combo Phú Quốc 3N2Đ Tại Wyndham Garden Grand World 4★", "url": "https://rootytrip.com/san-pham/combo-phu-quoc-3n2d-4-sao-wyndham-graden/", "img": "https://rootytrip.com/wp-content/uploads/2026/03/safari-combo-3-ngay-2-dem.jpg", "old": 0, "price": 2700000, "time": "", "items": ["Tour mới mùa hè", "Khách sạn Wyndham Graden Grandworld", "Tour cano đi đảo", "Vinwonders Phú Quốc", "Safari Phú Quốc", "Vui chơi tự do"]}, {"name": "Combo Phú Quốc 3N2Đ Địa Trung Hải Ngắm Hoàng Hôn", "url": "https://rootytrip.com/san-pham/combo-phu-quoc-3n2d-tai-dia-trung-hai/", "img": "https://rootytrip.com/wp-content/uploads/2025/10/show-symphony-of-the-sea-1-tour-3n2d-ve-may-bay-khu-hoi.jpg", "old": 0, "price": 3999000, "time": "", "items": ["Tour mới mùa hè", "Vé cáp treo Hòn Thơm 2 chiều", "Ăn tối + vé show Symphony Of The Sea", "Cầu Hôn", "Tour cano 3 đảo"]}, {"name": "Combo Phú Quốc 4N3Đ Wyndham Garden Grand World Giá Tốt", "url": "https://rootytrip.com/san-pham/combo-phu-quoc-4n3d-o-wyndham-garden/", "img": "https://rootytrip.com/wp-content/uploads/2025/10/sunset-town-phu-quoc.jpg", "old": 0, "price": 5900000, "time": "", "items": ["Tour mới", "Địa Trung Hải", "Vinwonders", "Grand World Phú Quốc", "Cáp treo Hòn Thơm", "Tour 3 đảo Phú Quốc"]}, {"name": "Combo Vinpearl Phú Quốc 2N1Đ – Nghỉ Dưỡng 5 Sao, Ăn 3 Bữa Trọn Gói", "url": "https://rootytrip.com/san-pham/combo-vinpearl-phu-quoc-2n1d/", "img": "https://rootytrip.com/wp-content/uploads/2025/08/combo-vinpearl-phu-quoc-2n1d.jpg", "old": 0, "price": 2499000, "time": "", "items": ["Vinwonders Phú Quốc", "Grand World & Show sắc màu Vencie", "Thưởng thức Bún Quậy Kiến Xây", "Xe đón/tiễn 1 chiều"]}, {"name": "Du Lịch Phú Quốc 2N1Đ Tự Túc – Lịch Trình Chuẩn", "url": "https://rootytrip.com/san-pham/du-lich-phu-quoc-2-ngay-1-dem/", "img": "https://rootytrip.com/wp-content/uploads/2025/02/tour-du-lich-phu-quoc-2n1d-tu-tuc.jpg", "old": 2800000, "price": 1799000, "time": "", "items": ["Nửa tour nửa tự túc", "Khách sạn vị trí đẹp", "VinWonders - Grand World", "Địa Trung Hải - Cầu Hôn", "Giá siêu tiết kiệm"]}, {"name": "Du Lịch Phú Quốc 3 Ngày 2 Đêm Tự Túc 2026", "url": "https://rootytrip.com/san-pham/du-lich-phu-quoc-3-ngay-2-dem-tu-tuc-2025/", "img": "https://rootytrip.com/wp-content/uploads/2025/02/tour-du-lich-phu-quoc-3-ngay-2-dem-tu-tuc.jpg", "old": 3600000, "price": 2800000, "time": "", "items": ["HOT", "Nửa tour nửa tự túc", "Khách sạn vị trí đẹp", "VinWonders - Grand World", "Địa Trung Hải - Cầu Hôn", "Lặn ngắm san hô"]}], "tickets": [{"name": "Cáp treo Hòn Thơm khứ hồi", "url": "https://rootytrip.com/san-pham/ve-cap-treo-hon-thom/", "img": "https://rootytrip.com/wp-content/uploads/2026/12/cong-vien-nuoc-aquatopia-hon-thom-tren-cao.webp", "region": "📍 Nam đảo · 1/2 ngày", "cat": "Cáp treo & công viên nước", "perk": "Cáp treo 3 chuyến mỗi ngày, 15–30 phút mỗi chiều", "price": 850000}, {"name": "VinWonders Phú Quốc", "url": "https://rootytrip.com/san-pham/ve-vinwonders-phu-quoc/", "img": "https://rootytrip.com/wp-content/uploads/2026/12/toan-canh-vinwonders-phu-quoc.webp", "region": "📍 Bắc đảo · 1 ngày", "cat": "Công viên chủ đề", "perk": "Mở cửa 09:00–21:00, nhận khách đến 19:00", "price": 1050000}, {"name": "Vinpearl Safari Phú Quốc", "url": "https://rootytrip.com/san-pham/ve-vinpearl-safari-phu-quoc/", "img": "https://rootytrip.com/wp-content/uploads/2026/12/cong-vinpearl-safari-phu-quoc.webp", "region": "📍 Bắc đảo · 1/2 ngày", "cat": "Vườn thú bán hoang dã", "perk": "Hơn 150 loài động vật, đi xe bus vào khu thú", "price": 950000}, {"name": "Show Symphony of the Sea", "url": "https://rootytrip.com/san-pham/ve-symphony-of-the-sea/", "img": "https://rootytrip.com/wp-content/uploads/2026/12/show-symphony-of-the-sea-sunset-town.webp", "region": "📍 Nam đảo · Buổi tối", "cat": "Show pháo hoa trên biển", "perk": "Show chính 19:30–20:05 tại Sunset Town", "price": 700000}, {"name": "Grand World Phú Quốc", "url": "https://rootytrip.com/san-pham/ve-grand-world-phu-quoc/", "img": "https://rootytrip.com/wp-content/uploads/2026/12/nhac-nuoc-kenh-venice-grand-world-phu-quoc.webp", "region": "📍 Bắc đảo · 1/2 ngày", "cat": "Phố đêm & show thực cảnh", "perk": "Big show buổi tối 20:15–21:00", "price": 300000}, {"name": "Đi bộ dưới đáy biển Seawalker", "url": "https://rootytrip.com/san-pham/ve-di-bo-duoi-day-bien-seawalker/", "img": "https://rootytrip.com/wp-content/uploads/2026/12/san-ho-di-bo-duoi-day-bien-seawalker.webp", "region": "📍 Nam đảo · 1/2 ngày", "cat": "Đi bộ dưới đáy biển", "perk": "Đi bộ dưới biển 10–20 phút tuỳ gói", "price": 1250000}], "press": [{"title": "Khám phá Phú Quốc – Đảo ngọc thiên đường cùng Rooty Trip", "desc": "Đảo ngọc Phú Quốc của Việt Nam được rất nhiều du khách, cả trong nước và quốc tế ca ngợi là địa điểm checkin được yêu thích nhất hiện nay.", "url": "https://cafef.vn/kham-pha-phu-quoc-dao-ngoc-thien-duong-cung-rooty-trip-20191129172756299.chn", "img": "https://rootytrip.com/wp-content/uploads/2024/12/cano-scaled-1-e1734336902243.webp"}, {"title": "Du lịch Phú Quốc như người bản địa", "desc": "Với vẻ đẹp được thiên nhiên ưu ái, bãi cát trắng mịn, nước biển xanh ngát là đặc điểm dễ nhận thấy khi bạn đến với Phú Quốc. Chưa dừng lại ở đó, các tiện nghi nghỉ dưỡng cũng được đầu tư và nâng cấp để mang đến trải nghiệm thú vị nhất cho du khách.", "url": "https://dantri.com.vn/du-lich/du-lich-phu-quoc-nhu-nguoi-ban-dia-20200929174817677.htm?fbclid=IwAR1eLvTmXwzqpt7Py92QQ7iFFyKD-0AYHWJYkPwNGZ6cgf_xQe9Yoasb5TQ", "img": "https://rootytrip.com/wp-content/uploads/2022/10/anh-chup-sup-tour-3-dao-phu-quoc.jpg"}, {"title": "Vi vu Phú Quốc sành như người bản địa", "desc": "Với tour tham quan của Rooty Trip, bạn sẽ được cảm nhận một Phú Quốc mộc mạc, bình dị, không hào nhoáng và khó nắm bắt như nhiều người vẫn nghĩ.", "url": "https://zingnews.vn/vi-vu-phu-quoc-sanh-nhu-nguoi-ban-dia-post1136403.html?fbclid=IwAR1KiI7QtH-kfr3dga4nP4dgQL--9iCyRelXMbrXYO2MT-R1EajhhBe_RM8", "img": "https://rootytrip.com/wp-content/uploads/2024/12/swimming-e1734337272121.webp"}, {"title": "3 lưu ý khi lần đầu đi Phú Quốc", "desc": "Chọn phương tiện di chuyển, thời gian phù hợp và lên danh sách địa điểm cần đến là những lưu ý cho người lần đầu đi Phú Quốc.", "url": "https://vnexpress.net/3-luu-y-khi-lan-dau-di-phu-quoc-4137490.html?fbclid=IwAR31dxEe325adK8gd3H76hVQ653LKYHsM1yEfULp86j3X9UuLK9yQO2octo", "img": "https://rootytrip.com/wp-content/uploads/2022/10/lan-ngam-san-ho-tour-3-dao-phu-quoc.jpg"}, {"title": "Những điều cần biết cho người lần đầu đi Phú Quốc", "desc": "Mùa thu chạm ngõ, các điểm du lịch biển đảo trở nên hấp dẫn hơn bao giờ hết. Những điểm đến thu hút du khách bậc nhất hiện tại có thể kể đến như Vũng Tàu, Nha Trang, Phú Yên và đặc biệt là Phú Quốc đang chào đón lượng khách nội địa tăng chóng mặt từng ngày.", "url": "https://www.24h.com.vn/tin-tuc-du-lich/nhung-dieu-can-biet-cho-nguoi-lan-dau-di-phu-quoc-c682a1186473.html?fbclid=IwAR0zPoJ-a8wJiFp3LqE1jUn3zcwyQdUqdxHpV1mSCXyu3zQ-N7Kx1QHGCak", "img": "https://rootytrip.com/wp-content/uploads/2024/12/view.webp"}, {"title": "Rooty Trip Phú Quốc khai trương chi nhánh Cần Thơ", "desc": "Công ty Cổ phần Rooty Trip Phú Quốc vừa chính thức khai trương chi nhánh Cần Thơ tại 42 - 48 Phạm Ngọc Thạch, phường Cái Khế, quận Ninh Kiều vào ngày 07-01-2023.", "url": "https://baocantho.com.vn/rooty-trip-phu-quoc-khai-truong-chi-nhanh-can-tho-a155268.html", "img": "https://rootytrip.com/wp-content/uploads/2023/12/rooty-trip-can-tho.jpg"}, {"title": "Rooty Trip Phú Quốc - Mang Phú Quốc đến gần bạn", "desc": "Được ví như những hòn ngọc ẩn mình nằm trong vịnh Thái Lan với cảnh sắc thiên nhiên mê hoặc lòng người, những đảo nhỏ phía Nam thuộc quần đảo An Thới là điểm tham quan không thể bỏ qua khi đến Phú Quốc.", "url": "https://travelguide.org.vn/d2309/rooty-trip-phu-quoc--mang-phu-quoc-den-gan-ban.html", "img": "https://rootytrip.com/wp-content/uploads/2024/10/tou-3-dao-phu-quoc.jpg"}, {"title": "Du lịch Phú Quốc như người bản địa", "desc": "Không phải tự nhiên mà Phú Quốc trở thành điểm du lịch thu hút du khách bậc nhất Việt Nam nhiều năm trở lại đây. Với vẻ đẹp được thiên nhiên ưu ái, bãi cát trắng mịn, nước biển xanh ngắt là đặc điểm dễ dàng nhận thấy khi bạn đến với Phú Quốc.", "url": "https://kenh14.vn/du-lich-phu-quoc-nhu-nguoi-ban-dia-2020093013222326.chn", "img": "https://rootytrip.com/wp-content/uploads/2024/10/bien-phu-quoc.jpg"}], "press_logos": [{"img": "https://rootytrip.com/wp-content/uploads/2025/08/logo-cafef.png", "alt": "logo cafef"}, {"img": "https://rootytrip.com/wp-content/uploads/2025/08/logo-dan-chi.png", "alt": "logo dân chí"}, {"img": "https://rootytrip.com/wp-content/uploads/2025/08/logo-zing-new.png", "alt": "logo zing new"}, {"img": "https://rootytrip.com/wp-content/uploads/2025/08/logo-vnexpress.png", "alt": "logo vnexpress"}, {"img": "https://rootytrip.com/wp-content/uploads/2025/08/logo-24h.png", "alt": "logo 24h"}, {"img": "https://rootytrip.com/wp-content/uploads/2025/08/logo-can-tho.png", "alt": "logo cần thơ"}, {"img": "https://rootytrip.com/wp-content/uploads/2025/08/logo-du-lich-viet-nam.png", "alt": "du lịch việt nam"}, {"img": "https://rootytrip.com/wp-content/uploads/2025/08/logo-kenh-14.png", "alt": "logo kênh 14"}], "partners": [{"img": "https://rootytrip.com/wp-content/uploads/2022/11/logo-vietjet-300x83.png", "alt": "logo-vietjet"}, {"img": "https://rootytrip.com/wp-content/uploads/2022/11/logo-sun-300x171.png", "alt": "logo-sun"}, {"img": "https://rootytrip.com/wp-content/uploads/2022/11/logo-vinwonder-300x155.png", "alt": "logo-vinwonder"}, {"img": "https://rootytrip.com/wp-content/uploads/2022/11/logo-vin-300x170.png", "alt": "logo-vin"}, {"img": "https://rootytrip.com/wp-content/uploads/2022/11/logo-sol-e1736928782439.jpg", "alt": "logo-sol"}, {"img": "https://rootytrip.com/wp-content/uploads/2022/11/logo-sunset-e1736928804169.png", "alt": "logo-sunset"}], "blog": [{"title": "Khám Phá Đảo Thổ Châu – Quần Đảo Cực Tây Nam Việt Nam", "url": "https://rootytrip.com/tho-chau-phu-quoc/", "img": "https://rootytrip.com/wp-content/uploads/2026/01/toan-canh-tho-chau-662x416.jpg", "desc": "Đảo Thổ Châu (còn được viết là Thổ Chu) là quần đảo nằm cách Phú Quốc khoảng 100km về phía Tây Nam…” Nếu bạn đã quá quen với những điểm du lịch đông đúc ở Phú Quốc và muốn tìm một nơi thật sự hoang sơ để “đổi gió”, thì Thổ Châu Phú Quốc là…"}, {"title": "Bí ẩn Dinh Cậu: Sự tích và truyền thuyết linh thiêng nơi đảo Ngọc", "url": "https://rootytrip.com/truyen-thuyet-dinh-cau/", "img": "https://rootytrip.com/wp-content/uploads/2020/10/dinh-cau-phu-quoc-662x416.jpg", "desc": "Dù đã quá quen thuộc với danh xưng “thiên đường đảo ngọc”, nhưng có một địa điểm mà bất kỳ ai đặt chân đến Phú Quốc cũng không thể bỏ qua: Dinh Cậu (Miếu Dinh Cậu). Nằm sừng sững trên ghềnh đá với một miếu thờ cổ kính, Dinh Cậu Phú Quốc không chỉ là…"}, {"title": "Giá Thuê Xe Ô Tô Ở Phú Quốc Mới Nhất – Xe 7 đến 45 Chỗ", "url": "https://rootytrip.com/thue-xe-o-to-phu-quoc-gia-re/", "img": "https://rootytrip.com/wp-content/uploads/2025/09/thue-xe-o-to-phu-quoc-662x345.jpg", "desc": "Bạn đang tìm dịch vụ thuê xe ô tô Phú Quốc giá rẻ, uy tín và tiện lợi cho chuyến du lịch hay công tác? Rooty Trip chính là lựa chọn hàng đầu. Chúng tôi cung cấp đầy đủ các loại xe từ 7 chỗ, 16 chỗ, 29 chỗ đến 45 chỗ đời mới, phục…"}, {"title": "Bò Biển Phú Quốc – Khám Phá Truyền Thuyết Nàng Tiên Cá", "url": "https://rootytrip.com/truyen-thuyet-bo-bien-phu-quoc/", "img": "https://rootytrip.com/wp-content/uploads/2025/09/bo-bien-phu-quoc-662x416.jpg", "desc": "Bò biển (dugong), còn được gọi là cá cúi, là một loài thú biển có vú sống chủ yếu ở những vùng biển có thảm cỏ biển. Tại Việt Nam, Phú Quốc từng là một trong những khu vực ghi nhận sự hiện diện của bò biển, vì vậy loài vật này gắn khá chặt…"}, {"title": "Siêu Thị Ở Phú Quốc: Địa Chỉ Mua Sắm Tiện Lợi, Giá Hợp Lý", "url": "https://rootytrip.com/sieu-thi-o-phu-quoc/", "img": "https://rootytrip.com/wp-content/uploads/2025/08/sieu-thi-phu-quoc-662x416.jpg", "desc": "Du lịch đến đảo ngọc Phú Quốc, ngoài việc nghỉ dưỡng và khám phá cảnh đẹp, nhiều du khách cũng quan tâm đến việc mua sắm hàng hóa, nhu yếu phẩm, đặc sản địa phương hay đơn giản là những món đồ dùng cần thiết trong chuyến đi. Tại Phú Quốc, bạn hoàn toàn có…"}, {"title": "Một cô gái đi Phú Quốc 1 mình thì như thế nào?", "url": "https://rootytrip.com/du-lich-phu-quoc-1-minh/", "img": "https://rootytrip.com/wp-content/uploads/2025/05/du-lich-phu-quoc-1-minh-662x416.jpg", "desc": "Du lịch Phú Quốc 1 mình không chỉ là một chuyến đi, mà còn là cơ hội tuyệt vời để bạn tận hưởng sự tự do, sống chậm lại và khám phá chính mình giữa thiên nhiên hoang sơ của đảo ngọc. Nếu bạn đang băn khoăn không biết kinh nghiệm du lịch Phú Quốc…"}, {"title": "Đi Bộ Dưới Biển Phú Quốc Có Nguy Hiểm Không? Chuyên Gia Giải Đáp", "url": "https://rootytrip.com/di-bo-duoi-bien-phu-quoc-co-an-toan-khong/", "img": "https://rootytrip.com/wp-content/uploads/2025/05/di-bo-duoi-bien-phu-quoc-co-an-toan-khong-662x416.jpg", "desc": "Trong những năm gần đây, đi bộ dưới biển Phú Quốc hay còn gọi là Sea Walker đã trở thành một trong những hoạt động trải nghiệm biển đảo hot nhất tại Việt Nam. Với trải nghiệm độc đáo khi được “dạo bước” dưới đáy biển, ngắm nhìn san hô và đàn cá rực rỡ,…"}, {"title": "Du Lịch Phú Quốc Cho Nhóm Bạn Thân – Lịch Trình Vui Nhộn, Giá Siêu Tiết Kiệm", "url": "https://rootytrip.com/du-lich-phu-quoc-cho-nhom-ban-than/", "img": "https://rootytrip.com/wp-content/uploads/2025/05/du-lich-phu-quoc-cho-nhom-ban-than-662x416.jpg", "desc": "Phú Quốc – hòn đảo ngọc quyến rũ với những bãi biển xanh trong, cát trắng mịn và vô vàn trải nghiệm thú vị, luôn là điểm đến lý tưởng cho những chuyến đi đáng nhớ cùng hội bạn thân. Bạn đang lên kế hoạch cho một tour Phú Quốc cho nhóm bạn trẻ năng…"}, {"title": "Tour Phú Quốc Cho Người Lớn Tuổi – Nghỉ Dưỡng Trọn Gói, An Toàn", "url": "https://rootytrip.com/du-lich-phu-quoc-cho-nguoi-cao-tuoi/", "img": "https://rootytrip.com/wp-content/uploads/2025/05/du-lich-phu-quoc-cho-nguoi-cao-tuoi-662x416.webp", "desc": "Bạn đang tìm kiếm tour Phú Quốc cho người lớn tuổi với lịch trình nhẹ nhàng, dịch vụ chu đáo và không phải di chuyển quá nhiều? Rooty Trip mang đến những gợi ý tuyệt vời dành riêng cho ông bà, cha mẹ – những người cần một chuyến đi thư giãn, nghỉ dưỡng trọn…"}, {"title": "Bãi Vòng – Bãi Biển Đẹp Nhất Phú Quốc Mà Ít Ai Biết Tới!", "url": "https://rootytrip.com/kinh-nghiem-di-bai-vong-phu-quoc/", "img": "https://rootytrip.com/wp-content/uploads/2025/05/bai-vong-phu-quoc-662x416.jpg", "desc": "Nếu bạn đang tìm kiếm một nơi yên bình, hoang sơ để “trốn chạy” khỏi phố thị ồn ào? Bãi Vòng phù hợp cho những ai yêu thiên nhiên, thích khám phá và mong muốn tận hưởng trọn vẹn sự tĩnh lặng bên biển cả. Vậy chơi gì ở Bãi Vòng, kinh nghiệm đi Bãi…"}, {"title": "Du Lịch Nam Đảo Phú Quốc Có Gì Chơi? Gợi Ý Lịch Trình", "url": "https://rootytrip.com/kinh-nghiem-di-nam-dao-phu-quoc/", "img": "https://rootytrip.com/wp-content/uploads/2025/05/kinh-nghiem-di-nam-dao-phu-quoc-662x363.jpg", "desc": "Bạn đang ấp ủ một chuyến phiêu lưu khám phá vẻ đẹp mê hồn của Nam Đảo Phú Quốc? Nhưng đi như thế nào để có những trải nghiệm đáng nhớ. Để hành trình của bạn thêm phần trọn vẹn và suôn sẻ, hãy cùng Rooty Trip “bỏ túi” những kinh nghiệm đi Nam Đảo…"}, {"title": "Khám Phá Các Con Suối Đẹp Nhất Ở Phú Quốc", "url": "https://rootytrip.com/kham-pha-cac-suoi-dep-o-phu-quoc/", "img": "https://rootytrip.com/wp-content/uploads/2025/04/kham-pha-cac-suoi-dep-o-phu-quoc-662x416.jpg", "desc": "Suối Phú Quốc – Khi nhắc đến Phú Quốc, nhiều người thường nghĩ đến biển xanh, cát trắng hay những resort sang trọng ven biển. Nhưng ít ai biết rằng, ẩn sâu trong lòng đảo ngọc này là những con suối hoang sơ và thơ mộng, mang đến trải nghiệm hoàn toàn khác biệt cho…"}, {"title": "Khám Phá Bãi Thơm Trong 1 Ngày – Có Gì Chơi, Ăn Gì Ngon?", "url": "https://rootytrip.com/bai-thom-phu-quoc-co-gi-choi/", "img": "https://rootytrip.com/wp-content/uploads/2025/04/bai-thom-662x416.jpg", "desc": "Nếu bạn đang tìm kiếm một nơi yên tĩnh để “trốn phố” và hòa mình vào thiên nhiên thuần khiết, thì Bãi Thơm Phú Quốc chính là điểm đến lý tưởng. Không ồn ào, không xô bồ như các bãi biển nổi tiếng khác, Bãi Thơm mang một nét đẹp mộc mạc, tinh khôi –…"}, {"title": "Kinh Nghiệm Du Lịch Bãi Đất Đỏ Phú Quốc: Ăn Gì, Ở Đâu, Chơi Gì?", "url": "https://rootytrip.com/kinh-nghiem-di-bai-dat-do-phu-quoc/", "img": "https://rootytrip.com/wp-content/uploads/2025/04/bai-dat-do-phu-quoc-662x416.jpg", "desc": "Bãi Đất Đỏ một nơi bình dị nơi phía Nam Đảo Ngọc là một địa điểm lý tưởng dành cho những ai yêu thích thiên nhiên cảm nhận được cảm giác bình yên tuyệt đối sẽ cho bạn một hành trình khám đầy thú. Nếu bạn có một chuyến đi tại Phú Quốc thì bạn…"}, {"title": "Du Lịch Phú Quốc Lễ 30/4 – 1/5: Nên Đi Đâu, Né Đông Thế Nào?", "url": "https://rootytrip.com/30-thang-4-nen-di-du-lich-o-dau-phu-quoc/", "img": "https://rootytrip.com/wp-content/uploads/2025/04/30-thang-4-nen-di-dau-o-phu-quoc-662x416.jpg", "desc": "Bạn đang lên kế hoạch cho kỳ nghỉ lễ 30 tháng 4 – 1 tháng 5 tại “đảo ngọc” Phú Quốc và phân vân không biết 30 tháng 4 nên đi du lịch ở đâu Phú Quốc để có những trải nghiệm tuyệt vời nhất? Phú Quốc, với vẻ đẹp thiên nhiên hoang sơ, những…"}, {"title": "Review Căn Hộ Hillside Phú Quốc: Vị Trí, Giá Thuê, Tiện Ích", "url": "https://rootytrip.com/review-can-ho-hillside-dia-trung-hai/", "img": "https://rootytrip.com/wp-content/uploads/2025/04/can-ho-hillside-dia-trung-hai-phu-quoc-662x416.jpg", "desc": "Bạn đang tìm một nơi nghỉ dưỡng không chỉ đẹp, tiện nghi mà còn mang đến cảm xúc đậm chất châu Âu? Vậy thì hãy cùng khám phá review căn hộ Hillside Địa Trung Hải – một “thiên đường sống ảo” giữa đảo ngọc mà bạn không thể bỏ lỡ trong hành trình đến với…"}, {"title": "Review La Festa Phú Quốc – Nghỉ Dưỡng 5 Sao Tại Sunset Town", "url": "https://rootytrip.com/review-khach-san-la-festa-phu-quoc-co-gi-dac-biet/", "img": "https://rootytrip.com/wp-content/uploads/2025/04/review-khach-san-la-festa-phu-quoc-662x416.jpg", "desc": "Nếu bạn từng mơ về một kỳ nghỉ bên bờ biển Địa Trung Hải – nơi nắng vàng vắt óng trên từng ô cửa sổ pastel, nơi bước chân dẫn lối qua những con phố nhỏ lát đá, nơi mọi khoảnh khắc đều mang hơi thở nghệ thuật… thì bạn không cần phải bay đến…"}, {"title": "Bản đồ các khu VinWonders Phú Quốc – Cập nhật 2026", "url": "https://rootytrip.com/ban-do-cac-khu-vinwonders-phu-quoc/", "img": "https://rootytrip.com/wp-content/uploads/2025/04/ban-do-vinwonders-phu-quoc-662x416.jpg", "desc": "VinWonders Phú Quốc – công viên chủ đề lớn nhất Việt Nam, là điểm đến không thể bỏ qua khi bạn đến đảo ngọc. Với diện tích rộng lớn và hàng trăm trò chơi trải dài qua nhiều phân khu, bản đồ các phân khu VinWonders Phú Quốc chính là “trợ lý đắc lực” giúp…"}, {"title": "Lịch Diễn Show ONCE VinWonders Phú Quốc & Kinh Nghiệm Xem", "url": "https://rootytrip.com/lich-dien-show-once-vinwonders-phu-quoc/", "img": "https://rootytrip.com/wp-content/uploads/2025/04/show-once-phu-quoc-662x416.jpg", "desc": "Show Once Phú Quốc – siêu phẩm biểu diễn thực cảnh đa phương tiện tại VinWonders – đang là điểm nhấn không thể bỏ lỡ trong hành trình khám phá đảo ngọc. Với sự kết hợp hoàn hảo giữa công nghệ 3D mapping, hiệu ứng âm thanh – ánh sáng – nước hoành tráng và…"}, {"title": "Bảo Tàng Gấu Teddy Phú Quốc? Thiên Đường Check-in Tại Grand World", "url": "https://rootytrip.com/bao-tang-gau-teddy-phu-quoc-co-gi-hap-dan/", "img": "https://rootytrip.com/wp-content/uploads/2025/04/bao-tang-gau-teddy-phu-quoc-662x416.jpg", "desc": "Bảo Tàng Gấu Teddy Phú Quốc là điểm đến hấp dẫn tại đảo ngọc, mang đến trải nghiệm độc đáo cho du khách mọi lứa tuổi. Tọa lạc tại trung tâm Grand World Phú Quốc, bảo tàng không chỉ trưng bày hơn 500 chú gấu bông đa dạng mà còn kể câu chuyện phiêu lưu…"}, {"title": "VinHolidays Fiesta Phú Quốc – Khách sạn 3 sao tại Bãi Dài​", "url": "https://rootytrip.com/review-vinholidays-fiesta-phu-quoc/", "img": "https://rootytrip.com/wp-content/uploads/2025/04/vinholidays-fiesta-phu-quoc-662x416.jpg", "desc": "Nếu bạn đang tìm kiếm một kỳ nghỉ dưỡng thư giãn tại đảo ngọc Phú Quốc, VinHolidays Fiesta Phú Quốc sẽ là một lựa chọn hoàn hảo. Thuộc hệ thống Vinpearl, khu nghỉ dưỡng này mang đến trải nghiệm độc đáo với không gian hiện đại, dịch vụ chất lượng và vị trí vô cùng…"}, {"title": "Bánh Canh Chả Cá Phú Quốc – Món Ngon Nhất Định Phải Thử", "url": "https://rootytrip.com/banh-canh-cha-ca-phu-quoc/", "img": "https://rootytrip.com/wp-content/uploads/2025/02/banh-canh-cha-ca-phu-quoc-662x416.webp", "desc": "Nói về ẩm thực Phú Quốc thì sẽ nghe nhiều về bún quậy Phú Quốc, bún kèn Phú Quốc, nhưng còn một món không thể bỏ qua đó là bánh canh Phú Quốc, một trong những món ăn sáng mang hương vị của biển cả bởi hương vị đậm đà, mộc mạc. Cách để bắt…"}, {"title": "Khám Phá Nam Du 2 Ngày 1 Đêm – Lịch Trình Chi Tiết", "url": "https://rootytrip.com/lich-trinh-du-lich-nam-du/", "img": "https://rootytrip.com/wp-content/uploads/2025/03/dao-nam-du-phu-quoc-662x360.webp", "desc": "Bạn đã bao giờ mơ về một vùng biển xanh ngắt, những bãi cát trắng trải dài dưới hàng dừa rợp bóng, nơi những cơn sóng vỗ về từng góc nhỏ bình yên? Hãy đến với quần đảo Nam Du, viên ngọc ẩn mình giữa vùng biển Tây Nam của Tổ quốc, nơi sở hữu…"}, {"title": "Phà Đêm Phú Quốc Có Hoạt Động Không? Lịch Chạy Và Cách Đi?", "url": "https://rootytrip.com/pha-dem-phu-quoc/", "img": "https://rootytrip.com/wp-content/uploads/2025/02/pha-dem-phu-quoc-ha-tien-662x416.webp", "desc": "Bạn đang lên kế hoạch khám phá Phú Quốc – hòn đảo ngọc đẹp thứ hai thế giới? Với nhu cầu di chuyển ngày càng tăng, tuyến phà đêm Hà Tiên Phú Quốc vừa chính thức đi vào hoạt động từ ngày 20/2/2025, mang đến lựa chọn tiện lợi cho du khách và doanh nghiệp.…"}, {"title": "Santorini Hòn Thơm Phú Quốc: Vì Sao Đây Là Điểm Đến Hot Nhất Hiện Nay?", "url": "https://rootytrip.com/santorini-hon-thom-phu-quoc/", "img": "https://rootytrip.com/wp-content/uploads/2025/02/santorini-hon-thom-1-662x416.webp", "desc": "Phú Quốc – hòn đảo ngọc xinh đẹp của Việt Nam, không chỉ nổi tiếng với những bãi biển hoang sơ, làn nước trong xanh mà còn sở hữu nhiều khu nghỉ dưỡng đẳng cấp. Trong đó, Santorini Phú Quốc tại Hòn Thơm là một điểm đến không thể bỏ lỡ đối với những ai…"}, {"title": "Đừng Bỏ Lỡ Tiên Sơn Đỉnh Phú Quốc – Điểm Check-in Cho Dân Mê Xê Dịch!", "url": "https://rootytrip.com/tien-son-dinh-phu-quoc/", "img": "https://rootytrip.com/wp-content/uploads/2025/02/tien-son-dinh-662x416.webp", "desc": "Ẩn mình giữa vẻ đẹp hoang sơ của đảo ngọc, Tiên Sơn Đỉnh Phú Quốc là một trong những điểm đến lý tưởng dành cho những tín đồ đam mê chinh phục và khám phá thiên nhiên. Với độ cao ấn tượng, nơi đây không chỉ thách thức những bước chân ưa mạo hiểm mà…"}, {"title": "Du Lịch MICE Phú Quốc – 6 Địa Điểm Tổ Chức Sự Kiện Thành Công", "url": "https://rootytrip.com/du-lich-mice/", "img": "https://rootytrip.com/wp-content/uploads/2025/01/du-lich-mice-662x416.webp", "desc": "Bạn đã bao giờ nghe đến thuật ngữ “du lịch MICE“? Đây là một lĩnh vực đầy tiềm năng và đóng góp không nhỏ vào sự phát triển của ngành du lịch. Vậy MICE là gì và tại sao nó lại quan trọng? Hãy cùng Rooty Trip tìm hiểu trong bài viết này. MICE là…"}, {"title": "Khám Phá Dinh Bà Phú Quốc – Đền Thủy Long Thánh Mẫu Linh Thiêng", "url": "https://rootytrip.com/dinh-ba-phu-quoc/", "img": "https://rootytrip.com/wp-content/uploads/2025/01/dinh-ba-phu-quoc-662x416.webp", "desc": "Dinh Bà Phú Quốc là một trong những điểm tham quan văn hóa và tâm linh nổi bật trên đảo ngọc. Nơi đây thờ Thủy Long Thánh Mẫu, người được xem là vị thần bảo hộ cho vùng đất Phú Quốc và ngư dân địa phương. Với không gian yên bình, kiến trúc giản dị…"}, {"title": "Ngân hàng và cây ATM ở Phú Quốc: Hướng dẫn đầy đủ cho du khách", "url": "https://rootytrip.com/danh-sach-ngan-hang-va-atm-tai-phu-quoc/", "img": "https://rootytrip.com/wp-content/uploads/2024/12/amt-phu-quoc-662x416.jpg", "desc": "Phú Quốc là điểm đến du lịch nổi tiếng, thu hút lượng lớn du khách trong và ngoài nước. Để đáp ứng nhu cầu tài chính của người dân và du khách, các ngân hàng đã triển khai nhiều điểm giao dịch và máy ATM trên khắp hòn đảo. Việc nắm rõ vị trí các…"}, {"title": "Bắc đảo Phú Quốc có gì? Địa điểm vui chơi & lịch trình tham quan", "url": "https://rootytrip.com/choi-gi-o-bac-dao-phu-quoc/", "img": "https://rootytrip.com/wp-content/uploads/2024/12/choi-gi-o-bac-dao-phu-quoc-1-662x416.jpg", "desc": "Bắc đảo Phú Quốc là khu vực tập trung nhiều trải nghiệm khá khác nhau: từ VinWonders, Vinpearl Safari, Grand World đến Rạch Vẹm, Gành Dầu, Bãi Dài và Vườn quốc gia Phú Quốc. Vì các điểm nằm ở nhiều hướng và thời gian tham quan rất khác nhau, bạn không nên cố gắng đi…"}], "banners": [{"desk": "https://rootytrip.com/wp-content/uploads/2026/11/banner-cuoi-nam-ngang-moi-scaled.png", "mob": "https://rootytrip.com/wp-content/uploads/2026/10/banner-cuoi-nam.png", "url": ""}, {"desk": "https://rootytrip.com/wp-content/uploads/2026/07/banner-don-vi-tien-phong-tour-cano-3-dao-phu-quoc-desktop-optimized.webp", "mob": "https://rootytrip.com/wp-content/uploads/2026/09/banner-mobile-74224-1080.webp", "url": "https://rootytrip.com/san-pham/tour-cano-3-dao-phu-quoc/"}, {"desk": "https://rootytrip.com/wp-content/uploads/2026/09/banner-tour-phu-quoc-1-ngay-desktop-1920.webp", "mob": "https://rootytrip.com/wp-content/uploads/2026/09/banner-mobile-74192-1080.webp", "url": "https://rootytrip.com/tour-phu-quoc-trong-ngay/"}, {"desk": "https://rootytrip.com/wp-content/uploads/2026/07/banner-tour-tron-goi-phu-quoc-desktop-optimized.webp", "mob": "https://rootytrip.com/wp-content/uploads/2026/09/banner-mobile-74229-1080.webp", "url": "https://rootytrip.com/tour-phu-quoc-tron-goi/"}, {"desk": "https://rootytrip.com/wp-content/uploads/2026/09/banner-tour-gia-dinh-desktop-1920.webp", "mob": "https://rootytrip.com/wp-content/uploads/2026/09/banner-mobile-74212-1080.webp", "url": "https://rootytrip.com/san-pham/tour-phu-quoc-4-ngay-3-dem-vinpearl/"}], "usp": [{"icon": "https://rootytrip.com/wp-content/uploads/2024/04/as-icon-1-e1734336726395.png", "title": "Hoàn hủy miễn phí", "sub": "an tâm đặt tour"}, {"icon": "https://rootytrip.com/wp-content/uploads/2024/04/as-icon-2-e1734336747974.png", "title": "Dịch vụ xuất sắc", "sub": "phục vụ 7500+ khách mỗi tháng"}, {"icon": "https://rootytrip.com/wp-content/uploads/2024/04/as-icon-3-e1734336768995.png", "title": "Trải nghiệm sâu sắc", "sub": "văn hóa, con người Phú Quốc"}, {"icon": "https://rootytrip.com/wp-content/uploads/2022/08/icon-uu-dai-qua-tang-4-01.svg", "title": "Quà tặng trải nghiệm", "sub": "những khoảnh khắc đáng nhớ tại Phú Quốc"}], "intro": "Qua hơn 8 năm hoạt động, là công ty có trụ sở chính tại Phú Quốc cùng đội ngũ nhân viên là những người am hiểu du lịch địa phương, cũng như đội ngũ HDV giàu trải nghiệm, nhiệt tình, tận tâm với khách hàng. Rooty Trip tự tin có đủ kinh nghiệm và năng lực để phục vụ khách hàng một cách tốt nhất.", "reviews": ["https://rootytrip.com/wp-content/uploads/2025/03/danh-gia-khach-hang-6.webp", "https://rootytrip.com/wp-content/uploads/2025/03/danh-gia-khach-hang-7.webp", "https://rootytrip.com/wp-content/uploads/2025/03/danh-gia-khach-hang-8.webp", "https://rootytrip.com/wp-content/uploads/2025/03/danh-gia-khach-hang-9.webp", "https://rootytrip.com/wp-content/uploads/2025/03/danh-gia-khach-hang-10.webp", "https://rootytrip.com/wp-content/uploads/2025/03/danh-gia-khach-hang-12.webp", "https://rootytrip.com/wp-content/uploads/2025/03/danh-gia-khach-hang-13.webp", "https://rootytrip.com/wp-content/uploads/2025/03/danh-gia-khach-hang-15.webp"], "places": [{"img": "https://rootytrip.com/wp-content/uploads/2026/06/vinwonder-phu-quoc.jpg", "title": "Show Once Vinwonders"}, {"img": "https://rootytrip.com/wp-content/uploads/2026/06/vinpearl-safari-phu-quoc.jpg", "title": "Safari Phú Quốc"}, {"img": "https://rootytrip.com/wp-content/uploads/2023/02/sup-photoshoot-may-rut-ngoai-island.jpg", "title": "Chụp SUP Hòn Móng Tay"}, {"img": "https://rootytrip.com/wp-content/uploads/2026/06/dia-trung-hai-phu-quoc.jpg", "title": "Sunset Town (Địa Trung Hải Phú Quốc)"}, {"img": "https://rootytrip.com/wp-content/uploads/2026/06/grand-world-phu-quoc.jpg", "title": "Grand World Phú Quốc"}, {"img": "https://rootytrip.com/wp-content/uploads/2026/06/bai-khem-phu-quoc.jpg", "title": "Bãi Khem Phú Quốc"}], "team": [{"img": "https://rootytrip.com/wp-content/uploads/2026/05/hdv-phuc-rooty-trip-phu-quoc.png", "title": "Đội ngũ HDV", "desc": "Đội ngũ hướng dẫn viên địa phương nhiệt tình và vui tính sẽ cho quý khách những trải nghiệm đáng nhớ về Phú Quốc và con người nơi đây"}, {"img": "https://rootytrip.com/wp-content/uploads/2025/10/a-tien-media-4.png", "title": "Đội ngũ Media", "desc": "Đội ngũ phó nháy \"yêu cái đẹp\" giúp lưu giữ những kỷ niệm, khoảnh khắc của bạn cùng gia đình, bạn bè tại Phú Quốc"}, {"img": "https://rootytrip.com/wp-content/uploads/2026/05/huyen-sales-rootytrip-phu-quoc.png", "title": "Đội ngũ Tư vấn", "desc": "Bộ phận tư vấn viên, sales của Rooty am hiểu về địa phương hỗ trợ tư vấn lịch trình, kinh nghiệm du lịch Phú Quốc một cách tốt nhất"}], "partners_text": "Là đối tác của hơn 100 khách sạn, resort từ 3 sao đến 5 sao tại Phú Quốc. Và là đại lý cấp 1 của VietJet Air, của Vinpearl và Sun World Phú Quốc.", "day_all": [{"name": "Tour 3 Đảo Phú Quốc – Khám Phá Đảo Đẹp Như Maldives", "url": "https://rootytrip.com/san-pham/tour-cano-3-dao-phu-quoc/", "img": "https://rootytrip.com/wp-content/uploads/2026/07/tour-3-dao-optimized.webp", "old": 800000, "price": 700000, "time": "07:30AM-04:00PM", "items": ["Hòn Mây Rút Ngoài/Hòn Mây Rút Trong", "Hòn Móng Tay", "Hòn Gầm Ghì/Hòn Rỏi", "Công viên san hô", "Miễn phí chụp hình & Flycam", "Ăn trưa 8 món trên đảo"]}, {"name": "Tour 4 đảo Phú Quốc và cáp treo Hòn Thơm 1 ngày", "url": "https://rootytrip.com/san-pham/tour-cano-4-dao-cap-treo-1-ngay/", "img": "https://rootytrip.com/wp-content/uploads/2026/04/tour-dao-cap-treo-hon-thom.jpg", "old": 1550000, "price": 1450000, "time": "7:30AM-06:30PM", "items": ["Cano 3 đảo đẹp nhất", "Lặn san hô siêu đẹp", "Aquatopia không giới hạn", "Buffet Hòn Thơm", "Cáp treo vượt biển", "Check-in Cầu Hôn"]}, {"name": "Tour Symphony of the Sea Phú Quốc – Trải Nghiệm Chiều Tối", "url": "https://rootytrip.com/san-pham/tour-nam-dao-symphony-of-the-sea/", "img": "https://rootytrip.com/wp-content/uploads/2026/07/tour-nam-dao-symphony-of-the-sea-1-optimized.webp", "old": 0, "price": 1310000, "time": "02:00PM-10:30PM", "items": ["Symphony Of The Sea", "Bãi Khem", "Cầu Hôn", "Ngắm pháo hoa tại Sunset Town", "Chợ đêm VuiFest", "Ăn tối nhà hàng địa phương"]}, {"name": "Tour Rạch Vẹm khám phá Bắc đảo Phú Quốc 1 ngày", "url": "https://rootytrip.com/san-pham/tour-rach-vem-kham-pha-bac-dao-phu-quoc/", "img": "https://rootytrip.com/wp-content/uploads/2023/03/tour-rach-vem-phu-quoc-tour-trong-ngay.jpg", "old": 1000000, "price": 950000, "time": "8:40AM-06:30PM", "items": ["Làng chài Rạch Vẹm", "Mũi Hàm Rồng - Vương Quốc Sao Biển", "Tắm biển & chụp hình vs sao biển", "Ăn trưa nhà bè giữa biển", "Chèo thuyền Kayak/ Thuyền thúng Cửa Cạn", "Tham quan Grand World"]}, {"name": "Tour VinWonders Phú Quốc 1 Ngày Trọn Gói", "url": "https://rootytrip.com/san-pham/tour-vinwonders-phu-quoc/", "img": "https://rootytrip.com/wp-content/uploads/2024/08/tour-vinwonders-phu-quoc.jpg", "old": 1800000, "price": 1760000, "time": "8:00AM-6:45PM", "items": ["VinWonders", "Xe đưa đón & HDV", "Show tiên cá", "Thủy cung & công viên nước"]}, {"name": "Tour Safari – VinWonders Phú Quốc 1 Ngày", "url": "https://rootytrip.com/san-pham/tour-safari-vinwonders-phu-quoc/", "img": "https://rootytrip.com/wp-content/uploads/2023/03/tour-vinwonder-phu-quoc-tour-trong-ngay.jpg", "old": 2200000, "price": 2150000, "time": "8:00AM-6:45PM", "items": ["VinWonders", "Safari", "Bữa trưa Buffet tại Vinwonders", "Xe đưa đón & HDV", "Show tiên cá", "Show xiếc chim"]}, {"name": "Tour Cáp treo Hòn Thơm Phú Quốc 1 ngày", "url": "https://rootytrip.com/san-pham/tour-cap-treo-hon-thom-phu-quoc/", "img": "https://rootytrip.com/wp-content/uploads/2024/08/tour-cap-treo-hon-thom-2-chieu.jpg", "old": 1420000, "price": 1320000, "time": "8:00AM-05:00PM", "items": ["Cáp treo 2 chiều", "Công viên nước Aquatopia", "Công viên chủ đề Exotica", "Buffet 70 món tại nhà hàng", "Cầu Hôn"]}, {"name": "Tour Tàu Gỗ Phú Quốc Khám Phá Biển Nam Đảo", "url": "https://rootytrip.com/san-pham/tour-tau-go-phu-quoc-1-ngay/", "img": "https://rootytrip.com/wp-content/uploads/2026/07/tour-tau-go-phu-quoc-1-ngay.jpg", "old": 0, "price": 700000, "time": "08:30AM-03:00PM", "items": ["Bãi Khem/Cảng Vịnh Đầm", "Giếng Tiên/Mũi Ông Đội", "Tắm biển và lặn ngắm san hô", "Trải nghiệm câu cá trên biển", "Miễn phí chụp ảnh bằng máy cơ", "Thưởng thức bữa trưa hải sản trên tàu"]}, {"name": "Tour Nam đảo Phú Quốc 1 ngày – Tham quan 6 điểm nổi tiếng", "url": "https://rootytrip.com/san-pham/tour-nam-dao-phu-quoc-1-ngay/", "img": "https://rootytrip.com/wp-content/uploads/2023/03/tour-nam-dao-tham-quan-6-diem-tour-trong-ngay.jpg", "old": 1020000, "price": 970000, "time": "9:30AM-7:30PM", "items": ["Thị trấn Hoàng Hôn", "Nhà tù Phú Quốc", "Nhà thùng nước mắm", "Bãi Sao", "Chùa Hộ Quốc", "Cầu Hôn (Kiss Bridge)"]}, {"name": "Tour Kiss Of The Sea Phú Quốc – Trải Nghiệm Cầu Hôn & Sunset Town", "url": "https://rootytrip.com/san-pham/tour-kiss-of-the-sea/", "img": "https://rootytrip.com/wp-content/uploads/2024/01/tour-kiss-of-the-sea-phu-quoc.jpg", "old": 1425000, "price": 1375000, "time": "14:30PM-22:30PM", "items": []}, {"name": "Tour Grand World Phú Quốc 1 ngày – Full vé, full xe, không phát sinh", "url": "https://rootytrip.com/san-pham/tour-grand-world-phu-quoc/", "img": "https://rootytrip.com/wp-content/uploads/2022/10/tour-grand-world-phu-quoc.jpg", "old": 0, "price": 0, "time": "15:00PM-22:00PM", "items": ["Liên hệ"]}], "tron_goi": {"tours": [{"url": "https://rootytrip.com/san-pham/tour-phu-quoc-3n2d-vinwonders-cap-treo/", "slug": "tour-phu-quoc-3n2d-vinwonders-cap-treo", "name": "Tour Phú Quốc 3N2Đ Cho Gia Đình Thích Vui Chơi", "price": 5700000, "old": 0, "tag": "Best Seller", "items": ["VinWonders", "Thủy cung Vinwonders", "Cáp treo Hòn Thơm & Buffet 70 món", "Tour Cano 3 Đảo", "Chụp hình SUP miễn phí", "Grand World & Show sắc màu Vencie", "KS Vin + Địa Trung Hải"], "imgs": ["https://rootytrip.com/wp-content/uploads/2023/09/hon-thom-dia-diem-check-in-phu-quoc.webp", "https://rootytrip.com/wp-content/uploads/2023/09/ga-an-thoi-dia-diem-check-in-phu-quoc.webp", "https://rootytrip.com/wp-content/uploads/2023/09/dia-trung-hai-dia-diem-check-in-phu-quoc.webp", "https://rootytrip.com/wp-content/uploads/2023/10/thoi-gian.jpg", "https://rootytrip.com/wp-content/uploads/2023/10/tien.jpg", "https://rootytrip.com/wp-content/uploads/2023/09/phu-quoc-3n2d-tour-package-for-first-time-islanders-2.webp", "https://rootytrip.com/wp-content/uploads/2025/08/moc-xa-thinh-no-tour-3n2d-ve-tau-khu-hoi-rach-gia-phu-quoc.jpg", "https://rootytrip.com/wp-content/uploads/2025/08/show-sac-mau-venice-tour-3n2d-ve-tau-khu-hoi-rach-gia-phu-quoc.jpg"], "days": [{"title": "Ngày 1:", "lines": ["Đón sân bay/bến tàu + VinWonders + Grand World", "Khách sạn: VinHolidays Fiesta", "Ăn uống: Trưa + Tối", "Lịch trình chi tiết ngày 1:", "– Đón tại sân bay hoặc bến tàu.", "– Di chuyển đến VinWonders Phú Quốc, vui chơi không giới hạn tại 6 phân khu và 12 chủ đề thú vị như:", "Cung Điện Hải Vương: Thủy cung hình rùa lớn nhất Việt Nam, xem show Chuyện Tình Tiên Cá hấp dẫn", "Thế giới lốc xoáy: Trải nghiệm các đường trượt đầy thử thách", "Đại lộ châu Âu: Check-in cung đường tựa Disneyland thu nhỏ tại Phú Quốc", "Khu làng bí mật: Nhập vai thổ dân Viking chinh phục thử thách tại Ngôi làng chiến binh và Thử thách thần sấm", "Thế giới diệu kỳ: Khám phá Ốc đảo bí ẩn, Vương quốc kỳ thú, Khu rừng huyền bí,…", "Thế giới phiêu lưu: Du ngoạn ở khu rừng già Nam Mỹ, vùng đất Hy Lạp cổ đại,…", "– Dùng bữa trưa buffet tại nhà hàng VinWonders.", "– Xe đưa về khách sạn VinHolidays Fiesta nghỉ ngơi, sử dụng không giới hạn hồ bơi và các tiện ích miễn phí trong khách sạn.", "– Buổi tối xe đón đi tham quan Grand World – Thành phố không ngủ được mệnh danh là nước Ý thu nhỏ tại Phú Quốc:", "Ăn tối tại nhà hàng", "Xem nhạc nước Sắc Màu Venice", "– Xe đưa về khách sạn nghỉ ngơi, kết thúc ngày 1."]}, {"title": "Ngày 2", "lines": ["Tour Cano 3 Đảo + Thị Trấn Hoàng Hôn", "Khách sạn: Khu Địa Trung Hải", "Ăn uống: Sáng + Trưa + Tối", "Lịch trình chi tiết ngày 2:", "– Dùng bữa sáng và làm thủ tục check-out khách sạn.", "– Xe đón xuống cảng, lên cano tham gia Tour Cano 3 Đảo Nam Phú Quốc:", "Hòn Mây Rút: Tắm biển, chụp hình và quay flycam, ăn trưa menu 8 món hải sản", "Hòn Móng Tay: Tự do vui chơi, hưởng ngoạn vẻ đẹp thiên nhiên biển đảo", "Hòn Gầm Ghì: Lặn ngắm san hô tự nhiên", "– Buổi chiều trở về bờ, xe đưa bạn đến khách sạn ở khu Địa Trung Hải nghỉ ngơi.", "– Tự do tham quan Thị Trấn Hoàng Hôn và check-in Cầu Hôn với vé đã được tặng kèm trong tour.", "– Buổi tối xe đón đi ăn tối tại nhà hàng.", "– Tự do khám phá Chợ Đêm VUIFest, xem pháo hoa bên bãi biển và về khách sạn nghỉ ngơi, kết thúc ngày 2."]}, {"title": "Ngày 3", "lines": ["Cáp treo Hòn Thơm 2 chiều + Công viên nước", "Ăn uống: Sáng + Buffet trưa", "Tiễn bay/bến tàu", "Lịch trình chi tiết ngày 3:", "– Dùng bữa sáng và làm thủ tục check-out khách sạn.", "– Xe đón đến Nhà ga Ánh Dương.", "– Lên cabin và ngắm toàn cảnh quần đảo An Thới từ cáp treo Hòn Thơm – Hệ thống cáp treo 3 dây vượt biển dài nhất thế giới.", "– Đến Hòn Thơm vui chơi công viên nước Aquatopia hiện đại hàng đầu châu Á và công viên chủ đề Exotica.", "– Bữa trưa thưởng thức buffet tại nhà hàng ngay trên Hòn Thơm.", "– Lên cáp treo về lại Nhà ga Ánh Dương.", "Xe tiễn ra sân bay/bến tàu và kết thúc chuyến đi.", "Lưu ý: Lịch trình có thể thay đổi tùy vào điều kiện thời tiết để đảm bảo trải nghiệm tốt nhất cho bạn."]}], "code": "", "tiers": []}, {"url": "https://rootytrip.com/san-pham/tour-phu-quoc-3n2d-nam-bac-dao/", "slug": "tour-phu-quoc-3n2d-nam-bac-dao", "name": "Tour Phú Quốc 3 Ngày 2 Đêm Nam & Bắc Đảo", "price": 3750000, "old": 0, "tag": "CT7", "items": ["Nam Đảo – Bãi Sao/Bãi Khem", "Cáp treo Hòn Thơm", "Aquatopia & Exotica", "VinWonders Phú Quốc & Grand World", "Sunset Town"], "imgs": ["https://rootytrip.com/wp-content/uploads/2026/08/thap-but-chi-tour-phu-quoc-3n2d-nam-bac-dao.jpg", "https://rootytrip.com/wp-content/uploads/2026/08/grand-world-tour-phu-quoc-3n2d-nam-bac-dao.jpg", "https://rootytrip.com/wp-content/uploads/2026/08/bai-sao-tour-phu-quoc-3n2d-nam-bac-dao.jpg", "https://rootytrip.com/wp-content/uploads/2026/08/aquatopia-tour-phu-quoc-3n2d-nam-bac-dao.jpg", "https://rootytrip.com/wp-content/uploads/2026/08/thi-tran-hoang-hon-tour-phu-quoc-3n2d-nam-bac-dao.jpg", "https://rootytrip.com/wp-content/uploads/2026/08/show-sac-mau-venice-tour-phu-quoc-3n2d-nam-bac-dao-scaled.jpg", "https://rootytrip.com/wp-content/uploads/2026/08/bai-khem-tour-phu-quoc-3n2d-nam-bac-dao.jpg", "https://rootytrip.com/wp-content/uploads/2026/08/cau-hon-tour-phu-quoc-3n2d-nam-bac-dao.jpg"], "days": [{"title": "Ngày 1: Đón khách – Khám phá Nam Đảo (Ăn trưa, ăn tối)", "lines": ["Đón Quý khách tại sân bay hoặc bến tàu.", "Tham quan:", "Vườn Sim", "Vườn Tiêu", "Cơ sở nuôi cấy Ngọc Trai Ngọc Hiền", "Tiếp tục đến Bãi Sao hoặc Bãi Khem (tùy điều kiện thời tiết) để tắm biển và thư giãn.", "Buổi trưa dùng bữa tại nhà hàng.", "Chiều nhận phòng khách sạn khu vực Nam Đảo.", "Tiếp tục tham quan Sunset Town , tự do check-in những công trình mang phong cách Địa Trung Hải.", "Buổi tối dùng bữa tại nhà hàng.", "Sau bữa tối, Quý khách tự do:", "Khám phá chợ đêm VuiFest.", "Xem pháo hoa tại quảng trường biển (21:30).", "Nghỉ đêm tại Nam Đảo."]}, {"title": "Ngày 2: Nam Đảo – Hòn Thơm – Bắc Đảo (Ăn sáng, ăn trưa)", "lines": ["Dùng bữa sáng tại khách sạn.", "Làm thủ tục trả phòng.", "Xe đưa Quý khách đến ga cáp treo.", "Khám phá Hòn Thơm :", "Trải nghiệm cáp treo vượt biển.", "Vui chơi Công viên nước Aquatopia.", "Khám phá Công viên chủ đề Exotica.", "Buổi trưa thưởng thức buffet tại Hòn Thơm.", "Chiều tiếp tục vui chơi, tắm biển.", "Sau đó quay về Sunset Town.", "Check-in Cầu Hôn (Kiss Bridge) .", "Xe đưa đoàn về khách sạn khu vực Bắc Đảo nhận phòng.", "Buổi tối tự do khám phá Grand World Phú Quốc ."]}, {"title": "Ngày 3: VinWonders – Tiễn sân bay (Ăn sáng, ăn trưa)", "lines": ["Dùng bữa sáng tại khách sạn.", "Xe đưa đoàn đến VinWonders Phú Quốc .", "Tự do khám phá:", "Công viên chủ đề.", "Khu trò chơi cảm giác mạnh.", "Công viên nước.", "Cung điện Hải Vương.", "Show Nàng Tiên Cá.", "Buổi trưa dùng buffet tại VinWonders.", "Đến giờ hẹn, xe đưa đoàn ra sân bay, kết thúc chương trình."]}, {"title": "Chính sách trẻ em", "lines": ["Dưới 4 tuổi: Miễn phí, ngủ chung giường với bố mẹ, gia đình tự túc các chi phí phát sinh (nếu có).", "Từ 4 đến dưới 10 tuổi: Tính 75% giá vé người lớn , được sử dụng đầy đủ dịch vụ theo chương trình và ngủ chung giường với bố mẹ.", "Từ 10 tuổi trở lên: Tính 100% giá vé người lớn , áp dụng đầy đủ các dịch vụ như người lớn."]}], "code": "CT7", "tiers": [4050000, 3950000, 3850000, 3750000]}, {"url": "https://rootytrip.com/san-pham/tour-phu-quoc-3n2d-trai-nghiem-dao-ngoc/", "slug": "tour-phu-quoc-3n2d-trai-nghiem-dao-ngoc", "name": "Tour Phú Quốc 3 Ngày 2 Đêm Trải Nghiệm Đảo Ngọc", "price": 4350000, "old": 0, "tag": "CT8", "items": ["Nam Đảo – Bãi Sao/Bãi Khem", "Cano đảo – Lặn ngắm san hô", "Cáp treo Hòn Thơm – Aquatopia", "VinWonders & Grand World", "Sunset Town – Cầu Hôn"], "imgs": ["https://rootytrip.com/wp-content/uploads/2026/08/sunset-town-tour-phu-quoc-3n2d-trai-nghiem-dao-ngoc.jpg", "https://rootytrip.com/wp-content/uploads/2026/08/toan-canh-bai-sao-tour-phu-quoc-3n2d-trai-nghiem-dao-ngoc.jpg", "https://rootytrip.com/wp-content/uploads/2026/08/aquatopia-tour-phu-quoc-3n2d-trai-nghiem-dao-ngoc.jpg", "https://rootytrip.com/wp-content/uploads/2026/08/hon-thom-tour-phu-quoc-3n2d-trai-nghiem-dao-ngoc.jpg", "https://rootytrip.com/wp-content/uploads/2026/08/vuon-sim-tour-phu-quoc-3n2d-trai-nghiem-dao-ngoc.jpg", "https://rootytrip.com/wp-content/uploads/2026/08/thi-tran-hoang-hon-tour-phu-quoc-3n2d-trai-nghiem-dao-ngoc.jpg", "https://rootytrip.com/wp-content/uploads/2026/08/moc-xa-thinh-no-tour-phu-quoc-3n2d-trai-nghiem-dao-ngoc.jpg", "https://rootytrip.com/wp-content/uploads/2026/08/show-tien-ca-vinwonders-tour-phu-quoc-3n2d-trai-nghiem-dao-ngoc.jpg"], "days": [{"title": "Ngày 1: Đón khách – Khám phá Nam Đảo (Ăn trưa, ăn tối)", "lines": ["Quý khách được đón tại sân bay hoặc bến tàu Phú Quốc , bắt đầu hành trình khám phá đảo ngọc.", "Điểm tham quan đầu tiên là Vườn Sim và Vườn Tiêu Phú Quốc , nơi Quý khách tìm hiểu quy trình sản xuất rượu sim, hồ tiêu đặc sản và mua quà lưu niệm địa phương.", "Tiếp tục hành trình đến Bãi Sao hoặc Bãi Khem (tùy điều kiện thời tiết) – hai bãi biển nổi tiếng với cát trắng mịn và làn nước trong xanh, tự do tắm biển, thư giãn và chụp ảnh.", "12:00: Dùng bữa trưa tại nhà hàng.", "14:00: Nhận phòng khách sạn khu vực Nam Đảo , nghỉ ngơi.", "17:00: Tham quan Sunset Town (Thị trấn Hoàng Hôn) – điểm check-in nổi tiếng với kiến trúc Địa Trung Hải độc đáo.", "18:00: Dùng bữa tối tại nhà hàng.", "Buổi tối, Quý khách tự do khám phá:", "Dạo chơi Chợ đêm VuiFest .", "Thưởng thức các chương trình biểu diễn đường phố.", "21:30: Chiêm ngưỡng màn trình diễn pháo hoa rực rỡ tại Quảng trường Biển.", "Nghỉ đêm tại khách sạn khu vực Nam Đảo."]}, {"title": "Ngày 2: Cano Đảo – Hòn Thơm – Grand World (Ăn sáng, ăn trưa)", "lines": ["Quý khách dùng bữa sáng tại khách sạn và làm thủ tục trả phòng.", "08:45: Xe đưa đoàn đến cảng, ghé tham quan Trung tâm Trưng bày Ngọc Trai , tìm hiểu quy trình nuôi cấy ngọc trai Phú Quốc.", "Sau đó lên cano cao tốc bắt đầu hành trình khám phá những hòn đảo đẹp nhất Nam Phú Quốc.", "Những trải nghiệm nổi bật:", "Công viên San Hô", "Tự do lặn ngắm san hô.", "Trải nghiệm đi bộ dưới đáy biển (Seawalker – chi phí tự túc).", "Hòn Mây Rút Trong hoặc Hòn Móng Tay", "Tắm biển.", "Nghỉ ngơi trên bãi cát trắng.", "Chụp ảnh với khung cảnh biển tuyệt đẹp.", "Miễn phí quay Flycam (theo điều kiện thời tiết).", "Hòn Dừa / Hòn Rỏi / Bãi Nồm", "Lặn ngắm san hô tự nhiên.", "Khám phá hệ sinh thái biển đa dạng.", "12:00 | Hòn Thơm", "Cano đưa đoàn đến Hòn Thơm .", "Quý khách:", "Thưởng thức buffet tại Nhà hàng Mango .", "Vui chơi không giới hạn tại Công viên nước Aquatopia .", "Trải nghiệm các trò chơi nổi tiếng tại Công viên chủ đề Exotica như: Mộc Xà Thịnh Nộ", "Mắt Đại Bàng", "Và nhiều trò chơi hấp dẫn khác.", "Check-in bãi biển Hòn Thơm.", "16:00", "Trải nghiệm cáp treo Hòn Thơm – tuyến cáp treo vượt biển dài hàng đầu thế giới với khung cảnh biển đảo tuyệt đẹp.", "Sau đó:", "Check-in Cầu Hôn (Kiss Bridge) .", "Xe đưa Quý khách về khách sạn.", "Buổi tối:", "Tự túc dùng bữa tối.", "Tự do khám phá Grand World – Thành phố không ngủ , thưởng thức ẩm thực, mua sắm và các hoạt động giải trí về đêm."]}, {"title": "Ngày 3: Khám phá VinWonders – Tiễn sân bay (Ăn sáng, ăn trưa)", "lines": ["Quý khách dùng bữa sáng tại khách sạn.", "09:30: Xe đưa đoàn đến VinWonders Phú Quốc – công viên chủ đề lớn hàng đầu Việt Nam.", "Tự do khám phá các phân khu hấp dẫn:", "Công viên chủ đề.", "Khu trò chơi cảm giác mạnh.", "Công viên nước.", "Cung điện Hải Vương.", "Thủy cung khổng lồ.", "Các show biểu diễn đặc sắc (theo lịch hoạt động của VinWonders).", "12:00: Thưởng thức buffet tại nhà hàng trong khu vui chơi.", "Sau bữa trưa, Quý khách tiếp tục vui chơi hoặc mua sắm cho đến giờ hẹn.", "Xe đưa Quý khách ra sân bay hoặc bến tàu , kết thúc hành trình Tour Phú Quốc 3 ngày 2 đêm Nam & Bắc Đảo , hẹn gặp lại trong những chuyến đi tiếp theo cùng Rooty Trip."]}], "code": "CT8", "tiers": [4530000, 4450000, 4400000, 4350000]}, {"url": "https://rootytrip.com/san-pham/tour-phu-quoc-3n2d-bien-xanh-vinwonders/", "slug": "tour-phu-quoc-3n2d-bien-xanh-vinwonders", "name": "Tour Phú Quốc 3 Ngày 2 Đêm Biển Xanh & VinWonders", "price": 3500000, "old": 0, "tag": "CT9", "items": ["Nam Đảo – Bãi Sao/Bãi Khem", "Cano đảo – Lặn ngắm san hô", "VinWonders & Grand World", "Sunset Town – VuiFest & Pháo hoa"], "imgs": ["https://rootytrip.com/wp-content/uploads/2026/08/hoang-hon-tai-cau-hon-tour-phu-quoc-3n2d-bien-xanh-vinwonders.jpg", "https://rootytrip.com/wp-content/uploads/2026/08/cat-trang-bai-khem-tour-phu-quoc-3n2d-bien-xanh-vinwonders.jpg", "https://rootytrip.com/wp-content/uploads/2026/08/sunset-town-tour-phu-quoc-3n2d-bien-xanh-vinwonders.jpg", "https://rootytrip.com/wp-content/uploads/2026/08/nhac-nuoc-venice-tour-phu-quoc-3n2d-bien-xanh-vinwonders.jpg", "https://rootytrip.com/wp-content/uploads/2026/08/chup-sup-tour-phu-quoc-3n2d-bien-xanh-vinwonders.jpg", "https://rootytrip.com/wp-content/uploads/2026/08/vinwonders-tour-phu-quoc-3n2d-bien-xanh-vinwonders.jpg", "https://rootytrip.com/wp-content/uploads/2026/08/thuy-cung-rua-tour-phu-quoc-3n2d-bien-xanh-vinwonders.jpg", "https://rootytrip.com/wp-content/uploads/2026/08/sunset-town-ve-dem-tour-phu-quoc-3n2d-bien-xanh-vinwonders.jpg"], "days": [{"title": "Ngày 1: Đón khách – Khám phá Nam Đảo (Ăn trưa, ăn tối)", "lines": ["Đón Quý khách tại sân bay hoặc bến tàu Phú Quốc , bắt đầu hành trình khám phá đảo ngọc.", "Xe đưa đoàn tham quan:", "Vườn Sim Phú Quốc.", "Vườn Tiêu Phú Quốc.", "Tiếp tục đến Bãi Sao hoặc Bãi Khem (tùy điều kiện thời tiết) để tự do tắm biển, thư giãn và chụp ảnh.", "12:00: Dùng bữa trưa tại nhà hàng.", "14:00: Nhận phòng khách sạn khu vực Nam Đảo.", "17:00: Tham quan Sunset Town – thị trấn Địa Trung Hải nổi tiếng của Phú Quốc.", "18:00: Dùng bữa tối tại nhà hàng.", "Buổi tối, Quý khách tự do:", "Khám phá chợ đêm VuiFest .", "Thưởng thức pháo hoa tại Quảng trường Biển lúc 21:30 .", "Nghỉ đêm tại khách sạn khu vực Nam Đảo."]}, {"title": "Ngày 2: Tour Cano 3 Đảo – Grand World (Ăn sáng, ăn trưa)", "lines": ["Quý khách dùng bữa sáng.", "08:45: Xe và hướng dẫn viên đón Quý khách tại khách sạn, di chuyển đến cảng và lên cano bắt đầu hành trình khám phá các đảo đẹp nhất Nam Phú Quốc.", "Công viên San Hô", "Tự do tham quan.", "Trải nghiệm Seawalker hoặc lặn biển (chi phí tự túc).", "Hòn Mây Rút Trong", "Tắm biển.", "Check-in sống ảo.", "Quay Flycam miễn phí.", "Trải nghiệm thể thao biển (chi phí tự túc).", "Hòn Mây Rút Ngoài", "Thưởng thức bữa trưa trên đảo.", "Nghỉ ngơi.", "Tự do chụp ảnh.", "Hòn Gầm Ghì (hoặc Hòn Rỏi)", "Lặn ngắm san hô tự nhiên.", "Bơi lội giữa làn nước trong xanh.", "15:00: Cano đưa đoàn trở về cảng.", "Xe đưa Quý khách về khách sạn nghỉ ngơi.", "Buổi tối:", "Tự túc dùng bữa tối.", "Tự do khám phá Grand World – Thành phố không ngủ ."]}, {"title": "Ngày 3: VinWonders – Tiễn sân bay (Ăn sáng, ăn trưa)", "lines": ["Quý khách dùng bữa sáng tại khách sạn.", "09:30: Xe đưa đoàn đến VinWonders Phú Quốc .", "Tự do khám phá:", "Công viên chủ đề.", "Khu trò chơi cảm giác mạnh.", "Công viên nước.", "Cung điện Hải Vương.", "Thủy cung khổng lồ.", "Show Nàng Tiên Cá (theo lịch hoạt động).", "12:00: Thưởng thức buffet tại nhà hàng trong VinWonders.", "Sau bữa trưa, Quý khách tiếp tục vui chơi cho đến giờ hẹn.", "Xe đưa Quý khách ra sân bay hoặc bến tàu, kết thúc hành trình."]}], "code": "CT9", "tiers": [3780000, 3700000, 3600000, 3500000]}, {"url": "https://rootytrip.com/san-pham/tour-phu-quoc-4n3d-hon-thom-vinwonders-safari/", "slug": "tour-phu-quoc-4n3d-hon-thom-vinwonders-safari", "name": "Tour Phú Quốc 4N3Đ Hòn Thơm, VinWonders & Safari", "price": 5815000, "old": 0, "tag": "CT10", "items": ["Nam Đảo – Bãi Sao/Bãi Khem", "Cáp treo Hòn Thơm – Aquatopia", "VinWonders – Grand World", "Vinpearl Safari", "Sunset Town – VuiFest & Pháo hoa"], "imgs": ["https://rootytrip.com/wp-content/uploads/2026/08/cap-treo-vuot-bien-tour-phu-quoc-4n3d-hon-thom-vinwonders-safari.jpg", "https://rootytrip.com/wp-content/uploads/2026/08/vinpearl-safari-tour-phu-quoc-4n3d-hon-thom-vinwonders-safari.jpg", "https://rootytrip.com/wp-content/uploads/2026/08/song-luoi-tour-phu-quoc-4n3d-hon-thom-vinwonders-safari.jpg", "https://rootytrip.com/wp-content/uploads/2026/08/khung-canh-sunset-town-buoi-toi-tour-phu-quoc-4n3d-hon-thom-vinwonders-safari.jpg", "https://rootytrip.com/wp-content/uploads/2026/08/vuon-tieu-phu-quoc-tour-phu-quoc-4n3d-hon-thom-vinwonders-safari.jpg", "https://rootytrip.com/wp-content/uploads/2026/08/cap-treo-hon-thom-tour-phu-quoc-4n3d-hon-thom-vinwonders-safari.jpg", "https://rootytrip.com/wp-content/uploads/2026/08/bai-sao-tour-phu-quoc-4n3d-hon-thom-vinwonders-safari.jpg", "https://rootytrip.com/wp-content/uploads/2026/08/cong-vien-nuoc-aquatopia-tour-phu-quoc-4n3d-hon-thom-vinwonders-safari.jpg"], "days": [{"title": "Ngày 1: Đón khách – Khám phá Nam Đảo (Ăn trưa, ăn tối)", "lines": ["Quý khách được đón tại sân bay hoặc bến tàu Phú Quốc , bắt đầu hành trình khám phá đảo ngọc.", "Xe đưa đoàn tham quan:", "Vườn Sim Phú Quốc.", "Vườn Tiêu Phú Quốc.", "Tiếp tục đến Bãi Sao hoặc Bãi Khem (tùy điều kiện thời tiết), tự do tắm biển, thư giãn và chụp ảnh.", "12:00: Dùng bữa trưa tại nhà hàng.", "14:00: Nhận phòng khách sạn khu vực Nam Đảo.", "17:00: Tham quan Sunset Town – thị trấn Địa Trung Hải nổi tiếng của Phú Quốc.", "18:00: Dùng bữa tối tại nhà hàng.", "Buổi tối, Quý khách tự do:", "Dạo chợ đêm VuiFest .", "Thưởng thức màn trình diễn pháo hoa lúc 21:30 .", "Nghỉ đêm tại khách sạn khu vực Nam Đảo."]}, {"title": "Ngày 2: Hòn Thơm – Grand World (Ăn sáng, ăn trưa)", "lines": ["Quý khách dùng bữa sáng tại khách sạn và làm thủ tục trả phòng.", "08:45: Xe đưa đoàn đến ga cáp treo, bắt đầu hành trình khám phá Hòn Thơm .", "Những trải nghiệm nổi bật:", "Trải nghiệm cáp treo vượt biển Hòn Thơm .", "Vui chơi tại Công viên nước Aquatopia .", "Khám phá Công viên chủ đề Exotica với nhiều trò chơi hấp dẫn như Mộc Xà Thịnh Nộ, Mắt Đại Bàng…", "Tự do tắm biển Hòn Thơm.", "12:00: Thưởng thức buffet tại Nhà hàng Mango .", "Buổi chiều:", "Tiếp tục vui chơi tại Hòn Thơm.", "Trở về ga cáp treo.", "Check-in Cầu Hôn (Kiss Bridge) .", "17:00: Xe đưa Quý khách về khách sạn khu vực Bắc Đảo nhận phòng.", "Buổi tối:", "Tự túc dùng bữa tối.", "Tự do khám phá Grand World – Thành phố không ngủ ."]}, {"title": "Ngày 3: Khám phá VinWonders (Ăn sáng, ăn trưa)", "lines": ["Quý khách dùng bữa sáng tại khách sạn.", "09:30: Xe đưa đoàn đến VinWonders Phú Quốc .", "Tự do khám phá:", "Công viên chủ đề.", "Khu trò chơi cảm giác mạnh.", "Công viên nước.", "Cung điện Hải Vương.", "Thủy cung khổng lồ.", "Các chương trình biểu diễn đặc sắc theo lịch hoạt động.", "12:00: Thưởng thức buffet tại nhà hàng trong khu vui chơi.", "Buổi chiều tiếp tục trải nghiệm các trò chơi và khám phá VinWonders.", "17:00: Xe đưa Quý khách về khách sạn nghỉ ngơi."]}, {"title": "Ngày 4: Vinpearl Safari – Tiễn sân bay (Ăn sáng, ăn trưa)", "lines": ["Quý khách dùng bữa sáng tại khách sạn và làm thủ tục trả phòng.", "08:30: Xe và hướng dẫn viên đưa đoàn đến Vinpearl Safari Phú Quốc .", "Tại đây, Quý khách sẽ:", "Trải nghiệm xe chuyên dụng khám phá khu Safari bán hoang dã.", "Tham quan khu Open Zoo .", "Gặp gỡ nhiều loài động vật quý hiếm.", "Tự do chụp ảnh và xem các chương trình biểu diễn động vật (theo lịch biểu diễn).", "12:00: Dùng bữa trưa tại nhà hàng trong khu Safari hoặc khu vực Grand World.", "Sau bữa trưa, xe đưa Quý khách ra Sân bay Quốc tế Phú Quốc , kết thúc hành trình 4 ngày 3 đêm cùng Rooty Trip."]}], "code": "CT10", "tiers": [5985000, 5915000, 5865000, 5815000]}, {"url": "https://rootytrip.com/san-pham/tour-phu-quoc-3n2d-tron-goi-o-vin/", "slug": "tour-phu-quoc-3n2d-tron-goi-o-vin", "name": "Tour Phú Quốc 3N2Đ Cho Khách Nghỉ Dưỡng Tại Vinpearl", "price": 5600000, "old": 0, "tag": "Family", "items": ["VinWonders Phú Quốc", "Thủy cung hình rùa", "Safari vườn thú hoang dã", "Tour Cano 3 Đảo", "Grand World & Bảo tàng gấu", "KS VinHolidays Fiesta", "Phù hợp gia đình có trẻ nhỏ"], "imgs": ["https://rootytrip.com/wp-content/uploads/2023/09/bai-truong-danh-lam-thang-canh-phu-quoc.webp", "https://rootytrip.com/wp-content/uploads/2023/08/safari-phu-quoc-khu-vui-choi-tham-quan.webp", "https://rootytrip.com/wp-content/uploads/2025/02/water-cakes-visa-phu-quoc.webp", "https://rootytrip.com/wp-content/uploads/2023/10/thoi-gian.jpg", "https://rootytrip.com/wp-content/uploads/2023/10/tien.jpg", "https://rootytrip.com/wp-content/uploads/2025/08/thuy-cung-vinwonders-phu-quoc-tour-tron-goi-3n2d-ve-tau-khu-hoi.jpg", "https://rootytrip.com/wp-content/uploads/2023/05/tour-phu-quoc-3n2d-tron-goi-dong-nam-dao.jpg", "https://rootytrip.com/wp-content/uploads/2023/04/du-lich-phu-quoc-3n2d-cho-gia-dinh.jpg"], "days": [{"title": "Ngày 1: Đón bay - VinWonders - Grand World (Ăn trưa và tối)", "lines": ["– Xe đón khách tại sân bay", "– Di chuyển về Bắc đảo và check in công viên chủ đề hàng đầu châu Á VinWonders Phú Quốc với những phân khu thú vị như:", "Thế Giới Diệu Kỳ: Thung lũng cổ đại, Ốc đảo bí ẩn, Miền Tây hoang dã,…", "Khu Làng Bí Mật: Ngôi làng chiến binh, Thử thách thần sấm,…", "Thế Giới Lốc Xoáy: Sóng thần Oahu, Cuồng phong thịnh nộ, Vòi rồng Hawaii,…", "Thế giới phiêu lưu: Ván trượt siêu tốc, Núi lửa kinh hoàng, Vũ điệu báo đốm, Chiến binh đại bàng, Vòng xoay thời gian,…", "Đại lộ châu Âu: Lời nguyền ác long, quảng trường Phượng Hoàng Lửa. Chợ phiên Copenhagen,…", "– Dùng bữa trưa tại nhà hàng trong VinWonders Phú Quốc", "– Buổi chiều về khách sạn check in nhận phòng, nghỉ ngơi, tắm hồ bơi ngoài trời và tận hưởng các tiện ích miễn phí của khách sạn", "– Buổi tối xe đón đi tham quan Thành Phố Không Ngủ Grand World :", "Check in các công trình nghệ thuật đặc sắc như: Huyền Thoại Tre, Kênh đào Venice, Tháp Hẹn Hò, Tinh Hoa Việt Nam ,…", "Tự tay pha nước chấm và thưởng thức bún quậy Kiến – Xây đặc sản Phú Quốc", "Chiêm ngưỡng show nhạc nước ấn tượng Sắc Màu Venice được trình diễn bởi các vũ công chuyên nghiệp trên mặt hồ trung tâm", "– Về khách sạn nghỉ ngơi, kết thúc ngày đầu tiên trong Tour Phú Quốc 3N2Đ trọn gói ở Vin cùng Rooty Trip."]}, {"title": "Ngày 2: Tour Cano 3 Đảo - Lặn ngắm san hô tự nhiên (Ăn sáng và trưa)", "lines": ["– Dùng bữa sáng tại khách sạn", "– Xe đón di chuyển xuống An Thới", "– Lên cano bắt đầu trải nghiệm Tour Cano 3 Đảo – Tour được ưa thích nhất tại Phú Quốc:", "Hòn Móng Tay và Hòn Mây Rút:", "Tắm biển, chụp hình máy cơ, quay video flycam kỷ niệm, diện bikini chụp ván SUP cực cháy", "Ăn trưa hải sản 8 món tại nhà hàng ngay trên đảo", "Tham gia các trò chơi thể thao nước mạo hiểm như dù lượn, phao chuối, lái moto nước,… (chi phí tự túc)", "Hòn Gầm Ghì: Lặn ngắm san hô tự nhiên với đầy đủ áo phao, kính lặn, ống thở,…", "Công viên bảo tồn san hô: Tham gia đi bộ dưới đáy biển ngắm cận cảnh gần 300 loài san hô và hải quỳ quý hiếm (chi phí tự túc)", "– Lên cano trở về cảng và xe đón về khách sạn", "– Buổi tối vui chơi tự do, ăn tối tự túc"]}, {"title": "Ngày 3: Vinpearl Safari - Tiễn bay (Ăn sáng và trưa)", "lines": ["– Dùng bữa sáng tại khách sạn", "– Di chuyển sang Vinpearl Safari bằng xe bus miễn phí của khách sạn", "– Phiêu lưu tại vườn thú bán hoang dã quy mô hàng đầu thế giới với 2 phân khu:", "Vườn thú mở: Khu nuôi dưỡng, bảo tồn những động vật bản địa quý hiếm như tê giác môi vuông, vượn cáo đuôi khoang, sư tử trắng, cùng các cá thể hoang dã tới từ nhiều vùng đặc trưng trên thế giới", "Khu Safari: Khám phá cận cảnh đời sống tự nhiên giữa rừng xanh của nhiều động vật hoang dã quý hiếm như tê giác Nam Phi, kangaroo từ nước Úc, ngựa vằn Kenya, linh dương A Rập, hổ Bengal, vượn cáo trắng đen, linh dương sừng xoắn,…", "Đừng bỏ lỡ show biểu diễn động vật, tham gia “nhốt người thả thú”, nhảy Zulu hay cho thú ăn để gia tăng trải nghiệm tại vùng đất Safari đầy thú vị này nhé.", "– Dùng bữa trưa tại nhà hàng trong khu Safari Phú Quốc", "– Đón xe bus miễn phí trở về khách sạn, check out phòng", "– Di chuyển ra sân bay bằng xe của khách sạn, kết thúc chuyến đi Tour Phú Quốc 3N2Đ ở Vin cực chất lượng cùng Rooty Trip.", "Lưu ý: Lịch trình có thể thay đổi tùy vào điều kiện thời tiết để đảm bảo du khách có trải nghiệm tốt nhất."]}], "code": "", "tiers": []}, {"url": "https://rootytrip.com/san-pham/tour-phu-quoc-3n2d-cho-nguoi-lan-dau/", "slug": "tour-phu-quoc-3n2d-cho-nguoi-lan-dau", "name": "Tour Phú Quốc 3N2Đ Dành Cho Khách Lần Đầu Đến Đảo", "price": 3699000, "old": 0, "tag": "LẦN ĐẦU", "items": ["KS vị trí đắc địa", "Grand World", "Tinh Hoa Việt Nam & Bảo Tàng Gấu", "Chùa Hộ Quốc", "Sunset Sanato", "Tour Cano 3 Đảo", "Check-in Bãi Sao"], "imgs": ["https://rootytrip.com/wp-content/uploads/2023/12/tour-phu-quoc-3n2d-tham-quan-dia-trung-hai.jpg", "https://rootytrip.com/wp-content/uploads/2023/12/tour-phu-quoc-3n2d-bai-sao.jpg", "https://rootytrip.com/wp-content/uploads/2023/12/tour-phu-quoc-3n2d-sac-mau-venice-grand-world.jpg", "https://rootytrip.com/wp-content/uploads/2023/10/thoi-gian.jpg", "https://rootytrip.com/wp-content/uploads/2023/10/fghf.jpg", "https://rootytrip.com/wp-content/uploads/2023/12/tour-phu-quoc-3n2d-tron-goi-cho-nguoi-lan-dau-di-dao-18.jpg", "https://rootytrip.com/wp-content/uploads/2023/12/vuon-sim-tour-dao-3n2d-cho-nguoi-lan-dau.jpg", "https://rootytrip.com/wp-content/uploads/2023/12/dinh-cau-phu-quoc-min.png"], "days": [{"title": "Ngày 1: Đón Khách – Tham Quan Trung Tâm và Grand World", "lines": ["Sáng: Xe và hướng dẫn viên đón tại sân bay/bến tàu, đưa bạn tham quan Dinh Cậu và Thủy Long Thánh Mẫu để tìm hiểu văn hóa tâm linh địa phương.", "Trưa: Dùng bữa tại nhà hàng trung tâm, sau đó check-in khách sạn nghỉ ngơi.", "Chiều: Khám phá Grand World – “thành phố không ngủ” với các điểm check-in nổi bật: Tinh Hoa Việt Nam buổi chiều, show Nhã Tịch Hoàng Thành", "Huyền Thoại Tre công trình kiến trúc đặc sắc từ 42.000 cây tre", "Ngắm hoàng hôn ở bar biển lãng mạn, thưởng thức nhạc sống du dương", "Tham quan Bảo Tàng Gấu Teddy", "Tối: Ăn tối tại nhà hàng", "Xem show diễn thực cảnh “Sắc Màu Venice” – show nhạc nước Grand World nổi tiếng nhất Phú Quốc", "Kết thúc ngày: Trở về khách sạn, nghỉ ngơi."]}, {"title": "Ngày 2: Khám Phá 3 Đảo Hoang Sơ Bằng Cano – Lặn ngắm San Hô", "lines": ["Sáng: Ăn sáng tại khách sạn. Di chuyển xuống cảng An Thới, lên cano khám phá 3 đảo đẹp nhất Phú Quốc bằng cano: Hòn Móng Tay: Check-in võng trắng, xích đu, và nhận video flycam miễn phí.", "Hòn Mây Rút Trong: Thưởng thức không gian biển hoang sơ.", "Hòn Gầm Ghì: Trải nghiệm lặn ngắm san hô với nước trong vắt và san hô tự nhiên.", "Trưa: Thưởng thức bữa trưa 8 món trên đảo.", "Chiều: Ghé siêu thị đặc sản Phú Quốc, mua sắm đặc sản như rượu sim, tiêu, nước mắm.", "Lựa chọn (1) hoặc (2) theo gói bạn chọn:", "Gói (1): Tham quan Cầu Hôn (đã bao gồm vé), ngắm hoàng hôn, buổi tối vui chơi tự do, ăn tối tự túc", "Gói (2): Về khách sạn nghỉ ngơi. Buổi tối xe đón đi ăn tối, khám phá chợ đêm, ngắm pháo hoa Địa Trung Hải."]}, {"title": "Ngày 3: Thăm Chùa Hộ Quốc – Check-in Bãi Sao/Vịnh Đầm – Tạm Biệt Phú Quốc", "lines": ["Sáng: Ăn sáng tại khách sạn, x e đón đi viếng chùa Hộ Quốc – ngôi chùa nổi tiếng với vị trí tựa núi hướng biển.", "Trưa: Tự do tắm biển tại Bãi Sao hoặc Vịnh Đầm . Dùng bữa trưa trên đảo (đã bao gồm trong tour).", "Chiều: Check-in Sunset Sanato tại Bãi Trường với các điểm sống ảo: Cổng trời, bạch tuộc khổng lồ, tượng 4 con voi.", "Kết thúc: Xe đưa bạn ra sân bay/bến tàu. Kết thúc hành trình 3N2Đ cùng Rooty Trip với những kỷ niệm đáng nhớ.", "*Lưu ý: Lịch trình có thể thay đổi nhằm đảm bảo trải nghiệm tốt nhất cho khách."]}], "code": "", "tiers": []}, {"url": "https://rootytrip.com/san-pham/tour-du-lich-phu-quoc-tron-goi-3-ngay-2-dem/", "slug": "tour-du-lich-phu-quoc-tron-goi-3-ngay-2-dem", "name": "Tour Du Lịch Phú Quốc 3N2Đ Dành Cho Gia Đình", "price": 5999000, "old": 0, "tag": "Giảm giá", "items": ["Trọn gói siêu tiện lợi", "Lịch trình thong thả", "Phù hợp trẻ em/người lớn tuổi", "KS Vin & Địa Trung Hải", "VinWonders - Grand World", "Bãi Khem - Cầu Hôn", "Ngắm pháo hoa"], "imgs": ["https://rootytrip.com/wp-content/uploads/2025/02/cap-treo-hon-thom-3n2d-phu-quoc.jpg", "https://rootytrip.com/wp-content/uploads/2025/02/vinwonder-3n2d-phu-quoc.jpg", "https://rootytrip.com/wp-content/uploads/2025/09/bai-khem-2.jpg", "https://rootytrip.com/wp-content/uploads/2025/02/bai-khem.jpg", "https://rootytrip.com/wp-content/uploads/2025/02/cap-treo-3n2d-phu-quoc.jpg", "https://rootytrip.com/wp-content/uploads/2025/02/aquatopia-water-park-3n2d-phu-quoc.jpg", "https://rootytrip.com/wp-content/uploads/2025/02/cho-dem-vui-fest-3n2d-phu-quoc.jpg", "https://rootytrip.com/wp-content/uploads/2025/02/grand-world-phu-quoc-tour-3n2d.jpg"], "days": [], "code": "", "tiers": []}, {"url": "https://rootytrip.com/san-pham/tour-phu-quoc-3n2d-tron-goi-ve-tau-khu-hoi/", "slug": "tour-phu-quoc-3n2d-tron-goi-ve-tau-khu-hoi", "name": "Tour Phú Quốc 3N2Đ Vé Tàu Khứ Hồi Trọn Gói", "price": 5900000, "old": 0, "tag": "Khách yêu thích", "items": ["VinWonders", "Thủy cung Vinwonders", "Cáp treo Hòn Thơm", "Tour Cano 3 Đảo", "Lặn ngắm san hô/Chụp hình SUP miễn phí", "Grand World & Show sắc màu Vencie", "Thị trấn Hoàng Hôn (Địa Trung Hải)"], "imgs": ["https://rootytrip.com/wp-content/uploads/2025/08/cap-treo-hon-thom-tour-3n2d-tron-goi-ve-tau-khu-hoi.jpg", "https://rootytrip.com/wp-content/uploads/2025/08/vinwonders-tour-3n2d-tron-goi-ve-tau-khu-hoi.jpg", "https://rootytrip.com/wp-content/uploads/2025/08/dia-trung-hai-tour-3n2d-tron-goi-ve-tau-khu-hoi.jpg", "https://rootytrip.com/wp-content/uploads/2023/10/thoi-gian.jpg", "https://rootytrip.com/wp-content/uploads/2023/10/tien.jpg", "https://rootytrip.com/wp-content/uploads/2025/08/tour-cano-3-dao-tron-goi-3n2d-ve-tau-khu-hoi.jpg", "https://rootytrip.com/wp-content/uploads/2025/08/thuyen-tren-song-grand-world-tour-tron-goi-3n2d-ve-tau-khu-hoi.jpg", "https://rootytrip.com/wp-content/uploads/2025/08/thuy-cung-vinwonders-phu-quoc-tour-tron-goi-3n2d-ve-tau-khu-hoi.jpg"], "days": [{"title": "Ngày 1: Khám phá Vinwonders & Grand World (Bao gồm: Ăn trưa buffet + Ăn tối)", "lines": ["Đón khách tại bến tàu", "Xe và hướng dẫn viên đón Quý khách tại bến tàu Phú Quốc , bắt đầu hành trình khám phá Đảo Ngọc.", "Khám phá VinWonders Phú Quốc", "Đến VinWonders Phú Quốc – công viên chủ đề hàng đầu Việt Nam, Quý khách tự do vui chơi và khám phá:", "Khu trò chơi cảm giác mạnh.", "Công viên nước hiện đại.", "Lâu đài trung tâm.", "Khu cổ tích và làng Viking.", "Cung điện Hải Vương – thủy cung với hàng nghìn sinh vật biển.", "Thưởng thức Show Nàng Tiên Cá tại Cung điện Hải Vương.", "Buffet trưa", "Thưởng thức buffet với nhiều món ăn hấp dẫn ngay trong khu VinWonders.", "Thưởng thức Show Once", "Tiếp tục trải nghiệm Show Once – chương trình biểu diễn hoành tráng với hiệu ứng âm thanh, ánh sáng hiện đại.", "Khám phá Grand World", "Di chuyển đến Grand World – thành phố không ngủ nổi tiếng của Phú Quốc.", "Quý khách tự do tham quan, check-in:", "Hồ Tình Yêu.", "Kênh đào Venice.", "Huyền thoại Tre.", "Các tuyến phố thương mại và quảng trường trung tâm.", "Ăn tối", "Thưởng thức bữa tối tại nhà hàng trong Grand World.", "Tự do khám phá Grand World về đêm", "Sau bữa tối, Quý khách có thể tự do dạo phố, mua sắm hoặc thưởng thức các chương trình biểu diễn đặc sắc tại Grand World trước khi về khách sạn nghỉ ngơi."]}, {"title": "Ngày 2: Tour cano 3 đảo - Cáp treo Hòn Thơm - Cầu Hôn (Bao gồm: Ăn sáng + Ăn trưa buffet + Ăn tối)", "lines": ["Ăn sáng tại khách sạn", "Dùng bữa sáng và chuẩn bị cho hành trình khám phá biển đảo Phú Quốc.", "Tour Cano 3 Đảo", "Khởi hành bằng cano đến các hòn đảo nổi tiếng như Mây Rút Trong/Mây Rút Ngoài.", "Tại đây Quý khách sẽ được:", "Tắm biển.", "Check-in bãi biển tuyệt đẹp.", "Lặn ngắm san hô.", "Chụp ảnh bằng máy cơ và Flycam miễn phí.", "Buffet trưa", "Thưởng thức buffet tại nhà hàng trên Hòn Thơm.", "Trải nghiệm Cáp treo Hòn Thơm", "Đi cáp treo vượt biển dài nhất thế giới, ngắm toàn cảnh biển đảo Phú Quốc từ trên cao.", "Check-in Cầu Hôn (Kiss Bridge)", "Tham quan và lưu lại những bức ảnh đẹp tại biểu tượng mới của Phú Quốc – Cầu Hôn thuộc Sunset Town.", "Về khách sạn nghỉ ngơi", "Xe đưa Quý khách trở về khách sạn nghỉ ngơi.", "Ăn tối", "Buổi tối xe đưa Quý khách đến nhà hàng dùng bữa tối, sau đó tự do khám phá Phú Quốc về đêm."]}, {"title": "Ngày 3: Tạm biệt Phú Quốc (Bao gồm: Ăn sáng)", "lines": ["Ăn sáng tại khách sạn", "Quý khách dùng bữa sáng và làm thủ tục trả phòng.", "Tự do tham quan", "Tự do nghỉ ngơi hoặc tham quan, mua sắm đặc sản Phú Quốc trước giờ khởi hành.", "Tiễn khách ra bến tàu", "Xe đưa Quý khách ra bến tàu, kết thúc chương trình Combo Phú Quốc 3 Ngày 2 Đêm .", "Rooty Trip xin cảm ơn Quý khách đã đồng hành và hẹn gặp lại trong những hành trình tiếp theo!", "Lưu ý: Lịch trình có thể được điều chỉnh tùy theo điều kiện thời tiết và tình hình thực tế nhưng vẫn đảm bảo đầy đủ các điểm tham quan trong chương trình."]}], "code": "", "tiers": []}], "combos": [{"url": "https://rootytrip.com/san-pham/combo-phu-quoc-3n2d-4-sao-wyndham-graden/", "slug": "combo-phu-quoc-3n2d-4-sao-wyndham-graden", "name": "Combo Phú Quốc 3N2Đ Tại Wyndham Garden Grand World 4★", "price": 2700000, "old": 0, "tag": "Tour mới mùa hè", "items": ["Khách sạn Wyndham Graden Grandworld", "Tour cano đi đảo", "Vinwonders Phú Quốc", "Safari Phú Quốc", "Vui chơi tự do"], "imgs": ["https://rootytrip.com/wp-content/uploads/2026/03/vinwonder-phu-quoc.jpg", "https://rootytrip.com/wp-content/uploads/2026/03/safari-combo-3-ngay-2-dem-6.jpg", "https://rootytrip.com/wp-content/uploads/2026/03/tour-dao-phu-quoc-1.jpg", "https://rootytrip.com/wp-content/uploads/2026/03/chim-canh-cut-combo-3n2d.jpg", "https://rootytrip.com/wp-content/uploads/2026/03/thuy-cung-vinwonders-combo-3-ngay-2-dem.jpg", "https://rootytrip.com/wp-content/uploads/2026/03/cong-vien-nuoc-combo-3-ngay-2-dem.jpg", "https://rootytrip.com/wp-content/uploads/2026/03/chup-sup-combo-3n2d.jpg", "https://rootytrip.com/wp-content/uploads/2026/03/chup-hinh-tour-dao-phu-quoc.jpg"], "days": []}, {"url": "https://rootytrip.com/san-pham/combo-phu-quoc-3n2d-tai-dia-trung-hai/", "slug": "combo-phu-quoc-3n2d-tai-dia-trung-hai", "name": "Combo Phú Quốc 3N2Đ Địa Trung Hải Ngắm Hoàng Hôn", "price": 3999000, "old": 0, "tag": "Tour mới mùa hè", "items": ["Vé cáp treo Hòn Thơm 2 chiều", "Ăn tối + vé show Symphony Of The Sea", "Cầu Hôn", "Tour cano 3 đảo"], "imgs": ["https://rootytrip.com/wp-content/uploads/2025/10/show-sympony-of-the-sea-banner.jpg", "https://rootytrip.com/wp-content/uploads/2025/10/tour-dao-3n2d-ve-may-bay-khu-hoi.jpg", "https://rootytrip.com/wp-content/uploads/2025/11/the-south-phu-quoc-tour-2.jpg", "https://rootytrip.com/wp-content/uploads/2025/10/show-symphony-of-the-sea-1-tour-3n2d-ve-may-bay-khu-hoi.jpg", "https://rootytrip.com/wp-content/uploads/2025/10/bia-sun-bavaria-tour-3n2d-ve-may-bay-khu-hoi.jpg", "https://rootytrip.com/wp-content/uploads/2025/10/sun-bavaria-4-tour-3n2d-ve-may-bay-khu-hoi.jpg", "https://rootytrip.com/wp-content/uploads/2025/10/show-sympony-of-the-sea-tour-3n2d-ve-may-bay-khu-hoi.jpg", "https://rootytrip.com/wp-content/uploads/2025/10/sun-bavaria-2-tour-3n2d-ve-may-bay-khu-hoi.jpg"], "days": [{"title": "Ngày 1: ĐẾN PHÚ QUỐC – NHẬN PHÒNG KHÁCH SẠN – THƯỞNG THỨC BỮA TỐI & SHOW SYMPHONY OF THE SEA (Xe đón sân bay, bữa tối)", "lines": ["Sáng – Chiều: Đến Phú Quốc & nhận phòng khách sạn", "Quý khách bay đến Phú Quốc theo khung giờ đã đặt.", "Xe đón tại sân bay và đưa về khách sạn khu Địa Trung Hải (Sunset Town) – khu nghỉ dưỡng mang phong cách châu Âu rực rỡ sắc màu.", "Làm thủ tục nhận phòng khách sạn , nghỉ ngơi tự do và thư giãn sau chuyến bay.", "Tối: Dùng bữa & thưởng thức show nghệ thuật đặc sắc", "Quý khách di chuyển bằng xe điện nội khu đến nhà hàng Sun Bavaria , dùng bữa tối sang trọng trong không gian ấm cúng.", "Sau bữa tối, thưởng thức show “ Symphony Of The Sea ” – màn trình diễn ánh sáng, âm thanh và nước hoành tráng tái hiện vẻ đẹp của biển trời Phú Quốc.", "Kết thúc chương trình, quý khách tự do khám phá phố Địa Trung Hải về đêm hoặc quay về khách sạn nghỉ ngơi."]}, {"title": "Ngày 2: TOUR CANO 3 ĐẢO – KHÁM PHÁ NAM ĐẢO, LẶN NGẮM SAN HÔ & TẮM BIỂN (Xe đưa đón, ăn trưa)", "lines": ["Sáng: Khởi hành khám phá Nam Đảo", "Sau bữa sáng tại khách sạn, xe đón quý khách khởi hành đến Cảng An Thới .", "Bắt đầu hành trình tham quan 3 hòn đảo đẹp nhất phía Nam Phú Quốc bằng cano cao tốc hiện đại.", "Các điểm tham quan nổi bật (linh động theo thời tiết):", "Hòn Mây Rút Ngoài / Mây Rút Trong: check-in, tắm biển, chụp ảnh cùng flycam.", "Hòn Gầm Ghì: lặn ngắm san hô tự nhiên – tận hưởng làn nước trong xanh, được trang bị đầy đủ áo phao, kính và ống thở.", "Hòn Móng Tay: nghỉ ngơi, tắm biển và tận hưởng khung cảnh yên bình giữa biển trời bao la.", "Trưa: Thưởng thức bữa ăn trên đảo", "Dùng bữa trưa tươi ngon tại đảo.", "Thư giãn, nghỉ ngơi và tự do chụp ảnh check-in.", "Chiều: Trở về khách sạn nghỉ ngơi", "Cano đưa quý khách quay lại đất liền, xe đón về khách sạn.", "Tự do tắm biển, nghỉ ngơi hoặc khám phá khu Địa Trung Hải rực rỡ về đêm."]}, {"title": "Ngày 3: TRẢI NGHIỆM CÁP TREO HÒN THƠM – CÔNG VIÊN AQUATOPIA – TIỄN SÂN BAY (Ăn sáng, xe tiễn sân bay)", "lines": ["Sáng – Trưa: Khám phá Hòn Thơm", "Sau bữa sáng tại khách sạn, quý khách tự túc di chuyển bằng xe điện nội khu đến Ga An Thới để bắt đầu hành trình trải nghiệm cáp treo Hòn Thơm 2 chiều – tuyến cáp treo vượt biển dài nhất thế giới.", "Từ cabin, du khách sẽ chiêm ngưỡng toàn cảnh quần đảo An Thới với làn nước xanh ngọc và những hòn đảo nhỏ xinh giữa đại dương.", "Đến Hòn Thơm, quý khách có thể:", "Vui chơi tại công viên nước Aquatopia – khu giải trí hiện đại với hơn 20 trò chơi cảm giác mạnh hấp dẫn.", "Tắm biển, dạo chơi, check-in tại bãi biển Hòn Thơm tuyệt đẹp.", "Tự túc dùng bữa trưa tại các nhà hàng ven biển hoặc lựa chọn buffet trưa hải sản phong phú (chi phí riêng).", "Chiều: Tiễn sân bay – Kết thúc hành trình", "Sau khi kết thúc tham quan, quý khách di chuyển về lại khách sạn bằng xe điện nội khu, thu dọn hành lý và làm thủ tục trả phòng .", "Xe đưa ra sân bay Phú Quốc , làm thủ tục chuyến bay chiều.", "Kết thúc chương trình du lịch 3 ngày, Rooty Trip hẹn gặp lại quý khách trong những hành trình sắp tới!"]}]}, {"url": "https://rootytrip.com/san-pham/combo-phu-quoc-4n3d-o-wyndham-garden/", "slug": "combo-phu-quoc-4n3d-o-wyndham-garden", "name": "Combo Phú Quốc 4N3Đ Wyndham Garden Grand World Giá Tốt", "price": 5900000, "old": 0, "tag": "Tour mới", "items": ["Địa Trung Hải", "Vinwonders", "Grand World Phú Quốc", "Cáp treo Hòn Thơm", "Tour 3 đảo Phú Quốc"], "imgs": ["https://rootytrip.com/wp-content/uploads/2025/05/ve-grand-world-phu-quoc-11.jpg", "https://rootytrip.com/wp-content/uploads/2025/04/ve-cap-treo-hon-thom-2-chieu.jpg", "https://rootytrip.com/wp-content/uploads/2025/08/show-tien-ca-vinwonders-combo-vinpearl-1.jpg", "https://rootytrip.com/wp-content/uploads/2025/10/phong-khach-san-wymdham-garden-grand-world-phu-quoc.jpg", "https://rootytrip.com/wp-content/uploads/2025/10/ho-boi-khach-san-wymdham-garden-grand-world-phu-quoc.jpg", "https://rootytrip.com/wp-content/uploads/2025/05/ve-grand-world-phu-quoc-7.jpg", "https://rootytrip.com/wp-content/uploads/2025/02/lam-bong-grand-world-combo-du-lich-phu-quoc-tu-tuc.jpg", "https://rootytrip.com/wp-content/uploads/2025/02/grand-world-combo-du-lich-phu-quoc-tu-tuc.jpg"], "days": [{"title": "Ngày 1: ĐẾN PHÚ QUỐC – NHẬN PHÒNG KHÁCH SẠN WYNDHAM GARDEN GRAND WORLD (Xe đón sân bay, nghỉ đêm tại khách sạn 4★)", "lines": ["Sáng – Chiều: Đến Phú Quốc & nhận phòng khách sạn", "Quý khách đáp chuyến bay đến Phú Quốc, xe đưa đón tại sân bay và di chuyển về khu Grand World – trung tâm du lịch và giải trí sôi động nhất đảo ngọc.", "Làm thủ tục nhận phòng tại khách sạn Wyndham Garden Grand World 4★, nghỉ ngơi trong không gian hiện đại, tiện nghi và thư giãn.", "Tối: Khám phá Grand World – “Thành phố không ngủ”", "Tự do dạo chơi, check-in tại khu phố châu Âu rực rỡ sắc màu, hồ Tình Yêu lãng mạn, và công trình Tre biểu tượng – niềm tự hào của kiến trúc Việt.", "Thưởng thức ẩm thực địa phương đặc sắc tại các nhà hàng trong khu phố, hoặc xem show diễn thực cảnh “Tinh Hoa Việt Nam” (chi phí tự túc).", "Nghỉ đêm tại Wyndham Garden Grand World 4★."]}, {"title": "NGÀY 2: VINWONDERS PHÚ QUỐC – KHÁM PHÁ THẾ GIỚI GIẢI TRÍ ĐẲNG CẤP (Ăn sáng buffet, ăn trưa buffet tại VinWonders)", "lines": ["Sáng – Trưa: Trải nghiệm VinWonders Phú Quốc", "Dùng bữa sáng buffet tại khách sạn , thưởng thức thực đơn phong phú và nạp năng lượng cho một ngày tràn đầy hứng khởi.", "Xe bus điện nội khu miễn phí đón khách di chuyển đến VinWonders Phú Quốc – công viên chủ đề lớn nhất Việt Nam , nơi hội tụ hàng trăm trò chơi, show diễn và công trình giải trí đẳng cấp thế giới.", "Tại đây, quý khách sẽ được khám phá:", "Thế giới Phiêu Lưu: thử thách bản thân với các trò cảm giác mạnh hiện đại.", "Thế giới Lốc Xoáy: công viên nước sôi động, với những đường trượt xoắn cực đã.", "Cung điện Hải Vương: thủy cung lớn nhất Đông Nam Á, chiêm ngưỡng hàng nghìn loài sinh vật biển độc đáo.", "Dùng bữa trưa buffet tại VinWonders , thưởng thức ẩm thực đa dạng trong không gian sang trọng, tiện nghi.", "Chiều – Tối: Nghỉ dưỡng & Tự do khám phá Grand World", "Quay về khách sạn Wyndham Garden Grand World 4★, thư giãn tại hồ bơi siêu rộng hoặc công viên nước mini trong khuôn viên.", "Buổi tối: Tự do dạo chơi, chụp ảnh và mua sắm tại Grand World – “Thành phố không ngủ”, rực rỡ ánh đèn và nhịp sống sôi động.", "Nghỉ đêm tại Wyndham Garden Grand World 4★."]}, {"title": "NGÀY 3: TOUR CANO 3 ĐẢO – HÒN MÂY RÚT – HÒN GẦM GHÌ – HÒN MÓNG TAY (Ăn sáng, ăn trưa – tour ghép có xe đưa đón)", "lines": ["Sáng: Khám phá 3 đảo Nam Phú Quốc bằng cano", "Dùng bữa sáng tại khách sạn và chuẩn bị cho hành trình khám phá biển đảo Phú Quốc.", "Xe đón quý khách tại khách sạn hoặc điểm hẹn trung tâm Dương Đông, sau đó di chuyển đến cảng An Thới. Trên đường đi, đoàn có thể ghé tham quan và mua sắm đặc sản Ngọc Trai Phú Quốc.", "Đến cảng, quý khách lên cano cao tốc bắt đầu hành trình tham quan các điểm nổi bật:", "Công viên san hô: Trải nghiệm đi bộ dưới đáy biển (Sea Walker) để khám phá thế giới đại dương đầy màu sắc và những rạn san hô tuyệt đẹp. (Chi phí tự túc).", "Hòn Mây Rút Ngoài hoặc Hòn Móng Tay: (Tùy điều kiện thời tiết) Tự do tắm biển, thư giãn trên bãi cát trắng, chụp ảnh check-in, flycam và trải nghiệm chụp ảnh SUP giữa khung cảnh thiên nhiên hoang sơ.", "Trưa – Chiều: Dùng bữa trưa & lặn ngắm san hô", "Quý khách dùng bữa trưa tại nhà hàng trên đảo và nghỉ ngơi.", "Tiếp tục hành trình tham quan:", "Hòn Mây Rút Trong: Tự do tham quan, thư giãn và chụp ảnh tại một trong những hòn đảo đẹp nhất Nam Phú Quốc.", "Hòn Gầm Ghì (Hòn Rơi): Trải nghiệm lặn ngắm san hô tự nhiên với làn nước trong xanh cùng hệ sinh thái san hô đa dạng ở độ sâu từ 1m – 3m.", "Khoảng 15:00 , cano đưa đoàn trở về cảng An Thới. Xe đón quý khách về lại khách sạn, kết thúc chương trình khám phá 3 đảo Nam Phú Quốc đầy hấp dẫn."]}, {"title": "NGÀY 4: TRẢI NGHIỆM CÁP TREO HÒN THƠM – KẾT THÚC HÀNH TRÌNH (Ăn sáng, xe tiễn sân bay)", "lines": ["Sáng: Cáp treo Hòn Thơm – Thiên đường giải trí giữa biển xanh", "Dùng bữa sáng tại khách sạn, sau đó làm thủ tục trả phòng.", "Xe đón quý khách đến ga cáp treo An Thới, bắt đầu hành trình trên tuyến cáp treo vượt biển dài nhất thế giới, chiêm ngưỡng toàn cảnh quần đảo An Thới tuyệt đẹp từ trên cao.", "Tại đảo Hòn Thơm, quý khách có thể:", "Thỏa sức vui chơi tại công viên nước Aquatopia, trải nghiệm hàng chục trò chơi hiện đại, cảm giác mạnh hấp dẫn.", "Tắm biển, thư giãn và check-in tại các bãi tắm thiên đường với làn nước trong xanh và cát trắng mịn.", "Tự túc dùng bữa trưa buffet hoặc lựa chọn nhà hàng nội khu với menu hải sản phong phú.", "Chiều: Tiễn sân bay & kết thúc hành trình", "Xe đón quý khách trở lại trung tâm và di chuyển ra sân bay Phú Quốc.", "Kết thúc hành trình 4 ngày 3 đêm đáng nhớ, Rooty Trip chào tạm biệt và hẹn gặp lại quý khách trong những chuyến đi sắp tới!"]}]}, {"url": "https://rootytrip.com/san-pham/combo-vinpearl-phu-quoc-2n1d/", "slug": "combo-vinpearl-phu-quoc-2n1d", "name": "Combo Vinpearl Phú Quốc 2N1Đ – Nghỉ Dưỡng 5 Sao, Ăn 3 Bữa Trọn Gói", "price": 2499000, "old": 0, "tag": "Vinwonders Phú Quốc", "items": ["Grand World & Show sắc màu Vencie", "Thưởng thức Bún Quậy Kiến Xây", "Khách sạn VINHOLIDAY/WYHDAM GARDEN", "Xe đón/tiễn 1 chiều"], "imgs": ["https://rootytrip.com/wp-content/uploads/2025/08/combo-phu-quoc-2n1d.jpg", "https://rootytrip.com/wp-content/uploads/2025/08/combo-phu-quoc-2n1d-gia-re.jpg", "https://rootytrip.com/wp-content/uploads/2025/08/combo-phu-quoc-2-ngay-1-dem.jpg", "https://rootytrip.com/wp-content/uploads/2023/10/sao.jpg", "https://rootytrip.com/wp-content/uploads/2023/10/thoi-gian.jpg", "https://rootytrip.com/wp-content/uploads/2023/10/dia-diem.jpg", "https://rootytrip.com/wp-content/uploads/2023/10/tien.jpg", "https://rootytrip.com/wp-content/uploads/2023/10/a.jpg"], "days": [{"title": "NGÀY 1: VUI CHƠI VINWONDER + THAM QUAN GRAND WORLD THÀNH PHỐ KHÔNG NGỦ (Bao gồm: ăn trưa + ăn tối)", "lines": ["🚐 Xe đón Quý khách tại sân bay hoặc bến tàu , bắt đầu hành trình khám phá những điểm đến nổi bật phía Bắc đảo Phú Quốc.", "Tham quan VinWonders Phú Quốc – công viên chủ đề quy mô hàng đầu Việt Nam. Hướng dẫn viên đón đoàn tại cổng và đồng hành suốt hành trình.", "🌟 Trải nghiệm các phân khu đặc sắc:", "Khu cảm giác mạnh dành cho tín đồ mạo hiểm", "Công viên nước sôi động , giải nhiệt giữa thiên nhiên", "Lâu đài trung tâm, khu cổ tích huyền bí, làng Viking độc đáo", "Cung điện Hải Vương – một trong những thủy cung lớn nhất thế giới, nơi chiêm ngưỡng nàng tiên cá biểu diễn dưới làn nước xanh", "Dùng bữa trưa tại nhà hàng trong khuôn viên VinWonders.", "🌆 Buổi chiều, di chuyển đến Grand World – Thành phố không ngủ, với kiến trúc lãng mạn mang phong cách Ý cổ điển.", "Chiêm ngưỡng show nhạc nước “ Sắc Màu Ánh Sáng “, kết hợp âm thanh, ánh sáng và công nghệ hiện đại, tạo nên màn trình diễn mãn nhãn giữa lòng Grand World.", "🍜 Thưởng thức bún quậy Kiến Xây – món đặc sản độc đáo không thể bỏ qua khi đến Phú Quốc.", "22h00: Về khách sạn, nhận phòng và nghỉ ngơi."]}, {"title": "NGÀY 2: TỰ TÚC LỊCH TRÌNH VÀ CHECK OUT Khách Sạn (ĂN SÁNG)", "lines": ["Quý khách dùng bữa sáng tại khách sạn và tận hưởng buổi sáng thư giãn giữa không gian yên bình. Sau đó, tự do khám phá Phú Quốc theo lịch trình riêng: dạo biển, mua sắm đặc sản, café ngắm cảnh hoặc ghé thăm các địa điểm gần khách sạn. 📌 Làm thủ tục check-out khách sạn trước giờ trả phòng ( thông thường 11h30 – 12h00 ). Kết thúc hành trình. Hẹn gặp lại Quý khách trong những chuyến đi tiếp theo!"]}]}, {"url": "https://rootytrip.com/san-pham/du-lich-phu-quoc-2-ngay-1-dem/", "slug": "du-lich-phu-quoc-2-ngay-1-dem", "name": "Du Lịch Phú Quốc 2N1Đ Tự Túc – Lịch Trình Chuẩn", "price": 1799000, "old": 2800000, "tag": "Nửa tour nửa tự túc", "items": ["Khách sạn vị trí đẹp", "VinWonders - Grand World", "Địa Trung Hải - Cầu Hôn", "Giá siêu tiết kiệm"], "imgs": ["https://rootytrip.com/wp-content/uploads/2025/02/du-lich-phu-quoc-tu-tuc-2n1d.jpg", "https://rootytrip.com/wp-content/uploads/2025/02/du-lich-phu-quoc-tu-tuc-2-ngay-1-dem.jpg", "https://rootytrip.com/wp-content/uploads/2025/02/du-lich-tu-tuc-2n1d.jpg", "https://rootytrip.com/wp-content/uploads/2023/10/sao.jpg", "https://rootytrip.com/wp-content/uploads/2025/02/can-ho-hillside-tour-2n1-tu-tuc.jpg", "https://rootytrip.com/wp-content/uploads/2025/02/can-ho-hillside-tour-2n1-tu-tuc-1.jpg", "https://rootytrip.com/wp-content/uploads/2025/02/can-ho-hillside-tour-2n1-tu-tuc-2.jpg", "https://rootytrip.com/wp-content/uploads/2025/02/can-ho-hillside-tour-2n1-tu-tuc-3.jpg"], "days": []}, {"url": "https://rootytrip.com/san-pham/du-lich-phu-quoc-3-ngay-2-dem-tu-tuc-2025/", "slug": "du-lich-phu-quoc-3-ngay-2-dem-tu-tuc-2025", "name": "Du Lịch Phú Quốc 3 Ngày 2 Đêm Tự Túc 2026", "price": 2800000, "old": 3600000, "tag": "HOT", "items": ["Nửa tour nửa tự túc", "Khách sạn vị trí đẹp", "VinWonders - Grand World", "Địa Trung Hải - Cầu Hôn", "Lặn ngắm san hô", "Tour cano 3 đảo"], "imgs": ["https://rootytrip.com/wp-content/uploads/2025/02/phu-quoc-3-ngay-2-dem-tu-tuc.jpg", "https://rootytrip.com/wp-content/uploads/2025/02/du-lich-phu-quoc-3-ngay-2-dem-tu-tuc.jpg", "https://rootytrip.com/wp-content/uploads/2025/02/du-lich-phu-quoc-3-ngay-2-dem.jpg", "https://rootytrip.com/wp-content/uploads/2025/02/vinwonders-du-lich-phu-quoc-3-ngay-2-dem-tu-tuc.jpg", "https://rootytrip.com/wp-content/uploads/2025/02/tour-dao-du-lich-phu-quoc-3-ngay-2-dem-tu-tuc.jpg", "https://rootytrip.com/wp-content/uploads/2025/02/grand-world-du-lich-phu-quoc-3-ngay-2-dem-tu-tuc.jpg", "https://rootytrip.com/wp-content/uploads/2025/02/chua-ho-quoc-du-lich-phu-quoc-3-ngay-2-dem-tu-tuc.jpeg", "https://rootytrip.com/wp-content/uploads/2025/02/cho-an-thoi-du-lich-phu-quoc-3-ngay-2-dem-tu-tuc.jpg"], "days": []}, {"url": "https://rootytrip.com/san-pham/can-ho-hillside-phu-quoc/", "slug": "can-ho-hillside-phu-quoc", "name": "Combo Hillside Phú Quốc 2N1Đ Ngắm Pháo Hoa Từ Ban Công", "price": 1799000, "old": 2800000, "tag": "Giá tốt nhất", "items": ["Căn hộ có ban công view biển/ view pháo hoa", "Tour Cano 3 Đảo", "Chùa Hộ Quốc", "Lặn ngắm san hô", "Bãi Khem", "Thị Trấn Hoàng Hôn"], "imgs": ["https://rootytrip.com/wp-content/uploads/2025/02/phu-quoc-2-ngay-1-dem-hillside.jpg", "https://rootytrip.com/wp-content/uploads/2025/02/combo-phu-quoc-2-ngay-1-dem.jpg", "https://rootytrip.com/wp-content/uploads/2025/02/combo-phu-quoc-2-ngay-1-dem-hillside.jpg", "https://rootytrip.com/wp-content/uploads/2025/02/view-phong-can-ho-hillside-phu-quoc.jpg", "https://rootytrip.com/wp-content/uploads/2025/02/view-phao-ho-can-ho-hill-side-1.jpg", "https://rootytrip.com/wp-content/uploads/2025/02/view-phao-ho-can-ho-hill-side.jpg", "https://rootytrip.com/wp-content/uploads/2025/02/view-ban-ngay-phong-can-ho-hillside-phu-quoc.jpg", "https://rootytrip.com/wp-content/uploads/2025/02/phong-can-ho-hillside-phu-quoc-2.jpg"], "days": []}, {"url": "https://rootytrip.com/san-pham/combo-du-lich-phu-quoc-tu-tuc/", "slug": "combo-du-lich-phu-quoc-tu-tuc", "name": "Combo Phú Quốc 3N2Đ Tự Túc Vinpearl Chơi Trọn Vũ Trụ Vin", "price": 3300000, "old": 4800000, "tag": "GIẢM GIÁ", "items": ["VinWonders", "Vinpearl Safari", "Grand World", "KS Vin sang trọng", "Tour Cano 3 Đảo", "Chụp hình máy cơ & flycam"], "imgs": ["https://rootytrip.com/wp-content/uploads/2025/02/du-lich-phu-quoc-tu-tuc.jpg", "https://rootytrip.com/wp-content/uploads/2025/02/combo-phu-quoc-tu-tuc-1.jpg", "https://rootytrip.com/wp-content/uploads/2025/02/combo-du-lich-phu-quoc-tu-tuc-10.jpg", "https://rootytrip.com/wp-content/uploads/2023/10/sao.jpg", "https://rootytrip.com/wp-content/uploads/2025/02/grand-world-combo-du-lich-phu-quoc-tu-tuc.jpg", "https://rootytrip.com/wp-content/uploads/2025/02/an-trong-safari-combo-du-lich-phu-quoc-tu-tuc.jpg", "https://rootytrip.com/wp-content/uploads/2025/02/cong-vien-nuoc-combo-du-lich-phu-quoc-tu-tuc.jpg", "https://rootytrip.com/wp-content/uploads/2025/02/dong-vat-safari-combo-du-lich-phu-quoc-tu-tuc.jpg"], "days": [{"title": "Ngày 1 – Khởi động hành trình, vui chơi VinWonders", "lines": ["🚌 Đến Phú Quốc – về khách sạn Vin sang trọng bằng xe buýt miễn phí Khám phá VinWonders – công viên giải trí lớn nhất Việt Nam Tối check-in Grand World – thành phố không ngủ lung linh"]}, {"title": "Ngày 2 – Tour Cano 3 đảo & sống ảo cực chất", "lines": ["Chinh phục Tour Cano 3 đảo : lặn ngắm san hô, tắm biển, check-in cực chill Thưởng thức bữa trưa hải sản tươi ngon 🎁 Tặng kèm chụp hình sống ảo & combo miễn phí : nước uống, áo phao, kính lặn, bảo hiểm du lịch"]}, {"title": "Ngày 3 – Vinpearl Safari & tạm biệt đảo ngọc", "lines": ["Ăn sáng , làm thủ tục check-out khách sạn Gặp gỡ muôn loài tại Vinpearl Safari – vườn thú bán hoang dã lớn nhất Việt Nam Xe đưa ra sân bay/ bến tàu – kết thúc hành trình tuyệt vời"]}]}, {"url": "https://rootytrip.com/san-pham/combo-3n2d-vinpearl-resort-spa-buffet-3-bua/", "slug": "combo-3n2d-vinpearl-resort-spa-buffet-3-bua", "name": "Combo Vinpearl Phú Quốc 3 Ngày 2 Đêm – Resort & Spa", "price": 0, "old": 0, "tag": "Liên hệ", "items": ["Khách yêu thích", "VinWonders", "Vinpearl Safari", "Grand World", "Vinpearl Resort & Spa 5*", "→", "Bạn đang muốn đến Phú Quốc nhưng không biết bắt đầu từ đâu? ✔ Nên ở khách sạn nào? ✔ Đi đảo nào đẹp nhất? ✔ Có nên ghé VinWonders – Safari? ✔ Cần đặt xe, vé, ăn uống ra sao?"], "imgs": ["https://rootytrip.com/wp-content/uploads/2025/08/shown-once-combo-vinpearl-1.jpg", "https://rootytrip.com/wp-content/uploads/2025/08/xiec-chim-safari-combo-vinpearl-3.jpg", "https://rootytrip.com/wp-content/uploads/2025/08/show-tien-ca-vinwonders-combo-vinpearl-1.jpg", "https://rootytrip.com/wp-content/uploads/2023/10/sao.jpg", "https://rootytrip.com/wp-content/uploads/2025/08/ngoi-lang-bi-mat-vinwonders-combo-vinpearl.jpg", "https://rootytrip.com/wp-content/uploads/2025/08/safari-combo-vinpearl-1.jpg", "https://rootytrip.com/wp-content/uploads/2025/08/su-tu-safari-combo-vinpearl.jpg", "https://rootytrip.com/wp-content/uploads/2025/08/toan-thuy-cung-vinwonders-combo-vinpearl.jpg"], "days": [{"title": "✈️ Ngày 1: Check-in & Khám phá VinWonders Phú Quốc", "lines": ["Xe VinBus đón tại sân bay/bến tàu, đưa về khách sạn gửi hành lý/nhận phòng.", "Ăn buffet trưa tại khách sạn.", "Buổi chiều: Di chuyển đến VinWonders – công viên giải trí lớn nhất Việt Nam với hàng trăm trò chơi đẳng cấp quốc tế. Trải nghiệm: Cung điện Hải Vương – top 5 thủy cung lớn nhất thế giới.", "Khu phiêu lưu – cảm giác mạnh với tàu lượn, tháp rơi tự do.", "Công viên nước, thế giới cổ tích, làng bí mật.", "Ăn buffet tối tại khách sạn.", "Buổi tối tự do dạo biển hoặc thưởng thức cocktail tại bar."]}, {"title": "🐯 Ngày 2: Gặp gỡ thiên nhiên tại Vinpearl Safari", "lines": ["Ăn buffet sáng tại khách sạn.", "Xe VinBus đưa đến Vinpearl Safari – công viên bán hoang dã đầu tiên tại Việt Nam: Trải nghiệm xe chuyên dụng “Safari bus” ngắm nhìn sư tử, hổ, tê giác, hươu cao cổ…", "Xem show diễn chim đặc sắc và show biểu diễn thú cưng.", "Tham gia hoạt động cho voi, hươu cao cổ ăn.", "Ăn buffet trưa tại khách sạn.", "Buổi chiều: Tự do nghỉ dưỡng tại resort, tắm biển, hồ bơi hoặc tận hưởng spa.", "Ăn buffet tối tại khách sạn."]}, {"title": "🌅 Ngày 3: Tự do & Tạm biệt đảo ngọc", "lines": ["Ăn buffet sáng tại khách sạn.", "Tự do vui chơi, chụp hình, mua sắm đặc sản hoặc đăng ký thêm tour cano 3 đảo (Hòn Móng Tay – Hòn Gầm Ghì – Hòn Mây Rút).", "Làm thủ tục trả phòng. Xe VinBus đưa ra sân bay/bến tàu.", "Kết thúc kỳ nghỉ 3N2Đ tại Vinpearl Phú Quốc."]}]}, {"url": "https://rootytrip.com/san-pham/tour-phu-quoc-3-ngay-2-dem-o-vinpearl/", "slug": "tour-phu-quoc-3-ngay-2-dem-o-vinpearl", "name": "Tour Phú Quốc 3N2D ở Vinpearl: Chơi trọn Bắc – Nam đảo", "price": 0, "old": 0, "tag": "Liên hệ", "items": ["Khách yêu thích"], "imgs": ["https://rootytrip.com/wp-content/uploads/2024/04/tour-phu-quoc-3n2d-o-vinpearl-buffet-3-bua.jpg", "https://rootytrip.com/wp-content/uploads/2024/04/tour-phu-quoc-3n2d-o-vinpearl.jpg", "https://rootytrip.com/wp-content/uploads/2024/04/tour-phu-quoc-3n2d.jpg", "https://rootytrip.com/wp-content/uploads/2023/10/thoi-gian.jpg", "https://rootytrip.com/wp-content/uploads/2023/10/tien.jpg", "https://rootytrip.com/wp-content/uploads/2024/04/tour-phu-quoc-3n2d-o-vin-4.jpg", "https://rootytrip.com/wp-content/uploads/2024/04/tour-phu-quoc-3n2d-o-vin-8.jpg", "https://rootytrip.com/wp-content/uploads/2024/04/tour-phu-quoc-3n2d-o-vin-7.jpg"], "days": [{"title": "TOUR PHÚ QUỐC 3N2D Ở VIN BAO GỒM", "lines": ["Tour Phú Quốc 3N2D ở Vin của Rooty Trip bao gồm:", "1 đêm nghỉ dưỡng tại khách sạn VinHolidays Fiesta và 1 đêm tại Thị Trấn Hoàng Hôn", "2 bữa sáng tại các khách sạn", "2 bữa trưa đi kèm trong tour", "1 ngày trải nghiệm tour cano 3 đảo và 1 ngày khám phá Nam đảo", "Xe đón và tiễn sân bay", "Tour Phú Quốc 3N2D ở Vinpearl của Rooty Trip tặng đến hơn 1.000.000đ bao gồm:", "Vé vui chơi không giới hạn VinWonders Phú Quốc trị giá 950.000đ (vào cổng 1 lần)", "Vé tham quan Cầu Hôn Kiss Bridge trị giá 100.000đ", "Tour không bao gồm:", "Vé máy bay, vé tàu cao tốc", "Vé xem show hay các phát sinh ngoài chương trình tour"]}, {"title": "LỊCH TRÌNH TOUR PHÚ QUỐC 3N2D Ở VIN", "lines": ["Lịch trình Tour Phú Quốc 3N2D ở Vinpearl của Rooty Trip như sau:", "– Xe đón bạn tại sân bay", "– Check-in nhận phòng khách sạn VinHolidays Fiesta . Thỏa sức sử dụng các tiện ích khách sạn miễn phí như hồ bơi ngoài trời, xe điện,…", "Khách sạn VinHolidays Fiesta được thiết kế trang nhã, sang trọng", "– Di chuyển bằng xe buýt điện của khách sạn sang VinWonders Phú Quốc . Tự do khám phá công viên chủ đề lớn nhất Việt Nam, hàng đầu Đông Nam Á với nhiều trải nghiệm thú vị như:", "Đại lộ châu Âu với vạn góc sống ảo và mini show vui nhộn.", "Cung Điện Hải Vương mô hình rùa lớn nhất thế giới. Chiêm ngưỡng mái nhà chung của hàng ngàn sinh vật biển đầy sắc màu với 5 thế giới đại dương đầy sống động:", "Thế giới lạnh giá của gia đình chim cánh cụt", "Thế giới cá sắc màu, khám phá gần 18.000 sinh vật biển, có cả những loài cá quý hiếm trong sách đỏ như cá Hải Tượng ở sông Amazon, cá Vồ Cờ ở sông Mekong.", "Thế giới cá khổng lồ, tận mắt ngắm nhìn đại dương kỳ vĩ qua tấm kính Acrylic trong suốt, khổng lồ rộng tới 200m2.", "Thế giới cá mập – địa bàn của những “hung thần biển cả”. Hứa hẹn thỏa mãn đam mê thám hiểm đại dương kỳ thú của bạn.", "Thế giới sứa huyền ảo lung linh với hơn 1400 “vũ công” sứa biểu diễn.", "Chinh phục các trò chơi cảm giác mạnh cực cuốn như Cơn Thịnh Nộ Của Zeus, Đỉnh Obelisk, Đĩa Quay Siêu Tốc, Chiến binh đại bàng, Núi lửa kinh hoàng,…", "Vui chơi không giới hạn tại công viên nước với những đường trượt đầy “thách thức” như Nọc độc mãng xà, Sóng Thần Oahu,…", "Vé vui chơi không giới hạn tại VinWonders Phú Quốc được tặng hoàn toàn trong Tour Phú Quốc 3N2D ở Vin của Rooty Trip .", "Thỏa sức khám phá công viên chủ đề hàng đầu Đông Nam Á VinWonders Phú Quốc", "Bạn có thể ăn trưa gọi món hoặc buffet tại các nhà hàng trong khu VinWonders. Một số nhà hàng được du khách ưa chuộng trong VinWonders Phú Quốc như: Nhà hàng Gateway, nhà hàng Beirut Aladin, hay nhà hàng Deep Sea nằm ngay trong thủy cung để bạn vừa thưởng thức bữa trưa vừa xem show Nàng Tiên Cá,…", "– Chiều tối bạn có thể tự do khám phá thành phố không ngủ Grand World . Di chuyển hết sức dễ dàng vì khách sạn VinHolidays Fiesta nằm ngay trong Grand World.", "– Lấy cảm hứng từ nước Ý xinh đẹp, Grand World được ví như thiên đường vui chơi về đêm của Phú Quốc, với nhiều trải nghiệm không thể bỏ lỡ như:", "Chèo thuyền trên sông Venice, dạo quanh ngắm toàn cảnh thành phố không ngủ thơ mộng.", "Chụp hình sống ảo và chiêm ngưỡng các tác phẩm nghệ thuật độc nhất vô nhị tại Việt Nam như: Huyền Thoại Tre, Công viên nghệ thuật đương đại Urban Park, Bảo Tàng Gấu,…", "Buổi tối bạn ăn uống tự do. Có thể lựa chọn Bún Quậy Kiến Xây – đặc sản Phú Quốc, hay các gian hàng ẩm thực đường phố trong Grand World. Hoặc ăn tối tại một số nhà hàng hải sản địa phương ở Gành Dầu cũng là một gợi ý cho bạn.", "Grand World như một nước Ý thu nhỏ giữa lòng đảo Phú Quốc", "– Kết thúc ngày đầu tiên, bạn về khách sạn nghỉ ngơi, chuẩn bị cho hành trình ngày thứ 2 khám phá Nam đảo cùng Rooty Trip Phú Quốc.", "– Sau khi dùng bữa sáng, bạn check-out khách sạn VinHolidays Fiesta. Xe của Rooty Trip sẽ đón bạn di chuyển xuống Nam đảo Phú Quốc để tham gia Tour cano 3 đảo – một tour “must-have” nhất định phải thử khi du lịch trải nghiệm tại Phú Quốc.", "– Với lịch trình tham quan 3 hòn đảo xinh đẹp nhất Nam đảo gồm: hòn Móng Tay, hòn Mây Rút Trong, hòn Gầm Ghì, bạn sẽ được:", "Chụp hình không giới hạn với máy cơ, quay video flycam, khoe dáng cực cháy với bikini bên ván sup.", "Tham gia các trò chơi thể thao nước như lái moto nước, dù lượn, phao chuối,… (Chi phí tự túc)", "Thưởng thức bữa trưa tại nhà hàng trên đảo với menu đa dạng hải sản, trái cây và nước uống. (Bữa ăn đã bao gồm trong tour)", "Khám phá đáy biển với trang thiết bị lặn đầy đủ như áo phao, kính lặn, ống thở.", "Chụp hình và lặn ngắm san hô thỏa thích trong Tour Cano 3 Đảo của Rooty Trip Phú Quốc", "– Tham quan công viên bảo tồn san hô, ngôi nhà của hơn 300 loài san hô, hải quỳ và sinh vật biển. Khám phá đại dương siêu thực với hoạt động Seawalker (hay còn gọi là Đi bộ dưới đáy biển). (Chi phí tự túc)", "– Buổi chiều, cano sẽ đưa bạn trở về Thị Trấn Hoàng Hôn và check-in tại khách sạn tại khu vực này.", "Nghỉ dưỡng tại các khách sạn ở Thị Trấn Hoàng Hôn để bạn dễ dàng khám phá trọn vẹn nơi này", "– Với vị trí đắc địa tại Thị Trấn Hoàng Hôn (Sunset Town), du khách có thể đễ dàng tham gia vào nhiều hoạt động thú vị và miễn phí như:", "Tham quan Cầu Hôn Phú Quốc Kiss Bridge, tận hưởng hoàng hôn và biển trời Nam đảo bất tận từ tọa độ trên cầu. Vé tham quan Cầu Hôn trị giá 100.000đ/người được tặng kèm trong Tour Phú Quốc 3N2D ở Vin của Rooty Trip.", "Xem màn trình diễn thể thao nước mạo hiểm, nơi các vận động viên chuyên nghiệp so tài điêu luyện trên Jetski và Flyboard. (Show diễn miễn phí hàng ngày)", "Xem show Múa Rối tại sân khấu thủy đình ngay trên bãi biển Sunset Town.", "Dạo chơi ở Chợ đêm sáng tạo VUIFest với nhiều món ăn đường phố đa dạng và các mini show sôi động như Hip Hop, Loảng Xoảng Show,…", "Xem show đa phương tiện đẳng cấp thế giới Nụ Hôn Của Biển Cả Kiss Of The Sea, với sự kết hợp hoàn hảo của âm thanh, ánh sáng và 3 mái vòm phun nước đầy ấn tượng.", "Thưởng thức màn bắn pháo hoa tầm cao kéo dài 7 phút hoàn toàn miễn phí ngay trên bãi biển.", "Chill đêm tại các quán cà phê bar thú vị hoặc quay về khách sạn nghỉ ngơi, thư giãn.", "Lưu ý: Các show diễn ở Thị Trấn Hoàng Hôn (Sunset Town) được vận hành theo chính sách của Sungroup và có thể thay đổi thời gian, giá vé tùy thời điểm. Liên hệ với Rooty Trip để được thông tin chi tiết và mới nhất.", "– Sáng hôm sau, sau khi dùng bữa sáng đã bao gồm trong tour tại khách sạn, bạn có thể tranh thủ đi chụp hình tại các điểm sống ảo thú vị trong Thị Trấn Hoàng Hôn như Tháp Bút Chì, Đấu Trường La Mã, Thang Rồng, Tháp Đồng Hồ,… Sau đó xe của Rooty Trip sẽ đón bạn đi tham quan một số điểm đến nổi tiếng nhất phía Nam đảo Phú Quốc như:", "Chùa Hộ Quốc: Ngôi chùa lớn nhất Phú Quốc với vị trí vô cùng đặc biệt khi tựa lưng vào núi, phía trước hướng ra biển lớn.", "Bãi Sao: Được mệnh danh là nàng thơ của Phú Quốc với bãi cát mịn, biển xanh, ít sóng và đá ngầm. Tắm biển, chụp hình hay tham gia các trò thể thao nước tại đây là vô cùng hấp dẫn. (Chi phí phát sinh tự túc).", "Ăn trưa tại nhà hàng trên bãi biển tại Bãi Sao với menu gia đình đa dạng, không gian thoáng mát, phục vụ chu đáo. (Bữa ăn đã bao gồm trong tour)", "– Buổi chiều, xe của Rooty Trip sẽ tiễn bạn ra sân bay. Kết thúc hành trình khám phá trọn vẹn Bắc và Nam đảo với Tour Phú Quốc 3N2D ở Vin của Rooty Trip.", "Nam đảo đẹp bình yên với nhiều điểm đến lý tưởng", "Lưu ý: Lịch trình có thể thay đổi nhằm đảm bảo trải nghiệm tối ưu cho du khách."]}, {"title": "CHÍNH SÁCH GIÁ", "lines": ["Tour Phú Quốc 3N2D ở Vinpearl của Rooty Trip với giá siêu ưu đãi:", "Người lớn: 3.500.000đ", "Trẻ em: Liên hệ (Tùy vào độ tuổi và chiều cao của bé)", "Giá lữ hành (áp dụng cho đoàn, công ty, gia đình lớn,…): Liên hệ để được giá tốt nhất", "Bảng so sánh giá nếu đặt lẻ dịch vụ và đặt tour trọn gói tại Rooty Trip Phú Quốc:", "Đặt Tour Phú Quốc 3N2D ở Vin của Rooty Trip giúp bạn tiết kiệm rất nhiều so với tự đi. Ngoài ra, khi đặt dịch vụ với Rooty Trip, đội ngũ tư vấn viên sẽ hỗ trợ nhiệt tình 24/7 các vấn đề trong suốt lịch trình của bạn. Đảm bảo cho bạn trải nghiệm trọn vẹn và hài lòng nhất.", "Đối với trẻ em, giá vé tùy thuộc vào chiều cao và độ tuổi của bé. Quý khách vui lòng để lại thông tin tại đây hoặc liên hệ với Rooty Trip để được tư vấn chi tiết nhất:", "Số điện thoại: +84 886 068 886 (hotline, Zalo, WhatsApp)", "Website: rootytrip.com", "Facebook: https://www.facebook.com/rootytripphuquoc"]}]}, {"url": "https://rootytrip.com/san-pham/combo-du-lich-phu-quoc-3n2d-tu-tuc-gia-tot/", "slug": "combo-du-lich-phu-quoc-3n2d-tu-tuc-gia-tot", "name": "Combo Phú Quốc 3N2Đ Tự Túc Giá Rẻ – Trung Tâm Phố", "price": 0, "old": 0, "tag": "Liên hệ", "items": ["Tự do, tự túc"], "imgs": ["https://rootytrip.com/wp-content/uploads/2024/10/du-lich-phu-quoc-tu-tuc-7.jpg", "https://rootytrip.com/wp-content/uploads/2024/10/du-lich-phu-quoc-tu-tuc-5.jpg", "https://rootytrip.com/wp-content/uploads/2024/10/du-lich-phu-quoc-tu-tuc-1.jpg", "https://rootytrip.com/wp-content/uploads/2024/10/du-lich-phu-quoc-tu-tuc-6.jpg", "https://rootytrip.com/wp-content/uploads/2024/10/du-lich-phu-quoc-tu-tuc-9.jpg", "https://rootytrip.com/wp-content/uploads/2024/10/du-lich-phu-quoc-tu-tuc-8.jpg", "https://rootytrip.com/wp-content/uploads/2024/10/du-lich-phu-quoc-tu-tuc-4.jpg", "https://rootytrip.com/wp-content/uploads/2024/10/du-lich-phu-quoc-tu-tuc-3.jpg"], "days": []}, {"url": "https://rootytrip.com/san-pham/du-lich-phu-quoc-tu-tuc/", "slug": "du-lich-phu-quoc-tu-tuc", "name": "Du Lịch Phú Quốc Tự Túc – Khám Phá Đảo Ngọc Trọn Vẹn", "price": 0, "old": 0, "tag": "Liên hệ", "items": ["Tự do, tự túc"], "imgs": ["https://rootytrip.com/wp-content/uploads/2024/10/du-lich-phu-quoc-tu-tuc-9.jpg", "https://rootytrip.com/wp-content/uploads/2024/10/du-lich-phu-quoc-tu-tuc-8.jpg", "https://rootytrip.com/wp-content/uploads/2024/10/du-lich-phu-quoc-tu-tuc-3.jpg", "https://rootytrip.com/wp-content/uploads/2023/10/sao.jpg", "https://rootytrip.com/wp-content/uploads/2024/10/du-lich-phu-quoc-tu-tuc-7.jpg", "https://rootytrip.com/wp-content/uploads/2024/10/du-lich-phu-quoc-tu-tuc-5.jpg", "https://rootytrip.com/wp-content/uploads/2024/10/du-lich-phu-quoc-tu-tuc-1.jpg", "https://rootytrip.com/wp-content/uploads/2024/10/du-lich-phu-quoc-tu-tuc-6.jpg"], "days": []}]}, "tour_g4": {"nguon": "Nội dung, ảnh, lịch trình, thực đơn, bao gồm: https://rootytrip.com/san-pham/tour-cano-3-dao-phu-quoc/ (lấy 09/12/2026). Giá, cọc, hủy, phụ thu, trẻ em: wiki 02.1 Tour cano 4 đảo Nam đảo (G4/V4), hiệu lực 15/10/2026, cập nhật 25/10/2026; ngày lễ: 01.1 CSBH chung.", "name": "Tour 3 Đảo Phú Quốc – Khám Phá Đảo Đẹp Như Maldives", "short": "Tour 3 Đảo Phú Quốc (G4/V4)", "rating": "5", "reviews": "4", "lead": "Tour 3 đảo Nam Phú Quốc bằng cano cao tốc: lặn ngắm san hô, chụp ảnh và flycam miễn phí, ăn trưa trên đảo", "intro": ["Nếu đã đến Phú Quốc mà chưa một lần trải nghiệm tour 3 đảo, bạn đã bỏ lỡ phần đẹp nhất của hòn đảo này.", "Hành trình cùng Rooty Trip không chỉ đơn giản là đi tham quan, mà là chuyến đi đưa bạn rời xa những nơi đông đúc để chạm đến những bãi biển trong veo, nơi nước xanh đến mức nhìn thấy tận đáy và từng rạn san hô hiện ra rõ nét dưới ánh nắng.", "Bạn sẽ được lướt cano giữa biển trời mênh mông, check-in tại những hòn đảo đẹp như Maldives, thả mình trên bãi cát trắng, và lưu lại những khoảnh khắc đáng nhớ bằng flycam chuyên nghiệp."], "highlights": ["Di chuyển bằng cano cao tốc hiện đại, tiết kiệm thời gian", "Check-in các hòn đảo đẹp nhất Nam Phú Quốc", "Lặn ngắm san hô tự nhiên cực đẹp", "Tặng chụp ảnh máy cơ & quay flycam miễn phí", "Trải nghiệm SUP giữa làn nước xanh ngọc", "Thưởng thức bữa trưa hải sản trên đảo", "Hướng dẫn viên nhiệt tình, hỗ trợ chụp ảnh xuyên tour"], "itinerary": [{"time": "07:30 – 08:00", "title": "Đón khách", "text": "Xe và hướng dẫn viên Rooty Trip đón quý khách tại khách sạn khu vực trung tâm Phú Quốc, bắt đầu hành trình khám phá biển đảo phía Nam."}, {"time": "08:00 – 08:30", "title": "Tham quan Ngọc Trai", "text": "Đoàn tham quan trung tâm trưng bày và mua sắm Ngọc Trai Phú Quốc, đồng thời tập trung khách trước khi tiếp tục di chuyển đến cảng."}, {"time": "09:15", "title": "Đến bến cảng", "text": "Đoàn đến bến cảng, chuẩn bị lên cano và bắt đầu hành trình khám phá các đảo."}, {"time": "09:30", "title": "Công viên san hô", "text": "Tham quan khu vực Công viên san hô, trải nghiệm lặn ngắm san hô (snorkeling). Có thể chọn đi bộ dưới đáy biển (Seawalker) – chi phí tự túc."}, {"time": "Buổi sáng", "title": "Hòn Mây Rút Ngoài", "text": "Tự do tắm biển, thư giãn và check-in. Chụp ảnh và flycam lưu giữ khoảnh khắc trong hành trình."}, {"time": "Buổi trưa", "title": "Hòn Mây Rút / Hòn Móng Tay – Ăn trưa trên đảo", "text": "Tùy điều kiện thời tiết và tình hình thực tế. Tắm biển, tự do tham quan, thưởng thức bữa trưa trên đảo và nghỉ ngơi."}, {"time": "Buổi chiều", "title": "Hòn Gầm Ghì / Hòn Buồm", "text": "Tùy điều kiện thời tiết và tình hình thực tế. Trải nghiệm lặn ngắm san hô tự nhiên, khám phá hệ sinh thái biển Phú Quốc."}, {"time": "15:00", "title": "Trở về bến cảng", "text": "Cano đưa đoàn trở lại bến cảng. Xe và hướng dẫn viên đón khách để trở về khu vực trung tâm."}, {"time": "16:00", "title": "Về khách sạn", "text": "Xe đưa quý khách trở về khách sạn khu vực trung tâm Phú Quốc, kết thúc hành trình."}], "menu": ["Lẩu cá bớp", "Sò nướng mỡ hành", "Tôm hấp hoặc tôm nướng", "Mực xào chua ngọt", "Cá kho tộ", "Trứng chiên", "Cơm trắng", "Trái cây tráng miệng"], "included": ["Xe đưa đón theo chương trình", "Cano cao tốc đời mới", "Hướng dẫn viên du lịch", "Vé tham quan các điểm trong lịch trình", "Kính lặn, áo phao, ống thở", "Chụp ảnh máy cơ & quay flycam", "Bữa trưa trên đảo", "Nước suối & dừa tươi", "Bảo hiểm du lịch"], "excluded": ["Vé đi bộ dưới đáy biển Seawalker", "Dịch vụ do bên thứ ba cung cấp (ví dụ lặn biển)", "Các phát sinh ngoài chương trình tour"], "policy": [["Chốt đặt online", "15h ngày trước ngày đi (giờ Việt Nam); sau 15h vui lòng gọi hotline kiểm tra chỗ"], ["Đặt cọc", "Tối thiểu 30% giá trị tour; phần còn lại thanh toán vào đầu tour, kèm phụ thu phát sinh trong ngày đi"], ["Hủy tour", "Miễn phí nếu hủy trước 22h ngày trước ngày đi; hủy sau 22h thu 100% số tiền đã thu"], ["Dời ngày", "Dời tối đa 1 lần; đã dời mà hủy thu 100% tiền cọc"], ["Ngày lễ", "Giá sau ưu đãi × 1,2 (+20%) các ngày 30/4, 1/5, 2/9/2026 · 1/1/2027 · 30/4, 1/5, 2/9/2027. Tết Nguyên Đán 2027 (5–10/2) liên hệ báo giá"], ["Khách cũ", "Giảm thêm 10% trên giá bán, tính sau các ưu đãi khác"]], "notes": [["Em bé dưới 1m", "Miễn phí"], ["Trẻ em 1m – dưới 1m4", "Tính 1/2 vé"], ["Từ 1m4 trở lên", "Tính vé người lớn"], ["Nên mang", "Kem chống nắng, mũ, đồ bơi, kính mát; quần áo nhẹ, thoải mái"], ["Lưu ý", "Snorkeling không khuyến khích phụ nữ có thai, người có bệnh tim mạch. Lịch trình có thể thay đổi theo thời tiết. Khách ăn chay vui lòng báo trước"]], "gallery": [{"img": "https://rootytrip.com/wp-content/uploads/2022/10/hon-mong-tay-tour-dao-phu-quoc.jpg", "cap": "Hòn Móng Tay – tour 3 đảo Phú Quốc"}, {"img": "https://rootytrip.com/wp-content/uploads/2022/10/chup-sup-may-rut-ngoai-phu-quoc.jpg", "cap": "Chụp SUP tại Hòn Mây Rút Ngoài"}, {"img": "https://rootytrip.com/wp-content/uploads/2022/10/lan-ngam-san-ho-hon-gam-ghi-phu-quoc.jpg", "cap": "Lặn ngắm san hô tại Hòn Gầm Ghì"}, {"img": "https://rootytrip.com/wp-content/uploads/2022/10/chup-anh-hon-may-rut-trong.jpg", "cap": "Check-in Hòn Mây Rút Trong"}, {"img": "https://rootytrip.com/wp-content/uploads/2022/10/an-trua-tour-dao-phu-quoc.jpg", "cap": "Ăn trưa trên đảo"}, {"img": "https://rootytrip.com/wp-content/uploads/2022/10/di-chuyen-cano-tour-dao-phu-quoc.jpg", "cap": "Di chuyển bằng cano cao tốc"}]}, "google": {"nguon": "Google Maps · Rooty Trip Phú Quốc (191 Trần Hưng Đạo) · lấy ngày 09/12/2026 — chép nguyên văn, đoạn lược ghi «…»", "url": "https://maps.google.com/?cid=5099710776259024009", "diem": "4,8", "so_danh_gia": "1.078", "reviews": [{"name": "Nguyet Pham", "stars": 5, "time": "6 tháng trước", "tour": "Tour 3 đảo", "text": "Mình book tour 3 đảo và đi với bạn Minh. Lúc đầu mình cũng không hy vọng nhiều nhưng ai ngờ thích quá trời. Nhà mình đi có 3 bạn nhỏ nên bạn tour cũng rất để ý giúp mình. Xe đón tận ks mình ở, rất đúng giờ nha. … các bạn photo bên Rooty thì siêu nhiệt tình, quay chụp fancam đủ hết."}, {"name": "Thị Kim Anh Bùi", "stars": 5, "time": "một tháng trước", "tour": "Tour 3 đảo", "text": "… trải nghiệm lần này với Root Trip mình khá hài lòng. Các bạn tour guide cực kỳ nhiệt tình, chu đáo và chăm sóc khách rất tốt. … Đặc biệt lúc lặn ngắm san hô, các bạn còn lặn xuống mò ốc lên cho mình xem, rất đáng yêu."}, {"name": "Tâm Thanh", "stars": 5, "time": "một tháng trước", "tour": "", "text": "Rcm mn book tour bên này nhé, uy tín, nhân viên hỗ trợ nhiệt tình, tour đi ok không bị dồn dập lại còn chill 🫶🏻🫶🏻"}, {"name": "Pe Gau", "stars": 5, "time": "5 tháng trước", "tour": "tour 4ngày 3 đêm", "text": "Gia đình book tour 4ngày 3 đêm . Bên cty rooty rất tuyệt vời. Hdv Phi rất nhiệt tình và vui vẻ. Có dịp quay lại phú quốc sẽ ủng hộ Rooty tiếp."}, {"name": "Khánh Trâm Nguyễn", "stars": 5, "time": "6 tháng trước", "tour": "", "text": "Lần đầu tiên đến với Rooty thật sự không làm mình thất vọng. Rooty sắp xếp chu đáo mọi thứ , các bạn admin và hdv thân thiện, dễ thương, chiều khách vô cùng và đặc biệt làm mình ấn tượng nhất là Rooty rất có tâm khi lo bữa ăn rất đầy đủ và không phải nói là nhiều luôn ấy chứ. Hi vọng trong tương lai không xa sẽ tái ngộ lại Rooty nhiều lần nữa."}, {"name": "Kimha Tran", "stars": 5, "time": "Thời gian chỉnh sửa: 2 tuần trước", "tour": "", "text": "Tổ chức tour chuyên nghiệp, đúng giờ. HDV nhiệt tình."}, {"name": "Amelie Nguyen", "stars": 5, "time": "Thời gian chỉnh sửa: 2 tuần trước", "tour": "", "text": "Tour cùng a HDV 7 baby nhiệt tình, uy tín. Vui và chụp ảnh có tâm hết sức luôn.\nTour đi các rặng san hô rất đẹp, ăn uống cơ bản no nhé cả nhà\nHighly recommend!!!"}, {"name": "Xuyên Mỹ", "stars": 5, "time": "2 tháng trước", "tour": "Tour 3 đảo", "text": "Tour 3 đảo rất vui và cảnh đẹp. Có hdv, thợ chụp ảnh rất chu đáo."}, {"name": "Hồng Hậu Phạm", "stars": 5, "time": "2 tháng trước", "tour": "4n3đ", "text": "GĐ mình vua có chuyến du lich 4n3đ tại Phú Quoc cùng với HDV Phi Cty rooty trip HDV phục vụ gia đình nguo già va trẻ em rat chu đáo, cham sóc tận tình, huong dẩn tham quan rat chi tiet, chuyến di cua gia đình rat vui và ý nghĩa , cảm ơn Cty rooty trip và HDV Phi , sẻ gioi thieu them nhiều bạn bè biết đến Rooty trip"}, {"name": "Vu Long Banh", "stars": 5, "time": "3 tháng trước", "tour": "Tour đảo", "text": "Tour đảo xuất sắc hdv Tracy siêu dễ thương"}, {"name": "Ngọc Bích", "stars": 5, "time": "9 tháng trước", "tour": "tour cano đảo cáp treo", "text": "Bên tour rất nice luôn mọi người ơi. Mình book tour cano đảo cáp treo. Tour sắp xếp được nhiều điểm đẹp, chi phí quá hợp lý. Các bạn nhân viên cực kì nhiệt tình và takecare khách cực tốt. Làm việc rất chuyên nghiệp. Quan tâm khách và nhân viên vui tính, chủ động chụp ảnh hộ mình lun. Bạn Mạnh và Chiêm 100 điểm nha sốp ơii"}, {"name": "Yuu Ly", "stars": 5, "time": "một năm trước", "tour": "4 đảo + cáp treo Hòn Thơm", "text": "Chuyến đi tham quan 4 đảo + cáp treo Hòn Thơm rất thú vị, bạn hdv Tèo rất nhiệt tình, thân thiện và hài hước."}, {"name": "MyLinh Tran", "stars": 5, "time": "một năm trước", "tour": "tour cano đảo và cáp treo Hòn Thơm", "text": "Mình đi tour cano đảo và cáp treo Hòn Thơm của cty Roty Trip rất vui , hướng dẫn viên là bạn Minh dễ thương , nhiệt tình lắm luôn ạ."}]}}, KS = [
 {
  "id": "ks1",
  "name": "Wyndham Garden",
  "stars": 4,
  "starType": "4 Sao",
  "area": "Bắc Đảo / Vinpearl",
  "address": "Bai Dai Area, Gành Dầu",
  "rooms": [
   "Superior",
   "Twin",
   "Suite",
   "Family"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Khu vui chơi trẻ em"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "14:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 45,
   "VinWonders": 15,
   "cảng An Thới": 60,
   "Sunset Town": 60
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": true
 },
 {
  "id": "ks2",
  "name": "Wyndham Grand",
  "stars": 5,
  "starType": "5 Sao",
  "area": "Bắc Đảo / Vinpearl",
  "address": "Bãi Dài, Gành Dầu",
  "rooms": [
   "Superior",
   "Twin",
   "Suite",
   "Villa"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Khu vui chơi trẻ em",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "14:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 45,
   "VinWonders": 15,
   "cảng An Thới": 60,
   "Sunset Town": 60
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": true
 },
 {
  "id": "ks3",
  "name": "Times Corner Sorrento",
  "stars": 3,
  "starType": "3 Sao",
  "area": "An Thới / Địa Trung Hải",
  "address": "201 Sorrento, Sunset Town",
  "rooms": [
   "Superior",
   "Twin",
   "Suite",
   "Family"
  ],
  "amenities": [
   "Hồ bơi"
  ],
  "breakfast": "Ăn sáng gọi món",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 35,
   "VinWonders": 60,
   "cảng An Thới": 15,
   "Sunset Town": 0
  },
  "cancel": "Huỷ miễn phí trước 14 ngày",
  "top": true
 },
 {
  "id": "ks4",
  "name": "Times Corner Amalfi",
  "stars": 4,
  "starType": "4 Sao",
  "area": "An Thới / Địa Trung Hải",
  "address": "50 Đ. Amalfi, An Thới",
  "rooms": [
   "Superior",
   "Twin",
   "Suite",
   "Family"
  ],
  "amenities": [
   "Hồ bơi"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 35,
   "VinWonders": 60,
   "cảng An Thới": 15,
   "Sunset Town": 0
  },
  "cancel": "Huỷ miễn phí trước 14 ngày",
  "top": true
 },
 {
  "id": "ks5",
  "name": "Praha Hotel",
  "stars": 3,
  "starType": "3 Sao",
  "area": "Dương Đông",
  "address": "Tổ 2, Khu Phố Cửa Lấp, Dương Tơ",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family"
  ],
  "amenities": [
   "Hồ bơi"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "14:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 15,
   "sân bay": 20,
   "VinWonders": 45,
   "cảng An Thới": 45,
   "Sunset Town": 35
  },
  "cancel": "Huỷ miễn phí trước 14 ngày",
  "top": true
 },
 {
  "id": "ks6",
  "name": "Daystar Hotel",
  "stars": 3,
  "starType": "3 Sao",
  "area": "Dương Đông",
  "address": "69b Đường Trần Hưng Đạo",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family"
  ],
  "amenities": [
   "Hồ bơi"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 7,
   "sân bay": 20,
   "VinWonders": 40,
   "cảng An Thới": 40,
   "Sunset Town": 30
  },
  "cancel": "Huỷ phòng mất 100% tiền phòng",
  "top": true
 },
 {
  "id": "ks7",
  "name": "Lyn Hotel 2",
  "stars": 3,
  "starType": "3 Sao",
  "area": "An Thới / Địa Trung Hải",
  "address": "Số 35 Đ. Amalfi, thị trấn Địa Trung Hải",
  "rooms": [
   "Superior",
   "Triple",
   "Family"
  ],
  "amenities": [],
  "breakfast": "Ăn sáng gọi món",
  "checkin": "14:30",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 35,
   "VinWonders": 60,
   "cảng An Thới": 15,
   "Sunset Town": 0
  },
  "cancel": "Huỷ miễn phí trước 5 ngày",
  "top": true
 },
 {
  "id": "ks8",
  "name": "Casepia Sorrento",
  "stars": 3,
  "starType": "3 Sao",
  "area": "An Thới / Địa Trung Hải",
  "address": "302 - 304 đường Sorrento, An Thới",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family"
  ],
  "amenities": [
   "Hồ bơi"
  ],
  "breakfast": "Ăn sáng gọi món",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 35,
   "VinWonders": 60,
   "cảng An Thới": 15,
   "Sunset Town": 0
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": true
 },
 {
  "id": "ks9",
  "name": "Casepia Tòa 2 Duo",
  "stars": 3,
  "starType": "3 Sao",
  "area": "An Thới / Địa Trung Hải",
  "address": "235 - 237 đường Sorrento",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family"
  ],
  "amenities": [
   "Hồ bơi"
  ],
  "breakfast": "Ăn sáng gọi món",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 35,
   "VinWonders": 60,
   "cảng An Thới": 15,
   "Sunset Town": 0
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": true
 },
 {
  "id": "ks10",
  "name": "Grand Bay",
  "stars": 3,
  "starType": "3 Sao",
  "area": "Bắc Đảo / Vinpearl",
  "address": "Grand World, KS 4.1.41, Phú Quốc",
  "rooms": [
   "Superior",
   "Twin",
   "Suite"
  ],
  "amenities": [],
  "breakfast": "Ăn sáng buffet",
  "checkin": "14:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 45,
   "VinWonders": 15,
   "cảng An Thới": 60,
   "Sunset Town": 60
  },
  "cancel": "Huỷ miễn phí trước 03-05 ngày",
  "top": false
 },
 {
  "id": "ks11",
  "name": "Boss Hotel",
  "stars": 3,
  "starType": "3 Sao",
  "area": "Bắc Đảo / Vinpearl",
  "address": "KS4.04 Grandworld, Tổ 1, Phú Quốc",
  "rooms": [
   "Superior",
   "Twin",
   "Family"
  ],
  "amenities": [],
  "breakfast": "Ăn sáng buffet",
  "checkin": "14:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 45,
   "VinWonders": 15,
   "cảng An Thới": 60,
   "Sunset Town": 60
  },
  "cancel": "Huỷ miễn phí trước 03-05 ngày",
  "top": false
 },
 {
  "id": "ks12",
  "name": "Movenpick",
  "stars": 5,
  "starType": "5 Sao",
  "area": "Bắc Đảo / Vinpearl",
  "address": "Cửa Dương, Phú Quốc, Kiên Giang, Việt Nam",
  "rooms": [
   "Superior",
   "Twin",
   "Suite",
   "Family",
   "Villa"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Khu vui chơi trẻ em",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 20,
   "sân bay": 40,
   "VinWonders": 25,
   "cảng An Thới": 60,
   "Sunset Town": 60
  },
  "cancel": "Huỷ miễn phí trước 14 ngày",
  "top": false
 },
 {
  "id": "ks13",
  "name": "Sheraton",
  "stars": 5,
  "starType": "5 Sao",
  "area": "Bắc Đảo / Vinpearl",
  "address": "Bai Dai Area, Phu Quoc Special Zone, Tp. Phú Quốc,",
  "rooms": [
   "Superior",
   "Twin",
   "Suite",
   "Family",
   "Villa"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Khu vui chơi trẻ em",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 40,
   "sân bay": 50,
   "VinWonders": 10,
   "cảng An Thới": 70,
   "Sunset Town": 60
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": false
 },
 {
  "id": "ks14",
  "name": "Vinholiday",
  "stars": 3,
  "starType": "3 Sao",
  "area": "Dương Đông",
  "address": "Khu du lịch Bãi Dài, Đặc khu, Phú Quốc",
  "rooms": [
   "Superior",
   "Twin",
   "Family"
  ],
  "amenities": [
   "Hồ bơi"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "14:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 45,
   "VinWonders": 15,
   "cảng An Thới": 60,
   "Sunset Town": 60
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": false
 },
 {
  "id": "ks15",
  "name": "Meliá Vinpearl",
  "stars": 5,
  "starType": "5 Sao",
  "area": "Bắc Đảo / Vinpearl",
  "address": "Cửa Cạn - Gành Dầu Bai Dai",
  "rooms": [
   "Superior",
   "Twin",
   "Suite",
   "Family",
   "Villa"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Khu vui chơi trẻ em",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 45,
   "VinWonders": 15,
   "cảng An Thới": 60,
   "Sunset Town": 60
  },
  "cancel": "Huỷ miễn phí trước 14 ngày",
  "top": false
 },
 {
  "id": "ks16",
  "name": "Vinpearl Resort & Spa",
  "stars": 5,
  "starType": "5 Sao",
  "area": "Bắc Đảo / Vinpearl",
  "address": "Bãi Dài, Gành Dầu, Phú Quốc",
  "rooms": [
   "Superior",
   "Twin",
   "Suite",
   "Family"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Khu vui chơi trẻ em",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 45,
   "VinWonders": 15,
   "cảng An Thới": 60,
   "Sunset Town": 60
  },
  "cancel": "Huỷ miễn phí trước 14 ngày",
  "top": false
 },
 {
  "id": "ks17",
  "name": "Radisson Blu",
  "stars": 5,
  "starType": "5 Sao",
  "area": "Bắc Đảo / Vinpearl",
  "address": "Bai Dai Area, Phú Quốc",
  "rooms": [
   "Superior",
   "Twin",
   "Suite",
   "Family",
   "Villa"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Khu vui chơi trẻ em",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 35,
   "sân bay": 50,
   "VinWonders": 15,
   "cảng An Thới": 70,
   "Sunset Town": 65
  },
  "cancel": "Huỷ miễn phí trước 14 ngày",
  "top": false
 },
 {
  "id": "ks18",
  "name": "Tahiti Beach",
  "stars": 4,
  "starType": "4 Sao",
  "area": "Dương Đông",
  "address": "92A Đường Trần Hưng Đạo, Dương Tơ",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family",
   "Villa"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "14:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 10,
   "sân bay": 20,
   "VinWonders": 40,
   "cảng An Thới": 45,
   "Sunset Town": 35
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": false
 },
 {
  "id": "ks19",
  "name": "Homestead",
  "stars": 3,
  "starType": "3 Sao",
  "area": "Dương Đông",
  "address": "Tổ 2, ấp Cửa Lấp, Dương Tơ, Phú Quốc",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Family"
  ],
  "amenities": [
   "Hồ bơi"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 10,
   "sân bay": 15,
   "VinWonders": 40,
   "cảng An Thới": 50,
   "Sunset Town": 30
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": false
 },
 {
  "id": "ks20",
  "name": "Thiên Thanh",
  "stars": 4,
  "starType": "4 Sao",
  "area": "Dương Đông",
  "address": "78 Đường Trần Hưng Đạo, Khu phố 07",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family",
   "Villa"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Khu vui chơi trẻ em",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 0,
   "sân bay": 15,
   "VinWonders": 40,
   "cảng An Thới": 50,
   "Sunset Town": 30
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": false
 },
 {
  "id": "ks21",
  "name": "An Phú",
  "stars": 3,
  "starType": "3 Sao",
  "area": "Dương Đông",
  "address": "185 Đ. 30 Tháng 4, TT. Dương Đông",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Family"
  ],
  "amenities": [],
  "breakfast": "Ăn sáng buffet",
  "checkin": "14:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 0,
   "sân bay": 20,
   "VinWonders": 35,
   "cảng An Thới": 50,
   "Sunset Town": 40
  },
  "cancel": "Huỷ miễn phí trước 20 ngày",
  "top": false
 },
 {
  "id": "ks22",
  "name": "Home Park",
  "stars": 3,
  "starType": "3 Sao",
  "area": "Dương Đông",
  "address": "Hẻm 124 Đường Trần Hưng Đạo,",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Family"
  ],
  "amenities": [],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 5,
   "sân bay": 20,
   "VinWonders": 35,
   "cảng An Thới": 50,
   "Sunset Town": 40
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": false
 },
 {
  "id": "ks23",
  "name": "PureJoy",
  "stars": 3,
  "starType": "3 Sao",
  "area": "Dương Đông",
  "address": "Đ. 30 Tháng 4, TT. Dương Đông",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Family"
  ],
  "amenities": [],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 0,
   "sân bay": 25,
   "VinWonders": 35,
   "cảng An Thới": 50,
   "Sunset Town": 40
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": false
 },
 {
  "id": "ks24",
  "name": "Santa Resort",
  "stars": 3,
  "starType": "3 Sao",
  "area": "Dương Đông",
  "address": "16, Suối Mây",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Family"
  ],
  "amenities": [
   "Hồ bơi"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 15,
   "sân bay": 15,
   "VinWonders": 45,
   "cảng An Thới": 40,
   "Sunset Town": 30
  },
  "cancel": "",
  "top": false
 },
 {
  "id": "ks25",
  "name": "Mai Son Hotel",
  "stars": 3,
  "starType": "3 Sao",
  "area": "Dương Đông",
  "address": "63/4 Trần Hưng Đạo",
  "rooms": [
   "Superior",
   "Twin",
   "Triple"
  ],
  "amenities": [],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 15,
   "sân bay": 20,
   "VinWonders": 45,
   "cảng An Thới": 45,
   "Sunset Town": 35
  },
  "cancel": "Huỷ miễn phí trước 14 ngày",
  "top": false
 },
 {
  "id": "ks26",
  "name": "The Shells",
  "stars": 3,
  "starType": "3 Sao",
  "area": "Dương Đông",
  "address": "KP9, TT. Dương Đông, Phú Quốc",
  "rooms": [],
  "amenities": [],
  "breakfast": "",
  "checkin": "",
  "checkout": "",
  "travel": {},
  "cancel": "",
  "top": false
 },
 {
  "id": "ks27",
  "name": "Sunset Beach",
  "stars": 4,
  "starType": "4 Sao",
  "area": "Dương Đông",
  "address": "100C2 Đường Trần Hưng Đạo",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 10,
   "sân bay": 20,
   "VinWonders": 45,
   "cảng An Thới": 45,
   "Sunset Town": 35
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": false
 },
 {
  "id": "ks28",
  "name": "Maris Beach",
  "stars": 3,
  "starType": "3 Sao",
  "area": "Dương Đông",
  "address": "152 Đường Trần Hưng Đạo",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 10,
   "sân bay": 15,
   "VinWonders": 40,
   "cảng An Thới": 35,
   "Sunset Town": 30
  },
  "cancel": "Huỷ miễn phí trước 14 ngày",
  "top": false
 },
 {
  "id": "ks29",
  "name": "Seashells",
  "stars": 4,
  "starType": "4 Sao",
  "area": "Dương Đông",
  "address": "01 Võ Thị Sáu, TT. Dương Đông",
  "rooms": [
   "Superior",
   "Suite",
   "Family"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 5,
   "sân bay": 30,
   "VinWonders": 40,
   "cảng An Thới": 50,
   "Sunset Town": 40
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": false
 },
 {
  "id": "ks30",
  "name": "Aquasun Hotel",
  "stars": 4,
  "starType": "4 Sao",
  "area": "Dương Đông",
  "address": "Hẻm 124 Đường Trần Hưng Đạo",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 10,
   "sân bay": 25,
   "VinWonders": 45,
   "cảng An Thới": 45,
   "Sunset Town": 35
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": false
 },
 {
  "id": "ks31",
  "name": "Amarin",
  "stars": 4,
  "starType": "4 Sao",
  "area": "Dương Đông",
  "address": "Đường Trần Hưng Đạo, Dương Tơ",
  "rooms": [
   "Superior",
   "Twin",
   "Suite"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "14:30",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 5,
   "sân bay": 15,
   "VinWonders": 40,
   "cảng An Thới": 45,
   "Sunset Town": 40
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": false
 },
 {
  "id": "ks32",
  "name": "Night Sea",
  "stars": 3,
  "starType": "3 Sao",
  "area": "Dương Đông",
  "address": "124 Đường Trần Hưng Đạo",
  "rooms": [],
  "amenities": [],
  "breakfast": "",
  "checkin": "",
  "checkout": "",
  "travel": {},
  "cancel": "",
  "top": false
 },
 {
  "id": "ks33",
  "name": "Orange Resort",
  "stars": 3,
  "starType": "3 Sao",
  "area": "Dương Đông",
  "address": "88/5 Đường Trần Hưng Đạo",
  "rooms": [],
  "amenities": [],
  "breakfast": "",
  "checkin": "",
  "checkout": "",
  "travel": {},
  "cancel": "",
  "top": false
 },
 {
  "id": "ks34",
  "name": "AVS Hotel",
  "stars": 4,
  "starType": "4 Sao",
  "area": "Dương Đông",
  "address": "100C/2 Đường Trần Hưng Đạo",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 10,
   "sân bay": 25,
   "VinWonders": 45,
   "cảng An Thới": 45,
   "Sunset Town": 35
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": false
 },
 {
  "id": "ks35",
  "name": "Mercury Resort",
  "stars": 4,
  "starType": "4 Sao",
  "area": "Dương Đông",
  "address": "Duong To Hamlet, Duong To Commune",
  "rooms": [
   "Villa"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 20,
   "sân bay": 7,
   "VinWonders": 50,
   "cảng An Thới": 40,
   "Sunset Town": 30
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": false
 },
 {
  "id": "ks36",
  "name": "Long Beach Resort",
  "stars": 5,
  "starType": "5 Sao",
  "area": "Dương Đông",
  "address": "152 Trần Hưng Đạo",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 10,
   "sân bay": 15,
   "VinWonders": 40,
   "cảng An Thới": 35,
   "Sunset Town": 30
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": false
 },
 {
  "id": "ks37",
  "name": "Sonaga Beach",
  "stars": 5,
  "starType": "5 Sao",
  "area": "Bãi Trường",
  "address": "Tổ 5 Ấp, Đường Bào",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family",
   "Villa"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Khu vui chơi trẻ em",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 25,
   "sân bay": 20,
   "VinWonders": 50,
   "cảng An Thới": 25,
   "Sunset Town": 15
  },
  "cancel": "Huỷ miễn phí trước 14 ngày",
  "top": false
 },
 {
  "id": "ks38",
  "name": "Sol by Meliá",
  "stars": 5,
  "starType": "5 Sao",
  "area": "Bãi Trường",
  "address": "ĐT 975, Đường Bào, Phú Quốc",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Khu vui chơi trẻ em",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 25,
   "sân bay": 20,
   "VinWonders": 50,
   "cảng An Thới": 25,
   "Sunset Town": 15
  },
  "cancel": "Huỷ miễn phí trước 14 ngày",
  "top": false
 },
 {
  "id": "ks39",
  "name": "Sailing Club",
  "stars": 5,
  "starType": "5 Sao",
  "area": "Bãi Trường",
  "address": "City, Group 6,  Đường Bào",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family",
   "Villa"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Khu vui chơi trẻ em",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 20,
   "VinWonders": 50,
   "cảng An Thới": 25,
   "Sunset Town": 15
  },
  "cancel": "Huỷ miễn phí trước 14 ngày",
  "top": false
 },
 {
  "id": "ks40",
  "name": "Best Western Premier",
  "stars": 5,
  "starType": "5 Sao",
  "area": "Bãi Trường",
  "address": "4XHM+336, Đường Bào, Phú Quốc",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family",
   "Villa"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Khu vui chơi trẻ em",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 20,
   "VinWonders": 50,
   "cảng An Thới": 25,
   "Sunset Town": 15
  },
  "cancel": "Huỷ miễn phí trước 14 ngày",
  "top": false
 },
 {
  "id": "ks41",
  "name": "Novotel",
  "stars": 5,
  "starType": "5 Sao",
  "area": "Bãi Trường",
  "address": "Hamlet Commune, Đường Bào, Phú Quốc",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family",
   "Villa"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Khu vui chơi trẻ em",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 20,
   "VinWonders": 50,
   "cảng An Thới": 25,
   "Sunset Town": 15
  },
  "cancel": "Huỷ miễn phí trước 14 ngày",
  "top": false
 },
 {
  "id": "ks42",
  "name": "Pullman",
  "stars": 5,
  "starType": "5 Sao",
  "area": "Bãi Trường",
  "address": "Hamlet Commune, Đường Bào, Phú Quốc",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family",
   "Villa"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Khu vui chơi trẻ em",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 20,
   "VinWonders": 50,
   "cảng An Thới": 25,
   "Sunset Town": 15
  },
  "cancel": "Huỷ miễn phí trước 14 ngày",
  "top": false
 },
 {
  "id": "ks43",
  "name": "Regent",
  "stars": 5,
  "starType": "5 Sao",
  "area": "Bãi Trường",
  "address": "Hamlet Commune, Đường Bào, Phú Quốc",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family",
   "Villa"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Khu vui chơi trẻ em",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 20,
   "VinWonders": 50,
   "cảng An Thới": 25,
   "Sunset Town": 15
  },
  "cancel": "Huỷ miễn phí trước 14 ngày",
  "top": false
 },
 {
  "id": "ks44",
  "name": "InterContinental",
  "stars": 5,
  "starType": "5 Sao",
  "area": "Bãi Trường",
  "address": "Hamlet Commune, Đường Bào, Phú Quốc",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family",
   "Villa"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Khu vui chơi trẻ em",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 20,
   "VinWonders": 50,
   "cảng An Thới": 25,
   "Sunset Town": 15
  },
  "cancel": "Huỷ miễn phí trước 14 ngày",
  "top": false
 },
 {
  "id": "ks45",
  "name": "Best Western Premier Sonasea",
  "stars": 5,
  "starType": "5 Sao",
  "area": "Bãi Trường",
  "address": "Hamlet Commune, Đường Bào, Phú Quốc",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family",
   "Villa"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Khu vui chơi trẻ em",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 20,
   "VinWonders": 50,
   "cảng An Thới": 25,
   "Sunset Town": 15
  },
  "cancel": "Huỷ miễn phí trước 14 ngày",
  "top": false
 },
 {
  "id": "ks46",
  "name": "La Festa",
  "stars": 5,
  "starType": "5 Sao",
  "area": "An Thới / Địa Trung Hải",
  "address": "Sunset Town, Phú Quốc",
  "rooms": [
   "Superior",
   "Twin",
   "Suite",
   "Family"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Khu vui chơi trẻ em",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 45,
   "sân bay": 35,
   "VinWonders": 60,
   "cảng An Thới": 15,
   "Sunset Town": 0
  },
  "cancel": "Huỷ miễn phí trước 14 ngày",
  "top": false
 },
 {
  "id": "ks47",
  "name": "Premier Residences",
  "stars": 5,
  "starType": "5 Sao",
  "area": "An Thới / Địa Trung Hải",
  "address": "Khem Beach, An Thới, Phú Quốc",
  "rooms": [
   "Superior",
   "Twin",
   "Suite",
   "Family",
   "Villa"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Khu vui chơi trẻ em",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 45,
   "sân bay": 35,
   "VinWonders": 60,
   "cảng An Thới": 15,
   "Sunset Town": 10
  },
  "cancel": "Huỷ miễn phí trước 14 ngày",
  "top": false
 },
 {
  "id": "ks48",
  "name": "New World",
  "stars": 5,
  "starType": "5 Sao",
  "area": "An Thới / Địa Trung Hải",
  "address": "Khem Beach, An Thới, Phú Quốc",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family",
   "Villa"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Khu vui chơi trẻ em",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 45,
   "sân bay": 35,
   "VinWonders": 60,
   "cảng An Thới": 15,
   "Sunset Town": 10
  },
  "cancel": "Huỷ miễn phí trước 14 ngày",
  "top": false
 },
 {
  "id": "ks49",
  "name": "Premier Village",
  "stars": 5,
  "starType": "5 Sao",
  "area": "An Thới / Địa Trung Hải",
  "address": "Mũi Ông Đội, An Thới, Tp. Phú Quốc",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family",
   "Villa"
  ],
  "amenities": [
   "Hồ bơi",
   "Gần biển / bãi biển",
   "Khu vui chơi trẻ em",
   "Đón tiễn sân bay miễn phí"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 60,
   "sân bay": 35,
   "VinWonders": 60,
   "cảng An Thới": 15,
   "Sunset Town": 15
  },
  "cancel": "Huỷ miễn phí trước 14 ngày",
  "top": false
 },
 {
  "id": "ks50",
  "name": "Hillside Elyday",
  "stars": 0,
  "starType": "Căn hộ",
  "area": "An Thới / Địa Trung Hải",
  "address": "Sunset Town, Phú Quốc",
  "rooms": [
   "Superior",
   "Suite",
   "Family"
  ],
  "amenities": [
   "Hồ bơi"
  ],
  "breakfast": "Ăn sáng gọi món",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 35,
   "VinWonders": 60,
   "cảng An Thới": 15,
   "Sunset Town": 0
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": false
 },
 {
  "id": "ks51",
  "name": "Sunset Bay Retreat",
  "stars": 3,
  "starType": "3 Sao",
  "area": "An Thới / Địa Trung Hải",
  "address": "26 Positano,  Địa Trung Hải",
  "rooms": [
   "Superior",
   "Suite",
   "Family"
  ],
  "amenities": [],
  "breakfast": "",
  "checkin": "",
  "checkout": "",
  "travel": {},
  "cancel": "",
  "top": false
 },
 {
  "id": "ks52",
  "name": "Season Hotel",
  "stars": 3,
  "starType": "3 Sao",
  "area": "An Thới / Địa Trung Hải",
  "address": "",
  "rooms": [],
  "amenities": [],
  "breakfast": "",
  "checkin": "",
  "checkout": "",
  "travel": {},
  "cancel": "",
  "top": false
 },
 {
  "id": "ks53",
  "name": "Venice Hotel",
  "stars": 3,
  "starType": "3 Sao",
  "area": "An Thới / Địa Trung Hải",
  "address": "Sunset Town, Sun Primavera, 15 - 17 Đường Venice",
  "rooms": [
   "Superior",
   "Twin",
   "Triple"
  ],
  "amenities": [],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 35,
   "VinWonders": 60,
   "cảng An Thới": 15,
   "Sunset Town": 0
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": false
 },
 {
  "id": "ks54",
  "name": "Juliets Hotel",
  "stars": 3,
  "starType": "3 Sao",
  "area": "An Thới / Địa Trung Hải",
  "address": "Ven07 Sunset Town, An Thới",
  "rooms": [
   "Superior",
   "Twin",
   "Family"
  ],
  "amenities": [],
  "breakfast": "Ăn sáng gọi món",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 35,
   "VinWonders": 60,
   "cảng An Thới": 15,
   "Sunset Town": 0
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": false
 },
 {
  "id": "ks55",
  "name": "Sakurakyo",
  "stars": 4,
  "starType": "4 Sao",
  "area": "An Thới / Địa Trung Hải",
  "address": "A44-A46 Đ. Amalfi, Sunset Town",
  "rooms": [
   "Superior",
   "Twin",
   "Triple",
   "Suite",
   "Family"
  ],
  "amenities": [],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 30,
   "sân bay": 35,
   "VinWonders": 60,
   "cảng An Thới": 15,
   "Sunset Town": 0
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": false
 },
 {
  "id": "ks56",
  "name": "JM Tropical Villa",
  "stars": 0,
  "starType": "Căn hộ",
  "area": "An Thới / Địa Trung Hải",
  "address": "Khu Tropical Villas Bãi Khem,",
  "rooms": [
   "Superior",
   "Villa"
  ],
  "amenities": [
   "Hồ bơi"
  ],
  "breakfast": "Ăn sáng buffet",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 45,
   "sân bay": 35,
   "VinWonders": 60,
   "cảng An Thới": 15,
   "Sunset Town": 10
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": false
 },
 {
  "id": "ks57",
  "name": "Elyday Tropical Villa",
  "stars": 3,
  "starType": "3 Sao",
  "area": "An Thới / Địa Trung Hải",
  "address": "Khu Tropical Villas Bãi Khem,",
  "rooms": [
   "Superior",
   "Villa"
  ],
  "amenities": [
   "Hồ bơi"
  ],
  "breakfast": "Ăn sáng gọi món",
  "checkin": "15:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 45,
   "sân bay": 35,
   "VinWonders": 60,
   "cảng An Thới": 15,
   "Sunset Town": 10
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": false
 },
 {
  "id": "ks58",
  "name": "Devesun Hotel",
  "stars": 3,
  "starType": "3 Sao",
  "area": "An Thới / Địa Trung Hải",
  "address": "18 Sorrento, Sunset TowN",
  "rooms": [
   "Superior",
   "Suite",
   "Family"
  ],
  "amenities": [],
  "breakfast": "Ăn sáng gọi món",
  "checkin": "14:00",
  "checkout": "12:00",
  "travel": {
   "trung tâm Dương Đông": 45,
   "sân bay": 35,
   "VinWonders": 60,
   "cảng An Thới": 15,
   "Sunset Town": 0
  },
  "cancel": "Huỷ miễn phí trước 7 ngày",
  "top": false
 }
];
  var TG = D.tron_goi;
  /* Tên, giá, link, ảnh lấy từ sản phẩm WooCommerce đang bán (window.RT_CB_SP, theo slug); nội dung «bao gồm» / trẻ em từ Single Product */
  (function () {
    var S = window.RT_CB_SP || {};
    /* Combo thêm sau trong quản trị (ô «Thuộc trang Combo giao diện mới», chị Hân 30/12/2026): thêm vào cuối danh sách, dữ liệu lấy từ sản phẩm */
    Object.keys(S).forEach(function (k) {
      if (!S[k].moi || TG.combos.some(function (p) { return p.slug === k; })) return;
      TG.combos.push({ url: S[k].url, slug: k, name: S[k].name, price: S[k].price, old: '0', tag: S[k].xem ? 'Xem thử · khách chưa thấy' : '', items: [], imgs: (S[k].imgs || []).slice(), days: [] });
    });
    TG.combos.forEach(function (p) {
      var s = S[p.slug];
      if (!s) return;
      if (Array.isArray(s.lt)) p.days = s.lt; /* lịch trình ở khung «Chi tiết combo» (chưa nhập = lịch trình bản mẫu; xoá hết = Rooty gửi khi báo giá) */
      if (s.name) p.name = s.name;
      p.price = s.price > 0 ? s.price : 0;
      if (s.url) p.url = s.url;
      if (s.imgs && s.imgs.length) p.imgs = s.imgs;
      p.ct = s.ct || {};
      if (p.ct.the && p.ct.the.length) p.items = p.ct.the;
    });
  })();
  function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return '&#' + c.charCodeAt(0) + ';'; }); }
  var fmtCu = fmtVND;
  window.fmtVND = function (n) { return n > 0 ? fmtCu(n) : 'Liên hệ'; };

  /* ---- Khách sạn thật (2 khu như mẫu): Bắc Đảo / Nam Đảo (An Thới – Địa Trung Hải) ---- */
  var anhKhu = { 'Bắc Đảo': D.tickets[1] && D.tickets[1].img, 'Nam Đảo': D.tickets[0] && D.tickets[0].img };
  var BIDANH = { 'Wyndham Garden': 'aurora', 'Wyndham Grand': 'laracine', 'Venice Hotel': 'venice', 'Times Corner Amalfi': 'amalfi', 'Sakurakyo': 'routine' };
  PARTNER_HOTELS.length = 0;
  KS.forEach(function (h) {
    var khu = /Bắc Đảo/.test(h.area) ? 'Bắc Đảo' : (/An Thới/.test(h.area) ? 'Nam Đảo' : '');
    if (!khu) return;
    PARTNER_HOTELS.push({ id: BIDANH[h.name] || h.id, name: h.name, area: khu, location: h.address || khu, stars: h.starType,
      room: h.rooms.join(', ') || 'Theo khách sạn', perk: (h.amenities.join(' · ') || h.breakfast || 'Rooty báo giá theo ngày'),
      pricePerNight: 0, tourSurcharge: 0, img: anhKhu[khu] });
  });

  /* ---- Lịch khởi hành: mỗi ngày từ ngày mai; ngày lễ (CSBH 01.1) +20% → báo giá; Tết 2027 → báo giá ---- */
  var LE = { '2027-01-01': 'Tết Dương lịch', '2027-04-30': 'Lễ 30/4', '2027-05-01': 'Lễ 1/5', '2027-09-02': 'Quốc khánh 2/9' };
  var THU = ['Chủ nhật', 'Thứ 2', 'Thứ 3', 'Thứ 4', 'Thứ 5', 'Thứ 6', 'Thứ 7'];
  Object.keys(TOUR_CALENDAR).forEach(function (k) { delete TOUR_CALENDAR[k]; });
  var d = new Date(); d.setHours(0, 0, 0, 0); d.setDate(d.getDate() + 1);
  while (d < new Date(2027, 1, 1)) {
    var iso = d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
    var m = iso.slice(0, 7), le = LE[iso];
    (TOUR_CALENDAR[m] = TOUR_CALENDAR[m] || []).push({ iso: iso, label: iso.slice(8) + '/' + iso.slice(5, 7), weekday: le || THU[d.getDay()],
      surcharge: 0, seats: le ? 'Báo giá' : 'Rooty xác nhận', hot: false, consultOnly: !!le,
      reason: le ? le + ': giá tour sau ưu đãi × 1,2 (+20%) theo chính sách bán hàng — Rooty báo giá chính xác.' : '' });
    d.setDate(d.getDate() + 1);
  }
  if (!TOUR_CALENDAR['2026-12']) TOUR_CALENDAR['2026-12'] = [];
  tourMonth = TOUR_CALENDAR['2026-12'].length ? '2026-12' : '2027-01';
  tourDateObj = TOUR_CALENDAR[tourMonth][0];

  /* ---- Vé bay / tàu / phà: chờ API → mỗi tuyến một lựa chọn «Rooty báo giá» ---- */
  Object.keys(FLIGHT_OPTIONS).forEach(function (k) {
    var r = FLIGHT_OPTIONS[k];
    var mot = function (h) { return [{ id: k + '-' + h, airline: 'Rooty báo giá theo ngày', code: 'Theo yêu cầu', dep: '—', arr: '—', bag: 'Theo hạng vé / chuyến tàu', price: 0, checkFare: true }]; };
    r.outbound = mot('di'); r.inbound = mot('ve');
  });
  Object.keys(FERRY_VEHICLES).forEach(function (k) {
    FERRY_VEHICLES[k].price = 0;
    FERRY_VEHICLES[k].requireCheck = k !== 'none';
    FERRY_VEHICLES[k].label = FERRY_VEHICLES[k].label.replace(/\s*\(\+[^)]*\)/, k === 'none' ? '' : ' (Rooty báo giá)');
  });

  /* ---- Tour trọn gói ---- */
  /* Lịch trình từng ngày (chị Hân 11/12/2026, kiểu thẻ NGÀY + dòng thời gian): gộp dòng «Tham quan:» + các điểm ngắn
   * bên dưới thành một mục có danh sách; dòng mở đầu bằng giờ (08:30 – 11:30) hoặc buổi (Buổi trưa, Chiều, Tối…) thành nhãn giờ;
   * ngày chỉ ghi «Ngày 1:» thì lấy dòng đầu làm tiêu đề, «Ăn uống: …» làm nhãn bữa ăn, bỏ dòng «Khách sạn: …» / «Lịch trình chi tiết…» */
  function moc(l) {
    var m = l.match(/^(\d{1,2}[:h]\d{2}(?:\s*[–-]\s*\d{1,2}[:h]\d{2})?)\s*[:–-]?\s*(.*)$/);
    if (m) return { time: m[1].replace(/h/, ':').replace(/\s*[–-]\s*/, ' – '), desc: m[2] };
    m = l.match(/^(Buổi sáng|Buổi trưa|Buổi chiều|Buổi tối|Sáng|Trưa|Chiều|Tối|Sau bữa tối|Sau đó)\b[,:]?\s*(.*)$/i);
    if (m && m[2]) return { time: m[1].charAt(0).toUpperCase() + m[1].slice(1), desc: m[2].charAt(0).toUpperCase() + m[2].slice(1) };
    return { time: '', desc: l };
  }
  function nhieuNgay(p) {
    if (!p.days.length) return [{ day: 'LỊCH TRÌNH', title: 'Xem lịch trình chi tiết trên trang tour', meals: 'Theo chương trình', slots: [{ time: '', desc: '<a href="' + esc(p.url) + '" class="text-brand font-bold underline">Mở trang tour trên rootytrip.com →</a>' }] }];
    return p.days.filter(function (x) { return /^Ngày\s*\d/i.test(x.title); }).map(function (x, i) {
      var an = (x.title.match(/\(([^)]*)\)\s*$/) || [])[1] || '';
      var ten = x.title.replace(/^Ngày\s*\d+\s*[:–-]?\s*/i, '').replace(/\s*\([^)]*\)\s*$/, '');
      var dong = x.lines.map(function (l) { return l.replace(/^[–\-•]\s*/, '').replace(/\s+([.,:])/g, '$1').trim(); }).filter(Boolean);
      if (!ten && dong.length) ten = dong.shift();
      var slots = [], dau = null;
      dong.forEach(function (l) {
        var mAn = l.match(/^Ăn uống\s*:\s*(.+)$/i);
        if (mAn) { an = an || mAn[1]; return; }
        if (/^(Khách sạn\s*:|Lịch trình chi tiết)/i.test(l)) return;
        var ngan = l.length <= 70 && !/[.!]$/.test(l);
        if (dau && (ngan || /^[^:]{2,40}:\s/.test(l))) { dau.sub.push(l); return; }
        var m = moc(l);
        dau = /:$/.test(l) ? { time: m.time, desc: m.desc.replace(/:$/, ''), sub: [] } : null;
        slots.push(dau || { time: m.time, desc: m.desc, sub: [] });
      });
      return { day: 'NGÀY ' + (i + 1), title: esc(ten), meals: esc(an || 'Theo chương trình'),
        slots: slots.map(function (s) {
          return { time: esc(s.time), desc: esc(s.desc) + (s.sub.length ? '<ul class="rt-it-sub">' + s.sub.map(function (x) {
            var k = x.match(/^([^:]{2,40}):\s(.+)$/);
            return '<li>' + (k ? '<strong>' + esc(k[1]) + ':</strong> ' + esc(k[2]) : esc(x)) + '</li>';
          }).join('') + '</ul>' : '') };
        }) };
    });
  }
  // Ảnh sản phẩm trên web lẫn biểu tượng nhỏ 16–24px (2023/10: thoi-gian, tien, sao, dia-diem, a, fghf) → bỏ khỏi khung ảnh
  TG.tours.concat(TG.combos).forEach(function (p) {
    p.imgs = p.imgs.filter(function (u) { return !/\/2023\/10\/(thoi-gian|tien|sao|dia-diem|a|fghf)\.jpg$/.test(u); });
  });
  TOURS.length = 0;
  TG.tours.forEach(function (p, i) {
    var tau = /Vé Tàu/i.test(p.name);
    TOURS.push({ id: 't' + (i + 1), code: p.code || ('RT-TG' + (i + 1)), url: p.url, tiers: p.tiers, basePrice: p.price,
      title: p.name, badge: p.tag && p.tag !== p.code ? p.tag : (p.code ? 'Mã ' + p.code : 'Tour trọn gói'), badgeColor: 'bg-brand-accent',
      duration: /4N3Đ|4 ngày/i.test(p.name) ? '4N3Đ' : '3N2Đ', transport: tau ? 'Vé Tàu' : 'Land Tour', origin: tau ? 'Rạch Giá / Hà Tiên' : 'Phú Quốc',
      hotel: p.code ? 'Chưa gồm khách sạn · Rooty báo giá phòng' : 'Khách sạn theo chương trình', price: p.price,
      tags: p.items.slice(0, 3), img: p.imgs[0], subImgs: p.imgs.slice(1, 5),
      highlights6: p.items.slice(0, 6).map(function (x) { return { icon: '✓', label: 'Trong tour', val: esc(x) }; }),
      itinerary: nhieuNgay(p) });
  });
  activeTour = TOURS[0];

  /* ---- Combo ---- */
  COMBOS.length = 0;
  TG.combos.forEach(function (p, i) {
    var n = /4N3Đ|4 ngày/i.test(p.name) ? 3 : (/2N1Đ|2 ngày/i.test(p.name) ? 1 : 2);
    var bac = /Wyndham|Vinpearl|Grand World|Vin\b|Bắc/i.test(p.name + ' ' + p.items.join(' '));
    var ks = PARTNER_HOTELS.filter(function (h) { return (p.name + ' ' + p.items.join(' ')).indexOf(h.name) >= 0; })[0];
    COMBOS.push({ id: 'cb' + (i + 1), slug: p.slug, ct: p.ct || {}, ngung: !!((window.RT_CB_SP || {})[p.slug] || {}).ngung, days: p.days || [], ksThat: !!ks, code: 'RT-CB' + (i + 1), url: p.url, imgs: p.imgs, title: p.name,
      duration: (n + 1) + 'N' + n + 'Đ', nights: n, area: ks ? ks.area : (bac ? 'Bắc Đảo' : 'Nam Đảo'), defaultHotelId: ks ? ks.id : (bac ? 'aurora' : 'venice'),
      badge: p.tag || 'Combo', price: p.price, tags: p.items.slice(0, 3), img: p.imgs[0] });
  });
  Object.keys(COMBO_MOODS).forEach(function (k) {
    var re = { islands: /đảo|cano/i, 'cable-car': /cáp treo|Hòn Thơm/i, family: /gia đình|Vin/i, sunset: /Địa Trung Hải|hoàng hôn|pháo hoa|Hillside/i }[k];
    COMBO_MOODS[k] = re ? COMBOS.filter(function (c) { return re.test(c.title + ' ' + c.tags.join(' ')); }).map(function (c) { return c.id; }) : [];
  });
  activeCombo = COMBOS[0];

  /* ---- Tính giá tour: giá theo số khách (CT7–CT10) + trẻ em 75%; khách sạn / vé: báo giá ---- */
  // Chị Hân 10/12/2026: bỏ lịch khởi hành & bảng giá theo ngày/số khách — chỉ một giá (giá tour trên web)
  function giaTheoKhach() {
    activeTour.price = activeTour.basePrice;
  }
  var lichSec = document.getElementById('td-calendar-grid');
  if (lichSec) {
    lichSec.closest('section').style.display = 'none';
    // đánh lại số mục (mục 1 đã ẩn)
    document.querySelectorAll('#page-tour-detail section h2').forEach(function (h) {
      var w = document.createTreeWalker(h, NodeFilter.SHOW_TEXT), n;
      while ((n = w.nextNode())) { if (/^\D{0,4}\d+\.\s/.test(n.nodeValue)) { n.nodeValue = n.nodeValue.replace(/(\d+)\./, function (_, so) { return (so - 1) + '.'; }); break; } }
    });
  }
  // Chị Hân 11/12/2026: trang chi tiết Tour trọn gói & Combo bỏ mục «Phân bổ khách sạn lưu trú theo từng đêm»; đánh lại số các mục sau
  ['#page-tour-detail'].forEach(function (trang) {
    var bo = [].filter.call(document.querySelectorAll(trang + ' section h2'), function (h) { return /Phân Bổ Khách Sạn/i.test(h.textContent); })[0];
    if (!bo) return;
    var muc = bo.closest('section');
    muc.style.display = 'none';
    var sau = false;
    document.querySelectorAll(trang + ' section h2').forEach(function (h) {
      if (h === bo) { sau = true; return; }
      if (!sau) return;
      var w = document.createTreeWalker(h, NodeFilter.SHOW_TEXT), n;
      while ((n = w.nextNode())) { if (/^\D{0,4}\d+\.\s/.test(n.nodeValue)) { n.nodeValue = n.nodeValue.replace(/(\d+)\./, function (_, so) { return (so - 1) + '.'; }); break; } }
    });
  });
  // Chọn ngày đi bằng ô ngày trong khung đặt tour (thay cho lịch)
  var oNgay = document.getElementById('td-sb-date');
  if (oNgay) {
    var tatCa = [].concat.apply([], Object.keys(TOUR_CALENDAR).sort().map(function (m) { return TOUR_CALENDAR[m]; }));
    oNgay.style.display = 'none';
    oNgay.insertAdjacentHTML('afterend', '<input type="date" id="td-date-input" class="border border-slate-300 rounded-lg px-2 py-1 text-xs font-bold text-brand" min="' +
      tatCa[0].iso + '" max="' + tatCa[tatCa.length - 1].iso + '" value="' + tourDateObj.iso + '" aria-label="Ngày khởi hành">');
    document.getElementById('td-date-input').addEventListener('change', function () {
      var v = this.value, d = tatCa.filter(function (x) { return x.iso === v; })[0];
      if (!d) { this.value = tourDateObj.iso; return; }
      tourMonth = v.slice(0, 7); tourDateObj = d;
      renderTourFlights(); updateTourStickyBox();
    });
  }
  var lichCu = renderTourCalendar;
  window.renderTourCalendar = function () { giaTheoKhach(); lichCu(); };
  /* 4 ô điểm nổi bật đầu trang chi tiết Tour trọn gói / Combo (chị Hân 11/12/2026): Lịch trình & lưu trú · Trải nghiệm nổi bật ·
   * Đặc quyền Rooty Trip · Đưa đón & hỗ trợ. Nội dung lấy từ dữ liệu từng tour trên web (tên, điểm nổi bật, lịch trình);
   * dữ liệu có khối p.quick {luu_tru, trai_nghiem, dac_quyen, dua_don} (ô nhập trong trang quản trị khi lên web) thì dùng khối đó.
   * Không tự đặt quyền lợi: tour không ghi quà tặng thì ô 3 ghi dịch vụ Rooty thật (tư vấn, báo giá miễn phí). */
  function oNhanh(o, ds) {
    var luoi = o && o.closest('.grid');
    if (!luoi) return;
    // giữ khối cũ (ẩn) vì hàm vẽ trang của mẫu còn ghi vào các ô trong đó; khối mới đặt ngay sau
    luoi.style.display = 'none';
    var moi = luoi.nextElementSibling;
    if (!moi || !moi.classList.contains('rt-q4')) { moi = document.createElement('div'); moi.className = 'rt-q4 mb-5'; luoi.after(moi); }
    moi.innerHTML = ds.map(function (x) {
      return '<div class="rt-q ' + x[0] + '"><div class="rt-q-nhan">' + x[1] + '</div><div class="rt-q-noi">' + esc(x[2]) + '</div>' +
        (x[3] ? '<div class="rt-q-phu">' + esc(x[3]) + '</div>' : '') + '</div>';
    }).join('');
  }
  function quick(p, loai) {
    var Q = p.quick || {};
    var chu = [p.title].concat(p.tags || [], (p.days || []).reduce(function (a, d) { return a.concat(d.title, d.lines || []); }, [])).join(' \n ');
    var dong = chu.split(' \n ');
    var tim = function (re) { return dong.filter(function (x) { return re.test(x); })[0]; };
    var ks = (tim(/^Khách sạn\s*:/i) || '').replace(/^Khách sạn\s*:\s*/i, '');
    if (!ks && loai === 'combo') ks = ((p.title.match(/(?:Tại|ở)\s+(.+)$/i) || [])[1] || '').replace(/\s*[–-].*$/, '');
    var tl = p.duration || '';
    var luu = Q.luu_tru || (tl + ' · ' + (ks || (p.hotel && /Chưa gồm/.test(p.hotel) ? 'Chưa gồm khách sạn · Rooty báo giá phòng' : 'Khách sạn theo chương trình')));
    var tn = Q.trai_nghiem || (p.tags || []).filter(function (x) { return !/^(Khách sạn|Căn hộ|Phòng)/i.test(x); }).slice(0, 2).join(' · ') || 'Xem lịch trình chi tiết';
    var dongQua = tim(/(^|\s)Tặng\s|Flycam|quay phim|chụp ảnh miễn phí|miễn phí chụp/i) || '';
    if (/flycam/i.test(dongQua) && !/^\W*Tặng/i.test(dongQua)) dongQua = 'Chụp ảnh & quay Flycam trong tour';
    var qua = Q.dac_quyen || dongQua.replace(/^[–\-•✓]\s*/, '') || 'Rooty tư vấn lịch trình & báo giá miễn phí';
    var don = tim(/đón.*(sân bay|bến tàu|cảng)|(sân bay|bến tàu).*đón/i), hdv = tim(/HDV|hướng dẫn viên/i);
    var dd = Q.dua_don || ((don ? 'Đón tiễn sân bay/bến tàu' : 'Đưa đón theo chương trình') + (hdv ? ' · HDV đi cùng' : ''));
    return [['', '⏱️ LỊCH TRÌNH &amp; LƯU TRÚ', luu.length > 70 ? luu.slice(0, 68) + '…' : luu],
      ['', '✨ TRẢI NGHIỆM NỔI BẬT', tn],
      ['vang', '🎁 ĐẶC QUYỀN ROOTY TRIP', qua.length > 70 ? qua.slice(0, 68) + '…' : qua],
      ['cam', '🚐 ĐƯA ĐÓN &amp; HỖ TRỢ', dd, 'Hỗ trợ báo giá vé máy bay / tàu']];
  }
  var chiTietCu = renderTourDetail;
  window.renderTourDetail = function () {
    chiTietCu();
    var q = document.getElementById('td-qua'); if (q) q.textContent = activeTour.tags[0] || 'Theo lịch trình tour';
    var tg = TG.tours.filter(function (x) { return x.url === activeTour.url; })[0] || {};
    oNhanh(document.getElementById('td-spec-dur'), quick({ title: activeTour.title, tags: activeTour.tags, days: tg.days, duration: activeTour.duration, hotel: activeTour.hotel, quick: tg.quick }, 'tour'));
  };
  var tourCu = updateTourStickyBox;
  window.updateTourStickyBox = function () {
    var t = activeTour, cu = t.price;
    giaTheoKhach();
    if (t.price !== cu) lichCu();  // số khách đổi bậc giá → vẽ lại lịch
    tourCu();
    var nl = t.price, te = t.tiers && t.tiers.length ? Math.round(t.price * 0.75) : 0;
    var tong = tourPax.adult * nl + tourPax.child * te;
    function g(id, v) { var e = document.getElementById(id); if (e) e.textContent = v; }
    g('td-sb-unit', fmtVND(nl));
    g('td-sb-breakdown-mini', 'Giá tour đã gồm VAT' + (t.tiers && t.tiers.length ? ', chưa gồm khách sạn' : '') + ' · Phòng, vé bay/tàu/phà: Rooty báo giá');
    g('td-sb-seats', tourDateObj.seats);
    g('td-sb-adult-sub', fmtVND(nl) + ' / khách');
    g('td-sb-child-sub', te ? fmtVND(te) + ' / bé (75%)' : 'Rooty báo giá');
    g('td-sb-infant-sub', 'Dưới 1m: miễn phí tour');
    g('td-sb-total', fmtVND(tong) + (tourPax.child && !te ? ' + trẻ em' : ''));
    g('mob-bar-total', fmtVND(tong));
    var don = document.getElementById('td-single-note'); if (don) don.classList.add('hidden');
  };

  /* ---- Tính giá combo: giá trọn gói trên web / người lớn; đổi khách sạn, trẻ em, vé: Rooty báo giá ---- */
  var comboCu = updateComboCalculation;
  window.updateComboCalculation = function () {
    comboCu();
    var c = activeCombo, them = 0;
    document.querySelectorAll('.cd-addon-chk:checked').forEach(function (k) { them += parseInt(k.dataset.price, 10) || 0; });
    var nl = c.price ? c.price + them : 0, tong = comboPax.adult * nl;
    function g(id, v) { var e = document.getElementById(id); if (e) e.textContent = v; }
    g('cd-sb-unit', fmtVND(nl));
    g('cd-sb-tier', 'Theo chương trình combo trên web');
    g('cd-sb-adult-sub', fmtVND(nl) + (nl ? ' / khách' : ''));
    g('cd-sb-child-sub', 'Rooty báo giá');
    g('cd-sb-infant-sub', 'Rooty báo giá');
    g('cd-sb-total', fmtVND(tong) + (comboPax.child + comboPax.infant ? ' + trẻ em' : ''));
    g('mob-bar-total', fmtVND(tong));
    var don = document.getElementById('cd-single-note'); if (don) don.classList.add('hidden');
    var b = document.getElementById('cd-date-status-badge');
    if (b && /Sẵn quỹ phòng/.test(b.textContent)) b.textContent = '✓ Rooty kiểm tra phòng';
    var im = document.getElementById('cd-main-img'); if (im && c.img) im.src = c.img;
    g('cd-img-caption', c.title);
    g('cd-qua', c.tags[0] || 'Theo chương trình combo');
    var cg = TG.combos.filter(function (x) { return x.url === c.url; })[0] || {};
    oNhanh(document.getElementById('cd-qua'), quick({ title: c.title, tags: c.tags, days: cg.days, duration: c.duration, quick: cg.quick }, 'combo'));
  };

  /* Số đếm trong nút lọc: theo dữ liệu thật */
  var dem = {
    'Tất cả Combo': COMBOS.length, 'Danh mục Combo': COMBOS.length,
    'Combo 2N1Đ': COMBOS.filter(function (c) { return c.nights === 1; }).length,
    'Combo 3N2Đ': COMBOS.filter(function (c) { return c.nights === 2; }).length,
    'Combo 4N3Đ': COMBOS.filter(function (c) { return c.nights === 3; }).length,
    '🌅 Cụm Nam Đảo': COMBOS.filter(function (c) { return c.area === 'Nam Đảo'; }).length,
    '🎡 Cụm Bắc Đảo': COMBOS.filter(function (c) { return c.area === 'Bắc Đảo'; }).length
  };
  document.querySelectorAll('[data-dem]').forEach(function (s) { s.textContent = s.dataset.dem + ' (' + dem[s.dataset.dem] + ')'; });

  /* Ảnh ghép trang chi tiết combo: ảnh của chính combo đó trên web */
  var comboCu2 = updateComboCalculation;
  window.updateComboCalculation = function () {
    comboCu2();
    var anh = (activeCombo.imgs || []).slice(1);
    var o = 0;
    document.querySelectorAll('#page-combo-detail img').forEach(function (im) {
      if (im.id === 'cd-main-img' || im.closest('#cd-night-hotels, [id*="hotel"]')) return;
      if (/unsplash/.test(im.src) || im.dataset.rtAnh) { if (anh[o]) { im.src = anh[o++]; im.dataset.rtAnh = '1'; } }
    });
  };

  /* Ảnh nền banner 2 danh mục + ảnh nhỏ: ảnh mạng của mẫu → ảnh thật của Rooty */
  var anhRooty = [D.tickets[0], D.tickets[3], D.tickets[1], D.tickets[5], D.tickets[2], D.tickets[4]].filter(Boolean).map(function (x) { return x.img; });
  var k = 0;
  document.querySelectorAll('#page-tour-catalog img, #page-combo-catalog img').forEach(function (im) {
    if (/unsplash/.test(im.src)) im.src = anhRooty[k++ % anhRooty.length];
  });

  /* Banner 2 danh mục theo kiểu banner Tour trong ngày (chị Hân 10/12/2026): nền xanh, chữ trái + 3 ô số liệu, 3 ảnh ghép phải,
     ô tìm kiếm trắng bên dưới. Giữ nguyên nhãn, tiêu đề, mô tả, ô tìm của mẫu; số liệu tính từ dữ liệu thật */
  function thoiLuong(ds) {
    var n = ds.map(function (x) { return x.nights != null ? x.nights : (x.duration === '4N3Đ' ? 3 : 2); });
    var a = Math.min.apply(null, n), b = Math.max.apply(null, n);
    return a === b ? (a + 1) + 'N' + a + 'Đ' : (a + 1) + 'N' + a + 'Đ – ' + (b + 1) + 'N' + b + 'Đ';
  }
  function banner1(cu, so, anh, nhan, nhanTim) {
    if (!cu) return;
    var b = document.createElement('div');
    b.className = 'rt-banner-1';
    b.innerHTML = '<div class="rt-b1-wrap"><div class="rt-b1-grid"><div>' +
      '<div class="rt-b1-badge">' + cu.querySelector('[class$="-badge"]').innerHTML + '</div>' +
      '<h1 class="rt-b1-title">' + cu.querySelector('h1').innerHTML + '</h1>' +
      '<p class="rt-b1-desc">' + cu.querySelector('[class$="-desc"], [class$="-sub"]').innerHTML + '</p>' +
      '<div class="rt-b1-stats">' + so.map(function (x) { return '<div class="rt-b1-stat"><strong>' + x[0] + '</strong><span>' + x[1] + '</span></div>'; }).join('') + '</div></div>' +
      '<div class="rt-b1-collage">' + anh.map(function (x, i) {
        return '<button type="button" class="rt-b1-card' + (i ? '' : ' large') + '" aria-label="' + esc(nhan) + '"><img src="' + x.img + '" alt="' + esc(x.name) + '">' +
          '<span class="rt-b1-hover-cta" aria-hidden="true">' + nhan + ' →</span></button>';
      }).join('') + '</div></div><div class="rt-b1-search"></div></div>';
    var tim = b.querySelector('.rt-b1-search');
    var gu = cu.querySelector('.rt-b3-moods');
    if (gu) {
      gu.className = 'rt-b1-tabs';
      gu.querySelectorAll('.rt-b3-mood').forEach(function (x) { x.classList.add('rt-b1-tab'); });
      gu.insertAdjacentHTML('beforeend', '<span class="rt-b1-note">' + nhanTim + '</span>');
      tim.appendChild(gu);
    } else tim.insertAdjacentHTML('beforeend', '<div class="rt-b1-tabs"><span class="rt-b1-note" style="margin-left:0">' + nhanTim + '</span></div>');
    tim.appendChild(cu.querySelector('form'));
    cu.replaceWith(b);
    // Bấm ảnh ghép → kéo xuống danh sách ngay dưới banner
    b.querySelectorAll('.rt-b1-card').forEach(function (c) { c.addEventListener('click', function () { b.nextElementSibling.scrollIntoView({ behavior: 'smooth' }); }); });
  }
  var V = D.tickets;
  banner1(document.querySelector('#page-tour-catalog .rt-banner-2'),
    [[TOURS.length, 'Chương trình tour'], [thoiLuong(TOURS), 'Lịch trình'], ['2025', 'Đời xe công ty']],
    [V[0], V[3], V[1]], 'Xem tour', 'Lọc nhanh theo thời lượng hoặc tên tour');
  rtCbDsChu(document.querySelector('#page-combo-catalog .rt-banner-3'));
  banner1(document.querySelector('#page-combo-catalog .rt-banner-3'),
    [[COMBOS.length, 'Combo đang bán'], [new Set(PARTNER_HOTELS.map(function (h) { return h.name; })).size, 'Khách sạn Nam &amp; Bắc Đảo'], [thoiLuong(COMBOS), 'Thời lượng']],
    [V[4], V[2], V[5]], 'Xem combo', 'Chọn gu trải nghiệm để lọc combo');

  if (typeof renderComboCatalog === 'function' && document.getElementById('comboCatalogGrid')) renderComboCatalog();
})();


/* Ô «Ngưng bán» của sản phẩm (chị Hân 29/12/2026): khoá giữ chỗ / tư vấn, hiện thông báo */
window.addEventListener('DOMContentLoaded', function () {
  var s = (window.RT_CB_SP || {})[window.RT_CB_CHI_TIET];
  if (!s || !s.ngung) return;
  document.documentElement.classList.add('rt-sp-ngung');
  window.openBookingModal = function () {};
  var tin = '<p class="rt-ngung-tin">Combo này hiện ngưng bán. Vui lòng chọn combo khác hoặc liên hệ Rooty Trip (088.606.8886) để được tư vấn.</p><a class="rt-ngung-goi" href="tel:0886068886">📞 Liên hệ Rooty Trip</a>';
  ['td-btn-hold', 'cd-btn-hold'].forEach(function (id) {
    var b = document.getElementById(id);
    if (b && !b.parentNode.querySelector('.rt-ngung-tin')) b.insertAdjacentHTML('beforebegin', tin);
  });
  var m = document.getElementById('mob-btn-hold');
  if (m && !m.parentNode.querySelector('.rt-ngung-goi')) m.insertAdjacentHTML('afterend', '<a class="rt-ngung-goi" href="tel:0886068886">📞 Ngưng bán · Gọi Rooty</a>');
});

/* Nút «Xem thêm combo» (chị Hân 30/12/2026, như tour trọn gói): combo còn lại trong danh mục ẩn sau nút, bấm mới hiện */
(function () {
  var cu = window.renderComboCatalog;
  if (typeof cu !== 'function') return;
  var mo = false;
  window.renderComboCatalog = function () {
    cu.apply(this, arguments);
    var g = document.getElementById('comboCatalogGrid');
    if (!g) return;
    var an = g.querySelectorAll('[data-rt-them]'), nut = document.getElementById('rt-cb-xem-them');
    if (!an.length) { if (nut) nut.remove(); return; }
    if (!nut) {
      nut = document.createElement('div'); nut.id = 'rt-cb-xem-them'; nut.className = 'rt-cb-xem-them';
      g.insertAdjacentElement('afterend', nut);
      nut.addEventListener('click', function (e) {
        if (!e.target.closest('button')) return;
        mo = !mo; window.renderComboCatalog();
        if (!mo) g.scrollIntoView({ block: 'start' });
      });
    }
    [].forEach.call(an, function (a) { a.style.display = mo ? '' : 'none'; });
    nut.innerHTML = '<button type="button">' + (mo ? 'Thu gọn ▲' : 'Xem thêm ' + an.length + ' combo ▼') + '</button>';
  };
})();

/* ================= Rooty · Combo giao diện mới trên rootytrip.com ================= */
function rtCbE(s) { return String(s == null ? '' : s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); }

/* ---- Khách sạn từ «Khách sạn (trang chi tiết)» (window.RT_CB_KS): giá từ (giá bán công khai) + link xem phòng; thêm KS chỉ có trang chi tiết (Bắc / Nam Đảo) ---- */
(function () {
  var K = window.RT_CB_KS || [];
  if (!K.length || typeof PARTNER_HOTELS === 'undefined') return;
  var khuCua = function (k) { return /Bắc Đảo|Vinpearl|Gành Dầu|Bãi Dài|Grand World/i.test(k) ? 'Bắc Đảo' : (/An Thới|Địa Trung Hải|Sunset|Hòn Thơm|Bãi Khem|Bãi Sao/i.test(k) ? 'Nam Đảo' : ''); };
  var co = {};
  PARTNER_HOTELS.forEach(function (h) {
    var x = K.filter(function (k) { return k.ma === h.name; })[0];
    if (x) { h.rtGia = x.gia; h.rtUrl = x.url; h.rtCpt = x.id; co[x.ma] = 1; }
  });
  K.forEach(function (x) {
    var khu = khuCua(x.khu + ' ' + x.dc);
    if (co[x.ma] || !khu) return;
    PARTNER_HOTELS.push({ id: 'ks' + x.id, name: x.ma, area: khu, location: x.dc || x.khu || khu, stars: x.sao ? x.sao + ' Sao' : 'Khách sạn', room: 'Theo khách sạn', perk: 'Rooty báo giá theo ngày',
      pricePerNight: 0, tourSurcharge: 0, img: '', rtGia: x.gia, rtUrl: x.url, rtCpt: x.id });
  });
})();
function rtCbKs(id) { return PARTNER_HOTELS.filter(function (h) { return h.id === id; })[0]; }
/* Ô «Số đêm» + «Khách sạn của combo» của khung «Chi tiết combo» (chị Hân 30/12/2026) — trống thì giữ cách nhận theo tên combo */
function rtCbCms() {
  var S = window.RT_CB_SP || {};
  COMBOS.forEach(function (c) {
    var s = S[c.slug]; if (!s) return;
    if (s.dem >= 1 && s.dem <= 3) { c.nights = s.dem; c.duration = (s.dem + 1) + 'N' + s.dem + 'Đ'; }
    if (s.ks) {
      var h = PARTNER_HOTELS.filter(function (x) { return x.rtCpt === s.ks; })[0];
      if (h) { c.defaultHotelId = h.id; c.area = h.area; c.ksThat = true; }
    }
  });
}
(function () {
  if (typeof renderNightHotelCards !== 'function') return;
  var cuK = renderNightHotelCards;
  window.renderNightHotelCards = function (id) {
    cuK.apply(this, arguments);
    var box = document.getElementById(id); if (!box) return;
    [].forEach.call(box.querySelectorAll('select'), function (s) {
      [].forEach.call(s.options, function (o) {
        var h = rtCbKs(o.value); if (!h) return;
        o.textContent = h.name + (h.rtGia ? ' · từ ' + fmtVND(h.rtGia) + '/đêm' : ' (Rooty báo giá)');
      });
      var h = rtCbKs(s.value), the = s.parentElement, l = the.querySelector('.rt-ks-xem');
      if (!l) { l = document.createElement('div'); l.className = 'rt-ks-xem'; the.appendChild(l); }
      l.innerHTML = h && h.rtUrl ? '<a href="' + rtCbE(h.rtUrl) + '" target="_blank" rel="noopener">Xem phòng & giá →</a>' : '';
    });
  };
})();

/* ---- Tính giá: giá combo trên web / người lớn; đổi khách sạn hoặc số đêm so với combo → Rooty báo giá lại ---- */
window.rtCbGoc = null; // cấu hình khách sạn mặc định của combo đang xem
function rtCbDoi() {
  var g = window.rtCbGoc;
  if (!g) return false;
  return comboNightsConfig.length !== g.length || comboNightsConfig.some(function (n, i) { return n.hotelId !== g[i]; });
}
(function () {
  var cu = window.updateComboCalculation;
  if (typeof cu !== 'function') return;
  window.updateComboCalculation = function () {
    cu.apply(this, arguments);
    var g = function (id, v) { var e = document.getElementById(id); if (e) e.textContent = v; };
    var doi = rtCbDoi(), c = activeCombo;
    if (!doi && !c.ksThat) g('cd-sb-tier', 'Khách sạn theo chương trình combo · Rooty xác nhận');
    var muaNl = 0; document.querySelectorAll('.cd-addon-chk:checked').forEach(function (k) { muaNl += parseInt(k.dataset.price, 10) || 0; });
    if (doi) {
      // Giá dự kiến khi đổi khách sạn / số đêm (chị Hân 29/12/2026): giá combo × người lớn + chênh «giá từ/đêm» (giá bán công khai) giữa
      // khách sạn khách chọn và khách sạn gốc của combo × số phòng (2 người lớn / phòng). Thiếu «giá từ» → Rooty báo giá.
      var goc = window.rtCbGoc || [], len = Math.max(goc.length, comboNightsConfig.length), chenh = 0, du = !!c.price;
      for (var i = 0; i < len && du; i++) {
        var moi = comboNightsConfig[i] ? rtCbKs(comboNightsConfig[i].hotelId) : null, cu0 = goc[i] ? rtCbKs(goc[i]) : null;
        if ((moi && !moi.rtGia) || (cu0 && !cu0.rtGia)) du = false;
        else chenh += (moi ? moi.rtGia : 0) - (cu0 ? cu0.rtGia : 0);
      }
      var phong = Math.max(1, Math.ceil((comboPax.adult || 1) / 2)), tong = du ? comboPax.adult * (c.price + muaNl) + chenh * phong : 0;
      if (du && tong > 0) {
        g('cd-sb-tier', 'Đổi khách sạn / số đêm: giá dự kiến theo giá phòng từ, Rooty xác nhận lại');
        g('cd-sb-unit', fmtVND(Math.round(tong / comboPax.adult)));
        g('cd-sb-total', fmtVND(tong) + (comboPax.child + comboPax.infant ? ' + trẻ em' : '')); g('mob-bar-total', fmtVND(tong));
      } else if (c.price) {
        // khách sạn chưa có «giá từ» công khai: vẫn hiện giá từ (giá combo × người lớn), chênh lệch phòng Rooty báo lại
        g('cd-sb-tier', 'Đổi khách sạn / số đêm: chưa gồm chênh lệch giá phòng, Rooty báo lại');
        g('cd-sb-unit', 'Từ ' + fmtVND(c.price + muaNl));
        g('cd-sb-total', 'Từ ' + fmtVND(comboPax.adult * (c.price + muaNl)) + (comboPax.child + comboPax.infant ? ' + trẻ em' : '')); g('mob-bar-total', 'Từ ' + fmtVND(comboPax.adult * (c.price + muaNl)));
      } else {
        g('cd-sb-tier', 'Đổi khách sạn / số đêm: Rooty báo giá lại');
        g('cd-sb-unit', 'Liên hệ');
        g('cd-sb-total', 'Rooty báo giá'); g('mob-bar-total', 'Rooty báo giá');
      }
    }
    var chua = [].filter.call(document.querySelectorAll('.cd-addon-chk:checked'), function (k) { return !(parseInt(k.dataset.price, 10) > 0); }).length;
    var tr = document.getElementById('cd-sb-flight');
    if (tr && muaNl) tr.textContent = tr.textContent + ' · Vé mua kèm +' + fmtVND(muaNl) + '/người lớn';
    if (tr && chua) tr.textContent = tr.textContent + ' · Vé mua kèm: Rooty báo giá';
    // Khách sạn từng đêm trong hộp tóm tắt kèm giá từ (giá bán công khai, không cộng vào tổng)
    var t = document.getElementById('cd-sb-nights-summary');
    if (t) t.innerHTML = comboNightsConfig.map(function (n, i) {
      var h = rtCbKs(n.hotelId) || {};
      return '<div class="flex justify-between gap-2 text-[11px]"><span class="text-slate-500">Đêm ' + (i + 1) + ' (' + n.area + '):</span><span class="text-slate-900 text-right">' + rtCbE(h.name || '—') +
        (h.rtGia ? '<br><span class="text-brand">từ ' + fmtVND(h.rtGia) + '/đêm</span>' : '') + '</span></div>';
    }).join('');
    var dt = document.getElementById('cd-checkout-display');
    if (dt) dt.textContent = dt.textContent.replace(' (12:00)', ' (trả phòng theo giờ khách sạn)');
  };
})();

/* ---- Mở trang sản phẩm combo: khách sạn đúng combo, ô ngày từ ngày mai, nội dung từ Single Product, lịch trình của combo ---- */
function rtCbNgay(n) {
  var d = new Date(); d.setDate(d.getDate() + n);
  return d.getFullYear() + '-' + ('0' + (d.getMonth() + 1)).slice(-2) + '-' + ('0' + d.getDate()).slice(-2);
}
function rtCbMo(c) {
  var $ = function (id) { return document.getElementById(id); };
  // khách sạn: mọi đêm ở khách sạn của combo (hoặc ?ks= từ dải «Chọn nhanh khách sạn» của trang danh mục)
  var ks = (location.search.match(/[?&]ks=([\w-]+)/) || [])[1], h = (ks && rtCbKs(ks)) || rtCbKs(c.defaultHotelId);
  if (h) comboNightsConfig = Array.from({ length: c.nights || 2 }, function () { return { area: h.area, hotelId: h.id }; });
  window.rtCbGoc = rtCbKs(c.defaultHotelId) ? Array.from({ length: c.nights || 2 }, function () { return c.defaultHotelId; }) : comboNightsConfig.map(function (n) { return n.hotelId; });
  // ô ngày nhận phòng: từ ngày mai
  var o = $('cd-checkin-input');
  if (o) { o.min = rtCbNgay(1); if (!o.value || o.value < o.min) o.value = rtCbNgay(7); }
  // mã combo tự đặt (RT-CB…) → ẩn; nhãn khu theo combo
  if ($('cd-code')) $('cd-code').style.display = 'none';
  if ($('cd-area-badge')) $('cd-area-badge').textContent = c.area === 'Bắc Đảo' ? '🎡 Bắc Đảo' : '🌅 Nam Đảo';
  // số khách sạn thật trong tiêu đề mục 3
  var nam = PARTNER_HOTELS.filter(function (x) { return x.area === 'Nam Đảo'; }).length, bac = PARTNER_HOTELS.filter(function (x) { return x.area === 'Bắc Đảo'; }).length;
  var h3 = [].filter.call(document.querySelectorAll('#page-combo-detail section h2'), function (x) { return /Phân Bổ Khách Sạn/i.test(x.textContent); })[0];
  var chu = window.RT_CB_CHU || {}; // chữ mục 3, 4 nhập ở trang Combo (tab «Chi tiết combo»), ô trống = giữ chữ mẫu
  if (h3) {
    h3.textContent = '3. Phân Bổ Khách Sạn Lưu Trú Theo Từng Đêm (' + (nam + bac) + ' KS)';
    var nh = h3.closest('section').querySelector('span[class*="bg-brand-light"]'), m3 = h3.parentElement.querySelector('p');
    if (nh) nh.textContent = chu.m3_nhan || ('Nam Đảo (' + nam + ' KS) · Bắc Đảo (' + bac + ' KS)');
    if (m3 && chu.m3_mo_ta) m3.textContent = chu.m3_mo_ta;
  }
  var h4 = [].filter.call(document.querySelectorAll('#page-combo-detail section h2'), function (x) { return /Vé Máy Bay/i.test(x.textContent); })[0];
  if (h4) {
    var m4 = h4.parentElement.querySelector('p'), n4 = h4.closest('section').querySelector('span[class*="bg-sky-50"]');
    if (m4 && chu.m4_mo_ta) m4.textContent = chu.m4_mo_ta;
    if (n4 && chu.m4_nhan) n4.textContent = chu.m4_nhan;
  }
  rtCbBaoGom(c);
  rtCbLichTrinh(c);
  renderComboNightHotels(); updateComboCalculation();
}
/* Mục 6.1 «Combo bao gồm / chưa bao gồm» + 6.3 trẻ em từ Single Product (ô «… bao gồm», «Chính sách trẻ em») */
function rtCbBaoGom(c) {
  var x = c.ct || {}, bg = document.getElementById('cd-bao-gom'), cg = document.getElementById('cd-chua-gom');
  if (x.bao_gom && bg) {
    var tam = document.createElement('div'); tam.innerHTML = x.bao_gom;
    var phan = { bao: [], chua: [] }, cur = 'bao';
    [].forEach.call(tam.querySelectorAll('li, p, h1, h2, h3, h4, h5'), function (n) {
      if (n.tagName !== 'LI' && n.closest('li')) return;
      var t = n.textContent.replace(/\s+/g, ' ').trim();
      if (!t) return;
      var tieu = /^H/.test(n.tagName) || (n.tagName === 'P' && t.length <= 70 && (/:$/.test(t) || (n.querySelector('strong,b') && n.querySelector('strong,b').textContent.trim() === t)));
      if (tieu) {
        if (/không bao gồm|chưa bao gồm/i.test(t)) { cur = 'chua'; return; }
        if (/bao gồm/i.test(t)) { cur = 'bao'; return; }
        phan[cur].push('<li class="font-extrabold text-slate-900 pt-1">' + rtCbE(t.replace(/:$/, '')) + '</li>'); return;
      }
      if (n.tagName === 'P' && !phan[cur].length && /bao gồm|dưới đây|các khoản/i.test(t)) return;
      phan[cur].push('<li>• ' + n.innerHTML.trim() + '</li>');
    });
    if (phan.bao.length) { bg.innerHTML = phan.bao.join(''); bg.classList.add('rt-cb-bg'); }
    if (phan.chua.length && cg) { cg.innerHTML = phan.chua.join(''); cg.classList.add('rt-cb-bg'); }
  }
  if (x.tre_em) {
    var te = [].filter.call(document.querySelectorAll('#page-combo-detail div'), function (d) { return /Chính sách Trẻ em/.test(d.textContent) && d.children.length === 0; })[0];
    var hop = te && te.nextElementSibling;
    if (hop) {
      var tam2 = document.createElement('div'); tam2.innerHTML = x.tre_em;
      var dong = [].map.call(tam2.querySelectorAll('li'), function (li) { return '• ' + li.innerHTML.trim(); });
      if (!dong.length) dong = [tam2.innerHTML];
      hop.innerHTML = '<div class="p-3.5 rt-cb-bg text-slate-700 leading-relaxed">' + dong.join('<br>') + '</div>' +
        '<div class="p-3.5 bg-sky-50/60 text-sky-950"><strong>Lưu ý vé phương tiện trẻ em:</strong> Giá vé máy bay, tàu, phà cho trẻ em và em bé theo quy định từng hãng — Rooty báo giá.</div>';
    }
  }
}
/* Mục 5: lịch trình theo ngày của chính combo (dữ liệu trang combo trên web); không có thì Rooty gửi lịch trình khi báo giá */
function rtCbLichTrinh(c) {
  var box = document.getElementById('cd-lich-trinh'), h2 = document.getElementById('cd-lt-h2');
  if (!box) return;
  if (h2) h2.textContent = '🗺️ 5. Lịch trình combo ' + c.duration;
  var ngay = (c.days || []).filter(function (x) { return /^Ngày\s*\d/i.test(x.title); });
  if (!ngay.length) {
    box.innerHTML = '<div class="bg-slate-50 border border-slate-200 rounded-xl p-3.5 md:col-span-3 text-slate-600">Rooty Trip gửi lịch trình chi tiết của combo khi báo giá — anh/chị bấm «Nhận tư vấn báo giá».</div>';
    return;
  }
  box.className = 'grid grid-cols-1 md:grid-cols-' + Math.min(ngay.length, 3) + ' gap-3 text-xs';
  box.innerHTML = ngay.map(function (d, i) {
    var ten = d.title.replace(/^Ngày\s*\d+\s*[:–-]?\s*/i, '').replace(/\s*\([^)]*\)\s*$/, '');
    var dong = (d.lines || []).map(function (l) { return l.replace(/^[–\-•]\s*/, '').trim(); }).filter(function (l) { return l && !/^Lịch trình chi tiết/i.test(l); });
    if (!ten && dong.length) ten = dong.shift();
    return '<div class="bg-slate-50 border border-slate-200 rounded-xl p-3.5"><span class="px-2 py-0.5 rounded bg-brand text-white font-extrabold">NGÀY ' + (i + 1) + '</span>' +
      '<div class="font-extrabold text-slate-900 mt-2">' + rtCbE(ten) + '</div>' +
      '<ul class="text-slate-600 mt-1 leading-relaxed space-y-0.5">' + dong.map(function (l) { return '<li>• ' + rtCbE(l) + '</li>'; }).join('') + '</ul></div>';
  }).join('');
}

/* ---- Trang danh mục: banner theo URL / CMS, lọc sẵn 3N2Đ / 4N3Đ, dải khách sạn thật, bảng so sánh, Cẩm nang từ CMS ---- */
function rtCbDsChu(b) {
  var d = window.RT_CB_DS || {};
  if (!b) return;
  var nhan = b.querySelector('[class$="-badge"]'), h1 = b.querySelector('h1'), mo = b.querySelector('[class$="-desc"], [class$="-sub"]');
  if (nhan && d.nhan) nhan.textContent = d.nhan;
  if (h1 && d.tieu_de) h1.innerHTML = rtCbE(d.tieu_de) + (d.tieu_de_mau ? ' <span>' + rtCbE(d.tieu_de_mau) + '</span>' : '');
  if (mo && d.mo_ta) mo.textContent = d.mo_ta;
}
function rtCbDsCuoi() {
  var d = window.RT_CB_DS || {};
  // /3n2d/, /4n3d/: lọc sẵn theo số đêm
  var loc = { '3n2d': '3N2Đ', '4n3d': '4N3Đ' }[d.loc];
  if (loc) {
    var nut = [].filter.call(document.querySelectorAll('.combo-pill'), function (b) { return (b.getAttribute('onclick') || '').indexOf("'" + loc + "'") >= 0; })[0];
    if (nut) { comboDurFilter = loc; nut.className = 'combo-pill px-3.5 py-1.5 rounded-full text-xs font-bold bg-brand text-white whitespace-nowrap';
      [].forEach.call(document.querySelectorAll('.combo-pill'), function (b) { if (b !== nut) b.className = 'combo-pill px-3.5 py-1.5 rounded-full text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 whitespace-nowrap'; }); }
  }
  // dải «Chọn nhanh khách sạn»: khách sạn thật (Nam Đảo rồi Bắc Đảo), mở combo có khách sạn đó (hoặc combo cùng khu) với ?ks=
  var dai = [].filter.call(document.querySelectorAll('#combo-catalog-filters span'), function (s) { return /^Chọn nhanh/.test(s.textContent.trim()); })[0];
  dai = dai && dai.parentElement;
  if (dai) {
    var nut2 = function (h) {
      var c = COMBOS.filter(function (x) { return x.defaultHotelId === h.id; })[0] || COMBOS.filter(function (x) { return x.area === h.area; })[0];
      if (!c || !c.url) return '';
      var nam = h.area === 'Nam Đảo';
      return '<a href="' + rtCbE(c.url + (c.url.indexOf('?') < 0 ? '?' : '&') + 'ks=' + h.id) + '" class="px-2.5 py-1 rounded-lg ' + (nam ? 'bg-amber-50 text-amber-900 border border-amber-200 hover:bg-amber-100' : 'bg-emerald-50 text-brand border border-emerald-200 hover:bg-emerald-100') + ' font-bold whitespace-nowrap">' + rtCbE(h.name) + '</a>';
    };
    var nam = PARTNER_HOTELS.filter(function (h) { return h.area === 'Nam Đảo'; }), bac = PARTNER_HOTELS.filter(function (h) { return h.area === 'Bắc Đảo'; });
    dai.innerHTML = '<span class="font-extrabold text-slate-500 whitespace-nowrap mr-1">Chọn nhanh khách sạn:</span>' + nam.map(nut2).join('') + '<span class="text-slate-300">|</span>' + bac.map(nut2).join('');
  }
  // bảng so sánh: khách sạn + giá «từ» theo dữ liệu thật (combo «Liên hệ» không tính)
  var ss = document.getElementById('rt-cb-ss');
  if (ss) {
    var tam = function (ds) { var g = ds.map(function (c) { return c.price; }).filter(function (x) { return x > 0; }); if (!g.length) return 'Liên hệ'; var a = Math.min.apply(null, g), b = Math.max.apply(null, g); return a === b ? fmtVND(a) : fmtVND(a) + ' – ' + fmtVND(b); };
    var ten = function (khu) { return PARTNER_HOTELS.filter(function (h) { return h.area === khu; }).map(function (h) { return rtCbE(h.name); }).join(', '); };
    var hang = ss.querySelectorAll('tr');
    if (hang[0]) { hang[0].children[1].innerHTML = ten('Nam Đảo'); hang[0].children[3].textContent = tam(COMBOS.filter(function (c) { return c.area === 'Nam Đảo'; })); }
    if (hang[1]) { hang[1].children[1].innerHTML = ten('Bắc Đảo'); hang[1].children[3].textContent = tam(COMBOS.filter(function (c) { return c.area === 'Bắc Đảo'; })); }
    if (hang[2]) { hang[2].children[1].textContent = 'Tự chọn khách sạn từng đêm (Bắc Đảo + Nam Đảo) trên trang chi tiết combo — Rooty báo giá theo khách sạn đã chọn'; hang[2].children[3].textContent = 'Rooty báo giá'; }
  }
  // Cẩm nang «Cùng đọc» từ CMS (page 293); chưa chọn bài = ẩn khối (bài mẫu của bản thiết kế không có thật)
  var cn = [].filter.call(document.querySelectorAll('#page-combo-catalog h3'), function (x) { return /Cùng đọc/.test(x.textContent); })[0];
  var khoiCn = cn && cn.parentElement.parentElement;
  if (khoiCn) {
    if (!d.bai || !d.bai.length) khoiCn.style.display = 'none';
    else {
      if (d.cn_tieu_de) cn.textContent = d.cn_tieu_de;
      var gn = khoiCn.querySelector('span'); if (gn && d.cn_nhan) gn.textContent = d.cn_nhan;
      khoiCn.querySelector('.grid').innerHTML = d.bai.map(function (b) {
        return '<a href="' + rtCbE(b.url) + '" class="block rounded-xl border border-slate-100 bg-slate-50 overflow-hidden hover:border-brand/30 transition">' +
          (b.img ? '<img src="' + rtCbE(b.img) + '" alt="' + rtCbE(b.ten) + '" class="w-full h-36 object-cover" loading="lazy">' : '') +
          '<div class="p-4">' + (b.cat ? '<span class="text-[11px] font-extrabold text-brand uppercase">Cùng đọc · ' + rtCbE(b.cat) + '</span>' : '') +
          '<h4 class="font-bold text-sm text-slate-900 mt-1 line-clamp-2">' + rtCbE(b.ten) + '</h4>' +
          (b.tom ? '<p class="text-xs text-slate-500 mt-1.5 line-clamp-2">' + rtCbE(b.tom) + '</p>' : '') + '</div></a>';
      }).join('');
    }
  }
}

/* ---- Chặng vé máy bay / tàu / phà: 5 nút → 1 ô chọn sổ xuống (như tour trọn gói, chị Hân 28/12/2026) ---- */
document.addEventListener('DOMContentLoaded', function () {
  var a = document.getElementById('cd-route-none');
  if (!a || document.getElementById('cd-route-sel')) return;
  var w = a.parentNode, s = document.createElement('select');
  s.id = 'cd-route-sel'; s.className = 'rt-route-sel'; s.setAttribute('aria-label', 'Chọn cách đến Phú Quốc');
  [].forEach.call(w.querySelectorAll('button[id^="cd-route-"]'), function (b) {
    var o = document.createElement('option');
    o.value = b.id.replace('cd-route-', ''); o.textContent = b.textContent.trim().replace(/\s+/g, ' ');
    s.appendChild(o);
  });
  try { if (typeof comboRouteKey !== 'undefined') s.value = comboRouteKey; } catch (e) {}
  s.addEventListener('change', function () { setComboRoute(s.value); });
  var nhan = document.createElement('label'); nhan.className = 'rt-route-nhan'; nhan.htmlFor = 'cd-route-sel'; nhan.textContent = 'Cách đến Phú Quốc';
  w.style.display = 'none'; w.after(nhan); nhan.after(s);
});
/* «Mẫu phân bổ nhanh» khách sạn: các nút → 1 ô chọn sổ xuống; khung này vẽ lại mỗi lần đổi khách sạn nên theo dõi và dựng lại */
document.addEventListener('DOMContentLoaded', function () {
  var p = document.getElementById('cd-hotel-presets');
  if (!p) return;
  var dung = function () {
    var nut = [].slice.call(p.querySelectorAll('button[onclick*="applyComboHotelPreset"]'));
    if (!nut.length || p.querySelector('select')) return;
    var s = document.createElement('select');
    s.className = 'rt-route-sel rt-preset-sel'; s.setAttribute('aria-label', 'Chọn nhanh phân bổ khách sạn');
    s.innerHTML = '<option value="">Chọn nhanh phân bổ Bắc / Nam Đảo…</option>' + nut.map(function (b) {
      var k = (b.getAttribute('onclick').match(/'([^']+)'/) || [])[1] || '';
      return '<option value="' + k + '">' + b.textContent.trim().replace(/\s+/g, ' ').replace(/</g, '&lt;') + '</option>';
    }).join('');
    s.addEventListener('change', function () { if (s.value) applyComboHotelPreset(s.value); });
    nut.forEach(function (b) { b.style.display = 'none'; });
    [].forEach.call(p.querySelectorAll('span'), function (x) { if (/phân bổ nhanh/i.test(x.textContent)) x.style.display = 'none'; });
    p.appendChild(s);
  };
  dung();
  new MutationObserver(dung).observe(p, { childList: true });
});

(function () {
  var M = window.RT_CB_MUA || {};
  [].forEach.call(document.querySelectorAll('.cd-addon-chk'), function (k) {
    var x = M[k.dataset.name]; if (!x || !x.gia) return;
    k.dataset.price = String(x.gia);
    var o = k.closest('label') && k.closest('label').querySelector('span.font-extrabold');
    if (o) { o.textContent = '+' + fmtVND(x.gia) + '/người lớn'; o.className = 'font-extrabold text-rose-600 text-right'; }
  });
})();

(function () {
  var T = window.RT_TG_TAU || {}, ds = T.ds || [];
  if (!ds.length || typeof FLIGHT_OPTIONS === 'undefined') return;
  ['ferry', 'hatien'].forEach(function (k) {
    var r = FLIGHT_OPTIONS[k]; if (!r) return;
    var lay = function (chieu) {
      return ds.filter(function (x) { return x.tuyen === k && x.chieu === chieu; }).map(function (x, i) {
        var co = /\d{1,2}:\d{2}/.test(x.gio);
        return { id: k + '-' + chieu + i, airline: x.hang || 'Tàu cao tốc', code: co ? 'Khởi hành ' + x.gio : 'Rooty báo giờ khi đặt', dep: co ? x.gio : 'Rooty báo giờ khi đặt', arr: '',
          bag: x.te ? 'Trẻ em: ' + fmtVND(x.te) : 'Giá trẻ em: Rooty báo', price: x.nl || 0, te: x.te || 0, checkFare: !x.nl };
      });
    };
    var di = lay('di'), ve = lay('ve');
    if (di.length) r.outbound = di;
    if (ve.length) r.inbound = ve;
    if (k === 'hatien' && di.length) { r.label = 'Tàu Hà Tiên ⇄ Phú Quốc'; r.portNote = 'Tàu cao tốc Hà Tiên ⇄ Phú Quốc' + (T.ghi ? ' · ' + T.ghi : ''); }
    else if (k === 'ferry' && di.length) r.portNote = 'Cảng Rạch Giá ⇄ Cảng Bãi Vòng Phú Quốc' + (T.ghi ? ' · ' + T.ghi : '');
  });
  if (ds.some(function (x) { return x.tuyen === 'hatien'; })) document.addEventListener('DOMContentLoaded', function () {
    setTimeout(function () {
      var o = document.querySelector('#cd-route-sel option[value="hatien"]'); if (o) o.textContent = '🚢 Tàu Hà Tiên ⇄ Phú Quốc';
    }, 0);
  });
  var cu = window.updateComboCalculation;
  if (typeof cu !== 'function') return;
  window.updateComboCalculation = function () {
    cu.apply(this, arguments);
    if (comboRouteKey !== 'ferry' && comboRouteKey !== 'hatien') return;
    var r = FLIGHT_OPTIONS[comboRouteKey], o = r.outbound[comboOutIdx] || r.outbound[0], v = r.inbound[comboInIdx] || r.inbound[0];
    if (!o || !v || !o.price || !v.price) return;
    var g = function (id) { return document.getElementById(id); }, t = g('cd-sb-total'), n = t ? parseInt(t.textContent.replace(/\D/g, ''), 10) : 0;
    if (!(n > 0)) return; // «Rooty báo giá» (đổi khách sạn / số đêm)
    // tổng combo = giá combo × người lớn → cộng vé tàu khứ hồi người lớn + trẻ em (giá vé trẻ em của hãng)
    var them = (comboPax.adult || 0) * (o.price + v.price) + (comboPax.child || 0) * ((o.te || 0) + (v.te || 0));
    var duoi = /\+ trẻ em/.test(t.textContent) ? ' + trẻ em' : '', tu = /^Từ /.test(t.textContent) ? 'Từ ' : '';
    t.textContent = tu + fmtVND(n + them) + duoi;
    if (g('mob-bar-total')) g('mob-bar-total').textContent = tu + fmtVND(n + them);
    if (g('cd-sb-flight')) g('cd-sb-flight').textContent = o.dep + ' & ' + v.dep + ' · vé tàu khứ hồi +' + fmtVND(them);
  };
})();
/* Điện thoại — thanh mục dính ở trang chi tiết Tour trọn gói / Combo (như Tour trong ngày, chị Hân 29/12/2026); đánh dấu trang có thanh đặt dưới đáy để nâng nút chat. */
(function () {
  var TEN = [[/hạng gói/i, 'Hạng gói'], [/thời lượng|nhận phòng/i, 'Ngày & đêm'], [/bảng giá|khởi hành/i, 'Giá & ngày'], [/vé máy bay|tàu cao tốc|phà/i, 'Vé đi lại'], [/khách sạn|lưu trú/i, 'Khách sạn'], [/điểm nhấn|nổi bật/i, 'Điểm nhấn'],
    [/lịch trình/i, 'Lịch trình'], [/bao gồm/i, 'Bao gồm'], [/chính sách|lưu ý|quy định|điều khoản/i, 'Chính sách'], [/câu hỏi/i, 'Hỏi đáp']];
  var cao = function () {
    var h = document.querySelector('header.header, header');
    var p = h ? getComputedStyle(h).position : '';
    return h && (p === 'sticky' || p === 'fixed') ? h.offsetHeight : 0;
  };
  var lam = function () {
    var mb = document.getElementById('mobileStickyBar');
    document.documentElement.classList.toggle('rt-co-mbar', !!(mb && mb.offsetParent));
    if (window.innerWidth > 767) return;
    var trang = [].filter.call(document.querySelectorAll('#page-tour-detail, #page-combo-detail'), function (t) { return t.offsetParent; })[0];
    if (!trang || trang.querySelector('.rt-mnav')) return;
    var muc = [];
    [].forEach.call(trang.querySelectorAll('section h2'), function (h, i) {
      if (!h.offsetParent) return;
      var m = TEN.filter(function (x) { return x[0].test(h.textContent); })[0];
      if (!m || muc.some(function (x) { return x.t === m[1]; })) return;
      var s = h.closest('section');
      if (!s.id) s.id = 'rt-muc-' + i;
      muc.push({ t: m[1], s: s });
    });
    if (muc.length < 3) return;
    var hd = cao();
    document.documentElement.style.setProperty('--rt-hdr', hd + 'px');
    var nav = document.createElement('nav');
    nav.className = 'rt-mnav';
    nav.setAttribute('aria-label', 'Mục trong trang');
    nav.innerHTML = muc.map(function (x) { return '<a href="#' + x.s.id + '">' + x.t + '</a>'; }).join('');
    muc.forEach(function (x) { x.s.style.scrollMarginTop = (hd + 60) + 'px'; });
    // đặt ở đầu cột nội dung (trước mục đầu tiên cùng cột với «Vé đi lại» / mục đầu)
    var dau = (muc.filter(function (x) { return x.t === 'Vé đi lại'; })[0] || muc[0]).s;
    var cot = dau.parentElement, truoc = [].filter.call(cot.children, function (c) { return c.tagName === 'SECTION'; })[0] || dau;
    truoc.before(nav);
    var a = [].slice.call(nav.querySelectorAll('a'));
    var danh = function () {
      var y = hd + 70, on = 0;
      muc.forEach(function (x, i) { if (x.s.getBoundingClientRect().top <= y) on = i; });
      a.forEach(function (l, i) {
        if (l.classList.contains('on') !== (i === on)) {
          l.classList.toggle('on', i === on);
          if (i === on) nav.scrollTo({ left: l.offsetLeft - 12, behavior: 'smooth' });
        }
      });
    };
    window.addEventListener('scroll', danh, { passive: true });
    danh();
  };
  document.addEventListener('DOMContentLoaded', function () { lam(); setTimeout(lam, 1500); });
  window.addEventListener('resize', function () { lam(); });
})();
RTCB;
?>
</script>
<?php if ( '' !== $slug ) : ?>
<script id="rt-cb-gui">
<?php echo <<<'RTCB'
/* Combo · hộp «Giữ chỗ miễn phí / Tư vấn báo giá»: gửi thật qua Contact Form 7 (form ẩn .rt-cb-cf7, Turnstile) rồi mới hiện màn hình «đã gửi».
 * Bản local chỉ hiện thông báo kèm mã tiếp nhận giả (RT-HOLD-2026 / RT-TV-2026) — bỏ mã; yêu cầu chưa phải xác nhận, Rooty gọi / Zalo kiểm tra và báo giá. */
(function () {
  var $ = function (id) { return document.getElementById(id); };
  var cf = document.querySelector('.rt-cb-cf7 form.wpcf7-form');
  var sitekey = cf && cf.querySelector('[data-sitekey]') ? cf.querySelector('[data-sitekey]').getAttribute('data-sitekey') : '';
  var esc = function (s) { return String(s).replace(/[&<>"']/g, function (c) { return '&#' + c.charCodeAt(0) + ';'; }); };
  var tuVan = function () { return typeof currentModalMode !== 'undefined' && currentModalMode === 'consult'; };
  var hang = function () { var n = $('modalSubmitBtn'); return n ? n.parentNode : null; };
  var loi = function (t) {
    var p = $('rt-cb-loi');
    if (!p && hang()) { p = document.createElement('p'); p.id = 'rt-cb-loi'; p.className = 'rt-cb-loi'; hang().before(p); }
    if (p) { p.textContent = t; p.hidden = !t; }
  };
  var nut = function (ban) { var n = $('modalSubmitBtn'); if (n) n.disabled = ban; };
  var xong = function (ten, sdt, ghi) {
    var tv = tuVan();
    $('successHeading').textContent = tv ? 'Đã Gửi Yêu Cầu Tư Vấn Báo Giá Thực Tế!' : 'Đã Gửi Yêu Cầu Giữ Chỗ (Chưa Thanh Toán)';
    $('successMessage').textContent = 'Yêu cầu này chưa phải xác nhận đặt combo. Rooty Trip kiểm tra phòng khách sạn và vé, gọi hoặc nhắn Zalo báo giá chính xác. Yêu cầu chỉ được giữ khi Rooty đã xác nhận; khi chốt, đặt cọc theo chính sách (tour trọn gói, combo: tối thiểu 70%).';
    $('successReceiptBox').innerHTML =
      '<div class="flex justify-between gap-2 pb-1.5 border-b border-slate-200"><span class="text-slate-500">Khách hàng:</span><strong class="text-slate-900">' + esc(ten) + ' · ' + esc(sdt) + '</strong></div>' +
      (ghi ? '<div class="pb-1.5 border-b border-slate-200 text-slate-600"><strong>Ghi chú:</strong> ' + esc(ghi) + '</div>' : '') +
      $('modalSummaryRows').innerHTML;
    $('modalFormStep').classList.add('hidden');
    $('modalSuccessStep').classList.remove('hidden');
  };

  window.submitBookingDemo = function () {
    var ten = $('modalCustName').value.trim(), sdt = $('modalCustPhone').value.trim(), ghi = $('modalCustNote').value.trim();
    if (!ten || sdt.replace(/\D/g, '').length < 9) { loi('⚠️ Vui lòng nhập Họ tên và Số điện thoại / Zalo để nhân viên liên hệ!'); return; }
    if (!cf) { loi('Chưa gửi được. Anh/chị vui lòng gọi hotline 088.606.8886.'); return; }
    var combo = typeof activeCombo !== 'undefined' && activeCombo ? activeCombo.title : '';
    var tom = String($('modalSummaryRows').innerText || '').replace(/[ \t]+/g, ' ').replace(/ ?\n ?/g, '\n').replace(/\n{2,}/g, '\n').trim();
    var them = [].map.call(document.querySelectorAll('.cd-addon-chk:checked'), function (k) { return k.dataset.name; });
    var set = function (n, v) { var el = cf.querySelector('[name="' + n + '"]'); if (el) el.value = v; };
    set('ho-ten', ten); set('dien-thoai', sdt);
    var tong = $('cd-sb-total') ? 'Tổng dự kiến trên web: ' + $('cd-sb-total').textContent.trim() : '';
    set('noi-dung', ['[Combo] ' + (tuVan() ? 'Tư vấn' : 'Giữ chỗ') + ' – ' + combo, '(' + location.href.split(/[?#]/)[0] + ')', tom,
      them.length ? 'Mua kèm (Rooty báo giá): ' + them.join(', ') : '', tong,
      ghi ? 'Ghi chú của khách: ' + ghi : '', 'Họ tên: ' + ten, 'Điện thoại / Zalo: ' + sdt].filter(Boolean).join('\n'));
    var tok = cf.querySelector('[name="cf-turnstile-response"]');
    var di = function () {
      loi(''); nut(true);
      var w = cf.closest('.wpcf7') || cf.parentNode, ds = ['wpcf7mailsent', 'wpcf7invalid', 'wpcf7spam', 'wpcf7mailfailed'];
      var nghe = function (ev) {
        ds.forEach(function (k) { w.removeEventListener(k, nghe); });
        nut(false);
        if (ev.type === 'wpcf7mailsent') { xong(ten, sdt, ghi); return; }
        var m = (cf.querySelector('.wpcf7-response-output') || {}).textContent || '';
        loi((m.trim() || 'Chưa gửi được yêu cầu.') + ' Anh/chị thử lại hoặc gọi hotline 088.606.8886.');
        var o = document.querySelector('#bookingModalOverlay .rt-ts');
        if (window.turnstile && o) try { turnstile.reset(o); } catch (e) {}
      };
      ds.forEach(function (k) { w.addEventListener(k, nghe); });
      if (cf.requestSubmit) cf.requestSubmit(); else cf.dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }));
    };
    if ((tok && tok.value) || !sitekey || !window.turnstile) { di(); return; }
    // chưa có mã chống spam → hiện ô xác minh ngay trong hộp đặt, xác minh xong tự gửi
    var o = document.querySelector('#bookingModalOverlay .rt-ts');
    if (!o && hang()) {
      o = document.createElement('div'); o.className = 'rt-ts'; hang().before(o);
      turnstile.render(o, { sitekey: sitekey, callback: function (t) {
        if (!tok) { tok = document.createElement('input'); tok.type = 'hidden'; tok.name = 'cf-turnstile-response'; cf.appendChild(tok); }
        tok.value = t; di();
      } });
    }
    loi('Vui lòng xác minh chống spam bên trên — xác minh xong yêu cầu tự gửi.');
  };
})();
RTCB;
?>
</script>
<?php endif; ?>
	<?php
	get_footer();
	exit;
} );
