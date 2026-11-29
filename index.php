<?php
require __DIR__ . '/php/db-connect.php';

$conn = connectDb();
$result = mysqli_query(
    $conn,
    'SELECT task_id, task_name, description, priority, status, due_date
     FROM tasks
     ORDER BY task_id'
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow | My Tasks</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <h1>TaskFlow</h1>
            <nav aria-label="Main navigation">
                <a href="index.php" aria-current="page">My Tasks</a>
                <a href="create-task.html">Add Task</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <section class="page-heading">
            <div>
                <h2>My Tasks</h2>
                <p>View and manage your to-do list.</p>
            </div>
            <a class="button" href="create-task.html">+ Add Task</a>
        </section>

        <section class="panel" aria-labelledby="task-list-heading">
            <h3 id="task-list-heading">Task List</h3>

            <?php if ($result && mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <div class="task-card">
                        <h4><?= htmlspecialchars($row['task_name']) ?></h4>
                        <?php if (trim((string) $row['description']) !== ''): ?>
                            <p><?= htmlspecialchars($row['description']) ?></p>
                        <?php endif; ?>
                        <p>Priority: <?= htmlspecialchars(labelFor($row['priority'])) ?></p>
                        <p>Status: <?= htmlspecialchars(labelFor($row['status'])) ?></p>
                        <p>Due Date: <?= $row['due_date'] ? htmlspecialchars($row['due_date']) : 'None' ?></p>
                        <a href="edit-task.php?id=<?= (int) $row['task_id'] ?>" class="button edit-button">Edit</a>
                        <form action="php/process-request.php" method="post" style="display:inline;"
                              onsubmit="return confirm('Are you sure you want to delete this task?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="task_id" value="<?= (int) $row['task_id'] ?>">
                            <button type="submit" class="button delete-button">Delete</button>
                        </form>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div id="task-list" class="task-list">
                    <p class="empty-state">No tasks to display yet.</p>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
<?php mysqli_close($conn); ?>
