<?php /** @var Throwable|null $error szczegóły tylko w trybie APP_DEBUG */ ?>
<!DOCTYPE html>
<html lang="pl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Błąd serwera</title>
  <style>
    body { font-family: system-ui, sans-serif; background: #f5f2ec; color: #24302a; margin: 0; padding: 60px 20px; }
    .box { max-width: 760px; margin: 0 auto; background: #fff; padding: 32px; border-radius: 8px; box-shadow: 0 4px 20px rgba(0,0,0,.06); }
    h1 { margin-top: 0; color: #d0692b; }
    pre { white-space: pre-wrap; background: #1c2621; color: #e8e4dc; padding: 16px; border-radius: 6px; font-size: 13px; overflow: auto; }
  </style>
</head>
<body>
  <div class="box">
    <h1>Coś poszło nie tak</h1>
    <p>Wystąpił nieoczekiwany błąd. Spróbuj odświeżyć stronę za chwilę.</p>
<?php if (!empty($error)): ?>
    <pre><?= htmlspecialchars(get_class($error) . ': ' . $error->getMessage() . "\n\n" . $error->getFile() . ':' . $error->getLine() . "\n\n" . $error->getTraceAsString(), ENT_QUOTES, 'UTF-8') ?></pre>
<?php endif; ?>
  </div>
</body>
</html>