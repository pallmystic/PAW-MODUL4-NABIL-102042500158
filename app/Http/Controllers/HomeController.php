<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman katalog buku dengan fitur pencarian, filter, sorting, dan paginasi.
     */
    public function index(Request $request)
    {
        $search   = $request->input('search');
        $penerbit = $request->input('penerbit');
        $status   = $request->input('status');
        $sort     = $request->input('sort');

        // TODO 3: Lengkapi logika index():
        // 1. Pencarian berdasarkan judul, penulis, atau penerbit jika ada input 'search'
        $query = Buku::query()
            ->when($search, function ($q, $search) {
                $q->where(function ($w) use ($search) {
                    $w->where('judul', 'like', "%{$search}%")
                      ->orWhere('penulis', 'like', "%{$search}%")
                      ->orWhere('penerbit', 'like', "%{$search}%");
                });
            })
            // 2. Filter penerbit dan filter ketersediaan stok
            ->when($penerbit, fn ($q, $p) => $q->where('penerbit', $p))
            ->when($status === 'tersedia', fn ($q) => $q->where('stok', '>', 0))
            ->when($status === 'habis', fn ($q) => $q->where('stok', '<=', 0));

        // 3. Pengurutan berdasarkan input 'sort' (judul, tahun, stok, default: latest)
        match ($sort) {
            'judul' => $query->orderBy('judul'),
            'tahun' => $query->orderByDesc('tahun_terbit'),
            'stok'  => $query->orderByDesc('stok'),
            default => $query->latest(),
        };

        // 4. Paginasi 5 data per halaman dengan withQueryString()
        $buku = $query->paginate(5)->withQueryString();

        // 5. List penerbit unik untuk opsi dropdown filter
        $listPenerbit = Buku::select('penerbit')->distinct()->orderBy('penerbit')->pluck('penerbit');

        // 6. Return view 'home' dengan data buku dan list penerbit
        return view('home', compact('buku', 'listPenerbit'));
    }

    /**
     * Menampilkan halaman detail informasi sebuah buku untuk publik/mahasiswa.
     */
    public function show(Buku $buku)
    {
        // TODO 3: Kembalikan view 'home_show' membawa data $buku
        return view('home_show', compact('buku'));
    }
}