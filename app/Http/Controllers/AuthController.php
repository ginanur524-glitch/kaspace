<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // FORM LOGIN
    public function login()
    {
        return view('auth/login');
    }

    // PROSES LOGIN
    public function loginProses(Request $request)
    {
        $request->validate([
            'email'     => 'required',
            'password'  => 'required|min:8',
        ],[
            'email.required'      => 'Email tidak boleh kosong',
            'password.required'   => 'Password tidak boleh kosong',
            'password.min'        => 'Password minimal 8 karakter',
        ]);

        $credentials = $request->only('email','password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user()->jabatan === 'Admin') {
                return redirect()->route('dashboard');
            } else {
                return redirect()->route('dashboardSiswa');
            }
        }

        return redirect()->back()->with('error','Email atau Password Salah');
    }

    // LOGOUT
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda Berhasil Logout');
    }

    // FORM REGISTER
    public function registerForm()
    {
        return view('auth.register');
    }

    // PROSES REGISTER
    public function register(Request $request)
    {
        $request->validate([
            'id'        => 'required|unique:users,id',
            'name'      => 'required',
            'email'     => 'required|email|unique:users,email',
            'password'  => 'required|confirmed|min:8',
        ],[
            'id.required'          => 'No Absen harus diisi',
            'id.unique'            => 'No Absen ini sudah digunakan',
            'name.required'        => 'Nama harus diisi',
            'email.required'       => 'Email harus diisi',
            'email.unique'         => 'Email ini sudah digunakan pengguna lain',
            'password.confirmed'   => 'Konfirmasi password tidak sama',
            'password.min'         => 'Password minimal 8 karakter',
        ]);

        // SIMPAN USER BARU
        User::create([
            'id'       => $request->id,        // No Absen
            'nama'     => $request->name,      // Nama user
            'email'    => $request->email,
            'jabatan'  => 'Siswa',             // Default role siswa
            'password' => Hash::make($request->password),
            'is_tunggakan'      => 0,
            'jumlah_tunggakan'  => 0,
        ]);

        return redirect()->route('login')
                         ->with('success', 'Registrasi berhasil! Silahkan login.');
    }
}
