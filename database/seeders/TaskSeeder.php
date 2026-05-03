<?php

namespace Database\Seeders;

use App\Models\Task;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{

    public function run(): void
    {
        Task::insert([
            [
                'title'       => 'Study for Laravel Midterm',
                'description' => 'Review MVC, migrations, and Blade templates',
                'status'      => 'pending',
                'duedate'     => '2025-05-03',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'title'       => 'Submit project zip',
                'description' => 'Package the Laravel app and upload to portal',
                'status'      => 'done',
                'duedate'     => '2025-05-03',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'title'       => 'Buy groceries',
                'description' => 'Milk, eggs, bread',
                'status'      => 'pending',
                'duedate'     => '2025-05-10',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);
    }
}
