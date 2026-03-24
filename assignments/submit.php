<?php
include "../config/database.php";

if(isset($_POST['submit'])){

$student=$_POST['student_id'];
$assignment=$_POST['assignment_id'];

$file=$_FILES['file']['name'];
$tmp=$_FILES['file']['tmp_name'];

move_uploaded_file($tmp,"../uploads/".$file);

$conn->query("INSERT INTO submissions(student_id,assignment_id,file)
VALUES('$student','$assignment','$file')");
}
?>