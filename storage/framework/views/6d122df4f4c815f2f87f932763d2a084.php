
<?php $__env->startSection('title', 'Espace Enseignant'); ?>
<?php $__env->startSection('content'); ?>

    <div class="card-modern mb-4 animate">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
                <h4 class="fw-bold mb-1">Espace Enseignants 👨‍🏫 </h4>
                <p class="text-muted small mb-0"><?php echo e($user->name); ?></p>
            </div>
            <div class="d-flex gap-2">
                <span class="badge-modern badge-teacher">Enseignant</span>
                <?php if($user->cv_path): ?>
                    <a href="<?php echo e(asset('storage/'.$user->cv_path)); ?>" class="btn btn-sm btn-outline-modern" target="_blank">
                        <i class="bi bi-file-earmark-pdf"></i> CV
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>


    <div class="card-modern mb-4 animate">
        <h5 class="card-title mb-3">Télécharger CV 📄</h5>
        <form action="<?php echo e(route('teacher.upload-cv')); ?>" method="POST" enctype="multipart/form-data" class="d-flex gap-2 flex-wrap">
            <?php echo csrf_field(); ?>
            <input type="file" name="cv" class="form-control" style="max-width:300px" accept=".pdf" required>
            <button type="submit" class="btn btn-primary-modern btn-sm"><i class="bi bi-cloud-upload"></i> Uploader</button>
        </form>
    </div>

    <h5 class="fw-bold mb-3 animate">📚 Mes Cours (<?php echo e($courses->count()); ?>)</h5>

    <div class="row g-3">
        <?php $__empty_1 = true; $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="col-md-6 col-lg-4 animate">
            <div class="card-modern h-100">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h6 class="fw-bold mb-0"><?php echo e($course->name); ?></h6>
                    <span class="badge-modern badge-secondary"><?php echo e($course->students->count()); ?> élèves</span>
                </div>
                <p class="text-muted small mb-3"><?php echo e(Str::limit($course->description, 80)); ?></p>
                <div class="d-grid gap-2">
                    <a href="<?php echo e(route('teacher.grades', $course->id)); ?>" class="btn btn-primary-modern btn-sm">
                        <i class="bi bi-graph-up"></i> Gérer les notes
                    </a>
                    <button class="btn btn-outline-modern btn-sm" data-bs-toggle="modal" data-bs-target="#studentsModal<?php echo e($course->id); ?>">
                        <i class="bi bi-people"></i> Voir étudiants
                    </button>
                </div>
            </div>
        </div>
        
        <div class="modal fade" id="studentsModal<?php echo e($course->id); ?>" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title">🎓 <?php echo e($course->name); ?></h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <ul class="list-unstyled mb-0">
                            <?php $__currentLoopData = $course->students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="py-2 border-bottom"><i class="bi bi-person me-2"></i><?php echo e($s->name); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="col-12">
            <div class="card-modern text-center py-5">
                <i class="bi bi-book text-muted fs-1"></i>
                <p class="text-muted mt-3 mb-0 small">Aucun cours assigné.</p>
            </div>
        </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Ghita\OneDrive\Bureau\ecole-app\resources\views/teacher/dashboard.blade.php ENDPATH**/ ?>