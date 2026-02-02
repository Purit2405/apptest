<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Product;
use App\Models\Promotion;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::latest()->get();
        return view('admin.banners.index', compact('banners'));
    }

    public function create()
    {
        return view('admin.banners.create', [
            'products'   => Product::all(),
            'promotions' => Promotion::all(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'required|image|max:2048',

            'link_type'   => 'required|in:none,product,promotion,url',
            'link_id'     => 'nullable|integer',
            'link_url'    => 'nullable|url',

            // ✅ ใช้แค่นี้พอ
            'is_active'   => 'nullable|boolean',

            'start_date'  => 'nullable|date',
            'end_date'    => 'nullable|date|after_or_equal:start_date',
        ]);

        $data['slug']      = Str::slug($data['title']);
        $data['is_active'] = $request->boolean('is_active');

        // 📷 อัปโหลดรูป
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                ->store('banners', 'public');
        }

        // 🔗 จัดการ link
        if ($data['link_type'] !== 'url') {
            $data['link_url'] = null;
        }

        if ($data['link_type'] === 'none') {
            $data['link_id'] = null;
        }

        Banner::create($data);

        return redirect()
            ->route('admin.banners.index')
            ->with('success', 'เพิ่มแบนเนอร์เรียบร้อย');
    }

    public function edit(Banner $banner)
    {
        return view('admin.banners.edit', [
            'banner'     => $banner,
            'products'   => Product::all(),
            'promotions' => Promotion::all(),
        ]);
    }

    public function update(Request $request, Banner $banner)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|max:2048',

            'link_type'   => 'required|in:none,product,promotion,url',
            'link_id'     => 'nullable|integer',
            'link_url'    => 'nullable|url',

            'is_active'   => 'nullable|boolean',

            'start_date'  => 'nullable|date',
            'end_date'    => 'nullable|date|after_or_equal:start_date',
        ]);

        $data['slug']      = Str::slug($data['title']);
        $data['is_active'] = $request->boolean('is_active');

        // 📷 เปลี่ยนรูป
        if ($request->hasFile('image')) {
            if ($banner->image) {
                Storage::disk('public')->delete($banner->image);
            }

            $data['image'] = $request->file('image')
                ->store('banners', 'public');
        }

        // 🔗 link logic
        if ($data['link_type'] !== 'url') {
            $data['link_url'] = null;
        }

        if ($data['link_type'] === 'none') {
            $data['link_id'] = null;
        }

        $banner->update($data);

        return redirect()
            ->route('admin.banners.index')
            ->with('success', 'อัปเดตแบนเนอร์เรียบร้อย');
    }

    public function destroy(Banner $banner)
    {
        if ($banner->image) {
            Storage::disk('public')->delete($banner->image);
        }

        $banner->delete();

        return back()->with('success', 'ลบแบนเนอร์แล้ว');
    }
}
