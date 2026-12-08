<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Data Harga Musiman</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="{{ route('adminarum.dashboard') }}">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active">Harga Musiman</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert">
                        <span>&times;</span>
                    </button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert">
                        <span>&times;</span>
                    </button>
                </div>
            @endif

            <!-- Statistik -->
            <div class="row">

                <div class="col-lg-4 col-12">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>{{ $total_seasonal }}</h3>
                            <p>Total Harga Musiman</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-12">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>{{ $total_active }}</h3>
                            <p>Harga Aktif</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-12">
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h3>{{ $total_inactive }}</h3>
                            <p>Harga Tidak Aktif</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-times-circle"></i>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Tabel -->
            <div class="card">

                <div class="card-header">
                    <h3 class="card-title">Daftar Harga Musiman Kamar</h3>

                    <div class="card-tools">
                        <a href="{{ route('adminarum.seasonal.create') }}"
                            class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Tambah Harga Musiman
                        </a>
                    </div>
                </div>

                <div class="card-body">

                    <!-- Pencarian -->
                    <form action="{{ route('adminarum.seasonal.index') }}"
                        method="GET" class="mb-3">

                        <div class="row">

                            <div class="col-md-5 mb-2">
                                <input type="text"
                                    name="search"
                                    class="form-control"
                                    placeholder="Cari nama musim atau kamar..."
                                    value="{{ request('search') }}">
                            </div>

                            <div class="col-md-3 mb-2">
                                <select name="status" class="form-control">
                                    <option value="">Semua Status</option>

                                    <option value="active"
                                        {{ request('status') == 'active' ? 'selected' : '' }}>
                                        Aktif
                                    </option>

                                    <option value="inactive"
                                        {{ request('status') == 'inactive' ? 'selected' : '' }}>
                                        Tidak Aktif
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-4 mb-2">
                                <button type="submit" class="btn btn-info">
                                    <i class="fas fa-search"></i> Cari
                                </button>

                                <a href="{{ route('adminarum.seasonal.index') }}"
                                    class="btn btn-secondary">
                                    Reset
                                </a>
                            </div>

                        </div>
                    </form>

                    <!-- Tabel Data -->
                    <div class="table-responsive">

                        <table class="table table-bordered table-striped">

                            <thead>
                                <tr class="text-center">
                                    <th width="5%">No</th>
                                    <th>Nama Musim</th>
                                    <th>Nama Kamar</th>
                                    <th>Periode</th>
                                    <th>Harga Per Malam</th>
                                    <th>Status</th>
                                    <th width="15%">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse ($seasonalPrices as $seasonalPrice)

                                    <tr>

                                        <td class="text-center">
                                            {{ $seasonalPrices->firstItem() + $loop->index }}
                                        </td>

                                        <td>
                                            <strong>{{ $seasonalPrice->season_name }}</strong>
                                        </td>

                                        <td>
                                            {{ $seasonalPrice->room_name }}
                                        </td>

                                        <td class="text-center">
                                            {{ \Carbon\Carbon::parse($seasonalPrice->start_date)->format('d-m-Y') }}
                                            <br>
                                            <span class="text-muted">sampai</span>
                                            <br>
                                            {{ \Carbon\Carbon::parse($seasonalPrice->end_date)->format('d-m-Y') }}
                                        </td>

                                        <td class="text-right">
                                            Rp {{ number_format($seasonalPrice->price_per_night, 0, ',', '.') }}
                                        </td>

                                        <td class="text-center">
                                            @if ($seasonalPrice->status == 'active')
                                                <span class="badge badge-success">
                                                    Aktif
                                                </span>
                                            @else
                                                <span class="badge badge-danger">
                                                    Tidak Aktif
                                                </span>
                                            @endif
                                        </td>

                                        <td class="text-center">

                                            <!-- Detail -->
                                            <a href="{{ route('adminarum.seasonal.show', $seasonalPrice->id) }}"
                                                class="btn btn-info btn-sm"
                                                title="Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>

                                            <!-- Edit -->
                                            <a href="{{ route('adminarum.seasonal.edit', $seasonalPrice->id) }}"
                                                class="btn btn-warning btn-sm"
                                                title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <!-- Hapus -->
                                            <button type="button"
                                                class="btn btn-danger btn-sm"
                                                data-toggle="modal"
                                                data-target="#modalHapusSeasonal{{ $seasonalPrice->id }}"
                                                title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>

                                        </td>

                                    </tr>

                                    <!-- Modal Hapus -->
                                    <div class="modal fade"
                                        id="modalHapusSeasonal{{ $seasonalPrice->id }}"
                                        tabindex="-1"
                                        role="dialog"
                                        aria-hidden="true">

                                        <div class="modal-dialog modal-dialog-centered"
                                            role="document">

                                            <div class="modal-content">

                                                <div class="modal-header bg-danger">
                                                    <h5 class="modal-title text-white">
                                                        <i class="fas fa-exclamation-triangle"></i>
                                                        Konfirmasi Hapus
                                                    </h5>

                                                    <button type="button"
                                                        class="close text-white"
                                                        data-dismiss="modal">
                                                        <span>&times;</span>
                                                    </button>
                                                </div>

                                                <div class="modal-body text-center">

                                                    <i class="fas fa-trash-alt fa-3x text-danger mb-3"></i>

                                                    <h5>Apakah Anda yakin?</h5>

                                                    <p>
                                                        Anda akan menghapus harga musiman:
                                                    </p>

                                                    <h5 class="text-danger font-weight-bold">
                                                        {{ $seasonalPrice->season_name }}
                                                    </h5>

                                                    <p class="text-muted mb-0">
                                                        Data yang sudah dihapus tidak dapat dikembalikan.
                                                    </p>

                                                </div>

                                                <div class="modal-footer justify-content-center">

                                                    <button type="button"
                                                        class="btn btn-secondary"
                                                        data-dismiss="modal">
                                                        Batal
                                                    </button>

                                                    <form action="{{ route('adminarum.seasonal.destroy', $seasonalPrice->id) }}"
                                                        method="POST">

                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit" class="btn btn-danger">
                                                            <i class="fas fa-trash"></i>
                                                            Ya, Hapus
                                                        </button>

                                                    </form>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                @empty

                                    <tr>
                                        <td colspan="7" class="text-center">
                                            <div class="p-3">
                                                <i class="fas fa-calendar-alt fa-2x text-muted mb-2"></i>
                                                <p class="mb-0">
                                                    Data harga musiman belum tersedia.
                                                </p>
                                            </div>
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    <!-- Pagination -->
                    <div class="mt-3">
                        {{ $seasonalPrices->links() }}
                    </div>

                </div>
            </div>

        </div>
    </section>

</div>