<?php
include "../config/database.php";

$result=$conn->query("SELECT * FROM assignments");
?>

<table class="table">

<tr>
<th>Title</th>
<th>Download</th>
</tr>

<?php while($row=$result->fetch_assoc()){ ?>

<tr>

<td><?php echo $row['title']; ?></td>

<td>

<a href="../uploads/<?php echo $row['file']; ?>" class="btn btn-primary">
Download
</a>

</td>

</tr>

<?php } ?>

</table>