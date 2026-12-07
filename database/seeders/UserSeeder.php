<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/** Akun demo — password semuanya: Demo1234 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            ['Reza Kusuma', 'penjual@jbgarage.test', User::ROLE_SELLER],
            ['Andi Wijaya', 'pembeli@jbgarage.test', User::ROLE_BUYER],
            ['Siti Rahma', 'pembeli2@jbgarage.test', User::ROLE_BUYER],
        ];

        foreach ($accounts as [$name, $email, $role]) {
            // 'password' di-hash otomatis oleh cast "hashed" pada model User.
            User::updateOrCreate(['email' => $email], [
                'name' => $name,
                'password' => 'Demo1234',
                'role' => $role,
            ]);
        }
    }
}
