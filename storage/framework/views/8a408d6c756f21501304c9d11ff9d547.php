<!doctype html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>SmartClass - Plateforme de Gestion Scolaire</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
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
            overflow-x: hidden;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: saturate(180%) blur(20px);
            border-bottom: 1px solid var(--border);
            padding: 1rem 0;
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.25rem;
            color: var(--primary) !important;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .navbar-brand i {
            color: var(--secondary);
            font-size: 1.4rem;
        }
        .nav-link {
            color: var(--text-muted) !important;
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            transition: color 0.2s;
        }
        .nav-link:hover { color: var(--secondary) !important; }

        .hero {
            padding: 5rem 0 3rem;
            text-align: center;
        }
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.4rem 1rem;
            background: linear-gradient(135deg, rgba(59,130,246,0.1), rgba(99,102,241,0.1));
            border: 1px solid rgba(59,130,246,0.2);
            border-radius: 50px;
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--secondary);
            margin-bottom: 1.5rem;
        }
        .hero-title {
            font-size: clamp(2rem, 5vw, 3.5rem);
            font-weight: 700;
            color: var(--primary);
            line-height: 1.1;
            margin-bottom: 1rem;
            letter-spacing: -0.02em;
        }
        .hero-subtitle {
            font-size: 1.125rem;
            color: var(--text-muted);
            max-width: 600px;
            margin: 0 auto 2.5rem;
        }

        .btn-primary-modern {
            background: var(--primary);
            color: white;
            border: none;
            padding: 0.875rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        .btn-primary-modern:hover {
            background: var(--primary-light);
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
            color: white;
        }
        .btn-outline-modern {
            background: transparent;
            color: var(--primary);
            border: 2px solid var(--border);
            padding: 0.875rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        .btn-outline-modern:hover {
            border-color: var(--secondary);
            color: var(--secondary);
            background: rgba(59,130,246,0.05);
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            max-width: 1200px;
            margin: 3rem auto 0;
            padding: 0 1rem;
        }
        .feature-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 2rem;
            text-align: left;
            transition: all 0.3s;
            cursor: pointer;
        }
        .feature-card:hover {
            border-color: var(--secondary);
            box-shadow: var(--shadow-lg);
            transform: translateY(-4px);
        }
        .feature-card.locked {
            opacity: 0.9;
        }
        .feature-card.locked:hover {
            border-color: var(--accent);
        }
        .feature-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.25rem;
            font-size: 1.25rem;
        }
        .feature-icon.blue { background: rgba(59,130,246,0.1); color: var(--secondary); }
        .feature-icon.green { background: rgba(34,197,94,0.1); color: #22c55e; }
        .feature-icon.purple { background: rgba(139,92,246,0.1); color: #8b5cf6; }
        .feature-icon.orange { background: rgba(249,115,22,0.1); color: #f97316; }
        .feature-card.locked .feature-icon {
            background: rgba(148,163,184,0.1);
            color: var(--text-muted);
        }
        .feature-title {
            font-weight: 600;
            font-size: 1.125rem;
            color: var(--primary);
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .feature-desc {
            color: var(--text-muted);
            font-size: 0.95rem;
            margin-bottom: 1rem;
        }
        .feature-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            font-size: 0.75rem;
            font-weight: 500;
            padding: 0.25rem 0.75rem;
            border-radius: 50px;
            background: rgba(245,158,11,0.1);
            color: #f59e0b;
        }
        .feature-card.locked .feature-badge {
            background: rgba(148,163,184,0.1);
            color: var(--text-muted);
        }

        /* ===== STATS SECTION ===== */
        .stats-section {
            padding: 3rem 0;
            background: var(--surface);
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            max-width: 1000px;
            margin: 0 auto;
            text-align: center;
        }
        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 0.25rem;
        }
        .stat-label {
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .modal-content {
            border: none;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
        }
        .modal-header {
            border-bottom: 1px solid var(--border);
            padding: 1.5rem 2rem;
        }
        .modal-title {
            font-weight: 600;
            color: var(--primary);
            font-size: 1.25rem;
        }
        .modal-body {
            padding: 2rem;
        }
        .modal-lock {
            width: 64px;
            height: 64px;
            border-radius: 16px;
            background: linear-gradient(135deg, rgba(245,158,11,0.1), rgba(249,115,22,0.1));
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            color: #f59e0b;
            font-size: 1.5rem;
        }

        .footer {
            padding: 3rem 0 2rem;
            text-align: center;
            color: var(--text-muted);
            font-size: 0.9rem;
        }
        .footer a {
            color: var(--secondary);
            text-decoration: none;
        }
        .footer a:hover { text-decoration: underline; }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate { animation: fadeInUp 0.6s ease forwards; }
        .animate-delay-1 { animation-delay: 0.1s; opacity: 0; }
        .animate-delay-2 { animation-delay: 0.2s; opacity: 0; }
        .animate-delay-3 { animation-delay: 0.3s; opacity: 0; }

        @media (max-width: 768px) {
            .hero { padding: 3rem 0 2rem; }
            .hero-title { font-size: 2rem; }
            .features-grid { grid-template-columns: 1fr; }
            .feature-card { padding: 1.5rem; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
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
                            <a class="btn btn-primary-modern" href="<?php echo e(route('register')); ?>">
                                <i class="bi bi-person-plus"></i> Inscription
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <?php echo e(Auth::user()->name); ?>

                            </a>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow">
                                <li><a class="dropdown-item" href="<?php echo e(route('dashboard')); ?>">Dashboard</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item" href="<?php echo e(route('logout')); ?>" 
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        Déconnexion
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

    <!-- Section -->
    <section class="hero">
        <div class="container">
            <div class="animate">
                <span class="hero-badge">
                    <i class="bi bi-stars"></i>
                    Nouvelle plateforme 2025
                </span>
            </div>
            <h1 class="hero-title animate animate-delay-1">
                Gestion scolaire<br>
                <span style="color: var(--secondary);">Simplifiée & Intelligente</span>
            </h1>
            <p class="hero-subtitle animate animate-delay-2">
                Une plateforme complète pour administrateurs, enseignants, étudiants et parents. 
                Suivez les cours, les notes et la progression en temps réel.
            </p>
            <div class="d-flex flex-wrap justify-content-center gap-3 animate animate-delay-3">
                <?php if(auth()->guard()->guest()): ?>
                    <a href="<?php echo e(route('login')); ?>" class="btn btn-primary-modern">
                        <i class="bi bi-box-arrow-in-right"></i> Se connecter
                    </a>
                    <a href="<?php echo e(route('register')); ?>" class="btn btn-outline-modern">
                        <i class="bi bi-person-plus"></i> Créer un compte
                    </a>
                <?php else: ?>
                    <a href="<?php echo e(route('dashboard')); ?>" class="btn btn-primary-modern">
                        <i class="bi bi-speedometer2"></i> Mon espace
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="container pb-5">
        <div class="features-grid">
            <div class="feature-card animate" onclick="handleFeatureClick('courses')">
                <div class="feature-icon blue">
                    <i class="bi bi-journal-bookmark"></i>
                </div>
                <h3 class="feature-title">Gestion des cours</h3>
                <p class="feature-desc">Accédez à vos programmes, ressources pédagogiques et planning de cours en un seul endroit.</p>
                <span class="feature-badge"><i class="bi bi-unlock"></i> Accès libre</span>
            </div>

            <div class="feature-card locked animate animate-delay-1" onclick="handleFeatureClick('grades')">
                <div class="feature-icon green">
                    <i class="bi bi-lock"></i>
                </div>
                <h3 class="feature-title">
                    Notes & Évaluations
                    <span class="feature-badge ms-2"><i class="bi bi-lock"></i> Réservé</span>
                </h3>
                <p class="feature-desc">Consultez vos notes et commentaires des enseignants. Suivi personnalisé de votre progression.</p>
            </div>

            <div class="feature-card locked animate animate-delay-2" onclick="handleFeatureClick('parents')">
                <div class="feature-icon purple">
                    <i class="bi bi-lock"></i>
                </div>
                <h3 class="feature-title">
                    Espace Parents
                    <span class="feature-badge ms-2"><i class="bi bi-lock"></i> Réservé</span>
                </h3>
                <p class="feature-desc">Suivez la scolarité de vos enfants : notes, absences, emplois du temps et communications avec l'école.</p>
            </div>

            <div class="feature-card animate animate-delay-3" onclick="showInfoModal()">
                <div class="feature-icon orange">
                    <i class="bi bi-shield-check"></i>
                </div>
                <h3 class="feature-title">Sécurité & Confidentialité</h3>
                <p class="feature-desc">Vos données sont protégées par un chiffrement de bout en bout et conformes au RGPD.</p>
                <span class="feature-badge" style="background: rgba(34,197,94,0.1); color: #22c55e;">
                    <i class="bi bi-check-circle"></i> Certifié
                </span>
            </div>
        </div>
    </section>

    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="animate">
                    <div class="stat-value">500+</div>
                    <div class="stat-label">Étudiants</div>
                </div>
                <div class="animate animate-delay-1">
                    <div class="stat-value">50+</div>
                    <div class="stat-label">Enseignants</div>
                </div>
                <div class="animate animate-delay-2">
                    <div class="stat-value">20+</div>
                    <div class="stat-label">Matières</div>
                </div>
                <div class="animate animate-delay-3">
                    <div class="stat-value">99.9%</div>
                    <div class="stat-label">Disponibilité</div>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <p class="mb-2">
                © <?php echo e(date('Y')); ?> SmartClass. Tous droits réservés.
            </p>
            <p class="mb-0">
                <a href="#">Mentions légales</a> • 
                <a href="#" onclick="openContactModal(); return false;">Contact</a> • 
                <a href="#">Support</a>
            </p>
        </div>
    </footer>

    <div class="modal fade" id="authModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center py-4">
                    <div class="modal-lock">
                        <i class="bi bi-lock-fill"></i>
                    </div>
                    <h5 class="modal-title mb-2">Accès réservé</h5>
                    <p class="text-muted mb-4" id="modalFeatureText">
                        Cette fonctionnalité nécessite un compte utilisateur.
                    </p>
                    <?php if(auth()->guard()->guest()): ?>
                    <div class="d-grid gap-2 d-sm-flex justify-content-center">
                        <a href="<?php echo e(route('login')); ?>" class="btn btn-primary-modern">
                            <i class="bi bi-box-arrow-in-right"></i> Se connecter
                        </a>
                        <a href="<?php echo e(route('register')); ?>" class="btn btn-outline-modern">
                            <i class="bi bi-person-plus"></i> S'inscrire
                        </a>
                    </div>
                    <?php else: ?>
                    <a href="<?php echo e(route('dashboard')); ?>" class="btn btn-primary-modern w-100">
                        <i class="bi bi-speedometer2"></i> Accéder à mon espace
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="infoModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Sécurité des données 🔐</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="p-3 rounded-3" style="background: var(--background);">
                                <i class="bi bi-shield-check text-success fs-4"></i>
                                <h6 class="mt-2 mb-1 fw-semibold">Chiffrement SSL</h6>
                                <small class="text-muted">Données protégées en transit</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded-3" style="background: var(--background);">
                                <i class="bi bi-fingerprint text-primary fs-4"></i>
                                <h6 class="mt-2 mb-1 fw-semibold">Authentification</h6>
                                <small class="text-muted">Accès sécurisé par mot de passe</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded-3" style="background: var(--background);">
                                <i class="bi bi-file-earmark-check text-info fs-4"></i>
                                <h6 class="mt-2 mb-1 fw-semibold">Conformité RGPD</h6>
                                <small class="text-muted">Respect de votre vie privée</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded-3" style="background: var(--background);">
                                <i class="bi bi-cloud-check text-warning fs-4"></i>
                                <h6 class="mt-2 mb-1 fw-semibold">Sauvegardes</h6>
                                <small class="text-muted">Backup automatique quotidien</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-primary-modern w-100" data-bs-dismiss="modal">
                        Compris
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="contactModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header" style="background: var(--primary); color: white; border-radius: var(--radius-lg) var(--radius-lg) 0 0;">
                    <h5 class="modal-title">Nous contacter 📞</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="d-flex align-items-center gap-3 p-3 rounded-3" style="background: var(--background);">
                                <div class="p-2 rounded-2" style="background: var(--secondary); color: white;">
                                    <i class="bi bi-envelope"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Email</small>
                                    <a href="mailto:contact@smartclass.ma" class="text-decoration-none fw-medium">contact@smartclass.ma</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex align-items-center gap-3 p-3 rounded-3" style="background: var(--background);">
                                <div class="p-2 rounded-2" style="background: #22c55e; color: white;">
                                    <i class="bi bi-telephone"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Téléphone</small>
                                    <a href="tel:+212783983334" class="text-decoration-none fw-medium">+212 7 83 98 33 34</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex align-items-center gap-3 p-3 rounded-3" style="background: var(--background);">
                                <div class="p-2 rounded-2" style="background: #f97316; color: white;">
                                    <i class="bi bi-geo-alt"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Adresse</small>
                                    <span class="fw-medium">Dakhla, Maroc</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Animation au scroll
        document.addEventListener('DOMContentLoaded', () => {
            const animateElements = document.querySelectorAll('.animate');
            animateElements.forEach(el => {
                el.style.opacity = '1';
            });
        });

        // Modal authentification
        function handleFeatureClick(feature) {
            <?php if(auth()->guard()->guest()): ?>
                const texts = {
                    'courses': 'Accédez à vos cours après connexion.',
                    'grades': 'Vos notes sont disponibles dans votre espace personnel.',
                    'parents': 'Suivez la scolarité de vos enfants après authentification.'
                };
                document.getElementById('modalFeatureText').textContent = texts[feature] || texts['courses'];
                new bootstrap.Modal(document.getElementById('authModal')).show();
            <?php else: ?>
                window.location.href = "<?php echo e(route('dashboard')); ?>";
            <?php endif; ?>
        }

        function showInfoModal() {
            new bootstrap.Modal(document.getElementById('infoModal')).show();
        }

        function openContactModal() {
            new bootstrap.Modal(document.getElementById('contactModal')).show();
        }

        document.querySelectorAll('.feature-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.borderColor = 'var(--secondary)';
            });
            card.addEventListener('mouseleave', function() {
                this.style.borderColor = 'var(--border)';
            });
        });
    </script>
</body>
</html><?php /**PATH C:\Users\Ghita\OneDrive\Bureau\ecole-app\resources\views/welcome.blade.php ENDPATH**/ ?>