<?php
include "../config/database.php";

$id=$_GET['id'];

$result=$conn->query("SELECT * FROM students WHERE id=$id");
$row=$result->fetch_assoc();

if(isset($_POST['update'])){

$name=$_POST['name'];
$email=$_POST['email'];
$class=$_POST['class'];

if($_FILES['photo']['name']){

$photo=$_FILES['photo']['name'];

move_uploaded_file($_FILES['photo']['tmp_name'],"../uploads/".$photo);

$conn->query("UPDATE students SET
name='$name',
email='$email',
class='$class',
photo='$photo'
WHERE id=$id");

}else{

$conn->query("UPDATE students SET
name='$name',
email='$email',
class='$class'
WHERE id=$id");

}

header("Location: list.php");

}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5">

<h2>Edit Student</h2>

<form method="POST" enctype="multipart/form-data">

<input class="form-control mb-3" name="name" value="<?php echo $row['name']; ?>">

<input class="form-control mb-3" name="email" value="<?php echo $row['email']; ?>">

<input class="form-control mb-3" name="class" value="<?php echo $row['class']; ?>">

<p>Current Photo</p>

<img src="../uploads/<?php echo $row['photo']; ?>" width="100">

<input type="file" name="photo" class="form-control mt-3">

<button name="update" class="btn btn-primary mt-3">Update Student</button>

</form>

</div>