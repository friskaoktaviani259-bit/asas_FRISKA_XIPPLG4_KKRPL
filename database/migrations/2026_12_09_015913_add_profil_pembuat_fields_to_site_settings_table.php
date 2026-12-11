<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->string('pembuat_ttl')->nullable()->after('pembuat_nama');
            $table->string('pembuat_jurusan')->nullable()->after('pembuat_kelas');
            $table->text('pembuat_bio')->nullable()->after('pembuat_website');
            $table->string('pembuat_pesan')->nullable()->after('pembuat_bio');
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn([
                'pembuat_ttl',
                'pembuat_jurusan',
                'pembuat_bio',
                'pembuat_pesan',
            ]);
        });
    }
};