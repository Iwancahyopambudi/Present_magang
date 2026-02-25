<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Attendance;

class AttendanceController extends Controller
{
    /**
     * Display all attendance (Admin Only)
     */
    public function index(Request $request)
    {
        $query = Attendance::with('user');

        /*
        |--------------------------------------------------------------------------
        | FILTER BY DATE (optional)
        |--------------------------------------------------------------------------
        */
        if ($request->filled('date')) {
            $query->whereDate('check_in', $request->date);
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER BY USER (optional)
        |--------------------------------------------------------------------------
        */
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        /*
        |--------------------------------------------------------------------------
        | PAGINATION
        |--------------------------------------------------------------------------
        */
        $attendances = $query->latest()->paginate(15);

        return view('admin.attendance.index', compact('attendances'));
    }

    public function export(Request $request)
    {
        $query = \App\Models\Attendance::with('user');

        if ($request->filled('date')) {
            $query->whereDate('check_in', $request->date);
        }

        $data = $query->get();

        $filename = "attendance-" . now()->format('Y-m-d') . ".csv";

        $headers = [
            "Content-Type" => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$filename",
        ];

        $callback = function () use ($data) {

            $file = fopen('php://output', 'w');

            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($file, 
                ['Nama', 'Tanggal', 'Check In', 'Check Out', 'Durasi', 'Status'], 
                ';'
            );

            foreach ($data as $row) {
                fputcsv($file, [
                    $row->user->name,
                    $row->check_in->format('d-m-Y'),
                    $row->check_in->format('H:i'),
                    $row->check_out ? $row->check_out->format('H:i') : '-',
                    $row->durasi,
                    $row->check_out ? 'Selesai' : 'Proses',
                ], ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}