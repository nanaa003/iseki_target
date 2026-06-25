@extends('admins.layouts.index')

@section('entrance', 'entrance-bounce')
@section('title', 'Dashboard | Iseki Target')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Dashboard</h1>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <a href="{{ route('admins.produksi.index') }}" class="btn btn-pink btn-lg px-5 produksi-btn">
                    <i class="bi bi-building me-2"></i> Produksi
                </a>
            </div>
        </div>

        <div class="row stagger-onload">
            @foreach ($categoryData as $cat)
            <div class="col-lg-4 col-12 mb-3">
                <button class="btn btn-pink btn-lg w-100 py-4 cat-btn card-presentation"
                    data-target="table-{{ $cat->id }}"
                    style="font-size:1.2rem; font-weight:600;">
                    <i class="bi bi-bar-chart-fill me-2"></i>{{ $cat->name }}
                    <small class="d-block mt-1" style="font-size:0.8rem; opacity:0.9;">
                        Target: <span class="counter" data-count="{{ $cat->target_total }}">{{ number_format($cat->target_total) }}</span> | Actual: <span class="counter" data-count="{{ $cat->actual_total }}">{{ number_format($cat->actual_total) }}</span>
                    </small>
                </button>
            </div>
            @endforeach
        </div>

        @foreach ($categoryData as $cat)
        <div id="table-{{ $cat->id }}" class="cat-table">
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="card-title fw-bold">{{ $cat->name }} Target — {{ date('Y') }}</h5>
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

        @if (count($categoryData) == 0)
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center text-muted py-5">
                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                        Belum ada data kategori. Silakan tambah kategori terlebih dahulu.
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</section>
@endsection

@section('script')
<style>
.cat-table {
    transition: max-height 0.5s ease, opacity 0.4s ease;
    max-height: 0;
    opacity: 0;
    overflow: hidden;
}
.cat-table.active {
    max-height: 2000px;
    opacity: 1;
}
</style>
<script>
document.querySelectorAll('.cat-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var targetId = this.getAttribute('data-target');
        var wasActive = this.classList.contains('active');

        document.querySelectorAll('.cat-table').forEach(function(tbl) {
            tbl.classList.remove('active');
        });
        document.querySelectorAll('.cat-btn').forEach(function(b) {
            b.classList.remove('active');
        });

        if (wasActive) return;

        var table = document.getElementById(targetId);
        if (table) {
            table.classList.add('active');
            table.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
        this.classList.add('active');
    });
});
</script>
@endsection