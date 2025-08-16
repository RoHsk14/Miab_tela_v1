<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mesures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->onDelete('cascade');

            // Mesures principales
            $table->decimal('tour_poitrine', 8, 2);
            $table->decimal('tour_taille', 8, 2);
            $table->decimal('tour_hanches', 8, 2);
            $table->decimal('longueur', 8, 2)->nullable();
            $table->decimal('epaules', 8, 2);

            // Nouvelles colonnes
            $table->string('type')->default('sur_mesure'); // ex: sur_mesure, prêt-à-porter
            $table->decimal('tour_bras', 8, 2)->nullable();
            $table->decimal('longueur_pantalon', 8, 2)->nullable();
            $table->decimal('tour_cuisse', 8, 2)->nullable();
            $table->decimal('tour_genou', 8, 2)->nullable();
            $table->decimal('tour_cheville', 8, 2)->nullable();

            $table->date('date_mesure');
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mesures');
    }
};
