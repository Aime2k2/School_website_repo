<?php
include "../config/database.php";

$result=$conn->query("SELECT * FROM exams");
?>

<div class="container mt-5">

<h3>Available Exams</h3>

<table class="table">

<tr>
<th>Exam</th>
<th>Subject</th>
<th>Date</th>
<th>Action</th>
</tr>

<?php while($row=$result->fetch_assoc()){ ?>

<tr>

<td><?php echo $row['title']; ?></td>
<td><?php echo $row['subject']; ?></td>
<td><?php echo $row['exam_date']; ?></td>

<td>

<a href="book.php?id=<?php echo $row['id']; ?>" class="btn btn-success">
Book Exam
</a>

</td>

</tr>

<?php } ?>

</table>

</div>