<?php
// Xử lý thêm 
if (isset($_POST['btnAdd'])) {

  $dataAdd['MaTaiSan'] = trim($_POST['MaTaiSan'] ?? '');
  $dataAdd['TenThietBi'] = trim($_POST['TenThietBi'] ?? '');
  $dataAdd['MaDanhMuc'] = trim($_POST['MaDanhMuc'] ?? '');
  $dataAdd['MaNCC'] = trim($_POST['MaNCC'] ?? '');
  $dataAdd['ThuongHieu'] = trim($_POST['ThuongHieu'] ?? '');
  $dataAdd['Model'] = trim($_POST['Model'] ?? '');
  $dataAdd['SoSerial'] = trim($_POST['SoSerial'] ?? '');
  $dataAdd['TrangThai'] = trim($_POST['TrangThai'] ?? '');
  $dataAdd['MoTa'] = trim($_POST['MoTa'] ?? '');
  $dataAdd['NgayMua'] = trim($_POST['NgayMua'] ?? '');
  $dataAdd['GiaMua'] = trim($_POST['GiaMua'] ?? '');
  $dataAdd['HanBaoHanh'] = trim($_POST['HanBaoHanh'] ?? '');

  if ($dataAdd['MaTaiSan'] === '') {
    $errors['MaTaiSan'] = 'Vui lòng nhập mã thiết bị';
  } else {
    $checkMa = getOne("SELECT MaTB FROM thietbi WHERE MaTaiSan = :MaTaiSan", ['MaTaiSan' => $dataAdd['MaTaiSan']]);
    if ($checkMa) {
      $errors['MaTaiSan'] = 'Mã thiết bị đã tồn tại';
    }
  }

  if ($dataAdd['TenThietBi'] === '') {
    $errors['TenThietBi'] = 'Vui lòng nhập tên thiết bị';
  }

  if ($dataAdd['MaDanhMuc'] === '') {
    $errors['MaDanhMuc'] = 'Vui lòng chọn danh mục';
  } elseif (!ctype_digit($dataAdd['MaDanhMuc'])) {
    $errors['MaDanhMuc'] = 'Danh mục không hợp lệ';
  } else {
    $checkCategory = getOne("SELECT MaDanhMuc FROM danhmuc WHERE MaDanhMuc = :MaDanhMuc", ['MaDanhMuc' => $dataAdd['MaDanhMuc']]);
    if (!$checkCategory) {
      $errors['MaDanhMuc'] = 'Danh mục không tồn tại';
    }
  }

  if ($dataAdd['MaNCC'] !== '') {
    if (!ctype_digit($dataAdd['MaNCC'])) {
      $errors['MaNCC'] = 'Nhà cung cấp không hợp lệ';
    } else {
      $checkSupplier = getOne("SELECT MaNCC FROM nhacungcap WHERE MaNCC = :MaNCC", ['MaNCC' => $dataAdd['MaNCC']]);

      if (!$checkSupplier) {
        $errors['MaNCC'] = 'Nhà cung cấp không tồn tại';
      }
    }
  }
  if ($dataAdd['Model'] === '') {
    $errors['Model'] = 'Vui lòng nhập model thiết bị';
  }

  if ($dataAdd['GiaMua'] !== '') {
    if (!is_numeric($dataAdd['GiaMua']) || $dataAdd['GiaMua'] < 0) {
      $errors['GiaMua'] = 'Giá mua không được âm';
    }
  }

  if ($dataAdd['SoSerial'] !== '') {
    $checkSerial = getOne("SELECT MaTB FROM thietbi WHERE SoSerial = :SoSerial", ['SoSerial' => $dataAdd['SoSerial']]);

    if ($checkSerial) {
      $errors['SoSerial'] = 'Số Serial đã tồn tại';
    }
  }

  if ($dataAdd['NgayMua'] !== '') {
    $date = DateTime::createFromFormat('!Y-m-d', $dataAdd['NgayMua']);

    if (!$date || $date->format('Y-m-d') !== $dataAdd['NgayMua']) {
      $errors['NgayMua'] = 'Ngày mua không hợp lệ';
    }
  }

  if ($dataAdd['HanBaoHanh'] !== '') {
    $date = DateTime::createFromFormat('!Y-m-d', $dataAdd['HanBaoHanh']);

    if (!$date || $date->format('Y-m-d') !== $dataAdd['HanBaoHanh']) {
      $errors['HanBaoHanh'] = 'Hạn bảo hành không hợp lệ';
    } elseif ($dataAdd['NgayMua'] !== '' && empty($errors['NgayMua']) && $dataAdd['HanBaoHanh'] < $dataAdd['NgayMua']) {
      $errors['HanBaoHanh'] = 'Hạn bảo hành không được trước ngày mua';
    }
  }

  if (empty($errors)) {
    $dataAdd['MaNCC'] = $dataAdd['MaNCC'] !== '' ? $dataAdd['MaNCC'] : null;

    $dataAdd['ThuongHieu'] = $dataAdd['ThuongHieu'] !== '' ? $dataAdd['ThuongHieu'] : null;

    $dataAdd['SoSerial'] = $dataAdd['SoSerial'] !== '' ? $dataAdd['SoSerial'] : null;

    $dataAdd['NgayMua'] = $dataAdd['NgayMua'] !== '' ? $dataAdd['NgayMua'] : null;

    $dataAdd['GiaMua'] = $dataAdd['GiaMua'] !== '' ? $dataAdd['GiaMua'] : null;

    $dataAdd['HanBaoHanh'] = $dataAdd['HanBaoHanh'] !== '' ? $dataAdd['HanBaoHanh'] : null;

    $dataAdd['MoTa'] = $dataAdd['MoTa'] !== '' ? $dataAdd['MoTa'] : null;

    try {
      $result = insert('thietbi', $dataAdd);
      $_SESSION['msg'] = $result ? 'Thêm thiết bị thành công!' : 'Thêm thiết bị thất bại!';
    } catch (PDOException $ex) {
      $_SESSION['msg'] = 'Thêm thiết bị thất bại!';
    }
    header('Location: index.php');
    exit;
  }
}

