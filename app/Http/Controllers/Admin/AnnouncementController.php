<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        return view('admin.pengumuman.index', [
            'announcements' => Announcement::query()->orderByDesc('tanggal')->orderByDesc('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.pengumuman.form', ['announcement' => new Announcement]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'isi' => ['required', 'string'],
            'tanggal' => ['required', 'date'],
        ]);

        Announcement::create($data);

        return redirect()->route('admin.pengumuman.index')->with('status', 'Pengumuman berhasil ditambahkan.');
    }

    public function edit(Announcement $announcement): View
    {
        return view('admin.pengumuman.form', ['announcement' => $announcement]);
    }

    public function update(Request $request, Announcement $announcement): RedirectResponse
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'isi' => ['required', 'string'],
            'tanggal' => ['required', 'date'],
        ]);

        $announcement->update($data);

        return redirect()->route('admin.pengumuman.index')->with('status', 'Perubahan pengumuman berhasil disimpan.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();

        return redirect()->route('admin.pengumuman.index')->with('status', 'Pengumuman berhasil dihapus.');
    }
}
