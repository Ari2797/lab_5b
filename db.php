<?php
// XAMPP MariaDB runs on port 3308 on this machine (3306 is taken by another MySQL)
$conn = new mysqli("127.0.0.1", "root", "", "Lab_5b", 3308);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
