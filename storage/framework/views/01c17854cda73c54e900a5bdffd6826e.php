

<?php $__env->startSection('title', 'Data Guru - Jurusan PPLG'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-5xl mx-auto px-6 py-10 space-y-8">
    <div class="bg-white/95 rounded-3xl p-8 shadow-lg flex items-center justify-between border border-white">
        <div>
            <h1 class="text-3xl font-extrabold text-[#3F5887]">Data Guru</h1>
            <p class="text-slate-600 font-medium mt-1 text-sm">Daftar guru pengajar Jurusan PPLG SMKN 4 Tasikmalaya</p>
        </div>
        <div class="text-4xl hidden sm:block">👩‍🏫👨‍🏫</div>
    </div>

    <div class="grid sm:grid-cols-2 md:grid-cols-4 gap-6">
        <?php $__currentLoopData = $gurus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('guru.show', $guru->id)); ?>"
               class="bg-white rounded-3xl p-6 shadow-lg hover:-translate-y-1.5 transition text-center border border-slate-100 group">
                <div class="w-24 h-24 mx-auto rounded-full overflow-hidden bg-blue-100 border-4 border-[#B4D2ED] mb-4">
                    <img src="<?php echo e($guru->foto ? asset('storage/' . $guru->foto) : 'https://ui-avatars.com/api/?name=' . urlencode($guru->nama) . '&background=3F5887&color=fff&size=128'); ?>"
                         alt="<?php echo e($guru->nama); ?>" class="w-full h-full object-cover">
                </div>
                <h2 class="font-extrabold text-slate-900 group-hover:text-[#3F5887] transition"><?php echo e($guru->nama); ?></h2>
                <p class="text-xs text-slate-500 mt-1"><?php echo e($guru->mata_pelajaran); ?></p>
                <span class="inline-block mt-4 text-[11px] font-bold bg-[#DCE9F5] text-[#3F5887] px-3 py-1 rounded-full">
                    Lihat Detail →
                </span>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\asasfriska\resources\views/public/data-guru.blade.php ENDPATH**/ ?>