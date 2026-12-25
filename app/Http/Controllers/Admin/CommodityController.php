<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Commodity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CommodityController extends Controller
{
    use HandlesImageUpload;

    public function index(Request $request): View
    {
        $q = trim($request->string('q')->toString());

        $query = Commodity::query()->orderByDesc('id');

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('kode', 'like', "%{$q}%")
                    ->orWhere('nama', 'like', "%{$q}%")
                    ->orWhere('lokasi_kebun', 'like', "%{$q}%");
            });
        }

        return view('admin.komoditas.index', [
            'commodities' => $query->get(),
            'q' => $q,
            'stats' => [
                'total' => Commodity::count(),
                'Siap Panen' => Commodity::where('status', 'Siap Panen')->count(),
                'Masa Tanam' => Commodity::where('status', 'Masa Tanam')->count(),
                'Stok Habis' => Commodity::where('status', 'Stok Habis')->count(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.komoditas.form', ['commodity' => new Commodity]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateCommodity($request);
        $data['kode'] = $this->nextKode();
        $data['foto'] = $this->uploadImage($request->file('foto'), 'komoditas') ?? 'images/komoditas_padi.jpg';

        Commodity::create($data);

        return redirect()->route('admin.komoditas.index')->with('status', 'Komoditas berhasil ditambahkan.');
    }

    public function edit(Commodity $commodity): View
    {
        return view('admin.komoditas.form', ['commodity' => $commodity]);
    }

    public function update(Request $request, Commodity $commodity): RedirectResponse
    {
        $data = $this->validateCommodity($request);
        $data['foto'] = $this->replaceImage($request->file('foto'), $commodity->foto, 'komoditas');

        $commodity->update($data);

        return redirect()->route('admin.komoditas.index')->with('status', 'Perubahan komoditas berhasil disimpan.');
    }

    public function destroy(Commodity $commodity): RedirectResponse
    {
        $this->deleteImage($commodity->foto);
        $commodity->delete();

        return redirect()->route('admin.komoditas.index')->with('status', 'Komoditas berhasil dihapus.');
    }

    private function validateCommodity(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'in:'.implode(',', Commodity::KATEGORI)],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'deskripsi' => ['required', 'string'],
            'lokasi_kebun' => ['required', 'string', 'max:255'],
            'masa_panen' => ['required', 'integer', 'min:1', 'max:3650'],
            'status' => ['required', 'in:'.implode(',', Commodity::STATUS)],
        ]);
    }

    private function nextKode(): string
    {
        $number = Commodity::count() + 1;

        do {
            $kode = sprintf('KMD-%02d', $number++);
        } while (Commodity::where('kode', $kode)->exists());

        return $kode;
    }
}
