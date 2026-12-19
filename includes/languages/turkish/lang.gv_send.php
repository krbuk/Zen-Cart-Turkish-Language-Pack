<?php
$define = [
    'HEADING_TITLE' => TEXT_GV_NAME . ' Gönder',
    'HEADING_TITLE_CONFIRM_SEND' => TEXT_GV_NAME . ' Gönderim Onayı',
    'HEADING_TITLE_COMPLETED' => TEXT_GV_NAME . ' Gönderildi',
    'NAVBAR_TITLE' => TEXT_GV_NAME . ' Gönder',
    'EMAIL_SUBJECT' => zen_config('STORE_NAME') . ' tarafından mesaj',
    'HEADING_TEXT' => 'Lütfen göndermek istediğiniz ' . TEXT_GV_NAME . ' için alıcının adını, e-posta adresini ve tutarı girin. Daha fazla bilgi için lütfen <a href="' . zen_href_link(FILENAME_GV_FAQ) . '">' . GV_FAQ . '</a> sayfamıza bakın.',
    'ENTRY_MESSAGE' => 'Mesajınız:',
    'ENTRY_AMOUNT' => 'Gönderilecek Tutar:',
    'ERROR_ENTRY_TO_NAME_CHECK' => 'Alıcının adını almadık. Lütfen aşağıya girin. ',
    'ERROR_ENTRY_AMOUNT_CHECK' => TEXT_GV_NAME . ' tutarı doğru görünmüyor. Lütfen tekrar deneyin.',
    'ERROR_ENTRY_EMAIL_ADDRESS_CHECK' => 'E-posta adresi doğru mu? Lütfen tekrar deneyin.',
    'MAIN_MESSAGE' => '%3$s e-posta adresine sahip %2$s kişisine %1$s değerinde bir ' . TEXT_GV_NAME . ' gönderiyorsunuz. Bu bilgiler doğru değilse <strong>düzenle</strong> düğmesine tıklayarak mesajınızı düzenleyebilirsiniz.<br><br>Gönderdiğiniz mesaj:<br><br>',
    'SECONDARY_MESSAGE' => 'Sayın %1$s,<br><br>' . '%3$s size %2$s değerinde bir ' . TEXT_GV_NAME . ' gönderdi',
    'PERSONAL_MESSAGE' => '%s diyor ki:',
    'TEXT_SUCCESS' => 'Tebrikler, ' . TEXT_GV_NAME . ' gönderildi.',
    'TEXT_SEND_ANOTHER' => 'Başka bir ' . TEXT_GV_NAME . ' göndermek ister misiniz?',
    'EMAIL_GV_TEXT_SUBJECT' => '%s tarafından bir hediye',
    'EMAIL_SEPARATOR' => '----------------------------------------------------------------------------------------',
    'EMAIL_GV_TEXT_HEADER' => 'Tebrikler, %s değerinde bir ' . TEXT_GV_NAME . ' aldınız',
    'EMAIL_GV_FROM' => 'Bu ' . TEXT_GV_NAME . ' size %s tarafından gönderildi',
    'EMAIL_GV_MESSAGE' => 've şu mesajı iletti: ',
    'EMAIL_GV_SEND_TO' => 'Merhaba %s',
    'EMAIL_GV_REDEEM' => 'Bu ' . TEXT_GV_NAME . ' kullanmak için lütfen aşağıdaki bağlantıya tıklayın. Olası bir sorun yaşarsanız diye lütfen ' . TEXT_GV_REDEEM . ' de not edin: %s',
    'EMAIL_GV_LINK' => 'Kullanmak için lütfen buraya tıklayın',
    'EMAIL_GV_FIXED_FOOTER' => 'Yukarıdaki otomatik bağlantıyla ' . TEXT_GV_NAME . ' kullanırken sorun yaşarsanız, ' . "\n" .
        'mağazamızda ödeme işlemi sırasında ' . TEXT_GV_NAME . ' ' . TEXT_GV_REDEEM . ' da girebilirsiniz.',
    'EMAIL_GV_SHOP_FOOTER' => '',
];

return $define;
