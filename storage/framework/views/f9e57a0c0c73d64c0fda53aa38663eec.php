<?php $__env->startSection('title', 'Accueil'); ?>

<?php
    use Illuminate\Support\Facades\Storage;
    use App\Models\Parametre;

    // Récupérer l'image de fond (essayer les deux clés possibles)
$heroImage = Parametre::get('hero_image') ?: Parametre::get('image_fond');
$bgImage = $heroImage ? Storage::url($heroImage) : asset('image.jpeg');
?>

<?php $__env->startSection('content'); ?>
    <!-- Hero Section -->
    <section class="relative bg-cover bg-center h-screen" style="background-image: url('<?php echo e($bgImage); ?>');">
        <div class="absolute inset-0 bg-black/50"></div>
        <div class="relative container mx-auto px-4 h-full flex items-center">
            <div class="max-w-2xl text-white" data-aos="fade-up">
                <h1 class="text-5xl md:text-7xl font-bold mb-4">
                    <?php echo e(Parametre::get('site_titre', 'Riad Dar Zitoun')); ?>

                </h1>
                <div class="w-20 h-1 bg-amber-500 mb-6"></div>
                <p class="text-xl md:text-2xl mb-8 font-light">
                    <?php echo e(Parametre::get('site_slogan', 'Authenticite marocaine au coeur de la medina')); ?>

                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="<?php echo e(route('chambres.index')); ?>" class="btn-primary px-8 py-3 text-white font-semibold">
                        Decouvrir nos chambres
                    </a>
                    <a href="<?php echo e(route('disponibilite.formulaire')); ?>"
                        class="border-2 border-white px-8 py-3 text-white font-semibold hover:bg-white/10 transition">
                        Verifier disponibilite
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-4xl font-bold text-gray-800 mb-2">Bienvenue au Riad Dar Zitoun</h2>
                <div class="w-20 h-1 bg-amber-500 mx-auto"></div>
            </div>
            <div class="max-w-3xl mx-auto text-center" data-aos="fade-up" data-aos-delay="100">
                <p class="text-gray-600 text-lg leading-relaxed">
                    <?php echo e(Parametre::get('about_text', 'Niche au coeur de la medina de Marrakech, le Riad Dar Zitoun vous invite a decouvrir l authenticite de l hospitalite marocaine.')); ?>

                </p>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-16 bg-gray-900 text-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div data-aos="fade-up">
                    <div class="text-4xl font-bold text-amber-500 mb-2"><?php echo e($stats['chambres']); ?></div>
                    <p class="text-gray-400">Chambres</p>
                </div>
                <div data-aos="fade-up" data-aos-delay="100">
                    <div class="text-4xl font-bold text-amber-500 mb-2"><?php echo e($stats['reservations']); ?>+</div>
                    <p class="text-gray-400">Reservations</p>
                </div>
                <div data-aos="fade-up" data-aos-delay="200">
                    <div class="text-4xl font-bold text-amber-500 mb-2"><?php echo e($stats['clients_satisfaits']); ?>+</div>
                    <p class="text-gray-400">Clients satisfaits</p>
                </div>
                <div data-aos="fade-up" data-aos-delay="300">
                    <div class="text-4xl font-bold text-amber-500 mb-2"><?php echo e($stats['annees_experience']); ?></div>
                    <p class="text-gray-400">Annees d'expertise</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Rooms Section -->
    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-4xl font-bold text-gray-800 mb-2">Nos chambres vedettes</h2>
                <div class="w-20 h-1 bg-amber-500 mx-auto"></div>
                <p class="text-gray-600 mt-4">Decouvrez notre selection de chambres d'exception</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <?php $__currentLoopData = $chambresEnVedette; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chambre): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden card-hover" data-aos="fade-up"
                        data-aos-delay="<?php echo e($loop->index * 100); ?>">
                        <?php if($chambre->photos->first()): ?>
                            <img src="<?php echo e(Storage::url($chambre->photos->first()->chemin)); ?>" alt="<?php echo e($chambre->nom); ?>"
                                class="w-full h-64 object-cover">
                        <?php else: ?>
                            <div
                                class="w-full h-64 bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center">
                                <i class="fas fa-bed text-5xl text-gray-400"></i>
                            </div>
                        <?php endif; ?>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-800"><?php echo e($chambre->nom); ?></h3>
                            <p class="text-gray-500 text-sm mt-2">Capacite :
                                <?php echo e($chambre->nb_personnes_min); ?>-<?php echo e($chambre->nb_personnes_max); ?> personnes</p>
                            <p class="text-gray-600 text-sm mt-2"><?php echo e(Str::limit($chambre->description, 80)); ?></p>
                            <div class="mt-4 flex justify-between items-center">
                                <div>
                                    <span
                                        class="text-2xl font-bold text-amber-600"><?php echo e(number_format($chambre->tarifs->first()->prix_nuit ?? 0, 0, ',', ' ')); ?></span>
                                    <span class="text-gray-500 text-sm"> MAD/nuit</span>
                                </div>
                                <a href="<?php echo e(route('chambres.show', $chambre)); ?>"
                                    class="text-amber-600 hover:text-amber-700 font-semibold">
                                    Voir details →
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <div class="text-center mt-12" data-aos="fade-up">
                <a href="<?php echo e(route('chambres.index')); ?>"
                    class="btn-primary px-8 py-3 text-white font-semibold inline-block">
                    Voir toutes nos chambres
                </a>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-4xl font-bold text-gray-800 mb-2">Nos services</h2>
                <div class="w-20 h-1 bg-amber-500 mx-auto"></div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                <div class="p-6" data-aos="fade-up">
                    <div class="w-20 h-20 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-utensils text-3xl text-amber-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Petit-dejeuner inclus</h3>
                    <p class="text-gray-600">Petit-dejeuner traditionnel marocain servi chaque matin</p>
                </div>
                <div class="p-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-20 h-20 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-spa text-3xl text-amber-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Hammam & Spa</h3>
                    <p class="text-gray-600">Detendez-vous dans notre hammam traditionnel</p>
                </div>
                <div class="p-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-20 h-20 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-mountain-sun text-3xl text-amber-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Terrasse panoramique</h3>
                    <p class="text-gray-600">Vue imprenable sur les toits de Marrakech</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-4xl font-bold text-gray-800 mb-2">Ce que disent nos clients</h2>
                <div class="w-20 h-1 bg-amber-500 mx-auto"></div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-6 rounded-xl shadow-lg" data-aos="fade-up">
                    <div class="flex text-amber-500 mb-3">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="text-gray-600 italic mb-4">"Un sejour magnifique ! Le personnel est aux petits soins et le
                        riad est superbe."</p>
                    <p class="font-bold text-gray-800">— Sophie Martin</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-lg" data-aos="fade-up" data-aos-delay="100">
                    <div class="flex text-amber-500 mb-3">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="text-gray-600 italic mb-4">"L'authenticite marocaine a son meilleur. Je recommande vivement
                        !"</p>
                    <p class="font-bold text-gray-800">— Ahmed Benali</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-lg" data-aos="fade-up" data-aos-delay="200">
                    <div class="flex text-amber-500 mb-3">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="text-gray-600 italic mb-4">"Une experience inoubliable. La terrasse offre une vue
                        exceptionnelle."</p>
                    <p class="font-bold text-gray-800">— Marie Dubois</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-r from-amber-600 to-amber-700">
        <div class="container mx-auto px-4 text-center text-white">
            <h2 class="text-3xl md:text-4xl font-bold mb-4" data-aos="fade-up">Pret a vivre l'experience Riad Dar Zitoun ?
            </h2>
            <p class="text-lg mb-8" data-aos="fade-up" data-aos-delay="100">Reservez des maintenant et profitez de nos
                offres exclusives</p>
            <div class="flex flex-wrap gap-4 justify-center" data-aos="fade-up" data-aos-delay="200">
                <a href="<?php echo e(route('chambres.index')); ?>"
                    class="bg-white text-amber-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
                    Reserver maintenant
                </a>
                <a href="<?php echo e(route('disponibilite.formulaire')); ?>"
                    class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white/10 transition">
                    Verifier disponibilite
                </a>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\STORE ONE\Downloads\riad\riad\resources\views/home.blade.php ENDPATH**/ ?>