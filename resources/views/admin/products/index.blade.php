<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            📦 จัดการสินค้า
        </h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto px-4">

        <a href="{{ route('admin.products.create') }}"
           class="inline-block mb-4 bg-blue-600 text-white px-4 py-2 rounded">
            ➕ เพิ่มสินค้า
        </a>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse ($products as $product)
                <div class="bg-white shadow rounded p-4">

                    {{-- รูป --}}
                    @if ($product->image)
                        <img src="{{ asset('storage/'.$product->image) }}"
                             class="w-full h-40 object-cover rounded mb-3">
                    @else
                        <div class="w-full h-40 bg-gray-200 rounded mb-3 flex items-center justify-center">
                            ไม่มีรูป
                        </div>
                    @endif

                    {{-- ข้อมูล --}}
                    <h3 class="font-bold text-lg">{{ $product->name }}</h3>
                    <p class="text-sm text-gray-500">
                        หมวดหมู่: {{ $product->category->name }}
                    </p>

                    <p class="mt-1">
                        💰 {{ number_format($product->price, 2) }} บาท
                    </p>

                    <p class="mt-1">
                        ⭐ แต้มที่ใช้แลก: {{ $product->redeem_points ?? 'ไม่สามารถแลกแต้มได้' }}

                    <div class="flex gap-2 mt-4">
                        <a href="{{ route('admin.products.edit', $product) }}"
                           class="bg-yellow-500 text-white px-3 py-1 rounded text-sm">
                            แก้ไข
                        </a>

                        <form action="{{ route('admin.products.destroy', $product) }}"
                              method="POST"
                              onsubmit="return confirm('ลบสินค้านี้?')">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-600 text-white px-3 py-1 rounded text-sm">
                                ลบ
                            </button>
                        </form>
                    </div>

                </div>
            @empty
                <p class="text-gray-500">ยังไม่มีสินค้า</p>
            @endforelse
        </div>
    </div>
</x-app-layout>
