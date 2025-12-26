<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cahiers_de_texte', function (Blueprint $table) {
            $table->dropColumn('est_jour_ferie');
        });
    }

    public function down(): void
    {
        Schema::table('cahiers_de_texte', function (Blueprint $table) {
            $table->boolean('est_jour_ferie')->default(false);
        });
    }
};