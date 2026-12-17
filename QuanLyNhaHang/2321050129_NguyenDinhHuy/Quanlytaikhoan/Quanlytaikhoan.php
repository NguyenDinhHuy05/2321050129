<?php
    $thongBao = "";

    if (isset($_GET['xoa'])) {
        $idXoa = $_GET['xoa'];
        $sqlXoa = "DELETE FROM `nguoi_dung` WHERE id = '$idXoa'";
        if (mysqli_query($conn, $sqlXoa)) {
            $thongBao = "Xóa tài khoản thành công!";
        } else {
            $thongBao = "Không thể xóa tài khoản này (đang có dữ liệu liên quan)!";
        }
    }

    if (isset($_POST['them_tk'])) {
        $tenDangNhap = $_POST['tenDangNhap'];
        $matKhau     = $_POST['matKhau'];
        $hoTenTk     = $_POST['hoTen'];
        $soDienThoai = $_POST['soDienThoai'];
        $vaiTroId    = $_POST['vaiTroId'];
        $hoatDong    = isset($_POST['dangHoatDong']) ? 1 : 0;

        if (!empty($tenDangNhap) && !empty($matKhau) && !empty($hoTenTk) && !empty($vaiTroId)) {
            $sqlThem = "INSERT INTO `nguoi_dung`(`ten_dang_nhap`, `mat_khau`, `ho_ten`, `so_dien_thoai`, `vai_tro_id`, `dang_hoat_dong`)
                        VALUES ('$tenDangNhap', '$matKhau', '$hoTenTk', '$soDienThoai', '$vaiTroId', '$hoatDong')";
            if (mysqli_query($conn, $sqlThem)) {
                $thongBao = "Thêm tài khoản thành công!";
            } else {
                $thongBao = "Thêm không thành công!";
            }
        } else {
            $thongBao = "Vui lòng nhập đầy đủ thông tin!";
        }
    }

    if (isset($_POST['cap_nhat_tk'])) {
        $idSua       = $_POST['idSua'];
        $tenDangNhap = $_POST['tenDangNhap'];
        $matKhau     = $_POST['matKhau'];
        $hoTenTk     = $_POST['hoTen'];
        $soDienThoai = $_POST['soDienThoai'];
        $vaiTroId    = $_POST['vaiTroId'];
        $hoatDong    = isset($_POST['dangHoatDong']) ? 1 : 0;

        if (!empty($tenDangNhap) && !empty($hoTenTk) && !empty($vaiTroId)) {
            if (!empty($matKhau)) {
                $sqlSua = "UPDATE `nguoi_dung`
                           SET `ten_dang_nhap`='$tenDangNhap', `mat_khau`='$matKhau', `ho_ten`='$hoTenTk',
                               `so_dien_thoai`='$soDienThoai', `vai_tro_id`='$vaiTroId', `dang_hoat_dong`='$hoatDong'
                           WHERE `id`='$idSua'";
            } else {
                $sqlSua = "UPDATE `nguoi_dung`
                           SET `ten_dang_nhap`='$tenDangNhap', `ho_ten`='$hoTenTk',
                               `so_dien_thoai`='$soDienThoai', `vai_tro_id`='$vaiTroId', `dang_hoat_dong`='$hoatDong'
                           WHERE `id`='$idSua'";
            }

            if (mysqli_query($conn, $sqlSua)) {
                $thongBao = "Cập nhật tài khoản thành công!";
            } else {
                $thongBao = "Cập nhật không thành công!";
            }
        } else {
            $thongBao = "Vui lòng nhập đầy đủ thông tin!";
        }
    }

    $tkSua = null;
    if (isset($_GET['sua'])) {
        $idCanSua = $_GET['sua'];
        $kqSua = mysqli_query($conn, "SELECT * FROM `nguoi_dung` WHERE id = '$idCanSua'");
        $tkSua = mysqli_fetch_assoc($kqSua);
    }

    $kqVaiTro = mysqli_query($conn, "SELECT * FROM `vai_tro` ORDER BY id ASC");
    $dsVaiTro = array();
    while ($rVt = mysqli_fetch_assoc($kqVaiTro)) {
        $dsVaiTro[] = $rVt;
    }

    $kqDsTk = mysqli_query(
        $conn,
        "SELECT nd.*, vt.ten_vai_tro
         FROM `nguoi_dung` nd
         LEFT JOIN `vai_tro` vt ON vt.id = nd.vai_tro_id
         ORDER BY nd.id ASC"
    );
