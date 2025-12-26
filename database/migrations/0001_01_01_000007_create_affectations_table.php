<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('affectations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('professeur_id')->constrained('professeurs')->onDelete('cascade');
            $table->foreignId('matiere_id')->constrained('matieres')->onDelete('cascade');
            $table->foreignId('groupe_id')->constrained('groupes')->onDelete('cascade');
            $table->string('annee_scolaire', 20);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['professeur_id', 'matiere_id', 'groupe_id', 'annee_scolaire'], 'affectation_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('affectations');
    }
};
