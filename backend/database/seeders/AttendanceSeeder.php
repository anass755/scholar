<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Student;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class AttendanceSeeder extends Seeder
{
    public function run()
    {
        // Get all classes
        $classes = SchoolClass::all();
        $teacher = User::where('role', 'teacher')->first();
        
        if ($classes->isEmpty()) {
            $this->command->warn('No classes found. Please run ClassSeeder first.');
            return;
        }

        if (!$teacher) {
            $this->command->warn('No teacher found. Please run TeacherSeeder first.');
            return;
        }

        $this->command->info('Creating attendance records for the last 7 days...');

        // Generate attendance for the last 7 days
        for ($day = 0; $day < 7; $day++) {
            $date = Carbon::now()->subDays($day)->toDateString();
            
            foreach ($classes as $class) {
                // Get all students in this class
                $students = Student::where('class_id', $class->id)
                    ->where('division', $class->division)
                    ->get();

                if ($students->isEmpty()) {
                    continue;
                }

                // Use period 1 for all classes (can be changed to random)
                $period = 1;

                foreach ($students as $student) {
                    // Random status: 70% present, 15% absent, 15% late
                    $rand = mt_rand(1, 100);
                    
                    if ($rand <= 70) {
                        $status = 'present';
                    } elseif ($rand <= 85) {
                        $status = 'absent';
                    } else {
                        $status = 'late';
                    }

                    Attendance::firstOrCreate(
                        [
                            'student_id' => $student->id,
                            'class_id' => $class->id,
                            'division' => $class->division,
                            'date' => $date,
                            'period' => $period,
                        ],
                        [
                            'status' => $status,
                            'marked_by' => $teacher->id,
                            'marked_at' => Carbon::now(),
                            'created_at' => Carbon::now(),
                            'updated_at' => Carbon::now(),
                        ]
                    );
                }
            }
        }

        $this->command->info('Attendance records created successfully!');
        $this->command->info('Total records: ' . Attendance::count());
    }
}
