<?php
    include('connect.php');
    if (isset($_POST['tenDangNhap']) && isset($_POST['matKhau'])) {
        $tenDangNhap = mysqli_real_escape_string($conn, $_POST['tenDangNhap']);
        $matKhau = mysqli_real_escape_string($conn, $_POST['matKhau']);

        $sql = "SELECT nd.*, vt.ma_vai_tro, vt.ten_vai_tro
                FROM `nguoi_dung` nd
                JOIN `vai_tro` vt ON nd.vai_tro_id = vt.id
                WHERE nd.ten_dang_nhap = '$tenDangNhap'
                AND nd.mat_khau = '$matKhau'
                AND nd.dang_hoat_dong = 1   
                LIMIT 1";
        $ketQua = mysqli_query($conn, $sql);

        if ($ketQua && mysqli_num_rows($ketQua) > 0) {
            $row = mysqli_fetch_assoc($ketQua);
            session_start();
            $_SESSION['dangNhapThanhCong'] = "sucses";
            $_SESSION['user_id'] = (int)$row['id'];
            $_SESSION['ho_ten'] = $row['ho_ten'];
            $_SESSION['role'] = $row['ma_vai_tro'];
            $_SESSION['ten_vai_tro'] = $row['ten_vai_tro'];
            header('Location: index.php');
            exit;
        } else {
            $loiDangNhap = "Tên đăng nhập hoặc mật khẩu không chính xác";
        }
    }
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - Sen Việt</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <div class="login_wrapper">
        <div class="login_card">
            <div class="login_brand">
                <div class="login_logo">SV</div>
                <div class="login_brand_text">
                    <h3>Sen Việt</h3>
                    <p>Quản lý nhà hàng</p>
                </div>
            </div>

            <form action="login.php" method="POST" class="login_form">
                <div class="login_field">
                    <p>Tên đăng nhập</p>
                    <input name="tenDangNhap" type="text" placeholder="Nhập tên đăng nhập">
                </div>

                <div class="login_field">
                    <p>Mật khẩu</p>
                    <input name="matKhau" type="password" placeholder="Nhập mật khẩu">
                </div>

                <?php if (isset($loiDangNhap)) { ?>
                    <div class="login_error">
                        <p><?php echo $loiDangNhap; ?></p>
                    </div>
                <?php } ?>

                <div class="login_submit">
                    <button type="submit">Đăng nhập</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>