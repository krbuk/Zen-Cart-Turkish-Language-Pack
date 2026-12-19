<?php
$define = [
    'MODULE_PAYMENT_AUTHORIZENET_TEXT_ADMIN_TITLE' => 'Authorize.net (SIM)',
    'MODULE_PAYMENT_AUTHORIZENET_TEXT_CATALOG_TITLE' => 'Kredi Kartı',
    'MODULE_PAYMENT_AUTHORIZENET_TEXT_TYPE' => 'Tür:',
    'MODULE_PAYMENT_AUTHORIZENET_TEXT_CREDIT_CARD_OWNER' => 'Kart Sahibi:',
    'MODULE_PAYMENT_AUTHORIZENET_TEXT_CREDIT_CARD_NUMBER' => 'Kart Numarası:',
    'MODULE_PAYMENT_AUTHORIZENET_TEXT_CREDIT_CARD_EXPIRES' => 'Son Kullanma Tarihi:',
    'MODULE_PAYMENT_AUTHORIZENET_TEXT_CVV' => 'CVV Numarası:',
    'MODULE_PAYMENT_AUTHORIZENET_TEXT_POPUP_CVV_LINK' => 'Bu nedir?',
    'MODULE_PAYMENT_AUTHORIZENET_TEXT_JS_CC_OWNER' => '* Kredi kartı sahibinin adı en az ' . zen_config('CC_OWNER_MIN_LENGTH') . ' karakter olmalıdır.\n',
    'MODULE_PAYMENT_AUTHORIZENET_TEXT_JS_CC_NUMBER' => '* Kredi kartı numarası en az ' . zen_config('CC_NUMBER_MIN_LENGTH') . ' karakter olmalıdır.\n',
    'MODULE_PAYMENT_AUTHORIZENET_TEXT_JS_CC_CVV' => '* Kredi kartının arkasındaki 3 veya 4 haneli CVV numarası girilmelidir.\n',
    'MODULE_PAYMENT_AUTHORIZENET_TEXT_ERROR_MESSAGE' => 'Kredi kartınız işlenirken bir hata oluştu. Lütfen tekrar deneyin.',
    'MODULE_PAYMENT_AUTHORIZENET_TEXT_DECLINED_MESSAGE' => 'Kredi kartınız reddedildi. Lütfen başka bir kart deneyin veya daha fazla bilgi için bankanızla iletişime geçin.',
    'MODULE_PAYMENT_AUTHORIZENET_TEXT_ERROR' => 'Kredi Kartı Hatası!',
];

if (zen_config('MODULE_PAYMENT_AUTHORIZENET_STATUS') === 'True') {
    $define['MODULE_PAYMENT_AUTHORIZENET_TEXT_DESCRIPTION'] = '<a rel="noreferrer noopener" target="_blank" href="https://account.authorize.net/">Authorize.net Üye İşyeri Girişi</a>' . (zen_config('MODULE_PAYMENT_AUTHORIZENET_TESTMODE') !== 'Production' ? '<br><br>Test Bilgileri:<br><b>Otomatik Onaylanan Kredi Kartı Numaraları:</b><br>Visa#: 4007000000027<br>MC#: 5424000000000015<br>Discover#: 6011000000000012<br>AMEX#: 370000000000002<br><br><b>Not:</b> Bu kredi kartı numaraları canlı modda ret, test modunda onay döndürür. Son kullanma tarihi olarak ileri bir tarih, CVV kodu olarak herhangi bir 3 veya 4 (AMEX) haneli sayı kullanılabilir.<br><br><b>Otomatik Reddedilen Kredi Kartı Numarası:</b><br><br>Kart #: 4222222222222<br><br>Bu kart numarası, test amacıyla ret bildirimleri almak için kullanılabilir.' : '') . '<br><br><strong>AYARLAR</strong><br>Authorize.net Üye İşyeri Profilinizdeki "response", "receipt" ve "relay" URL ayarları BOŞ bırakılabilir; gerekirse "relay URL" ayarını https://alan_adiniz.com/klasoradi/index.php?main_page=checkout_process adresine yönlendirebilirsiniz<br><br>Bununla ilgili sorun yaşıyorsanız ayrıntılı kurulum talimatları için <a href="https://docs.zen-cart.com/user/payment/authorizenet_sim/" rel="noreferrer noopener" target="_blank">SIM Kurulum SSS makalesine</a> bakın.';
} else {
    $define['MODULE_PAYMENT_AUTHORIZENET_TEXT_DESCRIPTION'] = '<a rel="noreferrer noopener" target="_blank" href="https://reseller.authorize.net/application?resellerId=10023">Hesap Açmak İçin Buraya Tıklayın</a><br><br><a rel="noreferrer noopener" target="_blank" href="https://account.authorize.net/">Authorize.net Üye İşyeri Alanına Giriş İçin Tıklayın</a><br><br><strong>Gereksinimler:</strong><br><hr>*<strong>Authorize.net Hesabı</strong> (kaydolmak için yukarıdaki bağlantıya bakın)<br>*Üye İşyeri Alanınızdan alınabilen <strong>Authorize.net kullanıcı adı ve işlem anahtarı</strong><br><br>Ayrıntılı kurulum talimatları için <a href="https://docs.zen-cart.com/user/payment/authorizenet_sim/" rel="noreferrer noopener" target="_blank">SIM Kurulum SSS makalesine</a> bakın.';
}
return $define;
