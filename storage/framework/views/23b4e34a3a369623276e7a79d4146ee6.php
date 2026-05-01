
<?php $__env->startSection('title', 'Demandes d\'absence'); ?>
<?php $__env->startSection('content'); ?>

    <div class="card-modern mb-4 animate">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h4 class="fw-bold mb-1">Demandes d'absence 📋</h4>
                <p class="text-muted small mb-0">En attente de validation</p>
            </div>
            <div class="d-flex gap-2">
                <a href="<?php echo e(route('admin.absences.history')); ?>" class="btn btn-outline-modern btn-sm">
                    <i class="bi bi-clock-history"></i> Historique
                </a>
                <span class="badge-modern badge-warning"><?php echo e($absences->total()); ?> en attente</span>
            </div>
        </div>
    </div>

    <?php if($absences->count() > 0): ?>
    <div class="row g-3">
        <?php $__currentLoopData = $absences; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $absence): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-lg-6 animate">
            <div class="card-modern h-100">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="d-flex align-items-center gap-3">
                        <?php if($absence->student->photo_path): ?>
                            <img src="<?php echo e(asset('storage/'.$absence->student->photo_path)); ?>" class="rounded-circle" width="48" height="48" style="object-fit:cover">
                        <?php else: ?>
                            <span class="avatar avatar-blue"><?php echo e(substr($absence->student->name,0,1)); ?></span>
                        <?php endif; ?>
                        <div>
                            <h6 class="fw-bold mb-0"><?php echo e($absence->student->name); ?></h6>
                            <small class="text-muted"><?php echo e($absence->student->email); ?></small>
                        </div>
                    </div>
                    <span class="badge-modern badge-warning">En attente..</span>
                </div>

                <div class="mb-3">
                    <span class="badge-modern badge-secondary"><?php echo e($absence->type); ?></span>
                    <?php if($absence->course): ?>
                        <span class="badge-modern badge-secondary ms-1"><?php echo e($absence->course->name); ?></span>
                    <?php endif; ?>
                </div>

                <p class="small mb-3">
                    <i class="bi bi-calendar me-1"></i>
                    <?php echo e($absence->start_date->format('d/m/Y')); ?>

                    <?php if($absence->end_date): ?>
                        → <?php echo e($absence->end_date->format('d/m/Y')); ?>

                        <span class="text-muted">(<?php echo e($absence->duration); ?>j)</span>
                    <?php endif; ?>
                </p>

                <p class="small text-muted mb-3"><?php echo e($absence->reason); ?></p>

                <?php if($absence->justificatif_path): ?>
                    <a href="<?php echo e(asset('storage/'.$absence->justificatif_path)); ?>" target="_blank" class="small text-decoration-none mb-3 d-block">
                        <i class="bi bi-paperclip me-1"></i>Voir le justificatif
                    </a>
                <?php endif; ?>

                <form action="<?php echo e(route('admin.absences.review', $absence->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label class="form-label small">Votre commentaire</label>
                        <textarea name="admin_comment" class="form-control form-control-sm" rows="2" placeholder="Raison de la décision..."></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" name="status" value="approved" class="btn btn-sm" style="background:#22c55e;color:white;border:none;padding:0.5rem 1rem;border-radius:10px">
                            <i class="bi bi-check"></i> Valider
                        </button>
                        <button type="submit" name="status" value="rejected" class="btn btn-sm" style="background:#ef4444;color:white;border:none;padding:0.5rem 1rem;border-radius:10px">
                            <i class="bi bi-x"></i> Refuser
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <div class="mt-4"><?php echo e($absences->links()); ?></div>
    <?php else: ?>
    <div class="card-modern text-center py-5 animate">
        <i class="bi bi-check-circle text-success fs-1"></i>
        <p class="text-muted mt-3 mb-0">Aucune demande en attente.</p>
    </div>
    
<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Ghita\OneDrive\Bureau\ecole-app\resources\views/admin/absences.blade.php ENDPATH**/ ?>