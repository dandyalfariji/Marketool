<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hero; // <-- 1. Pastikan ini ada
use App\Models\TeamMember; // <-- 2. Pastikan ini ada

class HomeController extends Controller
{
    /**
     * Menampilkan halaman home.
     */
    public function index()
    {
        // 3. Ambil data Hero TERBARU (hanya 1)
        $hero = Hero::latest()->first();

        // 4. Ambil data TeamMember (semua)
        $teamMembers = TeamMember::all();

        // 5. Data statis untuk Media (array kosong)
        $mediaItems = [];

        // 6. Kirim SEMUA data ke view
        return view('home.index', [
            'hero' => $hero,
            'teamMembers' => $teamMembers,
            'mediaItems' => $mediaItems,
        ]);

        // Alternatif jika Anda suka 'compact()':
        // return view('home.index', compact('hero', 'teamMembers', 'mediaItems'));
    }
}