<?php namespace Acme\Presensi\Updates;

use Schema;
use Winter\Storm\Database\Updates\Migration;

class CreatePegawaisTable extends Migration
{
    public function up()
    {
        Schema::create('acme_presensi_pegawais', function ($table) {
            $table->engine = 'InnoDB';
            $table->increments('id');
            $table->integer('user_id')->unsigned()->nullable()->index();
            $table->string('nip')->unique();
            $table->string('nama');
            $table->string('jabatan')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('acme_presensi_pegawais');
    }
}
