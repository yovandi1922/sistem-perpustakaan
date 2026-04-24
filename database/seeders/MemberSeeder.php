<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Member;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        Member::insert([
            [
                'name' => 'Andi Wijaya',
                'address' => 'Jl. Merdeka 10',
                'phone' => '08123456789',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Rina Sari',
                'address' => 'Jl. Sudirman 20',
                'phone' => '08234567890',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
