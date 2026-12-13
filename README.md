# PHP Device Manager

**PHP Device Manager** là hệ thống quản lý thiết bị nội bộ, được xây dựng bằng PHP thuần và MySQL. Hệ thống hỗ trợ quản lý thông tin thiết bị, danh mục, nhà cung cấp, nhân viên và quá trình bảo trì thiết bị.

## 1. Công nghệ sử dụng

- **Backend:** PHP
- **Database:** MySQL
- **Database Connection:** PDO
- **Frontend:** HTML5, CSS3, JavaScript, Bootstrap 5
- **Template:** AdminLTE 4
- **Development Environment:** Laragon

## 2. Chức năng chính

### Quản lý thiết bị
- Thêm, sửa, xóa và xem chi tiết thiết bị.
- Quản lý mã tài sản, tên thiết bị, model, serial và thương hiệu.
- Tìm kiếm, lọc và phân trang thiết bị.
- Theo dõi trạng thái thiết bị.

### Quản lý danh mục và nhà cung cấp
- Quản lý danh mục thiết bị.
- Quản lý thông tin nhà cung cấp.
- Thực hiện các thao tác CRUD.

### Quản lý nhân viên
- Quản lý thông tin nhân viên.
- Liên kết tài khoản người dùng.
- Quản lý trạng thái hoạt động của tài khoản.

### Quản lý bảo trì
- Tạo và quản lý phiếu bảo trì thiết bị.
- Phân công người xử lý.
- Theo dõi loại bảo trì, chi phí và kết quả.
- Quản lý trạng thái: Chờ xử lý, Đang xử lý, Hoàn thành.
- Đồng bộ trạng thái thiết bị với quá trình bảo trì.

## 3. Mục tiêu dự án

Thực hành và củng cố kiến thức về PHP thuần, PDO, MySQL và xây dựng ứng dụng web quản lý dữ liệu với các chức năng CRUD.

## 4. Hướng dẫn cài đặt và chạy dự án

### Yêu cầu môi trường
- Cài đặt [Laragon](https://laragon.org/download/).
- PHP 8.x.
- MySQL.
- Trình duyệt web.

### Bước 1: Clone dự án

Mở Terminal và chạy lệnh:

```bash
git clone https://github.com/KhanhTung3108/miniproject-manager-devices.git
```

### Bước 2: Đưa dự án vào Laragon

Di chuyển thư mục `manager_devices` vào:

```text
C:\laragon\www\php\
```

### Bước 3: Tạo cơ sở dữ liệu

1. Khởi động Laragon.
2. Mở phpMyAdmin hoặc MySQL Workbench.
3. Tạo database theo tên trong file cấu hình dự án.
4. Import file SQL được cung cấp trong thư mục `database/`.

### Bước 4: Cấu hình kết nối database

Mở file cấu hình kết nối database và cập nhật thông tin MySQL:

```php

$host = 'localhost';
$dbname = 'manager_devices';
$username = 'root';
$password = '';
```

*Lưu ý: Điều chỉnh tên database, username và password theo môi trường máy tính của bạn.*

### Bước 5: Chạy dự án

Khởi động Apache và MySQL trong Laragon, sau đó truy cập:

```text
http://localhost/php/manager_devices/
```
