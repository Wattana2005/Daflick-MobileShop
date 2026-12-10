
# Daflick MobileShop

## Project Overview

Daflick MobileShop is a web-based Point of Sale (POS) and store management system designed for mobile phone and accessories stores.

The application supports daily store operations, including sales transactions, product and inventory management, customer loyalty points, and sales reporting.

This project was developed as an academic project at Mahanakorn University of Technology in 2025.

## Features

- **Dashboard:** Displays an overview of sales and important store information.
- **Point of Sale (POS):** Processes sales transactions and calculates discounts and VAT.
- **Product Management:** Supports adding, editing, deleting, and managing product information.
- **Inventory Management:** Manages product stock and availability.
- **Customer Management:** Stores customer information and manages loyalty points.
- **Sales Reports:** Provides sales summaries and report generation.
- **Report Export:** Supports Excel exports and PDF document generation.
- **Authentication:** Provides login, registration, password reset, and profile management.

## Tech Stack

| Category | Technologies |
| --- | --- |
| Backend | PHP, Laravel 12 |
| Frontend | Blade, Tailwind CSS, Alpine.js |
| Database | MySQL / SQLite |
| Build Tool | Vite |
| Report Export | Laravel Excel, DomPDF |
| Version Control | Git, GitHub |

## Project Structure

```text
Daflick-MobileShop/
├── app/          # Application logic, controllers, and models
├── config/       # Application configuration
├── database/     # Migrations, factories, and seeders
├── public/       # Public assets
├── resources/    # Blade templates and frontend resources
├── routes/       # Application routes
├── storage/      # Application storage
├── tests/        # Test files
├── composer.json
├── package.json
└── .env.example
```

## Getting Started

### Prerequisites

- PHP 8.2 or later
- Composer
- Node.js and npm
- MySQL or SQLite
- Git

### Installation

1. Clone the repository.

```bash
git clone https://github.com/Wattana2005/Daflick-MobileShop.git
cd Daflick-MobileShop
```

2. Install project dependencies.

```bash
composer install
npm install
```

3. Create the environment configuration file.

For Windows:

```bash
copy .env.example .env
```

For macOS or Linux:

```bash
cp .env.example .env
```

4. Generate the application key.

```bash
php artisan key:generate
```

5. Create a MySQL database and configure the database connection in the `.env` file.

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=daflick_mobileshop
DB_USERNAME=root
DB_PASSWORD=
```

Update the database credentials according to your local environment.

Alternatively, SQLite can be used by following the default configuration in `.env.example` and creating the SQLite database file.

6. Run database migrations.

```bash
php artisan migrate
```

7. Create the public storage link.

```bash
php artisan storage:link
```

8. Start the frontend development server.

```bash
npm run dev
```

9. Open another terminal and start the Laravel development server.

```bash
php artisan serve
```

10. Open the application in your browser.

```text
http://127.0.0.1:8000
```

## Learning Outcomes

This project provided practical experience in:

- Web application development using Laravel.
- Database design and management.
- CRUD operations and MVC architecture.
- User authentication and sales transaction processing.
- Report generation and data export.

## Project Information

- Project Type: Academic Project
- Year: 2025
- University: Mahanakorn University of Technology

## GitHub

Wattana Kongthong

https://github.com/Wattana2005
