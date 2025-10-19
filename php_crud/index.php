<?php include('db.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>PHP CRUD Example</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>All Users</h2>
<a href="create.php" class="btn">+ Add New User</a>
<table>
    <tr>
        <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Actions</th>
    </tr>
    <?php
    $result = mysqli_query($conn, "SELECT * FROM users");
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['name']}</td>
            <td>{$row['email']}</td>
            <td>{$row['phone']}</td>
            <td>
                <a href='update.php?id={$row['id']}'>Edit</a> |
                <a href='delete.php?id={$row['id']}'>Delete</a>
            </td>
        </tr>";
    }
    ?>
</table>
</body>
</html>
