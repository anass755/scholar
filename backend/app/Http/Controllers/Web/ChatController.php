<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\TeacherSubject;
use App\Models\Timetable;
use App\Models\User;
use App\Services\SmartAI;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatController extends Controller
{
    private $conversationHistory = [];

    public function index()
    {
        return view('admin.chat');
    }

    public function query(Request $request)
    {
        $question = trim($request->input('question'));
        $questionLower = strtolower($question);
        
        // First, try to answer from database if it's school-related
        $dbResponse = $this->processQuery($questionLower);
        
        // If we got a database answer (not the default help message), return it
        if ($dbResponse['type'] !== 'help') {
            return response()->json([
                'question' => $question,
                'answer' => $dbResponse['answer'],
                'type' => $dbResponse['type'],
                'source' => 'database',
                'data' => $dbResponse['data'] ?? null
            ]);
        }
        
        // Otherwise, use OpenAI for general conversation
        $aiResponse = $this->getOpenAIResponse($question);
        
        return response()->json([
            'question' => $question,
            'answer' => $aiResponse,
            'type' => 'ai',
            'source' => 'openai'
        ]);
    }

    private function getOpenAIResponse($question)
    {
        $apiKey = env('OPENAI_API_KEY');
        
        // If no API key, use SmartAI
        if (!$apiKey || $apiKey === 'your-openai-api-key-here') {
            return (new SmartAI($question))->getResponse();
        }
        
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])->timeout(30)->post('https://api.openai.com/v1/chat/completions', [
                'model' => env('OPENAI_MODEL', 'gpt-3.5-turbo'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are a helpful AI assistant for a School Management System called "Scholar". You can answer ANY question the user asks - general knowledge, coding, math, advice, jokes, creative writing, analysis, explanations, or just casual conversation. You are friendly, professional, and knowledgeable. If asked about school data (students, teachers, classes, attendance), mention that those queries are answered from the live database with real-time data.'
                    ],
                    [
                        'role' => 'user',
                        'content' => $question
                    ]
                ],
                'max_tokens' => 1500,
                'temperature' => 0.8,
            ]);
            
            if ($response->successful()) {
                $data = $response->json();
                return $data['choices'][0]['message']['content'] ?? 'I apologize, but I could not generate a response.';
            }
            
            // On error, fall back to SmartAI
            Log::error('OpenAI API error, falling back to SmartAI: ' . $response->body());
            return (new SmartAI($question))->getResponse();
            
        } catch (\Exception $e) {
            Log::error('OpenAI API exception, falling back to SmartAI: ' . $e->getMessage());
            return (new SmartAI($question))->getResponse();
        }
    }

    private function processQuery($question)
    {
        // Remove common words and normalize
        $question = preg_replace('/\b(how many|what|who|show|list|tell me|give me|find|get|the|is|are|there|me|in|on|for|of|with)\b/', ' ', $question);
        $question = trim(preg_replace('/\s+/', ' ', $question));

        // Pattern matching for different query types
        
        // 1. Student count queries
        if (preg_match('/students?.*class\s*(\d+)/', $question, $matches) || 
            preg_match('/class\s*(\d+).*students?/', $question, $matches) ||
            preg_match('/(\d+).*students?/', $question, $matches)) {
            return $this->getStudentCountByClass($matches[1]);
        }

        // 2. Division/section queries
        if (preg_match('/divisions?.*class\s*(\d+)/', $question, $matches) ||
            preg_match('/sections?.*class\s*(\d+)/', $question, $matches) ||
            preg_match('/class\s*(\d+).*divisions?/', $question, $matches)) {
            return $this->getDivisionsByClass($matches[1]);
        }

        // 3. Students in specific class-division
        if (preg_match('/students.*?(\d+)[\s-]([a-z])/', $question, $matches) ||
            preg_match('/(\d+)[\s-]([a-z]).*students/', $question, $matches)) {
            return $this->getStudentsByClassDivision($matches[1], strtoupper($matches[2]));
        }

        // 4. Teacher count
        if (preg_match('/teachers?.*count|count.*teachers?|how many teachers/', $question)) {
            return $this->getTeacherCount();
        }

        // 5. List all teachers
        if (preg_match('/all teachers|list teachers|show teachers/', $question)) {
            return $this->getAllTeachers();
        }

        // 6. Teachers by subject
        if (preg_match('/teaches?\s*(\w+)|(\w+).*teacher/', $question, $matches)) {
            $subject = $matches[1] ?? $matches[2];
            return $this->getTeachersBySubject($subject);
        }

        // 7. Subject count
        if (preg_match('/subjects?.*count|count.*subjects?|how many subjects/', $question)) {
            return $this->getSubjectCount();
        }

        // 8. List all subjects
        if (preg_match('/all subjects|list subjects|show subjects/', $question)) {
            return $this->getAllSubjects();
        }

        // 9. Class count
        if (preg_match('/classes?.*count|count.*classes?|how many classes/', $question)) {
            return $this->getClassCount();
        }

        // 10. List all classes
        if (preg_match('/all classes|list classes|show classes/', $question)) {
            return $this->getAllClasses();
        }

        // 11. Today's attendance
        if (preg_match('/today.*attendance|attendance.*today/', $question)) {
            return $this->getTodayAttendance();
        }

        // 12. Student count by gender
        if (preg_match('/male students|boys/', $question)) {
            return $this->getStudentCountByGender('male');
        }
        if (preg_match('/female students|girls/', $question)) {
            return $this->getStudentCountByGender('female');
        }

        // 13. Pending timetables
        if (preg_match('/pending.*timetables?|timetables?.*pending/', $question)) {
            return $this->getPendingTimetables();
        }

        // 14. Total student count
        if (preg_match('/total students|all students count/', $question)) {
            return $this->getTotalStudentCount();
        }

        // 15. Search student by name
        if (preg_match('/student.*name\s*(\w+)|find student\s*(\w+)/', $question, $matches)) {
            $name = $matches[1] ?? $matches[2];
            return $this->searchStudentByName($name);
        }

        // 16. Search teacher by name
        if (preg_match('/teacher.*name\s*(\w+)|find teacher\s*(\w+)/', $question, $matches)) {
            $name = $matches[1] ?? $matches[2];
            return $this->searchTeacherByName($name);
        }

        // Default response
        return [
            'answer' => "I'm sorry, I didn't understand your question. You can ask me things like:\n\n• 'How many students in class 10?'\n• 'Show all teachers'\n• 'Who teaches Mathematics?'\n• 'How many divisions in class 10?'\n• 'List all subjects'\n• 'Students in 10-A'\n• 'Today's attendance'",
            'type' => 'help'
        ];
    }

    private function getStudentCountByClass($class)
    {
        $count = Student::whereHas('schoolClass', function($q) use ($class) {
            $q->where('name', $class);
        })->count();

        return [
            'answer' => "There are **{$count} students** in Class {$class}.",
            'type' => 'count',
            'data' => ['count' => $count, 'class' => $class]
        ];
    }

    private function getStudentsByClassDivision($class, $division)
    {
        $students = Student::whereHas('schoolClass', function($q) use ($class) {
            $q->where('name', $class);
        })->where('division', $division)->get();

        $count = $students->count();
        $studentList = $students->take(10)->pluck('name')->join(', ');
        
        $response = "There are **{$count} students** in Class {$class}-{$division}.";
        if ($count > 0) {
            $response .= "\n\nSome students include: {$studentList}";
            if ($count > 10) {
                $response .= " and " . ($count - 10) . " more...";
            }
        }

        return [
            'answer' => $response,
            'type' => 'list',
            'data' => ['count' => $count, 'class' => $class, 'division' => $division, 'students' => $students]
        ];
    }

    private function getDivisionsByClass($class)
    {
        $divisions = SchoolClass::where('name', $class)->pluck('division')->unique()->sort()->values();
        $count = $divisions->count();
        
        $divisionList = $divisions->map(function($d) { return $class . '-' . $d; })->join(', ');

        return [
            'answer' => "Class {$class} has **{$count} divisions**: {$divisionList}",
            'type' => 'list',
            'data' => ['class' => $class, 'divisions' => $divisions, 'count' => $count]
        ];
    }

    private function getTeacherCount()
    {
        $count = User::where('role', 'teacher')->count();
        return [
            'answer' => "There are **{$count} teachers** in the system.",
            'type' => 'count',
            'data' => ['count' => $count]
        ];
    }

    private function getAllTeachers()
    {
        $teachers = User::where('role', 'teacher')->with('teacherSubjects.subject')->get();
        $count = $teachers->count();
        
        $teacherList = $teachers->map(function($t) {
            $subjects = $t->teacherSubjects->pluck('subject.name')->unique()->filter()->join(', ');
            return "• {$t->name}" . ($subjects ? " ({$subjects})" : '');
        })->join("\n");

        return [
            'answer' => "**All {$count} Teachers:**\n\n{$teacherList}",
            'type' => 'list',
            'data' => ['teachers' => $teachers, 'count' => $count]
        ];
    }

    private function getTeachersBySubject($subject)
    {
        $subject = ucfirst(strtolower($subject));
        $subjectModel = Subject::where('name', 'like', '%' . $subject . '%')->first();
        
        if (!$subjectModel) {
            return [
                'answer' => "I couldn't find any subject matching '{$subject}'.",
                'type' => 'error'
            ];
        }

        $teachers = TeacherSubject::where('subject_id', $subjectModel->id)
            ->with('teacher')
            ->get()
            ->pluck('teacher.name')
            ->unique()
            ->filter();

        $count = $teachers->count();
        
        if ($count === 0) {
            return [
                'answer' => "No teachers found teaching {$subjectModel->name}.",
                'type' => 'info'
            ];
        }

        $teacherList = $teachers->join(', ');

        return [
            'answer' => "**{$count} teacher(s)** teach {$subjectModel->name}:\n\n{$teacherList}",
            'type' => 'list',
            'data' => ['subject' => $subjectModel->name, 'teachers' => $teachers, 'count' => $count]
        ];
    }

    private function getSubjectCount()
    {
        $count = Subject::count();
        return [
            'answer' => "There are **{$count} subjects** in the system.",
            'type' => 'count',
            'data' => ['count' => $count]
        ];
    }

    private function getAllSubjects()
    {
        $subjects = Subject::all();
        $count = $subjects->count();
        
        $subjectList = $subjects->map(function($s) {
            return "• {$s->name}";
        })->join("\n");

        return [
            'answer' => "**All {$count} Subjects:**\n\n{$subjectList}",
            'type' => 'list',
            'data' => ['subjects' => $subjects, 'count' => $count]
        ];
    }

    private function getClassCount()
    {
        $count = SchoolClass::count();
        return [
            'answer' => "There are **{$count} class divisions** in the system.",
            'type' => 'count',
            'data' => ['count' => $count]
        ];
    }

    private function getAllClasses()
    {
        $classes = SchoolClass::withCount('students')->orderBy('name')->orderBy('division')->get();
        $count = $classes->count();
        
        $classList = $classes->map(function($c) {
            return "• {$c->name}-{$c->division} ({$c->students_count} students)";
        })->join("\n");

        return [
            'answer' => "**All {$count} Classes:**\n\n{$classList}",
            'type' => 'list',
            'data' => ['classes' => $classes, 'count' => $count]
        ];
    }

    private function getTodayAttendance()
    {
        $today = Carbon::today();
        $present = Attendance::where('date', $today)->where('status', 'present')->count();
        $absent = Attendance::where('date', $today)->where('status', 'absent')->count();
        $late = Attendance::where('date', $today)->where('status', 'late')->count();
        $total = $present + $absent + $late;

        if ($total === 0) {
            return [
                'answer' => "No attendance has been recorded for today ({$today->format('M d, Y')}).",
                'type' => 'info'
            ];
        }

        return [
            'answer' => "**Today's Attendance ({$today->format('M d, Y')}):**\n\n✅ Present: {$present}\n❌ Absent: {$absent}\n⏰ Late: {$late}\n📊 Total: {$total}",
            'type' => 'stats',
            'data' => ['present' => $present, 'absent' => $absent, 'late' => $late, 'total' => $total]
        ];
    }

    private function getStudentCountByGender($gender)
    {
        $count = Student::where('gender', $gender)->count();
        $genderLabel = $gender === 'male' ? 'boys' : 'girls';
        
        return [
            'answer' => "There are **{$count} {$genderLabel}** in the school.",
            'type' => 'count',
            'data' => ['count' => $count, 'gender' => $gender]
        ];
    }

    private function getPendingTimetables()
    {
        $count = Timetable::where('status', 'pending')->count();
        
        if ($count === 0) {
            return [
                'answer' => "There are no pending timetables. All timetables have been approved!",
                'type' => 'info'
            ];
        }

        return [
            'answer' => "There are **{$count} pending timetables** awaiting approval.",
            'type' => 'count',
            'data' => ['count' => $count]
        ];
    }

    private function getTotalStudentCount()
    {
        $count = Student::count();
        return [
            'answer' => "There are **{$count} students** in total across all classes.",
            'type' => 'count',
            'data' => ['count' => $count]
        ];
    }

    private function searchStudentByName($name)
    {
        $students = Student::where('name', 'like', '%' . $name . '%')->with('schoolClass')->get();
        $count = $students->count();

        if ($count === 0) {
            return [
                'answer' => "No students found with name matching '{$name}'.",
                'type' => 'error'
            ];
        }

        $studentList = $students->map(function($s) {
            return "• {$s->name} (Class {$s->schoolClass->name}-{$s->division}, Roll: {$s->roll_number})";
        })->join("\n");

        return [
            'answer' => "**Found {$count} student(s):**\n\n{$studentList}",
            'type' => 'list',
            'data' => ['students' => $students, 'count' => $count]
        ];
    }

    private function searchTeacherByName($name)
    {
        $teachers = User::where('role', 'teacher')
            ->where('name', 'like', '%' . $name . '%')
            ->with('teacherSubjects.subject')
            ->get();
        $count = $teachers->count();

        if ($count === 0) {
            return [
                'answer' => "No teachers found with name matching '{$name}'.",
                'type' => 'error'
            ];
        }

        $teacherList = $teachers->map(function($t) {
            $subjects = $t->teacherSubjects->pluck('subject.name')->unique()->filter()->join(', ');
            return "• {$t->name}" . ($subjects ? " ({$subjects})" : '');
        })->join("\n");

        return [
            'answer' => "**Found {$count} teacher(s):**\n\n{$teacherList}",
            'type' => 'list',
            'data' => ['teachers' => $teachers, 'count' => $count]
        ];
    }
}
