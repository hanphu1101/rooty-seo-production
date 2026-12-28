# Cổng 1 · Dàn ý — 22 tiêu chí

Chấm từng dòng PASS/FAIL + một câu lý do. Ghi vào `04-outlines/<slug>/_gate.md`.
**Bắt buộc** (B) phải PASS hết. Còn lại cần ≥ 80%.
**Cách kiểm** (cuối mỗi dòng): [MÁY · mục] = máy chấm GEO đo, đạt là tính đạt · [AI] = AI đánh giá (chưa có thì người chấm) · [KẾT HỢP · mục] = máy/AI đưa bằng chứng, người duyệt mới tính đạt · [NGƯỜI] = chỉ người. Máy báo chưa đạt ở bản đang chấm thì không duyệt đạt được. N/A phải ghi lý do, không dùng N/A cho tiêu chí máy đo được.

## Ý định & phạm vi
1. (B) Ghi rõ **câu hỏi chính** của bài bằng đúng lời khách hỏi (VD: "Đi Hòn Thơm mất bao nhiêu tiền?"). [AI]
2. (B) **Một trang một câu hỏi.** Nếu dàn ý phủ quá rộng (> 20 H2 hoặc 2 ý định khác nhau) → tách bài. [KẾT HỢP]
3. (B) Xác định **loại trang**: cẩm nang địa điểm · bảng giá · so sánh · lịch trình · danh sách · trang tour/combo. [NGƯỜI]
   Loại «trang tour/combo» thì làm ở **trang sản phẩm** (giá theo wiki, lịch trình theo trang sản phẩm), không viết thành bài blog.
4. Có ghi **từ khoá chính + 5–15 từ khoá phụ** lấy từ `03-research/<slug>/`. [NGƯỜI]
5. Có ghi đối thủ đang top 3 và **AI Overview đang trả lời gì** cho câu hỏi chính. [NGƯỜI]

## Tiêu đề
6. (B) H1 chứa thực thể chính (tên địa điểm/tour) và khớp ý định. [AI]
7. (B) ≥ 60% H2 (cùng ngưỡng với máy chấm GEO) là **câu hỏi thật** khách gõ vào Google/ChatGPT (lấy từ "Mọi người cũng hỏi", gợi ý tìm kiếm, tách câu hỏi con). [MÁY · h2q]
8. (B) Không có H2 rỗng nghĩa: "Tổng quan", "Giới thiệu", "Kết luận", "Lời kết". [MÁY · empty]
9. Thứ tự H2 đi theo thứ tự khách cần biết: ở đâu → có gì → giá → đi thế nào → kinh nghiệm. [AI]
10. 7–20 H2/H3, độ dài dự kiến 500–2.000 từ (bài danh sách lớn có thể hơn, nhưng mỗi mục ngắn). [MÁY · len]

## Câu trả lời dự kiến
11. (B) Có **bản nháp 100–150 từ mở đầu** trả lời thẳng câu hỏi chính. [MÁY · open]
12. (B) Mỗi H2 có ghi chú **câu trả lời đầu tiên** sẽ là gì (đúng 1 trong 4 dạng: định nghĩa / cách làm / so sánh / có-không). [MÁY · ans]
13. Bài dạng thông tin có kế hoạch **bảng dữ kiện nhanh** (giá, giờ mở cửa, khoảng cách, thời điểm đẹp). [MÁY · table]

## Thứ chỉ Rooty có
14. (B) Ghi rõ ≥ 2 **điểm khác biệt** chỉ Rooty có: kinh nghiệm HDV bản địa, ảnh tự chụp, giá khách thực tế, mẹo né đông, giờ đẹp. [KẾT HỢP]
15. Có chỗ gắn **tour/combo Rooty phù hợp** (CTA tự nhiên, không chèn quảng cáo giữa đoạn trả lời). [KẾT HỢP]

## Dữ kiện & nguồn
16. Mọi dữ kiện dự định dùng đã có nguồn trong `03-research/<slug>/nguon.md`. [KẾT HỢP]
17. Dữ kiện dễ đổi (giá, lịch) được đánh dấu để kiểm lại ở trạm 4. [NGƯỜI]

## Liên kết
18. (B) Có 3–8 **link nội bộ** dự kiến tới bài/tour liên quan trên rootytrip.com (ghi URL thật, đã mở thấy trả 200, tour còn bán). [MÁY · ilink]
19. Có ≥ 1 nguồn ngoài uy tín để trích (trang chính thức, cơ quan du lịch, báo lớn). [KẾT HỢP · srcend]

## Trước khi viết (chống viết xong phải làm lại)
20. (B) **Đã kiểm trùng:** tra bảng Trang đích + GSC (truy vấn chính) xem rootytrip.com đã có URL nào nhắm cùng câu hỏi/từ khoá chưa. Ghi rõ URL đã kiểm. Đã có → **cập nhật bài cũ**, không viết bài mới (tránh tự cạnh tranh từ khoá). [NGƯỜI]
21. (B) **Vị trí trong bản đồ chủ đề:** ghi bài thuộc cụm nào, trang trụ cột của cụm là URL nào, và bài sẽ link lên trang trụ cột. [NGƯỜI]
22. (B) **Thứ tự trong cụm:** nếu bài cần link tới bài chưa có, ghi rõ bài đó vào hàng đợi trước hoặc ghi chú «gắn link khi bài X đăng» — không để link chết. [NGƯỜI]
