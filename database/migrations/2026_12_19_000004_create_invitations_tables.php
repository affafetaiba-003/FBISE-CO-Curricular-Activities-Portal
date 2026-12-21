<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invitations', function (Blueprint $table) {
            $table->id();
            $table->string('reference_no')->unique();
            $table->foreignId('parent_id')->nullable()->constrained('invitations')->nullOnDelete(); // amendment of
            $table->foreignId('game_id')->constrained()->restrictOnDelete();
            $table->string('subject');
            $table->longText('body');
            $table->string('reply_type', 20);                 // participation | nomination
            $table->string('status', 20)->default('draft')->index(); // draft | scheduled | published
            $table->json('recipient_criteria')->nullable();
            $table->date('eligibility_cutoff_date')->nullable();
            $table->timestamp('publish_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('deadline_at')->index();
            $table->string('letter_path')->nullable();
            $table->string('letter_name')->nullable();
            $table->timestamp('reminder_sent_at')->nullable();
            $table->timestamp('deadline_notified_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('invitation_recipients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('institute_id')->constrained()->cascadeOnDelete();
            $table->timestamp('seen_at')->nullable();
            $table->timestamp('deadline_override')->nullable();
            $table->timestamp('reminded_at')->nullable();
            $table->timestamps();
            $table->unique(['invitation_id', 'institute_id']);
        });

        Schema::create('invitation_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->string('original_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invitation_attachments');
        Schema::dropIfExists('invitation_recipients');
        Schema::dropIfExists('invitations');
    }
};
