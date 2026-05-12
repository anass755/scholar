@extends('layouts.app')

@section('content')
@php
$title = 'Attendance Reports';
@endphp
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">

<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 mb-1">📊 Attendance Reports</h2>
            <p class="text-muted mb-0">View and analyze student attendance data</p>
        </div>
        <button onclick="exportReport()" class="btn btn-primary shadow-sm">
            <i class="fas fa-download me-2"></i>Export Report
        </button>
    </div>

    <!-- Filters -->
    <div class="card shadow-sm mb-4 border-0">
        <div class="card-body">
            <form action="{{ route('admin.attendance-reports') }}" method="GET">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Date Range</label>
                        <div class="input-group">
                            <input type="date" name="from_date" class="form-control" value="{{ $fromDate ?? '' }}" placeholder="From Date">
                            <span class="input-group-text">to</span>
                            <input type="date" name="to_date" class="form-control" value="{{ $toDate ?? '' }}" placeholder="To Date">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Class</label>
                        <select name="class_id" class="form-select">
                            <option value="">All Classes</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}" {{ $classId == $class->id ? 'selected' : '' }}>
                                    {{ $class->name }}-{{ $class->division }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Period</label>
                        <select name="period" class="form-select">
                            <option value="">All Periods</option>
                            @for($i = 1; $i <= 7; $i++)
                                <option value="{{ $i }}" {{ $period == $i ? 'selected' : '' }}>Period {{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Student Name</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                            <input type="text" name="student_name" class="form-control" value="{{ request('student_name') }}" placeholder="Enter student name...">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">&nbsp;</label>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-filter me-2"></i>Apply Filters
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Attendance Overview -->
    <div class="col-lg-12 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-0 py-3">
                <h6 class="mb-0 fw-semibold">Attendance Overview</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-4">
                        <div class="p-4">
                            <h3 class="text-3xl fw-bold text-primary">{{ $stats['present'] }}</h3>
                            <p class="text-muted">Present</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-4">
                            <h3 class="text-3xl fw-bold text-danger">{{ $stats['absent'] }}</h3>
                            <p class="text-muted">Absent</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-4">
                            <h3 class="text-3xl fw-bold text-warning">{{ $stats['late'] }}</h3>
                            <p class="text-muted">Late</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Class-wise Attendance Cards -->
    <h5 class="fw-bold mb-3">Class-wise Attendance</h5>
    <div class="row">
        @forelse($attendanceByClass as $classId => $divisions)
            @foreach($divisions as $division => $records)
                @php
                    $classPresent = $records->where('status', 'present')->count();
                    $classAbsent = $records->where('status', 'absent')->count();
                    $classLate = $records->where('status', 'late')->count();
                    $classTotal = $records->count();
                @endphp
                <div class="col-lg-6 col-xl-4 mb-4">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h6 class="fw-bold mb-1">{{ $records->first()->schoolClass->name }}-{{ $division }}</h6>
                                    <small class="text-muted">{{ $classTotal }} Students</small>
                                </div>
                                <div class="badge bg-primary rounded-pill">
                                    {{ round(($classPresent / $classTotal) * 100, 1) }}% Present
                                </div>
                            </div>
                            
                            <!-- Progress Bars -->
                            <div class="mb-2">
                                <div class="d-flex justify-content-between mb-1">
                                    <small class="text-success fw-semibold">Present</small>
                                    <small class="text-muted">{{ $classPresent }}</small>
                                </div>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-success" role="progressbar" 
                                         style="width: {{ ($classPresent / $classTotal) * 100 }}%"></div>
                                </div>
                            </div>
                            <div class="mb-2">
                                <div class="d-flex justify-content-between mb-1">
                                    <small class="text-danger fw-semibold">Absent</small>
                                    <small class="text-muted">{{ $classAbsent }}</small>
                                </div>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-danger" role="progressbar" 
                                         style="width: {{ ($classAbsent / $classTotal) * 100 }}%"></div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <small class="text-warning fw-semibold">Late</small>
                                    <small class="text-muted">{{ $classLate }}</small>
                                </div>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-warning" role="progressbar" 
                                         style="width: {{ ($classLate / $classTotal) * 100 }}%"></div>
                                </div>
                            </div>

                            <!-- Student Avatars -->
                            <div class="d-flex align-items-center justify-content-between mt-3">
                                <div class="d-flex">
                                    @foreach($records->take(5) as $record)
                                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-2"
                                             style="width: 35px; height: 35px; font-size: 12px;"
                                             title="{{ $record->student->name }}">
                                            {{ strtoupper(substr($record->student->name, 0, 1)) }}
                                        </div>
                                    @endforeach
                                    @if($records->count() > 5)
                                        <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center"
                                             style="width: 35px; height: 35px; font-size: 12px;">
                                            +{{ $records->count() - 5 }}
                                        </div>
                                    @endif
                                </div>
                                <button class="btn btn-sm btn-outline-primary" 
                                        onclick="showClassDetails({{ $classId }}, '{{ $division }}')">
                                    View Details
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No attendance records found</h5>
                        <p class="text-muted">Select a different date or class to view attendance data</p>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Student-wise Attendance (Date Range) -->
    @if($fromDate && $toDate && count($studentAttendance) > 0)
        <div class="card shadow-sm border-0 mt-4">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="fw-bold mb-0">
                    <i class="fas fa-user-graduate me-2 text-primary"></i>
                    Student-wise Attendance ({{ $fromDate }} to {{ $toDate }})
                    @if($studentName)
                        <span class="badge bg-info text-white ms-2">Filtered: {{ $studentName }}</span>
                    @endif
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Student</th>
                                <th>Class</th>
                                <th>Total Days</th>
                                <th class="text-success">Present</th>
                                <th class="text-danger">Absent</th>
                                <th class="text-warning">Late</th>
                                <th>Attendance %</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($studentAttendance as $data)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-2"
                                                 style="width: 35px; height: 35px; font-size: 12px;">
                                                {{ strtoupper(substr($data['student']->name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <strong>{{ $data['student']->name }}</strong>
                                                <br>
                                                <small class="text-muted">Roll: {{ $data['student']->roll_number }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $data['class']->name }}-{{ $data['student']->division }}</td>
                                    <td>{{ $data['total_days'] }}</td>
                                    <td class="text-success fw-bold">{{ $data['present'] }}</td>
                                    <td class="text-danger fw-bold">{{ $data['absent'] }}</td>
                                    <td class="text-warning fw-bold">{{ $data['late'] }}</td>
                                    <td>
                                        @if($data['attendance_percentage'] >= 75)
                                            <span class="badge bg-success">{{ $data['attendance_percentage'] }}%</span>
                                        @elseif($data['attendance_percentage'] >= 50)
                                            <span class="badge bg-warning">{{ $data['attendance_percentage'] }}%</span>
                                        @else
                                            <span class="badge bg-danger">{{ $data['attendance_percentage'] }}%</span>
                                        @endif
                                    </td>
                                    <td>
                                        <button onclick="showStudentAttendanceDetails({{ $data['student']->id }}, '{{ $data['student']->name }}')" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye me-1"></i>View Details
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
</div>

<!-- Student Details Modal -->
<div class="modal fade" id="studentDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold">Student Attendance Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modalContent">
                <!-- Content loaded dynamically -->
            </div>
        </div>
    </div>
</div>

<script>
function showClassDetails(classId, division) {
    const date = '{{ $date }}';
    const period = '{{ $period ?? '' }}';
    
    fetch(`/admin/attendance-details?class_id=${classId}&division=${division}&date=${date}&period=${period}`)
        .then(response => response.text())
        .then(html => {
            document.getElementById('modalContent').innerHTML = html;
            new bootstrap.Modal(document.getElementById('studentDetailsModal')).show();
        });
}

function exportReport() {
    const date = '{{ $date }}';
    const classId = '{{ $classId ?? '' }}';
    const period = '{{ $period ?? '' }}';
    window.location.href = `/admin/attendance-export?date=${date}&class_id=${classId}&period=${period}`;
}

function showStudentAttendanceDetails(studentId, studentName) {
    const fromDate = document.querySelector('input[name="from_date"]').value;
    const toDate = document.querySelector('input[name="to_date"]').value;
    
    fetch(`/admin/students/${studentId}/attendance?from_date=${fromDate}&to_date=${toDate}`)
        .then(response => response.json())
        .then(data => {
            const modalHtml = `
                <div class="modal fade show d-block" id="studentDetailsModal2" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title fw-semibold">Attendance Details - ${studentName}</h5>
                                <button type="button" class="btn-close" onclick="closeStudentDetailsModal2()"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <h6 class="text-primary">Summary</h6>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <small class="text-muted">Total Days</small>
                                            <p class="h5 text-primary">${data.total_days}</p>
                                        </div>
                                        <div class="col-md-3">
                                            <small class="text-muted">Present</small>
                                            <p class="h5 text-success">${data.present}</p>
                                        </div>
                                        <div class="col-md-3">
                                            <small class="text-muted">Absent</small>
                                            <p class="h5 text-danger">${data.absent}</p>
                                        </div>
                                        <div class="col-md-3">
                                            <small class="text-muted">Late</small>
                                            <p class="h5 text-warning">${data.late}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                    <th>Date</th>
                                                    <th>Status</th>
                                                    <th>Marked By</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                ${data.records.map(record => {
                                                    const statusClass = record.status === 'present' ? 'bg-success' :
                                                                           record.status === 'absent' ? 'bg-danger' :
                                                                           'bg-warning';
                                                    return `
                                                        <tr>
                                                            <td>${record.date}</td>
                                                            <td><span class="badge ${statusClass}">${record.status}</span></td>
                                                            <td>${record.marked_by || '-'}</td>
                                                        </tr>
                                                    `;
                                                }).join('')}
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            
            const modalContainer = document.createElement('div');
            modalContainer.innerHTML = modalHtml;
            document.body.appendChild(modalContainer);
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to load attendance details');
        });
}

function closeStudentDetailsModal2() {
    const modal = document.getElementById('studentDetailsModal2');
    if (modal) {
        modal.remove();
    }
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection
