<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// Models
use App\Models\Banner;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\Category;
use App\Models\PointTransaction;

class UserPointController extends Controller
{
    /**
     * 🏠 หน้า Home
     */
    public function index()
    {
        $user = auth()->user();

        // 🪙 Wallet
        $wallet = $user->wallet()->firstOrCreate(
            ['user_id' => $user->id],
            ['points' => 0]
        );

        return view('user.home', [
            'wallet' => $wallet,

         
            // 🖼 Banner
            'banners' => Banner::where('is_active', true)->get(),


            // 📂 Category
            'categories' => Category::where('is_active', true)->get(),

            // 🎁 Promotion
            'promotions' => Promotion::where('is_active', true)
                ->whereDate('start_date', '<=', now())
                ->whereDate('end_date', '>=', now())
                ->get(),

            // 🛒 Product
            'products' => Product::where('is_active', true)
                ->where('is_redeemable', true)
                ->get(),
        ]);
    }

    /**
     * 🎁 แลกโปรโมชั่น
     */
    public function redeemPromotion(Request $request)
    {
        $request->validate([
            'promotion_id' => 'required|exists:promotions,id',
        ]);

        $user = auth()->user();
        $promotion = Promotion::findOrFail($request->promotion_id);
        $wallet = $user->wallet;

        if (!$promotion->is_active) {
            return back()->withErrors('โปรโมชั่นนี้ยังไม่เปิดให้แลก');
        }

        if ($wallet->points < $promotion->redeem_points) {
            return back()->withErrors('แต้มของคุณไม่เพียงพอ');
        }

        DB::transaction(function () use ($wallet, $promotion, $user) {
            $wallet->decrement('points', $promotion->redeem_points);

            PointTransaction::create([
                'user_id'      => $user->id,
                'type'         => 'redeem',
                'points'       => $promotion->redeem_points,
                'source'       => 'promotion',
                'reference_id' => $promotion->id,
                'note'         => $promotion->title,
            ]);
        });

        return back()->with('success', 'แลกโปรโมชั่นสำเร็จ 🎉');
    }

    /**
     * 🛒 แลกสินค้า
     */
    public function redeemProduct(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $user = auth()->user();
        $product = Product::findOrFail($request->product_id);
        $wallet = $user->wallet;

        if (!$product->is_redeemable) {
            return back()->withErrors('สินค้านี้ยังไม่เปิดให้แลก');
        }

        if ($wallet->points < $product->redeem_points) {
            return back()->withErrors('แต้มของคุณไม่เพียงพอ');
        }

        DB::transaction(function () use ($wallet, $product, $user) {
            $wallet->decrement('points', $product->redeem_points);

            PointTransaction::create([
                'user_id'      => $user->id,
                'type'         => 'redeem',
                'points'       => $product->redeem_points,
                'source'       => 'product',
                'reference_id' => $product->id,
                'note'         => $product->name,
            ]);
        });

        return back()->with('success', 'แลกสินค้าสำเร็จ 🎉');
    }
}
