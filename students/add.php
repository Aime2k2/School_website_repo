<?php
include "../config/database.php";

if(isset($_POST['save'])){

$name=$_POST['name'];
$email=$_POST['email'];
$class=$_POST['class'];

$photo=$_FILES['photo']['name'];
$tmp=$_FILES['photo']['tmp_name'];

move_uploaded_file($tmp,"../uploads/".$photo);

$conn->query("INSERT INTO students(name,email,class,photo)
VALUES('$name','$email','$class','$photo')");

header("Location: list.php");
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Add Student</title>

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
box-shadow:0 8px 20px rgba(0,0,0,0.3);
}

</style>

</head>

<body>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-6">

<div class="card p-4">

<h3 class="text-center mb-4">➕ Register Student</h3>

<form method="POST" enctype="multipart/form-data">

<label>Name</label>
<input class="form-control mb-3" name="name" placeholder="Student Name" required>

<label>Email</label>
<input class="form-control mb-3" type="email" name="email" placeholder="Student Email" required>

<label>Class</label>
<input class="form-control mb-3" name="class" placeholder="Student Class" required>

<label>Student Photo</label>
<input class="form-control mb-3" type="file" name="photo">

<button name="save" class="btn btn-primary w-100">

<i class="bi bi-person-plus"></i> Save Student

</button>

</form>

</div>

</div>

</div>

</div>

</body>

</html>