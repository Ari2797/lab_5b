<?php
// Q7: delete user
require "auth.php";
require "db.php";

$stmt = $conn->prepare("DELETE FROM users WHERE matric = ?");
$stmt->bind_param("s", $_GET["matric"]);
$stmt->execute();

// Deleting yourself ends your session
if ($_GET["matric"] === $_SESSION["matric"]) {
    header("Location: logout.php");
} else {
    header("Location: users.php");
}
exit();
