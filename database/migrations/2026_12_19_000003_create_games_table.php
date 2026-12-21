<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category', 20);  // individual | team
            $table->string('gender', 20);    // boys | girls | mixed
            $table->string('level', 20);     // ssc | hssc | both
            $table->unsignedTinyInteger('max_age')->nullable();
            $table->unsignedSmallInteger('min_team_size')->default(1);
            $table->unsignedSmallInteger('max_team_size')->default(1);
            $table->text('description')->nullable();
            $table->text('eligibility')->nullable();
            $table->longText('rules')->nullable();
            $table->string('rules_document')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->boolean('is_running')->default(false)->index();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
