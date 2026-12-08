<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Detail Harga Musiman</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="{{ route('adminarum.dashboard') }}">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('adminarum.seasonal.index') }}">Harga Musiman</a>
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
                    <h3 class="card-title">Informasi Harga Musiman</h3>
                </div>

                <div class="card-body">

                    <table class="table table-bordered">

                        <tr>
                            <th width="30%">Nama Musim / Periode</th>
                            <td>{{ $seasonalPrice->season_name }}</td>
                        </tr>

                        <tr>
                            <th>Nama Kamar</th>
                            <td>{{ $seasonalPrice->room_name }}</td>
                        </tr>

                        <tr>
                            <th>Tanggal Mulai</th>
                            <td>{{ \Carbon\Carbon::parse($seasonalPrice->start_date)->format('d-m-Y') }}</td>
                        </tr>

                        <tr>
                            <th>Tanggal Selesai</th>
                            <td>{{ \Carbon\Carbon::parse($seasonalPrice->end_date)->format('d-m-Y') }}</td>
                        </tr>

                        <tr>
                            <th>Harga Per Malam</th>
                            <td>
                                <strong class="text-success">
                                    Rp {{ number_format($seasonalPrice->price_per_night, 0, ',', '.') }}
                                </strong>
                            </td>
                        </tr>

                        <tr>
                            <th>Status</th>
                            <td>
                                @if ($seasonalPrice->status == 'active')
                                    <span class="badge badge-success">Aktif</span>
                                @else
                                    <span class="badge badge-danger">Tidak Aktif</span>
                                @endif
                            </td>
                        </tr>

                        <tr>
                            <th>Dibuat</th>
                            <td>{{ $seasonalPrice->created_at ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Terakhir Diperbarui</th>
                            <td>{{ $seasonalPrice->updated_at ?? '-' }}</td>
                        </tr>

                    </table>

                </div>

                <div class="card-footer">

                    <a href="{{ route('adminarum.seasonal.edit', $seasonalPrice->id) }}"
                        class="btn btn-warning">
                        <i class="fas fa-edit"></i> Edit
                    </a>

                    <a href="{{ route('adminarum.seasonal.index') }}"
                        class="btn btn-secondary">
                        Kembali
                    </a>

                </div>

            </div>

        </div>
    </section>

</div>