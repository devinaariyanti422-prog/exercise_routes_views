<?php

namespace Database\Seeders;
use App\Models\Project;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        Project::create([
            'code' => 'PRJ001',
            'name' => 'Project 1',
            'description' => 'Description for Project 1',
        ]);

        DB::table('projects')->insert([
            'code' => 'PRJ002',
            'name' => 'Project 2',
            'description' => 'Description for Project 2',
        ]);

        DB::table('projects')->insert([
            'code' => 'PRJ003',
            'name' => 'Project 3',
            'description' => 'Description for Project 3',
        ]);
    }
}
