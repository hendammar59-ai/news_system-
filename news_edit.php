<?php

include "db.php";

$id = $_GET['id'];

$sql = "SELECT * FROM news WHERE id = $id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

$categories = $conn->query("SELECT * FROM categories");

if(isset($_POST['update'])){

    $title = $_POST['title'];
    $category_id = $_POST['category_id'];
    $details = $_POST['details'];

    $image = $_FILES['image']['name'];

    if($image != ""){

        $tmp = $_FILES['image']['tmp_name'];
        move_uploaded_file($tmp, "uploads/".$image);

        $sql = "UPDATE news SET 
                title='$title',
                category_id='$category_id',
                details='$details',
                image='$image'
                WHERE id=$id";

    } else {

        $sql = "UPDATE news SET 
                title='$title',
                category_id='$category_id',
                details='$details'
                WHERE id=$id";
    }

    if($conn->query($sql) === TRUE){
        header("Location: news_list.php");
    } else {
        echo "خطأ في التعديل";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>تعديل خبر</title>
</head>
<body>

<h2>تعديل الخبر</h2>

<form method="POST" enctype="multipart/form-data">

    <input type="text" name="title" value="<?php echo $row['title']; ?>"><br><br>

    <select name="category_id">

        <?php while($c = $categories->fetch_assoc()) { ?>

            <option value="<?php echo $c['id']; ?>"
                <?php if($c['id'] == $row['category_id']) echo "selected"; ?>>

                <?php echo $c['name']; ?>

            </option>

        <?php } ?>

    </select>

    <br><br>

    <textarea name="details"><?php echo $row['details']; ?></textarea>

    <br><br>

    <input type="file" name="image">

    <br><br>

    <button type="submit" name="update">تعديل</button>

</form>

</body>
</html>