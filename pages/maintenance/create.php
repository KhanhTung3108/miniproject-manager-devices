<?php
$devices = getAll("
    SELECT MaTB, MaTaiSan, TenThietBi
    FROM thietbi
    WHERE TrangThai IN ('co_san', 'bao_tri', 'hong')
    ORDER BY TenThietBi ASC
");
$employees = getAll("
    SELECT u.MaTK, nv.HoTen
    FROM users u
    INNER JOIN nhanvien nv ON u.MaTK = nv.MaTK
    WHERE u.Status = 'active'
    ORDER BY nv.HoTen ASC
");
$technicians = getAll("
    SELECT u.MaTK, nv.HoTen
    FROM users u
    INNER JOIN nhanvien nv ON u.MaTK = nv.MaTK
    WHERE u.Status = 'active'
    AND nv.ChucVu = 'Kỹ thuật viên'
    ORDER BY nv.HoTen ASC
");
?>


<form action="index.php" method="POST" id="createMaintenanceForm">
  <div class="card mb-3">
    <div class="card-header">
      <h5 class="card-title mb-0">Thông Tin Thiết Bị</h5>
    </div>
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-12">
          <label for="MaTB" class="form-label">Thiết bị <span class="text-danger">*</span></label>
          <select class="form-select <?= isset($errors['MaTB']) ? 'is-invalid' : '' ?>" id="MaTB" name="MaTB">
            <option value="">-- Chọn thiết bị --</option>
            <?php foreach ($devices as $device): ?>
              <option value="<?= $device['MaTB'] ?>" <?= ($dataAdd['MaTB'] ?? '') == $device['MaTB'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($device['MaTaiSan'] . ' - ' . $device['TenThietBi']) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <?php if (isset($errors['MaTB'])): ?>
            <div class="text-danger small mt-1"><?= $errors['MaTB'] ?></div>
          <?php endif; ?>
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
          <label for="LoaiBaoTri" class="form-label">Loại bảo trì <span class="text-danger">*</span></label>
          <select class="form-select <?= isset($errors['LoaiBaoTri']) ? 'is-invalid' : '' ?>" id="LoaiBaoTri" name="LoaiBaoTri">
            <option value="">-- Chọn loại bảo trì --</option>
            <option value="sua_chua" <?= ($dataAdd['LoaiBaoTri'] ?? '') == 'sua_chua' ? 'selected' : '' ?>>Sửa chữa</option>
            <option value="bao_duong" <?= ($dataAdd['LoaiBaoTri'] ?? '') == 'bao_duong' ? 'selected' : '' ?>>Bảo dưỡng</option>
          </select>
          <?php if (isset($errors['LoaiBaoTri'])): ?>
            <div class="text-danger small mt-1"><?= $errors['LoaiBaoTri'] ?></div>
          <?php endif; ?>
        </div>

        <div class="col-md-6">
          <label for="NgayBaoTri" class="form-label">Ngày bảo trì <span class="text-danger">*</span></label>
          <input type="date" class="form-control <?= isset($errors['NgayBaoTri']) ? 'is-invalid' : '' ?>"
            id="NgayBaoTri" name="NgayBaoTri"
            value="<?= htmlspecialchars($dataAdd['NgayBaoTri'] ?? date('Y-m-d')) ?>">
          <?php if (isset($errors['NgayBaoTri'])): ?>
            <div class="text-danger small mt-1"><?= $errors['NgayBaoTri'] ?></div>
          <?php endif; ?>
        </div>

        <div class="col-md-12">
          <label for="NoiDung" class="form-label">Nội dung bảo trì <span class="text-danger">*</span></label>
          <textarea class="form-control <?= isset($errors['NoiDung']) ? 'is-invalid' : '' ?>"
            id="NoiDung" name="NoiDung" rows="3"
            placeholder="Nhập nội dung bảo trì"><?= htmlspecialchars($dataAdd['NoiDung'] ?? '') ?></textarea>
          <?php if (isset($errors['NoiDung'])): ?>
            <div class="text-danger small mt-1"><?= $errors['NoiDung'] ?></div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

  <div class="card mb-3">
    <div class="card-header">
      <h5 class="card-title mb-0">Thông Tin Nhân Sự Và Kết Quả</h5>
    </div>
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-6">
          <label for="NguoiBaoHong" class="form-label">Người báo hỏng</label>
          <select class="form-select <?= isset($errors['NguoiBaoHong']) ? 'is-invalid' : '' ?>" id="NguoiBaoHong" name="NguoiBaoHong">
            <option value="">-- Chọn người báo hỏng --</option>
            <?php foreach ($employees as $employee): ?>
              <option value="<?= $employee['MaTK'] ?>" <?= ($dataAdd['NguoiBaoHong'] ?? '') == $employee['MaTK'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($employee['HoTen']) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <?php if (isset($errors['NguoiBaoHong'])): ?>
            <div class="text-danger small mt-1"><?= $errors['NguoiBaoHong'] ?></div>
          <?php endif; ?>
        </div>

        <div class="col-md-6">
          <label for="NguoiXuLy" class="form-label">Người xử lý</label>
          <select class="form-select <?= isset($errors['NguoiXuLy']) ? 'is-invalid' : '' ?>" id="NguoiXuLy" name="NguoiXuLy">
            <option value="">-- Chọn người xử lý --</option>
            <?php foreach ($technicians as $employee): ?>
              <option value="<?= $employee['MaTK'] ?>" <?= ($dataAdd['NguoiXuLy'] ?? '') == $employee['MaTK'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($employee['HoTen']) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <?php if (isset($errors['NguoiXuLy'])): ?>
            <div class="text-danger small mt-1"><?= $errors['NguoiXuLy'] ?></div>
          <?php endif; ?>
        </div>

        <div class="col-md-4">
          <label for="NgayHoanThanh" class="form-label">Ngày hoàn thành</label>
          <input type="date" class="form-control <?= isset($errors['NgayHoanThanh']) ? 'is-invalid' : '' ?>"
            id="NgayHoanThanh" name="NgayHoanThanh"
            value="<?= htmlspecialchars($dataAdd['NgayHoanThanh'] ?? '') ?>">
          <?php if (isset($errors['NgayHoanThanh'])): ?>
            <div class="text-danger small mt-1"><?= $errors['NgayHoanThanh'] ?></div>
          <?php endif; ?>
        </div>

        <div class="col-md-4">
          <label for="ChiPhi" class="form-label">Chi phí (VNĐ)</label>
          <input type="number" min="0" step="1000"
            class="form-control <?= isset($errors['ChiPhi']) ? 'is-invalid' : '' ?>"
            id="ChiPhi" name="ChiPhi"
            value="<?= htmlspecialchars($dataAdd['ChiPhi'] ?? '0') ?>"
            placeholder="Nhập chi phí">
          <?php if (isset($errors['ChiPhi'])): ?>
            <div class="text-danger small mt-1"><?= $errors['ChiPhi'] ?></div>
          <?php endif; ?>
        </div>

        <div class="col-md-4">
          <label for="TrangThai" class="form-label">Trạng thái</label>
          <select class="form-select <?= isset($errors['TrangThai']) ? 'is-invalid' : '' ?>" id="TrangThai" name="TrangThai">
            <option value="cho_xu_ly" <?= ($dataAdd['TrangThai'] ?? 'cho_xu_ly') == 'cho_xu_ly' ? 'selected' : '' ?>>Chờ xử lý</option>
            <option value="dang_xu_ly" <?= ($dataAdd['TrangThai'] ?? '') == 'dang_xu_ly' ? 'selected' : '' ?>>Đang xử lý</option>
            <option value="hoan_thanh" <?= ($dataAdd['TrangThai'] ?? '') == 'hoan_thanh' ? 'selected' : '' ?>>Hoàn thành</option>
            <option value="da_huy" <?= ($dataAdd['TrangThai'] ?? '') == 'da_huy' ? 'selected' : '' ?>>Đã hủy</option>
          </select>
          <?php if (isset($errors['TrangThai'])): ?>
            <div class="text-danger small mt-1"><?= $errors['TrangThai'] ?></div>
          <?php endif; ?>
        </div>

        <div class="col-md-12">
          <label for="KetQua" class="form-label">Kết quả xử lý</label>
          <textarea class="form-control <?= isset($errors['KetQua']) ? 'is-invalid' : '' ?>"
            id="KetQua" name="KetQua" rows="3"
            placeholder="Nhập kết quả xử lý"><?= htmlspecialchars($dataAdd['KetQua'] ?? '') ?></textarea>
          <?php if (isset($errors['KetQua'])): ?>
            <div class="text-danger small mt-1"><?= $errors['KetQua'] ?></div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</form>