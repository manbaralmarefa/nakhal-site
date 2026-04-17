<?php
$conn = new mysqli("localhost", "root", "", "nakhal");

if ($conn->connect_error) {
    die("فشل الاتصال");
}
?>