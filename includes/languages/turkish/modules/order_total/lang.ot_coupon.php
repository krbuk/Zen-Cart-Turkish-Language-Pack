<?php
$define = [
    'MODULE_ORDER_TOTAL_COUPON_TITLE' => 'İndirim Kuponu',
    'MODULE_ORDER_TOTAL_COUPON_HEADER' => TEXT_GV_NAMES . '/İndirim Kuponu',
    'MODULE_ORDER_TOTAL_COUPON_DESCRIPTION' => 'İndirim Kuponu',
    'MODULE_ORDER_TOTAL_COUPON_TEXT_ENTER_CODE' => TEXT_GV_REDEEM,
    'MODULE_ORDER_TOTAL_COUPON_REDEEM_INSTRUCTIONS' => '<p>Lütfen kupon kodunuzu Kullanım Kodu yanındaki kutuya yazın. Devam\'a tıkladıktan sonra kuponunuz toplam tutara uygulanacak ve sepetinize yansıyacaktır.</p><p>Lütfen dikkat: sipariş başına yalnızca bir kupon kullanabilirsiniz.</p>',
    'MODULE_ORDER_TOTAL_COUPON_TEXT_CURRENT_CODE' => 'Mevcut Kullanım Kodunuz: ',
    'TEXT_COMMAND_TO_DELETE_CURRENT_COUPON_FROM_ORDER' => 'KALDIR',
    'TEXT_REMOVE_REDEEM_COUPON' => 'İndirim Kuponu isteğiniz üzerine kaldırıldı!',
    'MODULE_ORDER_TOTAL_COUPON_INCLUDE_ERROR' => ' Vergi Dahil = true ayarı yalnızca Yeniden Hesapla = None olduğunda kullanılmalıdır',
];

$define['MODULE_ORDER_TOTAL_COUPON_REMOVE_INSTRUCTIONS'] = '<p>Bu siparişten bir İndirim Kuponunu kaldırmak için kupon kodunun yerine şunu yazın: ' . $define['TEXT_COMMAND_TO_DELETE_CURRENT_COUPON_FROM_ORDER'] . '</p>';

return $define;
