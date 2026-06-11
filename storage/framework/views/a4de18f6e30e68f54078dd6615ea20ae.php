

<?php $__env->startSection('title', 'Vérifier la disponibilité'); ?>

<?php $__env->startSection('content'); ?>
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-xl shadow p-8">
            <h1 class="text-2xl font-bold text-amber-900 mb-2"> Vérifier la disponibilité des chambres</h1>
            <p class="text-gray-600 mb-6">Choisissez vos dates pour générer un PDF des chambres disponibles.</p>

            <form action="<?php echo e(route('pdf.disponibilite.generer')); ?>" method="GET" target="_blank">
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Date d'arrivée</label>
                            <input type="date" name="date_debut" required min="<?php echo e(today()->format('Y-m-d')); ?>"
                                class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-amber-400">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Date de départ</label>
                            <input type="date" name="date_fin" required
                                class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-amber-400">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nombre de personnes (optionnel)</label>
                        <input type="number" name="nb_personnes" min="1" placeholder="Ex: 2"
                            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-amber-400">
                        <p class="text-xs text-gray-500 mt-1">Laissez vide pour voir toutes les chambres</p>
                    </div>

                    <div class="flex gap-3 pt-4">
                        <button type="submit"
                            class="flex-1 bg-amber-700 hover:bg-amber-800 text-white py-3 rounded-lg font-semibold transition">
                            Générer le PDF de disponibilité
                        </button>
                    </div>
                </div>
            </form>

            <div class="mt-8 pt-6 border-t border-gray-200">
                <h2 class="font-semibold text-gray-700 mb-3"> Calendrier mensuel</h2>
                <form action="<?php echo e(route('pdf.calendrier.generer')); ?>" method="GET" target="_blank" class="flex gap-3">
                    <input type="month" name="mois" value="<?php echo e(now()->format('Y-m')); ?>" required
                        class="flex-1 border rounded-lg px-3 py-2">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition">
                        Voir calendrier complet
                    </button>
                </form>
            </div>
        </div>

        <div class="mt-6 bg-amber-50 rounded-xl p-4">
            <h3 class="font-semibold text-amber-800 mb-2">Comment utiliser ce PDF ?</h3>
            <ul class="text-sm text-amber-700 space-y-1">
                <li>• Sélectionnez vos dates d'arrivée et de départ</li>
                <li>• Le PDF affichera toutes les chambres avec leur disponibilité</li>
                <li>• Les chambres disponibles seront mises en évidence en vert</li>
                <li>• Le prix total estimé sera calculé automatiquement</li>
                <li>• Vous pouvez ensuite réserver directement depuis le PDF</li>
            </ul>
        </div>
    </div>

    <?php $__env->startPush('scripts'); ?>
        <script>
            // Mettre à jour la date min de départ quand la date d'arrivée change
            document.querySelector('input[name="date_debut"]').addEventListener('change', function() {
                let dateFin = document.querySelector('input[name="date_fin"]');
                dateFin.min = this.value;
                if (dateFin.value && dateFin.value <= this.value) {
                    let nextDay = new Date(this.value);
                    nextDay.setDate(nextDay.getDate() + 1);
                    dateFin.value = nextDay.toISOString().split('T')[0];
                }
            });
        </script>
    <?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\STORE ONE\Downloads\riad\riad\resources\views/pdf/formulaire-disponibilite.blade.php ENDPATH**/ ?>