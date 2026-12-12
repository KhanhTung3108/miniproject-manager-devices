<?php
// phân trang lọc và lấy dữ liệu
$where = [];
$params = [];
$whereSQL = '';

$limit = 10;
$currentPage = isset($_GET['page']) && ctype_digit($_GET['page']) ? max(1, $_GET['page']) : 1;
$totalSuplier = getOne("SELECT COUNT(*) AS total FROM nhanvien $whereSQL", $params);
$totalRecord = (int)$totalSuplier['total'];

$totalPages = max(1, (int)ceil($totalRecord / $limit));
$currentPageNumber = min($currentPage, $totalPages);
$offset = ($currentPage - 1) * $limit;

$data = getAll("SELECT * FROM nhanvien $whereSQL LIMIT $limit OFFSET $offset", $params);

$suplierDetail = null;
if (isset($_GET['view']) && ctype_digit($_GET['view'])) {
  $suplierDetail = getOne("SELECT * FROM nhanvien WHERE MaNV = :MaNV", ["MaNV" => $_GET['view']]);
}
//xử lý thêm
if (isset($_POST['btnAdd'])) {
  $dataAdd['MaNhanSu'] = trim($_POST['MaNhanSu'] ?? '');
  $dataAdd['HoTen'] = trim($_POST['HoTen'] ?? '');
  $dataAdd['SDT'] = trim($_POST['SDT'] ?? '');
  $dataAdd['Email'] = trim($_POST['Email'] ?? '');
  $dataAdd['ChucVu'] = trim($_POST['ChucVu'] ?? '');
  $dataAdd['Status'] = trim($_POST['Status'] ?? '');

  // Số điện thoại
  if ($dataAdd['SDT'] === '') {
    $errors['SDT'] = 'Vui lòng nhập số điện thoại';
  } elseif (!preg_match('/^0[0-9]{9}$/', $dataAdd['SDT'])) {
    $errors['SDT'] = 'Số điện thoại phải có 10 số bắt đầu bằng số 0  và chỉ chứa chữ số';
  }

  // Email
  if ($dataAdd['Email'] === '') {
    $errors['Email'] = 'Vui lòng nhập email';
  } elseif (!filter_var($dataAdd['Email'], FILTER_VALIDATE_EMAIL)) {
    $errors['Email'] = 'Email không hợp lệ';
  }

  // Kiểm tra trùng số điện thoại
  if ($dataAdd['SDT'] !== '') {
    $checkSDT = getOne("SELECT MaNV FROM nhanvien WHERE SDT = :SDT", ['SDT' => $dataAdd['SDT']]);

    if ($checkSDT) {
      $errors['SDT'] = 'Số điện thoại đã tồn tại';
    }
  }

  // Kiểm tra trùng email
  if ($dataAdd['Email'] !== '') {
    $checkEmail = getOne("SELECT MaNV FROM nhanvien WHERE Email = :Email", ['Email' => $dataAdd['Email']]);

    if ($checkEmail) {
      $errors['Email'] = 'Email đã tồn tại';
    }
  }
  // Kiểm tra mã nhân sự 
  if ($dataAdd['MaNhanSu'] === '') {
    $errors['MaNhanSu'] = 'Vui lòng nhập mã nhân sự';
  } else {
    $checkMa = getOne(
      "SELECT MaNV FROM nhanvien WHERE MaNhanSu = :MaNhanSu",
      ['MaNhanSu' => $dataAdd['MaNhanSu']]
    );
    if ($checkMa) {
      $errors['MaNhanSu'] = 'Mã nhân sự đã tồn tại';
    }
  }
  //Kiểm tra họ tên
  if ($dataAdd['HoTen'] === '') {
    $errors['HoTen'] = 'Vui lòng nhập họ tên';
  } elseif (!preg_match("/^[\p{L}\s]+$/u", $dataAdd['HoTen'])) {
    $errors['HoTen'] = 'Họ tên không được chứa số hoặc ký tự đặc biệt';
  }

  if (empty($errors)) {
    $dataAdd['ChucVu'] = $dataAdd['ChucVu'] !== '' ? $dataAdd['ChucVu'] : null;
    $username = $dataAdd['MaNhanSu'];
    $tempPassword = $tempPassword = 'mktmp' . $dataAdd['SDT'];
    $hashedPassword = password_hash($tempPassword, PASSWORD_DEFAULT);
    try {
      $result = insert('nhanvien', $dataAdd);
      if ($result) {
        $idNhanVien = lastID();
        $dataUser = [
          'UserName' => $username,
          'PassWord' => $hashedPassword
        ];
        insert('users', $dataUser);
        $idTK = lastID();
        update('nhanvien', ['MaTK' => $idTK], 'MaNV = ' . (int)$idNhanVien);
      }
      $_SESSION['msg'] = $result ? 'Thêm nhà nhân viên thành công!' : 'Thêm nhà nhân viên thất bại!';
    } catch (PDOException $ex) {
      $_SESSION['msg'] = 'Thêm nhà nhân viên thất bại!';
    }
    header('Location: index.php?page=1');
    exit;
  }
}



