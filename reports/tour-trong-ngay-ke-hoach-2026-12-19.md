# Tour trong ngày — kế hoạch dựng giao diện mới + CMS (19/12/2026)

Theo Rulebook V2.0 (`quy-trinh/14-nguyen-tac-lam-web.md`): AUDIT → PLAN → làm bản thử → chị duyệt → bật. Làm như phần vé tham quan: giao diện mới chỉ hiện khi bật từng trang trong CMS, trước đó xem thử bằng `?giao_dien=moi` (noindex), URL / SEO giữ nguyên.

## Hiện trạng (FACT, kiểm 19/12/2026)

| Tour | ID VI | Ngôn ngữ | Giá gói «Tour ghép» NL / TE (ô theme) |
|---|---|---|---|
| Tour 3 đảo | 514 | 6 | 700.000 / 350.000 |
| Tour 4 đảo + cáp treo Hòn Thơm | 30393 | 6 | 1.450.000 / 945.000 |
| Tour Symphony of the Sea | 64237 | 6 | 1.310.000 / 935.000 |
| Tour Rạch Vẹm Bắc đảo | 12496 | 6 | 950.000 / 525.000 |
| Tour VinWonders | 31893 | 6 | 1.760.000 / 1.125.000 |
| Tour Safari + VinWonders | 85570 | 6 | 2.150.000 / 1.380.000 |
| Tour cáp treo Hòn Thơm | 31814 | 6 | 1.320.000 / 935.000 |
| Tour tàu gỗ | 79728 | 6 | 700.000 / 350.000 |
| Tour Nam đảo 6 điểm | 509 | 6 | chưa có giá trên trang |
| Tour Kiss of the Sea | 25025 | 5 | 1.375.000 / 1.000.000 |

- Khách đang thấy giao diện cũ của theme (trang danh mục `/tour-phu-quoc-trong-ngay/` + 10 trang tour). Mẫu netlify (bản local `trang-moi-local`) đã có danh mục + 10 trang chi tiết theo thiết kế mới, dữ liệu lấy từ trang web (`_nguon/tour-ngay.json`).
- Đặt tour đi đường theme (`created_order_fake`), máy chủ tính lại giá theo gói theme; ưu đãi nhóm từ vé thứ 5 (WPCode #87044) trừ vào đơn sau khi theme tạo; chốt chặn đơn 0 đ (#87722) áp cho tour.
- Đơn tour có thêm «điểm đón» (`m-pick-up-point`).

## Kế hoạch (NEED APPROVAL)

1. **Thử 1 tour trước (pilot): Tour 4 đảo + cáp treo (30393)**, bản tiếng Việt.
   - Snippet mới «Rooty · Tour trong ngày giao diện mới» (tách riêng với vé), dựng trang chi tiết theo mẫu netlify: ảnh, điểm nổi bật, lịch trình, thực đơn, bao gồm / không bao gồm, chính sách, hỏi đáp, khung đặt tour (ngày đi, NL / TE / cao tuổi, điểm đón, tóm tắt đơn hàng).
   - CMS: khung nhập ACF trong trang sửa tour, chia tab như vé; nạp sẵn nội dung đang có trên trang. Giá gói vẫn lấy từ ô theme (không nhân đôi dữ liệu).
   - Giá: dùng chung lịch giá theo ngày / % và trang «Phụ thu lễ Tết» (mở rộng cho tour); máy chủ tính lại giá theo ngày; ưu đãi nhóm giữ #87044.
   - Kiểm: so SEO trước / sau (title, H1, canonical, schema), đặt thử đơn rồi xoá, điện thoại.
2. Chị duyệt bản thử → nhân ra 9 tour còn lại (VI).
3. Trang danh mục `/tour-phu-quoc-trong-ngay/` theo mẫu (banner, thanh tìm 3 ô, thẻ tour), nội dung SEO giữ nguyên.
4. Bản dịch EN / KO / ZH / RU / JA (cần chị chốt dùng AI dịch hay đội Rooty dịch).
5. Chị duyệt → bật cho khách từng trang, xoá cache, kiểm.

## Cần chị xác nhận

- Bắt đầu pilot với Tour 4 đảo + cáp treo?
- Tour Nam đảo 6 điểm (509) trên web chưa có giá: giữ «Liên hệ» hay chị gửi giá?
- Người cao tuổi ở tour: có giá riêng không, hay giống vé (chưa có thì bằng giá người lớn)?
