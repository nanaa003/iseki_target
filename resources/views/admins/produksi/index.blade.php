@extends('admins.layouts.index')

@section('entrance', 'entrance-slide')
@section('title', 'Produksi - Divisi | Iseki Target')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Produksi</h1>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <a href="{{ route('admins.dashboard.index') }}" class="btn btn-outline-secondary me-2">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>

        @if (count($divisionData) == 0)
        <div class="card">
            <div class="card-body text-center text-muted py-4">
                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                Belum ada divisi.
            </div>
        </div>
        @else
        <div class="card">
            <div class="card-header p-0">
                <ul class="nav nav-tabs" id="divisiTab">
                    @foreach ($divisionData as $i => $div)
                    <li class="nav-item">
                        <button class="nav-link div-tab-btn {{ $i == 0 ? 'active' : '' }}"
                            data-div-panel="div-panel-{{ $div->id }}">
                            {{ $div->name }}
                        </button>
                    </li>
                    @endforeach
                </ul>
            </div>

            <div class="card-body">
                @foreach ($divisionData as $i => $div)
                <div id="div-panel-{{ $div->id }}"
                    class="div-panel"
                    style="{{ $i == 0 ? '' : 'display:none;' }}">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="mb-0">{{ $div->name }}</h4>
                        <a href="{{ route('admins.produksi.show', $div->id) }}" class="btn btn-pink btn-sm">
                            <i class="bi bi-people me-1"></i> Divisi
                        </a>
                    </div>

                    <div class="row mb-3">
                        @foreach ($div->categories as $cat)
                        @php $slug = Str::slug($cat->name); @endphp
                        <div class="col-lg-4 col-12 mb-3">
                            <button class="btn btn-pink btn-lg w-100 py-4 cat-btn"
                                data-target="cattbl-{{ $div->id }}-{{ $slug }}"
                                data-panel="div-panel-{{ $div->id }}"
                                style="font-size:1.1rem; font-weight:600;">
                                <i class="bi bi-bar-chart-fill me-2"></i>{{ $cat->name }}
                                <small class="d-block mt-1" style="font-size:0.8rem; opacity:0.9;">
                                    Target: {{ number_format($cat->target_total) }} | Actual: {{ number_format($cat->actual_total) }}
                                </small>
                            </button>
                        </div>
                        @endforeach
                    </div>

                    @foreach ($div->categories as $cat)
                    @php $slug = Str::slug($cat->name); @endphp
                    <div id="cattbl-{{ $div->id }}-{{ $slug }}" class="cat-table" style="display:none;">
                        <div class="card mb-3">
                            <div class="card-header">
                                <h5 class="card-title fw-bold">{{ $cat->name }} — {{ date('Y') }}</h5>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped mb-0">
                                        <thead class="table-pink">
                                            <tr>
                                                <th style="width:120px;">Keterangan</th>
                                                @foreach ($months as $num => $name)
                                                <th class="text-center" style="min-width:70px;">{{ $name }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td class="fw-bold">Target</td>
                                                @foreach ($months as $num => $name)
                                                @php $t = $cat->targets->get($num); @endphp
                                                <td class="text-center">{{ $t && $t->Target_Value !== null ? number_format($t->Target_Value) : '-' }}</td>
                                                @endforeach
                                            </tr>
                                            <tr>
                                                <td class="fw-bold">Actual</td>
                                                @foreach ($months as $num => $name)
                                                @php $t = $cat->targets->get($num); @endphp
                                                <td class="text-center">{{ $t && $t->Actual_Value !== null ? number_format($t->Actual_Value) : '-' }}</td>
                                                @endforeach
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title fw-bold">{{ $cat->name }} Improvement — {{ date('Y') }}</h5>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped mb-0">
                                        <thead class="table-pink">
                                            <tr>
                                                <th style="width:120px;">Keterangan</th>
                                                @foreach ($months as $num => $name)
                                                <th class="text-center" style="min-width:70px;">{{ $name }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td class="fw-bold">Target</td>
                                                @foreach ($months as $num => $name)
                                                @php $im = $cat->improvements->get($num); @endphp
                                                <td class="text-center">{{ $im && $im->Target_Value !== null ? number_format($im->Target_Value) : '-' }}</td>
                                                @endforeach
                                            </tr>
                                            <tr>
                                                <td class="fw-bold">Actual</td>
                                                @foreach ($months as $num => $name)
                                                @php $im = $cat->improvements->get($num); @endphp
                                                <td class="text-center">{{ $im && $im->Actual_Value !== null ? number_format($im->Actual_Value) : '-' }}</td>
                                                @endforeach
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach

                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>
@endsection

@section('script')
<script>
document.querySelectorAll('.div-tab-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var panelId = this.getAttribute('data-div-panel');

        document.querySelectorAll('.div-panel').forEach(function(p) {
            p.style.display = 'none';
        });
        document.querySelectorAll('.div-tab-btn').forEach(function(b) {
            b.classList.remove('active');
        });

        var panel = document.getElementById(panelId);
        if (panel) panel.style.display = 'block';
        this.classList.add('active');
    });
});

document.querySelectorAll('.cat-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var targetId = this.getAttribute('data-target');
        var panel = this.closest('.div-panel');
        if (!panel) return;

        var tbl = document.getElementById(targetId);
        if (!tbl) return;

        if (panel.dataset.activeTable === targetId) {
            tbl.style.display = 'none';
            delete panel.dataset.activeTable;
            return;
        }

        panel.querySelectorAll('.cat-table').forEach(function(t) {
            t.style.display = 'none';
        });
        tbl.style.display = 'block';
        panel.dataset.activeTable = targetId;
        tbl.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
});
</script>
@endsection