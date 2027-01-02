# Trả lời: kiểm cách tính tiền khi đặt tour kiểu cũ + xoá 3 đơn thử — 02/01/2027

Chào anh,

Em gửi kết quả 2 việc anh nhờ (chị Hân chuyển). Việc 1 em chỉ đọc code (theme monatheme qua Theme File Editor, các snippet WPCode trong repo), **không sửa gì trên web, không gửi đơn giả**.

## Việc 1 — Máy chủ có tự tính lại tiền không?

**Trả lời ngắn: CÓ tính lại đơn giá, nhưng KHÔNG kiểm số khách.** Nên vẫn có lỗ để hạ tiền đơn.

### Cái đã đúng

- Khi bấm «Thanh toán ngay», trình duyệt gọi ajax `created_order_fake` (`monatheme/controllers/product.class.php`). Hàm này **không đọc** `priceAdult`, `priceChild`, `total` trình duyệt gửi. Nó tìm gói trong ô theme `type_product_<loại>` theo tên gói (`typeCombo`), rồi tính
  `tổng = qtyAdult × giá NL của gói + qtyChild × giá TE + phụ thu của gói` — giá lấy trong CMS. (FACT — đọc code)
- Form CF7 #66867 với `your-price-people`, `your-total`… **chỉ dùng để gửi email**. Không có hook máy chủ nào dùng các trường này để ghi tiền vào đơn: quét 120 file theme, `your-total` / `your-price` chỉ có trong `js/front.js` và `js/modules/default.js`. Các hook `wpcf7_*` của theme (`extensions/hooks.php`) không sửa tiền đơn. (FACT — đọc code)
- Trường `surcharge` trình duyệt gửi chỉ dùng để ghi chú trong đơn. Phụ thu tính vào tiền lấy từ ô `price_surcharge` trong CMS. (FACT)
- Trang thanh toán OnePay (order-pay) lấy tổng tiền đã lưu trong đơn, không lấy số trình duyệt gửi.

→ Sửa đơn giá hay tổng tiền trên trình duyệt thì **không** làm giảm tiền đơn.

### Lỗ hổng: số khách không được kiểm (FAIL)

- `qtyAdult`, `qtyChild` lấy nguyên chữ từ `formData`: không ép số nguyên, không chặn số âm, không chặn số lẻ, không có giới hạn trên. (FACT — đọc code: dòng nhân tiền không ép kiểu, không có điều kiện `qty > 0` / `>= 0`.)
- Chốt chặn «không tạo đơn 0đ» trong snippet #87722 (`rooty_vtq_chan_0d`) ép `(int)` trước khi kiểm tổng > 0, nhưng theme vẫn nhân bằng số gốc. Nên chốt này chặn được `qtyAdult=0.5`, nhưng **không chặn** các kiểu sau (tính theo code, CHƯA thử bằng đơn):
  - Tàu gỗ Nam đảo, gói Tour ghép (700.000đ NL; giá TE lấy theo gói): `qtyAdult=4, qtyChild=-3` → đơn «4 người lớn, −3 trẻ em», tiền = 4 × 700.000 − 3 × giá TE.
  - Tour 4 đảo + cáp treo (30393) theo giá cũ 1.450.000 / 945.000: `qtyAdult=1, qtyChild=-0.9` → chốt chặn thấy 1.450.000đ nên cho qua; theme tính 1.450.000 − 0,9 × 945.000 = **599.500đ**.
- Người làm được việc này phải cố ý sửa request (dùng công cụ lập trình của trình duyệt), khách bình thường không gặp. Nhưng đơn trả tiền xong được theme **tự chuyển «Hoàn thành»** (`auto_complete_paid_orders`). Vì vậy nếu CSKH không đọc số khách trong đơn thì dễ bị lọt.
- Trạng thái: **NEED VERIFICATION** — muốn chắc 100% phải gửi một đơn giả rồi xoá. Em chưa làm vì chưa được chị Hân đồng ý.

### Trang / loại sản phẩm nào bị

