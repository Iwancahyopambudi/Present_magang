<?php

namespace App\Http\Controllers\Web;

use App\Models\Attendance;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AttendanceWebController extends Controller
{
    /**
     * USER - Halaman attendance pribadi
     */
    public function index()
    {
        // ❌ Admin tidak boleh akses halaman ini
        if (auth()->user()->role === 'admin') {
            abort(403, 'Admin tidak memiliki akses ke halaman absensi.');
        }

        $userId = auth()->id();

        // Attendance hari ini
        $attendanceToday = Attendance::where('user_id', $userId)
            ->whereDate('check_in', today())
            ->first();

        // Semua riwayat attendance milik user
        $attendances = Attendance::where('user_id', $userId)
            ->latest()
            ->get();

        return view('attendance.index', compact(
            'attendanceToday',
            'attendances'
        ));
    }

    /**
     * USER - Check In
     */
    public function checkIn()
    {
        if (auth()->user()->role === 'admin') {
            return back()->with('error', 'Admin tidak bisa melakukan check-in');
        }

        $userId = auth()->id();

        $exists = Attendance::where('user_id', $userId)
            ->whereDate('check_in', today())
            ->first();

        if ($exists) {
            return back()->with('error', 'Sudah check-in hari ini');
        }

        Attendance::create([
            'user_id' => $userId,
            'check_in' => now()
        ]);

        return back()->with('success', 'Check-in berhasil');
    }

    /**
     * USER - Check Out
     */
    public function checkOut()
    {
        if (auth()->user()->role === 'admin') {
            return back()->with('error', 'Admin tidak bisa melakukan check-out');
        }

        $userId = auth()->id();

        $attendance = Attendance::where('user_id', $userId)
            ->whereDate('check_in', today())
            ->first();

        if (!$attendance) {
            return back()->with('error', 'Belum check-in hari ini');
        }

        if ($attendance->check_out) {
            return back()->with('error', 'Sudah check-out hari ini');
        }

        $checkOutTime = now();

        $attendance->update([
            'check_out' => $checkOutTime,
            'durasi' => $checkOutTime
                ->diff($attendance->check_in)
                ->format('%H:%I:%S')
        ]);

        return back()->with('success', 'Check-out berhasil');
    }


    /**
     * ADMIN - Lihat semua attendance user
     */
    public function adminIndex()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Hanya admin yang bisa mengakses halaman ini.');
        }

        $attendances = Attendance::with('user')
            ->latest()
            ->get();

        return view('admin.attendance.index', compact('attendances'));
    }
}