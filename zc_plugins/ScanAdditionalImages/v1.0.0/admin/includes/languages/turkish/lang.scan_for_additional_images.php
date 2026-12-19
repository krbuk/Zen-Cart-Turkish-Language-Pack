<?php

$define = [
    'HEADING_TITLE' => 'Veritabanına Yüklenecek Ek Ürün Resimlerini Tara',
    'TEXT_MAIN' => 'Zen Cart "ek" ürün resimlerini şöyle yönetir: ürüne bir "ana" resim atanır, ardından yanında gösterilecek ek resimler ayrıca atanır.<br>
Bir ürüne ek resim atamanın iki yolu vardır:<br>
1) Doğrudan Yönetim panelindeki ürün düzenleme sayfasında, her seferinde bir ürün için; dosya adını düşünmeden veya resim dosyalarını bir desene göre yeniden adlandırmadan ek resim yükleyebilir (ve silebilirsiniz). Bunun için <strong>Yönetim-&gt;Yapılandırma-&gt;Resimler-&gt;Ek Resimler dosya adı eşleştirme deseni</strong> ayarının <strong>Veritabanı</strong> olması gerekir.<br>
2) FTP ile, tüm ek resim dosya adlarını belirlenmiş bir <a href="https://docs.zen-cart.com/user/images/image_filename_conventions/" target="_blank">adlandırma kuralına</a> göre adlandırarak ve bu desenlerin mağazada o ürün için gösterilecek ek resimleri otomatik seçmesine izin vererek.<br><br>
Bu araç, daha önce yüklediğiniz resimler için resim klasörünüzü/alt klasörlerini tarayıp bunları veritabanına ekleyerek ve eşleşen ürünlere atayarak 2. yöntemden 1. yönteme geçiş yapmak için tasarlanmıştır.<br>
Ana ürün resminin adını (örn. ana-urun-resmim.jpg) referans alır ve <a href="https://docs.zen-cart.com/user/images/image_filename_conventions/" target="_blank">son ekleri eşleşen adlara</a> sahip bulduğu diğer resimleri (örn. ana-urun-resmim_herhangimetin.jpg) o ürüne ek resim olarak atar.<br>
Tüm ürün resmi yönetiminin yönetim panelindeki ürün düzenleme sayfasından yapılabilmesi için veritabanı kayıtları oluşturulur.<br>Hiçbir resim değiştirilmez veya yüklenmez.',
    'TEXT_TIP_1' => 'İpucu: Bu aracı birden fazla kez çalıştırabilirsiniz. Yinelenen ürün-resim atamalarını atlar, bu nedenle daha sonra daha fazla resim eklerseniz (örneğin bir tedarikçi güncelleme gönderdiğinde) yeniden çalıştırmak güvenlidir ... ancak aracın yalnızca dosya adları adlandırma kurallarına uyan resimleri aldığını unutmayın (yukarıdaki bağlantılara bakın).',
    'TEXT_STEP_1' => 'Adım 1: Verilerinizi Yedekleyin',
    'TEXT_STEP_1_DETAIL' => 'Devam etmeden önce veritabanınızın ve resimlerinizin tam yedeğine sahip olduğunuzdan emin olun. Bu araç veri silmez, ancak her şeyin yedeğini almak için şimdi iyi bir zaman.',
    'TEXT_STEP_2' => 'Adım 2: Taramayı Başlatın',
    'TEXT_STEP_2_DETAIL' => 'Tarama işlemini başlatmak için aşağıdaki "Taramayı Başlat" düğmesine tıklayın.',
    'TEXT_STEP_3' => 'Adım 3: Tamamlanma',
    'TEXT_STEP_3_DETAIL' => 'İşlem tamamlandığında bunu Mesaj Günlüğü alanında göreceksiniz. Ardından ürün ve kategori resimlerinizin mağazada doğru göründüğünü kontrol edin.<br><br>
Unutmayın, veritabanında izlenen bu resimleri kullanmak için <strong>Yönetim-&gt;Yapılandırma-&gt;Resimler-&gt;Ek Resimler dosya adı eşleştirme deseni</strong> ayarı <strong>Veritabanı</strong> olmalıdır; bu aracı ilk kez çalıştırıyorsanız bu ayarı değiştirmeyi unutmayın, aksi halde Yönetim panelindeki ürün düzenleme sayfasında Ek Resimleri yönetemezsiniz.',
    'BUTTON_START_SCANNING' => 'Taramayı Başlat',
    'TEXT_SETTINGS' => 'Ayarlar',
    'TEXT_TOGGLE_SECTION' => '(Bölümü Aç/Kapat)',
    'TEXT_START_AT' => 'Başlangıç (varsayılan 0)',
    'TEXT_BATCH_SIZE' => 'Grup Boyutu (varsayılan 10, en fazla 50)',
    'TEXT_SETTINGS_HELP' => 'Yalnızca gerekirse değiştirin. Değerler <strong>Taramayı Başlat</strong> düğmesine bastığınızda bir kez okunur. Küçük grup boyutları daha verimlidir ve zaman aşımlarını önler.',
    'TEXT_PROGRESS' => 'İlerleme',
    'TEXT_TOTAL_PRODUCTS_WITH_IMAGES' => 'Resmi olan toplam ürün',
    'TEXT_CUMULATIVE_PROCESSED' => 'Toplam işlenen',
    'TEXT_CUMULATIVE_INSERTED' => 'Eklenen toplam ek resim',
    'TEXT_PRODUCTS_REMAINING' => 'Taranacak kalan ürün',
    'TEXT_THIS_BATCH_FOUND' => 'Bu Grup - Bulunan Kayıt',
    'TEXT_THIS_BATCH_INSERTED' => 'Bu Grup - Eklenen Resim',
    'TEXT_MESSAGE_LOG' => 'Mesaj Günlüğü',
    'TEXT_RUNNING' => 'Çalışıyor...',
    'TEXT_IDLE' => 'Boşta',

    'TEXT_STARTED_WITH' => 'Başlatıldı: start_at=',
    'TEXT_WITH_BATCH_SIZE' => 'batch_size=',
    'ERROR_EMPTY_RESPONSE' => 'Boş/geçersiz yanıt (2xx). İptal ediliyor.',
    'TEXT_ERROR' => 'HATA: ',
    'TEXT_SERVER_ENDED' => 'Sunucu sonlandırma istedi.',
    'TEXT_MISSING_RESPONSE' => 'Yanıtta kalan değeri yok. İptal ediliyor.',
    'TEXT_WARNING' => 'UYARI: ',

    'TEXT_STATUS_FOUND' => 'Grup tamamlandı. Bulunan: ',
    'TEXT_STATUS_PRODUCTS' => 'İncelenen ürün: ',
    'TEXT_STATUS_IMAGES' => 'Eklenen resim: ',
    'TEXT_STATUS_REMAINING' => 'Kalan: ',

    'TEXT_COMPLETED' => 'Tüm işlem tamamlandı (kalan = 0).',
    'TEXT_NETWORK_ERROR' => 'Ağ hatası, zaman aşımı veya istek iptal edildi (HTTP Hatası). Daha küçük grup boyutları deneyin.',
    'TEXT_HTTP_ERROR' => 'HTTP Hatası ',
    'TEXT_CANCELLED' => 'Kullanıcı tarafından iptal edildi.',
];

return $define;
