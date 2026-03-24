<?php 
include "../config/auth.php";
include "../config/database.php";

$students = $conn->query("SELECT COUNT(*) as total FROM students")->fetch_assoc()['total'];
$teachers = $conn->query("SELECT COUNT(*) as total FROM teachers")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html>
<head>

<title>School Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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

.sidebar h4{
margin-bottom:20px;
}

.sidebar a{
display:block;
color:white;
padding:12px 20px;
text-decoration:none;
transition:0.3s;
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

.stat-card{
color:white;
}

</style>

</head>

<body>

<div class="sidebar">

<h4 class="text-center">🎓 School Admin</h4>

<hr>

<a href="#"><i class="bi bi-speedometer2"></i> Dashboard</a>

<a href="../students/list.php"><i class="bi bi-people"></i> Students</a>

<a href="../teachers/list.php"><i class="bi bi-person-badge"></i> Teachers</a>

<a href="../timetable/list.php"><i class="bi bi-calendar3"></i> Timetable</a>

<a href="../attendance/mark.php"><i class="bi bi-check2-square"></i> Attendance</a>

<a href="../marks/add.php"><i class="bi bi-bar-chart"></i> Marks</a>

<a href="../assignments/list.php"><i class="bi bi-journal-text"></i> Assignments</a>

<a href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>

</div>


<div class="main">

<h2>Dashboard</h2>

<div class="row g-4 mt-3">

<div class="col-md-4">

<div class="card stat-card bg-primary p-4">

<h5>Total Students</h5>

<h2><?php echo $students; ?></h2>

</div>

</div>


<div class="col-md-4">

<div class="card stat-card bg-success p-4">

<h5>Total Teachers</h5>

<h2><?php echo $teachers; ?></h2>

</div>

</div>


<div class="col-md-4">

<div class="card stat-card bg-warning p-4">

<h5>Courses</h5>

<h2>8</h2>

</div>

</div>

</div>


<div class="card mt-5 p-4">

<h5>Student Statistics</h5>

<canvas id="studentChart"></canvas>

</div>

</div>


<script>

const ctx=document.getElementById('studentChart');

new Chart(ctx,{

type:'bar',

data:{
labels:['Students','Teachers'],
datasets:[{
label:'School Data',
data:[<?php echo $students ?>,<?php echo $teachers ?>],
backgroundColor:['#3b82f6','#10b981']
}]
}

});

</script>

</body>
</html>