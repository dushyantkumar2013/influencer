<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vendor_id'); // the brand creating the campaign
            $table->string('title');
            $table->text('description');
            $table->string('platform')->nullable(); // e.g., YouTube, Instagram
            $table->string('budget_type')->default('fixed'); // fixed, negotiable, barter
            $table->decimal('budget_amount', 12, 2)->nullable();
            $table->text('requirements')->nullable();
            $table->enum('status', ['draft', 'active', 'paused', 'completed', 'cancelled'])->default('active');
            $table->timestamps();

            $table->foreign('vendor_id')->references('id')->on('vendors')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campaigns');
    }
};
