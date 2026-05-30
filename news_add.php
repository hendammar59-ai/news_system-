<?php

session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$sql = "SELECT * FROM categories";
$categories = $conn->query($sql);

if(isset($_POST['add'])){

    $title = $_POST['title'];
    $category_id = $_POST['category_id'];
    $details = $_POST['details'];
    $user_id = $_SESSION['user_id'];

    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp, "uploads/".$image);

    $sql = "INSERT INTO news(title,category_id,details,image,user_id,deleted)
            VALUES('$title','$category_id','$details','$image','$user_id',0)";

    if($conn->query($sql) === TRUE){
        echo "تم إضافة الخبر بنجاح";
    } else {
        echo "خطأ في الإضافة";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>إضافة خبر</title>
</head>
<body>

<h2>إضافة خبر</h2>

<form method="POST" enctype="multipart/form-data">

    <input type="text" name="title" placeholder="عنوان الخبر"><br><br>

    <select name="category_id">

        <?php while($row = $categories->fetch_assoc()) { ?>

            <option value="<?php echo $row['id']; ?>">
                <?php echo $row['name']; ?>
            </option>

        <?php } ?>

    </select>

    <br><br>

    <textarea name="details" placeholder="تفاصيل الخبر"></textarea>

    <br><br>

    <input type="file" name="image">

    <br><br>

    <button type="submit" name="add">حفظ الخبر</button>

</form>

</body>
</html>