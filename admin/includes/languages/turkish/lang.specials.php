<?php
/**
 * @copyright Copyright 2003-2024 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: lat9 2023 Dec 08 Modified in v2.0.0-alpha1 $
*/

$define = [
    'HEADING_TITLE' => 'İndirimli Ürünler',
    'TEXT_ADD_SPECIAL_SELECT' => 'Seçimle İndirim Ekle',
    'TEXT_ADD_SPECIAL_PID' => 'Ürün ID ile İndirim Ekle',
    'TEXT_SEARCH_SPECIALS' => 'Mevcut İndirimlerde Ara',
    'TEXT_SPECIAL_ACTIVE' => 'Özel Fiyat Aktif',
    'TEXT_SPECIAL_INACTIVE' => 'Özel Fiyat Pasif',
    'TEXT_SPECIAL_STATUS_BY_DATE' => 'Durum tarihlere göre ayarlanır',
    'TEXT_SPECIALS_PRODUCT' => 'Ürün:',
    'TEXT_SPECIALS_SPECIAL_PRICE' => 'Özel Fiyat:',
    'TEXT_SPECIALS_AVAILABLE_DATE' => 'İndirim Başlangıç Tarihi:',
    'TEXT_SPECIALS_EXPIRES_DATE' => 'İndirim Bitiş Tarihi:',
    'TEXT_INFO_NEW_PRICE' => 'Özel Fiyat:',
    'TEXT_INFO_ORIGINAL_PRICE' => 'Orijinal Fiyat:',
    'TEXT_INFO_DISPLAY_PRICE' => 'Şu An Gösterilen Fiyat:',
    'TEXT_INFO_STATUS_CHANGED' => 'Durum Değişikliği:',
    'TEXT_INFO_HEADING_DELETE_SPECIALS' => 'İndirimi Sil',
    'TEXT_INFO_DELETE_INTRO' => 'Bu ürünün Özel Fiyatını silmek istediğinizden emin misiniz?',
    'WARNING_SPECIALS_PRE_ADD_PID_EMPTY' => 'Uyarı: Ürün ID belirtilmedi.',
    'WARNING_SPECIALS_PRE_ADD_PID_DUPLICATE' => 'Uyarı: Ürün ID#%u zaten indirimde.',
    'WARNING_SPECIALS_PRE_ADD_PID_NO_EXIST' => 'Uyarı: Ürün ID#%u mevcut değil.',
    'WARNING_SPECIALS_PRE_ADD_PID_GIFT' => 'Uyarı: Ürün ID#%u bir ' . '%%TEXT_GV_NAME%%' . '.',
    'TEXT_INFO_HEADING_PRE_ADD_SPECIALS' => 'Ürün ID ile Özel Fiyat Ekle',
    'TEXT_INFO_PRE_ADD_INTRO' => 'Ürün ID ile Özel Fiyat ekleyebilirsiniz. Seçim sayfasının açılması çok uzun sürüyorsa veya açılır listeden ürün seçmek zorlaşıyorsa, bu yöntem çok sayıda ürünü olan mağazalar için uygun olabilir.',
    'TEXT_PRE_ADD_PRODUCTS_ID' => 'Ürün ID girin: ',
    'TEXT_SPECIALS_PRICE_NOTES_HEAD' => '<b>Notlar:</b>',
    'TEXT_SPECIALS_PRICE_NOTES_BODY' => '<li>Özel Fiyat bir fiyat (vergi hariç) olabilir. Ondalık ayracı "." (nokta) olmalıdır, örn: <b>49.99</b>. Hesaplanan indirim yüzdesi mağazada ürünün yeni fiyatının yanında gösterilir.</li><li>Özel Fiyat bir yüzde indirimi de olabilir, örn: <b>20%</b>.</li><li>Başlangıç/Bitiş tarihleri zorunlu değildir. Süresiz olması için bitiş tarihini boş bırakabilirsiniz.</li><li>Tarihler ayarlandığında Özel Fiyatın durumu buna göre otomatik olarak etkinleştirilir/devre dışı bırakılır.</li>',
    'ERROR_INVALID_ACTIVE_DATE' => '&quot;Başlangıç&quot; tarihi geçerli değil, lütfen tekrar girin.',
    'ERROR_INVALID_EXPIRES_DATE' => '&quot;Bitiş&quot; tarihi geçerli değil, lütfen tekrar girin.',
];

return $define;
