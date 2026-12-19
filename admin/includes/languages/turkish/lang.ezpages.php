<?php
/**
 * @copyright Copyright 2003-2024 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: DrByte 2024 Aug 28 Modified in v2.1.0-alpha2 $
*/

$define = [
    'HEADING_TITLE' => 'EZ-Sayfalar',
    'TABLE_HEADING_PAGES' => 'Sayfa Başlığı',
    'TABLE_HEADING_VSORT_ORDER' => 'Yan Kutu Sıralaması',
    'TABLE_HEADING_HSORT_ORDER' => 'Alt Bilgi Sıralaması',
    'TEXT_PAGES_TITLE' => 'Sayfa Başlığı:',
    'TEXT_PAGES_HTML_TEXT' => 'HTML İçeriği:',
    'TEXT_PAGES_STATUS_CHANGE' => 'Durum Değişikliği: %s',
    'TEXT_INFO_DELETE_INTRO' => 'Bu sayfayı silmek istediğinizden emin misiniz?',
    'SUCCESS_PAGE_INSERTED' => 'Başarılı: Sayfa eklendi.',
    'SUCCESS_PAGE_UPDATED' => 'Başarılı: Sayfa güncellendi.',
    'SUCCESS_PAGE_REMOVED' => 'Başarılı: Sayfa kaldırıldı.',
    'SUCCESS_PAGE_STATUS_UPDATED' => 'Başarılı: Sayfanın durumu güncellendi.',
    'ERROR_PAGE_TITLE_REQUIRED' => 'Hata: Sayfa başlığı gerekli.',
    'ERROR_UNKNOWN_STATUS_FLAG' => 'Hata: Bilinmeyen durum işareti.',
    'ERROR_MULTIPLE_HTML_URL' => 'Hata: Bağlantı başına yalnızca bir ayar tanımlanabilirken birden fazla ayar tanımladınız ...<br>Yalnızca birini tanımlayın: HTML İçeriği -veya- Dahili Bağlantı URL -veya- Harici Bağlantı URL',
    'TABLE_HEADING_STATUS_HEADER' => 'Üst Bilgi:',
    'TABLE_HEADING_STATUS_SIDEBOX' => 'Yan Kutu:',
    'TABLE_HEADING_STATUS_FOOTER' => 'Alt Bilgi:',
    'TABLE_HEADING_STATUS_MOBILE' => 'Mobil:',
    'TABLE_HEADING_STATUS_TOC' => 'İçindekiler:',
    'TABLE_HEADING_CHAPTER' => 'Bölüm:',
    'TABLE_HEADING_VISIBLE' => 'Görünür:',
    'TABLE_HEADING_MOBILE_EXPLANATION' => 'Mobil menüde bağlantı olarak gösterilsin mi? Mobil için etkin bağlantılar sıralamaya ve başlığa göre sıralanır.',
    'TABLE_HEADING_PAGE_OPEN_NEW_WINDOW' => 'Yeni Pencerede Aç:',
    'TABLE_HEADING_PAGE_IS_VISIBLE' => 'Sayfa Görünür:',
    'TABLE_HEADING_PAGE_IS_VISIBLE_EXPLANATION' => ' Sayfa, üst bilgi, alt bilgi veya yan kutuda bağlantısı olmasa bile erişilebilir<br>
(Ancak Görünür, Üst Bilgi, Alt Bilgi ve Yan Kutu ayarlarının tümü KAPALI ise sayfayı görmeye çalışan ziyaretçiler Sayfa Bulunamadı yanıtı alır.)',
    'TEXT_DISPLAY_NUMBER_OF_PAGES' => '<b>%1$d</b> - <b>%2$d</b> arası gösteriliyor (toplam <b>%3$d</b> sayfa)',
    'IMAGE_NEW_PAGE' => 'Yeni Sayfa',
    'TEXT_INFO_PAGES_ID' => 'ID: ',
    'TEXT_INFO_PAGES_ID_SELECT' => 'Bir sayfa seçin ...',
    'TEXT_HEADER_SORT_ORDER' => 'Sıra:',
    'TEXT_SIDEBOX_SORT_ORDER' => 'Sıra:',
    'TEXT_FOOTER_SORT_ORDER' => 'Sıra:',
    'TEXT_MOBILE_SORT_ORDER' => 'Sıra:',
    'TEXT_TOC_SORT_ORDER' => 'Sıra:',
    'TEXT_CHAPTER' => 'Önceki/Sonraki Bölüm:',
    'TABLE_HEADING_CHAPTER_PREV_NEXT' => 'Bölüm:&nbsp;<br>',
    'TEXT_HEADER_SORT_ORDER_EXPLAIN' => 'Üst Bilgi Sıralaması, üst bilgi için tek satırda sayfalar oluşturulurken kullanılır; bu sayfanın satır tipi listede yer alması için sıralama sıfırdan büyük olmalıdır',
    'TEXT_SIDEBOX_ORDER_EXPLAIN' => 'Yan Kutu Sıralaması, sayfalar dikey bağlantılar halinde listelenirken kullanılır; dikey listede yer alması için sıralama sıfırdan büyük olmalıdır, aksi halde özel amaçlı HTML metni olarak değerlendirilir',
    'TEXT_FOOTER_ORDER_EXPLAIN' => 'Alt Bilgi Sıralaması, alt bilgi için tek satırda sayfalar oluşturulurken kullanılır; bu sayfanın satır tipi listede yer alması için sıralama sıfırdan büyük olmalıdır',
    'TEXT_TOC_SORT_ORDER_EXPLAIN' => 'İçindekiler (TOC) Sıralaması, ihtiyaca göre tek satır (üst bilgi/alt bilgi vb.) veya dikey olarak özelleştirilen sayfalar oluşturulurken kullanılır; bu sayfanın listede yer alması için sıralama sıfırdan büyük olmalıdır',
    'TEXT_CHAPTER_EXPLAIN' => 'Bölümler, Önceki/Sonraki gösterimi için İçindekiler (TOC) Sıralamasıyla birlikte kullanılır. İçindekilerdeki bağlantılar bu bölüm numarasıyla eşleşen sayfalardan oluşur ve İçindekiler Sıralamasına göre gösterilir',
    'TEXT_ALT_URL' => 'Dahili Bağlantı URL:',
    'TEXT_ALT_URL_EXPLAIN' => 'Belirtilirse sayfa içeriği yok sayılır ve bağlantı için bu DAHİLİ alternatif URL kullanılır<br>Yorumlar için örnek: index.php?main_page=reviews<br>Hesabım için örnek: index.php?main_page=account',
    'TEXT_ALT_URL_EXTERNAL' => 'Harici Bağlantı URL:',
    'TEXT_ALT_URL_EXTERNAL_EXPLAIN' => 'Belirtilirse sayfa içeriği yok sayılır ve bağlantı için bu HARİCİ alternatif URL kullanılır<br>Harici bağlantı örneği: https://www.zen-cart.com',
    'TEXT_SORT_CHAPTER_TOC_TITLE_INFO' => 'Görüntüleme Sırası: ',
    'TEXT_SORT_CHAPTER_TOC_TITLE' => 'Bölüm/İçindekiler',
    'TEXT_SORT_HEADER_TITLE' => 'Üst Bilgi',
    'TEXT_SORT_SIDEBOX_TITLE' => 'Yan Kutu',
    'TEXT_SORT_FOOTER_TITLE' => 'Alt Bilgi',
    'TEXT_SORT_MOBILE_TITLE' => 'Mobil',
    'TEXT_SORT_PAGE_TITLE' => 'Sayfa Başlığı',
    'TEXT_SORT_PAGE_ID_TITLE' => 'Sayfa ID, Başlık',
    'TEXT_PAGE_TITLE' => 'Başlık:',
    'TEXT_WARNING_MULTIPLE_SETTINGS' => 'UYARI: Birden Fazla Bağlantı Tanımı',
];

return $define;
