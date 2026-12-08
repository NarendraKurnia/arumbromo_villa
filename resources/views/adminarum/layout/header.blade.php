```blade
<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">

    <!-- Left Navbar Links -->
    <ul class="navbar-nav">

        <!-- Toggle Sidebar -->
        <li class="nav-item">
            <a class="nav-link"
               data-widget="pushmenu"
               href="#"
               role="button">
                <i class="fas fa-bars"></i>
            </a>
        </li>

        <!-- Dashboard -->
        <li class="nav-item d-none d-sm-inline-block">
            <a href="{{ route('adminarum.dashboard') }}"
               class="nav-link">
                Dashboard
            </a>
        </li>

        <!-- Website Utama -->
        <li class="nav-item d-none d-sm-inline-block">
            <a href="{{ route('home') }}"
               target="_blank"
               class="nav-link">
                <i class="fas fa-external-link-alt mr-1"></i>
                Lihat Website
            </a>
        </li>

    </ul>


    <!-- Right Navbar Links -->
    <ul class="navbar-nav ml-auto">

        <!-- Fullscreen -->
        <li class="nav-item">
            <a class="nav-link"
               data-widget="fullscreen"
               href="#"
               role="button">
                <i class="fas fa-expand-arrows-alt"></i>
            </a>
        </li>


        <!-- Administrator Profile Dropdown -->
        <li class="nav-item dropdown">

            <a class="nav-link"
               data-toggle="dropdown"
               href="#">

                <i class="fas fa-user-circle mr-1"></i>

                <span>
                    {{ session('nama_admin', 'Administrator') }}
                </span>

                <i class="fas fa-angle-down ml-1"></i>

            </a>


            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">

                <!-- Header -->
                <span class="dropdown-item dropdown-header">
                    Informasi Administrator
                </span>

                <div class="dropdown-divider"></div>


                <!-- Nama Administrator -->
                <div class="dropdown-item">
                    <i class="fas fa-user mr-2"></i>

                    {{ session('nama_admin', 'Administrator') }}
                </div>

                <!-- Username -->
                <div class="dropdown-item">
                    <i class="fas fa-at mr-2"></i>

                    {{ session('username_admin', '-') }}
                </div>

                <!-- Email -->
                <div class="dropdown-item">
                    <i class="fas fa-envelope mr-2"></i>

                    {{ session('email_admin', '-') }}
                </div>

                <!-- Role -->
                <div class="dropdown-item">
                    <i class="fas fa-user-shield mr-2"></i>

                    <span class="badge
                        {{ session('role_admin') === 'owner' ? 'badge-success' : 'badge-info' }}">

                        {{ strtoupper(session('role_admin', 'staff')) }}

                    </span>
                </div>


                <div class="dropdown-divider"></div>


                <!-- Dashboard -->
                <a href="{{ route('adminarum.dashboard') }}"
                   class="dropdown-item">

                    <i class="fas fa-tachometer-alt mr-2"></i>
                    Dashboard

                </a>


                <div class="dropdown-divider"></div>


                <!-- Logout -->
                <form action="{{ route('adminarum.logout') }}"
                      method="POST"
                      class="m-0">

                    @csrf

                    <button type="submit"
                            class="dropdown-item text-danger">

                        <i class="fas fa-sign-out-alt mr-2"></i>
                        Logout

                    </button>

                </form>

            </div>

        </li>

    </ul>

</nav>
<!-- /.navbar -->
```