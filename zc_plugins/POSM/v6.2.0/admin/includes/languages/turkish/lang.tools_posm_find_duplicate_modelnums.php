<?php
// -----
// Part of the "Product Options Stock Manager" plugin by Cindy Merkin (cindy@vinosdefrutastropicales.com)
// Copyright (c) 2015-2024 Vinos de Frutas Tropicales
//
// Last updated: POSM v5.0.0
// -----
// Based on the Find Duplicate Models plugin (https://www.zen-cart.com/downloads.php?do=file&id=1323) by swguy.
//
$define = [
    'HEADING_TITLE' => 'POSM: Yinelenen Modelleri Bul',
    'HEADING_PRODUCTS_LINK' => 'Ürün Bağlantısı',
    'HEADING_POSM_LINK' => 'POSM Bağlantısı',
    'HEADING_PRODUCTS_MODEL' => 'Ürün Modeli',
    'HEADING_POSM_MODEL' => 'POSM Modeli',
    'HEADING_PRODUCTS_NAME' => 'Ürün Adı',
    'HEADING_PRODUCTS_DISABLED' => 'Ürün Etkin mi?',

    'INSTRUCTIONS' => "Bu aracı, mağazanızdaki ürünlerde hem ana ürün tanımında hem de <em>POSM</em> ayarlarındaki seçenek kombinasyonu modellerinde yinelenen model numaralarını bulmak için kullanın. Varsayılan olarak rapora yalnızca <em>etkin</em> ürünler dahil edilir; <em>devre dışı</em> ürünleri dahil etmek için aşağıdaki kutuyu işaretleyip <b>git</b> düğmesine tıklayın.<br><br><strong>Not:</strong> Yinelemeler raporunda tek bir ürün listeleniyorsa, o ürünün bir ana ürünle aynı model numarasına sahip bir <em>POSM</em> seçenek kombinasyonu vardır.",
    'NO_DUPS_FOUND' => 'Tebrikler &mdash; tüm model numaraları benzersiz.',

    'INCLUDE_DISABLED' => 'Devre dışı ürünler dahil edilsin mi?',
    'POSM_MODEL_IS_EMPTY' => '--boş--',

    'BUTTON_GO' => 'Git',

    'DUPS_UNMANAGED_UNMANAGED' => 'Model Numarası Yönetilmeyen Ürünlerde Yinelenen Yönetilmeyen Ürünler',
    'DUPS_UNMANAGED_MANAGED' => 'Model Numarası Yönetilen Ürünlerde Yinelenen Yönetilmeyen Ürünler',
    'DUPS_MANAGED_MANAGED' => 'Model Numarası Yönetilen Ürünlerde Yinelenen Yönetilen Ürünler',
];
return $define;
