<?php namespace Acme\Presensi\Components;

use Carbon\Carbon;
use Redirect;
use Flash;
use Cms\Classes\ComponentBase;
use Winter\Storm\Exception\ApplicationException;
use Winter\User\Facades\Auth;
use Acme\Presensi\Models\Pegawai;
use Acme\Presensi\Models\Presensi;

class PresensiForm extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name'        => 'Presensi Form',
            'description' => 'Tombol presensi masuk dan pulang'
        ];
    }

    protected function getPegawai()
    {
        $user = Auth::getUser();
        if (!$user) {
            return null;
        }
        return Pegawai::where('user_id', $user->id)->first();
    }

    protected function getPresensiHariIni($pegawai)
    {
        return Presensi::where('pegawai_id', $pegawai->id)
            ->where('tanggal', Carbon::today()->toDateString())
            ->first();
    }

    public function onRun()
    {
        $pegawai = $this->getPegawai();
        $this->page['pegawai'] = $pegawai;
        $this->page['presensi'] = $pegawai ? $this->getPresensiHariIni($pegawai) : null;
        $this->page['riwayat'] = $pegawai
            ? Presensi::where('pegawai_id', $pegawai->id)
                ->orderBy('tanggal', 'desc')
                ->limit(7)
                ->get()
            : [];
    }

    public function onMasuk()
    {
        $pegawai = $this->getPegawai();
        if (!$pegawai) {
            throw new ApplicationException('Akun Anda belum terdaftar sebagai pegawai.');
        }

        $presensi = $this->getPresensiHariIni($pegawai);
        if ($presensi && $presensi->jam_masuk) {
            throw new ApplicationException('Anda sudah presensi masuk hari ini.');
        }

        if (!$presensi) {
            $presensi = new Presensi;
            $presensi->pegawai_id = $pegawai->id;
            $presensi->tanggal = Carbon::today()->toDateString();
        }
        $presensi->jam_masuk = Carbon::now()->format('H:i:s');
        $presensi->save();

        Flash::success('Presensi MASUK berhasil pada ' . $presensi->jam_masuk);
        return Redirect::refresh();
    }

    public function onPulang()
    {
        $pegawai = $this->getPegawai();
        if (!$pegawai) {
            throw new ApplicationException('Akun Anda belum terdaftar sebagai pegawai.');
        }

        $presensi = $this->getPresensiHariIni($pegawai);
        if (!$presensi || !$presensi->jam_masuk) {
            throw new ApplicationException('Anda belum presensi masuk hari ini.');
        }
        if ($presensi->jam_pulang) {
            throw new ApplicationException('Anda sudah presensi pulang hari ini.');
        }

        $presensi->jam_pulang = Carbon::now()->format('H:i:s');
        $presensi->save();

        Flash::success('Presensi PULANG berhasil pada ' . $presensi->jam_pulang);
        return Redirect::refresh();
    }
}
