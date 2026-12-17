<?php
    $xacNhan = 0;
    if (isset($_POST['xac_nhan_tra_mon'])) {
        $xacNhan = 1;
    }

    if ($xacNhan == 1) {
        $lyDo = $_POST['ly_do_tra'];

        mysqli_data_seek($ketQuachi_tiet_don_hang, 0);
        while ($rowCt = mysqli_fetch_assoc($ketQuachi_tiet_don_hang)) {
            $ctId = $rowCt['id'];
            if ($rowCt['don_hang_id'] == $banDangXem['don_hang_id'] && $rowCt['co_the_tra'] == 1 && isset($_POST["sl_tra_" . $ctId])) {
                $slTra = $_POST["sl_tra_" . $ctId];
                $monAnId = $rowCt['mon_an_id'];
                $tenMon = $rowCt['ten_mon'];
                $donGia = $rowCt['don_gia'];
                $tienHoan = $slTra * $donGia;

                if ($slTra > 0) {
                    $slMoi = $rowCt['so_luong'] - $slTra;
                    mysqli_query($conn, "UPDATE chi_tiet_don_hang SET so_luong = '$slMoi' WHERE id = '$ctId'");
                    mysqli_query(
                        $conn,
                        "INSERT INTO lich_su_tra_mon (don_hang_id, ban_id, chi_tiet_don_hang_id, mon_an_id, ten_mon, so_luong_tra, don_gia, tien_hoan, ly_do, nguoi_thuc_hien)
                         VALUES ('" . $banDangXem['don_hang_id'] . "', '" . $banDangXem['ban_id'] . "', '$ctId', '$monAnId', '$tenMon', '$slTra', '$donGia', '$tienHoan', '$lyDo', '$userId')"
                    );
                }
            }
        }

        $moTraMon = false;
        echo "<script>window.location.href = 'index.php?ban_id=" . $banDangXem['ban_id'] . "';</script>";
        exit;
    }
?>

<?php if ($moTraMon) { ?>
<div class="TraMon_overlay">
    <div class="TraMon_box">
        <div class="TraMon_header">
            <h3>Trả món - Bàn <?php echo $banDangXem['ma_ban']; ?></h3>
            <a class="TraMon_close" href="index.php?ban_id=<?php echo $banDangXem['ban_id']; ?>">Đóng</a>
        </div>

        <form method="POST" action="index.php?ban_id=<?php echo $banDangXem['ban_id']; ?>&tra_mon=1">
            <div class="TraMon_list">
                <?php
                    mysqli_data_seek($ketQuachi_tiet_don_hang, 0);
                    while ($rowCt = mysqli_fetch_assoc($ketQuachi_tiet_don_hang)) {
                        if (
                            $rowCt['don_hang_id'] == $banDangXem['don_hang_id'] &&
                            $rowCt['trang_thai'] != 'DA_HUY' &&
                            $rowCt['so_luong'] > 0 &&
                            $rowCt['co_the_tra'] == 1
                        ) {
                            $ctId = $rowCt['id'];
                            $maxSl = $rowCt['so_luong'];
                            ?>
                                <div class="TraMon_row">
                                    <div class="TraMon_info">
                                        <p class="TraMon_name"><?php echo $rowCt['ten_mon']; ?></p>
                                        <p class="TraMon_meta">Đang có: <?php echo $maxSl; ?> - Đơn giá: <?php echo number_format($rowCt['don_gia'], 0, ',', '.') . " ₫"; ?></p>
                                    </div>
                                    <div class="TraMon_qty_control">
                                        <button type="button" onclick="doiSlTra(<?php echo $ctId; ?>, -1, <?php echo $maxSl; ?>)">-</button>
                                        <input id="sl_tra_<?php echo $ctId; ?>" type="number" name="sl_tra_<?php echo $ctId; ?>" value="0" min="0" max="<?php echo $maxSl; ?>">
                                        <button type="button" onclick="doiSlTra(<?php echo $ctId; ?>, 1, <?php echo $maxSl; ?>)">+</button>
                                    </div>
                                </div>
                            <?php
                        }
                    }
                ?>
            </div>

            <div class="TraMon_footer">
                <input type="text" name="ly_do_tra" placeholder="Lý do trả đồ">
                <div class="TraMon_actions">
                    <a class="TraMon_btn_cancel" href="index.php?ban_id=<?php echo $banDangXem['ban_id']; ?>">Hủy</a>
                    <button class="TraMon_btn_confirm" type="submit" name="xac_nhan_tra_mon">Xác nhận</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    function doiSlTra(id, delta, maxSl) {
        const input = document.getElementById("sl_tra_" + id);
        let val = parseInt(input.value) + delta;
        if (val < 0) val = 0;
        if (val > maxSl) val = maxSl;
        input.value = val;
    }
</script>
<?php } ?>