<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $task_id = $_POST["task_id"];
    $task_name = $_POST["task_name"];
    $description = $_POST["description"];
    $priority = $_POST["priority"];
    $due_date = $_POST["due_date"];
    $status = $_POST["status"];

}

echo "Task ID: " . htmlspecialchars($task_id) . "<br>";
echo "Task Name: " . htmlspecialchars($task_name) . "<br>";
echo "Description: " . htmlspecialchars($description) . "<br>";
echo "Priority: " . htmlspecialchars($priority) . "<br>";
echo "Due Date: " . htmlspecialchars($due_date) . "<br>";
echo "Status: " . htmlspecialchars($status) . "<br>";

?>