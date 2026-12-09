# Rà soát rootytrip.vn sau chỉnh sửa — 09/12/2026

Quét 151 URL (toàn bộ sitemap + 10 trang đã canonical): mã trả về, title, H1, meta description, canonical, robots, schema, ảnh thiếu alt, link nội bộ hỏng, SĐT/email/địa chỉ cũ. Tất cả 151 URL trả 200.

## 1. Câu chị hỏi

| Hạng mục | Kết quả |
|---|---|
| Năm 2026 trên Title / H1 | **0 trang** còn «2026» trên title hoặc H1. Còn 3 bài có «2026» **trong slug** (giữ, vì đổi slug phải 301): `/cua-can-beach-phu-quoc-2026/`, `/snorkeling-tour-options-prices-2026/`, `/sao-beach-phu-quoc-2026/` |
| 10 trang canonical về .com/en | **10/10 đúng** — canonical trỏ đúng URL .com/en tương ứng, trang đích 200, đã loại khỏi sitemap .vn |
| Link nội bộ hỏng | **0** |
| http (không https) / www | http và www đều chuyển về https://rootytrip.vn/ ; trang không tồn tại trả 404 đúng |

## 2. Lỗi onpage / technical còn lại

| # | Mức | Lỗi | Trang | Đề xuất |
|---|---|---|---|---|
| 1 | 🔴 Cao | **Điểm sao tự chấm**: schema ItemList của 9 trang danh mục gắn Product + AggregateRating 5/5 (1 đánh giá) + Review do «Rooty Trip» viết — saswp tự sinh | /snorkeling-tour/, /combo-tour/ (+ 4 sao, 5 sao), /tickets/sunworld-ticket/, /tickets/vinpearl-ticket/, /snorkeling-tour/snorkeling-trip/, /sightseeing-tour/, /private-tour/ | Tắt rating/review mặc định của saswp cho danh mục sản phẩm (hoặc bỏ ItemList Product). Vi phạm chính sách review snippet + luật 21/11 |
| 2 | 🟡 Vừa | Trang **noindex vẫn nằm trong sitemap** | /account/, /cart/, /checkout/ (page-sitemap.xml) | Loại khỏi sitemap (Rank Math Exclude Posts) |
| 3 | 🟡 Vừa | Email cũ **vn@rootytrip.com** | /privacy-policy/ | Đổi sang cskh@rootytrip.com (luật 30/11) |
| 4 | 🟡 Vừa | Địa chỉ cũ «Kien Giang» trong thân bài (ngoài dòng giấy phép ở chân trang) | best-romantic-restaurants (12 chỗ), best-cafes (8), motorbike-rental (3), phu-quoc-travel-guide (2), massage (2), ridgeback-dog (2), ham-ninh, italian-restaurants, nam-du, contact-us (1 mỗi trang) | Đổi sang «Phu Quoc Special Zone, An Giang» (chị đã duyệt cách làm ở .com 08/12) |
| 5 | 🟢 Thấp | Meta description quá ngắn | /contact-us/ (19 ký tự), /rooty-trip/ (22) | Viết lại 140–155 ký tự |
| 6 | 🟢 Thấp | Ảnh thiếu alt: 186/4.811 | Chủ yếu 6 trang combo 3N2Đ/4N3Đ (22–23 ảnh/trang), trang chủ 12, du thuyền 11 | Điền alt theo tên ảnh/điểm đến |
| 7 | 🟢 Thấp | Title /tour/ 67 ký tự (hơi dài) | /tour/ | Chấp nhận được; rút gọn nếu muốn |
| 8 | 🟢 Thấp | Không có hreflang (web chỉ tiếng Anh) | toàn site | Không cần sửa |

## 3. Đang giữ nguyên trạng theo thỏa thuận

| Hạng mục | Lý do / ai chốt |
|---|---|
| Giá WooCommerce = 0 USD ở 36 tour | Chị chốt giữ để không ảnh hưởng luồng thanh toán; giá hiển thị lấy trường theme |
| Không ghi năm 2026/2027 trên title | Chị chốt 09/12 (tránh «đổi năm giả») |
| Dòng «Business Registration … issued by the Kien Giang Department» ở chân trang | Cơ quan đã cấp — giữ (chị chốt 04/12) |
| SĐT .vn (+84) 915 708 328 (khác hotline .com) | Chị chốt 04/12 |
| 10 tour canonical về .com/en vẫn mở (không xoá, không 301) | Chị chọn «Canonical 10 cặp» 09/12; đã loại khỏi sitemap |
| 18 tour trùng < 10% (combo, vé) không viết lại | Không trùng đáng kể |
| 3 tour ngưng chạy (half-day, coral, sunset) vẫn giữ trang | Chị muốn giữ đón tìm kiếm; bài hướng sang tour đang chạy |
| Không gắn aggregateRating cho trang tour | 0 đánh giá thật (chị đồng ý bỏ khỏi brief) |
| Schema Product chưa cài cho trang tour | Chờ điền giá thật vào WooCommerce |
| Private chỉ ở 5 tour | Chị chốt 09/12 |
| 3 slug có «2026» | Đổi slug cần 301 — chưa làm |
| 4 bài chợ đêm .vn (đính chính mốc 31/12/2025) | Chị chốt chỉ làm .com — để «Bỏ qua» |
| Lỗi giá chưa sửa: dòng «Older person $0» (cần sửa theme), gia_km $40 tour du thuyền, vé Cầu Hôn trong Sunset Town tickets, 13 tour chưa có giá | Chờ chị quyết |

## 4. Đã sửa (09/12/2026, chị Hân duyệt «Sửa hết 1–5») — 13 phép kiểm đạt, đã ghi Nhật ký .vn
1. **Sao tự chấm:** saswp → General → tắt «Default Review» và tắt schema danh sách sản phẩm cho trang danh mục WooCommerce. 9 trang danh mục: AggregateRating 0, Review 0, Product (giá 0) 0.
2. **Sitemap:** /account/, /cart/, /checkout/ ra khỏi page-sitemap (Exclude Posts thêm 11, 9, 10) — page-sitemap còn 7 URL.
3. **Privacy:** vn@rootytrip.com → cskh@rootytrip.com.
4. **Địa chỉ Kien Giang:** đổi ở 7 trang (12 + 8 + 3 + 2 + 1 địa chỉ, câu về tỉnh ở bài Ridgeback, địa chỉ bản đồ trang Contact). Giữ: «Kien Giang Biosphere Reserve» (tên UNESCO), câu bài Hàm Ninh đã nói đúng, bài Nam Du (Kiên Hải — chưa rõ đơn vị mới, `[CẦN KIỂM CHỨNG]`), dòng giấy phép chân trang.
5. **Meta:** Contact 19 → 154 ký tự, About 22 → 145 ký tự.
Còn lại (mức thấp, chưa sửa): 186 ảnh thiếu alt, title /tour/ 67 ký tự.
