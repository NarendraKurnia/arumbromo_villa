<div class="login-box">

    <div class="login-logo">
        <a href="{{ url('/') }}">
            <b>Login</b> Admin
        </a>
    </div>

    <div class="card">
        <div class="card-body login-card-body">

            <p class="login-box-msg">
                Masukkan username dan password administrator.
            </p>

            {{-- Pesan berhasil --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert">
                        &times;
                    </button>
                    {{ session('success') }}
                </div>
            @endif

            {{-- Pesan kesalahan login --}}
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert">
                        &times;
                    </button>
                    {{ session('error') }}
                </div>
            @endif

            {{-- Pesan validasi --}}
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0 pl-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('adminarum.login.proses') }}"
                  method="POST">

                @csrf

                {{-- Username --}}
                <div class="input-group mb-3">

                    <input type="text"
                           name="username"
                           class="form-control"
                           placeholder="Username"
                           value="{{ old('username') }}"
                           autocomplete="username"
                           required
                           autofocus>

                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-user"></span>
                        </div>
                    </div>

                </div>

                {{-- Password --}}
                <div class="input-group mb-3">

                    <input type="password"
                           name="password"
                           id="passwordInput"
                           class="form-control"
                           placeholder="Password"
                           autocomplete="current-password"
                           required>

                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock"></span>
                        </div>
                    </div>

                    <div class="input-group-append">
                        <div class="input-group-text"
                             id="togglePassword"
                             style="cursor: pointer;">
                            <span class="fas fa-eye"></span>
                        </div>
                    </div>

                </div>

                {{-- Tombol Login --}}
                <div class="row">

                    <div class="col-12">
                        <button type="submit"
                                class="btn btn-primary btn-block">
                            <i class="fas fa-sign-in-alt mr-1"></i>
                            Sign In
                        </button>
                    </div>

                </div>

            </form>

            <hr>

            <p class="mb-1 text-center">
                <a href="{{ url('/') }}">
                    Beranda
                </a>
            </p>

        </div>
    </div>

</div>

{{-- Script tampil/sembunyikan password --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('passwordInput');

        togglePassword.addEventListener('click', function () {

            if (passwordInput.type === 'password') {

                passwordInput.type = 'text';

                this.innerHTML = '<span class="fas fa-eye-slash"></span>';

            } else {

                passwordInput.type = 'password';

                this.innerHTML = '<span class="fas fa-eye"></span>';

            }

        });

    });
</script>
