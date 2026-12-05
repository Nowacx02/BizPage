<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\View;

abstract class AdminController
{
    public function __construct()
    {
        if (Auth::user() === null) {
            redirect(url('/admin/logowanie'));
        }
    }

    protected function render(string $view, array $data = []): void
    {
        echo View::render('admin/' . $view, $data, 'admin/layout');
    }
}
