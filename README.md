# Roomly | E-Office Meeting Room Booking System

## Description

**Roomly** is a web-based Meeting Room Booking System built using the Laravel 12 framework with Inertia.js and Vue.js as a frontend SPA (Single Page Application). This application is designed to digitally manage the meeting room booking process in corporate or office environments (e-office). Key features include check-ins via QR Codes, automated email notifications, and auto-cancellation of unconfirmed bookings.

The system supports two user roles — **Admin** and **Staff** — secured by custom role-based access control middleware to segregate privileges for specific features.

---

## System Overview

| Item              | Detail                                          |
| ----------------- | ----------------------------------------------- |
| Framework         | Laravel 12                                      |
| PHP Version       | ^8.2                                            |
| Database          | MySQL (default), SQLite/PostgreSQL supported     |
| Authentication    | Session-based (Laravel built-in, `web` guard)   |
| Queue Driver      | Database                                        |
| Cache Driver      | Database                                        |
| Session Driver    | Database                                        |
| Storage           | Local & Public disk (S3 supported)              |
| Frontend          | Vue.js 3 + Inertia.js v2 + TailwindCSS v4       |
| SSR               | Inertia SSR (enabled)                           |
| Timezone          | Asia/Makassar (WITA)                            |
| Testing           | Pest PHP v4                                     |

---

## Key Features

- **Authentication & Registration** — Secure Login, Registration, Email Verification, Password Reset, and Password Confirmation.
- **Role-Based Access Control** — Segregated roles (`admin` and `staff`) managed via custom `role` middleware.
- **Meeting Room Management** — Complete CRUD operations for meeting rooms (Admin only).
- **QR Code Generation** — Auto-generates high-quality QR Code SVGs for each meeting room.
- **Booking Management** — Create, edit, change status, and delete room bookings.
- **Overlap Detection** — Automatically validates and prevents scheduling conflicts for the same room.
- **Auto Check-in** — Automatically marks a booking as checked-in if it is created ≤15 minutes before the start time.
- **My Bookings** — A personalized dashboard for users to track their bookings with date filters.
- **Email Notifications** — Sends stylized booking confirmation emails using Markdown Mailables.
- **Auto-Cancel Booking** — Automatic background scheduler cancels unconfirmed bookings via an Artisan Command.
- **User Management** — CRUD operations for user accounts including role assignments (Admin only).
- **Interactive Dashboard** — Displays daily booking statistics (total rooms, rooms in use, checked-in, and cancelled).
- **Profile & Settings** — Update user profile information, update passwords, and toggle appearance settings (dark/light/system).
- **QR Code Check-in** — Scan room QR codes to check in for active booking sessions.

---

## Backend Architecture

```mermaid
graph TD
    Client["Client (Browser)"]
    Inertia["Inertia.js Middleware"]
    WebMW["Web Middleware Stack"]
    RoleMW["Role Middleware"]
    AuthMW["Auth Middleware"]
    Controllers["Controllers"]
    Models["Eloquent Models"]
    DB["MySQL Database"]
    Mail["Mail Service"]
    QR["QR Code Generator"]
    Scheduler["Task Scheduler"]
    Queue["Queue Worker"]

    Client -->|HTTP Request| WebMW
    WebMW --> Inertia
    Inertia --> AuthMW
    AuthMW --> RoleMW
    RoleMW --> Controllers
    Controllers --> Models
    Models --> DB
    Controllers --> Mail
    Controllers --> QR
    Scheduler -->|Every Minute| Queue
    Queue -->|Cancel Unconfirmed| Models
```

### Application Architecture

Roomly utilizes a Laravel **Monolithic MVC** architecture, enhanced with Inertia.js serving as a bridge between the Laravel backend and the Vue.js SPA frontend:

1. **Request Layer** — Incoming HTTP requests enter through the standard Laravel web middleware stack.
2. **Middleware Layer** — Handles request processing via custom and built-in middleware: `HandleAppearance`, `HandleInertiaRequests`, `AddLinkHeadersForPreloadedAssets`, along with `auth`, `verified`, and `role`.
3. **Controller Layer** — Standard controllers directly execute business logic (no Service/Repository pattern implemented).
4. **Model Layer** — Eloquent ORM maps relationships and manages database queries.
5. **View Layer** — Inertia.js renders client-side Vue.js SPA components dynamically.
6. **Background Processing** — Task Scheduler and Queue Workers run tasks such as auto-cancelling unconfirmed bookings.

---

## Directory Structure

```text
app/
├── Console/
│   └── Commands/
│       └── CancelUnconfirmedBookings.php   # Artisan command to auto-cancel bookings
├── Http/
│   ├── Controllers/
│   │   ├── Auth/                           # Authentication controllers (Login, Register, etc.)
│   │   │   ├── AuthenticatedSessionController.php
│   │   │   ├── ConfirmablePasswordController.php
│   │   │   ├── EmailVerificationNotificationController.php
│   │   │   ├── EmailVerificationPromptController.php
│   │   │   ├── NewPasswordController.php
│   │   │   ├── PasswordResetLinkController.php
│   │   │   ├── RegisteredUserController.php
│   │   │   └── VerifyEmailController.php
│   │   ├── Settings/                       # User settings controllers
│   │   │   ├── PasswordController.php
│   │   │   └── ProfileController.php
│   │   ├── BookingController.php           # CRUD + booking status management
│   │   ├── Controller.php                  # Base controller
│   │   ├── RoomController.php              # CRUD room + QR code management
│   │   ├── UserBookingController.php       # User's personal booking list
│   │   └── UserController.php              # CRUD user management (Admin)
│   ├── Middleware/
│   │   ├── HandleAppearance.php            # Shares the appearance cookie with views
│   │   ├── HandleInertiaRequests.php       # Share Inertia global data (auth, ziggy, flash)
│   │   └── RoleMiddleware.php              # Role-based access control
│   └── Requests/
│       ├── Auth/
│       │   └── LoginRequest.php            # Login validation & rate limiting
│       └── Settings/
│           └── ProfileUpdateRequest.php    # Profile update validation
├── Mail/
│   └── BookingConfirmationMail.php         # Markdown mailable for booking confirmations
├── Models/
│   ├── Booking.php                         # Booking model
│   ├── Notification.php                    # Notification log model
│   ├── Room.php                            # Meeting room model
│   └── User.php                            # User model with role field
└── Providers/
    └── AppServiceProvider.php              # Primary application Service Provider

bootstrap/
├── app.php                                 # App bootstrap & middleware registration
└── providers.php                           # Service provider registry

config/                                     # Application configuration files
database/
├── factories/                              # Model factories for testing
├── migrations/                             # Database schema migration files
└── seeders/                                # Database seeders

resources/
├── css/                                    # Stylesheets
├── js/                                     # Vue.js frontend (Inertia pages & components)
└── views/
    ├── app.blade.php                       # Root Blade template for Inertia
    └── emails/booking/
        └── confirmation.blade.php          # Email template for booking confirmation

routes/
├── auth.php                                # Authentication routes
├── console.php                             # Console commands & task scheduler
├── settings.php                            # User settings routes
└── web.php                                 # Main web routes (booking, room, user)
```

