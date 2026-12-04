# Trang chuyên mục gốc — traffic Google & phương án đồng bộ giao diện (02/12/2026)

Nguồn: Search Console (`GSC_SITE` của app), 90 ngày 02/09/2026 → 30/11/2026, dữ liệu «all». Gộp cả các trang phân trang `/page/N/`.

## Traffic từng trang chuyên mục

| Trang chuyên mục | Bài | Nhấp | Hiển thị | Vị trí TB | Số URL có số liệu |
|---|---|---|---|---|---|
| /en/what-to-eat-in-phu-quoc/ | 19 | 8 | 1.404 | 28,0 | 2 |
| /an-uong-phu-quoc/ | 20 | 7 | 801 | 10,5 | 2 |
| /ko/phu-quoc-food-guide/ | 3 | 1 | 459 | 15,6 | 1 |
| /tin-moi/ | 62 | 1 | 421 | 7,1 | 7 |
| /en/where-to-stay-in-phu-quoc/ | 8 | 0 | 389 | 29,4 | 1 |
| /zh-hans/phu-quoc-food/ | 1 | 1 | 173 | 10,4 | 1 |
| /zh-hans/phu-quoc-travel-tips-zh/ | 6 | 2 | 169 | 12,3 | 1 |
| /en/what-to-do-in-phu-quoc/ | 62 | 0 | 103 | 14,6 | 4 |
| /kinh-nghiem-phu-quoc/ | 60 | 0 | 93 | 17,4 | 5 |
| /en/phu-quoc-travel-tips/ | 31 | 2 | 79 | 14,5 | 3 |
| /vui-choi-phu-quoc/ | 86 | 0 | 74 | 31,3 | 8 |
| /zh-hans/fuguodao-jingdian/ | 3 | 0 | 46 | 16,9 | 1 |
| /o-dau-phu-quoc/ | 17 | 0 | 39 | 13,8 | 1 |
| /ko/phu-quoc-travel-tips-kr/ | 8 | 1 | 38 | 9,9 | 1 |
| /en/news/ | 20 | 0 | 10 | 7,3 | 3 |
| /en/phu-quoc-snorkeling-fishing/ | 5 | 0 | 4 | 8,8 | 1 |
| /ko/phu-quoc-attractions/ | 8 | 0 | 3 | 30,3 | 1 |
| /zh-hans/phu-quoc-transport/ | 1 | — | — | — | 0 |

Tổng 90 ngày: **23 nhấp / khoảng 4.300 lượt hiển thị** trên 17 trang chuyên mục có số liệu. Traffic nhỏ nhưng có thật. Các trang ăn uống (`/an-uong-phu-quoc/`, `/en/what-to-eat-in-phu-quoc/`, `/ko/phu-quoc-food-guide/`) và `/tin-moi/` có nhiều lượt hiển thị nhất, nên giữ nguyên URL.

## Lệch breadcrumb hiện tại (mục 2)

- Schema BreadcrumbList (Rank Math), vị trí 2 của bài: `https://rootytrip.com/vui-choi-phu-quoc/` (trang chuyên mục gốc).
- Link trên giao diện mới (breadcrumb + «Xem toàn bộ cẩm nang»): `/cung-doc/?cm=vui-choi-phu-quoc`.
- `/cung-doc/?cm=…` có canonical về `/cung-doc/`, tức không phải trang Google index riêng. Vì vậy không nên sửa schema cho khớp với link này.

## Phương án đề xuất (đợt tới)

