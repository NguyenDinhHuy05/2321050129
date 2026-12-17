<?php
    $thongBao = "";

    if (isset($_GET['xoa'])) {
        $idXoa = $_GET['xoa'];
        $sqlXoa = "DELETE FROM `mon_an` WHERE id = '$idXoa'";
        if (mysqli_query($conn, $sqlXoa)) {
            $thongBao = "Xóa món thành công!";
        } else {
            $thongBao = "Không thể xóa món này (đã có trong đơn hàng hoặc lịch sử)!";
        }
    }

    if (isset($_POST['them_mon'])) {
        $danhMucId = $_POST['danhMucId'];
        $tenMon    = $_POST['tenMon'];
        $donGia    = $_POST['donGia'];
        $dangBan   = isset($_POST['dangBan']) ? 1 : 0;
        $coTheTra  = isset($_POST['coTheTra']) ? 1 : 0;

        if (!empty($danhMucId) && !empty($tenMon) && $donGia !== "") {
            $sqlThem = "INSERT INTO `mon_an`(`danh_muc_id`, `ten_mon`, `don_gia`, `dang_ban`, `co_the_tra`)
                        VALUES ('$danhMucId', '$tenMon', '$donGia', '$dangBan', '$coTheTra')";
            if (mysqli_query($conn, $sqlThem)) {
                $thongBao = "Thêm món thành công!";
            } else {
                $thongBao = "Thêm không thành công!";
            }
        } else {
            $thongBao = "Vui lòng nhập đầy đủ thông tin!";
        }
    }

    if (isset($_POST['cap_nhat_mon'])) {
        $idSua     = $_POST['idSua'];
        $danhMucId = $_POST['danhMucId'];
        $tenMon    = $_POST['tenMon'];
        $donGia    = $_POST['donGia'];
        $dangBan   = isset($_POST['dangBan']) ? 1 : 0;
        $coTheTra  = isset($_POST['coTheTra']) ? 1 : 0;

        if (!empty($danhMucId) && !empty($tenMon) && $donGia !== "") {
            $sqlSua = "UPDATE `mon_an`
                       SET `danh_muc_id`='$danhMucId', `ten_mon`='$tenMon', `don_gia`='$donGia',
                           `dang_ban`='$dangBan', `co_the_tra`='$coTheTra'
                       WHERE `id`='$idSua'";
            if (mysqli_query($conn, $sqlSua)) {
                $thongBao = "Cập nhật món thành công!";
            } else {
                $thongBao = "Cập nhật không thành công!";
            }
        } else {
            $thongBao = "Vui lòng nhập đầy đủ thông tin!";
        }
    }

    $monSua = null;
    if (isset($_GET['sua'])) {
        $idCanSua = $_GET['sua'];
        $kqSua = mysqli_query($conn, "SELECT * FROM `mon_an` WHERE id = '$idCanSua'");
        $monSua = mysqli_fetch_assoc($kqSua);
    }

    $kqDanhMuc = mysqli_query($conn, "SELECT * FROM `danh_muc_mon` ORDER BY thu_tu_hien_thi ASC");
    $dsDanhMuc = array();
    while ($rDm = mysqli_fetch_assoc($kqDanhMuc)) {
        $dsDanhMuc[] = $rDm;
    }

    $kqDsMon = mysqli_query(
        $conn,
        "SELECT ma.*, dm.ten_danh_muc
         FROM `mon_an` ma
         LEFT JOIN `danh_muc_mon` dm ON dm.id = ma.danh_muc_id
         ORDER BY ma.id ASC"
    );
?>

<div class="QLMenu_wrap">
    <?php if (!empty($thongBao)) { ?>
        <p class="QLMenu_thongbao"><?php echo $thongBao; ?></p>
    <?php } ?>

    <div class="QLMenu_khung">
        <div class="QLMenu_form">
            <h3><?php echo ($monSua != null) ? "Cập nhật món" : "Thêm món"; ?></h3>
            <form action="index.php?trang=quanly&muc=menu<?php echo ($monSua != null) ? ('&sua=' . $monSua['id']) : ''; ?>" method="POST">
                <?php if ($monSua != null) { ?>
                    <input type="hidden" name="idSua" value="<?php echo $monSua['id']; ?>">
                <?php } ?>

                <div>
                    <p>Danh mục</p>
                    <select name="danhMucId">
                        <?php
                            for ($i = 0; $i < count($dsDanhMuc); $i++) {
                                $dm = $dsDanhMuc[$i];
                                $chon = ($monSua != null && $monSua['danh_muc_id'] == $dm['id']) ? ' selected' : '';
                                ?>
                                <option value="<?php echo $dm['id']; ?>"<?php echo $chon; ?>><?php echo $dm['ten_danh_muc']; ?></option>
                                <?php
                            }
                        ?>
                    </select>
                </div>

                <div>
                    <p>Tên món</p>
                    <input type="text" name="tenMon" value="<?php echo ($monSua != null) ? $monSua['ten_mon'] : ''; ?>">
                </div>

                <div>
                    <p>Đơn giá</p>
                    <input type="number" name="donGia" value="<?php echo ($monSua != null) ? (int)$monSua['don_gia'] : ''; ?>">
                </div>

                <div class="QLMenu_check">
                    <input type="checkbox" name="dangBan" value="1" <?php echo ($monSua == null || $monSua['dang_ban'] == 1) ? 'checked' : ''; ?>>
                    <span>Đang bán</span>
                </div>

                <div class="QLMenu_check">
                    <input type="checkbox" name="coTheTra" value="1" <?php echo ($monSua != null && $monSua['co_the_tra'] == 1) ? 'checked' : ''; ?>>
                    <span>Có thể trả món</span>
                </div>

                <div class="QLMenu_nut">
                    <?php if ($monSua != null) { ?>
                        <button type="submit" name="cap_nhat_mon">Cập nhật</button>
                        <a href="index.php?trang=quanly&muc=menu">Hủy</a>
                    <?php } else { ?>
                        <button type="submit" name="them_mon">Thêm</button>
                    <?php } ?>
                </div>
            </form>
        </div>

        <div class="QLMenu_bang">
            <h3>Danh sách thực đơn</h3>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Tên món</th>
                    <th>Danh mục</th>
                    <th>Đơn giá</th>
                    <th>Trạng thái</th>
                    <th>Trả món</th>
                    <th>Thao tác</th>
                </tr>
                <?php while ($row = mysqli_fetch_assoc($kqDsMon)) { ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['ten_mon']; ?></td>
                        <td><?php echo $row['ten_danh_muc']; ?></td>
                        <td><?php echo number_format($row['don_gia'], 0, ',', '.') . " ₫"; ?></td>
                        <td><?php echo ($row['dang_ban'] == 1) ? "Đang bán" : "Ngừng"; ?></td>
                        <td><?php echo ($row['co_the_tra'] == 1) ? "Có" : "Không"; ?></td>
                        <td>
                            <a class="QLMenu_sua" href="index.php?trang=quanly&muc=menu&sua=<?php echo $row['id']; ?>">Sửa</a>
                            <a class="QLMenu_xoa" href="index.php?trang=quanly&muc=menu&xoa=<?php echo $row['id']; ?>" onclick="return confirm('Xóa món này?');">Xóa</a>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </div>
</div>