<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Jurusan PPLG</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-[#B4D2ED] min-h-screen flex items-center justify-center p-4 text-slate-800">

    <div class="max-w-3xl w-full bg-white rounded-3xl shadow-2xl overflow-hidden grid md:grid-cols-12">
        <div class="md:col-span-5 bg-[#DCE9F5] p-8 flex flex-col justify-between">
            <div class="text-4xl">💻</div>
            <div class="space-y-2">
                <p class="text-xs font-bold uppercase tracking-wider text-[#3F5887]">Welcome To</p>
                <h1 class="text-2xl font-extrabold text-slate-900">Jurusan PPLG</h1>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Masuk sebagai admin untuk mengelola beranda, data guru, dan profil pembuat.
                </p>
            </div>
            <p class="text-xs font-bold text-[#3F5887]">SMKN 4 Tasikmalaya</p>
        </div>

        <div class="md:col-span-7 p-8 md:p-10 space-y-6">
            <div>
                <span class="inline-block bg-[#DCE9F5] text-[#3F5887] text-[11px] font-bold px-3 py-1 rounded-full mb-2">
                    Admin Area
                </span>
                <h2 class="text-2xl font-extrabold text-slate-900">Selamat Datang!</h2>
                <p class="text-xs text-slate-500">Silakan masuk menggunakan akun admin.</p>
            </div>

            <?php if($errors->any()): ?>
                <div class="bg-red-50 border border-red-200 text-red-600 text-xs p-3.5 rounded-xl font-semibold">
                    <?php echo e($errors->first()); ?>

                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('login.proses')); ?>" class="space-y-4">
                <?php echo csrf_field(); ?>
                <div>
                    <label for="email" class="block text-xs font-bold text-slate-700 mb-1">Email Address</label>
                    <input id="email" type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-[#3F5887]">
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-slate-700 mb-1">Password</label>
                    <input id="password" type="password" name="password" required
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-[#3F5887]">
                </div>

                <button type="submit" class="w-full bg-[#3F5887] hover:bg-slate-800 text-white font-bold py-3 rounded-xl text-sm transition shadow-lg">
                    Masuk →
                </button>
            </form>

            <div class="text-center pt-2">
                <a href="<?php echo e(route('beranda')); ?>" class="text-xs font-semibold text-slate-500 hover:text-[#3F5887]">
                    ← Kembali ke Beranda Tamu
                </a>
            </div>
        </div>
    </div>

</body>
</html><?php /**PATH C:\laragon\www\asasfriska\resources\views/auth/login.blade.php ENDPATH**/ ?>