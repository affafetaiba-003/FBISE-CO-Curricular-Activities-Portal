<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('support_chats', function (Blueprint $table) {
            $table->id();
            $table->uuid('token')->unique(); // held by the visitor's browser; never shown in URLs of other people
            $table->string('name', 120);
            $table->string('email')->nullable();
            $table->string('visitor_type', 20)->default('student'); // student | institute | parent | other
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // set when a logged-in user starts the chat
            $table->string('status', 20)->default('open')->index(); // open | closed
            $table->timestamp('last_message_at')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('support_chat_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('support_chat_id')->constrained()->cascadeOnDelete();
            $table->string('sender', 10); // visitor | staff
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // staff member who replied
            $table->text('body');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('support_chat_messages');
        Schema::dropIfExists('support_chats');
    }
};
