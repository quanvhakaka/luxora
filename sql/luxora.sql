DROP DATABASE IF EXISTS luxora;
CREATE DATABASE luxora CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE luxora;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS chi_tiet_don_hang;
DROP TABLE IF EXISTS don_hang;
DROP TABLE IF EXISTS san_pham_yeu_thich;
DROP TABLE IF EXISTS danh_gia;
DROP TABLE IF EXISTS binh_luan;
DROP TABLE IF EXISTS password_resets;
DROP TABLE IF EXISTS mau_sac_san_pham;
DROP TABLE IF EXISTS bien_the_san_pham;
DROP TABLE IF EXISTS san_pham;
DROP TABLE IF EXISTS ma_giam_gia;
DROP TABLE IF EXISTS phuong_thuc_van_chuyen;
DROP TABLE IF EXISTS phuong_thuc_thanh_toan;
DROP TABLE IF EXISTS danh_muc;
DROP TABLE IF EXISTS nguoi_dung;

CREATE TABLE nguoi_dung (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ho_ten VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    mat_khau VARCHAR(255) NOT NULL,
    dia_chi VARCHAR(255) DEFAULT NULL,
    so_dien_thoai VARCHAR(20) DEFAULT NULL,
    vai_tro ENUM('admin','khach_hang') NOT NULL DEFAULT 'khach_hang',
    hinh_anh VARCHAR(255) DEFAULT NULL,
    token VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE danh_muc (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ten_danh_muc VARCHAR(100) NOT NULL,
    hinh_anh VARCHAR(255) DEFAULT NULL,
    mo_ta TEXT DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE san_pham (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ten_san_pham VARCHAR(150) NOT NULL,
    danh_muc_id INT NOT NULL,
    hinh_anh VARCHAR(255) DEFAULT NULL,
    mo_ta TEXT DEFAULT NULL,
    trang_thai VARCHAR(50) DEFAULT 'Con hang',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_sanpham_danhmuc FOREIGN KEY (danh_muc_id) REFERENCES danh_muc(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE bien_the_san_pham (
    id INT AUTO_INCREMENT PRIMARY KEY,
    san_pham_id INT NOT NULL,
    kich_co VARCHAR(50) DEFAULT NULL,
    gia DECIMAL(12,2) NOT NULL DEFAULT 0,
    gia_giam DECIMAL(12,2) DEFAULT 0,
    so_luong_ton INT NOT NULL DEFAULT 0,
    CONSTRAINT fk_bienthe_sanpham FOREIGN KEY (san_pham_id) REFERENCES san_pham(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE mau_sac_san_pham (
    id INT AUTO_INCREMENT PRIMARY KEY,
    san_pham_id INT NOT NULL,
    ten_mau VARCHAR(80) NOT NULL,
    ma_mau VARCHAR(20) DEFAULT NULL,
    hinh_anh_mau VARCHAR(255) DEFAULT NULL,
    CONSTRAINT fk_mausac_sanpham FOREIGN KEY (san_pham_id) REFERENCES san_pham(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE phuong_thuc_thanh_toan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ten_phuong_thuc VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE phuong_thuc_van_chuyen (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ten_phuong_thuc VARCHAR(100) NOT NULL,
    phi_van_chuyen DECIMAL(12,2) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE ma_giam_gia (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma VARCHAR(50) NOT NULL UNIQUE,
    ngay_bat_dau DATETIME NOT NULL,
    ngay_ket_thuc DATETIME NOT NULL,
    phan_tram_giam INT NOT NULL DEFAULT 0,
    trang_thai VARCHAR(50) NOT NULL DEFAULT 'hoat_dong',
    so_luong INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE don_hang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tong_tien DECIMAL(12,2) NOT NULL DEFAULT 0,
    ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    trang_thai_thanh_toan VARCHAR(50) NOT NULL DEFAULT 'Chờ xử lý',
    nguoi_dung_id INT NOT NULL,
    phuong_thuc_van_chuyen_id INT DEFAULT NULL,
    phuong_thuc_thanh_toan_id INT DEFAULT NULL,
    ma_giam_gia_id INT DEFAULT NULL,
    ghi_chu TEXT DEFAULT NULL,
    ho_ten VARCHAR(120) DEFAULT NULL,
    email VARCHAR(120) DEFAULT NULL,
    so_dien_thoai VARCHAR(20) DEFAULT NULL,
    dia_chi VARCHAR(255) DEFAULT NULL,
    CONSTRAINT fk_donhang_nguoidung FOREIGN KEY (nguoi_dung_id) REFERENCES nguoi_dung(id) ON DELETE CASCADE,
    CONSTRAINT fk_donhang_vanchuyen FOREIGN KEY (phuong_thuc_van_chuyen_id) REFERENCES phuong_thuc_van_chuyen(id) ON DELETE SET NULL,
    CONSTRAINT fk_donhang_thanhtoan FOREIGN KEY (phuong_thuc_thanh_toan_id) REFERENCES phuong_thuc_thanh_toan(id) ON DELETE SET NULL,
    CONSTRAINT fk_donhang_magiamgia FOREIGN KEY (ma_giam_gia_id) REFERENCES ma_giam_gia(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE chi_tiet_don_hang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    don_hang_id INT NOT NULL,
    san_pham_id INT NOT NULL,
    bien_the_id INT NOT NULL,
    mau_sac_id INT NOT NULL,
    so_luong INT NOT NULL DEFAULT 1,
    gia DECIMAL(12,2) NOT NULL DEFAULT 0,
    CONSTRAINT fk_ctdh_donhang FOREIGN KEY (don_hang_id) REFERENCES don_hang(id) ON DELETE CASCADE,
    CONSTRAINT fk_ctdh_sanpham FOREIGN KEY (san_pham_id) REFERENCES san_pham(id) ON DELETE CASCADE,
    CONSTRAINT fk_ctdh_bienthe FOREIGN KEY (bien_the_id) REFERENCES bien_the_san_pham(id) ON DELETE CASCADE,
    CONSTRAINT fk_ctdh_mausac FOREIGN KEY (mau_sac_id) REFERENCES mau_sac_san_pham(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE binh_luan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    noi_dung TEXT NOT NULL,
    san_pham_id INT NOT NULL,
    nguoi_dung_id INT NOT NULL,
    ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_binhluan_sanpham FOREIGN KEY (san_pham_id) REFERENCES san_pham(id) ON DELETE CASCADE,
    CONSTRAINT fk_binhluan_nguoidung FOREIGN KEY (nguoi_dung_id) REFERENCES nguoi_dung(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE danh_gia (
    id INT AUTO_INCREMENT PRIMARY KEY,
    san_pham_id INT NOT NULL,
    nguoi_dung_id INT NOT NULL,
    diem_danh_gia INT NOT NULL DEFAULT 5,
    noi_dung_danh_gia TEXT DEFAULT NULL,
    ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_danhgia_sanpham FOREIGN KEY (san_pham_id) REFERENCES san_pham(id) ON DELETE CASCADE,
    CONSTRAINT fk_danhgia_nguoidung FOREIGN KEY (nguoi_dung_id) REFERENCES nguoi_dung(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE san_pham_yeu_thich (
    id INT AUTO_INCREMENT PRIMARY KEY,
    san_pham_id INT NOT NULL,
    nguoi_dung_id INT NOT NULL,
    ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_yeuthich_sanpham FOREIGN KEY (san_pham_id) REFERENCES san_pham(id) ON DELETE CASCADE,
    CONSTRAINT fk_yeuthich_nguoidung FOREIGN KEY (nguoi_dung_id) REFERENCES nguoi_dung(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE password_resets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL,
    otp VARCHAR(20) NOT NULL,
    expires_at DATETIME NOT NULL,
    used TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO nguoi_dung (id, ho_ten, email, mat_khau, dia_chi, so_dien_thoai, vai_tro, hinh_anh) VALUES
(1, 'Luxora Admin', 'admin@luxora.vn', '123456', 'Ha Noi', '0900000001', 'admin', NULL),
(2, 'Nguyen Minh Anh', 'minhanh@gmail.com', '123456', 'Quan 1, TP.HCM', '0901111111', 'khach_hang', NULL),
(3, 'Tran Bao Chau', 'baochau@gmail.com', '123456', 'Hai Chau, Da Nang', '0902222222', 'khach_hang', NULL),
(4, 'Le Hoang Nam', 'hoangnam@gmail.com', '123456', 'Nam Tu Liem, Ha Noi', '0903333333', 'khach_hang', NULL);

INSERT INTO danh_muc (id, ten_danh_muc, hinh_anh, mo_ta) VALUES
(1, 'Nam', 'BSTnam.jpg', 'Bo suu tap danh cho phai nam voi phong cach lich lam, manh me.'),
(2, 'Nu', 'BSTnu.jpg', 'Bo suu tap danh cho phai nu theo tinh than thanh lich, hien dai.'),
(3, 'Trang suc', 'BSTtrangsuc.jpg', 'Phu kien va trang suc ton len phong cach LUXORA.');

INSERT INTO san_pham (id, ten_san_pham, danh_muc_id, hinh_anh, mo_ta, trang_thai, created_at) VALUES
(1, 'Casio Classic', 1, 'casio(1).jpg', 'Mẫu đồng hồ nam dễ đeo hằng ngày, thiết kế gọn gàng và dễ phối với trang phục công sở.', 'Con hang', '2026-03-20 09:00:00'),
(2, 'Citizen Eco Drive', 1, 'citizen(1).jpg', 'Mẫu dành cho nam với thiết kế lịch lãm, bộ máy bền bỉ và phù hợp phong cách trưởng thành.', 'Con hang', '2026-03-21 10:00:00'),
(7, 'Casio World Time', 1, 'casio(1).jpg', 'Đồng hồ nam phong cách utility với mặt số rõ ràng, hợp đeo hằng ngày và đi làm.', 'Con hang', '2026-03-26 08:00:00'),
(8, 'Casio Retro Steel', 1, 'casio(1).jpg', 'Đồng hồ nam phong cách retro hiện đại, mặt số rõ ràng và dễ đeo hằng ngày.', 'Con hang', '2026-03-26 09:00:00'),
(9, 'KOI Noble Brown', 1, 'KOI(1).jpg', 'Mẫu đồng hồ nam sang trọng với tông màu nâu vàng, tôn lên vẻ lịch lãm và hiện đại.', 'Con hang', '2026-03-26 10:00:00'),
(10, 'Titoni Airmaster Blue', 1, 'titoni(1).jpg', 'Đồng hồ nam phong cách cao cấp, mặt xanh nổi bật và dây thép thanh lịch.', 'Con hang', '2026-03-26 11:00:00'),
(11, 'Citizen Tsuyosa Blue', 1, 'citizen(1).jpg', 'Mẫu đồng hồ nam mặt xanh sang trọng, phù hợp cho công sở và phong cách thành đạt.', 'Con hang', '2026-03-26 12:00:00'),
(21, 'KOI Noble Two Tone', 1, 'KOI(2).jpg', 'Đồng hồ nam tông màu vàng hồng sang trọng, tôn lên sự lịch lãm và nổi bật trên cổ tay.', 'Con hang', '2026-03-28 12:00:00'),
(22, 'Daniel Wellington Quadro', 2, 'DWnu(1).jpg', 'Đồng hồ nữ mặt chữ nhật thanh lịch, thích hợp cho phong cách công sở và tối giản.', 'Con hang', '2026-03-28 13:00:00'),
(25, 'Titoni Airmaster Green', 1, 'titoni(2).jpg', 'Đồng hồ nam cao cấp với mặt số xanh lục, dây thép sáng và phong cách doanh nhân.', 'Con hang', '2026-03-28 16:00:00'),
(26, 'Titoni Heritage Brown', 1, 'titoni(3).jpg', 'Mẫu đồng hồ nam sang trọng, tông nâu thép thanh lịch và dễ phối cùng trang phục công sở.', 'Con hang', '2026-03-28 17:00:00'),
(27, 'Chronograph Black Steel', 1, 'nam(1).jpg', 'Đồng hồ nam phong cách thể thao lịch lãm, mặt đen nổi bật và thiết kế khỏe khoắn.', 'Con hang', '2026-03-28 18:00:00'),
(28, 'Skeleton Gold Brown', 1, 'nam(3).jpg', 'Mẫu đồng hồ nam skeleton tông vàng nâu, tôn lên vẻ cao cấp và ấn tượng trên cổ tay.', 'Con hang', '2026-03-28 19:00:00'),
(29, 'Open Heart Dark Dial', 1, 'nam(4).jpg', 'Đồng hồ nam open heart mặt tối, dây thép chắc chắn và phong cách trưởng thành hiện đại.', 'Con hang', '2026-03-28 20:00:00'),
(30, 'Seiko Presage Blue Moon', 1, 'seiko(1).jpg', 'Đồng hồ nam Seiko phong cách lịch lãm với mặt xanh sâu, phù hợp công sở và các dịp trang trọng.', 'Con hang', '2026-04-07 22:12:00'),
(31, 'Mathey-Tissot Classic Silver', 1, 'mathey(1).jpg', 'Mẫu đồng hồ nam thanh lịch với tông thép bạc, tôn lên vẻ tinh tế và dễ đeo mỗi ngày.', 'Con hang', '2026-04-07 22:13:00'),
(32, 'Mathey-Tissot Heritage Black', 1, 'mathey(2).jpg', 'Đồng hồ nam mặt đen phong cách cổ điển hiện đại, phù hợp cho người thích vẻ sang trọng trầm tĩnh.', 'Con hang', '2026-04-07 22:14:00'),
(33, 'KOI Noble Green', 1, 'KOI(3).jpg', 'Mẫu đồng hồ nam KOI với mặt xanh lục nổi bật, thiết kế doanh nhân và dễ tạo điểm nhấn trên cổ tay.', 'Con hang', '2026-04-07 22:15:00'),
(34, 'Citizen L Bianca', 2, 'citizennu(1).jpg', 'Đồng hồ nữ Citizen thanh lịch với tông màu sáng, phù hợp công sở và phong cách nhẹ nhàng hiện đại.', 'Con hang', '2026-04-07 22:20:00'),
(35, 'Mathey-Tissot Mini Silver', 2, 'matheynu(1).jpg', 'Mẫu đồng hồ nữ Mathey-Tissot kích thước nhỏ gọn, tông thép bạc trang nhã và dễ đeo hằng ngày.', 'Con hang', '2026-04-07 22:21:00'),
(36, 'Mathey-Tissot Rose Elegance', 2, 'matheynu(2).jpg', 'Đồng hồ nữ phong cách luxury nhẹ với tông hồng bạc, tôn lên vẻ nữ tính và tinh tế.', 'Con hang', '2026-04-07 22:22:00'),
(37, 'Daniel Wellington Petite', 2, 'DWnu(1).jpg', 'Mẫu đồng hồ nữ tối giản với mặt tròn gọn, phù hợp cho phong cách thanh lịch và dễ phối phụ kiện.', 'Con hang', '2026-04-07 22:23:00'),
(38, 'Titoni Cosmo Lady', 2, 'titoninu(1).jpg', 'Đồng hồ nữ cao cấp Titoni với mặt số sáng, dây thép thanh lịch và vẻ đẹp cổ điển hiện đại.', 'Con hang', '2026-04-07 22:24:00'),
(39, 'Saga Stella Rose', 2, 'saganu(1).jpg', 'Mẫu đồng hồ nữ Saga tông rose gold sáng nhẹ, phù hợp cho phong cách nữ tính và thanh lịch.', 'Con hang', '2026-04-07 22:25:00'),
(40, 'KOI Noble Pearl Nu', 2, 'KOInu(1).jpg', 'Đồng hồ nữ KOI với mặt sáng tinh tế, thiết kế nhỏ gọn và tôn lên cổ tay thanh thoát.', 'Con hang', '2026-04-07 22:26:00'),
(41, 'PNJ Day Chuyen Pearl', 3, 'PNJday(1).jpg', 'Dây chuyền PNJ tông sáng nhẹ, dễ kết hợp với trang phục thanh lịch và làm quà tặng hằng ngày.', 'Con hang', '2026-04-07 22:41:00'),
(42, 'DW Nhan Minimal', 3, 'DWnhan(1).jpg', 'Nhẫn Daniel Wellington thiết kế tối giản, phù hợp phong cách hiện đại và trẻ trung.', 'Con hang', '2026-04-07 22:42:00'),
(43, 'PNJ Day Chuyen Crystal', 3, 'PNJday(2).jpg', 'Mẫu dây chuyền mặt đá nhỏ gọn, tôn lên nét sang trọng và dễ đeo mỗi ngày.', 'Con hang', '2026-04-07 22:43:00'),
(44, 'Saga Day Charm', 3, 'sagaday(1).jpg', 'Trang sức Saga có điểm nhấn mặt charm nữ tính, phù hợp phong cách mềm mại và thanh lịch.', 'Con hang', '2026-04-07 22:44:00'),
(45, 'DW Vong Tay Classic', 3, 'DWvong(1).jpg', 'Vòng tay Daniel Wellington phong cách tối giản, dễ phối cùng đồng hồ và các phụ kiện khác.', 'Con hang', '2026-04-07 22:45:00'),
(46, 'DOJI Hoa Tai Shine', 3, 'Dojitai(1).jpg', 'Hoa tai DOJI tông sáng thanh lịch, là điểm nhấn nhỏ gọn cho set đồ hiện đại.', 'Con hang', '2026-04-07 22:46:00'),
(47, 'DOJI Nhan Elegance', 3, 'Dojinhan(1).jpg', 'Nhẫn DOJI thiết kế thanh lịch và dễ phối, phù hợp cho nhiều dịp sử dụng.', 'Con hang', '2026-04-07 22:47:00'),
(48, 'SJC Vong Tay Luxe', 3, 'sjcvong(1).jpg', 'Vòng tay SJC có tông màu sáng và đường nét mềm mại, tôn lên cổ tay thanh thoát.', 'Con hang', '2026-04-07 22:48:00'),
(49, 'Hirsch Day Da Brown', 3, 'hirsch(1).jpg', 'Dây da Hirsch tông nâu cổ điển, phù hợp cho nhiều dòng đồng hồ nam và nữ.', 'Con hang', '2026-04-07 22:49:00'),
(50, 'Hirsch Day Da Black', 3, 'hirsch(2).jpg', 'Dây da Hirsch tông đen sang trọng, dễ thay thế và nâng cấp phong cách cho đồng hồ.', 'Con hang', '2026-04-07 22:50:00'),
(51, 'Masamu Day Da Navy', 3, 'masamu(1).jpg', 'Dây da Masamu tông xanh đậm hiện đại, mềm mại và dễ kết hợp với mặt số sáng.', 'Con hang', '2026-04-07 22:51:00'),
(52, 'Masamu Day Da Olive', 3, 'masamu(2).jpg', 'Mẫu dây da Masamu tông xanh rêu thanh lịch, phù hợp phong cách cá tính và tinh tế.', 'Con hang', '2026-04-07 22:52:00'),
(53, 'Masamu Vi Da Classic', 3, 'masamuVi(1).jpg', 'Ví da Masamu thiết kế gọn gàng, chất liệu mềm và phù hợp sử dụng hằng ngày.', 'Con hang', '2026-04-07 22:53:00'),
(54, 'Masamu Vi Da Brown', 3, 'masamuVi(2).jpg', 'Ví da tông nâu cổ điển, phù hợp cho người thích phụ kiện da thanh lịch.', 'Con hang', '2026-04-07 22:54:00'),
(55, 'Masamu Vi Da Black', 3, 'masamuVi(3).jpg', 'Ví da tông đen tối giản, dễ phối và mang tính thực dụng cao.', 'Con hang', '2026-04-07 22:55:00'),
(56, 'Masamu Vi Da Premium', 3, 'masamuVi(4).jpg', 'Mẫu ví da premium hoàn thiện gọn đẹp, thích hợp làm quà tặng và sử dụng lâu dài.', 'Con hang', '2026-04-07 22:56:00'),
(57, 'Saga Stella Silver', 2, 'saganu(2).jpg', 'Mẫu đồng hồ nữ Saga tông bạc sáng thanh lịch, phù hợp với phong cách nhẹ nhàng và hiện đại.', 'Con hang', '2026-04-07 23:09:00'),
(58, 'Citizen Tsuyosa Green', 1, 'citizen(2).jpg', 'Mẫu đồng hồ nam Citizen với mặt xanh lá nổi bật, phù hợp phong cách công sở hiện đại và trẻ trung.', 'Con hang', '2026-04-07 23:25:00'),
(59, 'Certina DS Action Silver', 1, 'Certina(1).jpg', 'Đồng hồ nam Certina phong cách thể thao thanh lịch với tông bạc sáng và thiết kế chắc chắn.', 'Con hang', '2026-04-07 23:26:00'),
(60, 'Fossil Heritage Brown', 1, 'fossil(1).jpg', 'Mẫu đồng hồ nam Fossil tông nâu thép thanh lịch, dễ phối cùng trang phục công sở và thường ngày.', 'Con hang', '2026-04-07 23:27:00'),
(61, 'Citizen Zenshin Blue', 1, 'citizen(3).jpg', 'Đồng hồ nam Citizen mặt xanh dương hiện đại, mang vẻ trẻ trung và phù hợp nhiều hoàn cảnh sử dụng.', 'Con hang', '2026-04-07 23:28:00');

INSERT INTO bien_the_san_pham (id, san_pham_id, kich_co, gia, gia_giam, so_luong_ton) VALUES
(1, 1, '40mm', 3200000, 2890000, 15),
(2, 1, '42mm', 3500000, 3150000, 10),
(3, 2, '40mm', 4100000, 3690000, 12),
(4, 2, '42mm', 4300000, 3890000, 8),
(11, 7, '40mm', 1627000, 0, 18),
(12, 8, '45mm', 3890000, 3490000, 12),
(13, 9, '44mm', 5650000, 0, 9),
(14, 10, '40.5mm', 42140000, 0, 4),
(15, 11, '40mm', 14385000, 12990000, 6),
(25, 21, '40mm', 6340000, 0, 9),
(26, 22, '20x26mm', 4050000, 0, 10),
(29, 25, '39mm', 43900000, 0, 6),
(30, 26, '40mm', 53020000, 0, 5),
(31, 27, '42mm', 12850000, 11850000, 7),
(32, 28, '40mm', 6340000, 0, 8),
(33, 29, '41mm', 6010000, 0, 8),
(34, 30, '40.5mm', 12890000, 11990000, 7),
(35, 31, '39mm', 9650000, 0, 6),
(36, 32, '40mm', 10450000, 9690000, 5),
(37, 33, '41mm', 6890000, 6490000, 9),
(38, 34, '30mm', 7350000, 6890000, 9),
(39, 35, '28mm', 8190000, 0, 7),
(40, 36, '30mm', 8790000, 8290000, 6),
(41, 37, '28mm', 4690000, 4290000, 12),
(42, 38, '29mm', 18500000, 0, 4),
(43, 39, '30mm', 5590000, 5190000, 10),
(44, 40, '28mm', 5890000, 5490000, 8),
(45, 41, 'Free Size', 2290000, 1990000, 16),
(46, 42, 'Free Size', 1790000, 0, 15),
(47, 43, 'Free Size', 2490000, 2190000, 14),
(48, 44, 'Free Size', 1890000, 0, 12),
(49, 45, 'Free Size', 1690000, 1490000, 13),
(50, 46, 'Free Size', 2090000, 0, 11),
(51, 47, 'Free Size', 2390000, 2190000, 10),
(52, 48, 'Free Size', 2590000, 0, 9),
(53, 49, '20mm', 1250000, 0, 20),
(54, 50, '22mm', 1290000, 1190000, 18),
(55, 51, '20mm', 990000, 0, 22),
(56, 52, '22mm', 1090000, 990000, 21),
(57, 53, 'Standard', 1650000, 1490000, 12),
(58, 54, 'Standard', 1750000, 0, 11),
(59, 55, 'Standard', 1790000, 1590000, 10),
(60, 56, 'Standard', 1990000, 0, 8),
(61, 57, '30mm', 5790000, 5390000, 9),
(62, 58, '40mm', 15200000, 14500000, 7),
(63, 59, '41mm', 18700000, 0, 5),
(64, 60, '42mm', 6250000, 5790000, 8),
(65, 61, '40mm', 16900000, 15900000, 6);

INSERT INTO mau_sac_san_pham (id, san_pham_id, ten_mau, ma_mau, hinh_anh_mau) VALUES
(1, 1, 'Silver', '#C0C0C0', 'casio1.jpg'),
(2, 1, 'Midnight Blue', '#1C2B4A', 'casio2.jpg'),
(3, 2, 'Black', '#111111', 'citizen1.jpg'),
(4, 2, 'Gunmetal', '#555555', 'citizen2.jpg'),
(11, 7, 'Silver', '#C0C0C0', 'casio(1).jpg'),
(12, 8, 'Steel Grey', '#6B7280', 'casio(1).jpg'),
(13, 9, 'Brown Gold', '#7B4B33', 'KOI(1).jpg'),
(14, 10, 'Blue Silver', '#2B5C8A', 'titoni(1).jpg'),
(15, 11, 'Blue', '#233B6E', 'citizen(1).jpg'),
(25, 21, 'Rose Gold', '#B98972', 'KOI(2).jpg'),
(26, 22, 'Champagne', '#E3C9A5', 'bannernu.jpg'),
(29, 25, 'Green Silver', '#3B6B63', 'titoni(2).jpg'),
(30, 26, 'Brown Silver', '#6B4D3A', 'titoni(3).jpg'),
(31, 27, 'Black Steel', '#3A3A3A', 'nam(1).jpg'),
(32, 28, 'Gold Brown', '#8B5E3C', 'nam(3).jpg'),
(33, 29, 'Dark Grey', '#4A4F57', 'nam(4).jpg'),
(34, 30, 'Deep Blue', '#294A70', 'seiko(1).jpg'),
(35, 31, 'Silver White', '#D9DDE2', 'mathey(1).jpg'),
(36, 32, 'Black Steel', '#2F3136', 'mathey(2).jpg'),
(37, 33, 'Emerald Green', '#2F5D50', 'KOI(3).jpg'),
(38, 34, 'Silver White', '#E5E7EB', 'citizennu(1).jpg'),
(39, 35, 'Silver', '#D9DDE2', 'matheynu(1).jpg'),
(40, 36, 'Rose Silver', '#CFA09A', 'matheynu(2).jpg'),
(41, 37, 'Rose Gold', '#D7A08A', 'DWnu(1).jpg'),
(42, 38, 'Pearl Silver', '#E8EAED', 'titoninu(1).jpg'),
(43, 39, 'Rose Champagne', '#C9987A', 'saganu(1).jpg'),
(44, 40, 'Pearl White', '#F2F0EA', 'KOInu(1).jpg'),
(45, 41, 'Silver Pearl', '#E7E5E4', 'PNJday(1).jpg'),
(46, 42, 'Silver', '#D6D3D1', 'DWnhan(1).jpg'),
(47, 43, 'Crystal White', '#F1F5F9', 'PNJday(2).jpg'),
(48, 44, 'Rose Gold', '#D4A38F', 'sagaday(1).jpg'),
(49, 45, 'Classic Silver', '#D9D9D9', 'DWvong(1).jpg'),
(50, 46, 'Light Gold', '#D8B16A', 'Dojitai(1).jpg'),
(51, 47, 'Champagne Gold', '#CFAF6B', 'Dojinhan(1).jpg'),
(52, 48, 'Silver Luxe', '#DDE3E9', 'sjcvong(1).jpg'),
(53, 49, 'Brown', '#7B4B33', 'hirsch(1).jpg'),
(54, 50, 'Black', '#2F2F2F', 'hirsch(2).jpg'),
(55, 51, 'Navy', '#304C71', 'masamu(1).jpg'),
(56, 52, 'Olive', '#5E6B4A', 'masamu(2).jpg'),
(57, 53, 'Tan Brown', '#9A6B43', 'masamuVi(1).jpg'),
(58, 54, 'Classic Brown', '#7A5230', 'masamuVi(2).jpg'),
(59, 55, 'Matte Black', '#232323', 'masamuVi(3).jpg'),
(60, 56, 'Espresso', '#5B3A29', 'masamuVi(4).jpg'),
(61, 57, 'Silver White', '#E5E7EB', 'saganu(2).jpg'),
(62, 58, 'Green Steel', '#3F6B5C', 'citizen(2).jpg'),
(63, 59, 'Silver Grey', '#CFD4DA', 'Certina(1).jpg'),
(64, 60, 'Brown Silver', '#7B5B45', 'fossil(1).jpg'),
(65, 61, 'Ocean Blue', '#315C87', 'citizen(3).jpg');

INSERT INTO phuong_thuc_thanh_toan (id, ten_phuong_thuc) VALUES
(1, 'COD'),
(2, 'VNPay'),
(3, 'Chuyen khoan');

INSERT INTO phuong_thuc_van_chuyen (id, ten_phuong_thuc, phi_van_chuyen) VALUES
(1, 'Giao hang tieu chuan', 30000),
(2, 'Giao hang nhanh', 50000);

INSERT INTO ma_giam_gia (id, ma, ngay_bat_dau, ngay_ket_thuc, phan_tram_giam, trang_thai, so_luong) VALUES
(1, 'LUXORA10', '2026-01-01 00:00:00', '2026-12-31 23:59:59', 10, 'hoat_dong', 100),
(2, 'WATCH15', '2026-03-01 00:00:00', '2026-06-30 23:59:59', 15, 'hoat_dong', 50),
(3, 'VIP20', '2026-03-15 00:00:00', '2026-05-31 23:59:59', 20, 'hoat_dong', 20);

INSERT INTO don_hang (id, tong_tien, ngay_tao, trang_thai_thanh_toan, nguoi_dung_id, phuong_thuc_van_chuyen_id, phuong_thuc_thanh_toan_id, ma_giam_gia_id, ghi_chu, ho_ten, email, so_dien_thoai, dia_chi) VALUES
(1, 3181000, '2026-03-28 10:30:00', 'Hoàn thành', 2, 1, 1, 1, 'Giao gio hanh chinh', 'Nguyen Minh Anh', 'minhanh@gmail.com', '0901111111', 'Quan 1, TP.HCM'),
(2, 3940000, '2026-03-29 15:20:00', 'Đang giao', 3, 2, 2, NULL, 'Goi truoc khi giao', 'Tran Bao Chau', 'baochau@gmail.com', '0902222222', 'Hai Chau, Da Nang'),
(3, 820000, '2026-04-01 19:00:00', 'Chờ xử lý', 4, 1, 3, NULL, '', 'Le Hoang Nam', 'hoangnam@gmail.com', '0903333333', 'Nam Tu Liem, Ha Noi');

INSERT INTO chi_tiet_don_hang (id, don_hang_id, san_pham_id, bien_the_id, mau_sac_id, so_luong, gia) VALUES
(1, 1, 1, 1, 1, 1, 2890000),
(2, 2, 2, 3, 3, 1, 3690000);

INSERT INTO binh_luan (id, noi_dung, san_pham_id, nguoi_dung_id, ngay_tao) VALUES
(1, 'Mau dong ho deo len tay rat chac chan va sang.', 1, 2, '2026-03-28 11:00:00'),
(2, 'Mặt đồng hồ đẹp, màu tinh tế hơn mình nghĩ.', 30, 3, '2026-03-29 16:00:00');

INSERT INTO danh_gia (id, san_pham_id, nguoi_dung_id, diem_danh_gia, noi_dung_danh_gia, ngay_tao) VALUES
(1, 1, 2, 5, 'Hoan thien tot, deo ca ngay van thoai mai.', '2026-03-28 11:10:00'),
(2, 2, 3, 4, 'Mẫu đẹp, giao hàng nhanh.', '2026-03-29 16:10:00');

INSERT INTO san_pham_yeu_thich (id, san_pham_id, nguoi_dung_id, ngay_tao) VALUES
(1, 1, 2, '2026-03-27 09:00:00'),
(2, 2, 3, '2026-03-29 13:00:00');

INSERT INTO password_resets (id, email, otp, expires_at, used) VALUES
(1, 'minhanh@gmail.com', '123456', '2026-12-31 23:59:59', 0);

SET FOREIGN_KEY_CHECKS = 1;
