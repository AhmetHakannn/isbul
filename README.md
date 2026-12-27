# İşBul - İş İlanı ve Başvuru Platformu

**İşBul**, Laravel (MVC) ve MySQL kullanılarak geliştirilmiş; iş arayanlar, işverenler ve yöneticiler için rol bazlı yetkilendirmeye sahip modern bir kariyer ve iş ilanı portalıdır.

## 🚀 Öne Çıkan Özellikler

- **Rol Bazlı Yetkilendirme:** Aday, İşveren ve Admin olmak üzere farklı kullanıcı rolleri ve özel paneller.
- **İlan Yönetimi (CRUD):** İşverenlerin yeni ilan ekleme, düzenleme ve silme işlemleri.
- **Arama, Filtreleme ve Sayfalama:** Pozisyon/şirket adına, şehre ve çalışma tipine göre dinamik filtreleme ve Türkçe sayfalama (`paginate`).
- **Başvuru ve Durum Takibi:** Adayların ilanlara tek tıkla başvurabilmesi ve işverenlerin başvuru durumlarını güncelleyebilmesi.
- **Türkçe Yerelleştirme:** `diffForHumans()` kullanılarak ilan eklenme tarihlerinin dinamik ve Türkçe (*"1 gün önce"* vb.) gösterimi.
- **Responsive Arayüz:** Bootstrap 5 ile masaüstü ve mobil uyumlu tasarım.

## 🛠️ Kullanılan Teknolojiler

- **Backend:** PHP, Laravel (MVC Mimarisi, Eloquent ORM)
- **Veritabanı:** MySQL (Migration & Seeder yapısı)
- **Frontend:** HTML5, CSS3, Bootstrap 5, Blade Şablon Motoru
- **Sürüm Kontrolü:** Git & GitHub

## ⚙️ Kurulum Adımları

1. Repoyu klonlayın:
   git clone [https://github.com/AhmetHakannn/isbul.git](https://github.com/AhmetHakannn/isbul.git)
   cd isbul

2. Bağımlılıkları yükleyin:
   composer install

3. .env dosyasını oluşturun ve uygulama anahtarını üretin:
   cp .env.example .env
   php artisan key:generate

4. Veritabanı ayarlarını yaptıktan sonra tabloları ve örnek verileri oluşturun:
   php artisan migrate --seed

5. Yerel sunucuyu başlatın:
   php artisan serve
