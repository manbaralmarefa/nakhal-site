<?php
$conn = new mysqli("localhost", "root", "", "nakhal");
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>شارك تجربتك</title>

<style>
body{
    font-family:'Tahoma';
    direction:rtl;
    margin:0;
    background: linear-gradient(to bottom, #f8f5f0, #ffffff);
}

header{
    background:#5d4037;
    color:white;
    text-align:center;
    padding:20px;
}

.form-container{
    background:white;
    width:50%;
    margin:30px auto;
    padding:20px;
    border-radius:15px;
}

input, textarea, select{
    width:100%;
    padding:10px;
    margin:10px 0;
}

button{
    background:#5d4037;
    color:white;
    padding:10px;
    border:none;
    border-radius:10px;
    cursor:pointer;
}

.comments{
    width:70%;
    margin:auto;
}

.card{
    background:white;
    margin:15px 0;
    padding:15px;
    border-radius:10px;
}

.card img{
    width:200px;
    margin-top:10px;
}
</style>

</head>

<body>

<header>
<h1>📝 شارك تجربتك</h1>
</header>

<div class="form-container">

<form action="save.php" method="POST" enctype="multipart/form-data">

<input type="text" name="name" placeholder="اسمك" required>

<input type="text" name="place" placeholder="اسم المكان" required>

<textarea name="comment" placeholder="اكتب تجربتك" required></textarea>

<label>⭐ التقييم:</label>
<select name="rating" required>
<option value="">اختر</option>
<option value="1">⭐</option>
<option value="2">⭐⭐</option>
<option value="3">⭐⭐⭐</option>
<option value="4">⭐⭐⭐⭐</option>
<option value="5">⭐⭐⭐⭐⭐</option>
</select>

<input type="file" name="image" required>

<button type="submit">إرسال</button>

</form>

</div>

<div class="comments">

<h2 style="text-align:center;">📸 تجارب الزوار</h2>

<?php
$result = $conn->query("SELECT * FROM comments ORDER BY id DESC");

while($row = $result->fetch_assoc()){
    echo "<div class='card'>";
    
    echo "<h3>".$row['name']."</h3>";
    echo "<p><b>المكان:</b> ".$row['place']."</p>";
    echo "<p>".$row['comment']."</p>";

    // ⭐ عرض التقييم
    echo "<p>التقييم: ";
    for($i=1; $i<=5; $i++){
        if($i <= $row['rating']){
            echo "⭐";
        } else {
            echo "☆";
        }
    }
    echo "</p>";

    // 📸 الصورة
    echo "<img src='uploads/".$row['image']."'>";

    // ❤️ زر اللايك
    echo "<form action='like.php' method='POST'>
    <input type='hidden' name='id' value='".$row['id']."'>
    <button>❤️ ".$row['likes']."</button>
    </form>";

    echo "</div>";
}
?>

</div>

</body>
</html>