<?php
    include('connect.php');
    session_start();

    if (isset($_GET['trang']) && $_GET['trang'] === 'dangxuat') {
        session_unset();
        session_destroy();
        header('Location: login.php');
        exit;
    }

    if (!isset($_SESSION['dangNhapThanhCong']) || $_SESSION['dangNhapThanhCong'] !== "sucses") {
        header('Location: login.php');
        exit;
    }

    $userId      = $_SESSION['user_id'] ?? null;
    $hoTen       = $_SESSION['ho_ten'] ?? '';
    $roleHienTai = $_SESSION['role'] ?? '';
    $tenVaiTro   = $_SESSION['ten_vai_tro'] ?? '';

    $trangQuanLy = 0;
    if (isset($_GET['trang']) && $_GET['trang'] == 'quanly' && $roleHienTai == 'QUAN_LY') {
        $trangQuanLy = 1;
    }

    $mangTen = explode(' ', trim($hoTen));
    $tuCuoi = end($mangTen);
    $chuCaiDau = mb_strtoupper(mb_substr($tuCuoi, 0, 1, 'UTF-8'), 'UTF-8');
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
        <link rel="stylesheet" href="styleMain.css">
        <link rel="stylesheet" href="2321050129_NguyenDinhHuy/ThuNgan.css">
        <link rel="stylesheet" href="2321050129_NguyenDinhHuy/tramon.css">
        <link rel="stylesheet" href="2321050129_NguyenDinhHuy/QuanlyTkmenu.css">
        <link rel="stylesheet" href="2321050129_NguyenDinhHuy/Quanlytaikhoan/Quanlytaikhoan.css">
        <link rel="stylesheet" href="2321050129_NguyenDinhHuy/Quanlymenu/Quanlymenu.css">
        <link rel="stylesheet" href="Quanly/QuanLyDuyet.css">
    </head>
    <body>
        <header>
            <div class="header_left">
                <img src="img/helloKitty.jpg" alt="">
                <div class="brand">
                    <h3>Sen Việt</h3>
                    <p>Quản lý nhà hàng</p>
                </div>
            </div>

            <div class="header_right">
                <div class="role">
                    <p>VAI TRÒ</p>
                    <b class="role_name"><?php echo $tenVaiTro; ?></b>
                </div>

                <button type="button">
                    🔔
                    <span>1</span>
                </button>

                <div class="user">
                    <div class="avatar"><?php echo $chuCaiDau; ?></div>
                    <div class="user_info">
                        <p><?php echo $hoTen; ?></p>
                        <span><?php echo $tenVaiTro; ?></span>
                    </div>
                </div>

                <time id="clock"></time>
                <div class="header_actions">
                    <button type="button" class="btn_dangxuat" onclick="dangXuat()">Đăng xuất</button>
                    <a href="index.php?trang=quanly&muc=taikhoan" id="btnQuanLy" class="btn_quanly">Quản lý</a>
                </div>
            </div>
        </header>

        <main>
            <?php
                if ($trangQuanLy == 1) {
                    include('2321050129_NguyenDinhHuy/QuanlyTkmenu.php');
                } else {
                    switch ($roleHienTai) {
                        case 'QUAN_LY':
                            include('Quanly/QuanLyDuyet.php');
                            break;
                        case 'PHUC_VU':
                            // include('PhucVu.php');
                            break;
                        case 'THU_NGAN':
                            include('2321050129_NguyenDinhHuy/ThuNgan.php');
                            break;
                        case 'BEP':
                            // include('Bep.php');
                            break;
                    }
                }
            ?>
        </main>

        <script>
            <?php if ($roleHienTai == 'QUAN_LY') { ?>
                document.getElementById("btnQuanLy").style.display = "inline-block";
            <?php } else { ?>
                document.getElementById("btnQuanLy").style.display = "none";
            <?php } ?>

            function dangXuat() {
                window.location.href = "index.php?trang=dangxuat";
            }

            function updateClock() {
                const clock = document.getElementById("clock");
                if (!clock) return;
                const now = new Date();
                const time = now.toLocaleTimeString("vi-VN", {
                    hour: "2-digit",
                    minute: "2-digit",
                    hour12: false
                });
                clock.textContent = time;
            }

            updateClock();
            setInterval(updateClock, 5000);
        </script>
    </body>
</html>