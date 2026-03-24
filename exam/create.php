<?php
include "../config/database.php";

if(isset($_POST['create'])){

$title=$_POST['title'];
$subject=$_POST['subject'];
$date=$_POST['date'];

$conn->query("INSERT INTO exams(title,subject,exam_date)
VALUES('$title','$subject','$date')");

header("Location:list.php");
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5">

<h3>Create Exam</h3>

<form method="POST">

<input class="form-control mb-3" name="title" placeholder="Exam Title">

<input class="form-control mb-3" name="subject" placeholder="Subject">

<input class="form-control mb-3" type="date" name="date">

<button name="create" class="btn btn-primary">Create Exam</button>

</form>

</div>