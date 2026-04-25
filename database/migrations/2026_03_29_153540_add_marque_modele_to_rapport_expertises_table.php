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
        // On ajoute la colonne pour stocker le nom du véhicule identifié
        $table->string('marque_modele')->nullable()->after('expert_id');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rapport_expertises', function (Blueprint $table) {
            //
        });
    }
};
