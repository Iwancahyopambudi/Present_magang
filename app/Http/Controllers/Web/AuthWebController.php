<?php

namespace App\Http\Controllers\Web;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;

class AuthWebController extends Controller
{
    public function showRegister()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed'
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'user',
        ]);

        return redirect('/login')->with('success', 'Registrasi berhasil, silakan login.');
    }

    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
            'g-recaptcha-response' => 'required'
        ], [
            'g-recaptcha-response.required' => 'Silakan selesaikan reCAPTCHA.'
        ]);

        /**
         * ===================================================
         *  BYPASS RECAPTCHA UNTUK LOCAL (Laragon)
         * ===================================================
         */
        if (app()->environment('local')) {
            $recaptchaSuccess = true;
        } else {

            $response = Http::asForm()->post(
                'https://www.google.com/recaptcha/api/siteverify',
                [
                    'secret'   => env('6Le3X3YsAAAAAIxl87fftKHt88jDQOXqV9wXfYFv'),
                    'response' => $request->input('g-recaptcha-response'),
                    'remoteip' => $request->ip(),
                ]
            );

            $recaptchaSuccess = $response->json('success');
        }

        if (!$recaptchaSuccess) {
            return back()->withErrors([
                'g-recaptcha-response' => 'Verifikasi reCAPTCHA gagal.'
            ])->withInput();
        }

        /**
         * ===================================================
         * LOGIN
         * ===================================================
         */
        if (Auth::attempt($request->only('email', 'password'))) {

            $request->session()->regenerate();

            if (auth()->user()->isAdmin()) {
                return redirect('/admin/dashboard');
            }

            return redirect('/dashboard');
        }

        return back()->with('error', 'Email atau password salah');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}