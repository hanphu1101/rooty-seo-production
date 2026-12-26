# Trang «Tour đoàn Phú Quốc» giao diện mới — 26/12/2026

**Snippet:** WPCode #88150 «Rooty · Trang tour đoàn giao diện mới» (riêng, PHP · Run Everywhere), nguồn `reports/tour-doan-moi/` → `build.py` → `wpcode-tour-doan.php`.
**Trang:** page 83186 https://rootytrip.com/tour-doan-phu-quoc/ — URL, title, canonical, schema giữ nguyên (Rank Math).

## Chị Hân chốt (26/12/2026)
- H1 theo mẫu: «Tour Doanh Nghiệp Phú Quốc Trọn Gói – Company Trip, Team Building & MICE».
- Các câu cam kết của mẫu (Flycam, phản hồi 2 giờ, đoàn từ 20 khách, đội tàu cano riêng, đối tác resort 4-5★, hotline trưởng phòng MICE, giá hợp đồng tốt nhất, không qua trung gian…) **giữ y như mẫu** — chị xác nhận.
- 6 gói tour + lịch trình mẫu: dùng nội dung mẫu, sửa trong CMS; giá «Liên hệ báo giá».

## Đã làm
- Giao diện đúng mẫu netlify: CSS «rt-v2» của mẫu dùng nguyên; chỉ dựng các khối mẫu đang hiện (đầu trang, 4 trụ cột, gói tour, vì sao chọn, so sánh, checklist 8 hạng mục, báo giá + form, hộp lịch trình, hộp Zalo/thông báo). Khối mẫu đang ẩn (dải chạy chữ, case study, đối tác) không đưa lên.
- Ảnh Unsplash của mẫu → ảnh đang dùng trên trang tour đoàn hiện tại (rootytrip.com/wp-content/uploads).
- CMS: khung «Rooty · Trang tour đoàn (giao diện mới)» trong trang sửa page, 7 tab, mọi chữ / ảnh / gói / lịch trình / lựa chọn form sửa được. Đã bấm «Nạp nội dung mẫu vào ô»: 4 trụ cột, 6 gói (19 ngày lịch trình), 4 lý do, 8 hạng mục đã nằm trong ô.
- Form: gửi qua Contact Form 7 #83196 (form trang cũ — cùng người nhận email, cùng Turnstile). Nội dung email gom: doanh nghiệp, quy mô, thời gian, lưu trú, hạng mục, gói quan tâm. Mẫu chỉ hiện «thành công» giả; bản này chỉ báo thành công khi CF7 gửi được.
- Bật / tắt: ô «Bật giao diện mới cho khách» (tab ①). **Đang TẮT** — khách vẫn thấy trang cũ; xem thử: `?giao_dien=moi` (noindex). `?giao_dien=cu` xem trang cũ.

## Kiểm (khách, không cache)
- PASS: `?giao_dien=moi` hiện đủ 7 khối, H1 đúng, 6 gói, lọc «MICE & VIP 5★» còn 2 gói, «Xem lịch trình mẫu» mở hộp 4 ngày (gói 4N3Đ), «Chọn gói này» điền sẵn 4N3Đ + 4★, hộp Zalo mở, không ảnh lỗi; máy tính + điện thoại 375px.
- PASS: trang thường (chưa bật) vẫn là trang cũ, index + canonical như cũ.
- NOT TESTED: gửi form thật (sẽ gửi email về hộp thư bán hàng) — chờ chị cho phép hoặc chị tự gửi thử 1 lần. Turnstile báo lỗi 600010 trong trình duyệt nhúng của em (cả trang cũ) — cần thử trên Chrome thường.

