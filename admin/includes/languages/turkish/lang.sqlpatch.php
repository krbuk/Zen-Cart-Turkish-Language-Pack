<?php
/**
 * @copyright Copyright 2003-2024 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: DrByte 2024 May 27 Modified in v2.1.0-alpha1 $
*/

$define = [
    'HEADING_TITLE' => 'SQL Sorgu Çalıştırıcı',
    'HEADING_INFO' => 'SQL Sorgu Çalıştırıcı, bir betiği metin alanına yapıştırarak veya betiği içeren bir metin dosyası yükleyerek SQL sorgularını doğrudan veritabanında çalıştırmanızı sağlar. Eklentiler için alanların elle kurulması ve kendi düzeltmeleriniz/eklemeleriniz için tasarlanmıştır.',
    'HEADING_WARNING_INSTALLSCRIPTS' => 'Bu araç Zen Cart veritabanı yükseltme betiklerini çalıştırmak için <b>KULLANILMAMALIDIR</b>: belgelerde anlatıldığı gibi Zen Cart Kurulum Aracını kullanın.',
    'HEADING_WARNING' => '<p>Bu araçla HERHANGİ bir veritabanı işlemi yapmadan ÖNCE, veritabanınızın DOĞRULANMIŞ bir yedeğine sahip olduğunuzdan ve onu nasıl geri yükleyeceğinizi bildiğinizden emin olun.<br>Üçüncü taraf değişiklikler/Eklentiler kuruyorsanız, bunu kendi sorumluluğunuzda yaptığınızı unutmayın. Zen Cart&reg; üçüncü taraf katkıcıların sağladığı betiklerin güvenliği konusunda hiçbir garanti vermez.</p><p>Her betiği canlı mağazanızda kullanmadan önce mutlaka bir GELİŞTİRME sunucusunda test edin!</p>',
    'TEXT_QUERY_RESULTS' => 'Sorgu Sonuçları:',
    'TEXT_ENTER_QUERY_STRING' => 'Çalıştırılacak<br>sorguyu girin:&nbsp;&nbsp;<br><br>Her ifadenin noktalı virgül ";"<br>ile bittiğinden emin olun',
    'TEXT_QUERY_FILENAME' => 'Dosya yükle:',
    'ERROR_NOTHING_TO_DO' => 'Hata: Yapılacak bir şey yok - sorgu veya sorgu dosyası belirtilmedi.',
    'SQLPATCH_HELP_TEXT' => 'SQL Sorgu Çalıştırıcı, bir betiği metin alanına yapıştırarak veya betiği içeren bir metin dosyası yükleyerek SQL sorgularını doğrudan çalıştırmanızı sağlar.',
    'REASON_TABLE_ALREADY_EXISTS' => '%s tablosu zaten mevcut olduğu için oluşturulamıyor',
    'REASON_TABLE_DOESNT_EXIST' => '%s tablosu mevcut olmadığı için silinemiyor.',
    'REASON_TABLE_NOT_FOUND' => '%s tablosu mevcut olmadığı için çalıştırılamıyor.',
    'REASON_CONFIG_KEY_ALREADY_EXISTS' => 'configuration_key "%s" zaten mevcut olduğu için eklenemiyor',
    'REASON_COLUMN_ALREADY_EXISTS' => '%s sütunu zaten mevcut olduğu için EKLENEMİYOR.',
    'REASON_COLUMN_DOESNT_EXIST_TO_DROP' => '%s sütunu mevcut olmadığı için SİLİNEMİYOR.',
    'REASON_COLUMN_DOESNT_EXIST_TO_CHANGE' => '%s sütunu mevcut olmadığı için DEĞİŞTİRİLEMİYOR.',
    'REASON_PRODUCT_TYPE_LAYOUT_KEY_ALREADY_EXISTS' => 'Ürün türü yerleşim configuration_key "%s" zaten mevcut olduğu için eklenemiyor',
    'REASON_INDEX_DOESNT_EXIST_TO_DROP' => '%2$s tablosundaki %1$s dizini mevcut olmadığı için silinemiyor.',
    'REASON_PRIMARY_KEY_DOESNT_EXIST_TO_DROP' => '%s tablosundaki birincil anahtar mevcut olmadığı için silinemiyor.',
    'REASON_INDEX_ALREADY_EXISTS' => '%1$s dizini %2$s tablosunda zaten mevcut olduğu için eklenemiyor.',
    'REASON_PRIMARY_KEY_ALREADY_EXISTS' => '%s tablosunda zaten bir birincil anahtar olduğu için birincil anahtar eklenemiyor.',
    'REASON_NO_PRIVILEGES' => 'Kullanıcı ' . DB_SERVER_USERNAME . '@' . DB_SERVER . ' şu veritabanında %s yetkisine sahip değil: ' . DB_DATABASE . '.',
    'ERROR_RENAME_TABLE' => 'RENAME TABLE komutu SQLpatch aracı tarafından desteklenmiyor. Lütfen bunun yerine phpMyAdmin kullanın.',
    'ERROR_LINE_INCOMPLETE' => 'Sorgu eksik: kapanış noktalı virgülü yok.',
    'TEXT_EXECUTE_SUCCESS' => 'Başarılı: %u ifade işlendi.',
    'ERROR_EXECUTE_FAILED' => 'Sorgu başarısız: %u ifade işlendi.',
    'ERROR_EXECUTE_IGNORED' => 'Not: %u ifade yok sayıldı. Ayrıntılar için "upgrade_exceptions" veritabanı tablosuna bakın.',
    'TEXT_UPLOADQUERY_SUCCESS' => 'Başarılı: dosya yükleme yoluyla %u ifade işlendi',
    'ERROR_UPLOADQUERY_FAILED' => 'Sorgu başarısız: dosya yükleme yoluyla %u ifade işlendi',
    'ERROR_UPLOADQUERY_IGNORED' => 'Not: dosya yükleme yoluyla %u ifade yok sayıldı. Ayrıntılar için "upgrade_exceptions" veritabanı tablosuna bakın.',
];

return $define;
