<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LaporanEvaluasiBulanan extends Model
{
    protected $table = 'laporanevaluasibulanan';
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
