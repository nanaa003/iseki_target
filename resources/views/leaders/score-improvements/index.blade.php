@extends('leaders.layouts.index')

@section('entrance', 'entrance-elastic')
@section('title', 'Score Improvement | Iseki Target')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Score Improvement — 2026</h1>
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
            <div class="card-header p-0">
                <ul class="nav nav-tabs" id="kategoriTab" role="tablist">
                    @foreach ($categoryData as $i => $cat)
                    <li class="nav-item" role="presentation">
                        <button class="nav-link {{ $i == 0 ? 'active' : '' }}"
                                id="kat-tab-{{ $cat->id }}"
                                data-bs-toggle="tab"
                                data-bs-target="#kat-panel-{{ $cat->id }}"
                                type="button"
                                role="tab">{{ $cat->name }}</button>
                    </li>
                    @endforeach
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content" id="kategoriTabContent">
                    @foreach ($categoryData as $i => $cat)
                    <div class="tab-pane fade @if($i==0) show active @endif tab-zoom"
                         id="kat-panel-{{ $cat->id }}" role="tabpanel">
                        <form method="POST" action="{{ route('leaders.score-improvements.store') }}">
                            @csrf
                            <input type="hidden" name="category_id" value="{{ $cat->id }}">

                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead class="table-pink">
                                        <tr style="background:#ee5e91;color:#fff;">
                                            <th style="width:120px;">Bulan</th>
                                            <th>Target</th>
                                            <th>Actual</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($months as $num => $name)
                                        @php
                                            $im = $cat->improvements->get($num);
                                        @endphp
                                        <tr>
                                            <td class="align-middle fw-bold">{{ $name }}</td>
                                            <td>
                                                <input type="number" step="0.01" class="form-control"
                                                       name="months[{{ $num }}][target]"
                                                       value="{{ $im->Target_Value ?? '' }}"
                                                       placeholder="Nilai Target">
                                            </td>
                                            <td>
                                                <input type="number" step="0.01" class="form-control"
                                                       name="months[{{ $num }}][actual]"
                                                       value="{{ $im->Actual_Value ?? '' }}"
                                                       placeholder="Nilai Actual">
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="text-end mt-3">
                                <button type="submit" class="btn btn-pink btn-lg px-4">
                                    <i class="bi bi-save me-1"></i> Simpan Improvement
                                </button>
                            </div>
                        </form>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('script')
<script>
    document.querySelectorAll('[data-bs-toggle="tab"]').forEach(function(btn) {
        btn.addEventListener('shown.bs.tab', function(e) {
            var target = document.querySelector(e.target.getAttribute('data-bs-target'));
            if (target) {
                target.classList.add('tab-zoom');
            }
        });
    });
</script>
@endsection