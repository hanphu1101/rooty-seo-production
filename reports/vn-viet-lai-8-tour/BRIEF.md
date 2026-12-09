# Brief: viết lại trang tour tiếng Anh trên rootytrip.vn (09/12/2026)

Mục tiêu: mỗi trang tour .vn khác hẳn trang tương ứng trên rootytrip.com/en (trùng < 15% theo `do-trung.py`) và khác các trang .vn cùng nhóm, để hai domain không tự cạnh tranh từ khoá. Bản nháp, CHƯA đăng — chị Hân duyệt trước.

## Nguồn dữ kiện (chỉ dùng những gì có trong đây)
- `nguon/vn-<slug>.txt` — chữ đang hiển thị trên trang .vn (lịch trình, bao gồm, menu, chính sách, điểm đón). ĐÂY là nguồn sự thật cho tour .vn.
- `nguon/gia-the-tour-vn.json` — giá đang hiện trên thẻ tour .vn («$65 from $60» = giá gốc $65, giá bán từ $60). Tour không có trong file → KHÔNG ghi giá, viết «Price on request — message us on WhatsApp/Zalo (+84) 915 708 328».
- `nguon/com-<slug>.txt` — trang .com/en tương ứng: chỉ để ĐỐI CHIẾU, không chép câu, không lấy dữ kiện từ đây.
- `nguon/cap-doi-chieu.json` — cặp .vn ↔ .com.

## Góc viết
Khách nước ngoài đang ở Phú Quốc, muốn đặt đi trong vài ngày tới. Nhấn mạnh những điều CÓ trong nguồn: đón tại khách sạn (ghi đúng như nguồn: «door-to-door pickup» / «pickup on request» — chỉ ghi «free» nếu nguồn ghi miễn phí), hướng dẫn viên nói tiếng Anh (nếu nguồn có), số chỗ giới hạn (nếu nguồn ghi «Limited Quantity»), chính sách huỷ đúng như nguồn.

## CẤM (luật đã chốt của Rooty)
- Không ghi năm (2026/2027) ở bất cứ đâu.
- Không «instant confirmation», «best price», «cheapest», «24/7», «#1», «guaranteed», «small group» (trừ khi nguồn ghi đúng vậy), không «official partner».
- Không bịa: giá, giờ, số chỗ, khoảng cách, số khách, lời khách, tên HDV, đánh giá sao. Thiếu dữ kiện thì bỏ, hoặc ghi `[CẦN KIỂM CHỨNG]`.
- Không viết lời kể ngôi thứ nhất của HDV Lâm Thành Nguyên.
- Liên hệ của .vn: WhatsApp/Zalo/hotline (+84) 915 708 328. Không dùng số 088.606.8886 (của .com).
- Show ONCE chỉ diễn ở VinWonders, không thuộc Grand World.
- Tiếng Anh tự nhiên, không sáo («unforgettable», «hidden gem», «paradise», «breathtaking», «only 1% discover»…).

## Khung bài (áp cho ô Description)
1. `<p class="quick-summary">` Tóm tắt nhanh 50–70 từ: tour gì, đi đâu, bao lâu, gồm gì, giá từ bao nhiêu (nếu có), đón ở đâu.
2. 3–5 `<h2>` là câu hỏi thật khách gõ (vd «What does the half-day snorkeling trip include?»). Câu đầu sau mỗi H2 là câu trả lời thẳng 40–50 từ, đoạn tự đứng được (có tên tour/địa điểm, không «this», «as mentioned»).
3. Một `<table>` so sánh ở giữa bài: tour này với 2–3 tour .vn gần giống (cột: tour, thời lượng/giờ, điểm chính, giá từ — lấy từ `gia-the-tour-vn.json`, không có thì «on request»). Link tour khác dạng `https://rootytrip.vn/tour/<slug>/`.
4. `<h2>Frequently asked questions</h2>` + 4–5 `<h3>` câu hỏi, trả lời mở sẵn dưới mỗi H3, < 50 từ. Không accordion, không schema FAQ.

## Đầu ra: một file `ban-moi/<slug>.json` cho mỗi tour
```json
{
  "slug": "...",
  "name": "H1 mới (khác hẳn tên cũ và tên trang .com)",
  "rank_math_title": "≤ 60 ký tự, không năm",
  "rank_math_description": "140–155 ký tự",
  "short_description": "<ul><li>…</li></ul> 3–5 dòng điểm nhấn (Highlights) viết mới",
  "description": "HTML theo khung trên",
  "tour_plan": [{"title": "giữ đúng tiêu đề mục cũ, vd Tour includes", "description": "HTML viết lại — Itinerary giữ đúng giờ và điểm dừng của nguồn nhưng câu chữ mới"}],
  "do_trung": {"vs_com": "x%", "vs_cac_ban_vn_khac": "y%"},
  "can_kiem_chung": ["liệt kê mọi chỗ còn nghi"]
}
```
`tour_plan`: đúng số mục và thứ tự tiêu đề như mục «Tour plan» trong nguồn (Tour includes / Itinerary / Menu / Note…).

## Tự kiểm trước khi xong
- Ghép name + short_description + description + tour_plan thành một file .txt tạm, chạy: `python do-trung.py <tạm.txt> nguon/com-<slug-com>.txt nguon/vn-<slug>.txt` và với bản mới của tour khác cùng nhóm. Mục tiêu: < 15% so với .com; < 15% so với các bản .vn mới khác. Không đạt thì viết lại.
- Rà lại danh sách CẤM.
