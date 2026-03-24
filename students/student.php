<?php
session_start();

if($_SESSION['role']!="student"){
header("Location: ../login.php");
}
?>

<h2>Student Dashboard</h2>

<p>View lectures and assignments.</p>