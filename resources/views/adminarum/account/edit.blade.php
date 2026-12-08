<div class="card card-warning">
    <div class="card-header">
        <h3 class="card-title">Form Edit Administrator</h3>
    </div>

    <form action="{{ route('adminarum.accounts.update', $admin->id_admin) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="card-body">

            <div class="form-group">
                <label>Nama Administrator</label>
                <input type="text"
                       name="nama_admin"
                       class="form-control"
                       value="{{ old('nama_admin', $admin->nama_admin) }}"
                       required>
                @error('nama_admin')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email"
                       name="email"
                       class="form-control"
                       value="{{ old('email', $admin->email) }}"
                       required>
                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Username</label>
                <input type="text"
                       name="username"
                       class="form-control"
                       value="{{ old('username', $admin->username) }}"
                       required>
                @error('username')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Password Baru</label>
                <input type="password"
                       name="password"
                       class="form-control"
                       placeholder="Kosongkan jika tidak ingin mengubah password">
                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Konfirmasi Password Baru</label>
                <input type="password"
                       name="password_confirmation"
                       class="form-control">
            </div>

            <div class="form-group">
                <label>Role Administrator</label>
                <select name="role" class="form-control" required>
                    <option value="owner" {{ old('role', $admin->role) == 'owner' ? 'selected' : '' }}>Owner</option>
                    <option value="staff" {{ old('role', $admin->role) == 'staff' ? 'selected' : '' }}>Staff</option>
                </select>
            </div>

        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-warning">
                <i class="fas fa-save"></i> Update
            </button>

            <a href="{{ route('adminarum.accounts.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>
        </div>

    </form>
</div>