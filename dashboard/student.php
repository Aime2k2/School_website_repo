<?php 
include "../config/auth.php";
include "../config/database.php";
?>

<!DOCTYPE html>
<html>

<head>

<title>Student Portal</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>

body{
background:#f4f6f9;
font-family:Segoe UI;
}

.sidebar{
height:100vh;
background:#0f172a;
color:white;
padding-top:20px;
position:fixed;
width:230px;
}

.sidebar a{
display:block;
color:white;
padding:12px 20px;
text-decoration:none;
}

.sidebar a:hover{
background:#1e293b;
}

.main{
margin-left:230px;
padding:30px;
}

.card{
border:none;
border-radius:12px;
box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

</style>

</head>

<body>

<div class="sidebar">

<h4 class="text-center">🎓 Student Portal</h4>

<hr>

<a href="student.php"><i class="bi bi-speedometer2"></i> Dashboard</a>

<a href="../timetable/list.php"><i class="bi bi-calendar3"></i> Timetable</a>

<a href="../assignments/list.php"><i class="bi bi-journal-text"></i> Assignments</a>

<a href="../marks/list.php"><i class="bi bi-bar-chart"></i> Marks</a>

<a href="../attendance/progress.php"><i class="bi bi-check-circle"></i> Attendance</a>
<a href="../exams/list.php">Book Exam</a>

<a href="../notifications/list.php"><i class="bi bi-bell"></i> Notifications</a>

<a href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>

</div>

<div class="main">

<h2>Student Dashboard</h2>

<div class="row g-4">

<div class="col-md-4">

<div class="card p-4">

<h5>View Timetable</h5>

<a href="../timetable/list.php" class="btn btn-primary">Open</a>

</div>

</div>

<div class="col-md-4">

<div class="card p-4">

<h5>Assignments</h5>

<a href="../assignments/list.php" class="btn btn-success">Open</a>

</div>

</div>

<div class="col-md-4">

<div class="card p-4">

<h5>View Marks</h5>

<a href="../marks/list.php" class="btn btn-warning">Open</a>

</div>

</div>

</div>

</div>

</body>
</html>