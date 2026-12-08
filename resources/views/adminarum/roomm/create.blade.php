<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <h1>Tambah Kamar</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Form Tambah Kamar</h3>
                </div>

                <form action="{{ route('adminarum.rooms.store') }}" method="POST">
                    @csrf

                    <div class="card-body">

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="form-group">
                            <label>Villa</label>
                            <select name="villa_id" class="form-control" required>
                                <option value="">-- Pilih Villa --</option>
                                @foreach ($villas as $villa)
                                    <option value="{{ $villa->id }}"
                                        {{ old('villa_id') == $villa->id ? 'selected' : '' }}>
                                        {{ $villa->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Nama Kamar</label>
                            <input type="text" name="name" class="form-control"
                                value="{{ old('name') }}" required>
                        </div>

                        <div class="form-group">
                            <label>Deskripsi</label>
                            <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Kapasitas Tamu</label>
                                    <input type="number" name="capacity" class="form-control"
                                        min="1" value="{{ old('capacity', 2) }}" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Maksimal Tamu Tambahan</label>
                                    <input type="number" name="max_extra_guests" class="form-control"
                                        min="0" value="{{ old('max_extra_guests', 0) }}">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Harga Per Malam (Rp)</label>
                            <input type="number" name="price_per_night" class="form-control"
                                min="0" step="0.01" value="{{ old('price_per_night') }}" required>
                        </div>

                        <div class="form-group">
                            <label>Total Unit Kamar</label>
                            <input type="number" name="total_units" class="form-control"
                                min="1" value="{{ old('total_units', 1) }}" required>
                        </div>

                        <div class="form-group">
                            <label>Ukuran Kamar</label>
                            <input type="text" name="room_size" class="form-control"
                                value="{{ old('room_size') }}" placeholder="Contoh: 30 m²">
                        </div>

                        <div class="form-group">
                            <label>Fasilitas Kamar</label>
                            <textarea name="facilities" class="form-control" rows="3"
                                placeholder="Contoh: WiFi, AC, TV, Kamar Mandi">{{ old('facilities') }}</textarea>
                            <small class="text-muted">Pisahkan setiap fasilitas menggunakan koma.</small>
                        </div>

                        <div class="form-group">
                            <label>Status Kamar</label>
                            <select name="status" class="form-control" required>
                                <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>
                                    Aktif
                                </option>
                                <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>
                                    Tidak Aktif
                                </option>
                            </select>
                        </div>

                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan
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