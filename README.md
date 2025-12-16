# Event & Room Management System (ERMS)

A comprehensive Laravel-based web application for managing room reservations, event scheduling, and staff assignments with role-based access control.

## 📋 Project Overview

The Event & Room Management System (ERMS) is a full-featured web application designed to streamline the process of booking rooms for events, managing approvals, and coordinating staff assignments. Built with Laravel 10 and featuring a clean, modern interface powered by Tailwind CSS.

### Key Features

- 🔐 **Role-Based Access Control (RBAC)** - Four distinct user roles with specific permissions
- 📅 **Smart Conflict Detection** - Real-time AJAX validation to prevent double-bookings
- 👥 **Multi-Role Dashboard** - Customized interfaces for Admin, Manager, Employee, and User
- ✅ **Approval Workflow** - Manager review and approval system for reservations
- 👷 **Staff Assignment** - Assign employees to approved events
- 📊 **Comprehensive Reporting** - Statistics and schedule overview for all roles
- 🎨 **Modern UI** - Clean, responsive design with Tailwind CSS

## 🏗️ System Architecture

### User Roles & Capabilities

#### 1️⃣ Admin
- Full system access and configuration
- Manage rooms (Create, Read, Update, Delete)
- Manage users and assign roles
- View system-wide statistics
- Monitor all reservations

#### 2️⃣ Manager
- Review and process reservation requests
- Approve or decline reservations with notes
- Assign employees to approved events
- View master schedule of all events
- Dashboard with pending requests overview

#### 3️⃣ User (Regular Employee/Student)
- Create new room reservation requests
- View their reservation history
- Real-time conflict detection when booking
- Track status (Pending/Approved/Declined)
- Cancel pending requests

#### 4️⃣ Employee (Technical Staff)
- View assigned tasks and events
- See today's assignments highlighted
- Access event details and special requirements
- View organizer contact information

## 🛠️ Technology Stack

- **Framework:** Laravel 10.x
- **PHP Version:** 8.1 or higher
- **Authentication:** Laravel Breeze
- **Authorization:** Spatie Laravel Permission
- **Database:** MySQL 8.0+
- **Frontend:** Blade Templates + Tailwind CSS
- **Build Tool:** Vite
- **Package Manager:** Composer & NPM

## 📦 Installation Guide

### Prerequisites

Before you begin, ensure you have the following installed:
- PHP 8.1 or higher
- Composer 2.x
- Node.js 16.x or higher & NPM
- MySQL 8.0 or higher
- Git

### Step 1: Clone the Repository

```bash
git clone https://github.com/sdad0o/The-Event-Room-Management-System.git testEventManagment
cd testEventManagment
```

### Step 2: Install PHP Dependencies

```bash
composer install
```

### Step 3: Install Node Dependencies

```bash
npm install
```

### Step 4: Environment Configuration

1. Copy the example environment file:
```bash
cp .env.example .env
```

2. Generate application key:
```bash
php artisan key:generate
```

3. Configure your database in `.env`:
```env
APP_NAME="Event & Room Management System"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=erms
DB_USERNAME=root
DB_PASSWORD=your_password_here
```

### Step 5: Create Database

Create a MySQL database named `erms`:

