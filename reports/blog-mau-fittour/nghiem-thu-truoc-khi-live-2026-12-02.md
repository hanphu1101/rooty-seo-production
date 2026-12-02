# Nghiệm thu kỹ thuật & SEO/GEO trước khi live giao diện mới — 02/12/2026

Quét HTML thật (khách chưa đăng nhập) của `/cung-doc/?giao_dien=moi` và `/truyen-thuyet-dinh-cau/?giao_dien=moi`.

Snippet liên quan:
- WPCode #87605: giao diện bài viết, chế độ thử.
- WPCode #87610: giao diện trang blog, chế độ thử.
- WPCode #87611: SEO trang blog + bớt CSS/JS. Phần SEO chạy cho cả link thường.

## 1. Trang danh sách blog `/cung-doc/`

| Mục | Kết quả | Ghi chú |
|---|---|---|
| `og:type` | ĐẠT (đã sửa) | Trước: `article`. Nay: `website`, áp cho trang thật và bản dịch (#87611). |
| `article:*`, nhãn «Time to read» | ĐẠT (đã sửa) | Đã bỏ, kiểm lại trên trang thật sau khi xoá cache WP Rocket. |
| Schema | ĐẠT (đã sửa) | Trước chỉ có `BreadcrumbList`, không có Article. Nay `BreadcrumbList` + `CollectionPage`; CollectionPage không lồng breadcrumb. |
| `og:image` / `twitter:image` | **CHỜ CHỊ HÂN** | Media không có ảnh 1200×630 phù hợp. Đặt «Ảnh đại diện» 1200×630 cho trang `/cung-doc/` là Rank Math tự in cả hai thẻ. |
| 1 thẻ H1, card dùng H2 | ĐẠT | 1 H1 «Cẩm nang du lịch Phú Quốc», 12 card H2 mỗi lượt tải. |
| Phân trang không trả trang rỗng | ĐẠT (đã sửa) | Lưới dùng truy vấn riêng 12 bài/lượt qua `?trang=`: trang 17 (cuối) có 9 bài, trang 18 trở đi trả **404 + noindex**. `/cung-doc/page/2/` là noindex của Rank Math. Canonical mọi lượt tải = `/cung-doc/`. |

## 2. Bài chi tiết (mẫu `/truyen-thuyet-dinh-cau/`)

| Mục | Kết quả | Ghi chú |
|---|---|---|
| Thứ tự Breadcrumb → H1 → mở đầu → khối meta | ĐẠT | Thứ tự HTML thật: `rt-crumb > H1 > rt-intro > rt-meta`, khối meta không chen giữa H1 và đoạn mở đầu. |
| Đoạn mở đầu lặp hai lần | ĐẠT (đã sửa) | Lỗi phát hiện khi quét: đoạn mở đầu hiện ở hero và lặp lại ở đầu thân bài (do dấu ngoặc kép bị đổi kiểu nên không so khớp). Nay đưa nguyên đoạn (giữ link) lên hero và bỏ khỏi thân bài. |
| Canonical sạch | ĐẠT | `https://rootytrip.com/truyen-thuyet-dinh-cau/`, không dính `?giao_dien=moi`. |
| hreflang | ĐẠT | Giữ nguyên như link thường: bài mẫu có 2 thẻ. |
| Schema BlogPosting + tác giả | ĐẠT | `…BreadcrumbList, WebPage, BlogPosting(author)`, breadcrumb nằm ở gốc. |
| Ghi chú ẩn `<!-- Ghi chú ẩn: … -->` | ĐẠT | Kiểm 3 bài (ID 23907, 23918, 24150): có 1 ghi chú ở bản gốc, vẫn còn 1 trên giao diện mới. Giao diện mới in nội dung qua `the_content` nên giữ nguyên ghi chú HTML. |

## 3. Tốc độ & tồn đọng

| Mục | Kết quả | Ghi chú |
|---|---|---|
| Bớt CSS/JS thừa (chế độ thử) | ĐẠT một phần | Bỏ CSS vòng quay (không có trên trang bài), 3 CSS WooCommerce và JS giỏ hàng. Bài mẫu: CSS 24 → 20 file, JS 50 → 46 file; header và menu vẫn hiển thị đúng. **Giữ** Popup Maker vì popup #55001 đang chạy trên bài, giữ sourcebuster/order-attribution (ghi nguồn khách) và WCML (đổi tiền). `wc-blocks-style` vẫn còn do được nạp muộn, để lại vì nhỏ. |
| Redirect #545 (tag «Deal hot trong ngày») | ĐẠT (đã có sẵn) | Tag có 10 sản phẩm (đủ trang 2 theo 9 sản phẩm/trang). #545 đã nằm trong Thùng rác từ trước; `/tu-khoa-san-pham/deal-hot-trong-ngay/page/2/` trả 200 «Page 2 of 2», trang 3 là 404. |

## 4. Đa ngôn ngữ (chị Hân chốt 02/12/2026)

| Mục | Kết quả | Ghi chú |
|---|---|---|
| Nhãn giao diện KO / ZH / JA / RU | ĐẠT | Dịch nhãn nút và tiêu đề khối, không đụng nội dung bài (#87605 bài, #87610 trang blog). Đã kiểm bài KO 76125, ZH 79657, RU 78546 và trang blog KO/ZH/JA. |
| Blog tiếng Nhật trống | ĐẠT | `/ja/phu-quoc-travel-guide/`: `noindex, follow` (không 301), bỏ khỏi sitemap. Tự mở lại khi có bài tiếng Nhật đăng (#87611 đếm bài JA, nhớ 6 giờ). |
| hreflang="ja" trỏ tới trang trống | ĐẠT | Đã ẩn ở trang blog các bản VI/EN/KO/ZH, còn `vi,en,ko,zh,x-default`. |
| Thẻ tác giả HDV Lâm Thành Nguyên ở bài ngoại ngữ | ĐẠT | Bản dịch EN/KO/ZH/JA/RU chị Hân duyệt 02/12/2026 (`the-tac-gia-ban-dich.md`), đã gắn vào #87605; kiểm bài EN 23953, ZH 79633, RU 78546. |
| Trang tác giả: khối «Bài viết của Lâm Thành Nguyên» | ĐẠT | Hiện 4 bài; tiêu đề khối H2, tiêu đề bài H3, trang có 1 H1 (tên HDV). Chưa có nút «Xem tất cả bài viết» (tuỳ chọn). |

## Nhật ký thay đổi

Ghi 3 dòng ở bảng «Nhật ký thay đổi» cho các thay đổi đã chạy trên link thường: SEO `/cung-doc/`, noindex blog JA, bỏ hreflang ja. Phép kiểm của dòng này:

```
CÓ: og:type" content="website"
CÓ: "@type":"CollectionPage"
KHÔNG: Time to read
KHÔNG: article:author
```

Các thay đổi còn lại chỉ chạy ở `?giao_dien=moi`, sẽ ghi nhật ký khi bật live cho toàn web.

## Còn lại trước khi bấm live

1. Chị Hân đặt Ảnh đại diện 1200×630 cho trang `/cung-doc/` để có og:image / twitter:image.
2. Xem giao diện trên điện thoại thật (chưa kiểm).
3. Khi bật live: bỏ điều kiện `?giao_dien=moi` ở #87605, #87610, #87611 và script giữ tham số trong #87605, xoá cache WP Rocket, rồi ghi nhật ký kèm phép kiểm.

## Đã bật live — 02/12/2026

Chị Hân duyệt, bỏ điều kiện `?giao_dien=moi` ở #87605, #87610, #87611. Xem lại bản cũ của một trang: thêm `?giao_dien=cu`.

Kiểm trang thật (link thường, sau khi xoá cache WP Rocket):
- Bài chi tiết và trang blog VI/EN chạy giao diện mới; canonical sạch; không còn link nội bộ dính `giao_dien`.
- Trang chủ và trang sản phẩm không đổi.
- Giả lập điện thoại 375px: không cuộn ngang, popup cookie gọn.

Còn lại: ảnh đại diện 1200×630 cho /cung-doc/ và các bản dịch (để sau); bài thử ID 87607 đã chuyển vào Thùng rác (chị Hân đồng ý).

Sau khi live, chị Hân chỉnh: đầu bài chỉ hiện 1–2 câu tóm tắt (2 dòng, điện thoại 3 dòng), đoạn mở đầu đầy đủ giữ trong thân bài.
