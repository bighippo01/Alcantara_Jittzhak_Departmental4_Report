# Public Mural Condition Monitoring System

## Project Description
A Laravel web application for managing public mural inspection records. Administrators can add, view, edit, delete, and generate reports of mural inspections.

## Requirements
- PHP 8.3 or higher
- Composer
- MySQL
- XAMPP
- Node.js and npm

## 1. Database Configuration

1. Start Apache and MySQL in XAMPP.
2. Open phpMyAdmin: `http://localhost/phpmyadmin`
3. Create a database named `mural_db`.
4. Open the `.env` file in the Laravel project.
5. Update the database settings:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mural_db
DB_USERNAME=root
DB_PASSWORD=
```

Save the file.

## 2. Install Dependencies

Open a terminal in the project folder and run:

```bash
composer install
npm install
npm run build
```

Install the PDF and Excel packages if they are not already installed:

```bash
composer require barryvdh/laravel-dompdf
composer require maatwebsite/excel
```

## 3. Run Migrations and Seeders

Run the database migrations:

```bash
php artisan migrate
```

Run the seeders to create the administrator account and sample inspection records:

```bash
php artisan db:seed
```

The seeder creates eight sample mural inspection records.

## 4. Start the Application

Run:

```bash
php artisan serve
```

Open your browser and visit:

`http://127.0.0.1:8000`

The application will redirect you to the login page.

## 5. Administrator Login

**Email:** admin@gmail.com

**Password:** admin123

## 6. Main Features
- Administrator login and logout
- Add, view, edit, and delete mural inspections
- Automatic follow-up priority calculation
- Inspection reports and filters
- PDF and Excel report downloads
- Dashboard navigation

## Notes
- Make sure Apache and MySQL are running before starting the application.
- Do not run `php artisan migrate:fresh` unless you intend to delete existing database tables and records.
- Keep your