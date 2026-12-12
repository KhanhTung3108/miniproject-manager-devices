<?php if ($categoryDetail): ?>
  <div class="card mb-3">
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-12">
          <label for="TenDanhMuc" class="form-label">Tên Danh Mục<span class="text-danger">*</span></label>
          <input type="text" class="form-control" id="TenDanhMuc"
            value="<?= htmlspecialchars($categoryDetail['TenDanhMuc'] ?? '') ?>"
            name="TenDanhMuc" placeholder="Nhập tên danh mục" readonly>
        </div>

        <div class="col-md-12">
          <label for="MoTa" class="form-label">Mô tả</label>
          <textarea class="form-control" id="MoTa" name="MoTa" rows="4" placeholder="Nhập mô tả thiết bị..." readonly><?= htmlspecialchars($categoryDetail['MoTa'] ?? '') ?></textarea>
        </div>

      </div>
    </div>
  </div>
<?php else: ?>
  <p class="text-danger">Không tìm thấy danh mục!</p>
<?php endif ?>