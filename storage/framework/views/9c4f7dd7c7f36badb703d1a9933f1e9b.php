<?php $__env->startSection('title', 'Details de la reservation #' . $reservation->id); ?>

<?php $__env->startSection('content'); ?>
    <div class="bg-white rounded-xl shadow p-6 max-w-3xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-amber-900">Reservation #<?php echo e($reservation->id); ?></h1>
            <a href="<?php echo e(route('admin.reservations.index')); ?>" class="text-gray-600 hover:text-gray-800">
                ← Retour à la liste
            </a>
        </div>

        
        <div class="mb-6">
            <?php
                $badge =
                    [
                        'en_attente' => 'bg-yellow-100 text-yellow-800',
                        'confirmee' => 'bg-green-100 text-green-800',
                        'annulee' => 'bg-red-100 text-red-800',
                        'terminee' => 'bg-gray-100 text-gray-600',
                    ][$reservation->statut] ?? 'bg-gray-100 text-gray-600';

                $label =
                    [
                        'en_attente' => 'En attente',
                        'confirmee' => 'Confirmée',
                        'annulee' => 'Annulée',
                        'terminee' => 'Terminée',
                    ][$reservation->statut] ?? $reservation->statut;
            ?>
            <span class="px-3 py-1 rounded-full text-sm font-semibold <?php echo e($badge); ?>">
                Statut : <?php echo e($label); ?>

            </span>
        </div>

        
        <div class="bg-gray-50 rounded-lg p-4 mb-6">
            <h2 class="font-semibold text-gray-700 mb-3">Informations client</h2>
            <div class="grid grid-cols-2 gap-4">
                <?php if($reservation->user): ?>
                    <div>
                        <p class="text-xs text-gray-500">Nom</p>
                        <p class="font-medium"><?php echo e($reservation->user->name); ?></p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Email</p>
                        <p class="font-medium"><?php echo e($reservation->user->email); ?></p>
                    </div>
                    <?php if($reservation->user->telephone): ?>
                        <div>
                            <p class="text-xs text-gray-500">Telephone</p>
                            <p class="font-medium"><?php echo e($reservation->user->telephone); ?></p>
                        </div>
                    <?php endif; ?>
                    <?php if($reservation->user->nationalite): ?>
                        <div>
                            <p class="text-xs text-gray-500">Nationalite</p>
                            <p class="font-medium"><?php echo e($reservation->user->nationalite); ?></p>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <div>
                        <p class="text-xs text-gray-500">Nom</p>
                        <p class="font-medium"><?php echo e($reservation->nom_client ?? 'Non renseigné'); ?></p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Email</p>
                        <p class="font-medium"><?php echo e($reservation->email_client ?? 'Non renseigné'); ?></p>
                    </div>
                    <?php if($reservation->telephone_client): ?>
                        <div>
                            <p class="text-xs text-gray-500">Telephone</p>
                            <p class="font-medium"><?php echo e($reservation->telephone_client); ?></p>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>

        
        <div class="bg-gray-50 rounded-lg p-4 mb-6">
            <h2 class="font-semibold text-gray-700 mb-3">Informations chambre</h2>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-xs text-gray-500">Chambre</p>
                    <p class="font-medium"><?php echo e($reservation->chambre->nom); ?></p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Capacite</p>
                    <p class="font-medium">
                        <?php echo e($reservation->chambre->nb_personnes_min); ?>-<?php echo e($reservation->chambre->nb_personnes_max); ?>

                        personnes
                    </p>
                </div>
            </div>
        </div>

        
        <div class="bg-gray-50 rounded-lg p-4 mb-6">
            <h2 class="font-semibold text-gray-700 mb-3">Details du sejour</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div>
                    <p class="text-xs text-gray-500">Arrivee</p>
                    <p class="font-medium"><?php echo e($reservation->date_arrivee->format('d/m/Y')); ?></p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Depart</p>
                    <p class="font-medium"><?php echo e($reservation->date_depart->format('d/m/Y')); ?></p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Duree</p>
                    <p class="font-medium"><?php echo e($reservation->nb_nuits); ?> nuit(s)</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Personnes</p>
                    <p class="font-medium">
                        <?php echo e($reservation->nb_personnes); ?> adulte(s)
                        <?php if($reservation->nb_enfants > 0): ?>
                            + <?php echo e($reservation->nb_enfants); ?> enfant(s)
                        <?php endif; ?>
                        <?php if($reservation->nb_bebes > 0): ?>
                            + <?php echo e($reservation->nb_bebes); ?> bebe(s) gratuit
                        <?php endif; ?>
                    </p>
                </div>
            </div>
        </div>

        
        <div class="bg-amber-50 rounded-lg p-4 mb-6">
            <div class="flex justify-between items-center">
                <span class="font-semibold text-amber-800">Montant total</span>
                <span class="text-2xl font-bold text-amber-800">
                    <?php echo e(number_format($reservation->montant_total, 0, ',', ' ')); ?> MAD
                </span>
            </div>
        </div>

        
        <?php if($reservation->notes): ?>
            <div class="bg-gray-50 rounded-lg p-4 mb-6">
                <h2 class="font-semibold text-gray-700 mb-2">Notes</h2>
                <p class="text-gray-600"><?php echo e($reservation->notes); ?></p>
            </div>
        <?php endif; ?>

        
        <div class="flex justify-end space-x-3">
            <?php if($reservation->statut === 'en_attente'): ?>
                <form action="<?php echo e(route('admin.reservations.confirmer', $reservation)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PATCH'); ?>
                    <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition">
                        Confirmer la reservation
                    </button>
                </form>
            <?php endif; ?>

            <?php if(in_array($reservation->statut, ['en_attente', 'confirmee'])): ?>
                <form action="<?php echo e(route('admin.reservations.annuler', $reservation)); ?>" method="POST"
                    onsubmit="return confirm('Annuler cette reservation ?')">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PATCH'); ?>
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition">
                        Annuler
                    </button>
                </form>
            <?php endif; ?>

            <?php if($reservation->statut === 'confirmee'): ?>
                <form action="<?php echo e(route('admin.reservations.terminer', $reservation)); ?>" method="POST"
                    onsubmit="return confirm('Marquer ce sejour comme termine ?')">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PATCH'); ?>
                    <button type="submit" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition">
                        Terminer
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\STORE ONE\Downloads\riad\riad\resources\views/admin/reservations/show.blade.php ENDPATH**/ ?>