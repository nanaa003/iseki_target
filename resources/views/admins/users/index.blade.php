@extends('admins.layouts.index')

@section('entrance', 'entrance-floatUp')
@section('title', 'Data User | Iseki Target')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Data User</h1>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Daftar User</h3>
                <div class="card-tools">
                    <button class="btn btn-pink btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                        <i class="bi bi-plus-lg"></i> Tambah
                    </button>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Username</th>
                                <th>Nama</th>
                                <th>Tipe</th>
                                <th>Team</th>
                                <th style="width:120px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $u)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $u->Username_User }}</td>
                                <td>{{ $u->Name_User }}</td>
                                <td>{{ $u->typeUser->Nme_Type_User ?? '-' }}</td>
                                <td>{{ $u->team->Name_Team ?? '-' }}</td>
                                <td>
                                    <button class="btn btn-warning btn-sm"
                                            onclick="openModal('modalEdit-{{ $u->Id_User }}')">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form method="POST" style="display:inline"
                                          onsubmit="return confirm('Hapus user {{ $u->Name_User }}?')"
                                          action="{{ route('admins.users.destroy', $u->Id_User) }}">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">Belum ada data</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('admins.users.store') }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="Username_User" class="form-control" required maxlength="55">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="Name_User" class="form-control" required maxlength="55">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="text" name="Password_User" class="form-control" required maxlength="55">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tipe</label>
                        <select name="Id_Type_User" class="form-select" required>
                            <option value="">— Pilih Tipe —</option>
                            @foreach ($typeUsers as $t)
                                <option value="{{ $t->Id_Type_User }}">{{ $t->Nme_Type_User }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Team <small class="text-muted">(opsional)</small></label>
                        <select name="Id_Team" class="form-select">
                            <option value="">— Tidak Ada —</option>
                            @foreach ($teams as $tm)
                                <option value="{{ $tm->Id_Team }}">{{ $tm->Name_Team }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-pink">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

@foreach ($users as $u)
<div class="modal fade" id="modalEdit-{{ $u->Id_User }}" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('admins.users.update', $u->Id_User) }}">
            @csrf @method('PUT')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="Username_User" class="form-control"
                               value="{{ $u->Username_User }}" required maxlength="55">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="Name_User" class="form-control"
                               value="{{ $u->Name_User }}" required maxlength="55">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password <small class="text-muted">(kosongkan jika tidak diubah)</small></label>
                        <input type="text" name="Password_User" class="form-control" maxlength="55">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tipe</label>
                        <select name="Id_Type_User" class="form-select" required>
                            @foreach ($typeUsers as $t)
                                <option value="{{ $t->Id_Type_User }}"
                                    {{ $u->Id_Type_User == $t->Id_Type_User ? 'selected' : '' }}>
                                    {{ $t->Nme_Type_User }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Team <small class="text-muted">(opsional)</small></label>
                        <select name="Id_Team" class="form-select">
                            <option value="">— Tidak Ada —</option>
                            @foreach ($teams as $tm)
                                <option value="{{ $tm->Id_Team }}"
                                    {{ $u->Id_Team == $tm->Id_Team ? 'selected' : '' }}>
                                    {{ $tm->Name_Team }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-pink">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endforeach
@endsection
