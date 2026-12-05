<?php
session_start();
// Redirect to login page if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
// Redirect based on user role
if ($_SESSION['role'] == 'clerk') {
    header("Location: clerk/dashboard.php");
} else if ($_SESSION['role'] == 'student') {
    header("Location: student/dashboard.php");
} else {
    header("Location: login.php");
}
exit();
?>