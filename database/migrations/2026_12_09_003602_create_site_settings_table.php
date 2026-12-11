<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('hero_judul')->default('Jurusan PPLG');
            $table->string('hero_subjudul')->default('Pengembangan Perangkat Lunak dan Gim');
            $table->string('hero_tagline')->default('Kami siap ngoding di SMKN 4 Tasikmalaya!');
            $table->string('stat_siswa')->default('200+');
            $table->string('stat_guru')->default('12');
            $table->string('stat_ruang')->default('5');
            $table->string('stat_tahun')->default('2010');
            $table->text('tentang_jurusan');
            $table->text('kurikulum_jurusan');

            $table->text('profil_jurusan');
            $table->text('visi_jurusan');
            $table->string('pembuat_nama')->default('Friska Oktaviani');
            $table->string('pembuat_kelas')->default('XI PPLG 4');
            $table->string('pembuat_sekolah')->default('SMKN 4 Tasikmalaya');
            $table->string('pembuat_website')->default('Jurusan PPLG');
            $table->string('pembuat_foto')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};