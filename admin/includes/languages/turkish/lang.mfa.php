<?php
/**
 * @copyright Copyright 2003-2024 Zen Cart Development Team
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: DrByte 2024 Mar 23 New in v2.1.0-alpha1 $
*/

$define = [
    'HEADING_TITLE' => 'Yönetici Giriş Onayı',
    'TEXT_MFA_INTRO' => 'Lütfen Kimlik Doğrulama (Authenticator) uygulamanızdaki tek kullanımlık kodu (OTP) aşağıya girin.',
    'TEXT_MFA_BOTTOM' => 'Kimlik Doğrulama uygulamanıza erişiminizi kaybettiyseniz lütfen mağaza sahibiyle iletişime geçin.',
    'TEXT_SUBMIT' => 'Gönder',
    'TEXT_MFA_INPUT' => 'kodu girin',
    'TEXT_MFA_SELECT' => 'Çok Faktörlü Kimlik Doğrulama için bir yöntem seçin:',
    'ERROR_WRONG_CODE' => 'Girdiğiniz kod geçersiz.',
    'ERROR_SECURITY_ERROR' => 'Giriş yapılmaya çalışılırken bir güvenlik hatası oluştu.',
    'TEXT_ERROR_ATTEMPTED_MFA_LOGIN_WITHOUT_CSRF_TOKEN' => 'MFA doğrulaması sırasında geçersiz CSRF anahtarı',
    'TEXT_ERROR_ATTEMPTED_ADMIN_MFA_LOGIN_WITH_INVALID_CODE' => 'İki aşamalı doğrulama sırasında geçersiz MFA kodu',
];

return $define;
