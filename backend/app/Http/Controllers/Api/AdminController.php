<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Notification;
use App\Models\NotificationSetting;
use App\Models\ParentNotification;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\SubstituteAssignment;
use App\Models\TeacherSubject;
use App\Models\Timetable;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $totalStudents = Student::count();
        $totalTeachers = User::where('role', 'teacher')->count();
        $totalClasses = SchoolClass::count();
        $todayAttendance = Attendance::where('date', now()->toDateString())->count();
        $pendingTimetables = Timetable::where('status', 'pending')->count();
        $todaySubstitutes = SubstituteAssignment::where('date', now()->toDateString())->count();

        return response()->json([
            'total_students' => $totalStudents,
            'total_teachers' => $totalTeachers,
            'total_classes' => $totalClasses,
            'today_attendance' => $todayAttendance,
            'pending_timetables' => $pendingTimetables,
            'today_substitutes' => $todaySubstitutes,
        ]);
    }

    // Teacher Management
    public function getTeachers(Request $request)
    {
        $teachers = User::where('role', 'teacher')
            ->with('teacherSubjects.subject')
            ->get();

        return response()->json($teachers);
    }

    public function createTeacher(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'phone' => 'required|string',
            'subjects' => 'required|array',
            'subjects.*.subject_id' => 'required|exists:subjects,id',
            'subjects.*.classes' => 'required|array',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $teacher = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'teacher',
            'phone' => $request->phone,
        ]);

        // Assign subjects
        foreach ($request->subjects as $subjectData) {
            TeacherSubject::create([
                'teacher_id' => $teacher->id,
                'subject_id' => $subjectData['subject_id'],
                'classes' => $subjectData['classes'],
            ]);
        }

        return response()->json([
            'teacher' => $teacher->load('teacherSubjects.subject'),
            'message' => 'Teacher created successfully'
        ], 201);
    }

    public function updateTeacher(Request $request, $id)
    {
        $teacher = User::where('id', $id)->where('role', 'teacher')->first();

        if (!$teacher) {
            return response()->json(['message' => 'Teacher not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|string|email|max:255|unique:users,email,' . $id,
            'phone' => 'sometimes|required|string',
            'photo' => 'sometimes|required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $teacher->update($request->only(['name', 'email', 'phone', 'photo']));

        if ($request->has('password')) {
            $teacher->update(['password' => bcrypt($request->password)]);
        }

        return response()->json([
            'teacher' => $teacher,
            'message' => 'Teacher updated successfully'
        ]);
    }

    public function deleteTeacher($id)
    {
        $teacher = User::where('id', $id)->where('role', 'teacher')->first();

        if (!$teacher) {
            return response()->json(['message' => 'Teacher not found'], 404);
        }

        $teacher->delete();

        return response()->json(['message' => 'Teacher deleted successfully']);
    }

    // Student Management
    public function getStudents(Request $request)
    {
        $query = Student::with('schoolClass');

        if ($request->has('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        if ($request->has('division')) {
            $query->where('division', $request->division);
        }

        if ($request->has('gender')) {
            $query->where('gender', $request->gender);
        }

        $students = $query->get();

        return response()->json($students);
    }

    public function createStudent(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'roll_number' => 'required|string',
            'class_id' => 'required|exists:classes,id',
            'division' => 'required|string',
            'gender' => 'required|in:male,female,other',
            'parent_contact' => 'required|string',
            'photo' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $student = Student::create($request->all());

        return response()->json([
            'student' => $student->load('schoolClass'),
            'message' => 'Student created successfully'
        ], 201);
    }

    public function updateStudent(Request $request, $id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json(['message' => 'Student not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'roll_number' => 'sometimes|required|string',
            'class_id' => 'sometimes|required|exists:classes,id',
            'division' => 'sometimes|required|string',
            'gender' => 'sometimes|required|in:male,female,other',
            'parent_contact' => 'sometimes|required|string',
            'photo' => 'sometimes|required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $student->update($request->all());

        return response()->json([
            'student' => $student->load('schoolClass'),
            'message' => 'Student updated successfully'
        ]);
    }

    public function deleteStudent($id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json(['message' => 'Student not found'], 404);
        }

        $student->delete();

        return response()->json(['message' => 'Student deleted successfully']);
    }

    // Class Management
    public function getClasses(Request $request)
    {
        $classes = SchoolClass::with('students')->get();

        return response()->json($classes);
    }

    public function createClass(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'division' => 'required|string',
            'capacity' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $class = SchoolClass::create($request->all());

        return response()->json([
            'class' => $class,
            'message' => 'Class created successfully'
        ], 201);
    }

    public function updateClass(Request $request, $id)
    {
        $class = SchoolClass::find($id);

        if (!$class) {
            return response()->json(['message' => 'Class not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string',
            'division' => 'sometimes|required|string',
            'capacity' => 'sometimes|required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $class->update($request->all());

        return response()->json([
            'class' => $class,
            'message' => 'Class updated successfully'
        ]);
    }

    public function deleteClass($id)
    {
        $class = SchoolClass::find($id);

        if (!$class) {
            return response()->json(['message' => 'Class not found'], 404);
        }

        $class->delete();

        return response()->json(['message' => 'Class deleted successfully']);
    }

    // Timetable Management
    public function getPendingTimetables(Request $request)
    {
        $timetables = Timetable::where('status', 'pending')
            ->with(['teacher', 'schoolClass', 'subject'])
            ->get()
            ->groupBy('teacher_id');

        return response()->json($timetables);
    }

    public function approveTimetable(Request $request, $id)
    {
        $timetable = Timetable::find($id);

        if (!$timetable) {
            return response()->json(['message' => 'Timetable not found'], 404);
        }

        // Approve all pending timetables for this teacher
        Timetable::where('teacher_id', $timetable->teacher_id)
            ->where('status', 'pending')
            ->update(['status' => 'approved']);

        // Notify teacher
        Notification::create([
            'user_id' => $timetable->teacher_id,
            'type' => 'timetable_approved',
            'title' => 'Timetable Approved',
            'message' => 'Your timetable has been approved by the admin.',
        ]);

        return response()->json(['message' => 'Timetable approved successfully']);
    }

    public function rejectTimetable(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'reason' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $timetable = Timetable::find($id);

        if (!$timetable) {
            return response()->json(['message' => 'Timetable not found'], 404);
        }

        // Reject all pending timetables for this teacher
        Timetable::where('teacher_id', $timetable->teacher_id)
            ->where('status', 'pending')
            ->update(['status' => 'rejected']);

        // Notify teacher
        Notification::create([
            'user_id' => $timetable->teacher_id,
            'type' => 'timetable_rejected',
            'title' => 'Timetable Rejected',
            'message' => 'Your timetable has been rejected. Reason: ' . $request->reason,
            'data' => ['reason' => $request->reason],
        ]);

        return response()->json(['message' => 'Timetable rejected successfully']);
    }

    // Attendance Monitoring
    public function getAttendance(Request $request)
    {
        $query = Attendance::with(['student', 'schoolClass', 'markedBy']);

        if ($request->has('date')) {
            $query->where('date', $request->date);
        } else {
            $query->where('date', now()->toDateString());
        }

        if ($request->has('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        if ($request->has('division')) {
            $query->where('division', $request->division);
        }

        if ($request->has('period')) {
            $query->where('period', $request->period);
        }

        $attendance = $query->get()->groupBy(['class_id', 'division', 'period']);

        return response()->json($attendance);
    }

    // Free Period Management
    public function getFreePeriods(Request $request)
    {
        $date = $request->query('date', now()->toDateString());
        $day = now()->parse($date)->format('l');

        // Get all teachers
        $teachers = User::where('role', 'teacher')->get();

        $freePeriods = [];

        foreach ($teachers as $teacher) {
            $scheduledPeriods = Timetable::where('teacher_id', $teacher->id)
                ->where('day', $day)
                ->where('status', 'approved')
                ->pluck('period')
                ->toArray();

            $teacherFreePeriods = array_diff(range(1, 7), $scheduledPeriods);

            if (!empty($teacherFreePeriods)) {
                $freePeriods[] = [
                    'teacher' => $teacher,
                    'free_periods' => array_values($teacherFreePeriods),
                ];
            }
        }

        return response()->json([
            'date' => $date,
            'day' => $day,
            'free_periods' => $freePeriods,
        ]);
    }

    // Substitute Management
    public function assignSubstitute(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'original_teacher_id' => 'required|exists:users,id',
            'substitute_teacher_id' => 'required|exists:users,id',
            'class_id' => 'required|exists:classes,id',
            'division' => 'required|string',
            'subject_id' => 'required|exists:subjects,id',
            'date' => 'required|date',
            'period' => 'required|integer|min:1|max:7',
            'reason' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $assignment = SubstituteAssignment::create($request->all());

        // Notify substitute teacher
        Notification::create([
            'user_id' => $request->substitute_teacher_id,
            'type' => 'substitute_assigned',
            'title' => 'Substitute Assignment',
            'message' => 'You have been assigned as a substitute teacher.',
            'data' => [
                'class_id' => $request->class_id,
                'division' => $request->division,
                'subject_id' => $request->subject_id,
                'date' => $request->date,
                'period' => $request->period,
            ],
        ]);

        return response()->json([
            'assignment' => $assignment->load(['originalTeacher', 'substituteTeacher', 'schoolClass', 'subject']),
            'message' => 'Substitute assigned successfully'
        ], 201);
    }

    // Subject Management
    public function getSubjects(Request $request)
    {
        $subjects = Subject::all();

        return response()->json($subjects);
    }

    public function createSubject(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:subjects',
            'applicable_classes' => 'required|array',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $subject = Subject::create($request->all());

        return response()->json([
            'subject' => $subject,
            'message' => 'Subject created successfully'
        ], 201);
    }

    public function updateSubject(Request $request, $id)
    {
        $subject = Subject::find($id);

        if (!$subject) {
            return response()->json(['message' => 'Subject not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'code' => 'sometimes|required|string|unique:subjects,code,' . $id,
            'applicable_classes' => 'sometimes|required|array',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $subject->update($request->all());

        return response()->json([
            'subject' => $subject,
            'message' => 'Subject updated successfully'
        ]);
    }

    public function deleteSubject($id)
    {
        $subject = Subject::find($id);

        if (!$subject) {
            return response()->json(['message' => 'Subject not found'], 404);
        }

        $subject->delete();

        return response()->json(['message' => 'Subject deleted successfully']);
    }

    // Parent Notification Management
    public function getParentNotifications(Request $request)
    {
        $query = ParentNotification::with('student');

        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        if ($request->has('date')) {
            $query->whereDate('sent_at', $request->date);
        }

        $notifications = $query->orderBy('sent_at', 'desc')->get();

        return response()->json($notifications);
    }

    public function getParentNotificationsByType(Request $request, $type)
    {
        $notifications = ParentNotification::where('type', $type)
            ->with('student')
            ->orderBy('sent_at', 'desc')
            ->get();

        return response()->json($notifications);
    }

    public function resendNotification($id)
    {
        $notification = ParentNotification::find($id);

        if (!$notification) {
            return response()->json(['message' => 'Notification not found'], 404);
        }

        // TODO: Resend notification via SMS/WhatsApp
        // This would integrate with Twilio or WhatsApp API

        $notification->update([
            'sent_at' => now(),
            'status' => 'sent',
        ]);

        return response()->json(['message' => 'Notification resent successfully']);
    }

    // Notification Settings
    public function getNotificationSettings(Request $request)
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

        return response()->json($settings);
    }

    public function updateNotificationSettings(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'notify_present' => 'sometimes|required|boolean',
            'notify_absent' => 'sometimes|required|boolean',
            'notify_late' => 'sometimes|required|boolean',
            'send_after_first_period' => 'sometimes|required|boolean',
            'notification_time' => 'sometimes|required|date_format:H:i',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $settings = NotificationSetting::first();

        if (!$settings) {
            $settings = NotificationSetting::create($request->all());
        } else {
            $settings->update($request->all());
        }

        return response()->json([
            'settings' => $settings,
            'message' => 'Notification settings updated successfully'
        ]);
    }
}
