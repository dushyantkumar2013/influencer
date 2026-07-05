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
    Schema::create('ladding_pages', function (Blueprint $table) {
        $table->id();

        // SEO Fields
        $table->string('title', 255);
        $table->string('meta_description', 255)->nullable();
        $table->string('meta_keywords', 255)->nullable();

        // Page Content
        $table->longText('description')->nullable();

        // Page Settings
        $table->enum('status', ['Active', 'Inactive'])->default('Inactive');
        $table->enum('robots', ['index', 'noindex'])
              ->default('noindex');

        // Image
        $table->string('image')->nullable();
        $table->text('tags')->nullable();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ladding_pages');
    }
};
