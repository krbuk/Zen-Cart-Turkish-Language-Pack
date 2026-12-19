<?php
// -----
// Part of the "Product Options Stock Manager" plugin by Cindy Merkin (cindy@vinosdefrutastropicales.com)
// Copyright (c) 2014-2024 Vinos de Frutas Tropicales
//
$define = [
    'HEADING_TITLE' => 'Ürün Seçenekleri Stoğu: Niteliğe Göre Stok Dönüştürme',

    'TEXT_INSTRUCTIONS' => 'Mevcut <em>Niteliğe Göre Stok (SBA)</em> veritabanı tablolarınızı ilgili <em>Ürün Seçenekleri Stoğu (POSM)</em> veritabanı tablolarına dönüştürmek için bu aracı kullanın. <em>POSM</em> tüm seçenek kombinasyonlarının belirtilmesini gerektirdiğinden bazı <em>SBA</em> kombinasyonlarınız &quot;dönüştürülemeyebilir&quot;. Aşağıdaki görünüme bakın; durum sütununda eksik seçenekler veya bilinmeyen ürün görünüyorsa o <em>SBA</em> kaydı dönüştürülmez!<br /><br /><strong>Not:</strong> &quot;Gönder&quot; düğmesine tıklamak POSM yapılandırmanızdaki mevcut tüm kayıtları kaldırır!',

    'ERROR_NO_SBA_TABLE' => 'Dönüştürme mümkün değil &mdash; <em>products_with_attributes_stock</em> veritabanı tablosu eksik.',

    'TEXT_FORM_INSTRUCTIONS' => 'Aşağıdaki bilgileri inceleyin, ardından <em>SBA</em> kayıtlarını <em>POSM</em> karşılıklarına dönüştürmek için <em>Gönder</em> düğmesine tıklayın.',
    'BUTTON_ALT_TEXT' => 'Tabloları dönüştürmek için buraya tıklayın',

    'TEXT_MISSING_OPTIONS' => '<span class="missing">&cross; Eksik seçenekler (%s)</span>',
    'TEXT_UNSUPPORTED_OPTION_TYPE' => '<span class="missing">&cross; Seçenek ID (%1$u) desteklenmeyen bir seçenek türü (%2$u) kullanıyor</span>',
    'TEXT_MISSING_PRODUCT' => '<span class="missing">&cross; Ürün mevcut değil</span>',
    'TEXT_OK' => '<span class="ok">&check;</span>',

    'TABLE_HEADING_STOCK_ID' => 'Stok ID',
    'TABLE_HEADING_QUANTITY' => 'Miktar',
    'TABLE_HEADING_MODEL' => 'Model',
    'TABLE_HEADING_STATUS' => 'Durum',

    'MESSAGE_CONVERTED_OK' => '<em>Niteliğe Göre Stok</em> kayıtlarınız <em>Ürün Seçenekleri Stoğu</em> karşılıklarına başarıyla dönüştürüldü.',
    'MESSAGE_CONVERTED_MISSING' => 'Aşağıdaki bilgileri inceleyin, bazı <em>Niteliğe Göre Stok</em> kayıtlarınız dönüştürülemedi.',

    'JS_MESSAGE_ARE_YOU_SURE' => 'Bu işlem POSM tablolarınızı yalnızca SBA kaynaklı dönüştürülmüş bilgileri içerecek şekilde sıfırlayacak. Devam etmek istediğinizden emin misiniz?',
];
return $define;
