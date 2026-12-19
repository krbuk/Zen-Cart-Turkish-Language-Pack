<?php
$define = [
    'MODULE_PAYMENT_PAYPAL_TEXT_ADMIN_TITLE' => 'PayPal Payments Standard',
    'MODULE_PAYMENT_PAYPAL_TEXT_ADMIN_TITLE_NONUSA' => 'PayPal Website Payments Standard',
    'MODULE_PAYMENT_PAYPAL_TEXT_CATALOG_TITLE' => 'PayPal',
    'MODULE_PAYMENT_PAYPAL_MARK_BUTTON_IMG' => 'https://www.paypal.com/en_US/i/logo/PayPal_mark_37x23.gif',
    'MODULE_PAYMENT_PAYPAL_MARK_BUTTON_ALT' => 'PayPal ile Öde',
    'MODULE_PAYMENT_PAYPAL_ACCEPTANCE_MARK_TEXT' => 'Zaman kazanın. Güvenle ödeyin. <br>Finansal bilgilerinizi paylaşmadan ödeme yapın.',
    'MODULE_PAYMENT_PAYPAL_PURCHASE_DESCRIPTION_TITLE' => 'Alışveriş sepetinizdeki tüm ürünler (ayrıntılar mağazada ve mağaza makbuzunuzda).',
    'MODULE_PAYMENT_PAYPAL_PURCHASE_DESCRIPTION_ITEMNUM' => zen_config('STORE_NAME') . ' Alışverişi',
    'MODULES_PAYMENT_PAYPALSTD_LINEITEM_TEXT_ONETIME_CHARGES_PREFIX' => 'Şununla ilgili tek seferlik ücretler: ',
    'MODULES_PAYMENT_PAYPALSTD_LINEITEM_TEXT_SURCHARGES_SHORT' => 'Ek Ücretler',
    'MODULES_PAYMENT_PAYPALSTD_LINEITEM_TEXT_SURCHARGES_LONG' => 'Hizmet bedelleri ve diğer geçerli ücretler',
    'MODULES_PAYMENT_PAYPALSTD_LINEITEM_TEXT_DISCOUNTS_SHORT' => 'İndirimler',
    'MODULES_PAYMENT_PAYPALSTD_LINEITEM_TEXT_DISCOUNTS_LONG' => 'İndirim kuponları, hediye çekleri vb. dahil uygulanan krediler',
    'MODULES_PAYMENT_PAYPALSTD_NOT_RECOMMENDED' => 'Lütfen dikkat: bu modül artık önerilmemektedir. Açıklama için <a href="https://docs.zen-cart.com/user/payment/paypal_standard/" target="_blank" rel="noreferrer noopener">bu sayfaya</a> bakın.',
    'MODULE_PAYMENT_PAYPAL_ENTRY_FIRST_NAME' => 'Ad:',
    'MODULE_PAYMENT_PAYPAL_ENTRY_LAST_NAME' => 'Soyad:',
    'MODULE_PAYMENT_PAYPAL_ENTRY_BUSINESS_NAME' => 'İşletme Adı:',
    'MODULE_PAYMENT_PAYPAL_ENTRY_ADDRESS_NAME' => 'Adres Adı:',
    'MODULE_PAYMENT_PAYPAL_ENTRY_ADDRESS_STREET' => 'Adres Sokak:',
    'MODULE_PAYMENT_PAYPAL_ENTRY_ADDRESS_CITY' => 'Adres Şehir:',
    'MODULE_PAYMENT_PAYPAL_ENTRY_ADDRESS_STATE' => 'Adres İl/Bölge:',
    'MODULE_PAYMENT_PAYPAL_ENTRY_ADDRESS_ZIP' => 'Adres Posta Kodu:',
    'MODULE_PAYMENT_PAYPAL_ENTRY_ADDRESS_COUNTRY' => 'Adres Ülke:',
    'MODULE_PAYMENT_PAYPAL_ENTRY_EMAIL_ADDRESS' => 'Ödeyen E-postası:',
    'MODULE_PAYMENT_PAYPAL_ENTRY_EBAY_ID' => 'Ebay Kimliği:',
    'MODULE_PAYMENT_PAYPAL_ENTRY_PAYER_ID' => 'Ödeyen Kimliği:',
    'MODULE_PAYMENT_PAYPAL_ENTRY_PAYER_STATUS' => 'Ödeyen Durumu:',
    'MODULE_PAYMENT_PAYPAL_ENTRY_ADDRESS_STATUS' => 'Adres Durumu:',
    'MODULE_PAYMENT_PAYPAL_ENTRY_PAYMENT_TYPE' => 'Ödeme Türü:',
    'MODULE_PAYMENT_PAYPAL_ENTRY_PAYMENT_STATUS' => 'Ödeme Durumu:',
    'MODULE_PAYMENT_PAYPAL_ENTRY_PENDING_REASON' => 'Bekleme Nedeni:',
    'MODULE_PAYMENT_PAYPAL_ENTRY_INVOICE' => 'Fatura:',
    'MODULE_PAYMENT_PAYPAL_ENTRY_PAYMENT_DATE' => 'Ödeme Tarihi:',
    'MODULE_PAYMENT_PAYPAL_ENTRY_CURRENCY' => 'Para Birimi:',
    'MODULE_PAYMENT_PAYPAL_ENTRY_GROSS_AMOUNT' => 'Brüt Tutar:',
    'MODULE_PAYMENT_PAYPAL_ENTRY_PAYMENT_FEE' => 'Ödeme Ücreti:',
    'MODULE_PAYMENT_PAYPAL_ENTRY_EXCHANGE_RATE' => 'Döviz Kuru:',
    'MODULE_PAYMENT_PAYPAL_ENTRY_CART_ITEMS' => 'Sepet ürünleri:',
    'MODULE_PAYMENT_PAYPAL_ENTRY_TXN_TYPE' => 'İşlem Türü:',
    'MODULE_PAYMENT_PAYPAL_ENTRY_TXN_ID' => 'İşlem No:',
    'MODULE_PAYMENT_PAYPAL_ENTRY_PARENT_TXN_ID' => 'Ana İşlem No:',
    'MODULE_PAYMENT_PAYPAL_ENTRY_COMMENTS' => 'Sistem Notları: ',
];

