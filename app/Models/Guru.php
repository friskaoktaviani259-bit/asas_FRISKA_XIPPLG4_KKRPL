<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    protected $fillable = [
        'nama',
        'nip',
        'jabatan',
        'mata_pelajaran',
        'email',
        'no_hp',
        'alamat',
        'jenis_kelamin',
        'foto',
    ];
}