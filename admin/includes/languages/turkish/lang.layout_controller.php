<?php
/**
 * @copyright Copyright 2003-2024 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: lat9 2024 Aug 18 Modified in v2.1.0-alpha2 $
*/

$define = [
    'HEADING_TITLE' => 'Şu şablon için yan kutular düzenleniyor: ',
    'TEXT_CURRENTLY_VIEWING' => 'Şu an Görüntülenen: ',
    'TEXT_THIS_IS_PRIMARY_TEMPLATE' => ' (Ana)',
    'TABLE_HEADING_BOXES_PATH' => 'Kutu Yolu: ',
    'TEXT_WARNING_NEW_BOXES_FOUND' => 'UYARI: Yeni kutular bulundu: ',
    'TEXT_ORIGINAL_DEFAULTS' => '[Orijinal/Ana Zen Cart Varsayılanları]',
    'TEXT_CAUTION_EDITING_NOT_LIVE_TEMPLATE' => 'DİKKAT: Müşterilerin kullandığı ana şablon olmayan bir şablonun ayarlarını düzenliyorsunuz.',

    'TEXT_HEADING_MISSING_BOXES' => 'Eksik Kutular',
    'BUTTON_REMOVE_SELECTED' => 'Seçilenleri Kaldır',
    'TEXT_NO_BOXES_TO_REMOVE' => 'Kaldırılmak üzere eksik yan kutu seçilmedi.',
    'BUTTON_REMOVE_BOXES' => 'Kutuları Kaldır',
    'BUTTON_CLOSE' => 'Kapat',

    'TEXT_INFO_HEADING_DELETE_BOX' => 'Eksik Yan Kutuları Kaldır',
    'TEXT_INFO_DELETE_MISSING_LAYOUT_BOX_NOTE' => 'NOT: Bu işlem dosyaları silmez; kutuları doğru dizine ekleyerek istediğiniz zaman yeniden ekleyebilirsiniz.<br><br><strong>Kaldırılacak kutular: </strong> ',
    'SUCCESS_BOX_DELETED' => 'Şu kutular kaldırıldı: ',

    'TEXT_RESET_SETTINGS' => 'Ayarları Sıfırla',
    'TEXT_INFO_RESET_TEMPLATE_SORT_ORDER' => 'Kutu durum/sıralama ayarlarını sıfırla: ',
    'TEXT_INFO_RESET_TEMPLATE_SORT_ORDER_NOTE' => 'Bu işlem hiçbir kutuyu kaldırmaz. Yalnızca diğer şablondaki kutularla eşleşen kutuların durum/sıralamasını sıfırlar.',
    'TEXT_SETTINGS_COPY_FROM' => 'Durum/sıralama ayarlarını şuradan KOPYALA: ',
    'TEXT_SETTINGS_COPY_TO' => ' HEDEF: ',
    'SUCCESS_BOX_RESET' => '[%1$s] ayarları, [%2$s] şablonunun mevcut ayarlarına sıfırlandı.',
    'TEXT_ERROR_INVALID_RESET_SUBMISSION' => 'HATA: Geçersiz sıfırlama seçimi',

    'TEXT_INSTRUCTIONS' => 'Cihazınızda fare varsa, bir kutuyu sürükleyip bırakarak sütun konumunu veya etkin sütunlardaki sırasını değiştirebilirsiniz. Aksi halde bir kutunun konumunu veya sırasını değiştirmek için yukarı ve aşağı ok simgelerini kullanın. Etkin bir kutuyu hızlıca etkin olmayan grubuna taşımak için <i class="fa-solid fa-xmark"></i> simgesini kullanın.',
    'BUTTON_SHOW_NOTES' => 'Notları Göster',
    'BUTTON_HIDE_NOTES' => 'Notları Gizle',
    'TEXT_NOTES' => 'Notlar:',
    'TEXT_NOTE1_OPT' => 'Bu (%1$s) kutuların mağazada görüntülenmesi büyük ölçüde %2$s şablonuna <em>bağlıdır</em>. Ayrıntılar için şablon yazarına danışın!',
    'TEXT_NOTE1' => 'Bir kutuyu taşıdığınızda, tıklandığında yaptığınız tüm değişiklikleri kaydeden bir düğme görüntülenir.',
    'TEXT_NOTE2' => 'Kutu sıralamaları seçimlerinizi kaydettiğinizde hesaplanır, bunları girmeniz gerekmez.',
    'TEXT_NOTE3' => 'Tüm etkin olmayan kutular alfabetik sırayla görüntülenmeleri için aynı sıralamayla kaydedilir.',
    'TEXT_NOTE4' => 'Bir kutuyu etkin olmayan grubu içinde taşımak değişiklik sayılmaz!',
    'TEXT_NOTE5' => 'Değişiklik yaptıysanız ve bu araçtan ayrılırsanız tarayıcınız kaydedilmemiş değişiklikleriniz olduğunu bildirir.',

    'TEXT_COLUMN_DISABLED' => 'Sütun Genel Olarak Devre Dışı',
    'TEXT_DISABLED_MESSAGE' => 'Bu sütundaki değişiklikler kaydedilir ancak mağazada gösterilmez. Yapılandırma :: Düzen Ayarları bölümündeki ilgili ayara bakın.',
    'TEXT_HEADING_MAIN_PAGE_BOXES' => 'Ana Sayfa Kutuları',
    'TEXT_HEADING_ACTIVE_LEFT' => 'Etkin Sol Sütun Kutuları',
    'TEXT_HEADING_ACTIVE_RIGHT' => 'Etkin Sağ Sütun Kutuları',
    'TEXT_HEADING_INACTIVE_LEFT_RIGHT' => 'Etkin Olmayan Ana Sayfa Kutuları',
    'TEXT_HEADING_HEADER_BOXES' => 'Üst Bilgi Kutuları',
    'TEXT_HEADING_FOOTER_BOXES' => 'Alt Bilgi Kutuları',
    'TEXT_HEADING_MOBILE_BOXES' => 'Mobil Menü Kutuları',
    'TEXT_HEADING_ACTIVE_BOXES' => 'Etkin Kutular',
    'TEXT_HEADING_INACTIVE_BOXES' => 'Etkin Olmayan Kutular',
    'BUTTON_SHOW' => 'Göster',
    'BUTTON_HIDE' => 'Gizle',

    'TEXT_MOVE_BOX_UP' => '%1$s kutusunu %2$s kutularında yukarı taşı.',
    'TEXT_MOVE_BOX_DOWN' => '%1$s kutusunu %2$s kutularında aşağı taşı.',
    'TEXT_MOVE_BOX_UNUSED' => '%1$s kutusunu etkin olmayan %2$s kutularına taşı.',
        'TEXT_MOVE_MAIN_PAGE_COLUMN' => 'ana sayfa',  //- Used as %2$s value in above three phrases
        'TEXT_MOVE_HEADER_COLUMN' => 'üst bilgi',        //- Used as %2$s value in the above three phrases
        'TEXT_MOVE_FOOTER_COLUMN' => 'alt bilgi',        //- Used as %2$s value in the above three phrases
        'TEXT_MOVE_MOBILE_COLUMN' => 'mobil menü',   //- Used as %2$s value in the above three phrases
    'BUTTON_SAVE_CHANGES' => 'Değişiklikleri Kaydet',
    'SUCCESS_BOX_UPDATED' => 'Ayarlar güncellendi.',
];

return $define;
