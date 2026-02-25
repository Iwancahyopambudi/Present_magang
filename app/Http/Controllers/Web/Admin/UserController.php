<?php

namespace App\Http\Controllers\Web\Admin;

use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request; // Tambahkan ini untuk pencarian
use Illuminate\Support\Facades\Storage; // Tambahkan ini untuk hapus foto

class UserController extends Controller
{
    /**
     * Tampilkan semua user dengan fitur pencarian
     */
    public function index(Request $request)
    {
        $search = $request->query('search');

        $users = User::when($search, function ($query, $search) {
                return $query->where('name', 'like', "%{$search}%")
                             ->orWhere('email', 'like', "%{$search}%")
                             ->orWhere('sekolah', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString(); // Agar link pagination tidak hilang saat search

        return view('admin.user.index', compact('users'));
    }

    /**
     * Tampilkan detail user lengkap
     */
    public function show($id)
    {
        // Menggunakan findOrFail untuk memastikan data benar-benar ada
        $user = User::findOrFail($id);
        
        return view('admin.user.show', compact('user'));
    }

    /**
     * Hapus user beserta fotonya
     */
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak bisa menghapus akun sendiri.');
        }

        // Hapus file foto dari storage jika ada
        if ($user->foto_user) {
            Storage::disk('public')->delete($user->foto_user);
        }

        $user->delete();

        return redirect()
            ->route('admin.user.index')
            ->with('success', 'User dan data terkait berhasil dihapus.');
    }
}