# Rà soát thẻ giá 36 tour rootytrip.vn — 09/12/2026

Thẻ giá theme lấy từ trường riêng của sản phẩm: `gia_goc` (giá gốc, số gạch), giá «from» = giá vé người lớn thấp nhất trong ô chọn vé (`loai_ve_N_ve_nguoi_lon`); `gia_km` hiện không thấy hiển thị. Giá WooCommerce giữ 0 USD (không đụng).

**Sửa nhầm của em trước đây:** báo cáo ngày 09/12 ghi tour đảo private (`phu-quoc-island-snorkeling`) có thẻ «$40 from $37» — SAI: script đọc nhầm thẻ tour Rạch Vẹm bên cạnh. Tour này **không có trường giá nào**. Bài đã đăng không ghi con số này.

## Đã sửa
| Tour | Trước | Sau |
|---|---|---|
| Symphony of the Sea night tour (2802) | gia_goc 45 · vé người lớn 50 → thẻ «$45 from $50» (giá bán > giá gốc) | gia_goc **50** · vé người lớn **45** → thẻ «$50 from $45» (theo brief «đảo lại»); trẻ em giữ $36 |
| Tour đảo private (1425) | không có giá nào | 14 loại vé theo mức nhóm (wiki 02.1 V4 ÷ 26.000đ, chị Hân chốt tỷ giá) — 22+ khách $27 đứng đầu vì **theme lấy giá loại vé đầu tiên làm «from»** → thẻ «from $27»; bảng giá bậc thang 23 mức + «24 khách trở lên» chèn trong bài |

Ghi chú: giá «from» trên thẻ = giá vé người lớn của **loại vé đầu tiên** (không phải thấp nhất) — khi nhập vé phải để loại rẻ nhất lên đầu.

## Lỗi còn lại (chưa sửa — cần chị quyết)
| # | Tour | Lỗi | Đề xuất |
|---|---|---|---|
| 1 | 7 tour có dòng «Private Tour» 0/0 (VinWonders+Safari, Hon Thom canoe, Hon Thom 1-day, Symphony, VinWonders+Grand World, Rach Vem, Khem Beach) | Ô đặt vé hiện «Private Tour $0» | Bỏ dòng Private khỏi ô vé (khách nhắn WhatsApp để báo giá riêng), hoặc nhập giá riêng |
| 2 | Mọi tour | Ô đặt vé luôn hiện «Older person: $0 (Over 60)» — chị đã chốt không có giá người cao tuổi | Cần ẩn dòng này trong template theme (không sửa được bằng trường sản phẩm) |
| 3 | phu-quoc-yacht-tour (2879) | `gia_km` = 40 lẻ loi, không có gia_goc; vé 73/77/1000 | Xoá gia_km hoặc nhập gia_goc |
| 4 | sunset-town-tickets (612) | Vé Cầu Hôn «Before 4:00 PM & After 8:30 PM» $4 | Trái quy định đã chốt (100.000đ một giá, vào 07:00–17:30 hoặc sau 20:15) — sửa tên vé + giá USD tương ứng |
| 5 | 13 tour không có giá nào (combo 4N3Đ/5N4Đ, các tour lặn, fishing, sunset, cable car…) | Thẻ không hiện giá | Nhập giá «from» khi có giá USD; 3 tour ngưng chạy để trống |
| 6 | southern-phu-quoc-island-tour (69), grand-world-phu-quoc-tour (71) | Có gia_goc ($40, $35) nhưng không có ô vé | Thẻ chỉ hiện giá gạch, không có giá bán |
| 7 | So với wiki | Wiki chỉ có giá **VNĐ**; .vn bán **USD** → không đối chiếu được nếu chưa có tỷ giá/bảng giá USD | Cần tỷ giá hoặc bảng giá USD của .vn |

## Bảng đầy đủ (gia_goc | gia_km | vé: tên/người lớn/trẻ em/người già)
Xem dữ liệu xuất ngày 09/12/2026 trong phiên làm việc (36 sản phẩm publish).

## Giá tour riêng (private) — đã nhập 09/12/2026 (chị Hân: chỉ 5 tour)
Quy đổi 1 USD = 26.000đ, làm tròn đô. Mỗi mức số khách là 1 dòng «Private tour · N guests (price per guest)» sau dòng Join-in (thẻ «from» vẫn lấy giá ghép vì Join-in đứng đầu).

| Tour | Nguồn giá | 2 khách | Đoàn lớn nhất |
|---|---|---|---|
| 3 Islands by Speedboat (66) | 02.1 V4 | $135 | 22+ khách $27 |
| Rạch Vẹm (544) | 02.6 VLAND_RV | $100 | 25+ khách $29 |
| Hòn Thơm cano + cáp treo + buffet (501) | 02.2 V2 + combo cáp treo 1 chiều + Mango (04.1) | $176 | 24+ khách $58 |
| VinWonders + Safari (3462) | 02.7 VLAND + combo VinWonders & Safari + suất 350K (04.2) | $131 | 25+ khách $79 |
| VinWonders (trang «VinWonders & Grand World», 554) | 02.7 VLAND + VinWonders + buffet 350K (04.2) | $115 | 25+ khách $63 |

Trẻ em 1 m–1 m 39: nửa giá land + vé trẻ em theo 04.1/04.2. Ưu đãi tour riêng từ 10 khách (giảm 10%), phụ thu đón khu xa, ngày lễ chưa đưa vào giá trên web — báo khi chốt.
Đã gỡ dòng «Private Tour $0» ở: Hon Thom Cable Car 1 Day (512), Symphony night tour (2802), Khem Beach & Sunset Town (73). Phép kiểm 8/8, Nhật ký .vn.
