# İşBul - Kariyer ve İş İlanları Platformu

**YBS401 Web Tabanlı Programlama Dersi** final projesi kapsamında geliştirilmiş, rol tabanlı (Admin, İşveren, İş Arayan) bir iş ilanı ve başvuru yönetim sistemidir.

## Kullanılan Teknolojiler
- **Framework:** Laravel 12 (PHP 8.3)
- **Veritabanı:** MySQL
- **Arayüz:** Bootstrap 5.3 & Bootstrap Icons
- **Mimari:** MVC, Blade Layout & Partials, Rol Tabanlı Middleware (`IsAdmin`)

## Kurulum Adımları (Sıfırdan Çalıştırma)
1. Projeyi klonlayın veya ZIP'ten çıkarıp proje klasörüne girin:
   ```bash
   cd isbul
   ```
2. Gerekli PHP bağımlılıklarını yükleyin:
   ```bash
   composer install
   ```
3. `.env` dosyasını oluşturun ve uygulama anahtarını üretin:
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```
4. `.env` dosyasında veritabanı (MySQL) ayarlarını düzenleyin:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=isbul
   DB_USERNAME=root
   DB_PASSWORD=
   ```
5. Tabloları ve örnek verileri yükleyin:
   ```bash
   php artisan migrate --seed
   ```
6. Yüklenen CV (PDF) dosyalarının erişilebilir olması için storage bağlantısını oluşturun:
   ```bash
   php artisan storage:link
   ```
7. Yerel sunucuyu başlatın:
   ```bash
   php artisan serve
   ```
   Tarayıcıda `[http://127.0.0.1:8000](http://127.0.0.1:8000)` adresine gidin.

## Test Hesapları
- **Admin Hesabı:** `admin@isbul.com` / `12345678` *(veya seeder'daki şifreniz)*
- **Normal Kullanıcı (İş Arayan):** `ali@test.com` / `12345678` *(veya kayıt ekranından yeni hesap oluşturabilirsiniz)*