<?php

namespace Database\Seeders;

use App\Models\Guru;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(UserSeeder::class);

        $defaults = [
            'hero_judul' => 'Jurusan PPLG',
            'hero_subjudul' => 'Pengembangan Perangkat Lunak dan Gim',
            'hero_tagline' => 'Kami siap ngoding di SMKN 4 Tasikmalaya!',
            'stat_siswa' => '200+',
            'stat_guru' => '12',
            'stat_ruang' => '5',
            'stat_tahun' => '2010',
            'tentang_jurusan' => 'PPLG (Pengembangan Perangkat Lunak dan Gim) adalah salah satu jurusan di SMKN 4 Tasikmalaya yang mempelajari pemrograman, pembuatan website, aplikasi, pengelolaan database, serta pengembangan gim. Jurusan ini membekali siswa dengan keterampilan teknologi, kreativitas, dan kemampuan berpikir logis.',
            'kurikulum_jurusan' => 'Kurikulum Jurusan PPLG di SMKN 4 Tasikmalaya dirancang untuk membekali siswa dengan kompetensi di bidang pengembangan perangkat lunak, pengembangan gim, serta teknologi informasi yang relevan dengan kebutuhan industri dan dunia kerja.',
            'fasilitas_jurusan' => "Lab komputer modern\nPerangkat praktik\nInternet Cepat",
            'profil_jurusan' => 'PPLG (Pengembangan Perangkat Lunak dan Gim) adalah jurusan di SMKN 4 Tasikmalaya yang mempelajari pembuatan, pemeliharaan, pengujian, dan pengembangan perangkat lunak, aplikasi, dan gim.',
            'visi_jurusan' => 'Terwujudnya lulusan yang cerdas, aktif, kompetitif, adaptif dan produktif berlandaskan iman dan takwa.',
            'pembuat_nama' => 'Friska Oktaviani',
            'pembuat_ttl' => 'Tasikmalaya, 07 Oktober 2009',
            'pembuat_kelas' => 'XI PPLG 4',
            'pembuat_jurusan' => 'PPLG',
            'pembuat_sekolah' => 'SMKN 4 Tasikmalaya',
            'pembuat_website' => 'Jurusan PPLG',
            'pembuat_bio' => 'Halo! 👋 Saya adalah pembuat website ini. Terima kasih sudah mengunjungi profil saya. Semoga informasi yang saya berikan dapat bermanfaat dan menambah wawasan untuk kalian semua!',
            'pembuat_pesan' => 'Terima kasih telah mengunjungi website ini. Semoga informasi yang ada disini bermanfaat ya! ♡',
        ];

        $setting = SiteSetting::firstOrCreate(['id' => 1], $defaults);

        // Isi hanya kolom yang masih kosong/null agar perubahan admin tidak tertimpa
        $missing = [];
        foreach ($defaults as $key => $value) {
            if (is_null($setting->{$key}) || $setting->{$key} === '') {
                $missing[$key] = $value;
            }
        }
        if (!empty($missing)) {
            $setting->update($missing);
        }

        $gurus = [
            [
                'nama' => 'Ibu Suminar',
                'nip' => '198001012005012001',
                'jabatan' => 'Guru Jurusan PPLG',
                'mata_pelajaran' => 'Pemrograman Web',
                'jenis_kelamin' => 'Perempuan',
            ],
            [
                'nama' => 'Pa Taufik',
                'nip' => '198502022010011002',
                'jabatan' => 'Guru Jurusan PPLG',
                'mata_pelajaran' => 'Basis Data',
                'jenis_kelamin' => 'Laki-laki',
            ],
            [
                'nama' => 'Ibu Lisye',
                'nip' => '198803032012012003',
                'jabatan' => 'Guru Jurusan PPLG',
                'mata_pelajaran' => 'Pemrograman Berorientasi Objek',
                'jenis_kelamin' => 'Perempuan',
            ],
            [
                'nama' => 'Pa Deni',
                'nip' => '199004042015011004',
                'jabatan' => 'Guru Jurusan PPLG',
                'mata_pelajaran' => 'Pemrograman Gim',
                'jenis_kelamin' => 'Laki-laki',
            ],
        ];

        foreach ($gurus as $guru) {
            Guru::firstOrCreate(['nip' => $guru['nip']], $guru);
        }
    }
}