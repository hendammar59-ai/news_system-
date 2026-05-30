<?php

session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h1>مرحبًا <?php echo $_SESSION['user_name']; ?></h1>

<h2>Dashboard</h2>

<hr>

<ul>

    <li>
        <a href="categories_add.php">
            إضافة فئة
        </a>
    </li>

    <br>

    <li>
        <a href="categories_list.php">
            عرض الفئات
        </a>
    </li>

    <br>

    <li>
        <a href="news_add.php">
            إضافة خبر
        </a>
    </li>

    <br>

    <li>
        <a href="news_list.php">
            عرض جميع الأخبار
        </a>
    </li>

    <br>

    <li>
        <a href="news_deleted.php">
            عرض الأخبار المحذوفة
        </a>
    </li>
    <br><br>

<a href="logout.php">
    تسجيل الخروج
</a>

</ul>

</body>
</html>