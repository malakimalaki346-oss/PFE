<?php $__env->startSection('title', 'Gestion des tarifs'); ?>

<?php $__env->startSection('content'); ?>
    <div class="bg-white rounded-xl shadow p-6">
        <h1 class="text-2xl font-bold text-amber-900 mb-6">Gestion des tarifs</h1>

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

        <form method="POST" action="<?php echo e(route('admin.tarifs.store')); ?>" class="bg-gray-50 p-4 rounded-lg mb-8">
            <?php echo csrf_field(); ?>
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <select name="chambre_id" required class="border rounded px-3 py-2">
                    <option value="">Chambre</option>
                    <?php $__currentLoopData = $chambres; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chambre): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($chambre->id); ?>"><?php echo e($chambre->nom); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>

                <select name="saison_id" required class="border rounded px-3 py-2">
                    <option value="">Saison</option>
                    <?php $__currentLoopData = $saisons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $saison): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($saison->id); ?>"><?php echo e($saison->nom); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>

                <input type="number" name="prix_nuit" placeholder="Prix / nuit" step="0.01" required
                    class="border rounded px-3 py-2">
                <input type="number" name="prix_personne" placeholder="Prix / personne (optionnel)" step="0.01"
                    class="border rounded px-3 py-2">

                <button type="submit" class="bg-amber-700 text-white px-4 py-2 rounded hover:bg-amber-800">
                    Enregistrer
                </button>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="p-3 text-left">Chambre</th>
                        <th class="p-3 text-left">Saison</th>
                        <th class="p-3 text-right">Prix nuit</th>
                        <th class="p-3 text-right">Prix personne</th>
                        <th class="p-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $tarifs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tarif): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="border-b">
                            <td class="p-3"><?php echo e($tarif->chambre->nom); ?></td>
                            <td class="p-3"><?php echo e($tarif->saison->nom); ?></td>
                            <td class="p-3 text-right font-semibold text-amber-600">
                                <?php echo e(number_format($tarif->prix_nuit, 0, ',', ' ')); ?> MAD</td>
                            <td class="p-3 text-right">
                                <?php echo e($tarif->prix_personne ? number_format($tarif->prix_personne, 0, ',', ' ') . ' MAD' : '-'); ?>

                            </td>
                            <td class="p-3 text-center">
                                <form action="<?php echo e(route('admin.tarifs.destroy', $tarif)); ?>" method="POST"
                                    onsubmit="return confirm('Supprimer ce tarif ?')" class="inline">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="text-red-600 hover:text-red-800">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\STORE ONE\Downloads\riad\riad\resources\views/admin/tarifs/index.blade.php ENDPATH**/ ?>