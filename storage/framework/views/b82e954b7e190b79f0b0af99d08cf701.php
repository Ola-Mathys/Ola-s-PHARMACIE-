<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e(config('app.name')); ?> - Connexion</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        .login-bg {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #1e3a5f 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }
        .login-card {
            background: rgba(255,255,255,0.98);
            backdrop-filter: blur(20px);
            border-radius: 2rem;
            padding: 2.5rem;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 25px 60px rgba(0,0,0,0.5);
            transition: transform 0.3s ease;
        }
        .login-card:hover { transform: translateY(-4px); }
        .login-card .logo {
            font-size: 2rem;
            font-weight: 800;
            text-align: center;
            color: #0f172a;
            margin-bottom: 0.25rem;
        }
        .login-card .logo i { color: #3b82f6; }
        .login-card .subtitle {
            text-align: center;
            color: #64748b;
            font-size: 0.85rem;
            margin-bottom: 2rem;
        }
        .input-group {
            margin-bottom: 1.2rem;
            position: relative;
        }
        .input-group label {
            display: block;
            font-size: 0.8rem;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 0.3rem;
        }
        .input-group input {
            width: 100%;
            padding: 0.8rem 1rem 0.8rem 2.8rem;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 0.9rem;
            transition: 0.3s;
            background: #f8fafc;
            outline: none;
        }
        .input-group input:focus {
            border-color: #3b82f6;
            background: white;
            box-shadow: 0 0 0 4px rgba(59,130,246,0.12);
        }
        .input-group .icon {
            position: absolute;
            left: 1rem;
            bottom: 0.85rem;
            color: #94a3b8;
            font-size: 1.1rem;
        }
        .btn-login {
            width: 100%;
            padding: 0.8rem;
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 8px 25px rgba(59,130,246,0.35);
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 35px rgba(59,130,246,0.45);
        }
        .register-link {
            text-align: center;
            margin-top: 1.2rem;
            font-size: 0.85rem;
            color: #64748b;
        }
        .register-link a {
            color: #3b82f6;
            font-weight: 600;
            text-decoration: none;
        }
        .register-link a:hover { text-decoration: underline; }
        .alert-error {
            background: #fef2f2;
            border-left: 4px solid #ef4444;
            color: #991b1b;
            padding: 0.7rem 1rem;
            border-radius: 10px;
            margin-bottom: 1.2rem;
            font-size: 0.85rem;
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate { animation: fadeInUp 0.6s ease forwards; }
    </style>
</head>
<body>
    <div class="login-bg">
        <div class="login-card animate">
            <div class="logo">
                <i class="fas fa-capsules mr-2"></i> <?php echo e(config('app.name')); ?>

            </div>
            <p class="subtitle">Connexion à votre espace professionnel</p>

            <?php if($errors->any()): ?>
                <div class="alert-error">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    <?php echo e($errors->first()); ?>

                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('login')); ?>">
                <?php echo csrf_field(); ?>
                <div class="input-group">
                    <label for="email">Adresse email</label>
                    <i class="fas fa-envelope icon"></i>
                    <input type="email" id="email" name="email" placeholder="exemple@pharmacie.com" value="<?php echo e(old('email')); ?>" required autofocus>
                </div>
                <div class="input-group">
                    <label for="password">Mot de passe</label>
                    <i class="fas fa-lock icon"></i>
                    <input type="password" id="password" name="password" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt mr-2"></i> Se connecter
                </button>
            </form>

            <div class="register-link">
                Pas encore de compte ? <a href="<?php echo e(route('register')); ?>">S'inscrire</a>
            </div>
        </div>
    </div>
</body>
</html><?php /**PATH C:\wamp64\www\gestion-pharmacie\resources\views/auth/login.blade.php ENDPATH**/ ?>