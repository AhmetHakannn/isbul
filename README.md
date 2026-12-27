# İşBul - İş İlanı ve Başvuru Platformu

**İşBul**, Laravel (MVC) ve MySQL kullanılarak geliştirilmiş; iş arayanlar, işverenler ve yöneticiler arasındaki işe alım ve başvuru süreçlerini tek bir çatı altında dijitalleştiren, rol bazlı yetkilendirmeye sahip bir kariyer portalıdır.

## 🎯 Projenin Amacı ve Çözdüğü Sorun

Geleneksel iş ilanı listeleme veya dağınık başvuru süreçlerinde hem adaylar aradıkları pozisyona hızlıca ulaşmakta zorlanmakta hem de işverenler gelen başvuruları ve durumlarını (incelendi, mülakat, red vb.) düzenli bir şekilde takip edememektedir.

**İşBul** projesi bu sorunu çözmek için geliştirilmiştir:
- **Adaylar için:** Pozisyon, şirket, şehir ve çalışma tipine göre anlık filtreleme yaparak uygun ilanları bulma ve tek tıkla başvurup sürecini takip etme imkânı sunar.
- **İşverenler için:** Kendi ilanlarını oluşturup yönetebileceği, ilanlara gelen başvuruları tek ekranda görüntüleyip durumlarını güncelleyebileceği düzenli bir panel sağlar.
- **Yöneticiler (Admin) için:** Platformdaki genel işleyişi, kullanıcıları ve ilanları kontrol altında tutabilecekleri merkezi bir yapı sunar.

## ⚙️ Sistem Nasıl Çalışır? (Mimari Yaklaşım)

Proje, sürdürülebilir ve düzenli bir kod yapısı için **MVC (Model-View-Controller)** mimarisi üzerine kurulmuştur:
- **Model (Veri Katmanı):** `User`, `Ilan` ve `Basvuru` modelleri Eloquent ORM üzerinden MySQL veritabanındaki tablolarla ilişkilendirilmiştir. Tablolar Migration yapısıyla oluşturulmuş, örnek veriler ise Seeder ile otomatik olarak eklenmiştir.
- **Controller (İş Mantığı):** Arama, filtreleme, sayfalama (`paginate(9)`), kimlik doğrulama ve rol kontrolleri controller katmanında yönetilir.
- **View (Arayüz Katmanı):** Blade şablon motoru ve Bootstrap 5 kullanılarak mobil ve masaüstü uyumlu (responsive) sayfalar oluşturulmuştur.

## 🚀 Öne Çıkan Özellikler

- **Rol Bazlı Yetkilendirme:** Aday, İşveren ve Admin olmak üzere farklı kullanıcı rolleri ve her role özel erişim kontrolleri.
- **İlan Yönetimi (CRUD):** İşverenlerin yeni ilan ekleme, mevcut ilanı düzenleme ve silme işlemleri.
- **Dinamik Arama, Filtreleme ve Sayfalama:** Pozisyon/şirket adına, şehre ve çalışma tipine (Tam Zamanlı, Uzaktan, Hibrit vb.) göre filtreleme ve performans için sayfa başına 9 ilan gösteren Türkçe sayfalama.
- **Başvuru ve İK Durum Takibi:** Adayların ilanlara tek tıkla başvurabilmesi ve işverenlerin başvuru durumlarını dinamik olarak güncelleyebilmesi.
- **Türkçe Yerelleştirme:** Laravel dil yapılandırması (`tr`) ve `diffForHumans()` kullanılarak ilan eklenme tarihlerinin dinamik ve Türkçe (*"1 gün önce"* vb.) gösterilmesi.
- **Güvenlik:** Şifrelerin hash'lenerek saklanması, formlarda CSRF koruması ve yetkisiz erişimlerin engellenmesi.

## 🗄️ Veritabanı Yapısı

- **users:** Sisteme kayıtlı kullanıcı bilgilerini ve rollerini (`aday`, `işveren`, `admin`) tutar.
- **ilans:** İlan başlığı, şirket adı, şehir, çalışma tipi, açıklama, eklenme tarihi ve ilanı oluşturan işveren (`user_id`) bilgilerini tutar.
- **basvurus:** Hangi adayın hangi ilana başvurduğunu, başvuru/CV bilgisini ve güncel değerlendirme durumunu tutar.

## 🛠️ Kullanılan Teknolojiler ve Seçim Nedenleri

- **PHP & Laravel:** Temiz MVC mimarisi, güvenli Eloquent ORM yapısı ve yerleşik kimlik doğrulama araçları sunduğu için tercih edildi.
- **MySQL:** İlişkisel verileri (kullanıcılar, ilanlar, başvurular) tutarlı ve yabancı anahtar (foreign key) bağlantılarıyla yönetmek için kullanıldı.
- **Bootstrap 5 & Blade:** Hızlı, sade, modern ve tüm ekran boyutlarına uyumlu bir arayüz oluşturmak için kullanıldı.
- **Git & GitHub:** Geliştirme sürecindeki her adımı kayıt altına almak ve sürüm kontrolü sağlamak için kullanıldı.

## 💻 Kurulum Adımları

1. Repoyu klonlayın:
   git clone https://github.com/AhmetHakannn/isbul.git
   cd isbul

2. Bağımlılıkları yükleyin:
   composer install

3. .env dosyasını oluşturun ve uygulama anahtarını üretin:
   cp .env.example .env
   php artisan key:generate

4. .env dosyasında veritabanı ayarlarını düzenledikten sonra tabloları ve örnek verileri oluşturun:
   php artisan migrate --seed

5. Yerel sunucuyu başlatın:
   php artisan serve
