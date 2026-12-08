<div class="content-wrapper">

    <!-- Header -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Detail Booking</h1>
                </div>

                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="{{ route('adminarum.dashboard') }}">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('adminarum.bookings.index') }}">Data Booking</a>
                        </li>
                        <li class="breadcrumb-item active">Detail Booking</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <!-- Informasi Utama -->
            <div class="card card-primary card-outline">

                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calendar-check mr-1"></i>
                        Informasi Pemesanan
                    </h3>

                    <div class="card-tools">
                        <a href="{{ route('adminarum.bookings.index') }}"
                           class="btn btn-default btn-sm">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>

                <div class="card-body">

                    <div class="row">

                        <div class="col-md-6">
                            <table class="table table-bordered">
                                <tr>
                                    <th width="40%">Kode Booking</th>
                                    <td class="font-weight-bold text-primary">
                                        {{ $booking->booking_code }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Status Booking</th>
                                    <td>
                                        @if($booking->status == 'pending')
                                            <span class="badge badge-warning">Pending</span>
                                        @elseif($booking->status == 'confirmed')
                                            <span class="badge badge-success">Confirmed</span>
                                        @elseif($booking->status == 'cancelled')
                                            <span class="badge badge-danger">Cancelled</span>
                                        @else
                                            <span class="badge badge-secondary">
                                                {{ ucfirst($booking->status) }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <th>Check In</th>
                                    <td>
                                        {{ $booking->check_in
                                            ? \Carbon\Carbon::parse($booking->check_in)->format('d F Y')
                                            : '-' }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Check Out</th>
                                    <td>
                                        {{ $booking->check_out
                                            ? \Carbon\Carbon::parse($booking->check_out)->format('d F Y')
                                            : '-' }}
                                    </td>
                                </tr>
                            </table>
                        </div>

                        <div class="col-md-6">
                            <table class="table table-bordered">
                                <tr>
                                    <th width="40%">Total Malam</th>
                                    <td>{{ $booking->total_nights }} malam</td>
                                </tr>

                                <tr>
                                    <th>Jumlah Tamu</th>
                                    <td>{{ $booking->total_guests }} orang</td>
                                </tr>

                                <tr>
                                    <th>Batas Pembayaran</th>
                                    <td>
                                        {{ $booking->expires_at
                                            ? \Carbon\Carbon::parse($booking->expires_at)->format('d F Y H:i')
                                            : '-' }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>ID Customer</th>
                                    <td>{{ $booking->user_id }}</td>
                                </tr>
                            </table>
                        </div>

                    </div>

                    <!-- Informasi Customer -->
                    <h5 class="text-primary mt-4">
                        <i class="fas fa-user mr-1"></i>
                        Informasi Customer
                    </h5>

                    <table class="table table-bordered">
                        <tr>
                            <th width="20%">Nama Customer</th>
                            <td>{{ $booking->customer_name ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Email</th>
                            <td>{{ $booking->customer_email ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Nomor Telepon</th>
                            <td>{{ $booking->customer_phone ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Alamat</th>
                            <td>{{ $booking->customer_address ?? '-' }}</td>
                        </tr>
                    </table>

                    <!-- Informasi Kamar -->
                    <h5 class="text-primary mt-4">
                        <i class="fas fa-bed mr-1"></i>
                        Kamar yang Dipesan
                    </h5>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="thead-light">
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Informasi Kamar</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($bookingDetails as $detail)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            {{ $detail->room_name ?? $detail->room_id ?? '-' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-center text-muted">
                                            Detail kamar belum tersedia.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Rincian Pembayaran -->
                    <h5 class="text-primary mt-4">
                        <i class="fas fa-money-bill-wave mr-1"></i>
                        Rincian Biaya Booking
                    </h5>

                    <table class="table table-bordered">
                        <tr>
                            <th width="30%">Subtotal</th>
                            <td>
                                Rp {{ number_format($booking->subtotal_amount, 0, ',', '.') }}
                            </td>
                        </tr>

                        <tr>
                            <th>Kode Voucher</th>
                            <td>{{ $booking->voucher_code ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Diskon</th>
                            <td>
                                Rp {{ number_format($booking->discount_amount ?? 0, 0, ',', '.') }}
                            </td>
                        </tr>

                        <tr>
                            <th>Total Pembayaran</th>
                            <td class="font-weight-bold text-success">
                                Rp {{ number_format($booking->total_amount, 0, ',', '.') }}
                            </td>
                        </tr>
                    </table>

                    <!-- Catatan -->
                    <h5 class="text-primary mt-4">
                        <i class="fas fa-sticky-note mr-1"></i>
                        Catatan Booking
                    </h5>

                    <div class="border rounded p-3">
                        {{ $booking->notes ?? 'Tidak ada catatan.' }}
                    </div>

                    <!-- Informasi Pembayaran -->
                    <h5 class="text-primary mt-4">
                        <i class="fas fa-credit-card mr-1"></i>
                        Riwayat Pembayaran
                    </h5>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="thead-light">
                                <tr>
                                    <th>No</th>
                                    <th>ID Transaksi</th>
                                    <th>Metode Pembayaran</th>
                                    <th>Jumlah</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($payments as $payment)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>

                                        <td>
                                            {{ $payment->transaction_id ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $payment->payment_type ?? '-' }}
                                        </td>

                                        <td>
                                            Rp {{ number_format($payment->amount ?? 0, 0, ',', '.') }}
                                        </td>

                                        <td>
                                            @if(($payment->status ?? '') == 'success' ||
                                                ($payment->transaction_status ?? '') == 'settlement')
                                                <span class="badge badge-success">Berhasil</span>
                                            @elseif(($payment->status ?? '') == 'pending' ||
                                                    ($payment->transaction_status ?? '') == 'pending')
                                                <span class="badge badge-warning">Pending</span>
                                            @else
                                                <span class="badge badge-secondary">
                                                    {{ $payment->status ?? $payment->transaction_status ?? '-' }}
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">
                                            Belum ada data pembayaran.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>

                <div class="card-footer">
                    <a href="{{ route('adminarum.bookings.index') }}"
                       class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-1"></i>
                        Kembali ke Data Booking
                    </a>
                </div>

            </div>

        </div>
    </section>

</div>