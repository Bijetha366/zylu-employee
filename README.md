# Zylu Employee Management System - Backend Admin Panel

A Laravel-based backend admin panel for comprehensive employee data management with complete CRUD operations.

## Admin Panel Features

- **Employee CRUD Operations**: Create, Read, Update, Delete employee records
- **Data Management**: Manage comprehensive employee information
- **Profile Management**: Upload and manage employee profile images
- **Status Management**: Track active/inactive employee status
- **Rating System**: Employee performance rating (1-10)
- **Gender Tracking**: Employee gender information
- **Company Details**: Track company names and addresses
- **API Endpoints**: RESTful API for mobile application integration

## Employee Data Fields

The admin panel manages the following employee information:

- **employee_id**: Unique employee identifier (string, unique)
- **name**: Employee full name (string, required)
- **email**: Employee email address (email, unique, required)
- **phone_number**: Contact number (string, unique, required)
- **is_active**: Employee status (boolean, default: false)
- **rating**: Performance rating (integer, 1-10, optional)
- **joining_date**: Date of joining the company (date, optional)
- **gender**: Employee gender (enum: male/female/other, nullable)
- **profile**: Profile image upload (image file, optional)
- **address**: Residential address (text, nullable)
- **company_name**: Current company/department (string, nullable)
- **password**: Account password (default: 'password')

## System Requirements

- **PHP**: >= 8.1
- **Composer**: Latest version
- **MySQL/MariaDB**: >= 5.7
- **Web Server**: Apache/Nginx

## Backend Setup Guide

### 1. Database Setup

#### Step 1: Create Database in phpMyAdmin
1. Open phpMyAdmin in your browser
2. Click on "New" in the left sidebar
3. Enter database name: `zylu_employee`
4. Click "Create"

#### Step 2: Configure Environment
Copy and configure the environment file:

```bash
cp .env.example .env
```

Edit the `.env` file and update your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=zylu_employee
DB_USERNAME=root
DB_PASSWORD=your_mysql_password
```

#### Step 3: Generate Application Key
```bash
php artisan key:generate
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Database Migration

#### Run Migrations to Create Tables
```bash
php artisan migrate
```

This will create the following tables:
- `users` - Main employee data table
- `failed_jobs` - Failed job queue table
- `password_resets` - Password reset tokens
- `personal_access_tokens` - API authentication tokens

#### Migration Files Created:
- `0001_01_01_000000_create_users_table.php` - Main users table
- `2026_02_24_162742_add_gender_to_users_table.php` - Gender column addition

### 4. Seed Initial Data

#### Run Database Seeder
```bash
php artisan db:seed
```

The seeder will populate the database with:
- **20 Sample Employees** with realistic data including:
  - Random employee IDs (EMP00001 to EMP00020)
  - Realistic names and emails
  - Phone numbers
  - Random gender assignments (male/female/other)
  - Various company names and addresses
  - Different employee ratings (1-10)
  - Active/inactive status
  - Sample joining dates
  - Default password: 'password'

#### Seeder File:
- `database/seeders/UserSeeder.php` - Sample employee data generation

### 5. Storage Setup

#### Create Storage Link for Profile Images
```bash
php artisan storage:link
```

This creates the necessary symbolic link for profile image uploads:
- Links `public/storage` to `storage/app/public`
- Enables profile image storage in `storage/app/public/profiles/`

### 6. Start the Application

#### Development Server
```bash
php artisan serve
```

**Admin Panel URL**: `http://localhost:8000`

#### Alternative Port
```bash
php artisan serve --port=8080
```

## Admin Panel Access & Routes

### Main Routes
- **Home/Users List**: `http://localhost:8000/` (redirects to users)
- **Users Index**: `http://localhost:8000/users`
- **Create User**: `http://localhost:8000/users/create`
- **Edit User**: `http://localhost:8000/users/{id}/edit`
- **View User**: `http://localhost:8000/users/{id}`
- **Delete User**: `http://localhost:8000/users/{id}` (DELETE method)

### API Routes (for Mobile App)
- **Base URL**: `http://localhost:8000/api/mobile`
- **GET Users**: `/api/mobile/users?page=1&per_page=10`
- **GET User**: `/api/mobile/users/{id}`
- **Search Users**: `/api/mobile/search?q={query}`

## Employee Management Operations

### 1. Create Employee
1. Navigate to `http://localhost:8000/users/create`
2. Fill in required fields:
   - Employee ID (unique)
   - Name
   - Email (unique)
   - Phone Number (unique)
3. Fill optional fields:
   - Gender (dropdown: male/female/other)
   - Address
   - Company Name
   - Joining Date
   - Rating (1-10)
   - Active Status (checkbox)
   - Profile Image (file upload)
