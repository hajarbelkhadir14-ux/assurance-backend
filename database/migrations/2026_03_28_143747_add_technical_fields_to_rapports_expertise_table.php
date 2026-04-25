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
    // Fields already in create_rapports_expertise, skip to avoid duplicates
}

public function down()
{
    Schema::table('rapports_expertise', function (Blueprint $table) {
        $table->dropColumn(['vin', 'immatriculation', 'km_compteur', 'energie', 'puissance_fiscale', 'date_mec', 'verdict', 'main_doeuvre', 'pieces_rechange', 'peinture', 'total_ht']);
    });
}
};
