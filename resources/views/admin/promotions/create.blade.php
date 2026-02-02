<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            ➕ เพิ่มโปรโมชั่น
        </h2>
    </x-slot>

    <div class="py-10 max-w-3xl mx-auto">
        <form
            method="POST"
            action="{{ route('admin.promotions.store') }}"
            enctype="multipart/form-data"
            class="space-y-6 bg-white p-6 rounded shadow"
            x-data="{ redeemType: 'once' }"
        >
            @csrf

            <!-- ชื่อ -->
            <div>
                <label class="block mb-1 font-medium">ชื่อโปรโมชั่น</label>
                <input type="text"
                       name="title"
                       class="w-full border rounded p-2"
                       required>
            </div>

            <!-- รายละเอียด -->
            <div>
                <label class="block mb-1 font-medium">รายละเอียด</label>
                <textarea name="description"
                          class="w-full border rounded p-2"
                          rows="3"></textarea>
            </div>

            <!-- ประเภท -->
            <div>
                <label class="block mb-1 font-medium">ประเภทรางวัล</label>
                <select name="redeem_type"
                        x-model="redeemType"
                        class="w-full border rounded p-2">
                    <option value="once">ครั้งเดียว</option>
                    <option value="limited">จำกัด</option>
                    <option value="unlimited">ไม่จำกัด</option>
                </select>
            </div>

            <!-- จำกัดจำนวน (แสดงเฉพาะ limited) -->
            <div
                x-show="redeemType === 'limited'"
                x-transition
                class="grid grid-cols-2 gap-4 bg-gray-50 p-4 rounded border"
            >
                <div>
                    <label class="block text-sm mb-1">ต่อ 1 คน</label>
                    <input type="number"
                           name="max_per_user"
                           min="1"
                           class="w-full border rounded p-2"
                           placeholder="เช่น 1">
                </div>

                <div>
                    <label class="block text-sm mb-1">ต่อวัน</label>
                    <input type="number"
                           name="max_per_day"
                           min="1"
                           class="w-full border rounded p-2"
                           placeholder="เช่น 100">
                </div>
            </div>

            <!-- วันที่ -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block mb-1 font-medium">วันที่เริ่ม</label>
                    <input type="date"
                           name="start_date"
                           class="w-full border rounded p-2">
                </div>

                <div>
                    <label class="block mb-1 font-medium">วันที่สิ้นสุด</label>
                    <input type="date"
                           name="end_date"
                           class="w-full border rounded p-2">
                </div>
            </div>

            <!-- รูป -->
            <div>
                <label class="block mb-1 font-medium">รูปโปรโมชั่น</label>
                <input type="file" name="image">
            </div>

            <!-- สถานะ -->
            <label class="flex items-center gap-2">
                <input type="checkbox" name="is_active" value="1" checked>
                เปิดใช้งาน
            </label>

            <!-- ปุ่ม -->
            <div class="flex gap-2">
                <button class="bg-blue-600 text-white px-4 py-2 rounded">
                    บันทึก
                </button>

                <a href="{{ route('admin.promotions.index') }}"
                   class="bg-gray-500 text-white px-4 py-2 rounded">
                    กลับ
                </a>
            </div>
        </form>
    </div>
</x-app-layout>
