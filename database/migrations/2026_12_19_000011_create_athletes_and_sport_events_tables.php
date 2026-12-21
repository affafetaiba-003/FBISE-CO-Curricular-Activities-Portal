<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Athlete Spotlight: editorial profiles of student-athletes, published only with consent.
        Schema::create('athletes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->foreignId('institute_id')->nullable()->constrained()->nullOnDelete();
            $table->string('institute_name')->nullable(); // used when the institute is not in the portal
            $table->foreignId('game_id')->nullable()->constrained()->nullOnDelete();
            $table->string('region', 60)->nullable()->index();
            $table->string('level', 20)->nullable();         // ssc | hssc
            $table->string('category', 30)->default('talent'); // record | champion | talent
            $table->string('headline');
            $table->text('story')->nullable();
            $table->json('stats')->nullable();      // [{label, value}]
            $table->json('timeline')->nullable();   // [{year, title, detail}]
            $table->string('photo_path')->nullable();
            $table->boolean('consent_confirmed')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(false)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // Events & Trials timeline.
        Schema::create('sport_events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('type', 20)->default('tournament'); // tournament | trial | final | camp
            $table->foreignId('game_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('invitation_id')->nullable()->constrained()->nullOnDelete();
            $table->string('region', 60)->nullable()->index();
            $table->string('venue')->nullable();
            $table->date('starts_on')->index();
            $table->date('ends_on')->nullable();
            $table->string('start_time', 20)->nullable();
            $table->text('description')->nullable();
            $table->string('status', 20)->default('scheduled'); // scheduled | postponed | cancelled | completed
            $table->boolean('is_published')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sport_events');
        Schema::dropIfExists('athletes');
    }
};
