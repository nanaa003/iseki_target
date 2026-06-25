<?php $__env->startSection('entrance', 'entrance-zoom'); ?>
<?php $__env->startSection('title', "{$division->Name_Division} - Tim | Iseki Target"); ?>

<?php $__env->startSection('content'); ?>
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0"><?php echo e($division->Name_Division); ?></h1>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <a href="<?php echo e(route('admins.produksi.index')); ?>" class="btn btn-outline-secondary me-2">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-header p-0">
                <ul class="nav nav-tabs" id="teamTab" role="tablist">
                    <?php $__currentLoopData = $teamData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $tm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link <?php echo e($i == 0 ? 'active' : ''); ?>"
                                id="team-tab-<?php echo e($tm->id); ?>"
                                data-bs-toggle="tab"
                                data-bs-target="#team-panel-<?php echo e($tm->id); ?>"
                                type="button"
                                role="tab">
                            <?php echo e($tm->name); ?>

                        </button>
                    </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
            <div class="card-body">
                <?php if(count($teamData) == 0): ?>
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                        Belum ada tim di divisi ini.
                    </div>
                <?php else: ?>
                <div class="tab-content" id="teamTabContent">
                    <?php $__currentLoopData = $teamData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $tm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="tab-pane fade <?php echo e($i == 0 ? 'show active' : ''); ?>"
                         id="team-panel-<?php echo e($tm->id); ?>"
                         role="tabpanel">
                        <h4 class="mb-3"><?php echo e($tm->name); ?></h4>

                        <div class="row mb-3 stagger-auto" data-stagger="fade">
                            <?php $__currentLoopData = $tm->categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $slug = Str::slug($cat->name); ?>
                            <div class="col-lg-4 col-12 mb-3">
                                <button class="btn btn-pink btn-lg w-100 py-4 cat-btn"
                                    data-target="table-<?php echo e($tm->id); ?>-<?php echo e($slug); ?>"
                                    style="font-size:1.1rem; font-weight:600;">
                                    <i class="bi bi-bar-chart-fill me-2"></i><?php echo e($cat->name); ?>

                                    <small class="d-block mt-1" style="font-size:0.8rem; opacity:0.9;">
                                        Target: <?php echo e(number_format($cat->target_total)); ?> | Actual: <?php echo e(number_format($cat->actual_total)); ?>

                                    </small>
                                </button>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>

                        <?php $__currentLoopData = $tm->categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $slug = Str::slug($cat->name); ?>
                        <div id="table-<?php echo e($tm->id); ?>-<?php echo e($slug); ?>" class="cat-table" style="display:none;">
                            <div class="card mb-3">
                                <div class="card-header"><h5 class="card-title fw-bold"><?php echo e($cat->name); ?> — <?php echo e(date('Y')); ?></h5></div>
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped mb-0">
                                            <thead class="table-pink">
                                                <tr>
                                                    <th style="width:120px;">Keterangan</th>
                                                    <?php $__currentLoopData = $months; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $num => $name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <th class="text-center" style="min-width:70px;"><?php echo e($name); ?></th>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="fw-bold">Target</td>
                                                    <?php $__currentLoopData = $months; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $num => $name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <?php $t = $cat->targets->get($num); ?>
                                                    <td class="text-center"><?php echo e($t && $t->Target_Value !== null ? number_format($t->Target_Value) : '-'); ?></td>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Actual</td>
                                                    <?php $__currentLoopData = $months; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $num => $name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <?php $t = $cat->targets->get($num); ?>
                                                    <td class="text-center"><?php echo e($t && $t->Actual_Value !== null ? number_format($t->Actual_Value) : '-'); ?></td>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-header"><h5 class="card-title fw-bold"><?php echo e($cat->name); ?> Improvement — <?php echo e(date('Y')); ?></h5></div>
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped mb-0">
                                            <thead class="table-pink">
                                                <tr>
                                                    <th style="width:120px;">Keterangan</th>
                                                    <?php $__currentLoopData = $months; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $num => $name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <th class="text-center" style="min-width:70px;"><?php echo e($name); ?></th>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="fw-bold">Target</td>
                                                    <?php $__currentLoopData = $months; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $num => $name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <?php $im = $cat->improvements->get($num); ?>
                                                    <td class="text-center"><?php echo e($im && $im->Target_Value !== null ? number_format($im->Target_Value) : '-'); ?></td>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Actual</td>
                                                    <?php $__currentLoopData = $months; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $num => $name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <?php $im = $cat->improvements->get($num); ?>
                                                    <td class="text-center"><?php echo e($im && $im->Actual_Value !== null ? number_format($im->Actual_Value) : '-'); ?></td>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        <div class="card">
                            <div class="card-header d-flex flex-wrap align-items-center gap-2">
                                <h5 class="card-title me-3">Temuan</h5>
                                <div class="d-flex flex-wrap align-items-center gap-2 ms-auto">
                                    <input type="date" class="form-control form-control-sm temuan-filter-date" style="max-width:150px;" title="Filter tanggal">
                                    <select class="form-select form-select-sm temuan-filter-month" style="max-width:120px;">
                                        <option value="">Semua Bulan</option>
                                        <?php $__currentLoopData = $months; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $num => $name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($num); ?>"><?php echo e($name); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <select class="form-select form-select-sm temuan-filter-category" style="max-width:140px;">
                                        <option value="">Semua Kategori</option>
                                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($c->Id_Category); ?>"><?php echo e($c->Name_Category); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <button class="btn btn-sm btn-outline-secondary temuan-filter-clear"><i class="bi bi-x-lg"></i></button>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped mb-0">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Tanggal</th>
                                                <th>Judul Temuan</th>
                                                <th>Kategori</th>
                                                <th>NIK Penemu</th>
                                                <th>PIC Proses</th>
                                                <th>Improvement</th>
                                                <th>Status</th>
                                                <th>Foto</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $__empty_1 = true; $__currentLoopData = $tm->temuans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                            <tr class="temuan-row" style="cursor:pointer;"
                                                data-date="<?php echo e($t->Date_Temuan ? date('Y-m-d', strtotime($t->Date_Temuan)) : ''); ?>"
                                                data-month="<?php echo e($t->Date_Temuan ? date('n', strtotime($t->Date_Temuan)) : ''); ?>"
                                                data-category="<?php echo e($t->Id_Category ?? ''); ?>"
                                                data-detail="<?php echo e($t->Desc_Temuan); ?>"
                                                data-tgl="<?php echo e($t->Date_Temuan ? date('d/m/Y', strtotime($t->Date_Temuan)) : '-'); ?>"
                                                data-kategori="<?php echo e($t->category->Name_Category ?? '-'); ?>"
                                                data-nik="<?php echo e($t->NIK_Penemu ?? '-'); ?>"
                                                data-pic="<?php echo e($t->NIK_PIC_Proses ?? '-'); ?>"
                                                data-improvement="<?php echo e($t->Desc_Improvement ?? '-'); ?>"
                                                data-status="<?php echo e($t->Status); ?>"
                                                data-foto="<?php echo e($t->Path_Photo_Temuan_1 ? asset('uploads/' . $t->Path_Photo_Temuan_1) : ''); ?>"
                                                data-foto-update="<?php echo e($t->Path_Photo_Improvement_1 ? asset('uploads/' . $t->Path_Photo_Improvement_1) : ''); ?>"
                                                data-desc-update="<?php echo e($t->Desc_Improvement ?? '-'); ?>"
                                                data-cat-name="<?php echo e($t->category->Name_Category ?? '-'); ?>"
                                                <td><?php echo e($loop->iteration); ?></td>
                                                <td><?php echo e($t->Date_Temuan ? date('d/m/Y', strtotime($t->Date_Temuan)) : '-'); ?></td>
                                                <td><?php echo e($t->Desc_Temuan ?? '-'); ?></td>
                                                <td><?php echo e($t->category->Name_Category ?? '-'); ?></td>
                                                <td><?php echo e($t->NIK_Penemu ?? '-'); ?></td>
                                                <td><?php echo e($t->NIK_PIC_Proses ?? '-'); ?></td>
                                                <td><?php echo e(Str::limit($t->Desc_Improvement ?? '-', 50)); ?></td>
                                                <td>
                                                    <span class="badge <?php echo e($t->Status == 'closed' ? 'bg-success' : 'bg-warning'); ?>">
                                                        <?php echo e($t->Status); ?>

                                                    </span>
                                                </td>
                                                <td>
                                                    <?php if($t->Path_Photo_Temuan_1): ?>
                                                        <img src="<?php echo e(asset('uploads/' . $t->Path_Photo_Temuan_1)); ?>" style="max-height:50px; cursor:pointer;" class="img-thumbnail foto-preview-trigger" data-foto="<?php echo e(asset('uploads/' . $t->Path_Photo_Temuan_1)); ?>" data-title="<?php echo e($t->Desc_Temuan ?? 'Foto Temuan'); ?>">
                                                    <?php else: ?>
                                                        <span class="text-muted">—</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                            <tr>
                                                <td colspan="9" class="text-center text-muted">Belum ada temuan</td>
                                            </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Foto Preview Modal -->
