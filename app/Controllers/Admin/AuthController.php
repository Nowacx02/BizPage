<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\View;

final class AuthController
{
    public function loginForm(): void
    {
        if (Auth::user() !== null) {
            redirect(url('/admin'));
        }
        $this->render('login', ['email' => '']);
    }

    public function login(): void
    {
        $email = (string) input('email');
        $error = Auth::attempt($email, (string) ($_POST['haslo'] ?? ''));
        if ($error !== null) {
            $this->render('login', ['email' => $email, 'error' => $error]);
            return;
        }
        redirect(url('/admin'));
    }

    public function logout(): void
    {
        Auth::logout();
        flash('success', 'Wylogowano. Do zobaczenia!');
        redirect(url('/admin/logowanie'));
    }

    private function render(string $view, array $data = []): void
    {
        echo View::render('admin/auth/' . $view, $data, 'admin/auth/layout');
    }
}
