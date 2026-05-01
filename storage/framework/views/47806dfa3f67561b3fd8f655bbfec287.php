

<?php $__env->startSection('title', 'Mes absences'); ?>

<?php $__env->startSection('content'); ?>
<div class="row g-4">
    <!-- Carte statistiques -->
    <div class="col-md-4">
        <div class="card-modern animate">
            <h6 class="fw-bold mb-3">Statistiques</h6>
            <div class="text-center">
                <div style="width:100px;height:100px;border-radius:50%;background:var(--secondary);display:flex;align-items:center;justify-content:center;margin:0 auto 1rem">
                    <span class="text-white fw-bold" style="font-size:1.5rem"><?php echo e($user->absence_rate ?? 0); ?>%</span>
                </div>
                <p class="text-muted small mb-1">Taux d'absence</p>
                <p class="small">
                    <span class="badge-modern badge-success"><?php echo e(auth()->user()->approvedAbsences->count() ?? 0); ?></span> validées
                </p>
                <a href="<?php echo e(route('absences.request')); ?>" class="btn btn-primary-modern btn-sm mt-2">
                    <i class="bi bi-plus"></i> Nouvelle demande
                </a>
            </div>
        </div>
    </div>

    <!-- Liste des demandes -->
    <div class="col-md-8">
        <div class="card-modern animate animate-delay-1">
            <div class="card-header-modern d-flex justify-content-between align-items-center">
                <h6 class="card-title mb-0">Historique des demandes📋</h6>
                <span class="badge-modern badge-secondary"><?php echo e($absences->total()); ?></span>
            </div>
            
            <?php if($absences->count() > 0): ?>
                <div class="list-group list-group-flush">
                    <?php $__currentLoopData = $absences; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $absence): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="list-group-item border-0 px-0 py-3">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <span class="fw-medium"><?php echo e(ucfirst($absence->type)); ?></span>
                                <?php if($absence->course): ?>
                                    <small class="text-muted">• <?php echo e($absence->course->name); ?></small>
                                <?php endif; ?>
                            </div>
                            
                            <?php if($absence->status === 'approved'): ?>
                                <span class="badge-modern badge-success">Validée</span>
                            <?php elseif($absence->status === 'rejected'): ?>
                                <span class="badge-modern badge-danger">Refusée</span>
                            <?php else: ?>
                                <span class="badge-modern badge-warning">En attente ⏳</span>
                            <?php endif; ?>
                        </div>
                        
                        <p class="small mb-2">
                            <i class="bi bi-calendar me-1"></i>
                            <?php echo e($absence->start_date->format('d/m/Y')); ?>

                            <?php if($absence->end_date): ?>
                                → <?php echo e($absence->end_date->format('d/m/Y')); ?>

                            <?php endif; ?>
                        </p>
                        
                        <p class="small text-muted mb-2"><?php echo e(Str::limit($absence->reason, 100)); ?></p>
                        
                        <?php if($absence->justificatif_path): ?>
                            <a href="<?php echo e(asset('storage/'.$absence->justificatif_path)); ?>" target="_blank" class="small text-decoration-none">
                                <i class="bi bi-paperclip me-1"></i>Voir le justificatif
                            </a>
                        <?php endif; ?>
                    </div>
                    <?php if(!$loop->last): ?><hr class="my-0"><?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <div class="mt-3"><?php echo e($absences->links()); ?></div>
            <?php else: ?>
                <p class="text-muted text-center py-4 small">
                    <i class="bi bi-inbox me-2"></i>Aucune demande d'absence.
                    <a href="<?php echo e(route('absences.request')); ?>" class="text-decoration-none">En faire une</a>
                </p>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Ghita\OneDrive\Bureau\ecole-app\resources\views/students/absences.blade.php ENDPATH**/ ?>