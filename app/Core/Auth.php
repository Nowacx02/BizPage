<?php
declare(strict_types=1);

namespace App\Core;

final class Auth
{
    private static ?array $user = null;
    private static bool $loaded = false;

    public static function user(): ?array
    {
        if (!self::$loaded) {
            self::$loaded = true;
            $id = $_SESSION['uid'] ?? null;
            if ($id) {
                $user = db()->one('SELECT * FROM uzytkownicy WHERE id = ? AND aktywny = 1', [$id]);
                if ($user && hash_equals((string) ($_SESSION['ufp'] ?? ''), self::fingerprint($user))) {
                    self::$user = $user;
                } else {
                    unset($_SESSION['uid'], $_SESSION['ufp']);
                }
            }
        }
        return self::$user;
    }

    //LOGOWANIE
    public static function attempt(string $email, string $password): ?string
    {
        $generic = 'Nieprawidłowy adres e-mail lub hasło.';
        $user = db()->one('SELECT * FROM uzytkownicy WHERE email = ?', [mb_strtolower(trim($email))]);
        if (!$user) {
            password_verify($password, '$2y$10$abcdefghijklmnopqrstuuJ2e3sTq2K0kQ6R7x9cS5m1q8y0o6Wm.');
            return $generic;
        }

        //BLOK
        if ($user['zablokowany_do'] !== null && strtotime($user['zablokowany_do']) > time()) {
            return 'Zbyt wiele nieudanych prób logowania. Spróbuj ponownie po ' . date('H:i', strtotime($user['zablokowany_do'])) . '.';
        }

        //SPRAWDZENIE HASŁA
        if (!password_verify($password, $user['haslo_hash'])) {
            $fails = (int) $user['nieudane_logowania'] + 1;
            $locked = $fails >= (int) config('security.max_login_attempts', 5);
            db()->update('uzytkownicy', [
                'nieudane_logowania' => $locked ? 0 : $fails,
                'zablokowany_do'     => $locked ? date('Y-m-d H:i:s', time() + 60 * (int) config('security.lock_minutes', 15)) : null,
            ], ['id' => $user['id']]);
            return $locked
                ? 'Zbyt wiele nieudanych prób. Konto zostało zablokowane na ' . config('security.lock_minutes', 15) . ' minut.'
                : $generic;
        }

        if (!(int) $user['aktywny']) {
            return 'To konto zostało wyłączone. Skontaktuj się z administratorem.';
        }

        $update = ['nieudane_logowania' => 0, 'zablokowany_do' => null, 'ostatnie_logowanie' => date('Y-m-d H:i:s')];
        if (password_needs_rehash($user['haslo_hash'], PASSWORD_DEFAULT)) {
            $update['haslo_hash'] = $user['haslo_hash'] = password_hash($password, PASSWORD_DEFAULT);
        }
        db()->update('uzytkownicy', $update, ['id' => $user['id']]);
        self::login($user);
        return null;
    }

    public static function login(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION['uid'] = (int) $user['id'];
        $_SESSION['ufp'] = self::fingerprint($user);
        self::$user = $user;
        self::$loaded = true;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
        self::$user = null;
    }

    private static function fingerprint(array $user): string
    {
        return hash('sha256', $user['id'] . '|' . $user['haslo_hash']);
    }
}
