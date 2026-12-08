<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Edit Data Kamar</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="{{ route('adminarum.dashboard') }}">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('adminarum.rooms.index') }}">Data Kamar</a>
                        </li>
                        <li class="breadcrumb-item active">Edit Kamar</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card card-warning">
                <div class="card-header">
                    <h3 class="card-title">Form Edit Kamar</h3>
                </div>

                <form action="{{ route('adminarum.rooms.update', $room->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="card-body">

                        <div class="form-group">
                            <label>Nama Kamar</label>
                            <input type="text" name="name" class="form-control"
                                value="{{ old('name', $room->name) }}" required>
                        </div>

                        <div class="form-group">
                            <label>Deskripsi</label>
                            <textarea name="description" class="form-control" rows="4">{{ old('description', $room->description) }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Kapasitas</label>
                                    <input type="number" name="capacity" class="form-control"
                                        value="{{ old('capacity', $room->capacity) }}" min="1" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Maksimal Tamu Tambahan</label>
                                    <input type="number" name="max_extra_guests" class="form-control"
                                        value="{{ old('max_extra_guests', $room->max_extra_guests) }}" min="0">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Harga Per Malam (Rp)</label>
                                    <input type="number" name="price_per_night" class="form-control"
                                        value="{{ old('price_per_night', $room->price_per_night) }}"
                                        min="0" step="0.01" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Total Unit Kamar</label>
                                    <input type="number" name="total_units" class="form-control"
                                        value="{{ old('total_units', $room->total_units) }}"
                                        min="1" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Ukuran Kamar</label>
                            <input type="text" name="room_size" class="form-control"
                                value="{{ old('room_size', $room->room_size) }}"
                                placeholder="Contoh: 5 x 6 meter">
                        </div>

                        <div class="form-group">
                            <label>Fasilitas Kamar</label>
                            <textarea name="facilities" class="form-control" rows="3"
                                placeholder="Contoh: AC, TV, WiFi, Kamar Mandi">{{ old('facilities', implode(', ', json_decode($room->facilities ?? '[]', true) ?? [])) }}</textarea>
                            <small class="text-muted">Pisahkan setiap fasilitas menggunakan tanda koma (,).</small>
                        </div>

                        <div class="form-group">
                            <label>Status Kamar</label>
                            <select name="status" class="form-control" required>
                                <option value="active"
                                    {{ old('status', $room->status) == 'active' ? 'selected' : '' }}>
                                    Aktif
                                </option>
                                <option value="inactive"
                                    {{ old('status', $room->status) == 'inactive' ? 'selected' : '' }}>
                                    Tidak Aktif
                                </option>
                            </select>
                        </div>

                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>

                        <a href="{{ route('adminarum.rooms.index') }}" class="btn btn-secondary">
                            Kembali
                        </a>
                    </div>

                </form>
            </div>

        </div>
    </section>

</div>