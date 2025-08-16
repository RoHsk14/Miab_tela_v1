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
        Schema::create('rappels', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('commande_id');
            $table->datetime('date_rappel');
            $table->string('message');
            $table->string('type')->default('email');
            $table->boolean('envoye')->default(false);
            $table->timestamps();
            // $table->foreign('client_id')->references('id')->on('clients')->onDelete('cascade');

            $table->foreign('commande_id')->references('id')->on('commandes')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rappels');
    }
};