?>

<div class="QLTK_wrap">
    <?php if (!empty($thongBao)) { ?>
        <p class="QLTK_thongbao"><?php echo $thongBao; ?></p>
    <?php } ?>

    <div class="QLTK_khung">
        <div class="QLTK_form">
            <h3><?php echo ($tkSua != null) ? "Cập nhật tài khoản" : "Thêm tài khoản"; ?></h3>
            <form action="index.php?trang=quanly&muc=taikhoan<?php echo ($tkSua != null) ? ('&sua=' . $tkSua['id']) : ''; ?>" method="POST">
                <?php if ($tkSua != null) { ?>
                    <input type="hidden" name="idSua" value="<?php echo $tkSua['id']; ?>">
                <?php } ?>

                <div>
                    <p>Tên đăng nhập</p>
                    <input type="text" name="tenDangNhap" value="<?php echo ($tkSua != null) ? $tkSua['ten_dang_nhap'] : ''; ?>">
                </div>

                <div>
                    <p>Mật khẩu<?php echo ($tkSua != null) ? " (để trống nếu giữ nguyên)" : ""; ?></p>
                    <input type="text" name="matKhau" value="">
                </div>

                <div>
                    <p>Họ tên</p>
                    <input type="text" name="hoTen" value="<?php echo ($tkSua != null) ? $tkSua['ho_ten'] : ''; ?>">
                </div>

                <div>
                    <p>Số điện thoại</p>
                    <input type="text" name="soDienThoai" value="<?php echo ($tkSua != null) ? $tkSua['so_dien_thoai'] : ''; ?>">
                </div>

                <div>
                    <p>Vai trò</p>
                    <select name="vaiTroId">
                        <?php
                            for ($i = 0; $i < count($dsVaiTro); $i++) {
                                $vt = $dsVaiTro[$i];
                                $chon = ($tkSua != null && $tkSua['vai_tro_id'] == $vt['id']) ? ' selected' : '';
                                ?>
                                <option value="<?php echo $vt['id']; ?>"<?php echo $chon; ?>><?php echo $vt['ten_vai_tro']; ?></option>
                                <?php
                            }
                        ?>
                    </select>
                </div>

                <div class="QLTK_check">
                    <input type="checkbox" name="dangHoatDong" value="1" <?php echo ($tkSua == null || $tkSua['dang_hoat_dong'] == 1) ? 'checked' : ''; ?>>
                    <span>Đang hoạt động</span>
                </div>

                <div class="QLTK_nut">
                    <?php if ($tkSua != null) { ?>
                        <button type="submit" name="cap_nhat_tk">Cập nhật</button>
                        <a href="index.php?trang=quanly&muc=taikhoan">Hủy</a>
                    <?php } else { ?>
                        <button type="submit" name="them_tk">Thêm</button>
                    <?php } ?>
                </div>
            </form>
        </div>

        <div class="QLTK_bang">
            <h3>Danh sách tài khoản</h3>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Tên đăng nhập</th>
                    <th>Họ tên</th>
                    <th>SĐT</th>
                    <th>Vai trò</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
                <?php while ($row = mysqli_fetch_assoc($kqDsTk)) { ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['ten_dang_nhap']; ?></td>
                        <td><?php echo $row['ho_ten']; ?></td>
                        <td><?php echo $row['so_dien_thoai']; ?></td>
                        <td><?php echo $row['ten_vai_tro']; ?></td>
                        <td><?php echo ($row['dang_hoat_dong'] == 1) ? "Hoạt động" : "Khóa"; ?></td>
                        <td>
                            <a class="QLTK_sua" href="index.php?trang=quanly&muc=taikhoan&sua=<?php echo $row['id']; ?>">Sửa</a>
                            <a class="QLTK_xoa" href="index.php?trang=quanly&muc=taikhoan&xoa=<?php echo $row['id']; ?>" onclick="return confirm('Xóa tài khoản này?');">Xóa</a>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </div>
</div>