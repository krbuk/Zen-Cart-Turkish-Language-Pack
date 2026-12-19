<?php
/**
 * @copyright Copyright 2003-2022 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: torvista 2022 Feb 14 New in v1.5.8-alpha $
*/

$define = [
    'HEADING_TITLE' => 'Grup Fiyatlandırması',
    'TABLE_HEADING_GROUP_NAME' => 'Grup Adı',
    'TABLE_HEADING_GROUP_AMOUNT' => '% İndirim',
    'TEXT_HEADING_NEW_PRICING_GROUP' => 'Yeni Fiyat Grubu',
    'TEXT_HEADING_EDIT_PRICING_GROUP' => 'Fiyat Grubunu Düzenle',
    'TEXT_HEADING_DELETE_PRICING_GROUP' => 'Fiyat Grubunu Sil',
    'TEXT_NEW_INTRO' => 'Lütfen yeni grup için aşağıdaki bilgileri doldurun',
    'TEXT_DELETE_INTRO' => 'Bu grubu silmek istediğinizden emin misiniz?',
    'TEXT_DELETE_PRICING_GROUP' => 'Fiyat Grubunu Sil',
    'TEXT_DELETE_WARNING_GROUP_MEMBERS' => '<b>UYARI:</b> Bu gruba hâlâ bağlı %s müşteri var!',
    'TEXT_GROUP_PRICING_NAME' => 'Grup Adı: ',
    'TEXT_GROUP_PRICING_AMOUNT' => 'Yüzde İndirim: ',
    'TEXT_CUSTOMERS' => 'Gruptaki Müşteriler:',
    'ERROR_GROUP_PRICING_CUSTOMERS_EXIST' => 'HATA: Bu grupta müşteriler var. Lütfen tüm üyeleri gruptan çıkarıp grubu silmek istediğinizi onaylayın.',
    'ERROR_MODULE_NOT_CONFIGURED' => 'NOT: Grup fiyatlandırma tanımlarınız var, ancak grup fiyatlandırma Sipariş Toplamı modülünü etkinleştirmediniz.<br>Lütfen Yönetim->Modüller->Sipariş Toplamı->Üyelik İndirimi (ot_group_pricing) bölümüne giderek modülü kurun/yapılandırın.',
];

return $define;
