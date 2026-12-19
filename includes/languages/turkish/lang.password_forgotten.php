<?php

// change this to match your store's theme colour
// You can define this in your /includes/extra_datafiles/site_specific_overrides.php file to avoid editing this file directly.
$password_reset_email_button_colour ??= '#00BCE4';

// Simple sanitization
$password_reset_email_button_colour = htmlspecialchars(substr($password_reset_email_button_colour, 0, 32), ENT_QUOTES);

$define = [
    'NAVBAR_TITLE_1' => 'Giriş',
    'NAVBAR_TITLE_2' => 'Şifremi Unuttum',
    'HEADING_TITLE' => 'Şifremi Unuttum',

    'TEXT_MAIN' => "E-posta adresinizi aşağıya girin, size şifrenizi nasıl sıfırlayacağınıza dair talimatları gönderelim.",

    'EMAIL_PASSWORD_RESET_SUBJECT' => zen_config('STORE_NAME') . ' - Şifre Sıfırlama',

    'EMAIL_PASSWORD_RESET_BODY' =>
        "Merhaba,\n\n" .
        "%2\$s hesabınızın şifresini sıfırlamak için bir talep aldık.\n\n" .
        "Yeni bir şifre belirlemek için lütfen aşağıdaki bağlantıya tıklayın:\n\n" .
        "%3\$s\n\n" .
        "Bu bağlantı yalnızca şifre sıfırlama içindir. Bu talebi siz yapmadıysanız bu e-postayı güvenle yok sayabilirsiniz; şifreniz değiştirilmeyecektir.\n\n" .
        "Güvenliğiniz için bildirelim: bu talep şu IP adresinden yapıldı: %1\$s\n\n" .
        "Saygılarımızla,\n" .
        zen_config('STORE_NAME') . "\n",

    'EMAIL_PASSWORD_RESET_HTML' =>
        '<p>Merhaba,</p>' .
        '<p>%2$s hesabınızın şifresini sıfırlamak için bir talep aldık.</p>' .
        '<p>Yeni bir şifre belirlemek için lütfen aşağıdaki düğmeye tıklayın:</p>' .
        '<p><a href="%3$s" style="display:inline-block;padding:10px 16px;background:' . $password_reset_email_button_colour . ';color:#ffffff;text-decoration:none;border-radius:4px;font-weight:bold;">Şifrenizi sıfırlayın</a></p>' .
        '<p>Veya bu bağlantıyı kopyalayıp tarayıcınıza yapıştırın:<br><a href="%3$s">%3$s</a></p>' .
        '<p>Bu bağlantı yalnızca şifre sıfırlama içindir. Bu talebi siz yapmadıysanız bu e-postayı güvenle yok sayabilirsiniz; şifreniz değiştirilmeyecektir.</p>' .
        '<p>Güvenliğiniz için bildirelim: bu talep şu IP adresinden yapıldı: %1$s</p>' .
        '<p>Saygılarımızla,<br>' .
        '%2$s' .
        '</p>',

    'SUCCESS_PASSWORD_RESET_SENT' =>
        'Teşekkürler. Bu e-posta adresi sistemimizde kayıtlıysa, şifre kurtarma talimatlarını bu adrese göndereceğiz. Kısa süre içinde ulaşmazsa lütfen Spam (Gereksiz) klasörünüzü kontrol edin.',
];

return $define;
