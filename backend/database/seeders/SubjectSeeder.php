<?php

namespace Database\Seeders;

use App\Models\Subject;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        $subjects = [
            ['name' => 'English', 'code' => 'ENG101', 'applicable_classes' => ['1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12']],
            ['name' => 'Malayalam', 'code' => 'MAL101', 'applicable_classes' => ['1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12']],
            ['name' => 'Hindi', 'code' => 'HIN101', 'applicable_classes' => ['1', '2', '3', '4', '5', '6', '7', '8', '9', '10']],
            ['name' => 'Mathematics', 'code' => 'MAT101', 'applicable_classes' => ['1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12']],
            ['name' => 'Science', 'code' => 'SCI101', 'applicable_classes' => ['1', '2', '3', '4', '5', '6', '7', '8']],
            ['name' => 'Social Science', 'code' => 'SOC101', 'applicable_classes' => ['1', '2', '3', '4', '5', '6', '7', '8', '9', '10']],
            ['name' => 'Physics', 'code' => 'PHY101', 'applicable_classes' => ['9', '10', '11', '12']],
            ['name' => 'Chemistry', 'code' => 'CHE101', 'applicable_classes' => ['9', '10', '11', '12']],
            ['name' => 'Biology', 'code' => 'BIO101', 'applicable_classes' => ['9', '10', '11', '12']],
            ['name' => 'Computer Science', 'code' => 'CSE101', 'applicable_classes' => ['9', '10', '11', '12']],
            ['name' => 'Physical Education', 'code' => 'PED101', 'applicable_classes' => ['1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12']],
            ['name' => 'Art', 'code' => 'ART101', 'applicable_classes' => ['1', '2', '3', '4', '5', '6', '7', '8']],
            ['name' => 'Music', 'code' => 'MUS101', 'applicable_classes' => ['1', '2', '3', '4', '5', '6', '7', '8']],
        ];

        foreach ($subjects as $subject) {
            Subject::create($subject);
        }

        $this->command->info('Created ' . count($subjects) . ' subjects');
    }
}
