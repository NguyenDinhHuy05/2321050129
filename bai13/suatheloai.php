<?php
    $id = $_GET['id'];
    $sql = "SELECT * FROM `genre` WHERE id = '$id'";
    $results = mysqli_query($conn, $sql);
    $theloai = mysqli_fetch_assoc($results);
    if(isset($_POST['tentheloai'])){
        $tenTheLoai = trim($_POST['tentheloai']);
        if(!empty($tenTheLoai)){
            $sql = "UPDATE `genre` SET `name_genre`='$tenTheLoai' WHERE id = '$id'";
            if(mysqli_query($conn, $sql)){
                    header("location: index.php?trang=theloai");
            }
            else{
                echo "thêm không thành công!";
            }
        }else{
            echo "Vui lòng nhập đầy đủ thông tin!";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Cập nhật thể loại</h1>
    <form action="index.php?trang=suatheloai&id=<?php echo $id?>" method="POST">
        <div>
            <p>Tên thể loại</p>
            <input name="tentheloai" value="<?php echo $theloai['name_genre'] ?>" type="text">
        </div>
        <div>
           <button>Cập nhật</button>
        </div>
    </form>
</body>
</html>