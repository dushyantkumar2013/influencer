<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Make strict columns nullable so blog can be saved without all fields
        DB::statement('ALTER TABLE blogs MODIFY content LONGTEXT NULL');
        DB::statement('ALTER TABLE blogs MODIFY excerpt TEXT NULL');

        // category_id and author_id may be int FK — make nullable
        if (Schema::hasColumn('blogs', 'category_id')) {
            DB::statement('ALTER TABLE blogs MODIFY category_id BIGINT UNSIGNED NULL');
        }
        if (Schema::hasColumn('blogs', 'author_id')) {
            DB::statement('ALTER TABLE blogs MODIFY author_id BIGINT UNSIGNED NULL');
        }
        if (Schema::hasColumn('blogs', 'featured_image')) {
            DB::statement('ALTER TABLE blogs MODIFY featured_image VARCHAR(255) NULL');
        }
        if (Schema::hasColumn('blogs', 'views')) {
            DB::statement('ALTER TABLE blogs MODIFY views INT NULL DEFAULT 0');
        }
        if (Schema::hasColumn('blogs', 'is_featured')) {
            DB::statement('ALTER TABLE blogs MODIFY is_featured TINYINT(1) NULL DEFAULT 0');
        }
    }

    public function down(): void
    {
        // Not reversing nullable changes
    }
};
