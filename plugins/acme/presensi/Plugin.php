<?php namespace Acme\Presensi;

use Backend;
use System\Classes\PluginBase;

class Plugin extends PluginBase
{
    public $require = ['Winter.User'];

    public function pluginDetails()
    {
        return [
            'name'        => 'Presensi',
            'description' => 'Presensi masuk & pulang pegawai',
            'author'      => 'Acme',
            'icon'        => 'icon-clock-o'
        ];
    }

    public function registerComponents()
    {
        return [
            'Acme\Presensi\Components\PresensiForm' => 'presensiForm',
        ];
    }

    public function registerPermissions()
    {
        return [
            'acme.presensi.manage' => [
                'tab'   => 'Presensi',
                'label' => 'Kelola pegawai & presensi'
            ],
        ];
    }

    public function registerNavigation()
    {
        return [
            'presensi' => [
                'label'       => 'Presensi',
                'url'         => Backend::url('acme/presensi/pegawais'),
                'icon'        => 'icon-clock-o',
                'permissions' => ['acme.presensi.*'],
                'order'       => 500,
                'sideMenu'    => [
                    'pegawais' => [
                        'label'       => 'Data Pegawai',
                        'icon'        => 'icon-users',
                        'url'         => Backend::url('acme/presensi/pegawais'),
                        'permissions' => ['acme.presensi.*'],
                    ],
                    'presensis' => [
                        'label'       => 'Rekap Presensi',
                        'icon'        => 'icon-list',
                        'url'         => Backend::url('acme/presensi/presensis'),
                        'permissions' => ['acme.presensi.*'],
                    ],
                ],
            ],
        ];
    }
}
