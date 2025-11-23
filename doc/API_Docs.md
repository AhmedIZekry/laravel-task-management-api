# Task Management API – Short Documentation

## Overview

This API provides:

- User authentication using Laravel Sanctum.
- Role-based authorization (Manager / User).
- CRUD operations for tasks.
- Status workflow: `pending`, `complete`, `canceled`.
- Task dependencies (a task can depend on other tasks).

## Main Concepts

- **Manager**: full control on tasks (create, update, manage dependencies, view all).
- **User**: can only see tasks assigned to them and update their statuses.
- **Dependency**: a task A can depend on tasks B, C, ...; A cannot be completed until all its dependencies are completed.

## Authentication

- `POST /api/login` – returns token & user info.
- `POST /api/logout` – revokes all tokens for the current user.

Use the token as:

```http
Authorization: Bearer {token}
```

## Tasks

- `GET /api/tasks` – list tasks (paginated, filterable by `status`, `assignee_id`, `due_date`).
- `POST /api/tasks` – create a new task (Manager only).
- `GET /api/tasks/{task}` – show a single task.
- `PUT/PATCH /api/tasks/{task}` – update task details (Manager only).

### Status

- `PATCH /api/tasks/{task}/status`

Body:

```json
{ "status": "pending|complete|canceled" }
```

Rule: a task cannot be marked as `complete` while any dependency is not complete.

## Dependencies

- `GET /api/tasks/{task}/dependencies` – list all tasks that this task depends on.
- `POST /api/tasks/{task}/dependencies` – sync dependencies (Manager only).

  ```json
  { "dependencies": [2, 3, 5] }
  ```

- `DELETE /api/tasks/{task}/dependencies/{dependsOn}` – detach a single dependency (Manager only).
