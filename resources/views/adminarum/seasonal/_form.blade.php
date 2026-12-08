<div class="card-body">

    <div class="form-group">
        <label>Pilih Kamar <span class="text-danger">*</span></label>

        <select name="room_id" class="form-control @error('room_id') is-invalid @enderror" required>
            <option value="">-- Pilih Kamar --</option>

            @foreach ($rooms as $room)
                <option value="{{ $room->id }}"
                    {{ old('room_id', isset($seasonalPrice) ? $seasonalPrice->room_id : '') == $room->id ? 'selected' : '' }}>
                    {{ $room->name }}
                </option>
            @endforeach
        </select>

        @error('room_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label>Nama Musim / Periode <span class="text-danger">*</span></label>

        <input type="text"
            name="season_name"
            class="form-control @error('season_name') is-invalid @enderror"
            placeholder="Contoh: Libur Natal dan Tahun Baru"
            value="{{ old('season_name', isset($seasonalPrice) ? $seasonalPrice->season_name : '') }}"
            required>

        @error('season_name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="row">

        <div class="col-md-6">
            <div class="form-group">
                <label>Tanggal Mulai <span class="text-danger">*</span></label>

                <input type="date"
                    name="start_date"
                    class="form-control @error('start_date') is-invalid @enderror"
                    value="{{ old('start_date', isset($seasonalPrice) ? $seasonalPrice->start_date : '') }}"
                    required>

                @error('start_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label>Tanggal Selesai <span class="text-danger">*</span></label>

                <input type="date"
                    name="end_date"
                    class="form-control @error('end_date') is-invalid @enderror"
                    value="{{ old('end_date', isset($seasonalPrice) ? $seasonalPrice->end_date : '') }}"
                    required>

                @error('end_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

    </div>

    <div class="form-group">
        <label>Harga Per Malam (Rp) <span class="text-danger">*</span></label>

        <input type="number"
            name="price_per_night"
            class="form-control @error('price_per_night') is-invalid @enderror"
            placeholder="Contoh: 1000000"
            min="0"
            step="0.01"
            value="{{ old('price_per_night', isset($seasonalPrice) ? $seasonalPrice->price_per_night : '') }}"
            required>

        @error('price_per_night')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label>Status</label>

        <select name="status" class="form-control" required>
            <option value="active"
                {{ old('status', isset($seasonalPrice) ? $seasonalPrice->status : 'active') == 'active' ? 'selected' : '' }}>
                Aktif
            </option>

            <option value="inactive"
                {{ old('status', isset($seasonalPrice) ? $seasonalPrice->status : 'active') == 'inactive' ? 'selected' : '' }}>
                Tidak Aktif
            </option>
        </select>
    </div>

</div>