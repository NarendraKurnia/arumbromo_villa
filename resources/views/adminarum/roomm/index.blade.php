<div class="content-wrapper">

    <!-- Content Header -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Data Kamar</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="{{ route('adminarum.dashboard') }}">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active">Data Kamar</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="content">
        <div class="container-fluid">

            <!-- Alert -->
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

            <!-- Statistik Kamar -->
            <div class="row">

                <div class="col-lg-4 col-12">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>{{ $total_room }}</h3>
                            <p>Total Kamar</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-bed"></i>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-12">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>{{ $total_active }}</h3>
                            <p>Kamar Aktif</p>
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
                            <p>Kamar Tidak Aktif</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-times-circle"></i>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Tabel Data Kamar -->
            <div class="card">

                <div class="card-header">
                    <h3 class="card-title">Daftar Kamar Villa</h3>

                    <div class="card-tools">
                        <a href="{{ route('adminarum.rooms.create') }}"
                            class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Tambah Kamar
                        </a>
                    </div>
                </div>

                <div class="card-body">

                    <!-- Pencarian dan Filter -->
                    <form action="{{ route('adminarum.rooms.index') }}"
                        method="GET" class="mb-3">

                        <div class="row">

                            <div class="col-md-5 mb-2">
                                <input type="text"
                                    name="search"
                                    class="form-control"
                                    placeholder="Cari nama kamar..."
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

                                <a href="{{ route('adminarum.rooms.index') }}"
                                    class="btn btn-secondary">
                                    Reset
                                </a>
                            </div>

                        </div>
                    </form>

                    <!-- Tabel -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr class="text-center">
                                    <th width="5%">No</th>
                                    <th>Nama Kamar</th>
                                    <th>Kapasitas</th>
                                    <th>Harga Per Malam</th>
                                    <th>Total Unit</th>
                                    <th>Ukuran</th>
                                    <th>Status</th>
                                    <th width="15%">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse ($rooms as $room)
                                    <tr>
                                        <td class="text-center">
                                            {{ $rooms->firstItem() + $loop->index }}
                                        </td>

                                        <td>
                                            <strong>{{ $room->name }}</strong>
                                            <br>
                                            <small class="text-muted">
                                                {{ $room->slug }}
                                            </small>
                                        </td>

                                        <td class="text-center">
                                            {{ $room->capacity }} orang
                                            @if ($room->max_extra_guests > 0)
                                                <br>
                                                <small class="text-muted">
                                                    +{{ $room->max_extra_guests }} tambahan
                                                </small>
                                            @endif
                                        </td>

                                        <td class="text-right">
                                            Rp {{ number_format($room->price_per_night, 0, ',', '.') }}
                                        </td>

                                        <td class="text-center">
                                            {{ $room->total_units }} unit
                                        </td>

                                        <td class="text-center">
                                            {{ $room->room_size ?? '-' }}
                                        </td>

                                        <td class="text-center">
                                            @if ($room->status == 'active')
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
                                            <a href="{{ route('adminarum.rooms.show', $room->id) }}"
                                                class="btn btn-info btn-sm"
                                                title="Detail Kamar">
                                                <i class="fas fa-eye"></i>
                                            </a>

                                            <!-- Edit -->
                                            <a href="{{ route('adminarum.rooms.edit', $room->id) }}"
                                                class="btn btn-warning btn-sm"
                                                title="Edit Kamar">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <!-- Hapus -->
                                            <button type="button"  class="btn btn-danger btn-sm"  title="Hapus Kamar"  data-toggle="modal"  data-target="#modalHapusKamar{{ $room->id }}">
                                            <i class="fas fa-trash"></i>
                                            </button>

                                        </td>
                                    </tr>
<!-- Modal Hapus Kamar -->

<div class="modal fade" id="modalHapusKamar{{ $room->id }}" tabindex="-1"     role="dialog" aria-labelledby="judulModal{{ $room->id }}" aria-hidden="true">
<div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">

        <div class="modal-header bg-danger">
            <h5 class="modal-title text-white" id="judulModal{{ $room->id }}">
                <i class="fas fa-exclamation-triangle"></i>
                Konfirmasi Hapus Kamar
            </h5>

            <button type="button" class="close text-white" data-dismiss="modal"
                aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>

        <div class="modal-body text-center">

            <i class="fas fa-trash-alt fa-3x text-danger mb-3"></i>

            <h5>Apakah Anda yakin?</h5>

            <p class="mb-1">
                Anda akan menghapus data kamar:
            </p>

            <h5 class="text-danger font-weight-bold">
                {{ $room->name }}
            </h5>

            <p class="text-muted mb-0">
                Data kamar yang sudah dihapus tidak dapat dikembalikan.
            </p>

        </div>

        <div class="modal-footer justify-content-center">

            <button type="button" class="btn btn-secondary"
                data-dismiss="modal">
                <i class="fas fa-times"></i> Batal
            </button>

            <form action="{{ route('adminarum.rooms.destroy', $room->id) }}"
                method="POST">

                @csrf
                @method('DELETE')

                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash"></i> Ya, Hapus
                </button>

            </form>

        </div>

    </div>
</div>
</div>

                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">
                                            <div class="p-3">
                                                <i class="fas fa-bed fa-2x text-muted mb-2"></i>
                                                <p class="mb-0">
                                                    Data kamar belum tersedia.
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
                        {{ $rooms->links() }}
                    </div>

                </div>
            </div>

        </div>
    </section>

</div>