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
