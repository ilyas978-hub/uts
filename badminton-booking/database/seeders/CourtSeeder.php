<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Court;

class CourtSeeder extends Seeder
{
    public function run(): void
    {
        Court::insert([
            ['name'=>'Lapangan 1'],
            ['name'=>'Lapangan 2'],
            ['name'=>'Lapangan 3'],
            ['name'=>'Lapangan 4']
        ]);
    }
}