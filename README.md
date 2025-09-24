# Laravel Task Manager Web App - Documentation

A simple and modern task management application built with Laravel, allowing users to manage their own tasks securely with a clean, responsive UI.

---

### Features
- User registration and authentication (Laravel Breeze)
- Create, read, update, and delete tasks
- Task status management: pending / done
- Secure, user-specific task access
- Responsive UI with Bootstrap and Tailwind CSS

---

### Requirements
- PHP 8.1 or higher
- Composer
- MySQL / SQLite
- Node.js & npm (for compiling frontend assets, if needed)

---

### Installation

1. **Clone the repository:**
    ```bash
    git clone <your-repository-url>
    cd laravel-task-manager
    ```

2. **Install dependencies:**
    ```bash
    composer install
    npm install
    ```

3. **Copy the environment file:**
    ```bash
    cp .env.example .env
    ```

4. **Generate application key:**
    ```bash
    php artisan key:generate
    ```

5. **Configure your database in `.env`:**
    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=laravel_task_manager
    DB_USERNAME=root
    DB_PASSWORD=
    ```

6. **Run migrations:**
    ```bash
    php artisan migrate
    ```

7. **Compile frontend assets (optional if using Tailwind via Vite):**
    ```bash
    npm run dev
    ```

8. **Start the development server:**
    ```bash
    php artisan serve
    ```
    Visit [http://localhost:8000](http://localhost:8000) in your browser.

---

### Screenshots

#### Welcome Page
![Welcome Page Screenshot](screenshots/welcome.png)

#### Dashboard
![Dashboard Screenshot](screenshots/dashboard.png)


---

### Usage

- Register a new account or login with existing credentials.
- Navigate to the Dashboard to view your tasks.
- Click **Add New Task** to create a task.
- Use **Edit** or **Delete** buttons to update or remove tasks.
- Tasks are only visible to their respective owners.

---

### Security Features

- User authentication via Laravel Breeze.
- Task ownership verification using policies.
- CSRF protection built into forms.
- SQL injection prevention using Eloquent ORM.
- Secure routes for task CRUD operations.

---

### License

This code was created as part of a technical assessment for Devtrex and is not intended for public use or distribution.

Copyright © 2025 Suranga Prabash
