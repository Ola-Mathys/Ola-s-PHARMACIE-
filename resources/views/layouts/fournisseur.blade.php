<!DOCTYPE html>
<html lang="fr" class="{{ session('theme', 'light') === 'dark' ? 'dark' : '' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name') . ' - Espace fournisseur')</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* (mêmes styles que pour le client, mais avec un éventuel ajustement) */
        * { font-family: 'Inter', sans-serif; }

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

        .main-content {
            margin-left: 270px;
            min-height: 100vh;
            background: #f1f5f9;
            transition: background 0.3s ease;
        }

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

        .content { padding: 2rem; transition: background 0.3s ease; }
        .card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
            transition: background 0.3s ease, box-shadow 0.2s, color 0.3s ease;
        }
        .card:hover { box-shadow: 0 4px 20px rgba(0,0,0,0.08); }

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

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .main-content { margin-left: 0; }
            .sidebar.open { transform: translateX(0); }
            .top-bar { flex-wrap: wrap; gap: 0.5rem; }
            .top-bar .page-title h1 { font-size: 1.1rem; }
            .content { padding: 1rem; }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate { animation: fadeInUp 0.5s ease forwards; }

        .dark .main-content { background: #0f172a; }
        .dark .top-bar { background: #1e293b; border-bottom: 1px solid #334155; }
        .dark .top-bar .page-title h1 { color: #f1f5f9; }
        .dark .top-bar .page-title p { color: #94a3b8; }
        .dark .card { background: #1e293b; box-shadow: 0 1px 3px rgba(0,0,0,0.3); color: #e2e8f0; }
        .dark .card:hover { box-shadow: 0 4px 20px rgba(0,0,0,0.5); }
        .dark .btn-outline { color: #94a3b8; border-color: #334155; }
        .dark .btn-outline:hover { background: #1e293b; border-color: #64748b; }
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
    </style>
</head>
<body>

    <!-- ===== SIDEBAR ===== -->
    <div class="sidebar" id="sidebar">
        <div class="logo">
            <i class="fas fa-capsules"></i>
            <div>
                {{ config('app.name') }}
                <span>Espace fournisseur</span>
            </div>
        </div>

        <nav>
            <div class="nav-label">Navigation</div>
            <a href="{{ route('fournisseur.dashboard') }}" class="{{ request()->routeIs('fournisseur.dashboard') ? 'active' : '' }}">
                <i class="fas fa-th-large"></i> Tableau de bord
            </a>
            <a href="{{ route('fournisseur.commandes') }}" class="{{ request()->routeIs('fournisseur.commandes*') ? 'active' : '' }}">
                <i class="fas fa-truck-loading"></i> Mes commandes
            </a>
            <a href="{{ route('fournisseur.profile') }}" class="{{ request()->routeIs('fournisseur.profile*') ? 'active' : '' }}">
                <i class="fas fa-user-circle"></i> Mon profil
            </a>
        </nav>

        <div class="nav-footer">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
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
            <button id="hamburger-btn" class="lg:hidden text-gray-600 dark:text-gray-300 hover:text-gray-800 dark:hover:text-white focus:outline-none mr-2">
                <i class="fas fa-bars text-2xl"></i>
            </button>

            <div class="page-title">
                <h1>@yield('page-title', 'Tableau de bord fournisseur')</h1>
                <p>@yield('page-subtitle', 'Bienvenue dans votre espace fournisseur')</p>
            </div>

            <div class="flex items-center gap-4">
                <!-- THEME TOGGLE -->
                <button id="theme-toggle" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 focus:outline-none">
                    <i class="fas fa-moon text-xl" id="theme-icon"></i>
                </button>

                <!-- AVATAR -->
                <div class="avatar-upload" onclick="document.getElementById('photo-upload').click();">
                    @if(Auth::user()->photo)
                        <img src="{{ asset('storage/avatars/'.Auth::user()->photo) }}" alt="Photo" class="avatar-circle">
                    @else
                        <div class="avatar-placeholder">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                    @endif
                    <span class="user-name">{{ Auth::user()->name }}</span>
                    <form action="{{ route('profile.photo.update') }}" method="POST" enctype="multipart/form-data" style="display:none;">
                        @csrf
                        <input type="file" name="photo" id="photo-upload" accept="image/*" onchange="this.form.submit();">
                    </form>
                </div>
            </div>
        </div>

        <!-- ===== CONTENT ===== -->
        <div class="content">
            @if(session('success'))
                <div class="alert-success">
                    <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert-danger">
                    <i class="fas fa-exclamation-circle mr-2"></i> {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    @stack('scripts')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // (même code JS que pour le client)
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
</html>