<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            ✅ ยืนยันตัวตนลูกค้า
        </h2>
    </x-slot>

    <div class="py-8 max-w-xl mx-auto">

        <div class="bg-white p-6 rounded shadow space-y-4">

            {{-- ข้อมูลลูกค้า --}}
            <div class="border-b pb-4">
                <p class="text-gray-600">กรุณาถามลูกค้าเพื่อยืนยัน</p>

                <p class="mt-2">
                    👤 ชื่อ:
                    <span class="font-bold">{{ $user->name }}</span>
                </p>

                <p>
                    📞 เบอร์:
                    <span class="font-bold">{{ $user->phone }}</span>
                </p>
            </div>

            {{-- ฟอร์มเพิ่มแต้ม --}}
            <form method="POST" action="{{ route('admin.points.store') }}" class="space-y-4">
                @csrf

                <input type="hidden" name="user_id" value="{{ $user->id }}">

                <div>
                    <label class="block mb-1 font-medium">
                        จำนวนแต้มที่เพิ่ม
                    </label>
                    <input type="number"
                           name="points"
                           min="1"
                           class="w-full border p-2 rounded"
                           required>
                </div>

                <div>
                    <label class="block mb-1 font-medium">
                        หมายเหตุ (ไม่บังคับ)
                    </label>
                    <textarea name="note"
                              rows="2"
                              class="w-full border p-2 rounded"
                              placeholder="เช่น ซื้อครบ 500 บาท"></textarea>
                </div>

                <div class="flex gap-2">
                    <a href="{{ route('admin.points.create') }}"
                       class="px-4 py-2 bg-gray-300 rounded">
                        ยกเลิก
                    </a>

                    <button class="flex-1 bg-green-600 text-white py-2 rounded">
                        ✅ ยืนยันเพิ่มแต้ม
                    </button>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>
