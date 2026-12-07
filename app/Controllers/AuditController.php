<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Audit;
use Flight;

final class AuditController extends Controller
{
    private const PER_PAGE = 20;

    public function index(): void
    {
        Auth::requireRole([Auth::ROLE_ADMIN]);
        $page = max(1, (int) Flight::request()->query->page);
        $result = Audit::paginate($page, self::PER_PAGE);
        $pages = max(1, (int) ceil($result['total'] / self::PER_PAGE));
        $page = min($page, $pages);
        if ((int) Flight::request()->query->page > $pages) {
            $result = Audit::paginate($page, self::PER_PAGE);
        }

        $this->render('audit/index', [
            'title' => 'Journal des actions',
            'entries' => $result['rows'],
            'total' => $result['total'],
            'page' => $page,
            'pages' => $pages,
        ]);
    }
}
