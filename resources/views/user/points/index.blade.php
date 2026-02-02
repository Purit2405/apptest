<h1 class="text-xl font-bold mb-4">แต้มของฉัน</h1>

<div class="bg-white shadow rounded p-4 mb-6">
    <p class="text-gray-600">แต้มคงเหลือ</p>
    <p class="text-3xl font-bold text-blue-600">
        {{ number_format($wallet?->points ?? 0) }} แต้ม
    </p>
</div>
<div class="bg-white shadow rounded overflow-x-auto">
    <table class="w-full border">
        <thead class="bg-gray-100">
            <tr>
                <th class="border p-2">ประเภท</th>
                <th class="border p-2">แต้ม</th>
                <th class="border p-2">ที่มา</th>
                <th class="border p-2">วันที่</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transactions as $t)
                <tr>
                    <td class="border p-2 text-center">
                        @if($t->type === 'earn')
                            <span class="text-green-600 font-bold">รับแต้ม</span>
                        @else   
                            <span class="text-red-600 font-bold">ใช้แต้ม</span>   