# Rà soát toàn web rootytrip.com · 30/11/2026

Phạm vi rà:
- 737 URL trong sitemap (VI/EN/KO/RU/ZH, gồm bài, trang, sản phẩm, danh mục) và 252 link nội bộ nằm ngoài sitemap;
- quét lại 381 bài bằng máy quét 8 loại lỗi của app;
- đối chiếu với B5 · Sửa lỗi từng trang và B11 · Nhật ký thay đổi;
- số liệu index lấy từ app, kiểm ngày 17/11/2026.

## Kết luận nhanh

**Kỹ thuật đã sạch.** Còn vài việc nhỏ, rủi ro thấp, làm trong 1–2 buổi. **Nội dung** còn nhiều dòng «Mới», nhưng phần lớn cần câu trả lời của người (anh Nguyên, chị duyệt) hoặc là cảnh báo chung của cả web, không sửa từng trang được.

**452 thay đổi đã làm đều mới trong 12 ngày (18–30/11)**, chưa thay đổi nào đủ 4 tuần để chốt hiệu quả. Đề xuất: làm nốt nhóm việc nhanh ở mục 1, rồi **chuyển sang đo**. Trong thời gian đo, không sửa lớn các bài đang nằm trong kỳ đo.

## 1. Việc nhanh nên làm trước khi đo

| # | Việc | Số trang | Ghi chú |
|---|---|---|---|
| 1 | **Năm 2026 trên tiêu đề SEO nhưng thân bài không có dữ liệu 2026** | 21 (6 EN, 6 KO, 7 RU, 2 ZH) | Vi phạm luật «cấm chỉ đổi năm trên tiêu đề». Cách nhanh: bỏ «2026» khỏi tiêu đề SEO (Rank Math), không đụng thân bài |
| 2 | **Địa chỉ công ty cũ** «Suoi May intersection, Duong To, Kien Giang» | 5 trang + /ko/kakaotalk/ | /en/western-travel/, /phu-quoc-don-tau-du-lich-bien-5-sao-cho-2100-khach-quoc-te/, /en/career-opportunity/, /en/product/phu-quoc-3d2n-tour-package-vinwonders/, /ko/kakaotalk/. Địa chỉ đúng: 191 Trần Hưng Đạo, KP Cửa Lấp, Đặc khu Phú Quốc, An Giang (NAP lệch là điểm trừ local SEO) |
| 3 | **Link nội bộ trỏ vào URL đã chuyển hướng** | 43 URL, ~890 lượt link | Phần lớn là link trên menu hoặc sidebar: /kinh-nghiem-du-lich-phu-quoc/ (25 trang), /phu-quoc-choi-gi/ (24), /phu-quoc-an-gi/ (24) → sửa thẳng sang URL đích. Link /gio-hang/ trên header chuyển hướng ở cả 737 trang: xem có cố ý không |
| 4 | Thiếu meta description | 5 | 4 bài RU (/ru/phu-quoc-travel-experiences/, /ru/chem-zanyatsya-na-fukuoke/, /ru/chto-poest-na-fukuoke/, /ru/gde-ostanovitsya-na-fukuoke/) + /cookie-policy-eu/ |
| 5 | H1 không đúng 1 | 9 | Trang chủ RU, ZH không có H1. /ko/kakaotalk/ có 5 H1. 6 trang liên hệ/chính sách có 2 H1 |
| 6 | Tiêu đề trùng | 1 cặp | «Privacy Policy - Rooty Trip» |
| 7 | **Google báo lỗi 5xx khi thu thập** (17/11) | 3 bài | /an-uong-phu-quoc/, /kinh-nghiem-phu-quoc/, /zh-hans/phu-quoc-beaches/ (22 nhấp). Nay trả 200, nhưng trang chưa có cache mất ~3,7 giây mới phản hồi → xin Google lập chỉ mục lại; nên xem tốc độ máy chủ |
| 8 | «Đã thu thập – chưa lập chỉ mục» | 2 bài | /o-dau-phu-quoc/, /phu-quoc-mien-visa-co-gi-hot/ → xin lập chỉ mục lại sau khi sửa |

Không có lỗi:
- 737/737 URL trong sitemap trả 200;
- không trang noindex nào nằm trong sitemap;
- canonical đều trỏ về chính trang;
- 0 link nội bộ hỏng (404).

## 2. Nội dung: tình trạng B5 sau khi quét lại

| Loại lỗi | Còn «Mới» | Ghi chú |
|---|---|---|
| Tác giả | 174 | **Cảnh báo chung của cả web**, không phải lỗi từng trang: 51% số bài (VI 104, EN 88) đứng tên Lâm Thành Nguyên. Máy quét vẫn bắt cả 22 bài «Đã sửa». Muốn giảm cần thêm tác giả thật (chuyên viên đặt phòng, HDV khác), không sửa từng bài |
| Thiếu trải nghiệm | 64 | Đã viết 4 đợt phiếu (đợt 3 chờ trả lời). Tiếp tục bằng phiếu đợt 5 cho 10 bài nhiều nhấp tiếp theo. Bài Thổ Châu giữ «Mới» (Rooty chưa dẫn đoàn) |
| Lạc chủ đề | 18 | Kế hoạch từng bài ở `reports/sua-loi-293/ke-hoach-xu-ly-2026-11-28.md`, **chờ chị duyệt** |
| Trùng từ khóa | 12 | Cùng file kế hoạch: 3 cụm cần gộp + 301 (Symphony, Gành Dầu, Hàm Ninh), **chờ chị duyệt**. Quét nay thêm cặp EN Hàm Ninh (/en/ham-ninh-fishing-village/ ↔ /en/what-to-eat-in-ham-ninh-fishing-village/) |
| Thương mại | 0 | Máy quét vẫn bắt 7 bài KO + bài ngọc trai KO vì đếm chữ «예약» (đặt chỗ), là bắt nhầm |
| Đổi năm giả | 0 trong B5 | Nhưng quét nay bắt **21 bài** ở bảng mục 1 → mở lại để sửa |
| Đa ngôn ngữ | 0 | 2 thông báo EN ngắn vẫn bị bắt vì ít chữ, đã xử lý trước đó |

