<?php
/**
 * Rooty · Popup cookie (Complianz) trên điện thoại.
 *
 * Lỗi: ở màn ≤768px Complianz đặt left:0 cho banner «cmplz-bottom» nhưng vẫn giữ transform translateX(-50%)
 * → banner lệch trái nửa màn hình, mất chữ; bong bóng chat Pancake (#pkcp) đè lên nút bấm.
 * Sửa: banner sát đáy, rộng đủ màn hình, bo góc trên; nút không tràn khỏi màn hình (tự xuống hàng);
 * ẩn chat Pancake trong lúc banner đang hiện (hiện lại ngay khi khách bấm chọn).
 *
 * WPCode: PHP Snippet · Run Everywhere.
 */
add_action( 'wp_head', function () {
	?>
<style id="rooty-cmplz-mobile">
@media (max-width:768px){
.cmplz-cookiebanner.cmplz-bottom{left:0!important;right:0!important;bottom:0!important;top:auto!important;transform:none!important;width:100%!important;max-width:100%!important;margin:0!important;border-radius:16px 16px 0 0!important;padding:14px 16px 16px!important;z-index:2147483000!important;box-shadow:0 -6px 24px rgba(0,0,0,.18)!important}
.cmplz-cookiebanner.cmplz-bottom .cmplz-body{min-width:0!important;max-height:38vh}
.cmplz-cookiebanner.cmplz-bottom .cmplz-buttons .cmplz-btn{white-space:nowrap!important;font-size:14px!important;padding:8px 6px!important;min-width:0!important;margin:0!important;min-height:42px}
.cmplz-cookiebanner.cmplz-bottom .cmplz-buttons{display:flex!important;flex-wrap:wrap!important;gap:8px!important;width:100%!important;max-width:100%!important;box-sizing:border-box}
.cmplz-cookiebanner.cmplz-bottom .cmplz-buttons .cmplz-btn{flex:1 1 0!important;box-sizing:border-box}.cmplz-cookiebanner.cmplz-bottom .cmplz-buttons .cmplz-accept{flex:1 1 100%!important}
body:has(.cmplz-cookiebanner.cmplz-show) #pkcp{display:none!important}
}
</style>
	<?php
}, 99 );
