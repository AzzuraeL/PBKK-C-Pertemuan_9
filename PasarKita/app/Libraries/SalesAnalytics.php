<?php

declare(strict_types=1);

namespace App\Libraries;

use CodeIgniter\Database\BaseConnection;

final class SalesAnalytics
{
    public function __construct(private readonly BaseConnection $db)
    {
    }

    public function summary(string $range = '30'): array
    {
        $since = match ($range) {
            '7'   => date('Y-m-d H:i:s', strtotime('-7 days')),
            '30'  => date('Y-m-d H:i:s', strtotime('-30 days')),
            '90'  => date('Y-m-d H:i:s', strtotime('-90 days')),
            default => null,
        };

        $ordersQuery = $this->db->table('orders');
        if ($since !== null) {
            $ordersQuery->where('created_at >=', $since);
        }
        $orders = $ordersQuery->orderBy('id', 'DESC')->get()->getResultArray();

        $statusCounts = ['pending' => 0, 'processing' => 0, 'shipped' => 0, 'completed' => 0, 'cancelled' => 0];
        $completedIds = [];
        $revenueMinor = 0;

        foreach ($orders as $order) {
            $status = $order['status'];
            $statusCounts[$status] = ($statusCounts[$status] ?? 0) + 1;
            if ($status !== 'completed') {
                continue;
            }
            $latestPayment = $this->db->table('payments')
                ->where('order_id', (int) $order['id'])
                ->orderBy('id', 'DESC')
                ->limit(1)
                ->get()
                ->getRowArray();

            if ($latestPayment !== null && $latestPayment['status'] === 'paid'
                && Rupiah::minor((string) $latestPayment['amount']) === Rupiah::minor((string) $order['total_amount'])) {
                $completedIds[] = (int) $order['id'];
                $revenueMinor += Rupiah::minor((string) $order['total_amount']);
            }
        }

        $unitsSold = 0;
        $topProducts = [];
        if ($completedIds !== []) {
            $items = $this->db->table('order_items')->whereIn('order_id', $completedIds)->get()->getResultArray();
            $grouped = [];
            foreach ($items as $item) {
                $qty = (int) $item['quantity'];
                $unitsSold += $qty;
                $name = $item['product_name'];
                if (! isset($grouped[$name])) {
                    $grouped[$name] = ['name' => $name, 'units' => 0, 'revenue_minor' => 0];
                }
                $grouped[$name]['units'] += $qty;
                $grouped[$name]['revenue_minor'] += Rupiah::minor((string) $item['subtotal']);
            }
            usort($grouped, static fn (array $a, array $b): int => $b['units'] <=> $a['units']);
            $topProducts = array_slice($grouped, 0, 5);
        }

        return [
            'revenue_minor' => $revenueMinor,
            'units_sold'    => $unitsSold,
            'paid_orders'   => count($completedIds),
            'status_counts' => $statusCounts,
            'top_products'  => $topProducts,
            'recent_orders' => array_slice($orders, 0, 6),
        ];
    }
}
