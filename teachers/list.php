<?php
include "../config/database.php";
$result=$conn->query("SELECT * FROM teachers");
echo "<h2>Teachers</h2>";
while($row=$result->fetch_assoc()){
echo $row['name']." - ".$row['subject']."<br>";
}
?>