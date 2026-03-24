<?php
include "../config/database.php";

if(isset($_POST['add'])){
$student=$_POST['student'];
$course=$_POST['course'];
$grade=$_POST['grade'];

$conn->query("INSERT INTO grades(student_id,course_id,grade)
VALUES('$student','$course','$grade')");

echo "Grade added";
}
?>

<h2>Add Grade</h2>

<form method="POST">
<input type="text" name="student" placeholder="Student ID">
<input type="text" name="course" placeholder="Course ID">
<input type="text" name="grade" placeholder="Grade">
<button name="add">Add</button>
</form>