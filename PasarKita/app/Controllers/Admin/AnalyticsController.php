<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\SalesAnalytics;

class AnalyticsController extends BaseController
{
    public function index(): string
    {
        $range = trim((string) ($this->request->getGet('range') ?? '30'));
        if (! in_array($range, ['7', '30', '90', 'all'], true)) {
            $range = '30';
        }

        return view('admin/analytics/index', [
            'title'       => 'Analitik Penjualan',
            'activeAdmin' => 'analytics',
            'range'       => $range,
            'analytics'   => (new SalesAnalytics(db_connect()))->summary($range),
        ]);
    }
}
