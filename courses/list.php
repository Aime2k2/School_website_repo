<?php
include "../config/database.php";
$result=$conn->query("SELECT * FROM courses");
echo "<h2>Courses</h2>";
while($row=$result->fetch_assoc()){
echo $row['title']."<br>";
}
?>