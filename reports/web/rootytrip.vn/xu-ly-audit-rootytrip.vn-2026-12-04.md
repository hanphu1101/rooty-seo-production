# Xử lý danh sách lỗi SEO Audit — rootytrip.vn — 04/12/2026

Nguồn: bảng **Audit** của rootytrip.vn trong app SEO (Base `Y6WQbkfEZaqGHrsbiv1lkf28gnh`, 19 mục). Các mục lấy từ crawl ngày 17/11/2026 (`crawl-rootytrip.vn-2026-11-17.csv`) và đợt quét blog ngày 17/11/2026. Mỗi URL đều được mở lại trên trang thật ngày 04/12/2026 trước khi kết luận.

Bối cảnh web: tiếng Anh ở thư mục gốc, theme Porto + WPBakery, plugin SEO là Rank Math, cache là LiteSpeed (đã xoá cache sau khi sửa). Nút «VI» trên menu đang là `href="#"`, nghĩa là chưa có bản tiếng Việt, nên rootytrip.vn hiện **chưa có cơ chế đa ngôn ngữ** nào gây lỗi.

**Tóm lại:** Nhóm 1 đã sửa xong 21 trang và ghi 21 dòng Nhật ký có Phép kiểm. Chạy thử Phép kiểm trên trang thật: đạt 21/21. Phần lớn số liệu lớn của Nhóm 3 là báo ảo: crawl bị kẹt trong URL lọc tour (`?filter_month=`, `?query_type_month=`, `?gridcookie=`).

---

## Nhóm 1 — đã sửa trên web

