<?php
include "../config/database.php";

$id=$_GET['id'];

$result=$conn->query("SELECT * FROM exams WHERE id=$id");
$exam=$result->fetch_assoc();

if(isset($_POST['update'])){

$title=$_POST['title'];
$date=$_POST['date'];
$status=$_POST['status'];

$conn->query("UPDATE exams SET
title='$title',
exam_date='$date',
status='$status'
WHERE id=$id");

header("Location: admin.php");
}
?>

<form method="POST">

<input name="title" value="<?php echo $exam['title']; ?>">

<input type="date" name="date" value="<?php echo $exam['exam_date']; ?>">

<select name="status">

<option>Open</option>
<option>Closed</option>

</select>

<button name="update">Update</button>

</form>