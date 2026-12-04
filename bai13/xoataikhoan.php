
<?php
    $id = $_GET['id'];
    $sql ="DELETE FROM `users` where id = '$id'";
    mysqli_query($conn, $sql);
    header("location: index.php?trang=taikhoan");
?>