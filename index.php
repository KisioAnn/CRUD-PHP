<?php include 'db.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>PHP To-Do List</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0fdf4;
            margin: 20px;
        }

        .container {
            max-width: 500px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
        }

        h1 {
            text-align: center;
            color: #2d6a4f;
        }

        input,
        button {
            padding: 10px;
            margin: 5px 0;
            width: 100%;
        }

        ul {
            list-style: none;
            padding: 0;
        }

        li {
            display: flex;
            justify-content: space-between;
            margin: 5px 0;
            background: #e9f5ec;
            padding: 10px;
            border-radius: 5px;
        }

        a {
            margin-left: 10px;
            text-decoration: none;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
        }

        .edit {
            background: #0077b6;
        }

        .delete {
            background: #d00000;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>My To-Do List</h1>
        <form action="add.php" method="POST">
            <input type="text" name="task" placeholder="Enter new task" required>
            <button type="submit">Add Task</button>
        </form>
        <ul>
            <?php
            $result = $conn->query("SELECT * FROM tasks ORDER BY id DESC");
            while ($row = $result->fetch_assoc()):
                ?>
                <li>
                    <?php echo htmlspecialchars($row['task']); ?>
                    <span>
                        <a href="edit.php?id=<?php echo $row['id']; ?>" class="edit">Edit</a>
                        <a href="delete.php?id=<?php echo $row['id']; ?>" class="delete">Done</a>
                    </span>
                </li>
            <?php endwhile; ?>
        </ul>
    </div>
</body>

</html>