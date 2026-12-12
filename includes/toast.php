<?php
$msg = $_SESSION['msg'] ?? '';
unset($_SESSION['msg']);
?>
<?php if ($msg !== ''): ?>
  <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1100">
    <div id="liveToast" class="toast" role="alert">
      <div class="toast-header">
        <strong class="me-auto">Thông báo</strong>
        <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
      </div>
      <div class="toast-body"><?= htmlspecialchars($msg) ?></div>
    </div>
  </div>
<?php endif; ?>