

<?php $__env->startSection('title', 'Historique des absences'); ?>

<?php $__env->startSection('content'); ?>
<div class="card-modern mb-4 animate">
    <div class="d-flex align-items-center justify-content-between">
        <div>
            <h4 class="fw-bold mb-1">Historique</h4>
            <p class="text-muted small mb-0">Demandes traitées</p>
        </div>
        <a href="<?php echo e(route('admin.absences.index')); ?>" class="btn btn-outline-modern btn-sm">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>
</div>

<div class="card-modern animate">
    <?php if($absences->count() > 0): ?>
        <div class="table-responsive">
            <table class="table table-modern mb-0">
                <thead>
                    <tr>
                        <th>Étudiant</th>
                        <th>Motif</th>
                        <th>Période</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $absences; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="small fw-medium"><?php echo e($a->student->name); ?></td>
                        <td class="small"><?php echo e(ucfirst($a->type)); ?></td>
                        <td class="small"><?php echo e($a->start_date->format('d/m')); ?></td>
                        <td>
                            <?php if($a->status === 'approved'): ?>
                                <span class="badge-modern badge-success">✓</span>
                            <?php else: ?>
                                <span class="badge-modern badge-danger">✗</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <div class="mt-3"><?php echo e($absences->links()); ?></div>
    <?php else: ?>
        <p class="text-muted text-center py-4 small">Aucun historique.</p>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Ghita\OneDrive\Bureau\ecole-app\resources\views/admin/absences-history.blade.php ENDPATH**/ ?>