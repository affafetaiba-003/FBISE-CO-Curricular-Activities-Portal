<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('replies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('institute_id')->constrained()->cascadeOnDelete();
            $table->string('type', 20);                    // participation | nomination
            $table->string('status', 20)->default('draft')->index(); // draft | submitted | returned | approved | rejected | selected
            $table->boolean('participating')->nullable();
            $table->text('non_participation_reason')->nullable();
            $table->string('coach_name')->nullable();
            $table->string('coach_phone', 30)->nullable();
            $table->string('manager_name')->nullable();
            $table->string('manager_phone', 30)->nullable();
            $table->text('admin_remarks')->nullable();
            $table->string('acknowledgement_no')->nullable()->unique();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('selected_at')->nullable();
            $table->timestamps();
            $table->unique(['invitation_id', 'institute_id']);
        });

        Schema::create('player_reply', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reply_id')->constrained()->cascadeOnDelete();
            $table->foreignId('player_id')->constrained()->cascadeOnDelete();
            $table->boolean('is_selected')->default(false);
            $table->unique(['reply_id', 'player_id']);
        });

        Schema::create('reply_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reply_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->string('original_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reply_documents');
        Schema::dropIfExists('player_reply');
        Schema::dropIfExists('replies');
    }
};
