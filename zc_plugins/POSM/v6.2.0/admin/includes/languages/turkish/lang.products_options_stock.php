<?php
// -----
// Part of the "Product Options Stock Manager" plugin by Cindy Merkin (cindy@vinosdefrutastropicales.com)
// Copyright (c) 2014-2024 Vinos de Frutas Tropicales
//
// Last updated: POSM v5.0.0
//

// -----
// Since languages are loaded via a class method, need to globalize $db.
//
global $db;
$lowstock_option = $db->Execute(
    "SELECT configuration_group_id, configuration_id
       FROM " . TABLE_CONFIGURATION . "
      WHERE configuration_key = 'POSM_STOCK_REORDER_LEVEL'
      LIMIT 1"
);
$lowstock_value_link = zen_href_link(FILENAME_CONFIGURATION, 'gID=' . $lowstock_option->fields['configuration_group_id'] . '&cID=' . $lowstock_option->fields['configuration_id'] . '&action=edit');

$text_pos_identifier = '(*)';
$text_oos_label = 'Stokta Yok Etiketi';
$define = [
    'HEADING_TITLE' => 'Ürün Seçenekleri Stok Yöneticisi',
    'TEXT_POS_IDENTIFIER' => $text_pos_identifier,
    'TEXT_PRODUCT_DISABLED_IDENTIFIER' => ' [devre dışı]',
    'TEXT_LAST_UPDATED' => 'Son Güncelleme: ',
    'TEXT_POS_INSTRUCTIONS' => "Önce ürünlerin gösterileceği kategoriyi seçin (varsayılan: <em>Tüm Ürünler</em>); bir kategori adının ardından yıldız (*) geliyorsa o kategori bir veya daha fazla ürün içerir (niteliklere sahip olmaları gerekmez). Görünümü devre dışı ürünleri içerecek şekilde filtreleyebilir ve her ürünün model numarasının ürün açılır listesinde gösterilip gösterilmeyeceğini belirleyebilirsiniz. Ürünlerin sıralaması bir sonraki açılır seçimle belirlenir. Bu dört (4) seçim yönetici oturumunuzda &quot;hatırlanır&quot;.<br><br>Ardından, seçenek stoğu yönetilecek ürünü aşağıdaki açılır listeden seçin. Bir ürün adının ardından <b>" . $text_pos_identifier . "</b> geliyorsa, o ürünün şu anda yönetilen seçenekleri vardır. Bir ürün miktarı şu değere eşit veya ondan az olan seçenek kombinasyonları içeriyorsa: " . zen_config('POSM_STOCK_REORDER_LEVEL') . " ya da stok tarihi dolmak üzereyse, ürünün adı açılır listede <span class=\"out-of-stock\">vurgulanır</span>.<br><br><strong>Not:</strong> Ürün seçenekleri (soldan sağa) seçeneklerin sıralamasına göre gösterilir (<a href=\"" . zen_href_link(FILENAME_OPTIONS_NAME_MANAGER) . "\">Katalog :: Seçenek Adı Yöneticisi</a> ile tanımlandığı gibi); <em>Nitelik Sıralaması</em> ile sıraladığınızda ürün seçenek kombinasyonu değerleri (yukarıdan aşağıya) değerlerin sıralamasına göre gösterilir (<a href=\"" . zen_href_link(FILENAME_ATTRIBUTES_CONTROLLER) . "\">Katalog :: Nitelik Denetleyicisi</a> ile tanımlandığı gibi). Birden fazla seçenek adı veya değeri aynı sıralamayı kullanıyorsa, seçenekler ayrıca ada göre artan sırada sıralanır.<br><br>&quot;Ürün modeli dahil edilsin mi?&quot; kutusunu işaretleyip işaretlemediğinize bağlı olarak ürünlerinizi adlarına veya model numaralarına göre sıralayabilirsiniz.<br><br>",

    'TEXT_POS_INSERT' => 'Seçili ürün için bir veya daha fazla seçenek kombinasyonu eklemek ya da güncellemek için &quot;Ekle&quot; veya &quot;Ayarla&quot; düğmelerini kullanın. &quot;Ekle&quot; düğmesi belirtilen miktarı mevcut seçenek kombinasyonlarına <em>ekler</em>, &quot;Ayarla&quot; düğmesi ise mevcut kombinasyonların miktarını <em>değiştirir</em>. Seçtiğiniz tüm kombinasyonları eklemek istediğinizden emin olmak için bir onay penceresi gösterilir.<br><br>',

    'TEXT_POS_INSTRUCTIONS2' => "Bir ürünün bir veya daha fazla seçenek kombinasyonu varsa liste halinde gösterilir:<ol><li>Bir seçenek kombinasyonunun stok seviyesi yapılandırılmış düşük stok seviyesinde veya altındaysa (şu an <a href=\"$lowstock_value_link\">" . zen_config('POSM_STOCK_REORDER_LEVEL') . "</a>) kombinasyonun &quot;Adet&quot; alanı <span class=\"out-of-stock\">kırmızı çerçeveli</span> olur.</li><li>Bir seçenek kombinasyonunun yeniden stoğa girme tarihi &quot;hatırlatma süresi&quot; içindeyse veya bu süreyi geçtiyse (şu an " . zen_config('POSM_BIS_DATE_REMINDER') . " gün veya daha fazla), kaydın tüm satırı <span class=\"bg-warning\">uyarı arka planıyla</span> gösterilir.</li><li>Bir seçenek kombinasyonu veya değeri <span class=\"removed\">üstü çizili</span> gösteriliyorsa, o seçenek kombinasyonu veya değeri üründen kaldırılmıştır. Bilinmeyen bir seçenek kombinasyonunun veya değerinin miktarını güncelleyemezsiniz, ancak kaldırabilirsiniz.</li><li>&quot;Güncelle&quot; düğmelerinden birine tıkladığınızda tüm seçenek kombinasyonlarının miktarları ve modelleri güncellenir.</li><li>&quot;Kaldır&quot; düğmelerinden birine tıkladığınızda &quot;Kaldır?&quot; kutusu işaretli tüm seçenek kombinasyonları kaldırılır. Bir veya daha fazla &quot;Kaldır?&quot; kutusu işaretliyse, kaldırmayı onaylamanız için bir açılır mesaj gösterilir.</li><li><em>POSM</em> yinelenen model ayarını yinelemeleri bildirecek şekilde yapılandırdıysanız, <span class=\"dup-model\">kırmızı çerçeveli</span> her <b>Seçenek Modeli/SKU</b> kaydı, bir ürün tanımında veya başka bir <em>POSM</em> seçenek kombinasyonunda yinelenmiş demektir. Ek bilgi için <a href=\"" . zen_href_link(FILENAME_POSM_FIND_DUPLICATE_MODELNUMS) . "\"><em>Araçlar :: POSM: Yinelenen Modelleri Bul</em></a> sayfasına bakın.</li></ol>",

    'TEXT_POS_OPTIONS_ADDED' => 'Bu ürünün seçenek kayıtları oluşturulduktan sonra ürüne bir veya daha fazla seçenek eklendi. Lütfen her yeni seçenek için mevcut seçenek kayıtlarına eklenecek değeri seçin ve ardından &quot;Ekle&quot; düğmesine tıklayın. Mevcut kayıtların miktarları aynı kalır.<br><br>',

    'TEXT_POS_STOCK_QUANTITY' => 'Adet',
    'TEXT_CURRENT_TOTAL' => 'Toplam: %u',
    'TEXT_POS_REMOVE' => 'Kaldır?',
    'TABLE_HEADING_CHECK_UNCHECK' => 'Tümü/Hiçbiri?',
    'TEXT_ADD_TO_QUANTITY' => 'Ekle',
    'TEXT_REPLACE_QUANTITY' => 'Ayarla',
    'TEXT_ALL' => '* (Tümü)',
    'TEXT_OPTION_MODEL' => 'Seçenek Modeli/SKU',
    'TEXT_OOS_LABEL' => $text_oos_label,
    'TEXT_OOS_DATE' => 'Yeniden Stoğa Girme Tarihi<br><span class="smaller">YYYY-AA-GG olarak girin</span>',
    'TEXT_NONE_DEFINED' => '-- Tanımlı Değil --',
    'TEXT_PLEASE_SELECT' => 'Lütfen seçin ...',
    'TEXT_ALL_CATEGORIES' => 'Tüm Kategoriler',
    'TEXT_CHOOSE_CATEGORY' => 'Şu kategorideki ürünleri göster: ',
    'TEXT_CHOOSE_PRODUCT' => 'Yönetilecek ürünü seçin: ',
    'TEXT_NO_PRODUCTS_IN_CATEGORY' => 'Seçili kategoride yönetilebilir seçeneklere sahip ürün yok.',

    'TEXT_MODEL_DEFAULT' => 'Varsayılan yapılsın mı?',
    'TEXT_MODEL_DEFAULT_TITLE' => 'Bu model numarası şu anda boş olan değerler için kullanılsın mı?',

    'BUTTON_DEFINE_LABELS' => 'Etiketleri Tanımla',
    'BUTTON_DEFINE_LABELS_ALT' => 'Stokta olmayan ürünler için kullanılan etiketleri tanımlamak için buraya tıklayın',
    'BUTTON_VIEW_ALL' => 'Tümünü Görüntüle',
    'BUTTON_VIEW_ALL_ALT' => 'Yönetilen tüm ürünleri tek sayfada görmek için buraya tıklayın',
    'BUTTON_GO' => 'Git',

    'TEXT_INCLUDE_DISABLED' => 'Devre dışı ürünler dahil edilsin mi? ',
    'TEXT_INCLUDE_MODEL' => 'Ürün modeli dahil edilsin mi? ',

    'BUTTON_UPDATE' => 'Güncelle',
    'TEXT_UPDATE_ALT' => 'Tüm miktarları ve model numaralarını güncellemek için buraya tıklayın.',
    'BUTTON_REMOVE' => 'Kaldır',
    'TEXT_REMOVE_ALT' => 'Seçili seçenek kombinasyonlarını kaldırmak için buraya tıklayın.',

    'TEXT_SINGLE_LABEL_NAME' => '<b>Not:</b> Yalnızca bir &quot;' . $text_oos_label . '&quot; (<em><b>%1$s</b></em>) tanımlı. Bu etiket, stokta olmayan tüm <em>POSM</em> yönetimli ürünler için kullanılacak.',

    'ERROR_INVALID_DATE' => '<strong>Stokta Yok Tarihi</strong> YYYY-AA-GG biçiminde girilmeli ve geçerli bir tarih olmalıdır.',
    'ERROR_INVALID_FORM_VALUES' => 'Form gönderiminde geçersiz değerler bulundu (kod %s).',
    'SUCCESS_QUANTITY_UPDATED' => "Bir veya daha fazla seçeneğin stok miktarı ve model numarası güncellendi.",
    'SUCCESS_NEW_OPTION_CREATED' => "Bir veya daha fazla yeni seçenek stok kaydı oluşturuldu veya güncellendi.",
    'WARNING_DUPLICATE_COMBINATION' => 'Seçtiğiniz seçenek kombinasyonuna sahip bir kayıt zaten var.',
    'SUCCESS_OPTION_RECORDS_REMOVED' => '%u seçenek kaydı başarıyla kaldırıldı.',
    'SUCCESS_OPTIONS_ADDED' => 'Mevcut seçenek kayıtlarına yeni seçenekler eklendi.',
    'ERROR_MISSING_INPUTS' => 'Güncelleme isteği işlenemedi. Sitenizin PHP yapılandırmasındaki <code>post_max_size</code> (şu an %1$s) ve/veya <code>max_input_vars</code> (şu an %2$s) değerlerini artırmanız gerekiyor.',

    'JS_MESSAGE_DELETE_ALL_CONFIRM' => 'Bu \'+n+\' seçenek kaydını kaldırmak istediğinizden emin misiniz?',
    'JS_MESSAGE_INSERT_NEW_CONFIRM' => 'Bu işlem \'+items+\' seçenek kombinasyonu ekleyecek. Devam etmek istiyor musunuz?',
    'JS_MESSAGE_INSERT_MULTIPLE_CONFIRM' => 'Bu işlem \'+items+\' seçenek kombinasyonu ekleyebilir. Mevcut tüm kombinasyonların miktarları \'+add_replace+\'. Devam etmek istiyor musunuz?',
    'JS_MESSAGE_UPDATED' => '\'+quantity+\' kadar güncellenecek',
    'JS_MESSAGE_REPLACED' => 'değiştirilecek',
    'JS_MESSAGE_DELETE_SELECTED_CONFIRM' => 'Seçili \'+selected+\' seçenek kombinasyonunu kaldırmak istediğinizden emin misiniz?',
    'WARNING_NO_FILES_SELECTED' => 'Kaldırmak için hiçbir seçenek kombinasyonu seçilmedi!',
    'JS_MESSAGE_CONFIRM_MODEL_DEFAULT' => 'Ürünün ana model numarası (%s), \'+emptyModels+\' seçeneğe uygulansın mı? Devam edilsin mi?', //- %s is the product's base model
];
return $define;
