<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                📂 จัดการหมวดหมู่
            </h2>

            <a href="{{ route('admin.categories.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                + เพิ่มหมวดหมู่
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-6 bg-green-100 text-green-700 px-4 py-2 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

                @forelse ($categories as $category)
                    <div class="bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden">

                        {{-- รูปหมวด --}}
                        <div class="h-40 bg-gray-100 flex items-center justify-center">
                            @if ($category->image)
                                <img src="{{ asset('storage/'.$category->image) }}"
                                     class="w-full h-full object-cover">
                            @else
                                <span class="text-gray-400">ไม่มีรูป</span>
                            @endif
                        </div>

                        <div class="p-4">
                            {{-- ชื่อ --}}
                            <h3 class="text-lg font-bold mb-1">
                                {{ $category->name }}
                            </h3>

                            {{-- สถานะ --}}
                            <p class="text-sm mb-3">
                                สถานะ:
                                <span class="{{ $category->is_active ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $category->is_active ? 'แสดง' : 'ซ่อน' }}
                                </span>
                            </p>

                            {{-- ปุ่ม --}}
                            <div class="flex gap-2">
                                <a href="{{ route('admin.categories.edit', $category->id) }}"
                                   class="flex-1 text-center bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">
                                    ✏️ แก้ไข
                                </a>

                                <form action="{{ route('admin.categories.destroy', $category->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('ลบหมวดหมู่นี้หรือไม่?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">
                                        🗑️
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="col-span-full text-center text-gray-500">
                        ยังไม่มีหมวดหมู่
                    </p>
                @endforelse

            </div>
        </div>
    </div>
</x-app-layout>
