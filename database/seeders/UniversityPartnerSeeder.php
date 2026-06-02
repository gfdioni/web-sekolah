<?php

namespace Database\Seeders;

use App\Models\UniversityPartner;
use Illuminate\Database\Seeder;

class UniversityPartnerSeeder extends Seeder
{
    public function run(): void
    {
        UniversityPartner::factory(5)->create();
    }
}
