<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLaporanevaluasitengahsemesterTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('laporanevaluasitengahsemester', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->date('tgl');
            $table->string('program');
            $table->string('indikator');
            $table->string('deskripsi');
            $table->string('kesimpulan');
            $table->string('foto');
            $table->string('p_tpk')->default('diproses');
            $table->string('p_koor')->default('diproses');
            $table->string('p_ks')->default('diproses');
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
        Schema::dropIfExists('laporanevaluasitengahsemester');
    }
}
