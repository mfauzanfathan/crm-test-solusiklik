<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Division;

class DivisionSeeder extends Seeder
{
    public function run(): void
    {
        Division::insert([
            [
                'id' => 1,
                'name' => 'Head Office',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'name' => 'Sales Division',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}