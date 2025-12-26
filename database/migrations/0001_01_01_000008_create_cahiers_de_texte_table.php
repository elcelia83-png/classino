<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cahiers_de_texte', function (Blueprint $table) {
            $table->id();
            $table->foreignId('affectation_id')->constrained('affectations')->onDelete('cascade');
            $table->date('date_seance');
            $table->time('heure_debut');
            $table->time('heure_fin');
            $table->enum('type_seance', ['cours', 'tp', 'td', 'examen', 'revision'])->default('cours');
            $table->string('titre_chapitre', 255);
            $table->text('contenu');
            $table->text('objectifs')->nullable();
            $table->text('remarques')->nullable();
            $table->boolean('jour_ferie')->default(false);
            $table->boolean('is_visible')->default(true);
            $table->timestamps();

            $table->index(['affectation_id', 'date_seance']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cahiers_de_texte');
    }
};
