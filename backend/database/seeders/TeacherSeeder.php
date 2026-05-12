<?php

namespace Database\Seeders;

use App\Models\Subject;
use App\Models\TeacherSubject;
use App\Models\User;
use Illuminate\Database\Seeder;

class TeacherSeeder extends Seeder
{
    public function run(): void
    {
        $teachers = [
            ['name' => 'Rahman Khan', 'email' => 'rahman@scholar.com', 'phone' => '9876543210', 'subject' => 'Mathematics'],
            ['name' => 'Priya Sharma', 'email' => 'priya@scholar.com', 'phone' => '9876543211', 'subject' => 'English'],
            ['name' => 'Mohammed Ali', 'email' => 'ali@scholar.com', 'phone' => '9876543212', 'subject' => 'Physics'],
            ['name' => 'Anitha Nair', 'email' => 'anitha@scholar.com', 'phone' => '9876543213', 'subject' => 'Malayalam'],
            ['name' => 'Suresh Babu', 'email' => 'suresh@scholar.com', 'phone' => '9876543214', 'subject' => 'Chemistry'],
            ['name' => 'Deepa Menon', 'email' => 'deepa@scholar.com', 'phone' => '9876543215', 'subject' => 'Biology'],
            ['name' => 'Kumar Raj', 'email' => 'kumar@scholar.com', 'phone' => '9876543216', 'subject' => 'Social Science'],
            ['name' => 'Lakshmi Devi', 'email' => 'lakshmi@scholar.com', 'phone' => '9876543217', 'subject' => 'Hindi'],
            ['name' => 'George Thomas', 'email' => 'george@scholar.com', 'phone' => '9876543218', 'subject' => 'Computer Science'],
            ['name' => 'Susan Mathew', 'email' => 'susan@scholar.com', 'phone' => '9876543219', 'subject' => 'Science'],
            ['name' => 'Vijay Kumar', 'email' => 'vijay@scholar.com', 'phone' => '9876543220', 'subject' => 'Physical Education'],
            ['name' => 'Meera Das', 'email' => 'meera@scholar.com', 'phone' => '9876543221', 'subject' => 'Art'],
            ['name' => 'Arun Jose', 'email' => 'arun@scholar.com', 'phone' => '9876543222', 'subject' => 'Music'],
            ['name' => 'Rekha Pillai', 'email' => 'rekha@scholar.com', 'phone' => '9876543223', 'subject' => 'Mathematics'],
            ['name' => 'John Abraham', 'email' => 'john@scholar.com', 'phone' => '9876543224', 'subject' => 'English'],
        ];

        foreach ($teachers as $teacherData) {
            $subjectName = $teacherData['subject'];
            unset($teacherData['subject']);
            
            $teacher = User::create([
                ...$teacherData,
                'password' => bcrypt('teacher123'),
                'role' => 'teacher',
            ]);

            // Assign subject
            $subject = Subject::where('name', $subjectName)->first();
            if ($subject) {
                $applicableClasses = $subject->applicable_classes;
                // Select random 4-6 classes for the teacher
                $numClasses = min(rand(4, 6), count($applicableClasses));
                $selectedClasses = array_slice($applicableClasses, 0, $numClasses);
                
                // Create class divisions
                $classDivisions = [];
                foreach ($selectedClasses as $class) {
                    $classDivisions[] = $class . '-A';
                    $classDivisions[] = $class . '-B';
                }
                
                TeacherSubject::create([
                    'teacher_id' => $teacher->id,
                    'subject_id' => $subject->id,
                    'classes' => array_slice($classDivisions, 0, 8),
                ]);
            }
        }

        $this->command->info('Created ' . count($teachers) . ' teachers');
    }
}
