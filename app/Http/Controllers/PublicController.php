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
}
