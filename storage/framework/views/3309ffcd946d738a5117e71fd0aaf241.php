<?php $__env->startSection('title', 'Gestion des saisons'); ?>

<?php $__env->startSection('content'); ?>
    <div class="bg-white rounded-xl shadow p-6">
        <h1 class="text-2xl font-bold text-amber-900 mb-6">Gestion des saisons</h1>

        <?php if(session('success')): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul class="list-disc list-inside">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('admin.saisons.store')); ?>" class="bg-gray-50 p-4 rounded-lg mb-8">
            <?php echo csrf_field(); ?>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <input type="text" name="nom" placeholder="Nom (Haute saison, Basse saison...)" required
                    class="border rounded px-3 py-2">
                <input type="date" name="date_debut" required class="border rounded px-3 py-2">
                <input type="date" name="date_fin" required class="border rounded px-3 py-2">
                <button type="submit" class="bg-amber-700 text-white px-4 py-2 rounded hover:bg-amber-800">
                    Ajouter
                </button>
            </div>
        </form>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <?php $__currentLoopData = $saisons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $saison): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="border rounded-lg p-4" id="saison-card-<?php echo e($saison->id); ?>">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="font-bold text-lg"><?php echo e($saison->nom); ?></h3>
                            <p class="text-sm text-gray-600">
                                Du <?php echo e(\Carbon\Carbon::parse($saison->date_debut)->format('d/m/Y')); ?>

                                au <?php echo e(\Carbon\Carbon::parse($saison->date_fin)->format('d/m/Y')); ?>

                            </p>
                            <p class="text-xs text-gray-500 mt-1"><?php echo e($saison->tarifs_count); ?> tarif(s) associe(s)</p>
                        </div>
                        <div class="flex space-x-2">
                            <button
                                onclick="editSaison(<?php echo e($saison->id); ?>, '<?php echo e($saison->nom); ?>', '<?php echo e($saison->date_debut); ?>', '<?php echo e($saison->date_fin); ?>')"
                                class="text-blue-600 hover:text-blue-800">Editer</button>
                            <form action="<?php echo e(route('admin.saisons.destroy', $saison)); ?>" method="POST"
                                onsubmit="return confirm('Supprimer cette saison ?')" class="inline">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="text-red-600 hover:text-red-800"
                                    <?php echo e($saison->tarifs_count > 0 ? 'disabled title="Impossible de supprimer une saison avec des tarifs"' : ''); ?>>Supprimer</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

    <!-- Modal d'édition -->
    <div id="editModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold">Modifier la saison</h3>
                <button onclick="closeModal()" class="text-gray-500 hover:text-gray-700">&times;</button>
            </div>
            <form id="editForm" method="POST" action="">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
                    <input type="text" name="nom" id="edit_nom" required class="w-full border rounded-lg px-3 py-2">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date début</label>
                    <input type="date" name="date_debut" id="edit_date_debut" required
                        class="w-full border rounded-lg px-3 py-2">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date fin</label>
                    <input type="date" name="date_fin" id="edit_date_fin" required
                        class="w-full border rounded-lg px-3 py-2">
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-300 rounded-lg">Annuler</button>
                    <button type="submit" class="px-4 py-2 bg-amber-600 text-white rounded-lg">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function editSaison(id, nom, dateDebut, dateFin) {
            const modal = document.getElementById('editModal');
            const form = document.getElementById('editForm');
            const editNom = document.getElementById('edit_nom');
            const editDateDebut = document.getElementById('edit_date_debut');
            const editDateFin = document.getElementById('edit_date_fin');

            form.action = '/admin/saisons/' + id;
            editNom.value = nom;
            editDateDebut.value = dateDebut;
            editDateFin.value = dateFin;

            modal.classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('editModal').classList.add('hidden');
        }

        // Fermer le modal en cliquant en dehors
        window.onclick = function(event) {
            const modal = document.getElementById('editModal');
            if (event.target == modal) {
                modal.classList.add('hidden');
            }
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\STORE ONE\Downloads\riad\riad\resources\views/admin/saisons/index.blade.php ENDPATH**/ ?>