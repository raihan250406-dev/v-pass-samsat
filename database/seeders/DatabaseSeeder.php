<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Taxpayer;
use App\Models\Voucher;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Akun Admin Samsat
        User::create([
            'name' => 'Admin Samsat',
            'email' => 'admin@samsat.id',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // 2. Buat Akun Merchant
        $merchant = User::create([
            'name' => 'Kopi Pemalang',
            'email' => 'kopipemalang@gmail.com',
            'password' => Hash::make('merchant123'),
            'role' => 'merchant',
            'merchant_name' => 'Kopi Pemalang',
            'merchant_address' => 'Jl. Jend. Sudirman No. 12, Pemalang',
            'is_active' => true,
        ]);

        // 3. Buat Data Wajib Pajak (Untuk Login Nopol + 5 Digit Rangka)
        Taxpayer::create([
            'nopol' => 'G 1234 AB',
            'chassis_last_5' => '56789',
            'owner_name' => 'Ahmad Fauzi',
            'tax_paid_date' => now(), // Bayar hari ini (memenuhi syarat klaim)
        ]);

        Taxpayer::create([
            'nopol' => 'G 9999 CD',
            'chassis_last_5' => '11111',
            'owner_name' => 'Siti Aminah',
            'tax_paid_date' => now()->subDays(5), // Sudah 5 hari, tidak bisa klaim voucher 3 hari
        ]);

        // 4. Buat Voucher Buatan Merchant (Satu yang Aktif, Satu yang Pending)
        Voucher::create([
            'merchant_id' => $merchant->id,
            'title' => 'Diskon Spesial Wajib Pajak',
            'description' => 'Diskon 20% untuk semua menu kopi dengan klaim voucher Samsat!',
            'discount_label' => 'Diskon 20%',
            'quota' => 100,
            'max_claim_days' => 3,
            'max_use_days' => 4,
            'valid_until' => now()->addDays(30),
            'status' => 'approved',
        ]);
    }
}