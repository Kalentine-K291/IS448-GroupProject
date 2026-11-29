<?php
// Shared helper: opens the UMBC MariaDB connection using php/db-config.php.
function connectDb() {
    require __DIR__ . '/db-config.php';

    $conn = mysqli_connect(
        'studentdb-maria.gl.umbc.edu',
        $username,
        $password,
        $database
    );

    if (!$conn) {
        die('Database connection failed.');
    }

    mysqli_set_charset($conn, 'utf8mb4');
    return $conn;
}

// Display helper: "in_progress" -> "In Progress"
function labelFor($value) {
    return ucwords(str_replace('_', ' ', (string) $value));
}
