
<?php $__env->startSection('title', 'Espace Parent'); ?>
<?php $__env->startSection('content'); ?>

    <div class="mt-4 pt-3 border-top">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold mb-0">Absences 📊</h6>
            <span class="badge-modern badge-secondary"><?php echo e($child->absence_rate ?? 0); ?>%</span>
        </div>
        <div class="progress" style="height:8px">
            <div class="progress-bar <?php echo e(($child->absence_rate ?? 0) > 10 ? 'bg-danger' : 'bg-success'); ?>" 
                role="progressbar" 
                style="width:<?php echo e(min($child->absence_rate ?? 0, 100)); ?>%">
            </div>
        </div>
        <small class="text-muted"><?php echo e($child->approvedAbsences->count()); ?> absence(s) validée(s)</small>
        <div class="mt-2">
            <a href="<?php echo e(route('absences.index')); ?>" class="small text-decoration-none">
                Voir les détails <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>

    <div class="card-modern mb-4 animate">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h4 class="fw-bold mb-1">Espace Parents 👨‍👩‍👧</h4>
                <p class="text-muted small mb-0">Suivez les progrès de vos enfants</p>
            </div>
            <span class="badge-modern badge-parent">Parents</span>
        </div>
    </div>

    <?php if($children->count() > 0): ?>
        <?php $__currentLoopData = $children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="card-modern mb-4 animate">
            <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                <?php if($child->photo_path): ?>
                    <img src="<?php echo e(asset('storage/'.$child->photo_path)); ?>" class="rounded-circle" width="56" height="56" style="object-fit:cover">
                <?php else: ?>
                    <span class="avatar avatar-green" style="width:56px;height:56px;font-size:1.25rem"><?php echo e(substr($child->name,0,1)); ?></span>
                <?php endif; ?>
                <div>
                    <h5 class="fw-bold mb-0"><?php echo e($child->name); ?></h5>
                    <small class="text-muted">🎓 <?php echo e($child->email); ?></small>
                </div>
            </div>

            <?php if($child->courses->count() > 0): ?>
                <h6 class="fw-bold mb-3">Notes 📊</h6>
                <div class="table-responsive">
                    <table class="table table-modern table-sm mb-0">
                        <thead>
                            <tr><th>Cours</th><th>Professeur</th><th>Note</th><th>Commentaire</th></tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $child->courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $grade = $course->grades()->where('student_id', $child->id)->first(); ?>
                                <tr>
                                    <td class="fw-medium"><?php echo e($course->name); ?></td>
                                    <td class="small"><?php echo e($course->teacher->name); ?></td>
                                    <td>
                                        <?php if($grade): ?>
                                            <span class="badge-modern badge-<?php echo e($grade->score >= 10 ? 'success' : 'danger'); ?>"><?php echo e($grade->score); ?>/20</span>
                                        <?php else: ?>
                                            <span class="badge-modern badge-secondary">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="small"><?php echo e($grade ? $grade->comment : '-'); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-muted small"><i class="bi bi-info-circle me-1"></i>Aucun cours inscrit.</p>
            <?php endif; ?>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php else: ?>
    
    <div class="card-modern text-center py-5 animate">
        <div style="width:64px;height:64px;background:var(--secondary);border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem">
            <i class="bi bi-people text-white fs-4"></i>
        </div>
        <h5 class="fw-bold mb-2">Aucun enfant lié.</h5>
        <p class="text-muted small mb-0">Contactez l'administration pour lier vos enfants.</p>
    </div>

<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Ghita\OneDrive\Bureau\ecole-app\resources\views/parents/dashboard.blade.php ENDPATH**/ ?>