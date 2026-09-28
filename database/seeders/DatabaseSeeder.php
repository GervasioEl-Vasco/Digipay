<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Demo users
        User::create([
            'name'     => 'Demo User',
            'email'    => 'demo@digipay.com',
            'phone'    => '08123456789',
            'password' => Hash::make('password'),
            'balance'  => 500000,
        ]);

        User::create([
            'name'     => 'Admin DigiPay',
            'email'    => 'admin@digipay.com',
            'role'     => 'admin',
            'phone'    => '08198765432',
            'password' => Hash::make('password'),
            'balance'  => 1000000,
        ]);

        $this->call(BillSeeder::class);
    }
}
