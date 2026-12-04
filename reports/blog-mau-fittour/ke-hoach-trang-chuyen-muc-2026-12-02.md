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
