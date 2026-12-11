<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function index()
    {
        $setting = SiteSetting::firstOrCreate(['id' => 1]);
        $gurus = Guru::orderBy('id')->get();

        return view('admin.dashboard', compact('setting', 'gurus'));
    }

    public function updateBeranda(Request $request)
    {
        $data = $request->validate([
            'hero_judul' => 'required|string|max:255',
            'hero_subjudul' => 'required|string|max:255',
            'hero_tagline' => 'required|string|max:255',
            'stat_siswa' => 'required|string|max:50',
            'stat_guru' => 'required|string|max:50',
            'stat_ruang' => 'required|string|max:50',
            'stat_tahun' => 'required|string|max:50',
            'tentang_jurusan' => 'required|string',
            'kurikulum_jurusan' => 'required|string',
            'fasilitas_jurusan' => 'nullable|string',
        ]);

        $setting = SiteSetting::firstOrCreate(['id' => 1]);
        $setting->update($data);

        return back()->with('success', 'Konten Beranda berhasil diperbarui!');
    }

    public function updateProfil(Request $request)
    {
        $data = $request->validate([
            'profil_jurusan' => 'required|string',
            'visi_jurusan' => 'required|string',
            'pembuat_nama' => 'required|string|max:255',
            'pembuat_ttl' => 'nullable|string|max:255',
            'pembuat_kelas' => 'required|string|max:255',
            'pembuat_jurusan' => 'nullable|string|max:255',
            'pembuat_sekolah' => 'required|string|max:255',
            'pembuat_website' => 'required|string|max:255',
            'pembuat_bio' => 'nullable|string|max:1000',
            'pembuat_pesan' => 'nullable|string|max:500',
            'pembuat_foto' => 'nullable|image|max:2048',
        ]);

        $setting = SiteSetting::firstOrCreate(['id' => 1]);

        if ($request->hasFile('pembuat_foto')) {
            if ($setting->pembuat_foto) {
                Storage::disk('public')->delete($setting->pembuat_foto);
            }
            $data['pembuat_foto'] = $request->file('pembuat_foto')->store('profil', 'public');
        }

        $setting->update($data);

        return back()->with('success', 'Profil & Foto Pembuat berhasil diperbarui!');
    }

    public function storeGuru(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'required|string|max:100|unique:gurus,nip',
            'jabatan' => 'required|string|max:255',
            'mata_pelajaran' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'no_hp' => 'nullable|string|max:30',
            'alamat' => 'nullable|string|max:500',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('guru', 'public');
        }

        Guru::create($data);

        return back()->with('success', 'Data guru berhasil ditambahkan!');
    }

    public function updateGuru(Request $request, Guru $guru)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'required|string|max:100|unique:gurus,nip,' . $guru->id,
            'jabatan' => 'required|string|max:255',
            'mata_pelajaran' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'no_hp' => 'nullable|string|max:30',
            'alamat' => 'nullable|string|max:500',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($guru->foto) {
                Storage::disk('public')->delete($guru->foto);
            }
            $data['foto'] = $request->file('foto')->store('guru', 'public');
        }

        $guru->update($data);

        return back()->with('success', 'Data guru berhasil diperbarui!');
    }

    public function destroyGuru(Guru $guru)
    {
        if ($guru->foto) {
            Storage::disk('public')->delete($guru->foto);
        }
        $guru->delete();

        return back()->with('success', 'Data guru berhasil dihapus!');
    }
}