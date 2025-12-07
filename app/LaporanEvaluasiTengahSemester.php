<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LaporanEvaluasiTengahSemester extends Model
{
    protected $table = 'laporanevaluasitengahsemester';
    protected $fillable = ([
        'nama',
        'tgl',
        'program',
        'indikator',
        'deskripsi',
        'kesimpulan',
        'foto',
        'p_tpk',
        'p_ks',
        'p_koor',
    ]);
}
