<?php
require __DIR__ . '/php/db-connect.php';

$task_id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1]
]);
if ($task_id === false) {
    header('Location: index.php');
    exit;
}

$conn = connectDb();
$stmt = mysqli_prepare(
    $conn,
    'SELECT task_id, task_name, description, priority, status, due_date
     FROM tasks WHERE task_id = ?'
);
mysqli_stmt_bind_param($stmt, 'i', $task_id);
mysqli_stmt_execute($stmt);
$task = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);
mysqli_close($conn);

if (!$task) {
    header('Location: index.php');
    exit;
}

function sel($current, $value) {
    return $current === $value ? ' selected' : '';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow - Edit Task</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <header>
        <div class="header-inner">
            <h1>TaskFlow</h1>

            <nav>
                <a href="index.php">Dashboard</a>
                <a href="create-task.html">Create Task</a>
            </nav>
        </div>
    </header>

    <main class="container narrow">

        <section class="page-heading">
            <div>
                <h2>Edit: <?= htmlspecialchars($task['task_name']) ?></h2>
                <p>Update the details of your existing task.</p>
            </div>
        </section>

        <section class="panel">

            <form action="php/process-request.php" method="POST">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="task_id" value="<?= (int) $task['task_id'] ?>">

                <div class="form-field">
                    <label for="task_name">Task Name *</label>

                    <input type="text"
                           id="task_name"
                           name="task_name"
                           value="<?= htmlspecialchars($task['task_name']) ?>"
                           required>
                </div>

                <div class="form-field">
                    <label for="description">Description (optional)</label>

                    <textarea id="description"
                              name="description"
                              rows="4"><?= htmlspecialchars((string) $task['description']) ?></textarea>
                </div>

                <div class="form-grid">

                    <div class="form-field">
                        <label for="priority">Priority</label>

                        <select id="priority" name="priority">
                            <option value="low"<?= sel($task['priority'], 'low') ?>>Low</option>
                            <option value="medium"<?= sel($task['priority'], 'medium') ?>>Medium</option>
                            <option value="high"<?= sel($task['priority'], 'high') ?>>High</option>
                        </select>
                    </div>

                    <div class="form-field">
                        <label for="due_date">Due Date (optional)</label>

                        <input type="date"
                               id="due_date"
                               name="due_date"
                               value="<?= htmlspecialchars((string) $task['due_date']) ?>">
                    </div>

                </div>

                <div class="form-field">
                    <label for="status">Status</label>

                    <select id="status" name="status">
                        <option value="todo"<?= sel($task['status'], 'todo') ?>>To Do</option>
                        <option value="in_progress"<?= sel($task['status'], 'in_progress') ?>>In Progress</option>
                        <option value="completed"<?= sel($task['status'], 'completed') ?>>Completed</option>
                    </select>
                </div>

                <div class="form-actions">

                    <button type="submit" class="button">
                        Save Changes
                    </button>

                    <a href="index.php"
                       class="button button-secondary">
                        Cancel
                    </a>

                </div>

            </form>

        </section>
    </main>
</body>
</html>
