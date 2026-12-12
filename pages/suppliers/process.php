<?php
// phân trang lọc và lấy dữ liệu
$where = [];
$params = [];
$whereSQL = '';

$limit = 10;
$currentPage = isset($_GET['page']) && ctype_digit($_GET['page']) ? max(1, $_GET['page']) : 1;
$totalSuplier = getOne("SELECT COUNT(*) AS total FROM nhacungcap $whereSQL", $params);
$totalRecord = (int)$totalSuplier['total'];

$totalPages = max(1, (int)ceil($totalRecord / $limit));
$currentPageNumber = min($currentPage, $totalPages);
$offset = ($currentPage - 1) * $limit;

$data = getAll("SELECT * FROM nhacungcap $whereSQL LIMIT $limit OFFSET $offset", $params);

$suplierDetail = null;
if (isset($_GET['view']) && ctype_digit($_GET['view'])) {
  $suplierDetail = getOne("SELECT * FROM nhacungcap WHERE MaNCC = :MaNCC", ["MaNCC" => $_GET['view']]);
}


// Xử lý thêm 
if (isset($_POST['btnAdd'])) {
  $dataAdd['TenNCC'] = trim($_POST['TenNCC'] ?? '');
  $dataAdd['SDT'] = trim($_POST['SDT'] ?? '');
  $dataAdd['Email'] = trim($_POST['Email'] ?? '');
  $dataAdd['DiaChi'] = trim($_POST['DiaChi'] ?? '');
  $dataAdd['MoTa'] = trim($_POST['MoTa'] ?? '');

  // Tên nhà cung cấp
  if ($dataAdd['TenNCC'] === '') {
    $errors['TenNCC'] = 'Vui lòng nhập tên nhà cung cấp';
  }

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

  // Địa chỉ
  if ($dataAdd['DiaChi'] === '') {
    $errors['DiaChi'] = 'Vui lòng nhập địa chỉ';
  }

  // Kiểm tra trùng số điện thoại
  if ($dataAdd['SDT'] !== '') {
    $checkSDT = getOne("SELECT MaNCC FROM nhacungcap WHERE SDT = :SDT", ['SDT' => $dataAdd['SDT']]);

    if ($checkSDT) {
      $errors['SDT'] = 'Số điện thoại đã tồn tại';
    }
  }

  // Kiểm tra trùng email
  if ($dataAdd['Email'] !== '') {
    $checkEmail = getOne("SELECT MaNCC FROM nhacungcap WHERE Email = :Email", ['Email' => $dataAdd['Email']]);

    if ($checkEmail) {
      $errors['Email'] = 'Email đã tồn tại';
    }
  }

  // Kiểm tra trùng tên nhà cung cấp
  if ($dataAdd['TenNCC'] !== '') {
    $checkTenNCC = getOne(
      "SELECT MaNCC FROM nhacungcap WHERE TenNCC = :ten",
      ['ten' => $dataAdd['TenNCC']]
    );

    if ($checkTenNCC) {
      $errors['TenNCC'] = 'Tên nhà cung cấp đã tồn tại';
    }
  }
  if (empty($errors)) {
    $dataAdd['MoTa'] = $dataAdd['MoTa'] !== '' ? $dataAdd['MoTa'] : null;

    try {
      $result = insert('nhacungcap', $dataAdd);
      $_SESSION['msg'] = $result ? 'Thêm nhà cung cấp thành công!' : 'Thêm nhà cung cấp thất bại!';
    } catch (PDOException $ex) {
      $_SESSION['msg'] = 'Thêm nhà cung cấp thất bại!';
    }
    header('Location: index.php?page=1');
    exit;
  }
}
// Xử lý sửa
if (isset($_POST['btnOpenEdit'])) {
  $idEdit = $_POST['MaNCC'] ?? '';
  if (ctype_digit((string)$idEdit) && (int)$idEdit > 0) {
    $dataEdit = getOne("SELECT * FROM nhacungcap WHERE MaNCC = :MaNCC", ['MaNCC' => $idEdit]);
    $openEdit = !empty($dataEdit);
  }
}
if (isset($_POST['btnEdit'])) {
  $idEdit = $_POST['MaNCC'] ?? '';
  $dataEdit['TenNCC'] = trim($_POST['TenNCC'] ?? '');
  $dataEdit['SDT'] = trim($_POST['SDT'] ?? '');
  $dataEdit['Email'] = trim($_POST['Email'] ?? '');
  $dataEdit['DiaChi'] = trim($_POST['DiaChi'] ?? '');
  $dataEdit['MoTa'] = trim($_POST['MoTa'] ?? '');

  // Tên nhà cung cấp
  if ($dataEdit['TenNCC'] === '') {
    $errors['TenNCC'] = 'Vui lòng nhập tên nhà cung cấp';
  }

  // Số điện thoại
  if ($dataEdit['SDT'] === '') {
    $errors['SDT'] = 'Vui lòng nhập số điện thoại';
  } elseif (!preg_match('/^0[0-9]{9}+$/', $dataEdit['SDT'])) {
    $errors['SDT'] = 'Số điện thoại phải có 10 số bắt đầu bằng số 0  và chỉ chứa chữ số';
  }

  // Email
  if ($dataEdit['Email'] === '') {
    $errors['Email'] = 'Vui lòng nhập email';
  } elseif (!filter_var($dataEdit['Email'], FILTER_VALIDATE_EMAIL)) {
    $errors['Email'] = 'Email không hợp lệ';
  }

  // Địa chỉ
  if ($dataEdit['DiaChi'] === '') {
    $errors['DiaChi'] = 'Vui lòng nhập địa chỉ';
  }

  // Kiểm tra trùng số điện thoại
  if ($dataEdit['SDT'] !== '') {
    $checkSDT = getOne("SELECT MaNCC FROM nhacungcap WHERE SDT = :SDT AND MaNCC != :MaNCC", ['SDT' => $dataEdit['SDT'], 'MaNCC' => $idEdit]);

    if ($checkSDT) {
      $errors['SDT'] = 'Số điện thoại đã tồn tại';
    }
  }

  // Kiểm tra trùng email
  if ($dataEdit['Email'] !== '') {
    $checkEmail = getOne("SELECT MaNCC FROM nhacungcap WHERE Email = :Email AND MaNCC != :MaNCC", ['Email' => $dataEdit['Email'], 'MaNCC' => $idEdit]);

    if ($checkEmail) {
      $errors['Email'] = 'Email đã tồn tại';
    }
  }

  // Kiểm tra trùng tên nhà cung cấp
  if ($dataEdit['TenNCC'] !== '') {
    $checkTenNCC = getOne(
      "SELECT MaNCC FROM nhacungcap WHERE TenNCC = :ten AND MaNCC != :MaNCC",
      ['ten' => $dataEdit['TenNCC'], 'MaNCC' => $idEdit]
    );

    if ($checkTenNCC) {
      $errors['TenNCC'] = 'Tên nhà cung cấp đã tồn tại';
    }
  }
  if (empty($errors)) {
    $dataEdit['MoTa'] = $dataEdit['MoTa'] !== '' ? $dataEdit['MoTa'] : null;

    try {
      $result = update('nhacungcap', $dataEdit, 'MaNCC = ' . (int)$idEdit);
      $_SESSION['msg'] = $result ? 'Sửa nhà cung cấp thành công!' : 'Sửa nhà cung cấp thất bại!';
    } catch (PDOException $ex) {
      $_SESSION['msg'] = 'Sửa nhà cung cấp thất bại!';
    }
    header('Location: index.php?page=1');
    exit;
  }
}
// Xử lý xóa
if (isset($_POST['btnDelete'])) {
  $id = $_POST['MaNCC'] ?? '';
  $msg = 'Xóa nhà cung cấp thất bại!';

  if (ctype_digit((string)$id) && (int)$id > 0) {
    try {
      $checkCategory = getOne("SELECT MaNCC FROM nhacungcap WHERE MaNCC = :MaNCC", ['MaNCC' => $id]);
      if (!$checkCategory) {
        $msg = 'Không tìm thấy nhà cung cấp để xóa!';
      } else {
        $checkDevice = getOne("SELECT MaTB FROM thietbi WHERE MaNCC = :MaNCC", ['MaNCC' => $id]);
        if ($checkDevice) {
          $msg = 'Không thể xóa nhà cung cấp vì đang được dùng ở bảng thiết bị';
        } else {
          $result = delete('nhacungcap', 'MaNCC = :MaNCC', ['MaNCC' => $id]);

          $msg = $result ? 'Xóa nhà cung cấp thành công!' : 'Xóa nhà cung cấp thất bại!';
        }
      }
    } catch (PDOException $ex) {
      $msg = 'Không thể xóa, nhà cung cấp có thể đang có dữ liệu liên quan!';
    }
  } else {
    $msg = 'Mã nhà cung cấp không hợp lệ!';
  }

  $_SESSION['msg'] = $msg;
  header('Location: index.php');
  exit;
}
