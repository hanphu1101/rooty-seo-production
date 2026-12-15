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

## Đã sửa trên rootytrip.vn (EN, USD) — 8 dòng còn lại của 17 việc
Đổi theo tỷ giá máy kiểm dùng (~26.000 đ/USD), khớp cột «Sửa thành» của bảng kiểm. Sửa trong ô «Loại vé» của theme, rồi Purge All LSCache.

| Sản phẩm (ID) | Trước | Sau |
|---|---|---|
| Grand World tickets (626) | Quintessence $12 / $9 / $9, giá gốc $15 | $17 / $13 / $13, giá gốc $17. Bỏ 3 combo có Quintessence và Daily Tour Het Y (9 → 5 loại vé), giống bên .com |
| VinWonders tickets (76) | $40 / $31 / $31, giá gốc $45, «Free Teddy Bear Museum ticket» | $44 / $35 / $35, giá gốc $44, «Free 100,000 VND gift voucher (until 05/02/2027)» |
| Symphony night tour (2802) | người lớn $45, giá gốc $50 | người lớn $50, giá gốc $52 · trẻ em giữ $36 |

Symphony: wiki 02.5 ra người lớn 1.310.000 đã trừ ưu đãi 1 khách (≈ $50), niêm yết 1.360.000 (≈ $52), trẻ em ≈ $36. Tour này ưu đãi khách lẻ là 50.000/vé, không có bậc theo số khách, nên sửa đơn giá là đủ cho dòng «tổng tiền». Ví dụ 10 người lớn + 2 trẻ em: web $572, bảng kiểm $576, lệch 0,3 USD/khách, dưới ngưỡng 1,5 USD.

Trang thật sau khi xoá cache đã kiểm: đầu trang «from $17», «from $44», «from $50». Các nút Choose đúng giá. Không còn gói Het Y hay combo có Quintessence ở Grand World.

Bảng kiểm Lark: 8 dòng .vn (12, 13, 14, 17, 18, 19, 20, 21) đã ghi «Đã sửa trên web». Nhật ký thay đổi Base rootytrip.vn: 3 dòng kèm Phép kiểm.

Giá gạch (chị Hân chốt 15/12/2026): lấy giá niêm yết quy ra USD theo 1$ = 26.000đ, làm tròn lên, nên cao hơn giá bán. Grand World ~~$18~~ from $17 (450.000 / 26.000 = 17,3). VinWonders ~~$45~~ from $44 (1.150.000 / 26.000 = 44,2). Symphony giữ ~~$52~~ from $50. Trang thật đã kiểm sau khi xoá cache.

## Chưa làm / cần chị xem
1. ~~8 dòng rootytrip.vn~~ — đã sửa (mục trên).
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

## Tổng tiền tour ghép theo số khách — rootytrip.vn (chị Hân giao 15/12/2026)
Trang tour .vn tự tính «Total amount» trên trình duyệt (số lượng × đơn giá) rồi gửi số này vào giỏ (ô ẩn `tongtien_addcart`). Giỏ hàng và trang thanh toán lấy đúng số đó.

Cách sửa: chèn đoạn script `vn-uu-dai-nhom.html` vào cuối nội dung sản phẩm. Không cần plugin: tài khoản quản trị có quyền chèn script, còn tuỳ chọn JS của Porto thì theme MYPAGE không in ra. Script tính theo CSBH như WPCode #87044 bên .com:
- Số vé quy đổi = người lớn + trẻ em ÷ 2.
- Từ vé thứ 5, giảm thêm 50.000đ cho mỗi vé, quy ra USD theo 1$ = 26.000đ.
- Khung đặt vé hiện thêm dòng «Group discount (from ticket 5): −$X».

Script phải viết trên 1 dòng và không có chuỗi chứa thẻ HTML. Nếu không, WordPress (wpautop) tự chèn `<p>` vào script và làm hỏng nó.

Thử máy 17 ca cho #512 và #501: 17/17 đạt, lệch lớn nhất 0,27 USD mỗi khách (ngưỡng 1,5).

**Mẫu #512 Hon Thom Cable Car Tour 1 Day — đã áp, đã kiểm trên trang thật:**
- 10 NL + 2 TE: −$13, Total $569.
- 12 NL gõ tay: −$15, Total $597 (trước là $612; bảng kiểm $594).
- Add to cart → giỏ hàng $597 → trang thanh toán Total $597.
- Không đặt đơn. Món thử đã xoá khỏi giỏ.

**#501 Speedboat Hon Thom + cable car — đã áp (chị duyệt 15/12/2026):**
- Đơn giá Join-in đổi từ $60 / $38 (giá niêm yết) về $56 / $36 (1.450.000 / 945.000đ, đã trừ ưu đãi vé 1–4).
- Giá gạch $65 → $60 (1.550.000 ÷ 26.000, làm tròn lên).
- Kết quả thử: 1 NL $56; 9 NL $494 (CSBH $492,3); 10 NL + 2 TE $619 (CSBH $616,9).
- Add to cart → trang thanh toán Total $619 (trước là $676). Tour riêng không bị ảnh hưởng.
- Món thử đã xoá khỏi giỏ.

