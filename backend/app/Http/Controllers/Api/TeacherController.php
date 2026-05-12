<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Notification;
use App\Models\Student;
use App\Models\Timetable;
use App\Models\TeacherSubject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TeacherController extends Controller
{
    public function profile(Request $request)
    {
        $teacher = $request->user()->load('teacherSubjects.subject');
        return response()->json($teacher);
    }

    public function updateProfile(Request $request)
    {
        $teacher = $request->user();

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'phone' => 'sometimes|required|string',
            'photo' => 'sometimes|required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $teacher->update($request->only(['name', 'phone', 'photo']));

        return response()->json([
            'teacher' => $teacher,
            'message' => 'Profile updated successfully'
        ]);
    }

    public function myClasses(Request $request)
    {
        $teacher = $request->user();
        $teacherSubjects = TeacherSubject::where('teacher_id', $teacher->id)
            ->with('subject')
            ->get();

        return response()->json($teacherSubjects);
    }

    public function myTimetable(Request $request)
    {
        $teacher = $request->user();
        $timetables = Timetable::where('teacher_id', $teacher->id)
            ->with(['schoolClass', 'subject'])
            ->where('status', 'approved')
            ->get()
            ->groupBy('day');

        return response()->json($timetables);
    }

    public function createTimetable(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'timetable' => 'required|array',
            'timetable.*.class_id' => 'required|exists:classes,id',
            'timetable.*.division' => 'required|string',
            'timetable.*.subject_id' => 'required|exists:subjects,id',
            'timetable.*.day' => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday',
            'timetable.*.period' => 'required|integer|min:1|max:7',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $teacher = $request->user();

        // Delete existing pending timetables
        Timetable::where('teacher_id', $teacher->id)
            ->where('status', 'pending')
            ->delete();

        // Create new timetable entries
        foreach ($request->timetable as $entry) {
            Timetable::create([
                'teacher_id' => $teacher->id,
                'class_id' => $entry['class_id'],
                'division' => $entry['division'],
                'subject_id' => $entry['subject_id'],
                'day' => $entry['day'],
                'period' => $entry['period'],
                'status' => 'pending',
            ]);
        }

        return response()->json([
            'message' => 'Timetable submitted for approval'
        ]);
    }

    public function getStudents(Request $request, $class, $division)
    {
        $students = Student::where('class_id', $class)
            ->where('division', $division)
            ->orderBy('roll_number')
            ->get();

        return response()->json($students);
    }

    public function markAttendance(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'class_id' => 'required|exists:classes,id',
            'division' => 'required|string',
            'date' => 'required|date',
            'period' => 'required|integer|min:1|max:7',
            'attendance' => 'required|array',
            'attendance.*.student_id' => 'required|exists:students,id',
            'attendance.*.status' => 'required|in:present,absent,late',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $teacher = $request->user();

        foreach ($request->attendance as $attendanceData) {
            Attendance::updateOrCreate(
                [
                    'student_id' => $attendanceData['student_id'],
                    'class_id' => $request->class_id,
                    'division' => $request->division,
                    'date' => $request->date,
                    'period' => $request->period,
                ],
                [
                    'status' => $attendanceData['status'],
                    'marked_by' => $teacher->id,
                    'marked_at' => now(),
                ]
            );
        }

        // TODO: Queue parent notifications based on settings

        return response()->json([
            'message' => 'Attendance marked successfully'
        ]);
    }

    public function getAttendance(Request $request, $date)
    {
        $teacher = $request->user();
        $attendance = Attendance::where('marked_by', $teacher->id)
            ->where('date', $date)
            ->with(['student', 'schoolClass'])
            ->get()
            ->groupBy(['class_id', 'division', 'period']);

        return response()->json($attendance);
    }

    public function getNotifications(Request $request)
    {
        $user = $request->user();
        $notifications = Notification::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($notifications);
    }

    public function markNotificationRead(Request $request, $id)
    {
        $notification = Notification::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$notification) {
            return response()->json(['message' => 'Notification not found'], 404);
        }

        $notification->update(['read_at' => now()]);

        return response()->json([
            'message' => 'Notification marked as read'
        ]);
    }

    public function getFreePeriods(Request $request)
    {
        $teacher = $request->user();
        $date = $request->query('date', now()->toDateString());

        // Get teacher's approved timetable for the day
        $day = now()->parse($date)->format('l');
        $scheduledPeriods = Timetable::where('teacher_id', $teacher->id)
            ->where('day', $day)
            ->where('status', 'approved')
            ->pluck('period')
            ->toArray();

        // Free periods are 1-7 minus scheduled periods
        $freePeriods = array_diff(range(1, 7), $scheduledPeriods);

        return response()->json([
            'date' => $date,
            'day' => $day,
            'free_periods' => array_values($freePeriods),
        ]);
    }

    public function requestSubstitute(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'class_id' => 'required|exists:classes,id',
            'division' => 'required|string',
            'subject_id' => 'required|exists:subjects,id',
            'date' => 'required|date',
            'period' => 'required|integer|min:1|max:7',
            'reason' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $teacher = $request->user();

        // TODO: Create substitute assignment request
        // This would typically notify admin to assign a substitute

        return response()->json([
            'message' => 'Substitute request submitted'
        ]);
    }
}
