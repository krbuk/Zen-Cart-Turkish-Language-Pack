<?php
/**
 * @copyright Copyright 2003-2024 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: DrByte 2024 May 27 Modified in v2.1.0-alpha1 $
*/

$define = [
    'HEADING_TITLE' => 'Şifreyi Sıfırla',
    'TEXT_ADMIN_EMAIL' => 'Yönetici E-posta Adresi',
    'TEXT_ADMIN_USERNAME' => 'Yönetici Kullanıcı Adı',
    'TEXT_BUTTON_REQUEST_RESET' => 'Sıfırlama İste',
    'TEXT_BUTTON_LOGIN' => 'Giriş',
    'TEXT_BUTTON_CANCEL' => 'İptal',
    'ERROR_WRONG_EMAIL' => 'Yanlış e-posta adresi girdiniz.',
    'ERROR_WRONG_EMAIL_NULL' => 'Git buradan şapşal :-P',
    'MESSAGE_PASSWORD_SENT' => 'Teşekkürler. Girdiğiniz e-posta adresi ve kullanıcı adı veritabanımızdaki bir yönetici hesabıyla eşleşiyorsa, bu e-posta adresine yeni bir şifre gönderilecektir.<br>Lütfen bu e-postayı okuyun ve ardından yeni geçici şifreyi kullanmak için "giriş" bağlantısına tıklayın.',
    'TEXT_EMAIL_SUBJECT_PWD_RESET' => 'İstediğiniz değişiklik',
    'TEXT_EMAIL_MESSAGE_PWD_RESET' => '%1$s adresinden yeni bir şifre istendi.' . "\n\n" . 'Yeni geçici şifreniz:' . "\n\n" . '%2$s' . "\n\nGiriş yapmadan önce yeni bir şifre belirlemeniz istenecektir.\n\nBu geçici şifrenin süresi 24 saat içinde dolar.\n\n\n",
    'TEXT_EMAIL_SUBJECT_PWD_FAILED_RESET' => 'Erişim Uyarısı!',
    'TEXT_EMAIL_MESSAGE_PWD_FAILED_RESET' => "%s adresinden başarısız yönetici şifresi sıfırlama denemeleri alındı\n\nGeçersiz e-posta ve/veya kullanıcı adı girildi.\n\nAynı e-posta adresini paylaşan yönetici hesaplarınız varsa, sıfırlamayı kolaylaştırmak için onlara farklı e-posta adresleri atamayı düşünmelisiniz.",
];

return $define;