<div class="modal fade" id="fotoPreviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Preview Foto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-0">
                <img id="fotoPreviewImg" src="" class="img-fluid w-100" style="max-height:80vh; object-fit:contain;">
            </div>
        </div>
    </div>
</div>

<!-- Temuan Detail Modal — Read-only Large View -->
<div class="modal fade" id="temuanDetailModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl" style="width: 100vw; max-width: none; height: 100%; margin-left: 10px; margin-right: 10px;">
        <div class="modal-content">
            <div class="modal-header px-5 d-flex justify-content-between align-items-center" style="background:linear-gradient(135deg,#fcb6c9,#ee5e91);">
                <h5 class="modal-title fw-bold text-white">Detail Temuan <span id="td-nomor" class="badge ms-2 fs-5" style="background:rgba(255,255,255,0.3);color:#fff;"></span></h5>
                <div>
                    <button type="button" class="btn btn-sm me-2" id="prevTemuan" style="background:rgba(255,255,255,0.25);color:#fff;border:1px solid rgba(255,255,255,0.4);">&laquo; Prev</button>
                    <button type="button" class="btn btn-sm me-5" id="nextTemuan" style="background:rgba(255,255,255,0.25);color:#fff;border:1px solid rgba(255,255,255,0.4);">Next &raquo;</button>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
            </div>
            <div class="modal-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold fs-5 mb-1" style="color:#ee5e91;">Penemu</label>
                        <p class="fw-bold fs-4 mb-0" id="td-nik" style="color:#d81b60;">-</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold fs-5 mb-1" style="color:#ee5e91;">PIC Proses</label>
                        <p class="fw-bold fs-4 mb-0" id="td-pic" style="color:#d81b60;">-</p>
                        <div class="mt-2">
                            <span class="badge fs-6 px-3 py-2" id="td-status">-</span>
                        </div>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold fs-5 mb-1" style="color:#ee5e91;">Kategori</label>
                        <p class="fw-semibold fs-5 mb-0" id="td-kategori" style="color:#555;">-</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold fs-5 mb-1" style="color:#ee5e91;">Tanggal</label>
                        <p class="fw-semibold fs-5 mb-0" id="td-tgl" style="color:#555;">-</p>
                    </div>
                </div>
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold fs-5 mb-1" style="color:#ee5e91;">Foto Temuan</label><br>
                        <img id="td-foto" src="" alt="Foto Temuan" class="img-fluid rounded border" style="max-height:500px;display:none;">
                        <span id="td-foto-empty" class="text-muted fs-5" style="display:none;">Tidak ada foto</span>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold fs-5 mb-1" style="color:#ee5e91;">Foto Perbaikan</label><br>
                        <img id="td-foto-update" src="" alt="Foto Perbaikan" class="img-fluid rounded border" style="max-height:500px;display:none;">
                        <span id="td-foto-update-empty" class="text-muted fs-5">Tidak ada foto</span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold fs-5 mb-1" style="color:#ee5e91;">Deskripsi Temuan</label>
                        <p id="td-judul" class="border p-3 rounded bg-light fs-5" style="min-height:80px;border-color:#fcb6c9 !important;"></p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold fs-5 mb-1" style="color:#ee5e91;">Hasil Perbaikan</label>
                        <p id="td-improvement" class="border p-3 rounded bg-light fs-5" style="min-height:80px;white-space:pre-wrap;border-color:#fcb6c9 !important;"></p>
                    </div>
                </div>
            </div>
            <div class="modal-footer" style="background:#fce4ec;">
                <button type="button" class="btn" data-bs-dismiss="modal" style="background:var(--theme-gradient);color:#fff;border:none;">Tutup</button>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<style>
