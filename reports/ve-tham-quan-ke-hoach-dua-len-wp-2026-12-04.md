# Vé tham quan rootytrip.com — bản local và kế hoạch đưa lên WP (04/12/2026)

Trạng thái: **bản local chờ chị Hân duyệt.** Chưa sửa gì trên web thật.

## 1. Bản local

Thư mục `reports/ve-tham-quan-local/`, xem bằng preview `ve-tham-quan-local` (`.claude/launch.json`, cổng 8040).

| Trang | File | Ghi chú |
|---|---|---|
| `/ve-tham-quan/` | `index.html` | Thanh lọc ngang (tìm tên vé không cần dấu · Nam đảo / Bắc đảo / Show tối · sắp xếp giá), lưới 3 cột 6 vé, cuối trang: nội dung SEO + bảng giá, FAQ, 3 thẻ cam kết |
| `/san-pham/ve-cap-treo-hon-thom/` | `san-pham/ve-cap-treo-hon-thom/index.html` | Đầu trang 2 cột (gallery 7 ảnh + thumbnail · đánh giá + địa điểm, H1, đoạn trả lời, 4 ô thông số, giá từ, nút «Chọn gói vé & Đặt ngay»), 4 thẻ gói; «Thông tin vận hành & quy định» nằm trong «Chi tiết gói» của từng gói (chị Hân yêu cầu 04/12/2026) |
| CSS | `assets/ticket.css` | Mọi quy tắc bọc trong `.rt-ticket-catalog` / `.rt-ticket-detail`; không đụng header, footer, menu |
| JS | `assets/ticket.js` | Không cần jQuery. Lọc/sắp xếp danh mục; gallery; «Chi tiết gói ▾»; «Chọn gói» → ngày (Hôm nay / Ngày mai / lịch, theo giờ VN) + tăng giảm Người lớn / Trẻ em / Người cao tuổi + tạm tính |

Đã kiểm trong preview (04/12/2026):
- Máy tính 1280 px: lưới 3 cột; trang vé 2 cột; quy định vận hành hiện trong «Chi tiết gói».
- Điện thoại 375 px: 1 cột, không tràn ngang; chọn «Ngày mai» → «Thứ 7, 05/12/2026»; chọn lịch 25/12 → bỏ chọn nút nhanh; Người lớn không xuống dưới 1; 2 NL + 2 TE gói 2 chiều = 3.100.000 đ; chỉ một gói mở ô đặt vé một lúc; nút «Thanh toán ngay» khoá khi chưa chọn ngày.
- Mỗi trang 1 H1; tiêu đề gói là H3 dưới H2 «Chọn gói vé…»; câu hỏi FAQ là H3 (đã thêm câu lịch cáp treo và hoàn huỷ vào FAQ).
- Ảnh WebP có alt mô tả đúng ảnh, có `width`/`height`; khung ảnh dùng `aspect-ratio`; ảnh dưới màn hình đầu `loading="lazy"`, ảnh chính `fetchpriority="high"`.
- Không có nút «Tư vấn qua Zalo».
- Ô đặt vé (theo mẫu chị gửi 04/12/2026): trái là ngày sử dụng (lịch + Hôm nay / Ngày mai, mặc định hôm nay) và số lượng; phải là Họ tên, Số điện thoại, Email (bắt buộc), tổng tiền và nút «Thanh toán ngay (Chuyển khoản / Thẻ)».
- Bản local chưa gửi đơn: bấm «Thanh toán ngay» chỉ hiện dữ liệu sẽ truyền sang checkout thật. Thiếu họ tên, số điện thoại hoặc email thì trình duyệt báo lỗi, không đi tiếp.
- Nhãn phương thức thanh toán ghi «Chuyển khoản / Thẻ» theo chân trang web; file mẫu ghi thêm VietQR — cần chị xác nhận cổng thanh toán đang dùng `[CẦN KIỂM CHỨNG]`.

## 2. Nguồn dữ kiện

| Dữ kiện | Nguồn | Ngày lấy |
|---|---|---|
| Giá cáp treo Hòn Thơm, buffet Mango, Symphony, Cầu Hôn | Wiki 04.1 Vé Sun World (cáp treo từ 01/01/2026; buffet Mango lẻ từ 13/11/2026; Sunset Town từ 08/11/2026) | 04/12/2026 |
| Giá VinWonders, Safari, Grand World, giá cao tuổi | Wiki 04.2 Vé VinWonders – Safari – Grand World (từ 01/10/2026) | 04/12/2026 |
| Giá Seawalker | Wiki 04.3, tab Đi bộ dưới đáy biển (Trải nghiệm 1.250.000 / Tiêu chuẩn 1.550.000 / VIP 2.150.000) | 04/12/2026 |
| Lịch 3 chuyến cáp treo, giờ khu vui chơi, quy định trẻ em, hoàn huỷ, hành lý | Trang sản phẩm `/san-pham/ve-cap-treo-hon-thom/` | 04/12/2026 |
| Giờ VinWonders, Safari, show Symphony, big show Grand World, tuổi Seawalker | Các trang sản phẩm tương ứng | 04/12/2026 |
| Tripadvisor 4,9/5 · 610 đánh giá | `CLAUDE.md` (11/2026) | — |
| Liên hệ 088.606.8886, cskh@rootytrip.com, 08:00–22:00 | `CLAUDE.md`, chân trang web | 04/12/2026 |

Giá trên web khớp wiki cho cả 6 vé.

## 3. Đã bỏ hoặc sửa so với file mẫu chị gửi

- Bỏ khuyến mãi 2025: khối DRINK COUPON «01/04/2025 – 31/12/2025» trên trang Hòn Thơm thật; quà tặng hiện tại lấy theo wiki: «vé Cầu Hôn + 1 phần bia Sun KraftBeer hoặc 1 đồ uống khác».
- Bỏ con số không có nguồn: «Đã bán 12.500+ vé», «★ 4.9/5» gắn cho từng vé, «Đại lý cấp 1», «nhận vé QR trong 3–5 phút», «VinBus 17/19 miễn phí».
- Giờ show Symphony: file mẫu ghi 19:45, trang sản phẩm ghi **19:30–20:05** → dùng 19:30.
- Giá trong file mẫu không có trong wiki, không dùng: VinWonders sau 16h 650.000, Safari + xe VIP 1.350.000, Safari + buffet Giraffe 1.200.000, VinWonders + buffet 1.300.000 (wiki 1.330.000), combo VinWonders + Safari 1.450.000 (wiki 1.500.000).
- Trẻ em: trang thật ghi «99 cm trở xuống miễn phí, 100 đến dưới 139 cm vé trẻ em, từ 140 cm vé người lớn»; wiki ghi «dưới 1 m miễn phí, 1 m – 1,4 m». Bản local viết «dưới 1 m / 1 m đến dưới 1,4 m / từ 1,4 m».
- Thời gian mỗi chiều cáp treo: zip ghi 15–20 phút, trang thật ghi **15–30 phút** → dùng 15–30.
- Alt ảnh trong zip sai: `cap-treo.webp` là bãi biển hàng dừa, không phải cabin. Không ảnh nào trong zip chụp cabin cáp treo. Ảnh đầu đổi sang Cầu Hôn (thấy trụ cáp treo). Khi lên WP nên dùng ảnh cabin trong gallery sản phẩm 558 nếu có.

