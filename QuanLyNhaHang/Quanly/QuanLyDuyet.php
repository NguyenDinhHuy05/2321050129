<?php
    $nguoiDuyetId = isset($userId) ? (int)$userId : (isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0);

    if (
        isset($_POST['xac_nhan_huy']) ||
        isset($_POST['tu_choi_huy']) ||
        isset($_POST['duyet_giam']) ||
        isset($_POST['tu_choi_giam'])
    ) {
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

        if (isset($_POST['xac_nhan_huy'])) {
            mysqli_query($conn, "UPDATE yeu_cau_huy_mon SET trang_thai = 'DA_DUYET', nguoi_duyet = '$nguoiDuyetId', duyet_luc = NOW() WHERE id = '$id'");
            mysqli_query($conn, "UPDATE chi_tiet_don_hang ctdh JOIN yeu_cau_huy_mon ychm ON ychm.chi_tiet_don_id = ctdh.id SET ctdh.trang_thai = 'DA_HUY' WHERE ychm.id = '$id'");
        } elseif (isset($_POST['tu_choi_huy'])) {
            mysqli_query($conn, "UPDATE yeu_cau_huy_mon SET trang_thai = 'TU_CHOI', nguoi_duyet = '$nguoiDuyetId', duyet_luc = NOW() WHERE id = '$id'");
        } elseif (isset($_POST['duyet_giam'])) {
            mysqli_query($conn, "UPDATE yeu_cau_giam_gia SET trang_thai = 'DA_DUYET' WHERE id = '$id'");
        } elseif (isset($_POST['tu_choi_giam'])) {
            mysqli_query($conn, "UPDATE yeu_cau_giam_gia SET trang_thai = 'TU_CHOI' WHERE id = '$id'");
        }

        echo "<script>window.location.href = 'index.php';</script>";
        exit;
    }

    $sqlHuy = "
        SELECT
            ychm.id,
            ychm.ly_do,
            ctdh.ten_mon,
            ctdh.so_luong,
            ctdh.trang_thai AS trang_thai_mon,
            ba.ma_ban,
            nd.ho_ten
        FROM yeu_cau_huy_mon ychm
        JOIN chi_tiet_don_hang ctdh ON ctdh.id = ychm.chi_tiet_don_id
        JOIN nguoi_dung nd ON nd.id = ychm.nguoi_yeu_cau
        LEFT JOIN ban_cua_don bcd ON bcd.id = (
            SELECT b2.id
            FROM ban_cua_don b2
            WHERE b2.don_hang_id = ctdh.don_hang_id
            ORDER BY b2.id DESC
            LIMIT 1
        )
        LEFT JOIN ban_an ba ON ba.id = bcd.ban_id
        WHERE ychm.trang_thai = 'CHO_DUYET'
        ORDER BY ychm.id ASC
    ";
    $ketQuaHuy = mysqli_query($conn, $sqlHuy);
    $soHuy = $ketQuaHuy ? mysqli_num_rows($ketQuaHuy) : 0;

    $sqlGiam = "
        SELECT
            ycg.id,
            ycg.ban_id,
            ycg.don_hang_id,
            ycg.phan_tram_giam,
            ycg.ly_do,
            ba.ma_ban,
            ba.phu_thu,
            hd.tien_mon AS hd_tien_mon,
            hd.phu_thu_vip AS hd_phu_thu_vip
        FROM yeu_cau_giam_gia ycg
        LEFT JOIN ban_an ba ON ba.id = ycg.ban_id
        LEFT JOIN hoa_don hd ON hd.don_hang_id = ycg.don_hang_id
        WHERE ycg.trang_thai = 'CHO_DUYET'
        ORDER BY ycg.id ASC
    ";
    $ketQuaGiam = mysqli_query($conn, $sqlGiam);
    $soGiam = $ketQuaGiam ? mysqli_num_rows($ketQuaGiam) : 0;
?>

