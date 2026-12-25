<?php

namespace App\Http\Controllers;

use App\Models\Commodity;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $kategori = $request->string('kategori')->toString();
        $kategori = in_array($kategori, array_merge(['semua'], Commodity::KATEGORI), true) ? $kategori : 'semua';

        $urutan = $request->string('urutan')->toString() === 'masa-panen' ? 'masa-panen' : 'terbaru';
        $q = trim($request->string('q')->toString());

        $query = Commodity::query();

        if ($kategori !== 'semua') {
            $query->where('kategori', $kategori);
        }

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('nama', 'like', "%{$q}%")
                    ->orWhere('lokasi_kebun', 'like', "%{$q}%");
            });
        }

        if ($urutan === 'masa-panen') {
            $query->orderBy('masa_panen')->orderBy('id');
        } else {
            $query->orderByDesc('created_at')->orderByDesc('id');
        }

        return view('katalog.index', [
            'commodities' => $query->get(),
            'totalSemua' => Commodity::count(),
            'kategori' => $kategori,
            'urutan' => $urutan,
            'q' => $q,
        ]);
    }

    public function show(Commodity $commodity): View
    {
        return view('katalog.show', [
            'commodity' => $commodity,
            'lainnya' => Commodity::whereKeyNot($commodity->id)->orderBy('id')->limit(3)->get(),
        ]);
    }
}
