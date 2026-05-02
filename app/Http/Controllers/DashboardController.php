<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\Produk;
use App\Models\Jenis;
use App\Models\Banner;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (! $request->session()->has('admin_id')) {
                return redirect()->route('admin.login');
            }

            return $next($request);
        });
    }

    public function index()
    {
        return view('dashboard', [
            'adminCount' => Admin::count(),
            'produkCount' => Produk::count(),
            'jenisCount' => Jenis::count(),
            'bannerCount' => Banner::count(),
            'latestProduk' => Produk::latest('created_at')->first(),
            'latestJenis' => Jenis::latest('created_at')->first(),
            'latestBanner' => Banner::latest('created_at')->first(),
            'latestAdmin' => Admin::latest('created_at')->first(),
        ]);
    }
}