// Xử lý sửa
if (isset($_POST['btnOpenEdit'])) {
  $idEdit = $_POST['MaTB'] ?? '';

  if (ctype_digit((string)$idEdit) && (int)$idEdit > 0) {
    $dataEdit = getOne(
      "SELECT * FROM thietbi WHERE MaTB = :id",
      ['id' => $idEdit]
    );

    $openEdit = !empty($dataEdit);
  }
}

if (isset($_POST['btnEdit'])) {

  $idEdit = $_POST['MaTB'] ?? '';

  $dataEdit['MaTB'] = $idEdit;

  $dataEdit['MaTaiSan'] = trim($_POST['MaTaiSan'] ?? '');
  $dataEdit['TenThietBi'] = trim($_POST['TenThietBi'] ?? '');
  $dataEdit['MaDanhMuc'] = trim($_POST['MaDanhMuc'] ?? '');
  $dataEdit['MaNCC'] = trim($_POST['MaNCC'] ?? '');
  $dataEdit['ThuongHieu'] = trim($_POST['ThuongHieu'] ?? '');
  $dataEdit['Model'] = trim($_POST['Model'] ?? '');
  $dataEdit['SoSerial'] = trim($_POST['SoSerial'] ?? '');
  $dataEdit['TrangThai'] = trim($_POST['TrangThai'] ?? '');
  $dataEdit['MoTa'] = trim($_POST['MoTa'] ?? '');
  $dataEdit['NgayMua'] = trim($_POST['NgayMua'] ?? '');
  $dataEdit['GiaMua'] = trim($_POST['GiaMua'] ?? '');
  $dataEdit['HanBaoHanh'] = trim($_POST['HanBaoHanh'] ?? '');

  // Kiểm tra mã thiết bị
  if ($idEdit === '' || !ctype_digit((string)$idEdit) || (int)$idEdit <= 0) {
    $errors['MaTB'] = 'Mã thiết bị không hợp lệ';
  } else {
    $checkDevice = getOne(
      "SELECT * FROM thietbi WHERE MaTB = :MaTB",
      ['MaTB' => $idEdit]
    );

    if (!$checkDevice) {
      $errors['MaTB'] = 'Thiết bị không tồn tại';
    }
  }

  // Kiểm tra mã tài sản
  if ($dataEdit['MaTaiSan'] === '') {
    $errors['MaTaiSan'] = 'Vui lòng nhập mã thiết bị';
  } else {
    $checkMa = getOne(
      "SELECT MaTB FROM thietbi
       WHERE MaTaiSan = :MaTaiSan AND MaTB != :MaTB",
      [
        'MaTaiSan' => $dataEdit['MaTaiSan'],
        'MaTB' => $idEdit
      ]
    );

    if ($checkMa) {
      $errors['MaTaiSan'] = 'Mã thiết bị đã tồn tại';
    }
  }

  // Kiểm tra tên thiết bị
  if ($dataEdit['TenThietBi'] === '') {
    $errors['TenThietBi'] = 'Vui lòng nhập tên thiết bị';
  }

  // Kiểm tra danh mục
  if ($dataEdit['MaDanhMuc'] === '') {
    $errors['MaDanhMuc'] = 'Vui lòng chọn danh mục';
  } elseif (!ctype_digit($dataEdit['MaDanhMuc'])) {
    $errors['MaDanhMuc'] = 'Danh mục không hợp lệ';
  } else {
    $checkCategory = getOne(
      "SELECT MaDanhMuc FROM danhmuc
       WHERE MaDanhMuc = :MaDanhMuc",
      ['MaDanhMuc' => $dataEdit['MaDanhMuc']]
    );

    if (!$checkCategory) {
      $errors['MaDanhMuc'] = 'Danh mục không tồn tại';
    }
  }

  // Kiểm tra nhà cung cấp
  if ($dataEdit['MaNCC'] !== '') {
    if (!ctype_digit($dataEdit['MaNCC'])) {
      $errors['MaNCC'] = 'Nhà cung cấp không hợp lệ';
    } else {
      $checkSupplier = getOne(
        "SELECT MaNCC FROM nhacungcap WHERE MaNCC = :MaNCC",
        ['MaNCC' => $dataEdit['MaNCC']]
      );

      if (!$checkSupplier) {
        $errors['MaNCC'] = 'Nhà cung cấp không tồn tại';
      }
    }
  }

  // Kiểm tra model
  if ($dataEdit['Model'] === '') {
    $errors['Model'] = 'Vui lòng nhập model thiết bị';
  }

  // Kiểm tra giá mua
  if ($dataEdit['GiaMua'] !== '') {
    if (!is_numeric($dataEdit['GiaMua']) || $dataEdit['GiaMua'] < 0) {
      $errors['GiaMua'] = 'Giá mua không được âm';
    }
  }

  // Kiểm tra số serial
  if ($dataEdit['SoSerial'] !== '') {
    $checkSerial = getOne(
      "SELECT MaTB FROM thietbi
       WHERE SoSerial = :SoSerial AND MaTB != :MaTB",
      [
        'SoSerial' => $dataEdit['SoSerial'],
        'MaTB' => $idEdit
      ]
    );

    if ($checkSerial) {
      $errors['SoSerial'] = 'Số Serial đã tồn tại';
    }
  }

  // Kiểm tra trạng thái thiết bị
  $validStatus = [
    'co_san',
    'hong',
    'da_thanh_ly'
  ];

  // Lấy trạng thái hiện tại của thiết bị
  if (!empty($checkDevice)) {
    // Kiểm tra thiết bị đang bảo trì có phiếu bảo trì hay không
    if ($checkDevice['TrangThai'] === 'bao_tri') {

      $checkMaintenance = getOne(
        "SELECT MaBaoTri
         FROM lichsubaotri
         WHERE MaTB = :MaTB
         LIMIT 1",
        ['MaTB' => $idEdit]
      );

      // Không cho chuyển từ bảo trì sang có sẵn nếu đã có phiếu
      if (
        $checkMaintenance &&
        $dataEdit['TrangThai'] === 'co_san'
      ) {
        $errors['TrangThai'] = 'Không thể chuyển thiết bị từ bảo trì sang có sẵn vì đã có phiếu bảo trì. Vui lòng cập nhật trạng thái qua chức năng bảo trì.';
      }
    }

    // Nếu thiết bị đang bảo trì và có phiếu,
    // giữ nguyên trạng thái bảo trì khi sửa thông tin khác
    if (
      $checkDevice['TrangThai'] === 'bao_tri' &&
      !empty($checkMaintenance)
    ) {
      $dataEdit['TrangThai'] = 'bao_tri';
    } elseif (
      !in_array($dataEdit['TrangThai'], $validStatus, true)
    ) {
      $errors['TrangThai'] = 'Trạng thái thiết bị không hợp lệ';
    }
  } else {
    $errors['TrangThai'] = 'Thiết bị không tồn tại';
  }

  // Kiểm tra ngày mua
  if ($dataEdit['NgayMua'] !== '') {
    $date = DateTime::createFromFormat('!Y-m-d', $dataEdit['NgayMua']);

    if (!$date || $date->format('Y-m-d') !== $dataEdit['NgayMua']) {
      $errors['NgayMua'] = 'Ngày mua không hợp lệ';
    }
  }

  // Kiểm tra hạn bảo hành
  if ($dataEdit['HanBaoHanh'] !== '') {
    $date = DateTime::createFromFormat('!Y-m-d', $dataEdit['HanBaoHanh']);

    if (!$date || $date->format('Y-m-d') !== $dataEdit['HanBaoHanh']) {
      $errors['HanBaoHanh'] = 'Hạn bảo hành không hợp lệ';
    } elseif (
      $dataEdit['NgayMua'] !== '' &&
      empty($errors['NgayMua']) &&
      $dataEdit['HanBaoHanh'] < $dataEdit['NgayMua']
    ) {
      $errors['HanBaoHanh'] = 'Hạn bảo hành không được trước ngày mua';
    }
  }

  // Cập nhật thiết bị
  if (empty($errors)) {

    $dataEdit['MaNCC'] = $dataEdit['MaNCC'] !== ''
      ? $dataEdit['MaNCC'] : null;

    $dataEdit['ThuongHieu'] = $dataEdit['ThuongHieu'] !== ''
      ? $dataEdit['ThuongHieu'] : null;

    $dataEdit['SoSerial'] = $dataEdit['SoSerial'] !== ''
      ? $dataEdit['SoSerial'] : null;

    $dataEdit['NgayMua'] = $dataEdit['NgayMua'] !== ''
      ? $dataEdit['NgayMua'] : null;

    $dataEdit['GiaMua'] = $dataEdit['GiaMua'] !== ''
      ? $dataEdit['GiaMua'] : null;

    $dataEdit['HanBaoHanh'] = $dataEdit['HanBaoHanh'] !== ''
      ? $dataEdit['HanBaoHanh'] : null;

    $dataEdit['MoTa'] = $dataEdit['MoTa'] !== ''
      ? $dataEdit['MoTa'] : null;

    try {
      $idEdit = $dataEdit['MaTB'];
      unset($dataEdit['MaTB']);

      $result = update(
        'thietbi',
        $dataEdit,
        'MaTB = ' . (int)$idEdit
      );

      $_SESSION['msg'] = $result
        ? 'Sửa thiết bị thành công!'
        : 'Sửa thiết bị thất bại!';
    } catch (PDOException $ex) {
      $_SESSION['msg'] = 'Sửa thiết bị thất bại!';
    }

    header('Location: index.php');
    exit;
  }
}
// Xử lý xóa
if (isset($_POST['btnDelete'])) {
  $id = $_POST['MaTB'] ?? '';
  $msg = 'Xóa thiết bị thất bại!';

  if (ctype_digit((string)$id) && (int)$id > 0) {
    try {
      $checkDevice = getOne(
        "SELECT MaTB FROM thietbi WHERE MaTB = :MaTB",
        ['MaTB' => $id]
      );

      if (!$checkDevice) {
        $msg = 'Không tìm thấy thiết bị để xóa!';
      } elseif (delete('thietbi', 'MaTB = :MaTB', ['MaTB' => $id])) {
        $msg = 'Xóa thiết bị thành công!';
      }
    } catch (PDOException $ex) {
      $msg = 'Không thể xóa, thiết bị có thể đang có dữ liệu liên quan!';
    }
  }

  $_SESSION['msg'] = $msg;
  header('Location: index.php');
  exit;
}
// lọc và tìm kiếm
$keyword = trim($_GET['keyword'] ?? '');
$category = $_GET['category'] ?? '';
$statusFilter = $_GET['status'] ?? '';
$supplier = $_GET['supplier'] ?? '';
$brand = trim($_GET['brand'] ?? '');

