<?php

namespace App\Http\Controllers\Adminarum;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    // Menampilkan data administrator
    public function index()
    {
        $data['title'] = 'Data Administrator';
        $data['content'] = 'adminarum.account.index';

        $data['admin'] = DB::table('admin')
            ->orderBy('id_admin', 'desc')
            ->get();

        return view('adminarum.layout.wrapper', $data);
    }

    // Form tambah administrator
    public function create()
    {
        $data['title'] = 'Tambah Administrator';
        $data['content'] = 'adminarum.account.tambah';

        return view('adminarum.layout.wrapper', $data);
    }

    // Simpan administrator
    public function store(Request $request)
    {
        $request->validate([
            'nama_admin' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:admin,email',
            'username' => 'required|string|max:50|unique:admin,username',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:owner,staff',
        ], [
            'nama_admin.required' => 'Nama administrator wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah digunakan.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
            'role.required' => 'Role wajib dipilih.',
        ]);

        DB::table('admin')->insert([
            'nama_admin' => $request->nama_admin,
            'email' => $request->email,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()
            ->route('adminarum.accounts.index')
            ->with('sukses', 'Administrator berhasil ditambahkan.');
    }

    // Form edit administrator
    public function edit($id)
    {
        $admin = DB::table('admin')
            ->where('id_admin', $id)
            ->first();

        if (!$admin) {
            return redirect()
                ->route('adminarum.accounts.index')
                ->with('warning', 'Data administrator tidak ditemukan.');
        }

        $data['title'] = 'Edit Administrator';
        $data['content'] = 'adminarum.account.edit';
        $data['admin'] = $admin;

        return view('adminarum.layout.wrapper', $data);
    }

    // Update administrator
    public function update(Request $request, $id)
    {
        $admin = DB::table('admin')
            ->where('id_admin', $id)
            ->first();

        if (!$admin) {
            return redirect()
                ->route('adminarum.accounts.index')
                ->with('warning', 'Data administrator tidak ditemukan.');
        }

        $request->validate([
            'nama_admin' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('admin', 'email')->ignore($id, 'id_admin'),
            ],
            'username' => [
                'required',
                'string',
                'max:50',
                Rule::unique('admin', 'username')->ignore($id, 'id_admin'),
            ],
            'role' => 'required|in:owner,staff',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $update = [
            'nama_admin' => $request->nama_admin,
            'email' => $request->email,
            'username' => $request->username,
            'role' => $request->role,
        ];

        // Password hanya diubah jika diisi
        if ($request->filled('password')) {
            $update['password'] = Hash::make($request->password);
        }

        DB::table('admin')
            ->where('id_admin', $id)
            ->update($update);

        return redirect()
            ->route('adminarum.accounts.index')
            ->with('sukses', 'Data administrator berhasil diperbarui.');
    }

    // Hapus administrator
    public function destroy($id)
    {
        $admin = DB::table('admin')
            ->where('id_admin', $id)
            ->first();

        if (!$admin) {
            return redirect()
                ->route('adminarum.accounts.index')
                ->with('warning', 'Data administrator tidak ditemukan.');
        }

        // Mencegah admin menghapus akun sendiri
        if (session('id_admin') == $id) {
            return redirect()
                ->route('adminarum.accounts.index')
                ->with('warning', 'Anda tidak dapat menghapus akun sendiri.');
        }

        DB::table('admin')
            ->where('id_admin', $id)
            ->delete();

        return redirect()
            ->route('adminarum.accounts.index')
            ->with('sukses', 'Administrator berhasil dihapus.');
    }
}