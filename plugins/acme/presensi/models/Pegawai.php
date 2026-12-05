<?php namespace Acme\Presensi\Models;

use Model;

class Pegawai extends Model
{
    use \Winter\Storm\Database\Traits\Validation;

    public $table = 'acme_presensi_pegawais';

    public $rules = [
        'nip'  => 'required',
        'nama' => 'required',
    ];

    public $belongsTo = [
        'user' => ['Winter\User\Models\User'],
    ];

    public $hasMany = [
        'presensis' => ['Acme\Presensi\Models\Presensi'],
    ];
}
