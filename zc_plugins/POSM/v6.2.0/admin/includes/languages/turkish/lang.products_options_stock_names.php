<?php
// -----
// Part of the "Product Options Stock Manager" plugin by Cindy Merkin (cindy@vinosdefrutastropicales.com)
// Copyright (c) 2014-2024 Vinos de Frutas Tropicales
//
// Last updated: POSM v5.0.0
//
$define = [
    'HEADING_TITLE' => "Ürün Seçenekleri Stok Yöneticisi: Stokta Yok Etiketlerini Yönet",
    'TEXT_INSTRUCTIONS' => 'Bu sayfayı, <em>Ürün Seçenekleri Stok</em> eklentisi tarafından yönetilen ürünlerle ilişkilendirdiğiniz metin etiketlerini tanımlamak ve yönetmek için kullanın. Bir ürüne atadığınız etiket, bir seçenek kombinasyonu &quot;stokta yok&quot; olduğunda müşterilerinize gösterilir. Stokla ilgili bir tarihin nereye ekleneceğini (isteğe bağlı) belirtmek için özel <b>[date]</b> simgesini kullanabilirsiniz.',

    'TABLE_HEADING_NAME_ID' => 'Etiket ID',
    'TABLE_HEADING_LABEL_NAME' => 'Etiket Adı',
    'TABLE_HEADING_ACTION' => 'İşlem',

    'BUTTON_MANAGE' => 'Yönet',
    'BUTTON_MANAGE_ALT' => '&quot;Ürün Seçenekleri Stoğunuzu&quot; yönetmek için buraya tıklayın',

    'TEXT_INFO_EDIT_INTRO' => 'Lütfen gerekli değişiklikleri yapın',
    'TEXT_INFO_LABEL_NAME' => 'Etiket Adı:',
    'TEXT_INFO_INSERT_INTRO' => 'Lütfen yeni &quot;Stokta Yok Etiketini&quot; girin.',
    'TEXT_INFO_DELETE_INTRO' => 'Bu &quot;Stokta Yok Etiketini&quot; silmek istediğinizden emin misiniz?',
    'TEXT_INFO_HEADING_NEW' => 'Yeni &quot;Stokta Yok Etiketi&quot;',
    'TEXT_INFO_HEADING_EDIT' => '&quot;Stokta Yok Etiketini&quot; Düzenle',
    'TEXT_INFO_HEADING_DELETE' => '&quot;Stokta Yok Etiketini&quot; Sil',

    'CAUTION_NO_LABEL_NAMES_FOUND' => '&quot;Stokta Yok Etiketi&quot; bulunamadı.',
    'MESSAGE_ERROR_NO_ID' => 'İşlem için ID eksik.',
    'ERROR_USED_IN_OPTIONS_STOCK' => 'Stok etiketi &mdash; <b>%s</b> &mdash; bir veya daha fazla ürünün seçeneklerinde kullanılıyor ve kaldırılamaz.',
    'ERROR_DATE_MULTI_LANG' => '<b>[date]</b> simgesi kullanılıyorsa tüm dil değerlerinde kullanılmalıdır.',
    'ERROR_COMMA_IN_NAME' => 'Bir stok <b>Etiket Adı</b> virgül (,) içeremez &mdash; lütfen tekrar girin.',
    'ERROR_NAME_TOO_LONG' => 'Stok etiketi &mdash; <b>%s</b> &mdash; çok fazla karakter içeriyor; lütfen tekrar girin.',
];
return $define;
