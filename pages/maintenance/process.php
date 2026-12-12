<?php
// phân trang, lọc và lấy dữ liệu
$where = [];
$params = [];
$whereSQL = '';

$limit = 10;
$currentPage = isset($_GET['page']) && ctype_digit($_GET['page']) ? max(1, (int)$_GET['page']) : 1;

$totalMaintenance = getOne("SELECT COUNT(*) AS total FROM lichsubaotri");
$totalRecord = (int)$totalMaintenance['total'];

$totalPages = max(1, (int)ceil($totalRecord / $limit));
$currentPageNumber = min($currentPage, $totalPages);
$offset = ($currentPageNumber - 1) * $limit;

$data = getAll("
    SELECT
        bt.MaBaoTri,
        bt.MaTB,
        tb.MaTaiSan,
        tb.TenThietBi,
        bt.NguoiBaoHong,
        nv1.HoTen AS TenNguoiBaoHong,
        bt.NguoiXuLy,
        nv2.HoTen AS TenNguoiXuLy,
        bt.LoaiBaoTri,
        bt.NoiDung,
        bt.NgayBaoTri,
        bt.NgayHoanThanh,
        bt.ChiPhi,
        bt.TrangThai,
        bt.KetQua,
        bt.NgayTao
    FROM lichsubaotri bt
    INNER JOIN thietbi tb ON bt.MaTB = tb.MaTB
    LEFT JOIN users u1 ON bt.NguoiBaoHong = u1.MaTK
    LEFT JOIN nhanvien nv1 ON u1.MaTK = nv1.MaTK
    LEFT JOIN users u2 ON bt.NguoiXuLy = u2.MaTK
    LEFT JOIN nhanvien nv2 ON u2.MaTK = nv2.MaTK
    ORDER BY bt.NgayTao DESC
    LIMIT $limit OFFSET $offset
");

$maintenanceDetail = null;
if (isset($_GET['view']) && ctype_digit($_GET['view'])) {
  $maintenanceDetail = getOne("
        SELECT
            bt.*,
            tb.MaTaiSan,
            tb.TenThietBi,
            nv1.HoTen AS TenNguoiBaoHong,
            nv2.HoTen AS TenNguoiXuLy
        FROM lichsubaotri bt
        INNER JOIN thietbi tb ON bt.MaTB = tb.MaTB
        LEFT JOIN users u1 ON bt.NguoiBaoHong = u1.MaTK
        LEFT JOIN nhanvien nv1 ON u1.MaTK = nv1.MaTK
        LEFT JOIN users u2 ON bt.NguoiXuLy = u2.MaTK
        LEFT JOIN nhanvien nv2 ON u2.MaTK = nv2.MaTK
        WHERE bt.MaBaoTri = :MaBaoTri
    ", ["MaBaoTri" => $_GET['view']]);
}

// Xử lý thêm
if (isset($_POST['btnAdd'])) {

  $dataAdd['MaTB'] = trim($_POST['MaTB'] ?? '');
  $dataAdd['NguoiBaoHong'] = trim($_POST['NguoiBaoHong'] ?? '');
  $dataAdd['NguoiXuLy'] = trim($_POST['NguoiXuLy'] ?? '');
  $dataAdd['LoaiBaoTri'] = trim($_POST['LoaiBaoTri'] ?? '');
  $dataAdd['NoiDung'] = trim($_POST['NoiDung'] ?? '');
  $dataAdd['NgayBaoTri'] = trim($_POST['NgayBaoTri'] ?? '');
  $dataAdd['NgayHoanThanh'] = trim($_POST['NgayHoanThanh'] ?? '');
  $dataAdd['ChiPhi'] = trim($_POST['ChiPhi'] ?? '0');
  $dataAdd['TrangThai'] = trim($_POST['TrangThai'] ?? 'cho_xu_ly');
  $dataAdd['KetQua'] = trim($_POST['KetQua'] ?? '');

  // Kiểm tra thiết bị
  if ($dataAdd['MaTB'] === '') {
    $errors['MaTB'] = 'Vui lòng chọn thiết bị';
  } elseif (!ctype_digit($dataAdd['MaTB'])) {
    $errors['MaTB'] = 'Thiết bị không hợp lệ';
  } else {
    $checkDevice = getOne("SELECT MaTB FROM thietbi WHERE MaTB = :MaTB", ['MaTB' => $dataAdd['MaTB']]);
    if (!$checkDevice) {
      $errors['MaTB'] = 'Thiết bị không tồn tại';
    }
  }

  // Kiểm tra người báo hỏng
  if ($dataAdd['NguoiBaoHong'] !== '') {
    if (!ctype_digit($dataAdd['NguoiBaoHong'])) {
      $errors['NguoiBaoHong'] = 'Người báo hỏng không hợp lệ';
    } else {
      $checkReporter = getOne(
        "
        SELECT u.MaTK
        FROM users u
        INNER JOIN nhanvien nv ON u.MaTK = nv.MaTK
        WHERE u.MaTK = :MaTK AND u.Status = 'active'",
        ['MaTK' => $dataAdd['NguoiBaoHong']]
      );

      if (!$checkReporter) {
        $errors['NguoiBaoHong'] = 'Người báo hỏng không tồn tại hoặc tài khoản không hoạt động';
      }
    }
  }

  // Kiểm tra người xử lý (chỉ kỹ thuật viên)
  if ($dataAdd['NguoiXuLy'] !== '') {
    if (!ctype_digit($dataAdd['NguoiXuLy'])) {
      $errors['NguoiXuLy'] = 'Người xử lý không hợp lệ';
    } else {
      $checkTechnician = getOne(
        "
        SELECT u.MaTK
        FROM users u
        INNER JOIN nhanvien nv ON u.MaTK = nv.MaTK
        WHERE u.MaTK = :MaTK
        AND u.Status = 'active'
        AND nv.ChucVu = 'Kỹ thuật viên'",
        ['MaTK' => $dataAdd['NguoiXuLy']]
      );

      if (!$checkTechnician) {
        $errors['NguoiXuLy'] = 'Người xử lý phải là kỹ thuật viên có tài khoản đang hoạt động';
      }
    }
  }

  // Kiểm tra loại bảo trì
  $allowedTypes = ['sua_chua', 'bao_duong'];
  if ($dataAdd['LoaiBaoTri'] === '') {
    $errors['LoaiBaoTri'] = 'Vui lòng chọn loại bảo trì';
  } elseif (!in_array($dataAdd['LoaiBaoTri'], $allowedTypes, true)) {
    $errors['LoaiBaoTri'] = 'Loại bảo trì không hợp lệ';
  }

  // Kiểm tra thiết bị đã có phiếu bảo trì chưa hoàn tất
  if ($dataAdd['MaTB'] !== '' && ctype_digit($dataAdd['MaTB'])) {
    $checkMaintenance = getOne(
      "
    SELECT MaBaoTri
    FROM lichsubaotri
    WHERE MaTB = :MaTB
    AND TrangThai IN ('cho_xu_ly', 'dang_xu_ly')
    LIMIT 1",
      ['MaTB' => $dataAdd['MaTB']]
    );

    if ($checkMaintenance) {
      $errors['MaTB'] = 'Thiết bị này đã có phiếu bảo trì chưa hoàn tất';
    }
  }

  // Kiểm tra nội dung
  if ($dataAdd['NoiDung'] === '') {
    $errors['NoiDung'] = 'Vui lòng nhập nội dung bảo trì';
  }

  // Kiểm tra ngày bảo trì
  if ($dataAdd['NgayBaoTri'] === '') {
    $errors['NgayBaoTri'] = 'Vui lòng chọn ngày bảo trì';
  } else {
    $date = DateTime::createFromFormat('!Y-m-d', $dataAdd['NgayBaoTri']);

    if (!$date || $date->format('Y-m-d') !== $dataAdd['NgayBaoTri']) {
      $errors['NgayBaoTri'] = 'Ngày bảo trì không hợp lệ';
    }
  }

  // Kiểm tra ngày hoàn thành
  if ($dataAdd['NgayHoanThanh'] !== '') {
    $date = DateTime::createFromFormat('!Y-m-d', $dataAdd['NgayHoanThanh']);

    if (!$date || $date->format('Y-m-d') !== $dataAdd['NgayHoanThanh']) {
      $errors['NgayHoanThanh'] = 'Ngày hoàn thành không hợp lệ';
    } elseif ($dataAdd['NgayBaoTri'] !== '' && empty($errors['NgayBaoTri']) && $dataAdd['NgayHoanThanh'] < $dataAdd['NgayBaoTri']) {
      $errors['NgayHoanThanh'] = 'Ngày hoàn thành không được trước ngày bảo trì';
    }
  }

  // Kiểm tra chi phí
  if ($dataAdd['ChiPhi'] === '') {
    $dataAdd['ChiPhi'] = '0';
  } elseif (!is_numeric($dataAdd['ChiPhi']) || $dataAdd['ChiPhi'] < 0) {
    $errors['ChiPhi'] = 'Chi phí phải là số và không được âm';
  }

  // Kiểm tra ngày hoàn thành khi trạng thái hoàn thành
  if ($dataAdd['TrangThai'] === 'hoan_thanh' && $dataAdd['NgayHoanThanh'] === '') {
    $errors['NgayHoanThanh'] = 'Vui lòng nhập ngày hoàn thành khi phiếu đã hoàn thành';
  }

  if (empty($errors)) {

    $dataAdd['NguoiBaoHong'] = $dataAdd['NguoiBaoHong'] !== '' ? $dataAdd['NguoiBaoHong'] : null;
    $dataAdd['NguoiXuLy'] = $dataAdd['NguoiXuLy'] !== '' ? $dataAdd['NguoiXuLy'] : null;
    $dataAdd['NgayHoanThanh'] = $dataAdd['NgayHoanThanh'] !== '' ? $dataAdd['NgayHoanThanh'] : null;
    $dataAdd['ChiPhi'] = $dataAdd['ChiPhi'] !== '' ? $dataAdd['ChiPhi'] : 0;
    $dataAdd['KetQua'] = $dataAdd['KetQua'] !== '' ? $dataAdd['KetQua'] : null;

    try {
      $result = insert('lichsubaotri', $dataAdd);

      if (!$result) {
        $_SESSION['msg'] = 'Thêm phiếu bảo trì thất bại!';
      }
      update('thietbi', ['TrangThai' => 'bao_tri'], 'MaTB = ' . (int)$dataAdd['MaTB']);
      $_SESSION['msg'] = $result ? 'Thêm phiếu bảo trì thành công!' : 'Thêm phiếu bảo trì thất bại!';
    } catch (PDOException $ex) {
      $_SESSION['msg'] = 'Thêm phiếu bảo trì thất bại!';
    }
    header('Location: index.php');
    exit;
  }
}
//Xử lý sửa
if (isset($_POST['btnOpenEdit'])) {
  $idEdit = (int)$_POST['MaBaoTri'];
  $dataEdit = getOne("SELECT * FROM lichsubaotri WHERE MaBaoTri = :MaBaoTri", ['MaBaoTri' => $idEdit]);

  if ($dataEdit) {
    $openEdit = true;
  }
}
if (isset($_POST['btnEdit'])) {

  $idEdit = trim($_POST['MaBaoTri'] ?? '');

  $dataEdit['MaTB'] = trim($_POST['MaTB'] ?? '');
  $dataEdit['NguoiBaoHong'] = trim($_POST['NguoiBaoHong'] ?? '');
  $dataEdit['NguoiXuLy'] = trim($_POST['NguoiXuLy'] ?? '');
  $dataEdit['LoaiBaoTri'] = trim($_POST['LoaiBaoTri'] ?? '');
  $dataEdit['NoiDung'] = trim($_POST['NoiDung'] ?? '');
  $dataEdit['NgayBaoTri'] = trim($_POST['NgayBaoTri'] ?? '');
  $dataEdit['NgayHoanThanh'] = trim($_POST['NgayHoanThanh'] ?? '');
  $dataEdit['ChiPhi'] = trim($_POST['ChiPhi'] ?? '0');
  $dataEdit['TrangThai'] = trim($_POST['TrangThai'] ?? '');
  $dataEdit['KetQua'] = trim($_POST['KetQua'] ?? '');

  // Kiểm tra mã phiếu bảo trì
  if ($idEdit === '' || !ctype_digit($idEdit)) {
    $errors['MaBaoTri'] = 'Mã phiếu bảo trì không hợp lệ';
  } else {
    $checkMaintenanceID = getOne(
      "SELECT MaBaoTri FROM lichsubaotri WHERE MaBaoTri = :MaBaoTri",
      ['MaBaoTri' => $idEdit]
    );

    if (!$checkMaintenanceID) {
      $errors['MaBaoTri'] = 'Phiếu bảo trì không tồn tại';
    }
  }

  // Kiểm tra thiết bị
  if ($dataEdit['MaTB'] === '') {
    $errors['MaTB'] = 'Vui lòng chọn thiết bị';
  } elseif (!ctype_digit($dataEdit['MaTB'])) {
    $errors['MaTB'] = 'Thiết bị không hợp lệ';
  } else {
    $checkDevice = getOne(
      "SELECT MaTB FROM thietbi WHERE MaTB = :MaTB",
      ['MaTB' => $dataEdit['MaTB']]
    );

    if (!$checkDevice) {
      $errors['MaTB'] = 'Thiết bị không tồn tại';
    }
  }

  // Kiểm tra người báo hỏng
  if ($dataEdit['NguoiBaoHong'] !== '') {
    if (!ctype_digit($dataEdit['NguoiBaoHong'])) {
      $errors['NguoiBaoHong'] = 'Người báo hỏng không hợp lệ';
    } else {
      $checkReporter = getOne(
        "SELECT u.MaTK
        FROM users u
        INNER JOIN nhanvien nv ON u.MaTK = nv.MaTK
        WHERE u.MaTK = :MaTK AND u.Status = 'active'",
        ['MaTK' => $dataEdit['NguoiBaoHong']]
      );
      if (!$checkReporter) {
        $errors['NguoiBaoHong'] = 'Người báo hỏng không tồn tại hoặc tài khoản không hoạt động';
      }
    }
  }

  // Kiểm tra người xử lý (chỉ kỹ thuật viên)
  if ($dataEdit['NguoiXuLy'] !== '') {
    if (!ctype_digit($dataEdit['NguoiXuLy'])) {
      $errors['NguoiXuLy'] = 'Người xử lý không hợp lệ';
    } else {
      $checkTechnician = getOne(
        "
        SELECT u.MaTK
        FROM users u
        INNER JOIN nhanvien nv ON u.MaTK = nv.MaTK
        WHERE u.MaTK = :MaTK
        AND u.Status = 'active'
        AND nv.ChucVu = 'Kỹ thuật viên'",
        ['MaTK' => $dataEdit['NguoiXuLy']]
      );

      if (!$checkTechnician) {
        $errors['NguoiXuLy'] = 'Người xử lý phải là kỹ thuật viên có tài khoản đang hoạt động';
      }
    }
  }

  // Kiểm tra loại bảo trì
  $allowedTypes = ['sua_chua', 'bao_duong'];

  if ($dataEdit['LoaiBaoTri'] === '') {
    $errors['LoaiBaoTri'] = 'Vui lòng chọn loại bảo trì';
  } elseif (!in_array($dataEdit['LoaiBaoTri'], $allowedTypes, true)) {
    $errors['LoaiBaoTri'] = 'Loại bảo trì không hợp lệ';
  }

  // Kiểm tra thiết bị đã có phiếu bảo trì chưa hoàn tất
  if (
    $idEdit !== '' &&
    ctype_digit($idEdit) &&
    $dataEdit['MaTB'] !== '' &&
    ctype_digit($dataEdit['MaTB'])
  ) {
    $checkDuplicate = getOne(
      "
      SELECT MaBaoTri
      FROM lichsubaotri
      WHERE MaTB = :MaTB
      AND MaBaoTri != :MaBaoTri
      AND TrangThai IN ('cho_xu_ly', 'dang_xu_ly')
      LIMIT 1",
      ['MaTB' => $dataEdit['MaTB'], 'MaBaoTri' => $idEdit]
    );

    if ($checkDuplicate) {
      $errors['MaTB'] = 'Thiết bị này đã có phiếu bảo trì chưa hoàn tất';
    }
  }

  // Kiểm tra nội dung
  if ($dataEdit['NoiDung'] === '') {
    $errors['NoiDung'] = 'Vui lòng nhập nội dung bảo trì';
  }

  // Kiểm tra ngày bảo trì
  if ($dataEdit['NgayBaoTri'] === '') {
    $errors['NgayBaoTri'] = 'Vui lòng chọn ngày bảo trì';
  } else {
    $date = DateTime::createFromFormat('!Y-m-d', $dataEdit['NgayBaoTri']);

    if (!$date || $date->format('Y-m-d') !== $dataEdit['NgayBaoTri']) {
      $errors['NgayBaoTri'] = 'Ngày bảo trì không hợp lệ';
    }
  }

  // Kiểm tra ngày hoàn thành
  if ($dataEdit['NgayHoanThanh'] !== '') {
    $date = DateTime::createFromFormat('!Y-m-d', $dataEdit['NgayHoanThanh']);

    if (!$date || $date->format('Y-m-d') !== $dataEdit['NgayHoanThanh']) {
      $errors['NgayHoanThanh'] = 'Ngày hoàn thành không hợp lệ';
    } elseif (
      $dataEdit['NgayBaoTri'] !== '' &&
      empty($errors['NgayBaoTri']) &&
      $dataEdit['NgayHoanThanh'] < $dataEdit['NgayBaoTri']
    ) {
      $errors['NgayHoanThanh'] = 'Ngày hoàn thành không được trước ngày bảo trì';
    }
  }

  // Kiểm tra chi phí
  if ($dataEdit['ChiPhi'] === '') {
    $dataEdit['ChiPhi'] = '0';
  } elseif (!is_numeric($dataEdit['ChiPhi']) || $dataEdit['ChiPhi'] < 0) {
    $errors['ChiPhi'] = 'Chi phí phải là số và không được âm';
  }


  // Kiểm tra ngày hoàn thành khi trạng thái hoàn thành
  if (
    $dataEdit['TrangThai'] === 'hoan_thanh' && $dataEdit['NgayHoanThanh'] === ''
  ) {
    $errors['NgayHoanThanh'] = 'Vui lòng nhập ngày hoàn thành khi phiếu đã hoàn thành';
  }
  if (empty($errors)) {

    $dataEdit['NguoiBaoHong'] = $dataEdit['NguoiBaoHong'] !== '' ? $dataEdit['NguoiBaoHong'] : null;
    $dataEdit['NguoiXuLy'] = $dataEdit['NguoiXuLy'] !== '' ? $dataEdit['NguoiXuLy'] : null;
    $dataEdit['NgayHoanThanh'] = $dataEdit['NgayHoanThanh'] !== '' ? $dataEdit['NgayHoanThanh'] : null;
    $dataEdit['ChiPhi'] = $dataEdit['ChiPhi'] !== '' ? $dataEdit['ChiPhi'] : 0;
    $dataEdit['KetQua'] = $dataEdit['KetQua'] !== '' ? $dataEdit['KetQua'] : null;

    try {
      $result = update('lichsubaotri', $dataEdit, 'MaBaoTri = ' . (int)$idEdit);
      if ($result) {

        // Cập nhật trạng thái thiết bị
        if (in_array($dataEdit['TrangThai'], ['cho_xu_ly', 'dang_xu_ly'], true)) {
          $deviceStatus = 'bao_tri';
        } else {
          $deviceStatus = 'co_san';
        }
        update('thietbi', ['TrangThai' => $deviceStatus], 'MaTB = ' . (int)$dataEdit['MaTB']);
        $_SESSION['msg'] = 'Cập nhật phiếu bảo trì thành công!';
      } else {
        $_SESSION['msg'] = 'Cập nhật phiếu bảo trì thất bại!';
      }
    } catch (PDOException $ex) {
      $_SESSION['msg'] = 'Cập nhật phiếu bảo trì thất bại!';
    }

    header('Location: index.php');
    exit;
  }
}
// Xử lý xóa

if (isset($_POST['btnDelete'])) {
  $id = $_POST['MaBaoTri'] ?? '';
  $msg = 'Xóa phiếu bảo trì thất bại!';

  if (ctype_digit((string)$id) && (int)$id > 0) {
    try {
      // Kiểm tra phiếu bảo trì tồn tại
      $checkMaintenance = getOne(
        "SELECT MaBaoTri, MaTB, TrangThai
         FROM lichsubaotri
         WHERE MaBaoTri = :MaBaoTri",
        ['MaBaoTri' => $id]);

      if (!$checkMaintenance) {
        $msg = 'Không tìm thấy phiếu bảo trì để xóa!';
      } else {
        // Xóa phiếu bảo trì
        $result = delete('lichsubaotri','MaBaoTri = :MaBaoTri',['MaBaoTri' => $id]);

        if ($result) {
          // Nếu phiếu chưa hoàn thành, cập nhật trạng thái thiết bị
          if (in_array($checkMaintenance['TrangThai'],['cho_xu_ly', 'dang_xu_ly'],true)) {
            update('thietbi',['TrangThai' => 'co_san'],'MaTB = ' . (int)$checkMaintenance['MaTB']);
          }
          $msg = 'Xóa phiếu bảo trì thành công!';
        } else {
          $msg = 'Xóa phiếu bảo trì thất bại!';
        }
      }
    } catch (PDOException $ex) {
      $msg = 'Không thể xóa phiếu bảo trì vì đang có dữ liệu liên quan!';
    }
  } else {
    $msg = 'Mã phiếu bảo trì không hợp lệ!';
  }

  $_SESSION['msg'] = $msg;
  header('Location: index.php');
  exit;
}
