<?php
// Q6: login
session_start();
require "db.php";

if (isset($_SESSION["matric"])) {
    header("Location: users.php");
    exit();
}

$failed = false;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $matric = $_POST["matric"] ?? "";
    $password = $_POST["password"] ?? "";

    $stmt = $conn->prepare("SELECT matric, name, password, role FROM users WHERE matric = ?");
    $stmt->bind_param("s", $matric);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user["password"])) {
        session_regenerate_id(true);
        $_SESSION["matric"] = $user["matric"];
        $_SESSION["name"] = $user["name"];
        $_SESSION["role"] = $user["role"];
        header("Location: users.php");
        exit();
    }
    $failed = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php if ($failed): ?>
    <p class="error">Invalid username or password, try <a href="login.php">login</a> again.</p>
<?php else: ?>
    <h1>Login</h1>
    <form method="post" action="login.php">
        <div><label for="matric">Matric:</label><input type="text" id="matric" name="matric" required></div>
        <div><label for="password">Password:</label><input type="password" id="password" name="password" required></div>
        <input type="submit" value="Login">
    </form>
    <p><a href="register.php">Register</a> here if you have not.</p>
<?php endif; ?>
</body>
</html>
