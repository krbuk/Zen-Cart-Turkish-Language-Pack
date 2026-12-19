<?php
/**
 * @copyright Copyright 2003-2025 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: lat9 2025 Sep 24 New in v2.2.0 $
 *
 * @since ZC v2.2.0
 */
$store_name = zen_config('STORE_NAME');
$store_owner_email_address = zen_config('STORE_OWNER_EMAIL_ADDRESS');
$define = [
    'EMAIL_SUBJECT' => $store_name . ' sitesine hoş geldiniz',
    'EMAIL_GREET_MR' => 'Sayın %s Bey,' . "\n\n",
    'EMAIL_GREET_MS' => 'Sayın %s Hanım,' . "\n\n",
    'EMAIL_GREET_NONE' => 'Sayın %s,' . "\n\n",
    'EMAIL_WELCOME' => '<strong>' . $store_name . '</strong> ailesine hoş geldiniz.',
    'EMAIL_SEPARATOR' => '--------------------',
    'EMAIL_COUPON_INCENTIVE_HEADER' => 'Tebrikler! Çevrimiçi mağazamıza bir sonraki ziyaretinizi daha kazançlı hale getirmek için, yalnızca sizin için oluşturulmuş bir İndirim Kuponunun ayrıntıları aşağıdadır!' . "\n\n",
    'EMAIL_COUPON_REDEEM' => 'İndirim Kuponunu kullanmak için ödeme sırasında şu ' . TEXT_GV_REDEEM . ' girin: <strong>%s</strong>' . "\n\n",
    'EMAIL_GV_INCENTIVE_HEADER' => 'Bugün bizi ziyaret ettiğiniz için size %s değerinde bir ' . TEXT_GV_NAME . ' gönderdik!' . "\n",
    'EMAIL_GV_REDEEM' => TEXT_GV_NAME . ' ' . TEXT_GV_REDEEM . ': %s ' . "\n\n" . 'Mağazada seçimlerinizi yaptıktan sonra ' . TEXT_GV_REDEEM . ' ödeme sırasında girebilirsiniz. ',
    'EMAIL_GV_LINK' => ' Veya şu bağlantıyı izleyerek hemen kullanabilirsiniz: ' . "\n",
    'EMAIL_GV_LINK_OTHER' => TEXT_GV_NAME . ' hesabınıza eklendikten sonra kendiniz kullanabilir veya bir arkadaşınıza gönderebilirsiniz!' . "\n\n",
    'EMAIL_TEXT' => 'Artık ' . $store_name . ' üzerinde bir hesabınız var ve şunlardan yararlanabilirsiniz:' . "\n\n<ul>" . '<li><strong>Sipariş Geçmişi</strong> - Sipariş ayrıntılarını görüntüleyin.</li>' . "\n\n" . '<li><strong>Kalıcı Sepet</strong> - Sepetinize eklediğiniz ürünler, kaldırılana veya satın alınana kadar orada kalır.</li>' . "\n\n" . '<li><strong>Adres Defteri</strong> - Ek adresler tanımlayın (örneğin bir hediye göndermek için).</li>' . "\n\n" . '<li><strong>Ürün Yorumları</strong> - Ürünlerimiz hakkındaki görüşlerinizi diğer müşterilerle paylaşın.</li>' . "\n\n</ul>",
    'EMAIL_CONTACT' => 'Çevrimiçi hizmetlerimizle ilgili yardım için lütfen mağaza sahibine e-posta gönderin: <a href="mailto:' . $store_owner_email_address . '">' . $store_owner_email_address . "</a>\n\n",
    'EMAIL_GV_CLOSURE' => "\n" . 'Saygılarımızla,' . "\n\n" . zen_config('STORE_OWNER') . "\nMağaza Sahibi\n\n" . '<a href="' . HTTP_SERVER . DIR_WS_CATALOG . '">' . HTTP_SERVER . DIR_WS_CATALOG . "</a>\n\n",
    'EMAIL_DISCLAIMER_NEW_CUSTOMER' => 'Bu e-posta adresi bize sizin tarafınızdan veya müşterilerimizden biri tarafından verilmiştir. Bir hesap için kayıt olmadıysanız veya bu e-postayı yanlışlıkla aldığınızı düşünüyorsanız lütfen %s adresine bir e-posta gönderin ',
];
return $define;
