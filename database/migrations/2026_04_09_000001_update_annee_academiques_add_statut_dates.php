<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('annee_academiques', function (Blueprint $table) {
            // Statut avec workflow : brouillon → publié → ouverture_inscription → fermeture_inscription → cloturee
            $table->enum('statut', [
                'brouillon',
                'publie',
                'ouverture_inscription',
                'fermeture_inscription',
                'cloturee'
            ])->default('brouillon')->after('annee_ac');

            // Dates de l'année scolaire
            $table->date('date_debut')->nullable()->after('statut');
            $table->date('date_fin')->nullable()->after('date_debut');

            // Dates d'inscription
            $table->date('date_ouverture_inscription')->nullable()->after('date_fin');
            $table->date('date_fermeture_inscription')->nullable()->after('date_ouverture_inscription');
        });

        // Contrainte unique sur nom_filiere (si pas déjà faite)
        // Contrainte unique inscription+mensualite sur tarifs
        Schema::table('tarifs', function (Blueprint $table) {
            $table->unique(['inscription', 'mensualite'], 'unique_tarif_inscription_mensualite');
        });

        // Contrainte unique nom_filiere
        Schema::table('filieres', function (Blueprint $table) {
            $table->unique('nom_filiere', 'unique_filiere_nom');
        });
    }

    public function down()
    {
        Schema::table('annee_academiques', function (Blueprint $table) {
            $table->dropColumn(['statut', 'date_debut', 'date_fin', 'date_ouverture_inscription', 'date_fermeture_inscription']);
        });

        Schema::table('tarifs', function (Blueprint $table) {
            $table->dropUnique('unique_tarif_inscription_mensualite');
        });

        Schema::table('filieres', function (Blueprint $table) {
            $table->dropUnique('unique_filiere_nom');
        });
    }
};
