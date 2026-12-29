<?php

// Tujuan file: banner beranda (UC-52).

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BannerRequest;
use App\Models\Banner;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminBannerController extends Controller
{
    /** Daftar banner. */
    public function index(): View
    {
        return view('admin.banners.index', ['banners' => Banner::orderBy('sort_order')->paginate(15)]);
    }

    /** Form tambah. */
    public function create(): View
    {
        return view('admin.banners.form', ['banner' => new Banner(['is_active' => true, 'sort_order' => 1])]);
    }

    /** Simpan banner. */
    public function store(BannerRequest $request): RedirectResponse
    {
        Banner::create($this->data($request));

        return redirect()->route('admin.banners.index')->with('success', 'Banner ditambahkan.');
    }

    /** Form ubah. */
    public function edit(Banner $banner): View
    {
        return view('admin.banners.form', compact('banner'));
    }

    /** Simpan perubahan. */
    public function update(BannerRequest $request, Banner $banner): RedirectResponse
    {
        $banner->update($this->data($request));

        return redirect()->route('admin.banners.index')->with('success', 'Banner diperbarui.');
    }

    /** Hapus banner. */
    public function destroy(Banner $banner): RedirectResponse
    {
        $banner->delete();

        return back()->with('success', 'Banner dihapus.');
    }

    /** Data tervalidasi beserta gambar bila diunggah. */
    private function data(BannerRequest $request): array
    {
        $data = ['is_active' => $request->boolean('is_active')] + $request->safe()->except('image');

        return $request->hasFile('image') ? $data + ['image_path' => $request->file('image')->store('banners', 'public')] : $data;
    }
}
