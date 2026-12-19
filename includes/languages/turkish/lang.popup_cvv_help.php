<?php
$define = [
    'HEADING_CVV' => 'CVV Nedir?',
    'TEXT_CVV_HELP1' => 'Visa, Mastercard, Discover 3 Haneli Kart Doğrulama Numarası<br><br>
                    Güvenliğiniz için kartınızın doğrulama numarasını girmenizi istiyoruz.<br><br>
                    Doğrulama numarası, kartınızın arka yüzüne basılmış 3 haneli bir sayıdır.
                    Kart numaranızın sonrasında ve sağında yer alır.<br>' .
        zen_image(DIR_WS_TEMPLATE_ICONS . 'cvv2visa.gif'),
    'TEXT_CVV_HELP2' => 'American Express 4 Haneli Kart Doğrulama Numarası<br><br>
                    Güvenliğiniz için kartınızın doğrulama numarasını girmenizi istiyoruz.<br><br>
                    American Express doğrulama numarası, kartınızın ön yüzüne basılmış 4 haneli bir sayıdır.
                    Kart numaranızın sonrasında ve sağında yer alır.<br>' .
        zen_image(DIR_WS_TEMPLATE_ICONS . 'cvv2amex.gif'),
    'TEXT_CLOSE_CVV_WINDOW' => 'Pencereyi Kapat [x]',
];

return $define;
