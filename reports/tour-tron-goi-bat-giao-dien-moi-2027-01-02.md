# Bật giao diện mới cho trang chi tiết tour trọn gói — 02/01/2027

Chị Hân yêu cầu: «trang chi tiết tour trọn gói em cho giao diện mới đi».

## Đã làm

Bật ở Bảng điều khiển «Giao diện mới» (wp-admin → admin.php?page=rooty-giao-dien-moi), cột «Khách thấy giao diện mới». Trước đó đã bật 2/10 (trang danh mục 2496 + tour 31293). Nay bật thêm 8 tour:

| ID | Tour | Cảnh báo ở trang sửa trước khi bật |
|---|---|---|
| 80728 | Tour Phú Quốc 3 Ngày 2 Đêm Nam & Bắc Đảo | không có |
| 80794 | Tour Phú Quốc 3 Ngày 2 Đêm Trải Nghiệm Đảo Ngọc | không có |
| 80975 | Tour Phú Quốc 3 Ngày 2 Đêm Biển Xanh & VinWonders | không có |
| 80976 | Tour Phú Quốc 4N3Đ Hòn Thơm, VinWonders & Safari | không có |
| 31158 | Tour Phú Quốc 3N2Đ Cho Khách Nghỉ Dưỡng Tại Vinpearl | không có |
| 18332 | Tour Phú Quốc 3N2Đ Dành Cho Khách Lần Đầu Đến Đảo | không có |
| 54234 | Tour Du Lịch Phú Quốc 3N2Đ Dành Cho Gia Đình | Tab «Lịch trình» trống → đã nhập (xem dưới) |
| 61129 | Tour Phú Quốc 3N2Đ Vé Tàu Khứ Hồi Trọn Gói | không có |

### Tour 54234: nhập lịch trình
Sau khi bật, mục «4. Lịch trình chi tiết từng ngày» chỉ hiện dòng «Xem lịch trình chi tiết trên trang tour», không có lịch trình.
- Em chép lịch trình 3 ngày của trang cũ (ô theme, đã sửa câu Cầu Hôn hôm nay) vào ô «Lịch trình từng ngày» (rt_tg_lt_ngay): 3 ngày, 15 mốc.
- Không thêm dữ kiện mới. Bỏ «cáp treo vượt biển dài nhất thế giới» (so sánh nhất).
- Giữ «Từ 01/01/2027 khách tự mua vé Aquatopia».
- Đã lưu, cảnh báo «Lịch trình trống» mất, trang thật hiện đủ 3 ngày.

## Kiểm (đã xoá cache WP Rocket tất cả ngôn ngữ)

| Kiểm | Kết quả |
|---|---|
| Bảng điều khiển: 10/10 công tắc tour trọn gói đang bật | PASS |
| 9 trang chi tiết, không đăng nhập, không cache: trả 200, ra giao diện tour trọn gói mới (`RT_TG_CHI_TIET` = slug của trang), không ra khung combo, không noindex | PASS |
| Thẻ title giữ như cũ (SEO lock) | PASS |
| 54234, 61129 mở trên trình duyệt: đủ 6 mục, lịch trình có, không lỗi JS | PASS |
| 7 tour còn lại mở trên trình duyệt (xem hình) | NOT TESTED (chỉ kiểm mã trang + dữ liệu lịch trình 3–4 ngày) |
| Đặt thử / giữ chỗ trên giao diện mới | NOT TESTED (đặt thử tạo đơn thật) |
| Bản dịch EN/KO/ZH/RU/JA | NOT TESTED (giao diện mới tour trọn gói chỉ cho bản tiếng Việt) |

- 54234 cũng nằm trong danh sách combo của code #89503. Nếu admin mở link có `?giao_dien=moi`, trang vẫn ra khung combo (chỉ là xem thử, khách không thấy).
- Khách thấy giao diện tour trọn gói vì công tắc combo của 54234 đang tắt.

## Cần chị xem

1. **Phụ thu Tết cộng trên cả gói (NEED APPROVAL).**
   - Cả 8 tour (và 31293) có dòng «Giá theo ngày đi» 05/02–10/02/2027 +20% (Tết), một số tour có thêm 01/01/2027 +20%.
   - Kiểu «+%» nhân trên cả giá gói, gồm khách sạn + vé cáp treo / VinWonders / Safari.
   - Luật 31/12/2026: ngày lễ chỉ cộng 20% phần tour, vé đi kèm giữ giá.
   - Cần chị chốt cách tính cho tour trọn gói (gói có cả khách sạn) trước Tết. Em chưa sửa.
2. **Khách sạn mặc định ở khung tạm tính (NEED VERIFICATION).**
   - Khung đặt bên phải chọn sẵn «Đêm 1 Wyndham Garden · Đêm 2 Venice Hotel», ghi «Giá phòng: Rooty báo giá».
   - Nhưng mục «Bao gồm» của 54234 ghi 1 đêm VinHolidays + 1 đêm Địa Trung Hải.
   - Đây là cách bản mẫu chọn khách sạn (31293 đã bật từ trước cũng vậy). Em chưa đổi.
