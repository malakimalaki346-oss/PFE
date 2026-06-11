<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e(App\Models\Parametre::get('site_titre', 'Riad Dar Zitoun')); ?> - <?php echo $__env->yieldContent('title', 'Accueil'); ?></title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts -->
    <link href="image.jpg">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        [x-cloak] {
            display: none !important;
        }

        :root {
            --primary: #f59e0b;
            --primary-dark: #d97706;
            --primary-light: #fbbf24;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            transition: all 0.3s ease;
            border-radius: 0.5rem;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(245, 158, 11, 0.4);
        }

        .btn-outline {
            border: 2px solid var(--primary);
            color: var(--primary);
            transition: all 0.3s ease;
            border-radius: 0.5rem;
        }

        .btn-outline:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
        }

        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.2);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in-up {
            animation: fadeInUp 0.8s ease-out;
        }
    </style>

    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<script>
    // Systeme de tarification dynamique
    document.addEventListener('DOMContentLoaded', function() {
        // Configuration des periodes tarifaires
        const periodesTarifaires = [{
                nom: "Basse saison",
                dateDebut: "2026-01-01",
                dateFin: "2026-04-30",
                prixNuitBase: 500,
                supplementAdulte: 100
            },
            {
                nom: "Moyenne saison",
                dateDebut: "2026-05-01",
                dateFin: "2026-06-30",
                prixNuitBase: 650,
                supplementAdulte: 120
            },
            {
                nom: "Haute saison",
                dateDebut: "2026-07-01",
                dateFin: "2026-08-31",
                prixNuitBase: 1000,
                supplementAdulte: 200
            },
            {
                nom: "Basse saison",
                dateDebut: "2026-09-01",
                dateFin: "2026-12-31",
                prixNuitBase: 800,
                supplementAdulte: 150
            }
        ];

        function getPeriodeTarifaire(date) {
            for (let periode of periodesTarifaires) {
                if (date >= periode.dateDebut && date <= periode.dateFin) {
                    return periode;
                }
            }
            return {
                nom: "Tarif standard",
                prixNuitBase: 800,
                supplementAdulte: 150
            };
        }

        function calculerNuits(dateArrivee, dateDepart) {
            const diffTime = Math.abs(dateDepart - dateArrivee);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            return diffDays;
        }

        function calculerPrix(dateArriveeStr, dateDepartStr, adultes, enfants) {
            if (!dateArriveeStr || !dateDepartStr) {
                return null;
            }

            let dateArrivee = new Date(dateArriveeStr);
            let dateDepart = new Date(dateDepartStr);

            if (dateDepart <= dateArrivee) {
                return null;
            }

            let nuits = calculerNuits(dateArrivee, dateDepart);
            let periode = getPeriodeTarifaire(dateArriveeStr);

            let prixBaseTotal = periode.prixNuitBase * nuits;
            let adultesSupp = Math.max(0, adultes - 2);
            let supplementAdulteTotal = adultesSupp * periode.supplementAdulte * nuits;
            let supplementEnfantTotal = enfants * 100 * nuits;
            let total = prixBaseTotal + supplementAdulteTotal + supplementEnfantTotal;

            return {
                total: total,
                prixParNuit: total / nuits,
                nuits: nuits,
                prixBaseParNuit: periode.prixNuitBase,
                supplementAdulteTotal: supplementAdulteTotal,
                supplementEnfantTotal: supplementEnfantTotal,
                periodeNom: periode.nom
            };
        }

        // Initialiser le formulaire de disponibilite
        const dateArrivee = document.getElementById('date_arrivee');
        const dateDepart = document.getElementById('date_depart');
        const adultes = document.getElementById('adultes');
        const enfants = document.getElementById('enfants');
        const bebes = document.getElementById('bebes');

        if (dateArrivee && dateDepart) {
            function updatePrice() {
                const prixResult = document.getElementById('prix_resultat');
                if (!prixResult) return;

                const adultesValue = adultes ? parseInt(adultes.value) || 2 : 2;
                const enfantsValue = enfants ? parseInt(enfants.value) || 0 : 0;

                const result = calculerPrix(
                    dateArrivee.value,
                    dateDepart.value,
                    adultesValue,
                    enfantsValue
                );

                if (result) {
                    let supplementHtml = '';
                    if (result.supplementAdulteTotal > 0) {
                        supplementHtml += '<p class="text-xs text-gray-500 mt-1">+ ' + result
                            .supplementAdulteTotal + ' MAD (supplement adultes)</p>';
                    }
                    if (result.supplementEnfantTotal > 0) {
                        supplementHtml += '<p class="text-xs text-gray-500">+ ' + result.supplementEnfantTotal +
                            ' MAD (supplement enfants)</p>';
                    }

                    prixResult.innerHTML = `
                    <div class="bg-amber-50 border border-amber-200 rounded-lg p-4 mt-4">
                        <div class="text-center">
                            <p class="text-sm text-gray-600">Tarif ${result.periodeNom}</p>
                            <p class="text-3xl font-bold text-amber-600">${result.total} MAD</p>
                            <p class="text-sm text-gray-500">${result.prixParNuit.toFixed(0)} MAD par nuit</p>
                            <p class="text-xs text-gray-400 mt-2">${result.nuits} nuit(s) | Base: ${result.prixBaseParNuit} MAD/nuit</p>
                            ${supplementHtml}
                        </div>
                    </div>
                `;

                    const prixTotalInput = document.getElementById('prix_total_calc');
                    if (prixTotalInput) {
                        prixTotalInput.value = result.total;
                    }
                } else {
                    prixResult.innerHTML = `
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4 mt-4">
                        <p class="text-center text-red-600">La date de depart doit etre apres la date d'arrivee</p>
                    </div>
                `;
                }
            }

            dateArrivee.addEventListener('change', updatePrice);
            dateDepart.addEventListener('change', updatePrice);
            if (adultes) adultes.addEventListener('input', updatePrice);
            if (enfants) enfants.addEventListener('input', updatePrice);
            if (bebes) bebes.addEventListener('input', updatePrice);

            updatePrice();
        }
    });
