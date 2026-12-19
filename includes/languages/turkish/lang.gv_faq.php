<?php
$define = [
    'NAVBAR_TITLE' => TEXT_GV_NAME . ' SSS',
    'HEADING_TITLE' => TEXT_GV_NAME . ' SSS',
    'TEXT_INFORMATION' => '<a id="Top"></a>
  <a href="' . zen_href_link(FILENAME_GV_FAQ, 'faq_item=1') . '">' . TEXT_GV_NAMES . ' Satın Alma</a><br>
  <a href="' . zen_href_link(FILENAME_GV_FAQ, 'faq_item=2') . '">' . TEXT_GV_NAMES . ' Nasıl Gönderilir</a><br>
  <a href="' . zen_href_link(FILENAME_GV_FAQ, 'faq_item=3') . '">' . TEXT_GV_NAMES . ' ile Alışveriş</a><br>
  <a href="' . zen_href_link(FILENAME_GV_FAQ, 'faq_item=4') . '">' . TEXT_GV_NAMES . ' Kullanma</a><br>
  <a href="' . zen_href_link(FILENAME_GV_FAQ, 'faq_item=5') . '">Sorun oluştuğunda</a><br>
',
    'SUB_HEADING_TITLE_1' => TEXT_GV_NAMES . ' Satın Alma',
    'SUB_HEADING_TEXT_1' => TEXT_GV_NAMES . ' mağazamızdaki diğer ürünler gibi satın alınır. Ödemesini
  mağazanın standart ödeme yöntem(ler)iyle yapabilirsiniz.
  Satın alındıktan sonra ' . TEXT_GV_NAME . ' değeri kişisel
  ' . TEXT_GV_NAME . ' bakiyenize eklenir. ' . TEXT_GV_NAME . ' bakiyenizde tutar varsa,
  bu tutarın Hesabım sayfasında gösterildiğini ve ' . TEXT_GV_NAME . ' tutarını
  e-posta ile birine gönderebileceğiniz bir sayfaya bağlantı bulunduğunu göreceksiniz.',
    'SUB_HEADING_TITLE_2' => TEXT_GV_NAMES . ' Nasıl Gönderilir',
    'SUB_HEADING_TEXT_2' => 'Hesabım sayfasından ' . TEXT_GV_NAME . ' gönderebilirsiniz.
  ' . TEXT_GV_NAME . ' gönderirken şunları belirtmeniz gerekir:
  ' . TEXT_GV_NAME . ' göndereceğiniz kişinin adı;
  ' . TEXT_GV_NAME . ' göndereceğiniz kişinin e-posta adresi;
  Göndermek istediğiniz tutar (' . TEXT_GV_NAME . ' bakiyenizdeki tutarın tamamını
  göndermek zorunda olmadığınızı unutmayın.),
  E-postada görünecek isteğe bağlı kısa bir mesaj;
  Lütfen tüm bilgileri doğru girdiğinizden emin olun; yine de e-posta
  gönderilmeden önce bu bilgileri istediğiniz kadar değiştirme fırsatınız
  olacaktır.',
    'SUB_HEADING_TITLE_3' => TEXT_GV_NAMES . ' ile Alışveriş',
    'SUB_HEADING_TEXT_3' => TEXT_GV_NAME . ' bakiyenizde tutar varsa, bu tutarı mağazamızdaki
  diğer ürünleri satın almak için kullanabilirsiniz. Ödeme aşamasında bakiyenizi
  gösteren ek bir kutu görünecektir. ' . TEXT_GV_NAME . ' bakiyenizden kullanmak istediğiniz tutarı girin.
  Lütfen dikkat: ' . TEXT_GV_NAME . ' bakiyeniz alışverişinizin tutarını karşılamaya
  yetmiyorsa yine de başka bir ödeme yöntemi seçmeniz gerekecektir.
  ' . TEXT_GV_NAME . ' bakiyeniz alışverişinizin toplam tutarından fazlaysa,
  kalan tutar ileride kullanmanız için ' . TEXT_GV_NAME . ' bakiyenizde
  kalacaktır.',
    'SUB_HEADING_TITLE_4' => TEXT_GV_NAMES . ' Kullanma',
    'SUB_HEADING_TEXT_4' => 'E-posta ile bir ' . TEXT_GV_NAME . ' alırsanız, e-postada ' . TEXT_GV_NAME . '
  gönderen kişinin bilgileri ve kısa bir mesajı yer alır. E-postada ayrıca
  ' . TEXT_GV_NAME . ' ' . TEXT_GV_REDEEM . ' da bulunur. İleride başvurmak için bu e-postanın
  çıktısını almanız iyi bir fikir olabilir. ' . TEXT_GV_NAME . ' iki
  yoldan biriyle kullanılabilir:<br><br>
  1. E-postada bu amaçla verilen bağlantıya tıklayarak.
  Bu sizi mağazanın ' . TEXT_GV_NAME . ' Kullan sayfasına götürür. ' . TEXT_GV_NAME . ' doğrulanıp
  ' . TEXT_GV_NAME . ' bakiyenize eklenmeden önce bir hesap oluşturmanız istenecektir.
  Ardından bu tutarı mağazamızdaki herhangi bir ürünü satın almak için kullanabilirsiniz.<br><br>
  2. Ödeme işlemi sırasında, ödeme yöntemini seçtiğiniz sayfada
bir ' . TEXT_GV_REDEEM . ' girmeniz için bir kutu bulunur. ' . TEXT_GV_REDEEM . ' buraya girin ve
Kullan düğmesine tıklayın. Kod
 doğrulanır ve tutar ' . TEXT_GV_NAME . ' bakiyenize eklenir. Ardından bu tutarı mağazamızdaki herhangi bir ürünü satın almak için kullanabilirsiniz.',
    'SUB_HEADING_TITLE_5' => 'Sorun oluştuğunda.',
    'SUB_HEADING_TEXT_5' => TEXT_GV_NAME . ' sistemiyle ilgili tüm sorularınız için lütfen
  <a href="' . zen_href_link(FILENAME_CONTACT_US) . '">İletişim</a> sayfamızdan mağazayla iletişime geçin. Sorunu tam olarak çözebilmemiz için
 lütfen sorunla ilgili mümkün olduğunca fazla bilgi verin.',
    'SUB_HEADING_TITLE_0' => '',
    'SUB_HEADING_TEXT_0' => 'Lütfen yukarıdaki sorulardan birini seçin.',
    'TEXT_GV_REDEEM_INFO' => 'Lütfen ' . TEXT_GV_NAME . ' kullanım kodunuzu girin: ',
    'TEXT_GV_REDEEM_ID' => 'Kullanım Kodu:',
];

return $define;