```sql
CREATE DATABASE erms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Or use your preferred database name (update `DB_DATABASE` in `.env` accordingly).

### Step 6: Run Migrations & Seeders

```bash
php artisan migrate:fresh --seed
```

This will:
- Create all necessary database tables
- Set up roles (Admin, Manager, Employee, User)
- Create default user accounts for testing

### Step 7: Build Frontend Assets

For development with hot reload:
```bash
npm run dev
```

For production:
```bash
npm run build
```

### Step 8: Start the Application

```bash
php artisan serve
```

The application will be available at: **http://127.0.0.1:8000**

## 🔑 Default Login Credentials

After running the seeders, you can log in with these accounts:

| Role | Email | Password | Access Level |
|------|-------|----------|--------------|
| **Admin** | admin@erms.com | password123 | Full system access |
| **Manager** | manager@erms.com | password123 | Approve reservations, assign staff |
| **Employee** | employee@erms.com | password123 | View assigned tasks |
| **User** | user@erms.com | password123 | Create reservations |

⚠️ **Important:** Change these credentials in production!

## 🚀 Quick Start Guide

### Creating Your First Reservation

1. **Login as User:**
   - Navigate to http://127.0.0.1:8000
   - Login with `user@erms.com` / `password123`

2. **Create a Reservation:**
   - Click "New Reservation" in the navigation
   - Select a room, date, and time
   - Fill in event details
   - Watch for real-time conflict detection
   - Submit the request

3. **Approve the Reservation (as Manager):**
   - Logout and login as `manager@erms.com`
   - Go to "Pending Requests"
   - Review the reservation details
   - Approve with optional notes
   - Go to "Approved" tab
   - Assign an employee to the event

4. **View Assignment (as Employee):**
   - Logout and login as `employee@erms.com`
   - View "My Schedule"
   - See the assigned task with all details

## 📁 Project Structure

```
testEventManagment/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # Admin module controllers
│   │   │   ├── Manager/        # Manager module controllers
│   │   │   ├── User/           # User module controllers
│   │   │   └── Employee/       # Employee module controllers
│   │   └── Middleware/
│   │       └── RedirectBasedOnRole.php
│   └── Models/
│       ├── Room.php            # Room model with amenities
│       ├── Reservation.php     # Reservation with conflict detection
│       └── User.php            # User model with roles
├── database/
│   ├── migrations/
│   │   ├── create_rooms_table.php
│   │   ├── create_reservations_table.php
│   │   └── create_permission_tables.php
│   └── seeders/
│       ├── RolePermissionSeeder.php
│       └── DatabaseSeeder.php
├── resources/
│   └── views/
│       ├── admin/              # Admin views
│       ├── manager/            # Manager views
│       ├── user/               # User views
│       ├── employee/           # Employee views
│       └── layouts/
│           └── navigation.blade.php
├── routes/
│   └── web.php                 # All application routes
├── .env.example                # Environment template
├── composer.json               # PHP dependencies
├── package.json                # Node dependencies
└── README.md                   # This file
```

## 🎯 Core Features Explained

### 1. Conflict Detection System

The system prevents double-bookings using a sophisticated algorithm:

**Server-Side Validation:**
```php
// Checks if (Start_A < End_B) AND (End_A > Start_B)
Reservation::hasConflict($roomId, $date, $startTime, $endTime)
```

**Client-Side Validation:**
- Real-time AJAX requests as user types
- 500ms debounce to reduce server load
- Visual feedback with green checkmark or red error
- Submit button disabled if conflict detected

### 2. Role-Based Routing

Routes are protected by middleware to ensure users only access authorized pages:

```php
// Example: Only managers can access these routes
Route::middleware(['auth', 'role:Manager'])->prefix('manager')->group(function () {
    Route::get('/reservations/pending', [ReservationManagementController::class, 'pending']);
    Route::post('/reservations/{reservation}/approve', [ReservationManagementController::class, 'approve']);
    // ...
});
```

### 3. Reservation Workflow

```
User Creates Request → Pending Status
         ↓
Manager Reviews → Approve/Decline with Notes
         ↓
    Approved → Assign Employee
         ↓
Employee Views Assignment → Completes Task
```

## 🔧 Development Commands

### Clear Caches
```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

### Reset Database
```bash
php artisan migrate:fresh --seed
```

### Run Tests (if configured)
```bash
php artisan test
```

### Build for Production
```bash
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## 🐛 Troubleshooting

### Database Connection Error
- Ensure MySQL is running
- Verify credentials in `.env`
- Check if database exists

### Permission Errors
```bash
php artisan config:clear
php artisan cache:clear
composer dump-autoload
```

### Views Not Updating
```bash
php artisan view:clear
```

### Styles Not Loading
- Make sure `npm run dev` is running (development)
- Or run `npm run build` (production)

### Middleware Not Working
```bash
php artisan route:clear
```

## 📊 Database Schema

### Main Tables

**rooms**
- id, name, location, capacity, amenities (JSON), timestamps

**reservations**
- id, user_id, room_id, event_date, start_time, end_time
- event_title, event_description, special_needs
- status (pending/approved/declined)
- manager_id, manager_notes, assigned_employee_id, timestamps

**users**
- id, name, email, password, timestamps

**roles & permissions** (Spatie Package)
- roles, permissions, model_has_roles, model_has_permissions, role_has_permissions

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📝 License

This project is open-source and available under the [MIT License](LICENSE).

## 👨‍💻 Author

Developed as a comprehensive event and room management solution.

## 🙏 Acknowledgments

- Laravel Framework
- Laravel Breeze
- Spatie Laravel Permission
- Tailwind CSS
- The Laravel Community

## 📞 Support

For issues, questions, or suggestions:
- Create an issue in the repository
- Contact the development team

---

**Version:** 1.0.0  
**Last Updated:** December 2025

Made with ❤️ using Laravel by Sdad0o
