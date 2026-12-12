---
name: rooty-chan-doan
description: Chẩn đoán vì sao rootytrip.com (hoặc một website WordPress khác) rớt top — một câu là chạy đủ 4 bước: GSC tìm ngày rớt, đối chiếu đợt cập nhật thuật toán chính thức của Google, quét toàn bộ bài blog tìm 10 loại lỗi nội dung (đổi năm giả, thiếu trải nghiệm, lạc chủ đề, trùng từ khoá, chèn thương mại, đa ngôn ngữ/mỏng, link tự thân, tác giả, nói quá/tiêu đề giật gân, mở bài dài) kèm GEO + chính sách spam, rồi xếp thứ tự sửa. Mọi kết luận gắn nhãn ĐÃ KIỂM / NGHI VẤN. Dùng khi người dùng nói "rớt top", "tụt hạng", "mất traffic", "tìm lý do rớt", "chẩn đoán", "source context", "vì sao blog không lên".
---

# Chẩn đoán rớt top

Nguyên tắc: **không kết luận nguyên nhân khi chưa có số liệu**. Lỗi đang có ≠ lý do rớt. Mọi câu trong báo cáo gắn nhãn
**[ĐÃ KIỂM]** (đo được, có số) hoặc **[NGHI VẤN]** (suy luận — phải đọc lại trang trước khi khẳng định). Không bịa số.

## 0. Web bị phạt / mất index — rà 6 việc này trước khi sửa từng bài
Nguồn: bài chia sẻ kinh nghiệm cứu web trong nhóm SEO (chị Hân gửi 12/12/2026), không phải tài liệu Google. Làm theo thứ tự:
1. **Server có chặn bot không.** Nhiều nhà cung cấp hosting/CDN tự chặn bot. App chỉ kiểm robots.txt (mục T02), chưa kiểm tường lửa. Kiểm thêm bằng tay: tải trang chủ + 1 bài với User-Agent Googlebot và User-Agent trình duyệt rồi so mã trả về (403/429/503 hay trang thử thách = đang chặn). Đối chiếu GSC → Cài đặt → Thống kê thu thập dữ liệu và Kiểm tra URL → Kiểm tra URL đang hoạt động. [ĐÃ KIỂM] chỉ khi có mã trả về hoặc số liệu GSC.
2. **Cấu trúc chủ đề trước, nội dung sau.** Vẽ mindmap cụm chủ đề (B3 · Cụm chủ đề & silo): trang trụ → bài con, mỗi bài một ý định tìm kiếm.
3. **Nội dung rác** = bài không nằm trong cây ở bước 2: viết lại cho vào đúng cụm, gộp + 301, hoặc noindex/410 (bảng hành động trong `quy-trinh/04-ra-soat-noi-dung-cu.md`). Người duyệt từng đợt.
4. **Ảnh trùng lặp:** ảnh tải từ Google/web khác → thay bằng ảnh thật Rooty tự chụp (ảnh đoàn, HDV, điểm đến), hạn chế tối đa ảnh AI. Kiểm nghi trùng bằng Google Lens / tìm ảnh ngược. Không tự xoá ảnh trên web, chỉ lập danh sách.
5. **Thông tin thương hiệu đúng và đủ:** so mọi trang (giới thiệu, chân trang, hồ sơ tác giả, Google Business, OTA) với `00-context/brand.md`. Tìm chỗ khai sai (số năm, số khách, giải thưởng, «số 1» không nguồn) và chỗ thiếu (giấy phép, MSDN, địa chỉ, hotline, đội ngũ). Chưa có xác nhận thì ghi `[CẦN KIỂM CHỨNG]`, không bịa để lấp chỗ thiếu.
6. **Trang sự thật hiện ra cho người đọc**, theo các trường schema.org đòi hỏi (Organization/TravelAgency: tên, địa chỉ, liên hệ, giấy phép, người sáng lập, đội ngũ; tác giả Person: tên, kinh nghiệm, hồ sơ). Gồm quy trình sản xuất nội dung, chính sách khách hàng (huỷ/đổi/hoàn, thanh toán), thông tin đội ngũ (`quy-trinh/05-noi-dung.md` mục 13). Thông tin phải nằm trên trang, không chỉ trong schema; schema theo luật trong `CLAUDE.md`.

Giai đoạn cứu web chưa làm backlink: link rác Google tự lọc, không cần disavow trừ khi GSC báo thao tác thủ công.

