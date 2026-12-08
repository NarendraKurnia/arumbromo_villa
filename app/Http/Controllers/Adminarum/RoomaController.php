<?php

namespace App\Http\Controllers\Adminarum;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RoomaController extends Controller
{
    // Menampilkan Data Kamar
    public function index(Request $request)
    {
        $query = DB::table('rooms')
            ->select('rooms.*');

        // Pencarian kamar
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('rooms.name', 'LIKE', "%{$search}%")
                    ->orWhere('rooms.slug', 'LIKE', "%{$search}%")
                    ->orWhere('rooms.description', 'LIKE', "%{$search}%");
            });
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('rooms.status', $request->status);
        }

        // Data kamar terbaru
        $rooms = $query
            ->orderBy('rooms.id', 'desc')
            ->paginate(10)
            ->withQueryString();

        $data = [
            'title' => 'Data Kamar',
            'content' => 'adminarum.roomm.index',
            'rooms' => $rooms,

            'total_room' => DB::table('rooms')->count(),

            'total_active' => DB::table('rooms')
                ->where('status', 'active')
                ->count(),

            'total_inactive' => DB::table('rooms')
                ->where('status', 'inactive')
                ->count(),
        ];

        return view('adminarum.layout.wrapper', $data);
    }

    // Form Tambah Kamar
    public function create()
    {
        $data = [
            'title' => 'Tambah Kamar',
            'content' => 'adminarum.roomm.create',
            'villas' => DB::table('villas')->get(),
        ];

        return view('adminarum.layout.wrapper', $data);
    }

    // Menyimpan Data Kamar
    public function store(Request $request)
    {
        $request->validate([
            'villa_id' => 'required|exists:villas,id',
            'name' => 'required|string|max:150|unique:rooms,name',
            'description' => 'nullable|string',
            'capacity' => 'required|integer|min:1',
            'max_extra_guests' => 'nullable|integer|min:0',
            'price_per_night' => 'required|numeric|min:0',
            'total_units' => 'required|integer|min:1',
            'room_size' => 'nullable|string|max:50',
            'facilities' => 'nullable|string',
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        // Membuat slug otomatis
        $slug = Str::slug($request->name);

        // Memastikan slug unik
        $originalSlug = $slug;
        $counter = 1;

        while (DB::table('rooms')->where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        // Mengubah fasilitas menjadi JSON
        $facilities = $request->filled('facilities')
            ? array_values(array_filter(array_map('trim', explode(',', $request->facilities))))
            : null;

        DB::table('rooms')->insert([
            'villa_id' => $request->villa_id,
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->description,
            'capacity' => $request->capacity,
            'max_extra_guests' => $request->max_extra_guests ?? 0,
            'price_per_night' => $request->price_per_night,
            'total_units' => $request->total_units,
            'room_size' => $request->room_size,
            'facilities' => $facilities ? json_encode($facilities) : null,
            'status' => $request->status,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('adminarum.rooms.index')
            ->with('success', 'Data kamar berhasil ditambahkan.');
    }

    // Menampilkan Detail Kamar
    public function show($id)
    {
        $room = DB::table('rooms')
            ->leftJoin('villas', 'rooms.villa_id', '=', 'villas.id')
            ->select(
                'rooms.*',
                'villas.name as villa_name'
            )
            ->where('rooms.id', $id)
            ->first();

        if (!$room) {
            return redirect()
                ->route('adminarum.rooms.index')
                ->with('error', 'Data kamar tidak ditemukan.');
        }

        $data = [
            'title' => 'Detail Kamar',
            'content' => 'adminarum.roomm.show',
            'room' => $room,
        ];

        return view('adminarum.layout.wrapper', $data);
    }

    // Form Edit Kamar
    public function edit($id)
    {
        $room = DB::table('rooms')
            ->where('id', $id)
            ->first();

        if (!$room) {
            return redirect()
                ->route('adminarum.rooms.index')
                ->with('error', 'Data kamar tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Kamar',
            'content' => 'adminarum.roomm.edit',
            'room' => $room,
            'villas' => DB::table('villas')->get(),
        ];

        return view('adminarum.layout.wrapper', $data);
    }

    // Memperbarui Data Kamar
    public function update(Request $request, $id)
    {
        $room = DB::table('rooms')
            ->where('id', $id)
            ->first();

        if (!$room) {
            return redirect()
                ->route('adminarum.rooms.index')
                ->with('error', 'Data kamar tidak ditemukan.');
        }

        $request->validate([
            'name' => [
                'required',
                'string',
                'max:150',
                Rule::unique('rooms', 'name')->ignore($id),
            ],
            'description' => 'nullable|string',
            'capacity' => 'required|integer|min:1',
            'max_extra_guests' => 'nullable|integer|min:0',
            'price_per_night' => 'required|numeric|min:0',
            'total_units' => 'required|integer|min:1',
            'room_size' => 'nullable|string|max:50',
            'facilities' => 'nullable|string',
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        // Membuat slug otomatis jika nama berubah
        $slug = $room->slug;

        if ($request->name != $room->name) {
            $slug = Str::slug($request->name);

            $originalSlug = $slug;
            $counter = 1;

            while (
                DB::table('rooms')
                    ->where('slug', $slug)
                    ->where('id', '!=', $id)
                    ->exists()
            ) {
                $slug = $originalSlug . '-' . $counter;
                $counter++;
            }
        }

        // Mengubah fasilitas menjadi JSON
        $facilities = $request->filled('facilities')
            ? array_values(array_filter(array_map('trim', explode(',', $request->facilities))))
            : null;

        DB::table('rooms')
            ->where('id', $id)
            ->update([
                'name' => $request->name,
                'slug' => $slug,
                'description' => $request->description,
                'capacity' => $request->capacity,
                'max_extra_guests' => $request->max_extra_guests ?? 0,
                'price_per_night' => $request->price_per_night,
                'total_units' => $request->total_units,
                'room_size' => $request->room_size,
                'facilities' => $facilities ? json_encode($facilities) : null,
                'status' => $request->status,
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('adminarum.rooms.index')
            ->with('success', 'Data kamar berhasil diperbarui.');
    }

    // Menghapus Data Kamar
    public function destroy($id)
    {
        $room = DB::table('rooms')
            ->where('id', $id)
            ->first();

        if (!$room) {
            return redirect()
                ->route('adminarum.rooms.index')
                ->with('error', 'Data kamar tidak ditemukan.');
        }

        try {
            DB::table('rooms')
                ->where('id', $id)
                ->delete();

            return redirect()
                ->route('adminarum.rooms.index')
                ->with('success', 'Data kamar berhasil dihapus.');

        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()
                ->route('adminarum.rooms.index')
                ->with('error', 'Kamar tidak dapat dihapus karena masih memiliki data booking atau data terkait lainnya.');
        }
    }
}