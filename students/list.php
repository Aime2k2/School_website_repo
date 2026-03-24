<?php
include "../config/database.php";

$limit = 5;
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$start = ($page-1) * $limit;

$search = isset($_GET['search']) ? $_GET['search'] : '';

$query = "SELECT * FROM students WHERE name LIKE '%$search%' LIMIT $start,$limit";
$result = $conn->query($query);

$total = $conn->query("SELECT COUNT(*) as count FROM students WHERE name LIKE '%$search%'");
$count = $total->fetch_assoc()['count'];
$pages = ceil($count/$limit);
?>

<!DOCTYPE html>
<html>
<head>

<title>Students</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>🎓 Students</h2>

<a href="../dashboard/admin.php" class="btn btn-secondary mb-3">← Dashboard</a>

<a href="add.php" class="btn btn-success mb-3">Add Student</a>
<a href="profile.php?id=<?php echo $row['id']; ?>" class="btn btn-info btn-sm">Profile</a>

<form method="GET" class="mb-3">

<input type="text" name="search" class="form-control" placeholder="Search student..." value="<?php echo $search; ?>">

</form>

<table class="table table-bordered table-hover">

<tr>
<th>Photo</th>
<th>Name</th>
<th>Email</th>
<th>Class</th>
<th>Actions</th>
</tr>

<?php while($row=$result->fetch_assoc()){ ?>

<tr>

<td>
<img src="../uploads/<?php echo $row['photo']; ?>" width="50">
</td>

<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['class']; ?></td>

<td>

<a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>

<a href="delete.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Delete this student?')"
class="btn btn-danger btn-sm">Delete</a>

</td>

</tr>

<?php } ?>

</table>

<nav>

<ul class="pagination">

<?php for($i=1;$i<=$pages;$i++){ ?>

<li class="page-item">

<a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo $search; ?>">
<?php echo $i; ?>
</a>

</li>

<?php } ?>

</ul>

</nav>

</div>

</body>
</html>