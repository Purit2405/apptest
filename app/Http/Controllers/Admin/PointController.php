<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\PointTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class PointController extends Controller
{
    /**
     * หน้าใส่เบอร์โทร
     */
    public function create()
    {
        return view('admin.points.create');
    }

    /**
     * ค้นหาผู้ใช้จากเบอร์โทร
     */
    public function findUserByPhone(Request $request)
    {
        $request->validate([
            'phone' => 'required',
        ]);

        $user = User::where('phone', $request->phone)->first();

        if (!$user) {
            return back()->withErrors(['phone' => 'ไม่พบผู้ใช้']);
        }

        return view('admin.points.confirm', compact('user'));
    }

    /**
     * ✅ ตรงนี้แหละ ที่ต้องใส่โค้ดเพิ่มแต้ม
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'points'  => 'required|integer|min:1',
            'note'    => 'nullable|string',
        ]);

        $user = User::findOrFail($request->user_id);

        DB::transaction(function () use ($user, $request) {

            // 🔥 2 บรรทัดที่คุณถาม
            $wallet = $user->wallet()->firstOrCreate([]);
            $wallet->increment('points', $request->points);

            // บันทึกประวัติแต้ม
            PointTransaction::create([
                'user_id'  => $user->id,
                'type'     => 'earn',
                'points'   => $request->points,
                'source'   => 'หน้าร้าน',
                'note'     => $request->note,
                'admin_id' => auth()->id(),
            ]);
        });

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'เพิ่มแต้มเรียบร้อยแล้ว');
    }
    public function history()
{
    $transactions = PointTransaction::with('user', 'admin')
        ->latest()
        ->paginate(20);

    return view('admin.points.history', compact('transactions'));
}
}
