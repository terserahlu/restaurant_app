<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::create([
            'username' => 'nabila',
            'name_user' => 'nabila az-zahra',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
        ]);

        $user = User::create([
            'username' => 'refi',
            'name_user' => 'refi novizah hendrayani',
            'password' => Hash::make('12345678'),
            'role' => 'waiter',
        ]);

        $user = User::create([
            'username' => 'syifa',
            'name_user' => 'syifa meylani putri',
            'password' => Hash::make('12345678'),
            'role' => 'kasir',
        ]);

        $user = User::create([
            'username' => 'lita',
            'name_user' => 'Khalista',
            'password' => Hash::make('12345678'),
            'role' => 'owner',
        ]);
    }
}
