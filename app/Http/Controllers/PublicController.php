<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\SiteSetting;

class PublicController extends Controller
{
    public function beranda()
    {
        $setting = SiteSetting::first();
        return view('public.beranda', compact('setting'));
    }

    public function dataGuru()
    {
        $gurus = Guru::orderBy('id')->get();
        return view('public.data-guru', compact('gurus'));
    }

    public function detailGuru(Guru $guru)
    {
        return view('public.detail-guru', compact('guru'));
    }

    public function profil()
    {
        $setting = SiteSetting::first();
        return view('public.profil', compact('setting'));
    }
}