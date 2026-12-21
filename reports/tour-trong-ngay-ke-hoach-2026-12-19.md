# Tour trong ngày — kế hoạch dựng giao diện mới + CMS (19/12/2026)

Theo Rulebook V2.0 (`quy-trinh/14-nguyen-tac-lam-web.md`): AUDIT → PLAN → làm bản thử → chị duyệt → bật. Làm như phần vé tham quan: giao diện mới chỉ hiện khi bật từng trang trong CMS, trước đó xem thử bằng `?giao_dien=moi` (noindex), URL / SEO giữ nguyên.

## Hiện trạng (FACT, kiểm 19/12/2026)

| Tour | ID VI | Ngôn ngữ | Giá gói «Tour ghép» NL / TE (ô theme) |
|---|---|---|---|
| Tour 3 đảo | 514 | 6 | 700.000 / 350.000 |
| Tour 4 đảo + cáp treo Hòn Thơm | 30393 | 6 | 1.450.000 / 945.000 |
| Tour Symphony of the Sea | 64237 | 6 | 1.310.000 / 935.000 |
| Tour Rạch Vẹm Bắc đảo | 12496 | 6 | 950.000 / 525.000 |
| Tour VinWonders | 31893 | 6 | 1.760.000 / 1.125.000 |
| Tour Safari + VinWonders | 85570 | 6 | 2.150.000 / 1.380.000 |
| Tour cáp treo Hòn Thơm | 31814 | 6 | 1.320.000 / 935.000 |
| Tour tàu gỗ | 79728 | 6 | 700.000 / 350.000 |
| Tour Nam đảo 6 điểm | 509 | 6 | chưa có giá trên trang |
| Tour Kiss of the Sea | 25025 | 5 | 1.375.000 / 1.000.000 |

