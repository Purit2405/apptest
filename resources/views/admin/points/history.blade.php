<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            📜 ประวัติการใช้แต้ม
        </h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto px-4">

        <div class="bg-white shadow rounded overflow-x-auto">
            <table class="w-full border">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border p-2">ผู้ใช้</th>
                        <th class="border p-2">ประเภท</th>
                        <th class="border p-2">แต้ม</th>
                        <th class="border p-2">ที่มา</th>
                        <th class="border p-2">แอดมิน</th>
                        <th class="border p-2">วันที่</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $t)
                        <tr>
                            <td class="border p-2">
                                {{ $t->user->name }} <br>
                                <span class="text-sm text-gray-500">
                                    {{ $t->user->phone }}
                                </span>
                            </td>

                            <td class="border p-2 text-center">
                                @if($t->type === 'earn')
                                    <span class="text-green-600 font-bold">รับแต้ม</span>
                                @else
                                    <span class="text-red-600 font-bold">ใช้แต้ม</span>
                                @endif
                            </td>

                            <td class="border p-2 text-center">
                                {{ $t->points }}
                            </td>

                            <td class="border p-2">
                                {{ $t->source ?? '-' }}
                            </td>

                            <td class="border p-2">
                                {{ $t->admin?->name ?? '-' }}
                            </td>

                            <td class="border p-2 text-sm">
                                {{ $t->created_at->format('d/m/Y H:i') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-4 text-center text-gray-500">
                                ยังไม่มีประวัติแต้ม
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $transactions->links() }}
        </div>
    </div>
</x-app-layout>
