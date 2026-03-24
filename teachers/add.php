<?php
include "../config/database.php";

if(isset($_POST['save'])){

$name=$_POST['name'];
$email=$_POST['email'];
$subject=$_POST['subject'];

$photo=$_FILES['photo']['name'];
$tmp=$_FILES['photo']['tmp_name'];

move_uploaded_file($tmp,"../uploads/".$photo);

$conn->query("INSERT INTO teachers(name,email,subject,photo)
VALUES('$name','$email','$subject','$photo')");

header("Location: list.php");
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Add Teacher</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>

body{
background:linear-gradient(135deg,#1d2671,#c33764);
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

<h3 class="text-center mb-4">👨‍🏫 Register Teacher</h3>

<form method="POST" enctype="multipart/form-data">

<label>Name</label>
<input class="form-control mb-3" name="name" placeholder="Teacher Name" required>

<label>Email</label>
<input class="form-control mb-3" type="email" name="email" placeholder="Teacher Email" required>

<label>Subject</label>
<input class="form-control mb-3" name="subject" placeholder="Subject" required>

<label>Teacher Photo</label>
<input class="form-control mb-3" type="file" name="photo">

<button name="save" class="btn btn-primary w-100">

<i class="bi bi-person-plus"></i> Save Teacher

</button>

</form>

</div>

</div>

</div>

</div>

</body>

</html>