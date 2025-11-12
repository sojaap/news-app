<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Komentar;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    // Halaman utama daftar berita
    public function index()
    {
        $semua_berita = News::with('wartawan', 'komentar')
            ->latest()
            ->get();

        return view('news.index', [
            'news_list' => $semua_berita
        ]);

        $wartawan = Wartawan::find(1);
        $berita_list = $wartawan->news;

        foreach($berita_list as $berita) {
            echo $berita->judul;
        }
        $wartawan = Wartawan::withCount('news')->find(1);
        echo "Jumlah berita: " . $wartawan->news_count;
        // Wartawan yang memiliki minimal 5 berita
        $wartawan_produktif = Wartawan::has('news', '>=', 5)->get();

        // Wartawan yang belum punya berita
        $wartawan_baru = Wartawan::doesntHave('news')->get();

        
    }

    // Halaman detail berita
    public function show(News $news)
    {
        // load relasi wartawan dan komentar
        $news->load('wartawan', 'komentar');

        // kirim data ke view
        return view('news.show', compact('news'));
        
    }

    // Menyimpan komentar baru
    public function storeKomentar(Request $request)
    {
        $validated = $request->validate([
            'news_id' => 'required|exists:news,id',
            'name' => 'required|string|max:100',
            'comment' => 'required|string|max:500',
        ]);

        // Simpan komentar ke database
        Komentar::create([
            'news_id' => $validated['news_id'],
            'nama'    => $validated['name'],
            'isi'     => $validated['comment'],
        ]);

        return redirect()->back()->with('success', 'Komentar Anda berhasil dikirim!');
    }
    
}