## Cần chị quyết
- Ô «Ước tính ngân sách tham khảo» (mẫu ghi 3.450.000đ – 4.200.000đ / khách, tính bằng số tự đặt): **chưa có nguồn giá → đang ẩn**. Muốn hiện: nhập bảng ước tính ở tab ⑦ (dòng «gốc | từ | đến» + các mục cộng thêm).
- Lịch trình mẫu gói 2 có «vui chơi tại công viên nước Aquatopia» (từ 01/01/2027 không còn trong vé cáp treo) và «cáp treo 3 dây vượt biển dài nhất thế giới» — điều hành rà lại trước khi bật.
- Bật cho khách khi chị duyệt xong (bật ô ở tab ①, rồi xoá cache WP Rocket trang này).

## 26/12/2026 (lần 2) · Chị Hân: «check lại mẫu, bổ sung cho giống mẫu»
So máy từng chữ trên trang (cỡ, đậm, phông, màu, nền, rộng/cao) giữa mẫu và trang mới, khung 1366px. Trước sửa: 22 chữ thiếu + ~70 chỗ lệch; sau sửa: **0 chỗ lệch kiểu**; còn thiếu duy nhất ô «Ước tính ngân sách» (đang ẩn vì chưa có nguồn giá).
- Phông Be Vietnam Pro chưa tải (chữ rộng hơn mẫu ~7%) → tải như mẫu.
- Mẫu có script «bộ màu 11/12/2026» tô lại sau khi tải: H1/H2 xanh ngọc #31827b, chữ giá #e05a44, chữ cam → vàng #fcd34d (nhãn, «Tư vấn gói») → viết thành CSS cố định trong trang tour đoàn.
- Mẫu ẩn nút lọc gói (#tour-filters) → ẩn theo.
- «Vì sao chọn»: ô 1 nhãn cam, ô 3–4 màu xanh đậm như mẫu (ô «Màu» thêm lựa chọn tealDark).
- **Lỗi thật đã sửa:** đoạn mô tả trong 4 trụ cột / Vì sao chọn / Checklist hiện trống — mã ô con «mo_ta» trùng mã ô mô tả của khối (field_rtdoan_tc_mo_ta…). Đổi mã ô con sang «__», nạp lại nội dung mẫu (ghi đè; nút nạp có thêm ô «Ghi đè»).
- Biểu tượng 🏆 tách riêng, khoảng trắng nút Zalo như mẫu.
- Lần đưa lên đầu bị WPCode tắt snippet vì lỗi cú pháp (chú thích cắt mất nửa dòng) — đã sửa, bật lại; khách không bị ảnh hưởng (trang mới đang tắt).

## 26/12/2026 (lần 3) · Ô «Ước tính ngân sách»: ẩn, nhập trong quản trị
Chị Hân: «ẩn trước, nào có giá điền sau, làm trong quản trị để nhập được như trang vé / tour trong ngày».
- Bỏ ô gõ dạng «mục | từ | đến». Tab ⑦ có khung nhập riêng: công tắc «Hiện ô Ước tính ngân sách cho khách» (đang TẮT) → bật mới hiện các ô: giá gốc / khách (từ – đến, đ) + bảng «Cộng thêm theo lựa chọn của khách ở form» (chọn mục từ danh sách: Thời gian 3 · Lưu trú 3 · Hạng mục 6 — tự lấy theo phần form; số âm = trừ).
- Trang: ô ước tính chỉ hiện khi công tắc bật **và** có giá gốc. Hiện tại: ẩn (đã kiểm khách xem `?giao_dien=moi`).

## 26/12/2026 (lần 4) · ĐÃ BẬT CHO KHÁCH
- Chị Hân: «tour đoàn xong rồi để đó» + «đẩy lên web luôn» → bật ô «Bật giao diện mới cho khách», xoá cache WP Rocket trang.
- Chữ giữ nguyên như bản 26/12 (không gỡ thêm câu theo chốt 09/12 — chị dừng việc này).
- Kiểm khách (không cache): /tour-doan-phu-quoc/ hiện giao diện mới, H1 mới (1 thẻ H1), index, canonical như cũ, title Rank Math như cũ, 6 gói, form CF7 có mặt.
- Chưa kiểm: gửi form thật.