.temuan-row:hover { background: rgba(238, 94, 145, 0.08) !important; }
.temuan-row td:first-child { position:relative; }
.temuan-row td:first-child::before {
    content:'\F31E'; font-family:'bootstrap-icons';
    position:absolute; left:4px; top:50%; transform:translateY(-50%);
    font-size:0.65rem; opacity:0; transition:opacity 0.2s;
    color:#ee5e91;
}
.temuan-row:hover td:first-child::before { opacity:1; }

#temuanDetailModal .modal-body { font-size:1.25rem; }
#temuanDetailModal .modal-title { font-size:1.6rem; }
#temuanDetailModal .form-label { font-size:1.35rem !important; }
#temuanDetailModal p, #temuanDetailModal span { font-size:1.3rem; }
#temuanDetailModal .modal-content { border:none; border-radius:16px; }
#temuanDetailModal .badge.bg-success { background:#81c784 !important; }
#temuanDetailModal .badge.bg-warning { background:#ffe082 !important; color:#555 !important; }
#temuanDetailModal .badge.bg-secondary { background:var(--theme-gradient) !important; }
</style>
<script>
document.addEventListener('click', function(e) {
    var trigger = e.target.closest('.foto-preview-trigger');
    if (trigger) {
        document.getElementById('fotoPreviewImg').src = trigger.getAttribute('data-foto');
        document.querySelector('#fotoPreviewModal .modal-title').textContent = trigger.getAttribute('data-title') || 'Preview Foto';
        bootstrap.Modal.getOrCreateInstance(document.getElementById('fotoPreviewModal')).show();
        return;
    }

    var row = e.target.closest('.temuan-row');
    if (row && !e.target.closest('.foto-preview-trigger')) {
        var rows = Array.from(document.querySelectorAll('.temuan-row'));
        var idx = rows.indexOf(row);
        window._tdIdx = idx;
        window._tdRows = rows;
        openTemuanDetail(idx);
    }
});

