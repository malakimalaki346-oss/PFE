<?php $__env->startSection('title', 'Gestion des chambres'); ?>

<?php $__env->startSection('content'); ?>
    <div class="bg-white rounded-xl shadow p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-amber-900">Gestion des chambres</h1>
            <a href="<?php echo e(route('admin.chambres.create')); ?>"
                class="bg-amber-700 hover:bg-amber-800 text-white px-4 py-2 rounded-lg transition">
                + Nouvelle chambre
            </a>
        </div>

        <?php if(session('success')): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Photo</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Nom</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Capacité</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Réservations</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php $__currentLoopData = $chambres; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chambre): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <?php if($chambre->photos->first()): ?>
                                    <img src="<?php echo e(Storage::url($chambre->photos->first()->chemin)); ?>"
                                        alt="<?php echo e($chambre->nom); ?>" class="w-12 h-12 object-cover rounded">
                                <?php else: ?>
                                    <div
                                        class="w-12 h-12 bg-amber-100 rounded flex items-center justify-center text-amber-400">
                                        🛏
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3 font-medium"><?php echo e($chambre->nom); ?></td>
                            <td class="px-4 py-3 text-gray-600">
                                <?php echo e($chambre->nb_personnes_min); ?>-<?php echo e($chambre->nb_personnes_max); ?> pers.</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs">
                                    <?php echo e($chambre->reservations_count); ?> rés.
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex space-x-2">
                                    <a href="<?php echo e(route('admin.chambres.edit', $chambre)); ?>"
                                        class="text-blue-600 hover:text-blue-800">éditer</a>
                                    <form action="<?php echo e(route('admin.chambres.destroy', $chambre)); ?>" method="POST"
                                        onsubmit="return confirm('Supprimer cette chambre ?')" class="inline">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="text-red-600 hover:text-red-800">supprimer</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\STORE ONE\Downloads\riad\riad\resources\views/admin/chambres/index.blade.php ENDPATH**/ ?>