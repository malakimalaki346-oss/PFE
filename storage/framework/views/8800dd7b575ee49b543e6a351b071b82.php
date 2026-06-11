

<?php $__env->startSection('title', 'Mes réservations'); ?>

<?php $__env->startSection('content'); ?>
    <div class="max-w-6xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Mes réservations</h1>
                <p class="text-gray-500 mt-1">Bonjour, <?php echo e(auth()->user()->name); ?></p>
            </div>
            <a href="<?php echo e(route('chambres.index')); ?>" class="btn-primary px-5 py-2 text-white font-semibold">
                + Nouvelle réservation
            </a>
        </div>

        <?php if($reservations->isEmpty()): ?>
            <div class="bg-white rounded-xl shadow-lg p-12 text-center">
                <i class="fas fa-calendar-alt text-6xl text-gray-300 mb-4"></i>
                <h2 class="text-xl font-semibold text-gray-700 mb-2">Aucune réservation</h2>
                <p class="text-gray-400 mb-6">Vous n'avez pas encore effectué de réservation.</p>
                <a href="<?php echo e(route('chambres.index')); ?>" class="btn-primary px-6 py-2 text-white font-semibold inline-block">
                    Découvrir nos chambres
                </a>
            </div>
        <?php else: ?>
            <div class="space-y-4">
                <?php $__currentLoopData = $reservations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reservation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                        <div class="flex flex-col md:flex-row">
                            <div class="md:w-48 h-36 md:h-auto bg-gray-100">
                                <?php if($reservation->chambre->photos->first()): ?>
                                    <img src="<?php echo e(Storage::url($reservation->chambre->photos->first()->chemin)); ?>"
                                        alt="<?php echo e($reservation->chambre->nom); ?>" class="w-full h-full object-cover">
                                <?php else: ?>
                                    <div class="w-full h-full flex items-center justify-center">
                                        <i class="fas fa-bed text-4xl text-gray-400"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="flex-1 p-5">
                                <div class="flex justify-between items-start mb-3">
                                    <div>
                                        <h2 class="text-xl font-bold text-gray-800"><?php echo e($reservation->chambre->nom); ?></h2>
                                        <p class="text-gray-400 text-sm">Réservation #<?php echo e($reservation->id); ?></p>
                                    </div>
                                    <?php
                                        $badgeClass =
                                            $reservation->statut === 'confirmee'
                                                ? 'bg-green-100 text-green-700'
                                                : ($reservation->statut === 'en_attente'
                                                    ? 'bg-yellow-100 text-yellow-700'
                                                    : ($reservation->statut === 'annulee'
                                                        ? 'bg-red-100 text-red-700'
                                                        : 'bg-gray-100 text-gray-700'));
                                        $badgeLabel =
                                            $reservation->statut === 'confirmee'
                                                ? 'Confirmée'
                                                : ($reservation->statut === 'en_attente'
                                                    ? 'En attente'
                                                    : ($reservation->statut === 'annulee'
                                                        ? 'Annulée'
                                                        : 'Terminée'));
                                    ?>
                                    <span class="px-3 py-1 rounded-full text-sm font-semibold <?php echo e($badgeClass); ?>">
                                        <?php echo e($badgeLabel); ?>

                                    </span>
                                </div>
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-4">
                                    <div>
                                        <p class="text-xs text-gray-400">Arrivée</p>
                                        <p class="font-semibold"><?php echo e($reservation->date_arrivee->format('d/m/Y')); ?></p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-400">Départ</p>
                                        <p class="font-semibold"><?php echo e($reservation->date_depart->format('d/m/Y')); ?></p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-400">Durée</p>
                                        <p class="font-semibold"><?php echo e($reservation->nb_nuits); ?> nuit(s)</p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-400">Personnes</p>
                                        <p class="font-semibold"><?php echo e($reservation->nb_personnes); ?></p>
                                    </div>
                                </div>
                                <div class="flex justify-between items-center">
                                    <div>
                                        <span
                                            class="text-2xl font-bold text-amber-600"><?php echo e(number_format($reservation->montant_total, 0, ',', ' ')); ?>

                                            MAD</span>
                                        <span class="text-gray-400 text-sm ml-1">total estimé</span>
                                    </div>
                                    <div class="flex gap-2">
                                        <a href="<?php echo e(route('reservations.show', $reservation)); ?>"
                                            class="text-amber-600 border border-amber-300 px-3 py-1 rounded-lg text-sm hover:bg-amber-50 transition">
                                            Détails
                                        </a>
                                        <?php if($reservation->statut === 'en_attente' && $reservation->date_arrivee->isFuture()): ?>
                                            <form method="POST" action="<?php echo e(route('reservations.annuler', $reservation)); ?>"
                                                onsubmit="return confirm('Annuler cette réservation ?')">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('PATCH'); ?>
                                                <button type="submit"
                                                    class="text-red-600 border border-red-300 px-3 py-1 rounded-lg text-sm hover:bg-red-50 transition">
                                                    Annuler
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\STORE ONE\Downloads\riad\riad\resources\views/reservations/mes-reservations.blade.php ENDPATH**/ ?>