var _tdRows = [];
var _tdIdx = -1;

function openTemuanDetail(idx) {
    var rows = _tdRows.length ? _tdRows : Array.from(document.querySelectorAll('.temuan-row'));
    _tdRows = rows;
    if (idx < 0 || idx >= rows.length) return;
    _tdIdx = idx;
    var row = rows[idx];

    document.getElementById('td-nomor').textContent = '#' + (idx + 1);
    document.getElementById('td-nik').textContent = row.getAttribute('data-nik') || '-';
    document.getElementById('td-pic').textContent = row.getAttribute('data-pic') || '-';
    document.getElementById('td-kategori').textContent = row.getAttribute('data-kategori') || '-';
    document.getElementById('td-tgl').textContent = row.getAttribute('data-tgl') || '-';
    document.getElementById('td-judul').textContent = row.getAttribute('data-detail') || '-';
    document.getElementById('td-improvement').textContent = row.getAttribute('data-improvement') || '-';

    var status = row.getAttribute('data-status') || '';
    var badge = document.getElementById('td-status');
    badge.textContent = status || '-';
    badge.className = 'badge fs-6 px-3 py-2 ' + (status === 'closed' ? 'bg-success' : (status ? 'bg-warning' : 'bg-secondary'));

    var fotoUrl = row.getAttribute('data-foto');
    var fotoImg = document.getElementById('td-foto');
    var fotoEmpty = document.getElementById('td-foto-empty');
    if (fotoUrl) {
        fotoImg.src = fotoUrl;
        fotoImg.style.display = 'block';
        fotoEmpty.style.display = 'none';
    } else {
        fotoImg.style.display = 'none';
        fotoEmpty.style.display = 'inline';
    }

    var fotoUpdUrl = row.getAttribute('data-foto-update');
    var fotoUpdImg = document.getElementById('td-foto-update');
    var fotoUpdEmpty = document.getElementById('td-foto-update-empty');
    if (fotoUpdUrl) {
        fotoUpdImg.src = fotoUpdUrl;
        fotoUpdImg.style.display = 'block';
        fotoUpdEmpty.style.display = 'none';
    } else {
        fotoUpdImg.style.display = 'none';
        fotoUpdEmpty.style.display = 'inline';
    }

    bootstrap.Modal.getOrCreateInstance(document.getElementById('temuanDetailModal')).show();
}

