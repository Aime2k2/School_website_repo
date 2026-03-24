<?php
include "../config/database.php";

$exam=$_GET['exam'];

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="exam_students.csv"');

$output=fopen("php://output","w");

fputcsv($output,['Name','Email']);

$result=$conn->query("
SELECT students.name,students.email
FROM exam_bookings
JOIN students ON students.id=exam_bookings.student_id
WHERE exam_id=$exam
");

while($row=$result->fetch_assoc()){
fputcsv($output,$row);
}

fclose($output);
?>