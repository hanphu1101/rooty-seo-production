# Combo chi tiết: ô nhập cho chữ mục 3, 4 — 02/01/2027 (chị Hân: «Thêm ô nhập»)

Trước đây các chữ này viết cứng trong code WPCode #89503, không sửa được trong trang quản trị.

## Nhập ở đâu

Trang quản trị → **Trang (Pages) → «Khám Phá Combo Du Lịch Phú Quốc…» (page 293, /combo-du-lich-phu-quoc/)** → khung **«Rooty · Nội dung trang Combo (giao diện mới)»** → tab **«Chi tiết combo · chữ mục 3, 4»**:

| Ô | Chữ mặc định (ô trống) |
|---|---|
| Mục 3 (Phân bổ khách sạn) · dòng hướng dẫn | Chọn nhanh mẫu phân bổ (VD: 1 Bắc + 1 Nam, 2 Bắc + 2 Nam, 3 đêm Nam...) hoặc chọn riêng khách sạn cho từng đêm: |
| Mục 3 · nhãn góc phải | trang tự đếm «Nam Đảo (n KS) · Bắc Đảo (n KS)» |
| Mục 4 (Vé máy bay / tàu / phà) · dòng hướng dẫn | Chọn trực tiếp chuyến bay (SGN/HAN), tàu cao tốc Rạch Giá hoặc phà Thạnh Thới Hà Tiên ⇄ Phú Quốc: |
| Mục 4 · nhãn góc phải | Vé máy bay & tàu/phà · Rooty báo giá |

- Áp cho trang chi tiết mọi combo giao diện mới, bản tiếng Việt.
- Tiêu đề mục 3 «… (36 KS)» vẫn tự đếm theo danh sách khách sạn.

## Code

- `cb.php`:
  - thêm tab + 4 ô vào nhóm `group_rtcbds`;
  - hàm `rooty_cb_chu()` (chỉ ô có nhập, chỉ tiếng Việt);
  - in `window.RT_CB_CHU`.
- `build.py`: JS `rtCbMo()` thay chữ mục 3, 4 nếu ô có nhập.
- `wpcode-combo.php`: sửa thẳng đúng 4 chỗ, không dựng lại. Dựng lại bằng `build.py` sẽ mất chỉnh sửa tốc độ 31/12 (ảnh thẻ `loading="lazy"`), vì chỉnh sửa đó chỉ nằm trong file kết quả, chưa có trong `build.py`.
- Trên web #89503: chèn đúng 4 chỗ (dài thêm 2.600 ký tự, bằng phần thêm trong repo).
  - Code trên web vốn dài hơn file repo 167 ký tự (có sửa trên web chưa đưa về repo) → không dán đè cả khối.
  - Lưu xong snippet vẫn bật.

## Kiểm

| Kiểm | Kết quả |
|---|---|
| Trang sửa page 293: tab mới + 4 ô hiện đúng | PASS |
| Điền tạm ô «Mục 4 · nhãn góc phải» (đúng chữ đang chạy) → lưu → `/combo-du-lich-phu-quoc/`, `/3n2d/`, combo Wyndham Garden in `RT_CB_CHU` có giá trị | PASS |
| Giả lập trên trình duyệt (không lưu web) 4 ô có chữ → mục 3, 4 đổi đúng cả 4 chỗ | PASS |
| Xoá ô thử → trang về `RT_CB_CHU = {}`, chữ mặc định, không lỗi JS / PHP | PASS |
| Bản dịch combo | NOT TESTED (hàm chỉ trả chữ ở bản tiếng Việt) |

---

## Lịch trình combo (mục 5) — chị Hân: «combo có lịch trình mà sao không thấy» (02/01/2027)

**Nguyên nhân (FACT):**
- Khung «Rooty · Chi tiết combo (giao diện mới)», nơi có ô «Lịch trình (mục 5)», và khung «Rooty · Combo» bị **tắt trong Tùy chọn hiển thị (Screen Options)** của tài khoản ở trang sửa sản phẩm. Em đã tick lại cả hai.
- Combo Wyndham Garden 3N2Đ (70594) có ô lịch trình mới **trống**: bản mẫu lúc dựng giao diện mới cũng không có lịch trình cho combo này → trang hiện «Rooty Trip gửi lịch trình chi tiết khi báo giá».
- Lịch trình cũ vẫn nằm trong ô theme «Normal List Desc Single Product».

