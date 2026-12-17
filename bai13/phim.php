<?php
    $sqlfilms = "SELECT f.*, d.name_director, GROUP_CONCAT(g.name_genre SEPARATOR ', ') AS name_genre
                 FROM `films` f
                 JOIN `director` d ON f.director_id = d.id
                 JOIN `film_genre` fg ON f.id = fg.film_id
                 JOIN `genre` g ON fg.genre_id = g.id
                 GROUP BY f.id, f.name_film, f.time_film, f.release_year, f.introduce, f.director_id, d.name_director";
    $ketQuafilms = mysqli_query($conn, $sqlfilms);
?>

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
            <th>Thể loại</th>
            <th>đạo diễn</th>
        </tr>
        <?php      
            while($rowfilms = mysqli_fetch_assoc($ketQuafilms)){        
                ?>
                <tr>
                    <td><?php echo $rowfilms['id'] ?></td>
                    <td><?php echo $rowfilms['name_film']?></td>
                    <td><?php echo $rowfilms['time_film'] ?></td>
                    <td><?php echo $rowfilms['release_year'] ?></td>
                    <td><?php echo $rowfilms['introduce'] ?></td>
                    <td><?php echo $rowfilms['name_genre'] ?></td>
                    <td><?php echo $rowfilms['name_director'] ?></td>
                </tr>
                <?php 
            }
        ?>
    </table>
</body>
</html>