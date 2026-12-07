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
        Schema::create('matches', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('round'); // Jornada
            $table->enum('leg', ['ida', 'vuelta'])->default('ida');
            $table->date('match_date')->nullable();
            $table->time('match_time')->nullable();
            $table->foreignId('home_team_id')->constrained('teams')->cascadeOnDelete();
            $table->foreignId('away_team_id')->constrained('teams')->cascadeOnDelete();
            $table->foreignId('referee_id')->nullable()->constrained('referees')->nullOnDelete();
            $table->unsignedInteger('home_goals')->nullable();
            $table->unsignedInteger('away_goals')->nullable();
            $table->enum('status', ['Pendiente', 'Jugado', 'Aplazado'])->default('Pendiente');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matches');
    }
};