if (IS_ADMIN_FLAG === true) {
    $define['MODULE_PAYMENT_PAYPAL_TEXT_DESCRIPTION'] = '<strong>PayPal Payments Standard</strong> (Eski PayPal hizmeti, Express Checkout\'tan daha az güvenilir)<br><a href="https://www.paypal.com" rel="noreferrer noopener" target="_blank">PayPal hesabınızı yönetin.</a><br><br><b>Yapılandırma Talimatları:</b><br>1. <a href="https://www.zen-cart.com/partners/paypal-std" rel="noopener" target="_blank">PayPal hesabınız için kaydolun - buraya tıklayın.</a><br>2. PayPal hesabınızda "Profil" altında,<ul><li><strong>Anında Ödeme Bildirimi (IPN) Tercihleri</strong> URL\'sini şu şekilde ayarlayın:<br><pre>' . str_replace('index.php?main_page=index', 'ipn_main_handler.php', zen_catalog_href_link(FILENAME_DEFAULT)) . '</pre><br>(Zaten geçerli başka bir URL girilmişse olduğu gibi bırakabilirsiniz.)<br><span class="alert">IPN\'yi etkinleştiren onay kutusunun işaretli olduğundan emin olun!</span><br><br></li><li><strong>Web Sitesi Ödeme Tercihleri</strong> bölümünde <strong>Otomatik Dönüş URL\'sini</strong> şu şekilde ayarlayın:<br><pre>' . zen_catalog_href_link(FILENAME_CHECKOUT_PROCESS, '', 'SSL') . '</pre></li>' . (defined('MODULE_PAYMENT_PAYPALSTD_STATUS') ? '' : '<li>... ve PayPal Standard desteğini etkinleştirmek için yukarıdaki "kur" düğmesine, PayPal ayarlarınızı Zen Cart\'a bildirmek için "düzenle" düğmesine tıklayın.</li>') . '</ul><hr><strong>Gereksinimler:</strong><br><br>*<strong>PayPal Hesabı</strong> (<a href="https://www.zen-cart.com/partners/paypal-std" rel="noopener" target="_blank">kurmak/yapılandırmak için tıklayın</a>)<br>*<strong>SSL destekli CURL</strong> şiddetle önerilir<br>*<strong>Port 80 (ve SSL etkinse port 443)</strong> ödeme ağ geçidiyle <strong>*çift yönlü*</strong> iletişim için kullanılır, bu nedenle sunucunuzun yönlendiricisinde/güvenlik duvarında açık olmalıdır.<br>*PayPal hesabınızdaki <strong>ayarlar</strong> yukarıda açıklandığı gibi yapılandırılmalıdır.';
} else {
    $define['MODULE_PAYMENT_PAYPAL_TEXT_DESCRIPTION'] = '<strong>PayPal</strong>';
}
$define['MODULE_PAYMENT_PAYPAL_TEXT_CATALOG_LOGO'] = '<img src="' . $define['MODULE_PAYMENT_PAYPAL_MARK_BUTTON_IMG'] . '" alt="' . $define['MODULE_PAYMENT_PAYPAL_MARK_BUTTON_ALT'] . '" title="' . $define['MODULE_PAYMENT_PAYPAL_MARK_BUTTON_ALT'] . '"> &nbsp;' .
        '<span class="smallText">' . $define['MODULE_PAYMENT_PAYPAL_ACCEPTANCE_MARK_TEXT'] . '</span>';

return $define;
