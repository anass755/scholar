@extends('layouts.app')

@section('content')
@php $title = 'Students' @endphp

<div class="bg-white rounded-2xl shadow-sm p-8 border border-gray-100">
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-xl font-bold text-gray-800">All Students</h3>
        <button onclick="openModal('studentModal')" class="bg-gradient-to-r from-success-500 to-success-600 text-white px-6 py-3 rounded-xl hover:from-success-600 hover:to-success-700 transition-all duration-300 shadow-md hover:shadow-lg flex items-center gap-2">
            <i class="fas fa-plus"></i>
            Add Student
        </button>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Name</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Roll No</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Class</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Division</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Parent Contact</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @forelse($students as $student)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-gradient-to-br from-success-400 to-success-600 rounded-xl flex items-center justify-center mr-4 shadow-md">
                                    <span class="text-white font-bold">{{ substr($student->name, 0, 1) }}</span>
                                </div>
                                <div class="text-sm font-semibold text-gray-900">{{ $student->name }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $student->roll_number }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $student->schoolClass->name ?? '-' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $student->division }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $student->parent_contact }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <button onclick="showStudentAttendance({{ $student->id }}, '{{ $student->name }}')" class="text-primary-600 hover:text-primary-800 mr-4 transition-colors" title="View Attendance">
                                <i class="fas fa-calendar-check"></i>
                            </button>
                            <a href="{{ route('admin.students.edit', $student->id) }}" class="text-success-600 hover:text-success-800 mr-4 transition-colors"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('admin.students.destroy', $student->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this student?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-accent-500 hover:text-accent-700 transition-colors"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                            <div class="flex flex-col items-center">
                                <i class="fas fa-user-graduate text-4xl text-gray-300 mb-3"></i>
                                <p class="text-lg font-medium">No students found</p>
                                <p class="text-sm">Click "Add Student" to get started</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <div class="mt-6">
        {{ $students->links() }}
    </div>
</div>

<!-- Add Student Modal -->
<div id="studentModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl mx-4 max-h-[90vh] overflow-y-auto">
        <div class="p-6 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <h3 class="text-xl font-bold text-gray-800">Add New Student</h3>
                <button onclick="closeModal('studentModal')" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>
        <form action="{{ route('admin.students') }}" method="POST" class="p-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Name</label>
                    <input type="text" name="name" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-success-500 focus:border-transparent outline-none" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Roll Number</label>
                    <input type="text" name="roll_number" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-success-500 focus:border-transparent outline-none" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Class</label>
                    <select name="class_id" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-success-500 focus:border-transparent outline-none" required>
                        <option value="">Select Class</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}">{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Division</label>
                    <input type="text" name="division" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-success-500 focus:border-transparent outline-none" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Gender</label>
                    <select name="gender" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-success-500 focus:border-transparent outline-none" required>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Parent Contact</label>
                    <input type="text" name="parent_contact" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-success-500 focus:border-transparent outline-none" required>
                </div>
            </div>
            <div class="flex justify-end gap-3 pt-4">
                <button type="button" onclick="closeModal('studentModal')" class="px-6 py-3 border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors">Cancel</button>
                <button type="submit" class="px-6 py-3 bg-gradient-to-r from-success-500 to-success-600 text-white rounded-xl hover:from-success-600 hover:to-success-700 transition-all duration-300">Add Student</button>
            </div>
        </form>
    </div>
</div>