## 4. Cần chị xác nhận

1. **Combo 1 chiều + buffet Mango**: cáp treo chiều nào? File mẫu ghi «từ Hòn Thơm về Ga Ánh Dương, cho khách đi tour cano»; wiki và trang thật không ghi chiều. Bản local để `[CẦN KIỂM CHỨNG]`.
2. **Người cao tuổi ở vé Sun World** (Hòn Thơm, Symphony): wiki 04.1 không có giá cao tuổi. Theo mẫu chị gửi 04/12/2026, ô đặt vé Hòn Thơm chỉ còn Người lớn và Trẻ em; dòng Người cao tuổi chỉ hiện ở vé có giá cao tuổi (VinWonders, Safari, Grand World).
3. **Grand World «giá từ»**: danh mục trên web ghi 300.000 đ (show Tinh Hoa Việt Nam), nhưng gói rẻ nhất là 200.000 đ (Bảo Tàng Gấu / chèo thuyền Venice). Bản local ghi 200.000 đ.
4. **Seawalker thuộc Nam đảo?** Wiki xếp vào «lặn biển trong tour đảo»; trang sản phẩm không ghi điểm lặn. Bản local lọc vào Nam đảo.
5. **H1 trang danh mục** đang là «Đại lý vé». Bản local đổi thành «Vé tham quan Phú Quốc». Đổi H1 trên web cần chị duyệt.

## 5. WP hiện có (đọc chỉ đọc, 04/12/2026)

- Theme **monatheme** (Mona Media), WooCommerce 9.6.4, WPML (vi, en, ja, ko, ru, zh), WP Rocket, Rank Math, Contact Form 7, Elementor (kit 757), plugin `mona-filter-login`.
- `/ve-tham-quan/` = **trang 286**, page template `tour-template.php` của theme + Elementor. Danh sách vé hiện có 9 sản phẩm (thêm Kiss of the Sea, Cầu Hôn, Giao Lộ Thế Giới), bộ lọc Loại hình vé / Khu vực.
- `/san-pham/ve-cap-treo-hon-thom/` = **sản phẩm WooCommerce 558**, template single-product của theme.
- Schema Rank Math: trang 286 có BreadcrumbList; sản phẩm 558 có Product + Offer + ItemPage + BreadcrumbList. **Giữ nguyên, không chèn tay schema.**

### Form đặt vé hiện tại (sản phẩm 558)

- Khung `#m-form-order` trong `.m-tour-class` (`data-no-price="Liên hệ"`, `data-currency="đ"`, `data-purchased`, `data-payment-url`).
- Ngày: input ẩn `.m-date-start` (class `single-date`, datepicker của theme). Định dạng chuỗi ngày `[CẦN KIỂM CHỨNG]` — mở trang, chọn ngày, đọc giá trị `.m-date-start`.
- Gói: các `.spc-item.m-tour-child-price` chứa `p.m-tour` với `data-price`, `data-price-child`, `data-price-surcharge`, `data-note-type`, `data-price-old`; tên gói là chữ trong `p.m-tour` (theme gửi đi làm `typeCombo`).
- Số lượng: `.m-quantity-people` (1–12), `.m-quantity-child` (0–12). **Không có trường người cao tuổi.**
- Nút «Thanh toán ngay» = `a.m-contact-product[data-action="checkout"]`. Xử lý trong `wp-content/themes/monatheme/js/modules/default.js`:
  1. Đổ dữ liệu vào popup CF7: `your-product-id`, `your-quantity-people`, `your-price-people`, `your-quantity-child`, `your-price-child`, `your-date-start`, `your-type-combo`, `your-surcharge`, `your-total`, `submit-type`.
  2. Gọi AJAX `admin-ajax.php?mona-ajax`, `action=created_order_fake`, `formData = proId=…&qtyAdult=…&priceAdult=…&qtyChild=…&priceChild=…&typeCombo=…&dateStart=…&surcharge=…&total=…&submitType=checkout` → trả `orderId`, `payment_url`.
  3. Mở popup CF7 (form tiếng Việt 66867; các ngôn ngữ khác 31318, 52161, 66868, 66871). Khi CF7 `mail_sent` và `submit-type = checkout` → chuyển sang `payment_url`.

## 6. Cách nối nút «Thanh toán ngay» vào checkout thật

Đề xuất: **giữ nguyên luồng của theme**, giao diện mới chỉ thay phần nhìn.

1. Bản PHP (WPCode, giống cách làm blog Fittour) in HTML gói từ chính dữ liệu gói của sản phẩm (cùng nguồn theme đang dùng để in `p.m-tour`), nên giá và tên gói luôn theo trang sản phẩm. Tên trường meta/ACF của gói: đọc trong WP admin khi làm `[CẦN KIỂM CHỨNG]`.
2. Mỗi thẻ gói mang `data-combo` = đúng chữ tên gói trong `p.m-tour`, `data-price`, `data-price-child`.
3. Khi bấm «Thanh toán ngay» trong thẻ gói: JS mới ghi vào các ô ẩn của theme (`.m-date-start`, `.m-quantity-people`, `.m-quantity-child`, đặt `.active` cho `p.m-tour` cùng tên gói, `.price-main-combo[data-price_total]`) rồi kích `a.m-contact-product[data-action="checkout"]` của theme. Theme tự gọi `created_order_fake`, mở popup CF7 và chuyển sang trang thanh toán. Không viết lại AJAX, không đụng PHP của Mona.
   Họ tên, số điện thoại, email khách nhập ở ô đặt vé được ghi sẵn vào popup CF7 (`your-name`, `your-tel`, `your-email`), khách chỉ cần bấm xác nhận.
4. **Người cao tuổi** (VinWonders, Safari, Grand World có giá riêng): `created_order_fake` chỉ nhận người lớn và trẻ em. Hai cách, cần chị chọn:
   - (a) Nhờ Mona thêm `qtySenior/priceSenior` vào `created_order_fake` và form CF7.
   - (b) Không sửa theme: ghi số khách cao tuổi vào `typeCombo` (ví dụ «… · 2 cao tuổi × 800.000») và cộng vào `total`; CSKH xử lý tay. Cần kiểm server có tự tính lại tổng theo `priceAdult/priceChild` không.
5. Lưu ý an toàn: `priceAdult`, `priceChild`, `total` hiện do trình duyệt gửi lên. Nên hỏi Mona server có kiểm lại giá theo sản phẩm không (chỉ ghi nhận, chưa thử).

## 7. Thứ tự đưa lên (sau khi chị duyệt bản local)