**Đã làm:**
- Combo **70594** (Wyndham Garden 3N2Đ, đang hiện giao diện mới cho khách): chép nguyên văn 3 ngày từ ô theme sang ô «Lịch trình (mục 5)».
  - Ngày 1: Đến Phú Quốc – Nghỉ dưỡng (3 ý)
  - Ngày 2: Khám phá 3 đảo thiên đường (4 ý)
  - Ngày 3: Tự do vui chơi – Kết thúc hành trình (3 ý)
  - Đã lưu, xoá cache; trang thật hiện đủ 3 ngày · PASS.

**Không chép (kèm lý do):**

| Sản phẩm | Lý do |
|---|---|
| Căn hộ Hillside 54059 · Vinpearl Resort & Spa buffet 3 bữa 62248 · Combo 3N2Đ tự túc giá tốt 34706 · PITO Hòn Thơm 4N3Đ 86436 · Khách sạn 3 sao Bãi Khem 62311 · VinHoliday Wyndham Garden 3N2Đ 62277 | Không có lịch trình theo ngày ở đâu trong sản phẩm → không tự viết |
| Trăng mật 34787 · Du lịch 2N1Đ 54121 · Du lịch tự túc 34663 | Chỉ có mô tả gói / bài viết, không có lịch trình theo ngày |
| Tour Vinpearl 3N2Đ 28769 · Tour 4N3Đ tặng vé VinWonders 30735 · Vinpearl 3N2Đ 32151 · Du lịch 3N2Đ tự túc 54202 · Tour trọn gói gia đình 3N2Đ 54234 · Combo 4N3Đ nghỉ dưỡng 71161 | Khách đang xem **giao diện cũ**, vẫn thấy lịch trình cũ. 54234 là tour trọn gói, có khung lịch trình riêng của giao diện tour trọn gói (banner báo «Tab Lịch trình trống»); 71161 chưa thuộc combo giao diện mới. Chép sang khung combo sẽ thành 2 chỗ nhập cho một trang → chờ chị quyết khi bật giao diện mới |

- Lịch trình cũ chép nguyên văn, có thể có thông tin đã cũ. Ví dụ tour trọn gói 54234 ngày 3 ghi «Aquatopia Water Park», trong khi vé Aquatopia nay khách tự túc. Cần rà khi đưa các trang này lên giao diện mới.

### Sửa chỗ cũ trong lịch trình (chị Hân: «nào cũ em sửa», 02/01/2027)

| Trang | Sửa | Lý do |
|---|---|---|
| Combo Wyndham Garden 3N2Đ (70594), ô «Lịch trình (mục 5)» | «Lặn ngắm san hô tại vùng biển đẹp nhất Nam đảo» → «Lặn ngắm san hô ở Nam đảo» | so sánh nhất chưa có nguồn |
| | «Tự do đi VinWonders / Safari / nghỉ dưỡng» → «Tự do nghỉ dưỡng hoặc đi VinWonders / Safari (vé tham quan chưa gồm trong combo)» | khớp mục «Combo đã bao gồm»: «Chưa bao gồm vé tham quan VinWonders & Safari» |
| | Giữ «bữa trưa hải sản trên đảo» | trang tour cano 3 đảo ghi bữa trưa hải sản (lẩu cá…) |
| Tour trọn gói 3N2Đ gia đình (54234), ô theme lịch trình (trang khách đang xem) | «Check-in Cầu Hôn ngắm hoàng hôn Nam đảo» → «Check-in Cầu Hôn (giờ đẹp 16:00–17:30), ngắm hoàng hôn trên bãi biển Sunset Town» | luật 28/11/2026: vé thường bị mời ra 17:30, không khuyên xem mặt trời lặn trên cầu |
| | bỏ «– công viên chủ đề hoành tráng nhất Việt Nam» (sau VinWonders Phú Quốc) | so sánh nhất chưa có nguồn |
| | «buffet rưa» → «buffet trưa» | lỗi chính tả |
| | Giữ câu Aquatopia | đã ghi «từ 01/01/2027 khách tự mua vé» |

Đã lưu, xoá cache, trang thật đúng chữ mới · PASS.

Quét toàn web câu «Cầu Hôn … ngắm hoàng hôn» ở các tour / combo khác: đã làm, xem `cau-hon-hoang-hon-2027-01-02.md`.
