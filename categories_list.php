<?php

include "db.php";

$sql = "SELECT * FROM categories";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>
    <title>عرض الفئات</title>
</head>
<body>

<h2>جميع الفئات</h2>

<table border="1" cellpadding="10">

    <tr>
        <th>ID</th>
        <th>اسم الفئة</th>
    </tr>

    <?php while($row = $result->fetch_assoc()) { ?>

    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['name']; ?></td>
    </tr>

    <?php } ?>

</table>

</body>
</html>