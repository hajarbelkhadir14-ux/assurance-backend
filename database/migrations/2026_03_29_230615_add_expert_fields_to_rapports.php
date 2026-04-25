<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    Schema::table('rapports_expertise', function (Blueprint $table) {
        // Ajout de la colonne pour l'image de la maquette
        $table->string('maquette_path')->nullable()->after('commentaires');
        
        // Optionnel : Colonnes pour les notes (étoiles) vues dans votre capture
        $table->integer('score_carrosserie')->default(0);
        $table->integer('score_moteur')->default(0);
        $table->integer('score_interieur')->default(0);
        $table->integer('score_essai_routier')->default(0);
    });
}

    public function down(): void
    {
        Schema::table('rapports_expertise', function (Blueprint $table) {
            $table->dropColumn(['maquette_path', 'score_carrosserie', 'score_moteur', 'score_interieur', 'score_essai_routier']);
        });
    }
};

