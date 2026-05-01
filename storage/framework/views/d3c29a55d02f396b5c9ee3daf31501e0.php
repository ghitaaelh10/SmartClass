

<?php $__env->startSection('title', 'Demander une absence'); ?>

<?php $__env->startSection('content'); ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card-modern animate">
            <div class="card-header-modern">
                <h5 class="card-title mb-0">📋 Demande d'absence</h5>
            </div>
            
            <form action="<?php echo e(route('absences.request')); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Cours concerné (optionnel)</label>
                        <select name="course_id" class="form-select">
                            <option value="">-- Tous les cours --</option>
                            <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($course->id); ?>"><?php echo e($course->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Motif *</label>
                        <select name="type" class="form-select" required>
                            <option value="">-- Sélectionner --</option>
                            <option value="maladie">🤒 Maladie</option>
                            <option value="famille">👨‍👩‍‍👦 Raison familiale</option>
                            <option value="personnel">📄 Raison personnelle</option>
                            <option value="autre">📝 Autre</option>
                        </select>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Date de début *</label>
                        <input type="date" name="start_date" class="form-control" required max="<?php echo e(date('Y-m-d')); ?>">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Date de fin (optionnel)</label>
                        <input type="date" name="end_date" class="form-control" min="<?php echo e(date('Y-m-d')); ?>">
                        <small class="text-muted">Laisser vide pour une absence d'un jour</small>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Description détaillée *</label>
                    <textarea name="reason" class="form-control" rows="4" required placeholder="Expliquez brièvement la raison de votre absence..."></textarea>
                </div>
                
                <div class="mb-4">
                    <label class="form-label">Justificatif (optionnel)</label>
                    <input type="file" name="justificatif" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                    <small class="text-muted">Certificat médical, document officiel... (Max 2MB)</small>
                </div>
                
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary-modern">
                        <i class="bi bi-send"></i> Envoyer la demande
                    </button>
                    <a href="<?php echo e(route('absences.index')); ?>" class="btn btn-outline-modern">
                        <i class="bi bi-arrow-left"></i> Retour
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Ghita\OneDrive\Bureau\ecole-app\resources\views/students/absence-request.blade.php ENDPATH**/ ?>