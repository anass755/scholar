<?php

namespace Database\Seeders;

use App\Models\Attendance;
use Illuminate\Database\Seeder;

class RefreshAttendanceSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('Truncating attendance table...');
        Attendance::truncate();
        
        $this->command->info('Running AttendanceSeeder...');
        $this->call(AttendanceSeeder::class);
    }
}
