# Sumber Gambar `public/images`

File HTML di `design/screens/` merujuk `../../images/*.jpg` (yaitu `design/images/*.jpg`), tetapi folder `design/images/` tidak ada di repositori maupun di direktori lokal. Berkas `.webp` di `design/screens/` hanya berupa tangkapan layar hasil render yang sudah dirasterisasi, sehingga foto asli yang dipakai desain tidak dapat diekstrak utuh.

Karena foto asli desain tidak tersedia, 12 foto di `public/images/` diambil dari sumber terbuka yang sesuai dengan nama berkas dan teks alt pada `design/screens/*.html`, lalu disimpan secara lokal (tidak memakai tautan luar saat aplikasi berjalan).

| Berkas | Sumber | Pembuat / Pemegang Hak | Lisensi |
| --- | --- | --- | --- |
| `hero_kampus.jpg` | https://upload.wikimedia.org/wikipedia/commons/5/5c/Crop_field_and_research_campus_-_geograph.org.uk_-_5300127.jpg | Rudi Winter (Geograph) | [CC BY-SA 2.0](https://creativecommons.org/licenses/by-sa/2.0/) |
| `rektor_portrait.jpg` | https://www.pexels.com/photo/13172188/ | Churchart Online via Pexels | [Pexels License](https://www.pexels.com/license/) |
| `berita_panen.jpg` | https://commons.wikimedia.org/wiki/File:Farmer_harvesting_rice,_Kampung_Rawa_2014-06-20.jpg | Crisco 1492 | [CC BY-SA 3.0](https://creativecommons.org/licenses/by-sa/3.0/) |
| `berita_smartfarm.jpg` | https://commons.wikimedia.org/wiki/File:10.31_%E9%A6%AC%E7%B4%B9%E7%88%BE%E5%85%B1%E5%92%8C%E5%9C%8B%E6%99%BA%E6%85%A7%E7%92%B0%E6%8E%A7%E6%BA%AB%E5%AE%A4%E6%89%80%E7%A8%AE%E6%A4%8D%E7%9A%84%E8%BE%B2%E4%BD%9C%E7%89%A9_(24207067368).jpg | 總統府 (Wikimedia Commons) | [CC BY 2.0](https://creativecommons.org/licenses/by/2.0/) |
| `fasilitas_lab.jpg` | https://commons.wikimedia.org/wiki/File:Plant_Tissue_Culture_Laboratory,_UMT.jpg | Rafi Bin Tofa | [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/) |
| `fasilitas_greenhouse.jpg` | https://commons.wikimedia.org/wiki/File:20130610-OC-RBN-9485_Agriculture_in_the_United_States_(United_States_Department_of_Agriculture)_USDA_images.jpg | USDA (Public domain) | [Public domain](https://creativecommons.org/publicdomain/mark/1.0/) |
| `komoditas_padi.jpg` | https://pd.w.org/2026/12/8276b1114cc796e53.73299274-1024x768.jpg | WordPress Photo Directory | [CC0 1.0](https://creativecommons.org/publicdomain/zero/1.0/) |
| `komoditas_melon.jpg` | https://pd.w.org/2025/06/752684043378aba74.44092208-1024x576.jpeg | WordPress Photo Directory | [CC0 1.0](https://creativecommons.org/publicdomain/zero/1.0/) |
| `komoditas_jagung.jpg` | https://pd.w.org/2026/10/8386ae26a4adea9c8.68703119-768x1024.jpg | WordPress Photo Directory | [CC0 1.0](https://creativecommons.org/publicdomain/zero/1.0/) |
| `komoditas_kopi.jpg` | https://pd.w.org/2026/04/27469e52245d068b9.44321332-768x1024.jpeg | WordPress Photo Directory | [CC0 1.0](https://creativecommons.org/publicdomain/zero/1.0/) |
| `komoditas_cabai.jpg` | https://pd.w.org/2026/09/3676aa8110195b298.88020243-576x1024.jpeg | WordPress Photo Directory | [CC0 1.0](https://creativecommons.org/publicdomain/zero/1.0/) |
| `komoditas_kedelai.jpg` | https://pd.w.org/2024/02/24565ccce273e54b5.38908735-1024x768.jpg | WordPress Photo Directory | [CC0 1.0](https://creativecommons.org/publicdomain/zero/1.0/) |

URL unduhan langsung yang dipakai tercatat di skrip `C:\Users\LENOVO\AppData\Local\Temp\opencode\download-photos.ps1`. `fasilitas_lab.jpg` diubah ukurannya menjadi 1280×831 (197.407 bytes) agar ukuran berkas lebih ringan.

Catatan lisensi:
- Foto [Wikimedia Commons](https://commons.wikimedia.org/) dengan CC BY / CC BY-SA memerlukan atribusi kepada pembuat serta tautan ke lisensi; perubahan pada `fasilitas_lab.jpg` (resizing) sudah dicatat di atas.
- Seluruh foto [WordPress Photo Directory](https://wordpress.org/photos/) berlisensi [CC0](https://wordpress.org/photos/license/) sehingga atribusi tidak diwajibkan.
- [Pexels License](https://www.pexels.com/license/) memperbolehkan penggunaan komersial tanpa atribusi wajib; kredit kepada fotografer diberikan di tabel di atas sebagai bentuk apresiasi.
