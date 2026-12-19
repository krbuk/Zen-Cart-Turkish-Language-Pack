<?php
/**
 * Language definitions for the paypalr (PayPal Restful Api) payment module.
 *
 * Last updated: v2.1.3
 */
$define = [
    'MODULE_PAYMENT_PAYPALR_TEXT_TITLE' => 'PayPal Ödeme',
        'MODULE_PAYMENT_PAYPALR_SUBTITLE' => '(<b>PayPal Cüzdanınızı</b> veya bir <b>Kredi Kartı</b> kullanın)',
    'MODULE_PAYMENT_PAYPALR_TEXT_TITLE_ADMIN' => 'PayPal Ödeme (RESTful)',
    'MODULE_PAYMENT_PAYPALR_TEXT_DESCRIPTION' => '<strong>PayPal</strong>',
    'MODULE_PAYMENT_PAYPALR_TEXT_TYPE' => 'PayPal Ödeme',

    // -----
    // Configuration-related errors displayed during the payment module's admin configuration.
    //
    'MODULE_PAYMENT_PAYPALR_ERROR_NO_CURL' => 'CURL kurulu değil, kullanılamaz.',
    'MODULE_PAYMENT_PAYPALR_ERROR_CREDS_NEEDED' => '<var>paypalr</var> ödeme modülü, <b>%s</b> siteniz için geçerli kimlik bilgilerini girene kadar etkinleştirilemez.',
    'MODULE_PAYMENT_PAYPALR_ERROR_INVALID_CREDS' => '<var>paypalr</var> ödeme modülü için <b>%s</b> kimlik bilgileri geçersiz.',
    'MODULE_PAYMENT_PAYPALR_AUTO_DISABLED' => ' Ödeme modülü otomatik olarak devre dışı bırakıldı.',

    // -----
    // Storefront messages.
    //
    'MODULE_PAYMENT_PAYPALR_PAYING_WITH_PAYPAL' => 'PayPal Cüzdanı ile ödeniyor',     //- Used by the confirmation method, when paying via PayPal Checkout (paypal)
    'MODULE_PAYMENT_PAYPALR_TEXT_NOTIFICATION_MISSING' => '%s ödemenizi şu anda işleyemiyoruz. Yardım için lütfen bizimle iletişime geçin.',  //- %s filled in with MODULE_PAYMENT_PAYPALR_TEXT_TITLE
    'MODULE_PAYMENT_PAYPALR_TEXT_GENERAL_ERROR' => '%s ödemenizi şu anda işleyemiyoruz. Yardım için lütfen bizimle iletişime geçin.',      //- %s filled in with MODULE_PAYMENT_PAYPALR_TEXT_TITLE
    'MODULE_PAYMENT_PAYPALR_TEXT_STATUS_MISMATCH' => 'Ödeme talebinizi işleyemedik.',
    'MODULE_PAYMENT_PAYPALR_TEXT_PLEASE_NOTE' => 'Lütfen Dikkat:',
    'MODULE_PAYMENT_PAYPALR_UNSUPPORTED_BILLING_COUNTRY' => 'Fatura adresinizin ülkesi PayPal tarafından desteklenmiyor; kredi kartıyla ödeme yapılamaz.',
    'MODULE_PAYMENT_PAYPALR_UNSUPPORTED_SHIPPING_COUNTRY' => 'Teslimat adresinizin ülkesi PayPal tarafından desteklenmiyor; bu ödeme yöntemi kullanılamaz.',

    // -----
    // Storefront text used to compose an 'after_process' customer-visible note in the
    // order's status-history.  Added for v1.0.5.
    //
    'MODULE_PAYMENT_PAYPALR_TRANSACTION_ID' => 'İşlem No: ',  //- Should end with a space
    'MODULE_PAYMENT_PAYPALR_TRANSACTION_TYPE' => 'Ödeme Türü: PayPal Ödeme (%s)',  //- %s filled in with either 'paypal' or 'card'
    'MODULE_PAYMENT_PAYPALR_TRANSACTION_PAYMENT_STATUS' => 'Ödeme Durumu: ',  //- Should end with a space
    'MODULE_PAYMENT_PAYPALR_TRANSACTION_AMOUNT' => 'Tutar: ',  //- Should end with a space
    // Added for v1.2.0:
    'MODULE_PAYMENT_PAYPALR_BUYER_EMAIL' => 'Alıcı E-posta: ',  //- Should end with a space
    'MODULE_PAYMENT_PAYPALR_FUNDING_SOURCE' => 'Ödeme Kaynağı: ',  //- Should end with a space

    // -----
    // Used by the payment module's javascript_validation method.
    //
    'MODULE_PAYMENT_PAYPALR_TEXT_JS_CC_OWNER' => '* Kart sahibinin adı en az şu uzunlukta olmalıdır: ' . zen_config('CC_OWNER_MIN_LENGTH') . ' karakter.\n',
    'MODULE_PAYMENT_PAYPALR_TEXT_JS_CC_NUMBER' => '* Kredi Kartı Numarası en az şu uzunlukta olmalıdır: ' . zen_config('CC_NUMBER_MIN_LENGTH') . ' karakter.\n',
    'MODULE_PAYMENT_PAYPALR_TEXT_JS_CC_CVV' => '* Kredi kartının arkasındaki (American Express için önündeki) 3 veya 4 haneli CVV Numarası girilmelidir.\n',

    // -----
    // Constants used when processing credit-cards
    //
    'MODULE_PAYMENT_PAYPALR_CC_OWNER' => 'Kart Sahibinin Adı:',
    'MODULE_PAYMENT_PAYPALR_CC_TYPE' => 'Kredi Kartı Türü:',
    'MODULE_PAYMENT_PAYPALR_CC_NUMBER' => 'Kredi Kartı Numarası:',
    'MODULE_PAYMENT_PAYPALR_CC_EXPIRES' => 'Kredi Kartı Son Kullanma Tarihi:',
    'MODULE_PAYMENT_PAYPALR_CC_CVV' => 'CVV Numarası:',

    'MODULE_PAYMENT_PAYPALR_TEXT_CVV_LENGTH' => 'Sonu <var>%2$s</var> ile biten %1$s kartınızın <em>CVV Numarası</em> %3$u haneli olmalıdır.',  //- %1$s is the card type, , %2$s is the last-r, %3$u is the CVV length
    'MODULE_PAYMENT_PAYPALR_TEXT_BAD_CARD' => 'Verdiğimiz rahatsızlık için özür dileriz, girdiğiniz kredi kartı türünü kabul etmiyoruz. Lütfen başka bir kredi kartı kullanın.',

    'MODULE_PAYMENT_PAYPALR_TEXT_CC_ERROR' => 'Kredi kartınızı işlemeye çalışırken bir hata oluştu.',
    'MODULE_PAYMENT_PAYPALR_TEXT_CARD_DECLINED' => 'Sonu <var>%s</var> ile biten kart reddedildi.',     //- %s is the last-4 of the card-number.
    'MODULE_PAYMENT_PAYPALR_TEXT_DECLINED_REASON_UNKNOWN' => 'Bu mesajı almaya devam ederseniz lütfen bizimle iletişime geçin ve şu neden kodunu bildirin: \'%s\'.', //- %s is ['processor_response']['response_code']

    'MODULE_PAYMENT_PAYPALR_TEXT_TRY_AGAIN' => 'Lütfen tekrar deneyin, başka bir ödeme yöntemi seçin veya yardım için bizimle iletişime geçin.',

    'MODULE_PAYMENT_PAYPALR_CARD_PROCESSING' => 'Kartınızla ödeme yaparak verilerinizin PayPal.com adresinde bulunan %s kapsamında PayPal tarafından işleneceğini kabul etmiş olursunuz.',  //- %s is filled in with a link
    'MODULE_PAYMENT_PAYPALR_PAYPAL_PRIVACY_STMT' => 'PayPal Gizlilik Bildirimi',
    'MODULE_PAYMENT_PAYPALR_PAYPAL_PRIVACY_LINK' => 'https://www.paypal.com/us/legalhub/privacy-full',

    // -----
    // Store owner/admin alert-email messages.
    //
    'MODULE_PAYMENT_PAYPALR_ALERT_SUBJECT' => 'UYARI: PayPal Ödeme (%s)',    //- %s is an additional error descriptor, see below
        'MODULE_PAYMENT_PAYPALR_ALERT_SUBJECT_CONFIGURATION' => 'Yapılandırma',
        'MODULE_PAYMENT_PAYPALR_ALERT_SUBJECT_ORDER_ATTN' => 'Sipariş İlgi Gerektiriyor',
        'MODULE_PAYMENT_PAYPALR_ALERT_SUBJECT_UNKNOWN_DENIAL' => 'Bilinmeyen Ret Nedeni',
        'MODULE_PAYMENT_PAYPALR_ALERT_SUBJECT_LOST_STOLEN_CARD' => 'Kayıp/Çalıntı/Sahte Kart',
        'MODULE_PAYMENT_PAYPALR_ALERT_SUBJECT_TOTAL_MISMATCH' => 'Hesaplama Uyuşmazlığı',
        'MODULE_PAYMENT_PAYPALR_ALERT_SUBJECT_CONFIRMATION_ERROR' => 'Ödeme Seçimini Onayla',

    'MODULE_PAYMENT_PAYPALR_ALERT_ORDER_CREATION' => 'PayPal yanıt durumu \'%2$s\' olduğu için #%1$u numaralı siparişin durumu &quot;Beklemede&quot; olarak ayarlandı.',
    'MODULE_PAYMENT_PAYPALR_ALERT_MISSING_OBSERVER' => 'Ödeme modülünün gözlemcisi (auto.paypalrestful.php) yüklenmedi; ödeme modülü devre dışı bırakıldı.',
    'MODULE_PAYMENT_PAYPALR_ALERT_MISSING_NOTIFICATIONS' => 'order_total.php sınıfında gerekli bildirimler uygulanmadı; ödeme modülü sipariş oluşturamaz.',
    'MODULE_PAYMENT_PAYPALR_ALERT_MISSING_ROOT_FILES' => 'Gerekli kök klasör dosyaları eksik (%s); dosya sistemi izinlerini kontrol edin.',
    'MODULE_PAYMENT_PAYPALR_ALERT_ORDER_CREATE' => 'Sipariş başlatılmaya çalışılırken PayPal bir hata döndürdü. Nezaketen müşterinize yalnızca hata \'kodu\' gösterildi. Hatanın ayrıntıları aşağıdadır.' . "\n\n",
    'MODULE_PAYMENT_PAYPALR_ALERT_TOTAL_MISMATCH' => 'Siparişin toplam tutarı ile dökümü arasında bir tutarsızlık bulundu. Sipariş PayPal\'a ürünler ve maliyet dökümü olmadan gönderiliyor:',
    'MODULE_PAYMENT_PAYPALR_ALERT_CONFIRMATION_ERROR' => 'Müşterinin PayPal Cüzdanındaki ödeme seçimi onaylanmaya çalışılırken PayPal\'dan işlenemeyen bir yanıt alındı.',
    'MODULE_PAYMENT_PAYPALR_ALERT_EXTERNAL_TXNS' => '#%u numaralı siparişin durumunu kontrol edin. PayPal işlemleri ödeme modülünün işleyişi dışında eklendi.',

    // -----
    // Alert messages for unknown "DECLINED" reasons and lost/stolen/fraudulent cards.
    // -----

    // -----
    // %1$s: ['processor_response']['response_code']
    // %2$s: $_SESSION['customer_first_name']
    // %3$s: $_SESSION['customer_last_name']
    // $4%u: $_SESSION['customer_id']
    //
    'MODULE_PAYMENT_PAYPALR_ALERT_UNKNOWN_DENIAL' =>
        'PayPal, reddedilen bir kredi kartı ödemesi için bilinmeyen bir yanıt kodu (%1$s) döndürdü.' . "\n\n" .
        'Ödeme %2$s %3$s (müşteri no %4$u) tarafından denendi. Biçimlendirilmiş kart bilgileri aşağıdadır:' . "\n\n",

    // -----
    // %1$s: One of the two language constants that follow.
    // %2$s: $_SESSION['customers_ip_address']
    // %3$s: $_SESSION['customer_first_name']
    // %4$s: $_SESSION['customer_last_name']
    // $5%u: $_SESSION['customer_id']
    //
    'MODULE_PAYMENT_PAYPALR_ALERT_LOST_STOLEN_CARD' =>
        '%2$s IP adresinden %1$s kartıyla kredi kartı ödemesi denendi.' . "\n\n" .
        'Ödeme %3$s %4$s (müşteri no %5$u) tarafından denendi. Biçimlendirilmiş kart bilgileri aşağıdadır:' . "\n\n",
    'MODULE_PAYMENT_PAYPALR_CARD_LOST' => 'kayıp veya çalıntı',
    'MODULE_PAYMENT_PAYPALR_CARD_FRAUDULENT' => 'sahte',

    // -----
    // For these messages, %1$s is the card-type and %2$s is the last-4 of the card-number.
    //
    'MODULE_PAYMENT_PAYPALR_TEXT_CC_EXPIRED' => 'Sonu <var>%2$s</var> ile biten %1$s kartının süresi dolmuş.',
    'MODULE_PAYMENT_PAYPALR_TEXT_INSUFFICIENT_FUNDS' => 'Sonu <var>%2$s</var> ile biten %1$s kartında yeterli bakiye yok.',
    'MODULE_PAYMENT_PAYPALR_TEXT_CVV_FAILED' => 'Sonu <var>%2$s</var> ile biten %1$s kartı için girdiğiniz &quot;CVV Numarası&quot; doğru değil.',

    // -----
    // $1$s ... MODULE_PAYMENT_PAYPALR_TEXT_TITLE
    // $2%s ... The error-code returned by PayPal.
    //
    'MODULE_PAYMENT_PAYPALR_TEXT_CREATE_ORDER_ISSUE' => '%1$s ödemenizi şu anda işleyemiyoruz. Yardım için lütfen şu kodu belirterek bizimle iletişime geçin: <b>%2$s</b>.',

    // -----
    // Buttons on checkout_payment page; see https://www.paypal.com/bm/webapps/mpp/logo-center for additional information.
    //
    'MODULE_PAYMENT_PAYPALR_BUTTON_ALTTEXT' => 'PayPal Cüzdanınızla ödemek için buraya tıklayın',
    'MODULE_PAYMENT_PAYPALR_BUTTON_COLOR' => 'YELLOW',   //- One of WHITE, YELLOW, GREY or BLUE; defaults to YELLOW.
        'MODULE_PAYMENT_PAYPALR_BUTTON_IMG_YELLOW' => 'https://www.paypalobjects.com/digitalassets/c/website/marketing/apac/C2/logos-buttons/optimize/44_Yellow_PayPal_Pill_Button.png',
        'MODULE_PAYMENT_PAYPALR_BUTTON_IMG_GREY' => 'https://www.paypalobjects.com/digitalassets/c/website/marketing/apac/C2/logos-buttons/optimize/44_Grey_PayPal_Pill_Button.png',
        'MODULE_PAYMENT_PAYPALR_BUTTON_IMG_BLUE' => 'https://www.paypalobjects.com/digitalassets/c/website/marketing/apac/C2/logos-buttons/optimize/44_Blue_PayPal_Pill_Button.png',
        'MODULE_PAYMENT_PAYPALR_BUTTON_IMG_WHITE' => 'https://www.paypalobjects.com/webstatic/mktg/Logo/pp-logo-150px.png',

    'MODULE_PAYMENT_PAYPALR_CHOOSE_PAYPAL' => 'PayPal Cüzdanı ile ödemek için bu düğmeye tıklayın:',
    'MODULE_PAYMENT_PAYPALR_CHOOSE_CARD' => 'PayPal Kredi Kartı ile ödemek için bu düğmeye tıklayın:',
    'MODULE_PAYMENT_PAYPALR_LOGO_SVG' => "data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTAxcHgiIGhlaWdodD0iMzIiIHZpZXdCb3g9IjAgMCAxMDEgMzIiIHByZXNlcnZlQXNwZWN0UmF0aW89InhNaW5ZTWluIG1lZXQiIHhtbG5zPSJodHRwOiYjeDJGOyYjeDJGO3d3dy53My5vcmcmI3gyRjsyMDAwJiN4MkY7c3ZnIj48cGF0aCBmaWxsPSIjMDAzMDg3IiBkPSJNIDEyLjIzNyAyLjggTCA0LjQzNyAyLjggQyAzLjkzNyAyLjggMy40MzcgMy4yIDMuMzM3IDMuNyBMIDAuMjM3IDIzLjcgQyAwLjEzNyAyNC4xIDAuNDM3IDI0LjQgMC44MzcgMjQuNCBMIDQuNTM3IDI0LjQgQyA1LjAzNyAyNC40IDUuNTM3IDI0IDUuNjM3IDIzLjUgTCA2LjQzNyAxOC4xIEMgNi41MzcgMTcuNiA2LjkzNyAxNy4yIDcuNTM3IDE3LjIgTCAxMC4wMzcgMTcuMiBDIDE1LjEzNyAxNy4yIDE4LjEzNyAxNC43IDE4LjkzNyA5LjggQyAxOS4yMzcgNy43IDE4LjkzNyA2IDE3LjkzNyA0LjggQyAxNi44MzcgMy41IDE0LjgzNyAyLjggMTIuMjM3IDIuOCBaIE0gMTMuMTM3IDEwLjEgQyAxMi43MzcgMTIuOSAxMC41MzcgMTIuOSA4LjUzNyAxMi45IEwgNy4zMzcgMTIuOSBMIDguMTM3IDcuNyBDIDguMTM3IDcuNCA4LjQzNyA3LjIgOC43MzcgNy4yIEwgOS4yMzcgNy4yIEMgMTAuNjM3IDcuMiAxMS45MzcgNy4yIDEyLjYzNyA4IEMgMTMuMTM3IDguNCAxMy4zMzcgOS4xIDEzLjEzNyAxMC4xIFoiPjwvcGF0aD48cGF0aCBmaWxsPSIjMDAzMDg3IiBkPSJNIDM1LjQzNyAxMCBMIDMxLjczNyAxMCBDIDMxLjQzNyAxMCAzMS4xMzcgMTAuMiAzMS4xMzcgMTAuNSBMIDMwLjkzNyAxMS41IEwgMzAuNjM3IDExLjEgQyAyOS44MzcgOS45IDI4LjAzNyA5LjUgMjYuMjM3IDkuNSBDIDIyLjEzNyA5LjUgMTguNjM3IDEyLjYgMTcuOTM3IDE3IEMgMTcuNTM3IDE5LjIgMTguMDM3IDIxLjMgMTkuMzM3IDIyLjcgQyAyMC40MzcgMjQgMjIuMTM3IDI0LjYgMjQuMDM3IDI0LjYgQyAyNy4zMzcgMjQuNiAyOS4yMzcgMjIuNSAyOS4yMzcgMjIuNSBMIDI5LjAzNyAyMy41IEMgMjguOTM3IDIzLjkgMjkuMjM3IDI0LjMgMjkuNjM3IDI0LjMgTCAzMy4wMzcgMjQuMyBDIDMzLjUzNyAyNC4zIDM0LjAzNyAyMy45IDM0LjEzNyAyMy40IEwgMzYuMTM3IDEwLjYgQyAzNi4yMzcgMTAuNCAzNS44MzcgMTAgMzUuNDM3IDEwIFogTSAzMC4zMzcgMTcuMiBDIDI5LjkzNyAxOS4zIDI4LjMzNyAyMC44IDI2LjEzNyAyMC44IEMgMjUuMDM3IDIwLjggMjQuMjM3IDIwLjUgMjMuNjM3IDE5LjggQyAyMy4wMzcgMTkuMSAyMi44MzcgMTguMiAyMy4wMzcgMTcuMiBDIDIzLjMzNyAxNS4xIDI1LjEzNyAxMy42IDI3LjIzNyAxMy42IEMgMjguMzM3IDEzLjYgMjkuMTM3IDE0IDI5LjczNyAxNC42IEMgMzAuMjM3IDE1LjMgMzAuNDM3IDE2LjIgMzAuMzM3IDE3LjIgWiI+PC9wYXRoPjxwYXRoIGZpbGw9IiMwMDMwODciIGQ9Ik0gNTUuMzM3IDEwIEwgNTEuNjM3IDEwIEMgNTEuMjM3IDEwIDUwLjkzNyAxMC4yIDUwLjczNyAxMC41IEwgNDUuNTM3IDE4LjEgTCA0My4zMzcgMTAuOCBDIDQzLjIzNyAxMC4zIDQyLjczNyAxMCA0Mi4zMzcgMTAgTCAzOC42MzcgMTAgQyAzOC4yMzcgMTAgMzcuODM3IDEwLjQgMzguMDM3IDEwLjkgTCA0Mi4xMzcgMjMgTCAzOC4yMzcgMjguNCBDIDM3LjkzNyAyOC44IDM4LjIzNyAyOS40IDM4LjczNyAyOS40IEwgNDIuNDM3IDI5LjQgQyA0Mi44MzcgMjkuNCA0My4xMzcgMjkuMiA0My4zMzcgMjguOSBMIDU1LjgzNyAxMC45IEMgNTYuMTM3IDEwLjYgNTUuODM3IDEwIDU1LjMzNyAxMCBaIj48L3BhdGg+PHBhdGggZmlsbD0iIzAwOWNkZSIgZD0iTSA2Ny43MzcgMi44IEwgNTkuOTM3IDIuOCBDIDU5LjQzNyAyLjggNTguOTM3IDMuMiA1OC44MzcgMy43IEwgNTUuNzM3IDIzLjYgQyA1NS42MzcgMjQgNTUuOTM3IDI0LjMgNTYuMzM3IDI0LjMgTCA2MC4zMzcgMjQuMyBDIDYwLjczNyAyNC4zIDYxLjAzNyAyNCA2MS4wMzcgMjMuNyBMIDYxLjkzNyAxOCBDIDYyLjAzNyAxNy41IDYyLjQzNyAxNy4xIDYzLjAzNyAxNy4xIEwgNjUuNTM3IDE3LjEgQyA3MC42MzcgMTcuMSA3My42MzcgMTQuNiA3NC40MzcgOS43IEMgNzQuNzM3IDcuNiA3NC40MzcgNS45IDczLjQzNyA0LjcgQyA3Mi4yMzcgMy41IDcwLjMzNyAyLjggNjcuNzM3IDIuOCBaIE0gNjguNjM3IDEwLjEgQyA2OC4yMzcgMTIuOSA2Ni4wMzcgMTIuOSA2NC4wMzcgMTIuOSBMIDYyLjgzNyAxMi45IEwgNjMuNjM3IDcuNyBDIDYzLjYzNyA3LjQgNjMuOTM3IDcuMiA2NC4yMzcgNy4yIEwgNjQuNzM3IDcuMiBDIDY2LjEzNyA3LjIgNjcuNDM3IDcuMiA2OC4xMzcgOCBDIDY4LjYzNyA4LjQgNjguNzM3IDkuMSA2OC42MzcgMTAuMSBaIj48L3BhdGg+PHBhdGggZmlsbD0iIzAwOWNkZSIgZD0iTSA5MC45MzcgMTAgTCA4Ny4yMzcgMTAgQyA4Ni45MzcgMTAgODYuNjM3IDEwLjIgODYuNjM3IDEwLjUgTCA4Ni40MzcgMTEuNSBMIDg2LjEzNyAxMS4xIEMgODUuMzM3IDkuOSA4My41MzcgOS41IDgxLjczNyA5LjUgQyA3Ny42MzcgOS41IDc0LjEzNyAxMi42IDczLjQzNyAxNyBDIDczLjAzNyAxOS4yIDczLjUzNyAyMS4zIDc0LjgzNyAyMi43IEMgNzUuOTM3IDI0IDc3LjYzNyAyNC42IDc5LjUzNyAyNC42IEMgODIuODM3IDI0LjYgODQuNzM3IDIyLjUgODQuNzM3IDIyLjUgTCA4NC41MzcgMjMuNSBDIDg0LjQzNyAyMy45IDg0LjczNyAyNC4zIDg1LjEzNyAyNC4zIEwgODguNTM3IDI0LjMgQyA4OS4wMzcgMjQuMyA4OS41MzcgMjMuOSA4OS42MzcgMjMuNCBMIDkxLjYzNyAxMC42IEMgOTEuNjM3IDEwLjQgOTEuMzM3IDEwIDkwLjkzNyAxMCBaIE0gODUuNzM3IDE3LjIgQyA4NS4zMzcgMTkuMyA4My43MzcgMjAuOCA4MS41MzcgMjAuOCBDIDgwLjQzNyAyMC44IDc5LjYzNyAyMC41IDc5LjAzNyAxOS44IEMgNzguNDM3IDE5LjEgNzguMjM3IDE4LjIgNzguNDM3IDE3LjIgQyA3OC43MzcgMTUuMSA4MC41MzcgMTMuNiA4Mi42MzcgMTMuNiBDIDgzLjczNyAxMy42IDg0LjUzNyAxNCA4NS4xMzcgMTQuNiBDIDg1LjczNyAxNS4zIDg1LjkzNyAxNi4yIDg1LjczNyAxNy4yIFoiPjwvcGF0aD48cGF0aCBmaWxsPSIjMDA5Y2RlIiBkPSJNIDk1LjMzNyAzLjMgTCA5Mi4xMzcgMjMuNiBDIDkyLjAzNyAyNCA5Mi4zMzcgMjQuMyA5Mi43MzcgMjQuMyBMIDk1LjkzNyAyNC4zIEMgOTYuNDM3IDI0LjMgOTYuOTM3IDIzLjkgOTcuMDM3IDIzLjQgTCAxMDAuMjM3IDMuNSBDIDEwMC4zMzcgMy4xIDEwMC4wMzcgMi44IDk5LjYzNyAyLjggTCA5Ni4wMzcgMi44IEMgOTUuNjM3IDIuOCA5NS40MzcgMyA5NS4zMzcgMy4zIFoiPjwvcGF0aD48L3N2Zz4",

    // -----
    // Admin messages, from an order's display, viewing the PayPal transaction history.
    //
    'MODULE_PAYMENT_PAYPALR_TEXT_GETDETAILS_ERROR' => 'PayPal işlem ayrıntıları alınırken bir sorun oluştu.',
    'MODULE_PAYMENT_PAYPALR_NO_RECORDS' => '#%2$u numaralı sipariş için veritabanında \'%1$s\' kaydı bulunamadı.',
    'MODULE_PAYMENT_PAYPALR_EXTERNAL_ADDITION' => 'PayPal işlemleri ödeme modülünün işleyişi dışında eklendi. Siparişin durumunun doğru olduğunu kontrol edin!',

    // -----
    // Used during the admin's display of the payment transactions on an
    // order's detailed view.
    //
    'MODULE_PAYMENT_PAYPALR_NO_RECORDS_FOUND' => 'Veritabanında kayıtlı PayPal işlemi yok',

    'MODULE_PAYMENT_PAYPALR_TXN_TABLE_CAPTION' => 'PayPal İşlemleri',
    'MODULE_PAYMENT_PAYPALR_PAYMENTS_TABLE_CAPTION' => 'Tahsil Edilen Ödemeler',
    'MODULE_PAYMENT_PAYPALR_PAYMENTS_TABLE_NOTE' => 'Not: İadelerin işlem ücretleri PayPal tarafından geri alınır!',
    'MODULE_PAYMENT_PAYPALR_PAYMENTS_NONE' => 'Şu anda tahsil edilmiş ödeme yok.',
    'MODULE_PAYMENT_PAYPALR_PAYMENTS_TOTAL' => 'Tahsil Edilen Toplamlar:',
    'MODULE_PAYMENT_PAYPALR_NAME_EMAIL_ID' => 'Ödeyen Adı / E-posta / Ödeyen ID',
    'MODULE_PAYMENT_PAYPALR_PAYER_ID' => 'Ödeyen ID:',
    'MODULE_PAYMENT_PAYPALR_PAYER_STATUS' => 'Ödeyen Durumu:',
    'MODULE_PAYMENT_PAYPALR_PAYMENT_TYPE' => 'Ödeme Türü:',
    'MODULE_PAYMENT_PAYPALR_PAYMENT_STATUS' => 'Ödeme Durumu:',
    'MODULE_PAYMENT_PAYPALR_PENDING_REASON' => 'Bekleme Nedeni:',
    'MODULE_PAYMENT_PAYPALR_INVOICE' => 'Fatura:',
    'MODULE_PAYMENT_PAYPALR_PAYMENT_DATE' => 'Ödeme Tarihi:',
    'MODULE_PAYMENT_PAYPALR_GROSS_AMOUNT' => 'Brüt Tutar:',
    'MODULE_PAYMENT_PAYPALR_PAYMENT_FEE' => 'İşlem Ücreti:',
    'MODULE_PAYMENT_PAYPALR_SETTLE_AMOUNT' => 'Tahsil Edilen Tutar:',
    'MODULE_PAYMENT_PAYPALR_EXCHANGE_RATE' => 'Döviz Kuru:',

    'MODULE_PAYMENT_PAYPALR_TXN_TYPE' => 'İşlem Türü:',
    'MODULE_PAYMENT_PAYPALR_TXN_ID' => 'İşlem ID:',
    'MODULE_PAYMENT_PAYPALR_TXN_PARENT_TXN_ID' => 'Üst İşlem ID / İşlem ID:',
    'MODULE_PAYMENT_PAYPALR_ACTION' => 'İşlem',
        'MODULE_PAYMENT_PAYPALR_ACTION_DETAILS' => 'Ayrıntılar',
        'MODULE_PAYMENT_PAYPALR_ACTION_REAUTH' => 'Yeniden Yetkilendir',
        'MODULE_PAYMENT_PAYPALR_ACTION_VOID' => 'İptal Et',
        'MODULE_PAYMENT_PAYPALR_ACTION_CAPTURE' => 'Tahsil Et',
        'MODULE_PAYMENT_PAYPALR_ACTION_REFUND' => 'İade Et',
    'MODULE_PAYMENT_PAYPALR_TXN_STATUS' => 'İşlem Durumu',

    'MODULE_PAYMENT_PAYPALR_CONFIRM' => 'Onayla',
    'MODULE_PAYMENT_PAYPALR_DAYSTOSETTLE' => 'Tahsilata Kalan Gün:',
    'MODULE_PAYMENT_PAYPALR_AMOUNT' => 'Tutar:',
    'MODULE_PAYMENT_PAYPALR_CUSTOMER_NOTE' => 'Müşteri Notu:',
    'MODULE_PAYMENT_PAYPALR_DATE_CREATED' => 'Oluşturma Tarihi:',
    'MODULE_PAYMENT_PAYPALR_AMOUNT_RANGE' => '%1$s 1.00 ile %1$s %2$s arasında bir tutar girin.',
    'MODULE_PAYMENT_PAYPALR_NOTES' => 'Notlar:',

    // -----
    // Constants used in the "Details" modal.
    //
    'MODULE_PAYMENT_PAYPALR_DETAILS_TITLE' => 'PayPal İşlem Ayrıntıları (%s)',    //- %s is one of the following two strings
        'MODULE_PAYMENT_PAYPALR_DETAILS_TYPE_PAYPAL' => 'PayPal Cüzdanı',
        'MODULE_PAYMENT_PAYPALR_DETAILS_TYPE_CARD' => 'Kredi Kartı',
    'MODULE_PAYMENT_PAYPALR_BUYER_INFO' => 'Alıcı Bilgileri',
    'MODULE_PAYMENT_PAYPALR_PAYER_NAME' => 'Ödeyen Adı:',
    'MODULE_PAYMENT_PAYPALR_PAYER_EMAIL' => 'Ödeyen E-posta:',
    'MODULE_PAYMENT_PAYPALR_BUSINESS_NAME' => 'Firma Adı:',
    'MODULE_PAYMENT_PAYPALR_ADDRESS_NAME' => 'Teslim Alacak Kişi:',
    'MODULE_PAYMENT_PAYPALR_ADDRESS_STREET' => 'Adres:',
    'MODULE_PAYMENT_PAYPALR_ADDRESS_CITY' => 'Şehir:',
    'MODULE_PAYMENT_PAYPALR_ADDRESS_STATE' => 'İl:',
    'MODULE_PAYMENT_PAYPALR_ADDRESS_ZIP' => 'Posta Kodu:',
    'MODULE_PAYMENT_PAYPALR_ADDRESS_COUNTRY' => 'Ülke:',
    'MODULE_PAYMENT_PAYPALR_SELLER_INFO' => 'Satıcı Bilgileri',
    'MODULE_PAYMENT_PAYPALR_CART_ITEMS' => 'Sepetteki ürünler:',
    'MODULE_PAYMENT_PAYPALR_MERCHANT_NAME' => 'Satıcı Adı:',
    'MODULE_PAYMENT_PAYPALR_MERCHANT_EMAIL' => 'Satıcı E-posta:',
    'MODULE_PAYMENT_PAYPALR_MERCHANT_ID' => 'Üye İşyeri ID:',
    'MODULE_PAYMENT_PAYPALR_SELLER_PROTECTION' => 'Satıcı Koruması:',
    'MODULE_PAYMENT_PAYPALR_PROCESSOR_RESPONSE' => 'İşlemci Yanıtı:',
        'MODULE_PAYMENT_PAYPALR_AVS_CODE' => 'AVS Kodu (%s)',
        'MODULE_PAYMENT_PAYPALR_RESPONSE_CODE' => 'Yanıt Kodu (%s)',
        'MODULE_PAYMENT_PAYPALR_CVV_CODE' => 'CVV Kodu (%s)',
    'MODULE_PAYMENT_PAYPALR_AUTH_RESULT' => 'Kimlik Doğrulama Sonucu:',
        'MODULE_PAYMENT_PAYPALR_LIABILITY' => 'Sorumluluk Devri (%s)',
        'MODULE_PAYMENT_PAYPALR_AUTH_STATUS' => 'Kimlik Doğrulama Durumu (%s)',
        'MODULE_PAYMENT_PAYPALR_ENROLL_STATUS' => 'Kayıt Durumu (%s)',
    'MODULE_PAYMENT_PAYPALR_AMOUNT_MISMATCH' => 'Sipariş Tutarı Uyuşmazlığı: %s',    //- %s is the base order-calculation amount/currency-code
    'MODULE_PAYMENT_PAYPALR_CALCULATED_AMOUNT' => 'Hesaplanan Tutar:',
    'MODULE_PAYMENT_PAYPALR_INVOICE_NUMBER' => 'Fatura No:',

    // -----
    // Constants used in the "Refunds" modal.
    //
    'MODULE_PAYMENT_PAYPALR_REFUND_TITLE' => 'Bir Ödemeyi İade Et',
    'MODULE_PAYMENT_PAYPALR_REFUND_INSTRUCTIONS' => 'Tahsil edilmiş bir ödemenin tamamını veya bir kısmını iade edebilirsiniz.',
        'MODULE_PAYMENT_PAYPALR_REFUND_NOTE1' => '<em>Tam</em> iade, tahsil edilen ödemenin henüz iade edilmemiş kalan bakiyesinin tamamını iade eder.',
        'MODULE_PAYMENT_PAYPALR_REFUND_NOTE2' => '<em>Kısmi</em> iade, tahsil edilen ödemenin bir kısmını iade eder.',
        'MODULE_PAYMENT_PAYPALR_REFUND_NOTE3' => 'İade edilmemiş kalan bakiyeye kadar birden fazla <em>kısmi</em> iade yapabilirsiniz.',
    'MODULE_PAYMENT_PAYPALR_REFUND_CAPTURE_ID' => 'Tahsilat İşlem ID:',
    'MODULE_PAYMENT_PAYPALR_REMAINING_TO_REFUND' => 'İade Edilebilecek Kalan:',
    'MODULE_PAYMENT_PAYPALR_REFUND_AMOUNT' => 'İade Edilecek Tutar:',
    'MODULE_PAYMENT_PAYPALR_REFUND_FULL' => 'Tam İade?',
    'MODULE_PAYMENT_PAYPALR_REFUND_DEFAULT_MESSAGE' => 'Mağaza yöneticisi tarafından iade edildi.',

    'MODULE_PAYMENT_PAYPALR_REFUND_PARAM_ERROR' => 'Bu sipariş için ödeme iade edilmeye çalışılırken geçersiz parametreler verildi (CP %u); lütfen tekrar deneyin.',
    'MODULE_PAYMENT_PAYPALR_REFUND_ERROR' => 'İşlem iade edilirken bir sorun oluştu.',

    'MODULE_PAYMENT_PAYPALR_REFUND_COMPLETE' => '%s tutarında bir iade tamamlandı.',

    // -----
    // Constants used in the "Re-Authorize" modal.
    //
    'MODULE_PAYMENT_PAYPALR_REAUTH_TITLE' => 'Bir Siparişi Yeniden Yetkilendir',
    'MODULE_PAYMENT_PAYPALR_REAUTH_INSTRUCTIONS' => 'Fonların hâlâ kullanılabilir olduğundan emin olmak için, ilk üç günlük garanti süresi dolduktan sonra bir ödemeyi yeniden yetkilendirebilirsiniz.',
        'MODULE_PAYMENT_PAYPALR_REAUTH_NOTE1' => '29 günlük yetkilendirme süresi içinde, önceki yetkilendirmenin 3 günlük garanti süresi dolduktan sonra birden fazla yeniden yetkilendirme yapabilirsiniz.',
        'MODULE_PAYMENT_PAYPALR_REAUTH_NOTE2' => 'Asıl yetkilendirme tarihinden bu yana 30 gün geçtiyse, asıl yetkilendirmeyi yenilemek yerine yeni bir yetkili ödeme oluşturmalısınız.',
        'MODULE_PAYMENT_PAYPALR_REAUTH_NOTE3' => 'Yeniden yetkilendirilen bir ödemenin de üç günlük yeni bir garanti süresi vardır.',
        'MODULE_PAYMENT_PAYPALR_REAUTH_NOTE4' => 'Yetkili bir ödemeyi, asıl yetkili tutarın (%s) %%115\'ine kadar <em>bir kez</em> yeniden yetkilendirebilirsiniz; artış 75 USD\'yi geçemez.',

    'MODULE_PAYMENT_PAYPALR_REAUTH_ORIGINAL' => 'Asıl Tutar:',
    'MODULE_PAYMENT_PAYPALR_REAUTH_NEW_AMOUNT' => 'Yetkili Tutar:',
    'MODULE_PAYMENT_PAYPALR_REAUTH_DAYS_FROM_LAST' => 'Son Yetkilendirmeden Bu Yana Geçen Gün:',
    'MODULE_PAYMENT_PAYPALR_REAUTH_NOT_POSSIBLE' => 'Bir garanti süresi aktif olduğu için sipariş yeniden yetkilendirilemez.',

    'MODULE_PAYMENT_PAYPALR_REAUTH_PARAM_ERROR' => 'Bu sipariş yeniden yetkilendirilmeye çalışılırken geçersiz parametreler verildi (CP %u); lütfen tekrar deneyin.',
    'MODULE_PAYMENT_PAYPALR_REAUTH_ERROR' => 'İşlem yetkilendirilirken bir sorun oluştu.',
    'MODULE_PAYMENT_PAYPALR_REAUTH_TOO_SOON' => 'Yeniden yetkilendirme, asıl yetkilendirme tarihinden itibaren 4. gün ile 29. gün arasında yalnızca bir kez yapılabilir.',

    'MODULE_PAYMENT_PAYPALR_REAUTH_COMPLETE' => '%s tutarında bir yeniden yetkilendirme tamamlandı.',

    // -----
    // Constants used in the "Capture" modal.
    //
    'MODULE_PAYMENT_PAYPALR_CAPTURE_TITLE' => 'Bir Yetkilendirmeyi Tahsil Et',
    'MODULE_PAYMENT_PAYPALR_CAPTURE_INSTRUCTIONS' => 'Bu siparişin bekleyen fonlarının tamamını veya bir kısmını tahsil etmek için aşağıya &quot;Tutar&quot; girin, bunun sipariş için <b>son</b> tahsilat olup olmadığını belirtin ve &quot;Tahsil Et&quot; düğmesine tıklayın.',
    'MODULE_PAYMENT_PAYPALR_CAPTURE_FINAL_TEXT' => 'Son Tahsilat mı?',
    'MODULE_PAYMENT_PAYPALR_CAPTURE_REMAINING' => 'Kalan fonlar tahsil edilsin mi?',
    'MODULE_PAYMENT_PAYPALR_CAPTURED_SO_FAR' => 'Önceden Tahsil Edilen:',
    'MODULE_PAYMENT_PAYPALR_REMAINING_TO_CAPTURE' => 'Tahsil Edilecek Kalan:',
    'MODULE_PAYMENT_PAYPALR_CAPTURE_DEFAULT_MESSAGE' => 'Siparişiniz için teşekkür ederiz.',

    'MODULE_PAYMENT_PAYPALR_CAPTURE_PARAM_ERROR' => 'Bu sipariş için fon tahsil edilmeye çalışılırken geçersiz parametreler verildi (CP %u); lütfen tekrar deneyin.',
    'MODULE_PAYMENT_PAYPALR_CAPTURE_ERROR' => 'İşlem tahsil edilirken bir sorun oluştu.',
    'MODULE_PAYMENT_PAYPALR_CAPTURE_AMOUNT' => 'Kalan fonları tahsil etmiyorsanız tahsil edilen tutar sıfırdan büyük olmalıdır.',

    'MODULE_PAYMENT_PAYPALR_CAPTURE_NO_REMAINING' => 'Bu siparişin tüm yetkili fonları başarıyla tahsil edildi.',
    'MODULE_PAYMENT_PAYPALR_CAPTURE_COMPLETE' => '#%u numaralı siparişin ödemesi tahsil edildi.',
    'MODULE_PAYMENT_PAYPALR_PARTIAL_CAPTURE' => 'Kısmen tahsil edildi.',
    'MODULE_PAYMENT_PAYPALR_FINAL_CAPTURE' => 'Son tahsilat.',

    // -----
    // Constants used in the "Void" modal.
    //
    'MODULE_PAYMENT_PAYPALR_VOID_TITLE' => 'Bir Yetkilendirmeyi İptal Et',
    'MODULE_PAYMENT_PAYPALR_VOID_INSTRUCTIONS' => 'Bu işlemi iptal etmek için &quot;Yetkilendirme ID&quot; değerini aşağıdaki alana girin/kopyalayın ve &quot;İptal Et&quot; düğmesine tıklayın.',
    'MODULE_PAYMENT_PAYPALR_VOID_AUTH_ID' => 'Yetkilendirme ID:',
    'MODULE_PAYMENT_PAYPALR_VOID_DEFAULT_MESSAGE' => 'İşlem iptal edildi.',

    'MODULE_PAYMENT_PAYPALR_VOID_PARAM_ERROR' => 'Bu sipariş için bir yetkilendirme iptal edilmeye çalışılırken geçersiz parametreler verildi; lütfen tekrar deneyin.',
    'MODULE_PAYMENT_PAYPALR_VOID_BAD_AUTH_ID' => 'Yalnızca siparişin <em>birincil</em> yetkilendirmesi iptal edilebilir; lütfen tekrar deneyin.',
    'MODULE_PAYMENT_PAYPALR_VOID_ERROR' => 'İşlem iptal edilirken bir sorun oluştu.',
    'MODULE_PAYMENT_PAYPALR_VOID_MEMO' => 'İşlem %1$s tarafından iptal edildi.',
    'MODULE_PAYMENT_PAYPALR_VOID_INVALID_TXN_ID' => 'Girdiğiniz işlem ID (%1$s) bulunamadı; lütfen tekrar deneyin.',
    'MODULE_PAYMENT_PAYPALR_VOID_COMPLETE' => '#%u numaralı siparişin ödeme yetkilendirmesi iptal edildi.',
];

if (IS_ADMIN_FLAG === true) {
    $define['MODULE_PAYMENT_PAYPALR_TEXT_ADMIN_DESCRIPTION'] =
        '<b>PayPal Ödeme (RESTful)</b>, v%s<br><br>' .   //- %s is filled in with the current module version
        '<a href="https://www.paypal.com/login" rel="noopener noreferrer" target="_blank">PayPal <b>işletme</b> hesabınızı yönetin</a><br><br>' .
        '<b>Yapılandırma talimatları:</b><br>' .
        '<ol>
            <li><a href="https://github.com/lat9/paypalr/wiki/Creating-PayPal-Credentials" rel="noopener noreferrer" target="_blank">PayPal kimlik bilgilerinizi oluşturun.</a></li>
            <li><a href="https://github.com/lat9/paypalr/wiki/Configuring-the-Payment-Module" rel="noopener noreferrer" target="_blank">Modülün ek ayarlarını yapılandırın.</a></li>
         </ol>' .
        '<p>Ek bilgi için ödeme modülünün GitHub Wiki <a href="https://github.com/lat9/paypalr/wiki" rel="noopener noreferrer" target="_blank">makalelerine</a> bakın.</p>';
}

return $define;
