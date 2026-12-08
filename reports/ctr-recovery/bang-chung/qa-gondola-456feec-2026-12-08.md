# QA độc lập commit 456feec — giờ thuyền gondola trên trang vé Grand World (08/12/2026)

Giờ chuẩn (chị Hân xác nhận 08/12/2026): **09:00–12:30 và 14:00–22:00**, khung mở rộng 16/08–30/12/2026. Sau 30/12/2026 chưa có giờ xác nhận → không tự cập nhật (task theo dõi hạn 28/12/2026 trong bảng «Sửa lỗi từng trang»).

## 1. Trang thật (đọc HTML có tham số chống cache, 08/12/2026 ~16:00)

| Trang | Product | Lần kiểm 1 | Sau khi sửa | Câu đang hiện ở mục thuyền |
|---|---|---|---|---|
| VI `/san-pham/ve-grand-world-phu-quoc/` | 58845 | Đạt | Đạt | Kênh đào Venice & dịch vụ thuyền Gondola: 09:00 – 12:30 và 14:00 – 22:00 |
| EN `/en/product/grand-world-phu-quoc-tickets/` | 58846 | **KHÔNG ĐẠT** — còn «07:30 AM – 10:30 AM and 03:30 PM – 06:30 PM» | Đạt | Operating hours: 09:00 AM – 12:30 PM and 02:00 PM – 10:00 PM |
| RU `/ru/product/grand-world-phu-quoc-tickets/` | 66516 | Đạt | Đạt | Время работы: 09:00–12:30 и 14:00–22:00 |
| KO `/ko/product/grand-world-phu-quoc-tickets/` | 58847 | Đạt | Đạt | 운영 시간: 09:00 – 12:30 및 14:00 – 22:00 |
| ZH `/zh-hans/product/grand-world-phu-quoc-tickets/` | 66498 | Đạt | Đạt | 营运时间：09:00 – 12:30 与 14:00 – 22:00 |
| JA `/ja/product/grand-world-phu-quoc-ticket/` | 82071 | **KHÔNG ĐẠT** — còn «07:30～10:30 / 15:30～18:30» | Đạt | ゴンドラボート： 09:00～12:30 / 14:00～22:00 |
| Vé thuyền Venice VI `/san-pham/ve-thuyen-tren-song-venice-phu-quoc/` | 2478 | Đạt (không bị ảnh hưởng) | Đạt | Sáng 09:00 – 12:30 · Chiều 14:00 – 22:00 (16:30 – 19:30 đẹp nhất) |

**Nguyên nhân EN/JA không đạt:** giao diện EN/JA vẫn đọc trường ACF cũ `list_desc_single_product_1_normal_list_desc_single_product` (meta 809558, 953281); commit 456feec chỉ sửa các trường `rt_vtq_*` (đã đúng trong CSDL nhưng chưa hiển thị). Đã sửa đúng một chuỗi giờ trong trường cũ, độ dài trường không đổi khác, xoá cache WP Rocket «All languages».

**Đúng ngữ cảnh:** giờ mới chỉ xuất hiện ở mục «Venice/Gondola». Các mốc 15:30, 17:30, 18:30–18:45 còn trên trang là **lịch biểu diễn** (Street Music 15:30–19:15, Circus 17:30–17:40, chụp ảnh nhân vật 18:30–18:45) — không phải giờ thuyền, giữ nguyên. Giờ khu Grand World 06:00–23:59, Bảo tàng Gấu 08:00–22:00 không đổi. Mốc «10:30 PM» ở JA là hộp tour Symphony, không liên quan.

Chi tiết từng đoạn quét: `qa-gondola-456feec-live-2026-12-08.json`.

## 2. Nguồn local và WPCode #87837

- `reports/ve-tham-quan-local/wp/` (ve_khac, ve_en2, ve_ko, ve_ru, ve_zh, ve_ja, noi-dung-nap.json, wpcode-ve-tham-quan-nap.php): **0** chuỗi giờ cũ; giờ mới 5 chỗ/ngôn ngữ (JA dùng dấu 〜), 25 chỗ trong JSON nạp và snippet.
- WPCode #87837 trên web: 0 giờ cũ, 25 giờ mới; SHA-256 (bỏ `<?php`, LF) `8d0d13162563d23e…` **trùng** file local.

## 3. Phép kiểm (Nhật ký thay đổi, nút «Thanh tra»)

- Mới ghi 2 dòng: EN 58846 (4/4 đạt), JA 82071 (3/3 đạt).
- Chạy lại dòng cũ: VI/RU/KO/ZH Grand World 4/4 mỗi trang; vé thuyền Venice VI 4/4; Gondola EN 3/3 — tất cả đạt.
