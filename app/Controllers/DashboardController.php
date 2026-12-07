<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Dashboard;

final class DashboardController extends Controller
{
    public function index(): void
    {
        Auth::requireRole([Auth::ROLE_MANAGER, Auth::ROLE_ADMIN]);
        $this->render('dashboard/index', [
            'title' => 'Tableau de bord',
            'metrics' => Dashboard::metrics(),
        ]);
    }
}
