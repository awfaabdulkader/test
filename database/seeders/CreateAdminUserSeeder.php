<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CreateAdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
      public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'khaoulaelakel201@gmail.com'],
            [
                'name' => 'Khaoula Elakel',
                'password' => Hash::make('USERNAME_pa$$w0rd'),
                'email_verified_at' => now(),
            ]
        );
        
        $this->command->info('Admin user created successfully!');
    
    }
}
