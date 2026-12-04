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
    <h1>Đây là trang phim</h1>
    <table>
        <tr>
            <th>id</th>
            <th>Tên phim</th>
            <th>thời lượng</th>
            <th>năm sản xuất</th>
            <th>giới thiệu</th>
            <th>đạo diễn</th>
        </tr>
        <?php
            $sqlfilms = "SELECT * FROM `films`";
            $sqlUsers = "SELECT * FROM `users`";
            $sqldirector = "SELECT * FROM `director`";
            $ketQuafilms = mysqli_query($conn, $sqlfilms);
            $ketQuaUsers = mysqli_query($conn, $sqlUsers);
            $ketQuadirector = mysqli_query($conn, $sqldirector);
            $rowusers = mysqli_fetch_assoc($ketQuaUsers);
            
            while($rowfilms = mysqli_fetch_assoc($ketQuafilms)){         
                ?>
                <tr>
                    <td><?php echo $rowfilms['id'] ?></td>
                    <td><?php echo $rowfilms['name_film']?></td>
                    <td><?php echo $rowfilms['time_film'] ?></td>
                    <td><?php echo $rowfilms['release_year'] ?></td>
                    <td><?php echo $rowfilms['introduce'] ?></td>
                    <td><?php 
                        mysqli_data_seek($ketQuadirector, 0);
                        while($rowdirector = mysqli_fetch_assoc($ketQuadirector)){
                            if($rowdirector['id']==$rowfilms['director_id']){
                                echo $rowdirector['name_director'];
                            }
                        }
                    ?></td>
                </tr>
                <?php 
            }
        ?>
    </table>
</body>
</html>