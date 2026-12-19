# Turkish Language Pack for Zen Cart 3.0 / Zen Cart 3.0 Türkçe Dil Paketi

**Version:** 1.0.0 · **Author:** Nida Verkkopalvelu ([krbuk](https://github.com/krbuk)) · **Zen Cart:** 3.0 (based on `zencart/zencart` master, commit `f5155bd`, 17 Dec 2026)

[English](#english) · [Türkçe](#türkçe)

---

## English

A complete Turkish translation of the Zen Cart 3.0 storefront (catalog) and admin panel. It is a classic language pack: you copy the `includes/` and `admin/` folders over your store, then add the language in the admin.

### What is included

| Area | Path | Files |
|---|---|---|
| Storefront | `includes/languages/lang.turkish.php`, `includes/languages/turkish/` | 163 |
| Admin panel | `admin/includes/languages/lang.turkish.php`, `admin/includes/languages/turkish/` | 92 |
| Flag | `includes/languages/turkish/images/icon.gif` | 1 |

Not included yet: the installer (`zc_install`) and the language files of bundled plugins (`zc_plugins`).

### Installation

1. Back up your store files and database.
2. Copy the `includes/` folder into your store root. It merges with the existing folder; no core file is overwritten.
3. Copy the contents of `admin/` into your own admin folder (for example `myadmin123/includes/languages/`).
4. In the admin, go to **Localization > Languages > Insert** and enter:
   Name `Türkçe` · Code `tr` · Image `icon.gif` · Directory `turkish` · Sort order `2`.
   Zen Cart copies category, product, option and order status descriptions from the default language.
5. Optional: translate the order statuses under **Localization > Orders Status** (Beklemede, İşleniyor, Kargoya Verildi, Teslim Edildi) and add Turkish lira (`TRY`) under **Localization > Currencies**.
6. Pick **Türkçe** from the language menu at the top right of the admin.

### Conventions

- Locale `tr_TR`, currency `TRY`, weight unit `kg`.
- Dates use `DD/MM/YYYY` (for example 21/05/1970). Zen Cart's date parser only accepts `/` and `-` as separators, so a slash is used instead of the dotted Turkish style.
- Key terms: Gift Certificate = *Hediye Çeki*, Password = *Şifre*, Checkout = *Ödeme*.

### Feedback

Please report wrong or missing translations as a GitHub issue or pull request, or by email to [krbuk@nida.fi](mailto:krbuk@nida.fi).

### License

Free for everyone to use, modify and share under the GNU General Public License v2, the same license as Zen Cart.

---

## Türkçe

Zen Cart 3.0 mağaza (catalog) ve yönetim paneli için eksiksiz Türkçe çeviri. Klasik bir dil paketidir: `includes/` ve `admin/` klasörlerini mağazanızın üzerine kopyalar, ardından dili yönetim panelinden eklersiniz.

### İçerik

| Bölüm | Konum | Dosya |
|---|---|---|
| Mağaza | `includes/languages/lang.turkish.php`, `includes/languages/turkish/` | 163 |
| Yönetim paneli | `admin/includes/languages/lang.turkish.php`, `admin/includes/languages/turkish/` | 92 |
| Bayrak | `includes/languages/turkish/images/icon.gif` | 1 |

Henüz dahil değil: kurulum sihirbazı (`zc_install`) ve eklentilerin (`zc_plugins`) dil dosyaları.

### Kurulum

1. Mağaza dosyalarınızın ve veritabanınızın yedeğini alın.
2. `includes/` klasörünü mağazanızın kök dizinine kopyalayın. Mevcut klasörle birleşir, hiçbir çekirdek dosyanın üzerine yazılmaz.
3. `admin/` klasörünün içeriğini kendi yönetim klasörünüze kopyalayın (örn. `yonetim123/includes/languages/`).
4. **Yerelleştirme > Diller > Ekle** bölümünde şunları girin:
   Ad `Türkçe` · Kod `tr` · Resim `icon.gif` · Klasör `turkish` · Sıralama `2`.
   Zen Cart kategori, ürün, seçenek ve sipariş durumu açıklamalarını varsayılan dilden kopyalar.
5. İsteğe bağlı: **Yerelleştirme > Sipariş Durumları** bölümünde durum adlarını çevirin (Beklemede, İşleniyor, Kargoya Verildi, Teslim Edildi) ve **Yerelleştirme > Para Birimleri** bölümünden Türk lirası (`TRY`) ekleyin.
6. Yönetim panelinin sağ üstündeki dil menüsünden **Türkçe**yi seçin.

### Kurallar

- Yerel ayar `tr_TR`, para birimi `TRY`, ağırlık birimi `kg`.
- Tarihler `GG/AA/YYYY` biçimindedir (örn. 21/05/1970). Zen Cart'ın tarih okuma fonksiyonları yalnızca `/` ve `-` ayraçlarını tanıdığı için nokta yerine eğik çizgi kullanılır.
- Temel terimler: Gift Certificate = *Hediye Çeki*, Password = *Şifre*, Checkout = *Ödeme*.

### Geri bildirim

Hatalı ya da eksik çevirileri GitHub üzerinden issue veya pull request ile ya da [krbuk@nida.fi](mailto:krbuk@nida.fi) adresine e-posta göndererek bildirebilirsiniz.

### Lisans

Ücretsizdir; Zen Cart ile aynı lisans olan GNU General Public License v2 kapsamında herkes kullanabilir, değiştirebilir ve paylaşabilir.
