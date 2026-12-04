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
    <h1>Đây là trang Thể loại</h1>
    <table>
        <tr>
            <th>id</th>
            <th>Tên thể loại</th>
            <th></th>
        </tr>
        <?php
            $sql = "SELECT * FROM genre";
            $results = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_assoc($results)){         
                ?>
                <tr>
                    <td><?php echo $row['id']?></td>
                    <td><?php echo $row['name_genre']?></td>
                    <td>
                        <a href="index.php?trang=suatheloai&id=<?php echo $row['id']?>" >Sửa</a>
                        <a href="index.php?trang=xoatheloai&id=<?php echo $row['id']?>">Xóa</a>
                        <a href="index.php?trang=themtheloai&id=<?php echo $row['id']?>">Thêm</a>
                    </td>
                </tr>
                <?php 
            }
        ?>
    </table>
</body>
</html>