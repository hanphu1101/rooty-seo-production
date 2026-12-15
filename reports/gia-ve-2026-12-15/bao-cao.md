# Sửa giá vé Grand World · Tinh Hoa Việt Nam · VinWonders — 15/12/2026

Nguồn việc: tin nhắc 16:24 ngày 14/12/2026 (bảng kiểm «KIỂM GIÁ WEBSITE» tab ⚠️ SAI LỆCH). Giá theo chị Hân chốt ngày 15/12/2026, khớp wiki 04.2 (bảng cập nhật 13/12/2026):

| Vé | Người lớn | Trẻ em 1m–1m4 · cao tuổi > 60 | Khuyến mãi |
|---|---|---|---|
| VinWonders Phú Quốc (áp dụng ngay) | 1.150.000 | 900.000 | voucher 100.000 đổi quà đến 05/02/2027 · **không còn** tặng vé Bảo Tàng Gấu |
| Show Tinh Hoa Việt Nam (từ 12/12/2026) | 450.000 | 340.000 | voucher ẩm thực 50.000 |

Chị Hân cũng chốt bỏ: Combo Tinh Hoa + Bảo Tàng Gấu, Combo Venice + Tinh Hoa, Combo Venice + Tinh Hoa + Bảo Tàng Gấu, Daily Tour Grand World Hết Ý, các combo kèm set menu 500K. Các vé và combo khác giữ nguyên.

## Đã sửa trên rootytrip.com

| Sản phẩm (ID VI) | Bản | Đã sửa |
|---|---|---|
| Vé Grand World (58845) | VI, EN, KO, ZH, RU, JA | Bảng giá trong bài: Tinh Hoa 450.000/340.000/340.000. Bỏ 3 combo có Tinh Hoa và Daily Tour Hết Ý (khỏi bảng và khỏi gói đặt vé: 9 → 5 gói ở 5 bản dịch). Câu trả lời nhanh, hỏi đáp (giao diện vé mới) sửa theo. VI ghi thêm voucher ẩm thực 50.000. |
| Vé Tinh Hoa Việt Nam (2487) | VI, EN, KO | Giá gói đặt vé 300.000/230.000 → 450.000/340.000 (chỗ này làm khách trả thiếu). Bảng EN/KO trong bài 450.000/340.000, «2024» → «từ 12/12/2026». |
| Vé VinWonders (1524) | VI, EN, KO, ZH, RU, JA | Bảng giá trong bài 1.050.000/800.000 (bảng cũ VI, KO: 950.000/710.000) → 1.150.000/900.000. Khuyến mãi vé lẻ → voucher 100.000 đổi quà. Bỏ 2 combo set menu 500K. Bảng báo đổi giá EN/KO/ZH/RU: giá mới 1,150,000 + voucher. Mô tả Rank Math KO. Chữ giao diện vé mới (thẻ, điểm nổi bật, trả lời nhanh, gói, hỏi đáp). |

Giá gói đặt vé Grand World và VinWonders đã đúng trước khi sửa (450.000/340.000, 1.150.000/900.000).

Cách sửa:
- Bản VI vé Grand World: sửa trong trang sửa sản phẩm.
- Các bản dịch: snippet WPCode tạm #87945. WPML làm mất khung ACF ở bản dịch nên phải dùng snippet. Nguồn của snippet: `wpcode-sua-gia-ve-tam.php`.
- Snippet chạy theo thứ tự: chạy thử (in trước/sau) → ghi → tắt snippet.
- Bản cũ từng ô lưu ở meta `_rooty_g15_cu_<ô>` và `_rooty_g15_cu_goi`, để trả lại khi cần.
- Đã xoá cache WP Rocket mọi ngôn ngữ.

## Kiểm trang thật (15/12/2026, sau khi xoá cache)
- 15/15 URL: giá gói đặt vé đúng. Tinh Hoa: `data-price="450000" data-price-child="340000"`. VinWonders: 1150000/900000.
- Không còn dòng combo có Tinh Hoa / Hết Ý ở Grand World, không còn «500K» ở VinWonders.
- Không còn «tặng vé Bảo Tàng Gấu» ở vé VinWonders lẻ.
- Còn thấy 950.000 / 1.050.000 ở 2 chỗ, cả hai đúng:
  - Cột «giá hiện tại» (giá cũ) trong bảng báo đổi giá.
  - Giá trẻ em của combo VinWonders + Buggy. Wiki ghi 1.050.000.
- Bảng kiểm Lark: 9 dòng rootytrip.com (5, 6, 7, 9, 10, 35, 36, 37, 38) đã ghi «Đã sửa trên web». Máy kiểm lại lần sau mới chuyển «Đã sửa – máy kiểm lại khớp».
- Nhật ký thay đổi (app SEO): 3 dòng kèm Phép kiểm.

## Chưa làm / cần chị xem
1. **8 dòng rootytrip.vn (EN, USD)** trong 17 việc chưa sửa: Grand World Quintessence, VinWonders, Symphony.
2. **Tổng tiền tour ghép theo số khách** chưa làm. Chị đã ghi «để sau» ở bảng kiểm.
3. Các combo vẫn ghi «tặng vé Bảo Tàng Gấu»:
   - VinWonders + Buffet 350K
   - Combo VinWonders + Safari 2 ngày
   - Combo 2 ngày + Set Menu 250K
   - ALL IN ONE

   Combo 2 ngày khớp wiki. Combo Buffet 350K có vé VinWonders bên trong, chị xem có cần bỏ quà không.
4. Bản VI VinWonders còn một **bảng giá cũ trong mục hỏi đáp** («Combo VinWonders + Tinh Hoa Việt Nam 1.160.000», «Combo VinWonders + Safari 1.450.000», các combo set menu 250–750). Giá ở đó đã cũ, chưa sửa vì chị dặn giữ combo. Nên bỏ hẳn bảng này.
5. Tiêu đề SEO bản VI Tinh Hoa Việt Nam ghi «Chỉ Từ 430K», không khớp giá nào. Giá thấp nhất là 340K (trẻ em), người lớn 450K.
6. Các câu tiếng Hàn, Trung, Nga, Nhật về voucher do AI dịch, cần người thạo tiếng xem lại.