1. Dựng 5 trang vé còn lại ở local (VinWonders, Safari, Symphony, Grand World, Seawalker) theo mẫu Hòn Thơm, giá theo wiki 04.2/04.1/04.3.
2. Viết WPCode snippet: nạp `ticket.css`/`ticket.js` chỉ trên trang 286 và 6 sản phẩm; in giao diện mới **chỉ khi có `?giao_dien=moi`** để chị xem trên web thật trước, khách vẫn thấy giao diện cũ.
3. Chị duyệt trên web thật → bật cho mọi khách, giữ `?giao_dien=cu` để so sánh như bản blog Fittour.
4. Trang 286 dựng bằng Elementor: trước khi lưu, đọc lại widget để không ghi đè nội dung (luật học được 01/12/2026). Chỉ sửa bản tiếng Việt; bản EN/RU/ZH/KO/JA để nguyên.
5. Xoá cache WP Rocket cho `/ve-tham-quan/` và 6 URL sản phẩm; kiểm WP Rocket không trì hoãn `ticket.js` làm nút bấm chết.
6. Kiểm Rank Math schema bằng validator.schema.org trước và sau — phải giống nhau.
7. Ghi Nhật ký thay đổi (app SEO Automation · B11) kèm Phép kiểm.

### Phép kiểm đề xuất (trang thật, sau khi bật)

```
/ve-tham-quan/
CÓ: rt-ticket-catalog
CÓ: Vé tham quan Phú Quốc
CÓ: 088.606.8886
KHÔNG: 0983.267.889
KHÔNG: 31/12/2025

/san-pham/ve-cap-treo-hon-thom/
CÓ: rt-ticket-detail
CÓ: 09:30–11:30
CÓ: 850.000
KHÔNG: 01/04/2025
KHÔNG: Tư vấn qua Zalo
```

## 8. Bản thử trên WP (05/12/2026) — ĐÃ LÊN, chờ chị duyệt

Snippet: `reports/ve-tham-quan-local/wp/wpcode-ve-tham-quan-thu.php`, dựng bằng `wp/build.py` từ đúng bản local (không sửa tay).

- **Cổng xem thử:** chỉ hiện khi link có `?giao_dien=moi`, chỉ bản tiếng Việt:
  - `https://rootytrip.com/ve-tham-quan/?giao_dien=moi` (trang 286)
  - `https://rootytrip.com/san-pham/ve-cap-treo-hon-thom/?giao_dien=moi` (sản phẩm 558)
  Link thường giữ nguyên giao diện cũ; link thử gắn noindex; schema Rank Math vẫn in qua `wp_head` như cũ.
- **Gói và giá:** gói vé của sản phẩm 558 nằm ở trường ACF (`type_product_ticket`: `title_…`, `price_…`, `price_child_…`). Snippet so giá bản mới với ACF; lệch thì người quản trị thấy dải cảnh báo vàng.
- **Thanh toán:** «Thanh toán ngay» điền vào khối ẩn mà JS đặt vé của theme đọc (`.m-date-start` dạng `YYYY/MM/DD` như datepicker theme, `.m-quantity-people/child`, `.active .m-tour` data-price, `.price-main-combo[data-price_total]`, `.m-product-id-default`), điền sẵn họ tên / SĐT / email vào CF7, rồi bấm `.m-contact-product[data-action=checkout]` của theme → `created_order_fake` → popup CF7 66867 → trang thanh toán. Popup lấy khung của theme (`wp/popup-theme.html`), form CF7 in bằng shortcode.
- **Ảnh:** 12 ảnh WebP (7 Hòn Thơm + 5 ảnh thẻ danh mục) đặt tên chuẩn SEO, đưa lên Media Library kèm alt; snippet tìm ảnh theo tên file.
- **Em không tự đặt đơn:** bấm «Thanh toán ngay» trên web sẽ tạo đơn chờ trong WooCommerce, nên đặt đơn thử là của chị.

Đã làm (chị Hân cho phép 05/12/2026):
- 12 ảnh WebP lên Media Library, có alt: ID 87650, 87656, 87662, 87668, 87674, 87680, 87686 (Hòn Thơm), 87692 VinWonders, 87698 Safari, 87704 Symphony, 87710 Grand World, 87716 Seawalker. Snippet tìm ảnh theo ID.
- **Sự cố đã khắc phục:** ảnh VinWonders mới trùng tên (slug) với ảnh cũ ID 81160 (`toan-canh-vinwonders-tour-phu-quoc-3n2d-nam-bac-dao.jpg`, dùng ở `/san-pham/tour-phu-quoc-3n2d-nam-bac-dao/`) nên lần điền alt đầu ghi đè alt và tiêu đề ảnh cũ. Đã trả lại đúng giá trị cũ theo Simple History («toàn cảnh vinwonders phú quốc»); ảnh mới là ID 87692 (slug `…-2`).
- WPCode **#87722** «Rooty · Vé tham quan giao diện mới (CHẾ ĐỘ THỬ · chỉ hiện với ?giao_dien=moi)», PHP · Run Everywhere, đang bật.
- Kiểm 05/12/2026: link thường `/ve-tham-quan/` và `/san-pham/ve-cap-treo-hon-thom/` không đổi (H1, robots index, schema). Link thử: giao diện mới, robots `noindex`, schema Rank Math giống hệt (Product, Offer, ItemPage, BreadcrumbList…). Giá ACF khớp, không có cảnh báo. Điện thoại 375 px không tràn ngang.
- Thử luồng đặt vé ở chế độ khô (gỡ tạm handler của theme trên tab đang xem, không tạo đơn): gói «Vé cáp treo 2 chiều và Buffet trưa», ngày `2026/12/06`, 2 NL + 1 TE, tổng 3.200.000, họ tên/SĐT/email điền đúng vào CF7, product id 558.
- Nhật ký thay đổi (app · changelog): 2 dòng, phép kiểm chạy tay đạt cả 10.

Chị cần làm: đặt 1 đơn thử trên link `?giao_dien=moi` (bấm «Thanh toán ngay» → điền popup → xác nhận) để xem đơn trong WooCommerce có đúng ngày, gói, số lượng, tổng tiền.

## 9. Nhập nội dung trong CMS (05/12/2026, chị Hân yêu cầu)

Snippet #87722 không còn viết cứng nội dung: trang dựng từ ô nhập ACF, sửa trong WordPress là trang đổi theo.

**Sản phẩm vé → khung «Rooty · Giao diện vé mới»** (4 tab):
- *Thẻ ngoài danh mục*: tên vé ngắn, ảnh thẻ, bộ lọc (Nam đảo / Bắc đảo / Show tối), thời gian, loại vé, nhãn cam góc, nhãn xanh (mỗi dòng một nhãn, dòng 2 trở đi gộp vào «+N»), dòng ✓, giá từ (trống = giá NL thấp nhất), từ khoá tìm.
- *Đầu trang vé*: ảnh lớn + thumbnail (gallery), điểm nổi bật, điểm đánh giá, địa điểm, đoạn trả lời dưới H1, 4 ô thông số. H1 = tên sản phẩm.
- *Gói vé*: mỗi gói — tên gói trong theme (phải y hệt ô «Loại gói dịch vụ»), tiêu đề H3, nhãn cam, mô tả, ảnh, **giá người cao tuổi**, Bao gồm / Không bao gồm / Cách sử dụng / Vận hành & quy định (mỗi dòng một ý, chữ đậm `**…**`). Giá NL/TE lấy từ ô «Loại gói dịch vụ» của theme (cùng nguồn với đặt vé); tên không khớp → quản trị thấy cảnh báo vàng.
- *Câu hỏi thường gặp*.
- Sản phẩm hiện giao diện mới (với `?giao_dien=moi`) khi đã có ít nhất 1 gói ở tab «Gói vé».

