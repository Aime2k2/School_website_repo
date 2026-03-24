<?php
include "../config/database.php";

$student_id = $_SESSION['id'];

$result=$conn->query("SELECT * FROM marks WHERE student_id=$student_id");
?>

<table class="table">

<tr>
<th>Subject</th>
<th>Marks</th>
</tr>

<?php while($row=$result->fetch_assoc()){ ?>

<tr>

<td><?php echo $row['subject']; ?></td>
<td><?php echo $row['marks']; ?></td>

</tr>

<?php } ?>

</table>