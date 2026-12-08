# Chẩn đoán rớt top — https://rootytrip.com
_Ngày 08/12/2026 · máy chạy tự động · nhãn **[ĐÃ KIỂM]** = đo chính xác, **[NGHI VẤN]** = máy đoán theo dấu hiệu, người đọc lại để xác nhận._

## ① Có rớt thật không?
[ĐÃ KIỂM] Số liệu 2025-08-08 → 2026-12-01 (481 ngày). 28 ngày gần nhất: 8519 lượt nhấp (+3.3% so 28 ngày trước). Đỉnh TB 7 ngày 993.9/ngày quanh 2026-03-05, hiện 284.0/ngày. → RỚT THẬT: giảm 71% so với đỉnh, bắt đầu khoảng 2026-03-28.

## ② Trùng đợt cập nhật thuật toán nào?
[ĐÃ KIỂM] Ngày bắt đầu rớt 2026-03-28 trùng với: **March 2026 core update** (2026-03-27 → 2026-04-08); **March 2026 spam update** (2026-03-24 → 2026-03-25).
→ Trùng **spam update**: ưu tiên lỗi kiểu thao túng (đổi năm giả, bài na ná nhau / trùng từ khoá, nội dung hàng loạt). Kiểm thêm Search Console → Thao tác thủ công.
→ Trùng **core update**: ưu tiên chất lượng — trải nghiệm thật, đúng ý định, chủ đề tập trung. Không xoá/viết lại hàng loạt; sửa dần và đo.

## ③ Kiểm từng giả thuyết trên toàn blog
Quét 366 bài (VI 201, EN 121, KO 17, RU 18, ZH 9) qua WordPress REST API + HTML công khai.

| # | Lỗi | Số bài | Nhãn | Vì sao ảnh hưởng thứ hạng |
|---|---|---|---|---|
| 1 | Trùng từ khóa | 12 | [NGHI VẤN] | Nhiều bài cùng tranh một nhóm từ khoá → Google không biết chọn bài nào, các bài kéo nhau xuống; nhiều trang na ná nhau còn gần với «trang cửa ngõ» trong chính sách spam. |
| 2 | Đổi năm giả | 5 | [ĐÃ KIỂM] | Năm mới chỉ nằm trên tiêu đề, thân bài không có thông tin năm đó → thao túng độ mới; dễ bị hạ ở các đợt spam/core. |
| 3 | Thiếu trải nghiệm | 31 | [NGHI VẤN] | Bài dài nhưng không có trải nghiệm thật → không khác nội dung tổng hợp; core update ưu tiên nội dung có trải nghiệm, thông tin riêng. |
| 4 | Lạc chủ đề | 12 | [NGHI VẤN] | Bài ngoài phạm vi Phú Quốc làm loãng chủ đề chính của site → giảm độ tin cậy chủ đề (topical authority). |
| 5 | Tác giả | 189 | [ĐÃ KIỂM] | Một người đứng tên phần lớn bài mọi ngôn ngữ, thiếu xác minh (schema Person, hồ sơ cá nhân) → tín hiệu E-E-A-T yếu. |
| 6 | Thương mại | 67 | [NGHI VẤN] | Nhiều link/CTA bán hàng trong bài thông tin → trải nghiệm đọc kém; thường không phải nguyên nhân chính. |
| 7 | Đa ngôn ngữ | 2 | [ĐÃ KIỂM] | Bài ngoại ngữ quá mỏng, bài đã gộp vẫn Published → rác chỉ mục, ảnh hưởng nhỏ. |

Tác giả: Lâm Thành Nguyên đứng tên 52% số bài (VI 98, EN 87, RU 3, ZH 1).

GEO (đã chấm 21 bài): điểm TB 53/100 · 0 bài qua đủ 4 cửa chặn · yếu nhất: #15 (1/21 đạt), #14 (2/21 đạt), #16 (3/21 đạt).

Chính sách spam có rủi ro: Nội dung sản xuất hàng loạt (Có rủi ro); Trang cửa ngõ (doorway) (Có rủi ro); Đổi năm / ngày cập nhật giả (Có rủi ro).

## ④ Thứ tự sửa đề xuất
1. **Trùng từ khóa** — 12 bài [NGHI VẤN]. Xem «Cần sửa gì» từng dòng ở tab B5 · Sửa lỗi từng trang.
2. **Đổi năm giả** — 5 bài [ĐÃ KIỂM]. Xem «Cần sửa gì» từng dòng ở tab B5 · Sửa lỗi từng trang.
3. **Thiếu trải nghiệm** — 31 bài [NGHI VẤN]. Xem «Cần sửa gì» từng dòng ở tab B5 · Sửa lỗi từng trang.
4. **Lạc chủ đề** — 12 bài [NGHI VẤN]. Xem «Cần sửa gì» từng dòng ở tab B5 · Sửa lỗi từng trang.
5. **Tác giả** — 189 bài [ĐÃ KIỂM]. Xem «Cần sửa gì» từng dòng ở tab B5 · Sửa lỗi từng trang.
6. **Thương mại** — 67 bài [NGHI VẤN]. Xem «Cần sửa gì» từng dòng ở tab B5 · Sửa lỗi từng trang.

Mỗi lần sửa: đổi trạng thái → «Đã sửa» (app tự chụp số liệu GSC làm mốc trước) → sau ≥ 4 tuần nhập GSC mới → «Đo hiệu quả», so với nhóm chưa sửa.

## Giới hạn của báo cáo
- Có số liệu GSC nên ① ② là đo thật.
- Nhãn NGHI VẤN cần người đọc lại bài trước khi sửa; máy có thể đoán sai.
- Chưa so trang nào rớt nhiều nhất: cần xuất GSC Trang 2 kỳ (so sánh) — xem B10 · Content audit.