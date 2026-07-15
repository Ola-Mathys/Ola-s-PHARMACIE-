<!DOCTYPE html>
<html lang="fr" class="<?php echo e(session('theme', 'light') === 'dark' ? 'dark' : ''); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', config('app.name')); ?></title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        * { font-family: 'Inter', sans-serif; }

        /* ===== SIDEBAR ===== */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 270px;
            height: 100%;
            background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
            transition: all 0.3s ease;
            z-index: 1000;
            overflow-y: auto;
        }
        .sidebar::-webkit-scrollbar { width: 0; }
        .sidebar .logo {
            padding: 2rem 1.5rem 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            color: white;
            font-size: 1.4rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .sidebar .logo i { color: #3b82f6; font-size: 1.8rem; }
        .sidebar .logo span { font-size: 0.7rem; color: #94a3b8; font-weight: 400; display: block; }

        .sidebar nav { padding: 1rem 0.5rem; }
        .sidebar nav .nav-label {
            color: #475569;
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 1rem 1.2rem 0.3rem;
        }
        .sidebar nav a {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding: 0.7rem 1.2rem;
            margin: 0.2rem 0;
            border-radius: 12px;
            color: #94a3b8;
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }
        .sidebar nav a:hover {
            background: rgba(59, 130, 246, 0.12);
            color: white;
        }
        .sidebar nav a.active {
            background: #3b82f6;
            color: white;
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.35);
        }
        .sidebar nav a i { width: 22px; text-align: center; font-size: 1.1rem; }

        .sidebar .nav-footer {
            position: absolute;
            bottom: 0;
            width: 100%;
            padding: 1rem 1.5rem;
            border-top: 1px solid rgba(255,255,255,0.05);
        }
        .sidebar .nav-footer button {
            width: 100%;
            text-align: left;
            padding: 0.7rem 1.2rem;
            border-radius: 12px;
            background: rgba(239, 68, 68, 0.1);
            color: #f87171;
            border: none;
            cursor: pointer;
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 0.8rem;
            font-size: 0.9rem;
        }
        .sidebar .nav-footer button:hover {
            background: rgba(239, 68, 68, 0.2);
            color: #fca5a5;
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            margin-left: 270px;
            min-height: 100vh;
            background: #f1f5f9;
            transition: background 0.3s ease;
        }

        /* ===== TOP BAR ===== */
        .top-bar {
            background: white;
            padding: 0.8rem 2rem;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 999;
            transition: background 0.3s ease, border-color 0.3s ease;
        }
        .top-bar .page-title h1 {
            font-size: 1.3rem;
            font-weight: 700;
            color: #0f172a;
            transition: color 0.3s ease;
        }
        .top-bar .page-title p {
            font-size: 0.85rem;
            color: #64748b;
            transition: color 0.3s ease;
        }

        /* Avatar upload */
        .avatar-upload {
            display: flex;
            flex-direction: column;
            align-items: center;
            cursor: pointer;
            position: relative;
        }
        .avatar-upload .avatar-circle {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #3b82f6;
            transition: 0.3s;
        }
        .avatar-upload .avatar-circle:hover {
            opacity: 0.85;
            transform: scale(1.05);
        }
        .avatar-upload .avatar-placeholder {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #3b82f6;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 1.1rem;
            border: 2px solid #3b82f6;
        }
        .avatar-upload .user-name {
            font-size: 0.7rem;
            color: #1e293b;
            margin-top: 0.15rem;
            font-weight: 500;
            max-width: 80px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            transition: color 0.3s ease;
        }

        /* ===== CONTENT ===== */
        .content { padding: 2rem; transition: background 0.3s ease; }

        /* ===== CARDS ===== */
        .card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
            transition: background 0.3s ease, box-shadow 0.2s, color 0.3s ease;
        }
        .card:hover { box-shadow: 0 4px 20px rgba(0,0,0,0.08); }

        /* ===== STAT CARDS ===== */
        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
            transition: transform 0.2s, box-shadow 0.2s, background 0.3s ease;
            border-left: 4px solid #3b82f6;
        }
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.08);
        }
        .stat-card .number {
            font-size: 2rem;
            font-weight: 700;
            color: #0f172a;
            transition: color 0.3s ease;
        }
        .stat-card .label {
            font-size: 0.85rem;
            color: #64748b;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        .stat-card .icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }
        .stat-card.blue { border-left-color: #3b82f6; }
        .stat-card.green { border-left-color: #10b981; }
        .stat-card.purple { border-left-color: #8b5cf6; }
        .stat-card.red { border-left-color: #ef4444; }

        /* ===== BUTTONS ===== */
        .btn-primary {
            background: #3b82f6;
            color: white;
            padding: 0.5rem 1.5rem;
            border-radius: 10px;
            border: none;
            transition: 0.3s;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 500;
            font-size: 0.9rem;
            text-decoration: none;
        }
        .btn-primary:hover {
            background: #2563eb;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(59,130,246,0.3);
        }
        .btn-success {
            background: #10b981;
            color: white;
            padding: 0.5rem 1.5rem;
            border-radius: 10px;
            border: none;
            transition: 0.3s;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 500;
            font-size: 0.9rem;
            text-decoration: none;
        }
        .btn-success:hover {
            background: #059669;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(16,185,129,0.3);
        }
        .btn-danger {
            background: #ef4444;
            color: white;
            padding: 0.5rem 1.2rem;
            border-radius: 10px;
            border: none;
            transition: 0.3s;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 500;
            font-size: 0.9rem;
            text-decoration: none;
        }
        .btn-danger:hover {
            background: #dc2626;
            transform: translateY(-2px);
        }
        .btn-outline {
            background: transparent;
            color: #64748b;
            padding: 0.5rem 1.2rem;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            transition: 0.3s;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 500;
            font-size: 0.9rem;
            text-decoration: none;
        }
        .btn-outline:hover {
            background: #f8fafc;
            border-color: #94a3b8;
        }

        /* ===== BADGES ===== */
        .badge {
            padding: 0.2rem 0.7rem;
            border-radius: 9999px;
            font-size: 0.7rem;
            font-weight: 600;
            display: inline-block;
        }
        .badge-success { background: #d1fae5; color: #065f46; }
        .badge-danger { background: #fee2e2; color: #991b1b; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-info { background: #dbeafe; color: #1e40af; }

        /* ===== ALERTS ===== */
        .alert-success {
            background: #d1fae5;
            border-left: 4px solid #10b981;
            color: #065f46;
            padding: 0.8rem 1rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
        }
        .alert-danger {
            background: #fee2e2;
            border-left: 4px solid #ef4444;
            color: #991b1b;
            padding: 0.8rem 1rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
        }

        /* ===== TABLES ===== */
        table { width: 100%; border-collapse: collapse; }
        thead tr { background: #f8fafc; border-radius: 12px; }
        thead th {
            padding: 0.7rem 1rem;
            text-align: left;
            font-size: 0.75rem;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        tbody tr { border-bottom: 1px solid #f1f5f9; transition: 0.2s; }
        tbody tr:hover { background: #f8fafc; }
        tbody td { padding: 0.7rem 1rem; font-size: 0.875rem; color: #1e293b; }

        /* ===== FORMULAIRE ===== */
        input, select, textarea {
            width: 100%;
            padding: 0.6rem 1rem;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            transition: 0.3s;
            outline: none;
            font-size: 0.9rem;
        }
        input:focus, select:focus, textarea:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59,130,246,0.12);
        }
        label {
            display: block;
            font-size: 0.8rem;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 0.25rem;
        }

        /* ===== NOTIFICATIONS ===== */
        #notification-dropdown {
            min-width: 340px;
            max-height: 400px;
        }
        #notification-dropdown .notification-item {
            border-left: 3px solid transparent;
        }
        #notification-dropdown .notification-item.unread {
            border-left-color: #3b82f6;
            background: rgba(59, 130, 246, 0.05);
        }
        .dark #notification-dropdown .notification-item.unread {
            background: rgba(59, 130, 246, 0.15);
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .main-content { margin-left: 0; }
            .sidebar.open { transform: translateX(0); }
            .top-bar { flex-wrap: wrap; gap: 0.5rem; }
            .top-bar .page-title h1 { font-size: 1.1rem; }
            .content { padding: 1rem; }
            #notification-dropdown {
                position: fixed;
                top: 60px;
                right: 10px;
                left: 10px;
                width: auto;
                min-width: auto;
            }
        }

        /* ===== ANIMATIONS ===== */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate { animation: fadeInUp 0.5s ease forwards; }

        /* ===== DARK MODE ===== */
        .dark .main-content { background: #0f172a; }
        .dark .top-bar { background: #1e293b; border-bottom: 1px solid #334155; }
        .dark .top-bar .page-title h1 { color: #f1f5f9; }
        .dark .top-bar .page-title p { color: #94a3b8; }
        .dark .card { background: #1e293b; box-shadow: 0 1px 3px rgba(0,0,0,0.3); color: #e2e8f0; }
        .dark .card:hover { box-shadow: 0 4px 20px rgba(0,0,0,0.5); }
        .dark .stat-card { background: #1e293b; box-shadow: 0 1px 3px rgba(0,0,0,0.3); }
        .dark .stat-card .number { color: #f1f5f9; }
        .dark .stat-card .label { color: #94a3b8; }
        .dark .stat-card .icon { background: rgba(59, 130, 246, 0.15); }
        .dark .stat-card.blue { border-left-color: #3b82f6; }
        .dark .stat-card.green { border-left-color: #10b981; }
        .dark .stat-card.purple { border-left-color: #8b5cf6; }
        .dark .stat-card.red { border-left-color: #ef4444; }
        .dark table thead tr { background: #1e293b; }
        .dark table thead th { color: #94a3b8; }
        .dark tbody tr { border-bottom: 1px solid #334155; }
        .dark tbody tr:hover { background: #1e293b; }
        .dark tbody td { color: #e2e8f0; }
        .dark input, .dark select, .dark textarea {
            background: #0f172a;
            border-color: #334155;
            color: #e2e8f0;
        }
        .dark input:focus, .dark select:focus, .dark textarea:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59,130,246,0.2);
        }
        .dark label { color: #e2e8f0; }
        .dark .btn-outline { color: #94a3b8; border-color: #334155; }
        .dark .btn-outline:hover { background: #1e293b; border-color: #64748b; }
        .dark .badge-info { background: #1e293b; color: #93c5fd; }
        .dark .badge-success { background: #1e293b; color: #6ee7b7; }
        .dark .badge-danger { background: #1e293b; color: #fca5a5; }
        .dark .badge-warning { background: #1e293b; color: #fcd34d; }
        .dark .alert-success { background: #1e293b; border-left-color: #10b981; color: #6ee7b7; }
        .dark .alert-danger { background: #1e293b; border-left-color: #ef4444; color: #fca5a5; }
        .dark .sidebar { background: linear-gradient(180deg, #020617 0%, #0f172a 100%); }
        .dark .sidebar .logo { color: #f1f5f9; }
        .dark .sidebar .logo span { color: #64748b; }
        .dark .sidebar nav a { color: #94a3b8; }
        .dark .sidebar nav a:hover { background: rgba(59, 130, 246, 0.15); color: white; }
        .dark .sidebar nav a.active { background: #3b82f6; color: white; }
        .dark .sidebar .nav-label { color: #475569; }
        .dark .sidebar .nav-footer { border-top: 1px solid #334155; }
        .dark .sidebar .nav-footer button { background: rgba(239, 68, 68, 0.15); color: #f87171; }
        .dark .sidebar .nav-footer button:hover { background: rgba(239, 68, 68, 0.25); color: #fca5a5; }
        .dark .avatar-upload .user-name { color: #e2e8f0; }
        .dark #notification-dropdown { background: #1e293b; border-color: #334155; }
        .dark #notification-dropdown .border-b { border-color: #334155; }
        .dark #notification-dropdown .text-gray-700 { color: #e2e8f0; }
        .dark .notification-item:hover { background: rgba(255,255,255,0.05); }
    </style>
</head>
<body>

    <!-- ===== SIDEBAR ===== -->
    <div class="sidebar" id="sidebar">
        <div class="logo">
            <i class="fas fa-capsules"></i>
            <div>
                <?php echo e(config('app.name')); ?>

                <span>Pharmacie professionnelle</span>
            </div>
        </div>

        <nav>
            <div class="nav-label">Navigation</div>
            <a href="<?php echo e(route('dashboard')); ?>" class="<?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
                <i class="fas fa-th-large"></i> Tableau de bord
            </a>

            <?php if(in_array(Auth::user()->role, ['admin', 'pharmacien'])): ?>
                <a href="<?php echo e(route('medicaments.index')); ?>" class="<?php echo e(request()->routeIs('medicaments*') ? 'active' : ''); ?>">
                    <i class="fas fa-pills"></i> Médicaments
                </a>
                <a href="<?php echo e(route('clients.index')); ?>" class="<?php echo e(request()->routeIs('clients*') ? 'active' : ''); ?>">
                    <i class="fas fa-users"></i> Clients
                </a>
                <a href="<?php echo e(route('ventes.index')); ?>" class="<?php echo e(request()->routeIs('ventes*') ? 'active' : ''); ?>">
                    <i class="fas fa-shopping-cart"></i> Ventes
                </a>
                <a href="<?php echo e(route('fournisseurs.index')); ?>" class="<?php echo e(request()->routeIs('fournisseurs*') ? 'active' : ''); ?>">
                    <i class="fas fa-truck"></i> Fournisseurs
                </a>
                <a href="<?php echo e(route('commandes.index')); ?>" class="<?php echo e(request()->routeIs('commandes*') ? 'active' : ''); ?>">
                    <i class="fas fa-truck-loading"></i> Réapprovisionnement
                </a>
            <?php endif; ?>

            <?php if(Auth::user()->role === 'admin'): ?>
                <a href="<?php echo e(route('admin.commandes.index')); ?>" class="<?php echo e(request()->routeIs('admin.commandes*') ? 'active' : ''); ?>">
                    <i class="fas fa-shopping-cart"></i> Commandes clients
                </a>
                <a href="<?php echo e(route('reports.index')); ?>" class="<?php echo e(request()->routeIs('reports*') ? 'active' : ''); ?>">
                    <i class="fas fa-chart-bar"></i> Rapports
                </a>
            <?php endif; ?>

            <div class="nav-label" style="margin-top: 1.5rem;">Compte</div>
            <a href="<?php echo e(route('profile.index')); ?>" class="<?php echo e(request()->routeIs('profile*') ? 'active' : ''); ?>">
                <i class="fas fa-user-circle"></i> Mon Profil
            </a>
        </nav>

        <div class="nav-footer">
            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit">
                    <i class="fas fa-sign-out-alt"></i> Déconnexion
                </button>
            </form>
        </div>
    </div>

    <!-- ===== MAIN CONTENT ===== -->
    <div class="main-content">

        <!-- ===== TOP BAR ===== -->
        <div class="top-bar">
            <!-- BOUTON HAMBURGER (visible sur mobile) -->
            <button id="hamburger-btn" class="lg:hidden text-gray-600 dark:text-gray-300 hover:text-gray-800 dark:hover:text-white focus:outline-none mr-2">
                <i class="fas fa-bars text-2xl"></i>
            </button>

            <div class="page-title">
                <h1><?php echo $__env->yieldContent('page-title', 'Tableau de bord'); ?></h1>
                <p><?php echo $__env->yieldContent('page-subtitle', 'Gestion de pharmacie professionnelle'); ?></p>
            </div>

            <div class="flex items-center gap-4">

                <!-- ===== NOTIFICATIONS ===== -->
                <div class="relative">
                    <button id="notification-toggle" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 focus:outline-none relative">
                        <i class="fas fa-bell text-xl"></i>
                        <span id="notification-badge" class="absolute -top-1 -right-1 bg-red-500 text-white text-xs font-bold rounded-full px-1.5 py-0.5 hidden min-w-[20px] text-center">0</span>
                    </button>

                    <div id="notification-dropdown" class="absolute right-0 mt-2 w-80 bg-white dark:bg-gray-800 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700 hidden z-50 max-h-96 overflow-y-auto">
                        <div class="p-3 border-b border-gray-200 dark:border-gray-700 font-semibold text-gray-700 dark:text-gray-200 flex justify-between items-center">
                            <span>Notifications</span>
                            <span id="notification-count" class="text-xs text-gray-500 dark:text-gray-400"></span>
                        </div>
                        <div id="notification-list" class="divide-y divide-gray-100 dark:divide-gray-700">
                            <!-- Les notifications seront injectées ici -->
                        </div>
                        <div class="p-2 text-center border-t border-gray-200 dark:border-gray-700">
                            <button id="mark-all-read" class="text-sm text-blue-600 dark:text-blue-400 hover:underline">Tout marquer comme lu</button>
                        </div>
                    </div>
                </div>

                <!-- ===== THEME TOGGLE ===== -->
                <button id="theme-toggle" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 focus:outline-none">
                    <i class="fas fa-moon text-xl" id="theme-icon"></i>
                </button>

                <!-- ===== AVATAR ===== -->
                <div class="avatar-upload" onclick="document.getElementById('photo-upload').click();">
                    <?php if(Auth::user()->photo): ?>
                        <img src="<?php echo e(asset('storage/avatars/'.Auth::user()->photo)); ?>" alt="Photo" class="avatar-circle">
                    <?php else: ?>
                        <div class="avatar-placeholder">
                            <?php echo e(strtoupper(substr(Auth::user()->name, 0, 1))); ?>

                        </div>
                    <?php endif; ?>
                    <span class="user-name"><?php echo e(Auth::user()->name); ?></span>
                    <form action="<?php echo e(route('profile.photo.update')); ?>" method="POST" enctype="multipart/form-data" style="display:none;">
                        <?php echo csrf_field(); ?>
                        <input type="file" name="photo" id="photo-upload" accept="image/*" onchange="this.form.submit();">
                    </form>
                </div>

            </div>
        </div>

        <!-- ===== CONTENT ===== -->
        <div class="content">
            <?php if(session('success')): ?>
                <div class="alert-success">
                    <i class="fas fa-check-circle mr-2"></i> <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>
            <?php if(session('error')): ?>
                <div class="alert-danger">
                    <i class="fas fa-exclamation-circle mr-2"></i> <?php echo e(session('error')); ?>

                </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </div>

    </div>

    <?php echo $__env->yieldPushContent('scripts'); ?>

    <!-- ===== JAVASCRIPT ===== -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // =========================================
            // 1. THÈME SOMBRE (Dark Mode)
            // =========================================
            const themeToggle = document.getElementById('theme-toggle');
            const htmlElement = document.documentElement;
            const themeIcon = document.getElementById('theme-icon');

            if (localStorage.getItem('theme') === 'dark') {
                htmlElement.classList.add('dark');
                themeIcon.classList.remove('fa-moon');
                themeIcon.classList.add('fa-sun');
            } else {
                htmlElement.classList.remove('dark');
                themeIcon.classList.remove('fa-sun');
                themeIcon.classList.add('fa-moon');
            }

            themeToggle.addEventListener('click', function() {
                if (htmlElement.classList.contains('dark')) {
                    htmlElement.classList.remove('dark');
                    localStorage.setItem('theme', 'light');
                    themeIcon.classList.remove('fa-sun');
                    themeIcon.classList.add('fa-moon');
                } else {
                    htmlElement.classList.add('dark');
                    localStorage.setItem('theme', 'dark');
                    themeIcon.classList.remove('fa-moon');
                    themeIcon.classList.add('fa-sun');
                }
            });

            // =========================================
            // 2. NOTIFICATIONS
            // =========================================
            const toggleBtn = document.getElementById('notification-toggle');
            const dropdown = document.getElementById('notification-dropdown');
            const badge = document.getElementById('notification-badge');
            const list = document.getElementById('notification-list');
            const markAllBtn = document.getElementById('mark-all-read');
            const notificationCount = document.getElementById('notification-count');

            function loadNotifications() {
                fetch('<?php echo e(route("notifications.index")); ?>')
                    .then(response => response.json())
                    .then(data => {
                        if (data.unreadCount > 0) {
                            badge.classList.remove('hidden');
                            badge.textContent = data.unreadCount;
                            notificationCount.textContent = data.unreadCount + ' non lue(s)';
                        } else {
                            badge.classList.add('hidden');
                            notificationCount.textContent = 'Aucune notification';
                        }

                        list.innerHTML = '';
                        if (data.notifications.length === 0) {
                            list.innerHTML = '<div class="p-4 text-center text-gray-500 dark:text-gray-400">Aucune notification</div>';
                        } else {
                            data.notifications.forEach(notif => {
                                const item = document.createElement('div');
                                const isRead = notif.read_at !== null;
                                item.className = 'notification-item p-3 hover:bg-gray-50 dark:hover:bg-gray-700 cursor-pointer transition ' + (isRead ? '' : 'unread');
                                item.dataset.id = notif.id;
                                item.innerHTML = `
                                    <div class="flex items-start gap-2">
                                        <i class="${notif.data.icon || 'fas fa-bell'} ${notif.data.color || 'text-blue-500'} mt-1 text-sm"></i>
                                        <div class="flex-1">
                                            <p class="text-sm text-gray-800 dark:text-gray-200">${notif.data.message}</p>
                                            <p class="text-xs text-gray-400 mt-1">${new Date(notif.created_at).toLocaleString('fr-FR')}</p>
                                        </div>
                                        ${!isRead ? '<span class="w-2 h-2 bg-blue-500 rounded-full mt-2 flex-shrink-0"></span>' : ''}
                                    </div>
                                `;
                                item.addEventListener('click', function() {
                                    markAsRead(notif.id);
                                    if (notif.data.url) {
                                        window.location.href = notif.data.url;
                                    }
                                });
                                list.appendChild(item);
                            });
                        }
                    })
                    .catch(err => {
                        console.error('Erreur notifications:', err);
                        list.innerHTML = '<div class="p-4 text-center text-red-500">Erreur de chargement</div>';
                    });
            }

            function markAsRead(id) {
                fetch('<?php echo e(route("notifications.mark-read")); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                    },
                    body: JSON.stringify({ id: id })
                }).then(() => {
                    loadNotifications();
                }).catch(err => console.error('Erreur mark as read:', err));
            }

            markAllBtn.addEventListener('click', function(e) {
                e.preventDefault();
                fetch('<?php echo e(route("notifications.mark-read")); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                    },
                    body: JSON.stringify({})
                }).then(() => {
                    loadNotifications();
                }).catch(err => console.error('Erreur mark all read:', err));
            });

            toggleBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                dropdown.classList.toggle('hidden');
                if (!dropdown.classList.contains('hidden')) {
                    loadNotifications();
                }
            });

            document.addEventListener('click', function(e) {
                if (!dropdown.contains(e.target) && e.target !== toggleBtn && !toggleBtn.contains(e.target)) {
                    dropdown.classList.add('hidden');
                }
            });

            loadNotifications();
            setInterval(loadNotifications, 60000);

            // =========================================
            // 3. MENU MOBILE (Hamburger)
            // =========================================
            const hamburgerBtn = document.getElementById('hamburger-btn');
            const sidebar = document.getElementById('sidebar');

            if (hamburgerBtn) {
                hamburgerBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    sidebar.classList.toggle('open');
                });
            }

            document.addEventListener('click', function(e) {
                if (window.innerWidth <= 768) {
                    if (!sidebar.contains(e.target) && e.target !== hamburgerBtn && !hamburgerBtn.contains(e.target)) {
                        sidebar.classList.remove('open');
                    }
                }
            });

            window.addEventListener('resize', function() {
                if (window.innerWidth > 768) {
                    sidebar.classList.remove('open');
                }
            });

        });
    </script>
</body>
</html><?php /**PATH C:\wamp64\www\gestion-pharmacie\resources\views/layouts/app.blade.php ENDPATH**/ ?>