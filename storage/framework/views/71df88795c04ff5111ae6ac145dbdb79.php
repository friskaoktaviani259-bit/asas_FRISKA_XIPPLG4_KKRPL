

<?php $__env->startSection('title', 'Detail Guru - ' . $guru->nama); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto px-6 py-10">
    <div class="mb-6">
        <a href="<?php echo e(route('guru.index')); ?>" class="inline-flex items-center gap-2 bg-white/90 hover:bg-white text-[#3F5887] font-bold text-xs px-4 py-2.5 rounded-full shadow transition">
            ← Kembali ke Data Guru
        </a>
    </div>

    <div class="bg-white rounded-3xl shadow-xl overflow-hidden grid md:grid-cols-12 border border-white">
        <div class="md:col-span-4 bg-[#DCE9F5] p-8 flex flex-col justify-center items-center text-center">
            <h2 class="text-4xl font-black text-[#3F5887] tracking-wider">PPLG</h2>
            <p class="text-xs font-semibold text-slate-600 mt-2 leading-relaxed">
                Web Profil & Informasi<br>Jurusan PPLG<br>SMKN 4 Tasikmalaya
            </p>
        </div>

        <div class="md:col-span-8 p-8 space-y-6">
            <div class="flex items-center gap-4">
                <img src="<?php echo e($guru->foto ? asset('storage/' . $guru->foto) : 'https://ui-avatars.com/api/?name=' . urlencode($guru->nama) . '&background=3F5887&color=fff&size=128'); ?>"
                     alt="<?php echo e($guru->nama); ?>" class="w-20 h-20 rounded-full object-cover border-4 border-[#DCE9F5] shadow">
                <div>
                    <h1 class="text-2xl font-extrabold text-slate-900"><?php echo e($guru->nama); ?></h1>
                    <p class="text-sm text-slate-500 font-medium"><?php echo e($guru->jabatan); ?></p>
                </div>
            </div>

            <div class="space-y-3 pt-2">
                <span class="inline-block bg-[#3F5887] text-white text-xs font-bold px-4 py-1 rounded-full">Informasi Guru</span>
                <div class="border border-slate-200 rounded-2xl divide-y divide-slate-100 text-sm">
                    <div class="p-3.5 flex justify-between"><span class="text-slate-500">Nama Guru</span><span class="font-bold"><?php echo e($guru->nama); ?></span></div>
                    <div class="p-3.5 flex justify-between"><span class="text-slate-500">NIP</span><span class="font-bold"><?php echo e($guru->nip); ?></span></div>
                    <div class="p-3.5 flex justify-between"><span class="text-slate-500">Mata Pelajaran</span><span class="font-bold"><?php echo e($guru->mata_pelajaran); ?></span></div>
                    <div class="p-3.5 flex justify-between"><span class="text-slate-500">Jenis Kelamin</span><span class="font-bold"><?php echo e($guru->jenis_kelamin); ?></span></div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\asasfriska\resources\views/public/detail-guru.blade.php ENDPATH**/ ?>