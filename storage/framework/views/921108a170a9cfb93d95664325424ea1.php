<?php $__env->startSection('title', 'Parametres du site'); ?>

<?php $__env->startSection('content'); ?>
    <div class="bg-white rounded-xl shadow p-6">
        <h1 class="text-2xl font-bold text-amber-900 mb-6">Parametres du site</h1>

        <?php if(session('success')): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('admin.parametres.update')); ?>" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

                <!-- Section Textes -->
                <div>
                    <h2 class="text-xl font-semibold text-gray-800 mb-4 pb-2 border-b">Textes du site</h2>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Titre du site</label>
                            <input type="text" name="textes[site_titre]"
                                value="<?php echo e(App\Models\Parametre::get('site_titre', 'Riad Dar Zitoun')); ?>"
                                class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-amber-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Slogan / Sous-titre</label>
                            <input type="text" name="textes[site_slogan]"
                                value="<?php echo e(App\Models\Parametre::get('site_slogan', 'Authenticite marocaine au coeur de la medina')); ?>"
                                class="w-full border rounded-lg px-4 py-2">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Description du site</label>
                            <textarea name="textes[site_description]" rows="3" class="w-full border rounded-lg px-4 py-2"><?php echo e(App\Models\Parametre::get('site_description', 'Une experience marocaine authentique au coeur de la medina de Marrakech.')); ?></textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Telephone de contact</label>
                            <input type="text" name="textes[contact_telephone]"
                                value="<?php echo e(App\Models\Parametre::get('contact_telephone', '+212 566 479 830')); ?>"
                                class="w-full border rounded-lg px-4 py-2">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email de contact</label>
                            <input type="email" name="textes[contact_email]"
                                value="<?php echo e(App\Models\Parametre::get('contact_email', 'contact@riadzitoun.com')); ?>"
                                class="w-full border rounded-lg px-4 py-2">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Adresse</label>
                            <input type="text" name="textes[contact_adresse]"
                                value="<?php echo e(App\Models\Parametre::get('contact_adresse', 'Medina, Marrakech, Maroc')); ?>"
                                class="w-full border rounded-lg px-4 py-2">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Texte a propos</label>
                            <textarea name="textes[about_text]" rows="5" class="w-full border rounded-lg px-4 py-2"><?php echo e(App\Models\Parametre::get('about_text', 'Niche au coeur de la medina de Marrakech, le Riad Dar Zitoun vous invite a decouvrir l authenticite de l hospitalite marocaine.')); ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- Section Images -->
                <div>
                    <h2 class="text-xl font-semibold text-gray-800 mb-4 pb-2 border-b">Images du site</h2>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Image de fond (page
                                d'accueil)</label>
                            <?php
                                $heroImage =
                                    App\Models\Parametre::get('hero_image') ?: App\Models\Parametre::get('image_fond');
                            ?>
                            <?php if($heroImage): ?>
                                <div class="mb-2">
                                    <img src="<?php echo e(Storage::url($heroImage)); ?>" class="h-32 w-full object-cover rounded">
                                </div>
                            <?php endif; ?>
                            <input type="file" name="images[hero_image]" accept="image/*"
                                class="w-full border rounded-lg px-4 py-2">
                            <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG. Taille max: 2MB</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Image a propos</label>
                            <?php $aboutImage = App\Models\Parametre::get('about_image'); ?>
                            <?php if($aboutImage): ?>
                                <div class="mb-2">
                                    <img src="<?php echo e(Storage::url($aboutImage)); ?>" class="h-32 w-full object-cover rounded">
                                </div>
                            <?php endif; ?>
                            <input type="file" name="images[about_image]" accept="image/*"
                                class="w-full border rounded-lg px-4 py-2">
                            <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG. Taille max: 2MB</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section Social Media -->
            <div class="mt-8 pt-4 border-t">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Reseaux sociaux</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Facebook</label>
                        <input type="url" name="social_facebook"
                            value="<?php echo e(App\Models\Parametre::get('social_facebook', '#')); ?>"
                            class="w-full border rounded-lg px-4 py-2" placeholder="https://facebook.com/...">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Instagram</label>
                        <input type="url" name="social_instagram"
                            value="<?php echo e(App\Models\Parametre::get('social_instagram', '#')); ?>"
                            class="w-full border rounded-lg px-4 py-2" placeholder="https://instagram.com/...">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Twitter / X</label>
                        <input type="url" name="social_twitter"
                            value="<?php echo e(App\Models\Parametre::get('social_twitter', '#')); ?>"
                            class="w-full border rounded-lg px-4 py-2" placeholder="https://twitter.com/...">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">LinkedIn</label>
                        <input type="url" name="social_linkedin"
                            value="<?php echo e(App\Models\Parametre::get('social_linkedin', '#')); ?>"
                            class="w-full border rounded-lg px-4 py-2" placeholder="https://linkedin.com/...">
                    </div>
                </div>
            </div>

            <div class="mt-8 flex justify-end">
                <button type="submit" class="bg-amber-700 text-white px-6 py-2 rounded-lg hover:bg-amber-800">
                    Enregistrer les modifications
                </button>
            </div>
        </form>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\STORE ONE\Downloads\riad\riad\resources\views/admin/parametres/index.blade.php ENDPATH**/ ?>