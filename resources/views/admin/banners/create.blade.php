<x-app-layout>
<div class="max-w-xl mx-auto py-10"
     x-data="{ type: 'none' }">

<form method="POST"
      enctype="multipart/form-data"
      action="{{ route('admin.banners.store') }}"
      class="space-y-4 bg-white p-6 rounded shadow">

@csrf

<input type="text" name="title"
       placeholder="ชื่อแบนเนอร์"
       class="w-full border p-2" required>

<textarea name="description"
          class="w-full border p-2"
          placeholder="คำอธิบาย"></textarea>

<input type="file" name="image"
       class="w-full border p-2" required>

<select name="link_type" x-model="type"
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
            <option value="{{ $promo->id }}">
                {{ $promo->title }}
            </option>
        @endforeach
    </select>
</div>

{{-- สินค้า --}}
<div x-show="type === 'product'">
    <select name="link_id" class="w-full border p-2">
        @foreach($products as $product)
            <option value="{{ $product->id }}">
                {{ $product->name }}
            </option>
        @endforeach
    </select>
</div>

{{-- URL --}}
<div x-show="type === 'url'">
    <input type="url" name="link_url"
           placeholder="https://example.com"
           class="w-full border p-2">
</div>

<label class="flex items-center gap-2">
    <input type="checkbox" name="is_active"
           @checked($banner->is_active)>
    เปิดใช้งานแบนเนอร์
</label>


<button class="bg-blue-600 text-white px-4 py-2 rounded w-full">
    บันทึก
</button>

</form>
</div>
</x-app-layout>
