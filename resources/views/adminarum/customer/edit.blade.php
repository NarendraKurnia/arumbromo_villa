<div class="content-wrapper">

    <!-- Content Header -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Edit Customer</h1>
                </div>

                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="{{ route('adminarum.dashboard') }}">Dashboard</a>
                        </li>

                        <li class="breadcrumb-item">
                            <a href="{{ route('adminarum.customers.index') }}">
                                Customer
                            </a>
                        </li>

                        <li class="breadcrumb-item active">Edit Customer</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-md-9">

                    <div class="card card-warning">

                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-user-edit mr-2"></i>
                                Form Edit Akun Customer
                            </h3>
                        </div>

                        <form action="{{ route('adminarum.customers.update', $customer->id) }}"
                              method="POST">

                            @csrf
                            @method('PUT')

                            <div class="card-body">

                                @if($errors->any())
                                    <div class="alert alert-danger">
                                        <strong>Terjadi kesalahan!</strong>
                                        <ul class="mb-0 mt-2">
                                            @foreach($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <!-- Nama -->
                                <div class="form-group">
                                    <label>Nama Lengkap</label>

                                    <input type="text"
                                           name="name"
                                           class="form-control @error('name') is-invalid @enderror"
                                           value="{{ old('name', $customer->name) }}"
                                           placeholder="Masukkan nama lengkap"
                                           required>

                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Email -->
                                <div class="form-group">
                                    <label>Email</label>

                                    <input type="email"
                                           name="email"
                                           class="form-control @error('email') is-invalid @enderror"
                                           value="{{ old('email', $customer->email) }}"
                                           placeholder="Masukkan email"
                                           required>

                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Telepon -->
                                <div class="form-group">
                                    <label>Nomor Telepon</label>

                                    <input type="text"
                                           name="phone"
                                           class="form-control @error('phone') is-invalid @enderror"
                                           value="{{ old('phone', $customer->phone) }}"
                                           placeholder="Masukkan nomor telepon"
                                           required>

                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Alamat -->
                                <div class="form-group">
                                    <label>Alamat</label>

                                    <textarea name="address"
                                              rows="3"
                                              class="form-control @error('address') is-invalid @enderror"
                                              placeholder="Masukkan alamat customer">{{ old('address', $customer->address) }}</textarea>

                                    @error('address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <hr>

                                <!-- Status -->
                                <div class="form-group">
                                    <label>Status Akun</label>

                                    <select name="status"
                                            class="form-control @error('status') is-invalid @enderror"
                                            required>

                                        <option value="active"
                                            {{ old('status', $customer->status) == 'active' ? 'selected' : '' }}>
                                            Aktif
                                        </option>

                                        <option value="inactive"
                                            {{ old('status', $customer->status) == 'inactive' ? 'selected' : '' }}>
                                            Tidak Aktif
                                        </option>

                                        <option value="banned"
                                            {{ old('status', $customer->status) == 'banned' ? 'selected' : '' }}>
                                            Diblokir
                                        </option>

                                    </select>

                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                    <small class="text-muted">
                                        Status akun menentukan apakah customer dapat menggunakan layanan aplikasi.
                                    </small>
                                </div>

                                <hr>

                                <!-- Password -->
                                <div class="form-group">
                                    <label>Password Baru</label>

                                    <input type="password"
                                           name="password"
                                           class="form-control @error('password') is-invalid @enderror"
                                           placeholder="Kosongkan jika tidak ingin mengubah password">

                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                    <small class="text-muted">
                                        Password minimal 8 karakter.
                                    </small>
                                </div>

                                <!-- Konfirmasi Password -->
                                <div class="form-group">
                                    <label>Konfirmasi Password Baru</label>

                                    <input type="password"
                                           name="password_confirmation"
                                           class="form-control"
                                           placeholder="Ulangi password baru">
                                </div>

                            </div>

                            <div class="card-footer">
                                <button type="submit" class="btn btn-warning">
                                    <i class="fas fa-save mr-1"></i>
                                    Simpan Perubahan
                                </button>

                                <a href="{{ route('adminarum.customers.index') }}"
                                   class="btn btn-secondary">
                                    <i class="fas fa-arrow-left mr-1"></i>
                                    Kembali
                                </a>
                            </div>

                        </form>

                    </div>

                </div>

                <!-- Informasi Customer -->
                <div class="col-md-3">

                    <div class="card card-outline card-info">
                        <div class="card-header">
                            <h3 class="card-title">
                                Informasi Akun
                            </h3>
                        </div>

                        <div class="card-body">

                            <div class="text-center mb-3">
                                <i class="fas fa-user-circle fa-5x text-secondary"></i>
                            </div>

                            <p class="mb-2">
                                <strong>ID Customer</strong><br>
                                #{{ $customer->id }}
                            </p>

                            <p class="mb-2">
                                <strong>Role</strong><br>
                                <span class="badge badge-info">Customer</span>
                            </p>

                            <p class="mb-0">
                                <strong>Email Terdaftar</strong><br>
                                {{ $customer->email }}
                            </p>

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>

</div>