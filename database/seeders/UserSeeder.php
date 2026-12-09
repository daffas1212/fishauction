<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'victordoom18@fishauction.test'],
            [
                'username'          => 'dooms',
                'name'              => 'victor',
                'password'          => Hash::make('vandoom'),
                'role'              => 'user',
                'no_telepon'        => '081234567891',
                'alamat'            => 'Jl. Karimata No. 10, Jember, Jawa Timur',
                'email_verified_at' => now(),
            ]
        );
    }
}
