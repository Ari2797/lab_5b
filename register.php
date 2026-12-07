<?php
// Q3: registration (no session required)
require "db.php";
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $matric = trim($_POST["matric"] ?? "");
    $name = trim($_POST["name"] ?? "");
    $password = $_POST["password"] ?? "";
    $role = $_POST["role"] ?? "";

    if ($matric === "" || $name === "" || $password === "" || !in_array($role, ["lecturer", "student"])) {
        $message = "Please fill in all fields.";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (matric, name, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $matric, $name, $hash, $role);
        try {
            $stmt->execute();
            $message = "Registration successful. <a href='login.php'>Login</a> now.";
        } catch (mysqli_sql_exception $e) {
            $message = "Error: matric number already exists.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Register</h1>
    <?php if ($message) echo "<p>$message</p>"; ?>
    <form method="post" action="register.php">
        <div><label for="matric">Matric:</label><input type="text" id="matric" name="matric" maxlength="10" required></div>
        <div><label for="name">Name:</label><input type="text" id="name" name="name" maxlength="100" required></div>
        <div><label for="password">Password:</label><input type="password" id="password" name="password" required></div>
        <div>
            <label for="role">Role:</label>
            <select id="role" name="role" required>
                <option value="">Please select</option>
                <option value="lecturer">Lecturer</option>
                <option value="student">Student</option>
            </select>
        </div>
        <input type="submit" value="Submit">
    </form>
    <p><a href="login.php">Login</a> if you already have an account.</p>
</body>
</html>