$where = [];
$params = [];
if ($keyword !== '') {
  $where[] = "(tb.MaTaiSan LIKE :keyword
                OR tb.TenThietBi LIKE :keyword
                OR tb.ThuongHieu LIKE :keyword
                OR tb.Model LIKE :keyword)";
  $params['keyword'] = "%$keyword%";
}
if ($category !== '') {
  $where[] = "tb.MaDanhMuc = :category";
  $params['category'] = $category;
}
if ($statusFilter !== '') {
  $where[] = "tb.TrangThai = :statusFilter";
  $params['statusFilter'] = $statusFilter;
}
if ($supplier !== '' && ctype_digit((string)$supplier)) {
  $where[] = "tb.MaNCC = :supplier";
  $params['supplier'] = $supplier;
}
if ($brand !== '') {
  $where[] = "tb.ThuongHieu LIKE :brand";
  $params['brand'] = "%$brand%";
}

$whereSQL = '';

if (!empty($where)) {
  $whereSQL = ' WHERE ' . implode(' AND ', $where);
}
// phân trang và lấy dữ liệu
$limit = 10;

$currentPage = isset($_GET['page']) && ctype_digit($_GET['page']) ? max(1, (int)$_GET['page']) : 1;

$totalDevices = getOne("SELECT COUNT(*) AS total FROM thietbi tb $whereSQL", $params);
$totalRecords = (int) $totalDevices['total'];

$totalPages = max(1, (int)ceil($totalRecords / $limit));

$currentPage = min($currentPage, $totalPages);

$offset = ($currentPage - 1) * $limit;

$data = getAll(
  "SELECT tb.MaTB, tb.MaTaiSan, tb.TenThietBi,
            dm.TenDanhMuc, tb.ThuongHieu, ncc.TenNCC,
            tb.NgayMua, tb.TrangThai
     FROM thietbi tb
     JOIN danhmuc dm ON tb.MaDanhMuc = dm.MaDanhMuc
     LEFT JOIN nhacungcap ncc ON tb.MaNCC = ncc.MaNCC
     $whereSQL
     ORDER BY tb.MaTB DESC
     LIMIT $limit OFFSET $offset",
  $params
);

$device = null;
if (isset($_GET['view']) && ctype_digit($_GET['view'])) {
  $device = getOne("
        SELECT tb.*, dm.TenDanhMuc, ncc.TenNCC
        FROM thietbi tb
        INNER JOIN danhmuc dm ON tb.MaDanhMuc = dm.MaDanhMuc
        LEFT JOIN nhacungcap ncc ON tb.MaNCC = ncc.MaNCC
        WHERE tb.MaTB = :id
    ", ['id' => $_GET['view']]);
}
