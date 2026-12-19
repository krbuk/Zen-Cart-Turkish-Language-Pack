<?php
$define = [
    'MODULE_PAYMENT_MONEYORDER_TEXT_TITLE' => 'Havale/EFT',
    'MODULE_PAYMENT_MONEYORDER_TEXT_DESCRIPTION' => 'Müşteriler ödemelerini havale/EFT ile gönderebilir. Sipariş onay e-postasında kendilerinden şu istenecektir:<br><br>Lütfen ödemenizi şu alıcı adına yapın:<br><br>' . zen_config('MODULE_PAYMENT_MONEYORDER_PAYTO', '(mağazanızın adı)') . '<br><br>Ödeme adresi:<br>' . nl2br(zen_config('STORE_NAME_ADDRESS'), false) . '<br><br>' . 'Ödemeniz bize ulaşana kadar siparişiniz kargoya verilmeyecektir.',
    'MODULE_PAYMENT_MONEYORDER_REMINDER' => 'Lütfen ödeme açıklamasına sipariş numaranızı yazmayı unutmayın.',
    'MODULE_PAYMENT_MONEYORDER_TEXT_MISSING_INFO' => '(yapılandırılmadı - alıcı bilgisi gerekli)',
    'MODULE_PAYMENT_MONEYORDER_TEXT_EMAIL_FOOTER' => 'Lütfen ödemenizi şu alıcı adına yapın:' . "\n\n" . zen_config('MODULE_PAYMENT_MONEYORDER_PAYTO', '') . "\n\n" . 'Ödeme adresi:' . "\n" . zen_config('STORE_NAME_ADDRESS') . "\n\n" . 'Ödemeniz bize ulaşana kadar siparişiniz kargoya verilmeyecektir.',
];
return $define;
