$dsn = 'mysql:host=' . getenv('DB_HOST') . ';dbname=' . getenv('DB_NAME') . ';charset=utf8mb4';

try {
    $pdo = new PDO($dsn, getenv('DB_USER'), getenv('DB_PASS'));
    $wersja = $pdo->query('SELECT VERSION()')->fetchColumn();
    echo 'PHP ' . PHP_VERSION . ' działa. Połączenie z bazą OK: MariaDB ' . $wersja;
} catch (PDOException $e) {
    echo 'PHP działa, ale błąd połączenia z bazą: ' . $e->getMessage();
}