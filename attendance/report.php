<?php
include "../config/database.php";
$result=$conn->query("SELECT * FROM attendance");
echo "<h2>Attendance Report</h2>";
while($row=$result->fetch_assoc()){
echo "Student ID: ".$row['student_id']." - ".$row['status']."<br>";
}
?>