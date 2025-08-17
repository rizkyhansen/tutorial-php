<?php 

require_once '../config/database.php';
$id = $_GET['id'];

//query menghapus data
$sql = "DELETE FROM employees where id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute(['id'=> $id]);

header('location: index.php')

?>