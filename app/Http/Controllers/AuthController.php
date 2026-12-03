<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // 1. Tampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // 2. Proses data saat form login dikirim (POST)
    // 2. Proses data saat form login dikirim (POST)
    public function login(Request $request)
    {
        $request->validate([
            'login' => ['required'], // Bisa diisi NIM atau Email
            'password' => ['required'],
        ]);

        $loginInput = $request->input('login');

        // Deteksi otomatis: jika mengandung '@' maka cek kolom 'email', jika tidak cek kolom 'nim'
        $fieldType = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'nim';

        // Cocokkan ke database secara fleksibel
        if (Auth::attempt([$fieldType => $loginInput, 'password' => $request->password])) {
            $request->session()->regenerate();

            $user = Auth::user();
            if ($user->role === 'admin') {
                return redirect()->intended('/admin/dashboard');
            } elseif ($user->role === 'super_admin') {
                return redirect()->intended('/superadmin/dashboard');
            }

            return redirect()->intended('/mahasiswa/dashboard');
        }

        return back()->withInput()->with('loginError', 'NIM/Email atau Password salah!');
    }


    // 3. Tampilkan halaman register
    public function showRegister()
    {
        return view('auth.register');
    }

    // 4. Proses data saat form register dikirim (POST)
    public function register(Request $request)
    {
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nim' => ['required', 'string', 'max:50', 'unique:users'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'nim.unique' => 'NIM ini sudah terdaftar, silakan gunakan NIM lain.',
            'email.unique' => 'Email ini sudah terdaftar, silakan gunakan email lain.',
        ]);

        $user = User::create([
            'name' => $validatedData['name'],
            'nim' => $request->nim, // <--- Pastikan baris ini ada agar NIM tersimpan!
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
            'role' => 'mahasiswa',
        ]);

        Auth::login($user);
        return redirect()->route('mahasiswa.dashboard');
    }
    // 5. Proses Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