</script>

<body class="bg-gray-50" x-data="{ mobileMenuOpen: false }">

    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <!-- LOGO FIXE MINIMALISTE -->
                <a href="<?php echo e(route('home')); ?>" class="group">
                    <div class="flex items-center gap-3">
                        <div class="relative">
                            <div
                                class="w-10 h-10 border-2 border-amber-500 rounded-lg flex items-center justify-center group-hover:border-amber-600 transition">
                                <span class="text-amber-500 text-xl group-hover:scale-110 transition transform">✦</span>
                            </div>
                        </div>
                        <div>
                            <div class="text-xl font-light tracking-[0.2em] text-gray-800">RIAD</div>
                            <div class="text-[11px] font-light tracking-[0.15em] text-gray-500 -mt-1">DAR ZITOUN</div>
                        </div>
                    </div>
                    <div class="w-0 h-px bg-amber-400 group-hover:w-full transition-all duration-500 mt-1"></div>
                </a>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <?php if(auth()->guard()->check()): ?>
                        <?php if(auth()->user()->role !== 'admin'): ?>
                            <a href="<?php echo e(route('home')); ?>"
                                class="text-gray-600 hover:text-amber-500 transition font-medium">Accueil</a>
                            <a href="<?php echo e(route('chambres.index')); ?>"
                                class="text-gray-600 hover:text-amber-500 transition font-medium">Chambres</a>
                            <a href="<?php echo e(route('disponibilite.formulaire')); ?>"
                                class="text-gray-600 hover:text-amber-500 transition font-medium">Disponibilites</a>
                        <?php endif; ?>
                    <?php else: ?>
                        <a href="<?php echo e(route('home')); ?>"
                            class="text-gray-600 hover:text-amber-500 transition font-medium">Accueil</a>
                        <a href="<?php echo e(route('chambres.index')); ?>"
                            class="text-gray-600 hover:text-amber-500 transition font-medium">Chambres</a>
                        <a href="<?php echo e(route('disponibilite.formulaire')); ?>"
                            class="text-gray-600 hover:text-amber-500 transition font-medium">Disponibilites</a>
                    <?php endif; ?>

                    <?php if(auth()->guard()->check()): ?>
                        <?php if(auth()->user()->role === 'admin'): ?>
                            <a href="<?php echo e(route('admin.dashboard')); ?>" class="text-amber-600 font-semibold">Admin</a>
                        <?php else: ?>
                            <a href="<?php echo e(route('reservations.mes-reservations')); ?>"
                                class="text-gray-600 hover:text-amber-500 transition font-medium">Mes reservations</a>
                        <?php endif; ?>

                        <!-- MENU UTILISATEUR MODIFIE - UNIQUEMENT DECONNEXION -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" @click.away="open = false"
                                class="flex items-center gap-2 text-gray-700 hover:text-amber-500 transition">
                                <i class="fas fa-user-circle text-xl"></i>
                                <span><?php echo e(auth()->user()->name); ?></span>
                                <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': open }"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 transform scale-95"
                                x-transition:enter-end="opacity-100 transform scale-100"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-100 transform scale-100"
                                x-transition:leave-end="opacity-0 transform scale-95"
                                class="absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-xl z-50 border border-gray-100">
                                <div class="py-2">
                                    <div class="px-4 py-3 border-b border-gray-100">
                                        <p class="text-sm font-semibold text-gray-800"><?php echo e(auth()->user()->name); ?></p>
                                        <p class="text-xs text-gray-500"><?php echo e(auth()->user()->email); ?></p>
                                    </div>
                                    <!-- UNIQUEMENT DECONNEXION -->
                                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit"
                                            class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition">
                                            <i class="fas fa-sign-out-alt w-5 mr-2"></i> Deconnexion
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>"
                            class="text-gray-600 hover:text-amber-500 transition font-medium">Connexion</a>
                    <?php endif; ?>
                </div>

                <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden text-gray-600">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>

            <div x-show="mobileMenuOpen" x-cloak class="md:hidden pb-4 space-y-3">
                <?php if(auth()->guard()->check()): ?>
                    <?php if(auth()->user()->role !== 'admin'): ?>
                        <a href="<?php echo e(route('home')); ?>" class="block text-gray-600 py-2">Accueil</a>
                        <a href="<?php echo e(route('chambres.index')); ?>" class="block text-gray-600 py-2">Chambres</a>
                        <a href="<?php echo e(route('disponibilite.formulaire')); ?>"
                            class="block text-gray-600 py-2">Disponibilites</a>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="<?php echo e(route('home')); ?>" class="block text-gray-600 py-2">Accueil</a>
                    <a href="<?php echo e(route('chambres.index')); ?>" class="block text-gray-600 py-2">Chambres</a>
                    <a href="<?php echo e(route('disponibilite.formulaire')); ?>" class="block text-gray-600 py-2">Disponibilites</a>
                <?php endif; ?>

                <?php if(auth()->guard()->check()): ?>
                    <?php if(auth()->user()->role === 'admin'): ?>
                        <a href="<?php echo e(route('admin.dashboard')); ?>" class="block text-amber-600 py-2">Admin</a>
                    <?php else: ?>
                        <a href="<?php echo e(route('reservations.mes-reservations')); ?>" class="block text-gray-600 py-2">Mes
                            reservations</a>
                    <?php endif; ?>
                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button class="block text-red-600 py-2">Deconnexion</button>
                    </form>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="block text-gray-600 py-2">Connexion</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <main>
        <?php if(session('success')): ?>
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" class="max-w-7xl mx-auto px-4 mt-4">
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow">
                    <div class="flex items-center justify-between">
                        <span><?php echo e(session('success')); ?></span>
                        <button @click="show = false" class="text-green-700"><i class="fas fa-times"></i></button>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" class="max-w-7xl mx-auto px-4 mt-4">
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded shadow">
                    <div class="flex items-center justify-between">
                        <span><?php echo e(session('error')); ?></span>
                        <button @click="show = false" class="text-red-700"><i class="fas fa-times"></i></button>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="max-w-7xl mx-auto px-4 mt-4">
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded shadow">
                    <ul class="list-disc list-inside">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <footer class="bg-gray-900 text-gray-400 mt-20">
        <div class="container mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-bold text-white mb-4">
                        <?php echo e(App\Models\Parametre::get('site_titre', 'Riad Dar Zitoun')); ?></h3>
                    <p class="text-sm leading-relaxed">
                        <?php echo e(App\Models\Parametre::get('site_description', 'Une experience marocaine authentique au coeur de la medina de Marrakech.')); ?>

                    </p>
                    <div class="flex gap-4 mt-4">
                        <?php if($fb = App\Models\Parametre::get('social_facebook')): ?>
                            <a href="<?php echo e($fb); ?>" class="text-gray-400 hover:text-amber-400 transition"><i
                                    class="fab fa-facebook-f"></i></a>
                        <?php endif; ?>
                        <?php if($ig = App\Models\Parametre::get('social_instagram')): ?>
                            <a href="<?php echo e($ig); ?>" class="text-gray-400 hover:text-amber-400 transition"><i
                                    class="fab fa-instagram"></i></a>
                        <?php endif; ?>
                        <?php if($tw = App\Models\Parametre::get('social_instagram')): ?>
                            <a href="<?php echo e($tw); ?>" class="text-gray-400 hover:text-amber-400 transition"><i
                                    class="fab fa-twitter"></i></a>
                        <?php endif; ?>
                    </div>
                </div>
                <div>
                    <h4 class="font-semibold text-white mb-3">Liens rapides</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="<?php echo e(route('chambres.index')); ?>" class="hover:text-amber-400 transition">Nos
                                chambres</a></li>
                        <li><a href="<?php echo e(route('disponibilite.formulaire')); ?>"
                                class="hover:text-amber-400 transition">Verifier disponibilite</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold text-white mb-3">Contact</h4>
                    <ul class="space-y-2 text-sm">
                        <li><i class="fas fa-phone w-5"></i>
                            <?php echo e(App\Models\Parametre::get('contact_telephone', '+212 566 479 830')); ?></li>
                        <li><i class="fas fa-envelope w-5"></i>
                            <?php echo e(App\Models\Parametre::get('contact_email', 'contact@riadzitoun.com')); ?></li>
                        <li><i class="fas fa-map-marker-alt w-5"></i>
                            <?php echo e(App\Models\Parametre::get('contact_adresse', 'Medina, Marrakech, Maroc')); ?></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold text-white mb-3">Horaires</h4>
                    <ul class="space-y-2 text-sm">
                        <li>Reception : 24h/24</li>
                        <li>Check-in : 14h00</li>
                        <li>Check-out : 12h00</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-sm">
                <p>&copy; <?php echo e(date('Y')); ?> <?php echo e(App\Models\Parametre::get('site_titre', 'Riad Dar Zitoun')); ?>. Tous
                    droits reserves.</p>
            </div>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true,
            offset: 100
        });
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>

</html>
<?php /**PATH C:\Users\STORE ONE\Downloads\riad\riad\resources\views/layouts/app.blade.php ENDPATH**/ ?>