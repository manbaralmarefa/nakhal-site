<?php

$conn = new mysqli("localhost", "root", "", "nakhal");

$name = $_POST['name'];
$place = $_POST['place'];
$comment = $_POST['comment'];

$image = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];

move_uploaded_file($tmp, "uploads/".$image);

$sql = "INSERT INTO comments (name, place, comment, image)
VALUES ('$name','$place','$comment','$image')";

$conn->query($sql);
$rating = $_POST['rating'];

$sql = "INSERT INTO comments (name, place, comment, image, rating)
VALUES ('$name','$place','$comment','$image','$rating')";

echo "تم الإرسال بنجاح ";

?>