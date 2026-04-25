<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
 public function up()
{
    Schema::create('rapports_expertise', function (Blueprint $table) {
        $table->id();
        $table->foreignId('sinistre_id')->constrained()->onDelete('cascade');
        $table->foreignId('expert_id')->constrained('experts');
        $table->string('vin')->nullable();
        $table->string('immatriculation')->nullable();
        $table->integer('km_compteur')->nullable();
        $table->string('energie')->nullable();
        $table->string('puissance_fiscale')->nullable();
        $table->date('date_mec')->nullable();
        $table->string('verdict')->nullable();
        $table->decimal('main_doeuvre', 10, 2)->default(0);
        $table->decimal('pieces_rechange', 10, 2)->default(0);
        $table->decimal('peinture', 10, 2)->default(0);
        $table->decimal('total_ht', 10, 2)->default(0);
        $table->text('commentaires')->nullable();
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rapports_expertise');
    }
};
