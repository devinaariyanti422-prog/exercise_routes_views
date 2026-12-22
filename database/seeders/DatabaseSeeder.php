<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Project;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        Project::factory()->count(10)->create();

        $this->call([
            LecturerSeeder::class,
            CourseSeeder::class,
            StudentSeeder::class,
        ]);
    }   
}
