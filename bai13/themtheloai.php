<?php
    $id = $_GET['id'];
    if(isset($_POST['tentheloai'])&& !empty($_POST['tentheloai'])){
        $tentheloai = $_POST['tentheloai'];
        $sql = "INSERT INTO `genre`(`name_genre`) VALUES ('$tentheloai')";
        
        if(mysqli_query($conn, $sql)){
            header("location: index.php?trang=theloai");
        }else{
            echo "Thêm không thành công";
        }
    }else {
        echo " vui lòng nhập đủ thông tin" ; 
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
    <form action="index.php?trang=themtheloai&id=<?php echo $id?>" method="POST">
        <div>
            <p>Tên thể loại</p>
            <input name="tentheloai" type="text">
        </div>
        <div>
           <button>Thêm</button>
        </div>
    </form>
</body>
</html>