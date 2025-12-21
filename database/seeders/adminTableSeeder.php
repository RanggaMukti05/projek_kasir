<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class adminTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('admin')->insert([
        'username' => 'admin',
        'password' => bcrypt('admin123'),
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    }
}
