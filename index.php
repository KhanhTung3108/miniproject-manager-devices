<?php
$pageTitle = 'Tổng quan | Device Manager';
$currentPage = 'dashboard';

require_once __DIR__ . '/includes/functions.php';

$totalDevices = getOne("SELECT COUNT(*) FROM thietbi");
// echo '<pre>';
// print_r($totalDevices);
// echo '</pre>';
// exit();
$dashboard = getOne("
    SELECT
        COUNT(*) AS tong_thiet_bi,
        SUM(TrangThai = 'co_san') AS san_sang,
        SUM(TrangThai = 'bao_tri') AS bao_tri,
        SUM(TrangThai = 'hong') AS hong,
        SUM(TrangThai = 'da_thanh_ly') AS da_thanh_ly
    FROM thietbi
");
?>

<!doctype html>
<html lang="vi">

<?php require_once __DIR__ . '/includes/head.php'; ?>


<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

  <div class="app-wrapper">

    <?php require_once __DIR__ . '/includes/navbar.php'; ?>

    <?php require_once __DIR__ . '/includes/sidebar.php'; ?>

    <main class="app-main">

      <!-- Content Header -->
      <div class="app-content-header">

        <div class="container-fluid">

          <div class="row">

            <div class="col-sm-6">
              <h3 class="mb-0">Tổng quan</h3>
            </div>

            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-end">
                <li class="breadcrumb-item active">Tổng quan</li>
              </ol>
            </div>

          </div>

        </div>

      </div>

      <!-- Content -->
      <div class="app-content">

        <div class="container-fluid">

          <div class="row">

            <!-- Tổng thiết bị -->
            <div class="col-lg-3 col-6">

              <div class="small-box text-bg-primary">

                <div class="inner">
                  <h3><?= $dashboard['tong_thiet_bi'] ?></h3>
                  <p>Tổng thiết bị</p>
                </div>

                <i class="small-box-icon bi bi-pc-display"></i>

                <a href="./pages/devices/index.php" class="small-box-footer">
                  Xem chi tiết
                  <i class="bi bi-arrow-right-circle"></i>
                </a>

              </div>

            </div>

            <!-- Thiết bị sẵn sàng -->
            <div class="col-lg-3 col-6">

              <div class="small-box text-bg-success">

                <div class="inner">
                  <h3 ><?= $dashboard['san_sang'] ?></h3>
                  <p>Thiết bị đang có sẵn</p>
                </div>

                <i class="small-box-icon bi bi-check-circle"></i>

                <a href="./pages/devices/index.php?status=co_san" class="small-box-footer">
                  Xem chi tiết
                  <i class="bi bi-arrow-right-circle"></i>
                </a>

              </div>

            </div>

            
            <!-- Thiết bị bảo trì -->
            <div class="col-lg-3 col-6">

              <div class="small-box text-white text-bg-warning">

                <div class="inner">
                  <h3><?= $dashboard['bao_tri'] ?></h3>
                  <p>Đang bảo trì</p>
                </div>

                <i class="small-box-icon bi bi-tools"></i>

                <a href="./pages/devices/index.php?status=bao_tri" class="small-box-footer">
                  Xem chi tiết
                  <i class="bi bi-arrow-right-circle"></i>
                </a>

              </div>

            </div>
            <!-- Thiết bị hỏng  -->
            <div class="col-lg-3 col-6">
              <div class="small-box text-bg-danger">
                <div class="inner">
                  <h3><?= $dashboard['hong'] ?></h3>
                  <p>Thiết bị hỏng</p>
                </div>

                <i class="small-box-icon bi bi-exclamation-triangle"></i>

                <a href="./pages/devices/index.php?status=hong"
                  class="small-box-footer">
                  Xem chi tiết
                  <i class="bi bi-arrow-right-circle"></i>
                </a>
              </div>
            </div>
            <!-- Thiết bị đã thanh lý -->
            <div class="col-lg-3 col-6">
              <div class="small-box text-bg-secondary">
                <div class="inner">
                  <h3><?= $dashboard['da_thanh_ly'] ?></h3>
                  <p>Đã thanh lý</p>
                </div>

                <i class="small-box-icon bi bi-archive"></i>

                <a href="./pages/devices/index.php?status=da_thanh_ly"
                  class="small-box-footer">
                  Xem chi tiết
                  <i class="bi bi-arrow-right-circle"></i>
                </a>
              </div>
            </div>
          
  
          </div>
        </div>

      </div>

    </main>

    <?php require_once __DIR__ . '/includes/footer.php'; ?>

  </div>

  <?php require_once __DIR__ . '/includes/layout-bottom.php'; ?>