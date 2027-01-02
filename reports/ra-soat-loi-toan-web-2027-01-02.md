# Rà lỗi toàn web rootytrip.com — 02/01/2027 (chị Hân: «check toàn web xem còn lỗi nào thì sửa luôn»)

## Lỗi đã sửa trong ngày

| Lỗi | Sửa | Báo cáo |
|---|---|---|
| Gõ số khách âm / số lẻ hạ được tiền đơn (đường theme) | WPCode #89605 chốt số khách | `kiem-tinh-tien-dat-tour-theme-2027-01-02.md` |
| Vé Symphony + vé cáp treo: thẻ gói ghi giá cũ, đơn tính giá 2027 | giá 2027 vào giá thường của gói | `gia-ve-2027-vao-gia-thuong-2027-01-02.md` |
| Blog 14367, 15093 (+ EN 23953): giá tour cũ, Aquatopia như có trong tour | sửa chữ | `blog-gia-tour-2027-01-02.md` |
| Trang vé: gõ tay ngày bị xoá trắng | #87722 | `ve-o-chon-ngay-2027-01-02.md` |
| Trang vé: bấm ô ngày không có lịch sổ xuống (lịch chung #89544 nhận nhầm chữ «Bán: T2…» là lịch khác) | #89544 | `ve-o-chon-ngay-2027-01-02.md` |

## Quét HTML 242 trang sản phẩm đang bán (6 ngôn ngữ: VI 85 · EN 62 · KO 32 · RU 22 · ZH 22 · JA 19)

Tìm trên từng trang, bản mới (không cache), đăng nhập quản trị:

| Kiểm | Kết quả |
|---|---|
| Trang không trả 200 | 0 · PASS |
| Lỗi PHP (Fatal / Warning / Notice / «critical error») | 0 · PASS |
| Hotline 0983.267.889, email vn@rootytrip.com | 0 · PASS |
| Exotica ghi 50.000đ / lượt | 0 · PASS |
| Aquatopia 300.000 / 250.000 | 0 · PASS |
| Tour trong ngày: giá đầu trang khác giá WooCommerce | 0 · PASS |
| «Giá 0» | 87 trang bị đánh dấu, **đều bắt nhầm**: ô giá `price-main-combo` của theme (tour trọn gói, combo, vé giao diện cũ) chỉ có số sau khi JS chạy; mở thử trên trình duyệt đều hiện giá đúng |

## Thử trên trình duyệt (chạy JS, bấm thật)

| Trang | Kết quả |
|---|---|
| Tour trọn gói 4N3Đ Hòn Thơm, VinWonders & Safari: nút «Click chọn ngày…», lịch theme, chọn 15/01/2027, giá 1–5 khách 5.985.000 | PASS, không lỗi JS. Giá đầu trang 5.815.000 = mức thấp nhất (trên 15 khách), không phải lỗi |
| Cùng trang: thêm 1 trẻ em (gói chưa có giá trẻ em) | tổng «Liên hệ», nút «Tư vấn» → không thanh toán online, không bị tính 0đ · đúng thiết kế |
| Combo 3N2Đ Địa Trung Hải | không lỗi JS; chỉ có «Tư vấn» (gói theme chưa có giá, không thanh toán online) |
| Vé Giao lộ thế giới Grand World (giao diện cũ) | giá gói 200.000 / 300.000 / 420.000 / 520.000, có «Thanh toán ngay» · PASS |
| Tour 3 đảo, vé Symphony: lịch chọn ngày | PASS (sau khi sửa #89544) |
| Trang chủ: lỗi JS, ảnh hỏng | 0 · PASS |
| 56 link trên trang chủ (menu, chân trang) | 56/56 trả 200 (6 link lúc đầu quá 30 giây do đang quét song song; thử lại từng link 3–10 giây) · PASS |

## Chưa kiểm (NOT TESTED)

- Điện thoại thật (iPhone / Android).
- Đi hết đến cổng OnePay / trang thanh toán của từng loại sản phẩm (đã thử tạo đơn qua máy chủ, xem `kiem-tinh-tien-dat-tour-theme-2027-01-02.md`).
- Trang Dịch vụ (thuê xe), khách sạn, vé máy bay; các trang danh mục ngoài trang chủ.
- rootytrip.vn (ngoài phạm vi).

## Còn chờ chị quyết (đã báo trước)

- Mục 2–4 sửa tính tiền + lỗi ô trẻ em trống (bản thử làm đơn tour 0đ, đã hoàn lại).
- Vé Symphony: mô tả gói «Tặng vé Cầu Hôn đến 31/12/2026», tên sản phẩm «… 2026 – Bảng Giá Mùa 3».
- Mô tả tour trên các kênh OTA (chị tự sửa).
- 2 chỗ giá còn lại trong tin «web chỉ còn 5 chỗ».
