# Task Manager

A task/todo management app built with Laravel 12, Vue 3, and Inertia.js v2.

## Tech Stack

- **Backend:** Laravel 12, PHP 8.2+
- **Frontend:** Vue 3, Tailwind CSS v4, Vite 7
- **Bridge:** Inertia.js v2
- **Database:** SQLite
- **Docker:** Custom Dockerfile + docker-compose

## Getting Started

### Local Development

```bash
composer setup       # Install deps, generate key, migrate, build frontend
composer dev         # Start Laravel server, queue worker, and Vite dev server
```

Visit `http://localhost:8000`

### Docker

```bash
docker-compose up --build
```

- App: `http://localhost:8000`
- Vite dev server: `http://localhost:5173`

### Seed Sample Data

```bash
php artisan db:seed
```

Creates a test user and 10 sample tasks.

## Features

- **Dashboard** (`/`) — Task stats (total, pending, in progress, completed) and recent tasks
- **Task List** (`/tasks`) — View all tasks with status badges, edit and delete actions
- **Create Task** (`/tasks/create`) — Form with title, description, status, and due date
- **Edit Task** (`/tasks/{id}/edit`) — Update any task field
- **REST API** (`/api/tasks`) — Full CRUD JSON API for tasks

## Running Tests

```bash
composer test                          # Run all tests
php artisan test --filter=TaskTest     # Run a specific test class
```
