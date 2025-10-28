<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePerjanjiansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('perjanjians', function (Blueprint $table) {
            $table->bigIncrements('id');

            // Relasi ke pasien (users)
            $table->unsignedBigInteger('pasien_id');
            $table->foreign('pasien_id')->references('id')->on('users')->onDelete('cascade');

            // Relasi ke dokter
            $table->unsignedBigInteger('dokter_id');
            $table->foreign('dokter_id')->references('id')->on('dokters')->onDelete('cascade');

            // Tanggal perjanjian
            $table->date('tanggal_perjanjian');
            
            // Waktu perjanjian
            $table->string('waktu_perjanjian');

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
        Schema::dropIfExists('perjanjians');
    }
}