### Folder Breakdown

| Directory | Purpose |
| --------- | ------- |
| `app/Console/Commands/` | Custom Artisan commands for background processes |
| `app/Http/Controllers/` | Core controllers containing primary business logic |
| `app/Http/Controllers/Auth/` | Out-of-the-box Laravel authentication controllers |
| `app/Http/Controllers/Settings/` | Controllers for handling profile updates and password resets |
| `app/Http/Middleware/` | Custom middleware for roles, Inertia data sharing, and theme appearance |
| `app/Http/Requests/` | Form Requests containing input validation rules |
| `app/Mail/` | Mailable classes configured for email dispatches |
| `app/Models/` | Eloquent Models containing relationships and accessors |
| `app/Providers/` | Service Providers booting application components |
| `bootstrap/` | Application booting configurations and middleware stacks |
| `config/` | Application configuration files (app, database, queue, mail, etc.) |
| `database/migrations/` | Migration files establishing the database schema |
| `database/seeders/` | Database seeders generating initial/mock data |
| `database/factories/` | Factory structures yielding mock models for testing |
| `resources/views/emails/` | Markdown Blade templates utilized for email dispatches |
| `routes/` | Route files separated by architectural concerns |

---

## Installation

### Prerequisites

- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL Server
- Git

### Clone the Repository

```bash
git clone <repository-url>
cd Roomly
```

### Install PHP Dependencies

```bash
composer install
```

### Install Node.js Dependencies

```bash
npm install
```

### Environment Configuration

```bash
cp .env.example .env
```

### Generate Application Key

```bash
php artisan key:generate
```

### Configure the Database

Open the `.env` file and adjust your database connection parameters:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=e_office
DB_USERNAME=root
DB_PASSWORD=
```

### Run Migrations

```bash
php artisan migrate
```

### Seed the Database

```bash
php artisan db:seed
```

Seeding creates a default Admin user:
- **Email:** `admin@mail.com`
- **Password:** `admin123`
- **Role:** `admin`

### Link Public Storage

```bash
php artisan storage:link
```

### Run the Development Servers

```bash
# Option 1: Run all services concurrently (PHP server, Queue worker, Vite)
composer dev

# Option 2: Run services manually in separate terminals
php artisan serve          # Backend web server
php artisan queue:listen   # Queue worker process
npm run dev                # Vite development server
```

### Run with Server-Side Rendering (Optional)

```bash
composer dev:ssr
```

---

## Environment Variables

| Variable                       | Description                                        | Default Value            |
| ------------------------------ | -------------------------------------------------- | ------------------------ |
| `APP_NAME`                     | The name of the application                        | `Roomly \| E-Office App` |
| `APP_ENV`                      | Environment setting (local/production/staging)     | `local`                  |
| `APP_DEBUG`                    | Debug mode toggle                                  | `true`                   |
| `APP_URL`                      | Base URL of the application                        | `http://localhost`       |
| `APP_KEY`                      | Application encryption key (auto-generated)        | —                        |
| `APP_LOCALE`                   | Default application locale                         | `en`                     |
| `APP_FALLBACK_LOCALE`          | Fallback locale                                    | `en`                     |
| `APP_FAKER_LOCALE`             | Locale for Faker data generation                   | `en_US`                  |
| `APP_MAINTENANCE_DRIVER`       | Maintenance mode driver                            | `file`                   |
| `PHP_CLI_SERVER_WORKERS`       | Number of PHP CLI server workers                   | `4`                      |
| `BCRYPT_ROUNDS`                | Number of rounds for bcrypt hashing                | `12`                     |
| `LOG_CHANNEL`                  | Default logging channel                            | `stack`                  |
| `LOG_STACK`                    | Logging channels configuration                     | `single`                 |
| `LOG_DEPRECATIONS_CHANNEL`     | Channel to log deprecation warnings                | `null`                   |
| `LOG_LEVEL`                    | Minimum log level threshold                        | `debug`                  |
| `DB_CONNECTION`                | Database connection driver                         | `mysql`                  |
| `DB_HOST`                      | Database host server                               | `127.0.0.1`              |
| `DB_PORT`                      | Database host port                                 | `3306`                   |
| `DB_DATABASE`                  | Name of the database                               | `e_office`               |
| `DB_USERNAME`                  | Database username                                  | `root`                   |
| `DB_PASSWORD`                  | Database password                                  | —                        |
| `SESSION_DRIVER`               | Session storage driver                             | `database`               |
| `SESSION_LIFETIME`             | Session lifetime duration in minutes               | `120`                    |
| `SESSION_ENCRYPT`              | Session payload encryption toggle                  | `false`                  |
| `BROADCAST_CONNECTION`         | Broadcasting connection driver                     | `log`                    |
| `FILESYSTEM_DISK`              | Default filesystem disk                            | `local`                  |
| `QUEUE_CONNECTION`             | Queue runner driver                                | `database`               |
| `CACHE_STORE`                  | Caching storage driver                             | `database`               |
| `REDIS_HOST`                   | Redis server host                                  | `127.0.0.1`              |
| `REDIS_PASSWORD`               | Redis server password                              | `null`                   |
| `REDIS_PORT`                   | Redis server port                                  | `6379`                   |
| `MAIL_MAILER`                  | Primary mailer driver                              | `log`                    |
| `MAIL_HOST`                    | SMTP server host address                           | `127.0.0.1`              |
| `MAIL_PORT`                    | SMTP server port                                   | `2525`                   |
| `MAIL_USERNAME`                | SMTP username                                      | `null`                   |
| `MAIL_PASSWORD`                | SMTP password                                      | `null`                   |
| `MAIL_FROM_ADDRESS`            | Default sender email address                       | `hello@example.com`      |
| `MAIL_FROM_NAME`               | Default sender name                                | `${APP_NAME}`            |
| `AWS_ACCESS_KEY_ID`            | AWS Access Key ID (S3)                             | —                        |
| `AWS_SECRET_ACCESS_KEY`        | AWS Secret Access Key (S3)                         | —                        |
| `AWS_DEFAULT_REGION`           | Default AWS Region                                 | `us-east-1`              |
| `AWS_BUCKET`                   | AWS S3 Bucket Name                                 | —                        |
| `VITE_APP_NAME`                | Application title shared with Vite                 | `${APP_NAME}`            |

