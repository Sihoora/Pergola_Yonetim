# Pergola Yönetim

Pergola üretimi yapan bir firma için hazırlanmış proje, sipariş ve üretim takip paneli. Her proje, siparişin girilmesinden sevkiyata kadar altı aşamadan geçer. Aşamaların kontrol notları, dosyaları ve sorumluları tek sayfadan takip edilir.

![Proje detay sayfası](docs/proje-detay.png)

## Proje süreci

```mermaid
flowchart LR
    A[Yeni Proje] --> B[Teknik Çizim] --> C[Proje Onay] --> D[Proje Ön Hazırlık] --> E[Üretim Aşaması] --> F[Sevk İçin Hazır]
```

Bir aşamanın notları işaretlenmeden ve gerekli dosyası yüklenmeden proje ilerlemez. Yeni aşamaya geçince o aşamadan sorumlu role ve projeyi oluşturan kişiye e-posta ve panel bildirimi gider.

| Aşama | İlerlemek için gereken dosya | Bildirim alan rol |
| --- | --- | --- |
| Yeni Proje | Sipariş dosyası | - |
| Teknik Çizim | Teknik çizim | Çizimci |
| Proje Onay | - | Admin |
| Proje Ön Hazırlık | Üretim malzeme listesi | Personel |
| Üretim Aşaması | Montaj malzeme listesi | Personel |
| Sevk İçin Hazır | - | Personel |

Aşama kuralları [app/Enums/ProjeSureci.php](app/Enums/ProjeSureci.php) dosyasındadır.

## Özellikler

- **Ürün kartları:** Sekiz ürün grubu için ölçü, RAL kodu, kumaş, LED, motor ve çelik bilgileri
- **Dosyalar:** Teknik çizim, malzeme listesi ve sevkiyat evrakı için ayrı bölümler, tarayıcıda önizleme
- **Siparişler:** Projeye bağlanabilen satın alma talepleri, sipariş aşamaları ve faturalar
- **Firmalar:** Tedarikçi kayıtları ve geçmiş siparişler
- **PDF çıktısı:** Proje, ürün ve sipariş notları tek belgede
- **Sohbet:** `@isim` ile etiketleme ve bildirim
- **Roller:** Admin, Çizimci ve Personel. Yeni kayıt olan kullanıcı, rol atanana kadar panele giremez.

| Süreç notları | Ana sayfa | Sohbet |
| --- | --- | --- |
| ![Süreç notları](docs/surec.png) | ![Ana sayfa](docs/ana-sayfa.png) | ![Sohbet](docs/sohbet.png) |

Ekran görüntülerindeki kayıtlar örnek veridir.

## Teknolojiler

| Bölüm | Kullanılan |
| --- | --- |
| Sunucu tarafı | PHP 8.4, Laravel 13, Livewire 4 |
| Veritabanı | MySQL 8.4 |
| Arayüz | AdminLTE 3, Bootstrap 4, jQuery, Tailwind CSS (giriş ve profil sayfaları), Vite |
| Oturum ve yetki | Jetstream, Fortify, spatie/laravel-permission |
| Diğer | dompdf, Pusher (isteğe bağlı), PHPUnit, GitHub Actions |

## Kurulum

PHP 8.4 (`gd`, `pdo_mysql`), Composer, Node.js 22+ ve MySQL gerekir.

```bash
git clone https://github.com/Sihoora/Pergola_Yonetim.git
cd Pergola_Yonetim
composer install
cp .env.example .env
php artisan key:generate
```

`.env` içinde veritabanı bilgilerini girdikten sonra:

```bash
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Panel `http://localhost:8000` adresinde açılır. `APP_ENV=local` iken örnek kayıtlar ve şifresi `password` olan üç kullanıcı eklenir:

| Rol | E-posta |
| --- | --- |
| Admin | `yonetici@example.com` |
| Çizimci | `cizimci@example.com` |
| Personel | `personel@example.com` |

<details>
<summary>Docker ile kurulum</summary>

`.env` içinde `APP_URL=http://localhost:8081`, `DB_HOST=mysql`, `DB_USERNAME=pergola` ve boş olmayan bir `DB_PASSWORD` tanımlayın.

```bash
docker run --rm -v "$PWD:/app" -w /app composer:2 install --ignore-platform-reqs
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate --seed
./vendor/bin/sail npm install
./vendor/bin/sail npm run build
```

Panel `http://localhost:8081`, phpMyAdmin `http://localhost:8080` adresindedir.

</details>

<details>
<summary>Sunucuya kurulum</summary>

- `.env` içinde `APP_ENV=production`, `APP_DEBUG=false` ve gerçek `MAIL_*` bilgilerini tanımlayın.
- İlk yöneticiyi kayıt olduktan sonra komutla atayın: `php artisan kullanici:yonetici eposta@firma.com`
- E-postaların sayfayı bekletmemesi için `QUEUE_CONNECTION=database` yapıp `php artisan queue:work` çalıştırın.
- Sohbetin anlık çalışması için `BROADCAST_CONNECTION=pusher` yapıp anahtarları girin. Aksi halde sohbet 10 saniyede bir yenilenir.
- Son olarak `php artisan optimize` çalıştırın.

</details>

## Proje yapısı

```
app/Enums           Süreç, durum ve dosya türleri
app/Http            Controller, form doğrulama ve rol kontrolü
app/Livewire        Sohbet
app/Models          Proje, ürün, sipariş, firma ve not modelleri
app/Notifications   E-posta ve panel bildirimleri
resources/views     Panel sayfaları ve PDF şablonu
tests/Feature       Yetki, proje, dosya, sipariş, sohbet ve hesap testleri
```

## Testler

```bash
php artisan test
```

Sürüm notları [versiyon.h](versiyon.h) dosyasındadır.
