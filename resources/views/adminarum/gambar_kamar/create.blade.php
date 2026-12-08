<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Tambah Gambar Kamar</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="{{ route('adminarum.dashboard') }}">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('adminarum.gambar_kamar.index') }}">Gambar Kamar</a>
                        </li>
                        <li class="breadcrumb-item active">Tambah</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Form Tambah Gambar Kamar</h3>
                </div>

                <form action="{{ route('adminarum.gambar_kamar.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    <div class="card-body">

                        <div class="form-group">
                            <label>Nama Kamar <span class="text-danger">*</span></label>

                            <select name="room_id"
                                    class="form-control @error('room_id') is-invalid @enderror"
                                    required>

                                <option value="">-- Pilih Kamar --</option>

                                @foreach($rooms as $room)
                                    <option value="{{ $room->id }}"
                                        {{ old('room_id') == $room->id ? 'selected' : '' }}>
                                        {{ $room->name }}
                                    </option>
                                @endforeach

                            </select>

                            @error('room_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Upload Gambar <span class="text-danger">*</span></label>

                            <div class="custom-file">
                                <input type="file"
                                       name="image"
                                       id="image"
                                       class="custom-file-input @error('image') is-invalid @enderror"
                                       accept="image/jpeg,image/png,image/webp"
                                       required>

                                <label class="custom-file-label" for="image">
                                    Pilih gambar
                                </label>
                            </div>

                            @error('image')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                            <small class="text-muted">
                                Format JPG, JPEG, PNG, atau WEBP. Maksimal 4 MB.
                            </small>

                            <div class="mt-3">
                                <img id="previewImage"
                                     src="#"
                                     alt="Preview Gambar"
                                     width="200"
                                     class="img-thumbnail"
                                     style="display:none;">
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox"
                                       name="is_primary"
                                       value="1"
                                       id="is_primary"
                                       class="custom-control-input"
                                       {{ old('is_primary') ? 'checked' : '' }}>

                                <label class="custom-control-label" for="is_primary">
                                    Jadikan sebagai gambar utama
                                </label>
                            </div>

                            <small class="text-muted">
                                Jika tidak dicentang dan kamar belum memiliki gambar,
                                gambar pertama otomatis menjadi gambar utama.
                            </small>
                        </div>

                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan
                        </button>

                        <a href="{{ route('adminarum.gambar_kamar.index') }}"
                           class="btn btn-secondary">
                            Kembali
                        </a>
                    </div>

                </form>
            </div>

        </div>
    </section>
</div>

<script>
    document.getElementById('image').addEventListener('change', function(event) {
        const file = event.target.files[0];

        if (file) {
            document.querySelector('.custom-file-label').textContent = file.name;

            const reader = new FileReader();

            reader.onload = function(e) {
                const preview = document.getElementById('previewImage');
                preview.src = e.target.result;
                preview.style.display = 'block';
            };

            reader.readAsDataURL(file);
        }
    });
</script>