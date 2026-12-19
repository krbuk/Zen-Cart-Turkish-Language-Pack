<?php
/**
 * @copyright Copyright 2003-2022 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: torvista 2022 Jun 12 New in v1.5.8-alpha $
*/

$define = [
    'HEADING_TITLE' => 'Yönetici Etkinlik Günlüğü Yöneticisi',
    'HEADING_SUB1' => 'Günlükleri İncele veya Dışa Aktar',
    'HEADING_SUB2' => 'Günlük Geçmişini Temizle',
    'TEXT_ACTIVITY_EXPORT_FORMAT' => 'Dışa Aktarma Dosya Biçimi:',
    'TEXT_ACTIVITY_EXPORT_FILENAME' => 'Dışa Aktarma Dosya Adı:',
    'TEXT_ACTIVITY_EXPORT_SAVETOFILE' => 'Sunucuda bir dosyaya kaydedilsin mi? (aksi halde doğrudan bu pencereden indirilmek üzere aktarılır)',
    'TEXT_ACTIVITY_EXPORT_DEST' => 'Hedef: ',
    'SUCCESS_EXPORT_ADMIN_ACTIVITY_LOG' => 'Dışa aktarma tamamlandı. ',
    'FAILURE_EXPORT_ADMIN_ACTIVITY_LOG' => 'UYARI: Dışa aktarma başarısız. Dosyaya yazılamadı: ',
    'TEXT_INSTRUCTIONS' => '<u>TALİMATLAR</u><br>
Bu sayfayı Zen Cart&reg; Yönetici Kullanıcı Erişim Etkinliğinizi arşivlemek için bir CSV dosyasına aktarmak amacıyla kullanabilirsiniz.<br>
Siteniz saldırıya uğrarsa dolandırıcılık soruşturmalarında kullanmak üzere bu verileri saklamalısınız. Bu, PCI Uyumluluğu için bir gerekliliktir.<br>
<ol>
<li>Görüntülemeyi mi yoksa bir dosyaya aktarmayı mı istediğinizi seçin.</li>
<li>Bir dosya adı girin. (şunlardan biriyle bitmelidir: .csv .txt .htm .html .xml)</li>
<li>Devam etmek için Kaydet\'e tıklayın.</li>
<li>Tarayıcınızın sunduğu seçeneğe göre dosyayı kaydetmeyi veya açmayı seçin.</li></ol>
',
    'TEXT_INFO_ADMIN_ACTIVITY_LOG' => '<strong>Yönetici Etkinlik Günlüğü tablosunu veritabanından boşalt<br>UYARI: Bu güncellemeyi çalıştırmadan önce VERİTABANINIZI MUTLAKA YEDEKLEYİN!</strong><br>Yönetici Etkinlik Günlüğü, Yönetim panelindeki etkinlikleri kaydeden bir izleme yöntemidir. <br>Doğası gereği çok hızlı büyüyebilir ve zaman zaman temizlenmesi gerekir.<br>50.000 kayda veya 60 güne ulaşıldığında (hangisi önce gelirse) uyarı verilir.<br><span class="alert">NOT: PCI Uyumluluğu için yönetici etkinlik günlüğü geçmişini 12 ay boyunca saklamanız gerekir.<br>Günlük verilerini temizlemeden *ÖNCE* yukarıdan CSV\'YE AKTAR seçeneğini seçip Kaydet\'e tıklayarak günlüklerinizi arşivlemeniz en iyisidir.</span>',
    'TEXT_ADMIN_LOG_PLEASE_CONFIRM_ERASE' => '<strong><span class="alert">UYARI!: Veritabanınızdan *önemli* denetim kayıtlarını SİLMEK üzeresiniz.</span></strong><br>Devam etmeden ÖNCE veritabanınızın güvenilir bir YEDEĞİNE sahip olduğunuzu doğrulamalısınız.<br>Devam ederek bu bilgilerin silineceğini kabul eder ve bu verilerle ilgili yasal sorumluluklarınızı anladığınızı onaylarsınız.<br><br>Sorumluluklarımı anlıyorum ve Sıfırla\'ya tıklayarak silme işlemine devam etmek istiyorum:<br>',
    'SUCCESS_CLEAN_ADMIN_ACTIVITY_LOG' => 'Yönetici Etkinlik günlüğünün silinmesi <strong>tamamlandı</strong>',
    'TEXT_NO_RECORDS_FOUND' => 'Seçtiğiniz filtreyle kayıt bulunamadı.',
    'TEXT_EXPORTFORMAT0' => 'HTML olarak dışa aktar (ekranda görüntülemek için ideal)',
    'TEXT_EXPORTFORMAT1' => 'CSV\'ye aktar (elektronik tablolara aktarmak için ideal)',
    'TEXT_EXPORTFORMAT2' => 'TXT\'ye aktar',
    'TEXT_EXPORTFORMAT3' => 'XML\'e aktar',
    'TEXT_ACTIVITY_EXPORT_FILTER' => 'Hangi günlük verilerini görmek istiyorsunuz?',
    'TEXT_EXPORTFILTER0' => 'Önem düzeyinden bağımsız olarak tüm kayıtlı veriler.',
    'TEXT_EXPORTFILTER1' => 'BİLGİ - Genel kayıtlı bilgiler',
    'TEXT_EXPORTFILTER2' => 'DUYURU - Düzenli olarak incelenmesi gereken önemli bilgiler',
    'TEXT_EXPORTFILTER3' => 'UYARI - Günlük olarak incelenmesi gereken etkinlikler',
    'TEXT_EXPORTFILTER4' => 'Hem DUYURU hem UYARI (inceleme için yaygın kombinasyon).',
    'TEXT_ACTIVITY_EXPORT_FILTER_USER' => 'Yönetici Kullanıcıya Göre Filtrele:',
    'TEXT_EXPORTFILTER_USER' => 'Tüm Yönetici Kullanıcılar',
    'TEXT_INTERPRETING_LOG_DATA' => '<p><strong>Günlük verilerinin yorumlanması</strong></p><ul>
<li><strong>Önem düzeyi</strong> - Günlük kayıt standartları önem düzeylerini genellikle şöyle tanımlar:
  <ul>
  <li><strong>INFO</strong> genel etkinliği ifade eder. Dikkat çekici ayrıntılar içerebilir veya içermeyebilir.</li>
  <li><strong>NOTICE</strong> daha yüksek yetki kullanıldığını gösteren etkinlikleri ifade eder; yeni yönetici kullanıcıları oluşturma veya yeni ödeme modülleri ekleme gibi işlemleri içerebilir. Ayrıca web sayfasında gönderilen verilerin, mutsuz çalışanlar veya sitenize sızan biri tarafından ürünlerinize/kategorilerinize/sayfalarınıza kötü amaçlı içerik eklendiği durumlarda olduğu gibi, script etiketleri veya gömülü iframe\'ler gibi potansiyel olarak riskli içerik barındırdığı durumları da vurgular. Bunlar yetkisiz etkinlik gibi anormallikler açısından düzenli olarak incelenmelidir.</li>
  <li><strong>WARNING</strong> ödeme modüllerinin kaldırılması veya yönetici kullanıcılarının silinmesi gibi KRİTİK işlemlere atanır. Bunlar hızlı fark edilmezse yaklaşan bir soruna işaret edebilecek etkinliklerdir. Bunlar çok sık incelenmelidir; günlük önerilir.</li>
  </ul>
</li>
<li><strong>admin_user</strong> - Yönetici kullanıcı numarasını ve ardından yönetici kullanıcı adını gösterir. Giriş yapılmamışsa 0 gösterir.</li>
<li><strong>page_accessed</strong> - Ziyaret edilen sayfanın adını belirtir ve böylece gerçekleşen etkinliğin türü hakkında ipucu verir.</li>
<li><strong>parameters</strong> - Ziyaret edilen sayfanın URI\'sinin geri kalanıdır ve ziyaretçinin denediği etkinliğin türü hakkında ek bilgi verir.</li>
<li><strong>flagged</strong> - 1 olarak ayarlanmışsa, "postdata" alanında kaydedilen içeriği yetkisiz script, iframe veya diğer potansiyel olarak tehlikeli içerik girişi açısından incelemeniz gerektiğini gösterir. Şüpheli içeriğin açıklaması "attention" alanında listelenir.</li>
<li><strong>attention</strong> - İşaretlenmişse "postdata" alanında incelenmesi gereken şüpheli etkinlik türüyle ilgili öneriler içerir. </li>
<li><strong>logmessage</strong> - Belirli bir modülün kurulumu gibi, gerçekleşen etkinlikle ilgili sistem tarafından kaydedilen mesajları içerir.</li>
<li><strong>postdata</strong> - Kötü amaçlı etkinlikten şüphelenilmesi durumunda kolay inceleme için ham POST verilerini (bazı hassas bilgiler temizlenmiş olarak) içerir.</li>
</ul>',
];

return $define;
