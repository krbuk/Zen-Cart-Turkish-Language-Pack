<?php
/**
 * @copyright Copyright 2003-2025 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: lat9 2025 Sep 24 Modified in v2.2.0 $
*/

$define = [
    'HEADING_TITLE' => 'Müşteriler',
    'TABLE_HEADING_FIRSTNAME' => 'Ad',
    'TABLE_HEADING_LASTNAME' => 'Soyad',
    'TABLE_HEADING_ACCOUNT_CREATED' => 'Hesap Oluşturma',
    'TABLE_HEADING_LOGIN' => 'Son Giriş',
    'TABLE_HEADING_REGISTRATION_IP' => 'Kayıt IP',
    'TABLE_HEADING_PRICING_GROUP' => 'Fiyat Grubu',
    'TABLE_HEADING_AUTHORIZATION_APPROVAL' => 'Onaylı',
    'TABLE_HEADING_GV_AMOUNT' => 'Hediye Çeki Bakiyesi',
    'TEXT_DATE_ACCOUNT_CREATED' => 'Hesap Oluşturma:',
    'TEXT_DATE_ACCOUNT_LAST_MODIFIED' => 'Son Değişiklik:',
    'TEXT_INFO_DATE_LAST_LOGON' => 'Son Giriş:',
    'TEXT_INFO_NUMBER_OF_LOGONS' => 'Giriş Sayısı:',
    'TEXT_LAST_LOGIN_IP' => 'Son Giriş IP:',
    'TEXT_REGISTRATION_IP' => 'Kayıt IP:',
    'TEXT_INFO_COUNTRY' => 'Ülke:',
    'TEXT_INFO_NUMBER_OF_REVIEWS' => 'Yorum Sayısı:',
    'TEXT_DELETE_INTRO' => 'Bu müşteriyi silmek istediğinizden emin misiniz?<br>"Yalnızca Unut" - Müşteri kaydındaki kimliği belirleyici kişisel bilgileri siler.<br>"Sil" - Müşteri kaydını veritabanından siler.',
    'TEXT_DELETE_REVIEWS' => '%s yorumu sil',
    'TEXT_INFO_HEADING_DELETE_CUSTOMER' => 'Müşteriyi Sil',
    'TEXT_INFO_NUMBER_OF_ORDERS' => 'Sipariş Sayısı:',
    'TEXT_INFO_LIFETIME_VALUE' => 'Müşteri Yaşam Boyu Değeri:',
    'TEXT_INFO_LAST_ORDER' => 'Son Sipariş:',
    'TEXT_INFO_ORDERS_TOTAL' => 'Toplam:',
    'CUSTOMERS_REFERRAL' => 'Müşteri Yönlendirmesi<br>İlk İndirim Kuponu',
    'TEXT_INFO_GV_AMOUNT' => 'Hediye Çeki Bakiyesi',
    'ENTRY_NONE' => 'Yok',
    'TABLE_HEADING_COMPANY' => 'Firma',
    'TEXT_INFO_HEADING_RESET_CUSTOMER_PASSWORD' => 'Müşteri Şifresini Sıfırla',
    'TEXT_PWDRESET_INTRO' => 'Bu müşterinin şifresini sıfırlamak için aşağıya yeni bir şifre girip onaylayın. Yeni şifre, müşteriler için geçerli olan normal şifre kurallarına uymalıdır.',
    'TEXT_CUST_NEW_PASSWORD' => 'Yeni Şifre:',
    'TEXT_CUST_CONFIRM_PASSWORD' => 'Şifreyi Onayla:',
    'ERROR_PWD_TOO_SHORT' => 'Hata: şifre, bu mağaza için ayarlanan karakter sayısından kısa.',
    'SUCCESS_PASSWORD_UPDATED' => 'Şifre güncellendi.',
    'EMAIL_CUSTOMER_PWD_CHANGE_MESSAGE' => 'Şifreniz mağaza yöneticisi tarafından değiştirildi. Yeni şifreniz: ',
    'EMAIL_CUSTOMER_PWD_CHANGE_SUBJECT' => 'Hesap şifresi sıfırlandı',
    'EMAIL_CUSTOMER_PWD_CHANGE_MESSAGE_FOR_ADMIN' => 'Bir müşterinin şifresini sıfırladınız: ' . "\n" . '%1$s' . "\n\n" . 'Yönetici ID: %2$s',
    'CUSTOMERS_AUTH_WAITING_FOR_ACTIVATION' => 'Etkinleştirme bekleniyor',
    'CUSTOMERS_AUTHORIZATION' => 'Müşteri Onay Durumu',
    'CUSTOMERS_AUTHORIZATION_0' => 'Onaylandı',
    'CUSTOMERS_AUTHORIZATION_1' => 'Onay Bekliyor - Gezinmek için Onay Gerekli',
    'CUSTOMERS_AUTHORIZATION_2' => 'Onay Bekliyor - Fiyatsız Gezinebilir',
    'CUSTOMERS_AUTHORIZATION_3' => 'Onay Bekliyor - Fiyatlarla gezinebilir ancak satın alamaz',
    'CUSTOMERS_AUTHORIZATION_4' => 'Yasaklı - Giriş yapamaz veya alışveriş yapamaz',
    'ERROR_CUSTOMER_APPROVAL_CORRECTION1' => 'Uyarı: Mağazanız Gezinmesiz Onay için ayarlanmış. Müşteri Onay Bekliyor - Gezinemez olarak ayarlandı',
    'ERROR_CUSTOMER_APPROVAL_CORRECTION2' => 'Uyarı: Mağazanız Fiyatsız Gezinmeli Onay için ayarlanmış. Müşteri Onay Bekliyor - Fiyatsız Gezinebilir olarak ayarlandı',
    'EMAIL_CUSTOMER_STATUS_CHANGE_MESSAGE' => 'Müşteri durumunuz güncellendi. Bizden alışveriş yaptığınız için teşekkür ederiz. Sizi tekrar görmeyi dört gözle bekliyoruz.',
    'EMAIL_CUSTOMER_STATUS_CHANGE_SUBJECT' => 'Müşteri Durumu Güncellendi',
    'ADDRESS_BOOK_TITLE' => 'Adres Defteri Kayıtları',
    'PRIMARY_ADDRESS' => '(birincil adres)',
    'TEXT_MAXIMUM_ENTRIES' => '<span class="coming"><strong>NOT:</strong></span> En fazla %s adres defteri kaydına izin verilir.',
    'TEXT_INFO_ADDRESS_BOOK_COUNT' => ' | <a href="%1$s">%2$s Kayıt</a>',
    'TEXT_INFO_ADDRESS_BOOK_COUNT_SINGLE' => '',
    'EMP_BUTTON_PLACEORDER_ALT' => 'Bu müşteri için sipariş oluştur',
    'EMP_BUTTON_PLACEORDER' => 'Sipariş Oluştur',
    'TEXT_CUSTOMER_GROUPS' => 'Müşteri Grupları',
    'TABLE_HEADING_WHOLESALE_LEVEL' => 'Toptan Satış Seviyesi',
    'TEXT_WHOLESALE_LEVEL' => 'Toptan Satış Seviyesi:',
    'HELPTEXT_WHOLESALE_LEVEL' => '"Perakende" müşteriler için 0 girin veya bir "Toptan" fiyat seviyesi girin. Bir müşterinin toptan fiyat seviyesi olabilir ya da bir indirim fiyat grubuna dahil olabilir, ancak ikisi birden olamaz.',

    // -----
    // Added, since used by zen_prepare_country_zones_pull_down
    //
    'PLEASE_SELECT' => 'Lütfen seçin',
    'TYPE_BELOW' => 'Aşağıya bir seçim yazın ...',
];

return $define;
