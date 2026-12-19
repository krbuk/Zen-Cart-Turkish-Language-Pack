<?php
$define = [
    'HEADING_TITLE' => 'Hesap Onayı Bekleniyor ...',
    'HEADING_TITLE_ACTIVATE' => 'E-postanızı Kontrol Edin &mdash; Onay Bekleniyor',

    'CUSTOMERS_AUTHORIZATION_TEXT_INFORMATION' => 'Hesabınız onay için inceleniyor.',
    'CUSTOMERS_AUTHORIZATION_STATUS_TEXT' => 'Onay durumunuzu kontrol etmek için ... buraya tıklayın:',

    'SUCCESS_AUTHORIZED' => 'Hesabınız artık alışveriş için onaylandı. Bu site için açık başka tarayıcı pencereleriniz olabilir; bunları güvenle kapatabilirsiniz.',

    'TEXT_EXPIRED' => '**süresi doldu**',
    'TEXT_HERE' => 'buraya',          //- Used in the '_RESEND' data's anchor links
    'TEXT_INFORMATION_ACTIVATE' =>  //- %1$s (email address)
        '%1$s adresine hesabınızı etkinleştirmek için bir bağlantı içeren bir e-posta gönderdik. Hesap etkinleştirmeye devam etmek için bu bağlantıya tıklayın.',
    'TEXT_INFORMATION_LINK_ACTIVE' => 'Bağlantının geçerlilik süresinin bitmesine kalan süre:',
    'TEXT_INFORMATION_LINK_EXPIRED' => 'Bağlantının süresi doldu.',
    'TEXT_INFORMATION_RESEND' =>    //- %1$s (an anchor link to resend the token), %2$s (a link to the account_edit page)
        'E-posta almadınız mı? Yukarıdaki e-posta adresinin doğru olduğunu kontrol edin. Doğruysa (veya bağlantının süresi dolduysa), yeniden göndermek için %1$s tıklayın; aksi halde e-posta adresinizi değiştirmek için %2$s tıklayın.',
];

global $auth_token_info;
$define['NAVBAR_TITLE'] = (($auth_token_info ?? false) === false) ? $define['HEADING_TITLE'] : $define['HEADING_TITLE_ACTIVATE'];

return $define;
