<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;

class SetupDatabase extends Command
{
    protected $signature = 'db:setup';
    protected $description = 'Create all database tables manually';

    public function handle()
    {
        // Companies table
        if (!Schema::hasTable('companies')) {
            Schema::create('companies', function ($table) {
                $table->id();
                $table->string('name');
                $table->string('subdomain')->unique();
                $table->string('email_domain')->unique();
                $table->json('settings')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
            $this->info('Companies table created.');
        }

        // Users table
        if (!Schema::hasTable('users')) {
            Schema::create('users', function ($table) {
                $table->id();
                $table->foreignId('company_id')->constrained()->onDelete('cascade');
                $table->string('name');
                $table->string('email')->unique();
                $table->string('password');
                $table->string('role')->default('user');
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
            $this->info('Users table created.');
        }

        // Emails table
        if (!Schema::hasTable('emails')) {
            Schema::create('emails', function ($table) {
                $table->id();
                $table->foreignId('company_id')->constrained()->onDelete('cascade');
                $table->foreignId('sender_id')->constrained('users')->onDelete('cascade');
                $table->string('subject');
                $table->text('body');
                $table->string('message_id')->unique();
                $table->string('thread_id');
                $table->string('status')->default('sent');
                $table->boolean('is_starred')->default(false);
                $table->boolean('is_read')->default(false);
                $table->string('folder')->default('inbox');
                $table->timestamps();
            });
            $this->info('Emails table created.');
        }

        // Email recipients table
        if (!Schema::hasTable('email_recipients')) {
            Schema::create('email_recipients', function ($table) {
                $table->id();
                $table->foreignId('email_id')->constrained()->onDelete('cascade');
                $table->string('recipient_email');
                $table->string('recipient_name')->nullable();
                $table->string('type'); // to, cc, bcc
                $table->boolean('is_read')->default(false);
                $table->timestamps();
            });
            $this->info('Email recipients table created.');
        }

        // Attachments table
        if (!Schema::hasTable('attachments')) {
            Schema::create('attachments', function ($table) {
                $table->id();
                $table->foreignId('email_id')->constrained()->onDelete('cascade');
                $table->string('filename');
                $table->string('original_name');
                $table->string('mime_type');
                $table->integer('size');
                $table->string('path');
                $table->timestamps();
            });
            $this->info('Attachments table created.');
        }

        // Personal access tokens table (for Sanctum)
        if (!Schema::hasTable('personal_access_tokens')) {
            Schema::create('personal_access_tokens', function ($table) {
                $table->id();
                $table->morphs('tokenable');
                $table->string('name');
                $table->string('token', 64)->unique();
                $table->text('abilities')->nullable();
                $table->timestamp('last_used_at')->nullable();
                $table->timestamp('expires_at')->nullable();
                $table->timestamps();
            });
            $this->info('Personal access tokens table created.');
        }

        // Migrations table
        if (!Schema::hasTable('migrations')) {
            Schema::create('migrations', function ($table) {
                $table->id();
                $table->string('migration');
                $table->integer('batch');
            });
            $this->info('Migrations table created.');
        }

        $this->info('Database setup completed successfully!');
        return 0;
    }
}
