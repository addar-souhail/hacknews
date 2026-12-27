<?php
use Livewire\Component;
use App\Models\Article;
use App\Models\Category;
?>

<div class="min-h-screen bg-[#0B0F14] text-[#F3F4F6]">

    <!-- Navbar -->
    <nav class="border-b border-gray-800 bg-[#111827]">
        <div class="max-w-7xl mx-auto px-6 py-5 flex justify-between items-center">

            <a href="/" class="text-2xl font-black tracking-tight">
                HACK<span class="text-blue-500">NEWS</span>
            </a>

            <div class="hidden md:flex gap-8 text-sm text-gray-300">
                <a href="/" class="hover:text-blue-400 transition">Home</a>
                <a href="#latest" class="hover:text-blue-400 transition">Latest News</a>
                <a href="#categories" class="hover:text-blue-400 transition">Categories</a>
            </div>

            <span class="text-xs text-cyan-400 border border-cyan-900 px-3 py-2 rounded-full">
                CYBER INTELLIGENCE
            </span>

        </div>
    </nav>

    <!-- Hero -->
    <section class="max-w-7xl mx-auto px-6 pt-16 pb-12">

        <div class="mb-10">

            <p class="text-blue-400 uppercase tracking-[0.3em] text-xs font-bold">
                Your Daily Cyber Intelligence
            </p>

            <h1 class="text-4xl md:text-6xl font-black mt-4 leading-tight">
                Stay Ahead of <br>
                <span class="text-blue-500">Cyber Threats.</span>
            </h1>

            <p class="text-gray-400 mt-5 max-w-xl leading-7">
                Discover the latest cybersecurity news, technology updates,
                AI innovations and programming insights.
            </p>

        </div>

        <!-- Search Bar -->
        <div class="max-w-2xl mb-10">

            <div class="relative">

                <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">

                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5 text-gray-500"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <circle cx="11" cy="11" r="7"></circle>
                        <path stroke-linecap="round" d="m20 20-4-4"></path>
                    </svg>

                </div>

                <input
                    type="text"
                    wire:model.live.debounce.400ms="search"
                    placeholder="Search cybersecurity news, AI, technology..."
                    class="w-full bg-[#161D27] border border-gray-700 rounded-xl py-4 pl-12 pr-12 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition"
                >

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($search !== ''): ?>

                    <button
                        type="button"
                        wire:click="$set('search', '')"
                        class="absolute inset-y-0 right-0 px-4 text-gray-400 hover:text-white transition"
                        aria-label="Clear search"
                    >
                        ✕
                    </button>

                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            </div>

            <p class="text-xs text-gray-500 mt-3">
                Search across articles, cybersecurity threats and technology updates.
            </p>

        </div>

        <!-- Featured Article -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($featured): ?>

            <div class="grid md:grid-cols-2 bg-[#161D27] border border-gray-800 rounded-2xl overflow-hidden">

                <!-- Featured Image -->
                <a
                    href="<?php echo e(route('article.show', ['slug' => $featured->slug])); ?>"
                    class="block min-h-64 bg-[#111827] overflow-hidden"
                >

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($featured->featured_image): ?>

                        <img
                            src="<?php echo e(asset('storage/' . $featured->featured_image)); ?>"
                            class="w-full h-full min-h-64 object-cover hover:scale-105 transition duration-500"
                            alt="<?php echo e($featured->title); ?>"
                        >

                    <?php else: ?>

                        <div class="h-full min-h-64 flex items-center justify-center text-blue-500">
                            <span class="text-6xl font-black">H/N</span>
                        </div>

                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                </a>

                <!-- Featured Content -->
                <div class="p-8 md:p-10 flex flex-col justify-center">

                    <span class="text-blue-400 text-xs uppercase tracking-widest font-bold">
                        Featured Article
                    </span>

                    <span class="text-sm text-cyan-400 mt-4">
                        <?php echo e($featured->category->name ?? 'Technology'); ?>

                    </span>

                    <a
                        href="<?php echo e(route('article.show', ['slug' => $featured->slug])); ?>"
                        class="text-2xl md:text-3xl font-bold mt-3 leading-snug hover:text-blue-400 transition"
                    >
                        <?php echo e($featured->title); ?>

                    </a>

                    <p class="text-gray-400 mt-4 leading-7">
                        <?php echo e($featured->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($featured->content), 180)); ?>

                    </p>

                    <div class="mt-6 text-sm text-gray-500">

                        <?php echo e($featured->published_at?->format('M d, Y')); ?>


                        <span class="mx-2">•</span>

                        <?php echo e($featured->user->name ?? 'Hack News'); ?>


                    </div>

                    <a
                        href="<?php echo e(route('article.show', ['slug' => $featured->slug])); ?>"
                        class="mt-6 inline-flex items-center gap-2 text-blue-400 hover:text-cyan-400 font-semibold transition"
                    >
                        Read Full Article
                        <span>→</span>
                    </a>

                </div>

            </div>

        <?php else: ?>

            <div class="bg-[#161D27] border border-gray-800 rounded-2xl p-10 text-center">

                <h2 class="text-2xl font-bold">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($search !== ''): ?>
                        No Search Results
                    <?php else: ?>
                        No published articles yet
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </h2>

                <p class="text-gray-400 mt-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($search !== ''): ?>
                        Try another keyword or change the selected category.
                    <?php else: ?>
                        New cybersecurity stories will appear here soon.
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </p>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($search !== '' || $category !== 'all'): ?>

                    <button
                        wire:click="$set('search', ''); $set('category', 'all')"
                        class="mt-5 px-5 py-2 bg-blue-600 hover:bg-blue-700 rounded-lg text-sm font-semibold transition"
                    >
                        Clear Filters
                    </button>

                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            </div>

        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    </section>

    <!-- Categories -->
    <section id="categories" class="max-w-7xl mx-auto px-6 py-8">

        <h2 class="text-xl font-bold mb-5">
            Explore Categories
        </h2>

        <div class="flex flex-wrap gap-3">

            <button
                wire:click="filterByCategory('all')"
                class="px-5 py-2 rounded-full border text-sm transition
                <?php echo e($category === 'all'
                    ? 'bg-blue-600 border-blue-600 text-white'
                    : 'border-gray-700 text-gray-400 hover:border-blue-500'); ?>"
            >
                All News
            </button>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>

                <button
                    wire:click="filterByCategory('<?php echo e($item->slug); ?>')"
                    class="px-5 py-2 rounded-full border text-sm transition
                    <?php echo e($category === $item->slug
                        ? 'bg-blue-600 border-blue-600 text-white'
                        : 'border-gray-700 text-gray-400 hover:border-blue-500'); ?>"
                >
                    <?php echo e($item->name); ?>

                </button>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

        </div>

    </section>

    <!-- Latest News -->
    <section id="latest" class="max-w-7xl mx-auto px-6 py-12">

        <div class="flex justify-between items-center mb-8">

            <div>

                <p class="text-blue-400 text-xs uppercase tracking-widest">
                    Stay Informed
                </p>

                <h2 class="text-3xl font-bold mt-2">
                    Latest News
                </h2>

            </div>

            <span class="text-gray-500 text-sm">
                <?php echo e($totalArticles); ?> Articles
            </span>

        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($articles->isNotEmpty()): ?>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $articles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>

                    <article class="bg-[#161D27] border border-gray-800 rounded-xl overflow-hidden hover:border-blue-500 transition">

                        <!-- Article Image -->
                        <a
                            href="<?php echo e(route('article.show', ['slug' => $article->slug])); ?>"
                            class="block h-52 bg-[#111827] overflow-hidden"
                        >

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($article->featured_image): ?>

                                <img
                                    src="<?php echo e(asset('storage/' . $article->featured_image)); ?>"
                                    alt="<?php echo e($article->title); ?>"
                                    class="w-full h-full object-cover hover:scale-105 transition duration-500"
                                >

                            <?php else: ?>

                                <div class="h-full flex items-center justify-center text-blue-500 text-4xl font-black">
                                    H/N
                                </div>

                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        </a>

                        <!-- Article Content -->
                        <div class="p-5">

                            <span class="text-xs text-cyan-400">
                                <?php echo e($article->category->name ?? 'Technology'); ?>

                            </span>

                            <a
                                href="<?php echo e(route('article.show', ['slug' => $article->slug])); ?>"
                                class="block text-lg font-bold mt-3 leading-snug hover:text-blue-400 transition"
                            >
                                <?php echo e($article->title); ?>

                            </a>

                            <p class="text-gray-400 text-sm mt-3 leading-6">
                                <?php echo e($article->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($article->content), 120)); ?>

                            </p>

                            <div class="border-t border-gray-800 mt-5 pt-4 flex justify-between text-xs text-gray-500">

                                <span>
                                    <?php echo e($article->user->name ?? 'Hack News'); ?>

                                </span>

                                <span>
                                    <?php echo e($article->published_at?->format('M d, Y')); ?>

                                </span>

                            </div>

                            <a
                                href="<?php echo e(route('article.show', ['slug' => $article->slug])); ?>"
                                class="inline-flex items-center gap-2 mt-5 text-sm text-blue-400 hover:text-cyan-400 font-semibold transition"
                            >
                                Read More
                                <span>→</span>
                            </a>

                        </div>

                    </article>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

            </div>

        <?php else: ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($featured): ?>

                <p class="text-gray-500 text-center py-10">
                    No more articles found. Try another search.
                </p>

            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    </section>

    <!-- Footer -->
    <footer class="border-t border-gray-800 bg-[#111827] mt-16">

        <div class="max-w-7xl mx-auto px-6 py-8 flex flex-col md:flex-row justify-between gap-4">

            <div class="font-black text-xl">
                HACK<span class="text-blue-500">NEWS</span>
            </div>

            <p class="text-gray-500 text-sm">
                © <?php echo e(date('Y')); ?> Hack News. All rights reserved.
            </p>

            <p class="text-cyan-400 text-sm">
                Stay Secure. Stay Informed.
            </p>

        </div>

    </footer>

</div><?php /**PATH C:\Users\souha\Documents\projects\hack-news\storage\framework\views/livewire/views/bb0e9cec.blade.php ENDPATH**/ ?>