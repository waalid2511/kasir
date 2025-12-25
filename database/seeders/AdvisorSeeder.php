<?php

namespace Database\Seeders;

use App\Models\Advisor;
use Illuminate\Database\Seeder;

class AdvisorSeeder extends Seeder
{
    public function run(): void
    {
        Advisor::insert([
            [
                'name' => 'Dr. A',
                'nip' => '123',
                'department' => 'Teknik Informatika',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Dr. B',
                'nip' => '456',
                'department' => 'Teknik Informatika',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}

