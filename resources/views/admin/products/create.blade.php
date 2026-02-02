<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            ➕ เพิ่มสินค้า
        </h2>
    </x-slot>

    <div class="py-8 max-w-xl mx-auto">
        <div class="bg-white shadow rounded p-6">

            <form action="{{ route('admin.products.store') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf

                {{-- หมวดหมู่ --}}
                <div class="mb-4">
                    <label class="block mb-1 font-semibold">หมวดหมู่ *</label>
                    <select name="category_id" required class="w-full border rounded p-2">
                        <option value="">-- เลือกหมวดหมู่ --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- ชื่อสินค้า --}}
                <div class="mb-4">
                    <label class="block mb-1 font-semibold">ชื่อสินค้า *</label>
                    <input type="text"
                           name="name"
                           required
                           class="w-full border rounded p-2">
                </div>

                {{-- รายละเอียด --}}
                <div class="mb-4">
                    <label class="block mb-1 font-semibold">รายละเอียด</label>
                    <textarea name="description"
                              class="w-full border rounded p-2"
                              rows="3"></textarea>
                </div>

                {{-- ราคา --}}
                <div class="mb-4">
                    <label class="block mb-1 font-semibold">ราคา (บาท)</label>
                    <input type="number"
                           step="0.01"
                           name="price"
                           class="w-full border rounded p-2">
                </div>

                {{-- แต้มที่ใช้แลก --}}
                <div class="mb-4">
                    <label class="block mb-1 font-semibold">แต้มที่ใช้แลก</label>
                    <input type="number"
                           name="redeem_points"
                           class="w-full border rounded p-2">
                </div>

                {{-- สถานะ --}}
                <div class="mb-4 space-y-2">
                    <label class="flex items-center gap-2">
                        <input type="checkbox"
                               name="is_active"
                               checked>
                        เปิดใช้งานสินค้า
                    </label>

                    <label class="flex items-center gap-2">
                        <input type="checkbox"
                               name="is_redeemable">
                        เปิดให้แลกด้วยแต้ม
                    </label>
                </div>

                {{-- รูป --}}
                <div class="mb-4">
                    <label class="block mb-1 font-semibold">รูปสินค้า</label>
                    <input type="file" name="image">
                </div>

                <button class="bg-green-600 text-white px-4 py-2 rounded">
                    บันทึก
                </button>

            </form>
        </div>
    </div>
</x-app-layout>
