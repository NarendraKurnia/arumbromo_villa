<?php

namespace App\Http\Controllers\Adminarum;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    // Halaman Login
    public function login()
    {
        // Jika administrator sudah login
        if (session()->has('id_admin')) {
            return redirect()->route('adminarum.dashboard');
        }
        $data = [
            'title'   => 'Login Administrator',
            'content' => 'adminarum/auth/login'
        ];

         return view('adminarum.auth.layout', $data);
    }

    // Proses Login
    public function prosesLogin(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Cari administrator berdasarkan username
        $admin = DB::table('admin')
            ->where('username', $request->username)
            ->first();

        // Periksa akun dan password
        if (!$admin || !Hash::check($request->password, $admin->password)) {
            return back()
                ->withInput($request->only('username'))
                ->with('error', 'Username atau password salah.');
        }

        // Regenerasi session untuk keamanan
        $request->session()->regenerate();

        // Simpan session administrator
        session([
            'id_admin' => $admin->id_admin,
            'nama_admin' => $admin->nama_admin,
            'username_admin' => $admin->username,
            'email_admin' => $admin->email,
            'role_admin' => $admin->role,
        ]);

        return redirect()->route('adminarum.dashboard')
            ->with('success', 'Selamat datang, ' . $admin->nama_admin);
    }

    // Logout
    public function logout(Request $request)
    {
        $request->session()->forget([
            'id_admin',
            'nama_admin',
            'username_admin',
            'email_admin',
            'role_admin',
        ]);

        $request->session()->regenerateToken();

        return redirect()->route('adminarum.login')
            ->with('success', 'Berhasil logout.');
    }
}