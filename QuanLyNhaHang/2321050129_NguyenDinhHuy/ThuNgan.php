<?php
    $sqlBanDangMo = "
        SELECT
            ba.id AS ban_id,
            ba.ma_ban,
            ba.khu_vuc,
            ba.phu_thu,
            ba.trang_thai AS trang_thai_ban,
            bcd.don_hang_id,
            dh.so_khach
        FROM ban_an ba
        JOIN ban_cua_don bcd
            ON bcd.ban_id = ba.id
            AND bcd.roi_ban_luc IS NULL
        JOIN don_hang dh
            ON dh.id = bcd.don_hang_id
            AND dh.trang_thai IN ('DANG_MO', 'CHO_THANH_TOAN')
        WHERE ba.trang_thai IN ('DANG_PHUC_VU', 'CHO_THANH_TOAN')
          AND EXISTS (
              SELECT 1
              FROM chi_tiet_don_hang ctdh_co
              WHERE ctdh_co.don_hang_id = bcd.don_hang_id
          )
          AND NOT EXISTS (
              SELECT 1
              FROM chi_tiet_don_hang ctdh_khac
              WHERE ctdh_khac.don_hang_id = bcd.don_hang_id
                AND ctdh_khac.trang_thai NOT IN ('DA_PHUC_VU', 'DA_HUY')
          )
        ORDER BY ba.id ASC
    ";

    $sqlchi_tiet_don_hang = "
        SELECT
            ctdh.id,
            ctdh.don_hang_id,
            ctdh.mon_an_id,
            ctdh.ten_mon,
            ctdh.don_gia,
            ctdh.so_luong,
            ctdh.trang_thai,
            ma.co_the_tra
        FROM chi_tiet_don_hang ctdh
        LEFT JOIN mon_an ma ON ma.id = ctdh.mon_an_id
    ";

    $ketQuaBanDangMo = mysqli_query($conn, $sqlBanDangMo);
    $ketQuachi_tiet_don_hang = mysqli_query($conn, $sqlchi_tiet_don_hang);

    $banChonId = isset($_GET['ban_id']) ? (int)$_GET['ban_id'] : 0;
    if ($banChonId <= 0 && $ketQuaBanDangMo && mysqli_num_rows($ketQuaBanDangMo) > 0) {
        mysqli_data_seek($ketQuaBanDangMo, 0);
        $firstBan = mysqli_fetch_assoc($ketQuaBanDangMo);
        $banChonId = (int)$firstBan['ban_id'];
    }
?>
<div class="ThuNgan_left">
    <div class="ThuNgan_nav">
        <h4>Thu tiền</h4>
    </div>
    <div class="ThuNgan_main">
        <div class="main_header">
            <h3>Thu Tiền</h3>
            <p>Chọn bàn chờ thanh toán, kiểm tra hóa đơn, áp voucher nếu có, rồi xác nhận đã thu . </p>
        </div>
        <div class="main_listCheckout">
            <p class="main_listCheckout_title">Bàn chờ thanh toán</p>
            <?php
                if ($ketQuaBanDangMo) {
                    mysqli_data_seek($ketQuaBanDangMo, 0);
                    while ($rowBan = mysqli_fetch_assoc($ketQuaBanDangMo)) {
                        if ($rowBan['trang_thai_ban'] == 'DANG_PHUC_VU' || $rowBan['trang_thai_ban'] == 'CHO_THANH_TOAN') {
                            $activeClass = ((int)$rowBan['ban_id'] === $banChonId) ? ' active' : '';
                            ?>
                                <a href="index.php?ban_id=<?php echo (int)$rowBan['ban_id']; ?>">
                                    <div class="main_listCheckout_item<?php echo $activeClass; ?>">
                                        <p class="main_table_name"><?php echo "Bàn " . $rowBan['ma_ban']; ?></p>
                                        <div class="display-flex">
                                            <p class="main_table_info"><?php
                                                echo !empty($rowBan['don_hang_id']) ? "id " . $rowBan['don_hang_id'] : "Chưa có đơn";
                                            ?></p>
                                            <p class="main_table_info">-</p>
                                            <p class="main_table_info"><?php
                                                $soKhach = !empty($rowBan['so_khach']) ? $rowBan['so_khach'] : 0;
                                                echo $soKhach . " Khách ";
                                            ?></p>
                                        </div>
                                        <div class="main_table_bill">
                                            <p><?php
                                                $tong_tien_mon = 0;
                                                if (!empty($rowBan['don_hang_id']) && $ketQuachi_tiet_don_hang) {
                                                    mysqli_data_seek($ketQuachi_tiet_don_hang, 0);
                                                    while ($rowchi_tiet_don_hang = mysqli_fetch_assoc($ketQuachi_tiet_don_hang)) {
                                                        if ($rowchi_tiet_don_hang['don_hang_id'] == $rowBan['don_hang_id'] && $rowchi_tiet_don_hang['trang_thai'] != 'DA_HUY') {
                                                            $tong_tien_mon += $rowchi_tiet_don_hang['don_gia'] * $rowchi_tiet_don_hang['so_luong'];
                                                        }
                                                    }
                                                }
                                                if ($rowBan['khu_vuc'] == 'VIP') {
                                                    $tong_tien_mon += $rowBan['phu_thu'];
                                                }

                                                echo $tong_tien_mon . " VND";
                                            ?></p>
                                        </div>
                                    </div>
                                </a>
                            <?php
                        }
                    }
                }
            ?>
        </div>
    </div>
