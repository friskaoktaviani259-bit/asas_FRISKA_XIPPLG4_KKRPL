@extends('layouts.public')

@section('title', 'Panel Admin - Jurusan PPLG')

@section('content')
@php
    $initials = collect(explode(' ', trim($setting?->pembuat_nama ?? 'Friska Oktaviani')))
        ->filter()
        ->map(fn($part) => mb_substr($part, 0, 1))
        ->take(2)
        ->implode('');
@endphp

<div x-data="{ tab: 'beranda', editGuru: null }" class="max-w-6xl mx-auto px-6 py-10 space-y-6">

    <!-- Header Panel Admin -->
    <div class="bg-white rounded-3xl p-6 shadow-lg flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Panel Admin</h1>
            <p class="text-xs text-slate-500">Kelola Beranda, Data Guru, dan Profil + Foto Pembuat</p>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white text-xs font-bold px-5 py-2.5 rounded-full transition">
                Logout
            </button>
        </form>
    </div>

    <!-- Notifikasi Sukses / Error -->
    @if(session('success'))
        <div class="bg-emerald-500 text-white px-6 py-3 rounded-2xl text-sm font-bold shadow">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-500 text-white px-6 py-3 rounded-2xl text-xs font-bold shadow">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- Navigasi Tab -->
    <div class="flex flex-wrap gap-3">
        <button type="button" @click="tab = 'beranda'"
                :class="tab === 'beranda' ? 'bg-[#3F5887] text-white' : 'bg-white text-slate-700 hover:bg-slate-50'"
                class="px-5 py-2.5 rounded-full text-xs font-bold shadow transition">
            1. Edit Beranda
        </button>
        <button type="button" @click="tab = 'guru'"
                :class="tab === 'guru' ? 'bg-[#3F5887] text-white' : 'bg-white text-slate-700 hover:bg-slate-50'"
                class="px-5 py-2.5 rounded-full text-xs font-bold shadow transition">
            2. Edit Data Guru
        </button>
        <button type="button" @click="tab = 'profil'"
                :class="tab === 'profil' ? 'bg-[#3F5887] text-white' : 'bg-white text-slate-700 hover:bg-slate-50'"
                class="px-5 py-2.5 rounded-full text-xs font-bold shadow transition">
            3. Edit Profil &amp; Foto Pembuat
        </button>
    </div>

    <!-- Tab 1: Edit Beranda -->
    <div x-show="tab === 'beranda'" class="bg-white rounded-3xl p-8 shadow-lg">
        <h2 class="text-lg font-extrabold text-[#3F5887] mb-6">Edit Konten Beranda</h2>
        <form action="{{ route('admin.beranda.update') }}" method="POST" class="space-y-4 text-sm">
            @csrf
            @method('PUT')

            <div class="grid md:grid-cols-3 gap-4">
                <div>
                    <label class="font-bold text-xs text-slate-600">Judul Hero</label>
                    <input type="text" name="hero_judul"
                           value="{{ old('hero_judul', $setting?->hero_judul ?? 'Jurusan PPLG') }}"
                           class="w-full border rounded-xl px-3.5 py-2 mt-1">
                </div>
                <div>
                    <label class="font-bold text-xs text-slate-600">Subjudul Hero</label>
                    <input type="text" name="hero_subjudul"
                           value="{{ old('hero_subjudul', $setting?->hero_subjudul ?? 'Pengembangan Perangkat Lunak dan Gim') }}"
                           class="w-full border rounded-xl px-3.5 py-2 mt-1">
                </div>
                <div>
                    <label class="font-bold text-xs text-slate-600">Tagline Hero</label>
                    <input type="text" name="hero_tagline"
                           value="{{ old('hero_tagline', $setting?->hero_tagline ?? 'Kami siap ngoding di SMKN 4 Tasikmalaya!') }}"
                           class="w-full border rounded-xl px-3.5 py-2 mt-1">
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div>
                    <label class="font-bold text-xs text-slate-600">Siswa Aktif</label>
                    <input type="text" name="stat_siswa"
                           value="{{ old('stat_siswa', $setting?->stat_siswa ?? '200+') }}"
                           class="w-full border rounded-xl px-3.5 py-2 mt-1">
                </div>
                <div>
                    <label class="font-bold text-xs text-slate-600">Guru Profesional</label>
                    <input type="text" name="stat_guru"
                           value="{{ old('stat_guru', $setting?->stat_guru ?? '12') }}"
                           class="w-full border rounded-xl px-3.5 py-2 mt-1">
                </div>
                <div>
                    <label class="font-bold text-xs text-slate-600">Ruang Praktik</label>
                    <input type="text" name="stat_ruang"
                           value="{{ old('stat_ruang', $setting?->stat_ruang ?? '5') }}"
                           class="w-full border rounded-xl px-3.5 py-2 mt-1">
                </div>
                <div>
                    <label class="font-bold text-xs text-slate-600">Tahun Berdiri</label>
                    <input type="text" name="stat_tahun"
                           value="{{ old('stat_tahun', $setting?->stat_tahun ?? '2010') }}"
                           class="w-full border rounded-xl px-3.5 py-2 mt-1">
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="font-bold text-xs text-slate-600">Tentang Jurusan</label>
                    <textarea name="tentang_jurusan" rows="4" class="w-full border rounded-xl px-3.5 py-2 mt-1">{{ old('tentang_jurusan', $setting?->tentang_jurusan) }}</textarea>
                </div>
                <div>
                    <label class="font-bold text-xs text-slate-600">Kurikulum</label>
                    <textarea name="kurikulum_jurusan" rows="4" class="w-full border rounded-xl px-3.5 py-2 mt-1">{{ old('kurikulum_jurusan', $setting?->kurikulum_jurusan) }}</textarea>
                </div>
            </div>

            <div>
                <label class="font-bold text-xs text-slate-600">Fasilitas Jurusan (tulis satu per baris)</label>
                <textarea name="fasilitas_jurusan" rows="3"
                          placeholder="Lab komputer modern&#10;Perangkat praktik&#10;Internet Cepat"
                          class="w-full border rounded-xl px-3.5 py-2 mt-1">{{ old('fasilitas_jurusan', $setting?->fasilitas_jurusan ?? "Lab komputer modern\nPerangkat praktik\nInternet Cepat") }}</textarea>
            </div>

            <button type="submit" class="bg-[#3F5887] text-white font-bold px-6 py-2.5 rounded-xl hover:bg-slate-800 transition">
                Simpan Perubahan Beranda
            </button>
        </form>
    </div>

    <!-- Tab 2: Edit Data Guru -->
    <div x-show="tab === 'guru'" class="grid md:grid-cols-12 gap-6">
        <div class="md:col-span-4 bg-white rounded-3xl p-6 shadow-lg h-fit">
            <h2 class="font-extrabold text-[#3F5887] mb-4" x-text="editGuru ? 'Edit Data Guru' : '+ Tambah Data Guru'"></h2>

            <form x-ref="guruForm"
                  :action="editGuru ? '/admin/guru/' + editGuru.id : '{{ route('admin.guru.store') }}'"
                  method="POST" enctype="multipart/form-data" class="space-y-3 text-sm">
                @csrf
                <template x-if="editGuru">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <input type="text" name="nama" x-model="editGuru ? editGuru.nama : ''" placeholder="Nama Guru" required class="w-full border rounded-xl px-3.5 py-2">
                <input type="text" name="nip" x-model="editGuru ? editGuru.nip : ''" placeholder="NIP" required class="w-full border rounded-xl px-3.5 py-2">
                <input type="text" name="jabatan" x-model="editGuru ? editGuru.jabatan : 'Guru Jurusan PPLG'" placeholder="Jabatan" required class="w-full border rounded-xl px-3.5 py-2">
                <input type="text" name="mata_pelajaran" x-model="editGuru ? editGuru.mata_pelajaran : ''" placeholder="Mata Pelajaran" required class="w-full border rounded-xl px-3.5 py-2">
                <input type="email" name="email" x-model="editGuru ? editGuru.email : ''" placeholder="Email (Opsional)" class="w-full border rounded-xl px-3.5 py-2">
                <input type="text" name="no_hp" x-model="editGuru ? editGuru.no_hp : ''" placeholder="No. HP (Opsional)" class="w-full border rounded-xl px-3.5 py-2">
                <textarea name="alamat" rows="2" x-model="editGuru ? editGuru.alamat : ''" placeholder="Alamat (Opsional)" class="w-full border rounded-xl px-3.5 py-2"></textarea>

                <select name="jenis_kelamin" class="w-full border rounded-xl px-3.5 py-2">
                    <option value="Laki-laki" :selected="editGuru && editGuru.jenis_kelamin === 'Laki-laki'">Laki-laki</option>
                    <option value="Perempuan" :selected="editGuru && editGuru.jenis_kelamin === 'Perempuan'">Perempuan</option>
                </select>

                <div>
                    <label class="text-xs text-slate-500">Foto Guru (Opsional)</label>
                    <input type="file" name="foto" accept="image/*" class="w-full text-xs mt-1">
                </div>

                <div class="flex gap-2 pt-1">
                    <button type="submit" class="flex-1 bg-[#3F5887] text-white font-bold py-2.5 rounded-xl hover:bg-slate-800 transition">
                        Simpan
                    </button>
                    <button type="button" x-show="editGuru"
                            @click="editGuru = null; $refs.guruForm.reset()"
                            class="bg-slate-200 text-slate-700 font-bold px-4 py-2.5 rounded-xl">
                        Batal
                    </button>
                </div>
            </form>
        </div>

        <div class="md:col-span-8 bg-white rounded-3xl p-6 shadow-lg overflow-x-auto">
            <h2 class="font-extrabold text-[#3F5887] mb-4">Daftar Guru</h2>
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b text-slate-400 text-xs">
                        <th class="pb-3">Nama</th>
                        <th class="pb-3">NIP</th>
                        <th class="pb-3">Mapel</th>
                        <th class="pb-3">Kontak</th>
                        <th class="pb-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($gurus as $guru)
                        <tr>
                            <td class="py-3 font-bold text-slate-800">
                                <div>{{ $guru->nama }}</div>
                                @if($guru->alamat)
                                    <div class="text-[11px] font-normal text-slate-400">{{ $guru->alamat }}</div>
                                @endif
                            </td>
                            <td class="py-3 text-slate-500 text-xs">{{ $guru->nip }}</td>
                            <td class="py-3 text-slate-600 text-xs">{{ $guru->mata_pelajaran }}</td>
                            <td class="py-3 text-slate-500 text-xs">
                                @if($guru->email)
                                    <div>{{ $guru->email }}</div>
                                @endif
                                @if($guru->no_hp)
                                    <div>{{ $guru->no_hp }}</div>
                                @endif
                                @if(!$guru->email && !$guru->no_hp)
                                    <span class="text-slate-300">-</span>
                                @endif
                            </td>
                            <td class="py-3 text-right flex justify-end gap-2">
                                <button type="button"
                                        data-id="{{ $guru->id }}"
                                        data-nama="{{ $guru->nama }}"
                                        data-nip="{{ $guru->nip }}"
                                        data-jabatan="{{ $guru->jabatan }}"
                                        data-mapel="{{ $guru->mata_pelajaran }}"
                                        data-email="{{ $guru->email ?? '' }}"
                                        data-no_hp="{{ $guru->no_hp ?? '' }}"
                                        data-alamat="{{ $guru->alamat ?? '' }}"
                                        data-jk="{{ $guru->jenis_kelamin }}"
                                        @click="editGuru = {
                                            id: $el.dataset.id,
                                            nama: $el.dataset.nama,
                                            nip: $el.dataset.nip,
                                            jabatan: $el.dataset.jabatan,
                                            mata_pelajaran: $el.dataset.mapel,
                                            email: $el.dataset.email,
                                            no_hp: $el.dataset.no_hp,
                                            alamat: $el.dataset.alamat,
                                            jenis_kelamin: $el.dataset.jk
                                        }"
                                        class="text-xs bg-amber-50 text-amber-600 hover:bg-amber-500 hover:text-white px-3 py-1 rounded-lg font-bold transition">
                                    Edit
                                </button>
                                <form action="{{ route('admin.guru.destroy', $guru->id) }}" method="POST" onsubmit="return confirm('Hapus data guru ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs bg-red-50 text-red-600 hover:bg-red-600 hover:text-white px-3 py-1 rounded-lg font-bold transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 text-center text-xs text-slate-400">Belum ada data guru.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Tab 3: Edit Profil & Foto Pembuat -->
    <div x-show="tab === 'profil'" class="bg-white rounded-3xl p-8 shadow-lg">
        <h2 class="text-lg font-extrabold text-[#3F5887] mb-6">Edit Profil &amp; Foto Pembuat</h2>
        <form action="{{ route('admin.profil.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-sm">
            @csrf
            @method('PUT')

            <div class="flex items-center gap-4 pb-2">
                @if($setting?->pembuat_foto)
                    <img src="{{ asset('storage/' . $setting->pembuat_foto) }}"
                         alt="Foto Pembuat" class="w-16 h-16 rounded-full object-cover border-2 border-[#3F5887]">
                @else
                    <div class="w-16 h-16 rounded-full bg-[#3F5887] text-white font-extrabold flex items-center justify-center text-base shrink-0">
                        {{ $initials ?: 'FO' }}
                    </div>
                @endif
                <div>
                    <label class="font-bold text-xs text-slate-600 block">Ganti Foto Profil Pembuat</label>
                    <input type="file" name="pembuat_foto" accept="image/*" class="text-xs mt-1">
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="font-bold text-xs text-slate-600">Deskripsi Jurusan PPLG</label>
                    <textarea name="profil_jurusan" rows="3" class="w-full border rounded-xl px-3.5 py-2 mt-1">{{ old('profil_jurusan', $setting?->profil_jurusan) }}</textarea>
                </div>
                <div>
                    <label class="font-bold text-xs text-slate-600">Visi</label>
                    <textarea name="visi_jurusan" rows="3" class="w-full border rounded-xl px-3.5 py-2 mt-1">{{ old('visi_jurusan', $setting?->visi_jurusan) }}</textarea>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="font-bold text-xs text-slate-600">Nama</label>
                    <input type="text" name="pembuat_nama" value="{{ old('pembuat_nama', $setting?->pembuat_nama ?? 'Friska Oktaviani') }}" class="w-full border rounded-xl px-3.5 py-2 mt-1">
                </div>
                <div>
                    <label class="font-bold text-xs text-slate-600">Tempat, Tanggal Lahir</label>
                    <input type="text" name="pembuat_ttl" value="{{ old('pembuat_ttl', $setting?->pembuat_ttl ?? 'Tasikmalaya, 07 Oktober 2009') }}" class="w-full border rounded-xl px-3.5 py-2 mt-1">
                </div>
                <div>
                    <label class="font-bold text-xs text-slate-600">Kelas</label>
                    <input type="text" name="pembuat_kelas" value="{{ old('pembuat_kelas', $setting?->pembuat_kelas ?? 'XI PPLG 4') }}" class="w-full border rounded-xl px-3.5 py-2 mt-1">
                </div>
                <div>
                    <label class="font-bold text-xs text-slate-600">Jurusan</label>
                    <input type="text" name="pembuat_jurusan" value="{{ old('pembuat_jurusan', $setting?->pembuat_jurusan ?? 'PPLG') }}" class="w-full border rounded-xl px-3.5 py-2 mt-1">
                </div>
                <div>
                    <label class="font-bold text-xs text-slate-600">Sekolah</label>
                    <input type="text" name="pembuat_sekolah" value="{{ old('pembuat_sekolah', $setting?->pembuat_sekolah ?? 'SMKN 4 Tasikmalaya') }}" class="w-full border rounded-xl px-3.5 py-2 mt-1">
                </div>
                <div>
                    <label class="font-bold text-xs text-slate-600">Website</label>
                    <input type="text" name="pembuat_website" value="{{ old('pembuat_website', $setting?->pembuat_website ?? 'Jurusan PPLG') }}" class="w-full border rounded-xl px-3.5 py-2 mt-1">
                </div>
                <div class="md:col-span-2">
                    <label class="font-bold text-xs text-slate-600">Sapaan / Bio Singkat</label>
                    <textarea name="pembuat_bio" rows="2" class="w-full border rounded-xl px-3.5 py-2 mt-1">{{ old('pembuat_bio', $setting?->pembuat_bio ?? 'Halo! 👋 Saya adalah pembuat website ini. Terima kasih sudah mengunjungi profil saya. Semoga informasi yang saya berikan dapat bermanfaat dan menambah wawasan untuk kalian semua!') }}</textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="font-bold text-xs text-slate-600">Pesan Singkat</label>
                    <input type="text" name="pembuat_pesan" value="{{ old('pembuat_pesan', $setting?->pembuat_pesan ?? 'Terima kasih telah mengunjungi website ini. Semoga informasi yang ada disini bermanfaat ya! ♡') }}" class="w-full border rounded-xl px-3.5 py-2 mt-1">
                </div>
            </div>

            <button type="submit" class="bg-[#3F5887] text-white font-bold px-6 py-2.5 rounded-xl hover:bg-slate-800 transition">
                Simpan Profil &amp; Foto
            </button>
        </form>
    </div>

</div>
@endsection