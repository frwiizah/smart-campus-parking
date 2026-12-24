# Smart Campus Parking and Time-Limit Management System

A web-based parking management system developed using Laravel for UiTM campus environments. The system helps manage parking availability, monitor parking sessions, enforce parking time limits, and handle parking compounds and payments.

## Project Overview

Smart Campus Parking is designed to provide a more organised and efficient parking management experience for students, staff, guests, and administrators.

The system provides separate interfaces and functionalities based on user roles.

## User Roles

- **Student** – Register, log in, view parking availability, start and manage parking sessions, request parking extensions, and view payment records.
- **Staff** – Access parking services with staff-specific parking time limits.
- **Guest** – Access guest parking features through the guest access flow.
- **Administrator** – Manage parking lots, monitor parking sessions, review extension requests, manage compounds and payments, monitor simulated CCTV information, and generate reports.

## Main Features

### User Management
- Student and staff registration using institutional email addresses.
- Role-based access for students, staff, guests, and administrators.
- User profile and password management.
- Forgot password functionality for student and staff accounts.

### Parking Management
- View parking lot availability.
- Monitor parking lot statuses.
- Start and end parking sessions.
- View parking session history.
- Apply different parking time limits based on user roles.

### Parking Extension
- Submit parking extension requests.
- Allow administrators to approve or reject extension requests.
- Display extension request status.

### Parking Compound and Payment
- Manage parking compounds.
- Calculate compound charges based on configured parking rates.
- Provide a simulated online payment interface.
- View payment records.

### CCTV Monitoring
- Display simulated CCTV camera information.
- View camera status, including online and maintenance states.
- Provide a monitoring interface without requiring actual CCTV hardware integration.

### Reports
- View parking management reports.
- Generate and export reports for administrative use.

## Parking Time Rules

The system uses different parking time limits according to user roles.

| User Role | Parking Duration |
|-----------|-----------------:|
|  Student  |    360 minutes   |
|   Staff   |    480 minutes   |
|   Guest   |    360 minutes   |

Additional parking rules include a grace period and a configurable extension limit.

## Technology Stack

- **Backend:** PHP, Laravel 13
- **Frontend:** HTML, CSS, JavaScript, Bootstrap 5, Blade
- **Database:** MySQL
- **Development Environment:** Laragon
- **Code Editor:** Visual Studio Code
- **Package Management:** Composer and NPM

## System Requirements

- PHP 8.4 or compatible version supported by the project
- Composer
- Node.js and NPM
- MySQL
- Laragon
- Google Chrome or another modern web browser

## Installation and Setup

Follow these steps to run the project on a local machine.

### 1. Clone the Repository

```bash
git clone https://github.com/YOUR-USERNAME/smart-campus-parking.git
```

Move into the project directory:

```bash
cd smart-campus-parking
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Set Up Environment Configuration

Copy `.env.example` and rename the copy to `.env`.

Configure the database settings in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=smart_campus_parking
DB_USERNAME=root
DB_PASSWORD=
```

Update the database credentials according to your local MySQL configuration.

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Install Frontend Dependencies

```bash
npm install
```

Build the frontend assets:

```bash
npm run build
```

### 6. Set Up the Database

Create a MySQL database named `smart_campus_parking`.

Run the migrations:

```bash
php artisan migrate
```

If the project includes seeders for demo data, run:

```bash
php artisan db:seed
```

### 7. Run the Application

Start the application using Laragon or the Laravel development server.

For Laragon, place the project folder inside its `www` directory, start Apache and MySQL, and access the project through its configured local virtual host.

## Important Notes

- The `.env` file contains local environment configuration and must not be uploaded to a public GitHub repository.
- The `vendor` and `node_modules` directories are dependency folders and should be generated using Composer and NPM.
- CCTV monitoring is a simulation and is not connected to physical CCTV cameras.
- The payment interface is a simulated payment feature and does not process actual banking transactions.
- This project is developed for academic and educational purposes.

## Project Purpose

This project demonstrates the development of a web-based campus parking management system using Laravel, MySQL, and Bootstrap. It aims to support parking administration, improve parking session monitoring, and provide structured management of campus parking activities.