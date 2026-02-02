<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    
    /**
     * แสดงรายการหมวดหมู่
     */
    public function index()
    {
        $categories = Category::latest()->get();
        return view('admin.categories.index', compact('categories'));
    }

    /**
     * หน้าเพิ่มหมวดหมู่
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * บันทึกหมวดหมู่ใหม่
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
        ]);

        $slug = Str::slug($request->name);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')
                ->store("categories/{$slug}", 'public');
        }

        Category::create([
            'name'        => $request->name,
            'slug'        => $slug,
            'description' => $request->description,
            'image'       => $imagePath,
            'is_active'   => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'เพิ่มหมวดหมู่เรียบร้อย');
    }
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
    }
    public function update(Request $request, $id)
{
    $category = Category::findOrFail($id);

    $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    // slug ใหม่ (ถ้าชื่อเปลี่ยน)
    $newSlug = Str::slug($request->name);

    $category->name = $request->name;
    $category->slug = $newSlug;
    $category->description = $request->description;
    $category->is_active = $request->has('is_active');

    // ถ้ามีการอัปโหลดรูปใหม่
    if ($request->hasFile('image')) {

        // ลบรูปเก่า
        if ($category->image && Storage::disk('public')->exists($category->image)) {
            Storage::disk('public')->delete($category->image);
        }

        // อัปโหลดรูปใหม่ (แยกตาม slug)
        $path = $request->file('image')
            ->store("categories/{$newSlug}", 'public');

        $category->image = $path;
    }

    $category->save();

    return redirect()
        ->route('admin.categories.index')
        ->with('success', 'อัปเดตหมวดหมู่เรียบร้อย');
}


    public function destroy(Category $category)
{
    // ลบรูป (ถ้ามี)
    if ($category->image && Storage::disk('public')->exists($category->image)) {
        Storage::disk('public')->delete($category->image);
    }

    // ลบข้อมูล
    $category->delete();

    return redirect()
        ->route('admin.categories.index')
        ->with('success', 'ลบหมวดหมู่เรียบร้อยแล้ว');
}
}
