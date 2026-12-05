<?php
declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOStatement;


final class Database
{
    private PDO $pdo;

    public function __construct(array $c)
    {
        $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $c['host'], $c['port'], $c['name']);
        $this->pdo = new PDO($dsn, $c['user'], $c['pass'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }

    public function run(string $sql, array $params = []): PDOStatement
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public function one(string $sql, array $params = []): ?array
    {
        $row = $this->run($sql, $params)->fetch();
        return $row === false ? null : $row;
    }

    public function update(string $table, array $data, array $where): int
    {
        if (!$data) {
            return 0;
        }
        $set = implode(', ', array_map(static fn (string $c): string => self::id($c) . ' = ?', array_keys($data)));
        [$cond, $params] = self::where($where);
        $sql = sprintf('UPDATE %s SET %s WHERE %s', self::id($table), $set, $cond);
        return $this->run($sql, [...array_values($data), ...$params])->rowCount();
    }

    public static function id(string $name): string
    {
        if (!preg_match('/^[a-z0-9_]+$/i', $name)) {
            throw new \InvalidArgumentException('Niedozwolona nazwa w zapytaniu: ' . $name);
        }
        return '`' . $name . '`';
    }

    private static function where(array $where): array
    {
        $parts = [];
        $params = [];
        foreach ($where as $column => $value) {
            $parts[] = self::id($column) . ' = ?';
            $params[] = $value;
        }
        return [implode(' AND ', $parts), $params];
    }
}