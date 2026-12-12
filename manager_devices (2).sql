-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 12, 2026 at 06:47 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `manager_devices`
--

-- --------------------------------------------------------

--
-- Table structure for table `danhmuc`
--

CREATE TABLE `danhmuc` (
  `MaDanhMuc` int NOT NULL,
  `TenDanhMuc` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `MoTa` text COLLATE utf8mb4_unicode_ci,
  `NgayTao` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `danhmuc`
--

INSERT INTO `danhmuc` (`MaDanhMuc`, `TenDanhMuc`, `MoTa`, `NgayTao`) VALUES
(1, 'Laptop', 'May tinh xach tay', '2026-12-07 07:49:04'),
(2, 'May tinh de ban', 'May tinh de ban va linh kien', '2026-12-07 07:49:04'),
(3, 'Man hinh', 'Man hinh may tinh', '2026-12-07 07:49:04'),
(4, 'Thiet bi ngoai vi', 'Chuot, ban phim, tai nghe', '2026-12-07 07:49:04'),
(5, 'Thiet bi van phong', 'May in va thiet bi van phong', '2026-12-07 07:49:04'),
(22, 'Thiết bị trình chiếu', '- Thiết bị trình chiếu', '2026-12-10 17:45:36');

-- --------------------------------------------------------

--
-- Table structure for table `lichsubaotri`
--

CREATE TABLE `lichsubaotri` (
  `MaBaoTri` int NOT NULL,
  `MaTB` int NOT NULL,
  `NguoiBaoHong` int DEFAULT NULL,
  `NguoiXuLy` int DEFAULT NULL,
  `LoaiBaoTri` enum('sua_chua','bao_duong') COLLATE utf8mb4_unicode_ci NOT NULL,
  `NoiDung` text COLLATE utf8mb4_unicode_ci,
  `NgayBaoTri` date NOT NULL,
  `NgayHoanThanh` date DEFAULT NULL,
  `ChiPhi` decimal(15,2) DEFAULT '0.00',
  `TrangThai` enum('cho_xu_ly','dang_xu_ly','hoan_thanh') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cho_xu_ly',
  `KetQua` text COLLATE utf8mb4_unicode_ci,
  `NgayTao` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lichsubaotri`
--

INSERT INTO `lichsubaotri` (`MaBaoTri`, `MaTB`, `NguoiBaoHong`, `NguoiXuLy`, `LoaiBaoTri`, `NoiDung`, `NgayBaoTri`, `NgayHoanThanh`, `ChiPhi`, `TrangThai`, `KetQua`, `NgayTao`) VALUES
(2, 7, 2, 1, 'bao_duong', 'Ve sinh va kiem tra ban phim', '2026-11-07', '2026-11-08', 250000.00, 'hoan_thanh', 'Da ve sinh va hoat dong binh thuong', '2026-12-07 07:49:04'),
(5, 25, 6, 1, 'sua_chua', 'ass', '2026-12-11', '2026-12-18', 0.00, 'hoan_thanh', NULL, '2026-12-11 17:47:46'),
(8, 38, NULL, NULL, 'sua_chua', 'ss', '2026-12-11', '2026-12-13', 0.00, 'hoan_thanh', NULL, '2026-12-11 18:40:15');

-- --------------------------------------------------------

--
-- Table structure for table `nhacungcap`
--

CREATE TABLE `nhacungcap` (
  `MaNCC` int NOT NULL,
  `TenNCC` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `SDT` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Email` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `DiaChi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `MoTa` text COLLATE utf8mb4_unicode_ci,
  `NgayTao` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `nhacungcap`
--

INSERT INTO `nhacungcap` (`MaNCC`, `TenNCC`, `SDT`, `Email`, `DiaChi`, `MoTa`, `NgayTao`) VALUES
(1, 'Cong ty TNHH Dell Viet Nam', '02435556666', 'contact@dell.com', 'Ha Noi', 'Nha cung cap may tinh Dell', '2026-12-07 07:49:04'),
(2, 'Cong ty TNHH HP Viet Nam', '02436667777', 'contact@hp.com', 'Ha Noi', 'Nha cung cap thiet bi HP', '2026-12-07 07:49:04'),
(3, 'Cong ty Logitech Viet Nam', '02437778888', 'contact@logitech.com', 'Ha Noi', 'Nha cung cap thiet bi ngoai vi', '2026-12-07 07:49:04'),
(6, 'Công ty TNHH Công nghệ FPT', '0987654321', 'contact@fpt.com.vn', 'Hà Nội', 'Cung cấp máy tính, laptop, thiết bị văn phòng và giải pháp công nghệ thông tin.', '2026-12-10 17:46:16');

-- --------------------------------------------------------

--
-- Table structure for table `nhanvien`
--

CREATE TABLE `nhanvien` (
  `MaNV` int NOT NULL,
  `MaTK` int DEFAULT NULL,
  `MaNhanSu` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `HoTen` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Email` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `SDT` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ChucVu` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Status` enum('dang_lam','da_nghi') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'dang_lam',
  `NgayTao` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `nhanvien`
--

INSERT INTO `nhanvien` (`MaNV`, `MaTK`, `MaNhanSu`, `HoTen`, `Email`, `SDT`, `ChucVu`, `Status`, `NgayTao`) VALUES
(1, 1, 'NS001', 'Nguyen Van Admin', 'admin@company.com', '0988111222', 'Kỹ thuật viên', 'da_nghi', '2026-12-07 07:49:04'),
(2, 2, 'NS002', 'Nguyen Van A', 'vana@company.com', '0988222333', 'Kỹ thuật viên', 'dang_lam', '2026-12-07 07:49:04'),
(3, 3, 'NS003', 'Tran Thi B', 'thib@company.com', '0988333444', 'Nhân viên kế toán', 'dang_lam', '2026-12-07 07:49:04'),
(4, 4, 'NS004', 'Le Van C', 'vanc@company.com', '0988444555', 'Nhân viên Marketing', 'dang_lam', '2026-12-07 07:49:04'),
(8, 6, 'NS0099', 'Khanh Tung', 'nguyenbakhan@gmail.com', '0816962824', 'Phó giám đốc', 'dang_lam', '2026-12-11 14:52:18');

-- --------------------------------------------------------

--
-- Table structure for table `thietbi`
--

CREATE TABLE `thietbi` (
  `MaTB` int NOT NULL,
  `MaDanhMuc` int NOT NULL,
  `MaNCC` int DEFAULT NULL,
  `MaTaiSan` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `TenThietBi` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ThuongHieu` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Model` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `SoSerial` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `NgayMua` date DEFAULT NULL,
  `GiaMua` decimal(15,2) DEFAULT NULL,
  `HanBaoHanh` date DEFAULT NULL,
  `HinhAnh` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `MoTa` text COLLATE utf8mb4_unicode_ci,
  `TrangThai` enum('co_san','bao_tri','hong','da_thanh_ly') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'co_san',
  `NgayTao` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `thietbi`
--

INSERT INTO `thietbi` (`MaTB`, `MaDanhMuc`, `MaNCC`, `MaTaiSan`, `TenThietBi`, `ThuongHieu`, `Model`, `SoSerial`, `NgayMua`, `GiaMua`, `HanBaoHanh`, `HinhAnh`, `MoTa`, `TrangThai`, `NgayTao`) VALUES
(1, 1, 1, 'TB001', 'Laptop Dell Latitude 5440', 'Dell', 'Latitude 5440', 'DELL5440001', '2025-01-10', 22000000.00, '2028-01-10', NULL, 'Laptop cap cho nhan vien IT', 'co_san', '2026-12-07 07:49:04'),
(2, 4, 3, 'TB002', 'Chuot Logitech M650', 'Logitech', 'M650', 'LOGI650001', '2025-02-15', 650000.00, '2027-02-15', NULL, 'Chuot khong day', 'co_san', '2026-12-07 07:49:04'),
(3, 1, 2, 'TB003', 'Laptop HP ProBook 440', 'HP', 'ProBook 440', 'HP440001', '2025-03-20', 18500000.00, '2028-03-20', NULL, 'Laptop danh cho nhan vien', 'co_san', '2026-12-07 07:49:04'),
(4, 3, 2, 'TB004', 'Man hinh HP 24 inch', 'HP', 'M24f', 'HPM240001', '2024-06-10', 3500000.00, '2026-06-10', NULL, 'Man hinh dang can sua chua', 'co_san', '2026-12-07 07:49:04'),
(5, 5, 2, 'TB005', 'May in HP LaserJet', 'HP', 'LaserJet Pro', 'HPLJ001', '2024-08-15', 5500000.00, '2026-08-15', NULL, 'May in van phong', 'co_san', '2026-12-07 07:49:04'),
(6, 2, 1, 'TB006', 'May tinh Dell OptiPlex', 'Dell', 'OptiPlex 7010', 'DELL7010001', '2023-01-10', 16000000.00, '2026-01-10', NULL, 'May tinh da thanh ly', 'da_thanh_ly', '2026-12-07 07:49:04'),
(7, 4, 3, 'TB007', 'Ban phim Logitech K380', 'Logitech', 'K380', 'LOGIK380001', '2025-05-10', 850000.00, '2027-05-10', NULL, 'Ban phim Bluetooth', 'co_san', '2026-12-07 07:49:04'),
(12, 1, 1, 'TB-TEST-001', 'Laptop Dell Latitude 5420', 'Dell', 'Latitude 5420', 'SN-TEST-001', '2025-01-10', 15000000.00, '2028-01-10', NULL, 'Laptop văn phòng', 'co_san', '2026-12-09 04:02:34'),
(13, 1, 1, 'TB-TEST-002', 'Laptop Dell Latitude 5430', 'Dell', 'Latitude 5430', 'SN-TEST-002', '2025-02-15', 17000000.00, '2028-02-15', NULL, 'Laptop nhân viên', 'co_san', '2026-12-09 04:02:34'),
(14, 1, 1, 'TB-TEST-003', 'Laptop HP ProBook 440', 'HP', 'ProBook 440', 'SN-TEST-003', '2025-03-20', 16000000.00, '2028-03-20', NULL, 'Laptop văn phòng', 'co_san', '2026-12-09 04:02:34'),
(15, 1, 1, 'TB-TEST-004', 'Laptop Lenovo ThinkPad E14', 'Lenovo', 'ThinkPad E14', 'SN-TEST-004', '2025-04-12', 18000000.00, '2028-04-12', NULL, 'Laptop làm việc', 'co_san', '2026-12-09 04:02:34'),
(16, 1, 1, 'TB-TEST-005', 'Laptop Asus Vivobook', 'Asus', 'Vivobook 15', 'SN-TEST-005', '2025-05-18', 14000000.00, '2028-05-18', NULL, 'Laptop văn phòng', 'co_san', '2026-12-09 04:02:34'),
(17, 2, 1, 'TB-TEST-006', 'Màn hình Dell 24 inch', 'Dell', 'P2422H', 'SN-TEST-006', '2025-01-12', 4500000.00, '2028-01-12', NULL, 'Màn hình máy tính', 'co_san', '2026-12-09 04:02:34'),
(18, 2, 1, 'TB-TEST-007', 'Màn hình LG 27 inch', 'LG', '27MP400', 'SN-TEST-007', '2025-02-10', 5200000.00, '2028-02-10', NULL, 'Màn hình văn phòng', 'co_san', '2026-12-09 04:02:34'),
(19, 2, 1, 'TB-TEST-008', 'Màn hình Samsung 24 inch', 'Samsung', 'S24R350', 'SN-TEST-008', '2025-03-11', 3800000.00, '2028-03-11', NULL, 'Màn hình máy tính', 'co_san', '2026-12-09 04:02:34'),
(20, 2, 1, 'TB-TEST-009', 'Màn hình Asus 27 inch', 'Asus', 'VA27EHE', 'SN-TEST-009', '2025-04-15', 4900000.00, '2028-04-15', NULL, 'Màn hình làm việc', 'hong', '2026-12-09 04:02:34'),
(21, 2, 1, 'TB-TEST-010', 'Màn hình Acer 24 inch', 'Acer', 'SA240Y', 'SN-TEST-010', '2025-05-20', 3500000.00, '2028-05-20', NULL, 'Màn hình văn phòng', 'co_san', '2026-12-09 04:02:34'),
(22, 3, 1, 'TB-TEST-011', 'Bàn phím Logitech K120', 'Logitech', 'K120', 'SN-TEST-011', '2025-01-05', 250000.00, '2027-01-05', NULL, 'Bàn phím có dây', 'co_san', '2026-12-09 04:02:34'),
(23, 3, 1, 'TB-TEST-012', 'Bàn phím DareU EK87', 'DareU', 'EK87', 'SN-TEST-012', '2025-02-05', 650000.00, '2027-02-05', NULL, 'Bàn phím cơ', 'co_san', '2026-12-09 04:02:34'),
(24, 3, 1, 'TB-TEST-013', 'Bàn phím Logitech K380', 'Logitech', 'K380', 'SN-TEST-013', '2025-03-05', 750000.00, '2027-03-05', NULL, 'Bàn phím không dây', 'co_san', '2026-12-09 04:02:34'),
(25, 3, 1, 'TB-TEST-014', 'Bàn phím Corsair K55', 'Corsair', 'K55', 'SN-TEST-014', '2025-04-05', 1200000.00, '2027-04-05', NULL, 'Bàn phím gaming', 'co_san', '2026-12-09 04:02:34'),
(26, 3, 1, 'TB-TEST-015', 'Bàn phím Rapoo E1050', 'Rapoo', 'E1050', 'SN-TEST-015', '2025-05-05', 350000.00, '2027-05-05', NULL, 'Bàn phím văn phòng', 'co_san', '2026-12-09 04:02:34'),
(28, 4, 1, 'TB-TEST-017', 'Chuột Logitech M331', 'Logitech', 'M331', 'SN-TEST-017', '2025-02-08', 450000.00, '2027-02-08', NULL, 'Chuột không dây', 'co_san', '2026-12-09 04:02:34'),
(30, 4, 1, 'TB-TEST-019', 'Chuột DareU EM908', 'DareU', 'EM908', 'SN-TEST-019', '2025-04-08', 400000.00, '2027-04-08', NULL, 'Chuột máy tính', 'hong', '2026-12-09 04:02:34'),
(31, 4, 1, 'TB-TEST-020', 'Chuột Microsoft Basic', 'Microsoft', 'Basic Optical', 'SN-TEST-020', '2025-05-08', 200000.00, '2027-05-08', NULL, 'Chuột văn phòng', 'co_san', '2026-12-09 04:02:34'),
(32, 1, 1, 'TB-TEST-021', 'Laptop Acer Aspire 5', 'Acer', 'Aspire 5', 'SN-TEST-021', '2025-06-10', 13500000.00, '2028-06-10', NULL, 'Laptop văn phòng', 'co_san', '2026-12-09 04:02:34'),
(33, 1, 1, 'TB-TEST-022', 'Laptop MSI Modern 14', 'MSI', 'Modern 14', 'SN-TEST-022', '2025-06-15', 16500000.00, '2028-06-15', NULL, 'Laptop làm việc', 'co_san', '2026-12-09 04:02:34'),
(34, 2, 1, 'TB-TEST-023', 'Màn hình ViewSonic 24 inch', 'ViewSonic', 'VA2432', 'SN-TEST-023', '2025-06-20', 3200000.00, '2028-06-20', NULL, 'Màn hình máy tính', 'co_san', '2026-12-09 04:02:34'),
(35, 2, 1, 'TB-TEST-024', 'Màn hình Philips 27 inch', 'Philips', '271V8', 'SN-TEST-024', '2025-07-01', 4100000.00, '2028-07-01', NULL, 'Màn hình văn phòng', 'co_san', '2026-12-09 04:02:34'),
(36, 3, 1, 'TB-TEST-025', 'Bàn phím Akko 3087', 'Akko', '3087', 'SN-TEST-025', '2025-07-05', 1500000.00, '2027-07-05', NULL, 'Bàn phím cơ', 'co_san', '2026-12-09 04:02:34'),
(37, 4, 1, 'TB-TEST-026', 'Chuột Logitech G102', 'Logitech', 'G102', 'SN-TEST-026', '2025-07-10', 350000.00, '2027-07-10', NULL, 'Chuột gaming', 'co_san', '2026-12-09 04:02:34'),
(38, 1, 1, 'TB-TEST-027', 'Laptop HP EliteBook 840', 'HP', 'EliteBook 840', 'SN-TEST-027', '2025-08-01', 22000000.00, '2028-08-01', NULL, 'Laptop cao cấp', 'co_san', '2026-12-09 04:02:34'),
(39, 2, 1, 'TB-TEST-028', 'Màn hình Gigabyte 27 inch', 'Gigabyte', 'G27F', 'SN-TEST-028', '2025-08-05', 6500000.00, '2028-08-05', NULL, 'Màn hình gaming', 'co_san', '2026-12-09 04:02:34'),
(40, 3, 1, 'TB-TEST-029', 'Bàn phím Keychron K2', 'Keychron', 'K2', 'SN-TEST-029', '2025-08-10', 1800000.00, '2027-08-10', NULL, 'Bàn phím không dây', 'co_san', '2026-12-09 04:02:34');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `MaTK` int NOT NULL,
  `UserName` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `PassWord` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Role` enum('admin','employee') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'employee',
  `Status` enum('active','inactive') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `NgayTao` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`MaTK`, `UserName`, `PassWord`, `Role`, `Status`, `NgayTao`) VALUES
(1, 'admin01', '$2y$12$QuxZ4p0g2tNxoukd1Wvbeed8JCbpzWFpZ68yucs4aWDDM4DwYw1du', 'admin', 'active', '2026-12-07 07:49:04'),
(2, 'nguyenvana', '$2y$12$io6vnAVKp1SmB1xyYVfVS.wHI1.dJihYH9lptInrfpdgOyoPfFI7G', 'employee', 'active', '2026-12-07 07:49:04'),
(3, 'tranthib', '$2y$12$io6vnAVKp1SmB1xyYVfVS.wHI1.dJihYH9lptInrfpdgOyoPfFI7G', 'employee', 'active', '2026-12-07 07:49:04'),
(4, 'levanc', '$2y$12$io6vnAVKp1SmB1xyYVfVS.wHI1.dJihYH9lptInrfpdgOyoPfFI7G', 'employee', 'active', '2026-12-07 07:49:04'),
(6, 'NS0099', '$2y$10$NdSgmTzOrw4GcvmBb4rBYuB/WpAWnsc3JQTglnah3ZxVSfGrX..gK', 'employee', 'active', '2026-12-11 14:52:18');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `danhmuc`
--
ALTER TABLE `danhmuc`
  ADD PRIMARY KEY (`MaDanhMuc`),
  ADD UNIQUE KEY `TenDanhMuc` (`TenDanhMuc`);

--
-- Indexes for table `lichsubaotri`
--
ALTER TABLE `lichsubaotri`
  ADD PRIMARY KEY (`MaBaoTri`),
  ADD KEY `fk_LichSuBaoTri_NguoiBaoHong` (`NguoiBaoHong`),
  ADD KEY `fk_LichSuBaoTri_NguoiXuLy` (`NguoiXuLy`),
  ADD KEY `idx_LichSuBaoTri_MaTB` (`MaTB`),
  ADD KEY `idx_LichSuBaoTri_TrangThai` (`TrangThai`);

--
-- Indexes for table `nhacungcap`
--
ALTER TABLE `nhacungcap`
  ADD PRIMARY KEY (`MaNCC`);

--
-- Indexes for table `nhanvien`
--
ALTER TABLE `nhanvien`
  ADD PRIMARY KEY (`MaNV`),
  ADD UNIQUE KEY `MaTK` (`MaTK`),
  ADD UNIQUE KEY `MaNhanSu` (`MaNhanSu`);

--
-- Indexes for table `thietbi`
--
ALTER TABLE `thietbi`
  ADD PRIMARY KEY (`MaTB`),
  ADD UNIQUE KEY `MaTaiSan` (`MaTaiSan`),
  ADD UNIQUE KEY `SoSerial` (`SoSerial`),
  ADD KEY `fk_ThietBi_DanhMuc` (`MaDanhMuc`),
  ADD KEY `fk_ThietBi_NhaCungCap` (`MaNCC`),
  ADD KEY `idx_ThietBi_TrangThai` (`TrangThai`),
  ADD KEY `idx_ThietBi_TenThietBi` (`TenThietBi`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`MaTK`),
  ADD UNIQUE KEY `UserName` (`UserName`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `danhmuc`
--
ALTER TABLE `danhmuc`
  MODIFY `MaDanhMuc` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `lichsubaotri`
--
ALTER TABLE `lichsubaotri`
  MODIFY `MaBaoTri` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `nhacungcap`
--
ALTER TABLE `nhacungcap`
  MODIFY `MaNCC` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `nhanvien`
--
ALTER TABLE `nhanvien`
  MODIFY `MaNV` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `thietbi`
--
ALTER TABLE `thietbi`
  MODIFY `MaTB` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `MaTK` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `lichsubaotri`
--
ALTER TABLE `lichsubaotri`
  ADD CONSTRAINT `fk_LichSuBaoTri_NguoiBaoHong` FOREIGN KEY (`NguoiBaoHong`) REFERENCES `users` (`MaTK`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_LichSuBaoTri_NguoiXuLy` FOREIGN KEY (`NguoiXuLy`) REFERENCES `users` (`MaTK`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_LichSuBaoTri_ThietBi` FOREIGN KEY (`MaTB`) REFERENCES `thietbi` (`MaTB`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `nhanvien`
--
ALTER TABLE `nhanvien`
  ADD CONSTRAINT `fk_NhanVien_Users` FOREIGN KEY (`MaTK`) REFERENCES `users` (`MaTK`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `thietbi`
--
ALTER TABLE `thietbi`
  ADD CONSTRAINT `fk_ThietBi_DanhMuc` FOREIGN KEY (`MaDanhMuc`) REFERENCES `danhmuc` (`MaDanhMuc`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ThietBi_NhaCungCap` FOREIGN KEY (`MaNCC`) REFERENCES `nhacungcap` (`MaNCC`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
