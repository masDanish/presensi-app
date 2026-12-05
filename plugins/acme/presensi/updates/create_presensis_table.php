<?php namespace Acme\Presensi\Updates;

use Schema;
use Winter\Storm\Database\Updates\Migration;

class CreatePresensisTable extends Migration
{
    public function up()
    {
        Schema::create('acme_presensi_presensis', function ($table) {
            $table->engine = 'InnoDB';
            $table->increments('id');
            $table->integer('pegawai_id')->unsigned()->index();
            $table->date('tanggal');
            $table->time('jam_masuk')->nullable();
            $table->time('jam_pulang')->nullable();
            $table->timestamps();
            $table->unique(['pegawai_id', 'tanggal']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('acme_presensi_presensis');
    }
}
