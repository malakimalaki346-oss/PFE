<?php $__env->startSection('title', 'Ajouter une chambre'); ?>

<?php $__env->startSection('content'); ?>
    <div class="bg-white rounded-xl shadow p-6 max-w-2xl mx-auto">
        <h1 class="text-2xl font-bold text-amber-900 mb-6">Ajouter une nouvelle chambre</h1>

        <form action="<?php echo e(route('admin.chambres.store')); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nom de la chambre</label>
                <input type="text" name="nom" required
                    class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-amber-400">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea name="description" rows="4" required
                    class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-amber-400"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nombre minimum de personnes</label>
                    <input type="number" name="nb_personnes_min" value="1" min="1" required
                        class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-amber-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nombre maximum de personnes</label>
                    <input type="number" name="nb_personnes_max" value="2" min="1" required
                        class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-amber-400">
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Photos (plusieurs fichiers possibles)</label>
                <input type="file" name="photos[]" multiple accept="image/*"
                    class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-amber-400">
                <p class="text-xs text-gray-500 mt-1">Formats acceptés : JPEG, PNG, JPG, WEBP. Max 3MB par photo.</p>
            </div>

            <div class="flex justify-end space-x-3">
                <a href="<?php echo e(route('admin.chambres.index')); ?>"
                    class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
                    Annuler
                </a>
                <button type="submit" class="px-4 py-2 bg-amber-700 text-white rounded-lg hover:bg-amber-800 transition">
                    Créer la chambre
                </button>
            </div>
        </form>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\STORE ONE\Downloads\riad\riad\resources\views/admin/chambres/create.blade.php ENDPATH**/ ?>