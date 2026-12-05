        <p class="login-box-msg">Zaloguj się, aby zarządzać treścią strony</p>
<?php if (!empty($error)): ?>
        <div class="alert alert-danger" role="alert"><i class="bi bi-exclamation-triangle"></i> <?= e($error) ?></div>
<?php endif; ?>
        <form action="<?= e(url('/admin/logowanie')) ?>" method="post">
          <?= csrf_field() ?>
          <label for="email" class="form-label">Adres e-mail</label>
          <div class="input-group mb-3">
            <input type="email" id="email" name="email" class="form-control" value="<?= e($email) ?>" autocomplete="username" required autofocus>
            <div class="input-group-text"><span class="bi bi-envelope"></span></div>
          </div>
          <label for="haslo" class="form-label">Hasło</label>
          <div class="input-group mb-3">
            <input type="password" id="haslo" name="haslo" class="form-control" autocomplete="current-password" required>
            <button type="button" class="btn btn-outline-secondary" data-pokaz-haslo="haslo" title="Pokaż hasło" aria-label="Pokaż hasło"><i class="bi bi-eye"></i></button>
          </div>
          <div class="d-grid mb-3">
            <button type="submit" class="btn btn-primary"><i class="bi bi-box-arrow-in-right"></i> Zaloguj się</button>
          </div>
        </form>