---

## Database Schema

### `users` Table

| Column              | Type                        | Description                                 |
| ------------------- | --------------------------- | ------------------------------------------- |
| `id`                | `bigint unsigned` (PK, AI)  | Primary key                                 |
| `name`              | `varchar(255)`              | Full name of the user                       |
| `email`             | `varchar(255)` (UNIQUE)     | User email address (used for credentials)   |
| `email_verified_at` | `timestamp` (NULLABLE)      | Timestamp indicating when email was verified|
| `password`          | `varchar(255)`              | Bcrypt hashed password                      |
| `role`              | `enum('admin','staff')`     | Access role, default: `staff`               |
| `remember_token`    | `varchar(100)` (NULLABLE)   | Authentication remember me token            |
| `created_at`        | `timestamp`                 | Creation timestamp                          |
| `updated_at`        | `timestamp`                 | Last update timestamp                       |

### `rooms` Table

| Column       | Type                       | Description                                 |
| ------------ | -------------------------- | ------------------------------------------- |
| `id`         | `bigint unsigned` (PK, AI) | Primary key                                 |
| `name`       | `varchar(255)`             | Name of the meeting room                    |
| `capacity`   | `integer`                  | Maximum attendee capacity                   |
| `location`   | `varchar(255)` (NULLABLE)  | Location details of the room                |
| `qr_path`    | `varchar(255)` (NULLABLE)  | Path mapping the SVG QR Code inside storage |
| `created_at` | `timestamp`                | Creation timestamp                          |
| `updated_at` | `timestamp`                | Last update timestamp                       |

### `bookings` Table

| Column              | Type                                      | Description                                             |
| ------------------- | ----------------------------------------- | ------------------------------------------------------- |
| `id`                | `bigint unsigned` (PK, AI)                | Primary key                                             |
| `user_id`           | `bigint unsigned` (FK → `users.id`)       | FK mapping the booking creator, ON DELETE CASCADE       |
| `room_id`           | `bigint unsigned` (FK → `rooms.id`)       | FK mapping the selected room, ON DELETE CASCADE         |
| `participants_count` | `integer`                                 | Total participants, default: `1`                        |
| `participants`      | `text`                                    | List/names of attendees (string)                        |
| `meeting_name`      | `text`                                    | Title or purpose of the meeting                         |
| `start_time`        | `datetime`                                | Meeting start date and time                             |
| `end_time`          | `datetime`                                | Meeting end date and time                               |
| `status`            | `enum('booked','cancelled','checked_in')` | Current booking state, default: `booked`                |
| `check_in_time`     | `datetime` (NULLABLE)                     | Actual time check-in occurred                           |
| `created_at`        | `timestamp`                               | Creation timestamp                          |
| `updated_at`        | `timestamp`                               | Last update timestamp                       |

### `notifications` Table

| Column       | Type                                     | Description                                           |
| ------------ | ---------------------------------------- | ----------------------------------------------------- |
| `id`         | `bigint unsigned` (PK, AI)               | Primary key                                           |
| `user_id`    | `bigint unsigned` (FK → `users.id`)      | FK referencing target user, ON DELETE CASCADE         |
| `booking_id` | `bigint unsigned` (FK → `bookings.id`)   | FK referencing relevant booking, ON DELETE CASCADE    |
| `type`       | `enum('reminder','info','cancel')`       | Notification type flag, default: `info`               |
| `message`    | `text`                                   | Message contents                                      |
| `sent_at`    | `datetime` (NULLABLE)                    | Dispatch timestamp                                    |
| `created_at` | `timestamp`                              | Creation timestamp                          |
| `updated_at` | `timestamp`                              | Last update timestamp                       |

### `password_reset_tokens` Table

| Column       | Type                    | Description                              |
| ------------ | ----------------------- | ---------------------------------------- |
| `email`      | `varchar(255)` (PK)    | Primary key matching user email address  |
| `token`      | `varchar(255)`         | Hashed reset token                       |
| `created_at` | `timestamp` (NULLABLE) | Token generation timestamp               |

### `sessions` Table

| Column          | Type                       | Description                              |
| --------------- | -------------------------- | ---------------------------------------- |
| `id`            | `varchar(255)` (PK)       | Unique session identifier                |
| `user_id`       | `bigint unsigned` (INDEX)  | Associated user identifier (nullable)    |
| `ip_address`    | `varchar(45)` (NULLABLE)   | User client IP address                   |
| `user_agent`    | `text` (NULLABLE)          | User client browser details              |
| `payload`       | `longtext`                 | Serialized session variables             |
| `last_activity` | `integer` (INDEX)          | Last active activity timestamp           |

### `cache` & `cache_locks` Tables

| Column       | Type                  | Description                              |
| ------------ | --------------------- | ---------------------------------------- |
| `key`        | `varchar(255)` (PK)  | Primary cache key identifier             |
| `value`      | `mediumtext`          | Cached value payload                     |
| `expiration` | `integer`             | UNIX expiration timestamp                |

### Queue Tables: `jobs`, `job_batches`, `failed_jobs`

Standard Laravel schema definitions housing pending, batched, and failed asynchronous queue jobs.

### Entity Relationship Diagram

