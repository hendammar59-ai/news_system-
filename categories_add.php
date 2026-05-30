<?php

include "db.php";

if(isset($_POST['add'])){

    $name = $_POST['name'];

    $sql = "INSERT INTO categories(name)
            VALUES('$name')";

    if($conn->query($sql) === TRUE){

        echo "تم إضافة الفئة بنجاح";

    } else {

        echo "يوجد خطأ";

    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>إضافة فئة</title>
</head>
<body>

<h2>إضافة فئة</h2>

<form method="POST">

    <input type="text"
           name="name"
           placeholder="اسم الفئة">

    <br><br>

    <button type="submit" name="add">
        إضافة
    </button>

</form>

</body>
</html>