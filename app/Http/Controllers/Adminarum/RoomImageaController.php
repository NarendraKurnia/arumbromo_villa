<?php

namespace App\Http\Controllers\Adminarum;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class RoomImageaController extends Controller
{
    private $imagePath = 'umum/images';

    // Menampilkan semua gambar kamar
    public function index(Request $request)
    {
        $query = DB::table('room_images')
            ->join('rooms', 'room_images.room_id', '=', 'rooms.id')
            ->select(
                'room_images.*',
                'rooms.name as room_name'
            );

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('rooms.name', 'like', "%{$search}%")
                    ->orWhere('room_images.image', 'like', "%{$search}%");
            });
        }

        if ($request->filled('room_id')) {
            $query->where('room_images.room_id', $request->room_id);
        }

        if ($request->filled('is_primary')) {
            $query->where('room_images.is_primary', $request->is_primary);
        }

        $images = $query->orderBy('room_images.id', 'desc')
            ->paginate(10)
            ->withQueryString();

        $rooms = DB::table('rooms')
            ->orderBy('name')
            ->get();

        $totalGambar = DB::table('room_images')->count();

        $totalUtama = DB::table('room_images')
            ->where('is_primary', 1)
            ->count();

        $totalKamar = DB::table('rooms')->count();

        $content = 'adminarum.gambar_kamar.index';
        $title = 'Data Gambar Kamar';

        return view('adminarum.layout.wrapper', compact(
            'title',
            'content',
            'images',
            'rooms',
            'totalGambar',
            'totalUtama',
            'totalKamar'
        ));
    }

    // Menampilkan form tambah gambar
    public function create()
    {
        $rooms = DB::table('rooms')
            ->orderBy('name')
            ->get();

        $title = 'Tambah Gambar Kamar';
        $content = 'adminarum.gambar_kamar.create';

        return view('adminarum.layout.wrapper', compact(
            'title',
            'content',
            'rooms'
        ));
    }

    // Menyimpan gambar kamar
    public function store(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
            'is_primary' => 'nullable|boolean',
        ]);

        $roomId = $request->room_id;
        $isPrimary = $request->boolean('is_primary');

        $file = $request->file('image');

        $namaFile = time() . '_' . Str::random(10) . '.' .
            $file->getClientOriginalExtension();

        $folder = public_path($this->imagePath);

        if (!File::exists($folder)) {
            File::makeDirectory($folder, 0755, true);
        }

        $file->move($folder, $namaFile);

        try {
            DB::transaction(function () use ($roomId, $isPrimary, $namaFile) {

                $jumlahGambar = DB::table('room_images')
                    ->where('room_id', $roomId)
                    ->count();

                if ($isPrimary || $jumlahGambar == 0) {
                    DB::table('room_images')
                        ->where('room_id', $roomId)
                        ->update(['is_primary' => 0]);
                }

                DB::table('room_images')->insert([
                    'room_id' => $roomId,
                    'image' => $namaFile,
                    'is_primary' => ($isPrimary || $jumlahGambar == 0) ? 1 : 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            });
        } catch (\Throwable $e) {
            File::delete($folder . '/' . $namaFile);
            throw $e;
        }

        return redirect()
            ->route('adminarum.gambar_kamar.index')
            ->with('success', 'Gambar kamar berhasil ditambahkan.');
    }

    // Menampilkan detail gambar
    public function show($id)
    {
        $image = DB::table('room_images')
            ->join('rooms', 'room_images.room_id', '=', 'rooms.id')
            ->select(
                'room_images.*',
                'rooms.name as room_name'
            )
            ->where('room_images.id', $id)
            ->first();

        if (!$image) {
            return redirect()
                ->route('adminarum.gambar_kamar.index')
                ->with('error', 'Data gambar tidak ditemukan.');
        }

        $title = 'Detail Gambar Kamar';
        $content = 'adminarum.gambar_kamar.show';

        return view('adminarum.layout.wrapper', compact(
            'title',
            'content',
            'image'
        ));
    }

    // Menampilkan form edit gambar
    public function edit($id)
    {
        $image = DB::table('room_images')
            ->where('id', $id)
            ->first();

        if (!$image) {
            return redirect()
                ->route('adminarum.gambar_kamar.index')
                ->with('error', 'Data gambar tidak ditemukan.');
        }

        $rooms = DB::table('rooms')
            ->orderBy('name')
            ->get();

        $title = 'Edit Gambar Kamar';
    $content = 'adminarum.gambar_kamar.edit';

    return view('adminarum.layout.wrapper', compact(
        'title',
        'content',
        'image',
        'rooms'
    ));;
    }

    // Memperbarui gambar kamar
    public function update(Request $request, $id)
    {
        $image = DB::table('room_images')
            ->where('id', $id)
            ->first();

        if (!$image) {
            return redirect()
                ->route('adminarum.gambar_kamar.index')
                ->with('error', 'Data gambar tidak ditemukan.');
        }

        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'is_primary' => 'nullable|boolean',
        ]);

        $roomIdLama = $image->room_id;
        $roomIdBaru = $request->room_id;
        $isPrimary = $request->boolean('is_primary');

        $namaFileLama = $image->image;
        $namaFileBaru = $namaFileLama;

        if ($request->hasFile('image')) {
            $file = $request->file('image');

            $namaFileBaru = time() . '_' . Str::random(10) . '.' .
                $file->getClientOriginalExtension();

            $folder = public_path($this->imagePath);

            if (!File::exists($folder)) {
                File::makeDirectory($folder, 0755, true);
            }

            $file->move($folder, $namaFileBaru);
        }

        try {
            DB::transaction(function () use (
                $id,
                $roomIdLama,
                $roomIdBaru,
                $isPrimary,
                $namaFileBaru
            ) {
                if ($isPrimary) {
                    DB::table('room_images')
                        ->where('room_id', $roomIdBaru)
                        ->where('id', '!=', $id)
                        ->update(['is_primary' => 0]);
                }

                DB::table('room_images')
                    ->where('id', $id)
                    ->update([
                        'room_id' => $roomIdBaru,
                        'image' => $namaFileBaru,
                        'is_primary' => $isPrimary ? 1 : 0,
                        'updated_at' => now(),
                    ]);

                $this->setPrimaryIfMissing($roomIdLama);
                $this->setPrimaryIfMissing($roomIdBaru);
            });
        } catch (\Throwable $e) {
            if ($namaFileBaru !== $namaFileLama) {
                File::delete(public_path($this->imagePath . '/' . $namaFileBaru));
            }

            throw $e;
        }

        if ($namaFileBaru !== $namaFileLama) {
            File::delete(public_path($this->imagePath . '/' . $namaFileLama));
        }

        return redirect()
            ->route('adminarum.gambar_kamar.index')
            ->with('success', 'Gambar kamar berhasil diperbarui.');
    }

    // Menghapus gambar kamar
    public function destroy($id)
    {
        $image = DB::table('room_images')
            ->where('id', $id)
            ->first();

        if (!$image) {
            return redirect()
                ->route('adminarum.gambar_kamar.index')
                ->with('error', 'Data gambar tidak ditemukan.');
        }

        $roomId = $image->room_id;
        $namaFile = $image->image;

        DB::transaction(function () use ($id, $roomId) {
            DB::table('room_images')
                ->where('id', $id)
                ->delete();

            $this->setPrimaryIfMissing($roomId);
        });

        File::delete(public_path($this->imagePath . '/' . $namaFile));

        return redirect()
            ->route('adminarum.gambar_kamar.index')
            ->with('success', 'Gambar kamar berhasil dihapus.');
    }

    // Memastikan setiap kamar yang memiliki gambar mempunyai gambar utama
    private function setPrimaryIfMissing($roomId)
    {
        $gambarUtama = DB::table('room_images')
            ->where('room_id', $roomId)
            ->where('is_primary', 1)
            ->exists();

        if (!$gambarUtama) {
            $gambarPertama = DB::table('room_images')
                ->where('room_id', $roomId)
                ->orderBy('id', 'asc')
                ->first();

            if ($gambarPertama) {
                DB::table('room_images')
                    ->where('id', $gambarPertama->id)
                    ->update([
                        'is_primary' => 1,
                        'updated_at' => now(),
                    ]);
            }
        }
    }
}