<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Admin Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Grid เมนูแอดมิน -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <!-- หมวดหมู่ -->
                <a href="{{ route('admin.categories.index') }}"
                   class="block bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                    <h3 class="text-lg font-bold mb-2">📂 จัดการหมวดหมู่</h3>
                    <p class="text-gray-600">
                        เพิ่ม / แก้ไข / ลบ หมวดหมู่สินค้า
                    </p>
                </a>

                <!-- สินค้า -->
                <a href="{{ route('admin.products.index') }}"
                   class="block bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                    <h3 class="text-lg font-bold mb-2">🛒 จัดการสินค้า</h3>
                    <p class="text-gray-600">
                        เพิ่ม / แก้ไข / ลบ สินค้า และจัดการรูปสินค้า
                    </p>
                </a>

                <!-- โปรโมชั่น -->
                <a href="{{ route('admin.promotions.index') }}"
                   class="block bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                    <h3 class="text-lg font-bold mb-2">🎁 จัดการโปรโมชั่น</h3>
                    <p class="text-gray-600">
                        เพิ่ม / แก้ไข / ลบ โปรโมชั่น และกำหนดเงื่อนไขการแลก
                    </p>
                </a>

                <!-- แบนเนอร์ -->
                <a href="{{ route('admin.banners.index') }}"
                   class="block bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                    <h3 class="text-lg font-bold mb-2">🖼️ จัดการแบนเนอร์</h3>
                    <p class="text-gray-600">
                        จัดการแบนเนอร์หน้า Home และลิงก์ไปหน้าอื่น
                    </p>
                </a>

                <!-- สะสมแต้ม -->
<a href="{{ route('admin.points.create') }}"
   class="block bg-white p-6 rounded-lg shadow hover:shadow-lg transition">

    <h3 class="text-lg font-bold mb-2">
        ⭐ สะสมแต้ม
    </h3>

    <p class="text-gray-600">
        เพิ่มแต้มให้ลูกค้าหน้าร้าน
    </p>
</a>

<a href="{{ route('admin.points.history') }}"
   class="block bg-white p-6 rounded-lg shadow hover:shadow-lg transition">

    <h3 class="text-lg font-bold mb-2">
        📜 ประวัติแต้ม
    </h3>

    <p class="text-gray-600">
        ตรวจสอบการได้ / ใช้ แต้มทั้งหมด
    </p>
</a>


                <!-- ผู้ใช้ (ยังไม่ทำ) -->
                <div class="bg-gray-100 p-6 rounded-lg border border-dashed">
                    <h3 class="text-lg font-bold mb-2">👤 จัดการผู้ใช้</h3>
                    <p class="text-gray-500">(กำลังพัฒนา)</p>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
