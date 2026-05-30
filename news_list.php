<?php

include "db.php";

$sql = "SELECT news.*, categories.name AS category_name
        FROM news
        JOIN categories ON news.category_id = categories.id
        WHERE news.deleted = 0";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>
    <title>جميع الأخبار</title>
</head>
<body>

<h2>جميع الأخبار</h2>

<table border="1" cellpadding="10">

    <tr>
        <th>ID</th>
        <th>العنوان</th>
        <th>الفئة</th>
        <th>التفاصيل</th>
        <th>الصورة</th>
        <th>تعديل</th>
        <th>حذف</th>
    </tr>

    <?php while($row = $result->fetch_assoc()) { ?>

    <tr>
        <td><?php echo $row['id']; ?></td>

        <td><?php echo $row['title']; ?></td>

        <td><?php echo $row['category_name']; ?></td>

        <td><?php echo $row['details']; ?></td>

        <td>
            <img src="uploads/<?php echo $row['image']; ?>" width="100">
        </td>

        <td>
            <a href="news_edit.php?id=<?php echo $row['id']; ?>">
                تعديل
            </a>
        </td>

        <td>
            <a href="delete_news.php?id=<?php echo $row['id']; ?>">
                حذف
            </a>
        </td>

    </tr>

    <?php } ?>

</table>

</body>
</html>