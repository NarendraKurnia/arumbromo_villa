<?php

namespace App\Http\Controllers\Adminarum;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Illuminate\Validation\Rule;

class SeasonalPriceController extends Controller
{
    // =========================
    // INDEX
    // =========================
    public function index(Request $request)
    {
        $query = DB::table('room_seasonal_prices')
            ->join('rooms', 'room_seasonal_prices.room_id', '=', 'rooms.id')
            ->select(
                'room_seasonal_prices.*',
                'rooms.name as room_name'
            );

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('room_seasonal_prices.season_name', 'like', "%{$search}%")
                    ->orWhere('rooms.name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('room_seasonal_prices.status', $request->status);
        }

        $seasonalPrices = $query
            ->orderByDesc('room_seasonal_prices.id')
            ->paginate(10)
            ->withQueryString();

        $data = [
            'title' => 'Data Harga Musiman',
            'content' => 'adminarum.seasonal.index',
            'seasonalPrices' => $seasonalPrices,
            'total_seasonal' => DB::table('room_seasonal_prices')->count(),
            'total_active' => DB::table('room_seasonal_prices')
                ->where('status', 'active')->count(),
            'total_inactive' => DB::table('room_seasonal_prices')
                ->where('status', 'inactive')->count(),
        ];

        return view('adminarum.layout.wrapper', $data);
    }

    // =========================
    // CREATE
    // =========================
    public function create()
    {
        $data = [
            'title' => 'Tambah Harga Musiman',
            'content' => 'adminarum.seasonal.create',
            'rooms' => DB::table('rooms')
                ->orderBy('name')
                ->get(),
        ];

        return view('adminarum.layout.wrapper', $data);
    }