**Xem theo thư mục.** Google ngày càng hạ riêng từng khu vực (Lily Ray, 12/2026): so GSC theo `/` (bài VI), `/en/`, `/ko/`, `/ru/`, `/zh-hans/`, `/ja/`, `/san-pham/`, trang tour/combo. Chỉ blog hay một ngôn ngữ rớt → khoanh vùng nguyên nhân ở khu vực đó (thường là nội dung làm hàng loạt hoặc bản dịch). Kiểm thêm nhịp đăng bài: có đợt nào đăng dồn trước ngày rớt không.
**Kỳ vọng phục hồi:** thường tính bằng tháng, có khi ~1 năm (kinh nghiệm Lily Ray, không phải số của Google). Không xoá hàng loạt vội trước một đợt cập nhật — Google cần thời gian đánh giá lại. Sửa theo đợt, đo, rồi đi tiếp.

## 1. Chạy chẩn đoán tự động (app)
App ở `app/server.py` (cổng 8010). Kiểm app có chạy không: `curl -s http://localhost:8010/api/config`.
- Chưa chạy → chạy nền: `python -X utf8 app/server.py` (đợi ~5 giây).
- Bắt đầu: `curl -s -X POST http://localhost:8010/api/chandoan/run -H "Content-Type: application/json" -d "{\"site\":\"\"}"`
  (để trống = SITE_URL trong `.env`; website khác thì ghi tên miền — chỉ ra báo cáo, không nạp bảng sửa lỗi).
- Theo dõi: `curl -s http://localhost:8010/api/job/chandoan` mỗi ~20 giây tới khi `running` = false (2–3 phút).
- Đọc báo cáo: `curl -s http://localhost:8010/api/chandoan/last` → trường `md`; file đầy đủ ở `reports/chan-doan-rot-top-<host>-<ngày>.md`.

Không mở được app → chạy thẳng bộ quét (bước ③ không có GSC):
```bash
cd app && python -X utf8 -c "import blogscan as B, json; i,o,s=B.scan('https://rootytrip.com'); print(json.dumps(s, ensure_ascii=False)); json.dump(i, open('../reports/du-lieu/blogscan.json','w',encoding='utf-8'), ensure_ascii=False)"
```

## 2. Đọc lại phần NGHI VẤN (việc của bạn, máy không làm được)
Với 3 loại NGHI VẤN đứng đầu bảng ③: mở 3–5 bài mỗi loại (danh sách trong `/api/t/sualoi`, lọc «Loại lỗi», hoặc tab B5 · Sửa lỗi từng trang) và đọc:
- **Thiếu trải nghiệm**: có đoạn nào chỉ Rooty viết được (HDV kể, giá khách thực trả, mẹo, ảnh tự chụp)? Có → «Không phải lỗi».
- **Lạc chủ đề**: bài có thật sự ngoài Phú Quốc không, hay chỉ tiêu đề không ghi?
- **Trùng từ khoá**: các bài trong cụm có cùng trả lời một câu hỏi không? Có số liệu GSC Truy vấn × Trang (B10 · Xung đột từ khoá) thì dùng — đó mới là bằng chứng.
- **Thương mại**: đọc thấy bán hàng gượng không?
- **Nói quá**: câu «số 1 / rẻ nhất / cam kết 100%» có bằng chứng (hợp đồng, số đánh giá + tháng/năm, link chính sách) không? Có → «Không phải lỗi».
- **Mở bài dài**: 100–150 từ đầu đã trả lời thẳng câu hỏi chính / nêu giá chưa?
Ghi kết luận từng loại: «xác nhận x/y bài».

## 3. Trả lời người dùng (tiếng Việt, ngắn, có cấu trúc)
1. **Có rớt thật không, từ ngày nào** — [ĐÃ KIỂM] nếu có GSC; nếu chưa có thì nói thẳng và hướng dẫn xuất GSC file Ngày 6 tháng → nhập ở tab B10.
2. **Trùng đợt cập nhật nào** của Google (tên, ngày) → nghĩa là nên ưu tiên nhóm lỗi nào (spam update → thao túng; core update → chất lượng; không trùng → kỹ thuật / đối thủ / mùa vụ).
3. **Bảng lỗi** theo thứ tự ưu tiên: loại lỗi · số bài · nhãn · vì sao ảnh hưởng · kết quả bạn đọc lại ở bước 2.
4. **Việc sửa** top 3–6, chỉ chỗ «Cần sửa gì» ở tab B5; nhắc quy trình đo trước/sau (đổi «Đã sửa» → sau 4 tuần nhập GSC → «Đo hiệu quả»).
5. **Giới hạn**: cái gì chưa kiểm được và cần số liệu gì.

Không tự sửa website, không gửi gì ra ngoài. Ghi một dòng vào `log.md` nếu đang chạy trong dây chuyền.
