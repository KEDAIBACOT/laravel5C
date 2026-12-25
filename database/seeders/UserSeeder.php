<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /** Akun demo. Semua memakai kata sandi "password". */
    public function run(): void
    {
        $users = [
            ['Admin Preloved', 'admin@preloved.test', 'admin'],
            ['Siti Rahmah', 'siti@preloved.test', 'owner'],
            ['Budi Santoso', 'budi@preloved.test', 'owner'],
            ['Dewi Lestari', 'dewi@preloved.test', 'owner'],
            ['Andi Pratama', 'andi@preloved.test', 'customer'],
            ['Rina Amelia', 'rina@preloved.test', 'customer'],
            ['Fajar Nugroho', 'fajar@preloved.test', 'customer'],
        ];

        foreach ($users as $i => [$name, $email, $role]) {
            User::create([
                'name' => $name,
                'email' => $email,
                'password' => 'password',
                'phone' => '08125000000'.$i,
                'role' => $role,
            ]);
        }
    }
}
