<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $students = [
            [
                'code' => 'S001',
                'name' => 'Ina Devina',
                'email' => 'idevina01@student.ciputra.ac.id',
                'major' => 'Informatics',
                'semester' => 3,
            ],
            [
                'code' => 'S002',
                'name' => 'Andi Pratama',
                'email' => 'apratama02@student.ciputra.ac.id',
                'major' => 'Information Systems',
                'semester' => 3,
            ],
            [
                'code' => 'S003',
                'name' => 'Budi Santoso',
                'email' => 'bsantoso03@student.ciputra.ac.id',
                'major' => 'Informatics',
                'semester' => 1,
            ],
            [
                'code' => 'S004',
                'name' => 'Clara Wijaya',
                'email' => 'cwijaya04@student.ciputra.ac.id',
                'major' => 'Visual Communication Design',
                'semester' => 5,
            ],
            [
                'code' => 'S005',
                'name' => 'Dimas Saputra',
                'email' => 'dsaputra05@student.ciputra.ac.id',
                'major' => 'Information Systems',
                'semester' => 4,
            ],
        ];

        foreach ($students as $student) {
            Student::firstOrCreate(
                ['code' => $student['code']],
                $student
            );
        }
    }
}
