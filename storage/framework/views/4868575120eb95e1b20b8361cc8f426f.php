<?php $__env->startSection('title', 'Inscription'); ?>
<?php $__env->startSection('content'); ?>

    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card-modern animate">
                <div class="text-center mb-4">
                    <div style="width:64px;height:64px;background:var(--secondary);border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem">
                        <i class="bi bi-person-plus-fill text-white fs-4"></i>
                    </div>
                    <h4 class="fw-bold mb-1">Créer un compte</h4>
                    <p class="text-muted small">Rejoignez SmartClass</p>
                </div>
                <?php if($errors->any()): ?>
                    <div class="alert-modern alert-danger mb-4">
                        <i class="bi bi-exclamation-circle me-2"></i>Veuillez corriger les erreurs ci-dessous.
                    </div>
                <?php endif; ?>
                <form method="POST" action="<?php echo e(route('register')); ?>" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nom</label>
                            <input type="text" name="name" class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('name')); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('email')); ?>" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Rôle</label>
                        <select name="role" class="form-select <?php $__errorArgs = ['role'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="roleSelect" required>
                            <option value="">-- Sélectionnez --</option>
                            <option value="student" <?php echo e(old('role')=='student'?'selected':''); ?>>🎓 Étudiant</option>
                            <option value="teacher" <?php echo e(old('role')=='teacher'?'selected':''); ?>>👨‍🏫 Enseignant</option>
                            <option value="parent" <?php echo e(old('role')=='parent'?'selected':''); ?>>👨‍👩‍👧 Parent</option>
                        </select>
                    </div>
                    <div id="parentField" class="mb-3 p-3 rounded-3" style="background:var(--background);display:none">
                        <label class="form-label">Parent (optionnel)</label>
                        <select name="parent_id" class="form-select">
                            <option value="">-- Aucun --</option>
                            <?php $__currentLoopData = \App\Models\User::where('role','parent')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($p->id); ?>" <?php echo e(old('parent_id')==$p->id?'selected':''); ?>><?php echo e($p->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div id="photoField" class="mb-3 p-3 rounded-3" style="background:var(--background);display:none">
                        <label class="form-label">Photo de profil</label>
                        <input type="file" name="photo" class="form-control" accept="image/*">
                        <small class="text-muted">JPG, PNG, GIF (Max 2MB)</small>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mot de passe</label>
                            <input type="password" name="password" class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Confirmation</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary-modern w-100 mb-3">
                        <i class="bi bi-person-check"></i> Créer mon compte
                    </button>
                </form>
                <div class="text-center">
                    <p class="mb-0 text-muted small">Déjà un compte ? <a href="<?php echo e(route('login')); ?>" class="fw-medium">Se connecter</a></p>
                </div>
            </div>
        </div>
    </div>
    <?php $__env->startPush('scripts'); ?>
        <script>
        document.getElementById('roleSelect').addEventListener('change', function() {
            const show = this.value === 'student';
            document.getElementById('parentField').style.display = show ? 'block' : 'none';
            document.getElementById('photoField').style.display = show ? 'block' : 'none';
        });
        </script>
    <?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Ghita\OneDrive\Bureau\ecole-app\resources\views/auth/register.blade.php ENDPATH**/ ?>