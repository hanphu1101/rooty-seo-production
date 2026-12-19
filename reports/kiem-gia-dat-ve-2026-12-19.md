# Kiểm luồng tính giá khi đặt vé / tour — 19/12/2026

Kiểm theo Rulebook mục 27 («giá cuối cùng phải được backend kiểm tra và tính lại»). Chỉ đọc mã và đơn hàng, **không sửa gì, không tạo đơn thử**.

## Luồng hiện tại

1. Trang vé (snippet #87722) tính giá trên trình duyệt (gồm giá theo lịch, % tăng/giảm, người cao tuổi) rồi đẩy vào khung ẩn của theme.
2. Theme `monatheme/js/modules/default.js` gửi `created_order_fake` với `qtyAdult, priceAdult, qtyChild, priceChild, typeCombo, dateStart, total`.
3. Máy chủ: `monatheme/controllers/product.class.php → created_order_fake()`:
   - tìm gói trong ô theme `type_product_<loại>` có tiêu đề **trùng `typeCombo`** (bỏ dấu cách, chữ thường);
   - tổng = `qtyAdult × price` + `qtyChild × price_child` + `price_surcharge` của gói đó;
   - **bỏ qua** `priceAdult`, `priceChild`, `total` trình duyệt gửi.

## Kết quả

| # | Nội dung | Trạng thái |
|---|---|---|
| 1 | Máy chủ tự tính lại giá, không tin tổng tiền trình duyệt → khách không sửa giá được | FACT (đọc mã) · PASS |
| 2 | Giá theo lịch / % tăng-giảm **không** được máy chủ áp: đơn luôn tính giá thường của gói (vd khách thấy 1.020.000 đ ngày Tết nhưng đơn ghi 850.000 đ) | FACT (đọc mã) · FAIL |
| 3 | Chọn người cao tuổi: trang ghép «· Người cao tuổi: N × …» vào `typeCombo` → tên gói không còn trùng → máy chủ tính **0 đ** (VinWonders, Vinpearl Safari, Grand World đang có giá cao tuổi) | DIAGNOSIS từ mã, chưa thấy đơn thật · NEED VERIFICATION |
| 4 | 3 đơn **0 đ** gần đây (#87981 17/12, #88026 và #88028 18/12): đều «Tour 4 đảo Phú Quốc và cáp treo Hòn Thơm 1 ngày», `m-type-combo: Group tour`, 2 khách, `m-price-people: 0` → tên gói «Group tour» không trùng gói nào của sản phẩm | FACT (xem đơn) · FAIL — ngoài trang vé, cần xem trang tour đó |

## Đã sửa (chị Hân duyệt 19/12/2026) — WPCode #87722

- Thêm `rooty_vtq_tao_don_ajax()` chạy trước `created_order_fake` của theme (ưu tiên 1), chỉ cho sản phẩm có «Gói vé» trong CMS: tính giá theo ngày từ CMS (`rooty_vtq_tinh_gia`: giá gói → Giá theo lịch → % của vé; ô trống dùng giá thường), số khách cao tuổi lấy từ tên gói (giá tính lại), kiểm ngày sớm nhất / 180 ngày / ngày bán trong tuần; tạo đơn giống theme + meta `m-qty-senior`, `m-price-senior`, `m-price-note`. Tắt nhanh: `ROOTY_VTQ_GIA_MAY_CHU = false`.
- Tách `rooty_vtq_lich_goi()` + `rooty_vtq_pt_lich()` dùng chung cho trang và máy chủ (trang hiển thị y như cũ).
- Nhãn người cao tuổi mặc định: «Người cao tuổi (từ 60 tuổi)» (VI) / «… (60+)» các tiếng khác; ô CMS đã nhập nhãn riêng vẫn ưu tiên.

| Kiểm thử | Kết quả |
|---|---|
| Lưu snippet, vẫn bật, trang vé Grand World / Hòn Thơm / VinWonders 200, không lỗi | PASS |
| Đơn thử #88085 Grand World «Gondola» 5/1/2027: 2 NL + 1 TE + 1 cao tuổi, gửi giá giả 1 đ → đơn 700.000 đ (2×200k + 150k + 150k), có dòng cao tuổi | PASS |
| Đơn thử #88086 «Tinh Hoa Việt Nam» 1 NL 6/1/2027 → 450.000 đ | PASS |
| Ngày đã qua (1/12/2026) → từ chối «Ngày sử dụng ngoài khoảng được đặt», không tạo đơn | PASS |
| Giá theo lịch trong đơn (chị cho lưu thử): vé Hòn Thơm thêm tạm 10/06/2027 NL 999.000 đ (TE để trống). Đơn #88087 ngày 10/06: 1 NL 999.000 + 1 TE 700.000 = 1.699.000 đ, có ghi chú giá. Đơn #88088 ngày 11/06: 850.000 đ (giá thường). Trang hiện `data-lich` đúng ngày thử | PASS |
| Gỡ ngày thử, lưu lại vé Hòn Thơm: trang không còn `data-lich`, giá gói giữ nguyên (850k/700k · 1,15tr/900k · 1,07tr/800k · 390k/290k) | Xong |
| % tăng/giảm của cả vé trong đơn | Dùng chung hàm `rooty_vtq_lich_goi` với giá lịch; không thử riêng (ô % cũ đã ẩn, lịch mới ghi % thành giá cụ thể) |
| Tour / combo vẫn đi đường theme | NOT TESTED bằng đơn (đọc mã: bước mới trả về ngay khi sản phẩm không có «Gói vé») |
| 4 đơn thử (#88085–#88088) đã chuyển vào Thùng rác | Xong |

## Đề xuất ban đầu (đã duyệt)

- Thêm vào snippet #87722 một bước máy chủ chạy **trước** `created_order_fake` của theme, chỉ cho sản phẩm vé đang dùng giao diện mới: tự tính giá theo ngày khách chọn từ CMS (giá gói + Giá theo lịch + % của vé + số khách cao tuổi), tạo đơn giống hệt theme (mã RTVTQ…, meta m-*), trả về link thanh toán như cũ. Sản phẩm khác vẫn đi đường theme.
- Kiểm thử: đơn thử ở trạng thái «Chờ thanh toán» rồi xoá (cần chị cho phép tạo đơn thử) — ngày thường, ngày có giá lịch, ngày đầu/cuối khoảng, có/không người cao tuổi.
- Rollback: tắt đoạn bước mới trong #87722 (một hằng bật/tắt) là về đường theme.
- Trong lúc chưa sửa: **chưa nhập giá theo lịch thật** cho vé.

## Lỗi 3 đơn tour 4 đảo 0 đ (xem 19/12/2026, chỉ đọc)

- Cả 3 đơn (#87981, #88026, #88028) là sản phẩm **30393** «Tour 4 đảo Phú Quốc và cáp treo Hòn Thơm 1 ngày» — bản **tiếng Việt** (/san-pham/tour-cano-4-dao-cap-treo-1-ngay/). FACT.
- Gói của sản phẩm trong ô theme: «Tour ghép» (1.450.000 / 945.000 đ) và «Tour VIP» (chưa có giá). Đơn gửi lên `typeCombo = "Group tour"` → không trùng gói nào → máy chủ theme tính 0 đ. FACT.
- Trang VI và trang EN (sản phẩm 56814) đều **không** có chữ «Group tour» trong HTML. Theme lấy tên gói từ chữ đang hiện trên màn hình (`$(".active .text").html()`). Khả năng cao khách nước ngoài bật **dịch trang của trình duyệt** (Chrome/Google Dịch) trên trang VI: «Tour ghép» bị dịch thành «Group tour» rồi gửi đi. HYPOTHESIS (chưa tái hiện).
- Đề xuất (NEED APPROVAL):
  1. Chặn trình duyệt dịch tên gói: gắn `translate="no"` + class `notranslate` cho ô tên gói (`.m-tour-class .text`) trên trang sản phẩm.
  2. Chốt chặn máy chủ cho mọi sản phẩm: nếu tên gói không trùng gói nào thì **không tạo đơn 0 đ** (báo lỗi để khách liên hệ) thay vì tạo đơn 0 đ.
  3. Sau khi sửa: thử bằng Chrome bật dịch tiếng Anh trên trang tour VI, đặt thử rồi xoá đơn.
- Cần chị: cho người liên hệ 3 khách (2 khách đi 20/12, 1 khách đi 10/01) vì đơn chưa có giá.

### Đã sửa (chị Hân duyệt 19/12/2026) — WPCode #87722

- `rooty_vtq_chan_0d()`: sản phẩm đi đường theme (tour, combo, vé cũ) — tính tổng y như theme; tên gói không khớp hoặc gói chưa có giá (tổng ≤ 0) → báo lỗi, **không tạo đơn 0 đ**.
- Trang sản phẩm: tên gói gắn `translate="no"` (trình duyệt không dịch), lưu tên gốc và trả lại tên gốc ngay trước khi theme đọc để tạo đơn.

| Kiểm thử (sản phẩm 30393, 2 NL, 10/01/2027) | Kết quả |
|---|---|
| Gửi «Group tour» → «Tên gói không khớp gói của sản phẩm», không tạo đơn | PASS |
| Gửi «Tour VIP» (chưa có giá) → «Gói chưa có giá, cần liên hệ», không tạo đơn | PASS |
| Gửi «Tour ghép» → đơn #88089 2.900.000 đ (2 × 1.450.000) do theme tạo | PASS |
| Giả lập trình duyệt đã dịch tên gói thành «Group tour» rồi bấm đặt → tên trả về «Tour ghép» | PASS |
| Trang tour VI / EN, trang vé, trang chủ: 200, không lỗi; nhãn gói có `translate="no"` | PASS |
| Thử bằng Chrome bật dịch thật | NOT TESTED (đã giả lập bằng cách đổi chữ trên trang) |
| Đơn thử #88089 đã vào Thùng rác | Xong |
