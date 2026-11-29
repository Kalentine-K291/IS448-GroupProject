# TaskFlow

TaskFlow is a simple task management web app built for IS448. Users can create tasks, view them in a list, edit them, and delete them. It uses plain HTML and CSS for the interface, PHP for the server logic, and a MariaDB database hosted on the UMBC student database server.

## Current Features

| Feature | Status | Where |
|---|---|---|
| Create a task | Implemented | `create-task.html` form, handled by `createTask()` in `php/process-request.php` |
| View tasks | Implemented | `index.php` (home page) loads all tasks from the database |
| Edit a task | Implemented | `edit-task.php` shows the form filled with the saved values, handled by `editTask()` in `php/process-request.php` |
| Delete a task | Implemented | Delete button on each task card (with a confirmation prompt), handled by `deleteTask()` in `php/process-request.php` |

After a task is created, edited, or deleted, the user is returned to the task list on `index.php`.

## Task Fields

Each task is stored in the `tasks` table with these columns:

- `task_id`: unique ID, assigned automatically
- `task_name`: required
- `description`: optional
- `priority`: `low`, `medium`, or `high`
- `due_date`: optional
- `status`: `todo`, `in_progress`, or `completed`
- `created_at`: set automatically when the task is created

## Project Structure

```
index.php                 Home page: lists all tasks, with Edit and Delete buttons
create-task.html          Form to add a new task
edit-task.php             Form to edit an existing task
edit-task.html            Static design preview of the edit form (not used by the app)
css/style.css             Shared styling for all pages
php/process-request.php   Handles the create, edit, and delete form submissions
php/db-connect.php        Shared database connection and display helpers
php/db-config.php         Database credentials (kept private, not committed to Git)
```

## How It Works

1. `index.php` queries the `tasks` table and shows each task as a card.
2. The Add Task button opens `create-task.html`. Submitting it sends the form to `php/process-request.php`, which validates the input and inserts a new row.
3. The Edit button opens `edit-task.php?id=<task_id>`, which loads the task into the form. Saving sends the form to `php/process-request.php`, which updates the row.
4. The Delete button submits a small form to `php/process-request.php`, which deletes the row.

All database queries use prepared statements, and all task text is escaped before it is displayed.

## Running the App

The app needs a PHP-enabled server with access to the database. It is deployed on the UMBC student web space.

1. Upload the project folder to the web space, keeping the `css/` and `php/` folders in place.
2. Create `php/db-config.php` on the server with the database credentials:
   ```php
   <?php
   $username = 'your_username';
   $password = 'your_password';
   $database = 'your_database';
   ```
3. Open `index.php` in a browser through the server's web address.

## Not Yet Implemented

- User login and accounts
- Assigning tasks to other users
- Filtering, searching, or sorting the task list
