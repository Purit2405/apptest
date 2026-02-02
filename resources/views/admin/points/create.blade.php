<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            ➕ เพิ่มแต้มให้ลูกค้า
        </h2>
    </x-slot>

    <div class="py-8 max-w-xl mx-auto">

        {{-- success --}}
        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        {{-- error --}}
        @if($errors->any())
            <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST"
              action="{{ route('admin.points.find') }}"
              class="bg-white p-6 rounded shadow space-y-4">
            @csrf

            <div>
                <label class="block mb-1 font-medium">
                    เบอร์โทรศัพท์ลูกค้า
                </label>
                <input type="text"
                       name="phone"
                       placeholder="เช่น 0812345678"
                       class="w-full border p-2 rounded"
                       required>
            </div>

            <button class="w-full bg-blue-600 text-white py-2 rounded">
                🔍 ค้นหาลูกค้า
            </button>
        </form>
    </div>
</x-app-layout>
