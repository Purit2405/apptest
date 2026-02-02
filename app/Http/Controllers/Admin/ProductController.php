<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * แสดงสินค้าทั้งหมด
     */
    public function index()
    {
        $products = Product::with('category')->latest()->get();
        return view('admin.products.index', compact('products'));
    }

    /**
     * หน้าเพิ่มสินค้า (ต้องเลือกหมวดหมู่)
     */
    public function create()
    {
        // 🔥 ต้องมีหมวดหมู่ก่อนถึงจะเพิ่มสินค้าได้
        $categories = Category::where('is_active', true)->get();

        if ($categories->count() === 0) {
            return redirect()
                ->route('admin.categories.create')
                ->with('error', 'กรุณาสร้างหมวดหมู่ก่อนเพิ่มสินค้า');
        }

        return view('admin.products.create', compact('categories'));
    }

    /**
     * บันทึกสินค้าใหม่
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_id'    => 'required|exists:categories,id',
            'name'           => 'required|string|max:255',
            'description'    => 'nullable|string',
            'price'          => 'nullable|numeric|min:0',
            'redeem_points'  => 'nullable|integer|min:0',
            'image'          => 'nullable|image|max:2048',
        ]);

        $category = Category::findOrFail($request->category_id);
        $slug = Str::slug($request->name);

        // 📂 จัดโฟลเดอร์รูปตามหมวดหมู่
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')
                ->store("products/{$category->slug}", 'public');
        }

        Product::create([
            'category_id'     => $category->id,
            'name'            => $request->name,
            'slug'            => $slug,
            'description'     => $request->description,
            'price'           => $request->price,
            'redeem_points'   => $request->redeem_points,
            'is_redeemable'   => $request->filled('redeem_points'),
            'is_active'       => $request->has('is_active'),
            'is_redeemable'  => $request->has('is_redeemable'),
            'image'           => $imagePath,
        ]);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'เพิ่มสินค้าเรียบร้อย');
    }

      public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
{
    $request->validate([
        'category_id'   => 'required',
        'name'          => 'required',
        'price'         => 'nullable|numeric',
        'redeem_points' => 'nullable|integer|min:0',
    ]);

    $data = [
        'category_id'   => $request->category_id,
        'name'          => $request->name,
        'description'   => $request->description,
        'price'         => $request->price,
        'redeem_points' => $request->redeem_points,
        'is_active'     => $request->has('is_active'),
        'is_redeemable' => $request->has('is_redeemable'),
    ];

    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')
            ->store('products', 'public');
    }

    $product->update($data);

    return redirect()
        ->route('admin.products.index')
        ->with('success', 'อัปเดตสินค้าเรียบร้อย');
}


    public function destroy(Product $product)
{
    // ลบรูป (ถ้ามี)
    if ($product->image && Storage::disk('public')->exists($product->image)) {
        Storage::disk('public')->delete($product->image);
    }

    // ลบข้อมูลสินค้า
    $product->delete();

    return redirect()
        ->route('admin.products.index')
        ->with('success', 'ลบสินค้าเรียบร้อยแล้ว');
}
}
