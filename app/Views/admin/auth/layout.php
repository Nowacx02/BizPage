<?php
use App\Core\Session;

$flashes = Session::takeFlashes();
?>
<!doctype html>
<html lang="pl" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Logowanie – Panel administracyjny</title>
  <meta name="robots" content="noindex, nofollow">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@300;400;600;700&display=swap">
  <link rel="stylesheet" href="<?= e(asset('assets/vendor/bootstrap-icons/bootstrap-icons.min.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('admin-assets/css/adminlte.min.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('admin-assets/css/admin.css')) ?>">
</head>
<body class="login-page bg-body-secondary">
  <div class="login-box">
    <div class="login-logo">
      <a href="<?= e(url('/admin')) ?>"><i class="bi bi-truck-front text-warning"></i> <b>CMS</b></a>
      <div class="fs-6 text-secondary">Panel administracyjny</div>
    </div>
    <div class="card">
      <div class="card-body login-card-body">
<?php foreach ($flashes as $flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?>" role="alert"><?= e($flash['message']) ?></div>
<?php endforeach; ?>
<?= $content ?>
      </div>
    </div>
  </div>
  <script src="<?= e(asset('admin-assets/js/admin.js')) ?>"></script>
</body>
</html>
