# Phương án xử lý Audit rootytrip.vn — bộ code, cấu hình, nội dung (04/12/2026)

Đầu vào: `loi-audit-rootytrip.vn-2026-12-04.csv` (4.075 dòng, 19 nhóm), crawl 17/11/2026. Đã đối chiếu từng mục với **trang thật ngày 04/12/2026**.
Đi kèm báo cáo xử lý cùng ngày: `xu-ly-audit-rootytrip.vn-2026-12-04.md` (Nhóm 1 đã sửa trên web, có Phép kiểm trong Nhật ký).

> Trạng thái «Mới» trong CSV đã cũ: H1 (2 trang), meta tác giả, title phân trang và link redirect **đã sửa trên web sáng 04/12** (Phép kiểm đạt 21/21). Nhóm 404 cũng đã có người sửa link trong bài sau ngày crawl (xem A3).

---

## 0. Tách dữ liệu 3 nhóm lớn

| Nhóm | Tổng | URL tham số (`?filter_*`, `?query_type_*`, `?gridcookie=`) | Phân trang | File / tài khoản | **URL thật** |
|---|---|---|---|---|---|
| Title trùng | 1.020 | 1.004 | 3 | — | 13 |
| Trang mỏng < 300 từ | 855 | 842 | — | 2 (`.bmp`, `/author/mypager/`) | 11 |
| Sâu > 3 click | 895 | 886 | 9 | — | **0** |

**Title trùng — 13 URL thật, chỉ 2 cặp trùng thật:**

| Title | URL thật | Xử lý |
|---|---|---|
| Tour - Rooty Trip | `/tour/`, `/tour/page/2/`, `/tour/page/3/` | **Sửa:** viết title riêng cho `/tour/` + thêm `%page%` vào title lưu trữ sản phẩm (A5) |
| Phu Quoc Snorkeling Tours: Coral & Islands | `/snorkeling-tour/`, `/snorkeling-tour/page/2/` | **Sửa:** thêm `%page%` vào title danh mục sản phẩm (A5) |
| Account - Rooty Trip | `/account/`, `/account/lost-password/` | Bỏ qua — trang tài khoản, đang noindex |
| 10 title còn lại (`/combo-tour/…`, `/snorkeling-tour/private-tour/`, `/tickets/…`) | mỗi title 1 URL thật | Chỉ trùng với bản `?gridcookie=list` / `?filter_…` của chính nó → hết khi chặn tham số (A2). Không sửa tay. |

**Trang mỏng — 11 URL thật:**
- 8 trang danh mục sản phẩm cần thêm đoạn giới thiệu 150–250 từ (không gấp): `/combo-tour/4-star-combo-combo-4-sao/` (185 từ), `/combo-tour/5-star-combo-combo-5-sao/` (157), `/snorkeling-tour/private-tour/` (217), `/snorkeling-tour/sightseeing-tour/` (262), `/snorkeling-tour/snorkeling-trip/` (287), `/tickets/` (190), `/tickets/sunworld-ticket/` (156), `/tickets/vinpearl-ticket/` (167).
- `/contact-us/` (98 từ): trang liên hệ, ngắn là bình thường → Bỏ qua.
- `/account/`, `/account/lost-password/`: hệ thống → Bỏ qua.
- Không có bài blog nào trong 855 trang mỏng.

**Sâu > 3 click:** 886 URL tham số + 9 trang phân trang. Mọi URL trong sitemap đều ≤ 3 click → **báo ảo, Bỏ qua cả nhóm.**

**Canonical trỏ sang URL khác (1.004):** 100 % là URL tham số có canonical về URL sạch. Đây là cấu hình **đúng**, không phải lỗi → Bỏ qua. Chặn crawl (A2) chỉ để bot đỡ tốn lượt crawl.

**Trang đang noindex (2):** `/account/`, `/account/lost-password/` — trang tài khoản WooCommerce, noindex là đúng → Bỏ qua.

**≤ 1 link nội bộ trỏ vào (15):** 11 URL `?gridcookie=list`, 2 trang `/author/adminmpr/page/N/`, `/account/lost-password/`, file `.bmp` → **không có trang quan trọng nào**, không cần sơ đồ link. Trang mồ côi thật duy nhất tìm được ngoài danh sách: `/phu-quoc-map/` (xem A4).

---

## A. Kỹ thuật

### A1. Tác giả → Organization «Rooty Trip» (96 bài)

**Hiện trạng (đã kiểm):** schema bài viết do plugin **Schema & Structured Data for WP (saswp)** in ra, không phải Rank Math (trang chỉ có 1 khối `saswp-schema-markup-output`). Mỗi bài có:
```json
"author": {"@type": "Person", "name": "Rooty Trip", "url": "https://rootytrip.vn/author/adminmpr/", "image": {…gravatar…}}
"publisher": {"@type": "Organization", "name": "Rooty Trip Phu Quoc Travel", "url": "https://rootytrip.vn", "logo": {…}}
```

**Snippet** (WPCode → PHP snippet, chạy «Run everywhere»; hoặc `functions.php` của child theme). Dùng đúng filter có trong mã nguồn saswp (`output/output.php`):

```php
/**
 * rootytrip.vn: tác giả bài viết là tổ chức Rooty Trip, không phải Person.
 * Filter của plugin saswp, chạy sau khi plugin dựng xong schema bài.
 */
function rooty_vn_author_organization( $input ) {
    if ( is_array( $input ) && isset( $input['author'] ) ) {
        $input['author'] = array(
            '@type' => 'Organization',
            'name'  => 'Rooty Trip',
            'url'   => 'https://rootytrip.vn/',
        );
    }
    return $input;
}
add_filter( 'saswp_modify_article_final_schema_output', 'rooty_vn_author_organization' );
add_filter( 'saswp_modify_blogposting_final_schema_output', 'rooty_vn_author_organization' );
add_filter( 'saswp_modify_news_article_final_schema_output', 'rooty_vn_author_organization' );
```

Nên đồng bộ tên luôn: `publisher.name` đang là «Rooty Trip Phu Quoc Travel». Đổi trong **saswp → Settings → Company Info → Organization Name** thành «Rooty Trip» để author và publisher cùng một tên.

