<?php $__env->startSection('entrance', 'entrance-slide'); ?>
<?php $__env->startSection('title', "{$team->Nama_Team} | Iseki Target"); ?>

<?php $__env->startSection('style'); ?>
<style>
.btn-primary { background:var(--theme-gradient); border:none; color:#fff; }
.btn-primary:hover { opacity:0.9; color:#fff; }
.btn-primary:active { opacity:1; }
.btn-outline-success { color:#81c784; border-color:#81c784; }
.btn-outline-success:hover { background-color:#81c784; border-color:#81c784; color:#fff; }
.btn-outline-danger { color:#ef9a9a; border-color:#ef9a9a; }
.btn-outline-danger:hover { background-color:#ef9a9a; border-color:#ef9a9a; color:#fff; }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0"><?php echo e($team->Nama_Team); ?></h1>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <a href="<?php echo e(route('leaders.dashboard.index')); ?>" class="btn btn-outline-secondary me-2" data-no-swup>
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>

        <div class="row mb-3 stagger-auto" data-stagger="fade">
            <?php $__currentLoopData = $catData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $slug = Str::slug($cat->name); ?>
            <div class="col-lg-4 col-12 mb-3">
                <button class="btn btn-pink btn-lg w-100 py-4 cat-btn"
                    data-target="table-<?php echo e($slug); ?>"
                    style="font-size:1.1rem; font-weight:600;">
                    <i class="bi bi-bar-chart-fill me-2"></i><?php echo e($cat->name); ?>

                    <small class="d-block mt-1" style="font-size:0.8rem; opacity:0.9;">
                        Target: <?php echo e(number_format($cat->target_total)); ?> | Actual: <?php echo e(number_format($cat->actual_total)); ?>

                    </small>
                </button>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <?php $__currentLoopData = $catData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php $slug = Str::slug($cat->name); ?>
        <div id="table-<?php echo e($slug); ?>" class="cat-table" style="display:none;">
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
                                    <td class="text-center"><?php echo e($t ? number_format($t->Target_Value) : '-'); ?></td>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Actual</td>
                                    <?php $__currentLoopData = $months; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $num => $name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php $t = $cat->targets->get($num); ?>
                                    <td class="text-center"><?php echo e($t ? number_format($t->Actual_Value) : '-'); ?></td>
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
                                    <td class="text-center"><?php echo e($im ? number_format($im->Target_Value) : '-'); ?></td>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Actual</td>
                                    <?php $__currentLoopData = $months; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $num => $name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php $im = $cat->improvements->get($num); ?>
                                    <td class="text-center"><?php echo e($im ? number_format($im->Actual_Value) : '-'); ?></td>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <div class="card shadow-sm" style="border-radius:12px; border:0;">
            <div class="card-header py-3 bg-white d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3" style="border-radius:12px 12px 0 0;">
                <h5 class="m-0 fw-bold" style="color:#ee5e91;">Data Temuan</h5>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <select class="form-select form-select-sm temuan-filter-date" style="max-width:150px;">
                        <option value="">Semua Tanggal</option>
                    </select>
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
                    <a href="<?php echo e(route('leaders.temuans.index')); ?>" class="btn btn-pink btn-sm">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Temuan
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped mb-0" id="temuanTable">
                        <thead style="background:#fce4ec;color:#ee5e91;">
                            <tr>
                                <th class="py-3 px-4">No</th>
                                <th class="py-3 px-4">Penemu</th>
                                <th class="py-3 px-4">Foto Temuan</th>
                                <th class="py-3 px-4">Hasil Temuan</th>
                                <th class="py-3 px-4">Foto Perbaikan</th>
                                <th class="py-3 px-4">Hasil Perbaikan</th>
                                <th class="py-3 px-4">PIC Proses</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $temuans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="<?php echo e($t->Status == 'closed' ? 'done-row' : ''); ?>"
                                data-category="<?php echo e($t->Id_Category ?? ''); ?>"
                                data-status="<?php echo e($t->Status); ?>"
                                data-detail="<?php echo e($t->Desc_Temuan); ?>"
                                data-tgl="<?php echo e($t->Date_Temuan ? date('d/m/Y', strtotime($t->Date_Temuan)) : '-'); ?>"
                                data-kategori="<?php echo e($t->category->Name_Category ?? '-'); ?>"
                                data-nik="<?php echo e($t->NIK_Penemu ?? '-'); ?>"
                                data-pic="<?php echo e($t->NIK_PIC_Proses ?? '-'); ?>"
                                data-improvement="<?php echo e($t->Desc_Improvement ?? '-'); ?>"
                                data-foto="<?php echo e($t->Path_Photo_Temuan_1 ? asset('uploads/' . $t->Path_Photo_Temuan_1) : ''); ?>"
                                data-foto-update="<?php echo e($t->Path_Photo_Improvement_1 ? asset('uploads/' . $t->Path_Photo_Improvement_1) : ''); ?>"
                                data-desc-update="<?php echo e($t->Desc_Improvement ?? '-'); ?>">
                                <td class="py-3 px-4"><?php echo e($loop->iteration); ?></td>
                                <td class="py-3 px-4 fw-bold" style="color:#ee5e91;"><?php echo e($t->NIK_Penemu ?? '-'); ?></td>
                                <td class="py-3 px-4">
                                    <?php if($t->Path_Photo_Temuan_1): ?>
                                    <img src="<?php echo e(asset('uploads/' . $t->Path_Photo_Temuan_1)); ?>" style="max-height:60px; object-fit:cover;" class="img-thumbnail">
                                    <?php endif; ?>
                                </td>
                                <td class="py-3 px-4"><?php echo e(Str::limit($t->Desc_Temuan, 60)); ?></td>
                                <td class="py-3 px-4">
                                    <?php if($t->Path_Photo_Improvement_1): ?>
                                    <img src="<?php echo e(asset('uploads/' . $t->Path_Photo_Improvement_1)); ?>" style="max-height:60px; object-fit:cover;" class="img-thumbnail">
                                    <?php endif; ?>
                                </td>
                                <td class="py-3 px-4"><?php echo e(Str::limit($t->Desc_Improvement, 60)); ?></td>
                                <td class="py-3 px-4">
                                    <?php if($t->NIK_PIC_Proses): ?>
                                    <span class="badge" style="background:var(--theme-gradient);color:#fff;"><?php echo e($t->NIK_PIC_Proses); ?></span>
                                    <?php else: ?>
                                    <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="badge <?php echo e($t->Status == 'closed' ? 'bg-success' : 'bg-warning'); ?>">
                                        <?php echo e($t->Status); ?>

                                    </span>
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <button type="button" class="btn btn-pink btn-sm view-temuan-btn">
                                        <i class="bi bi-eye me-1"></i> View
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">Belum ada temuan</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Temuan Detail Modal — Read-only Large View -->
<div class="modal fade" id="temuanDetailModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl" style="width:100vw;max-width:none;height:100%;margin-left:10px;margin-right:10px;">
        <div class="modal-content">
            <div class="modal-header px-5 d-flex justify-content-between align-items-center" style="background:linear-gradient(135deg,#fcb6c9,#ee5e91);">
                <h5 class="modal-title fw-bold text-white">Detail Temuan <span id="td-nomor" class="badge ms-2 fs-5" style="background:rgba(255,255,255,0.3);color:#fff;"></span></h5>
                <div>
                    <button type="button" class="btn btn-sm btn-pink me-2" id="prevTemuan">&laquo; Prev</button>
                    <button type="button" class="btn btn-sm btn-pink me-5" id="nextTemuan">Next &raquo;</button>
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
                <button type="button" class="btn btn-pink" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<style>
.done-row td { background-color: #4DA8DA !important; color: white !important; }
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

var _tdRows = [];
var _tdIdx = -1;

function openTemuanDetail(idx) {
    var rows = _tdRows.length ? _tdRows : Array.from(document.querySelectorAll('#temuanTable tbody tr'));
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
    if (fotoUrl) { fotoImg.src = fotoUrl; fotoImg.style.display = 'block'; fotoEmpty.style.display = 'none'; }
    else { fotoImg.style.display = 'none'; fotoEmpty.style.display = 'inline'; }

    var fotoUpdUrl = row.getAttribute('data-foto-update');
    var fotoUpdImg = document.getElementById('td-foto-update');
    var fotoUpdEmpty = document.getElementById('td-foto-update-empty');
    if (fotoUpdUrl) { fotoUpdImg.src = fotoUpdUrl; fotoUpdImg.style.display = 'block'; fotoUpdEmpty.style.display = 'none'; }
    else { fotoUpdImg.style.display = 'none'; fotoUpdEmpty.style.display = 'inline'; }

    bootstrap.Modal.getOrCreateInstance(document.getElementById('temuanDetailModal')).show();
}

document.addEventListener('click', function(e) {
    var btn = e.target.closest('.view-temuan-btn');
    if (btn) {
        var row = btn.closest('tr');
        if (row) {
            var rows = Array.from(document.querySelectorAll('#temuanTable tbody tr'));
            var idx = rows.indexOf(row);
            openTemuanDetail(idx);
        }
        return;
    }
});

document.getElementById('prevTemuan')?.addEventListener('click', function() {
    if (_tdIdx > 0) openTemuanDetail(_tdIdx - 1);
});
document.getElementById('nextTemuan')?.addEventListener('click', function() {
    if (_tdIdx < _tdRows.length - 1) openTemuanDetail(_tdIdx + 1);
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('leaders.layouts.index', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\iseki_target\resources\views/leaders/produksi/index.blade.php ENDPATH**/ ?>