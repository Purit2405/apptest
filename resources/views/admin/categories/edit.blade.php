<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            ✏️ แก้ไขหมวดหมู่
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg p-6">

                <form action="{{ route('admin.categories.update', $category->id) }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- ชื่อหมวดหมู่ --}}
                    <div class="mb-4">
                        <label class="block mb-1 font-medium">ชื่อหมวดหมู่</label>
                        <input type="text"
                               name="name"
                               value="{{ old('name', $category->name) }}"
                               class="w-full border rounded px-3 py-2"
                               required>
                    </div>

                    {{-- รายละเอียด --}}
                    <div class="mb-4">
                        <label class="block mb-1 font-medium">รายละเอียด</label>
                        <textarea name="description"
                                  rows="3"
                                  class="w-full border rounded px-3 py-2">{{ old('description', $category->description) }}</textarea>
                    </div>

                    {{-- รูปหมวดหมู่ / preview --}}
                    <div class="mb-4">
                        <label class="block mb-1 font-medium">รูปหมวดหมู่</label>

                        <img id="preview-image"
                             src="{{ $category->image ? asset('storage/'.$category->image) : '' }}"
                             class="w-32 h-32 object-cover rounded mb-2
                                    {{ $category->image ? '' : 'hidden' }}">

                        @if (!$category->image)
                            <p id="no-image-text" class="text-gray-500">
                                ยังไม่มีรูป
                            </p>
                        @endif
                    </div>

                    {{-- เลือกรูปใหม่ --}}
                    <div class="mb-4">
                        <label class="block mb-1 font-medium">
                            เปลี่ยนรูป (ถ้ามี)
                        </label>
                        <input type="file"
                               name="image"
                               accept="image/*"
                               onchange="previewImage(event)">
                    </div>

                    {{-- สถานะ --}}
                    <div class="mb-6">
                        <label class="inline-flex items-center gap-2">
                            <input type="checkbox"
                                   name="is_active"
                                   value="1"
                                   {{ $category->is_active ? 'checked' : '' }}>
                            <span>แสดงหมวดหมู่</span>
                        </label>
                    </div>

                    {{-- ปุ่ม --}}
                    <div class="flex gap-2">
                        <button type="submit"
                                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                            💾 บันทึกการแก้ไข
                        </button>

                        <a href="{{ route('admin.categories.index') }}"
                           class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                            ↩ กลับ
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>

    {{-- Script preview รูป --}}
    <script>
        function previewImage(event) {
            const input = event.target;
            const preview = document.getElementById('preview-image');
            const noImageText = document.getElementById('no-image-text');

            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');

                    if (noImageText) {
                        noImageText.style.display = 'none';
                    }
                };

                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>

</x-app-layout>
