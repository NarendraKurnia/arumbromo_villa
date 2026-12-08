<?php

namespace App\Http\Controllers\Adminarum;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    // Menampilkan daftar customer
    public function index(Request $request)
    {
        $query = DB::table('users')
            ->where('role', 'customer');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $data['title'] = 'Data Customer';
        $data['content'] = 'adminarum.customer.index';

        $data['customers'] = $query
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $data['total_customer'] = DB::table('users')
            ->where('role', 'customer')
            ->count();

        $data['customer_active'] = DB::table('users')
            ->where('role', 'customer')
            ->where('status', 'active')
            ->count();

        $data['customer_inactive'] = DB::table('users')
            ->where('role', 'customer')
            ->where('status', 'inactive')
            ->count();

        $data['customer_banned'] = DB::table('users')
            ->where('role', 'customer')
            ->where('status', 'banned')
            ->count();

        return view('adminarum.layout.wrapper', $data);
    }

    // Menampilkan halaman edit customer
    public function edit($id)
    {
        $customer = DB::table('users')
            ->where('id', $id)
            ->where('role', 'customer')
            ->first();

        if (!$customer) {
            abort(404, 'Data customer tidak ditemukan.');
        }

        $data['title'] = 'Edit Customer';
        $data['content'] = 'adminarum.customer.edit';
        $data['customer'] = $customer;

        return view('adminarum.layout.wrapper', $data);
    }

    // Memproses perubahan data customer
    public function update(Request $request, $id)
    {
        $customer = DB::table('users')
            ->where('id', $id)
            ->where('role', 'customer')
            ->first();

        if (!$customer) {
            abort(404, 'Data customer tidak ditemukan.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($id, 'id'),
            ],
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string',
            'status' => 'required|in:active,inactive,banned',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address' => $validated['address'] ?? null,
            'status' => $validated['status'],
        ];

        // Password hanya diperbarui jika diisi
        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        DB::table('users')
            ->where('id', $id)
            ->where('role', 'customer')
            ->update($updateData);

        return redirect()
            ->route('adminarum.customers.index')
            ->with('success', 'Data customer berhasil diperbarui.');
    }

    // Menghapus akun customer
    public function destroy($id)
    {
        $customer = DB::table('users')
            ->where('id', $id)
            ->where('role', 'customer')
            ->first();

        if (!$customer) {
            abort(404, 'Data customer tidak ditemukan.');
        }

        $hasBooking = DB::table('bookings')
            ->where('user_id', $id)
            ->exists();

        if ($hasBooking) {
            return back()->with(
                'error',
                'Customer tidak dapat dihapus karena masih memiliki riwayat booking.'
            );
        }

        DB::table('users')
            ->where('id', $id)
            ->where('role', 'customer')
            ->delete();

        return redirect()
            ->route('adminarum.customers.index')
            ->with('success', 'Akun customer berhasil dihapus.');
    }
}