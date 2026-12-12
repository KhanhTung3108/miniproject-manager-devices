<?php
$pageTitle = 'Danh sách thiết bị | Device Manager';
$currentPage = 'devices';
require_once __DIR__ . '/../../includes/functions.php';

$errors = [];

$dataAdd = [];
$dataEdit = [];

$categories = getAll("SELECT * FROM danhmuc");
$supplies = getAll("SELECT * FROM nhacungcap");

$status = [
  'co_san' => 'Có sẵn',
  'bao_tri' => 'Bảo trì',
  'hong' => 'Hỏng',
  'da_thanh_ly' => 'Đã thanh lý'
];

$openEdit = false;
$idEdit = null;

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

require_once __DIR__ . '/process.php';

?>
<!doctype html>
<html lang="vi">
<?php require_once __DIR__ . '/../../includes/head.php'; ?>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
  <div class="app-wrapper">
    <!-- Navbar -->
    <?php require_once __DIR__ . '/../../includes/navbar.php'; ?>
    <!-- Sidebar -->
    <?php require_once __DIR__ . '/../../includes/sidebar.php'; ?>
    <!-- Main Content -->
    <main class="app-main">

      <div class="app-content-header">
        <div class="container-fluid">
          <h3 class="mb-0">Danh mục thiết bị</h3>
        </div>
      </div>

      <div class="app-content">
        <div class="container-fluid">

          <div class="card">
            <div class="card-header">
              <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <h3 class="card-title mb-0">Quản lý thiết bị</h3>
                <div class="card-tools">
                  <a href="create.php" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createDeviceModal">
                    <i class="bi bi-plus-lg"></i> Thêm thiết bị
                  </a>
                </div>
              </div>
              <!-- Bộ lọc  -->
              <div class="card mb-3 mt-3">
                <div class="card-body">
                  <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">
                      <i class="bi bi-funnel me-2"></i>
                      Tìm kiếm và lọc thiết bị
                    </h5>
                    <a href="index.php" class="text-decoration-none small">
                      <i class="bi bi-arrow-counterclockwise me-1"></i>
                      Xóa bộ lọc
                    </a>
                  </div>

                  <form action="index.php" method="GET">
                    <div class="row g-2 align-items-end">

                      <div class="col-xl-3 col-md-6">
                        <label for="keyword" class="form-label">Từ khóa</label>
                        <input type="text" class="form-control" id="keyword" name="keyword"
                          placeholder="Mã, tên, model thiết bị..."
                          value="<?= htmlspecialchars($_GET['keyword'] ?? '') ?>">
                      </div>

                      <div class="col-xl-2 col-md-6">
                        <label for="category" class="form-label">Danh mục</label>
                        <select class="form-select" id="category" name="category">
                          <option value="">Tất cả danh mục</option>
                          <?php foreach ($categories as $item): ?>
                            <option
                              value="<?= $item['MaDanhMuc'] ?>"
                              <?= ($_GET['category'] ?? '') == $item['MaDanhMuc'] ? 'selected' : '' ?>>
                              <?= htmlspecialchars($item['TenDanhMuc']) ?>
                            </option>
                          <?php endforeach; ?>
                        </select>
                      </div>

                      <div class="col-xl-2 col-md-6">
                        <label for="status" class="form-label">Trạng thái</label>
                        <select class="form-select" id="status" name="status">
                          <option value="">Tất cả trạng thái</option>
                          <?php foreach ($status as $key => $value): ?>
                            <option value="<?= $key ?>"
                              <?= ($_GET['status'] ?? '') == $key ? 'selected' : '' ?>>
                              <?= htmlspecialchars($value) ?>
                            </option>
                          <?php endforeach; ?>
                        </select>
                      </div>

                      <div class="col-xl-2 col-md-6">
                        <label for="supplier" class="form-label"> Nhà cung cấp </label>
                        <select class="form-select" id="supplier" name="supplier">
                          <option value="">Tất cả nhà cung cấp</option>
                          <?php foreach ($supplies as $item): ?>
                            <option
                              value="<?= $item['MaNCC'] ?>"
                              <?= ($_GET['supplier'] ?? '') == $item['MaNCC'] ? 'selected' : '' ?>>
                              <?= htmlspecialchars($item['TenNCC']) ?>
                            </option>
                          <?php endforeach; ?>
                        </select>
                      </div>

                      <div class="col-xl-2 col-md-6">
                        <label for="brand" class="form-label">Thương hiệu</label>
                        <input type="text" class="form-control" id="brand" name="brand" placeholder="Nhập thương hiệu"
                          value="<?= htmlspecialchars($_GET['brand'] ?? '') ?>">
                      </div>

                      <div class="col-xl-1 col-md-6">
                        <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i>
                          <span class="d-xl-none ms-1">Tìm</span>
                        </button>
                      </div>
                    </div>
                  </form>

                </div>
              </div>
            </div>

            <div class="card-body table-responsive">
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th>STT</th>
                    <th>Mã thiết bị</th>
                    <th>Tên thiết bị</th>
                    <th>Danh mục</th>
                    <th>Thương hiệu</th>
                    <th>Nhà cung cấp</th>
                    <th>Ngày mua</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($data as $index => $item): ?>
                    <tr>
                      <td><?= $index + 1; ?></td>
                      <td><?= $item["MaTaiSan"] ?></td>
                      <td><?= $item["TenThietBi"] ?></td>
                      <td><?= $item["TenDanhMuc"] ?></td>
                      <td><?= $item["ThuongHieu"] ?></td>
                      <td><?= $item["TenNCC"] ?></td>
                      <td><?= $item["NgayMua"] ?></td>
                      <td>
                        <?php
                        if ($item['TrangThai'] === 'co_san') {
                          echo '<span class="badge text-bg-success">Có sẵn</span>';
                        } elseif ($item['TrangThai'] === 'bao_tri') {
                          echo '<span class="badge text-bg-warning">Bảo trì</span>';
                        } elseif ($item['TrangThai'] === 'hong') {
                          echo '<span class="badge text-bg-danger">Hỏng</span>';
                        } elseif ($item['TrangThai'] === 'da_thanh_ly') {
                          echo '<span class="badge text-bg-secondary">Đã thanh lý</span>';
                        }
                        ?>
                      </td>
                      <td>
                        <a href="index.php?view=<?= $item['MaTB'] ?>"
                          class="btn btn-info btn-sm "
                          title="Xem chi tiết">
                          <i class="bi bi-eye"></i>
                        </a>
                        <form action="index.php" method="POST" class="d-inline">
                          <input type="hidden" name="MaTB" value="<?= $item['MaTB'] ?>">
                          <button type="submit"
                            name="btnOpenEdit"
                            class="btn btn-warning btn-sm"
                            title="Chỉnh sửa">
                            <i class="bi bi-pencil-square"></i>
                          </button>
                        </form>
                        <button type="button"
                          class="btn btn-danger btn-sm"
                          data-bs-toggle="modal"
                          data-bs-target="#deleteDeviceModal"
                          data-id="<?= $item['MaTB'] ?>"
                          data-name="<?= htmlspecialchars($item['TenThietBi']) ?>">
                          <i class="bi bi-trash"></i>
                        </button>
                      </td>
                    </tr>
                  <?php endforeach ?>
                </tbody>
              </table>

              <nav aria-label="Page Navigation">
                <ul class="pagination justify-content-end mt-4">
                  <?php $urlCurrent = $_GET;
                  unset($urlCurrent['edit']);
                  unset($urlCurrent['view']);
                  unset($urlCurrent['msg']);
                  ?>

                  <?php $urlCurrent['page'] = $currentPage - 1; ?>

                  <li class="page-item <?= $currentPage <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link" href="?<?= htmlspecialchars(http_build_query($urlCurrent)) ?>">Previous</a>
                  </li>
                  <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <?php $urlCurrent['page'] = $i; ?>

                    <li class="page-item <?= ((int)$currentPage === $i) ? 'active' : '' ?>">
                      <a class="page-link" href="?<?= htmlspecialchars(http_build_query($urlCurrent)) ?>"><?= $i ?></a>
                    </li>
                  <?php endfor ?>
                  <?php $urlCurrent['page'] = $currentPage + 1; ?>
                  <li class="page-item <?= $currentPage >= $totalPages ? 'disabled' : '' ?>">
                    <a class="page-link" href="?<?= htmlspecialchars(http_build_query($urlCurrent)) ?>">Next</a>
                  </li>
                </ul>
              </nav>

            </div>
          </div>
        </div>
      </div>
      <!-- Modal  -->
      <!-- Modal Thêm  -->
      <div class="modal fade" id="createDeviceModal" tabindex="-1" aria-labelledby="createDeviceModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="createDeviceModalLabel">Thêm Thiết Bị Mới</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <?php require_once "create.php"; ?>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
              <button type="submit" class="btn btn-primary" form="createDeviceForm" name="btnAdd">Thêm Thiết Bị</button>
            </div>
          </div>
        </div>
      </div>
      <!-- Modal Xem  -->
      <div class="modal fade" id="detailDeviceModal" tabindex="-1" aria-labelledby="detailDeviceModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="detailDeviceModalLabel">Thông Tin Thiết Bị</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <?php require_once __DIR__ . '/detail.php'; ?>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
            </div>
          </div>
        </div>
      </div>
      <!-- Modal Sửa -->
      <div class="modal fade" id="editDeviceModal" tabindex="-1" aria-labelledby="editDeviceModal" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="editDeviceModal">Sửa Thông Tin Thiết Bị</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <?php require_once 'edit.php'; ?>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
              <button type="submit" class="btn btn-primary" form="editDeviceForm" name="btnEdit">Lưu thay đổi</button>
            </div>
          </div>
        </div>
      </div>
      <!-- Modal Xóa  -->
      <div class="modal fade" tabindex="-1" id="deleteDeviceModal" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Xác Nhận Xóa</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              Bạn có chắc chắn muốn xóa thiết bị
              <strong id="deleteDeviceName"></strong> không?
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
              <form action="index.php" method="POST">
                <input type="hidden" name="MaTB" id="deleteDeviceId">
                <button type="submit" name="btnDelete" class="btn btn-danger">Xóa</button>
              </form>
            </div>
          </div>
        </div>
      </div>

      <?php require_once __DIR__ . '/../../includes/toast.php'; ?>

    </main>

    <!-- Footer -->
    <?php require_once __DIR__ . '/../../includes/footer.php'; ?>

  </div>

  <!-- JS -->
  <?php require_once __DIR__ . '/../../includes/layout-bottom.php'; ?>
  <script>
    window.devicePage = {
      openDetail: <?= isset($_GET['view']) ? 'true' : 'false' ?>,
      openEdit: <?= ($openEdit || (!empty($errors) && isset($_POST['btnEdit']))) ? 'true' : 'false' ?>,
      openCreate: <?= !empty($errors) && isset($_POST['btnAdd']) ? 'true' : 'false' ?>
    };
  </script>
  <script src="../../assets/js/devices.js"></script>

</html>