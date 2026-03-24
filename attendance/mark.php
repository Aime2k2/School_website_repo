<?php
include "../config/database.php";

$students = $conn->query("SELECT * FROM students");
?>

<form method="POST">

<?php while($row=$students->fetch_assoc()){ ?>

<p>

<?php echo $row['name']; ?>

<select name="status[<?php echo $row['id']; ?>]">

<option>Present</option>
<option>Absent</option>

</select>

</p>

<?php } ?>

<button name="save">Save Attendance</button>

</form>