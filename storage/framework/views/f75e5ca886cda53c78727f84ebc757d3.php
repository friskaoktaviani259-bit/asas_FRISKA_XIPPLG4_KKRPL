

<?php $__env->startSection('title', 'Profil Pembuat - Jurusan PPLG SMKN 4 Tasikmalaya'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .bg-grid-soft {
        background-color: #DCEAF7;
        background-image:
            linear-gradient(to right, rgba(255, 255, 255, 0.45) 1px, transparent 1px),
            linear-gradient(to bottom, rgba(255, 255, 255, 0.45) 1px, transparent 1px);
        background-size: 28px 28px;
    }
    .font-hand {
        font-family: 'Comic Sans MS', 'Chalkboard SE', 'Plus Jakarta Sans', cursive, sans-serif;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<?php
    $nama = $setting->pembuat_nama ?? 'Friska Oktaviani';
    $kelas = $setting->pembuat_kelas ?? 'XI PPLG 4';
    $sekolah = $setting->pembuat_sekolah ?? 'SMKN 4 Tasikmalaya';
    $ttl = $setting->pembuat_ttl ?? 'Tasikmalaya, 07 Oktober 2009';
    $jurusan = $setting->pembuat_jurusan ?? 'PPLG';
    $sapaan = $setting->pembuat_bio ?? 'Halo! 👋 Saya adalah pembuat website ini. Terima kasih sudah mengunjungi profil saya. Semoga informasi yang saya berikan dapat bermanfaat dan menambah wawasan untuk kalian semua!';
    $pesanSingkat = $setting->pembuat_pesan ?? 'Terima kasih telah mengunjungi website ini. Semoga informasi yang ada disini bermanfaat ya! ♡';

    // Data hobi (bisa di-override lewat $setting->pembuat_hobi berupa array atau teks dipisah koma)
    $defaultHobi = [
        [
            'nama' => 'Memasak',
            'ikon' => '👩‍🍳',
            'gambar' => 'images/hobi-masak.png',
            'deskripsi' => 'Eksperimen resep rumahan & camilan manis',
            'badge' => 'Dapur & Resep',
        ],
        [
            'nama' => 'Mendengarkan Musik',
            'ikon' => '🎧',
            'gambar' => 'images/hobi-musik.png',
            'deskripsi' => 'Teman santai & fokus saat coding',
            'badge' => 'Playlist Harian',
        ],
    ];

    $hobiList = $defaultHobi;
    if (!empty($setting->pembuat_hobi)) {
        if (is_array($setting->pembuat_hobi)) {
            $hobiList = collect($setting->pembuat_hobi)->map(function ($item, $idx) use ($defaultHobi) {
                $fallback = $defaultHobi[$idx] ?? [
                    'nama' => 'Hobi',
                    'ikon' => '✨',
                    'gambar' => null,
                    'deskripsi' => 'Aktivitas favorit di waktu luang',
                    'badge' => 'Favorit',
                ];
                if (is_array($item)) {
                    return array_merge($fallback, $item);
                }
                return array_merge($fallback, ['nama' => (string) $item]);
            })->all();
        } elseif (is_string($setting->pembuat_hobi)) {
            $parsed = array_filter(array_map('trim', explode(',', $setting->pembuat_hobi)));
            if (!empty($parsed)) {
                $hobiList = collect(array_values($parsed))->map(function ($namaHobi, $idx) use ($defaultHobi) {
                    $fallback = $defaultHobi[$idx] ?? [
                        'ikon' => '✨',
                        'gambar' => null,
                        'deskripsi' => 'Aktivitas favorit di waktu luang',
                        'badge' => 'Favorit',
                    ];
                    return [
                        'nama' => $namaHobi,
                        'ikon' => $fallback['ikon'],
                        'gambar' => $fallback['gambar'],
                        'deskripsi' => $fallback['deskripsi'],
                        'badge' => $fallback['badge'],
                    ];
                })->all();
            }
        }
    }

    // Resolusi foto profil: prioritas public/images/friska.jpg, lalu $setting->pembuat_foto, lalu fallback avatar
    $fotoProfil = null;
    if (file_exists(public_path('images/friska.jpg'))) {
        $fotoProfil = asset('images/friska.jpg');
    } elseif (!empty($setting->pembuat_foto)) {
        if (\Illuminate\Support\Str::startsWith($setting->pembuat_foto, ['http://', 'https://'])) {
            $fotoProfil = $setting->pembuat_foto;
        } elseif (file_exists(public_path('storage/' . ltrim($setting->pembuat_foto, '/')))) {
            $fotoProfil = asset('storage/' . ltrim($setting->pembuat_foto, '/'));
        } elseif (file_exists(public_path(ltrim($setting->pembuat_foto, '/')))) {
            $fotoProfil = asset(ltrim($setting->pembuat_foto, '/'));
        }
    }

    if (!$fotoProfil) {
        foreach (['friska-avatar.png', 'friska-avatar.jpg', 'friska-avatar.jpeg', 'friska-avatar.webp'] as $filename) {
            if (file_exists(public_path('images/' . $filename))) {
                $fotoProfil = asset('images/' . $filename);
                break;
            }
        }
    }

    // Inisial otomatis dari nama
    $initials = collect(explode(' ', trim($nama)))
        ->filter()
        ->take(2)
        ->map(fn($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
?>

<section class="bg-grid-soft relative overflow-hidden py-10 px-4 sm:px-6">
    <!-- Dekorasi Awan / Lingkaran Sudut -->
    <div class="pointer-events-none absolute -top-10 -left-12 w-44 h-44 rounded-full bg-[#B9D6F0]/70 blur-[1px]"></div>
    <div class="pointer-events-none absolute top-16 -right-14 w-48 h-48 rounded-full bg-[#B9D6F0]/60"></div>
    <div class="pointer-events-none absolute -bottom-12 left-10 w-52 h-32 rounded-full bg-[#B9D6F0]/75"></div>
    <div class="pointer-events-none absolute -bottom-10 right-8 w-56 h-32 rounded-full bg-[#B9D6F0]/75"></div>

    <div class="relative z-10 max-w-4xl mx-auto space-y-6">

        <!-- Badge Judul Atas -->
        <div class="flex items-center justify-center gap-3">
            <span class="text-[#3F5887] font-bold text-lg select-none">✦</span>
            <div class="inline-flex items-center gap-2.5 bg-white/95 border border-white px-5 py-2 rounded-full shadow-sm">
                <span class="w-7 h-7 rounded-full bg-[#3F5887] text-white flex items-center justify-center text-xs">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/>
                    </svg>
                </span>
                <span class="font-extrabold text-[#23365A] text-sm sm:text-base tracking-tight">
                    Profil Pembuat
                </span>
            </div>
            <span class="text-[#3F5887] font-bold text-lg select-none">✦</span>
        </div>

        <!-- Kartu Utama Profil -->
        <div class="relative bg-white/95 rounded-3xl p-6 sm:p-8 shadow-md border border-white">
            <!-- Badge "Keep Coding!" di Pojok Kanan Atas -->
            <div class="hidden sm:flex items-center gap-1.5 absolute -top-3 right-6 bg-[#EBF3FB] border border-[#C7DDF2] text-[#2D4573] text-xs font-extrabold px-4 py-2 rounded-2xl shadow-sm rotate-3">
                <span>Keep Coding!</span>
                <span class="text-[#4D73B0]">♡</span>
            </div>

            <!-- Bintang Kecil Dekoratif -->
            <span class="hidden md:inline-block absolute bottom-10 right-6 text-[#6D93C9] text-sm">✦</span>
            <span class="hidden md:inline-block absolute -bottom-5 right-2 text-[#6D93C9] text-lg">✦</span>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
                <!-- Kolom Foto / Avatar -->
                <div class="md:col-span-4 flex justify-center relative">
                    <!-- Mahkota Kecil di Pojok Kiri Atas Foto -->
                    <div class="w-10 h-10 rounded-xl bg-[#DCEBFA] border-2 border-white shadow-sm flex items-center justify-center text-[#3F5887] -rotate-12 absolute -top-3 left-4 sm:left-6 z-10">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M5 18h14l1.5-9-4.5 3-4-6-4 6-4.5-3L5 18zm0 2h14v2H5v-2z"/>
                        </svg>
                    </div>

                    <div class="w-44 h-52 sm:w-48 sm:h-56 rounded-3xl bg-[#E8F2FC] p-2 shadow-inner border border-[#D4E6F7] overflow-hidden flex items-center justify-center">
                        <?php if($fotoProfil): ?>
                            <img src="<?php echo e($fotoProfil); ?>" alt="Foto <?php echo e($nama); ?>"
                                 class="w-full h-full object-cover object-top rounded-2xl">
                        <?php else: ?>
                            <div class="w-full h-full rounded-2xl bg-gradient-to-b from-[#DCEBFA] to-[#C2DCF5] flex flex-col items-center justify-center text-[#2D4573] p-4 text-center">
                                <span class="w-16 h-16 rounded-full bg-white text-[#3F5887] font-extrabold text-xl flex items-center justify-center shadow-sm mb-2">
                                    <?php echo e($initials ?: 'FO'); ?>

                                </span>
                                <span class="text-xs font-bold"><?php echo e($nama); ?></span>
                                <span class="text-[11px] text-[#4B6FA8] mt-1">public/images/friska.jpg</span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Hati Kecil di Pojok Kanan Bawah Foto -->
                    <span class="w-8 h-8 rounded-full bg-[#E8F2FC] border border-white text-[#3F5887] flex items-center justify-center text-sm shadow-xs absolute -bottom-2 right-4 sm:right-6">
                        ♡
                    </span>
                </div>

                <!-- Kolom Identitas & Sapaan -->
                <div class="md:col-span-8 space-y-3 relative">
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1E2F4D] tracking-tight">
                            <?php echo e($nama); ?>

                        </h1>
                        <svg class="w-12 h-5 text-[#4B6FA8] hidden sm:inline-block" viewBox="0 0 80 28" fill="none">
                            <path d="M2 16C14 4 28 24 40 12C48 4 56 20 64 14C69 10 74 14 78 14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </div>

                    <div>
                        <span class="inline-block bg-[#6B8EC4] text-white text-xs font-bold px-4 py-1.5 rounded-full shadow-2xs">
                            <?php echo e($kelas); ?> • <?php echo e($sekolah); ?>

                        </span>
                    </div>

                    <p class="text-xs sm:text-sm text-slate-700 leading-relaxed pt-1">
                        <?php echo e($sapaan); ?>

                    </p>

                    <!-- Garis Gelombang & Hati di Bawah Teks -->
                    <div class="pt-2 flex items-center justify-between pr-2">
                        <svg class="w-44 h-4 text-[#8FB0DC]" viewBox="0 0 180 16" fill="none">
                            <path d="M2 10C35 2 65 16 100 8C130 2 155 12 178 9" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                        <span class="text-[#5A7FB8] text-sm">♥</span>
                    </div>

                    <!-- Ilustrasi Laptop di Kanan Bawah -->
                    <div class="hidden sm:flex justify-end -mt-4">
                        <?php if(file_exists(public_path('images/laptop-code.png'))): ?>
                            <img src="<?php echo e(asset('images/laptop-code.png')); ?>" alt="Ilustrasi Laptop Coding"
                                 class="w-24 h-20 object-contain">
                        <?php else: ?>
                            <div class="bg-[#EBF3FB] border border-[#C9DFF4] text-[#2D4573] px-3.5 py-2 rounded-2xl text-xs font-extrabold shadow-xs">
                                &lt;/&gt;
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Baris 2: Biodata Diri & Hobi Saya -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-6">

            <!-- Kartu Biodata Diri -->
            <div class="md:col-span-6 bg-white/95 rounded-3xl p-6 shadow-md border border-white space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-7 h-7 rounded-full bg-[#3F5887] text-white flex items-center justify-center">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/>
                            </svg>
                        </span>
                        <h2 class="font-extrabold text-[#1E2F4D] text-base">Biodata Diri</h2>
                    </div>
                    <span class="text-[#6B8EC4] text-xs font-bold">✦</span>
                </div>

                <dl class="space-y-2.5 text-xs sm:text-sm">
                    <div class="grid grid-cols-12 items-center gap-2">
                        <dt class="col-span-5 flex items-center gap-2 font-bold text-[#2D4573]">
                            <span class="w-6 h-6 rounded-full bg-[#DCEBFA] text-[#3F5887] inline-flex items-center justify-center text-[11px] shrink-0">👤</span>
                            <span>Nama</span>
                        </dt>
                        <dd class="col-span-7 text-slate-700 font-medium">
                            <span class="mr-1.5">:</span><?php echo e($nama); ?>

                        </dd>
                    </div>

                    <div class="grid grid-cols-12 items-center gap-2">
                        <dt class="col-span-5 flex items-center gap-2 font-bold text-[#2D4573]">
                            <span class="w-6 h-6 rounded-full bg-[#DCEBFA] text-[#3F5887] inline-flex items-center justify-center text-[11px] shrink-0">📅</span>
                            <span class="leading-tight">Tempat, Tanggal Lahir</span>
                        </dt>
                        <dd class="col-span-7 text-slate-700 font-medium">
                            <span class="mr-1.5">:</span><?php echo e($ttl); ?>

                        </dd>
                    </div>

                    <div class="grid grid-cols-12 items-center gap-2">
                        <dt class="col-span-5 flex items-center gap-2 font-bold text-[#2D4573]">
                            <span class="w-6 h-6 rounded-full bg-[#DCEBFA] text-[#3F5887] inline-flex items-center justify-center text-[11px] shrink-0">🎓</span>
                            <span>Kelas</span>
                        </dt>
                        <dd class="col-span-7 text-slate-700 font-medium">
                            <span class="mr-1.5">:</span><?php echo e($kelas); ?>

                        </dd>
                    </div>

                    <div class="grid grid-cols-12 items-center gap-2">
                        <dt class="col-span-5 flex items-center gap-2 font-bold text-[#2D4573]">
                            <span class="w-6 h-6 rounded-full bg-[#DCEBFA] text-[#3F5887] inline-flex items-center justify-center text-[11px] shrink-0">💻</span>
                            <span>Jurusan</span>
                        </dt>
                        <dd class="col-span-7 text-slate-700 font-medium">
                            <span class="mr-1.5">:</span><?php echo e($jurusan); ?>

                        </dd>
                    </div>

                    <div class="grid grid-cols-12 items-center gap-2">
                        <dt class="col-span-5 flex items-center gap-2 font-bold text-[#2D4573]">
                            <span class="w-6 h-6 rounded-full bg-[#DCEBFA] text-[#3F5887] inline-flex items-center justify-center text-[11px] shrink-0">🏫</span>
                            <span>Sekolah</span>
                        </dt>
                        <dd class="col-span-7 text-slate-700 font-medium">
                            <span class="mr-1.5">:</span><?php echo e($sekolah); ?>

                        </dd>
                    </div>
                </dl>
            </div>

            <!-- Kartu Hobi Saya -->
            <div class="md:col-span-6 bg-white/95 rounded-3xl p-6 shadow-md border border-white flex flex-col justify-between space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-7 h-7 rounded-full bg-[#3F5887] text-white flex items-center justify-center text-xs font-bold">
                            ★
                        </span>
                        <h2 class="font-extrabold text-[#1E2F4D] text-base">Hobi Saya</h2>
                    </div>
                    <span class="text-[11px] font-bold text-[#3F5887] bg-[#EBF4FC] px-2.5 py-1 rounded-full">
                        <?php echo e(count($hobiList)); ?> Favorit
                    </span>
                </div>

                <p class="text-xs text-slate-600 leading-relaxed">
                    Di luar kegiatan belajar dan ngoding di <?php echo e($jurusan); ?>, waktu luang biasanya diisi dengan aktivitas yang bikin semangat kembali:
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <?php $__currentLoopData = $hobiList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hobi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="bg-[#EBF4FC] border border-[#D3E5F6] rounded-2xl p-3.5 flex flex-col justify-between gap-2 transition hover:border-[#9CC3E8]">
                            <div class="flex items-center gap-2.5">
                                <div class="w-11 h-11 rounded-xl bg-white border border-[#DCEBFA] flex items-center justify-center shrink-0 overflow-hidden shadow-2xs">
                                    <?php if(!empty($hobi['gambar']) && file_exists(public_path($hobi['gambar']))): ?>
                                        <img src="<?php echo e(asset($hobi['gambar'])); ?>" alt="<?php echo e($hobi['nama']); ?>" class="w-9 h-9 object-contain">
                                    <?php else: ?>
                                        <span class="text-xl"><?php echo e($hobi['ikon'] ?? '✨'); ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="min-w-0">
                                    <h3 class="text-xs font-extrabold text-[#23365A] leading-snug truncate">
                                        <?php echo e($hobi['nama']); ?>

                                    </h3>
                                    <?php if(!empty($hobi['badge'])): ?>
                                        <span class="inline-block text-[10px] font-bold text-[#4B6FA8] bg-white/90 px-2 py-0.5 rounded-full mt-0.5">
                                            <?php echo e($hobi['badge']); ?>

                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <?php if(!empty($hobi['deskripsi'])): ?>
                                <p class="text-[11px] text-slate-600 leading-snug">
                                    <?php echo e($hobi['deskripsi']); ?>

                                </p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <!-- Quote Motivasi -->
                <div class="bg-[#F4F9FE] border border-[#DCEBFA] rounded-2xl px-4 py-2.5 text-center">
                    <p class="font-hand text-[#365282] text-xs sm:text-sm leading-snug font-semibold">
                        “Terus belajar, berkembang, dan menjadi versi terbaik diri sendiri ♡”
                    </p>
                </div>
            </div>
        </div>

        <!-- Baris 3: Pesan Singkat -->
        <div class="relative bg-white/95 rounded-3xl px-6 py-4 shadow-md border border-white flex flex-col sm:flex-row sm:items-center justify-between gap-4 overflow-visible">
            <div class="flex items-start sm:items-center gap-3">
                <span class="w-8 h-8 rounded-full bg-[#3F5887] text-white flex items-center justify-center shrink-0 mt-0.5 sm:mt-0">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"/>
                    </svg>
                </span>
                <div>
                    <h2 class="font-extrabold text-[#1E2F4D] text-sm sm:text-base">Pesan Singkat</h2>
                    <p class="text-xs sm:text-sm text-slate-700">
                        <?php echo e($pesanSingkat); ?>

                    </p>
                </div>
            </div>

            <div class="sm:pr-24 shrink-0 self-end sm:self-center">
                <?php if(file_exists(public_path('images/kucing-pesan.png'))): ?>
                    <img src="<?php echo e(asset('images/kucing-pesan.png')); ?>" alt="Ilustrasi Kucing"
                         class="w-24 h-16 object-contain sm:absolute sm:-bottom-1 sm:right-4">
                <?php else: ?>
                    <span class="text-xs font-bold text-[#4B6FA8] bg-[#EBF4FC] px-3 py-1 rounded-full">
                        🐾 PPLG SMKN 4
                    </span>
                <?php endif; ?>
            </div>
        </div>

        <!-- Catatan Kecil Bawah -->
        <div class="text-center pt-2 text-xs font-bold text-[#2D4573]">
            <p>Profil Pembuat • <?php echo e($sekolah); ?></p>
            <p class="text-[#4B6FA8] mt-1">♥</p>
        </div>

    </div>
</section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\asasfriska\resources\views/public/profil.blade.php ENDPATH**/ ?>