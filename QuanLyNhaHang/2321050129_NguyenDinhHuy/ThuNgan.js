var soTienThanhToan = parseInt(document.getElementById("so_tien_hoa_don").innerText.replace(/[^0-9]/g, ""), 10) || 0;
var tienGocHoaDon = soTienThanhToan;
var btnXacNhan = document.getElementById("btn_xac_nhan_thu");

btnXacNhan.innerText = "Xác nhận đã thu " + soTienThanhToan.toLocaleString("vi-VN") + " ₫";

function capNhatNutThanhToan() {
    var dangTienMat = document.getElementById("btn_tien_mat").classList.contains("Right_pay_method_active");
    var dangChuyenKhoan = document.getElementById("btn_chuyen_khoan").classList.contains("Right_pay_method_active");
    var daChon = dangTienMat || dangChuyenKhoan;

    if (!daChon || dangChoDuyet) {
        btnXacNhan.disabled = true;
        return;
    }

    if (dangTienMat) {
        var rawKhachDua = document.getElementById("tien_khach_dua").value.trim();
        var khachDua = parseInt(rawKhachDua, 10);
        btnXacNhan.disabled = (rawKhachDua === "" || isNaN(khachDua) || khachDua < soTienThanhToan);
        return;
    }

    btnXacNhan.disabled = false;
}

function chonPhuongThuc(loai) {
    var inputKhachDua = document.getElementById("tien_khach_dua");
    var inputPhuongThuc = document.getElementById("phuong_thuc_tt");

    document.getElementById("btn_tien_mat").classList.remove("Right_pay_method_active");
    document.getElementById("btn_chuyen_khoan").classList.remove("Right_pay_method_active");

    if (loai === "CHUYEN_KHOAN") {
        inputPhuongThuc.value = "CHUYEN_KHOAN";
        inputKhachDua.required = false;
        document.getElementById("btn_chuyen_khoan").classList.add("Right_pay_method_active");
        document.getElementById("label_ma_giao_dich").innerText = "Mã giao dịch";
        document.getElementById("box_ma_giao_dich").style.display = "flex";
        document.getElementById("box_tien_mat").style.display = "none";
    } else {
        inputPhuongThuc.value = "TIEN_MAT";
        inputKhachDua.required = true;
        document.getElementById("btn_tien_mat").classList.add("Right_pay_method_active");
        document.getElementById("box_ma_giao_dich").style.display = "none";
        document.getElementById("box_tien_mat").style.display = "flex";
        tinhTienTraLai();
        inputKhachDua.focus();
    }

    capNhatNutThanhToan();
}

function tinhTienTraLai() {
    var inputKhachDua = document.getElementById("tien_khach_dua");
    var rawKhachDua = inputKhachDua.value.trim();
    var khachDua = parseInt(rawKhachDua, 10) || 0;
    var tienThua = khachDua - soTienThanhToan;
    var canhBao = document.getElementById("canh_bao_tien_thua");

    if (rawKhachDua === "") {
        canhBao.style.display = "block";
        canhBao.style.color = "#b91c1c";
        canhBao.innerText = "Bắt buộc nhập số tiền khách đưa.";
        document.getElementById("tien_tra_lai").value = "0 ₫";
    } else if (khachDua < soTienThanhToan) {
        var conThieu = soTienThanhToan - khachDua;
        canhBao.style.display = "block";
        canhBao.style.color = "#b91c1c";
        canhBao.innerText = "Khách đưa còn thiếu " + conThieu.toLocaleString("vi-VN") + " ₫.";
        document.getElementById("tien_tra_lai").value = "0 ₫";
    } else if (tienThua > 0) {
        canhBao.style.display = "block";
        canhBao.style.color = "#15803d";
        canhBao.innerText = "Trả lại khách " + tienThua.toLocaleString("vi-VN") + " ₫";
        document.getElementById("tien_tra_lai").value = tienThua.toLocaleString("vi-VN") + " ₫";
    } else {
        canhBao.style.display = "none";
        document.getElementById("tien_tra_lai").value = "0 ₫";
    }

    capNhatNutThanhToan();
}

