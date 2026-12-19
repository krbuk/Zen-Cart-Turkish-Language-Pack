<?php
// -----
// Part of the "Product Options Stock Manager" plugin by Cindy Merkin (cindy@vinosdefrutastropicales.com)
// Copyright (c) 2015-2024 Vinos de Frutas Tropicales
//
// Last updated:  POSM v5.0.0
//
$define = [
    'HEADING_TITLE' => 'Ürün Seçenekleri Stok Yöneticisi &mdash; Tümünü Görüntüle',

    'TEXT_LAST_UPDATED' => 'Son Güncelleme: ',

    'TEXT_POS_INSTRUCTIONS' => "Varsayılan olarak bu araç <b>yalnızca</b> miktarı <em>Seçenek Stoğu: Yeniden Sipariş Seviyesi</em> değerine (şu an " . zen_config('POSM_STOCK_REORDER_LEVEL') . ") eşit veya ondan az olan seçenek kombinasyonlarına (varyantlara) sahip ürünleri gösterir. <a href=\"" . zen_href_link (FILENAME_PRODUCTS_OPTIONS_STOCK) . "\">Ürün Seçenekleri Stok Yöneticisi</a> tarafından yönetilen <b>tüm</b> ürünleri görmek için aşağıdaki kutuyu işaretleyip <samp>Git</samp> düğmesine basın.<br><br><b>Varyant Adı</b> sütunu şu biçimdedir: <span class=\"option-name\">Seçenek Adı</span>: <span class=\"value-name\">Seçenek Değeri Adı</span>[,...]. Stoğu azalan varyantlar <span class=\"out-of-stock\">bu şekilde</span> vurgulanır.<br><br><em>POSM</em> yinelenen model ayarını yinelemeleri bildirecek şekilde yapılandırdıysanız, <span style=\"color: red; \">kırmızı çerçeveli</span> her <b>Varyant Modeli</b> kaydı, bir ürün tanımında veya başka bir <em>POSM</em> seçenek kombinasyonunda yinelenmiş demektir. Ek bilgi için <a href=\"" . zen_href_link (FILENAME_POSM_FIND_DUPLICATE_MODELNUMS) . "\"><em>Araçlar :: POSM: Yinelenen Modelleri Bul</em></a> sayfasına bakın.<br><br>",
    'TEXT_POS_INSTRUCTIONS2' => "Birden fazla ürünün miktarını değiştirip tüm değişiklikleri uygulamak için &quot;Güncelle&quot; düğmesine tıklayabilir veya o ürünün Seçenek Stoğunu yönetmek için <b>Ürün Adı</b> bağlantısına tıklayabilirsiniz.",

    'POSM_TEXT_PRODUCT_NAME' => 'Ürün Adı',
    'POSM_TEXT_VARIANT_MODEL' => 'Varyant Modeli',
    'POSM_TEXT_OPTIONS_LIST' => 'Varyant Adı',
    'TEXT_POS_STOCK_QUANTITY' => 'Miktar',

    'BUTTON_GO' => 'Git',

    'TEXT_UPDATE_ALT' => 'Değiştirilen tüm değerleri güncellemek için buraya tıklayın.',

    'TEXT_CHECK_TO_VIEW_ALL' => 'Yönetilen <em>tüm</em> varyantlar görüntülensin mi?',

    'POSM_VIEW_ALL_UPDATED' => 'Seçtiğiniz güncellemeler başarıyla işlendi.',

    'POSM_VIEW_ALL_NO_PRODUCTS_TO_LIST' => 'Görüntülenecek yönetilen ürün yok.',
    'POSM_TEXT_DISPLAY_NUMBER_OF_PRODUCTS' => '<b>%u</b> - <b>%u</b> arası gösteriliyor (toplam <b>%u</b> ürün)',

    'ERROR_MISSING_INPUTS' => 'Güncelleme isteği işlenemedi. Sitenizin PHP yapılandırmasındaki <code>post_max_size</code> (şu an %1$s) ve/veya <code>max_input_size</code> (şu an %2$s) değerlerini artırmanız gerekiyor.',
];
return $define;
