<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promotion;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class PromotionController extends Controller
{
    public function index()
    {
        $promotions = Promotion::latest()->get();
        return view('admin.promotions.index', compact('promotions'));
    }

    public function create()
    {
        return view('admin.promotions.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string',
            'redeem_type'  => 'required|in:once,limited,unlimited',
            'max_per_user' => 'nullable|integer|min:1',
            'max_per_day'  => 'nullable|integer|min:1',
            'start_date'   => 'nullable|date',
            'end_date'     => 'nullable|date|after_or_equal:start_date',
            'image'        => 'nullable|image',
            'is_active'    => 'nullable|boolean',
        ]);

        // slug ไม่ซ้ำ
        $validated['slug'] = Str::slug($validated['title']) . '-' . uniqid();

        // จัดการตามประเภท
        if ($validated['redeem_type'] === 'once') {
            $validated['max_per_user'] = 1;
            $validated['max_per_day']  = null;
        }

        if ($validated['redeem_type'] === 'unlimited') {
            $validated['max_per_user'] = null;
            $validated['max_per_day']  = null;
        }

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('promotions', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active');

        Promotion::create($validated);

        return redirect()
            ->route('admin.promotions.index')
            ->with('success', 'เพิ่มโปรโมชั่นเรียบร้อย');
    }

    public function edit(Promotion $promotion)
    {
        return view('admin.promotions.edit', compact('promotion'));
    }

    public function update(Request $request, Promotion $promotion)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string',
            'redeem_type'  => 'required|in:once,limited,unlimited',
            'max_per_user' => 'nullable|integer|min:1',
            'max_per_day'  => 'nullable|integer|min:1',
            'start_date'   => 'nullable|date',
            'end_date'     => 'nullable|date|after_or_equal:start_date',
            'image'        => 'nullable|image',
            'is_active'    => 'nullable|boolean',
        ]);

        // slug ใหม่ (ถ้าเปลี่ยนชื่อ)
        $validated['slug'] = Str::slug($validated['title']) . '-' . $promotion->id;

        // logic ตามประเภท
        if ($validated['redeem_type'] === 'once') {
            $validated['max_per_user'] = 1;
            $validated['max_per_day']  = null;
        }

        if ($validated['redeem_type'] === 'unlimited') {
            $validated['max_per_user'] = null;
            $validated['max_per_day']  = null;
        }

        if ($request->hasFile('image')) {
            if ($promotion->image) {
                Storage::disk('public')->delete($promotion->image);
            }

            $validated['image'] = $request->file('image')
                ->store('promotions', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active');

        $promotion->update($validated);

        return redirect()
            ->route('admin.promotions.index')
            ->with('success', 'แก้ไขโปรโมชั่นเรียบร้อย');
    }

    public function destroy(Promotion $promotion)
    {
        if ($promotion->image) {
            Storage::disk('public')->delete($promotion->image);
        }

        $promotion->delete();

        return redirect()
            ->route('admin.promotions.index')
            ->with('success', 'ลบโปรโมชั่นเรียบร้อย');
    }
}
