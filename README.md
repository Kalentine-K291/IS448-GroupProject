# TaskFlow: Read + Update integration (no JavaScript)

## What is preserved
- `index.html`, `edit-task.html`, `create-task.html` remain standalone HTML pages for design preview.
- `css/style.css` is unchanged.
- `php/process-request.php` retains the existing `editTask()` UPDATE and Create/Delete placeholders.
- Your existing MySQL `tasks` table is used AS IS; do not run Gelo's CREATE TABLE statement.

## New PHP pages
- `read_tasks.php` is Gelo's listing adapted to existing column `task_id` (not `id`) and no `assigned_to`.
- `edit-task.php` populates your original edit form with values from the selected database row.
- Successful edits redirect to `read_tasks.php`, which shows the updated values.

## Deploy
1. Copy the folder to your PHP-enabled UMBC web folder.
2. **Retain** your EXISTING, working `php/db-config.php` on the server. It is deliberately excluded from this package. A sample is included.
3. Open `read_tasks.php` ON THE UMBC SERVER to see the actual database records. Click Edit to edit any row.
4. Keep using `index.html` or `edit-task.html` to preview locally, but those HTML pages remain hardcoded.

## Integration choices
- The login/session guard Gelo supplied was not activated because the current project has no functional login; add it once authentication is ready.
- `assigned_to` was omitted because the existing table has no such column. Add only after agreeing on schema changes with the team.
- Joey's Delete query is wired into `deleteTask()` in `php/process-request.php`, using `task_id` and a POST form (with a confirm prompt) instead of a GET link, so a crawler or stray link cannot delete rows.
- `createTask()` in `php/process-request.php` now inserts the row from `create-task.html` and redirects to `read_tasks.php`.
- `php/db-connect.php` is a small shared helper that loads `php/db-config.php` and opens the connection.

## Security
Your old database password was exposed in chat/uploaded config. Rotate it and keep `php/db-config.php` private and out of version control. Your final app will need authorization/CSRF protection before public deployment.
