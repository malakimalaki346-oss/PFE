<?php $__env->startSection('title', $chambre->nom); ?>

<?php $__env->startSection('content'); ?>
    <div class="container mx-auto px-4 py-8">
        <!-- Breadcrumb -->
        <nav class="flex mb-8 text-sm">
            <a href="<?php echo e(route('home')); ?>" class="text-gray-500 hover:text-amber-600">Accueil</a>
            <span class="mx-2 text-gray-400">/</span>
            <a href="<?php echo e(route('chambres.index')); ?>" class="text-gray-500 hover:text-amber-600">Chambres</a>
            <span class="mx-2 text-gray-400">/</span>
            <span class="text-gray-800"><?php echo e($chambre->nom); ?></span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column - Images -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <?php if($chambre->photos->count() > 0): ?>
                        <img id="mainImage" src="<?php echo e(Storage::url($chambre->photos->first()->chemin)); ?>"
                            alt="<?php echo e($chambre->nom); ?>" class="w-full h-96 object-cover">
                        <?php if($chambre->photos->count() > 1): ?>
                            <div class="flex gap-2 p-4 overflow-x-auto">
                                <?php $__currentLoopData = $chambre->photos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <button
                                        class="thumbnail-btn w-20 h-20 rounded-lg overflow-hidden hover:opacity-80 transition"
                                        data-image="<?php echo e(Storage::url($photo->chemin)); ?>">
                                        <img src="<?php echo e(Storage::url($photo->chemin)); ?>" alt=""
                                            class="w-full h-full object-cover">
                                    </button>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div
                            class="w-full h-96 bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center">
                            <i class="fas fa-bed text-6xl text-gray-400"></i>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mt-8">
                    <h1 class="text-3xl font-bold text-gray-800"><?php echo e($chambre->nom); ?></h1>
                    <div class="flex items-center gap-4 mt-2">
                        <span class="flex items-center gap-1 text-gray-600">
                            <i class="fas fa-users text-amber-500"></i>
                            Capacite: <?php echo e($chambre->nb_personnes_max); ?> personnes
                        </span>
                    </div>
                    <div class="mt-6">
                        <h2 class="text-xl font-semibold text-gray-800 mb-3">Description</h2>
                        <p class="text-gray-600 leading-relaxed"><?php echo e($chambre->description); ?></p>
                    </div>
                </div>
            </div>

            <!-- Right Column - Booking Form -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-lg p-6 sticky top-24">
                    <h2 class="text-xl font-bold text-gray-800 mb-4">Demander une reservation</h2>

                    <!-- Affichage des erreurs -->
                    <?php if($errors->any()): ?>
                        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded mb-4">
                            <ul class="list-disc list-inside">
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <div class="bg-amber-50 rounded-lg p-4 mb-4">
                        <p class="text-sm text-gray-600" id="periode_label">Tarif pour cette periode</p>
                        <p class="text-3xl font-bold text-amber-600" id="prixBaseParNuit">
                            <?php echo e(number_format($tarifActuel->prix_nuit ?? 800, 0, ',', ' ')); ?> MAD
                        </p>
                        <p class="text-sm text-gray-500">par nuit</p>
                        <p class="text-sm text-gray-500 mt-1" id="supplementAdulteInfo">
                            + <?php echo e(number_format($tarifActuel->prix_personne ?? 150, 0)); ?> MAD par adulte supplementaire par
                            nuit
                        </p>
                        <p class="text-sm text-green-600">Bebes (0-2 ans) gratuits</p>
                        <p class="text-xs text-blue-600 mt-2">Paiement a l'arrivee</p>
                    </div>

                    <!-- Formulaire POST -->
                    <form method="POST" action="<?php echo e(route('reservations.store')); ?>" class="space-y-4" id="reservationForm">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="chambre_id" value="<?php echo e($chambre->id); ?>">
                        <input type="hidden" name="prix_total" id="prix_total_hidden" value="<?php echo e($prixTotal); ?>">

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Date d'arrivee</label>
                            <input type="date" name="date_arrivee" id="date_arrivee"
                                value="<?php echo e(old('date_arrivee', $dateArrivee)); ?>" min="<?php echo e(today()->format('Y-m-d')); ?>"
                                class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500"
                                required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Date de depart</label>
                            <input type="date" name="date_depart" id="date_depart"
                                value="<?php echo e(old('date_depart', $dateDepart)); ?>"
                                class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500"
                                required>
                        </div>

                        <!-- Calendrier des disponibilites -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Calendrier des
                                disponibilites</label>
                            <div class="bg-white rounded-lg shadow p-4 mb-2">
                                <div class="flex justify-between items-center mb-4">
                                    <button type="button" id="prevMonth" class="text-amber-600 hover:text-amber-700">
                                        <i class="fas fa-chevron-left"></i>
                                    </button>
                                    <span id="currentMonth" class="font-semibold text-gray-800"></span>
                                    <button type="button" id="nextMonth" class="text-amber-600 hover:text-amber-700">
                                        <i class="fas fa-chevron-right"></i>
                                    </button>
                                </div>
                                <div class="grid grid-cols-7 gap-1 text-center mb-2">
                                    <div class="font-bold text-red-500 text-sm">Lun</div>
                                    <div class="font-bold text-sm">Mar</div>
                                    <div class="font-bold text-sm">Mer</div>
                                    <div class="font-bold text-sm">Jeu</div>
                                    <div class="font-bold text-sm">Ven</div>
                                    <div class="font-bold text-sm">Sam</div>
                                    <div class="font-bold text-red-500 text-sm">Dim</div>
                                </div>
                                <div id="calendarDays" class="grid grid-cols-7 gap-1 text-center"></div>
                            </div>
                            <p class="text-xs text-gray-500">
                                <span class="inline-block w-3 h-3 bg-green-100 border border-green-300 rounded"></span>
                                Disponible
                                <span class="inline-block w-3 h-3 bg-gray-200 line-through rounded ml-2"></span> Non
                                disponible
                            </p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Adultes</label>
                            <input type="number" name="nb_adultes" id="nb_adultes"
                                value="<?php echo e(old('nb_adultes', $nbAdultes)); ?>" min="1"
                                max="<?php echo e($chambre->nb_personnes_max); ?>"
                                class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500"
                                required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Enfants (2-12 ans) - 100 MAD/enfant/nuit
                            </label>
                            <input type="number" name="nb_enfants" id="nb_enfants"
                                value="<?php echo e(old('nb_enfants', $nbEnfants)); ?>" min="0" max="5"
                                class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Bebes (0-2 ans) - Gratuit
                            </label>
                            <input type="number" name="nb_bebes" id="nb_bebes"
                                value="<?php echo e(old('nb_bebes', $nbBebes)); ?>" min="0" max="3"
                                class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500">
                        </div>

                        <div class="bg-amber-50 rounded-lg p-3">
                            <div class="flex justify-between items-center">
                                <span class="font-semibold">Total estime :</span>
                                <span class="text-2xl font-bold text-amber-600" id="prix_total_affichage">
                                    <?php echo e(number_format($prixTotal, 0, ',', ' ')); ?> MAD
                                </span>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">Pour <span
                                    id="nb_nuits_span"><?php echo e($nbNuits); ?></span> nuit(s)</p>
                            <div id="details_prix" class="text-xs text-gray-500 mt-1"></div>
                        </div>

                        <!-- Coordonnees du client -->
                        <div class="border-t border-gray-200 pt-4 mt-2">
                            <h3 class="font-semibold text-gray-700 mb-3">Vos coordonnees</h3>

                            <div class="space-y-3">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nom complet <span
                                            class="text-red-500">*</span></label>
                                    <input type="text" name="nom_client" value="<?php echo e(old('nom_client')); ?>" required
                                        class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500"
                                        placeholder="Votre nom et prenom">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Email <span
                                            class="text-red-500">*</span></label>
                                    <input type="email" name="email_client" value="<?php echo e(old('email_client')); ?>" required
                                        class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500"
                                        placeholder="votre@email.com">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Telephone</label>
                                    <input type="tel" name="telephone_client" value="<?php echo e(old('telephone_client')); ?>"
                                        class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-500"
                                        placeholder="+212 6XX XXX XXX">
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Notes (optionnel)</label>
                            <textarea name="notes" rows="2" class="w-full border rounded-lg px-4 py-2"
                                placeholder="Precisions sur les enfants, heure d'arrivee..."><?php echo e(old('notes')); ?></textarea>
                        </div>

                        <button type="submit" id="submitBtn"
                            class="btn-primary w-full py-3 text-white font-semibold flex items-center justify-center gap-2">
                            <i class="fas fa-calendar-check"></i>
                            Demander la reservation
                        </button>
                    </form>

                    <div class="mt-6 pt-4 border-t border-gray-100">
                        <h3 class="font-semibold text-gray-700 mb-2">Informations importantes</h3>
                        <ul class="text-sm text-gray-600 space-y-2">
                            <li><i class="fas fa-clock text-green-500 w-5"></i> Confirmation sous 24h</li>
                            <li><i class="fas fa-credit-card text-green-500 w-5"></i> Paiement a l'arrivee</li>
                            <li><i class="fas fa-ban text-green-500 w-5"></i> Annulation gratuite (48h avant)</li>
                            <li><i class="fas fa-baby text-green-500 w-5"></i> Bebes gratuits</li>
                            <li><i class="fas fa-child text-green-500 w-5"></i> Supplement enfants 100 MAD/nuit</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php $__env->startPush('scripts'); ?>
        <script>
            // TARIFS PAR SAISON
            const tarifsParSaison = <?php echo json_encode($tarifsParSaison ?? [], 15, 512) ?>;
            const datesIndisponibles = <?php echo json_encode($datesIndisponibles ?? [], 15, 512) ?>;

            // Elements du formulaire
            const dateArriveeInput = document.getElementById('date_arrivee');
            const dateDepartInput = document.getElementById('date_depart');
            const nbAdultesEl = document.getElementById('nb_adultes');
            const nbEnfantsEl = document.getElementById('nb_enfants');
            const nbBebesEl = document.getElementById('nb_bebes');
            const prixTotalAffichage = document.getElementById('prix_total_affichage');
            const prixTotalHidden = document.getElementById('prix_total_hidden');
            const detailsPrix = document.getElementById('details_prix');
            const nbNuitsSpan = document.getElementById('nb_nuits_span');
            const prixBaseParNuitSpan = document.getElementById('prixBaseParNuit');
            const supplementAdulteInfo = document.getElementById('supplementAdulteInfo');
            const periodeLabel = document.getElementById('periode_label');

            // Variables pour le calendrier
            let currentDate = new Date();
            let currentMonth = currentDate.getMonth();
            let currentYear = currentDate.getFullYear();

            // FONCTION CORRIGEE - Haute Saison jusqu'au 30 Septembre (mois 9)
            function getSaisonParDate(dateStr) {
                if (!dateStr) return 'Basse Saison';
                const date = new Date(dateStr);
                const month = date.getMonth() + 1;
                const day = date.getDate();

                // Vacances de Noel (1-31 Decembre)
                if (month === 12) {
                    return 'Vacances de Noël';
                }
                // Haute Saison (Juin - Septembre) Mois 6, 7, 8, 9
                else if (month >= 6 && month <= 9) {
                    return 'Haute Saison';
                }
                // Printemps (Mars - Mai) Mois 3, 4, 5
                else if (month >= 3 && month <= 5) {
                    return 'Printemps';
                }
                // Hiver (Janvier - Fevrier) Mois 1, 2
                else if (month >= 1 && month <= 2) {
                    return 'Hiver';
                }
                // Basse Saison (Octobre - Novembre)
                else {
                    return 'Basse Saison';
                }
            }

            function calculerNuits() {
                if (dateArriveeInput.value && dateDepartInput.value) {
                    const start = new Date(dateArriveeInput.value);
                    const end = new Date(dateDepartInput.value);
                    const diffTime = Math.abs(end - start);
                    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                    return diffDays > 0 ? diffDays : 1;
                }
                return 1;
            }

            function formaterPrix(prix) {
                return Math.round(prix).toLocaleString('fr-FR') + ' MAD';
            }

            function isDateDisponible(dateStr) {
                return !datesIndisponibles.includes(dateStr);
            }

            function recalculerPrix() {
                let adultes = parseInt(nbAdultesEl.value) || 1;
                let enfants = parseInt(nbEnfantsEl.value) || 0;
                let bebes = parseInt(nbBebesEl.value) || 0;
                let nbNuits = calculerNuits();

                const saisonNom = getSaisonParDate(dateArriveeInput.value);
                const tarif = tarifsParSaison[saisonNom];

                if (!tarif) return;

                if (prixBaseParNuitSpan) prixBaseParNuitSpan.textContent = formaterPrix(tarif.prix_nuit);
                if (supplementAdulteInfo) supplementAdulteInfo.innerHTML = '+ ' + formaterPrix(tarif.prix_personne) +
                    ' par adulte supplementaire par nuit';
                if (periodeLabel) periodeLabel.textContent = 'Tarif ' + saisonNom;
                if (nbNuitsSpan) nbNuitsSpan.textContent = nbNuits;

                let total = tarif.prix_nuit * nbNuits;
                let adultesSupp = 0;

                if (adultes > 2) {
                    adultesSupp = adultes - 2;
                    total += tarif.prix_personne * adultesSupp * nbNuits;
                }

                if (enfants > 0) total += tarif.prix_enfant * enfants * nbNuits;

                if (prixTotalAffichage) prixTotalAffichage.textContent = formaterPrix(total);
                if (prixTotalHidden) prixTotalHidden.value = Math.round(total);

                let details = [adultes + ' adulte(s)'];
                if (adultesSupp > 0) details.push(adultesSupp + ' supp. ' + formaterPrix(tarif.prix_personne) + '/nuit');
                if (enfants > 0) details.push(enfants + ' enfant(s) x ' + formaterPrix(tarif.prix_enfant) + '/nuit');
                if (bebes > 0) details.push(bebes + ' bebe(s) gratuit');
                if (detailsPrix) detailsPrix.textContent = details.join(' | ');
            }

            function updateDateMin() {
                if (dateArriveeInput.value) {
                    dateDepartInput.min = dateArriveeInput.value;
                    if (dateDepartInput.value && dateDepartInput.value <= dateArriveeInput.value) {
                        const nextDay = new Date(dateArriveeInput.value);
                        nextDay.setDate(nextDay.getDate() + 1);
                        dateDepartInput.value = nextDay.toISOString().split('T')[0];
                    }
                }
                recalculerPrix();
            }

            // Generer le calendrier
            function genererCalendrier() {
                const moisNoms = ['Janvier', 'Fevrier', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Aout', 'Septembre',
                    'Octobre', 'Novembre', 'Decembre'
                ];

                const monthDisplay = document.getElementById('currentMonth');
                if (monthDisplay) monthDisplay.textContent = moisNoms[currentMonth] + ' ' + currentYear;

                const firstDay = new Date(currentYear, currentMonth, 1);
                const lastDay = new Date(currentYear, currentMonth + 1, 0);
                const startingDay = firstDay.getDay() === 0 ? 7 : firstDay.getDay();
                const daysInMonth = lastDay.getDate();

                const calendarDays = document.getElementById('calendarDays');
                if (!calendarDays) return;
                calendarDays.innerHTML = '';

                for (let i = 1; i < startingDay; i++) {
                    const emptyDiv = document.createElement('div');
                    emptyDiv.className = 'p-2 text-gray-300';
                    emptyDiv.textContent = '';
                    calendarDays.appendChild(emptyDiv);
                }

                for (let day = 1; day <= daysInMonth; day++) {
                    const dateStr =
                        `${currentYear}-${String(currentMonth + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
                    const dayDiv = document.createElement('div');

                    if (!isDateDisponible(dateStr)) {
                        dayDiv.className = 'p-2 rounded bg-gray-200 text-gray-400 line-through cursor-not-allowed';
                        dayDiv.textContent = day;
                    } else {
                        dayDiv.className = 'p-2 rounded bg-green-50 hover:bg-green-100 cursor-pointer hover:shadow';
                        dayDiv.textContent = day;
                        dayDiv.onclick = (function(date) {
                            return function() {
                                if (dateArriveeInput) {
                                    dateArriveeInput.value = date;
                                    updateDateMin();
                                    recalculerPrix();
                                }
                            };
                        })(dateStr);
                    }
                    calendarDays.appendChild(dayDiv);
                }
            }

            function moisPrecedent() {
                currentMonth--;
                if (currentMonth < 0) {
                    currentMonth = 11;
                    currentYear--;
                }
                genererCalendrier();
            }

            function moisSuivant() {
                currentMonth++;
                if (currentMonth > 11) {
                    currentMonth = 0;
                    currentYear++;
                }
                genererCalendrier();
            }

            // Ecouteurs d'evenements
            if (dateArriveeInput) dateArriveeInput.addEventListener('change', updateDateMin);
            if (dateDepartInput) dateDepartInput.addEventListener('change', recalculerPrix);
            if (nbAdultesEl) nbAdultesEl.addEventListener('input', recalculerPrix);
            if (nbEnfantsEl) nbEnfantsEl.addEventListener('input', recalculerPrix);
            if (nbBebesEl) nbBebesEl.addEventListener('input', recalculerPrix);

            // Initialisation
            updateDateMin();
            recalculerPrix();
            genererCalendrier();

            // Navigation calendrier
            const prevBtn = document.getElementById('prevMonth');
            const nextBtn = document.getElementById('nextMonth');
            if (prevBtn) prevBtn.addEventListener('click', moisPrecedent);
            if (nextBtn) nextBtn.addEventListener('click', moisSuivant);

            // Gestion des miniatures pour changer l'image principale
            document.querySelectorAll('.thumbnail-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const newSrc = this.getAttribute('data-image');
                    if (newSrc) {
                        document.getElementById('mainImage').src = newSrc;
                    }
                });
            });
        </script>
    <?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\STORE ONE\Downloads\riad\riad\resources\views/chambres/show.blade.php ENDPATH**/ ?>