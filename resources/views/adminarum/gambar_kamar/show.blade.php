<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Detail Gambar Kamar</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="{{ route('adminarum.dashboard') }}">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('adminarum.gambar_kamar.index') }}">Gambar Kamar</a>
                        </li>
                        <li class="breadcrumb-item active">Detail</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="card card-info">
                <div class="card-header">
                    <h3 class="card-title">Informasi Gambar Kamar</h3>
                </div>

                <div class="card-body">
                    <div class="row">

                        <div class="col-md-5 text-center mb-3">
                            <img src="{{ asset('umum/images/' . $image->image) }}"
                                 alt="Gambar Kamar"
                                 class="img-fluid img-thumbnail">
                        </div>

                        <div class="col-md-7">
                            <table class="table table-bordered">
                                <tr>
                                    <th width="35%">ID Gambar</th>
                                    <td>{{ $image->id }}</td>
                                </tr>

                                <tr>
                                    <th>Nama Kamar</th>
                                    <td>{{ $image->room_name }}</td>
                                </tr>

                                <tr>
                                    <th>Nama File</th>
                                    <td>{{ $image->image }}</td>
                                </tr>

                                <tr>
                                    <th>Jenis Gambar</th>
                                    <td>
                                        @if($image->is_primary == 1)
                                            <span class="badge badge-success">
                                                Gambar Utama
                                            </span>
                                        @else
                                            <span class="badge badge-secondary">
                                                Gambar Tambahan
                                            </span>
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <th>Tanggal Ditambahkan</th>
                                    <td>{{ $image->created_at ? \Carbon\Carbon::parse($image->created_at)->format('d-m-Y H:i') : '-' }}</td>
                                </tr>
                            </table>
                        </div>

                    </div>
                </div>

                <div class="card-footer">
                    <a href="{{ route('adminarum.gambar_kamar.edit', $image->id) }}"
                       class="btn btn-warning">
                        <i class="fas fa-edit"></i> Edit
                    </a>

                    <a href="{{ route('adminarum.gambar_kamar.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>
                </div>
            </div>

        </div>
    </section>
</div>