4. Click "Create User"

### 2. View Employee List
1. Navigate to `http://localhost:8000/users`
2. View paginated employee list (15 per page)
3. Sorted by Employee ID (ascending)
4. Table columns: Profile, Employee ID, Name, Email, Phone, Gender, Company, Status, Rating, Actions

### 3. Edit Employee
1. From users list, click "Edit" on any employee
2. Update any field as needed
3. Profile image can be replaced
4. Click "Update User"

### 4. View Employee Details
1. From users list, click "Show" on any employee
2. View complete employee information
3. Profile image displayed with all details

### 5. Delete Employee
1. From users list, click "Delete" on any employee
2. Confirm deletion
3. Profile image file is also deleted

## Database Structure

### Users Table Schema
```sql
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `employee_id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `profile` varchar(255) DEFAULT NULL,
  `phone_number` varchar(255) NOT NULL,
  `address` text,
  `company_name` varchar(255) DEFAULT NULL,
  `joining_date` date DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '0',
  `rating` int DEFAULT NULL,
  `gender` enum('male','female','other') DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_employee_id_unique` (`employee_id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_phone_number_unique` (`phone_number`)
);
```

## Backend Controllers & Logic

### UserController Methods
- `index()` - Display paginated users list
- `create()` - Show create user form
- `store(Request $request)` - Save new user
- `show(User $user)` - Display user details
- `edit(User $user)` - Show edit form
- `update(Request $request, User $user)` - Update user
- `destroy(User $user)` - Delete user
- `search(Request $request)` - Search users API

### Validation Rules
- **Required**: employee_id, name, email, phone_number
- **Unique**: employee_id, email, phone_number
- **Optional**: profile, address, company_name, joining_date, rating, gender
- **File**: profile (image, max 2MB, jpeg/png/jpg/gif)

## Common Backend Commands

### Database Commands
```bash
# Run all migrations
php artisan migrate

# Fresh migration with seeding
php artisan migrate:fresh --seed

# View migration status
php artisan migrate:status

# Rollback last migration
php artisan migrate:rollback

# Create new migration
php artisan make:migration create_table_name
```

### Seeder Commands
```bash
# Run all seeders
php artisan db:seed

# Run specific seeder
php artisan db:seed --class=UserSeeder

# Create new seeder
php artisan make:seeder NewSeeder
```

### Cache Commands
```bash
# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Cache configuration for production
php artisan config:cache
php artisan route:cache
```

### Storage Commands
```bash
# Create storage link
php artisan storage:link

# Clear storage cache
php artisan storage:clear
```

## Troubleshooting

### Common Issues & Solutions

#### Migration Issues
```bash
# If migration fails, try fresh migration
php artisan migrate:fresh --seed
```

#### Permission Issues
```bash
# Set proper permissions
chmod -R 775 storage/
chmod -R 775 bootstrap/cache/
```

#### Storage Link Issues
```bash
# Recreate storage link
php artisan storage:link
```

#### Composer Issues
```bash
# Update dependencies
composer update
# Install dependencies
composer install
```

### Error Messages & Solutions

1. **"Database connection failed"**
   - Check .env database credentials
   - Ensure MySQL service is running
   - Verify database exists

2. **"Storage directory not writable"**
   - Run storage:link command
   - Set proper permissions

3. **"Migration table already exists"**
   - Run `php artisan migrate:fresh`

## File Structure (Backend)

```
zylu_employee/
├── app/
│   ├── Http/Controllers/
│   │   └── UserController.php      # Main CRUD logic
│   └── Models/
│       └── User.php                 # User model with fillable fields
├── database/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   └── 2026_02_24_162742_add_gender_to_users_table.php
│   └── seeders/
│       └── UserSeeder.php           # Sample data generation
├── resources/
│   └── views/
│       └── users/                   # Blade templates
│           ├── index.blade.php      # Users list view
│           ├── create.blade.php     # Create form
│           ├── edit.blade.php       # Edit form
│           └── show.blade.php       # User details view
├── routes/
│   ├── web.php                      # Web routes (CRUD)
│   └── api.php                      # API routes (mobile)
├── storage/
│   └── app/public/profiles/         # Profile image storage
└── .env                            # Environment configuration
```

## Security Considerations

- **Default Password**: All seeded users use 'password'
- **File Uploads**: Profile images validated (max 2MB, image types only)
- **Input Validation**: All form inputs validated
- **CSRF Protection**: Enabled by default
- **SQL Injection**: Prevented by Eloquent ORM

---

**Note**: This backend system provides complete CRUD operations for employee management and serves as the data source for mobile applications via RESTful API endpoints.
