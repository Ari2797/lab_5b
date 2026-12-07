<?php
// Q8: include at the top of every page except register.php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}