```mermaid
erDiagram
    users ||--o{ bookings : "has many"
    users ||--o{ notifications : "has many"
    rooms ||--o{ bookings : "has many"
    bookings ||--o{ notifications : "has many"

    users {
        bigint id PK
        varchar name
        varchar email UK
        timestamp email_verified_at
        varchar password
        enum role
        varchar remember_token
        timestamp created_at
        timestamp updated_at
    }

    rooms {
        bigint id PK
        varchar name
        integer capacity
        varchar location
        varchar qr_path
        timestamp created_at
        timestamp updated_at
    }

    bookings {
        bigint id PK
        bigint user_id FK
        bigint room_id FK
        integer participants_count
        text participants
        text meeting_name
        datetime start_time
        datetime end_time
        enum status
        datetime check_in_time
        timestamp created_at
        timestamp updated_at
    }

    notifications {
        bigint id PK
        bigint user_id FK
        bigint booking_id FK
        enum type
        text message
        datetime sent_at
        timestamp created_at
        timestamp updated_at
    }
```

---

## Eloquent Models

### User

- **Table:** `users`
- **Implements:** `MustVerifyEmail`
- **Traits:** `HasFactory`, `Notifiable`
- **Fillable Fields:** `name`, `email`, `password`, `role`
- **Hidden Fields:** `password`, `remember_token`
- **Casts:**
  - `email_verified_at` → `datetime`
  - `password` → `hashed`
- **Relationships:**
  - `bookings()` → HasMany `Booking`
  - `notifications()` → HasMany `Notification`

### Booking

- **Table:** `bookings`
- **Traits:** `HasFactory`
- **Fillable Fields:** `user_id`, `room_id`, `participants_count`, `participants`, `meeting_name`, `start_time`, `end_time`, `status`, `check_in_time`
- **Casts:**
  - `start_time` → `datetime`
  - `end_time` → `datetime`
- **Appends:** `meeting_date`, `start_hour`, `end_hour`
- **Relationships:**
  - `user()` → BelongsTo `User`
  - `room()` → BelongsTo `Room`
  - `notifications()` → HasMany `Notification`
- **Accessors:**
  - `getMeetingDateAttribute()` → Returns `Y-m-d` extracted from `start_time`
  - `getStartHourAttribute()` → Returns `H:i` formatted start time
  - `getEndHourAttribute()` → Returns `H:i` formatted end time

### Room

- **Table:** `rooms`
- **Traits:** `HasFactory`
- **Fillable Fields:** `name`, `capacity`, `location`, `qr_path`
- **Relationships:**
  - `bookings()` → HasMany `Booking`

### Notification

- **Table:** `notifications`
- **Traits:** `HasFactory`
- **Fillable Fields:** `user_id`, `booking_id`, `type`, `message`, `sent_at`
- **Relationships:**
  - `user()` → BelongsTo `User`
  - `booking()` → BelongsTo `Booking`

---

## API / Route Documentation

> **Note:** Because this application uses Inertia.js, all routes function as standard **web routes** (not stateless REST APIs). Controllers return responses using `Inertia::render()`, which renders Vue.js components directly in the browser.

---

### Authentication Module

#### Register

```http
GET /register
```

- **Controller Action:** `RegisteredUserController@create`
- **Middleware:** `guest`
- **Response:** Renders the `auth/Register` component page.

```http
POST /register
```

- **Controller Action:** `RegisteredUserController@store`
- **Middleware:** `guest`
- **Validation Rules:**
  - `name` — required, string, max:255
  - `email` — required, string, lowercase, email, max:255, unique:users
  - `password` — required, confirmed, Password::defaults()
- **Business Logic:** Creates a new user record → Fires the `Registered` event → Automatically logs in the user → Redirects to the dashboard.
- **Response:** Redirects to `/dashboard`.

---

#### Login

```http
GET /login
```

- **Controller Action:** `AuthenticatedSessionController@create`
- **Middleware:** `guest`
- **Response:** Renders the `auth/Login` page including `canResetPassword` and `status` properties.

```http
POST /login
```

- **Controller Action:** `AuthenticatedSessionController@store`
- **Middleware:** `guest`
- **Request Class:** `LoginRequest`
- **Validation Rules:**
  - `email` — required, string, email
  - `password` — required, string
- **Rate Limiting:** Maximum 5 attempts, throttle key calculated using `email|ip_address`.
- **Business Logic:** Authenticates credentials → Regenerates session key → Redirects to the intended URL.
- **Response:** Redirects to `/dashboard`.

---

#### Logout

```http
POST /logout
```

- **Controller Action:** `AuthenticatedSessionController@destroy`
- **Middleware:** `auth`
- **Business Logic:** Logs out the web guard session → Invalidates active session data → Regenerates CSRF token.
- **Response:** Redirects to `/`.

---

#### Forgot Password

```http
GET /forgot-password
```

- **Controller Action:** `PasswordResetLinkController@create`
- **Middleware:** `guest`
- **Response:** Renders the forgot password utility page.

```http
POST /forgot-password
```

- **Controller Action:** `PasswordResetLinkController@store`
- **Middleware:** `guest`
- **Response:** Dispatches a password reset link email.

---

#### Reset Password

```http
GET /reset-password/{token}
```

- **Controller Action:** `NewPasswordController@create`
- **Middleware:** `guest`
- **Response:** Renders the password reset form with the reset token.

```http
POST /reset-password
```

- **Controller Action:** `NewPasswordController@store`
- **Middleware:** `guest`
- **Response:** Updates password and redirects the user to the login screen.

---

#### Email Verification

```http
GET /verify-email
```

- **Controller Action:** `EmailVerificationPromptController`
- **Middleware:** `auth`
- **Response:** Renders the email verification prompt view.

```http
GET /verify-email/{id}/{hash}
```

- **Controller Action:** `VerifyEmailController`
- **Middleware:** `auth`, `signed`, `throttle:6,1`
- **Response:** Verifies email completion and redirects.

```http
POST /email/verification-notification
```

- **Controller Action:** `EmailVerificationNotificationController@store`
- **Middleware:** `auth`, `throttle:6,1`
- **Response:** Resends the email verification link.

---

#### Confirm Password

```http
GET /confirm-password
```

- **Controller Action:** `ConfirmablePasswordController@show`
- **Middleware:** `auth`

```http
POST /confirm-password
```

- **Controller Action:** `ConfirmablePasswordController@store`
- **Middleware:** `auth`, `throttle:6,1`

---

### Dashboard Module

#### Dashboard (Booking List)

```http
GET /dashboard
```

- **Controller Action:** `BookingController@list`
- **Middleware:** `auth`, `verified`
- **Query Parameters:**
  - `date` (optional) — Filter bookings by date (format: `Y-m-d`)
