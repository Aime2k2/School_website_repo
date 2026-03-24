<?php
include "../config/database.php";

if(isset($_POST['upload'])){

$title=$_POST['title'];
$class=$_POST['class'];

$file=$_FILES['file']['name'];
$tmp=$_FILES['file']['tmp_name'];

move_uploaded_file($tmp,"../uploads/".$file);

$conn->query("INSERT INTO assignments(title,file,class)
VALUES('$title','$file','$class')");
}
?>