// Xử lý sửa
if (isset($_POST['btnOpenEdit'])) {
  $idEdit = $_POST['MaNV'] ?? '';
  if (ctype_digit((string)$idEdit) && (int)$idEdit > 0) {
    $dataEdit = getOne("SELECT * FROM nhanvien WHERE MaNV = :MaNV", ['MaNV' => $idEdit]);
    $openEdit = !empty($dataEdit);
  }
}
if (isset($_POST['btnEdit'])) {
  $idEdit = $_POST['MaNV'] ?? '';

  $dataEdit['MaNhanSu'] = trim($_POST['MaNhanSu'] ?? '');
  $dataEdit['HoTen'] = trim($_POST['HoTen'] ?? '');
  $dataEdit['SDT'] = trim($_POST['SDT'] ?? '');
  $dataEdit['Email'] = trim($_POST['Email'] ?? '');
  $dataEdit['ChucVu'] = trim($_POST['ChucVu'] ?? '');
  $dataEdit['Status'] = trim($_POST['Status'] ?? '');

  // Số điện thoại
  if ($dataEdit['SDT'] === '') {
    $errors['SDT'] = 'Vui lòng nhập số điện thoại';
  } elseif (!preg_match('/^0[0-9]{9}$/', $dataEdit['SDT'])) {
    $errors['SDT'] = 'Số điện thoại phải có 10 số bắt đầu bằng số 0  và chỉ chứa chữ số';
  }

  // Email
  if ($dataEdit['Email'] === '') {
    $errors['Email'] = 'Vui lòng nhập email';
  } elseif (!filter_var($dataEdit['Email'], FILTER_VALIDATE_EMAIL)) {
    $errors['Email'] = 'Email không hợp lệ';
  }

  // Kiểm tra trùng số điện thoại
  if ($dataEdit['SDT'] !== '') {
    $checkSDT = getOne(
      "SELECT MaNV FROM nhanvien WHERE SDT = :SDT AND MaNV != :MaNV",
      ['SDT' => $dataEdit['SDT'], 'MaNV' => $idEdit]
    );

    if ($checkSDT) {
      $errors['SDT'] = 'Số điện thoại đã tồn tại';
    }
  }

  // Kiểm tra trùng email
  if ($dataEdit['Email'] !== '') {
    $checkEmail = getOne(
      "SELECT MaNV FROM nhanvien WHERE Email = :Email AND MaNV != :MaNV",
      ['Email' => $dataEdit['Email'], 'MaNV' => $idEdit]
    );

    if ($checkEmail) {
      $errors['Email'] = 'Email đã tồn tại';
    }
  }
  // Kiểm tra mã nhân sự 
  if ($dataEdit['MaNhanSu'] === '') {
    $errors['MaNhanSu'] = 'Vui lòng nhập mã nhân sự';
  } else {
    $checkMa = getOne(
      "SELECT MaNV FROM nhanvien WHERE MaNhanSu = :MaNhanSu AND MaNV != :MaNV",
      ['MaNhanSu' => $dataEdit['MaNhanSu'], 'MaNV' => $idEdit]
    );
    if ($checkMa) {
      $errors['MaNhanSu'] = 'Mã nhân sự đã tồn tại';
    }
  }
  //Kiểm tra họ tên
  if ($dataEdit['HoTen'] === '') {
    $errors['HoTen'] = 'Vui lòng nhập họ tên';
  } elseif (!preg_match("/^[\p{L}\s]+$/u", $dataEdit['HoTen'])) {
    $errors['HoTen'] = 'Họ tên không được chứa số hoặc ký tự đặc biệt';
  }

  if (empty($errors)) {
    $dataEdit['ChucVu'] = $dataEdit['ChucVu'] !== '' ? $dataEdit['ChucVu'] : null;
    try {
      $result = update('nhanvien', $dataEdit, 'MaNV = ' . (int)$idEdit);
      $_SESSION['msg'] = $result ? 'Sửa nhà nhân viên thành công!' : 'Sửa nhà nhân viên thất bại!';
    } catch (PDOException $ex) {
      $_SESSION['msg'] = 'Sửa nhà nhân viên thất bại!';
    }
    header('Location: index.php?page=1');
    exit;
  }
}
// Xử lý xóa
if (isset($_POST['btnDelete'])) {
  $id = $_POST['MaNV'] ?? '';
  $msg = 'Xóa nhân viên thất bại!';

  if (ctype_digit((string)$id) && (int)$id > 0) {
    try {
      // Kiểm tra nhân viên tồn tại và lấy tài khoản liên kết
      $employee = getOne(
        "SELECT MaNV, MaTK FROM nhanvien WHERE MaNV = :MaNV",
        ['MaNV' => $id]
      );
      if (!$employee) {
        $msg = 'Không tìm thấy nhân viên để xóa!';
      } else {
        // Xóa nhân viên trước
        $result = delete('nhanvien','MaNV = :MaNV',['MaNV' => $id]);

        if ($result) {
          // Xóa tài khoản liên kết nếu có
          if (!empty($employee['MaTK'])) {
            delete('users','MaTK = :MaTK',['MaTK' => $employee['MaTK']]);
          }
          $msg = 'Xóa nhân viên thành công!';
        } else {
          $msg = 'Xóa nhân viên thất bại!';
        }
      }
    } catch (PDOException $ex) {
      $msg = 'Không thể xóa nhân viên vì đang có dữ liệu liên quan!';
    }
  } else {
    $msg = 'Mã nhân viên không hợp lệ!';
  }

  $_SESSION['msg'] = $msg;
  header('Location: index.php');
  exit;
}
