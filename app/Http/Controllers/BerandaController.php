<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Banner;
use App\Models\Produk;

class BerandaController extends Controller
{
    public function index()
    {
        $banners = Banner::where('is_active', true)->orderBy('position')->get();

        if ($banners->isEmpty()) {
            $banners = collect([
                (object) [
                    'title' => 'Desain Kreatif Tanpa Batas',
                    'subtitle' => 'Eksplorasi gaya produk handcrafted modern yang siap mempercantik ruangan Anda.',
                    'image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=1920&q=80',
                    'button_text' => 'Jelajahi Koleksi',
                    'button_url' => '#koleksi',
                ],
                (object) [
                    'title' => 'Promo Spesial Produk Kreatif',
                    'subtitle' => 'Temukan penawaran desain eksklusif untuk pelanggan setia kami.',
                    'image' => 'https://images.unsplash.com/photo-1544816155-12df9643f363?auto=format&fit=crop&w=1920&q=80',
                    'button_text' => 'Lihat Promo',
                    'button_url' => '#koleksi',
                ],
            ]);
        }

        $produks = Produk::with('jenis')->get();

        return view('beranda', compact('banners', 'produks'));
    }
}
