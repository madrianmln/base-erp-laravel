<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Super Admin
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'username' => 'superadmin',
            'email' => 'superadmin@elpapp.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $superAdmin->assignRole('super-admin');

        // Create Admin
        $admin = User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@elpapp.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $admin->assignRole('admin');

        // Create Editor
        $editor = User::create([
            'name' => 'Content Editor',
            'username' => 'editor',
            'email' => 'editor@elpapp.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $editor->assignRole('editor');

        // Create Regular Users
        $users = [
            [
                'name' => 'John Doe',
                'username' => 'johndoe',
                'email' => 'john.doe@example.com',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Jane Smith',
                'username' => 'janesmith',
                'email' => 'jane.smith@example.com',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Bob Johnson',
                'username' => 'bobjohnson',
                'email' => 'bob.johnson@example.com',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Alice Brown',
                'username' => 'alicebrown',
                'email' => 'alice.brown@example.com',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Charlie Wilson',
                'username' => 'charliewilson',
                'email' => 'charlie.wilson@example.com',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ],
        ];

        foreach ($users as $userData) {
            $user = User::create($userData);
            $user->assignRole('user');
        }

        $this->command->info('Users created successfully!');
        $this->command->info('Default login credentials (username or email):');
        $this->command->info('Super Admin: superadmin / superadmin@elpapp.com / password123');
        $this->command->info('Admin: admin / admin@elpapp.com / password123');
        $this->command->info('Editor: editor / editor@elpapp.com / password123');
        $this->command->info('Users: johndoe / john.doe@example.com / password123 (and others)');
    }
}