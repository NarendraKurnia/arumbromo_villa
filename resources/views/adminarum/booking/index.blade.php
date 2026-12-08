<div class="content-wrapper">

    <!-- Content Header -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Data Booking</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="{{ route('adminarum.dashboard') }}">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active">Data Booking</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <!-- Alert -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle mr-1"></i>
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert">
                        <span>&times;</span>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="fas fa-exclamation-circle mr-1"></i>
                    {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert">
                        <span>&times;</span>
                    </button>
                </div>
            @endif

            <!-- Statistik -->
            <div class="row">
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>{{ $total_booking }}</h3>
                            <p>Total Booking</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3>{{ $total_pending }}</h3>
                            <p>Menunggu Pembayaran</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>{{ $total_confirmed }}</h3>
                            <p>Booking Dikonfirmasi</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h3>{{ $total_cancelled }}</h3>
                            <p>Booking Dibatalkan</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-times-circle"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Daftar Booking -->
            <div class="card card-outline card-primary">

                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calendar-check mr-1"></i>
                        Daftar Booking Customer
                    </h3>

                    <div class="card-tools">
                        <span class="badge badge-primary">
                            Total: {{ $bookings->total() }} Booking
                        </span>
                    </div>
                </div>

                <div class="card-body">

                    <!-- Pencarian dan Filter -->
                    <form action="{{ route('adminarum.bookings.index') }}" method="GET" class="mb-3">
                        <div class="row align-items-end">

                            <div class="col-md-5">
                                <div class="form-group mb-md-0">
                                    <label for="search">Cari Booking</label>
                                    <input type="text"
                                           id="search"
                                           name="search"
                                           class="form-control"
                                           placeholder="Kode booking, nama, atau email..."
                                           value="{{ request('search') }}">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group mb-md-0">
                                    <label for="status">Status Booking</label>
                                    <select id="status" name="status" class="form-control">
                                        <option value="">Semua Status</option>
                                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>
                                            Pending
                                        </option>
                                        <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>
                                            Confirmed
                                        </option>
                                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>
                                            Cancelled
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-2 col-6">
                                <button type="submit" class="btn btn-primary btn-block">
                                    <i class="fas fa-search mr-1"></i> Cari
                                </button>
                            </div>

                            <div class="col-md-2 col-6">
                                <a href="{{ route('adminarum.bookings.index') }}"
                                   class="btn btn-default btn-block">
                                    <i class="fas fa-sync-alt mr-1"></i> Reset
                                </a>
                            </div>

                        </div>
                    </form>

                    <!-- Tabel Booking -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th width="5%" class="text-center">No</th>
                                    <th>Kode Booking</th>
                                    <th>Customer</th>
                                    <th>Check In</th>
                                    <th>Check Out</th>
                                    <th class="text-center">Jumlah Tamu</th>
                                    <th class="text-right">Total Pembayaran</th>
                                    <th class="text-center">Status</th>
                                    <th width="130" class="text-center">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($bookings as $booking)
                                    <tr>
                                        <td class="text-center align-middle">
                                            {{ $bookings->firstItem() + $loop->index }}
                                        </td>

                                        <td class="align-middle">
                                            <span class="font-weight-bold text-primary">
                                                {{ $booking->booking_code }}
                                            </span>
                                        </td>

                                        <td class="align-middle">
                                            <strong>
                                                {{ $booking->customer_name ?? 'Customer tidak ditemukan' }}
                                            </strong>
                                            <br>
                                            <small class="text-muted">
                                                {{ $booking->customer_email ?? '-' }}
                                            </small>
                                        </td>

                                        <td class="align-middle">
                                            {{ $booking->check_in
                                                ? \Carbon\Carbon::parse($booking->check_in)->format('d/m/Y')
                                                : '-' }}
                                        </td>

                                        <td class="align-middle">
                                            {{ $booking->check_out
                                                ? \Carbon\Carbon::parse($booking->check_out)->format('d/m/Y')
                                                : '-' }}
                                        </td>

                                        <td class="text-center align-middle">
                                            {{ $booking->total_guests }} orang
                                        </td>

                                        <td class="text-right align-middle font-weight-bold">
                                            Rp {{ number_format($booking->total_amount, 0, ',', '.') }}
                                        </td>

                                        <td class="text-center align-middle">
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

                                        <!-- Aksi -->
                                        <td class="text-center align-middle">

                                            <a href="{{ route('adminarum.bookings.show', $booking->id) }}"
   class="btn btn-info btn-sm"
   title="Detail Booking">
    <i class="fas fa-eye"></i>
</a>

                                            <form action="{{ route('adminarum.bookings.destroy', $booking->id) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus booking {{ $booking->booking_code }}? Data yang dihapus tidak dapat dikembalikan.')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-danger btn-sm"
                                                        title="Hapus Booking">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>

                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center py-4 text-muted">
                                            <i class="fas fa-calendar-times fa-2x mb-2"></i>
                                            <p class="mb-0">Data booking tidak ditemukan.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>

                <!-- Pagination -->
                @if($bookings->hasPages())
                    <div class="card-footer clearfix">
                        <div class="row align-items-center">
                            <div class="col-md-6 text-muted small mb-2 mb-md-0">
                                Menampilkan
                                <strong>{{ $bookings->firstItem() ?? 0 }}</strong>
                                sampai
                                <strong>{{ $bookings->lastItem() ?? 0 }}</strong>
                                dari
                                <strong>{{ $bookings->total() }}</strong> booking
                            </div>

                            <div class="col-md-6">
                                <div class="float-md-right">
                                    {{ $bookings->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </section>
</div>