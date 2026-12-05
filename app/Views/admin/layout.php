<?php
use App\Core\Auth;
use App\Core\Session;

$user = Auth::user();
$flashes = Session::takeFlashes();
$active = $active ?? '';
$menu = [
    ['pulpit', '/admin', 'bi-speedometer2', 'Pulpit'],
];
?>
<!doctype html>
<html lang="pl" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? 'Panel') ?> – Panel administracyjny</title>
  <meta name="robots" content="noindex, nofollow">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Source+Sans+3:ital,wght@0,300;0,400;0,600;0,700;1,400&display=swap">
  <link rel="stylesheet" href="<?= e(asset('assets/vendor/bootstrap-icons/bootstrap-icons.min.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('admin-assets/css/adminlte.min.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('admin-assets/css/admin.css')) ?>">
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">

  <nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Pokaż lub ukryj menu"><i class="bi bi-list"></i></a>
        </li>
      </ul>
      <ul class="navbar-nav ms-auto">
        <li class="nav-item dropdown user-menu">
          <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
            <i class="bi bi-person-circle"></i>
            <span class="d-none d-md-inline"><?= e($user['imie_nazwisko']) ?></span>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li class="dropdown-header"><?= e($user['email']) ?></li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <form method="post" action="<?= e(url('/admin/wyloguj')) ?>">
                <?= csrf_field() ?>
                <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right me-2"></i>Wyloguj</button>
              </form>
            </li>
          </ul>
        </li>
      </ul>
    </div>
  </nav>

  <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
      <a href="<?= e(url('/admin')) ?>" class="brand-link">
        <span class="brand-image brand-ikona"><i class="bi bi-truck-front"></i></span>
        <span class="brand-text fw-light">CMS</span>
      </a>
    </div>
    <div class="sidebar-wrapper">
      <nav class="mt-2">
        <ul class="nav sidebar-menu flex-column" role="navigation" aria-label="Menu panelu">
<?php foreach ($menu as [$key, $href, $icon, $label]): ?>
          <li class="nav-item">
            <a href="<?= e(url($href)) ?>" class="nav-link<?= $active === $key ? ' active' : '' ?>"<?= $active === $key ? ' aria-current="page"' : '' ?>>
              <i class="nav-icon bi <?= e($icon) ?>"></i>
              <p><?= e($label) ?></p>
            </a>
          </li>
<?php endforeach; ?>
        </ul>
      </nav>
    </div>
  </aside>

  <main class="app-main">
    <div class="app-content-header">
      <div class="container-fluid">
        <h3 class="mb-0"><?= e($title ?? '') ?></h3>
      </div>
    </div>

    <div class="app-content">
      <div class="container-fluid">
<?php foreach ($flashes as $flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert">
          <?= e($flash['message']) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Zamknij"></button>
        </div>
<?php endforeach; ?>
<?= $content ?>
      </div>
    </div>
  </main>

</div>

<script src="<?= e(asset('admin-assets/js/bootstrap.bundle.min.js')) ?>"></script>
<script src="<?= e(asset('admin-assets/js/adminlte.min.js')) ?>"></script>
<script src="<?= e(asset('admin-assets/js/admin.js')) ?>"></script>
</body>
</html>
