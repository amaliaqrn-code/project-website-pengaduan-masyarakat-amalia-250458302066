<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert(array(
            array(
                // ini yang wajib diisi aja kalo dia nullable gapapa ga dibikin disini
                // ini nama nya key nya sesudah tanda panah  itunamanya value nya
                'name' => 'Admin',
                'email' => 'admin@gmail.com',
                'phone' => '081234567890',
                'nik' => '12345678',
                'gender' => 'male',
                'role' => 'admin',
                // bcrypt itu buat password biar ga kelihatan sama dengan hash
                'password' => bcrypt('12345678')
            ),
            array(
                'name' => 'User Syaa',
                'email' => 'user@gmail.com',
                'phone' => '089876543210',
                'nik' => '87654321',
                'gender' => 'male',
                'role' => 'user',
                'password' => bcrypt('12345678')
            )
        ));
    }
}
