@extends('leaders.layouts.index')

@section('entrance', 'entrance-zoom')
@section('title', 'Tambah Temuan | Iseki Target')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Tambah Temuan</h1>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <form method="POST" action="{{ route('leaders.temuans.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Data Temuan</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Temuan <span class="text-danger">*</span></label>
                            <input type="date" name="Date_Temuan" class="form-control"
                                   value="{{ old('Date_Temuan', date('Y-m-d')) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select name="Id_Category" class="form-select" required>
                                <option value="">— Pilih Kategori —</option>
                                @foreach ($categories as $c)
                                <option value="{{ $c->Id_Category }}"
                                    {{ old('Id_Category') == $c->Id_Category ? 'selected' : '' }}>
                                    {{ $c->Name_Category }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi Temuan <span class="text-danger">*</span></label>
                        <textarea name="Desc_Temuan" class="form-control" rows="3" maxlength="1000"
                                  required>{{ old('Desc_Temuan') }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">NIK Penemu</label>
                            <input type="text" name="NIK_Penemu" class="form-control"
                                   value="{{ old('NIK_Penemu') }}" maxlength="50"
                                   placeholder="Kosongkan jika tidak diketahui">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Foto Temuan 1</label>
                            <input type="file" name="Photo_Temuan_1" class="form-control"
                                   accept="image/jpeg,image/png">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Foto Temuan 2</label>
                            <input type="file" name="Photo_Temuan_2" class="form-control"
                                   accept="image/jpeg,image/png">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Data Improvement</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Improvement</label>
                            <input type="date" name="Date_Improvement" class="form-control"
                                   value="{{ old('Date_Improvement') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">NIK PIC Proses</label>
                            <input type="text" name="NIK_PIC_Proses" class="form-control"
                                   value="{{ old('NIK_PIC_Proses') }}" maxlength="50"
                                   placeholder="Kosongkan jika belum ada">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi Improvement</label>
                        <textarea name="Desc_Improvement" class="form-control" rows="3"
                                  maxlength="1000">{{ old('Desc_Improvement') }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Foto Improvement 1</label>
                            <input type="file" name="Photo_Improvement_1" class="form-control"
                                   accept="image/jpeg,image/png">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Foto Improvement 2</label>
                            <input type="file" name="Photo_Improvement_2" class="form-control"
                                   accept="image/jpeg,image/png">
                        </div>
                    </div>
                </div>
                <div class="card-footer text-end">
                    <a href="{{ route('leaders.temuans.index') }}" class="btn btn-secondary" data-no-swup>
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-pink btn-lg px-4">
                        <i class="bi bi-save me-1"></i> Simpan Temuan
                    </button>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection