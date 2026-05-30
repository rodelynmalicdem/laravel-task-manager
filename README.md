# Laravel Task Manager

## Setup Instructions

### 1. Clone the Repository

```bash
git clone <repository-link>
```

### 2. Open the Project Folder

```bash
cd task-manager
```

### 3. Install Dependencies

Install all required Laravel dependencies using Composer:

```bash
composer install
```

### 4. Create the Environment File

Copy the `.env.example` file and rename it to:

```text
.env
```

### 5. Configure the Environment

Open the `.env` file and update the database configuration:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Generate the Application Key

```bash
php artisan key:generate
```

### 7. Run Database Migrations

```bash
php artisan migrate
```

### 8. Seed the Database

Run the database seeder to insert the default categories:

```bash
php artisan db:seed
```

The seeder will create the following categories:

* Work
* Personal
* Study

### 9. Start the Development Server

```bash
php artisan serve
```

### 10. Access the Application

Open your browser and visit:

```text
http://127.0.0.1:8000
```

---

## Database Summary

The application uses a one-to-many relationship between the `categories` table and the `tasks` table.

### Relationship

* One category can have many tasks.
* Each task belongs to one category.

The `tasks` table contains a foreign key named `category_id` that references the `id` column of the `categories` table.

This relationship allows tasks to be organized, displayed, and filtered according to their assigned category.

### Tables

#### categories

| Column     |
| ---------- |
| id         |
| name       |
| created_at |
| updated_at |

#### tasks

| Column      |
| ----------- |
| id          |
| title       |
| description |
| status      |
| due_date    |
| category_id |
| created_at  |
| updated_at  |

The `category_id` field in the `tasks` table links each task to a specific category.

---

# Author

Malicdem, Rodelyn D.
BSIT WMT 3-1