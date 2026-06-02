<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin SMAK Santa Maria',
            'email' => 'admin@smakstmaria.sch.id',
        ]);

        $this->call([
            SchoolContentSeeder::class,
            TeacherSeeder::class,
            UniversityPartnerSeeder::class,
        ]);
    }
}
