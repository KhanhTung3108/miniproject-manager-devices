<?php
$pageTitle = 'Nhân viên | Device Manager';
$currentPage = 'employees';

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
          <h3 class="mb-0">Danh sách nhân viên </h3>
        </div>
      </div>

      <div class="app-content">
        <div class="container-fluid">

          <div class="card">
            <div class="card-header">
              <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <h3 class="card-title mb-0">Quản lý nhân viên</h3>
                <div class="card-tools">
                  <a href="./create.php" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createEmployeesModal">
                    <i class="bi bi-plus-lg"></i> Thêm nhân viên
                  </a>
                </div>
              </div>
            </div>

            <div class="card-body table-responsive">
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th>STT</th>
                    <th>Mã nhân sự</th>
                    <th>Họ tên</th>
                    <th>Email</th>
                    <th>SDT</th>
                    <th>Chức vụ</th>
                    <th>Trạng thái</th>
                    <th>Ngày tạo</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($data as $index => $item): ?>
                    <tr>
                      <td><?= $index + 1; ?></td>
                      <td><?= $item["MaNhanSu"] ?></td>
                      <td><?= $item["HoTen"] ?></td>
                      <td><?= $item["Email"] ?></td>
                      <td><?= $item["SDT"] ?></td>
                      <td><?= $item["ChucVu"] ?></td>
                      <td>
                        <?php
                        if ($item['Status'] === 'dang_lam') {
                          echo '<span class="badge text-bg-success">Đang làm</span>';
                        } elseif ($item['Status'] === 'da_nghi') {
                          echo '<span class="badge text-bg-danger">Đã nghỉ</span>';
                        } else {
                          echo '<span class="badge text-bg-secondary">Không xác định</span>';
                        }
                        ?>
                      </td>
                      <td><?= $item["NgayTao"] ?></td>
                      <td>
                        <a href="index.php?view=<?= $item['MaNV'] ?>"
                          class="btn btn-info btn-sm"
                          title="Xem chi tiết">
                          <i class="bi bi-eye"></i>
                        </a>
                        <form action="index.php" method="POST" class="d-inline">
                          <input type="hidden" name="MaNV" value="<?= $item['MaNV'] ?>">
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
                          data-bs-target="#deleteEmployeesModal"
                          data-id="<?= $item['MaNV'] ?>"
                          data-name="<?= htmlspecialchars($item['HoTen']) ?>">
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
      <!-- Modal  -->
      <!-- Modal Thêm  -->
      <div class="modal fade" id="createEmployeesModal" tabindex="-1" aria-labelledby="createEmployeesModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="createEmployeesModalLabel">Thêm Nhân Viên Mới</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <?php require_once "create.php"; ?>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
              <button type="submit" class="btn btn-primary" form="createEmployeesForm" name="btnAdd">Thêm nhân viên</button>
            </div>
          </div>
        </div>
      </div>
      <!-- Modal Xem  -->
      <div class="modal fade" id="detailEmployeesModal" tabindex="-1" aria-labelledby="detailEmployeesModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="detailEmployeesModalLabel">Thông Tin Nhân Viên</h5>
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
      <div class="modal fade" id="editEmployeesModal" tabindex="-1" aria-labelledby="editEmployeesModal" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="editEmployeesModal">Sửa Thông Tin Nhân Viên</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <?php require_once 'edit.php'; ?>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
              <button type="submit" class="btn btn-primary" form="editEmployeesForm" name="btnEdit">Lưu thay đổi</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Modal Xóa  -->
      <div class="modal fade" tabindex="-1" id="deleteEmployeesModal" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Xác Nhận Xóa</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              Bạn có chắc chắn muốn xóa danh mục
              <strong id="deleteEmployeesName"></strong> không?
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
              <form action="index.php" method="POST">
                <input type="hidden" name="MaNV" id="deleteEmployeesId">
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
      window.employeesPage = {
        openDetail: <?= isset($_GET['view']) ? 'true' : 'false' ?>,
        openEdit: <?= ($openEdit || (!empty($errors) && isset($_POST['btnEdit']))) ? 'true' : 'false' ?>,
        openCreate: <?= !empty($errors) && isset($_POST['btnAdd']) ? 'true' : 'false' ?>
      };
    </script>
    <script src="../../assets//js/employees.js"></script>
  </div>