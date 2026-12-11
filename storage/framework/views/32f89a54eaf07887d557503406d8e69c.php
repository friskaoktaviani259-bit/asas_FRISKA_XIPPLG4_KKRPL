<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Jurusan PPLG - SMKN 4 Tasikmalaya'); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .bg-pplg-gradient {
            background: linear-gradient(180deg, #B4D2ED 0%, #9EC2E3 50%, #ACCDE9 100%);
        }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body x-data="{ menuOpen: false }" class="bg-pplg-gradient min-h-screen flex flex-col text-slate-800">

    <!-- Navbar Atas -->
    <header class="bg-white sticky top-0 z-50 border-b border-slate-200/80 shadow-xs">
        <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between gap-4">
            <a href="<?php echo e(route('beranda')); ?>" class="flex items-center gap-2.5 shrink-0">
                <div class="w-9 h-9 bg-[#3F5887] text-white rounded-lg flex items-center justify-center font-extrabold text-sm">
                    4
                </div>
                <div class="leading-tight">
                    <span class="font-extrabold text-slate-900 block text-xs">SMKN 4</span>
                    <span class="text-[11px] text-slate-500 font-semibold">Tasikmalaya</span>
                </div>
            </a>

            <div class="flex items-center gap-6 md:gap-8">
                <nav class="flex items-center gap-5 md:gap-7 text-xs md:text-sm font-bold">
                    <a href="<?php echo e(route('beranda')); ?>"
                       class="<?php echo e(request()->routeIs('beranda') ? 'text-[#3F5887] underline underline-offset-8 decoration-2' : 'text-slate-700 hover:text-[#3F5887]'); ?>">
                        Beranda
                    </a>
                    <a href="<?php echo e(route('guru.index')); ?>"
                       class="<?php echo e(request()->routeIs('guru.*') ? 'text-[#3F5887] underline underline-offset-8 decoration-2' : 'text-slate-700 hover:text-[#3F5887]'); ?>">
                        Data Guru
                    </a>
                    <a href="<?php echo e(route('tentang')); ?>"
                       class="<?php echo e(request()->routeIs('tentang') ? 'text-[#3F5887] underline underline-offset-8 decoration-2' : 'text-slate-700 hover:text-[#3F5887]'); ?>">
                        Tentang
                    </a>
                </nav>

                <!-- Tombol Hamburger -->
                <button type="button" @click="menuOpen = !menuOpen"
                        aria-label="Buka menu"
                        class="w-9 h-9 rounded-lg hover:bg-slate-100 flex items-center justify-center text-slate-800 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Dropdown Menu Hamburger -->
        <div x-show="menuOpen" @click.outside="menuOpen = false" x-cloak
             class="border-t border-slate-100 bg-white shadow-lg">
            <div class="max-w-6xl mx-auto px-6 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-xs">
                <span class="text-slate-500 font-medium">Akses Cepat Jurusan PPLG SMKN 4 Tasikmalaya</span>
                <div class="flex items-center gap-3">
                    <?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(route('admin.dashboard')); ?>" class="bg-[#3F5887] text-white font-bold px-4 py-2 rounded-lg hover:bg-slate-800 transition">
                            Panel Admin
                        </a>
                        <form method="POST" action="<?php echo e(route('logout')); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="bg-red-50 text-red-600 font-bold px-4 py-2 rounded-lg hover:bg-red-600 hover:text-white transition">
                                Logout
                            </button>
                        </form>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="bg-[#3F5887] text-white font-bold px-4 py-2 rounded-lg hover:bg-slate-800 transition">
                            Login Admin
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <main class="flex-grow">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

   <footer class="bg-white py-6 mt-16 border-t border-slate-200 text-center space-y-1">
    <p class="font-extrabold text-slate-800 text-sm">Jurusan PPLG — SMKN 4 Tasikmalaya</p>
    <p class="text-xs text-slate-500 font-medium">
        Pengembangan Perangkat Lunak dan Gim • Dibuat oleh Friska Oktaviani (XI PPLG 4) • © 2026
    </p>
</footer>

</body>
</html><?php /**PATH C:\laragon\www\asasfriska\resources\views/layouts/public.blade.php ENDPATH**/ ?>