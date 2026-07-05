<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('email_id')->constrained()->onDelete('cascade');
            $table->string('filename');
            $table->string('original_name');
            $table->string('mime_type')->nullable();
            $table->bigInteger('size');
            $table->string('path');
            $table->timestamps();
            
            // Indexes for performance
            $table->index('email_id');
            $table->index('filename');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attachments');
    }
};
