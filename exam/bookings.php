<?php
include "../config/database.php";

$id=$_GET['exam'];

$result=$conn->query("
SELECT students.name,students.email
FROM exam_bookings
JOIN students ON students.id=exam_bookings.student_id
WHERE exam_id=$id
");
?>

<div class="container mt-5">

<h3>Booked Students</h3>

<table class="table">

<tr>
<th>Name</th>
<th>Email</th>
</tr>

<?php while($row=$result->fetch_assoc()){ ?>

<tr>

<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>

</tr>
<a href="download.php?exam=<?php echo $id; ?>" class="btn btn-primary">
Download CSV
</a>

<?php } ?>

</table>

</div>