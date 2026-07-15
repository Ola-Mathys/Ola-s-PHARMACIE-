<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        User::updateOrCreate(
            ['email' => 'olarewadjouawatif9@gmail.com'],
            [
                'name' => 'MATHYS Ola',
                'password' => Hash::make('olamathys18'),
                'role' => 'admin',
                'telephone' => '0142339650',
            ]
        );
    }
}