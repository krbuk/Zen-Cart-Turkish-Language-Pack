<?php
/**
 * @copyright Copyright 2003-2024 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: DrByte 2024 May 27 Modified in v2.1.0-alpha1 $
*/

$define = [
    'HEADING_TITLE' => 'Müşterilere ' . '%%TEXT_GV_NAME%%' . ' Gönder',
    'TEXT_FROM' => 'Gönderen:',
    'TEXT_TO' => 'Alıcı:',
    'TEXT_TO_CUSTOMERS' => 'Müşteri Listelerine:',
    'TEXT_TO_EMAIL' => 'veya Bir E-posta Adresine:',
    'TEXT_TO_EMAIL_NAME' => 'Ad (isteğe bağlı):',
    'TEXT_TO_EMAIL_INFO' => 'Yukarıdaki açılır listeden bir liste seçin veya tek bir e-posta göndermek için aşağıdaki alanları kullanın.',
    'TEXT_SUBJECT' => 'Konu:',
    'TEXT_AMOUNT' => '%%TEXT_GV_NAME%%' . ' Değeri:',
    'ERROR_GV_AMOUNT' => 'Kesirler için ondalık nokta kullanarak bir sayı girin, örn.: 25.00.',
    'TEXT_AMOUNT_INFO' => '%%ERROR_GV_AMOUNT%%',
    'TEXT_HTML_MESSAGE' => 'HTML Mesajı:',
    'TEXT_MESSAGE' => 'Yalnızca Metin Mesajı:',
    'TEXT_MESSAGE_INFO' => '<p>İsteğe bağlı olarak, standart ' . '%%TEXT_GV_NAME%%' . ' e-posta metninden önce eklenecek özel bir mesaj yazın.</p>',
    'NOTICE_EMAIL_SENT_TO' => 'Bilgi: %2$s adresine %1$s e-posta gönderildi',
    'ERROR_NO_CUSTOMER_SELECTED' => 'Hata: Müşteri seçilmedi.',
    'ERROR_NO_AMOUNT_ENTERED' => 'Hata: Çek Değeri geçersiz.',
    'ERROR_NO_SUBJECT' => 'Hata: E-posta Konusu girilmedi.',
    'TEXT_GV_ANNOUNCE' => 'Size %s değerinde bir ' . '%%TEXT_GV_NAME%%' . ' sunmaktan memnuniyet duyuyoruz.',
    'TEXT_GV_TO_REDEEM_TEXT' => 'Aşağıdaki bağlantıyı kullanarak bozdurabilirsiniz: ' . '%%TEXT_GV_NAME%%' . "\n\n " . '%1$s%2$s' . "\n\n" . 'veya ' . zen_config('STORE_NAME') . " mağazasını " . HTTP_CATALOG_SERVER . DIR_WS_CATALOG . "\n" . 'adresinden ziyaret edin ve Ödeme sayfasında %2$s kodunu girin.',
    'TEXT_GV_TO_REDEEM_HTML' => '<a href="%1$s%2$s">Bozdurmak için buraya tıklayın: ' . '%%TEXT_GV_NAME%%' . '</a> veya <a href="' . HTTP_CATALOG_SERVER . DIR_WS_CATALOG . '">' . zen_config('STORE_NAME') . '</a> mağazasını ziyaret edip Ödeme sayfasında <strong>%2$s</strong> kodunu girin.',
];

return $define;
