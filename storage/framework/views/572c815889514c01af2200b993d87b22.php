<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Riad Dar Zitoun</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500;600;700&family=Jost:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            font-family: 'Jost', sans-serif;
        }

        body {
            min-height: 100vh;
            background-image: url('image.jpeg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.45);
            backdrop-filter: blur(2px);
            z-index: 0;
        }

        .login-card {
            background: rgba(120, 70, 10, 0.18);
            backdrop-filter: blur(22px);
            -webkit-backdrop-filter: blur(22px);
            border: 1px solid rgba(245, 158, 11, 0.25);
            box-shadow:
                0 8px 60px rgba(0, 0, 0, 0.45),
                inset 0 1px 0 rgba(255, 255, 255, 0.08);
        }

        .fingerprint-icon {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.3), rgba(217, 119, 6, 0.15));
            border: 1.5px solid rgba(245, 158, 11, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 0 30px rgba(245, 158, 11, 0.2);
            animation: pulse-ring 2.5s ease-in-out infinite;
        }

        @keyframes pulse-ring {

            0%,
            100% {
                box-shadow: 0 0 20px rgba(245, 158, 11, 0.2);
            }

            50% {
                box-shadow: 0 0 40px rgba(245, 158, 11, 0.45);
            }
        }

        .input-field {
            background: rgba(255, 255, 255, 0.07);
            border: none;
            border-bottom: 1px solid rgba(245, 158, 11, 0.35);
            border-radius: 0;
            color: white;
            padding: 14px 0;
            width: 100%;
            outline: none;
            font-size: 0.9rem;
            letter-spacing: 0.03em;
            transition: border-color 0.3s;
        }

        .input-field::placeholder {
            color: rgba(255, 255, 255, 0.45);
            font-weight: 300;
        }

        .input-field:focus {
            border-bottom-color: #f59e0b;
            background: rgba(255, 255, 255, 0.04);
        }

        .input-wrapper {
            position: relative;
            margin-bottom: 24px;
        }

        .input-label {
            display: block;
            font-size: 0.72rem;
            font-weight: 500;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: rgba(245, 158, 11, 0.85);
            margin-bottom: 4px;
        }

        .btn-signin {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: #1a0a00;
            font-weight: 700;
            font-size: 0.85rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            border: none;
            border-radius: 60px;
            padding: 14px 32px;
            width: 100%;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 20px rgba(245, 158, 11, 0.35);
        }

        .btn-signin:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(245, 158, 11, 0.5);
        }

        .btn-register {
            display: block;
            width: 100%;
            text-align: center;
            border: 1px solid rgba(245, 158, 11, 0.45);
            color: rgba(245, 158, 11, 0.9);
            font-size: 0.82rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            font-weight: 500;
            padding: 11px;
            border-radius: 60px;
            transition: all 0.3s;
            text-decoration: none;
        }

        .btn-register:hover {
            background: rgba(245, 158, 11, 0.12);
            border-color: #f59e0b;
            color: #f59e0b;
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 20px 0;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: rgba(255, 255, 255, 0.12);
        }

        .divider span {
            color: rgba(255, 255, 255, 0.3);
            font-size: 0.7rem;
            letter-spacing: 0.1em;
        }

        .error-box {
            background: rgba(220, 38, 38, 0.15);
            border: 1px solid rgba(220, 38, 38, 0.3);
            border-radius: 8px;
            padding: 10px 14px;
            color: #fca5a5;
            font-size: 0.82rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .toggle-btn {
            position: absolute;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: rgba(255, 255, 255, 0.35);
            padding: 4px;
            transition: color 0.2s;
        }

        .toggle-btn:hover {
            color: #f59e0b;
        }

        .remember-check {
            accent-color: #f59e0b;
            width: 14px;
            height: 14px;
        }

        .title-riad {
            font-family: 'Cormorant Garamond', serif;
            font-weight: 600;
            letter-spacing: 0.04em;
            color: white;
            font-size: 1.6rem;
        }

        .subtitle {
            color: rgba(255, 255, 255, 0.45);
            font-size: 0.78rem;
            letter-spacing: 0.08em;
            font-weight: 300;
        }

        .back-link {
            color: rgba(255, 255, 255, 0.35);
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            text-decoration: none;
            transition: color 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .back-link:hover {
            color: rgba(245, 158, 11, 0.8);
        }

        .legal-text {
            color: rgba(255, 255, 255, 0.3);
            font-size: 0.7rem;
            text-align: center;
            line-height: 1.6;
            margin-top: 16px;
        }

        .legal-text a {
            color: rgba(245, 158, 11, 0.6);
            text-decoration: underline;
            transition: color 0.2s;
        }

        .legal-text a:hover {
            color: #f59e0b;
        }

        /* Fade in animation */
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-card {
            animation: fadeUp 0.6s ease forwards;
        }
    </style>
</head>

<body class="flex items-center justify-center p-4">
    <div class="relative z-10 w-full max-w-sm">

        <!-- Card -->
        <div class="login-card rounded-2xl px-8 py-10">

            <!-- Icon + Title -->
            <div class="text-center mb-8">
                <div class="fingerprint-icon">
                    <i class="fas fa-fingerprint text-3xl text-amber-400"></i>
                </div>
                <h1 class="title-riad mb-1">Riad Dar Zitoun</h1>
                <p class="subtitle">Connexion à votre espace personnel</p>
            </div>

            <!-- Error -->
            <?php if($errors->any()): ?>
                <div class="error-box">
                    <i class="fas fa-exclamation-circle"></i>
                    Identifiants incorrects
                </div>
            <?php endif; ?>

            <!-- Form -->
            <form method="POST" action="<?php echo e(route('login')); ?>">
                <?php echo csrf_field(); ?>

                <div class="input-wrapper">
                    <label class="input-label">Email</label>
                    <input type="email" name="email" value="<?php echo e(old('email')); ?>" placeholder="votre@email.com"
                        required autofocus class="input-field">
                </div>

                <div class="input-wrapper" style="position: relative;">
                    <label class="input-label">Mot de passe</label>
                    <div style="position: relative;">
                        <input type="password" name="password" id="password" placeholder="••••••••" required
                            class="input-field" style="padding-right: 30px;">
                        <button type="button" onclick="togglePassword()" class="toggle-btn">
                            <i id="toggleIcon" class="fas fa-eye text-sm"></i>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between mb-6">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="remember-check rounded">
                        <span style="color: rgba(255,255,255,0.45); font-size: 0.78rem;">Se souvenir de moi</span>
                    </label>
                    <?php if(Route::has('password.request')): ?>
                        <a href="<?php echo e(route('password.request')); ?>"
                            style="color: rgba(245,158,11,0.7); font-size: 0.75rem; text-decoration: none; transition: color 0.2s;"
                            onmouseover="this.style.color='#f59e0b'"
                            onmouseout="this.style.color='rgba(245,158,11,0.7)'">
                            Mot de passe oublié ?
                        </a>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn-signin mb-4">
                    Se connecter
                </button>

                <!-- Legal text like the template -->
                <p class="legal-text">
                    En vous connectant, vous acceptez nos
                    <a href="#">Conditions d'utilisation</a> et notre
                    <a href="#">Politique de confidentialité</a>.
                </p>

                <div class="divider"><span>OU</span></div>

                <a href="<?php echo e(route('register')); ?>" class="btn-register">
                    Créer un compte
                </a>

                <div class="text-center mt-5">
                    <a href="<?php echo e(route('home')); ?>" class="back-link">
                        <i class="fas fa-arrow-left text-xs"></i> Retour à l'accueil
                    </a>
                </div>

            </form>
        </div>

    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('toggleIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</body>

</html>
<?php /**PATH C:\Users\STORE ONE\Downloads\riad\riad\resources\views/auth/login.blade.php ENDPATH**/ ?>