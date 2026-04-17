<?php
$conn = new mysqli("localhost", "root", "", "nakhal");

$id = $_POST['id'];

$conn->query("UPDATE comments SET likes = likes + 1 WHERE id = $id");

header("Location: feedback.php");
?>