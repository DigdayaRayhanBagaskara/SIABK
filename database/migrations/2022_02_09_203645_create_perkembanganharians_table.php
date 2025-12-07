<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePerkembanganhariansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('perkembanganharians', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->date('tgl');
            $table->string('program');
            $table->string('materi');
            $table->string('catatan');
            $table->string('p_orangtua')->default('diproses');
            $table->string('p_tpk')->default('diproses');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('perkembanganharians');
    }
}
