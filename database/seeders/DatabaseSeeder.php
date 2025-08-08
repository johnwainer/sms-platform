<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\CallerId;
use App\Models\Message;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create users if they don't exist
        $admin = User::firstOrCreate(
            ['email' => 'admin@smsplatform.com'],
            [
                'name' => 'Administrator',
                'password' => bcrypt('admin123'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        $user = User::firstOrCreate(
            ['email' => 'user@smsplatform.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('user123'),
                'role' => 'user',
                'is_active' => true,
            ]
        );

        // Create caller IDs
        $callerId1 = CallerId::firstOrCreate(
            ['phone_number' => '+1234567890'],
            [
                'description' => 'Main Business Line',
                'is_active' => true,
            ]
        );

        $callerId2 = CallerId::firstOrCreate(
            ['phone_number' => '+1987654321'],
            [
                'description' => 'Support Line',
                'is_active' => true,
            ]
        );

        $callerId3 = CallerId::firstOrCreate(
            ['phone_number' => '+1555123456'],
            [
                'description' => 'Marketing Line',
                'is_active' => true,
            ]
        );

        // Assign caller IDs to users
        $admin->callerIds()->syncWithoutDetaching([$callerId1->id, $callerId2->id, $callerId3->id]);
        $user->callerIds()->syncWithoutDetaching([$callerId1->id, $callerId2->id]);

        // Create sample messages
        Message::firstOrCreate([
            'user_id' => $admin->id,
            'from_number' => $callerId1->phone_number,
            'to_number' => '+1111111111',
            'content' => 'Welcome to SMS Platform! This is a test message.',
            'status' => 'sent',
            'folder' => 'sent',
            'sent_at' => now()->subHours(2),
        ]);

        Message::firstOrCreate([
            'user_id' => $admin->id,
            'from_number' => $callerId2->phone_number,
            'to_number' => '+1222222222',
            'content' => 'Your order has been confirmed and will be shipped soon.',
            'status' => 'sent',
            'folder' => 'sent',
            'sent_at' => now()->subHours(1),
        ]);

        Message::firstOrCreate([
            'user_id' => $user->id,
            'from_number' => $callerId1->phone_number,
            'to_number' => '+1333333333',
            'content' => 'This is a draft message that hasn\'t been sent yet.',
            'status' => 'draft',
            'folder' => 'drafts',
        ]);

        Message::firstOrCreate([
            'user_id' => $user->id,
            'from_number' => $callerId2->phone_number,
            'to_number' => '+1444444444',
            'content' => 'Thank you for your inquiry. We will get back to you soon.',
            'status' => 'sent',
            'folder' => 'sent',
            'sent_at' => now()->subMinutes(30),
        ]);

        // Create some received messages
        Message::firstOrCreate([
            'user_id' => $admin->id,
            'from_number' => '+1555555555',
            'to_number' => $callerId1->phone_number,
            'content' => 'Hello, I received your message. Thanks!',
            'status' => 'received',
            'folder' => 'inbox',
        ]);

        $this->command->info('Database seeded successfully!');
        $this->command->info('Admin user: admin@smsplatform.com / admin123');
        $this->command->info('Test user: user@smsplatform.com / user123');
    }
}