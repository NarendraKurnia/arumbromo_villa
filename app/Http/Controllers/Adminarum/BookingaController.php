<?php

namespace App\Http\Controllers\Adminarum;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingaController extends Controller
{
    // Menampilkan Data Booking
    public function index(Request $request)
    {
        // Query data booking
        $query = DB::table('bookings')
            ->leftJoin('users', 'bookings.user_id', '=', 'users.id')
            ->select(
                'bookings.*',
                'users.name as customer_name',
                'users.email as customer_email',
                'users.phone as customer_phone'
            );

        // Pencarian data booking
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('bookings.booking_code', 'LIKE', "%{$search}%")
                    ->orWhere('users.name', 'LIKE', "%{$search}%")
                    ->orWhere('users.email', 'LIKE', "%{$search}%");
            });
        }

        // Filter status booking
        if ($request->filled('status')) {
            $query->where('bookings.status', $request->status);
        }

        // Mengurutkan booking terbaru ke booking terlama
        $bookings = $query
            ->orderBy('bookings.id', 'desc')
            ->paginate(10)
            ->withQueryString();

        // Data yang dikirim ke view
        $data = [
            'title' => 'Data Booking',
            'content' => 'adminarum.booking.index',
            'bookings' => $bookings,

            // Statistik booking
            'total_booking' => DB::table('bookings')->count(),

            'total_pending' => DB::table('bookings')
                ->where('status', 'pending')
                ->count(),

            'total_confirmed' => DB::table('bookings')
                ->where('status', 'confirmed')
                ->count(),

            'total_cancelled' => DB::table('bookings')
                ->where('status', 'cancelled')
                ->count(),
        ];

        return view('adminarum.layout.wrapper', $data);
    }

    // Menampilkan Detail Booking
    public function show($id)
    {
        // Data booking dan customer
        $booking = DB::table('bookings')
            ->leftJoin('users', 'bookings.user_id', '=', 'users.id')
            ->select(
                'bookings.*',
                'users.name as customer_name',
                'users.email as customer_email',
                'users.phone as customer_phone',
                'users.address as customer_address'
            )
            ->where('bookings.id', $id)
            ->first();

        if (!$booking) {
            return redirect()
                ->route('adminarum.bookings.index')
                ->with('error', 'Data booking tidak ditemukan.');
        }

        // Data pembayaran
        $payments = DB::table('payments')
            ->where('booking_id', $id)
            ->orderByDesc('id')
            ->get();

        // Data detail kamar
        $bookingDetails = DB::table('booking_details')
            ->where('booking_id', $id)
            ->get();

        // Data yang dikirim ke view detail
        $data = [
            'title' => 'Detail Booking',
            'content' => 'adminarum.booking.detail',
            'booking' => $booking,
            'payments' => $payments,
            'bookingDetails' => $bookingDetails,
        ];

        return view('adminarum.layout.wrapper', $data);
    }

    // Menghapus Data Booking
    public function destroy($id)
    {
        $booking = DB::table('bookings')
            ->where('id', $id)
            ->first();

        if (!$booking) {
            return redirect()
                ->route('adminarum.bookings.index')
                ->with('error', 'Data booking tidak ditemukan.');
        }

        try {
            DB::table('bookings')
                ->where('id', $id)
                ->delete();

            return redirect()
                ->route('adminarum.bookings.index')
                ->with('success', 'Data booking berhasil dihapus.');

        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()
                ->route('adminarum.bookings.index')
                ->with('error', 'Booking tidak dapat dihapus karena masih memiliki data transaksi atau data terkait lainnya.');
        }
    }
}