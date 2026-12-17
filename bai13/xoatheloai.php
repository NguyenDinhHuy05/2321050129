<!-- <?php
    $id = $_GET['id'];
    $sql= "DELETE FROM `genre` WHERE id = '$id'";
    mysqli_query($conn, $sql);
    header("location: index.php?trang=theloai");
?> -->

<?php
    $id = (int)$_GET['id'];
    $sql = "DELETE FROM `genre` WHERE id = $id";
    mysqli_query($conn, $sql);

    // Đánh lại id liên tục từ 1 cho bảng genre
    mysqli_query($conn, "SET @stt := 0;");
    mysqli_query($conn, "UPDATE `genre` SET `id` = (@stt := @stt + 1) ORDER BY `id` ASC;");

    // Đặt lại AUTO_INCREMENT cho lần thêm tiếp theo
    $res = mysqli_query($conn, "SELECT COALESCE(MAX(`id`), 0) + 1 AS next_id FROM `genre`;");
    $row = mysqli_fetch_assoc($res);
    $next_id = (int)$row['next_id'];
    mysqli_query($conn, "ALTER TABLE `genre` AUTO_INCREMENT = $next_id;");

    header("location: index.php?trang=theloai");
    exit;
?>