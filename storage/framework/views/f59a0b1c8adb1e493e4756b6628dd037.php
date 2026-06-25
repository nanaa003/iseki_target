<?php $__env->startSection('entrance', 'entrance-bounce'); ?>
<?php $__env->startSection('title', 'Dashboard | Iseki Target'); ?>

<?php $__env->startSection('content'); ?>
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
                <a href="<?php echo e(route('leaders.produksi.index')); ?>" class="btn btn-pink btn-lg px-5 produksi-btn" data-no-swup>
                    <i class="bi bi-building me-2"></i> PRODUKSI
                </a>
            </div>
        </div>

        <div class="row stagger-auto">
            <?php $__currentLoopData = $categoryData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-lg-4 col-12 mb-3">
                <button class="btn btn-pink btn-lg w-100 py-4 cat-btn"
                    data-target="table-<?php echo e($cat->id); ?>"
                    style="font-size:1.2rem; font-weight:600;">
                    <i class="bi bi-bar-chart-fill me-2"></i><?php echo e($cat->name); ?>

                    <small class="d-block mt-1" style="font-size:0.8rem; opacity:0.9;">
                        Target: <?php echo e(number_format($cat->target_total)); ?> | Actual: <?php echo e(number_format($cat->actual_total)); ?>

                    </small>
                </button>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <?php $__currentLoopData = $categoryData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div id="table-<?php echo e($cat->id); ?>" class="cat-table" style="display:none;">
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

        <?php if(count($categoryData) == 0): ?>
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
        <?php endif; ?>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('leaders.layouts.index', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\iseki_target\resources\views/leaders/dashboards/index.blade.php ENDPATH**/ ?>