<?php

include "db.php";

$id = $_GET['id'];

$sql = "UPDATE news SET deleted = 1 WHERE id = $id";

if($conn->query($sql) === TRUE){
    header("Location: news_list.php");
} else {
    echo "خطأ في الحذف";
}

?>