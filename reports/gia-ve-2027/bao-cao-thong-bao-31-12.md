# Thông báo giá 2027 (mail 31/12/2026): kiểm và sửa rootytrip.com

Chị Hân giao ngày 31/12/2026: «kiểm tra web rootytrip.com, phần nào chưa thì sửa luôn».

Nguồn số liệu:
- Mail chị dán.
- Wiki 02.2 (G2/V2), 02.5 (GLAND5), 02.8 (G2HONTHOM), 04.7 (Nemo), đọc ngày 31/12/2026.

Cách sửa: CMS bản tiếng Việt, gồm ô «Giá theo ngày đi» (tour ghép), «Bậc giá tour riêng», «Vé đi kèm» và «Giá tour riêng theo ngày». Các bản dịch dùng giá của bản tiếng Việt.

## Đã sửa trên web (CMS tour trong ngày, đã kiểm giá trị lưu)

| Tour (ID) | Trước | Sau |
|---|---|---|
| G4 cano 3 đảo (514), ghép, ngày 01/01/2027 | Không có dòng cho ngày 01/01 → bán theo giá gói 700.000 / 350.000 | Thêm dòng 01/01: 800.000 / 400.000, không phụ thu lễ |
| V4 riêng (514) | Bậc cũ: 2 khách 3.500.000 / khách (đoàn 7.000.000) | Bậc mới theo mail: 2 khách 4.000.000 … từ 22 khách 900.000 (đoàn 2 người lớn 8.000.000) |
| G2 cano + cáp (30393), ghép, ngày 01/01/2027 | 1.450.000 / 945.000 | Thêm dòng 01/01: 1.550.000 / 995.000, không phụ thu lễ |
| V2 riêng (30393) | Bậc cũ 3.500.000; vé đi kèm 1.070.000 | Bậc mới theo wiki 02.2: 2 khách 4.000.000 … từ 24 khách 650.000. Vé cáp 1 chiều + buffet 1.090.000 / 800.000. Đoàn 2 người lớn: 10.180.000 |
| Câu Mực Đêm (62618), ghép, ngày 01/01/2027 | 430.000 / 301.000 (chưa cộng 20%) | 516.000 / 361.000 |
| Cáp treo Hòn Thơm (31814) | Dòng lễ +20% tính trên giá cũ: 1.584.000 / 1.122.000. Vé đi kèm tour riêng 1.150.000 | 1.608.000 / 1.134.000 (= 1.340.000 / 945.000 × 1,2; giá ghép đã là giá 2027). Vé đi kèm 1.170.000 / 900.000 |
| Symphony, Bãi Sao – Sunset Town (64237), ghép | 1.310.000 / 935.000; dòng lễ 1.572.000 / 1.122.000 | Từ 01/01/2027: 1.400.000 / 1.025.000 (vé Symphony 2027, wiki 02.5 tổng 1.450.000 / 1.050.000 trừ ưu đãi). Dòng lễ 1.680.000 / 1.230.000 |
| Du thuyền Nemo (64244), từ 02/01/2027 | Bình minh 1.900.000 / 1.400.000 · Hoàng hôn 2.000.000 / 1.500.000 · Thuê riêng 26.000.000 | 2.300.000 / 1.700.000 · 2.400.000 / 1.800.000 · 31.000.000 |
| Nam đảo (509), ghép | Dòng Tết, 30/04–01/05, 01–03/09 để trống giá → không cộng 20% | 1.164.000 / 582.000 (= 970.000 / 485.000 × 1,2) |
| Tour riêng: 514, 30393, 31814, 64237, 509, 31893, 79728, 85570, 12496 | Phụ thu Tết bắt đầu 06/02/2027 | Bắt đầu 05/02/2027 |

Tour Kiss of the Sea (25025): đã có người khác cập nhật trước, gồm giá ghép 1.400.000 và dòng +20% cho 01/01, Tết, 30/04, 01/09. Em lỡ thêm 3 dòng trùng rồi đã gỡ lại.

## Chưa làm, kèm lý do

1. **Khoá 05–06/02/2027 cho tour ghép:** CMS chưa có ô khoá ngày cho tour ghép, cần thêm code vào snippet #87722 / #88097.
2. **Nemo ngày 01/01/2027 «Liên hệ, không nhận đặt»:** cũng cần ô khoá ngày. Hiện ngày 01/01 vẫn tính giá 2026: 1.900.000 / 2.000.000 / 26.000.000.
3. **Khung đặt tour «Đã gồm VAT 8%» → «Đã gồm VAT»:** chữ nằm ở ô «Ghi chú VAT» của từng tour, bản dịch lấy từ bảng i18n trong snippet #88097. Cần sửa ô của 9 tour và thêm bản dịch vào snippet.
4. **Giá gạch G4 / G2 ngày 01/01:** khung giá theo ngày chỉ có giá bán, giá gạch vẫn theo ô giá gốc của gói (G4 800.000). Muốn hiện 900.000 / 450.000 thì dùng ô «Ưu đãi B2C» (giá gạch = giá bán + mức B2C). Chưa đổi.
5. **Combo CT7–CT10 «Ghép (01/10 – 31/12)» mở bán tiếp từ 01/01/2027, gỡ CT1, CT2, CT4, CT5, CT6:** chưa làm.
6. **Chữ vé cáp treo trên khoảng 30 trang tour / combo** («vé cáp treo không gồm công viên nước và công viên chủ đề», bỏ tặng đồ uống) và chữ **«VAT 10%» trên 17 trang**: chưa làm. Trang Vé cáp treo Hòn Thơm (558) đã sửa ngày 30/12/2026.
7. **Cần chị Hân trả lời:**
   - Trang «Tour 3N2Đ cho người lần đầu» bán theo CT mấy?
   - Mail ghi Tết 05/02–10/02, còn web đang cộng 20% đến 15/02: có thu hẹp lại không?
   - Gói PITO Hòn Thơm 2027: chờ khách sạn xác nhận.
