<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('players', function (Blueprint $table) {
            $table->id();
            $table->foreignId('institute_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('father_name');
            $table->date('date_of_birth');
            $table->string('gender', 10);          // male | female
            $table->string('class', 5);            // 6 .. 12
            $table->string('registration_no', 50);
            $table->string('photo_path')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['institute_id', 'registration_no']);
        });

        Schema::create('teams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('institute_id')->constrained()->cascadeOnDelete();
            $table->foreignId('game_id')->constrained()->restrictOnDelete();
            $table->string('name');
            $table->string('gender', 20);
            $table->string('level', 20);
            $table->string('coach_name')->nullable();
            $table->string('coach_phone', 30)->nullable();
            $table->string('manager_name')->nullable();
            $table->string('manager_phone', 30)->nullable();
            $table->timestamps();
        });

        Schema::create('player_team', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete();
            $table->foreignId('player_id')->constrained()->cascadeOnDelete();
            $table->unique(['team_id', 'player_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('player_team');
        Schema::dropIfExists('teams');
        Schema::dropIfExists('players');
    }
};
