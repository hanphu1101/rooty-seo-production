# Cổng 2 · Bản nháp — 25 tiêu chí

Chấm từng dòng PASS/FAIL + một câu lý do. Ghi vào `05-drafts/<slug>/_gate.md`.
**Bắt buộc** (B) phải PASS hết. Còn lại cần ≥ 80%.
**Cách kiểm** (cuối mỗi dòng): [MÁY · mục] = máy chấm GEO đo, đạt là tính đạt · [AI] = AI đánh giá (chưa có thì người chấm) · [KẾT HỢP · mục] = máy/AI đưa bằng chứng, người duyệt mới tính đạt · [NGƯỜI] = chỉ người. Máy báo chưa đạt ở bản đang chấm thì không duyệt đạt được. N/A phải ghi lý do, không dùng N/A cho tiêu chí máy đo được.

## Mở đầu & cấu trúc
1. (B) 100–150 từ đầu sau H1 **trả lời thẳng** câu hỏi chính. Không kể chuyện, không "Phú Quốc là hòn đảo xinh đẹp…". [MÁY · open]
2. (B) Đúng cấu trúc H1/H2/H3 đã duyệt ở cổng 1 (nếu đổi phải ghi lý do). [NGƯỜI]
3. (B) **Câu đầu sau mỗi H2 là câu trả lời** 40–50 từ, đúng dạng (định nghĩa / cách làm / so sánh / có-không). [MÁY · ans]
4. (B) Mỗi H2 **cắt rời vẫn hiểu**: nhắc lại tên thực thể, không "điều này", "như trên", "nơi đây" ở câu đầu. [MÁY · stand]
5. Đoạn 40–170 từ; không có đoạn dài > 200 từ liền. [AI]
6. Bài thông tin có **bảng dữ kiện nhanh** ở nửa trên bài. [MÁY · table]

## Dữ kiện
7. (B) Không có dữ kiện bịa: mọi giá, giờ, khoảng cách, năm đều có trong `nguon.md` hoặc đánh dấu `[CẦN KIỂM CHỨNG]`. [KẾT HỢP]
8. Câu chứa số là **câu hoàn chỉnh, trích được** (chủ ngữ – động từ – số – đơn vị). [MÁY · facts]
9. Mật độ dữ kiện vừa phải: khoảng ≥ 3 dữ kiện cụ thể / 100 từ ở phần trả lời, không nhồi. [AI]
10. Số liệu quan trọng có **nguồn + tháng/năm** ngay sau câu. [KẾT HỢP]
11. Có ít nhất 1 **trích dẫn** (lời HDV, khách, cơ quan chức năng) khi phù hợp. [AI]

## Giá trị riêng
12. (B) Có ≥ 2 đoạn **chỉ Rooty viết được** (kinh nghiệm dẫn đoàn, mẹo thực tế, giá khách đã trả, giờ đẹp). [KẾT HỢP]
13. Test ngược: tóm tắt top 5 Google rồi đưa qua AI **không ra** được bài này. [AI]
14. Kinh nghiệm nằm **trong nội dung** ("Khi dẫn đoàn tháng 6…"), không chỉ trong box tác giả. [KẾT HỢP]
22. (B) **Thông tin mới (information gain):** có ≥ 1 dữ kiện, số liệu hoặc góc nhìn mà top 5 Google và AI Overview chưa có (lấy từ mục «chỗ thiếu» ở `03-research/<slug>/`). Ghi rõ đó là câu nào trong `_gate.md`. Chỉ trả lời đúng, đủ như top 5 mà diễn đạt khác → FAIL. Không chấm bằng cách đếm chữ «chúng tôi / Rooty»: máy chỉ chỉ ra câu nghi là thông tin riêng, người xác nhận. [KẾT HỢP]
23. **Tự tay trải nghiệm (first-hand):** ưu tiên «Rooty đã…», «trong các đoàn anh Nguyên dẫn tháng 6…» hơn «theo thống kê…». Mọi con số về đoàn, khách, chuyến phải lấy từ dữ liệu thật của Rooty (phiếu HDV, đơn hàng, Lark) và ghi nguồn; không có số thật thì kể định tính, **không bịa số** (xem luật 28/11 trong `CLAUDE.md`). [KẾT HỢP]

## Giọng & đọc
15. Đúng giọng trong `00-context/giong-van.md`; xưng hô nhất quán. [AI]
16. Không "mùi AI": không "Hãy cùng khám phá", "không thể bỏ qua", "thiên đường", "đắm chìm", "trải nghiệm tuyệt vời" lặp lại; không mở/kết bằng câu sáo; không đoạn «Kết lại / Tóm lại / Nhìn chung» lặp lại ý đã nói — bài dừng ở ý cuối có ích (CTA hoặc mẹo). [KẾT HỢP · style]
17. Không nhồi từ khoá (từ khoá chính tự nhiên, không > 1 lần/100 từ). [AI]

## Chuyển đổi & liên kết
18. CTA tour/combo Rooty **đặt sau phần trả lời**, không cắt ngang đoạn trả lời đầu. [AI]
19. 3–8 link nội bộ với anchor mô tả rõ (không "tại đây"). [MÁY · ilink]
20. Bài liệt kê: không tự xếp Rooty #1 khi không có phương pháp chấm công khai. [MÁY · rank]

## Hoàn thiện
21. Có meta title (45–60 ký tự, có lý do để nhấp) + meta description (120–155 ký tự, mô tả đúng nội dung) + sapo vàng 1 câu ngắn; có gợi ý FAQ 3–5 câu (nếu trang hợp). [AI]
24. (B) Có mục **nguồn tham khảo cụ thể ở cuối bài** (nguồn chính quyền, cơ quan du lịch, đơn vị vận hành, báo uy tín), không nguồn giả. [KẾT HỢP · srcend]
25. (B) Bản đăng sạch: không sót Markdown, không ghi chú biên tập nội bộ, không link `utm_source=chatgpt.com`, không cụm sáo rỗng AI (danh sách ở `quy-trinh/13-quy-tac-content.md` mục 9). [MÁY · clean25]
