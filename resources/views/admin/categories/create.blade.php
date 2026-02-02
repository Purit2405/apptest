{{-- resources/views/admin/categories/create.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            เพิ่มหมวดหมู่
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg p-6">

                <form action="{{ route('admin.categories.store') }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf

                    {{-- ชื่อหมวด --}}
                    <div class="mb-4">
                        <label class="block mb-1">ชื่อหมวดหมู่</label>
                        <input type="text" name="name"
                               class="w-full border rounded px-3 py-2"
                               required>
                    </div>

                    {{-- รายละเอียด --}}
                    <div class="mb-4">
                        <label class="block mb-1">รายละเอียด</label>
                        <textarea name="description"
                                  class="w-full border rounded px-3 py-2"
                                  rows="3"></textarea>
                    </div>

                    {{-- รูป --}}
                    <div class="mb-4">
                        <label class="block mb-1">รูปหมวดหมู่</label>
                        <input type="file" name="image">
                    </div>

                    {{-- สถานะ --}}
                    <div class="mb-4">
                        <label>
                            <input type="checkbox" name="is_active" checked>
                            แสดงหมวดหมู่
                        </label>
                    </div>

                    <div class="flex gap-2">
                        <button type="submit"
                                class="bg-green-600 text-white px-4 py-2 rounded">
                            บันทึก
                        </button>

                        <a href="{{ route('admin.categories.index') }}"
                           class="bg-gray-500 text-white px-4 py-2 rounded">
                            ยกเลิก
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