| # | Mục Audit | URL | Đã làm | Kết quả kiểm 04/12 |
|---|---|---|---|---|
| 1 | Link trỏ vào redirect | 14 bài (bảng dưới) | Đổi 17 link sang URL đích. Gỡ 2 link sẽ thành link tự thân (giữ chữ). Link có `#mục` cũ thì bỏ phần `#`, vì trang đích không còn mục đó. | Không còn link redirect trong thân bài |
| 1 | Link trỏ vào redirect | `/tour/page/1/`, `/snorkeling-tour/page/1/` (+ 4 biến thể `?gridcookie=list`, `?query_type_month=or`) | **Không sửa.** Đây là nút «‹ Trước» và số «1» của phân trang WooCommerce/Porto, do hệ thống tự sinh ra `/page/1/`. WordPress tự 301 về trang danh mục. | **Đề nghị chị bỏ qua.** Nếu muốn sạch hẳn thì sửa theme bằng bộ lọc `paginate_links` (bỏ `/page/1/`). Việc này là sửa code, cần chị duyệt riêng. |
| 2 | H1 ≠ 1 | `/` (trang chủ, 0 H1) | Dòng «Discover Phu Quoc» ở slide đầu banner (khối Porto Builder #46) đổi h3 → `<h1 class="rooty-banner-h1">`, kèm CSS giữ nguyên cỡ chữ 50px / 22px / 20px. | 1 H1. Đã chụp màn hình, giao diện không đổi. |
| 2 | H1 ≠ 1 | `/coral-reef-cleanup/` (9 H1) | 8 thẻ H1 trong thân bài (post 2761) đổi thành H2 | 1 H1 (tiêu đề bài) |
| 2 | H1 ≠ 1 | `/wp-content/uploads/2025/06/phu-quoc-map.bmp` | **Nhiễu:** đây là file ảnh, crawl tính nhầm thành trang. Link tới file nằm ở `/phu-quoc-travel-guide/` (ảnh bọc link). | Bỏ qua |
| 3 | Thiếu meta | `/author/adminmpr/` | Rank Math (meta người dùng): «Phu Quoc travel guides by Rooty Trip, a local tour operator on the island: beaches, islands, snorkeling spots, attraction tickets and practical tips.» (149 ký tự) | Có meta |
| 3 | Thiếu meta | `/author/mypager/` | «Posts by the Rooty Trip Team in Phu Quoc: tour updates, travel news and on-the-ground tips for snorkeling, island hopping and sightseeing on the island.» (152 ký tự) | Có meta |
| 3 | Thiếu meta | file `.bmp` ở trên | Nhiễu | Bỏ qua |
| 4 | Phân trang trùng title | `/blog/page/N/` (page 16) | Title Rank Math: `Phu Quoc Travel Guide & Tips %page%` | Trang 2: «Phu Quoc Travel Guide & Tips - Page 2 of 9». Trang 1 giữ nguyên. |
| 4 | Phân trang trùng title | `/destinations/page/N/` (chuyên mục 1) | `Phu Quoc Destinations - Top Places to Visit %page% \| Rooty Trip` | «… - Page 2 of 4 \| Rooty Trip» |
| 4 | Phân trang trùng title | `/experiences/page/N/` (chuyên mục 29) | `Best Experiences in Phu Quoc for Travelers %page% \| Rooty Trip` | «… - Page 2 of 6 \| Rooty Trip» |

**Khác với lệnh giao:** lệnh ghi biến «– Trang %page%», nhưng em dùng `%page%` của Rank Math. Biến này tự in «- Page 2 of 9» và để trống ở trang 1. Nếu ghi «– Trang %page%» thì web tiếng Anh sẽ hiện «– Trang - Page 2 of 9», và trang 1 dư chữ «– Trang».

Link đã đổi (sửa qua REST, WordPress tự lưu bản sửa đổi nên khôi phục được từng bài):

| Bài | Link cũ (301) → link mới |
|---|---|
| `/beaches-of-phu-quoc/` | `sao-beach-phu-quoc/#…` → `sao-beach-phu-quoc-2026/`; `best-time-to-visit-long-beach-phu-quoc/#…` → `long-beach-phu-quoc/` |
| `/best-snorkeling-in-phu-quoc/` | `vung-bau-beach` (thiếu /) → `vung-bau-beach/` |
| `/ham-rong-cape-phu-quoc/`, `/may-rut-island/`, `/ong-lang-beach-phu-quoc/`, `/starfish-beach-phu-quoc/`, `/phu-quoc-prison-history-museum/` | `sao-beach-phu-quoc/` → `sao-beach-phu-quoc-2026/` |
| `/khem-beach-phu-quoc/`, `/things-to-do-in-phu-quoc/` | `sao-beach-phu-quoc/` → `sao-beach-phu-quoc-2026/`; `best-time-to-visit-long-beach-phu-quoc/` → `long-beach-phu-quoc/` |
| `/vung-bau-beach/` | `travel-tips-for-visiting-cua-can-beach-phu-quoc/` → `cua-can-beach-phu-quoc-2026/`; `sao-beach-phu-quoc/` → `sao-beach-phu-quoc-2026/` |
| `/reef-safe-sunscreen-for-snorkeling/`, `/snorkeling-tips-for-non-swimmers/` | `why-choose-snorkeling-in-phu-quoc/` → `snorkeling-in-phu-quoc/` |
| `/hon-thom-island-phu-quoc/` | gỡ link `hon-thom-island-phu-quoc-2026/`, vì sau 301 nó trỏ về chính bài |
| `/sao-beach-phu-quoc-2026/` | gỡ link `sao-beach-phu-quoc/`, vì sau 301 nó trỏ về chính bài |

Ngoài ra, khối «Related posts» trong bản cache cũ của LiteSpeed vẫn còn link `hon-thom-island-phu-quoc-2026/` (slug cũ). Đã xoá toàn bộ LSCache; sau khi xoá, trang không còn link này.

⚠ **Tác dụng phụ:** sửa link làm ngày «Sửa lần cuối» (dateModified) của 14 bài thành 04/12/2026, trong đó có 4 bài thuộc nhóm «Đổi năm giả» (starfish, ong-lang, sao-beach-2026, best-snorkeling). Nội dung không đổi ngoài link.

**Lưu ý khác:** Base rootytrip.vn thiếu 8 cột của bảng Nhật ký thay đổi (Phép kiểm, Thanh tra, Nhấp/Vị trí tuần 1–2…). Em đã thêm đúng 8 cột đó, giống nút «Khởi tạo bảng Lark» nhưng chỉ cho bảng này.

---

## Nhóm 2 — chị duyệt, chưa sửa

### 5. Tác giả (96 bài)

**Nguyên nhân (đã kiểm):**
- 96/97 bài blog đứng tên user 2 **adminmpr**, tên hiển thị «Rooty Trip». Bài còn lại thuộc user 1 **mypager** «Rooty Trip Team». Cả hai đều là tài khoản quản trị, không phải người thật.
- Schema bài (plugin Structured Data/saswp) khai `author: {"@type":"Person","name":"Rooty Trip","url":"/author/adminmpr/"}`, ảnh là Gravatar mặc định, `sameAs` rỗng. Tức là khai **tên công ty như một người**, nên Google không xác minh được.
- `/author/adminmpr/` là trang tác giả mặc định của theme: title «Rooty Trip - Rooty Trip» (tên trùng tên site), H1 «Author - Rooty Trip», không có giới thiệu, 8 trang phân trang. Trang này đang **index**.
- Chưa có trang hồ sơ tác giả nào trên rootytrip.vn. Các trang hiện có: about `/rooty-trip/`, contact, policy…
- 4 user còn lại là khách WooCommerce (customer), không có bài, nên không có trang tác giả.

**Đề xuất chuẩn hoá** (theo cách rootytrip.com đã làm ngày 04/12):

| Bước | Việc | Ghi chú |
|---|---|---|
| A | Tác giả chung = **tổ chức Rooty Trip**: đổi schema `author` thành `Organization`, `url` trỏ về `/rooty-trip/` (hoặc một trang «Rooty Trip editorial team» tiếng Anh mới) | Không khai Person cho tên công ty |
| B | 301 `/author/adminmpr/*` và `/author/mypager/*` → trang ở bước A (Rank Math Redirections, «Starts With», gồm cả `/page/N/`) | Hoặc đặt noindex trang tác giả nếu chưa muốn 301 |
| C | Bài có kinh nghiệm thật của HDV (Lâm Thành Nguyên / Ngô Trung Liêm) thì tạo hồ sơ HDV tiếng Anh trên rootytrip.vn (chép từ `/en/tour-guide-lam-thanh-nguyen/` của .com) và chuyển tác giả cho đúng bài | Chỉ khi có câu trả lời phiếu thật (luật 01/12) |
| D | Gộp user mypager vào adminmpr (chuyển 1 bài), không xoá user | Xoá user là thao tác không hoàn tác, cần chị duyệt |

### 6. Trùng title (12 nhóm) và trùng từ khoá (1)

**Trùng title — cả 12 nhóm đều do hệ thống, đề nghị bỏ qua:**

| Nhóm | URL | Nguyên nhân |
|---|---|---|
| Account - Rooty Trip | `/account/`, `/account/lost-password/` | Trang tài khoản WooCommerce, cả hai đã noindex |
| 11 trang danh mục tour/vé | `/tour/`, `/snorkeling-tour/`, `/snorkeling-tour/snorkeling-trip/`, `/snorkeling-tour/sightseeing-tour/`, `/snorkeling-tour/private-tour/`, `/combo-tour/`, `/combo-tour/4-star-combo-combo-4-sao/`, `/combo-tour/5-star-combo-combo-5-sao/`, `/tickets/`, `/tickets/sunworld-ticket/`, `/tickets/vinpearl-ticket/` | Trùng với chính nó kèm tham số lọc `?filter_month=`, `?query_type_month=`, `?gridcookie=list`. Các URL có tham số đều có canonical về URL sạch, nên không phải lỗi. |

Cần sửa riêng (không phải trùng): title `/tour/` là «Tour - Rooty Trip» (title mặc định của trang Shop). Nên đặt title thật, ví dụ «Phu Quoc Tours & Activities – Book Online | Rooty Trip». Chờ chị duyệt câu chữ.

**Trùng từ khoá (cannibalization):**

| Máy báo | Kết luận |
|---|---|
| `/things-to-do-in-phu-quoc/` ↔ `/romantic-things-to-do-in-phu-quoc/` (slug giống nhau) | **Không phải trùng:** một bài cho khách lần đầu, một bài cho cặp đôi. Dữ liệu GSC cũng không cho thấy hai bài tranh nhau. |

Trùng thật theo GSC (bảng «Xung đột từ khoá» của rootytrip.vn), xếp theo mức đáng xử lý:

| Từ khoá | Các URL đang tranh | Đề xuất |
|---|---|---|
| phu quoc snorkeling / best snorkeling in phu quoc / snorkeling in phu quoc | `/best-snorkeling-in-phu-quoc/` ↔ `/snorkeling-in-phu-quoc/` (+ `/snorkeling-vs-scuba-diving-in-phu-quoc/`, `/snorkeling-safety-tips-phu-quoc/`) | Chia vai: «best snorkeling» = điểm lặn; «snorkeling in phu quoc» = trụ (tour, mùa, giá). Hai bài link chéo nhau bằng anchor riêng. Cân nhắc gộp nếu sau 4 tuần vẫn đổi chỗ cho nhau. |
| honeymoon / romantic resort phu quoc | `/phu-quoc-honeymoon/`, `/top-5-star-resorts-in-phu-quoc-for-honeymoon/`, `/romantic-things-to-do-in-phu-quoc/` | Giữ `/phu-quoc-honeymoon/` làm trụ, hai bài kia link về |
| best time to visit phu quoc | `/which-month-is-best-to-visit-phu-quoc/` (vị trí ~79) ↔ `/how-many-days-to-spend-in-phu-quoc/` (vị trí ~3) | Bài «how many days» đang thắng, nên làm rõ bài «which month» theo ý định «best time» |
| rooty trip (thương hiệu) | `/`, `/tour/`, `/rooty-trip/` | Bình thường với từ khoá thương hiệu, bỏ qua |
| snorkeling tour yachtphuquoc.com | `/snorkeling-tour/`, `/snorkeling-tour/snorkeling-trip/` | Truy vấn tên miền khác, bỏ qua |

### 7. Đổi năm giả (10 bài)

**Hiện trạng 04/12:** title cả 10 bài **đã bỏ năm 2026**. Bài được sửa ngày 03/12/2026 bằng tài khoản Rooty Trip (theo bản sửa đổi WP), không có dòng Nhật ký nào. Phần còn lại:

| URL | Đăng | Title hiện tại | Còn vấn đề |
|---|---|---|---|
| `/starfish-beach-phu-quoc/` | 29/09/2025 | Starfish Beach Phu Quoc: Travel Guide & Best Time to Visit | Hết |
| `/sunset-town-phu-quoc/` | 25/06/2025 | Sunset Town Phu Quoc: Attractions, Shows & Tickets | Hết |
| `/snorkeling-in-phu-quoc/` | 27/05/2025 | Snorkeling in Phu Quoc: Best Spots, Tours & Tips | Hết |
| `/snorkeling-tour-options-prices-2026/` | 15/05/2025 | Phu Quoc Snorkeling Tour Options & Latest Prices | **Slug còn «2026».** Đề xuất giữ slug (đổi slug phải 301 và mất tín hiệu), nhưng bảng giá trong bài phải cập nhật thật mỗi ~30 ngày, ghi mốc tháng. |
| `/best-snorkeling-in-phu-quoc/` | 24/04/2025 | 7 Best Snorkeling Spots in Phu Quoc for Coral Reefs | Hết. Ngày sửa 04/12 do em sửa link (xem Nhóm 1). |
| `/ong-lang-beach-phu-quoc/` | 09/04/2025 | Ong Lang Beach Phu Quoc: Resorts, Dining & Sunset | Hết |
| `/bai-dai-beach-phu-quoc/` | 29/03/2025 | Bai Dai Beach Phu Quoc: Guide, Resorts & Attractions | Hết |
| `/sao-beach-phu-quoc-2026/` | 20/03/2025 | Sao Beach Phu Quoc (Bai Sao): Complete Beach Guide | **Slug còn «2026»** (URL cũ `/sao-beach-phu-quoc/` đang 301 về đây). Giữ nguyên, không đổi slug thêm lần nữa. |
| `/hon-mot-island-phu-quoc/` | 22/02/2025 | Hon Mot Island Phu Quoc: Access & Honest Review | Hết |
| `/mong-tay-island/` | 06/02/2025 | Hon Mong Tay (Fingernail Island) Phu Quoc Guide | Hết |

Phát hiện thêm: `/reef-safe-sunscreen-for-snorkeling/` có title «Best Reef-Safe Sunscreen for Snorkeling in **2025** | Eco Guide» → năm đã cũ. Nên bỏ năm.

### 8. Lạc chủ đề (5), Thương mại (2), Đa ngôn ngữ (4)

| Loại | URL | Nguyên nhân cụ thể | Đề xuất |
|---|---|---|---|
| Lạc chủ đề | `/can-starfish-be-eaten/` | Câu hỏi sinh học chung («sao biển ăn được không»), 930 từ, chỉ 9 lần nhắc Phu Quoc | Gộp thành một mục FAQ trong `/starfish-beach-phu-quoc/` rồi 301, hoặc giữ nhưng đặt bối cảnh Rạch Vẹm |
| Lạc chủ đề | `/essential-snorkeling-gear-checklist/` | Checklist đồ lặn chung, 897 từ, nhắc Phu Quoc 2 lần | Bản địa hoá: tour Rooty có sẵn những gì, cần mang thêm gì khi lặn ở Phú Quốc. Hoặc gộp vào bài tips. |
| Lạc chủ đề | `/reef-safe-sunscreen-for-snorkeling/` | Kem chống nắng chung, nhắc Phu Quoc 5 lần, title ghi «2025» | Bản địa hoá (rạn san hô An Thới, quy định trên tour) và bỏ năm |
| Lạc chủ đề | `/snorkeling-tips-for-non-swimmers/` | Mẹo lặn chung, 742 từ. Slug ghi «non-swimmers» nhưng title ghi «Beginners». Trùng ý với `/snorkeling-safety-tips-phu-quoc/`. | Gộp vào `/snorkeling-safety-tips-phu-quoc/` rồi 301 |
| Lạc chủ đề | `/beautiful-check-in-spots-in-nam-du/` | Nam Du là quần đảo khác (huyện Kiên Hải), không thuộc Phú Quốc. Web không bán sản phẩm Nam Du nào (đã kiểm 36 sản phẩm). | Noindex hoặc xoá kèm 301 về trang đảo gần nghĩa. Bài dài 2.579 từ nên chị quyết. |
| Thương mại | `/sunset-town-phu-quoc/` | 3 link sản phẩm / 1.341 từ (2,2/1.000), 0 câu kêu gọi đặt. Chỉ vừa qua ngưỡng 2/1.000 của máy. | **Không phải lỗi**, bỏ qua |
| Thương mại | `/snorkeling-tour-options-prices-2026/` | Hiện 5 link sản phẩm / 1.247 từ. Bài có ý định so sánh giá tour nên link sản phẩm là đúng ý định. | **Không phải lỗi**, bỏ qua |
| Đa ngôn ngữ | `/phu-quoc-cano-tours-officially-resume-from-july-23/` | **Không phải lỗi ngôn ngữ:** máy gắn nhãn vì bài < 350 từ. Đây là tin ngắn 204 từ (22/07/2026). | Giữ làm tin, hoặc noindex khi tin hết thời sự |
| Đa ngôn ngữ | `/hon-thom-cable-car-maintenance/` | Thông báo bảo trì 23–27/03/2026, đã hết hạn, 290 từ | 301 về `/cable-car-in-phu-quoc/`, hoặc noindex |
| Đa ngôn ngữ | `/notice-phu-quoc-night-market-officially-closed/` | Tin chợ đêm đóng cửa từ 31/12/2025, 349 từ. Đây là trang duy nhất về chợ đêm trên web. | Viết thành bài «Phu Quoc night market — closed, where to go instead» (cần nguồn) |
| Đa ngôn ngữ | `/new-years-greetings-from-rooty-trip-phu-quoc/` | Lời chúc Tết 220 từ, không có giá trị tìm kiếm | Noindex |

---

## Nhóm 3 — kiểm tra và lọc nhiễu

### 9. 15 trang có ≤ 1 link nội bộ trỏ vào

**Cả 15 đều là nhiễu**, không có trang quan trọng nào:

| URL | Vì sao bỏ qua |
|---|---|
| 11 URL `…/?gridcookie=list` (`/tour/`, `/snorkeling-tour/` + 3 danh mục con, `/combo-tour/` + 2, `/tickets/` + 2) | Tham số đổi kiểu hiển thị lưới/danh sách; canonical về URL sạch. URL sạch có link từ menu trên mọi trang. |
| `/account/lost-password/` | Trang hệ thống WooCommerce, noindex |
| `/author/adminmpr/page/4/`, `/page/6/` | Phân trang tác giả (xử lý theo mục 5) |
| `/wp-content/uploads/2025/06/phu-quoc-map.bmp` | File ảnh |

Trong 152 URL sitemap mà crawl tới được, không URL nào có ≤ 3 link trỏ vào. 3 URL sitemap crawl không tới:

| Trang | Vấn đề | Đề xuất bài nguồn chèn link (số GSC lấy từ bảng Trang đích) |
|---|---|---|
| `/phu-quoc-map/` (index, có trong sitemap) | **0 link nội bộ**, trang mồ côi. `/phu-quoc-travel-guide/` đang link tới file `phu-quoc-map.bmp` thay vì tới trang này. | 1) `/phu-quoc-travel-guide/`: đổi link ảnh `.bmp` thành link `/phu-quoc-map/`. 2) `/how-many-days-to-spend-in-phu-quoc/` (1.783 hiển thị, 5 nhấp). 3) `/things-to-do-in-phu-quoc/` |
| `/cart/`, `/checkout/` | Có trong sitemap trang dù noindex (cart) / 302 (checkout) | Loại khỏi sitemap Rank Math (Sitemap → Pages → Exclude) |

