<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LaporanEvaluasiAkhirSemester extends Model
{
    protected $table = 'laporanevaluasiakhirsemester';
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
