<?php
    $thongBaoGiam = "";
    $choDuyetGiam = false;
    $ptDaDuyet = 0;

    $ctdhIdDauTien = "NULL";
    if ($donHangHienTai > 0 && $ketQuachi_tiet_don_hang) {
        mysqli_data_seek($ketQuachi_tiet_don_hang, 0);
        while ($rowCtTmp = mysqli_fetch_assoc($ketQuachi_tiet_don_hang)) {
            if ((int)$rowCtTmp['don_hang_id'] === $donHangHienTai) {
                $ctdhIdDauTien = (int)$rowCtTmp['id'];
                break;
            }
        }
    }

    if (isset($_POST['gui_duyet_giam']) && $banDangXem) {
        $ptGiam = (int)$_POST['pt_giam_gui'];
        $tienGiamGui = (int)$_POST['tien_giam_gui'];
        $lyDoGui = mysqli_real_escape_string($conn, $_POST['ly_do_gui']);
        $banIdGui = (int)$banDangXem['ban_id'];

        mysqli_query(
            $conn,
            "INSERT INTO yeu_cau_giam_gia (ban_id, don_hang_id, chi_tiet_don_hang_id, phan_tram_giam, tien_giam, ly_do, trang_thai)
             VALUES ('$banIdGui', '$donHangHienTai', $ctdhIdDauTien, '$ptGiam', '$tienGiamGui', '$lyDoGui', 'CHO_DUYET')"
        );

        echo "<script>window.location.href = 'index.php?ban_id=" . $banIdGui . "';</script>";
        exit;
    }

    if ($banDangXem && $donHangHienTai > 0) {
        $kqCho = mysqli_query(
            $conn,
            "SELECT id FROM yeu_cau_giam_gia
             WHERE don_hang_id = '$donHangHienTai' AND trang_thai = 'CHO_DUYET'
             ORDER BY id DESC LIMIT 1"
        );
        if ($kqCho && mysqli_num_rows($kqCho) > 0) {
            $choDuyetGiam = true;
            $thongBaoGiam = "Đang chờ quản lý duyệt giảm giá (CHO_DUYET).";
        } else {
            $kqDuyet = mysqli_query(
                $conn,
                "SELECT phan_tram_giam FROM yeu_cau_giam_gia
                 WHERE don_hang_id = '$donHangHienTai' AND trang_thai = 'DA_DUYET'
                 ORDER BY id DESC LIMIT 1"
            );
            if ($kqDuyet && mysqli_num_rows($kqDuyet) > 0) {
                $rowDuyet = mysqli_fetch_assoc($kqDuyet);
                $ptDaDuyet = (int)$rowDuyet['phan_tram_giam'];
                $thongBaoGiam = "Đã có duyệt " . $ptDaDuyet . "% (DA_DUYET) — nhập đúng " . $ptDaDuyet . "% để áp dụng.";
            }
        }
    }
?>

<div class="Right_voucher">
    <h3>Voucher và giảm giá</h3>
    <div class="Right_voucher1">
        <input type="number" id="input_pt_giam" min="1" max="100" step="1" placeholder="% giảm" oninput="tuApDungPhanTramDaDuyet()">
        <input type="text" id="input_ly_do_giam" placeholder="Lý do">
        <button type="button" onclick="giamTay()">Giảm tay</button>
    </div>
    <p>Giảm tay trên 10% cần quản lý duyệt.</p>
    <div class="Right_voucher_code">
        <input type="text" id="input_ma_voucher" placeholder="Mã giảm giá (VD: KHAI_TRUONG10, GIAM50K)">
        <button type="button" onclick="apDungVoucher()">Áp dụng</button>
    </div>
    <p class="Right_voucher_status" id="trang_thai_giam"><?php echo $thongBaoGiam; ?></p>

    <form method="POST" id="form_gui_duyet_giam">
        <input type="hidden" name="pt_giam_gui" id="pt_giam_gui" value="0">
        <input type="hidden" name="tien_giam_gui" id="tien_giam_gui" value="0">
        <input type="hidden" name="ly_do_gui" id="ly_do_gui" value="">
        <input type="hidden" name="gui_duyet_giam" value="1">
    </form>
</div>