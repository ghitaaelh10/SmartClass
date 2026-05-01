
<?php $__env->startSection('title', 'Gérer les Notes'); ?>
<?php $__env->startSection('content'); ?>

    <div class="card-modern mb-4 animate">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h4 class="fw-bold mb-1">Gérer les Notes 📊</h4>
                <p class="text-muted small mb-0">Cours: <strong><?php echo e($course->name); ?></strong></p>
            </div>
            <a href="<?php echo e(route('dashboard')); ?>" class="btn btn-outline-modern btn-sm"><i class="bi bi-arrow-left"></i> Retour</a>
        </div>
    </div>

    <div class="card-modern mb-4 animate">
        <h5 class="card-title mb-3">Nouvelle note</h5>
        <form action="<?php echo e(route('teacher.add-grade')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="course_id" value="<?php echo e($course->id); ?>">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Étudiant</label>
                    <select name="student_id" class="form-select" required>
                        <option value="">-- Sélectionner --</option>
                        <?php $__currentLoopData = $course->students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $eg = $s->grades()->where('course_id', $course->id)->first(); ?>
                            <option value="<?php echo e($s->id); ?>" <?php echo e($eg ? 'disabled' : ''); ?>><?php echo e($s->name); ?> <?php echo e($eg ? '(Déjà noté)' : ''); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Note (/20)</label>
                    <input type="number" name="score" class="form-control" min="0" max="20" step="0.25" placeholder="15.5" required>
                </div>
                <div class="col-md-5">
                    <label class="form-label">Commentaire</label>
                    <input type="text" name="comment" class="form-control" placeholder="Ex: Très bon travail">
                </div>
            </div>
            <button type="submit" class="btn btn-primary-modern mt-3"><i class="bi bi-check-circle"></i> Enregistrer</button>
        </form>
    </div>

    <div class="card-modern animate">
        <h5 class="card-title mb-3">Notes enregistrées 📋</h5>
        <?php if($course->students->count() > 0): ?>
        <div class="table-responsive">
            <table class="table table-modern table-sm mb-0">
                <thead>
                    <tr><th>Étudiant</th><th>Email</th><th>Note</th><th>Commentaire</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $course->students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $g = $s->grades()->where('course_id', $course->id)->first(); ?>
                        <tr>
                            <td class="small fw-medium">
                                <?php if($s->photo_path): ?>
                                    <img src="<?php echo e(asset('storage/'.$s->photo_path)); ?>" class="rounded-circle me-2" width="28" height="28" style="object-fit:cover">
                                <?php else: ?>
                                    <span class="avatar avatar-blue me-2" style="width:28px;height:28px;font-size:0.75rem"><?php echo e(substr($s->name,0,1)); ?></span>
                                <?php endif; ?>
                                <?php echo e(Str::limit($s->name, 18)); ?>

                            </td>
                            <td class="small"><?php echo e(Str::limit($s->email, 20)); ?></td>
                            <td>
                                <?php if($g): ?>
                                    <span class="badge-modern badge-<?php echo e($g->score >= 10 ? 'success' : 'danger'); ?>"><?php echo e($g->score); ?>/20</span>
                                <?php else: ?>
                                    <span class="badge-modern badge-secondary">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="small"><?php echo e($g ? $g->comment : '-'); ?></td>
                            <td>
                                <?php if($g): ?>
                                    <button class="btn btn-sm btn-outline-modern" data-bs-toggle="modal" data-bs-target="#editModal<?php echo e($s->id); ?>"><i class="bi bi-pencil"></i></button>
                                    <!-- Modal edit -->
                                    <div class="modal fade" id="editModal<?php echo e($s->id); ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form action="<?php echo e(route('teacher.add-grade')); ?>" method="POST">
                                                    <?php echo csrf_field(); ?>
                                                    <input type="hidden" name="course_id" value="<?php echo e($course->id); ?>">
                                                    <input type="hidden" name="student_id" value="<?php echo e($s->id); ?>">
                                                    <div class="modal-header">
                                                        <h6 class="modal-title">✏️ Modifier</h6>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3"><label class="form-label small">Étudiant</label><input type="text" class="form-control form-control-sm" value="<?php echo e($s->name); ?>" disabled></div>
                                                        <div class="mb-3"><label class="form-label small">Note</label><input type="number" name="score" class="form-control form-control-sm" min="0" max="20" step="0.25" value="<?php echo e($g->score); ?>" required></div>
                                                        <div class="mb-3"><label class="form-label small">Commentaire</label><input type="text" name="comment" class="form-control form-control-sm" value="<?php echo e($g->comment); ?>"></div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-outline-modern btn-sm" data-bs-dismiss="modal">Annuler</button>
                                                        <button type="submit" class="btn btn-primary-modern btn-sm">Modifier</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <form action="<?php echo e(route('teacher.add-grade')); ?>" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ?')">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                        <input type="hidden" name="course_id" value="<?php echo e($course->id); ?>">
                                        <input type="hidden" name="student_id" value="<?php echo e($s->id); ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-modern text-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                <?php else: ?>
                                    <small class="text-muted">Non noté</small>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <p class="text-muted small text-center py-3"><i class="bi bi-inbox me-1"></i>Aucun étudiant inscrit.</p>
        <?php endif; ?>
    </div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Ghita\OneDrive\Bureau\ecole-app\resources\views/teacher/grades.blade.php ENDPATH**/ ?>