</div>

<div class="ThuNgan_right">
    <?php
        $banDangXem = null;
        if ($ketQuaBanDangMo) {
            mysqli_data_seek($ketQuaBanDangMo, 0);
            while ($rowBan = mysqli_fetch_assoc($ketQuaBanDangMo)) {
                if ((int)$rowBan['ban_id'] === $banChonId) {
                    $banDangXem = $rowBan;
                    break;
                }
            }
        }

        $donHangHienTai = ($banDangXem && !empty($banDangXem['don_hang_id'])) ? (int)$banDangXem['don_hang_id'] : 0;

        $tienMon = 0;
        $phuThuVip = ($banDangXem && $banDangXem['khu_vuc'] == 'VIP') ? (float)$banDangXem['phu_thu'] : 0;
        if ($banDangXem && !empty($banDangXem['don_hang_id']) && $ketQuachi_tiet_don_hang) {
            mysqli_data_seek($ketQuachi_tiet_don_hang, 0);
            while ($rowCtTmp = mysqli_fetch_assoc($ketQuachi_tiet_don_hang)) {
                if ($rowCtTmp['don_hang_id'] == $banDangXem['don_hang_id'] && $rowCtTmp['trang_thai'] != 'DA_HUY') {
                    $tienMon += $rowCtTmp['don_gia'] * $rowCtTmp['so_luong'];
                }
            }
        }
        $canThu = $tienMon + $phuThuVip;

        $moTraMon = (isset($_GET['tra_mon']) && $_GET['tra_mon'] == '1');
        if ($moTraMon) {
            include __DIR__ . '/tramon.php';
        }
    ?>

    <div class="Right_bill">
        <div class="Right_bill_header">
            <h3><?php echo $banDangXem ? ("Hóa đơn bàn " . $banDangXem['ma_ban']) : "Hóa đơn"; ?></h3>
            <p><?php echo ($banDangXem && !empty($banDangXem['don_hang_id'])) ? ("DH-" . str_pad((string)$banDangXem['don_hang_id'], 4, '0', STR_PAD_LEFT)) : "Chưa có đơn"; ?></p>
        </div>
        <div class="Right_bill_list">
            <?php
                $coMon = false;
                if ($banDangXem && !empty($banDangXem['don_hang_id']) && $ketQuachi_tiet_don_hang) {
                    mysqli_data_seek($ketQuachi_tiet_don_hang, 0);
                    while ($rowCt = mysqli_fetch_assoc($ketQuachi_tiet_don_hang)) {
                        if ($rowCt['don_hang_id'] == $banDangXem['don_hang_id'] && $rowCt['trang_thai'] != 'DA_HUY') {
                            $coMon = true;
                            $thanhTienMon = $rowCt['don_gia'] * $rowCt['so_luong'];
                            ?>
                                <div class="Right_bill_items">
                                    <p><?php echo $rowCt['ten_mon'] . " × " . $rowCt['so_luong']; ?></p>
                                    <p><?php echo number_format($thanhTienMon, 0, ',', '.') . " ₫"; ?></p>
                                </div>
                            <?php
                        }
                    }
                }
                if (!$coMon) {
                    ?>
                        <div class="Right_bill_items">
                            <p>Chưa có món</p>
                            <p>0 ₫</p>
                        </div>
                    <?php
                }
            ?>
        </div>
        <div class="Right_bill_pay">
            <div class="Right_bill_temptotal">
                <p>Tiền món</p>
                <p><?php echo number_format($tienMon, 0, ',', '.') . " ₫"; ?></p>
            </div>
            <div class="Right_bill_surcharge">
                <p>Phụ thu VIP (<?php echo ($banDangXem && $banDangXem['khu_vuc'] == 'VIP') ? "1 bàn" : "0 bàn"; ?>)</p>
                <p><?php echo number_format($phuThuVip, 0, ',', '.') . " ₫"; ?></p>
            </div>
        </div>
        <div class="Right_bill_total">
            <b>Cần thu</b>
            <b id="so_tien_hoa_don"><?php echo number_format($canThu, 0, ',', '.') . " ₫"; ?></b>
        </div>
    </div>

    <?php include __DIR__ . '/ThuNgan_giamgia.php'; ?>
    <?php include __DIR__ . '/ThuNgan_thanhtoan.php'; ?>
</div>

<script>
    var dangChoDuyet = <?php echo $choDuyetGiam ? "true" : "false"; ?>;
    var ptDaDuyet = <?php echo (int)$ptDaDuyet; ?>;
</script>
<script src="2321050129_NguyenDinhHuy/ThuNgan.js"></script>