function apDungMucGiam(pt) {
    var tienGiam = Math.round(tienGocHoaDon * pt / 100);
    soTienThanhToan = Math.max(0, tienGocHoaDon - tienGiam);
    btnXacNhan.innerText = "Xác nhận đã thu " + soTienThanhToan.toLocaleString("vi-VN") + " ₫";
    document.getElementById("trang_thai_giam").innerText = "Đã áp dụng giảm " + pt + "% (-" + tienGiam.toLocaleString("vi-VN") + " ₫).";
    tinhTienTraLai();
    capNhatNutThanhToan();
}

function tuApDungPhanTramDaDuyet() {
    var pt = parseInt(document.getElementById("input_pt_giam").value, 10);
    if (!dangChoDuyet && ptDaDuyet > 0 && pt === ptDaDuyet) {
        apDungMucGiam(ptDaDuyet);
    }
}

function giamTay() {
    var pt = parseInt(document.getElementById("input_pt_giam").value, 10) || 0;
    var lyDo = document.getElementById("input_ly_do_giam").value.trim();
    var tb = document.getElementById("trang_thai_giam");

    if (pt <= 0 || pt > 100) {
        tb.innerText = "Nhập % giảm nguyên hợp lệ (1 - 100).";
        return;
    }

    var daDuocDuyetMucNay = (ptDaDuyet > 0 && pt === ptDaDuyet);

    if (pt > 10 && !daDuocDuyetMucNay) {
        document.getElementById("pt_giam_gui").value = pt;
        document.getElementById("tien_giam_gui").value = Math.round(tienGocHoaDon * pt / 100);
        document.getElementById("ly_do_gui").value = lyDo;
        dangChoDuyet = true;
        capNhatNutThanhToan();
        document.getElementById("form_gui_duyet_giam").submit();
        return;
    }

    dangChoDuyet = false;
    apDungMucGiam(daDuocDuyetMucNay ? ptDaDuyet : pt);
}

function apDungVoucher() {
    var ma = document.getElementById("input_ma_voucher").value.trim().toUpperCase();
    var tb = document.getElementById("trang_thai_giam");
    var tienGiam = 0;

    if (ma === "KHAI_TRUONG10" && tienGocHoaDon >= 300000) {
        tienGiam = Math.min(Math.round(tienGocHoaDon * 0.1), 100000);
    } else if (ma === "GIAM50K" && tienGocHoaDon >= 400000) {
        tienGiam = 50000;
    } else {
        tb.innerText = "Mã giảm giá không hợp lệ hoặc chưa đủ đơn tối thiểu.";
        return;
    }

    dangChoDuyet = false;
    soTienThanhToan = Math.max(0, tienGocHoaDon - tienGiam);
    btnXacNhan.innerText = "Xác nhận đã thu " + soTienThanhToan.toLocaleString("vi-VN") + " ₫";
    tb.innerText = "Đã áp dụng mã " + ma + " (-" + tienGiam.toLocaleString("vi-VN") + " ₫).";
    tinhTienTraLai();
    capNhatNutThanhToan();
}

function xacNhanThanhToan() {
    var dangTienMat = document.getElementById("btn_tien_mat").classList.contains("Right_pay_method_active");
    var inputKhachDua = document.getElementById("tien_khach_dua");
    var rawKhachDua = inputKhachDua.value.trim();
    var khachDua = parseInt(rawKhachDua, 10) || 0;

    if (dangTienMat) {
        if (rawKhachDua === "" || khachDua < soTienThanhToan) {
            alert("Vui lòng nhập số tiền khách đưa ít nhất bằng " + soTienThanhToan.toLocaleString("vi-VN") + " ₫.");
            inputKhachDua.focus();
            return false;
        }

        var tienThua = khachDua - soTienThanhToan;
        return confirm(
            "Khách đưa dư " + tienThua.toLocaleString("vi-VN") + " ₫.\n" +
            "Đã trả lại tiền thừa cho khách chưa?\n" +
            "(OK: Rồi - Hủy: Chưa)"
        );
    }

    return confirm("Xác nhận đã thu " + soTienThanhToan.toLocaleString("vi-VN") + " ₫?");
}