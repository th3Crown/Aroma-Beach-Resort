<?php
namespace App\Controllers\Admin;

use App\Repositories\ReservationRepository;
use App\Services\{DashboardService, ReportService};
use Core\{Controller, Request, Response};

final class ReportController extends Controller
{
    public function index(Request $r): Response
    {
        $from = (string)$r->input('from', date('Y-m-01'));
        $to = (string)$r->input('to', date('Y-m-t'));
        if (!strtotime($from)) $from = date('Y-m-01');
        if (!strtotime($to) || $to < $from) $to = $from;

        $days = min(31, (int)((strtotime($to) - strtotime($from)) / 86400) + 1);
        $status = (new ReservationRepository())->statusCounts($from, $to);

        $presets = [
            'This month' => [date('Y-m-01'), date('Y-m-t')],
            'Next month' => [date('Y-m-01', strtotime('first day of next month')), date('Y-m-t', strtotime('first day of next month'))],
            'Next 30 days' => [date('Y-m-d'), date('Y-m-d', strtotime('+29 days'))],
            'Holiday stretch' => ['2026-12-20', '2026-12-31'],
        ];

        return $this->view('admin/reports/index', [
            'title' => 'Reports', 'active' => 'rep', 'presets' => $presets,
            'from' => $from, 'to' => $to,
            'days' => (new DashboardService())->week($from, $days),
            'statuses' => $status['states'], 'totalRows' => $status['total'],
            'revenue' => (new ReportService())->summary($from, $to)['revenue'],
        ], 'layouts/admin');
    }
}
