<?php

namespace Database\Seeders;

use App\Models\SchoolClass;
use Illuminate\Database\Seeder;

class ClassSeeder extends Seeder
{
    public function run(): void
    {
        $classes = [
            ['name' => '1', 'division' => 'A', 'capacity' => 40],
            ['name' => '1', 'division' => 'B', 'capacity' => 40],
            ['name' => '2', 'division' => 'A', 'capacity' => 40],
            ['name' => '2', 'division' => 'B', 'capacity' => 40],
            ['name' => '3', 'division' => 'A', 'capacity' => 40],
            ['name' => '3', 'division' => 'B', 'capacity' => 40],
            ['name' => '4', 'division' => 'A', 'capacity' => 40],
            ['name' => '4', 'division' => 'B', 'capacity' => 40],
            ['name' => '5', 'division' => 'A', 'capacity' => 40],
            ['name' => '5', 'division' => 'B', 'capacity' => 40],
            ['name' => '6', 'division' => 'A', 'capacity' => 40],
            ['name' => '6', 'division' => 'B', 'capacity' => 40],
            ['name' => '7', 'division' => 'A', 'capacity' => 40],
            ['name' => '7', 'division' => 'B', 'capacity' => 40],
            ['name' => '8', 'division' => 'A', 'capacity' => 40],
            ['name' => '8', 'division' => 'B', 'capacity' => 40],
            ['name' => '9', 'division' => 'A', 'capacity' => 40],
            ['name' => '9', 'division' => 'B', 'capacity' => 40],
            ['name' => '10', 'division' => 'A', 'capacity' => 40],
            ['name' => '10', 'division' => 'B', 'capacity' => 40],
            ['name' => '11', 'division' => 'A', 'capacity' => 40],
            ['name' => '11', 'division' => 'B', 'capacity' => 40],
            ['name' => '12', 'division' => 'A', 'capacity' => 40],
            ['name' => '12', 'division' => 'B', 'capacity' => 40],
        ];

        foreach ($classes as $class) {
            SchoolClass::create($class);
        }

        $this->command->info('Created ' . count($classes) . ' classes');
    }
}