<!-- Student Attendance Modal -->
<div id="attendanceModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl mx-4 max-h-[90vh] overflow-y-auto">
        <div class="p-6 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <h3 class="text-xl font-bold text-gray-800">Student Attendance</h3>
                <button onclick="closeModal('attendanceModal')" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>
        <div class="p-6">
            <div class="mb-4">
                <h4 id="studentName" class="text-lg font-semibold text-gray-700 mb-4"></h4>
                
                <!-- Date Range Filter -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">From Date</label>
                        <input type="date" id="fromDate" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">To Date</label>
                        <input type="date" id="toDate" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent outline-none">
                    </div>
                    <div class="flex items-end">
                        <button onclick="loadStudentAttendance()" class="w-full px-6 py-3 bg-gradient-to-r from-primary-500 to-primary-600 text-white rounded-xl hover:from-primary-600 hover:to-primary-700 transition-all duration-300">
                            <i class="fas fa-search mr-2"></i>View Attendance
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Attendance Summary -->
            <div id="attendanceSummary" class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6 hidden">
                <div class="bg-blue-50 rounded-xl p-4 border border-blue-200">
                    <p class="text-sm text-blue-600 font-medium">Total Days</p>
                    <p id="totalDays" class="text-2xl font-bold text-blue-800">0</p>
                </div>
                <div class="bg-green-50 rounded-xl p-4 border border-green-200">
                    <p class="text-sm text-green-600 font-medium">Present</p>
                    <p id="presentDays" class="text-2xl font-bold text-green-800">0</p>
                </div>
                <div class="bg-red-50 rounded-xl p-4 border border-red-200">
                    <p class="text-sm text-red-600 font-medium">Absent</p>
                    <p id="absentDays" class="text-2xl font-bold text-red-800">0</p>
                </div>
                <div class="bg-orange-50 rounded-xl p-4 border border-orange-200">
                    <p class="text-sm text-orange-600 font-medium">Late</p>
                    <p id="lateDays" class="text-2xl font-bold text-orange-800">0</p>
                </div>
            </div>
            
            <!-- Attendance Details Table -->
            <div id="attendanceDetails" class="hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Date</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Status</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Marked By</th>
                            </tr>
                        </thead>
                        <tbody id="attendanceTableBody">
                            <!-- Dynamic content -->
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div id="noAttendanceData" class="text-center py-8 hidden">
                <i class="fas fa-calendar-times text-4xl text-gray-300 mb-3"></i>
                <p class="text-gray-500">No attendance records found for the selected date range</p>
            </div>
        </div>
    </div>
</div>

<script>
let currentStudentId = null;

function openModal(modalId) {
    document.getElementById(modalId).classList.remove('hidden');
    document.getElementById(modalId).classList.add('flex');
}

function closeModal(modalId) {
    document.getElementById(modalId).classList.add('hidden');
    document.getElementById(modalId).classList.remove('flex');
}

function showStudentAttendance(studentId, studentName) {
    currentStudentId = studentId;
    document.getElementById('studentName').textContent = studentName;
    
    // Set default dates: 1 week back to today
    const today = new Date();
    const oneWeekAgo = new Date(today.getTime() - 7 * 24 * 60 * 60 * 1000);
    
    const formatDate = (date) => {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    };
    
    document.getElementById('fromDate').value = formatDate(oneWeekAgo);
    document.getElementById('toDate').value = formatDate(today);
    
    document.getElementById('attendanceSummary').classList.add('hidden');
    document.getElementById('attendanceDetails').classList.add('hidden');
    document.getElementById('noAttendanceData').classList.add('hidden');
    openModal('attendanceModal');
}

function loadStudentAttendance() {
    const fromDate = document.getElementById('fromDate').value;
    const toDate = document.getElementById('toDate').value;
    
    if (!fromDate || !toDate) {
        alert('Please select both from and to dates');
        return;
    }
    
    fetch(`/admin/students/${currentStudentId}/attendance?from_date=${fromDate}&to_date=${toDate}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('totalDays').textContent = data.total_days;
            document.getElementById('presentDays').textContent = data.present;
            document.getElementById('absentDays').textContent = data.absent;
            document.getElementById('lateDays').textContent = data.late;
            
            document.getElementById('attendanceSummary').classList.remove('hidden');
            
            const tbody = document.getElementById('attendanceTableBody');
            tbody.innerHTML = '';
            
            if (data.records && data.records.length > 0) {
                data.records.forEach(record => {
                    const statusClass = record.status === 'present' ? 'bg-green-100 text-green-800' :
                                       record.status === 'absent' ? 'bg-red-100 text-red-800' :
                                       'bg-orange-100 text-orange-800';
                    
                    // Format date to YYYY-MM-DD format
                    const date = new Date(record.date);
                    const formattedDate = `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}`;
                    
                    const row = `
                        <tr class="border-b border-gray-100">
                            <td class="px-4 py-3 text-sm text-gray-600">${formattedDate}</td>
                            <td class="px-4 py-3 text-sm">
                                <span class="px-3 py-1 rounded-full ${statusClass} capitalize">${record.status}</span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">${record.marked_by || '-'}</td>
                        </tr>
                    `;
                    tbody.innerHTML += row;
                });
                document.getElementById('attendanceDetails').classList.remove('hidden');
                document.getElementById('noAttendanceData').classList.add('hidden');
            } else {
                document.getElementById('attendanceDetails').classList.add('hidden');
                document.getElementById('noAttendanceData').classList.remove('hidden');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to load attendance data');
        });
}
</script>
@endsection