**Trang Vé tham quan (286) → khung «Rooty · Trang danh mục vé mới»**: H1, ảnh banner, đoạn mở đầu, danh sách vé (chọn và kéo thứ tự), nội dung SEO (soạn thảo thường), câu hỏi thường gặp, 3 thẻ cam kết.

**Người cao tuổi**: gói có «Giá người cao tuổi» → thẻ gói hiện «Cao tuổi: … đ», ô đặt vé có thêm bộ tăng giảm Người cao tuổi. Luồng đặt vé của theme chỉ nhận NL/TE nên số khách cao tuổi được ghi vào tên gói («… · Người cao tuổi: 2 × 800.000 đ») và cộng vào tổng tiền. Chưa thử trên web vì Hòn Thơm không có giá cao tuổi — kiểm khi dựng VinWonders/Safari/Grand World.

**Đã nạp** nội dung đang có vào ô nhập (`/wp-admin/?rooty_vtq_nap=1`, chỉ ghi ô trống): sản phẩm 558 đủ 4 tab; thẻ danh mục cho 1524, 1525, 64149, 58845, 18337; trang 286. Nội dung nạp: `wp/noi-dung-nap.json` (lấy từ bản local).

Chị Hân chốt 05/12/2026: combo 1 chiều là **chiều về** (Hòn Thơm → Ga Ánh Dương); nút thanh toán không ghi VietQR; Grand World «giá từ» **300.000 đ**.

Kiểm 05/12/2026: 2 link thử dựng từ ô nhập (6 thẻ, 4 gói, 7 ảnh, 21 dòng vận hành, FAQ 4 + 6), không lỗi PHP, mọi ảnh có alt; link thường và schema không đổi; thử đặt vé chế độ khô đúng gói/ngày/số lượng/tổng.

## 10. Dựng 5 trang vé còn lại (05/12/2026, chế độ thử)

- Nội dung 5 vé: `wp/ve_khac.py` (nạp vào ô nhập; sửa tiếp trong CMS). Tên gói khớp ô «Loại gói dịch vụ» của từng sản phẩm, không có cảnh báo lệch.
  - VinWonders (1524): 2 gói, giá cao tuổi 800.000 / 1.100.000 đ.
  - Vinpearl Safari (1525): 4 gói, giá cao tuổi 710.000 / 1.100.000 / 960.000 / 710.000 đ. Giờ Night Safari `[CẦN KIỂM CHỨNG]`.
  - Symphony of the Sea (64149): 8 gói (khán đài, Kiss of the Sea, 2 show, Chill Show, Dinner Show ×2, Night Paradise, Sun Paradise). Lịch dùng Sun Paradise 2 ngày `[CẦN KIỂM CHỨNG]`.
  - Grand World (58845): 9 gói, giá cao tuổi = giá trẻ em. 2 gói Daily Tour Grand World chưa có lịch trình `[CẦN KIỂM CHỨNG]`.
  - Seawalker (18337): 3 gói, «Một giá cho mọi khách» (4–65 tuổi). Giờ, điểm lặn theo tour cano `[CẦN KIỂM CHỨNG]`.
- 17 ảnh WebP mới (ID 87723–87819), alt theo đúng nội dung ảnh. Bỏ ảnh có dấu nước Klook / bên khác (VinWonders 2, Safari 4–5), ảnh không rõ nguồn hoặc không chắc chụp ở Phú Quốc (VinWonders 4, Safari 6, Seawalker 2–3). Alt ảnh thẻ Seawalker (87716) bỏ chữ «Phú Quốc» vì không chắc nơi chụp.
- Ô mới trong tab «Gói vé»: nhãn người lớn / trẻ em / cao tuổi, «Một giá cho mọi khách», dòng ghi chú dưới giá. «Điểm nổi bật» in đậm được bằng `**…**` (Hòn Thơm đã in đậm).
- Nạp riêng: `/wp-admin/?rooty_vtq_nap=1&chi=1524,558:noi_bat` (chỉ bài / ô được chọn).
- Kiểm: 6 link thử không lỗi, ảnh đều có alt, link thường giữ nguyên; thử đặt vé VinWonders chế độ khô 1 NL + 1 TE + 2 cao tuổi → tổng 3.450.000 đ, tên gói «Vé VinWonders Phú Quốc · Người cao tuổi: 2 × 800.000 đ»; điện thoại 375 px không tràn ngang.

## 11. CMS gọn cho «Vé tham quan» và «Cùng đọc» (05/12/2026, chị Hân yêu cầu)

Chị chốt: vận hành nhập 1 lần, hiện trong mọi gói; giá NL/TE vẫn sửa ở ô «Loại gói dịch vụ» của theme; giao diện soạn bài mới bật thử cho tài khoản chị (ID 7) trước.

