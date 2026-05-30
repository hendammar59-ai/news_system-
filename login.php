<?php

session_start();
include "db.php";

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users 
            WHERE email='$email' 
            AND password='$password'";

    $result = $conn->query($sql);

    if($result->num_rows > 0){

        $user = $result->fetch_assoc();

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];

        header("Location: index.php");
        exit();

    } else {

        echo "بيانات الدخول غير صحيحة";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>تسجيل الدخول</h2>

<form method="POST">

    <input type="email" name="email" placeholder="الايميل" required><br><br>

    <input type="password" name="password" placeholder="كلمة المرور" required><br><br>

    <button type="submit" name="login">Login</button>

</form>

</body>
</html>