### 10. 895 trang sâu hơn 3 click

**Nguyên nhân chính: bẫy URL lọc.** Gồm 886 URL có tham số lọc tour (`filter_month`, `query_type_month`, `gridcookie`) và 9 trang phân trang. **Không có trang nội dung nào sâu > 3 click:** cả 155 URL trong sitemap có độ sâu 0–3 (1 · 44 · 55 · 52). Crawl dừng ở giới hạn 1.200 URL vì bộ lọc tháng sinh ra vô số tổ hợp (ví dụ `?query_type_month=or&filter_month=july,june`).

Đề xuất rút ngắn (giảm bẫy crawl, không đổi cấu trúc):
1. Thêm `rel="nofollow"` cho link bộ lọc tháng và nút lưới/danh sách (widget lọc WooCommerce), **hoặc** chặn trong robots.txt: `Disallow: /*?*filter_month=`, `Disallow: /*?*query_type_month=`, `Disallow: /*?*gridcookie=`. Canonical đã đúng nên chặn không mất trang nào.
2. Lần crawl sau trong app: loại tham số này (hoặc tăng `--max-pages` lớn hơn số URL sitemap) để số liệu Audit không bị đội lên.

### 11. Kiểm báo cáo ảo

| Mục | Kết luận | Chi tiết |
|---|---|---|
| 1.004 trang canonical trỏ sang URL khác | **Ảo 100% — do tham số** | Cả 1.004 URL đều có query string (bộ lọc tháng, lưới/danh sách); canonical về URL sạch là đúng. Không có URL nào do phân trang hay bản dịch (web chưa có bản dịch). |
| 855 trang mỏng < 300 từ | **Không sót bài blog nào** | Bỏ URL tham số và phân trang thì còn 13 URL: 8 trang danh mục sản phẩm (`/combo-tour/4-star…` 185 từ, `/5-star…` 157, `/snorkeling-tour/private-tour/` 217, `/sightseeing-tour/` 262, `/snorkeling-trip/` 287, `/tickets/` 190, `/sunworld-ticket/` 156, `/vinpearl-ticket/` 167), `/contact-us/` 98, `/account/`, `/account/lost-password/`, `/author/mypager/` 94 và file `.bmp`. Bài blog ngắn nhất là các tin ngắn ở mục 8 (204–349 từ theo REST; trên crawl > 300 từ vì tính cả menu). Đề xuất: viết đoạn giới thiệu 150–250 từ cho 8 trang danh mục (làm sau, không gấp). |
| 2 trang noindex | **Đúng chủ đích** | `/account/`, `/account/lost-password/` là trang hệ thống WooCommerce |

