<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('sous_niveaux', function (Blueprint $table) {
            $table->id('id_sousNiveau');
            $table->string('nom_sousNiveau');
            $table->unsignedBigInteger('niveau_id');
            $table->foreign('niveau_id')->references('id_niveau')->on('niveaux')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('sous_niveaux');
    }
};