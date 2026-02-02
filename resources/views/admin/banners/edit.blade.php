<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            ✏️ แก้ไขแบนเนอร์
        </h2>
    </x-slot>

    <div class="py-10 max-w-3xl mx-auto"
         x-data="{ type: '{{ $banner->link_type }}' }">

        <form method="POST"
              action="{{ route('admin.banners.update', $banner) }}"
              enctype="multipart/form-data"
              class="space-y-4 bg-white p-6 rounded shadow">

            @csrf
            @method('PUT')

            {{-- ชื่อ --}}
            <input type="text" name="title"
                   value="{{ old('title', $banner->title) }}"
                   class="w-full border p-2"
                   required>

            {{-- คำอธิบาย --}}
            <textarea name="description"
                      class="w-full border p-2">{{ old('description', $banner->description) }}</textarea>

            {{-- รูป --}}
            @if($banner->image)
                <img src="{{ asset('storage/'.$banner->image) }}"
                     class="w-40 rounded mb-2">
            @endif

            <input type="file" name="image" class="w-full border p-2">

            {{-- ประเภทลิงก์ --}}
            <select name="link_type"
                    x-model="type"
                    class="w-full border p-2">
                <option value="none">ไม่ลิงก์</option>
                <option value="promotion">ไปโปรโมชั่น</option>
                <option value="product">ไปสินค้า</option>
                <option value="url">ไป URL</option>
            </select>

            {{-- โปรโมชั่น --}}
            <div x-show="type === 'promotion'">
                <select name="link_id" class="w-full border p-2">
                    @foreach($promotions as $promo)
                        <option value="{{ $promo->id }}"
                            @selected($banner->link_id == $promo->id)>
                            {{ $promo->title }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- สินค้า --}}
            <div x-show="type === 'product'">
                <select name="link_id" class="w-full border p-2">
                    @foreach($products as $product)
                        <option value="{{ $product->id }}"
                            @selected($banner->link_id == $product->id)>
                            {{ $product->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- URL --}}
            <div x-show="type === 'url'">
                <input type="url" name="link_url"
                       value="{{ old('link_url', $banner->link_url) }}"
                       class="w-full border p-2"
                       placeholder="https://example.com">
            </div>

            {{-- วันที่ --}}
            <div class="flex gap-2">
                <input type="date" name="start_date"
                       value="{{ optional($banner->start_date)->format('Y-m-d') }}"
                       class="border p-2 w-full">

                <input type="date" name="end_date"
                       value="{{ optional($banner->end_date)->format('Y-m-d') }}"
                       class="border p-2 w-full">
            </div>

            {{-- แสดงหน้า Home --}}
            <label class="flex items-center gap-2">
                <input type="checkbox" name="show_on_home" value="1"
                       @checked($banner->show_on_home)>
                แสดงหน้า Home
            </label>

            {{-- เปิด / ปิด --}}
            <label class="flex items-center gap-2">
                <input type="checkbox" name="is_active" value="1"
                       @checked($banner->is_active)>
                เปิดใช้งาน
            </label>

            <button class="bg-green-600 text-white px-4 py-2 rounded w-full">
                อัปเดต
            </button>
        </form>
    </div>
</x-app-layout>
