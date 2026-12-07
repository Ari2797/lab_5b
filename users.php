<?php
// Q5 + Q7: list users with Update / Delete
require "auth.php";
require "db.php";

$result = $conn->query("SELECT matric, name, role FROM users ORDER BY matric");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Users</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <p>Logged in as <?php echo htmlspecialchars($_SESSION["name"]); ?> | <a href="logout.php">Logout</a></p>
    <table>
        <tr>
            <th>Matric</th>
            <th>Name</th>
            <th>Level</th>
            <th colspan="2">Action</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): $m = urlencode($row["matric"]); ?>
        <tr>
            <td><?php echo htmlspecialchars($row["matric"]); ?></td>
            <td><?php echo htmlspecialchars($row["name"]); ?></td>
            <td><?php echo htmlspecialchars($row["role"]); ?></td>
            <td><a href="update.php?matric=<?php echo $m; ?>">Update</a></td>
            <td><a href="delete.php?matric=<?php echo $m; ?>" onclick="return confirm('Delete this user?');">Delete</a></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