**Phép kiểm** (ghi Nhật ký sau khi bật, xoá cache LiteSpeed trước):
```
CÓ: "author":{"@type":"Organization","name":"Rooty Trip"
KHÔNG: "author":{"@type":"Person"
```
URL kiểm: `https://rootytrip.vn/can-starfish-be-eaten/`. Kiểm thêm bằng validator.schema.org.

**Trang `/author/` → noindex:**
1. Rank Math → Titles & Meta → **Authors** → bật «Author Robots Meta» → chọn **No Index**.
2. **Bỏ dòng `Disallow: /author/` trong robots.txt** (A2). Lý do: robots.txt chặn thì Google không đọc được thẻ noindex, URL cũ vẫn có thể nằm trong chỉ mục dạng «Đã lập chỉ mục dù bị chặn».
3. Gộp bài của user `mypager` (1 bài) sang user `adminmpr`: là sửa tác giả bài trên web → **chờ chị duyệt** rồi mới làm.

Phép kiểm: `https://rootytrip.vn/author/adminmpr/` → `CÓ: <meta name="robots" content="noindex`.

### A2. robots.txt — chặn tham số lọc tour

**Hiện trạng:** robots.txt **đã có** 3 dòng chặn (người khác thêm trước đó):
```
Disallow: /*?query_type_month=
Disallow: /*?filter_month=
Disallow: /*?gridcookie=
```
Vấn đề: mẫu `/*?filter_month=` chỉ khớp khi tham số **đứng đầu**. URL kiểu `/tour/?query_type_month=or&filter_month=7` vẫn khớp nhờ dòng đầu, nhưng `?orderby=…&filter_month=…` hay các bộ lọc khác (`filter_*` ngoài tháng) thì lọt.

**Bản đề xuất** (thay khối cũ):
```
# Bộ lọc WooCommerce / Porto — mọi vị trí tham số
Disallow: /*?*filter_
Disallow: /*&filter_
Disallow: /*?*query_type_
Disallow: /*&query_type_
Disallow: /*?*gridcookie=
Disallow: /*&gridcookie=
```
và **xoá** `Disallow: /author/` (lý do ở A1). Các dòng khác giữ nguyên.

Lưu ý: chặn crawl không xoá URL đã có trong chỉ mục; canonical vẫn là tín hiệu chính. Robots.txt hiện là file vật lý hay do Rank Math sinh → sửa ở chỗ đó (Rank Math → General Settings → Edit robots.txt, nếu ô bị khoá là file vật lý trên hosting).

**`rel="nofollow"` cho nút bộ lọc:** Google coi nofollow nội bộ chỉ là gợi ý, robots.txt đã đủ. Nếu vẫn muốn, snippet:
```php
// Thêm nofollow cho link của widget lọc thuộc tính WooCommerce (Filter Products by Attribute).
add_filter( 'woocommerce_layered_nav_term_html', function ( $term_html ) {
    return str_replace( '<a ', '<a rel="nofollow" ', $term_html );
} );
```
Nút «list/grid» (`?gridcookie=`) do theme Porto in ra, không có filter riêng → chỉ chặn bằng robots.txt.

Phép kiểm: `https://rootytrip.vn/robots.txt` → `CÓ: Disallow: /*?*filter_` · `KHÔNG: Disallow: /author/`.

### A3. Trang 404 còn được link tới (2 URL)

**Đã kiểm 04/12:** cả 8 bài nguồn **đã trỏ đúng** sang `/ganh-dau-cape-phu-quoc/` (200), và `/delhi-to-phu-quoc/` **không còn** link tới `/phu-quoc-tour-packages-india/`. Không còn link hỏng trong bài. Chỉ cần thêm redirect 301 để giữ backlink ngoài / URL cũ trong chỉ mục:

| URL 404 | 301 về | Lý do |
|---|---|---|
| `/ganh-dau-cape-phu-quoc-travel-guide/` | `/ganh-dau-cape-phu-quoc/` | Cùng địa danh, bài đang sống |
| `/phu-quoc-tour-packages-india/` | `/india-to-phu-quoc/` | Bài dành cho khách Ấn Độ gần nghĩa nhất (web không có trang «tour package India») |

Tạo ở **Rank Math → Redirections → Add New**: Source = đường dẫn (Exact), Type = 301.
Phép kiểm: trên Nhật ký ghi cho từng bài nguồn `KHÔNG: ganh-dau-cape-phu-quoc-travel-guide`; redirect kiểm bằng HEAD (trả 301 + Location đúng).

### A4. File `.bmp` dính lỗi H1 / meta / ≤1 link

`/wp-content/uploads/2025/06/phu-quoc-map.bmp` là **file ảnh thật** (image/bmp, 2,5 MB), không phải trang. Máy crawl coi nó là trang nên báo thiếu H1, thiếu meta → báo ảo.

Nguyên nhân gốc: bài `/phu-quoc-travel-guide/` **link thẳng vào file .bmp** thay vì trang `/phu-quoc-map/`, nên trang bản đồ thành mồ côi (0 link vào). Sửa:
1. Trong `/phu-quoc-travel-guide/`, đổi `href` từ file `.bmp` sang `https://rootytrip.vn/phu-quoc-map/`.
2. (Nên) đổi ảnh `.bmp` 2,5 MB sang WebP/JPG ở trang `/phu-quoc-map/` — BMP không nén, tải chậm.
3. Trang đính kèm (attachment page): kiểm **Rank Math → General Settings → Links → Redirect Attachments = ON** (đưa `/?attachment_id=` về bài cha). Không đặt noindex cho file ảnh (X-Robots-Tag) vì sẽ mất ảnh khỏi Google Images.

Phép kiểm (trang `/phu-quoc-travel-guide/`): `CÓ: https://rootytrip.vn/phu-quoc-map/` · `KHÔNG: phu-quoc-map.bmp"`.

### A5. Title phân trang và trang `/tour/`

