# Tour đoàn + Dịch vụ (bản local theo demo netlify) — dữ kiện cần chị xác nhận

Bản local: `reports/trang-moi-local/` (chạy `python -X utf8 reports/trang-moi-local/build_local.py`, xem ở http://localhost:8050/).
Bố cục, chữ, tính năng lấy nguyên từ demo https://webrootytripcom.netlify.app/; header/footer là của rootytrip.com.
Đổi màu sang bộ xanh ngọc · vàng · hồng cam, chữ Be Vietnam Pro. Chưa đưa gì lên web.

## Đã tự sửa theo luật CLAUDE.md (không cần hỏi)

- Hotline lạ (0339 062 222, 0933 555 222, 0936 828 328, 0983.267.889) → **088.606.8886**.
- Địa chỉ «Suối Mây, Dương Tơ, Kiên Giang» → **191 Trần Hưng Đạo, KP Cửa Lấp, Đặc khu Phú Quốc, An Giang**.
- Gỡ «24/7» (7 chỗ), «Số 1 tại Phú Quốc», «Lựa chọn số 1», «Giá tốt nhất phân khúc 5*».
- Ẩn nút «Đổi ảnh Banner» (công cụ sửa ảnh của demo, khách không được thấy).

## Cần chị trả lời trước khi dựng lên WordPress

### Cả hai trang
1. **Ảnh**: toàn bộ là ảnh Unsplash (ảnh mạng, không phải Rooty). Chị cho dùng ảnh Rooty nào (thư viện Media / ảnh đoàn thật)?
2. **«Báo chí truyền thông đưa tin»: VnExpress, CafeF, Dân Trí, Znews, Kênh14, Tạp chí Du lịch.** Có bài thật không? Không có thì gỡ cả dải logo.
3. **Con số năng lực**: «8+ năm», «7.500+ lượt khách mỗi tháng», «200+ đoàn MICE», «1.000+ khách/đoàn», «50+ resort quỹ sỉ», «100% xe & cano chính chủ», «thành công 100%». Số nào đúng, số nào gỡ?

### Tour đoàn (/tour-doan-phu-quoc/)
4. **Giá 6 gói** (2.890.000 · 3.690.000 · 4.450.000 · 4.890.000 · 5.390.000 · 6.950.000đ/khách) và công cụ ước tính (2.850.000–3.450.000đ, 4N3Đ +1,25–1,45 triệu). Đây là giá demo tự đặt, wiki chưa có giá tour đoàn. Lấy giá ở đâu, hay ghi «Liên hệ báo giá»?
5. **3 case study** («Tập đoàn công nghệ 320 nhân sự, 8 cano riêng», «Hội nghị 180 đối tác tại Wyndham Grand», «Công ty dược 95 thành viên»), kèm lời khen và «tiết kiệm 18–20%». Có đoàn thật không? Không có thì gỡ, vì luật cấm bịa lời khách và số liệu.
6. **Quà tặng và cam kết**: «Tặng ekip Media & Flycam theo đoàn», «miễn phí thiết kế Backdrop/Standee/Banner xe», «bảo hiểm du lịch 100.000.000đ/khách», «báo giá trong 2H», «tối ưu tới 20% chi phí». Cái nào Rooty làm thật?
7. Tên resort trong gói (Wyndham Grand, JW Marriott, Premier Village, Vinpearl, InterContinental) chỉ là gợi ý, hay Rooty có hợp đồng với các nơi này?

### Dịch vụ (/dich-vu/ — trang mới)
8. **«Giá Đại Lý Cấp 1», «Quỹ phòng đại lý cấp 1», «Cam kết giá thấp hơn các trang đặt phòng quốc tế», «rẻ hơn OTA đến 20%».** Rooty có hợp đồng đại lý với các resort này không? Luật hiện chỉ xác nhận Sun Group / Vingroup.
9. **Giá trong dữ liệu**: 8 resort (từ 1.150.000đ/đêm), vé máy bay (từ 980.000đ), bảng cước xe/cano (đón sân bay từ 200.000đ, cano 3–4 đảo), combo 3N2Đ 4.290.000đ «giảm 25%» (5.720.000đ). Lấy giá theo wiki bảng giá nào? Combo này có bán thật không?
10. **Vé máy bay «Giữ chỗ 24h miễn phí»: demo tự sinh mã PNR 6 ký tự giả** rồi đưa cho khách. Em đề nghị bỏ mã PNR giả, đổi thành «Gửi yêu cầu giữ chỗ → nhân viên gọi lại». Chị có đồng ý không? Rooty có xuất vé máy bay không?
11. **Mã ưu đãi «ROOTYFLY10» giảm 10% tour cano 4 đảo / xe đón sân bay.** Mã này có thật không?
12. «Đội xe đời mới 2024–2026», «Xe 4 chỗ Vios/Accent 2024», «xe máy AirBlade/Vision/Lead 2024», cano 18/25/35 chỗ: đây là xe của Rooty hay xe thuê ngoài?
13. **Bộ chọn tiền tệ** (USD/KRW/JPY/CNY/RUB): bản local đang ẩn, chỉ hiện VND. Trang VN có cần đổi tiền không?

## Khi chị duyệt xong

Em sẽ đưa lên WordPress giống trang vé tham quan:
- dữ liệu (giá, ảnh, gói) nhập trong khung CMS;
- xem thử bằng `?giao_dien=moi` (không index);
- có công tắc «Dùng giao diện mới (khách thấy)»;
- giữ nguyên URL /tour-doan-phu-quoc/;
- tạo trang /dich-vu/ mới sau khi chị OK.
