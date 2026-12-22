<?php

namespace Database\Seeders;

use App\Models\Lecturer;
use Illuminate\Database\Seeder;

class LecturerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $lecturers = [
            [
                'name' => 'Dr. Budi Hartono',
                'email' => 'budi.hartono@ciputra.ac.id',
                'department' => 'Informatics',
            ],
            [
                'name' => 'Dr. Sari Wulandari',
                'email' => 'sari.wulandari@ciputra.ac.id',
                'department' => 'Information Systems',
            ],
            [
                'name' => 'Andi Kurniawan, M.Kom.',
                'email' => 'andi.kurniawan@ciputra.ac.id',
                'department' => 'Informatics',
            ],
            [
                'name' => 'Rina Kusuma, M.T.',
                'email' => 'rina.kusuma@ciputra.ac.id',
                'department' => 'Visual Communication Design',
            ],
            [
                'name' => 'Hendra Wijaya, M.Sc.',
                'email' => 'hendra.wijaya@ciputra.ac.id',
                'department' => 'Information Systems',
            ],
        ];

        foreach ($lecturers as $lecturer) {
            Lecturer::firstOrCreate(
                ['email' => $lecturer['email']],
                $lecturer
            );
        }
    }
}
