# CEB Trainee Attendance System (PHP with Composer)

The **CEB Trainee Attendance System** is a PHP-based web application developed to digitize trainee attendance management at the **Ceylon Electricity Board (CEB)**. It enables administrators to manage trainee records, mark daily attendance, and generate attendance reports through a simple and efficient web interface.

## Features

- Trainee management
- Daily attendance marking
- Attendance report generation
- User-friendly web interface
- MySQL database integration

## Technologies Used

- PHP
- MySQL
- HTML
- CSS
- JavaScript
- Composer

## Prerequisites

Before running the project, ensure you have the following installed:

- PHP 7.4 or later
- Composer
- MySQL/MariaDB
- Apache Server (XAMPP, WAMP, or Laragon recommended)

## Installation

### 1. Clone the repository

```bash
git clone https://github.com/devshi2x/cebtraineeattendancesystem_php.git
cd cebtraineeattendancesystem_php
```

### 2. Install Composer dependencies

Run the following command from the project root:

```bash
composer install
```

This will install all required PHP packages listed in `composer.json`.

### 3. Move the project

Place the project inside your web server directory.

Examples:

- **XAMPP:** `htdocs/`
- **WAMP:** `www/`
- **Laragon:** `www/`

Example path:

```
C:\xampp\htdocs\cebtraineeattendancesystem_php
```

### 4. Create the database

Open **phpMyAdmin** (or your preferred MySQL client) and create a new database named:

```
newattendance
```

> **Important:** The database name must be **newattendance**.

### 5. Import the database

Import the following SQL file into the **newattendance** database:

```
database/newattendance.sql
```

### 6. Configure the database connection

Open:

```
src/includes/connection.php
```

Update your MySQL credentials if necessary.

Example:

```php
$host = "localhost";
$user = "root";
$password = "";
$database = "newattendance";
```

> Ensure the database name remains **newattendance**.

### 7. Run the application

Start **Apache** and **MySQL** from your local server.

Then open your browser and navigate to:

```
http://localhost/ceb-trainee-attendance-system
```

Replace the folder name if you renamed the project.

---

## Project Structure

```
├── database/
│   └── newattendance.sql
├── src/
│   ├── includes/
│   │   └── connection.php
│   └── ...
├── vendor/
├── composer.json
├── composer.lock
├── assets/
├── index.php
└── README.md
```

## Configuration

- **Database SQL file**

```
database/newattendance.sql
```

- **Database connection**

```
src/includes/connection.php
```

- **Required database name**

```
newattendance
```

## Composer

If dependencies need to be reinstalled, simply run:

```bash
composer install
```

If you add or update dependencies in the future, run:

```bash
composer update
```


## Disclaimer

This project was developed for educational and demonstration portfolio purposes only. It does not contain any proprietary source code, confidential information, or internal data belonging to the Ceylon Electricity Board (CEB). 
Any names or references to CEB are used solely to describe the intended use case of the application and do not imply official endorsement or affiliation.
