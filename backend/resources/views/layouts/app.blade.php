<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Scholar - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            200: '#bae6fd',
                            300: '#7dd3fc',
                            400: '#38bdf8',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                            800: '#075985',
                            900: '#0c4a6e',
                        },
                        accent: {
                            50: '#fef2f2',
                            100: '#fee2e2',
                            200: '#fecaca',
                            300: '#fca5a5',
                            400: '#f87171',
                            500: '#ef4444',
                            600: '#dc2626',
                            700: '#b91c1c',
                            800: '#991b1b',
                            900: '#7f1d1d',
                        },
                        success: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            200: '#bbf7d0',
                            300: '#86efac',
                            400: '#4ade80',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                            900: '#14532d',
                        },
                        warning: {
                            50: '#fffbeb',
                            100: '#fef3c7',
                            200: '#fde68a',
                            300: '#fcd34d',
                            400: '#fbbf24',
                            500: '#f59e0b',
                            600: '#d97706',
                            700: '#b45309',
                            800: '#92400e',
                            900: '#78350f',
                        },
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gradient-to-br from-slate-50 to-blue-50 min-h-screen">
    @if(auth()->check())
        <div class="flex h-screen">
            <!-- Sidebar -->
            <aside class="w-72 bg-gradient-to-b from-primary-600 to-primary-800 text-white flex flex-col shadow-xl">
                <div class="p-6 border-b border-primary-500/30">
                    <h1 class="text-3xl font-bold flex items-center gap-3">
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                            <i class="fas fa-school text-2xl"></i>
                        </div>
                        Scholar
                    </h1>
                    <p class="text-primary-200 text-sm mt-2 font-medium">Admin Panel</p>
                </div>
                <nav class="flex-1 p-4 space-y-1">
                    <a href="{{ route('admin.dashboard') }}" 
                       class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-white/20 shadow-lg' : 'hover:bg-white/10' }}">
                        <i class="fas fa-tachometer-alt w-5"></i>
                        <span class="font-medium">Dashboard</span>
                    </a>
                    <a href="{{ route('admin.teachers') }}" 
                       class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.teachers') ? 'bg-white/20 shadow-lg' : 'hover:bg-white/10' }}">
                        <i class="fas fa-chalkboard-teacher w-5"></i>
                        <span class="font-medium">Teachers</span>
                    </a>
                    <a href="{{ route('admin.students') }}" 
                       class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.students') ? 'bg-white/20 shadow-lg' : 'hover:bg-white/10' }}">
                        <i class="fas fa-user-graduate w-5"></i>
                        <span class="font-medium">Students</span>
                    </a>
                    <a href="{{ route('admin.classes') }}" 
                       class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.classes') ? 'bg-white/20 shadow-lg' : 'hover:bg-white/10' }}">
                        <i class="fas fa-chalkboard w-5"></i>
                        <span class="font-medium">Classes</span>
                    </a>
                    <a href="{{ route('admin.class-teachers') }}" 
                       class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.class-teachers') ? 'bg-white/20 shadow-lg' : 'hover:bg-white/10' }}">
                        <i class="fas fa-user-tie w-5"></i>
                        <span class="font-medium">Class Teachers</span>
                        <span class="ml-auto bg-primary-400 text-white text-xs px-2 py-0.5 rounded-full">NEW</span>
                    </a>
                    <a href="{{ route('admin.timetables') }}" 
                       class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.timetables') ? 'bg-white/20 shadow-lg' : 'hover:bg-white/10' }}">
                        <i class="fas fa-calendar-alt w-5"></i>
                        <span class="font-medium">Timetables</span>
                    </a>
                    <a href="{{ route('admin.attendance') }}" 
                       class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.attendance') ? 'bg-white/20 shadow-lg' : 'hover:bg-white/10' }}">
                        <i class="fas fa-clipboard-check w-5"></i>
                        <span class="font-medium">Attendance</span>
                    </a>
                    <a href="{{ route('admin.attendance-reports') }}" 
                       class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.attendance-reports') ? 'bg-white/20 shadow-lg' : 'hover:bg-white/10' }}">
                        <i class="fas fa-chart-pie w-5"></i>
                        <span class="font-medium">Attendance Reports</span>
                        <span class="ml-auto bg-primary-400 text-white text-xs px-2 py-0.5 rounded-full">NEW</span>
                    </a>
                    <a href="{{ route('admin.notifications') }}" 
                       class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.notifications') ? 'bg-white/20 shadow-lg' : 'hover:bg-white/10' }}">
                        <i class="fas fa-bell w-5"></i>
                        <span class="font-medium">Notifications</span>
                    </a>
                    <a href="{{ route('admin.chat') }}" 
                       class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.chat') ? 'bg-white/20 shadow-lg' : 'hover:bg-white/10' }}">
                        <i class="fas fa-robot w-5"></i>
                        <span class="font-medium">AI Assistant</span>
                        <span class="ml-auto bg-primary-400 text-white text-xs px-2 py-0.5 rounded-full">NEW</span>
                    </a>
                    <a href="{{ route('admin.settings') }}" 
                       class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.settings') ? 'bg-white/20 shadow-lg' : 'hover:bg-white/10' }}">
                        <i class="fas fa-cog w-5"></i>
                        <span class="font-medium">Settings</span>
                    </a>
                </nav>
                <div class="p-4 border-t border-primary-500/30">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10 transition-all duration-200 w-full text-left">
                            <i class="fas fa-sign-out-alt w-5"></i>
                            <span class="font-medium">Logout</span>
                        </button>
                    </form>
                </div>
            </aside>

            <!-- Main Content -->
            <main class="flex-1 overflow-y-auto">
                <header class="bg-white/80 backdrop-blur-lg shadow-sm px-8 py-5 border-b border-gray-200/50">
                    <div class="flex items-center justify-between">
                        <h2 class="text-3xl font-bold bg-gradient-to-r from-primary-600 to-primary-800 bg-clip-text text-transparent">{{ $title ?? 'Dashboard' }}</h2>
                        <div class="flex items-center gap-4">
                            <div class="flex items-center gap-3 bg-white rounded-full px-4 py-2 shadow-sm border border-gray-200">
                                <div class="w-10 h-10 bg-gradient-to-br from-primary-400 to-primary-600 rounded-full flex items-center justify-center text-white font-semibold">
                                    {{ substr(auth()->user()->name, 0, 1) }}
                                </div>
                                <span class="text-gray-700 font-medium">{{ auth()->user()->name }}</span>
                            </div>
                        </div>
                    </div>
                </header>
                <div class="p-8">
                    @if(session('success'))
                        <div class="mb-6 bg-success-50 border border-success-200 text-success-800 px-6 py-4 rounded-xl flex items-center gap-3">
                            <i class="fas fa-check-circle text-success-500"></i>
                            <span class="font-medium">{{ session('success') }}</span>
                        </div>
                    @endif
                    
                    @if(session('error'))
                        <div class="mb-6 bg-accent-50 border border-accent-200 text-accent-800 px-6 py-4 rounded-xl flex items-center gap-3">
                            <i class="fas fa-exclamation-circle text-accent-500"></i>
                            <span class="font-medium">{{ session('error') }}</span>
                        </div>
                    @endif
                    
                    @if($errors->any())
                        <div class="mb-6 bg-accent-50 border border-accent-200 text-accent-800 px-6 py-4 rounded-xl">
                            <div class="flex items-center gap-3 mb-2">
                                <i class="fas fa-exclamation-triangle text-accent-500"></i>
                                <span class="font-medium">Please fix the following errors:</span>
                            </div>
                            <ul class="list-disc list-inside ml-6">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    @yield('content')
                </div>
            </main>
        </div>
    @else
        @yield('content')
    @endif
</body>
</html>
