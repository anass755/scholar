<?php

namespace Database\Seeders;

use App\Models\ClassTeacher;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Database\Seeder;

class ClassTeacherSeeder extends Seeder
{
    public function run()
    {
        $classes = SchoolClass::all();
        $teachers = User::where('role', 'teacher')->get();
        
        if ($classes->isEmpty() || $teachers->isEmpty()) {
            $this->command->warn('Classes or teachers not found. Please run other seeders first.');
            return;
        }

        $this->command->info('Assigning class teachers...');

        // Assign teachers to classes (round-robin)
        $teacherIndex = 0;
        foreach ($classes as $class) {
            $teacher = $teachers[$teacherIndex % $teachers->count()];
            
            ClassTeacher::firstOrCreate(
                [
                    'class_id' => $class->id,
                    'division' => $class->division,
                    'academic_year' => '2024-2025',
                ],
                [
                    'teacher_id' => $teacher->id,
                ]
            );
            
            $teacherIndex++;
        }

        $this->command->info('Class teachers assigned successfully!');
        $this->command->info('Total assignments: ' . ClassTeacher::count());
    }
}
