<?php
$store_name = zen_config('STORE_NAME');
$define = [
    'NAVBAR_TITLE' => 'Giriş',
    'HEADING_TITLE' => 'Hoş Geldiniz, Lütfen Giriş Yapın',
    'HEADING_NEW_CUSTOMER' => 'Yeni misiniz? Lütfen Fatura Bilgilerinizi Girin',
    'HEADING_NEW_CUSTOMER_SPLIT' => 'Yeni Müşteriler',
    'TEXT_NEW_CUSTOMER_INTRODUCTION' => '<strong>' . $store_name . '</strong> üzerinde bir müşteri profili oluşturun; böylece daha hızlı alışveriş yapabilir, mevcut siparişlerinizin durumunu takip edebilir ve önceki siparişlerinizi inceleyebilirsiniz.',
    'TEXT_NEW_CUSTOMER_INTRODUCTION_SPLIT' => 'PayPal hesabınız mı var? Kredi kartıyla hızlıca ödemek mi istiyorsunuz? Hızlı Ödeme seçeneğini kullanmak için aşağıdaki PayPal düğmesini kullanın.',
    'TEXT_NEW_CUSTOMER_POST_INTRODUCTION_DIVIDER' => '<span class="larger">Veya</span><br>',
    'TEXT_NEW_CUSTOMER_POST_INTRODUCTION_SPLIT' => '<strong>' . $store_name . '</strong> üzerinde bir müşteri profili oluşturun; böylece daha hızlı alışveriş yapabilir, mevcut siparişlerinizin durumunu takip edebilir, önceki siparişlerinizi inceleyebilir ve diğer üyelik avantajlarımızdan yararlanabilirsiniz.',
    'HEADING_RETURNING_CUSTOMER' => 'Kayıtlı Müşteriler: Lütfen Giriş Yapın',
    'HEADING_RETURNING_CUSTOMER_SPLIT' => 'Kayıtlı Müşteriler',
    'TEXT_RETURNING_CUSTOMER_SPLIT' => 'Devam etmek için lütfen <strong>' . $store_name . '</strong> hesabınıza giriş yapın.',
    'TEXT_LOGIN_ERROR' => 'Hata: Üzgünüz, bu e-posta adresi ve/veya şifre için eşleşme bulunamadı.',
    'TEXT_VISITORS_CART' => '<strong>Not:</strong> Daha önce bizden alışveriş yaptıysanız ve sepetinizde ürün bıraktıysanız, kolaylık olması için tekrar giriş yaptığınızda içerik birleştirilecektir. <a href="javascript:session_win();">[Daha Fazla Bilgi]</a>',
    'ERROR_SECURITY_ERROR' => 'Giriş yapmaya çalışırken bir güvenlik hatası oluştu.',
    'TEXT_LOGIN_BANNED' => 'Hata: Erişim reddedildi.',
];

return $define;
