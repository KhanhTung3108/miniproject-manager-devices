
<?php
$pageTitle = 'Quản lý bảo trì | Device Manager';
$currentPage = 'maintenance';

require_once __DIR__ . '/../../includes/functions.php';

$errors = [];

$dataAdd = [];
$dataEdit = [];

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
          <h3 class="mb-0">Danh sách bảo trì</h3>
        </div>
      </div>

      <div class="app-content">
        <div class="container-fluid">

          <div class="card">
            <div class="card-header">
              <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <h3 class="card-title mb-0">Quản lý bảo trì thiết bị</h3>
                <div class="card-tools">
                  <a href="./create.php" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createMaintenanceModal">
                    <i class="bi bi-plus-lg"></i> Thêm phiếu bảo trì
                  </a>
                </div>
              </div>
            </div>

            <div class="card-body table-responsive">
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th>STT</th>
                    <th>Mã tài sản</th>
                    <th>Tên thiết bị</th>
                    <th>Người báo hỏng</th>
                    <th>Người xử lý</th>
                    <th>Loại bảo trì</th>
                    <th>Ngày bảo trì</th>
                    <th>Ngày hoàn thành</th>
                    <th>Chi phí</th>
                    <th>Trạng thái</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($data as $index => $item): ?>
                    <tr>
                      <td><?= ($currentPageNumber - 1) * $limit + $index + 1; ?></td>
                      <td><?= htmlspecialchars($item["MaTaiSan"]) ?></td>
                      <td><?= htmlspecialchars($item["TenThietBi"]) ?></td>
                      <td><?= htmlspecialchars($item["TenNguoiBaoHong"] ?? 'Chưa xác định') ?></td>
                      <td><?= htmlspecialchars($item["TenNguoiXuLy"] ?? 'Chưa phân công') ?></td>
                      <td>
                        <?= $item['LoaiBaoTri'] === 'sua_chua' ? 'Sửa chữa' : 'Bảo dưỡng' ?>
                      </td>
                      <td><?= date('d/m/Y', strtotime($item['NgayBaoTri'])) ?></td>
                      <td><?= !empty($item['NgayHoanThanh']) ? date('d/m/Y', strtotime($item['NgayHoanThanh'])) : 'Chưa hoàn thành' ?></td>
                      <td><?= number_format($item['ChiPhi'], 0, ',', '.') ?> đ</td>
                      <td>
                        <?php
                        if ($item['TrangThai'] === 'cho_xu_ly') {
                          echo '<span class="badge text-bg-warning">Chờ xử lý</span>';
                        } elseif ($item['TrangThai'] === 'dang_xu_ly') {
                          echo '<span class="badge text-bg-primary">Đang xử lý</span>';
                        } elseif ($item['TrangThai'] === 'hoan_thanh') {
                          echo '<span class="badge text-bg-success">Hoàn thành</span>';
                        } elseif ($item['TrangThai'] === 'da_huy') {
                          echo '<span class="badge text-bg-danger">Đã hủy</span>';
                        } else {
                          echo '<span class="badge text-bg-secondary">Không xác định</span>';
                        }
                        ?>
                      </td>
                      <td>
                        <a href="index.php?view=<?= $item['MaBaoTri'] ?>"
                          class="btn btn-info btn-sm"
                          title="Xem chi tiết">
                          <i class="bi bi-eye"></i>
                        </a>
                        <form action="index.php" method="POST" class="d-inline">
                          <input type="hidden" name="MaBaoTri" value="<?= $item['MaBaoTri'] ?>">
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
                          data-bs-target="#deleteMaintenanceModal"
                          data-id="<?= $item['MaBaoTri'] ?>"
                          data-name="<?= htmlspecialchars($item['MaTaiSan'] . ' - ' . $item['TenThietBi'], ENT_QUOTES, 'UTF-8') ?>">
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
                  unset($urlCurrent['view']);
                  ?>

                  <?php $urlCurrent['page'] = $currentPageNumber - 1; ?>

                  <li class="page-item <?= $currentPageNumber <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link" href="?<?= htmlspecialchars(http_build_query($urlCurrent)) ?>">Previous</a>
                  </li>
                  <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <?php $urlCurrent['page'] = $i; ?>

                    <li class="page-item <?= ((int)$currentPageNumber === $i) ? 'active' : '' ?>">
                      <a class="page-link" href="?<?= htmlspecialchars(http_build_query($urlCurrent)) ?>"><?= $i ?></a>
                    </li>
                  <?php endfor ?>
                  <?php $urlCurrent['page'] = $currentPageNumber + 1; ?>
                  <li class="page-item <?= $currentPageNumber >= $totalPages ? 'disabled' : '' ?>">
                    <a class="page-link" href="?<?= htmlspecialchars(http_build_query($urlCurrent)) ?>">Next</a>
                  </li>
                </ul>
              </nav>

            </div>
          </div>
        </div>
      </div>

      <!-- Modal Thêm -->
      <div class="modal fade" id="createMaintenanceModal" tabindex="-1" aria-labelledby="createMaintenanceModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="createMaintenanceModalLabel">Thêm Phiếu Bảo Trì Mới</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <?php require_once "create.php"; ?>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
              <button type="submit" class="btn btn-primary" form="createMaintenanceForm" name="btnAdd">Thêm phiếu bảo trì</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Modal Xem -->
      <div class="modal fade" id="detailMaintenanceModal" tabindex="-1" aria-labelledby="detailMaintenanceModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="detailMaintenanceModalLabel">Thông Tin Phiếu Bảo Trì</h5>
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
      <div class="modal fade" id="editMaintenanceModal" tabindex="-1" aria-labelledby="editMaintenanceModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="editMaintenanceModalLabel">Sửa Thông Tin Bảo Trì</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <?php require_once 'edit.php'; ?>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
              <button type="submit" class="btn btn-primary" form="editMaintenanceForm" name="btnEdit">Lưu thay đổi</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Modal Xóa -->
      <div class="modal fade" tabindex="-1" id="deleteMaintenanceModal" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Xác Nhận Xóa</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              Bạn có chắc chắn muốn xóa phiếu bảo trì
              <strong id="deleteMaintenanceName"></strong> không?
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
              <form action="index.php" method="POST">
                <input type="hidden" name="MaBaoTri" id="deleteMaintenanceId">
                <button type="submit" name="btnDelete" class="btn btn-danger">Xóa</button>
              </form>
            </div>
          </div>
        </div>
      </div>

      <?php require_once __DIR__ . '/../../includes/toast.php'; ?>

    </main>

    <?php require_once __DIR__ . '/../../includes/footer.php'; ?>

    <!-- JS -->
    <?php require_once __DIR__ . '/../../includes/layout-bottom.php'; ?>
    <script>
      window.maintenancePage = {
        openDetail: <?= isset($_GET['view']) ? 'true' : 'false' ?>,
        openEdit: <?= ($openEdit || (!empty($errors) && isset($_POST['btnEdit']))) ? 'true' : 'false' ?>,
        openCreate: <?= !empty($errors) && isset($_POST['btnAdd']) ? 'true' : 'false' ?>
      };
    </script>
    <script src="../../assets/js/maintenance.js"></script>
  </div>
</body>
</html>
