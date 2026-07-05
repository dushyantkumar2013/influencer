<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add all missing columns to users table.
     * These are referenced in UserDashboardController but missing from base migration.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'google_id')) {
                // Google OAuth
                $table->string('google_id')->nullable()->after('email');

                // Profile
                $table->string('bio', 500)->nullable()->after('phone');
                $table->string('category', 100)->nullable()->after('bio');
                $table->string('profile_photo')->nullable()->after('category');

                // Payment flow
                $table->enum('payment_status', ['pending', 'paid'])->default('pending')->after('payment_at');
                $table->string('last_step')->nullable()->after('payment_status');
                $table->timestamp('last_interaction_at')->nullable()->after('last_step');

                // OTP password reset
                $table->string('otp', 6)->nullable()->after('last_interaction_at');
                $table->timestamp('otp_expires_at')->nullable()->after('otp');

                // YouTube stats
                $table->unsignedInteger('youtube_videos')->nullable()->after('otp_expires_at');
                $table->unsignedBigInteger('youtube_subscribers')->nullable()->after('youtube_videos');
                $table->unsignedBigInteger('youtube_views')->nullable()->after('youtube_subscribers');

                // X (Twitter) stats
                $table->unsignedInteger('x_tweets')->nullable()->after('youtube_views');
                $table->unsignedBigInteger('x_followers')->nullable()->after('x_tweets');
                $table->string('x_engagement', 50)->nullable()->after('x_followers');

                // Instagram stats
                $table->unsignedInteger('insta_posts')->nullable()->after('x_engagement');
                $table->unsignedBigInteger('insta_followers')->nullable()->after('insta_posts');
                $table->string('insta_engagement', 50)->nullable()->after('insta_followers');

                // Facebook stats
                $table->unsignedInteger('facebook_posts')->nullable()->after('insta_engagement');
                $table->unsignedBigInteger('facebook_followers')->nullable()->after('facebook_posts');
                $table->string('facebook_engagement', 50)->nullable()->after('facebook_followers');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'google_id', 'bio', 'category', 'profile_photo',
                'payment_status', 'last_step', 'last_interaction_at',
                'otp', 'otp_expires_at',
                'youtube_videos', 'youtube_subscribers', 'youtube_views',
                'x_tweets', 'x_followers', 'x_engagement',
                'insta_posts', 'insta_followers', 'insta_engagement',
                'facebook_posts', 'facebook_followers', 'facebook_engagement',
            ]);
        });
    }
};
