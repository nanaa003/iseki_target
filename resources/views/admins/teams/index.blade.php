@extends('admins.layouts.index')

@section('entrance', 'entrance-dropIn')
@section('title', 'Team | Iseki Target')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Team</h1>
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
                <h3 class="card-title">Daftar Team</h3>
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
                                <th>Nama Team</th>
                                <th>Divisi</th>
                                <th style="width:160px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($teams as $t)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $t->Name_Team }}</td>
                                <td>{{ $t->division->Name_Division ?? '-' }}</td>
                                <td>
                                    <button class="btn btn-warning btn-sm"
                                            onclick="openModal('modalEdit-{{ $t->Id_Team }}')">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form method="POST" style="display:inline"
                                          onsubmit="return confirm('Hapus team {{ $t->Name_Team }}?')"
                                          action="{{ route('admins.teams.destroy', $t->Id_Team) }}">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">Belum ada data</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Modal Tambah --}}
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('admins.teams.store') }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Team</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Team</label>
                        <input type="text" name="Name_Team" class="form-control" required maxlength="100">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Divisi</label>
                        <select name="Id_Division" class="form-select" required>
                            <option value="">— Pilih Divisi —</option>
                            @foreach ($divisions as $div)
                                <option value="{{ $div->Id_Division }}">{{ $div->Name_Division }}</option>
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

{{-- Modal Edit --}}
@foreach ($teams as $t)
<div class="modal fade" id="modalEdit-{{ $t->Id_Team }}" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('admins.teams.update', $t->Id_Team) }}">
            @csrf @method('PUT')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Team</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Team</label>
                        <input type="text" name="Name_Team" class="form-control"
                               value="{{ $t->Name_Team }}" required maxlength="100">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Divisi</label>
                        <select name="Id_Division" class="form-select" required>
                            @foreach ($divisions as $div)
                                <option value="{{ $div->Id_Division }}"
                                    {{ $t->Id_Division == $div->Id_Division ? 'selected' : '' }}>
                                    {{ $div->Name_Division }}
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
