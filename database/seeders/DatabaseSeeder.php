<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Commodity;
use App\Models\News;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $commodities = [
            [
                'kode' => 'KMD-01',
                'nama' => 'Padi Varietas Agrona-3S',
                'kategori' => 'Tanaman Pangan',
                'foto' => 'images/komoditas_padi.jpg',
                'deskripsi' => 'Varietas padi sawah tipe baru hasil pemuliaan Institut Pertanian dengan batang kokoh, jumlah gabah per malai tinggi, dan ketahanan baik terhadap hama wereng batang cokelat. Potensi hasil 8,5 ton/ha gabah kering giling.',
                'lokasi_kebun' => 'Kebun Sukasari Blok A1',
                'masa_panen' => 112,
                'status' => 'Siap Panen',
            ],
            [
                'kode' => 'KMD-02',
                'nama' => 'Melon Golden Cimandala',
                'kategori' => 'Hortikultura',
                'foto' => 'images/komoditas_melon.jpg',
                'deskripsi' => 'Melon hidroponik rumah kaca dengan tingkat kemanisan 14–16 Brix dan daging buah renyah. Dibudidayakan dengan fertigasi tetes dan pengendalian suhu otomatis.',
                'lokasi_kebun' => 'Smart Greenhouse Cimandala',
                'masa_panen' => 68,
                'status' => 'Siap Panen',
            ],
            [
                'kode' => 'KMD-03',
                'nama' => 'Jagung Hibrida Nusantara',
                'kategori' => 'Tanaman Pangan',
                'foto' => 'images/komoditas_jagung.jpg',
                'deskripsi' => 'Jagung hibrida toleran kekeringan untuk lahan kering dataran rendah dengan tongkol seragam dan ketahanan terhadap penyakit layu.',
                'lokasi_kebun' => 'Kebun Jonggol Blok C2',
                'masa_panen' => 95,
                'status' => 'Masa Tanam',
            ],
            [
                'kode' => 'KMD-04',
                'nama' => 'Kopi Arabika Pasundan',
                'kategori' => 'Perkebunan',
                'foto' => 'images/komoditas_kopi.jpg',
                'deskripsi' => 'Kopi arabika dataran tinggi dengan profil rasa citrus dan karamel, dipanen selektif dari kebun bernaungan pohon peneduh.',
                'lokasi_kebun' => 'Kebun Pasirsari (1.200 mdpl)',
                'masa_panen' => 240,
                'status' => 'Siap Panen',
            ],
            [
                'kode' => 'KMD-05',
                'nama' => 'Cabai Merah Hibrida',
                'kategori' => 'Hortikultura',
                'foto' => 'images/komoditas_cabai.jpg',
                'deskripsi' => 'Cabai merah besar tahan penyakit antraknosa dengan buah seragam dan masa panen panjang yang cocok untuk budidaya intensif.',
                'lokasi_kebun' => 'Kebun Cibitung Blok D4',
                'masa_panen' => 80,
                'status' => 'Masa Tanam',
            ],
            [
                'kode' => 'KMD-06',
                'nama' => 'Kedelai Edamame Tropis',
                'kategori' => 'Tanaman Pangan',
                'foto' => 'images/komoditas_kedelai.jpg',
                'deskripsi' => 'Kedelai sayur berbiji besar adaptif iklim tropis dengan kandungan protein tinggi dan polong seragam untuk pasar segar maupun olahan.',
                'lokasi_kebun' => 'Kebun Sukasari Blok B3',
                'masa_panen' => 72,
                'status' => 'Stok Habis',
            ],
        ];

        foreach ($commodities as $commodity) {
            Commodity::updateOrCreate(['kode' => $commodity['kode']], $commodity);
        }

        $news = [
            [
                'judul' => 'Panen Raya Padi Tahan Kekeringan Agrona-3S di Kebun Sukasari',
                'isi' => 'Tim peneliti Fakultas Pertanian mencatat produktivitas gabah kering mencapai 8,5 ton/ha pada uji coba musim tanam kedua. Varietas ini menunjukkan ketahanan tinggi terhadap kekeringan dan hama wereng batang cokelat.',
                'gambar' => 'images/berita_panen.jpg',
                'tanggal' => '2026-12-18',
            ],
            [
                'judul' => 'Peresmian Smart Greenhouse Berbasis IoT untuk Hortikultura',
                'isi' => 'Fasilitas baru ini menghemat penggunaan air irigasi hingga 40% dengan pemantauan nutrisi tanaman secara real-time. Rumah kaca pintar menjadi ruang praktikum mahasiswa sekaligus sentra produksi benih unggul.',
                'gambar' => 'images/berita_smartfarm.jpg',
                'tanggal' => '2026-12-12',
            ],
        ];

        foreach ($news as $item) {
            News::updateOrCreate(['judul' => $item['judul']], $item);
        }

        $announcements = [
            [
                'judul' => 'Pembukaan Pendaftaran Mahasiswa Baru Jalur Riset Agronomi 2027',
                'isi' => 'Pendaftaran daring dibuka hingga 15 Februari 2027 melalui portal akademik.',
                'tanggal' => '2026-12-28',
            ],
            [
                'judul' => 'Jadwal Kunjungan Industri & Kemitraan Kebun Percobaan',
                'isi' => 'Mitra koperasi tani dapat mengajukan jadwal kunjungan blok Sukasari.',
                'tanggal' => '2026-12-22',
            ],
            [
                'judul' => 'Hibah Penelitian Mahasiswa Agroteknologi Semester Genap',
                'isi' => 'Pengumpulan proposal maksimal 10 Januari 2027 di LPPM.',
                'tanggal' => '2026-12-15',
            ],
            [
                'judul' => 'Pemutakhiran Data Katalog Komoditas Triwulan IV',
                'isi' => 'Status masa panen 6 komoditas unggulan telah diperbarui oleh tim kebun.',
                'tanggal' => '2026-12-08',
            ],
        ];

        foreach ($announcements as $item) {
            Announcement::updateOrCreate(['judul' => $item['judul']], $item);
        }

        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if ($email && $password) {
            User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => 'Administrator Kebun',
                    'password' => Hash::make($password),
                ]
            );
        }
    }
}
