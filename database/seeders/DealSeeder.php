<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Deal;

class DealSeeder extends Seeder
{
    public function run(): void
    {
        Deal::insert([
    [
        'division_id' => 1,
        'lead_id' => 1,
        'omzet' => 150000000,
        'status' => 'closed_won',
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'division_id' => 2,
        'lead_id' => 2,
        'omzet' => 75000000,
        'status' => 'closed_won',
        'created_at' => now(),
        'updated_at' => now(),
    ],
]);
    }
}