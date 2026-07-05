<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            // Add missing columns if they don't exist
            if (!Schema::hasColumn('blogs', 'robots')) {
                $table->enum('robots', ['index', 'noindex'])->default('index')->after('status');
            }
            if (!Schema::hasColumn('blogs', 'image')) {
                $table->string('image')->nullable()->after('content');
            }
            if (!Schema::hasColumn('blogs', 'alt_tag')) {
                $table->string('alt_tag')->nullable()->after('image');
            }
            if (!Schema::hasColumn('blogs', 'author')) {
                $table->string('author')->default('Admin')->after('alt_tag');
            }
            if (!Schema::hasColumn('blogs', 'tags')) {
                $table->string('tags')->nullable()->after('author');
            }
        });
    }

    public function down(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            $table->dropColumn(['robots', 'image', 'alt_tag', 'author', 'tags']);
        });
    }
};
