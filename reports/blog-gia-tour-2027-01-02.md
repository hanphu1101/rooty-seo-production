# Giá tour cũ trong 2 bài blog — sửa 02/01/2027 (chị Hân duyệt)

Giá mới theo tin anh trong nhóm: tour 4 đảo + cáp treo 1.550.000đ, tour 3 đảo 800.000đ (khách đi từ 02/01/2027).

| Bài | Đã sửa | Cách sửa | Kiểm trang thật |
|---|---|---|---|
| 14367 «Lặn ngắm san hô Phú Quốc: Đi đâu đẹp, giá bao nhiêu?» `/dia-diem-lan-ngam-san-ho-o-phu-quoc/` | 4 chỗ 1.450.000 → 1.550.000; 4 chỗ 700.000 → 800.000; hộp tour 3 đảo 700,000 → 800,000 VNĐ; «Rooty Trip đang cập nhật» → «Rooty Trip cập nhật tháng 01/2027»; mô tả meta Rank Math «giá tour từ 700.000đ» → «từ 800.000đ» | REST `content` (bài soạn cổ điển) + Rank Math trên trang sửa bài | 0 số cũ · PASS |
| 15093 «Review top 7 tour Phú Quốc trong 1 ngày» `/review-tour-phu-quoc-trong-1-ngay/` | «Giá tour ghép: 1.450.000VND/khách» → 1.550.000; «Giá tour ghép: 700.000VND/ khách» (3 đảo) → 800.000 | Bài **Elementor**: sửa widget text-editor `eac5722` trong trình Elementor rồi lưu | 0 số cũ (cả bản cache và bản mới) · PASS |

- Bài 15093 bị ghi qua REST `content` trước khi biết là bài Elementor. Trang hiển thị từ dữ liệu Elementor nên không ảnh hưởng; lần lưu Elementor đã ghi lại `content` theo dữ liệu Elementor.
- Đã xoá cache WP Rocket từng bài. Bản cũ còn trong Revisions của WordPress.

## Còn lại (chưa sửa, chờ chị quyết)

- ~~Bản EN của bài 14367 còn «… price: 700,000 VND/person»~~ → **đã sửa** (chị Hân duyệt): bài 23953 `/en/coral-snorkeling-locations-in-phu-quoc/` (không phải Elementor, nội dung tiếng Anh) «speedboat tour to 3 islands of Phu Quoc price: 800,000 VND/person». Sửa qua REST `content`, đã xoá cache; trang thật 0 chỗ 700,000 · PASS.
- Bản EN của bài 15093 có «Wooden Boat Tour … đ 700,000»: đây là tour Tàu gỗ, giá 700.000 vẫn đúng, không sửa.
- ~~2 bài VI viết như tour 4 đảo + cáp treo «vui chơi tại Aquatopia»~~ → **đã sửa** (chị Hân: «tránh khách hiểu nhầm»). Cách ghi theo trang tour 30393: «công viên nước Aquatopia khách tự túc».
  - 14367: «vui chơi tại Aquatopia» → «tự do vui chơi trên đảo (vé công viên nước Aquatopia mua riêng, không gồm trong tour)»; bỏ «Aquatopia» khỏi 2 câu «kết hợp thêm Hòn Thơm, buffet, … cáp treo». Câu mở đoạn «du khách nghĩ ngay đến cáp treo và Aquatopia» giữ nguyên, vì không nói tour có gồm.
  - 15093 (Elementor, widget `eac5722`): «và vui chơi tại công viên nước Aquatopia.» → «và tự do vui chơi trên đảo Hòn Thơm (vé công viên nước Aquatopia khách tự túc, không gồm trong giá tour).»; dòng lịch trình «Vui chơi công viên nước Aquatopia» → «Tự do vui chơi trên đảo (vé công viên nước Aquatopia khách tự túc)». Chú thích ảnh «Công viên nước Aquatopia và công viên chủ đề Hòn Thơm» giữ nguyên.
  - Đã xoá cache 2 bài, trang thật đúng chữ mới · PASS.
