<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'nullable',
        ]);

        // LOGIN SISWA TANPA PASSWORD
        if ($request->username === 'siswa') {

            $user = User::where('username', 'siswa')
                ->where('role', 'siswa')
                ->first();

            if ($user) {
                Auth::login($user);

                $request->session()->regenerate();

                return redirect()->route('siswa.dashboard');
            }

            return back()->withErrors([
                'username' => 'Akun siswa belum dibuat.'
            ])->onlyInput('username');
        }

        // LOGIN ADMIN, GURU, DAN KURIKULUM
        $credentials = [
            'username' => $request->username,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            $user = Auth::user();

            switch ($user->role) {

                case 'admin':
                    return redirect()->route('dashboard');

                case 'guru':
                    return redirect()->route('guru.dashboard');

                case 'kurikulum':
                    return redirect()->route('kurikulum.dashboard');

                default:
                    Auth::logout();

                    $request->session()->invalidate();
                    $request->session()->regenerateToken();

                    return redirect('/login')->withErrors([
                        'username' => 'Role pengguna tidak valid.'
                    ]);
            }
        }

        return back()->withErrors([
            'username' => 'Username atau password salah.'
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}