<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Lead;

class LeadSeeder extends Seeder
{
    public function run(): void
    {
        Lead::insert([
    [
        'division_id' => 1,
        'user_id' => 1,
        'name' => 'PT Maju Jaya',
        'whatsapp' => '081234567890',
        'email' => 'maju@jaya.com',
        'institution' => 'Perusahaan Konstruksi',
        'domicile' => 'Jakarta',
        'needs' => 'Genset 20 KVA',
        'status' => 'New',
        'lead_source' => 'website',
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'division_id' => 2,
        'user_id' => 4,
        'name' => 'CV Sumber Rejeki',
        'whatsapp' => '082233445566',
        'email' => 'rejeki@cv.com',
        'institution' => 'Retail',
        'domicile' => 'Bandung',
        'needs' => 'Genset 10 KVA',
        'status' => 'Contacted',
        'lead_source' => 'instagram',
        'created_at' => now(),
        'updated_at' => now(),
    ],
]);
    }
}