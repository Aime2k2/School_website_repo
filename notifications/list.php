<?php
include "../config/database.php";

$result=$conn->query("SELECT * FROM notifications ORDER BY created_at DESC");
?>