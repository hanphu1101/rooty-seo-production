# Kiểm tra Task brief «Tối ưu Technical SEO» (team dev) — 09/12/2026

Người kiểm: Claude (phiên AI) cho chị Hân. Số liệu đo trên trang thật + WooCommerce Store API + GSC (09/11–06/12/2026).

## Tóm tắt

| Hạng mục | Kết luận | Lý do (ĐÃ KIỂM) |
|---|---|---|
| 1. Schema Product + offers + aggregateRating (rootytrip.vn) | **Làm được Product, nhưng phải sửa giá trước. KHÔNG làm aggregateRating lúc này** | 36/36 tour .vn chưa có schema (chỉ SiteNavigationElement). 36/36 tour có **giá 0 USD trong WooCommerce** (giá «$20 from $15» hiện trên thẻ tour lấy từ trường riêng của theme) → schema tự động sẽ in price 0. **0/36 tour có đánh giá thật** (review_count = 0) → aggregateRating chỉ có thể bịa |
| 1b. «Web Du Thuyền» | Chưa kiểm | Web này chưa có trong hệ thống app SEO — cần tên miền |
| 2. Canonical tiếng Anh .vn ↔ .com/en | **Đúng vấn đề, nên làm cho 10 cặp trùng nhiều; hướng: .vn → .com/en** | 18 cặp trùng ≥ 35% câu chữ (10 cặp ≥ 50%). Ở **cả 18 cặp** bản .com/en có hiển thị/nhấp/vị trí tốt hơn |

## 1. Schema — góp ý cho dev

1. **aggregateRating: không cài.** Google chỉ cho đánh dấu điểm sao từ đánh giá thật của khách hiển thị ngay trên trang; .vn hiện 0 đánh giá. Gắn điểm sao không có thật vi phạm chính sách review snippet (có thể bị thao tác thủ công), lại đúng lúc Google chạy **December 2026 spam update** (từ 08/12). Luật nội bộ (CLAUDE.md, 21/11/2026) cũng cấm điểm sao tự chấm. Không lấy điểm TripAdvisor/Google Maps đánh dấu thành aggregateRating của trang (Google không cho gom đánh giá từ site khác).
   → Muốn có sao: bật đánh giá WooCommerce trên trang tour + gửi link xin đánh giá sau tour; khi có đánh giá thật mới bật aggregateRating. KPI «tích xanh Đoạn trích đánh giá» hiện **không đạt được một cách trung thực** — đề nghị bỏ khỏi nghiệm thu đợt này.
