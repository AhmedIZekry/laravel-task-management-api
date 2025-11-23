# Laravel Task Management API

This is a small task management API built with **Laravel 12** and **Sanctum**, demonstrating:

- Role-based access control (Manager vs User)
- Task CRUD
- Task status workflow (`pending`, `complete`, `canceled`)
- Task dependencies (a task can depend on other tasks)
- Clean architecture using:
  - Policies
  - Form Requests
  - API Resources
  - Eloquent scopes
  - Factories & Seeders

---

## Requirements

- PHP >= 8.2
- Composer
- MySQL (or any database supported by Laravel)
- Laravel 12.x
- Node.js (optional, if you use the frontend tooling)

---

## Installation

1. Clone the repository:

   ```bash
   git clone <your-repo-url>.git
   cd <your-project-folder>
   ```

2. Install PHP dependencies:

   ```bash
   composer install
   ```

3. Copy `.env.example` to `.env` and configure your database:

   ```bash
   cp .env.example .env
   ```

4. Generate the application key:

   ```bash
   php artisan key:generate
   ```

5. Run migrations and seeders:

   ```bash
   php artisan migrate:fresh --seed
   ```

6. Start the development server:

   ```bash
   php artisan serve
   ```

   By default the API will be available at:  
   `http://localhost:8000/api`

---

## Seeded Data

The `DatabaseSeeder` creates:

- **Users:**
  - 7 managers
  - 48 regular users
  - All users share the same password: `password`
  - Emails are randomly generated (use database to inspect them)

- **Tasks:**
  - 50 tasks
  - Each task has:
    - `status` = `pending` initially
    - `assignee_id` pointing to a random user
    - `user_id` pointing to a random creator user
  - Random dependencies:
    - Each task may depend on 0–3 tasks that were created before it

---

## Authentication (Sanctum)

This API uses **Laravel Sanctum** and Bearer tokens.

1. **Login**

   `POST /api/login`

   ```json
   {
     "email": "manager@example.com",
     "password": "password"
   }
   ```

   Response:

   ```json
   {
     "token": "plain-text-sanctum-token",
     "user": {
       "id": 1,
       "name": "Manager User",
       "email": "manager@example.com",
       "role": "manager"
     }
   }
   ```

2. **Use the token**

   For all protected endpoints, send:

   ```http
   Authorization: Bearer {token}
   ```

3. **Logout**

   `POST /api/logout`  
   Revokes all tokens of the authenticated user.

---

## Roles & Authorization

Roles are stored in the users table and cast to an enum (`App\Role`):

- `manager`
- `user`

### Access rules

- **Manager**
  - Can list all tasks.
  - Can view any task.
  - Can create new tasks.
  - Can update any task.
  - Can update status of any task.
  - Can manage dependencies of any task.

- **User**
  - Can list only tasks assigned to them.
  - Can view only tasks assigned to them.
  - Can update status only for tasks assigned to them.
  - Cannot create/update tasks or manage dependencies.

These rules are implemented in `App\Policies\TaskPolicy`.

---

## Business Rules

1. **Task visibility**
   - Managers: all tasks.
   - Users: only tasks where `assignee_id = user.id`.

2. **Task statuses**
   - Valid values: `pending`, `complete`, `canceled`.

3. **Completing a task**
   - A task **cannot** be marked as `complete` while any of its dependencies are **not** `complete`.
   - Logic implemented in:
     - `Task::canBeCompleted()`
     - `TaskController::updateStatus()`

4. **Dependencies**
   - Many-to-many self relation on `tasks`:
     - Pivot table: `task_dependencies`
     - Columns: `task_id`, `depends_on_task_id`
   - A task cannot depend on itself.
   - Deleting tasks is currently disabled.

---

## Main Endpoints

All endpoints are prefixed with `/api`.

### Auth

- `POST /login` – obtain a Sanctum token.
- `POST /logout` – revoke tokens for the current user.

### Tasks

- `GET /tasks` – list tasks (paginated, filterable).
- `POST /tasks` – create a new task (Manager only).
- `GET /tasks/{task}` – show a single task.
- `PUT/PATCH /tasks/{task}` – update task details (Manager only).
- `DELETE /tasks/{task}` – not supported (returns 405).

### Task Status

- `PATCH /tasks/{task}/status` – update only the task status.

  Body:

  ```json
  { "status": "pending|complete|canceled" }
  ```

  If status is `complete`, all dependencies must already be `complete`.

### Task Dependencies

- `GET /tasks/{task}/dependencies` – list dependencies for a task.
- `POST /tasks/{task}/dependencies` – sync dependencies (Manager only).

  ```json
  {
    "dependencies": [2, 3, 5]
  }
  ```

- `DELETE /tasks/{task}/dependencies/{dependsOn}` – detach a single dependency (Manager only).

---

## Code Structure

- **Models**
  - `App\Models\User`
  - `App\Models\Task`
- **Policies**
  - `App\Policies\TaskPolicy`
- **Controllers**
  - `App\Http\Controllers\Api\AuthController`
  - `App\Http\Controllers\TaskController`
- **Form Requests**
  - `StoreTaskRequest`
  - `UpdateTaskRequest`
  - `UpdateTaskStatusRequest`
  - `UpdateTaskDependenciesRequest`
- **Resources**
  - `TaskResource`
  - `TaskCollection`
- **Database**
  - `UserFactory`, `TaskFactory`
  - `DatabaseSeeder`
  - Pivot: `task_dependencies`

---

## Postman Collection

Import the provided `TaskManagementAPI.postman_collection.json` file into Postman
to test all endpoints quickly.
