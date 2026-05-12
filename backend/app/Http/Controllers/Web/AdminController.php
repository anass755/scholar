<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\ClassTeacher;
use App\Models\Notification;
use App\Models\NotificationSetting;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\SubstituteAssignment;
use App\Models\TeacherSubject;
use App\Models\Timetable;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalStudents = Student::count();
        $totalTeachers = User::where('role', 'teacher')->count();
        $totalClasses = SchoolClass::count();
        $todayAttendance = Attendance::where('date', now()->toDateString())->count();
        $pendingTimetables = Timetable::where('status', 'pending')->count();
        $todaySubstitutes = SubstituteAssignment::where('date', now()->toDateString())->count();

        return view('admin.dashboard', compact(
            'totalStudents',
            'totalTeachers',
            'totalClasses',
            'todayAttendance',
            'pendingTimetables',
            'todaySubstitutes'
        ));
    }

    public function teachers()
    {
        $teachers = User::where('role', 'teacher')->with('teacherSubjects.subject')->paginate(10);
        $subjects = Subject::all();
        $classes = SchoolClass::all();
        return view('admin.teachers', compact('teachers', 'subjects', 'classes'));
    }

    public function students()
    {
        $students = Student::with('schoolClass')->paginate(10);
        $classes = SchoolClass::all();
        return view('admin.students', compact('students', 'classes'));
    }

    public function classes()
    {
        $classes = SchoolClass::with('students')->paginate(10);
        return view('admin.classes', compact('classes'));
    }

    public function classTeachers()
    {
        $classTeachers = ClassTeacher::with(['schoolClass', 'teacher'])
            ->orderBy('academic_year', 'desc')
            ->get();
        $classes = SchoolClass::all();
        $teachers = User::where('role', 'teacher')->get();
        return view('admin.class-teachers', compact('classTeachers', 'classes', 'teachers'));
    }

    public function timetables()
    {
        $pendingTimetables = Timetable::where('status', 'pending')
            ->with(['teacher', 'schoolClass', 'subject'])
            ->get()
            ->groupBy('teacher_id');
        return view('admin.timetables', compact('pendingTimetables'));
    }

    public function attendance()
    {
        $date = request('date', now()->toDateString());
        $attendance = Attendance::where('date', $date)
            ->with(['student', 'schoolClass', 'markedBy'])
            ->get()
            ->groupBy(['class_id', 'division', 'period']);
        $classes = SchoolClass::all();
        return view('admin.attendance', compact('attendance', 'date', 'classes'));
    }

    public function attendanceReports()
    {
        $date = request('date', now()->toDateString());
        $classId = request('class_id');
        $period = request('period');
        $fromDate = request('from_date');
        $toDate = request('to_date');
        $studentName = request('student_name');

        $query = Attendance::with(['student', 'schoolClass', 'markedBy']);

        // Date range filter
        if ($fromDate && $toDate) {
            $query->whereBetween('date', [$fromDate, $toDate]);
        } elseif ($date) {
            $query->where('date', $date);
        }

        if ($classId) {
            $query->where('class_id', $classId);
        }

        if ($period) {
            $query->where('period', $period);
        }

        if ($studentName) {
            $query->whereHas('student', function ($q) use ($studentName) {
                $q->where('name', 'LIKE', "%{$studentName}%");
            });
        }

        $attendanceRecords = $query->get();
        $classes = SchoolClass::all();

        // Calculate statistics
        $stats = [
            'total' => $attendanceRecords->count(),
            'present' => $attendanceRecords->where('status', 'present')->count(),
            'absent' => $attendanceRecords->where('status', 'absent')->count(),
            'late' => $attendanceRecords->where('status', 'late')->count(),
        ];

        // Group by class for display
        $attendanceByClass = $attendanceRecords->groupBy(['class_id', 'division']);

        // Student-wise attendance for date range
        $studentAttendance = [];
        if ($fromDate && $toDate) {
            $studentAttendance = $attendanceRecords->groupBy('student_id')->map(function ($records) {
                return [
                    'student' => $records->first()->student,
                    'class' => $records->first()->schoolClass,
                    'total_days' => $records->count(),
                    'present' => $records->where('status', 'present')->count(),
                    'absent' => $records->where('status', 'absent')->count(),
                    'late' => $records->where('status', 'late')->count(),
                    'attendance_percentage' => $records->count() > 0 
                        ? round(($records->where('status', 'present')->count() / $records->count()) * 100, 1) 
                        : 0,
                ];
            });
        }

        return view('admin.attendance-reports', compact(
            'attendanceRecords',
            'attendanceByClass',
            'classes',
            'date',
            'classId',
            'period',
            'stats',
            'fromDate',
            'toDate',
            'studentAttendance',
            'studentName'
        ));
    }

    public function notifications()
    {
        $notifications = Notification::with('user')
            ->orderBy('created_at', 'desc')
            ->get();
        return view('admin.notifications', compact('notifications'));
    }

    public function settings()
    {
        $settings = NotificationSetting::first();
        if (!$settings) {
            $settings = NotificationSetting::create([
                'notify_present' => false,
                'notify_absent' => true,
                'notify_late' => true,
                'send_after_first_period' => true,
            ]);
        }
        return view('admin.settings', compact('settings'));
    }

    public function storeTeacher(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'phone' => 'required|string',
            'subject' => 'required|string',
            'classes' => 'required|array',
        ]);

        $teacher = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'teacher',
            'phone' => $request->phone,
        ]);

        // Find or create subject
        $subject = Subject::firstOrCreate(
            ['name' => $request->subject],
            ['code' => strtoupper(substr($request->subject, 0, 3)) . rand(100, 999), 'applicable_classes' => $request->classes]
        );

        // Assign subject to teacher
        TeacherSubject::create([
            'teacher_id' => $teacher->id,
            'subject_id' => $subject->id,
            'classes' => $request->classes,
        ]);

        return redirect()->route('admin.teachers')->with('success', 'Teacher added successfully with subject assignment');
    }

    public function editTeacher($id)
    {
        $teacher = User::where('role', 'teacher')->with('teacherSubjects.subject')->findOrFail($id);
        $subjects = Subject::all();
        $classes = SchoolClass::all();
        return view('admin.teachers_edit', compact('teacher', 'subjects', 'classes'));
    }

    public function updateTeacher(Request $request, $id)
    {
        try {
            $teacher = User::where('role', 'teacher')->findOrFail($id);
            
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users,email,' . $id,
                'phone' => 'required|string',
                'subject' => 'required|string',
                'classes' => 'required|array',
            ]);

            $teacher->update([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
            ]);

            if ($request->filled('password')) {
                $teacher->update(['password' => bcrypt($request->password)]);
            }

            // Find or create subject
            $subject = Subject::firstOrCreate(
                ['name' => $request->subject],
                ['code' => strtoupper(substr($request->subject, 0, 3)) . rand(100, 999), 'applicable_classes' => $request->classes]
            );

            // Update teacher subject assignment
            TeacherSubject::where('teacher_id', $teacher->id)->delete();
            TeacherSubject::create([
                'teacher_id' => $teacher->id,
                'subject_id' => $subject->id,
                'classes' => $request->classes,
            ]);

            return redirect()->route('admin.teachers')->with('success', 'Teacher updated successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error updating teacher: ' . $e->getMessage())->withInput();
        }
    }

    public function destroyTeacher($id)
    {
        $teacher = User::where('role', 'teacher')->findOrFail($id);
        
        // Delete teacher subject assignments
        TeacherSubject::where('teacher_id', $teacher->id)->delete();
        
        // Delete teacher
        $teacher->delete();

        return redirect()->route('admin.teachers')->with('success', 'Teacher deleted successfully');
    }

    public function storeStudent(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'roll_number' => 'required|string',
            'class_id' => 'required|exists:classes,id',
            'division' => 'required|string',
            'gender' => 'required|in:male,female,other',
            'parent_contact' => 'required|string',
        ]);

        Student::create($request->all());

        return redirect()->route('admin.students')->with('success', 'Student added successfully');
    }

    public function storeClass(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'division' => 'required|string',
            'capacity' => 'required|integer',
        ]);

        SchoolClass::create($request->all());

        return redirect()->route('admin.classes')->with('success', 'Class added successfully');
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'notify_present' => 'sometimes|boolean',
            'notify_absent' => 'sometimes|boolean',
            'notify_late' => 'sometimes|boolean',
            'send_after_first_period' => 'sometimes|boolean',
        ]);

        $settings = NotificationSetting::first();
        if (!$settings) {
            $settings = NotificationSetting::create($request->all());
        } else {
            $settings->update($request->all());
        }

        return redirect()->route('admin.settings')->with('success', 'Settings updated successfully');
    }

    public function editStudent($id)
    {
        $student = Student::with('schoolClass')->findOrFail($id);
        $classes = SchoolClass::all();
        return view('admin.students_edit', compact('student', 'classes'));
    }

    public function updateStudent(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'roll_number' => 'required|string',
            'class_id' => 'required|exists:classes,id',
            'division' => 'required|string',
            'gender' => 'required|in:male,female,other',
            'parent_contact' => 'required|string',
        ]);

        $student->update($request->all());

        return redirect()->route('admin.students')->with('success', 'Student updated successfully');
    }

    public function destroyStudent($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect()->route('admin.students')->with('success', 'Student deleted successfully');
    }

    public function studentAttendance($id)
    {
        $fromDate = request('from_date');
        $toDate = request('to_date');
        
        $student = Student::findOrFail($id);
        
        $query = Attendance::where('student_id', $id)
            ->with(['schoolClass', 'markedBy']);
        
        if ($fromDate && $toDate) {
            $query->whereBetween('date', [$fromDate, $toDate]);
        }
        
        $attendanceRecords = $query->get();
        
        $totalDays = $attendanceRecords->count();
        $present = $attendanceRecords->where('status', 'present')->count();
        $absent = $attendanceRecords->where('status', 'absent')->count();
        $late = $attendanceRecords->where('status', 'late')->count();
        
        return response()->json([
            'total_days' => $totalDays,
            'present' => $present,
            'absent' => $absent,
            'late' => $late,
            'records' => $attendanceRecords->map(function ($record) {
                return [
                    'date' => $record->date,
                    'status' => $record->status,
                    'marked_by' => $record->markedBy ? $record->markedBy->name : null,
                ];
            }),
        ]);
    }

    // Class edit, update, delete
    public function editClass($id)
    {
        $class = SchoolClass::with('students')->findOrFail($id);
        return view('admin.classes_edit', compact('class'));
    }

    public function updateClass(Request $request, $id)
    {
        $class = SchoolClass::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string',
            'division' => 'required|string',
            'capacity' => 'required|integer',
        ]);

        $class->update($request->all());

        return redirect()->route('admin.classes')->with('success', 'Class updated successfully');
    }

    public function destroyClass($id)
    {
        $class = SchoolClass::findOrFail($id);
        
        // Check if class has students
        if ($class->students()->count() > 0) {
            return redirect()->route('admin.classes')->with('error', 'Cannot delete class with students. Please move students first.');
        }
        
        $class->delete();

        return redirect()->route('admin.classes')->with('success', 'Class deleted successfully');
    }

    public function storeClassTeacher(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'division' => 'required|string',
            'teacher_id' => 'required|exists:users,id',
            'academic_year' => 'required|string',
        ]);

        $assignment = ClassTeacher::updateOrCreate(
            [
                'class_id' => $request->class_id,
                'division' => $request->division,
                'academic_year' => $request->academic_year,
            ],
            [
                'teacher_id' => $request->teacher_id,
            ]
        );

        if ($assignment->wasRecentlyCreated) {
            return redirect()->route('admin.class-teachers')->with('success', 'Class teacher assigned successfully');
        } else {
            return redirect()->route('admin.class-teachers')->with('success', 'Class teacher updated successfully');
        }
    }

    public function destroyClassTeacher($id)
    {
        $classTeacher = ClassTeacher::findOrFail($id);
        $classTeacher->delete();

        return redirect()->route('admin.class-teachers')->with('success', 'Class teacher removed successfully');
    }
}
