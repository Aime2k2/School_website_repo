<?php
include "../config/database.php";

$exam=$_GET['id'];
$student=$_SESSION['id'];

$conn->query("INSERT INTO exam_bookings(exam_id,student_id)
VALUES('$exam','$student')");

header("Location:list.php");
?>