<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\News;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function beranda(): View
    {
        return view('beranda', [
            'news' => News::query()->orderByDesc('tanggal')->orderByDesc('id')->limit(2)->get(),
            'announcements' => Announcement::query()->orderByDesc('tanggal')->orderByDesc('id')->get(),
        ]);
    }

    public function visiMisi(): View
    {
        return view('visi-misi');
    }

    public function programStudi(): View
    {
        return view('program-studi');
    }

    public function fasilitas(): View
    {
        return view('fasilitas');
    }

    public function sumberFoto(): View
    {
        return view('sumber-foto', [
            'sumberFoto' => [
                [
                    'berkas' => 'hero_kampus.jpg',
                    'keterangan' => 'Lahan pertanian dan kampus riset',
                    'pembuat' => 'Rudi Winter (Geograph)',
                    'sumber_nama' => 'Wikimedia Commons (Geograph)',
                    'sumber_url' => 'https://upload.wikimedia.org/wikipedia/commons/5/5c/Crop_field_and_research_campus_-_geograph.org.uk_-_5300127.jpg',
                    'lisensi' => 'CC BY-SA 2.0',
                    'lisensi_url' => 'https://creativecommons.org/licenses/by-sa/2.0/',
                ],
                [
                    'berkas' => 'rektor_portrait.jpg',
                    'keterangan' => 'Potret rektor Institut Pertanian',
                    'pembuat' => 'Churchart Online via Pexels',
                    'sumber_nama' => 'Pexels',
                    'sumber_url' => 'https://www.pexels.com/photo/13172188/',
                    'lisensi' => 'Pexels License',
                    'lisensi_url' => 'https://www.pexels.com/license/',
                ],
                [
                    'berkas' => 'berita_panen.jpg',
                    'keterangan' => 'Petani memanen padi',
                    'pembuat' => 'Crisco 1492',
                    'sumber_nama' => 'Wikimedia Commons',
                    'sumber_url' => 'https://commons.wikimedia.org/wiki/File:Farmer_harvesting_rice,_Kampung_Rawa_2014-06-20.jpg',
                    'lisensi' => 'CC BY-SA 3.0',
                    'lisensi_url' => 'https://creativecommons.org/licenses/by-sa/3.0/',
                ],
                [
                    'berkas' => 'berita_smartfarm.jpg',
                    'keterangan' => 'Pertanian cerdas dengan kendali jarak jauh',
                    'pembuat' => '總統府 (Wikimedia Commons)',
                    'sumber_nama' => 'Wikimedia Commons',
                    'sumber_url' => 'https://commons.wikimedia.org/wiki/File:10.31_%E9%A6%AC%E7%B4%B9%E7%88%BE%E5%85%B1%E5%92%8C%E5%9C%8B%E6%99%BA%E6%85%A7%E7%92%B0%E6%8E%A7%E6%BA%90%E5%AE%A4%E6%89%80%E7%A8%AE%E6%A4%8D%E7%9A%84%E8%BE%B2%E4%BD%9C%E7%89%A9_(24207067368).jpg',
                    'lisensi' => 'CC BY 2.0',
                    'lisensi_url' => 'https://creativecommons.org/licenses/by/2.0/',
                ],
                [
                    'berkas' => 'fasilitas_lab.jpg',
                    'keterangan' => 'Laboratorium kultur jaringan tanaman',
                    'pembuat' => 'Rafi Bin Tofa',
                    'sumber_nama' => 'Wikimedia Commons',
                    'sumber_url' => 'https://commons.wikimedia.org/wiki/File:Plant_Tissue_Culture_Laboratory,_UMT.jpg',
                    'lisensi' => 'CC BY-SA 4.0',
                    'lisensi_url' => 'https://creativecommons.org/licenses/by-sa/4.0/',
                    'catatan' => 'Foto diubah ukurannya menjadi 1280×831 agar lebih ringan.',
                ],
                [
                    'berkas' => 'fasilitas_greenhouse.jpg',
                    'keterangan' => 'Rumah kaca dan pertanian presisi',
                    'pembuat' => 'USDA (Public domain)',
                    'sumber_nama' => 'Wikimedia Commons',
                    'sumber_url' => 'https://commons.wikimedia.org/wiki/File:20130610-OC-RBN-9485_Agriculture_in_the_United_States_(United_States_Department_of_Agriculture)_USDA_images.jpg',
                    'lisensi' => 'Public domain',
                    'lisensi_url' => 'https://creativecommons.org/publicdomain/mark/1.0/',
                ],
                [
                    'berkas' => 'komoditas_padi.jpg',
                    'keterangan' => 'Tanaman padi',
                    'pembuat' => 'WordPress Photo Directory',
                    'sumber_nama' => 'WordPress Photo Directory',
                    'sumber_url' => 'https://pd.w.org/2026/12/8276b1114cc796e53.73299274-1024x768.jpg',
                    'lisensi' => 'CC0 1.0',
                    'lisensi_url' => 'https://creativecommons.org/publicdomain/zero/1.0/',
                ],
                [
                    'berkas' => 'komoditas_melon.jpg',
                    'keterangan' => 'Buah melon',
                    'pembuat' => 'WordPress Photo Directory',
                    'sumber_nama' => 'WordPress Photo Directory',
                    'sumber_url' => 'https://pd.w.org/2025/06/752684043378aba74.44092208-1024x576.jpeg',
                    'lisensi' => 'CC0 1.0',
                    'lisensi_url' => 'https://creativecommons.org/publicdomain/zero/1.0/',
                ],
                [
                    'berkas' => 'komoditas_jagung.jpg',
                    'keterangan' => 'Tanaman jagung',
                    'pembuat' => 'WordPress Photo Directory',
                    'sumber_nama' => 'WordPress Photo Directory',
                    'sumber_url' => 'https://pd.w.org/2026/10/8386ae26a4adea9c8.68703119-768x1024.jpg',
                    'lisensi' => 'CC0 1.0',
                    'lisensi_url' => 'https://creativecommons.org/publicdomain/zero/1.0/',
                ],
                [
                    'berkas' => 'komoditas_kopi.jpg',
                    'keterangan' => 'Biji kopi',
                    'pembuat' => 'WordPress Photo Directory',
                    'sumber_nama' => 'WordPress Photo Directory',
                    'sumber_url' => 'https://pd.w.org/2026/04/27469e52245d068b9.44321332-768x1024.jpeg',
                    'lisensi' => 'CC0 1.0',
                    'lisensi_url' => 'https://creativecommons.org/publicdomain/zero/1.0/',
                ],
                [
                    'berkas' => 'komoditas_cabai.jpg',
                    'keterangan' => 'Buah cabai',
                    'pembuat' => 'WordPress Photo Directory',
                    'sumber_nama' => 'WordPress Photo Directory',
                    'sumber_url' => 'https://pd.w.org/2026/09/3676aa8110195b298.88020243-576x1024.jpeg',
                    'lisensi' => 'CC0 1.0',
                    'lisensi_url' => 'https://creativecommons.org/publicdomain/zero/1.0/',
                ],
                [
                    'berkas' => 'komoditas_kedelai.jpg',
                    'keterangan' => 'Tanaman kedelai',
                    'pembuat' => 'WordPress Photo Directory',
                    'sumber_nama' => 'WordPress Photo Directory',
                    'sumber_url' => 'https://pd.w.org/2024/02/24565ccce273e54b5.38908735-1024x768.jpg',
                    'lisensi' => 'CC0 1.0',
                    'lisensi_url' => 'https://creativecommons.org/publicdomain/zero/1.0/',
                ],
            ],
        ]);
    }
}