- **Response Properties:**
  - `bookings` — Paginated bookings list (10/page) eager-loading the `user` and `room`, sorted by `start_time` DESC.
  - `rooms` — List of all available rooms.
  - `filters` — Active query filters (`date`, `participants_count`).
  - `stats` — Current date analytics:
    - `totalRooms` — Total rooms.
    - `usedRooms` — Total active bookings scheduled today.
    - `checkedIn` — Today's checked-in sessions.
    - `cancelled` — Today's cancelled bookings.

---

### Booking Module

#### Create Booking Page

```http
GET /booking/create
```

- **Controller Action:** `BookingController@create`
- **Middleware:** `auth`, `verified`
- **Response:** Renders the meeting room booking creation form.

---

#### Store Booking

```http
POST /booking/post
```

- **Controller Action:** `BookingController@store`
- **Middleware:** `auth`, `verified`
- **Validation Rules:**
  - `room_id` — required, exists:rooms,id
  - `participants_count` — required, integer, min:1
  - `participants` — required, string
  - `meeting_name` — required, string
  - `start_time` — required, date
  - `end_time` — required, date, after:start_time
- **Business Logic:**
  1. Validates form input.
  2. Detects schedule overlaps for the selected room (checking for statuses `booked` or `checked_in`).
  3. If conflict exists: returns error `"This room is already booked for the selected time range."`
  4. If `start_time` is ≤ 15 minutes from now: status defaults to `checked_in`, otherwise `booked`.
  5. Saves the booking record.
  6. Dispatches a confirmation email (`BookingConfirmationMail`) to the user.
- **Response:** Redirects back with a success message.

---

#### Update Booking

```http
PUT /booking/update/{id}
```

- **Controller Action:** `BookingController@update`
- **Middleware:** `auth`, `verified`
- **Validation Rules:**
  - `room_id` — required, exists:rooms,id
  - `participants_count` — required, integer, min:1
  - `participants` — nullable, string
  - `meeting_name` — nullable, string
  - `start_time` — required, date
  - `end_time` — required, date, after:start_time
  - `status` — required, in:booked,cancelled,checked_in
- **Business Logic:**
  1. Validates form input.
  2. Inspects schedule conflicts (excluding current booking ID).
  3. Auto checks in booking if the start time is ≤ 15 minutes from the current time.
  4. Updates the database record.
  5. If updated status is `booked`: resends the confirmation email.
- **Response:** Redirects back with a success message.

---

#### Update Booking Status

```http
PUT /booking/status/{id}
```

- **Controller Action:** `BookingController@updateStatus`
- **Middleware:** `auth`, `verified`
- **Validation Rules:**
  - `status` — required, in:checked_in,cancelled
- **Business Logic:**
  1. Prevents updating status to `checked_in` if currently set to `cancelled` (prevent status reversion).
  2. Updates the booking status.
- **Response:** Redirects back with success/error session status.

---

#### Delete Booking

```http
DELETE /booking/delete/{id}
```

- **Controller Action:** `BookingController@delete`
- **Middleware:** `auth`, `verified`
- **Response:** The `delete` method is not explicitly defined inside `BookingController` although the route is registered.

---

### User Booking Module

#### My Bookings

```http
GET /user-booking
```

- **Controller Action:** `UserBookingController@index`
- **Middleware:** `auth`, `verified`
- **Query Parameters:**
  - `date` (optional) — Filter list by date
  - `participants_count` (optional) — Filter rooms by minimum capacity requirements
- **Response Properties:**
  - `bookings` — Paginated list of bookings created by the authenticated user (10/page).
  - `rooms` — List of meeting rooms fitting the capacity requirements.
  - `filters` — Active query filters.

---

### Room Module (Admin Only)

#### Room List

```http
GET /room
```

- **Controller Action:** `RoomController@index`
- **Middleware:** `auth`, `verified`, `role:admin`
- **Response Properties:**
  - `rooms` — Paginated list of meeting rooms (10/page) sorted by `created_at` DESC.

---

#### Create Room

```http
POST /room/create
```

- **Controller Action:** `RoomController@post`
- **Middleware:** `auth`, `verified`, `role:admin`
- **Validation Rules:**
  - `name` — required, string, max:255
  - `capacity` — required, integer, min:1
  - `location` — required, string, max:255
- **Business Logic:**
  1. Validates form input.
  2. Saves the new room record.
  3. Generates a 300x300 pixel SVG QR Code using `simplesoftwareio/simple-qrcode`.
  4. Stores the generated QR Code SVG under `storage/app/public/qrcodes/room_{id}.svg`.
  5. Updates the room record's `qr_path` column.
- **Response:** Redirects to `room.index` with a success status.

---

#### Update Room

```http
PUT /room/update/{id}
```

- **Controller Action:** `RoomController@update`
- **Middleware:** `auth`, `verified`, `role:admin`
- **Validation Rules (if not specifically generating QR):**
  - `name` — required, string, max:255
  - `capacity` — required, integer, min:1
  - `location` — required, string, max:255
- **Special Parameter:**
  - `generate_qr` (boolean) — If `true`, recreates the QR Code file only and bypasses updates to room metadata.
- **Response:** Redirects to `room.index` with a success status.

---

#### QR Code Check-in

```http
GET /room/checkin/{room}
```

- **Controller Action:** `RoomController@scanQR`
- **Middleware:** `auth`, `verified`, `role:admin`
- **Business Logic:**
  1. Inspects active bookings (status `booked`) for this room.
  2. Confirms the booking is scheduled to start within ≤ 15 minutes of the current time.
  3. Redirects users to the personal bookings list appending `confirm_id`.
  4. If no eligible booking is found: redirects back with a failure message.
- **Response:** Redirects to `/user-booking?confirm_id={booking_id}`.

---

#### Delete Room

```http
DELETE /room/delete/{id}
```

- **Controller Action:** `RoomController@delete`
- **Middleware:** `auth`, `verified`, `role:admin`
- **Response:** Redirects to `room.index` with a success status.

---

### User Management Module (Admin Only)

#### User List

```http
GET /users
```

- **Controller Action:** `UserController@index`
- **Middleware:** `auth`, `verified`, `role:admin`
- **Response Properties:**
  - `users` — Paginated list of users (10/page) sorted by `created_at` DESC.

---

#### Create User

```http
POST /users/create
```

