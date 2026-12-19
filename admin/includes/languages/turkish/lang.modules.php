<?php
/**
 * @copyright Copyright 2003-2025 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: piloujp 2025 Oct 10 Modified in v2.2.0 $
*/

$define = [
    'HEADING_TITLE_MODULES_PAYMENT' => 'Ödeme Modülleri',
    'HEADING_TITLE_MODULES_SHIPPING' => 'Kargo Modülleri',
    'HEADING_TITLE_MODULES_ORDER_TOTAL' => 'Sipariş Toplamı Modülleri',
    'TABLE_HEADING_ORDERS_STATUS' => 'Sipariş Durumları',
    'TEXT_MODULE_DIRECTORY' => 'Modül Klasörü:',
    'ERROR_MODULE_FILE_NOT_FOUND' => 'HATA: eksik dil dosyası nedeniyle modül yüklenmedi: ',
    'TEXT_EMAIL_SUBJECT_ADMIN_SETTINGS_CHANGED' => 'UYARI: Yönetim ayarları değiştirildi: "' . zen_config('STORE_NAME') . '"',
    'TEXT_EMAIL_MESSAGE_ADMIN_SETTINGS_CHANGED' => 'Bu, şu mağazadan otomatik bir e-postadır: "' . zen_config('STORE_NAME') . '". Yönetim ayarlarınızda az önce yapılan bir değişikliği bildirmek için gönderilmiştir: ' . "\n\n" . 'NOT: [%1$s] modülünün yönetim ayarları Zen Cart yönetici kullanıcısı %2$s tarafından DEĞİŞTİRİLDİ.' . "\n\n" . 'Bu değişiklikleri siz yapmadıysanız, ayarları hemen kontrol etmeniz önerilir.' . "\n\n" . 'Bu değişikliklerden zaten haberdarsanız, bu otomatik e-postayı dikkate almayabilirsiniz.',
    'TEXT_EMAIL_MESSAGE_ADMIN_MODULE_INSTALLED' => 'Bu, şu mağazadan otomatik bir e-postadır: "' . zen_config('STORE_NAME') . '". Yönetim ayarlarınızda az önce yapılan bir değişikliği bildirmek için gönderilmiştir: ' . "\n\n" . 'NOT: Yönetim ayarları değiştirildi. [%1$s] modülü Zen Cart yönetici kullanıcısı %2$s tarafından KURULDU.' . "\n\n" . 'Bu değişiklikleri siz yapmadıysanız, ayarları hemen kontrol etmeniz önerilir.' . "\n\n" . 'Bu değişikliklerden zaten haberdarsanız, bu otomatik e-postayı dikkate almayabilirsiniz.',
    'TEXT_EMAIL_MESSAGE_ADMIN_MODULE_REMOVED' => 'Bu, şu mağazadan otomatik bir e-postadır: "' . zen_config('STORE_NAME') . '". Yönetim ayarlarınızda az önce yapılan bir değişikliği bildirmek için gönderilmiştir: ' . "\n\n" . 'NOT: Yönetim ayarları değiştirildi. [%1$s] modülü Zen Cart yönetici kullanıcısı %2$s tarafından KALDIRILDI.' . "\n\n" . 'Bu değişiklikleri siz yapmadıysanız, ayarları hemen kontrol etmeniz önerilir.' . "\n\n" . 'Bu değişikliklerden zaten haberdarsanız, bu otomatik e-postayı dikkate almayabilirsiniz.',
    'TEXT_DELETE_INTRO' => 'Bu modülü kaldırmak istediğinizden emin misiniz?',
    'TEXT_WARNING_SSL_EDIT' => 'UYARI: <a href="https://docs.zen-cart.com/user/installing/enable_ssl/" rel="noopener" target="_blank">Güvenlik nedeniyle, Yönetim paneliniz SSL için yapılandırılana kadar bu modülün düzenlenmesi devre dışıdır</a>.',
    'TEXT_WARNING_SSL_INSTALL' => 'UYARI: <a href="https://docs.zen-cart.com/user/installing/enable_ssl/" rel="noopener" target="_blank">Güvenlik nedeniyle, Yönetim paneliniz SSL için yapılandırılana kadar bu modülün kurulumu devre dışıdır</a>.',
    'TEXT_POSITIVE_INT' => '%s, 0 veya daha büyük bir tam sayı olmalıdır',
    'TEXT_POSITIVE_FLOAT' => '%s, 0 veya daha büyük bir ondalık sayı olmalıdır',
    'TEXT_ERROR_MODULE_ALREADY_INSTALLED' => '%s modülü zaten kurulu!',
];

return $define;
