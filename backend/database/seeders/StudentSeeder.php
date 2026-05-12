<?php

namespace Database\Seeders;

use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $firstNames = ['Ajay', 'Vijay', 'Sanjay', 'Rahul', 'Rohit', 'Amit', 'Sumit', 'Ankit', 'Deepak', 'Rajesh',
            'Priya', 'Anjali', 'Pooja', 'Neha', 'Ritu', 'Sunita', 'Geeta', 'Rekha', 'Suman', 'Kavita',
            'Arun', 'Kiran', 'Manoj', 'Naveen', 'Pradeep', 'Ramesh', 'Suresh', 'Vikas', 'Yogesh', 'Harish',
            'Divya', 'Meera', 'Sneha', 'Swati', 'Tanya', 'Usha', 'Vidya', 'Kavya', 'Navya', 'Isha'];
        
        $lastNames = ['Kumar', 'Singh', 'Sharma', 'Gupta', 'Patel', 'Shah', 'Mehta', 'Joshi', 'Rao', 'Nair',
            'Menon', 'Pillai', 'Nambiar', 'Kurup', 'Warrier', 'Iyer', 'Iyengar', 'Chettiar', 'Mudaliar', 'Pillai'];
        
        $classes = SchoolClass::all();
        $totalStudents = 0;
        
        foreach ($classes as $class) {
            $numStudents = rand(25, 35);
            
            for ($i = 1; $i <= $numStudents; $i++) {
                $firstName = $firstNames[array_rand($firstNames)];
                $lastName = $lastNames[array_rand($lastNames)];
                $gender = rand(0, 1) ? 'male' : 'female';
                
                Student::create([
                    'name' => $firstName . ' ' . $lastName,
                    'roll_number' => str_pad($i, 3, '0', STR_PAD_LEFT),
                    'class_id' => $class->id,
                    'division' => $class->division,
                    'gender' => $gender,
                    'parent_contact' => '9' . rand(100000000, 999999999),
                ]);
                
                $totalStudents++;
            }
        }

        $this->command->info('Created ' . $totalStudents . ' students');
    }
}