- **Controller Action:** `UserController@store`
- **Middleware:** `auth`, `verified`, `role:admin`
- **Validation Rules:**
  - `name` — required, string, max:255
  - `email` — required, email, unique:users
  - `password` — required, string, min:6
  - `role` — required, in:staff,admin
- **Business Logic:**
  1. Validates form inputs.
  2. Hashes user password with bcrypt.
  3. Saves the new user account record.
  4. Dispatches the email verification notice.
- **Response:** Redirects to `users.index` with a success status.

---

#### Update User

```http
PUT /users/update/{id}
```

- **Controller Action:** `UserController@update`
- **Middleware:** `auth`, `verified`, `role:admin`
- **Validation Rules:**
  - `name` — required, string, max:255
  - `email` — required, email, unique:users (ignoring current user ID)
  - `password` — nullable, string, min:6
  - `role` — required, in:staff,admin
- **Business Logic:**
  1. Validates form inputs.
  2. Hashes new password if provided, otherwise preserves existing password.
  3. Updates the database record.
  4. If the email address was changed: invalidates `email_verified_at` and resends the email verification link.
- **Response:** Redirects to `users.index` with a success status.

---

#### Delete User

```http
DELETE /users/delete/{id}
```

- **Controller Action:** `UserController@delete`
- **Middleware:** `auth`, `verified`, `role:admin`
- **Response:** Redirects to `users.index` with a success status.

---

### Settings Module

#### Profile

```http
GET /settings/profile
```

- **Controller Action:** `ProfileController@edit`
- **Middleware:** `auth`
- **Response:** Renders `settings/Profile` including variables `mustVerifyEmail` and `status`.

```http
PATCH /settings/profile
```

- **Controller Action:** `ProfileController@update`
- **Middleware:** `auth`
- **Request Class:** `ProfileUpdateRequest`
- **Validation Rules:**
  - `name` — required, string, max:255
  - `email` — required, string, lowercase, email, max:255, unique (ignoring current user ID)
- **Business Logic:** Updates profile metadata → Resets verification status if the email address was modified.

```http
DELETE /settings/profile
```

- **Controller Action:** `ProfileController@destroy`
- **Middleware:** `auth`
- **Validation Rules:**
  - `password` — required, current_password
- **Business Logic:** Logs out active session → Deletes the user record → Invalidates the session.

---

#### Password

```http
GET /settings/password
```

- **Controller Action:** `PasswordController@edit`
- **Middleware:** `auth`

```http
PUT /settings/password
```

- **Controller Action:** `PasswordController@update`
- **Middleware:** `auth`, `throttle:6,1`
- **Validation Rules:**
  - `current_password` — required, current_password
  - `password` — required, Password::defaults(), confirmed

---

#### Appearance

```http
GET /settings/appearance
```

- **Middleware:** `auth`
- **Response:** Renders the `settings/Appearance` view page.

---

## Authentication & Authorization

### Authentication Flow

Roomly uses Laravel's default **session-based authentication** (`web` guard) without utilizing API tokens, Sanctum, Passport, or JWT.

```mermaid
sequenceDiagram
    participant User
    participant Browser
    participant Laravel
    participant Database

    User->>Browser: Enter email & password
    Browser->>Laravel: POST /login (LoginRequest)
    Laravel->>Laravel: Check rate limit (max 5 attempts)
    Laravel->>Database: Auth::attempt(email, password)
    alt Valid credentials
        Database-->>Laravel: User found
        Laravel->>Laravel: Regenerate session ID
        Laravel-->>Browser: Redirect to /dashboard
    else Invalid credentials
        Laravel->>Laravel: RateLimiter::hit()
        Laravel-->>Browser: ValidationException
    end
```

### Registration Flow

```mermaid
sequenceDiagram
    participant User
    participant Laravel
    participant Database
    participant Email

    User->>Laravel: POST /register
    Laravel->>Laravel: Validate inputs (name, email, password)
    Laravel->>Database: User::create()
    Laravel->>Email: Fire Registered event (triggers verification mail)
    Laravel->>Laravel: Auth::login(user)
    Laravel-->>User: Redirect to /dashboard
```

### Role-Based Access Control (RBAC)

RBAC is enforced via custom `RoleMiddleware` checking the `role` enum field on the `users` table:

- **Available Roles:** `admin`, `staff`
- **Default Role:** `staff` (assigned automatically to self-registered users)
- **Middleware Alias:** `role` → `App\Http\Middleware\RoleMiddleware`
- **Implementation:** Apply `Route::middleware('role:admin')` to restrict route access.

**Access Control Matrix:**

| Feature | Admin | Staff |
| ------- | :---: | :---: |
| Dashboard (View bookings) | ✅ | ✅ |
| Create booking | ✅ | ✅ |
| Edit booking | ✅ | ✅ |
| Change booking status | ✅ | ✅ |
| Delete booking | ✅ | ✅ |
| View personal bookings | ✅ | ✅ |
| Meeting room management | ✅ | ❌ |
| User management | ✅ | ❌ |
| QR Code check-in | ✅ | ❌ |
| Profile & Settings | ✅ | ✅ |

### Security Features

- **Password Hashing:** Stored securely via Bcrypt using 12 rounds.
- **Throttling & Rate Limiting:** Enforces limits on login attempts (5 attempts), email verification dispatches (6/minute), and password updates (6/minute).
- **Session Security:** Standardizes cookie values with HTTP-only flags, SameSite set to `lax`, and options for encrypted cookie headers.
- **CSRF Protection:** Integrated natively through global Laravel middleware verification.
- **Email Verification:** Required for application usage (implements `MustVerifyEmail`).
- **Cookie Encryption:** Automatically encrypts cookies except for `appearance` and `sidebar_state` (used for frontend layouts).

---

## Business Workflows

### Meeting Room Booking Workflow

```mermaid
flowchart TD
    A["User logs into system"] --> B["Selects Booking menu"]
    B --> C["Fills booking form (room, time, participants)"]
    C --> D{"Is room available?"}
    D -->|No, conflict detected| E["Show error: Room already booked"]
    E --> C
    D -->|Yes, room is open| F{"Is start_time ≤ 15 minutes from now?"}
    F -->|Yes| G["Status = checked_in (auto check-in)"]
    F -->|No| H["Status = booked"]
    G --> I["Save booking to database"]
    H --> I
    I --> J["Send confirmation email to user"]
    J --> K["User receives email containing confirmation link"]
    K --> L{"Does user click link within 15 mins of start?"}
    L -->|Yes| M["Status updated to checked_in"]
    L -->|No| N["Scheduler auto-cancels booking"]
```

