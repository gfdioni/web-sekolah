<?php

namespace Database\Factories;

use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Teacher>
 */
class TeacherFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'position' => fake()->randomElement([
                'Kepala Sekolah',
                'Wakil Kepala Sekolah',
                'Guru Matematika',
                'Guru Bahasa Indonesia',
                'Guru Bahasa Inggris',
                'Guru Fisika',
                'Guru Kimia',
                'Guru Biologi',
                'Guru Sejarah',
                'Guru PKN',
                'Guru Agama',
                'Guru Seni Budaya',
                'Guru PJOK',
                'Wali Kelas',
            ]),
            'is_active' => true,
        ];
    }
}
