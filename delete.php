<?php 
require 'db.php';

$id=(int) $_GET['id'];

$sql="DELETE FROM students WHERE id=$id";
$conn->query($sql);

header('Location: index.php?msg=deleted');
exit;

?>