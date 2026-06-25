<?php $__env->startSection('entrance', 'entrance-slide'); ?>
<?php $__env->startSection('title', 'Produksi - Divisi | Iseki Target'); ?>

<?php $__env->startSection('content'); ?>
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
                <a href="<?php echo e(route('admins.dashboard.index')); ?>" class="btn btn-outline-secondary me-2">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>

        <?php if(count($divisionData) == 0): ?>
        <div class="card">
            <div class="card-body text-center text-muted py-4">
                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                Belum ada divisi.
            </div>
        </div>
        <?php else: ?>
        <div class="card">
            <div class="card-header p-0">
                <ul class="nav nav-tabs" id="divisiTab">
                    <?php $__currentLoopData = $divisionData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $div): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="nav-item">
                        <button class="nav-link div-tab-btn <?php echo e($i == 0 ? 'active' : ''); ?>"
                            data-div-panel="div-panel-<?php echo e($div->id); ?>">
                            <?php echo e($div->name); ?>

                        </button>
                    </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>

            <div class="card-body">
                <?php $__currentLoopData = $divisionData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $div): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div id="div-panel-<?php echo e($div->id); ?>"
                    class="div-panel"
                    style="<?php echo e($i == 0 ? '' : 'display:none;'); ?>">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="mb-0"><?php echo e($div->name); ?></h4>
                        <a href="<?php echo e(route('admins.produksi.show', $div->id)); ?>" class="btn btn-pink btn-sm">
                            <i class="bi bi-people me-1"></i> Divisi
                        </a>
                    </div>

                    <div class="row mb-3">
                        <?php $__currentLoopData = $div->categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $slug = Str::slug($cat->name); ?>
                        <div class="col-lg-4 col-12 mb-3">
                            <button class="btn btn-pink btn-lg w-100 py-4 cat-btn"
                                data-target="cattbl-<?php echo e($div->id); ?>-<?php echo e($slug); ?>"
                                data-panel="div-panel-<?php echo e($div->id); ?>"
                                style="font-size:1.1rem; font-weight:600;">
                                <i class="bi bi-bar-chart-fill me-2"></i><?php echo e($cat->name); ?>

                                <small class="d-block mt-1" style="font-size:0.8rem; opacity:0.9;">
                                    Target: <?php echo e(number_format($cat->target_total)); ?> | Actual: <?php echo e(number_format($cat->actual_total)); ?>

                                </small>
                            </button>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    <?php $__currentLoopData = $div->categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $slug = Str::slug($cat->name); ?>
                    <div id="cattbl-<?php echo e($div->id); ?>-<?php echo e($slug); ?>" class="cat-table" style="display:none;">
                        <div class="card mb-3">
                            <div class="card-header">
                                <h5 class="card-title fw-bold"><?php echo e($cat->name); ?> — <?php echo e(date('Y')); ?></h5>
                            </div>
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
                            <div class="card-header">
                                <h5 class="card-title fw-bold"><?php echo e($cat->name); ?> Improvement — <?php echo e(date('Y')); ?></h5>
                            </div>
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

                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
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
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admins.layouts.index', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\iseki_target\resources\views/admins/produksi/index.blade.php ENDPATH**/ ?>