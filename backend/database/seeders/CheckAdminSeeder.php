<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CheckAdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@scholar.com')->first();
        
        if ($admin) {
            $this->command->info('Admin user exists: ' . $admin->email);
            $this->command->info('Updating password...');
            $admin->update(['password' => Hash::make('admin123')]);
            $this->command->info('Password updated successfully');
        } else {
            $this->command->info('Admin user does not exist. Creating...');
            User::create([
                'name' => 'Admin',
                'email' => 'admin@scholar.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'phone' => '1234567890',
            ]);
            $this->command->info('Admin user created successfully');
        }
    }
}