### QR Code Check-in Workflow

```mermaid
flowchart TD
    A["Admin creates meeting room"] --> B["System generates QR Code SVG"]
    B --> C["QR Code stored in public directory"]
    C --> D["User scans QR Code at room location"]
    D --> E{"Is there an active booking for this room?"}
    E -->|Yes| F["Redirect to booking confirmation page"]
    E -->|No| G["Show error: No active booking found"]
    F --> H["User confirms → Status = checked_in"]
```

### Auto-Cancel Booking Workflow

```mermaid
flowchart TD
    A["Scheduler runs every minute"] --> B["Queries bookings with status 'booked'"]
    B --> C{"Is start_time ≤ now + 15 mins?"}
    C -->|Yes| D{"Was booking created ≥ 15 mins before start?"}
    D -->|Yes| E["Change status to 'cancelled'"]
    D -->|No| F["Skip (recently booked, grace period active)"]
    C -->|No| F
    E --> G["Log: Unconfirmed bookings cancelled"]
```

---

## Queues & Background Jobs

### Queue Configuration

| Item | Value |
| ---- | ----- |
| Default Driver | `database` |
| Queue Table | `jobs` |
| Retry After | 90 seconds |
| Failed Jobs Driver | `database-uuids` |
| Failed Jobs Table | `failed_jobs` |
| Batch Table | `job_batches` |

### Scheduled Tasks

| Command | Frequency | Description |
| ------- | --------- | ----------- |
| `app:cancel-unconfirmed-bookings` | Every Minute | Automatically cancels bookings that miss the check-in window. |

### Artisan Commands

| Command | Description |
| ------- | ----------- |
| `app:cancel-unconfirmed-bookings` | Scans for bookings in `booked` status that have passed the check-in time limit (15 minutes prior to start time) and updates their status to `cancelled`. |

### Running the Queue Worker

To run the queue worker locally in development:

```bash
php artisan queue:listen --tries=1
```

For production environments, configure supervisor to run the worker process:

```bash
php artisan queue:work --tries=3 --timeout=90
```

### Running the Scheduler

To run the scheduler locally in development:

```bash
# Development
php artisan schedule:work

# Production (via server crontab)
* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

---

## Events & Listeners

| Event | Listener | Purpose |
| ----- | -------- | ------- |
| `Illuminate\Auth\Events\Registered` | Laravel built-in listener | Triggers the verification email to new user registrations. |
| `Illuminate\Auth\Events\Lockout` | Laravel built-in listener | Logs rate limit lockouts when max login attempts are reached. |

> **Note:** The project uses Laravel's out-of-the-box system events. No custom events or listeners are currently declared.

---

## Email Service

### Mailable Classes

| Mailable | Subject | Template | Purpose |
| -------- | ------- | -------- | ------- |
| `BookingConfirmationMail` | Booking Confirmation Mail | `emails.booking.confirmation` | Sends booking confirmation/receipt to the user. |

### Email Template: Booking Confirmation

Formatted using **Markdown Mailables** (`@component('mail::message')`) and contains:

- Booking Details: Room Name, Date, Time.
- If status is `cancelled`: Includes notice clarifying that the booking has been cancelled.
- If status is `booked`: Renders a CTA button "Confirm My Booking" linking to the validation URL.
- Time Limit Notice: Instructs users that check-in must occur within 15 minutes of the meeting start.

### Mail Configuration

| Item | Default Value |
| ---- | ------------- |
| Default Mailer | `log` (development) |
| SMTP Host | `127.0.0.1` |
| SMTP Port | `2525` |
| From Address | `hello@example.com` |
| From Name | `${APP_NAME}` |

> **Production Setup:** Set `MAIL_MAILER` to `smtp` and provide your production SMTP host details inside the `.env` file.

---

## External Integrations

| Library / Service | Package | Purpose |
| ----------------- | ------- | ------- |
| QR Code Generator | `simplesoftwareio/simple-qrcode ^4.2` | Generates QR Code SVGs for registered rooms. |
| Inertia.js | `inertiajs/inertia-laravel ^2.0` | Bridges the backend Laravel controllers with Vue.js pages. |
| Ziggy | `tightenco/ziggy ^2.4` | Shares Laravel named routes with JavaScript. |
| AWS S3 | Built-in Laravel library | S3 filesystem configuration exists, but is currently unused. |

---

## Storage Architecture

### Disk Configuration

| Disk | Driver | Root Path | Visibility | Purpose |
| ---- | ------ | --------- | ---------- | ------- |
| `local` | local | `storage/app/private` | private | Private system files. |
| `public` | local | `storage/app/public` | public | Public files (QR Codes, uploads). |
| `s3` | s3 | AWS S3 Bucket | — | Cloud storage integration. |

### Upload Operations Workflow

- **QR Code SVGs** are saved under the `public` disk directory: `qrcodes/room_{id}.svg`.
- Accessible publicly via: `{APP_URL}/storage/qrcodes/room_{id}.svg`.
- Requires the public symbolic link: `php artisan storage:link`.

---

## Logging & Monitoring

### Settings

| Item | Value |
| ---- | ----- |
| Default Channel | `stack` |
| Stack Channels | `single` |
| Log Level | `debug` |
| Log Location | `storage/logs/laravel.log` |
| Deprecations Channel | `null` (disabled) |

### Logging Channels

| Channel | Driver | Description |
| ------- | ------ | ----------- |
| `stack` | stack | Aggragates multiple logging outputs. |
| `single` | single | Single rotating log file. |
| `daily` | daily | Standard daily logs rotated every 14 days. |
| `slack` | slack | Posts critical logs to a Slack webhook. |
| `papertrail` | monolog | Sends logs to SyslogUDP handlers. |
| `stderr` | monolog | Outputs straight to stderr streams. |
| `syslog` | syslog | Standard operating system logs. |
| `errorlog` | errorlog | PHP error_log handlers. |
| `null` | monolog | Discards logs via NullHandler. |

### Exception Handling

Standard Laravel exception handling configuration is loaded through `bootstrap/app.php` without custom override handlers:

```php
->withExceptions(function (Exceptions $exceptions) {
    // Default configurations - no custom overrides.
})
```

---

## Deployment Guide

### Manual Linux Server Setup

```bash
# 1. Clone repository
git clone <repository-url> /var/www/roomly
cd /var/www/roomly

