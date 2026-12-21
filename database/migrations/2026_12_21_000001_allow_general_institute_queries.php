<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Institutes can ask general questions that are not about a specific invitation. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invitation_queries', function (Blueprint $table) {
            $table->foreignId('invitation_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        // Leave the column nullable: general queries may already exist.
    }
};
