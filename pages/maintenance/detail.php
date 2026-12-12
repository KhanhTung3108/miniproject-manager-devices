<?php if ($maintenanceDetail): ?>
  <form action="index.php" method="POST" id="detailMaintenanceForm">
    <div class="card mb-3">
      <div class="card-header">
        <h5 class="card-title mb-0">Thông Tin Thiết Bị</h5>
      </div>
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-6">
            <label for="MaTaiSan" class="form-label">Mã Thiết Bị</label>
            <input type="text" class="form-control"
              value="<?= htmlspecialchars($maintenanceDetail['MaTaiSan'] ?? '') ?>"
              id="MaTaiSan" readonly>
          </div>

          <div class="col-md-6">
            <label for="TenThietBi" class="form-label">Tên Thiết Bị</label>
            <input type="text" class="form-control"
              value="<?= htmlspecialchars($maintenanceDetail['TenThietBi'] ?? '') ?>"
              id="TenThietBi" readonly>
          </div>
        </div>
      </div>
    </div>

    <div class="card mb-3">
      <div class="card-header">
        <h5 class="card-title mb-0">Thông Tin Bảo Trì</h5>
      </div>
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-6">
            <label for="LoaiBaoTri" class="form-label">Loại bảo trì</label>
            <input type="text" class="form-control"
              value="<?= $maintenanceDetail['LoaiBaoTri'] === 'sua_chua' ? 'Sửa chữa' : 'Bảo dưỡng' ?>"
              id="LoaiBaoTri" readonly>
          </div>

          <div class="col-md-6">
            <label for="TrangThai" class="form-label">Trạng thái</label>
            <input type="text" class="form-control"
              value="<?php
                      $status = [
                        'cho_xu_ly' => 'Chờ xử lý',
                        'dang_xu_ly' => 'Đang xử lý',
                        'hoan_thanh' => 'Hoàn thành',
                        'da_huy' => 'Đã hủy'
                      ];
                      echo $status[$maintenanceDetail['TrangThai']] ?? 'Không xác định';
                      ?>"
              id="TrangThai" readonly>
          </div>

          <div class="col-md-6">
            <label for="NgayBaoTri" class="form-label">Ngày bảo trì</label>
            <input type="text" class="form-control"
              value="<?= !empty($maintenanceDetail['NgayBaoTri']) ? date('d/m/Y', strtotime($maintenanceDetail['NgayBaoTri'])) : '' ?>"
              id="NgayBaoTri" readonly>
          </div>

          <div class="col-md-6">
            <label for="NgayHoanThanh" class="form-label">Ngày hoàn thành</label>
            <input type="text" class="form-control"
              value="<?= !empty($maintenanceDetail['NgayHoanThanh']) ? date('d/m/Y', strtotime($maintenanceDetail['NgayHoanThanh'])) : 'Chưa hoàn thành' ?>"
              id="NgayHoanThanh" readonly>
          </div>

          <div class="col-md-12">
            <label for="NoiDung" class="form-label">Nội dung bảo trì</label>
            <textarea class="form-control" id="NoiDung" rows="3" readonly><?= htmlspecialchars($maintenanceDetail['NoiDung'] ?? '') ?></textarea>
          </div>
        </div>
      </div>
    </div>

    <div class="card mb-3">
      <div class="card-header">
        <h5 class="card-title mb-0">Thông Tin Nhân Sự Và Chi Phí</h5>
      </div>
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-6">
            <label for="NguoiBaoHong" class="form-label">Người báo hỏng</label>
            <input type="text" class="form-control"
              value="<?= htmlspecialchars($maintenanceDetail['TenNguoiBaoHong'] ?? 'Chưa xác định') ?>"
              id="NguoiBaoHong" readonly>
          </div>

          <div class="col-md-6">
            <label for="NguoiXuLy" class="form-label">Người xử lý</label>
            <input type="text" class="form-control"
              value="<?= htmlspecialchars($maintenanceDetail['TenNguoiXuLy'] ?? 'Chưa phân công') ?>"
              id="NguoiXuLy" readonly>
          </div>

          <div class="col-md-6">
            <label for="ChiPhi" class="form-label">Chi phí</label>
            <input type="text" class="form-control"
              value="<?= number_format((float)($maintenanceDetail['ChiPhi'] ?? 0), 0, ',', '.') ?> VNĐ"
              id="ChiPhi" readonly>
          </div>

          <div class="col-md-6">
            <label for="NgayTao" class="form-label">Ngày tạo phiếu</label>
            <input type="text" class="form-control"
              value="<?= !empty($maintenanceDetail['NgayTao']) ? date('d/m/Y H:i', strtotime($maintenanceDetail['NgayTao'])) : '' ?>"
              id="NgayTao" readonly>
          </div>

          <div class="col-md-12">
            <label for="KetQua" class="form-label">Kết quả xử lý</label>
            <textarea class="form-control" id="KetQua" rows="3" readonly><?= htmlspecialchars($maintenanceDetail['KetQua'] ?? '') ?></textarea>
          </div>
        </div>
      </div>
    </div>
  </form>
<?php endif ?>