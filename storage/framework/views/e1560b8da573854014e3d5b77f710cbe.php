
<?php $__env->startSection('title', 'Admin Dashboard'); ?>
<?php $__env->startSection('content'); ?>
    <div class="card-modern mb-4 animate">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h4 class="fw-bold mb-1">Administration</h4>
                <p class="text-muted small mb-0">Gestion complète de l'école</p>
            </div>
            <span class="badge-modern badge-admin">Admin</span>
        </div>
    </div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3 animate">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="bi bi-people"></i></div>
            <div class="stat-value"><?php echo e(\App\Models\User::count()); ?></div>
            <div class="stat-label">Utilisateurs</div>
        </div>
    </div>
    <div class="col-6 col-md-3 animate animate-delay-1">
        <div class="stat-card">
            <div class="stat-icon green"><i class="bi bi-mortarboard"></i></div>
            <div class="stat-value"><?php echo e(\App\Models\User::where('role','student')->count()); ?></div>
            <div class="stat-label">Étudiants</div>
        </div>
    </div>
    <div class="col-6 col-md-3 animate animate-delay-2">
        <div class="stat-card">
            <div class="stat-icon cyan"><i class="bi bi-chalkboard-teacher"></i></div>
            <div class="stat-value"><?php echo e(\App\Models\User::where('role','teacher')->count()); ?></div>
            <div class="stat-label">Enseignants</div>
        </div>
    </div>
    <div class="col-6 col-md-3 animate animate-delay-3">
        <div class="stat-card">
            <div class="stat-icon orange"><i class="bi bi-book"></i></div>
            <div class="stat-value"><?php echo e(\App\Models\Course::count()); ?></div>
            <div class="stat-label">Cours</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Créer cours -->
    <div class="col-lg-6 animate">
        <div class="card-modern h-100">
            <h5 class="card-title mb-4">Créer un cours 📚</h5>
            <form action="<?php echo e(route('admin.course.create')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="mb-3">
                    <label class="form-label">Nom du cours</label>
                    <input type="text" name="name" class="form-control" required placeholder="Ex: Mathématiques">
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Enseignant</label>
                    <select name="teacher_id" class="form-select" required>
                        <?php $__currentLoopData = \App\Models\User::where('role','teacher')->where('is_approved',true)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($t->id); ?>"><?php echo e($t->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary-modern w-100"><i class="bi bi-plus-circle"></i> Créer</button>
            </form>
        </div>
    </div>

    <!-- Affecter étudiant -->
    <div class="col-lg-6 animate animate-delay-1">
        <div class="card-modern h-100">
            <h5 class="card-title mb-4">Affecter un étudiant 🎓</h5>
            <form action="<?php echo e(route('admin.assign')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="mb-3">
                    <label class="form-label">Étudiant</label>
                    <select name="student_id" class="form-select" required>
                        <?php $__currentLoopData = \App\Models\User::where('role','student')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($s->id); ?>"><?php echo e($s->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Cours</label>
                    <select name="course_id" class="form-select" required>
                        <?php $__currentLoopData = \App\Models\Course::all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($c->id); ?>"><?php echo e($c->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary-modern w-100"><i class="bi bi-person-check"></i> Affecter</button>
            </form>
        </div>
    </div>

    <!-- Gestion utilisateurs -->
    <div class="col-12 animate animate-delay-2">
        <div class="card-modern">
            <h5 class="card-title mb-4">Utilisateurs 👥</h5>
            <div class="table-responsive">
                <table class="table table-modern mb-0">
                    <thead>
                        <tr><th>Utilisateur</th><th>Email</th><th>Rôle</th><th>Statut</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td>
                                <?php if($u->photo_path): ?>
                                    <img src="<?php echo e(asset('storage/'.$u->photo_path)); ?>" class="rounded-circle me-2" width="32" height="32" style="object-fit:cover">
                                <?php else: ?>
                                    <span class="avatar avatar-blue me-2"><?php echo e(substr($u->name,0,1)); ?></span>
                                <?php endif; ?>
                                <?php echo e(Str::limit($u->name, 20)); ?>

                            </td>
                            <td class="small"><?php echo e(Str::limit($u->email, 25)); ?></td>
                            <td><span class="badge-modern badge-<?php echo e($u->role); ?>"><?php echo e(ucfirst($u->role)); ?></span></td>
                            
                            <!-- ✅ LIGNE CORRIGÉE ICI -->
                            <td>
                                <?php if($u->is_approved): ?>
                                    <span class="badge-modern badge-success">✓</span>
                                <?php else: ?>
                                    <span class="badge-modern badge-warning">⏳</span>
                                <?php endif; ?>
                            </td>
                            <!-- ✅ FIN LIGNE CORRIGÉE -->
                            
                            <td>
                                <?php if($u->role=='teacher' && !$u->is_approved): ?>
                                    <form action="<?php echo e(route('admin.approve', $u->id)); ?>" method="POST" class="d-inline">
                                        <?php echo csrf_field(); ?> <button class="btn btn-sm btn-outline-modern">✓</button>
                                    </form>
                                <?php endif; ?>
                                <?php if($u->role !== 'admin'): ?>
                                    <form action="<?php echo e(route('admin.user.delete', $u->id)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ?')">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?> <button class="btn btn-sm btn-outline-modern text-danger">🗑</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Ghita\OneDrive\Bureau\ecole-app\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>