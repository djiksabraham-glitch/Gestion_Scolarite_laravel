<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tarif_classe', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_classe');
            $table->unsignedBigInteger('id_tarif');
            $table->boolean('actif')->default(true);
            $table->date('date_attribution');
            $table->date('date_desactivation')->nullable();
            $table->timestamps();

            $table->foreign('id_classe')->references('id_classe')->on('classes')->onDelete('cascade');
            $table->foreign('id_tarif')->references('id_tarif')->on('tarifs')->onDelete('restrict');
            
            // Un seul tarif actif par classe à la fois
            $table->unique(['id_classe', 'actif'], 'unique_tarif_actif_par_classe');
        });
    }

    public function down()
    {
        Schema::dropIfExists('tarif_classe');
    }
};
