<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <h1>Detail Kamar</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="card card-info">
                <div class="card-header">
                    <h3 class="card-title">Informasi Kamar</h3>
                </div>

                <div class="card-body">

                    <table class="table table-bordered">
                        <tr>
                            <th width="30%">Nama Villa</th>
                            <td>{{ $room->villa_name ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Nama Kamar</th>
                            <td>{{ $room->name }}</td>
                        </tr>

                        <tr>
                            <th>Slug</th>
                            <td>{{ $room->slug }}</td>
                        </tr>

                        <tr>
                            <th>Deskripsi</th>
                            <td>{{ $room->description ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Kapasitas</th>
                            <td>{{ $room->capacity }} orang</td>
                        </tr>

                        <tr>
                            <th>Maksimal Tamu Tambahan</th>
                            <td>{{ $room->max_extra_guests ?? 0 }} orang</td>
                        </tr>

                        <tr>
                            <th>Harga Per Malam</th>
                            <td>Rp {{ number_format($room->price_per_night, 0, ',', '.') }}</td>
                        </tr>

                        <tr>
                            <th>Total Unit</th>
                            <td>{{ $room->total_units }} unit</td>
                        </tr>

                        <tr>
                            <th>Ukuran Kamar</th>
                            <td>{{ $room->room_size ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Fasilitas</th>
                            <td>
                                @php
                                    $facilities = json_decode($room->facilities ?? '[]', true) ?? [];
                                @endphp

                                @if (count($facilities) > 0)
                                    @foreach ($facilities as $facility)
                                        <span class="badge badge-info">{{ $facility }}</span>
                                    @endforeach
                                @else
                                    -
                                @endif
                            </td>
                        </tr>

                        <tr>
                            <th>Status</th>
                            <td>
                                @if ($room->status == 'active')
                                    <span class="badge badge-success">Aktif</span>
                                @else
                                    <span class="badge badge-danger">Tidak Aktif</span>
                                @endif
                            </td>
                        </tr>

                        <tr>
                            <th>Dibuat</th>
                            <td>{{ $room->created_at ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Terakhir Diperbarui</th>
                            <td>{{ $room->updated_at ?? '-' }}</td>
                        </tr>
                    </table>

                </div>

                <div class="card-footer">
                    <a href="{{ route('adminarum.rooms.edit', $room->id) }}"
                        class="btn btn-warning">
                        <i class="fas fa-edit"></i> Edit Kamar
                    </a>

                    <a href="{{ route('adminarum.rooms.index') }}"
                        class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </div>

        </div>
    </section>
</div>