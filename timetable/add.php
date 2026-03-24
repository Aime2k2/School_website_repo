<?php
include "../config/database.php";

if(isset($_POST['save'])){

$subject=$_POST['subject'];
$teacher=$_POST['teacher'];
$class=$_POST['class'];
$day=$_POST['day'];
$time=$_POST['time'];

$conn->query("INSERT INTO timetable(subject,teacher,class,day,time)
VALUES('$subject','$teacher','$class','$day','$time')");

header("Location: list.php");

}
?>

<!DOCTYPE html>
<html>

<head>

<title>Add Timetable</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>

body{
background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
font-family:Segoe UI;
}

.card{
border:none;
border-radius:12px;
box-shadow:0 10px 25px rgba(0,0,0,0.3);
}

</style>

</head>

<body>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-6">

<div class="card p-4">

<h3 class="text-center mb-4">📅 Add Timetable</h3>

<form method="POST">

<label>Subject</label>
<input class="form-control mb-3" name="subject" placeholder="Subject" required>

<label>Teacher</label>
<input class="form-control mb-3" name="teacher" placeholder="Teacher Name" required>

<label>Class</label>
<input class="form-control mb-3" name="class" placeholder="Class" required>

<label>Day</label>
<select class="form-control mb-3" name="day">

<option>Monday</option>
<option>Tuesday</option>
<option>Wednesday</option>
<option>Thursday</option>
<option>Friday</option>

</select>

<label>Time</label>
<input type="time" class="form-control mb-3" name="time">

<button name="save" class="btn btn-primary w-100">

<i class="bi bi-save"></i> Save Timetable

</button>

</form>

</div>

</div>

</div>

</div>

</body>

</html>