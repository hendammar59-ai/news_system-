<?php

include "db.php";

if(isset($_POST['register'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "INSERT INTO users(name,email,password)
            VALUES('$name','$email','$password')";

    if($conn->query($sql) === TRUE){
        echo "تم إنشاء الحساب بنجاح";
    } else {
        echo "يوجد خطأ";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

<h2>إنشاء حساب</h2>

<form method="POST">

    <input type="text" name="name" placeholder="الاسم"><br><br>

    <input type="email" name="email" placeholder="الايميل"><br><br>

    <input type="password" name="password" placeholder="كلمة المرور"><br><br>

    <button type="submit" name="register">Register</button>

</form>

</body>
</html>