- `/blog/`, `/destinations/`, `/experiences/`: **đã thêm `%page%` sáng 04/12** (Rank Math dùng `%page%`, cú pháp `%%page%%` là của Yoast). Trang 2 hiện «… - Page 2 of 9».
- Còn sót: **lưu trữ sản phẩm** (`/tour/page/2/`, `/snorkeling-tour/page/2/`). Sửa ở Rank Math → Titles & Meta → **Products** (Archive Title) và **Product categories** → thêm ` %page%` trước ` %sep% %sitename%`.
- `/tour/` đang title «Tour - Rooty Trip». Đề xuất: **«Phu Quoc Tours: Island Hopping, Snorkeling & Day Trips | Rooty Trip»** (62 ký tự). Meta: «Book Phu Quoc tours with Rooty Trip, a local operator on the island: island hopping, snorkeling, Hon Thom cable car and day trips with hotel pickup.» (147 ký tự) — chờ chị duyệt câu chữ.

### A6. H1 (3 URL) — đã xong

Trang chủ: «Discover Phu Quoc» ở banner đổi h3 → h1 (giữ nguyên giao diện). `/coral-reef-cleanup/`: 8 H1 trong thân bài → H2. File `.bmp`: xem A4. Chi tiết và Phép kiểm trong báo cáo xử lý.

Phát hiện thêm (không có trong CSV): mọi bài blog lặp tiêu đề bài thành **một thẻ H2 đầu bài** (ví dụ `/can-starfish-be-eaten/` có H1 và H2 cùng chữ). Có thể do template theme Porto. Không gây lỗi nặng, ghi lại để xem sau.

---

## B. Nội dung / On-page

Quy tắc chung: giữ nguyên slug; mọi dữ kiện mới phải có nguồn, chưa có thì ghi `[CẦN KIỂM CHỨNG]`; sửa xong ghi Nhật ký kèm Phép kiểm và đo GSC 28 ngày trước/sau.

### B1. Lạc chủ đề (5 bài)

**`/can-starfish-be-eaten/` — GIỮ, bảo vệ traffic (109 click / 59.080 lượt hiển thị)**

Hiện: title «Can You Eat Starfish? Safety & Toxicity Explained», H1 «Can Starfish Be Eaten? Safety Facts, Risks, and Toxicity Guide». Bài đã có mục «How to photograph Starfish responsibly in Phu Quoc» và «Why Rach Vem has so many Starfish», nhưng **0 link nội bộ sang bài khác và 0 link tour**.

