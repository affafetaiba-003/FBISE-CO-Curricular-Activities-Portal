<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Season schedule edited on the game page: nomination deadline and main event dates. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('games', function (Blueprint $table) {
            $table->dateTime('nomination_deadline')->nullable()->after('is_running');
            $table->string('event_title')->nullable()->after('nomination_deadline');
            $table->date('event_starts_on')->nullable()->after('event_title');
            $table->date('event_ends_on')->nullable()->after('event_starts_on');
            $table->string('event_venue')->nullable()->after('event_ends_on');
            $table->string('event_region', 60)->nullable()->after('event_venue');
            $table->foreignId('season_event_id')->nullable()->after('event_region')->constrained('sport_events')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('games', function (Blueprint $table) {
            $table->dropConstrainedForeignId('season_event_id');
            $table->dropColumn(['nomination_deadline', 'event_title', 'event_starts_on', 'event_ends_on', 'event_venue', 'event_region']);
        });
    }
};
