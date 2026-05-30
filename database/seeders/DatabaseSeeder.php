<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $acme = Company::firstOrCreate(
            ['slug' => 'acme-inc'],
            ['name' => 'Acme Inc.'],
        );

        $users = [
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@gmail.com',
                'role' => Role::SuperAdmin,
                'company_id' => null,
            ],
            [
                'name' => 'Admin',
                'email' => 'admin@gmail.com',
                'role' => Role::Admin,
                'company_id' => $acme->id,
            ],
            [
                'name' => 'Member',
                'email' => 'member@gmail.com',
                'role' => Role::Member,
                'company_id' => $acme->id,
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => Hash::make('password'),
                    'role' => $user['role'],
                    'company_id' => $user['company_id'],
                ],
            );
        }
    }
}
