<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Company;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create a default company
        $company = Company::create([
            'name' => 'Default Company',
            'subdomain' => 'default',
            'email_domain' => 'default.com',
            'is_active' => true,
        ]);

        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@default.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'is_active' => true,
            'company_id' => $company->id,
        ]);
    }
}
