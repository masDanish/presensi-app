<?php namespace Acme\Presensi\Models;

use Model;

class Presensi extends Model
{
    public $table = 'acme_presensi_presensis';

    public $belongsTo = [
        'pegawai' => ['Acme\Presensi\Models\Pegawai'],
    ];
}
