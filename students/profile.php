<?php
include "../config/database.php";

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM students WHERE id=$id");
$student = $result->fetch_assoc();
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5">

<h2>Student Profile</h2>

<div class="card p-4">

<img src="../uploads/<?php echo $student['photo']; ?>" width="120">

<h4><?php echo $student['name']; ?></h4>

<p>Email: <?php echo $student['email']; ?></p>

<p>Class: <?php echo $student['class']; ?></p>

<a href="list.php" class="btn btn-secondary">Back</a>

</div>

</div>