<?php
    $id = $_GET['id'];
    $sql= "DELETE FROM `genre` WHERE id = '$id'";
    mysqli_query($conn, $sql);
    header("location: index.php?trang=theloai");
?>