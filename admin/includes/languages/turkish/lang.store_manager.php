<?php
/**
 * @copyright Copyright 2003-2022 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: Scott C Wilson 2022 Jan 11 New in v1.5.8-alpha $
*/

$define = [
    'HEADING_TITLE' => 'Mağaza Yöneticisi',
    'SUCCESS_PRODUCT_UPDATE_SORT_ALL' => 'Özellik Sıralaması <strong>başarıyla</strong> güncellendi',
    'SUCCESS_PRODUCT_UPDATE_PRODUCTS_PRICE_SORTER' => 'Ürün Fiyat Sıralama Değerleri <strong>başarıyla</strong> güncellendi',
    'SUCCESS_PRODUCT_UPDATE_PRODUCTS_VIEWED' => 'Tüm Ürün Görüntüleme geçmişi <strong>temizlendi</strong>.',
    'SUCCESS_PRODUCT_UPDATE_PRODUCTS_ORDERED' => 'Sipariş Edilen Ürün sayıları <strong>başarıyla</strong> 0\'a sıfırlandı',
    'SUCCESS_UPDATE_ALL_MASTER_CATEGORIES_ID' => 'Bağlantılı Ürünlerin tüm Ana Kategorileri <strong>başarıyla</strong> sıfırlandı',
    'SUCCESS_UPDATE_COUNTER' => 'Sayaç <strong>başarıyla</strong> şu değere güncellendi: ',
    'ERROR_CONFIGURATION_KEY_NOT_FOUND' => '<strong>Hata:</strong> Eşleşen Yapılandırma Anahtarı bulunamadı ...',
    'ERROR_CONFIGURATION_KEY_NOT_ENTERED' => '<strong>Hata:</strong> Aranacak Yapılandırma Anahtarı veya Metin girilmedi ... Arama sonlandırıldı',
    'TEXT_INFO_COUNTER_UPDATE' => '<strong>Ziyaret Sayacını Güncelle</strong><br>yeni değer: ',
    'TEXT_INFO_PRODUCTS_PRICE_SORTER_UPDATE' => '<strong>TÜM Ürün Fiyat Sıralayıcılarını Güncelle</strong><br>gösterilen fiyatlara göre sıralama yapabilmek için: ',
    'TEXT_INFO_PRODUCTS_VIEWED_UPDATE' => '<strong>TÜM Ürün Görüntüleme Geçmişini Sıfırla</strong><br>Tüm Ürün Görüntüleme kayıtlarını temizle: ',
    'TEXT_INFO_PRODUCTS_ORDERED_UPDATE' => '<strong>TÜM Sipariş Edilen Ürünleri Sıfırla</strong><br>Sipariş Edilen Ürün Sayılarını 0\'a sıfırla: ',
    'TEXT_INFO_MASTER_CATEGORIES_ID_UPDATE' => '<strong>TÜM Ürün Ana Kategori Numaralarını Sıfırla</strong><br>Bağlantılı Ürünler ve Fiyatlandırma için kullanılır: ',
    'TEXT_NEW_ORDERS_ID' => 'Yeni Sipariş No',
    'TEXT_INFO_SET_NEXT_ORDER_NUMBER' => '<strong>Sonraki sipariş numarasını ayarla</strong><br>NOT: %u değerinden büyük olmalıdır.',
    'TEXT_MSG_NEXT_ORDER' => 'Sonraki sipariş numarası %s olarak ayarlandı',
    'TEXT_MSG_NEXT_ORDER_MAX' => 'Mevcut sipariş verileri nedeniyle sonraki sipariş numarası şu anda: %s',
    'TEXT_MSG_NEXT_ORDER_TOO_LARGE' => 'Veritabanı sınırlamaları nedeniyle sonraki sipariş numarasını 2000000000\'dan yüksek ayarlayamazsınız. Lütfen daha düşük bir değer seçin.',
    'TEXT_INFO_DATABASE_OPTIMIZE' => 'Silinen kayıtlardan kalan boş alanı temizlemek için <strong>Veritabanını Optimize Et</strong>.<br>Yoğun bir veritabanında isteğe bağlı olarak aylık veya haftalık çalıştırılabilir.<br>(En iyisi yoğun olmayan saatlerde çalıştırmaktır.)',
    'TEXT_INFO_OPTIMIZING_DATABASE_TABLES' => 'Veritabanı tablo optimizasyonu devam ediyor. Bu birkaç dakika sürebilir. Lütfen bekleyin. Bittiğinde önceki menü yeniden görünecek ... ',
    'SUCCESS_DB_OPTIMIZE' => 'Veritabanı Optimizasyonu - İşlenen Tablolar: ',
    'TEXT_INFO_PURGE_DEBUG_LOG_FILES' => '<strong>Hata Ayıklama Günlük Dosyalarını Temizle</strong><br><strong>DİKKAT: </strong>Zen Cart hata ayıklama amacıyla PHP hata mesajlarını kaydeder ve birçok ödeme modülü iletişim sorunlarını teşhis etmek için hata ayıklama verilerini kaydedecek şekilde ayarlanabilir. <br>Bu temizleme seçeneğine tıklamak, /logs/ klasöründeki PHP hataları ve ödeme modülleriyle ilgili *TÜM* hata ayıklama günlüklerini *kalıcı olarak* siler.',
    'SUCCESS_CLEAN_DEBUG_FILES' => 'Hata Ayıklama Günlük Dosyaları Temizlendi',
];

return $define;
