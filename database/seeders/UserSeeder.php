<?php

// Tujuan file: akun demo admin, penjual, dan pembeli (semua kata sandi: password).

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public const SELLERS = ['Siti Rahmah', 'Ahmad Fauzi', 'Noor Hidayah', 'Bambang Prasetyo', 'Dewi Lestari', 'Rizky Maulana'];

    public const BUYERS = ['Aulia Putri', 'Hendra Saputra', 'Maya Anggraini', 'Fajar Nugroho', 'Lina Marlina', 'Yusuf Ramadhan', 'Ratna Sari', 'Dimas Pratama', 'Intan Permata', 'Arif Budiman', 'Nadia Safitri', 'Galih Wicaksono'];

    /** Buat akun beserta alamat pembeli. */
    public function run(): void
    {
        $admin = User::create(['name' => 'Admin TokoKita', 'email' => 'admin@tokokita.test', 'phone' => '081200000001', 'password' => 'password']);
        $admin->forceFill(['role' => UserRole::ADMIN])->save();

        foreach (self::SELLERS as $i => $name) {
            $this->account($name, 'penjual'.($i + 1), 100 + $i, $i);
        }
        foreach (self::BUYERS as $i => $name) {
            $this->account($name, 'pembeli'.($i + 1), 200 + $i, $i);
        }
    }

    /** Satu akun pelanggan dengan alamat utama. */
    private function account(string $name, string $handle, int $number, int $i): void
    {
        $user = User::create(['name' => $name, 'email' => "{$handle}@tokokita.test", 'phone' => "0812000{$number}00", 'password' => 'password']);
        $city = array_keys(SettingSeeder::CITIES)[$i % count(SettingSeeder::CITIES)];
        $user->addresses()->create([
            'label' => 'Rumah', 'recipient_name' => $name, 'recipient_phone' => $user->phone, 'province' => SettingSeeder::CITIES[$city], 'city' => $city,
            'district' => 'Kecamatan Tengah', 'postal_code' => (string) (70000 + $number), 'full_address' => 'Jl. Contoh No. '.($i + 1).' RT 0'.($i % 9 + 1), 'is_default' => true,
        ]);
    }
}
