<?php
/**
 * @copyright Copyright 2003-2022 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: Scott C Wilson 2022 Jan 11 New in v1.5.8-alpha $
*/

$define = [
    'HEADING_TITLE' => 'Yönetici Girişi',
    'HEADING_TITLE_EXPIRED' => 'Yönetici Girişi - Şifrenin Süresi Doldu',
    'TEXT_SUBMIT' => 'Gönder',
    'TEXT_ADMIN_PASS' => 'Yönetici Şifresi',
    'TEXT_ADMIN_OLD_PASSWORD' => 'Eski Şifre',
    'TEXT_ADMIN_NEW_PASSWORD' => 'Yeni Şifre',
    'TEXT_ADMIN_CONFIRM_PASSWORD' => 'Şifreyi Onayla',
    'ERROR_WRONG_LOGIN' => 'Yanlış kullanıcı adı veya şifre girdiniz.',
    'ERROR_SECURITY_ERROR' => 'Giriş yapılmaya çalışılırken bir güvenlik hatası oluştu.',
    'ERROR_ADMIN_SESSION_INVALID_DUE_TO_PASSWORD_CHANGE' => 'Şifreniz değiştirildiği için oturumunuzun süresi doldu. Lütfen tekrar giriş yapın.',
    'TEXT_PASSWORD_FORGOTTEN' => 'Şifrenizi mi Unuttunuz?',
    'LOGIN_EXPIRY_NOTICE' => '',
    'ERROR_PASSWORD_EXPIRED' => 'NOT: Şifrenizin süresi doldu. Lütfen yeni bir şifre seçin. Şifreniz <strong>hem RAKAM hem HARF içermeli ve en az 7 karakter olmalıdır.</strong>',
    'TEXT_TEMPORARY_PASSWORD_MUST_BE_CHANGED' => 'Güvenlik nedeniyle geçici şifrenizin değiştirilmesi gerekiyor. Lütfen yeni bir şifre seçin.<br>Şifreniz <strong>hem RAKAM hem HARF içermeli ve en az 7 karakter olmalıdır.</strong>',
    'SUCCESS_PASSWORD_UPDATED' => 'Şifre güncellendi',
    'TEXT_EMAIL_SUBJECT_LOGIN_FAILURES' => 'Yönetici giriş hatası bildirimi',
    // %1$u = no. of attempts, %2$u = minutes until lockout expires, %3$s = IP address of failed login
    'TEXT_EMAIL_MULTIPLE_LOGIN_FAILURES' => 'Önemli Bilgi: Yönetici hesabınıza birden fazla başarısız giriş denemesi yapıldı. Sizin korumanız ve sistem güvenliği için, %1$u denemeden sonra hesap en az %2$u dakika boyunca kilitlenir; bu süre içinde şifrenizi hatırlasanız bile giriş yapamazsınız. Giriş denemelerine devam edilmesi hesabın %2$u dakika daha kilitli kalmasına neden olur. Bu süre içinde şifre sıfırlaması da yapamazsınız. Verdiğimiz rahatsızlık için özür dileriz.' . "\n\n" . 'Son giriş denemesi şu IP adresinden yapıldı: %3$s.' . "\n\n\n",
    'EXPIRED_DUE_TO_SSL' => 'Not: Siteniz SSL olmayan (daha az güvenli) yapıdan SSL korumalı (daha güvenli) yapıya geçtiği için şifrenizin süresi doldu. Şifrenizi SSL altında değiştirmek daha fazla güvenlik için önemli bir adımdır. Verdiğimiz rahatsızlık için özür dileriz. Standart şifre süresi kuralları geçerlidir.',
];

return $define;
