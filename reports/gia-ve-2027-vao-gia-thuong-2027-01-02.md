# Giá vé 2027 chuyển vào «giá thường» của gói — 02/01/2027 (chị Hân duyệt)

**Lỗi:** các gói vé có dòng «Giá theo lịch» từ 01/01/2027 trở đi (không có ngày kết thúc). Thẻ gói trên trang luôn in **giá thường**, trong khi tóm tắt đơn và máy chủ dùng giá lịch. Ví dụ Combo 2 Show: thẻ ghi 1.450.000đ, đơn 1.500.000đ. Tiền đơn vẫn đúng, chỉ chữ trên thẻ lệch.

**Cách sửa:** chép giá 2027 vào ô giá thường của gói (trang sửa sản phẩm bản tiếng Việt → tab ② «Bảng giá & Gói vé» → «Mở ▾» ở thanh gói), xoá dòng lịch đó, rồi Update. Ô «Loại gói dịch vụ» của theme tự cập nhật theo.

Bản dịch (EN/RU/ZH/KO/JA) không có ô giá: giá lấy từ gói tiếng Việt tương ứng.

## Đã đổi (giá cũ → giá mới, NL / TE)

**Vé Symphony of the Sea (64149)**

| Gói | Cũ | Mới |
|---|---|---|
| Combo 2 Show | 1.450.000 / 1.450.000 | 1.500.000 / 1.500.000 |
| Chill Show Bãi Biển | 800.000 / 800.000 | 900.000 / 900.000 |
| Dinner Show – CN đến T5 | 1.200.000 / 1.200.000 | 1.300.000 / 1.300.000 |
| Dinner Show – T6 & T7 | 1.300.000 / 1.300.000 | 1.400.000 / 1.400.000 |
| Night Paradise | 1.900.000 / 1.900.000 | 2.000.000 / 2.000.000 |
| Sun Paradise 2 ngày | 2.850.000 / 2.500.000 | 3.050.000 / 2.700.000 |
| Symphony of the Sea, Combo Kiss (2 vé) | không có dòng lịch | giữ 700.000 / 800.000 |

**Vé Cáp treo Hòn Thơm (558)**

| Gói | Cũ | Mới |
|---|---|---|
| Cáp treo 2 chiều + Buffet trưa | 1.150.000 / 900.000 | 1.170.000 / 900.000 |
| Hòn Thơm 1 chiều + Buffet Mango | 1.070.000 / 800.000 | 1.090.000 / 800.000 |
| Buffet trưa Mango | 390.000 / 290.000 | 420.000 / 300.000 |
| Vé cáp treo 2 chiều | không có dòng lịch | giữ 850.000 / 700.000 |

Giá mới lấy đúng số trong dòng lịch «Giá 2027 (wiki 04.1)» đã nhập trước đó. Không có gói nào có giá cao tuổi riêng hay dòng % của vé.

## Kiểm

| Việc | Kết quả |
|---|---|
| Tải lại trang sửa: ô giá mới, 0 dòng lịch; ô giá theme khớp | PASS |
| Trang thật 64149 · 6 ngôn ngữ (cả bản đang cache và bản mới): thẻ gói đúng giá mới, không còn «Giá thay đổi theo ngày» | PASS |
| Trang thật 558 · 6 ngôn ngữ: thẻ gói đúng giá mới | PASS (ZH bản cache chưa đo xong, ZH bản mới đúng) |
| Quét 13 vé tham quan khác: không còn vé nào có dòng lịch «từ 01/01/2027» | PASS |
| Đặt thử đơn | NOT TESTED — máy chủ đọc cùng ô giá, đơn trước đây đã tính 1.500.000đ theo lịch |

Chưa sửa (cần chị quyết): mô tả gói Combo 2 Show vẫn ghi «Tặng vé Cầu Hôn cho khách đi đến 31/12/2026…» (VI + EN). Tên sản phẩm 64149 vẫn «… 2026 – Bảng Giá Mùa 3» (thuộc SEO lock).
