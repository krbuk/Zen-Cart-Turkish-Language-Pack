<?php
/**
 * @copyright Copyright 2003-2024 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: DrByte 2024 May 27 Modified in v2.1.0-alpha1 $
*/

$define = [
    'EMAIL_LOGO_ALT_TITLE_TEXT' => 'Zen Cart! E-ticaret Sanatı',
    'EMAIL_LOGO_ALT_TEXT' => 'Marka Logosu',
    'EMAIL_LOGO_FILENAME' => 'header.jpg',
    'EMAIL_LOGO_WIDTH' => '550',
    'EMAIL_LOGO_HEIGHT' => '110',
    'EMAIL_EXTRA_HEADER_INFO' => '',
    'EMAIL_ORDER_UPDATE_MESSAGE' => '',
    'OFFICE_FROM' => 'Gönderen:',
    'OFFICE_EMAIL' => 'E-posta:',
    'OFFICE_USE' => 'Yalnızca Ofis Kullanımı İçin:',
    'OFFICE_LOGIN_NAME' => 'Giriş Adı:',
    'OFFICE_LOGIN_EMAIL' => 'Giriş e-postası:',
    'OFFICE_LOGIN_PHONE' => 'Telefon:',
    'OFFICE_IP_ADDRESS' => 'IP Adresi:',
    'OFFICE_HOST_ADDRESS' => 'Sunucu Adresi:',
    'OFFICE_DATE_TIME' => 'Tarih ve Saat:',
    'EMAIL_DISCLAIMER' => "\n" . 'Bu e-posta adresi bize sizin tarafınızdan veya müşterilerimizden biri tarafından verildi. Bu e-postayı yanlışlıkla aldığınızı düşünüyorsanız lütfen %s adresine e-posta gönderin',
    'EMAIL_SPAM_DISCLAIMER' => '',
    'EMAIL_FOOTER_COPYRIGHT' => 'Telif Hakkı (c) ' . date('Y') . ' <a href="https://www.zen-cart.com">Zen Cart</a>. Altyapı: <a href="https://www.zen-cart.com">Zen Cart</a>',
    'SEND_EXTRA_GV_ADMIN_EMAILS_TO_SUBJECT' => '[YÖNETİCİ HEDİYE ÇEKİ GÖNDERDİ]',
    'SEND_EXTRA_DISCOUNT_COUPON_ADMIN_EMAILS_TO_SUBJECT' => '[İNDİRİM KUPONLARI]',
    'SEND_EXTRA_ORDERS_STATUS_ADMIN_EMAILS_TO_SUBJECT' => '[SİPARİŞ DURUMU]',
    'TEXT_UNSUBSCRIBE' => "\n\nGelecekteki bülten ve tanıtım e-postalarından çıkmak için aşağıdaki bağlantıya tıklamanız yeterli: \n",
    'OFFICE_IP_TO_HOST_ADDRESS' => 'Devre Dışı',
    'TEXT_EMAIL_SUBJECT_ADMIN_USER_ADDED' => 'Yönetici Uyarısı: Yeni yönetici kullanıcı eklendi.',
    'TEXT_EMAIL_MESSAGE_ADMIN_USER_ADDED' => 'Yönetim uyarısı: Mağazanıza %2$s tarafından yeni bir yönetici kullanıcı (%1$s) EKLENDİ.' . "\n\n" . 'Bu değişikliği siz veya yetkili bir yönetici başlatmadıysanız, site güvenliğinizi hemen kontrol etmeniz önerilir.',
    'TEXT_EMAIL_SUBJECT_ADMIN_USER_DELETED' => 'Yönetici Uyarısı: Bir yönetici kullanıcı silindi.',
    'TEXT_EMAIL_MESSAGE_ADMIN_USER_DELETED' => 'Yönetim uyarısı: Bir yönetici kullanıcı (%1$s) mağazanızdan %2$s tarafından SİLİNDİ.' . "\n\n" . 'Bu değişikliği siz veya yetkili bir yönetici başlatmadıysanız, site güvenliğinizi hemen kontrol etmeniz önerilir.',
    'TEXT_EMAIL_SUBJECT_ADMIN_USER_CHANGED' => 'Yönetici Uyarısı: Yönetici kullanıcı bilgileri değiştirildi.',
    'TEXT_EMAIL_SUBJECT_ADMIN_MFA_DELETED' => 'Yönetici Uyarısı: Bir yönetici kullanıcının MFA özelliği devre dışı bırakıldı.',
    'TEXT_EMAIL_MESSAGE_ADMIN_MFA_DELETED' => 'Yönetim uyarısı: Bir yönetici kullanıcının (%1$s) MFA ayarları %2$s tarafından DEVRE DIŞI BIRAKILDI.' . "\n\n" . 'Bu değişikliği siz veya yetkili bir yönetici başlatmadıysanız, site güvenliğinizi hemen kontrol etmeniz önerilir.',
    'TEXT_EMAIL_SUBJECT_ADMIN_MFA_EXEMPTED' => 'Yönetici Uyarısı: Bir yönetici kullanıcının MFA özelliği MUAF olarak işaretlendi.',
    'TEXT_EMAIL_MESSAGE_ADMIN_MFA_EXEMPTED' => 'Yönetim uyarısı: Bir yönetici kullanıcının (%1$s) MFA ayarları %2$s tarafından MUAF tutuldu.' . "\n\n" . 'Bu değişikliği siz veya yetkili bir yönetici başlatmadıysanız, site güvenliğinizi hemen kontrol etmeniz önerilir.',
    'TEXT_EMAIL_SUBJECT_ADMIN_MFA_UNEXEMPTED' => 'Yönetici Uyarısı: Bir yönetici kullanıcının MFA özelliği ARTIK MUAF DEĞİL olarak işaretlendi.',
    'TEXT_EMAIL_MESSAGE_ADMIN_MFA_UNEXEMPTED' => 'Yönetim uyarısı: Bir yönetici kullanıcının (%1$s) MFA ayarları %2$s tarafından ARTIK MUAF DEĞİL olarak işaretlendi.' . "\n\n" . 'Bu değişikliği siz veya yetkili bir yönetici başlatmadıysanız, site güvenliğinizi hemen kontrol etmeniz önerilir.',
    'TEXT_EMAIL_ALERT_ADM_EMAIL_CHANGED' => 'Yönetim uyarısı: Yönetici kullanıcı (%1$s) e-posta adresi (%4$s) tarafından (%2$s) değerinden (%3$s) değerine değiştirildi',
    'TEXT_EMAIL_ALERT_ADM_NAME_CHANGED' => 'Yönetim uyarısı: Yönetici kullanıcı (%1$s) kullanıcı adı (%4$s) tarafından (%2$s) değerinden (%3$s) değerine değiştirildi',
    'TEXT_EMAIL_ALERT_ADM_PROFILE_CHANGED' => 'Yönetim uyarısı: Yönetici kullanıcı (%1$s) güvenlik profili (%4$s) tarafından (%2$s) değerinden (%3$s) değerine değiştirildi',
];

return $define;
