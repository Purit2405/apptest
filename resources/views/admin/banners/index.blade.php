<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            🖼️ จัดการแบนเนอร์
        </h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto px-4">

        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        <a href="{{ route('admin.banners.create') }}"
           class="inline-block mb-4 bg-blue-600 text-white px-4 py-2 rounded">
            ➕ เพิ่มแบนเนอร์
        </a>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($banners as $banner)
                <div class="bg-white shadow rounded p-4">

                    @if($banner->image)
                        <img src="{{ asset('storage/'.$banner->image) }}"
                             class="w-full h-40 object-cover rounded mb-3">
                    @else
                        <div class="h-40 bg-gray-200 flex items-center justify-center rounded mb-3">
                            ไม่มีรูป
                        </div>
                    @endif

                    <h3 class="font-bold text-lg">{{ $banner->title }}</h3>
                    <p class="text-sm text-gray-500">{{ $banner->description }}</p>

                    <p class="mt-1 text-sm">
                        สถานะ:
                        <span class="{{ $banner->show_on_home ? 'text-green-600' : 'text-red-600' }}">
                            {{ $banner->show_on_home ? 'แสดงหน้า Home' : 'ไม่แสดง' }}
                        </span>
                    </p>

                    <div class="flex gap-2 mt-4">
                        <a href="{{ route('admin.banners.edit', $banner) }}"
                           class="bg-yellow-500 text-white px-3 py-1 rounded text-sm">
                            แก้ไข
                        </a>

                        <form action="{{ route('admin.banners.destroy', $banner) }}"
                              method="POST"
                              onsubmit="return confirm('ลบแบนเนอร์นี้?')">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-600 text-white px-3 py-1 rounded text-sm">
                                ลบ
                            </button>
                        </form>
                    </div>

                </div>
            @empty
                <p class="text-gray-500">ยังไม่มีแบนเนอร์</p>
            @endforelse
        </div>
    </div>
</x-app-layout>
