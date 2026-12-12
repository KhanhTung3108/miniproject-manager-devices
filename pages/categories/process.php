<?php
// phân trang lọc và lấy dữ liệu
$where = [];
$params = [];
$whereSQL = '';

$limit = 10;
$currentPage = isset($_GET['page']) && ctype_digit($_GET['page']) ? max(1, $_GET['page']) : 1;
$totalCategory = getOne("SELECT COUNT(*) AS total FROM danhmuc $whereSQL", $params);
$totalRecord = (int)$totalCategory['total'];

$totalPages = max(1, (int)ceil($totalRecord / $limit));
$currentPageNumber = min($currentPage, $totalPages);
$offset = ($currentPage - 1) * $limit;

$data = getAll("SELECT * FROM danhmuc $whereSQL LIMIT $limit OFFSET $offset", $params);
$categoryDetail = null;
if (isset($_GET['view']) && ctype_digit($_GET['view'])) {
  $categoryDetail = getOne("SELECT * FROM danhmuc WHERE MaDanhMuc = :MaDM", ["MaDM" => $_GET['view']]);
}

// Xử lý thêm

if (isset($_POST['btnAdd'])) {
  $dataAdd['TenDanhMuc'] = trim($_POST['TenDanhMuc'] ?? '');
  $dataAdd['MoTa'] = trim($_POST['MoTa'] ?? '');

  if ($dataAdd['TenDanhMuc'] === '') {
    $errors['TenDanhMuc'] = 'Vui lòng nhập tên danh mục';
  }

  $checkTenDM = getOne("
    SELECT MaDanhMuc
    FROM danhmuc
    WHERE TenDanhMuc COLLATE utf8mb4_0900_ai_ci
        = :ten COLLATE utf8mb4_0900_ai_ci", ['ten' => $dataAdd['TenDanhMuc']]);

  if ($checkTenDM) {
    $errors['TenDanhMuc'] = 'Tên danh mục đã tồn tại';
  }
  if (empty($errors)) {
    $dataAdd['MoTa'] = $dataAdd['MoTa'] !== '' ? $dataAdd['MoTa'] : null;

    try {
      $result = insert('danhmuc', $dataAdd);
      $_SESSION['msg'] = $result ? 'Thêm danh mục thành công!' : 'Thêm danh mục thất bại!';
    } catch (PDOException $ex) {
      $_SESSION['msg'] = 'Thêm danh mục thất bại!';
    }
    header('Location: index.php?page=1');
    exit;
  }
}
// xử lý sửa
if (isset($_POST['btnOpenEdit'])) {
  $idEdit = $_POST['MaDM'] ?? '';
  if (ctype_digit((string)$idEdit) && (int)$idEdit > 0) {
    $dataEdit = getOne("SELECT * FROM danhmuc WHERE MaDanhMuc = :MaDM", ['MaDM' => $idEdit]);
    $openEdit = !empty($dataEdit);
  }
}

if (isset($_POST['btnEdit'])) {
  $idEdit = $_POST['MaDanhMuc'] ?? '';

  $dataEdit['TenDanhMuc'] = trim($_POST['TenDanhMuc'] ?? '');
  $dataEdit['MoTa'] = trim($_POST['MoTa'] ?? '');

  if ($dataEdit['TenDanhMuc'] === '') {
    $errors['TenDanhMuc'] = 'Vui lòng nhập tên danh mục';
  }

  $checkTenDM = getOne("
    SELECT MaDanhMuc
    FROM danhmuc
    WHERE TenDanhMuc COLLATE utf8mb4_0900_ai_ci
        = :ten COLLATE utf8mb4_0900_ai_ci AND MaDanhMuc != :MaDM", [
    'ten' => $dataEdit['TenDanhMuc'],
    'MaDM' => $idEdit
  ]);

  if ($checkTenDM) {
    $errors['TenDanhMuc'] = 'Tên danh mục đã tồn tại';
  }
  if (empty($errors)) {
    $dataEdit['MoTa'] = $dataEdit['MoTa'] !== '' ? $dataEdit['MoTa'] : null;

    try {
      $result = update('danhmuc', $dataEdit, 'MaDanhMuc = ' . (int)$idEdit);
      $_SESSION['msg'] = $result ? 'Sửa danh mục thành công!' : 'Sửa danh mục thất bại!';
    } catch (PDOException $ex) {
      $_SESSION['msg'] = 'Sửa danh mục thất bại!';
    }
    header('Location: index.php?page=1');
    exit;
  }
}

// Xử lý xóa
if (isset($_POST['btnDelete'])) {
  $id = $_POST['MaDanhMuc'] ?? '';
  $msg = 'Xóa danh mục thất bại!';

  if (ctype_digit((string)$id) && (int)$id > 0) {
    try {
      $checkCategory = getOne("SELECT MaDanhMuc FROM danhmuc WHERE MaDanhMuc = :MaDM", ['MaDM' => $id]);
      if (!$checkCategory) {
        $msg = 'Không tìm thấy danh mục để xóa!';
      } else {
        $checkDevice = getOne("SELECT MaTB FROM thietbi WHERE MaDanhMuc = :MaDM", ['MaDM' => $id]);
        if ($checkDevice) {
          $msg = 'Không thể xóa danh mục vì đang có thiết bị sử dụng';
        } else {
          $result = delete('danhmuc', 'MaDanhMuc = :MaDM', ['MaDM' => $id]);

          $msg = $result ? 'Xóa danh mục thành công!' : 'Xóa danh mục thất bại!';
        }
      }
    } catch (PDOException $ex) {
      $msg = 'Không thể xóa, danh mục có thể đang có dữ liệu liên quan!';
    }
  } else {
    $msg = 'Mã danh mục không hợp lệ!';
  }
  
  $_SESSION['msg'] = $msg;
  header('Location: index.php');
  exit;
}
