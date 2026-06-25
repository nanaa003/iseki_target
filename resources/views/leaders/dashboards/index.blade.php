@extends('leaders.layouts.index')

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
                <a href="{{ route('leaders.produksi.index') }}" class="btn btn-pink btn-lg px-5 produksi-btn" data-no-swup>
                    <i class="bi bi-building me-2"></i> PRODUKSI
                </a>
            </div>
        </div>

        <div class="row stagger-auto">
            @foreach ($categoryData as $cat)
            <div class="col-lg-4 col-12 mb-3">
                <button class="btn btn-pink btn-lg w-100 py-4 cat-btn"
                    data-target="table-{{ $cat->id }}"
                    style="font-size:1.2rem; font-weight:600;">
                    <i class="bi bi-bar-chart-fill me-2"></i>{{ $cat->name }}
                    <small class="d-block mt-1" style="font-size:0.8rem; opacity:0.9;">
                        Target: {{ number_format($cat->target_total) }} | Actual: {{ number_format($cat->actual_total) }}
                    </small>
                </button>
            </div>
            @endforeach
        </div>

        @foreach ($categoryData as $cat)
        <div id="table-{{ $cat->id }}" class="cat-table" style="display:none;">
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
                                    <td class="text-center">{{ $t ? number_format($t->Target_Value) : '-' }}</td>
                                    @endforeach
                                </tr>
                                <tr>
                                    <td class="fw-bold">Actual</td>
                                    @foreach ($months as $num => $name)
                                    @php $t = $cat->targets->get($num); @endphp
                                    <td class="text-center">{{ $t ? number_format($t->Actual_Value) : '-' }}</td>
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
                                    <td class="text-center">{{ $im ? number_format($im->Target_Value) : '-' }}</td>
                                    @endforeach
                                </tr>
                                <tr>
                                    <td class="fw-bold">Actual</td>
                                    @foreach ($months as $num => $name)
                                    @php $im = $cat->improvements->get($num); @endphp
                                    <td class="text-center">{{ $im ? number_format($im->Actual_Value) : '-' }}</td>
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
                        Belum ada data.
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</section>
@endsection

@section('script')
<script>
document.querySelectorAll('.cat-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var targetId = this.getAttribute('data-target');
        var tbl = document.getElementById(targetId);
        if (!tbl) return;

        var wasActive = tbl.classList.contains('cat-table-active');

        document.querySelectorAll('.cat-table').forEach(function(t) {
            t.style.display = 'none';
            t.classList.remove('cat-table-active');
        });

        if (!wasActive) {
            tbl.style.display = 'block';
            tbl.classList.add('cat-table-active');
        }
    });
});
</script>
@endsection
