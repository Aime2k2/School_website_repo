<?php
session_start();
include("config/database.php");

if(isset($_POST['login'])){

$email=$_POST['email'];
$password=$_POST['password'];

$result=$conn->query("SELECT * FROM users WHERE email='$email'");

if($result->num_rows>0){

$user=$result->fetch_assoc();

if($password==$user['password']){

$_SESSION['user']=$user['name'];
$_SESSION['role']=$user['role'];

if($user['role']=="admin"){
header("Location: dashboard/admin.php");
}

if($user['role']=="teacher"){
header("Location: dashboard/teacher.php");
}

if($user['role']=="student"){
header("Location: dashboard/student.php");
}

exit();

}

}

$error="Invalid login";

}
?>

<!DOCTYPE html>
<html>
<head>

<title>School Portal Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
height:100vh;
display:flex;
align-items:center;
justify-content:center;
font-family:Segoe UI;
}

.login-box{
width:350px;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 10px 30px rgba(0,0,0,0.3);
}

</style>

</head>

<body>

<div class="login-box">

<h3 class="text-center mb-4">School Portal Login</h3>

<?php if(isset($error)){ echo "<p style='color:red'>$error</p>"; } ?>

<form method="POST">

<input class="form-control mb-3" type="email" name="email" placeholder="Email" required>

<input class="form-control mb-3" type="password" name="password" placeholder="Password" required>

<button name="login" class="btn btn-primary w-100">Login</button>

</form>

</div>

</body>
</html>