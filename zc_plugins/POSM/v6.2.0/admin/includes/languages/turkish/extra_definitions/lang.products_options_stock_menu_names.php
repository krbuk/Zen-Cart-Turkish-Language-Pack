<?php
// -----
// Part of the "Product Options Stock" plugin by Cindy Merkin (cindy@vinosdefrutastropicales.com)
// Copyright (c) 2014-2025 Vinos de Frutas Tropicales
//
// Last updated: POSM 6.1.1
//
$define = [
    'BOX_REPORTS_PRODUCTS_OPTIONS_STOCK' => 'Ürün Seçeneklerine Göre Satışlar',
    'BOX_CATALOG_PRODUCTS_OPTIONS_STOCK' => 'Seçenek Stoğunu Yönet',
    'BOX_CATALOG_PRODUCTS_OPTIONS_STOCK_VIEW_ALL' => 'Seçenek Stoğu &mdash; Tümünü Görüntüle',
    'BOX_LOCALIZATION_PRODUCTS_OPTIONS_STOCK' => 'Stokta Yok Etiketleri',
    'BOX_CONFIGURATION_PRODUCTS_OPTIONS_STOCK' => 'Seçenek Stok Yöneticisi',
    'BOX_TOOLS_CONVERT_SBA2POSM' => 'SBA\'dan POSM\'e Dönüştür',
    'BOX_TOOLS_POSM_FIND_DUPMODELS' => 'POSM: Yinelenen Modelleri Bul',

    // -----
    // Used by the initialization script, when checking that the EO function file contains the "proper" notifiers,
    // when checking for "expired" back-in-stock dates and messaging installation or updates.
    //
    'POSM_EO_DOWNLEVEL' => 'Şu anda kurulu <em>Edit Orders</em> sürümü (v%s) <em>Ürün Seçenekleri Stok Yöneticisini</em> <em>desteklemiyor</em>; lütfen EO v4.2.0 veya üstüne güncelleyin.',
    'POSM_BIS_DATES_EXPIRED' => 'Bir veya daha fazla yeniden stoğa girme tarihi süre dolum aralığında (%1$u gün); daha fazla bilgi için <a href="%2$s">buraya</a> tıklayın',
    'POSM_INSTALLED' => 'Ürün Seçenekleri Stok Yöneticisi, sürüm %s başarıyla kuruldu.',
    'POSM_UPDATED' => 'Ürün Seçenekleri Stok Yöneticisi %1$s sürümünden %2$s sürümüne başarıyla güncellendi.',

    // -----
    // Used on the categories page as alt-text for the options-stock indicator icons.
    //
    'POS_ALT_PRODUCT_HAS_OPTIONS_STOCK' => 'Ürünün stoklu seçenekleri var',
    'POS_ALT_PRODUCT_HAS_OPTIONS_NO_STOCK' => 'Ürünün seçenekleri var, ancak stoğu yok',

    // -----
    // Used by the admin-level options' stock observer to report that one or more stock records have been removed.
    //
    'CAUTION_REMOVING_OPTIONS_STOCK' => 'İşlem sonucunda %u Ürün Seçenekleri Stok kaydı kaldırıldı.',

    // -----
    // Used by the admin-level options' stock observer to report that one or more stock records were copied.
    'SUCCESS_COPYING_OPTIONS_STOCK' => '%u Ürün Seçenekleri Stok kaydı kopyalandı.',

    // -----
    // Used by Catalog->Manage Options' Stock to notify the admin user when the re-order level has been found to be invalid.
    //
    'CAUTION_POSM_REORDER_LEVEL' => "<em>Seçenek Stoğu: Yeniden Sipariş Seviyesi</em> ayarı geçersiz bir değer (%s) içeriyordu; değer 0 olarak sıfırlandı.",

    // -----
    // Used by both Catalog->Manage Options' Stock and the "View All" tool to alert the admin to a disallowed duplicate model number and to provide
    // sort-by model number.
    //
    'ERROR_DUPLICATE_MODEL_FOUND' => 'Model numarası (<em>%s</em>) zaten kullanılıyor; bu bilgileri kaydetmek için değiştirilmelidir.',
    'JSCRIPT_ERROR_DUPLICATE_MODEL' => "'Bu model numarası ('+modelNum+') zaten kullanılıyor; bu bilgileri kaydetmek için değiştirilmelidir.'",
    'ERROR_MODEL_TOO_LONG' => 'Girilen model numarası (%s) çok fazla karakter içeriyor; lütfen tekrar girin.',
    'ERROR_INVALID_QUANTITY' => 'Bir varyantın miktar değeri sayısal olmalı ve negatif olmamalıdır, lütfen tekrar girin.',

    'POSM_TEXT_SORT_BY' => 'Seçenek kombinasyonlarını sırala: ',
    'POSM_TEXT_SORT_BY_MODEL_ASC' => 'Model numarası, A-Z',
    'POSM_TEXT_SORT_BY_MODEL_DESC' => 'Model numarası, Z-A',
    'POSM_TEXT_SORT_BY_DEFINITION' => "Nitelik Sıralaması",

    // -----
    // Used during POSM's EO-5 integration, checking updated/added attributes for validity.
    //
    'ERROR_INVALID_OPTION_COMBINATION' => 'Seçtiğiniz seçenek kombinasyonu şu anda mevcut değil; lütfen tekrar girin.',

    // -----
    // Used by includes/javascript/attributes_controller_posm.php.
    //
    'POSM_JS_CAUTION_OPTION_REMOVAL' => 'DİKKAT!\n\nBu ürünün nitelikleri Ürün Seçenekleri Stok Yöneticisi tarafından yönetiliyor.\n\nBu seçeneğin silinmesini Onaylarsanız, yönetilen **tüm** seçenekler kaldırılır ve ürünün miktarı 0 olarak ayarlanır.',
    'POSM_JS_CAUTION_ATTRIBUTE_REMOVAL' => 'DİKKAT!\n\nBu ürünün nitelikleri Ürün Seçenekleri Stok Yöneticisi tarafından yönetiliyor.\n\nBu niteliğin silinmesini Onaylarsanız, %u yönetilen seçenek kaldırılır ve ürünün miktarı buna göre güncellenir.',

    // -----
    // Used by includes/javascript/product_posm.php.
    //
    'POSM_BUTTON_MANAGE_STOCK' => 'Stoğu Yönet',
    'POSM_TEXT_PRODUCTS_QTY_CLICK' => 'Bu ürünün seçenek stoğunu yönetmek için tıklayın:',
];
return $define;
