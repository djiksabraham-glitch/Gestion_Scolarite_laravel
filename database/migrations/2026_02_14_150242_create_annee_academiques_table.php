<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('annee_academiques', function (Blueprint $table) {
            $table->id('id_annee_ac');
            $table->string('annee_ac')->unique();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('annee_academiques');
    }
};