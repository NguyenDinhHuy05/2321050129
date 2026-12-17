<?php
    $muc = 'taikhoan';
    if (isset($_GET['muc'])) {
        $muc = $_GET['muc'];
    }
?>
<div class="Tkmenu_wrap">
    <div class="Tkmenu_tabs">
        <a href="index.php?trang=quanly&muc=taikhoan" class="Tkmenu_tab<?php echo ($muc == 'taikhoan') ? ' active' : ''; ?>">
            <h4>Quản lý tài khoản</h4>
        </a>
        <a href="index.php?trang=quanly&muc=menu" class="Tkmenu_tab<?php echo ($muc == 'menu') ? ' active' : ''; ?>">
            <h4>Quản lý thực đơn</h4>
        </a>
        <a href="index.php" class="Tkmenu_tab Tkmenu_exit">
            <h4>Thoát</h4>
        </a>
    </div>

    <div class="Tkmenu_body">
        <?php
            if ($muc == 'menu') {
                include('2321050129_NguyenDinhHuy/Quanlymenu/Quanlymenu.php');
            } else {
                include('2321050129_NguyenDinhHuy/Quanlytaikhoan/Quanlytaikhoan.php');
            }
        ?>
    </div>
</div>