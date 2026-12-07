<?php
// Q7: update user
require "auth.php";
require "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $original = $_POST["original_matric"];
    $matric = trim($_POST["matric"]);
    $name = trim($_POST["name"]);
    $role = trim($_POST["role"]);

    $stmt = $conn->prepare("UPDATE users SET matric = ?, name = ?, role = ? WHERE matric = ?");
    $stmt->bind_param("ssss", $matric, $name, $role, $original);
    try {
        $stmt->execute();
    } catch (mysqli_sql_exception $e) {
        die("Update failed: matric number already exists. <a href='users.php'>Back</a>");
    }
    if ($original === $_SESSION["matric"]) {
        $_SESSION["matric"] = $matric;
        $_SESSION["name"] = $name;
    }
    header("Location: users.php");
    exit();
}

$stmt = $conn->prepare("SELECT matric, name, role FROM users WHERE matric = ?");
$stmt->bind_param("s", $_GET["matric"]);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
if (!$user) {
    die("User not found. <a href='users.php'>Back</a>");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Update User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Update User</h1>
    <form method="post" action="update.php">
        <input type="hidden" name="original_matric" value="<?php echo htmlspecialchars($user["matric"]); ?>">
        <div><label for="matric">Matric</label><input type="text" id="matric" name="matric" maxlength="10" required value="<?php echo htmlspecialchars($user["matric"]); ?>"></div>
        <div><label for="name">Name</label><input type="text" id="name" name="name" maxlength="100" required value="<?php echo htmlspecialchars($user["name"]); ?>"></div>
        <div><label for="role">Access Level</label><input type="text" id="role" name="role" maxlength="10" required value="<?php echo htmlspecialchars($user["role"]); ?>"></div>
        <input type="submit" value="Update">
        <a href="users.php">Cancel</a>
    </form>
</body>
</html>
