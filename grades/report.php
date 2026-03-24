<?php
include "../config/database.php";
$result=$conn->query("SELECT * FROM grades");
echo "<h2>Grades</h2>";
while($row=$result->fetch_assoc()){
echo "Student ".$row['student_id']." Grade: ".$row['grade']."<br>";
}
?>