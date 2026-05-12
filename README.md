# Scholar - School Management System

A comprehensive school management system with a Flutter mobile app for teachers and a Laravel admin panel for headmasters.

## Features

### For Teachers (Flutter Mobile App)
- Login with email/password
- Take attendance with student photos and roll numbers
- Mark late comers
- Create timetables (Mon-Sat) with admin approval
- Receive notifications (5 min before period ends, at period end, next class)
- View student profiles
- Request substitute teachers
- Offline mode support

### For Admin (Laravel Web Panel)
- Dashboard with statistics
- Teacher management (add, edit, delete, assign subjects)
- Student management (add, edit, delete, upload photos)
- Class management (1-12, divisions A-H)
- Timetable approval workflow
- Free period management
- Substitute teacher assignment
- Real-time attendance monitoring
- Parent notification management (SMS/WhatsApp)
- Attendance reports and analytics

## Technology Stack

**Backend:**
- Laravel 12
- MySQL 8.0
- Redis
- Laravel Sanctum (API Authentication)
- Firebase Cloud Messaging (Push Notifications)
- Twilio (SMS - Optional)

**Frontend (Mobile):**
- Flutter 3.x
- Material Design 3
- Provider/Riverpod
- Dio
- firebase_messaging
- Hive (local storage)

**DevOps:**
- Docker & Docker Compose
- Nginx

## Project Structure

```
scholar/
├── backend/                 # Laravel API
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/
│   │   │   │   └── Api/
│   │   │   │       ├── AuthController.php
│   │   │   │       ├── TeacherController.php
│   │   │   │       └── AdminController.php
│   │   │   └── Middleware/
│   │   │       └── RoleMiddleware.php
│   │   └── Models/
│   │       ├── User.php
│   │       ├── SchoolClass.php
│   │       ├── Subject.php
│   │       ├── Student.php
│   │       ├── TeacherSubject.php
│   │       ├── Timetable.php
│   │       ├── Attendance.php
│   │       ├── SubstituteAssignment.php
│   │       ├── Notification.php
│   │       ├── FreePeriod.php
│   │       ├── ParentNotification.php
│   │       └── NotificationSetting.php
│   ├── database/
│   │   └── migrations/
│   ├── docker/
│   ├── routes/
│   │   └── api.php
│   ├── .env.docker
│   └── Dockerfile
├── mobile/                  # Flutter App (to be created)
└── docker-compose.yml
```

## Database Schema

### Core Tables
1. **users** - Teachers, admin, substitute teachers
2. **classes** - Classes 1-12 with divisions A-H
3. **subjects** - Subjects with applicable grade levels
4. **students** - Student information with photos
5. **teachers_subjects** - Teacher-subject assignments
6. **timetables** - Teacher timetables with approval status
7. **attendance** - Attendance records (present/absent/late)
8. **substitute_assignments** - Substitute teacher assignments
9. **notifications** - In-app notifications
10. **free_periods** - Teacher free periods
11. **parent_notifications** - SMS/WhatsApp to parents
12. **notification_settings** - Parent notification preferences

## Setup Instructions

### Prerequisites
- Docker and Docker Compose installed
- Composer installed (for local development)

### Backend Setup

1. **Clone the repository**
```bash
cd /home/celium/DockerApps/scholar
```

2. **Configure environment**
```bash
cd backend
cp .env.docker .env
```

3. **Update .env with your credentials**
- FCM_SERVER_KEY
- FCM_SENDER_ID
- TWILIO_SID (optional)
- TWILIO_TOKEN (optional)
- TWILIO_FROM (optional)

4. **Build and start Docker containers**
```bash
cd ..
docker-compose up -d
```

5. **Run migrations**
```bash
docker-compose exec php php artisan migrate
```

6. **Create admin user**
```bash
docker-compose exec php php artisan tinker
```
```php
User::create([
    'name' => 'Admin',
    'email' => 'admin@scholar.com',
    'password' => bcrypt('password'),
    'role' => 'admin',
    'phone' => '1234567890'
]);
```

7. **Access the API**
- API Base URL: http://localhost:8000/api
- API Documentation: Use Postman or similar tool

### Mobile App Setup (To be implemented)

## API Endpoints

### Authentication
- POST /api/register
- POST /api/login
- POST /api/logout
- GET /api/me
- PUT /api/profile

### Teacher APIs
- GET /api/teacher/profile
- PUT /api/teacher/profile
- GET /api/teacher/my-classes
- GET /api/teacher/my-timetable
- POST /api/teacher/timetable
- GET /api/teacher/students/{class}/{division}
- POST /api/teacher/attendance
- GET /api/teacher/attendance/{date}
- GET /api/teacher/notifications
- PUT /api/teacher/notifications/{id}/read
- GET /api/teacher/free-periods
- POST /api/teacher/request-substitute

### Admin APIs
- GET /api/admin/dashboard
- GET /api/admin/teachers
- POST /api/admin/teachers
- PUT /api/admin/teachers/{id}
- DELETE /api/admin/teachers/{id}
- GET /api/admin/students
- POST /api/admin/students
- PUT /api/admin/students/{id}
- DELETE /api/admin/students/{id}
- GET /api/admin/classes
- POST /api/admin/classes
- PUT /api/admin/classes/{id}
- DELETE /api/admin/classes/{id}
- GET /api/admin/timetables/pending
- PUT /api/admin/timetables/{id}/approve
- PUT /api/admin/timetables/{id}/reject
- GET /api/admin/attendance
- GET /api/admin/free-periods
- POST /api/admin/assign-substitute
- GET /api/admin/subjects
- POST /api/admin/subjects
- PUT /api/admin/subjects/{id}
- DELETE /api/admin/subjects/{id}
- GET /api/admin/parent-notifications
- GET /api/admin/parent-notifications/{type}
- POST /api/admin/resend-notification/{id}
- PUT /api/admin/notification-settings
- GET /api/admin/notification-settings

## Current Implementation Status

### Completed
- ✅ Docker infrastructure setup
- ✅ Database schema and migrations (12 tables)
- ✅ Laravel models with relationships
- ✅ Authentication system (Laravel Sanctum)
- ✅ Role-based access control middleware
- ✅ API routes structure
- ✅ AuthController (register, login, logout, profile)
- ✅ TeacherController (all teacher endpoints)
- ✅ AdminController (all admin endpoints)
- ✅ Flutter project setup with dependencies
- ✅ Flutter app structure (models, services, providers)
- ✅ Flutter API service with Dio
- ✅ Flutter AuthProvider with state management
- ✅ Flutter login screen UI

### In Progress
- 🔄 Flutter authentication completion
- 🔄 Flutter dashboard screen

### Pending
- ⏳ Flutter attendance feature
- ⏳ Flutter timetable feature
- ⏳ Flutter notifications
- ⏳ Flutter profile management
- ⏳ Admin panel UI (Laravel Blade/Livewire)
- ⏳ Firebase Cloud Messaging integration
- ⏳ Twilio SMS integration
- ⏳ Queue jobs for notifications
- ⏳ Laravel Scheduler setup
- ⏳ File upload handling (photos)
- ⏳ Testing

## Development

### Running tests
```bash
docker-compose exec php php artisan test
```

### Running queue worker
```bash
docker-compose exec php php artisan queue:work
```

### Running scheduler
```bash
docker-compose exec php php artisan schedule:work
```

## License

Proprietary - All rights reserved
