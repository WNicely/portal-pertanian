<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    use HandlesImageUpload;

    public function index(): View
    {
        return view('admin.berita.index', [
            'news' => News::query()->orderByDesc('tanggal')->orderByDesc('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.berita.form', ['news' => new News]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'isi' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'tanggal' => ['required', 'date'],
        ]);

        $data['gambar'] = $this->uploadImage($request->file('gambar'), 'berita') ?? 'images/berita_panen.jpg';
        News::create($data);

        return redirect()->route('admin.berita.index')->with('status', 'Berita berhasil ditambahkan.');
    }

    public function edit(News $news): View
    {
        return view('admin.berita.form', ['news' => $news]);
    }

    public function update(Request $request, News $news): RedirectResponse
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'isi' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'tanggal' => ['required', 'date'],
        ]);

        $data['gambar'] = $this->replaceImage($request->file('gambar'), $news->gambar, 'berita');
        $news->update($data);

        return redirect()->route('admin.berita.index')->with('status', 'Perubahan berita berhasil disimpan.');
    }

    public function destroy(News $news): RedirectResponse
    {
        $this->deleteImage($news->gambar);
        $news->delete();

        return redirect()->route('admin.berita.index')->with('status', 'Berita berhasil dihapus.');
    }
}