# 2. Install dependencies
composer install --optimize-autoloader --no-dev
npm install && npm run build

# 3. Setup environment configuration
cp .env.example .env
php artisan key:generate

# 4. Configure database and email variables
nano .env

# 5. Run migrations and database seeding
php artisan migrate --force
php artisan db:seed --force

# 6. Create public storage link
php artisan storage:link

# 7. Cache configurations for performance optimization
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# 8. Set storage permissions
chown -R www-data:www-data /var/www/roomly
chmod -R 775 storage bootstrap/cache
```

### Docker Setup via Laravel Sail

Development environments can quickly start containers using prepackaged `laravel/sail`:

```bash
# Install PHP packages
composer install

# Spin up Docker containers
./vendor/bin/sail up -d

# Run migrations
./vendor/bin/sail artisan migrate

# Seed mock data
./vendor/bin/sail artisan db:seed
```

### Nginx Server Configuration

```nginx
server {
    listen 80;
    server_name roomly.example.com;
    root /var/www/roomly/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### Supervisor Queue Worker Configuration

```ini
[program:roomly-queue-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/roomly/artisan queue:work database --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/var/www/roomly/storage/logs/queue-worker.log
stopwaitsecs=3600
```

---

## Testing Suite

Roomly utilizes **Pest PHP v4** for backend testing.

### Testing Settings

| Item | Value |
| ---- | ----- |
| Framework | Pest PHP v4 |
| Database Connection | SQLite |
| Database | `:memory:` |
| Cache Store | array |
| Queue Connection | sync |
| Session Driver | array |
| Mail Driver | array |

### Executing Tests

```bash
# Run tests using Composer script alias
composer test

# Run tests via Artisan command
php artisan test

# Filter tests by class
php artisan test --filter=BookingTest
```

---

## Troubleshooting

### 1. QR Code Images Failing to Render

**Symptoms:** QR Code SVG files return a 404 error when loaded.

**Resolution:**
```bash
php artisan storage:link
```
Confirm that the symbolic link pointing from `public/storage` to `storage/app/public` was successfully created.

### 2. Emails Failing to Send

**Symptoms:** Confirmation emails do not arrive after submitting bookings.

**Resolution:**
- Inspect `MAIL_MAILER` settings in `.env`. The default value is `log`, which writes emails to the local log file instead of dispatching them.
- Switch the driver to `smtp` in production and configure your email provider's credentials.
- Read email transaction traces inside `storage/logs/laravel.log`.

### 3. Bookings Failing to Cancel Automatically

**Symptoms:** Bookings remain in `booked` status past their scheduled start times.

**Resolution:**
- Confirm the scheduler process is active: run `php artisan schedule:work` (local dev) or verify system crontab settings (production).
- Verify queue worker services are running: `php artisan queue:listen`.
- Test target command execution manually: `php artisan app:cancel-unconfirmed-bookings`.

### 4. Storage Directory Permission Failures

**Symptoms:** File uploads or QR Code generations throw permission errors.

**Resolution:**
Run the following commands to adjust directory permissions:
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### 5. Deployment 500 Server Errors or Blank Screen

**Symptoms:** White screen of death or 500 Server Error pages post-deployment.

**Resolution:**
Clear cached application states to restore configurations:
```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
composer dump-autoload
```

### 6. Migration Database Errors

**Symptoms:** Running database migrations fails.

**Resolution:**
- Verify your database service is running and credentials inside the `.env` file are accurate.
- Run a fresh migration: `php artisan migrate:fresh` (⚠️ **Warning:** This will drop all tables and delete all data).

### 7. Frontend Asset Loading Failure

**Symptoms:** Web interface is unstyled or scripts fail to load.

**Resolution:**
Ensure Vite is active and serving dependencies:
```bash
npm install
npm run dev
```

---

## Development Recommendations

### Clean Architecture

1. **Service Layer Implementation** — Move database queries and business logic from controllers into dedicated Service classes (e.g., `BookingService`, `RoomService`) to maximize separation of concerns and component testability.
2. **Repository Pattern Implementation** — Abstract database access behind interface-driven Repository layers to simplify mock testing and keep the codebase database-agnostic.
3. **Form Request Standardisation** — Declare dedicated Form Request classes for every controller action instead of validation arrays directly in controller code.

### Security Enhancements

1. **API Rate Limiting** — Define restrictive throttle limits on booking and room resource routes to prevent potential request spam.
2. **Granular Authorization Policies** — Declare Laravel Policy classes to govern CRUD access per resource (e.g. users should only delete/edit bookings they created).
3. **Input Sanitization** — Strip HTML tags and execute XSS sanitization filters on input fields such as `participants` and `meeting_name`.
4. **Soft Deletions** — Implement the `SoftDeletes` Eloquent trait across `User`, `Booking`, and `Room` models to allow audit trails and data recovery.
5. **Comprehensive Audit Logging** — Capture detailed logs capturing user mutations across database tables.

### Performance Optimizations

1. **Database Indexing** — Create indexes on fields commonly queried in filters: `bookings.start_time`, `bookings.status`, and `bookings.room_id`.
2. **Query Cache Strategy** — Cache low-frequency updates, such as room lists, via Redis.
3. **Eager Loading Guardrails** — Enforce eager loading constraints to systematically prevent N+1 query performance problems.

### Scalability Improvements

1. **Redis Queue Driver** — Migrate from standard database queues to a Redis worker instance in production setups.
2. **Redis Cache Driver** — Migrate cache storage to Redis memory structures to reduce database overhead.
3. **Dedicated Infrastructure** — Scale scheduler processes and queue workers onto separate application server instances.

### Feature Enhancements

1. **Real-time Notifications** — Setup WebSocket listeners (Laravel Echo + Pusher/Soketi) for real-time status notifications.
2. **Calendar Syncing** — Integrate Google Calendar or Outlook APIs to push schedules automatically to user calendars.
3. **Recurring Booking Logic** — Add functionality allowing bookings to recur daily, weekly, or monthly.
4. **Interactive Timeline / Availability Calendar** — Build a visual booking calendar layout indicating room availability over a timeline view.
5. **PDF/Excel Reports** — Add capabilities to export usage and room occupancy analytics reports.
