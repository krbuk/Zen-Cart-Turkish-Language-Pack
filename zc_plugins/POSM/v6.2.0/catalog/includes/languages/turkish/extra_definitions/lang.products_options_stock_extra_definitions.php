<?php
// -----
// Part of the "Product Options Stock Manager" plugin by Cindy Merkin (cindy@vinosdefrutastropicales.com)
// Copyright (c) 2014-2024 Vinos de Frutas Tropicales
//
// Last updated: POSM 5.0.0
//
$products_options_stock_in_stock = 'Stokta';
$define = [
    'PRODUCTS_OPTIONS_STOCK_WRAPPER' => '<div class="stock-wrapper">%s</div>',
    'PRODUCTS_OPTIONS_STOCK_STOCK_HTML' => '<div class="stock-msg %1$s">%2$s</div>',
    'PRODUCTS_OPTIONS_STOCK_STOCK_TEXT' => ' [%s]',
    'PRODUCTS_OPTIONS_STOCK_IN_STOCK' => $products_options_stock_in_stock,
        'PRODUCTS_OPTIONS_STOCK_IN_STOCK_QTY' => '%u ' . $products_options_stock_in_stock,  //-The %u (required) is the place-holder for the in-stock quantity
    'PRODUCTS_OPTIONS_STOCK_NOT_IN_STOCK' => 'Tedarik Ediliyor',
        'PRODUCTS_OPTIONS_STOCK_MIXED' => '%u %s, %u %s',

    // -----
    // If your store has products with multiple options and you've enabled the 'Dependent Attributes: Insert "Please Choose"?' setting,
    // the following constants are used.
    //
    // The "First Choose" text is applied to the first option (if it's a drop-down) and the "Next Choose" text is
    // applied to all subsequent options.
    //
    'PRODUCTS_OPTIONS_STOCK_PLEASE_CHOOSE' => 'Önce Seçin &hellip;',
    'PRODUCTS_OPTIONS_STOCK_PLEASE_CHOOSE_NEXT' => 'Sonra Seçin &hellip;',

    'PRODUCTS_OPTIONS_STOCK_RADIO_BUTTON_CHOOSE' => ' (seçenekleri görmek için önceki tüm seçenekleri seçin)',

    'POS_EMAIL_TEXT_SUBJECT_LOWSTOCK' => "Uyarı: Ürün Seçeneklerinde Stok Azaldı",
    'POS_SEND_EXTRA_LOW_STOCK_EMAIL_TITLE' => "Stoğu Azalan Ürün Seçenekleri Raporu: ",

    // -- %1$ ... product's ID
    // -- %2$ ... product's model
    // -- %3$ ... product's name
    // -- %4$ ... product's stock attributes list
    // -- %5$ ... remaining quantity
    'POS_LOW_STOCK_EMAIL_CONTENTS' => "Stoğu Azalan Ürün Seçenekleri Raporu:\n\nID# %1\$u\t\t%2\$s\n%3\$s (%4\$s)\nKalan Adet: %5\$u\n",

    'ERROR_LIMITED_STOCK_CART_REDUCTION' => 'Stok sınırlamaları nedeniyle sepetinizdeki <b>%s</b> miktarı %u olarak ayarlandı.',

    'ERROR_INVALID_VARIABLES' => 'Geçersiz veri alındı, lütfen mağaza sahibiyle iletişime geçin [msgCode: %u]',

    'JS_ERROR_NO_SELECTION' => 'Lütfen seçin: ',  //-appended with the name of the option that needs a selection by jscript_posm_dependencies.php

    // -----
    // This message is issued if an add-to-cart action includes a POSM-managed product ... but the requested option-combination isn't configured.
    //
    'POSM_ERROR_INVALID_VARIANT' => 'Seçtiğiniz seçenek kombinasyonları mevcut değil; lütfen seçimlerinizi güncelleyip tekrar deneyin.',
];
return $define;
