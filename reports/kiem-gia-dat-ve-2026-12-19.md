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

## Đề xuất (NEED APPROVAL — đổi luồng đặt vé)

- Thêm vào snippet #87722 một bước máy chủ chạy **trước** `created_order_fake` của theme, chỉ cho sản phẩm vé đang dùng giao diện mới: tự tính giá theo ngày khách chọn từ CMS (giá gói + Giá theo lịch + % của vé + số khách cao tuổi), tạo đơn giống hệt theme (mã RTVTQ…, meta m-*), trả về link thanh toán như cũ. Sản phẩm khác vẫn đi đường theme.
- Kiểm thử: đơn thử ở trạng thái «Chờ thanh toán» rồi xoá (cần chị cho phép tạo đơn thử) — ngày thường, ngày có giá lịch, ngày đầu/cuối khoảng, có/không người cao tuổi.
- Rollback: tắt đoạn bước mới trong #87722 (một hằng bật/tắt) là về đường theme.
- Trong lúc chưa sửa: **chưa nhập giá theo lịch thật** cho vé.
