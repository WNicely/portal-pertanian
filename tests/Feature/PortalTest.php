<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Commodity;
use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class PortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_halaman_publik_tampil(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('Membangun Kedaulatan Pangan')
            ->assertSee('Panen Raya Padi Tahan Kekeringan Agrona-3S')
            ->assertSee('Pembukaan Pendaftaran Mahasiswa Baru');

        $this->get('/visi-misi')->assertOk()->assertSee('Visi 2035');
        $this->get('/program-studi')->assertOk()->assertSee('Agronomi & Hortikultura');
        $this->get('/fasilitas')->assertOk()->assertSee('Smart Greenhouse Hortikultura Presisi');
        $this->get('/katalog-komoditas')->assertOk()->assertSee('Katalog Komoditas Unggul');

        $padi = Commodity::where('kode', 'KMD-01')->firstOrFail();
        $this->get(route('katalog.show', $padi))->assertOk()
            ->assertSee('Padi Varietas Agrona-3S')
            ->assertSee('Komoditas Lainnya');

        $this->get('/')->assertSee('Sumber Foto', false)
            ->assertSee(route('sumber-foto'), false);

        $this->get(route('sumber-foto'))->assertOk()
            ->assertSee('Sumber Foto')
            ->assertSee('hero_kampus.jpg')
            ->assertSee('Rudi Winter (Geograph)')
            ->assertSee('CC BY-SA 2.0')
            ->assertSee('https://creativecommons.org/licenses/by-sa/2.0/', false)
            ->assertSee('komoditas_kedelai.jpg')
            ->assertSee('Catatan Lisensi');
    }

    public function test_semua_gambar_publik_adalah_foto_lokal(): void
    {
        $routes = [
            '/',
            '/fasilitas',
            '/katalog-komoditas',
            route('katalog.show', Commodity::where('kode', 'KMD-01')->firstOrFail()),
        ];

        $total = 0;
        foreach ($routes as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            preg_match_all('/<img[^>]+src="([^"]+)"/', $html, $matches);
            $this->assertNotEmpty($matches[1], "Tidak ada gambar di {$url}");

            foreach ($matches[1] as $src) {
                $path = parse_url($src, PHP_URL_PATH);
                $this->assertStringStartsWith('/images/', $path);
                $this->assertStringEndsWith('.jpg', $path);
                $this->assertFileExists(public_path(ltrim($path, '/')));
                $total++;
            }
        }

        $this->assertGreaterThanOrEqual(12, $total);
    }

    public function test_filter_pencarian_dan_urutan_katalog(): void
    {
        $this->get(route('katalog.index', ['kategori' => 'Perkebunan']))
            ->assertOk()
            ->assertSee('Kopi Arabika Pasundan')
            ->assertDontSee('Padi Varietas Agrona-3S');

        $this->get(route('katalog.index', ['q' => 'Sukasari']))
            ->assertOk()
            ->assertSee('Padi Varietas Agrona-3S')
            ->assertSee('Kedelai Edamame Tropis')
            ->assertDontSee('Melon Golden Cimandala');

        $response = $this->get(route('katalog.index', ['urutan' => 'masa-panen']))->assertOk();
        $this->assertLessThan(
            strpos($response->getContent(), 'Melon Golden Cimandala'),
            strpos($response->getContent(), 'KMD-02')
        );
        $response->assertSeeInOrder(['68 Hari', '72 Hari', '80 Hari', '95 Hari']);
    }

    public function test_tamu_tidak_dapat_mengakses_panel_admin(): void
    {
        $this->get(route('admin.komoditas.index'))->assertRedirect(route('login'));
        $this->get(route('admin.berita.index'))->assertRedirect(route('login'));
        $this->get(route('admin.pengumuman.index'))->assertRedirect(route('login'));
    }

    public function test_login_dan_logout_admin(): void
    {
        $password = Str::random(20);
        $user = User::firstOrFail();
        $user->update(['password' => Hash::make($password)]);

        $this->post('/login', ['email' => $user->email, 'password' => 'salah'])
            ->assertSessionHasErrors('email');

        $this->post('/login', ['email' => $user->email, 'password' => $password])
            ->assertRedirect(route('admin.komoditas.index'));

        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_crud_komoditas_dengan_unggah_foto(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $this->actingAs($user);

        $foto = UploadedFile::fake()->image('komoditas-baru.png');
        $this->post(route('admin.komoditas.store'), [
            'nama' => 'Padi Varietas Uji Coba',
            'kategori' => 'Tanaman Pangan',
            'foto' => $foto,
            'deskripsi' => 'Varietas uji coba ketahanan kekeringan.',
            'lokasi_kebun' => 'Kebun Sukasari Blok C1',
            'masa_panen' => 100,
            'status' => 'Masa Tanam',
        ])->assertRedirect(route('admin.komoditas.index'));

        $komoditas = Commodity::where('nama', 'Padi Varietas Uji Coba')->firstOrFail();
        $this->assertSame('KMD-07', $komoditas->kode);
        Storage::disk('public')->assertExists($komoditas->foto);

        $this->get(route('admin.komoditas.index'))->assertOk()->assertSee('Padi Varietas Uji Coba');
        $this->get(route('admin.komoditas.edit', $komoditas))->assertOk()->assertSee('Form Edit Komoditas');

        $newFoto = UploadedFile::fake()->image('pembaruan.jpg');
        $this->put(route('admin.komoditas.update', $komoditas), [
            'nama' => 'Padi Varietas Uji Coba Update',
            'kategori' => 'Tanaman Pangan',
            'foto' => $newFoto,
            'deskripsi' => 'Deskripsi diperbarui.',
            'lokasi_kebun' => 'Kebun Sukasari Blok C1',
            'masa_panen' => 105,
            'status' => 'Siap Panen',
        ])->assertRedirect(route('admin.komoditas.index'));

        $this->assertSame('Padi Varietas Uji Coba Update', $komoditas->fresh()->nama);
        $this->assertSame(105, $komoditas->fresh()->masa_panen);
        Storage::disk('public')->assertExists($komoditas->fresh()->foto);

        $this->delete(route('admin.komoditas.destroy', $komoditas))
            ->assertRedirect(route('admin.komoditas.index'));
        $this->assertDatabaseMissing('commodities', ['id' => $komoditas->id]);
    }

    public function test_validasi_form_komoditas(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post(route('admin.komoditas.store'), [
            'nama' => '',
            'kategori' => 'Tidak Valid',
            'deskripsi' => '',
            'lokasi_kebun' => '',
            'masa_panen' => 0,
            'status' => 'Tidak Valid',
        ])->assertSessionHasErrors(['nama', 'kategori', 'deskripsi', 'lokasi_kebun', 'masa_panen', 'status']);
    }

    public function test_semua_halaman_admin_terender(): void
    {
        $this->get('/login')->assertOk()->assertSee('Masuk Panel Admin');

        $this->actingAs(User::firstOrFail());

        $this->get(route('admin.komoditas.index'))->assertOk()->assertSee('Kelola Data Komoditas (CRUD)');
        $this->get(route('admin.komoditas.create'))->assertOk()->assertSee('Form Tambah Komoditas');
        $this->get(route('admin.komoditas.edit', Commodity::firstOrFail()))->assertOk()->assertSee('Form Edit Komoditas');

        $this->get(route('admin.berita.index'))->assertOk()->assertSee('Kelola Berita Kampus');
        $this->get(route('admin.berita.create'))->assertOk()->assertSee('Form Tambah Berita');
        $this->get(route('admin.berita.edit', News::firstOrFail()))->assertOk()->assertSee('Form Edit Berita');

        $this->get(route('admin.pengumuman.index'))->assertOk()->assertSee('Kelola Pengumuman');
        $this->get(route('admin.pengumuman.create'))->assertOk()->assertSee('Form Tambah Pengumuman');
        $this->get(route('admin.pengumuman.edit', Announcement::firstOrFail()))->assertOk()->assertSee('Form Edit Pengumuman');
    }

    public function test_crud_berita_dan_pengumuman(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());

        $this->post(route('admin.berita.store'), [
            'judul' => 'Riset Pupuk Hayati Tingkatkan Hasil Panen',
            'isi' => 'Penelitian terbaru tim agronomi menunjukkan peningkatan hasil panen 15%.',
            'gambar' => UploadedFile::fake()->image('berita.png'),
            'tanggal' => '2026-12-20',
        ])->assertRedirect(route('admin.berita.index'));

        $berita = News::where('judul', 'Riset Pupuk Hayati Tingkatkan Hasil Panen')->firstOrFail();
        $this->get('/')->assertSee($berita->judul);

        $this->put(route('admin.berita.update', $berita), [
            'judul' => 'Riset Pupuk Hayati Diperluas',
            'isi' => 'Implementasi diperluas ke lima kabupaten.',
            'tanggal' => '2026-12-21',
        ])->assertRedirect(route('admin.berita.index'));
        $this->assertSame('Riset Pupuk Hayati Diperluas', $berita->fresh()->judul);

        $this->delete(route('admin.berita.destroy', $berita))->assertRedirect(route('admin.berita.index'));

        $this->post(route('admin.pengumuman.store'), [
            'judul' => 'Pendaftaran Mitra Kebun Percobaan Dibuka',
            'isi' => 'Mitra dapat mendaftar hingga akhir bulan.',
            'tanggal' => '2026-12-24',
        ])->assertRedirect(route('admin.pengumuman.index'));

        $pengumuman = Announcement::where('judul', 'Pendaftaran Mitra Kebun Percobaan Dibuka')->firstOrFail();
        $this->get('/')->assertSee($pengumuman->judul);

        $this->put(route('admin.pengumuman.update', $pengumuman), [
            'judul' => 'Pendaftaran Mitra Diperpanjang',
            'isi' => 'Batas pendaftaran diperpanjang.',
            'tanggal' => '2026-12-25',
        ])->assertRedirect(route('admin.pengumuman.index'));
        $this->assertSame('Pendaftaran Mitra Diperpanjang', $pengumuman->fresh()->judul);

        $this->delete(route('admin.pengumuman.destroy', $pengumuman))
            ->assertRedirect(route('admin.pengumuman.index'));
        $this->assertDatabaseMissing('announcements', ['id' => $pengumuman->id]);
    }

    public function test_url_foto_mengikuti_disk_unggah(): void
    {
        config()->set('filesystems.upload', 's3');
        config()->set('filesystems.disks.s3.url', 'https://contoh.storage/public');

        $komoditas = new Commodity(['foto' => 'komoditas/padi.jpg']);
        $berita = new News(['gambar' => 'berita/panen.jpg']);

        $this->assertSame('https://contoh.storage/public/komoditas/padi.jpg', $komoditas->foto_url);
        $this->assertSame('https://contoh.storage/public/berita/panen.jpg', $berita->gambar_url);
        $this->assertSame(
            asset('images/komoditas_padi.jpg'),
            (new Commodity(['foto' => 'images/komoditas_padi.jpg']))->foto_url
        );
    }
}
