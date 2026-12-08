<?php

namespace App\Http\Controllers\Adminarum;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    // ==========================================
    // DASHBOARD ADMINISTRATOR
    // ==========================================

    public function index()
    {
        $data['title'] = 'Dashboard Administrator';

        // Menentukan halaman konten
        $data['content'] = 'adminarum.dashboard.index';

        // Mengambil data statistik
        $data['total_admin'] = DB::table('admin')->count();

        $data['total_owner'] = DB::table('admin')
            ->where('role', 'owner')
            ->count();

        $data['total_staff'] = DB::table('admin')
            ->where('role', 'staff')
            ->count();

        $data['total_pelanggan'] = DB::table('users')->count();

        $data['total_kamar'] = DB::table('rooms')->count();

        $data['total_booking'] = DB::table('bookings')->count();

        // Menampilkan halaman melalui wrapper
        return view('adminarum.layout.wrapper', $data);
    }
}
