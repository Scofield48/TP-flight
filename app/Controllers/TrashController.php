<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Models\Audit;
use App\Models\Customer;
use App\Models\Product;

final class TrashController extends Controller
{
    private const PER_PAGE = 10;

    public function index(): void
    {
        Auth::requireRole([Auth::ROLE_MANAGER, Auth::ROLE_ADMIN]);
        $page = max(1, (int) \Flight::request()->query->page);
        $customers = Customer::paginateArchived($page, self::PER_PAGE);
        $products = Product::paginateArchived($page, self::PER_PAGE);
        $pages = max(1, (int) ceil(max($customers['total'], $products['total']) / self::PER_PAGE));
        $page = min($page, $pages);
        if ((int) \Flight::request()->query->page > $pages) {
            $customers = Customer::paginateArchived($page, self::PER_PAGE);
            $products = Product::paginateArchived($page, self::PER_PAGE);
        }

        $this->render('trash/index', [
            'title' => 'Corbeille',
            'customers' => $customers['rows'],
            'products' => $products['rows'],
            'customerTotal' => $customers['total'],
            'productTotal' => $products['total'],
            'page' => $page,
            'pages' => $pages,
            'csrfToken' => Csrf::token(),
        ]);
    }

    public function restoreCustomer(string $id): void
    {
        Auth::requireRole([Auth::ROLE_MANAGER, Auth::ROLE_ADMIN]);
        Csrf::verify();
        $customer = Customer::find((int) $id);
        if ($customer === null || $customer['deleted_at'] === null) {
            $this->notFound();
            return;
        }
        Customer::restore((int) $id);
        Audit::record('customer.restored:' . (int) $id);
        Auth::flash('success', 'Client restauré.');
        $this->redirect('/trash');
    }

    public function restoreProduct(string $id): void
    {
        Auth::requireRole([Auth::ROLE_MANAGER, Auth::ROLE_ADMIN]);
        Csrf::verify();
        $product = Product::find((int) $id);
        if ($product === null || $product['deleted_at'] === null) {
            $this->notFound();
            return;
        }
        Product::restore((int) $id);
        Audit::record('product.restored:' . (int) $id);
        Auth::flash('success', 'Véhicule restauré avec son état précédent.');
        $this->redirect('/trash');
    }
}
