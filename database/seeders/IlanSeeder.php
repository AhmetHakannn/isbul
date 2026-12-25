<?php

namespace Database\Seeders;

use App\Models\Ilan;
use Illuminate\Database\Seeder;

class IlanSeeder extends Seeder
{
    public function run(): void
    {
        $ilanlar = [
            [
                'baslik' => 'Dijital Pazarlama Uzmanı',
                'sirket' => 'Mavi Rota Ajans',
                'sehir' => 'İstanbul / Uzaktan',
                'calisma_tipi' => 'Uzaktan',
                'aciklama' => 'Meta Ads, Google Ads ve SEO süreçlerini yönetecek, sosyal medya kampanyalarının performans analizini yapacak deneyimli takım arkadaşı arıyoruz.',
            ],
            [
                'baslik' => 'İnsan Kaynakları Uzman Yardımcısı',
                'sirket' => 'Anadolu Holding',
                'sehir' => 'Ankara',
                'calisma_tipi' => 'Tam Zamanlı',
                'aciklama' => 'İşe alım, mülakat organizasyonu ve özlük işlemleri süreçlerine destek verecek, iletişim becerisi yüksek adaylar aranmaktadır.',
            ],
            [
                'baslik' => 'Grafik Tasarımcı',
                'sirket' => 'Kreatif Atölye',
                'sehir' => 'İzmir',
                'calisma_tipi' => 'Yarı Zamanlı',
                'aciklama' => 'Adobe Photoshop, Illustrator ve Figma kullanarak sosyal medya görselleri, kurumsal kimlik ve afiş tasarımları hazırlayacak tasarımcı arıyoruz.',
            ],
            [
                'baslik' => 'Muhasebe ve Finans Sorumlusu',
                'sirket' => 'Ege Tekstil A.Ş.',
                'sehir' => 'Denizli',
                'calisma_tipi' => 'Tam Zamanlı',
                'aciklama' => 'Genel muhasebe, e-fatura, cari hesap takibi ve aylık mali raporlama süreçlerinden sorumlu olacak deneyimli çalışma arkadaşı arıyoruz.',
            ],
            [
                'baslik' => 'İngilizce Öğretmeni',
                'sirket' => 'Global Dil Akademisi',
                'sehir' => 'Online / Uzaktan',
                'calisma_tipi' => 'Yarı Zamanlı',
                'aciklama' => 'Yetişkin ve öğrenci gruplarına yönelik online konuşma ve genel İngilizce dersleri verecek, enerjik öğretmenler arıyoruz.',
            ],
            [
                'baslik' => 'Lojistik Operasyon Uzmanı',
                'sirket' => 'HızlıKargo Lojistik',
                'sehir' => 'Bursa',
                'calisma_tipi' => 'Tam Zamanlı',
                'aciklama' => 'Sevkiyat planlama, depo stok kontrolü ve müşteri teslimat süreçlerinin koordinasyonunu sağlayacak ekip arkadaşı arıyoruz.',
            ],
            [
                'baslik' => 'Müşteri Temsilcisi (Çağrı Merkezi)',
                'sirket' => 'DestekNet İletişim',
                'sehir' => 'Uzaktan',
                'calisma_tipi' => 'Tam Zamanlı',
                'aciklama' => 'Evden çalışma imkanıyla müşteri sorularını telefon ve canlı destek üzerinden çözebilecek, diksiyonu düzgün temsilciler arıyoruz.',
            ],
            [
                'baslik' => 'Mimarlık / İç Mimarlık Stajyeri',
                'sirket' => 'Çizgi Mimarlık',
                'sehir' => 'Antalya',
                'calisma_tipi' => 'Staj',
                'aciklama' => 'AutoCAD ve SketchUp bilen, proje çizim ve şantiye süreçlerinde deneyim kazanmak isteyen üniversite öğrencileri aranmaktadır.',
            ],
        ];

        foreach ($ilanlar as $ilan) {
            Ilan::create($ilan);
        }
    }
}