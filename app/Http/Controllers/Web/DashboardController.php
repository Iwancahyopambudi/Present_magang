<?php

namespace App\Http\Controllers\Web;

use App\Models\Attendance;
use App\Models\Work;
use App\Models\Dokumen;
use App\Models\Sertifikat;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $totalAttendance = Attendance::where('user_id', $user->id)->count();
        $totalWork = Work::where('user_id', $user->id)->count();
        $totalDokumen = Dokumen::where('user_id', $user->id)->count();
        $totalSertifikat = Sertifikat::where('user_id', $user->id)->count();

        return view('dashboard.index', compact(
            'totalAttendance',
            'totalWork',
            'totalDokumen',
            'totalSertifikat'
        ));
    }

    public function profile()
    {
        $user = auth()->user();
        return view('dashboard.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email',
            'sekolah'  => 'nullable|string|max:255',
            'jurusan'  => 'nullable|string|max:255',
            'prodi'    => 'nullable|string|max:255',
            'semester' => 'nullable|string|max:50',
            'alamat'   => 'nullable|string',
            'foto_user'=> 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('foto_user')) {

            if ($user->foto_user &&
                Storage::disk('public')->exists($user->foto_user)) {
                Storage::disk('public')->delete($user->foto_user);
            }

            $fotoPath = $request->file('foto_user')
                        ->store('foto_user', 'public');

            $user->foto_user = $fotoPath;
        }

        $user->update([
            'name'     => $request->name,
            'email'    => $request->email,
            'sekolah'  => $request->sekolah,
            'jurusan'  => $request->jurusan,
            'prodi'    => $request->prodi,
            'semester' => $request->semester,
            'alamat'   => $request->alamat,
        ]);

        return back()->with('success', 'Profil berhasil diperbarui');
    }
}