---

## Danh sách đề nghị chị đánh «Bỏ qua» trong bảng Audit

- Link nội bộ trỏ vào redirect: 6 URL `/page/1/` (phân trang theme). 6 link trong thân bài đã sửa xong.
- H1 / Thiếu meta: file `phu-quoc-map.bmp`.
- Canonical trỏ sang URL khác (1.004), Trang sâu > 3 click (895), Trang ≤ 1 link (15), Title trùng (12), Trang noindex (2): đều do tham số lọc, phân trang hoặc trang WooCommerce.
- Trang mỏng (855): trừ 8 trang danh mục sản phẩm nếu chị muốn bổ sung nội dung.
- Thương mại (2), Trùng từ khoá máy báo (1).

## Việc chờ chị quyết

1. Chuẩn hoá tác giả theo bảng A–D (mục 5).
2. Title trang `/tour/`.
3. Bài lạc chủ đề / tin ngắn: gộp + 301 hay noindex (mục 8).
4. Chặn tham số lọc (robots.txt hoặc nofollow), sửa link `/page/1/` của theme, loại cart/checkout khỏi sitemap.
5. Gắn link cho trang mồ côi `/phu-quoc-map/`.
6. Trang chủ bản «VI» đang là `#`: ẩn nút hoặc trỏ sang rootytrip.com.