    // =========================
    // STORE
    // =========================
    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'season_name' => 'required|string|max:150',
            'start_date' => 'required|date_format:Y-m-d',
            'end_date' => 'required|date_format:Y-m-d|after_or_equal:start_date',
            'price_per_night' => 'required|numeric|min:0',
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ], [
            'room_id.required' => 'Silakan pilih kamar.',
            'room_id.exists' => 'Kamar tidak ditemukan.',
            'season_name.required' => 'Nama musim wajib diisi.',
            'start_date.required' => 'Tanggal mulai wajib diisi.',
            'end_date.required' => 'Tanggal selesai wajib diisi.',
            'end_date.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
            'price_per_night.required' => 'Harga per malam wajib diisi.',
            'price_per_night.min' => 'Harga tidak boleh kurang dari 0.',
        ]);

        // Cek bentrok periode pada kamar yang sama
        $overlap = DB::table('room_seasonal_prices')
            ->where('room_id', $validated['room_id'])
            ->where('status', 'active')
            ->where('start_date', '<=', $validated['end_date'])
            ->where('end_date', '>=', $validated['start_date'])
            ->exists();

        if ($validated['status'] === 'active' && $overlap) {
            return back()
                ->withInput()
                ->withErrors([
                    'start_date' => 'Periode harga aktif bertabrakan dengan periode harga lain pada kamar yang sama.'
                ]);
        }

        DB::table('room_seasonal_prices')->insert([
            'room_id' => $validated['room_id'],
            'season_name' => $validated['season_name'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'price_per_night' => $validated['price_per_night'],
            'status' => $validated['status'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('adminarum.seasonal.index')
            ->with('success', 'Harga musiman berhasil ditambahkan.');
    }

    // =========================
    // SHOW
    // =========================
    public function show($id)
    {
        $seasonalPrice = DB::table('room_seasonal_prices')
            ->join('rooms', 'room_seasonal_prices.room_id', '=', 'rooms.id')
            ->select(
                'room_seasonal_prices.*',
                'rooms.name as room_name'
            )
            ->where('room_seasonal_prices.id', $id)
            ->first();

        if (!$seasonalPrice) {
            return redirect()
                ->route('adminarum.seasonal.index')
                ->with('error', 'Data harga musiman tidak ditemukan.');
        }

        $data = [
            'title' => 'Detail Harga Musiman',
            'content' => 'adminarum.seasonal.show',
            'seasonalPrice' => $seasonalPrice,
        ];

        return view('adminarum.layout.wrapper', $data);
    }

    // =========================
    // EDIT
    // =========================
    public function edit($id)
    {
        $seasonalPrice = DB::table('room_seasonal_prices')
            ->where('id', $id)
            ->first();

        if (!$seasonalPrice) {
            return redirect()
                ->route('adminarum.seasonal.index')
                ->with('error', 'Data harga musiman tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Harga Musiman',
            'content' => 'adminarum.seasonal.edit',
            'seasonalPrice' => $seasonalPrice,
            'rooms' => DB::table('rooms')
                ->orderBy('name')
                ->get(),
        ];

        return view('adminarum.layout.wrapper', $data);
    }

    // =========================
    // UPDATE
    // =========================
    public function update(Request $request, $id)
    {
        $seasonalPrice = DB::table('room_seasonal_prices')
            ->where('id', $id)
            ->first();

        if (!$seasonalPrice) {
            return redirect()
                ->route('adminarum.seasonal.index')
                ->with('error', 'Data harga musiman tidak ditemukan.');
        }

        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'season_name' => 'required|string|max:150',
            'start_date' => 'required|date_format:Y-m-d',
            'end_date' => 'required|date_format:Y-m-d|after_or_equal:start_date',
            'price_per_night' => 'required|numeric|min:0',
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ], [
            'room_id.required' => 'Silakan pilih kamar.',
            'room_id.exists' => 'Kamar tidak ditemukan.',
            'season_name.required' => 'Nama musim wajib diisi.',
            'start_date.required' => 'Tanggal mulai wajib diisi.',
            'end_date.required' => 'Tanggal selesai wajib diisi.',
            'end_date.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
            'price_per_night.required' => 'Harga per malam wajib diisi.',
            'price_per_night.min' => 'Harga tidak boleh kurang dari 0.',
        ]);

        // Cek bentrok periode, kecuali data yang sedang diedit
        $overlap = DB::table('room_seasonal_prices')
            ->where('room_id', $validated['room_id'])
            ->where('status', 'active')
            ->where('id', '!=', $id)
            ->where('start_date', '<=', $validated['end_date'])
            ->where('end_date', '>=', $validated['start_date'])
            ->exists();

        if ($validated['status'] === 'active' && $overlap) {
            return back()
                ->withInput()
                ->withErrors([
                    'start_date' => 'Periode harga aktif bertabrakan dengan periode harga lain pada kamar yang sama.'
                ]);
        }

        DB::table('room_seasonal_prices')
            ->where('id', $id)
            ->update([
                'room_id' => $validated['room_id'],
                'season_name' => $validated['season_name'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'price_per_night' => $validated['price_per_night'],
                'status' => $validated['status'],
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('adminarum.seasonal.index')
            ->with('success', 'Harga musiman berhasil diperbarui.');
    }

    // =========================
    // DESTROY
    // =========================
    public function destroy($id)
    {
        $seasonalPrice = DB::table('room_seasonal_prices')
            ->where('id', $id)
            ->first();

        if (!$seasonalPrice) {
            return redirect()
                ->route('adminarum.seasonal.index')
                ->with('error', 'Data harga musiman tidak ditemukan.');
        }

        try {
            DB::table('room_seasonal_prices')
                ->where('id', $id)
                ->delete();

            return redirect()
                ->route('adminarum.seasonal.index')
                ->with('success', 'Harga musiman berhasil dihapus.');

        } catch (QueryException $e) {
            return redirect()
                ->route('adminarum.seasonal.index')
                ->with('error', 'Harga musiman tidak dapat dihapus karena masih digunakan oleh data lain.');
        }
    }
}