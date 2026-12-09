

<?php $__env->startSection('title', 'Beranda - Jurusan PPLG SMKN 4 Tasikmalaya'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-6xl mx-auto px-6 pt-10 pb-6 space-y-10">

    <!-- Hero -->
    <div class="grid md:grid-cols-12 items-center gap-8">
        <div class="md:col-span-7 space-y-4">
            <h1 class="text-5xl md:text-6xl font-extrabold text-slate-900 tracking-tight">
                <?php echo e($setting->hero_judul); ?>

            </h1>
            <div class="inline-block bg-[#3F5887] text-white px-6 py-2.5 rounded-full font-semibold text-sm md:text-base shadow-md">
                <?php echo e($setting->hero_subjudul); ?>

            </div>
            <p class="text-lg font-medium text-slate-800 pt-1">
                <?php echo e($setting->hero_tagline); ?>

            </p>
        </div>

        <div class="md:col-span-5 flex justify-center">
            <img src="https://img.freepik.com/free-vector/cute-boy-girl-student-uniform-cartoon-illustration_138676-2905.jpg"
                 alt="Ilustrasi Siswa PPLG"
                 class="w-72 h-72 object-cover rounded-3xl shadow-xl border-4 border-white/80">
        </div>
    </div>

    <!-- 3 Kartu Cepat -->
    <div class="grid md:grid-cols-3 gap-6">
        <a href="<?php echo e(route('guru.index')); ?>" class="bg-white rounded-3xl p-5 shadow-lg hover:-translate-y-1 transition flex items-center gap-4">
            <div class="w-14 h-14 bg-blue-50 text-[#3F5887] rounded-2xl flex items-center justify-center text-2xl">👥</div>
            <div>
                <h2 class="font-bold text-slate-900">Data Guru PPLG</h2>
                <span class="text-xs font-bold text-[#3F5887]">Lihat Detail →</span>
            </div>
        </a>

        <a href="#dokumentasi" class="bg-white rounded-3xl p-5 shadow-lg hover:-translate-y-1 transition flex items-center gap-4">
            <div class="w-14 h-14 bg-blue-50 text-[#3F5887] rounded-2xl flex items-center justify-center text-2xl">💻</div>
            <div>
                <h2 class="font-bold text-slate-900">Kegiatan Kami</h2>
                <span class="text-xs font-bold text-[#3F5887]">Lihat Detail →</span>
            </div>
        </a>

        <a href="<?php echo e(route('tentang')); ?>" class="bg-white rounded-3xl p-5 shadow-lg hover:-translate-y-1 transition flex items-center gap-4">
            <div class="w-14 h-14 bg-blue-50 text-[#3F5887] rounded-2xl flex items-center justify-center text-2xl">👤</div>
            <div>
                <h2 class="font-bold text-slate-900">Profil</h2>
                <span class="text-xs font-bold text-[#3F5887]">Lihat Detail →</span>
            </div>
        </a>
    </div>

    <!-- Statistik -->
    <div class="bg-[#4B6494] rounded-3xl shadow-xl overflow-hidden">
        <div class="px-8 py-4 text-white font-bold text-lg">Statistik Jurusan PPLG</div>
        <div class="bg-white rounded-t-3xl p-8 grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
            <div>
                <div class="text-4xl mb-2">🎓</div>
                <div class="text-2xl font-extrabold text-[#3F5887]"><?php echo e($setting->stat_siswa); ?></div>
                <div class="text-xs font-medium text-slate-500">Siswa Aktif</div>
            </div>
            <div>
                <div class="text-4xl mb-2">👨‍🏫</div>
                <div class="text-2xl font-extrabold text-[#3F5887]"><?php echo e($setting->stat_guru); ?></div>
                <div class="text-xs font-medium text-slate-500">Guru Profesional</div>
            </div>
            <div>
                <div class="text-4xl mb-2">🖥️</div>
                <div class="text-2xl font-extrabold text-[#3F5887]"><?php echo e($setting->stat_ruang); ?></div>
                <div class="text-xs font-medium text-slate-500">Ruang Praktik</div>
            </div>
            <div>
                <div class="text-4xl mb-2">📅</div>
                <div class="text-2xl font-extrabold text-[#3F5887]"><?php echo e($setting->stat_tahun); ?></div>
                <div class="text-xs font-medium text-slate-500">Tahun Berdiri</div>
            </div>
        </div>
    </div>

    <!-- Tentang Jurusan & Bidang Keahlian -->
    <div class="grid md:grid-cols-12 gap-6">
        <div class="md:col-span-7 bg-white rounded-3xl p-8 shadow-xl flex flex-col sm:flex-row items-center gap-6">
            <div class="w-28 h-28 shrink-0 bg-slate-900 rounded-2xl flex items-center justify-center text-white text-5xl font-black">
                P•
            </div>
            <div class="space-y-3">
                <span class="inline-block bg-[#4B6494] text-white text-xs font-bold px-4 py-1.5 rounded-full">
                    Tentang Jurusan PPLG
                </span>
                <p class="text-sm leading-relaxed text-slate-700 text-justify">
                    <?php echo e($setting->tentang_jurusan); ?>

                </p>
            </div>
        </div>

        <div class="md:col-span-5 bg-[#4B6494] rounded-3xl shadow-xl overflow-hidden flex flex-col">
            <div class="py-3 text-center text-white font-bold">Bidang Keahlian</div>
            <div class="bg-white rounded-t-3xl p-5 flex-grow grid grid-cols-2 gap-3">
                <div class="bg-[#DCE9F5] border border-[#9BB9D8] rounded-2xl p-3 text-center">
                    <span class="text-2xl block">🌐</span>
                    <span class="text-[11px] font-bold">Pengembangan Web</span>
                </div>
                <div class="bg-[#DCE9F5] border border-[#9BB9D8] rounded-2xl p-3 text-center">
                    <span class="text-2xl block">📱</span>
                    <span class="text-[11px] font-bold">Pemrograman Aplikasi</span>
                </div>
                <div class="bg-[#DCE9F5] border border-[#9BB9D8] rounded-2xl p-3 text-center">
                    <span class="text-2xl block">🗄️</span>
                    <span class="text-[11px] font-bold">Database</span>
                </div>
                <div class="bg-[#DCE9F5] border border-[#9BB9D8] rounded-2xl p-3 text-center">
                    <span class="text-2xl block">🎮</span>
                    <span class="text-[11px] font-bold">Pemrograman Gim</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Fasilitas & Kurikulum -->
    <div class="grid md:grid-cols-2 gap-6">
        <div class="bg-[#4B6494] rounded-3xl shadow-xl overflow-hidden flex flex-col">
            <div class="py-3 text-center text-white font-bold">Fasilitas Jurusan</div>
            <div class="bg-white rounded-t-3xl p-6 flex-grow flex flex-col sm:flex-row items-center gap-5">
                <img src="https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=400"
                     alt="Lab Komputer" class="w-40 h-32 object-cover rounded-2xl shadow">
                <div class="space-y-2 text-xs">
                    <p class="font-bold text-[#3F5887]">Fasilitas lengkap untuk mendukung proses kegiatan belajar dan praktik siswa PPLG.</p>
                    <ul class="space-y-1.5 text-slate-700 font-medium">
                        <li>✅ Lab komputer modern</li>
                        <li>✅ Perangkat praktik</li>
                        <li>✅ Internet Cepat</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="bg-[#4B6494] rounded-3xl shadow-xl overflow-hidden flex flex-col">
            <div class="py-3 text-center text-white font-bold">Kurikulum</div>
            <div class="bg-white rounded-t-3xl p-6 flex-grow flex items-center justify-between gap-4">
                <p class="text-xs leading-relaxed text-slate-700">
                    <?php echo e($setting->kurikulum_jurusan); ?>

                </p>
                <div class="text-5xl shrink-0">📚</div>
            </div>
        </div>
    </div>

    <!-- Dokumentasi Kegiatan -->
    <div id="dokumentasi" class="bg-[#4B6494] rounded-3xl shadow-xl overflow-hidden">
        <div class="px-8 py-3.5 text-white font-bold">Dokumentasi Kegiatan</div>
        <div class="bg-white rounded-t-3xl p-6 grid grid-cols-2 md:grid-cols-5 gap-4">
            <img src="https://images.unsplash.com/photo-1531482615713-2afd69097998?w=400" class="h-28 w-full object-cover rounded-2xl shadow">
            <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=400" class="h-28 w-full object-cover rounded-2xl shadow">
            <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=400" class="h-28 w-full object-cover rounded-2xl shadow">
            <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=400" class="h-28 w-full object-cover rounded-2xl shadow">
            <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?w=400" class="h-28 w-full object-cover rounded-2xl shadow col-span-2 md:col-span-1">
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\asasfriska\resources\views/public/beranda.blade.php ENDPATH**/ ?>