Bảng kiểm: dòng 15 (#512) và 16 (#501) đã ghi «Đã sửa trên web». Nhật ký Base rootytrip.vn: 2 dòng.

Lưu ý: máy kiểm giá tính «tổng tiền khi mua» bằng công thức NL × giá + TE × giá. Máy không chạy script trên trang, nên có thể vẫn báo lệch. Khi đó cần báo CEO là đã xử lý.

Còn lại: #3378 tàu gỗ, chờ chị chốt dùng bậc giá khách quốc tế hay nội địa (wiki 02.3).

**#3378 Wooden boat tour — đã áp, chị Hân chốt dùng bậc khách quốc tế (wiki 02.3):**
- Bậc giá: 1–9 khách 700.000đ ($27), từ 10 khách 650.000đ ($25). Trẻ em ½ vé. Bậc tính theo tổng số khách (NL + TE).
- Cách sửa: script `vn-tau-go-bac-gia.html` trong nội dung sản phẩm. Từ 10 khách, khung đặt vé hiện dòng «Group price (10+ guests, $25/adult)».
- Thử máy 18 ca: 18/18 đạt, lệch lớn nhất 0,19 USD mỗi khách.
- Trang thật: 12 NL → $300 (trước $324). Add to cart → trang thanh toán Total $300. Món thử đã xoá khỏi giỏ.
- Bảng kiểm dòng tàu gỗ .vn đã ghi «Đã sửa trên web». Lưu ý: cột «Bảng giá wiki» trong bảng kiểm tính theo bậc nội địa ($150 / $225 / $277), nên máy sẽ còn báo lệch. Cần báo CEO là .vn dùng bậc quốc tế.

## Bài viết rootytrip.com có giá cũ Tinh Hoa Việt Nam / VinWonders — sửa 15/12/2026 (chị Hân giao)
Cách làm:
- Quét 366 bài viết rootytrip.com qua REST: VI 201, EN 121, KO 17, ZH 9, RU 18 (bản JA không có bài viết).
- Bị bắt 26 bài, trong đó 5 bài là báo nhầm: giá nhà hàng; giá vé Safari 950.000/710.000 (đúng là giá Safari); chi phí khác.
- Sửa 21 bài qua REST. Luật chỉ đổi số nằm cạnh tên vé Tinh Hoa Việt Nam hoặc VinWonders, không đụng dòng combo, Safari, Buggy, buffet.
- Chạy thử in 75 chỗ để rà trước. Ghi bài mẫu 11743, kiểm trang thật, rồi mới ghi 20 bài còn lại.
- Đã xoá cache WP Rocket. Quét lại trang thật: 21/21 bài có giá mới, không còn giá cũ cạnh tên vé.
- Bản cũ từng bài nằm ở Bài viết → Bản sửa đổi.

| ID | Tiếng | Bài | Vé |
|---|---|---|---|
| 9780 | vi | /show-dien-phu-quoc/ | Tinh Hoa |
| 57827 | vi | /ban-do-cac-khu-vinwonders-phu-quoc/ | VinWonders |
| 25952 | vi | /du-lich-kien-giang/ | VinWonders |
| 17698 | vi | /thuy-cung-vinpearl-phu-quoc/ | VinWonders |
| 15327 | vi | /khu-vui-choi-phu-quoc/ | Tinh Hoa + VinWonders |
| 14001 | vi | /chi-phi-du-lich-phu-quoc-tron-goi-het-bao-nhieu/ | VinWonders |
| 11743 | vi | /grand-world-phu-quoc-co-gi-ma-dinh-dam-nhu-vay/ | Tinh Hoa |
| 8904 | vi | /kinh-nghiem-du-lich-vinwonders-phu-quoc/ | VinWonders |
| 32647 | en | /en/kien-giang-tourism/ | VinWonders |
| 23899 | en | /en/things-to-do-in-phu-quoc/ | Tinh Hoa + VinWonders |
| 30973 | en | /en/how-many-days-should-you-stay-at-phu-quoc/ | Tinh Hoa |
| 23933 | en | /en/phu-quoc-nightlife/ | VinWonders |
| 23925 | en | /en/phu-quoc-amusement-park/ | Tinh Hoa + VinWonders |
| 32554 | en | /en/thrilling-games-at-vinwonders-phu-quoc/ | VinWonders |
| 32481 | en | /en/phu-quoc-package-tour-costs/ | VinWonders |
| 30921 | en | /en/phu-quoc-family-travel-itinerary/ | Tinh Hoa + VinWonders |
| 32385 | en | /en/grand-world-phu-quoc-water-music/ | Tinh Hoa |
| 24150 | en | /en/vinwonders-phu-quoc/ | VinWonders |
| 75714 | ko | /ko/vinwonders-phu-quoc-guide/ | VinWonders |
| 79633 | zh-hans | /zh-hans/phu-quoc-day-trip/ | VinWonders |
| 78692 | ru | /ru/phu-quoc-trip-cost/ | VinWonders |

Sửa thêm trong lúc rà:
- 14001 (VI) và 32481 (EN): câu «combo 1.350.000 (VinWonders 950.000 + Safari 650.000)» sửa thành combo 1.500.000, VinWonders 1.150.000, Safari 950.000 (theo wiki 04.2).
- 75714 (KO): số quy đổi ₩ của vé VinWonders đổi theo giá mới.
- 15327 (VI): bảng Grand World bỏ «Combo Tinh hoa Việt Nam & Bảo Tàng Gấu» và «Phú Quốc Hết Ý». «Phú Quốc Trọn Vị» 300.000 → 350.000 (wiki 04.2).

Còn sót (chưa sửa, cần chị xem):
- ~~Combo 2 ngày VinWonders & Safari giá cũ~~: đã sửa ngày 15/12/2026 (chị Hân duyệt). 3 bài 8904, 23933, 24150 đổi 1.450.000 / 1.050.000 / 1.225.000 thành 1.700.000 / 1.300.000 / 1.300.000. Bài 23899 không có dòng này. Bài KO 75714 đã đúng từ trước. Trang thật đã kiểm.
- Nhật ký thay đổi (Base rootytrip.com): 21 dòng kèm Phép kiểm.
