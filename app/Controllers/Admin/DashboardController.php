<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

final class DashboardController extends AdminController
{
    public function index(): void
    {
        $this->render('dashboard', [
            'title'  => 'Pulpit',
            'active' => 'pulpit',
        ]);
    }
}
