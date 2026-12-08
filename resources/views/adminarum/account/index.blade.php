<div class="card">
    <div class="card-header">
        <h3 class="card-title">Data Administrator</h3>

        <div class="card-tools">
            <a href="{{ route('adminarum.accounts.create') }}"
               class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Administrator
            </a>
        </div>
    </div>

    <div class="card-body table-responsive">

        <table class="table table-bordered table-striped">
            <thead>
                <tr class="text-center">
                    <th width="5%">No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Tanggal Update</th>
                    <th width="15%">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($admin as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $item->nama_admin }}</td>
                        <td>{{ $item->email }}</td>
                        <td>{{ $item->username }}</td>

                        <td class="text-center">
                            @if ($item->role == 'owner')
                                <span class="badge badge-success">Owner</span>
                            @else
                                <span class="badge badge-info">Staff</span>
                            @endif
                        </td>

                        <td>
                            {{ $item->tanggal_update }}
                        </td>

                        <td class="text-center">
                            <a href="{{ route('adminarum.accounts.edit', $item->id_admin) }}"
                               class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>

                            <form action="{{ route('adminarum.accounts.destroy', $item->id_admin) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus administrator ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">
                            Belum ada data administrator.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>