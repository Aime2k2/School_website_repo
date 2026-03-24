<?php
include "../config/database.php";

$result = $conn->query("
SELECT exams.*, COUNT(exam_bookings.id) as bookings
FROM exams
LEFT JOIN exam_bookings ON exams.id = exam_bookings.exam_id
GROUP BY exams.id
");
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5">

<h2>Admin Exam Control Panel</h2>

<a href="../dashboard/admin.php" class="btn btn-secondary mb-3">← Back to Dashboard</a>

<table class="table table-bordered">

<tr>
<th>Exam</th>
<th>Subject</th>
<th>Date</th>
<th>Status</th>
<th>Bookings</th>
<th>Actions</th>
</tr>

<?php while($row=$result->fetch_assoc()){ ?>

<tr>

<td><?php echo $row['title']; ?></td>
<td><?php echo $row['subject']; ?></td>
<td><?php echo $row['exam_date']; ?></td>
<td><?php echo $row['status']; ?></td>
<td><?php echo $row['bookings']; ?></td>

<td>

<a href="bookings.php?exam=<?php echo $row['id']; ?>" class="btn btn-info btn-sm">
View Students
</a>

<a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">
Edit
</a>

<a href="delete.php?id=<?php echo $row['id']; ?>" 
onclick="return confirm('Delete this exam?')" 
class="btn btn-danger btn-sm">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>

</div>