<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Attendance;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | Statistik Umum
        |--------------------------------------------------------------------------
        */

        // Total user (role user saja, tidak termasuk admin)
        $totalUser = User::where('role', 'user')->count();

        // Total hadir hari ini
        $hadirHariIni = Attendance::whereDate('check_in', today())->count();

        // Total belum hadir hari ini
        $belumHadir = $totalUser - $hadirHariIni;

        /*
        |--------------------------------------------------------------------------
        | Rekap Bulanan
        |--------------------------------------------------------------------------
        */

        $bulanIni = Carbon::now()->month;
        $tahunIni = Carbon::now()->year;

        $rekapBulanan = Attendance::selectRaw('user_id, COUNT(*) as total_hadir')
            ->whereMonth('check_in', $bulanIni)
            ->whereYear('check_in', $tahunIni)
            ->groupBy('user_id')
            ->with('user')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Data Attendance Hari Ini (Untuk Table)
        |--------------------------------------------------------------------------
        */

        $attendanceHariIni = Attendance::with('user')
            ->whereDate('check_in', today())
            ->latest()
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Return View
        |--------------------------------------------------------------------------
        */

        return view('admin.dashboard.index', compact(
            'totalUser',
            'hadirHariIni',
            'belumHadir',
            'rekapBulanan',
            'attendanceHariIni'
        ));
    }
}