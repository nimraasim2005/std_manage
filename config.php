<?php
$conn = mysqli_connect("localhost", "root", "", "student_portal");
if (!$conn) {
    die("Database Connection Error: " . mysqli_connect_error());
}
if (session_status() === PHP_SESSION_NONE) { session_start(); }
?>