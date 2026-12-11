@extends('layouts.public')

@section('title', 'Data Guru - Jurusan PPLG')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-10 space-y-8">
    <div class="bg-white/95 rounded-3xl p-8 shadow-lg flex items-center justify-between border border-white">
        <div>
            <h1 class="text-3xl font-extrabold text-[#3F5887]">Data Guru</h1>
            <p class="text-slate-600 font-medium mt-1 text-sm">Daftar guru pengajar Jurusan PPLG SMKN 4 Tasikmalaya</p>
        </div>
        <div class="text-4xl hidden sm:block">👩‍🏫👨‍🏫</div>
    </div>

    <div class="grid sm:grid-cols-2 md:grid-cols-4 gap-6">
        @foreach($gurus as $guru)
            <a href="{{ route('guru.show', $guru->id) }}"
               class="bg-white rounded-3xl p-6 shadow-lg hover:-translate-y-1.5 transition text-center border border-slate-100 group">
                <div class="w-24 h-24 mx-auto rounded-full overflow-hidden bg-blue-100 border-4 border-[#B4D2ED] mb-4">
                    <img src="{{ $guru->foto ? asset('storage/' . $guru->foto) : 'https://ui-avatars.com/api/?name=' . urlencode($guru->nama) . '&background=3F5887&color=fff&size=128' }}"
                         alt="{{ $guru->nama }}" class="w-full h-full object-cover">
                </div>
                <h2 class="font-extrabold text-slate-900 group-hover:text-[#3F5887] transition">{{ $guru->nama }}</h2>
                <p class="text-xs text-slate-500 mt-1">{{ $guru->mata_pelajaran }}</p>
                <span class="inline-block mt-4 text-[11px] font-bold bg-[#DCE9F5] text-[#3F5887] px-3 py-1 rounded-full">
                    Lihat Detail →
                </span>
            </a>
        @endforeach
    </div>
</div>
@endsection