-- =============================================================================
-- CƠ SỞ DỮ LIỆU: HỆ THỐNG QUẢN LÝ NHÀ HÀNG (TIẾNG VIỆT KHÔNG DẤU)
-- Hệ quản trị CSDL: MySQL 8.0+ | Engine: InnoDB | Bảng mã: utf8mb4_unicode_ci
-- =============================================================================

DROP DATABASE IF EXISTS QLNhaHang;
CREATE DATABASE QLNhaHang
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE QLNhaHang;

-- -----------------------------------------------------------------------------
-- 1. NHÓM NGƯỜI DÙNG & PHÂN QUYỀN
-- -----------------------------------------------------------------------------

CREATE TABLE vai_tro (
  id TINYINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  ma_vai_tro ENUM('QUAN_LY', 'PHUC_VU', 'THU_NGAN', 'BEP') NOT NULL UNIQUE,
  ten_vai_tro VARCHAR(50) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE nguoi_dung (
  id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  ten_dang_nhap VARCHAR(50) NOT NULL UNIQUE,
  mat_khau VARCHAR(255) NOT NULL,
  ho_ten VARCHAR(100) NOT NULL,
  so_dien_thoai VARCHAR(20),
  vai_tro_id TINYINT UNSIGNED NOT NULL,
  dang_hoat_dong TINYINT(1) NOT NULL DEFAULT 1,
  tao_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_nguoi_dung_vai_tro FOREIGN KEY (vai_tro_id) REFERENCES vai_tro(id)
) ENGINE=InnoDB;

-- -----------------------------------------------------------------------------
-- 2. NHÓM BÀN & ĐẶT BÀN TRƯỚC
-- -----------------------------------------------------------------------------

CREATE TABLE ban_an (
  id TINYINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  ma_ban VARCHAR(10) NOT NULL UNIQUE, -- V1..V5 (VIP), T1..T15 (Thường)
  khu_vuc ENUM('VIP', 'THUONG') NOT NULL,
  phu_thu DECIMAL(12,0) NOT NULL DEFAULT 0, -- Phụ thu theo bàn (VIP: 200.000, Thường: 0)
  so_ghe TINYINT UNSIGNED NOT NULL,
  trang_thai ENUM('TRONG', 'DA_DAT', 'DANG_PHUC_VU', 'CHO_THANH_TOAN') NOT NULL DEFAULT 'TRONG'
) ENGINE=InnoDB;

CREATE TABLE dat_ban (
  id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  ban_id TINYINT UNSIGNED NOT NULL,
  ten_khach VARCHAR(100) NOT NULL,
  so_dien_thoai VARCHAR(20) NOT NULL,
  so_nguoi TINYINT UNSIGNED NOT NULL,
  gio_den DATETIME NOT NULL,
  ghi_chu VARCHAR(255),
  trang_thai ENUM('DA_DAT', 'DA_DEN', 'DA_HUY', 'KHONG_DEN') NOT NULL DEFAULT 'DA_DAT',
  nguoi_tao INT UNSIGNED NOT NULL,
  tao_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_dat_ban_ban FOREIGN KEY (ban_id) REFERENCES ban_an(id),
  CONSTRAINT fk_dat_ban_nguoi_tao FOREIGN KEY (nguoi_tao) REFERENCES nguoi_dung(id),
  INDEX idx_dat_ban_thoi_gian (ban_id, gio_den)
) ENGINE=InnoDB;

-- -----------------------------------------------------------------------------
-- 3. NHÓM THỰC ĐƠN & SUẤT BÁN TRONG NGÀY
-- -----------------------------------------------------------------------------

CREATE TABLE danh_muc_mon (
  id SMALLINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  ten_danh_muc VARCHAR(80) NOT NULL UNIQUE,
  thu_tu_hien_thi SMALLINT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE mon_an (
  id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  danh_muc_id SMALLINT UNSIGNED NOT NULL,
  ten_mon VARCHAR(120) NOT NULL,
  don_gia DECIMAL(12,0) NOT NULL,
  dang_ban TINYINT(1) NOT NULL DEFAULT 1,
  CONSTRAINT fk_mon_an_danh_muc FOREIGN KEY (danh_muc_id) REFERENCES danh_muc_mon(id)
) ENGINE=InnoDB;

CREATE TABLE suat_ban_ngay (
  id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  ngay_kinh_doanh DATE NOT NULL,
  mon_an_id INT UNSIGNED NOT NULL,
  tong_suat INT UNSIGNED NOT NULL,
  da_ban INT UNSIGNED NOT NULL DEFAULT 0,
  UNIQUE KEY uq_suat_ngay_mon (ngay_kinh_doanh, mon_an_id),
  CONSTRAINT chk_da_ban_hop_le CHECK (da_ban <= tong_suat),
  CONSTRAINT fk_suat_ban_mon FOREIGN KEY (mon_an_id) REFERENCES mon_an(id)
) ENGINE=InnoDB;

CREATE TABLE dieu_chinh_suat (
  id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  suat_ban_ngay_id INT UNSIGNED NOT NULL,
  so_luong_thay_doi INT NOT NULL, -- (+) thêm suất, (-) giảm suất
  ly_do VARCHAR(255),
  nguoi_thuc_hien INT UNSIGNED NOT NULL,
  thuc_hien_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_dieu_chinh_suat FOREIGN KEY (suat_ban_ngay_id) REFERENCES suat_ban_ngay(id),
  CONSTRAINT fk_dieu_chinh_nguoi_dung FOREIGN KEY (nguoi_thuc_hien) REFERENCES nguoi_dung(id)
) ENGINE=InnoDB;

-- -----------------------------------------------------------------------------
-- 4. NHÓM ĐƠN HÀNG (ORDER), CHUYỂN/GỘP BÀN & HỦY MÓN
-- -----------------------------------------------------------------------------

CREATE TABLE don_hang (
  id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  ngay_kinh_doanh DATE NOT NULL,
  so_khach TINYINT UNSIGNED,
  trang_thai ENUM('DANG_MO', 'CHO_THANH_TOAN', 'DA_THANH_TOAN', 'DA_HUY') NOT NULL DEFAULT 'DANG_MO',
  nguoi_mo INT UNSIGNED NOT NULL,
  mo_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  dong_luc DATETIME,
  dat_ban_id INT UNSIGNED,
  CONSTRAINT fk_don_hang_nguoi_mo FOREIGN KEY (nguoi_mo) REFERENCES nguoi_dung(id),
  CONSTRAINT fk_don_hang_dat_ban FOREIGN KEY (dat_ban_id) REFERENCES dat_ban(id),
  INDEX idx_don_hang_ngay_tt (ngay_kinh_doanh, trang_thai)
) ENGINE=InnoDB;

CREATE TABLE ban_cua_don (
  id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  don_hang_id INT UNSIGNED NOT NULL,
  ban_id TINYINT UNSIGNED NOT NULL,
  vao_ban_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  roi_ban_luc DATETIME,
  khoa_dang_hoat_dong TINYINT GENERATED ALWAYS AS (IF(roi_ban_luc IS NULL, 1, NULL)) STORED,
  UNIQUE KEY uq_mot_don_mo_moi_ban (ban_id, khoa_dang_hoat_dong),
  CONSTRAINT fk_ban_cua_don_don FOREIGN KEY (don_hang_id) REFERENCES don_hang(id),
  CONSTRAINT fk_ban_cua_don_ban FOREIGN KEY (ban_id) REFERENCES ban_an(id)
) ENGINE=InnoDB;

CREATE TABLE lich_su_chuyen_ban (
  id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  don_hang_id INT UNSIGNED NOT NULL,
  tu_ban_id TINYINT UNSIGNED NOT NULL,
  den_ban_id TINYINT UNSIGNED NOT NULL,
  nguoi_thuc_hien INT UNSIGNED NOT NULL,
  thuc_hien_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_chuyen_ban_don FOREIGN KEY (don_hang_id) REFERENCES don_hang(id),
  CONSTRAINT fk_chuyen_ban_tu FOREIGN KEY (tu_ban_id) REFERENCES ban_an(id),
  CONSTRAINT fk_chuyen_ban_den FOREIGN KEY (den_ban_id) REFERENCES ban_an(id),
  CONSTRAINT fk_chuyen_ban_nguoi_dung FOREIGN KEY (nguoi_thuc_hien) REFERENCES nguoi_dung(id)
) ENGINE=InnoDB;

CREATE TABLE chi_tiet_don_hang (
  id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  don_hang_id INT UNSIGNED NOT NULL,
  mon_an_id INT UNSIGNED NOT NULL,
  ten_mon VARCHAR(120) NOT NULL,   -- lưu tên tại thời điểm gọi
  don_gia DECIMAL(12,0) NOT NULL,  -- lưu giá tại thời điểm gọi
  so_luong SMALLINT UNSIGNED NOT NULL,
  ghi_chu VARCHAR(255),
  trang_thai ENUM('MOI', 'DANG_LAM', 'DA_XONG', 'DA_PHUC_VU', 'DA_HUY') NOT NULL DEFAULT 'MOI',
  nguoi_goi INT UNSIGNED NOT NULL,
  goi_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  bat_dau_lam_luc DATETIME,
  xong_luc DATETIME,
  phuc_vu_luc DATETIME,
  CONSTRAINT fk_ctdh_don_hang FOREIGN KEY (don_hang_id) REFERENCES don_hang(id),
  CONSTRAINT fk_ctdh_mon_an FOREIGN KEY (mon_an_id) REFERENCES mon_an(id),
  CONSTRAINT fk_ctdh_nguoi_goi FOREIGN KEY (nguoi_goi) REFERENCES nguoi_dung(id),
  INDEX idx_ctdh_bep (trang_thai, goi_luc)
) ENGINE=InnoDB;

CREATE TABLE yeu_cau_huy_mon (
  id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  chi_tiet_don_id INT UNSIGNED NOT NULL,
  nguoi_yeu_cau INT UNSIGNED NOT NULL,
  ly_do VARCHAR(255) NOT NULL,
  trang_thai ENUM('CHO_DUYET', 'DA_DUYET', 'TU_CHOI', 'TU_DONG_TU_CHOI') NOT NULL DEFAULT 'CHO_DUYET',
  nguoi_duyet INT UNSIGNED,
  duyet_luc DATETIME,
  tao_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_huy_mon_ctdh FOREIGN KEY (chi_tiet_don_id) REFERENCES chi_tiet_don_hang(id),
  CONSTRAINT fk_huy_mon_nguoi_yc FOREIGN KEY (nguoi_yeu_cau) REFERENCES nguoi_dung(id),
  CONSTRAINT fk_huy_mon_nguoi_duyet FOREIGN KEY (nguoi_duyet) REFERENCES nguoi_dung(id),
  INDEX idx_huy_mon_cho_duyet (trang_thai, tao_luc)
) ENGINE=InnoDB;

-- -----------------------------------------------------------------------------
-- 5. NHÓM VOUCHER, HÓA ĐƠN, THANH TOÁN & NHẬT KÝ HỆ THỐNG
-- -----------------------------------------------------------------------------

CREATE TABLE ma_giam_gia (
  id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  ma_code VARCHAR(30) NOT NULL UNIQUE,
  loai_giam ENUM('PHAN_TRAM', 'SO_TIEN') NOT NULL,
  gia_tri DECIMAL(12,2) NOT NULL,
  giam_toi_da DECIMAL(12,0),
  don_toi_thieu DECIMAL(12,0) NOT NULL DEFAULT 0,
  tu_ngay DATE NOT NULL,
  den_ngay DATE NOT NULL,
  gioi_han_luot INT UNSIGNED,
  da_su_dung INT UNSIGNED NOT NULL DEFAULT 0,
  dang_hoat_dong TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE hoa_don (
  id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  don_hang_id INT UNSIGNED NOT NULL UNIQUE,
  tien_mon DECIMAL(12,0) NOT NULL,
  phu_thu_vip DECIMAL(12,0) NOT NULL DEFAULT 0,
  ma_giam_gia_id INT UNSIGNED,
  tien_giam DECIMAL(12,0) NOT NULL DEFAULT 0,
  ly_do_giam VARCHAR(255),
  nguoi_duyet_giam INT UNSIGNED, -- bắt buộc khi giảm vượt ngưỡng
  tong_thanh_toan DECIMAL(12,0) NOT NULL,
  trang_thai ENUM('CHUA_THANH_TOAN', 'DA_THANH_TOAN', 'DA_HUY') NOT NULL DEFAULT 'CHUA_THANH_TOAN',
  nguoi_tao INT UNSIGNED NOT NULL, -- thu ngân
  tao_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_hoa_don_don_hang FOREIGN KEY (don_hang_id) REFERENCES don_hang(id),
  CONSTRAINT fk_hoa_don_voucher FOREIGN KEY (ma_giam_gia_id) REFERENCES ma_giam_gia(id),
  CONSTRAINT fk_hoa_don_nguoi_duyet FOREIGN KEY (nguoi_duyet_giam) REFERENCES nguoi_dung(id),
  CONSTRAINT fk_hoa_don_nguoi_tao FOREIGN KEY (nguoi_tao) REFERENCES nguoi_dung(id)
) ENGINE=InnoDB;

CREATE TABLE thanh_toan (
  id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  hoa_don_id INT UNSIGNED NOT NULL,
  phuong_thuc ENUM('TIEN_MAT', 'CHUYEN_KHOAN') NOT NULL,
  so_tien DECIMAL(12,0) NOT NULL,
  tien_khach_dua DECIMAL(12,0),
  tien_thoi DECIMAL(12,0),
  ma_giao_dich_nh VARCHAR(60),
  nguoi_thu INT UNSIGNED NOT NULL,
  thanh_toan_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_thanh_toan_hoa_don FOREIGN KEY (hoa_don_id) REFERENCES hoa_don(id),
  CONSTRAINT fk_thanh_toan_nguoi_thu FOREIGN KEY (nguoi_thu) REFERENCES nguoi_dung(id)
) ENGINE=InnoDB;

CREATE TABLE nhat_ky_he_thong (
  id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  nguoi_dung_id INT UNSIGNED NOT NULL,
  hanh_dong VARCHAR(50) NOT NULL,
  doi_tuong VARCHAR(50) NOT NULL,
  doi_tuong_id BIGINT UNSIGNED,
  chi_tiet JSON,
  tao_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_nhat_ky_nguoi_dung FOREIGN KEY (nguoi_dung_id) REFERENCES nguoi_dung(id),
  INDEX idx_nhat_ky_doi_tuong (doi_tuong, doi_tuong_id)
) ENGINE=InnoDB;


-- =============================================================================
-- PHẦN 2: CHÈN DỮ LIỆU MẪU ĐẦY ĐỦ CHO 17 BẢNG (NGÀY KINH DOANH: 2026-12-09)
-- =============================================================================

-- 1. Vai trò (4 vai trò cố định)
INSERT INTO vai_tro (id, ma_vai_tro, ten_vai_tro) VALUES
(1, 'QUAN_LY',  'Quản lý nhà hàng'),
(2, 'PHUC_VU',  'Nhân viên phục vụ'),
(3, 'THU_NGAN', 'Nhân viên thu ngân'),
(4, 'BEP',      'Nhân viên bếp');

-- 2. Người dùng (Mật khẩu thường: '123456')
INSERT INTO nguoi_dung (id, ten_dang_nhap, mat_khau, ho_ten, so_dien_thoai, vai_tro_id, dang_hoat_dong) VALUES
(1, 'admin',    '123456', 'Nguyễn Văn An',    '0901111001', 1, 1),
(2, 'phucvu1',  '123456', 'Trần Thị Bình',    '0901111002', 2, 1),
(3, 'phucvu2',  '123456', 'Lê Hoàng Cường',   '0901111003', 2, 1),
(4, 'thungan1', '123456', 'Phạm Minh Dung',   '0901111004', 3, 1),
(5, 'bep1',     '123456', 'Đỗ Quốc Hùng',     '0901111005', 4, 1);

-- 3. Bàn ăn (20 bàn: V1..V5 khu VIP phụ thu 200.000, T1..T15 khu Thường phụ thu 0)
INSERT INTO ban_an (id, ma_ban, khu_vuc, phu_thu, so_ghe, trang_thai) VALUES
(1,  'V1',  'VIP',    200000, 8,  'DANG_PHUC_VU'),
(2,  'V2',  'VIP',    200000, 10, 'DA_DAT'),
(3,  'V3',  'VIP',    200000, 12, 'TRONG'),
(4,  'V4',  'VIP',    200000, 8,  'TRONG'),
(5,  'V5',  'VIP',    200000, 15, 'TRONG'),
(6,  'T1',  'THUONG', 0,      4,  'DANG_PHUC_VU'),
(7,  'T2',  'THUONG', 0,      4,  'CHO_THANH_TOAN'),
(8,  'T3',  'THUONG', 0,      4,  'TRONG'),
(9,  'T4',  'THUONG', 0,      4,  'TRONG'),
(10, 'T5',  'THUONG', 0,      6,  'DANG_PHUC_VU'), -- Gộp với T6
(11, 'T6',  'THUONG', 0,      6,  'DANG_PHUC_VU'), -- Gộp với T5
(12, 'T7',  'THUONG', 0,      4,  'TRONG'),
(13, 'T8',  'THUONG', 0,      4,  'TRONG'),
(14, 'T9',  'THUONG', 0,      4,  'TRONG'),
(15, 'T10', 'THUONG', 0,      4,  'TRONG'),
(16, 'T11', 'THUONG', 0,      6,  'TRONG'),
(17, 'T12', 'THUONG', 0,      6,  'TRONG'),
(18, 'T13', 'THUONG', 0,      4,  'TRONG'),
(19, 'T14', 'THUONG', 0,      4,  'TRONG'),
(20, 'T15', 'THUONG', 0,      8,  'TRONG');

-- 4. Đặt bàn trước (VIP)
INSERT INTO dat_ban (id, ban_id, ten_khach, so_dien_thoai, so_nguoi, gio_den, ghi_chu, trang_thai, nguoi_tao, tao_luc) VALUES
(1, 1, 'Anh Tuấn (Công ty ABC)', '0912345678', 6,  '2026-12-09 18:30:00', 'Chuẩn bị sẵn ghế trẻ em', 'DA_DEN', 2, '2026-12-09 14:00:00'),
(2, 2, 'Chị Lan Anh',            '0987654321', 10, '2026-12-09 20:15:00', 'Tiệc sinh nhật, cần không gian yên tĩnh', 'DA_DAT', 2, '2026-12-09 15:20:00');

-- 5. Danh mục món
INSERT INTO danh_muc_mon (id, ten_danh_muc, thu_tu_hien_thi) VALUES
(1, 'Khai vị',     1),
(2, 'Món chính',   2),
(3, 'Lẩu & Nướng', 3),
(4, 'Đồ uống',     4),
(5, 'Tráng miệng', 5);

-- 6. Thực đơn món ăn
INSERT INTO mon_an (id, danh_muc_id, ten_mon, don_gia, dang_ban) VALUES
(1,  1, 'Gỏi ngó sen tôm thịt',        125000, 1),
(2,  1, 'Khoai tây chiên bơ tỏi',       65000, 1),
(3,  1, 'Chả giò hải sản đặc biệt',    110000, 1),
(4,  2, 'Bò lúc lắc khoai tây',        245000, 1),
(5,  2, 'Gà ta hấp lá chanh (Nửa con)', 260000, 1),
(6,  2, 'Cá chép om dưa',              320000, 1),
(7,  2, 'Cơm chiên hải sản',           135000, 1),
(8,  3, 'Lẩu Thái hải sản chua cay',   450000, 1),
(9,  3, 'Sườn nướng tảng sốt BBQ',     380000, 1),
(10, 4, 'Bia Tiger Bạc (Lon)',          25000, 1),
(11, 4, 'Nước ép cam tươi',             45000, 1),
(12, 4, 'Trà đào cam sả',               40000, 1),
(13, 5, 'Chè khúc bạch hạnh nhân',      35000, 1);

-- 7. Suất bán trong ngày (2026-12-09)
INSERT INTO suat_ban_ngay (id, ngay_kinh_doanh, mon_an_id, tong_suat, da_ban) VALUES
(1,  '2026-12-09', 1,  30,  5),
(2,  '2026-12-09', 2,  40,  8),
(3,  '2026-12-09', 3,  25,  4),
(4,  '2026-12-09', 4,  20,  6),
(5,  '2026-12-09', 5,  15,  3),
(6,  '2026-12-09', 6,  10,  2),
(7,  '2026-12-09', 7,  30,  7),
(8,  '2026-12-09', 8,  15,  4),
(9,  '2026-12-09', 9,  8,   5), -- Còn 3 suất (<= 5: cảnh báo sắp hết)
(10, '2026-12-09', 10, 120, 24),
(11, '2026-12-09', 11, 40,  10),
(12, '2026-12-09', 12, 50,  12),
(13, '2026-12-09', 13, 20,  20); -- Còn 0 suất (Hết món)

-- 8. Lịch sử điều chỉnh suất trong ngày
INSERT INTO dieu_chinh_suat (id, suat_ban_ngay_id, so_luong_thay_doi, ly_do, nguoi_thuc_hien, thuc_hien_luc) VALUES
(1, 9, 3, 'Bếp sơ chế thêm 3 tảng sườn phục vụ khách tối', 5, '2026-12-09 17:45:00'),
(2, 1, 5, 'Bổ sung thêm nguyên liệu ngó sen đầu ca tối',   5, '2026-12-09 17:50:00');

-- 9. Đơn hàng (Orders)
INSERT INTO don_hang (id, ngay_kinh_doanh, so_khach, trang_thai, nguoi_mo, mo_luc, dong_luc, dat_ban_id) VALUES
(1, '2026-12-09', 4,  'DA_THANH_TOAN',  2, '2026-12-09 12:05:00', '2026-12-09 13:20:00', NULL),
(2, '2026-12-09', 6,  'DANG_MO',        2, '2026-12-09 18:32:00', NULL,                  1),
(3, '2026-12-09', 3,  'CHO_THANH_TOAN', 3, '2026-12-09 18:45:00', NULL,                  NULL),
(4, '2026-12-09', 10, 'DANG_MO',        2, '2026-12-09 19:00:00', NULL,                  NULL);

-- 10. Gắn bàn vào đơn hàng (ban_cua_don)
INSERT INTO ban_cua_don (id, don_hang_id, ban_id, vao_ban_luc, roi_ban_luc) VALUES
(1, 1, 8,  '2026-12-09 12:05:00', '2026-12-09 13:20:00'),
(2, 2, 1,  '2026-12-09 18:32:00', NULL),
(3, 3, 7,  '2026-12-09 18:45:00', NULL),
(4, 4, 10, '2026-12-09 19:00:00', NULL),
(5, 4, 11, '2026-12-09 19:05:00', NULL);

-- 11. Lịch sử chuyển bàn
INSERT INTO lich_su_chuyen_ban (id, don_hang_id, tu_ban_id, den_ban_id, nguoi_thuc_hien, thuc_hien_luc) VALUES
(1, 2, 9, 1, 2, '2026-12-09 18:35:00');

-- 12. Chi tiết món gọi trong đơn (chi_tiet_don_hang)
INSERT INTO chi_tiet_don_hang (id, don_hang_id, mon_an_id, ten_mon, don_gia, so_luong, ghi_chu, trang_thai, nguoi_goi, goi_luc, bat_dau_lam_luc, xong_luc, phuc_vu_luc) VALUES
(1,  1, 1,  'Gỏi ngó sen tôm thịt',        125000, 1, NULL,           'DA_PHUC_VU', 2, '2026-12-09 12:08:00', '2026-12-09 12:10:00', '2026-12-09 12:18:00', '2026-12-09 12:20:00'),
(2,  1, 6,  'Cá chép om dưa',              320000, 1, 'Ít cay',       'DA_PHUC_VU', 2, '2026-12-09 12:08:00', '2026-12-09 12:12:00', '2026-12-09 12:30:00', '2026-12-09 12:32:00'),
(3,  1, 10, 'Bia Tiger Bạc (Lon)',          25000, 4, 'Ướp lạnh',     'DA_PHUC_VU', 2, '2026-12-09 12:08:00', '2026-12-09 12:09:00', '2026-12-09 12:10:00', '2026-12-09 12:11:00'),

(4,  2, 3,  'Chả giò hải sản đặc biệt',    110000, 2, NULL,           'DA_PHUC_VU', 2, '2026-12-09 18:40:00', '2026-12-09 18:42:00', '2026-12-09 18:52:00', '2026-12-09 18:54:00'),
(5,  2, 9,  'Sườn nướng tảng sốt BBQ',     380000, 1, 'Chín kỹ',      'DA_XONG',    2, '2026-12-09 18:40:00', '2026-12-09 18:45:00', '2026-12-09 19:05:00', NULL),
(6,  2, 8,  'Lẩu Thái hải sản chua cay',   450000, 1, 'Để rau riêng', 'DANG_LAM',   2, '2026-12-09 18:40:00', '2026-12-09 18:55:00', NULL,                  NULL),
(7,  2, 2,  'Khoai tây chiên bơ tỏi',       65000, 1, 'Khách gọi nhầm','MOI',       2, '2026-12-09 19:10:00', NULL,                  NULL,                  NULL),

(8,  3, 4,  'Bò lúc lắc khoai tây',        245000, 1, NULL,           'DA_PHUC_VU', 3, '2026-12-09 18:48:00', '2026-12-09 18:50:00', '2026-12-09 19:02:00', '2026-12-09 19:04:00'),
(9,  3, 7,  'Cơm chiên hải sản',           135000, 1, NULL,           'DA_PHUC_VU', 3, '2026-12-09 18:48:00', '2026-12-09 18:50:00', '2026-12-09 19:00:00', '2026-12-09 19:02:00'),
(10, 3, 12, 'Trà đào cam sả',               40000, 2, NULL,           'DA_PHUC_VU', 3, '2026-12-09 18:48:00', '2026-12-09 18:49:00', '2026-12-09 18:52:00', '2026-12-09 18:53:00'),

(11, 4, 5,  'Gà ta hấp lá chanh (Nửa con)', 260000, 2, NULL,           'DANG_LAM',   2, '2026-12-09 19:08:00', '2026-12-09 19:10:00', NULL,                  NULL),
(12, 4, 10, 'Bia Tiger Bạc (Lon)',          25000, 6, NULL,           'DA_PHUC_VU', 2, '2026-12-09 19:08:00', '2026-12-09 19:08:30', '2026-12-09 19:09:30', '2026-12-09 19:10:00');

-- 13. Yêu cầu hủy món
INSERT INTO yeu_cau_huy_mon (id, chi_tiet_don_id, nguoi_yeu_cau, ly_do, trang_thai, nguoi_duyet, duyet_luc, tao_luc) VALUES
(1, 7, 2, 'Khách đổi ý không dùng thêm món khai vị', 'CHO_DUYET', NULL, NULL, '2026-12-09 19:11:00');

-- 14. Mã giảm giá (Vouchers)
INSERT INTO ma_giam_gia (id, ma_code, loai_giam, gia_tri, giam_toi_da, don_toi_thieu, tu_ngay, den_ngay, gioi_han_luot, da_su_dung, dang_hoat_dong) VALUES
(1, 'KHAI_TRUONG10', 'PHAN_TRAM', 10.00,    100000, 300000, '2026-12-01', '2026-12-31', 100, 12, 1),
(2, 'GIAM50K',       'SO_TIEN',   50000.00, NULL,   400000, '2026-12-01', '2026-12-31', 50,  5,  1);

-- 15. Hóa đơn
INSERT INTO hoa_don (id, don_hang_id, tien_mon, phu_thu_vip, ma_giam_gia_id, tien_giam, ly_do_giam, nguoi_duyet_giam, tong_thanh_toan, trang_thai, nguoi_tao, tao_luc) VALUES
(1, 1, 545000, 0, 2,    50000, 'Áp mã voucher GIAM50K', NULL, 495000, 'DA_THANH_TOAN',   4, '2026-12-09 13:18:00'),
(2, 3, 460000, 0, NULL, 0,     NULL,                    NULL, 460000, 'CHUA_THANH_TOAN', 4, '2026-12-09 19:12:00');

-- 16. Thanh toán
INSERT INTO thanh_toan (id, hoa_don_id, phuong_thuc, so_tien, tien_khach_dua, tien_thoi, ma_giao_dich_nh, nguoi_thu, thanh_toan_luc) VALUES
(1, 1, 'TIEN_MAT', 495000, 500000, 5000, NULL, 4, '2026-12-09 13:20:00');

-- 17. Nhật ký thao tác hệ thống
INSERT INTO nhat_ky_he_thong (id, nguoi_dung_id, hanh_dong, doi_tuong, doi_tuong_id, chi_tiet, tao_luc) VALUES
(1, 2, 'MO_BAN',       'don_hang',          2, '{"ban": "V1", "dat_ban_id": 1}', '2026-12-09 18:32:00'),
(2, 2, 'CHUYEN_BAN',   'don_hang',          2, '{"tu_ban": "T4", "den_ban": "V1"}', '2026-12-09 18:35:00'),
(3, 4, 'THU_TIEN',     'hoa_don',           1, '{"phuong_thuc": "TIEN_MAT", "so_tien": 495000}', '2026-12-09 13:20:00'),
(4, 2, 'YEU_CAU_HUY',  'chi_tiet_don_hang', 7, '{"mon": "Khoai tây chiên bơ tỏi", "ly_do": "Khách đổi ý"}', '2026-12-09 19:11:00');