document.getElementById('prevTemuan')?.addEventListener('click', function() {
    if (_tdIdx > 0) openTemuanDetail(_tdIdx - 1);
});
document.getElementById('nextTemuan')?.addEventListener('click', function() {
    if (_tdIdx < _tdRows.length - 1) openTemuanDetail(_tdIdx + 1);
});

function applyTemuanFilters() {
    var date = document.querySelector('.temuan-filter-date').value;
    var month = document.querySelector('.temuan-filter-month').value;
    var cat = document.querySelector('.temuan-filter-category').value;

    document.querySelectorAll('.tab-pane.active .card:last-child tbody tr[data-date]').forEach(function(row) {
        var rDate = row.getAttribute('data-date');
        var rMonth = row.getAttribute('data-month');
        var rCat = row.getAttribute('data-category');
        var show = true;

        if (date && rDate !== date) show = false;
        if (month && rMonth !== month) show = false;
        if (cat && rCat !== cat) show = false;

        row.style.display = show ? '' : 'none';
    });
}

document.querySelectorAll('.temuan-filter-date, .temuan-filter-month, .temuan-filter-category').forEach(function(el) {
    el.addEventListener('change', applyTemuanFilters);
    el.addEventListener('input', applyTemuanFilters);
});

document.querySelector('.temuan-filter-clear')?.addEventListener('click', function() {
    document.querySelector('.temuan-filter-date').value = '';
    document.querySelector('.temuan-filter-month').value = '';
    document.querySelector('.temuan-filter-category').value = '';
    applyTemuanFilters();
});

document.querySelectorAll('.cat-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var targetId = this.getAttribute('data-target');
        var panel = this.closest('.tab-pane');
        if (!panel) return;
        var tbl = document.getElementById(targetId);
        if (!tbl) return;

        if (panel.dataset.activeTable === targetId) {
            tbl.style.display = 'none';
            delete panel.dataset.activeTable;
            return;
        }

        panel.querySelectorAll('.cat-table').forEach(function(t) { t.style.display = 'none'; });
        tbl.style.display = 'block';
        panel.dataset.activeTable = targetId;
        tbl.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
});

document.querySelectorAll('[data-bs-toggle="tab"]').forEach(function(tab) {
    tab.addEventListener('shown.bs.tab', function(e) {
        var pane = document.querySelector(e.target.getAttribute('data-bs-target'));
        if (pane) {
            pane.classList.add('tab-flip');
            if (pane.dataset.activeTable) {
                var tbl = document.getElementById(pane.dataset.activeTable);
                if (tbl) tbl.style.display = 'block';
            }
            setTimeout(applyTemuanFilters, 50);
        }
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admins.layouts.index', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\iseki_target\resources\views/admins/produksi/show.blade.php ENDPATH**/ ?>