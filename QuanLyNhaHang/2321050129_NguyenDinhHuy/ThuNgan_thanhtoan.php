<?php
    $loiThanhToan = "";

    if (isset($_POST['xac_nhan_thanh_toan']) && $banDangXem) {
        $phuongThucPost = isset($_POST['phuong_thuc_tt']) ? $_POST['phuong_thuc_tt'] : '';
        $tienKhachDuaPost = isset($_POST['tien_khach_dua']) && $_POST['tien_khach_dua'] !== ''
            ? (int)$_POST['tien_khach_dua']
            : 0;

        if ($phuongThucPost === 'TIEN_MAT' && $tienKhachDuaPost < $canThu) {
            $loiThanhToan = "Vui lòng nhập số tiền khách đưa ít nhất bằng " . number_format($canThu, 0, ',', '.') . " ₫.";
        } else {
            $banId = $banDangXem['ban_id'];
            $donHangId = $banDangXem['don_hang_id'];

            mysqli_query($conn, "UPDATE ban_an SET trang_thai = 'TRONG' WHERE id = '$banId'");

            if (!empty($donHangId)) {
                mysqli_query($conn, "UPDATE don_hang SET trang_thai = 'DA_THANH_TOAN', dong_luc = NOW() WHERE id = '$donHangId'");
                mysqli_query($conn, "UPDATE ban_cua_don SET roi_ban_luc = NOW() WHERE ban_id = '$banId' AND don_hang_id = '$donHangId' AND roi_ban_luc IS NULL");
            }

            echo "<script>window.location.href = 'index.php';</script>";
            exit;
        }
    }
?>

<div class="Right_pay">
    <h3>Thanh toán</h3>
    <form method="POST">
        <input type="hidden" name="phuong_thuc_tt" id="phuong_thuc_tt" value="">
        <div class="Right_pay_method">
            <button type="button" id="btn_tien_mat" onclick="chonPhuongThuc('TIEN_MAT')">Tiền mặt</button>
            <button type="button" id="btn_chuyen_khoan" onclick="chonPhuongThuc('CHUYEN_KHOAN')">Chuyển khoản</button>
            <a class="Right_pay_btn_return" href="index.php?ban_id=<?php echo (int)$banChonId; ?>&tra_mon=1">Trả món</a>
        </div>

        <div class="Right_pay_methodBank" id="box_ma_giao_dich">
            <label id="label_ma_giao_dich">Mã giao dịch / số tiền</label>
            <input type="text" placeholder="FT26120912345">
            <p>Thu ngân tự đối chiếu với ứng dụng ngân hàng rồi nhập mã.</p>
        </div>

        <div class="Right_pay_cashBox" id="box_tien_mat" style="display: none;">
            <p class="Right_pay_changeAlert" id="canh_bao_tien_thua" style="display: none;"></p>
            <label for="tien_khach_dua">Số tiền khách đưa *</label>
            <input type="number" name="tien_khach_dua" id="tien_khach_dua" min="0" step="1000" placeholder="Nhập số tiền khách đưa" oninput="tinhTienTraLai()">
            <label>Tiền trả lại</label>
            <input type="text" id="tien_tra_lai" value="0 ₫" readonly>
        </div>

        <?php if ($loiThanhToan !== ""): ?>
            <p class="Right_pay_changeAlert" style="color: #b91c1c; margin-bottom: 8px;"><?php echo $loiThanhToan; ?></p>
        <?php endif; ?>

        <button class="Right_pay_cofirm" id="btn_xac_nhan_thu" type="submit" name="xac_nhan_thanh_toan" onclick="return xacNhanThanhToan()" disabled>
            Xác nhận đã thu <?php echo number_format($canThu, 0, ',', '.') . " ₫"; ?>
        </button>
    </form>
</div>      