2. **Product + offers: làm được, sau khi điền giá thật vào trường giá WooCommerce** (Regular/Sale price, USD) cho 36 tour. Giữ giá 0 thì Google hiểu là «Miễn phí» → sai. Tour nào giá liên hệ thật sự → không khai offers.price (hoặc dùng TouristTrip như rootytrip.com, WPCode #86956).
3. **Cách cài trên .vn:** .vn không cài được plugin/snippet mới (đã thử 04/12). Dùng **saswp** (đã có): Schema Types → thêm Product, Placement = Product (WooCommerce), bật Woo mapping (name, description, image, offers.price, priceCurrency USD, availability). Không cần sửa theme.
4. **Nghiệm thu:** Rich Results Test → «Đoạn trích sản phẩm» hợp lệ, không lỗi đỏ; cảnh báo vàng «thiếu review/aggregateRating» là **chấp nhận được** (trường không bắt buộc). Không cài FAQPage (đúng brief).

## 2. Canonical — danh sách cặp trùng (đo 6-từ liền nhau, bỏ phần khung trang chung)

| Mức trùng | URL .vn | GSC .vn 28 ngày | URL .com/en | GSC .com 28 ngày |
|---|---|---|---|---|
| 73% · Trùng nhiều | `rootytrip.vn/tour/phu-quoc-wooden-boat-tour/` | 0 nhấp · 21 hiển thị · vt 13.7 | `rootytrip.com/en/product/phu-quoc-wooden-boat-tour/` | 1 nhấp · 90 hiển thị · vt 12.1 |
| 71% · Trùng nhiều | `rootytrip.vn/tour/southern-phu-quoc-island-tour/` | 0 nhấp · 1 hiển thị · vt 52 | `rootytrip.com/en/product/the-south-phu-quoc-tour/` | 3 nhấp · 980 hiển thị · vt 7.6 |
| 65% · Trùng nhiều | `rootytrip.vn/tour/symphony-of-the-sea-phu-quoc-night-tour/` | 0 nhấp · 14 hiển thị · vt 11.1 | `rootytrip.com/en/product/tour-nam-dao-symphony-of-the-sea-show/` | 1 nhấp · 189 hiển thị · vt 10.2 |
| 61% · Trùng nhiều | `rootytrip.vn/tour/rach-vem-fishing-village-tour/` | 0 nhấp · 9 hiển thị · vt 34.9 | `rootytrip.com/en/product/rach-vem-fishing-village-tour/` | 4 nhấp · 231 hiển thị · vt 11.3 |
| 61% · Trùng nhiều | `rootytrip.vn/tour/phu-quoc-yacht-tour/` | 0 nhấp · 13 hiển thị · vt 15.7 | `rootytrip.com/en/product/phu-quoc-sunset-cruise/` | 3 nhấp · 158 hiển thị · vt 10.5 |
| 57% · Trùng nhiều | `rootytrip.vn/tour/hon-thom-cable-car-tour-1-day/` | 0 nhấp · 1 hiển thị · vt 68 | `rootytrip.com/en/product/hon-thom-cable-car-round-trip-tour-in-one-day/` | 4 nhấp · 1144 hiển thị · vt 10.4 |
| 56% · Trùng nhiều | `rootytrip.vn/tour/vinwonders-phu-quoc-grand-world-tour/` | 2 nhấp · 21 hiển thị · vt 22.9 | `rootytrip.com/en/product/phu-quoc-day-trip-vinwonders-grand-world/` | 3 nhấp · 789 hiển thị · vt 9.4 |
| 55% · Trùng nhiều | `rootytrip.vn/tour/phu-quoc-cable-car-tour/` | 0 nhấp · 3 hiển thị · vt 14.7 | `rootytrip.com/en/product/hon-thom-cable-car-snorkeling-tour/` | 3 nhấp · 121 hiển thị · vt 7.8 |
| 52% · Trùng nhiều | `rootytrip.vn/tour/phu-quoc-sunset-tour/` | 0 nhấp · 0 hiển thị · vt - | `rootytrip.com/en/product/sunset-phu-quoc-snorkeling/` | 0 nhấp · 71 hiển thị · vt 23.5 |
| 51% · Trùng nhiều | `rootytrip.vn/tour/3-islands-by-speedboat-trip/` | 1 nhấp · 47 hiển thị · vt 26.8 | `rootytrip.com/en/product/3-islands-by-speedboat-trip/` | 22 nhấp · 761 hiển thị · vt 7.2 |
| 45% · Trùng một phần | `rootytrip.vn/tour/hon-thom-tour-canoe-cable-car-buffet/` | 0 nhấp · 8 hiển thị · vt 5.2 | `rootytrip.com/en/product/phu-quoc-4-islands-tour/` | 27 nhấp · 1033 hiển thị · vt 6.6 |
| 42% · Trùng một phần | `rootytrip.vn/tour/tour-vinwonders-safari-phu-quoc/` | 0 nhấp · 8 hiển thị · vt 20.6 | `rootytrip.com/en/product/phu-quoc-safari-vinwonders-tour/` | 3 nhấp · 62 hiển thị · vt 10.1 |
| 42% · Trùng một phần | `rootytrip.vn/tour/phu-quoc-snorkeling-fishing-tour/` | 0 nhấp · 8 hiển thị · vt 25.1 | `rootytrip.com/en/product/phu-quoc-snorkeling-and-fishing-tour/` | 7 nhấp · 352 hiển thị · vt 15.8 |
| 41% · Trùng một phần | `rootytrip.vn/tour/phu-quoc-coral-snorkeling-tour/` | 0 nhấp · 2 hiển thị · vt 31 | `rootytrip.com/en/product/phu-quoc-snorkeling-tour/` | 1 nhấp · 111 hiển thị · vt 19.6 |
| 38% · Trùng một phần | `rootytrip.vn/tour/phu-quoc-island-snorkeling/` | 0 nhấp · 42 hiển thị · vt 40.6 | `rootytrip.com/en/product/phu-quoc-snorkeling-tour/` | 1 nhấp · 111 hiển thị · vt 19.6 |
| 38% · Trùng một phần | `rootytrip.vn/tour/half-day-snorkeling-tour-in-phu-quoc/` | 1 nhấp · 73 hiển thị · vt 27.0 | `rootytrip.com/en/product/phu-quoc-snorkeling-tour/` | 1 nhấp · 111 hiển thị · vt 19.6 |
| 35% · Trùng một phần | `rootytrip.vn/tour/phu-quoc-snorkeling-cable-car-tour/` | 0 nhấp · 14 hiển thị · vt 51.8 | `rootytrip.com/en/product/hon-thom-cable-car-snorkeling-tour/` | 3 nhấp · 121 hiển thị · vt 7.8 |
| 35% · Trùng một phần | `rootytrip.vn/tour/phu-quoc-private-snorkeling-tour-with-sunset-bbq/` | 0 nhấp · 12 hiển thị · vt 31.5 | `rootytrip.com/en/product/sunset-phu-quoc-snorkeling/` | 0 nhấp · 71 hiển thị · vt 23.5 |

18 tour .vn còn lại trùng < 10% (combo, vé, gói 3N2Đ/4N3Đ viết riêng) → **không canonical**.

**Đề xuất:**
- **10 cặp trùng ≥ 50%:** gắn canonical trên trang .vn trỏ về URL .com/en tương ứng (Rank Math → Advanced → Canonical URL của từng tour .vn; không cần plugin). Hệ quả cần chị/sếp chấp nhận: các trang tour này của .vn sẽ **rời khỏi kết quả Google** (Google gộp về .com), khách tìm tour bằng tiếng Anh sẽ vào .com — nơi dùng hotline 088.606.8886, không phải số .vn (+84) 915 708 328.
- **8 cặp trùng 35–45%:** Google có thể bỏ qua canonical khi 2 trang không gần giống nhau. Nên **viết lại** bản .vn cho khác hẳn (lịch trình, giá USD, góc nhìn khách quốc tế) thay vì canonical.
- Phương án ngược lại (canonical .com → .vn) **không nên**: .com mạnh hơn ở cả 18 cặp.
- Nghiệm thu: Ctrl+U trang .vn thấy `<link rel="canonical" href="https://rootytrip.com/en/product/...">`; sau 2–4 tuần GSC .vn → Trang → «Trang thay thế có thẻ chính tắc phù hợp».

## Việc cần chị quyết
1. Bỏ aggregateRating khỏi brief (chưa có đánh giá thật) — đồng ý?
2. 10 cặp canonical .vn → .com/en (.vn mất các trang tour này trên Google) hay viết lại nội dung .vn cho khác?
3. Tên miền «Web Du Thuyền».

## Đã làm (09/12/2026, chị Hân chọn «Canonical 10 cặp»)

- 10 tour .vn trùng ≥ 50% gắn canonical Rank Math về URL .com/en tương ứng (ID .vn: 66, 512, 52, 54, 3378, 2879, 544, 69, 2802, 554). Kiểm mã nguồn trang thật: 10/10 đúng, trang đích .com đều 200. Đã ghi 10 dòng Nhật ký rootytrip.vn (phép kiểm đạt).
- Loại 10 URL khỏi sitemap .vn (Rank Math → Sitemap → Exclude Posts): product-sitemap.xml từ 37 còn 27 URL. Xoá cache LiteSpeed.
- aggregateRating: bỏ khỏi brief (0 đánh giá thật). Product + offers: chờ điền giá thật vào WooCommerce.
- 8 cặp trùng 35–45%: chưa làm — để viết lại nội dung .vn.
- Theo dõi: GSC .vn → Trang → «Trang thay thế có thẻ chính tắc phù hợp» sau 2–4 tuần; GSC .com xem 10 trang đích có tăng hiển thị không. Lưu ý Google đang chạy December 2026 core + spam update → đọc số sau khi đợt kết thúc.
