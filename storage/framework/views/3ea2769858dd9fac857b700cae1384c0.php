<!doctype html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'SmartClass'); ?></title>
    
    <!-- 🔹 FAVICON (À AJOUTER ICI) 🔹 -->
    <link rel="icon" type="image/x-icon" href="<?php echo e(asset('favicon.ico')); ?>">
    <link rel="shortcut icon" type="image/x-icon" href="<?php echo e(asset('favicon.ico')); ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo e(asset('favicon.png')); ?>">
    <link rel="icon" type="image/png" sizes="64x64" href="<?php echo e(asset('favicon.png')); ?>">
    <!-- 🔹 FIN FAVICON 🔹 -->
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <style>
        :root {
            --primary: #0f172a;
            --primary-light: #1e293b;
            --secondary: #3b82f6;
            --accent: #6366f1;
            --background: #f8fafc;
            --surface: #ffffff;
            --text: #0f172a;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --shadow: 0 1px 3px rgba(0,0,0,0.1), 0 1px 2px rgba(0,0,0,0.06);
            --shadow-lg: 0 10px 40px -10px rgba(0,0,0,0.15);
            --radius: 16px;
            --radius-lg: 24px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--background);
            color: var(--text);
            line-height: 1.6;
            min-height: 100vh;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: saturate(180%) blur(20px);
            border-bottom: 1px solid var(--border);
            padding: 0.75rem 0;
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.125rem;
            color: var(--primary) !important;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .navbar-brand i { color: var(--secondary); font-size: 1.25rem; }
        .nav-link {
            color: var(--text-muted) !important;
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            transition: color 0.2s;
        }
        .nav-link:hover { color: var(--secondary) !important; }
        .dropdown-menu {
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow-lg);
        }
        .dropdown-item { padding: 0.5rem 1rem; transition: all 0.2s; }
        .dropdown-item:hover { background: rgba(59,130,246,0.1); color: var(--secondary); }

        .main-content { padding: 2rem 0; min-height: calc(100vh - 200px); }
        .container { max-width: 1200px; }

        .card-modern {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.5rem;
            box-shadow: var(--shadow);
            transition: all 0.2s;
        }
        .card-modern:hover { border-color: var(--secondary); box-shadow: var(--shadow-lg); }
        .card-header-modern {
            padding-bottom: 1rem;
            margin-bottom: 1rem;
            border-bottom: 1px solid var(--border);
        }
        .card-title {
            font-weight: 600;
            font-size: 1.125rem;
            color: var(--primary);
            margin: 0;
        }

        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.25rem;
            text-align: center;
            transition: all 0.2s;
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-lg); }
        .stat-icon {
            width: 48px; height: 48px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 0.75rem;
            font-size: 1.25rem;
        }
        .stat-icon.blue { background: rgba(59,130,246,0.1); color: var(--secondary); }
        .stat-icon.green { background: rgba(34,197,94,0.1); color: #22c55e; }
        .stat-icon.cyan { background: rgba(6,182,212,0.1); color: #06b6d4; }
        .stat-icon.orange { background: rgba(249,115,22,0.1); color: #f97316; }
        .stat-value { font-size: 1.5rem; font-weight: 700; color: var(--primary); margin-bottom: 0.25rem; }
        .stat-label { color: var(--text-muted); font-size: 0.875rem; }

        .form-label { font-weight: 500; color: var(--primary); font-size: 0.875rem; margin-bottom: 0.5rem; }
        .form-control, .form-select {
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 0.75rem 1rem;
            font-size: 0.95rem;
            transition: all 0.2s;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--secondary);
            box-shadow: 0 0 0 3px rgba(59,130,246,0.15);
            outline: none;
        }
        .form-control.is-invalid { border-color: #ef4444; box-shadow: 0 0 0 3px rgba(239,68,68,0.15); }
        .invalid-feedback { font-size: 0.8rem; color: #ef4444; }

        .btn-primary-modern {
            background: var(--primary);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        .btn-primary-modern:hover {
            background: var(--primary-light);
            transform: translateY(-1px);
            box-shadow: var(--shadow-lg);
            color: white;
        }
        .btn-outline-modern {
            background: transparent;
            color: var(--primary);
            border: 1px solid var(--border);
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.2s;
        }
        .btn-outline-modern:hover {
            border-color: var(--secondary);
            color: var(--secondary);
            background: rgba(59,130,246,0.05);
        }
        .btn-sm { padding: 0.5rem 1rem; font-size: 0.875rem; border-radius: 10px; }

        .table-modern {
            background: var(--surface);
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow);
        }
        .table-modern thead {
            background: var(--primary);
            color: white;
        }
        .table-modern th {
            font-weight: 600;
            font-size: 0.875rem;
            padding: 1rem;
            border: none;
        }
        .table-modern td {
            padding: 1rem;
            border-bottom: 1px solid var(--border);
            font-size: 0.95rem;
        }
        .table-modern tr:last-child td { border-bottom: none; }
        .table-modern tr:hover { background: rgba(59,130,246,0.03); }

        .badge-modern {
            padding: 0.35rem 0.75rem;
            border-radius: 50px;
            font-weight: 500;
            font-size: 0.75rem;
        }
        .badge-admin { background: rgba(239,68,68,0.1); color: #ef4444; }
        .badge-teacher { background: rgba(6,182,212,0.1); color: #06b6d4; }
        .badge-student { background: rgba(34,197,94,0.1); color: #22c55e; }
        .badge-parent { background: rgba(249,115,22,0.1); color: #f97316; }
        .badge-success { background: rgba(34,197,94,0.1); color: #22c55e; }
        .badge-warning { background: rgba(245,158,11,0.1); color: #f59e0b; }
        .badge-danger { background: rgba(239,68,68,0.1); color: #ef4444; }
        .badge-secondary { background: rgba(148,163,184,0.1); color: #64748b; }

        .alert-modern {
            border: none;
            border-radius: var(--radius);
            padding: 1rem 1.25rem;
            font-size: 0.95rem;
        }
        .alert-success { background: rgba(34,197,94,0.1); color: #166534; }
        .alert-danger { background: rgba(239,68,68,0.1); color: #991b1b; }

        .footer {
            padding: 2.5rem 0 1.5rem;
            background: var(--surface);
            border-top: 1px solid var(--border);
            margin-top: 3rem;
        }
        .footer h6 {
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 1rem;
            font-size: 0.95rem;
        }
        .footer a {
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.2s;
        }
        .footer a:hover { color: var(--secondary); }
        .footer-bottom {
            text-align: center;
            padding-top: 1.5rem;
            margin-top: 2rem;
            border-top: 1px solid var(--border);
            color: var(--text-muted);
            font-size: 0.875rem;
        }

        .modal-content {
            border: none;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
        }
        .modal-header {
            border-bottom: 1px solid var(--border);
            padding: 1.25rem 1.5rem;
        }
        .modal-title { font-weight: 600; color: var(--primary); }
        .modal-body { padding: 1.5rem; }
        .modal-footer { border-top: 1px solid var(--border); padding: 1rem 1.5rem; }

        .avatar {
            width: 40px; height: 40px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.9rem;
            color: white;
        }
        .avatar-blue { background: linear-gradient(135deg, #3b82f6, #6366f1); }
        .avatar-green { background: linear-gradient(135deg, #22c55e, #10b981); }
        .avatar-orange { background: linear-gradient(135deg, #f97316, #f59e0b); }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .animate { animation: fadeIn 0.4s ease forwards; }
        .animate-delay-1 { animation-delay: 0.1s; opacity: 0; }
        .animate-delay-2 { animation-delay: 0.2s; opacity: 0; }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .main-content { padding: 1rem 0; }
            .card-modern { padding: 1.25rem; }
            .table-responsive { font-size: 0.9rem; }
            .stat-card { padding: 1rem; }
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="<?php echo e(url('/')); ?>">
                <img src="<?php echo e(asset('images/logo.png')); ?>" alt="SmartClass Logo" 
                    style="height:40px;width:auto;margin-right:0.5rem">
                <span>SmartClass</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-center gap-2">
                    <?php if(auth()->guard()->guest()): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('login')); ?>">Connexion</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-primary-modern btn-sm" href="<?php echo e(route('register')); ?>">
                                <i class="bi bi-person-plus"></i> Inscription
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <?php echo e(Auth::user()->name); ?>

                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="<?php echo e(route('dashboard')); ?>">Dashboard</a></li>

                                <!-- Pour l'absence -->
                                <?php if(Auth::user()->role === 'student' || Auth::user()->role === 'parent'): ?>
                                    <li><a class="dropdown-item" href="<?php echo e(route('absences.index')); ?>">
                                        <i class="bi bi-calendar-x me-2"></i>Mes absences
                                    </a></li>
                                <?php endif; ?>
                                
                                <?php if(Auth::user()->role === 'admin'): ?>
                                    <li><a class="dropdown-item" href="<?php echo e(route('admin.absences.index')); ?>">
                                        <i class="bi bi-clipboard-check me-2"></i>Valider absences
                                    </a></li>
                                <?php endif; ?>
                                <?php if(Auth::user()->role === 'teacher'): ?>
                                    <li><a class="dropdown-item" href="<?php echo e(route('absences.index')); ?>">
                                        <i class="bi bi-calendar-x me-2"></i>Mes absences
                                    </a></li>
                                <?php endif; ?>

                                <li><hr class="dropdown-divider"></li>

                                <li>
                                    <a class="dropdown-item" href="<?php echo e(route('logout')); ?>" 
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="bi bi-box-arrow-right me-2"></i>Déconnexion
                                    </a>
                                </li>

                            </ul>
                            <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" class="d-none"><?php echo csrf_field(); ?></form>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <main class="main-content">
        <div class="container">
            <?php if(session('success')): ?>
                <div class="alert-modern alert-success mb-4">
                    <i class="bi bi-check-circle me-2"></i><?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>
            <?php if(session('error')): ?>
                <div class="alert-modern alert-danger mb-4">
                    <i class="bi bi-exclamation-circle me-2"></i><?php echo e(session('error')); ?>

                </div>
            <?php endif; ?>
            <?php if($errors->any()): ?>
                <div class="alert-modern alert-danger mb-4">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    <strong>Erreurs :</strong>
                    <ul class="mb-0 mt-2">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <div class="row g-4">

                <div class="col-lg-4 col-md-6">
                    <h6><i class="bi bi-mortarboard-fill me-2"></i>SmartClass</h6>
                    <p class="text-muted small mb-3">Plateforme de gestion scolaire intelligente pour les écoles publics et privées au Maroc.</p>
                    <div class="d-flex gap-2">
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-instagram"></i></a>
                        <a href="https://www.linkedin.com/in/ghita-el-hajli-973863340/"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6">
                    <h6>Liens</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="<?php echo e(url('/')); ?>">Accueil</a></li>
                        <li class="mb-2"><a href="<?php echo e(route('login')); ?>">Connexion</a></li>
                        <li class="mb-2"><a href="<?php echo e(route('register')); ?>">Inscription</a></li>
                        <li class="mb-2"><a href="#" onclick="openContactModal();return false;">Contact</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h6>Espaces</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a>Admin 👨‍💼</a></li>
                        <li class="mb-2"><a>Enseignants 👨‍🏫</a></li>
                        <li class="mb-2"><a>Étudiants 🎓</a></li>
                        <li class="mb-2"><a>Parents 👨‍👩‍👧</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h6>Contact</h6>
                    <ul class="list-unstyled small text-muted">
                        <li class="mb-2"><i class="bi bi-geo-alt me-2"></i>Dakhla, Maroc</li>
                        <li class="mb-2"><i class="bi bi-envelope me-2"></i>elhajlighitaa@gmail.com</li>
                        <li class="mb-2"><i class="bi bi-telephone me-2"></i>+212 7 83 98 33 34</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                © <?php echo e(date('Y')); ?> SmartClass. Développé par <strong>EL HAJLI Ghita</strong>.
            </div>
        </div>
    </footer>

    <!-- MODALS pour les contacts -->
    <div class="modal fade" id="contactModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title">Contact 📞</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="d-flex align-items-center gap-3 mb-3 p-3 rounded-3" style="background:var(--background)">
                        <div class="p-2 rounded-2" style="background:var(--secondary);color:white"><i class="bi bi-envelope"></i></div>
                        <div>
                            <small class="text-muted d-block">Email</small>
                            <a href="mailto:elhajlighitaa@gmail.com" class="fw-medium text-decoration-none">elhajlighitaa@gmail.com</a>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-3 mb-3 p-3 rounded-3" style="background:var(--background)">
                        <div class="p-2 rounded-2" style="background:#22c55e;color:white"><i class="bi bi-telephone"></i></div>
                        <div>
                            <small class="text-muted d-block">Téléphone</small>
                            <a href="tel:+212783983334" class="fw-medium text-decoration-none">+212 7 83 98 33 34</a>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3 p-3 rounded-3" style="background:var(--background)">
                        <div class="p-2 rounded-2" style="background:#f97316;color:white"><i class="bi bi-geo-alt"></i></div>
                        <div>
                            <small class="text-muted d-block">Adresse</small>
                            <span class="fw-medium">Dakhla, Maroc</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
    <script>
        function openContactModal() { new bootstrap.Modal(document.getElementById('contactModal')).show(); }
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.animate').forEach(el => { el.style.opacity = '1'; });
        });
    </script>
</body>
</html><?php /**PATH C:\Users\Ghita\OneDrive\Bureau\ecole-app\resources\views/layouts/app.blade.php ENDPATH**/ ?>