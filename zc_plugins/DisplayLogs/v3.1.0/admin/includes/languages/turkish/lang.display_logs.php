<?php
/**
 * @copyright Copyright 2003-2023 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: Steve 2023 Jan 16 New in v1.5.8a $
 */


$define = [
    'HEADING_TITLE' => 'Hata Ayıklama Günlük Dosyalarını Göster',
    'TABLE_HEADING_FILENAME' => 'Dosya Adı',
    'TABLE_HEADING_MODIFIED' => 'Tarih',
    'TABLE_HEADING_FILESIZE' => 'Boyut (b)',
    'TABLE_HEADING_DELETE' => 'Seçili',
    'TABLE_HEADING_ACTION' => 'İşlem',
    'BUTTON_INVERT_SELECTED' => 'Seçimi Tersine Çevir',
    'BUTTON_DELETE_SELECTED' => 'Seçilenleri Sil',
    'DELETE_SELECTED_ALT' => 'Seçili tüm dosyaları sil',
    'BUTTON_DELETE_ALL' => 'Tümünü Sil',
    'DELETE_ALL_ALT' => 'Mevcut görünümdeki tüm dosyaları sil',
    'ICON_INFO_VIEW' => 'Bu dosyanın içeriğini görüntüle',
    'DISPLAY_DEBUG_LOGS_ONLY' => 'Yalnızca hata ayıklama günlükleri gösterilsin mi?',
    'TEXT_HEADING_INFO' => 'Dosya İçeriği',
    'TEXT_MOST_RECENT' => 'en yeni',
    'TEXT_OLDEST' => 'en eski',
    'TEXT_SMALLEST' => 'en küçük',
    'TEXT_LARGEST' => 'en büyük',
    'TEXT_INSTRUCTIONS' => '<p>Dosyalar <em>Asc</em> veya <em>Desc</em> sütun bağlantılarına tıklanarak artan veya azalan sırada sıralanabilir.</p> <p>İlgili dosyanın içeriğini görmek için bir %7$s simgesine tıklayın. Seçili dosyanın yalnızca ilk %1$u baytı okunur/gösterilir; bir dosya &quot;çok büyükse&quot; <em>Dosya Boyutu</em> <span class="bigfile">bu şekilde</span> vurgulanır.</p><ul><li><strong>Tümünü Sil</strong> şu anda gösterilen tüm dosyaları siler.</li><li><strong>Seçilenleri Sil</strong> yalnızca kutusu işaretli dosyaları siler.</li><li><strong>Seçimi Tersine Çevir</strong> işaretli dosyaları işaretsiz yapar, işaretsizleri de işaretli. Örneğin bir dosya hariç hepsini silmek istiyorsanız, saklanacak dosyayı işaretleyin, ardından "Seçimi Tersine Çevir" ve son olarak "Seçilenleri Sil" düğmesine tıklayın.</li></ul><p>Şu anda şu öneklere sahip %4$u günlük dosyasının %2$s %3$u tanesi görüntüleniyor:<br><code>%5$s</code><br>ve (isteğe bağlı) kullanıcı tanımlı öneklerin hiçbiriyle eşleşmeyenler: <code>%6$s</code>.</p>',
    'JS_MESSAGE_DELETE_ALL_CONFIRM' => 'Bu \'+n+\' dosyayı silmek istediğinizden emin misiniz?',
    'JS_MESSAGE_DELETE_SELECTED_CONFIRM' => 'Seçili \'+selected+\' dosyayı silmek istediğinizden emin misiniz?',
    'WARNING_NOT_SECURE' => '<span class="errorText">NOT: SSL etkin değil. Bu sayfadan görüntülediğiniz dosya içerikleri şifrelenmeyecek ve bir güvenlik riski oluşturabilir.</span>',
    'WARNING_NO_FILES_SELECTED' => 'Silmek için hiçbir dosya seçilmedi!',
    'WARNING_SOME_FILES_DELETED' => 'Uyarı: %u günlük dosyasından yalnızca %u tanesi silindi; izinleri kontrol edin.',
    'SUCCESS_FILES_DELETED' => '%u günlük dosyası silindi.',
];

return $define;
