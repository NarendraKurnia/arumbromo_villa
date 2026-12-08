{{-- Dashboard Administrator --}}

<div class="row">

    {{-- Total Administrator --}}
    <div class="col-lg-4 col-md-6 col-sm-12">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $total_admin ?? 0 }}</h3>
                <p>Total Administrator</p>
            </div>
            <div class="icon">
                <i class="fas fa-user-shield"></i>
            </div>
            <a href="#" class="small-box-footer">
                Administrator <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    {{-- Total Owner --}}
    <div class="col-lg-4 col-md-6 col-sm-12">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $total_owner ?? 0 }}</h3>
                <p>Total Owner</p>
            </div>
            <div class="icon">
                <i class="fas fa-user-tie"></i>
            </div>
            <a href="#" class="small-box-footer">
                Owner <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    {{-- Total Staff --}}
    <div class="col-lg-4 col-md-6 col-sm-12">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $total_staff ?? 0 }}</h3>
                <p>Total Staff</p>
            </div>
            <div class="icon">
                <i class="fas fa-users-cog"></i>
            </div>
            <a href="#" class="small-box-footer">
                Staff <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    {{-- Total Pelanggan --}}
    <div class="col-lg-4 col-md-6 col-sm-12">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3>{{ $total_pelanggan ?? 0 }}</h3>
                <p>Total Pelanggan</p>
            </div>
            <div class="icon">
                <i class="fas fa-user-friends"></i>
            </div>
            <a href="#" class="small-box-footer">
                Pelanggan <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    {{-- Total Kamar --}}
    <div class="col-lg-4 col-md-6 col-sm-12">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>{{ $total_kamar ?? 0 }}</h3>
                <p>Total Kamar</p>
            </div>
            <div class="icon">
                <i class="fas fa-bed"></i>
            </div>
            <a href="#" class="small-box-footer">
                Kamar <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    {{-- Total Booking --}}
    <div class="col-lg-4 col-md-6 col-sm-12">
        <div class="small-box bg-secondary">
            <div class="inner">
                <h3>{{ $total_booking ?? 0 }}</h3>
                <p>Total Booking</p>
            </div>
            <div class="icon">
                <i class="fas fa-calendar-check"></i>
            </div>
            <a href="#" class="small-box-footer">
                Booking <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

</div>

{{-- Informasi Dashboard --}}
<div class="row">

    <div class="col-md-12">
        <div class="card card-outline card-primary">

            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-chart-line mr-1"></i>
                    Informasi Dashboard
                </h3>
            </div>

            <div class="card-body">

                <div class="callout callout-info">
                    <h5>
                        <i class="fas fa-hotel mr-2"></i>
                        Selamat Datang di Administrator Arum Bromo Villas
                    </h5>

                    <p>
                        Halaman ini merupakan pusat informasi pengelolaan
                        Arum Bromo Villas. Melalui dashboard ini, administrator
                        dapat memantau data pengguna, kamar, dan pemesanan
                        secara keseluruhan.
                    </p>
                </div>

                <div class="row">

                    <div class="col-md-6">
                        <h5>Informasi Sistem</h5>

                        <table class="table table-bordered">
                            <tr>
                                <th width="40%">Nama Aplikasi</th>
                                <td>Arum Bromo Villas</td>
                            </tr>

                            <tr>
                                <th>Panel</th>
                                <td>Administrator</td>
                            </tr>

                            <tr>
                                <th>Tanggal</th>
                                <td>{{ date('d-m-Y') }}</td>
                            </tr>

                            <tr>
                                <th>Waktu</th>
                                <td>{{ date('H:i:s') }}</td>
                            </tr>
                        </table>
                    </div>

                    <div class="col-md-6">
                        <h5>Ringkasan Data</h5>

                        <ul class="list-group">
                            <li class="list-group-item d-flex justify-content-between">
                                Administrator
                                <span class="badge badge-info">
                                    {{ $total_admin ?? 0 }}
                                </span>
                            </li>

                            <li class="list-group-item d-flex justify-content-between">
                                Pelanggan
                                <span class="badge badge-primary">
                                    {{ $total_pelanggan ?? 0 }}
                                </span>
                            </li>

                            <li class="list-group-item d-flex justify-content-between">
                                Kamar
                                <span class="badge badge-danger">
                                    {{ $total_kamar ?? 0 }}
                                </span>
                            </li>

                            <li class="list-group-item d-flex justify-content-between">
                                Booking
                                <span class="badge badge-success">
                                    {{ $total_booking ?? 0 }}
                                </span>
                            </li>
                        </ul>
                    </div>

                </div>

            </div>
        </div>
    </div>

</div>