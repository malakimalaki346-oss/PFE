<?php $__env->startSection('title', 'Modifier une chambre'); ?>

<?php $__env->startSection('content'); ?>
    <div class="bg-white rounded-xl shadow p-6 max-w-2xl mx-auto">
        <h1 class="text-2xl font-bold text-amber-900 mb-6">Modifier : <?php echo e($chambre->nom); ?></h1>

        <form action="<?php echo e(route('admin.chambres.update', $chambre)); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nom de la chambre</label>
                <input type="text" name="nom" value="<?php echo e(old('nom', $chambre->nom)); ?>" required
                    class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-amber-400">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea name="description" rows="4" required
                    class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-amber-400"><?php echo e(old('description', $chambre->description)); ?></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nombre minimum de personnes</label>
                    <input type="number" name="nb_personnes_min"
                        value="<?php echo e(old('nb_personnes_min', $chambre->nb_personnes_min)); ?>" min="1" required
                        class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-amber-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nombre maximum de personnes</label>
                    <input type="number" name="nb_personnes_max"
                        value="<?php echo e(old('nb_personnes_max', $chambre->nb_personnes_max)); ?>" min="1" required
                        class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-amber-400">
                </div>
            </div>

            <?php if($chambre->photos->count() > 0): ?>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Photos actuelles</label>
                    <div class="flex flex-wrap gap-2">
                        <?php $__currentLoopData = $chambre->photos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="relative">
                                <img src="<?php echo e(Storage::url($photo->chemin)); ?>" alt=""
                                    class="w-20 h-20 object-cover rounded">
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            <?php endif; ?>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Ajouter des photos</label>
                <input type="file" name="photos[]" multiple accept="image/*"
                    class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-amber-400">
            </div>

            <div class="flex justify-end space-x-3">
                <a href="<?php echo e(route('admin.chambres.index')); ?>"
                    class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
                    Annuler
                </a>
                <button type="submit" class="px-4 py-2 bg-amber-700 text-white rounded-lg hover:bg-amber-800 transition">
                    Enregistrer
                </button>
            </div>
        </form>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\STORE ONE\Downloads\riad\riad\resources\views/admin/chambres/edit.blade.php ENDPATH**/ ?>