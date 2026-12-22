<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courses = [
            [
                'code' => 'WEB101',
                'name' => 'Web Development',
                'description' => 'Building modern full-stack web applications using Laravel.',
            ],
            [
                'code' => 'ALG102',
                'name' => 'Algorithm & Programming',
                'description' => 'Fundamentals of algorithms, logic, and structured programming.',
            ],
            [
                'code' => 'DBS201',
                'name' => 'Database Systems',
                'description' => 'Relational database design, SQL queries, and normalization.',
            ],
            [
                'code' => 'MOB301',
                'name' => 'Mobile Application Development',
                'description' => 'Designing and developing cross-platform mobile applications.',
            ],
            [
                'code' => 'AIC302',
                'name' => 'Artificial Intelligence',
                'description' => 'Introduction to intelligent agents, search, and machine learning.',
            ],
        ];

        foreach ($courses as $course) {
            Course::firstOrCreate(
                ['code' => $course['code']],
                $course
            );
        }
    }
}
