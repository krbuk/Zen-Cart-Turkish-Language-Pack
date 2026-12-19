<?php
/**
 * @copyright Copyright 2003-2024 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: mc12345678 2023 Jul 09 Modified in v2.0.0-alpha1 $
*/

$define = [
    'HEADING_TITLE' => 'İndirim Yöneticisi (Salemaker)',
    'SUBHEADING_TITLE' => 'İndirim Yöneticisi Kullanım İpuçları:',
    'INFO_TEXT' => '<ul>
                      <li>
                        İndirim ve Fiyat Aralığı için ondalık ayracı olarak her zaman nokta \'.\' kullanın.
                      </li>
                      <li>
                        Tutarları, ürün oluştururken/düzenlerken kullandığınız para biriminde girin.
                      </li>
                      <li>
                        İndirim alanlarına düşülecek bir tutar veya yüzde ya da yeni bir fiyat
                        girebilirsiniz. (örn. tüm fiyatlardan 5.00 TL düş, tüm fiyatlardan %10 düş
                        veya tüm fiyatları 25.00 TL yap)
                      </li>
                      <li>
                        Bir fiyat aralığı girmek, etkilenecek ürünleri sınırlar. (örn.
                        yalnızca 50.00 TL ile 150.00 TL arasındaki ürünler)
                      </li>
                      <li>
                        Bir ürün özel fiyatlıysa <i>ve</i> bu indirime de tabiyse uygulanacak işlemi seçmelisiniz:
                        <ul>
                          <li>
                            <strong>Özel Fiyatı Yok Say - Ürün Fiyatına Uygula ve Özel Fiyatın Yerine Geç</strong><br>
                            İndirim, ürünün normal fiyatına uygulanır.
                            (örn. Normal fiyat 10.00 TL, Özel fiyat 9.50 TL, İndirim Koşulu %10.
                            Ürünün son fiyatı indirimde 9.00 TL olarak gösterilir. Özel fiyat yok sayılır.)
                          </li>
                          <li>
                            <strong>İndirim Koşulunu Yok Say - Özel Fiyat Varsa İndirim Uygulanmaz</strong><br>
                            İndirim, Özel Fiyatlı ürünlere uygulanmaz. Özel fiyat, indirimden bağımsız
                            olarak gösterilir. (örn. Normal fiyat 10.00 TL, Özel fiyat 9.50 TL,
                            İndirim Koşulu %10. Ürünün son fiyatı indirimde 9.50 TL olarak gösterilir.
                            İndirim Koşulu yok sayılır.)
                          </li>
                          <li>
                            <strong>İndirimi Özel Fiyata Uygula - Aksi Halde Fiyata Uygula</strong><br>
                            İndirim, Özel fiyata uygulanır. Bileşik bir fiyat gösterilir.
                            (örn. Normal fiyat 10.00 TL, Özel fiyat 9.50 TL, İndirim Koşulu %10. Ürünün
                            son fiyatı 8.55 TL olarak gösterilir. Özel fiyattan ek %10 indirim.)
                          </li>
                        </ul>
                      </li>
                      <li>
                        Başlangıç Tarihi boş bırakılırsa indirim hemen başlar.
                      </li>
                      <li>
                        İndirimin süresinin dolmasını istemiyorsanız Bitiş Tarihini boş bırakın.</li>
                      <li>
                        Bir kategoriyi işaretlemek alt kategorilerini de otomatik olarak dahil eder.
                      </li>
                    </ul>',
];

return $define;