Máy quét còn bắt nhầm, cần sửa:
- chữ Nga «Фукуок» không được nhận là Phú Quốc;
- «예약» bị tính là câu kêu gọi đặt;
- «2026년» không được tính là có nhắc năm 2026;
- câu «chưa dẫn đoàn» lại được tính là có trải nghiệm.

## 3. Đo kết quả: mốc thời gian

| Đợt sửa | Số thay đổi | Mốc tuần 2 | **Chốt kết quả 4 tuần** |
|---|---|---|---|
| 18/11 | 219 | 02/12 | **16/12/2026** |
| 20–21/11 | 6 | 04–05/12 | 18–19/12 |
| 23/11 | 134 | 07/12 | **21/12/2026** |
| 25/11 | 11 | 09/12 | 23/12 |
| 28/11 | 65 | 12/12 | **26/12/2026** |
| 30/11 | 17 | 14/12 | 28/12 |

- 363/452 thay đổi đã có số «trước» làm mốc. 179 đã có số tuần 1.
- Nút «Đo lại» trong app tự ghi tuần 1, tuần 2 và chốt ở tuần 4. Nên bấm mỗi tuần một lần, sau khi cập nhật GSC.
- Trong kỳ đo, các bài đã sửa từ 18/11 **không nên sửa lớn thêm**, để biết thay đổi nào tạo ra kết quả. Việc ở mục 1 chủ yếu đụng tiêu đề, menu, địa chỉ và trang phụ, ít ảnh hưởng.
- Thay đổi toàn web (schema breadcrumb 25/11) nên đo theo cả web: số trang có rich result breadcrumb trong GSC «Cải tiến».

## 4. Cần chị xác nhận

- **Trang /ko/kakaotalk/** («ROOTY TRIP PHU QUOC KAKAOTALK», tạo 10/2024) vẫn đang công khai, nhưng không có ID hay mã QR Kakao nào, chỉ có địa chỉ cũ và hotline. Hôm 28/11 em đã gỡ «kênh KakaoTalk» khỏi các bài KO, dựa trên việc web không có link Kakao. Rooty có kênh KakaoTalk không? Nếu không, nên chuyển trang này về trang liên hệ (301).
- Email **vn@rootytrip.com** và hotline **0983.267.889** còn dùng không? Nhiều bài vẫn ghi hai thông tin này.

→ Chị trả lời 30/11: **có dùng KakaoTalk**; **bỏ** vn@ và 0983.267.889. Xem mục 5.

## 5. Quét lại chiều 30/11/2026 (sau khi sửa liên hệ)

Quét lại cả 737 URL trong sitemap, 252 link ngoài sitemap và 381 bài bằng máy quét 8 loại lỗi.

**Đã xong:**
- Việc 2 (địa chỉ cũ): không còn trang nào ghi địa chỉ Suối Mây, hotline 0983.267.889 hay email vn@rootytrip.com, kể cả trong schema chèn tay ở head (/ko/kakaotalk/, /en/product/da-nang-phu-quoc-4d3n-tour/). Nhật ký thay đổi có 52 dòng, thanh tra Đạt 52/52.
- Đã trả lại KakaoTalk trên 8 bài KO. Dòng này chưa có ID hay link: chờ chị gửi.
- /ko/kakaotalk/ còn 1 H1, trước đây có 5.

**Vẫn sạch:** 737/737 URL trả 200, không trang noindex nào trong sitemap, canonical không lệch, 0 link hỏng.

**Còn lại, chưa làm** (chờ chị quyết):

| # | Việc | Còn |
|---|---|---|
| 1 | Năm 2026 trên tiêu đề, thân bài không có dữ liệu 2026 | 21 bài |
| 3 | Link nội bộ trỏ vào URL chuyển hướng | 43 URL, 890 lượt. /gio-hang/ trên header chiếm 737 lượt |
| 4 | Thiếu meta description | 5 trang |
| 5 | H1 không đúng 1 | 8 trang: trang chủ RU, ZH không có H1; 6 trang liên hệ/chính sách/đánh giá có 2 H1 |
| 6 | Tiêu đề trùng «Privacy Policy - Rooty Trip» | 1 cặp |
| 7–8 | Xin Google lập chỉ mục lại 5 bài | Phải làm trong Search Console |

Số lỗi nội dung của máy quét không đổi so với sáng 30/11. Lý do: các dòng còn lại cần phiếu trả lời của anh Nguyên hoặc cần chị duyệt kế hoạch.