- Khách đang thấy giao diện cũ của theme (trang danh mục `/tour-phu-quoc-trong-ngay/` + 10 trang tour). Mẫu netlify (bản local `trang-moi-local`) đã có danh mục + 10 trang chi tiết theo thiết kế mới, dữ liệu lấy từ trang web (`_nguon/tour-ngay.json`).
- Đặt tour đi đường theme (`created_order_fake`), máy chủ tính lại giá theo gói theme; ưu đãi nhóm từ vé thứ 5 (WPCode #87044) trừ vào đơn sau khi theme tạo; chốt chặn đơn 0 đ (#87722) áp cho tour.
- Đơn tour có thêm «điểm đón» (`m-pick-up-point`).

## Kế hoạch (NEED APPROVAL)

1. **Thử 1 tour trước (pilot): Tour 4 đảo + cáp treo (30393)**, bản tiếng Việt.
   - Snippet mới «Rooty · Tour trong ngày giao diện mới» (tách riêng với vé), dựng trang chi tiết theo mẫu netlify: ảnh, điểm nổi bật, lịch trình, thực đơn, bao gồm / không bao gồm, chính sách, hỏi đáp, khung đặt tour (ngày đi, NL / TE / cao tuổi, điểm đón, tóm tắt đơn hàng).
   - CMS: khung nhập ACF trong trang sửa tour, chia tab như vé; nạp sẵn nội dung đang có trên trang. Giá gói vẫn lấy từ ô theme (không nhân đôi dữ liệu).
   - Giá: dùng chung lịch giá theo ngày / % và trang «Phụ thu lễ Tết» (mở rộng cho tour); máy chủ tính lại giá theo ngày; ưu đãi nhóm giữ #87044.
   - Kiểm: so SEO trước / sau (title, H1, canonical, schema), đặt thử đơn rồi xoá, điện thoại.
2. Chị duyệt bản thử → nhân ra 9 tour còn lại (VI).
3. Trang danh mục `/tour-phu-quoc-trong-ngay/` theo mẫu (banner, thanh tìm 3 ô, thẻ tour), nội dung SEO giữ nguyên.
4. Bản dịch EN / KO / ZH / RU / JA (cần chị chốt dùng AI dịch hay đội Rooty dịch).
5. Chị duyệt → bật cho khách từng trang, xoá cache, kiểm.

## Cần chị xác nhận

- Bắt đầu pilot với Tour 4 đảo + cáp treo?
- Tour Nam đảo 6 điểm (509) trên web chưa có giá: giữ «Liên hệ» hay chị gửi giá?
- Người cao tuổi ở tour: có giá riêng không, hay giống vé (chưa có thì bằng giá người lớn)?

## Chị Hân chốt (19/12/2026)

- Tour Nam đảo 6 điểm (509): để «Liên hệ».
- Tour trong ngày **không có giá người cao tuổi**, chỉ người lớn + trẻ em.
- Giá mới (giá niêm yết, đã gồm phí bến cảng) cho booking đặt từ 19/12/2026 **và** ngày đi từ 02/01/2027; ngày đi đến hết 01/01/2027 giữ giá cũ. Lý do: cảng quốc tế An Thới nâng cấp từ 01/01/2027, tour chuyển cano đời mới mui hở. Giá chuẩn: app Sản phẩm trên Marketing Hub.
  - G4 · Tour cano 3 đảo: NL 900.000 / TE 450.000 → giá web (trừ ưu đãi vé 1–4: NL −100.000, TE −50.000 vì trẻ em ½ vé, như wiki 02.1) **800.000 / 400.000**.
  - G2 · Cano đảo, cáp treo và buffet Hòn Thơm: NL 1.650.000 / TE 1.045.000 → giá web **1.550.000 / 995.000** (bản nháp 17774 đã để sẵn đúng số này).
  - Ưu đãi khách lẻ giữ nguyên: vé 1–4 giảm 100.000/khách, từ vé 5 giảm 150.000/khách (= thêm 50.000, WPCode #87044).
  - Wiki 02.1 / 02.2 chưa cập nhật giá mới (ngày cập nhật 25/10/2026).

## Đã làm — giá theo ngày đi (WPCode #87722, 19/12/2026)

- Khung CMS «Rooty · Giá theo ngày đi (tour trong ngày)» trong trang sửa tour (danh mục `tour-trong-ngay`): gói · từ ngày đi · đến ngày đi · NL · TE · ghi chú. Chỉ nhập bản tiếng Việt, bản dịch dùng theo (khớp gói theo thứ tự).
- Trang tour (giao diện theme): chọn ngày đi trong khoảng → đổi đơn giá các gói, tổng tiền, dòng ghi chú dưới ô ngày; ưu đãi nhóm vẫn trừ.
- Máy chủ: sau khi theme tạo đơn, sửa tiền theo ngày đi (shutdown ưu tiên 5), rồi #87044 trừ ưu đãi nhóm.
- Đã nhập: 514 (Tour ghép, từ 02/01/2027, 800.000 / 400.000) và 30393 (Tour ghép, từ 02/01/2027, 1.550.000 / 995.000). Bản dịch EN/KO/ZH/RU/JA tự áp.
- Kiểm (PASS): trang tour 3 đảo 05/01/2027 → 800.000; 5 NL → 3.950.000 (−50.000 ưu đãi nhóm); 30/12/2026 → 700.000. Đơn thử #88093 2.000.000 (2 NL + 1 TE), #88094 3.950.000 (5 NL), #88095 700.000 (30/12/2026), #88096 2.545.000 (tour 4 đảo, 10/01/2027) — đã vào Thùng rác.
- Chưa làm: nội dung trong bài tour còn ghi giá cũ (vd «700.000») — cần sửa chữ sau 01/01/2027 hoặc ghi «từ 02/01/2027: 800.000».

## Bản thử giao diện mới — snippet RIÊNG (WPCode #88097, 19/12/2026)

Chị Hân: «trang vé là của trang vé riêng, tour trong ngày là tour trong ngày riêng» → code tour **không** nằm trong snippet vé #87722. Bản thử đầu (gắn vào #87722) đã gỡ, #87722 trả về đúng bản chỉ có vé (khớp mã kiểm bản commit), 3 trang vé kiểm lại vẫn chạy.

- Snippet **#88097 «Rooty · Tour trong ngày giao diện mới»** (PHP, Run Everywhere, đang bật). Nguồn: `reports/tour-trong-ngay-moi/` (`snippet-template.php` + `tour.css` + `tour.js`, dựng bằng `build.py` → `wpcode-tour-trong-ngay.php`).
- Chỉ chạy khi mở `?giao_dien=moi` trên tour thuộc danh mục «Tour trong ngày», bản tiếng Việt → **noindex**; khách vào link thường vẫn thấy giao diện theme (kiểm: 30393 không có tham số = giao diện cũ, index).
- Thiết kế theo mẫu netlify `chi-tiet-tour`: tên + nhãn + sao / điểm xuất phát / thời gian, ảnh ghép 1 lớn + 3 nhỏ (bấm phóng to, xem hết ảnh), thanh mục dính (Giới thiệu · Lịch trình · Bao gồm & Không bao gồm · Chính sách), khung đặt tour dính bên phải; điện thoại: một cột + thanh «Đặt tour ngay» dưới đáy.
- Dữ liệu lấy thẳng từ ô theme, không nhập lại: bài viết sản phẩm (nội dung SEO), thông tin nhanh, ưu đãi (điểm nổi bật), các mục nội dung theme **giữ nguyên tiêu đề H2** (Lịch trình, Lịch trình cano di chuyển, Du lịch vụ bao gồm, Lưu ý khi đi tour, Chính sách), gói «Loại gói dịch vụ» (giá, giá gốc, ghi chú gói). Lịch trình theme lưu ở ô `faqs_list_desc_single_product` của mục loại journeys.
- Khung đặt tour: ngày khởi hành → chọn gói → người lớn / trẻ em (không có người cao tuổi) → điểm đón → họ tên / SĐT / email → ghi chú → tạm tính (giá theo ngày đi + ưu đãi nhóm từ vé 5) → «Thanh toán ngay» (luồng theme) / «Tư vấn» (Zalo). Gói chưa có giá (Tour VIP) → «Liên hệ» (gọi / Zalo), không cho đặt.
- Máy chủ: đơn đi luồng theme (created_order_fake) → giá theo ngày đi (#87722 phần gnd) → ưu đãi nhóm (#87044). Snippet tour không tự tính giá đơn.

Kiểm (19/12/2026):
- PASS · tour 4 đảo `?giao_dien=moi`: noindex, 1 H1, đủ 5 H2 theme, 18 ảnh, lịch trình hiện; 10/01/2027 · 5 NL → 1.550.000 × 5 − 50.000 = 7.700.000đ; 30/12/2026 → 7.200.000đ; Tour VIP → «Liên hệ».
- PASS · đơn thử #88098 (5 NL, 10/01/2027): tạm tính 7.700.000đ, đơn ghi «Giá theo ngày đi 2027-01-10», «Ưu đãi nhóm −50.000đ», địa chỉ = điểm đón; đã vào Thùng rác. Đơn có thêm «3% service fee» (231.000đ) do theme / cổng thanh toán cộng — không phải snippet này.
- PASS · điện thoại 375px: không tràn ngang (đã sửa lưới), khách chưa đăng nhập xem được bản thử.
- PASS · vé không đổi: 58846, 558 vẫn giao diện vé mới.
- Ghi chú: ô «Ghi chú cho Rooty Trip» đi vào email form (your-message), không lưu vào đơn; trang cũ cũng không có ô điểm đón riêng (`m-pick-up-point` trống như trước).

NEED APPROVAL / chưa làm:
- Chị duyệt bản thử → nhân ra 9 tour còn lại (snippet đã tự chạy cho mọi tour trong danh mục, cần rà từng tour), trang danh mục, bản dịch, nút bật cho khách.
- Mẫu netlify có thêm: chọn vùng đón có phụ thu, hành lý, «không dùng bữa trưa −200.000», khách cũ −10%, Seawalker, đổi tiền tệ, «Tải lịch trình», mã tour — chưa làm vì web chưa có dữ liệu / máy chủ chưa tính các khoản này. Chị chốt khoản nào cần thì làm thêm (kèm tính lại ở máy chủ).
- Ô «Thời gian» của tour 4 đảo trong theme ghi «1/2 ngày» (tour cả ngày) — chị xem có sửa không.

### Sửa cho giống mẫu (19/12/2026, chị Hân «Sửa cho giống mẫu»)

- Mẫu chị gửi `https://rootyphuquoc.netlify.app/san-pham/tour-cano-3-dao-phu-quoc/` là cùng một trang với `/chi-tiet-tour/` (cùng file); mọi tour trên mẫu dùng chung khung này.
- Phần 3: mục «Du lịch vụ bao gồm» tách thành 2 thẻ như mẫu — «✓ Dịch vụ bao gồm» (nền xanh) và «✕ Dịch vụ không bao gồm & lưu ý giá» (nền cam), cắt tại khối đầu tiên có chữ «chưa / không bao gồm» trong nội dung theme. Không thấy chữ đó thì giữ một khối.
- Phần 4: «Lưu ý khi đi tour» và «Chính sách» thành 2 thẻ cạnh nhau. Điện thoại: thẻ xếp một cột.
- H2 giữ nguyên 5 mục. Kiểm PASS: noindex, không lỗi PHP, 4 thẻ hiện đúng.
- Ô số khách ghi chiều cao lấy nguyên chữ từ chính sách trẻ em trong mục nội dung theme của từng tour (dòng có «…m: …»): tour 4 đảo → Người lớn «Từ 1m4 trở lên», Trẻ em «Từ 1m – 1m39», dòng dưới «Dưới 1m: Miễn phí». Tour không có các dòng này thì không ghi. Kiểm PASS 19/12/2026.

### Làm lại khung đặt tour cho giống mẫu (19/12/2026, chị Hân «chị chưa thấy giống bảng mẫu đó em»)

Đo thông số trên mẫu (`/san-pham/tour-cano-3-dao-phu-quoc/`) rồi làm theo:
- Khung trang 1280px, cột đặt tour 448px; thẻ trắng viền 2px #c9e1de, bo 16px, đệm 24px; ô bước nền #f8fafc viền #e2e8f0 bo 12px; nhãn bước 11px đậm chữ hoa; giá 30px #e05a44, giá gốc gạch, nhãn «Giảm 100k/khách» (= giá gốc − giá bán, từ ô theme).
- Các bước như mẫu: 1 Ngày khởi hành · 2 Chọn loại tour (+ ghi chú gói «✓ …») · 3 Số lượng (Người lớn / Trẻ em / Em bé, chiều cao theo chính sách tour; em bé miễn phí, ghi vào ghi chú đơn) · 4 Điểm đón (khung) · 5 Ghi chú (khung) · 6 Tạm tính (khung, nhãn «Tiết kiệm …» = giảm theo giá gốc + ưu đãi nhóm) · nút «Thanh toán ngay →» / «Tư vấn».
- Họ tên / SĐT / email chuyển vào **cửa sổ «Xác nhận đặt tour»** mở khi bấm «Thanh toán ngay» (như mẫu: tóm tắt đơn + tổng + thông tin liên hệ). Không làm phần VietQR / mã booking giả của mẫu — thanh toán vẫn qua trang thanh toán của web.
- Bỏ ô «thông tin nhanh» ở Phần 1 (mẫu không có); ảnh nhỏ có chú thích (alt ảnh) như mẫu; chữ đậm / dấu đầu dòng trong bài hiện lại (theme tắt), đoạn đậm đầu bài hiện như tiêu đề (chỉ đổi kiểu chữ, không đổi thẻ).
- Chưa làm (web chưa có dữ liệu / máy chủ chưa tính): đổi tiền tệ, phụ thu vùng đón, hành lý, tuỳ chọn bữa trưa / HDV / khách cũ, Seawalker, mã tour, «Tải lịch trình», thực đơn.

Kiểm PASS: không lỗi PHP, noindex; cửa sổ xác nhận mở đúng; đơn thử #88100 (2 NL + 1 em bé, 10/01/2027) = 3.100.000đ, điểm đón ghi vào đơn, đã vào Thùng rác; điện thoại 375px không tràn.

### Đối chiếu bản mẫu tour 4 đảo trong zip netlify (19/12/2026)

Zip chị gửi (`6b1cc308…zip`) là bản trang mẫu netlify; trang `san-pham/tour-cano-4-dao-cap-treo-1-ngay/` dùng chung khung, nội dung 4 đảo được JS thay vào. Sửa #88097 theo bản đó (giữ H2 của trang thật):
- Phần 1 có H2 tên tour (trang cũ cũng có H2 này); danh sách «Điểm nổi bật» trong bài chuyển vào khung «★ Điểm nổi bật của tour» tại chỗ.
- Lịch trình hiện mốc giờ «07:30 – 08:00 · Đón khách» chữ xanh đậm, chấm tròn.
- Giờ đầu trang lấy từ mốc đầu – cuối của lịch trình («07:30 – 18:30»), không dùng ô «1/2 ngày».
- Ảnh lớn lấy từ mục «Hình ảnh» (ảnh bìa có chữ chỉ dùng khi không có ảnh).
- Nút «⬇ Tải lịch trình» (tải tệp chữ từ nội dung lịch trình trên trang).
- Chưa làm: «Mã: G2 · V2» (web không có ô mã tour — không gõ cứng), địa điểm «Cảng An Thới» (mẫu ghi cứng; web dùng ô «Điểm xuất phát»).
Kiểm PASS: không lỗi, noindex, 9 mốc giờ, khung điểm nổi bật, ảnh lớn đúng. CSS đưa dòng sao / điểm đón / giờ sang phải tên tour: đã build, chờ đăng nhập để vá.

### Rà 10 tour ở chế độ xem thử (21/12/2026) — đã build, CHƯA vá lên web (WordPress đăng xuất, chờ chị đăng nhập)

Rà `?giao_dien=moi` cả 10 tour (514, 30393, 64237, 12496, 31893, 85570, 31814, 79728, 509, 25025): đều chạy, noindex, không lỗi PHP. Lỗi tìm thấy:
- 8 tour (514, 12496, 31893, 85570, 31814, 79728, 509, 25025) để nội dung trong một mục «Chi tiết tour» gồm nhiều khối (Tour bao gồm, Menu ăn trưa, Lịch trình chi tiết, Lịch trình cano, Chi tiết các điểm đến, Lưu ý, Chính sách tour, Video) → bị xếp hết vào Phần 4.
- Symphony (64237): lịch trình là mục thường («14:00 | …») → không ra mốc giờ, đầu trang còn «1/2 ngày»; «Bao gồm» và «Không bao gồm» là 2 mục riêng.
- Tàu gỗ (79728) viết «08:30 – Đón khách», Kiss of the Sea (25025) viết dòng chỉ có giờ «13:00 – 14:00» → chưa nhận mốc giờ.
- Chiều cao trẻ em chỉ đọc được ở 2 tour (các tour khác ghi trong khối «Chính sách tour», dạng «Bé cao từ 1m đến 1.39m»).

Đã sửa (bản build `wpcode-tour-trong-ngay.php`, chưa lên web):
- Khối con chia theo tên: lịch trình / menu / thực đơn / điểm đến / video → Phần 2 (lịch trình chi tiết đứng đầu); «bao gồm» → Phần 3 (tách thẻ Bao gồm / Không bao gồm); còn lại → Phần 4 (thẻ cạnh nhau). H2 «Chi tiết tour» giữ một lần ở phần đầu tiên có khối.
- Mốc giờ nhận cả 5 kiểu đang có; giờ đầu trang lấy từ mốc đầu – cuối sau khi đọc.
- Chiều cao đọc cả mục thường lẫn khối con, bỏ chữ «Bé cao» ở đầu.
- «Bao gồm» + «Không bao gồm» tách 2 mục → 2 thẻ, mỗi thẻ giữ H2 của mục.
- Giữ khung video YouTube trong nội dung (trước bị lọc mất).
- NOT TESTED trên web: cần vá #88097 rồi rà lại 10 tour.

#### Đã vá lên web + kiểm 10 tour (21/12/2026, chị đăng nhập lại)
- Vá #88097 (cả file, mã kiểm khớp trước/sau), «Snippet updated», đang bật. Thêm 3 sửa sau lần rà đầu: dấu «–» lưu dạng mã HTML (`&#8211;`) → Kiss of the Sea nhận mốc giờ; dòng «Chính sách trẻ em: Bé cao dưới 1m: …» (2 dấu hai chấm); khối «điểm tham quan / vui chơi» vào Phần 2.
- Kiểm PASS cả 10 tour `?giao_dien=moi`: noindex, không lỗi; 4 phần đúng; mốc giờ (6–10 mốc/tour); giờ đầu trang: 3 đảo 07:30–16:00 · 4 đảo 07:30–18:30 · Symphony 14:00–22:30 · Rạch Vẹm 08:40–18:30 · VinWonders / Safari 08:00–18:45 · Cáp treo 07:30–18:30 · Tàu gỗ 08:30–15:00 · Nam đảo 09:30–19:30 · Kiss 13:00–22:00.
- Chiều cao trẻ em: 9/10 tour. Rạch Vẹm (12496) theme chỉ ghi «Trẻ em dưới 1m … miễn phí», không có mốc chiều cao → để trống (không đặt số).
- Khách (không tham số) vẫn thấy giao diện theme, index.
- NEED VERIFICATION: alt ảnh trong thư viện một số tour lệch nội dung (vd ảnh Symphony có alt «combo Phú Quốc trọn gói 3 ngày 2 đêm») — chú thích ảnh hiện theo alt.

#### So từng khúc với mẫu 3 đảo (21/12/2026, chị Hân gửi lại link mẫu «còn chỗ cần sửa»)
Chụp cùng khổ màn hình mẫu `/san-pham/tour-cano-3-dao-phu-quoc/` và bản thử: mẫu cao ~4.070px, bản thử ~9.680px — Phần 2 bản thử dài 6.300px vì trải hết các khối mẫu không có (bản đồ tuyến cano, bài dài «Chi tiết các điểm đến», video); menu là danh sách chấm; chấm lịch trình đè chữ số giờ và gắn cả vào dòng đậm không phải giờ.
Đã sửa + vá #88097 (mã kiểm khớp, «Snippet updated»):
- Phần 2 chỉ hiện lịch trình mốc giờ + thực đơn như mẫu; khối mẫu không có → một dòng «Xem thêm: …» bấm mới mở (nội dung vẫn trong trang, SEO giữ). Trang 3 đảo còn ~4.860px.
- Thực đơn → lưới ô đánh số 4 cột (điện thoại 2 cột); câu dài («Thực đơn có thể thay đổi…») thành ghi chú dưới lưới.
- Lịch trình: chấm tròn chỉ ở mốc giờ, nằm trên đường kẻ dọc; khung đường kẻ chỉ áp cho lịch trình (trước áp nhầm cả thẻ Bao gồm / Chính sách).
- Thẻ Bao gồm / Không bao gồm có số hạng mục đếm từ nội dung («Dịch vụ bao gồm (9 hạng mục)»).
- Kiểm PASS 10 tour: không lỗi, noindex, mốc giờ / thực đơn / «Xem thêm» đúng từng tour.
- Vẫn khác mẫu (chưa có dữ liệu / máy chủ chưa tính): mã tour G4·V4, đổi tiền tệ, phụ thu vùng đón, hành lý, tuỳ chọn bữa trưa / HDV / khách cũ, Seawalker. Thẻ chính sách của mẫu là chữ mẫu; bản thử dùng chữ thật của từng tour.
