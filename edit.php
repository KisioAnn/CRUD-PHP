<?php
include 'db.php';

$id = $_GET['id'] ?? null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $task = $conn->real_escape_string($_POST['task']);
    $conn->query("UPDATE tasks SET task='$task' WHERE id=$id");
    header("Location: index.php");
    exit;
}

$result = $conn->query("SELECT * FROM tasks WHERE id=$id");
$task = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Task</title>
</head>

<body>
    <form method="POST">
        <input type="text" name="task" value="<?php echo htmlspecialchars($task['task']); ?>" required>
        <button type="submit">Update</button>
    </form>
</body>

</html>