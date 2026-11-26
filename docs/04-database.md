# Database – Daymark

## 1. Overview

Daymark uses a relational **MariaDB** database called `daymark`. PHP connects to it with **PDO** in `app/classes/database.php`:

| Setting | Value |
| --- | --- |
| Host | `localhost` |
| Database | `daymark` |
| User | `root` (XAMPP default) |
| Charset | `utf8mb4` |
| Error mode | `PDO::ERRMODE_EXCEPTION` |

The current structure is in `daymark.sql` in the root of the project (export from 27-10-2026). The database design is in `docs/erd.dbml`.

## 2. Tables

### `users`

The user accounts.

| Column | Type | Description |
| --- | --- | --- |
| `user_id` | int, PK, auto increment | Unique ID of the user |
| `first_name` | varchar(30) | First name |
| `last_name` | varchar(30) | Last name |
| `email` | varchar(50) | Email address, used to log in |
| `password` | varchar(100) | Hashed password (`password_hash`) |
| `created_at` | datetime | Date of sign-up |

### `habits`

The habits a user wants to track.

| Column | Type | Description |
| --- | --- | --- |
| `id` | int, PK, auto increment | Unique ID of the habit |
| `user_id` | int | Owner of the habit (`users.user_id`) |
| `title` | varchar(50) | Name of the habit |
| `description` | varchar(300) | Description |
| `frequency` | varchar(10) | Times per week (1–7) |
| `icon` | varchar(20) | Chosen icon: `drop`, `gym`, `working` or `meditate` |
| `created_at` | datetime | Creation date |
| `updated_at` | datetime | Last updated |

### `habit_logs`

One row per day on which a habit was checked off. `habits` stores the habit itself. This table stores **when** it was done, so every week can start fresh.

| Column | Type | Description |
| --- | --- | --- |
| `id` | int, PK, auto increment | Unique ID of the log |
| `habit_id` | int | Habit that was checked off (`habits.id`) |
| `log_date` | date | Day the habit was done |
| `completed` | tinyint(1) | Checked off (1) |

Example:

| id | habit_id | log_date | completed |
| --- | --- | --- | --- |
| 1 | 5 | 2026-09-14 | 1 |
| 2 | 5 | 2026-09-15 | 1 |

So habit 5 was done on 14 and 15 September. Clicking the same day again deletes the log (undo).

### `goals`

Personal goals with measurable progress.

| Column | Type | Description |
| --- | --- | --- |
| `id` | int, PK, auto increment | Unique ID of the goal |
| `user_id` | int | Owner of the goal |
| `title` | varchar(20) | Name of the goal |
| `description` | varchar(30) | Short description |
| `target_value` | int | Value you want to reach |
| `current_value` | int | Current value |
| `unit` | varchar(5) | Unit, e.g. `kg`, `pages` |
| `status` | tinyint(1) | 0 = active, 1 = completed |
| `due_date` | date | Deadline |
| `created_at` | date | Creation date |
| `updated_at` | date | Last updated |

### `daily_checkins`

A daily check-in in which the user rates their day (scale 1–5).

| Column | Type | Description |
| --- | --- | --- |
| `id` | int, PK, auto increment | Unique ID |
| `user_id` | int | Owner of the check-in |
| `mood` | tinyint | Mood |
| `energy` | tinyint | Energy |
| `productivity` | tinyint | Productivity |
| `sleep` | tinyint | Sleep quality |
| `overall_day` | tinyint | Average of the four scores |
| `note` | text | Note about the day |
| `created_at` | datetime | When it was filled in |

## 3. Relationships

```
users 1 ──── * habits 1 ──── * habit_logs
users 1 ──── * goals
users 1 ──── * daily_checkins
```

- A user has many habits, goals and check-ins (`user_id`).
- A habit has many logs (`habit_id`).
- `habit_logs` has no `user_id` of its own. The owner is found with a `JOIN` on `habits`.

## 4. Keeping user data separate

Every query filters on the logged-in user (`$_SESSION['user_id']`):

- Reading: `WHERE user_id = ?`
- Deleting and editing: `WHERE id = ? AND user_id = ?`, so nobody can change someone else's data by editing an ID.
- Checking off a habit: `Habits::isOwner()` first checks that the habit belongs to the user.

All queries use **prepared statements** (`?` placeholders) to prevent SQL injection.

## 5. Known improvements

The current `daymark.sql` only has primary keys. These constraints have not been added yet:

```sql
-- Delete the logs automatically when a habit is deleted
ALTER TABLE habit_logs
  ADD CONSTRAINT fk_habit_logs_habit
  FOREIGN KEY (habit_id) REFERENCES habits(id) ON DELETE CASCADE;

-- A habit can only be checked off once per day
ALTER TABLE habit_logs
  ADD CONSTRAINT uq_habit_day UNIQUE (habit_id, log_date);

-- Link to the user (also for goals and daily_checkins)
ALTER TABLE habits
  ADD CONSTRAINT fk_habits_user
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE;
```

Also:

- `habits.frequency` is a `varchar` but holds a number. A `tinyint` fits better.
- `users.email` has no `UNIQUE` index yet.
- `docs/erd.dbml` also has tables for later (`notes`, `body_measurements`, `books`, `projects`, `tasks`). These don't exist in the database yet.
