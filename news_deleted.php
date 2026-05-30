<?php

include "db.php";

$sql = "SELECT news.*, categories.name AS category_name
        FROM news
        JOIN categories ON news.category_id = categories.id
        WHERE news.deleted = 1";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>
    <title>الأخبار المحذوفة</title>
</head>
<body>

<h2>الأخبار المحذوفة</h2>

<table border="1" cellpadding="10">

    <tr>
        <th>ID</th>
        <th>العنوان</th>
        <th>الفئة</th>
        <th>التفاصيل</th>
    </tr>

    <?php while($row = $result->fetch_assoc()) { ?>

    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['title']; ?></td>
        <td><?php echo $row['category_name']; ?></td>
        <td><?php echo $row['details']; ?></td>
    </tr>

    <?php } ?>

</table>

</body>
</html>