Nguyên tắc: **không đổi phần đầu title đang ăn truy vấn** («Can you eat starfish»), chỉ thêm đuôi bối cảnh. Làm từng bước, bước sau chỉ làm khi GSC không giảm:
1. (Tuần 1, rủi ro thấp) Thêm link nội bộ, không đổi title:
   - Đoạn mở đầu, chữ «Rach Vem» → `/starfish-beach-phu-quoc/`.
   - Mục «Why Rach Vem has so many Starfish», cuối mục: «You can see them on our [Rach Vem fishing village tour](https://rootytrip.vn/tour/rach-vem-fishing-village-tour/), which stops at the starfish shallows in the morning when the water is calmest.» — phần «in the morning…» **[CẦN KIỂM CHỨNG]** với lịch trình trang sản phẩm trước khi đăng.
   - Mục ảnh có trách nhiệm → link `/snorkeling-in-phu-quoc/` hoặc `/phu-quoc-coral-reef-care-protection-guide/`.
   - Đưa mục «Rach Vem» lên ngay sau mục «Are Starfish edible?» để người đọc từ câu trả lời đi tiếp sang chỗ xem sao biển ở Phú Quốc.
2. (Sau 2–4 tuần, nếu bước 1 không làm giảm click) Đổi title/H1:
   - Title: **«Can You Eat Starfish? Toxicity Facts & Rach Vem, Phu Quoc Tips»** (62 ký tự)
   - H1: **«Can Starfish Be Eaten? Toxicity Facts and How to See Them Safely in Phu Quoc»**
   - Meta: «Starfish are not a safe food: they can carry toxins and have almost no edible meat. Here's why, and how to see Rach Vem's starfish in Phu Quoc without harming them.» — ý «toxins» phải khớp nội dung bài đang có.
3. Bỏ H2 lặp tiêu đề (A6) khi sửa theme.

**3 bài snorkeling — GIỮ, bản địa hoá (không xoá, không noindex)**

| Bài | Title đề xuất | Thêm vào nội dung | Link nội bộ cần chèn |
|---|---|---|---|
| `/essential-snorkeling-gear-checklist/` (913 từ) | Snorkeling Gear Checklist for Phu Quoc: What to Bring vs. What Tours Provide | Mục mới «What Phu Quoc snorkeling tours already include» — lấy theo «Inclusions» trên trang 3 tour snorkeling (mask, áo phao…), mục «What to buy or rent on the island» `[CẦN KIỂM CHỨNG]` | `/tour/phu-quoc-coral-snorkeling-tour/`, `/best-snorkeling-in-phu-quoc/`, `/reef-safe-sunscreen-for-snorkeling/` |
| `/reef-safe-sunscreen-for-snorkeling/` (985 từ, title còn «2025») | Reef-Safe Sunscreen for Snorkeling in Phu Quoc's An Thoi Reefs | Bỏ «2025»; mục «Why it matters around An Thoi archipelago» (nối với bài coral reef care / coral-reef-cleanup có sẵn trên web) | `/phu-quoc-coral-reef-care-protection-guide/`, `/coral-reef-cleanup/`, `/snorkeling-in-phu-quoc/` |
| `/snorkeling-tips-for-non-swimmers/` (764 từ) | Snorkeling in Phu Quoc for Non-Swimmers: Beginner Safety Tips | Đổi H1 khớp slug «non-swimmers»; mục «Calmest spots and months for beginners in Phu Quoc» (lấy từ `/best-snorkeling-in-phu-quoc/`, `/which-month-is-best-to-visit-phu-quoc/`) | `/snorkeling-safety-tips-phu-quoc/`, `/tour/phu-quoc-coral-snorkeling-tour/` |

Phương án thay thế cho bài non-swimmers: trùng ý với `/snorkeling-safety-tips-phu-quoc/` → gộp phần riêng vào bài đó rồi 301. Chỉ chọn nếu GSC cho thấy bài non-swimmers gần như không có lượt hiển thị.

**`/beautiful-check-in-spots-in-nam-du/` (2.550 từ) — đề xuất NOINDEX, giữ trang**

Nam Du là quần đảo khác (Kiên Hải), Rooty không bán sản phẩm Nam Du nào. Bài kéo chủ đề site lệch khỏi Phú Quốc, nhưng xoá thì mất công viết 2.550 từ và link ngoài nếu có.
- Bước 1: xem GSC 6 tháng của URL. Nếu có > 20 click hoặc truy vấn liên quan Phú Quốc → giữ index, thêm mục «Getting from Phu Quoc to Nam Du» `[CẦN KIỂM CHỨNG: tàu, thời gian, giá]`.
- Không thì: Rank Math → Robots Meta = **noindex, follow**, gỡ khỏi sitemap (Rank Math tự gỡ). Không 301 vì không có trang Phú Quốc cùng nghĩa.

### B2. Bốn tin ngắn

| Tin | Đăng | Đề xuất | Đích |
|---|---|---|---|
| `/phu-quoc-cano-tours-officially-resume-from-july-23/` (204 từ) | 22/07/2026 | Thêm 1 câu vào bài đích («Canoe island tours resumed on 23 July 2026 after the authorities' permit…»), rồi **301** | `/tour/hon-thom-tour-canoe-cable-car-buffet/` hoặc `/snorkeling-tour-options-prices-2026/` (mục speedboat vs. boat) — chọn bài so sánh vì là bài nội dung |
| `/hon-thom-cable-car-maintenance/` (292 từ) | 04/03/2026, bảo trì 23–27/03/2026 | Tin đã hết hạn → thêm dòng «The cable car closes for scheduled maintenance a few days each year; check before you go» vào mục giờ chạy, rồi **301** | `/cable-car-in-phu-quoc/` |
| `/notice-phu-quoc-night-market-officially-closed/` (339 từ) | 08/01/2026 | **Giữ thông tin** — chợ đêm Bạch Đằng đóng từ 31/12/2025 là dữ kiện khách vẫn cần. Đưa đoạn thông báo (kèm nguồn đặc khu) lên **đầu** `/phu-quoc-night-market/`, rồi **301** tin về đó | `/phu-quoc-night-market/` — kiểm bài đích không còn viết như chợ đang mở |
| `/new-years-greetings-from-rooty-trip-phu-quoc/` (218 từ) | 31/12/2025 | Thư chúc Tết, không có giá trị tìm kiếm → **noindex** (giữ trang cho người có link), không 301 | — |

Gộp + 301 = 3 thao tác sửa bài + 3 redirect → làm từng bài, mỗi bài một dòng Nhật ký:
```
(bài đích)  CÓ: <câu vừa thêm>
(tin cũ)    kiểm HEAD trả 301 → URL đích
```

### B3. CTA cho 2 bài thương mại

Giá sản phẩm trên web đang để 0 USD (giá theo liên hệ) → CTA **không ghi giá**. Tên tour lấy đúng tên trang sản phẩm ngày 04/12/2026; trước khi chèn mở trang sản phẩm kiểm lịch trình (luật 23/11).

**`/sunset-town-phu-quoc/`** (3 link tour, 0 CTA)
1. Sau mục giờ hoàng hôn / mẹo chụp ảnh:
   > Want Sunset Town without planning the logistics? Our [Hon Thom Cable Car Tour 1 Day](https://rootytrip.vn/tour/hon-thom-cable-car-tour-1-day/) covers the cable car and islands in the south of Phu Quoc, the same area as Sunset Town. Message us on WhatsApp to check today's schedule.
   — câu «covers…same area» chỉ giữ nếu lịch trình tour có/đi gần Sunset Town **[CẦN KIỂM CHỨNG]**.
2. Sau mục «things to do nearby»:
   > If you have a full day in the south, pair Sunset Town with the [3 Islands by Speedboat Trip in Phu Quoc](https://rootytrip.vn/tour/3-islands-by-speedboat-trip/): snorkel in the morning, then head to the Kiss Bridge for late-afternoon light.
   — giờ «morning» theo lịch trình trang tour **[CẦN KIỂM CHỨNG]**.
3. Cuối bài (thay đoạn kết chung chung):
   > Not sure which tour fits your dates? Tell Rooty Trip your travel days and group size on WhatsApp 088.606.8886 — our local team will suggest a route that gets you to Sunset Town before golden hour.

**`/snorkeling-tour-options-prices-2026/`** (4 link tour, 0 CTA)
1. Ngay sau bảng/mục so sánh speedboat vs. boat:
   > Prefer more time in the water and fewer people? The [Phu Quoc Coral Snorkeling Tour with GoPro](https://rootytrip.vn/tour/phu-quoc-coral-snorkeling-tour/) lets you film the reef while you snorkel. Send us your date to check seats.
2. Sau mục «combine with the cable car»:
   > To snorkel and ride the Hon Thom cable car on the same day, book the [Island-Hopping & Snorkeling Tour with Hon Thom Cable Car](https://rootytrip.vn/tour/phu-quoc-snorkeling-cable-car-tour/) — one booking covers the snorkeling stops and the cable car.
   — kiểm trang sản phẩm có gồm vé cáp treo **[CẦN KIỂM CHỨNG]**.
3. Mục cho người đi chiều:
   > If mornings don't suit you, the [Phu Quoc Sunset Tour](https://rootytrip.vn/tour/phu-quoc-sunset-tour/) adds snorkeling with sunset at sea.
4. Cuối bài:
   > Still comparing? Message Rooty Trip on WhatsApp 088.606.8886 with your travel date and swimming level, and we'll tell you honestly which option fits — including when the sea is too rough to go.

Bài này cũng nằm trong nhóm «Đổi năm giả» (slug có `2026`) → không đổi slug; title hiện đã bỏ năm.

### B4. Tách từ khoá `things-to-do` vs `romantic-things-to-do`

Hai bài **khác ý định tìm kiếm** (khách đi lần đầu vs. cặp đôi), máy báo vì trùng cụm «things to do». Không gộp — chỉ cần làm rõ ranh giới và nối link 2 chiều (hiện **chưa bài nào link sang bài kia**).

| | `/things-to-do-in-phu-quoc/` | `/romantic-things-to-do-in-phu-quoc/` |
|---|---|---|
| Ý định | Thông tin, rộng: khách đi lần đầu muốn danh sách việc nên làm | Thông tin + thương mại hẹp: cặp đôi, trăng mật, cầu hôn |
| Từ khoá chính | things to do in phu quoc | romantic things to do in phu quoc |
| Từ khoá phụ | what to do in phu quoc · phu quoc attractions · phu quoc first time · phu quoc itinerary ideas | phu quoc for couples · phu quoc couple activities · romantic dinner phu quoc · proposal phu quoc |
| Title hiện | Things To Do In Phu Quoc For First-Timers | Best Romantic Things to Do in Phu Quoc for Couples **(2026)** |
| Title đề xuất | Things to Do in Phu Quoc: 25 Ideas for First-Time Visitors *(số mục phải khớp bài)* | Romantic Things to Do in Phu Quoc: 12 Ideas for Couples — **bỏ «(2026)»** |
| H1 | giữ «Top Things to Do in Phu Quoc for First-Time Visitors» | giữ «Romantic Things to Do in Phu Quoc: 12 Unforgettable Ideas for Couples» |
| Meta | giữ ý hiện tại, viết lại gọn 140–155 ký tự | bỏ «Your 2026 guide» |
| Không nhắm | couples / honeymoon / romantic | first time / general attractions |
| Link sang bài kia | Trong mục «Where to stay» hoặc «Travel tips»: «Travelling as a couple? See our [romantic things to do in Phu Quoc](…/romantic-things-to-do-in-phu-quoc/).» | Trong mục «Why Phu Quoc is a dream destination for couples»: «First time on the island? Start with our full list of [things to do in Phu Quoc](…/things-to-do-in-phu-quoc/).» |

Lưu ý: bài romantic còn chồng với `/phu-quoc-honeymoon/` (đã link sang). Giữ honeymoon cho «phu quoc honeymoon / honeymoon package», romantic cho hoạt động.
⚠ `«(2026)»` ở title bài romantic là **đổi năm giả bị sót** (CSV không bắt) — sửa cùng lúc.

### B5. 12 link trỏ vào URL redirect — đã xong

6 URL redirect nằm trong thân 14 bài đã sửa sáng 04/12 (17 link đổi sang URL 200, 2 link tự trỏ gỡ). 6 URL còn lại là `/page/1/` do theme sinh ở trang tác giả/danh mục → hệ thống, Bỏ qua. Checklist từng bài nguồn: mục 1 báo cáo xử lý.

### B6. Đổi năm giả (10 bài)

Title 10 bài **đã bỏ năm ngày 03/12** (tài khoản Rooty Trip, chưa có dòng Nhật ký). Còn lại:
- 2 slug có `2026` (`/sao-beach-phu-quoc-2026/`, `/snorkeling-tour-options-prices-2026/`) → **giữ slug** theo quyết định.
- Rà thân bài các câu «in 2026» gượng (ví dụ `/snorkeling-in-phu-quoc/` còn 1 lần) → sửa tay từng bài.
- Bổ sung: `/romantic-things-to-do-in-phu-quoc/` (B4), `/reef-safe-sunscreen-for-snorkeling/` title «2025» (B1).

---

## C. Đánh dấu «Bỏ qua» trong bảng Audit

Canonical 1.004 · Sâu > 3 click 895 · Title trùng: 1.004 URL tham số + `/account/` · Trang mỏng: 842 URL tham số + `.bmp` + `/contact-us/` + 2 trang tài khoản · noindex 2 · ≤ 1 link 15 · `/page/1/` 6 (trong nhóm redirect) · Thiếu trải nghiệm 57 (đã chốt).

## D. Việc chờ chị duyệt trước khi làm trên web

Thứ tự ưu tiên (ảnh hưởng nhiều → ít):
1. Bật snippet tác giả Organization (A1) + đổi tên Company Info.
2. Sửa robots.txt (A2) + bật noindex `/author/` (A1).
3. 2 redirect 301 cho trang 404 (A3) + sửa link `.bmp` → `/phu-quoc-map/` (A4).
4. Title `/tour/` + `%page%` lưu trữ sản phẩm (A5).
5. Starfish bước 1 (chèn link, không đổi title) (B1).
6. Chèn CTA 2 bài thương mại (B3) sau khi kiểm lịch trình tour.
7. Gộp + 301 ba tin ngắn, noindex thư chúc Tết (B2).
8. Bản địa hoá 3 bài snorkeling, quyết bài Nam Du theo GSC (B1).
9. Title + link 2 chiều cặp things-to-do (B4).

---

## E. Kết quả triển khai (chiều 04/12/2026, chị Hân duyệt)

Phép kiểm trên trang thật: **10/10 đạt**, đã ghi 10 dòng Nhật ký thay đổi (Base rootytrip.vn). Cache LiteSpeed đã xoá.

| Việc | Đã làm | Ghi chú |
|---|---|---|
| D1 Tác giả Organization | **Xong** — không dùng snippet PHP: web tắt sửa file theme và không cài được plugin mới (WPCode). Cấu hình ngay trong saswp: Structured Data → Schema Types → **Article (#3038) → Modify Schema Output → Automatic**: Author Type = Organization, Author Name = Rooty Trip, Author URL = https://rootytrip.vn/ (Manual Text). Company Info → Organization Name: «Rooty Trip». | Còn `author.image` là gravatar 96px (thêm ảnh logo qua saswp làm hỏng cấu trúc JSON nên đã bỏ). `editor` vẫn Person «Rooty Trip» — saswp ép Person, không đổi được bằng cấu hình. Cả hai không phải lỗi validator. |
| D2 noindex /author/ | **Xong** — Rank Math → Authors → No Index | |
| D2 robots.txt | **Chưa làm được** — robots.txt là file thật trên hosting, WP không ghi được (Rank Math khoá ô sửa). | Chị sửa file `robots.txt` ở thư mục gốc trên hosting theo khối dưới. |
| D3 Redirect 301 | **Xong** — 2 redirect Rank Math, HEAD trả 301 + Location đúng | |
| D3 Link .bmp | **Xong** — `/phu-quoc-travel-guide/` link ảnh bản đồ → `/phu-quoc-map/` | Chưa đổi file .bmp sang WebP |
| D4 Title /tour/ + %page% | **Xong** — `/tour/` (trang shop, page 8) + danh mục Snorkeling Tours (term 15). Meta /tour/ ghi «pick-up on request» theo trang sản phẩm. | Chỉ 2 lưu trữ này có trang 2 |
| Nam Du | **Giữ index** (GSC 2 click, vị trí 8,7). Thêm H3 «Combining Nam Du with a Phu Quoc trip». | Chỉ dùng dữ kiện bài đã có; lịch tàu Phú Quốc – Nam Du chưa có nguồn chính thức (tra 04/12: có Superdong, Phú Quốc Express, Ngọc Thành, ~90 phút, không có giờ chạy) → không thêm giờ/giá. Giá vé 150.000–220.000đ trong bài là số cũ, nên kiểm lại. |
| Romantic + things-to-do | **Xong** — title/meta/og bỏ «(2026)», link 2 chiều | |

**robots.txt đề xuất — thay khối chặn tham số và bỏ `/author/`:**
```
# Rooty Trip - Phu Quoc Travel Robots.txt
User-agent: *
Disallow: /wp-admin/
Disallow: /wp-includes/
Disallow: /cgi-bin/
Disallow: /trackback/
Disallow: /xmlrpc.php
Disallow: /wp-content/plugins/
Disallow: /wp-content/cache/
Disallow: /cart/
Disallow: /checkout/
Disallow: /my-account/
Disallow: /?s=
Disallow: /*add-to-cart=*
Disallow: /search/
Disallow: /feed/
Disallow: /*?*filter_
Disallow: /*&filter_
Disallow: /*?*query_type_
Disallow: /*&query_type_
Disallow: /*?*gridcookie=
Disallow: /*&gridcookie=

# Allow Googlebot to crawl CSS, JS
Allow: /wp-content/themes/
Allow: /wp-content/uploads/

# Sitemap location
Sitemap: https://rootytrip.vn/sitemap_index.xml
```
Phép kiểm sau khi chị sửa: `https://rootytrip.vn/robots.txt` → `CÓ: Disallow: /*?*filter_` · `KHÔNG: Disallow: /author/`.

---

## F. Đợt 2 — Nội dung / On-page (chiều 04/12/2026, chị Hân duyệt)

robots.txt chị sửa trên hosting → phép kiểm đạt 3/3 (có `Disallow: /*?*filter_`, `/*&gridcookie=`, không còn `/author/`), đã ghi Nhật ký. Đợt 2: **22 thay đổi, phép kiểm 22/22 đạt**, đã ghi 22 dòng Nhật ký, cache LiteSpeed đã xoá.

| Mục | Đã làm | Kiểm chứng |
|---|---|---|
| Starfish (bước 1) | Link «Rach Vem» mở đầu → `/starfish-beach-phu-quoc/`; bỏ `#rach_vem` chết; câu giới thiệu **Rach Vem Fishing Village Tour**; link coral reef care guide + snorkeling in Phu Quoc. Title/H1 giữ nguyên. | Trang sản phẩm: ghé Rạch Vẹm 9:45 → thuyền tới Hàm Rồng, đón khách sạn trung tâm. Trang **không** nhắc ngắm sao biển → câu CTA không hứa điều đó. |
| CTA Sunset Town | 3 câu: Hon Thom Cable Car Tour 1 Day (lựa chọn kết thúc ở Sunset Town hoặc Cầu Hôn), 3 Islands by Speedboat (về khách sạn ~16:00), câu liên hệ cuối bài → `/contact-us/` | Lịch trình từng trang sản phẩm 04/12 |
| CTA Snorkeling Options | 3 dòng «See more: URL» → câu CTA có tên tour (Coral Snorkeling with GoPro; Island-Hopping & Snorkeling with Hon Thom Cable Car; Sunset Tour đón 13:00, hoàng hôn 18:00) + câu liên hệ | Như trên. Không ghi giá. |
| 3 tin ngắn | Gộp: ca-nô hoạt động lại 23/07/2026 → bài snorkeling options; bảo trì cáp treo 23–27/03/2026 → mục giờ chạy `/cable-car-in-phu-quoc/`; đóng cửa chợ đêm → `/phu-quoc-night-market/`. 3 redirect 301 (HEAD trả 301 đúng đích). | |
| Bài chợ đêm | Thông báo đóng cửa 31/12/2025 + lý do (hết hạn thuê đất 10 năm, nguồn: thông báo Rooty 01/2026) lên đầu bài; H2 «Is Phu Quoc Night Market still open?»; bỏ mục giờ nên đi/né đông và mục đường đi/chỗ ở gần chợ; chuyển giới thiệu/giờ mở cửa sang quá khứ; mục chợ thay thế → «Where to Go Instead»; post title + title/meta Rank Math mới | Mục Grand World Night Market / VuiFest giữ nguyên chữ cũ, có câu «check before you go» — chưa kiểm còn hoạt động |
| Thư chúc Tết | noindex, follow | |
| 3 bài snorkeling | Title/H1 mới (bỏ «2025» ở bài kem chống nắng), mỗi bài 1 H2 gắn Phú Quốc/An Thới + link theo bảng B1 | Đồ lặn: mục Includes của 3 tour (tour 3 đảo không ghi chân vịt) |
| Năm giả | Bỏ «in 2026» gượng ở starfish-beach, snorkeling-in-phu-quoc, ong-lang, mong-tay | |
| 8 danh mục mỏng | Mô tả danh mục 157–182 từ (trước đó trống), dựa trên sản phẩm đang bán, không giá | Hiện trên trang thật |

**Chưa làm / cần chị quyết:**
1. **3 tin đã 301 vẫn ở trạng thái «Đã đăng»** — em định chuyển sang Bản nháp để ra khỏi sitemap nhưng hệ thống chặn thao tác này (chị cũng chưa yêu cầu). Đề xuất: chị chuyển 3 bài (ID 3368, 2905, 2838) sang Bản nháp, hoặc để em bật noindex.
2. **«2026» còn ở ~20 bài khác** (ngoài 10 bài cờ «Đổi năm giả»), nhiều chỗ là tiêu đề mục kiểu «Best resorts on Long Beach Phu Quoc 2026», «Hon Thom Island in 2026?», «Khem Beach Update (December 2026)», «Xuong Island Phu Quoc 2026», «Cua Can Beach Phu Quoc 2026», «Sunset Sanato … 2026». Một số là mốc thật (Ham Ninh «2026 update: wooden pier still under reconstruction»). Ngoài ra còn «2025» trong title/H2: `/grand-world-phu-quoc-reviews/` (title «2025 Bucket List»), `/best-romantic-restaurants-in-phu-quoc/`, `/top-5-star-resorts-in-phu-quoc-for-honeymoon/`, `/best-hotels-phu-quoc-near-night-market/` («Updated 2025»), `/massage-in-phu-quoc/`, `/how-to-get-to-phu-quoc-island-viet-nam/`, bảng giá vé cáp treo hiệu lực «01/01/2025 – 31/12/2025» ở `/cable-car-in-phu-quoc/` (giá đã hết hạn). Sửa hàng loạt → chờ chị duyệt danh sách.
3. **Bài Sunset Town khuyên đứng trên Cầu Hôn ngắm hoàng hôn 17:00–18:00** (mục «Watching sunset from Kiss Bridge» + lịch trình gợi ý) — trái luật đã chốt: vé thường bị mời ra lúc 17:30.
4. **Liên hệ cũ trên trang sản phẩm rootytrip.vn**: hotline (+84) 915 708 328 ở chân trang sản phẩm, «Contact us: 0936.828.328» (combo), «0945.918.328» (tour lặn), điểm hẹn «Suoi May intersection, Duong To, Phu Quoc, Kien Giang» (Night Squid Fishing). Liên hệ chuẩn: 088.606.8886, 191 Trần Hưng Đạo. CTA mới em dẫn về `/contact-us/`, không ghi số.
5. **Sửa thông tin sai ở mục B3**: giá trang sản phẩm **không phải 0** — Store API trả 0 nhưng trang hiển thị giá (vd Rach Vem $37, 3 Islands từ $27). CTA vẫn không ghi giá theo yêu cầu.
6. Bài Nam Du: giá vé tàu 150.000–220.000đ là số cũ, chưa có nguồn.

---

## G. Đợt 3 — 5 mục phần F (chiều 04/12/2026, chị Hân duyệt)

**38 thay đổi, phép kiểm 38/38 đạt**, đã ghi 38 dòng Nhật ký, cache LiteSpeed đã xoá.

| Mục | Đã làm |
|---|---|
| 1. 3 tin đã 301 | Giữ «Đã đăng» + noindex, follow (Rank Math). Lưu lại Sitemap Settings để Rank Math dựng lại sitemap → `post-sitemap.xml` còn 94 URL, không còn 3 tin. |
| 2. Năm 2025/2026 | 19 bài: bỏ năm gượng ở title bài, H2, FAQ, thân bài; 12 bài sửa title/meta Rank Math. **Giữ** khối «Khem Beach Phu Quoc Update (December 2026)» (theo chị), các mốc sự kiện thật (bay Delhi từ 12/2025, dọn rạn 10/2025, Guinness 04/2025, casino 1/1/2025, chợ đêm đóng 31/12/2025, ca-nô 23/07/2026, bảo trì cáp treo 03/2026), câu «rules as of 2026» (visa), «2026 update» cầu gỗ Hàm Ninh và nhãn ngày đi kèm giá/quan sát («Ticket (2026)», «Price/Night (2026)», «Budget (2026)», «Coral (2026)»). Slug giữ nguyên. |
| 2b. Bảng giá cáp treo | Không có nguồn giá 2026 → không tự điền giá mới. Bỏ cột hạn 2025, cột giá đổi tên «Reference price (USD)», mỗi dòng «Check current price», thêm câu: giá tham khảo theo bảng giá trước, kiểm giá hiện hành ở trang Hon Thom Cable Car Ticket hoặc hỏi Rooty Trip. |
| 3. Sunset Town – Cầu Hôn | Vé thường 07:00–17:30 và sau 20:15, bị mời ra lúc 17:30; ở lại sau 17:30 cần vé kèm show (vd Symphony of the Sea); ngắm hoàng hôn từ bãi biển. Bảng giá 100.000đ một giá, dưới 1 m miễn phí (mốc 11/2026). Lịch trình gợi ý dời: Cầu Hôn 4:30–5:30 PM. |
| 4. SĐT + An Giang | 12 sản phẩm: 0945.918.328 / 0936.828.328 → **(+84) 915 708 328**. 4 sản phẩm: «Kien Giang» → «An Giang» (điểm hẹn câu mực, địa chỉ Grand World, Sunset Town, VinWonders). Quét lại 36 trang sản phẩm thật: không còn số cũ. |
| 5. CTA 2 bài thương mại | Đã chèn ở đợt 2 (mục F), phép kiểm vẫn đạt; không ghi giá. |

**Giữ nguyên, có lý do:** chân trang mọi trang sản phẩm ghi «Business Registration Number: 1702144879 issued by the Kien Giang Department of Planning and Investment» — đây là cơ quan **đã cấp** giấy phép (sự thật lịch sử), đổi sang An Giang sẽ sai.

**Phát hiện thêm, chờ chị:** bài `/phu-quoc-kiss-bridge/` cùng lỗi như Sunset Town nhưng nặng hơn — bảng giá theo khung giờ (50.000đ trước 16:00, 100.000đ 16:00–18:30, 50.000đ sau 20:30), khuyên ngắm hoàng hôn trên cầu 16:00–18:30 và 16:30–18:00; combo «Kiss of The Sea 2 vé 1.300.000đ → 650.000đ/khách» chưa có nguồn.

---

## H. Đợt 4 — pháp lý chân trang, hotline, bài Kiss Bridge (04/12/2026, chị Hân duyệt)

**7 thay đổi, phép kiểm 7/7 đạt**, đã ghi 7 dòng Nhật ký, cache đã xoá.

| Mục | Đã làm |
|---|---|
| Chân trang (Porto Builder #344) | Đối chiếu bộ pháp lý chị gửi: tên công ty, MSDN 1702144879 do Sở KH&ĐT Kiên Giang cấp 09/11/2018 — **đã khớp, giữ nguyên**. Chuẩn hoá dòng giấy phép thành «International and Domestic Tour Operator License No.: 91-041/2023/TCDL-GP LHQT»; **thêm** «Legal Representative: Mr. Pham Quang Hau». **Sửa lỗi hiển thị:** địa chỉ chi nhánh HCM bị bọc 8 div + 1 section dán từ ChatGPT, ký tự «>» trong class làm lộ chuỗi mã «*]:pointer-events-auto R6Vx5W_threadScrollVars…» ra mọi trang → gỡ phần bọc, giữ nguyên địa chỉ/SĐT/email chi nhánh. Đã chụp màn hình chân trang: hiển thị gọn. |
| Hotline .vn | 2 bài CTA (Sunset Town, Snorkeling Options) **không có** 088.606.8886 (CTA dẫn `/contact-us/`). Số rootytrip.com còn ở 6 bài khác → đổi: link `wa.me/84886068886` → `wa.me/84915708328` ở best-resorts, romantic-things-to-do, india-to-phu-quoc, delhi-to-phu-quoc, vegetarian-food (9 link); dòng «Hotline: 0886 068 886» trong tin ca-nô (đã 301, noindex) → (+84) 915 708 328. Nút nổi gọi/WhatsApp và chân trang đã dùng +84915708328. |
| Kiss Bridge (post 1888) | Bỏ bảng giá theo khung giờ và combo 650.000đ; giá vé 100.000đ một giá, dưới 1 m miễn phí (11/2026) + nhắn WhatsApp (+84) 915 708 328 để kiểm giá/combo mới; giờ vé thường 07:00–17:30 và sau 20:15, mời ra lúc 17:30; ở lại sau 17:30 cần vé kèm show (vd Symphony of the Sea); ngắm hoàng hôn từ bãi biển Sunset Town; đoạn golden hour sửa về 4:00–5:30 PM trên cầu. |

**Còn trong bài Kiss Bridge, chưa sửa (chưa có nguồn để kết luận):** câu «On January 1st each year, the sun is aligned at the center of the 30 cm gap»; «Showtimes around 8:00–9:00 PM» của Kiss of the Sea; giá xe máy/taxi ước tính.

**Kiss Bridge — chốt 3 chỗ còn lại (chị Hân kiểm nguồn Sun Group / Sun World, 04/12/2026):** giữ chi tiết mặt trời ngày 1/1 nằm giữa khe 30 cm (đúng); giờ show Kiss of the Sea sửa thành 21:00 hằng ngày, ~30 phút, kết thúc ~21:30 kèm pháo hoa (lịch sunworld.vn 10/2026) + ghi chú có thể đổi theo thời tiết; câu «pháo hoa chỉ cuối tuần/lễ» sửa theo lịch mới; bỏ giá ước tính xe máy/taxi, thêm gợi ý 2 tour có đón khách sạn. Phép kiểm 7/7, đã ghi Nhật ký. **Bài Cầu Hôn hoàn thành.**

Lệch còn lại: bài `/sunset-town-phu-quoc/` vẫn ghi show Kiss of the Sea «around 8:30 PM», pháo hoa «around 9:30 PM» và lịch trình «8:30 PM – 9:30 PM: Show & fireworks» — khác lịch 21:00 chị vừa kiểm.

**Sunset Town — đồng bộ giờ show (04/12/2026):** show Kiss of the Sea 21:00 hằng ngày, ~30 phút, kết thúc ~21:30 kèm pháo hoa (Sun World 10/2026); lịch trình tối dời: ăn tối 7:00–8:30 PM, show 9:00–9:30 PM. Phép kiểm 4/4, đã ghi Nhật ký. Còn trong bài: «Ticket prices typically range from 800,000 to 1,000,000 VND» (vé show) chưa có nguồn.

---

## I. Cập nhật app SEO Automation (05/12/2026)

Bảng «Sửa lỗi từng trang» (Base rootytrip.vn): 117 dòng → Đã sửa (Tác giả 96, Đổi năm giả 10, Lạc chủ đề 4, Đa ngôn ngữ 4, Thương mại 2, Trùng từ khoá 1), 1 dòng → Đang sửa (`/can-starfish-be-eaten/` — mới làm bước 1, chờ đổi title/H1). Mỗi dòng có «Đã sửa gì», «Ngày sửa», mốc GSC «trước» để đo hiệu quả sau ≥ 28 ngày. Bảng Audit: 7 vấn đề crawl → Đã sửa, 4 → Bỏ qua (canonical tham số, noindex tài khoản, trang sâu, ≤1 link); dòng có dòng con tự đồng bộ (audit_sync). **Lưu ý:** đừng bấm «Nạp lỗi từ báo cáo» khi chưa có crawl mới — crawl 17/11 sẽ mở lại các vấn đề đã sửa.

---

## J. 11 trang chưa index trên GSC (05/12/2026)

**8 thay đổi, phép kiểm 8/8 đạt**, đã ghi Nhật ký, cache đã xoá.

| Nhóm | Xử lý |
|---|---|
| 5 trang hệ thống (`/account/`, `/account/lost-password/`, 2 trang `/author/`, file `.bmp`) | Không index là đúng — không làm gì thêm. |
| `/best-hotels-phu-quoc-near-night-market/` | Bài viết như chợ đêm còn mở (~17 câu) → thêm khối «Update (December 2026)» đầu bài, đổi các câu sang trung tâm Dương Đông / khu chợ đêm cũ. Link vào mới: how-many-days, best-resorts. |
| `/mong-tay-island/` | Không còn năm cũ. Link vào mới: how-many-days (lịch trình 4 ngày), best-snorkeling (mục tour 3 đảo); sẵn có từ may-rut-island, snorkeling-in-phu-quoc. |
| `/phu-quoc-pepper/` | Nội dung ổn. Link vào mới: how-many-days, sim-wine, fish-sauce. |
| `/snorkeling-tips-for-non-swimmers/` | Đã bản địa hoá 04/12. Link vào mới: best-snorkeling (FAQ biết bơi), snorkeling-in-phu-quoc; sẵn có từ gear checklist. |
| `/phu-quoc-map/` | Chị Hân đã gửi index. Ảnh `.bmp` 2,5 MB trong `/phu-quoc-travel-guide/` đã thay bằng ảnh bản đồ JPG mới (attachment 2900). Trang map vẫn chỉ có ảnh + 3 chữ — có thể viết thêm mô tả sau. |
| `/snorkeling-tour/sightseeing-tour/` | Mô tả 176 từ đã có từ 04/12, đang hiện trên trang thật. |

Bài how-many-days (traffic cao nhất blog) cũng đã bỏ 2 lời khuyên «tối đi chợ đêm Dương Đông».

**Bấm Request Indexing:** 4 bài trên + `/snorkeling-tour/sightseeing-tour/`.
