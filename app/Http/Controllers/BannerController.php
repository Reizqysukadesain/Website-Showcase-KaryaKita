<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Banner;

class BannerController extends Controller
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
        $banners = Banner::orderBy('position')->get();
        return view('banner.index', compact('banners'));
    }

    public function create()
    {
        return view('banner.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:500',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:10240',
            'button_text' => 'nullable|string|max:100',
            'button_url' => 'nullable|url|max:255',
            'position' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $filename = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . preg_replace('/[^A-Za-z0-9\-_\.]/', '_', $file->getClientOriginalName());
            if (!file_exists(public_path('uploads/banners'))) {
                mkdir(public_path('uploads/banners'), 0755, true);
            }
            $file->move(public_path('uploads/banners'), $filename);
        }

        Banner::create([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'image' => $filename,
            'button_text' => $request->button_text ?? 'Jelajahi Sekarang',
            'button_url' => $request->button_url ?? '#koleksi',
            'position' => $request->position ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('banner.index')->with('success', 'Banner iklan berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $banner = Banner::findOrFail($id);
        return view('banner.edit', compact('banner'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:10240',
            'button_text' => 'nullable|string|max:100',
            'button_url' => 'nullable|url|max:255',
            'position' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $banner = Banner::findOrFail($id);
        $banner->title = $request->title;
        $banner->subtitle = $request->subtitle;
        $banner->button_text = $request->button_text ?? 'Jelajahi Sekarang';
        $banner->button_url = $request->button_url ?? '#koleksi';
        $banner->position = $request->position ?? 0;
        $banner->is_active = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . preg_replace('/[^A-Za-z0-9\-_\.]/', '_', $file->getClientOriginalName());
            if (!file_exists(public_path('uploads/banners'))) {
                mkdir(public_path('uploads/banners'), 0755, true);
            }
            $file->move(public_path('uploads/banners'), $filename);
            $banner->image = $filename;
        }

        $banner->save();

        return redirect()->route('banner.index')->with('success', 'Banner iklan berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $banner = Banner::findOrFail($id);
        $banner->delete();

        return redirect()->route('banner.index')->with('success', 'Banner iklan berhasil dihapus.');
    }
}
