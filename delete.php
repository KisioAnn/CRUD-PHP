<?php
include 'db.php';

$id = $_GET['id'] ?? null;
if ($id) {
    $conn->query("DELETE FROM tasks WHERE id=$id");
}
header("Location: index.php");
exit;
?>