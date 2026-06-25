<?php $__env->startSection('entrance', 'entrance-elastic'); ?>
<?php $__env->startSection('title', 'Score Improvement | Iseki Target'); ?>

<?php $__env->startSection('content'); ?>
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
        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo e(session('success')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header p-0">
                <ul class="nav nav-tabs" id="kategoriTab" role="tablist">
                    <?php $__currentLoopData = $categoryData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link <?php echo e($i == 0 ? 'active' : ''); ?>"
                                id="kat-tab-<?php echo e($cat->id); ?>"
                                data-bs-toggle="tab"
                                data-bs-target="#kat-panel-<?php echo e($cat->id); ?>"
                                type="button"
                                role="tab"><?php echo e($cat->name); ?></button>
                    </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content" id="kategoriTabContent">
                    <?php $__currentLoopData = $categoryData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="tab-pane fade <?php if($i==0): ?> show active <?php endif; ?> tab-zoom"
                         id="kat-panel-<?php echo e($cat->id); ?>" role="tabpanel">
                        <form method="POST" action="<?php echo e(route('leaders.score-improvements.store')); ?>">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="category_id" value="<?php echo e($cat->id); ?>">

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
                                        <?php $__currentLoopData = $months; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $num => $name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            $im = $cat->improvements->get($num);
                                        ?>
                                        <tr>
                                            <td class="align-middle fw-bold"><?php echo e($name); ?></td>
                                            <td>
                                                <input type="number" step="0.01" class="form-control"
                                                       name="months[<?php echo e($num); ?>][target]"
                                                       value="<?php echo e($im->Target_Value ?? ''); ?>"
                                                       placeholder="Nilai Target">
                                            </td>
                                            <td>
                                                <input type="number" step="0.01" class="form-control"
                                                       name="months[<?php echo e($num); ?>][actual]"
                                                       value="<?php echo e($im->Actual_Value ?? ''); ?>"
                                                       placeholder="Nilai Actual">
                                            </td>
                                        </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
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
<?php $__env->stopSection(); ?>
<?php echo $__env->make('leaders.layouts.index', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\iseki_target\resources\views/leaders/score-improvements/index.blade.php ENDPATH**/ ?>