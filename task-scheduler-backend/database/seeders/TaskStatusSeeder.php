<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TaskStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $statuses = [
            ['name' => 'Pending', 'color' => '#ffc107'],
            ['name' => 'In Progress', 'color' => '#17a2b8'],
            ['name' => 'Completed', 'color' => '#28a745'],
            ['name' => 'Cancelled', 'color' => '#dc3545'],
        ];

        foreach ($statuses as $status) {
            \App\Models\TaskStatus::create($status);
        }
    }
}
