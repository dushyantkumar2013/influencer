<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscription_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');           // e.g. "3 Month Plan"
            $table->string('slug')->unique(); // e.g. "3month"
            $table->integer('months');        // 3, 6, 12
            $table->decimal('price', 10, 2);  // 199.00
            $table->string('currency')->default('INR');
            $table->text('features')->nullable(); // JSON array
            $table->boolean('is_popular')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // Seed default plans
        DB::table('subscription_plans')->insert([
            ['name' => '3 Month Plan',  'slug' => '3month',  'months' => 3,  'price' => 199, 'currency' => 'INR', 'is_popular' => false, 'is_active' => true, 'sort_order' => 1, 'features' => json_encode(['Profile visible to brands', 'Collaboration requests', 'Analytics dashboard', '3 months access']), 'created_at' => now(), 'updated_at' => now()],
            ['name' => '6 Month Plan',  'slug' => '6month',  'months' => 6,  'price' => 299, 'currency' => 'INR', 'is_popular' => true,  'is_active' => true, 'sort_order' => 2, 'features' => json_encode(['Profile visible to brands', 'Collaboration requests', 'Analytics dashboard', '6 months access', 'Priority listing']), 'created_at' => now(), 'updated_at' => now()],
            ['name' => '12 Month Plan', 'slug' => '12month', 'months' => 12, 'price' => 599, 'currency' => 'INR', 'is_popular' => false, 'is_active' => true, 'sort_order' => 3, 'features' => json_encode(['Profile visible to brands', 'Collaboration requests', 'Analytics dashboard', '12 months access', 'Priority listing', 'Top featured placement']), 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('subscription_plans');
    }
};
