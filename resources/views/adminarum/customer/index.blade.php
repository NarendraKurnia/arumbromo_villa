<div class="content-wrapper">

    <!-- Content Header -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Data Customer</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="{{ route('adminarum.dashboard') }}">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active">Customer</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="content">
        <div class="container-fluid">

            <!-- Alert -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle mr-2"></i>
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert">
                        <span>&times;</span>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert">
                        <span>&times;</span>
                    </button>
                </div>
            @endif

            <!-- Statistik Customer -->
            <div class="row">

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>{{ $total_customer }}</h3>
                            <p>Total Customer</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>{{ $customer_active }}</h3>
                            <p>Customer Aktif</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-user-check"></i>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3>{{ $customer_inactive }}</h3>
                            <p>Customer Tidak Aktif</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-user-clock"></i>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h3>{{ $customer_banned }}</h3>
                            <p>Customer Diblokir</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-user-slash"></i>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Tabel Customer -->
            <div class="card">

                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-users mr-2"></i>
                        Daftar Akun Customer
                    </h3>
                </div>

                <div class="card-body">

                    <!-- Pencarian dan Filter -->
                    <form action="{{ route('adminarum.customers.index') }}"
                          method="GET"
                          class="mb-3">

                        <div class="row">

                            <div class="col-md-5 mb-2">
                                <div class="input-group">
                                    <input type="text"
                                           name="search"
                                           class="form-control"
                                           placeholder="Cari nama, email, atau telepon..."
                                           value="{{ request('search') }}">

                                    <div class="input-group-append">
                                        <button class="btn btn-primary" type="submit">
                                            <i class="fas fa-search"></i> Cari
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3 mb-2">
                                <select name="status" class="form-control">
                                    <option value="">Semua Status</option>
                                    <option value="active"
                                        {{ request('status') == 'active' ? 'selected' : '' }}>
                                        Aktif
                                    </option>
                                    <option value="inactive"
                                        {{ request('status') == 'inactive' ? 'selected' : '' }}>
                                        Tidak Aktif
                                    </option>
                                    <option value="banned"
                                        {{ request('status') == 'banned' ? 'selected' : '' }}>
                                        Diblokir
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-2 mb-2">
                                <button type="submit" class="btn btn-primary btn-block">
                                    <i class="fas fa-filter"></i> Filter
                                </button>
                            </div>

                            <div class="col-md-2 mb-2">
                                <a href="{{ route('adminarum.customers.index') }}"
                                   class="btn btn-secondary btn-block">
                                    <i class="fas fa-sync-alt"></i> Reset
                                </a>
                            </div>

                        </div>
                    </form>

                    <!-- Tabel -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Nama Customer</th>
                                    <th>Email</th>
                                    <th>Nomor Telepon</th>
                                    <th width="12%">Status</th>
                                    <th width="15%">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($customers as $customer)
                                    <tr>
                                        <td>
                                            {{ $customers->firstItem() + $loop->index }}
                                        </td>

                                        <td>
                                            <strong>{{ $customer->name }}</strong>
                                        </td>

                                        <td>{{ $customer->email }}</td>

                                        <td>{{ $customer->phone ?: '-' }}</td>

                                        <td>
                                            @if($customer->status == 'active')
                                                <span class="badge badge-success">
                                                    Aktif
                                                </span>
                                            @elseif($customer->status == 'inactive')
                                                <span class="badge badge-warning">
                                                    Tidak Aktif
                                                </span>
                                            @else
                                                <span class="badge badge-danger">
                                                    Diblokir
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            <a href="{{ route('adminarum.customers.edit', $customer->id) }}"
                                               class="btn btn-warning btn-sm"
                                               title="Edit Customer">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <form action="{{ route('adminarum.customers.destroy', $customer->id) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun customer ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-danger btn-sm"
                                                        title="Hapus Customer">
                                                    <i class="fas fa-trash"></i>
                                                </button>

                                            </form>
                                        </td>
                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <i class="fas fa-users fa-2x text-muted mb-2"></i>
                                            <p class="mb-0">
                                                Data customer tidak ditemukan.
                                            </p>
                                        </td>
                                    </tr>
                                @endforelse

                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-3">
                        {{ $customers->links() }}
                    </div>

                </div>
            </div>

        </div>
    </section>

</div>