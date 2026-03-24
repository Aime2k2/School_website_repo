<?php
include "../config/database.php";

if(isset($_POST['save'])){

$student=$_POST['student'];
$subject=$_POST['subject'];
$marks=$_POST['marks'];

$conn->query("INSERT INTO marks(student_id,subject,marks)
VALUES('$student','$subject','$marks')");
}
?>