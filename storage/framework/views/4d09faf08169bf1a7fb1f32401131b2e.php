
<?php $__env->startSection('title', 'Mon Espace'); ?>
<?php $__env->startSection('content'); ?>

    <div class="row g-3 mb-4">
        <!-- Carte d'absence -->
        <div class="col-md-4 animate">
            <div class="stat-card">
                <div class="stat-icon orange"><i class="bi bi-calendar-x"></i></div>
                <div class="stat-value"><?php echo e($user->absence_rate ?? 0); ?>%</div>
                <div class="stat-label">Taux d'absence</div>
                <a href="<?php echo e(route('absences.index')); ?>" class="btn btn-outline-modern btn-sm mt-2">
                    Voir mes absences
                </a>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end mb-3">
        <a href="<?php echo e(route('absences.request')); ?>" class="btn btn-primary-modern btn-sm">
            <i class="bi bi-plus"></i> Demander une absence
        </a>
    </div>

    <div class="card-modern mb-4 animate">
        <div class="d-flex align-items-center gap-4 flex-wrap">
            <?php if($user->photo_path): ?>
                <img src="<?php echo e(asset('storage/'.$user->photo_path)); ?>" class="rounded-circle" width="72" height="72" style="object-fit:cover">
            <?php else: ?>
                <span class="avatar avatar-green" style="width:72px;height:72px;font-size:1.5rem"><?php echo e(substr($user->name,0,1)); ?></span>
            <?php endif; ?>
            <div>
                <h4 class="fw-bold mb-1"><?php echo e($user->name); ?></h4>
                <p class="text-muted small mb-0">Étudiant 🎓</p>
                <?php if($user->parent): ?><small class="text-muted">Parent: <?php echo e($user->parent->name); ?></small><?php endif; ?>
            </div>
            <span class="badge-modern badge-student ms-auto">Étudiant</span>
        </div>
    </div>

    <h5 class="fw-bold mb-3 animate">📚 Mes Cours (<?php echo e($courses->count()); ?>)</h5>
    
    <?php if($courses->count() > 0): ?>
        <div class="table-responsive animate animate-delay-1">
            <table class="table table-modern">
                <thead>
                    <tr><th>Cours</th><th>Professeur</th><th>Description</th><th>Note</th><th>Commentaire</th></tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $grade = $course->grades()->where('student_id', $user->id)->first(); ?>
                        <tr>
                            <td class="fw-medium"><?php echo e($course->name); ?></td>
                            <td class="small"><?php echo e($course->teacher->name); ?></td>
                            <td class="small text-muted"><?php echo e(Str::limit($course->description, 40)); ?></td>
                            <td>
                                <?php if($grade): ?>
                                    <span class="badge-modern badge-success"><?php echo e($grade->score); ?>/20</span>
                                <?php else: ?>
                                    <span class="badge-modern badge-secondary">En attente</span>
                                <?php endif; ?>
                            </td>
                            <td class="small"><?php echo e($grade ? $grade->comment : '-'); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
    <div class="card-modern text-center py-5 animate">
        <i class="bi bi-book text-muted fs-1"></i>
        <p class="text-muted mt-3 mb-0 small">Aucun cours inscrit.</p>
    </div>

<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Ghita\OneDrive\Bureau\ecole-app\resources\views/students/dashboard.blade.php ENDPATH**/ ?>