<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PerkembanganHarian extends Model
{
    protected $table = 'perkembanganharians';
    protected $fillable = ([
        'nama',
        'tgl',
        'program',
        'materi',
        'catatan',
        'p_orangtua',
        'p_tpk',
    ]);
}
