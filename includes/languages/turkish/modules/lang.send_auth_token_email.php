<?php
/**
 * @copyright Copyright 2003-2025 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: lat9 2025 Sep 24 New in v2.2.0 $
 *
 * @since ZC v2.2.0
 */
$define = [
    'EMAIL_AUTH_TOKEN_SUBJECT' => zen_config('STORE_NAME') . ' - Hesabı Etkinleştir',
    'EMAIL_AUTH_TOKEN_BODY' => "Hesabınızı etkinleştirmek için lütfen aşağıdaki bağlantıya tıklayın veya bağlantının tamamını kopyalayıp tarayıcınıza yapıştırın:\n\n%1\$s\n\nBu bağlantının süresi %2\$u dakika içinde dolar.",

    'SUCCESS_AUTH_TOKEN_SENT' => 'Hesabınızın e-posta adresine (%1$s) bir e-posta gönderildi. Hesabınızı etkinleştirmek için bu e-postadaki talimatları izleyin ve SPAM klasörünüzü de kontrol etmeyi unutmayın.',
];
return $define;
