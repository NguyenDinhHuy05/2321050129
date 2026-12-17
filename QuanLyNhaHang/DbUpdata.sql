-- =============================================================================
-- PHẦN BỔ SUNG: CỘT / BẢNG MỚI
-- =============================================================================

-- 1. Thêm cột vào bảng mon_an
ALTER TABLE mon_an
  ADD COLUMN co_the_tra TINYINT(1) NOT NULL DEFAULT 0 AFTER dang_ban;

-- 2. Bảng lịch sử trả món
CREATE TABLE lich_su_tra_mon (
  id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  don_hang_id INT UNSIGNED NOT NULL,
  hoa_don_id INT UNSIGNED DEFAULT NULL,
  ban_id TINYINT UNSIGNED DEFAULT NULL,
  ma_ban VARCHAR(10) DEFAULT NULL,
  chi_tiet_don_hang_id INT UNSIGNED NOT NULL,
  mon_an_id INT UNSIGNED NOT NULL,
  ten_mon VARCHAR(120) NOT NULL,
  don_gia DECIMAL(12,0) NOT NULL,
  so_luong_tra SMALLINT UNSIGNED NOT NULL,
  tien_hoan DECIMAL(12,0) NOT NULL,
  ly_do VARCHAR(255) DEFAULT NULL,
  nguoi_thuc_hien INT UNSIGNED NOT NULL,
  thoi_gian_tra DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_lstm_thoi_gian (thoi_gian_tra),
  CONSTRAINT fk_lstm_don_hang FOREIGN KEY (don_hang_id) REFERENCES don_hang(id),
  CONSTRAINT fk_lstm_hoa_don FOREIGN KEY (hoa_don_id) REFERENCES hoa_don(id),
  CONSTRAINT fk_lstm_ban FOREIGN KEY (ban_id) REFERENCES ban_an(id),
  CONSTRAINT fk_lstm_ctdh FOREIGN KEY (chi_tiet_don_hang_id) REFERENCES chi_tiet_don_hang(id),
  CONSTRAINT fk_lstm_mon_an FOREIGN KEY (mon_an_id) REFERENCES mon_an(id),
  CONSTRAINT fk_lstm_nguoi_thuc_hien FOREIGN KEY (nguoi_thuc_hien) REFERENCES nguoi_dung(id)
) ENGINE=InnoDB;

-- 3. Bảng yêu cầu giảm giá
CREATE TABLE yeu_cau_giam_gia (
  id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  ban_id TINYINT UNSIGNED NOT NULL,
  don_hang_id INT UNSIGNED DEFAULT NULL,
  chi_tiet_don_hang_id INT UNSIGNED DEFAULT NULL,
  phan_tram_giam TINYINT UNSIGNED NOT NULL,
  tien_giam DECIMAL(12,0) NOT NULL,
  ly_do VARCHAR(255) DEFAULT NULL,
  trang_thai ENUM('CHO_DUYET','DA_DUYET','TU_CHOI') NOT NULL DEFAULT 'CHO_DUYET',
  tao_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;