<?php $__env->startSection('title', 'Nos chambres'); ?>

<?php $__env->startSection('content'); ?>
    <!-- Page Header -->
    <section class="relative bg-cover bg-center h-64" style="background-image: url('image.jpeg">
        <div class="absolute inset-0 bg-black/50"></div>
        <div class="relative container mx-auto px-4 h-full flex items-center">
            <div>
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-2">Nos chambres</h1>
                <p class="text-white/80 text-lg">Decouvrez notre selection de chambres d'exception</p>
            </div>
        </div>
    </section>

    <!-- Bouton pour afficher le formulaire -->
    <div class="container mx-auto px-4 mt-6">
        <button id="toggleSearchBtn"
            class="bg-amber-600 hover:bg-amber-700 text-white px-6 py-3 rounded-lg font-semibold transition flex items-center gap-2 mx-auto">
            <i class="fas fa-search"></i>
            Rechercher une chambre
        </button>
    </div>

    <!-- Search Filters (cache par defaut) -->
    <div id="searchForm" class="hidden py-8 bg-white shadow-md sticky top-16 z-40 mt-4">
        <div class="container mx-auto px-4">
            <form method="GET" action="<?php echo e(route('chambres.index')); ?>" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Arrivee</label>
                    <input type="date" name="date_arrivee" value="<?php echo e(request('date_arrivee')); ?>"
                        class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500"
                        min="<?php echo e(today()->format('Y-m-d')); ?>">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Depart</label>
                    <input type="date" name="date_depart" value="<?php echo e(request('date_depart')); ?>"
                        class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Adultes</label>
                    <input type="number" name="nb_adultes" value="<?php echo e(request('nb_adultes', 2)); ?>" min="1"
                        class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Enfants (2-12 ans)</label>
                    <input type="number" name="nb_enfants" value="<?php echo e(request('nb_enfants', 0)); ?>" min="0"
                        class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
                    <p class="text-xs text-gray-400 mt-1">Suppl. 100 MAD/enfant/nuit</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Bebes (0-2 ans)</label>
                    <input type="number" name="nb_bebes" value="<?php echo e(request('nb_bebes', 0)); ?>" min="0"
                        class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
                    <p class="text-xs text-green-500 mt-1">Gratuit</p>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="btn-primary w-full py-2 text-white font-semibold">
                        <i class="fas fa-search mr-2"></i> Rechercher
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Results Info -->
    <?php if(request()->anyFilled(['date_arrivee', 'date_depart', 'nb_adultes', 'nb_enfants', 'nb_bebes'])): ?>
        <div class="container mx-auto px-4 mt-6">
            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
                <p class="text-blue-700">
                    <i class="fas fa-info-circle mr-2"></i>
                    Resultats pour votre recherche :
                    <?php if(request('date_arrivee') && request('date_depart')): ?>
                        Du <?php echo e(\Carbon\Carbon::parse(request('date_arrivee'))->format('d/m/Y')); ?>

                        au <?php echo e(\Carbon\Carbon::parse(request('date_depart'))->format('d/m/Y')); ?>

                    <?php endif; ?>
                    <?php if(request('nb_adultes')): ?>
                        | <?php echo e(request('nb_adultes')); ?> adulte(s)
                    <?php endif; ?>
                    <?php if(request('nb_enfants') > 0): ?>
                        | <?php echo e(request('nb_enfants')); ?> enfant(s)
                    <?php endif; ?>
                    <?php if(request('nb_bebes') > 0): ?>
                        | <?php echo e(request('nb_bebes')); ?> bebe(s) gratuit
                    <?php endif; ?>
                </p>
            </div>
        </div>
    <?php endif; ?>

    <!-- Rooms Grid -->
    <section class="py-12 bg-gray-50">
        <div class="container mx-auto px-4">
            <?php if($saisonActive): ?>
                <div class="bg-amber-100 border-l-4 border-amber-500 text-amber-700 p-4 rounded mb-8">
                    <i class="fas fa-calendar-alt mr-2"></i> Saison actuelle : <strong><?php echo e($saisonActive->nom); ?></strong>
                </div>
            <?php endif; ?>

            <?php if($chambres->count() > 0): ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <?php $__currentLoopData = $chambres; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chambre): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $tarif = $chambre->getTarifPourDate(request('date_arrivee') ?? today());
                            $nbAdultes = request('nb_adultes', 2);
                            $nbEnfants = request('nb_enfants', 0);
                            $nbBebes = request('nb_bebes', 0);
                            $totalPersonnes = $nbAdultes + $nbEnfants;
                            $capaciteOk = $totalPersonnes <= $chambre->nb_personnes_max;
                            $nbNuits = 1;
                            if (request('date_arrivee') && request('date_depart')) {
                                $nbNuits = \Carbon\Carbon::parse(request('date_arrivee'))->diffInDays(
                                    request('date_depart'),
                                );
                            }
                            $prixTotal = 0;
                            if ($tarif && $capaciteOk) {
                                $prixTotal = $tarif->calculerMontant($nbNuits, $nbAdultes, $nbEnfants, $nbBebes);
                            }

                            // Construire l'URL de reservation avec tous les parametres
