<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use DateTimeImmutable;

final class Dashboard extends Model
{
    protected static string $table = 'orders';

    public static function metrics(): array
    {
        $start = date('Y-m-01');
        $next = (new DateTimeImmutable($start))->modify('+1 month')->format('Y-m-d');
        $vehicles = (int) self::query('SELECT COUNT(*) FROM products WHERE deleted_at IS NULL')->fetchColumn();
        $available = (int) self::query(
            "SELECT COUNT(*) FROM products p
             WHERE p.deleted_at IS NULL AND p.status = 'disponible'
               AND NOT EXISTS (
                   SELECT 1 FROM order_lines ol JOIN orders o ON o.id = ol.order_id
                   WHERE ol.product_id = p.id AND o.status IN ('confirmee', 'active')
                     AND date(ol.start_date) <= date('now') AND date(ol.end_date) > date('now')
               )"
        )->fetchColumn();
        $reservations = (int) self::query(
            'SELECT COUNT(*) FROM orders WHERE created_at >= :start AND created_at < :next',
            ['start' => $start, 'next' => $next]
        )->fetchColumn();
        $rentals = (int) self::query("SELECT COUNT(*) FROM orders WHERE status = 'active'")->fetchColumn();
        $revenue = (int) self::query(
            'SELECT COALESCE(SUM(amount), 0) FROM payments WHERE payment_date >= :start AND payment_date < :next',
            ['start' => $start, 'next' => $next]
        )->fetchColumn();

        $firstMonth = (new DateTimeImmutable($start))->modify('-5 months');
        $chartStart = $firstMonth->format('Y-m-d');
        $raw = self::query(
            "SELECT substr(payment_date, 1, 7) AS month, SUM(amount) AS revenue
             FROM payments WHERE payment_date >= :start AND payment_date < :next
             GROUP BY substr(payment_date, 1, 7)",
            ['start' => $chartStart, 'next' => $next]
        )->fetchAll();
        $byMonth = [];
        foreach ($raw as $row) {
            $byMonth[$row['month']] = (int) $row['revenue'];
        }
        $labels = [];
        $values = [];
        for ($offset = 0; $offset < 6; $offset++) {
            $month = $firstMonth->modify('+' . $offset . ' months');
            $key = $month->format('Y-m');
            $labels[] = $month->format('m/Y');
            $values[] = $byMonth[$key] ?? 0;
        }

        return [
            'vehicles' => $vehicles,
            'available' => $available,
            'reservations' => $reservations,
            'rentals' => $rentals,
            'revenue' => $revenue,
            'chartLabels' => $labels,
            'chartValues' => $values,
        ];
    }
}
