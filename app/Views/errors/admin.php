<?php
/**
 * @var int $code
 * @var string $message
 */
?>
<!DOCTYPE html>
<html lang="pl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= (int) $code ?> – Panel administracyjny</title>
  <link rel="stylesheet" href="<?= e(asset('admin-assets/css/adminlte.min.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('assets/vendor/bootstrap-icons/bootstrap-icons.min.css')) ?>">
</head>
<body class="bg-body-secondary d-flex align-items-center justify-content-center" style="min-height:100vh">
  <div class="card shadow-sm" style="max-width:520px">
    <div class="card-body p-5 text-center">
      <div class="display-4 fw-bold text-warning mb-3"><?= (int) $code ?></div>
      <p class="lead"><?= e($message) ?></p>
      <a href="<?= e(url('/admin')) ?>" class="btn btn-primary mt-2"><i class="bi bi-house"></i> Wróć do panelu</a>
    </div>
  </div>
</body>
</html>