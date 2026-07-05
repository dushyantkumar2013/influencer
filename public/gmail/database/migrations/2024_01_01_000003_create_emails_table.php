<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('emails', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->foreignId('sender_id')->constrained()->onDelete('cascade');
            $table->string('subject');
            $table->text('body')->nullable();
            $table->string('message_id')->unique();
            $table->string('thread_id')->nullable();
            $table->enum('status', ['draft', 'sent', 'received'])->default('draft');
            $table->boolean('is_starred')->default(false);
            $table->boolean('is_read')->default(false);
            $table->enum('folder', ['inbox', 'sent', 'drafts', 'trash'])->default('inbox');
            $table->timestamps();
            
            // Indexes for performance
            $table->index(['company_id', 'sender_id']);
            $table->index(['company_id', 'folder']);
            $table->index(['company_id', 'status']);
            $table->index(['company_id', 'thread_id']);
            $table->index(['company_id', 'is_starred']);
            $table->index(['company_id', 'is_read']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('emails');
    }
};
