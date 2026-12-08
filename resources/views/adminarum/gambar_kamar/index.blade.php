<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Data Gambar Kamar</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="{{ route('adminarum.dashboard') }}">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active">Gambar Kamar</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            @endif

            <div class="row">

                <div class="col-lg-4 col-12">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>{{ $totalGambar }}</h3>
                            <p>Total Gambar</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-images"></i>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-12">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>{{ $totalUtama }}</h3>
                            <p>Gambar Utama</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-12">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3>{{ $totalKamar }}</h3>
                            <p>Total Kamar</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-bed"></i>
                        </div>
                    </div>
                </div>

            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Gambar Kamar</h3>

                    <div class="card-tools">
                        <a href="{{ route('adminarum.gambar_kamar.create') }}"
                           class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Tambah Gambar
                        </a>
                    </div>
                </div>

                <div class="card-body">

                    <form action="{{ route('adminarum.gambar_kamar.index') }}"
                          method="GET" class="mb-3">

                        <div class="row">

                            <div class="col-md-4 mb-2">
                                <input type="text"
                                       name="search"
                                       class="form-control"
                                       placeholder="Cari nama kamar atau gambar..."
                                       value="{{ request('search') }}">
                            </div>

                            <div class="col-md-3 mb-2">
                                <select name="room_id" class="form-control">
                                    <option value="">Semua Kamar</option>
                                    @foreach($rooms as $room)
                                        <option value="{{ $room->id }}"
                                            {{ request('room_id') == $room->id ? 'selected' : '' }}>
                                            {{ $room->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3 mb-2">
                                <select name="is_primary" class="form-control">
                                    <option value="">Semua Jenis Gambar</option>
                                    <option value="1" {{ request('is_primary') === '1' ? 'selected' : '' }}>
                                        Gambar Utama
                                    </option>
                                    <option value="0" {{ request('is_primary') === '0' ? 'selected' : '' }}>
                                        Gambar Tambahan
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-2 mb-2">
                                <button type="submit" class="btn btn-info btn-block">
                                    <i class="fas fa-search"></i> Cari
                                </button>
                            </div>

                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="15%">Foto</th>
                                    <th>Nama Kamar</th>
                                    <th>Nama File</th>
                                    <th width="15%">Jenis</th>
                                    <th width="20%">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($images as $image)
                                    <tr>
                                        <td>
                                            {{ $images->firstItem() + $loop->index }}
                                        </td>

                                        <td class="text-center">
                                            <img src="{{ asset('umum/images/' . $image->image) }}"
                                                 alt="Gambar Kamar"
                                                 width="100"
                                                 height="70"
                                                 class="img-thumbnail"
                                                 style="object-fit: cover;">
                                        </td>

                                        <td>{{ $image->room_name }}</td>

                                        <td>{{ $image->image }}</td>

                                        <td>
                                            @if($image->is_primary == 1)
                                                <span class="badge badge-success">
                                                    <i class="fas fa-star"></i> Gambar Utama
                                                </span>
                                            @else
                                                <span class="badge badge-secondary">
                                                    Gambar Tambahan
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            <a href="{{ route('adminarum.gambar_kamar.show', $image->id) }}"
                                               class="btn btn-info btn-sm"
                                               title="Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>

                                            <a href="{{ route('adminarum.gambar_kamar.edit', $image->id) }}"
                                               class="btn btn-warning btn-sm"
                                               title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <button type="button"
                                                    class="btn btn-danger btn-sm"
                                                    data-toggle="modal"
                                                    data-target="#modalHapusGambar{{ $image->id }}"
                                                    title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>

                                    <div class="modal fade" id="modalHapusGambar{{ $image->id }}">
                                        <div class="modal-dialog">
                                            <div class="modal-content">

                                                <div class="modal-header">
                                                    <h5 class="modal-title">Hapus Gambar Kamar</h5>
                                                    <button type="button" class="close" data-dismiss="modal">
                                                        <span>&times;</span>
                                                    </button>
                                                </div>

                                                <div class="modal-body">
                                                    Apakah kamu yakin ingin menghapus gambar kamar
                                                    <strong>{{ $image->room_name }}</strong>?
                                                    <br><br>
                                                    <img src="{{ asset('umum/images/' . $image->image) }}"
                                                         width="150"
                                                         class="img-thumbnail">
                                                </div>

                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                            data-dismiss="modal">
                                                        Batal
                                                    </button>

                                                    <form action="{{ route('adminarum.gambar_kamar.destroy', $image->id) }}"
                                                          method="POST">
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit" class="btn btn-danger">
                                                            <i class="fas fa-trash"></i> Hapus
                                                        </button>
                                                    </form>
                                                </div>

                                            </div>
                                        </div>
                                    </div>

                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">
                                            Belum ada data gambar kamar.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $images->links() }}
                    </div>

                </div>
            </div>

        </div>
    </section>
</div>