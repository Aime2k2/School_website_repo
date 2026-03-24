<?php
include "../config/database.php";

$id=$_GET['id'];

$conn->query("DELETE FROM exams WHERE id=$id");

header("Location: admin.php");
?>