**Trang sửa sản phẩm «Vé tham quan»** (khung «Rooty · Trang vé tham quan», WPCode #87722; chỉ hiện ở sản phẩm thuộc danh mục `ve-tham-quan`, ngay dưới tiêu đề):
- ① Thông tin chung & Ảnh: tên ngắn, khu vực, thời gian, giá khởi điểm, đánh giá, địa điểm, thư viện ảnh kéo thả, điểm nhấn, **mô tả giới thiệu (ô soạn thảo)**, 4 ô thông số; khối gập «Thẻ ngoài trang danh mục».
- ② Bảng giá & Gói vé: nhãn đối tượng, «Một giá cho mọi khách»; **thẻ gói đóng/mở** có ảnh + giá NL/TE (đọc từ ô theme) + giá cao tuổi; trong gói có ô soạn thảo cho Bao gồm, Không bao gồm, Cách sử dụng & giờ áp dụng (đậm, nghiêng, gạch chân, danh sách, link, tô nền), ô ghi chú vận hành riêng gói (tuỳ chọn).
- ③ Vận hành & Quy định: 3 ô soạn thảo (Giờ / lịch chạy · Trẻ em & đối tượng · Hoàn huỷ & đổi vé). Trên trang, 3 khối này hiện trong «Chi tiết gói» của mọi gói. Đã gom phần vận hành cũ của từng gói vào 3 ô này cho 6 vé.
- ④ SEO & Cùng đọc: «Kiểm tra nhanh» (H1, tiêu đề / mô tả / từ khoá Rank Math, schema, alt ảnh, gói khớp giá) + nút xem trang thử; chọn tối đa 6 bài «Cùng đọc» → khối «Cẩm nang Phú Quốc nên đọc trước khi đi» dưới FAQ; câu hỏi thường gặp.

**Soạn bài «Cùng đọc»** (WPCode #87825 «Rooty · CMS gọn», Admin Only; chỉ tài khoản ID 7):
- 2 cột 70/30, cột phải dính; thứ tự: Xuất bản (điểm SEO Rank Math) → Ảnh đại diện → Chuyên mục → Thẻ → Mục lục (TOC). Hộp ít dùng (WP Rocket, Cookiebanner, Insert Script, Content AI, Link Suggestions…) thu gọn sẵn.
- Khung soạn rộng tối đa 780 px ở giữa, cỡ chữ 17 px, dòng 1,7; định dạng Đoạn văn / H2 / H3 / H4 / Trích dẫn; bảng, chú thích ảnh dùng sẵn của TinyMCE Advanced.
- Nút **«+ Vé / Tour»** trên thanh công cụ (và tab «Văn bản»): tìm sản phẩm, chèn hộp `productBox` đúng mẫu đang dùng trong bài (ảnh, tên, giá từ, thời gian, nút «Xem thêm!»).
- Danh sách bài: Ảnh · Tiêu đề · Chuyên mục · Vé/Tour đang gắn (đọc từ hộp `productBox` trong bài) · SEO (Rank Math) · Ngày cập nhật. Cột «Chuyên mục» đang tắt trong «Screen Options» của tài khoản chị.
- CSS quản trị: `wp/admin-cms-clean.css`, chỉ nạp ở 3 màn hình trên (body `rt-cms-ve` / `rt-cms-bai` / `rt-cms-ds`), màu `#1B4D3E` / `#F59E0B`.

**Sự cố đã sửa trong lúc làm:** CSS khung soạn có dấu ngoặc kép (`"Segoe UI"`) làm hỏng cấu hình TinyMCE (WordPress không thoát dấu `"` trong `tiny_mce_before_init`) → trình soạn bài của tài khoản chị không chạy khoảng vài phút; đã bỏ dấu ngoặc kép, kiểm lại chạy bình thường. Tài khoản khác không bị ảnh hưởng.

Bật cho mọi người viết bài: sửa `ROOTY_CMS_NGUOI` trong #87825 (hoặc bỏ điều kiện) sau khi chị dùng thử ưng.

## 12. Sửa và làm gọn CMS lần 2 (05/12/2026, lệnh chị Hân)

- **Thẻ gói vé** (tab ②): lưới 12 cột co giãn, không còn bị cắt trên laptop 13 inch. Bốn hàng: (1) Tên gói trong theme · Tiêu đề H3 · Nhãn cam; (2) **Giá người lớn · Giá trẻ em · Giá người cao tuổi** cạnh nhau; (3) Ảnh thumbnail + Mô tả ngắn (4 dòng, kéo giãn được); (4) ô soạn thảo Bao gồm / Không bao gồm / Cách sử dụng & giờ áp dụng.
- **Một nguồn giá:** ô NL/TE trong thẻ gói hiện giá đang có ở «Loại gói dịch vụ» của theme; bấm Cập nhật thì giá NL/TE ghi ngược về ô theme (khớp theo tên gói), nên trang đang bán, nút thanh toán và trang mới cùng một giá. Ô tên gói + giá ở khung theme bị khoá chỉ đọc. Đã thử trên bản nháp sao chép của Hòn Thơm (ID 87826): đổi gói 1 thành 851.000 / 701.000 → ô theme đổi đúng, 3 gói khác và ghi chú «Tặng 01 DRINK COUPON» giữ nguyên; sản phẩm 558 không bị đụng; bản nháp đã chuyển vào thùng rác.
- **Khung cũ thu gọn + ghi chú** «Dữ liệu giao diện cũ · bấm để mở»: trang vé — Single Product (theme), Có thể bạn sẽ thích, Tiêu đề banner, Product gallery; bài viết — Related posts, Related Post Single, Sticky News (giao diện bài mới dùng «Bố cục bài viết» → «Tour & bài liên quan»). Hộp ít dùng (WP Rocket, Cookiebanner, Brands, Hạng Sao…) thu gọn.
- **Bố cục bài viết (giao diện mới):** radio → thẻ chọn bo góc (chọn: nền `#ECFDF5`, viền `#1B4D3E`, chữ đậm, cách 10 px), padding 20 px, nhãn nhóm dạng huy hiệu, tab dạng viên, ô Sapo vàng viền cam `#F59E0B`. Chỉ áp dụng cho tài khoản đang thử (ID 7) như phần soạn bài.


## 13. Giá theo lịch, ngày bán trong tuần, chữ nút sửa trong CMS (05/12/2026, lệnh chị Hân)

Wiki 04 (bảng giá vé tham quan) kiểm ngày 05/12/2026: chưa có giá theo ngày; có gói bán theo thứ (Dinner Show CN–T5 / T6 & T7) và Kiss of the Sea nghỉ thứ 3.

- **Giá theo lịch (tab ② › từng gói › «Giá theo lịch»):** bấm «+ Thêm khoảng ngày», nhập Từ ngày – Đến ngày (tính cả hai đầu), giá NL / TE / CT, ghi chú (vd «Giáng sinh»). Ô giá để trống = dùng giá thường. Hai khoảng chồng nhau → khoảng ở trên thắng. Ví dụ: 23/12–25/12 NL 900.000; 01/01–31/01 NL 750.000, TE 600.000.
  Trên trang: khách chọn ngày → giá từng dòng, tổng tiền, dòng «giá áp dụng … (ghi chú)» đổi theo; thẻ gói có nhãn «Giá thay đổi theo ngày»; giá gửi sang thanh toán là giá của ngày đã chọn. Giá thường (ô NL/TE) vẫn là giá hiện ở đầu thẻ gói và ô theme.
- **Ngày bán trong tuần (tab ② › từng gói):** tích T2…CN; bỏ trống = bán mọi ngày. Chọn ngày không bán → báo đỏ «Thứ 2 gói này không bán (chỉ bán T6, T7)…», nút thanh toán khoá. Đã đặt cho Symphony (64149): Dinner Show CN–T5 = CN, T2–T5; Dinner Show T6 & T7 = T6, T7; Combo Kiss of the Sea, Combo 2 Show, Night Paradise = trừ T3. Sun Paradise 2 ngày chưa đặt (chưa rõ ngày nào xem Kiss — [CẦN KIỂM CHỨNG]).
- **Chữ nút / khung đặt vé (trang «Vé tham quan» ID 286 › khối gập «Chữ trên trang vé»):** nút cạnh «Giá từ», nút «Chọn gói» / «Đang chọn ✓», tiêu đề chọn ngày, chữ tổng tiền, nút thanh toán, gợi ý 3 ô họ tên / SĐT / email. Để trống = chữ mặc định; dùng chung cho mọi vé.
- **Khung đặt vé hết chật:** 2 thẻ (ngày + số khách | thông tin khách) tự xuống hàng khi hẹp hơn 360 px mỗi thẻ; nút «Hôm nay / Ngày mai» không gãy dòng; nút thanh toán rút thành «Thanh toán ngay»; gợi ý ô nhập rút ngắn để không bị cắt.
- **Đã kiểm trên trang thử Symphony (05/12):** T2 07/12 với Dinner T6 & T7 → báo không bán, khoá nút; T6 11/12 → 1.300.000 đ. Giả lập lịch (không lưu) cho gói Symphony: 20/12 → 700.000; 24/12 → 900.000 (Giáng sinh); 10/01/2027 → 750.000 / 600.000.
- **Lưu ý:** trang sản phẩm giao diện cũ (theme) không biết giá theo lịch / ngày bán. Server `created_order_fake` có lấy giá gửi lên hay tính lại theo ô theme — vẫn chờ chị đặt thử 1 đơn để xác nhận trước khi nhập giá lịch thật.

## 14. Tăng/giảm giá theo %, hạn đặt trước (05/12/2026, lệnh chị Hân)

- **Tăng / giảm giá theo % (tab ② của từng vé, ô «Tăng / giảm giá theo %»):** nhập Từ ngày – Đến ngày – % (số âm = giảm) – ghi chú. Áp cho mọi gói của vé đó, cả giá NL / TE / CT, làm tròn đến 1.000 đ. Gói nào có «Giá theo lịch» trùng ngày thì giá riêng của gói được ưu tiên. Ví dụ 25/12 – 01/01, 20 → vé 700.000 thành 840.000.
- **Giới hạn đặt trước (tab ②, bật / tắt theo từng vé):** «Đặt trước tối thiểu (ngày)» (0 = đặt trong ngày, 1 = sớm nhất ngày mai…) + «Giờ chốt hằng ngày» tuỳ chọn (vd 17:00: sau 17:00 giờ Việt Nam ngày sớm nhất lùi thêm 1 ngày). Trên trang: lịch không cho chọn ngày sớm hơn, nút «Hôm nay / Ngày mai» ẩn khi không hợp lệ, hiện nút «Sớm nhất dd/mm»; chọn tay ngày quá sớm → báo «Vé này cần đặt trước…», khoá nút thanh toán. Tắt công tắc = đặt được cả trong ngày như cũ.
- **Đã kiểm trên vé Symphony (05/12, lúc 11:57 giờ VN), dữ liệu thử đã xoá sau khi kiểm:** +20% từ 25/12 – 01/01 → 700.000 → 840.000; 800.000 → 960.000; 1.450.000 → 1.740.000; ngày 31/12 hiện «giá áp dụng 25/12/2026–01/01/2027 (…, +20%)». Đặt trước 1 ngày → ẩn «Hôm nay», ngày sớm nhất 06/12, chọn 05/12 bị chặn. Giả lập giờ chốt 11:00 → ẩn cả «Ngày mai», nút «Sớm nhất 07/12».
- **Form đặt vé sửa ở đâu:** chữ trong khung đặt vé (nút, gợi ý ô họ tên / SĐT / email, tổng tiền) → trang «Vé tham quan» (286) › «Chữ trên trang vé». Form khách điền sau khi bấm thanh toán (popup) là Contact Form 7 #66867 (Liên hệ › Contact Forms) — dùng chung với trang cũ, sửa ở đó ảnh hưởng cả trang đang bán.

## 15. Giá theo tháng / khoảng mở (05/12/2026)

- «Đến ngày» trong «Giá theo lịch» và «Tăng / giảm giá theo %» không còn bắt buộc: để trống = áp dụng từ «Từ ngày» trở đi (trang ghi «giá áp dụng từ dd/mm/yyyy»).
- Nhiều khoảng (tháng 1, tháng 2, 1–25/1, từ 26/1…) = nhiều dòng; dòng ở trên thắng khi trùng ngày → đặt khoảng ngắn / cụ thể lên trên, khoảng mở («trở đi») xuống cuối.
- Đã giả lập trên Symphony (không lưu): Tháng 2 = 900.000 (trên cùng) · 01–25/1 = 800.000 · từ 26/1 trở đi = 850.000 → 30/12: 700.000 · 10/01: 800.000 · 26/01: 850.000 · 14/02: 900.000 · 05/03: 850.000.
- Ảnh hướng dẫn chỗ sửa: `reports/ve-tham-quan-local/huong-dan/` (1: chữ nút / khung đặt vé ở trang 286; 2: form thanh toán CF7 #66867 «Form Complete Combo_VN» — các dòng `[text* your-… class:btn-hidden]` là ô ẩn nhận dữ liệu đơn, không được xoá / đổi tên).

## 16. Banner nhiều ảnh (05/12/2026)

- Trang «Vé tham quan» (286) › ô mới «Ảnh banner thêm (trình chiếu)» (tối đa 8 ảnh, kéo đổi thứ tự). Có ảnh thêm → banner tự chuyển 5 giây/ảnh, chấm chọn ảnh ở góc dưới phải, dừng khi rê chuột / tab ẩn / máy bật giảm chuyển động. Ảnh đầu tải ngay, ảnh sau tải chậm (lazy). Để trống = 1 ảnh như cũ.
- Đã thêm 2 ảnh có sẵn để thử: 87692 (VinWonders), 87704 (Symphony). Đã kiểm: chuyển ảnh sau 5 giây, bấm chấm 3 → ảnh 3.

## 17. Bản tiếng Anh thử (05/12/2026, chị Hân: «Làm thử EN trước»)

**Link thử:** /en/service-ticket/?giao_dien=moi · /en/product/phu-quoc-cable-car-ticket-price/?giao_dien=moi (noindex như bản VN).

- **Bật ngôn ngữ:** hằng `ROOTY_VTQ_NGU` = vi, en (snippet #87722). Form thanh toán theo ngôn ngữ `ROOTY_VTQ_CF7`: vi 66867, en 31318.
- **Chữ giao diện:** bảng dịch `rooty_vtq_bang()` (khoá = chữ tiếng Việt) dùng cho PHP và gửi cho ticket.js (`window.RT_VTQ_T`); tiền EN hiện «850,000 VND». Chữ trong khung đặt vé sửa ở trang danh mục EN (24136) › «Chữ trên trang vé» (trống = chữ dịch sẵn). Popup thanh toán: tiêu đề và nhãn đổi theo ngôn ngữ.
- **Một chỗ nhập giá:** bản dịch chỉ nhập chữ. Ảnh, giá, giá theo lịch, %, ngày bán, hạn đặt trước, danh sách vé lấy từ bản tiếng Việt (`ROOTY_VTQ_CHUNG`); các ô này ẩn ở trang sửa bản dịch, có ghi chú «Bản dịch: …». Gói EN khớp gói VN qua ô «Gói tiếng Việt tương ứng». Lưu giá ở bản VN → tự ghi giá NL/TE vào «Loại gói dịch vụ» của bản EN.
- **Nội dung EN (AI dịch từ bản VN, chờ duyệt):** `wp/ve_en.py` — Hòn Thơm EN (30620) đủ trang; danh mục EN (24136): H1, mở đầu, bảng giá, 4 câu hỏi, 3 thẻ cam kết; thẻ danh mục cho 5 vé EN còn lại (24348, 24349, 64150, 58846, 30479), bấm vào vẫn mở trang EN cũ.
- **Hòn Thơm EN chỉ có 2 gói** (theme EN chỉ bán «Round-trip Cable Car» và «Round-trip Cable Car + Lunch buffet»).
- **Sửa lỗi thanh toán (cả bản VN):** (1) lúc tải trang theme đặt `data-purchased="false"` cho khung ẩn chưa có giá nên nút thanh toán của theme bỏ qua lượt bấm → đoạn nối đặt lại `true`; (2) WP Rocket tải jQuery / script theme trễ tới khi khách chạm trang → đoạn nối chờ tối đa 10 giây.
- **Đã kiểm (05/12, chặn `created_order_fake` nên không tạo đơn):** EN — 2 NL Round-trip ngày 24/12 → popup tiếng Anh, form 31318, tổng 1.700.000; gói buffet 1 NL + 1 TE → 2.050.000. VN — popup 66867, «Vé cáp treo 2 chiều», 850.000. Danh mục và trang vé VN vẫn chạy.
- **Còn thiếu:** alt ảnh vẫn tiếng Việt trên trang EN; 5 vé EN còn lại chưa có trang vé mới; KO / ZH / RU / JA chưa làm.

## 18. Theo lệnh kỹ thuật «Vé tham quan: giữ link + 6 ngôn ngữ» (05/12/2026)

| Yêu cầu | Cách làm | Đã kiểm |
|---|---|---|
| Không đổi URL | Giao diện mới dựng lại trên link cũ (template_redirect), không đổi slug, không post type mới | Link thường vẫn ra trang cũ khi chưa bật |
| Bật từng trang, thử trước | Nút **«Dùng giao diện vé mới (khách thấy)»** ở đầu khung CMS của từng vé và trang danh mục, **mỗi ngôn ngữ bật riêng**. Chưa bật: chỉ xem thử bằng `?giao_dien=moi` (noindex). Bật: khách thấy ở link cũ, robots / schema Rank Math giữ nguyên | Chưa bật trang nào |
| Cô lập CSS / JS | Bọc `.rt-ticket-v2` (+ `.rt-ticket-catalog` / `.rt-ticket-detail`); 282 / 282 quy tắc CSS nằm trong 2 khung đó; CSS/JS chỉ in ra trên trang vé đang hiện giao diện mới | Tour trọn gói, Combo, Tour trong ngày không có `.rt-ticket-v2` |
| 6 ngôn ngữ — chữ giao diện | 105 chữ đăng ký ở **WPML › String Translation**, nhóm «Rooty · Vé tham quan» (cách WPML dùng thay cho `__()` với chữ ghi trong code). Thứ tự: bản dịch WPML → bản EN có sẵn → tiếng Việt. KO / 简体中文 / Русский / 日本語 chưa dịch thì hiện tiếng Anh | Trang thử KO, RU hiện tiếng Anh + tên vé theo ngôn ngữ |
| 6 ngôn ngữ — form thanh toán | `ROOTY_VTQ_CF7`: vi 66867, en 31318, ko 52161, zh-hans 66871, ru 66868, ja 66867 (đúng form theme đang dùng ở trang vé từng ngôn ngữ) | EN, VN mở đúng form |
| Dữ liệu gói theo từng ngôn ngữ | Chữ của gói lưu theo từng Post ID; giá NL / TE / CT, lịch, ngày bán, ảnh chỉ nhập ở bản VN (bản dịch đọc từ đó, ô ẩn ở bản dịch) → sửa bản dịch không thể ghi đè bản VN. Khớp gói: «Tên gói trong theme» (gói của bản dịch) + «Gói tiếng Việt tương ứng» | Lưu bản EN 30620 (đổi nhãn gói) → bản VN 558 giống hệt trước (mã băm trang + giá theme không đổi) |
| Nút đổi ngôn ngữ | WPML giữ nguyên; trang vé VN trỏ đúng trang vé EN / KO / JA / RU / ZH tương ứng | Đã xem link trong header |
| Luồng đặt vé | Theme không dùng giỏ WooCommerce: `created_order_fake` → popup CF7 → trang thanh toán. Đoạn nối truyền đúng gói, ngày, số khách, đơn giá, tổng | EN và VN (mục 17) |
| Điện thoại | 375 px: 1 cột, không tràn ngang, ô nhập không cắt chữ, nút thanh toán 1 dòng | EN Hòn Thơm |

Lỗi dữ liệu gặp khi kiểm (trang đang bán, không sửa): tên sản phẩm Symphony bản KO có chữ «Sao chép» ở cuối.

## 19. Bật cho khách: vé Hòn Thơm VN + EN (05/12/2026, chị Hân: «Bật Hòn Thơm VN + EN»)

- Bật nút «Dùng giao diện vé mới (khách thấy)» ở sản phẩm 558 (VN) và 30620 (EN), xoá cache WP Rocket của 2 trang («Clear this cache» ở danh sách sản phẩm). Lưu sản phẩm không tự xoá cache trang → sau mỗi lần bật / tắt nhớ xoá cache trang đó.
- Link thật /san-pham/ve-cap-treo-hon-thom/ và /en/product/phu-quoc-cable-car-ticket-price/: giao diện mới, robots «index» giữ nguyên, 2 khối schema Rank Math giữ nguyên, 1 H1, hreflang VN ↔ EN đúng. /ve-tham-quan/, /en/service-ticket/, Symphony, /tour-phu-quoc-tron-goi/ không đổi.
- Thanh toán trên link thật (chặn `created_order_fake`, không tạo đơn): EN gói buffet 24/12 → form 31318, 1.150.000; VN «Combo vé Hòn Thơm 1 chiều + Buffet Mango» 26/12, 1 NL + 1 TE → form 66867, 1.070.000 + 800.000 = 1.870.000.
- Sửa lỗi trước khi bật: khung nhập vé không hiện ở sản phẩm VN khi WPML đang nhớ ngôn ngữ quản trị là EN (luật «product_cat:ve-tham-quan» của ACF bị WPML đổi danh mục) → thêm kiểm thẳng trong CSDL theo bản tiếng Việt (`acf/location/rule_match/post_taxonomy`). Tour 54234 vẫn không có khung.
- Tắt lại: bỏ nút ở sản phẩm → Cập nhật → «Clear this cache».

## 20. Thanh toán thẳng, bỏ khung «Thông tin đặt tour» của theme (05/12/2026, chị Hân)

- Trước: bấm «Thanh toán ngay» → theme mở popup bắt điền lại danh xưng, họ tên, SĐT, email → gửi form CF7 (Cloudflare Turnstile) → mới sang trang thanh toán. Chị đặt thử bị kẹt «Please verify that you are human»: ô xác minh Turnstile nằm trong popup cao 0 px nên khi Cloudflare cần bấm xác minh thì khách không thấy ô để bấm.
- Giờ: đoạn nối dùng họ tên / SĐT / email khách đã nhập trong khung đặt vé, gọi tạo đơn tạm của theme (`created_order_fake`), đóng popup ngay khi theme mở, tự gửi form CF7 ngầm → theme nghe `mail_sent` và chuyển sang trang thanh toán như cũ (đơn, email báo đơn, Google Sheets của CF7 giữ nguyên). Dưới nút hiện «Đang chuyển sang trang thanh toán…».
- Cloudflare: dùng mã sẵn có của form; trống / hết hạn → hiện ô xác minh ngay dưới nút thanh toán, xác minh xong tự gửi. Form báo lỗi (invalid / spam / mail failed) → mở lại popup cũ để khách tự sửa (đường dự phòng).
- Các ô popup khách không còn chọn: danh xưng lấy mặc định của form («Anh» / bản EN tương ứng), cách liên hệ «Gọi điện», thời điểm «Càng sớm càng tốt», lời nhắn trống.
- Đã kiểm trên link thật (chặn tạo đơn và chặn gửi form, không có đơn): VN 2 NL «Vé cáp treo 2 chiều» 20/12 → form gửi đủ 23 ô, tổng 1.700.000, popup không mở; EN gói buffet, xoá mã Cloudflare → ô xác minh tự tạo, Cloudflare cho qua, gửi tổng 1.150.000. Chưa kiểm bước chuyển sang trang thanh toán thật (cần đơn thật).

## 21. Bật toàn bộ Vé tham quan cho 6 ngôn ngữ, tinh giản 13 → 9 vé (05/12/2026, chị Hân)

**Phương án tinh giản (chị Hân chọn):** lưới danh mục 9 vé = 6 vé chính + Kiss of the Sea (68718) + Cầu Hôn (34829) + Sunset Sanato (2448). Teddy Bear (2542), Tinh Hoa Việt Nam (2487), Thuyền Venice (2478) — đã là gói trong vé Grand World — và Giao Lộ Thế Giới (34879, giá 0) không lên lưới, giữ nguyên trang + URL cũ, không chuyển hướng.

**Nội dung:**
- 3 vé mới bản Việt: `wp/ve_khac2.py` (nguồn: trang sản phẩm + wiki 04.1 Sunset Town từ 08/11/2026 + dữ kiện chị Hân đã xác nhận). Bỏ vì thiếu nguồn: giờ mở cửa Sanato, hoàn huỷ Cầu Hôn, vé Kiss lẻ có tặng Cầu Hôn không. Trang Sanato tự mâu thuẫn (hộp giá ghi «huỷ miễn phí trước 1 ngày» trái chính sách «không hoàn huỷ») → dùng chính sách.
- Bản dịch (AI dịch từ bản Việt, chờ đội Rooty duyệt): `ve_en.py` + `ve_en2.py` + `ve_en3.py`, `ve_ko.py/ve_ko2.py`, `ve_zh.py/ve_zh2.py`, `ve_ru.py/ve_ru2.py`, `ve_ja.py/ve_ja2.py`. Gói của mỗi bản dịch = gói đang bán ở theme của ngôn ngữ đó (khớp `goc` với gói VN). Brief và dữ liệu: thư mục ghi chú `dich-ve/`.
- Chữ giao diện KO / ZH / RU / JA: bảng có sẵn trong snippet (từ `UI` của ve_<mã>.py), WPML String Translation vẫn ưu tiên nếu đội sửa.
- Dòng còn «[CẦN KIỂM CHỨNG]» tự ẩn với khách (`rooty_vtq_an_kc`, `rooty_vtq_dong`), trong CMS vẫn còn: giờ Night Safari, lịch Sun Paradise 2 ngày, lịch trình + giờ đón 2 Daily Tour Grand World, giờ lặn Seawalker.

**Kỹ thuật:**
- Phần nạp nội dung (dữ liệu lớn) tách khỏi snippet chính sang WPCode **#87837 «Rooty · Nạp nội dung vé tham quan» (Admin Only)** → snippet chính #87722 còn 146 KB. #87837 có thêm lệnh bật / tắt hàng loạt: `/wp-admin/?rooty_vtq_bat=<ID,…>` (thêm `&tat=1` để tắt) — đặt nút «Dùng giao diện vé mới» + xoá cache WP Rocket từng trang.

**Đã bật cho khách 55 trang** (vé + danh mục): VN 9 vé + /ve-tham-quan/; EN 9 + /en/service-ticket/; KO 9 + /ko/ticket/; ZH 8 (chưa có bản ZH Sanato) + /zh-hans/tickets/; RU 8 (chưa có bản RU Sanato) + /ru/tickets/; JA 6 (chưa có bản JA Seawalker, Cầu Hôn, Sanato) + /ja/tickets/.

**Đã kiểm link thật 55/55:** giao diện mới, robots index giữ nguyên, 1 H1, không lộ [CẦN KIỂM CHỨNG]. Trang chủ, Tour trọn gói, Combo, tour 54234, Teddy Bear, Tinh Hoa, /en/ không đổi.

**Theme lệch giữa các ngôn ngữ (không tự sửa):** Symphony bản RU / JA chỉ bán 4/8 gói; Hòn Thơm bản EN / KO / ZH / RU / JA chỉ bán 2/4 gói; Sun Paradise 2 ngày giá trẻ em = người lớn (2.850.000) trong khi nội dung VN ghi có giá trẻ em riêng; tên Symphony bản KO có chữ «Sao chép» ở cuối; tiêu đề trang ZH Hòn Thơm còn «2025».

## 22. Tắt lại để sếp duyệt (05/12/2026, chị Hân)

- Tắt «Dùng giao diện vé mới» cả 55 trang + xoá cache (`?tat=1&rooty_vtq_bat=…`). Kiểm 55/55: link thường về giao diện cũ; link `?giao_dien=moi` vẫn ra giao diện mới, noindex. Trong chế độ xem thử, link giữa danh mục và trang vé giữ `?giao_dien=moi` nên sếp bấm qua lại được.
- Danh sách link duyệt: `reports/ve-tham-quan-link-duyet.md`. Duyệt xong bật lại bằng cùng lệnh (bỏ `&tat=1`).

## 23. Bật lại giao diện vé mới cho khách (19/12/2026, chị Hân)

- Trước khi bật: giao diện theo mẫu netlify (màu, banner, nhãn đại lý, 3 ô số liệu, thanh tìm 3 ô), dòng «Người cao tuổi (từ 60 tuổi)» mọi vé (chưa có giá riêng → bằng giá người lớn), khung «Tóm tắt đơn hàng», máy chủ tự tính giá khi tạo đơn, chặn đơn 0 đ — WPCode #87722.
- Chị Hân chọn bật cả 6 ngôn ngữ (bản dịch AI chị cho dùng luôn). Lệnh `/wp-admin/?rooty_vtq_bat=<55 ID>` → 55/55 «đã BẬT + xoá cache».
- 55 ID: 58846,68719,30620,58896,30479,24353,64150,24349,24348,24136,82071,82072,82067,82068,82073,82076,81657,58847,68722,58833,58897,58818,58906,66639,58839,58836,45037,66516,68721,66282,70479,66436,66608,66354,66493,65443,558,34829,18337,58845,68718,2448,64149,1525,1524,286,66498,68720,66216,70460,66370,66531,66337,66437,64814
- Kiểm link thường 55/55: HTTP 200, giao diện mới, 1 H1; robots «follow, index», canonical giữ nguyên.
- Tắt lại nếu cần: cùng lệnh thêm `&tat=1`.

## 24. Trang «Phụ thu lễ Tết (vé)» (19/12/2026) — WPCode #87825

- Sản phẩm › Phụ thu lễ Tết (vé): chọn vé (mặc định tất cả), khoảng ngày, % hoặc số tiền / khách, tên đợt → «Xem trước giá» (bảng giá trước → sau từng gói, cảnh báo trùng đợt cũ) → «Áp giá». Ghi vào «Giá theo lịch» từng gói (đứng đầu, được ưu tiên), xoá cache trang vé. «Các đợt giá đang có» + nút «Gỡ đợt». Nhật ký: lúc, người, thao tác, đợt, ngày, vé, số gói (option `rooty_ptl_nhat_ky`, 200 dòng gần nhất).
- Đã thử: xem trước 10 vé · 30 gói; áp thử Hòn Thơm 10/06/2027 +20% → trang ngoài `data-lich` 1.020.000 / 840.000; gỡ đợt → hết; giá gói giữ nguyên.