<div class="QuanLyDuyet_wrap">
    <div class="QuanLyDuyet_tabbar">
        <span class="QuanLyDuyet_tab QuanLyDuyet_tab_active">Duyệt</span>
    </div>

    <div class="QuanLyDuyet_header">
        <h2>Duyệt</h2>
        <p>Hủy món chỉ có hiệu lực khi quản lý xác nhận. Món đã vào bếp thì yêu cầu hủy tự bị từ chối.</p>
    </div>

    <div class="scroll">
        <div class="QuanLyDuyet_card">
            <h3>Yêu cầu hủy món (<?php echo $soHuy; ?>)</h3>

            <table class="QuanLyDuyet_table">
                <tr>
                    <th>BÀN</th>
                    <th>MÓN</th>
                    <th>LÝ DO</th>
                    <th>NGƯỜI GỬI</th>
                    <th>TRẠNG THÁI MÓN</th>
                    <th></th>
                </tr>
                <?php
                    while ($row = mysqli_fetch_assoc($ketQuaHuy)) {
                        ?>
                        <tr>
                            <td><?php echo !empty($row['ma_ban']) ? "Bàn " . $row['ma_ban'] : "—"; ?></td>
                            <td><?php echo $row['ten_mon'] . " × " . $row['so_luong']; ?></td>
                            <td><?php echo $row['ly_do']; ?></td>
                            <td><?php echo $row['ho_ten']; ?></td>
                            <td>
                                <span class="QuanLyDuyet_badge">
                                    <?php echo ($row['trang_thai_mon'] == 'MOI') ? "Mới" : $row['trang_thai_mon']; ?>
                                </span>
                            </td>
                            <td>
                                <form method="POST">
                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                    <button type="submit" name="xac_nhan_huy" class="QuanLyDuyet_btn_accept">Xác nhận</button>
                                    <button type="submit" name="tu_choi_huy" class="QuanLyDuyet_btn_reject">Từ chối</button>
                                </form>
                            </td>
                        </tr>
                        <?php
                    }
                ?>
            </table>
        </div>

        <div class="QuanLyDuyet_card">
            <h3>Giảm giá vượt ngưỡng (<?php echo $soGiam; ?>)</h3>

            <table class="QuanLyDuyet_table">
                <tr>
                    <th>BÀN</th>
                    <th>ĐƠN</th>
                    <th>MỨC GIẢM</th>
                    <th>LÝ DO</th>
                    <th>TIỀN MÓN</th>
                    <th></th>
                </tr>
                <?php
                    while ($row = mysqli_fetch_assoc($ketQuaGiam)) {
                        ?>
                        <tr>
                            <td><?php echo !empty($row['ma_ban']) ? "Bàn " . $row['ma_ban'] : "—"; ?></td>
                            <td><?php echo !empty($row['don_hang_id']) ? "DH-" . str_pad($row['don_hang_id'], 4, '0', STR_PAD_LEFT) : "—"; ?></td>
                            <td><?php echo $row['phan_tram_giam']; ?>%</td>
                            <td><?php echo $row['ly_do'] != "" ? $row['ly_do'] : "—"; ?></td>
                            <td>
                                <?php
                                    $tongTienMon = 0;
                                    $phuThu = ($row['phu_thu'] !== null) ? (int)$row['phu_thu'] : 0;

                                    if ($row['hd_tien_mon'] !== null) {
                                        $tongTienMon = (int)$row['hd_tien_mon'];
                                        if ($row['hd_phu_thu_vip'] !== null) {
                                            $phuThu = (int)$row['hd_phu_thu_vip'];
                                        }
                                    } else {
                                        $donId = (int)$row['don_hang_id'];
                                        $qMon = mysqli_query($conn, "SELECT don_gia, so_luong, trang_thai FROM chi_tiet_don_hang WHERE don_hang_id = '$donId'");
                                        while ($mon = mysqli_fetch_assoc($qMon)) {
                                            if ($mon['trang_thai'] != 'DA_HUY') {
                                                $tongTienMon = $tongTienMon + ((int)$mon['don_gia'] * (int)$mon['so_luong']);
                                            }
                                        }
                                    }

                                    $tongTienGiam = $tongTienMon + $phuThu;
                                    echo number_format($tongTienGiam, 0, ',', '.') . " ₫";
                                ?>
                            </td>
                            <td>
                                <form method="POST">
                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                    <button type="submit" name="duyet_giam" class="QuanLyDuyet_btn_accept">Duyệt</button>
                                    <button type="submit" name="tu_choi_giam" class="QuanLyDuyet_btn_reject">Từ chối</button>
                                </form>
                            </td>
                        </tr>
                        <?php
                    }
                ?>
            </table>
        </div>
    </div>
</div>