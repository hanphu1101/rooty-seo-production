<?php
/**
 * Rooty · Tour trong ngày giao diện mới (snippet RIÊNG, tách khỏi snippet vé #87722 — chị Hân 19/12/2026).
 *
 * - Thiết kế theo mẫu https://rootyphuquoc.netlify.app/chi-tiet-tour/ ; dữ liệu lấy thẳng từ các ô theme của tour
 *   (tên, ảnh, «Loại gói dịch vụ», thông tin nhanh, ưu đãi, bài viết, các mục nội dung, hỏi đáp) — không nhập lại.
 * - Chỉ tour thuộc danh mục «Tour trong ngày», bản tiếng Việt, xem thử bằng ?giao_dien=moi (noindex);
 *   tour bật ô «Bật giao diện mới cho khách» (tab ①) thì khách thấy giao diện mới ở URL thường.
 *   Khách vẫn thấy giao diện theme cho tới khi chị duyệt bật.
 * - Giá: gói theme + «Giá theo ngày đi» (rooty_gnd_theo_goi, nếu có) + ưu đãi nhóm (#87044). Không có người cao tuổi.
 * - Đặt tour đi luồng theme (created_order_fake): máy chủ tính lại giá theo gói theme, sửa theo ngày đi, trừ ưu đãi nhóm.
 *
 * Dựng bằng build.py → wpcode-tour-trong-ngay.php (WPCode · PHP Snippet · Run Everywhere).
 */
if ( ! defined( 'ABSPATH' ) ) {
	return;
}

const ROOTY_TND_CF7 = 66867; // form đặt tour tiếng Việt của theme (có ô your-address, your-message)

/* ---- Bản dịch (chị Hân 22/12/2026): EN · RU · ZH · KO · JA ----
   Chữ khung giao diện dịch theo bảng i18n.json (dựng vào đây bằng build.py); nội dung tour lấy từ bản dịch của sản phẩm. */
function rooty_tnd_ng() {
	$l = defined( 'ICL_LANGUAGE_CODE' ) ? (string) ICL_LANGUAGE_CODE : 'vi';
	return 'zh-hans' === $l ? 'zh' : $l;
}

function rooty_tnd_tu_dien() {
	static $d = null;
	if ( null === $d ) {
		$d = (array) json_decode( <<<'RTTI18N'
{"en": {"Ngày này không còn nhận đặt online. Vui lòng chọn ngày khác hoặc gọi hotline 088.606.8886.": "Online booking is closed for this date. Please choose another date or call our hotline 088.606.8886.", "Ngày này không nhận đặt online, vui lòng chọn ngày khác hoặc gọi hotline 088.606.8886.": "Online booking is not available for this date. Please choose another date or call our hotline 088.606.8886.", "Giá áp dụng từ ": "Price valid from ", "Đoàn ": "Groups of ", " khách cần điều hành báo giá. Vui lòng liên hệ Rooty Trip.": " guests need a quote from our operations team. Please contact Rooty Trip.", "Giá theo ngày đi ": "Price for departure on ", "Tour riêng · mức tối thiểu ": "Private Tour · minimum ", " khách × ": " guests × ", " người lớn × ": " adults × ", " trẻ em × ": " children × ", "Ưu đãi tour riêng −": "Private Tour discount −", "Không dùng xe đưa đón (xe ": "No pick-up/drop-off (vehicle: ", " chỗ)": " seats)", "Phụ thu đón / trả ": "Pick-up / drop-off surcharge ", "Không dùng hướng dẫn viên": "No tour guide", "Ưu đãi nhóm từ vé thứ 5": "Group discount from the 5th ticket", "Nhóm đông, vui lòng liên hệ để báo phụ thu đón.": "Large group: please contact us for the pick-up surcharge.", "Phụ thu đón ": "Pick-up surcharge ", " (theo nhóm)": " (per group)", "Tự túc đến điểm tập trung (": "Own way to the meeting point (", " khách)": " guests)", "Hành lý chiếm ghế xe (": "Luggage taking vehicle seats (", " ghế)": " seats)", "Không dùng ": "No ", "bữa ăn": "meal", "khách": "guests", "<optgroup label=\"Không phụ thu\">": "<optgroup label=\"No surcharge\">", "Khu vực trung tâm": "Central area", "<optgroup label=\"Điểm đón / ghé thêm · theo xe ": "<optgroup label=\"Extra pick-up / stops · vehicle with ", " chỗ\">": " seats\">", "liên hệ vận hành": "contact operations", "không phụ thu": "no surcharge", "<optgroup label=\"Tự túc\">": "<optgroup label=\"Make your own way\">", "Không dùng xe đưa đón (−": "No pick-up/drop-off (−", "phụ thu theo khách": "surcharge per guest", "/nhóm": "/group", "<optgroup label=\"Nhóm A · Miễn phí đưa đón\">": "<optgroup label=\"Group A · Free pick-up and drop-off\">", "<optgroup label=\"Nhóm B · Phụ thu đón ngoài khu vực\">": "<optgroup label=\"Group B · Surcharge for pick-up outside the area\">", "<optgroup label=\"Nhóm C · Tự túc\">": "<optgroup label=\"Group C · Make your own way\">", "Tự túc đến điểm tập trung (−": "Own way to the meeting point (−", "/khách)": "/guest)", "<li class=\"rtt-goiy-0\">Không thấy gợi ý – thử tên khác, hoặc bấm «Không tìm thấy địa chỉ trong gợi ý».</li>": "<li class=\"rtt-goiy-0\">No suggestions – try another name, or tap «Address not found in suggestions».</li>", " người lớn": " adults", " trẻ em": " children", " em bé": " infants", "Tự túc đến điểm tập trung": "Make your own way to the meeting point", "Ngày đi": "Date", "Chưa chọn ngày": "No date selected", "Loại tour": "Tour type", "Số khách": "Guests", "Điểm đón": "Pick-up point", "Chưa nhập điểm đón": "No pick-up point entered", "Trả khách": "Drop-off", "Khách cũ": "Returning customer", "Có (CSKH xác nhận giảm 10%)": "Yes (customer service confirms 10% off)", "Ghi chú": "Notes", "/khách có suất ăn)": "/guest with a meal)", "Thêm ": "Add ", "<option value=\"-1\">Tiếng Việt (đã gồm)</option>": "<option value=\"-1\">Vietnamese-speaking guide (included)</option>", "/ngày)</option>": "/day)</option>", "<option value=\"-2\">Không dùng hướng dẫn viên (−": "<option value=\"-2\">No tour guide (−", "/đoàn)</option>": "/group)</option>", "<div class=\"rtt-cnt\"><button type=\"button\" data-b=\"-1\" aria-label=\"Bớt\">−</button><output>0</output><button type=\"button\" data-b=\"1\" aria-label=\"Thêm\">+</button></div></div>": "<div class=\"rtt-cnt\"><button type=\"button\" data-b=\"-1\" aria-label=\"Decrease\">−</button><output>0</output><button type=\"button\" data-b=\"1\" aria-label=\"Increase\">+</button></div></div>", "Gói này chưa có giá đặt online. Vui lòng liên hệ Rooty Trip để được báo giá.": "This package has no online price yet. Please contact Rooty Trip for a quote.", "/khách": "/guest", "Liên hệ": "Contact us", "Giá theo số khách trong đoàn": "Price by group size", " · giảm ": " · discount ", " · từ 10 vé giảm ": " · 10+ tickets: discount ", "Miễn phí đưa đón": "Free pick-up & drop-off", "Phụ thu +": "Surcharge +", "Giảm ": "Discount ", "Không phụ thu (0đ)": "No surcharge (0đ)", "Đoàn tự đi đến điểm bắt đầu tour, không dùng xe đưa đón.": "Your group makes its own way to the tour starting point, without pick-up/drop-off.", "Khách tự đến điểm tập trung của tour, không dùng xe đưa đón.": "Guests make their own way to the tour meeting point, without pick-up/drop-off.", "Khu vực đón: ": "Pick-up area: ", "ngoài các vùng đã có": "outside the listed areas", " · trả: ": " · drop-off: ", "phụ thu: Vận hành xác nhận qua Zalo": "surcharge: confirmed by our operations team via Zalo", "phụ thu +": "surcharge +", "không phụ thu (0đ)": "no surcharge (0đ)", "Phụ thu: Vận hành xác nhận": "Surcharge: confirmed by our operations team", "Nhập địa chỉ đón": "Enter pick-up address", "Đoàn tự đi, không dùng xe đưa đón (−": "Own way for the group, no pick-up/drop-off (−", " em bé</span><strong>Miễn phí</strong></p>": " infants</span><strong>Free</strong></p>", "Tiết kiệm ": "Save ", "Mở chọn": "Show options", "Thu gọn": "Hide", "khách cũ": "returning customer", " trải nghiệm": " activities", "có ghi chú": "with notes", "Đã chọn: ": "Selected: ", "Dịch vụ, khách cũ, lặn biển, ghi chú": "Services, guide, sea activities, notes", "Vui lòng chọn ngày khởi hành.": "Please select a departure date.", "Gói này cần liên hệ Rooty Trip để báo giá.": "Please contact Rooty Trip for a quote for this package.", "Vui lòng nhập điểm đón.": "Please enter a pick-up point.", "<p class=\"rtt-pm-tong\"><span>Tổng thanh toán</span><strong>": "<p class=\"rtt-pm-tong\"><span>Total payment</span><strong>", "<p class=\"rtt-pm-don\">Thanh toán bằng VNĐ: ": "<p class=\"rtt-pm-don\">Payment in VND: ", "<p class=\"rtt-pm-don\">Điểm đón: ": "<p class=\"rtt-pm-don\">Pick-up point: ", "Tự túc": "Own way", "Vui lòng điền đủ và đúng các ô có dấu *.": "Please fill in all fields marked * correctly.", "Chưa gửi được thông tin đặt tour. Vui lòng kiểm tra lại các ô trong khung vừa mở.": "We couldn't send your booking details. Please check the fields in the form that just opened.", "Vui lòng bấm xác minh bên dưới, hệ thống sẽ tự chuyển sang thanh toán.": "Please complete the verification below; you'll be taken to payment automatically.", "Đang chuyển sang trang thanh toán…": "Redirecting to the payment page…", "Trang chưa tải xong, vui lòng thử lại sau vài giây.": "The page hasn't finished loading. Please try again in a few seconds.", "Chưa mở được khung đặt tour, vui lòng gọi 088.606.8886.": "Couldn't open the booking form. Please call 088.606.8886.", "Trang chủ": "Home", "Tour Phú Quốc trong ngày": "Phu Quoc Day Tours", "🚤 Tour trong ngày": "🚤 Day Tour", "⬇ Tải lịch trình": "⬇ Download itinerary", "Mục lục tour": "Tour contents", "Giới thiệu": "Overview", "Lịch trình": "Itinerary", "Bao gồm & Không bao gồm": "Inclusions & Exclusions", "Chính sách": "Policies", "Dịch vụ bao gồm": "Included", "Dịch vụ không bao gồm": "Not included", "Đặt tour": "Book tour", "Đơn giá / người lớn": "Price / adult", "1. Ngày khởi hành": "1. Departure date", "2. Chọn loại tour": "2. Choose tour type", "Bảng giá tour riêng →": "Private Tour prices →", "3. Số lượng hành khách": "3. Number of travellers", "Người lớn": "Adults", "Bớt người lớn": "Remove adult", "Thêm người lớn": "Add adult", "Trẻ em": "Children", "Bớt trẻ em": "Remove child", "Thêm trẻ em": "Add child", "Em bé": "Infants", "Bớt em bé": "Remove infant", "Thêm em bé": "Add infant", "Dưới 1m (miễn phí)": "Under 1 m (free)", "Từ 1.4m trở lên": "1.4 m and above", "Từ 1m đến 1.39m": "1 m – 1.39 m", "Từ 1m4 trở lên": "1.4 m and above", "Từ 1m – 1m39": "1 m – 1.39 m", "Từ 1m đến dưới 1.4m": "1 m to under 1.4 m", "4. Điểm đón / trả khách": "4. Pick-up / drop-off point", "Khu vực đón": "Pick-up area", "Nhập tên khách sạn / resort / địa chỉ đón *": "Enter hotel / resort name or pick-up address *", "(chỉ một số khu ngoài trung tâm có phụ thu).": "(only some areas outside the centre have a surcharge).", "Trả khách ở điểm khác (chỉ tính phụ thu mức cao hơn)": "Drop off at a different point (only the higher surcharge applies)", "Địa chỉ trả khách": "Drop-off address", "Vận hành sẽ xác nhận phụ thu qua Zalo": "Our operations team will confirm the surcharge via Zalo", "Hành lý chiếm ghế xe (+": "Luggage taking vehicle seats (+", "/ghế)": "/seat)", "Chỉ tính khi dùng ghế xe ghép để hành lý": "Charged only when luggage takes a seat in the shared vehicle", "Bớt ghế hành lý": "Remove luggage seat", "Thêm ghế hành lý": "Add luggage seat", "Thêm tuỳ chọn": "More options", "5. Tùy chọn dịch vụ, HDV & khách cũ": "5. Service options & guide", "Hướng dẫn viên (tour riêng):": "Tour guide (Private Tour):", "Khách cũ đặt lại tour (−10%):": "Returning customer rebooking (−10%):", "SĐT đã đi tour với Rooty Trip": "Phone number used on a previous Rooty Trip tour", "SĐT khách cũ": "Returning customer's phone", "Giảm 10% trên giá tour sau ưu đãi · CSKH xác nhận sau khi đặt, chưa trừ trong tạm tính": "10% off the tour price after discounts · confirmed by customer service after booking, not yet deducted in the estimate", "🤿 6. Trải nghiệm lặn biển & thể thao biển": "🤿 6. Diving & water sports", "Chọn số lượng muốn thêm vào đơn": "Choose how many to add to your booking", ". Ghi chú cho Rooty Trip": ". Notes for Rooty Trip", "Ví dụ: 1 suất ăn chay, có người lớn tuổi, cần xuất hóa đơn, giờ đón mong muốn…": "E.g.: 1 vegetarian meal, elderly travellers, invoice required, preferred pick-up time…", ". Tạm tính giá tour": ". Price estimate", "Tổng thanh toán trọn gói": "Total (all-inclusive)", "Thanh toán ngay": "Pay now", "Tư vấn": "Ask us", "Gọi 088.606.8886": "Call 088.606.8886", "Xác nhận đặt tour": "Confirm booking", "Đóng": "Close", "Họ và tên *": "Full name *", "Số điện thoại / Zalo *": "Phone / WhatsApp *", "Email nhận xác nhận *": "Email for confirmation *", "Xác nhận & thanh toán": "Confirm & pay", "Trọn gói": "All-inclusive", "Bảng giá tour riêng": "Private Tour prices", "Giá / khách": "Price / guest", "Tổng đoàn (người lớn)": "Group total (adults)", "Ưu đãi": "Discount", "Lưu ý tour riêng:": "Private Tour notes:", "Trẻ em (1m00 – 1m39):": "Children (1 m – 1.39 m):", "tính 1/2 vé;": "half price;", "em bé (< 1m):": "infants (< 1 m):", "miễn phí.": "free.", "Ưu đãi:": "Discount:", "Chưa gồm": "Not included", " / người lớn": " / adult", " / trẻ em": " / child", "Giá từ": "From", "Đặt tour ngay": "Book now", "Xác nhận thông tin": "Confirm details", "Đã gồm VAT 8%": "VAT 8% included", "Đã gồm VAT": "VAT included", "Vé 1–4 giảm 100k/vé · Từ vé thứ 5 giảm 150k/vé": "Tickets 1–4: 100k off each · from the 5th ticket: 150k off each", "Hủy miễn phí trước 22h00 ngày trước ngày đi": "Free cancellation until 22:00 the day before departure", "Combo vé cáp treo Hòn Thơm 1 chiều + Buffet Mango": "One-way Hon Thom cable car ticket + Mango buffet combo", "HDV ": "Guide: ", "Tiếng Anh": "English", "Tiếng Trung": "Chinese", "Tiếng Hàn": "Korean", "Tết Dương Lịch, +20%": "New Year's Day, +20%", "Lễ Quốc Khách, +20%": "National Day, +20%", "Giải phóng Miền Nam, +20%": "Reunification Day, +20%", "Tết Nguyên Đán, +20%": "Tet (Lunar New Year), +20%", "Noel, +20%": "Christmas, +20%", "Giá mới từ 02/01/2027 (đã gồm phí bến cảng)": "New prices from 02/01/2027 (port fee included)", "Giá không áp dụng vào các dịp Lễ, Tết.": "Prices do not apply on public holidays and Tet.", "Lặn biển (giá / khách, giá người lớn)": "Diving (price per guest, adult price)", "Lặn bình khí 3–4 m": "Scuba diving 3–4 m", "Lặn bình khí 5–7 m": "Scuba diving 5–7 m", "Có media · 20 phút": "With photos/videos · 20 min", "Có media · 15 phút": "With photos/videos · 15 min", "Không gồm media · 10 phút": "Without photos/videos · 10 min", "Đi bộ dưới biển · mũ VIP": "Sea walking · VIP helmet", "Đi bộ dưới biển · mũ tiêu chuẩn": "Sea walking · standard helmet", "Đi bộ dưới biển · mũ trải nghiệm": "Sea walking · basic helmet", "Thể thao biển (giá / lượt)": "Water sports (price per ride)", "lượt": "ride", "Dù bay 2 người": "Parasailing (2 people)", "Dù bay 1 người": "Parasailing (1 person)", "Phao bay": "Fly fish ride", "Phao chuối 8 người": "Banana boat (8 people)", "Phao chuối 5 người": "Banana boat (5 people)", "Sofa bay": "Flying sofa", "Mô tô nước": "Jet ski", "bữa trưa": "lunch", "~^Xem thêm: ": "See more: ", "~^(\\d+) hạng mục$": "$1 items", "~\\((\\d+) đánh giá\\)": "($1 reviews)", "~^(\\d+\\+?) khách$": "$1 guests", "~^Giảm ([\\d,]+)%$": "$1% off", "~^Đoàn dưới (\\d+) khách:$": "Groups under $1 guests:", "~^trả bằng tổng tiền mức (\\d+) khách\\.$": "pay the total price of the $1-guest level.", "~^giá trong bảng là giá trước ưu đãi; phần giảm ([\\d,]+)% trừ khi đặt\\.$": "prices in the table are before the discount; the $1% discount is deducted when you book.", "~^Tour riêng đi theo lịch trình tour, thời gian linh động tại từng điểm\\. Giá mỗi khách tính theo tổng số khách trong đoàn \\(tối thiểu (\\d+) khách\\); trẻ em 1m – dưới 1m4 tính 1/2 vé": "Private Tours follow the tour itinerary, with flexible timing at each stop. The price per guest depends on the total number of guests in the group (minimum $1 guests); children from 1 m to under 1.4 m pay half price", "~; từ (\\d+) vé giảm ([\\d,]+)%": "; $2% off from $1 tickets", "~; giảm ([\\d,]+)%": "; $1% off", "~^\\+(\\d+) ảnh$": "+$1 photos", "★ Điểm nổi bật của tour": "★ Tour highlights", "(miễn phí)": "(free)", "Chọn ngày & số khách": "Choose date & guests", "Liên hệ báo giá": "Contact for a quote", "Tổng thanh toán": "Total", "Thanh toán": "Pay now", "✨ TOUR TRONG NGÀY PHÚ QUỐC": "✨ PHU QUOC DAY TOURS", "Tour trong ngày": "Day tours", "Tour Nam Đảo": "South Island tours", "Tour Bắc Đảo": "North Island tours", "Nam Đảo": "South Island", "Bắc Đảo": "North Island", "🧭 Tất cả Tour Trong Ngày": "🧭 All day tours", "🚤 Tour Nam Đảo": "🚤 South Island tours", "🌴 Tour Bắc Đảo": "🌴 North Island tours", "Tuyến khu vực": "Area", "Tất cả tuyến Phú Quốc": "All of Phu Quoc", "Khung giờ khởi hành": "Departure time", "Mọi khung giờ": "Any time", "Buổi sáng – Cả ngày": "Morning – Full day", "Buổi chiều – Tối": "Afternoon – Evening", "Tìm tên tour / đảo muốn đi": "Search tour / island", "VD: 3 đảo, Hòn Thơm, Rạch Vẹm…": "e.g. 3 islands, Hon Thom, Rach Vem…", "🔍 Tìm Tour Ngay": "🔍 Find tours", "Tìm tour trong ngày": "Find day tours", "Xem tour →": "View tour →", "✨ Tour được chọn nhiều": "✨ Most chosen tours", "Đặt ngay": "Book", "Tất cả": "All", "Đang hiển thị": "Showing", "chương trình Tour Phú Quốc trong ngày": "Phu Quoc day tours", "Giá niêm yết, dịch vụ bao gồm và phụ thu ghi rõ trên trang từng tour": "Listed prices, inclusions and surcharges are shown on each tour page", "Giá trọn gói/khách": "Package price / guest", "Không tìm thấy tour phù hợp": "No matching tours", "Quý khách vui lòng chọn lại khu vực hoặc xóa từ khóa tìm kiếm để xem toàn bộ chương trình trong ngày.": "Please choose another area or clear the search to see all day tours.", "~↺ Xem tất cả (\\d+) tour": "↺ View all $1 tours", "~\\((\\d+) tour\\)": "($1 tours)", "🌿 Cam kết của Rooty Trip": "🌿 Rooty Trip commitments", "Vì sao du khách chọn Tour trong ngày của Rooty Trip?": "Why do travelers choose Rooty Trip day tours?", "Rooty Trip trực tiếp tổ chức và điều hành tour tại Phú Quốc, lịch trình và giá niêm yết rõ trên từng trang tour.": "Rooty Trip organizes and operates its tours in Phu Quoc directly; itineraries and prices are listed on each tour page.", "Chụp hình & Flycam": "Photos & drone footage", "Tour cano đảo có chụp hình và quay flycam theo dịch vụ bao gồm của từng tour.": "Speedboat island tours include photos and drone footage as listed in each tour's inclusions.", "Đưa đón tận nơi": "Hotel pickup", "Xe đón trả tại khách sạn trong khu vực đón của từng tour; phụ thu đón ngoài khu vực ghi rõ khi đặt.": "Pickup and drop-off at hotels within each tour's pickup area; surcharges outside the area are shown when booking.", "Giá rõ ràng": "Clear pricing", "Giá, dịch vụ bao gồm và không bao gồm ghi rõ trên trang từng tour; tạm tính hiện ngay khi chọn ngày và số khách.": "Prices, inclusions and exclusions are listed on each tour page; the estimate appears as soon as you pick a date and guests.", "Hoàn hủy theo chính sách": "Cancellation per policy", "Tour trong ngày hủy trước 22h ngày trước ngày đi được miễn phí; hủy sau mốc này thu 100%.": "Day tours cancelled before 10 pm the day before departure are free; after that, 100% is charged.", "TOUR \"BỎ PHỐ VỀ BIỂN\"": "CITY-TO-SEA ESCAPES", "KÈO ĐI CHƠI ĐIỂM NỔI BẬT": "TOP ATTRACTIONS", "Giảm 50.000đ/vé": "50,000đ off per ticket", "Hủy miễn phí trước 16h30 ngày trước ngày đi": "Free cancellation before 4:30 pm the day before departure", "bữa tối set menu": "set-menu dinner", "Vé Show Symphony of The Sea": "Symphony of the Sea show ticket", "bữa trưa (đổi vé VinWonders không ăn)": "lunch (switch to a VinWonders ticket without meal)", "Vé VinWonders + Buffet 350K": "VinWonders ticket + 350K buffet", "bữa trưa (đổi vé combo không ăn)": "lunch (switch to a combo ticket without meal)", "Combo vé VinWonders & Safari 1 ngày + set menu / buffet 350K": "1-day VinWonders & Safari combo ticket + 350K set menu / buffet", "Combo vé cáp treo Hòn Thơm 2 chiều + Buffet Mango": "Hon Thom round-trip cable car combo + Mango buffet", "Tour ghép": "Group tour", "Tour riêng": "Private tour", "Tour VIP": "VIP tour", "Ngưng bán": "Not available", "Xem tour": "View tour", "Tour này hiện ngưng bán. Vui lòng chọn tour khác hoặc liên hệ Rooty Trip để được tư vấn.": "This tour is currently not available. Please choose another tour or contact Rooty Trip for advice.", "Chưa chuyển được sang trang thanh toán. Vui lòng bấm lại «Xác nhận & thanh toán» hoặc gọi / Zalo 088.606.8886 để Rooty Trip giữ chỗ.": "We couldn't move you to the payment page. Please tap «Confirm & pay» again or call / WhatsApp +84 886 068 886 so Rooty Trip can hold your spot.", "Chọn cách thanh toán": "Choose a payment method", "Thẻ qua OnePay": "Card via OnePay", "+3% phí thanh toán": "+3% payment fee", "ATM nội địa": "Vietnam ATM card", "Chuyển khoản ngân hàng": "Bank transfer", "Quét VietQR. Xác nhận khi Rooty Trip nhận được tiền.": "Scan VietQR. Confirmed once Rooty Trip receives the payment.", "Phí thanh toán OnePay (3%)": "OnePay payment fee (3%)", "Xem chi tiết ▾": "Details ▾", "Thu gọn ▴": "Hide ▴", "Đang chuyển…": "Redirecting…"}, "ru": {"Ngày này không còn nhận đặt online. Vui lòng chọn ngày khác hoặc gọi hotline 088.606.8886.": "Онлайн-бронирование на эту дату закрыто. Выберите другую дату или позвоните по номеру 088.606.8886.", "Ngày này không nhận đặt online, vui lòng chọn ngày khác hoặc gọi hotline 088.606.8886.": "На эту дату онлайн-бронирование не принимается. Выберите другую дату или позвоните по номеру 088.606.8886.", "Giá áp dụng từ ": "Цена действует с ", "Đoàn ": "Группа из ", " khách cần điều hành báo giá. Vui lòng liên hệ Rooty Trip.": " гостей: стоимость рассчитывает наш отдел операций. Свяжитесь с Rooty Trip.", "Giá theo ngày đi ": "Цена на дату поездки ", "Tour riêng · mức tối thiểu ": "Индивидуальный тур · минимум ", " khách × ": " чел. × ", " người lớn × ": " взр. × ", " trẻ em × ": " дет. × ", "Ưu đãi tour riêng −": "Скидка на индивидуальный тур −", "Không dùng xe đưa đón (xe ": "Без трансфера (автомобиль на ", " chỗ)": " мест)", "Phụ thu đón / trả ": "Доплата за трансфер ", "Không dùng hướng dẫn viên": "Без гида", "Ưu đãi nhóm từ vé thứ 5": "Групповая скидка с 5-го билета", "Nhóm đông, vui lòng liên hệ để báo phụ thu đón.": "Большая группа: свяжитесь с нами, чтобы узнать доплату за трансфер.", "Phụ thu đón ": "Доплата за трансфер ", " (theo nhóm)": " (за группу)", "Tự túc đến điểm tập trung (": "Самостоятельно до места сбора (", " khách)": " чел.)", "Hành lý chiếm ghế xe (": "Багаж на местах в автомобиле (", " ghế)": " мест)", "Không dùng ": "Не нужно: ", "bữa ăn": "питание", "khách": "гости", "<optgroup label=\"Không phụ thu\">": "<optgroup label=\"Без доплаты\">", "Khu vực trung tâm": "Центральный район", "<optgroup label=\"Điểm đón / ghé thêm · theo xe ": "<optgroup label=\"Доп. точки посадки / остановки · автомобиль на ", " chỗ\">": " мест\">", "liên hệ vận hành": "уточняйте у отдела операций", "không phụ thu": "без доплаты", "<optgroup label=\"Tự túc\">": "<optgroup label=\"Самостоятельно\">", "Không dùng xe đưa đón (−": "Без трансфера (−", "phụ thu theo khách": "доплата за человека", "/nhóm": "/группа", "<optgroup label=\"Nhóm A · Miễn phí đưa đón\">": "<optgroup label=\"Группа A · Бесплатный трансфер\">", "<optgroup label=\"Nhóm B · Phụ thu đón ngoài khu vực\">": "<optgroup label=\"Группа B · Доплата за трансфер вне зоны\">", "<optgroup label=\"Nhóm C · Tự túc\">": "<optgroup label=\"Группа C · Самостоятельно\">", "Tự túc đến điểm tập trung (−": "Самостоятельно до места сбора (−", "/khách)": "/чел.)", "<li class=\"rtt-goiy-0\">Không thấy gợi ý – thử tên khác, hoặc bấm «Không tìm thấy địa chỉ trong gợi ý».</li>": "<li class=\"rtt-goiy-0\">Нет подсказок – попробуйте другое название или нажмите «Адреса нет в подсказках».</li>", " người lớn": " взр.", " trẻ em": " дет.", " em bé": " млад.", "Tự túc đến điểm tập trung": "Самостоятельно до места сбора", "Ngày đi": "Дата", "Chưa chọn ngày": "Дата не выбрана", "Loại tour": "Тип тура", "Số khách": "Гости", "Điểm đón": "Место посадки", "Chưa nhập điểm đón": "Место посадки не указано", "Trả khách": "Высадка", "Khách cũ": "Постоянный клиент", "Có (CSKH xác nhận giảm 10%)": "Да (скидку 10% подтверждает служба поддержки)", "Ghi chú": "Примечания", "/khách có suất ăn)": "/чел. с питанием)", "Thêm ": "Добавить ", "<option value=\"-1\">Tiếng Việt (đã gồm)</option>": "<option value=\"-1\">Вьетнамоязычный гид (включено)</option>", "/ngày)</option>": "/день)</option>", "<option value=\"-2\">Không dùng hướng dẫn viên (−": "<option value=\"-2\">Без гида (−", "/đoàn)</option>": "/группа)</option>", "<div class=\"rtt-cnt\"><button type=\"button\" data-b=\"-1\" aria-label=\"Bớt\">−</button><output>0</output><button type=\"button\" data-b=\"1\" aria-label=\"Thêm\">+</button></div></div>": "<div class=\"rtt-cnt\"><button type=\"button\" data-b=\"-1\" aria-label=\"Меньше\">−</button><output>0</output><button type=\"button\" data-b=\"1\" aria-label=\"Больше\">+</button></div></div>", "Gói này chưa có giá đặt online. Vui lòng liên hệ Rooty Trip để được báo giá.": "Для этого пакета пока нет онлайн-цены. Свяжитесь с Rooty Trip, чтобы узнать стоимость.", "/khách": "/чел.", "Liên hệ": "Связаться", "Giá theo số khách trong đoàn": "Цена зависит от размера группы", " · giảm ": " · скидка ", " · từ 10 vé giảm ": " · от 10 билетов скидка ", "Miễn phí đưa đón": "Бесплатный трансфер", "Phụ thu +": "Доплата +", "Giảm ": "Скидка ", "Không phụ thu (0đ)": "Без доплаты (0đ)", "Đoàn tự đi đến điểm bắt đầu tour, không dùng xe đưa đón.": "Группа добирается до места начала тура самостоятельно, без трансфера.", "Khách tự đến điểm tập trung của tour, không dùng xe đưa đón.": "Гости добираются до места сбора тура самостоятельно, без трансфера.", "Khu vực đón: ": "Зона посадки: ", "ngoài các vùng đã có": "вне указанных зон", " · trả: ": " · высадка: ", "phụ thu: Vận hành xác nhận qua Zalo": "доплата: подтвердит наш отдел операций через Zalo", "phụ thu +": "доплата +", "không phụ thu (0đ)": "без доплаты (0đ)", "Phụ thu: Vận hành xác nhận": "Доплата: подтвердит наш отдел операций", "Nhập địa chỉ đón": "Введите адрес посадки", "Đoàn tự đi, không dùng xe đưa đón (−": "Группа самостоятельно, без трансфера (−", " em bé</span><strong>Miễn phí</strong></p>": " млад.</span><strong>Бесплатно</strong></p>", "Tiết kiệm ": "Экономия ", "Mở chọn": "Показать", "Thu gọn": "Свернуть", "khách cũ": "постоянный клиент", " trải nghiệm": " развлеч.", "có ghi chú": "есть примечание", "Đã chọn: ": "Выбрано: ", "Dịch vụ, khách cũ, lặn biển, ghi chú": "Услуги, гид, морские развлечения, примечания", "Vui lòng chọn ngày khởi hành.": "Выберите дату отправления.", "Gói này cần liên hệ Rooty Trip để báo giá.": "Стоимость этого пакета уточняйте в Rooty Trip.", "Vui lòng nhập điểm đón.": "Укажите место посадки.", "<p class=\"rtt-pm-tong\"><span>Tổng thanh toán</span><strong>": "<p class=\"rtt-pm-tong\"><span>Итого к оплате</span><strong>", "<p class=\"rtt-pm-don\">Thanh toán bằng VNĐ: ": "<p class=\"rtt-pm-don\">Оплата в VND: ", "<p class=\"rtt-pm-don\">Điểm đón: ": "<p class=\"rtt-pm-don\">Место посадки: ", "Tự túc": "Самостоятельно", "Vui lòng điền đủ và đúng các ô có dấu *.": "Заполните правильно все поля, отмеченные *.", "Chưa gửi được thông tin đặt tour. Vui lòng kiểm tra lại các ô trong khung vừa mở.": "Не удалось отправить данные бронирования. Проверьте поля в открывшейся форме.", "Vui lòng bấm xác minh bên dưới, hệ thống sẽ tự chuyển sang thanh toán.": "Пройдите проверку ниже — система автоматически перейдёт к оплате.", "Đang chuyển sang trang thanh toán…": "Переход на страницу оплаты…", "Trang chưa tải xong, vui lòng thử lại sau vài giây.": "Страница ещё загружается. Повторите попытку через несколько секунд.", "Chưa mở được khung đặt tour, vui lòng gọi 088.606.8886.": "Не удалось открыть форму бронирования. Позвоните по номеру 088.606.8886.", "Trang chủ": "Главная", "Tour Phú Quốc trong ngày": "Однодневные туры по Фукуоку", "🚤 Tour trong ngày": "🚤 Однодневный тур", "⬇ Tải lịch trình": "⬇ Скачать программу", "Mục lục tour": "Содержание", "Giới thiệu": "Описание", "Lịch trình": "Программа", "Bao gồm & Không bao gồm": "Включено и не включено", "Chính sách": "Правила", "Dịch vụ bao gồm": "Включено", "Dịch vụ không bao gồm": "Не включено", "Đặt tour": "Бронирование", "Đơn giá / người lớn": "Цена / взрослый", "1. Ngày khởi hành": "1. Дата отправления", "2. Chọn loại tour": "2. Тип тура", "Bảng giá tour riêng →": "Цены на индивидуальный тур →", "3. Số lượng hành khách": "3. Количество гостей", "Người lớn": "Взрослые", "Bớt người lớn": "Убрать взрослого", "Thêm người lớn": "Добавить взрослого", "Trẻ em": "Дети", "Bớt trẻ em": "Убрать ребёнка", "Thêm trẻ em": "Добавить ребёнка", "Em bé": "Младенцы", "Bớt em bé": "Убрать младенца", "Thêm em bé": "Добавить младенца", "Dưới 1m (miễn phí)": "До 1 м (бесплатно)", "Từ 1.4m trở lên": "1,4 м и выше", "Từ 1m đến 1.39m": "1 м – 1,39 м", "Từ 1m4 trở lên": "1,4 м и выше", "Từ 1m – 1m39": "1 м – 1,39 м", "Từ 1m đến dưới 1.4m": "От 1 м до 1,4 м", "4. Điểm đón / trả khách": "4. Место посадки / высадки", "Khu vực đón": "Зона посадки", "Nhập tên khách sạn / resort / địa chỉ đón *": "Название отеля / курорта или адрес посадки *", "(chỉ một số khu ngoài trung tâm có phụ thu).": "(доплата только для некоторых районов за пределами центра).", "Trả khách ở điểm khác (chỉ tính phụ thu mức cao hơn)": "Высадка в другом месте (взимается только бо́льшая доплата)", "Địa chỉ trả khách": "Адрес высадки", "Vận hành sẽ xác nhận phụ thu qua Zalo": "Доплату подтвердит наш отдел операций через Zalo", "Hành lý chiếm ghế xe (+": "Багаж на местах в автомобиле (+", "/ghế)": "/место)", "Chỉ tính khi dùng ghế xe ghép để hành lý": "Взимается, только если багаж занимает место в общем автомобиле", "Bớt ghế hành lý": "Убрать место для багажа", "Thêm ghế hành lý": "Добавить место для багажа", "Thêm tuỳ chọn": "Дополнительные опции", "5. Tùy chọn dịch vụ, HDV & khách cũ": "5. Услуги и гид", "Hướng dẫn viên (tour riêng):": "Гид (индивидуальный тур):", "Khách cũ đặt lại tour (−10%):": "Повторное бронирование постоянного клиента (−10%):", "SĐT đã đi tour với Rooty Trip": "Номер телефона, с которым вы ездили в тур с Rooty Trip", "SĐT khách cũ": "Телефон постоянного клиента", "Giảm 10% trên giá tour sau ưu đãi · CSKH xác nhận sau khi đặt, chưa trừ trong tạm tính": "Скидка 10% от цены тура после других скидок · подтверждает служба поддержки после бронирования, в предварительный расчёт не входит", "🤿 6. Trải nghiệm lặn biển & thể thao biển": "🤿 6. Дайвинг и водные развлечения", "Chọn số lượng muốn thêm vào đơn": "Выберите, сколько добавить в заказ", ". Ghi chú cho Rooty Trip": ". Примечания для Rooty Trip", "Ví dụ: 1 suất ăn chay, có người lớn tuổi, cần xuất hóa đơn, giờ đón mong muốn…": "Например: 1 вегетарианское питание, есть пожилые гости, нужен счёт-фактура, желаемое время посадки…", ". Tạm tính giá tour": ". Предварительный расчёт", "Tổng thanh toán trọn gói": "Итого (всё включено)", "Thanh toán ngay": "Оплатить сейчас", "Tư vấn": "Задать вопрос", "Gọi 088.606.8886": "Позвонить 088.606.8886", "Xác nhận đặt tour": "Подтверждение бронирования", "Đóng": "Закрыть", "Họ và tên *": "Имя и фамилия *", "Số điện thoại / Zalo *": "Телефон / WhatsApp *", "Email nhận xác nhận *": "Email для подтверждения *", "Xác nhận & thanh toán": "Подтвердить и оплатить", "Trọn gói": "Всё включено", "Bảng giá tour riêng": "Цены на индивидуальный тур", "Giá / khách": "Цена / чел.", "Tổng đoàn (người lớn)": "Итого за группу (взрослые)", "Ưu đãi": "Скидка", "Lưu ý tour riêng:": "Примечания к индивидуальному туру:", "Trẻ em (1m00 – 1m39):": "Дети (1 м – 1,39 м):", "tính 1/2 vé;": "50% стоимости;", "em bé (< 1m):": "младенцы (< 1 м):", "miễn phí.": "бесплатно.", "Ưu đãi:": "Скидка:", "Chưa gồm": "Не включено", " / người lớn": " / взрослый", " / trẻ em": " / ребёнок", "Giá từ": "От", "Đặt tour ngay": "Забронировать", "Xác nhận thông tin": "Подтвердить данные", "Đã gồm VAT 8%": "VAT 8% включён", "Đã gồm VAT": "НДС включён", "Vé 1–4 giảm 100k/vé · Từ vé thứ 5 giảm 150k/vé": "Билеты 1–4: скидка 100k/билет · с 5-го билета: скидка 150k/билет", "Hủy miễn phí trước 22h00 ngày trước ngày đi": "Бесплатная отмена до 22:00 накануне поездки", "Combo vé cáp treo Hòn Thơm 1 chiều + Buffet Mango": "Комбо: билет на канатную дорогу Хон Тхом в одну сторону + буфет Mango", "HDV ": "Гид: ", "Tiếng Anh": "английский", "Tiếng Trung": "китайский", "Tiếng Hàn": "корейский", "Tết Dương Lịch, +20%": "Новый год, +20%", "Lễ Quốc Khách, +20%": "День независимости, +20%", "Giải phóng Miền Nam, +20%": "День освобождения Юга, +20%", "Tết Nguyên Đán, +20%": "Тет (Лунный Новый год), +20%", "Noel, +20%": "Рождество, +20%", "Giá mới từ 02/01/2027 (đã gồm phí bến cảng)": "Новые цены с 02/01/2027 (портовый сбор включён)", "Giá không áp dụng vào các dịp Lễ, Tết.": "Цены не действуют в праздники и на Тет.", "Lặn biển (giá / khách, giá người lớn)": "Дайвинг (цена за человека, взрослый тариф)", "Lặn bình khí 3–4 m": "Дайвинг с аквалангом 3–4 м", "Lặn bình khí 5–7 m": "Дайвинг с аквалангом 5–7 м", "Có media · 20 phút": "С фото/видео · 20 мин", "Có media · 15 phút": "С фото/видео · 15 мин", "Không gồm media · 10 phút": "Без фото/видео · 10 мин", "Đi bộ dưới biển · mũ VIP": "Подводная прогулка · шлем VIP", "Đi bộ dưới biển · mũ tiêu chuẩn": "Подводная прогулка · стандартный шлем", "Đi bộ dưới biển · mũ trải nghiệm": "Подводная прогулка · базовый шлем", "Thể thao biển (giá / lượt)": "Водные развлечения (цена за заезд)", "lượt": "заезд", "Dù bay 2 người": "Парасейлинг (2 человека)", "Dù bay 1 người": "Парасейлинг (1 человек)", "Phao bay": "Флай-фиш", "Phao chuối 8 người": "Банан (8 человек)", "Phao chuối 5 người": "Банан (5 человек)", "Sofa bay": "Летающий диван", "Mô tô nước": "Гидроцикл", "bữa trưa": "обед", "~^Xem thêm: ": "Подробнее: ", "~^(\\d+) hạng mục$": "$1 пунктов", "~\\((\\d+) đánh giá\\)": "($1 отзывов)", "~^(\\d+\\+?) khách$": "$1 чел.", "~^Giảm ([\\d,]+)%$": "Скидка $1%", "~^Đoàn dưới (\\d+) khách:$": "Группа менее $1 чел.:", "~^trả bằng tổng tiền mức (\\d+) khách\\.$": "оплачивают общую стоимость уровня $1 чел.", "~^giá trong bảng là giá trước ưu đãi; phần giảm ([\\d,]+)% trừ khi đặt\\.$": "цены в таблице указаны без скидки; скидка $1% вычитается при бронировании.", "~^Tour riêng đi theo lịch trình tour, thời gian linh động tại từng điểm\\. Giá mỗi khách tính theo tổng số khách trong đoàn \\(tối thiểu (\\d+) khách\\); trẻ em 1m – dưới 1m4 tính 1/2 vé": "Индивидуальный тур проходит по программе тура, время на каждой точке гибкое. Цена за человека зависит от общего числа гостей в группе (минимум $1 чел.); дети от 1 м до 1,4 м — 50% стоимости", "~; từ (\\d+) vé giảm ([\\d,]+)%": "; скидка $2% от $1 билетов", "~; giảm ([\\d,]+)%": "; скидка $1%", "~^\\+(\\d+) ảnh$": "+$1 фото", "★ Điểm nổi bật của tour": "★ Главное в туре", "(miễn phí)": "(бесплатно)", "Chọn ngày & số khách": "Дата и количество гостей", "Liên hệ báo giá": "Цена по запросу", "Tổng thanh toán": "Итого", "Thanh toán": "Оплатить", "✨ TOUR TRONG NGÀY PHÚ QUỐC": "✨ ОДНОДНЕВНЫЕ ТУРЫ ПО ФУКУОКУ", "Tour trong ngày": "Однодневные туры", "Tour Nam Đảo": "Туры по югу острова", "Tour Bắc Đảo": "Туры по северу острова", "Nam Đảo": "Юг острова", "Bắc Đảo": "Север острова", "🧭 Tất cả Tour Trong Ngày": "🧭 Все однодневные туры", "🚤 Tour Nam Đảo": "🚤 Туры по югу острова", "🌴 Tour Bắc Đảo": "🌴 Туры по северу острова", "Tuyến khu vực": "Район", "Tất cả tuyến Phú Quốc": "Весь Фукуок", "Khung giờ khởi hành": "Время отправления", "Mọi khung giờ": "Любое время", "Buổi sáng – Cả ngày": "Утро – весь день", "Buổi chiều – Tối": "День – вечер", "Tìm tên tour / đảo muốn đi": "Поиск тура / острова", "VD: 3 đảo, Hòn Thơm, Rạch Vẹm…": "напр.: 3 острова, Хон Тхом, Рач Вем…", "🔍 Tìm Tour Ngay": "🔍 Найти тур", "Tìm tour trong ngày": "Поиск однодневных туров", "Xem tour →": "Смотреть тур →", "✨ Tour được chọn nhiều": "✨ Популярные туры", "Đặt ngay": "Забронировать", "Tất cả": "Все", "Đang hiển thị": "Показано", "chương trình Tour Phú Quốc trong ngày": "однодневных туров по Фукуоку", "Giá niêm yết, dịch vụ bao gồm và phụ thu ghi rõ trên trang từng tour": "Цены, что входит и доплаты указаны на странице каждого тура", "Giá trọn gói/khách": "Цена за гостя", "Không tìm thấy tour phù hợp": "Подходящих туров нет", "Quý khách vui lòng chọn lại khu vực hoặc xóa từ khóa tìm kiếm để xem toàn bộ chương trình trong ngày.": "Выберите другой район или очистите поиск, чтобы увидеть все однодневные туры.", "~↺ Xem tất cả (\\d+) tour": "↺ Все туры ($1)", "~\\((\\d+) tour\\)": "($1 туров)", "🌿 Cam kết của Rooty Trip": "🌿 Обязательства Rooty Trip", "Vì sao du khách chọn Tour trong ngày của Rooty Trip?": "Почему путешественники выбирают однодневные туры Rooty Trip?", "Rooty Trip trực tiếp tổ chức và điều hành tour tại Phú Quốc, lịch trình và giá niêm yết rõ trên từng trang tour.": "Rooty Trip сама организует и проводит туры на Фукуоке; программа и цены указаны на странице каждого тура.", "Chụp hình & Flycam": "Фото и съёмка с дрона", "Tour cano đảo có chụp hình và quay flycam theo dịch vụ bao gồm của từng tour.": "Островные туры на катере включают фото и съёмку с дрона согласно услугам каждого тура.", "Đưa đón tận nơi": "Трансфер от отеля", "Xe đón trả tại khách sạn trong khu vực đón của từng tour; phụ thu đón ngoài khu vực ghi rõ khi đặt.": "Трансфер от отеля и обратно в зоне трансфера каждого тура; доплата за пределами зоны указывается при бронировании.", "Giá rõ ràng": "Прозрачные цены", "Giá, dịch vụ bao gồm và không bao gồm ghi rõ trên trang từng tour; tạm tính hiện ngay khi chọn ngày và số khách.": "Цены, что входит и не входит указаны на странице каждого тура; расчёт появляется сразу после выбора даты и гостей.", "Hoàn hủy theo chính sách": "Отмена по правилам", "Tour trong ngày hủy trước 22h ngày trước ngày đi được miễn phí; hủy sau mốc này thu 100%.": "Отмена однодневного тура до 22:00 накануне — бесплатно; позже удерживается 100%.", "TOUR \"BỎ PHỐ VỀ BIỂN\"": "ИЗ ГОРОДА — К МОРЮ", "KÈO ĐI CHƠI ĐIỂM NỔI BẬT": "ГЛАВНЫЕ ДОСТОПРИМЕЧАТЕЛЬНОСТИ", "Giảm 50.000đ/vé": "Скидка 50 000đ за билет", "Hủy miễn phí trước 16h30 ngày trước ngày đi": "Бесплатная отмена до 16:30 накануне поездки", "bữa tối set menu": "ужин (сет-меню)", "Vé Show Symphony of The Sea": "Билет на шоу Symphony of the Sea", "bữa trưa (đổi vé VinWonders không ăn)": "обед (замена на билет VinWonders без питания)", "Vé VinWonders + Buffet 350K": "Билет VinWonders + буфет 350K", "bữa trưa (đổi vé combo không ăn)": "обед (замена на комбо-билет без питания)", "Combo vé VinWonders & Safari 1 ngày + set menu / buffet 350K": "Комбо-билет VinWonders и Safari на 1 день + сет-меню / буфет 350K", "Combo vé cáp treo Hòn Thơm 2 chiều + Buffet Mango": "Комбо: канатная дорога Хон Тхом туда-обратно + буфет Mango", "Tour ghép": "Групповой тур", "Tour riêng": "Индивидуальный тур", "Tour VIP": "VIP-тур", "Ngưng bán": "Не продаётся", "Xem tour": "Смотреть тур", "Tour này hiện ngưng bán. Vui lòng chọn tour khác hoặc liên hệ Rooty Trip để được tư vấn.": "Этот тур сейчас не продаётся. Выберите другой тур или свяжитесь с Rooty Trip для консультации.", "Chưa chuyển được sang trang thanh toán. Vui lòng bấm lại «Xác nhận & thanh toán» hoặc gọi / Zalo 088.606.8886 để Rooty Trip giữ chỗ.": "Не удалось перейти на страницу оплаты. Нажмите «Подтвердить и оплатить» ещё раз или позвоните / WhatsApp +84 886 068 886 — Rooty Trip забронирует место.", "Chọn cách thanh toán": "Выберите способ оплаты", "Thẻ qua OnePay": "Карта через OnePay", "+3% phí thanh toán": "+3% комиссия", "ATM nội địa": "Вьетнамская карта ATM", "Chuyển khoản ngân hàng": "Банковский перевод", "Quét VietQR. Xác nhận khi Rooty Trip nhận được tiền.": "Сканируйте VietQR. Подтверждение после поступления оплаты в Rooty Trip.", "Phí thanh toán OnePay (3%)": "Комиссия OnePay (3%)", "Xem chi tiết ▾": "Подробнее ▾", "Thu gọn ▴": "Свернуть ▴", "Đang chuyển…": "Переход…"}, "zh": {"Ngày này không còn nhận đặt online. Vui lòng chọn ngày khác hoặc gọi hotline 088.606.8886.": "该日期已不接受在线预订。请选择其他日期或拨打热线 088.606.8886。", "Ngày này không nhận đặt online, vui lòng chọn ngày khác hoặc gọi hotline 088.606.8886.": "该日期不接受在线预订，请选择其他日期或拨打热线 088.606.8886。", "Giá áp dụng từ ": "价格适用起始日 ", "Đoàn ": "团队 ", " khách cần điều hành báo giá. Vui lòng liên hệ Rooty Trip.": " 位客人需由运营团队报价。请联系 Rooty Trip。", "Giá theo ngày đi ": "出发日期价格 ", "Tour riêng · mức tối thiểu ": "包团游 · 最低 ", " khách × ": " 位 × ", " người lớn × ": " 位成人 × ", " trẻ em × ": " 位儿童 × ", "Ưu đãi tour riêng −": "包团游优惠 −", "Không dùng xe đưa đón (xe ": "不用接送 (车型 ", " chỗ)": " 座)", "Phụ thu đón / trả ": "接送附加费 ", "Không dùng hướng dẫn viên": "不需要导游", "Ưu đãi nhóm từ vé thứ 5": "第5张票起享团体优惠", "Nhóm đông, vui lòng liên hệ để báo phụ thu đón.": "人数较多，请联系我们确认接送附加费。", "Phụ thu đón ": "接送附加费 ", " (theo nhóm)": " (按团计)", "Tự túc đến điểm tập trung (": "自行前往集合点 (", " khách)": " 位)", "Hành lý chiếm ghế xe (": "行李占用座位 (", " ghế)": " 个座位)", "Không dùng ": "不需要 ", "bữa ăn": "餐食", "khách": "客人", "<optgroup label=\"Không phụ thu\">": "<optgroup label=\"无附加费\">", "Khu vực trung tâm": "中心区域", "<optgroup label=\"Điểm đón / ghé thêm · theo xe ": "<optgroup label=\"额外接送 / 停靠点 · 车型 ", " chỗ\">": " 座\">", "liên hệ vận hành": "请联系运营团队", "không phụ thu": "无附加费", "<optgroup label=\"Tự túc\">": "<optgroup label=\"自行前往\">", "Không dùng xe đưa đón (−": "不用接送车 (−", "phụ thu theo khách": "按人收附加费", "/nhóm": "/团", "<optgroup label=\"Nhóm A · Miễn phí đưa đón\">": "<optgroup label=\"A组 · 免费接送\">", "<optgroup label=\"Nhóm B · Phụ thu đón ngoài khu vực\">": "<optgroup label=\"B组 · 区域外接送附加费\">", "<optgroup label=\"Nhóm C · Tự túc\">": "<optgroup label=\"C组 · 自行前往\">", "Tự túc đến điểm tập trung (−": "自行前往集合点 (−", "/khách)": "/位)", "<li class=\"rtt-goiy-0\">Không thấy gợi ý – thử tên khác, hoặc bấm «Không tìm thấy địa chỉ trong gợi ý».</li>": "<li class=\"rtt-goiy-0\">没有找到建议 – 请换个名称，或点击«建议中找不到地址»。</li>", " người lớn": " 位成人", " trẻ em": " 位儿童", " em bé": " 位婴儿", "Tự túc đến điểm tập trung": "自行前往集合点", "Ngày đi": "出发日期", "Chưa chọn ngày": "未选择日期", "Loại tour": "行程类型", "Số khách": "人数", "Điểm đón": "接客地点", "Chưa nhập điểm đón": "未填写接客地点", "Trả khách": "送客地点", "Khách cũ": "老客户", "Có (CSKH xác nhận giảm 10%)": "是（客服确认后优惠10%）", "Ghi chú": "备注", "/khách có suất ăn)": "/位用餐客人)", "Thêm ": "添加 ", "<option value=\"-1\">Tiếng Việt (đã gồm)</option>": "<option value=\"-1\">越南语导游（已含）</option>", "/ngày)</option>": "/天)</option>", "<option value=\"-2\">Không dùng hướng dẫn viên (−": "<option value=\"-2\">不需要导游 (−", "/đoàn)</option>": "/团)</option>", "<div class=\"rtt-cnt\"><button type=\"button\" data-b=\"-1\" aria-label=\"Bớt\">−</button><output>0</output><button type=\"button\" data-b=\"1\" aria-label=\"Thêm\">+</button></div></div>": "<div class=\"rtt-cnt\"><button type=\"button\" data-b=\"-1\" aria-label=\"减少\">−</button><output>0</output><button type=\"button\" data-b=\"1\" aria-label=\"增加\">+</button></div></div>", "Gói này chưa có giá đặt online. Vui lòng liên hệ Rooty Trip để được báo giá.": "该套餐暂无在线价格。请联系 Rooty Trip 获取报价。", "/khách": "/位", "Liên hệ": "联系我们", "Giá theo số khách trong đoàn": "价格按团队人数计算", " · giảm ": " · 优惠 ", " · từ 10 vé giảm ": " · 10张起优惠 ", "Miễn phí đưa đón": "免费接送", "Phụ thu +": "附加费 +", "Giảm ": "优惠 ", "Không phụ thu (0đ)": "无附加费 (0đ)", "Đoàn tự đi đến điểm bắt đầu tour, không dùng xe đưa đón.": "团队自行前往行程出发点，不使用接送车。", "Khách tự đến điểm tập trung của tour, không dùng xe đưa đón.": "客人自行前往行程集合点，不使用接送车。", "Khu vực đón: ": "接客区域： ", "ngoài các vùng đã có": "不在已列区域内", " · trả: ": " · 送客： ", "phụ thu: Vận hành xác nhận qua Zalo": "附加费：由运营团队通过 Zalo 确认", "phụ thu +": "附加费 +", "không phụ thu (0đ)": "无附加费 (0đ)", "Phụ thu: Vận hành xác nhận": "附加费：由运营团队确认", "Nhập địa chỉ đón": "输入接客地址", "Đoàn tự đi, không dùng xe đưa đón (−": "团队自行前往，不用接送车 (−", " em bé</span><strong>Miễn phí</strong></p>": " 位婴儿</span><strong>免费</strong></p>", "Tiết kiệm ": "节省 ", "Mở chọn": "展开", "Thu gọn": "收起", "khách cũ": "老客户", " trải nghiệm": " 项体验", "có ghi chú": "有备注", "Đã chọn: ": "已选： ", "Dịch vụ, khách cũ, lặn biển, ghi chú": "服务、导游、海上活动、备注", "Vui lòng chọn ngày khởi hành.": "请选择出发日期。", "Gói này cần liên hệ Rooty Trip để báo giá.": "该套餐需联系 Rooty Trip 报价。", "Vui lòng nhập điểm đón.": "请填写接客地点。", "<p class=\"rtt-pm-tong\"><span>Tổng thanh toán</span><strong>": "<p class=\"rtt-pm-tong\"><span>应付总额</span><strong>", "<p class=\"rtt-pm-don\">Thanh toán bằng VNĐ: ": "<p class=\"rtt-pm-don\">以越南盾 (VND) 支付： ", "<p class=\"rtt-pm-don\">Điểm đón: ": "<p class=\"rtt-pm-don\">接客地点： ", "Tự túc": "自行前往", "Vui lòng điền đủ và đúng các ô có dấu *.": "请正确填写所有带 * 的栏目。", "Chưa gửi được thông tin đặt tour. Vui lòng kiểm tra lại các ô trong khung vừa mở.": "预订信息未能提交。请检查刚打开的表单中的各栏。", "Vui lòng bấm xác minh bên dưới, hệ thống sẽ tự chuyển sang thanh toán.": "请完成下方验证，系统将自动跳转至付款。", "Đang chuyển sang trang thanh toán…": "正在跳转至付款页面…", "Trang chưa tải xong, vui lòng thử lại sau vài giây.": "页面尚未加载完成，请几秒后再试。", "Chưa mở được khung đặt tour, vui lòng gọi 088.606.8886.": "无法打开预订表单，请拨打 088.606.8886。", "Trang chủ": "首页", "Tour Phú Quốc trong ngày": "富国岛一日游", "🚤 Tour trong ngày": "🚤 一日游", "⬇ Tải lịch trình": "⬇ 下载行程", "Mục lục tour": "行程目录", "Giới thiệu": "简介", "Lịch trình": "行程", "Bao gồm & Không bao gồm": "费用包含与不包含", "Chính sách": "政策", "Dịch vụ bao gồm": "费用包含", "Dịch vụ không bao gồm": "费用不含", "Đặt tour": "预订行程", "Đơn giá / người lớn": "单价 / 成人", "1. Ngày khởi hành": "1. 出发日期", "2. Chọn loại tour": "2. 选择行程类型", "Bảng giá tour riêng →": "包团游价格表 →", "3. Số lượng hành khách": "3. 出行人数", "Người lớn": "成人", "Bớt người lớn": "减少成人", "Thêm người lớn": "增加成人", "Trẻ em": "儿童", "Bớt trẻ em": "减少儿童", "Thêm trẻ em": "增加儿童", "Em bé": "婴儿", "Bớt em bé": "减少婴儿", "Thêm em bé": "增加婴儿", "Dưới 1m (miễn phí)": "1米以下（免费）", "Từ 1.4m trở lên": "1.4米及以上", "Từ 1m đến 1.39m": "1米 – 1.39米", "Từ 1m4 trở lên": "1.4米及以上", "Từ 1m – 1m39": "1米 – 1.39米", "Từ 1m đến dưới 1.4m": "1米至1.4米以下", "4. Điểm đón / trả khách": "4. 接送地点", "Khu vực đón": "接客区域", "Nhập tên khách sạn / resort / địa chỉ đón *": "输入酒店 / 度假村名称或接客地址 *", "(chỉ một số khu ngoài trung tâm có phụ thu).": "（仅部分中心区域以外的地点收取附加费）。", "Trả khách ở điểm khác (chỉ tính phụ thu mức cao hơn)": "在其他地点送客（仅按较高的附加费计算）", "Địa chỉ trả khách": "送客地址", "Vận hành sẽ xác nhận phụ thu qua Zalo": "运营团队将通过 Zalo 确认附加费", "Hành lý chiếm ghế xe (+": "行李占用座位 (+", "/ghế)": "/座)", "Chỉ tính khi dùng ghế xe ghép để hành lý": "仅在行李占用拼车座位时收费", "Bớt ghế hành lý": "减少行李座位", "Thêm ghế hành lý": "增加行李座位", "Thêm tuỳ chọn": "更多选项", "5. Tùy chọn dịch vụ, HDV & khách cũ": "5. 服务选项与导游", "Hướng dẫn viên (tour riêng):": "导游（包团游）：", "Khách cũ đặt lại tour (−10%):": "老客户再次预订 (−10%)：", "SĐT đã đi tour với Rooty Trip": "曾随 Rooty Trip 出游的电话号码", "SĐT khách cũ": "老客户电话", "Giảm 10% trên giá tour sau ưu đãi · CSKH xác nhận sau khi đặt, chưa trừ trong tạm tính": "在优惠后的行程价格上再减10% · 预订后由客服确认，暂未在预估价中扣除", "🤿 6. Trải nghiệm lặn biển & thể thao biển": "🤿 6. 潜水与水上运动体验", "Chọn số lượng muốn thêm vào đơn": "选择要加入订单的数量", ". Ghi chú cho Rooty Trip": ". 给 Rooty Trip 的备注", "Ví dụ: 1 suất ăn chay, có người lớn tuổi, cần xuất hóa đơn, giờ đón mong muốn…": "例如：1份素食、有长者同行、需要开发票、希望的接客时间…", ". Tạm tính giá tour": ". 预估价格", "Tổng thanh toán trọn gói": "总计（全包）", "Thanh toán ngay": "立即付款", "Tư vấn": "咨询", "Gọi 088.606.8886": "致电 088.606.8886", "Xác nhận đặt tour": "确认预订", "Đóng": "关闭", "Họ và tên *": "姓名 *", "Số điện thoại / Zalo *": "电话 / WhatsApp *", "Email nhận xác nhận *": "接收确认的邮箱 *", "Xác nhận & thanh toán": "确认并付款", "Trọn gói": "全包", "Bảng giá tour riêng": "包团游价格表", "Giá / khách": "价格 / 位", "Tổng đoàn (người lớn)": "团队总价（成人）", "Ưu đãi": "优惠", "Lưu ý tour riêng:": "包团游须知：", "Trẻ em (1m00 – 1m39):": "儿童（1米 – 1.39米）：", "tính 1/2 vé;": "半价；", "em bé (< 1m):": "婴儿（< 1米）：", "miễn phí.": "免费。", "Ưu đãi:": "优惠：", "Chưa gồm": "不含", " / người lớn": " / 成人", " / trẻ em": " / 儿童", "Giá từ": "起价", "Đặt tour ngay": "立即预订", "Xác nhận thông tin": "确认信息", "Đã gồm VAT 8%": "已含 8% VAT", "Đã gồm VAT": "已含 VAT", "Vé 1–4 giảm 100k/vé · Từ vé thứ 5 giảm 150k/vé": "第1–4张票每张减100k · 第5张起每张减150k", "Hủy miễn phí trước 22h00 ngày trước ngày đi": "出发前一天 22:00 前可免费取消", "Combo vé cáp treo Hòn Thơm 1 chiều + Buffet Mango": "香岛缆车单程票 + Mango 自助餐套票", "HDV ": "导游 ", "Tiếng Anh": "英语", "Tiếng Trung": "中文", "Tiếng Hàn": "韩语", "Tết Dương Lịch, +20%": "元旦, +20%", "Lễ Quốc Khách, +20%": "国庆节, +20%", "Giải phóng Miền Nam, +20%": "南方解放日, +20%", "Tết Nguyên Đán, +20%": "春节, +20%", "Noel, +20%": "圣诞节, +20%", "Giá mới từ 02/01/2027 (đã gồm phí bến cảng)": "自 02/01/2027 起新价格（已含码头费）", "Giá không áp dụng vào các dịp Lễ, Tết.": "价格不适用于节假日及春节。", "Lặn biển (giá / khách, giá người lớn)": "潜水（每位价格，成人价）", "Lặn bình khí 3–4 m": "水肺潜水 3–4米", "Lặn bình khí 5–7 m": "水肺潜水 5–7米", "Có media · 20 phút": "含照片/视频 · 20分钟", "Có media · 15 phút": "含照片/视频 · 15分钟", "Không gồm media · 10 phút": "不含照片/视频 · 10分钟", "Đi bộ dưới biển · mũ VIP": "海底漫步 · VIP头盔", "Đi bộ dưới biển · mũ tiêu chuẩn": "海底漫步 · 标准头盔", "Đi bộ dưới biển · mũ trải nghiệm": "海底漫步 · 体验头盔", "Thể thao biển (giá / lượt)": "水上运动（每次价格）", "lượt": "次", "Dù bay 2 người": "双人滑翔伞", "Dù bay 1 người": "单人滑翔伞", "Phao bay": "飞鱼艇", "Phao chuối 8 người": "8人香蕉船", "Phao chuối 5 người": "5人香蕉船", "Sofa bay": "飞天沙发", "Mô tô nước": "水上摩托", "bữa trưa": "午餐", "~^Xem thêm: ": "查看更多： ", "~^(\\d+) hạng mục$": "$1 项", "~\\((\\d+) đánh giá\\)": "($1 条评价)", "~^(\\d+\\+?) khách$": "$1 位", "~^Giảm ([\\d,]+)%$": "优惠 $1%", "~^Đoàn dưới (\\d+) khách:$": "团队少于 $1 位：", "~^trả bằng tổng tiền mức (\\d+) khách\\.$": "按 $1 位档的总价支付。", "~^giá trong bảng là giá trước ưu đãi; phần giảm ([\\d,]+)% trừ khi đặt\\.$": "表中价格为优惠前价格；$1% 优惠在预订时扣除。", "~^Tour riêng đi theo lịch trình tour, thời gian linh động tại từng điểm\\. Giá mỗi khách tính theo tổng số khách trong đoàn \\(tối thiểu (\\d+) khách\\); trẻ em 1m – dưới 1m4 tính 1/2 vé": "包团游按行程路线进行，各景点停留时间灵活。每位价格按团队总人数计算（最少 $1 位）；1米至1.4米以下儿童半价", "~; từ (\\d+) vé giảm ([\\d,]+)%": "；$1 张起优惠 $2%", "~; giảm ([\\d,]+)%": "；优惠 $1%", "~^\\+(\\d+) ảnh$": "+$1 张照片", "★ Điểm nổi bật của tour": "★ 行程亮点", "(miễn phí)": "（免费）", "Chọn ngày & số khách": "选择日期和人数", "Liên hệ báo giá": "联系报价", "Tổng thanh toán": "应付总额", "Thanh toán": "立即支付", "✨ TOUR TRONG NGÀY PHÚ QUỐC": "✨ 富国岛一日游", "Tour trong ngày": "一日游", "Tour Nam Đảo": "南岛线路", "Tour Bắc Đảo": "北岛线路", "Nam Đảo": "南岛", "Bắc Đảo": "北岛", "🧭 Tất cả Tour Trong Ngày": "🧭 全部一日游", "🚤 Tour Nam Đảo": "🚤 南岛线路", "🌴 Tour Bắc Đảo": "🌴 北岛线路", "Tuyến khu vực": "区域", "Tất cả tuyến Phú Quốc": "富国岛全部线路", "Khung giờ khởi hành": "出发时段", "Mọi khung giờ": "全部时段", "Buổi sáng – Cả ngày": "上午 – 全天", "Buổi chiều – Tối": "下午 – 晚上", "Tìm tên tour / đảo muốn đi": "搜索线路 / 海岛", "VD: 3 đảo, Hòn Thơm, Rạch Vẹm…": "例如：三岛、香岛、Rach Vem…", "🔍 Tìm Tour Ngay": "🔍 立即搜索", "Tìm tour trong ngày": "搜索一日游", "Xem tour →": "查看线路 →", "✨ Tour được chọn nhiều": "✨ 热门线路", "Đặt ngay": "预订", "Tất cả": "全部", "Đang hiển thị": "显示", "chương trình Tour Phú Quốc trong ngày": "个富国岛一日游", "Giá niêm yết, dịch vụ bao gồm và phụ thu ghi rõ trên trang từng tour": "价格、包含项目和附加费详见各线路页面", "Giá trọn gói/khách": "每位套餐价", "Không tìm thấy tour phù hợp": "没有找到合适的线路", "Quý khách vui lòng chọn lại khu vực hoặc xóa từ khóa tìm kiếm để xem toàn bộ chương trình trong ngày.": "请重新选择区域或清除搜索关键词，查看全部一日游。", "~↺ Xem tất cả (\\d+) tour": "↺ 查看全部 $1 条线路", "~\\((\\d+) tour\\)": "($1 条)", "🌿 Cam kết của Rooty Trip": "🌿 Rooty Trip 的承诺", "Vì sao du khách chọn Tour trong ngày của Rooty Trip?": "为什么游客选择 Rooty Trip 的一日游？", "Rooty Trip trực tiếp tổ chức và điều hành tour tại Phú Quốc, lịch trình và giá niêm yết rõ trên từng trang tour.": "Rooty Trip 在富国岛直接组织和运营线路，行程和价格均列在各线路页面。", "Chụp hình & Flycam": "拍照与航拍", "Tour cano đảo có chụp hình và quay flycam theo dịch vụ bao gồm của từng tour.": "快艇海岛线路按各线路包含项目提供拍照和航拍。", "Đưa đón tận nơi": "酒店接送", "Xe đón trả tại khách sạn trong khu vực đón của từng tour; phụ thu đón ngoài khu vực ghi rõ khi đặt.": "在各线路接送范围内的酒店接送；范围外的附加费在预订时注明。", "Giá rõ ràng": "价格透明", "Giá, dịch vụ bao gồm và không bao gồm ghi rõ trên trang từng tour; tạm tính hiện ngay khi chọn ngày và số khách.": "价格、包含与不包含项目详见各线路页面；选择日期和人数后立即显示预估费用。", "Hoàn hủy theo chính sách": "按政策退改", "Tour trong ngày hủy trước 22h ngày trước ngày đi được miễn phí; hủy sau mốc này thu 100%.": "一日游在出发前一天 22:00 前取消免费；之后取消收取 100%。", "TOUR \"BỎ PHỐ VỀ BIỂN\"": "逃离城市・奔向大海", "KÈO ĐI CHƠI ĐIỂM NỔI BẬT": "热门景点玩法", "Giảm 50.000đ/vé": "每张票优惠 50.000đ", "Hủy miễn phí trước 16h30 ngày trước ngày đi": "出发前一天 16:30 前免费取消", "bữa tối set menu": "套餐晚餐", "Vé Show Symphony of The Sea": "Symphony of the Sea 表演门票", "bữa trưa (đổi vé VinWonders không ăn)": "午餐（改为不含餐的 VinWonders 门票）", "Vé VinWonders + Buffet 350K": "VinWonders 门票 + 350K 自助餐", "bữa trưa (đổi vé combo không ăn)": "午餐（改为不含餐的套票）", "Combo vé VinWonders & Safari 1 ngày + set menu / buffet 350K": "VinWonders 与 Safari 一日套票 + 350K 套餐 / 自助餐", "Combo vé cáp treo Hòn Thơm 2 chiều + Buffet Mango": "香岛往返缆车套票 + Mango 自助餐", "Tour ghép": "拼团游", "Tour riêng": "私人团", "Tour VIP": "VIP 团", "Ngưng bán": "暂停销售", "Xem tour": "查看线路", "Tour này hiện ngưng bán. Vui lòng chọn tour khác hoặc liên hệ Rooty Trip để được tư vấn.": "该线路目前暂停销售，请选择其他线路或联系 Rooty Trip 咨询。", "Chưa chuyển được sang trang thanh toán. Vui lòng bấm lại «Xác nhận & thanh toán» hoặc gọi / Zalo 088.606.8886 để Rooty Trip giữ chỗ.": "未能跳转到付款页面。请再次点击「确认并付款」，或致电 / WhatsApp +84 886 068 886，Rooty Trip 为您保留名额。", "Chọn cách thanh toán": "选择付款方式", "Thẻ qua OnePay": "OnePay 银行卡", "+3% phí thanh toán": "+3% 手续费", "ATM nội địa": "越南 ATM 卡", "Chuyển khoản ngân hàng": "银行转账", "Quét VietQR. Xác nhận khi Rooty Trip nhận được tiền.": "扫描 VietQR。Rooty Trip 收到款项后确认。", "Phí thanh toán OnePay (3%)": "OnePay 手续费 (3%)", "Xem chi tiết ▾": "查看详情 ▾", "Thu gọn ▴": "收起 ▴", "Đang chuyển…": "跳转中…"}, "ko": {"Ngày này không còn nhận đặt online. Vui lòng chọn ngày khác hoặc gọi hotline 088.606.8886.": "이 날짜는 온라인 예약이 마감되었습니다. 다른 날짜를 선택하시거나 핫라인 088.606.8886으로 전화해 주세요.", "Ngày này không nhận đặt online, vui lòng chọn ngày khác hoặc gọi hotline 088.606.8886.": "이 날짜는 온라인 예약을 받지 않습니다. 다른 날짜를 선택하시거나 핫라인 088.606.8886으로 전화해 주세요.", "Giá áp dụng từ ": "적용 시작일 ", "Đoàn ": "단체 ", " khách cần điều hành báo giá. Vui lòng liên hệ Rooty Trip.": " 명은 운영팀의 견적이 필요합니다. Rooty Trip에 문의해 주세요.", "Giá theo ngày đi ": "출발일 요금 ", "Tour riêng · mức tối thiểu ": "프라이빗 투어 · 최소 ", " khách × ": " 명 × ", " người lớn × ": " 명(성인) × ", " trẻ em × ": " 명(아동) × ", "Ưu đãi tour riêng −": "프라이빗 투어 할인 −", "Không dùng xe đưa đón (xe ": "픽업 차량 미이용 (차량 ", " chỗ)": " 인승)", "Phụ thu đón / trả ": "픽업/드롭 추가 요금 ", "Không dùng hướng dẫn viên": "가이드 없음", "Ưu đãi nhóm từ vé thứ 5": "5번째 티켓부터 단체 할인", "Nhóm đông, vui lòng liên hệ để báo phụ thu đón.": "인원이 많은 경우 픽업 추가 요금은 문의해 주세요.", "Phụ thu đón ": "픽업 추가 요금 ", " (theo nhóm)": " (단체당)", "Tự túc đến điểm tập trung (": "집합 장소까지 개별 이동 (", " khách)": " 명)", "Hành lý chiếm ghế xe (": "짐이 차지하는 좌석 (", " ghế)": " 석)", "Không dùng ": "이용 안 함: ", "bữa ăn": "식사", "khách": "인원", "<optgroup label=\"Không phụ thu\">": "<optgroup label=\"추가 요금 없음\">", "Khu vực trung tâm": "중심 지역", "<optgroup label=\"Điểm đón / ghé thêm · theo xe ": "<optgroup label=\"추가 픽업 / 경유지 · 차량 ", " chỗ\">": " 인승\">", "liên hệ vận hành": "운영팀 문의", "không phụ thu": "추가 요금 없음", "<optgroup label=\"Tự túc\">": "<optgroup label=\"개별 이동\">", "Không dùng xe đưa đón (−": "픽업 차량 미이용 (−", "phụ thu theo khách": "1인당 추가 요금", "/nhóm": "/단체", "<optgroup label=\"Nhóm A · Miễn phí đưa đón\">": "<optgroup label=\"A 그룹 · 무료 픽업·드롭\">", "<optgroup label=\"Nhóm B · Phụ thu đón ngoài khu vực\">": "<optgroup label=\"B 그룹 · 지역 외 픽업 추가 요금\">", "<optgroup label=\"Nhóm C · Tự túc\">": "<optgroup label=\"C 그룹 · 개별 이동\">", "Tự túc đến điểm tập trung (−": "집합 장소까지 개별 이동 (−", "/khách)": "/인)", "<li class=\"rtt-goiy-0\">Không thấy gợi ý – thử tên khác, hoặc bấm «Không tìm thấy địa chỉ trong gợi ý».</li>": "<li class=\"rtt-goiy-0\">추천 결과가 없습니다 – 다른 이름으로 검색하거나 «추천 목록에 주소가 없음»을 누르세요.</li>", " người lớn": " 명(성인)", " trẻ em": " 명(아동)", " em bé": " 명(유아)", "Tự túc đến điểm tập trung": "집합 장소까지 개별 이동", "Ngày đi": "출발일", "Chưa chọn ngày": "날짜 미선택", "Loại tour": "투어 유형", "Số khách": "인원", "Điểm đón": "픽업 장소", "Chưa nhập điểm đón": "픽업 장소 미입력", "Trả khách": "드롭 장소", "Khách cũ": "재방문 고객", "Có (CSKH xác nhận giảm 10%)": "예 (고객센터 확인 후 10% 할인)", "Ghi chú": "메모", "/khách có suất ăn)": "/식사 인원 1인)", "Thêm ": "추가 ", "<option value=\"-1\">Tiếng Việt (đã gồm)</option>": "<option value=\"-1\">베트남어 가이드 (포함)</option>", "/ngày)</option>": "/일)</option>", "<option value=\"-2\">Không dùng hướng dẫn viên (−": "<option value=\"-2\">가이드 없음 (−", "/đoàn)</option>": "/단체)</option>", "<div class=\"rtt-cnt\"><button type=\"button\" data-b=\"-1\" aria-label=\"Bớt\">−</button><output>0</output><button type=\"button\" data-b=\"1\" aria-label=\"Thêm\">+</button></div></div>": "<div class=\"rtt-cnt\"><button type=\"button\" data-b=\"-1\" aria-label=\"줄이기\">−</button><output>0</output><button type=\"button\" data-b=\"1\" aria-label=\"늘리기\">+</button></div></div>", "Gói này chưa có giá đặt online. Vui lòng liên hệ Rooty Trip để được báo giá.": "이 상품은 아직 온라인 요금이 없습니다. Rooty Trip에 견적을 문의해 주세요.", "/khách": "/인", "Liên hệ": "문의하기", "Giá theo số khách trong đoàn": "인원수별 요금", " · giảm ": " · 할인 ", " · từ 10 vé giảm ": " · 10매 이상 할인 ", "Miễn phí đưa đón": "무료 픽업·드롭", "Phụ thu +": "추가 요금 +", "Giảm ": "할인 ", "Không phụ thu (0đ)": "추가 요금 없음 (0đ)", "Đoàn tự đi đến điểm bắt đầu tour, không dùng xe đưa đón.": "단체가 투어 출발 장소까지 직접 이동하며 픽업 차량을 이용하지 않습니다.", "Khách tự đến điểm tập trung của tour, không dùng xe đưa đón.": "고객이 투어 집합 장소까지 직접 이동하며 픽업 차량을 이용하지 않습니다.", "Khu vực đón: ": "픽업 지역: ", "ngoài các vùng đã có": "목록 외 지역", " · trả: ": " · 드롭: ", "phụ thu: Vận hành xác nhận qua Zalo": "추가 요금: 운영팀이 Zalo로 확인", "phụ thu +": "추가 요금 +", "không phụ thu (0đ)": "추가 요금 없음 (0đ)", "Phụ thu: Vận hành xác nhận": "추가 요금: 운영팀 확인", "Nhập địa chỉ đón": "픽업 주소 입력", "Đoàn tự đi, không dùng xe đưa đón (−": "단체 개별 이동, 픽업 차량 미이용 (−", " em bé</span><strong>Miễn phí</strong></p>": " 명(유아)</span><strong>무료</strong></p>", "Tiết kiệm ": "절약 ", "Mở chọn": "펼치기", "Thu gọn": "접기", "khách cũ": "재방문 고객", " trải nghiệm": " 개 체험", "có ghi chú": "메모 있음", "Đã chọn: ": "선택됨: ", "Dịch vụ, khách cũ, lặn biển, ghi chú": "서비스, 가이드, 해양 액티비티, 메모", "Vui lòng chọn ngày khởi hành.": "출발일을 선택해 주세요.", "Gói này cần liên hệ Rooty Trip để báo giá.": "이 상품은 Rooty Trip에 견적을 문의해 주세요.", "Vui lòng nhập điểm đón.": "픽업 장소를 입력해 주세요.", "<p class=\"rtt-pm-tong\"><span>Tổng thanh toán</span><strong>": "<p class=\"rtt-pm-tong\"><span>총 결제 금액</span><strong>", "<p class=\"rtt-pm-don\">Thanh toán bằng VNĐ: ": "<p class=\"rtt-pm-don\">VND 결제: ", "<p class=\"rtt-pm-don\">Điểm đón: ": "<p class=\"rtt-pm-don\">픽업 장소: ", "Tự túc": "개별 이동", "Vui lòng điền đủ và đúng các ô có dấu *.": "* 표시된 항목을 모두 정확히 입력해 주세요.", "Chưa gửi được thông tin đặt tour. Vui lòng kiểm tra lại các ô trong khung vừa mở.": "예약 정보를 보내지 못했습니다. 방금 열린 창의 항목을 다시 확인해 주세요.", "Vui lòng bấm xác minh bên dưới, hệ thống sẽ tự chuyển sang thanh toán.": "아래 인증을 완료하시면 자동으로 결제 단계로 이동합니다.", "Đang chuyển sang trang thanh toán…": "결제 페이지로 이동 중…", "Trang chưa tải xong, vui lòng thử lại sau vài giây.": "페이지가 아직 로딩 중입니다. 잠시 후 다시 시도해 주세요.", "Chưa mở được khung đặt tour, vui lòng gọi 088.606.8886.": "예약 창을 열지 못했습니다. 088.606.8886으로 전화해 주세요.", "Trang chủ": "홈", "Tour Phú Quốc trong ngày": "푸꾸옥 일일 투어", "🚤 Tour trong ngày": "🚤 일일 투어", "⬇ Tải lịch trình": "⬇ 일정표 다운로드", "Mục lục tour": "투어 목차", "Giới thiệu": "소개", "Lịch trình": "일정", "Bao gồm & Không bao gồm": "포함 및 불포함", "Chính sách": "규정", "Dịch vụ bao gồm": "포함 사항", "Dịch vụ không bao gồm": "불포함 사항", "Đặt tour": "투어 예약", "Đơn giá / người lớn": "요금 / 성인", "1. Ngày khởi hành": "1. 출발일", "2. Chọn loại tour": "2. 투어 유형 선택", "Bảng giá tour riêng →": "프라이빗 투어 요금표 →", "3. Số lượng hành khách": "3. 인원수", "Người lớn": "성인", "Bớt người lớn": "성인 줄이기", "Thêm người lớn": "성인 늘리기", "Trẻ em": "아동", "Bớt trẻ em": "아동 줄이기", "Thêm trẻ em": "아동 늘리기", "Em bé": "유아", "Bớt em bé": "유아 줄이기", "Thêm em bé": "유아 늘리기", "Dưới 1m (miễn phí)": "1m 미만 (무료)", "Từ 1.4m trở lên": "1.4m 이상", "Từ 1m đến 1.39m": "1m – 1.39m", "Từ 1m4 trở lên": "1.4m 이상", "Từ 1m – 1m39": "1m – 1.39m", "Từ 1m đến dưới 1.4m": "1m 이상 1.4m 미만", "4. Điểm đón / trả khách": "4. 픽업 / 드롭 장소", "Khu vực đón": "픽업 지역", "Nhập tên khách sạn / resort / địa chỉ đón *": "호텔 / 리조트 이름 또는 픽업 주소 입력 *", "(chỉ một số khu ngoài trung tâm có phụ thu).": "(중심 외 일부 지역만 추가 요금이 있습니다).", "Trả khách ở điểm khác (chỉ tính phụ thu mức cao hơn)": "다른 장소에서 하차 (더 높은 추가 요금만 적용)", "Địa chỉ trả khách": "드롭 주소", "Vận hành sẽ xác nhận phụ thu qua Zalo": "운영팀이 Zalo로 추가 요금을 확인해 드립니다", "Hành lý chiếm ghế xe (+": "짐이 차지하는 좌석 (+", "/ghế)": "/석)", "Chỉ tính khi dùng ghế xe ghép để hành lý": "합승 차량 좌석에 짐을 둘 때만 부과됩니다", "Bớt ghế hành lý": "짐 좌석 줄이기", "Thêm ghế hành lý": "짐 좌석 늘리기", "Thêm tuỳ chọn": "옵션 추가", "5. Tùy chọn dịch vụ, HDV & khách cũ": "5. 서비스 옵션 및 가이드", "Hướng dẫn viên (tour riêng):": "가이드 (프라이빗 투어):", "Khách cũ đặt lại tour (−10%):": "재방문 고객 재예약 (−10%):", "SĐT đã đi tour với Rooty Trip": "Rooty Trip 투어 이용 시 사용한 전화번호", "SĐT khách cũ": "재방문 고객 전화번호", "Giảm 10% trên giá tour sau ưu đãi · CSKH xác nhận sau khi đặt, chưa trừ trong tạm tính": "할인 적용 후 투어 요금에서 10% 추가 할인 · 예약 후 고객센터가 확인하며 예상 금액에는 아직 반영되지 않습니다", "🤿 6. Trải nghiệm lặn biển & thể thao biển": "🤿 6. 다이빙 & 해양 스포츠 체험", "Chọn số lượng muốn thêm vào đơn": "예약에 추가할 수량을 선택하세요", ". Ghi chú cho Rooty Trip": ". Rooty Trip에 남길 메모", "Ví dụ: 1 suất ăn chay, có người lớn tuổi, cần xuất hóa đơn, giờ đón mong muốn…": "예: 채식 1인분, 어르신 동반, 세금계산서 필요, 희망 픽업 시간…", ". Tạm tính giá tour": ". 예상 요금", "Tổng thanh toán trọn gói": "총 결제 금액 (전체 포함)", "Thanh toán ngay": "지금 결제", "Tư vấn": "문의하기", "Gọi 088.606.8886": "전화 088.606.8886", "Xác nhận đặt tour": "예약 확인", "Đóng": "닫기", "Họ và tên *": "이름 *", "Số điện thoại / Zalo *": "전화번호 / WhatsApp *", "Email nhận xác nhận *": "확인 메일 받을 이메일 *", "Xác nhận & thanh toán": "확인 및 결제", "Trọn gói": "전체 포함", "Bảng giá tour riêng": "프라이빗 투어 요금표", "Giá / khách": "요금 / 1인", "Tổng đoàn (người lớn)": "단체 합계 (성인)", "Ưu đãi": "할인", "Lưu ý tour riêng:": "프라이빗 투어 안내:", "Trẻ em (1m00 – 1m39):": "아동 (1m – 1.39m):", "tính 1/2 vé;": "요금 50%;", "em bé (< 1m):": "유아 (< 1m):", "miễn phí.": "무료.", "Ưu đãi:": "할인:", "Chưa gồm": "불포함", " / người lớn": " / 성인", " / trẻ em": " / 아동", "Giá từ": "최저가", "Đặt tour ngay": "지금 예약", "Xác nhận thông tin": "정보 확인", "Đã gồm VAT 8%": "VAT 8% 포함", "Đã gồm VAT": "VAT 포함", "Vé 1–4 giảm 100k/vé · Từ vé thứ 5 giảm 150k/vé": "1–4매: 매당 100k 할인 · 5번째 티켓부터: 매당 150k 할인", "Hủy miễn phí trước 22h00 ngày trước ngày đi": "출발 전날 22:00 이전 무료 취소", "Combo vé cáp treo Hòn Thơm 1 chiều + Buffet Mango": "혼텀 케이블카 편도 + Mango 뷔페 콤보", "HDV ": "가이드 ", "Tiếng Anh": "영어", "Tiếng Trung": "중국어", "Tiếng Hàn": "한국어", "Tết Dương Lịch, +20%": "신정, +20%", "Lễ Quốc Khách, +20%": "국경절, +20%", "Giải phóng Miền Nam, +20%": "남부 해방 기념일, +20%", "Tết Nguyên Đán, +20%": "뗏(음력 설), +20%", "Noel, +20%": "크리스마스, +20%", "Giá mới từ 02/01/2027 (đã gồm phí bến cảng)": "02/01/2027부터 새 요금 (항구 이용료 포함)", "Giá không áp dụng vào các dịp Lễ, Tết.": "공휴일 및 뗏(설) 기간에는 적용되지 않는 요금입니다.", "Lặn biển (giá / khách, giá người lớn)": "다이빙 (1인 요금, 성인 기준)", "Lặn bình khí 3–4 m": "스쿠버 다이빙 3–4m", "Lặn bình khí 5–7 m": "스쿠버 다이빙 5–7m", "Có media · 20 phút": "사진/영상 포함 · 20분", "Có media · 15 phút": "사진/영상 포함 · 15분", "Không gồm media · 10 phút": "사진/영상 미포함 · 10분", "Đi bộ dưới biển · mũ VIP": "씨워킹 · VIP 헬멧", "Đi bộ dưới biển · mũ tiêu chuẩn": "씨워킹 · 스탠다드 헬멧", "Đi bộ dưới biển · mũ trải nghiệm": "씨워킹 · 체험용 헬멧", "Thể thao biển (giá / lượt)": "해양 스포츠 (1회 요금)", "lượt": "회", "Dù bay 2 người": "패러세일링 2인", "Dù bay 1 người": "패러세일링 1인", "Phao bay": "플라이피쉬", "Phao chuối 8 người": "바나나보트 8인", "Phao chuối 5 người": "바나나보트 5인", "Sofa bay": "플라잉 소파", "Mô tô nước": "제트스키", "bữa trưa": "점심", "~^Xem thêm: ": "더 보기: ", "~^(\\d+) hạng mục$": "$1개 항목", "~\\((\\d+) đánh giá\\)": "(리뷰 $1개)", "~^(\\d+\\+?) khách$": "$1명", "~^Giảm ([\\d,]+)%$": "$1% 할인", "~^Đoàn dưới (\\d+) khách:$": "$1명 미만 단체:", "~^trả bằng tổng tiền mức (\\d+) khách\\.$": "$1명 기준 총액으로 결제합니다.", "~^giá trong bảng là giá trước ưu đãi; phần giảm ([\\d,]+)% trừ khi đặt\\.$": "표의 요금은 할인 전 요금이며, $1% 할인은 예약 시 차감됩니다.", "~^Tour riêng đi theo lịch trình tour, thời gian linh động tại từng điểm\\. Giá mỗi khách tính theo tổng số khách trong đoàn \\(tối thiểu (\\d+) khách\\); trẻ em 1m – dưới 1m4 tính 1/2 vé": "프라이빗 투어는 투어 일정대로 진행되며 각 장소에서 시간을 유연하게 조정할 수 있습니다. 1인 요금은 단체 총인원에 따라 달라집니다(최소 $1명). 1m 이상 1.4m 미만 아동은 요금 50%", "~; từ (\\d+) vé giảm ([\\d,]+)%": "; $1매 이상 $2% 할인", "~; giảm ([\\d,]+)%": "; $1% 할인", "~^\\+(\\d+) ảnh$": "+$1장", "★ Điểm nổi bật của tour": "★ 투어 하이라이트", "(miễn phí)": "(무료)", "Chọn ngày & số khách": "날짜 및 인원 선택", "Liên hệ báo giá": "견적 문의", "Tổng thanh toán": "총 결제 금액", "Thanh toán": "결제하기", "✨ TOUR TRONG NGÀY PHÚ QUỐC": "✨ 푸꾸옥 당일 투어", "Tour trong ngày": "당일 투어", "Tour Nam Đảo": "남부 섬 투어", "Tour Bắc Đảo": "북부 섬 투어", "Nam Đảo": "남부", "Bắc Đảo": "북부", "🧭 Tất cả Tour Trong Ngày": "🧭 전체 당일 투어", "🚤 Tour Nam Đảo": "🚤 남부 섬 투어", "🌴 Tour Bắc Đảo": "🌴 북부 섬 투어", "Tuyến khu vực": "지역", "Tất cả tuyến Phú Quốc": "푸꾸옥 전체", "Khung giờ khởi hành": "출발 시간대", "Mọi khung giờ": "모든 시간대", "Buổi sáng – Cả ngày": "오전 – 종일", "Buổi chiều – Tối": "오후 – 저녁", "Tìm tên tour / đảo muốn đi": "투어 / 섬 검색", "VD: 3 đảo, Hòn Thơm, Rạch Vẹm…": "예: 3개 섬, 혼텀, 랏뱀…", "🔍 Tìm Tour Ngay": "🔍 투어 찾기", "Tìm tour trong ngày": "당일 투어 찾기", "Xem tour →": "투어 보기 →", "✨ Tour được chọn nhiều": "✨ 인기 투어", "Đặt ngay": "예약", "Tất cả": "전체", "Đang hiển thị": "표시 중", "chương trình Tour Phú Quốc trong ngày": "개 푸꾸옥 당일 투어", "Giá niêm yết, dịch vụ bao gồm và phụ thu ghi rõ trên trang từng tour": "가격, 포함 사항, 추가 요금은 각 투어 페이지에 안내되어 있습니다", "Giá trọn gói/khách": "1인 패키지 가격", "Không tìm thấy tour phù hợp": "조건에 맞는 투어가 없습니다", "Quý khách vui lòng chọn lại khu vực hoặc xóa từ khóa tìm kiếm để xem toàn bộ chương trình trong ngày.": "다른 지역을 선택하거나 검색어를 지우면 모든 당일 투어를 볼 수 있습니다.", "~↺ Xem tất cả (\\d+) tour": "↺ 전체 $1개 투어 보기", "~\\((\\d+) tour\\)": "($1개)", "🌿 Cam kết của Rooty Trip": "🌿 Rooty Trip의 약속", "Vì sao du khách chọn Tour trong ngày của Rooty Trip?": "여행자들이 Rooty Trip 당일 투어를 선택하는 이유는?", "Rooty Trip trực tiếp tổ chức và điều hành tour tại Phú Quốc, lịch trình và giá niêm yết rõ trên từng trang tour.": "Rooty Trip은 푸꾸옥에서 투어를 직접 기획·운영하며, 일정과 가격은 각 투어 페이지에 안내되어 있습니다.", "Chụp hình & Flycam": "사진 & 드론 촬영", "Tour cano đảo có chụp hình và quay flycam theo dịch vụ bao gồm của từng tour.": "스피드보트 섬 투어는 각 투어 포함 사항에 따라 사진과 드론 촬영을 제공합니다.", "Đưa đón tận nơi": "호텔 픽업", "Xe đón trả tại khách sạn trong khu vực đón của từng tour; phụ thu đón ngoài khu vực ghi rõ khi đặt.": "각 투어 픽업 지역 내 호텔에서 픽업·샌딩하며, 지역 외 추가 요금은 예약 시 안내됩니다.", "Giá rõ ràng": "명확한 가격", "Giá, dịch vụ bao gồm và không bao gồm ghi rõ trên trang từng tour; tạm tính hiện ngay khi chọn ngày và số khách.": "가격, 포함·불포함 사항은 각 투어 페이지에 안내되며, 날짜와 인원을 고르면 예상 금액이 바로 표시됩니다.", "Hoàn hủy theo chính sách": "정책에 따른 취소", "Tour trong ngày hủy trước 22h ngày trước ngày đi được miễn phí; hủy sau mốc này thu 100%.": "당일 투어는 출발 전날 22시 전 취소 시 무료, 이후 취소 시 100% 부과됩니다.", "TOUR \"BỎ PHỐ VỀ BIỂN\"": "도시를 떠나 바다로", "KÈO ĐI CHƠI ĐIỂM NỔI BẬT": "인기 명소 투어", "Giảm 50.000đ/vé": "1인당 50,000đ 할인", "Hủy miễn phí trước 16h30 ngày trước ngày đi": "출발 전날 16시 30분 전 무료 취소", "bữa tối set menu": "세트 메뉴 저녁 식사", "Vé Show Symphony of The Sea": "Symphony of the Sea 공연 티켓", "bữa trưa (đổi vé VinWonders không ăn)": "점심 (식사 없는 VinWonders 티켓으로 변경)", "Vé VinWonders + Buffet 350K": "VinWonders 티켓 + 350K 뷔페", "bữa trưa (đổi vé combo không ăn)": "점심 (식사 없는 콤보 티켓으로 변경)", "Combo vé VinWonders & Safari 1 ngày + set menu / buffet 350K": "VinWonders & 사파리 1일 콤보 티켓 + 350K 세트 메뉴 / 뷔페", "Combo vé cáp treo Hòn Thơm 2 chiều + Buffet Mango": "혼텀 왕복 케이블카 콤보 + 망고 뷔페", "Tour ghép": "조인 투어", "Tour riêng": "프라이빗 투어", "Tour VIP": "VIP 투어", "Ngưng bán": "판매 중지", "Xem tour": "투어 보기", "Tour này hiện ngưng bán. Vui lòng chọn tour khác hoặc liên hệ Rooty Trip để được tư vấn.": "이 투어는 현재 판매가 중지되었습니다. 다른 투어를 선택하시거나 Rooty Trip에 문의해 주세요.", "Chưa chuyển được sang trang thanh toán. Vui lòng bấm lại «Xác nhận & thanh toán» hoặc gọi / Zalo 088.606.8886 để Rooty Trip giữ chỗ.": "결제 페이지로 이동하지 못했습니다. «확인 및 결제»를 다시 누르시거나 +84 886 068 886 으로 전화 / WhatsApp 주시면 Rooty Trip이 자리를 잡아 드립니다.", "Chọn cách thanh toán": "결제 방법 선택", "Thẻ qua OnePay": "OnePay 카드 결제", "+3% phí thanh toán": "+3% 결제 수수료", "ATM nội địa": "베트남 ATM 카드", "Chuyển khoản ngân hàng": "계좌 이체", "Quét VietQR. Xác nhận khi Rooty Trip nhận được tiền.": "VietQR을 스캔하세요. Rooty Trip이 입금을 확인하면 확정됩니다.", "Phí thanh toán OnePay (3%)": "OnePay 결제 수수료 (3%)", "Xem chi tiết ▾": "자세히 ▾", "Thu gọn ▴": "접기 ▴", "Đang chuyển…": "이동 중…"}, "ja": {"Ngày này không còn nhận đặt online. Vui lòng chọn ngày khác hoặc gọi hotline 088.606.8886.": "この日はオンライン予約を受け付けておりません。別の日を選ぶか、ホットライン 088.606.8886 までお電話ください。", "Ngày này không nhận đặt online, vui lòng chọn ngày khác hoặc gọi hotline 088.606.8886.": "この日はオンライン予約を受け付けていません。別の日を選ぶか、ホットライン 088.606.8886 までお電話ください。", "Giá áp dụng từ ": "適用開始日 ", "Đoàn ": "団体 ", " khách cần điều hành báo giá. Vui lòng liên hệ Rooty Trip.": " 名様は運営チームによるお見積もりが必要です。Rooty Tripまでお問い合わせください。", "Giá theo ngày đi ": "出発日料金 ", "Tour riêng · mức tối thiểu ": "プライベートツアー · 最少 ", " khách × ": " 名 × ", " người lớn × ": " 名(大人) × ", " trẻ em × ": " 名(子供) × ", "Ưu đãi tour riêng −": "プライベートツアー割引 −", "Không dùng xe đưa đón (xe ": "送迎車なし (車両 ", " chỗ)": " 人乗り)", "Phụ thu đón / trả ": "送迎追加料金 ", "Không dùng hướng dẫn viên": "ガイドなし", "Ưu đãi nhóm từ vé thứ 5": "5枚目からグループ割引", "Nhóm đông, vui lòng liên hệ để báo phụ thu đón.": "大人数の場合は、送迎追加料金についてお問い合わせください。", "Phụ thu đón ": "送迎追加料金 ", " (theo nhóm)": " (グループ単位)", "Tự túc đến điểm tập trung (": "集合場所まで各自移動 (", " khách)": " 名)", "Hành lý chiếm ghế xe (": "荷物で使う座席 (", " ghế)": " 席)", "Không dùng ": "利用なし: ", "bữa ăn": "食事", "khách": "名", "<optgroup label=\"Không phụ thu\">": "<optgroup label=\"追加料金なし\">", "Khu vực trung tâm": "中心エリア", "<optgroup label=\"Điểm đón / ghé thêm · theo xe ": "<optgroup label=\"追加の送迎 / 立ち寄り · 車両 ", " chỗ\">": " 人乗り\">", "liên hệ vận hành": "運営チームに確認", "không phụ thu": "追加料金なし", "<optgroup label=\"Tự túc\">": "<optgroup label=\"各自移動\">", "Không dùng xe đưa đón (−": "送迎車なし (−", "phụ thu theo khách": "1名あたり追加料金", "/nhóm": "/グループ", "<optgroup label=\"Nhóm A · Miễn phí đưa đón\">": "<optgroup label=\"グループA · 送迎無料\">", "<optgroup label=\"Nhóm B · Phụ thu đón ngoài khu vực\">": "<optgroup label=\"グループB · エリア外送迎の追加料金\">", "<optgroup label=\"Nhóm C · Tự túc\">": "<optgroup label=\"グループC · 各自移動\">", "Tự túc đến điểm tập trung (−": "集合場所まで各自移動 (−", "/khách)": "/名)", "<li class=\"rtt-goiy-0\">Không thấy gợi ý – thử tên khác, hoặc bấm «Không tìm thấy địa chỉ trong gợi ý».</li>": "<li class=\"rtt-goiy-0\">候補が見つかりません – 別の名前で試すか、«候補に住所がない» を押してください。</li>", " người lớn": " 名(大人)", " trẻ em": " 名(子供)", " em bé": " 名(幼児)", "Tự túc đến điểm tập trung": "集合場所まで各自移動", "Ngày đi": "出発日", "Chưa chọn ngày": "日付未選択", "Loại tour": "ツアータイプ", "Số khách": "人数", "Điểm đón": "お迎え場所", "Chưa nhập điểm đón": "お迎え場所未入力", "Trả khách": "お送り先", "Khách cũ": "リピーター", "Có (CSKH xác nhận giảm 10%)": "はい（カスタマーサービス確認後10%割引）", "Ghi chú": "備考", "/khách có suất ăn)": "/食事付きの方1名)", "Thêm ": "追加 ", "<option value=\"-1\">Tiếng Việt (đã gồm)</option>": "<option value=\"-1\">ベトナム語ガイド（込み）</option>", "/ngày)</option>": "/日)</option>", "<option value=\"-2\">Không dùng hướng dẫn viên (−": "<option value=\"-2\">ガイドなし (−", "/đoàn)</option>": "/グループ)</option>", "<div class=\"rtt-cnt\"><button type=\"button\" data-b=\"-1\" aria-label=\"Bớt\">−</button><output>0</output><button type=\"button\" data-b=\"1\" aria-label=\"Thêm\">+</button></div></div>": "<div class=\"rtt-cnt\"><button type=\"button\" data-b=\"-1\" aria-label=\"減らす\">−</button><output>0</output><button type=\"button\" data-b=\"1\" aria-label=\"増やす\">+</button></div></div>", "Gói này chưa có giá đặt online. Vui lòng liên hệ Rooty Trip để được báo giá.": "このプランはオンライン料金がまだありません。お見積もりは Rooty Trip までお問い合わせください。", "/khách": "/名", "Liên hệ": "お問い合わせ", "Giá theo số khách trong đoàn": "人数別料金", " · giảm ": " · 割引 ", " · từ 10 vé giảm ": " · 10枚以上で割引 ", "Miễn phí đưa đón": "送迎無料", "Phụ thu +": "追加料金 +", "Giảm ": "割引 ", "Không phụ thu (0đ)": "追加料金なし (0đ)", "Đoàn tự đi đến điểm bắt đầu tour, không dùng xe đưa đón.": "グループで各自ツアー出発地点へ向かい、送迎車は利用しません。", "Khách tự đến điểm tập trung của tour, không dùng xe đưa đón.": "お客様ご自身でツアーの集合場所へ向かい、送迎車は利用しません。", "Khu vực đón: ": "お迎えエリア： ", "ngoài các vùng đã có": "掲載エリア外", " · trả: ": " · お送り先： ", "phụ thu: Vận hành xác nhận qua Zalo": "追加料金：運営チームが Zalo で確認", "phụ thu +": "追加料金 +", "không phụ thu (0đ)": "追加料金なし (0đ)", "Phụ thu: Vận hành xác nhận": "追加料金：運営チームが確認", "Nhập địa chỉ đón": "お迎え先の住所を入力", "Đoàn tự đi, không dùng xe đưa đón (−": "グループで各自移動、送迎車なし (−", " em bé</span><strong>Miễn phí</strong></p>": " 名(幼児)</span><strong>無料</strong></p>", "Tiết kiệm ": "お得 ", "Mở chọn": "開く", "Thu gọn": "閉じる", "khách cũ": "リピーター", " trải nghiệm": " 件の体験", "có ghi chú": "備考あり", "Đã chọn: ": "選択済み： ", "Dịch vụ, khách cũ, lặn biển, ghi chú": "サービス・ガイド・マリンアクティビティ・備考", "Vui lòng chọn ngày khởi hành.": "出発日を選択してください。", "Gói này cần liên hệ Rooty Trip để báo giá.": "このプランは Rooty Trip にお見積もりをご依頼ください。", "Vui lòng nhập điểm đón.": "お迎え場所を入力してください。", "<p class=\"rtt-pm-tong\"><span>Tổng thanh toán</span><strong>": "<p class=\"rtt-pm-tong\"><span>お支払い合計</span><strong>", "<p class=\"rtt-pm-don\">Thanh toán bằng VNĐ: ": "<p class=\"rtt-pm-don\">VND でのお支払い： ", "<p class=\"rtt-pm-don\">Điểm đón: ": "<p class=\"rtt-pm-don\">お迎え場所： ", "Tự túc": "各自移動", "Vui lòng điền đủ và đúng các ô có dấu *.": "* の付いた項目をすべて正しく入力してください。", "Chưa gửi được thông tin đặt tour. Vui lòng kiểm tra lại các ô trong khung vừa mở.": "予約情報を送信できませんでした。開いたフォームの項目をご確認ください。", "Vui lòng bấm xác minh bên dưới, hệ thống sẽ tự chuyển sang thanh toán.": "下の認証を完了すると、自動的にお支払いへ進みます。", "Đang chuyển sang trang thanh toán…": "お支払いページへ移動中…", "Trang chưa tải xong, vui lòng thử lại sau vài giây.": "ページの読み込みが完了していません。数秒後にもう一度お試しください。", "Chưa mở được khung đặt tour, vui lòng gọi 088.606.8886.": "予約フォームを開けませんでした。088.606.8886 までお電話ください。", "Trang chủ": "ホーム", "Tour Phú Quốc trong ngày": "フーコック日帰りツアー", "🚤 Tour trong ngày": "🚤 日帰りツアー", "⬇ Tải lịch trình": "⬇ 旅程をダウンロード", "Mục lục tour": "ツアー目次", "Giới thiệu": "概要", "Lịch trình": "旅程", "Bao gồm & Không bao gồm": "含まれるもの・含まれないもの", "Chính sách": "規約", "Dịch vụ bao gồm": "含まれるもの", "Dịch vụ không bao gồm": "含まれないもの", "Đặt tour": "ツアー予約", "Đơn giá / người lớn": "料金 / 大人", "1. Ngày khởi hành": "1. 出発日", "2. Chọn loại tour": "2. ツアータイプを選択", "Bảng giá tour riêng →": "プライベートツアー料金表 →", "3. Số lượng hành khách": "3. 人数", "Người lớn": "大人", "Bớt người lớn": "大人を減らす", "Thêm người lớn": "大人を増やす", "Trẻ em": "子供", "Bớt trẻ em": "子供を減らす", "Thêm trẻ em": "子供を増やす", "Em bé": "幼児", "Bớt em bé": "幼児を減らす", "Thêm em bé": "幼児を増やす", "Dưới 1m (miễn phí)": "1m未満（無料）", "Từ 1.4m trở lên": "1.4m以上", "Từ 1m đến 1.39m": "1m～1.39m", "Từ 1m4 trở lên": "1.4m以上", "Từ 1m – 1m39": "1m～1.39m", "Từ 1m đến dưới 1.4m": "1m以上1.4m未満", "4. Điểm đón / trả khách": "4. お迎え / お送り場所", "Khu vực đón": "お迎えエリア", "Nhập tên khách sạn / resort / địa chỉ đón *": "ホテル / リゾート名またはお迎え先住所を入力 *", "(chỉ một số khu ngoài trung tâm có phụ thu).": "（中心部以外の一部エリアのみ追加料金あり）。", "Trả khách ở điểm khác (chỉ tính phụ thu mức cao hơn)": "別の場所でお送り（高い方の追加料金のみ適用）", "Địa chỉ trả khách": "お送り先住所", "Vận hành sẽ xác nhận phụ thu qua Zalo": "追加料金は運営チームが Zalo でご連絡します", "Hành lý chiếm ghế xe (+": "荷物で使う座席 (+", "/ghế)": "/席)", "Chỉ tính khi dùng ghế xe ghép để hành lý": "相乗り車の座席に荷物を置く場合のみ料金がかかります", "Bớt ghế hành lý": "荷物席を減らす", "Thêm ghế hành lý": "荷物席を増やす", "Thêm tuỳ chọn": "オプションを追加", "5. Tùy chọn dịch vụ, HDV & khách cũ": "5. サービスオプション・ガイド", "Hướng dẫn viên (tour riêng):": "ガイド（プライベートツアー）：", "Khách cũ đặt lại tour (−10%):": "リピーターの再予約 (−10%)：", "SĐT đã đi tour với Rooty Trip": "以前 Rooty Trip のツアーで使った電話番号", "SĐT khách cũ": "リピーターの電話番号", "Giảm 10% trên giá tour sau ưu đãi · CSKH xác nhận sau khi đặt, chưa trừ trong tạm tính": "割引後のツアー料金からさらに10%割引 · 予約後にカスタマーサービスが確認し、概算には未反映", "🤿 6. Trải nghiệm lặn biển & thể thao biển": "🤿 6. ダイビング＆マリンスポーツ体験", "Chọn số lượng muốn thêm vào đơn": "予約に追加する数を選択してください", ". Ghi chú cho Rooty Trip": ". Rooty Trip への備考", "Ví dụ: 1 suất ăn chay, có người lớn tuổi, cần xuất hóa đơn, giờ đón mong muốn…": "例：ベジタリアン食1名分、高齢の方同行、領収書（インボイス）が必要、希望のお迎え時間…", ". Tạm tính giá tour": ". 料金の概算", "Tổng thanh toán trọn gói": "お支払い合計（すべて込み）", "Thanh toán ngay": "今すぐ支払う", "Tư vấn": "相談する", "Gọi 088.606.8886": "電話 088.606.8886", "Xác nhận đặt tour": "予約の確認", "Đóng": "閉じる", "Họ và tên *": "氏名 *", "Số điện thoại / Zalo *": "電話番号 / WhatsApp *", "Email nhận xác nhận *": "確認メールの送信先 *", "Xác nhận & thanh toán": "確認して支払う", "Trọn gói": "すべて込み", "Bảng giá tour riêng": "プライベートツアー料金表", "Giá / khách": "料金 / 1名", "Tổng đoàn (người lớn)": "グループ合計（大人）", "Ưu đãi": "割引", "Lưu ý tour riêng:": "プライベートツアーの注意事項：", "Trẻ em (1m00 – 1m39):": "子供（1m～1.39m）：", "tính 1/2 vé;": "半額；", "em bé (< 1m):": "幼児（< 1m）：", "miễn phí.": "無料。", "Ưu đãi:": "割引：", "Chưa gồm": "含まれない", " / người lớn": " / 大人", " / trẻ em": " / 子供", "Giá từ": "料金", "Đặt tour ngay": "今すぐ予約", "Xác nhận thông tin": "情報を確認", "Đã gồm VAT 8%": "VAT 8%込み", "Đã gồm VAT": "VAT込み", "Vé 1–4 giảm 100k/vé · Từ vé thứ 5 giảm 150k/vé": "1～4枚目：1枚100k割引 · 5枚目から：1枚150k割引", "Hủy miễn phí trước 22h00 ngày trước ngày đi": "出発前日22:00までキャンセル無料", "Combo vé cáp treo Hòn Thơm 1 chiều + Buffet Mango": "ホントム島ロープウェイ片道 + Mango ビュッフェ セット", "HDV ": "ガイド ", "Tiếng Anh": "英語", "Tiếng Trung": "中国語", "Tiếng Hàn": "韓国語", "Tết Dương Lịch, +20%": "元日, +20%", "Lễ Quốc Khách, +20%": "国慶節, +20%", "Giải phóng Miền Nam, +20%": "南部解放記念日, +20%", "Tết Nguyên Đán, +20%": "テト（旧正月）, +20%", "Noel, +20%": "クリスマス, +20%", "Giá mới từ 02/01/2027 (đã gồm phí bến cảng)": "02/01/2027からの新料金（港湾使用料込み）", "Giá không áp dụng vào các dịp Lễ, Tết.": "祝日およびテト（旧正月）期間は適用されません。", "Lặn biển (giá / khách, giá người lớn)": "ダイビング（1名料金・大人料金）", "Lặn bình khí 3–4 m": "スキューバダイビング 3～4m", "Lặn bình khí 5–7 m": "スキューバダイビング 5～7m", "Có media · 20 phút": "写真・動画付き · 20分", "Có media · 15 phút": "写真・動画付き · 15分", "Không gồm media · 10 phút": "写真・動画なし · 10分", "Đi bộ dưới biển · mũ VIP": "シーウォーカー · VIPヘルメット", "Đi bộ dưới biển · mũ tiêu chuẩn": "シーウォーカー · スタンダードヘルメット", "Đi bộ dưới biển · mũ trải nghiệm": "シーウォーカー · 体験用ヘルメット", "Thể thao biển (giá / lượt)": "マリンスポーツ（1回料金）", "lượt": "回", "Dù bay 2 người": "パラセーリング 2名", "Dù bay 1 người": "パラセーリング 1名", "Phao bay": "フライフィッシュ", "Phao chuối 8 người": "バナナボート 8名", "Phao chuối 5 người": "バナナボート 5名", "Sofa bay": "フライングソファ", "Mô tô nước": "ジェットスキー", "bữa trưa": "昼食", "~^Xem thêm: ": "もっと見る： ", "~^(\\d+) hạng mục$": "$1項目", "~\\((\\d+) đánh giá\\)": "(口コミ$1件)", "~^(\\d+\\+?) khách$": "$1名", "~^Giảm ([\\d,]+)%$": "$1%割引", "~^Đoàn dưới (\\d+) khách:$": "$1名未満のグループ：", "~^trả bằng tổng tiền mức (\\d+) khách\\.$": "$1名料金の合計額でお支払いいただきます。", "~^giá trong bảng là giá trước ưu đãi; phần giảm ([\\d,]+)% trừ khi đặt\\.$": "表の料金は割引前の料金です。$1%の割引はご予約時に差し引かれます。", "~^Tour riêng đi theo lịch trình tour, thời gian linh động tại từng điểm\\. Giá mỗi khách tính theo tổng số khách trong đoàn \\(tối thiểu (\\d+) khách\\); trẻ em 1m – dưới 1m4 tính 1/2 vé": "プライベートツアーはツアーの旅程どおりに進み、各スポットでの時間は柔軟に調整できます。1名あたりの料金はグループの総人数によって決まります（最少$1名）。1m以上1.4m未満の子供は半額", "~; từ (\\d+) vé giảm ([\\d,]+)%": "; $1枚以上で$2%割引", "~; giảm ([\\d,]+)%": "; $1%割引", "~^\\+(\\d+) ảnh$": "+$1枚", "★ Điểm nổi bật của tour": "★ ツアーの見どころ", "(miễn phí)": "（無料）", "Chọn ngày & số khách": "日付と人数を選択", "Liên hệ báo giá": "お見積りはお問い合わせ", "Tổng thanh toán": "お支払い合計", "Thanh toán": "お支払いへ", "✨ TOUR TRONG NGÀY PHÚ QUỐC": "✨ フーコック日帰りツアー", "Tour trong ngày": "日帰りツアー", "Tour Nam Đảo": "南部ツアー", "Tour Bắc Đảo": "北部ツアー", "Nam Đảo": "南部", "Bắc Đảo": "北部", "🧭 Tất cả Tour Trong Ngày": "🧭 すべての日帰りツアー", "🚤 Tour Nam Đảo": "🚤 南部ツアー", "🌴 Tour Bắc Đảo": "🌴 北部ツアー", "Tuyến khu vực": "エリア", "Tất cả tuyến Phú Quốc": "フーコック全域", "Khung giờ khởi hành": "出発時間帯", "Mọi khung giờ": "すべての時間帯", "Buổi sáng – Cả ngày": "午前 – 終日", "Buổi chiều – Tối": "午後 – 夜", "Tìm tên tour / đảo muốn đi": "ツアー名・島で検索", "VD: 3 đảo, Hòn Thơm, Rạch Vẹm…": "例：3島、ホントム、ラックベム…", "🔍 Tìm Tour Ngay": "🔍 ツアーを探す", "Tìm tour trong ngày": "日帰りツアーを探す", "Xem tour →": "ツアーを見る →", "✨ Tour được chọn nhiều": "✨ 人気のツアー", "Đặt ngay": "予約", "Tất cả": "すべて", "Đang hiển thị": "表示中", "chương trình Tour Phú Quốc trong ngày": "件のフーコック日帰りツアー", "Giá niêm yết, dịch vụ bao gồm và phụ thu ghi rõ trên trang từng tour": "料金・含まれるもの・追加料金は各ツアーページに記載しています", "Giá trọn gói/khách": "1名あたりパッケージ料金", "Không tìm thấy tour phù hợp": "該当するツアーがありません", "Quý khách vui lòng chọn lại khu vực hoặc xóa từ khóa tìm kiếm để xem toàn bộ chương trình trong ngày.": "別のエリアを選ぶか検索語を消すと、すべての日帰りツアーが表示されます。", "~↺ Xem tất cả (\\d+) tour": "↺ 全$1件のツアーを見る", "~\\((\\d+) tour\\)": "($1件)", "🌿 Cam kết của Rooty Trip": "🌿 Rooty Tripのお約束", "Vì sao du khách chọn Tour trong ngày của Rooty Trip?": "Rooty Tripの日帰りツアーが選ばれる理由は？", "Rooty Trip trực tiếp tổ chức và điều hành tour tại Phú Quốc, lịch trình và giá niêm yết rõ trên từng trang tour.": "Rooty Tripはフーコックでツアーを直接企画・運営しています。行程と料金は各ツアーページに記載しています。", "Chụp hình & Flycam": "写真＆ドローン撮影", "Tour cano đảo có chụp hình và quay flycam theo dịch vụ bao gồm của từng tour.": "スピードボートの島ツアーは、各ツアーの内容に応じて写真とドローン撮影が含まれます。", "Đưa đón tận nơi": "ホテル送迎", "Xe đón trả tại khách sạn trong khu vực đón của từng tour; phụ thu đón ngoài khu vực ghi rõ khi đặt.": "各ツアーの送迎エリア内のホテルで送迎します。エリア外の追加料金は予約時に表示されます。", "Giá rõ ràng": "明確な料金", "Giá, dịch vụ bao gồm và không bao gồm ghi rõ trên trang từng tour; tạm tính hiện ngay khi chọn ngày và số khách.": "料金・含まれるもの・含まれないものは各ツアーページに記載。日付と人数を選ぶとすぐに概算が表示されます。", "Hoàn hủy theo chính sách": "規定に沿ったキャンセル", "Tour trong ngày hủy trước 22h ngày trước ngày đi được miễn phí; hủy sau mốc này thu 100%.": "日帰りツアーは出発前日22時までのキャンセルは無料、それ以降は100%を申し受けます。", "TOUR \"BỎ PHỐ VỀ BIỂN\"": "街を離れて海へ", "KÈO ĐI CHƠI ĐIỂM NỔI BẬT": "人気スポット巡り", "Giảm 50.000đ/vé": "1名あたり50,000đ割引", "Hủy miễn phí trước 16h30 ngày trước ngày đi": "出発前日16:30までキャンセル無料", "bữa tối set menu": "セットメニューの夕食", "Vé Show Symphony of The Sea": "Symphony of the Seaショーチケット", "bữa trưa (đổi vé VinWonders không ăn)": "昼食（食事なしのVinWondersチケットに変更）", "Vé VinWonders + Buffet 350K": "VinWondersチケット＋350Kビュッフェ", "bữa trưa (đổi vé combo không ăn)": "昼食（食事なしのコンボチケットに変更）", "Combo vé VinWonders & Safari 1 ngày + set menu / buffet 350K": "VinWonders＆サファリ1日コンボチケット＋350Kセットメニュー／ビュッフェ", "Combo vé cáp treo Hòn Thơm 2 chiều + Buffet Mango": "ホントム往復ロープウェイ＋Mangoビュッフェのコンボ", "Tour ghép": "混載ツアー", "Tour riêng": "プライベートツアー", "Tour VIP": "VIPツアー", "Ngưng bán": "販売終了", "Xem tour": "ツアーを見る", "Tour này hiện ngưng bán. Vui lòng chọn tour khác hoặc liên hệ Rooty Trip để được tư vấn.": "このツアーは現在販売を終了しています。ほかのツアーをお選びいただくか、Rooty Tripにお問い合わせください。", "Chưa chuyển được sang trang thanh toán. Vui lòng bấm lại «Xác nhận & thanh toán» hoặc gọi / Zalo 088.606.8886 để Rooty Trip giữ chỗ.": "お支払いページに移動できませんでした。「確認して支払う」をもう一度押すか、+84 886 068 886 にお電話 / WhatsApp ください。Rooty Trip がお席を確保します。", "Chọn cách thanh toán": "お支払い方法を選択", "Thẻ qua OnePay": "OnePay カード決済", "+3% phí thanh toán": "+3% 決済手数料", "ATM nội địa": "ベトナム ATM カード", "Chuyển khoản ngân hàng": "銀行振込", "Quét VietQR. Xác nhận khi Rooty Trip nhận được tiền.": "VietQR をスキャン。Rooty Trip が入金を確認後に確定します。", "Phí thanh toán OnePay (3%)": "OnePay 決済手数料 (3%)", "Xem chi tiết ▾": "詳細 ▾", "Thu gọn ▴": "閉じる ▴", "Đang chuyển…": "移動中…"}}
RTTI18N
		, true );
	}
	return $d;
}

/** «Không bao gồm» các thứ tiếng (tách 2 thẻ bao gồm / không bao gồm). */
function rooty_tnd_re_khong() {
	return '/(chưa|không)\s+bao\s+gồm|not\s+includ|exclu|не\s+входит|не\s+включ|不包含|不包括|不含|费用不含|불포함|포함되지\s*않|含まれない|含まれません/iu';
}

/** Dịch chữ khung giao diện trong HTML trang (chữ giữa thẻ + placeholder / aria-label / title / label). Bỏ qua <script>, <style>. */
function rooty_tnd_dich_html( $html ) {
	$ng = rooty_tnd_ng();
	$d  = rooty_tnd_tu_dien()[ $ng ] ?? null;
	if ( 'vi' === $ng || ! $d ) {
		return $html;
	}
	$re  = array();
	$cum = array();
	foreach ( $d as $vi => $tr ) {
		if ( '~' === substr( $vi, 0, 1 ) ) {
			$re[ '#' . str_replace( '#', '\#', substr( $vi, 1 ) ) . '#u' ] = $tr; // mẫu có «/» (vd «1/2 vé») → dùng dấu # bao mẫu
		} elseif ( mb_strlen( $vi ) >= 6 ) {
			$cum[ $vi ] = $tr;
		}
	}
	uksort( $cum, function ( $a, $b ) { return mb_strlen( $b ) <=> mb_strlen( $a ); } );
	$dich = function ( $t ) use ( $d, $re, $cum ) {
		$x = trim( html_entity_decode( $t, ENT_QUOTES, 'UTF-8' ) );
		if ( '' === $x || ! preg_match( '/[^\x00-\x7F]/', $x ) ) {
			return $t;
		}
		if ( isset( $d[ $x ] ) ) {
			return str_replace( $x, esc_html( $d[ $x ] ), html_entity_decode( $t, ENT_QUOTES, 'UTF-8' ) );
		}
		$y = $x;
		foreach ( $re as $p => $r ) {
			$z = @preg_replace( $p, $r, $y ); // mẫu lỗi → bỏ qua, không xoá chữ
			$y = null === $z ? $y : $z;
		}
		$y = strtr( $y, $cum );
		return $y === $x ? $t : str_replace( $x, esc_html( $y ), html_entity_decode( $t, ENT_QUOTES, 'UTF-8' ) );
	};
	$phan = preg_split( '#(<script\b.*?</script>|<style\b.*?</style>)#is', $html, -1, PREG_SPLIT_DELIM_CAPTURE );
	foreach ( $phan as $i => $p ) {
		if ( $i % 2 ) {
			continue;
		}
		$p          = preg_replace_callback( '/>([^<>]+)</u', function ( $m ) use ( $dich ) { return '>' . $dich( $m[1] ) . '<'; }, $p );
		$phan[ $i ] = preg_replace_callback( '/\s(placeholder|aria-label|title|label|data-no-price|data-submit-button)="([^"]*)"/u', function ( $m ) use ( $dich ) { return ' ' . $m[1] . '="' . esc_attr( html_entity_decode( $dich( $m[2] ), ENT_QUOTES, 'UTF-8' ) ) . '"'; }, $p );
	}
	return implode( '', $phan );
}

/** Tour trong ngày (bản tiếng Việt). */
function rooty_tnd_la( $id ) {
	$id = (int) $id;
	if ( ! $id || 'product' !== get_post_type( $id ) || ! function_exists( 'get_field' ) ) {
		return false;
	}
	$vi = (int) apply_filters( 'wpml_object_id', $id, 'product', true, 'vi' );
	return 'tour' === get_field( 'type_single_product', $id ) && has_term( 'tour-trong-ngay', 'product_cat', $vi ?: $id );
}

function rooty_tnd_tien( $n ) {
	return number_format( (float) $n, 0, ',', '.' ) . 'đ';
}

function rooty_tnd_anh_id( $x ) {
	return is_array( $x ) ? (int) ( $x['ID'] ?? $x['id'] ?? 0 ) : (int) $x;
}

/** Các mục nội dung của theme (list_desc_single_product): loại gal / nor / journeys / faqs. */
function rooty_tnd_muc( $id ) {
	return array_values( array_filter( (array) get_field( 'list_desc_single_product', $id ), 'is_array' ) );
}

/** Gói = các dòng «Loại gói dịch vụ» của theme; giá theo ngày đi + ưu đãi nhóm tour ghép. */
function rooty_tnd_goi( $pid ) {
	$k  = 'type_product_tour';
	$vi = function_exists( 'rooty_tnd_vi' ) ? rooty_tnd_vi( $pid ) : (int) $pid;
	if ( $vi !== (int) $pid ) { // bản dịch: giá, giá theo ngày, ưu đãi theo bản tiếng Việt; tên gói theo dòng cùng vị trí của bản dịch
		$dich = array_values( array_filter( (array) get_field( $k, $pid ), function ( $r ) use ( $k ) { return is_array( $r ) && '' !== trim( (string) ( $r[ 'title_' . $k ] ?? '' ) ); } ) );
		$out  = rooty_tnd_goi( $vi );
		foreach ( $out as $j => $g ) {
			if ( isset( $dich[ $j ] ) ) {
				$out[ $j ]['ten'] = trim( (string) $dich[ $j ][ 'title_' . $k ] );
				$out[ $j ]['ghi'] = trim( wp_strip_all_tags( (string) ( $dich[ $j ][ 'note_' . $k ] ?? '' ) ) ) ?: $g['ghi']; // ghi chú gói của bản dịch
			}
		}
		return $out;
	}
	$gnd = function_exists( 'rooty_gnd_theo_goi' ) ? rooty_gnd_theo_goi( $pid ) : array();
	$udn = function_exists( 'rooty_udn_tours' ) && function_exists( 'rooty_udn_id_vi' ) && function_exists( 'rooty_udn_la_tour_ghep' )
		&& in_array( rooty_udn_id_vi( $pid ), rooty_udn_tours(), true );
	$out = array();
	foreach ( (array) get_field( $k, $pid ) as $j => $r ) {
		$ten = is_array( $r ) ? trim( (string) ( $r[ 'title_' . $k ] ?? '' ) ) : '';
		if ( '' === $ten ) {
			continue;
		}
		$lich = array();
		$khoa = array(); // dòng «Khoá ngày» (chị Hân 31/12/2026): không vào lịch giá, chỉ để trang chặn đặt online
		foreach ( (array) ( $gnd[ $j ] ?? array() ) as $l ) {
			if ( ! empty( $l['khoa'] ) ) {
				$khoa[] = array( 'tu' => $l['tu'], 'den' => $l['den'] );
				continue;
			}
			$lich[] = array( 'tu' => $l['tu'], 'den' => $l['den'], 'nl' => (int) $l['nl'], 'te' => (int) $l['te'], 'ghi' => (string) $l['ghi'] );
		}
		$out[] = array(
			'ten'  => $ten,
			'nl'   => (int) ( $r[ 'price_' . $k ] ?? 0 ),
			'te'   => (int) ( $r[ 'price_child_' . $k ] ?? 0 ),
			'goc'  => (int) ( $r[ 'price_old_' . $k ] ?? 0 ),
			'ghi'  => trim( wp_strip_all_tags( (string) ( $r[ 'note_' . $k ] ?? '' ) ) ),
			'giam' => $udn && rooty_udn_la_tour_ghep( $ten ) ? 50000 : 0,
			'lich' => $lich,
			'khoa' => $khoa,
			'ghep' => rooty_tnd_la_ghep( $ten ),
		);
	}
	return $out;
}

/** Nội dung theme → HTML an toàn (giữ khung video YouTube nếu bài có). */
function rooty_tnd_html( $s ) {
	$s = (string) $s;
	if ( isset( $GLOBALS['wp_embed'] ) ) {
		$s = $GLOBALS['wp_embed']->autoembed( $s );
	}
	$al           = wp_kses_allowed_html( 'post' );
	$al['iframe'] = array( 'src' => true, 'width' => true, 'height' => true, 'frameborder' => true, 'allow' => true, 'allowfullscreen' => true, 'title' => true, 'loading' => true );
	return wp_kses( wpautop( do_shortcode( $s ) ), $al );
}

/**
 * Mốc giờ trong lịch trình → «07:30 – 08:00 · Đón khách» chữ xanh đậm, chấm tròn như mẫu.
 * Nhận các kiểu theme đang có: «07:30 – 08:00 | Đón khách», «14:00 | …», «08:30 – Đón khách», dòng chỉ có giờ «13:00 – 14:00».
 */
function rooty_tnd_moc( $html ) {
	$html = str_replace( array( '&#8211;', '&ndash;', '&#8212;', '&mdash;', '&nbsp;', "\xC2\xA0" ), array( '–', '–', '–', '–', ' ', ' ' ), $html );
	// chị Hân 24/12/2026: nhận thêm các kiểu viết giờ của theme (trước đây cả khối rơi vào «Xem thêm»):
	// «13h», «13h45», «8h – 8h45» · «<strong>15:00 – 15:30:</strong> nội dung» cùng một đoạn · giờ trong danh sách «• <strong>08:00</strong> …»
	$gio  = function ( $h, $m ) {
		return sprintf( '%02d:%02d', (int) $h, (int) $m );
	};
	$mo   = '(?:<(?:strong|b|span)[^>]*>\s*)';
	$time = '\d{1,2}:\d{2}(?:\s*[–-]\s*\d{1,2}:\d{2})?';
	$html = preg_replace_callback( '#>(\s*)(\d{1,2})h(\d{2})?(?=\s*(?:[–-]|:|<|\s))#u', function ( $x ) use ( $gio ) {
		return '>' . $x[1] . $gio( $x[2], $x[3] ?? 0 );
	}, $html );
	$html = preg_replace_callback( '#(\d{1,2}:\d{2}\s*[–-]\s*(?:<[^>]+>\s*)*)(\d{1,2})h(\d{2})?\b#u', function ( $x ) use ( $gio ) {
		return $x[1] . $gio( $x[2], $x[3] ?? 0 );
	}, $html );
	$html = preg_replace( '#<li([^>]*)>\s*(?=' . $mo . '*\d{1,2}:\d{2})(.*?)</li>#us', '<li$1><p>$2</p></li>', $html );
	$html = preg_replace_callback( '#<p([^>]*)>\s*(' . $mo . '*)(' . $time . ')((?:\s*:?\s*</(?:strong|b|span)>)*)\s*:?\s*(.*?)</p>#us', function ( $x ) {
		$rest = trim( $x[5] );
		$chu  = trim( wp_strip_all_tags( $rest ) );
		if ( '' === $chu ) {
			return $x[0];
		}
		if ( preg_match_all( '#<(?:strong|b|span)\b#', $x[2] ) === preg_match_all( '#</(?:strong|b|span)>#', $x[4] ) ) {
			return '<p' . $x[1] . '>' . $x[2] . $x[3] . str_replace( ':', '', $x[4] ) . '</p><p>' . $rest . '</p>'; // «giờ: nội dung» → dòng giờ + đoạn nội dung
		}
		if ( preg_match( '#^[|–·-]#u', $chu ) ) { // «giờ | tiêu đề» / «giờ – tiêu đề» / «giờ · tiêu đề» trong cùng thẻ đậm → một mốc có tiêu đề
			return '<p' . $x[1] . '><strong>' . $x[3] . ' | ' . esc_html( trim( preg_replace( '#^[|–·-]\s*#u', '', $chu ) ) ) . '</strong></p>';
		}
		return '<p' . $x[1] . '><strong>' . $x[3] . '</strong></p><p>' . esc_html( preg_replace( '#^:\s*#u', '', $chu ) ) . '</p>';
	}, $html );
	$html = preg_replace_callback( '#<p[^>]*>\s*(?:<(?:span|strong|b)[^>]*>\s*)*(' . $time . ')\s*(?:(?:\||–|-)\s*([^<]+?))?\s*(?:</(?:span|strong|b)>\s*)*(?=</p>|<br)#u', function ( $x ) {
		return '<p class="rtt-moc"><strong>' . $x[1] . ( isset( $x[2] ) && '' !== trim( $x[2] ) ? ' · ' . trim( $x[2] ) : '' ) . '</strong>';
	}, $html );
	// danh sách mà mọi dòng là mốc giờ → bỏ khung danh sách để thành dòng thời gian
	return preg_replace_callback( '#<ul[^>]*>(.*?)</ul>#us', function ( $x ) {
		$n = preg_match_all( '#<li\b#', $x[1] );
		return $n && substr_count( $x[1], 'rtt-moc' ) === $n ? preg_replace( '#</?li[^>]*>#', '', $x[1] ) : $x[0];
	}, $html );
}

/** Mục / khối nội dung vào phần nào của trang (theo tên do theme đặt). */
function rooty_tnd_vao( $ten ) {
	$t = mb_strtolower( $ten );
	// chọn tay trong CMS (ô «Hiện ở phần» của khối) được ưu tiên hơn quy tắc theo tên
	$tay = $GLOBALS['rooty_tnd_phan'][ trim( $t ) ] ?? '';
	if ( isset( array( 'p2' => 1, 'p3' => 1, 'p4' => 1, 'an' => 1 )[ $tay ] ) ) {
		return array( 'p2' => 'itinerary', 'p3' => 'included', 'p4' => 'policy', 'an' => 'an' )[ $tay ];
	}
	if ( preg_match( '/bao gồm|includ|exclud|входит|включ|包含|包括|不含|포함|含まれ|料金に含/u', $t ) ) {
		return 'included';
	}
	// bản dịch (chị Hân 22/12/2026): từ khoá EN / RU / ZH / KO / JA; tên có «chính sách / lưu ý» các thứ tiếng (vd «行程政策») → chính sách trước
	if ( preg_match( '/polic|note|правил|политик|примечан|政策|须知|注意|정책|유의|規定|注意事項/u', $t ) ) {
		return 'policy';
	}
	return preg_match( '/lịch trình|menu|thực đơn|điểm đến|điểm tham quan|vui chơi|video|itinerar|initerar|itinery|schedule|program|route|destination|attraction|назначени|目的地|여행지|программ|маршрут|меню|достопримечат|видео|行程|路线|菜单|景点|视频|일정|동선|메뉴|명소|관광지|영상|スケジュール|行程|ルート|メニュー|観光|スポット|動画/u', $t ) ? 'itinerary' : 'policy';
}

/** Thứ tự khối trong phần lịch trình: lịch trình chi tiết trước, rồi tuyến cano, thực đơn, điểm đến, video. */
function rooty_tnd_thu_tu( $ten ) {
	$t = mb_strtolower( $ten );
	foreach ( array( 'lịch trình chi tiết|detailed itinerary|подробная программа|详细行程|상세 일정', 'lịch trình|itinerar|initerar|itinery|schedule|программ|行程|일정|スケジュール', 'menu|thực đơn|меню|菜单|메뉴|メニュー', 'điểm đến|destination|attraction|достопримечат|назначени|目的地|여행지|景点|명소|관광지|観光', 'video|видео|视频|영상|動画' ) as $k => $p ) {
		if ( preg_match( '/' . $p . '/u', $t ) ) {
			return $k;
		}
	}
	return 9;
}

/** Khối thực đơn (Menu ăn trưa) → lưới ô đánh số như mẫu; giữ tiêu đề H3 và câu dẫn của theme. Không có danh sách món → null. */
function rooty_tnd_menu( $tieu, $html ) {
	if ( ! preg_match_all( '/<li[^>]*>(.*?)<\/li>/is', $html, $li ) ) {
		return null;
	}
	$dan = preg_match( '/<p[^>]*>(.*?)<\/p>/is', $html, $p ) ? trim( wp_strip_all_tags( $p[1] ) ) : '';
	$o   = '';
	$ghi = '';
	$k   = 0;
	foreach ( $li[1] as $x ) {
		$x = trim( html_entity_decode( wp_strip_all_tags( $x ), ENT_QUOTES, 'UTF-8' ) );
		if ( mb_strlen( $x ) > 45 ) { // câu dài = ghi chú («Thực đơn có thể thay đổi…»), như mẫu để dưới lưới
			$ghi .= '<p class="rtt-menu-ghi">' . esc_html( $x ) . '</p>';
			continue;
		}
		$o .= '<li><span>' . ( ++$k ) . '</span>' . esc_html( $x ) . '</li>';
	}
	return $o ? '<div class="rtt-lt rtt-menu">' . ( $tieu ? '<h3>' . esc_html( $tieu ) . '</h3>' : '' ) . ( $dan ? '<p class="rtt-menu-dan">' . esc_html( $dan ) . '</p>' : '' ) . '<ol class="rtt-menu-o">' . $o . '</ol>' . $ghi . '</div>' : null;
}

/** Giờ đi – về = mốc giờ đầu và cuối của lịch trình (như mẫu «07:30 – 18:30»). */
function rooty_tnd_gio_html( $html ) {
	preg_match_all( '#class="rtt-moc"><strong>(\d{1,2}:\d{2})(?:\s*[–-]\s*(\d{1,2}:\d{2}))?#u', $html, $g, PREG_SET_ORDER );
	if ( count( $g ) < 2 ) {
		return '';
	}
	$cuoi = end( $g );
	return $g[0][1] . ' – ' . ( ! empty( $cuoi[2] ) ? $cuoi[2] : $cuoi[1] );
}

/** Hai thẻ Bao gồm ✓ / Không bao gồm ✕ (chị Hân 22/12/2026: gọn lại cho mọi tour).
 *  - Thẻ Bao gồm: danh sách đầu = các hạng mục (đếm, xếp 2 cột); phần sau danh sách (ưu đãi, lưu ý, nơi dùng coupon…) vào ô phụ,
 *    danh sách ngắn trong ô phụ hiện dạng thẻ nhỏ.
 *  - Đoạn «Chú ý … Lễ, Tết» không phải hạng mục loại trừ → dải ghi chú dưới 2 thẻ.
 *  - 2 thẻ xếp chồng toàn chiều ngang, thẻ Không bao gồm thấp gọn. */
function rooty_tnd_the_doi( $ok, $no, $t_ok = '', $t_no = '' ) {
	$le  = '';
	$lay = function ( $h ) use ( &$le ) {
		// tiêu đề ngắn «❌ Chú ý» + danh sách ngay sau → lấy cả danh sách (chị Hân 24/12/2026: trước đây các dòng chú ý rơi vào «không bao gồm»)
		$h = preg_replace_callback( '#<p[^>]*>((?:(?!</p>).)*?(?:chú ý|lưu ý|❌)(?:(?!</p>).)*)</p>\s*(<(ul|ol)\b.*?</\3>)#isu', function ( $m ) use ( &$le ) {
			if ( mb_strlen( trim( wp_strip_all_tags( $m[1] ) ) ) > 40 ) {
				return $m[0];
			}
			$le .= str_replace( array( '❌', '✖' ), '', '<p>' . $m[1] . '</p>' ) . $m[2];
			return '';
		}, $h );
		return preg_replace_callback( '#<p[^>]*>(?:(?!</p>).)*?(?:chú ý|lễ,? tết|❌)(?:(?!</p>).)*</p>#isu', function ( $m ) use ( &$le ) {
			$le .= str_replace( array( '❌', '✖' ), '', $m[0] );
			return '';
		}, $h );
	};
	// đoạn viết tay «– Xe, cano<br>– HDV…» (gạch đầu dòng bằng chữ) → danh sách thật để đếm và xếp cột
	$gach = function ( $h ) {
		return preg_replace_callback( '#<p[^>]*>((?:(?!</p>).)*<br\s*/?>(?:(?!</p>).)*)</p>#isu', function ( $m ) {
			$dong = array_values( array_filter( array_map( 'trim', preg_split( '#<br\s*/?>#i', $m[1] ) ), 'strlen' ) );
			$dau  = '';
			if ( $dong && ! preg_match( '/^[-–—•+*]/u', wp_strip_all_tags( $dong[0] ) ) ) {
				$dau = '<p>' . array_shift( $dong ) . '</p>';
			}
			if ( count( $dong ) < 2 ) {
				return $m[0];
			}
			foreach ( $dong as $k => $x ) {
				if ( ! preg_match( '/^[-–—•+*]\s*/u', wp_strip_all_tags( $x ) ) ) {
					return $m[0];
				}
				$dong[ $k ] = '<li>' . preg_replace( '/^((?:<[^>]+>)*)\s*[-–—•+*]\s*/u', '$1', $x ) . '</li>';
			}
			return $dau . '<ul>' . implode( '', $dong ) . '</ul>';
		}, $h );
	};
	// đoạn gạch đầu dòng bằng biểu tượng («✅ Transfer…», «✔ …») liền nhau → danh sách thật (bản dịch hay viết kiểu này)
	$bieu = function ( $h ) {
		return preg_replace_callback( '#(?:<p[^>]*>\s*(?:✅|✔️?|☑️?|✓)\s*(?:(?!</p>).)*</p>\s*){2,}#isu', function ( $m ) {
			preg_match_all( '#<p[^>]*>\s*(?:✅|✔️?|☑️?|✓)\s*((?:(?!</p>).)*)</p>#isu', $m[0], $x );
			return '<ul><li>' . implode( '</li><li>', array_map( 'trim', $x[1] ) ) . '</li></ul>';
		}, $h );
	};
	$ok  = $bieu( $ok );
	$ok  = $gach( $lay( $ok ) );
	$no  = $gach( $lay( $no ) );
	$dem = 0;
	if ( preg_match( '#<ul[^>]*>.*?</ul>#is', $ok, $u, PREG_OFFSET_CAPTURE ) ) {
		$dem   = preg_match_all( '/<li[\s>]/i', $u[0][0] );
		$dau   = substr( $ok, 0, $u[0][1] ) . preg_replace( '#^<ul[^>]*>#i', '<ul class="rtt-ds2">', $u[0][0] );
		$sau   = substr( $ok, $u[0][1] + strlen( $u[0][0] ) );
		$sau   = preg_replace_callback( '#<ul[^>]*>(.*?)</ul>#is', function ( $m ) {
			preg_match_all( '#<li[^>]*>(.*?)</li>#is', $m[1], $li );
			foreach ( $li[1] as $x ) {
				if ( mb_strlen( trim( wp_strip_all_tags( $x ) ) ) > 30 ) {
					return $m[0];
				}
			}
			return '<ul class="rtt-chip">' . $m[1] . '</ul>';
		}, $sau );
		$ok    = $dau . ( trim( wp_strip_all_tags( $sau ) ) ? '<div class="rtt-bg-phu">' . $sau . '</div>' : '' );
	}
	$t_ok = $t_ok ?: '<p class="rtt-card-t"><span aria-hidden="true">✓</span> Dịch vụ bao gồm' . ( $dem ? ' <small class="rtt-dem">' . $dem . ' hạng mục</small>' : '' ) . '</p>';
	$t_no = $t_no ?: '<p class="rtt-card-t"><span aria-hidden="true">✕</span> Dịch vụ không bao gồm</p>';
	$co_no = '' !== trim( wp_strip_all_tags( $no ) );
	return '<div class="rtt-cards rtt-cards-bg"><div class="rtt-card rtt-card-ok">' . $t_ok . '<div class="rtt-rich">' . $ok . '</div></div>'
		. ( $co_no ? '<div class="rtt-card rtt-card-no">' . $t_no . '<div class="rtt-rich">' . $no . '</div></div>' : '' ) . '</div>'
		. ( $le ? '<div class="rtt-le">' . $le . '</div>' : '' );
}

/**
 * Mục «bao gồm» của theme → 2 thẻ như mẫu: phần trước khối đầu tiên có chữ «chưa / không bao gồm» = Bao gồm, từ khối đó trở đi = Không bao gồm.
 * Không thấy chữ đó → giữ một khối như cũ.
 */
function rooty_tnd_tach_bao_gom( $html ) {
	$html = preg_replace( '#</?(div|section|article)\b[^>]*>#i', '', $html ); // khung bọc thừa (nội dung dán từ nơi khác) → tách được từng đoạn
	if ( ! preg_match( rooty_tnd_re_khong(), wp_strip_all_tags( $html ) ) || ! class_exists( 'DOMDocument' ) ) {
		return null;
	}
	$doc = new DOMDocument();
	libxml_use_internal_errors( true );
	$doc->loadHTML( '<?xml encoding="utf-8"?><div id="rtt-goc">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD );
	libxml_clear_errors();
	$goc = $doc->getElementById( 'rtt-goc' );
	if ( ! $goc ) {
		return null;
	}
	$hai = array( '', '' );
	$k   = 0;
	foreach ( iterator_to_array( $goc->childNodes ) as $n ) {
		if ( ! $k && preg_match( rooty_tnd_re_khong(), $n->textContent ) ) {
			$k = 1;
		}
		$hai[ $k ] .= $doc->saveHTML( $n );
	}
	return trim( wp_strip_all_tags( $hai[0] ) ) && trim( wp_strip_all_tags( $hai[1] ) ) ? $hai : null;
}

/**
 * Chiều cao theo chính sách trẻ em của tour (các dòng «Dưới 1m: Miễn phí», «Bé cao từ 1m đến 1.39m: Tính vé trẻ em», «Từ 1m4 trở lên: Tính 100% vé»
 * ở mục thường hoặc khối con của theme). Lấy nguyên chữ phần trước dấu «:» (bỏ «Bé cao» ở đầu), không tự đặt số. Không thấy → để trống.
 */
function rooty_tnd_chieu_cao( $muc ) {
	$cao = array( 'nl' => '', 'te' => '', 'free' => '' );
	$chu = '';
	foreach ( $muc as $m ) {
		$chu .= (string) ( $m['normal_list_desc_single_product'] ?? '' );
		foreach ( (array) ( $m['faqs_list_desc_single_product'] ?? array() ) as $b ) {
			$chu .= is_array( $b ) ? (string) ( $b['desc_faqs_list_desc_single_product'] ?? '' ) : '';
		}
	}
	preg_match_all( '/<li[^>]*>(.*?)<\/li>/is', $chu, $li );
	foreach ( $li[1] as $x ) {
		$x = trim( html_entity_decode( wp_strip_all_tags( $x ), ENT_QUOTES, 'UTF-8' ) );
		$x = preg_replace( '/^[^\d:]{2,40}:\s*(?=[^:]*\d\s*m[^:]*:)/u', '', $x ); // «Chính sách trẻ em: Bé cao dưới 1m: …»
		if ( ! preg_match( '/^(.{2,30}?\d\s*m.{0,20}?):\s*(.+)$/u', $x, $p ) ) {
			continue;
		}
		$sau = mb_strtolower( $p[2] );
		$k   = preg_match( '/miễn phí|free|бесплатн|免费|무료|無料/u', $sau ) ? 'free' : ( preg_match( '/trẻ em|child|детск|儿童|아동|어린이|子供|小人/u', $sau ) ? 'te' : ( preg_match( '/100\s*%|người lớn|adult|взросл|成人|성인|大人/u', $sau ) ? 'nl' : '' ) );
		if ( $k && '' === $cao[ $k ] ) {
			$v         = trim( preg_replace( '/^bé\s+cao\s+/iu', '', trim( $p[1] ) ) );
			$cao[ $k ] = mb_strtoupper( mb_substr( $v, 0, 1 ) ) . mb_substr( $v, 1 );
		}
	}
	return $cao;
}

/* ===================================================================================================
 * Bảng giá đặt tour trong ngày (chị Hân 21/12/2026) — khung CMS + bộ tính giá dùng chung cho trang và máy chủ.
 * Số liệu: wiki KHU 01 · 02.1–02.8 (giá bán, đọc 21/12/2026), nạp bằng nút ở «Sản phẩm › Cài đặt tour trong ngày».
 * - Tour ghép: giá gói theme (+ «Giá theo ngày đi», − ưu đãi nhóm #87044) + phụ thu đón / hành lý / Seawalker − tự túc / bữa ăn.
 * - Tour riêng: giá theo bậc số vé (trẻ em = 1/2 vé), tối thiểu N khách, giảm % theo wiki, + vé đi kèm, phụ thu đón theo loại xe, HDV.
 * - Khách cũ: chỉ ghi nhận SĐT vào đơn để CSKH xác nhận (chị chốt 21/12/2026), không trừ tiền online.
 * Máy chủ tính lại từ CMS sau khi theme tạo đơn; không dùng số tiền trình duyệt gửi.
 * =================================================================================================== */

/** Tour đã bật giao diện mới cho khách (ô «Bật giao diện mới cho khách», tab ①) — chị Hân 22/12/2026 bật trước 2 tour. */
function rooty_tnd_bat( $id ) {
	return function_exists( 'get_field' ) && (bool) get_field( 'rt_bt_bat', rooty_tnd_vi( $id ) );
}

function rooty_tnd_vi( $id ) {
	$vi = (int) apply_filters( 'wpml_object_id', (int) $id, 'product', true, 'vi' );
	return $vi ?: (int) $id;
}

add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	$f   = function ( $n, $l, $t, $x = array() ) {
		return array_merge( array( 'key' => 'field_rtbt_' . $n, 'name' => 'rt_bt_' . $n, 'label' => $l, 'type' => $t ), $x );
	};
	$s   = function ( $p, $n, $l, $t, $x = array() ) {
		return array_merge( array( 'key' => 'field_rtbt_' . $p . '_' . $n, 'name' => $n, 'label' => $l, 'type' => $t ), $x );
	};
	$w   = function ( $x ) {
		return array( 'wrapper' => array( 'width' => (string) $x ) );
	};
	$tab = function ( $n, $l ) {
		return array( 'key' => 'field_rtbt_tab_' . $n, 'label' => $l, 'name' => '', 'type' => 'tab', 'placement' => 'top' );
	};
	acf_add_local_field_group( array(
		'key'        => 'group_rtbt',
		'title'      => 'Rooty · Tour trong ngày (giao diện mới)',
		'menu_order' => 0,
		'position'   => 'acf_after_title',
		'location'   => array( array( array( 'param' => 'post_taxonomy', 'operator' => '==', 'value' => 'product_cat:tour-trong-ngay' ) ) ),
		'fields'     => array(
			$tab( 'chung', '① Gói & bảng giá' ),
			$f( 'bat', 'Bật giao diện mới cho khách', 'true_false', $w( 50 ) + array( 'ui' => 1, 'instructions' => 'Bật: khách mở trang tour (tiếng Việt) thấy giao diện mới (đặt + thanh toán trên giao diện mới). Tắt: khách thấy giao diện cũ; xem thử giao diện mới bằng nút «Xem thử» (?giao_dien=moi).' ) ),
			$f( 'ngung', 'Ngưng bán (trang danh mục)', 'true_false', $w( 50 ) + array( 'ui' => 1, 'instructions' => 'Bật: thẻ tour ở trang «Tour Phú Quốc trong ngày» hiện «Ngưng bán» và nút «Xem tour». Tắt: tour chưa có giá hiện «Liên hệ».' ) ),
			$f( 'kv', 'Khu vực (trang danh mục)', 'select', $w( 50 ) + array( 'choices' => array( '' => 'Tự động theo tên tour', 'nam-dao' => 'Nam Đảo', 'bac-dao' => 'Bắc Đảo' ), 'default_value' => '', 'instructions' => 'Nút lọc ở trang «Tour Phú Quốc trong ngày». Tên nút sửa ở «Cài đặt tour trong ngày».' ) ),
			$f( 'bat_ngoai', 'Bật cả các ngôn ngữ khác (EN · RU · ZH · KO · JA)', 'true_false', $w( 50 ) + array( 'ui' => 1, 'instructions' => 'Cần bật ô bên trái. Trang bản dịch dùng giao diện mới: chữ giao diện dịch sẵn, nội dung lấy từ bản dịch của tour, giá / gói / phụ thu theo bản tiếng Việt. Chỉ nhập ở bản tiếng Việt.' ) ),
			array( 'key' => 'field_rtbt_goi_o', 'label' => '', 'name' => '', 'type' => 'message', 'esc_html' => 0, 'message' => '<div class="rtt-cms-ghi">Gói dịch vụ (tên + giá thường) và giá theo ngày / tháng / mùa của tour ghép nhập ở đây — trang đang bán (giao diện cũ) và giao diện mới cùng dùng. Đợt lễ Tết cho nhiều tour cùng lúc: «Sản phẩm › Phụ thu lễ Tết (vé + tour)». Giờ chốt đặt, loại xe, trải nghiệm, vùng đón: «Sản phẩm › Cài đặt tour trong ngày». <a id="rtt-cms-xem" target="_blank" rel="noopener">Xem thử giao diện mới ↗</a></div><div id="rtt-cms-goi"></div><div id="rtt-cms-gnd"></div>' ),
			$f( 'ma_ghep', 'Mã tour ghép (nội bộ, không hiện trên trang)', 'text', $w( 25 ) + array( 'placeholder' => 'G4' ) ),
			$f( 'ma_rieng', 'Mã tour riêng (nội bộ, không hiện trên trang)', 'text', $w( 25 ) + array( 'placeholder' => 'V4' ) ),
			$f( 'vat', 'Ghi chú VAT (hiện ở bảng giá tour riêng)', 'text', $w( 50 ) + array( 'placeholder' => 'Đã gồm VAT 8%' ) ),
			$f( 'uu_dai', 'Dòng ưu đãi tour ghép (hiện dưới nút chọn gói)', 'text', $w( 50 ) + array( 'placeholder' => 'Vé 1–4 giảm 100k/vé · Từ vé thứ 5 giảm 150k/vé' ) ),
			$f( 'huy', 'Dòng huỷ dưới nút thanh toán', 'text', $w( 50 ) + array( 'placeholder' => 'Hủy miễn phí trước 22h00 ngày trước ngày đi' ) ),
			$f( 'b2c', 'Ưu đãi B2C / khách · giá gạch = giá bán tour ghép + mức này (0 = không gạch)', 'number', $w( 25 ) + array( 'instructions' => 'Theo 01.1 mục 4. Có số ở đây thì ô «Giá gạch cũ» của gói không dùng nữa; để 0 / trống thì giá gạch lấy ô «Giá gạch cũ».' ) ),
			$f( 'b2c_den', 'Ưu đãi B2C + ưu đãi nhóm áp đến hết ngày đi', 'date_picker', $w( 25 ) + array( 'display_format' => 'd/m/Y', 'return_format' => 'Y-m-d', 'instructions' => 'Trống = luôn áp (chính sách bán hàng −100k + giảm nhóm áp mọi ngày đi; vd G4 / G2 từ 02/01/2027: gạch 900.000 / 1.650.000, bán 800.000 / 1.550.000 theo dòng giá theo ngày — chị Hân 22/12/2026). Điền ngày = ngày đi sau mốc này bán đúng giá, không gạch giá, không giảm nhóm.' ) ),
			$tab( 'rieng', '② Tour riêng (VIP)' ),
			$f( 'rieng_bat', 'Cho đặt + thanh toán tour riêng online', 'true_false', $w( 25 ) + array( 'ui' => 1 ) ),
			$f( 'rieng_min', 'Số khách tối thiểu', 'number', $w( 25 ) + array( 'instructions' => 'Đoàn ít hơn trả bằng tổng tiền mức tối thiểu.' ) ),
			$f( 'rieng_giam', 'Giảm % tour riêng', 'select', $w( 25 ) + array( 'choices' => array( 'khong' => 'Không giảm', 'tu10' => 'Giảm từ 10 vé', 'luon' => 'Luôn giảm' ) ) ),
			$f( 'rieng_giam_pt', 'Mức giảm (%)', 'number', $w( 25 ) ),
			$f( 'rieng_bac', 'Bậc giá tour riêng theo số vé (trẻ em 1m–1m4 = 1/2 vé)', 'repeater', array(
				'layout'     => 'table',
				'sub_fields' => array(
					$s( 'rieng_bac', 'tu', 'Từ (vé)', 'number' ),
					$s( 'rieng_bac', 'den', 'Đến (vé) · trống = trở lên', 'number' ),
					$s( 'rieng_bac', 'nl', 'Giá / khách (0 = điều hành báo giá)', 'number' ),
					$s( 'rieng_bac', 'te', 'Giá trẻ em / khách · trống = 1/2', 'number' ),
				),
			) ),
			$f( 've_ten', 'Vé đi kèm tour riêng (tên)', 'text', $w( 40 ) ),
			$f( 've_nl', 'Vé đi kèm · người lớn', 'number', $w( 20 ) ),
			$f( 've_te', 'Vé đi kèm · trẻ em', 'number', $w( 20 ) ),
			$f( 've_tu_chon', 'Vé đi kèm do khách chọn', 'true_false', $w( 20 ) + array( 'ui' => 1 ) ),
			$f( 'gia_ngay', 'Giá tour riêng theo ngày / mùa / lễ (cộng / trừ trên bảng giá theo số khách)', 'repeater', array(
				'layout'       => 'table',
				'button_label' => 'Thêm khoảng ngày',
				'instructions' => 'Tour riêng tính giá theo số khách nên theo ngày chỉ cộng / trừ: % hoặc số tiền mỗi khách (số âm = giảm). Dòng trên được ưu tiên. Đợt lễ Tết áp hàng loạt ở «Sản phẩm › Phụ thu lễ Tết (vé + tour)» tự ghi vào đây.',
				'sub_fields'   => array(
					$s( 'gia_ngay', 'tu', 'Từ ngày', 'date_picker', array( 'display_format' => 'd/m/Y', 'return_format' => 'Y-m-d' ) ),
					$s( 'gia_ngay', 'den', 'Đến ngày (trống = 1 ngày)', 'date_picker', array( 'display_format' => 'd/m/Y', 'return_format' => 'Y-m-d' ) ),
					$s( 'gia_ngay', 'kieu', 'Kiểu', 'select', array( 'choices' => array( 'pt' => 'Cộng / trừ %', 'cong' => 'Cộng / trừ tiền mỗi khách' ) ) ),
					$s( 'gia_ngay', 'nl', 'Mức (% hoặc đ / người lớn)', 'number' ),
					$s( 'gia_ngay', 'te', 'Trẻ em (đ, chỉ kiểu tiền · trống = 0)', 'number' ),
					$s( 'gia_ngay', 'ghi', 'Ghi chú hiện cho khách', 'text' ),
				),
			) ),
			$tab( 'don', '③ Điểm đón & dịch vụ' ),
			$f( 'don_mien_phi', 'Tour ghép miễn phí đưa đón mọi khu vực', 'true_false', $w( 33 ) + array( 'ui' => 1 ) ),
			$f( 'tu_tuc', 'Tour ghép · khách tự túc giảm (đ / khách) · 0 = không cho chọn', 'number', $w( 33 ) ),
			$f( 'hanh_ly', 'Tour ghép · hành lý chiếm ghế (đ / ghế)', 'number', $w( 33 ) ),
			$f( 'don', 'Phụ thu đón ngoài khu vực · tour ghép', 'repeater', array(
				'layout'       => 'table',
				'instructions' => 'Mức theo nhóm khách; -1 = tour ghép không đón ở khu vực này. «Theo khách» (nếu có) thay mức nhóm, dạng 1-2:100000,3-4:50000 (đ / khách theo cỡ nhóm). Khu vực trung tâm luôn miễn phí.',
				'sub_fields'   => array(
					$s( 'don', 'ten', 'Khu vực', 'text' ),
					$s( 'don', 'muc', 'Mức / nhóm', 'number' ),
					$s( 'don', 'bac', 'Theo khách', 'text' ),
				),
			) ),
			$f( 'don_rieng', 'Phụ thu đón / điểm ngoài lịch trình · tour riêng (đ / xe; -1 = liên hệ vận hành)', 'repeater', array(
				'layout'     => 'table',
				'sub_fields' => array(
					$s( 'don_rieng', 'ten', 'Khu vực / điểm', 'text' ),
					$s( 'don_rieng', 'x7', 'Xe 7', 'number' ),
					$s( 'don_rieng', 'x16', 'Xe 16', 'number' ),
					$s( 'don_rieng', 'x29', 'Xe 29', 'number' ),
					$s( 'don_rieng', 'x34', 'Xe 34', 'number' ),
					$s( 'don_rieng', 'x45', 'Xe 45', 'number' ),
				),
			) ),
			$f( 'khong_xe', 'Tour riêng · cho chọn «không dùng xe» (giảm theo loại xe ở Cài đặt)', 'true_false', $w( 50 ) + array( 'ui' => 1 ) ),
			array( 'key' => 'field_rtbt_dv_ghi', 'label' => 'Dịch vụ', 'name' => '', 'type' => 'message', 'message' => 'Bữa ăn, hướng dẫn viên, trải nghiệm mở rộng.' ),
			$f( 'an_ten', 'Bữa ăn được giảm khi không dùng (tên)', 'text', $w( 25 ) + array( 'placeholder' => 'bữa trưa' ) ),
			$f( 'an_nl', 'Giảm · người lớn (đ / khách) · trống = không có mục này', 'number', $w( 25 ) ),
			$f( 'an_te', 'Giảm · trẻ em · trống = như người lớn', 'number', $w( 25 ) ),
			$f( 'an_rieng', 'Giảm · tour riêng (nếu khác)', 'number', $w( 25 ) ),
			$f( 'hdv', 'Phụ thu HDV ngoại ngữ · tour riêng (đ / ngày)', 'repeater', array(
				'layout'     => 'table',
				'sub_fields' => array( $s( 'hdv', 'ten', 'Ngôn ngữ', 'text' ), $s( 'hdv', 'muc', 'Phụ thu', 'number' ) ),
			) ),
			$f( 'khong_hdv', 'Tour riêng · không dùng HDV giảm (đ / đoàn) · 0 = không cho chọn', 'number', $w( 50 ) ),
			$f( 'seawalker', 'Bán kèm trải nghiệm mở rộng (danh sách ở «Cài đặt tour trong ngày»)', 'true_false', $w( 50 ) + array( 'ui' => 1 ) ),
			$tab( 'noidung', '④ Nội dung trang tour' ),
			$f( 'phan', 'Khối nào hiện ở phần nào (máy tự ghi từ ô «Hiện ở phần» của từng khối)', 'textarea', array( 'rows' => 2 ) ),
			$f( 'h2_ten', 'Tên ngắn của tour dùng trong tiêu đề H2 các phần', 'text', $w( 40 ) + array( 'placeholder' => 'vd: tour 3 đảo Phú Quốc', 'instructions' => 'Trống = tự lấy phần đầu tên tour (trước dấu «–»). Viết thường như giữa câu.' ) ),
			$f( 'h2_1', 'Tiêu đề H2 Phần 1 · Giới thiệu', 'text', $w( 60 ) + array( 'placeholder' => '[Tên ngắn] có gì nổi bật? (trống = tự ghép)' ) ),
			array( 'key' => 'field_rtbt_nd_o', 'label' => '', 'name' => '', 'type' => 'message', 'esc_html' => 0, 'message' => '<div class="rtt-cms-ghi">Sắp theo đúng Phần 1 – 4 trên trang tour. Giao diện cũ và mới cùng đọc các ô này.</div><div id="rtt-cms-nd"></div>' ),
		),
	) );
	if ( function_exists( 'acf_add_options_sub_page' ) ) {
		acf_add_options_sub_page( array(
			'page_title'  => 'Cài đặt đặt tour trong ngày',
			'menu_title'  => 'Cài đặt tour trong ngày',
			'menu_slug'   => 'rooty-tnd-cai-dat',
			'parent_slug' => 'edit.php?post_type=product',
			'capability'  => 'manage_woocommerce',
		) );
	}
	$o = function ( $n, $l, $t, $x = array() ) {
		return array_merge( array( 'key' => 'field_rttnd_' . $n, 'name' => 'rt_tnd_' . $n, 'label' => $l, 'type' => $t ), $x );
	};
	$q = function ( $p, $n, $l, $t ) {
		return array( 'key' => 'field_rttnd_' . $p . '_' . $n, 'name' => $n, 'label' => $l, 'type' => $t );
	};
	acf_add_local_field_group( array(
		'key'      => 'group_rttnd',
		'title'    => 'Khung thanh toán tour trong ngày',
		'location' => array( array( array( 'param' => 'options_page', 'operator' => '==', 'value' => 'rooty-tnd-cai-dat' ) ) ),
		'fields'   => array(
			$o( 'xe', 'Loại xe tour riêng theo số khách (phụ thu đón theo xe, giảm khi không dùng xe)', 'repeater', array(
				'layout'     => 'table',
				'sub_fields' => array( $q( 'xe', 'cho', 'Xe (chỗ)', 'number' ), $q( 'xe', 'den', 'Đến (khách)', 'number' ), $q( 'xe', 'giam', 'Không dùng xe giảm (đ / tour)', 'number' ) ),
			) ),
			$o( 'chot_gio', 'Giờ chốt đặt online (giờ Việt Nam, 0–23)', 'number', array( 'default_value' => 15, 'min' => 0, 'max' => 23, 'wrapper' => array( 'width' => '50' ), 'instructions' => 'Vd 15 = phải đặt trước 15:00. Chỉ dùng để khoá ngày, không hiện giờ chốt ra ngoài.' ) ),
			$o( 'chot_ngay', 'Số ngày phải đặt trước ngày đi', 'number', array( 'default_value' => 1, 'min' => 0, 'max' => 30, 'wrapper' => array( 'width' => '50' ), 'instructions' => 'Vd 1 + 15 giờ: đi ngày 22 phải đặt trước 15:00 ngày 21. Ngày bị khoá: khách thấy «không còn nhận đặt online, chọn ngày khác hoặc gọi hotline».' ) ),
			$o( 'dm_bat', 'Trang danh mục «Tour Phú Quốc trong ngày» · bật giao diện mới cho khách', 'true_false', array( 'ui' => 1, 'wrapper' => array( 'width' => '50' ), 'instructions' => 'Bật: khách mở trang danh mục tiếng Việt thấy giao diện mới (không đổi URL, tiêu đề, SEO). Tắt: giao diện cũ; xem thử bằng ?giao_dien=moi.' ) ),
			$o( 'dm_bat_ngoai', 'Trang danh mục · bật cả các ngôn ngữ khác (EN · RU · ZH · KO · JA)', 'true_false', array( 'ui' => 1, 'wrapper' => array( 'width' => '50' ), 'instructions' => 'Cần bật ô bên trái. Chữ giao diện dịch sẵn; tiêu đề, mô tả, nội dung SEO lấy từ bản dịch của trang; danh sách tour + thứ tự theo bản tiếng Việt.' ) ),
			$o( 'kv_tat', 'Trang danh mục · nút «tất cả»', 'text', array( 'default_value' => 'Tất cả', 'wrapper' => array( 'width' => '33' ), 'instructions' => 'Nút lọc khu vực ở trang «Tour Phú Quốc trong ngày» (số tour tự thêm trong ngoặc).' ) ),
			$o( 'kv_nam', 'Trang danh mục · nút Nam Đảo', 'text', array( 'default_value' => '🏝️ Nam Đảo', 'wrapper' => array( 'width' => '33' ), 'instructions' => 'Tour nào thuộc nhóm nào: ô «Khu vực (trang danh mục)» trong tab ① của từng tour.' ) ),
			$o( 'kv_bac', 'Trang danh mục · nút Bắc Đảo', 'text', array( 'default_value' => '⭐ Bắc Đảo', 'wrapper' => array( 'width' => '33' ) ) ),
			$o( 'vung', 'Vùng đón trên bản đồ (khách gõ địa chỉ / kéo ghim → tự nhận vùng → phụ thu theo bảng «Điểm đón» của từng tour)', 'repeater', array(
				'layout'       => 'table',
				'instructions' => 'Vẽ / sửa vùng trên bản đồ bên dưới. «Khớp tên điểm đón»: chữ có trong tên dòng điểm đón của tour (cách nhau dấu ;), vd «Cửa Cạn». Chỉ các vùng khớp dòng điểm đón có tiền trong bảng của tour mới phụ thu; điểm ngoài mọi vùng = không phụ thu (0đ). Dòng «liên hệ» → khách thấy «Vận hành sẽ xác nhận phụ thu qua Zalo».',
				'sub_fields'   => array(
					$q( 'vung', 'ten', 'Tên vùng', 'text' ), $q( 'vung', 'khop', 'Khớp tên điểm đón (;)', 'text' ), $q( 'vung', 'mien_phi', 'Miễn phụ thu (1 = có)', 'number' ),
					$q( 'vung', 'poly', 'Toạ độ vùng (JSON [[vĩ độ, kinh độ], …] – vẽ trên bản đồ)', 'textarea' ),
				),
			) ),
			$o( 'seawalker', 'Trải nghiệm mở rộng bán kèm tour (wiki 04.3 · OCEAN, giá niêm yết)', 'repeater', array(
				'layout'     => 'table',
				'sub_fields' => array(
					$q( 'seawalker', 'nhom', 'Nhóm (vd Lặn biển / Thể thao biển)', 'text' ), $q( 'seawalker', 'ten', 'Dịch vụ', 'text' ), $q( 'seawalker', 'mo_ta', 'Mô tả ngắn', 'text' ),
					$q( 'seawalker', 'gia', 'Giá', 'number' ), $q( 'seawalker', 'dv', 'Tính theo (khách / lượt)', 'text' ), $q( 'seawalker', 'goc', 'Giá gạch (nếu có)', 'number' ),
				),
			) ),
		),
	) );
} );

/** Số nguyên từ ô CMS; '' giữ nguyên rỗng khi $rong. */
function rooty_tnd_so( $v, $rong = false ) {
	if ( $rong && ( null === $v || '' === $v ) ) {
		return '';
	}
	return (int) round( (float) $v );
}

/** Cấu hình bảng giá của tour (đọc từ bản tiếng Việt). null = tour chưa có bảng giá. */
function rooty_tnd_cfg( $pid ) {
	static $c = array();
	$vi = rooty_tnd_vi( $pid );
	if ( isset( $c[ $vi ] ) ) {
		return $c[ $vi ];
	}
	$g = function ( $k ) use ( $vi ) {
		return get_field( 'rt_bt_' . $k, $vi );
	};
	$bac = array();
	foreach ( (array) $g( 'rieng_bac' ) as $r ) {
		if ( is_array( $r ) && (int) ( $r['tu'] ?? 0 ) > 0 ) {
			$bac[] = array( 'tu' => (int) $r['tu'], 'den' => rooty_tnd_so( $r['den'] ?? '', true ), 'nl' => rooty_tnd_so( $r['nl'] ?? 0 ), 'te' => rooty_tnd_so( $r['te'] ?? '', true ) );
		}
	}
	usort( $bac, function ( $a, $b ) { return $a['tu'] <=> $b['tu']; } );
	$don = array();
	foreach ( (array) $g( 'don' ) as $r ) {
		if ( is_array( $r ) && '' !== trim( (string) ( $r['ten'] ?? '' ) ) ) {
			$don[] = array( 'ten' => trim( $r['ten'] ), 'muc' => rooty_tnd_so( $r['muc'] ?? 0 ), 'bac' => trim( (string) ( $r['bac'] ?? '' ) ) );
		}
	}
	$dr = array();
	foreach ( (array) $g( 'don_rieng' ) as $r ) {
		if ( is_array( $r ) && '' !== trim( (string) ( $r['ten'] ?? '' ) ) ) {
			$x = array( 'ten' => trim( $r['ten'] ) );
			foreach ( array( 7, 16, 29, 34, 45 ) as $ch ) {
				$x[ 'x' . $ch ] = rooty_tnd_so( $r[ 'x' . $ch ] ?? -1, true );
			}
			$dr[] = $x;
		}
	}
	$hdv = array();
	foreach ( (array) $g( 'hdv' ) as $r ) {
		if ( is_array( $r ) && '' !== trim( (string) ( $r['ten'] ?? '' ) ) ) {
			$hdv[] = array( 'ten' => trim( $r['ten'] ), 'muc' => rooty_tnd_so( $r['muc'] ?? 0 ) );
		}
	}
	$cfg = array(
		'ma_ghep' => trim( (string) $g( 'ma_ghep' ) ), 'ma_rieng' => trim( (string) $g( 'ma_rieng' ) ), 'vat' => trim( (string) $g( 'vat' ) ),
		'uu_dai' => trim( (string) $g( 'uu_dai' ) ), 'huy' => trim( (string) $g( 'huy' ) ), 'b2c' => rooty_tnd_so( $g( 'b2c' ) ), 'b2c_den' => (string) $g( 'b2c_den' ),
		'rieng_bat' => (bool) $g( 'rieng_bat' ) && $bac, 'rieng_min' => max( 1, (int) $g( 'rieng_min' ) ), 'rieng_giam' => (string) ( $g( 'rieng_giam' ) ?: 'khong' ),
		'rieng_giam_pt' => (float) $g( 'rieng_giam_pt' ), 'rieng_bac' => $bac,
		've_ten' => trim( (string) $g( 've_ten' ) ), 've_nl' => rooty_tnd_so( $g( 've_nl' ) ), 've_te' => rooty_tnd_so( $g( 've_te' ) ), 've_tu_chon' => (bool) $g( 've_tu_chon' ),
		'don_mien_phi' => (bool) $g( 'don_mien_phi' ), 'tu_tuc' => rooty_tnd_so( $g( 'tu_tuc' ) ), 'hanh_ly' => rooty_tnd_so( $g( 'hanh_ly' ) ),
		'don' => $don, 'don_rieng' => $dr, 'khong_xe' => (bool) $g( 'khong_xe' ),
		'an_ten' => trim( (string) $g( 'an_ten' ) ), 'an_nl' => rooty_tnd_so( $g( 'an_nl' ), true ), 'an_te' => rooty_tnd_so( $g( 'an_te' ), true ), 'an_rieng' => rooty_tnd_so( $g( 'an_rieng' ), true ),
		'hdv' => $hdv, 'khong_hdv' => rooty_tnd_so( $g( 'khong_hdv' ) ), 'seawalker' => (bool) $g( 'seawalker' ),
		'gia_ngay' => rooty_tnd_doc_gia( $g( 'gia_ngay' ), false ),
	);
	$co = $cfg['ma_ghep'] || $bac || $don || $cfg['hanh_ly'] || '' !== $cfg['an_nl'];
	return $c[ $vi ] = $co ? $cfg : null;
}

/** Cài đặt chung: tỷ giá, loại xe, Seawalker. */
function rooty_tnd_opt() {
	static $o = null;
	if ( null !== $o ) {
		return $o;
	}
	$o = array( 'ty_gia' => array(), 'xe' => array(), 'seawalker' => array(), 'vung' => array() );
	// «Cài đặt tour trong ngày» nhập một lần ở bản tiếng Việt: trang / đơn bản dịch (EN, RU…) cũng đọc bản đó
	// (WPML tách trang cài đặt theo ngôn ngữ → trước đây trang tiếng Anh không có dịch vụ biển, vùng đón — chị Hân 22/12/2026)
	$vi_opt = function () { return 'vi'; };
	add_filter( 'acf/settings/current_language', $vi_opt, 100 );
	foreach ( (array) get_field( 'rt_tnd_vung', 'option' ) as $r ) {
		$p = is_array( $r ) ? json_decode( (string) ( $r['poly'] ?? '' ), true ) : null;
		if ( is_array( $p ) && count( $p ) >= 3 && trim( (string) ( $r['ten'] ?? '' ) ) ) {
			$o['vung'][] = array(
				'ten'  => trim( $r['ten'] ),
				'khop' => array_values( array_filter( array_map( 'trim', explode( ';', (string) ( $r['khop'] ?? '' ) ) ) ) ),
				'mp'   => (bool) (int) ( $r['mien_phi'] ?? 0 ),
				'poly' => array_values( array_map( function ( $x ) { return array( round( (float) $x[0], 6 ), round( (float) $x[1], 6 ) ); }, array_filter( $p, function ( $x ) { return is_array( $x ) && 2 === count( $x ); } ) ) ),
			);
		}
	}
	if ( ! function_exists( 'get_field' ) ) {
		remove_filter( 'acf/settings/current_language', $vi_opt, 100 );
		return $o;
	}
	// Tỷ giá: dùng chung trang «Cài đặt tiền tệ» của theme (ACF g_curr_list: 1 VNĐ = x ngoại tệ), không nhập lại
	foreach ( (array) get_field( 'g_curr_list', 'option' ) as $ma => $x ) {
		if ( is_string( $ma ) && (float) $x > 0 ) {
			$o['ty_gia'][] = array( 'ma' => strtoupper( $ma ), 'vnd' => 1 / (float) $x );
		}
	}
	foreach ( (array) get_field( 'rt_tnd_xe', 'option' ) as $r ) {
		if ( is_array( $r ) && (int) ( $r['cho'] ?? 0 ) > 0 ) {
			$o['xe'][] = array( 'cho' => (int) $r['cho'], 'den' => (int) ( $r['den'] ?? 0 ) ?: 999, 'giam' => rooty_tnd_so( $r['giam'] ?? 0 ) );
		}
	}
	usort( $o['xe'], function ( $a, $b ) { return $a['den'] <=> $b['den']; } );
	foreach ( (array) get_field( 'rt_tnd_seawalker', 'option' ) as $r ) {
		if ( is_array( $r ) && trim( (string) ( $r['ten'] ?? '' ) ) && (int) ( $r['gia'] ?? 0 ) > 0 ) {
			$o['seawalker'][] = array(
				'nhom' => trim( (string) ( $r['nhom'] ?? '' ) ), 'ten' => trim( $r['ten'] ), 'mo_ta' => trim( (string) ( $r['mo_ta'] ?? '' ) ),
				'gia' => rooty_tnd_so( $r['gia'] ), 'dv' => trim( (string) ( $r['dv'] ?? '' ) ) ?: 'khách', 'goc' => rooty_tnd_so( $r['goc'] ?? 0 ),
			);
		}
	}
	$o['dm_bat']       = (bool) get_field( 'rt_tnd_dm_bat', 'option' ); // trang danh mục: bật giao diện mới
	$o['dm_bat_ngoai'] = (bool) get_field( 'rt_tnd_dm_bat_ngoai', 'option' );
	$o['kv'] = array( // tên 3 nút lọc khu vực ở trang danh mục
		'all'     => trim( (string) get_field( 'rt_tnd_kv_tat', 'option' ) ) ?: 'Tất cả',
		'nam-dao' => trim( (string) get_field( 'rt_tnd_kv_nam', 'option' ) ) ?: '🏝️ Nam Đảo',
		'bac-dao' => trim( (string) get_field( 'rt_tnd_kv_bac', 'option' ) ) ?: '⭐ Bắc Đảo',
	);
	$g             = get_field( 'rt_tnd_chot_gio', 'option' );
	$n             = get_field( 'rt_tnd_chot_ngay', 'option' );
	$o['chot_gio']  = '' === (string) $g || null === $g ? 15 : max( 0, min( 23, (int) $g ) );
	$o['chot_ngay'] = '' === (string) $n || null === $n ? 1 : max( 0, min( 30, (int) $n ) );
	remove_filter( 'acf/settings/current_language', $vi_opt, 100 );
	return $o;
}

/** Dòng giá theo ngày / tháng từ CMS → mảng gọn (bỏ dòng thiếu dữ liệu). */
function rooty_tnd_doc_gia( $rows, $thang ) {
	$out = array();
	foreach ( (array) $rows as $r ) {
		if ( ! is_array( $r ) || '' === (string) ( $r['nl'] ?? '' ) || ( $thang ? empty( $r['thang'] ) : empty( $r['tu'] ) ) ) {
			continue;
		}
		$x = array( 'kieu' => (string) ( ( $r['kieu'] ?? '' ) ?: 'pt' ), 'nl' => (int) $r['nl'], 'te' => '' === (string) ( $r['te'] ?? '' ) ? '' : (int) $r['te'], 'ghi' => trim( (string) ( $r['ghi'] ?? '' ) ) );
		if ( $thang ) {
			$x['thang'] = (int) $r['thang'];
			$x['nam']   = (int) ( $r['nam'] ?? 0 );
		} else {
			$x['tu']  = (string) $r['tu'];
			$x['den'] = (string) ( ( $r['den'] ?? '' ) ?: $r['tu'] );
		}
		$out[] = $x;
	}
	return $out;
}

/** «Cộng / trừ tiền» (ô trẻ em trống = 0) hoặc «%» (ô người lớn là %, áp cả trẻ em), làm tròn 1.000 đ. */
function rooty_tnd_dieu_chinh( $gia, $qt, $muc ) {
	if ( 'pt' === $qt['kieu'] ) {
		return $gia > 0 ? max( 0, (int) ( round( $gia * ( 100 + $qt['nl'] ) / 100 / 1000 ) * 1000 ) ) : 0;
	}
	return max( 0, $gia + (int) $muc );
}

/** Giá tour riêng theo ngày (tab Tour riêng): dòng trên cùng khớp ngày đi; null = không có. Tour ghép theo ngày dùng «Giá theo ngày đi». */
function rooty_tnd_quy_tac( $cfg, $ngay ) {
	foreach ( $ngay ? $cfg['gia_ngay'] : array() as $r ) {
		if ( 'gia' !== $r['kieu'] && $ngay >= $r['tu'] && $ngay <= $r['den'] ) {
			return $r;
		}
	}
	return null;
}

/** Ngày đi sớm nhất còn nhận đặt online (giờ Việt Nam): đi ngày D phải đặt trước «giờ chốt» của ngày D − «số ngày». */
function rooty_tnd_ngay_som() {
	$o   = rooty_tnd_opt();
	$now = new DateTime( 'now', new DateTimeZone( 'Asia/Ho_Chi_Minh' ) );
	$som = ( clone $now )->setTime( 0, 0 )->modify( '+' . ( $o['chot_ngay'] + ( (int) $now->format( 'G' ) >= $o['chot_gio'] ? 1 : 0 ) ) . ' day' );
	return $som->format( 'Y-m-d' );
}

function rooty_tnd_la_ghep( $ten, $pid = 0 ) {
	if ( preg_match( '/gh[eé]p|join|shared|group/iu', wp_strip_all_tags( (string) $ten ) ) ) {
		return true;
	}
	// bản dịch («Групповой тур», «拼团游»…): theo gói cùng vị trí ở bản tiếng Việt
	if ( $pid && rooty_tnd_vi( $pid ) !== (int) $pid && function_exists( 'rooty_tnd_goi' ) ) {
		foreach ( rooty_tnd_goi( $pid ) as $g ) {
			if ( rooty_vtq_chuan_tnd( $g['ten'] ) === rooty_vtq_chuan_tnd( $ten ) ) {
				return ! empty( $g['ghep'] );
			}
		}
	}
	return false;
}

/** Tên gói là tour riêng / VIP / private (mọi ngôn ngữ). */
function rooty_tnd_la_rieng_ten( $ten ) {
	return (bool) preg_match( '/riêng|rieng|private|vip|私人|包团|프라이빗|プライベート|貸切|индивидуал|частн/iu', wp_strip_all_tags( (string) $ten ) );
}

/** Trang này hiện giao diện mới cho khách: bản tiếng Việt theo ô «Bật giao diện mới cho khách»; bản dịch cần thêm ô «Bật cả các ngôn ngữ khác». */
function rooty_tnd_hien_moi( $id ) {
	if ( ! rooty_tnd_bat( $id ) ) {
		return false;
	}
	return 'vi' === rooty_tnd_ng() || (bool) get_field( 'rt_bt_bat_ngoai', rooty_tnd_vi( $id ) );
}

/** Loại xe theo tổng số người trên xe. */
function rooty_tnd_xe( $nguoi ) {
	foreach ( rooty_tnd_opt()['xe'] as $x ) {
		if ( $nguoi <= $x['den'] ) {
			return $x;
		}
	}
	return null;
}

/** «1-2:100000,3-4:50000» → mức theo cỡ nhóm. */
function rooty_tnd_theo_bac( $s, $n ) {
	foreach ( explode( ',', (string) $s ) as $p ) {
		if ( preg_match( '/^\s*(\d+)\s*-\s*(\d+)\s*:\s*(\d+)/', $p, $m ) && $n >= (int) $m[1] && $n <= (int) $m[2] ) {
			return (int) $m[3];
		}
	}
	return null;
}

/** Lựa chọn của khách (cookie rtt_chon do trang tour mới đặt ngay trước khi tạo đơn) — chỉ nhận số / chuỗi ngắn. */
function rooty_tnd_chon_cookie( $pid ) {
	$c = json_decode( wp_unslash( (string) ( $_COOKIE['rtt_chon'] ?? '' ) ), true );
	if ( ! is_array( $c ) || rooty_tnd_vi( (int) ( $c['pid'] ?? 0 ) ) !== rooty_tnd_vi( $pid ) ) {
		return null;
	}
	$sw = array();
	foreach ( (array) ( $c['sw'] ?? array() ) as $k => $v ) {
		$sw[ (int) $k ] = max( 0, min( 50, (int) $v ) );
	}
	return array(
		'don' => (int) ( $c['don'] ?? -1 ), 'hl' => max( 0, min( 20, (int) ( $c['hl'] ?? 0 ) ) ), 'an' => ! empty( $c['an'] ), 'hdv' => (int) ( $c['hdv'] ?? -1 ),
		've' => ! empty( $c['ve'] ), 'eb' => max( 0, min( 50, (int) ( $c['eb'] ?? 0 ) ) ), 'sw' => $sw,
		'cu' => substr( preg_replace( '/[^0-9+ .()-]/', '', (string) ( $c['cu'] ?? '' ) ), 0, 20 ),
		'tra' => (int) ( $c['tra'] ?? -9 ), 'dlat' => rooty_tnd_toa( $c['dlat'] ?? null, 9.8, 10.5 ), 'dlng' => rooty_tnd_toa( $c['dlng'] ?? null, 103.8, 104.15 ),
		'tlat' => rooty_tnd_toa( $c['tlat'] ?? null, 9.8, 10.5 ), 'tlng' => rooty_tnd_toa( $c['tlng'] ?? null, 103.8, 104.15 ),
	);
}

/** Toạ độ hợp lệ trong khung đảo Phú Quốc, ngoài khung → null. */
function rooty_tnd_toa( $v, $min, $max ) {
	return is_numeric( $v ) && (float) $v >= $min && (float) $v <= $max ? (float) $v : null;
}

/** Điểm (vĩ độ, kinh độ) nằm trong đa giác [[lat, lng], …] (tia cắt). */
function rooty_tnd_trong( $lat, $lng, $p ) {
	$c = false;
	for ( $i = 0, $j = count( $p ) - 1; $i < count( $p ); $j = $i++ ) {
		if ( ( $p[ $i ][0] > $lat ) !== ( $p[ $j ][0] > $lat ) && $lng < ( $p[ $j ][1] - $p[ $i ][1] ) * ( $lat - $p[ $i ][0] ) / ( $p[ $j ][0] - $p[ $i ][0] ) + $p[ $i ][1] ) {
			$c = ! $c;
		}
	}
	return $c;
}

/**
 * Máy chủ tự xác định điểm đón từ toạ độ (không tin lựa chọn trình duyệt khi có toạ độ):
 * -1 = không phụ thu (vùng miễn phụ thu, ngoài mọi vùng, vùng không khớp dòng nào – chị Hân 21/12/2026: chỉ các khu có tiền trong bảng mới phụ thu)
 * · k = dòng điểm đón thứ k của tour · -3 = dòng «liên hệ» → Vận hành xác nhận qua Zalo · -2 = tự túc (giữ nguyên).
 */
function rooty_tnd_diem( $cfg, $rieng, $c, $p, $mac ) {
	if ( -2 === $mac || null === ( $c[ $p . 'lat' ] ?? null ) || null === ( $c[ $p . 'lng' ] ?? null ) ) {
		return $mac;
	}
	foreach ( rooty_tnd_opt()['vung'] as $v ) {
		if ( ! rooty_tnd_trong( $c[ $p . 'lat' ], $c[ $p . 'lng' ], $v['poly'] ) ) {
			continue;
		}
		if ( $v['mp'] ) {
			return -1;
		}
		foreach ( $rieng ? $cfg['don_rieng'] : $cfg['don'] as $k => $d ) {
			foreach ( $v['khop'] as $w ) {
				if ( false !== mb_stripos( $d['ten'], $w ) ) {
					return ( ! $rieng && $d['muc'] < 0 ) ? -3 : $k;
				}
			}
		}
		return -1;
	}
	return -1;
}

/** Tên vùng chứa toạ độ (ghi vào đơn). */
function rooty_tnd_ten_vung( $lat, $lng ) {
	foreach ( rooty_tnd_opt()['vung'] as $v ) {
		if ( rooty_tnd_trong( $lat, $lng, $v['poly'] ) ) {
			return $v['ten'];
		}
	}
	return 'ngoài các vùng đã vẽ';
}

/**
 * Tính giá một lựa chọn (máy chủ). Trả về:
 * ok · loi · rieng · tour (tiền dòng tour) · phi [[tên, tiền]] · tong · ghi [ghi chú cho đơn] · don_gia_nl / don_gia_te (đơn giá tour để ghi đơn)
 */
function rooty_tnd_tinh( $pid, $ten_goi, $ngay, $nl, $te, $c ) {
	$cfg = rooty_tnd_cfg( $pid );
	$kq  = array( 'ok' => false, 'loi' => '', 'rieng' => false, 'tour' => 0, 'phi' => array(), 'tong' => 0, 'ghi' => array(), 'don_gia_nl' => 0, 'don_gia_te' => 0, 'dc' => false );
	if ( ! $cfg ) {
		// Tour chưa có «Bảng giá đặt tour» (chị Hân 24/12/2026): tính theo giá gói theme — người lớn / trẻ em × số khách, giá theo ngày đi.
		// Gói riêng / VIP / private hoặc chưa có giá → không tính (khách liên hệ), tránh lấy giá cả thuyền nhân đầu người.
		$goi = null;
		foreach ( rooty_tnd_goi( $pid ) as $g ) {
			if ( rooty_vtq_chuan_tnd( $g['ten'] ) === rooty_vtq_chuan_tnd( $ten_goi ) ) {
				$goi = $g;
			}
		}
		if ( ! $goi || ! $goi['nl'] || rooty_tnd_la_rieng_ten( $goi['ten'] ) ) {
			$kq['loi'] = 'Tour chưa có bảng giá';
			return $kq;
		}
		$p_nl = $goi['nl'];
		$p_te = $goi['te'];
		foreach ( $goi['lich'] as $l ) {
			if ( $ngay && $ngay >= $l['tu'] && $ngay <= ( $l['den'] ?: '9999-12-31' ) ) {
				$p_nl = $l['nl'] ?: $p_nl;
				$p_te = $l['te'] ?: $p_te;
				break;
			}
		}
		$kq['ok']         = true;
		$kq['tour']       = max( 0, (int) $nl ) * $p_nl + max( 0, (int) $te ) * $p_te;
		$kq['tong']       = $kq['tour'];
		$kq['don_gia_nl'] = $p_nl;
		$kq['don_gia_te'] = $p_te;
		return $kq;
	}
	$nl   = max( 0, (int) $nl );
	$te   = max( 0, (int) $te );
	$eb   = (int) ( $c['eb'] ?? 0 );
	$tien = function ( $n ) {
		return number_format( (float) $n, 0, ',', '.' ) . 'đ';
	};
	$kq['rieng'] = ! rooty_tnd_la_ghep( $ten_goi, $pid );
	if ( $kq['rieng'] ) {
		if ( ! $cfg['rieng_bat'] ) {
			$kq['loi'] = 'Tour riêng chưa mở đặt online';
			return $kq;
		}
		$ve  = $nl + $te / 2;
		$bv  = max( (int) floor( $ve ), $cfg['rieng_min'] ); // bậc theo số vé quy đổi, làm tròn xuống (NEED VERIFICATION); dưới mức tối thiểu dùng bậc tối thiểu
		$bac = null;
		foreach ( $cfg['rieng_bac'] as $b ) {
			if ( $bv >= $b['tu'] && ( '' === $b['den'] || 0 === $b['den'] || $bv <= $b['den'] ) ) {
				$bac = $b;
			}
		}
		if ( ! $bac || ! $bac['nl'] ) {
			$kq['loi'] = 'Số khách này cần điều hành báo giá';
			return $kq;
		}
		$g_nl = $bac['nl'];
		$g_te = '' !== $bac['te'] ? $bac['te'] : (int) round( $g_nl / 2 );
		$qt   = rooty_tnd_quy_tac( $cfg, $ngay );
		if ( $qt ) { // tour riêng: cộng / trừ % hoặc tiền mỗi khách theo ngày đi
			$g_nl = rooty_tnd_dieu_chinh( $g_nl, $qt, $qt['nl'] );
			$g_te = rooty_tnd_dieu_chinh( $g_te, $qt, $qt['te'] );
			$kq['ghi'][] = 'Giá theo ngày đi: ' . ( $qt['ghi'] ?: ( $qt['nl'] >= 0 ? '+' : '' ) . ( 'pt' === $qt['kieu'] ? $qt['nl'] . '%' : $tien( $qt['nl'] ) . '/khách' ) );
		}
		$tour = $ve < $cfg['rieng_min'] ? $g_nl * $cfg['rieng_min'] : $nl * $g_nl + $te * $g_te;
		$kq['ghi'][] = 'Tour riêng ' . $cfg['ma_rieng'] . ': bậc ' . $bv . ' vé · ' . $tien( $g_nl ) . '/khách' . ( $te ? ' · trẻ em ' . $tien( $g_te ) : '' ) . ( $ve < $cfg['rieng_min'] ? ' · tính mức tối thiểu ' . $cfg['rieng_min'] . ' khách' : '' );
		if ( $cfg['rieng_giam_pt'] > 0 && ( 'luon' === $cfg['rieng_giam'] || ( 'tu10' === $cfg['rieng_giam'] && $ve >= 10 ) ) ) {
			$gg    = (int) ( round( $tour * $cfg['rieng_giam_pt'] / 100 / 1000 ) * 1000 );
			$tour -= $gg;
			$kq['ghi'][] = 'Ưu đãi tour riêng −' . rtrim( rtrim( number_format( $cfg['rieng_giam_pt'], 1, ',', '' ), '0' ), ',' ) . '%: −' . $tien( $gg );
		}
		if ( $cfg['ve_nl'] && ( ! $cfg['ve_tu_chon'] || ! empty( $c['ve'] ) ) ) {
			$tv    = $nl * $cfg['ve_nl'] + $te * $cfg['ve_te'];
			$tour += $tv;
			$kq['ghi'][] = $cfg['ve_ten'] . ': ' . $nl . ' × ' . $tien( $cfg['ve_nl'] ) . ( $te ? ' + ' . $te . ' × ' . $tien( $cfg['ve_te'] ) : '' );
		}
		$kq['tour']       = $tour;
		$kq['don_gia_nl'] = $g_nl;
		$kq['don_gia_te'] = $g_te;
		$xe   = rooty_tnd_xe( $nl + $te + $eb );
		$don  = rooty_tnd_diem( $cfg, true, $c, 'd', (int) ( $c['don'] ?? -1 ) );
		$tra  = rooty_tnd_diem( $cfg, true, $c, 't', (int) ( $c['tra'] ?? -9 ) );
		// mức phụ thu theo xe của một điểm: 0 = không phụ thu, null = cần Vận hành xác nhận
		$mv   = function ( $k ) use ( $cfg, $xe ) {
			if ( -1 === $k || -9 === $k ) {
				return 0;
			}
			$d = $k >= 0 ? ( $cfg['don_rieng'][ $k ] ?? null ) : null;
			$m = ( $d && $xe ) ? ( $d[ 'x' . $xe['cho'] ] ?? -1 ) : -1;
			return ( '' === $m || $m < 0 ) ? null : (int) $m;
		};
		if ( -2 === $don ) {
			if ( $cfg['khong_xe'] && $xe && $xe['giam'] ) {
				$kq['phi'][] = array( 'Không dùng xe đưa đón (xe ' . $xe['cho'] . ' chỗ)', -$xe['giam'] );
			}
		} else {
			$m1 = $mv( $don );
			$m2 = $mv( $tra );
			if ( null === $m1 || null === $m2 ) {
				$kq['ghi'][] = 'Phụ thu đón / trả: Vận hành xác nhận qua Zalo (điểm ngoài bảng phụ thu)';
			}
			$m = max( (int) $m1, (int) $m2 ); // đón và trả 2 điểm khác nhau: chỉ tính mức cao hơn
			if ( $m > 0 ) {
				$kk = (int) $m1 >= (int) $m2 ? $don : $tra;
				$kq['phi'][] = array( 'Phụ thu đón / trả ' . $cfg['don_rieng'][ $kk ]['ten'] . ' (xe ' . $xe['cho'] . ' chỗ)', $m );
			}
		}
		$h = (int) ( $c['hdv'] ?? -1 );
		if ( $h >= 0 && isset( $cfg['hdv'][ $h ] ) ) {
			$kq['phi'][] = array( 'HDV ' . $cfg['hdv'][ $h ]['ten'], $cfg['hdv'][ $h ]['muc'] );
		} elseif ( -2 === $h && $cfg['khong_hdv'] ) {
			$kq['phi'][] = array( 'Không dùng hướng dẫn viên', -$cfg['khong_hdv'] );
		}
		$an_n = '' !== $cfg['an_rieng'] ? $cfg['an_rieng'] : $cfg['an_nl'];
	} else {
		$goi = null;
		foreach ( rooty_tnd_goi( $pid ) as $g ) {
			if ( rooty_vtq_chuan_tnd( $g['ten'] ) === rooty_vtq_chuan_tnd( $ten_goi ) ) {
				$goi = $g;
			}
		}
		if ( ! $goi ) {
			$kq['loi'] = 'Gói không khớp';
			return $kq;
		}
		$p_nl = $goi['nl'];
		$p_te = $goi['te'];
		foreach ( $goi['lich'] as $l ) { // dòng trên được ưu tiên, ô trống = giữ giá gói (giống #87722)
			if ( $ngay && $ngay >= $l['tu'] && $ngay <= ( $l['den'] ?: '9999-12-31' ) ) {
				$p_nl = $l['nl'] ?: $p_nl;
				$p_te = $l['te'] ?: $p_te;
				break;
			}
		}
		$vq   = $nl + $te / 2;
		$b2c  = ! $cfg['b2c_den'] || ! $ngay || $ngay <= $cfg['b2c_den']; // sau mốc «áp đến» bán giá niêm yết, không giảm nhóm
		$tour = $nl * $p_nl + $te * $p_te - ( $b2c && $goi['giam'] && $vq > 4 ? (int) round( ( $vq - 4 ) * $goi['giam'] ) : 0 );
		$kq['tour']       = $tour;
		$kq['don_gia_nl'] = $p_nl;
		$kq['don_gia_te'] = $p_te;
		$don = rooty_tnd_diem( $cfg, false, $c, 'd', (int) ( $c['don'] ?? -1 ) );
		$d   = $don >= 0 ? ( $cfg['don'][ $don ] ?? null ) : null;
		if ( ( -3 === $don || ( $don >= 0 && ( ! $d || $d['muc'] < 0 ) ) ) && ! $cfg['don_mien_phi'] ) {
			$kq['ghi'][] = 'Phụ thu đón: Vận hành xác nhận qua Zalo (điểm ngoài bảng phụ thu)';
		} elseif ( $don >= 0 && ! $cfg['don_mien_phi'] ) {
			if ( $d['bac'] ) {
				$m = rooty_tnd_theo_bac( $d['bac'], $nl + $te );
				if ( null === $m ) {
					$kq['loi'] = 'Nhóm đông, cần liên hệ để báo phụ thu đón';
					return $kq;
				}
				if ( $m ) {
					$kq['phi'][] = array( 'Phụ thu đón ' . $d['ten'] . ' (' . ( $nl + $te ) . ' khách × ' . $tien( $m ) . ')', $m * ( $nl + $te ) );
				}
			} elseif ( $d['muc'] > 0 ) {
				$kq['phi'][] = array( 'Phụ thu đón ' . $d['ten'] . ' (theo nhóm)', $d['muc'] );
			}
		} elseif ( -2 === $don && $cfg['tu_tuc'] ) {
			$kq['phi'][] = array( 'Tự túc đến điểm tập trung (' . ( $nl + $te ) . ' khách)', -$cfg['tu_tuc'] * ( $nl + $te ) );
		}
		$hl = (int) ( $c['hl'] ?? 0 );
		if ( $hl && $cfg['hanh_ly'] ) {
			$kq['phi'][] = array( 'Hành lý chiếm ghế xe (' . $hl . ' ghế)', $hl * $cfg['hanh_ly'] );
		}
		$an_n = $cfg['an_nl'];
	}
	if ( ! empty( $c['an'] ) && '' !== $an_n ) {
		$an_t = '' !== $cfg['an_te'] ? $cfg['an_te'] : $an_n;
		$ga   = $nl * $an_n + $te * $an_t;
		if ( $ga ) {
			$kq['phi'][] = array( 'Không dùng ' . ( $cfg['an_ten'] ?: 'bữa ăn' ) . ' (' . ( $nl + $te ) . ' khách)', -$ga );
		}
	}
	if ( $cfg['seawalker'] ) {
		foreach ( rooty_tnd_opt()['seawalker'] as $k => $s ) {
			$q = (int) ( $c['sw'][ $k ] ?? 0 );
			if ( $q ) {
				$kq['phi'][] = array( $s['ten'] . ' (' . $q . ' ' . $s['dv'] . ' × ' . $tien( $s['gia'] ) . ')', $q * $s['gia'] );
			}
		}
	}
	foreach ( array( 'd' => 'đón', 't' => 'trả' ) as $p => $chu ) {
		if ( null !== ( $c[ $p . 'lat' ] ?? null ) && null !== ( $c[ $p . 'lng' ] ?? null ) ) {
			$kq['ghi'][] = 'Điểm ' . $chu . ' trên bản đồ: ' . rooty_tnd_ten_vung( $c[ $p . 'lat' ], $c[ $p . 'lng' ] ) . ' · ' . round( $c[ $p . 'lat' ], 6 ) . ', ' . round( $c[ $p . 'lng' ], 6 ) . ' · https://www.google.com/maps?q=' . round( $c[ $p . 'lat' ], 6 ) . ',' . round( $c[ $p . 'lng' ], 6 );
		}
	}
	if ( $eb ) {
		$kq['ghi'][] = 'Em bé dưới 1m (miễn phí): ' . $eb;
	}
	if ( ! empty( $c['cu'] ) ) {
		$kq['ghi'][] = 'KHÁCH CŨ đặt lại (SĐT đã đi: ' . $c['cu'] . ') – CSKH xác nhận rồi giảm 10% trên giá sau ưu đãi (chưa trừ online)';
	}
	$kq['tong'] = max( 0, $kq['tour'] + array_sum( array_column( $kq['phi'], 1 ) ) );
	$kq['ok']   = $kq['tour'] > 0;
	return $kq;
}

function rooty_vtq_chuan_tnd( $s ) {
	return function_exists( 'rooty_vtq_chuan' ) ? rooty_vtq_chuan( $s ) : mb_strtolower( trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( (string) $s ) ) ) );
}

/** Ngày đi trong formData của theme («yyyy/mm/dd» hoặc «dd/mm/yyyy») → Y-m-d. */
function rooty_tnd_ngay( $s ) {
	$s = trim( (string) $s );
	if ( preg_match( '#^(\d{4})/(\d{2})/(\d{2})$#', $s, $x ) ) {
		return "$x[1]-$x[2]-$x[3]";
	}
	return preg_match( '#^(\d{2})/(\d{2})/(\d{4})$#', $s, $x ) ? "$x[3]-$x[2]-$x[1]" : '';
}

function rooty_tnd_form() {
	$d = array();
	if ( wp_doing_ajax() && 'created_order_fake' === ( $_POST['action'] ?? '' ) ) {
		parse_str( wp_unslash( (string) ( $_POST['formData'] ?? '' ) ), $d );
	}
	return $d;
}

/* Tour riêng: theme tạo đơn theo giá ô «Loại gói dịch vụ» (gói riêng để trống = 0đ, bị chốt chặn đơn 0đ) →
   trong lúc tạo đơn, gói riêng mang đơn giá tạm theo bảng giá; shutdown sửa lại số tiền chính xác. */
add_filter( 'acf/format_value/name=type_product_tour', function ( $v, $post_id ) {
	static $dang = false; // bản dịch: rooty_tnd_la_ghep → rooty_tnd_goi đọc lại ô này → gọi lại bộ lọc, lặp vô tận → 503 khi đặt tour bản dịch (31/12/2026)
	$d = rooty_tnd_form();
	if ( $dang || ! $d || ! is_array( $v ) || (int) ( $d['proId'] ?? 0 ) !== (int) $post_id || ! rooty_tnd_la( $post_id ) ) {
		return $v;
	}
	$dang = true;
	$k = 'type_product_tour';
	foreach ( $v as $i => $r ) {
		if ( ! is_array( $r ) || rooty_tnd_la_ghep( $r[ 'title_' . $k ] ?? '', $post_id ) || rooty_vtq_chuan_tnd( $r[ 'title_' . $k ] ?? '' ) !== rooty_vtq_chuan_tnd( $d['typeCombo'] ?? '' ) ) {
			continue;
		}
		$c  = rooty_tnd_chon_cookie( $post_id ) ?: array();
		$kq = rooty_tnd_tinh( $post_id, $r[ 'title_' . $k ], rooty_tnd_ngay( $d['dateStart'] ?? '' ), (int) ( $d['qtyAdult'] ?? 0 ), (int) ( $d['qtyChild'] ?? 0 ), $c );
		if ( $kq['ok'] ) {
			$v[ $i ][ 'price_' . $k ]           = (int) round( $kq['tour'] / max( 1, (int) ( $d['qtyAdult'] ?? 1 ) ) );
			$v[ $i ][ 'price_child_' . $k ]     = 0;
			$v[ $i ][ 'price_surcharge_' . $k ] = 0;
		}
	}
	$dang = false;
	return $v;
}, 20, 2 );

add_action( 'woocommerce_new_order', function ( $oid ) {
	if ( wp_doing_ajax() && 'created_order_fake' === ( $_POST['action'] ?? '' ) ) {
		$GLOBALS['rooty_tnd_order'] = (int) $oid;
	}
} );
// Sau «Giá theo ngày đi» (ưu tiên 5) và ưu đãi nhóm #87044 (10): sửa tiền tour riêng + thêm dòng phụ thu / giảm trừ
add_action( 'shutdown', function () {
	if ( empty( $GLOBALS['rooty_tnd_order'] ) || ! function_exists( 'wc_get_order' ) ) {
		return;
	}
	$d   = rooty_tnd_form();
	$pid = (int) ( $d['proId'] ?? 0 );
	if ( ! $pid || ! rooty_tnd_la( $pid ) || ! rooty_tnd_cfg( $pid ) ) {
		return;
	}
	$c     = rooty_tnd_chon_cookie( $pid );
	$order = wc_get_order( $GLOBALS['rooty_tnd_order'] );
	if ( ! $order || $order->get_meta( '_rooty_tnd' ) ) {
		return;
	}
	$nd = rooty_tnd_ngay( $d['dateStart'] ?? '' );
	if ( $nd && $nd < rooty_tnd_ngay_som() ) {
		$order->add_order_note( 'ĐẶT SAU GIỜ CHỐT ONLINE: ngày đi ' . $nd . ', ngày sớm nhất còn nhận đặt online là ' . rooty_tnd_ngay_som() . ' – CSKH kiểm tra chỗ với điều hành trước khi xác nhận.' );
	}
	if ( null === $c ) {
		$order->add_order_note( 'Khung thanh toán mới: không đọc được lựa chọn của khách (điểm đón, dịch vụ) – CSKH kiểm tra lại với khách.' );
		$order->update_meta_data( '_rooty_tnd', 'khong-co-lua-chon' );
		$order->save();
		return;
	}
	$kq = rooty_tnd_tinh( $pid, $d['typeCombo'] ?? '', rooty_tnd_ngay( $d['dateStart'] ?? '' ), (int) ( $d['qtyAdult'] ?? 0 ), (int) ( $d['qtyChild'] ?? 0 ), $c );
	if ( ! $kq['ok'] ) {
		$order->add_order_note( 'Khung thanh toán mới: chưa tính được giá (' . $kq['loi'] . ') – CSKH liên hệ khách.' );
		$order->update_meta_data( '_rooty_tnd', 'loi' );
		$order->save();
		return;
	}
	foreach ( $order->get_items() as $item ) {
		if ( $kq['rieng'] || $kq['dc'] ) {
			$item->set_subtotal( $kq['tour'] );
			$item->set_total( $kq['tour'] );
			$item->update_meta_data( 'm-price-people', number_format( $kq['don_gia_nl'], 0, ',', '.' ) );
			if ( (int) ( $d['qtyChild'] ?? 0 ) ) {
				$item->update_meta_data( 'm-price-child', number_format( $kq['don_gia_te'], 0, ',', '.' ) );
			}
		}
		foreach ( $kq['ghi'] as $g ) {
			$item->add_meta_data( 'Ghi chú đặt tour', $g );
		}
		$item->save();
		break; // đơn tour 1 dòng
	}
	foreach ( $kq['phi'] as $p ) {
		$fee = new WC_Order_Item_Fee();
		$fee->set_name( $p[0] );
		$fee->set_amount( $p[1] );
		$fee->set_total( $p[1] );
		$fee->set_tax_status( 'none' );
		$order->add_item( $fee );
	}
	$order->calculate_totals( false );
	$order->update_meta_data( '_rooty_tnd', wp_json_encode( array( 'chon' => $c, 'tour' => $kq['tour'], 'phi' => $kq['phi'], 'tong' => $kq['tong'] ), JSON_UNESCAPED_UNICODE ) );
	$order->add_order_note( 'Khung thanh toán tour mới · tiền tour ' . number_format( $kq['tour'], 0, ',', '.' ) . 'đ' . ( $kq['phi'] ? ' · ' . implode( ' · ', array_map( function ( $p ) { return $p[0] . ': ' . ( $p[1] > 0 ? '+' : '' ) . number_format( $p[1], 0, ',', '.' ) . 'đ'; }, $kq['phi'] ) ) : '' ) . ( $kq['ghi'] ? ' · ' . implode( ' · ', $kq['ghi'] ) : '' ) );
	$order->save();
}, 15 );

/* ---------- Nạp bảng giá từ wiki (nút ở «Sản phẩm › Cài đặt tour trong ngày») ---------- */
function rooty_tnd_du_lieu_nap() {
	return json_decode( <<<'RTTNAP'
{"_ngay": "21/12/2026", "tour": {"514": {"tu_tuc": 50000, "khong_hdv": 500000, "khong_xe": true, "huy": "Hủy miễn phí trước 22h00 ngày trước ngày đi", "vat": "Đã gồm VAT 8%", "rieng_bat": true, "rieng_giam_pt": 10, "ve_ten": "", "ve_nl": "", "ve_te": "", "ve_tu_chon": false, "an_ten": "bữa trưa", "an_nl": 200000, "an_te": "", "an_rieng": "", "seawalker": true, "ma_ghep": "G4", "ma_rieng": "V4", "uu_dai": "Vé 1–4 giảm 100k/vé · Từ vé thứ 5 giảm 150k/vé", "rieng_min": 2, "rieng_giam": "tu10", "rieng_bac": [{"tu": 2, "den": 2, "nl": 3500000, "te": ""}, {"tu": 3, "den": 3, "nl": 2600000, "te": ""}, {"tu": 4, "den": 4, "nl": 2100000, "te": ""}, {"tu": 5, "den": 5, "nl": 1700000, "te": ""}, {"tu": 6, "den": 6, "nl": 1500000, "te": ""}, {"tu": 7, "den": 7, "nl": 1300000, "te": ""}, {"tu": 8, "den": 8, "nl": 1200000, "te": ""}, {"tu": 9, "den": 9, "nl": 1100000, "te": ""}, {"tu": 10, "den": 10, "nl": 1100000, "te": ""}, {"tu": 11, "den": 11, "nl": 990000, "te": ""}, {"tu": 12, "den": 12, "nl": 900000, "te": ""}, {"tu": 13, "den": 13, "nl": 900000, "te": ""}, {"tu": 14, "den": 14, "nl": 850000, "te": ""}, {"tu": 15, "den": 15, "nl": 850000, "te": ""}, {"tu": 16, "den": 16, "nl": 850000, "te": ""}, {"tu": 17, "den": 17, "nl": 800000, "te": ""}, {"tu": 18, "den": 18, "nl": 800000, "te": ""}, {"tu": 19, "den": 19, "nl": 750000, "te": ""}, {"tu": 20, "den": 20, "nl": 750000, "te": ""}, {"tu": 21, "den": 21, "nl": 750000, "te": ""}, {"tu": 22, "den": 22, "nl": 700000, "te": ""}, {"tu": 23, "den": 23, "nl": 700000, "te": ""}, {"tu": 24, "den": 0, "nl": 700000, "te": ""}], "don_mien_phi": false, "don": [{"ten": "Khu vực UBND xã Cửa Dương / Bến Tràm / Suối Đá Bàn", "muc": 200000, "bac": ""}, {"ten": "Bánh Xèo Đại Đức", "muc": 100000, "bac": ""}, {"ten": "Hàm Ninh (Cây Sao)", "muc": 200000, "bac": ""}, {"ten": "Sân bay", "muc": 0, "bac": ""}, {"ten": "Suối Đá Bàn", "muc": 0, "bac": ""}, {"ten": "Premier Village", "muc": 0, "bac": ""}, {"ten": "Khu vực Suối Đá", "muc": 0, "bac": ""}, {"ten": "Ông Lang", "muc": 0, "bac": ""}, {"ten": "Cửa Cạn", "muc": 0, "bac": ""}, {"ten": "Vũng Bầu → Vinpearl", "muc": 0, "bac": ""}], "don_rieng": [{"ten": "Ăn bún quậy", "x7": 0, "x16": 0, "x29": 0, "x34": 0, "x45": 0}, {"ten": "Bánh Xèo Đại Đức (điểm đón)", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Hàm Ninh (Cây Sao)", "x7": 150000, "x16": 200000, "x29": 350000, "x34": 350000, "x45": 500000}, {"ten": "Sân bay", "x7": 100000, "x16": 100000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Premier Village", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Bãi Sao / Chùa Hộ Quốc", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Ông Lang", "x7": 100000, "x16": 200000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Cửa Cạn", "x7": 200000, "x16": 300000, "x29": 500000, "x34": 500000, "x45": -1}, {"ten": "Vũng Bầu → Vinpearl", "x7": 300000, "x16": 400000, "x29": 900000, "x34": 900000, "x45": -1}, {"ten": "Khu vực UBND xã Cửa Dương / Bến Tràm / Suối Đá Bàn / Bến tàu", "x7": 100000, "x16": 200000, "x29": 400000, "x34": 400000, "x45": 600000}, {"ten": "Khu vực tuyến tránh", "x7": 0, "x16": 100000, "x29": 200000, "x34": 200000, "x45": 200000}], "hdv": [{"ten": "Tiếng Anh", "muc": 500000}, {"ten": "Tiếng Trung", "muc": 1000000}, {"ten": "Tiếng Hàn", "muc": 1200000}], "hanh_ly": 100000, "b2c": 100000}, "30393": {"tu_tuc": 50000, "khong_hdv": 500000, "khong_xe": true, "huy": "Hủy miễn phí trước 22h00 ngày trước ngày đi", "vat": "Đã gồm VAT 8%", "rieng_bat": true, "rieng_giam_pt": 10, "ve_ten": "Combo vé cáp treo Hòn Thơm 1 chiều + Buffet Mango", "ve_nl": 1070000, "ve_te": 800000, "ve_tu_chon": false, "an_ten": "", "an_nl": "", "an_te": "", "an_rieng": "", "seawalker": true, "ma_ghep": "G2", "ma_rieng": "V2", "uu_dai": "Vé 1–4 giảm 100k/vé · Từ vé thứ 5 giảm 150k/vé", "rieng_min": 2, "rieng_giam": "tu10", "rieng_bac": [{"tu": 2, "den": 2, "nl": 3500000, "te": ""}, {"tu": 3, "den": 3, "nl": 2500000, "te": ""}, {"tu": 4, "den": 4, "nl": 1800000, "te": ""}, {"tu": 5, "den": 5, "nl": 1500000, "te": ""}, {"tu": 6, "den": 6, "nl": 1200000, "te": ""}, {"tu": 7, "den": 7, "nl": 1100000, "te": ""}, {"tu": 8, "den": 8, "nl": 1050000, "te": ""}, {"tu": 9, "den": 9, "nl": 900000, "te": ""}, {"tu": 10, "den": 10, "nl": 900000, "te": ""}, {"tu": 11, "den": 11, "nl": 800000, "te": ""}, {"tu": 12, "den": 12, "nl": 800000, "te": ""}, {"tu": 13, "den": 13, "nl": 700000, "te": ""}, {"tu": 14, "den": 14, "nl": 700000, "te": ""}, {"tu": 15, "den": 15, "nl": 650000, "te": ""}, {"tu": 16, "den": 16, "nl": 650000, "te": ""}, {"tu": 17, "den": 17, "nl": 650000, "te": ""}, {"tu": 18, "den": 18, "nl": 550000, "te": ""}, {"tu": 19, "den": 19, "nl": 550000, "te": ""}, {"tu": 20, "den": 20, "nl": 550000, "te": ""}, {"tu": 21, "den": 21, "nl": 500000, "te": ""}, {"tu": 22, "den": 22, "nl": 500000, "te": ""}, {"tu": 23, "den": 23, "nl": 500000, "te": ""}, {"tu": 24, "den": 0, "nl": 450000, "te": ""}], "don_mien_phi": false, "don": [{"ten": "Khu vực UBND xã Cửa Dương / Bến Tràm / Suối Đá Bàn", "muc": 200000, "bac": ""}, {"ten": "Bánh Xèo Đại Đức", "muc": 100000, "bac": ""}, {"ten": "Hàm Ninh (Cây Sao)", "muc": 200000, "bac": ""}, {"ten": "Sân bay", "muc": 0, "bac": ""}, {"ten": "Suối Đá Bàn", "muc": 0, "bac": ""}, {"ten": "Premier Village", "muc": 0, "bac": ""}, {"ten": "Khu vực Suối Đá", "muc": 0, "bac": ""}, {"ten": "Ông Lang", "muc": 0, "bac": ""}, {"ten": "Cửa Cạn", "muc": 0, "bac": ""}, {"ten": "Vũng Bầu → Vinpearl", "muc": 0, "bac": ""}], "don_rieng": [{"ten": "Ăn bún quậy", "x7": 0, "x16": 0, "x29": 0, "x34": 0, "x45": 0}, {"ten": "Bánh Xèo Đại Đức (điểm đón)", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Hàm Ninh (Cây Sao)", "x7": 150000, "x16": 200000, "x29": 350000, "x34": 350000, "x45": 500000}, {"ten": "Sân bay", "x7": 100000, "x16": 100000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Premier Village", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Bãi Sao / Chùa Hộ Quốc", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Ông Lang", "x7": 100000, "x16": 200000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Cửa Cạn", "x7": 200000, "x16": 300000, "x29": 500000, "x34": 500000, "x45": -1}, {"ten": "Vũng Bầu → Vinpearl", "x7": 300000, "x16": 400000, "x29": 900000, "x34": 900000, "x45": -1}, {"ten": "Khu vực UBND xã Cửa Dương / Bến Tràm / Suối Đá Bàn / Bến tàu", "x7": 100000, "x16": 200000, "x29": 400000, "x34": 400000, "x45": 600000}, {"ten": "Khu vực tuyến tránh", "x7": 0, "x16": 100000, "x29": 200000, "x34": 200000, "x45": 200000}], "hdv": [{"ten": "Tiếng Anh", "muc": 500000}, {"ten": "Tiếng Trung", "muc": 1000000}, {"ten": "Tiếng Hàn", "muc": 1200000}], "hanh_ly": 100000, "b2c": 100000}, "64237": {"tu_tuc": 50000, "khong_hdv": 500000, "khong_xe": true, "huy": "Hủy miễn phí trước 22h00 ngày trước ngày đi", "vat": "Đã gồm VAT 8%", "rieng_bat": true, "rieng_giam_pt": 10, "ve_ten": "Vé Show Symphony of The Sea", "ve_nl": 700000, "ve_te": 700000, "ve_tu_chon": true, "an_ten": "bữa tối set menu", "an_nl": 240000, "an_te": "", "an_rieng": "", "seawalker": false, "ma_ghep": "GLAND5", "ma_rieng": "VLAND5", "uu_dai": "Giảm 50.000đ/vé", "rieng_min": 2, "rieng_giam": "luon", "rieng_bac": [{"tu": 2, "den": 2, "nl": 1900000, "te": ""}, {"tu": 3, "den": 3, "nl": 1500000, "te": ""}, {"tu": 4, "den": 5, "nl": 1200000, "te": ""}, {"tu": 6, "den": 7, "nl": 1100000, "te": ""}, {"tu": 8, "den": 9, "nl": 990000, "te": ""}, {"tu": 10, "den": 11, "nl": 890000, "te": ""}, {"tu": 12, "den": 13, "nl": 790000, "te": ""}, {"tu": 14, "den": 17, "nl": 690000, "te": ""}, {"tu": 18, "den": 20, "nl": 590000, "te": ""}, {"tu": 21, "den": 0, "nl": 0, "te": ""}], "don_mien_phi": true, "don": [], "don_rieng": [{"ten": "Ăn bún quậy", "x7": 0, "x16": 0, "x29": 0, "x34": 0, "x45": 0}, {"ten": "Bánh Xèo Đại Đức (điểm đón)", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Hàm Ninh (Cây Sao)", "x7": 150000, "x16": 200000, "x29": 350000, "x34": 350000, "x45": 500000}, {"ten": "Sân bay", "x7": 100000, "x16": 100000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Premier Village", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Bãi Sao / Chùa Hộ Quốc", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Ông Lang", "x7": 100000, "x16": 200000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Cửa Cạn", "x7": 200000, "x16": 300000, "x29": 500000, "x34": 500000, "x45": -1}, {"ten": "Vũng Bầu → Vinpearl", "x7": 300000, "x16": 400000, "x29": 900000, "x34": 900000, "x45": -1}, {"ten": "Khu vực UBND xã Cửa Dương / Bến Tràm / Suối Đá Bàn / Bến tàu", "x7": 100000, "x16": 200000, "x29": 400000, "x34": 400000, "x45": 600000}, {"ten": "Khu vực tuyến tránh", "x7": 0, "x16": 100000, "x29": 200000, "x34": 200000, "x45": 200000}], "hdv": [{"ten": "Tiếng Anh", "muc": 500000}, {"ten": "Tiếng Trung", "muc": 1000000}, {"ten": "Tiếng Hàn", "muc": 1200000}], "hanh_ly": 100000, "b2c": 0}, "12496": {"tu_tuc": 50000, "khong_hdv": 500000, "khong_xe": true, "huy": "Hủy miễn phí trước 22h00 ngày trước ngày đi", "vat": "Đã gồm VAT 8%", "rieng_bat": true, "rieng_giam_pt": 10, "ve_ten": "", "ve_nl": "", "ve_te": "", "ve_tu_chon": false, "an_ten": "bữa trưa", "an_nl": 225000, "an_te": "", "an_rieng": "", "seawalker": false, "ma_ghep": "GLAND_RV", "ma_rieng": "VLAND_RV", "uu_dai": "Giảm 50.000đ/vé", "rieng_min": 2, "rieng_giam": "luon", "rieng_bac": [{"tu": 2, "den": 2, "nl": 2600000, "te": ""}, {"tu": 3, "den": 3, "nl": 2100000, "te": ""}, {"tu": 4, "den": 4, "nl": 1600000, "te": ""}, {"tu": 5, "den": 5, "nl": 1400000, "te": ""}, {"tu": 6, "den": 6, "nl": 1300000, "te": ""}, {"tu": 7, "den": 9, "nl": 1200000, "te": ""}, {"tu": 10, "den": 12, "nl": 1090000, "te": ""}, {"tu": 13, "den": 14, "nl": 990000, "te": ""}, {"tu": 15, "den": 18, "nl": 890000, "te": ""}, {"tu": 19, "den": 24, "nl": 790000, "te": ""}, {"tu": 25, "den": 0, "nl": 750000, "te": ""}], "don_mien_phi": true, "don": [], "don_rieng": [{"ten": "Ăn bún quậy", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Bánh xèo Đại Đức", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Hàm Ninh (Cây Sao)", "x7": 150000, "x16": 200000, "x29": 350000, "x34": 350000, "x45": 500000}, {"ten": "Sân bay", "x7": 0, "x16": 0, "x29": 0, "x34": 0, "x45": 0}, {"ten": "Suối Đá Bàn", "x7": 200000, "x16": 200000, "x29": 400000, "x34": 400000, "x45": 600000}, {"ten": "Premier Village", "x7": 300000, "x16": 300000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Bãi Sao / Chùa Hộ Quốc", "x7": 300000, "x16": 400000, "x29": 400000, "x34": 400000, "x45": 500000}, {"ten": "Ông Lang", "x7": 0, "x16": 0, "x29": 0, "x34": 0, "x45": 0}, {"ten": "Cửa Cạn", "x7": 0, "x16": 0, "x29": 0, "x34": 0, "x45": -1}, {"ten": "Vũng Bầu → Vinpearl", "x7": 0, "x16": 0, "x29": 0, "x34": 0, "x45": -1}], "hdv": [{"ten": "Tiếng Anh", "muc": 500000}, {"ten": "Tiếng Trung", "muc": 1000000}, {"ten": "Tiếng Hàn", "muc": 1200000}], "hanh_ly": 100000, "b2c": 0}, "31893": {"tu_tuc": 0, "khong_hdv": 500000, "khong_xe": false, "huy": "Hủy miễn phí trước 22h00 ngày trước ngày đi", "vat": "Đã gồm VAT 8%", "rieng_bat": true, "rieng_giam_pt": 10, "ve_ten": "Vé VinWonders + Buffet 350K", "ve_nl": 1330000, "ve_te": 930000, "ve_tu_chon": false, "an_ten": "bữa trưa (đổi vé VinWonders không ăn)", "an_nl": 150000, "an_te": 0, "an_rieng": "", "seawalker": false, "ma_ghep": "GLAND_VIN", "ma_rieng": "VLAND_VIN", "uu_dai": "Giảm 50.000đ/vé", "rieng_min": 2, "rieng_giam": "luon", "rieng_bac": [{"tu": 2, "den": 2, "nl": 1650000, "te": 825000}, {"tu": 3, "den": 3, "nl": 1150000, "te": 575000}, {"tu": 4, "den": 4, "nl": 1050000, "te": 525000}, {"tu": 5, "den": 5, "nl": 950000, "te": 475000}, {"tu": 6, "den": 6, "nl": 840000, "te": 420000}, {"tu": 7, "den": 7, "nl": 740000, "te": 370000}, {"tu": 8, "den": 9, "nl": 640000, "te": 320000}, {"tu": 10, "den": 11, "nl": 550000, "te": 275000}, {"tu": 12, "den": 13, "nl": 500000, "te": 250000}, {"tu": 14, "den": 16, "nl": 450000, "te": 225000}, {"tu": 17, "den": 19, "nl": 400000, "te": 200000}, {"tu": 20, "den": 24, "nl": 350000, "te": 175000}, {"tu": 25, "den": 0, "nl": 300000, "te": 150000}], "don_mien_phi": false, "don": [{"ten": "Khu vực UBND xã Cửa Dương / Bến Tràm / Suối Đá Bàn", "muc": 200000, "bac": ""}, {"ten": "Bánh Xèo Đại Đức", "muc": 100000, "bac": ""}, {"ten": "Hàm Ninh (Cây Sao)", "muc": 200000, "bac": ""}, {"ten": "Sân bay", "muc": 0, "bac": ""}, {"ten": "Suối Đá Bàn", "muc": 0, "bac": ""}, {"ten": "Premier Village", "muc": 0, "bac": ""}, {"ten": "Khu vực Suối Đá", "muc": 0, "bac": ""}, {"ten": "Ông Lang", "muc": 0, "bac": ""}, {"ten": "Cửa Cạn", "muc": 0, "bac": ""}, {"ten": "Vũng Bầu → Vinpearl", "muc": 0, "bac": ""}], "don_rieng": [{"ten": "Ăn bún quậy", "x7": 0, "x16": 0, "x29": 0, "x34": 0, "x45": 0}, {"ten": "Bánh Xèo Đại Đức (điểm đón)", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Hàm Ninh (Cây Sao)", "x7": 150000, "x16": 200000, "x29": 350000, "x34": 350000, "x45": 500000}, {"ten": "Sân bay", "x7": 100000, "x16": 100000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Premier Village", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Bãi Sao / Chùa Hộ Quốc", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Ông Lang", "x7": 0, "x16": 0, "x29": 0, "x34": 0, "x45": 0}, {"ten": "Cửa Cạn", "x7": 0, "x16": 0, "x29": 0, "x34": 0, "x45": -1}, {"ten": "Vũng Bầu → Vinpearl", "x7": 0, "x16": 0, "x29": 0, "x34": 0, "x45": -1}, {"ten": "Khu vực UBND xã Cửa Dương / Bến Tràm / Suối Đá Bàn / Bến tàu", "x7": 100000, "x16": 200000, "x29": 400000, "x34": 400000, "x45": 600000}, {"ten": "Khu vực tuyến tránh", "x7": 0, "x16": 100000, "x29": 200000, "x34": 200000, "x45": 200000}], "hdv": [{"ten": "Tiếng Anh", "muc": 500000}, {"ten": "Tiếng Trung", "muc": 1000000}, {"ten": "Tiếng Hàn", "muc": 1200000}], "hanh_ly": 100000, "b2c": 0}, "85570": {"tu_tuc": 0, "khong_hdv": 500000, "khong_xe": false, "huy": "Hủy miễn phí trước 22h00 ngày trước ngày đi", "vat": "Đã gồm VAT 8%", "rieng_bat": true, "rieng_giam_pt": 10, "ve_ten": "Combo vé VinWonders & Safari 1 ngày + set menu / buffet 350K", "ve_nl": 1760000, "ve_te": 1210000, "ve_tu_chon": false, "an_ten": "bữa trưa (đổi vé combo không ăn)", "an_nl": 240000, "an_te": 101200, "an_rieng": "", "seawalker": false, "ma_ghep": "GLAND_VIN_SAF", "ma_rieng": "VLAND_VIN_SAF", "uu_dai": "Giảm 50.000đ/vé", "rieng_min": 2, "rieng_giam": "luon", "rieng_bac": [{"tu": 2, "den": 2, "nl": 1650000, "te": 825000}, {"tu": 3, "den": 3, "nl": 1150000, "te": 575000}, {"tu": 4, "den": 4, "nl": 1050000, "te": 525000}, {"tu": 5, "den": 5, "nl": 950000, "te": 475000}, {"tu": 6, "den": 6, "nl": 840000, "te": 420000}, {"tu": 7, "den": 7, "nl": 740000, "te": 370000}, {"tu": 8, "den": 9, "nl": 640000, "te": 320000}, {"tu": 10, "den": 11, "nl": 550000, "te": 275000}, {"tu": 12, "den": 13, "nl": 500000, "te": 250000}, {"tu": 14, "den": 16, "nl": 450000, "te": 225000}, {"tu": 17, "den": 19, "nl": 400000, "te": 200000}, {"tu": 20, "den": 24, "nl": 350000, "te": 175000}, {"tu": 25, "den": 0, "nl": 300000, "te": 150000}], "don_mien_phi": false, "don": [{"ten": "Khu vực UBND xã Cửa Dương / Bến Tràm / Suối Đá Bàn", "muc": 200000, "bac": ""}, {"ten": "Bánh Xèo Đại Đức", "muc": 100000, "bac": ""}, {"ten": "Hàm Ninh (Cây Sao)", "muc": 200000, "bac": ""}, {"ten": "Sân bay", "muc": 0, "bac": ""}, {"ten": "Suối Đá Bàn", "muc": 0, "bac": ""}, {"ten": "Premier Village", "muc": 0, "bac": ""}, {"ten": "Khu vực Suối Đá", "muc": 0, "bac": ""}, {"ten": "Ông Lang", "muc": 0, "bac": ""}, {"ten": "Cửa Cạn", "muc": 0, "bac": ""}, {"ten": "Vũng Bầu → Vinpearl", "muc": 0, "bac": ""}], "don_rieng": [{"ten": "Ăn bún quậy", "x7": 0, "x16": 0, "x29": 0, "x34": 0, "x45": 0}, {"ten": "Bánh Xèo Đại Đức (điểm đón)", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Hàm Ninh (Cây Sao)", "x7": 150000, "x16": 200000, "x29": 350000, "x34": 350000, "x45": 500000}, {"ten": "Sân bay", "x7": 100000, "x16": 100000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Premier Village", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Bãi Sao / Chùa Hộ Quốc", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Ông Lang", "x7": 0, "x16": 0, "x29": 0, "x34": 0, "x45": 0}, {"ten": "Cửa Cạn", "x7": 0, "x16": 0, "x29": 0, "x34": 0, "x45": -1}, {"ten": "Vũng Bầu → Vinpearl", "x7": 0, "x16": 0, "x29": 0, "x34": 0, "x45": -1}, {"ten": "Khu vực UBND xã Cửa Dương / Bến Tràm / Suối Đá Bàn / Bến tàu", "x7": 100000, "x16": 200000, "x29": 400000, "x34": 400000, "x45": 600000}, {"ten": "Khu vực tuyến tránh", "x7": 0, "x16": 100000, "x29": 200000, "x34": 200000, "x45": 200000}], "hdv": [{"ten": "Tiếng Anh", "muc": 500000}, {"ten": "Tiếng Trung", "muc": 1000000}, {"ten": "Tiếng Hàn", "muc": 1200000}], "hanh_ly": 100000, "b2c": 0}, "31814": {"tu_tuc": 50000, "khong_hdv": 500000, "khong_xe": true, "huy": "Hủy miễn phí trước 16h30 ngày trước ngày đi", "vat": "Đã gồm VAT 8%", "rieng_bat": true, "rieng_giam_pt": 10, "ve_ten": "Combo vé cáp treo Hòn Thơm 2 chiều + Buffet Mango", "ve_nl": 1150000, "ve_te": 900000, "ve_tu_chon": false, "an_ten": "", "an_nl": "", "an_te": "", "an_rieng": "", "seawalker": false, "ma_ghep": "G2CHONTHOM", "ma_rieng": "V2CHONTHOM", "uu_dai": "Vé 1–4 giảm 100k/vé · Từ vé thứ 5 giảm 150k/vé", "rieng_min": 2, "rieng_giam": "luon", "rieng_bac": [{"tu": 2, "den": 2, "nl": 1500000, "te": ""}, {"tu": 3, "den": 3, "nl": 990000, "te": ""}, {"tu": 4, "den": 4, "nl": 890000, "te": ""}, {"tu": 5, "den": 5, "nl": 790000, "te": ""}, {"tu": 6, "den": 6, "nl": 690000, "te": ""}, {"tu": 7, "den": 7, "nl": 590000, "te": ""}, {"tu": 8, "den": 8, "nl": 490000, "te": ""}, {"tu": 9, "den": 12, "nl": 390000, "te": ""}, {"tu": 13, "den": 17, "nl": 350000, "te": ""}, {"tu": 18, "den": 23, "nl": 290000, "te": ""}, {"tu": 24, "den": 0, "nl": 250000, "te": ""}], "don_mien_phi": false, "don": [{"ten": "Khu vực UBND xã Cửa Dương / Bến Tràm / Suối Đá Bàn", "muc": 200000, "bac": ""}, {"ten": "Bánh Xèo Đại Đức", "muc": 100000, "bac": ""}, {"ten": "Hàm Ninh (Cây Sao)", "muc": 200000, "bac": ""}, {"ten": "Sân bay", "muc": 0, "bac": ""}, {"ten": "Suối Đá Bàn", "muc": 200000, "bac": ""}, {"ten": "Premier Village", "muc": -1, "bac": ""}, {"ten": "Khu vực Suối Đá", "muc": 100000, "bac": ""}, {"ten": "Ông Lang", "muc": -1, "bac": ""}, {"ten": "Cửa Cạn", "muc": -1, "bac": ""}, {"ten": "Vũng Bầu → Vinpearl", "muc": -1, "bac": ""}], "don_rieng": [{"ten": "Ăn bún quậy", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Bánh Xèo Đại Đức", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Hàm Ninh (Cây Sao)", "x7": 150000, "x16": 200000, "x29": 350000, "x34": 350000, "x45": 500000}, {"ten": "Sân bay", "x7": 100000, "x16": 100000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Premier Village", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Bãi Sao / Chùa Hộ Quốc", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Ông Lang", "x7": 100000, "x16": 200000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Cửa Cạn", "x7": 200000, "x16": 300000, "x29": 500000, "x34": 500000, "x45": -1}, {"ten": "Vũng Bầu → Vinpearl", "x7": 300000, "x16": 400000, "x29": 900000, "x34": 900000, "x45": -1}, {"ten": "Khu vực UBND xã Cửa Dương / Bến Tràm / Suối Đá Bàn", "x7": 100000, "x16": 200000, "x29": 400000, "x34": 400000, "x45": 600000}, {"ten": "Khu vực tuyến tránh", "x7": 0, "x16": 100000, "x29": 200000, "x34": 200000, "x45": 200000}], "hdv": [{"ten": "Tiếng Anh", "muc": 500000}, {"ten": "Tiếng Trung", "muc": 1000000}, {"ten": "Tiếng Hàn", "muc": 1200000}], "hanh_ly": 100000, "b2c": 100000}, "79728": {"tu_tuc": 100000, "khong_hdv": 500000, "khong_xe": true, "huy": "Hủy miễn phí trước 22h00 ngày trước ngày đi", "vat": "Đã gồm VAT 8%", "rieng_bat": true, "rieng_giam_pt": 10, "ve_ten": "", "ve_nl": "", "ve_te": "", "ve_tu_chon": false, "an_ten": "bữa trưa", "an_nl": 80000, "an_te": "", "an_rieng": 200000, "seawalker": false, "ma_ghep": "GTAUGO", "ma_rieng": "VTAUGO", "uu_dai": "", "rieng_min": 4, "rieng_giam": "khong", "rieng_bac": [{"tu": 4, "den": 4, "nl": 1450000, "te": ""}, {"tu": 5, "den": 5, "nl": 1300000, "te": ""}, {"tu": 6, "den": 6, "nl": 1230000, "te": ""}, {"tu": 7, "den": 7, "nl": 980000, "te": ""}, {"tu": 8, "den": 8, "nl": 910000, "te": ""}, {"tu": 9, "den": 9, "nl": 850000, "te": ""}, {"tu": 10, "den": 10, "nl": 810000, "te": ""}, {"tu": 11, "den": 11, "nl": 770000, "te": ""}, {"tu": 12, "den": 12, "nl": 750000, "te": ""}, {"tu": 13, "den": 13, "nl": 720000, "te": ""}, {"tu": 14, "den": 14, "nl": 770000, "te": ""}, {"tu": 15, "den": 15, "nl": 740000, "te": ""}, {"tu": 16, "den": 16, "nl": 720000, "te": ""}, {"tu": 17, "den": 17, "nl": 700000, "te": ""}, {"tu": 18, "den": 18, "nl": 680000, "te": ""}, {"tu": 19, "den": 19, "nl": 670000, "te": ""}, {"tu": 20, "den": 20, "nl": 660000, "te": ""}, {"tu": 21, "den": 21, "nl": 650000, "te": ""}, {"tu": 22, "den": 22, "nl": 640000, "te": ""}, {"tu": 23, "den": 23, "nl": 630000, "te": ""}, {"tu": 24, "den": 24, "nl": 620000, "te": ""}, {"tu": 25, "den": 25, "nl": 620000, "te": ""}, {"tu": 26, "den": 26, "nl": 610000, "te": ""}, {"tu": 27, "den": 27, "nl": 610000, "te": ""}, {"tu": 28, "den": 28, "nl": 630000, "te": ""}, {"tu": 29, "den": 29, "nl": 620000, "te": ""}, {"tu": 30, "den": 30, "nl": 610000, "te": ""}, {"tu": 31, "den": 0, "nl": 600000, "te": ""}], "don_mien_phi": false, "don": [{"ten": "Bánh Xèo Đại Đức", "muc": 0, "bac": "1-2:100000,3-4:50000,5-7:40000,8-10:30000"}, {"ten": "Hàm Ninh (Cây Sao)", "muc": 0, "bac": "1-2:200000,3-4:150000,5-7:100000,8-10:50000"}, {"ten": "Sân bay", "muc": 0, "bac": "1-2:0,3-4:0,5-7:0,8-10:0"}, {"ten": "Suối Đá Bàn", "muc": -1, "bac": ""}, {"ten": "Premier Village", "muc": 0, "bac": "1-2:0,3-4:0,5-7:0,8-10:0"}, {"ten": "Khu vực Suối Đá", "muc": -1, "bac": ""}, {"ten": "Ông Lang", "muc": 0, "bac": "1-2:100000,3-4:70000,5-7:50000,8-10:20000"}, {"ten": "Cửa Cạn", "muc": 0, "bac": "1-2:150000,3-4:100000,5-7:50000,8-10:30000"}, {"ten": "Vũng Bầu → Vinpearl", "muc": 0, "bac": "1-2:200000,3-4:150000,5-7:100000,8-10:50000"}], "don_rieng": [{"ten": "Ăn bún quậy", "x7": 0, "x16": 0, "x29": 0, "x34": 0, "x45": 0}, {"ten": "Bánh Xèo Đại Đức (điểm đón)", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Hàm Ninh (Cây Sao)", "x7": 150000, "x16": 200000, "x29": 350000, "x34": 350000, "x45": 500000}, {"ten": "Sân bay", "x7": 100000, "x16": 100000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Premier Village", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Bãi Sao / Chùa Hộ Quốc", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Ông Lang", "x7": 100000, "x16": 200000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Cửa Cạn", "x7": 200000, "x16": 300000, "x29": 500000, "x34": 500000, "x45": -1}, {"ten": "Vũng Bầu → Vinpearl", "x7": 300000, "x16": 400000, "x29": 900000, "x34": 900000, "x45": -1}, {"ten": "Khu vực UBND xã Cửa Dương / Bến Tràm / Suối Đá Bàn / Bến tàu", "x7": 100000, "x16": 200000, "x29": 400000, "x34": 400000, "x45": 600000}, {"ten": "Khu vực tuyến tránh", "x7": 0, "x16": 100000, "x29": 200000, "x34": 200000, "x45": 200000}], "hdv": [{"ten": "Tiếng Anh", "muc": 500000}, {"ten": "Tiếng Trung", "muc": 1000000}, {"ten": "Tiếng Hàn", "muc": 1200000}], "hanh_ly": 100000, "b2c": 0}, "509": {"tu_tuc": 50000, "khong_hdv": 500000, "khong_xe": true, "huy": "Hủy miễn phí trước 22h00 ngày trước ngày đi", "vat": "Đã gồm VAT 8%", "rieng_bat": true, "rieng_giam_pt": 10, "ve_ten": "", "ve_nl": "", "ve_te": "", "ve_tu_chon": false, "an_ten": "bữa trưa", "an_nl": 140000, "an_te": "", "an_rieng": "", "seawalker": false, "ma_ghep": "GLAND1", "ma_rieng": "VLAND1", "uu_dai": "Giảm 50.000đ/vé", "rieng_min": 2, "rieng_giam": "luon", "rieng_bac": [{"tu": 2, "den": 2, "nl": 1900000, "te": ""}, {"tu": 3, "den": 3, "nl": 1500000, "te": ""}, {"tu": 4, "den": 4, "nl": 1200000, "te": ""}, {"tu": 5, "den": 5, "nl": 1100000, "te": ""}, {"tu": 6, "den": 7, "nl": 990000, "te": ""}, {"tu": 8, "den": 9, "nl": 890000, "te": ""}, {"tu": 10, "den": 11, "nl": 790000, "te": ""}, {"tu": 12, "den": 13, "nl": 690000, "te": ""}, {"tu": 14, "den": 20, "nl": 590000, "te": ""}, {"tu": 21, "den": 0, "nl": 550000, "te": ""}], "don_mien_phi": false, "don": [{"ten": "Khu vực UBND xã Cửa Dương / Bến Tràm / Suối Đá Bàn", "muc": 200000, "bac": ""}, {"ten": "Bánh Xèo Đại Đức", "muc": 100000, "bac": ""}, {"ten": "Hàm Ninh (Cây Sao)", "muc": 200000, "bac": ""}, {"ten": "Sân bay", "muc": 0, "bac": ""}, {"ten": "Suối Đá Bàn", "muc": 0, "bac": ""}, {"ten": "Khu vực Suối Đá", "muc": 0, "bac": ""}, {"ten": "Ông Lang", "muc": 0, "bac": ""}, {"ten": "Cửa Cạn", "muc": 0, "bac": ""}, {"ten": "Vũng Bầu → Vinpearl", "muc": 0, "bac": ""}], "don_rieng": [{"ten": "Ăn bún quậy", "x7": 0, "x16": 0, "x29": 0, "x34": 0, "x45": 0}, {"ten": "Bánh Xèo Đại Đức (điểm đón)", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Hàm Ninh (Cây Sao)", "x7": 150000, "x16": 200000, "x29": 350000, "x34": 350000, "x45": 500000}, {"ten": "Sân bay", "x7": 100000, "x16": 100000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Premier Village", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Bãi Sao / Chùa Hộ Quốc", "x7": 100000, "x16": 150000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Ông Lang", "x7": 100000, "x16": 200000, "x29": 300000, "x34": 300000, "x45": 500000}, {"ten": "Cửa Cạn", "x7": 200000, "x16": 300000, "x29": 500000, "x34": 500000, "x45": -1}, {"ten": "Vũng Bầu → Vinpearl", "x7": 300000, "x16": 400000, "x29": 900000, "x34": 900000, "x45": -1}, {"ten": "Khu vực UBND xã Cửa Dương / Bến Tràm / Suối Đá Bàn / Bến tàu", "x7": 100000, "x16": 200000, "x29": 400000, "x34": 400000, "x45": 600000}, {"ten": "Khu vực tuyến tránh", "x7": 0, "x16": 100000, "x29": 200000, "x34": 200000, "x45": 200000}], "hdv": [{"ten": "Tiếng Anh", "muc": 500000}, {"ten": "Tiếng Trung", "muc": 1000000}, {"ten": "Tiếng Hàn", "muc": 1200000}], "hanh_ly": 100000, "b2c": 0}}, "xe": [{"cho": 7, "den": 6, "giam": 700000}, {"cho": 16, "den": 14, "giam": 1000000}, {"cho": 29, "den": 26, "giam": 1200000}, {"cho": 34, "den": 31, "giam": 1500000}, {"cho": 45, "den": 999, "giam": 2200000}], "vung": [{"ten": "Trung tâm Dương Đông – đến khu 67ha (nháp)", "khop": "", "mien_phi": 1, "poly": "[[10.243, 103.945], [10.243, 103.975], [10.215, 103.982], [10.186, 103.981], [10.178, 103.97], [10.178, 103.955], [10.2, 103.948], [10.225, 103.94]]"}, {"ten": "Sân bay Phú Quốc (nháp)", "khop": "Sân bay", "mien_phi": 0, "poly": "[[10.186, 103.981], [10.186, 104.005], [10.158, 104.005], [10.158, 103.975], [10.178, 103.97]]"}, {"ten": "Ông Lang – 67ha đến Ocean Bay / Mango Bay (nháp)", "khop": "Ông Lang", "mien_phi": 0, "poly": "[[10.243, 103.935], [10.243, 103.962], [10.265, 103.962], [10.265, 103.92], [10.25, 103.92]]"}, {"ten": "Cửa Cạn – Movenpick đến Fusion (nháp)", "khop": "Cửa Cạn", "mien_phi": 0, "poly": "[[10.286, 103.9], [10.286, 103.962], [10.312, 103.962], [10.312, 103.872], [10.298, 103.872]]"}, {"ten": "Vũng Bầu → Vinpearl / Gành Dầu – sau Fusion (nháp)", "khop": "Vinpearl;Vũng Bầu", "mien_phi": 0, "poly": "[[10.298, 103.872], [10.312, 103.872], [10.312, 103.94], [10.41, 103.94], [10.41, 103.82], [10.3, 103.82]]"}, {"ten": "Cửa Dương / Bến Tràm / Suối Đá Bàn / Nguyễn Trung Trực nối dài (nháp)", "khop": "Cửa Dương;Bến Tràm", "mien_phi": 0, "poly": "[[10.243, 103.962], [10.243, 103.975], [10.215, 103.982], [10.2, 103.99], [10.2, 104.042], [10.28, 104.042], [10.28, 103.962]]"}, {"ten": "Bánh Xèo Đại Đức – Hàm Ninh (nháp)", "khop": "Đại Đức", "mien_phi": 0, "poly": "[[10.19, 104.005], [10.19, 104.035], [10.16, 104.035], [10.16, 104.005]]"}, {"ten": "Hàm Ninh (Cây Sao) – bờ Đông (nháp)", "khop": "Hàm Ninh", "mien_phi": 0, "poly": "[[10.19, 104.035], [10.2, 104.042], [10.3, 104.042], [10.3, 104.095], [10.16, 104.095], [10.16, 104.035]]"}, {"ten": "Bãi Sao / Chùa Hộ Quốc (nháp)", "khop": "Bãi Sao", "mien_phi": 0, "poly": "[[10.125, 104.0], [10.125, 104.075], [10.035, 104.075], [10.035, 104.0]]"}, {"ten": "Premier Village / Mũi Ông Đội (nháp)", "khop": "Premier", "mien_phi": 0, "poly": "[[10.025, 104.03], [10.025, 104.065], [9.995, 104.065], [9.995, 104.03]]"}], "seawalker": [{"nhom": "Lặn biển (giá / khách, giá người lớn)", "ten": "Lặn bình khí 3–4 m", "mo_ta": "Có media · 20 phút", "gia": 2100000, "dv": "khách"}, {"nhom": "Lặn biển (giá / khách, giá người lớn)", "ten": "Lặn bình khí 5–7 m", "mo_ta": "Có media · 20 phút", "gia": 2500000, "dv": "khách"}, {"nhom": "Lặn biển (giá / khách, giá người lớn)", "ten": "Đi bộ dưới biển · mũ VIP", "mo_ta": "Có media · 20 phút", "gia": 1950000, "dv": "khách"}, {"nhom": "Lặn biển (giá / khách, giá người lớn)", "ten": "Đi bộ dưới biển · mũ tiêu chuẩn", "mo_ta": "Có media · 15 phút", "gia": 1550000, "dv": "khách"}, {"nhom": "Lặn biển (giá / khách, giá người lớn)", "ten": "Đi bộ dưới biển · mũ trải nghiệm", "mo_ta": "Không gồm media · 10 phút", "gia": 1250000, "dv": "khách"}, {"nhom": "Thể thao biển (giá / lượt)", "ten": "Dù bay 2 người", "mo_ta": "", "gia": 1400000, "dv": "lượt"}, {"nhom": "Thể thao biển (giá / lượt)", "ten": "Dù bay 1 người", "mo_ta": "", "gia": 900000, "dv": "lượt"}, {"nhom": "Thể thao biển (giá / lượt)", "ten": "Phao bay", "mo_ta": "", "gia": 1400000, "dv": "lượt"}, {"nhom": "Thể thao biển (giá / lượt)", "ten": "Phao chuối 8 người", "mo_ta": "", "gia": 1900000, "dv": "lượt"}, {"nhom": "Thể thao biển (giá / lượt)", "ten": "Phao chuối 5 người", "mo_ta": "", "gia": 1200000, "dv": "lượt"}, {"nhom": "Thể thao biển (giá / lượt)", "ten": "Sofa bay", "mo_ta": "", "gia": 900000, "dv": "lượt"}, {"nhom": "Thể thao biển (giá / lượt)", "ten": "Mô tô nước", "mo_ta": "", "gia": 800000, "dv": "lượt"}, {"nhom": "Thể thao biển (giá / lượt)", "ten": "Flycam", "mo_ta": "", "gia": 500000, "dv": "lượt"}]}
RTTNAP
	, true );
}

add_action( 'admin_notices', function () {
	$sc = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $sc || false === strpos( (string) $sc->id, 'rooty-tnd-cai-dat' ) || ! current_user_can( 'manage_woocommerce' ) ) {
		return;
	}
	$nap = rooty_tnd_du_lieu_nap();
	echo '<div class="notice notice-info"><p><strong>Nạp bảng giá từ wiki</strong> (giá bán 02.1–02.8 + 04.3, đọc ' . esc_html( $nap['_ngay'] ?? '' ) . ') vào khung «Bảng giá đặt tour» của ' . count( $nap['tour'] ?? array() ) . ' tour, kèm loại xe và Seawalker ở trang này. Chỉ ghi ô đang trống, trừ khi chọn ghi đè.</p>'
		. '<form method="post"><input type="hidden" name="rooty_tnd_nap" value="1">' . wp_nonce_field( 'rooty_tnd_nap', '_rtnap', true, false )
		. '<label><input type="checkbox" name="ghi_de" value="1"> Ghi đè số đang có</label> <button class="button button-primary">Nạp bảng giá</button></form></div>';
	if ( isset( $_GET['rooty_tnd_da_nap'] ) ) {
		echo '<div class="notice notice-success"><p>Đã nạp bảng giá cho ' . (int) $_GET['rooty_tnd_da_nap'] . ' tour.</p></div>';
	}
} );

add_action( 'admin_init', function () {
	if ( empty( $_POST['rooty_tnd_nap'] ) || ! current_user_can( 'manage_woocommerce' ) || ! check_admin_referer( 'rooty_tnd_nap', '_rtnap' ) || ! function_exists( 'update_field' ) ) {
		return;
	}
	$nap = rooty_tnd_du_lieu_nap();
	$de  = ! empty( $_POST['ghi_de'] );
	$rep = function ( $ten, $rows, $cols ) {
		$out = array();
		foreach ( (array) $rows as $r ) {
			$x = array();
			foreach ( $cols as $c ) {
				$x[ 'field_rtbt_' . $ten . '_' . $c ] = $r[ $c ] ?? '';
			}
			$out[] = $x;
		}
		return $out;
	};
	$n = 0;
	foreach ( (array) ( $nap['tour'] ?? array() ) as $pid => $t ) {
		$pid = (int) $pid;
		if ( 'product' !== get_post_type( $pid ) ) {
			continue;
		}
		$ghi = function ( $k, $v ) use ( $pid, $de ) {
			$cu = get_field( 'rt_bt_' . $k, $pid, false );
			if ( $de || null === $cu || '' === $cu || array() === $cu || false === $cu ) {
				update_field( 'field_rtbt_' . $k, $v, $pid );
			}
		};
		foreach ( array( 'ma_ghep', 'ma_rieng', 'vat', 'uu_dai', 'huy', 'b2c', 'rieng_min', 'rieng_giam', 'rieng_giam_pt', 've_ten', 've_nl', 've_te', 'tu_tuc', 'hanh_ly', 'an_ten', 'an_nl', 'an_te', 'an_rieng', 'khong_hdv' ) as $k ) {
			if ( isset( $t[ $k ] ) && '' !== $t[ $k ] ) {
				$ghi( $k, $t[ $k ] );
			}
		}
		foreach ( array( 'rieng_bat', 've_tu_chon', 'don_mien_phi', 'khong_xe', 'seawalker' ) as $k ) {
			if ( isset( $t[ $k ] ) && ( $de || ! get_field( 'rt_bt_' . $k, $pid, false ) ) ) {
				update_field( 'field_rtbt_' . $k, $t[ $k ] ? 1 : 0, $pid );
			}
		}
		$ghi( 'rieng_bac', $rep( 'rieng_bac', $t['rieng_bac'] ?? array(), array( 'tu', 'den', 'nl', 'te' ) ) );
		$ghi( 'don', $rep( 'don', $t['don'] ?? array(), array( 'ten', 'muc', 'bac' ) ) );
		$ghi( 'don_rieng', $rep( 'don_rieng', $t['don_rieng'] ?? array(), array( 'ten', 'x7', 'x16', 'x29', 'x34', 'x45' ) ) );
		$ghi( 'hdv', $rep( 'hdv', $t['hdv'] ?? array(), array( 'ten', 'muc' ) ) );
		$n++;
	}
	foreach ( array( 'xe' => array( 'cho', 'den', 'giam' ), 'seawalker' => array( 'nhom', 'ten', 'mo_ta', 'gia', 'dv', 'goc' ), 'vung' => array( 'ten', 'khop', 'mien_phi', 'poly' ) ) as $k => $cols ) {
		if ( ! empty( $nap[ $k ] ) && ( $de || ! get_field( 'rt_tnd_' . $k, 'option', false ) ) ) {
			$rows = array();
			foreach ( $nap[ $k ] as $r ) {
				$x = array();
				foreach ( $cols as $c ) {
					$x[ 'field_rttnd_' . $k . '_' . $c ] = $r[ $c ] ?? '';
				}
				$rows[] = $x;
			}
			update_field( 'field_rttnd_' . $k, $rows, 'option' );
		}
	}
	wp_safe_redirect( add_query_arg( 'rooty_tnd_da_nap', $n, wp_get_referer() ?: admin_url( 'edit.php?post_type=product&page=rooty-tnd-cai-dat' ) ) );
	exit;
} );

/* Trang tour giao diện theme (khách đang thấy): ô giá gạch = giá bán đang hiện (đã theo «Giá theo ngày đi») + ưu đãi B2C của tour ghép.
   Trước đây ô gạch lấy cứng giá cũ (vd 800.000) nên từ 02/01/2027 hiện «gạch 800.000 · bán 800.000». */
add_action( 'wp_footer', function () {
	if ( ! is_singular( 'product' ) || ( isset( $_GET['giao_dien'] ) && 'moi' === $_GET['giao_dien'] ) ) {
		return;
	}
	$id  = get_queried_object_id();
	if ( rooty_tnd_hien_moi( $id ) ) { // trang đang hiện giao diện mới
		return;
	}
	$cfg = rooty_tnd_la( $id ) ? rooty_tnd_cfg( $id ) : null;
	if ( ! $cfg || ! $cfg['b2c'] ) {
		return;
	}
	?>
<script>
(function () {
	var B2C = <?php echo (int) $cfg['b2c']; ?>, DEN = <?php echo wp_json_encode( $cfg['b2c_den'] ); ?>;
	var ngayDi = function () {
		var v = (document.querySelector('.m-date-start') || {}).value || '', x;
		if ((x = v.match(/^(\d{4})\/(\d{2})\/(\d{2})$/))) return x[1] + '-' + x[2] + '-' + x[3];
		return (x = v.match(/^(\d{2})\/(\d{2})\/(\d{4})$/)) ? x[3] + '-' + x[2] + '-' + x[1] : '';
	};
	var hop = document.querySelector('.m-tour-class');
	if (!hop) return;
	var ghep = /gh[eé]p|join|shared|group|단체|조인|拼团|сборн|группов|混載/i;
	var dang = false;
	var sua = function () {
		if (dang) return;
		dang = true;
		var t = hop.querySelector('.spc-item.active .m-tour') || hop.querySelector('.m-tour');
		var old = hop.querySelector('.price-gr .price.old');
		var gia = t ? Number(t.getAttribute('data-price')) || 0 : 0;
		var nd = ngayDi(), so = function (s) { return Number((document.querySelector(s) || {}).value) || 0; };
		if (old && DEN && nd && nd > DEN) { // ngày đi sau mốc ưu đãi B2C: bán giá niêm yết, không gạch giá
			if (old.style.display !== 'none') old.style.display = 'none';
		} else if (old && t && gia > 0 && ghep.test(t.textContent)) {
			if (old.style.display === 'none') old.style.display = '';
			// ô gạch là TỔNG tiền như ô giá bán: (giá + B2C) × người lớn + (giá TE + B2C/2) × trẻ em + phụ thu
			var nl = so('.m-quantity-people') || 1, te = so('.m-quantity-child'), gte = Number(t.getAttribute('data-price-child')) || 0;
			var tong = nl * (gia + B2C) + (gte ? te * (gte + B2C / 2) : 0) + (Number(t.getAttribute('data-price-surcharge')) || 0);
			var cur = hop.getAttribute('data-currency') || 'đ', chu = cur + ' ' + tong.toLocaleString('en-US');
			if (old.textContent !== chu) old.textContent = chu; // chỉ ghi khi khác, tránh tự kích hoạt lại
		}
		dang = false;
	};
	// theme ghi lại ô gạch (chữ + style) mỗi lần đổi số khách → theo dõi cả chữ và style; ghi chỉ khi khác nên không lặp vô hạn
	new MutationObserver(function () { setTimeout(sua, 0); }).observe(hop, { subtree: true, childList: true, characterData: true, attributes: true, attributeFilter: ['data-price', 'class', 'style'] });
	hop.addEventListener('click', function () { setTimeout(sua, 50); });
	hop.addEventListener('change', function () { setTimeout(sua, 50); });
	document.addEventListener('change', function (e) { if (e.target && e.target.classList && e.target.classList.contains('m-date-start')) setTimeout(sua, 50); }, true);
	sua();
})();
</script>
	<?php
}, 120 );

/* «Sản phẩm › Cài đặt tour trong ngày»: bản đồ vẽ / sửa vùng đón. Mỗi vùng gắn với một dòng của bảng «Vùng đón»;
   kéo đỉnh / vẽ lại → toạ độ ghi vào ô JSON của dòng đó, bấm «Update» để lưu. */
add_action( 'admin_footer', function () {
	if ( ! function_exists( 'get_current_screen' ) || ! get_current_screen() || false === strpos( (string) get_current_screen()->id, 'rooty-tnd-cai-dat' ) ) {
		return;
	}
	?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<link rel="stylesheet" href="https://unpkg.com/@geoman-io/leaflet-geoman-free@2.17.0/dist/leaflet-geoman.css">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/@geoman-io/leaflet-geoman-free@2.17.0/dist/leaflet-geoman.js"></script>
<script>
(function () {
	var f = document.querySelector('[data-key="field_rttnd_vung"]');
	if (!f || !window.L) return;
	var hop = document.createElement('div');
	hop.innerHTML = '<p style="margin:8px 0;font-weight:600">Bản đồ vùng đón · bấm «Vẽ» ở một dòng để vẽ lại vùng của dòng đó; kéo đỉnh để sửa. Xong bấm «Update».</p><div id="rtt-vung-map" style="height:460px;border:1px solid #ccd0d4;border-radius:6px"></div>';
	f.querySelector('.acf-input').prepend(hop);
	var map = L.map('rtt-vung-map').setView([10.2, 103.97], 11);
	L.tileLayer('https://{s}.tile.openstreetmap.fr/osmfr/{z}/{x}/{y}.png', { subdomains: 'abc', maxZoom: 19, attribution: '© OpenStreetMap contributors · OSM France' }).addTo(map);
	var mau = ['#0d9488', '#d97706', '#2563eb', '#dc2626', '#7c3aed', '#16a34a', '#db2777', '#0891b2', '#ca8a04', '#4b5563'];
	var lop = new Map(), dangVe = null;
	var o = function (row) { return row.querySelector('[name$="[field_rttnd_vung_poly]"]'); };
	var ten = function (row) { return (row.querySelector('[name$="[field_rttnd_vung_ten]"]') || {}).value || ''; };
	var ghi = function (row, layer) { o(row).value = JSON.stringify(layer.getLatLngs()[0].map(function (p) { return [+p.lat.toFixed(6), +p.lng.toFixed(6)]; })); };
	var gan = function (row, layer, k) {
		layer.setStyle({ color: mau[k % mau.length], weight: 2, fillOpacity: .18 });
		layer.bindTooltip(ten(row), { sticky: true });
		layer.on('pm:edit pm:dragend', function () { ghi(row, layer); });
		lop.set(row, layer);
	};
	var ve = function () {
		Array.prototype.forEach.call(f.querySelectorAll('.acf-row:not(.acf-clone)'), function (row, k) {
			if (!row.querySelector('.rtt-ve')) {
				var b = document.createElement('button');
				b.type = 'button'; b.className = 'button rtt-ve'; b.textContent = 'Vẽ'; b.style.marginTop = '4px';
				b.addEventListener('click', function () { dangVe = row; map.pm.enableDraw('Polygon'); });
				o(row).after(b);
			}
			if (lop.has(row)) return;
			try {
				var p = JSON.parse(o(row).value || '[]');
				if (p.length >= 3) { var l = L.polygon(p).addTo(map); l.pm.enable({ allowSelfIntersection: false }); gan(row, l, k); }
			} catch (e) {}
		});
	};
	map.on('pm:create', function (e) {
		if (!dangVe) { map.removeLayer(e.layer); return; }
		var cu = lop.get(dangVe);
		if (cu) map.removeLayer(cu);
		e.layer.pm.enable({ allowSelfIntersection: false });
		gan(dangVe, e.layer, Array.prototype.indexOf.call(f.querySelectorAll('.acf-row:not(.acf-clone)'), dangVe));
		ghi(dangVe, e.layer);
		dangVe = null;
	});
	ve();
	if (window.acf) acf.addAction('append', function () { setTimeout(ve, 50); });
})();
</script>
	<?php
} );

/* ---------- Phụ thu lễ Tết hàng loạt cho tour trong ngày (chị Hân 21/12/2026: «để chung vào trang phụ thu của vé») ----------
   Trang «Sản phẩm › Phụ thu lễ Tết (vé + tour)» nằm ở snippet vé #87825, chỉ gọi các chỗ nối dưới đây; phần tour nằm ở đây.
   Tour ghép: ghi dòng «Giá theo ngày đi» (đứng đầu nên được ưu tiên) → giao diện cũ, giao diện mới và máy chủ cùng đọc.
   Tour riêng (giá theo số khách): ghi dòng «Giá theo ngày» kiểu % / cộng tiền, áp cho tour riêng. Gỡ đợt xoá đúng các dòng đó. */
function rooty_tnd_ptl_tour() {
	$out = array();
	foreach ( get_posts( array( 'post_type' => 'product', 'post_status' => 'publish', 'posts_per_page' => 100, 'suppress_filters' => false, 'lang' => 'vi',
		'tax_query' => array( array( 'taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => 'tour-trong-ngay' ) ) ) ) as $p ) {
		if ( rooty_tnd_vi( $p->ID ) === (int) $p->ID && rooty_tnd_goi( $p->ID ) ) {
			$out[ $p->ID ] = html_entity_decode( get_the_title( $p ), ENT_QUOTES, 'UTF-8' );
		}
	}
	return $out;
}

function rooty_tnd_ptl_chon_id( $v ) {
	return is_array( $v ) ? array_values( array_intersect( array_map( 'intval', (array) ( $v['tour'] ?? array() ) ), array_keys( rooty_tnd_ptl_tour() ) ) ) : array();
}

/** Dòng do trang phụ thu tạo: ghi chú kết thúc bằng «+20%» / «-10%» / «… đ/khách». */
function rooty_tnd_ptl_la_dot( $ghi ) {
	return (bool) preg_match( '/[+-]\d+%$|đ\/khách$/u', (string) $ghi );
}

add_action( 'rooty_ptl_chon', function ( $v ) {
	$chon = rooty_tnd_ptl_chon_id( $v );
	echo '<p style="margin:14px 0 4px"><b>Tour trong ngày</b> <label style="margin-left:10px"><input type="checkbox" class="rtptl-all-tour"> Chọn tất cả tour</label></p>';
	foreach ( rooty_tnd_ptl_tour() as $id => $ten ) {
		echo '<label class="rtptl-ve rtptl-tour"><input type="checkbox" name="tour[]" value="' . (int) $id . '"' . checked( in_array( $id, $chon, true ), true, false ) . '> ' . esc_html( $ten ) . '</label>';
	}
	echo '<p class="description">Tour ghép: giá ghi vào «Giá theo ngày đi» của tour (giao diện cũ và mới cùng dùng). Tour riêng: ghi vào «Giá tour riêng theo ngày» (tab Tour riêng) kiểu % / cộng tiền.</p>';
	echo "<script>(function(){var a=document.querySelector('.rtptl-all-tour');if(a)a.addEventListener('change',function(){var c=this.checked;document.querySelectorAll('.rtptl-tour input').forEach(function(i){i.checked=c;});});})();</script>";
} );

add_filter( 'rooty_ptl_ds_tour', function ( $ds ) {
	return $ds + rooty_tnd_ptl_tour();
} );

add_filter( 'rooty_ptl_co_chon', function ( $co, $v ) {
	return $co || (bool) rooty_tnd_ptl_chon_id( $v );
}, 10, 2 );

add_filter( 'rooty_ptl_bang', function ( $kq, $lam, $f, $ghi, $v ) {
	$ds   = rooty_tnd_ptl_tour();
	$tien = function ( $n ) {
		return $n ? number_format( (int) $n, 0, ',', '.' ) : '—';
	};
	$tu8  = str_replace( '-', '', $f['tu'] );
	$den8 = str_replace( '-', '', $f['den'] );
	$nhan = ( $f['muc'] > 0 ? '+' : '' ) . ( 'pt' === $f['kieu'] ? $f['muc'] . '%' : number_format( $f['muc'], 0, ',', '.' ) . ' đ/khách' );
	foreach ( rooty_tnd_ptl_chon_id( $v ) as $pid ) {
		$cfg  = rooty_tnd_cfg( $pid );
		$gnd  = get_field( 'field_rtgnd', $pid, false );
		$gnd  = is_array( $gnd ) ? array_values( $gnd ) : array();
		$moi  = array();
		$dem  = 0;
		foreach ( rooty_tnd_goi( $pid ) as $g ) {
			if ( ! rooty_tnd_la_ghep( $g['ten'] ) ) {
				if ( ! $cfg || ! $cfg['rieng_bat'] ) {
					continue;
				}
				$dem++;
				$kq['html'] .= '<tr><td>' . esc_html( $ds[ $pid ] ) . '</td><td>' . esc_html( $g['ten'] ) . '</td><td colspan="2">giá theo số khách → <b>' . esc_html( $nhan ) . '</b></td><td>—</td></tr>';
				if ( 'ap' === $lam ) {
					$gn   = get_field( 'field_rtbt_gia_ngay', $pid, false );
					$gn   = is_array( $gn ) ? array_values( $gn ) : array();
					$dong = array( 'field_rtbt_gia_ngay_tu' => $tu8, 'field_rtbt_gia_ngay_den' => $den8, 'field_rtbt_gia_ngay_kieu' => 'pt' === $f['kieu'] ? 'pt' : 'cong',
						'field_rtbt_gia_ngay_nl' => $f['muc'], 'field_rtbt_gia_ngay_te' => 'pt' === $f['kieu'] ? '' : $f['muc'], 'field_rtbt_gia_ngay_ghi' => $ghi );
					update_field( 'field_rtbt_gia_ngay', array_merge( array( $dong ), $gn ), $pid );
				}
				continue;
			}
			// giá thường từng ngày (dòng «Giá theo ngày đi» trên cùng khớp ngày, bỏ qua các đợt phụ thu cũ; ô trống = giá gói);
			// đợt kéo qua mốc đổi giá (vd Noel 24/12/2026 → 05/01/2027 qua giá mới 02/01/2027) → chia thành từng đoạn theo giá thường
			$goc  = function ( $ngay ) use ( $g ) {
				foreach ( $g['lich'] as $l ) {
					if ( ! rooty_tnd_ptl_la_dot( $l['ghi'] ) && $ngay >= $l['tu'] && $ngay <= ( $l['den'] ?: '9999-12-31' ) ) {
						return array( $l['nl'] ?: $g['nl'], $l['te'] ?: $g['te'] );
					}
				}
				return array( $g['nl'], $g['te'] );
			};
			$doan = array();
			for ( $d = $f['tu']; $d <= $f['den']; $d = ( new DateTime( $d ) )->modify( '+1 day' )->format( 'Y-m-d' ) ) {
				$b = $goc( $d );
				$n = count( $doan );
				if ( $n && $doan[ $n - 1 ]['b'] === $b ) {
					$doan[ $n - 1 ]['den'] = $d;
				} else {
					$doan[] = array( 'tu' => $d, 'den' => $d, 'b' => $b );
				}
			}
			foreach ( $g['lich'] as $l ) {
				if ( rooty_tnd_ptl_la_dot( $l['ghi'] ) && $l['ghi'] !== $ghi && $l['tu'] <= $f['den'] && $f['tu'] <= ( $l['den'] ?: '9999-12-31' ) ) { // trùng một đợt phụ thu khác
					$kq['trung'][ $ds[ $pid ] ] = true;
				}
			}
			foreach ( $doan as $o ) {
				$nl = rooty_ptl_tinh( $o['b'][0], $f['kieu'], $f['muc'] );
				$te = rooty_ptl_tinh( $o['b'][1], $f['kieu'], $f['muc'] );
				$ky = count( $doan ) > 1 ? ' (' . wp_date( 'd/m', strtotime( $o['tu'] . ' 12:00' ) ) . '–' . wp_date( 'd/m/Y', strtotime( $o['den'] . ' 12:00' ) ) . ')' : '';
				$kq['html'] .= '<tr><td>' . esc_html( $ds[ $pid ] ) . '</td><td>' . esc_html( $g['ten'] . $ky ) . '</td><td>' . $tien( $o['b'][0] ) . ' → <b>' . $tien( $nl ) . '</b></td><td>' . $tien( $o['b'][1] ) . ' → <b>' . $tien( $te ) . '</b></td><td>—</td></tr>';
				$moi[] = array( 'field_rtgnd_goi' => $g['ten'], 'field_rtgnd_tu' => str_replace( '-', '', $o['tu'] ), 'field_rtgnd_den' => str_replace( '-', '', $o['den'] ), 'field_rtgnd_nl' => $nl ? $nl : '', 'field_rtgnd_te' => $te ? $te : '', 'field_rtgnd_ghi' => $ghi );
			}
			$dem++;
		}
		if ( 'ap' === $lam && $moi ) {
			update_field( 'field_rtgnd', array_merge( $moi, $gnd ), $pid );
		}
		if ( 'ap' === $lam && function_exists( 'rocket_clean_post' ) ) {
			rocket_clean_post( $pid );
		}
		if ( $dem ) {
			$kq['so']   += $dem;
			$kq['ten'][] = $ds[ $pid ];
		}
	}
	return $kq;
}, 10, 5 );

add_filter( 'rooty_ptl_go', function ( $kq, $p ) {
	$khop = function ( $tu, $den, $ghi ) use ( $p ) { // cùng ghi chú, nằm trong khoảng đợt (đợt tour ghép có thể chia nhiều đoạn)
		return (string) $ghi === $p[2] && (string) $tu >= $p[0] && ( '' === $p[1] ? (string) $tu === $p[0] : (string) $den <= $p[1] && '' !== (string) $den );
	};
	foreach ( rooty_tnd_ptl_tour() as $pid => $ten ) {
		$so = 0;
		foreach ( array( 'field_rtgnd' => array( 'field_rtgnd_tu', 'field_rtgnd_den', 'field_rtgnd_ghi' ), 'field_rtbt_gia_ngay' => array( 'field_rtbt_gia_ngay_tu', 'field_rtbt_gia_ngay_den', 'field_rtbt_gia_ngay_ghi' ) ) as $fk => $c ) {
			$rows = get_field( $fk, $pid, false );
			if ( ! is_array( $rows ) || ! $rows ) {
				continue;
			}
			$con = array_values( array_filter( $rows, function ( $r ) use ( $khop, $c ) {
				return ! ( is_array( $r ) && $khop( $r[ $c[0] ] ?? '', $r[ $c[1] ] ?? '', $r[ $c[2] ] ?? '' ) );
			} ) );
			if ( count( $con ) !== count( $rows ) ) {
				$so += count( $rows ) - count( $con );
				update_field( $fk, $con, $pid );
			}
		}
		if ( $so ) {
			$kq['so']   += $so;
			$kq['ten'][] = $ten;
			if ( function_exists( 'rocket_clean_post' ) ) {
				rocket_clean_post( $pid );
			}
		}
	}
	return $kq;
}, 10, 2 );

add_filter( 'rooty_ptl_dot', function ( $dot ) {
	foreach ( rooty_tnd_ptl_tour() as $pid => $ten ) {
		$gop = array(); // ghi chú → [từ nhỏ nhất, đến lớn nhất]
		foreach ( array( 'field_rtgnd' => array( 'field_rtgnd_tu', 'field_rtgnd_den', 'field_rtgnd_ghi' ), 'field_rtbt_gia_ngay' => array( 'field_rtbt_gia_ngay_tu', 'field_rtbt_gia_ngay_den', 'field_rtbt_gia_ngay_ghi' ) ) as $fk => $c ) {
			foreach ( (array) get_field( $fk, $pid, false ) as $r ) {
				if ( is_array( $r ) && ! empty( $r[ $c[0] ] ) && rooty_tnd_ptl_la_dot( $r[ $c[2] ] ?? '' ) ) {
					$k = (string) $r[ $c[2] ];
					$a = (string) $r[ $c[0] ];
					$b = (string) ( $r[ $c[1] ] ?? '' );
					$gop[ $k ] = isset( $gop[ $k ] ) ? array( min( $gop[ $k ][0], $a ), max( $gop[ $k ][1], $b ) ) : array( $a, $b );
				}
			}
		}
		foreach ( $gop as $k => $ab ) {
			$dot[ $ab[0] . '|' . $ab[1] . '|' . $k ][ $ten ] = true;
		}
	}
	return $dot;
} );

/* ---------- Trang sửa tour trong ngày: CMS gọn như «Vé tham quan» (chị Hân 21/12/2026) ----------
   Khung «Rooty · Tour trong ngày (giao diện mới)» ngay dưới tiêu đề, 4 tab: ① gói + giá thường (ô theme) + giá theo ngày đi kèm lịch tháng,
   ② tour riêng, ③ điểm đón & dịch vụ, ④ nội dung trang (khung theme dời vào). Chỉ dời chỗ hiển thị trong form — tên ô, cách lưu không đổi. */
function rooty_tnd_cms_la() {
	$s = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	global $post;
	return $s && 'post' === $s->base && 'product' === $s->post_type && $post && rooty_tnd_la( $post->ID );
}
add_filter( 'admin_body_class', function ( $c ) {
	return rooty_tnd_cms_la() ? $c . ' rt-cms-tour' : $c;
} );

/* Ô «Cần xem lại» đầu trang sửa tour (chị Hân 24/12/2026): mở tour là thấy chỗ cần sửa, không phải soi từng khối. Chỉ đọc, không tự sửa gì. */
add_action( 'admin_notices', function () {
	if ( ! rooty_tnd_cms_la() || ! function_exists( 'get_field' ) ) {
		return;
	}
	global $post;
	$pid  = (int) $post->ID;
	$vi   = rooty_tnd_vi( $pid );
	$canh = array();
	$tin  = array();
	$e    = function ( $s ) {
		return '«' . esc_html( $s ) . '»';
	};
	// giá + gói: đọc bản tiếng Việt (bản dịch dùng giá tiếng Việt)
	$cfg = rooty_tnd_cfg( $vi );
	if ( get_field( 'rt_bt_ngung', $vi ) ) {
		$tin[] = 'Đang bật «Ngưng bán»: khách thấy «Ngưng bán», không đặt được.';
	}
	foreach ( rooty_tnd_goi( $vi ) as $g ) {
		$rieng = rooty_tnd_la_rieng_ten( $g['ten'] );
		if ( $cfg && ! $g['ghep'] && ! $rieng ) {
			$canh[] = 'Gói ' . $e( $g['ten'] ) . ' không có chữ «ghép» trong tên → được tính là tour riêng. Tour ghép thì thêm chữ «ghép» vào tên gói.';
		} elseif ( ! $rieng && $g['nl'] <= 0 ) {
			$canh[] = 'Gói ' . $e( $g['ten'] ) . ' chưa có giá người lớn → khách thấy «Liên hệ», không đặt online được.';
		}
		if ( $cfg && $cfg['b2c'] > 0 && $g['goc'] > 0 ) {
			$tin[] = 'Gói ' . $e( $g['ten'] ) . ': ô «Giá gạch cũ» (' . number_format( $g['goc'], 0, ',', '.' ) . 'đ) không dùng vì tour có Ưu đãi B2C — giá gạch = giá bán + ' . number_format( $cfg['b2c'], 0, ',', '.' ) . 'đ.';
		}
		foreach ( $g['lich'] as $l ) {
			if ( ! $l['nl'] && ! $l['te'] && ( ! $l['den'] || $l['den'] >= wp_date( 'Y-m-d' ) ) ) {
				$canh[] = 'Lịch giá theo ngày, gói ' . $e( $g['ten'] ) . ', ' . esc_html( mysql2date( 'd/m/Y', $l['tu'] ) . ( $l['den'] ? ' – ' . mysql2date( 'd/m/Y', $l['den'] ) : ' trở đi' ) ) . ( $l['ghi'] ? ' (' . esc_html( $l['ghi'] ) . ')' : '' ) . ': chưa nhập giá → các ngày này vẫn bán giá thường.';
			}
		}
	}
	// nội dung: bản đang sửa (mỗi ngôn ngữ nhập riêng)
	$khoi = array( 'Bài viết chính' => (string) $post->post_content );
	foreach ( (array) get_field( 'list_desc_single_product', $pid ) as $i => $r ) {
		if ( ! is_array( $r ) ) {
			continue;
		}
		$ten          = trim( (string) ( $r['title_list_desc_single_product'] ?? '' ) ) ?: 'Khối ' . ( $i + 1 );
		$khoi[ $ten ] = (string) ( $r['normal_list_desc_single_product'] ?? '' );
		foreach ( (array) ( $r['faqs_list_desc_single_product'] ?? array() ) as $b ) {
			if ( is_array( $b ) ) {
				$khoi[ $ten ] .= ' ' . ( $b['title_faqs_list_desc_single_product'] ?? '' ) . ' ' . ( $b['desc_faqs_list_desc_single_product'] ?? '' );
			}
		}
	}
	$hom = wp_date( 'Y-m-d' );
	foreach ( $khoi as $ten => $html ) {
		$chu = trim( preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( $html ), ENT_QUOTES, 'UTF-8' ) ) );
		if ( preg_match( '/lorem ipsum/i', $chu ) ) {
			$canh[] = 'Khối ' . $e( $ten ) . ' còn chữ mẫu «Lorem ipsum…» — xoá hoặc thay nội dung thật.';
		}
		preg_match_all( '/(?:đến|tới)(?:\s+hết)?(?:\s+ngày)?\s+(\d{1,2})\/(\d{1,2})\/(\d{4})/iu', $chu, $m, PREG_OFFSET_CAPTURE );
		foreach ( $m[0] as $j => $x ) {
			if ( sprintf( '%04d-%02d-%02d', $m[3][ $j ][0], $m[2][ $j ][0], $m[1][ $j ][0] ) < $hom ) {
				$doan   = trim( mb_substr( substr( $chu, 0, $x[1] ), -60 ) . $x[0] );
				$canh[] = 'Khối ' . $e( $ten ) . ' có ghi chú hết hạn: «…' . esc_html( $doan ) . '» — sửa hoặc xoá.';
			}
		}
	}
	// bản dịch: chỉ nhắc ngày sửa, không đoán nội dung đã cũ hay chưa
	if ( $vi === $pid ) {
		$ds = array();
		foreach ( (array) apply_filters( 'wpml_active_languages', null, array( 'skip_missing' => 0 ) ) as $ma => $ng ) {
			$tid = (int) apply_filters( 'wpml_object_id', $vi, 'product', false, $ma );
			if ( $tid && $tid !== $vi ) {
				$ds[] = strtoupper( 'zh-hans' === $ma ? 'zh' : $ma ) . ' ' . get_the_modified_date( 'd/m/Y', $tid );
			}
		}
		if ( $ds ) {
			$tin[] = 'Bản dịch sửa lần cuối: ' . esc_html( implode( ' · ', $ds ) ) . '. Giá / gói / Ngưng bán dùng theo bản tiếng Việt; nội dung (lịch trình, bao gồm, chú ý) mỗi bản dịch sửa riêng.';
		}
	} else {
		$tin[] = 'Đây là bản dịch: giá, gói, Ngưng bán nhập ở bản tiếng Việt; ở đây chỉ sửa nội dung.';
	}
	if ( ! $canh && ! $tin ) {
		return;
	}
	echo '<div class="notice rtt-cms-ghi' . ( $canh ? ' rtt-canh' : '' ) . '"><p><strong>' . ( $canh ? 'Tour này cần xem lại (' . count( $canh ) . ')' : 'Tour này chưa thấy chỗ cần sửa' ) . '</strong> — ô tự kiểm khi mở trang, chỉ nhắc, không tự sửa.</p>'
		. ( $canh ? '<ul><li>' . implode( '</li><li>', $canh ) . '</li></ul>' : '' )
		. ( $tin ? '<ul class="rtt-canh-tin"><li>' . implode( '</li><li>', $tin ) . '</li></ul>' : '' ) . '</div>';
} );
add_action( 'admin_footer', function () {
	if ( ! rooty_tnd_cms_la() ) {
		return;
	}
	?>
<style>
body.rt-cms-tour #acf-group_rtbt { border: 1px solid #1b4d3e; border-radius: 10px; overflow: hidden; }
body.rt-cms-tour #acf-group_rtbt > .postbox-header { background: #1b4d3e; }
body.rt-cms-tour #acf-group_rtbt > .postbox-header h2, body.rt-cms-tour #acf-group_rtbt > .postbox-header .handle-actions button { color: #fff; }
body.rt-cms-tour #acf-group_rtbt .acf-tab-wrap { background: #f6f8f7; padding: 10px 12px 0; }
body.rt-cms-tour #acf-group_rtbt .acf-tab-group li a { border-radius: 8px 8px 0 0; font-weight: 600; padding: 8px 14px; }
body.rt-cms-tour #acf-group_rtbt .acf-tab-group li.active a { background: #fff; color: #1b4d3e; }
body.rt-cms-tour .rtt-cms-ghi { background: #fff6e5; border-left: 4px solid #f59e0b; padding: 10px 14px; border-radius: 6px; font-size: 13px; line-height: 1.6; margin-bottom: 12px; }
body.rt-cms-tour .rtt-cms-ghi a { font-weight: 600; margin-left: 6px; }
body.rt-cms-tour .rtt-o-ghi { display: block; font-weight: 400; font-size: 11px; line-height: 1.4; color: #8a6d1d; margin-top: 3px; }
body.rt-cms-tour .rtt-xem-gia { background: #eaf3ef; border-radius: 8px; padding: 10px 14px; margin-top: 10px; font-size: 13px; line-height: 1.6; }
body.rt-cms-tour .rtt-xem-gia ul { margin: 4px 0 0 18px; list-style: disc; }
body.rt-cms-tour .rtt-xem-gia li { margin: 0; }
body.rt-cms-tour .rtt-canh { border-left-color: #d63638; }
body.rt-cms-tour .rtt-canh ul { margin: 4px 0 0 18px; list-style: disc; }
body.rt-cms-tour .rtt-canh .rtt-canh-tin { color: #50575e; }
body.rt-cms-tour #rtt-cms-goi > .acf-field, body.rt-cms-tour #rtt-cms-gnd > .acf-field { border: 1px solid #e3e9e6; border-radius: 8px; margin: 0 0 14px; padding: 12px 14px !important; }
body.rt-cms-tour #rtt-cms-nd .acf-fields { border: 0; }
body.rt-cms-tour .postbox.rt-cu > .postbox-header h2 .rt-cu-nhan { font-size: 11px; font-weight: 500; color: #8a6d1d; background: #fff6e5; border-radius: 4px; padding: 1px 6px; margin-left: 6px; }
body.rt-cms-tour .rt-tnd-an { display: none !important; }
body.rt-cms-tour .rtt-nd-phan { border: 1px solid #e3e9e6; border-radius: 10px; margin: 0 0 16px; overflow: hidden; }
body.rt-cms-tour .rtt-nd-phan > h3 { margin: 0; padding: 10px 14px; background: #eaf3ef; color: #1b4d3e; font-size: 14px; }
body.rt-cms-tour .rtt-nd-ghi { margin: 0; padding: 10px 14px; font-size: 12.5px; line-height: 1.6; color: #3d4a45; border-bottom: 1px solid #e3e9e6; }
body.rt-cms-tour .rtt-nd-o > .acf-field { border-top: 0 !important; }
body.rt-cms-tour .rtt-nd-khac { border: 1px dashed #cfd8d4; border-radius: 10px; padding: 8px 12px; }
body.rt-cms-tour .rtt-nd-khac summary { cursor: pointer; font-weight: 600; color: #5f6d68; }
body.rt-cms-tour .rtt-nd-nhan { display: inline-block; margin-left: 8px; font-size: 11px; font-weight: 700; border-radius: 999px; padding: 1px 9px; vertical-align: 1px; }
body.rt-cms-tour .rtt-nd-p2 { background: #e0f2fe; color: #075985; }
body.rt-cms-tour .rtt-nd-p3 { background: #dcfce7; color: #166534; }
body.rt-cms-tour .rtt-nd-p4 { background: #fef3c7; color: #92400e; }
body.rt-cms-tour .rtt-nd-anh { background: #ede9fe; color: #5b21b6; }
body.rt-cms-tour .rtt-nd-nhieu { background: #f1f5f9; color: #334155; }
body.rt-cms-tour .rtt-nd-an { background: #fee2e2; color: #991b1b; }
body.rt-cms-tour select.rtt-nd-chon { margin-left: 8px; font-size: 12px; font-weight: 700; border-radius: 999px; padding: 0 26px 0 10px; min-height: 26px; border: 1px solid #cfd8d4; vertical-align: middle; }
.rtgl { border: 1px solid #e3e9e6; border-radius: 8px; padding: 12px; margin: 0 0 12px; background: #fbfdfc; }
.rtgl-dau { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; margin-bottom: 8px; }
.rtgl-goi { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 10px; }
.rtgl-goi button { border: 1px solid #cfd8d4; background: #fff; border-radius: 999px; padding: 4px 12px; cursor: pointer; }
.rtgl-goi button.on { background: #1b4d3e; border-color: #1b4d3e; color: #fff; }
.rtgl-thang { font-weight: 700; min-width: 110px; text-align: center; }
.rtgl-thu, .rtgl-luoi { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); gap: 4px; }
.rtgl-thu span { text-align: center; font-size: 11px; color: #5f6d68; font-weight: 600; }
.rtgl-o { border: 1px solid #e3e9e6; background: #fff; border-radius: 6px; padding: 4px 2px; text-align: center; cursor: pointer; min-height: 44px; }
.rtgl-o b { display: block; font-size: 12px; }
.rtgl-o small { display: block; font-size: 10.5px; color: #5f6d68; }
.rtgl-o.rtgl-rieng { background: #eaf3ef; border-color: #9cc4b5; }
.rtgl-o.rtgl-le { background: #fff1e6; border-color: #f3b37a; }
.rtgl-o.rtgl-chon { outline: 2px solid #f59e0b; }
.rtgl-o.rtgl-qua { opacity: .45; }
.rtgl-trong { border: 0; background: none; cursor: default; }
.rtgl-nhap { display: flex; flex-wrap: wrap; gap: 8px; align-items: flex-end; margin-top: 10px; }
.rtgl-nhap label { display: flex; flex-direction: column; font-size: 12px; gap: 2px; }
.rtgl-nhap input[type=number] { width: 120px; }
.rtgl-nhap input[type=text] { width: 200px; }
.rtgl-chu { font-size: 12px; color: #5f6d68; margin: 6px 0 0; }
.rtgl-mau { display: inline-block; width: 12px; height: 12px; border-radius: 3px; border: 1px solid #cfd8d4; vertical-align: -2px; margin: 0 4px 0 10px; }
.rtgl-mau.rtgl-rieng { background: #eaf3ef; } .rtgl-mau.rtgl-le { background: #fff1e6; }
.rtgl-bang-an { display: none; }
</style>
<script>
jQuery(function ($) {
	var $goi = $('#rtt-cms-goi'), $gnd = $('#rtt-cms-gnd'), $nd = $('#rtt-cms-nd');
	if (!$goi.length) return;
	var sl = $('#sample-permalink a').attr('href') || '';
	if (sl) $('#rtt-cms-xem').attr('href', sl + (sl.indexOf('?') < 0 ? '?' : '&') + 'giao_dien=moi');
	else $('#rtt-cms-xem').remove();
	/* ① gói dịch vụ (ô theme «Loại gói dịch vụ» của tour) + «Giá theo ngày đi» dời vào tab ① */
	var $tg = $('#acf-group_62f0caa71b6a2 .acf-field[data-name="type_product_tour"]').first();
	$tg.appendTo($goi).find('> .acf-label label').first().text('Gói dịch vụ — tên gói + giá thường (người lớn / trẻ em)');
	var viet = { title: 'Tên gói (đúng tên khách thấy)', price: 'Giá người lớn (đ)', price_old: 'Giá gạch cũ (đ)', price_child: 'Giá trẻ em (đ)', price_surcharge: 'Phụ thu (đ)', note: 'Ghi chú gói' };
	$.each(viet, function (k, t) { $tg.find('[data-name="' + k + '_type_product_tour"] > .acf-label label, th[data-name="' + k + '_type_product_tour"]').each(function () { $(this).contents().filter(function () { return this.nodeType === 3; }).first().replaceWith(t); }); });
	/* Ghi chú ngay dưới tên cột + dòng «Khách đang thấy» (chị Hân 24/12/2026: nhập ô nào ra giá nào phải thấy ngay, không đoán) */
	var cot = function (k) { return $tg.find('th[data-name="' + k + '_type_product_tour"]').first(); };
	$.each({ title: 'Tour ghép phải có chữ «ghép» trong tên. Tên có «riêng / VIP» = gói tour riêng.', price: 'Giá bán. Trống / 0 → khách thấy «Liên hệ».' }, function (k, t) { cot(k).append('<small class="rtt-o-ghi">' + t + '</small>'); });
	cot('price_old').append('<small class="rtt-o-ghi" id="rtt-ghi-gach"></small>');
	var $xg = $('<div class="rtt-xem-gia"></div>').insertAfter($tg.find('> .acf-input'));
	var vo = function (key) { return $('.acf-field[data-key="field_rtbt_' + key + '"]'); },
		tt = function (n) { return Number(n).toLocaleString('vi-VN') + 'đ'; };
	function xemGia() {
		var b2c = +(vo('b2c').find('input').val() || 0), ngung = vo('ngung').find('input[type=checkbox]').is(':checked'),
			bac = vo('rieng_bac').find('.acf-row:not(.acf-clone) [data-name="tu"] input').filter(function () { return +this.value > 0; }).length,
			co = $.trim(vo('ma_ghep').find('input').val() || '') || bac || vo('don').find('.acf-row:not(.acf-clone)').length || +(vo('hanh_ly').find('input').val() || 0) || $.trim(vo('an_nl').find('input').val() || '') !== '',
			rb = co && bac && vo('rieng_bat').find('input[type=checkbox]').is(':checked'), den = f8(vo('b2c_den').find('input[type=hidden]').val() || ''), dung = co && b2c > 0;
		$('#rtt-ghi-gach').text(dung ? 'Tour có Ưu đãi B2C ' + tt(b2c) + ' → ô này KHÔNG dùng: giá gạch = giá bán + ' + tt(b2c) + '.' : 'Giá gạch hiện khi lớn hơn giá bán. Trống = không gạch.');
		var h = $.map(dsGoi(), function (g) {
			var ghep = /gh[eé]p|join|shared|group/i.test(g.ten), riengTen = /riêng|rieng|private|vip/i.test(g.ten), ra;
			if (ngung) ra = '<b>Ngưng bán</b> (đang bật «Ngưng bán» ở trên)';
			else if (co ? !ghep : riengTen || !(g.nl > 0)) ra = co && rb ? 'giá theo bảng tour riêng (tab ②)' : '<b>Liên hệ</b>' + (co ? (riengTen ? ' (tour riêng chưa bật đặt online ở tab ②)' : ' (tên gói không có chữ «ghép» nên được tính là tour riêng)') : ' (chưa có giá)');
			else if (!(g.nl > 0)) ra = '<b>Liên hệ</b> (chưa có giá)';
			else {
				var gc = dung ? g.nl + b2c : (g.goc > g.nl ? g.goc : 0);
				ra = '<b>' + tt(g.nl) + '</b>' + (gc ? ', gạch <s>' + tt(gc) + '</s>' + (dung ? ' (= giá bán + B2C' + (den ? ', ngày đi đến ' + den.split('-').reverse().join('/') : '') + ')' : ' (ô «Giá gạch cũ»)') : ', không gạch giá');
			}
			return '<li>' + $('<i>').text(g.ten).html() + ': ' + ra + '</li>';
		}).join('');
		$xg.html('<strong>Khách đang thấy</strong> (giá thường; ngày nào có dòng ở lịch giá theo ngày thì theo dòng đó):<ul>' + (h || '<li>Chưa có gói nào.</li>') + '</ul>');
	}
	$(document).on('change input', '#acf-group_rtbt input', function () { clearTimeout(xemGia.t); xemGia.t = setTimeout(xemGia, 150); });
	var $l = $('#acf-group_rtgnd .acf-field[data-key="field_rtgnd"]').first();
	$l.appendTo($gnd);
	$('#acf-group_rtgnd').addClass('rt-tnd-an');
	/* ④ nội dung: khung theme dời vào tab ④ */
	/* ④ Nội dung: sắp theo đúng Phần 1–4 của trang tour (chị Hân 21/12/2026: nhập và hiển thị phải khớp nhau).
	   Ô theme vẫn là ô theme (tên ô, cách lưu không đổi) — chỉ dời vào đúng phần và gắn nhãn «hiện ở Phần …». */
	var $kho = $('<div></div>');
	$.each(['#acf-group_62f0caa71b6a2', '#acf-group_672450d7d6396', '#acf-group_64631ce3da417'], function (i, id) {
		var $b = $(id);
		if (!$b.length) return;
		$b.find('> .inside').children().appendTo($kho);
		$b.addClass('rt-tnd-an');
	});
	$kho.appendTo($nd).hide();
	var phan = function (tieu, ghi) {
		var $p = $('<div class="rtt-nd-phan"><h3></h3><p class="rtt-nd-ghi"></p><div class="rtt-nd-o"></div></div>').appendTo($nd);
		$p.find('h3').text(tieu); $p.find('.rtt-nd-ghi').html(ghi);
		return $p.find('.rtt-nd-o');
	};
	var o = function (ten) { return $kho.find('.acf-field[data-name="' + ten + '"]').first(); },
		nhan = function ($f, t) { $f.find('> .acf-label label').first().contents().filter(function () { return this.nodeType === 3; }).first().replaceWith(t); return $f; };
	var $p1 = phan('Phần 1 · Giới thiệu & điểm nhấn', 'Đoạn giới thiệu = <b>khung soạn thảo đầu trang</b> (bài viết chính). Trong bài, đoạn in đậm «Điểm nổi bật…» kèm danh sách gạch đầu dòng sẽ hiện thành ô ★ Điểm nổi bật. Không có đoạn đó thì dùng ô «Điểm nổi bật» dưới đây.');
	$('.acf-field[data-key="field_rtbt_h2_1"], .acf-field[data-key="field_rtbt_h2_ten"]').prependTo($p1);
	nhan(o('endow_single_product'), 'Điểm nổi bật (dùng khi bài không có đoạn «Điểm nổi bật»)').appendTo($p1);
	nhan(o('time_single_product'), 'Giờ tour (vd 07:30 – 16:00)').appendTo($p1);
	nhan(o('info_single_product'), 'Thông tin nhanh (thời gian, điểm xuất phát…) — hiện ở đầu trang, dòng «Xuất phát» dùng cho chữ điểm xuất phát').appendTo($p1);
	var $p24 = phan('Phần 2 · Lịch trình  —  Phần 3 · Bao gồm & không bao gồm  —  Phần 4 · Chính sách & lưu ý',
		'<b>Tiêu đề H2 của Phần 2, 3, 4 = tên khối đầu tiên của phần đó</b> — muốn đổi H2 thì sửa thẳng ô «Tên khối» (vd «Lịch trình tour 3 đảo Phú Quốc 1 ngày»). Khối đầu là 2 thẻ cạnh nhau (Lưu ý / Chính sách) thì H2 tự ghép theo tên ngắn.<br>Mỗi khối hiện ở phần nào: ô «Hiện ở phần» cạnh tên khối (mặc định tự động theo tên):<br>• tên có «Bao gồm» / «Không bao gồm» → <b>Phần 3</b> · • tên có «Lịch trình», «Menu / Thực đơn», «Điểm đến / tham quan», «Vui chơi», «Video» → <b>Phần 2</b> (mốc giờ dạng «07:30 – 08:00 · …» hiện thành dòng thời gian) · • tên khác → <b>Phần 4</b><br>• Kiểu «Hình ảnh» → ảnh đầu trang · • Kiểu hỏi đáp (FAQs) → cuối Phần 4 · • Kiểu «Chi tiết tour» (journeys): mỗi khối con tự vào phần theo tên khối con.');
	nhan(o('list_desc_single_product'), 'Các khối nội dung trang tour').appendTo($p24);
	var $khac = $('<details class="rtt-nd-khac"><summary>Ô khác — chỉ giao diện cũ dùng / ít dùng (tour liên quan, banner, ưu điểm, brochure…)</summary><div class="rtt-nd-o"></div></details>').appendTo($nd);
	$kho.find('> .acf-fields > .acf-field').appendTo($khac.find('.rtt-nd-o'));
	$kho.children().appendTo($khac.find('.rtt-nd-o')); // input ẩn của ACF (giữ trong form)
	$kho.remove();
	/* nhãn «hiện ở Phần …» cho từng khối (cùng quy tắc với rooty_tnd_vao ở trang ngoài) */
	var vao = function (t) {
		t = String(t || '').toLowerCase();
		if (t.indexOf('bao gồm') >= 0) return ['p3', 'Phần 3 · Bao gồm'];
		if (/lịch trình|menu|thực đơn|điểm đến|điểm tham quan|vui chơi|video/.test(t)) return ['p2', 'Phần 2 · Lịch trình'];
		return ['p4', 'Phần 4 · Chính sách & lưu ý'];
	};
	var vietNd = { title_list_desc_single_product: 'Tên khối (quyết định hiện ở phần nào)', select_type_list_desc_single_product: 'Kiểu khối',
		faqs_list_desc_single_product: 'Các khối con / câu hỏi (tên + nội dung)', title_faqs_list_desc_single_product: 'Tên khối con', desc_faqs_list_desc_single_product: 'Nội dung',
		normal_list_desc_single_product: 'Nội dung khối', gallery_list_desc_single_product: 'Ảnh của khối' };
	/* Ô «Hiện ở phần» cho từng khối / khối con (chị Hân 21/12/2026): mặc định tự động theo tên, chọn khác thì ghi vào ô ẩn rt_bt_phan (JSON tên khối → phần) */
	var $pm = $('.acf-field[data-key="field_rtbt_phan"]').addClass('rt-tnd-an').find('textarea'), pmap = {};
	try { pmap = JSON.parse($pm.val() || '{}') || {}; } catch (e) { pmap = {}; }
	function chon($dau, ten) {
		var k = String(ten).toLowerCase().trim(), tu = vao(ten), v = pmap[k] || '', $s = $dau.find('select.rtt-nd-chon');
		if (!$s.length) {
			$s = $('<select class="rtt-nd-chon" title="Hiện ở phần nào trên trang tour"></select>').appendTo($dau).on('change', function () {
				var kk = $(this).data('k');
				if (this.value) pmap[kk] = this.value; else delete pmap[kk];
				$pm.val(JSON.stringify(pmap));
			});
		}
		$s.data('k', k).html('<option value="">Tự động theo tên → ' + tu[1] + '</option><option value="p2">Phần 2 · Lịch trình</option><option value="p3">Phần 3 · Bao gồm & không bao gồm</option><option value="p4">Phần 4 · Chính sách & lưu ý</option><option value="an">Ẩn khỏi trang mới</option>').val(v)
			.attr('class', 'rtt-nd-chon rtt-nd-' + (v || tu[0]));
	}
	function gan() {
		var $l = $p24.find('[data-name="list_desc_single_product"]');
		$.each(vietNd, function (k, t) { $l.find('.acf-field[data-name="' + k + '"] > .acf-label label, th[data-name="' + k + '"]').each(function () { var n = $(this).contents().filter(function () { return this.nodeType === 3 && $.trim(this.nodeValue); }).first(); if (n.length && n[0].nodeValue !== t) n.replaceWith(t); }); });
		$l.find('> .acf-input > .acf-repeater > table > tbody > .acf-row:not(.acf-clone)').each(function () {
			var $r = $(this), loai = $r.find('[data-name="select_type_list_desc_single_product"] select').first().val() || '',
				td = $.trim($r.find('[data-name="title_list_desc_single_product"] input').first().val() || ''), n;
			if (loai === 'gal') n = ['anh', 'Ảnh đầu trang'];
			else if (loai === 'faqs') n = ['p4', 'Cuối Phần 4 · Hỏi đáp'];
			else if (loai === 'journeys') n = ['nhieu', 'Chia theo tên từng khối con ↓'];
			else n = td ? vao(td) : ['an', 'Chưa có tên khối → không hiện'];
			var $b = $r.find('> .acf-row-handle.order .rtt-nd-nhan, .rtt-nd-nhan-dau').first();
			var $dau = $r.find('[data-name="title_list_desc_single_product"] > .acf-label').first();
			$dau.find('.rtt-nd-nhan').remove();
			if (td && loai !== 'gal' && loai !== 'faqs' && loai !== 'journeys') chon($dau, td);
			else { $dau.find('select.rtt-nd-chon').remove(); $('<span class="rtt-nd-nhan"></span>').addClass('rtt-nd-' + n[0]).text(n[1]).appendTo($dau); }
			if (loai === 'journeys') {
				$r.find('[data-name="faqs_list_desc_single_product"] .acf-row:not(.acf-clone)').each(function () {
					var $c = $(this), tc = $.trim($c.find('[data-name="title_faqs_list_desc_single_product"] input').first().val() || '') || td, m = vao(tc),
						$d = $c.find('[data-name="title_faqs_list_desc_single_product"] > .acf-label').first();
					$d.find('.rtt-nd-nhan').remove();
					if (tc) chon($d, tc);
				});
			}
		});
	}
	gan();
	$(document).on('input change', '#rtt-cms-nd input, #rtt-cms-nd select:not(.rtt-nd-chon)', function () { clearTimeout(gan.t); gan.t = setTimeout(gan, 200); });
	if (window.acf) acf.addAction('append', function () { setTimeout(gan, 50); });
	/* Hộp phụ ít dùng: thu gọn sẵn */
	var phu = /WP Rocket|Cookiebanner|Insert Script|Content AI|Link Suggestions|Brands|Hạng Sao|Loại hình nơi ở|Loại hình vé|Loại hình du lịch|WPCode Page Scripts|Reviews|Product data/i;
	$('#poststuff .postbox').each(function () {
		if (phu.test($(this).find('.postbox-header h2').text())) $(this).addClass('closed');
	});

	/* Lịch giá tour ghép theo ngày / tháng: chọn gói → chọn ngày (cả tháng, T7–CN…) → nhập giá hoặc % → ghi thành các dòng «Giá theo ngày đi».
	   Dòng «đến ngày» trống (áp từ ngày đó trở đi) giữ nguyên, đứng sau các dòng có khoảng ngày (khoảng ngày được ưu tiên). */
	var pad = function (n) { return (n < 10 ? '0' : '') + n; }, iso = function (d) { return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()); },
		ngay = function (s) { var p = s.split('-'); return new Date(+p[0], +p[1] - 1, +p[2]); }, sau = function (s) { var d = ngay(s); d.setDate(d.getDate() + 1); return iso(d); },
		so = function ($i) { var v = $.trim($i.val() || ''); return v === '' ? '' : +v; }, k = function (n) { n = +n || 0; return n ? (n % 1000 ? n.toLocaleString('vi-VN') : (n / 1000).toLocaleString('vi-VN') + 'k') : '—'; },
		f8 = function (v) { return v && v.length === 8 ? v.slice(0, 4) + '-' + v.slice(4, 6) + '-' + v.slice(6) : ''; },
		tien = function (n) { return Number(n).toLocaleString('vi-VN') + ' đ'; };
	function dsGoi() {
		var out = [];
		$tg.find('.acf-row:not(.acf-clone)').each(function () {
			var t = $.trim($(this).find('[data-name="title_type_product_tour"] input').val() || '');
			if (t) out.push({ ten: t, nl: so($(this).find('[data-name="price_type_product_tour"] input')), te: so($(this).find('[data-name="price_child_type_product_tour"] input')), goc: so($(this).find('[data-name="price_old_type_product_tour"] input')) });
		});
		return out;
	}
	function dong() {
		var out = [];
		$l.find('.acf-row:not(.acf-clone)').each(function () {
			var $r = $(this), tu = f8($r.find('[data-key="field_rtgnd_tu"] input[type=hidden]').val());
			if (!tu) return;
			out.push({ $r: $r, goi: $.trim($r.find('[data-key="field_rtgnd_goi"] input').val() || ''), tu: tu, den: f8($r.find('[data-key="field_rtgnd_den"] input[type=hidden]').val()),
				nl: so($r.find('[data-key="field_rtgnd_nl"] input')), te: so($r.find('[data-key="field_rtgnd_te"] input')), ghi: $.trim($r.find('[data-key="field_rtgnd_ghi"] input').val() || ''), khoa: $r.find('[data-key="field_rtgnd_khoa"] input[type=checkbox]').is(':checked') });
		});
		return out;
	}
	var chuan = function (s) { return String(s).toLowerCase().replace(/\s+/g, ' ').trim(); };
	function giaNgay(d, g, rows) {
		for (var i = 0; i < rows.length; i++) {
			var r = rows[i];
			if (!r.khoa && chuan(r.goi) === chuan(g.ten) && r.tu <= d && d <= (r.den || '9999-12-31')) return { nl: r.nl || g.nl, te: r.te || g.te, ghi: r.ghi, le: /[+-]\d+%$|đ\/khách$/.test(r.ghi) };
		}
		return { nl: g.nl, te: g.te, ghi: '' };
	}
	var $cal = $('<div class="rtgl"><div class="rtgl-goi"></div>'
		+ '<div class="rtgl-dau"><button type="button" class="button rtgl-lui">‹</button><span class="rtgl-thang"></span><button type="button" class="button rtgl-toi">›</button>'
		+ '<button type="button" class="button rtgl-ca">Chọn cả tháng</button><button type="button" class="button rtgl-cn">Chọn T7 – CN</button><button type="button" class="button rtgl-tt">Chọn T2 – T6</button><button type="button" class="button-link rtgl-bo">Bỏ chọn</button></div>'
		+ '<div class="rtgl-thu"><span>T2</span><span>T3</span><span>T4</span><span>T5</span><span>T6</span><span>T7</span><span>CN</span></div><div class="rtgl-luoi"></div>'
		+ '<p class="rtgl-chu"><span class="rtgl-mau rtgl-rieng"></span>Giá theo ngày <span class="rtgl-mau rtgl-le"></span>Đợt lễ Tết <span class="rtgl-mau"></span>Giá thường · Bấm ngày để chọn, giữ Shift để chọn liền một khoảng.</p>'
		+ '<div class="rtgl-nhap"><strong class="rtgl-dem"></strong><label>Người lớn (đ)<input type="number" min="0" step="1000" class="rtgl-nl"></label><label>Trẻ em (đ)<input type="number" min="0" step="1000" class="rtgl-te"></label>'
		+ '<label>Hoặc tăng / giảm (%)<input type="number" step="1" class="rtgl-pt" placeholder="vd 20 hoặc -10"></label><label>Ghi chú hiện cho khách<input type="text" class="rtgl-ghi" placeholder="vd: Giá mùa cao điểm"></label>'
		+ '<button type="button" class="button button-primary rtgl-ap">Áp giá cho ngày đã chọn</button><button type="button" class="button rtgl-xoa">Về giá thường</button></div>'
		+ '<p class="rtgl-chu">Ô giá trống = giữ giá thường của gói. Lịch tự ghi thành các dòng khoảng ngày trong bảng bên dưới; bấm «Update» của sản phẩm để lưu.</p></div>');
	$cal.insertBefore($l.find('> .acf-input'));
	$l.find('> .acf-input').addClass('rtgl-bang-an');
	$('<button type="button" class="button-link">Xem / sửa dạng bảng khoảng ngày ▾</button>').insertAfter($cal).on('click', function () {
		var $t = $l.find('> .acf-input').toggleClass('rtgl-bang-an');
		$(this).text($t.hasClass('rtgl-bang-an') ? 'Xem / sửa dạng bảng khoảng ngày ▾' : 'Thu bảng khoảng ngày ▴');
	});
	var now = new Date(), st = { y: now.getFullYear(), m: now.getMonth(), chon: {}, cuoi: '', g: 0 };
	function ve() {
		var gs = dsGoi(), g = gs[st.g] || gs[0], rows = dong(), hom = iso(new Date()), d0 = new Date(st.y, st.m, 1), lech = (d0.getDay() + 6) % 7, n = new Date(st.y, st.m + 1, 0).getDate(), h = '';
		$cal.find('.rtgl-goi').html($.map(gs, function (x, i) { return '<button type="button" data-g="' + i + '" class="' + (i === st.g ? 'on' : '') + '">' + $('<i>').text(x.ten).html() + ' · ' + k(x.nl) + '</button>'; }).join(''));
		$cal.find('.rtgl-thang').text('Tháng ' + (st.m + 1) + '/' + st.y);
		if (!g) { $cal.find('.rtgl-luoi').html('<p>Chưa có gói ở bảng «Gói dịch vụ».</p>'); return; }
		for (var i = 0; i < lech; i++) h += '<span class="rtgl-o rtgl-trong"></span>';
		for (var dd = 1; dd <= n; dd++) {
			var d = st.y + '-' + pad(st.m + 1) + '-' + pad(dd), x = giaNgay(d, g, rows);
			h += '<button type="button" data-d="' + d + '" title="' + (x.ghi || '').replace(/"/g, '') + '" class="rtgl-o' + (x.ghi ? (x.le ? ' rtgl-le' : ' rtgl-rieng') : '') + (st.chon[d] ? ' rtgl-chon' : '') + (d < hom ? ' rtgl-qua' : '') + '"><b>' + dd + '</b><small>' + k(x.nl) + '</small></button>';
		}
		$cal.find('.rtgl-luoi').html(h);
		var c = Object.keys(st.chon).length;
		$cal.find('.rtgl-dem').text(c ? 'Đã chọn ' + c + ' ngày' : 'Chưa chọn ngày nào');
	}
	function ghi(gia) {
		var gs = dsGoi(), g = gs[st.g], rows = dong(), field = acf.getField($l), map = {}, giu = [];
		if (!g) return;
		$.each(rows, function (i, r) {
			if (chuan(r.goi) !== chuan(g.ten) || !r.den || r.khoa) { giu.push(r); return; } // dòng «Khoá ngày» giữ nguyên (chị Hân 31/12/2026)
			for (var d = r.tu; d <= r.den; d = sau(d)) if (!map[d]) map[d] = { nl: r.nl, te: r.te, ghi: r.ghi };
		});
		$.each(st.chon, function (d) { if (gia) map[d] = typeof gia === 'function' ? gia(d) : gia; else delete map[d]; });
		var ds = Object.keys(map).sort(), kh = [], cung = function (a, b) { return a.nl === b.nl && a.te === b.te && a.ghi === b.ghi; };
		$.each(ds, function (i, d) { var cu = kh[kh.length - 1]; if (cu && sau(cu.den) === d && cung(cu, map[d])) cu.den = d; else kh.push($.extend({ tu: d, den: d }, map[d])); });
		$.each(rows, function (i, r) { if (giu.indexOf(r) < 0) r.$r.remove(); });
		var them = function (x) {
			var $r = field.add();
			$r.find('[data-key="field_rtgnd_goi"] input').val(g.ten);
			$.each([['field_rtgnd_tu', x.tu], ['field_rtgnd_den', x.den]], function (j, y) { var p = y[1].split('-'); $r.find('[data-key="' + y[0] + '"] input[type=hidden]').val(p.join('')); $r.find('[data-key="' + y[0] + '"] input.input').val(p[2] + '/' + p[1] + '/' + p[0]); });
			$r.find('[data-key="field_rtgnd_nl"] input').val(x.nl); $r.find('[data-key="field_rtgnd_te"] input').val(x.te); $r.find('[data-key="field_rtgnd_ghi"] input').val(x.ghi);
			return $r;
		};
		var moi = $.map(kh, them);
		// khoảng ngày của gói này lên đầu bảng (được ưu tiên hơn dòng «trở đi»)
		var $tb = $l.find('.acf-repeater > table > tbody');
		$.each(moi.reverse(), function (i, $r) { $r.prependTo($tb); });
		field.render && field.render();
		st.chon = {};
		ve();
	}
	$cal.on('click', '.rtgl-goi button', function () { st.g = +$(this).data('g'); st.chon = {}; ve(); });
	$cal.on('click', '.rtgl-lui, .rtgl-toi', function () { var d = new Date(st.y, st.m + ($(this).hasClass('rtgl-toi') ? 1 : -1), 1); st.y = d.getFullYear(); st.m = d.getMonth(); ve(); });
	$cal.on('click', '.rtgl-luoi .rtgl-o[data-d]', function (e) {
		var d = $(this).data('d');
		if (e.shiftKey && st.cuoi) { var a = st.cuoi < d ? st.cuoi : d, b = st.cuoi < d ? d : st.cuoi; for (var x = a; x <= b; x = sau(x)) st.chon[x] = 1; }
		else if (st.chon[d]) delete st.chon[d]; else st.chon[d] = 1;
		st.cuoi = d; ve();
	});
	$cal.on('click', '.rtgl-ca, .rtgl-cn, .rtgl-tt, .rtgl-bo', function () {
		var n = new Date(st.y, st.m + 1, 0).getDate(), c = this.className;
		if (/rtgl-bo/.test(c)) st.chon = {};
		else for (var i = 1; i <= n; i++) { var t = new Date(st.y, st.m, i).getDay(), cuoi = t === 0 || t === 6; if (/rtgl-ca/.test(c) || (/rtgl-cn/.test(c) && cuoi) || (/rtgl-tt/.test(c) && !cuoi)) st.chon[st.y + '-' + pad(st.m + 1) + '-' + pad(i)] = 1; }
		ve();
	});
	$cal.on('click', '.rtgl-ap', function () {
		if (!Object.keys(st.chon).length) { alert('Chọn ít nhất 1 ngày trên lịch.'); return; }
		var g = dsGoi()[st.g], pt = $.trim($cal.find('.rtgl-pt').val() || ''), gh = $.trim($cal.find('.rtgl-ghi').val() || ''), nl = so($cal.find('.rtgl-nl')), te = so($cal.find('.rtgl-te')), rows = dong();
		if (pt !== '' && +pt) {
			var p = +pt, tinh = function (v) { return v ? Math.round(v * (100 + p) / 100 / 1000) * 1000 : ''; };
			// % tính trên giá thường của từng ngày (bỏ qua các dòng đã nhập cho chính ngày đó bằng lịch)
			ghi(function (d) { var b = giaNgay(d, g, rows.filter(function (r) { return !r.den; })); return { nl: tinh(b.nl), te: tinh(b.te), ghi: (gh ? gh + ', ' : '') + (p > 0 ? '+' : '') + p + '%' }; });
		} else if (nl === '' && te === '') { alert('Nhập giá người lớn / trẻ em hoặc % tăng / giảm.'); return; }
		else ghi({ nl: nl, te: te, ghi: gh });
		$cal.find('.rtgl-nl, .rtgl-te, .rtgl-pt').val('');
	});
	$cal.on('click', '.rtgl-xoa', function () {
		var c = Object.keys(st.chon).length;
		if (!c) { alert('Chọn ngày cần trả về giá thường.'); return; }
		if (confirm('Bỏ giá theo ngày của ' + c + ' ngày đã chọn, về giá thường?')) ghi(null);
	});
	$(document).on('change input', '#rtt-cms-goi input, #rtt-cms-gnd .acf-repeater input', function () { ve(); });
	if (window.acf) acf.addAction('append', function () { setTimeout(ve, 30); setTimeout(xemGia, 30); });
	ve();
	xemGia();
});
</script>
	<?php
}, 30 );

/** Trang chi tiết tour mới. */
function rooty_tnd_trang( $pid ) {
	$ten  = get_the_title( $pid );
	$GLOBALS['rooty_tnd_phan'] = (array) ( json_decode( (string) get_field( 'rt_bt_phan', rooty_tnd_vi( $pid ) ), true ) ?: array() );
	$goi  = rooty_tnd_goi( $pid );
	$p    = function_exists( 'wc_get_product' ) ? wc_get_product( $pid ) : null;
	$sao  = $p && $p->get_review_count() ? array( rtrim( rtrim( number_format( (float) $p->get_average_rating(), 1, ',', '' ), '0' ), ',' ), (int) $p->get_review_count() ) : null;
	$tg   = trim( (string) get_field( 'time_single_product', $pid ) );
	$info = array();
	foreach ( (array) get_field( 'info_single_product', $pid ) as $r ) {
		if ( is_array( $r ) && '' !== trim( (string) ( $r['desc_info_single_product'] ?? '' ) ) ) {
			$info[] = array( rtrim( trim( (string) $r['title_info_single_product'] ), ':' ), trim( (string) $r['desc_info_single_product'] ) );
		}
	}
	$xp = '';
	foreach ( $info as $r ) {
		if ( false !== mb_stripos( $r[0], 'xuất phát' ) ) {
			$xp = $r[1];
		}
	}
	// Ảnh: ảnh đại diện + ảnh mục «Hình ảnh»
	// Ảnh: ảnh mục «Hình ảnh» như mẫu; không có mới dùng ảnh đại diện (ảnh bìa có chữ)
	$anh = array();
	$muc = rooty_tnd_muc( $pid );
	foreach ( $muc as $m ) {
		if ( 'gal' === ( $m['select_type_list_desc_single_product'] ?? '' ) ) {
			foreach ( (array) ( $m['gallery_list_desc_single_product'] ?? array() ) as $a ) {
				$anh[] = rooty_tnd_anh_id( $a );
			}
		}
	}
	if ( ! array_filter( $anh ) && get_post_thumbnail_id( $pid ) ) {
		$anh[] = (int) get_post_thumbnail_id( $pid );
	}
	$anh = array_values( array_unique( array_filter( $anh ) ) );
	// Nội dung theme chia vào 4 phần như mẫu, giữ nguyên tiêu đề H2 của từng mục (mục «Chi tiết tour» gồm nhiều khối → chia khối theo tên, H2 giữ một lần)
	$phan = array( 'itinerary' => '', 'included' => '', 'policy' => '' );
	$the  = array( 'itinerary' => array(), 'included' => array(), 'policy' => array() );
	$bg   = array(); // mục thường «Bao gồm» / «Không bao gồm» tách riêng → ghép thành 2 thẻ
	$them = array(); // khối lịch trình mẫu không có (tuyến cano, điểm đến, video…) → «Xem thêm» (vẫn có trong trang cho SEO)
	$faq  = '';
	foreach ( $muc as $i => $m ) {
		$loai = $m['select_type_list_desc_single_product'] ?? '';
		$td   = trim( (string) ( $m['title_list_desc_single_product'] ?? '' ) );
		if ( 'faqs' === $loai ) {
			$ds = '';
			foreach ( (array) ( $m['faqs_list_desc_single_product'] ?? array() ) as $q ) {
				$hoi = trim( (string) ( $q['title_faqs_list_desc_single_product'] ?? '' ) );
				if ( $hoi ) {
					$ds .= '<details class="rtt-faq"><summary>' . esc_html( $hoi ) . '</summary><div class="rtt-rich">' . rooty_tnd_html( $q['desc_faqs_list_desc_single_product'] ?? '' ) . '</div></details>';
				}
			}
			$faq .= $ds ? ( $td ? '<h3>' . esc_html( $td ) . '</h3>' : '' ) . $ds : '';
			continue;
		}
		if ( 'gal' === $loai || ( '' === $td && 'journeys' !== $loai ) ) { // khối «Chi tiết tour» không đặt tên (bản dịch hay để trống) vẫn lấy các khối con
			continue;
		}
		if ( 'journeys' === $loai ) {
			$khoi = array( 'itinerary' => array(), 'included' => array(), 'policy' => array() );
			$bgj  = array();
			foreach ( (array) ( $m['faqs_list_desc_single_product'] ?? array() ) as $b ) {
				$tieu = trim( (string) ( $b['title_faqs_list_desc_single_product'] ?? '' ) );
				$noi  = rooty_tnd_html( $b['desc_faqs_list_desc_single_product'] ?? '' );
				if ( ! trim( wp_strip_all_tags( $noi, true ) ) && ! preg_match( '/<(img|iframe)/', $noi ) ) {
					continue;
				}
				$vao = rooty_tnd_vao( $tieu ?: $td );
				if ( 'an' === $vao ) {
					continue;
				}
				// bỏ tiêu đề «Lịch trình chi tiết» (dòng thời gian đứng ngay dưới nhãn «Phần 2 · Lịch trình»)
				$h3  = $tieu ? '<h3>' . esc_html( $tieu ) . '</h3>' : '';
				if ( 'itinerary' === $vao ) {
					$menu = preg_match( '/menu|thực đơn|меню|菜单|메뉴|メニュー/iu', $tieu ) ? rooty_tnd_menu( $tieu, $noi ) : null;
					$moc  = rooty_tnd_moc( $noi );
					if ( $menu ) {
						$khoi[ $vao ][] = array( rooty_tnd_thu_tu( $tieu ), count( $khoi[ $vao ] ), $menu );
						continue;
					}
					if ( false === strpos( $moc, 'rtt-moc' ) ) {
						$them[] = array( $tieu, '<div class="rtt-lt">' . $h3 . '<div class="rtt-rich">' . $noi . '</div></div>' );
						continue;
					}
					$noi = '<div class="rtt-rich rtt-tl">' . $moc . '</div>';
				} elseif ( 'included' === $vao && ( $hai = rooty_tnd_tach_bao_gom( $noi ) ) ) {
					$noi = rooty_tnd_the_doi( $hai[0], $hai[1] );
				} elseif ( 'included' === $vao ) {
					$bgj[] = array( $tieu, $noi ); // khối con «Bao gồm» / «Không bao gồm» riêng → gộp thành 2 thẻ sau vòng lặp
					continue;
				} else {
					$noi = '<div class="rtt-rich">' . $noi . '</div>';
				}
				$khoi[ $vao ][] = array( rooty_tnd_thu_tu( $tieu ), count( $khoi[ $vao ] ), '<div class="rtt-lt' . ( 'policy' === $vao ? ' rtt-card' : '' ) . '">' . $h3 . $noi . '</div>' );
			}
			if ( $bgj ) { // chị Hân 22/12/2026: bao gồm / không bao gồm cùng kiểu thẻ gọn ở mọi tour; tên khối «bao gồm» đầu tiên giữ làm H3 (thành H2 Phần 3)
				$ok = '';
				$no = '';
				$t1 = '';
				foreach ( $bgj as $x ) {
					if ( preg_match( '/không|chưa|not|exclu|не входит|не включ|不含|不包|불포함|포함되지|含まれない|含まれません/iu', $x[0] ) ) {
						$no .= $x[1];
					} else {
						$t1  = $t1 ?: $x[0];
						$ok .= $x[1];
					}
				}
				$khoi['included'][] = array( 9, count( $khoi['included'] ), ( $t1 ? '<h3>' . esc_html( $t1 ) . '</h3>' : '' ) . rooty_tnd_the_doi( $ok, $no ) );
				$bgj = array();
			}
			// chị Hân 21/12/2026: bỏ tiêu đề chung «Chi tiết tour» (phần đã có nhãn «Phần 2 · Lịch trình»)
			$h2 = '' === $td || preg_match( '/^(chi tiết tour|tour details?|trip information|tour information|детали тура|行程详情|투어 상세|ツアー詳細)$/iu', $td ) ? '' : '<h3 id="muc-' . (int) $i . '">' . esc_html( $td ) . '</h3>';
			foreach ( $khoi as $vao => $ds ) {
				if ( ! $ds ) {
					continue;
				}
				if ( 'itinerary' === $vao ) {
					usort( $ds, function ( $a, $b ) { return $a[0] <=> $b[0] ?: $a[1] <=> $b[1]; } );
				}
				if ( $h2 ) {
					$the[ $vao ][] = $h2;
					$h2            = '';
				}
				foreach ( $ds as $x ) {
					$the[ $vao ][] = $x[2];
				}
			}
			continue;
		}
		$noi = rooty_tnd_html( $m['normal_list_desc_single_product'] ?? '' );
		if ( ! trim( wp_strip_all_tags( $noi, true ) ) && ! preg_match( '/<(img|iframe)/', $noi ) ) {
			continue;
		}
		$vao = rooty_tnd_vao( $td );
		if ( 'an' === $vao ) {
			continue;
		}
		if ( 'itinerary' === $vao && false === strpos( rooty_tnd_moc( $noi ), 'rtt-moc' ) ) {
			$them[] = array( $td, '<div class="rtt-muc" id="muc-' . (int) $i . '"><h3>' . esc_html( $td ) . '</h3><div class="rtt-rich">' . $noi . '</div></div>' );
			continue;
		}
		if ( 'itinerary' === $vao ) {
			$noi = '<div class="rtt-rich rtt-tl">' . rooty_tnd_moc( $noi ) . '</div>';
		} elseif ( 'included' === $vao && ( $hai = rooty_tnd_tach_bao_gom( $noi ) ) ) {
			$noi = rooty_tnd_the_doi( $hai[0], $hai[1] );
		} else {
			if ( 'included' === $vao ) {
				$bg[] = array( $i, $td, $noi, count( $the['included'] ) );
			}
			$noi = '<div class="rtt-rich">' . $noi . '</div>';
		}
		$the[ $vao ][] = '<div class="rtt-muc' . ( 'policy' === $vao ? ' rtt-card' : '' ) . '" id="muc-' . (int) $i . '"><h3>' . esc_html( $td ) . '</h3>' . $noi . '</div>';
	}
	// «Bao gồm» và «Không bao gồm» là 2 mục riêng → 2 thẻ cạnh nhau, mỗi thẻ giữ H2 của mục
	if ( 2 === count( $bg ) && 2 === count( $the['included'] ) && preg_match( '/không|chưa/iu', $bg[1][1] ) ) {
		$the['included'] = array( rooty_tnd_the_doi( $bg[0][2], $bg[1][2], '<h3 id="muc-' . (int) $bg[0][0] . '">' . esc_html( $bg[0][1] ) . '</h3>', '<h3 id="muc-' . (int) $bg[1][0] . '">' . esc_html( $bg[1][1] ) . '</h3>' ) );
	}
	// Chính sách & lưu ý: từ 2 thẻ trở lên → đặt cạnh nhau như mẫu (H2 của mục «Chi tiết tour» nếu có đứng trên)
	foreach ( $the as $vao => $ds ) {
		if ( 'policy' === $vao ) {
			$the_cs = array_filter( $ds, function ( $x ) { return false !== strpos( substr( $x, 0, 60 ), 'rtt-card' ); } );
			$con    = array_diff_key( $ds, $the_cs );
			$the_cs = array_values( $the_cs );
			$phan[ $vao ] = implode( '', $con ) . ( count( $the_cs ) > 1 ? '<div class="rtt-cards rtt-cards-cs">' . implode( '', $the_cs ) . '</div>' : str_replace( ' rtt-card"', '"', implode( '', $the_cs ) ) );
		} else {
			$phan[ $vao ] = implode( '', $ds );
		}
	}
	if ( $them ) {
		$phan['itinerary'] .= '<details class="rtt-them"><summary>Xem thêm: ' . esc_html( implode( ' · ', array_filter( array_column( $them, 0 ) ) ) ) . '</summary><div class="rtt-them-noi">' . implode( '', array_column( $them, 1 ) ) . '</div></details>';
	}
	$phan['policy'] .= $faq;
	$tg = rooty_tnd_gio_html( $phan['itinerary'] ) ?: $tg;
	$bai = apply_filters( 'the_content', (string) get_post_field( 'post_content', $pid ) );
	// chị Hân 22/12/2026: trang chỉ một H1 (tên tour ở đầu trang) — bỏ dòng in đậm mở đầu bài (trông như H1 thứ hai), H1 trong bài hạ thành H2
	$bai = preg_replace( '#^\s*<p[^>]*>\s*<(strong|b)>[^<]{1,160}</\1>\s*</p>#iu', '', $bai, 1 );
	$bai = preg_replace( '#<(/?)h1\b#i', '<$1h2', $bai );
	$co_hl = false;
	$bai   = preg_replace_callback( '#<p[^>]*>\s*<strong>\s*Điểm nổi bật[^<]*</strong>\s*</p>\s*<ul[^>]*>(.*?)</ul>#isu', function ( $x ) use ( &$co_hl ) {
		$co_hl = true;
		return '<div class="rtt-hl"><p class="rtt-hl-t">★ Điểm nổi bật của tour</p><ul>' . $x[1] . '</ul></div>';
	}, $bai, 1 );
	$hl  = array();
	foreach ( (array) get_field( 'endow_single_product', $pid ) as $r ) {
		if ( is_array( $r ) && '' !== trim( (string) ( $r['title_endow_single_product'] ?? '' ) ) ) {
			$hl[] = trim( $r['title_endow_single_product'] );
		}
	}
	$tab = array(
		'overview'  => array( 'Giới thiệu', 'Phần 1 · Giới thiệu & điểm nhấn' ),
		'itinerary' => array( 'Lịch trình', 'Phần 2 · Lịch trình' ),
		'included'  => array( 'Bao gồm & Không bao gồm', 'Phần 3 · Bao gồm & không bao gồm' ),
		'policy'    => array( 'Chính sách', 'Phần 4 · Chính sách & lưu ý' ),
	);
	// H2 từng phần dạng câu hỏi có tên tour (luật GEO: không dùng H2 rỗng nghĩa) — sửa ở CMS tab ④, trống thì tự ghép
	$vi_id = rooty_tnd_vi( $pid );
	$ng    = rooty_tnd_ng();
	$tn    = 'vi' === $ng ? trim( (string) get_field( 'rt_bt_h2_ten', $vi_id ) ) : ''; // tên ngắn / H2 nhập ở CMS là tiếng Việt
	if ( '' === $tn ) {
		$tn = trim( (string) preg_split( '/\s+[–—-]\s+|:/u', html_entity_decode( wp_strip_all_tags( $ten ), ENT_QUOTES, 'UTF-8' ) )[0] );
	}
	$tn_giua = mb_strtolower( mb_substr( $tn, 0, 1 ) ) . mb_substr( $tn, 1 );
	$tn_dau  = mb_strtoupper( mb_substr( $tn, 0, 1 ) ) . mb_substr( $tn, 1 );
	$h2_mac  = array( 1 => $tn_dau . ' có gì nổi bật?', 2 => 'Lịch trình ' . $tn_giua, 3 => $tn_dau . ' bao gồm những gì?', 4 => 'Chính sách & lưu ý khi đi ' . $tn_giua );
	$mau_h2  = array(
		'en' => array( 1 => 'What are the highlights of the %s?', 2 => '%s itinerary', 3 => 'What does the %s include?', 4 => 'Policies & notes for the %s' ),
		'ru' => array( 1 => 'Чем интересен тур «%s»?', 2 => 'Программа тура «%s»', 3 => 'Что входит в тур «%s»?', 4 => 'Правила и советы для тура «%s»' ),
		'zh' => array( 1 => '%s有什么亮点？', 2 => '%s行程', 3 => '%s包含哪些内容？', 4 => '%s须知与政策' ),
		'ko' => array( 1 => '%s의 하이라이트는?', 2 => '%s 일정', 3 => '%s에는 무엇이 포함되나요?', 4 => '%s 정책 및 유의사항' ),
		'ja' => array( 1 => '%sの見どころは？', 2 => '%sのスケジュール', 3 => '%sには何が含まれますか？', 4 => '%sの規定と注意事項' ),
	);
	if ( isset( $mau_h2[ $ng ] ) ) {
		foreach ( $mau_h2[ $ng ] as $n => $m ) {
			$h2_mac[ $n ] = sprintf( $m, $tn );
		}
	}
	// Phần 1: ô «H2 Phần 1» (CMS) hoặc tự ghép. Phần 2–4 (chị Hân 22/12/2026): H2 = tên khối đầu tiên của phần (sửa thẳng ô «Tên khối»),
	// khối đó không lặp lại tiêu đề H3; khối đầu nằm trong 2 thẻ cạnh nhau (vd «Lưu ý» / «Chính sách») thì giữ tên thẻ, H2 tự ghép.
	$tab['overview'][1] = 'Phần 1 · ' . ( ( 'vi' === $ng ? trim( (string) get_field( 'rt_bt_h2_1', $vi_id ) ) : '' ) ?: $h2_mac[1] );
	foreach ( array( 'itinerary' => 2, 'included' => 3, 'policy' => 4 ) as $k => $n ) {
		$tieu = '';
		if ( preg_match( '#<h3[^>]*>(.*?)</h3>#su', $phan[ $k ], $x, PREG_OFFSET_CAPTURE ) && false === strpos( substr( $phan[ $k ], 0, $x[0][1] ), 'rtt-cards' ) ) {
			$tieu       = trim( html_entity_decode( wp_strip_all_tags( $x[1][0] ), ENT_QUOTES, 'UTF-8' ) );
			$phan[ $k ] = substr_replace( $phan[ $k ], '', $x[0][1], strlen( $x[0][0] ) );
		}
		$tab[ $k ][1] = 'Phần ' . $n . ' · ' . ( $tieu ?: $h2_mac[ $n ] );
	}
	// Gói mặc định: gói đầu tiên có giá
	$chon = 0;
	foreach ( $goi as $j => $g ) {
		if ( $g['nl'] ) {
			$chon = $j;
			break;
		}
	}
	$g0  = $goi[ $chon ] ?? array( 'nl' => 0, 'te' => 0, 'goc' => 0, 'ghi' => '' );
	$cao = rooty_tnd_chieu_cao( $muc );
	$cfg = rooty_tnd_cfg( $pid );
	$opt = rooty_tnd_opt();
	$bt  = $cfg ? array( 'cfg' => $cfg, 'opt' => array( 'ty_gia' => $opt['ty_gia'], 'xe' => $opt['xe'], 'seawalker' => $cfg['seawalker'] ? $opt['seawalker'] : array(), 'vung' => $opt['vung'], 'chot_gio' => $opt['chot_gio'], 'chot_ngay' => $opt['chot_ngay'] ) ) : null;
	do_action( 'wpml_switch_language', 'vi' ); // trang danh mục «Tour Phú Quốc trong ngày» (bản tiếng Việt) → bản cùng ngôn ngữ với trang đang xem
	$dm = url_to_postid( home_url( '/tour-phu-quoc-trong-ngay/' ) );
	do_action( 'wpml_switch_language', null );
	$dm = $dm ? (int) apply_filters( 'wpml_object_id', $dm, 'page', true ) : 0;
	$img = function ( $id, $size, $attr = '' ) use ( $ten ) {
		$src = wp_get_attachment_image_src( $id, $size );
		$big = wp_get_attachment_image_src( $id, 'full' );
		$alt = trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) ) ?: wp_strip_all_tags( $ten ); // ảnh thiếu alt → tên tour
		return $src ? '<img src="' . esc_url( $src[0] ) . '" data-full="' . esc_url( $big ? $big[0] : $src[0] ) . '" alt="' . esc_attr( $alt ) . '" width="' . (int) $src[1] . '" height="' . (int) $src[2] . '"' . $attr . '>' : '';
	};
	ob_start();
	?>
<main class="rt-tour-v2" data-product-id="<?php echo (int) $pid; ?>">
  <div class="rtt-wrap">
    <nav class="rtt-crumb" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Trang chủ</a> › <a href="<?php echo esc_url( $dm ? get_permalink( $dm ) : home_url( '/tour-phu-quoc-trong-ngay/' ) ); ?>">Tour Phú Quốc trong ngày</a> › <span aria-current="page"><?php echo esc_html( $ten ); ?></span></nav>
    <div class="rtt-badges"><span class="rtt-badge rtt-badge-o">🚤 Tour trong ngày</span><?php foreach ( array_slice( $hl, 0, 2 ) as $b ) : ?><span class="rtt-badge"><?php echo esc_html( $b ); ?></span><?php endforeach; ?><?php if ( $phan['itinerary'] ) : ?><button type="button" class="rtt-tai" data-tai>⬇ Tải lịch trình</button><?php endif; ?></div>
    <div class="rtt-head">
      <h1><?php echo esc_html( $ten ); ?></h1>
      <div class="rtt-meta">
        <?php if ( $sao ) : ?><span class="rtt-star">★ <?php echo esc_html( $sao[0] ); ?>/5 <em>(<?php echo (int) $sao[1]; ?> đánh giá)</em></span><?php endif; ?>
        <?php if ( $xp ) : ?><span>📍 <?php echo esc_html( $xp ); ?></span><?php endif; ?>
        <?php if ( $tg ) : ?><span>🕒 <?php echo esc_html( $tg ); ?></span><?php endif; ?>
      </div>
    </div>
    <?php if ( $anh ) : ?>
    <div class="rtt-gal" data-n="<?php echo count( $anh ); ?>">
      <?php foreach ( array_slice( $anh, 0, 4 ) as $k => $a ) : ?>
      <button type="button" class="rtt-gal-i rtt-gal-<?php echo (int) $k; ?>" data-i="<?php echo (int) $k; ?>"><?php echo $img( $a, $k ? 'large' : 'full', $k ? ' loading="lazy"' : ' fetchpriority="high"' ); // phpcs:ignore ?><?php if ( ! $k ) : ?><span class="rtt-gal-zoom"></span><?php elseif ( trim( (string) get_post_meta( $a, '_wp_attachment_image_alt', true ) ) ) : ?><span class="rtt-gal-cap"><?php echo esc_html( get_post_meta( $a, '_wp_attachment_image_alt', true ) ); ?></span><?php endif; ?><?php if ( 3 === $k && count( $anh ) > 4 ) : ?><span class="rtt-gal-more">+<?php echo count( $anh ) - 4; ?> ảnh</span><?php endif; ?></button>
      <?php endforeach; ?>
      <div class="rtt-gal-all" hidden><?php foreach ( $anh as $a ) { $s = wp_get_attachment_image_src( $a, 'full' ); if ( $s ) { echo '<i data-src="' . esc_url( $s[0] ) . '" data-alt="' . esc_attr( get_post_meta( $a, '_wp_attachment_image_alt', true ) ) . '"></i>'; } } ?></div>
    </div>
    <?php endif; ?>
    <div class="rtt-grid">
      <div class="rtt-main">
        <nav class="rtt-tabs" aria-label="Mục lục tour"><?php foreach ( $tab as $k => $t ) : if ( 'overview' !== $k && ! $phan[ $k ] ) { continue; } ?><a href="#sec-<?php echo esc_attr( $k ); ?>"><?php echo esc_html( $t[0] ); ?></a><?php endforeach; ?></nav>
        <section id="sec-overview" class="rtt-sec">
          <h2 class="rtt-part" data-so="Phần 1 · "><?php echo esc_html( preg_replace( '/^Phần \d+ · /u', '', $tab['overview'][1] ) ); ?></h2>
          <?php if ( trim( wp_strip_all_tags( $bai ) ) ) : ?><div class="rtt-rich rtt-bai"><?php echo $bai; // phpcs:ignore ?></div><?php endif; ?>
          <?php if ( $hl && ! $co_hl ) : ?><div class="rtt-hl"><p class="rtt-hl-t">★ Điểm nổi bật của tour</p><ul><?php foreach ( $hl as $b ) : ?><li><?php echo esc_html( $b ); ?></li><?php endforeach; ?></ul></div><?php endif; ?>
        </section>
        <?php foreach ( array( 'itinerary', 'included', 'policy' ) as $k ) : if ( ! $phan[ $k ] ) { continue; } ?>
        <section id="sec-<?php echo esc_attr( $k ); ?>" class="rtt-sec">
          <h2 class="rtt-part" data-so="<?php echo esc_attr( preg_replace( '/^(Phần \d+ · ).*$/u', '$1', $tab[ $k ][1] ) ); ?>"><?php echo esc_html( preg_replace( '/^Phần \d+ · /u', '', $tab[ $k ][1] ) ); ?></h2>
          <?php echo $phan[ $k ]; // phpcs:ignore ?>
        </section>
        <?php endforeach; ?>
      </div>
      <aside class="rtt-book" id="dat-tour" aria-label="Đặt tour">
        <form class="rtt-form" novalidate<?php echo function_exists( 'rooty_tnd_vi' ) && get_field( 'rt_bt_ngung', rooty_tnd_vi( $pid ) ) ? ' data-ngung="1"' : ''; ?> data-goi="<?php echo esc_attr( wp_json_encode( $goi ) ); ?>" data-chon="<?php echo (int) $chon; ?>" data-ten="<?php echo esc_attr( $ten ); ?>" data-pid="<?php echo (int) $pid; ?>" data-cfg="<?php echo esc_attr( wp_json_encode( $bt ) ); ?>">
          <div class="rtt-price-box">
            <div class="rtt-lbl-hang"><p class="rtt-lbl">Đơn giá / người lớn</p></div>
            <div class="rtt-price"><strong data-gia><?php echo $g0['nl'] ? esc_html( rooty_tnd_tien( $g0['nl'] ) ) : 'Liên hệ'; ?></strong><s data-goc hidden></s></div>
            <p class="rtt-ngay-ghi" data-ngay-ghi hidden></p>
          </div>
          <div class="rtt-step"><label class="rtt-step-t" for="rtt-ngay">1. Ngày khởi hành</label>
            <input type="date" id="rtt-ngay" name="ngay" min="<?php echo esc_attr( function_exists( 'rooty_tnd_ngay_som' ) ? rooty_tnd_ngay_som() : wp_date( 'Y-m-d' ) ); ?>" required></div>
          <div class="rtt-step"><p class="rtt-step-t"><span>2. Chọn loại tour</span><?php if ( $bt && $bt['cfg']['rieng_bat'] ) : ?><button type="button" class="rtt-bg-mo" data-bg-mo>Bảng giá tour riêng →</button><?php endif; ?></p>
            <div class="rtt-goi"><?php foreach ( $goi as $j => $g ) : ?><button type="button" data-i="<?php echo (int) $j; ?>" aria-pressed="<?php echo $j === $chon ? 'true' : 'false'; ?>"><?php echo esc_html( $g['ten'] ); ?></button><?php endforeach; ?></div>
            <p class="rtt-goi-ghi" data-goi-ghi hidden></p></div>
          <div class="rtt-dat" data-dat>
            <div class="rtt-step"><p class="rtt-step-t">3. Số lượng hành khách</p>
              <div class="rtt-sl<?php echo $cao['free'] ? ' rtt-sl-3' : ''; ?>">
                <div class="rtt-sl-i" data-loai="nl"><p>Người lớn</p><small><?php echo esc_html( $cao['nl'] ); ?></small><div class="rtt-cnt"><button type="button" data-b="-1" aria-label="Bớt người lớn">−</button><output>1</output><button type="button" data-b="1" aria-label="Thêm người lớn">+</button></div></div>
                <div class="rtt-sl-i" data-loai="te"><p>Trẻ em</p><small><?php echo esc_html( $cao['te'] ); ?></small><div class="rtt-cnt"><button type="button" data-b="-1" aria-label="Bớt trẻ em">−</button><output>0</output><button type="button" data-b="1" aria-label="Thêm trẻ em">+</button></div></div>
                <?php if ( $cao['free'] ) : ?><div class="rtt-sl-i" data-loai="eb"><p>Em bé</p><small><?php echo esc_html( $cao['free'] ); ?> (miễn phí)</small><div class="rtt-cnt"><button type="button" data-b="-1" aria-label="Bớt em bé">−</button><output>0</output><button type="button" data-b="1" aria-label="Thêm em bé">+</button></div></div><?php endif; ?>
              </div></div>
            <div class="rtt-step rtt-box"><p class="rtt-step-t"><label for="rtt-don">4. Điểm đón / trả khách</label><span class="rtt-don-nhan" data-don-nhan hidden></span></p>
              <select class="rtt-don-chon" data-don-chon aria-label="Khu vực đón" hidden></select>
              <p class="rtt-don-ghi" data-don-ghi hidden></p>
              <div class="rtt-o-dc"><input type="text" id="rtt-don" name="address" placeholder="Nhập tên khách sạn / resort / địa chỉ đón *" autocomplete="off" required><ul class="rtt-goiy" data-goiy hidden></ul></div>
              <?php if ( $bt && $bt['opt']['vung'] ) : ?><div class="rtt-bd" data-bd>
                <p class="rtt-bd-ghi">(chỉ một số khu ngoài trung tâm có phụ thu).</p>
                <label class="rtt-chk rtt-bd-tra" data-bd-tra hidden><span>Trả khách ở điểm khác (chỉ tính phụ thu mức cao hơn)</span><input type="checkbox" data-bd-tra-chk></label>
                <div class="rtt-o-dc" data-bd-tra-o hidden><input type="text" name="address_tra" placeholder="Địa chỉ trả khách" autocomplete="off" aria-label="Địa chỉ trả khách"><ul class="rtt-goiy" data-goiy-tra hidden></ul></div>
                <label class="rtt-chk" data-tu-tuc hidden><span data-tu-tuc-chu></span><input type="checkbox" data-tu-tuc-chk></label>
              </div><?php endif; ?>
              <p class="rtt-bd-vh" data-bd-vh hidden>Vận hành sẽ xác nhận phụ thu qua Zalo</p>
              <div class="rtt-hl-hang" data-hl hidden><div><p>Hành lý chiếm ghế xe (+<span data-hl-gia></span>/ghế)</p><small>Chỉ tính khi dùng ghế xe ghép để hành lý</small></div><div class="rtt-cnt" data-hl-cnt><button type="button" data-b="-1" aria-label="Bớt ghế hành lý">−</button><output>0</output><button type="button" data-b="1" aria-label="Thêm ghế hành lý">+</button></div></div></div>
            <details class="rtt-tc" data-tc><summary><span>Thêm tuỳ chọn</span><small data-tc-tom>Dịch vụ, khách cũ, lặn biển, ghi chú</small></summary><div class="rtt-tc-noi"><?php // chị Hân 22/12/2026: bước 5–7 gộp dưới điểm đón, đóng sẵn ?>
            <div class="rtt-step rtt-box" data-dv><p class="rtt-step-t">5. Tùy chọn dịch vụ, HDV &amp; khách cũ</p>
              <label class="rtt-chk" data-an hidden><span data-an-chu></span><input type="checkbox" name="khong_an"></label>
              <label class="rtt-chk" data-ve hidden><span data-ve-chu></span><input type="checkbox" name="them_ve"></label>
              <div class="rtt-hdv" data-hdv hidden><label for="rtt-hdv">Hướng dẫn viên (tour riêng):</label><select id="rtt-hdv" data-hdv-chon></select></div>
              <?php if ( 'vi' === rooty_tnd_ng() ) : // khách cũ đặt lại (−10%, CSKH xác nhận): chỉ trang tiếng Việt — chị Hân 22/12/2026 ?>
              <div class="rtt-cu"><p><span>Khách cũ đặt lại tour (−10%):</span><a href="https://zalo.me/0886068886" target="_blank" rel="noopener">Chat Zalo CSKH</a></p>
                <input type="tel" name="khach_cu" inputmode="tel" placeholder="SĐT đã đi tour với Rooty Trip" aria-label="SĐT khách cũ">
                <small>Giảm 10% trên giá tour sau ưu đãi · CSKH xác nhận sau khi đặt, chưa trừ trong tạm tính</small></div>
              <?php endif; ?></div>
            <div class="rtt-step rtt-box rtt-them-dv" data-sw hidden><p class="rtt-step-t"><span>🤿 6. Trải nghiệm lặn biển & thể thao biển</span><button type="button" class="rtt-sw-mo" data-sw-mo aria-expanded="false">Mở chọn</button></p>
              <small class="rtt-sw-phu">Chọn số lượng muốn thêm vào đơn</small><div class="rtt-sw-ds" data-sw-ds hidden></div></div>
            <div class="rtt-step rtt-box"><label class="rtt-step-t" for="rtt-ghi"><span><span data-so-ghi>7</span>. Ghi chú cho Rooty Trip</span></label>
              <textarea id="rtt-ghi" name="note" rows="3" placeholder="Ví dụ: 1 suất ăn chay, có người lớn tuổi, cần xuất hóa đơn, giờ đón mong muốn…"></textarea></div>
            </div></details>
            <div class="rtt-step rtt-box rtt-tam"><p class="rtt-step-t"><span><span data-so-tam>8</span>. Tạm tính giá tour</span><span class="rtt-tk" data-tk hidden></span></p><div class="rtt-tam-chon" data-chon-tom></div><div data-dong></div>
              <div class="rtt-tong"><div><span>Tổng thanh toán trọn gói</span><?php if ( $bt && $bt['cfg']['vat'] ) : ?><small><?php echo esc_html( $bt['cfg']['vat'] ); ?></small><?php endif; ?></div><strong data-tong></strong></div></div>
            <div class="rtt-nut"><button type="submit" class="rtt-pay">Thanh toán ngay</button><a class="rtt-tv" href="https://zalo.me/0886068886" target="_blank" rel="noopener">Tư vấn</a></div>
            <p class="rtt-msg" role="status" aria-live="polite" hidden></p>
            <?php if ( $bt && $bt['cfg']['huy'] ) : ?><p class="rtt-huy"><?php echo esc_html( $bt['cfg']['huy'] ); ?></p><?php endif; ?>
          </div>
          <div class="rtt-lh" data-lh hidden><p data-lh-chu>Gói này chưa có giá đặt online. Vui lòng liên hệ Rooty Trip để được báo giá.</p>
            <div class="rtt-nut"><a class="rtt-pay" href="tel:0886068886">Gọi 088.606.8886</a><a class="rtt-tv" href="https://zalo.me/0886068886" target="_blank" rel="noopener">Chat Zalo</a></div></div>
        </form>
      </aside>
    </div>
  </div>
  <div class="rtt-pm" hidden role="dialog" aria-modal="true" aria-labelledby="rtt-pm-t">
    <form class="rtt-pm-box" novalidate>
      <div class="rtt-pm-dau"><div><span class="rtt-pm-nho">Xác nhận đặt tour</span><p class="rtt-pm-t" id="rtt-pm-t"><?php echo esc_html( $ten ); ?></p></div><button type="button" class="rtt-pm-x" aria-label="Đóng">✕</button></div>
      <div class="rtt-pm-tom" data-pm-tom></div>
      <div class="rtt-pm-2">
        <label>Họ và tên *<input type="text" name="name" autocomplete="name" required></label>
        <label>Số điện thoại / Zalo *<input type="tel" name="phone" autocomplete="tel" inputmode="tel" pattern="[0-9 +.()-]{9,}" required></label>
      </div>
      <label>Email nhận xác nhận *<input type="email" name="email" autocomplete="email" required></label>
      <div class="rtt-tt"><p class="rtt-tt-t">Chọn cách thanh toán</p>
        <label class="rtt-tt-o"><input type="radio" name="cach_tt" value="onepay" checked><span class="rtt-tt-ten">Thẻ qua OnePay<small>+3% phí thanh toán</small></span>
          <span class="rtt-tt-the"><span class="visa">VISA</span><span class="mc"><i></i><i></i></span><span class="jcb">JCB</span><span class="amex">AMEX</span><span class="atm">ATM nội địa</span></span></label>
        <label class="rtt-tt-o"><input type="radio" name="cach_tt" value="bacs"><span class="rtt-tt-ten">Chuyển khoản ngân hàng</span><span class="rtt-tt-phu">Quét VietQR. Xác nhận khi Rooty Trip nhận được tiền.</span></label></div>
      <div class="rtt-human" hidden></div><p class="rtt-msg" role="status" aria-live="polite" hidden></p>
      <div class="rtt-pm-chot"><span class="rtt-pm-chot-t"><small>Tổng thanh toán</small><strong data-pm-chot></strong></span><button type="submit" class="rtt-pay">Xác nhận &amp; thanh toán</button></div>
    </form>
  </div>
  <?php if ( $bt && $bt['cfg']['rieng_bat'] ) : $co_te = (bool) array_filter( array_column( $bt['cfg']['rieng_bac'], 'te' ), 'is_int' ); $pt = rtrim( rtrim( number_format( (float) $bt['cfg']['rieng_giam_pt'], 1, ',', '' ), '0' ), ',' ); ?>
  <?php
	// Bảng giá tour riêng như mẫu: mỗi số khách một dòng (từ mức tối thiểu đến bậc cuối), tổng đoàn = số khách × giá, cột ưu đãi theo % giảm CMS
	$bac_r = $bt['cfg']['rieng_bac'];
	$den_c = 0;
	foreach ( $bac_r as $b2 ) {
		$den_c = max( $den_c, (int) ( $b2['den'] ?: $b2['tu'] ) );
	}
	$giam_r = (float) $bt['cfg']['rieng_giam_pt'] > 0 ? $bt['cfg']['rieng_giam'] : 'khong';
	?>
  <div class="rtt-bg" hidden role="dialog" aria-modal="true" aria-labelledby="rtt-bg-t"><div class="rtt-bg-box">
    <div class="rtt-pm-dau rtt-bg-dau"><div><span class="rtt-pm-nho">Trọn gói<?php echo $bt['cfg']['vat'] ? ' · ' . esc_html( $bt['cfg']['vat'] ) : ''; ?></span><p class="rtt-pm-t" id="rtt-bg-t">Bảng giá tour riêng</p></div><button type="button" class="rtt-pm-x" data-bg-x aria-label="Đóng">✕</button></div>
    <div class="rtt-bg-mo-ta"><p>Tour riêng đi theo lịch trình tour, thời gian linh động tại từng điểm. Giá mỗi khách tính theo tổng số khách trong đoàn (tối thiểu <?php echo (int) $bt['cfg']['rieng_min']; ?> khách); trẻ em 1m – dưới 1m4 tính 1/2 vé<?php
		if ( 'luon' === $giam_r ) {
			echo '; giảm ' . esc_html( $pt ) . '%';
		} elseif ( 'tu10' === $giam_r ) {
			echo '; từ 10 vé giảm ' . esc_html( $pt ) . '%';
		}
		?>.</p></div>
    <div class="rtt-bg-cuon"><table class="rtt-bg-bang"><thead><tr><th>Số khách</th><th>Giá / khách</th><th>Tổng đoàn (người lớn)</th><th>Ưu đãi</th></tr></thead><tbody>
    <?php
	for ( $n = (int) $bt['cfg']['rieng_min']; $n <= $den_c; $n++ ) {
		$b3 = null;
		foreach ( $bac_r as $b2 ) {
			if ( $n >= $b2['tu'] && ( '' === $b2['den'] || 0 === $b2['den'] || $n <= $b2['den'] ) ) {
				$b3 = $b2;
			}
		}
		$mo  = $b3 && $n === $den_c && ( '' === $b3['den'] || 0 === $b3['den'] );
		$ud  = ( 'luon' === $giam_r || ( 'tu10' === $giam_r && $n >= 10 ) ) ? 'Giảm ' . $pt . '%' : '—';
		echo '<tr><td>' . $n . ( $mo ? '+' : '' ) . ' khách</td>';
		echo $b3 && $b3['nl'] ? '<td class="rtt-bg-gia">' . esc_html( rooty_tnd_tien( $b3['nl'] ) ) . '</td><td>' . esc_html( rooty_tnd_tien( $n * $b3['nl'] ) ) . '</td>' : '<td colspan="2">Điều hành báo giá</td>';
		echo '<td class="rtt-bg-ud">' . esc_html( $ud ) . '</td></tr>';
	}
	?>
    </tbody></table></div>
    <div class="rtt-bg-luu"><p class="rtt-bg-luu-t">Lưu ý tour riêng:</p>
      <p>• <strong>Trẻ em (1m00 – 1m39):</strong> tính 1/2 vé<?php echo $co_te ? ' theo cột giá trẻ em của bảng giá' : ''; ?>; <strong>em bé (&lt; 1m):</strong> miễn phí.</p>
      <p>• <strong>Đoàn dưới <?php echo (int) $bt['cfg']['rieng_min']; ?> khách:</strong> trả bằng tổng tiền mức <?php echo (int) $bt['cfg']['rieng_min']; ?> khách.</p>
      <?php if ( 'khong' !== $giam_r ) : ?><p>• <strong>Ưu đãi:</strong> giá trong bảng là giá trước ưu đãi; phần giảm <?php echo esc_html( $pt ); ?>% trừ khi đặt.</p><?php endif; ?>
      <?php if ( $bt['cfg']['ve_nl'] ) : ?><p>• <strong>Chưa gồm <?php echo esc_html( $bt['cfg']['ve_ten'] ); ?>:</strong> <?php echo esc_html( rooty_tnd_tien( $bt['cfg']['ve_nl'] ) ) . ' / người lớn' . ( $bt['cfg']['ve_te'] ? ', ' . esc_html( rooty_tnd_tien( $bt['cfg']['ve_te'] ) ) . ' / trẻ em' : '' ) . ( $bt['cfg']['ve_tu_chon'] ? ' (khách chọn thêm)' : '' ); ?>.</p><?php endif; ?>
    </div>
  </div></div>
  <?php endif; ?>
  <div class="rtt-mbar"><p><small>Giá từ</small><strong data-mgia><?php echo $g0['nl'] ? esc_html( rooty_tnd_tien( $g0['nl'] ) ) : 'Liên hệ'; ?></strong></p><a href="#dat-tour">Đặt tour ngay</a></div>
  <div class="rtt-lb" hidden><button type="button" class="rtt-lb-x" aria-label="Đóng">×</button><button type="button" class="rtt-lb-p" aria-label="Ảnh trước">‹</button><figure><img alt=""><figcaption></figcaption></figure><button type="button" class="rtt-lb-n" aria-label="Ảnh sau">›</button></div>
</main>
	<?php
	return ob_get_clean();
}

/* ===================================================================================================
 * Trang danh mục «Tour Phú Quốc trong ngày» giao diện mới (chị Hân 22/12/2026) — xem thử ?giao_dien=moi (noindex).
 * Thiết kế theo bản mẫu netlify (reports/trang-moi-local/tour-phu-quoc-trong-ngay): banner + ô tìm, khối tour gợi ý,
 * thanh lọc khu vực / khung giờ, lưới thẻ tour, khối cam kết. Dữ liệu lấy từ web, không nhập lại:
 * - H1 = ô «title_product_page» của trang; mô tả banner = mô tả SEO của trang (Rank Math).
 * - Khối gợi ý (thẻ gọn theo mẫu 22/12) = các nhóm «product_hot» của trang (tên tab + tour chọn trong quản trị, không giới hạn số tour); tiêu đề khối sửa ở «Cài đặt tour trong ngày».
 * - Lưới tour = sản phẩm trong danh mục ô «mona_page_tour_cat»: ảnh, tên, giờ tour, điểm nổi bật, giá gói đầu (CMS tour).
 * - Nội dung SEO bên dưới = ô «content_tour_page» giữ nguyên (H2/H3 như cũ).
 * Bỏ số liệu không có nguồn của bản mẫu (lượt khách/tuần, «Nổi bật #1», đời xe…).
 * =================================================================================================== */

/* Khung quản trị trang danh mục (chị Hân 22/12/2026, kiểu khung trang vé): chữ trên trang sửa trong trang «Tour Phú Quốc trong ngày».
 * Ô để trống = trang hiện chữ mặc định như hiện tại. */
const ROOTY_TND_DM_TRANG = 41;
add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	$k   = function ( $n ) {
		return 'field_rttnddm_' . $n;
	};
	$t   = function ( $n, $label, $mac, $w = 33, $them = array() ) use ( $k ) {
		return array( 'key' => $k( $n ), 'label' => $label, 'name' => 'rt_dm_' . $n, 'type' => 'text', 'placeholder' => $mac, 'wrapper' => array( 'width' => (string) $w ) ) + $them;
	};
	$tab = function ( $n, $label ) use ( $k ) {
		return array( 'key' => $k( 'tab_' . $n ), 'label' => $label, 'name' => '', 'type' => 'tab', 'placement' => 'top' );
	};
	$msg = function ( $n, $m ) use ( $k ) {
		return array( 'key' => $k( 'msg_' . $n ), 'label' => '', 'name' => '', 'type' => 'message', 'message' => $m, 'esc_html' => 0 );
	};
	acf_add_local_field_group( array(
		'key'        => 'group_rttnd_danhmuc',
		'title'      => 'Rooty · Trang danh mục tour trong ngày (giao diện mới)',
		'location'   => array( array( array( 'param' => 'page', 'operator' => '==', 'value' => (string) ROOTY_TND_DM_TRANG ) ) ),
		'menu_order' => 0,
		'position'   => 'acf_after_title',
		'fields'     => array(
			$msg( 'chung', 'Ô để trống = trang hiện chữ mặc định (chữ mờ trong ô). Xem thử: <a href="' . esc_url( home_url( '/tour-phu-quoc-trong-ngay/?giao_dien=moi' ) ) . '" target="_blank">mở trang mới ↗</a>. Danh sách tour, ảnh, giá, giờ lấy tự động từ từng tour; số tour tự đếm.' ),
			$tab( 1, '① Banner & ô tìm' ),
			$msg( 'h1', '<strong>Tiêu đề H1</strong> = ô «Tiêu đề trang» (title_product_page) bên dưới; <strong>mô tả dưới H1</strong> = mô tả SEO của Rank Math. Giữ nguyên để không đổi SEO.' ),
			$t( 'nhan', 'Nhãn trên H1', '✨ TOUR TRONG NGÀY PHÚ QUỐC', 34 ),
			$t( 'so_1', 'Chữ ô số 1', 'Tour trong ngày' ),
			$t( 'so_2', 'Chữ ô số 2', 'Tour Nam Đảo' ),
			$t( 'so_3', 'Chữ ô số 3', 'Tour Bắc Đảo', 34 ),
			$t( 'tim_1', 'Tab tìm · tất cả', '🧭 Tất cả Tour Trong Ngày' ),
			$t( 'tim_2', 'Tab tìm · Nam Đảo (số tour tự thêm)', '🚤 Tour Nam Đảo' ),
			$t( 'tim_3', 'Tab tìm · Bắc Đảo (số tour tự thêm)', '🌴 Tour Bắc Đảo', 34 ),
			$t( 'o_kv', 'Nhãn ô khu vực', 'Tuyến khu vực' ),
			$t( 'o_ca', 'Nhãn ô khung giờ', 'Khung giờ khởi hành' ),
			$t( 'o_q', 'Nhãn ô tìm chữ', 'Tìm tên tour / đảo muốn đi', 34 ),
			$t( 'kv_tat', 'Lựa chọn «tất cả tuyến»', 'Tất cả tuyến Phú Quốc' ),
			$t( 'ca_tat', 'Lựa chọn «mọi khung giờ»', 'Mọi khung giờ' ),
			$t( 'goi_y', 'Chữ gợi ý trong ô tìm', 'VD: 3 đảo, Hòn Thơm, Rạch Vẹm…', 34 ),
			$t( 'ca_sang', 'Khung giờ buổi sáng', 'Buổi sáng – Cả ngày' ),
			$t( 'ca_chieu', 'Khung giờ buổi chiều', 'Buổi chiều – Tối' ),
			$t( 'nut_tim', 'Nút tìm', '🔍 Tìm Tour Ngay', 34 ),
			$tab( 2, '② Tour gợi ý & nút lọc' ),
			$msg( 'sp', '<strong>Tab và tour của khối gợi ý</strong>: ô «Sản phẩm nổi bật» bên dưới (mỗi dòng = một tab: tên tab + chọn bao nhiêu tour cũng được; tắt «active» để ẩn tab).' ),
			$t( 'sp_td', 'Tiêu đề khối gợi ý', '✨ Tour được chọn nhiều', 50 ),
			$t( 'sp_nut', 'Nút trên thẻ gợi ý', 'Đặt ngay', 50 ),
			$t( 'kv_1', 'Nút lọc · tất cả (số tour tự thêm)', 'Tất cả' ),
			$t( 'kv_2', 'Nút lọc · Nam Đảo', '🏝️ Nam Đảo' ),
			$t( 'kv_3', 'Nút lọc · Bắc Đảo', '⭐ Bắc Đảo', 34, array( 'instructions' => 'Tour thuộc Nam / Bắc Đảo: ô «Khu vực (trang danh mục)» trong tab ① của từng tour.' ) ),
			$tab( 3, '③ Lưới tour' ),
			$t( 'luoi_1', 'Chữ sau «Đang hiển thị X / Y»', 'chương trình Tour Phú Quốc trong ngày', 50 ),
			$t( 'luoi_2', 'Dòng ghi chú bên phải', 'Giá niêm yết, dịch vụ bao gồm và phụ thu ghi rõ trên trang từng tour', 50 ),
			$t( 'gia_nhan', 'Nhãn trên giá', 'Giá trọn gói/khách', 50 ),
			$t( 'nut_dat', 'Nút trên thẻ tour (máy tính)', 'Đặt tour ngay', 25 ),
			$t( 'nut_dat_dd', 'Nút trên thẻ tour (điện thoại, chữ ngắn)', 'Đặt ngay', 25 ),
			$t( 'ngung', 'Thẻ tour ngưng bán · chữ thay giá', 'Ngưng bán', 25, array( 'instructions' => 'Tour nào ngưng bán: bật ô «Ngưng bán» ở tab ① của tour.' ) ),
			$t( 'nut_xem', 'Thẻ tour ngưng bán · chữ nút', 'Xem tour', 25 ),
			$t( 'trong_td', 'Khi lọc không ra tour · tiêu đề', 'Không tìm thấy tour phù hợp', 50 ),
			array( 'key' => $k( 'trong_mt' ), 'label' => 'Khi lọc không ra tour · mô tả', 'name' => 'rt_dm_trong_mt', 'type' => 'textarea', 'rows' => 2, 'new_lines' => '', 'placeholder' => 'Quý khách vui lòng chọn lại khu vực hoặc xóa từ khóa tìm kiếm để xem toàn bộ chương trình trong ngày.', 'wrapper' => array( 'width' => '50' ) ),
			$tab( 4, '④ Cam kết' ),
			$t( 'ck_nhan', 'Nhãn nhỏ', '🌿 Cam kết của Rooty Trip', 30 ),
			$t( 'ck_td', 'Tiêu đề (H2)', 'Vì sao du khách chọn Tour trong ngày của Rooty Trip?', 70 ),
			array( 'key' => $k( 'ck_mt' ), 'label' => 'Mô tả', 'name' => 'rt_dm_ck_mt', 'type' => 'textarea', 'rows' => 2, 'new_lines' => '', 'placeholder' => 'Rooty Trip trực tiếp tổ chức và điều hành tour tại Phú Quốc, lịch trình và giá niêm yết rõ trên từng trang tour.' ),
			array( 'key' => $k( 'ck_ds' ), 'label' => 'Các ô cam kết (kéo để đổi thứ tự)', 'name' => 'rt_dm_ck_ds', 'type' => 'repeater', 'layout' => 'table', 'button_label' => '+ Thêm ô',
				'instructions' => 'Để trống cả danh sách = hiện 4 ô mặc định (Chụp hình & Flycam · Đưa đón tận nơi · Giá rõ ràng · Hoàn hủy theo chính sách). Chỉ ghi điều có thật, có nguồn; chính sách hoàn hủy phải khớp trang chính sách.',
				'sub_fields'   => array(
					array( 'key' => $k( 'ck_anh' ), 'label' => 'Ảnh biểu tượng (vuông, nền trong)', 'name' => 'anh', 'type' => 'image', 'return_format' => 'id', 'preview_size' => 'thumbnail', 'library' => 'all', 'wrapper' => array( 'width' => '14' ) ),
					array( 'key' => $k( 'ck_icon' ), 'label' => 'Hoặc emoji (khi không có ảnh)', 'name' => 'icon', 'type' => 'text', 'placeholder' => '📸', 'instructions' => 'Windows: bấm phím Windows + dấu chấm (.) để chọn emoji.', 'wrapper' => array( 'width' => '14' ) ),
					array( 'key' => $k( 'ck_ten' ), 'label' => 'Tiêu đề (H3)', 'name' => 'tieu_de', 'type' => 'text', 'wrapper' => array( 'width' => '28' ) ),
					array( 'key' => $k( 'ck_noi' ), 'label' => 'Nội dung', 'name' => 'mo_ta', 'type' => 'textarea', 'rows' => 2, 'new_lines' => '' ),
				),
			),
		),
	) );
} );

/** Chữ trang danh mục: ô quản trị của trang, trống thì dùng chữ mặc định. */
function rooty_tnd_dm_chu( $page, $ten, $mac ) {
	$v = trim( (string) get_field( 'rt_dm_' . $ten, $page ) );
	return '' !== $v ? $v : $mac;
}

/** Một thẻ tour cho trang danh mục (dữ liệu từ ô theme + CMS giá của tour). */
function rooty_tnd_dm_the( $pid ) {
	$ten = html_entity_decode( get_the_title( $pid ), ENT_QUOTES, 'UTF-8' );
	$goi = function_exists( 'rooty_tnd_goi' ) ? rooty_tnd_goi( $pid ) : array();
	$g   = array( 'nl' => 0, 'goc' => 0 );
	foreach ( $goi as $x ) { // gói đầu có giá (thường là tour ghép)
		if ( $x['nl'] > 0 ) {
			$g = $x;
			break;
		}
	}
	$wc = function_exists( 'wc_get_product' ) ? wc_get_product( $pid ) : null;
	if ( ! $g['nl'] && $wc && (float) $wc->get_price() > 0 ) { // gói chưa nhập giá → giá WooCommerce (trang cũ đang hiện)
		$g = array( 'nl' => (int) $wc->get_price(), 'goc' => (int) $wc->get_regular_price() );
	}
	$cfg = function_exists( 'rooty_tnd_cfg' ) ? rooty_tnd_cfg( $pid ) : null;
	$goc = 0;
	if ( $g['nl'] && $cfg && $cfg['b2c'] && ( ! $cfg['b2c_den'] || wp_date( 'Y-m-d' ) <= $cfg['b2c_den'] ) ) {
		$goc = $g['nl'] + $cfg['b2c']; // giá gạch = giá bán + ưu đãi B2C (như trang tour)
	} elseif ( ! empty( $g['goc'] ) && $g['goc'] > $g['nl'] ) {
		$goc = $g['goc'];
	}
	$hl = array();
	foreach ( (array) get_field( 'endow_single_product', $pid ) as $r ) {
		if ( is_array( $r ) && '' !== trim( (string) ( $r['title_endow_single_product'] ?? '' ) ) ) {
			$hl[] = trim( wp_strip_all_tags( $r['title_endow_single_product'] ) );
		}
	}
	// giờ đi – về = mốc giờ đầu / cuối của lịch trình (như trang tour); ô «Giờ tour» của theme chỉ dùng khi có dạng giờ
	$moc = '';
	foreach ( function_exists( 'rooty_tnd_muc' ) ? rooty_tnd_muc( $pid ) : array() as $m ) {
		$moc .= (string) ( $m['normal_list_desc_single_product'] ?? '' );
		foreach ( (array) ( $m['faqs_list_desc_single_product'] ?? array() ) as $b ) {
			$moc .= is_array( $b ) ? (string) ( $b['desc_faqs_list_desc_single_product'] ?? '' ) : '';
		}
	}
	$tg = function_exists( 'rooty_tnd_gio_html' ) ? rooty_tnd_gio_html( rooty_tnd_moc( wpautop( $moc ) ) ) : '';
	$o  = trim( wp_strip_all_tags( (string) get_field( 'time_single_product', $pid ) ) );
	if ( ! $tg && preg_match( '/\d{1,2}[:h]\d{2}/', $o ) ) {
		$tg = $o;
	}
	$gio = preg_match( '/(\d{1,2})[:h]/', $tg, $m ) ? (int) $m[1] : 8;
	$kv  = function_exists( 'rooty_tnd_vi' ) ? (string) get_field( 'rt_bt_kv', rooty_tnd_vi( $pid ) ) : ''; // chọn tay ở CMS tour (tab ①)
	$tvi = function_exists( 'rooty_tnd_vi' ) ? html_entity_decode( get_the_title( rooty_tnd_vi( $pid ) ), ENT_QUOTES, 'UTF-8' ) : $ten; // đoán khu vực theo tên tiếng Việt
	$bac = 'bac-dao' === $kv || ( '' === $kv ) && (bool) preg_match( '/bắc đảo|rạch vẹm|vinwonders|safari|grand world|gành dầu|cửa cạn/iu', $tvi ) && ! preg_match( '/đảo phú quốc và cáp treo|cano|nam đảo/iu', $tvi );
	$img = get_the_post_thumbnail_url( $pid, 'large' );
	$alt = trim( (string) get_post_meta( (int) get_post_thumbnail_id( $pid ), '_wp_attachment_image_alt', true ) ) ?: $ten;
	return array(
		'id'   => (int) $pid,
		'ten'  => $ten,
		'url'  => get_permalink( $pid ),
		'img'  => $img ? $img : '',
		'alt'  => $alt,
		'tg'   => $tg,
		'ca'   => $gio >= 13 ? 'afternoon' : 'morning',
		'kv'   => $bac ? 'bac-dao' : 'nam-dao',
		'hl'   => array_slice( $hl, 0, 3 ),
		'gia'  => (int) $g['nl'],
		'goc'  => (int) $goc,
		'ngung' => function_exists( 'rooty_tnd_vi' ) && (bool) get_field( 'rt_bt_ngung', rooty_tnd_vi( $pid ) ), // ô «Ngưng bán» tab ① của tour
	);
}

/** HTML giá của thẻ (giá gạch + % giảm như mẫu). */
function rooty_tnd_dm_gia( $t, $ngung = 'Ngưng bán' ) {
	if ( ! empty( $t['ngung'] ) ) {
		return '<span class="price-sale price-ngung">' . esc_html( $ngung ) . '</span>'; // chỉ tour bật «Ngưng bán» — chị Hân 24/12/2026
	}
	if ( ! $t['gia'] ) {
		return '<span class="price-sale">Liên hệ</span>';
	}
	$o = '';
	if ( $t['goc'] > $t['gia'] ) {
		$o = '<div class="price-old-row"><span class="price-old">' . esc_html( rooty_tnd_tien( $t['goc'] ) ) . '</span><span class="discount-tag">-' . (int) round( ( $t['goc'] - $t['gia'] ) / $t['goc'] * 100 ) . '%</span></div>';
	}
	return $o . '<span class="price-sale">' . esc_html( rooty_tnd_tien( $t['gia'] ) ) . '</span>';
}

function rooty_tnd_dm_trang( $page ) {
	$vi   = (int) apply_filters( 'wpml_object_id', $page, 'page', true, 'vi' );
	$h1   = trim( wp_strip_all_tags( (string) get_field( 'title_product_page', $page ) ) ) ?: get_the_title( $page );
	$mota = trim( wp_strip_all_tags( (string) get_post_meta( $page, 'rank_math_description', true ) ) );
	$term = get_field( 'mona_page_tour_cat', $vi ); // danh sách + thứ tự theo bản tiếng Việt; bản dịch đổi sang sản phẩm dịch tương ứng
	$ngu  = defined( 'ICL_LANGUAGE_CODE' ) ? (string) ICL_LANGUAGE_CODE : 'vi';
	$dich = function ( $id ) use ( $ngu ) { // sản phẩm ở ngôn ngữ đang xem (chưa dịch → bỏ)
		if ( 'vi' === $ngu ) {
			return (int) $id;
		}
		$t = (int) apply_filters( 'wpml_object_id', (int) $id, 'product', false, $ngu );
		return $t && 'publish' === get_post_status( $t ) ? $t : 0;
	};
	$term = is_array( $term ) ? reset( $term ) : $term;
	$tid  = is_object( $term ) ? $term->term_id : (int) $term;
	$ids  = $tid ? get_posts( array(
		'post_type'      => 'product',
		'post_status'    => 'publish',
		'posts_per_page' => 60,
		'fields'         => 'ids',
		'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
		'tax_query'      => array( array( 'taxonomy' => 'product_cat', 'field' => 'term_id', 'terms' => $tid ) ), // phpcs:ignore
	) ) : array();
	// Thứ tự theo trang «Re-order» (plugin ReOrder Post Within Categories: meta «_rpwc2» = mã danh mục, xếp theo meta_id) như trang danh mục cũ — chị Hân 22/12/2026
	if ( $ids ) {
		global $wpdb;
		$hang = array_flip( array_map( 'intval', (array) $wpdb->get_col( $wpdb->prepare( "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_rpwc2' AND meta_value = %s ORDER BY meta_id ASC", (string) (int) apply_filters( 'wpml_object_id', $tid, 'product_cat', true, 'vi' ) ) ) ) );
		if ( $hang ) {
			$goc = array_flip( $ids );
			usort( $ids, function ( $a, $b ) use ( $hang, $goc ) {
				$va = rooty_tnd_vi( $a ); // bản dịch: WPML đổi danh mục sang bản dịch → so theo mã tiếng Việt của sản phẩm
				$vb = rooty_tnd_vi( $b );
				$x  = isset( $hang[ $va ] ) ? $hang[ $va ] : PHP_INT_MAX;
				$y  = isset( $hang[ $vb ] ) ? $hang[ $vb ] : PHP_INT_MAX;
				return $x === $y ? $goc[ $a ] <=> $goc[ $b ] : $x <=> $y;
			} );
		}
	}
	$ds = array();
	foreach ( $ids as $id ) {
		if ( function_exists( 'rooty_tnd_la' ) && ! rooty_tnd_la( $id ) ) {
			continue; // mọi tour trong ngày đang đăng, kể cả tour chưa có giá (thẻ hiện «Liên hệ») — chị Hân 24/12/2026
		}
		$cur = $dich( $id );
		if ( $cur ) {
			$ds[] = rooty_tnd_dm_the( $cur );
		}
	}
	$dem = array( 'nam-dao' => 0, 'bac-dao' => 0 );
	$nut = function_exists( 'rooty_tnd_opt' ) ? rooty_tnd_opt()['kv'] : array( 'all' => 'Tất cả', 'nam-dao' => '🏝️ Nam Đảo', 'bac-dao' => '⭐ Bắc Đảo' );
	foreach ( $ds as $t ) {
		$dem[ $t['kv'] ]++;
	}
	$c   = function ( $ten, $mac ) use ( $page ) {
		return rooty_tnd_dm_chu( $page, $ten, $mac );
	};
	$nut = array( 'all' => $c( 'kv_1', $nut['all'] ), 'nam-dao' => $c( 'kv_2', $nut['nam-dao'] ), 'bac-dao' => $c( 'kv_3', $nut['bac-dao'] ) ); // ô trang → (cũ) Cài đặt tour trong ngày → mặc định
	$ck  = array();
	foreach ( (array) get_field( 'rt_dm_ck_ds', $page ) as $r ) {
		if ( is_array( $r ) && '' !== trim( (string) ( $r['tieu_de'] ?? '' ) ) ) {
			$ck[] = array( trim( (string) ( $r['icon'] ?? '' ) ), trim( $r['tieu_de'] ), trim( (string) ( $r['mo_ta'] ?? '' ) ), (int) ( $r['anh'] ?? 0 ) );
		}
	}
	if ( ! $ck ) {
		$ck = array(
			array( '📸', 'Chụp hình & Flycam', 'Tour cano đảo có chụp hình và quay flycam theo dịch vụ bao gồm của từng tour.' ),
			array( '🚐', 'Đưa đón tận nơi', 'Xe đón trả tại khách sạn trong khu vực đón của từng tour; phụ thu đón ngoài khu vực ghi rõ khi đặt.' ),
			array( '🧾', 'Giá rõ ràng', 'Giá, dịch vụ bao gồm và không bao gồm ghi rõ trên trang từng tour; tạm tính hiện ngay khi chọn ngày và số khách.' ),
			array( '🛡️', 'Hoàn hủy theo chính sách', 'Tour trong ngày hủy trước 22h ngày trước ngày đi được miễn phí; hủy sau mốc này thu 100%.' ),
		);
	}
	// Khối gợi ý: nhóm «product_hot» của trang (đang bật)
	$nhom = array();
	$hot = (array) get_field( 'product_hot', $page );
	if ( ! array_filter( $hot ) && $vi !== (int) $page ) {
		$hot = (array) get_field( 'product_hot', $vi ); // bản dịch chưa nhập «Sản phẩm nổi bật» → dùng nhóm của bản tiếng Việt (tour đổi sang bản dịch)
	}
	foreach ( $hot as $r ) {
		if ( ! is_array( $r ) || empty( $r['active_product_hot'] ) ) {
			continue;
		}
		$the = array();
		foreach ( (array) ( $r['list_product_hot'] ?? array() ) as $p ) {
			$pid = is_object( $p ) ? $p->ID : (int) $p;
			$pid = $pid ? $dich( rooty_tnd_vi( $pid ) ) : 0;
			if ( $pid && 'publish' === get_post_status( $pid ) ) {
				$the[] = rooty_tnd_dm_the( $pid );
			}
		}
		if ( $the ) {
			$nhom[] = array( 'ten' => trim( wp_strip_all_tags( (string) ( $r['title_produce_hot'] ?? '' ) ) ), 'mo' => trim( wp_strip_all_tags( (string) ( $r['desc_produce_hot'] ?? '' ) ) ), 'the' => $the );
		}
	}
	// Nội dung SEO = nội dung chính của trang (post_content, trang cũ hiện ngay dưới khối nổi bật) + ô «content_tour_page» — giữ đủ chữ trang cũ
	$seo = apply_filters( 'the_content', (string) get_post_field( 'post_content', $page ) ) . apply_filters( 'the_content', (string) get_field( 'content_tour_page', $page ) );
	$seo = preg_replace( '#<(/?)h1\b#i', '<$1h2', $seo ); // trang chỉ một H1
	$anh = array_values( array_filter( array_slice( $ds, 0, 3 ), function ( $t ) { return $t['img']; } ) );
	$the_html = function ( $t, $lop = 'card' ) use ( $c ) {
		$hl = '';
		foreach ( $t['hl'] as $x ) {
			$hl .= '<li><span class="check-mark">✓</span><span>' . esc_html( $x ) . '</span></li>';
		}
		$kv = 'bac-dao' === $t['kv'] ? 'Bắc Đảo' : 'Nam Đảo';
		if ( 'spot' === $lop ) { // thẻ gọn: ảnh trái, chữ phải, giá + nút dưới (mẫu chị Hân 22/12/2026)
			return '<article class="sp-card"><div class="sp-top"><a class="sp-thumb" href="' . esc_url( $t['url'] ) . '">' . ( $t['img'] ? '<img src="' . esc_url( $t['img'] ) . '" alt="' . esc_attr( $t['alt'] ) . '" loading="lazy">' : '' ) . '</a>'
				. '<div class="sp-info"><div class="sp-meta">📍 ' . $kv . ( $t['tg'] ? ' • 🕒 ' . esc_html( $t['tg'] ) : '' ) . '</div>'
				. '<h3 class="sp-title"><a href="' . esc_url( $t['url'] ) . '">' . esc_html( $t['ten'] ) . '</a></h3>'
				. ( $t['hl'] ? '<p class="sp-feat">✓ ' . esc_html( implode( ' • ', $t['hl'] ) ) . '</p>' : '' ) . '</div></div>'
				. '<div class="sp-bottom"><div class="sp-price">' . rooty_tnd_dm_gia( $t, $c( 'ngung', 'Ngưng bán' ) ) . '</div><a class="sp-btn" href="' . esc_url( $t['url'] ) . '">' . esc_html( $c( 'sp_nut', 'Đặt ngay' ) ) . '</a></div></article>';
		}
		return '<article class="tour-card" data-kv="' . esc_attr( $t['kv'] ) . '" data-ca="' . esc_attr( $t['ca'] ) . '" data-chu="' . esc_attr( mb_strtolower( $t['ten'] . ' ' . implode( ' ', $t['hl'] ) ) ) . '"><div>'
			. '<a class="card-media" href="' . esc_url( $t['url'] ) . '">' . ( $t['img'] ? '<img src="' . esc_url( $t['img'] ) . '" alt="' . esc_attr( $t['alt'] ) . '" loading="lazy">' : '' )
			. '<div class="card-meta-pill"><span>📍 ' . $kv . '</span>' . ( $t['tg'] ? '<span style="opacity:.5">•</span><span>🕒 ' . esc_html( $t['tg'] ) . '</span>' : '' ) . '</div></a>'
			. '<div class="card-body"><a href="' . esc_url( $t['url'] ) . '" style="display:block;color:inherit;text-decoration:none"><h3 class="card-title">' . esc_html( $t['ten'] ) . '</h3></a><ul class="card-highlights">' . $hl . '</ul></div></div>'
			. '<div class="card-footer"><div><span class="price-label">' . esc_html( $c( 'gia_nhan', 'Giá trọn gói/khách' ) ) . '</span>' . rooty_tnd_dm_gia( $t, $c( 'ngung', 'Ngưng bán' ) ) . '</div><a class="btn-book" href="' . esc_url( $t['url'] ) . '">' . ( empty( $t['ngung'] ) ? '<span class="nut-pc">' . esc_html( $c( 'nut_dat', 'Đặt tour ngay' ) ) . '</span><span class="nut-dd">' . esc_html( $c( 'nut_dat_dd', 'Đặt ngay' ) ) . '</span>' : esc_html( $c( 'nut_xem', 'Xem tour' ) ) ) . '</a></div></article>';
	};
	ob_start();
	?>
<div class="rt-v2 rt-dm">
  <section id="top" class="rt-banner-1"><div class="rt-b1-wrap">
    <div class="rt-b1-grid">
      <div>
        <div class="rt-b1-badge"><?php echo esc_html( $c( 'nhan', '✨ TOUR TRONG NGÀY PHÚ QUỐC' ) ); ?></div>
        <h1 class="rt-b1-title"><?php echo esc_html( $h1 ); ?></h1>
        <?php if ( $mota ) : ?><p class="rt-b1-desc"><?php echo esc_html( $mota ); ?></p><?php endif; ?>
        <div class="rt-b1-stats">
          <div class="rt-b1-stat"><strong><?php echo count( $ds ); ?></strong><span><?php echo esc_html( $c( 'so_1', 'Tour trong ngày' ) ); ?></span></div>
          <div class="rt-b1-stat"><strong><?php echo (int) $dem['nam-dao']; ?></strong><span><?php echo esc_html( $c( 'so_2', 'Tour Nam Đảo' ) ); ?></span></div>
          <div class="rt-b1-stat"><strong><?php echo (int) $dem['bac-dao']; ?></strong><span><?php echo esc_html( $c( 'so_3', 'Tour Bắc Đảo' ) ); ?></span></div>
        </div>
      </div>
      <?php if ( $anh ) : ?><div class="rt-b1-collage"><?php foreach ( $anh as $k => $t ) : ?><a class="rt-b1-card<?php echo $k ? '' : ' large'; ?>" href="<?php echo esc_url( $t['url'] ); ?>" aria-label="<?php echo esc_attr( $t['ten'] ); ?>"><img src="<?php echo esc_url( $t['img'] ); ?>" alt="<?php echo esc_attr( $t['alt'] ); ?>"><span class="rt-b1-hover-cta" aria-hidden="true">Xem tour →</span></a><?php endforeach; ?></div><?php endif; ?>
    </div>
    <form class="rt-b1-search" data-dm-tim aria-label="Tìm tour trong ngày">
      <div class="rt-b1-tabs">
        <button type="button" class="rt-b1-tab" data-kv-nut="all" aria-pressed="true"><?php echo esc_html( $c( 'tim_1', '🧭 Tất cả Tour Trong Ngày' ) ); ?></button>
        <button type="button" class="rt-b1-tab" data-kv-nut="nam-dao" aria-pressed="false"><?php echo esc_html( $c( 'tim_2', '🚤 Tour Nam Đảo' ) ); ?> (<?php echo (int) $dem['nam-dao']; ?>)</button>
        <button type="button" class="rt-b1-tab" data-kv-nut="bac-dao" aria-pressed="false"><?php echo esc_html( $c( 'tim_3', '🌴 Tour Bắc Đảo' ) ); ?> (<?php echo (int) $dem['bac-dao']; ?>)</button>
      </div>
      <div class="rt-b1-fields">
        <div class="rt-b1-field"><label for="dm-kv"><?php echo esc_html( $c( 'o_kv', 'Tuyến khu vực' ) ); ?></label><select id="dm-kv" data-dm-kv><option value="all"><?php echo esc_html( $c( 'kv_tat', 'Tất cả tuyến Phú Quốc' ) ); ?> (<?php echo count( $ds ); ?> tour)</option><option value="nam-dao">Nam Đảo (<?php echo (int) $dem['nam-dao']; ?> tour)</option><option value="bac-dao">Bắc Đảo (<?php echo (int) $dem['bac-dao']; ?> tour)</option></select></div>
        <div class="rt-b1-field"><label for="dm-ca"><?php echo esc_html( $c( 'o_ca', 'Khung giờ khởi hành' ) ); ?></label><select id="dm-ca" data-dm-ca><option value="all"><?php echo esc_html( $c( 'ca_tat', 'Mọi khung giờ' ) ); ?></option><option value="morning"><?php echo esc_html( $c( 'ca_sang', 'Buổi sáng – Cả ngày' ) ); ?></option><option value="afternoon"><?php echo esc_html( $c( 'ca_chieu', 'Buổi chiều – Tối' ) ); ?></option></select></div>
        <div class="rt-b1-field"><label for="dm-q"><?php echo esc_html( $c( 'o_q', 'Tìm tên tour / đảo muốn đi' ) ); ?></label><input id="dm-q" type="search" data-dm-q placeholder="<?php echo esc_attr( $c( 'goi_y', 'VD: 3 đảo, Hòn Thơm, Rạch Vẹm…' ) ); ?>"></div>
        <button type="submit" class="rt-b1-btn"><?php echo esc_html( $c( 'nut_tim', '🔍 Tìm Tour Ngay' ) ); ?></button>
      </div>
    </form>
  </div></section>
  <?php if ( $nhom ) : ?>
  <section id="sec-spotlight" class="sp-wrap"><div class="container"><div class="spotlight-box"><?php // tab + tour: ô «Sản phẩm nổi bật» (product_hot) của trang, thêm / bớt nhóm và tour trong quản trị ?>
    <div class="sp-header">
      <h2 class="sp-heading"><?php echo esc_html( $c( 'sp_td', '✨ Tour được chọn nhiều' ) ); ?></h2>
      <div class="sp-tabs" role="tablist"><?php foreach ( $nhom as $k => $n ) : ?><button type="button" class="sp-tab<?php echo $k ? '' : ' active'; ?>" data-sp-nut="<?php echo (int) $k; ?>"><?php echo esc_html( $n['ten'] ); ?></button><?php endforeach; ?></div>
    </div>
    <?php foreach ( $nhom as $k => $n ) : ?><div class="sp-grid" data-sp="<?php echo (int) $k; ?>"<?php echo $k ? ' hidden' : ''; ?>><?php foreach ( $n['the'] as $t ) { echo $the_html( $t, 'spot' ); } // phpcs:ignore ?></div><?php endforeach; ?>
  </div></div></section>
  <?php endif; ?>
  <div id="tour-filters" class="filter-bar-wrap"><div class="container filter-bar">
    <div class="region-pills"><?php // chị Hân 22/12/2026: thanh lọc chỉ 3 nút khu vực; tên nút sửa ở «Cài đặt tour trong ngày» ?>
      <button type="button" class="pill-btn active" data-kv-nut="all"><?php echo esc_html( $nut['all'] ); ?> (<?php echo count( $ds ); ?>)</button>
      <button type="button" class="pill-btn" data-kv-nut="nam-dao"><?php echo esc_html( $nut['nam-dao'] ); ?> (<?php echo (int) $dem['nam-dao']; ?>)</button>
      <button type="button" class="pill-btn" data-kv-nut="bac-dao"><?php echo esc_html( $nut['bac-dao'] ); ?> (<?php echo (int) $dem['bac-dao']; ?>)</button>
    </div>
  </div></div>
  <main id="sec-catalog" class="catalog-section"><div class="container">
    <div class="catalog-meta"><span>Đang hiển thị <strong data-dm-dem><?php echo count( $ds ); ?></strong> / <?php echo count( $ds ); ?> <?php echo esc_html( $c( 'luoi_1', 'chương trình Tour Phú Quốc trong ngày' ) ); ?></span><span><?php echo esc_html( $c( 'luoi_2', 'Giá niêm yết, dịch vụ bao gồm và phụ thu ghi rõ trên trang từng tour' ) ); ?></span></div>
    <div class="tours-grid" data-dm-luoi><?php foreach ( $ds as $t ) { echo $the_html( $t ); } // phpcs:ignore ?></div>
    <div class="empty-state" data-dm-trong><div style="font-size:36px;margin-bottom:10px;">🏝️</div><h3 style="font-size:18px;font-weight:800;color:#0F172A;margin-bottom:6px;"><?php echo esc_html( $c( 'trong_td', 'Không tìm thấy tour phù hợp' ) ); ?></h3><p style="font-size:13.5px;color:#64748B;max-width:440px;margin:0 auto 16px;"><?php echo esc_html( $c( 'trong_mt', 'Quý khách vui lòng chọn lại khu vực hoặc xóa từ khóa tìm kiếm để xem toàn bộ chương trình trong ngày.' ) ); ?></p><button type="button" class="btn-book" data-dm-xoa>↺ Xem tất cả <?php echo count( $ds ); ?> tour</button></div>
  </div></main>
  <section id="sec-trust" class="trust-section"><div class="container"><div class="trust-banner">
    <div class="trust-header"><span class="trust-badge"><?php echo esc_html( $c( 'ck_nhan', '🌿 Cam kết của Rooty Trip' ) ); ?></span><h2><?php echo esc_html( $c( 'ck_td', 'Vì sao du khách chọn Tour trong ngày của Rooty Trip?' ) ); ?></h2><p><?php echo esc_html( $c( 'ck_mt', 'Rooty Trip trực tiếp tổ chức và điều hành tour tại Phú Quốc, lịch trình và giá niêm yết rõ trên từng trang tour.' ) ); ?></p></div>
    <div class="trust-grid">
      <?php foreach ( $ck as $x ) : ?><div class="trust-item"><div class="trust-icon"><?php echo ! empty( $x[3] ) ? wp_get_attachment_image( $x[3], 'thumbnail', false, array( 'class' => 'rt-ck-anh', 'alt' => '', 'loading' => 'lazy' ) ) : esc_html( $x[0] ); ?></div><h3><?php echo esc_html( $x[1] ); ?></h3><p><?php echo esc_html( $x[2] ); ?></p></div><?php endforeach; ?>
    </div>
  </div></div></section>
  <?php if ( trim( wp_strip_all_tags( $seo ) ) ) : ?><section class="rt-dm-seo"><div class="container rtt-rich"><?php echo $seo; // phpcs:ignore ?></div></section><?php endif; ?>
</div>
	<?php
	return ob_get_clean();
}

// Trang danh mục «Tour Phú Quốc trong ngày» (trang 41 + bản dịch) — giao diện mới khi bật ở «Cài đặt tour trong ngày» (chị Hân 22/12/2026);
// chưa bật thì xem thử ?giao_dien=moi (noindex). Đã bật: URL / title / canonical / robots / schema theo Rank Math như cũ
add_action( 'template_redirect', function () {
	if ( is_admin() || ! is_page() || ! function_exists( 'rooty_tnd_opt' ) ) {
		return;
	}
	$id = get_queried_object_id();
	if ( ROOTY_TND_DM_TRANG !== (int) apply_filters( 'wpml_object_id', $id, 'page', true, 'vi' ) ) {
		return;
	}
	$o   = rooty_tnd_opt();
	$bat = $o['dm_bat'] && ( 'vi' === rooty_tnd_ng() || $o['dm_bat_ngoai'] );
	$xem = isset( $_GET['giao_dien'] ) && 'moi' === $_GET['giao_dien'];
	if ( isset( $_GET['giao_dien'] ) && 'cu' === $_GET['giao_dien'] ) {
		return; // ?giao_dien=cu: xem lại giao diện cũ để đối chiếu
	}
	if ( ! $bat && ! $xem ) {
		return;
	}
	if ( ! $bat ) {
		add_filter( 'rank_math/frontend/robots', function ( $r ) {
			$r['index'] = 'noindex';
			return $r;
		} );
	}
	get_header();
	echo rooty_tnd_dich_html( rooty_tnd_dm_trang( $id ) ); // phpcs:ignore — bản dịch: chữ khung dịch theo bảng
	?>
<link rel="stylesheet" id="rt-dm-font" href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap"><!-- font giao diện: trang danh mục chưa nạp, tên tour hiện font dự phòng (chị Hân 31/12/2026) -->
<style id="rt-dm-css">
<?php echo <<<'RTTND'
/* Trang danh mục «Tour trong ngày» giao diện mới — CSS lấy nguyên từ bản mẫu netlify (reports/trang-moi-local/tour-phu-quoc-trong-ngay, khối rt-v2-css), mọi quy tắc nằm trong .rt-v2 */
.rt-v2{
      --brand-primary: #31827b;
      --brand-hover: #266862;
      --brand-dark: #122226;
      --brand-soft: #eef6f5;
      --brand-border: #c9e1de;
      --brand-accent: #E0A100;
      --brand-accent-hover: #C99000;
      --brand-cream: #fff7ed;
      --brand-cream-border: #fed7aa;
      --badge-gold: #fcd34d;
      --ink-title: #0F172A;
      --ink-body: #475569;
      --ink-muted: #64748B;
      --ink-light: #94A3B8;
      --surface-bg: #F8FAFC;
      --surface-card: #FFFFFF;
      --surface-line: #E2E8F0;
      --radius-card: 18px;
      --shadow-card: 0 4px 20px -2px rgba(15, 23, 42, 0.06);
      --shadow-card-hover: 0 18px 36px -8px rgba(50, 104, 91, 0.18);
    }.rt-v2 *, .rt-v2 *::before, .rt-v2 *::after{
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }.rt-v2{
      scroll-behavior: smooth;
    }.rt-v2{
      font-family: 'Be Vietnam Pro', -apple-system, BlinkMacSystemFont, sans-serif;
      color: var(--ink-body);
      background-color: var(--surface-bg);
      line-height: 1.55;
      -webkit-font-smoothing: antialiased;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }.rt-v2 h1, .rt-v2 h2, .rt-v2 h3, .rt-v2 h4, .rt-v2 .font-heading{
      font-family: 'Be Vietnam Pro', 'Be Vietnam Pro', sans-serif;
      color: var(--ink-title);
    }.rt-v2 a{
      text-decoration: none;
      color: inherit;
    }.rt-v2 button{
      font-family: inherit;
      cursor: pointer;
      border: none;
      background: none;
    }.rt-v2 img{
      display: block;
      max-width: 100%;
    }.rt-v2 .container{
      max-width: 1240px;
      margin: 0 auto;
      padding: 0 16px;
    }@media (min-width: 640px){.rt-v2 .container{
        padding: 0 24px;
      }}.rt-v2 .logo-mark{
      width: 40px;
      height: 40px;
      border-radius: 12px;
      background: linear-gradient(135deg, #31827b 0%, #122226 100%);
      color: #FFFFFF;
      font-family: 'Be Vietnam Pro', sans-serif;
      font-weight: 800;
      font-size: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      box-shadow: 0 4px 10px rgba(50, 104, 91, 0.25);
    }.rt-v2 .rt-banner-1{
      background: linear-gradient(135deg, #266862 0%, #31827b 55%, #31827b 100%);
      padding: 44px 20px 52px;
      color: #fff;
    }.rt-v2 .rt-banner-1 :is(h1, .rt-v2 button, .rt-v2 input, .rt-v2 select){ font-family: 'Be Vietnam Pro', sans-serif; }.rt-v2 .rt-b1-wrap{ max-width: 1200px; margin: 0 auto; }.rt-v2 .rt-b1-grid{ display: grid; grid-template-columns: minmax(0, 1.05fr) minmax(0, 1fr); gap: 32px; align-items: center; }.rt-v2 .rt-b1-badge{
      display: inline-flex; align-items: center; gap: 6px;
      background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.2);
      color: #fcd34d; font-size: 12px; font-weight: 700; letter-spacing: 0.5px;
      padding: 6px 14px; border-radius: 999px; margin-bottom: 16px;
    }.rt-v2 .rt-b1-title{ font-size: 38px; line-height: 1.22; font-weight: 800; margin: 0 0 14px; color: #fff; }.rt-v2 .rt-b1-title span{ color: #fcd34d; }.rt-v2 .rt-b1-desc{ font-size: 15px; line-height: 1.65; color: rgba(255,255,255,0.88); margin: 0 0 24px; }.rt-v2 .rt-b1-stats{ display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; }.rt-v2 .rt-b1-stat{ background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.16); border-radius: 14px; padding: 14px 16px; }.rt-v2 .rt-b1-stat strong{ display: block; font-size: 20px; font-weight: 800; color: #fcd34d; margin-bottom: 2px; }.rt-v2 .rt-b1-stat span{ font-size: 12.5px; color: rgba(255,255,255,0.85); }.rt-v2 .rt-b1-collage{
      display: grid; grid-template-columns: minmax(0, 1.15fr) minmax(0, 1fr);
      grid-template-rows: repeat(2, 165px); gap: 14px;
    }.rt-v2 .rt-banner-1 .rt-b1-card{
      position: relative; border-radius: 18px; overflow: hidden;
      border: 2px solid rgba(255,255,255,0.22); display: block;
      background: #266862; box-shadow: 0 14px 30px rgba(0,0,0,0.22);
    }.rt-v2 .rt-b1-card.large{ grid-row: 1 / 3; }.rt-v2 .rt-b1-card img{ width: 100%; height: 100%; object-fit: cover; display: block; transition: transform 0.45s ease; }.rt-v2 .rt-b1-card:hover img{ transform: scale(1.06); }.rt-v2 .rt-b1-hover-cta{
      position: absolute; bottom: 12px; right: 12px;
      background: var(--brand-primary); color: #fff;
      font-size: 12px; font-weight: 700; padding: 7px 14px; border-radius: 999px;
      opacity: 0; transform: translateY(6px); transition: opacity 0.25s ease, transform 0.25s ease;
    }.rt-v2 .rt-b1-card:is(:hover, .rt-v2 :focus-visible) .rt-b1-hover-cta{ opacity: 1; transform: translateY(0); }.rt-v2 .rt-b1-search{
      margin-top: 28px; background: #fff; border-radius: 20px; padding: 18px 22px;
      color: #1e293b; box-shadow: 0 18px 40px rgba(0,0,0,0.18);
    }.rt-v2 .rt-b1-tabs{ display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 14px; align-items: center; }.rt-v2 .rt-banner-1 .rt-b1-tab{
      background: #f1f5f9; color: #334155; padding: 8px 16px;
      border-radius: 999px; font-size: 13px; font-weight: 700;
    }.rt-v2 .rt-banner-1 .rt-b1-tab[aria-pressed="true"]{ background: var(--brand-primary); color: #fff; }.rt-v2 .rt-b1-note{ margin-left: auto; font-size: 12px; color: #64748b; }.rt-v2 .rt-b1-fields{ display: grid; grid-template-columns: minmax(0, 1.2fr) minmax(0, 1fr) minmax(0, 1.2fr) auto; gap: 12px; align-items: end; }.rt-v2 .rt-b1-field label{ display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 5px; }.rt-v2 .rt-b1-field :is(select, .rt-v2 input){
      width: 100%; height: 44px; border: 1px solid #cbd5e1; border-radius: 12px;
      padding: 0 14px; font-size: 13.5px; color: #0f172a; background: #fff;
    }.rt-v2 .rt-banner-1 .rt-b1-btn{
      height: 44px; padding: 0 24px; border-radius: 12px; background: var(--brand-primary);
      color: #fff; font-size: 14px; font-weight: 700; white-space: nowrap; transition: background 0.2s;
    }.rt-v2 .rt-banner-1 .rt-b1-btn:hover{ background: var(--brand-hover); }.rt-v2 .rt-banner-1 :is(button, .rt-v2 input, .rt-v2 select):focus-visible{ outline: 2px solid var(--brand-primary); outline-offset: 2px; }.rt-v2 .rt-banner-1 .rt-b1-card:focus-visible{ outline-color: #fff; }@media (max-width: 900px){.rt-v2 .rt-b1-grid, .rt-v2 .rt-b1-fields{ grid-template-columns: minmax(0, 1fr); }.rt-v2 .rt-b1-title{ font-size: 28px; }.rt-v2 .rt-b1-collage{ grid-template-rows: repeat(2, 140px); }.rt-v2 .rt-b1-note{ display: none; }}@media (max-width: 480px){.rt-v2 .rt-b1-stats{ gap: 8px; }.rt-v2 .rt-b1-stat{ padding: 10px 8px; }.rt-v2 .rt-b1-search{ padding: 16px; }}.rt-v2 .spotlight-section{
      padding: 28px 0 8px;
    }.rt-v2 .spotlight-box{
      background-color: var(--brand-cream);
      border: 1.5px solid var(--brand-cream-border);
      border-radius: 20px;
      padding: 22px 18px 24px;
      box-shadow: 0 10px 30px -8px rgba(225, 101, 22, 0.12);
    }@media (min-width: 768px){.rt-v2 .spotlight-box{
        padding: 26px 28px 28px;
      }}.rt-v2 .spotlight-header{
      display: flex;
      flex-direction: column;
      gap: 14px;
      margin-bottom: 20px;
    }@media (min-width: 860px){.rt-v2 .spotlight-header{
        flex-direction: row;
        align-items: center;
        justify-content: space-between;
      }}.rt-v2 .spotlight-title-group{
      display: flex;
      flex-direction: column;
      gap: 4px;
    }.rt-v2 .spotlight-kicker{
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 11.5px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: var(--brand-accent);
    }.rt-v2 .spotlight-heading{
      font-size: clamp(19.2px, 2.2vw, 23.68px);
      font-weight: 800;
      color: var(--ink-title);
      line-height: 1.25;
    }.rt-v2 .spotlight-tabs{
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background-color: #FFFFFF;
      padding: 5px;
      border-radius: 9999px;
      border: 1px solid var(--brand-cream-border);
      box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
      align-self: flex-start;
    }@media (min-width: 860px){.rt-v2 .spotlight-tabs{
        align-self: auto;
      }}.rt-v2 .spotlight-tab-btn{
      display: inline-flex;
      align-items: center;
      gap: 7px;
      padding: 9px 18px;
      border-radius: 9999px;
      font-family: 'Be Vietnam Pro', sans-serif;
      font-size: 13px;
      font-weight: 700;
      color: var(--ink-body);
      transition: all 0.2s ease;
      white-space: nowrap;
    }.rt-v2 .spotlight-tab-btn:hover{
      color: var(--brand-accent);
      background-color: rgba(255, 241, 229, 0.6);
    }.rt-v2 .spotlight-tab-btn.active{
      background-color: var(--brand-primary);
      color: #FFFFFF;
      box-shadow: 0 4px 12px rgba(50, 104, 91, 0.3);
    }.rt-v2 .spotlight-grid{
      display: grid;
      grid-template-columns: 1fr;
      gap: 18px;
    }@media (min-width: 720px){.rt-v2 .spotlight-grid{
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
      }}.rt-v2 .spotlight-card{
      background-color: #FFFFFF;
      border: 1.5px solid var(--brand-cream-border);
      border-radius: 16px;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      box-shadow: 0 6px 18px -4px rgba(15, 23, 42, 0.07);
      transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    }.rt-v2 .spotlight-card:hover{
      transform: translateY(-4px);
      border-color: var(--brand-accent);
      box-shadow: 0 16px 32px -8px rgba(225, 101, 22, 0.22);
    }.rt-v2 .spotlight-media{
      position: relative;
      aspect-ratio: 16 / 9;
      background-color: #122226;
      overflow: hidden;
      cursor: pointer;
    }.rt-v2 .spotlight-media img{
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.45s ease;
    }.rt-v2 .spotlight-card:hover .spotlight-media img{
      transform: scale(1.05);
    }.rt-v2 .spotlight-media::after{
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(to top, rgba(15, 23, 42, 0.72) 0%, transparent 55%);
      pointer-events: none;
    }.rt-v2 .spotlight-rank-pill{
      position: absolute;
      top: 10px;
      left: 10px;
      z-index: 2;
      display: inline-flex;
      align-items: center;
      gap: 5px;
      padding: 5px 11px;
      border-radius: 9999px;
      background: linear-gradient(135deg, #E0A100 0%, #C99000 100%);
      color: #FFFFFF;
      font-family: 'Be Vietnam Pro', sans-serif;
      font-size: 11px;
      font-weight: 800;
      box-shadow: 0 4px 12px rgba(225, 101, 22, 0.38);
    }.rt-v2 .spotlight-rank-pill.green{
      background: linear-gradient(135deg, #31827b 0%, #122226 100%);
      box-shadow: 0 4px 12px rgba(50, 104, 91, 0.35);
    }.rt-v2 .spotlight-bottom-pill{
      position: absolute;
      bottom: 10px;
      left: 10px;
      z-index: 2;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 4px 10px;
      border-radius: 9999px;
      background-color: rgba(15, 23, 42, 0.8);
      backdrop-filter: blur(4px);
      color: #FFFFFF;
      font-size: 11px;
      font-weight: 600;
    }.rt-v2 .spotlight-body{
      padding: 15px 16px 10px;
    }.rt-v2 .spotlight-card-title{
      font-size: 15.5px;
      font-weight: 800;
      color: var(--ink-title);
      line-height: 1.38;
      margin-bottom: 10px;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
      min-height: 43px;
      cursor: pointer;
      transition: color 0.2s;
    }.rt-v2 .spotlight-card:hover .spotlight-card-title{
      color: var(--brand-primary);
    }.rt-v2 .spotlight-highlights{
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 6px;
    }.rt-v2 .spotlight-highlights li{
      display: flex;
      align-items: flex-start;
      gap: 7px;
      font-size: 12.5px;
      color: var(--ink-body);
      line-height: 1.4;
    }.rt-v2 .spotlight-footer{
      margin: 0 16px;
      padding: 12px 0 15px;
      border-top: 1px dashed var(--brand-cream-border);
      display: flex;
      align-items: flex-end;
      justify-content: space-between;
      gap: 10px;
    }.rt-v2 .filter-bar-wrap{
      position: sticky;
      top: 0;
      z-index: 40;
      background-color: rgba(255, 255, 255, 0.98);
      backdrop-filter: blur(8px);
      border-top: 1px solid var(--surface-line);
      border-bottom: 1px solid var(--surface-line);
      margin-top: 18px;
      padding: 14px 0;
      box-shadow: 0 4px 16px -6px rgba(15, 23, 42, 0.06);
    }.rt-v2 .filter-bar{
      display: flex;
      flex-direction: column;
      gap: 12px;
    }@media (min-width: 1024px){.rt-v2 .filter-bar{
        flex-direction: row;
        align-items: center;
        justify-content: space-between;
      }}.rt-v2 .region-pills{
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 8px;
    }.rt-v2 .pill-btn{
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 9px 18px;
      border-radius: 9999px;
      background-color: #F1F5F9;
      color: #334155;
      font-size: 13.5px;
      font-weight: 600;
      transition: all 0.2s;
    }.rt-v2 .pill-btn:hover{
      background-color: var(--brand-soft);
      color: var(--brand-primary);
    }.rt-v2 .pill-btn.active{
      background-color: var(--brand-primary);
      color: #FFFFFF;
      font-weight: 700;
      box-shadow: 0 4px 12px rgba(50, 104, 91, 0.26);
    }.rt-v2 .filter-controls{
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 10px;
    }.rt-v2 .search-box{
      position: relative;
      flex: 1 1 200px;
      min-width: 195px;
    }.rt-v2 .search-box input{
      width: 100%;
      padding: 9px 14px 9px 35px;
      border-radius: 9999px;
      border: 1.5px solid var(--surface-line);
      background-color: var(--surface-bg);
      font-size: 13px;
      color: var(--ink-title);
      outline: none;
      transition: border-color 0.2s, background-color 0.2s;
    }.rt-v2 .search-box input:focus{
      border-color: var(--brand-primary);
      background-color: #FFFFFF;
    }.rt-v2 .search-icon{
      position: absolute;
      left: 12px;
      top: 50%;
      transform: translateY(-50%);
      font-size: 13px;
      color: var(--ink-muted);
      pointer-events: none;
    }.rt-v2 .timeslot-group{
      display: flex;
      align-items: center;
      gap: 8px;
    }.rt-v2 .timeslot-label{
      font-size: 13px;
      font-weight: 600;
      color: var(--ink-muted);
      white-space: nowrap;
    }.rt-v2 .custom-timeslot-dropdown{
      position: relative;
      min-width: 265px;
    }.rt-v2 .timeslot-trigger{
      width: 100%;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      padding: 9px 16px;
      border-radius: 9999px;
      border: 1.5px solid var(--surface-line);
      background-color: #FFFFFF;
      font-size: 13px;
      font-weight: 700;
      color: var(--ink-title);
      transition: all 0.2s ease;
    }.rt-v2 .timeslot-trigger:hover, .rt-v2 .custom-timeslot-dropdown.open .timeslot-trigger{
      border-color: var(--brand-primary);
      background-color: var(--brand-soft);
      color: var(--brand-primary);
      box-shadow: 0 4px 12px rgba(50, 104, 91, 0.12);
    }.rt-v2 .timeslot-trigger-left{
      display: flex;
      align-items: center;
      gap: 8px;
      min-width: 0;
    }.rt-v2 .timeslot-trigger-text{
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }.rt-v2 .timeslot-arrow{
      width: 15px;
      height: 15px;
      flex-shrink: 0;
      color: var(--ink-muted);
      transition: transform 0.22s ease, color 0.2s ease;
    }.rt-v2 .custom-timeslot-dropdown.open .timeslot-arrow{
      transform: rotate(180deg);
      color: var(--brand-primary);
    }.rt-v2 .timeslot-menu{
      position: absolute;
      top: calc(100% + 8px);
      right: 0;
      z-index: 45;
      width: 340px;
      max-width: calc(100vw - 32px);
      background-color: #FFFFFF;
      border: 1px solid var(--brand-border);
      border-radius: 16px;
      box-shadow: 0 18px 40px -8px rgba(15, 23, 42, 0.18), 0 4px 12px rgba(50, 104, 91, 0.08);
      padding: 6px;
      display: none;
    }.rt-v2 .custom-timeslot-dropdown.open .timeslot-menu{
      display: flex;
      flex-direction: column;
      gap: 4px;
      animation: dropdownFadeIn 0.16s ease-out;
    }@keyframes dropdownFadeIn{from{
        opacity: 0;
        transform: translateY(-6px);
      }to{
        opacity: 1;
        transform: translateY(0);
      }}.rt-v2 .timeslot-menu-header{
      padding: 6px 10px 4px;
      font-size: 10.5px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: var(--ink-muted);
    }.rt-v2 .timeslot-option{
      width: 100%;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      padding: 10px 12px;
      border-radius: 12px;
      text-align: left;
      background-color: transparent;
      border: 1px solid transparent;
      transition: all 0.15s ease;
    }.rt-v2 .timeslot-option:hover{
      background-color: var(--surface-bg);
      border-color: var(--surface-line);
    }.rt-v2 .timeslot-option.selected{
      background-color: var(--brand-cream);
      border-color: var(--brand-cream-border);
    }.rt-v2 .timeslot-opt-left{
      display: flex;
      align-items: flex-start;
      gap: 10px;
      min-width: 0;
    }.rt-v2 .timeslot-opt-icon{
      width: 30px;
      height: 30px;
      border-radius: 9px;
      background-color: var(--brand-soft);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 15px;
      flex-shrink: 0;
      margin-top: 1px;
    }.rt-v2 .timeslot-option.selected .timeslot-opt-icon{
      background-color: #FFFFFF;
      box-shadow: 0 2px 6px rgba(225, 101, 22, 0.15);
    }.rt-v2 .timeslot-opt-title{
      display: block;
      font-family: 'Be Vietnam Pro', sans-serif;
      font-size: 13px;
      font-weight: 700;
      color: var(--ink-title);
      line-height: 1.3;
    }.rt-v2 .timeslot-option.selected .timeslot-opt-title{
      color: var(--brand-accent);
      font-weight: 800;
    }.rt-v2 .timeslot-opt-sub{
      display: block;
      font-size: 11.5px;
      color: var(--ink-muted);
      margin-top: 2px;
      line-height: 1.35;
    }.rt-v2 .timeslot-opt-check{
      width: 20px;
      height: 20px;
      border-radius: 50%;
      background-color: var(--brand-primary);
      color: #FFFFFF;
      font-size: 11px;
      font-weight: 800;
      display: none;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }.rt-v2 .timeslot-option.selected .timeslot-opt-check{
      display: flex;
    }.rt-v2 .catalog-section{
      padding: 28px 0 52px;
      flex-grow: 1;
    }.rt-v2 .catalog-meta{
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      margin-bottom: 20px;
      font-size: 13px;
      color: var(--ink-muted);
    }.rt-v2 .catalog-meta strong{
      color: var(--brand-primary);
      font-weight: 700;
    }.rt-v2 .tours-grid{
      display: grid;
      grid-template-columns: 1fr;
      gap: 24px;
    }@media (min-width: 640px){.rt-v2 .tours-grid{
        grid-template-columns: repeat(2, 1fr);
      }}@media (min-width: 1024px){.rt-v2 .tours-grid{
        grid-template-columns: repeat(3, 1fr);
      }}.rt-v2 .tour-card{
      background-color: var(--surface-card);
      border: 1px solid var(--surface-line);
      border-radius: var(--radius-card);
      box-shadow: var(--shadow-card);
      overflow: hidden;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    }.rt-v2 .tour-card:hover{
      transform: translateY(-4px);
      box-shadow: var(--shadow-card-hover);
      border-color: rgba(50, 104, 91, 0.55);
    }.rt-v2 .card-media{
      position: relative;
      aspect-ratio: 16 / 10;
      background: linear-gradient(135deg, #122226 0%, #31827b 100%);
      overflow: hidden;
      cursor: pointer;
    }.rt-v2 .card-media img{
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
      transition: transform 0.45s ease;
    }.rt-v2 .tour-card:hover .card-media img{
      transform: scale(1.05);
    }.rt-v2 .card-media::after{
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(to top, rgba(15, 23, 42, 0.65) 0%, rgba(15, 23, 42, 0.05) 48%, rgba(15, 23, 42, 0.12) 100%);
      pointer-events: none;
    }.rt-v2 .card-badge{
      position: absolute;
      top: 12px;
      left: 12px;
      z-index: 2;
      padding: 5px 12px;
      border-radius: 9999px;
      background-color: var(--badge-gold);
      color: #FFFFFF;
      font-family: 'Be Vietnam Pro', sans-serif;
      font-weight: 800;
      font-size: 11px;
      letter-spacing: 0.01em;
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.18);
    }.rt-v2 .card-badge.accent{
      background-color: var(--brand-accent);
    }.rt-v2 .card-meta-pill{
      position: absolute;
      bottom: 12px;
      left: 12px;
      z-index: 2;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 5px 12px;
      border-radius: 9999px;
      background-color: rgba(15, 23, 42, 0.8);
      backdrop-filter: blur(4px);
      color: #FFFFFF;
      font-size: 11.5px;
      font-weight: 600;
    }.rt-v2 .card-body{
      padding: 18px 20px 14px;
    }.rt-v2 .card-title{
      font-size: 17px;
      font-weight: 800;
      color: var(--ink-title);
      line-height: 1.38;
      margin-bottom: 12px;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
      min-height: 47px;
      cursor: pointer;
      transition: color 0.2s;
    }.rt-v2 .tour-card:hover .card-title{
      color: var(--brand-primary);
    }.rt-v2 .card-highlights{
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 7px;
    }.rt-v2 .card-highlights li{
      display: flex;
      align-items: flex-start;
      gap: 8px;
      font-size: 13px;
      color: var(--ink-body);
      line-height: 1.4;
    }.rt-v2 .check-mark{
      color: var(--brand-primary);
      font-weight: 800;
      flex-shrink: 0;
    }.rt-v2 .card-footer{
      margin: 0 20px;
      padding: 14px 0 18px;
      border-top: 1px solid var(--surface-line);
      display: flex;
      align-items: flex-end;
      justify-content: space-between;
      gap: 12px;
    }.rt-v2 .price-label{
      font-size: 11.5px;
      font-weight: 500;
      color: var(--ink-muted);
      display: block;
      margin-bottom: 3px;
    }.rt-v2 .price-old-row{
      display: flex;
      align-items: center;
      gap: 6px;
      margin-bottom: 2px;
    }.rt-v2 .price-old{
      font-size: 12.5px;
      color: var(--ink-light);
      text-decoration: line-through;
      font-weight: 500;
    }.rt-v2 .discount-tag{
      padding: 1px 6px;
      border-radius: 6px;
      background-color: var(--brand-cream);
      color: var(--brand-accent);
      border: 1px solid var(--brand-cream-border);
      font-family: 'Be Vietnam Pro', sans-serif;
      font-size: 10.5px;
      font-weight: 800;
    }.rt-v2 .price-sale{
      font-family: 'Be Vietnam Pro', sans-serif;
      font-size: 20px;
      font-weight: 800;
      color: #DC143C;
      line-height: 1.1;
      letter-spacing: -0.02em;
      display: block;
    }.rt-v2 .btn-book{
      padding: 10px 18px;
      border-radius: 9999px;
      background-color: var(--brand-primary);
      color: #FFFFFF;
      font-family: 'Be Vietnam Pro', sans-serif;
      font-size: 13px;
      font-weight: 700;
      white-space: nowrap;
      flex-shrink: 0;
      transition: background-color 0.2s, transform 0.15s;
    }.rt-v2 .btn-book:hover{
      background-color: var(--brand-hover);
      transform: translateY(-1px);
    }.rt-v2 .empty-state{
      display: none;
      background-color: #FFFFFF;
      border: 1px solid var(--surface-line);
      border-radius: var(--radius-card);
      padding: 44px 24px;
      text-align: center;
      box-shadow: var(--shadow-card);
    }.rt-v2 .empty-state.show{
      display: block;
    }.rt-v2 .trust-section{
      background-color: #FFFFFF;
      border-top: 1px solid var(--surface-line);
      padding: 44px 0;
    }.rt-v2 .trust-banner{
      background-color: var(--brand-cream);
      border: 1px solid var(--brand-cream-border);
      border-radius: 20px;
      padding: 28px 24px;
    }@media (min-width: 768px){.rt-v2 .trust-banner{
        padding: 34px 36px;
      }}.rt-v2 .trust-header{
      text-align: center;
      max-width: 680px;
      margin: 0 auto 24px;
    }.rt-v2 .trust-badge{
      display: inline-block;
      padding: 4px 12px;
      border-radius: 9999px;
      background-color: #FFFFFF;
      color: var(--brand-accent);
      border: 1px solid var(--brand-cream-border);
      font-size: 11px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      margin-bottom: 8px;
    }.rt-v2 .trust-header h2{
      font-size: 22px;
      font-weight: 800;
      color: var(--ink-title);
      margin-bottom: 6px;
    }.rt-v2 .trust-header p{
      font-size: 13.5px;
      color: var(--ink-body);
    }.rt-v2 .trust-grid{
      display: grid;
      grid-template-columns: 1fr;
      gap: 16px;
    }@media (min-width: 640px){.rt-v2 .trust-grid{
        grid-template-columns: repeat(2, 1fr);
      }}@media (min-width: 1024px){.rt-v2 .trust-grid{
        grid-template-columns: repeat(4, 1fr);
      }}.rt-v2 .trust-item{
      background-color: #FFFFFF;
      border: 1px solid var(--brand-cream-border);
      border-radius: 14px;
      padding: 18px;
    }.rt-v2 .trust-icon{
      width: 38px;
      height: 38px;
      border-radius: 10px;
      background-color: var(--brand-soft);
      color: var(--brand-primary);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 18px;
      margin-bottom: 12px;
    }.rt-v2 .trust-item h3{
      font-size: 14.5px;
      font-weight: 800;
      color: var(--brand-primary);
      margin-bottom: 5px;
    }.rt-v2 .trust-item p{
      font-size: 12.5px;
      color: var(--ink-body);
      line-height: 1.55;
    }.rt-v2 .footer{
      background-color: #122226;
      color: #E2E8F0;
      border-top: 1px solid #122226;
    }.rt-v2 .footer-main{
      padding: 50px 0;
      display: grid;
      grid-template-columns: 1fr;
      gap: 32px;
    }@media (min-width: 768px){.rt-v2 .footer-main{
        grid-template-columns: repeat(2, 1fr);
      }}@media (min-width: 1024px){.rt-v2 .footer-main{
        grid-template-columns: 2fr 1.2fr 1.2fr 1fr;
      }}.rt-v2 .footer h4{
      color: #FFFFFF;
      font-size: 13.5px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      margin-bottom: 14px;
    }.rt-v2 .footer p, .rt-v2 .footer li{
      font-size: 13px;
      color: #CBD5E1;
      line-height: 1.65;
    }.rt-v2 .footer ul{
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 8px;
    }.rt-v2 .footer a:hover, .rt-v2 .footer button:hover{
      color: var(--brand-cream-border);
    }.rt-v2 .footer-bottom{
      background-color: #122226;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
      padding: 18px 0;
      font-size: 12px;
      color: #94A3B8;
    }.rt-v2 .footer-bottom-inner{
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
    }.rt-v2 .modal-backdrop{
      position: fixed;
      inset: 0;
      z-index: 60;
      background-color: rgba(15, 23, 42, 0.72);
      backdrop-filter: blur(4px);
      display: none;
      align-items: center;
      justify-content: center;
      padding: 16px;
    }.rt-v2 .modal-backdrop.open{
      display: flex;
    }.rt-v2 .modal-card{
      background-color: #FFFFFF;
      border-radius: 20px;
      max-width: 680px;
      width: 100%;
      max-height: 92vh;
      overflow-y: auto;
      box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
      border: 1px solid var(--surface-line);
    }.rt-v2 .modal-hero{
      position: relative;
      height: 220px;
      background-color: #122226;
    }.rt-v2 .modal-hero img{
      width: 100%;
      height: 100%;
      object-fit: cover;
    }.rt-v2 .modal-hero::after{
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(to top, rgba(15, 23, 42, 0.88) 0%, rgba(15, 23, 42, 0.15) 60%);
    }.rt-v2 .modal-close{
      position: absolute;
      top: 14px;
      right: 14px;
      z-index: 3;
      width: 36px;
      height: 36px;
      border-radius: 10px;
      background-color: rgba(15, 23, 42, 0.72);
      color: #FFFFFF;
      font-weight: 800;
      font-size: 16px;
      display: flex;
      align-items: center;
      justify-content: center;
    }.rt-v2 .modal-hero-info{
      position: absolute;
      bottom: 16px;
      left: 20px;
      right: 20px;
      z-index: 2;
      color: #FFFFFF;
    }.rt-v2 .modal-tags{
      display: flex;
      flex-wrap: wrap;
      gap: 6px;
      margin-bottom: 6px;
    }.rt-v2 .modal-tag{
      padding: 3px 10px;
      border-radius: 6px;
      font-size: 11px;
      font-weight: 700;
    }.rt-v2 .modal-body{
      padding: 20px 24px 24px;
      display: flex;
      flex-direction: column;
      gap: 16px;
    }.rt-v2 .modal-highlights{
      list-style: none;
      display: grid;
      grid-template-columns: 1fr;
      gap: 8px;
    }@media (min-width: 640px){.rt-v2 .modal-highlights{
        grid-template-columns: repeat(3, 1fr);
      }}.rt-v2 .modal-highlights li{
      background-color: var(--brand-soft);
      border: 1px solid var(--brand-border);
      border-radius: 10px;
      padding: 8px 10px;
      font-size: 12px;
      color: var(--ink-title);
      font-weight: 600;
      display: flex;
      align-items: flex-start;
      gap: 6px;
    }.rt-v2 .modal-itinerary{
      background-color: var(--surface-bg);
      border: 1px solid var(--surface-line);
      border-radius: 12px;
      padding: 14px;
      font-size: 13px;
      color: var(--ink-body);
    }.rt-v2 .modal-form-grid{
      display: grid;
      grid-template-columns: 1fr;
      gap: 10px;
      background-color: var(--brand-soft);
      border: 1px solid var(--brand-border);
      border-radius: 12px;
      padding: 14px;
    }@media (min-width: 640px){.rt-v2 .modal-form-grid{
        grid-template-columns: repeat(2, 1fr);
      }}.rt-v2 .form-field label{
      display: block;
      font-size: 11px;
      font-weight: 700;
      color: var(--ink-title);
      margin-bottom: 4px;
    }.rt-v2 .form-field input, .rt-v2 .form-field select{
      width: 100%;
      padding: 8px 10px;
      border-radius: 8px;
      border: 1px solid var(--surface-line);
      background-color: #FFFFFF;
      font-size: 12.5px;
      font-weight: 600;
      color: var(--ink-title);
    }.rt-v2 .modal-cta-bar{
      background-color: var(--brand-cream);
      border: 1px solid var(--brand-cream-border);
      border-radius: 14px;
      padding: 14px 16px;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
    }.rt-v2 .modal-btns{
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
    }.rt-v2 .btn-outline-accent{
      padding: 10px 16px;
      border-radius: 12px;
      background-color: #FFFFFF;
      border: 1px solid var(--brand-cream-border);
      color: var(--brand-accent);
      font-weight: 700;
      font-size: 12.5px;
    }.rt-v2 .btn-primary-modal{
      padding: 10px 20px;
      border-radius: 12px;
      background-color: var(--brand-primary);
      color: #FFFFFF;
      font-weight: 700;
      font-size: 13px;
    }.rt-v2 .btn-primary-modal:hover{
      background-color: var(--brand-hover);
    }.rt-v2 .toast{
      position: fixed;
      bottom: 24px;
      left: 24px;
      z-index: 70;
      max-width: 440px;
      background-color: #122226;
      color: #FFFFFF;
      padding: 14px 18px;
      border-radius: 14px;
      border: 1px solid #122226;
      box-shadow: 0 18px 36px rgba(0, 0, 0, 0.28);
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 13px;
      font-weight: 500;
      transform: translateY(120px);
      opacity: 0;
      pointer-events: none;
      transition: all 0.3s ease;
    }.rt-v2 .toast.show{
      transform: translateY(0);
      opacity: 1;
    }.rt-v2 .toast-icon{
      width: 24px;
      height: 24px;
      border-radius: 50%;
      background-color: var(--brand-accent);
      color: #FFFFFF;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 800;
      font-size: 12px;
      flex-shrink: 0;
    }
.rt-v2 > div.bg-rooty-ocean:first-child, .rt-v2 > div:first-child.text-xs, .rt-v2 #navbar, .rt-v2 .rt-site-footer,.rt-v2 > .fixed.bottom-5.right-5, .rt-v2 > header > div:first-child.bg-brand-green,.rt-v2 button[onclick^="openBannerMediaModal"], .rt-v2 .btn-hero-video, .rt-v2 .site-header, .rt-v2 #mobile-drawer { display: none !important; }
.rt-v2 > header.sticky { position: relative; z-index: 5; }
.rt-v2 { font-family: "Be Vietnam Pro", system-ui, sans-serif; }
.rt-v2 :is(button, input, select, textarea) { font-family: inherit; }
.rt-v2 .rt-tron { background: #122226; overflow: hidden; position: relative; }
.rt-v2 .rt-tron .rt-nen { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; filter: blur(16px) brightness(.75); transform: scale(1.15); }
.rt-v2 .rt-tron img.rt-anh { position: relative; z-index: 1; object-fit: contain !important; }
.rt-v2 .rt-tron > span, .rt-v2 .rt-tron > div { z-index: 2; }
/* Bổ sung khi dựng trên WordPress (link thay nút, ô chọn khung giờ, nội dung SEO của trang) */
.rt-v2 [hidden] { display: none !important; }
.rt-v2 a.btn-book, .rt-v2 a.rt-b1-card, .rt-v2 a.card-media, .rt-v2 a.spotlight-media { text-decoration: none; }
.rt-v2 a.btn-book { display: inline-flex; align-items: center; justify-content: center; color: #fff; }
.rt-v2 .rt-dm-ca { border: 1px solid var(--line, #e2e8f0); border-radius: 12px; padding: 9px 12px; font: inherit; font-size: 13px; font-weight: 600; background: #fff; color: #0f172a; }
.rt-v2 .rt-dm-seo { padding: 8px 0 56px; }
.rt-v2 .rt-dm-seo .rtt-rich { font-size: 15px; line-height: 1.7; color: #334155; }
.rt-v2 .rt-dm-seo h2 { font-size: 22px; font-weight: 800; color: #122226; margin: 28px 0 10px; }
.rt-v2 .rt-dm-seo h3 { font-size: 17px; font-weight: 700; color: #122226; margin: 18px 0 8px; }
.rt-v2 .rt-dm-seo img { max-width: 100%; height: auto; border-radius: 12px; }
.rt-v2 .rt-dm-seo ul { padding-left: 20px; }
.rt-v2 a.card-media, .rt-v2 a.spotlight-media, .rt-v2 a.rt-b1-card { display: block; position: relative; overflow: hidden; }
/* ảnh tour của web là ảnh vuông có chữ: giữ khung ngang của mẫu, hiện trọn ảnh (luật học được 09/12/2026) */
.rt-v2 .card-media img, .rt-v2 .spotlight-media img, .rt-v2 .rt-b1-card img { object-fit: contain !important; background: #122226; }
/* chị Hân 22/12/2026: thanh lọc không nền / không viền; nút trắng viền mảnh, nút đang chọn nền xanh (như mẫu nút trang tour trọn gói) */
.rt-v2 .filter-bar-wrap { position: static; background: none; backdrop-filter: none; border: 0; box-shadow: none; padding: 8px 0 0; }
.rt-v2 .pill-btn { background: #fff; border: 1px solid #cfe0dd; color: #334155; box-shadow: none; }
.rt-v2 .pill-btn:hover { border-color: var(--brand-primary); color: var(--brand-primary); background: #fff; }
.rt-v2 .pill-btn.active { background: var(--brand-primary); border-color: var(--brand-primary); color: #fff; box-shadow: none; }
/* Khối «Tour được chọn nhiều» — thẻ gọn theo mẫu chị Hân 22/12/2026 */
.rt-v2 .sp-wrap { padding: 28px 0 8px; }
.rt-v2 .sp-header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 18px; }
.rt-v2 .sp-heading { font-size: 20px; font-weight: 800; color: #164E49; margin: 0; }
.rt-v2 .sp-tabs { display: flex; gap: 8px; flex-wrap: wrap; }
.rt-v2 .sp-tab { font: inherit; font-size: 12.5px; font-weight: 600; padding: 8px 16px; border-radius: 999px; border: 1px solid #D8D4CC; background: #fff; color: #1E293B; cursor: pointer; white-space: nowrap; transition: all .2s; }
.rt-v2 .sp-tab.active { background: #31827B; border-color: #31827B; color: #fff; }
.rt-v2 .sp-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
.rt-v2 .sp-grid[hidden] { display: none; }
.rt-v2 .sp-card { background: #fff; border: 1px solid #EAE3D5; border-radius: 14px; padding: 14px; display: flex; flex-direction: column; justify-content: space-between; transition: border-color .2s, box-shadow .2s; }
.rt-v2 .sp-card:hover { border-color: #31827B; box-shadow: 0 6px 18px rgba(49,130,123,.08); }
.rt-v2 .sp-top { display: flex; align-items: stretch; gap: 12px; margin-bottom: 12px; }
.rt-v2 .sp-thumb { width: 112px; min-height: 96px; flex-shrink: 0; border-radius: 10px; overflow: hidden; background: #E2E8F0; display: block; }
.rt-v2 .sp-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
.rt-v2 .sp-info { flex: 1; min-width: 0; display: flex; flex-direction: column; justify-content: center; gap: 4px; }
.rt-v2 .sp-meta { font-size: 11.5px; color: #64748B; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.rt-v2 .sp-title { font-size: 14.5px; font-weight: 700; line-height: 1.35; margin: 0; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
.rt-v2 .sp-title a { color: #1E293B; text-decoration: none; }
.rt-v2 .sp-feat { font-size: 11.5px; line-height: 1.4; color: #475569; margin: 0; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
.rt-v2 .sp-bottom { display: flex; justify-content: space-between; align-items: flex-end; gap: 10px; padding-top: 10px; border-top: 1px solid #F1F5F9; }
.rt-v2 .sp-price { display: flex; flex-direction: column; gap: 2px; }
.rt-v2 .sp-price .price-old-row { display: flex; align-items: center; gap: 6px; }
.rt-v2 .sp-price .price-old { font-size: 12px; color: #94A3B8; text-decoration: line-through; }
.rt-v2 .sp-price .discount-tag { font-size: 10.5px; font-weight: 700; color: #DC143C; background: #FFF1EE; padding: 1px 6px; border-radius: 999px; }
.rt-v2 .sp-price .price-sale { font-size: 17px; font-weight: 800; color: #DC143C; line-height: 1.1; }
.rt-v2 a.sp-btn { font-size: 12.5px; font-weight: 600; color: #31827B; background: #fff; border: 1px solid #31827B; border-radius: 8px; padding: 7px 14px; text-decoration: none; white-space: nowrap; transition: all .2s; }
.rt-v2 a.sp-btn:hover { background: #31827B; color: #fff; }
@media (max-width: 1024px) { .rt-v2 .sp-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 640px) { .rt-v2 .sp-grid { grid-template-columns: 1fr; } .rt-v2 .sp-thumb { width: 96px; } }
.rt-v2 .spotlight-box .sp-card { border-color: #F3E3CC; }
.rt-v2 .trust-icon img.rt-ck-anh { width: 30px; height: 30px; object-fit: contain; display: block; }
/* Điện thoại: lưới tour 2 cột, thẻ gọn kiểu Klook (chị Hân 22/12/2026) — ảnh vuông trọn ảnh, tên 2 dòng, giá; bấm ảnh / tên vào trang tour */
@media (max-width: 639px) {
  .rt-v2 .tours-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
  .rt-v2 .tour-card { border-radius: 12px; box-shadow: none; }
  .rt-v2 .tour-card:hover { transform: none; }
  .rt-v2 .card-media { aspect-ratio: 1 / 1; }
  .rt-v2 .card-media::after { display: none; }
  .rt-v2 .card-meta-pill { left: 6px; bottom: 6px; padding: 3px 7px; gap: 3px; font-size: 10px; max-width: calc(100% - 12px); white-space: nowrap; overflow: hidden; }
  .rt-v2 .card-body { padding: 8px 10px 2px; }
  .rt-v2 .card-title { font-size: 13.5px; line-height: 1.35; min-height: 36px; margin-bottom: 2px; }
  .rt-v2 .card-highlights, .rt-v2 .card-footer .price-label, .rt-v2 .card-footer .btn-book { display: none; }
  .rt-v2 .card-footer { display: block; margin: 0 10px; padding: 4px 0 10px; border-top: 0; }
  .rt-v2 .card-footer .price-old { font-size: 11px; }
  .rt-v2 .card-footer .discount-tag { font-size: 10px; color: #e5484d; background: #fff; border-color: #f5b5b5; }
  .rt-v2 .card-footer .price-sale { font-size: 15px; }
}
/* Thẻ tour: chữ nút máy tính / điện thoại; điện thoại hiện nút «Đặt ngay» bên phải giá (chị Hân 22/12/2026) */
.rt-v2 .btn-book .nut-dd { display: none; }
@media (max-width: 639px) {
  .rt-v2 .card-footer { display: grid; grid-template-columns: minmax(0, 1fr) auto; align-items: center; column-gap: 6px; }
  .rt-v2 .card-footer > div { display: contents; }
  .rt-v2 .card-footer .price-old-row { grid-column: 1 / -1; }
  .rt-v2 .card-footer .btn-book { display: inline-flex; align-items: center; padding: 6px 10px; font-size: 11.5px; line-height: 1.2; white-space: nowrap; }
  .rt-v2 .btn-book .nut-pc { display: none; }
  .rt-v2 .btn-book .nut-dd { display: inline; }
}
.rt-v2 .price-sale.price-ngung { color: #94A3B8; font-size: 15px; }
RTTND;
?>
</style>
<script id="rt-dm-js">
<?php echo <<<'RTTND'
/* Trang danh mục «Tour trong ngày» giao diện mới: lọc khu vực / khung giờ / từ khoá trên các thẻ đã dựng sẵn, tab khối gợi ý */
(function () {
  var g = document.querySelector('.rt-dm');
  if (!g) return;
  var $$ = function (s) { return Array.prototype.slice.call(g.querySelectorAll(s)); };
  var bo = function (s) { return String(s || '').toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '').replace(/đ/g, 'd'); };
  var st = { kv: 'all', ca: 'all', q: '' };
  var loc = function () {
    var q = bo(st.q.trim()), n = 0;
    $$('[data-dm-luoi] .tour-card').forEach(function (c) {
      var ok = (st.kv === 'all' || c.dataset.kv === st.kv) && (st.ca === 'all' || c.dataset.ca === st.ca) && (!q || bo(c.dataset.chu).indexOf(q) >= 0);
      c.hidden = !ok;
      if (ok) n++;
    });
    var dem = g.querySelector('[data-dm-dem]');
    if (dem) dem.textContent = n;
    var tr = g.querySelector('[data-dm-trong]');
    if (tr) tr.classList.toggle('show', !n);
    $$('[data-kv-nut]').forEach(function (b) {
      var on = b.dataset.kvNut === st.kv;
      b.setAttribute('aria-pressed', on ? 'true' : 'false');
      b.classList.toggle('active', on);
    });
    $$('[data-dm-kv]').forEach(function (s) { s.value = st.kv; });
    $$('[data-dm-ca]').forEach(function (s) { s.value = st.ca; });
    $$('[data-dm-q]').forEach(function (s) { if (s.value !== st.q) s.value = st.q; });
  };
  $$('[data-kv-nut]').forEach(function (b) { b.addEventListener('click', function () { st.kv = b.dataset.kvNut; loc(); }); });
  $$('[data-dm-kv]').forEach(function (s) { s.addEventListener('change', function () { st.kv = s.value; loc(); }); });
  $$('[data-dm-ca]').forEach(function (s) { s.addEventListener('change', function () { st.ca = s.value; loc(); }); });
  $$('[data-dm-q]').forEach(function (s) { s.addEventListener('input', function () { st.q = s.value; loc(); }); });
  var xoa = g.querySelector('[data-dm-xoa]');
  if (xoa) xoa.addEventListener('click', function () { st = { kv: 'all', ca: 'all', q: '' }; loc(); });
  var tim = g.querySelector('[data-dm-tim]');
  if (tim) tim.addEventListener('submit', function (e) {
    e.preventDefault();
    loc();
    var c = g.querySelector('#sec-catalog');
    if (c) c.scrollIntoView({ behavior: 'smooth', block: 'start' });
  });
  // Khối gợi ý: mỗi tab = một nhóm «tour nổi bật» nhập ở trang
  $$('[data-sp-nut]').forEach(function (b) {
    b.addEventListener('click', function () {
      $$('[data-sp-nut]').forEach(function (x) { x.classList.toggle('active', x === b); });
      $$('[data-sp]').forEach(function (x) { x.hidden = x.dataset.sp !== b.dataset.spNut; });
    });
  });
})();
RTTND;
?>
</script>
	<?php
	get_footer();
	exit;
}, 9 );

add_action( 'template_redirect', function () {
	if ( is_admin() || ! is_singular( 'product' ) ) {
		return;
	}
	$xem = isset( $_GET['giao_dien'] ) && 'moi' === $_GET['giao_dien'];
	$id  = get_queried_object_id();
	if ( ! $xem && ! rooty_tnd_hien_moi( $id ) ) { // chưa bật cho khách: chỉ xem thử bằng ?giao_dien=moi
		return;
	}
	if ( ! isset( rooty_tnd_tu_dien()[ rooty_tnd_ng() ] ) && 'vi' !== rooty_tnd_ng() ) { // ngôn ngữ chưa có bảng dịch giao diện
		return;
	}
	if ( ! rooty_tnd_la( $id ) || ! rooty_tnd_goi( $id ) ) {
		return;
	}
	// Link xem thử ?giao_dien=moi: noindex. Trang đã bật cho khách: robots theo Rank Math. URL / title / canonical / schema giữ nguyên
	if ( $xem ) {
		add_filter( 'rank_math/frontend/robots', function ( $r ) {
			$r['index'] = 'noindex';
			return $r;
		} );
	}
	get_header();
	ob_start(); // bản dịch: chữ khung giao diện dịch theo bảng (nội dung tour lấy từ bản dịch của sản phẩm)
	echo rooty_tnd_trang( $id ); // phpcs:ignore
	?>
<div class="rt-theme-bridge" hidden>
	<input type="hidden" class="m-product-id-default" value="<?php echo (int) $id; ?>">
	<div class="m-tour-class" data-no-price="Liên hệ" data-currency="đ" data-purchased="">
		<input type="text" class="m-date-start" value="">
		<input type="number" class="m-quantity-people" value="1">
		<input type="number" class="m-quantity-child" value="0">
		<span class="price-main-combo" data-price_total=""></span>
		<div class="spc-item active"><p class="text m-tour" data-price="" data-price-child="" data-price-surcharge="" data-note-type="" data-price-old=""></p></div>
		<a href="javascript:;" class="m-contact-product" data-action="checkout" data-submit-button="Xác nhận thông tin"></a>
	</div>
</div>
	<?php
	$popup = <<<'RTTND'
<div class="popup m-buy-product-popup" data-product-type="tour">
    <div class="container">
        <div class="popup-con">
            <div class="popup-wr">
                <div class="popup-w">
                    <div class="tour-wrapper">
                        <h2 class="t-title-four mb-24" data-aos="fade-down-cus">
                            Nhập thông tin để hoàn tất đặt tour                        </h2>

                        <div class="dnor side">
                            <div class="dnor-item side-nine">
                                <div class="tour-form">

{{CF7}}
                                </div>
                            </div>

                            <div class="dnor-item side-three">
                                <div class="side-fixed">
                                    <div class="side-fixed-wrap">
                                        <div class="sidebar">
                                            <div class="sidebar-block" data-aos="flip-right">
                                                <div class="sidebar-wrap sidebar-shadown">
                                                    <div class="all">
                                                        <h3 class="t-title-four mb-16 f-mid voucher-title">
                                                            Thông tin đặt tour                                                        </h3>

                                                        <div class="all-block">
                                                            <div class="cmini-item">
                                                                <div class="cmini-img">
                                                                    {{THUMB}}
                                                                </div>
                                                                <div class="cmini-content">
                                                                    <h3 class="cmini-name">{{TITLE}}</h3>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="all-block">
                                                            <div class="all-fl mb-8s quantity-people">
                                                                <p class="t14">
                                                                    Người lớn                                                                </p>
                                                                <p class="t14 fw-7 m-wrap-price-people"></p>
                                                            </div>

                                                            <div class="all-fl mb-8s m-quantity-child-1" style="display:none;">
                                                                <p class="t14">
                                                                    Trẻ em                                                                </p>
                                                                <p class="t14 fw-7 m-wrap-price-child"></p>
                                                            </div>
                                                        </div>

                                                        <div class="all-block m-surcharge-hotel" style="display:none;">
                                                            <div class="all-fl mb-8s">
                                                                <p class="t14">
                                                                    Tổng phụ thu                                                                </p>
                                                                <p class="t14 fw-7 price-sub surcharge-price-main"></p>
                                                            </div>
                                                        </div>

                                                        <div class="all-block date-hotel">
                                                            <div class="all-fl mb-8s">
                                                                <p class="t14">
                                                                    Ngày khởi hành                                                                </p>
                                                                <p class="t14 fw-7 m-start-date"></p>
                                                            </div>
                                                        </div>

                                                                                                                    <div class="all-block type-combo" style="display:none;">
                                                                <div class="all-fl mb-8s">
                                                                    <p class="t14">
                                                                        Loại tour                                                                    </p>
                                                                    <p class="t14 fw-7 m-type-combo"></p>
                                                                </div>
                                                            </div>

                                                        <div class="all-block total-order">
                                                            <p class="all-title fw-7 mb-8">
                                                                Tổng tiền                                                            </p>
                                                            <div class="all-fl mb-8s">
                                                                <p class="t14 all-price price m-total-price"></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="side-close">
                                        <i class="fas fa-times close icon"></i>
                                    </div>
                                </div>

                                <div class="side-open">
                                    <div class="side-open-wrap">
                                        <i class="fas fa-angle-left icon"></i>
                                    </div>
                                </div>

                                <div class="side-overlay"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="popup-close">
                    <i class="fas fa-times"></i>
                </div>
            </div>
        </div>
    </div>
</div>
RTTND;
	echo strtr( $popup, array(
		'{{CF7}}'   => do_shortcode( '[contact-form-7 id="' . ROOTY_TND_CF7 . '"]' ),
		'{{TITLE}}' => esc_html( get_the_title( $id ) ),
		'{{THUMB}}' => get_the_post_thumbnail( $id, 'medium', array( 'class' => 'thumbnail-type-hotel-form', 'alt' => '' ) ),
	) );
	echo rooty_tnd_dich_html( ob_get_clean() ); // phpcs:ignore
	?>
<script>window.RTT_T = <?php echo wp_json_encode( (object) ( rooty_tnd_tu_dien()[ rooty_tnd_ng() ] ?? array() ), JSON_UNESCAPED_UNICODE ); ?>;</script>
<style id="rt-tour-css">
<?php echo <<<'RTTND'
/* Rooty · Tour trong ngày giao diện mới (snippet riêng, chị Hân 19/12/2026) — theo mẫu rootyphuquoc.netlify.app/chi-tiet-tour/
   Mọi quy tắc bọc trong .rt-tour-v2 để không đụng header, footer của theme. */
@import url('https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap');

.rt-tour-v2 {
  --t-dk: #31827b; --t-dk-2: #266862; --t-ink: #122226; --t-muted: #5b6b70; --t-line: #dce9e6;
  --t-soft: #eef6f5; --t-bg: #ffffff; --t-gia: #DC143C; --t-o: #E0A100; --t-r: 14px;
  font-family: 'Be Vietnam Pro', system-ui, -apple-system, 'Segoe UI', sans-serif;
  color: var(--t-ink); background: var(--t-bg); font-size: 15px; line-height: 1.65; padding: 0 0 56px;
}
.rt-tour-v2 * { box-sizing: border-box; }
.rt-tour-v2 [hidden] { display: none !important; } /* thuộc tính hidden thắng display:flex/grid của từng khối */
.rt-tour-v2 img { max-width: 100%; height: auto; display: block; }
.rt-tour-v2 button, .rt-tour-v2 input, .rt-tour-v2 textarea { font: inherit; color: inherit; }
.rtt-wrap { max-width: 1280px; margin: 0 auto; padding: 18px 24px 0; } /* khung 1280px như mẫu */
.rtt-crumb { font-size: 13px; color: var(--t-muted); margin-bottom: 14px; }
.rtt-crumb a { color: var(--t-muted); text-decoration: none; }
.rtt-crumb a:hover { color: var(--t-dk); }
.rtt-crumb span { color: var(--t-dk); font-weight: 600; }

.rtt-badges { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 10px; }
.rtt-badge { font-size: 12px; font-weight: 600; padding: 4px 10px; border-radius: 999px; background: var(--t-soft); color: var(--t-dk-2); border: 1px solid var(--t-line); }
.rtt-badge-o { background: #E0A100; color: #fff; border-color: #E0A100; text-transform: uppercase; letter-spacing: .02em; }
.rtt-tai { margin-left: auto; display: inline-flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 700; color: var(--t-ink); background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 5px 12px; cursor: pointer; }
.rtt-tai:hover { border-color: var(--t-dk); color: var(--t-dk); }
.rtt-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 10px 24px; margin-bottom: 16px; }
.rtt-head h1 { margin: 0; font-size: clamp(24px, 3.2vw, 34px); line-height: 1.25; font-weight: 800; color: var(--t-dk); max-width: 760px; }
.rtt-head h1 { flex: 1 1 520px; }
.rtt-meta { flex: 0 1 auto; justify-content: flex-end; display: flex; flex-wrap: wrap; gap: 8px 16px; font-size: 13px; color: var(--t-ink); align-items: center; }
.rtt-star { background: #fdf8e7; border: 1px solid #fcd34d; color: #b45309; padding: 3px 10px; border-radius: 999px; font-weight: 700; }
.rtt-star em { font-style: normal; font-weight: 500; color: var(--t-muted); }

/* Ảnh ghép như mẫu: 1 ảnh lớn + 3 ảnh nhỏ */
.rtt-gal { display: grid; grid-template-columns: 2fr 1fr 1fr; grid-template-rows: 186px 186px; gap: 8px; border-radius: 18px; overflow: hidden; margin-bottom: 22px; }
.rtt-gal-i { position: relative; padding: 0; border: 0; cursor: zoom-in; overflow: hidden; background: var(--t-soft); }
.rtt-gal-i img { width: 100%; height: 100%; object-fit: cover; transition: transform .4s; }
.rtt-gal-i:hover img { transform: scale(1.04); }
.rtt-gal-0 { grid-row: 1 / 3; }
.rtt-gal-3 { grid-column: 2 / 4; }
.rtt-gal[data-n="1"] { grid-template-columns: 1fr; grid-template-rows: 380px; }
.rtt-gal[data-n="2"] .rtt-gal-1, .rtt-gal[data-n="3"] .rtt-gal-2 { grid-column: 2 / 4; }
.rtt-gal[data-n="2"] .rtt-gal-1 { grid-row: 1 / 3; }
.rtt-gal-zoom, .rtt-gal-more { position: absolute; left: 12px; bottom: 12px; background: rgba(18, 34, 38, .72); color: #fff; font-size: 12px; font-weight: 600; padding: 5px 10px; border-radius: 999px; }
.rtt-gal-more { left: auto; right: 12px; }
.rtt-gal-cap { position: absolute; left: 0; right: 0; bottom: 0; padding: 24px 12px 10px; text-align: left; color: #fff; font-size: 12px; font-weight: 700; background: linear-gradient(transparent, rgba(0, 0, 0, .55)); }
.rtt-gal-3 .rtt-gal-more { bottom: 34px; }

.rtt-grid { display: grid; grid-template-columns: minmax(0, 1fr) 448px; gap: 32px; align-items: start; }
.rtt-tabs { position: sticky; top: 60px; z-index: 5; display: flex; gap: 4px; overflow-x: auto; background: #fff; border-bottom: 1px solid var(--t-line); padding: 8px 0; margin-bottom: 6px; }
.rtt-tabs a { white-space: nowrap; font-size: 13.5px; font-weight: 600; color: var(--t-ink); text-decoration: none; padding: 6px 12px; border-radius: 999px; }
.rtt-tabs a:hover, .rtt-tabs a.on { background: var(--t-soft); color: var(--t-dk); }
.rtt-sec { padding: 22px 0 8px; border-bottom: 1px solid var(--t-line); scroll-margin-top: 120px; }
.rtt-sec:last-child { border-bottom: 0; }
.rtt-part, h2.rtt-part { display: inline-block; font-size: 11.5px; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; color: var(--t-dk-2); background: var(--t-soft); border: 1px solid var(--t-line); padding: 4px 10px; border-radius: 999px; margin: 0 0 12px; line-height: 1.4; }
.rtt-sec h2 { margin: 6px 0 12px; font-size: 22px; line-height: 1.3; font-weight: 800; color: var(--t-dk); }
.rtt-sec h2.rtt-part { font-size: 13px; font-weight: 700; color: var(--t-dk-2); margin: 0 0 12px; line-height: 1.4; text-transform: none; letter-spacing: 0; }
.rtt-sec .rtt-muc > h3, .rtt-sec > h3[id^="muc-"] { margin: 6px 0 12px; font-size: 20px; line-height: 1.3; font-weight: 800; color: var(--t-dk); }
.rtt-sec h3 { margin: 16px 0 8px; font-size: 17px; font-weight: 700; color: var(--t-ink); }
.rtt-muc + .rtt-muc { margin-top: 22px; }
.rtt-rich { color: #33464c; }
.rtt-rich p { margin: 0 0 10px; }
.rtt-rich ul, .rtt-rich ol { margin: 0 0 12px; padding-left: 20px; }
.rtt-rich ul, .rtt-rich ul > li { list-style: disc; }
.rtt-rich ol, .rtt-rich ol > li { list-style: decimal; }
.rtt-rich strong, .rtt-rich b { font-weight: 700; color: var(--t-ink); }
/* đoạn chỉ có chữ đậm trong bài = tiêu đề nhỏ (chỉ đổi kiểu chữ, không đổi thẻ) */
.rtt-bai > p:first-child > strong:only-child { display: block; font-size: 22px; line-height: 1.35; font-weight: 800; color: var(--t-dk); margin: 4px 0 4px; }
.rtt-rich p > strong:only-child { font-size: 15.5px; }
.rtt-rich ol { list-style: decimal; }
.rtt-rich li { margin: 4px 0; }
.rtt-rich img { border-radius: 12px; margin: 8px 0; }
.rtt-rich a { color: var(--t-dk); }
.rtt-rich table { width: 100%; border-collapse: collapse; margin: 0 0 12px; font-size: 14px; }
.rtt-rich td, .rtt-rich th { border: 1px solid var(--t-line); padding: 6px 8px; }
.rtt-bai h2 { font-size: 21px; }

.rtt-main, .rtt-book { min-width: 0; }
.rtt-facts { display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 10px; margin: 0 0 18px; }
.rtt-facts div { background: #f6faf9; border: 1px solid var(--t-line); border-radius: 12px; padding: 10px 12px; }
.rtt-facts dt { font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .03em; color: var(--t-muted); }
.rtt-facts dd { margin: 2px 0 0; font-size: 14px; font-weight: 600; }
.rtt-hl { background: #f3fbf9; border: 1px solid var(--t-line); border-radius: var(--t-r); padding: 16px 18px; margin: 16px 0 10px; }
.rtt-hl-t { margin: 0 0 8px; font-weight: 800; }
.rtt-hl ul { list-style: none; margin: 0; padding: 0; display: grid; gap: 6px; }
.rtt-hl li { padding-left: 22px; position: relative; font-size: 14.5px; list-style: none !important; }
.rtt-hl li::before { content: "✓"; position: absolute; left: 0; color: var(--t-dk); font-weight: 800; }

/* Lịch trình dạng mốc giờ */
.rtt-tl { position: relative; padding-left: 24px; border-left: 2px solid #c9e1de; margin-left: 7px; }
/* Thẻ đôi như mẫu: Bao gồm ✓ / Không bao gồm ✕ · Chính sách & lưu ý */
.rtt-cards { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; align-items: stretch; } /* 2 thẻ cạnh nhau cao bằng nhau, đầu thẻ thẳng hàng */
.rtt-cards > .rtt-card { margin: 0 !important; }
.rtt-card { border-radius: var(--t-r); padding: 16px 18px; border: 1px solid var(--t-line); background: #f8fbfa; }
.rtt-muc.rtt-card + .rtt-muc.rtt-card { margin-top: 0; }
.rtt-card-ok { background: #f3fbf9; }
.rtt-card-no { background: #fff7ed; border-color: #fed7aa; }
.rtt-card-t { margin: 0 0 10px; font-weight: 800; font-size: 16px; display: flex; align-items: center; gap: 8px; }
.rtt-card-t span { display: inline-grid; place-items: center; width: 26px; height: 26px; border-radius: 8px; color: #fff; font-size: 14px; }
.rtt-card-ok .rtt-card-t span { background: var(--t-dk); }
.rtt-card-no .rtt-card-t span { background: #C99000; }
.rtt-card .rtt-rich ul { list-style: none; padding-left: 0; }
.rtt-card .rtt-rich li { position: relative; padding-left: 22px; list-style: none; }
.rtt-card-ok .rtt-rich li::before { content: "✓"; position: absolute; left: 0; color: var(--t-dk); font-weight: 800; }
.rtt-card-no .rtt-rich li::before { content: "✕"; position: absolute; left: 0; color: #C99000; font-weight: 800; }
.rtt-cards-cs .rtt-card h2, .rtt-cards-cs .rtt-card h3 { font-size: 18px; margin-top: 0; }
/* Bao gồm / Không bao gồm gọn (chị Hân 22/12/2026): 2 thẻ xếp chồng, danh sách 2 cột, ô phụ ưu đãi, dải ghi chú Lễ Tết */
.rtt-cards-bg { grid-template-columns: 1fr; gap: 12px; }
.rtt-cards-bg .rtt-card { padding: 18px 20px; }
.rtt-cards-bg .rtt-card-t { margin-bottom: 8px; }
.rtt-dem { margin-left: auto; font-size: 12px; font-weight: 700; color: var(--t-dk-2); background: #fff; border: 1px solid var(--t-line); border-radius: 999px; padding: 2px 10px; }
.rtt-cards-bg .rtt-rich > p:first-child { margin-top: 0; }
.rtt-card .rtt-rich ul.rtt-ds2 { display: grid; grid-template-columns: 1fr 1fr; gap: 6px 22px; margin: 0; }
.rtt-card .rtt-rich ul.rtt-ds2 li { margin: 0; line-height: 1.5; }
.rtt-bg-phu { margin-top: 14px; padding: 12px 14px; border-radius: 12px; background: #fff; border: 1px dashed #b9dcd6; font-size: 14px; }
.rtt-bg-phu p { margin: 0 0 6px; }
.rtt-bg-phu ul { margin: 0 0 10px; }
.rtt-bg-phu > :last-child { margin-bottom: 0; }
.rtt-bg-phu em { color: var(--t-muted); font-size: 13px; }
.rtt-card .rtt-rich ul.rtt-chip { display: flex; flex-wrap: wrap; gap: 6px; }
.rtt-card .rtt-rich ul.rtt-chip li { padding: 2px 10px; border-radius: 999px; background: var(--t-soft); font-size: 13px; margin: 0; }
.rtt-card .rtt-rich ul.rtt-chip li::before { content: none; }
.rtt-cards-bg .rtt-card-no { padding: 14px 20px; }
.rtt-cards-bg .rtt-card-no .rtt-card-t { margin-bottom: 4px; }
.rtt-cards-bg .rtt-card-no .rtt-rich > :last-child { margin-bottom: 0; }
.rtt-le { margin-top: 10px; padding: 10px 14px; border-radius: 10px; background: #fffbeb; border-left: 3px solid #f59e0b; font-size: 13.5px; color: #78350f; }
.rtt-le p { margin: 0; }
.rtt-le p + p { margin-top: 4px; }
.rtt-le em { font-style: normal; }
.rtt-le ul, .rtt-le ol { margin: 6px 0 0; padding-left: 18px; }
.rtt-le li + li { margin-top: 3px; }
.rtt-cards .rtt-card > h2, .rtt-cards .rtt-card > h3 { font-size: 17px; margin: 0 0 10px; }
.rtt-lt + .rtt-lt { margin-top: 18px; }
.rtt-rich iframe { max-width: 100%; border-radius: 12px; }
.rtt-cards-cs .rtt-rich li::before { content: "•"; position: absolute; left: 6px; color: var(--t-dk); font-weight: 800; }
/* mốc giờ lịch trình như mẫu: chấm tròn + giờ · tên chặng chữ xanh đậm */
.rtt-tl p.rtt-moc { position: relative; margin: 16px 0 2px; }
.rtt-tl p.rtt-moc:first-child { margin-top: 0; }
.rtt-tl p.rtt-moc::before { content: ""; position: absolute; left: -32px; top: 5px; width: 12px; height: 12px; border-radius: 50%; background: var(--t-dk); box-shadow: 0 0 0 4px #eef6f5; }
.rtt-tl p.rtt-moc > strong { color: var(--t-dk); font-weight: 800; }
.rtt-menu-ghi { margin: 10px 0 0; font-size: 12.5px; color: var(--t-muted); }
/* Thực đơn dạng lưới ô đánh số như mẫu */
.rtt-menu { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 16px 18px; }
.rtt-menu h3 { margin: 0 0 6px; font-size: 17px; }
.rtt-menu h3::before { content: "🍽️ "; }
.rtt-menu-dan { margin: 0 0 12px; font-size: 13.5px; color: var(--t-muted); }
.rtt-menu-o { list-style: none !important; margin: 0; padding: 0; display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 8px; }
.rtt-menu-o li { list-style: none !important; display: flex; align-items: center; gap: 8px; background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 10px; font-size: 13px; font-weight: 600; color: var(--t-ink); line-height: 1.35; }
.rtt-menu-o li span { flex: none; width: 22px; height: 22px; border-radius: 6px; background: #eef6f5; color: var(--t-dk); font-size: 11px; font-weight: 800; display: grid; place-items: center; }
/* Khối mẫu không có → «Xem thêm» */
.rtt-them { margin-top: 18px; border: 1px solid #e2e8f0; border-radius: 12px; background: #fff; }
.rtt-them summary { cursor: pointer; padding: 12px 16px; font-weight: 700; font-size: 14px; color: var(--t-dk); list-style: none; }
.rtt-them summary::-webkit-details-marker { display: none; }
.rtt-them summary::after { content: " ▾"; }
.rtt-them[open] summary::after { content: " ▴"; }
.rtt-them-noi { padding: 0 16px 16px; }
.rtt-faq { border: 1px solid var(--t-line); border-radius: 12px; padding: 10px 14px; margin: 8px 0; }
.rtt-faq summary { cursor: pointer; font-weight: 700; }

/* Khung đặt tour — thông số theo mẫu netlify (viền 2px #c9e1de, bo 16px, đệm 24px; ô bước nền #f8fafc viền #e2e8f0 bo 12px) */
.rtt-book { position: sticky; top: 76px; align-self: start; border-radius: 16px; } /* chị Hân 21/12/2026: cố định khi cuộn, không thanh trượt trong khung; khung cao hơn màn hình thì JS đặt top âm để dừng ở đáy khung */
.rtt-form { background: #fff; border: 2px solid #c9e1de; border-radius: 16px; padding: 24px; }
.rtt-price-box { padding-bottom: 14px; border-bottom: 1px solid #e2e8f0; margin-bottom: 14px; }
.rtt-lbl { margin: 0; font-size: 11px; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; color: #64748b; }
.rtt-price { margin: 4px 0 0; display: flex; align-items: baseline; flex-wrap: wrap; gap: 8px; }
.rtt-price strong { font-size: 30px; font-weight: 800; color: #DC143C; line-height: 1.1; }
.rtt-price s { color: #94a3b8; font-size: 13px; font-weight: 600; }
.rtt-giam-tag { margin-left: auto; background: #fff7ed; border: 1px solid #fed7aa; color: #d97706; font-size: 10.5px; font-weight: 700; padding: 2px 10px; border-radius: 9999px; }
.rtt-ngay-ghi { margin: 6px 0 0; font-size: 12px; color: var(--t-dk-2); font-weight: 600; }
.rtt-step { margin: 0 0 16px; }
.rtt-step-t { display: flex; align-items: center; justify-content: space-between; gap: 8px; margin: 0 0 8px; font-size: 11px; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; color: #0f172a; }
.rtt-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px; }
/* «+ Thêm tuỳ chọn» dưới điểm đón: bước 5–7 đóng sẵn (chị Hân 22/12/2026) */
.rtt-tc { margin: 0 0 16px; border: 1px dashed #b9dcd6; border-radius: 12px; background: #fff; }
.rtt-tc > summary { cursor: pointer; list-style: none; display: flex; align-items: baseline; justify-content: space-between; gap: 8px; padding: 12px 14px; font-size: 11px; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; color: var(--t-dk); }
.rtt-tc > summary::-webkit-details-marker { display: none; }
.rtt-tc > summary span::before { content: "+ "; }
.rtt-tc[open] > summary span::before { content: "− "; }
.rtt-tc > summary small { font-size: 11px; font-weight: 500; letter-spacing: 0; text-transform: none; color: #64748b; text-align: right; }
.rtt-tc-noi { padding: 0 10px 2px; }
.rtt-tc-noi > .rtt-step { margin-bottom: 10px; }
.rtt-form input[type="date"], .rtt-form input[type="text"], .rtt-form input[type="tel"], .rtt-form textarea, .rtt-pm input {
  width: 100%; border: 1px solid #e2e8f0; border-radius: 12px; padding: 10px 12px; background: #f8fafc; margin: 0; font-size: 12px; font-weight: 700; color: #0f172a; }
.rtt-box input[type="text"], .rtt-box textarea { background: #fff; font-weight: 500; font-size: 13px; }
.rtt-form input:focus, .rtt-form textarea:focus, .rtt-pm input:focus { outline: 2px solid rgba(49, 130, 123, .3); border-color: var(--t-dk); }
.rtt-goi { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
.rtt-goi button { border: 1px solid #e2e8f0; background: #fff; border-radius: 12px; padding: 10px; font-weight: 600; font-size: 12px; color: #0f172a; cursor: pointer; }
.rtt-goi button[aria-pressed="true"] { border: 2px solid var(--t-dk); background: #eef6f5; font-weight: 700; padding: 9px; }
.rtt-goi-ghi { margin: 8px 0 0; font-size: 11px; color: #15803d; font-weight: 600; }
.rtt-sl { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
.rtt-sl-3 { grid-template-columns: repeat(3, 1fr); }
.rtt-sl-i { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 10px 6px; text-align: center; }
.rtt-sl-i[hidden] { display: none; }
.rtt-sl-i p { margin: 0; font-weight: 700; font-size: 12.5px; color: #0f172a; }
.rtt-sl-i small { display: block; font-size: 10px; color: #64748b; min-height: 14px; line-height: 1.3; }
.rtt-cnt { display: flex; align-items: center; justify-content: center; gap: 8px; margin-top: 6px; }
.rtt-cnt button { width: 22px; height: 22px; border-radius: 6px; border: 1px solid #e2e8f0; background: #fff; cursor: pointer; font-weight: 700; font-size: 12px; line-height: 1; padding: 0; }
.rtt-cnt button:disabled { opacity: .4; cursor: default; }
.rtt-cnt output { min-width: 14px; font-weight: 700; font-size: 13px; }
.rtt-tk { white-space: nowrap; background: #C99000; color: #fff; font-size: 10.5px; padding: 2px 8px; border-radius: 9999px; letter-spacing: 0; text-transform: none; }
.rtt-tam p, .rtt-pm-tom p { display: flex; justify-content: space-between; gap: 8px; margin: 4px 0; font-size: 12.5px; color: #334155; }
.rtt-tam p strong, .rtt-pm-tom p strong { white-space: nowrap; color: #0f172a; }
.rtt-tam-goi { font-weight: 700; color: var(--t-dk-2) !important; }
.rtt-tam-chon { margin: 0 0 8px; padding: 0 0 8px; border-bottom: 1px dashed #e2e8f0; }
.rtt-tam-chon p { margin: 3px 0 !important; font-size: 12px !important; }
.rtt-tam-chon span { color: #64748b; white-space: nowrap; }
.rtt-tam-chon strong { white-space: normal !important; text-align: right; font-weight: 600; color: #0f172a; word-break: break-word; }
.rtt-tam-chon strong.rtt-tam-thieu { color: #b45309; font-weight: 500; }
.rtt-giam strong { color: var(--t-dk) !important; }
.rtt-tong { display: flex; justify-content: space-between; align-items: baseline; gap: 8px; border-top: 1px solid #e2e8f0; margin-top: 10px; padding-top: 10px; }
.rtt-tong span { font-weight: 800; font-size: 14px; color: #0f172a; }
.rtt-tong strong { font-size: 24px; font-weight: 800; color: #DC143C; }
.rtt-nut { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
.rtt-pay, .rtt-tv { display: flex; align-items: center; justify-content: center; border-radius: 12px; padding: 14px 12px; font-weight: 800; font-size: 14px; text-decoration: none; cursor: pointer; }
.rtt-pay { background: var(--t-dk); color: #fff !important; border: 0; }
.rtt-pay:hover { background: var(--t-dk-2); }
.rtt-pay:disabled { opacity: .6; cursor: wait; }
.rtt-tv { border: 2px solid var(--t-dk); color: var(--t-dk) !important; background: #fff; }
.rtt-msg { margin: 10px 0 0; font-size: 12.5px; color: #b45309; }
.rtt-human { margin-top: 10px; }
.rtt-lh p { margin: 0 0 12px; font-size: 14px; }

/* Cửa sổ xác nhận đặt tour (như mẫu) */
.rtt-pm { position: fixed; inset: 0; z-index: 99998; background: rgba(15, 23, 42, .55); display: flex; align-items: center; justify-content: center; padding: 16px; }
.rtt-pm[hidden] { display: none; }
.rtt-pm-box { background: #fff; border-radius: 18px; width: 100%; max-width: 460px; max-height: 92vh; overflow-y: auto; padding: 22px; display: grid; gap: 12px; font-family: 'Be Vietnam Pro', system-ui, sans-serif; }
.rtt-pm-dau { display: flex; justify-content: space-between; gap: 12px; align-items: flex-start; }
.rtt-pm-nho { font-size: 10.5px; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; color: var(--t-dk); background: #eef6f5; padding: 3px 10px; border-radius: 9999px; }
.rtt-pm-t { margin: 8px 0 0; font-size: 18px; font-weight: 800; color: #0f172a; line-height: 1.3; }
.rtt-pm-x { border: 0; background: #f1f5f9; width: 32px; height: 32px; border-radius: 50%; cursor: pointer; flex: none; }
.rtt-pm-tom { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 12px 14px; }
.rtt-pm-tong { border-top: 1px solid #e2e8f0; padding-top: 8px; margin-top: 8px !important; }
.rtt-pm-tong strong { color: #DC143C !important; font-size: 18px; }
.rtt-pm-don { color: #64748b !important; font-size: 12px !important; }
.rtt-pm label { display: grid; gap: 5px; font-size: 11.5px; font-weight: 700; color: #0f172a; }
.rtt-pm-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
.rtt-pm input { background: #fff; font-weight: 500; font-size: 14px; }

.rtt-mbar { display: none; }
.rtt-lb { position: fixed; inset: 0; z-index: 99999; background: rgba(10, 18, 20, .9); display: flex; align-items: center; justify-content: center; }
.rtt-lb[hidden] { display: none; }
.rtt-lb figure { margin: 0; max-width: 92vw; }
.rtt-lb img { max-height: 82vh; width: auto; margin: 0 auto; border-radius: 10px; }
.rtt-lb figcaption { color: #fff; text-align: center; font-size: 13px; margin-top: 8px; }
.rtt-lb button { position: absolute; background: rgba(255, 255, 255, .14); color: #fff; border: 0; border-radius: 50%; width: 44px; height: 44px; font-size: 26px; cursor: pointer; }
.rtt-lb-x { top: 16px; right: 16px; }
.rtt-lb-p { left: 16px; }
.rtt-lb-n { right: 16px; }

@media (max-width: 1100px) {
  .rtt-grid { grid-template-columns: minmax(0, 1fr) 380px; gap: 24px; }
}
@media (max-width: 980px) {
  .rtt-wrap { padding: 18px 16px 0; }
  .rtt-grid { grid-template-columns: minmax(0, 1fr); }
  .rtt-cards { grid-template-columns: 1fr; }
  .rtt-card .rtt-rich ul.rtt-ds2 { grid-template-columns: 1fr; }
  .rtt-pm-2 { grid-template-columns: 1fr; }
  .rtt-menu-o { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  .rtt-book { position: static; max-height: none; overflow: visible; }
  .rtt-gal { grid-template-columns: 1fr 1fr; grid-template-rows: 220px 110px; }
  .rtt-gal-0 { grid-column: 1 / 3; grid-row: 1; }
  .rtt-gal-3 { display: none; }
  .rtt-mbar { display: flex; position: fixed; left: 0; right: 0; bottom: 0; z-index: 50; background: #fff; border-top: 1px solid var(--t-line); padding: 8px 16px; align-items: center; justify-content: space-between; gap: 12px; box-shadow: 0 -6px 18px rgba(0, 0, 0, .06); }
  .rtt-mbar p { margin: 0; display: grid; line-height: 1.2; }
  .rtt-mbar small { color: var(--t-muted); font-size: 11.5px; }
  .rtt-mbar strong { color: var(--t-gia); font-size: 18px; }
  .rtt-mbar a { background: var(--t-dk); color: #fff; font-weight: 700; padding: 10px 18px; border-radius: 12px; text-decoration: none; }
}

/* Khung thanh toán đủ mục như mẫu (chị Hân 21/12/2026) */
.rtt-lbl-hang { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
.rtt-tt { display: flex; gap: 2px; background: #f1f5f9; border-radius: 8px; padding: 2px; }
.rtt-tt button { border: 0; background: transparent; font-size: 10.5px; font-weight: 700; color: #64748b; padding: 3px 6px; border-radius: 6px; cursor: pointer; }
.rtt-tt button[aria-pressed="true"] { background: var(--t-dk); color: #fff; }
.rtt-tt-ghi { margin: 4px 0 0; font-size: 11px; color: #64748b; }
.rtt-step-t > span:first-child { flex: 1; }
.rtt-bg-mo { border: 0; background: none; padding: 0; font-size: 11px; font-weight: 700; color: #d97706; cursor: pointer; text-transform: none; letter-spacing: 0; white-space: nowrap; }
.rtt-bg-mo:hover { text-decoration: underline; }
.rtt-goi-ghi { color: #15803d; }
.rtt-don-nhan { font-size: 10.5px; font-weight: 700; color: var(--t-dk); background: #eef6f5; border: 1px solid #c9e1de; border-radius: 6px; padding: 2px 8px; text-transform: none; letter-spacing: 0; white-space: nowrap; }
.rtt-don-nhan.rtt-don-phu { color: #A87800; background: #fff7ed; border-color: #fed7aa; }
.rtt-don-chon { width: 100%; border: 2px solid var(--t-dk); border-radius: 12px; padding: 10px 12px; background: #fff; font-size: 13px; font-weight: 700; color: #0f172a; margin: 0 0 8px; }
.rtt-don-ghi { margin: 0 0 8px; font-size: 11.5px; color: #A87800; }
.rtt-don-ghi.rtt-don-ghi-vung { color: var(--t-dk); margin: 8px 0 0; font-weight: 600; }
.rtt-o-dc { position: relative; }
.rtt-goiy { position: absolute; left: 0; right: 0; top: 100%; z-index: 1001; margin: 4px 0 0; padding: 4px; list-style: none; background: #fff; border: 1px solid #cbd5e1; border-radius: 10px; box-shadow: 0 10px 25px -5px rgba(15, 23, 42, .2); max-height: 240px; overflow-y: auto; }
.rtt-goiy li { padding: 8px 10px; font-size: 12.5px; color: #0f172a; border-radius: 8px; cursor: pointer; line-height: 1.4; }
.rtt-goiy li:hover { background: #eef6f5; }
.rtt-goiy .rtt-goiy-0 { color: #64748b; cursor: default; }
.rtt-goiy .rtt-goiy-0:hover { background: none; }
.rtt-bd { margin-top: 8px; }
.rtt-bd-ghi { margin: 6px 0 4px; font-size: 11px; color: #64748b; }
.rtt-bd-tra { margin-top: 6px; }
.rtt-bd-tra + .rtt-o-dc input { margin-top: 6px; }
.rtt-bd-tay { border: 0; background: none; padding: 4px 0; font-size: 11.5px; font-weight: 700; color: #b45309; text-decoration: underline; cursor: pointer; }
.rtt-bd-vh { margin: 8px 0 0; padding: 7px 10px; border-radius: 10px; background: #fff7ed; border: 1px solid #fed7aa; color: #A87800; font-size: 12px; font-weight: 700; }

.rtt-hl-hang { display: flex; align-items: center; justify-content: space-between; gap: 10px; border-top: 1px solid #e2e8f0; margin-top: 10px; padding-top: 10px; }
.rtt-hl-hang p { margin: 0; font-size: 12.5px; font-weight: 700; color: #0f172a; }
.rtt-hl-hang small { font-size: 10.5px; color: #64748b; }
.rtt-chk { display: flex; align-items: center; justify-content: space-between; gap: 10px; font-size: 13px; color: #334155; margin: 0 0 10px; cursor: pointer; }
.rtt-chk input { width: 18px; height: 18px; accent-color: var(--t-dk); }
.rtt-hdv { display: grid; gap: 6px; margin: 0 0 10px; font-size: 12.5px; font-weight: 700; color: #0f172a; }
.rtt-hdv select { border: 1px solid #e2e8f0; border-radius: 10px; padding: 8px 10px; background: #fff; font-size: 13px; }
.rtt-cu { border-top: 1px solid #e2e8f0; padding-top: 10px; }
.rtt-cu p { display: flex; justify-content: space-between; gap: 8px; margin: 0 0 6px; font-size: 12.5px; font-weight: 700; color: #d97706; }
.rtt-cu a { color: var(--t-dk); font-size: 11.5px; text-decoration: none; }
.rtt-cu small { display: block; margin-top: 6px; font-size: 10.5px; color: #64748b; }
.rtt-form .rtt-cu input { background: #fff; font-weight: 500; font-size: 13px; box-sizing: border-box; }
.rtt-them-dv { background: #fff; border-color: #fde68a; }
.rtt-them-dv .rtt-step-t { color: #b45309; }
.rtt-sw-mo { border: 0; background: none; font-size: 11px; font-weight: 700; color: #b45309; text-decoration: underline; cursor: pointer; text-transform: none; letter-spacing: 0; }
.rtt-sw-phu { font-size: 11px; color: #92400e; }
.rtt-sw-ds { margin-top: 6px; display: grid; gap: 2px; }
.rtt-sw-i { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 9px 0 9px 12px; }
.rtt-sw-i > div:first-child { min-width: 0; }
.rtt-sw-i p { margin: 0 0 2px; font-size: 13px; font-weight: 700; color: #0f172a; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.rtt-sw-i small { font-size: 11.5px; color: #d97706; }
.rtt-sw-i small b { font-weight: 800; }
.rtt-sw-i small s { color: #94a3b8; font-weight: 500; margin-left: 2px; }
.rtt-sw-nhom { margin: 12px 0 2px; font-size: 11.5px; font-weight: 800; letter-spacing: .04em; text-transform: uppercase; color: var(--t-dk); line-height: 1.45; }
.rtt-sw-mt { color: #64748b; font-weight: 500; }
.rtt-tong small { display: block; font-size: 11px; font-weight: 600; color: #15803d; }
.rtt-huy { margin: 10px 0 0; text-align: center; font-size: 11.5px; color: #64748b; }
.rtt-bg { position: fixed; inset: 0; z-index: 99998; background: rgba(15, 23, 42, .55); display: flex; align-items: center; justify-content: center; padding: 16px; }
.rtt-bg[hidden] { display: none; }
.rtt-bg-box { background: #fff; border-radius: 18px; width: 100%; max-width: 768px; max-height: 90vh; overflow-y: auto; padding: 20px 22px; font-family: 'Be Vietnam Pro', system-ui, sans-serif; box-shadow: 0 25px 50px -12px rgba(0,0,0,.25); }
.rtt-bg-dau { padding-bottom: 16px; border-bottom: 1px solid #e2e8f0; }
.rtt-bg-mo-ta { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; margin: 18px 0 14px; font-size: 13px; }
.rtt-bg-mo-ta p { margin: 0; flex: 1 1 320px; color: #334155; font-weight: 500; line-height: 1.55; }
.rtt-bg-cuon { overflow-x: auto; border: 1px solid #e2e8f0; border-radius: 12px; }
.rtt-bg-bang { width: 100%; border-collapse: collapse; font-size: 13px; }
.rtt-bg-bang th, .rtt-bg-bang td { padding: 10px 16px; text-align: left; white-space: nowrap; }
.rtt-bg-bang th { background: #eef6f5; color: var(--t-dk); font-weight: 700; border-bottom: 1px solid #cfe5e1; }
.rtt-bg-bang td { border-top: 1px solid #e2e8f0; color: #334155; }
.rtt-bg-bang td:first-child { font-weight: 700; color: #0f172a; }
.rtt-bg-bang .rtt-bg-gia { font-weight: 800; color: #DC143C; }
.rtt-bg-bang .rtt-bg-ud { color: #64748b; }
.rtt-bg-luu { margin-top: 14px; padding: 12px 14px; border-radius: 12px; background: #fffbeb; border: 1px solid #fde68a; font-size: 12px; color: #334155; line-height: 1.55; }
.rtt-bg-luu p { margin: 2px 0; }
.rtt-bg-luu .rtt-bg-luu-t { font-weight: 700; color: #b45309; margin-bottom: 4px; }

/* Điện thoại: khung đặt tour trượt từ dưới lên kiểu Klook (chị Hân 22/12/2026) — chỉ màn hình điện thoại, máy tính giữ khung thanh toán như cũ */
.rtt-sh-dau, .rtt-sh-nen, .rtt-mbar-tv { display: none; }
@media (max-width: 767px) {
  .rtt-book { position: fixed !important; left: 0; right: 0; bottom: 0; top: auto !important; margin: 0 !important; height: 88vh; height: 88dvh; max-height: none; overflow-y: auto; overscroll-behavior: contain; -webkit-overflow-scrolling: touch;
    z-index: 9990; background: #fff; border-radius: 18px 18px 0 0; padding: 0 16px 96px; box-shadow: 0 -12px 32px rgba(15, 23, 42, .18); transform: translateY(105%); visibility: hidden; transition: transform .28s ease, visibility 0s linear .28s; }
  .rtt-sh-mo .rtt-book { transform: none; visibility: visible; transition: transform .28s ease; }
  .rtt-sh-dau { display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 4; background: #fff; margin: 0 -16px 12px; padding: 14px 16px 10px; border-bottom: 1px solid var(--t-line); }
  .rtt-sh-dau strong { font-size: 16px; color: #0f172a; }
  .rtt-sh-x { border: 0; background: #f1f5f9; width: 34px; height: 34px; border-radius: 50%; font-size: 22px !important; line-height: 1; padding: 0; cursor: pointer; color: #334155; display: flex; align-items: center; justify-content: center; }
  .rtt-sh-nen { position: fixed; inset: 0; z-index: 9989; background: rgba(15, 23, 42, .5); }
  .rtt-sh-mo .rtt-sh-nen { display: block; }
  html.rtt-sh-mo, html.rtt-sh-mo body { overflow: hidden; }
  .rtt-sh-mo .rtt-mbar { z-index: 9991; }
  .rtt-book [data-dat] > .rtt-nut { display: none; } /* Tư vấn + Thanh toán nằm cùng thanh dưới */
  .rtt-mbar-nut { display: flex; gap: 8px; align-items: center; }
  .rtt-sh-mo .rtt-mbar .rtt-mbar-tv { display: inline-flex; align-items: center; background: #fff; color: var(--t-dk); border: 1px solid var(--t-dk); padding: 9px 14px; }
}
/* Điện thoại: nút chat / avatar / lên đầu trang nổi phía trên thanh đặt tour, không đè chữ giá và nút (chị Hân 22/12/2026); khung đặt mở thì ẩn */
@media (max-width: 980px) {
  .gsb-buttons, #pancake-chat-plugin-root, .back-to-top { bottom: 84px !important; }
  .pc-contact-bar { bottom: 150px !important; }
  .rtt-sh-mo .gsb-buttons, .rtt-sh-mo #pancake-chat-plugin-root, .rtt-sh-mo .back-to-top, .rtt-sh-mo .pc-contact-bar { display: none !important; }
}
/* Popup Xác nhận đặt tour (chị Hân duyệt 30/12/2026): chọn cách thanh toán kiểu trang Routine, máy tính 2 cột, điện thoại thu gọn + thanh đáy. */
.rtt-tt { border: 1px solid #ece7dc; background: #fffdf8; border-radius: 14px; padding: 14px; display: grid; gap: 10px; }
.rtt-tt-t { margin: 0; font-size: 15px; font-weight: 800; color: #0f172a; }
.rtt-pm .rtt-tt-o { display: grid; grid-template-columns: 20px 1fr; gap: 4px 10px; align-items: start; border: 1px solid #d6d3cc; border-radius: 12px;
  padding: 12px 14px; cursor: pointer; background: #fff; font-weight: 500; }
.rtt-pm .rtt-tt-o:has(input:checked) { border: 2px solid #1e293b; padding: 11px 13px; }
.rtt-pm .rtt-tt-o input { width: 18px; height: 18px; margin: 1px 0 0; padding: 0; accent-color: #1e293b; grid-row: span 2; }
.rtt-tt-ten { font-size: 14px; font-weight: 700; color: #0f172a; }
.rtt-tt-ten small { font-weight: 500; color: #64748b; font-size: 11.5px; margin-left: 4px; }
.rtt-tt-phu { font-size: 12px; color: #64748b; line-height: 1.45; }
.rtt-tt-the { display: flex; flex-wrap: wrap; gap: 6px; }
.rtt-tt-the span { display: inline-flex; align-items: center; height: 24px; padding: 0 8px; border: 1px solid #e2e8f0; border-radius: 5px; background: #fff;
  font: 800 10.5px/1 Arial, sans-serif; color: #1e293b; }
.rtt-tt-the .visa { color: #1a1f71; font-style: italic; font-size: 11.5px; }
.rtt-tt-the .jcb { color: #0b7a3e; }
.rtt-tt-the .amex { background: #2e77bb; color: #fff; border-color: #2e77bb; font-size: 9px; }
.rtt-tt-the .mc { gap: 0; padding: 0 7px; }
.rtt-tt-the .mc i { width: 12px; height: 12px; border-radius: 50%; background: #eb001b; display: block; }
.rtt-tt-the .mc i + i { background: #f79e1b; margin-left: -5px; opacity: .9; }
.rtt-tt-the .atm { font: 600 11px/1 'Be Vietnam Pro', system-ui, sans-serif; }
/* Gọn, không thanh trượt trong popup: máy tính chia 2 cột (trái tóm tắt · phải thông tin + thanh toán);
 * màn hình thấp / điện thoại: cả lớp nền cuộn, khung popup không có thanh trượt riêng. */
.rtt-pm { overflow-y: auto; align-items: flex-start; }
.rtt-pm-box { max-height: none; overflow: visible; margin: auto 0; gap: 10px; padding: 18px 20px; }
.rtt-pm-tom { padding: 10px 12px; }
.rtt-pm-tom p { margin: 2px 0; }
.rtt-pm-t { font-size: 16px; margin-top: 6px; }
.rtt-tt { padding: 10px 12px; gap: 8px; }
.rtt-pm .rtt-tt-o { padding: 9px 12px; }
.rtt-pm .rtt-tt-o:has(input:checked) { padding: 8px 11px; }
@media (min-width: 820px) {
  .rtt-pm { align-items: center; }
  .rtt-pm-box { max-width: 820px; grid-template-columns: 1fr 1fr; column-gap: 20px; align-content: start; }
  .rtt-pm-box > * { grid-column: 2; }
  .rtt-pm-box > .rtt-pm-dau { grid-column: 1 / -1; }
  .rtt-pm-box > .rtt-pm-tom { grid-column: 1; grid-row: 2 / span 6; align-self: start; }
}
/* Thanh chốt: máy tính chỉ là nút; điện thoại ghim đáy màn hình kèm tổng tiền */
.rtt-pm-chot { display: grid; }
.rtt-pm-chot-t { display: none; }
.rtt-pm .rtt-pay.dang { opacity: .75; cursor: progress; }
.rtt-pm .rtt-pay.dang::before { content: ''; display: inline-block; width: 14px; height: 14px; margin-right: 8px; vertical-align: -2px;
  border: 2px solid rgba(255,255,255,.45); border-top-color: #fff; border-radius: 50%; animation: rtt-xoay .8s linear infinite; }
@keyframes rtt-xoay { to { transform: rotate(360deg); } }
/* Popup mở: ẩn chat / nút nổi để không đè lên popup */
html.rtt-pm-mo #pancake-chat-plugin-root, html.rtt-pm-mo .gsb-buttons, html.rtt-pm-mo .back-to-top, html.rtt-pm-mo .pc-contact-bar,
html.rtt-pm-mo .cmplz-manage-consent, html.rtt-pm-mo .rtt-mbar { display: none !important; }
/* Popup mở: khoá cuộn trang phía sau. iPhone cuộn lan ra trang sau → thanh địa chỉ thu lại, lộ chữ trang dưới thanh tổng tiền (chị Hân 31/12/2026) */
html.rtt-pm-mo, html.rtt-pm-mo body { overflow: hidden !important; }
.rtt-pm { overscroll-behavior: contain; }
@media (max-width: 819px) {
  .rtt-pm { background: #fff; }
  /* Lớp trắng cố định tràn quá mép trên / dưới, nằm ngay dưới popup: iPhone xê dịch khung nhìn (bàn phím đóng, thanh địa chỉ thu) thì chỗ hở vẫn trắng, không lộ trang (chị Hân 31/12/2026) */
  html.rtt-pm-mo::after { content: ""; position: fixed; left: 0; right: 0; top: -50vh; bottom: -50vh; background: #fff; z-index: 99997; pointer-events: none; }
  /* Ẩn hẳn nội dung trang phía sau khi popup mở (giữ vị trí cuộn): Safari iPhone vẫn lộ chữ ở bản EN (chị Hân 31/12/2026) */
  html.rtt-pm-mo body > *:not(.rt-tour-v2), html.rtt-pm-mo .rt-tour-v2 > *:not(.rtt-pm) { visibility: hidden !important; }
}
@media (max-width: 819px) {
  .rtt-pm { padding: 0; }
  .rtt-pm-box { border-radius: 18px 18px 0 0; margin: auto 0 0; padding-bottom: 0; min-height: 100%; align-content: start; }
  .rtt-pm-chot { position: sticky; bottom: 0; z-index: 2; grid-template-columns: auto 1fr; align-items: center; gap: 12px;
    margin: 4px -20px 0; padding: 10px 20px calc(10px + env(safe-area-inset-bottom)); background: #fff; box-shadow: 0 -6px 16px rgba(15,23,42,.08); }
  .rtt-pm-chot-t { display: grid; line-height: 1.2; }
  .rtt-pm-chot-t small { font-size: 11px; color: #64748b; }
  .rtt-pm-chot-t strong { font-size: 17px; font-weight: 800; color: #DC143C; }
  .rtt-pm-chot .rtt-pay { padding-left: 10px; padding-right: 10px; }
}
/* Điện thoại: 2 cách thanh toán nằm cạnh nhau để thấy cả 2 trên màn hình (máy tính giữ xếp dọc) */
@media (max-width: 819px) {
  .rtt-tt { grid-template-columns: 1fr 1fr; gap: 8px; padding: 10px; }
  .rtt-tt-t { grid-column: 1 / -1; font-size: 14px; }
  .rtt-pm .rtt-tt-o { grid-template-columns: 16px 1fr; gap: 3px 7px; padding: 9px 9px; align-content: start; }
  .rtt-pm .rtt-tt-o:has(input:checked) { padding: 8px 8px; }
  .rtt-pm .rtt-tt-o input { width: 16px; height: 16px; }
  .rtt-tt-ten { font-size: 13px; line-height: 1.3; }
  .rtt-tt-ten small { display: block; margin: 2px 0 0; font-size: 11px; }
  .rtt-tt-phu { font-size: 11px; }
  .rtt-tt-the { gap: 3px; }
  .rtt-tt-the span { height: 18px; padding: 0 4px; font-size: 8.5px; }
  .rtt-tt-the .visa { font-size: 9.5px; }
  .rtt-tt-the .amex { font-size: 7.5px; }
  .rtt-tt-the .mc i { width: 9px; height: 9px; }
  .rtt-tt-the .atm { font-size: 9px; }
}
/* Tóm tắt thu gọn: chỉ điện thoại */
.rtt-pm-gon { display: none; }
@media (max-width: 819px) {
  .rtt-pm-tom { padding: 0; overflow: hidden; }
  .rtt-pm-gon { display: flex; width: 100%; justify-content: space-between; align-items: center; gap: 8px; border: 0; background: none;
    padding: 10px 12px; font: 700 12.5px/1.35 'Be Vietnam Pro', system-ui, sans-serif; color: #0f172a; text-align: left; cursor: pointer; }
  .rtt-pm-gon em { font-style: normal; font-weight: 600; color: var(--t-dk, #31827b); white-space: nowrap; font-size: 12px; }
  .rtt-pm-tom:not(.mo) > :not(.rtt-pm-gon) { display: none; }
  .rtt-pm-tom.mo > :not(.rtt-pm-gon) { margin-left: 12px; margin-right: 12px; }
  .rtt-pm-tom.mo { padding-bottom: 10px; }
  .rtt-pm-tom.mo .rtt-pm-gon { border-bottom: 1px solid #e2e8f0; margin-bottom: 6px; }
}
/* Điện thoại: popup phủ kín màn hình, thanh tổng tiền + nút luôn ở đáy */
@media (max-width: 819px) {
  .rtt-pm-box { display: flex; flex-direction: column; min-height: 100vh; min-height: 100dvh; border-radius: 0; margin: 0; }
  .rtt-pm-chot { margin-top: auto; }
}

.rtt-pm-phi { color: #334155; }

/* Trang ngôn ngữ khác: ô Phone / WhatsApp + bảng chọn mã quốc gia (chị Hân duyệt 30/12/2026) */
.rtt-pm .rtt-pm-2 .rtt-sdt-o { grid-column: 1 / -1; }
.rtt-sdt { position: relative; display: flex; gap: 6px; align-items: stretch; }
.rtt-sdt input[type="tel"] { flex: 1; min-width: 0; }
.rtt-qg-nut { flex: none; display: inline-flex; align-items: center; gap: 7px; border: 1px solid #cbd5e1; border-radius: 10px; background: #fff; padding: 0 10px;
  font: 700 14px 'Be Vietnam Pro', system-ui, sans-serif; color: #0f172a; cursor: pointer; min-height: 42px; }
.rtt-qg-nut:hover, .rtt-qg-nut[aria-expanded="true"] { border-color: #31827b; box-shadow: 0 0 0 3px rgba(49, 130, 123, .12); }
.rtt-qg-nut .fi, .rtt-qg-ds .fi { width: 20px; height: 15px; border-radius: 3px; box-shadow: 0 0 0 1px rgba(15, 23, 42, .08); flex: none; background-size: cover; }
.rtt-qg-nut i { width: 0; height: 0; border-left: 4px solid transparent; border-right: 4px solid transparent; border-top: 5px solid #64748b; }
.rtt-qg-ds { position: absolute; z-index: 5; top: calc(100% + 6px); left: 0; right: 0; background: #fff; border: 1px solid #e2e8f0; border-radius: 14px;
  box-shadow: 0 16px 40px rgba(15, 23, 42, .16); padding: 8px; }
.rtt-qg-ds[hidden] { display: none; }
.rtt-pm .rtt-qg-tim { width: 100%; box-sizing: border-box; border: 1px solid #e2e8f0; border-radius: 10px; padding: 9px 12px 9px 34px; font: 500 14px 'Be Vietnam Pro', system-ui, sans-serif;
  background: #f8fafc url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='none' stroke='%2364748b' stroke-width='2'%3E%3Ccircle cx='7' cy='7' r='5'/%3E%3Cpath d='m11 11 4 4'/%3E%3C/svg%3E") no-repeat 11px center; outline: none; }
.rtt-pm .rtt-qg-tim:focus { border-color: #31827b; background-color: #fff; }
.rtt-qg-ds ul { list-style: none; margin: 6px 0 0; padding: 0; max-height: 240px; overflow-y: auto; overscroll-behavior: contain; }
.rtt-qg-ds li[data-qg] { display: flex; align-items: center; gap: 10px; padding: 8px 10px; border-radius: 8px; cursor: pointer; font-size: 14px; color: #0f172a; }
.rtt-qg-ds li[data-qg] span:not(.fi) { flex: 1; min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.rtt-qg-ds li em { font-style: normal; color: #64748b; font-weight: 600; font-size: 13px; }
.rtt-qg-ds li[data-qg]:hover { background: #f1f5f9; }
.rtt-qg-ds li[aria-selected] { background: #eef6f5; font-weight: 700; }
.rtt-qg-ds li[aria-selected] em { color: #1f5f59; }
.rtt-qg-ds .nhom { padding: 8px 10px 4px; font-size: 11px; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; color: #94a3b8; }
.rtt-qg-ds .trong { padding: 12px 10px; color: #64748b; font-size: 13px; }
RTTND;
?>
</style>
<script id="rt-tour-js">
<?php echo <<<'RTTND'
/* Rooty · Tour trong ngày giao diện mới (snippet riêng, chị Hân 19/12/2026) */
(function () {
  var main = document.querySelector('.rt-tour-v2');
  if (!main) return;
  var tien = function (n) { return Number(n).toLocaleString('vi-VN') + 'đ'; };
  var vnDate = function (iso) { return iso.split('-').reverse().join('/'); };
  // bản dịch (chị Hân 22/12/2026): chữ khách nhìn thấy dịch theo bảng window.RTT_T (trang tiếng Việt: bảng rỗng → giữ nguyên)
  var T = function (s) { var d = window.RTT_T || {}; return Object.prototype.hasOwnProperty.call(d, s) ? d[s] : s; };

  /* ---- Ảnh: bấm để phóng to, chuyển ảnh ---- */
  var all = Array.prototype.map.call(main.querySelectorAll('.rtt-gal-all i'), function (i) {
    return { src: i.getAttribute('data-src'), alt: i.getAttribute('data-alt') || '' };
  });
  var lb = main.querySelector('.rtt-lb'), cur = 0;
  var show = function (k) {
    if (!all.length) return;
    cur = (k + all.length) % all.length;
    lb.querySelector('img').src = all[cur].src;
    lb.querySelector('img').alt = all[cur].alt;
    lb.querySelector('figcaption').textContent = (cur + 1) + ' / ' + all.length + (all[cur].alt ? ' · ' + all[cur].alt : '');
    lb.hidden = false;
  };
  Array.prototype.forEach.call(main.querySelectorAll('.rtt-gal-i'), function (b) {
    b.addEventListener('click', function () { show(Number(b.dataset.i)); });
  });
  lb.querySelector('.rtt-lb-x').addEventListener('click', function () { lb.hidden = true; });
  lb.querySelector('.rtt-lb-p').addEventListener('click', function () { show(cur - 1); });
  lb.querySelector('.rtt-lb-n').addEventListener('click', function () { show(cur + 1); });
  lb.addEventListener('click', function (e) { if (e.target === lb) lb.hidden = true; });
  document.addEventListener('keydown', function (e) {
    if (lb.hidden) return;
    if (e.key === 'Escape') lb.hidden = true;
    if (e.key === 'ArrowLeft') show(cur - 1);
    if (e.key === 'ArrowRight') show(cur + 1);
  });

  /* ---- «Tải lịch trình» (như mẫu): tệp chữ từ nội dung lịch trình trên trang ---- */
  var tai = main.querySelector('[data-tai]');
  if (tai) tai.addEventListener('click', function () {
    var lt = main.querySelector('#sec-itinerary'), h1 = main.querySelector('h1');
    var meta = main.querySelector('.rtt-meta');
    var chu = ['ROOTY TRIP PHÚ QUỐC – ' + h1.textContent.trim().toUpperCase(), (meta ? meta.innerText.replace(/\s*\n\s*/g, ' · ') : ''),
      'Hotline / Zalo: 088.606.8886 · cskh@rootytrip.com', '', lt.innerText.replace(/^PHẦN 2[^\n]*\n/i, '').trim(), '', location.href.split('?')[0]].join('\n');
    var a = document.createElement('a');
    a.href = URL.createObjectURL(new Blob([chu], { type: 'text/plain;charset=utf-8' }));
    a.download = 'lich-trinh-' + (location.pathname.split('/').filter(Boolean).pop() || 'tour') + '.txt';
    document.body.appendChild(a);
    a.click();
    setTimeout(function () { URL.revokeObjectURL(a.href); a.remove(); }, 500);
  });

  /* ---- Thanh mục: tô mục đang xem ---- */
  var tabs = Array.prototype.slice.call(main.querySelectorAll('.rtt-tabs a'));
  if ('IntersectionObserver' in window && tabs.length) {
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (e) {
        if (!e.isIntersecting) return;
        tabs.forEach(function (a) { a.classList.toggle('on', a.getAttribute('href') === '#' + e.target.id); });
      });
    }, { rootMargin: '-30% 0px -60% 0px' });
    tabs.forEach(function (a) { var s = main.querySelector(a.getAttribute('href')); if (s) io.observe(s); });
  }

  // Khung đặt tour cố định khi cuộn trang mà không cuộn trong khung: cao hơn màn hình thì dính theo đáy khung
  var book = main.querySelector('.rtt-book');
  if (book) {
    // chị Hân 22/12/2026: đầu khung ngang đầu phần Giới thiệu (dưới hàng tab), chỉ khi 2 cột
    var dauGt = main.querySelector('#sec-overview') || main.querySelector('.rtt-main .rtt-sec'), cot = main.querySelector('.rtt-main');
    var dinh = function () {
      var hai = cot && book.getBoundingClientRect().left >= cot.getBoundingClientRect().right;
      book.style.marginTop = hai && dauGt ? Math.max(0, Math.round(dauGt.getBoundingClientRect().top - cot.getBoundingClientRect().top)) + 'px' : '';
      book.style.top = Math.min(76, window.innerHeight - book.offsetHeight - 16) + 'px';
    };
    dinh();
    window.addEventListener('resize', dinh);
    if ('ResizeObserver' in window) new ResizeObserver(dinh).observe(book);
  }

  /* ---- Khung đặt tour (theo mẫu netlify) · giá theo «Bảng giá đặt tour» trong CMS — máy chủ tính lại khi tạo đơn ---- */
  var form = main.querySelector('.rtt-form');
  var goi = JSON.parse(form.dataset.goi || '[]');
  var BT = JSON.parse(form.dataset.cfg || 'null');
  var C = BT ? BT.cfg : null, O = BT ? BT.opt : { ty_gia: [], xe: [], seawalker: [] };
  var st = { i: Number(form.dataset.chon || 0), ngay: '', nl: 1, te: 0, eb: 0, hl: 0, don: -1, tra: -9, lat: null, lng: null, tlat: null, tlng: null, tutuc: false, an: false, ve: false, hdv: -1, sw: {}, tt: 'VND' };
  var VUNG = O.vung || [], BD = VUNG.length > 0; // vùng đón (vẽ trong quản trị)
  var $ = function (s) { return form.querySelector(s); };
  // Ưu đãi B2C + ưu đãi nhóm chỉ áp cho ngày đi đến hết mốc CMS (trống = luôn áp)
  var b2cCon = function () { return !(C && C.b2c_den) || !st.ngay || st.ngay <= C.b2c_den; };
  var ngay = $('[name="ngay"]'), msg = $('.rtt-msg');
  // Ngày đi sớm nhất còn nhận đặt online theo giờ Việt Nam (giờ chốt + số ngày trong CMS; trang có thể bị cache nên tính lại ở trình duyệt)
  var ngaySom = function () {
    var vn = new Date(Date.now() + 7 * 3600 * 1000), gio = O.chot_gio === undefined ? 15 : O.chot_gio, n = O.chot_ngay === undefined ? 1 : O.chot_ngay;
    var d = new Date(Date.UTC(vn.getUTCFullYear(), vn.getUTCMonth(), vn.getUTCDate() + n + (vn.getUTCHours() >= gio ? 1 : 0)));
    return d.toISOString().slice(0, 10);
  };
  if (BT) ngay.min = ngaySom();
  var KHOA = T('Ngày này không còn nhận đặt online. Vui lòng chọn ngày khác hoặc gọi hotline 088.606.8886.');
  // Ngày khoá của gói đang chọn (dòng «Khoá ngày» trong «Giá theo ngày đi», chị Hân 31/12/2026) — máy chủ cũng không tạo đơn
  var KHOA_NGAY = T('Ngày này không nhận đặt online, vui lòng chọn ngày khác hoặc gọi hotline 088.606.8886.');
  var khoaNgay = function () { return !!st.ngay && ((goi[st.i] || {}).khoa || []).some(function (l) { return st.ngay >= l.tu && st.ngay <= l.den; }); };
  var pm = main.querySelector('.rtt-pm'), pmf = pm.querySelector('form'), pmMsg = pm.querySelector('.rtt-msg'), pay = pm.querySelector('.rtt-pay');
  var bao = function (t, el) { el = el || msg; el.textContent = t; el.hidden = !t; };
  var laGhep = function (t) { return /gh[eé]p|join|shared|group/i.test(t || ''); };
  var laRieng = function (t) { return /riêng|rieng|private|vip|私人|包团|프라이빗|プライベート|貸切|индивидуал|частн/i.test(t || ''); };
  // tour chưa có «Bảng giá đặt tour»: gói có giá tính như tour ghép (giá gói × số khách); gói riêng / VIP / chưa giá → liên hệ (chị Hân 24/12/2026)
  var rieng = function () { var g = goi[st.i] || {}; if (!C) return !(g.nl > 0) || laRieng(g.ten); return 'ghep' in g ? !g.ghep : !laGhep(g.ten); }; // bản dịch: cờ ghép theo gói tiếng Việt
  var esc = function (s) { return String(s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); };

  // Tiền tệ: chỉ quy đổi để xem, thanh toán vẫn VNĐ (tỷ giá nhập ở «Sản phẩm › Cài đặt tour trong ngày»)
  var tt = function (n) {
    if (st.tt === 'VND') return tien(n);
    var r = (O.ty_gia || []).filter(function (x) { return x.ma === st.tt; })[0];
    if (!r) return tien(n);
    var v = n / r.vnd;
    return (Math.abs(v) >= 100 ? Math.round(v).toLocaleString('vi-VN') : v.toFixed(2)) + ' ' + st.tt;
  };
  var xe = function () {
    var n = st.nl + st.te + st.eb;
    return (O.xe || []).filter(function (x) { return n <= x.den; })[0] || null;
  };
  var theoBac = function (s, n) {
    var kq = null;
    String(s || '').split(',').forEach(function (p) {
      var m = p.match(/^\s*(\d+)\s*-\s*(\d+)\s*:\s*(\d+)/);
      if (m && n >= +m[1] && n <= +m[2]) kq = +m[3];
    });
    return kq;
  };
  // Giá gói tour ghép theo ngày đi: dòng «Giá theo ngày đi» khớp sau cùng; không có thì giá gói
  var giaGhep = function () {
    var g = goi[st.i] || { nl: 0, te: 0, lich: [] }, out = { nl: g.nl, te: g.te, ghi: '' };
    if (st.ngay) {
      (g.lich || []).forEach(function (l) {
        // dòng trên được ưu tiên, ô trống = giữ giá gói (giống máy chủ / #87722)
        if (!out.ghi && st.ngay >= l.tu && st.ngay <= (l.den || '9999-12-31')) out = { nl: l.nl || g.nl, te: l.te || g.te, ghi: l.ghi || (T('Giá áp dụng từ ') + vnDate(l.tu)) };
      });
    }
    return out;
  };
  // Giá tour riêng theo ngày (tab Tour riêng): dòng trên cùng khớp ngày — cùng quy tắc với rooty_tnd_quy_tac() ở máy chủ
  var quyTac = function () {
    if (!C || !st.ngay) return null;
    return (C.gia_ngay || []).filter(function (r) { return r.kieu !== 'gia' && st.ngay >= r.tu && st.ngay <= r.den; })[0] || null;
  };
  var dieuChinh = function (gia, q, muc) {
    if (q.kieu === 'pt') return gia > 0 ? Math.max(0, Math.round(gia * (100 + q.nl) / 100 / 1000) * 1000) : 0;
    return Math.max(0, gia + (+muc || 0));
  };

  // Cùng công thức với rooty_tnd_tinh() ở máy chủ
  var tinh = function () {
    if (BD) {
      st.don = st.tutuc ? -2 : st.lat === null ? -1 : diemKhu(khu(st.lat, st.lng));
      st.tra = !st.tutuc && rieng() && st.tlat !== null ? diemKhu(khu(st.tlat, st.tlng)) : -9;
    }
    var g = goi[st.i] || {}, nl = st.nl, te = st.te, kq = { ok: false, loi: '', lh: false, vh: false, tour: 0, dong: [], phi: [], tk: 0, don_nl: 0, don_te: 0, ghi: '' };
    if (rieng()) {
      if (!C || !C.rieng_bat) { kq.lh = true; return kq; }
      var ve = nl + te / 2, bv = Math.max(Math.floor(ve), C.rieng_min), b = null;
      C.rieng_bac.forEach(function (x) { if (bv >= x.tu && (x.den === '' || x.den === 0 || bv <= x.den)) b = x; });
      if (!b || !b.nl) { kq.lh = true; kq.loi = T('Đoàn ') + bv + T(' khách cần điều hành báo giá. Vui lòng liên hệ Rooty Trip.'); return kq; }
      var gn = b.nl, gt = b.te !== '' ? b.te : Math.round(gn / 2), qv = quyTac();
      if (qv) { gn = dieuChinh(gn, qv, qv.nl); gt = dieuChinh(gt, qv, qv.te); kq.ghi = qv.ghi || (T('Giá theo ngày đi ') + vnDate(st.ngay)); }
      var tour = ve < C.rieng_min ? gn * C.rieng_min : nl * gn + te * gt;
      kq.don_nl = gn; kq.don_te = gt;
      kq.dong.push([ve < C.rieng_min ? T('Tour riêng · mức tối thiểu ') + C.rieng_min + T(' khách × ') + tt(gn) : nl + T(' người lớn × ') + tt(gn) + (te ? ' + ' + te + T(' trẻ em × ') + tt(gt) : ''), tour]);
      if (C.rieng_giam_pt > 0 && (C.rieng_giam === 'luon' || (C.rieng_giam === 'tu10' && ve >= 10))) {
        var gg = Math.round(tour * C.rieng_giam_pt / 100 / 1000) * 1000;
        tour -= gg; kq.tk += gg;
        kq.dong.push([T('Ưu đãi tour riêng −') + C.rieng_giam_pt + '%', -gg]);
      }
      if (C.ve_nl && (!C.ve_tu_chon || st.ve)) {
        var tv = nl * C.ve_nl + te * C.ve_te;
        tour += tv;
        kq.dong.push([T(C.ve_ten) + ' (' + nl + ' × ' + tt(C.ve_nl) + (te ? ' + ' + te + ' × ' + tt(C.ve_te) : '') + ')', tv]);
      }
      kq.tour = tour;
      var x = xe();
      // mức phụ thu theo xe của một điểm: 0 = không phụ thu, null = Vận hành xác nhận; đón + trả 2 điểm → lấy mức cao hơn
      var mv = function (k) {
        if (k === -1 || k === -9) return 0;
        var d = k >= 0 ? C.don_rieng[k] : null, m = d && x ? d['x' + x.cho] : -1;
        return m === '' || m < 0 || m === undefined ? null : m;
      };
      if (st.don === -2) {
        if (C.khong_xe && x && x.giam) kq.phi.push([T('Không dùng xe đưa đón (xe ') + x.cho + T(' chỗ)'), -x.giam]);
      } else {
        var m1 = mv(st.don), m2 = mv(st.tra);
        if (m1 === null || m2 === null) kq.vh = true;
        var mm = Math.max(m1 || 0, m2 || 0);
        if (mm > 0) kq.phi.push([T('Phụ thu đón / trả ') + C.don_rieng[(m1 || 0) >= (m2 || 0) ? st.don : st.tra].ten + ' (xe ' + x.cho + T(' chỗ)'), mm]);
      }
      if (st.hdv >= 0 && C.hdv[st.hdv]) kq.phi.push([T('HDV ') + T(C.hdv[st.hdv].ten), C.hdv[st.hdv].muc]);
      else if (st.hdv === -2 && C.khong_hdv) kq.phi.push([T('Không dùng hướng dẫn viên'), -C.khong_hdv]);
      var anN = C.an_rieng !== '' ? C.an_rieng : C.an_nl;
    } else {
      var p = giaGhep();
      if (!p.nl) { kq.lh = true; return kq; }
      kq.don_nl = p.nl; kq.don_te = p.te; kq.ghi = p.ghi;
      var vq = nl + te / 2, nhom = g.giam && vq > 4 && b2cCon() ? Math.round((vq - 4) * g.giam) : 0;
      kq.tour = nl * p.nl + te * p.te - nhom;
      kq.dong.push([nl + T(' người lớn × ') + tt(p.nl), nl * p.nl]);
      if (te) kq.dong.push([te + T(' trẻ em × ') + tt(p.te), te * p.te]);
      if (nhom) kq.dong.push([T('Ưu đãi nhóm từ vé thứ 5'), -nhom]);
      kq.tk += nhom + (C && C.b2c ? (b2cCon() ? C.b2c * nl : 0) : (g.goc > p.nl ? (g.goc - p.nl) * nl : 0));
      var z = C && st.don >= 0 ? C.don[st.don] : null;
      if (C && !C.don_mien_phi && (st.don === -3 || (st.don >= 0 && (!z || z.muc < 0)))) {
        kq.vh = true;
      } else if (C && st.don >= 0 && !C.don_mien_phi) {
        if (z.bac) {
          var mk = theoBac(z.bac, nl + te);
          if (mk === null) { kq.loi = T('Nhóm đông, vui lòng liên hệ để báo phụ thu đón.'); return kq; }
          if (mk) kq.phi.push([T('Phụ thu đón ') + z.ten + ' (' + (nl + te) + T(' khách × ') + tt(mk) + ')', mk * (nl + te)]);
        } else if (z.muc > 0) kq.phi.push([T('Phụ thu đón ') + z.ten + T(' (theo nhóm)'), z.muc]);
      } else if (C && st.don === -2 && C.tu_tuc) {
        kq.phi.push([T('Tự túc đến điểm tập trung (') + (nl + te) + T(' khách)'), -C.tu_tuc * (nl + te)]);
      }
      if (C && st.hl && C.hanh_ly) kq.phi.push([T('Hành lý chiếm ghế xe (') + st.hl + T(' ghế)'), st.hl * C.hanh_ly]);
      var anN = C ? C.an_nl : '';
    }
    if (C && st.an && anN !== '') {
      var anT = C.an_te !== '' ? C.an_te : anN, ga = nl * anN + te * anT;
      if (ga) kq.phi.push([T('Không dùng ') + T(C.an_ten || 'bữa ăn') + ' (' + (nl + te) + T(' khách)'), -ga]);
    }
    if (C && C.seawalker) {
      (O.seawalker || []).forEach(function (s, k) {
        var q = st.sw[k] || 0;
        if (q) kq.phi.push([T(s.ten) + ' (' + q + ' ' + T(s.dv || 'khách') + ' × ' + tt(s.gia) + ')', q * s.gia]);
      });
    }
    kq.tong = Math.max(0, kq.tour + kq.phi.reduce(function (a, x) { return a + x[1]; }, 0));
    kq.ok = kq.tour > 0;
    return kq;
  };

  // Ô chọn điểm đón theo loại tour (Nhóm A miễn phí · Nhóm B phụ thu · Nhóm C tự túc / tour riêng theo loại xe)
  var veDon = function () {
    var sel = $('[data-don-chon]'), o = '';
    if (!C || (!rieng() && C.don_mien_phi)) { sel.hidden = true; st.don = -1; return; }
    var op = function (v, chu, tat) { return '<option value="' + v + '"' + (st.don === v ? ' selected' : '') + (tat ? ' disabled' : '') + '>' + esc(chu) + '</option>'; };
    if (rieng()) {
      var x = xe();
      o += T('<optgroup label="Không phụ thu">') + op(-1, T('Khu vực trung tâm')) + '</optgroup>';
      if (C.don_rieng.length && x) {
        o += T('<optgroup label="Điểm đón / ghé thêm · theo xe ') + x.cho + T(' chỗ">');
        C.don_rieng.forEach(function (d, k) {
          var m = d['x' + x.cho];
          o += op(k, d.ten + ' · ' + (m === '' || m < 0 ? T('liên hệ vận hành') : (m ? '+' + tt(m) : T('không phụ thu'))), m === '' || m < 0);
        });
        o += '</optgroup>';
      }
      if (C.khong_xe && x && x.giam) o += T('<optgroup label="Tự túc">') + op(-2, T('Không dùng xe đưa đón (−') + tt(x.giam) + ')') + '</optgroup>';
    } else {
      var a = op(-1, T('Khu vực trung tâm')), b = '';
      C.don.forEach(function (z, k) {
        if (z.muc < 0) return;
        var mien = !z.bac && !z.muc || (z.bac && !/[1-9]/.test(z.bac.replace(/\d+-\d+:/g, '')));
        if (mien) a += op(k, z.ten);
        else b += op(k, z.ten + ' · ' + (z.bac ? T('phụ thu theo khách') : '+' + tt(z.muc) + T('/nhóm')));
      });
      o += T('<optgroup label="Nhóm A · Miễn phí đưa đón">') + a + '</optgroup>';
      if (b) o += T('<optgroup label="Nhóm B · Phụ thu đón ngoài khu vực">') + b + '</optgroup>';
      if (C.tu_tuc) o += T('<optgroup label="Nhóm C · Tự túc">') + op(-2, T('Tự túc đến điểm tập trung (−') + tt(C.tu_tuc) + T('/khách)')) + '</optgroup>';
    }
    sel.innerHTML = o;
    sel.hidden = BD;
    sel.value = String(st.don);
    if (sel.value !== String(st.don)) { st.don = -1; sel.value = '-1'; }
  };
  $('[data-don-chon]').addEventListener('change', function () { st.don = Number(this.value); if (st.don === -2) st.hl = 0; ve(); });

  /* ---- Điểm đón theo địa chỉ (chị Hân 21/12/2026: bản đồ chỉ dùng trong quản trị để vẽ vùng, ngoài trang không hiện bản đồ).
     Khách gõ địa chỉ → chọn gợi ý (toạ độ OpenStreetMap) → tự nhận vùng → phụ thu theo bảng của tour. Máy chủ tự xác định lại vùng từ toạ độ. ---- */
  function trongVung(lat, lng, p) {
    var c = false;
    for (var i = 0, j = p.length - 1; i < p.length; j = i++) {
      if ((p[i][0] > lat) !== (p[j][0] > lat) && lng < (p[j][1] - p[i][1]) * (lat - p[i][0]) / (p[j][0] - p[i][0]) + p[i][1]) c = !c;
    }
    return c;
  }
  function khu(lat, lng) { for (var k = 0; k < VUNG.length; k++) if (trongVung(lat, lng, VUNG[k].poly)) return k; return -1; }
  // -1 = không phụ thu (ngoài mọi vùng / vùng không khớp dòng nào), k = dòng điểm đón có tiền, -3 = dòng «liên hệ»
  function diemKhu(z) {
    if (z < 0 || !C) return -1;
    if (VUNG[z].mp) return -1;
    var ds = rieng() ? C.don_rieng : C.don;
    for (var k = 0; k < ds.length; k++) {
      var t = String(ds[k].ten).toLowerCase();
      if (VUNG[z].khop.some(function (w) { return t.indexOf(String(w).toLowerCase()) >= 0; })) return !rieng() && ds[k].muc < 0 ? -3 : k;
    }
    return -1;
  }
  var bdHop = $('[data-bd]');
  function boTra() {
    st.tlat = st.tlng = null;
    var c = $('[data-bd-tra-chk]'); if (c) c.checked = false;
    var o = $('[data-bd-tra-o]'); if (o) o.hidden = true;
  }
  if (bdHop) {
    var datDiem = function (p, lat, lng) {
      if (p === 't') { st.tlat = lat; st.tlng = lng; } else { st.lat = lat; st.lng = lng; }
      bao(''); ve();
    };
    // Gợi ý địa chỉ: Photon (dữ liệu OpenStreetMap), giới hạn trong khung đảo Phú Quốc
    var tim = function (q, xong) {
      fetch('https://photon.komoot.io/api/?limit=6&lat=10.22&lon=103.96&bbox=103.82,9.85,104.12,10.47&q=' + encodeURIComponent(q))
        .then(function (r) { return r.json(); })
        .then(function (j) { xong((j.features || []).filter(function (f) { var c = f.geometry && f.geometry.coordinates; return c && c[1] > 9.85 && c[1] < 10.47 && c[0] > 103.82 && c[0] < 104.12; })); })
        .catch(function () { xong(null); });
    };
    var goiY = function (inp, ul, p) {
      var hen, lan = 0;
      inp.addEventListener('input', function () {
        clearTimeout(hen);
        // sửa chữ sau khi đã chọn gợi ý → bỏ toạ độ cũ, chọn lại
        if (p === 't' ? st.tlat !== null : st.lat !== null) datDiem(p, null, null);
        var q = inp.value.trim();
        if (q.length < 3) { ul.hidden = true; return; }
        hen = setTimeout(function () {
          var so = ++lan;
          tim(q, function (ds) {
              if (so !== lan) return;
              if (!ds || document.activeElement !== inp) { ul.hidden = true; return; }
              ul.innerHTML = ds.map(function (f) {
                var a = f.properties || {}, chu = [a.name, [a.housenumber, a.street].filter(Boolean).join(' '), a.district || a.locality || a.city].filter(Boolean).join(', ');
                return '<li data-lat="' + f.geometry.coordinates[1] + '" data-lng="' + f.geometry.coordinates[0] + '" data-chu="' + esc(chu) + '">' + esc(chu) + '</li>';
              }).join('') || T('<li class="rtt-goiy-0">Không thấy gợi ý – thử tên khác, hoặc bấm «Không tìm thấy địa chỉ trong gợi ý».</li>');
              ul.hidden = false;
          });
        }, 350);
      });
      ul.addEventListener('mousedown', function (e) { e.preventDefault(); }); // giữ con trỏ trong ô khi bấm gợi ý
      // Rời ô mà chưa chọn gợi ý: tự lấy kết quả đầu tiên của chữ đã gõ để vẫn tính được phụ thu
      inp.addEventListener('blur', function () {
        setTimeout(function () {
          var q = inp.value.trim();
          ul.hidden = true;
          if (q.length < 3 || (p === 't' ? st.tlat !== null : st.lat !== null)) return;
          tim(q, function (ds) {
            if (ds && ds[0] && (p === 't' ? st.tlat === null : st.lat === null) && inp.value.trim() === q) datDiem(p, ds[0].geometry.coordinates[1], ds[0].geometry.coordinates[0]);
          });
        }, 250);
      });
      ul.addEventListener('click', function (e) {
        var li = e.target.closest('li[data-lat]');
        if (!li) return;
        inp.value = li.dataset.chu;
        ul.hidden = true;
        datDiem(p, Number(li.dataset.lat), Number(li.dataset.lng));
      });
      document.addEventListener('click', function (e) { if (!ul.contains(e.target) && e.target !== inp) ul.hidden = true; });
    };
    goiY(form.elements.address, $('[data-goiy]'), 'd');
    goiY(form.elements.address_tra, $('[data-goiy-tra]'), 't');
    $('[data-bd-tra-chk]').addEventListener('change', function () {
      if (this.checked) { $('[data-bd-tra-o]').hidden = false; form.elements.address_tra.focus(); } else { boTra(); ve(); }
    });
    // Tự túc đến điểm tập trung / không dùng xe (mức giảm trong CMS)
    // Tự túc: không cần nhập khách sạn / địa chỉ đón → ẩn ô địa chỉ
    var hienTuTuc = function () {
      form.elements.address.closest('.rtt-o-dc').hidden = st.tutuc;
      form.elements.address.required = !st.tutuc;
      bdHop.querySelector('.rtt-bd-ghi').hidden = st.tutuc;
    };
    $('[data-tu-tuc-chk]').addEventListener('change', function () { st.tutuc = this.checked; if (st.tutuc) { st.hl = 0; boTra(); } hienTuTuc(); ve(); });
  }

  // Tạm tính: thông tin khách đã chọn (ngày, loại tour, số khách, điểm đón / trả, khách cũ, ghi chú) — chị Hân 22/12/2026
  var veChon = function () {
    var o = $('[data-chon-tom]');
    if (!o) return;
    var f = form.elements, kh = [st.nl + T(' người lớn')];
    if (st.te) kh.push(st.te + T(' trẻ em'));
    if (st.eb) kh.push(st.eb + T(' em bé'));
    var don = st.tutuc ? T('Tự túc đến điểm tập trung') : (f.address && f.address.value.trim()) || '',
      tra = !st.tutuc && f.address_tra && f.address_tra.value.trim(),
      cu = f.khach_cu && f.khach_cu.value.trim(), gh = f.note && f.note.value.trim(),
      d = [
        [T('Ngày đi'), st.ngay ? vnDate(st.ngay) : '', T('Chưa chọn ngày')],
        [T('Loại tour'), (goi[st.i] || {}).ten || ''],
        [T('Số khách'), kh.join(' · ')],
        [T('Điểm đón'), don, T('Chưa nhập điểm đón')],
        tra ? [T('Trả khách'), tra] : null,
        cu ? [T('Khách cũ'), T('Có (CSKH xác nhận giảm 10%)')] : null,
        gh ? [T('Ghi chú'), gh.length > 80 ? gh.slice(0, 80) + '…' : gh] : null
      ];
    o.innerHTML = d.filter(Boolean).map(function (x) {
      return '<p><span>' + esc(x[0]) + '</span><strong' + (x[1] ? '' : ' class="rtt-tam-thieu"') + '>' + esc(x[1] || x[2] || '') + '</strong></p>';
    }).join('');
  };
  form.addEventListener('input', function (e) { if (/^(address|address_tra|khach_cu|note)$/.test(e.target.name || '')) veChon(); });

  var veDv = function () {
    var vip = rieng(), co = function (s, b) { var e = $(s); if (e) e.hidden = !b; };
    var anN = C ? (vip && C.an_rieng !== '' ? C.an_rieng : C.an_nl) : '';
    co('[data-an]', C && anN !== '' && anN > 0);
    if (C && anN !== '') $('[data-an-chu]').textContent = T('Không dùng ') + T(C.an_ten || 'bữa ăn') + ' (−' + tt(anN) + T('/khách có suất ăn)');
    co('[data-ve]', vip && C && C.ve_nl && C.ve_tu_chon);
    if (C && C.ve_nl) $('[data-ve-chu]').textContent = T('Thêm ') + T(C.ve_ten) + ' (' + tt(C.ve_nl) + T('/khách)');
    var coHdv = vip && C && (C.hdv.length || C.khong_hdv);
    co('[data-hdv]', coHdv);
    if (coHdv) {
      var h = T('<option value="-1">Tiếng Việt (đã gồm)</option>');
      C.hdv.forEach(function (x, k) { h += '<option value="' + k + '">' + esc(T(x.ten)) + ' (+' + tt(x.muc) + T('/ngày)</option>'); });
      if (C.khong_hdv) h += T('<option value="-2">Không dùng hướng dẫn viên (−') + tt(C.khong_hdv) + T('/đoàn)</option>');
      $('[data-hdv-chon]').innerHTML = h;
      $('[data-hdv-chon]').value = String(st.hdv);
    } else st.hdv = -1;
    // bản dịch không có ô khách cũ: tour ghép không có tuỳ chọn nào thì ẩn luôn khung bước 5
    co('[data-dv]', !!form.querySelector('.rtt-cu') || ['[data-an]', '[data-ve]', '[data-hdv]'].some(function (s) { var e = $(s); return e && !e.hidden; }));
    var sw = C && C.seawalker && (O.seawalker || []).length;
    co('[data-sw]', sw);
    $('[data-so-ghi]').textContent = sw ? 7 : 6;
    $('[data-so-tam]').textContent = sw ? 8 : 7;
    if (sw && !$('[data-sw-ds]').childElementCount) {
      // Danh sách theo nhóm (Lặn biển / Thể thao biển…), mỗi dòng: tên, mô tả, giá / khách hoặc / lượt
      var nhomTr = null;
      $('[data-sw-ds]').innerHTML = O.seawalker.map(function (s, k) {
        var dau = s.nhom && s.nhom !== nhomTr ? '<p class="rtt-sw-nhom">' + esc(T(s.nhom)) + '</p>' : '';
        nhomTr = s.nhom;
        return dau + '<div class="rtt-sw-i" data-k="' + k + '"><div><p title="' + esc(T(s.ten)) + '">' + esc(T(s.ten)) + '</p><small><b>' + tt(s.gia) + '/' + esc(T(s.dv || 'khách')) + '</b>' + (s.goc > s.gia ? ' <s>' + tt(s.goc) + '</s>' : '') + (s.mo_ta ? '<span class="rtt-sw-mt"> · ' + esc(T(s.mo_ta)) + '</span>' : '') + '</small></div>'
          + T('<div class="rtt-cnt"><button type="button" data-b="-1" aria-label="Bớt">−</button><output>0</output><button type="button" data-b="1" aria-label="Thêm">+</button></div></div>');
      }).join('');
      Array.prototype.forEach.call($('[data-sw-ds]').querySelectorAll('.rtt-sw-i'), function (row) {
        var k = Number(row.dataset.k);
        Array.prototype.forEach.call(row.querySelectorAll('[data-b]'), function (b) {
          b.addEventListener('click', function () { st.sw[k] = Math.max(0, Math.min(50, (st.sw[k] || 0) + Number(b.dataset.b))); row.querySelector('output').textContent = st.sw[k]; ve(); });
        });
      });
    }
  };

  var ve = function () {
    var g = goi[st.i] || {}, vip = rieng();
    Array.prototype.forEach.call(form.querySelectorAll('.rtt-goi button'), function (b) {
      b.setAttribute('aria-pressed', Number(b.dataset.i) === st.i ? 'true' : 'false');
    });
    veDon();
    veDv();
    var r = tinh();
    $('[data-dat]').hidden = r.lh;
    $('[data-lh]').hidden = !r.lh;
    var NGUNG = form.dataset.ngung === '1'; // ô «Ngưng bán» của tour (chị Hân 24/12/2026)
    $('[data-lh-chu]').textContent = NGUNG ? T('Tour này hiện ngưng bán. Vui lòng chọn tour khác hoặc liên hệ Rooty Trip để được tư vấn.') : r.loi && r.lh ? r.loi : T('Gói này chưa có giá đặt online. Vui lòng liên hệ Rooty Trip để được báo giá.');
    var dg = r.don_nl;
    // tour riêng: bỏ nhãn, giá ghi liền «…đ/khách» (chị Hân 22/12/2026)
    $('.rtt-lbl-hang').hidden = !!(vip && dg);
    $('[data-gia]').textContent = dg ? tt(dg) + (vip ? T('/khách') : '') : T(NGUNG ? 'Ngưng bán' : 'Liên hệ');
    main.querySelector('[data-mgia]').textContent = dg ? tt(dg) : T(NGUNG ? 'Ngưng bán' : 'Liên hệ');
    // Giá gạch = giá niêm yết: giá bán + ưu đãi B2C (CMS); tour chưa có mức B2C thì dùng giá gốc của gói theme
    var gocGia = !vip && dg ? (C && C.b2c ? (b2cCon() ? dg + C.b2c : 0) : (g.goc > dg ? g.goc : 0)) : 0;
    var co = gocGia > dg, goc = $('[data-goc]');
    goc.hidden = !co; goc.textContent = co ? tt(gocGia) : '';
    var ng = $('[data-ngay-ghi]');
    ng.textContent = T(r.ghi || ''); ng.hidden = !r.ghi;
    var gg = $('[data-goi-ghi]'), ud = '';
    if (vip && C && C.rieng_bat) ud = T('Giá theo số khách trong đoàn') + (C.rieng_giam_pt > 0 && C.rieng_giam === 'luon' ? T(' · giảm ') + C.rieng_giam_pt + '%' : C.rieng_giam_pt > 0 && C.rieng_giam === 'tu10' ? T(' · từ 10 vé giảm ') + C.rieng_giam_pt + '%' : '') + '.';
    else if (!vip && C && C.uu_dai && b2cCon()) ud = T(C.uu_dai) + '.';
    var txt = ud ? '✓ ' + ud : (g.ghi ? '✓ ' + T(g.ghi) : '');
    gg.textContent = txt; gg.hidden = !txt;
    if (!r.lh && !(r.don_te || vip)) st.te = 0;
    form.querySelector('[data-loai="te"]').hidden = !vip && !r.don_te && !r.lh;
    Array.prototype.forEach.call(form.querySelectorAll('.rtt-sl-i'), function (row) {
      var k = row.dataset.loai;
      row.querySelector('output').textContent = st[k];
      row.querySelector('[data-b="-1"]').disabled = st[k] <= (k === 'nl' ? 1 : 0);
    });
    // Nhãn điểm đón + hành lý
    var nhan = $('[data-don-nhan]'), dp = r.phi.filter(function (x) { return /^Phụ thu đón|^Tự túc|^Không dùng xe/.test(x[0]); })[0];
    nhan.hidden = !C;
    nhan.textContent = C && !vip && C.don_mien_phi ? T('Miễn phí đưa đón') : dp ? (dp[1] > 0 ? T('Phụ thu +') : T('Giảm ')) + tt(Math.abs(dp[1])) : T('Không phụ thu (0đ)');
    nhan.classList.toggle('rtt-don-phu', !!(dp && dp[1] > 0));
    var dgh = $('[data-don-ghi]');
    dgh.textContent = r.loi && !r.lh ? r.loi : st.don === -2 ? (vip ? T('Đoàn tự đi đến điểm bắt đầu tour, không dùng xe đưa đón.') : T('Khách tự đến điểm tập trung của tour, không dùng xe đưa đón.')) : '';
    if (!dgh.textContent && BD && !st.tutuc && st.lat !== null) {
      var kd = khu(st.lat, st.lng), kt = st.tlat !== null ? khu(st.tlat, st.tlng) : -2;
      dgh.textContent = T('Khu vực đón: ') + (kd >= 0 ? VUNG[kd].ten : T('ngoài các vùng đã có')) + (kt > -2 ? T(' · trả: ') + (kt >= 0 ? VUNG[kt].ten : T('ngoài các vùng đã có')) : '')
        + ' · ' + (r.vh ? T('phụ thu: Vận hành xác nhận qua Zalo') : dp && dp[1] > 0 ? T('phụ thu +') + tt(dp[1]) : T('không phụ thu (0đ)'));
    }
    dgh.classList.toggle('rtt-don-ghi-vung', !r.loi && BD && !st.tutuc && st.lat !== null);
    dgh.hidden = !dgh.textContent;
    $('[data-bd-vh]').hidden = !r.vh;
    if (r.vh) { nhan.textContent = T('Phụ thu: Vận hành xác nhận'); nhan.classList.add('rtt-don-phu'); }
    else if (BD && !st.tutuc && st.lat === null && C && !form.elements.address.value.trim()) { nhan.textContent = T('Nhập địa chỉ đón'); nhan.classList.remove('rtt-don-phu'); }
    var tuO = $('[data-tu-tuc]'), xx = xe(), tuTien = C ? (vip ? (C.khong_xe && xx && xx.giam ? xx.giam : 0) : (!C.don_mien_phi && C.tu_tuc ? C.tu_tuc : 0)) : 0;
    if (tuO) {
      tuO.hidden = !tuTien;
      if (tuTien) $('[data-tu-tuc-chu]').textContent = vip ? T('Đoàn tự đi, không dùng xe đưa đón (−') + tt(tuTien) + ')' : T('Tự túc đến điểm tập trung (−') + tt(tuTien) + T('/khách)');
      else if (st.tutuc) { st.tutuc = false; $('[data-tu-tuc-chk]').checked = false; hienTuTuc(); }
    }
    var trO = $('[data-bd-tra]');
    if (trO) { trO.hidden = !rieng() || st.tutuc; if (trO.hidden && st.tlat !== null) boTra(); }
    var hlOn = C && !vip && C.hanh_ly && st.don !== -2;
    if (!hlOn) st.hl = 0;
    $('[data-hl]').hidden = !hlOn;
    if (hlOn) {
      $('[data-hl-gia]').textContent = tt(C.hanh_ly);
      $('[data-hl-cnt] output').textContent = st.hl;
      $('[data-hl-cnt] [data-b="-1"]').disabled = st.hl <= 0;
    }
    // Tạm tính
    veChon();
    var dong = r.dong.concat(r.phi).map(function (x, k) { return '<p' + (x[1] < 0 ? ' class="rtt-giam"' : '') + '><span>' + (k + 1) + '. ' + esc(x[0]) + '</span><strong>' + (x[1] < 0 ? '−' + tt(-x[1]) : tt(x[1])) + '</strong></p>'; }).join('')
      + (st.eb ? '<p><span>' + st.eb + T(' em bé</span><strong>Miễn phí</strong></p>') : '');
    $('[data-dong]').innerHTML = dong;
    var tk = $('[data-tk]');
    tk.hidden = !r.tk; tk.textContent = r.tk ? T('Tiết kiệm ') + tt(r.tk) : '';
    $('[data-tong]').textContent = tt(r.tong);
    window.__rttKq = r;
    return r;
  };

  Array.prototype.forEach.call(form.querySelectorAll('.rtt-goi button'), function (b) {
    b.addEventListener('click', function () { st.i = Number(b.dataset.i); st.don = -1; st.hdv = -1; bao(khoaNgay() ? KHOA_NGAY : ''); ve(); });
  });
  Array.prototype.forEach.call(form.querySelectorAll('.rtt-sl-i'), function (row) {
    Array.prototype.forEach.call(row.querySelectorAll('[data-b]'), function (b) {
      b.addEventListener('click', function () {
        var k = row.dataset.loai;
        st[k] = Math.max(k === 'nl' ? 1 : 0, Math.min(50, st[k] + Number(b.dataset.b)));
        ve();
      });
    });
  });
  Array.prototype.forEach.call(form.querySelectorAll('[data-hl-cnt] [data-b]'), function (b) {
    b.addEventListener('click', function () { st.hl = Math.max(0, Math.min(20, st.hl + Number(b.dataset.b))); ve(); });
  });
  form.elements.khong_an.addEventListener('change', function () { st.an = this.checked; ve(); });
  form.elements.them_ve.addEventListener('change', function () { st.ve = this.checked; ve(); });
  $('[data-hdv-chon]').addEventListener('change', function () { st.hdv = Number(this.value); ve(); });
  var swMo = $('[data-sw-mo]');
  if (swMo) swMo.addEventListener('click', function () {
    var ds = $('[data-sw-ds]'); ds.hidden = !ds.hidden;
    swMo.textContent = ds.hidden ? T('Mở chọn') : T('Thu gọn');
    swMo.setAttribute('aria-expanded', ds.hidden ? 'false' : 'true');
  });
  var bgHop = main.querySelector('.rtt-bg');
  if (bgHop) {
    $('[data-bg-mo]').addEventListener('click', function () { bgHop.hidden = false; });
    bgHop.querySelector('[data-bg-x]').addEventListener('click', function () { bgHop.hidden = true; });
    bgHop.addEventListener('click', function (e) { if (e.target === bgHop) bgHop.hidden = true; });
  }
  // «+ Thêm tuỳ chọn»: dòng tóm tắt những gì khách đã chọn bên trong (mục đóng sẵn)
  var tc = form.querySelector('[data-tc]');
  if (tc) {
    var tcTom = function () {
      var c = [];
      Array.prototype.forEach.call(tc.querySelectorAll('input[type=checkbox]'), function (k) { if (k.checked && !k.closest('[hidden]')) c.push((k.closest('label') || {}).textContent.trim().split(/[(:]/)[0].trim()); });
      var cu = tc.querySelector('[name="khach_cu"]');
      if (cu && cu.value.trim()) c.push(T('khách cũ'));
      var sl = 0;
      Array.prototype.forEach.call(tc.querySelectorAll('[data-sw-ds] output'), function (o) { sl += Number(o.textContent) || 0; });
      if (sl) c.push(sl + T(' trải nghiệm'));
      var gh = tc.querySelector('#rtt-ghi');
      if (gh && gh.value.trim()) c.push(T('có ghi chú'));
      tc.querySelector('[data-tc-tom]').textContent = c.length ? T('Đã chọn: ') + c.join(' · ') : T('Dịch vụ, khách cũ, lặn biển, ghi chú');
    };
    tc.addEventListener('input', tcTom);
    tc.addEventListener('change', tcTom);
    tc.addEventListener('click', function () { setTimeout(tcTom, 50); });
  }
  ngay.addEventListener('change', function () {
    if (BT) ngay.min = ngaySom();
    if (ngay.value && ngay.value < ngay.min) { st.ngay = ''; ngay.value = ''; bao(KHOA); ve(); return; }
    st.ngay = ngay.value; bao(khoaNgay() ? KHOA_NGAY : ''); ve();
  });
  ve();

  // «Thanh toán ngay» → cửa sổ xác nhận (như mẫu): tóm tắt + họ tên, SĐT, email
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    bao('');
    if (BT) ngay.min = ngaySom();
    if (st.ngay && st.ngay < ngay.min) { bao(KHOA); ngay.focus(); return; }
    if (khoaNgay()) { bao(KHOA_NGAY); ngay.focus(); return; }
    if (!st.ngay) { bao(T('Vui lòng chọn ngày khởi hành.')); ngay.focus(); return; }
    var r = ve();
    if (!r.ok || r.loi) { bao(r.loi || T('Gói này cần liên hệ Rooty Trip để báo giá.')); return; }
    var don = form.elements.address;
    if (!don.value.trim() && st.don !== -2) { bao(T('Vui lòng nhập điểm đón.')); don.focus(); return; }
    var chon = $('[data-chon-tom]'), gt = [].map.call(chon.querySelectorAll('strong'), function (x) { return x.textContent.trim(); }).slice(0, 3);
    pm.querySelector('[data-pm-tom]').innerHTML = '<button type="button" class="rtt-pm-gon"><span>' + esc(gt.join(' · ')) + '</span><em>' + T('Xem chi tiết ▾') + '</em></button>'
      + '<div class="rtt-tam-chon">' + chon.innerHTML + '</div>' + $('[data-dong]').innerHTML
      + '<p class="rtt-pm-phi" hidden><span>' + T('Phí thanh toán OnePay (3%)') + '</span><strong></strong></p>'
      + T('<p class="rtt-pm-tong"><span>Tổng thanh toán</span><strong>') + tt(r.tong) + '</strong></p>'
      + (st.tt !== 'VND' ? T('<p class="rtt-pm-don">Thanh toán bằng VNĐ: ') + '<span data-pm-vnd>' + tien(r.tong) + '</span></p>' : '')
      // điểm đón đã có trong tóm tắt phía trên → không ghi lại lần nữa
      + (/Điểm đón|Pick-?up|Место|接送|픽업|送迎/i.test(chon.textContent) ? '' : T('<p class="rtt-pm-don">Điểm đón: ') + esc(st.don === -2 ? T('Tự túc đến điểm tập trung') : don.value.trim() || T('Tự túc')) + '</p>');
    pm.dataset.tong = r.tong;
    pmTong();
    bao('', pmMsg);
    pay.disabled = false;
    pm.hidden = false;
    pmf.elements.name.focus();
  });
  pm.querySelector('.rtt-pm-x').addEventListener('click', function () { pm.hidden = true; });
  /* Popup xác nhận (chị Hân duyệt 30/12/2026): chọn cách thanh toán như trang Routine — OnePay cộng 3% phí vào tóm tắt + thanh đáy;
   * điện thoại: tóm tắt thu gọn 1 dòng (Xem chi tiết), tổng tiền + nút ghim đáy; popup mở thì ẩn chat / nút nổi. */
  /* Trang ngôn ngữ khác (chị Hân duyệt 30/12/2026): ô «Phone / WhatsApp» + bảng chọn mã quốc gia tự vẽ (cờ flag-icons cdnjs, ô tìm,
   * tên nước theo ngôn ngữ trang; mặc định theo ngôn ngữ trang / máy khách). Số gửi đi «+<mã> <số>» (bỏ số 0 đầu); khách gõ «+…» thì giữ nguyên.
   * Trang tiếng Việt giữ «Số điện thoại / Zalo», không có bảng chọn. */
  var soDienThoai = function () { return pmf.elements.phone.value.trim(); };
  if (!/^vi/i.test(document.documentElement.lang || 'vi')) (function () {
    var QG = [
      ['VN', 'Vietnam', '84'], ['KR', 'South Korea', '82'], ['CN', 'China', '86'], ['RU', 'Russia', '7'], ['JP', 'Japan', '81'], ['US', 'United States', '1'],
      ['AU', 'Australia', '61'], ['BY', 'Belarus', '375'], ['CA', 'Canada', '1'], ['CZ', 'Czechia', '420'], ['FR', 'France', '33'], ['DE', 'Germany', '49'],
      ['HK', 'Hong Kong', '852'], ['IN', 'India', '91'], ['ID', 'Indonesia', '62'], ['IL', 'Israel', '972'], ['IT', 'Italy', '39'], ['KZ', 'Kazakhstan', '7'],
      ['MY', 'Malaysia', '60'], ['NL', 'Netherlands', '31'], ['NZ', 'New Zealand', '64'], ['PH', 'Philippines', '63'], ['PL', 'Poland', '48'], ['SG', 'Singapore', '65'],
      ['ES', 'Spain', '34'], ['SE', 'Sweden', '46'], ['CH', 'Switzerland', '41'], ['TW', 'Taiwan', '886'], ['TH', 'Thailand', '66'], ['UA', 'Ukraine', '380'],
      ['AE', 'United Arab Emirates', '971'], ['GB', 'United Kingdom', '44']
    ];
    var lang = (document.documentElement.lang || 'en').slice(0, 2).toLowerCase();
    var CHU = {
      en: ['Search country or code', 'Popular', 'All countries', 'No match'], ru: ['Поиск страны или кода', 'Популярные', 'Все страны', 'Не найдено'],
      zh: ['搜索国家或区号', '常用', '全部国家', '无结果'], ko: ['국가 또는 번호 검색', '자주 찾는 국가', '전체 국가', '결과 없음'], ja: ['国名・番号で検索', 'よく使う国', 'すべての国', '該当なし']
    }[lang] || ['Search country or code', 'Popular', 'All countries', 'No match'];
    var ten;
    try { var dn = new Intl.DisplayNames([lang], { type: 'region' }); ten = function (q) { return dn.of(q[0]) || q[1]; }; } catch (e) { ten = function (q) { return q[1]; }; }
    var macDinh = { ru: 'RU', zh: 'CN', ko: 'KR', ja: 'JP' }[lang];
    if (!macDinh) { var r = ((navigator.language || '').split('-')[1] || '').toUpperCase(); macDinh = QG.some(function (q) { return q[0] === r; }) ? r : 'VN'; }

    if (!document.querySelector('link[href*="flag-icons"]')) {
      var l = document.createElement('link'); l.rel = 'stylesheet'; l.href = 'https://cdnjs.cloudflare.com/ajax/libs/flag-icons/7.2.3/css/flag-icons.min.css'; document.head.appendChild(l);
    }
    var tel = pmf.elements.phone, lb = tel.closest('label');
    lb.classList.add('rtt-sdt-o');
    var chon = QG.filter(function (q) { return q[0] === macDinh; })[0];
    var co = function (q) { return '<span class="fi fi-' + q[0].toLowerCase() + '"></span>'; };

    var hop = document.createElement('div');
    hop.className = 'rtt-sdt';
    hop.innerHTML = '<button type="button" class="rtt-qg-nut" aria-haspopup="listbox" aria-expanded="false"></button>'
      + '<div class="rtt-qg-ds" hidden><input type="search" class="rtt-qg-tim" placeholder="' + CHU[0] + '" autocomplete="off"><ul role="listbox"></ul></div>';
    tel.parentNode.insertBefore(hop, tel);
    hop.appendChild(tel);
    tel.placeholder = '912 345 678';
    var nut = hop.querySelector('.rtt-qg-nut'), ds = hop.querySelector('.rtt-qg-ds'), tim = hop.querySelector('.rtt-qg-tim'), ul = hop.querySelector('ul');
    var veNut = function () { nut.innerHTML = co(chon) + '<b>+' + chon[2] + '</b><i></i>'; nut.setAttribute('aria-label', ten(chon) + ' +' + chon[2]); };
    var dong = function (q) {
      return '<li role="option" data-qg="' + q[0] + '"' + (q === chon ? ' aria-selected="true"' : '') + '>' + co(q) + '<span>' + ten(q) + '</span><em>+' + q[2] + '</em></li>';
    };
    var veDs = function () {
      var k = tim.value.trim().toLowerCase().replace(/^\+/, '');
      var hop1 = function (q) { return !k || ten(q).toLowerCase().indexOf(k) >= 0 || q[1].toLowerCase().indexOf(k) >= 0 || q[2].indexOf(k) === 0; };
      var kq = QG.filter(hop1);
      if (!k) ul.innerHTML = '<li class="nhom">' + CHU[1] + '</li>' + QG.slice(0, 6).map(dong).join('') + '<li class="nhom">' + CHU[2] + '</li>'
        + QG.slice(6).sort(function (a, b) { return ten(a).localeCompare(ten(b), lang); }).map(dong).join('');
      else ul.innerHTML = kq.length ? kq.map(dong).join('') : '<li class="trong">' + CHU[3] + '</li>';
    };
    // điện thoại: không tự focus ô tìm để bàn phím không che danh sách
    var mo = function (on) {
      ds.hidden = !on; nut.setAttribute('aria-expanded', on ? 'true' : 'false');
      if (on) { tim.value = ''; veDs(); if (!matchMedia('(pointer: coarse)').matches) tim.focus(); var s = ul.querySelector('[aria-selected]'); if (s) s.scrollIntoView({ block: 'nearest' }); }
    };
    nut.addEventListener('click', function () { mo(ds.hidden); });
    tim.addEventListener('input', veDs);
    tim.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') { mo(false); nut.focus(); }
      if (e.key === 'Enter') { e.preventDefault(); var a = ul.querySelector('li[data-qg]'); if (a) a.click(); }
    });
    ul.addEventListener('click', function (e) {
      var li = e.target.closest('li[data-qg]');
      if (!li) return;
      chon = QG.filter(function (q) { return q[0] === li.dataset.qg; })[0];
      veNut(); mo(false); tel.focus();
    });
    document.addEventListener('click', function (e) { if (!hop.contains(e.target)) mo(false); });
    veNut();
    soDienThoai = function () { var v = tel.value.trim(); return /^\+/.test(v) ? v : '+' + chon[2] + ' ' + v.replace(/^0+/, ''); };
  })();
  var pmChot = pm.querySelector('[data-pm-chot]'), payChu = pay.textContent;
  var pmTong = function () {
    var box = pm.querySelector('[data-pm-tom]'), goc = Number(pm.dataset.tong || 0), op = (pmf.elements.cach_tt || {}).value === 'onepay';
    var phi = op ? Math.round(goc * 0.03) : 0, p = box.querySelector('.rtt-pm-phi'), s = box.querySelector('.rtt-pm-tong strong'), v = box.querySelector('[data-pm-vnd]');
    if (p) { p.hidden = !op; p.querySelector('strong').textContent = '+' + tt(phi); }
    if (s) s.textContent = tt(goc + phi);
    if (v) v.textContent = tien(goc + phi);
    pmChot.textContent = tt(goc + phi);
  };
  [].forEach.call(pmf.elements.cach_tt, function (o) { o.addEventListener('change', function () { bao('', pmMsg); pmTong(); }); });
  pm.querySelector('[data-pm-tom]').addEventListener('click', function (e) {
    var g = e.target.closest('.rtt-pm-gon');
    if (!g) return;
    var mo = this.classList.toggle('mo');
    g.querySelector('em').textContent = mo ? T('Thu gọn ▴') : T('Xem chi tiết ▾');
  });
  if ('MutationObserver' in window) new MutationObserver(function () {
    document.documentElement.classList.toggle('rtt-pm-mo', !pm.hidden);
    if (!pm.hidden) pm.querySelector('[data-pm-tom]').classList.remove('mo');
  }).observe(pm, { attributes: true, attributeFilter: ['hidden'] });
  pm.addEventListener('click', function (e) { if (e.target === pm) pm.hidden = true; });

  /* ---- Xác nhận: nối vào luồng đặt tour của theme (default.js · .m-contact-product) ---- */
  pmf.addEventListener('submit', function (e) {
    e.preventDefault();
    var bad = Array.prototype.filter.call(pmf.querySelectorAll('[required]'), function (i) { return !i.checkValidity(); })[0];
    if (bad) { bao(T('Vui lòng điền đủ và đúng các ô có dấu *.'), pmMsg); bad.focus(); return; }
    var r = ve();
    var cu = ((form.elements.khach_cu || {}).value || '').trim(); // bản dịch không có ô khách cũ
    var sel = $('[data-don-chon]');
    var khuVuc = sel.hidden ? '' : (sel.options[sel.selectedIndex] || {}).text || '';
    if (BD && !st.tutuc && st.lat !== null) {
      var tv = function (la, ln) { var k = khu(la, ln); return (k >= 0 ? VUNG[k].ten : 'ngoài các vùng – Vận hành xác nhận phụ thu') + ' (' + la.toFixed(5) + ', ' + ln.toFixed(5) + ')'; };
      khuVuc = tv(st.lat, st.lng) + (st.tlat !== null ? ' · Điểm trả: ' + (form.elements.address_tra.value.trim() || '') + ' – ' + tv(st.tlat, st.tlng) : '');
    }
    var note = [st.eb ? 'Em bé dưới 1m (miễn phí): ' + st.eb : '', khuVuc ? 'Khu vực đón: ' + khuVuc : '', cu ? 'Khách cũ (SĐT đã đi): ' + cu + ' – CSKH xác nhận giảm 10%' : '', form.elements.note.value.trim()].filter(Boolean).join(' · ');
    // Lựa chọn gửi kèm (cookie) để máy chủ tính lại phụ thu / giảm trừ — không gửi số tiền
    document.cookie = 'rtt_chon=' + encodeURIComponent(JSON.stringify({ pid: Number(form.dataset.pid), don: st.don, hl: st.hl, an: st.an, hdv: st.hdv, ve: st.ve, eb: st.eb, sw: st.sw, cu: cu, tra: st.tra, dlat: st.lat, dlng: st.lng, tlat: st.tlat, tlng: st.tlng })) + ';path=/;max-age=900;SameSite=Lax';
    var d = {
      typeCombo: goi[st.i].ten, dateStart: vnDate(st.ngay), qtyAdult: st.nl, qtyChild: rieng() ? st.te : st.te,
      priceAdult: rieng() ? Math.round(r.tour / Math.max(1, st.nl)) : r.don_nl, priceChild: rieng() ? 0 : r.don_te, total: r.tong,
      name: pmf.elements.name.value.trim(), phone: soDienThoai(), email: pmf.elements.email.value.trim(),
      address: st.don === -2 ? 'Tự túc đến điểm tập trung' : form.elements.address.value.trim() || 'Tự túc', note: note
    };
    var bridge = document.querySelector('.rt-theme-bridge .m-contact-product');
    var popup = document.querySelector('.m-buy-product-popup');
    var cf = popup && popup.querySelector('form.wpcf7-form');
    var human = pm.querySelector('.rtt-human'), lan = 0;
    // Gửi lỗi: giữ popup, báo lỗi kèm hotline — không mở khung cũ của theme (chị Hân 30/12/2026)
    var mo_khung = function () { pay.disabled = false; pay.classList.remove('dang'); pay.textContent = payChu; popup.classList.remove('open'); human.hidden = true; bao(T('Chưa chuyển được sang trang thanh toán. Vui lòng bấm lại «Xác nhận & thanh toán» hoặc gọi / Zalo 088.606.8886 để Rooty Trip giữ chỗ.'), pmMsg); };
    var gui = function () {
      var nghe = function (ev) {
        if (!cf.contains(ev.target)) return;
        ['wpcf7invalid', 'wpcf7spam', 'wpcf7mailfailed'].forEach(function (t) { document.removeEventListener(t, nghe); });
        mo_khung();
      };
      ['wpcf7invalid', 'wpcf7spam', 'wpcf7mailfailed'].forEach(function (t) { document.addEventListener(t, nghe); });
      if (cf.requestSubmit) cf.requestSubmit(); else window.jQuery(cf).trigger('submit');
    };
    // Cloudflare Turnstile: dùng mã sẵn có của form; hết hạn → hiện ô xác minh ngay trong cửa sổ xác nhận
    var xac_minh = function () {
      var o = cf.querySelector('[name="cf-turnstile-response"]'), w = cf.querySelector('.cf-turnstile'), ts = window.turnstile;
      if (!o || !w || !ts) { gui(); return; }
      var het = false;
      try { het = ts.isExpired('#' + w.id); } catch (x) { het = false; }
      if (o.value && !het) { gui(); return; }
      bao(T('Vui lòng bấm xác minh bên dưới, hệ thống sẽ tự chuyển sang thanh toán.'), pmMsg);
      human.hidden = false;
      human.innerHTML = '';
      ts.render(human, { sitekey: w.getAttribute('data-sitekey'), action: w.getAttribute('data-action') || 'contact-form-7',
        language: w.getAttribute('data-language') || 'auto',
        callback: function (tok) { o.value = tok; human.hidden = true; bao(T('Đang chuyển sang trang thanh toán…'), pmMsg); gui(); } });
    };
    // WP Rocket tải jQuery / script theme trễ → chờ tới khi nút của theme đã gắn sự kiện
    var go = function () {
      var jq = window.jQuery;
      var san = jq && jq._data && (jq._data(bridge, 'events') || {}).click;
      if (!san) {
        if (++lan < 40) setTimeout(go, 250); else bao(T('Trang chưa tải xong, vui lòng thử lại sau vài giây.'), pmMsg);
        return;
      }
      var box = jq('.rt-theme-bridge');
      box.find('.m-date-start').val(d.dateStart.split('/').reverse().join('/')); // dd/mm/yyyy → yyyy/mm/dd như datepicker theme
      box.find('.m-quantity-people').val(d.qtyAdult);
      box.find('.m-quantity-child').val(d.qtyChild);
      box.find('p.m-tour').text(d.typeCombo).data('price', Number(d.priceAdult)).data('price-child', Number(d.priceChild || 0)).data('price-surcharge', '');
      box.find('.price-main-combo').attr('data-price_total', d.total);
      box.find('.m-tour-class').attr('data-purchased', 'true');
      jq("[data-name='your-name'] input").val(d.name);
      jq("[data-name='your-tel'] input").val(d.phone);
      jq("[data-name='your-email'] input").val(d.email);
      jq("[data-name='your-address'] input").val(d.address);
      jq("[data-name='your-message'] textarea").val(d.note);
      pay.disabled = true;
      pay.classList.add('dang');
      pay.textContent = matchMedia('(max-width: 819px)').matches ? T('Đang chuyển…') : T('Đang chuyển sang trang thanh toán…');
      // Cách thanh toán khách chọn → trang thanh toán của đơn tự chọn đúng cách và chuyển tiếp (WPCode #89528), giữ 10 phút
      document.cookie = 'rtt_tt=' + pmf.elements.cach_tt.value + ';path=/;max-age=600;SameSite=Lax'; // cookie: dùng được cả khi theme mở trang thanh toán ở thẻ khác
      bao(T('Đang chuyển sang trang thanh toán…'), pmMsg);
      popup.classList.remove('open');
      jq(bridge).trigger('click');
      // Theme tạo đơn tạm (created_order_fake) xong thì mở khung → đóng ngay, tự gửi form
      var cho = 0;
      var doi = setInterval(function () {
        if (popup.classList.contains('open') || ++cho > 75) {
          clearInterval(doi);
          popup.classList.remove('open');
          if (!cf || !document.querySelector('.m-tour-class').getAttribute('data-payment-url')) { mo_khung(); return; }
          xac_minh();
        }
      }, 200);
    };
    if (!bridge || !popup) { bao(T('Chưa mở được khung đặt tour, vui lòng gọi 088.606.8886.'), pmMsg); return; }
    go();
  });

  /* ---- Điện thoại: khung đặt tour trượt từ dưới lên (kiểu Klook, chị Hân 22/12/2026) ----
   * Thanh dưới «Đặt tour» mở khung; khi khung mở, thanh hiện tổng tiền + nút «Thanh toán» (gửi đúng form đặt tour → cửa sổ xác nhận như trên máy tính). */
  var mbar = main.querySelector('.rtt-mbar'), mq = window.matchMedia('(max-width: 767px)');
  if (book && mbar) {
    var mNut = mbar.querySelector('a'), mNhan = mbar.querySelector('small'), mGia = mbar.querySelector('[data-mgia]');
    // Tư vấn đứng sau Thanh toán ở thanh dưới (chỉ hiện khi khung mở)
    var mCum = document.createElement('div');
    mCum.className = 'rtt-mbar-nut';
    mCum.innerHTML = '<a class="rtt-mbar-tv" href="https://zalo.me/0886068886" target="_blank" rel="noopener">' + T('Tư vấn') + '</a>';
    mbar.insertBefore(mCum, mNut);
    mCum.insertBefore(mNut, mCum.firstChild); // chị Hân 22/12/2026: «Thanh toán» đứng trước «Tư vấn»
    var dau = document.createElement('div');
    dau.className = 'rtt-sh-dau';
    dau.innerHTML = '<strong>' + T('Chọn ngày & số khách') + '</strong><button type="button" class="rtt-sh-x" aria-label="' + T('Đóng') + '">×</button>';
    book.insertBefore(dau, book.firstChild);
    var nen = document.createElement('div');
    nen.className = 'rtt-sh-nen';
    main.appendChild(nen);
    var moSh = false, giaTu = mGia.textContent, nutGoc = mNut.textContent;
    var thanh = function () {
      var tong = $('[data-tong]').textContent.trim(), lh = !$('[data-lh]').hidden;
      if (!moSh) { mNhan.textContent = T('Giá từ'); mNut.textContent = nutGoc; return; }
      mNhan.textContent = lh ? T('Liên hệ báo giá') : T('Tổng thanh toán');
      mGia.textContent = lh ? T('Liên hệ') : (tong || mGia.textContent);
      mNut.textContent = lh ? T('Gọi 088.606.8886') : T('Thanh toán');
    };
    var mo = function (on) {
      moSh = on;
      document.documentElement.classList.toggle('rtt-sh-mo', on);
      if (on) book.scrollTop = 0;
      else { var r = ve(); mGia.textContent = r && r.don_nl ? tt(r.don_nl) : giaTu; }
      thanh();
    };
    if ('MutationObserver' in window) new MutationObserver(thanh).observe($('[data-tong]'), { childList: true, characterData: true, subtree: true });
    mNut.addEventListener('click', function (e) {
      if (!mq.matches) return; // máy tính: giữ nhảy tới khung đặt
      e.preventDefault();
      if (!moSh) { mo(true); return; }
      if (!$('[data-lh]').hidden) { location.href = 'tel:0886068886'; return; }
      if (form.requestSubmit) form.requestSubmit(); else form.dispatchEvent(new Event('submit', { cancelable: true }));
      if (!msg.hidden) msg.scrollIntoView({ block: 'center', behavior: 'smooth' });
    });
    dau.querySelector('.rtt-sh-x').addEventListener('click', function () { mo(false); });
    nen.addEventListener('click', function () { mo(false); });
    mq.addEventListener && mq.addEventListener('change', function () { if (!mq.matches && moSh) mo(false); });
  }
})();
RTTND;
?>
</script>
	<?php
	get_footer();
	exit;
}, 9 );
