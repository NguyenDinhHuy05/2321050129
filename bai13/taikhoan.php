<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table{
            width: 100%;
        }
        tr,th,td{
            border: 1px solid black;
        }
    </style>
</head>
<body>
    <h1>Danh sách tài khoản</h1>
    <table>
        <tr>
            <th>id</th>
            <th>Tên đăng nhập</th>
            <th>Email</th>
            <th>Số điện thoại</th>
        </tr>
        <?php
            $sql = "select * from users";
            $ketQua = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_assoc($ketQua)){         
                ?>
                <tr>
                    <td><?php echo $row['id'] ?></td>
                    <td><?php echo $row['userName'] ?></td>
                    <td><?php echo $row['email'] ?></td>
                    <td><?php echo $row['numberPhone'] ?></td>
                    <td>
                        <a  href="index.php?trang=capnhattaikhoan&id=<?php echo $row['id'] ?>">Sửa</a>
                        <a class="xoa" href="index.php?trang=xoataikhoan&id=<?php echo $row['id'] ?>">Xóa</a>
                    </td>
                </tr>
                <?php 
            }
        ?>
    </table>
</body>
</html>