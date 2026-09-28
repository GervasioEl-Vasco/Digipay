<?php

namespace Database\Seeders;

use App\Models\Bill;
use Illuminate\Database\Seeder;

class BillSeeder extends Seeder
{
    public function run(): void
    {
        $bills = [
            // PLN
            ['category' => 'PLN',      'name' => 'PLN Prabayar 20kWh',  'amount' => 20000,  'account_number' => 'PLN-001'],
            ['category' => 'PLN',      'name' => 'PLN Prabayar 50kWh',  'amount' => 50000,  'account_number' => 'PLN-002'],
            ['category' => 'PLN',      'name' => 'PLN Prabayar 100kWh', 'amount' => 100000, 'account_number' => 'PLN-003'],
            // BPJS
            ['category' => 'BPJS',     'name' => 'BPJS Kesehatan Kelas 1', 'amount' => 150000, 'account_number' => 'BPJS-001'],
            ['category' => 'BPJS',     'name' => 'BPJS Kesehatan Kelas 2', 'amount' => 100000, 'account_number' => 'BPJS-002'],
            ['category' => 'BPJS',     'name' => 'BPJS Kesehatan Kelas 3', 'amount' => 42000,  'account_number' => 'BPJS-003'],
            // Pulsa
            ['category' => 'Pulsa',    'name' => 'Pulsa Rp 10.000',   'amount' => 10000,  'account_number' => 'PLS-001'],
            ['category' => 'Pulsa',    'name' => 'Pulsa Rp 25.000',   'amount' => 25000,  'account_number' => 'PLS-002'],
            ['category' => 'Pulsa',    'name' => 'Pulsa Rp 50.000',   'amount' => 50000,  'account_number' => 'PLS-003'],
            // PDAM
            ['category' => 'PDAM',     'name' => 'PDAM Bulan Oktober', 'amount' => 75000,  'account_number' => 'PDAM-001'],
            // Internet
            ['category' => 'Internet', 'name' => 'Indihome 10 Mbps',  'amount' => 275000, 'account_number' => 'NET-001'],
            ['category' => 'Internet', 'name' => 'Biznet 20 Mbps',    'amount' => 350000, 'account_number' => 'NET-002'],
        ];

        foreach ($bills as $bill) {
            Bill::create(array_merge($bill, ['is_active' => true]));
        }
    }
}
