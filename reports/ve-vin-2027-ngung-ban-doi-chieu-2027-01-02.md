# Đối chiếu web với thông báo «Vé Vin 2027: 12 loại NGƯNG BÁN, 4 loại hỏi Điều hành, xe Zoo Tram 150.000» — 02/01/2027

Nguồn: thông báo công ty (áp dụng từ 02/01/2027, người chịu trách nhiệm: Lê Văn Hiển), wiki 04.2 và 04.1.

Cách kiểm:
- Đọc các gói đang bán trên trang vé VinWonders (1524), Safari (1525), Grand World (58845).
- Quét chữ 242 trang sản phẩm đang bán (6 ngôn ngữ), tìm: lối vào ưu tiên / Fastpass, xe Buggy, Zoo Tram, Deep Sea, set menu, «Trọn Vị / Hết Ý», combo Tinh Hoa / Venice + Bảo Tàng Gấu, Bavaria.

**Chưa sửa gì trên web.**

## Cần sửa

| # | Chỗ trên web | Vấn đề | Đề xuất |
|---|---|---|---|
| 1 | Vé Safari (1525) + bản dịch EN 24349 · KO 58839 · ZH 66370 · RU 66436 (· JA nếu có): gói **«Vé Safari + xe Zoo Tram + lối vào cổng ưu tiên»** 1.200.000 / TE 960.000, đang có «Thanh toán ngay» | Thuộc danh sách NGƯNG BÁN (bán thay: vé Safari) | Xoá gói này ở bản Việt **và** cùng lúc ở 5 bản dịch. Bản dịch dò gói theo tên gốc hoặc theo thứ tự, xoá lệch sẽ lấy nhầm giá gói kế bên. Kiểm lại từng ngôn ngữ |
| 2 | Vé Safari VI + EN, mục «Không bao gồm»: «xe điện (100.000 đ/khách)» / «electric buggy (100,000 VND per guest)» | Bảng mới: xe Zoo Tram mua lẻ **Net** người lớn 150.000, trẻ em 100.000 | Net không lên web. Cần giá bán lẻ cho khách, hoặc bỏ số tiền, chỉ ghi «xe điện nội khu: khách tự mua tại cổng» — chị chọn |

## Cần chị xem

- Tour Safari – VinWonders 1 ngày (85570), lưu ý tour riêng: «Chưa gồm Combo vé VinWonders & Safari 1 ngày + set menu / buffet 350K: 1.760.000đ / người lớn, 1.210.000đ / trẻ em».
  - Buffet 350K vẫn bán, nhưng chữ «set menu» có thể bị hiểu là set 500K tại Safari (loại HỎI ĐIỀU HÀNH).
  - Đề xuất ghi rõ «+ buffet 350K».

## Không bị ảnh hưởng (đã kiểm)

- Trang vé không bán: VinWonders + Buggy + ưu tiên, combo 1 ngày + Zoo Tram + Buggy, Buggy / Fastpass lẻ, combo Tinh Hoa + Gấu, Venice + Gấu, gói Daily Tour Grand World Trọn Vị / Hết Ý, các gói set menu Deep Sea 800K / Âu 1.500K / Safari 500K.
  - VinWonders chỉ có 2 gói: vé 1 ngày, combo VinWonders + Safari.
  - Grand World chỉ có 3 vé lẻ.
- «Deep Sea» ở combo 70594, 31293, 28769, EN 33945 chỉ là tên nhà hàng trong bài giới thiệu.
- «set menu» ở các tour / combo khác là bữa ăn trong tour.
- Venice + Bảo Tàng Gấu ở nhiều tour là điểm tham quan trong lịch trình, không phải combo vé.
- Bavaria: vé Symphony chỉ ghi giờ mở cửa nhà hàng Sun Bavaria, không hứa bàn sát biển.
- Grand World bản EN ghi «electric buggy inside the grounds (100,000 VND per guest)». Thông báo không nhắc xe điện Grand World → giữ.
- 2 combo Grand World (chèo thuyền + Tinh Hoa Việt Nam) đổi giá Net: web không bán combo này.

---

## Đã sửa (chị Hân duyệt «okie», 02/01/2027)

| Việc | Chỗ sửa | Kiểm trang thật (không đăng nhập, không cache) |
|---|---|---|
| Xoá gói «Vé Safari + xe Zoo Tram + lối vào cổng ưu tiên» | Vé Safari VI 1525, EN 24349, KO 58839, ZH 66370, RU 66436, JA 82073: xoá dòng gói thứ 3 trong «Danh sách gói vé» và dòng tương ứng trong ô «Loại gói dịch vụ» của theme. Thứ tự các gói ở 6 ngôn ngữ giống nhau, bản dịch EN/KO/ZH/RU/JA có ghi tên gói gốc | 6/6 ngôn ngữ còn 3 gói: Vé Safari 950.000 · Combo Safari + VinWonders 1.500.000 · Night Safari 950.000 · PASS |
| Dòng xe điện ở «Không bao gồm» (gói Vé Safari) | VI «xe điện nội khu (khách tự mua tại cổng)» · EN «in-park electric buggy (buy at the gate)» · KO «공원 내 전동카(게이트에서 직접 구매)» · ZH «园内电瓶车（在园区入口自行购票）» · RU «электрокар по парку (билет покупается на входе)» · JA «園内電動カート（入口で各自購入）» | không còn «100.000 đ/khách» · PASS |
| Tour Safari – VinWonders 1 ngày (85570) | Ô tên vé đi kèm (bảng giá đặt tour, bản VI): «Combo vé VinWonders & Safari 1 ngày + buffet 350K». Bảng dịch của snippet tour trong ngày #88097 đổi theo (`i18n.json` + `wpcode-tour-trong-ngay.php`, chèn đúng chữ vào #88097 trên web) | 6/6 ngôn ngữ ghi buffet 350K, không còn «set menu» · PASS |

- Đã xoá cache WP Rocket tất cả ngôn ngữ.
- Trang tour 3 đảo, 4 đảo (EN), vé Safari trả 200, không lỗi.
- Đặt thử vé Safari: NOT TESTED. Gói còn lại không đổi giá.

Ghi chú: code #88097 trên web dài hơn file `wpcode-tour-trong-ngay.php` trong repo 99 ký tự (có sửa trên web chưa đưa về repo, hoặc ngược lại). Lần này chỉ thay đúng 11 chỗ chữ, không dán đè cả khối. Lần dựng lại #88097 từ repo cần đối chiếu trước.