$reservationUrl =
    route('chambres.show', $chambre) .
    '?' .
    http_build_query([
        'date_arrivee' => request('date_arrivee'),
        'date_depart' => request('date_depart'),
        'nb_adultes' => $nbAdultes,
        'nb_enfants' => $nbEnfants,
        'nb_bebes' => $nbBebes,
                                ]);
                        ?>

                        <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition"
                            data-aos="fade-up">
                            <?php if($chambre->photos->first()): ?>
                                <img src="<?php echo e(Storage::url($chambre->photos->first()->chemin)); ?>" alt="<?php echo e($chambre->nom); ?>"
                                    class="w-full h-56 object-cover">
                            <?php else: ?>
                                <div
                                    class="w-full h-56 bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center">
                                    <i class="fas fa-bed text-5xl text-gray-400"></i>
                                </div>
                            <?php endif; ?>
                            <div class="p-5">
                                <h3 class="text-xl font-bold text-gray-800"><?php echo e($chambre->nom); ?></h3>
                                <div class="flex items-center gap-2 mt-1">
                                    <i class="fas fa-users text-amber-500 text-sm"></i>
                                    <span class="text-gray-500 text-sm">Capacite: <?php echo e($chambre->nb_personnes_max); ?>

                                        personnes</span>
                                    <?php if(!$capaciteOk && (request('nb_adultes') || request('nb_enfants'))): ?>
                                        <span class="text-red-500 text-xs ml-2">Capacite depassee</span>
                                    <?php endif; ?>
                                </div>
                                <p class="text-gray-600 text-sm mt-2"><?php echo e(Str::limit($chambre->description, 100)); ?></p>

                                <?php if($tarif): ?>
                                    <div class="mt-4 pt-3 border-t border-gray-100">
                                        <div class="flex justify-between items-center">
                                            <div>
                                                <?php if($prixTotal > 0): ?>
                                                    <span
                                                        class="text-2xl font-bold text-amber-600"><?php echo e(number_format($prixTotal, 0, ',', ' ')); ?></span>
                                                    <span class="text-gray-500"> MAD</span>
                                                    <p class="text-xs text-gray-400">pour <?php echo e($nbNuits); ?> nuit(s)</p>
                                                <?php else: ?>
                                                    <span
                                                        class="text-2xl font-bold text-amber-600"><?php echo e(number_format($tarif->prix_nuit, 0, ',', ' ')); ?></span>
                                                    <span class="text-gray-500"> MAD/nuit</span>
                                                <?php endif; ?>
                                                <?php if($nbEnfants > 0): ?>
                                                    <p class="text-xs text-amber-600">dont <?php echo e($nbEnfants); ?> enfant(s)
                                                    </p>
                                                <?php endif; ?>
                                                <?php if($nbBebes > 0): ?>
                                                    <p class="text-xs text-green-600"><?php echo e($nbBebes); ?> bebe(s)
                                                        gratuit(s)</p>
                                                <?php endif; ?>
                                            </div>
                                            <!-- Bouton RESERVER au lieu de Voir la chambre -->
                                            <a href="<?php echo e($reservationUrl); ?>"
                                                class="btn-primary px-4 py-2 text-white text-sm font-semibold flex items-center gap-2">
                                                <i class="fas fa-calendar-check"></i>
                                                Reserver
                                            </a>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php else: ?>
                <div class="text-center py-12 bg-white rounded-xl shadow">
                    <i class="fas fa-bed text-6xl text-gray-300 mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-600">Aucune chambre disponible</h3>
                    <p class="text-gray-400 mt-2">Veuillez modifier vos criteres de recherche</p>
                    <a href="<?php echo e(route('chambres.index')); ?>" class="inline-block mt-4 text-amber-600 hover:underline">
                        Effacer les filtres
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <?php $__env->startPush('scripts'); ?>
        <script>
            const toggleBtn = document.getElementById('toggleSearchBtn');
            const searchForm = document.getElementById('searchForm');

            if (toggleBtn && searchForm) {
                toggleBtn.addEventListener('click', function() {
                    searchForm.classList.toggle('hidden');
                    if (searchForm.classList.contains('hidden')) {
                        toggleBtn.innerHTML = '<i class="fas fa-search"></i> Rechercher une chambre';
                    } else {
                        toggleBtn.innerHTML = '<i class="fas fa-times"></i> Fermer la recherche';
                    }
                });
            }
        </script>
    <?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\STORE ONE\Downloads\riad\riad\resources\views/chambres/index.blade.php ENDPATH**/ ?>