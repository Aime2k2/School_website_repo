<?php 
include "../config/auth.php";
include "../config/database.php";
?>

<!DOCTYPE html>
<html>

<head>

<title>Teacher Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>

body{
background:#f4f6f9;
font-family:Segoe UI;
}

.sidebar{
height:100vh;
background:#1e293b;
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
background:#334155;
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

<h4 class="text-center">👨‍🏫 Teacher Portal</h4>

<hr>

<a href="teacher.php"><i class="bi bi-speedometer2"></i> Dashboard</a>

<a href="../assignments/upload.php"><i class="bi bi-upload"></i> Upload Assignment</a>

<a href="../marks/add.php"><i class="bi bi-bar-chart"></i> Enter Marks</a>

<a href="../attendance/mark.php"><i class="bi bi-check2-square"></i> Mark Attendance</a>
<a href="../exams/create.php">
<i class="bi bi-pencil-square"></i> Create Exam
</a>

<a href="../exams/list.php">
<i class="bi bi-card-list"></i> View Exams
</a>

<a href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>

</div>

<div class="main">

<h2>Teacher Dashboard</h2>

<div class="row g-4">

<div class="col-md-4">

<div class="card p-4">

<h5>Upload Assignments</h5>

<a href="../assignments/upload.php" class="btn btn-primary">Open</a>

</div>

</div>

<div class="col-md-4">

<div class="card p-4">

<h5>Enter Student Marks</h5>

<a href="../marks/add.php" class="btn btn-success">Open</a>

</div>

</div>

<div class="col-md-4">

<div class="card p-4">

<h5>Mark Attendance</h5>

<a href="../attendance/mark.php" class="btn btn-warning">Open</a>

</div>

</div>

</div>

</div>

</body>
</html>