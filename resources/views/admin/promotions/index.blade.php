<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            📢 จัดการโปรโมชั่น
        </h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto px-4">

        {{-- success message --}}
        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        {{-- ปุ่มเพิ่ม --}}
        <a href="{{ route('admin.promotions.create') }}"
           class="inline-block mb-4 bg-blue-600 text-white px-4 py-2 rounded">
            ➕ เพิ่มโปรโมชั่น
        </a>

        {{-- grid --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            @forelse ($promotions as $promo)
                <div class="bg-white shadow rounded p-4">

                    {{-- รูป --}}
                    @if ($promo->image)
                        <img src="{{ asset('storage/'.$promo->image) }}"
                             class="w-full h-40 object-cover rounded mb-3">
                    @else
                        <div class="w-full h-40 bg-gray-200 rounded mb-3 flex items-center justify-center text-gray-500">
                            ไม่มีรูป
                        </div>
                    @endif

                    {{-- ข้อมูล --}}
                    <h3 class="font-bold text-lg">
                        {{ $promo->title }}
                    </h3>

                    <p class="text-sm text-gray-500">
                        ประเภท: {{ $promo->redeem_type }}
                    </p>

                    <p class="mt-1">
                        สถานะ:
                        <span class="{{ $promo->is_active ? 'text-green-600' : 'text-red-600' }}">
                            {{ $promo->is_active ? 'เปิดใช้งาน' : 'ปิดใช้งาน' }}
                        </span>
                    </p>

                    {{-- ปุ่มจัดการ --}}
                    <div class="flex gap-2 mt-4">
                        <a href="{{ route('admin.promotions.edit', $promo) }}"
                           class="bg-yellow-500 text-white px-3 py-1 rounded text-sm">
                            แก้ไข
                        </a>

                        <form action="{{ route('admin.promotions.destroy', $promo) }}"
                              method="POST"
                              onsubmit="return confirm('ลบโปรโมชั่นนี้?')">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-600 text-white px-3 py-1 rounded text-sm">
                                ลบ
                            </button>
                        </form>
                    </div>

                </div>
            @empty
                <p class="text-gray-500">ยังไม่มีโปรโมชั่น</p>
            @endforelse

        </div>
    </div>
</x-app-layout>
