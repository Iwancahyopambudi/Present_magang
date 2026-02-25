<?php

namespace App\Http\Controllers\Api;

use App\Models\Attendance;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AttendanceController extends Controller
{
    /**
     * List attendance
     * - User: hanya miliknya
     * - Admin: semua data
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'admin') {
            $attendances = Attendance::with('user')
                ->latest()
                ->get();
        } else {
            $attendances = Attendance::where('user_id', $user->id)
                ->latest()
                ->get();
        }

        return response()->json([
            'message' => 'List data attendance',
            'data' => $attendances
        ]);
    }

    /**
     * Check In (USER ONLY)
     */
    public function checkIn(Request $request)
    {
        $user = $request->user();

        // ❌ Admin tidak boleh absen
        if ($user->role === 'admin') {
            return response()->json([
                'message' => 'Admin tidak bisa melakukan check-in'
            ], 403);
        }

        $todayAttendance = Attendance::where('user_id', $user->id)
            ->whereDate('check_in', today())
            ->first();

        if ($todayAttendance) {
            return response()->json([
                'message' => 'Kamu sudah check-in hari ini'
            ], 400);
        }

        $attendance = Attendance::create([
            'user_id' => $user->id,
            'check_in' => now(),
        ]);

        return response()->json([
            'message' => 'Check-in berhasil',
            'data' => $attendance
        ], 201);
    }

    /**
     * Check Out (USER ONLY)
     */
    public function checkOut(Request $request)
    {
        $user = $request->user();

        // ❌ Admin tidak boleh absen
        if ($user->role === 'admin') {
            return response()->json([
                'message' => 'Admin tidak bisa melakukan check-out'
            ], 403);
        }

        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('check_in', today())
            ->first();

        if (!$attendance) {
            return response()->json([
                'message' => 'Kamu belum check-in hari ini'
            ], 400);
        }

        if ($attendance->check_out) {
            return response()->json([
                'message' => 'Kamu sudah check-out hari ini'
            ], 400);
        }

        $checkOutTime = now();

        $durasi = $checkOutTime
            ->diff($attendance->check_in)
            ->format('%H:%I:%S');

        $attendance->update([
            'check_out' => $checkOutTime,
            'durasi' => $durasi
        ]);

        return response()->json([
            'message' => 'Check-out berhasil',
            'data' => $attendance
        ]);
    }
}