| Loại | Đường tạo đơn | Bị không |
|---|---|---|
| Vé tham quan giao diện mới (sản phẩm có «Gói vé», #87722) | `rooty_vtq_tao_don_ajax` tự tạo đơn: giá theo ngày từ CMS, số khách ép số nguyên 0–12, bắt buộc ≥ 1 người lớn | **Không** (PASS — đọc code) |
| Tour trong ngày giao diện cũ (vd Tàu gỗ Nam đảo 79728, tour 3 đảo 514, 4 đảo 30393, cáp treo Hòn Thơm 31814…) | theme `created_order_fake` | **Có** |
| Tour trong ngày giao diện mới (#88097), **gói tour ghép** | vẫn là theme tạo đơn. Đoạn máy chủ chạy sau (shutdown) chỉ thêm các dòng phụ thu / giảm trừ tính lại từ cookie `rtt_chon` (số khách đã ép số nguyên), **không sửa tiền gói ghép**. Cờ `dc` trong `rooty_tnd_tinh` không bao giờ bật | **Có** — giá gốc tour ghép không được tính lại |
| Tour trong ngày giao diện mới, **gói tour riêng** | tiền gói được tính lại đúng (`rooty_tnd_tinh`, số khách ép số nguyên) — nhưng **chỉ khi có cookie `rtt_chon`**. Xoá cookie thì đoạn sửa tiền dừng sớm, đơn giữ số theme tính (vẫn nhân với số khách gốc) | **Có thể** (NEED VERIFICATION) |
| Tour trọn gói, combo, vé kiểu cũ (sản phẩm chưa có «Gói vé») | theme `created_order_fake` | **Có** |
| Tất cả bản dịch (EN/RU/ZH/KO/JA) của các loại trên | cùng đường | giống bản tiếng Việt |
| Đường giỏ hàng của theme (`m_add_cart_item`, `custom_checkout_create_order_line_item`) | JS của theme không gọi, nhưng ajax vẫn mở cho khách chưa đăng nhập | NOT TESTED — cần đọc kỹ thêm |

Ghi chú thêm:

- Ưu đãi nhóm (#87044): tính theo `(float)` số khách. Số khách âm / lẻ làm tiền giảm lệch theo. Không tạo lỗ mới.
- Bổ sung giá G4/G2 2027: đã ép `(int)`. Nếu tiền đơn không khớp thì chỉ ghi «kiểm tay», không cộng / trừ bừa.
- Email CF7 gửi cho CSKH in `your-total` do trình duyệt gửi, nên có thể khác tiền thật của đơn. **Luôn đối chiếu theo tiền trong đơn WooCommerce.**

### Cách sửa đề xuất (NEED APPROVAL)

1. **Chốt số khách ở máy chủ cho mọi đơn `created_order_fake`** (ưu tiên 1): thêm một bước chạy trước theme (hook `wp_ajax_(nopriv_)created_order_fake`, ưu tiên 0, đặt trong #87722 hoặc một snippet nhỏ riêng). Bước này:
   - từ chối nếu `qtyAdult` / `qtyChild` không phải số nguyên;
   - từ chối nếu `qtyAdult < 1` hoặc `qtyChild < 0`;
   - từ chối nếu vượt giới hạn (vd > 50 khách — cần chị chốt con số);
   - ghi đè `formData` bằng số đã làm sạch trước khi theme đọc.

   Chặn được lỗ cho mọi loại sản phẩm cùng lúc. Không đổi giá, không đổi giao diện.
2. **Đối chiếu sau khi tạo đơn** (chốt thứ hai): ở shutdown, tính lại «số khách × giá gói (theo ngày) − ưu đãi nhóm + phụ thu» bằng hàm máy chủ. Lệch quá 1.000đ thì chuyển đơn sang «Tạm giữ» và ghi chú cho CSKH, không để khách thanh toán.
3. Tour trong ngày giao diện mới: đoạn shutdown cũng sửa tiền **gói ghép** theo `rooty_tnd_tinh`, và vẫn chạy khi thiếu cookie (dùng lựa chọn mặc định, ghi chú cho CSKH) thay vì dừng sớm.
4. (Tuỳ chọn) Tắt hẳn các ajax giỏ hàng không dùng của theme, sau khi đọc kỹ xác nhận không trang nào gọi.

### Thời gian

- Mục 1: khoảng **2–3 giờ**, gồm viết code, lưu snippet, thử 4–6 đơn giả (số âm, số lẻ, số hợp lệ, bản dịch) rồi xoá.
- Mục 2 + 3: thêm khoảng **0,5–1 ngày** (cần thử với giá theo ngày, ưu đãi nhóm, tour riêng, giá 2027).
- Mục 4: khoảng 1 giờ.

Cần chị Hân duyệt trước khi làm, và đồng ý cho tạo đơn thử (xoá ngay sau khi thử).

## Việc 2 — 3 đơn thử Tàu gỗ Nam đảo

Kết quả: **không phải xoá gì thêm.** Cả 3 đơn đã nằm trong Thùng rác từ trước (chuyển lúc **15:00 ngày 22/12/2026**, giờ VN). Em chỉ đọc, không đổi gì.

| Đơn | Tạo lúc (22/12/2026) | Sản phẩm / gói | Khách | Ngày đi | Tiền tour | Tổng kèm 3% OnePay | Thanh toán | Trạng thái |
|---|---|---|---|---|---|---|---|---|
| 88132 | 13:19 | Tàu gỗ Nam đảo (79728, VI) · Tour ghép | 4 NL | 23/12/2026 | 2.800.000đ | 2.884.000đ | chưa (không có ngày trả, không mã giao dịch) | đã trong Thùng rác — khớp đủ |
| 88133 | 13:21 | như trên | 6 NL | 23/12/2026 | 4.200.000đ | 4.326.000đ | chưa | đã trong Thùng rác — khớp đủ |
| 88134 | 13:22 | như trên | 12 NL | 23/12/2026 | 8.400.000đ | 8.652.000đ | chưa | đã trong Thùng rác — khớp đủ |

Đơn khác em để ý (không đụng):

- **88131** (13:17, ngay trước 88132): Tàu gỗ Nam đảo VI, Tour ghép, 4 NL, 23/12/2026, 2.800.000đ, chưa chọn cổng thanh toán, chưa trả. Đơn này **cũng đã trong Thùng rác** cùng lúc 15:00 ngày 22/12.
- **Đơn cáp treo Hòn Thơm bản tiếng Nga 12 khách 15.840.000đ**: **không tìm thấy** trong các đơn ngày 22/12/2026 (cả đơn đang có lẫn Thùng rác). Số 88135, 88136 không phải đơn hàng (loại bài viết khác). Nếu đơn đó có thật thì có thể đã bị xoá hẳn, hoặc tạo ở ngày / giờ khác — anh cho em số đơn nếu có.
- Các đơn khác cùng ngày (88125–88130, 88137–88139): khác sản phẩm hoặc khác giờ so với mô tả đơn thử. Em không xét, không đụng.

Em gửi anh,
Rooty Trip Marketing

---

## Đã sửa mục 1 (chị Hân duyệt 02/01/2027) — WPCode #89605

- Snippet mới, riêng: «Rooty · Chốt số khách khi tạo đơn (created_order_fake)», PHP, chạy mọi nơi, **đang bật**. Nguồn: `reports/chot-so-khach/wpcode-chot-so-khach.php`.
- Chạy trước mọi bước tạo đơn (ưu tiên 0). Điều kiện: người lớn phải là số nguyên 1–50, trẻ em 0–50 (bỏ trống / không gửi = giữ như cũ). Sai → báo «Số khách không hợp lệ…» và không tạo đơn. Vượt 50 → «Đoàn đông vui lòng gọi hotline…».
- Không đổi giá, không đổi giao diện. Gỡ: tắt snippet #89605.

| Kiểm thử (Tàu gỗ Nam đảo 79728, Tour ghép, ngày đi 10/01/2027, gửi kèm giá giả 1đ) | Kết quả |
|---|---|
| 4 NL, −3 TE | Từ chối, không tạo đơn · PASS |
| 1 NL, −0,9 TE | Từ chối · PASS |
| 0,5 NL | Từ chối · PASS |
| 0 NL, 2 TE | Từ chối · PASS |
| 60 NL | Báo «Đoàn đông…», không tạo đơn · PASS |
| 4 NL, 0 TE (hợp lệ) | Tạo đơn #89606 **2.800.000đ** (4 × 700.000, bỏ qua giá giả) · PASS |
| Snippet vẫn bật sau khi lưu và sau khi thử; trang tour 79728, 514, 558, trang chủ 200, không lỗi | PASS |
| Đơn thử #89606, #89607 | Đã vào Thùng rác |
| Khách chưa đăng nhập (`wp_ajax_nopriv_…`) | Cùng hàm, cùng ưu tiên · NOT TESTED riêng (em thử bằng tài khoản quản trị) |
| Bấm «Thanh toán ngay» thật trên trang (giao diện cũ / mới, bản dịch) | NOT TESTED — bước chặn chỉ đọc số khách, không phụ thuộc trang hay ngôn ngữ |

Phát hiện thêm (lỗi có sẵn của theme, chưa sửa): gửi **trẻ em để trống** (`qtyChild=`) thì theme lỗi 500 giữa chừng và để lại một đơn dở. Đơn thử #89607 700.000đ, không có gói / ngày / số khách, đã vào Thùng rác. Trang thật gửi số 0 nên khách thường không gặp. Nếu muốn chặn luôn thì đổi bước chặn thành «trẻ em bỏ trống → từ chối», nhưng cần kiểm trước xem có trang nào gửi ô trẻ em trống không.

Mục 2–4 chưa làm, chờ duyệt.

---

## Kiểm bổ sung chiều 02/01/2027 (chị Hân: «phần chưa kiểm em làm luôn»)

### Giá lúc tạo đơn sau khi đổi giá (đơn thử, ngày đi 10/01/2027, gửi giá giả 1đ)

| Sản phẩm / gói | Khách | Tiền đơn | Kỳ vọng | Kết quả |
|---|---|---|---|---|
| 4 đảo + cáp treo 30393 · Tour ghép | 2 NL + 1 TE | 4.095.000 (1.550.000 / 995.000) | 2 × 1.550.000 + 995.000 | PASS |
| 3 đảo 514 · Tour ghép | 2 NL | 1.600.000 | 2 × 800.000 | PASS |
| 3 đảo 514 · Tour ghép | 5 NL | 3.950.000 | 4.000.000 − ưu đãi nhóm 50.000 | PASS |
| Tàu gỗ 79728 · Tour ghép | 2 NL | 1.400.000 | 2 × 700.000 | PASS |
| Du thuyền 64244 · «Tour hoàng hôn» | 1 NL | 2.400.000 | giá gói hoàng hôn (giá đầu trang 2.300.000 là gói bình minh) | PASS |
| Vé Symphony 64149 · Combo 2 Show | 1 NL | 1.500.000 | giá 2027 | PASS |
| Vé cáp treo 558 · Cáp treo 2 chiều + Buffet trưa | 1 NL | 1.170.000 | giá 2027 | PASS |
| Vé cáp treo 558 · Buffet Mango | 1 NL + 1 TE | 720.000 | 420.000 + 300.000 | PASS |
| Số âm (−1 TE) | — | không tạo đơn | chặn | PASS |

14 đơn thử (#89619–#89632) đã vào Thùng rác. Từ 13:00 không có đơn khách thật nào được tạo.

### Lỗi ô trẻ em trống — thử sửa, đã HOÀN LẠI (FAIL, chưa sửa)

- Theme lấy số trẻ em từ `$(".m-quantity-child").val()`. Ô trống → gửi chuỗi rỗng; trang không có ô trẻ em → gửi «undefined». Theme nhân thẳng chuỗi đó với giá → lỗi 500 giữa chừng, để lại đơn dở.
- Đã thử bản 2 của #89605 (13:35): đổi chuỗi rỗng / «undefined» thành 0 và ghi lại `formData`. Kết quả: **mọi đơn tour đi đường theme ra 0đ**, kể cả đơn không cần ghi lại (Tàu gỗ 2 NL + 0 TE). Vé (đường #87722) vẫn đúng.
- Tắt #89605 → Tàu gỗ 1.400.000 đúng. Đưa về bản 1 (code như bản sáng, 1995 ký tự), bật lại → 1.400.000 đúng, số âm vẫn bị chặn. **Đang chạy bản 1** (13:40).
- Chưa rõ vì sao bản 2 làm tiền về 0 (code đã lưu khớp file, nhánh ghi lại không chạy với «0»). Cần tìm trên máy thử trước khi sửa lại. Trong lúc bản 2 bật (~13:35–13:39) chỉ có đơn thử của em, không có đơn khách.
- Khách đặt bình thường không gặp lỗi ô trẻ em trống (trang gửi số 0). Giữ nguyên, chờ làm cùng mục 2–4.

### Blog bản tiếng Anh

- `/en/coral-snorkeling-locations-in-phu-quoc/`, `/en/phu-quoc-daily-tours-review/`: không có câu Aquatopia → không cần sửa. PASS.
