# Laravel Task Manager

## Project Overview

Laravel Task Manager is a simple web-based task management system developed using the Laravel Framework. The system allows users to create, update, delete, and manage tasks efficiently using category relationships and dynamic task status management.

The project demonstrates the implementation of CRUD operations, database relationships, validation, request queries, and conditional Blade rendering.

---

## Features

- Create Tasks
- Edit Tasks
- Delete Tasks
- Task Categorization
- Pending and Completed Task Sections
- Toggle Task Status
- Category Filtering
- Due Date Validation
- Overdue Task Highlighting
- Responsive Bootstrap User Interface

---

## Technologies Used

- Laravel Framework
- PHP
- MySQL
- Bootstrap 5
- XAMPP
- Visual Studio Code

---

# Installation Guide

## Step 1 — Clone the Repository

```bash
git clone <repository-link>
```

---

## Step 2 — Open the Project Folder

```bash
cd task-manager
```

---

## Step 3 — Install Dependencies

Install all required Laravel dependencies using Composer:

```bash
composer install
```

---

## Step 4 — Create the Environment File

Copy the `.env.example` file and rename it to:

```text
.env
```

---

## Step 5 — Configure the Environment

Open the `.env` file and update the database configuration:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=
```

---

## Step 6 — Generate the Application Key

```bash
php artisan key:generate
```

---

## Step 7 — Run Database Migrations

```bash
php artisan migrate
```

This command creates the required database tables including:

- tasks
- categories
- users
- cache
- jobs

---

## Step 8 — Seed the Database

After migrations, insert sample categories into the `categories` table using phpMyAdmin.

Open:

```text
http://localhost/phpmyadmin
```

Open the `laravel` database and insert the following records into the `categories` table:

| id | name |
|----|------|
| 1 | Work |
| 2 | Personal |
| 3 | Study |

These categories are used when creating tasks.

---

## Step 9 — Run the Laravel Development Server

```bash
php artisan serve
```

---

## Step 10 — Open the Application

Open your browser and visit:

```text
http://127.0.0.1:8000
```

---

# Database Summary

The system uses a one-to-many relationship between the `categories` table and the `tasks` table.

## Relationship Explanation

- One category can contain many tasks.
- Each task belongs to one category.

The `tasks` table contains the foreign key:

```text
category_id
```

which references the:

```text
id
```

column from the `categories` table.

This relationship allows tasks to be grouped and filtered by category within the system.

---

# System Features

## Workspace

The workspace displays tasks separated into:

- Pending Tasks
- Completed Tasks

This improves task organization and usability.

---

## Task Management

Users can:

- Create Tasks
- Edit Tasks
- Delete Tasks

using Laravel CRUD operations.

---

## Task Status Management

Tasks can dynamically switch between:

- Pending
- Completed

using the Complete and Undo buttons.

---

## Conditional Blade Rendering

The system uses Laravel Blade conditional rendering to:

- Display different task statuses
- Highlight overdue tasks
- Strike through completed tasks
- Dynamically change action buttons

---

## Request Queries and Filtering

The system includes category filtering functionality using Laravel request queries.

Users can:

- Filter tasks by category
- Reset filters dynamically

---

## Validation

The system validates:

- Required task titles
- Valid categories
- Future due dates only

This prevents invalid task entries.

---

# Author

Malicdem, Rodelyn D.
BSIT WMT 3-1