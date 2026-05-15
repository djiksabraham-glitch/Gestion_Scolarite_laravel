<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('classes', function (Blueprint $table) {
            $table->id('id_classe');
            $table->string('nom_classe');
            $table->string('code_classe')->unique();
            $table->unsignedBigInteger('filiere_id');
            $table->unsignedBigInteger('sous_niveau_id');
            $table->unsignedBigInteger('annee_academique_id');
            $table->integer('nombre_inscrits')->default(0);
            $table->timestamps();

            $table->foreign('filiere_id')->references('id')->on('filieres')->onDelete('restrict');
            $table->foreign('sous_niveau_id')->references('id_sousNiveau')->on('sous_niveaux')->onDelete('restrict');
            $table->foreign('annee_academique_id')->references('id_annee_ac')->on('annee_academiques')->onDelete('restrict');
        });
    }

    public function down()
    {
        Schema::dropIfExists('classes');
    }
};