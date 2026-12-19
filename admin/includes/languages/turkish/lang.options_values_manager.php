<?php
/**
 * @copyright Copyright 2003-2024 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: DrByte 2024 May 27 Modified in v2.1.0-alpha1 $
*/

$define = [
    'HEADING_TITLE_ATRIB' => 'Ürün Nitelikleri',
    'TABLE_HEADING_DOWNLOAD' => 'İndirilebilir ürünler:',
    'TABLE_TEXT_FILENAME' => 'Dosya adı:',
    'TABLE_TEXT_MAX_DAYS' => 'Geçerlilik günü:',
    'TABLE_TEXT_MAX_COUNT' => 'Azami indirme sayısı:',
    'TEXT_WARNING_OF_DELETE' => '<span class="alert">Bu seçeneğe bağlı ürünler ve değerler var, silinmesi güvenli değil.<br>NOT: Bu Seçenek Değeriyle ilişkili İndirme dosyaları sunucudan kaldırılmaz.</span>',
    'TEXT_OK_TO_DELETE' => 'Bu seçeneğe bağlı ürün ve değer yok - silmek güvenli.',
    'ATTRIBUTE_POSSIBLE_OPTIONS_VALUE_WARNING_DUPLICATE_SPECIFIC' =>  'Olası Kopya Seçenek Değeri Eklendi: "<b>%1$s</b>" %2$s, seçenek adı "%3$s" için (değer id: %4$s)',
    'TEXT_DOWNLOADS_DISABLED' => 'NOT: İndirmeler devre dışı',
    'TABLE_TEXT_MAX_DAYS_SHORT' => 'Gün:',
    'TABLE_TEXT_MAX_COUNT_SHORT' => 'Azami:',
    'TEXT_SORT' => ' Sıra: ',
    'TEXT_OPTION_VALUE_COMMENTS' => 'Notlar: ',
    'TEXT_OPTION_VALUE_SIZE' => 'Görüntüleme Boyutu: ',
    'TEXT_OPTION_VALUE_MAX' => 'Azami uzunluk: ',
    'TEXT_ATTRIBUTES_IMAGE' => 'Özellik Resim Örneği:',
    'TEXT_ATTRIBUTES_IMAGE_DIR' => 'Özellik Resim Dizini:',
    'TEXT_ATTRIBUTES_FLAGS' => 'Nitelik<br>İşaretleri:',
    'TEXT_ATTRIBUTES_DISPLAY_ONLY' => 'Yalnızca<br>Görüntüleme Amaçlı:',
    'TEXT_ATTRIBUTES_IS_FREE' => 'Ürün Ücretsizken<br>Özellik Ücretsiz:',
    'TEXT_ATTRIBUTES_DEFAULT' => 'Seçili Olarak İşaretlenecek<br>Varsayılan Nitelik:',
    'TEXT_ATTRIBUTE_IS_DISCOUNTED' => 'Ürünün Kullandığı<br>İndirimlerin Aynısını Uygula:',
    'TEXT_PRODUCT_OPTIONS_INFO' => 'Ek ayarlar için Ürün Seçeneklerini düzenleyin',
    'TEXT_OPTION_VALUE_COPY_ALL' => '<strong>Seçenek Adı ve Değeri şu olan TÜM Ürünlere kopyala ...</strong>',
    'TEXT_INFO_OPTION_VALUE_COPY_ALL' => 'Bir veya daha fazla üründe mevcut olan bir Seçenek Adı ve Değeri seçin; bu Seçenek Adı ve Değerine sahip tüm ürünlere başka bir Seçenek Adı ve Değeri kopyalanacaktır',
    'TEXT_SELECT_OPTION_FROM' => 'Eşleşecek Seçenek Adı:',
    'TEXT_SELECT_OPTION_VALUES_FROM' => 'Eşleşecek Seçenek Değeri:',
    'TEXT_SELECT_OPTION_TO' => 'Eklenecek Seçenek Adı:',
    'TEXT_SELECT_OPTION_VALUES_TO' => 'Eklenecek Seçenek Değeri:',
    'TEXT_SELECT_OPTION_VALUES_TO_CATEGORIES_ID' => 'TÜM Ürünler için boş bırakın veya<br>güncellenecek Ürünler için bir Kategori ID girin',
    'TEXT_OPTION_VALUE_COPY_OPTIONS_TO' => '<strong>Seçenek Adını/Değerini mevcut Seçenek Adına sahip Ürünlere kopyala ...</strong>',
    'TEXT_INFO_OPTION_VALUE_COPY_OPTIONS_TO' => 'Bir veya daha fazla üründe mevcut olan bir Seçenek Adı ve Değeri seçin; bu, seçili Seçenek Adına sahip tüm ürünlere veya yalnızca seçili kategorideki ürünlere eklenecektir.
                                                   <br><strong>Örnek:</strong> Seçenek Adı: Boyut olan tüm Ürünlere Seçenek Adı: Renk, Seçenek Değeri: Kırmızı ekle
                                                   <br><strong>Örnek:</strong> Seçenek Adı: Boyut olan tüm Ürünlere, Ürün ID: 34 varsayılan değerleriyle Seçenek Adı: Renk, Seçenek Değeri: Yeşil ekle
                                                   <br><strong>Örnek:</strong> Kategori ID: 65 içinde Seçenek Adı: Boyut olan tüm Ürünlere, Ürün ID: 34 varsayılan değerleriyle Seçenek Adı: Renk, Seçenek Değeri: Yeşil ekle
        ',
    'TEXT_SELECT_OPTION_TO_ADD_TO' => 'Eklenecek hedef Seçenek Adı:',
    'TEXT_SELECT_OPTION_FROM_ADD' => 'Eklenecek Seçenek Adı:',
    'TEXT_SELECT_OPTION_VALUES_FROM_ADD' => 'Eklenecek Seçenek Değeri:',
    'TEXT_SELECT_OPTION_FROM_PRODUCTS_ID' => 'Yeni Nitelik Değerleri için varsayılan Ürün ID# veya varsayılan değer olmaması için boş bırakın:',
    'TEXT_INFO_FROM' => ' kaynak: ',
    'TEXT_INFO_TO' => ' hedef: ',
    'ERROR_OPTION_VALUES_COPIED' => 'Hata: Yinelenen Seçenek Adı ve Seçenek Değeri',
    'ERROR_OPTION_VALUES_COPIED_MISMATCH' => 'Hata: Uyuşmayan Seçenek Adı ve Seçenek Değeri seçildi',
    'ERROR_OPTION_VALUES_NONE' => 'Hata: Kopyalanacak bir şey bulunamadı',
    'SUCCESS_OPTION_VALUES_COPIED' => 'Kopyalama başarılı! ',
    'ERROR_OPTION_VALUES_COPIED_MISMATCH_PRODUCTS_ID' => 'Hata: Şu Ürün ID# için Seçenek Adı/Değeri eksik: ',
    'TEXT_OPTION_VALUE_DELETE_ALL' => '<strong>Seçenek Adı ve Değeri şu olan TÜM Ürünlerden Eşleşen Niteliği Sil ...</strong>',
    'TEXT_INFO_OPTION_VALUE_DELETE_ALL' => 'TÜM Ürünlerden veya bir Kategorideki TÜM Ürünlerden silmek istediğiniz, bir veya daha fazla üründe mevcut olan bir Seçenek Adı ve Değeri seçin',
    'TEXT_SELECT_DELETE_OPTION_FROM' => 'Eşleşecek Seçenek Adı:',
    'TEXT_SELECT_DELETE_OPTION_VALUES_FROM' => 'Eşleşecek Seçenek Değeri:',
    'ERROR_OPTION_VALUES_DELETE_MISMATCH' => 'Hata: Uyuşmayan Seçenek Adı ve Seçenek Değeri seçildi',
    'SUCCESS_OPTION_VALUES_DELETE' => 'Başarılı: Silinen: ',
    'LABEL_FILTER' => 'Değerleri filtrelemek için Seçenek Adı seçin',
    'TEXT_DISPLAY_NUMBER_OF_OPTION_VALUES' => '<b>%1$d</b> - <b>%2$d</b> arası gösteriliyor (toplam <b>%3$d</b> Seçenek Değeri)',
    'TEXT_SHOW_ALL' => 'Tümünü Göster',
];

return $define;
