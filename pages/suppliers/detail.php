<?php if (!empty($suplierDetail)): ?>
  <div class="card mb-3">
    <div class="card-body">
      <div class="row g-3">

        <div class="col-md-6">
          <label for="TenNCC" class="form-label">Tên Nhà Cung Cấp<span class="text-danger">*</span></label>
          <input type="text" class="form-control " id="TenNCC"
            value="<?= htmlspecialchars($suplierDetail['TenNCC'] ?? '') ?>"
            name="TenNCC" placeholder="Nhập tên nhà cung cấp" readonly>
        </div>

        <div class="col-md-6">
          <label for="SDT" class="form-label">Số Điện Thoại<span class="text-danger">*</span></label>
          <input type="text" class="form-control" id="SDT"
            value="<?= htmlspecialchars($suplierDetail['SDT'] ?? '') ?>"
            name="SDT" placeholder="Nhập tên số điện thoại" readonly>
        
        </div>

        <div class="col-md-6">
          <label for="Email" class="form-label">Email<span class="text-danger">*</span></label>
          <input type="text" class="form-control " id="Email"
            value="<?= htmlspecialchars($suplierDetail['Email'] ?? '') ?>"
            name="Email" placeholder="Nhập email" readonly>
          
        </div>

        <div class="col-md-6">
          <label for="DiaChi" class="form-label">Địa Chỉ<span class="text-danger">*</span></label>
          <input type="text" class="form-control " id="DiaChi"
            value="<?= htmlspecialchars($suplierDetail['DiaChi'] ?? '') ?>"
            name="DiaChi" placeholder="Nhập địa chỉ" readonly>
          
        </div>

        <div class="col-md-12">
          <label for="MoTa" class="form-label">Mô tả</label>
          <textarea class="form-control" id="MoTa" name="MoTa" rows="4" placeholder="Nhập mô tả nhà cung cấp..." readonly><?= htmlspecialchars($suplierDetail['MoTa'] ?? '') ?></textarea>
        </div>

      </div>
    </div>
  </div>
<?php else: ?>
  <p class="text-danger">Không tìm thấy nhà cung cấp!</p>
<?php endif ?>