1. Áp giao diện danh sách mới (#87610) cho template **trang chuyên mục gốc** (`is_category()`):
   - tiêu đề H1 = tên chuyên mục;
   - lưới 3 cột, ô tìm, nút chuyên mục (nút đang chọn = chuyên mục hiện tại);
   - nút «Xem thêm bài».
   - Canonical tự trỏ về chính URL chuyên mục (Rank Math giữ nguyên), không đổi URL đang có traffic.
2. Trỏ breadcrumb + «Xem toàn bộ cẩm nang» trong bài về **URL chuyên mục gốc**. Khi đó HTML và schema vị trí 2 khớp nhau tuyệt đối.
3. Nút chuyên mục trên `/cung-doc/` trỏ thẳng tới URL chuyên mục gốc thay cho `?cm=`. Như vậy chỉ còn một giao diện và mỗi chuyên mục một URL index.
4. Trang tìm kiếm `/cung-doc/?tu_khoa=` giữ `noindex, follow` (đã bật 02/12/2026).

## Đã làm — 02/12/2026 (chị Hân chốt)

| Tiêu chí | Kết quả | Thực tế trên trang thật |
|---|---|---|
| Phân trang khớp `posts_per_page` | ĐẠT | `pre_get_posts` đặt 12 bài/trang cho trang chuyên mục = số thẻ hiển thị. `/vui-choi-phu-quoc/` 86 bài: trang 8 có 2 bài (200), trang 9 trả 404 (WordPress). `/an-uong-phu-quoc/page/2/` 8 bài, 200. Nút «Xem thêm bài» trỏ `/page/N/`. |
| 1 thẻ H1 = tên chuyên mục, thẻ bài H2 | ĐẠT | `/an-uong-phu-quoc/`: 1 H1 «Ăn uống Phú Quốc», 12 thẻ bài H2. |
| `?tu_khoa=` noindex, follow | ĐẠT | `/an-uong-phu-quoc/?tu_khoa=ốc` và `/cung-doc/?tu_khoa=…`: `follow, noindex`. |
| Canonical trang chuyên mục | ĐẠT | Tự trỏ về chính nó (kể cả `/page/2/`), URL có traffic giữ nguyên. |
| Breadcrumb HTML = schema | ĐẠT | Bài Dinh Cậu: HTML `Trang chủ › /vui-choi-phu-quoc/`, schema vị trí 2 `https://rootytrip.com/vui-choi-phu-quoc/`. Trang chuyên mục: HTML `Trang chủ › tên chuyên mục`, schema `Home › /an-uong-phu-quoc/`. |
| Nút chuyên mục trên `/cung-doc/` | ĐẠT | «Tất cả» → `/cung-doc/`, các nút → URL chuyên mục gốc. |
| Đa ngôn ngữ | ĐẠT | `/en/what-to-eat-in-phu-quoc/` giao diện mới, canonical sạch, 12 bài, nút «What To Eat In Phu Quoc» đang chọn. |

## Trang tác giả — 04/12/2026

`/author/rootytrip/` bị vỡ: template cũ của theme có H1 rỗng, mất CSS, hiện danh sách chữ trần. Đã cho mọi trang `/author/…/` dùng chung giao diện blog mới (#87610):
- H1 = tên tác giả, dòng giới thiệu = mô tả hồ sơ tác giả;
- 12 bài/trang qua `pre_get_posts`, «Xem thêm bài» → `/page/N/`;
- `?tu_khoa=` noindex (#87611).

Trang tác giả vẫn `noindex, follow` theo Rank Math. Kiểm `/author/rootytrip/` và `/page/2/`: 200, 1 H1 «Rooty Trip», 12 bài, điện thoại không cuộn ngang.

## Chuẩn hoá trang hồ sơ tác giả — 04/12/2026 (đang làm)

- **Trang hồ sơ Rooty Trip (nháp, ID 87632, `/ban-bien-tap-rooty-trip/`):** chép khung Elementor từ trang Lâm Thành Nguyên. Nội dung chỉ dùng thông tin có nguồn (`00-context/brand.md`, trang chủ):
  - năm 2018, «Công ty Cổ phần Rooty Trip Phú Quốc», trụ sở và chi nhánh, lĩnh vực hoạt động;
  - TripAdvisor 4.9/5, 610 đánh giá (11/2026);
  - liên hệ 088.606.8886, cskh@rootytrip.com;
  - khối «Bài viết của Rooty Trip» tự lấy 4 bài mới của user 7.
  - Giấy phép lữ hành quốc tế 91-041/2023/TCDL-GP LHQT và MSDN 1702144879 đang gắn **[CẦN KIỂM CHỨNG]**: brand.md ghi «chờ duyệt», lấy từ đoạn HTML ẩn, chưa đối chiếu giấy gốc.
  - Bản nhân bản bằng plugin «Duplicate Page» (ID 87630) bị lỗi nghiêm trọng khi mở, đã chuyển vào Thùng rác.
- **5 bài của Như Quỳnh (user 286)** đã chuyển sang Rooty Trip (tin công ty / team building). User 286 chưa xoá: chờ chị xác nhận vì xoá user không khôi phục được.
- **Link tác giả + schema:** 2 HDV đã đúng qua WPCode #86077 (`author_link` + Person `@id`/`url` = trang hồ sơ). Rooty Trip sẽ thêm `7 => /ban-bien-tap-rooty-trip/` vào #86077 **sau khi đăng trang**.
- **Sau khi đăng:** 301 `/author/rootytrip/` và `/author/editor/` → `/ban-bien-tap-rooty-trip/`; đặt trang `index`.
- **Cache:** chỉ có WP Rocket (không thấy header Cloudflare / LiteSpeed cache) — đã xoá. `/dia-diem-du-lich-phu-quoc/` (cập nhật 04/12/2026) và `/tim-hieu-bai-khem-phu-quoc/` (03/12/2026) đã hiện giao diện mới ở phiên khách.
  - ⚠️ `/bai-khem-phu-quoc/` đang chuyển hướng 2 lần: → `/tim-hieu-bai-khem-phu-quoc/bai-khem-phu-quoc/` → `/tim-hieu-bai-khem-phu-quoc/`.
- **og:image:** `/cung-doc/`, `/en/travel-guide/`, `/zh-hans/phu-quoc-travel-guide/` **chưa có**; `/ko/phu-quoc-travel/` có ảnh 1024×683 (chưa đúng 1200×630). Chờ chị đặt Ảnh đại diện 1200×630.

## Đã làm theo lệnh chốt — 04/12/2026

| Việc | Kết quả |
|---|---|
| Đăng `/ban-bien-tap-rooty-trip/` (ID 87632) | ĐẠT — 200, `index`, canonical sạch, 1 H1 «Rooty Trip», tiêu đề + mô tả Rank Math riêng. **04/12/2026:** chị Hân xác nhận số → đã thêm lại GP LHQT 91-041/2023/TCDL-GP LHQT và MSDN 1702144879 (ô «Giấy phép · Lữ hành quốc tế» + danh sách «Pháp lý & đánh giá»), kiểm trang thật khi chưa đăng nhập: có cả 2 số, không còn «CẦN KIỂM CHỨNG». |
| WPCode #86077 thêm user 7 | ĐẠT — bài của Rooty Trip: link tên tác giả + thẻ tác giả → `/ban-bien-tap-rooty-trip/`; schema `author` = `{"@type":"Organization","@id":".../ban-bien-tap-rooty-trip/#organization","url":".../ban-bien-tap-rooty-trip/"}`. 2 HDV giữ `Person`. |
| 301 `/author/rootytrip/*`, `/author/editor/*` | ĐẠT — Rank Math «Starts With», kể cả `/page/N/`. ⚠️ Bản ngôn ngữ `/en|ko|zh-hans|ru|ja/author/…/` (cả của 2 HDV) vẫn trả 200 (noindex, không có link nội bộ trỏ tới). |
| Xoá user Như Quỳnh (ID 286) | ĐẠT — xoá vĩnh viễn, giao lại cho user 7 (đã 0 bài). Tài khoản có quyền Administrator. |
| Bãi Khem 1 bước | ĐẠT — `/bai-khem-phu-quoc/` → 301 (Rank Math) → `/tim-hieu-bai-khem-phu-quoc/`. Nguyên nhân bước thừa: WPML chuyển `/bai-khem-phu-quoc/` về trang ảnh trùng slug (ID 48615) → đổi slug ảnh thành `bai-khem-phu-quoc-anh`. |
| og:image mặc định Rank Math | CHỜ — ô OpenGraph Thumbnail (Titles & Meta → Global) đang trống; `/cung-doc/` chưa có Ảnh đại diện. Chờ chị chọn ảnh. |
| Xoá cache WP Rocket | ĐẠT — xoá sau cùng, kiểm phiên khách. |

## Link tác giả đa ngôn ngữ & og:image — 04/12/2026

- **301 regex (Rank Math), khớp cả đường dẫn `(/.*)?$` để `/page/N/` không giữ đuôi:**

  | Nguồn | Đích |
  |---|---|
  | `(en\|ko\|zh-hans\|ru\|ja)/author/(rootytrip\|editor)` | `/ban-bien-tap-rooty-trip/` |
  | `en/author/lamthanhnguyen` | `/en/tour-guide-lam-thanh-nguyen/` |
  | `ko/author/lamthanhnguyen` | `/ko/tour-guide-lam-thanh-nguyen/` |
  | `(zh-hans\|ru\|ja)/author/lamthanhnguyen` | `/huong-dan-vien-lam-thanh-nguyen/` (chưa có bản dịch) |
  | `en/author/ngotrungliem` | `/en/tour-guide-ngo-trung-liem/` |
  | `ko/author/ngotrungliem` | `/ko/huong-dan-vien-ngo-trung-liem/` |
  | `(zh-hans\|ru\|ja)/author/ngotrungliem` | `/huong-dan-vien-ngo-trung-liem/` |

  Kiểm 20 link `/xx/author/…/page/2/` + bản VI: tất cả 301 1 bước về đúng trang.
- **og:image mặc định:** CHƯA làm — `/cung-doc/` (ID 12568) chưa lưu Ảnh đại diện (ô ảnh trống, sửa lần cuối 03/04/2026); 4 trang cẩm nang đều chưa có ảnh mới, Thư viện Media không có ảnh mới sau 03/12. Ô OpenGraph Thumbnail của Rank Math vẫn trống.
- **2 số pháp lý:** lệnh gửi còn để nguyên 2 lựa chọn mẫu → giữ như hiện tại (ô «Trụ sở · Đặc khu Phú Quốc», không ghi số).

## og:image — 04/12/2026 (xong)

Chị Hân gắn Ảnh đại diện `/cung-doc/` = ID 82415 `phu-quoc-island-hopping-tour.jpg` (800×450). Đặt làm OpenGraph Thumbnail mặc định Rank Math. Kết quả `og:image` / `twitter:image`:

| Trang | Ảnh |
|---|---|
| `/cung-doc/`, `/en/travel-guide/`, `/zh-hans/phu-quoc-travel-guide/` | island-hopping 800×450 |
| `/ko/phu-quoc-travel/` | ảnh riêng sao biển 1024×683 |
| Trang không ảnh (VD `/cookie-policy-eu/`) | tự dùng ảnh dự phòng island-hopping |
