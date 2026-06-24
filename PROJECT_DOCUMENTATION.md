# School Management System (SMS v2.0)

**A comprehensive PHP/MySQL-based web application for managing school operations including students, teachers, classes, subjects, attendance, marks, and notices.**

---

## Table of Contents
1. [Project Overview](#project-overview)
2. [Features](#features)
3. [Technology Stack](#technology-stack)
4. [Database Structure](#database-structure)
5. [Project Architecture](#project-architecture)
6. [Module Descriptions](#module-descriptions)
7. [File Structure](#file-structure)
8. [Installation & Setup](#installation--setup)
9. [User Roles & Permissions](#user-roles--permissions)
10. [Key API Endpoints](#key-api-endpoints)
11. [Database Schema Details](#database-schema-details)

---

## Project Overview

**School Management System (SMS v2.0)** is a modernized PHP/MySQL implementation of a comprehensive school management platform. Originally built as a MERN stack application, this version has been converted to PHP for better server-side rendering and simplified deployment on shared hosting environments.

### Purpose
The system provides:
- Centralized management of school operations
- Role-based access for administrators, teachers, and students
- Real-time tracking of attendance and academic performance
- Efficient communication through notices and complaint management
- Secure authentication and authorization

### Target Users
- **School Administrators**: Manage all school operations, users, and settings
- **Teachers**: Mark attendance, update marks, manage class information
- **Students**: View personal information, attendance, marks, and school notices

---

## Features

### 1. **Authentication & Authorization**
- Secure login system with session management
- Three distinct user roles (Admin, Teacher, Student)
- Email-based authentication
- Password hashing using bcrypt
- Role-based dashboard redirection

### 2. **Admin Panel**
- **Dashboard**: Overview with statistics (students, teachers, classes, subjects)
- **User Management**:
  - Register new admin users
  - Manage teacher accounts (CRUD operations)
  - Manage student accounts (CRUD operations)
  - Change password functionality
- **Academic Management**:
  - Create and manage classes
  - Create and manage subjects
  - Assign subjects to classes and teachers
- **Operations**:
  - Post school notices and announcements
  - View and manage student complaints
  - Change admin profile/password
  - View attendance records

### 3. **Teacher Portal**
- **Dashboard**: Class information and recent notices
- **Academic Management**:
  - View assigned class and subjects
  - Mark student attendance (per subject, per date)
  - Update and manage exam results/marks
  - View student details in assigned class
- **Information Access**:
  - View class roster
  - Monitor student performance
  - Access school notices
- **Profile Management**: Change password

### 4. **Student Portal**
- **Dashboard**: Personal statistics (subjects, attendance %, average marks)
- **Academic Information**:
  - View enrolled subjects with course code
  - Check exam marks/results
  - View attendance records
  - Track overall attendance percentage
- **Engagement**:
  - View school notices
  - Submit complaints/grievances
- **Profile Management**: View personal info and change password

### 5. **Notice System**
- Admin can post school-wide notices with title, details, and date
- Visible to all teachers and students
- Chronologically organized (newest first)

### 6. **Complaint Management**
- Students can submit complaints with details
- Admin can view all complaints by student
- Tracks complaint date and submission timestamp

### 7. **Attendance Tracking**
- Subject-specific, student-specific, date-specific tracking
- Enum-based status (Present/Absent)
- Teachers mark attendance per class
- Students can view their attendance percentage
- Unique constraint prevents duplicate entries

### 8. **Academic Performance**
- Subject-based exam results storage
- Marks tracked per student per subject (decimal format for precision)
- Average marks calculation
- Teachers update marks per student per subject
- One result per student-subject combination

---

## Technology Stack

| Layer | Technology |
|-------|-----------|
| **Backend** | PHP 7.4+ |
| **Database** | MySQL 5.7+ or MariaDB |
| **Frontend** | HTML5, CSS3, Bootstrap 5.3.0 |
| **Icons** | Font Awesome 6.4.0 |
| **Authentication** | Session-based with bcrypt password hashing |
| **Database Driver** | PDO (PHP Data Objects) |

### Key Libraries & Frameworks
- **Bootstrap 5.3.0**: Responsive UI framework
- **Font Awesome 6.4.0**: Icon library
- **PDO**: Database abstraction layer for secure queries
- **bcrypt**: Password hashing (security)

---

## Database Structure

### Entity-Relationship Overview

```
┌─────────────┐
│    admin    │ (1 school admin per system)
└─────────────┘
      │
      ├─── (1-to-many) ──→ ┌──────────┐
      │                     │ classes  │
      │                     └──────────┘
      │                           │
      │                           ├─── (1-to-many) ──→ ┌──────────┐
      │                           │                     │ subjects │
      │                           │                     └──────────┘
      │                           │
      │                           └─── (1-to-many) ──→ ┌──────────┐
      │                                                 │ students │
      │                                                 └──────────┘
      │
      ├─── (1-to-many) ──→ ┌──────────┐
      │                     │ teachers │
      │                     └──────────┘
      │
      ├─── (1-to-many) ──→ ┌─────────┐
      │                     │ notices  │
      │                     └─────────┘
      │
      └─── (1-to-many) ──→ ┌──────────────┐
                            │ complaints   │ ← [references students]
                            └──────────────┘
```

### Core Tables

| Table | Purpose | Relationships |
|-------|---------|---------------|
| **admin** | School administrator accounts | Parent for classes, subjects, teachers, students, notices, complaints |
| **classes** | Class/Grade information | Parent for students, subjects |
| **subjects** | Course/Subject information | Child of admin & classes; Parent for exam_results & student_attendance |
| **teachers** | Teacher accounts | Child of admin & classes; can teach subjects |
| **students** | Student accounts | Child of admin & classes; Parent for exam_results, student_attendance, complaints |
| **notices** | School announcements | Child of admin; visible to all teachers and students |
| **complaints** | Student grievances | Child of both admin and students |
| **exam_results** | Academic marks/performance | Child of students & subjects; tracks marks per student per subject |
| **student_attendance** | Attendance records | Child of students & subjects; tracks present/absent status |

---

## Project Architecture

### Directory Organization

```
school-management-system-2/
│
├── Root Level (Public Entry Points)
│   ├── index.php              # Homepage with login links
│   ├── login.php              # Unified login page
│   ├── logout.php             # Session termination
│   ├── DB_connection.php      # PDO database configuration
│   ├── sms2_db.sql           # Database schema and seed data
│   ├── css/
│   │   └── style.css         # Global styles
│   └── img/                  # Images/assets
│
├── admin/                     # Administrator Module
│   ├── index.php             # Admin dashboard
│   ├── student.php           # Student management listing
│   ├── student-add.php       # Add new student form
│   ├── student-edit.php      # Edit student information
│   ├── student-view.php      # View detailed student profile
│   ├── teacher.php           # Teacher management listing
│   ├── teacher-add.php       # Add new teacher form
│   ├── teacher-edit.php      # Edit teacher information
│   ├── teacher-view.php      # View detailed teacher profile
│   ├── class.php             # Class management listing
│   ├── class-add.php         # Add new class form
│   ├── class-edit.php        # Edit class information
│   ├── subject.php           # Subject management listing
│   ├── subject-add.php       # Add new subject form
│   ├── subject-edit.php      # Edit subject information
│   ├── notice.php            # Notice management listing
│   ├── notice-add.php        # Post new notice form
│   ├── notice-edit.php       # Edit existing notice
│   ├── complaint.php         # View student complaints
│   ├── profile.php           # Admin profile/settings
│   ├── register.php          # Admin registration page
│   ├── css/
│   │   └── style.css         # Admin-specific styles
│   ├── data/
│   │   └── admin_data.php    # Admin query functions (getDashboardCounts, getRecentNotices, etc.)
│   ├── inc/
│   │   ├── auth.php          # Session validation & authentication
│   │   └── navbar.php        # Navigation template
│   └── req/                  # Request handlers (form submissions)
│       ├── admin-register.php
│       ├── admin-change-password.php
│       ├── student-add.php
│       ├── student-edit.php
│       ├── student-delete.php
│       ├── teacher-add.php
│       ├── teacher-edit.php
│       ├── teacher-delete.php
│       ├── class-add.php
│       ├── class-edit.php
│       ├── class-delete.php
│       ├── subject-add.php
│       ├── subject-edit.php
│       ├── subject-delete.php
│       ├── notice-add.php
│       ├── notice-edit.php
│       ├── notice-delete.php
│       └── complaint-delete.php
│
├── Student/                   # Student Module
│   ├── index.php             # Student dashboard with stats
│   ├── profile.php           # Student profile page
│   ├── attendance.php        # View personal attendance records
│   ├── subjects.php          # View enrolled subjects
│   ├── marks.php             # View exam results and marks
│   ├── complaint.php         # Submit complaint/grievance
│   ├── css/
│   │   └── style.css         # Student portal styles
│   ├── data/                 # Query functions
│   ├── inc/
│   │   ├── auth.php          # Session validation
│   │   └── navbar.php        # Navigation
│   └── req/
│       ├── change-password.php
│       └── complaint-add.php
│
├── Teacher/                   # Teacher Module
│   ├── index.php             # Teacher dashboard
│   ├── profile.php           # Teacher profile page
│   ├── attendance.php        # Mark/manage attendance
│   ├── marks.php             # Manage exam marks
│   ├── class-details.php     # View class information
│   ├── student-view.php      # View class students
│   ├── css/
│   │   └── style.css         # Teacher portal styles
│   ├── data/                 # Query functions
│   ├── inc/
│   │   ├── auth.php          # Session validation
│   │   └── navbar.php        # Navigation
│   └── req/
│       ├── change-password.php
│       ├── attendance-mark.php
│       └── marks-update.php
│
├── css/
│   └── style.css             # Root level global styles
│
├── req/
│   ├── login.php             # Main login handler
│   └── contact.php           # Contact form handler
│
└── [Configuration & Database Files]
    ├── DB_connection.php     # Database configuration
    └── sms2_db.sql          # Database schema
```

### Architectural Pattern
- **MVC-like Structure**: Separation between views (PHP pages), logic (req handlers), and data (data/*.php files)
- **Modular Design**: Each user role has its own module (Admin, Student, Teacher)
- **Authentication Layer**: Central auth.php in each module ensures security
- **Request Handlers**: Separate `req/` directory handles form submissions and data modifications
- **Data Abstraction**: `data/` folders contain query functions for CRUD operations

---

## Module Descriptions

### 1. **Admin Module** (`/admin/`)
**Purpose**: Complete school management interface

#### Key Features:
- Dashboard with KPI cards (student count, teacher count, class count, subject count)
- CRUD operations for all entities:
  - Students (add, edit, delete, view details)
  - Teachers (add, edit, delete, view details)
  - Classes (add, edit, delete)
  - Subjects (add, edit, delete)
- Notice management (create, edit, delete announcements)
- Complaint tracking and management
- Profile management and password change
- User registration for additional admins

#### Key Files:
- `admin/index.php` - Dashboard
- `admin/student.php` - Student list
- `admin/student-add.php` - Create student
- `admin/student-edit.php` - Update student
- `admin/student-view.php` - Student details
- Similar patterns for teachers, classes, subjects, notices

#### Request Handlers (`admin/req/`):
- Form submissions processed in dedicated files
- Redirect with success/error messages
- Input validation before database operations

---

### 2. **Teacher Module** (`/Teacher/`)
**Purpose**: Classroom and academic management interface

#### Key Features:
- Dashboard showing:
  - Assigned class name
  - Number of students in class
  - Number of subjects
  - Recent school notices
- **Attendance Management**:
  - Mark attendance per class per subject per date
  - View attendance records
- **Marks Management**:
  - Update exam marks for students
  - View exam results
- **Class Information**:
  - View complete class roster
  - View individual student profiles
- Profile management and password change

#### Key Files:
- `Teacher/index.php` - Teacher dashboard
- `Teacher/attendance.php` - Attendance interface
- `Teacher/marks.php` - Marks management
- `Teacher/class-details.php` - Class information
- `Teacher/student-view.php` - Student roster

#### Request Handlers (`Teacher/req/`):
- `attendance-mark.php` - Process attendance submissions
- `marks-update.php` - Process mark updates
- `change-password.php` - Password change

---

### 3. **Student Module** (`/Student/`)
**Purpose**: Personal academic information and engagement interface

#### Key Features:
- Dashboard with statistics:
  - Number of subjects
  - Overall attendance percentage
  - Average marks across all subjects
  - Recent school notices
- **Academic Information**:
  - View enrolled subjects with codes
  - View exam marks and results
  - Track attendance with status (present/absent)
  - Calculate attendance percentage
- **Engagement**:
  - View all school notices
  - Submit complaints/grievances
- **Profile**: View personal information, change password

#### Key Files:
- `Student/index.php` - Student dashboard
- `Student/subjects.php` - Enrolled subjects
- `Student/marks.php` - Exam results
- `Student/attendance.php` - Attendance tracking
- `Student/complaint.php` - Complaint submission
- `Student/profile.php` - Personal profile

#### Request Handlers (`Student/req/`):
- `complaint-add.php` - Process complaint submission
- `change-password.php` - Password change

---

### 4. **Root Authentication** (`/`)
**Purpose**: Entry point and session management

#### Key Files:
- `index.php` - Homepage with login links and welcome message
- `login.php` - Login form (unified for all roles)
- `logout.php` - Session termination
- `req/login.php` - Login authentication handler
- `DB_connection.php` - Database configuration

---

## Installation & Setup

### Prerequisites
- Apache/Nginx web server with PHP support
- MySQL 5.7+ or MariaDB
- PHP 7.4 or higher
- PDO extension for PHP
- mod_rewrite enabled (for URL rewriting, optional)

### Step 1: Database Setup
1. Create a MySQL database:
   ```sql
   CREATE DATABASE sms2_db;
   ```

2. Import the schema:
   ```bash
   mysql -u root -p sms2_db < sms2_db.sql
   ```

3. Verify seed data is inserted:
   - Admin user: `admin@school.com` / `Admin@123`
   - Teachers: `john.smith@school.com`, `mary.j@school.com`, `robert.l@school.com`
   - Students: Alice Brown, Bob Wilson, Carol Davis, David Miller, Eva Garcia

### Step 2: Configure Database Connection
Edit `DB_connection.php`:
```php
$sName   = "127.0.0.1";      // Your MySQL server
$uName   = "root";           // Your MySQL username
$pass    = "";               // Your MySQL password
$db_name = "sms2_db";        // Database name
```

### Step 3: Deploy to Web Server
1. Copy project to web root (e.g., `/var/www/html` or `C:/xampp/htdocs`)
2. Set proper file permissions:
   ```bash
   chmod 755 -R /path/to/school-management-system-2
   ```

### Step 4: Access the Application
- Homepage: `http://localhost/school-management-system-2/`
- Login: `http://localhost/school-management-system-2/login.php`

### Step 5: Initial Login
Use one of the default accounts:
- **Admin**: admin@school.com / Admin@123
- **Teacher**: john.smith@school.com / Teacher@123
- **Student**: alice@student.com / Student@123

---

## User Roles & Permissions

### 1. **Administrator**
**Can Access**:
- Dashboard with full statistics
- Manage all students (create, edit, delete, view)
- Manage all teachers (create, edit, delete, view)
- Manage classes (create, edit, delete)
- Manage subjects (create, edit, delete, assign to classes/teachers)
- Post and manage notices
- View and delete complaints
- Manage other admin accounts
- Change password

**Cannot Access**: Student marks details, mark attendance, mark individual marks

**Session Variables**: `user_id`, `role`, `school_name`, `user_name`

---

### 2. **Teacher**
**Can Access**:
- Dashboard with class and student info
- View assigned class roster
- Mark attendance (per student, per subject, per date)
- Update exam marks (per student, per subject)
- View exam results
- View all school notices
- View student details
- Change password

**Cannot Access**: Add/edit/delete students or classes, manage notices, view other teachers' classes

**Session Variables**: `user_id`, `role`, `admin_id`, `class_id`, `subject_id`, `class_name`, `user_name`

---

### 3. **Student**
**Can Access**:
- Dashboard with personal statistics
- View enrolled subjects and course codes
- View exam marks and results
- View personal attendance records
- View attendance percentage
- View all school notices
- Submit complaints
- View personal profile
- Change password

**Cannot Access**: Edit marks, manage classes, view other students' information, delete anything

**Session Variables**: `user_id`, `role`, `admin_id`, `class_id`, `user_name`

---

## Key API Endpoints

### Authentication Endpoints
| Endpoint | Method | Purpose |
|----------|--------|---------|
| `/req/login.php` | POST | User authentication, session creation |
| `/logout.php` | GET/POST | Session termination |
| `/admin/inc/auth.php` | Included | Role-based authentication check |

### Admin Endpoints (Request Handlers)

#### Student Management
- `POST /admin/req/student-add.php` - Add new student
- `POST /admin/req/student-edit.php` - Update student
- `GET /admin/req/student-delete.php?id=X` - Delete student

#### Teacher Management
- `POST /admin/req/teacher-add.php` - Add new teacher
- `POST /admin/req/teacher-edit.php` - Update teacher
- `GET /admin/req/teacher-delete.php?id=X` - Delete teacher

#### Class Management
- `POST /admin/req/class-add.php` - Create class
- `POST /admin/req/class-edit.php` - Update class
- `GET /admin/req/class-delete.php?id=X` - Delete class

#### Subject Management
- `POST /admin/req/subject-add.php` - Create subject
- `POST /admin/req/subject-edit.php` - Update subject
- `GET /admin/req/subject-delete.php?id=X` - Delete subject

#### Notice Management
- `POST /admin/req/notice-add.php` - Post notice
- `POST /admin/req/notice-edit.php` - Edit notice
- `GET /admin/req/notice-delete.php?id=X` - Delete notice

#### Complaint Management
- `GET /admin/req/complaint-delete.php?id=X` - Delete complaint

### Teacher Endpoints

#### Attendance
- `POST /Teacher/req/attendance-mark.php` - Mark student attendance

#### Marks
- `POST /Teacher/req/marks-update.php` - Update student marks

#### Account
- `POST /Teacher/req/change-password.php` - Change password

### Student Endpoints

#### Complaints
- `POST /Student/req/complaint-add.php` - Submit complaint

#### Account
- `POST /Student/req/change-password.php` - Change password

---

## Database Schema Details

### Table: `admin`
Stores school administrator accounts. Each school has one primary admin.

```sql
CREATE TABLE `admin` (
  `admin_id`    INT(11) NOT NULL AUTO_INCREMENT,
  `name`        VARCHAR(127) NOT NULL,
  `email`       VARCHAR(255) NOT NULL UNIQUE,
  `password`    VARCHAR(255) NOT NULL,
  `school_name` VARCHAR(127) NOT NULL UNIQUE,
  `created_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`admin_id`)
);
```

**Relationships**: One-to-many parent for classes, subjects, teachers, students, notices, complaints

---

### Table: `classes`
Represents grade levels or class divisions (e.g., "Class 1A", "10-B", "Grade 5").

```sql
CREATE TABLE `classes` (
  `class_id`   INT(11) NOT NULL AUTO_INCREMENT,
  `class_name` VARCHAR(127) NOT NULL,
  `admin_id`   INT(11) NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`class_id`),
  FOREIGN KEY (`admin_id`) REFERENCES `admin` (`admin_id`) ON DELETE CASCADE
);
```

**Relationships**:
- Parent to students and subjects
- Child of admin

---

### Table: `subjects`
Courses or academic subjects taught in classes.

```sql
CREATE TABLE `subjects` (
  `subject_id` INT(11) NOT NULL AUTO_INCREMENT,
  `sub_name`   VARCHAR(127) NOT NULL,
  `sub_code`   VARCHAR(31) NOT NULL,
  `sessions`   INT(11) NOT NULL DEFAULT 1,
  `class_id`   INT(11) NOT NULL,
  `admin_id`   INT(11) NOT NULL,
  `teacher_id` INT(11) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`subject_id`),
  FOREIGN KEY (`class_id`) REFERENCES `classes` (`class_id`) ON DELETE CASCADE,
  FOREIGN KEY (`admin_id`) REFERENCES `admin` (`admin_id`) ON DELETE CASCADE,
  FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`teacher_id`)
);
```

**Fields**:
- `sub_name`: Subject name (e.g., "Mathematics")
- `sub_code`: Subject code (e.g., "MATH-01")
- `sessions`: Number of sessions/periods per week
- `teacher_id`: Assigned teacher (optional, can be NULL)

**Relationships**:
- Parent to exam_results and student_attendance
- Child of classes and admin
- References teachers

---

### Table: `teachers`
Teacher accounts with credentials and class assignments.

```sql
CREATE TABLE `teachers` (
  `teacher_id` INT(11) NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(127) NOT NULL,
  `email`      VARCHAR(255) NOT NULL UNIQUE,
  `password`   VARCHAR(255) NOT NULL,
  `admin_id`   INT(11) NOT NULL,
  `class_id`   INT(11) DEFAULT NULL,
  `subject_id` INT(11) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`teacher_id`),
  FOREIGN KEY (`admin_id`) REFERENCES `admin` (`admin_id`) ON DELETE CASCADE,
  FOREIGN KEY (`class_id`) REFERENCES `classes` (`class_id`)
);
```

**Relationships**:
- Child of admin and classes
- Referenced by subjects (one teacher teaches multiple subjects)

---

### Table: `students`
Student accounts with class assignments and credentials.

```sql
CREATE TABLE `students` (
  `student_id` INT(11) NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(127) NOT NULL,
  `roll_num`   INT(11) NOT NULL,
  `email`      VARCHAR(255) DEFAULT NULL,
  `password`   VARCHAR(255) NOT NULL,
  `class_id`   INT(11) NOT NULL,
  `admin_id`   INT(11) NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`student_id`),
  FOREIGN KEY (`class_id`) REFERENCES `classes` (`class_id`) ON DELETE CASCADE,
  FOREIGN KEY (`admin_id`) REFERENCES `admin` (`admin_id`) ON DELETE CASCADE
);
```

**Fields**:
- `roll_num`: Student roll number within the class
- `email`: Student email (optional)

**Relationships**:
- Parent to exam_results, student_attendance, complaints
- Child of classes and admin

---

### Table: `notices`
School announcements visible to all teachers and students.

```sql
CREATE TABLE `notices` (
  `notice_id` INT(11) NOT NULL AUTO_INCREMENT,
  `title`     VARCHAR(255) NOT NULL,
  `details`   TEXT NOT NULL,
  `date`      DATE NOT NULL,
  `admin_id`  INT(11) NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`notice_id`),
  FOREIGN KEY (`admin_id`) REFERENCES `admin` (`admin_id`) ON DELETE CASCADE
);
```

**Fields**:
- `title`: Notice title/headline
- `details`: Full notice content
- `date`: Notice publication date

**Relationships**:
- Child of admin

---

### Table: `complaints`
Student grievances and complaints filed with administration.

```sql
CREATE TABLE `complaints` (
  `complaint_id` INT(11) NOT NULL AUTO_INCREMENT,
  `student_id`   INT(11) NOT NULL,
  `complaint`    TEXT NOT NULL,
  `date`         DATE NOT NULL,
  `admin_id`     INT(11) NOT NULL,
  `created_at`   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`complaint_id`),
  FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE,
  FOREIGN KEY (`admin_id`) REFERENCES `admin` (`admin_id`) ON DELETE CASCADE
);
```

**Fields**:
- `complaint`: Complaint description/details
- `date`: Complaint filing date

**Relationships**:
- Child of both students and admin

---

### Table: `exam_results`
Student marks and academic performance per subject.

```sql
CREATE TABLE `exam_results` (
  `id`              INT(11) NOT NULL AUTO_INCREMENT,
  `student_id`      INT(11) NOT NULL,
  `subject_id`      INT(11) NOT NULL,
  `marks_obtained`  DECIMAL(6,2) NOT NULL DEFAULT 0,
  `admin_id`        INT(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_result` (`student_id`, `subject_id`),
  FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE,
  FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`subject_id`) ON DELETE CASCADE
);
```

**Fields**:
- `marks_obtained`: Decimal field for precise mark recording (e.g., 85.5)
- UNIQUE constraint ensures one result per student per subject

**Relationships**:
- Child of students and subjects

---

### Table: `student_attendance`
Attendance records with subject-specific tracking.

```sql
CREATE TABLE `student_attendance` (
  `id`         INT(11) NOT NULL AUTO_INCREMENT,
  `student_id` INT(11) NOT NULL,
  `subject_id` INT(11) NOT NULL,
  `date`       DATE NOT NULL,
  `status`     ENUM('Present','Absent') NOT NULL,
  `admin_id`   INT(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_attendance` (`student_id`, `subject_id`, `date`),
  FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE,
  FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`subject_id`) ON DELETE CASCADE
);
```

**Fields**:
- `status`: ENUM restricted to 'Present' or 'Absent'
- UNIQUE constraint prevents duplicate attendance entries
- One record per student per subject per date

**Relationships**:
- Child of students and subjects

---

## Security Considerations

### Password Security
- Passwords hashed using bcrypt with cost factor 10
- Default seed passwords:
  - Admin: `Admin@123`
  - Teacher: `Teacher@123`
  - Student: `Student@123`
- **IMPORTANT**: Change all default passwords in production

### SQL Security
- PDO with prepared statements prevent SQL injection
- Input validation and sanitization recommended
- Database user permissions should be restricted

### Session Security
- Session-based authentication
- Each page checks `inc/auth.php` for valid session
- Role-based access control enforced at page level

### Data Protection
- Foreign key constraints ensure referential integrity
- Cascade delete for related records
- Unique constraints on email and school_name

---

## Common Workflows

### Adding a Student
1. Admin logs in → Dashboard
2. Navigate to "Students" → Click "Add Student"
3. Fill form: Name, Roll Number, Email, Password, Class
4. Submit → Redirected to student list with success message

### Marking Attendance
1. Teacher logs in → Dashboard
2. Navigate to "Attendance" → Select Date
3. For each student, mark Present/Absent per subject
4. Submit → Attendance record created in database

### Viewing Student Performance
1. Student logs in → Dashboard
2. Navigate to "Marks" to see exam results
3. Navigate to "Attendance" to check presence
4. Dashboard shows average marks and attendance percentage

### Posting a Notice
1. Admin logs in → Dashboard
2. Navigate to "Notices" → Click "Post Notice"
3. Enter Title, Details, and Date
4. Submit → Notice visible to all teachers and students

---

## Future Enhancement Possibilities

1. **Parent Portal**: Allow parents to view student progress
2. **Email Notifications**: Automated emails for notices and events
3. **Fee Management**: Billing and payment tracking
4. **Library Management**: Book inventory and borrowing system
5. **Sports & Activities**: Track extracurricular participation
6. **Advanced Analytics**: Performance graphs and reports
7. **Mobile App**: Native mobile application for better accessibility
8. **Two-Factor Authentication**: Enhanced security
9. **Audit Logging**: Track all user actions
10. **Multi-School Support**: Manage multiple schools from one instance

---

## Troubleshooting

### Database Connection Error
- Verify `DB_connection.php` has correct credentials
- Check MySQL server is running
- Ensure database `sms2_db` exists

### Login Issues
- Clear browser cookies and cache
- Verify email exists in appropriate table
- Check password is correct
- Ensure hashed password in database is valid

### Session Expiration
- Check session timeout settings in PHP
- Verify `session_start()` is called at top of pages
- Check `inc/auth.php` is properly included

### Permission Denied
- Verify user role matches page requirements
- Check session variables are set correctly
- Verify user_id exists in database

---

## License & Credits

**School Management System v2.0**
- Converted from MERN stack to PHP/MySQL
- Built with Bootstrap 5.3.0 and Font Awesome 6.4.0
- Uses PDO for database abstraction
- Designed for educational institutions

---

*Last Updated: 2026-06-24*
