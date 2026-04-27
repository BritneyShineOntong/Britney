<?php
include 'db.php';

$conn->query("DELETE FROM student");

header("Location: index.php");

?>