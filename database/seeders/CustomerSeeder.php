<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            ['code' => 'CUST-0001', 'name' => 'Budi Santoso', 'phone' => '081234567890', 'address' => 'Jl. Merdeka No. 1, Jakarta', 'is_active' => true],
            ['code' => 'CUST-0002', 'name' => 'Siti Aminah', 'phone' => '081298765432', 'address' => 'Jl. Sudirman No. 22, Bandung', 'is_active' => true],
            ['code' => 'CUST-0003', 'name' => 'Andi Wijaya', 'phone' => null, 'address' => null, 'is_active' => true],
            ['code' => 'CUST-0004', 'name' => 'Dewi Lestari', 'phone' => '082111222333', 'address' => 'Jl. Diponegoro No. 5, Surabaya', 'is_active' => false],
            ['code' => 'CUST-0005', 'name' => 'Rudi Hartono', 'phone' => '085700011122', 'address' => 'Jl. Gatot Subroto No. 8, Medan', 'is_active' => true],
            ['code' => 'CUST-0006', 'name' => 'Maya Sari', 'phone' => '087822334455', 'address' => 'Jl. Ahmad Yani No. 10, Semarang', 'is_active' => true],
        ];

        foreach ($customers as $customer) {
            Customer::query()->updateOrCreate(['code' => $customer['code']], $customer);
        }
    }
}
