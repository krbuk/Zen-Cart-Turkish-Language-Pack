<?php
$define = [
    'NAVBAR_TITLE' => 'Oturum Zaman Aşımı',
    'HEADING_TITLE' => 'Hay aksi! Oturumunuzun süresi doldu.',
    'HEADING_TITLE_LOGGED_IN' => 'Hay aksi! Üzgünüz, istenen işlemi yapmaya yetkiniz yok. ',
    'TEXT_INFORMATION' => '<p>Sipariş veriyorduysanız lütfen giriş yapın; alışveriş sepetiniz geri yüklenecektir. Ardından ödeme sayfasına dönüp alışverişinizi tamamlayabilirsiniz.</p><p>Bir siparişi tamamladıysanız ve incelemek istiyorsanız' . (zen_config('DOWNLOAD_ENABLED') === 'true' ? ' veya bir indirmeniz varsa ve almak istiyorsanız' : '') . ', siparişinizi görüntülemek için lütfen <a href="' . zen_href_link(FILENAME_ACCOUNT) . '">Hesabım</a> sayfanıza gidin.</p>',
    'TEXT_INFORMATION_LOGGED_IN' => 'Hâlâ hesabınızda oturum açıksınız ve alışverişe devam edebilirsiniz. Lütfen menüden bir hedef seçin.',
    'HEADING_RETURNING_CUSTOMER' => 'Giriş',
];

return $define;
