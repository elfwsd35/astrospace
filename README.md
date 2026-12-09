# AstroSpace – Gökyüzü Gözlem Günlüğü

Gökyüzü gözlemlerini kaydetmek, düzenlemek ve takip etmek için geliştirilmiş bir PHP web uygulaması.

## Özellikler
- Giriş, oturum kontrolü ve çıkış (parolalar `password_hash` ile saklanır)
- Gözlem ekleme, listeleme, güncelleme ve silme (CRUD)
- Veriler JSON dosyalarında kalıcı olarak saklanır
- PHP tarafında form doğrulama, başarı ve hata mesajları
- Gözlem istatistikleri (toplam, bu ay, en çok gözlenen gök cismi)
- localStorage ile gök cismi filtresi, galeri konusu ve favori görüntüler
- NASA Image and Video Library API'den uzay galerisi (`fetch` ile, API anahtarı gerektirmez)

## Çalıştırma (XAMPP)
1. Proje klasörünü `C:\xampp\htdocs\astrospace` konumuna kopyalayın.
2. XAMPP Control Panel'den **Apache**'yi başlatın.
3. Tarayıcıda `http://localhost/astrospace` adresini açın.

Varsayılan port 80'dir. Apache farklı bir portta çalışıyorsa adresi buna göre değiştirin (ör. `http://localhost:8080/astrospace`).

## Deneme hesabı
Bu hesap yalnızca bu projeye aittir:
- Kullanıcı adı: `astrohuman`
- Parola: `astro123`

## Veri dosyaları
- `data/gozlemler.json` – gözlem kayıtları
- `data/users.json` – kullanıcı bilgileri ve parola hash'i

`data` ve `inc` klasörleri `.htaccess` ile tarayıcıdan doğrudan erişime kapatılmıştır.

## localStorage'da saklananlar
- `astrospace_filtre` – seçilen gök cismi filtresi
- `astrospace_galeri` – galeride son seçilen konu
- `astrospace_favoriler` – favori NASA görüntüleri

Parola ve giriş bilgisi localStorage'da saklanmaz.

## Bilinen eksikler
- NASA galerisi internet bağlantısı gerektirir. Bağlantı yoksa galeri alanında hata mesajı gösterilir, uygulamanın geri kalanı çalışmaya devam eder.
- Görüntü başlıkları NASA'dan İngilizce gelir.
- Üyelik (kayıt olma) ekranı yoktur, hazır deneme hesabı kullanılır.