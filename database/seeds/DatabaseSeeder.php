<?php

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\CallerId;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Create admin user
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@smsplatform.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Create test user
        $user = User::create([
            'name' => 'Test User',
            'email' => 'user@smsplatform.com',
            'password' => Hash::make('user123'),
            'role' => 'user',
            'is_active' => true,
        ]);

        // Create sample caller IDs
        $callerId1 = CallerId::create([
            'phone_number' => '+1234567890',
            'description' => 'Main business line',
            'is_active' => true,
        ]);

        $callerId2 = CallerId::create([
            'phone_number' => '+1987654321',
            'description' => 'Support line',
            'is_active' => true,
        ]);

        // Assign caller IDs to test user
        $user->callerIds()->attach([$callerId1->id, $callerId2->id]);

        $this->command->info('Database seeded successfully!');
        $this->command->info('Admin credentials: admin@smsplatform.com / admin123');
        $this->command->info('User credentials: user@smsplatform.com / user123');
    }
}