<?php
$categories = getAll("SELECT * FROM danhmuc");
$supplies = getAll("SELECT * FROM nhacungcap");
$status = [
  'co_san' => 'Có sẵn',
  'hong' => 'Hỏng',
  'da_thanh_ly' => 'Đã thanh lý'
];
?>

<form action="index.php" method="POST" id="createDeviceForm">
  <div class="card mb-3">
    <div class="card-header">
      <h5 class="card-title mb-0">Thông Tin Thiết Bị</h5>
    </div>
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-6">
          <label for="MaTaiSan" class="form-label">Mã Thiết Bị <span class="text-danger">*</span></label>
          <input type="text" class="form-control <?= isset($errors['MaTaiSan']) ? 'is-invalid' : '' ?>" id="MaTaiSan"
            value="<?= htmlspecialchars($dataAdd['MaTaiSan'] ?? '') ?>"
            name="MaTaiSan" placeholder="Nhập mã thiết bị">
          <?php if (isset($errors['MaTaiSan'])): ?>
            <div class="text-danger small mt-1"><?= $errors['MaTaiSan'] ?></div>
          <?php endif; ?>
        </div>

        <div class="col-md-6">
          <label for="TenThietBi" class="form-label">Tên Thiết Bị <span class="text-danger">*</span></label>
          <input type="text" class="form-control <?= isset($errors['TenThietBi']) ? 'is-invalid' : '' ?>"
            value="<?= htmlspecialchars($dataAdd['TenThietBi'] ?? '') ?>"
            id="TenThietBi" name="TenThietBi" placeholder="Nhập tên thiết bị">
          <?php if (isset($errors['TenThietBi'])): ?>
            <div class="text-danger small mt-1"><?= $errors['TenThietBi'] ?></div>
          <?php endif; ?>
        </div>

        <div class="col-md-6">
          <label for="MaDanhMuc" class="form-label">Danh Mục<span class="text-danger">*</span></label>
          <select class="form-select <?= isset($errors['MaDanhMuc']) ? 'is-invalid' : '' ?>" id="MaDanhMuc" name="MaDanhMuc">
            <option value="">-- Chọn danh mục --</option>
            <?php foreach ($categories as $item): ?>
              <option value="<?= $item['MaDanhMuc'] ?>"
                <?= ($dataAdd['MaDanhMuc'] ?? '') == $item['MaDanhMuc'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($item['TenDanhMuc']) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <?php if (isset($errors['MaDanhMuc'])): ?>
            <div class="text-danger small mt-1"><?= $errors['MaDanhMuc'] ?></div>
          <?php endif; ?>
        </div>

        <div class="col-md-6">
          <label for="MaNCC" class="form-label">Nhà cung cấp</label>
          <select class="form-select <?= isset($errors['MaNCC']) ? 'is-invalid' : '' ?>" id="MaNCC" name="MaNCC">
            <option value="">-- Chọn nhà cung cấp --</option>
            <?php foreach ($supplies as $item): ?>
              <option value="<?= $item['MaNCC'] ?>"
                <?= ($dataAdd['MaNCC'] ?? '') == $item['MaNCC'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($item['TenNCC']) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <?php if (isset($errors['MaNCC'])): ?>
            <div class="text-danger small mt-1"><?= $errors['MaNCC'] ?></div>
          <?php endif; ?>
        </div>

        <div class="col-md-6">
          <label for="ThuongHieu" class="form-label">Thương hiệu</label>
          <input type="text" class="form-control <?= isset($errors['ThuongHieu']) ? 'is-invalid' : '' ?>"
            value="<?= htmlspecialchars($dataAdd['ThuongHieu'] ?? '') ?>"
            id="ThuongHieu" name="ThuongHieu" placeholder="VD: Dell, HP, Logitech">
          <?php if (isset($errors['ThuongHieu'])): ?>
            <div class="text-danger small mt-1"><?= $errors['ThuongHieu'] ?></div>
          <?php endif; ?>
        </div>

        <div class="col-md-6">
          <label for="Model" class="form-label">Model<span class="text-danger">*</span></label>
          <input type="text" class="form-control <?= isset($errors['Model']) ? 'is-invalid' : '' ?>"
            value="<?= htmlspecialchars($dataAdd['Model'] ?? '') ?>"
            id="Model" name="Model" placeholder="Nhập model thiết bị">
          <?php if (isset($errors['Model'])): ?>
            <div class="text-danger small mt-1"><?= $errors['Model'] ?></div>
          <?php endif; ?>
        </div>

        <div class="col-md-6">
          <label for="SoSerial" class="form-label">Số Serial</label>
          <input type="text" class="form-control <?= isset($errors['SoSerial']) ? 'is-invalid' : '' ?>"
            value="<?= htmlspecialchars($dataAdd['SoSerial'] ?? '') ?>"
            id="SoSerial" name="SoSerial" placeholder="Nhập số Serial">
          <?php if (isset($errors['SoSerial'])): ?>
            <div class="text-danger small mt-1"><?= $errors['SoSerial'] ?></div>
          <?php endif; ?>
        </div>

        <div class="col-md-6">
        <label for="TrangThai" class="form-label">Trạng thái</label>
        <select class="form-select <?= isset($errors['TrangThai']) ? 'is-invalid' : '' ?>" id="TrangThai" name="TrangThai">
          <?php foreach ($status as $key => $value): ?>
            <option value="<?= $key ?>"
              <?= ($dataAdd['TrangThai'] ?? 'co_san') == $key ? 'selected' : '' ?>>
              <?= htmlspecialchars($value) ?>
            </option>
          <?php endforeach ?>
        </select>
        <?php if (isset($errors['TrangThai'])): ?>
          <div class="text-danger small mt-1"><?= $errors['TrangThai'] ?></div>
        <?php endif; ?>
      </div>

      <div class="col-md-12">
        <label for="MoTa" class="form-label">Mô tả</label>
        <textarea class="form-control" id="MoTa" name="MoTa" rows="4" placeholder="Nhập mô tả thiết bị..."><?= htmlspecialchars($dataAdd['MoTa'] ?? '') ?></textarea>
      </div>

    </div>
  </div>
  </div>
  <div class="card mb-3">
    <div class="card-header">
      <h5 class="card-title mb-0">Thông tin mua hàng</h5>
    </div>
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-4">
          <label for="NgayMua" class="form-label">Ngày mua</label>
          <input type="date" class="form-control <?= isset($errors['NgayMua']) ? 'is-invalid' : '' ?>"
            value="<?= htmlspecialchars($dataAdd['NgayMua'] ?? '') ?>"
            id="NgayMua" name="NgayMua">
          <?php if (isset($errors['NgayMua'])): ?>
            <div class="text-danger small mt-1"><?= $errors['NgayMua'] ?></div>
          <?php endif; ?>
        </div>

        <div class="col-md-4">
          <label for="GiaMua" class="form-label">Giá mua (VNĐ)</label>
          <input type="number" class="form-control <?= isset($errors['GiaMua']) ? 'is-invalid' : '' ?>"
            value="<?= htmlspecialchars($dataAdd['GiaMua'] ?? '') ?>"
            id="GiaMua" name="GiaMua" placeholder="Nhập giá mua">
          <?php if (isset($errors['GiaMua'])): ?>
            <div class="text-danger small mt-1"><?= $errors['GiaMua'] ?></div>
          <?php endif; ?>
        </div>

        <div class="col-md-4">
          <label for="HanBaoHanh" class="form-label">Hạn bảo hành </label>
          <input type="date" class="form-control <?= isset($errors['HanBaoHanh']) ? 'is-invalid' : '' ?>"
            value="<?= htmlspecialchars($dataAdd['HanBaoHanh'] ?? '') ?>"
            id="HanBaoHanh" name="HanBaoHanh">
          <?php if (isset($errors['HanBaoHanh'])): ?>
            <div class="text-danger small mt-1"><?= $errors['HanBaoHanh'] ?></div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</form>