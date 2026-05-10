<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint; // <--- CETTE LIGNE DOIT ÊTRE LÀ
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // On remplace "Table" par "Blueprint" ici :
        Schema::create('evenements', function (Blueprint $table) { 
            $table->id();
            $table->string('titre');
            $table->text('description');
            $table->string('organisateur');
            $table->string('lieu');
            $table->datetime('date_debut');
            $table->integer('prix_entree');
            $table->string('devise');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evenements');
    }
};