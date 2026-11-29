
<?php
function editTask() {
    require __DIR__ . '/db-config.php';

    // Connect to the UMBC database
    $conn = mysqli_connect(
        'studentdb-maria.gl.umbc.edu',
        $username,
        $password,
        $database
    );

    if (!$conn) {
        die('Database connection failed.');
    }

    // Retrieve form data
    $task_id = $_POST['task_id'] ?? '';
    $task_name = trim($_POST['task_name'] ?? '');
    $description = $_POST['description'] ?? '';
    $priority = $_POST['priority'] ?? '';
    $due_date = $_POST['due_date'] ?? '';
    $status = $_POST['status'] ?? '';

    // Validate the required information
    if ($task_name === '') {
        die('Task name is required.');
    }

    $task_id = filter_var($task_id, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1]
    ]);
    if ($task_id === false) {
        die('Invalid task ID.');
    }

    if (!in_array($priority, ['low', 'medium', 'high'], true) ||
        !in_array($status, ['todo', 'in_progress', 'completed'], true)) {
        die('Invalid priority or status.');
    }

    $sql = "UPDATE tasks
            SET task_name = ?,
                description = ?,
                priority = ?,
                due_date = NULLIF(?, ''),
                status = ?
            WHERE task_id = ?";

    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        mysqli_close($conn);
        die('Failed to prepare UPDATE query.');
    }

    mysqli_stmt_bind_param(
        $stmt,
        'sssssi',
        $task_name,
        $description,
        $priority,
        $due_date,
        $status,
        $task_id
    );

    $success = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    if (!$success) {
        die('Error updating task.');
    }

    // Send the browser to the live task list so the saved change is visible.
    header('Location: ../index.php', true, 303);
    exit();
}

function createTask() {
    require_once __DIR__ . '/db-connect.php';

    $task_name = trim($_POST['task_name'] ?? '');
    $description = $_POST['description'] ?? '';
    $priority = $_POST['priority'] ?? '';
    $due_date = $_POST['due_date'] ?? '';
    $status = $_POST['status'] ?? '';

    if ($task_name === '') {
        die('Task name is required.');
    }

    if (!in_array($priority, ['low', 'medium', 'high'], true) ||
        !in_array($status, ['todo', 'in_progress', 'completed'], true)) {
        die('Invalid priority or status.');
    }

    if ($due_date !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $due_date)) {
        die('Invalid due date.');
    }

    $conn = connectDb();

    $sql = "INSERT INTO tasks (task_name, description, priority, due_date, status)
            VALUES (?, ?, ?, NULLIF(?, ''), ?)";

    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        mysqli_close($conn);
        die('Failed to prepare INSERT query.');
    }

    mysqli_stmt_bind_param($stmt, 'sssss', $task_name, $description, $priority, $due_date, $status);

    $success = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    if (!$success) {
        die('Error creating task.');
    }

    header('Location: ../index.php', true, 303);
    exit();
}


function deleteTask() {
    require_once __DIR__ . '/db-connect.php';

    $task_id = filter_var($_POST['task_id'] ?? '', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1]
    ]);
    if ($task_id === false) {
        header('Location: ../index.php', true, 303);
        exit();
    }

    $conn = connectDb();

    $stmt = mysqli_prepare($conn, 'DELETE FROM tasks WHERE task_id = ?');
    if (!$stmt) {
        mysqli_close($conn);
        die('Failed to prepare DELETE query.');
    }

    mysqli_stmt_bind_param($stmt, 'i', $task_id);

    $success = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    if (!$success) {
        die('Error deleting task.');
    }

    header('Location: ../index.php', true, 303);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'create') {
        createTask();
    } elseif ($action === 'edit') {
        editTask();
    } elseif ($action === 'delete') {
        deleteTask();
    } else {
        echo 'Invalid action';
    }
}
