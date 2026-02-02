<x-app-layout>
<div class="max-w-7xl mx-auto p-6 space-y-10">

    {{-- 🪙 ยอดแต้ม --}}
    <div class="bg-gradient-to-r from-indigo-500 to-purple-600 text-white p-6 rounded-xl shadow">
        <p class="text-sm">แต้มสะสมของคุณ</p>
        <p class="text-4xl font-bold mt-2">
            {{ number_format($wallet->points) }} คะแนน
        </p>
    </div>

    {{-- 🎞 Banner --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        @foreach ($banners as $banner)
            <img src="{{ asset('storage/'.$banner->image) }}"
                 class="rounded-xl shadow">
        @endforeach
    </div>

    {{-- 📂 หมวดหมู่ --}}
    <h2 class="text-xl font-bold">📂 หมวดหมู่</h2>
    <div class="flex gap-3 flex-wrap">
        @foreach ($categories as $cat)
            <span class="px-4 py-2 bg-gray-200 rounded-full text-sm">
                {{ $cat->name }}
            </span>
        @endforeach
    </div>

    {{-- 🎁 โปรโมชั่น --}}
<h2 class="text-xl font-bold">🎁 โปรโมชั่น</h2>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    @forelse ($promotions as $promo)
        <a href="{{ route('user.promotions.show', $promo) }}"
           class="bg-white rounded-xl shadow p-4 hover:shadow-lg transition">

            <h3 class="font-bold text-lg">{{ $promo->title }}</h3>
            <p class="text-sm text-gray-600 line-clamp-2">
                {{ $promo->description }}
            </p>

            <p class="mt-2 font-semibold text-indigo-600">
                ใช้ {{ $promo->redeem_points }} แต้ม
            </p>

        </a>
    @empty
        <p class="text-gray-500">ยังไม่มีโปรโมชั่นในตอนนี้</p>
    @endforelse
</div>


    {{-- 🛒 สินค้า --}}
    <h2 class="text-xl font-bold">🛒 สินค้าแลกแต้ม</h2>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        @foreach ($products as $product)
            <div class="bg-white rounded-xl shadow p-4">
                <img src="{{ asset('storage/'.$product->image) }}"
                     class="h-32 w-full object-cover rounded">

                <h3 class="font-bold mt-2">{{ $product->name }}</h3>

                <p class="text-indigo-600 font-semibold">
                    {{ $product->redeem_points }} แต้ม
                </p>

                @if (!$product->is_redeemable)
                    <p class="text-red-500 text-sm mt-2">
                        ❌ ยังไม่เปิดให้แลก
                    </p>
                @else
                    <form method="POST" action="{{ route('user.redeem.product') }}">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        <button
                            class="mt-3 w-full bg-green-600 text-white py-2 rounded
                            {{ $wallet->points < $product->redeem_points ? 'opacity-50 cursor-not-allowed' : '' }}"
                            {{ $wallet->points < $product->redeem_points ? 'disabled' : '' }}>
                            แลกสินค้า
                        </button>
                    </form>
                @endif
            </div>
        @endforeach
    </div>

</div>
</x-app-layout>
